<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirRol(['admin', 'operativo']);

// Las preguntas pertenecen a un nivel de un tema, así que debe existir al menos uno
$niveles = (new Nivel())->obtenerTodosConTema();
if (empty($niveles)) {
    Sesion::flash('error', 'Primero crea al menos un tema para poder registrar preguntas.');
    header('Location: ' . BASE_URL . 'temas/index.php');
    exit;
}

// Niveles agrupados por tema, para el selector: ['PHP' => [niveles...], ...]
$agrupados = [];
foreach ($niveles as $n) {
    $agrupados[$n['tema']][] = $n;
}

$errores = [];
$datos   = FormularioPregunta::datosIniciales();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$errores, $datos] = FormularioPregunta::procesar($_POST, array_column($niveles, 'id'));

    if (empty($errores)) {
        $datos['created_by'] = Sesion::usuario()['id'];
        (new Pregunta())->crear($datos);

        Sesion::flash('exito', 'Pregunta creada correctamente.');
        header('Location: ' . BASE_URL . 'preguntas/index.php');
        exit;
    }
}

$tituloPagina = 'Nueva pregunta';
$scriptJs     = 'assets/js/pregunta-form.js';
$accionForm   = 'crear.php';
$textoBoton   = 'Guardar';

require_once __DIR__ . '/../views/partials/header.php';
?>

<div class="encabezado-pagina">
    <h2>Nueva pregunta</h2>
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

<?php require __DIR__ . '/../views/partials/form_pregunta.php'; ?>

<?php require_once __DIR__ . '/../views/partials/footer.php'; ?>