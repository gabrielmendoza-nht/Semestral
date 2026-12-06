<?php
/**
 * Calificacion
 * Modelo de la tabla `ratings`: el jugador califica un tema o la aplicación
 * (mucho, bastante, medio o regular), deja un comentario y puede sugerir
 * otro tema (Requisito 18).
 * Si theme_id es NULL, la calificación es de la APLICACIÓN.
 */
class Calificacion
{
    /** Opciones: valor guardado => [emoji, texto] (de la mejor a la menor) */
    public const ETIQUETAS = [
        'mucho'    => ['😍', 'Me gustó mucho'],
        'bastante' => ['😊', 'Me gustó bastante'],
        'medio'    => ['🙂', 'Medio'],
        'regular'  => ['😐', 'Regular'],
    ];

    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Guarda la opinión. Cada jugador tiene UNA por tema (y una de la app):
     * si ya existía, se actualiza en lugar de duplicarse.
     */
    public function guardar(int $usuarioId, ?int $temaId, string $calificacion, ?string $comentario, ?string $sugerido): void
    {
        $comentario = ($comentario ?? '') !== '' ? $comentario : null;
        $sugerido   = ($sugerido ?? '') !== '' ? $sugerido : null;

        // "<=>" compara también cuando el valor es NULL (la calificación de la app)
        $buscar = $this->db->prepare(
            'SELECT id FROM ratings WHERE user_id = :usuario AND theme_id <=> :tema LIMIT 1'
        );
        $buscar->execute([':usuario' => $usuarioId, ':tema' => $temaId]);
        $existente = $buscar->fetchColumn();

        if ($existente !== false) {
            $stmt = $this->db->prepare(
                'UPDATE ratings
                    SET calificacion = :calificacion, comentario = :comentario,
                        tema_sugerido = :sugerido, fecha = NOW()
                  WHERE id = :id'
            );
            $stmt->execute([
                ':calificacion' => $calificacion,
                ':comentario'   => $comentario,
                ':sugerido'     => $sugerido,
                ':id'           => (int) $existente,
            ]);
            return;
        }

        $stmt = $this->db->prepare(
            'INSERT INTO ratings (user_id, theme_id, calificacion, comentario, tema_sugerido)
             VALUES (:usuario, :tema, :calificacion, :comentario, :sugerido)'
        );
        $stmt->execute([
            ':usuario'      => $usuarioId,
            ':tema'         => $temaId,
            ':calificacion' => $calificacion,
            ':comentario'   => $comentario,
            ':sugerido'     => $sugerido,
        ]);
    }

    /** La opinión que ya dio este jugador (para rellenar el formulario) */
    public function obtenerDelUsuario(int $usuarioId, ?int $temaId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT calificacion, comentario, tema_sugerido
               FROM ratings WHERE user_id = :usuario AND theme_id <=> :tema LIMIT 1'
        );
        $stmt->execute([':usuario' => $usuarioId, ':tema' => $temaId]);

        $fila = $stmt->fetch();
        return $fila === false ? null : $fila;
    }

    /** ¿Ya terminó al menos una partida de ese tema? (solo así puede calificarlo) */
    public function haJugadoTema(int $usuarioId, int $temaId): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM games g
          INNER JOIN theme_levels l ON l.id = g.theme_level_id
              WHERE g.user_id = :usuario AND l.theme_id = :tema AND g.fin IS NOT NULL'
        );
        $stmt->execute([':usuario' => $usuarioId, ':tema' => $temaId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /** Todas las opiniones, para quienes administran el sistema */
    public function obtenerTodos(): array
    {
        $sql = 'SELECT r.id, r.calificacion, r.comentario, r.tema_sugerido, r.fecha,
                       u.nombre AS usuario, t.nombre AS tema
                  FROM ratings r
            INNER JOIN users u  ON u.id = r.user_id
             LEFT JOIN themes t ON t.id = r.theme_id
              ORDER BY r.fecha DESC';
        return $this->db->query($sql)->fetchAll();
    }

    /** Cuántas opiniones hay de cada tipo: ['mucho' => 3, ...] */
    public function resumen(): array
    {
        $resumen = array_fill_keys(array_keys(self::ETIQUETAS), 0);

        $filas = $this->db->query('SELECT calificacion, COUNT(*) AS total FROM ratings GROUP BY calificacion')->fetchAll();
        foreach ($filas as $fila) {
            $resumen[$fila['calificacion']] = (int) $fila['total'];
        }

        return $resumen;
    }
}