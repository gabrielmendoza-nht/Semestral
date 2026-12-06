<?php
/**
 * Pregunta
 * Modelo de las tablas `questions` y `answer_options`.
 * Cada pregunta pertenece a un NIVEL de un tema (Requisitos 6 y 9) y puede ser
 * de opción múltiple o de verdadero/falso.
 */
class Pregunta implements CrudInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /* ===================== CRUD ===================== */

    /**
     * Inserta la pregunta y sus opciones en una TRANSACCIÓN.
     * $datos trae: nivel_id, tipo, enunciado, puntos, activo, created_by y opciones.
     */
    public function crear(array $datos): int
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare(
                'INSERT INTO questions (theme_level_id, tipo, enunciado, puntos, activo, created_by)
                 VALUES (:nivel, :tipo, :enunciado, :puntos, :activo, :autor)'
            );
            $stmt->execute([
                ':nivel'     => $datos['nivel_id'],
                ':tipo'      => $datos['tipo'],
                ':enunciado' => $datos['enunciado'],
                ':puntos'    => $datos['puntos'],
                ':activo'    => $datos['activo'] ?? 1,
                ':autor'     => $datos['created_by'] ?? null,
            ]);

            $id = (int) $this->db->lastInsertId();
            $this->guardarOpciones($id, $datos['opciones']);

            $this->db->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /** Busca una pregunta por id (null si no existe) */
    public function obtenerPorId(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, theme_level_id, tipo, enunciado, puntos, activo
               FROM questions WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);

        $fila = $stmt->fetch();
        return $fila === false ? null : $fila;
    }

    /** Opciones de respuesta de una pregunta */
    public function obtenerOpciones(int $preguntaId): array
    {
        $stmt = $this->db->prepare(
            'SELECT id, texto, es_correcta FROM answer_options
              WHERE question_id = :id ORDER BY id'
        );
        $stmt->execute([':id' => $preguntaId]);
        return $stmt->fetchAll();
    }

    /** Lista todas las preguntas con su tema y nivel */
    public function obtenerTodos(): array
    {
        $sql = 'SELECT q.id, q.tipo, q.enunciado, q.puntos, q.activo,
                       t.nombre AS tema, l.nombre AS nivel
                  FROM questions q
            INNER JOIN theme_levels l ON l.id = q.theme_level_id
            INNER JOIN themes t       ON t.id = l.theme_id
              ORDER BY t.nombre, l.orden, q.id';
        return $this->db->query($sql)->fetchAll();
    }

    /** Actualiza la pregunta y REEMPLAZA todas sus opciones */
    public function actualizar(int $id, array $datos): bool
    {
        $this->db->beginTransaction();

        try {
            $stmt = $this->db->prepare(
                'UPDATE questions
                    SET theme_level_id = :nivel, tipo = :tipo, enunciado = :enunciado,
                        puntos = :puntos, activo = :activo
                  WHERE id = :id'
            );
            $stmt->execute([
                ':nivel'     => $datos['nivel_id'],
                ':tipo'      => $datos['tipo'],
                ':enunciado' => $datos['enunciado'],
                ':puntos'    => $datos['puntos'],
                ':activo'    => $datos['activo'] ?? 1,
                ':id'        => $id,
            ]);

            $borrar = $this->db->prepare('DELETE FROM answer_options WHERE question_id = :id');
            $borrar->execute([':id' => $id]);

            $this->guardarOpciones($id, $datos['opciones']);

            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }
            throw $e;
        }
    }

    /** Elimina la pregunta (por CASCADE se borran sus opciones) */
    public function eliminar(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM questions WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    /* ===================== INTERNO ===================== */

    /** Inserta las opciones de una pregunta */
    private function guardarOpciones(int $preguntaId, array $opciones): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO answer_options (question_id, texto, es_correcta)
             VALUES (:pregunta, :texto, :correcta)'
        );

        foreach ($opciones as $opcion) {
            $stmt->execute([
                ':pregunta' => $preguntaId,
                ':texto'    => $opcion['texto'],
                ':correcta' => $opcion['es_correcta'],
            ]);
        }
    }
}