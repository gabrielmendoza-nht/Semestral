<?php
require_once __DIR__ . '/../config/config.php';

// Solo el administrador entra a esta pantalla
Sesion::exigirRol(['admin']);

$yo       = Sesion::usuario();
$usuarios = (new Usuario())->obtenerAdministrativos();

$tituloPagina  = 'Usuarios';
$usaDataTables = true;

require_once __DIR__ . '/../views/partials/header.php';
?>

<div class="encabezado-pagina">
    <h2>Usuarios administrativos</h2>
    <a href="crear.php" class="boton boton-auto">+ Nuevo usuario</a>
</div>

<table class="tabla-datos">
    <thead>
        <tr>
            <th>ID</th>
            <th>Cédula</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Rol</th>
            <th>Estado</th>
            <th class="sin-orden">Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($usuarios as $u): ?>
            <?php $esYo = ((int) $u['id'] === (int) $yo['id']); ?>
            <tr>
                <td><?= (int) $u['id'] ?></td>
                <td><?= e($u['cedula']) ?></td>
                <td>
                    <?= e($u['nombre']) ?>
                    <?php if ($esYo): ?><small>(tú)</small><?php endif; ?>
                </td>
                <td><?= e($u['correo']) ?></td>
                <td><span class="insignia insignia-<?= e($u['rol']) ?>"><?= e($u['rol']) ?></span></td>
                <td>
                    <?php if ((int) $u['activo'] === 1): ?>
                        <span class="insignia insignia-activo">Activo</span>
                    <?php else: ?>
                        <span class="insignia insignia-inactivo">Inactivo</span>
                    <?php endif; ?>
                </td>
                <td class="acciones">
                    <a href="editar.php?id=<?= (int) $u['id'] ?>" class="btn-accion btn-editar">Editar</a>

                    <?php if (!$esYo): ?>
                        <form method="post" action="eliminar.php" class="form-inline"
                              onsubmit="return confirm('¿Seguro que deseas eliminar este usuario?');">
                            <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                            <button type="submit" class="btn-accion btn-eliminar">Eliminar</button>
                        </form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>