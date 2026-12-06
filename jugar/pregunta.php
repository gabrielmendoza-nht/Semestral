<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirLogin();

$volver = BASE_URL . 'jugar/index.php';
$aqui   = BASE_URL . 'jugar/pregunta.php';
$yo     = Sesion::usuario();

// Sin partida en curso no hay nada que mostrar
if (empty($_SESSION['juego'])) {
    Sesion::flash('error', 'No tienes una partida en curso. ¡Elige un nivel para empezar!');
    header('Location: ' . $volver);
    exit;
}

$juego          = &$_SESSION['juego'];
$total          = count($juego['preguntas']);
$partida        = new Partida();
$modeloPregunta = new Pregunta();

// ---- A) Pasar a la siguiente pregunta (después de ver la retroalimentación) ----
if (isset($_GET['continuar'])) {
    $juego['feedback'] = null;
    header('Location: ' . $aqui);
    exit;
}

// ---- B) El jugador respondió ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($juego['feedback'] === null && $juego['indice'] < $total) {
        $preguntaId = (int) $juego['preguntas'][$juego['indice']];
        $enviada    = $_POST['pregunta_id'] ?? '';
        $opcion     = $_POST['opcion'] ?? '';

        // Debe responder la pregunta que está en pantalla (evita reenvíos y trampas)
        if (is_string($enviada) && (int) $enviada === $preguntaId && Validador::entero($opcion, 1)) {
            // El tiempo lo mide el SERVIDOR: desde que se mostró hasta que respondió
            $tiempo = $juego['mostrada_en'] ? max(0, time() - (int) $juego['mostrada_en']) : 0;

            try {
                $r = $partida->registrarRespuesta((int) $juego['partida_id'], $preguntaId, (int) $opcion, $tiempo);
            } catch (InvalidArgumentException $e) {
                Sesion::flash('error', $e->getMessage());
                header('Location: ' . $aqui);
                exit;
            }

            $pregunta = $modeloPregunta->obtenerPorId($preguntaId);

            $juego['feedback'] = [
                'es_correcta'    => $r['es_correcta'],
                'texto_correcto' => $r['texto_correcto'],
                'enunciado'      => $pregunta['enunciado'],
                'puntos'         => (int) $pregunta['puntos'],
            ];
            $juego['indice']++;
            $juego['mostrada_en'] = null;

            // Si era la última pregunta, se cierra la partida y se calcula todo
            if ($juego['indice'] >= $total) {
                $partida->finalizar((int) $juego['partida_id'], (int) $yo['id']);
            }
        }
    }

    // Siempre se redirige: así, recargar la página no vuelve a enviar la respuesta
    header('Location: ' . $aqui);
    exit;
}

// ---- C) Mostrar la pantalla ----
$feedback  = $juego['feedback'];
$terminada = $juego['indice'] >= $total;

if ($feedback === null && $terminada) {
    header('Location: ' . BASE_URL . 'jugar/resultado.php?id=' . (int) $juego['partida_id']);
    exit;
}

if ($feedback === null) {
    $preguntaId = (int) $juego['preguntas'][$juego['indice']];
    $pregunta   = $modeloPregunta->obtenerPorId($preguntaId);
    $opciones   = $modeloPregunta->obtenerOpciones($preguntaId);

    if ($pregunta['tipo'] === 'multiple') {
        shuffle($opciones);   // las opciones salen en distinto orden
    }

    // El reloj arranca la primera vez que se muestra la pregunta
    if ($juego['mostrada_en'] === null) {
        $juego['mostrada_en'] = time();
    }

    $numero = $juego['indice'] + 1;
} else {
    $numero = $juego['indice'];   // la que acaba de responder
}

$tituloPagina = 'Jugando';
$scriptJs     = ['assets/js/juego.js', 'assets/js/sonido.js'];
require_once __DIR__ . '/../views/partials/header.php';
?>

<div class="juego-cabecera">
    <span>Pregunta <strong><?= $numero ?></strong> de <?= $total ?></span>
    <?php if ($feedback === null): ?>
        <span class="cronometro">⏱ <span id="cronometro">0</span> s</span>
    <?php endif; ?>
</div>

<div class="barra-progreso">
    <span style="width: <?= (int) round(($feedback === null ? $numero - 1 : $numero) * 100 / $total) ?>%"></span>
</div>

<?php if ($feedback !== null): ?>

    <!-- ===== Retroalimentación inmediata ===== -->
    <div class="feedback <?= $feedback['es_correcta'] ? 'feedback-ok' : 'feedback-mal' ?>"
         data-sonido="<?= $feedback['es_correcta'] ? 'ok' : 'mal' ?>">
        <div class="feedback-icono"><?= $feedback['es_correcta'] ? '✨' : '💭' ?></div>
        <h2><?= $feedback['es_correcta'] ? '¡Correcto!' : 'Casi lo logras' ?></h2>
        <p class="feedback-pregunta"><?= e($feedback['enunciado']) ?></p>

        <?php if ($feedback['es_correcta']): ?>
            <p>Ganaste <strong>+<?= (int) $feedback['puntos'] ?> puntos</strong></p>
        <?php else: ?>
            <p>La respuesta correcta era: <strong><?= e($feedback['texto_correcto']) ?></strong></p>
        <?php endif; ?>

        <?php if ($terminada): ?>
            <a href="resultado.php?id=<?= (int) $juego['partida_id'] ?>" class="boton boton-auto">Ver mi resultado ✦</a>
        <?php else: ?>
            <a href="pregunta.php?continuar=1" class="boton boton-auto">Siguiente pregunta →</a>
        <?php endif; ?>
    </div>

<?php else: ?>

    <!-- ===== Pregunta ===== -->
    <div class="pregunta-caja">
        <p class="pregunta-puntos">Vale <?= (int) $pregunta['puntos'] ?> puntos</p>
        <h2><?= e($pregunta['enunciado']) ?></h2>
    </div>

    <form method="post" action="pregunta.php" class="formulario-juego">
        <input type="hidden" name="pregunta_id" value="<?= $preguntaId ?>">

        <?php foreach ($opciones as $o): ?>
            <label class="opcion-juego">
                <input type="radio" name="opcion" value="<?= (int) $o['id'] ?>" required>
                <span><?= e($o['texto']) ?></span>
            </label>
        <?php endforeach; ?>

        <button type="submit" class="boton boton-auto">Responder</button>
    </form>

<?php endif; ?>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>