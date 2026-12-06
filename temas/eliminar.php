<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirRol(['admin', 'operativo']);

$volver = BASE_URL . 'temas/index.php';

// Solo se acepta el envío del formulario (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $volver);
    exit;
}

$modelo = new Tema();

$idRecibido = $_POST['id'] ?? '';
if (!Validador::entero($idRecibido, 1)) {
    Sesion::flash('error', 'El tema solicitado no es válido.');
    header('Location: ' . $volver);
    exit;
}
$id = (int) $idRecibido;

$tema = $modelo->obtenerPorId($id);
if (!$tema) {
    Sesion::flash('error', 'No se encontró ese tema.');
} else {
    $modelo->eliminar($id);
    SubidaImagen::borrar($tema['imagen']);   // también se borra su imagen del disco
    Sesion::flash('exito', 'Tema eliminado correctamente.');
}

header('Location: ' . $volver);
exit;