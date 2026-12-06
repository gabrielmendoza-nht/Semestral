<?php
/**
 * Nivel
 * Modelo de la tabla `theme_levels` (Novato, Principiante, Experto de cada tema).
 * Los niveles los crea automáticamente la clase Tema; aquí solo se consultan
 * y se ajusta el porcentaje mínimo para aprobar (Requisito 4).
 */
class Nivel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** Niveles de un tema, ordenados de Novato a Experto */
    public function obtenerPorTema(int $temaId): array
    {
        $stmt = $this->db->prepare(
            'SELECT id, theme_id, nombre, orden, porcentaje_min
               FROM theme_levels
              WHERE theme_id = :tema
           ORDER BY orden'
        );
        $stmt->execute([':tema' => $temaId]);
        return $stmt->fetchAll();
    }

    /** Todos los niveles de todos los temas, con el nombre del tema (para los selectores) */
    public function obtenerTodosConTema(): array
    {
        $sql = 'SELECT l.id, l.nombre, l.orden, t.id AS tema_id, t.nombre AS tema
                  FROM theme_levels l
            INNER JOIN themes t ON t.id = l.theme_id
              ORDER BY t.nombre, l.orden';
        return $this->db->query($sql)->fetchAll();
    }

    /** Cambia el % mínimo para aprobar (solo si el nivel pertenece a ese tema) */
    public function actualizarPorcentaje(int $id, int $temaId, int $porcentaje): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE theme_levels SET porcentaje_min = :porcentaje
              WHERE id = :id AND theme_id = :tema'
        );
        return $stmt->execute([':porcentaje' => $porcentaje, ':id' => $id, ':tema' => $temaId]);
    }
}