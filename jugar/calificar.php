<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirLogin();

$volver  = BASE_URL . 'jugar/index.php';
$yo      = Sesion::usuario();
$modelo  = new Calificacion();

// ---- ¿Califica un tema (?tema=3) o la aplicación (?tema=0)? ----
$recibido   = $_GET['tema'] ?? '0';
$temaId     = null;               // null = la aplicación
$temaNombre = 'la aplicación';

if (is_string($recibido) && $recibido !== '' && $recibido !== '0') {
    if (!Validador::entero($recibido, 1)) {
        Sesion::flash('error', 'El tema solicitado no es válido.');
        header('Location: ' . $volver);
        exit;
    }

    $tema = (new Tema())->obtenerPorId((int) $recibido);
    if (!$tema || !$modelo->haJugadoTema((int) $yo['id'], (int) $recibido)) {
        Sesion::flash('error', 'Primero juega ese tema para poder calificarlo.');
        header('Location: ' . $volver);
        exit;
    }

    $temaId     = (int) $recibido;
    $temaNombre = 'el tema ' . $tema['nombre'];
}

// ---- Si ya opinó antes, se muestra lo que puso ----
$actual = $modelo->obtenerDelUsuario((int) $yo['id'], $temaId);
$errores = [];
$datos   = [
    'calificacion' => $actual['calificacion'] ?? '',
    'comentario'   => $actual['comentario'] ?? '',
    'sugerido'     => $actual['tema_sugerido'] ?? '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $leer = fn(string $campo): string => is_string($_POST[$campo] ?? null) ? $_POST[$campo] : '';

    $datos['calificacion'] = $leer('calificacion');
    $datos['comentario']   = Validador::limpiar($leer('comentario'));
    $datos['sugerido']     = Validador::limpiar($leer('sugerido'));

    if (!array_key_exists($datos['calificacion'], Calificacion::ETIQUETAS)) {
        $errores[] = 'Elige cuánto te gustó.';
    }
    if ($datos['comentario'] !== '' && !Validador::longitud($datos['comentario'], 1, 500)) {
        $errores[] = 'El comentario no puede pasar de 500 caracteres.';
    }
    if ($datos['sugerido'] !== '' && !Validador::longitud($datos['sugerido'], 1, 120)) {
        $errores[] = 'El tema sugerido no puede pasar de 120 caracteres.';
    }

    if (empty($errores)) {
        $modelo->guardar((int) $yo['id'], $temaId, $datos['calificacion'], $datos['comentario'], $datos['sugerido']);

        Sesion::flash('exito', '¡Gracias por tu opinión! Nos ayuda a mejorar BESITOS.');
        header('Location: ' . $volver);
        exit;
    }
}

$tituloPagina = 'Calificar';
require_once __DIR__ . '/../views/partials/header.php';
?>

<div class="encabezado-pagina">
    <h2>¿Qué te pareció <?= e($temaNombre) ?>?</h2>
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

<form method="post" action="calificar.php?tema=<?= (int) $temaId ?>" class="formulario" novalidate>

    <div class="calificaciones">
        <?php foreach (Calificacion::ETIQUETAS as $valor => [$emoji, $texto]): ?>
            <label class="opcion-calificacion">
                <input type="radio" name="calificacion" value="<?= e($valor) ?>"
                       <?= $datos['calificacion'] === $valor ? 'checked' : '' ?>>
                <span>
                    <b><?= $emoji ?></b>
                    <?= e($texto) ?>
                </span>
            </label>
        <?php endforeach; ?>
    </div>

    <label for="comentario">Cuéntanos más (opcional)</label>
    <textarea id="comentario" name="comentario" maxlength="500"><?= e($datos['comentario']) ?></textarea>

    <label for="sugerido">¿Qué otro tema te gustaría que agreguemos? (opcional)</label>
    <input type="text" id="sugerido" name="sugerido" value="<?= e($datos['sugerido']) ?>"
           placeholder="Por ejemplo: Python, bases de datos..." maxlength="120">

    <div class="formulario-acciones">
        <button type="submit" class="boton boton-auto">Enviar mi opinión</button>
        <a href="index.php" class="boton boton-auto boton-sec">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>