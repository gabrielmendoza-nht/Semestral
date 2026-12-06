<?php
require_once __DIR__ . '/config/config.php';

Sesion::iniciar();

// El token llega por la dirección (?t=...) al escanear, o por el formulario al empezar
$token = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = is_string($_POST['t'] ?? null) ? $_POST['t'] : '';
} else {
    $token = is_string($_GET['t'] ?? null) ? $_GET['t'] : '';
}

// Un token válido son exactamente 32 letras minúsculas/números
$formatoValido = (bool) preg_match('/^[a-f0-9]{32}$/', $token);
$qr            = $formatoValido ? (new QrSet())->obtenerPorToken($token) : null;
$logueado      = Sesion::estaLogueado();
$error         = '';

// ---- El jugador pulsó "Empezar": se crea la partida de ese set ----
if ($qr && $logueado && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $yo      = Sesion::usuario();
    $partida = new Partida();
    $juego   = $partida->iniciar((int) $yo['id'], (int) $qr['nivel_id']);

    if (!empty($juego['preguntas'])) {
        Sesion::iniciarPartida($juego['partida_id'], $juego['preguntas']);
        header('Location: ' . BASE_URL . 'jugar/pregunta.php');
        exit;
    }
    $error = 'Este set todavía no tiene preguntas. ¡Vuelve pronto!';
}

// ---- Si aún no inició sesión, se recuerda este QR para volver después de entrar ----
if ($qr && !$logueado) {
    Sesion::guardarDestino('qr.php?t=' . $token);
}

$cantidad = $qr ? min(PREGUNTAS_POR_PARTIDA, (int) $qr['total_preguntas']) : 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Código QR | Sistema de Trivias</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/estilos.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/qr.css">
</head>
<body class="fondo-login">

    <main class="tarjeta-login">
        <div class="gatito-login">
            <?php include __DIR__ . '/views/partials/gatito.php'; ?>
        </div>

        <?php if (!$qr): ?>

            <h1>Código no válido</h1>
            <p class="subtitulo">Este código QR no existe o ya no está activo.</p>
            <a href="index.php" class="boton">Ir al inicio</a>

        <?php else: ?>

            <h1>¡Entraste con un QR!</h1>
            <p class="subtitulo">Tienes un set de preguntas esperándote</p>

            <div class="qr-resumen">
                <strong><?= e($qr['tema']) ?></strong>
                <span class="insignia insignia-multiple"><?= e($qr['nivel']) ?></span>
                <small>Responderás <?= $cantidad ?> pregunta<?= $cantidad === 1 ? '' : 's' ?></small>
            </div>

            <?php if ($error !== ''): ?>
                <div class="alerta alerta-error"><?= e($error) ?></div>
            <?php endif; ?>

            <?php if ($logueado): ?>
                <form method="post" action="qr.php">
                    <input type="hidden" name="t" value="<?= e($token) ?>">
                    <button type="submit" class="boton">▶ Empezar a jugar</button>
                </form>
            <?php else: ?>
                <a href="login.php" class="boton">Iniciar sesión</a>
                <a href="registro.php" class="enlace-suave">¿Eres nuevo? Crea tu cuenta de jugador ✦</a>
                <p class="nota nota-centro">Después de entrar volverás aquí automáticamente.</p>
            <?php endif; ?>

        <?php endif; ?>
    </main>

</body>
</html>