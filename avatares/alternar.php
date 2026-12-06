<?php
// Carga la configuración general del sistema y las clases necesarias.
require_once __DIR__ . '/../config/config.php';

// Verifica que el usuario haya iniciado sesión para poder acceder.
Sesion::exigirLogin();

// Define la dirección a la que regresará el usuario al finalizar la operación.
$volver = BASE_URL . 'avatares/index.php';

// Solo se acepta el envío del formulario mediante el método POST.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    // Si se intenta acceder de otra manera, redirige al listado de avatares.
    header('Location: ' . $volver);
    exit;
}

// Obtiene los datos del usuario que inició sesión.
$yo      = Sesion::usuario();

// Comprueba si el usuario actual tiene el rol de administrador.
$esAdmin = ($yo['rol'] === 'admin');

// Crea el objeto que permite realizar operaciones con los avatares.
$modelo  = new Avatar();

// Obtiene el ID del avatar enviado desde el formulario.
$idRecibido = $_POST['id'] ?? '';

// Comprueba que el ID recibido sea un número entero válido y mayor o igual a 1.
if (!Validador::entero($idRecibido, 1)) {

    // Muestra un mensaje de error si el ID no es válido.
    Sesion::flash('error', 'El avatar solicitado no es válido.');

    // Regresa al listado de avatares.
    header('Location: ' . $volver);
    exit;
}

// Convierte el ID recibido a un número entero.
$id = (int) $idRecibido;

// Busca el avatar en la base de datos utilizando su ID.
$avatar = $modelo->obtenerPorId($id);

// Comprueba que el avatar exista y que el usuario tenga permiso para modificarlo.
// Los administradores pueden modificar cualquier avatar.
// Los demás usuarios únicamente pueden modificar sus propios avatares.
if (!$avatar || (!$esAdmin && (int) $avatar['user_id'] !== (int) $yo['id'])) {

    // Muestra un mensaje si el avatar no existe o el usuario no tiene permiso.
    Sesion::flash('error', 'No se encontró ese avatar.');

} else {

    // Si estaba activo pasa a inactivo, y al revés. No se borra nada.

    // Comprueba el estado actual del avatar:
    // Si está activo (1), lo cambia a inactivo (0).
    // Si está inactivo (0), lo cambia a activo (1).
    $nuevoEstado = ((int) $avatar['activo'] === 1) ? 0 : 1;

    // Actualiza el estado del avatar en la base de datos.
    $modelo->cambiarEstado($id, $nuevoEstado);

    // Muestra un mensaje dependiendo del nuevo estado del avatar.
    Sesion::flash('exito', $nuevoEstado === 1 ? 'Avatar activado.' : 'Avatar desactivado (sigue guardado).');
}

// Redirige al usuario al listado de avatares.
header('Location: ' . $volver);
exit;