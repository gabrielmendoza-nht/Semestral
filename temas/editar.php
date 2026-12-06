<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirRol(['admin', 'operativo']);

$volver      = BASE_URL . 'temas/index.php';
$modelo      = new Tema();
$modeloNivel = new Nivel();

// ---- 1) Validar el id de la dirección (?id=3) ----
$idRecibido = $_GET['id'] ?? '';
if (!Validador::entero($idRecibido, 1)) {
    Sesion::flash('error', 'El tema solicitado no es válido.');
    header('Location: ' . $volver);
    exit;
}
$id = (int) $idRecibido;

// ---- 2) Buscar el tema y sus niveles ----
$tema = $modelo->obtenerPorId($id);
if (!$tema) {
    Sesion::flash('error', 'No se encontró ese tema.');
    header('Location: ' . $volver);
    exit;
}
$niveles = $modeloNivel->obtenerPorTema($id);

$errores = [];
$datos   = [
    'nombre'      => $tema['nombre'],
    'descripcion' => (string) $tema['descripcion'],
    'activo'      => (int) $tema['activo'],
];

// Porcentaje de cada nivel, indexado por el id del nivel
$porcentajes = [];
foreach ($niveles as $n) {
    $porcentajes[$n['id']] = $n['porcentaje_min'];
}

// ---- 3) Si se envió el formulario ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $datos['nombre']      = Validador::limpiar($_POST['nombre'] ?? '');
    $datos['descripcion'] = Validador::limpiar($_POST['descripcion'] ?? '');
    $datos['activo']      = isset($_POST['activo']) ? 1 : 0;

    $enviados = is_array($_POST['niveles'] ?? null) ? $_POST['niveles'] : [];
    foreach ($niveles as $n) {
        $porcentajes[$n['id']] = $enviados[$n['id']] ?? '';
    }

    // ---- Nombre (se excluye el propio id al buscar repetidos) ----
    if (!Validador::requerido($datos['nombre'])) {
        $errores[] = 'El nombre del tema es obligatorio.';
    } elseif (!Validador::longitud($datos['nombre'], 2, 80)) {
        $errores[] = 'El nombre del tema debe tener entre 2 y 80 caracteres.';
    } elseif ($modelo->existeNombre($datos['nombre'], $id)) {
        $errores[] = 'Ya existe otro tema con ese nombre.';
    }

    // ---- Descripción ----
    if ($datos['descripcion'] !== '' && !Validador::longitud($datos['descripcion'], 1, 255)) {
        $errores[] = 'La descripción no puede pasar de 255 caracteres.';
    }

    // ---- Porcentaje de cada nivel ----
    foreach ($niveles as $n) {
        if (!Validador::entero($porcentajes[$n['id']], 1, 100)) {
            $errores[] = 'El porcentaje de ' . $n['nombre'] . ' debe ser un número entre 1 y 100.';
        }
    }

    // ---- Imagen nueva (opcional) ----
    $rutaNueva = null;
    if (empty($errores) && SubidaImagen::hayArchivo($_FILES['imagen'] ?? [])) {
        try {
            $rutaNueva = SubidaImagen::guardar($_FILES['imagen'], 'temas');
        } catch (InvalidArgumentException $e) {
            $errores[] = $e->getMessage();
        }
    }

    // ---- Si todo está bien, se actualiza ----
    if (empty($errores)) {
        try {
            $modelo->actualizar($id, [
                'nombre'      => $datos['nombre'],
                'descripcion' => $datos['descripcion'],
                'activo'      => $datos['activo'],
                'imagen'      => $rutaNueva,   // null = conserva la imagen actual
            ]);

            foreach ($niveles as $n) {
                $modeloNivel->actualizarPorcentaje((int) $n['id'], $id, (int) $porcentajes[$n['id']]);
            }
        } catch (Throwable $e) {
            SubidaImagen::borrar($rutaNueva);
            throw $e;
        }

        // Si se cambió la imagen, se borra la anterior
        if ($rutaNueva !== null) {
            SubidaImagen::borrar($tema['imagen']);
        }

        Sesion::flash('exito', 'Tema actualizado correctamente.');
        header('Location: ' . $volver);
        exit;
    }
}

$tituloPagina = 'Editar tema';
require_once __DIR__ . '/../views/partials/header.php';
?>

<div class="encabezado-pagina">
    <h2>Editar tema</h2>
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

<form method="post" action="editar.php?id=<?= $id ?>" enctype="multipart/form-data" class="formulario" novalidate>
    <label for="nombre">Nombre del tema</label>
    <input type="text" id="nombre" name="nombre" value="<?= e($datos['nombre']) ?>" maxlength="80">

    <label for="descripcion">Descripción (opcional)</label>
    <textarea id="descripcion" name="descripcion" maxlength="255"><?= e($datos['descripcion']) ?></textarea>

    <label for="imagen">Imagen del tema</label>
    <?php if (!empty($tema['imagen'])): ?>
        <img src="<?= BASE_URL . e($tema['imagen']) ?>" alt="Imagen actual" class="vista-previa">
        <p class="nota">Imagen actual. Elige otra solo si quieres reemplazarla.</p>
    <?php endif; ?>
    <input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/webp,image/gif">
    <p class="nota">JPG, PNG, WEBP o GIF. Máximo 2 MB.</p>

    <h3 class="subtitulo-seccion">Niveles de conocimiento</h3>
    <p class="nota">Porcentaje de aciertos que el jugador necesita para aprobar cada nivel y desbloquear el siguiente.</p>

    <div class="grid-3">
        <?php foreach ($niveles as $n): ?>
            <div>
                <label for="nivel_<?= (int) $n['id'] ?>"><?= e($n['nombre']) ?> (%)</label>
                <input type="number" id="nivel_<?= (int) $n['id'] ?>" name="niveles[<?= (int) $n['id'] ?>]"
                       value="<?= e((string) $porcentajes[$n['id']]) ?>" min="1" max="100">
            </div>
        <?php endforeach; ?>
    </div>

    <label class="check">
        <input type="checkbox" name="activo" value="1" <?= (int) $datos['activo'] === 1 ? 'checked' : '' ?>>
        Tema activo
    </label>

    <div class="formulario-acciones">
        <button type="submit" class="boton boton-auto">Guardar cambios</button>
        <a href="index.php" class="boton boton-auto boton-sec">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>