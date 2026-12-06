<?php
/**
 * header.php
 * Parte de arriba que comparten todas las pantallas internas:
 * <head>, barra superior con gatito, menú según el rol y mensajes flash.
 * Variables opcionales antes de incluirlo:
 *   $tituloPagina  (texto)   $usaDataTables (true/false)
 */
$tituloPagina  = $tituloPagina  ?? 'Sistema de Trivias';
$usaDataTables = $usaDataTables ?? false;
$usuarioSesion = Sesion::usuario();
$flash         = Sesion::obtenerFlash();
$avatarActivo  = $usuarioSesion ? (new Avatar())->obtenerActivoDeUsuario((int) $usuarioSesion['id']) : null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($tituloPagina) ?> | Sistema de Trivias</title>
    <?php if ($usaDataTables): ?>
        <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <?php endif; ?>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/estilos.css">
</head>
<body>

    <header class="barra">
        <span class="barra-marca">
            <?php include __DIR__ . '/gatito.php'; ?>
            <span class="barra-titulo">Sistema de Trivias</span>
        </span>

        <nav class="menu">
            <a href="<?= BASE_URL ?>panel.php">Inicio</a>
            <a href="<?= BASE_URL ?>jugar/index.php">Jugar</a>
            <a href="<?= BASE_URL ?>jugar/ranking.php">Ranking</a>
            <a href="<?= BASE_URL ?>avatares/index.php">Avatares</a>
            <?php if (($usuarioSesion['rol'] ?? '') === 'admin'): ?>
                <a href="<?= BASE_URL ?>usuarios/index.php">Usuarios</a>
            <?php endif; ?>
            <?php if (in_array($usuarioSesion['rol'] ?? '', ['admin', 'operativo'], true)): ?>
                <a href="<?= BASE_URL ?>temas/index.php">Temas</a>
                <a href="<?= BASE_URL ?>preguntas/index.php">Preguntas</a>
                <a href="<?= BASE_URL ?>premios/index.php">Premios</a>
                <a href="<?= BASE_URL ?>resultados/index.php">Resultados</a>
                <a href="<?= BASE_URL ?>calificaciones/index.php">Calificaciones</a>
                <a href="<?= BASE_URL ?>qr/index.php">Códigos QR</a>
                <a href="<?= BASE_URL ?>reportes/index.php">Reportes</a>
            <?php endif; ?>
        </nav>

        <span class="barra-usuario">
            <?php if ($avatarActivo): ?>
                <img src="<?= BASE_URL . e($avatarActivo['imagen']) ?>" alt="Tu avatar" class="avatar-barra">
            <?php else: ?>
                <span class="avatar-barra avatar-barra-vacio"><?= e(mb_substr($usuarioSesion['nombre'] ?? '?', 0, 1, 'UTF-8')) ?></span>
            <?php endif; ?>
            <?= e($usuarioSesion['nombre'] ?? '') ?> (<?= e($usuarioSesion['rol'] ?? '') ?>)
            <a href="<?= BASE_URL ?>logout.php" class="boton boton-chico">Cerrar sesión</a>
        </span>
    </header>

    <main class="contenedor">
        <?php if ($flash): ?>
            <div class="alerta alerta-<?= $flash['tipo'] === 'exito' ? 'exito' : 'error' ?>">
                <?= e($flash['mensaje']) ?>
            </div>
        <?php endif; ?>