<?php
require_once __DIR__ . '/config/config.php';

Sesion::iniciar();

$logueado = Sesion::estaLogueado();
$resumen  = (new Estadistica())->resumenPublico();
$temas    = (new Tema())->obtenerActivos();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema de Trivias | Aprende jugando</title>
    <meta name="description" content="Sistema de trivias para aprender jugando: elige un tema, supera los niveles y gana premios.">
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/estilos.css">
</head>
<body class="publico">

    <!-- ===== Barra de navegación pública ===== -->
    <header class="nav-publica">
        <a href="#inicio" class="marca">
            <?php include __DIR__ . '/views/partials/gatito.php'; ?>
            <span>Sistema de Trivias</span>
        </a>

        <nav class="nav-enlaces">
            <a href="#temas">Temas</a>
            <a href="#como-funciona">Cómo funciona</a>
            <a href="#importancia">Importancia</a>
            <a href="#noticias">Noticias</a>
            <a href="#contacto">Contacto</a>
        </nav>

        <div class="nav-botones">
            <?php if ($logueado): ?>
                <a href="<?= BASE_URL ?>panel.php" class="boton boton-auto">Ir a mi panel</a>
            <?php else: ?>
                <a href="<?= BASE_URL ?>login.php" class="boton boton-auto boton-sec">Iniciar sesión</a>
                <a href="<?= BASE_URL ?>registro.php" class="boton boton-auto">Registrarme</a>
            <?php endif; ?>
        </div>
    </header>

    <!-- ===== Portada ===== -->
    <section class="hero" id="inicio">
        <div class="hero-texto">
            <h1>Aprende <span>jugando</span> ✦</h1>
            <p>
                Elige un tema, supera cada nivel, gana premios y mira cómo avanzas
                frente a otros jugadores. Aprender nunca había sido tan divertido.
            </p>

            <div class="hero-botones">
                <?php if ($logueado): ?>
                    <a href="<?= BASE_URL ?>panel.php" class="boton boton-auto">Ir a mi panel</a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>registro.php" class="boton boton-auto">Registrarme y jugar</a>
                    <a href="<?= BASE_URL ?>login.php" class="boton boton-auto boton-sec">Ya tengo cuenta</a>
                <?php endif; ?>
            </div>

            <div class="chips">
                <div class="chip"><strong><?= (int) $resumen['temas'] ?></strong><span>temas</span></div>
                <div class="chip"><strong><?= (int) $resumen['preguntas'] ?></strong><span>preguntas</span></div>
                <div class="chip"><strong><?= (int) $resumen['jugadores'] ?></strong><span>jugadores</span></div>
            </div>
        </div>

        <div class="hero-arte">
            <?php include __DIR__ . '/views/partials/gatito.php'; ?>
        </div>
    </section>

    <!-- ===== Temas disponibles (salen de la base de datos) ===== -->
    <section class="seccion" id="temas">
        <h2>Elige tu tema</h2>
        <p class="lead">Cada tema tiene tres niveles: Novato, Principiante y Experto.</p>

        <?php if (empty($temas)): ?>
            <p class="lead">Muy pronto habrá temas disponibles. ¡Vuelve a visitarnos!</p>
        <?php else: ?>
            <div class="rejilla">
                <?php foreach ($temas as $t): ?>
                    <article class="tarjeta-info">
                        <?php if (!empty($t['imagen'])): ?>
                            <img src="<?= BASE_URL . e($t['imagen']) ?>" alt="<?= e($t['nombre']) ?>" class="tema-img">
                        <?php else: ?>
                            <div class="tema-inicial"><?= e(mb_substr($t['nombre'], 0, 1, 'UTF-8')) ?></div>
                        <?php endif; ?>

                        <h3><?= e($t['nombre']) ?></h3>
                        <p><?= e($t['descripcion'] ?: 'Pon a prueba lo que sabes y sube de nivel.') ?></p>

                        <a href="<?= BASE_URL . ($logueado ? 'panel.php' : 'registro.php') ?>"
                           class="boton boton-auto tarjeta-boton">Jugar este tema</a>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

    <!-- ===== Cómo funciona ===== -->
    <section class="seccion" id="como-funciona">
        <h2>¿Cómo funciona?</h2>
        <p class="lead">Cuatro pasos para empezar a ganar.</p>

        <div class="rejilla">
            <article class="tarjeta-info">
                <div class="icono-tarjeta">🌸</div>
                <h3>1. Regístrate</h3>
                <p>Crea tu cuenta en un minuto, elige tu avatar y prepárate para jugar.</p>
            </article>
            <article class="tarjeta-info">
                <div class="icono-tarjeta">📚</div>
                <h3>2. Elige un tema</h3>
                <p>Escoge lo que quieres practicar. También puedes entrar directo a un set de preguntas con un código QR.</p>
            </article>
            <article class="tarjeta-info">
                <div class="icono-tarjeta">🪜</div>
                <h3>3. Sube de nivel</h3>
                <p>Empiezas como Novato. Cada nivel se desbloquea cuando apruebas el anterior.</p>
            </article>
            <article class="tarjeta-info">
                <div class="icono-tarjeta">🏆</div>
                <h3>4. Gana premios</h3>
                <p>Cada nivel superado te da un premio y puntos para subir en el ranking.</p>
            </article>
        </div>
    </section>

    <!-- ===== Importancia ===== -->
    <section class="seccion" id="importancia">
        <h2>¿Por qué trivias para capacitar?</h2>
        <p class="lead">Una trivia convierte la capacitación en una experiencia que la gente quiere repetir.</p>

        <ul class="lista-bonita">
            <li><strong>Se aprende participando.</strong> Responder y equivocarse ayuda a recordar mucho mejor que solo leer.</li>
            <li><strong>Retroalimentación inmediata.</strong> Cada respuesta muestra al instante si fue correcta, para corregir sobre la marcha.</li>
            <li><strong>Motivación constante.</strong> Los niveles, los puntos y los premios dan ganas de seguir avanzando.</li>
            <li><strong>Avance medible.</strong> Quien capacita puede ver quién juega, en qué nivel está y cuánto tarda en responder.</li>
            <li><strong>Aprendizaje a tu ritmo.</strong> Cada quien avanza cuando puede y repite lo que necesita reforzar.</li>
        </ul>
    </section>

    <!-- ===== Noticias ===== -->
    <section class="seccion" id="noticias">
        <h2>Noticias y tendencias</h2>
        <p class="lead">Ideas sobre cómo el juego está cambiando la forma de aprender.</p>

        <div class="rejilla">
            <article class="tarjeta-info noticia">
                <span class="etiqueta">Tendencia</span>
                <h3>La gamificación llega a la capacitación</h3>
                <p>Cada vez más equipos usan retos, niveles y premios para que aprender se sienta como un juego y no como una obligación.</p>
            </article>
            <article class="tarjeta-info noticia">
                <span class="etiqueta">Aprendizaje</span>
                <h3>Microaprendizaje: lecciones cortas, recuerdos largos</h3>
                <p>Practicar en sesiones breves y frecuentes ayuda a retener mejor lo aprendido que una sola jornada larga.</p>
            </article>
            <article class="tarjeta-info noticia">
                <span class="etiqueta">Tip</span>
                <h3>Equivocarse también enseña</h3>
                <p>Ver la respuesta correcta justo después de fallar convierte cada error en una oportunidad de aprender.</p>
            </article>
        </div>
    </section>

    <!-- ===== Contacto ===== -->
    <section class="seccion" id="contacto">
        <h2>Contáctanos</h2>
        <p class="lead">¿Dudas, ideas o quieres un tema nuevo? Escríbenos.</p>

        <div class="rejilla">
            <article class="tarjeta-info centrada">
                <div class="icono-tarjeta">💌</div>
                <h3>Correo</h3>
                <p>contacto@trivias.com</p>
            </article>
            <article class="tarjeta-info centrada">
                <div class="icono-tarjeta">📞</div>
                <h3>Teléfono</h3>
                <p>+507 0000-0000</p>
            </article>
            <article class="tarjeta-info centrada">
                <div class="icono-tarjeta">📍</div>
                <h3>Ubicación</h3>
                <p>Ciudad de Panamá, Panamá</p>
            </article>
        </div>
    </section>

    <footer class="pie">
        <p>✦ Sistema de Trivias · Aprende jugando ✦</p>
    </footer>

</body>
</html>