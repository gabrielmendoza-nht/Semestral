<?php

class Database
{
    /** Única instancia de la clase */
    private static ?Database $instancia = null;

    /** Objeto de conexión PDO */
    private PDO $conexion;

    /** Constructor privado: nadie puede hacer "new Database()" desde fuera */
    private function __construct()
    {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;

        $opciones = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // lanza excepciones
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // arreglos asociativos
            PDO::ATTR_EMULATE_PREPARES   => false,                    // consultas preparadas reales
        ];

        try {
            $this->conexion = new PDO($dsn, DB_USER, DB_PASS, $opciones);
        } catch (PDOException $e) {
            throw new RuntimeException(
                'No se pudo conectar a la base de datos: ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }
    }

    /** Devuelve la única instancia (la crea si aún no existe) */
    public static function getInstance(): Database
    {
        if (self::$instancia === null) {
            self::$instancia = new Database();
        }
        return self::$instancia;
    }

    /** Devuelve el objeto PDO para ejecutar consultas */
    public function getConnection(): PDO
    {
        return $this->conexion;
    }

    /** Evita que la instancia se clone */
    private function __clone() {}

    /** Evita que la instancia se reconstruya con unserialize() */
    public function __wakeup()
    {
        throw new LogicException('No se puede deserializar un Singleton.');
    }
}