<?php
/**
 * Tema
 * Modelo de la tabla `themes`. Al crear un tema también crea sus 3 niveles
 * de conocimiento (Novato, Principiante y Experto). Requisitos 3, 4 y 9.
 */
class Tema implements CrudInterface
{
    /** Conexión PDO */
    private PDO $db;

    /** Niveles que se crean con cada tema: nombre => orden */
    private const NIVELES = ['Novato' => 1, 'Principiante' => 2, 'Experto' => 3];

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /* ===================== CRUD ===================== */

    /**
     * Inserta el tema y sus 3 niveles. Todo ocurre en una TRANSACCIÓN:
     * o se guarda todo, o no se guarda nada.
     */
    public function crear(array $datos): int
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare(
                'INSERT INTO themes (nombre, descripcion, imagen, activo)
                 VALUES (:nombre, :descripcion, :imagen, :activo)'
            );
            $stmt->execute([
                ':nombre'      => $datos['nombre'],
                ':descripcion' => ($datos['descripcion'] ?? '') !== '' ? $datos['descripcion'] : null,
                ':imagen'      => $datos['imagen'] ?? null,
                ':activo'      => $datos['activo'] ?? 1,
            ]);

            $temaId = (int) $this->db->lastInsertId();

            $stmtNivel = $this->db->prepare(
                'INSERT INTO theme_levels (theme_id, nombre, orden, porcentaje_min)
                 VALUES (:tema, :nombre, :orden, :porcentaje)'
            );
            foreach (self::NIVELES as $nombre => $orden) {
                $stmtNivel->execute([
                    ':tema'       => $temaId,
                    ':nombre'     => $nombre,
                    ':orden'      => $orden,
                    ':porcentaje' => $datos['porcentaje_min'] ?? 60,
                ]);
            }

            $this->db->commit();
            return $temaId;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /** Busca un tema por id (null si no existe) */
    public function obtenerPorId(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, nombre, descripcion, imagen, activo FROM themes WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);

        $fila = $stmt->fetch();
        return $fila === false ? null : $fila;
    }

    /** Lista los temas con el total de preguntas que tiene cada uno */
    public function obtenerTodos(): array
    {
        $sql = 'SELECT t.id, t.nombre, t.descripcion, t.imagen, t.activo,
                       (SELECT COUNT(*)
                          FROM questions q
                          INNER JOIN theme_levels l ON l.id = q.theme_level_id
                         WHERE l.theme_id = t.id) AS total_preguntas
                  FROM themes t
              ORDER BY t.id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    /** Temas activos (para la página pública y la zona de juego) */
    public function obtenerActivos(): array
    {
        $sql = 'SELECT id, nombre, descripcion, imagen FROM themes WHERE activo = 1 ORDER BY nombre';
        return $this->db->query($sql)->fetchAll();
    }

    /** Actualiza el tema. La imagen solo cambia si viene una nueva */
    public function actualizar(int $id, array $datos): bool
    {
        $campos = 'nombre = :nombre, descripcion = :descripcion, activo = :activo';
        $params = [
            ':nombre'      => $datos['nombre'],
            ':descripcion' => ($datos['descripcion'] ?? '') !== '' ? $datos['descripcion'] : null,
            ':activo'      => $datos['activo'] ?? 1,
            ':id'          => $id,
        ];

        if (!empty($datos['imagen'])) {
            $campos .= ', imagen = :imagen';
            $params[':imagen'] = $datos['imagen'];
        }

        $stmt = $this->db->prepare("UPDATE themes SET $campos WHERE id = :id");
        return $stmt->execute($params);
    }

    /** Elimina el tema (por CASCADE se borran sus niveles y preguntas) */
    public function eliminar(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM themes WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    /* ===================== EXTRAS ===================== */

    /** ¿Ya existe un tema con ese nombre? (al editar se excluye el propio id) */
    public function existeNombre(string $nombre, int $excluirId = 0): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM themes WHERE nombre = :nombre AND id <> :id');
        $stmt->execute([':nombre' => $nombre, ':id' => $excluirId]);
        return (int) $stmt->fetchColumn() > 0;
    }
}