<?php
/**
 * Avatar
 * Modelo de la tabla avatars. Cada usuario puede crear imágenes (avatares) que
 * lo distingan. El campo activo permite desactivar un avatar SIN borrarlo
 */

// Define la clase Avatar e implementa la interfaz CrudInterface.
class Avatar implements CrudInterface
{
    // Propiedad privada que almacena la conexión a la base de datos mediante PDO.
    private PDO $db;

    // Constructor: se ejecuta automáticamente al crear un objeto de esta clase.
    public function __construct()
    {
        // Obtiene la conexión a la base de datos utilizando el patrón Singleton.
        $this->db = Database::getInstance()->getConnection();
    }

    /* ===================== CRUD ===================== */

    /** Inserta un avatar y devuelve su id */
    public function crear(array $datos): int
    {
        // Prepara la consulta SQL para insertar un nuevo avatar.
        $stmt = $this->db->prepare(
            'INSERT INTO avatars (user_id, nombre, imagen, activo)
             VALUES (:usuario, :nombre, :imagen, :activo)'
        );

        // Ejecuta la consulta y reemplaza los parámetros por los datos recibidos.
        $stmt->execute([
            ':usuario' => $datos['user_id'],             // ID del usuario propietario del avatar.
            ':nombre'  => $datos['nombre'],              // Nombre asignado al avatar.
            ':imagen'  => $datos['imagen'],              // Ruta donde se encuentra guardada la imagen.
            ':activo'  => $datos['activo'] ?? 1,         // Estado del avatar; por defecto queda activo.
        ]);

        // Devuelve el ID del avatar que acaba de registrarse.
        return (int) $this->db->lastInsertId();
    }

    /** Busca un avatar por id (null si no existe) */
    public function obtenerPorId(int $id): ?array
    {
        // Prepara una consulta para buscar un avatar específico por su ID.
        $stmt = $this->db->prepare(
            'SELECT id, user_id, nombre, imagen, activo FROM avatars WHERE id = :id'
        );

        // Ejecuta la consulta utilizando el ID recibido.
        $stmt->execute([':id' => $id]);

        // Obtiene el registro encontrado.
        $fila = $stmt->fetch();

        // Si no encuentra el avatar devuelve null; de lo contrario, devuelve sus datos.
        return $fila === false ? null : $fila;
    }

    /** Lista TODOS los avatares con el nombre de su dueño (para el administrador) */
    public function obtenerTodos(): array
    {
        // Consulta todos los avatares y relaciona cada uno con el usuario propietario.
        $sql = 'SELECT a.id, a.user_id, a.nombre, a.imagen, a.activo, u.nombre AS usuario
                  FROM avatars a
            INNER JOIN users u ON u.id = a.user_id
              ORDER BY a.id DESC';

        // Ejecuta la consulta y devuelve todos los avatares encontrados.
        // El INNER JOIN permite obtener también el nombre del usuario dueño de cada avatar.
        return $this->db->query($sql)->fetchAll();
    }

    /** Lista los avatares de un usuario */
    public function obtenerPorUsuario(int $usuarioId): array
    {
        // Prepara una consulta para obtener únicamente los avatares de un usuario específico.
        $stmt = $this->db->prepare(
            'SELECT id, user_id, nombre, imagen, activo
               FROM avatars WHERE user_id = :usuario ORDER BY id DESC'
        );

        // Ejecuta la consulta utilizando el ID del usuario.
        $stmt->execute([':usuario' => $usuarioId]);

        // Devuelve todos los avatares pertenecientes a ese usuario.
        return $stmt->fetchAll();
    }

    /** El avatar que distingue al usuario: el último que tenga activo (o null) */
    public function obtenerActivoDeUsuario(int $usuarioId): ?array
    {
        // Prepara una consulta para buscar el avatar activo de un usuario.
        $stmt = $this->db->prepare(
            'SELECT id, nombre, imagen FROM avatars
              WHERE user_id = :usuario AND activo = 1
           ORDER BY id DESC LIMIT 1'
        );

        // Ejecuta la consulta con el ID del usuario.
        $stmt->execute([':usuario' => $usuarioId]);

        // Obtiene el avatar activo más reciente.
        $fila = $stmt->fetch();

        // Si no existe ningún avatar activo devuelve null; de lo contrario, devuelve sus datos.
        return $fila === false ? null : $fila;
    }

    /** Actualiza el avatar. La imagen solo cambia si viene una nueva */
    public function actualizar(int $id, array $datos): bool
    {
        // Define inicialmente los campos que se actualizarán.
        // La imagen no se incluye todavía porque puede que el usuario no quiera cambiarla.
        $campos = 'nombre = :nombre, activo = :activo';

        // Prepara los parámetros que se enviarán a la consulta SQL.
        $params = [
            ':nombre' => $datos['nombre'],             // Nuevo nombre del avatar.
            ':activo' => $datos['activo'] ?? 1,        // Nuevo estado del avatar.
            ':id'     => $id,                          // ID del avatar que se actualizará.
        ];

        // Comprueba si se recibió una nueva imagen.
        if (!empty($datos['imagen'])) {
            // Si hay una imagen nueva, la agrega a los campos que se actualizarán.
            $campos .= ', imagen = :imagen';

            // Agrega la ruta de la nueva imagen a los parámetros.
            $params[':imagen'] = $datos['imagen'];
        }

        // Prepara y ejecuta la consulta para actualizar los datos del avatar.
        $stmt = $this->db->prepare("UPDATE avatars SET $campos WHERE id = :id");
        return $stmt->execute($params);
    }

    /** Elimina el avatar definitivamente */
    public function eliminar(int $id): bool
    {
        // Prepara la consulta SQL para eliminar un avatar por su ID.
        $stmt = $this->db->prepare('DELETE FROM avatars WHERE id = :id');

        // Ejecuta la eliminación y devuelve true si la operación se ejecuta correctamente.
        return $stmt->execute([':id' => $id]);
    }

    /* ===================== EXTRAS ===================== */

    /** Deja UN solo avatar en uso: este queda activo y los demás del mismo dueño pasan a inactivos */
    public function usar(int $id, int $usuarioId): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE avatars SET activo = IF(id = :id, 1, 0) WHERE user_id = :usuario'
        );
        return $stmt->execute([':id' => $id, ':usuario' => $usuarioId]);
    }

    /** Activa (1) o desactiva (0) un avatar SIN borrarlo */
    public function cambiarEstado(int $id, int $activo): bool
    {
        // Prepara una consulta para modificar únicamente el estado del avatar.
        $stmt = $this->db->prepare('UPDATE avatars SET activo = :activo WHERE id = :id');

        // Ejecuta la actualización utilizando el ID y el nuevo estado recibido.
        return $stmt->execute([':activo' => $activo, ':id' => $id]);
    }
}