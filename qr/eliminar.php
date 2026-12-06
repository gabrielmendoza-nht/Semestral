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

if (!Validador::entero($idRecibido, 1) || !$modelo->obtenerPorId((int) $idRecibido)) {
    Sesion::flash('error', 'No se encontró ese código QR.');
} else {
    $modelo->eliminar((int) $idRecibido);
    Sesion::flash('exito', 'Código QR eliminado correctamente.');
}

header('Location: ' . $volver);
exit;