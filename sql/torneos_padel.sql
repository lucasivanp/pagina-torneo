-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 19-08-2025 a las 18:09:18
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
-- Base de datos: `torneos_padel`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `fases`
--

CREATE TABLE `fases` (
  `id` int(11) NOT NULL,
  `torneo_id` int(11) NOT NULL,
  `nombre` varchar(50) DEFAULT NULL,
  `orden` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inscripciones`
--

CREATE TABLE `inscripciones` (
  `id` int(11) NOT NULL,
  `torneo_id` int(11) NOT NULL,
  `pareja_id` int(11) NOT NULL,
  `fecha_inscripcion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `inscripciones`
--

INSERT INTO `inscripciones` (`id`, `torneo_id`, `pareja_id`, `fecha_inscripcion`) VALUES
(11, 5, 4, '2025-08-13 22:28:25'),
(12, 4, 5, '2025-08-18 22:47:49');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inscripciones_individuales`
--

CREATE TABLE `inscripciones_individuales` (
  `id` int(11) NOT NULL,
  `torneo_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `observaciones` text DEFAULT NULL,
  `estado` enum('pendiente','confirmado','cancelado') NOT NULL DEFAULT 'pendiente',
  `fecha_inscripcion` datetime NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `inscripciones_individuales`
--

INSERT INTO `inscripciones_individuales` (`id`, `torneo_id`, `usuario_id`, `observaciones`, `estado`, `fecha_inscripcion`, `fecha_actualizacion`) VALUES
(1, 5, 5, '', 'confirmado', '2025-08-13 18:06:01', '2025-08-13 22:03:23'),
(2, 4, 5, '', 'pendiente', '2025-08-13 18:06:31', '2025-08-13 21:06:31'),
(4, 5, 2, '', 'pendiente', '2025-08-13 18:16:54', '2025-08-13 21:16:54'),
(5, 5, 7, '', 'pendiente', '2025-08-13 18:25:13', '2025-08-13 21:25:13'),
(9, 5, 10, '', 'pendiente', '2025-08-13 22:07:14', '2025-08-14 01:07:14'),
(12, 4, 2, '', 'confirmado', '2025-08-18 17:44:46', '2025-08-18 22:47:49'),
(13, 5, 11, '', 'pendiente', '2025-08-18 18:13:01', '2025-08-18 21:13:01'),
(14, 4, 11, '', 'confirmado', '2025-08-18 18:13:28', '2025-08-18 22:47:49');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inscripciones_torneos`
--

CREATE TABLE `inscripciones_torneos` (
  `id` int(11) NOT NULL,
  `torneo_id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `nombre_pareja` varchar(255) NOT NULL,
  `email_pareja` varchar(255) DEFAULT NULL,
  `telefono_pareja` varchar(50) DEFAULT NULL,
  `estado_inscripcion` enum('Pendiente','Confirmada','Cancelada','Lista de Espera') DEFAULT 'Pendiente',
  `fecha_inscripcion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_pago` datetime DEFAULT NULL,
  `monto_pagado` decimal(10,2) DEFAULT NULL,
  `observaciones` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `parejas`
--

CREATE TABLE `parejas` (
  `id` int(11) NOT NULL,
  `jugador1_id` int(11) NOT NULL,
  `jugador2_id` int(11) NOT NULL,
  `nombre_equipo` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `parejas`
--

INSERT INTO `parejas` (`id`, `jugador1_id`, `jugador2_id`, `nombre_equipo`) VALUES
(4, 5, 7, 'Pareja 5-7'),
(5, 11, 2, 'Pareja 11-2');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `partidos`
--

CREATE TABLE `partidos` (
  `id` int(11) NOT NULL,
  `torneo_id` int(11) NOT NULL,
  `fase_id` int(11) NOT NULL,
  `pareja1_id` int(11) NOT NULL,
  `pareja2_id` int(11) NOT NULL,
  `fecha` datetime DEFAULT NULL,
  `resultado_p1` int(11) DEFAULT 0,
  `resultado_p2` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sets`
--

CREATE TABLE `sets` (
  `id` int(11) NOT NULL,
  `partido_id` int(11) NOT NULL,
  `numero_set` int(11) NOT NULL,
  `puntos_p1` int(11) NOT NULL,
  `puntos_p2` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `solicitudes_pareja`
--

CREATE TABLE `solicitudes_pareja` (
  `id` int(11) NOT NULL,
  `torneo_id` int(11) NOT NULL,
  `usuario_origen_id` int(11) NOT NULL,
  `usuario_destino_id` int(11) NOT NULL,
  `estado` enum('pendiente','aceptada','rechazada') NOT NULL DEFAULT 'pendiente',
  `mensaje` text DEFAULT NULL,
  `fecha_solicitud` datetime NOT NULL DEFAULT current_timestamp(),
  `fecha_respuesta` datetime DEFAULT NULL
) ;

--
-- Volcado de datos para la tabla `solicitudes_pareja`
--

INSERT INTO `solicitudes_pareja` (`id`, `torneo_id`, `usuario_origen_id`, `usuario_destino_id`, `estado`, `mensaje`, `fecha_solicitud`, `fecha_respuesta`) VALUES
(4, 4, 11, 2, 'aceptada', '', '2025-08-18 18:13:44', '2025-08-18 19:47:49'),
(5, 4, 1, 2, 'rechazada', '¡Hola! ¿Quieres formar pareja conmigo para este torneo?', '2025-08-18 18:32:55', '2025-08-18 20:00:01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `torneos`
--

CREATE TABLE `torneos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL,
  `fecha_limite_inscripcion` date DEFAULT NULL,
  `estado` enum('pendiente','en_curso','finalizado') DEFAULT 'pendiente',
  `hora_inicio` datetime NOT NULL,
  `categoria` enum('Masculino','Femenino','Mixto') DEFAULT NULL,
  `nivel` enum('8va','7ma','6ta','5ta','4ta','3ra','2da') DEFAULT NULL,
  `cantidad_parejas` int(11) NOT NULL DEFAULT 8,
  `parejas_inscritas` int(11) DEFAULT 0,
  `precio_inscripcion` decimal(10,2) DEFAULT 0.00,
  `premio` text DEFAULT NULL,
  `complejo` varchar(255) DEFAULT NULL,
  `canchas` text DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `imagen` varchar(255) DEFAULT NULL,
  `creado_por` int(11) DEFAULT NULL,
  `fecha_creacion` timestamp NULL DEFAULT current_timestamp(),
  `fecha_modificacion` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `torneos`
--

INSERT INTO `torneos` (`id`, `nombre`, `descripcion`, `fecha_inicio`, `fecha_fin`, `fecha_limite_inscripcion`, `estado`, `hora_inicio`, `categoria`, `nivel`, `cantidad_parejas`, `parejas_inscritas`, `precio_inscripcion`, `premio`, `complejo`, `canchas`, `direccion`, `imagen`, `creado_por`, `fecha_creacion`, `fecha_modificacion`) VALUES
(1, 'Torneo de Verano 2024', 'Gran torneo de verano con premios en efectivo', '2024-12-15', '2024-12-17', NULL, '', '0000-00-00 00:00:00', 'Mixto', '', 16, 0, 0.00, '$10,000 + Trofeos', 'Club Deportivo Central', 'Cancha 1, Cancha 2, Cancha 3', 'Av. San Martín 1500, Saenz Peña', NULL, NULL, '2025-08-13 02:20:14', '2025-08-13 02:20:14'),
(4, 'Torneo de Prueba', 'Torneo para probar el sistema', '2024-01-15', '2024-01-20', NULL, 'pendiente', '0000-00-00 00:00:00', 'Masculino', '5ta', 4, 1, 0.00, 'Medalla de Oro', NULL, NULL, NULL, NULL, NULL, '2025-08-13 20:14:16', '2025-08-13 20:55:33'),
(5, 'copa verano', 'copita sp', '2025-08-22', '2025-08-25', '2025-08-10', 'en_curso', '2025-08-22 09:00:00', 'Masculino', '5ta', 16, 1, 30.00, '100.000', 'Complejo Norte', 'Cancha A, Cancha B', 'Calle 9 de Julio 800, Saenz Peña', '', NULL, '2025-08-13 20:27:29', '2025-08-19 02:13:12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` enum('usuario','admin') NOT NULL DEFAULT 'usuario',
  `foto_perfil` varchar(255) DEFAULT 'default.jpg',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_nacimiento` date DEFAULT NULL,
  `dni` varchar(20) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `direccion` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `email`, `password`, `rol`, `foto_perfil`, `fecha_registro`, `fecha_nacimiento`, `dni`, `telefono`, `direccion`) VALUES
(1, 'lucas ivan penialver', 'luqui3000@hotmail.com', '$2y$10$862D3jYOMni3fc1MHtfO/.EIcdlNB..v116zRSDwkLzqoEN1VNXuy', 'admin', 'default.jpg', '2025-07-24 05:19:36', NULL, NULL, NULL, NULL),
(2, 'priscila', 'prisci2103@hotmail.com', '$2y$10$ABd/61eDWxmGA2g17uCAkOScwekUWa1v1.1cMpXL8WxX3wmwpUVh2', 'usuario', 'default.jpg', '2025-08-05 23:32:30', '1988-03-21', '12312312', NULL, NULL),
(3, 'asdasd', 'iaymarac@gmail.com', '$2y$10$dfUIb8szQWM9kVH1VhbLCeHip6drYipDGms2osZixo6dMsQnoLf5u', 'usuario', 'default.jpg', '2025-08-05 23:36:24', '1993-10-14', '12312312', NULL, NULL),
(5, 'elmatu', 'matias23@hotmail.com', '$2y$10$oEMAGq6RY1lWC1WD5AZpKejiKTXuaB7523dK99TzlE48Akx8KcqEm', 'usuario', 'default.jpg', '2025-08-06 22:25:10', '1998-09-23', '41336136', NULL, NULL),
(7, 'asd1', 'lucas@hotmail.com', '$2y$10$3IAycmQ0zpe9rlk8OG5g7ubF9VXKTomZ2TpC05H4tXS2Jfg9TbaYG', 'usuario', 'default.jpg', '2025-08-06 20:52:49', NULL, NULL, NULL, NULL),
(8, 'penialol', 'asd@hotmail.com', '$2y$10$uJrggzwgYv35Mq7s1YVCPePdDmRgfT59W10MnzKLKSM5z/oeJl2XC', 'usuario', 'default.jpg', '2025-08-13 04:30:46', '2025-08-29', '41336136', NULL, NULL),
(9, 'Belu', 'belenlucca98@gmail.com', '$2y$10$C1NW06MDZNs/aLor91SOM.2K/sO2NMTvqMsyHGuxKEsGsax/pkMxq', 'usuario', 'default.jpg', '2025-08-13 11:03:14', '1998-06-24', '41111680', NULL, NULL),
(10, 'Roberto', 'edhifier23@gmail.com', '$2y$10$RQ8dYinSQv.SnxjATShSd.qtey7fE9BCYBHynXGz4ivIgMmPeExdW', 'usuario', 'default.jpg', '2025-08-13 11:08:40', '1989-07-06', '36449955', NULL, NULL),
(11, 'Carlos Rodriguez', 'carlos.rodriguez@email.com', '$2y$10$Hv8aqcG2LNVViolee7lQaOvV.7suw1Dp46/mRJ570jqMLwtgixVWe', 'usuario', 'default.jpg', '2025-08-13 20:00:34', NULL, NULL, NULL, NULL),
(12, 'Maria Gonzalez', 'maria.gonzalez@email.com', 'password123', 'usuario', 'default.jpg', '2025-08-13 20:00:34', NULL, NULL, NULL, NULL),
(13, 'Juan Martinez', 'juan.martinez@email.com', 'password123', 'usuario', 'default.jpg', '2025-08-13 20:00:34', NULL, NULL, NULL, NULL),
(14, 'Ana Lopez', 'ana.lopez@email.com', 'password123', 'usuario', 'default.jpg', '2025-08-13 20:00:34', NULL, NULL, NULL, NULL),
(15, 'Roberto Silva', 'roberto.silva@email.com', 'password123', 'usuario', 'default.jpg', '2025-08-13 20:00:34', NULL, NULL, NULL, NULL),
(16, 'Carmen Ruiz', 'carmen.ruiz@email.com', 'password123', 'usuario', 'default.jpg', '2025-08-13 20:00:34', NULL, NULL, NULL, NULL),
(17, 'Diego Torres', 'diego.torres@email.com', 'password123', 'usuario', 'default.jpg', '2025-08-13 20:00:34', NULL, NULL, NULL, NULL),
(18, 'Laura Morales', 'laura.morales@email.com', 'password123', 'usuario', 'default.jpg', '2025-08-13 20:00:34', NULL, NULL, NULL, NULL),
(19, 'Fernando Castro', 'fernando.castro@email.com', 'password123', 'usuario', 'default.jpg', '2025-08-13 20:00:34', NULL, NULL, NULL, NULL),
(20, 'Patricia Vargas', 'patricia.vargas@email.com', 'password123', 'usuario', 'default.jpg', '2025-08-13 20:00:34', NULL, NULL, NULL, NULL),
(21, 'Ricardo Herrera', 'ricardo.herrera@email.com', 'password123', 'usuario', 'default.jpg', '2025-08-13 20:00:34', NULL, NULL, NULL, NULL),
(22, 'Sofia Jimenez', 'sofia.jimenez@email.com', 'password123', 'usuario', 'default.jpg', '2025-08-13 20:00:34', NULL, NULL, NULL, NULL),
(23, 'Miguel Rojas', 'miguel.rojas@email.com', 'password123', 'usuario', 'default.jpg', '2025-08-13 20:00:34', NULL, NULL, NULL, NULL),
(24, 'Elena Mendoza', 'elena.mendoza@email.com', 'password123', 'usuario', 'default.jpg', '2025-08-13 20:00:34', NULL, NULL, NULL, NULL),
(25, 'Hector Paredes', 'hector.paredes@email.com', 'password123', 'usuario', 'default.jpg', '2025-08-13 20:00:34', NULL, NULL, NULL, NULL),
(26, 'Isabel Cordova', 'isabel.cordova@email.com', 'password123', 'usuario', 'default.jpg', '2025-08-13 20:00:34', NULL, NULL, NULL, NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `fases`
--
ALTER TABLE `fases`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_fases_torneo` (`torneo_id`);

--
-- Indices de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `torneo_id` (`torneo_id`,`pareja_id`),
  ADD KEY `pareja_id` (`pareja_id`);

--
-- Indices de la tabla `inscripciones_individuales`
--
ALTER TABLE `inscripciones_individuales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_usuario_torneo` (`usuario_id`,`torneo_id`),
  ADD KEY `idx_torneo_id` (`torneo_id`),
  ADD KEY `idx_usuario_id` (`usuario_id`),
  ADD KEY `idx_estado` (`estado`);

--
-- Indices de la tabla `inscripciones_torneos`
--
ALTER TABLE `inscripciones_torneos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_inscripcion` (`torneo_id`,`usuario_id`),
  ADD KEY `idx_torneo` (`torneo_id`),
  ADD KEY `idx_usuario` (`usuario_id`);

--
-- Indices de la tabla `parejas`
--
ALTER TABLE `parejas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `jugador1_id` (`jugador1_id`,`jugador2_id`),
  ADD KEY `jugador2_id` (`jugador2_id`);

--
-- Indices de la tabla `partidos`
--
ALTER TABLE `partidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `torneo_id` (`torneo_id`),
  ADD KEY `pareja1_id` (`pareja1_id`),
  ADD KEY `pareja2_id` (`pareja2_id`),
  ADD KEY `idx_partidos_fase` (`fase_id`);

--
-- Indices de la tabla `sets`
--
ALTER TABLE `sets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `partido_id` (`partido_id`,`numero_set`);

--
-- Indices de la tabla `solicitudes_pareja`
--
ALTER TABLE `solicitudes_pareja`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_solicitud` (`torneo_id`,`usuario_origen_id`,`usuario_destino_id`),
  ADD KEY `idx_torneo_id` (`torneo_id`),
  ADD KEY `idx_usuario_origen` (`usuario_origen_id`),
  ADD KEY `idx_usuario_destino` (`usuario_destino_id`),
  ADD KEY `idx_estado` (`estado`);

--
-- Indices de la tabla `torneos`
--
ALTER TABLE `torneos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_creado_por` (`creado_por`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `fases`
--
ALTER TABLE `fases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT de la tabla `inscripciones_individuales`
--
ALTER TABLE `inscripciones_individuales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `inscripciones_torneos`
--
ALTER TABLE `inscripciones_torneos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `parejas`
--
ALTER TABLE `parejas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `partidos`
--
ALTER TABLE `partidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `sets`
--
ALTER TABLE `sets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `solicitudes_pareja`
--
ALTER TABLE `solicitudes_pareja`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `torneos`
--
ALTER TABLE `torneos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `fases`
--
ALTER TABLE `fases`
  ADD CONSTRAINT `fases_ibfk_1` FOREIGN KEY (`torneo_id`) REFERENCES `torneos` (`id`);

--
-- Filtros para la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  ADD CONSTRAINT `inscripciones_ibfk_1` FOREIGN KEY (`torneo_id`) REFERENCES `torneos` (`id`),
  ADD CONSTRAINT `inscripciones_ibfk_2` FOREIGN KEY (`pareja_id`) REFERENCES `parejas` (`id`);

--
-- Filtros para la tabla `inscripciones_individuales`
--
ALTER TABLE `inscripciones_individuales`
  ADD CONSTRAINT `fk_inscripciones_individuales_torneo` FOREIGN KEY (`torneo_id`) REFERENCES `torneos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_inscripciones_individuales_usuario` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `inscripciones_torneos`
--
ALTER TABLE `inscripciones_torneos`
  ADD CONSTRAINT `inscripciones_torneos_ibfk_1` FOREIGN KEY (`torneo_id`) REFERENCES `torneos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inscripciones_torneos_ibfk_2` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `parejas`
--
ALTER TABLE `parejas`
  ADD CONSTRAINT `parejas_ibfk_1` FOREIGN KEY (`jugador1_id`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `parejas_ibfk_2` FOREIGN KEY (`jugador2_id`) REFERENCES `usuarios` (`id`);

--
-- Filtros para la tabla `partidos`
--
ALTER TABLE `partidos`
  ADD CONSTRAINT `partidos_ibfk_1` FOREIGN KEY (`torneo_id`) REFERENCES `torneos` (`id`),
  ADD CONSTRAINT `partidos_ibfk_2` FOREIGN KEY (`fase_id`) REFERENCES `fases` (`id`),
  ADD CONSTRAINT `partidos_ibfk_3` FOREIGN KEY (`pareja1_id`) REFERENCES `parejas` (`id`),
  ADD CONSTRAINT `partidos_ibfk_4` FOREIGN KEY (`pareja2_id`) REFERENCES `parejas` (`id`);

--
-- Filtros para la tabla `sets`
--
ALTER TABLE `sets`
  ADD CONSTRAINT `sets_ibfk_1` FOREIGN KEY (`partido_id`) REFERENCES `partidos` (`id`);

--
-- Filtros para la tabla `solicitudes_pareja`
--
ALTER TABLE `solicitudes_pareja`
  ADD CONSTRAINT `fk_solicitudes_torneo` FOREIGN KEY (`torneo_id`) REFERENCES `torneos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_solicitudes_usuario_destino` FOREIGN KEY (`usuario_destino_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_solicitudes_usuario_origen` FOREIGN KEY (`usuario_origen_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `torneos`
--
ALTER TABLE `torneos`
  ADD CONSTRAINT `fk_creado_por` FOREIGN KEY (`creado_por`) REFERENCES `usuarios` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
