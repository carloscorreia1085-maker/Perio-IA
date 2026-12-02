-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 21-06-2025 a las 16:14:19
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
-- Base de datos: `periodontitis`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `citas`
--

CREATE TABLE `citas` (
  `id_cita` int(11) NOT NULL,
  `id_tipo_estudio` int(11) NOT NULL,
  `fecha_hora_cita` datetime NOT NULL,
  `id_doctor_especialidad` int(11) NOT NULL,
  `id_paciente` int(11) NOT NULL,
  `id_estado_cita` int(11) NOT NULL,
  `motivo_cita` varchar(255) DEFAULT NULL,
  `duracion_minutos` int(11) DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `notas` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `doctor`
--

CREATE TABLE `doctor` (
  `id_doctor` int(11) NOT NULL,
  `nombre_doctor` varchar(255) NOT NULL,
  `apellido_doctor` varchar(255) NOT NULL,
  `genero_doctor` tinyint(1) DEFAULT NULL,
  `cedula_doctor` varchar(20) NOT NULL,
  `telefono_doctor` varchar(20) DEFAULT NULL,
  `email_doctor` varchar(255) DEFAULT NULL,
  `activo` tinyint(1) DEFAULT 1,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `doctor_especialidad`
--

CREATE TABLE `doctor_especialidad` (
  `id_doctor_especialidad` int(11) NOT NULL,
  `id_doctor` int(11) NOT NULL,
  `id_especialidad` int(11) NOT NULL,
  `fecha_asignacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `principal` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `especialidad`
--

CREATE TABLE `especialidad` (
  `id_especialidad` int(11) NOT NULL,
  `nombre_especialidad` varchar(255) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `area_medica` varchar(255) DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estados_cita`
--

CREATE TABLE `estados_cita` (
  `id_estado_cita` int(11) NOT NULL,
  `nombre_estado` varchar(255) NOT NULL,
  `requiere_confirmacion` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `paciente`
--

CREATE TABLE `paciente` (
  `id_paciente` int(11) NOT NULL,
  `nombre_paciente` varchar(255) NOT NULL,
  `apellido_paciente` varchar(255) NOT NULL,
  `telefono_paciente` varchar(20) DEFAULT NULL,
  `edad` int(11) DEFAULT NULL,
  `genero` varchar(20) DEFAULT NULL,
  `correo_paciente` varchar(255) DEFAULT NULL,
  `cedula_paciente` varchar(20) NOT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `diabetes_paciente` varchar(10) DEFAULT NULL COMMENT 'Diabetes del paciente (Sí/No)',
  `fumador_paciente` varchar(20) DEFAULT NULL COMMENT 'Hábitos de fumador (No fuma, Más de 10/día, Menos de 10/día)',
  `alergias_paciente` varchar(2500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `paciente`
--

INSERT INTO `paciente` (`id_paciente`, `nombre_paciente`, `apellido_paciente`, `telefono_paciente`, `edad`, `genero`, `correo_paciente`, `cedula_paciente`, `fecha_registro`, `diabetes_paciente`, `fumador_paciente`, `alergias_paciente`) VALUES
(71, 'Gustavo', 'Correia', '04242944781', 22, 'M', 'paciente@gmail.com', '30035349', '2025-05-02 04:17:15', NULL, NULL, NULL),
(72, 'Gustavo', 'Brandt', '04242944981', 22, 'M', 'paciente142225@gmail.com', '300353492', '2025-05-02 04:20:45', NULL, NULL, NULL),
(73, 'Pedro', 'Rodriguez', '0424294498111', 22, 'M', 'paciente14335@gmail.com', '30035349223223', '2025-05-02 05:01:37', NULL, NULL, NULL),
(74, 'Gustavo', 'Brandt', '042429449813', 22, 'M', 'paciente23@gmail.com', '30035343', '2025-05-10 14:55:45', NULL, NULL, NULL),
(75, 'Alejandro', 'Guatemala', '04242393857', 37, 'M', 'paciente108622@gmail.com', '3003534934333333', '2025-05-10 17:31:39', NULL, NULL, NULL),
(76, 'Pedro', 'Rodriguez', '0424294498178', 25, 'M', 'paciente725@gmail.com', '300353414', '2025-05-19 00:12:49', NULL, NULL, NULL),
(77, 'Genesis', 'Amarillo', '0424294478122', 23, 'F', 'paciente14@gmail.com', '300353493433', '2025-05-28 01:35:04', NULL, NULL, NULL),
(78, 'Pedro', 'loco', '042423393857', 33, 'M', 'paciente142225211@gmail.com', '3003539', '2025-05-29 20:54:41', NULL, NULL, NULL),
(79, 'Shifu', 'Brandt', '04242944981354', 22, 'M', 'pacientepo14@gmail.com', '29035349', '2025-05-29 23:41:04', NULL, NULL, NULL),
(80, 'Alejandro', 'Shifu', '04242944981333', 22, 'M', 'paciente1433@gmail.com', '3003534934', '2025-06-16 17:59:39', NULL, NULL, NULL),
(81, 'Carlos', 'Correia', '0424294498133', 22, 'M', 'paciente1433@gmail.com', '300353492122', '2025-06-16 18:15:31', 'No', 'No fuma', 'po'),
(82, 'Po', 'Tigresa', '04242944979223', 22, 'M', 'paciente142225@gmail.com33', '276569333', '2025-06-16 19:14:39', 'No', 'No fuma', '22');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `radiografia`
--

CREATE TABLE `radiografia` (
  `id_radiografia` int(11) NOT NULL,
  `id_paciente` int(11) NOT NULL,
  `ruta_archivo` varchar(255) NOT NULL,
  `fecha_subida` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `radiografia`
--

INSERT INTO `radiografia` (`id_radiografia`, `id_paciente`, `ruta_archivo`, `fecha_subida`) VALUES
(26, 72, 'uploads/radiografias/68145f6a2f509_72.jpg', '2025-05-02 02:00:10'),
(27, 72, 'uploads/radiografias/68145ff26f28a_72.jpg', '2025-05-02 02:02:26'),
(29, 72, 'uploads/radiografias/681f699f5f30f_72.jpg', '2025-05-10 10:58:39'),
(30, 72, 'uploads/radiografias/681f6a29cd539_72.jpg', '2025-05-10 11:00:57'),
(31, 72, 'uploads/radiografias/681f6a2f4e126_72.jpg', '2025-05-10 11:01:03'),
(32, 72, 'uploads/radiografias/681f6a73ca71c_72.jpg', '2025-05-10 11:02:11'),
(33, 72, 'uploads/radiografias/681f6aa97083c_72.jpg', '2025-05-10 11:03:05'),
(34, 72, 'uploads/radiografias/681f6ab7509b4_72.jpg', '2025-05-10 11:03:19'),
(35, 71, 'uploads/radiografias/681f6cb9f4044_71.jpg', '2025-05-10 11:11:54'),
(36, 71, 'uploads/radiografias/681f6d62c85d6_71.jpg', '2025-05-10 11:14:42'),
(37, 72, 'uploads/radiografias/681f6db7b3709_72.jpg', '2025-05-10 11:16:07'),
(38, 72, 'uploads/radiografias/681f6e42796ab_72.jpg', '2025-05-10 11:18:26'),
(39, 72, 'uploads/radiografias/681f6e69c039b_72.jpg', '2025-05-10 11:19:05'),
(40, 72, 'uploads/radiografias/681f6feaa5d6b_72.jpg', '2025-05-10 11:25:30'),
(41, 72, 'uploads/radiografias/681f70f7a8f1d_72.jpg', '2025-05-10 11:29:59'),
(42, 71, 'uploads/radiografias/681f713344325_71.jpg', '2025-05-10 11:30:59'),
(43, 74, 'uploads/radiografias/681f8b64aa943_74.jpg', '2025-05-10 13:22:44'),
(44, 75, 'uploads/radiografias/681fe6faa20e9_75.jpg', '2025-05-10 19:53:30'),
(45, 75, 'uploads/radiografias/682a77dff37b4_75.jpg', '2025-05-18 20:14:24'),
(46, 75, 'uploads/radiografias/682b5946b2dc2_75.jpg', '2025-05-19 12:16:06'),
(47, 76, 'uploads/radiografias/682bab67a5781_76.jpg', '2025-05-19 18:06:31'),
(48, 73, 'uploads/radiografias/683633f628266_73.jpg', '2025-05-27 17:51:50'),
(49, 75, 'uploads/radiografias/6836353442f91_75.jpg', '2025-05-27 17:57:08'),
(50, 72, 'uploads/radiografias/683636ff26530_72.jpg', '2025-05-27 18:04:47'),
(51, 75, 'uploads/radiografias/683639b37a5b7_75.jpg', '2025-05-27 18:16:19'),
(52, 75, 'uploads/radiografias/683639dd59fe2_75.jpg', '2025-05-27 18:17:01'),
(53, 76, 'uploads/radiografias/68365784d0b56_76.jpg', '2025-05-27 20:23:32'),
(54, 75, 'uploads/radiografias/6838eb8a2f811_75.jpg', '2025-05-29 19:19:38'),
(55, 77, 'uploads/radiografias/6838ed01f3416_77.jpg', '2025-05-29 19:25:53'),
(56, 78, 'uploads/radiografias/6838ed2a95324_78.jpg', '2025-05-29 19:26:34'),
(57, 78, 'uploads/radiografias/6838ed4d5a79c_78.jpg', '2025-05-29 19:27:09'),
(58, 75, 'uploads/radiografias/6838edc0cb9e6_75.jpg', '2025-05-29 19:29:04'),
(59, 71, 'uploads/radiografias/6838ee1acfc59_71.jpg', '2025-05-29 19:30:34'),
(60, 75, 'uploads/radiografias/6838eed9831d8_75.jpg', '2025-05-29 19:33:45'),
(61, 75, 'uploads/radiografias/6838eefb20c89_75.jpg', '2025-05-29 19:34:19'),
(62, 75, 'uploads/radiografias/6838f05fcd9be_75.jpg', '2025-05-29 19:40:15'),
(63, 75, 'uploads/radiografias/6838f0af38f4d_75.jpg', '2025-05-29 19:41:35'),
(64, 75, 'uploads/radiografias/6838f0d7b1b76_75.jpg', '2025-05-29 19:42:15'),
(65, 75, 'uploads/radiografias/6838f12550aa4_75.png', '2025-05-29 19:43:33'),
(66, 75, 'uploads/radiografias/6838fc10ada30_75.png', '2025-05-29 20:30:08'),
(67, 75, 'uploads/radiografias/6838fc52978e7_75.png', '2025-05-29 20:31:14'),
(68, 75, 'uploads/radiografias/6838fcb79e7f8_75.png', '2025-05-29 20:32:55'),
(69, 75, 'uploads/radiografias/6838fcf5bb592_75.jpg', '2025-05-29 20:33:57'),
(70, 75, 'uploads/radiografias/6838fd70585b2_75.png', '2025-05-29 20:36:00'),
(71, 75, 'uploads/radiografias/68390449f392e_75.png', '2025-05-29 21:05:14');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_estudio`
--

CREATE TABLE `tipo_estudio` (
  `id_tipo_estudio` int(11) NOT NULL,
  `nombre_estudio` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_formato`
--

CREATE TABLE `tipo_formato` (
  `id_tipo_formato` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `extension` varchar(10) DEFAULT NULL,
  `es_compresible` tinyint(1) DEFAULT 0,
  `max_tamanio_mb` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id_cita`),
  ADD KEY `id_tipo_estudio` (`id_tipo_estudio`),
  ADD KEY `id_doctor_especialidad` (`id_doctor_especialidad`),
  ADD KEY `id_paciente` (`id_paciente`),
  ADD KEY `id_estado_cita` (`id_estado_cita`);

--
-- Indices de la tabla `doctor`
--
ALTER TABLE `doctor`
  ADD PRIMARY KEY (`id_doctor`),
  ADD UNIQUE KEY `cedula_doctor` (`cedula_doctor`);

--
-- Indices de la tabla `doctor_especialidad`
--
ALTER TABLE `doctor_especialidad`
  ADD PRIMARY KEY (`id_doctor_especialidad`),
  ADD UNIQUE KEY `id_doctor` (`id_doctor`,`id_especialidad`),
  ADD KEY `id_especialidad` (`id_especialidad`);

--
-- Indices de la tabla `especialidad`
--
ALTER TABLE `especialidad`
  ADD PRIMARY KEY (`id_especialidad`),
  ADD UNIQUE KEY `nombre_especialidad` (`nombre_especialidad`);

--
-- Indices de la tabla `estados_cita`
--
ALTER TABLE `estados_cita`
  ADD PRIMARY KEY (`id_estado_cita`),
  ADD UNIQUE KEY `nombre_estado` (`nombre_estado`);

--
-- Indices de la tabla `paciente`
--
ALTER TABLE `paciente`
  ADD PRIMARY KEY (`id_paciente`),
  ADD UNIQUE KEY `cedula_paciente` (`cedula_paciente`);

--
-- Indices de la tabla `radiografia`
--
ALTER TABLE `radiografia`
  ADD PRIMARY KEY (`id_radiografia`),
  ADD KEY `id_paciente` (`id_paciente`);

--
-- Indices de la tabla `tipo_estudio`
--
ALTER TABLE `tipo_estudio`
  ADD PRIMARY KEY (`id_tipo_estudio`),
  ADD UNIQUE KEY `nombre_estudio` (`nombre_estudio`);

--
-- Indices de la tabla `tipo_formato`
--
ALTER TABLE `tipo_formato`
  ADD PRIMARY KEY (`id_tipo_formato`),
  ADD UNIQUE KEY `nombre` (`nombre`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `citas`
--
ALTER TABLE `citas`
  MODIFY `id_cita` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `doctor`
--
ALTER TABLE `doctor`
  MODIFY `id_doctor` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `doctor_especialidad`
--
ALTER TABLE `doctor_especialidad`
  MODIFY `id_doctor_especialidad` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `especialidad`
--
ALTER TABLE `especialidad`
  MODIFY `id_especialidad` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `estados_cita`
--
ALTER TABLE `estados_cita`
  MODIFY `id_estado_cita` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `paciente`
--
ALTER TABLE `paciente`
  MODIFY `id_paciente` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT de la tabla `radiografia`
--
ALTER TABLE `radiografia`
  MODIFY `id_radiografia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT de la tabla `tipo_estudio`
--
ALTER TABLE `tipo_estudio`
  MODIFY `id_tipo_estudio` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `tipo_formato`
--
ALTER TABLE `tipo_formato`
  MODIFY `id_tipo_formato` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `citas`
--
ALTER TABLE `citas`
  ADD CONSTRAINT `citas_ibfk_1` FOREIGN KEY (`id_tipo_estudio`) REFERENCES `tipo_estudio` (`id_tipo_estudio`) ON DELETE CASCADE,
  ADD CONSTRAINT `citas_ibfk_2` FOREIGN KEY (`id_doctor_especialidad`) REFERENCES `doctor_especialidad` (`id_doctor_especialidad`) ON DELETE CASCADE,
  ADD CONSTRAINT `citas_ibfk_3` FOREIGN KEY (`id_paciente`) REFERENCES `paciente` (`id_paciente`) ON DELETE CASCADE,
  ADD CONSTRAINT `citas_ibfk_4` FOREIGN KEY (`id_estado_cita`) REFERENCES `estados_cita` (`id_estado_cita`) ON DELETE CASCADE;

--
-- Filtros para la tabla `doctor_especialidad`
--
ALTER TABLE `doctor_especialidad`
  ADD CONSTRAINT `doctor_especialidad_ibfk_1` FOREIGN KEY (`id_doctor`) REFERENCES `doctor` (`id_doctor`) ON DELETE CASCADE,
  ADD CONSTRAINT `doctor_especialidad_ibfk_2` FOREIGN KEY (`id_especialidad`) REFERENCES `especialidad` (`id_especialidad`) ON DELETE CASCADE;

--
-- Filtros para la tabla `radiografia`
--
ALTER TABLE `radiografia`
  ADD CONSTRAINT `radiografia_ibfk_1` FOREIGN KEY (`id_paciente`) REFERENCES `paciente` (`id_paciente`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
