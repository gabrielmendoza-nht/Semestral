<?php
require_once __DIR__ . '/config/config.php';

Sesion::iniciar();

// Si ya tiene sesión, no necesita registrarse
if (Sesion::estaLogueado()) {
    header('Location: ' . BASE_URL . 'panel.php');
    exit;
}

$modelo  = new Usuario();
$errores = [];
$datos   = ['nombre' => '', 'cedula' => '', 'correo' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lee un campo como texto (si alguien manda un arreglo, queda vacío)
    $leer = fn(string $campo): string => is_string($_POST[$campo] ?? null) ? $_POST[$campo] : '';

    $datos['nombre'] = Validador::nombrePropio($leer('nombre'));
    $datos['cedula'] = mb_strtoupper(Validador::limpiar($leer('cedula')), 'UTF-8');
    $datos['correo'] = mb_strtolower(Validador::limpiar($leer('correo')), 'UTF-8');
    $password        = $leer('password');
    $confirmar       = $leer('confirmar');

    // ---- Nombre ----
    if (!Validador::requerido($datos['nombre'])) {
        $errores[] = 'Escribe tu nombre.';
    } elseif (!Validador::longitud($datos['nombre'], 3, 100)) {
        $errores[] = 'Tu nombre debe tener entre 3 y 100 caracteres.';
    } elseif (!Validador::soloLetras($datos['nombre'])) {
        $errores[] = 'Tu nombre solo puede tener letras y espacios.';
    }

    // ---- Cédula ----
    if (!Validador::requerido($datos['cedula'])) {
        $errores[] = 'Escribe tu cédula.';
    } elseif (!Validador::cedula($datos['cedula'])) {
        $errores[] = 'La cédula solo puede tener letras, números y guiones (de 5 a 20 caracteres).';
    } elseif ($modelo->existeCedula($datos['cedula'])) {
        $errores[] = 'Ya existe una cuenta con esa cédula.';
    }

    // ---- Correo ----
    if (!Validador::requerido($datos['correo'])) {
        $errores[] = 'Escribe tu correo.';
    } elseif (!Validador::correo($datos['correo']) || !Validador::longitud($datos['correo'], 5, 120)) {
        $errores[] = 'El correo no tiene un formato válido.';
    } elseif ($modelo->existeCorreo($datos['correo'])) {
        $errores[] = 'Ya existe una cuenta con ese correo.';
    }

    // ---- Contraseña ----
    if (!Validador::requerido($password)) {
        $errores[] = 'Crea una contraseña.';
    } elseif (!Validador::password($password)) {
        $errores[] = 'La contraseña debe tener mínimo 8 caracteres, con al menos una letra y un número.';
    } elseif ($password !== $confirmar) {
        $errores[] = 'Las contraseñas no coinciden.';
    }

    // ---- Si todo está bien, se crea la cuenta ----
    if (empty($errores)) {
        $modelo->crear([
            'cedula'   => $datos['cedula'],
            'nombre'   => $datos['nombre'],
            'correo'   => $datos['correo'],
            'password' => $password,
            'rol'      => 'jugador',   // SIEMPRE jugador: el rol nunca viene del formulario
            'activo'   => 1,
        ]);

        // Inicia sesión automáticamente
        $usuario = $modelo->verificarLogin($datos['correo'], $password);
        if ($usuario) {
            Sesion::login($usuario);
            Sesion::flash('exito', '¡Tu cuenta está lista! Ya puedes empezar a jugar.');
            header('Location: ' . Sesion::tomarDestino());
            exit;
        }

        header('Location: ' . BASE_URL . 'login.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crear cuenta | Sistema de Trivias</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/estilos.css">
</head>
<body class="fondo-login">

    <main class="tarjeta-login tarjeta-ancha">
        <div class="gatito-login">
            <?php include __DIR__ . '/views/partials/gatito.php'; ?>
        </div>

        <h1>Crea tu cuenta</h1>
        <p class="subtitulo">Regístrate y empieza a jugar</p>

        <?php if (!empty($errores)): ?>
            <div class="alerta alerta-error">
                <ul>
                    <?php foreach ($errores as $error): ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="registro.php" class="formulario" novalidate>
            <div class="grid-2">
                <div>
                    <label for="nombre">Nombre completo</label>
                    <input type="text" id="nombre" name="nombre" value="<?= e($datos['nombre']) ?>"
                           placeholder="Vasti Neiel" maxlength="100" autofocus>
                </div>

                <div>
                    <label for="cedula">Cédula</label>
                    <input type="text" id="cedula" name="cedula" value="<?= e($datos['cedula']) ?>"
                           placeholder="8-123-456" maxlength="20">
                </div>
            </div>

            <label for="correo">Correo</label>
            <input type="email" id="correo" name="correo" value="<?= e($datos['correo']) ?>"
                   placeholder="correo@ejemplo.com" maxlength="120">

            <div class="grid-2">
                <div>
                    <label for="password">Contraseña</label>
                    <input type="password" id="password" name="password" placeholder="Mínimo 8 caracteres">
                </div>

                <div>
                    <label for="confirmar">Confirmar contraseña</label>
                    <input type="password" id="confirmar" name="confirmar" placeholder="Repítela">
                </div>
            </div>
            <p class="nota">Usa al menos 8 caracteres, con una letra y un número.</p>

            <button type="submit" class="boton">Crear mi cuenta</button>
        </form>

        <a href="login.php" class="enlace-suave">¿Ya tienes cuenta? Inicia sesión</a>
        <a href="index.php" class="enlace-suave enlace-tenue">← Volver al inicio</a>
    </main>

</body>
</html>