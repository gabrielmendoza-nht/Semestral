<?php
/**
 * Validador
 * Sanitiza (limpia) y valida (comprueba) los datos que llegan de formularios.
 * Requisito 12. Todos los métodos son estáticos: se usan así:
 *     Validador::correo($email);
 */
class Validador
{
    /* ===================== SANITIZAR (limpiar) ===================== */

    /** Limpia un texto para GUARDARLO: quita espacios y etiquetas HTML (sin codificar) */
    public static function limpiar(string $valor): string
    {
        return trim(strip_tags($valor));
    }

    /**
     * Limpia y normaliza un NOMBRE: "  VASTI   neiel " -> "Vasti Neiel"
     * (sin etiquetas HTML, espacios repetidos juntos y mayúscula inicial en cada palabra)
     */
    public static function nombrePropio(string $valor): string
    {
        $valor = self::limpiar($valor);
        $valor = (string) preg_replace('/\s+/u', ' ', $valor);
        return mb_convert_case(mb_strtolower($valor, 'UTF-8'), MB_CASE_TITLE, 'UTF-8');
    }

    /** Limpia un texto: quita espacios, etiquetas HTML y caracteres peligrosos */
    public static function sanitizar(string $valor): string
    {
        $valor = trim($valor);
        $valor = strip_tags($valor);
        return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
    }

    /** Limpia todos los textos de un arreglo (por ejemplo, todo $_POST) */
    public static function sanitizarArray(array $datos): array
    {
        $limpio = [];
        foreach ($datos as $clave => $valor) {
            $limpio[$clave] = is_string($valor) ? self::sanitizar($valor) : $valor;
        }
        return $limpio;
    }

    /* ===================== VALIDAR (comprobar) ===================== */

    /** El campo no puede venir vacío */
    public static function requerido(?string $valor): bool
    {
        return $valor !== null && trim($valor) !== '';
    }

    /** El texto debe tener entre $min y $max caracteres */
    public static function longitud(string $valor, int $min, int $max): bool
    {
        $largo = mb_strlen(trim($valor), 'UTF-8');
        return $largo >= $min && $largo <= $max;
    }

    /** Solo letras, espacios, apóstrofes y guiones (nombres de personas) */
    public static function soloLetras(string $valor): bool
    {
        return (bool) preg_match('/^[\p{L}\s\'-]+$/u', trim($valor));
    }

    /** Formato de correo electrónico válido */
    public static function correo(string $valor): bool
    {
        return filter_var(trim($valor), FILTER_VALIDATE_EMAIL) !== false;
    }

    /** Cédula: letras, números y guiones, de 5 a 20 caracteres (ej. 8-123-456) */
    public static function cedula(string $valor): bool
    {
        return (bool) preg_match('/^[A-Za-z0-9\-]{5,20}$/', trim($valor));
    }

    /** Número entero dentro de un rango */
    public static function entero($valor, int $min = PHP_INT_MIN, int $max = PHP_INT_MAX): bool
    {
        if (filter_var($valor, FILTER_VALIDATE_INT) === false) {
            return false;
        }
        return (int) $valor >= $min && (int) $valor <= $max;
    }

    /** Contraseña: mínimo 8 caracteres, con al menos una letra y un número */
    public static function password(string $valor): bool
    {
        return mb_strlen($valor, 'UTF-8') >= 8
            && preg_match('/[A-Za-z]/', $valor)
            && preg_match('/\d/', $valor);
    }
}