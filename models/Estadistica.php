<?php
/**
 * Estadistica
 * Consultas de totales. Por ahora alimenta la página pública;
 * más adelante la usaremos también en los reportes.
 */
class Estadistica
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /** Totales que se muestran en la portada */
    public function resumenPublico(): array
    {
        $sql = "SELECT
                   (SELECT COUNT(*) FROM themes    WHERE activo = 1)                      AS temas,
                   (SELECT COUNT(*) FROM questions WHERE activo = 1)                      AS preguntas,
                   (SELECT COUNT(*) FROM users u WHERE (u.rol = 'jugador' OR EXISTS (SELECT 1 FROM games gx WHERE gx.user_id = u.id)) AND u.activo = 1)  AS jugadores";

        return $this->db->query($sql)->fetch();
    }
}