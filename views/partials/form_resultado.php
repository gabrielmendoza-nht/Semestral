<?php
/**
 * form_resultado.php
 * Formulario de imágenes de resultado (comparten crear.php y editar.php).
 * Variables: $accionForm $textoBoton $datos $imagenActual $imagenObligatoria
 */
?>
<form method="post" action="<?= e($accionForm) ?>" enctype="multipart/form-data" class="formulario" novalidate>

    <div class="grid-2">
        <div>
            <label for="min_aciertos">Desde cuántos aciertos</label>
            <input type="number" id="min_aciertos" name="min_aciertos"
                   value="<?= e((string) $datos['min_aciertos']) ?>" min="0" max="50">
        </div>

        <div>
            <label for="max_aciertos">Hasta cuántos aciertos</label>
            <input type="number" id="max_aciertos" name="max_aciertos"
                   value="<?= e((string) $datos['max_aciertos']) ?>" min="0" max="50">
        </div>
    </div>
    <p class="nota">Ejemplo: de 5 a 5 para el resultado perfecto, de 3 a 4 para uno bueno, de 0 a 2 para otro. Los rangos no pueden cruzarse.</p>

    <label for="mensaje">Mensaje (opcional)</label>
    <input type="text" id="mensaje" name="mensaje" value="<?= e($datos['mensaje']) ?>"
           placeholder="¡Eres una estrella!" maxlength="150">

    <label for="imagen">Imagen<?= $imagenObligatoria ? ' (obligatoria)' : '' ?></label>
    <?php if (!empty($imagenActual)): ?>
        <img src="<?= BASE_URL . e($imagenActual) ?>" alt="Imagen actual" class="vista-previa">
        <p class="nota">Imagen actual. Elige otra solo si quieres reemplazarla.</p>
    <?php endif; ?>
    <input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/webp,image/gif">
    <p class="nota">Te recomendamos un GIF animado. JPG, PNG, WEBP o GIF. Máximo 2 MB. Si el formulario muestra errores, tendrás que elegir la imagen otra vez.</p>

    <div class="formulario-acciones">
        <button type="submit" class="boton boton-auto"><?= e($textoBoton) ?></button>
        <a href="index.php" class="boton boton-auto boton-sec">Cancelar</a>
    </div>
</form>