<?php
/**
 * Premio
 * Modelo de la tabla `rewards`. Cada premio tiene imagen, pertenece al éxito de
 * UN nivel de un tema y suma puntos al jugador que lo gana (Requisito 5).
 */
class Premio implements CrudInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /* ===================== CRUD ===================== */

    /** Inserta un premio y devuelve su id */
    public function crear(array $datos): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO rewards (theme_level_id, nombre, imagen, puntos, activo)
             VALUES (:nivel, :nombre, :imagen, :puntos, :activo)'
        );
        $stmt->execute([
            ':nivel'  => $datos['nivel_id'],
            ':nombre' => $datos['nombre'],
            ':imagen' => $datos['imagen'],
            ':puntos' => $datos['puntos'],
            ':activo' => $datos['activo'] ?? 1,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /** Busca un premio por id (null si no existe) */
    public function obtenerPorId(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, theme_level_id, nombre, imagen, puntos, activo
               FROM rewards WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);

        $fila = $stmt->fetch();
        return $fila === false ? null : $fila;
    }

    /** Lista los premios con su tema y nivel */
    public function obtenerTodos(): array
    {
        $sql = 'SELECT r.id, r.nombre, r.imagen, r.puntos, r.activo,
                       t.nombre AS tema, l.nombre AS nivel
                  FROM rewards r
            INNER JOIN theme_levels l ON l.id = r.theme_level_id
            INNER JOIN themes t       ON t.id = l.theme_id
              ORDER BY t.nombre, l.orden';
        return $this->db->query($sql)->fetchAll();
    }

    /** Actualiza el premio. La imagen solo cambia si viene una nueva */
    public function actualizar(int $id, array $datos): bool
    {
        $campos = 'theme_level_id = :nivel, nombre = :nombre, puntos = :puntos, activo = :activo';
        $params = [
            ':nivel'  => $datos['nivel_id'],
            ':nombre' => $datos['nombre'],
            ':puntos' => $datos['puntos'],
            ':activo' => $datos['activo'] ?? 1,
            ':id'     => $id,
        ];

        if (!empty($datos['imagen'])) {
            $campos .= ', imagen = :imagen';
            $params[':imagen'] = $datos['imagen'];
        }

        $stmt = $this->db->prepare("UPDATE rewards SET $campos WHERE id = :id");
        return $stmt->execute($params);
    }

    /** Elimina el premio (por CASCADE se quita a quienes ya lo ganaron) */
    public function eliminar(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM rewards WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    /* ===================== EXTRAS ===================== */

    /** ¿Ese nivel ya tiene premio? (al editar se excluye el propio premio) */
    public function existeNivel(int $nivelId, int $excluirId = 0): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM rewards WHERE theme_level_id = :nivel AND id <> :id'
        );
        $stmt->execute([':nivel' => $nivelId, ':id' => $excluirId]);
        return (int) $stmt->fetchColumn() > 0;
    }
}