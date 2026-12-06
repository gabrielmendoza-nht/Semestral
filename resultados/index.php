<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirRol(['admin', 'operativo']);

$imagenes = (new ResultadoImagen())->obtenerTodos();

$tituloPagina  = 'Imágenes de resultado';
$usaDataTables = true;

require_once __DIR__ . '/../views/partials/header.php';
?>

<div class="encabezado-pagina">
    <h2>Imágenes de resultado</h2>
    <a href="crear.php" class="boton boton-auto">+ Nueva imagen</a>
</div>

<p class="nota">Son las imágenes que ve el jugador al terminar una partida, según cuántas preguntas acertó.</p>

<table class="tabla-datos">
    <thead>
        <tr>
            <th>ID</th>
            <th class="sin-orden">Imagen</th>
            <th>Aciertos</th>
            <th>Mensaje</th>
            <th class="sin-orden">Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($imagenes as $i): ?>
            <tr>
                <td><?= (int) $i['id'] ?></td>
                <td><img src="<?= BASE_URL . e($i['imagen']) ?>" alt="" class="miniatura"></td>
                <td>
                    <strong>
                        <?= (int) $i['min_aciertos'] === (int) $i['max_aciertos']
                            ? (int) $i['min_aciertos']
                            : (int) $i['min_aciertos'] . ' a ' . (int) $i['max_aciertos'] ?>
                    </strong>
                </td>
                <td><?= e($i['mensaje']) ?></td>
                <td class="acciones">
                    <a href="editar.php?id=<?= (int) $i['id'] ?>" class="btn-accion btn-editar">Editar</a>

                    <form method="post" action="eliminar.php" class="form-inline"
                          onsubmit="return confirm('¿Seguro que deseas eliminar esta imagen de resultado?');">
                        <input type="hidden" name="id" value="<?= (int) $i['id'] ?>">
                        <button type="submit" class="btn-accion btn-eliminar">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>