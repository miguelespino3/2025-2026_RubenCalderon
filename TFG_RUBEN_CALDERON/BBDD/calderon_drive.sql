-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 29-05-2026 a las 11:57:08
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `calderon_drive`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cita`
--

CREATE TABLE `cita` (
  `id_cita` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `id_vehiculo` int(11) DEFAULT NULL,
  `tipo_cita` varchar(100) NOT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `estado_cita` enum('pendiente','confirmada','cancelada','completada') NOT NULL DEFAULT 'pendiente',
  `notas` text DEFAULT NULL,
  `fecha_creacion` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cita`
--

INSERT INTO `cita` (`id_cita`, `id_cliente`, `id_vehiculo`, `tipo_cita`, `fecha`, `hora`, `estado_cita`, `notas`, `fecha_creacion`) VALUES
(1, 8, NULL, 'Consulta de compra', '2026-05-28', '13:30:00', 'pendiente', NULL, '2026-05-27 16:41:34'),
(2, 1, NULL, 'Revisión de mantenimiento', '2026-04-22', '10:00:00', 'completada', 'Revisión post-compra del Audi A6.', '2026-04-18 09:00:00'),
(3, 6, 28, 'Prueba de conducción', '2026-05-30', '11:30:00', 'confirmada', 'Interesada en el Volvo XC90 Recharge. Viene con su pareja.', '2026-05-25 17:00:00'),
(4, 4, 16, 'Consulta de compra', '2026-05-05', '12:00:00', 'cancelada', 'Canceló por cambio de planes.', '2026-05-02 10:30:00'),
(5, 8, 31, 'Prueba de conducción', '2026-06-03', '09:30:00', 'pendiente', 'Quiere probar el BMW X3 xDrive30e. Primera visita.', '2026-05-28 12:00:00'),
(6, 12, NULL, 'Prueba de conducción', '2026-06-04', '12:30:00', 'confirmada', 'bmw serir4', '2026-05-29 01:37:21');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cliente`
--

CREATE TABLE `cliente` (
  `id_cliente` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `dni` varchar(20) DEFAULT NULL,
  `direccion` varchar(255) DEFAULT NULL,
  `ciudad` varchar(100) DEFAULT NULL,
  `codigo_postal` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `cliente`
--

INSERT INTO `cliente` (`id_cliente`, `id_usuario`, `telefono`, `dni`, `direccion`, `ciudad`, `codigo_postal`) VALUES
(1, 6, '612 345 678', '28456789A', 'Calle Mayor 12, 2ºB', 'Fregenal de la Sierra', '06340'),
(2, 7, '623 456 789', '34567890B', 'Av. Extremadura 45, 1ºA', 'Badajoz', '06001'),
(3, 8, '634 567 890', '45678901C', 'C/ Real 8, Bajo', 'Huelva', '21001'),
(4, 9, '645 678 901', '56789012D', 'Plaza España 3, 3ºC', 'Sevilla', '41001'),
(5, 10, '656 789 012', '67890123E', 'C/ Corredera 21, 4ºD', 'Mérida', '06800'),
(6, 11, '667 890 123', '78901234F', 'Av. de Portugal 67', 'Zafra', '06300'),
(8, 13, '645 123 789', '12345678Z', 'Calle Cervantes 4, 1ºA', 'Villanueva de la Serena', '06700'),
(12, 17, '611 222 585', '98765432A', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `compra_vehiculo`
--

CREATE TABLE `compra_vehiculo` (
  `id_compra` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `id_vehiculo` int(11) NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `precio` decimal(12,2) NOT NULL,
  `metodo_pago` enum('transferencia','financiacion','contado') NOT NULL DEFAULT 'transferencia',
  `entrada` decimal(10,2) DEFAULT 0.00,
  `plazo_meses` int(11) DEFAULT 0,
  `estado` enum('pendiente','completada','cancelada') NOT NULL DEFAULT 'pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `compra_vehiculo`
--

INSERT INTO `compra_vehiculo` (`id_compra`, `id_cliente`, `id_vehiculo`, `fecha`, `precio`, `metodo_pago`, `entrada`, `plazo_meses`, `estado`) VALUES
(2, 1, 9, '2026-04-10 11:20:00', 58300.00, 'contado', 0.00, 0, 'completada'),
(3, 2, 30, '2026-05-20 10:05:00', 53400.00, 'transferencia', 0.00, 0, 'pendiente'),
(4, 5, 27, '2026-03-15 16:45:00', 58700.00, 'financiacion', 11740.00, 60, 'completada'),
(5, 4, 16, '2026-05-01 09:30:00', 52600.00, 'transferencia', 0.00, 0, 'cancelada'),
(6, 12, 31, '2026-05-29 01:33:34', 61900.00, 'transferencia', 0.00, 0, 'completada');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contacto`
--

