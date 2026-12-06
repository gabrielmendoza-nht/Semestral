<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirRol(['admin', 'operativo']);

$modelo  = new Tema();
$errores = [];
$datos   = ['nombre' => '', 'descripcion' => '', 'porcentaje_min' => 60, 'activo' => 1];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos['nombre']         = Validador::limpiar($_POST['nombre'] ?? '');
    $datos['descripcion']    = Validador::limpiar($_POST['descripcion'] ?? '');
    $datos['porcentaje_min'] = $_POST['porcentaje_min'] ?? '';
    $datos['activo']         = isset($_POST['activo']) ? 1 : 0;

    // ---- Nombre ----
    if (!Validador::requerido($datos['nombre'])) {
        $errores[] = 'El nombre del tema es obligatorio.';
    } elseif (!Validador::longitud($datos['nombre'], 2, 80)) {
        $errores[] = 'El nombre del tema debe tener entre 2 y 80 caracteres.';
    } elseif ($modelo->existeNombre($datos['nombre'])) {
        $errores[] = 'Ya existe un tema con ese nombre.';
    }

    // ---- Descripción (opcional) ----
    if ($datos['descripcion'] !== '' && !Validador::longitud($datos['descripcion'], 1, 255)) {
        $errores[] = 'La descripción no puede pasar de 255 caracteres.';
    }

    // ---- Porcentaje para aprobar ----
    if (!Validador::entero($datos['porcentaje_min'], 1, 100)) {
        $errores[] = 'El porcentaje para aprobar debe ser un número entre 1 y 100.';
    }

    // ---- Imagen (opcional): solo se sube si todo lo demás está bien ----
    $rutaImagen = null;
    if (empty($errores) && SubidaImagen::hayArchivo($_FILES['imagen'] ?? [])) {
        try {
            $rutaImagen = SubidaImagen::guardar($_FILES['imagen'], 'temas');
        } catch (InvalidArgumentException $e) {
            $errores[] = $e->getMessage();
        }
    }

    // ---- Si todo está bien, se guarda ----
    if (empty($errores)) {
        try {
            $modelo->crear([
                'nombre'         => $datos['nombre'],
                'descripcion'    => $datos['descripcion'],
                'imagen'         => $rutaImagen,
                'activo'         => $datos['activo'],
                'porcentaje_min' => (int) $datos['porcentaje_min'],
            ]);
        } catch (Throwable $e) {
            SubidaImagen::borrar($rutaImagen);   // no dejar imágenes huérfanas
            throw $e;
        }

        Sesion::flash('exito', 'Tema creado correctamente con sus 3 niveles.');
        header('Location: ' . BASE_URL . 'temas/index.php');
        exit;
    }
}

$tituloPagina = 'Nuevo tema';
require_once __DIR__ . '/../views/partials/header.php';
?>

<div class="encabezado-pagina">
    <h2>Nuevo tema</h2>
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

<form method="post" action="crear.php" enctype="multipart/form-data" class="formulario" novalidate>
    <div class="grid-2">
        <div>
            <label for="nombre">Nombre del tema</label>
            <input type="text" id="nombre" name="nombre" value="<?= e($datos['nombre']) ?>"
                   placeholder="PHP, JavaScript, Laravel..." maxlength="80">
        </div>

        <div>
            <label for="porcentaje_min">% para aprobar cada nivel</label>
            <input type="number" id="porcentaje_min" name="porcentaje_min"
                   value="<?= e((string) $datos['porcentaje_min']) ?>" min="1" max="100">
            <p class="nota">Se crearán los niveles Novato, Principiante y Experto. Podrás ajustar el % de cada uno al editar.</p>
        </div>
    </div>

    <label for="descripcion">Descripción (opcional)</label>
    <textarea id="descripcion" name="descripcion" maxlength="255"><?= e($datos['descripcion']) ?></textarea>

    <label for="imagen">Imagen del tema (opcional)</label>
    <input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/webp,image/gif">
    <p class="nota">JPG, PNG, WEBP o GIF. Máximo 2 MB.</p>

    <label class="check">
        <input type="checkbox" name="activo" value="1" <?= (int) $datos['activo'] === 1 ? 'checked' : '' ?>>
        Tema activo
    </label>

    <div class="formulario-acciones">
        <button type="submit" class="boton boton-auto">Guardar</button>
        <a href="index.php" class="boton boton-auto boton-sec">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>