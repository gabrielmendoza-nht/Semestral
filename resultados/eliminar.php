<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirRol(['admin', 'operativo']);

$volver = BASE_URL . 'resultados/index.php';

// Solo se acepta el envío del formulario (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $volver);
    exit;
}

$modelo = new ResultadoImagen();

$idRecibido = $_POST['id'] ?? '';
if (!Validador::entero($idRecibido, 1)) {
    Sesion::flash('error', 'El registro solicitado no es válido.');
    header('Location: ' . $volver);
    exit;
}
$id = (int) $idRecibido;

$registro = $modelo->obtenerPorId($id);
if (!$registro) {
    Sesion::flash('error', 'No se encontró ese registro.');
} else {
    $modelo->eliminar($id);
    SubidaImagen::borrar($registro['imagen']);
    Sesion::flash('exito', 'Imagen de resultado eliminada correctamente.');
}

header('Location: ' . $volver);
exit;