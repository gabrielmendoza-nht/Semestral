<?php
require_once __DIR__ . '/config/config.php';

// Solo entra quien haya iniciado sesión
Sesion::exigirLogin();

$usuario = Sesion::usuario();

// Los jugadores van directo a la zona de juego
if ($usuario['rol'] === 'jugador') {
    header('Location: ' . BASE_URL . 'jugar/index.php');
    exit;
}

$esAdmin = ($usuario['rol'] === 'admin');
$resumen = (new Estadistica())->resumenPublico();

// Accesos rápidos: [icono, título, descripción, enlace]
$accesos = [
    ['🎮', 'Jugar',          'Prueba los temas como un jugador.',          'jugar/index.php'],
    ['🏆', 'Ranking',        'Mira los puntos y posiciones.',              'jugar/ranking.php'],
    ['🐱', 'Avatares',       'Crea y elige tu avatar.',                    'avatares/index.php'],
    ['📚', 'Temas',          'Crea temas y sus niveles.',                  'temas/index.php'],
    ['❓', 'Preguntas',      'Agrega preguntas a cada nivel.',             'preguntas/index.php'],
    ['🎁', 'Premios',        'Premios que motivan a los jugadores.',       'premios/index.php'],
    ['🖼️', 'Resultados',     'Imágenes según los aciertos.',               'resultados/index.php'],
    ['📱', 'Códigos QR',     'Entra directo a un set de preguntas.',       'qr/index.php'],
    ['💬', 'Calificaciones', 'Opiniones y temas sugeridos.',               'calificaciones/index.php'],
    ['📊', 'Reportes',       'Avance de jugadores y Excel.',               'reportes/index.php'],
];
if ($esAdmin) {
    array_splice($accesos, 3, 0, [['👥', 'Usuarios', 'Administra usuarios administrativos.', 'usuarios/index.php']]);
}

$tituloPagina = 'Inicio';
require_once __DIR__ . '/views/partials/header.php';
?>

<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/panel.css">

<div class="encabezado-pagina">
    <h2>¡Hola, <?= e($usuario['nombre']) ?>! ✦</h2>
    <a href="<?= BASE_URL ?>index.php" class="boton boton-auto" target="_blank" rel="noopener">🌐 Ver página pública</a>
</div>

<p class="nota">
    Estás como <strong><?= e($usuario['rol']) ?></strong>.
    <?= $esAdmin
        ? 'Puedes administrar usuarios y todo el contenido del sistema.'
        : 'Puedes alimentar temas, preguntas, premios y consultar reportes.' ?>
</p>

<div class="panel-resumen">
    <div class="panel-dato"><strong><?= (int) $resumen['temas'] ?></strong><span>temas</span></div>
    <div class="panel-dato"><strong><?= (int) $resumen['preguntas'] ?></strong><span>preguntas</span></div>
    <div class="panel-dato"><strong><?= (int) $resumen['jugadores'] ?></strong><span>jugadores</span></div>
</div>

<div class="panel-accesos">
    <?php foreach ($accesos as [$icono, $titulo, $texto, $ruta]): ?>
        <a href="<?= BASE_URL . e($ruta) ?>" class="panel-acceso">
            <span class="panel-icono"><?= $icono ?></span>
            <strong><?= e($titulo) ?></strong>
            <small><?= e($texto) ?></small>
        </a>
    <?php endforeach; ?>
</div>

<?php require_once __DIR__ . '/views/partials/footer.php'; ?>