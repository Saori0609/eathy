-- --------------------------------------------------------
-- Host:                         localhost
-- Versión del servidor:         10.11.19-MariaDB - MariaDB Server
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.22.0.7382
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Volcando estructura para tabla eathy.categoria
CREATE TABLE IF NOT EXISTS `categoria` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) DEFAULT NULL,
  `icon` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla eathy.categoria: ~9 rows (aproximadamente)
REPLACE INTO `categoria` (`id`, `nombre`, `icon`) VALUES
	(11, 'Frutas', NULL),
	(12, 'Verduras', NULL),
	(13, 'Carnes', NULL),
	(14, 'Cereales', NULL),
	(15, 'Lacteos', NULL),
	(16, 'Especias', NULL),
	(17, 'Aderezos', NULL),
	(18, 'Semillas', NULL),
	(19, 'Otro', NULL);

-- Volcando estructura para tabla eathy.categoria-ingredientes
CREATE TABLE IF NOT EXISTS `categoria-ingredientes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `categoria-id` int(11) NOT NULL,
  `ingrediente-id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_categoria-ingredientes_categoria` (`categoria-id`),
  KEY `FK_categoria-ingredientes_ingredientes` (`ingrediente-id`),
  CONSTRAINT `FK_categoria-ingredientes_categoria` FOREIGN KEY (`categoria-id`) REFERENCES `categoria` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `FK_categoria-ingredientes_ingredientes` FOREIGN KEY (`ingrediente-id`) REFERENCES `ingredientes` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=136 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla eathy.categoria-ingredientes: ~135 rows (aproximadamente)
REPLACE INTO `categoria-ingredientes` (`id`, `categoria-id`, `ingrediente-id`) VALUES
	(1, 11, 5),
	(2, 11, 6),
	(3, 11, 7),
	(4, 11, 8),
	(5, 11, 9),
	(6, 11, 10),
	(7, 11, 11),
	(8, 11, 12),
	(9, 11, 13),
	(10, 11, 14),
	(11, 11, 15),
	(12, 11, 16),
	(13, 11, 17),
	(14, 11, 18),
	(15, 11, 19),
	(16, 12, 20),
	(17, 12, 21),
	(18, 12, 22),
	(19, 12, 23),
	(20, 12, 24),
	(21, 12, 25),
	(22, 12, 26),
	(23, 12, 27),
	(24, 12, 28),
	(25, 12, 29),
	(26, 12, 30),
	(27, 12, 31),
	(28, 12, 32),
	(29, 12, 33),
	(30, 12, 34),
	(31, 13, 35),
	(32, 13, 36),
	(33, 13, 37),
	(34, 13, 38),
	(35, 13, 39),
	(36, 13, 40),
	(37, 13, 41),
	(38, 13, 42),
	(39, 13, 43),
	(40, 13, 44),
	(41, 13, 45),
	(42, 13, 46),
	(43, 13, 47),
	(44, 13, 48),
	(45, 13, 49),
	(46, 14, 50),
	(47, 14, 51),
	(48, 14, 52),
	(49, 14, 53),
	(50, 14, 54),
	(51, 14, 55),
	(52, 14, 56),
	(53, 14, 57),
	(54, 14, 58),
	(55, 14, 59),
	(56, 14, 60),
	(57, 14, 61),
	(58, 14, 62),
	(59, 14, 63),
	(60, 14, 64),
	(61, 15, 65),
	(62, 15, 66),
	(63, 15, 67),
	(64, 15, 68),
	(65, 15, 69),
	(66, 15, 70),
	(67, 15, 71),
	(68, 15, 72),
	(69, 15, 73),
	(70, 15, 74),
	(71, 15, 75),
	(72, 15, 76),
	(73, 15, 77),
	(74, 15, 78),
	(75, 15, 79),
	(76, 16, 80),
	(77, 16, 81),
	(78, 16, 82),
	(79, 16, 83),
	(80, 16, 84),
	(81, 16, 85),
	(82, 16, 86),
	(83, 16, 87),
	(84, 16, 88),
	(85, 16, 89),
	(86, 16, 90),
	(87, 16, 91),
	(88, 16, 92),
	(89, 16, 93),
	(90, 16, 94),
	(91, 17, 95),
	(92, 17, 96),
	(93, 17, 97),
	(94, 17, 98),
	(95, 17, 99),
	(96, 17, 100),
	(97, 17, 101),
	(98, 17, 102),
	(99, 17, 103),
	(100, 17, 104),
	(101, 17, 105),
	(102, 17, 106),
	(103, 17, 107),
	(104, 17, 108),
	(105, 17, 109),
	(106, 18, 110),
	(107, 18, 111),
	(108, 18, 112),
	(109, 18, 113),
	(110, 18, 114),
	(111, 18, 115),
	(112, 18, 116),
	(113, 18, 117),
	(114, 18, 118),
	(115, 18, 119),
	(116, 18, 120),
	(117, 18, 121),
	(118, 18, 122),
	(119, 18, 123),
	(120, 18, 124),
	(121, 19, 125),
	(122, 19, 126),
	(123, 19, 127),
	(124, 19, 128),
	(125, 19, 129),
	(126, 19, 130),
	(127, 19, 131),
	(128, 19, 132),
	(129, 19, 133),
	(130, 19, 134),
	(131, 19, 135),
	(132, 19, 136),
	(133, 19, 137),
	(134, 19, 138),
	(135, 19, 139);

-- Volcando estructura para tabla eathy.ingredientes
CREATE TABLE IF NOT EXISTS `ingredientes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id`) USING HASH
) ENGINE=InnoDB AUTO_INCREMENT=140 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla eathy.ingredientes: ~135 rows (aproximadamente)
REPLACE INTO `ingredientes` (`id`, `nombre`) VALUES
	(5, 'Manzana'),
	(6, 'Platano'),
	(7, 'Pera'),
	(8, 'Naranja'),
	(9, 'Fresa'),
	(10, 'Uva'),
	(11, 'Mango'),
	(12, 'Piña'),
	(13, 'Sandia'),
	(14, 'Melon'),
	(15, 'Durazno'),
	(16, 'Kiwi'),
	(17, 'Papaya'),
	(18, 'Limon'),
	(19, 'Cereza'),
	(20, 'Zanahoria'),
	(21, 'Espinaca'),
	(22, 'Brocoli'),
	(23, 'Lechuga'),
	(24, 'Tomate'),
	(25, 'Cebolla'),
	(26, 'Ajo'),
	(27, 'Papa'),
	(28, 'Pepino'),
	(29, 'Pimiento'),
	(30, 'Calabacin'),
	(31, 'Coliflor'),
	(32, 'Apio'),
	(33, 'Champiñon'),
	(34, 'Berenjena'),
	(35, 'Pollo'),
	(36, 'Res'),
	(37, 'Cerdo'),
	(38, 'Pavo'),
	(39, 'Cordero'),
	(40, 'Pato'),
	(41, 'Conejo'),
	(42, 'Ternera'),
	(43, 'Costilla de cerdo'),
	(44, 'Carne molida'),
	(45, 'Pechuga de pollo'),
	(46, 'Lomo de cerdo'),
	(47, 'Chuleta'),
	(48, 'Higado'),
	(49, 'Salchicha'),
	(50, 'Arroz'),
	(51, 'Avena'),
	(52, 'Quinoa'),
	(53, 'Trigo'),
	(54, 'Maiz'),
	(55, 'Cebada'),
	(56, 'Centeno'),
	(57, 'Cuscus'),
	(58, 'Harina de trigo'),
	(59, 'Pasta'),
	(60, 'Pan integral'),
	(61, 'Bulgur'),
	(62, 'Mijo'),
	(63, 'Amaranto'),
	(64, 'Tortillas de maiz'),
	(65, 'Leche'),
	(66, 'Queso'),
	(67, 'Yogur natural'),
	(68, 'Mantequilla'),
	(69, 'Crema'),
	(70, 'Requeson'),
	(71, 'Queso cheddar'),
	(72, 'Queso panela'),
	(73, 'Kefir'),
	(74, 'Leche evaporada'),
	(75, 'Leche condensada'),
	(76, 'Nata'),
	(77, 'Queso parmesano'),
	(78, 'Queso mozzarella'),
	(79, 'Yogur griego'),
	(80, 'Canela'),
	(81, 'Pimienta'),
	(82, 'Comino'),
	(83, 'Paprika'),
	(84, 'Oregano'),
	(85, 'Tomillo'),
	(86, 'Romero'),
	(87, 'Curcuma'),
	(88, 'Jengibre'),
	(89, 'Nuez moscada'),
	(90, 'Clavo'),
	(91, 'Curry'),
	(92, 'Chile en polvo'),
	(93, 'Albahaca'),
	(94, 'Laurel'),
	(95, 'Aceite de oliva'),
	(96, 'Mayonesa'),
	(97, 'Mostaza'),
	(98, 'Vinagre'),
	(99, 'Salsa de soya'),
	(100, 'Ketchup'),
	(101, 'Salsa inglesa'),
	(102, 'Aderezo Cesar'),
	(103, 'Vinagre balsamico'),
	(104, 'Tahini'),
	(105, 'Salsa picante'),
	(106, 'Miel'),
	(107, 'Jugo de limon'),
	(108, 'Pesto'),
	(109, 'Salsa barbecue'),
	(110, 'Chia'),
	(111, 'Linaza'),
	(112, 'Ajonjoli'),
	(113, 'Semillas de girasol'),
	(114, 'Semillas de calabaza'),
	(115, 'Semillas de amapola'),
	(116, 'Semillas de cañamo'),
	(117, 'Sesamo negro'),
	(118, 'Semillas de mostaza'),
	(119, 'Nuez'),
	(120, 'Almendra'),
	(121, 'Pistache'),
	(122, 'Cacahuate'),
	(123, 'Avellana'),
	(124, 'Nuez de la India'),
	(125, 'Cacao'),
	(126, 'Sal'),
	(127, 'Azucar'),
	(128, 'Agua'),
	(129, 'Cafe'),
	(130, 'Vainilla'),
	(131, 'Levadura'),
	(132, 'Bicarbonato'),
	(133, 'Caldo de pollo'),
	(134, 'Gelatina'),
	(135, 'Coco rallado'),
	(136, 'Chocolate oscuro'),
	(137, 'Maicena'),
	(138, 'Tofu'),
	(139, 'Miso');

-- Volcando estructura para tabla eathy.recetas
CREATE TABLE IF NOT EXISTS `recetas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(50) NOT NULL DEFAULT '',
  `author` varchar(50) NOT NULL DEFAULT 'Eathy Devs',
  `rating` decimal(3,1) NOT NULL,
  `content` text NOT NULL DEFAULT '',
  `thumbnail` text NOT NULL DEFAULT '',
  `comment` text NOT NULL DEFAULT '',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla eathy.recetas: ~6 rows (aproximadamente)
