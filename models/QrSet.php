<?php
/**
 * QrSet
 * Modelo de la tabla `qr_sets`. Cada código QR apunta a un nivel de un tema
 * (su "set de preguntas") mediante un token secreto (Requisito 10).
 */
class QrSet
{
    private PDO $db;

    /** Subconsulta: cuántas preguntas activas tiene el nivel del QR */
    private const TOTAL_PREGUNTAS =
        '(SELECT COUNT(*) FROM questions x
           WHERE x.theme_level_id = q.theme_level_id AND x.activo = 1)';

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** Crea un QR para un nivel y devuelve su token (32 letras y números al azar) */
    public function crear(int $nivelId): string
    {
        $token = bin2hex(random_bytes(16));

        $stmt = $this->db->prepare(
            'INSERT INTO qr_sets (theme_level_id, token, activo) VALUES (:nivel, :token, 1)'
        );
        $stmt->execute([':nivel' => $nivelId, ':token' => $token]);

        return $token;
    }

    /** Lista todos los QR con su tema, nivel y total de preguntas */
    public function obtenerTodos(): array
    {
        $sql = 'SELECT q.id, q.token, q.activo, t.nombre AS tema, l.nombre AS nivel,
                       ' . self::TOTAL_PREGUNTAS . ' AS total_preguntas
                  FROM qr_sets q
            INNER JOIN theme_levels l ON l.id = q.theme_level_id
            INNER JOIN themes t       ON t.id = l.theme_id
              ORDER BY q.id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    /** Busca un QR por id (null si no existe) */
    public function obtenerPorId(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, token, activo FROM qr_sets WHERE id = :id');
        $stmt->execute([':id' => $id]);

        $fila = $stmt->fetch();
        return $fila === false ? null : $fila;
    }

    /** Lo que abre un token: solo si el QR y el tema están activos (null si no sirve) */
    public function obtenerPorToken(string $token): ?array
    {
        $sql = 'SELECT q.id, q.theme_level_id AS nivel_id, t.nombre AS tema, l.nombre AS nivel,
                       ' . self::TOTAL_PREGUNTAS . ' AS total_preguntas
                  FROM qr_sets q
            INNER JOIN theme_levels l ON l.id = q.theme_level_id
            INNER JOIN themes t       ON t.id = l.theme_id
                 WHERE q.token = :token AND q.activo = 1 AND t.activo = 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':token' => $token]);

        $fila = $stmt->fetch();
        return $fila === false ? null : $fila;
    }

    /** Activa (1) o desactiva (0) un QR sin borrarlo */
    public function cambiarEstado(int $id, int $activo): bool
    {
        $stmt = $this->db->prepare('UPDATE qr_sets SET activo = :activo WHERE id = :id');
        return $stmt->execute([':activo' => $activo, ':id' => $id]);
    }

    /** Elimina un QR (el código impreso dejará de funcionar) */
    public function eliminar(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM qr_sets WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}