<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirLogin();

$volver = BASE_URL . 'jugar/index.php';
$yo     = Sesion::usuario();

// ---- Validar el id de la partida (?id=12) ----
$idRecibido = $_GET['id'] ?? '';
if (!Validador::entero($idRecibido, 1)) {
    Sesion::flash('error', 'La partida solicitada no es válida.');
    header('Location: ' . $volver);
    exit;
}
$id = (int) $idRecibido;

$partida   = new Partida();
$resultado = $partida->obtenerResultado($id, (int) $yo['id']);

if (!$resultado) {
    Sesion::flash('error', 'No se encontró esa partida.');
    header('Location: ' . $volver);
    exit;
}

// La partida ya terminó: se limpia el estado guardado en la sesión
unset($_SESSION['juego']);

$aprobado = (int) $resultado['aprobado'] === 1;
$aciertos = (int) $resultado['aciertos'];
$total    = (int) $resultado['total_preguntas'];
$porcent  = $total > 0 ? (int) round($aciertos * 100 / $total) : 0;

$imagen    = (new ResultadoImagen())->obtenerPorAciertos($aciertos);
$premio    = $aprobado ? $partida->premioGanadoEnPartida($id) : null;
$siguiente = $aprobado ? $partida->siguienteNivel((int) $resultado['tema_id'], (int) $resultado['orden']) : null;
$puntos    = $partida->puntosTotales((int) $yo['id']);

// Mensaje: el de la imagen si lo tiene; si no, uno según el porcentaje
if (!empty($imagen['mensaje'])) {
    $mensaje = $imagen['mensaje'];
} elseif ($porcent === 100) {
    $mensaje = '¡Perfecto!';
} elseif ($porcent >= 70) {
    $mensaje = '¡Muy bien!';
} elseif ($porcent >= 50) {
    $mensaje = '¡Buen intento!';
} else {
    $mensaje = '¡Sigue practicando!';
}

$tituloPagina = 'Resultado';
$scriptJs     = 'assets/js/sonido.js';
require_once __DIR__ . '/../views/partials/header.php';
?>

<div class="resultado-caja" data-sonido="<?= $aprobado ? 'ganar' : 'mal' ?>">
    <?php if ($imagen): ?>
        <img src="<?= BASE_URL . e($imagen['imagen']) ?>" alt="" class="resultado-img">
    <?php else: ?>
        <div class="resultado-gatito"><?php include __DIR__ . '/../views/partials/gatito.php'; ?></div>
    <?php endif; ?>

    <h2><?= e($mensaje) ?></h2>
    <p class="resultado-estado <?= $aprobado ? 'estado-aprobado' : 'estado-pendiente' ?>">
        <?= $aprobado
            ? '¡Aprobaste ' . e($resultado['tema']) . ' · ' . e($resultado['nivel']) . '!'
            : 'Necesitas ' . (int) $resultado['porcentaje_min'] . '% para aprobar ' . e($resultado['nivel']) . '. ¡Inténtalo otra vez!' ?>
    </p>

    <div class="chips chips-juego">
        <div class="chip"><strong><?= $aciertos ?>/<?= $total ?></strong><span>aciertos</span></div>
        <div class="chip"><strong><?= $porcent ?>%</strong><span>de acierto</span></div>
        <div class="chip"><strong><?= (int) $resultado['puntaje'] ?></strong><span>puntos ganados</span></div>
        <div class="chip"><strong><?= $puntos ?></strong><span>puntos totales</span></div>
    </div>

    <?php if ($premio): ?>
        <div class="premio-ganado">
            <p class="premio-titulo">🏆 ¡Ganaste un premio!</p>
            <img src="<?= BASE_URL . e($premio['imagen']) ?>" alt="" class="premio-img">
            <strong><?= e($premio['nombre']) ?></strong>
            <span class="insignia insignia-activo">+<?= (int) $premio['puntos'] ?> puntos extra</span>
        </div>
    <?php endif; ?>

    <div class="acciones-resultado">
        <?php if ($siguiente): ?>
            <form method="post" action="iniciar.php">
                <input type="hidden" name="nivel_id" value="<?= (int) $siguiente['id'] ?>">
                <button type="submit" class="boton boton-auto">Ir a <?= e($siguiente['nombre']) ?> →</button>
            </form>
        <?php endif; ?>

        <form method="post" action="iniciar.php">
            <input type="hidden" name="nivel_id" value="<?= (int) $resultado['theme_level_id'] ?>">
            <button type="submit" class="boton boton-auto boton-sec">Repetir este nivel</button>
        </form>

        <a href="calificar.php?tema=<?= (int) $resultado['tema_id'] ?>" class="boton boton-auto boton-sec">⭐ Calificar el tema</a>
        <a href="ranking.php?tema=<?= (int) $resultado['tema_id'] ?>" class="boton boton-auto boton-sec">🏆 Ranking</a>
        <a href="index.php" class="boton boton-auto boton-sec">Mis temas</a>
    </div>
</div>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>