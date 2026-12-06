<?php
require_once __DIR__ . '/../config/config.php';

// Administradores y operativos alimentan los temas
Sesion::exigirRol(['admin', 'operativo']);

$temas = (new Tema())->obtenerTodos();

$tituloPagina  = 'Temas';
$usaDataTables = true;

require_once __DIR__ . '/../views/partials/header.php';
?>

<div class="encabezado-pagina">
    <h2>Temas de trivia</h2>
    <a href="crear.php" class="boton boton-auto">+ Nuevo tema</a>
</div>

<table class="tabla-datos">
    <thead>
        <tr>
            <th>ID</th>
            <th class="sin-orden">Imagen</th>
            <th>Tema</th>
            <th>Descripción</th>
            <th>Preguntas</th>
            <th>Estado</th>
            <th class="sin-orden">Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($temas as $t): ?>
            <tr>
                <td><?= (int) $t['id'] ?></td>
                <td>
                    <?php if (!empty($t['imagen'])): ?>
                        <img src="<?= BASE_URL . e($t['imagen']) ?>" alt="" class="miniatura">
                    <?php else: ?>
                        <span class="miniatura miniatura-vacia"><?= e(mb_substr($t['nombre'], 0, 1, 'UTF-8')) ?></span>
                    <?php endif; ?>
                </td>
                <td><strong><?= e($t['nombre']) ?></strong></td>
                <td><?= e($t['descripcion']) ?></td>
                <td><?= (int) $t['total_preguntas'] ?></td>
                <td>
                    <?php if ((int) $t['activo'] === 1): ?>
                        <span class="insignia insignia-activo">Activo</span>
                    <?php else: ?>
                        <span class="insignia insignia-inactivo">Inactivo</span>
                    <?php endif; ?>
                </td>
                <td class="acciones">
                    <a href="editar.php?id=<?= (int) $t['id'] ?>" class="btn-accion btn-editar">Editar</a>

                    <form method="post" action="eliminar.php" class="form-inline"
                          onsubmit="return confirm('Se eliminará el tema junto con sus niveles y preguntas. ¿Continuar?');">
                        <input type="hidden" name="id" value="<?= (int) $t['id'] ?>">
                        <button type="submit" class="btn-accion btn-eliminar">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>