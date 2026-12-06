<?php
/**
 * form_pregunta.php
 * Formulario de preguntas que comparten crear.php y editar.php.
 * Variables que debe recibir:
 *   $accionForm (a dónde se envía)  $textoBoton  $datos  $agrupados (niveles por tema)
 */
?>
<form method="post" action="<?= e($accionForm) ?>" class="formulario" novalidate>

    <div class="grid-2">
        <div>
            <label for="nivel_id">Tema y nivel</label>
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
        </div>

        <div>
            <label for="tipo">Tipo de pregunta</label>
            <select id="tipo" name="tipo">
                <option value="multiple" <?= $datos['tipo'] === 'multiple' ? 'selected' : '' ?>>Opción múltiple</option>
                <option value="verdadero_falso" <?= $datos['tipo'] === 'verdadero_falso' ? 'selected' : '' ?>>Verdadero o falso</option>
            </select>
        </div>
    </div>

    <label for="enunciado">Pregunta</label>
    <textarea id="enunciado" name="enunciado" maxlength="500"><?= e($datos['enunciado']) ?></textarea>

    <div class="grid-2">
        <div>
            <label for="puntos">Puntos que vale</label>
            <input type="number" id="puntos" name="puntos" value="<?= e((string) $datos['puntos']) ?>" min="1" max="100">
        </div>
    </div>

    <!-- Opción múltiple -->
    <div id="bloque-multiple">
        <h3 class="subtitulo-seccion">Opciones de respuesta</h3>
        <p class="nota">Escribe de 2 a 4 opciones y marca el círculo de la que es correcta.</p>

        <?php for ($i = 0; $i < 4; $i++): ?>
            <div class="opcion-fila">
                <input type="radio" name="correcta" value="<?= $i ?>"
                       <?= (string) $datos['correcta'] === (string) $i ? 'checked' : '' ?>
                       aria-label="La opción <?= $i + 1 ?> es la correcta">
                <input type="text" name="textos[<?= $i ?>]" value="<?= e($datos['textos'][$i]) ?>"
                       placeholder="Opción <?= $i + 1 ?>" maxlength="255">
            </div>
        <?php endfor; ?>
    </div>

    <!-- Verdadero o falso -->
    <div id="bloque-vf">
        <h3 class="subtitulo-seccion">Respuesta correcta</h3>

        <label class="check">
            <input type="radio" name="correcta_vf" value="verdadero"
                   <?= $datos['correcta_vf'] === 'verdadero' ? 'checked' : '' ?>>
            Verdadero
        </label>
        <label class="check">
            <input type="radio" name="correcta_vf" value="falso"
                   <?= $datos['correcta_vf'] === 'falso' ? 'checked' : '' ?>>
            Falso
        </label>
    </div>

    <label class="check">
        <input type="checkbox" name="activo" value="1" <?= (int) $datos['activo'] === 1 ? 'checked' : '' ?>>
        Pregunta activa
    </label>

    <div class="formulario-acciones">
        <button type="submit" class="boton boton-auto"><?= e($textoBoton) ?></button>
        <a href="index.php" class="boton boton-auto boton-sec">Cancelar</a>
    </div>
</form>