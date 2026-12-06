<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirRol(['admin']);

$volver = BASE_URL . 'usuarios/index.php';

// Solo se acepta el envío del formulario (POST), nunca entrando por la dirección
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $volver);
    exit;
}

$yo     = Sesion::usuario();
$modelo = new Usuario();

$idRecibido = $_POST['id'] ?? '';
if (!Validador::entero($idRecibido, 1)) {
    Sesion::flash('error', 'El usuario solicitado no es válido.');
    header('Location: ' . $volver);
    exit;
}
$id = (int) $idRecibido;

// Nadie puede eliminarse a sí mismo
if ($id === (int) $yo['id']) {
    Sesion::flash('error', 'No puedes eliminar tu propio usuario.');
    header('Location: ' . $volver);
    exit;
}

$usuario = $modelo->obtenerPorId($id);
if (!$usuario || $usuario['rol'] === 'jugador') {
    Sesion::flash('error', 'No se encontró ese usuario administrativo.');
} else {
    $modelo->eliminar($id);
    Sesion::flash('exito', 'Usuario eliminado correctamente.');
}

header('Location: ' . $volver);
exit;