<?php
require_once __DIR__ . '/config/config.php';
Sesion::iniciar();

echo 'ID de sesión: ' . session_id() . '<br>';
echo '¿Logueado?: ' . (Sesion::estaLogueado() ? 'Sí' : 'No') . '<br>';
echo 'Cookies recibidas:<pre>' . htmlspecialchars(print_r($_COOKIE, true)) . '</pre>';