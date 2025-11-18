-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 22-07-2025 a las 09:34:14
-- Versión del servidor: 10.11.10-MariaDB
-- Versión de PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `u874534514_Tienda`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carritodecompras`
--

CREATE TABLE `carritodecompras` (
  `CarritoID` int(11) NOT NULL,
  `UsuarioID` int(11) DEFAULT NULL,
  `ProductoID` int(11) DEFAULT NULL,
  `Cantidad` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `carritodecompras`
--

INSERT INTO `carritodecompras` (`CarritoID`, `UsuarioID`, `ProductoID`, `Cantidad`) VALUES
(1, 7, 3, 1),
(2, 7, 1, 1),
(3, 7, 5, 1),
(4, 7, 2, 1),
(6, 7, 20, 1),
(7, 7, 4, 1),
(8, 7, 7, 1),
(17, 12, 11, 1),
(18, 12, 12, 1),
(19, 12, 1, 1),
(20, 12, 13, 1),
(21, 12, 60, 1),
(22, 12, 62, 1),
(23, 12, 5, 1),
(24, 12, 57, 1),
(25, 12, 25, 1),
(26, 12, 4, 1),
(27, 12, 7, 1),
(28, 12, 10, 1),
(29, 12, 9, 1),
(30, 12, 6, 1),
(31, 12, 19, 1),
(32, 12, 20, 1),
(33, 12, 3, 1),
(34, 12, 8, 1),
(35, 12, 56, 1),
(36, 12, 46, 1),
(121, 46, 3, 8),
(166, 49, 58, 14),
(167, 50, 26, 10),
(169, 52, 49, 9),
(170, 52, 2, 5),
(172, 53, 1, 1),
(173, 53, 2, 1),
(176, 55, 1, -15),
(181, 60, 2, 1),
(182, 60, 1, 1),
(183, 62, 1, -9),
(184, 60, 8, 2),
(185, 61, 7, 1),
(186, 63, 1, 2),
(187, 64, 1, 2),
(192, 57, 1, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detallesdepedido`
--

CREATE TABLE `detallesdepedido` (
  `DetalleID` int(11) NOT NULL,
  `PedidoID` int(11) DEFAULT NULL,
  `ProductoID` int(11) DEFAULT NULL,
  `Cantidad` int(11) DEFAULT NULL,
  `PrecioUnitario` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `detallesdepedido`
--

INSERT INTO `detallesdepedido` (`DetalleID`, `PedidoID`, `ProductoID`, `Cantidad`, `PrecioUnitario`) VALUES
(1, 1, 1, 1, 1859.76),
(2, 1, 20, 1, 1151.00),
(3, 3, 4, 1, 798.00),
(4, 4, 3, 1, 1797.00),
(5, 4, 5, 1, 799.00),
(6, 4, 1, 1, 1859.76),
(7, 5, 1, 1, 1859.76),
(8, 5, 2, 1, 594.00),
(9, 6, 6, 1, 1439.00),
(10, 6, 8, 1, 1214.00),
(11, 7, 3, 1, 1797.00),
(12, 8, 2, 1, 594.00),
(13, 8, 5, 1, 799.00),
(14, 9, 2, 1, 594.00),
(15, 9, 3, 1, 1797.00),
(16, 10, 10, 1, 1698.99),
(17, 10, 7, 1, 1.00),
(18, 11, 33, 3, 409.00),
(19, 11, 4, 2, 798.00),
(20, 12, 1, 2, 1859.76),
(21, 12, 2, 1, 594.00),
(22, 13, 2, 2, 594.00),
(23, 13, 3, 4, 1797.00),
(24, 14, 3, 1, 1797.00),
(25, 15, 2, 28, 594.00),
(26, 15, 3, 1, 1797.00),
(27, 15, 4, 37, 798.00),
(28, 15, 11, 1, 1709.10),
(29, 15, 1, 1, 1859.76),
(30, 16, 4, 7, 798.00),
(31, 16, 3, 14, 1797.00),
(32, 17, 2, 4, 594.00),
(33, 18, 4, 1, 798.00),
(34, 19, 3, 1, 1797.00),
(35, 20, 3, 6, 1797.00),
(36, 21, 3, 65, 1797.00),
(37, 22, 3, 1, 1797.00),
(38, 23, 5, 3, 799.00),
(39, 23, 4, 1, 798.00),
(40, 24, 5, 2, 799.00),
(41, 25, 69, 103, 123.00),
(42, 26, 3, 3, 1797.00),
(43, 27, 2, 1, 594.00),
(44, 28, 2, 1, 594.00),
(45, 28, 3, 1, 1797.00),
(46, 29, 4, 7, 798.00),
(47, 29, 5, 10, 799.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `PedidoID` int(11) NOT NULL,
  `UsuarioID` int(11) DEFAULT NULL,
  `FechaPedido` datetime DEFAULT current_timestamp(),
  `Estado` varchar(50) DEFAULT NULL,
  `Total` decimal(10,2) DEFAULT NULL,
  `DireccionEnvio` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`PedidoID`, `UsuarioID`, `FechaPedido`, `Estado`, `Total`, `DireccionEnvio`) VALUES
(1, 10, '2024-11-27 01:55:55', 'Pendiente', 3010.76, 'Local'),
(3, 12, '2024-11-28 23:28:26', 'Entregado', 798.00, ' -  - '),
(4, 12, '2024-11-28 23:30:29', 'Pendiente', 4455.76, ' -  - '),
(5, 10, '2024-12-02 17:33:47', 'Entregado', 2453.76, 'Local'),
(6, 10, '2025-03-19 19:29:52', 'Pendiente', 2653.00, 'Local'),
(7, 44, '2025-03-20 01:43:27', 'Pendiente', 1797.00, ' -  - '),
(8, 10, '2025-03-20 08:34:09', 'Pendiente', 1393.00, 'Local'),
(9, 10, '2025-03-20 08:55:30', 'Pendiente', 2391.00, 'Local'),
(10, 10, '2025-03-20 09:02:30', 'Pendiente', 1699.99, 'Local'),
(11, 10, '2025-03-22 00:32:36', 'Pendiente', 2823.00, 'Local'),
(12, 46, '2025-03-23 09:00:27', 'Pendiente', 4313.52, ' -  - '),
(13, 48, '2025-03-23 09:49:29', 'Pendiente', 8376.00, 'jose maderos'),
(14, 48, '2025-03-23 09:54:48', 'Pendiente', 1797.00, 'jose maderos'),
(15, 10, '2025-03-24 01:59:18', 'Pendiente', 51523.86, 'Local'),
(16, 10, '2025-03-24 22:14:29', 'Pendiente', 30744.00, 'Local'),
(17, 10, '2025-03-25 06:04:33', 'Pendiente', 2376.00, 'Local'),
(18, 45, '2025-03-25 22:32:26', 'Pendiente', 798.00, ' -  - '),
(19, 10, '2025-03-25 22:37:39', 'Enviado', 1797.00, 'Local'),
(20, 45, '2025-03-25 23:22:31', 'Pendiente', 10782.00, '24010 - San Francisco de Campeche - av gobernadores'),
(21, 51, '2025-03-31 23:34:09', 'Pendiente', 116805.00, ' -  - '),
(22, 53, '2025-04-01 17:57:52', 'Pendiente', 1797.00, ' -  - '),
(23, 10, '2025-04-01 23:19:50', 'Pendiente', 3195.00, '12345 - teamo - Local'),
(24, 58, '2025-04-01 23:52:56', 'Pendiente', 1598.00, ' -  - '),
(25, 59, '2025-04-01 23:54:54', 'Pendiente', 12669.00, ' -  - '),
(26, 65, '2025-05-16 20:19:01', 'Pendiente', 5391.00, ' -  - '),
(27, 66, '2025-05-16 21:22:50', 'Pendiente', 594.00, ' -  - '),
(28, 66, '2025-05-16 22:05:44', 'Pendiente', 2391.00, ' -  - '),
(29, 10, '2025-07-18 09:53:31', 'Pendiente', 13576.00, '12345 - teamo - Local');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `ProductoID` int(11) NOT NULL,
  `Nombre` varchar(100) DEFAULT NULL,
  `Descripcion` varchar(200) DEFAULT NULL,
  `Precio` decimal(10,2) DEFAULT NULL,
  `Stock` int(11) DEFAULT NULL,
  `ImagenURL` varchar(200) DEFAULT NULL,
  `Categoria` varchar(50) DEFAULT NULL,
  `QR_URL` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`ProductoID`, `Nombre`, `Descripcion`, `Precio`, `Stock`, `ImagenURL`, `Categoria`, `QR_URL`) VALUES
