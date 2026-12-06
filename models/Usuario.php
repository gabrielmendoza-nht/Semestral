<?php
/**
 * Usuario
 * Modelo de la tabla `users`. Implementa CrudInterface (Requisito 13)
 * y usa la conexión Singleton de Database.
 */
class Usuario implements CrudInterface
{
    /** Conexión PDO */
    private PDO $db;

    /** Roles permitidos (coinciden con el ENUM de la tabla) */
    private const ROLES = ['admin', 'operativo', 'jugador'];

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /* ===================== CRUD ===================== */

    /** Inserta un usuario y devuelve su id */
    public function crear(array $datos): int
    {
        $rol = in_array($datos['rol'] ?? 'jugador', self::ROLES, true)
            ? $datos['rol']
            : 'jugador';

        $sql = 'INSERT INTO users (cedula, nombre, correo, password, rol, activo)
                VALUES (:cedula, :nombre, :correo, :password, :rol, :activo)';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ':cedula'   => $datos['cedula'],
            ':nombre'   => $datos['nombre'],
            ':correo'   => $datos['correo'],
            ':password' => password_hash($datos['password'], PASSWORD_DEFAULT),
            ':rol'      => $rol,
            ':activo'   => $datos['activo'] ?? 1,
        ]);

        return (int) $this->db->lastInsertId();
    }

    /** Busca un usuario por id (sin devolver la contraseña) */
    public function obtenerPorId(int $id): ?array
    {
        $sql = 'SELECT id, cedula, nombre, correo, rol, activo, created_at
                FROM users WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        $fila = $stmt->fetch();
        return $fila === false ? null : $fila;
    }

    /** Lista solo los usuarios administrativos (admin y operativo), sin contraseña */
    public function obtenerAdministrativos(): array
    {
        $sql = "SELECT id, cedula, nombre, correo, rol, activo, created_at
                FROM users WHERE rol IN ('admin', 'operativo') ORDER BY id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    /** Lista todos los usuarios (sin contraseña) */
    public function obtenerTodos(): array
    {
        $sql = 'SELECT id, cedula, nombre, correo, rol, activo, created_at
                FROM users ORDER BY id DESC';
        return $this->db->query($sql)->fetchAll();
    }

    /**
     * Actualiza un usuario. La cédula NO se puede editar.
     * La contraseña solo cambia si viene en $datos['password'].
     */
    public function actualizar(int $id, array $datos): bool
    {
        $rol = in_array($datos['rol'] ?? '', self::ROLES, true)
            ? $datos['rol']
            : 'jugador';

        $campos = 'nombre = :nombre, correo = :correo, rol = :rol, activo = :activo';
        $params = [
            ':nombre' => $datos['nombre'],
            ':correo' => $datos['correo'],
            ':rol'    => $rol,
            ':activo' => $datos['activo'] ?? 1,
            ':id'     => $id,
        ];

        if (!empty($datos['password'])) {
            $campos .= ', password = :password';
            $params[':password'] = password_hash($datos['password'], PASSWORD_DEFAULT);
        }

        $stmt = $this->db->prepare("UPDATE users SET $campos WHERE id = :id");
        return $stmt->execute($params);
    }

    /** Elimina un usuario */
    public function eliminar(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM users WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }

    /* ===================== EXTRAS ===================== */

    /** ¿Ya existe un usuario con ese correo? (al editar se excluye el propio id) */
    public function existeCorreo(string $correo, int $excluirId = 0): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM users WHERE correo = :correo AND id <> :id');
        $stmt->execute([':correo' => $correo, ':id' => $excluirId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /** ¿Ya existe un usuario con esa cédula? */
    public function existeCedula(string $cedula): bool
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM users WHERE cedula = :cedula');
        $stmt->execute([':cedula' => $cedula]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * Login: devuelve los datos del usuario si el correo y la contraseña
     * son correctos y está activo; si no, devuelve null.
     */
    public function verificarLogin(string $correo, string $password): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE correo = :correo AND activo = 1');
        $stmt->execute([':correo' => $correo]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($password, $usuario['password'])) {
            unset($usuario['password']);   // nunca se devuelve el hash
            return $usuario;
        }
        return null;
    }
}