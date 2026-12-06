<?php
/**
 * excel.php
 * Descarga el reporte de jugadores como un archivo Excel (.xlsx) de 4 hojas
 * (Requisito 15). Solo para administradores y operativos.
 *
 * Este archivo NO muestra ninguna página: arma el Excel y lo manda al
 * navegador, que lo descarga.
 */
require_once __DIR__ . '/../config/config.php';
Sesion::exigirRol(['admin', 'operativo']);

date_default_timezone_set('America/Panama');

// ---- Los datos (los calcula la clase Reporte) ----
$reporte      = new Reporte();
$resumen      = $reporte->resumen();
$distribucion = $reporte->distribucionPorNivel();
$avance       = $reporte->avancePorJugador();
$respuesta    = $reporte->tiemposDeRespuesta();
$transiciones = $reporte->tiemposEntreNiveles();

// ---- Atajos para escribir las celdas con estilo ----
$titulo      = fn(string $texto): array => ['v' => $texto, 's' => XlsxWriter::ESTILO_TITULO];
$encabezado  = fn(string $texto): array => ['v' => $texto, 's' => XlsxWriter::ESTILO_ENCABEZADO];
$etiqueta    = fn(string $texto): array => ['v' => $texto, 's' => XlsxWriter::ESTILO_ETIQUETA];
$decimal     = fn(float $numero): array => ['v' => $numero, 's' => XlsxWriter::ESTILO_DECIMAL];
$porcentaje  = fn(int $numero): array => ['v' => $numero, 's' => XlsxWriter::ESTILO_PORCENTAJE];

$libro = new XlsxWriter();

/* =====================================================
   HOJA 1: Resumen y distribución por nivel
   ===================================================== */
$filas = [];
$filas[] = [$titulo('Reporte del Sistema de Trivias')];
$filas[] = ['Generado el ' . date('d/m/Y H:i')];
$filas[] = [];
$filas[] = [$encabezado('Indicador'), $encabezado('Valor')];
$filas[] = [$etiqueta('Total de jugadores'), (int) $resumen['jugadores']];
$filas[] = [$etiqueta('Total de partidas'), (int) $resumen['partidas']];
$filas[] = [$etiqueta('Promedio de puntuación'), $decimal((float) $resumen['promedio'])];
$filas[] = [
    $etiqueta('Tema más popular'),
    $resumen['partidas_popular'] > 0
        ? $resumen['tema_popular'] . ' (' . $resumen['partidas_popular'] . ' partidas)'
        : $resumen['tema_popular'],
];
$filas[] = [$etiqueta('Tiempo promedio de respuesta (s)'), $decimal((float) $resumen['tiempo_respuesta'])];
$filas[] = [];
$filas[] = [$titulo('Jugadores por nivel')];
$filas[] = [$encabezado('Nivel'), $encabezado('Jugadores')];

foreach ($distribucion as $d) {
    $filas[] = [$d['nivel'], (int) $d['jugadores']];
}

$libro->agregarHoja('Resumen', $filas, [36, 30]);

/* =====================================================
   HOJA 2: Avance por jugador y tema
   ===================================================== */
$filas = [[
    $encabezado('Jugador'), $encabezado('Correo'), $encabezado('Tema'), $encabezado('Nivel actual'),
    $encabezado('Niveles aprobados'), $encabezado('Total de niveles'), $encabezado('% de avance'),
    $encabezado('Partidas'), $encabezado('Puntos'),
]];

foreach ($avance as $a) {
    $filas[] = [
        $a['jugador'],
        $a['correo'],
        $a['tema'],
        $a['nivel'],
        (int) $a['aprobados'],
        (int) $a['total'],
        $porcentaje((int) $a['porcentaje']),
        (int) $a['partidas'],
        (int) $a['puntos'],
    ];
}

if (empty($avance)) {
    $filas[] = ['Todavía no hay jugadores con partidas.'];
}

$libro->agregarHoja('Avance por jugador', $filas, [26, 30, 18, 26, 16, 16, 14, 12, 12]);

/* =====================================================
   HOJA 3: Tiempo de respuesta
   ===================================================== */
$filas = [[
    $encabezado('Jugador'), $encabezado('Tema'), $encabezado('Respuestas'),
    $encabezado('Promedio (s)'), $encabezado('Mínimo (s)'), $encabezado('Máximo (s)'),
]];

foreach ($respuesta as $r) {
    $filas[] = [
        $r['jugador'],
        $r['tema'],
        (int) $r['respuestas'],
        $decimal((float) $r['promedio']),
        (int) $r['minimo'],
        (int) $r['maximo'],
    ];
}

if (empty($respuesta)) {
    $filas[] = ['Todavía no hay respuestas registradas.'];
}

$libro->agregarHoja('Tiempo de respuesta', $filas, [26, 18, 14, 14, 14, 14]);

/* =====================================================
   HOJA 4: Tiempo entre niveles
   ===================================================== */
$nota = $reporte->mideDesdeInicio()
    ? 'Tiempo desde que el jugador aprueba un nivel hasta que empieza el siguiente.'
    : 'Tiempo (aproximado) desde que el jugador aprueba un nivel hasta que aprueba el siguiente.';

$filas = [
    [$nota],
    [],
    [
        $encabezado('Jugador'), $encabezado('Tema'), $encabezado('De nivel'), $encabezado('A nivel'),
        $encabezado('Tiempo'), $encabezado('Minutos'), $encabezado('Segundos'),
    ],
];

foreach ($transiciones as $t) {
    $filas[] = [
        $t['jugador'],
        $t['tema'],
        $t['de'],
        $t['a'],
        $t['texto'],
        $decimal((float) $t['minutos']),
        (int) $t['segundos'],
    ];
}

if (empty($transiciones)) {
    $filas[] = ['Todavía no hay jugadores que hayan pasado de un nivel al siguiente.'];
}

$libro->agregarHoja('Tiempo entre niveles', $filas, [26, 18, 16, 16, 18, 12, 12]);

/* =====================================================
   Se arma el archivo y se manda al navegador
   ===================================================== */
$libro->descargar('reporte_trivias_' . date('Y-m-d_H-i') . '.xlsx');
exit;