<?php
/**
 * FormularioPregunta
 * Valida y arma los datos del formulario de preguntas.
 * Lo usan crear.php y editar.php para no repetir las mismas validaciones.
 */
class FormularioPregunta
{
    /** Valores con los que arranca un formulario vacío */
    public static function datosIniciales(): array
    {
        return [
            'nivel_id'    => '',
            'tipo'        => 'multiple',
            'enunciado'   => '',
            'puntos'      => 10,
            'activo'      => 1,
            'textos'      => ['', '', '', ''],   // 4 casillas de opciones (opción múltiple)
            'correcta'    => '',                 // casilla marcada (0 a 3)
            'correcta_vf' => 'verdadero',        // verdadero o falso
            'opciones'    => [],                 // opciones finales listas para guardar
        ];
    }

    /**
     * Procesa lo que llegó en $_POST.
     * Devuelve [$errores, $datos]. Si no hay errores, $datos['opciones'] está lista.
     */
    public static function procesar(array $post, array $idsNiveles): array
    {
        $errores = [];
        $datos   = self::datosIniciales();

        // Lee un campo como texto (si alguien manda un arreglo, lo ignora)
        $campo = function (string $nombre) use ($post): string {
            $valor = $post[$nombre] ?? '';
            return is_string($valor) ? $valor : '';
        };

        $datos['nivel_id']    = $campo('nivel_id');
        $datos['tipo']        = $campo('tipo');
        $datos['enunciado']   = Validador::limpiar($campo('enunciado'));
        $datos['puntos']      = $campo('puntos');
        $datos['activo']      = isset($post['activo']) ? 1 : 0;
        $datos['correcta']    = $campo('correcta');
        $datos['correcta_vf'] = $campo('correcta_vf');

        $enviados = is_array($post['textos'] ?? null) ? $post['textos'] : [];
        for ($i = 0; $i < 4; $i++) {
            $texto = $enviados[$i] ?? '';
            $datos['textos'][$i] = is_string($texto) ? Validador::limpiar($texto) : '';
        }

        // ---- Tema y nivel ----
        if (!Validador::entero($datos['nivel_id'], 1)
            || !in_array((int) $datos['nivel_id'], array_map('intval', $idsNiveles), true)) {
            $errores[] = 'Elige el tema y el nivel al que pertenece la pregunta.';
        }

        // ---- Tipo ----
        if (!in_array($datos['tipo'], ['multiple', 'verdadero_falso'], true)) {
            $errores[] = 'Elige un tipo de pregunta válido.';
        }

        // ---- Enunciado ----
        if (!Validador::requerido($datos['enunciado'])) {
            $errores[] = 'Escribe la pregunta.';
        } elseif (!Validador::longitud($datos['enunciado'], 5, 500)) {
            $errores[] = 'La pregunta debe tener entre 5 y 500 caracteres.';
        }

        // ---- Puntos ----
        if (!Validador::entero($datos['puntos'], 1, 100)) {
            $errores[] = 'Los puntos deben ser un número entre 1 y 100.';
        }

        // ---- Opciones según el tipo ----
        if ($datos['tipo'] === 'multiple') {
            $datos['opciones'] = self::opcionesMultiple($datos, $errores);
        } elseif ($datos['tipo'] === 'verdadero_falso') {
            $datos['opciones'] = self::opcionesVerdaderoFalso($datos, $errores);
        }

        // Si todo está bien, los números se convierten a enteros
        if (empty($errores)) {
            $datos['nivel_id'] = (int) $datos['nivel_id'];
            $datos['puntos']   = (int) $datos['puntos'];
        }

        return [$errores, $datos];
    }

    /** Opción múltiple: 2 a 4 opciones sin repetir y una sola correcta */
    private static function opcionesMultiple(array $datos, array &$errores): array
    {
        $opciones = [];
        $vistos   = [];
        $correcta = Validador::entero($datos['correcta'], 0, 3) ? (int) $datos['correcta'] : -1;

        for ($i = 0; $i < 4; $i++) {
            $texto = $datos['textos'][$i];

            if ($texto === '') {
                continue;   // casilla vacía: se ignora
            }
            if (!Validador::longitud($texto, 1, 255)) {
                $errores[] = 'Cada opción puede tener máximo 255 caracteres.';
                continue;
            }

            $clave = mb_strtolower($texto, 'UTF-8');
            if (in_array($clave, $vistos, true)) {
                $errores[] = 'Las opciones no pueden repetirse.';
                continue;
            }
            $vistos[] = $clave;

            $opciones[] = ['texto' => $texto, 'es_correcta' => ($i === $correcta) ? 1 : 0];
        }

        if (count($opciones) < 2) {
            $errores[] = 'Escribe al menos 2 opciones de respuesta.';
        } elseif (array_sum(array_column($opciones, 'es_correcta')) !== 1) {
            $errores[] = 'Marca cuál es la respuesta correcta (la opción marcada debe tener texto).';
        }

        return $opciones;
    }

    /** Verdadero/Falso: siempre dos opciones fijas y una correcta */
    private static function opcionesVerdaderoFalso(array $datos, array &$errores): array
    {
        if (!in_array($datos['correcta_vf'], ['verdadero', 'falso'], true)) {
            $errores[] = 'Indica si la respuesta correcta es Verdadero o Falso.';
            return [];
        }

        return [
            ['texto' => 'Verdadero', 'es_correcta' => $datos['correcta_vf'] === 'verdadero' ? 1 : 0],
            ['texto' => 'Falso',     'es_correcta' => $datos['correcta_vf'] === 'falso' ? 1 : 0],
        ];
    }
}