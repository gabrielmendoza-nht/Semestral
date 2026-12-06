<?php
require_once __DIR__ . '/../config/config.php';
Sesion::exigirRol(['admin', 'operativo']);

$volver = BASE_URL . 'preguntas/index.php';
$modelo = new Pregunta();

// ---- 1) Validar el id de la dirección (?id=5) ----
$idRecibido = $_GET['id'] ?? '';
if (!Validador::entero($idRecibido, 1)) {
    Sesion::flash('error', 'La pregunta solicitada no es válida.');
    header('Location: ' . $volver);
    exit;
}
$id = (int) $idRecibido;

// ---- 2) Buscar la pregunta ----
$pregunta = $modelo->obtenerPorId($id);
if (!$pregunta) {
    Sesion::flash('error', 'No se encontró esa pregunta.');
    header('Location: ' . $volver);
    exit;
}

// Niveles agrupados por tema, para el selector
$niveles   = (new Nivel())->obtenerTodosConTema();
$agrupados = [];
foreach ($niveles as $n) {
    $agrupados[$n['tema']][] = $n;
}

// ---- 3) Llenar el formulario con lo que ya está guardado ----
$errores = [];
$datos   = FormularioPregunta::datosIniciales();

$datos['nivel_id']  = (int) $pregunta['theme_level_id'];
$datos['tipo']      = $pregunta['tipo'];
$datos['enunciado'] = $pregunta['enunciado'];
$datos['puntos']    = (int) $pregunta['puntos'];
$datos['activo']    = (int) $pregunta['activo'];

$opciones = $modelo->obtenerOpciones($id);
if ($pregunta['tipo'] === 'multiple') {
    foreach ($opciones as $i => $o) {
        if ($i < 4) {
            $datos['textos'][$i] = $o['texto'];
            if ((int) $o['es_correcta'] === 1) {
                $datos['correcta'] = $i;
            }
        }
    }
} else {
    foreach ($opciones as $o) {
        if ((int) $o['es_correcta'] === 1) {
            $datos['correcta_vf'] = mb_strtolower($o['texto'], 'UTF-8') === 'falso' ? 'falso' : 'verdadero';
        }
    }
}

// ---- 4) Si se envió el formulario ----
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$errores, $datos] = FormularioPregunta::procesar($_POST, array_column($niveles, 'id'));

    if (empty($errores)) {
        $modelo->actualizar($id, $datos);

        Sesion::flash('exito', 'Pregunta actualizada correctamente.');
        header('Location: ' . $volver);
        exit;
    }
}

$tituloPagina = 'Editar pregunta';
$scriptJs     = 'assets/js/pregunta-form.js';
$accionForm   = 'editar.php?id=' . $id;
$textoBoton   = 'Guardar cambios';

require_once __DIR__ . '/../views/partials/header.php';
?>

<div class="encabezado-pagina">
    <h2>Editar pregunta</h2>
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