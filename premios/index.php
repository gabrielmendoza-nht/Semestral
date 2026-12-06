<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirRol(['admin', 'operativo']);

$premios = (new Premio())->obtenerTodos();

$tituloPagina  = 'Premios';
$usaDataTables = true;

require_once __DIR__ . '/../views/partials/header.php';
?>

<div class="encabezado-pagina">
    <h2>Premios</h2>
    <a href="crear.php" class="boton boton-auto">+ Nuevo premio</a>
</div>

<table class="tabla-datos">
    <thead>
        <tr>
            <th>ID</th>
            <th class="sin-orden">Imagen</th>
            <th>Premio</th>
            <th>Tema</th>
            <th>Nivel</th>
            <th>Puntos</th>
            <th>Estado</th>
            <th class="sin-orden">Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($premios as $p): ?>
            <tr>
                <td><?= (int) $p['id'] ?></td>
                <td><img src="<?= BASE_URL . e($p['imagen']) ?>" alt="" class="miniatura"></td>
                <td><strong><?= e($p['nombre']) ?></strong></td>
                <td><?= e($p['tema']) ?></td>
                <td><?= e($p['nivel']) ?></td>
                <td><?= (int) $p['puntos'] ?></td>
                <td>
                    <?php if ((int) $p['activo'] === 1): ?>
                        <span class="insignia insignia-activo">Activo</span>
                    <?php else: ?>
                        <span class="insignia insignia-inactivo">Inactivo</span>
                    <?php endif; ?>
                </td>
                <td class="acciones">
                    <a href="editar.php?id=<?= (int) $p['id'] ?>" class="btn-accion btn-editar">Editar</a>

                    <form method="post" action="eliminar.php" class="form-inline"
                          onsubmit="return confirm('Se eliminará el premio y los jugadores que lo hayan ganado lo perderán. ¿Continuar?');">
                        <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                        <button type="submit" class="btn-accion btn-eliminar">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>