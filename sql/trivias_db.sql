-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 05-12-2026 a las 00:10:18
-- Versión del servidor: 8.4.7
-- Versión de PHP: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `trivias_db`
--
CREATE DATABASE IF NOT EXISTS `trivias_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `trivias_db`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `answer_options`
--

DROP TABLE IF EXISTS `answer_options`;
CREATE TABLE IF NOT EXISTS `answer_options` (
  `id` int NOT NULL AUTO_INCREMENT,
  `question_id` int NOT NULL,
  `texto` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `es_correcta` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `question_id` (`question_id`)
) ENGINE=InnoDB AUTO_INCREMENT=413 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Volcado de datos para la tabla `answer_options`
--

INSERT INTO `answer_options` (`id`, `question_id`, `texto`, `es_correcta`) VALUES
(1, 1, '$', 1),
(2, 1, '@', 0),
(3, 1, '#', 0),
(4, 1, '&', 0),
(9, 2, 'Verdadero', 1),
(10, 2, 'Falso', 0),
(11, 3, '<?php', 1),
(12, 3, '<script>', 0),
(13, 3, '<php>', 0),
(14, 3, '<%', 0),
(18, 4, 'echo', 1),
(19, 4, 'print_screen', 0),
(20, 4, 'console.log', 0),
(21, 4, 'write', 0),
(25, 5, 'Verdadero', 1),
(26, 5, 'Falso', 0),
(28, 6, '.php', 1),
(29, 6, '.ph', 0),
(30, 6, '.html5', 0),
(31, 6, '.pp', 0),
(35, 7, '$a = [1, 2, 3];', 1),
(36, 7, '$a = (1, 2, 3);', 0),
(37, 7, 'array a = {1, 2, 3};', 0),
(38, 7, '$a = <1, 2, 3>;', 0),
(42, 8, 'count()', 1),
(43, 8, 'size()', 0),
(44, 8, 'length()', 0),
(45, 8, 'total()', 0),
(49, 9, 'Verdadero', 0),
(50, 9, 'Falso', 1),
(52, 10, '$_POST', 1),
(53, 10, '$_FORM', 0),
(54, 10, '$_SEND', 0),
(55, 10, '$POST', 0),
(59, 11, 'function', 1),
(60, 11, 'def', 0),
(61, 11, 'fun', 0),
(62, 11, 'func', 0),
(66, 12, 'Verdadero', 0),
(67, 12, 'Falso', 1),
(69, 13, 'Prepara una consulta con parámetros para ejecutarla de forma segura', 1),
(70, 13, 'Abre la conexión con la base de datos', 0),
(71, 13, 'Cierra una transacción', 0),
(72, 13, 'Convierte el resultado a JSON', 0),
(76, 14, 'password_hash()', 1),
(77, 14, 'md5()', 0),
(78, 14, 'crypt_simple()', 0),
(79, 14, 'base64_encode()', 0),
(83, 15, 'Verdadero', 1),
(84, 15, 'Falso', 0),
(86, 16, 'implements', 1),
(87, 16, 'extends', 0),
(88, 16, 'inherits', 0),
(89, 16, 'uses', 0),
(93, 17, 'Inyección SQL', 1),
(94, 17, 'XSS', 0),
(95, 17, 'CSRF', 0),
(96, 17, 'Fuerza bruta', 0),
(100, 18, 'Verdadero', 1),
(101, 18, 'Falso', 0),
(103, 19, 'const', 1),
(104, 19, 'var', 0),
(105, 19, 'let', 0),
(106, 19, 'fixed', 0),
(110, 20, '22', 1),
(111, 20, '4', 0),
(112, 20, 'NaN', 0),
(113, 20, 'Error', 0),
(117, 21, 'Verdadero', 0),
(118, 21, 'Falso', 1),
(120, 22, '<script>', 1),
(121, 22, '<js>', 0),
(122, 22, '<code>', 0),
(123, 22, '<javascript>', 0),
(127, 23, '//', 1),
(128, 23, '#', 0),
(129, 23, '--', 0),
(130, 23, '<!--', 0),
(134, 24, 'Verdadero', 1),
(135, 24, 'Falso', 0),
(137, 25, 'push()', 1),
(138, 25, 'pop()', 0),
(139, 25, 'shift()', 0),
(140, 25, 'add()', 0),
(144, 26, 'string', 1),
(145, 26, 'text', 0),
(146, 26, 'char', 0),
(147, 26, 'word', 0),
(151, 27, 'document.getElementById()', 1),
(152, 27, 'document.id()', 0),
(153, 27, 'document.find()', 0),
(154, 27, 'document.select()', 0),
(158, 28, 'Verdadero', 1),
(159, 28, 'Falso', 0),
(161, 29, 'while', 1),
(162, 29, 'if', 0),
(163, 29, 'switch', 0),
(164, 29, 'try', 0),
(168, 30, 'Verdadero', 1),
(169, 30, 'Falso', 0),
(171, 31, 'Promise', 1),
(172, 31, 'Callback', 0),
(173, 31, 'Array', 0),
(174, 31, 'Closure', 0),
(178, 32, 'await', 1),
(179, 32, 'wait', 0),
(180, 32, 'pause', 0),
(181, 32, 'defer', 0),
(185, 33, 'Verdadero', 1),
(186, 33, 'Falso', 0),
(188, 34, 'JSON.stringify()', 1),
(189, 34, 'JSON.parse()', 0),
(190, 34, 'JSON.text()', 0),
(191, 34, 'Object.toJSON()', 0),
(195, 35, 'Devuelve un arreglo nuevo aplicando una función a cada elemento', 1),
(196, 35, 'Elimina los elementos repetidos', 0),
(197, 35, 'Ordena el arreglo', 0),
(198, 35, 'Une los elementos en un texto', 0),
(202, 36, 'Verdadero', 1),
(203, 36, 'Falso', 0),
(205, 37, 'PHP', 1),
(206, 37, 'Python', 0),
(207, 37, 'Java', 0),
(208, 37, 'Ruby', 0),
(212, 38, 'Artisan', 1),
(213, 38, 'Gradle', 0),
(214, 38, 'Maven', 0),
(215, 38, 'Webpack', 0),
(219, 39, 'composer create-project laravel/laravel app', 1),
(220, 39, 'npm create laravel app', 0),
(221, 39, 'pip install laravel', 0),
(222, 39, 'php new app', 0),
(226, 40, 'Verdadero', 1),
(227, 40, 'Falso', 0),
(229, 41, '.env', 1),
(230, 41, 'web.config', 0),
(231, 41, 'package.json', 0),
(232, 41, 'index.html', 0),
(236, 42, 'routes/web.php', 1),
(237, 42, 'app/Models', 0),
(238, 42, 'storage/logs', 0),
(239, 42, 'public/css', 0),
(243, 43, 'Blade', 1),
(244, 43, 'Twig', 0),
(245, 43, 'Mustache', 0),
(246, 43, 'Razor', 0),
(250, 44, 'php artisan migrate', 1),
(251, 44, 'php artisan run', 0),
(252, 44, 'php artisan db:go', 0),
(253, 44, 'composer migrate', 0),
(257, 45, 'Eloquent', 1),
(258, 45, 'Doctrine', 0),
(259, 45, 'Hibernate', 0),
(260, 45, 'Sequelize', 0),
(264, 46, 'Verdadero', 1),
(265, 46, 'Falso', 0),
(267, 47, 'php artisan make:controller', 1),
(268, 47, 'php artisan new:controller', 0),
(269, 47, 'php artisan create:controller', 0),
(270, 47, 'composer make controller', 0),
(274, 48, 'Verdadero', 1),
(275, 48, 'Falso', 0),
(277, 49, 'Una capa que filtra las peticiones HTTP antes o después del controlador', 1),
(278, 49, 'Un tipo de base de datos', 0),
(279, 49, 'Un motor de plantillas', 0),
(280, 49, 'Un archivo de configuración', 0),
(284, 50, 'hasMany', 1),
(285, 50, 'belongsTo', 0),
(286, 50, 'hasOne', 0),
(287, 50, 'morphTo', 0),
(291, 51, 'Verdadero', 1),
(292, 51, 'Falso', 0),
(294, 52, '@csrf', 1),
(295, 52, '@token', 0),
(296, 52, '@secure', 0),
(297, 52, '@guard', 0),
(301, 53, 'Crea el modelo Post y su migración', 1),
(302, 53, 'Elimina el modelo Post', 0),
(303, 53, 'Crea solo la vista de Post', 0),
(304, 53, 'Ejecuta las migraciones', 0),
(308, 54, 'Verdadero', 1),
(309, 54, 'Falso', 0),
(311, 55, 'Engañar a alguien para que entregue datos personales', 1),
(312, 55, 'Un virus que borra discos', 0),
(313, 55, 'Un tipo de firewall', 0),
(314, 55, 'Una copia de seguridad', 0),
(318, 56, 'T!r1v14s#2026-Ok', 1),
(319, 56, '123456', 0),
(320, 56, 'password', 0),
(321, 56, 'minombre', 0),
(325, 57, 'Verdadero', 0),
(326, 57, 'Falso', 1),
(328, 58, 'El equipo contra programas maliciosos', 1),
(329, 58, 'La velocidad de la red', 0),
(330, 58, 'El consumo eléctrico', 0),
(331, 58, 'La memoria RAM física', 0),
(335, 59, 'Se pide un segundo factor además de la contraseña', 1),
(336, 59, 'Se usan dos contraseñas iguales', 0),
(337, 59, 'Se cierra sesión dos veces', 0),
(338, 59, 'Se escribe el correo dos veces', 0),
(342, 60, 'Verdadero', 0),
(343, 60, 'Falso', 1),
(345, 61, 'Filtra el tráfico de red según reglas', 1),
(346, 61, 'Acelera la conexión a internet', 0),
(347, 61, 'Borra los virus', 0),
(348, 61, 'Comprime archivos', 0),
(352, 62, 'Malware que cifra archivos y pide un rescate', 1),
(353, 62, 'Un programa de respaldo', 0),
(354, 62, 'Un navegador seguro', 0),
(355, 62, 'Un protocolo de correo', 0),
(359, 63, 'Que la comunicación con el sitio va cifrada', 1),
(360, 63, 'Que el sitio es de confianza absoluta', 0),
(361, 63, 'Que el sitio no tiene anuncios', 0),
(362, 63, 'Que el sitio es del gobierno', 0),
(366, 64, 'Verdadero', 1),
(367, 64, 'Falso', 0),
(369, 65, 'Manipular personas para obtener información', 1),
(370, 65, 'Diseñar redes sociales', 0),
(371, 65, 'Programar en equipo', 0),
(372, 65, 'Crear antivirus', 0),
(376, 66, 'Verdadero', 1),
(377, 66, 'Falso', 0),
(379, 67, 'XSS', 1),
(380, 67, 'DDoS', 0),
(381, 67, 'Phishing', 0),
(382, 67, 'Fuerza bruta', 0),
(386, 68, 'Saturar un servicio para dejarlo sin respuesta', 1),
(387, 68, 'Robar contraseñas por correo', 0),
(388, 68, 'Cifrar los discos', 0),
(389, 68, 'Instalar un antivirus', 0),
(393, 69, 'Verdadero', 1),
(394, 69, 'Falso', 0),
(396, 70, 'Un ataque autorizado para hallar fallos antes que un atacante', 1),
(397, 70, 'Una copia de seguridad', 0),
(398, 70, 'Una actualización del sistema', 0),
(399, 70, 'Un tipo de virus', 0),
(403, 71, 'Integridad', 1),
(404, 71, 'Confidencialidad', 0),
(405, 71, 'Disponibilidad', 0),
(406, 71, 'No repudio', 0),
(410, 72, 'Verdadero', 0),
(411, 72, 'Falso', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `avatars`
--

DROP TABLE IF EXISTS `avatars`;
CREATE TABLE IF NOT EXISTS `avatars` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `nombre` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `imagen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `avatars`
--

