<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirRol(['admin', 'operativo']);

$modelo   = new Calificacion();
$opiniones = $modelo->obtenerTodos();
$resumen   = $modelo->resumen();

$tituloPagina  = 'Calificaciones';
$usaDataTables = true;

require_once __DIR__ . '/../views/partials/header.php';
?>

<div class="encabezado-pagina">
    <h2>Calificaciones de los jugadores</h2>
</div>

<div class="chips chips-juego">
    <?php foreach (Calificacion::ETIQUETAS as $valor => [$emoji, $texto]): ?>
        <div class="chip"><strong><?= $emoji ?> <?= (int) $resumen[$valor] ?></strong><span><?= e($texto) ?></span></div>
    <?php endforeach; ?>
</div>

<table class="tabla-datos">
    <thead>
        <tr>
            <th>Fecha</th>
            <th>Jugador</th>
            <th>Sobre</th>
            <th>Calificación</th>
            <th>Comentario</th>
            <th>Tema sugerido</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($opiniones as $o): ?>
            <?php [$emoji, $texto] = Calificacion::ETIQUETAS[$o['calificacion']]; ?>
            <tr>
                <td><?= e(substr((string) $o['fecha'], 0, 10)) ?></td>
                <td><?= e($o['usuario']) ?></td>
                <td><?= $o['tema'] !== null ? e($o['tema']) : '<em>La aplicación</em>' ?></td>
                <td><span class="insignia insignia-multiple"><?= $emoji ?> <?= e($texto) ?></span></td>
                <td><?= e($o['comentario']) ?></td>
                <td><strong><?= e($o['tema_sugerido']) ?></strong></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>