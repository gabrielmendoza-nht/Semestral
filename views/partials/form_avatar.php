<?php
/**
 * form_avatar.php
 * Formulario de avatares que comparten crear.php y editar.php.
 * Variables que debe recibir:
 *   $accionForm  $textoBoton  $datos  $imagenActual  $imagenObligatoria
 */
?>
<form method="post" action="<?= e($accionForm) ?>" enctype="multipart/form-data" class="formulario" novalidate>

    <label for="nombre">Nombre del avatar</label>
    <input type="text" id="nombre" name="nombre" value="<?= e($datos['nombre']) ?>"
           placeholder="Gatita estrella" maxlength="60">

    <label for="imagen">Imagen<?= $imagenObligatoria ? ' (obligatoria)' : '' ?></label>
    <?php if (!empty($imagenActual)): ?>
        <img src="<?= BASE_URL . e($imagenActual) ?>" alt="Imagen actual" class="vista-previa vista-previa-avatar">
        <p class="nota">Imagen actual. Elige otra solo si quieres reemplazarla.</p>
    <?php endif; ?>
    <input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/webp,image/gif">
    <p class="nota">JPG, PNG, WEBP o GIF. Máximo 2 MB. Si el formulario muestra errores, tendrás que elegir la imagen otra vez.</p>

    <label class="check">
        <input type="checkbox" name="activo" value="1" <?= (int) $datos['activo'] === 1 ? 'checked' : '' ?>>
        Avatar activo
    </label>

    <div class="formulario-acciones">
        <button type="submit" class="boton boton-auto"><?= e($textoBoton) ?></button>
        <a href="index.php" class="boton boton-auto boton-sec">Cancelar</a>
    </div>
</form>