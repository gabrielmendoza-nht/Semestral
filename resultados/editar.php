<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirRol(['admin', 'operativo']);

$volver = BASE_URL . 'resultados/index.php';
$modelo = new ResultadoImagen();

// ---- 1) Validar el id de la dirección ----
$idRecibido = $_GET['id'] ?? '';
if (!Validador::entero($idRecibido, 1)) {
    Sesion::flash('error', 'El registro solicitado no es válido.');
    header('Location: ' . $volver);
    exit;
}
$id = (int) $idRecibido;

// ---- 2) Buscarlo ----
$registro = $modelo->obtenerPorId($id);
if (!$registro) {
    Sesion::flash('error', 'No se encontró ese registro.');
    header('Location: ' . $volver);
    exit;
}

// ---- 3) Formulario lleno con lo guardado ----
$errores = [];
$datos   = [
    'min_aciertos' => (int) $registro['min_aciertos'],
    'max_aciertos' => (int) $registro['max_aciertos'],
    'mensaje'      => (string) $registro['mensaje'],
];

// ---- 4) Si se envió el formulario ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos['min_aciertos'] = is_string($_POST['min_aciertos'] ?? null) ? $_POST['min_aciertos'] : '';
    $datos['max_aciertos'] = is_string($_POST['max_aciertos'] ?? null) ? $_POST['max_aciertos'] : '';
    $datos['mensaje']      = Validador::limpiar(is_string($_POST['mensaje'] ?? null) ? $_POST['mensaje'] : '');

    $minOk = Validador::entero($datos['min_aciertos'], 0, 50);
    $maxOk = Validador::entero($datos['max_aciertos'], 0, 50);

    if (!$minOk || !$maxOk) {
        $errores[] = 'Los aciertos deben ser números entre 0 y 50.';
    } elseif ((int) $datos['min_aciertos'] > (int) $datos['max_aciertos']) {
        $errores[] = 'El mínimo no puede ser mayor que el máximo.';
    } elseif ($modelo->haySolape((int) $datos['min_aciertos'], (int) $datos['max_aciertos'], $id)) {
        $errores[] = 'Ese rango de aciertos se cruza con otra imagen ya registrada.';
    }

    if ($datos['mensaje'] !== '' && !Validador::longitud($datos['mensaje'], 1, 150)) {
        $errores[] = 'El mensaje no puede pasar de 150 caracteres.';
    }

    // ---- Imagen nueva (opcional al editar) ----
    $rutaNueva = null;
    if (empty($errores) && SubidaImagen::hayArchivo($_FILES['imagen'] ?? [])) {
        try {
            $rutaNueva = SubidaImagen::guardar($_FILES['imagen'], 'resultados');
        } catch (InvalidArgumentException $e) {
            $errores[] = $e->getMessage();
        }
    }

    if (empty($errores)) {
        try {
            $modelo->actualizar($id, [
                'min_aciertos' => (int) $datos['min_aciertos'],
                'max_aciertos' => (int) $datos['max_aciertos'],
                'mensaje'      => $datos['mensaje'],
                'imagen'       => $rutaNueva,   // null = conserva la imagen actual
            ]);
        } catch (Throwable $e) {
            SubidaImagen::borrar($rutaNueva);
            throw $e;
        }

        if ($rutaNueva !== null) {
            SubidaImagen::borrar($registro['imagen']);
        }

        Sesion::flash('exito', 'Imagen de resultado actualizada correctamente.');
        header('Location: ' . $volver);
        exit;
    }
}

$tituloPagina      = 'Editar imagen de resultado';
$accionForm        = 'editar.php?id=' . $id;
$textoBoton        = 'Guardar cambios';
$imagenActual      = $registro['imagen'];
$imagenObligatoria = false;

require_once __DIR__ . '/../views/partials/header.php';
?>

<div class="encabezado-pagina">
    <h2>Editar imagen de resultado</h2>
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

<?php require __DIR__ . '/../views/partials/form_resultado.php'; ?>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>