<?php
/**
 * ResultadoImagen
 * Modelo de la tabla `result_images`: la imagen (idealmente un GIF animado) que
 * se muestra al terminar una partida según los aciertos. Ej.: 5/5 distinta de 4/5
 * (Requisito 16).
 */
class ResultadoImagen implements CrudInterface
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /* ===================== CRUD ===================== */

    public function crear(array $datos): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO result_images (min_aciertos, max_aciertos, imagen, mensaje)
             VALUES (:min, :max, :imagen, :mensaje)'
        );
        $stmt->execute([
            ':min'     => $datos['min_aciertos'],
            ':max'     => $datos['max_aciertos'],
            ':imagen'  => $datos['imagen'],
            ':mensaje' => ($datos['mensaje'] ?? '') !== '' ? $datos['mensaje'] : null,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function obtenerPorId(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, min_aciertos, max_aciertos, imagen, mensaje FROM result_images WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);

        $fila = $stmt->fetch();
        return $fila === false ? null : $fila;
    }

    public function obtenerTodos(): array
    {
        $sql = 'SELECT id, min_aciertos, max_aciertos, imagen, mensaje
                  FROM result_images ORDER BY min_aciertos, max_aciertos';
        return $this->db->query($sql)->fetchAll();
    }

    /** Actualiza el registro. La imagen solo cambia si viene una nueva */
    public function actualizar(int $id, array $datos): bool
    {
        $campos = 'min_aciertos = :min, max_aciertos = :max, mensaje = :mensaje';
        $params = [
            ':min'     => $datos['min_aciertos'],
            ':max'     => $datos['max_aciertos'],
            ':mensaje' => ($datos['mensaje'] ?? '') !== '' ? $datos['mensaje'] : null,
            ':id'      => $id,
        ];

        if (!empty($datos['imagen'])) {
            $campos .= ', imagen = :imagen';
            $params[':imagen'] = $datos['imagen'];
        }

        $stmt = $this->db->prepare("UPDATE result_images SET $campos WHERE id = :id");
        return $stmt->execute($params);
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM result_images WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    /* ===================== EXTRAS ===================== */

    /** ¿El rango [min, max] se cruza con otro ya registrado? */
    public function haySolape(int $min, int $max, int $excluirId = 0): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM result_images
              WHERE min_aciertos <= :max AND max_aciertos >= :min AND id <> :id'
        );
        $stmt->execute([':max' => $max, ':min' => $min, ':id' => $excluirId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /** La imagen que corresponde a esa cantidad de aciertos (null si no hay) */
    public function obtenerPorAciertos(int $aciertos): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, imagen, mensaje FROM result_images
              WHERE min_aciertos <= :a1 AND max_aciertos >= :a2 LIMIT 1'
        );
        $stmt->execute([':a1' => $aciertos, ':a2' => $aciertos]);

        $fila = $stmt->fetch();
        return $fila === false ? null : $fila;
    }
}