<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirRol(['admin', 'operativo']);

$volver = BASE_URL . 'premios/index.php';

// Solo se acepta el envío del formulario (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $volver);
    exit;
}

$modelo = new Premio();

$idRecibido = $_POST['id'] ?? '';
if (!Validador::entero($idRecibido, 1)) {
    Sesion::flash('error', 'El premio solicitado no es válido.');
    header('Location: ' . $volver);
    exit;
}
$id = (int) $idRecibido;

$premio = $modelo->obtenerPorId($id);
if (!$premio) {
    Sesion::flash('error', 'No se encontró ese premio.');
} else {
    $modelo->eliminar($id);
    SubidaImagen::borrar($premio['imagen']);   // también se borra su imagen del disco
    Sesion::flash('exito', 'Premio eliminado correctamente.');
}

header('Location: ' . $volver);
exit;