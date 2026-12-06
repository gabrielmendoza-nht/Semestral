<?php
require_once __DIR__ . '/../config/config.php';

// Cualquier usuario con sesión puede jugar (los jugadores entran aquí al iniciar sesión)
Sesion::exigirLogin();

$yo      = Sesion::usuario();
$partida = new Partida();

$temas    = $partida->progresoPorTema((int) $yo['id']);
$puntos   = $partida->puntosTotales((int) $yo['id']);
$premios  = $partida->premiosDeUsuario((int) $yo['id']);
$posicion = (new Ranking())->posicionDe((int) $yo['id']);

$tituloPagina = 'Jugar';
require_once __DIR__ . '/../views/partials/header.php';
?>

<div class="encabezado-pagina">
    <h2>¡Hola, <?= e($yo['nombre']) ?>! ✦</h2>
</div>

<div class="chips chips-juego">
    <div class="chip"><strong><?= $puntos ?></strong><span>puntos</span></div>
    <div class="chip"><strong><?= count($premios) ?></strong><span>premios</span></div>
    <?php if ($posicion !== null): ?>
        <div class="chip"><strong>#<?= $posicion ?></strong><span>en el ranking</span></div>
    <?php endif; ?>
</div>

<div class="enlaces-juego">
    <a href="ranking.php" class="boton boton-auto boton-sec">🏆 Ver el ranking</a>
    <a href="calificar.php?tema=0" class="boton boton-auto boton-sec">💌 Calificar la aplicación</a>
</div>

<h3 class="subtitulo-seccion">Elige un tema</h3>

<?php if (empty($temas)): ?>
    <p class="nota">Todavía no hay temas disponibles. ¡Vuelve pronto!</p>
<?php endif; ?>

<?php foreach ($temas as $t): ?>
    <?php
    // ¿Ya terminó alguna partida de este tema? Entonces puede calificarlo
    $jugado = false;
    foreach ($t['niveles'] as $n) {
        if ($n['mejor_puntaje'] !== null) {
            $jugado = true;
        }
    }
    ?>
    <article class="tema-juego">
        <div class="tema-juego-cabecera">
            <?php if (!empty($t['imagen'])): ?>
                <img src="<?= BASE_URL . e($t['imagen']) ?>" alt="" class="miniatura miniatura-grande">
            <?php else: ?>
                <span class="miniatura miniatura-grande miniatura-vacia"><?= e(mb_substr($t['nombre'], 0, 1, 'UTF-8')) ?></span>
            <?php endif; ?>

            <div class="tema-juego-titulo">
                <h3><?= e($t['nombre']) ?></h3>
                <p class="nota"><?= e($t['descripcion'] ?? '') ?></p>
                <p class="enlaces-tema">
                    <a href="ranking.php?tema=<?= (int) $t['id'] ?>">🏆 Ranking del tema</a>
                    <?php if ($jugado): ?>
                        · <a href="calificar.php?tema=<?= (int) $t['id'] ?>">⭐ Calificar este tema</a>
                    <?php endif; ?>
                </p>
            </div>

            <div class="avance-tema">
                <strong><?= (int) $t['porcentaje'] ?>%</strong>
                <span>completado</span>
            </div>
        </div>

        <div class="barra-progreso"><span style="width: <?= (int) $t['porcentaje'] ?>%"></span></div>

        <div class="niveles-fila">
            <?php foreach ($t['niveles'] as $n): ?>
                <div class="nivel-caja nivel-<?= e($n['estado']) ?>">
                    <strong><?= e($n['nivel']) ?></strong>
                    <small>Se aprueba con <?= (int) $n['porcentaje_min'] ?>%</small>

                    <?php if ($n['estado'] === 'bloqueado'): ?>
                        <span class="nivel-estado">🔒 Aprueba el nivel anterior</span>

                    <?php elseif ($n['total_preguntas'] === 0): ?>
                        <span class="nivel-estado">Aún sin preguntas</span>

                    <?php else: ?>
                        <?php if ($n['estado'] === 'aprobado'): ?>
                            <span class="insignia insignia-activo">✔ Aprobado</span>
                            <small>Mejor puntaje: <?= (int) $n['mejor_puntaje'] ?></small>
                        <?php endif; ?>

                        <form method="post" action="iniciar.php">
                            <input type="hidden" name="nivel_id" value="<?= (int) $n['nivel_id'] ?>">
                            <button type="submit" class="btn-nivel">
                                <?= $n['estado'] === 'aprobado' ? 'Jugar de nuevo' : '▶ Jugar' ?>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </article>
<?php endforeach; ?>

<h3 class="subtitulo-seccion">Mis premios</h3>

<?php if (empty($premios)): ?>
    <p class="nota">Aún no tienes premios. ¡Aprueba un nivel para ganar el primero!</p>
<?php else: ?>
    <div class="galeria-premios">
        <?php foreach ($premios as $p): ?>
            <div class="premio-mini">
                <img src="<?= BASE_URL . e($p['imagen']) ?>" alt="">
                <strong><?= e($p['nombre']) ?></strong>
                <small><?= e($p['tema']) ?> · <?= e($p['nivel']) ?></small>
                <span class="insignia insignia-activo">+<?= (int) $p['puntos'] ?> pts</span>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>