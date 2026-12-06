<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirLogin();

$yo      = Sesion::usuario();
$ranking = new Ranking();
$temas   = (new Tema())->obtenerActivos();

// ---- ¿Ranking general o de un tema? (?tema=3) ----
$temaId     = 0;
$temaNombre = '';
$recibido   = $_GET['tema'] ?? '';

if (is_string($recibido) && Validador::entero($recibido, 1)) {
    foreach ($temas as $t) {
        if ((int) $t['id'] === (int) $recibido) {
            $temaId     = (int) $t['id'];
            $temaNombre = $t['nombre'];
        }
    }
}

if ($temaId > 0) {
    $filas        = $ranking->porTema($temaId);
    $totalNiveles = $ranking->totalNiveles($temaId);
} else {
    $filas        = $ranking->general();
    $totalNiveles = $ranking->totalNivelesActivos();
}
$filas = Ranking::asignarPosiciones($filas);

// Mi fila y las que se muestran (las 20 primeras, y la mía si quedó más abajo)
$miFila    = null;
$visibles  = array_slice($filas, 0, 20);
$miEnLista = false;

foreach ($filas as $f) {
    if ((int) $f['id'] === (int) $yo['id']) {
        $miFila = $f;
    }
}
foreach ($visibles as $f) {
    if ((int) $f['id'] === (int) $yo['id']) {
        $miEnLista = true;
    }
}

$tituloPagina = 'Ranking';
require_once __DIR__ . '/../views/partials/header.php';
?>

<div class="encabezado-pagina">
    <h2>🏆 Ranking<?= $temaId > 0 ? ' · ' . e($temaNombre) : '' ?></h2>
    <a href="index.php" class="boton boton-auto boton-sec">← Mis temas</a>
</div>

<nav class="pestanas">
    <a href="ranking.php" class="pestana <?= $temaId === 0 ? 'activa' : '' ?>">General</a>
    <?php foreach ($temas as $t): ?>
        <a href="ranking.php?tema=<?= (int) $t['id'] ?>"
           class="pestana <?= $temaId === (int) $t['id'] ? 'activa' : '' ?>"><?= e($t['nombre']) ?></a>
    <?php endforeach; ?>
</nav>

<?php if ($miFila): ?>
    <div class="mi-posicion">
        Tu posición: <strong>#<?= (int) $miFila['posicion'] ?></strong>
        de <?= count($filas) ?> jugador<?= count($filas) === 1 ? '' : 'es' ?>
        · <strong><?= (int) $miFila['puntos'] ?></strong> puntos
    </div>
<?php elseif ($temaId > 0): ?>
    <div class="mi-posicion">Aún no has jugado este tema. ¡Juega un nivel para aparecer en el ranking!</div>
<?php endif; ?>

<?php if (empty($filas)): ?>
    <p class="nota">Todavía no hay jugadores en este ranking. ¡Sé el primero!</p>
<?php endif; ?>

<?php
// Dibuja una fila del ranking (se usa para las visibles y para la mía)
$dibujarFila = function (array $f) use ($yo, $totalNiveles): void {
    $esYo  = ((int) $f['id'] === (int) $yo['id']);
    $pos   = (int) $f['posicion'];
    $avance = $totalNiveles > 0 ? min(100, (int) round($f['niveles_aprobados'] * 100 / $totalNiveles)) : 0;
    $medalla = [1 => '🥇', 2 => '🥈', 3 => '🥉'][$pos] ?? '#' . $pos;
    $nombre  = $esYo ? $f['nombre'] : nombreCorto($f['nombre']);
    ?>
    <div class="fila-ranking <?= $pos <= 3 ? 'pos-' . $pos : '' ?> <?= $esYo ? 'fila-yo' : '' ?>">
        <span class="ranking-pos"><?= $medalla ?></span>

        <?php if (!empty($f['avatar'])): ?>
            <img src="<?= BASE_URL . e($f['avatar']) ?>" alt="" class="miniatura miniatura-avatar">
        <?php else: ?>
            <span class="miniatura miniatura-avatar miniatura-vacia"><?= e(mb_substr($f['nombre'], 0, 1, 'UTF-8')) ?></span>
        <?php endif; ?>

        <div class="ranking-datos">
            <strong><?= e($nombre) ?></strong><?= $esYo ? ' <small>(tú)</small>' : '' ?>
            <div class="barra-progreso barra-fina"><span style="width: <?= $avance ?>%"></span></div>
            <small>
                <?= $avance ?>% de avance · <?= (int) $f['niveles_aprobados'] ?> nivel<?= (int) $f['niveles_aprobados'] === 1 ? '' : 'es' ?> aprobado<?= (int) $f['niveles_aprobados'] === 1 ? '' : 's' ?>
                <?php if (isset($f['premios'])): ?> · <?= (int) $f['premios'] ?> premio<?= (int) $f['premios'] === 1 ? '' : 's' ?><?php endif; ?>
                <?php if (isset($f['partidas'])): ?> · <?= (int) $f['partidas'] ?> partida<?= (int) $f['partidas'] === 1 ? '' : 's' ?><?php endif; ?>
            </small>
        </div>

        <div class="ranking-puntos">
            <strong><?= (int) $f['puntos'] ?></strong>
            <span>puntos</span>
        </div>
    </div>
    <?php
};
?>

<div class="lista-ranking">
    <?php foreach ($visibles as $f): ?>
        <?php $dibujarFila($f); ?>
    <?php endforeach; ?>

    <?php if ($miFila && !$miEnLista): ?>
        <p class="ranking-puntitos">⋯</p>
        <?php $dibujarFila($miFila); ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>