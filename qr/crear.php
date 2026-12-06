<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirRol(['admin', 'operativo']);

$volver = BASE_URL . 'qr/index.php';

// Solo se acepta el envío del formulario (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $volver);
    exit;
}

$nivelRecibido = $_POST['nivel_id'] ?? '';
$idsNiveles    = array_map('intval', array_column((new Nivel())->obtenerTodosConTema(), 'id'));

if (!Validador::entero($nivelRecibido, 1) || !in_array((int) $nivelRecibido, $idsNiveles, true)) {
    Sesion::flash('error', 'Elige el tema y el nivel para el QR.');
} else {
    (new QrSet())->crear((int) $nivelRecibido);
    Sesion::flash('exito', 'Código QR creado correctamente.');
    $volver .= '?nuevo=1';
}

header('Location: ' . $volver);
exit;