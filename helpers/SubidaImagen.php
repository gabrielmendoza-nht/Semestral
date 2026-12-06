<?php
/**
 * SubidaImagen
 * Sube imágenes de forma segura (temas, premios, avatares...).
 * Valida el tipo REAL del archivo, el tamaño y le pone un nombre aleatorio.
 */
class SubidaImagen
{
    /** Tipos permitidos: tipo MIME => extensión */
    private const TIPOS = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    /** Peso máximo: 2 MB */
    private const MAX_BYTES = 2097152;

    /** ¿El usuario eligió algún archivo en el formulario? */
    public static function hayArchivo(array $archivo): bool
    {
        return isset($archivo['error']) && $archivo['error'] !== UPLOAD_ERR_NO_FILE;
    }

    /**
     * Valida y guarda la imagen en assets/img/<subcarpeta>/.
     * Devuelve la ruta relativa que se guarda en la base de datos.
     * Si algo no es válido lanza InvalidArgumentException con un mensaje claro.
     */
    public static function guardar(array $archivo, string $subcarpeta): string
    {
        if ($archivo['error'] !== UPLOAD_ERR_OK) {
            throw new InvalidArgumentException(self::mensajeError((int) $archivo['error']));
        }

        if ($archivo['size'] > self::MAX_BYTES) {
            throw new InvalidArgumentException('La imagen no puede pesar más de 2 MB.');
        }

        if (!is_uploaded_file($archivo['tmp_name'])) {
            throw new InvalidArgumentException('El archivo recibido no es válido.');
        }

        // Se revisa el contenido real del archivo, no solo su extensión
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->file($archivo['tmp_name']);

        if (!isset(self::TIPOS[$mime])) {
            throw new InvalidArgumentException('Solo se permiten imágenes JPG, PNG, WEBP o GIF.');
        }

        $carpeta = BASE_PATH . '/assets/img/' . $subcarpeta;
        if (!is_dir($carpeta) && !mkdir($carpeta, 0775, true)) {
            throw new RuntimeException('No se pudo crear la carpeta de imágenes.');
        }

        $nombre = bin2hex(random_bytes(8)) . '.' . self::TIPOS[$mime];

        if (!move_uploaded_file($archivo['tmp_name'], $carpeta . '/' . $nombre)) {
            throw new RuntimeException('No se pudo guardar la imagen.');
        }

        return 'assets/img/' . $subcarpeta . '/' . $nombre;
    }

    /** Borra una imagen guardada (solo si está dentro de assets/img/) */
    public static function borrar(?string $ruta): void
    {
        if ($ruta === null || $ruta === '') {
            return;
        }
        if (strpos($ruta, 'assets/img/') !== 0 || strpos($ruta, '..') !== false) {
            return;
        }

        $completa = BASE_PATH . '/' . $ruta;
        if (is_file($completa)) {
            unlink($completa);
        }
    }

    /** Mensaje en español para los errores de subida de PHP */
    private static function mensajeError(int $codigo): string
    {
        if ($codigo === UPLOAD_ERR_INI_SIZE || $codigo === UPLOAD_ERR_FORM_SIZE) {
            return 'La imagen es demasiado grande (máximo 2 MB).';
        }
        if ($codigo === UPLOAD_ERR_PARTIAL) {
            return 'La imagen se subió de forma incompleta. Intenta de nuevo.';
        }
        return 'No se pudo subir la imagen. Intenta de nuevo.';
    }
}