
<?php
// Carga la configuración general del sistema y las clases necesarias.
require_once __DIR__ . '/../config/config.php';

// Verifica que el usuario haya iniciado sesión para poder acceder.
Sesion::exigirLogin();

// Obtiene los datos del usuario que inició sesión.
$yo      = Sesion::usuario();

// Comprueba si el usuario actual tiene el rol de administrador.
$esAdmin = ($yo['rol'] === 'admin');

// Define la dirección a la que regresará el usuario al finalizar la operación.
$volver  = BASE_URL . 'avatares/index.php';

// Crea el objeto que permite realizar operaciones con los avatares.
$modelo  = new Avatar();

// ---- 1) Validar el id de la dirección (?id=4) ----

// Obtiene el ID del avatar enviado mediante la URL.
$idRecibido = $_GET['id'] ?? '';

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

// ---- 2) Buscarlo y comprobar que es mío (o que soy administrador) ----

// Busca el avatar en la base de datos utilizando su ID.
$avatar = $modelo->obtenerPorId($id);

// Comprueba que el avatar exista y que el usuario tenga permiso para editarlo.
// Los administradores pueden editar cualquier avatar.
// Los demás usuarios únicamente pueden editar sus propios avatares.
if (!$avatar || (!$esAdmin && (int) $avatar['user_id'] !== (int) $yo['id'])) {

    // Muestra un mensaje si el avatar no existe o el usuario no tiene permiso.
    Sesion::flash('error', 'No se encontró ese avatar.');

    // Regresa al listado de avatares.
    header('Location: ' . $volver);
    exit;
}

// ---- 3) Formulario lleno con lo guardado ----

// Inicializa el arreglo donde se almacenarán los errores de validación.
$errores = [];

// Carga los datos actuales del avatar para mostrarlos en el formulario.
// El nombre y el estado se obtienen directamente de la base de datos.
$datos   = ['nombre' => $avatar['nombre'], 'activo' => (int) $avatar['activo']];

// ---- 4) Si se envió el formulario ----

// Comprueba si el formulario fue enviado mediante el método POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Obtiene y limpia el nuevo nombre del avatar.
    // También comprueba que el valor recibido sea una cadena de texto.
    $datos['nombre'] = Validador::limpiar(is_string($_POST['nombre'] ?? null) ? $_POST['nombre'] : '');

    // Comprueba si la casilla de activo está marcada.
    // Si está marcada, el avatar queda activo (1); de lo contrario, inactivo (0).
    $datos['activo'] = isset($_POST['activo']) ? 1 : 0;

    // Comprueba que el nombre del avatar no esté vacío.
    if (!Validador::requerido($datos['nombre'])) {
        $errores[] = 'El nombre del avatar es obligatorio.';

    // Comprueba que el nombre tenga entre 2 y 60 caracteres.
    } elseif (!Validador::longitud($datos['nombre'], 2, 60)) {
        $errores[] = 'El nombre del avatar debe tener entre 2 y 60 caracteres.';
    }

    // ---- Imagen nueva (opcional al editar) ----

    // Inicializa la variable donde se almacenará la ruta de la nueva imagen.
    $rutaNueva = null;

    // Comprueba que no existan errores y que el usuario haya seleccionado una nueva imagen.
    if (empty($errores) && SubidaImagen::hayArchivo($_FILES['imagen'] ?? [])) {
        try {
            // Guarda la nueva imagen en la carpeta destinada a los avatares.
            $rutaNueva = SubidaImagen::guardar($_FILES['imagen'], 'avatares');

        // Captura los errores relacionados con la validación o subida de la imagen.
        } catch (InvalidArgumentException $e) {
            $errores[] = $e->getMessage();
        }
    }

    // Comprueba que no existan errores antes de actualizar el avatar.
    if (empty($errores)) {
        try {
            // Envía los nuevos datos al modelo para actualizar el avatar.
            $modelo->actualizar($id, [
                'nombre' => $datos['nombre'],  // Nuevo nombre del avatar.
                'activo' => $datos['activo'],  // Nuevo estado del avatar.
                'imagen' => $rutaNueva,        // null = conserva la imagen actual.
            ]);

        // Si ocurre un error durante la actualización, se ejecuta este bloque.
        } catch (Throwable $e) {
            // Elimina la nueva imagen para evitar que quede almacenada sin estar asociada al avatar.
            SubidaImagen::borrar($rutaNueva);

            // Vuelve a lanzar el error para que pueda ser atendido por el sistema.
            throw $e;
        }

        // Comprueba si realmente se subió una imagen nueva.
        if ($rutaNueva !== null) {
            // Si existe una nueva imagen, elimina la anterior para evitar archivos innecesarios.
            SubidaImagen::borrar($avatar['imagen']);   // se borra la imagen anterior
        }

        // Muestra un mensaje indicando que el avatar se actualizó correctamente.
        Sesion::flash('exito', 'Avatar actualizado correctamente.');

        // Regresa al listado de avatares.
        header('Location: ' . $volver);
        exit;
    }
}

// Configura los datos que utilizará la vista del formulario.
$tituloPagina      = 'Editar avatar';       // Título que aparece en la página.
$accionForm        = 'editar.php?id=' . $id; // Archivo al que se envían los datos, incluyendo el ID.
$textoBoton        = 'Guardar cambios';     // Texto que aparece en el botón.
$imagenActual      = $avatar['imagen'];     // Ruta de la imagen que tiene actualmente el avatar.
$imagenObligatoria = false;                 // Indica que no es obligatorio subir otra imagen.

// Incluye el encabezado general de la página.
require_once __DIR__ . '/../views/partials/header.php';
?>

<!-- Encabezado visual de la página -->
<div class="encabezado-pagina">
    <h2>Editar avatar</h2>
</div>

<!-- Comprueba si existen errores de validación para mostrarlos al usuario. -->
<?php if (!empty($errores)): ?>
    <div class="alerta alerta-error">
        <ul>
            <!-- Recorre todos los errores y los muestra en una lista. -->
            <?php foreach ($errores as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<!-- Incluye el formulario reutilizable para editar un avatar. -->
<?php require __DIR__ . '/../views/partials/form_avatar.php'; ?>

<!-- Incluye el pie de página y los scripts generales del sistema. -->
<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>
