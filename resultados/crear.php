<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirRol(['admin', 'operativo']);

$modelo  = new ResultadoImagen();
$errores = [];
$datos   = ['min_aciertos' => '', 'max_aciertos' => '', 'mensaje' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos['min_aciertos'] = is_string($_POST['min_aciertos'] ?? null) ? $_POST['min_aciertos'] : '';
    $datos['max_aciertos'] = is_string($_POST['max_aciertos'] ?? null) ? $_POST['max_aciertos'] : '';
    $datos['mensaje']      = Validador::limpiar(is_string($_POST['mensaje'] ?? null) ? $_POST['mensaje'] : '');

    // ---- Rango de aciertos ----
    $minOk = Validador::entero($datos['min_aciertos'], 0, 50);
    $maxOk = Validador::entero($datos['max_aciertos'], 0, 50);

    if (!$minOk || !$maxOk) {
        $errores[] = 'Los aciertos deben ser números entre 0 y 50.';
    } elseif ((int) $datos['min_aciertos'] > (int) $datos['max_aciertos']) {
        $errores[] = 'El mínimo no puede ser mayor que el máximo.';
    } elseif ($modelo->haySolape((int) $datos['min_aciertos'], (int) $datos['max_aciertos'])) {
        $errores[] = 'Ese rango de aciertos se cruza con otra imagen ya registrada.';
    }

    // ---- Mensaje (opcional) ----
    if ($datos['mensaje'] !== '' && !Validador::longitud($datos['mensaje'], 1, 150)) {
        $errores[] = 'El mensaje no puede pasar de 150 caracteres.';
    }

    // ---- Imagen obligatoria ----
    $hayImagen = SubidaImagen::hayArchivo($_FILES['imagen'] ?? []);
    if (!$hayImagen) {
        $errores[] = 'La imagen es obligatoria.';
    }

    $rutaImagen = null;
    if (empty($errores) && $hayImagen) {
        try {
            $rutaImagen = SubidaImagen::guardar($_FILES['imagen'], 'resultados');
        } catch (InvalidArgumentException $e) {
            $errores[] = $e->getMessage();
        }
    }

    if (empty($errores)) {
        try {
            $modelo->crear([
                'min_aciertos' => (int) $datos['min_aciertos'],
                'max_aciertos' => (int) $datos['max_aciertos'],
                'imagen'       => $rutaImagen,
                'mensaje'      => $datos['mensaje'],
            ]);
        } catch (Throwable $e) {
            SubidaImagen::borrar($rutaImagen);
            throw $e;
        }

        Sesion::flash('exito', 'Imagen de resultado creada correctamente.');
        header('Location: ' . BASE_URL . 'resultados/index.php');
        exit;
    }
}

$tituloPagina      = 'Nueva imagen de resultado';
$accionForm        = 'crear.php';
$textoBoton        = 'Guardar';
$imagenActual      = null;
$imagenObligatoria = true;

require_once __DIR__ . '/../views/partials/header.php';
?>

<div class="encabezado-pagina">
    <h2>Nueva imagen de resultado</h2>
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