<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirRol(['admin', 'operativo']);

$volver = BASE_URL . 'preguntas/index.php';

// Solo se acepta el envío del formulario (POST)
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $volver);
    exit;
}

$modelo = new Pregunta();

$idRecibido = $_POST['id'] ?? '';
if (!Validador::entero($idRecibido, 1)) {
    Sesion::flash('error', 'La pregunta solicitada no es válida.');
    header('Location: ' . $volver);
    exit;
}
$id = (int) $idRecibido;

if (!$modelo->obtenerPorId($id)) {
    Sesion::flash('error', 'No se encontró esa pregunta.');
} else {
    $modelo->eliminar($id);
    Sesion::flash('exito', 'Pregunta eliminada correctamente.');
}

header('Location: ' . $volver);
exit;