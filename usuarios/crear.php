<?php
/**
 * usuarios/crear.php
 * Crea un usuario ADMINISTRATIVO (admin u operativo). Solo lo hace un administrador.
 * El registro público (registro.php) es el que crea jugadores.
 */
require_once __DIR__ . '/../config/config.php';
Sesion::exigirRol(['admin']);

$modelo  = new Usuario();
$errores = [];
$datos   = ['nombre' => '', 'cedula' => '', 'correo' => '', 'rol' => 'operativo', 'activo' => 1];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $leer = fn(string $campo): string => is_string($_POST[$campo] ?? null) ? $_POST[$campo] : '';

    $datos['nombre'] = Validador::nombrePropio($leer('nombre'));
    $datos['cedula'] = mb_strtoupper(Validador::limpiar($leer('cedula')), 'UTF-8');
    $datos['correo'] = mb_strtolower(Validador::limpiar($leer('correo')), 'UTF-8');
    $datos['rol']    = $leer('rol');
    $datos['activo'] = isset($_POST['activo']) ? 1 : 0;
    $password        = $leer('password');
    $confirmar       = $leer('confirmar');

    if (!Validador::requerido($datos['nombre'])) {
        $errores[] = 'El nombre es obligatorio.';
    } elseif (!Validador::longitud($datos['nombre'], 3, 100)) {
        $errores[] = 'El nombre debe tener entre 3 y 100 caracteres.';
    } elseif (!Validador::soloLetras($datos['nombre'])) {
        $errores[] = 'El nombre solo puede tener letras y espacios.';
    }

    if (!Validador::requerido($datos['cedula'])) {
        $errores[] = 'La cédula es obligatoria.';
    } elseif (!Validador::cedula($datos['cedula'])) {
        $errores[] = 'La cédula solo puede tener letras, números y guiones (de 5 a 20 caracteres).';
    } elseif ($modelo->existeCedula($datos['cedula'])) {
        $errores[] = 'Ya existe un usuario con esa cédula.';
    }

    if (!Validador::requerido($datos['correo'])) {
        $errores[] = 'El correo es obligatorio.';
    } elseif (!Validador::correo($datos['correo']) || !Validador::longitud($datos['correo'], 5, 120)) {
        $errores[] = 'El correo no tiene un formato válido.';
    } elseif ($modelo->existeCorreo($datos['correo'])) {
        $errores[] = 'Ya existe un usuario con ese correo.';
    }

    if (!in_array($datos['rol'], ['admin', 'operativo'], true)) {
        $errores[] = 'Elige un rol válido (administrador u operativo).';
    }

    if (!Validador::requerido($password)) {
        $errores[] = 'La contraseña es obligatoria.';
    } elseif (!Validador::password($password)) {
        $errores[] = 'La contraseña debe tener mínimo 8 caracteres, con al menos una letra y un número.';
    } elseif ($password !== $confirmar) {
        $errores[] = 'Las contraseñas no coinciden.';
    }

    if (empty($errores)) {
        $modelo->crear([
            'cedula'   => $datos['cedula'],
            'nombre'   => $datos['nombre'],
            'correo'   => $datos['correo'],
            'password' => $password,
            'rol'      => $datos['rol'],
            'activo'   => $datos['activo'],
        ]);
        Sesion::flash('exito', 'Usuario creado correctamente.');
        header('Location: ' . BASE_URL . 'usuarios/index.php');
        exit;
    }
}

$tituloPagina = 'Nuevo usuario';
require_once __DIR__ . '/../views/partials/header.php';
?>

<div class="encabezado-pagina">
    <h2>Nuevo usuario administrativo</h2>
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

<form method="post" action="crear.php" class="formulario" novalidate>
    <div class="grid-2">
        <div>
            <label for="nombre">Nombre completo</label>
            <input type="text" id="nombre" name="nombre" value="<?= e($datos['nombre']) ?>" maxlength="100" autofocus>
        </div>
        <div>
            <label for="cedula">Cédula</label>
            <input type="text" id="cedula" name="cedula" value="<?= e($datos['cedula']) ?>" maxlength="20" placeholder="8-123-456">
            <p class="nota">Después de crear el usuario, la cédula ya no se puede cambiar.</p>
        </div>
    </div>

    <label for="correo">Correo</label>
    <input type="email" id="correo" name="correo" value="<?= e($datos['correo']) ?>" maxlength="120">

    <label for="rol">Rol</label>
    <select id="rol" name="rol">
        <option value="operativo" <?= $datos['rol'] === 'operativo' ? 'selected' : '' ?>>Operativo (alimenta temas, preguntas y premios)</option>
        <option value="admin" <?= $datos['rol'] === 'admin' ? 'selected' : '' ?>>Administrador (todo lo anterior y gestiona usuarios)</option>
    </select>

    <div class="grid-2">
        <div>
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" placeholder="Mínimo 8 caracteres">
        </div>
        <div>
            <label for="confirmar">Confirmar contraseña</label>
            <input type="password" id="confirmar" name="confirmar">
        </div>
    </div>

    <label class="check">
        <input type="checkbox" name="activo" value="1" <?= (int) $datos['activo'] === 1 ? 'checked' : '' ?>>
        Usuario activo
    </label>

    <div class="formulario-acciones">
        <button type="submit" class="boton boton-auto">Crear usuario</button>
        <a href="index.php" class="boton boton-auto boton-sec">Cancelar</a>
    </div>
</form>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>
