<?php
// Carga la configuración general del sistema y las clases necesarias.
require_once __DIR__ . '/../config/config.php';

// Permite el acceso únicamente a los usuarios con rol administrador u operativo.
Sesion::exigirRol(['admin', 'operativo']);

// Crea el objeto que permite realizar operaciones con los premios.
$modelo  = new Premio();

// Obtiene todos los niveles registrados junto con el tema al que pertenecen.
$niveles = (new Nivel())->obtenerTodosConTema();

// Un premio pertenece a un nivel, así que debe existir al menos un tema.
if (empty($niveles)) {
    // Muestra un mensaje de error si todavía no existen temas o niveles.
    Sesion::flash('error', 'Primero crea al menos un tema para poder registrar premios.');

    // Redirige al usuario a la sección de temas.
    header('Location: ' . BASE_URL . 'temas/index.php');
    exit;
}

// Niveles agrupados por tema para mostrarlos organizados en el selector del formulario.
$agrupados = [];
foreach ($niveles as $n) {
    // Utiliza el nombre del tema como índice y agrega sus niveles correspondientes.
    $agrupados[$n['tema']][] = $n;
}

// Arreglo donde se almacenan los errores encontrados durante la validación.
$errores = [];

// Valores iniciales que tendrá el formulario antes de que el usuario lo complete.
$datos   = ['nivel_id' => '', 'nombre' => '', 'puntos' => 100, 'activo' => 1];

// Comprueba si el formulario fue enviado mediante el método POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Obtiene el nivel seleccionado y comprueba que el valor recibido sea una cadena.
    $datos['nivel_id'] = is_string($_POST['nivel_id'] ?? null) ? $_POST['nivel_id'] : '';

    // Obtiene y limpia el nombre del premio para evitar datos no deseados.
    $datos['nombre']   = Validador::limpiar(is_string($_POST['nombre'] ?? null) ? $_POST['nombre'] : '');

    // Obtiene la cantidad de puntos ingresada.
    $datos['puntos']   = is_string($_POST['puntos'] ?? null) ? $_POST['puntos'] : '';

    // Si el usuario marcó la casilla, el premio queda activo (1); de lo contrario, inactivo (0).
    $datos['activo']   = isset($_POST['activo']) ? 1 : 0;

    // ---- Tema y nivel (y que ese nivel no tenga ya un premio) ----

    // Obtiene los ID de todos los niveles disponibles y los convierte a números enteros.
    $idsNiveles = array_map('intval', array_column($niveles, 'id'));

    // Comprueba que el nivel sea un número entero válido y que pertenezca a los niveles existentes.
    if (!Validador::entero($datos['nivel_id'], 1) || !in_array((int) $datos['nivel_id'], $idsNiveles, true)) {
        $errores[] = 'Elige el tema y el nivel que premia.';

    // Comprueba que el nivel seleccionado todavía no tenga un premio asignado.
    } elseif ($modelo->existeNivel((int) $datos['nivel_id'])) {
        $errores[] = 'Ese nivel ya tiene un premio asignado.';
    }

    // ---- Nombre ----

    // Comprueba que el nombre del premio no esté vacío.
    if (!Validador::requerido($datos['nombre'])) {
        $errores[] = 'El nombre del premio es obligatorio.';

    // Comprueba que el nombre tenga entre 2 y 80 caracteres.
    } elseif (!Validador::longitud($datos['nombre'], 2, 80)) {
        $errores[] = 'El nombre del premio debe tener entre 2 y 80 caracteres.';
    }

    // ---- Puntos ----

    // Comprueba que los puntos sean un número entero entre 1 y 1000.
    if (!Validador::entero($datos['puntos'], 1, 1000)) {
        $errores[] = 'Los puntos deben ser un número entre 1 y 1000.';
    }

    // ---- Imagen: en un premio es OBLIGATORIA ----

    // Comprueba si el usuario seleccionó un archivo de imagen.
    $hayImagen = SubidaImagen::hayArchivo($_FILES['imagen'] ?? []);

    // Si no se seleccionó ninguna imagen, agrega un error.
    if (!$hayImagen) {
        $errores[] = 'La imagen del premio es obligatoria.';
    }

    // La imagen solo se sube si todo lo demás está bien.

    // Inicializa la variable donde se guardará la ruta de la imagen.
    $rutaImagen = null;

    // Comprueba que no existan errores y que se haya seleccionado una imagen.
    if (empty($errores) && $hayImagen) {
        try {
            // Guarda la imagen en la carpeta destinada a los premios.
            $rutaImagen = SubidaImagen::guardar($_FILES['imagen'], 'premios');

        // Captura los errores relacionados con la validación o subida de la imagen.
        } catch (InvalidArgumentException $e) {
            $errores[] = $e->getMessage();
        }
    }

    // ---- Si todo está bien, se guarda ----

    // Comprueba que no existan errores antes de registrar el premio.
    if (empty($errores)) {
        try {
            // Envía los datos del premio al modelo para guardarlos en la base de datos.
            $modelo->crear([
                'nivel_id' => (int) $datos['nivel_id'],
                'nombre'   => $datos['nombre'],
                'imagen'   => $rutaImagen,
                'puntos'   => (int) $datos['puntos'],
                'activo'   => $datos['activo'],
            ]);

        // Si ocurre un error al guardar el premio, se ejecuta este bloque.
        } catch (Throwable $e) {
            // Elimina la imagen subida para evitar que quede almacenada sin estar asociada a un premio.
            SubidaImagen::borrar($rutaImagen);

            // Vuelve a lanzar el error para que pueda ser atendido por el sistema.
            throw $e;
        }

        // Muestra un mensaje indicando que el premio se creó correctamente.
        Sesion::flash('exito', 'Premio creado correctamente.');

        // Redirige al usuario al listado de premios.
        header('Location: ' . BASE_URL . 'premios/index.php');
        exit;
    }
}

// Configura los datos que utilizará la vista del formulario.
$tituloPagina       = 'Nuevo premio';  // Título que aparece en la página.
$accionForm         = 'crear.php';     // Archivo al que se envían los datos.
$textoBoton         = 'Guardar';       // Texto que aparece en el botón.
$imagenActual       = null;            // No existe una imagen anterior porque es un premio nuevo.
$imagenObligatoria  = true;            // Indica que el formulario debe exigir una imagen.

// Incluye el encabezado general de la página.
require_once __DIR__ . '/../views/partials/header.php';
?>

<!-- Encabezado visual de la página -->
<div class="encabezado-pagina">
    <h2>Nuevo premio</h2>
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

<!-- Incluye el formulario reutilizable para registrar un premio. -->
<?php require __DIR__ . '/../views/partials/form_premio.php'; ?>

<!-- Incluye el pie de página y los scripts generales del sistema. -->
<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>
