-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         8.4.3 - MySQL Community Server - GPL
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para aitanas_fablab
CREATE DATABASE IF NOT EXISTS `aitanas_fablab` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `aitanas_fablab`;

-- Volcando estructura para tabla aitanas_fablab.categorias
CREATE TABLE IF NOT EXISTS `categorias` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT '',
  `icono` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT 'bi-grid',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla aitanas_fablab.categorias: ~7 rows (aproximadamente)
INSERT INTO `categorias` (`id`, `nombre`, `activo`, `descripcion`, `icono`) VALUES
	(1, 'Piezas en PLA', 1, 'Piezas impresas en filamento PLA. El cliente indica medidas y cantidad.', 'bi-printer'),
	(2, 'Corte y Grabado Láser', 1, 'Corte de precisión en madera, acrílico, MDF y grabado personalizado para arquitectura y diseño.', 'bi-scissors'),
	(6, 'Clay Printing (Arcilla)', 1, 'Piezas impresas con arcilla para diseño cerámico, arquitectura y aplicaciones sostenibles.', 'bi-egg'),
	(7, 'Corte en Madera', 1, 'Piezas y figuras cortadas con láser en MDF, triplay y maderas finas a la medida exacta.', 'bi-scissors'),
	(8, 'Corte en Acrílico', 1, 'Corte y grabado en acrílico, plástico y materiales similares con acabado limpio y preciso.', 'bi-gem'),
	(10, 'Grabado Personalizado', 1, 'Grabado láser en objetos, regalos, trofeos y souvenirs. Personalización total.', 'bi-pen');