REPLACE INTO `recetas` (`id`, `title`, `author`, `rating`, `content`, `thumbnail`, `comment`) VALUES
	(1, 'Receta 1', 'Eathy Devs', 5.0, 'Hola\r\nComo estan amigos', 'https://encrypted-tbn1.gstatic.com/images?q=tbn:ANd9GcRl4RKdvC69ZHq6LWw0ZJ7AuvM3DZI9SIPbzICYntxK19tlsuR4', 'Placeholder'),
	(2, 'Receta 2', 'Eathy Devs', 2.0, 'Primero vamos a kjsdfjfkdsfdshfkjdshfkjhfjhfkjhfdkfjs lorem impsum', 'https://encrypted-tbn1.gstatic.com/images?q=tbn:ANd9GcRl4RKdvC69ZHq6LWw0ZJ7AuvM3DZI9SIPbzICYntxK19tlsuR4', 'Hola amiguitos, en esta receta vamos a hacer unos hot cakes de huevo de dinosaurio. Aqui les va mi super receta asi bien intenta '),
	(3, 'Receta 3', 'Eathy Devs', 3.0, 'Hola', 'https://encrypted-tbn1.gstatic.com/images?q=tbn:ANd9GcRl4RKdvC69ZHq6LWw0ZJ7AuvM3DZI9SIPbzICYntxK19tlsuR4', 'Placeholder'),
	(4, 'Quesadillas de pollo', 'Eathy Devs', 4.5, 'Rellena las tortillas con pollo y queso, y cocinalas hasta que el queso se derrita.', 'https://encrypted-tbn1.gstatic.com/images?q=tbn:ANd9GcRl4RKdvC69ZHq6LWw0ZJ7AuvM3DZI9SIPbzICYntxK19tlsuR4', 'Receta de ejemplo para busquedas por ingredientes.'),
	(5, 'Ensalada de frutas', 'Eathy Devs', 4.7, 'Mezcla manzana y platano con yogur natural para una ensalada fresca.', 'https://encrypted-tbn1.gstatic.com/images?q=tbn:ANd9GcRl4RKdvC69ZHq6LWw0ZJ7AuvM3DZI9SIPbzICYntxK19tlsuR4', 'Receta de ejemplo para busquedas por ingredientes.'),
	(12, 'Hola hola', 'Eathy Devs', 5.0, 'Pasa pasa', '', 'ksdjflsdjfldskfj');

