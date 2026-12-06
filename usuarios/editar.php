<?php
/**
 * usuarios/editar.php
 * Modifica un usuario administrativo. La CÉDULA NO SE EDITA (Requisito 1).
 * La contraseña es opcional: si se deja vacía, se conserva la actual.
 */
require_once __DIR__ . '/../config/config.php';
Sesion::exigirRol(['admin']);

$volver = BASE_URL . 'usuarios/index.php';
$yo     = Sesion::usuario();
$modelo = new Usuario();

$idRecibido = $_GET['id'] ?? ($_POST['id'] ?? '');
if (!is_string($idRecibido) || !Validador::entero($idRecibido, 1)) {
    Sesion::flash('error', 'El usuario solicitado no es válido.');
    header('Location: ' . $volver);
    exit;
}
$id      = (int) $idRecibido;
$usuario = $modelo->obtenerPorId($id);

// Solo se editan usuarios administrativos desde este módulo
if (!$usuario || !in_array($usuario['rol'], ['admin', 'operativo'], true)) {
    Sesion::flash('error', 'No se encontró ese usuario administrativo.');
    header('Location: ' . $volver);
    exit;
}

$esYo    = ($id === (int) $yo['id']);
$errores = [];
$datos   = ['nombre' => $usuario['nombre'], 'correo' => $usuario['correo'], 'rol' => $usuario['rol'], 'activo' => (int) $usuario['activo']];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $leer = fn(string $campo): string => is_string($_POST[$campo] ?? null) ? $_POST[$campo] : '';

    $datos['nombre'] = Validador::nombrePropio($leer('nombre'));
    $datos['correo'] = mb_strtolower(Validador::limpiar($leer('correo')), 'UTF-8');
    $datos['rol']    = $leer('rol');
    $datos['activo'] = isset($_POST['activo']) ? 1 : 0;
    $password        = $leer('password');
    $confirmar       = $leer('confirmar');

    // Nadie puede quitarse a sí mismo el rol de admin ni desactivarse (se quedaría sin acceso)
    if ($esYo) {
        $datos['rol']    = $usuario['rol'];
        $datos['activo'] = 1;
    }

    if (!Validador::requerido($datos['nombre'])) {
        $errores[] = 'El nombre es obligatorio.';
    } elseif (!Validador::longitud($datos['nombre'], 3, 100)) {
        $errores[] = 'El nombre debe tener entre 3 y 100 caracteres.';
    } elseif (!Validador::soloLetras($datos['nombre'])) {
        $errores[] = 'El nombre solo puede tener letras y espacios.';
    }

    if (!Validador::requerido($datos['correo'])) {
        $errores[] = 'El correo es obligatorio.';
    } elseif (!Validador::correo($datos['correo']) || !Validador::longitud($datos['correo'], 5, 120)) {
        $errores[] = 'El correo no tiene un formato válido.';
    } elseif ($modelo->existeCorreo($datos['correo'], $id)) {
        $errores[] = 'Ya existe otro usuario con ese correo.';
    }

    if (!in_array($datos['rol'], ['admin', 'operativo'], true)) {
        $errores[] = 'Elige un rol válido (administrador u operativo).';
    }

    if ($password !== '') {
        if (!Validador::password($password)) {
            $errores[] = 'La contraseña debe tener mínimo 8 caracteres, con al menos una letra y un número.';
        } elseif ($password !== $confirmar) {
            $errores[] = 'Las contraseñas no coinciden.';
        }
    }

    if (empty($errores)) {
        // La cédula no viaja aquí: el modelo no la actualiza nunca
        $modelo->actualizar($id, [
            'nombre'   => $datos['nombre'],
            'correo'   => $datos['correo'],
            'rol'      => $datos['rol'],
            'activo'   => $datos['activo'],
            'password' => $password,
        ]);
        Sesion::flash('exito', 'Usuario actualizado correctamente.');
        header('Location: ' . $volver);
        exit;
    }
}

$tituloPagina = 'Editar usuario';
require_once __DIR__ . '/../views/partials/header.php';
?>

<div class="encabezado-pagina">
    <h2>Editar usuario</h2>
</div>

<?php if (!empty($errores)): ?>
    <div class="alerta alerta-error">
        <ul>
            <?php foreach ($errores as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="editar.php?id=<?= $id ?>" class="formulario" novalidate>
    <input type="hidden" name="id" value="<?= $id ?>">

    <div class="grid-2">
        <div>
            <label for="nombre">Nombre completo</label>
            <input type="text" id="nombre" name="nombre" value="<?= e($datos['nombre']) ?>" maxlength="100" autofocus>
        </div>
        <div>
            <label for="cedula">Cédula</label>
            <input type="text" id="cedula" value="<?= e($usuario['cedula']) ?>" disabled>
            <p class="nota">La cédula no se puede modificar.</p>
        </div>
    </div>

    <label for="correo">Correo</label>
    <input type="email" id="correo" name="correo" value="<?= e($datos['correo']) ?>" maxlength="120">

    <label for="rol">Rol</label>
    <select id="rol" name="rol" <?= $esYo ? 'disabled' : '' ?>>
        <option value="operativo" <?= $datos['rol'] === 'operativo' ? 'selected' : '' ?>>Operativo</option>
        <option value="admin" <?= $datos['rol'] === 'admin' ? 'selected' : '' ?>>Administrador</option>
    </select>
    <?php if ($esYo): ?><p class="nota">No puedes cambiar tu propio rol ni desactivarte.</p><?php endif; ?>

    <div class="grid-2">
        <div>
            <label for="password">Nueva contraseña (opcional)</label>
            <input type="password" id="password" name="password" placeholder="Déjala vacía para conservar la actual">
        </div>
        <div>
            <label for="confirmar">Confirmar nueva contraseña</label>
            <input type="password" id="confirmar" name="confirmar">
        </div>
    </div>

    <label class="check">
        <input type="checkbox" name="activo" value="1" <?= (int) $datos['activo'] === 1 ? 'checked' : '' ?> <?= $esYo ? 'disabled' : '' ?>>
        Usuario activo
    </label>

    <div class="formulario-acciones">
        <button type="submit" class="boton boton-auto">Guardar cambios</button>
        <a href="index.php" class="boton boton-auto boton-sec">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>
