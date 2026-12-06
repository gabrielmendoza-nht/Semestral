<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirRol(['admin', 'operativo']);

$reporte      = new Reporte();
$resumen      = $reporte->resumen();
$distribucion = $reporte->distribucionPorNivel();
$avance       = $reporte->avancePorJugador();

$tituloPagina  = 'Reportes';
$usaDataTables = true;

require_once __DIR__ . '/../views/partials/header.php';
?>

<div class="encabezado-pagina">
    <h2>Reporte de jugadores</h2>
    <a href="excel.php" class="boton boton-auto">⬇ Descargar Excel</a>
</div>

<p class="nota">El Excel incluye 4 hojas: resumen y distribución por nivel, avance por jugador, tiempo de respuesta y tiempo entre niveles.</p>

<style>
    .rep-resumen { display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 14px; margin: 18px 0 26px; }
    .rep-dato { border: 1px solid #ddd; border-radius: 12px; padding: 16px; text-align: center; background: #fff; }
    .rep-dato strong { display: block; font-size: 1.7rem; line-height: 1.2; }
    .rep-dato span { color: #666; font-size: .9rem; }
    .rep-barra { background: #e8e8e8; border-radius: 8px; height: 12px; min-width: 90px; overflow: hidden; }
    .rep-barra div { background: #2e86de; height: 100%; }
</style>

<div class="rep-resumen">
    <div class="rep-dato"><strong><?= (int) $resumen['jugadores'] ?></strong><span>Total de jugadores</span></div>
    <div class="rep-dato"><strong><?= (int) $resumen['partidas'] ?></strong><span>Total de partidas</span></div>
    <div class="rep-dato"><strong><?= e((string) $resumen['promedio']) ?></strong><span>Promedio de puntuación</span></div>
    <div class="rep-dato"><strong><?= e($resumen['tema_popular']) ?></strong><span>Tema más popular</span></div>
    <div class="rep-dato"><strong><?= e((string) $resumen['tiempo_respuesta']) ?> s</strong><span>Respuesta promedio</span></div>
</div>

<h3>Jugadores por nivel</h3>
<table style="max-width:420px; margin-bottom:26px;">
    <thead>
        <tr><th>Nivel</th><th>Jugadores</th></tr>
    </thead>
    <tbody>
        <?php foreach ($distribucion as $d): ?>
            <tr>
                <td><?= e($d['nivel']) ?></td>
                <td><?= (int) $d['jugadores'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h3>Avance por jugador y tema</h3>
<table class="tabla-datos">
    <thead>
        <tr>
            <th>Jugador</th>
            <th>Tema</th>
            <th>Nivel actual</th>
            <th>Aprobados</th>
            <th>% de avance</th>
            <th>Partidas</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($avance as $a): ?>
            <tr>
                <td><?= e($a['jugador']) ?></td>
                <td><?= e($a['tema']) ?></td>
                <td><?= e($a['nivel']) ?></td>
                <td><?= (int) $a['aprobados'] ?> / <?= (int) $a['total'] ?></td>
                <td>
                    <div class="rep-barra"><div style="width: <?= (int) $a['porcentaje'] ?>%"></div></div>
                    <small><?= (int) $a['porcentaje'] ?>%</small>
                </td>
                <td><?= (int) $a['partidas'] ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>