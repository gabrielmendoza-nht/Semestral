<?php
/**
 * Reporte
 * Consultas del reporte de jugadores (Requisito 15): totales, distribución por
 * nivel, avance por jugador/tema y tiempos. No modifica ninguna tabla.
 */
class Reporte
{
    private PDO $db;

    /** Datos ya calculados (se arman una sola vez por petición) */
    private ?array $cache = null;

    /** Columna de games que guarda cuándo empezó la partida (null si no existe) */
    private ?string $columnaInicio = null;
    private bool $inicioRevisado   = false;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    /* ===================== TOTALES ===================== */

    /** Total de jugadores, partidas, promedio de puntuación y tema más popular */
    public function resumen(): array
    {
        $sql = "SELECT
                   (SELECT COUNT(*) FROM users u WHERE (u.rol = 'jugador' OR EXISTS (SELECT 1 FROM games gx WHERE gx.user_id = u.id)) AND u.activo = 1) AS jugadores,
                   (SELECT COUNT(*) FROM games WHERE fin IS NOT NULL)                AS partidas,
                   (SELECT COALESCE(AVG(puntaje), 0) FROM games WHERE fin IS NOT NULL) AS promedio,
                   (SELECT COALESCE(AVG(tiempo_seg), 0) FROM game_responses)         AS tiempo_respuesta";
        $fila = $this->db->query($sql)->fetch();

        $popular = $this->db->query(
            'SELECT t.nombre, COUNT(*) AS partidas
               FROM games g
         INNER JOIN theme_levels l ON l.id = g.theme_level_id
         INNER JOIN themes t       ON t.id = l.theme_id
              WHERE g.fin IS NOT NULL
           GROUP BY t.id, t.nombre
           ORDER BY partidas DESC, t.nombre
              LIMIT 1'
        )->fetch();

        return [
            'jugadores'        => (int) $fila['jugadores'],
            'partidas'         => (int) $fila['partidas'],
            'promedio'         => round((float) $fila['promedio'], 1),
            'tiempo_respuesta' => round((float) $fila['tiempo_respuesta'], 1),
            'tema_popular'     => $popular ? $popular['nombre'] : 'Sin partidas todavía',
            'partidas_popular' => $popular ? (int) $popular['partidas'] : 0,
        ];
    }

    /* ===================== SECCIONES DEL REPORTE ===================== */

    /** Cuántos jugadores están en cada nivel (más "Sin partidas") */
    public function distribucionPorNivel(): array
    {
        return $this->datos()['distribucion'];
    }

    /** Una fila por jugador y tema: nivel actual, niveles aprobados y % de avance */
    public function avancePorJugador(): array
    {
        return $this->datos()['avance'];
    }

    /** Tiempo promedio que cada jugador tarda en responder, por tema */
    public function tiemposDeRespuesta(): array
    {
        return $this->datos()['respuesta'];
    }

    /** Tiempo entre terminar un nivel y empezar el siguiente */
    public function tiemposEntreNiveles(): array
    {
        return $this->datos()['transiciones'];
    }

    /** true si se pudo medir contra el inicio real de la partida */
    public function mideDesdeInicio(): bool
    {
        return $this->columnaInicio() !== null;
    }

    /* ===================== FORMATO ===================== */

    /** 125 -> "2 min 5 s", 4000 -> "1 h 6 min" */
    public static function duracion(int $segundos): string
    {
        if ($segundos < 60) {
            return $segundos . ' s';
        }
        if ($segundos < 3600) {
            return intdiv($segundos, 60) . ' min ' . ($segundos % 60) . ' s';
        }
        if ($segundos < 86400) {
            return intdiv($segundos, 3600) . ' h ' . intdiv($segundos % 3600, 60) . ' min';
        }
        return intdiv($segundos, 86400) . ' d ' . intdiv($segundos % 86400, 3600) . ' h';
    }

    /* ===================== CÁLCULO INTERNO ===================== */

