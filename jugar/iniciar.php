<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirLogin();

$volver = BASE_URL . 'jugar/index.php';

// Solo se acepta el envío del formulario (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $volver);
    exit;
}

$yo      = Sesion::usuario();
$partida = new Partida();

$nivelRecibido = $_POST['nivel_id'] ?? '';
if (!Validador::entero($nivelRecibido, 1)) {
    Sesion::flash('error', 'El nivel solicitado no es válido.');
    header('Location: ' . $volver);
    exit;
}

// El servidor decide si puede jugarlo (Req. 4): nivel desbloqueado y con preguntas
$nivel = $partida->obtenerNivelJugable((int) $yo['id'], (int) $nivelRecibido);
if ($nivel === null) {
    Sesion::flash('error', 'Ese nivel todavía no está disponible. Aprueba primero el nivel anterior.');
    header('Location: ' . $volver);
    exit;
}

$juego = $partida->iniciar((int) $yo['id'], (int) $nivelRecibido);
if (empty($juego['preguntas'])) {
    Sesion::flash('error', 'Ese nivel todavía no tiene preguntas.');
    header('Location: ' . $volver);
    exit;
}

// Se guarda en la sesión el estado de la partida en curso
Sesion::iniciarPartida($juego['partida_id'], $juego['preguntas']);

header('Location: ' . BASE_URL . 'jugar/pregunta.php');
exit;