<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirRol(['admin', 'operativo']);

$volver = BASE_URL . 'qr/index.php';

// Solo se acepta el envío del formulario (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $volver);
    exit;
}

$modelo     = new QrSet();
$idRecibido = $_POST['id'] ?? '';

if (!Validador::entero($idRecibido, 1) || !($qr = $modelo->obtenerPorId((int) $idRecibido))) {
    Sesion::flash('error', 'No se encontró ese código QR.');
} else {
    // Si estaba activo pasa a inactivo, y al revés. No se borra nada.
    $nuevo = ((int) $qr['activo'] === 1) ? 0 : 1;
    $modelo->cambiarEstado((int) $qr['id'], $nuevo);
    Sesion::flash('exito', $nuevo === 1 ? 'Código QR activado.' : 'Código QR desactivado.');
}

header('Location: ' . $volver);
exit;