<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirRol(['admin', 'operativo']);

$volver = BASE_URL . 'premios/index.php';
$modelo = new Premio();

// ---- 1) Validar el id de la dirección (?id=2) ----
$idRecibido = $_GET['id'] ?? '';
if (!Validador::entero($idRecibido, 1)) {
    Sesion::flash('error', 'El premio solicitado no es válido.');
    header('Location: ' . $volver);
    exit;
}
$id = (int) $idRecibido;

// ---- 2) Buscar el premio ----
$premio = $modelo->obtenerPorId($id);
if (!$premio) {
    Sesion::flash('error', 'No se encontró ese premio.');
    header('Location: ' . $volver);
    exit;
}

// Niveles agrupados por tema para el selector
$niveles   = (new Nivel())->obtenerTodosConTema();
$agrupados = [];
foreach ($niveles as $n) {
    $agrupados[$n['tema']][] = $n;
}

// ---- 3) Formulario lleno con lo guardado ----
$errores = [];
$datos   = [
    'nivel_id' => (int) $premio['theme_level_id'],
    'nombre'   => $premio['nombre'],
    'puntos'   => (int) $premio['puntos'],
    'activo'   => (int) $premio['activo'],
];

// ---- 4) Si se envió el formulario ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos['nivel_id'] = is_string($_POST['nivel_id'] ?? null) ? $_POST['nivel_id'] : '';
    $datos['nombre']   = Validador::limpiar(is_string($_POST['nombre'] ?? null) ? $_POST['nombre'] : '');
    $datos['puntos']   = is_string($_POST['puntos'] ?? null) ? $_POST['puntos'] : '';
    $datos['activo']   = isset($_POST['activo']) ? 1 : 0;

    // ---- Nivel (se excluye el propio premio al buscar repetidos) ----
    $idsNiveles = array_map('intval', array_column($niveles, 'id'));
    if (!Validador::entero($datos['nivel_id'], 1) || !in_array((int) $datos['nivel_id'], $idsNiveles, true)) {
        $errores[] = 'Elige el tema y el nivel que premia.';
    } elseif ($modelo->existeNivel((int) $datos['nivel_id'], $id)) {
        $errores[] = 'Ese nivel ya tiene otro premio asignado.';
    }

    // ---- Nombre ----
    if (!Validador::requerido($datos['nombre'])) {
        $errores[] = 'El nombre del premio es obligatorio.';
    } elseif (!Validador::longitud($datos['nombre'], 2, 80)) {
        $errores[] = 'El nombre del premio debe tener entre 2 y 80 caracteres.';
    }

    // ---- Puntos ----
    if (!Validador::entero($datos['puntos'], 1, 1000)) {
        $errores[] = 'Los puntos deben ser un número entre 1 y 1000.';
    }

    // ---- Imagen nueva (opcional al editar) ----
    $rutaNueva = null;
    if (empty($errores) && SubidaImagen::hayArchivo($_FILES['imagen'] ?? [])) {
        try {
            $rutaNueva = SubidaImagen::guardar($_FILES['imagen'], 'premios');
        } catch (InvalidArgumentException $e) {
            $errores[] = $e->getMessage();
        }
    }

    // ---- Si todo está bien, se actualiza ----
    if (empty($errores)) {
        try {
            $modelo->actualizar($id, [
                'nivel_id' => (int) $datos['nivel_id'],
                'nombre'   => $datos['nombre'],
                'puntos'   => (int) $datos['puntos'],
                'activo'   => $datos['activo'],
                'imagen'   => $rutaNueva,   // null = conserva la imagen actual
            ]);
        } catch (Throwable $e) {
            SubidaImagen::borrar($rutaNueva);
            throw $e;
        }

        // Si se cambió la imagen, se borra la anterior
        if ($rutaNueva !== null) {
            SubidaImagen::borrar($premio['imagen']);
        }

        Sesion::flash('exito', 'Premio actualizado correctamente.');
        header('Location: ' . $volver);
        exit;
    }
}

$tituloPagina      = 'Editar premio';
$accionForm        = 'editar.php?id=' . $id;
$textoBoton        = 'Guardar cambios';
$imagenActual      = $premio['imagen'];
$imagenObligatoria = false;

require_once __DIR__ . '/../views/partials/header.php';
?>

<div class="encabezado-pagina">
    <h2>Editar premio</h2>
</div>

<?php if (!empty($errores)): ?>
    <div class="alerta alerta-error">
        <ul>
            <?php foreach ($errores as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../views/partials/form_premio.php'; ?>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>