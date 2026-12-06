<?php
/**
 * Ranking
 * Clasificación de los jugadores, general y por tema, con el avance de cada uno
 * (Requisito 8: ver el avance de otros jugadores y la propia posición).
 */
class Ranking
{
    private PDO $db;

    /** Sub-consulta que elige el avatar activo más reciente de cada usuario */
    private const JOIN_AVATAR =
        'LEFT JOIN avatars av ON av.id = (SELECT a2.id FROM avatars a2
                                           WHERE a2.user_id = u.id AND a2.activo = 1
                                        ORDER BY a2.id DESC LIMIT 1)';

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /* ===================== CLASIFICACIONES ===================== */

    /**
     * Ranking general: puntos = mejor puntaje de cada nivel aprobado
     * + puntos de los premios ganados (igual que Partida::puntosTotales).
     */
    public function general(): array
    {
        $sql = 'SELECT u.id, u.nombre, av.imagen AS avatar,
                       COALESCE(mejores.total, 0) + COALESCE(prem.total, 0) AS puntos,
                       COALESCE(mejores.niveles, 0) AS niveles_aprobados,
                       COALESCE(prem.cantidad, 0)   AS premios
                  FROM users u
             LEFT JOIN (SELECT x.user_id, SUM(x.mejor) AS total, COUNT(*) AS niveles
                          FROM (SELECT user_id, theme_level_id, MAX(puntaje) AS mejor
                                  FROM games WHERE aprobado = 1
                              GROUP BY user_id, theme_level_id) x
                      GROUP BY x.user_id) mejores ON mejores.user_id = u.id
             LEFT JOIN (SELECT ur.user_id, SUM(r.puntos) AS total, COUNT(*) AS cantidad
                          FROM user_rewards ur
                    INNER JOIN rewards r ON r.id = ur.reward_id
                      GROUP BY ur.user_id) prem ON prem.user_id = u.id
                  ' . self::JOIN_AVATAR . "
                 WHERE (u.rol = 'jugador' OR EXISTS (SELECT 1 FROM games gx WHERE gx.user_id = u.id)) AND u.activo = 1
              ORDER BY puntos DESC, niveles_aprobados DESC, u.nombre";

        return $this->normalizar($this->db->query($sql)->fetchAll());
    }

    /**
     * Ranking de UN tema: solo entran los jugadores que ya jugaron ese tema.
     */
    public function porTema(int $temaId): array
    {
        $sql = 'SELECT u.id, u.nombre, av.imagen AS avatar,
                       COALESCE(m.total, 0) + COALESCE(p.total, 0) AS puntos,
                       COALESCE(m.niveles, 0) AS niveles_aprobados,
                       j.partidas
                  FROM users u
            INNER JOIN (SELECT g.user_id, COUNT(*) AS partidas
                          FROM games g
                    INNER JOIN theme_levels l ON l.id = g.theme_level_id
                         WHERE l.theme_id = :t1 AND g.fin IS NOT NULL
                      GROUP BY g.user_id) j ON j.user_id = u.id
             LEFT JOIN (SELECT x.user_id, SUM(x.mejor) AS total, COUNT(*) AS niveles
                          FROM (SELECT g.user_id, g.theme_level_id, MAX(g.puntaje) AS mejor
                                  FROM games g
                            INNER JOIN theme_levels l ON l.id = g.theme_level_id
                                 WHERE l.theme_id = :t2 AND g.aprobado = 1
                              GROUP BY g.user_id, g.theme_level_id) x
                      GROUP BY x.user_id) m ON m.user_id = u.id
             LEFT JOIN (SELECT ur.user_id, SUM(r.puntos) AS total
                          FROM user_rewards ur
                    INNER JOIN rewards r      ON r.id = ur.reward_id
                    INNER JOIN theme_levels l ON l.id = r.theme_level_id
                         WHERE l.theme_id = :t3
                      GROUP BY ur.user_id) p ON p.user_id = u.id
                  ' . self::JOIN_AVATAR . "
                 WHERE (u.rol = 'jugador' OR EXISTS (SELECT 1 FROM games gx WHERE gx.user_id = u.id)) AND u.activo = 1
              ORDER BY puntos DESC, niveles_aprobados DESC, u.nombre";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':t1' => $temaId, ':t2' => $temaId, ':t3' => $temaId]);

        return $this->normalizar($stmt->fetchAll());
    }

    /* ===================== TOTALES (para calcular el avance en %) ===================== */

    /** Niveles totales de los temas activos */
    public function totalNivelesActivos(): int
    {
        $sql = 'SELECT COUNT(*) FROM theme_levels l
                INNER JOIN themes t ON t.id = l.theme_id WHERE t.activo = 1';
        return (int) $this->db->query($sql)->fetchColumn();
    }

    /** Niveles de un tema */
    public function totalNiveles(int $temaId): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM theme_levels WHERE theme_id = :tema');
        $stmt->execute([':tema' => $temaId]);
        return (int) $stmt->fetchColumn();
    }

    /* ===================== POSICIONES ===================== */

    /**
     * Agrega la posición a cada fila. Quienes empatan (mismos puntos y niveles)
     * comparten posición: 1, 2, 2, 4...
     */
    public static function asignarPosiciones(array $filas): array
    {
        $posicion = 0;
        $indice   = 0;
        $anterior = null;

        foreach ($filas as &$fila) {
            $indice++;
            $clave = $fila['puntos'] . '-' . $fila['niveles_aprobados'];

            if ($clave !== $anterior) {
                $posicion = $indice;
                $anterior = $clave;
            }
            $fila['posicion'] = $posicion;
        }
        unset($fila);

        return $filas;
    }

    /** Posición de un jugador en el ranking general (null si no aparece) */
    public function posicionDe(int $usuarioId): ?int
    {
        foreach (self::asignarPosiciones($this->general()) as $fila) {
            if ((int) $fila['id'] === $usuarioId) {
                return (int) $fila['posicion'];
            }
        }
        return null;
    }

    /* ===================== INTERNO ===================== */

    /** Convierte los números que MySQL devuelve como texto en enteros */
    private function normalizar(array $filas): array
    {
        foreach ($filas as &$fila) {
            foreach (['puntos', 'niveles_aprobados', 'premios', 'partidas'] as $campo) {
                if (isset($fila[$campo])) {
                    $fila[$campo] = (int) $fila[$campo];
                }
            }
        }
        unset($fila);

        return $filas;
    }
}