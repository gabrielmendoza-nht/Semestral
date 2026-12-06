<?php
require_once __DIR__ . '/config/config.php';

Sesion::iniciar();

// Si ya inició sesión, no necesita ver el login
if (Sesion::estaLogueado()) {
    header('Location: ' . BASE_URL . 'panel.php');
    exit;
}

$errores = [];
$correo  = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $correo   = Validador::sanitizar($_POST['correo'] ?? '');
    $password = $_POST['password'] ?? '';

    // ---- Validaciones ----
    if (!Validador::requerido($correo)) {
        $errores[] = 'Escribe tu correo.';
    } elseif (!Validador::correo($correo)) {
        $errores[] = 'El correo no tiene un formato válido.';
    }

    if (!Validador::requerido($password)) {
        $errores[] = 'Escribe tu contraseña.';
    }

    // ---- Si todo está bien, se verifica en la base de datos ----
    if (empty($errores)) {
        $usuario = (new Usuario())->verificarLogin($correo, $password);

        if ($usuario) {
            Sesion::login($usuario);
            header('Location: ' . Sesion::tomarDestino());
            exit;
        }

        $errores[] = 'Correo o contraseña incorrectos, o tu usuario está inactivo.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión | Sistema de Trivias</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/estilos.css">
</head>
<body class="fondo-login">

    <main class="tarjeta-login">
        <div class="gatito-login">
            <?php include __DIR__ . '/views/partials/gatito.php'; ?>
        </div>
        <h1>Sistema de Trivias</h1>
        <p class="subtitulo">Inicia sesión para continuar</p>

        <?php if (!empty($errores)): ?>
            <div class="alerta alerta-error">
                <ul>
                    <?php foreach ($errores as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="login.php" novalidate>
            <label for="correo">Correo</label>
            <input type="email" id="correo" name="correo"
                   value="<?= htmlspecialchars($correo, ENT_QUOTES, 'UTF-8', false) ?>"
                   placeholder="correo@ejemplo.com" autofocus>

            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" placeholder="Tu contraseña">

            <button type="submit" class="boton">Entrar</button>
        </form>

        <a href="registro.php" class="enlace-suave">¿Eres nuevo? Crea tu cuenta de jugador ✦</a>
        <a href="index.php" class="enlace-suave enlace-tenue">← Volver al inicio</a>
    </main>

</body>
</html>