CREATE TABLE `contacto` (
  `id_contacto` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `asunto` varchar(200) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `leido` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `contacto`
--

INSERT INTO `contacto` (`id_contacto`, `nombre`, `email`, `asunto`, `mensaje`, `fecha`, `leido`) VALUES
(1, 'Carlos Pérez', 'carlos.perez@gmail.com', 'Información sobre financiación', 'Buenos días, me gustaría saber más sobre las opciones de financiación para el Porsche Panamera. ¿Podríais enviarme un desglose de cuotas para 48 y 60 meses?', '2026-05-10 10:15:00', 1),
(2, 'Ana Martínez', 'ana.martinez@hotmail.com', 'Garantía del vehículo', 'Hola, estoy interesada en el Mercedes Clase C. ¿La garantía de 2 años incluye cobertura de pintura y tapicería? ¿Realizáis entregas a domicilio en Sevilla?', '2026-05-18 16:40:00', 1),
(3, 'Miguel Torres', 'miguel.torres@outlook.com', 'Disponibilidad del BMW X3', 'Buenas tardes, ¿sigue disponible el BMW X3 xDrive30e en color Phytonic Blue? Me interesa concertar una visita esta semana si es posible.', '2026-05-27 09:20:00', 0),
(4, 'Laura Sánchez', 'laura.sanchez@gmail.com', 'Tasación de mi vehículo actual', 'Hola, me interesa el Volvo XC90 pero necesitaría saber si hacéis tasaciones de vehículos usados para aplicar el valor como entrada. Mi coche es un VW Tiguan 2019 con 65.000 km.', '2026-05-28 11:05:00', 0),
(5, 'juan', 'juan@gmail.com', 'Consulta de inventario', 'Buenas tardes, estoy buscando un audi a5 sportback, disponeis de alguna unidad.', '2026-05-29 02:51:20', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `empleado`
--

CREATE TABLE `empleado` (
  `id_empleado` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `cargo` varchar(100) DEFAULT NULL,
  `departamento` varchar(100) DEFAULT NULL,
  `fecha_alta` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `empleado`
--

INSERT INTO `empleado` (`id_empleado`, `id_usuario`, `cargo`, `departamento`, `fecha_alta`) VALUES
(1, 1, 'CEO & Fundador', 'Dirección', '2025-03-15'),
(2, 2, 'Director Comercial', 'Ventas', '2026-02-01'),
(3, 3, 'Asesora de Ventas Senior', 'Ventas', '2026-03-10'),
(4, 4, 'Jefe de Taller', 'Mantenimiento', '2026-03-20');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recuperacion_contrasena`
--

CREATE TABLE `recuperacion_contrasena` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `expira_en` datetime NOT NULL,
  `usado` tinyint(1) DEFAULT 0,
  `codigo` varchar(6) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `recuperacion_contrasena`
--

INSERT INTO `recuperacion_contrasena` (`id`, `id_usuario`, `expira_en`, `usado`, `codigo`) VALUES
(1, 13, '2026-05-15 01:27:26', 1, NULL),
(2, 13, '2026-05-15 13:21:38', 1, NULL),
(3, 13, '2026-05-15 13:08:28', 1, '262423'),
(4, 13, '2026-05-15 13:15:39', 1, '751148'),
(5, 13, '2026-05-15 13:32:16', 1, '000768'),
(6, 17, '2026-05-29 00:20:05', 1, '792160');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `resena`
--

CREATE TABLE `resena` (
  `id_resena` int(11) NOT NULL,
  `id_cliente` int(11) DEFAULT NULL,
  `nombre` varchar(100) NOT NULL,
  `cargo` varchar(100) DEFAULT NULL,
  `texto` text NOT NULL,
  `estrellas` tinyint(4) NOT NULL DEFAULT 5,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `activa` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `resena`
--

INSERT INTO `resena` (`id_resena`, `id_cliente`, `nombre`, `cargo`, `texto`, `estrellas`, `fecha`, `activa`) VALUES
(1, 1, 'Antonio García', 'Empresario', 'Compré mi BMW X5 en Calderón Drive y la experiencia fue impecable. Rubén y su equipo te asesoran con una honestidad que no encuentras en otro concesionario. Gestión rápida, precio justo y cero sorpresas.', 5, '2026-01-10 10:30:00', 1),
(2, 2, 'María López', 'Directora Comercial', 'Fui buscando un familiar para la empresa y salí con un Audi A6 Avant que se ajustaba exactamente a lo que necesitaba. El trato personalizado y sin presiones marca la diferencia. Totalmente recomendable.', 5, '2026-02-18 16:45:00', 1),
(3, 3, 'Francisco Martínez', 'Ingeniero Industrial', 'Segunda compra en Calderón Drive y la experiencia vuelve a ser excelente. El servicio postventa es tan bueno como la venta. Siempre tienen hueco para una revisión y el taller devuelve el coche perfecto.', 5, '2026-03-22 09:15:00', 1),
(4, 4, 'Sofía Jiménez', 'Médico', 'La transparencia es total. Te explican cada detalle del vehículo y la financiación sin letra pequeña. Me llevé un Mercedes GLC y estoy encantada con el coche y con el trato recibido.', 5, '2026-04-05 14:20:00', 1),
(5, 5, 'Diego Ruiz', 'Arquitecto', 'Vine desde Badajoz capital porque me recomendaron Calderón Drive y mereció cada kilómetro. El Volvo XC60 que adquirí estaba en estado perfecto tal y como lo describían. Seria y profesional.', 5, '2026-05-10 11:00:00', 1),
(6, 6, 'Elena Moreno', 'Farmacéutica', 'Lo que más me sorprendió fue la atención después de la compra. Me llamaron a los 15 días para saber cómo me iba con el Lexus. Ese detalle lo dice todo sobre su filosofía de trabajo.', 5, '2026-06-03 17:30:00', 1),
(7, NULL, 'Rafael Cordero', 'Agente Comercial', 'Profesionales de verdad. Me ayudaron a elegir entre varios modelos sin ninguna presión y con información muy clara. El Porsche Macan que compré lleva 6 meses sin ningún problema. Volveré sin duda.', 5, '2024-08-03 12:00:00', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido1` varchar(100) DEFAULT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `rol` enum('admin','cliente') NOT NULL DEFAULT 'cliente',
  `fecha_registro` datetime NOT NULL DEFAULT current_timestamp(),
  `activo` tinyint(1) NOT NULL DEFAULT 1,
  `intentos_fallidos` tinyint(4) DEFAULT 0,
  `bloqueado_hasta` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`id_usuario`, `nombre`, `apellido1`, `email`, `password`, `foto`, `rol`, `fecha_registro`, `activo`, `intentos_fallidos`, `bloqueado_hasta`) VALUES
(1, 'Rubén', 'Calderón', 'ruben@calderondrive.es', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'admin', '2026-04-22 00:11:01', 1, 0, NULL),
(2, 'Carlos', 'Méndez', 'carlos@calderondrive.es', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'admin', '2026-04-22 00:11:01', 1, 0, NULL),
(3, 'Laura', 'Fernández', 'laura@calderondrive.es', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'admin', '2026-04-22 00:11:01', 1, 0, NULL),
(4, 'Alejandro', 'Vega', 'alejandro@calderondrive.es', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'admin', '2026-04-22 00:11:01', 1, 0, NULL),
(6, 'Antonio', 'García', 'antonio.garcia@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'cliente', '2026-04-22 00:11:01', 1, 0, NULL),
(7, 'María', 'López', 'maria.lopez@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'cliente', '2026-04-22 00:11:01', 1, 0, NULL),
(8, 'Francisco', 'Martínez', 'fran.martinez@outlook.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'cliente', '2026-04-22 00:11:01', 1, 0, NULL),
(9, 'Sofía', 'Jiménez', 'sofia.jimenez@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'cliente', '2026-04-22 00:11:01', 1, 0, NULL),
(10, 'Diego', 'Ruiz', 'diego.ruiz@hotmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'cliente', '2026-04-22 00:11:01', 1, 0, NULL),
(11, 'Elena', 'Moreno', 'elena.moreno@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'cliente', '2026-04-22 00:11:01', 1, 0, NULL),
(13, 'Rubén', 'Martínez', 'ruben1@gmail.com', '$2y$10$Q6pE0Jj8j87NU25QgP542uhF0M/y9ru638MsWwQCtIxt.mFArkIL.', NULL, 'cliente', '2026-04-22 02:12:09', 1, 0, NULL),
(17, 'Carlos', 'Garcia', 'carlos@gmail.com', '$2y$10$PH9zC41h3nD/BNlSfoDQH.RSdN35pH.phf.7z5ASUYlsrl6swg29O', NULL, 'cliente', '2026-05-28 23:58:32', 1, 0, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vehiculo`
--

CREATE TABLE `vehiculo` (
  `id_vehiculo` int(11) NOT NULL,
  `marca` varchar(50) NOT NULL,
  `modelo` varchar(100) NOT NULL,
  `año` year(4) NOT NULL,
  `precio` decimal(12,2) NOT NULL,
  `combustible` enum('Gasolina','Diésel','Híbrido','Eléctrico') NOT NULL,
  `tipo` enum('Sedán','SUV','Coupé','Cabrio','Deportivo','Familiar') NOT NULL,
  `km` int(11) NOT NULL DEFAULT 0,
  `estado` enum('disponible','reservado','vendido') NOT NULL DEFAULT 'disponible',
  `transmision` enum('Manual','Automático') NOT NULL DEFAULT 'Automático',
  `imagen` varchar(255) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `potencia_cv` smallint(6) DEFAULT NULL,
  `puertas` tinyint(4) DEFAULT NULL,
  `plazas` tinyint(4) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `etiqueta_dgt` enum('0','ECO','C','B') DEFAULT NULL,
  `garantia_meses` tinyint(4) DEFAULT NULL,
  `imagen2` varchar(255) DEFAULT NULL,
  `imagen3` varchar(255) DEFAULT NULL,
  `imagen4` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `vehiculo`
--

INSERT INTO `vehiculo` (`id_vehiculo`, `marca`, `modelo`, `año`, `precio`, `combustible`, `tipo`, `km`, `estado`, `transmision`, `imagen`, `descripcion`, `potencia_cv`, `puertas`, `plazas`, `color`, `etiqueta_dgt`, `garantia_meses`, `imagen2`, `imagen3`, `imagen4`) VALUES
(6, 'BMW', 'Serie 4 Coupé 420i', '2022', 54900.00, 'Gasolina', 'Coupé', 22400, 'disponible', 'Automático', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/bmw-serie4coupe/bmw-serie4coupe-01.png', 'Coupé de dos puertas con líneas seductoras. Motor de 184 CV, acabado M Sport y techo solar eléctrico. Historial de mantenimiento oficial.', 184, 2, 4, 'Portimao Blue', 'C', 0, '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/bmw-serie4coupe/bmw-serie4coupe-02.png', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/bmw-serie4coupe/bmw-serie4coupe-03.png', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/bmw-serie4coupe/bmw-serie4coupe-04.png'),
(9, 'Audi', 'A6 Avant 40 TDI', '2022', 58300.00, 'Diésel', 'Familiar', 31500, 'vendido', 'Automático', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/audi-a6avant/audi-a6avant-01.png', 'El familiar ejecutivo de Audi con motor diésel de 204 CV y suspensión neumática opcional. Maletero de 565 litros y equipamiento completo de serie.', 204, 5, 5, 'Navarra Blue', 'B', 0, '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/audi-a6avant/audi-a6avant-02.png', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/audi-a6avant/audi-a6avant-03.png', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/audi-a6avant/audi-a6avant-04.png'),
(14, 'Audi', 'Q3 Sportback 35 TFSI', '2023', 46200.00, 'Gasolina', 'SUV', 3800, 'disponible', 'Automático', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/audi-q3sportback/audi-q3sportback-01.png', 'SUV coupé compacto con líneas deportivas y motor de 150 CV. Prácticamente nuevo, con garantía Audi Plus y todos los extras del paquete Advanced.', 150, 5, 5, 'Turbo Blue', 'C', 24, '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/audi-q3sportback/audi-q3sportback-02.png', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/audi-q3sportback/audi-q3sportback-03.png', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/audi-q3sportback/audi-q3sportback-04.png'),
(15, 'Mercedes-Benz', 'GLC 300 4MATIC', '2023', 79400.00, 'Gasolina', 'SUV', 6700, 'disponible', 'Automático', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/mercedes-glc300/mercedes-glc300-01.png', 'El SUV premium más vendido de Mercedes. Motor de 258 CV con tracción 4MATIC, pantalla MBUX de 11,9 pulgadas y techo panorámico deslizante.', 258, 5, 5, 'Polar White', 'ECO', 24, '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/mercedes-glc300/mercedes-glc300-02.png', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/mercedes-glc300/mercedes-glc300-03.png', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/mercedes-glc300/mercedes-glc300-04.png'),
(16, 'Mercedes-Benz', 'Clase C 220d Sedán', '2022', 52600.00, 'Diésel', 'Sedán', 24300, 'disponible', 'Automático', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/mercedes-clasec/mercedes-clasec-01.png', 'La berlina de lujo más reconocida del segmento. Motor diésel de 200 CV, interior inspirado en la Clase S y sistema MBUX de última generación.', 200, 4, 5, 'Selenite Grey', 'B', 0, '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/mercedes-clasec/mercedes-clasec-02.png', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/mercedes-clasec/mercedes-clasec-03.png', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/mercedes-clasec/mercedes-clasec-04.png'),
(20, 'Mercedes-Benz', 'CLA 200 Coupé', '2022', 49900.00, 'Gasolina', 'Coupé', 21800, 'vendido', 'Automático', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/mercedes-cla200/mercedes-cla200-01.png', 'El coupé más accesible de Mercedes con toda la elegancia de la marca. Motor de 163 CV, diseño de 4 puertas y equipamiento AMG Line completo.', 163, 4, 5, 'Mountain Grey', 'C', 0, '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/mercedes-cla200/mercedes-cla200-02.png', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/mercedes-cla200/mercedes-cla200-03.png', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/mercedes-cla200/mercedes-cla200-04.png'),
(23, 'Porsche', 'Macan S', '2022', 76400.00, 'Gasolina', 'SUV', 28900, 'reservado', 'Automático', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/porsche-macans/porsche-macans-01.png', 'El SUV compacto más deportivo del mercado. Motor V6 de 261 CV con PDK de 7 velocidades. La dinámica de un deportivo en carrocería SUV. Revisión reciente.', 261, 5, 5, 'Mahogany Brown', 'C', 0, '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/porsche-macans/porsche-macans-02.png', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/porsche-macans/porsche-macans-03.png', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/porsche-macans/porsche-macans-04.png'),
(24, 'Porsche', 'Panamera 4 E-Hybrid', '2021', 98700.00, 'Híbrido', 'Sedán', 39400, 'disponible', 'Automático', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/porsche-panamera/porsche-panamera-01.png', 'La berlina híbrida de Porsche con 462 CV combinados. Cuatro puertas, cuatro plazas y el refinamiento que solo Porsche sabe ofrecer. Con garantía extendida.', 462, 4, 4, 'Jet Black', 'ECO', 6, '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/porsche-panamera/porsche-panamera-02.png', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/porsche-panamera/porsche-panamera-03.png', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/porsche-panamera/porsche-panamera-04.png'),
(27, 'Volvo', 'V90 T6 AWD', '2021', 58700.00, 'Híbrido', 'Familiar', 34600, 'vendido', 'Automático', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/volvo-v90/volvo-v90-01.png', 'El familiar escandinavo más elegante. Motor de 310 CV con tracción total, suspensión neumática, maletero de 560 litros y acabado con techo panorámico.', 310, 5, 5, 'Osmium Grey', 'ECO', 0, '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/volvo-v90/volvo-v90-02.png', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/volvo-v90/volvo-v90-03.png', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/volvo-v90/volvo-v90-04.png'),
(28, 'Volvo', 'XC90 Recharge T8', '2022', 89400.00, 'Híbrido', 'SUV', 22100, 'disponible', 'Automático', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/volvo-xc90/volvo-xc90-01.png', 'El SUV de 7 plazas premium de Volvo con motor híbrido enchufable de 455 CV. Hasta 45 km en eléctrico, acabado Ultimate con pantalla Sensus y sonido Bowers & Wilkins.', 455, 5, 7, 'Denim Blue', 'ECO', 12, '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/volvo-xc90/volvo-xc90-02.png', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/volvo-xc90/volvo-xc90-03.png', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/volvo-xc90/volvo-xc90-04.png'),
(30, 'Lexus', 'ES 300h', '2022', 53400.00, 'Híbrido', 'Sedán', 18300, 'disponible', 'Automático', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/lexus-es/lexus-es300h-01.png', 'Berlina híbrida de tracción delantera con 218 CV. Consumo medio de 5L/100km, interior de altísima calidad y la fiabilidad más reconocida del sector premium.', 218, 4, 5, 'Sonic White', 'ECO', NULL, '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/lexus-es/lexus-es300h-02.png', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/lexus-es/lexus-es300h-03.png', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/lexus-es/lexus-es300h-04.png'),
(31, 'BMW', 'X3 xDrive30e', '2022', 61900.00, 'Híbrido', 'SUV', 18400, 'vendido', 'Automático', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/bmw-x3/bmw-x3-01.png', 'SUV híbrido enchufable con tracción xDrive total y 292 CV. Hasta 50 km en eléctrico, suspensión adaptativa y sistema iDrive 8 con pantalla curva BMW. Revisión oficial reciente.', 292, 5, 5, 'Phytonic Blue', 'ECO', 12, '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/bmw-x3/bmw-x3-02.png', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/bmw-x3/bmw-x3-03.png', '/proyectoFinalGrado/calderonDrive/public/img/vehiculos/bmw-x3/bmw-x3-04.png');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cita`
--
ALTER TABLE `cita`
  ADD PRIMARY KEY (`id_cita`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `id_vehiculo` (`id_vehiculo`);

--
-- Indices de la tabla `cliente`
--
ALTER TABLE `cliente`
  ADD PRIMARY KEY (`id_cliente`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `compra_vehiculo`
--
ALTER TABLE `compra_vehiculo`
  ADD PRIMARY KEY (`id_compra`),
  ADD KEY `id_cliente` (`id_cliente`),
  ADD KEY `id_vehiculo` (`id_vehiculo`);

--
-- Indices de la tabla `contacto`
--
ALTER TABLE `contacto`
  ADD PRIMARY KEY (`id_contacto`);

--
-- Indices de la tabla `empleado`
--
ALTER TABLE `empleado`
  ADD PRIMARY KEY (`id_empleado`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `recuperacion_contrasena`
--
ALTER TABLE `recuperacion_contrasena`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- Indices de la tabla `resena`
--
ALTER TABLE `resena`
  ADD PRIMARY KEY (`id_resena`),
  ADD KEY `id_cliente` (`id_cliente`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indices de la tabla `vehiculo`
--
ALTER TABLE `vehiculo`
  ADD PRIMARY KEY (`id_vehiculo`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cita`
--
ALTER TABLE `cita`
  MODIFY `id_cita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `cliente`
--
ALTER TABLE `cliente`
  MODIFY `id_cliente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `compra_vehiculo`
--
ALTER TABLE `compra_vehiculo`
  MODIFY `id_compra` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `contacto`
--
ALTER TABLE `contacto`
  MODIFY `id_contacto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `empleado`
--
ALTER TABLE `empleado`
  MODIFY `id_empleado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `recuperacion_contrasena`
--
ALTER TABLE `recuperacion_contrasena`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `resena`
--
ALTER TABLE `resena`
  MODIFY `id_resena` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `vehiculo`
--
ALTER TABLE `vehiculo`
  MODIFY `id_vehiculo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `cita`
--
ALTER TABLE `cita`
  ADD CONSTRAINT `cita_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`id_cliente`) ON DELETE CASCADE,
  ADD CONSTRAINT `cita_ibfk_2` FOREIGN KEY (`id_vehiculo`) REFERENCES `vehiculo` (`id_vehiculo`) ON DELETE SET NULL;

--
-- Filtros para la tabla `cliente`
--
ALTER TABLE `cliente`
  ADD CONSTRAINT `cliente_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `compra_vehiculo`
--
ALTER TABLE `compra_vehiculo`
  ADD CONSTRAINT `compra_vehiculo_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`id_cliente`) ON DELETE CASCADE,
  ADD CONSTRAINT `compra_vehiculo_ibfk_2` FOREIGN KEY (`id_vehiculo`) REFERENCES `vehiculo` (`id_vehiculo`) ON DELETE CASCADE;

--
-- Filtros para la tabla `empleado`
--
ALTER TABLE `empleado`
  ADD CONSTRAINT `empleado_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `recuperacion_contrasena`
--
ALTER TABLE `recuperacion_contrasena`
  ADD CONSTRAINT `recuperacion_contrasena_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE;

--
-- Filtros para la tabla `resena`
--
ALTER TABLE `resena`
  ADD CONSTRAINT `resena_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `cliente` (`id_cliente`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