-- Volcando estructura para tabla aitanas_fablab.clientes
CREATE TABLE IF NOT EXISTS `clientes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `documento` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direccion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `activo` tinyint(1) DEFAULT '1',
  `token_reset` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla aitanas_fablab.clientes: ~0 rows (aproximadamente)
INSERT INTO `clientes` (`id`, `nombre`, `documento`, `telefono`, `email`, `password`, `direccion`, `activo`, `token_reset`, `created_at`) VALUES
	(1, 'Test Client', NULL, NULL, 'test@test.com', '123456', NULL, 1, NULL, '2026-02-12 12:08:36');

-- Volcando estructura para tabla aitanas_fablab.configuracion
CREATE TABLE IF NOT EXISTS `configuracion` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `valor` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=535 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla aitanas_fablab.configuracion: ~519 rows (aproximadamente)
INSERT INTO `configuracion` (`id`, `nombre`, `valor`) VALUES
	(1, 'nombre_empresa', 'Aitanas Fab Lab'),
	(2, 'ruc', ''),
	(3, 'direccion', ''),
	(4, 'telefono', ''),
	(5, 'email', ''),
	(6, 'moneda', 'S/'),
	(7, 'logo', ''),
	(8, 'logo', ''),
	(9, 'logo', ''),
	(10, 'logo', 'https://res.cloudinary.com/dreopqfuv/image/upload/v1773270980/ovymonawyqqgo4ormsch.jpg'),
	(11, 'nombre_empresa', 'Aitanas Fab Lab'),
	(12, 'direccion', ''),
	(13, 'telefono', ''),
	(14, 'email', ''),
	(15, 'mensaje_ticket', ''),
	(16, 'social_facebook', 'https://www.facebook.com/p/Aitana-61559550771731/'),
	(17, 'social_instagram', 'https://www.instagram.com/aitanas.fablab/'),
	(18, 'social_tiktok', 'https://www.tiktok.com/@aitanas.fab.lab'),
	(19, 'social_youtube', 'https://www.youtube.com/@aitanasfablab'),
	(20, 'footer_descripcion', 'Centro de excelencia en fabricación digital y manufactura avanzada B2B. Aceleramos tu ciclo de producto desde el diseño generativo hasta la producción industrial.'),
	(21, 'horario_semana', '9:00 – 18:00'),
	(22, 'horario_sabado', '9:00 – 13:00'),
	(23, 'whatsapp_numero', '51925624456'),
	(24, 'whatsapp_texto', 'Hola Aitanas Fab Lab, quiero más información'),
	(25, 'social_facebook', 'https://www.facebook.com/p/Aitana-61559550771731/'),
	(26, 'social_instagram', 'https://www.instagram.com/aitanas.fablab/'),
	(27, 'social_tiktok', 'https://www.tiktok.com/@aitanas.fab.lab'),
	(28, 'social_youtube', 'https://www.youtube.com/@aitanasfablab'),
	(29, 'footer_descripcion', 'Centro de excelencia en fabricación digital y manufactura avanzada B2B. Aceleramos tu ciclo de producto desde el diseño generativo hasta la producción industrial.'),
	(30, 'horario_semana', '9:00 – 18:00'),
	(31, 'horario_sabado', '9:00 – 13:00'),
	(32, 'whatsapp_numero', '51925624456'),
	(33, 'whatsapp_texto', 'Hola Aitanas Fab Lab, quiero más información'),
	(34, 'social_facebook', 'https://www.facebook.com/p/Aitana-61559550771731/'),
	(35, 'social_instagram', 'https://www.instagram.com/aitanas.fablab/'),
	(36, 'social_tiktok', 'https://www.tiktok.com/@aitanas.fab.lab'),
	(37, 'social_youtube', 'https://www.youtube.com/@aitanasfablab'),
	(38, 'footer_descripcion', 'Centro de excelencia en fabricación digital y manufactura avanzada B2B. Aceleramos tu ciclo de producto desde el diseño generativo hasta la producción industrial.'),
	(39, 'horario_semana', '9:00 – 18:00'),
	(40, 'horario_sabado', '9:00 – 13:00'),
	(41, 'whatsapp_numero', '51925624456'),
	(42, 'whatsapp_texto', 'Hola Aitanas Fab Lab, quiero más información'),
	(43, 'social_facebook', 'https://www.facebook.com/p/Aitana-61559550771731/'),
	(44, 'social_instagram', 'https://www.instagram.com/aitanas.fablab/'),
	(45, 'social_tiktok', 'https://www.tiktok.com/@aitanas.fab.lab'),
	(46, 'social_youtube', 'https://www.youtube.com/@aitanasfablab'),
	(47, 'footer_descripcion', 'Centro de excelencia en fabricación digital y manufactura avanzada B2B. Aceleramos tu ciclo de producto desde el diseño generativo hasta la producción industrial.'),
	(48, 'horario_semana', '9:00 – 18:00'),
	(49, 'horario_sabado', '9:00 – 13:00'),
	(50, 'whatsapp_numero', '51925624456'),
	(51, 'whatsapp_texto', 'Hola Aitanas Fab Lab, quiero más información'),
	(52, 'module_ecommerce', '1'),
	(53, 'module_webcms', '1'),
	(54, 'module_merma', '1'),
	(55, 'module_etiquetas', '1'),
	(56, 'module_compras', '1'),
	(57, 'module_eco_favoritos', '1'),
	(58, 'module_eco_mensajeria', '1'),
	(59, 'module_web_faq', '1'),
	(60, 'module_web_galeria', '1'),
	(61, 'module_eco_reviews', '1'),
	(62, 'module_eco_cupones', '1'),
	(63, 'module_eco_reportes', '1'),
	(64, 'module_web_blog', '1'),
	(65, 'module_web_proyectos', '1'),
	(66, 'module_web_servicios', '1'),
	(67, 'module_web_slider', '1'),
	(68, 'module_ope_proveedores', '1'),
	(69, 'whatsapp_active', 'SI'),
	(70, 'quickview_active', 'SI'),
	(71, 'recomienda_active', 'SI'),
	(72, 'historial_active', 'SI'),
	(73, 'social_facebook', 'https://www.facebook.com/p/Aitana-61559550771731/'),
	(74, 'social_instagram', 'https://www.instagram.com/aitanas.fablab/'),
	(75, 'social_tiktok', 'https://www.tiktok.com/@aitanas.fab.lab'),
	(76, 'social_youtube', 'https://www.youtube.com/@aitanasfablab'),
	(77, 'footer_descripcion', 'Centro de excelencia en fabricación digital y manufactura avanzada B2B. Aceleramos tu ciclo de producto desde el diseño generativo hasta la producción industrial.'),
	(78, 'horario_semana', '9:00 – 18:00'),
	(79, 'horario_sabado', '9:00 – 13:00'),
	(80, 'whatsapp_numero', '51925624456'),
	(81, 'whatsapp_texto', 'Hola Aitanas Fab Lab, quiero más información'),
	(82, 'whatsapp_active', 'SI'),
	(83, 'quickview_active', 'SI'),
	(84, 'recomienda_active', 'SI'),
	(85, 'historial_active', 'SI'),
	(86, 'module_eco_favoritos', '1'),
	(87, 'theme_color_primary', '#110101'),
	(88, 'theme_color_secondary', '#e11d48'),
	(89, 'theme_color_accent', '#ff4d4d'),
	(90, 'social_facebook', 'https://www.facebook.com/p/Aitana-61559550771731/'),
	(91, 'social_instagram', 'https://www.instagram.com/aitanas.fablab/'),
	(92, 'social_tiktok', 'https://www.tiktok.com/@aitanas.fab.lab'),
	(93, 'social_youtube', 'https://www.youtube.com/@aitanasfablab'),
	(94, 'footer_descripcion', 'Centro de excelencia en fabricación digital y manufactura avanzada B2B. Aceleramos tu ciclo de producto desde el diseño generativo hasta la producción industrial.'),
	(95, 'horario_semana', '9:00 – 18:00'),
	(96, 'horario_sabado', '9:00 – 13:00'),
	(97, 'whatsapp_numero', '51925624456'),
	(98, 'whatsapp_texto', 'Hola Aitanas Fab Lab, quiero más información'),
	(99, 'whatsapp_active', 'SI'),
	(100, 'quickview_active', 'SI'),
	(101, 'recomienda_active', 'SI'),
	(102, 'historial_active', 'SI'),
	(103, 'module_eco_favoritos', '1'),
	(104, 'theme_color_primary', '#0a0f1c'),
	(105, 'theme_color_secondary', '#2563eb'),
	(106, 'theme_color_accent', '#00d2ff'),
	(107, 'social_facebook', 'https://www.facebook.com/p/Aitana-61559550771731/'),
	(108, 'social_instagram', 'https://www.instagram.com/aitanas.fablab/'),
	(109, 'social_tiktok', 'https://www.tiktok.com/@aitanas.fab.lab'),
	(110, 'social_youtube', 'https://www.youtube.com/@aitanasfablab'),
	(111, 'footer_descripcion', 'Centro de excelencia en fabricación digital y manufactura avanzada B2B. Aceleramos tu ciclo de producto desde el diseño generativo hasta la producción industrial.'),
	(112, 'horario_semana', '9:00 – 18:00'),
	(113, 'horario_sabado', '9:00 – 13:00'),
	(114, 'whatsapp_numero', '51925624456'),
	(115, 'whatsapp_texto', 'Hola Aitanas Fab Lab, quiero más información'),
	(116, 'whatsapp_active', 'SI'),
	(117, 'quickview_active', 'SI'),
	(118, 'recomienda_active', 'SI'),
	(119, 'historial_active', 'SI'),
	(120, 'module_eco_favoritos', '1'),
	(121, 'theme_color_primary', '#064e3b'),
	(122, 'theme_color_secondary', '#10b981'),
	(123, 'theme_color_accent', '#34d399'),
	(124, 'theme_color_text', '#064e3b'),
	(125, 'theme_color_text_muted', '#059669'),
	(126, 'theme_color_bg', '#ecfdf5'),
	(127, 'theme_color_bg_alt', '#ffffff'),
	(128, 'theme_color_border', '#d1fae5'),
	(129, 'social_facebook', 'https://www.facebook.com/p/Aitana-61559550771731/'),
	(130, 'social_instagram', 'https://www.instagram.com/aitanas.fablab/'),
	(131, 'social_tiktok', 'https://www.tiktok.com/@aitanas.fab.lab'),
	(132, 'social_youtube', 'https://www.youtube.com/@aitanasfablab'),
	(133, 'footer_descripcion', 'Centro de excelencia en fabricación digital y manufactura avanzada B2B. Aceleramos tu ciclo de producto desde el diseño generativo hasta la producción industrial.'),
	(134, 'horario_semana', '9:00 – 18:00'),
	(135, 'horario_sabado', '9:00 – 13:00'),
	(136, 'whatsapp_numero', '51925624456'),
	(137, 'whatsapp_texto', 'Hola Aitanas Fab Lab, quiero más información'),
	(138, 'whatsapp_active', 'SI'),
	(139, 'quickview_active', 'SI'),
	(140, 'recomienda_active', 'SI'),
	(141, 'historial_active', 'SI'),
	(142, 'module_eco_favoritos', '1'),
	(143, 'theme_color_primary', '#0a0f1c'),
	(144, 'theme_color_secondary', '#2563eb'),
	(145, 'theme_color_accent', '#00d2ff'),
	(146, 'theme_color_text', '#1e293b'),
	(147, 'theme_color_text_muted', '#64748b'),
	(148, 'theme_color_bg', '#f4f7f9'),
	(149, 'theme_color_bg_alt', '#ffffff'),
	(150, 'theme_color_border', '#e2e8f0'),
	(151, 'theme_color_primary', '#1c1917'),
	(152, 'theme_color_secondary', '#d97706'),
	(153, 'theme_color_accent', '#f59e0b'),
	(154, 'theme_color_text', '#1c1917'),
	(155, 'theme_color_text_muted', '#78716c'),
	(156, 'theme_color_bg', '#faf7f5'),
	(157, 'theme_color_bg_alt', '#ffffff'),
	(158, 'theme_color_border', '#e7e5e4'),
	(159, 'theme_color_price', '#d97706'),
	(160, 'theme_color_nav_bg', '#faf7f5'),
	(161, 'theme_radius_level', '2'),
	(162, 'theme_shadow_level', '2'),
	(163, 'theme_color_primary', '#0a0f1c'),
	(164, 'theme_color_secondary', '#2563eb'),
	(165, 'theme_color_accent', '#00d2ff'),
	(166, 'theme_color_text', '#1e293b'),
	(167, 'theme_color_text_muted', '#64748b'),
	(168, 'theme_color_bg', '#f4f7f9'),
	(169, 'theme_color_bg_alt', '#ffffff'),
	(170, 'theme_color_border', '#e2e8f0'),
	(171, 'theme_color_price', '#2563eb'),
	(172, 'theme_color_nav_bg', '#ffffff'),
	(173, 'theme_radius_level', '2'),
	(174, 'theme_shadow_level', '1'),
	(175, 'theme_color_primary', '#0a0f1c'),
	(176, 'theme_color_secondary', '#2563eb'),
	(177, 'theme_color_accent', '#00d2ff'),
	(178, 'theme_color_bg', '#f4f7f9'),
	(179, 'theme_color_bg_alt', '#ffffff'),
	(180, 'theme_color_border', '#e2e8f0'),
	(181, 'theme_color_text', '#1e293b'),
	(182, 'theme_color_text_muted', '#64748b'),
	(183, 'theme_color_nav_bg', '#ffffff'),
	(184, 'theme_color_nav_text', '#1e293b'),
	(185, 'theme_color_price', '#2563eb'),
	(186, 'theme_color_success', '#10b981'),
	(187, 'theme_color_danger', '#ef4444'),
	(188, 'theme_color_warning', '#f59e0b'),
	(189, 'theme_color_footer_bg', '#0a0f1c'),
	(190, 'theme_color_footer_text', '#ffffff'),
	(191, 'theme_color_footer_link', '#94a3b8'),
	(192, 'theme_color_footer_hover', '#ffffff'),
	(193, 'theme_radius_level', '1'),
	(194, 'theme_shadow_level', '1'),
	(195, 'theme_color_selection', '#2563eb'),
	(196, 'theme_color_scrollbar', '#2563eb'),
	(197, 'theme_color_primary', '#0a0f1c'),
	(198, 'theme_color_secondary', '#2563eb'),
	(199, 'theme_color_accent', '#00d2ff'),
	(200, 'theme_color_bg', '#f4f7f9'),
	(201, 'theme_color_bg_alt', '#ffffff'),
	(202, 'theme_color_border', '#e2e8f0'),
	(203, 'theme_color_text', '#1e293b'),
	(204, 'theme_color_text_muted', '#64748b'),
	(205, 'theme_color_nav_bg', '#ffffff'),
	(206, 'theme_color_nav_text', '#1e293b'),
	(207, 'theme_color_price', '#2563eb'),
	(208, 'theme_color_success', '#10b981'),
	(209, 'theme_color_danger', '#ef4444'),
	(210, 'theme_color_warning', '#f59e0b'),
	(211, 'theme_color_footer_bg', '#0a0f1c'),
	(212, 'theme_color_footer_text', '#ffffff'),
	(213, 'theme_color_footer_link', '#94a3b8'),
	(214, 'theme_color_footer_hover', '#ffffff'),
	(215, 'theme_radius_level', '2'),
	(216, 'theme_shadow_level', '1'),
	(217, 'theme_color_selection', '#2563eb'),
	(218, 'theme_color_scrollbar', '#2563eb'),
	(219, 'theme_color_primary', '#000000'),
	(220, 'theme_color_secondary', '#3b82f6'),
	(221, 'theme_color_accent', '#60a5fa'),
	(222, 'theme_color_bg', '#0f172a'),
	(223, 'theme_color_bg_alt', '#1e293b'),
	(224, 'theme_color_border', '#334155'),
	(225, 'theme_color_text', '#f8fafc'),
	(226, 'theme_color_nav_bg', '#0f172a'),
	(227, 'theme_color_nav_text', '#f8fafc'),
	(228, 'theme_color_price', '#60a5fa'),
	(229, 'theme_color_success', '#10b981'),
	(230, 'theme_color_danger', '#ef4444'),
	(231, 'theme_color_footer_bg', '#000000'),
	(232, 'theme_color_footer_link', '#94a3b8'),
	(233, 'theme_radius_level', '2'),
	(234, 'theme_shadow_level', '1'),
	(235, 'theme_color_primary', '#0a0f1c'),
	(236, 'theme_color_secondary', '#2563eb'),
	(237, 'theme_color_accent', '#00d2ff'),
	(238, 'theme_color_bg', '#f4f7f9'),
	(239, 'theme_color_bg_alt', '#ffffff'),
	(240, 'theme_color_border', '#e2e8f0'),
	(241, 'theme_color_text', '#1e293b'),
	(242, 'theme_color_nav_bg', '#ffffff'),
	(243, 'theme_color_nav_text', '#1e293b'),
	(244, 'theme_color_price', '#2563eb'),
	(245, 'theme_color_success', '#10b981'),
	(246, 'theme_color_danger', '#ef4444'),
	(247, 'theme_color_footer_bg', '#0a0f1c'),
	(248, 'theme_color_footer_link', '#94a3b8'),
	(249, 'theme_radius_level', '2'),
	(250, 'theme_shadow_level', '1'),
	(251, 'theme_color_primary', '#000000'),
	(252, 'theme_color_secondary', '#3b82f6'),
	(253, 'theme_color_accent', '#60a5fa'),
	(254, 'theme_color_bg', '#0f172a'),
	(255, 'theme_color_bg_alt', '#1e293b'),
	(256, 'theme_color_text', '#f8fafc'),
	(257, 'theme_color_nav_bg', '#0f172a'),
	(258, 'theme_color_price', '#60a5fa'),
	(259, 'theme_radius_level', '2'),
	(260, 'theme_shadow_level', '1'),
	(261, 'theme_color_primary', '#0a0f1c'),
	(262, 'theme_color_secondary', '#2563eb'),
	(263, 'theme_color_accent', '#00d2ff'),
	(264, 'theme_color_bg', '#f4f7f9'),
	(265, 'theme_color_bg_alt', '#ffffff'),
	(266, 'theme_color_text', '#1e293b'),
	(267, 'theme_color_nav_bg', '#ffffff'),
	(268, 'theme_color_price', '#2563eb'),
	(269, 'theme_radius_level', '2'),
	(270, 'theme_shadow_level', '1'),
	(271, 'theme_color_primary', '#000000'),
	(272, 'theme_color_secondary', '#3b82f6'),
	(273, 'theme_color_accent', '#60a5fa'),
	(274, 'theme_color_bg', '#000000'),
	(275, 'theme_color_bg_alt', '#111111'),
	(276, 'theme_color_text', '#ffffff'),
	(277, 'theme_color_nav_bg', '#000000'),
	(278, 'theme_color_nav_text', '#ffffff'),
	(279, 'theme_color_price', '#3b82f6'),
	(280, 'theme_color_footer_bg', '#080808'),
	(281, 'theme_color_footer_text', '#ffffff'),
	(282, 'theme_color_footer_link', '#94a3b8'),
	(283, 'theme_radius_level', '2'),
	(284, 'theme_shadow_level', '1'),
	(285, 'theme_color_primary', '#0a0f1c'),
	(286, 'theme_color_secondary', '#2563eb'),
	(287, 'theme_color_accent', '#00d2ff'),
	(288, 'theme_color_bg', '#ffffff'),
	(289, 'theme_color_bg_alt', '#f8fafc'),
	(290, 'theme_color_text', '#0f172a'),
	(291, 'theme_color_nav_bg', '#ffffff'),
	(292, 'theme_color_nav_text', '#0f172a'),
	(293, 'theme_color_price', '#2563eb'),
	(294, 'theme_color_footer_bg', '#0a0f1c'),
	(295, 'theme_color_footer_text', '#ffffff'),
	(296, 'theme_color_footer_link', '#94a3b8'),
	(297, 'theme_radius_level', '2'),
	(298, 'theme_shadow_level', '1'),
	(299, 'theme_color_primary', '#000000'),
	(300, 'theme_color_secondary', '#3b82f6'),
	(301, 'theme_color_accent', '#60a5fa'),
	(302, 'theme_color_bg', '#000000'),
	(303, 'theme_color_bg_alt', '#111111'),
	(304, 'theme_color_text', '#ffffff'),
	(305, 'theme_color_nav_bg', '#000000'),
	(306, 'theme_color_nav_text', '#ffffff'),
	(307, 'theme_color_price', '#3b82f6'),
	(308, 'theme_color_footer_bg', '#080808'),
	(309, 'theme_color_footer_text', '#ffffff'),
	(310, 'theme_color_footer_link', '#94a3b8'),
	(311, 'theme_radius_level', '2'),
	(312, 'theme_shadow_level', '1'),
	(313, 'theme_color_icon', '#3b82f6'),
	(314, 'theme_color_primary', '#1c1917'),
	(315, 'theme_color_secondary', '#d97706'),
	(316, 'theme_color_accent', '#f59e0b'),
	(317, 'theme_color_bg', '#fdfcfb'),
	(318, 'theme_color_bg_alt', '#ffffff'),
	(319, 'theme_color_text', '#1c1917'),
	(320, 'theme_color_nav_bg', '#fdfcfb'),
	(321, 'theme_color_nav_text', '#1c1917'),
	(322, 'theme_color_price', '#d97706'),
	(323, 'theme_color_footer_bg', '#1c1917'),
	(324, 'theme_color_footer_text', '#ffffff'),
	(325, 'theme_color_footer_link', '#a8a29e'),
	(326, 'theme_radius_level', '2'),
	(327, 'theme_shadow_level', '1'),
	(328, 'theme_color_icon', '#d97706'),
	(329, 'theme_color_primary', '#4a0e1c'),
	(330, 'theme_color_secondary', '#ec4899'),
	(331, 'theme_color_accent', '#f472b6'),
	(332, 'theme_color_bg', '#fff5f7'),
	(333, 'theme_color_bg_alt', '#ffffff'),
	(334, 'theme_color_text', '#5d1024'),
	(335, 'theme_color_nav_bg', '#ffffff'),
	(336, 'theme_color_nav_text', '#5d1024'),
	(337, 'theme_color_price', '#ec4899'),
	(338, 'theme_color_footer_bg', '#4a0e1c'),
	(339, 'theme_color_footer_text', '#ffffff'),
	(340, 'theme_color_footer_link', '#f9a8d4'),
	(341, 'theme_radius_level', '2'),
	(342, 'theme_shadow_level', '1'),
	(343, 'theme_color_icon', '#ec4899'),
	(344, 'theme_color_primary', '#052e16'),
	(345, 'theme_color_secondary', '#10b981'),
	(346, 'theme_color_accent', '#34d399'),
	(347, 'theme_color_bg', '#f0fdf4'),
	(348, 'theme_color_bg_alt', '#ffffff'),
	(349, 'theme_color_text', '#064e3b'),
	(350, 'theme_color_nav_bg', '#ffffff'),
	(351, 'theme_color_nav_text', '#064e3b'),
	(352, 'theme_color_price', '#10b981'),
	(353, 'theme_color_footer_bg', '#052e16'),
	(354, 'theme_color_footer_text', '#ffffff'),
	(355, 'theme_color_footer_link', '#d1fae5'),
	(356, 'theme_radius_level', '2'),
	(357, 'theme_shadow_level', '1'),
	(358, 'theme_color_icon', '#10b981'),
	(359, 'theme_color_nav_icon', '#064e3b'),
	(360, 'theme_color_primary', '#000000'),
	(361, 'theme_color_secondary', '#3b82f6'),
	(362, 'theme_color_accent', '#60a5fa'),
	(363, 'theme_color_bg', '#000000'),
	(364, 'theme_color_bg_alt', '#111111'),
	(365, 'theme_color_text', '#ffffff'),
	(366, 'theme_color_nav_bg', '#000000'),
	(367, 'theme_color_nav_text', '#ffffff'),
	(368, 'theme_color_price', '#3b82f6'),
	(369, 'theme_color_footer_bg', '#080808'),
	(370, 'theme_color_footer_text', '#ffffff'),
	(371, 'theme_color_footer_link', '#94a3b8'),
	(372, 'theme_radius_level', '2'),
	(373, 'theme_shadow_level', '1'),
	(374, 'theme_color_icon', '#3b82f6'),
	(375, 'theme_color_nav_icon', '#ffffff'),
	(376, 'theme_color_primary', '#0a0f1c'),
	(377, 'theme_color_secondary', '#2563eb'),
	(378, 'theme_color_accent', '#00d2ff'),
	(379, 'theme_color_bg', '#ffffff'),
	(380, 'theme_color_bg_alt', '#f8fafc'),
	(381, 'theme_color_text', '#0f172a'),
	(382, 'theme_color_nav_bg', '#ffffff'),
	(383, 'theme_color_nav_text', '#0f172a'),
	(384, 'theme_color_price', '#2563eb'),
	(385, 'theme_color_footer_bg', '#0a0f1c'),
	(386, 'theme_color_footer_text', '#ffffff'),
	(387, 'theme_color_footer_link', '#94a3b8'),
	(388, 'theme_radius_level', '2'),
	(389, 'theme_shadow_level', '1'),
	(390, 'theme_color_icon', '#2563eb'),
	(391, 'theme_color_nav_icon', '#1e293b'),
	(392, 'theme_color_primary', '#000000'),
	(393, 'theme_color_secondary', '#3b82f6'),
	(394, 'theme_color_accent', '#60a5fa'),
	(395, 'theme_color_bg', '#000000'),
	(396, 'theme_color_bg_alt', '#111111'),
	(397, 'theme_color_border', '#334155'),
	(398, 'theme_color_text', '#cbd5e1'),
	(399, 'theme_color_text_muted', '#94a3b8'),
	(400, 'theme_color_nav_bg', '#000000'),
	(401, 'theme_color_nav_text', '#ffffff'),
	(402, 'theme_color_price', '#3b82f6'),
	(403, 'theme_color_footer_bg', '#050505'),
	(404, 'theme_color_footer_text', '#ffffff'),
	(405, 'theme_color_footer_link', '#cbd5e1'),
	(406, 'theme_radius_level', '2'),
	(407, 'theme_shadow_level', '1'),
	(408, 'theme_color_icon', '#3b82f6'),
	(409, 'theme_color_nav_icon', '#ffffff'),
	(410, 'theme_color_titles', '#ffffff'),
	(411, 'theme_color_link', '#60a5fa'),
	(412, 'theme_color_primary', '#0a0f1c'),
	(413, 'theme_color_secondary', '#2563eb'),
	(414, 'theme_color_accent', '#00d2ff'),
	(415, 'theme_color_bg', '#f4f7f9'),
	(416, 'theme_color_bg_alt', '#ffffff'),
	(417, 'theme_color_border', '#e2e8f0'),
	(418, 'theme_color_text', '#1e293b'),
	(419, 'theme_color_text_muted', '#64748b'),
	(420, 'theme_color_nav_bg', '#ffffff'),
	(421, 'theme_color_nav_text', '#1e293b'),
	(422, 'theme_color_price', '#2563eb'),
	(423, 'theme_color_icon', '#2563eb'),
	(424, 'theme_color_nav_icon', '#1e293b'),
	(425, 'theme_color_titles', '#0a0f1c'),
	(426, 'theme_color_link', '#2563eb'),
	(427, 'theme_color_primary', '#000000'),
	(428, 'theme_color_secondary', '#3b82f6'),
	(429, 'theme_color_accent', '#60a5fa'),
	(430, 'theme_color_bg', '#0a0a0a'),
	(431, 'theme_color_bg_alt', '#000000'),
	(432, 'theme_color_border', '#1e293b'),
	(433, 'theme_color_text', '#cbd5e1'),
	(434, 'theme_color_text_muted', '#94a3b8'),
	(435, 'theme_color_nav_bg', '#000000'),
	(436, 'theme_color_nav_text', '#ffffff'),
	(437, 'theme_color_price', '#3b82f6'),
	(438, 'theme_color_icon', '#3b82f6'),
	(439, 'theme_color_nav_icon', '#ffffff'),
	(440, 'theme_color_titles', '#ffffff'),
	(441, 'theme_color_link', '#3b82f6'),
	(442, 'theme_color_primary', '#0a0f1c'),
	(443, 'theme_color_secondary', '#2563eb'),
	(444, 'theme_color_accent', '#00d2ff'),
	(445, 'theme_color_bg', '#f4f7f9'),
	(446, 'theme_color_bg_alt', '#ffffff'),
	(447, 'theme_color_border', '#e2e8f0'),
	(448, 'theme_color_text', '#1e293b'),
	(449, 'theme_color_text_muted', '#64748b'),
	(450, 'theme_color_nav_bg', '#ffffff'),
	(451, 'theme_color_nav_text', '#1e293b'),
	(452, 'theme_color_price', '#2563eb'),
	(453, 'theme_color_icon', '#2563eb'),
	(454, 'theme_color_nav_icon', '#1e293b'),
	(455, 'theme_color_titles', '#0a0f1c'),
	(456, 'theme_color_link', '#2563eb'),
	(457, 'theme_color_primary', '#0a0f1c'),
	(458, 'theme_color_secondary', '#2563eb'),
	(459, 'theme_color_accent', '#00d2ff'),
	(460, 'theme_color_bg', '#f4f7f9'),
	(461, 'theme_color_bg_alt', '#ffffff'),
	(462, 'theme_color_border', '#e2e8f0'),
	(463, 'theme_color_text', '#1e293b'),
	(464, 'theme_color_text_muted', '#64748b'),
	(465, 'theme_color_nav_bg', '#ffffff'),
	(466, 'theme_color_nav_text', '#1e293b'),
	(467, 'theme_color_price', '#2563eb'),
	(468, 'theme_color_footer_link', '#94a3b8'),
	(469, 'theme_color_icon', '#2563eb'),
	(470, 'theme_color_nav_icon', '#1e293b'),
	(471, 'theme_color_titles', '#0a0f1c'),
	(472, 'theme_color_link', '#2563eb'),
	(473, 'theme_color_primary', '#0a0f1c'),
	(474, 'theme_color_secondary', '#2563eb'),
	(475, 'theme_color_accent', '#00d2ff'),
	(476, 'theme_color_bg', '#f4f7f9'),
	(477, 'theme_color_bg_alt', '#ffffff'),
	(478, 'theme_color_border', '#e2e8f0'),
	(479, 'theme_color_text', '#1e293b'),
	(480, 'theme_color_text_muted', '#0a0c10'),
	(481, 'theme_color_nav_bg', '#ffffff'),
	(482, 'theme_color_nav_text', '#1e293b'),
	(483, 'theme_color_price', '#2563eb'),
	(484, 'theme_color_footer_link', '#94a3b8'),
	(485, 'theme_color_icon', '#2563eb'),
	(486, 'theme_color_nav_icon', '#1e293b'),
	(487, 'theme_color_titles', '#0a0f1c'),
	(488, 'theme_color_link', '#2563eb'),
	(489, 'theme_color_primary', '#0a0f1c'),
	(490, 'theme_color_secondary', '#2563eb'),
	(491, 'theme_color_accent', '#00d2ff'),
	(492, 'theme_color_bg', '#f4f7f9'),
	(493, 'theme_color_bg_alt', '#ffffff'),
	(494, 'theme_color_border', '#e2e8f0'),
	(495, 'theme_color_text', '#1e293b'),
	(496, 'theme_color_text_muted', '#0a0c10'),
	(497, 'theme_color_nav_bg', '#ffffff'),
	(498, 'theme_color_nav_text', '#1e293b'),
	(499, 'theme_color_price', '#2563eb'),
	(500, 'theme_color_footer_link', '#94a3b8'),
	(501, 'theme_color_icon', '#2563eb'),
	(502, 'theme_color_nav_icon', '#1e293b'),
	(503, 'theme_color_titles', '#000000'),
	(504, 'theme_color_link', '#2563eb'),
	(505, 'theme_color_primary', '#0a0f1c'),
	(506, 'theme_color_secondary', '#2563eb'),
	(507, 'theme_color_accent', '#00d2ff'),
	(508, 'theme_color_bg', '#f4f7f9'),
	(509, 'theme_color_bg_alt', '#ffffff'),
	(510, 'theme_color_border', '#e2e8f0'),
	(511, 'theme_color_text', '#1e293b'),
	(512, 'theme_color_text_muted', '#64748b'),
	(513, 'theme_color_nav_bg', '#ffffff'),
	(514, 'theme_color_nav_text', '#1e293b'),
	(515, 'theme_color_price', '#2563eb'),
	(516, 'theme_color_footer_link', '#94a3b8'),
	(517, 'theme_color_icon', '#2563eb'),
	(518, 'theme_color_nav_icon', '#1e293b'),
	(519, 'theme_color_titles', '#0a0f1c'),
	(520, 'theme_color_link', '#2563eb'),
	(521, 'social_facebook', 'https://www.facebook.com/p/Aitana-61559550771731/'),
	(522, 'social_instagram', 'https://www.instagram.com/aitanas.fablab/'),
	(523, 'social_tiktok', 'https://www.tiktok.com/@aitanas.fab.lab'),
	(524, 'social_youtube', 'https://www.youtube.com/@aitanasfablab'),
	(525, 'footer_descripcion', 'Centro de excelencia en fabricación digital y manufactura avanzada B2B. Aceleramos tu ciclo de producto desde el diseño generativo hasta la producción industrial.'),
	(526, 'horario_semana', '9:00 – 18:00'),
	(527, 'horario_sabado', '9:00 – 13:00'),
	(528, 'whatsapp_numero', '51925624456'),
	(529, 'whatsapp_texto', 'Hola Aitanas Fab Lab, quiero más información'),
	(530, 'whatsapp_active', 'SI'),
	(531, 'quickview_active', 'SI'),
	(532, 'recomienda_active', 'SI'),
	(533, 'historial_active', 'SI'),
	(534, 'module_eco_favoritos', '1');

-- Volcando estructura para tabla aitanas_fablab.cupones
CREATE TABLE IF NOT EXISTS `cupones` (
  `id` int NOT NULL AUTO_INCREMENT,
  `codigo` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `porcentaje` int NOT NULL,
  `activo` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo` (`codigo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla aitanas_fablab.cupones: ~0 rows (aproximadamente)

-- Volcando estructura para tabla aitanas_fablab.detalle_pedidos
CREATE TABLE IF NOT EXISTS `detalle_pedidos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pedido_id` int NOT NULL,
  `variante_id` int NOT NULL,
  `cantidad` int NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `pedido_id` (`pedido_id`),
  CONSTRAINT `fk_dp_ped` FOREIGN KEY (`pedido_id`) REFERENCES `pedidos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla aitanas_fablab.detalle_pedidos: ~0 rows (aproximadamente)
INSERT INTO `detalle_pedidos` (`id`, `pedido_id`, `variante_id`, `cantidad`, `precio_unitario`) VALUES
	(1, 1, 2, 1, 2.00);

-- Volcando estructura para tabla aitanas_fablab.direcciones_envio
CREATE TABLE IF NOT EXISTS `direcciones_envio` (
  `id` int NOT NULL AUTO_INCREMENT,
  `usuario_id` int NOT NULL,
  `dni` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nombre_destinatario` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telefono` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `direccion` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ciudad` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `provincia` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `codigo_postal` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `es_principal` tinyint(1) DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `usuario_id` (`usuario_id`),
  CONSTRAINT `direcciones_envio_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla aitanas_fablab.direcciones_envio: ~3 rows (aproximadamente)
INSERT INTO `direcciones_envio` (`id`, `usuario_id`, `dni`, `nombre_destinatario`, `telefono`, `direccion`, `ciudad`, `provincia`, `codigo_postal`, `es_principal`, `created_at`) VALUES
	(39, 3, '75336702', 'LANCHA CHUQUILIN, RONALD', '925203783', 'Pampa Hermosa', 'Yurimaguas', 'Loreto', NULL, 0, '2026-03-26 13:50:10'),
	(42, 3, '123456789', 'Ronald L. Chuquilin', '+51 925 624 456', 'Pampa', 'Yurimaguas', 'Loreto', NULL, 1, '2026-03-26 22:21:01');

-- Volcando estructura para tabla aitanas_fablab.favoritos
CREATE TABLE IF NOT EXISTS `favoritos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `cliente_id` int NOT NULL,
  `producto_id` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `cliente_id` (`cliente_id`),
  KEY `producto_id` (`producto_id`),
  CONSTRAINT `fk_fav_cli` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_fav_prod` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=443 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla aitanas_fablab.favoritos: ~2 rows (aproximadamente)
INSERT INTO `favoritos` (`id`, `cliente_id`, `producto_id`, `created_at`) VALUES
	(439, 1, 3, '2026-04-15 17:40:28');

-- Volcando estructura para tabla aitanas_fablab.imagenes
CREATE TABLE IF NOT EXISTS `imagenes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `producto_id` int NOT NULL,
  `url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `producto_id` (`producto_id`),
  CONSTRAINT `fk_img_prod` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla aitanas_fablab.imagenes: ~0 rows (aproximadamente)

-- Volcando estructura para tabla aitanas_fablab.kardex
CREATE TABLE IF NOT EXISTS `kardex` (
  `id` int NOT NULL AUTO_INCREMENT,
  `variante_id` int NOT NULL,
  `tipo` enum('entrada','salida') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `cantidad` int NOT NULL,
  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `usuario_id` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `variante_id` (`variante_id`),
  CONSTRAINT `fk_kardex_var` FOREIGN KEY (`variante_id`) REFERENCES `producto_variantes` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla aitanas_fablab.kardex: ~0 rows (aproximadamente)

-- Volcando estructura para tabla aitanas_fablab.lab_citas
CREATE TABLE IF NOT EXISTS `lab_citas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `usuario_id` int NOT NULL,
  `servicio_id` int NOT NULL,
  `fecha_hora` datetime NOT NULL,
  `estado` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'pendiente',
  `notas` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_cita_usuario` (`usuario_id`),
  KEY `fk_cita_servicio` (`servicio_id`),
  CONSTRAINT `fk_cita_servicio` FOREIGN KEY (`servicio_id`) REFERENCES `lab_servicios` (`id`),
  CONSTRAINT `fk_cita_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla aitanas_fablab.lab_citas: ~0 rows (aproximadamente)

-- Volcando estructura para tabla aitanas_fablab.lab_proyectos
CREATE TABLE IF NOT EXISTS `lab_proyectos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `imagen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'activo',
  `fecha` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla aitanas_fablab.lab_proyectos: ~0 rows (aproximadamente)

-- Volcando estructura para tabla aitanas_fablab.lab_servicios
CREATE TABLE IF NOT EXISTS `lab_servicios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `precio` decimal(10,2) DEFAULT NULL,
  `duracion_estimada` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla aitanas_fablab.lab_servicios: ~3 rows (aproximadamente)
INSERT INTO `lab_servicios` (`id`, `nombre`, `descripcion`, `precio`, `duracion_estimada`) VALUES
	(1, 'Impresión 3D', 'Servicio de impresión en filamento PLA/ABS', 5.00, '1 hora'),
	(2, 'Corte Láser', 'Corte y grabado en madera, acrílico o cartón', 10.00, '30 min'),
	(3, 'Asesoría Técnica', 'Consultoría para desarrollo de prototipos', 20.00, '1 hora');

-- Volcando estructura para tabla aitanas_fablab.mensajes
CREATE TABLE IF NOT EXISTS `mensajes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `asunto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mensaje` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` enum('leido','no_leido') COLLATE utf8mb4_unicode_ci DEFAULT 'no_leido',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `is_starred` tinyint(1) DEFAULT '0',
  `is_deleted` tinyint(1) DEFAULT '0',
  `user_id` int DEFAULT NULL,
  `parent_id` int DEFAULT NULL,
  `sender_type` enum('user','admin') COLLATE utf8mb4_unicode_ci DEFAULT 'user',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla aitanas_fablab.mensajes: ~7 rows (aproximadamente)
INSERT INTO `mensajes` (`id`, `nombre`, `email`, `asunto`, `mensaje`, `estado`, `created_at`, `is_starred`, `is_deleted`, `user_id`, `parent_id`, `sender_type`) VALUES
	(1, 'Admin Principal LANCHA CHUQUILIN', 'admin@aitanasfablab.com', 'Consulta General', 'hola', 'leido', '2026-02-16 17:13:09', 0, 0, NULL, NULL, 'user'),
	(2, 'Administrador', 'admin@aitanasfablab.com', 'Re: Consulta General', 'hola', 'no_leido', '2026-02-16 18:37:23', 0, 0, NULL, 1, 'admin'),
	(3, 'Admin Principal LANCHA CHUQUILIN', 'admin@aitanasfablab.com', 'Consulta General', 'que tal', 'leido', '2026-02-16 18:37:41', 1, 1, 1, NULL, 'user'),
	(4, 'Admin Principal', 'admin@aitanasfablab.com', 'Re: Consulta General', 'hola\nnecesito una cosa', 'leido', '2026-02-16 18:38:02', 0, 0, 1, 3, 'user'),
	(5, 'Administrador', 'admin@aitanasfablab.com', 'Re: Re: Consulta General', 'dime que cosa', 'no_leido', '2026-02-16 18:40:48', 0, 0, 1, 4, 'admin'),
	(6, 'Admin Principal LANCHA CHUQUILIN', 'admin@aitanasfablab.com', 'Solicitud: Fabricación Aditiva', '📌 Servicio solicitado: Fabricación Aditiva\n\n📝 Descripción:\nfsfsddsfsd\n', 'leido', '2026-03-12 17:16:09', 0, 0, 1, NULL, 'user'),
	(7, 'Admin Principal LANCHA CHUQUILIN', 'admin@aitanasfablab.com', 'Consulta General', 'gggggggggg', 'leido', '2026-03-12 17:45:11', 0, 0, 1, NULL, 'user');

-- Volcando estructura para tabla aitanas_fablab.pedidos
CREATE TABLE IF NOT EXISTS `pedidos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `cliente_id` int NOT NULL,
  `direccion_envio` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado` enum('confirm','preparation','ready','sended','cancelled','pendiente') COLLATE utf8mb4_unicode_ci DEFAULT 'confirm',
  `envio_courier` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `envio_tracking` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metodo_pago` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `coste_envio` decimal(10,2) DEFAULT '0.00',
  `payment_id` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT 'pendiente',
  `payment_type` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `direccion_envio_id` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cliente_id` (`cliente_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla aitanas_fablab.pedidos: ~0 rows (aproximadamente)
INSERT INTO `pedidos` (`id`, `cliente_id`, `direccion_envio`, `estado`, `envio_courier`, `envio_tracking`, `metodo_pago`, `total`, `coste_envio`, `payment_id`, `payment_status`, `payment_type`, `created_at`, `direccion_envio_id`) VALUES
	(1, 1, 'Ronald L. Chuquilin | 925203783 | Pampa, Yurimaguas, Loreto', 'confirm', NULL, NULL, 'MercadoPago - master', 2.00, 10.00, '1345856117', 'approved', 'credit_card', '2026-03-27 15:32:12', NULL);

-- Volcando estructura para tabla aitanas_fablab.productos
CREATE TABLE IF NOT EXISTS `productos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `categoria_id` int NOT NULL,
  `codigo_barras` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nombre` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `codigo_barras_base` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `imagen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `oferta` enum('SI','NO') COLLATE utf8mb4_unicode_ci DEFAULT 'NO',
  `destacado_web` tinyint(1) DEFAULT '0',
  `precio_venta` decimal(10,2) NOT NULL,
  `precio_compra` decimal(10,2) DEFAULT '0.00',
  `stock_total` int DEFAULT '0',
  `tipo` enum('producto','servicio','kit') COLLATE utf8mb4_unicode_ci DEFAULT 'producto',
  `activo` tinyint(1) DEFAULT '1',
  `imagen_principal` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `categoria_id` (`categoria_id`),
  CONSTRAINT `fk_prod_cat` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla aitanas_fablab.productos: ~2 rows (aproximadamente)
INSERT INTO `productos` (`id`, `categoria_id`, `codigo_barras`, `nombre`, `codigo_barras_base`, `descripcion`, `imagen`, `oferta`, `destacado_web`, `precio_venta`, `precio_compra`, `stock_total`, `tipo`, `activo`, `imagen_principal`, `created_at`) VALUES
	(2, 1, NULL, 'Macetas', '', 'SIRVA PARA SEMBRAR PLANTAS', 'https://res.cloudinary.com/dreopqfuv/image/upload/v1770850446/xmpqwgudzilygzatvesl.jpg', 'NO', 1, 2.00, 1.00, -9, 'producto', 1, NULL, '2026-02-11 17:53:41'),
	(3, 1, NULL, 'Macetas', '', 'SIRVA PARA SEMBRAR PLANTAS', 'https://res.cloudinary.com/dreopqfuv/image/upload/v1770850448/wxakctlckryr57rav4wf.jpg', 'NO', 1, 2.00, 1.00, -6, 'producto', 1, NULL, '2026-02-11 17:53:42');

-- Volcando estructura para tabla aitanas_fablab.producto_variantes
CREATE TABLE IF NOT EXISTS `producto_variantes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `producto_id` int NOT NULL,
  `talla` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `color` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sku` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stock` int DEFAULT '0',
  `codigo_barras_variante` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stock_minimo` int DEFAULT '5',
  PRIMARY KEY (`id`),
  KEY `producto_id` (`producto_id`),
  CONSTRAINT `fk_var_prod` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla aitanas_fablab.producto_variantes: ~2 rows (aproximadamente)
INSERT INTO `producto_variantes` (`id`, `producto_id`, `talla`, `color`, `sku`, `stock`, `codigo_barras_variante`, `stock_minimo`) VALUES
	(2, 2, '10cm', 'Negro, Blanco, Rosado, etc.', NULL, 12, '', 5),
	(3, 3, '10cm', 'Negro, Blanco, Rosado, etc.', NULL, 10, '', 5);

-- Volcando estructura para tabla aitanas_fablab.proveedores
CREATE TABLE IF NOT EXISTS `proveedores` (
  `id` int NOT NULL AUTO_INCREMENT,
  `razon_social` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ruc` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `telefono` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direccion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `activo` tinyint(1) DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla aitanas_fablab.proveedores: ~0 rows (aproximadamente)

-- Volcando estructura para tabla aitanas_fablab.usuarios
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `apellidos` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mp_customer_id` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dni_principal` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `rol` enum('admin','staff','investigador','user') COLLATE utf8mb4_unicode_ci DEFAULT 'user',
  `imagen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `telefono` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `token_reset` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla aitanas_fablab.usuarios: ~4 rows (aproximadamente)
INSERT INTO `usuarios` (`id`, `nombre`, `apellidos`, `email`, `mp_customer_id`, `dni_principal`, `password`, `rol`, `imagen`, `activo`, `created_at`, `telefono`, `token_reset`) VALUES
	(1, 'Admin Principal', 'LANCHA CHUQUILIN', 'admin@aitanasfablab.com', '3199605381-CBalPKnBmEyb1a', '75336702', '$2y$10$TOj7ePBh4LK0k6.tblC9p.zztdA59Rql8HUbwcp3zL2isCt1BM.sy', 'admin', 'https://res.cloudinary.com/dreopqfuv/image/upload/v1770933517/cfomh7dsupwzpvllb7xz.jpg', 1, '2026-02-10 18:18:26', NULL, NULL),
	(2, 'Nuevo_usuario_2026', '', 'nuevo_usuario_2026@test.com', NULL, NULL, '$2y$04$zRgxA1zWO2ZCHk5fu4NiYuSwuGivd/7tWAS3KQaChygNsi6A4Vg3G', 'user', '', 1, '2026-03-24 15:28:08', NULL, NULL),
	(3, 'Ronaldlanchachuquilin', '', 'ronaldlanchachuquilin@gmail.com', '1860346045-4T6RX3e0fCFBQ0', '123456789', '$2y$04$DlnbSf7blPIfEL86xJLi3.14B7KZx75Q0JO5gE.ICAjWQJ9/fTf9S', 'user', '', 1, '2026-03-24 15:30:01', NULL, NULL),
	(4, 'Testuser', '', 'testuser@example.com', NULL, NULL, '$2y$04$OmAAepdxjNDQMYIiyvs.oOMC7qKNUXGYY/lkvL1.pN8z..uQmvYSO', 'user', '', 1, '2026-03-24 16:59:42', NULL, NULL);

-- Volcando estructura para tabla aitanas_fablab.valoraciones
CREATE TABLE IF NOT EXISTS `valoraciones` (
  `id` int NOT NULL AUTO_INCREMENT,
  `cliente_id` int NOT NULL,
  `producto_id` int NOT NULL,
  `nota` int NOT NULL,
  `comentario` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `cliente_id` (`cliente_id`),
  KEY `producto_id` (`producto_id`),
  CONSTRAINT `fk_val_cli` FOREIGN KEY (`cliente_id`) REFERENCES `clientes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_val_prod` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla aitanas_fablab.valoraciones: ~0 rows (aproximadamente)
INSERT INTO `valoraciones` (`id`, `cliente_id`, `producto_id`, `nota`, `comentario`, `created_at`) VALUES
	(1, 1, 3, 5, 'es muy bueno lo recomiendo', '2026-02-12 13:44:15');

-- Volcando estructura para tabla aitanas_fablab.web_articulos
CREATE TABLE IF NOT EXISTS `web_articulos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `resumen` text COLLATE utf8mb4_unicode_ci,
  `contenido` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `imagen_portada` text COLLATE utf8mb4_unicode_ci,
  `autor_id` int DEFAULT NULL,
  `estado` enum('borrador','publicado') COLLATE utf8mb4_unicode_ci DEFAULT 'borrador',
  `visitas` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla aitanas_fablab.web_articulos: ~0 rows (aproximadamente)

-- Volcando estructura para tabla aitanas_fablab.web_content
CREATE TABLE IF NOT EXISTS `web_content` (
  `id` int NOT NULL AUTO_INCREMENT,
  `seccion` varchar(50) COLLATE utf8mb4_spanish_ci NOT NULL,
  `clave` varchar(100) COLLATE utf8mb4_spanish_ci NOT NULL,
  `valor` text COLLATE utf8mb4_spanish_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clave` (`clave`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- Volcando datos para la tabla aitanas_fablab.web_content: ~44 rows (aproximadamente)
INSERT INTO `web_content` (`id`, `seccion`, `clave`, `valor`, `descripcion`) VALUES
	(1, 'hero', 'hero_badge', 'TECNOLOGÍA & INNOVACIÓN B2B', 'Badge superior del Hero'),
	(2, 'hero', 'hero_title_1', 'Centro de Excelencia en', 'Título principal parte 1'),
	(3, 'hero', 'hero_title_2', 'Fabricación Digital', 'Título principal resaltado'),
	(4, 'hero', 'hero_desc', 'Aceleramos la innovación de tu empresa mediante acceso a impresión 3D industrial, manufactura avanzada y un ecosistema de talento técnico cualificado. Escala del diseño a la producción en tiempo récord.', 'Descripción bajo el título principal'),
	(5, 'hero', 'hero_btn_1', 'COMIENZA A FABRICAR', 'Texto del botón principal'),
	(6, 'hero', 'hero_btn_2', 'SOLICITAR COTIZACIÓN', 'Texto del botón secundario'),
	(7, 'stats', 'stat_1_num', '50+', 'Estadística 1: Número'),
	(8, 'stats', 'stat_1_text', 'Máquinas CNC', 'Estadística 1: Texto'),
	(9, 'stats', 'stat_2_num', '2K', 'Estadística 2: Número'),
	(10, 'stats', 'stat_2_text', 'Ingenieros Activos', 'Estadística 2: Texto'),
	(11, 'stats', 'stat_3_num', '150+', 'Estadística 3: Número'),
	(12, 'stats', 'stat_3_text', 'Proyectos B2B', 'Estadística 3: Texto'),
	(13, 'stats', 'stat_4_num', '99%', 'Estadística 4: Número'),
	(14, 'stats', 'stat_4_text', 'Precisión Dimensional', 'Estadística 4: Texto'),
	(15, 'services', 'srv_badge', 'Soluciones Integrales', 'Badge de sección de servicios'),
	(16, 'services', 'srv_title_1', 'Capacidades', 'Título de servicios parte 1'),
	(17, 'services', 'srv_title_2', 'Industriales', 'Título de servicios resaltado'),
	(18, 'services', 'srv_desc', 'Ofrecemos un stack tecnológico completo para cubrir el ciclo de vida de tu producto, desde el diseño generativo hasta el ensamblaje final.', 'Descripción principal de servicios'),
	(19, 'services', 'srv_1_title', 'Fabricación Aditiva', 'Servicio 1: Título'),
	(20, 'services', 'srv_1_desc', 'Impresión 3D de alta resolución en resinas técnicas y FDM con materiales compuestos para piezas finales y utilillaje.', 'Servicio 1: Descripción'),
	(21, 'services', 'srv_1_btn', 'Explorar Tecnología', 'Servicio 1: Botón'),
	(22, 'services', 'srv_2_title', 'Ingeniería & Diseño', 'Servicio 2: Título'),
	(23, 'services', 'srv_2_desc', 'Diseño CAD parametrizado, optimización topológica y consultoría para preparar prototipos hacia la manufactura en masa.', 'Servicio 2: Descripción'),
	(24, 'services', 'srv_2_btn', 'Consultar Equipo', 'Servicio 2: Botón'),
	(25, 'services', 'srv_3_title', 'Maquinado CNC', 'Servicio 3: Título'),
	(26, 'services', 'srv_3_desc', 'Desbaste y ruteo láser de precisión sobre maderas, acrílicos y metales blandos para piezas de alta tolerancia dimensional.', 'Servicio 3: Descripción'),
	(27, 'services', 'srv_3_btn', 'Ver Capacidades', 'Servicio 3: Botón'),
	(28, 'services', 'srv_btn_all', 'VER TODOS LOS SERVICIOS', 'Botón general de todos los servicios'),
	(29, 'catalog', 'cat_title_1', 'Servicios On-Demand', 'Catálogo: Título 1'),
	(30, 'catalog', 'cat_title_2', 'Destacados', 'Catálogo: Título Resaltado'),
	(31, 'catalog', 'cat_desc', 'Acelera tu producción configurando servicios industriales al instante.', 'Catálogo: Descripción'),
	(32, 'catalog', 'cat_btn', 'Ir al Catálogo', 'Catálogo: Botón superior'),
	(33, 'cta', 'cta_badge', '¿LISTO PARA ESCALAR?', 'CTA: Badge superior'),
	(34, 'cta', 'cta_title', 'Inicia tu próximo proyecto hoy.', 'CTA: Título'),
	(35, 'cta', 'cta_desc', 'Nuestros ingenieros están listos para revisar tu modelo CAD y asesorarte en el mejor proceso manufacturero.', 'CTA: Descripción'),
	(36, 'cta', 'cta_btn_1', 'Contactar Soporte Técnico', 'CTA: Botón principal'),
	(37, 'cta', 'cta_btn_2', 'Crear Cuenta B2B', 'CTA: Botón secundario'),
	(38, 'hero', 'hero_image', 'https://res.cloudinary.com/dreopqfuv/image/upload/v1773340911/xqdzacbtp4upp2ysf6be.png', 'Imagen Principal'),
	(39, 'hero', 'hero_visible', 'SI', '¿Mostrar sección Hero Principal?'),
	(40, 'stats', 'stats_visible', 'SI', '¿Mostrar sección de Métricas Corporativas?'),
	(41, 'services', 'servicios_visible', 'SI', '¿Mostrar sección de Servicios B2B?'),
	(42, 'catalog', 'destacados_visible', 'SI', '¿Mostrar sección de Productos Destacados?'),
	(43, 'cta', 'cta_visible', 'SI', '¿Mostrar sección de Llamado a la Acción final?'),
	(44, 'hero', 'slider_visible', 'SI', '¿Mostrar Slider de imágenes principal?');

-- Volcando estructura para tabla aitanas_fablab.web_faqs
CREATE TABLE IF NOT EXISTS `web_faqs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `pregunta` varchar(500) NOT NULL,
  `respuesta` text NOT NULL,
  `orden` int DEFAULT '0',
  `activo` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Volcando datos para la tabla aitanas_fablab.web_faqs: ~4 rows (aproximadamente)
INSERT INTO `web_faqs` (`id`, `pregunta`, `respuesta`, `orden`, `activo`, `created_at`) VALUES
	(1, '¿Qué tipos de impresión 3D ofrecen?', 'Trabajamos con FDM (Fused Deposition Modeling), SLA resina, arcilla cerámica y materiales especiales. Consultanos por tu proyecto.', 1, 1, '2026-03-12 23:42:53'),
	(2, '¿Cuál es el tiempo de entrega habitual?', 'Depende del volumen y complejidad. Piezas pequeñas en 24-48h, proyectos industriales en 5-10 días hábiles.', 2, 1, '2026-03-12 23:42:53'),
	(3, '¿Puedo enviar mi archivo CAD directamente?', 'Sí, aceptamos STL, OBJ, STEP y SolidWorks. También podemos diseñar desde cero si tienes planos o referencias.', 3, 1, '2026-03-12 23:42:53'),
	(4, '¿Tienen servicio de maquinado CNC?', 'Sí, contamos con fresadoras CNC para metal, madera y plásticos de ingeniería. Consulta por tolerancias y materiales.', 4, 1, '2026-03-12 23:42:53');

-- Volcando estructura para tabla aitanas_fablab.web_galeria
CREATE TABLE IF NOT EXISTS `web_galeria` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `imagen_url` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `orden` int DEFAULT '0',
  `activo` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla aitanas_fablab.web_galeria: ~3 rows (aproximadamente)
INSERT INTO `web_galeria` (`id`, `titulo`, `imagen_url`, `orden`, `activo`, `created_at`) VALUES
	(3, 'Tienes una idea en mente? Nosotros lo volvemos realidad! @aitanas.fablab en Tarapoto.  Innovación desde la Amazonia Peruana.', 'https://res.cloudinary.com/dreopqfuv/image/upload/v1773344569/d4ngnaf9vj9qeewokbkw.png', 1, 1, '2026-03-12 19:42:50'),
	(4, '', 'https://res.cloudinary.com/dreopqfuv/image/upload/v1773344623/ce9tzmcveaccpijqjbbt.png', 2, 1, '2026-03-12 19:43:43'),
	(5, '🌿¡Desatando la magia de la tierra en nuestros workshops de impresión 3D con arcilla! 🏺✨', 'https://res.cloudinary.com/dreopqfuv/image/upload/v1773344692/r965s1yfgg7hb1nf5dzg.png', 3, 1, '2026-03-12 19:44:53'),
	(6, '🌱', 'https://res.cloudinary.com/dreopqfuv/image/upload/v1773345667/k1tbzztlfgiqorfc1uhq.png', 4, 1, '2026-03-12 20:01:08');

-- Volcando estructura para tabla aitanas_fablab.web_proyectos
CREATE TABLE IF NOT EXISTS `web_proyectos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `cliente` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `descripcion_corta` text COLLATE utf8mb4_unicode_ci,
  `contenido` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `imagen_principal` text COLLATE utf8mb4_unicode_ci,
  `fecha_proyecto` date DEFAULT NULL,
  `estado` enum('borrador','publicado') COLLATE utf8mb4_unicode_ci DEFAULT 'borrador',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla aitanas_fablab.web_proyectos: ~0 rows (aproximadamente)

-- Volcando estructura para tabla aitanas_fablab.web_servicios
CREATE TABLE IF NOT EXISTS `web_servicios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion_corta` text COLLATE utf8mb4_unicode_ci,
  `descripcion_larga` text COLLATE utf8mb4_unicode_ci,
  `precio_desde` decimal(10,2) DEFAULT NULL,
  `whatsapp_msg` varchar(300) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `icono` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'bi-box',
  `imagen` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `enlace` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `orden` int DEFAULT '0',
  `activo` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla aitanas_fablab.web_servicios: ~3 rows (aproximadamente)
INSERT INTO `web_servicios` (`id`, `titulo`, `descripcion_corta`, `descripcion_larga`, `precio_desde`, `whatsapp_msg`, `icono`, `imagen`, `enlace`, `orden`, `activo`, `created_at`) VALUES
	(1, 'Fabricación Aditiva', 'syyy', '', NULL, '', 'bi-box-seam', 'srv_1773352440_69b335f884b4f.jpg', '', 0, 1, '2026-03-11 22:09:00'),
	(2, 'Ingeniería & Diseño', 'Diseño CAD parametrizado, optimización topológica y consultoría para preparar prototipos hacia la manufactura en masa.', NULL, NULL, '', 'bi-cpu', '', '/storecategory/ver?id=3', 0, 1, '2026-03-11 22:09:00'),
	(3, 'Maquinado CNC', 'Desbaste y ruteo láser de precisión sobre maderas, acrílicos y metales blandos para piezas de alta tolerancia dimensional.', NULL, NULL, '', 'bi-gear-wide-connected', '', '/storecategory/ver?id=2', 0, 1, '2026-03-11 22:09:00');

-- Volcando estructura para tabla aitanas_fablab.web_slider
CREATE TABLE IF NOT EXISTS `web_slider` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titulo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `imagen_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `enlace` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `texto_boton` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Saber m├ís',
  `orden` int DEFAULT '0',
  `activo` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla aitanas_fablab.web_slider: ~1 rows (aproximadamente)
INSERT INTO `web_slider` (`id`, `titulo`, `descripcion`, `imagen_url`, `enlace`, `texto_boton`, `orden`, `activo`, `created_at`) VALUES
	(3, 'Impresión 3D en Arcilla', 'Exploramos nuevas formas de construir usando arcilla y tecnología digital. Fabricación sostenible desde Tarapoto.', 'https://res.cloudinary.com/dreopqfuv/image/upload/v1773343643/ib4afo6v6t2suxr0edtg.png', '/storecategory/ver?id=1', 'Ver más', 0, 1, '2026-03-12 19:11:51');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
