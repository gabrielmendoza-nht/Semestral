
<?php
// Carga la configuración general del sistema y las clases necesarias.
require_once __DIR__ . '/../config/config.php';

// Verifica que el usuario haya iniciado sesión para poder acceder.
Sesion::exigirLogin();

// Obtiene los datos del usuario que inició sesión.
$yo      = Sesion::usuario();

// Arreglo donde se almacenarán los errores encontrados durante las validaciones.
$errores = [];

// Define los valores iniciales que tendrá el formulario.
$datos   = ['nombre' => '', 'activo' => 1];

// Comprueba si el formulario fue enviado mediante el método POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Obtiene el nombre del avatar y limpia el contenido para evitar datos no deseados.
    // También comprueba que el valor recibido sea una cadena de texto.
    $datos['nombre'] = Validador::limpiar(is_string($_POST['nombre'] ?? null) ? $_POST['nombre'] : '');

    // Comprueba si la casilla de activo está marcada.
    // Si está marcada, el avatar queda activo (1); de lo contrario, inactivo (0).
    $datos['activo'] = isset($_POST['activo']) ? 1 : 0;

    // ---- Nombre ----

    // Comprueba que el nombre del avatar no esté vacío.
    if (!Validador::requerido($datos['nombre'])) {
        $errores[] = 'El nombre del avatar es obligatorio.';

    // Comprueba que el nombre tenga entre 2 y 60 caracteres.
    } elseif (!Validador::longitud($datos['nombre'], 2, 60)) {
        $errores[] = 'El nombre del avatar debe tener entre 2 y 60 caracteres.';
    }

    // ---- Imagen obligatoria ----

    // Comprueba si el usuario seleccionó un archivo de imagen.
    $hayImagen = SubidaImagen::hayArchivo($_FILES['imagen'] ?? []);

    // Si no se seleccionó ninguna imagen, agrega un mensaje de error.
    if (!$hayImagen) {
        $errores[] = 'La imagen del avatar es obligatoria.';
    }

    // La imagen solo se sube si todo lo demás está bien.

    // Inicializa la variable donde se almacenará la ruta de la imagen.
    $rutaImagen = null;

    // Comprueba que no existan errores y que se haya seleccionado una imagen.
    if (empty($errores) && $hayImagen) {
        try {
            // Guarda la imagen seleccionada en la carpeta destinada a los avatares.
            $rutaImagen = SubidaImagen::guardar($_FILES['imagen'], 'avatares');

        // Captura los errores relacionados con la validación o subida de la imagen.
        } catch (InvalidArgumentException $e) {
            $errores[] = $e->getMessage();
        }
    }

    // ---- Si todo está bien, se guarda a nombre del usuario en sesión ----

    // Comprueba que no existan errores antes de registrar el avatar.
    if (empty($errores)) {
        try {
            // Crea un nuevo avatar y lo relaciona con el usuario que inició sesión.
            (new Avatar())->crear([
                'user_id' => (int) $yo['id'],    // ID del usuario propietario del avatar.
                'nombre'  => $datos['nombre'],   // Nombre asignado al avatar.
                'imagen'  => $rutaImagen,       // Ruta donde se guardó la imagen.
                'activo'  => $datos['activo'],  // Estado del avatar: activo o inactivo.
            ]);

        // Si ocurre un error al guardar el avatar, se ejecuta este bloque.
        } catch (Throwable $e) {
            // Elimina la imagen subida para evitar que quede almacenada sin estar asociada a un avatar.
            SubidaImagen::borrar($rutaImagen);

            // Vuelve a lanzar el error para que pueda ser atendido por el sistema.
            throw $e;
        }

        // Muestra un mensaje indicando que el avatar se creó correctamente.
        Sesion::flash('exito', 'Avatar creado correctamente.');

        // Redirige al usuario al listado de avatares.
        header('Location: ' . BASE_URL . 'avatares/index.php');
        exit;
    }
}

// Configura los datos que utilizará la vista del formulario.
$tituloPagina      = 'Nuevo avatar';  // Título que aparece en la página.
$accionForm        = 'crear.php';     // Archivo al que se envían los datos.
$textoBoton        = 'Guardar';       // Texto que aparece en el botón.
$imagenActual      = null;            // No existe una imagen anterior porque es un avatar nuevo.
$imagenObligatoria = true;            // Indica que el formulario debe exigir una imagen.

// Incluye el encabezado general de la página.
require_once __DIR__ . '/../views/partials/header.php';
?>

<!-- Encabezado visual de la página -->
<div class="encabezado-pagina">
    <h2>Nuevo avatar</h2>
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

<!-- Incluye el formulario reutilizable para registrar un avatar. -->
<?php require __DIR__ . '/../views/partials/form_avatar.php'; ?>

<!-- Incluye el pie de página y los scripts generales del sistema. -->
<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>
