<?php
/**
 * config.php
 * Configuración global del Sistema de Trivias.
 * Se incluye al inicio de cada página: require_once __DIR__ . '/config/config.php';
 */

// ---------- Modo desarrollo: se ven TODOS los errores (Requisito 12) ----------
define('APP_DEBUG', true);

if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

// ---------- Datos de la base de datos (WampServer por defecto) ----------
define('DB_HOST',    'localhost');
define('DB_NAME',    'trivias_db');
define('DB_USER',    'root');
define('DB_PASS',    '');          // En WampServer, root no trae contraseña
define('DB_CHARSET', 'utf8mb4');

// ---------- Ruta base del proyecto ----------
define('BASE_PATH', dirname(__DIR__));

// ---------- Ruta base para URLs (redirecciones, CSS, imágenes) ----------
define('BASE_URL', '/trivias/');

// ---------- Juego: cuántas preguntas tiene cada partida ----------
define('PREGUNTAS_POR_PARTIDA', 5);

// ---------- Atajo para mostrar texto de forma segura en HTML ----------
function e(?string $texto): string
{
    return htmlspecialchars((string) $texto, ENT_QUOTES, 'UTF-8');
}

// ---------- Nombre corto para mostrar a otros jugadores: "Ana Perez" -> "Ana P." ----------
function nombreCorto(string $nombre): string
{
    $partes = preg_split('/\s+/u', trim($nombre)) ?: [];

    if (count($partes) < 2) {
        return $nombre;
    }

    return $partes[0] . ' ' . mb_substr($partes[count($partes) - 1], 0, 1, 'UTF-8') . '.';
}

// ---------- Convierte warnings y notices en excepciones ----------
set_error_handler(function (int $nivel, string $mensaje, string $archivo, int $linea) {
    throw new ErrorException($mensaje, 0, $nivel, $archivo, $linea);
});

// ---------- Muestra cualquier excepción no capturada ----------
set_exception_handler(function (Throwable $e) {
    http_response_code(500);
    echo '<div style="font-family:Arial,sans-serif;max-width:800px;margin:30px auto;'
       . 'padding:20px;border:2px solid #c0392b;border-radius:8px;background:#fdecea;">';
    echo '<h2 style="color:#c0392b;margin-top:0;">Ocurrió un error</h2>';
    if (APP_DEBUG) {
        echo '<p><strong>' . htmlspecialchars($e->getMessage()) . '</strong></p>';
        echo '<p>Archivo: ' . htmlspecialchars($e->getFile())
           . ' | Línea: ' . $e->getLine() . '</p>';
        echo '<pre style="white-space:pre-wrap;">'
           . htmlspecialchars($e->getTraceAsString()) . '</pre>';
    } else {
        echo '<p>Lo sentimos, algo salió mal. Intenta más tarde.</p>';
    }
    echo '</div>';
});

// ---------- Autoload: carga las clases automáticamente por su nombre ----------
spl_autoload_register(function (string $clase) {
    $carpetas = ['config', 'models', 'interfaces', 'helpers', 'controllers'];
    foreach ($carpetas as $carpeta) {
        $ruta = BASE_PATH . '/' . $carpeta . '/' . $clase . '.php';
        if (is_file($ruta)) {
            require_once $ruta;
            return;
        }
    }
});