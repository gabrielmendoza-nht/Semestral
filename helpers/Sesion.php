<?php
/**
 * Sesion
 * Maneja la sesión del usuario: iniciar, proteger páginas y cerrar sesión.
 */
class Sesion
{
    /** Inicia la sesión si aún no está iniciada */
    public static function iniciar(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /** Guarda al usuario en la sesión después de un login correcto */
    public static function login(array $usuario): void
    {
        self::iniciar();
        session_regenerate_id(true);   // evita el robo de sesión (session fixation)
        $_SESSION['usuario'] = $usuario;
    }

    /** ¿Hay un usuario con sesión iniciada? */
    public static function estaLogueado(): bool
    {
        self::iniciar();
        return isset($_SESSION['usuario']);
    }

    /** Devuelve los datos del usuario en sesión (o null) */
    public static function usuario(): ?array
    {
        self::iniciar();
        return $_SESSION['usuario'] ?? null;
    }

    /** Protege una página: si no hay sesión, manda al login */
    public static function exigirLogin(): void
    {
        if (!self::estaLogueado()) {
            header('Location: ' . BASE_URL . 'login.php');
            exit;
        }
    }

    /** Protege una página por rol, por ejemplo exigirRol(['admin']) */
    public static function exigirRol(array $roles): void
    {
        self::exigirLogin();
        if (!in_array(self::usuario()['rol'], $roles, true)) {
            http_response_code(403);
            exit('No tienes permiso para ver esta página.');
        }
    }

    /** Guarda un mensaje para mostrarlo UNA vez en la siguiente página */
    public static function flash(string $tipo, string $mensaje): void
    {
        self::iniciar();
        $_SESSION['flash'] = ['tipo' => $tipo, 'mensaje' => $mensaje];
    }

    /** Devuelve el mensaje guardado y lo borra para que no se repita */
    public static function obtenerFlash(): ?array
    {
        self::iniciar();
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash;
    }

    /** Guarda en la sesión la partida en curso (la lee jugar/pregunta.php) */
    public static function iniciarPartida(int $partidaId, array $preguntas): void
    {
        self::iniciar();
        $_SESSION['juego'] = [
            'partida_id'  => $partidaId,
            'preguntas'   => array_values($preguntas),
            'indice'      => 0,
            'feedback'    => null,
            'mostrada_en' => null,
        ];
    }

    /** Recuerda a qué página volver después de iniciar sesión (por ejemplo, un QR) */
    public static function guardarDestino(string $ruta): void
    {
        self::iniciar();
        $_SESSION['destino'] = ltrim($ruta, '/');
    }

    /** Devuelve la dirección guardada (y la borra). Si no hay, devuelve el panel */
    public static function tomarDestino(): string
    {
        self::iniciar();
        $ruta = $_SESSION['destino'] ?? '';
        unset($_SESSION['destino']);

        // Solo rutas internas y simples: evita redirecciones a otros sitios
        if (!is_string($ruta) || $ruta === '' || !preg_match('/^[a-z0-9_\/]+\.php(\?t=[a-f0-9]{32})?$/i', $ruta)) {
            return BASE_URL . 'panel.php';
        }
        return BASE_URL . $ruta;
    }

    /** Cierra la sesión por completo */
    public static function logout(): void
    {
        self::iniciar();
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }

        session_destroy();
    }
}