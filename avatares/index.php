<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirLogin();
$yo = Sesion::usuario();
$esAdmin = ($yo['rol'] === 'admin');

// Crea el objeto que permite realizar operaciones con los avatares.
$modelo  = new Avatar();

// El administrador ve todos; los demás, solo los suyos.
// Si es administrador, obtiene todos los avatares registrados.
// Si es otro usuario, obtiene únicamente los avatares que le pertenecen.
$avatares = $esAdmin ? $modelo->obtenerTodos() : $modelo->obtenerPorUsuario((int) $yo['id']);

// Avatar "en uso" de cada dueño: el activo más reciente (es el que sale en la barra superior).
$enUso = [];
foreach ($avatares as $a) {
    if ((int) $a['activo'] === 1) {
        $dueno = (int) $a['user_id'];
        if (!isset($enUso[$dueno]) || (int) $a['id'] > $enUso[$dueno]) {
            $enUso[$dueno] = (int) $a['id'];
        }
    }
}

// Configura el título de la página y activa DataTables para organizar la tabla.
$tituloPagina  = 'Avatares';
$usaDataTables = true;

// Incluye el encabezado general de la página.
require_once __DIR__ . '/../views/partials/header.php';
?>

<!-- Encabezado de la página con el título y el botón para crear un avatar. -->
<div class="encabezado-pagina">
    <!-- Muestra un título diferente dependiendo del tipo de usuario. -->
    <h2><?= $esAdmin ? 'Avatares de los usuarios' : 'Mis avatares' ?></h2>

    <!-- Enlace que dirige al formulario para registrar un nuevo avatar. -->
    <a href="crear.php" class="boton boton-auto">+ Nuevo avatar</a>
</div>

<!-- Explica al usuario que su avatar activo más reciente aparece en la barra superior. -->
<p class="nota">El avatar marcado <strong>⭐ En uso</strong> es el que te distingue en la barra superior. Pulsa <strong>Usar este</strong> para cambiarlo.</p>

<!-- Tabla que muestra los avatares registrados. La clase tabla-datos permite utilizar DataTables. -->
<table class="tabla-datos">

    <!-- Encabezados de las columnas de la tabla. -->
    <thead>
        <tr>
            <th>ID</th>
            <th class="sin-orden">Avatar</th>
            <th>Nombre</th>

            <!-- La columna Usuario solamente se muestra cuando quien accede es administrador. -->
            <?php if ($esAdmin): ?><th>Usuario</th><?php endif; ?>

            <th>Estado</th>
            <th class="sin-orden">Acciones</th>
        </tr>
    </thead>

    <!-- Cuerpo de la tabla donde se muestran los registros. -->
    <tbody>

        <!-- Recorre el arreglo de avatares y guarda cada registro en la variable $a. -->
        <?php foreach ($avatares as $a): ?>
            <tr>

                <!-- Muestra el ID del avatar convertido a número entero. -->
                <td><?= (int) $a['id'] ?></td>

                <!-- Muestra una miniatura de la imagen del avatar. -->
                <td><img src="<?= BASE_URL . e($a['imagen']) ?>" alt="" class="miniatura miniatura-avatar"></td>

                <!-- Muestra el nombre del avatar en negrita. -->
                <td><strong><?= e($a['nombre']) ?></strong></td>

                <!-- Si es administrador, también muestra el nombre del usuario propietario del avatar. -->
                <?php if ($esAdmin): ?><td><?= e($a['usuario']) ?></td><?php endif; ?>

                <!-- Muestra el estado actual del avatar. -->
                <td>
                    <?php if ((int) $a['activo'] === 1): ?>

                        <!-- Si el valor de activo es 1, muestra la insignia de Activo. -->
                        <span class="insignia insignia-activo">Activo</span>
                        <?php if (($enUso[(int) $a['user_id']] ?? 0) === (int) $a['id']): ?>
                            <span class="insignia insignia-multiple">⭐ En uso</span>
                        <?php endif; ?>

                    <?php else: ?>

                        <!-- Si el valor de activo no es 1, muestra la insignia de Inactivo. -->
                        <span class="insignia insignia-inactivo">Inactivo</span>

                    <?php endif; ?>
                </td>

                <!-- Acciones disponibles para cada avatar. -->
                <td class="acciones">

                    <!-- Enlace para editar el avatar seleccionado, enviando su ID por la URL. -->
                    <a href="editar.php?id=<?= (int) $a['id'] ?>" class="btn-accion btn-editar">Editar</a>

                    <!-- Deja este avatar como el que te distingue (los demás se desactivan). -->
                    <?php if (($enUso[(int) $a['user_id']] ?? 0) !== (int) $a['id']): ?>
                        <form method="post" action="usar.php" class="form-inline">
                            <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">
                            <button type="submit" class="btn-accion btn-editar">Usar este</button>
                        </form>
                    <?php endif; ?>

                    <!-- Formulario para activar o desactivar el avatar. -->
                    <form method="post" action="alternar.php" class="form-inline">

                        <!-- Campo oculto que envía el ID del avatar que se desea modificar. -->
                        <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">

                        <!-- Botón que cambia su texto dependiendo del estado actual del avatar. -->
                        <button type="submit" class="btn-accion btn-estado">
                            <?= (int) $a['activo'] === 1 ? 'Desactivar' : 'Activar' ?>
                        </button>
                    </form>

                    <!-- Formulario para eliminar definitivamente el avatar. -->
                    <form method="post" action="eliminar.php" class="form-inline"
                          onsubmit="return confirm('Se eliminará el avatar definitivamente. Si solo quieres dejar de usarlo, mejor desactívalo. ¿Eliminar?');">

                        <!-- Campo oculto que envía el ID del avatar que se desea eliminar. -->
                        <input type="hidden" name="id" value="<?= (int) $a['id'] ?>">

                        <!-- Botón que permite confirmar la eliminación del avatar. -->
                        <button type="submit" class="btn-accion btn-eliminar">Eliminar</button>
                    </form>

                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<!-- Incluye el pie de página y los scripts generales, incluyendo DataTables. -->
<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>