INSERT INTO `avatars` (`id`, `user_id`, `nombre`, `imagen`, `activo`, `created_at`) VALUES
(1, 3, 'Osita', 'assets/img/avatares/8b8c0139df3100ad.jpg', 0, '2026-12-03 22:20:00'),
(2, 3, 'Gatito', 'assets/img/avatares/ecee7b475cbae35b.jpg', 1, '2026-12-04 23:32:54'),
(3, 8, 'perrito', 'assets/img/avatares/a2d2f8e36811f485.jpg', 1, '2026-12-05 00:04:04');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `games`
--

DROP TABLE IF EXISTS `games`;
CREATE TABLE IF NOT EXISTS `games` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `theme_level_id` int NOT NULL,
  `aciertos` int NOT NULL DEFAULT '0',
  `total_preguntas` int NOT NULL DEFAULT '0',
  `puntaje` int NOT NULL DEFAULT '0',
  `aprobado` tinyint(1) NOT NULL DEFAULT '0',
  `inicio` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fin` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `theme_level_id` (`theme_level_id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `games`
--

INSERT INTO `games` (`id`, `user_id`, `theme_level_id`, `aciertos`, `total_preguntas`, `puntaje`, `aprobado`, `inicio`, `fin`) VALUES
(1, 3, 1, 0, 2, 0, 0, '2026-12-04 10:56:27', NULL),
(2, 3, 1, 0, 2, 0, 0, '2026-12-04 11:30:35', NULL),
(3, 3, 1, 0, 2, 0, 0, '2026-12-04 11:31:09', NULL),
(4, 3, 1, 0, 2, 0, 0, '2026-12-04 11:59:02', NULL),
(5, 3, 1, 0, 2, 0, 0, '2026-12-04 11:59:06', NULL),
(6, 1, 1, 2, 2, 20, 1, '2026-12-04 12:03:15', '2026-12-04 12:03:25'),
(7, 1, 1, 1, 2, 10, 0, '2026-12-04 12:13:20', '2026-12-04 12:13:29'),
(8, 1, 1, 1, 2, 10, 0, '2026-12-04 16:07:26', '2026-12-04 16:07:35'),
(9, 3, 4, 5, 5, 50, 1, '2026-12-04 17:25:26', '2026-12-04 17:25:57'),
(10, 3, 5, 3, 5, 45, 0, '2026-12-04 17:26:28', '2026-12-04 17:27:03'),
(11, 3, 5, 5, 5, 75, 1, '2026-12-04 17:27:07', '2026-12-04 17:27:44'),
(12, 3, 6, 2, 5, 40, 0, '2026-12-04 17:27:56', '2026-12-04 17:28:22'),
(13, 3, 6, 5, 5, 100, 1, '2026-12-04 17:28:26', '2026-12-04 17:29:45'),
(14, 8, 4, 0, 5, 0, 0, '2026-12-04 18:04:19', NULL),
(15, 8, 7, 3, 5, 30, 0, '2026-12-04 18:04:28', '2026-12-04 18:04:57'),
(16, 8, 7, 3, 5, 30, 0, '2026-12-04 18:05:10', '2026-12-04 18:05:35'),
(17, 8, 7, 5, 5, 50, 1, '2026-12-04 18:05:38', '2026-12-04 18:06:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `game_responses`
--

DROP TABLE IF EXISTS `game_responses`;
CREATE TABLE IF NOT EXISTS `game_responses` (
  `id` int NOT NULL AUTO_INCREMENT,
  `game_id` int NOT NULL,
  `question_id` int NOT NULL,
  `option_id` int DEFAULT NULL,
  `es_correcta` tinyint(1) NOT NULL DEFAULT '0',
  `tiempo_seg` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `game_id` (`game_id`),
  KEY `question_id` (`question_id`),
  KEY `option_id` (`option_id`)
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `game_responses`
--

INSERT INTO `game_responses` (`id`, `game_id`, `question_id`, `option_id`, `es_correcta`, `tiempo_seg`) VALUES
(1, 6, 2, 9, 1, 5),
(2, 6, 1, 1, 1, 3),
(3, 7, 1, 1, 1, 5),
(4, 7, 2, 10, 0, 2),
(5, 8, 2, 9, 1, 4),
(6, 8, 1, 4, 0, 2),
(7, 9, 55, 311, 1, 6),
(8, 9, 58, 328, 1, 5),
(9, 9, 59, 335, 1, 5),
(10, 9, 56, 318, 1, 4),
(11, 9, 60, 343, 1, 4),
(12, 10, 61, 347, 0, 8),
(13, 10, 62, 352, 1, 5),
(14, 10, 65, 369, 1, 5),
(15, 10, 63, 360, 0, 5),
(16, 10, 66, 376, 1, 4),
(17, 11, 66, 376, 1, 4),
(18, 11, 65, 369, 1, 3),
(19, 11, 64, 366, 1, 6),
(20, 11, 61, 345, 1, 11),
(21, 11, 63, 359, 1, 5),
(22, 12, 72, 410, 0, 6),
(23, 12, 67, 379, 1, 4),
(24, 12, 70, 399, 0, 2),
(25, 12, 68, 388, 0, 3),
(26, 12, 69, 393, 1, 4),
(27, 13, 67, 379, 1, 10),
(28, 13, 70, 396, 1, 33),
(29, 13, 72, 411, 1, 6),
(30, 13, 71, 403, 1, 10),
(31, 13, 68, 386, 1, 13),
(32, 15, 22, 120, 1, 5),
(33, 15, 19, 104, 0, 7),
(34, 15, 21, 118, 1, 3),
(35, 15, 24, 134, 1, 4),
(36, 15, 23, 130, 0, 5),
(37, 16, 22, 121, 0, 8),
(38, 16, 23, 127, 1, 2),
(39, 16, 24, 134, 1, 3),
(40, 16, 19, 104, 0, 4),
(41, 16, 21, 118, 1, 3),
(42, 17, 23, 127, 1, 4),
(43, 17, 19, 103, 1, 3),
(44, 17, 24, 134, 1, 2),
(45, 17, 21, 118, 1, 3),
(46, 17, 22, 120, 1, 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `qr_sets`
--

DROP TABLE IF EXISTS `qr_sets`;
CREATE TABLE IF NOT EXISTS `qr_sets` (
  `id` int NOT NULL AUTO_INCREMENT,
  `theme_level_id` int NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`),
  KEY `theme_level_id` (`theme_level_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `qr_sets`
--

INSERT INTO `qr_sets` (`id`, `theme_level_id`, `token`, `activo`) VALUES
(4, 4, '81aa9fd27ca1150069338eff5124d563', 1),
(5, 5, 'c4ca423761d688aabc89959b9d151977', 1),
(6, 1, 'e16b9a890652d7388da103f35d7ebe1b', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `questions`
--

DROP TABLE IF EXISTS `questions`;
CREATE TABLE IF NOT EXISTS `questions` (
  `id` int NOT NULL AUTO_INCREMENT,
  `theme_level_id` int NOT NULL,
  `tipo` enum('multiple','verdadero_falso') COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'multiple',
  `enunciado` text COLLATE utf8mb3_unicode_ci NOT NULL,
  `puntos` int NOT NULL DEFAULT '10',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_by` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `theme_level_id` (`theme_level_id`),
  KEY `created_by` (`created_by`)
) ENGINE=InnoDB AUTO_INCREMENT=73 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Volcado de datos para la tabla `questions`
--

INSERT INTO `questions` (`id`, `theme_level_id`, `tipo`, `enunciado`, `puntos`, `activo`, `created_by`) VALUES
(1, 1, 'multiple', '¿Qué símbolo usan las variables en PHP?', 10, 1, 3),
(2, 1, 'verdadero_falso', 'PHP se ejecuta en el servidor', 10, 1, 3),
(3, 1, 'multiple', '¿Con qué etiqueta empieza un bloque de código PHP?', 10, 1, 1),
(4, 1, 'multiple', '¿Qué instrucción muestra texto en pantalla en PHP?', 10, 1, 1),
(5, 1, 'verdadero_falso', 'Las instrucciones en PHP terminan con punto y coma', 10, 1, 1),
(6, 1, 'multiple', '¿Qué extensión tienen normalmente los archivos PHP?', 10, 1, 1),
(7, 2, 'multiple', '¿Cómo se declara un arreglo en PHP moderno?', 15, 1, 1),
(8, 2, 'multiple', '¿Qué función cuenta los elementos de un arreglo?', 15, 1, 1),
(9, 2, 'verdadero_falso', 'En PHP, el operador \'==\' compara también el tipo de dato', 15, 1, 1),
(10, 2, 'multiple', '¿Qué variable superglobal contiene los datos enviados por un formulario con método POST?', 15, 1, 1),
(11, 2, 'multiple', '¿Qué palabra clave crea una función en PHP?', 15, 1, 1),
(12, 2, 'verdadero_falso', 'include y require se comportan igual cuando el archivo no existe', 15, 1, 1),
(13, 3, 'multiple', '¿Qué hace PDO::prepare()?', 20, 1, 1),
(14, 3, 'multiple', '¿Qué función genera un hash seguro de una contraseña?', 20, 1, 1),
(15, 3, 'verdadero_falso', 'Un constructor privado ayuda a implementar el patrón Singleton', 20, 1, 1),
(16, 3, 'multiple', '¿Qué palabra clave indica que una clase cumple una interfaz?', 20, 1, 1),
(17, 3, 'multiple', '¿Qué ataque ayudan a evitar las consultas preparadas?', 20, 1, 1),
(18, 3, 'verdadero_falso', 'Un método estático se puede llamar sin crear un objeto de la clase', 20, 1, 1),
(19, 7, 'multiple', '¿Qué palabra clave declara una variable que no se puede reasignar?', 10, 1, 1),
(20, 7, 'multiple', '¿Qué muestra console.log(2 + \'2\')?', 10, 1, 1),
(21, 7, 'verdadero_falso', 'JavaScript y Java son el mismo lenguaje', 10, 1, 1),
(22, 7, 'multiple', '¿Con qué etiqueta HTML se incluye JavaScript en una página?', 10, 1, 1),
(23, 7, 'multiple', '¿Qué símbolo inicia un comentario de una línea en JavaScript?', 10, 1, 1),
(24, 7, 'verdadero_falso', 'JavaScript puede ejecutarse dentro del navegador', 10, 1, 1),
(25, 8, 'multiple', '¿Qué método agrega un elemento al final de un arreglo?', 15, 1, 1),
(26, 8, 'multiple', '¿Qué devuelve typeof \'hola\'?', 15, 1, 1),
(27, 8, 'multiple', '¿Qué método selecciona un elemento por su id?', 15, 1, 1),
(28, 8, 'verdadero_falso', 'El operador \'===\' compara valor y tipo', 15, 1, 1),
(29, 8, 'multiple', '¿Qué estructura repite un bloque mientras una condición sea verdadera?', 15, 1, 1),
(30, 8, 'verdadero_falso', 'Una función flecha se escribe con =>', 15, 1, 1),
(31, 9, 'multiple', '¿Qué objeto representa el resultado futuro de una operación asíncrona?', 20, 1, 1),
(32, 9, 'multiple', '¿Qué palabra clave espera a que una promesa se resuelva dentro de una función async?', 20, 1, 1),
(33, 9, 'verdadero_falso', 'Una clausura (closure) puede recordar las variables de la función que la creó', 20, 1, 1),
(34, 9, 'multiple', '¿Qué método convierte un objeto JavaScript a texto JSON?', 20, 1, 1),
(35, 9, 'multiple', '¿Qué hace el método map() de un arreglo?', 20, 1, 1),
(36, 9, 'verdadero_falso', 'Una variable declarada con let tiene alcance de bloque', 20, 1, 1),
(37, 10, 'multiple', '¿Qué lenguaje de programación usa Laravel?', 10, 1, 1),
(38, 10, 'multiple', '¿Cómo se llama la herramienta de línea de comandos de Laravel?', 10, 1, 1),
(39, 10, 'multiple', '¿Qué comando crea un proyecto nuevo de Laravel con Composer?', 10, 1, 1),
(40, 10, 'verdadero_falso', 'Laravel sigue el patrón MVC', 10, 1, 1),
(41, 10, 'multiple', '¿Qué archivo guarda la configuración del entorno, como la conexión a la base de datos?', 10, 1, 1),
(42, 10, 'multiple', '¿En qué archivo se definen las rutas web de Laravel?', 10, 1, 1),
(43, 11, 'multiple', '¿Qué motor de plantillas usa Laravel?', 15, 1, 1),
(44, 11, 'multiple', '¿Qué comando ejecuta las migraciones?', 15, 1, 1),
(45, 11, 'multiple', '¿Cómo se llama el ORM de Laravel?', 15, 1, 1),
(46, 11, 'verdadero_falso', 'Una migración permite versionar la estructura de la base de datos', 15, 1, 1),
(47, 11, 'multiple', '¿Qué comando crea un controlador?', 15, 1, 1),
(48, 11, 'verdadero_falso', 'En Blade, {{ $variable }} escapa el contenido para evitar XSS', 15, 1, 1),
(49, 12, 'multiple', '¿Qué es un middleware en Laravel?', 20, 1, 1),
(50, 12, 'multiple', '¿Qué relación de Eloquent indica que un usuario tiene muchos posts?', 20, 1, 1),
(51, 12, 'verdadero_falso', 'El contenedor de servicios de Laravel permite la inyección de dependencias', 20, 1, 1),
(52, 12, 'multiple', '¿Qué directiva de Blade protege los formularios contra CSRF?', 20, 1, 1),
(53, 12, 'multiple', '¿Qué hace php artisan make:model Post -m?', 20, 1, 1),
(54, 12, 'verdadero_falso', 'Los seeders sirven para llenar la base de datos con datos iniciales', 20, 1, 1),
(55, 4, 'multiple', '¿Qué es el phishing?', 10, 1, 1),
(56, 4, 'multiple', '¿Cuál de estas contraseñas es la más segura?', 10, 1, 1),
(57, 4, 'verdadero_falso', 'Es seguro usar la misma contraseña en todos los sitios', 10, 1, 1),
(58, 4, 'multiple', '¿Qué protege un antivirus?', 10, 1, 1),
(59, 4, 'multiple', '¿Qué significa tener activada la verificación en dos pasos?', 10, 1, 1),
(60, 4, 'verdadero_falso', 'Conviene abrir los archivos adjuntos de correos de desconocidos', 10, 1, 1),
(61, 5, 'multiple', '¿Qué hace un firewall?', 15, 1, 1),
(62, 5, 'multiple', '¿Qué es el ransomware?', 15, 1, 1),
(63, 5, 'multiple', '¿Qué indica el candado y https en el navegador?', 15, 1, 1),
(64, 5, 'verdadero_falso', 'Un ataque de fuerza bruta prueba muchas contraseñas hasta acertar', 15, 1, 1),
(65, 5, 'multiple', '¿Qué es la ingeniería social?', 15, 1, 1),
(66, 5, 'verdadero_falso', 'Las actualizaciones de software pueden corregir vulnerabilidades', 15, 1, 1),
(67, 6, 'multiple', '¿Qué ataque inserta código JavaScript malicioso en una página web?', 20, 1, 1),
(68, 6, 'multiple', '¿Qué busca un ataque DDoS?', 20, 1, 1),
(69, 6, 'verdadero_falso', 'Guardar contraseñas con hash y sal dificulta recuperarlas', 20, 1, 1),
(70, 6, 'multiple', '¿Qué es una prueba de penetración (pentest)?', 20, 1, 1),
(71, 6, 'multiple', '¿Qué principio garantiza que la información no sea modificada sin autorización?', 20, 1, 1),
(72, 6, 'verdadero_falso', 'MD5 es una buena opción hoy para guardar contraseñas', 20, 1, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ratings`
--

DROP TABLE IF EXISTS `ratings`;
CREATE TABLE IF NOT EXISTS `ratings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `theme_id` int DEFAULT NULL,
  `calificacion` enum('mucho','bastante','medio','regular') COLLATE utf8mb4_unicode_ci NOT NULL,
  `comentario` text COLLATE utf8mb4_unicode_ci,
  `tema_sugerido` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `theme_id` (`theme_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `ratings`
--

INSERT INTO `ratings` (`id`, `user_id`, `theme_id`, `calificacion`, `comentario`, `tema_sugerido`, `fecha`) VALUES
(1, 1, 1, 'mucho', NULL, NULL, '2026-12-04 18:03:43');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `result_images`
--

DROP TABLE IF EXISTS `result_images`;
CREATE TABLE IF NOT EXISTS `result_images` (
  `id` int NOT NULL AUTO_INCREMENT,
  `min_aciertos` tinyint NOT NULL,
  `max_aciertos` tinyint NOT NULL,
  `imagen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mensaje` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `result_images`
--

INSERT INTO `result_images` (`id`, `min_aciertos`, `max_aciertos`, `imagen`, `mensaje`) VALUES
(1, 0, 1, 'assets/img/resultados/480a3901285b14f1.png', 'No te rindas, ¡intenta otra vez!'),
(2, 2, 3, 'assets/img/resultados/85960dccb1574624.png', '¡Vas muy bien, sigue practicando!'),
(3, 4, 4, 'assets/img/resultados/85c39d9379bfcb88.png', '¡Casi perfecto, excelente!'),
(4, 5, 5, 'assets/img/resultados/14913e67af66a284.png', '¡Perfecto! Eres un crack de las trivias');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `rewards`
--

DROP TABLE IF EXISTS `rewards`;
CREATE TABLE IF NOT EXISTS `rewards` (
  `id` int NOT NULL AUTO_INCREMENT,
  `theme_level_id` int NOT NULL,
  `nombre` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `imagen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `puntos` int NOT NULL DEFAULT '0',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `theme_level_id` (`theme_level_id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `rewards`
--

INSERT INTO `rewards` (`id`, `theme_level_id`, `nombre`, `imagen`, `puntos`, `activo`) VALUES
(1, 1, 'Medalla de Novato PHP', 'assets/img/premios/c533fb04c655b156.webp', 100, 1),
(2, 4, 'Medalla Novato Ciberseguridad', 'assets/img/premios/d3b3fa25c42ba3b8.webp', 100, 1),
(3, 5, 'Medalla Principiante Ciberseguridad', 'assets/img/premios/894615c98f2e15a3.jpg', 150, 1),
(4, 6, 'Medalla Experto Ciberseguridad', 'assets/img/premios/f805b3223495aee2.jpg', 200, 1),
(5, 7, 'Medalla Novato JavaScript', 'assets/img/premios/95c4eaf670e6c2c2.webp', 100, 1),
(6, 8, 'Medalla Principiante JavaScript', 'assets/img/premios/e4f24d785229bfc9.jpg', 150, 1),
(7, 9, 'Medalla Experto JavaScript', 'assets/img/premios/0c89ea58ace039bf.jpg', 200, 1),
(8, 10, 'Medalla Novato Laravel', 'assets/img/premios/ad610f9047116c83.webp', 100, 1),
(9, 11, 'Medalla Principiante Laravel', 'assets/img/premios/2f66837890fbcc11.jpg', 150, 1),
(10, 12, 'Medalla Experto Laravel', 'assets/img/premios/8cf52dcb7afc664e.jpg', 200, 1),
(11, 2, 'Medalla Principiante PHP', 'assets/img/premios/20c0f41e4166d6d5.jpg', 150, 1),
(12, 3, 'Medalla Experto PHP', 'assets/img/premios/9d58973584aa887e.jpg', 200, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `themes`
--

DROP TABLE IF EXISTS `themes`;
CREATE TABLE IF NOT EXISTS `themes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(80) COLLATE utf8mb3_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `imagen` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Volcado de datos para la tabla `themes`
--

INSERT INTO `themes` (`id`, `nombre`, `descripcion`, `imagen`, `activo`) VALUES
(1, 'PHP', 'PHP (acrónimo recursivo de PHP: Hypertext Preprocessor) es un lenguaje de programación de código abierto, interpretado y del lado del servidor, enfocado principalmente en el desarrollo web.', 'assets/img/temas/328ef96a58907e4c.jpg', 1),
(2, 'Ciberseguridad', 'La ciberseguridad es la práctica de proteger dispositivos, redes, programas, sistemas y datos digitales frente a accesos no autorizados, robos, daños o ciberataques mediante personas, procesos y tecnologías', 'assets/img/temas/032215e5cc2c3447.jpg', 1),
(3, 'JavaScript', 'Lenguaje que da vida a las páginas web en el navegador.', 'assets/img/temas/974ab31cd7a84e7a.png', 1),
(4, 'Laravel', 'Framework de PHP para crear aplicaciones web con orden y rapidez.', 'assets/img/temas/8e14964594a95b17.png', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `theme_levels`
--

DROP TABLE IF EXISTS `theme_levels`;
CREATE TABLE IF NOT EXISTS `theme_levels` (
  `id` int NOT NULL AUTO_INCREMENT,
  `theme_id` int NOT NULL,
  `nombre` enum('Novato','Principiante','Experto') COLLATE utf32_unicode_ci NOT NULL,
  `orden` tinyint NOT NULL,
  `porcentaje_min` tinyint NOT NULL DEFAULT '60',
  PRIMARY KEY (`id`),
  UNIQUE KEY `them_id` (`theme_id`,`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf32 COLLATE=utf32_unicode_ci;

--
-- Volcado de datos para la tabla `theme_levels`
--

INSERT INTO `theme_levels` (`id`, `theme_id`, `nombre`, `orden`, `porcentaje_min`) VALUES
(1, 1, 'Novato', 1, 65),
(2, 1, 'Principiante', 2, 70),
(3, 1, 'Experto', 3, 90),
(4, 2, 'Novato', 1, 60),
(5, 2, 'Principiante', 2, 80),
(6, 2, 'Experto', 3, 90),
(7, 3, 'Novato', 1, 65),
(8, 3, 'Principiante', 2, 75),
(9, 3, 'Experto', 3, 90),
(10, 4, 'Novato', 1, 70),
(11, 4, 'Principiante', 2, 75),
(12, 4, 'Experto', 3, 85);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `cedula` varchar(20) COLLATE utf8mb3_unicode_ci NOT NULL,
  `nombre` varchar(100) COLLATE utf8mb3_unicode_ci NOT NULL,
  `correo` varchar(120) COLLATE utf8mb3_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb3_unicode_ci NOT NULL,
  `rol` enum('admin','operativo','jugador') COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'jugador',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cedula` (`cedula`),
  UNIQUE KEY `correo` (`correo`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `cedula`, `nombre`, `correo`, `password`, `rol`, `activo`, `created_at`) VALUES
(1, '0-000-0000', 'Administrador', 'admin@trivias.com', '$2y$10$mgPY1r/GlFJF.TaCqYk2geStvcTvHsFpjmVxSHSixXU5aYgQaL282', 'admin', 1, '2026-11-30 21:24:31'),
(3, '20-52-9637', 'Vasti Neiel', 'neiel@gmail.com', '$2y$10$Kfai1XUBXNijhSYBurNPV.1XVxl5ExDex.txz4aVnn76212C8kHga', 'operativo', 1, '2026-12-01 22:54:03'),
(8, '20-56-9637', 'Neiel Diaz', 'neiel@trivias.com', '$2y$10$.NgEsZKXMK.5G1IQc2k2CuJrk.j.6vJMnbx2XVbEMZbYNlgi2m4wK', 'jugador', 1, '2026-12-05 00:02:51');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `user_rewards`
--

DROP TABLE IF EXISTS `user_rewards`;
CREATE TABLE IF NOT EXISTS `user_rewards` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `reward_id` int NOT NULL,
  `game_id` int DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_reward` (`user_id`,`reward_id`),
  KEY `reward_id` (`reward_id`),
  KEY `game_id` (`game_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `user_rewards`
--

INSERT INTO `user_rewards` (`id`, `user_id`, `reward_id`, `game_id`, `fecha`) VALUES
(1, 1, 1, 6, '2026-12-04 18:03:25'),
(2, 3, 2, 9, '2026-12-04 23:25:57'),
(3, 3, 3, 11, '2026-12-04 23:27:44'),
(4, 3, 4, 13, '2026-12-04 23:29:45'),
(5, 8, 5, 17, '2026-12-05 00:06:00');

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `answer_options`
--
ALTER TABLE `answer_options`
  ADD CONSTRAINT `answer_options_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `avatars`
--
ALTER TABLE `avatars`
  ADD CONSTRAINT `avatars_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `games`
--
ALTER TABLE `games`
  ADD CONSTRAINT `games_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `games_ibfk_2` FOREIGN KEY (`theme_level_id`) REFERENCES `theme_levels` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `game_responses`
--
ALTER TABLE `game_responses`
  ADD CONSTRAINT `game_responses_ibfk_1` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `game_responses_ibfk_2` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `game_responses_ibfk_3` FOREIGN KEY (`option_id`) REFERENCES `answer_options` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `qr_sets`
--
ALTER TABLE `qr_sets`
  ADD CONSTRAINT `qr_sets_ibfk_1` FOREIGN KEY (`theme_level_id`) REFERENCES `theme_levels` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_ibfk_1` FOREIGN KEY (`theme_level_id`) REFERENCES `theme_levels` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `questions_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `ratings_ibfk_2` FOREIGN KEY (`theme_id`) REFERENCES `themes` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `rewards`
--
ALTER TABLE `rewards`
  ADD CONSTRAINT `rewards_ibfk_1` FOREIGN KEY (`theme_level_id`) REFERENCES `theme_levels` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `theme_levels`
--
ALTER TABLE `theme_levels`
  ADD CONSTRAINT `theme_levels_ibfk_1` FOREIGN KEY (`theme_id`) REFERENCES `themes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `user_rewards`
--
ALTER TABLE `user_rewards`
  ADD CONSTRAINT `user_rewards_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_rewards_ibfk_2` FOREIGN KEY (`reward_id`) REFERENCES `rewards` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `user_rewards_ibfk_3` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