-- Volcando estructura para tabla eathy.recetas-ingredientes
CREATE TABLE IF NOT EXISTS `recetas-ingredientes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `receta-id` int(11) NOT NULL,
  `ingrediente-id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_recetas-ingredientes_ingredientes` (`ingrediente-id`),
  KEY `FK_recetas-ingredientes_recetas` (`receta-id`),
  CONSTRAINT `FK_recetas-ingredientes_ingredientes` FOREIGN KEY (`ingrediente-id`) REFERENCES `ingredientes` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `FK_recetas-ingredientes_recetas` FOREIGN KEY (`receta-id`) REFERENCES `recetas` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla eathy.recetas-ingredientes: ~10 rows (aproximadamente)
REPLACE INTO `recetas-ingredientes` (`id`, `receta-id`, `ingrediente-id`) VALUES
	(9, 4, 35),
	(10, 4, 66),
	(11, 4, 64),
	(12, 5, 5),
	(13, 5, 6),
	(14, 5, 67),
	(15, 12, 128),
	(16, 12, 134),
	(17, 12, 58),
	(18, 12, 107);

-- Volcando estructura para tabla eathy.recetas-reseñas
CREATE TABLE IF NOT EXISTS `recetas-reseñas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `receta-id` int(11) NOT NULL,
  `contenido` text NOT NULL DEFAULT '',
  `rating` decimal(3,1) NOT NULL,
  `nombre` varchar(50) DEFAULT NULL,
  `usuario-id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `FK_recetas-reseñas_recetas` (`receta-id`) USING BTREE,
  KEY `FK_recetas-reseñas_usuarios` (`usuario-id`),
  CONSTRAINT `FK_recetas-reseñas_recetas` FOREIGN KEY (`receta-id`) REFERENCES `recetas` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `FK_recetas-reseñas_usuarios` FOREIGN KEY (`usuario-id`) REFERENCES `usuarios` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla eathy.recetas-reseñas: ~15 rows (aproximadamente)
REPLACE INTO `recetas-reseñas` (`id`, `receta-id`, `contenido`, `rating`, `nombre`, `usuario-id`) VALUES
	(1, 3, 'Rese;a del usuario 3 en receta 3', 5.0, 'Hola', 3),
	(2, 3, 'Rese;a del usuario 3 en receta 3', 5.0, 'Adios', 3),
	(3, 3, 'Rese;a del usuario 3 en receta 3', 5.0, 'Hello', 3),
	(4, 2, 'Rese;a del usuario 2 en receta 2', 5.0, 'Goodbye', 3),
	(5, 3, 'Rese;a del usuario 3 en receta 3', 5.0, 'Bonjour', 3),
	(6, 1, 'Rese;a del usuario 4 en receta 1', 5.0, 'Ciao', 2),
	(7, 2, 'Rese;a del usuario 2 en receta 2', 5.0, 'Ni hao', 2),
	(8, 2, 'Rese;a del usuario 2 en receta 2', 5.0, 'Alo', 2),
	(9, 2, 'Rese;a del usuario 2 en receta 2', 5.0, 'Gutenmorgen', 2),
	(10, 2, 'Rese;a del usuario 2 en receta 2', 5.0, 'Gutentag', 2),
	(11, 2, 'Rese;a del usuario 2 en receta 2', 5.0, 'Nose', 4),
	(12, 2, 'Rese;a del usuario 2 en receta 2', 5.0, 'JASKJODFSFJSD', 4),
	(13, 2, 'Rese;a del usuario 2 en receta 2', 5.0, 'ksdjidfokfjsdklf', 4),
	(14, 2, '123123123', 2.0, '123', 4),
	(15, 2, '123', 5.0, 'Hola amigos', 4),
	(16, 5, 'pasa', 4.0, 'hola', 5);

-- Volcando estructura para tabla eathy.usuarios
CREATE TABLE IF NOT EXISTS `usuarios` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(99) NOT NULL,
  `password` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla eathy.usuarios: ~6 rows (aproximadamente)
REPLACE INTO `usuarios` (`id`, `email`, `password`) VALUES
	(2, 'admin@eathy.com', '123'),
	(3, 'davidreyes@gmail.com', '1234567890'),
	(4, 'vicencioavril@hotmail.com', '1234567890'),
	(5, 'holaholapasapasa@gmail.com', '12345678'),
	(6, 'torretorreavionavion@gmail.com', 'torretorreavionavion'),
	(7, 'holaholapasapasa@gmail.codfvm', '12345678');

-- Volcando estructura para tabla eathy.usuarios-favoritos
CREATE TABLE IF NOT EXISTS `usuarios-favoritos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `usuario-id` int(11) DEFAULT NULL,
  `receta-id` int(11) DEFAULT NULL,
  `date-added` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `FK_usuarios-favoritos_usuarios` (`usuario-id`),
  KEY `FK_usuarios-favoritos_recetas` (`receta-id`),
  CONSTRAINT `FK_usuarios-favoritos_recetas` FOREIGN KEY (`receta-id`) REFERENCES `recetas` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  CONSTRAINT `FK_usuarios-favoritos_usuarios` FOREIGN KEY (`usuario-id`) REFERENCES `usuarios` (`id`) ON DELETE NO ACTION ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Volcando datos para la tabla eathy.usuarios-favoritos: ~2 rows (aproximadamente)
REPLACE INTO `usuarios-favoritos` (`id`, `usuario-id`, `receta-id`, `date-added`) VALUES
	(17, 2, 3, '2026-12-09 03:14:15'),
	(24, 2, 2, '2026-12-10 09:51:33'),
	(26, 2, 4, '2026-12-10 14:28:45');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
