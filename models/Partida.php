<?php
/**
 * Partida
 * Todo lo del juego: progreso del jugador, niveles bloqueados, partidas,
 * respuestas, puntos y premios (Requisitos 4, 5, 8 y 19).
 */
class Partida
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /* ===================== PROGRESO Y BLOQUEO ===================== */

    /**
     * Temas activos con el estado de cada nivel para este jugador.
     * Estado: 'aprobado', 'disponible' o 'bloqueado'.
     * Regla (Req. 4): un nivel se desbloquea al APROBAR el anterior.
     */
    public function progresoPorTema(int $usuarioId): array
    {
        $sql = 'SELECT t.id AS tema_id, t.nombre AS tema, t.descripcion, t.imagen,
                       l.id AS nivel_id, l.nombre AS nivel, l.orden, l.porcentaje_min,
                       (SELECT COUNT(*) FROM questions q
                         WHERE q.theme_level_id = l.id AND q.activo = 1) AS total_preguntas,
                       (SELECT COUNT(*) FROM games g
                         WHERE g.user_id = :u1 AND g.theme_level_id = l.id AND g.aprobado = 1) AS aprobadas,
                       (SELECT MAX(g.puntaje) FROM games g
                         WHERE g.user_id = :u2 AND g.theme_level_id = l.id AND g.fin IS NOT NULL) AS mejor_puntaje
                  FROM themes t
            INNER JOIN theme_levels l ON l.theme_id = t.id
                 WHERE t.activo = 1
              ORDER BY t.nombre, l.orden';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':u1' => $usuarioId, ':u2' => $usuarioId]);

        $temas = [];
        foreach ($stmt->fetchAll() as $fila) {
            $id = (int) $fila['tema_id'];

            if (!isset($temas[$id])) {
                $temas[$id] = [
                    'id'           => $id,
                    'nombre'       => $fila['tema'],
                    'descripcion'  => $fila['descripcion'],
                    'imagen'       => $fila['imagen'],
                    'niveles'      => [],
                    'desbloqueado' => true,   // el primer nivel siempre está disponible
                    'aprobados'    => 0,
                ];
            }

            $aprobado = (int) $fila['aprobadas'] > 0;

            if ($aprobado) {
                $estado = 'aprobado';
                $temas[$id]['aprobados']++;
            } elseif ($temas[$id]['desbloqueado']) {
                $estado = 'disponible';
            } else {
                $estado = 'bloqueado';
            }

            // El siguiente nivel solo se desbloquea si este quedó aprobado
            $temas[$id]['desbloqueado'] = $aprobado;

            $temas[$id]['niveles'][] = [
                'nivel_id'        => (int) $fila['nivel_id'],
                'nivel'           => $fila['nivel'],
                'porcentaje_min'  => (int) $fila['porcentaje_min'],
                'total_preguntas' => (int) $fila['total_preguntas'],
                'mejor_puntaje'   => $fila['mejor_puntaje'],
                'estado'          => $estado,
            ];
        }

        // Porcentaje de avance del tema (niveles aprobados / niveles totales)
        foreach ($temas as &$tema) {
            $cantidad = count($tema['niveles']);
            $tema['porcentaje'] = $cantidad > 0 ? (int) round($tema['aprobados'] * 100 / $cantidad) : 0;
            unset($tema['desbloqueado']);
        }
        unset($tema);

        return array_values($temas);
    }

    /** Devuelve el nivel solo si el jugador PUEDE jugarlo (desbloqueado y con preguntas) */
    public function obtenerNivelJugable(int $usuarioId, int $nivelId): ?array
    {
        foreach ($this->progresoPorTema($usuarioId) as $tema) {
            foreach ($tema['niveles'] as $nivel) {
                if ($nivel['nivel_id'] === $nivelId) {
                    if ($nivel['estado'] !== 'bloqueado' && $nivel['total_preguntas'] > 0) {
                        return $nivel + ['tema' => $tema['nombre']];
                    }
                    return null;
                }
            }
        }
        return null;
    }

    /* ===================== JUGAR ===================== */

    /** Crea la partida y elige las preguntas al azar. Devuelve [partida_id, preguntas] */
    public function iniciar(int $usuarioId, int $nivelId): array
    {
        $stmt = $this->db->prepare(
            'SELECT id FROM questions
              WHERE theme_level_id = :nivel AND activo = 1
           ORDER BY RAND() LIMIT :limite'
        );
        $stmt->bindValue(':nivel', $nivelId, PDO::PARAM_INT);
        $stmt->bindValue(':limite', PREGUNTAS_POR_PARTIDA, PDO::PARAM_INT);
        $stmt->execute();
        $ids = array_map('intval', $stmt->fetchAll(PDO::FETCH_COLUMN));

        // Sin preguntas no se crea la partida
        if (empty($ids)) {
            return ['partida_id' => 0, 'preguntas' => []];
        }

        $insert = $this->db->prepare(
            'INSERT INTO games (user_id, theme_level_id, total_preguntas)
             VALUES (:usuario, :nivel, :total)'
        );
        $insert->execute([':usuario' => $usuarioId, ':nivel' => $nivelId, ':total' => count($ids)]);

        return ['partida_id' => (int) $this->db->lastInsertId(), 'preguntas' => $ids];
    }

    /**
     * Guarda la respuesta del jugador. La opción DEBE pertenecer a la pregunta.
     * Devuelve si fue correcta y el texto de la respuesta correcta.
     */
    public function registrarRespuesta(int $partidaId, int $preguntaId, int $opcionId, int $tiempoSeg): array
    {
        $stmt = $this->db->prepare(
            'SELECT es_correcta FROM answer_options WHERE id = :opcion AND question_id = :pregunta'
        );
        $stmt->execute([':opcion' => $opcionId, ':pregunta' => $preguntaId]);
        $fila = $stmt->fetch();

        if ($fila === false) {
            throw new InvalidArgumentException('La opción elegida no es válida.');
        }
        $esCorrecta = (int) $fila['es_correcta'] === 1;

        $insert = $this->db->prepare(
            'INSERT INTO game_responses (game_id, question_id, option_id, es_correcta, tiempo_seg)
             VALUES (:partida, :pregunta, :opcion, :correcta, :tiempo)'
        );
        $insert->execute([
            ':partida'  => $partidaId,
            ':pregunta' => $preguntaId,
            ':opcion'   => $opcionId,
            ':correcta' => $esCorrecta ? 1 : 0,
            ':tiempo'   => $tiempoSeg,
        ]);

        $correcta = $this->db->prepare(
            'SELECT texto FROM answer_options WHERE question_id = :pregunta AND es_correcta = 1 LIMIT 1'
        );
        $correcta->execute([':pregunta' => $preguntaId]);

        return [
            'es_correcta'    => $esCorrecta,
            'texto_correcto' => (string) $correcta->fetchColumn(),
        ];
    }

    /**
     * Cierra la partida: cuenta aciertos y puntos, decide si aprobó
     * y, si aprobó, entrega el premio del nivel (una sola vez por jugador).
     */
    public function finalizar(int $partidaId, int $usuarioId): void
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare(
                'SELECT g.theme_level_id, g.total_preguntas, l.porcentaje_min
                   FROM games g
             INNER JOIN theme_levels l ON l.id = g.theme_level_id
                  WHERE g.id = :id AND g.user_id = :usuario'
            );
            $stmt->execute([':id' => $partidaId, ':usuario' => $usuarioId]);
            $partida = $stmt->fetch();

            if ($partida === false) {
                throw new RuntimeException('No se encontró la partida.');
            }

            $suma = $this->db->prepare(
                'SELECT COALESCE(SUM(gr.es_correcta), 0) AS aciertos,
                        COALESCE(SUM(CASE WHEN gr.es_correcta = 1 THEN q.puntos ELSE 0 END), 0) AS puntaje
                   FROM game_responses gr
             INNER JOIN questions q ON q.id = gr.question_id
                  WHERE gr.game_id = :id'
            );
            $suma->execute([':id' => $partidaId]);
            $totales = $suma->fetch();

            $aciertos = (int) $totales['aciertos'];
            $total    = (int) $partida['total_preguntas'];
            $aprobado = ($total > 0 && $aciertos * 100 >= (int) $partida['porcentaje_min'] * $total) ? 1 : 0;

            $update = $this->db->prepare(
                'UPDATE games SET aciertos = :aciertos, puntaje = :puntaje, aprobado = :aprobado, fin = NOW()
                  WHERE id = :id'
            );
            $update->execute([
                ':aciertos' => $aciertos,
                ':puntaje'  => (int) $totales['puntaje'],
                ':aprobado' => $aprobado,
                ':id'       => $partidaId,
            ]);

            // Premio del nivel: solo si aprobó y todavía no lo tenía (UNIQUE user_id + reward_id)
            if ($aprobado === 1) {
                $premio = $this->db->prepare(
                    'SELECT id FROM rewards WHERE theme_level_id = :nivel AND activo = 1 LIMIT 1'
                );
                $premio->execute([':nivel' => (int) $partida['theme_level_id']]);
                $premioId = $premio->fetchColumn();

                if ($premioId !== false) {
                    $dar = $this->db->prepare(
                        'INSERT IGNORE INTO user_rewards (user_id, reward_id, game_id)
                         VALUES (:usuario, :premio, :partida)'
                    );
                    $dar->execute([':usuario' => $usuarioId, ':premio' => (int) $premioId, ':partida' => $partidaId]);
                }
            }

            $this->db->commit();
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /* ===================== RESULTADO, PUNTOS Y PREMIOS ===================== */

    /** Datos de una partida terminada (solo si es del jugador) */
    public function obtenerResultado(int $partidaId, int $usuarioId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT g.id, g.theme_level_id, g.aciertos, g.total_preguntas, g.puntaje, g.aprobado,
                    l.nombre AS nivel, l.orden, l.porcentaje_min,
                    t.id AS tema_id, t.nombre AS tema
               FROM games g
         INNER JOIN theme_levels l ON l.id = g.theme_level_id
         INNER JOIN themes t       ON t.id = l.theme_id
              WHERE g.id = :id AND g.user_id = :usuario AND g.fin IS NOT NULL'
        );
        $stmt->execute([':id' => $partidaId, ':usuario' => $usuarioId]);

        $fila = $stmt->fetch();
        return $fila === false ? null : $fila;
    }

    /** Premio que se ganó justo en esta partida (null si no ganó uno nuevo) */
    public function premioGanadoEnPartida(int $partidaId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT r.nombre, r.imagen, r.puntos
               FROM user_rewards ur
         INNER JOIN rewards r ON r.id = ur.reward_id
              WHERE ur.game_id = :partida'
        );
        $stmt->execute([':partida' => $partidaId]);

        $fila = $stmt->fetch();
        return $fila === false ? null : $fila;
    }

    /** Nivel que sigue dentro del mismo tema (null si ya era el último) */
    public function siguienteNivel(int $temaId, int $ordenActual): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, nombre FROM theme_levels WHERE theme_id = :tema AND orden = :orden'
        );
        $stmt->execute([':tema' => $temaId, ':orden' => $ordenActual + 1]);

        $fila = $stmt->fetch();
        return $fila === false ? null : $fila;
    }

    /**
     * Puntos totales del jugador = mejor puntaje de cada nivel aprobado
     * + puntos de los premios ganados. Así repetir un nivel no infla los puntos.
     */
    public function puntosTotales(int $usuarioId): int
    {
        $sql = 'SELECT
                  COALESCE((SELECT SUM(x.mejor)
                              FROM (SELECT MAX(puntaje) AS mejor FROM games
                                     WHERE user_id = :u1 AND aprobado = 1
                                  GROUP BY theme_level_id) x), 0)
                + COALESCE((SELECT SUM(r.puntos)
                              FROM user_rewards ur
                        INNER JOIN rewards r ON r.id = ur.reward_id
                             WHERE ur.user_id = :u2), 0) AS total';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':u1' => $usuarioId, ':u2' => $usuarioId]);
        return (int) $stmt->fetchColumn();
    }

    /** Premios que ya ganó el jugador */
    public function premiosDeUsuario(int $usuarioId): array
    {
        $stmt = $this->db->prepare(
            'SELECT r.nombre, r.imagen, r.puntos, t.nombre AS tema, l.nombre AS nivel
               FROM user_rewards ur
         INNER JOIN rewards r       ON r.id = ur.reward_id
         INNER JOIN theme_levels l  ON l.id = r.theme_level_id
         INNER JOIN themes t        ON t.id = l.theme_id
              WHERE ur.user_id = :usuario
           ORDER BY ur.fecha DESC'
        );
        $stmt->execute([':usuario' => $usuarioId]);
        return $stmt->fetchAll();
    }
}