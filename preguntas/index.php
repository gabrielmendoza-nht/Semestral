<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirRol(['admin', 'operativo']);

$preguntas = (new Pregunta())->obtenerTodos();

$tituloPagina  = 'Preguntas';
$usaDataTables = true;

require_once __DIR__ . '/../views/partials/header.php';
?>

<div class="encabezado-pagina">
    <h2>Preguntas de trivia</h2>
    <a href="crear.php" class="boton boton-auto">+ Nueva pregunta</a>
</div>

<table class="tabla-datos">
    <thead>
        <tr>
            <th>ID</th>
            <th>Tema</th>
            <th>Nivel</th>
            <th>Tipo</th>
            <th>Pregunta</th>
            <th>Puntos</th>
            <th>Estado</th>
            <th class="sin-orden">Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($preguntas as $p): ?>
            <tr>
                <td><?= (int) $p['id'] ?></td>
                <td><strong><?= e($p['tema']) ?></strong></td>
                <td><?= e($p['nivel']) ?></td>
                <td>
                    <span class="insignia insignia-<?= e($p['tipo']) ?>">
                        <?= $p['tipo'] === 'multiple' ? 'Opción múltiple' : 'Verdadero/Falso' ?>
                    </span>
                </td>
                <td><?= e(mb_strimwidth($p['enunciado'], 0, 90, '…', 'UTF-8')) ?></td>
                <td><?= (int) $p['puntos'] ?></td>
                <td>
                    <?php if ((int) $p['activo'] === 1): ?>
                        <span class="insignia insignia-activo">Activa</span>
                    <?php else: ?>
                        <span class="insignia insignia-inactivo">Inactiva</span>
                    <?php endif; ?>
                </td>
                <td class="acciones">
                    <a href="editar.php?id=<?= (int) $p['id'] ?>" class="btn-accion btn-editar">Editar</a>

                    <form method="post" action="eliminar.php" class="form-inline"
                          onsubmit="return confirm('¿Seguro que deseas eliminar esta pregunta?');">
                        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                        <button type="submit" class="btn-accion btn-eliminar">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>