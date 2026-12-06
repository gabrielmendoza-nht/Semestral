<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirRol(['admin', 'operativo']);

$modelo  = new QrSet();
$niveles = (new Nivel())->obtenerTodosConTema();
$qrs     = $modelo->obtenerTodos();

// Niveles agrupados por tema para el selector
$agrupados = [];
foreach ($niveles as $n) {
    $agrupados[$n['tema']][] = $n;
}

// Dirección con la que se arma cada QR (se puede cambiar en pantalla por la IP de la red)
$esquema     = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$baseDefecto = $esquema . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . BASE_URL;

// La librería que dibuja los QR vive en tu proyecto (funciona sin internet)
$libreriaQr = 'assets/js/qrcode.min.js';
$esNuevo    = isset($_GET['nuevo']);   // viene de crear.php: se resalta el QR recién creado

$tituloPagina = 'Códigos QR';
$scriptJs     = [$libreriaQr, 'assets/js/qr-admin.js'];

require_once __DIR__ . '/../views/partials/header.php';
?>

<div class="encabezado-pagina">
    <h2>Códigos QR</h2>
</div>

<p class="nota">Cada código QR abre directo un set de preguntas de un nivel. Imprímelo o compártelo para que los jugadores entren escaneándolo.</p>

<div class="alerta alerta-error" id="aviso-qr" hidden>
    No se pudo cargar la librería que dibuja los códigos QR. Verifica que exista el archivo <code>assets/js/qrcode.min.js</code>.
</div>

<!-- ===== Crear un QR ===== -->
<form method="post" action="crear.php" class="panel-qr-crear">
    <div>
        <label for="nivel_id">Nuevo QR para el nivel</label>
        <select id="nivel_id" name="nivel_id">
            <option value="">-- Elige tema y nivel --</option>
            <?php foreach ($agrupados as $tema => $lista): ?>
                <optgroup label="<?= e((string) $tema) ?>">
                    <?php foreach ($lista as $n): ?>
                        <option value="<?= (int) $n['id'] ?>"><?= e($n['nombre']) ?></option>
                    <?php endforeach; ?>
                </optgroup>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="boton boton-auto">Generar QR ✦</button>
</form>

<!-- ===== Dirección que abrirá el celular ===== -->
<div class="panel-qr-base">
    <label for="base-url">Dirección del servidor para los QR</label>
    <input type="text" id="base-url" value="<?= e($baseDefecto) ?>">
    <p class="nota">
        Para que un celular pueda abrir el QR, escribe aquí la dirección de <strong>tu computadora en la red</strong>
        (por ejemplo <code>http://192.168.1.15/trivias/</code>) y conecta el celular a la misma red Wi-Fi.
        Los QR se vuelven a dibujar al instante.
    </p>
</div>

<!-- ===== QR existentes ===== -->
<?php if (empty($qrs)): ?>
    <p class="nota">Todavía no hay códigos QR. Crea el primero arriba.</p>
<?php endif; ?>

<div class="rejilla-qr">
    <?php foreach ($qrs as $i => $q): ?>
        <?php $recien = $esNuevo && $i === 0; ?>
        <?php $nombreArchivo = 'qr-' . strtolower(trim((string) preg_replace('/[^A-Za-z0-9]+/', '-', $q['tema'] . '-' . $q['nivel']), '-')); ?>
        <article class="qr-tarjeta <?= (int) $q['activo'] === 1 ? '' : 'qr-inactivo' ?> <?= $recien ? 'qr-nuevo' : '' ?>"
                 data-token="<?= e($q['token']) ?>" data-nombre="<?= e($nombreArchivo) ?>">

            <?php if ($recien): ?><span class="insignia insignia-activo">✨ Recién creado</span><?php endif; ?>
            <div class="qr-imagen"></div>

            <h3><?= e($q['tema']) ?> · <?= e($q['nivel']) ?></h3>
            <p class="nota">
                <?= (int) $q['total_preguntas'] ?> pregunta<?= (int) $q['total_preguntas'] === 1 ? '' : 's' ?> activa<?= (int) $q['total_preguntas'] === 1 ? '' : 's' ?>
                <?php if ((int) $q['activo'] === 1): ?>
                    <span class="insignia insignia-activo">Activo</span>
                <?php else: ?>
                    <span class="insignia insignia-inactivo">Inactivo</span>
                <?php endif; ?>
            </p>
            <p class="qr-url"></p>

            <div class="qr-acciones">
                <button type="button" class="btn-accion btn-editar js-descargar">Descargar</button>
                <button type="button" class="btn-accion btn-estado js-imprimir">Imprimir</button>

                <form method="post" action="alternar.php" class="form-inline">
                    <input type="hidden" name="id" value="<?= (int) $q['id'] ?>">
                    <button type="submit" class="btn-accion btn-estado">
                        <?= (int) $q['activo'] === 1 ? 'Desactivar' : 'Activar' ?>
                    </button>
                </form>

                <form method="post" action="eliminar.php" class="form-inline"
                      onsubmit="return confirm('El código impreso dejará de funcionar. ¿Eliminar este QR?');">
                    <input type="hidden" name="id" value="<?= (int) $q['id'] ?>">
                    <button type="submit" class="btn-accion btn-eliminar">Eliminar</button>
                </form>
            </div>
        </article>
    <?php endforeach; ?>
</div>

<link rel="stylesheet" href="<?= BASE_URL ?>assets/css/qr.css">
<?php if ($esNuevo): ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var n = document.querySelector('.qr-nuevo');
        if (n) { n.scrollIntoView({ behavior: 'smooth', block: 'center' }); }
    });
</script>
<?php endif; ?>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>