    private function datos(): array
    {
        if ($this->cache !== null) {
            return $this->cache;
        }

        /* --- 1. Jugadores activos --- */
        $jugadores = $this->db->query(
            "SELECT u.id, u.nombre, u.correo FROM users u
              WHERE (u.rol = 'jugador' OR EXISTS (SELECT 1 FROM games gx WHERE gx.user_id = u.id)) AND u.activo = 1 ORDER BY u.nombre"
        )->fetchAll();

        /* --- 2. Niveles de cada tema, en orden --- */
        $filasNiveles = $this->db->query(
            'SELECT l.id, l.theme_id, l.nombre, l.orden, t.nombre AS tema
               FROM theme_levels l
         INNER JOIN themes t ON t.id = l.theme_id
              WHERE t.activo = 1
           ORDER BY t.nombre, l.orden'
        )->fetchAll();

        $temas = [];   // tema_id => ['nombre' => , 'niveles' => [nivel...]]
        foreach ($filasNiveles as $n) {
            $id = (int) $n['theme_id'];
            $temas[$id]['nombre']    = $n['tema'];
            $temas[$id]['niveles'][] = [
                'id'     => (int) $n['id'],
                'nombre' => $n['nombre'],
                'orden'  => (int) $n['orden'],
            ];
        }

        /* --- 3. Lo que hizo cada jugador en cada nivel --- */
        $inicio = $this->columnaInicio();
        $campoInicio = $inicio !== null ? 'MIN(g.`' . $inicio . '`)' : 'NULL';

        $filasJuego = $this->db->query(
            'SELECT g.user_id, g.theme_level_id,
                    SUM(CASE WHEN g.fin IS NOT NULL THEN 1 ELSE 0 END)           AS partidas,
                    MAX(g.aprobado)                                              AS aprobado,
                    MAX(CASE WHEN g.fin IS NOT NULL THEN g.puntaje END)          AS mejor,
                    MIN(CASE WHEN g.aprobado = 1 THEN g.fin END)                 AS fin_aprobado,
                    ' . $campoInicio . '                                         AS primer_inicio
               FROM games g
           GROUP BY g.user_id, g.theme_level_id'
        )->fetchAll();

        $juego = [];   // [user_id][nivel_id] => fila
        foreach ($filasJuego as $f) {
            $juego[(int) $f['user_id']][(int) $f['theme_level_id']] = $f;
        }

        /* --- 4. Tiempo de respuesta por jugador y tema --- */
        $filasResp = $this->db->query(
            'SELECT g.user_id, l.theme_id,
                    AVG(gr.tiempo_seg) AS promedio,
                    MIN(gr.tiempo_seg) AS minimo,
                    MAX(gr.tiempo_seg) AS maximo,
                    COUNT(*)           AS respuestas
               FROM game_responses gr
         INNER JOIN games g        ON g.id = gr.game_id
         INNER JOIN theme_levels l ON l.id = g.theme_level_id
           GROUP BY g.user_id, l.theme_id'
        )->fetchAll();

        $resp = [];    // [user_id][tema_id] => fila
        foreach ($filasResp as $f) {
            $resp[(int) $f['user_id']][(int) $f['theme_id']] = $f;
        }

        /* --- 5. Armar las secciones --- */
        $avance = $respuesta = $transiciones = [];
        $conteo = [];          // nombre de nivel => jugadores
        $ordenNivel = [];      // nombre de nivel => orden (para ordenar el resultado)
        $sinPartidas = 0;

        foreach ($temas as $tema) {
            foreach ($tema['niveles'] as $nv) {
                $conteo[$nv['nombre']]     = 0;
                $ordenNivel[$nv['nombre']] = min($ordenNivel[$nv['nombre']] ?? PHP_INT_MAX, $nv['orden']);
            }
        }

        foreach ($jugadores as $j) {
            $uid        = (int) $j['id'];
            $mejorOrden = 0;       // nivel más avanzado en el que está este jugador
            $mejorNivel = null;
            $jugoAlgo   = false;

            foreach ($temas as $temaId => $tema) {
                $niveles   = $tema['niveles'];
                $total     = count($niveles);
                $aprobados = 0;
                $partidas  = 0;
                $puntos    = 0;
                $actual    = null;

                foreach ($niveles as $nv) {
                    $f = $juego[$uid][$nv['id']] ?? null;
                    $partidas += $f ? (int) $f['partidas'] : 0;
                    $puntos   += ($f && $f['mejor'] !== null) ? (int) $f['mejor'] : 0;

                    if ($f && (int) $f['aprobado'] === 1) {
                        $aprobados++;
                    } elseif ($actual === null) {
                        $actual = $nv;   // primer nivel que aún no aprueba
                    }
                }

                if ($partidas === 0) {
                    continue;   // no ha jugado este tema
                }
                $jugoAlgo = true;

                $completo = ($actual === null);
                if ($completo) {
                    $actual = $niveles[$total - 1];
                }

                $avance[] = [
                    'jugador'   => $j['nombre'],
                    'correo'    => $j['correo'],
                    'tema'      => $tema['nombre'],
                    'nivel'     => $actual['nombre'] . ($completo ? ' (tema completo)' : ''),
                    'aprobados' => $aprobados,
                    'total'     => $total,
                    'porcentaje' => $total > 0 ? (int) round($aprobados * 100 / $total) : 0,
                    'partidas'  => $partidas,
                    'puntos'    => $puntos,
                ];

                if ($actual['orden'] >= $mejorOrden) {
                    $mejorOrden = $actual['orden'];
                    $mejorNivel = $actual['nombre'];
                }

                // Tiempo de respuesta de este jugador en este tema
                if (isset($resp[$uid][$temaId])) {
                    $r = $resp[$uid][$temaId];
                    $respuesta[] = [
                        'jugador'    => $j['nombre'],
                        'tema'       => $tema['nombre'],
                        'respuestas' => (int) $r['respuestas'],
                        'promedio'   => round((float) $r['promedio'], 1),
                        'minimo'     => (int) $r['minimo'],
                        'maximo'     => (int) $r['maximo'],
                    ];
                }

                // Tiempo entre un nivel y el siguiente
                for ($i = 0; $i < $total - 1; $i++) {
                    $a = $juego[$uid][$niveles[$i]['id']]     ?? null;
                    $b = $juego[$uid][$niveles[$i + 1]['id']] ?? null;
                    if (!$a || !$b || empty($a['fin_aprobado'])) {
                        continue;
                    }

                    // Con columna de inicio: termina nivel A -> empieza nivel B.
                    // Sin ella: termina nivel A -> termina nivel B (aproximado).
                    $hasta = $inicio !== null ? ($b['primer_inicio'] ?? null) : ($b['fin_aprobado'] ?? null);
                    if (empty($hasta)) {
                        continue;
                    }

                    $seg = strtotime((string) $hasta) - strtotime((string) $a['fin_aprobado']);
                    if ($seg < 0) {
                        $seg = 0;
                    }

                    $transiciones[] = [
                        'jugador'  => $j['nombre'],
                        'tema'     => $tema['nombre'],
                        'de'       => $niveles[$i]['nombre'],
                        'a'        => $niveles[$i + 1]['nombre'],
                        'segundos' => $seg,
                        'minutos'  => round($seg / 60, 1),
                        'texto'    => self::duracion($seg),
                    ];
                }
            }

            if ($jugoAlgo && $mejorNivel !== null) {
                $conteo[$mejorNivel]++;
            } else {
                $sinPartidas++;
                $avance[] = [
                    'jugador' => $j['nombre'], 'correo' => $j['correo'], 'tema' => 'Sin partidas',
                    'nivel' => '-', 'aprobados' => 0, 'total' => 0, 'porcentaje' => 0,
                    'partidas' => 0, 'puntos' => 0,
                ];
            }
        }

        // Distribución ordenada por nivel (Novato, Principiante, Experto...)
        uksort($conteo, fn($x, $y) => $ordenNivel[$x] <=> $ordenNivel[$y] ?: strcmp($x, $y));
        $distribucion = [];
        foreach ($conteo as $nombre => $cantidad) {
            $distribucion[] = ['nivel' => $nombre, 'jugadores' => $cantidad];
        }
        $distribucion[] = ['nivel' => 'Sin partidas', 'jugadores' => $sinPartidas];

        return $this->cache = [
            'distribucion' => $distribucion,
            'avance'       => $avance,
            'respuesta'    => $respuesta,
            'transiciones' => $transiciones,
        ];
    }

    /** Busca en games la columna con la hora de inicio, si existe */
    private function columnaInicio(): ?string
    {
        if (!$this->inicioRevisado) {
            $columnas = $this->db->query('SHOW COLUMNS FROM games')->fetchAll(PDO::FETCH_COLUMN);
            foreach (['inicio', 'fecha_inicio', 'created_at', 'creado_en'] as $nombre) {
                if (in_array($nombre, $columnas, true)) {
                    $this->columnaInicio = $nombre;
                    break;
                }
            }
            $this->inicioRevisado = true;
        }
        return $this->columnaInicio;
    }
}