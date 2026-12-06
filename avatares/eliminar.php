<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirLogin();

$volver = BASE_URL . 'avatares/index.php';

// Solo se acepta el envío del formulario (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $volver);
    exit;
}

$yo      = Sesion::usuario();
$esAdmin = ($yo['rol'] === 'admin');
$modelo  = new Avatar();

$idRecibido = $_POST['id'] ?? '';
if (!Validador::entero($idRecibido, 1)) {
    Sesion::flash('error', 'El avatar solicitado no es válido.');
    header('Location: ' . $volver);
    exit;
}
$id = (int) $idRecibido;

$avatar = $modelo->obtenerPorId($id);
if (!$avatar || (!$esAdmin && (int) $avatar['user_id'] !== (int) $yo['id'])) {
    Sesion::flash('error', 'No se encontró ese avatar.');
} else {
    $modelo->eliminar($id);
    SubidaImagen::borrar($avatar['imagen']);   // también se borra la imagen del disco
    Sesion::flash('exito', 'Avatar eliminado correctamente.');
}

header('Location: ' . $volver);
exit;