(1, 'Easysmx X15 Pc Controller - Enhanced Wireless Bluetooth', 'Producto IMPORTADO\r\nContenido:\r\nEasySMX X15 PC Controller - Enhanced Wireless Bluetooth Controller with Hall Joysticks/Hall Triggers/RGB Lighting - No Stick Drift, No Dead Zone - Work for Windows', 1859.76, 10, 'img_bd/ControlEasysmx.webp', 'CONTROLES', NULL),
(2, 'Easysmx 9110 Control Inalámbrico Joystick Para Pc Windows', 'Descripción\n\n1. Gran compatibilidad: el controlador de juego inalámbrico funciona con PC,Nintendo Switch y PS3, Android, Vista, Steam, Steam Deck. Atención: para los dispositivos Android, debe Andro', 594.00, 10, 'img_bd/ControlEasysmx9110.webp', 'CONTROLES', NULL),
(3, 'Control Inalámbrico Xbox Series S/x/one Ghost Cipher Blanco', 'Descubre misterios con el Control inalámbrico Xbox: Edición especial Ghost Cipher, con un diseño transparente, un interior plateado, detalles metálicos y mucho más. Mira a través de la carcasa superio', 1797.00, 10, 'img_bd/ControlXboxGhost.webp', 'CONTROLES', 'https://g4g.fun/Modelos3D/xbox_controller.glb'),
(4, 'Control Para Xbox One Alambrico Serie Xs Solo Por Usb.', 'Acerca de este artículo\nCon licencia oficial para Xbox\nDos motores de vibración\nConector de auriculares estéreo de 3,5 mm\nCable USB extraíble de 3 metros (10 pies)\n\nPowerA es una marca líder rec', 798.00, 10, 'img_bd/ControlXbox.jpg', 'CONTROLES', NULL),
(5, 'Control ACCO Brands PowerA Enhanced Wired Controller for Xbox One black', 'PowerA es una marca líder reconocida por la venta de accesorios para videojuegos, productos accesibles y bien diseñados. Caracterizada por una fuerte pasión hacia los juegos, tiene la misión de brinda', 799.00, 10, 'img_bd/ControlAccoBlack.webp', 'CONTROLES', NULL),
(6, 'Call of Duty: Black Ops 6 - PS5 - PlayStation 5 - Cross Gen Bundle Edition Edition', 'Desarrollado por Treyarch y Raven, Call of Duty: Black Ops 6 es un thriller de acción y espionaje ambientado a principios de la década de los 90, un período de transición e inestabilidad política, mar', 1439.00, 10, 'img_bd/VideojuegoCOD.jpg', 'VIDEOJUEGOS', NULL),
(7, 'Super Mario Party™ Jamboree con 3 meses de Nintendo Switch Online.', 'Únete a la más reciente entrega de Mario Party, toda una fiesta de siete tableros y más de 110 minijuegos Desde una carrera en un carrusel hasta jugar minigolf con los controles por movimiento, esta f', 1.00, 10, 'img_bd/VideojuegoJamboree.jpg', 'VIDEOJUEGOS', NULL),
(8, 'Silent Hill 2 para PlayStation 5 (PS5)', 'Adopta el papel de James Sunderland y adéntrate en el pueblo casi desértico de Silent Hill en este esperado remake del clásico de 2001. Atraído a este misterioso lugar por una carta de su esposa, fall', 1214.00, 10, 'img_bd/VideojuegoSilentHill2.jpg', 'VIDEOJUEGOS', NULL),
(9, 'EA SPORTS FC 25 - PS5', 'EA SPORTS FC™ 25 te ofrece más formas de ganar para el club. Forma equipo con amistades en tus modos favoritos con el nuevo Rush 5 vs. 5 y lidera a tu club hacia la victoria gracias a FC IQ, que te of', 959.40, 10, 'img_bd/VideojuegoFC25.jpg', 'VIDEOJUEGOS', NULL),
(10, 'Dragon Ball: Sparking! ZERO (PS5)', 'DRAGON BALL: Sparking! ZERO lleva a un nuevo nivel el legendario estilo de juego de la serie Budokai Tenkaichi. Aprende a dominar a diversos personajes jugables, cada uno con sus habilidades, transfor', 1698.99, 10, 'img_bd/VideojuegoDragonBall.jpg', 'VIDEOJUEGOS', NULL),
(11, 'Alan Wake II Deluxe Edition - Playstation 5', 'Una serie de asesinatos rituales amenaza Bright Falls, una pequeña comunidad rodeada por la naturaleza en la costa noroeste del Pacífico. Saga Anderson, una agente del FBI veterana con fama de resolve', 1709.10, 10, 'img_bd/VideojuegoAlanWake2.jpg', 'VIDEOJUEGOS', NULL),
(12, 'Horizon Zero Dawn Complete Edition PlayStation HITS (PS4)', 'Horizon Zero Dawn an exhilarating new action role playing game exclusively for the PlayStation 4 system, developed by the award winning Guerrilla Games, creators of PlayStation\'s venerated Killzone fr', 740.14, 10, 'img_bd/VideojuegoHorizonZero.jpg', 'VIDEOJUEGOS', NULL),
(13, 'Super Mario Bros. Wonder para Nintendo Switch', 'Encuentra maravillas en la siguiente evolución de las aventuras de Mario El estilo de juego clásico de desplazamiento lateral de los juegos de Mario será toda una locura con la adición de la Flor Mara', 890.00, 10, 'img_bd/VideojuegoMarioWonder.jpg', 'VIDEOJUEGOS', NULL),
(14, 'Mario Kart 8 Deluxe - Standard Edition - Nintendo Switch', 'Gracias a Nintendo Switch, los aficionados pueden disfrutar de la versión definitiva de Mario Kart 8 donde quieran y cuando quieran, incluso en partidas multijugador local para hasta ocho pilotos. Los', 910.00, 10, 'img_bd/VideojuegoMarioKart8.jpg', 'VIDEOJUEGOS', NULL),
(15, 'The Legend of Zelda: Tears of the Kingdom - Nintendo Switch.', 'Una épica aventura a través de la superficie y los cielos de Hyrule te espera en el juego The Legend of Zelda™: Tears of the Kingdom para la consola Nintendo Switch™. Esta aventura será tuya para expe', 999.52, 10, 'img_bd/VideojuegoZelda.jpg', 'VIDEOJUEGOS', NULL),
(16, 'Resident Evil 4 para PS5 - Resident Evil Edition.', 'Resident Evil 4 se une a Leon S. Kennedy seis años después de sus infernales experiencias en el desastre biológico de Raccoon City. Su determinación inigualable hizo que lo reclutaran como agente que ', 1189.00, 10, 'img_bd/VideojuegoRE4.jpg', 'VIDEOJUEGOS', NULL),
(17, 'Super Smash Bros. Ultimate - Standard Edition - Nintendo Switch.', 'Luchadores y mundos de juego legendarios chocan en el enfrentamiento definitivo: ¡una nueva entrada en la serie Super Smash Bros. para el sistema Nintendo Switch ! Nuevos luchadores, como Inkling de l', 872.24, 10, 'img_bd/VideojuegoSmashU.jpg', 'VIDEOJUEGOS', NULL),
(18, 'LEGO Star Wars: La Saga Skywalker - Nintendo Switch - Standard Edition.', 'La galaxia es tuya en LEGO Star Wars: The Skywalker Saga. En este nuevo juego para consolas, los jugadores podrán vivir momentos memorables y acción sin parar de las nueve películas de la saga de Skyw', 799.00, 10, 'img_bd/VideojuegoLegoSW.jpg', 'VIDEOJUEGOS', NULL),
(19, 'Trinity Trigger - Standalone Edition - Nintendo Switch', 'Step into the world of Trinity Trigger, an all-new action role-playing game combining the look and feel of iconic RPGs of the ‘90s with a modern emphasis on fast-paced, customizable combat. As Cyan, a', 570.07, 10, 'img_bd/VideojuegosTrinityTrigger.jpg', 'VIDEOJUEGOS', NULL),
(20, 'Control Inalámbrico Xbox– Pulse Red - Standard Edition', 'Experience the modernized design of the Xbox Wireless Controller in Pulse Red, featuring sculpted surfaces and refined geometry for enhanced comfort during gameplay with battery usage up to 40hours.St', 1151.00, 10, 'img_bd/ControlXboxRed.jpg', 'CONTROLES', NULL),
(25, 'Xbox Consola Series S digital de 512 GB - Robot White - Nacional Edition', 'Experimenta la velocidad y el rendimiento de una consola totalmente digital de próxima generación a un precio accesible. Empieza con una biblioteca instantánea de más de 100 juegos de alta calidad, in', 6550.00, 10, 'img_bd/ConsolaXboxS.jpg', 'CONSOLAS', NULL),
(26, 'Xbox Series X 1TB Consola - Versión Internacional', 'Este producto es de alta calidad y fácil de usar para todos.Este producto ofrece un gran entretenimiento para sus usuarios.', 11474.00, 10, 'img_bd/ConsolaXboxX.jpg', 'CONSOLAS', NULL),
(27, 'Nintendo Consola Switch Neon 32GB Version 1.1 - Standard Edition Importado', 'Este producto es de gran calidad y este producto puede ser un buen entretenimiento para todos. También puede ser un gran regalo para sus seres queridos.', 5199.00, 10, 'img_bd/ConsolaSwitch.jpg', 'CONSOLAS', NULL),
(28, 'PlayStation®5 (Modelo Slim) - Pack con 2 Juegos - Digital', 'Explora dos increíbles títulos de PlayStation con el paquete consola PlayStation 5: Ratchet & Clank: Rift Apart y Returnal. Experimente una carga ultrarrápida con un SSD de velocidad ultra alta, una i', 7622.27, 10, 'img_bd/ConsolaPS5.jpg', 'CONSOLAS', NULL),
(29, 'Consola PlayStation 5 Pro Slim 2 TB\r\n', 'Superresolución espectral PlayStation (PSSR)\r\nObtén una claridad de imagen supernítida en tu TV 4K gracias a la resolución mejorada con IA para jugar en ultraalta definición con un nivel de detalle as', 19299.00, 5, 'img_bd/ConsolaPS5Pro.webp', 'CONSOLAS', NULL),
(30, 'Call of Duty: Vanguard - Standard Edition - Xbox One\r\n', 'Este es un combate de la Segunda Guerra Mundial como nunca antes. Sea testigo de los orígenes de las Fuerzas Especiales mientras desempeña un papel fundamental y cambia la faz de la historia, formando', 549.00, 5, 'img_bd/VideojuegoCODVanguard.jpg', 'VIDEOJUEGOS', NULL),
(31, 'Halo Infinite - Xbox Series X & Xbox One', 'Cuando toda esperanza se pierde y el destino de la humanidad cuelga en el equilibrio, el Jefe Maestro está listo para enfrentar al enemigo más despiadado que haya enfrentado. La legendaria serie Halo ', 649.00, 4, 'img_bd/VideojuegoHaloInfinite.jpg', 'VIDEOJUEGOS', NULL),
(32, 'TF2 – Parent - Xbox One Standard Edition', 'Plataforma :Xbox One |  Edición:Standard Product Description Pilot and Titan unite as never before in Respawn Entertainment’s highly anticipated Titanfall 2. Experience a single player campaign that e', 275.00, 4, 'img_bd/VideojuegoTitanfall2.jpg', 'VIDEOJUEGOS', NULL),
(33, 'Gears 5 – Xbox One', 'GEARS 5', 409.00, 2, 'img_bd/VideojuegoGears5.jpg', 'VIDEOJUEGOS', NULL),
(34, 'Cuphead para Nintendo Switch', 'Cuphead es un juego de acción clásico estilo \"dispara y corre\" que se centra en combates contra el jefe. Inspirado en los dibujos animados de los años 30, los aspectos visual y sonoro están diseñados ', 664.00, 5, 'img_bd/VideojuegoCuphead.jpg', 'VIDEOJUEGOS', NULL),
(35, 'Hollow Knight (Nintendo Switch)', 'Aventúrate en un hermoso mundo arruinado de insectos y héroes. Debajo de la ciudad de Dirtmouth se desvanece un antiguo reino olvidado. Muchos están dibujados debajo de la superficie buscando riquezas', 399.00, 4, 'img_bd/VideojuegoHollow.jpg', 'VIDEOJUEGOS', NULL),
(36, 'Kirby and the Forgotten Land - Standard Edition - Nintendo Switch', 'Únete a Kirby en una travesía inolvidable a través de un misterioso mundo en esta encantadora aventura de plataformas en 3D. Toma control de la bola rosada conocida como Kirby y muévete con libertad e', 799.00, 5, 'img_bd/VideojuegoKirby.jpg', 'VIDEOJUEGOS', NULL),
(37, 'Luigi\'s Mansion 3 - Standard Edition - Nintendo Switch', 'Las vacaciones de ensueño de Luigi se convierten en una pesadilla fantasmal! Después de recibir una invitación a un hotel de lujo, Luigi se embarca en unas vacaciones de ensueño en compañía de Mario y', 799.00, 5, 'img_bd/VideojuegoLuigi.jpg', 'VIDEOJUEGOS', NULL),
(38, 'Resident Evil Triple Pack Nintendo Switch - Standard Edition - Nintendo Switch', '¡Juega tres de los juegos más llenos de acción del universo Resident Evil con Resident Evil 4, Resident Evil 5 y Resident Evil 6 disponibles juntos en el paquete triple Resident Evil en Nintendo Switc', 927.00, 5, 'img_bd/VideojuegoRETriple.jpg', 'VIDEOJUEGOS', NULL),
(39, 'Metroid Prime Remastered - Nintendo Switch', 'Colócate detrás del visor de la cazarrecompensas intergaláctica Samus Aran en esta aclamada aventura con perspectiva de primera persona Ponte las botas de Samus Aran mientras navegas por los sinuosos ', 928.00, 4, 'img_bd/VideojuegoMetroidP.jpg', 'VIDEOJUEGOS', NULL),
(40, 'Resident Evil Village Gold Nla', 'Resident Evil Village Gold Nla', 597.00, 4, 'img_bd/VideojuegoREVillage.jpg', 'VIDEOJUEGOS', NULL),
(41, 'Terminator: Resistance Enhanced PS5', 'Terminator: Resistance Enhanced PS5', 609.00, 4, 'img_bd/VideojuegoTerminator.jpg', 'VIDEOJUEGOS', NULL),
(42, 'Metal Gear Solid: Master Collection Vol. 1 - PlayStation 5', 'Metal Gear Solid: Master Collection Vol. 1 - PlayStation 5', 799.00, 2, 'img_bd/VideojuegoMetalGear1.jpg', 'VIDEOJUEGOS', NULL),
(43, 'ASSASSIN\'S CREED MIRAGE - STANDARD EDITION, PLAYSTATION 5', 'ASSASSIN\'S CREED MIRAGE - STANDARD EDITION, PLAYSTATION 5', 549.00, 4, 'img_bd/VideojuegoACMirage.jpg', 'VIDEOJUEGOS', NULL),
(44, 'Black Myth Wukong PS5', 'Black Myth Wukong PS5', 1699.00, 4, 'img_bd/VideojuegoWukong.jpg', 'VIDEOJUEGOS', NULL),
(45, 'The Plucky Squire - PlayStation 5', 'The Plucky Squire - PlayStation 5', 899.00, 4, 'img_bd/VideojuegosPlucky.jpg', 'VIDEOJUEGOS', NULL),
(46, 'OIVO - Cargador PS5, Cargador para Control PS5,Cargador Dualsense PS5 con Adaptador AC Rápido para P', 'OIVO - Cargador PS5, Cargador para Control PS5,Cargador Dualsense PS5 con Adaptador AC Rápido para Playstation 5,Estación de Carga PS5 con Base Antideslizante e Indicadores LED', 469.00, 4, 'img_bd/AccesorioCargadorPS5.jpg', 'ACCESORIOS', NULL),
(47, 'Estación de Carga Nacon Bigben para Playstation PS5 y PS5 Slim', 'Estación de Carga Nacon Bigben para Playstation PS5 y PS5 Slim', 499.99, 4, 'img_bd/AccesorioEstacionCargaNacon.jpg', 'ACCESORIOS', NULL),
(48, 'TicEaik 2 Piezas Mica Compatible PlayStation Portal, 8 Pulgadas, Mica Protector de Pantalla de Vidri', 'TicEaik 2 Piezas Mica Compatible PlayStation Portal, 8 Pulgadas, Mica Protector de Pantalla de Vidrio Templado, con Kit de Fácil Instalación, Transparente Ultra HD, Anti-Arañazos,Antihuellas, Sin Burb', 189.00, 10, 'img_bd/AccesorioMicaPS.jpg', 'ACCESORIOS', NULL),
(49, 'Base Enfriadora y Recarga control Compatible Xbox Series S incluye 2 baterías recargables', 'Base Enfriadora y Recarga control Compatible Xbox Series S incluye 2 baterías recargables', 529.00, 5, 'img_bd/AccesorioBaseXboxS.jpg', 'ACCESORIOS', NULL),
(50, 'Maidea - Tapones antipolvo para Xbox Series S, 7 piezas de silicona para polvo y 4 piezas de malla d', 'Maidea - Tapones antipolvo para Xbox Series S, 7 piezas de silicona para polvo y 4 piezas de malla de PVC, USB, HDMI, LAN, interfaz de driver de CD, cubierta antipolvo, enchufe a prueba de polvo', 189.00, 10, 'img_bd/AccesorioTaponesXboxS.jpg', 'ACCESORIOS', NULL),
(51, 'JDGPOKOO Soporte de Pared con Ventilador para Xbox Serie X, Kit de Soporte de Pared 4 en 1 para Xbox', 'JDGPOKOO Soporte de Pared con Ventilador para Xbox Serie X, Kit de Soporte de Pared 4 en 1 para Xbox Serie X, Ventilador de 3 Velocidades de Bajo Ruido con Tira de Luz RGB e Interruptor Táctil, 3 USB', 798.00, 5, 'img_bd/AccesoriosSoporteXboxX.jpg', 'ACCESORIOS', NULL),
(52, 'Dust Cover para Xbox Series X, LSHSXPX Kit de Protección Contra El Polvo para Xbox Series X, Accesor', 'Dust Cover para Xbox Series X, LSHSXPX Kit de Protección Contra El Polvo para Xbox Series X, Accesorios Xbox Series X con 8 Tapones de Silicona y 4 Mallas de PVC', 199.00, 10, 'img_bd/AccesorioProteccionXboxX.jpg', 'ACCESORIOS', NULL),
(53, 'VOICEPTT Estuche Kit de Accesorios Nintendo Switch OLED 21 en 1, Funda de Viaje, 2 Protector de Pant', 'VOICEPTT Estuche Kit de Accesorios Nintendo Switch OLED 21 en 1, Funda de Viaje, 2 Protector de Pantalla Vidrio, Carcasa Transparente, Joy-con Pulgar Grips, 8 Tapas para Joystick, Cable USB, Caja de t', 299.00, 5, 'img_bd/AccesorioEstucheSwitch.jpg', 'ACCESORIOS', NULL),
(54, '25 en 1 Kit de Funda para Nintendo Switch OLED, Accesorios para Nintendo Switch OLED, 6 fundas para ', '25 en 1 Kit de Funda para Nintendo Switch OLED, Accesorios para Nintendo Switch OLED, 6 fundas para agarre de pulgar, 6 fundas para Joy-Con, 1 caja para tarjeta de juego, un soporte, un cable de datos', 269.00, 4, 'img_bd/AccesorioFundaSwitch.jpg', 'ACCESORIOS', NULL),
(55, 'Funda para Nintendo Switch OLED Portátil, Estuche de Transporte para Nintendo Switch, Protector Case', 'Funda para Nintendo Switch OLED Portátil, Estuche de Transporte para Nintendo Switch, Protector Case Nintendo Switch Accesorios Impermeable, Compartimentos para Cartuchos, Cables, Joy-Con Rojo', 299.00, 4, 'img_bd/AccesorioFundaRojaSwitch.jpg', 'ACCESORIOS', NULL),
(56, 'MOYAC Protector Transparente para Nintendo (Versión OLED)', 'MOYAC Protector Transparente para Nintendo (Versión OLED), Ligero, Cómodo de Sostener, Resistente al Desgaste, Amortiguador, Resistente a los Arañazos', 239.00, 5, 'img_bd/AccesorioProtectorSwitch.jpg', 'ACCESORIOS', NULL),
(57, 'Control inalámbrico DualSense - Fortnite Edición Limitada', 'Control inalámbrico DualSense - Fortnite Edición Limitada', 1999.00, 4, 'img_bd/ControlPSFortnite.jpg', 'CONTROLES', NULL),
(58, 'Control inalámbrico DualSense® – Chroma Indigo', 'Control inalámbrico DualSense® – Chroma Indigo', 4.00, 1799, 'img_bd/ControlPS5Indigo.jpg', 'CONTROLES', NULL),
(59, 'Control inalámbrico DualSense® – Chroma Pearl', 'Control inalámbrico DualSense® – Chroma Pearl', 1799.00, 4, 'img_bd/ControlPS5Pearl.jpg', 'CONTROLES', NULL),
(60, 'Nintendo Switch Pro Controller - The Legend of Zelda: Tears of the Kingdom Edition (Importado de Nin', 'Nintendo Switch Pro Controller - The Legend of Zelda: Tears of the Kingdom Edition (Importado de Nintendo Japón)', 1344.00, 4, 'img_bd/ControlSwitchZelda.jpg', 'CONTROLES', NULL),
(61, 'Control Switch Inalambrico Compatible con Switch/OLED/Lite, FUNLAB Pro Controller Switch Inalámbrico', 'Control Switch Inalambrico Compatible con Switch/OLED/Lite, FUNLAB Pro Controller Switch Inalámbrico, Firefly Mando Switch Bluetooth con 7 LED Colores/Botones Traseros/NFC/Control de Movimiento- Negro', 899.00, 4, 'img_bd/ControlSwitchFUNLAB.jpg', 'CONTROLES', NULL),
(62, 'Control Switch Inalambrico Compatible con Switch/OLED/Lite, FUNLAB Pro Controller Switch Inalámbrico', 'Control Switch Inalambrico Compatible con Switch/OLED/Lite, FUNLAB Pro Controller Switch Inalámbrico, Firefly Mando Switch Bluetooth con 7 LED Colores/Botones Traseros/Turbo/Control de Movimiento - Ma', 799.00, 4, 'img_bd/ControlSwitchFirefly.jpg', 'CONTROLES', NULL),
(64, 'Xbox One S 2TB Gears Of War Rojo (Sin Juego), Sin Caja MXN 6,700.00', 'Descripción del Producto\r\nUn 40 % más pequeña. 2TB de almacenamiento. Alimentación interna.\r\nDisfruta de la mejor selección de juegos, incluidos los clásicos de Xbox 360, en una consola un 40 % más pe', 6001.00, NULL, 'img_bd/consola-xbox-one-s-2tb-gears-of-war-4-limited-edition.jpg', 'VIDEOJUEGOS', NULL),
(66, 'One X Scorpio Edition ', 'Un producto de la mas alta calidad. Disfruta de la nueva One X Scorpion Editión.\r\n¡¡Stock Limitado!!.', 8999.78, NULL, 'img_bd/scorpion.webp', 'CONSOLAS', NULL),
(67, 'Minecraft Launcher', 'Disfruta de minecraft que su diversidad de mods y servidores', 231.00, NULL, 'img_bd/minecraft.avif', 'VIDEOJUEGOS', NULL),
(68, 'New Super Mario Bros U Deluxe - Nintendo Switch ', 'Unete a la aventura jugando el nuevo super marios bros deluxe', 999.00, NULL, 'img_bd/mario.jpg', 'VIDEOJUEGOS', NULL),
(69, 'mario bros wii', 'sdcfvghbjnkm,Hola', 123.00, NULL, 'img_bd/one.png', 'VIDEOJUEGOS', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `reseñas`
--

CREATE TABLE `reseñas` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `reseña` text NOT NULL,
  `fecha` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `reseñas`
--

INSERT INTO `reseñas` (`id`, `nombre`, `email`, `reseña`, `fecha`) VALUES
(1, 'pablo leonel', 'salomon@gmail.com', 'Es cool G4G', '2025-03-24 06:03:05'),
(3, 'rahzeek', 'rhzk@oficial.com', 'G4G es genial!!', '2025-03-24 06:13:32'),
(4, 'Elon Muskejo', 'elonofficial@tecno.com', 'Los mejores productos de latino america', '2025-03-24 06:19:24'),
(5, 'Señor Miyagi', 'karatekid@official.com', 'Game Fol Gamels es tlemendo.', '2025-03-24 22:12:24');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `seguimiento_soporte`
--

CREATE TABLE `seguimiento_soporte` (
  `ID` int(11) NOT NULL,
  `SoporteID` int(11) NOT NULL,
  `Comentario` text NOT NULL,
  `Rol` enum('usuario','admin') NOT NULL,
  `NombreUsuario` varchar(255) NOT NULL,
  `FechaComentario` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `seguimiento_soporte`
--

INSERT INTO `seguimiento_soporte` (`ID`, `SoporteID`, `Comentario`, `Rol`, `NombreUsuario`, `FechaComentario`) VALUES
(51, 9, 'Problemas', 'usuario', 'Pablo', '2025-03-18 19:30:16'),
(52, 9, 'hola en que te puedo ayudar?', 'admin', 'Bryant', '2025-03-18 19:30:49'),
(53, 7, 'gola¡', 'admin', 'Bryant', '2025-03-18 19:38:35'),
(54, 7, 'aaa', 'admin', 'Bryant', '2025-03-18 19:38:38'),
(55, 7, 'aaa', 'admin', 'Bryant', '2025-03-18 19:39:10'),
(56, 7, 'test', 'admin', 'Bryant', '2025-03-18 19:39:15'),
(57, 7, 'hola?', 'admin', 'Bryant', '2025-03-20 09:07:47'),
(58, 10, 'GGGG', 'usuario', '', '2025-03-23 09:00:59'),
(59, 11, 'Ggggttt', 'usuario', '', '2025-03-24 02:01:56'),
(60, 11, 'oda', 'admin', 'Bryant', '2025-03-25 05:59:28'),
(61, 11, 'aa', 'admin', 'Bryant', '2025-03-25 06:01:52'),
(62, 11, 'aa', 'admin', 'Bryant', '2025-03-25 06:02:03'),
(63, 11, 'momento', 'admin', 'Bryant', '2025-03-25 06:02:30'),
(64, 12, 'Tengo problemas al procesar un pago', 'usuario', '', '2025-04-01 23:24:46'),
(65, 13, 'hola 13/05/25', 'usuario', '', '2025-05-14 01:18:08');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `soporte_tecnico`
--

CREATE TABLE `soporte_tecnico` (
  `ID` int(11) NOT NULL,
  `UsuarioID` int(11) NOT NULL,
  `Correo` varchar(100) NOT NULL,
  `TipoConsulta` enum('pedido','pago','envio','devolucion','otro') NOT NULL,
  `Mensaje` text NOT NULL,
  `FechaSolicitud` timestamp NULL DEFAULT current_timestamp(),
  `Estado` enum('pendiente','en proceso','resuelto') DEFAULT 'pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `soporte_tecnico`
--

INSERT INTO `soporte_tecnico` (`ID`, `UsuarioID`, `Correo`, `TipoConsulta`, `Mensaje`, `FechaSolicitud`, `Estado`) VALUES
(1, 13, 'salomon222@gmail.com', 'envio', 'esto es un test', '2025-02-03 02:30:55', 'pendiente'),
(2, 13, 'salomon222@gmail.com', 'pedido', 'ddd', '2025-02-03 02:32:50', 'pendiente'),
(3, 13, 'salomon222@gmail.com', 'devolucion', 'Prueba móvile', '2025-02-03 02:38:07', 'resuelto'),
(4, 13, 'salomon222@gmail.com', 'pago', 'No se procesa mi pago', '2025-02-04 04:06:42', 'pendiente'),
(5, 13, 'salomon222@gmail.com', 'envio', '099877666555', '2025-02-04 04:35:06', 'en proceso'),
(6, 14, 'metate2932@andinews.com', 'pago', 'Pagame 30 dolares o muere', '2025-02-04 04:38:43', 'en proceso'),
(7, 10, 'max1@outlook.com', 'devolucion', 'soy el admin', '2025-02-04 06:14:15', 'resuelto'),
(8, 13, 'salomon222@gmail.com', 'otro', 'HOLA ESTO ES UN TEST', '2025-02-08 01:52:22', 'pendiente'),
(10, 46, 'salomonpablo649@gmail.com', 'pago', 'GGGG', '2025-03-23 09:00:59', 'pendiente'),
(11, 10, 'max1@outlook.com', 'envio', 'Ggggttt', '2025-03-24 02:01:56', 'pendiente'),
(12, 10, 'max1@outlook.com', 'pago', 'Tengo problemas al procesar un pago', '2025-04-01 23:24:46', 'pendiente'),
(13, 10, 'max1@outlook.com', 'otro', 'hola 13/05/25', '2025-05-14 01:18:08', 'pendiente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tarjetas`
--

CREATE TABLE `tarjetas` (
  `TarjetaID` int(11) NOT NULL,
  `UsuarioID` int(11) DEFAULT NULL,
  `NumeroTarjeta` varchar(100) DEFAULT NULL,
  `NombreTitular` varchar(100) DEFAULT NULL,
  `FechaExpiracion` date DEFAULT NULL,
  `CVV` varchar(4) DEFAULT NULL,
  `TipoTarjeta` varchar(50) DEFAULT NULL,
  `FechaRegistro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `tarjetas`
--

INSERT INTO `tarjetas` (`TarjetaID`, `UsuarioID`, `NumeroTarjeta`, `NombreTitular`, `FechaExpiracion`, `CVV`, `TipoTarjeta`, `FechaRegistro`) VALUES
(1, 7, '405012345678', 'Maximiliano Perez', '2025-11-25', '000', 'Debito', '2024-11-22 02:08:02'),
(3, 10, '12345678987658', 'Maxima potencia', '2023-12-31', '000', 'Credito', '2024-11-26 16:43:28'),
(4, 12, '5204165312230091', 'Pedrito Loza', '2030-01-12', '000', 'Debito', '2024-11-29 16:38:52'),
(6, 44, '4915663473130202', 'Rodrigo Alejandro', '2025-03-19', '553', 'Debito', '2025-03-20 01:43:06'),
(7, 46, '5512382417043942', 'Pablo salomon', '2025-03-22', '634', 'Credito', '2025-03-23 09:00:07'),
(8, 48, '5512382417043944', 'Leonel salomone', '2005-03-29', '333', 'Debito', '2025-03-23 09:47:31'),
(9, 45, '1234567890987654321', 'Rodrigo', '2025-02-27', '432', 'Debito', '2025-03-25 22:32:09'),
(10, 51, '11111111111111111111111111', 'juaniyo', '2026-03-19', '113', 'Debito', '2025-03-31 23:32:45'),
(11, 53, '123456789012345678', 'Beto', '2025-04-02', '123', 'Credito', '2025-04-01 17:57:09'),
(12, 58, '1234123412341234', 'Mario', '2025-04-16', '123', 'Credito', '2025-04-01 23:52:35'),
(13, 59, '1234567891234567', 'Sjdisndk', '2025-04-18', '123', 'Debito', '2025-04-01 23:54:35'),
(14, 65, '9811112432312225674', 'beto', '2025-05-14', '122', 'Credito', '2025-05-16 20:18:33'),
(15, 66, '987678567456456456', 'beto', '2025-05-30', '123', 'Credito', '2025-05-16 21:22:34');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `UsuarioID` int(11) NOT NULL,
  `Nombre` varchar(100) NOT NULL,
  `Edad` int(3) NOT NULL,
  `Correo` varchar(100) NOT NULL,
  `Contrasena` varchar(100) NOT NULL,
  `Direccion` varchar(255) DEFAULT NULL,
  `Ciudad` varchar(100) DEFAULT NULL,
  `CodigoPostal` int(5) DEFAULT NULL,
  `Telefono` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`UsuarioID`, `Nombre`, `Edad`, `Correo`, `Contrasena`, `Direccion`, `Ciudad`, `CodigoPostal`, `Telefono`) VALUES
(7, 'Maximiliano', 30, 'maxi@dominio.com', '$2y$10$B5gjVIEIZ0jWnCBL/UlNeOQ0z47DVmc51qzZycruvcZVNDsJkczXq', 'San Francisco', 'Campeche', 24010, '987654321'),
(10, 'Bryant Maximiliano Dzul Péreia', 30, 'max1@outlook.com', '$2y$10$uLBuH30ZV0ChrGCvi6lWs.YeKBTyIPY2a1ZtR21sgeP1qnClGgpAi', 'Local', 'teamo', 12345, '9876543215'),
(12, 'Pochita', 20, 'pochita@outlook.com', '$2y$10$OqRm3JDaXBCJ45MFI7j.m.xYjCXww587s/2HCKjTgHUKMo2pErR3C', 'La Peña', 'Camp', 220022, '9876543212'),
(13, 'master sensei', 19, 'salomon222@gmail.com', '$2y$10$8WsfYatfv3Zx.4odaqEB1OcEdfV/qQk3bkaWMEQcPDevF1KSSKutm', NULL, NULL, NULL, '9876543214'),
(14, 'Don Ramón', 58, 'metate2932@andinews.com', '$2y$10$aH8fS0edeEFKLRNOkqGHfu.1679xujTqmYidQbYvQ0uyxPZWIvgyy', NULL, NULL, NULL, '3449783280'),
(15, 'Beto Pinzon', 20, 'pinzo01@gmail.com', '$2y$10$OJ.bmuZBraBE67rkPmv3luDdsQ5Ab7Av7dhYljabwvRBuLe3.DFqK', NULL, NULL, NULL, '9876544214'),
(17, 'Danna Paola', 21, 'alu.2411328@itesrenedescartes.edu.mx', '$2y$10$9WCFd1rgexBwsZD.Iy003eOrybp9qhzi1283aM9M5GD5fJTHL8JVC', NULL, NULL, NULL, '9876543215'),
(22, 'carlos alberto castillo pinzon', 20, 'betopinzon1234@gmail.com', '$2y$10$ohrwGW6GAsYm.pTCBIququhLBBcpwjaedA0WNMektWYyOFt3Uau3C', NULL, NULL, NULL, '9811160047'),
(41, 'barbosa pinzon', 20, 'ogirdirvidal@gmail.com', '$2y$10$MPtIQPLCywBPU9QLOJn3PeogwwdBCaSClAr49Ri2ehwMh3/4SsH2C', NULL, NULL, NULL, '9876543124'),
(44, 'Rodrigo Alejandro', 18, 'r.a.b.v@gmail.com', '$2y$10$D3/LcB48oXwT8Z8cNg0WdOa7UUm/mKsoaJTeRqkU9BsMpWwbjVqjq', 'Fovissste', 'Campeche', 24010, '9811990641'),
(45, 'Rodrigo', 18, 'r.a.b.v1234@gmail.com', '$2y$10$kYUMeoa7aDs4mNfotD.XlunTz/Kv0cMaXCo60thXCmf27Tp9INjkq', 'av gobernadores', 'San Francisco de Campeche', 24010, '9811990641'),
(46, 'Bryant Maximiliano Dzul peri', 19, 'salomonpablo649@gmail.com', '$2y$10$6JjS1LnzoPASM04DprRLIeDvPwGDxvJepdPGvYpKRTV/5oyUQPQhe', 'jose madero', 'campeche', 12345, '9876543217'),
(47, 'Gustavo Elmascapito', 52, 'mateo2@gmail.com', '$2y$10$TOIJlzKuagKq45XPTvOXveQ7tspfhrIAk6D2cWV29EJ3ySIanliOG', NULL, NULL, NULL, '9876543215'),
(48, 'Leonel francisco', 19, 'mateo92@gmail.com', '$2y$10$lqUC/BbRsT5XnbHn0IpayuSpEB39mojvhUx0bBNNYXLN9R0bO/oz2', 'jose maderos', 'campechesss', 54564, '9876543214'),
(49, 'Tuvi', 24, 'tuvi@gmail.com', '$2y$10$Tr0jAW8igHQMPTswm995tOtuRUkFQjE8qHr5CYe5lpIRu8o3k2R46', NULL, NULL, NULL, '1234567890'),
(50, 'tup0tamae', 87, 'enrique4to@gmail.com', '$2y$10$1rPzsQW6xkeD2pJxrUj80O0roLDYREz/7mAagNgNRvVn5n2t4nEK.', NULL, NULL, NULL, '4444444444'),
(51, 'Juanito', 90, 'juanito@gmail.com', '$2y$10$l9rtfW3LxXKV6kJTOgk8XOO01S6R.glWf9ojTNhhtfELnw65wuDji', 'malsita esta 123', 'Norte', 28300, '1111111111'),
(52, 'Pablo francisco salomon campos', 20, 'Cuentarecuperadaeu@gmail.com', '$2y$10$n.cXe2ZkvKFmgHhYr4JXEee.jjuqtjk41UvoBGrfeQWn4.xbZW0NS', NULL, NULL, NULL, '9876543219'),
(53, 'Luis Alejandro Castillo Pinzon', 20, 'beto12@gmail.com', '$2y$10$vlxe1MJmOusdj7kg5KTl2e2rIA3mxFT9.X1jvMXfR3SjGJsc.p75y', 'Manzana 12', 'Campeche', 24070, '9811160052'),
(55, 'Angel ye', 21, 'hectoooooor.27@gmail.com', '$2y$10$JHZPuqPsQ.G/M00gH2Rqrei5hEH70dWF65mFvheYqWn4NmZewhC3y', NULL, NULL, NULL, '9811573679'),
(56, 'Tilin', 19, 'pazuzu@snu.exe', '$2y$10$Md.ztk1ZbjJ31UqkuVI8SeXGicfAMGzV4l/F.zdIxb33/nwAGJcKm', NULL, NULL, NULL, '9981827898'),
(57, 'Gelipe con J', 22, 'fpoolcruz@gmail.com', '$2y$10$lLj5c0eFoHMSoFMHPZeLi.9RNGBZjWyJmrupSDh6WyOI3tMwCRUsm', NULL, NULL, NULL, '9811852713'),
(58, 'Mario Segovia', 28, 'mario.segovia.gtz@outlook.com', '$2y$10$m9OKMwsidCYKRQEz6CNA6.cqbSu42AyNH5L1nKvzAoGqTjrDiwdm6', 'Prueba', 'Campeche', 12344, '9811356011'),
(59, 'Ñ', 99, 'jesusyabur@gmail.com', '$2y$10$S/8JvXfN/GKg7BVabaZyweXv70wrQBGGyEkIsFxMiK0AAg/23Yseu', 'Skdjdk', 'Camifbd', 35677, '0000000000'),
(60, 'Melanie Alcocer', 19, 'melanieatr2005@gmail.comm', '$2y$10$NnwCqlXLBLbNkhzunzHdBuQmA5wkH9AbY/jm1i5Xy3UIQyBLsX5NG', NULL, NULL, NULL, '9811302228'),
(61, 'Abraham Pech', 22, 'Abrahamayil415@gmail.com', '$2y$10$05qLEarfaf2TXFRSJ5smWe3J9ehjp0Dlhv19tWUhVi1p/Vuu421WS', NULL, NULL, NULL, '9811303951'),
(62, 'Tronchaburras69', 42, 'alu.2315973@itesrenedescartes.edu.mx', '$2y$10$765KcAAefkPO0z/jjgylnOTwGoKRror8qq9umybysHsFzXBpbdgbS', NULL, NULL, NULL, '9817753003'),
(63, 'Ramsés', 21, 'rpinzontrejo@gmail.com', '$2y$10$0/rDmazDrdiDU8MOoIvLYOPX.vEEqFLE4F7qUMfC1gKjeiOcWk1/W', NULL, NULL, NULL, '9812017647'),
(64, 'Eduardo', 55, 'eduardo.zyh@gmail.com', '$2y$10$CyBTg56Reat9bm3vPGYwMutw7RVGtKq4O3URNKAmMFzW4TWvmo1fm', NULL, NULL, NULL, '1234567890'),
(65, 'CARLOS', 20, 'betopinzon12345@gmail.com', '$2y$10$i8cs9XoSjthpx7LpbO6SVu/R.byk/Sx2.caZtWt9zaNXVFg6TQYAe', 'jajsnjuwdsd', 'mexico', 24070, '9811160052'),
(66, 'CARLOS', 20, 'betopinzon123456@gmail.com', '$2y$10$JxzMPo3zA3LgUtTlivIomumtt6M8a4HxfsPML2C2D46MGMxm41cRu', 'jajsnjuwdsd', 'mexico', 24070, '9811160054');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `carritodecompras`
--
ALTER TABLE `carritodecompras`
  ADD PRIMARY KEY (`CarritoID`),
  ADD KEY `UsuarioID` (`UsuarioID`),
  ADD KEY `ProductoID` (`ProductoID`);

--
-- Indices de la tabla `detallesdepedido`
--
ALTER TABLE `detallesdepedido`
  ADD PRIMARY KEY (`DetalleID`),
  ADD KEY `PedidoID` (`PedidoID`),
  ADD KEY `ProductoID` (`ProductoID`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`PedidoID`),
  ADD KEY `UsuarioID` (`UsuarioID`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`ProductoID`);

--
-- Indices de la tabla `reseñas`
--
ALTER TABLE `reseñas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `seguimiento_soporte`
--
ALTER TABLE `seguimiento_soporte`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `SoporteID` (`SoporteID`);

--
-- Indices de la tabla `soporte_tecnico`
--
ALTER TABLE `soporte_tecnico`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `UsuarioID` (`UsuarioID`);

--
-- Indices de la tabla `tarjetas`
--
ALTER TABLE `tarjetas`
  ADD PRIMARY KEY (`TarjetaID`),
  ADD KEY `UsuarioID` (`UsuarioID`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`UsuarioID`),
  ADD UNIQUE KEY `Correo` (`Correo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `carritodecompras`
--
ALTER TABLE `carritodecompras`
  MODIFY `CarritoID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=197;

--
-- AUTO_INCREMENT de la tabla `detallesdepedido`
--
ALTER TABLE `detallesdepedido`
  MODIFY `DetalleID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `PedidoID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `ProductoID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT de la tabla `reseñas`
--
ALTER TABLE `reseñas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `seguimiento_soporte`
--
ALTER TABLE `seguimiento_soporte`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT de la tabla `soporte_tecnico`
--
ALTER TABLE `soporte_tecnico`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT de la tabla `tarjetas`
--
ALTER TABLE `tarjetas`
  MODIFY `TarjetaID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `UsuarioID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `carritodecompras`
--
ALTER TABLE `carritodecompras`
  ADD CONSTRAINT `carritodecompras_ibfk_1` FOREIGN KEY (`UsuarioID`) REFERENCES `usuarios` (`UsuarioID`),
  ADD CONSTRAINT `carritodecompras_ibfk_2` FOREIGN KEY (`ProductoID`) REFERENCES `productos` (`ProductoID`);

--
-- Filtros para la tabla `detallesdepedido`
--
ALTER TABLE `detallesdepedido`
  ADD CONSTRAINT `detallesdepedido_ibfk_1` FOREIGN KEY (`PedidoID`) REFERENCES `pedidos` (`PedidoID`),
  ADD CONSTRAINT `detallesdepedido_ibfk_2` FOREIGN KEY (`ProductoID`) REFERENCES `productos` (`ProductoID`);

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`UsuarioID`) REFERENCES `usuarios` (`UsuarioID`);

--
-- Filtros para la tabla `soporte_tecnico`
--
ALTER TABLE `soporte_tecnico`
  ADD CONSTRAINT `soporte_tecnico_ibfk_1` FOREIGN KEY (`UsuarioID`) REFERENCES `usuarios` (`UsuarioID`) ON DELETE CASCADE;

--
-- Filtros para la tabla `tarjetas`
--
ALTER TABLE `tarjetas`
  ADD CONSTRAINT `tarjetas_ibfk_1` FOREIGN KEY (`UsuarioID`) REFERENCES `usuarios` (`UsuarioID`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
