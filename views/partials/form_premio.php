<?php
/**
 * form_premio.php
 * Formulario de premios que comparten crear.php y editar.php.
 * Variables que debe recibir:
 *   $accionForm  $textoBoton  $datos  $agrupados (niveles por tema)
 *   $imagenActual (ruta de la imagen guardada o null)  $imagenObligatoria (true/false)
 */
?>
<form method="post" action="<?= e($accionForm) ?>" enctype="multipart/form-data" class="formulario" novalidate>

    <div class="grid-2">
        <div>
            <label for="nivel_id">Tema y nivel que premia</label>
            <select id="nivel_id" name="nivel_id">
                <option value="">-- Elige --</option>
                <?php foreach ($agrupados as $tema => $lista): ?>
                    <optgroup label="<?= e((string) $tema) ?>">
                        <?php foreach ($lista as $n): ?>
                            <option value="<?= (int) $n['id'] ?>"
                                <?= (string) $datos['nivel_id'] === (string) $n['id'] ? 'selected' : '' ?>>
                                <?= e($n['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </optgroup>
                <?php endforeach; ?>
            </select>
            <p class="nota">El jugador gana este premio al aprobar ese nivel. Cada nivel tiene un solo premio.</p>
        </div>

        <div>
            <label for="nombre">Nombre del premio</label>
            <input type="text" id="nombre" name="nombre" value="<?= e($datos['nombre']) ?>"
                   placeholder="Medalla de Novato PHP" maxlength="80">
        </div>

        <div>
            <label for="puntos">Puntos que otorga</label>
            <input type="number" id="puntos" name="puntos" value="<?= e((string) $datos['puntos']) ?>" min="1" max="1000">
        </div>
    </div>

    <label for="imagen">Imagen del premio<?= $imagenObligatoria ? ' (obligatoria)' : '' ?></label>
    <?php if (!empty($imagenActual)): ?>
        <img src="<?= BASE_URL . e($imagenActual) ?>" alt="Imagen actual" class="vista-previa">
        <p class="nota">Imagen actual. Elige otra solo si quieres reemplazarla.</p>
    <?php endif; ?>
    <input type="file" id="imagen" name="imagen" accept="image/jpeg,image/png,image/webp,image/gif">
    <p class="nota">JPG, PNG, WEBP o GIF. Máximo 2 MB. Si el formulario muestra errores, tendrás que elegir la imagen otra vez.</p>

    <label class="check">
        <input type="checkbox" name="activo" value="1" <?= (int) $datos['activo'] === 1 ? 'checked' : '' ?>>
        Premio activo
    </label>

    <div class="formulario-acciones">
        <button type="submit" class="boton boton-auto"><?= e($textoBoton) ?></button>
        <a href="index.php" class="boton boton-auto boton-sec">Cancelar</a>
    </div>
</form>