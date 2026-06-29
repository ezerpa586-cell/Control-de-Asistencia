-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 23-06-2026 a las 07:59:01
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `sistema_login`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asignaciones_personal`
--

CREATE TABLE `asignaciones_personal` (
  `id_asignacion` int(11) NOT NULL,
  `id_personal` int(11) NOT NULL,
  `id_materia` int(11) DEFAULT NULL,
  `dia_semana` enum('Lunes','Martes','Miércoles','Jueves','Viernes','Sábado') DEFAULT NULL,
  `id_horario` int(11) DEFAULT NULL,
  `id_grado` int(11) DEFAULT NULL,
  `id_periodo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `asignaciones_personal`
--

INSERT INTO `asignaciones_personal` (`id_asignacion`, `id_personal`, `id_materia`, `dia_semana`, `id_horario`, `id_grado`, `id_periodo`) VALUES
(9, 2, 3, NULL, NULL, NULL, 0),
(10, 2, 4, NULL, NULL, NULL, 0),
(27, 1, 3, 'Lunes', 1, 1, 2),
(28, 1, 4, 'Lunes', 2, 7, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `asistencias`
--

CREATE TABLE `asistencias` (
  `id_asistencia` int(11) NOT NULL,
  `id_personal` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `estado` varchar(100) DEFAULT NULL,
  `fecha_registro` datetime DEFAULT current_timestamp(),
  `hora_salida` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carga_familiar`
--

CREATE TABLE `carga_familiar` (
  `id_familiar` int(11) NOT NULL,
  `id_personal` int(11) NOT NULL,
  `cedula_familiar` varchar(20) DEFAULT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `parentesco` enum('Hijo/a','Cónyuge','Madre','Padre','Otros') NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `sexo` enum('Masculino','Femenino','Otro') DEFAULT NULL,
  `condicion_especial` varchar(100) DEFAULT 'Ninguna',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `carga_familiar`
--

INSERT INTO `carga_familiar` (`id_familiar`, `id_personal`, `cedula_familiar`, `nombre`, `apellido`, `parentesco`, `fecha_nacimiento`, `sexo`, `condicion_especial`, `fecha_registro`) VALUES
(1, 1, '29378273', 'José Alejandro', 'Rodríguez Perez', 'Hijo/a', '2009-02-12', 'Masculino', 'Ninguna', '2026-06-23 00:54:55');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `grados`
--

CREATE TABLE `grados` (
  `id_grado` int(11) NOT NULL,
  `grado_nombre` varchar(50) NOT NULL,
  `seccion` varchar(5) NOT NULL,
  `capacidad` int(11) DEFAULT 30,
  `id_docente_guia` int(11) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `grados`
--

INSERT INTO `grados` (`id_grado`, `grado_nombre`, `seccion`, `capacidad`, `id_docente_guia`, `fecha_registro`) VALUES
(1, '1er Año', 'A', 30, NULL, '2026-06-23 02:47:48'),
(2, '1er Año', 'B', 30, NULL, '2026-06-23 02:47:48'),
(3, '1er Año', 'C', 30, NULL, '2026-06-23 02:47:48'),
(4, '2do Año', 'A', 30, NULL, '2026-06-23 02:47:48'),
(5, '2do Año', 'B', 30, NULL, '2026-06-23 02:47:48'),
(6, '2do Año', 'C', 30, NULL, '2026-06-23 02:47:48'),
(7, '3er Año', 'A', 30, NULL, '2026-06-23 02:47:48'),
(8, '3er Año', 'B', 30, NULL, '2026-06-23 02:47:48'),
(9, '3er Año', 'C', 30, NULL, '2026-06-23 02:47:48'),
(10, '4to Año', 'A', 30, NULL, '2026-06-23 02:47:48'),
(11, '4to Año', 'B', 30, NULL, '2026-06-23 02:47:48'),
(12, '4to Año', 'C', 30, NULL, '2026-06-23 02:47:48'),
(13, '5to Año', 'A', 30, NULL, '2026-06-23 02:47:48'),
(14, '5to Año', 'B', 30, NULL, '2026-06-23 02:47:48'),
(15, '5to Año', 'C', 30, NULL, '2026-06-23 02:47:48');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `horarios`
--

CREATE TABLE `horarios` (
  `id_horario` int(11) NOT NULL,
  `nombre_horario` varchar(100) NOT NULL,
  `hora_entrada` time NOT NULL,
  `hora_salida` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `horarios`
--

INSERT INTO `horarios` (`id_horario`, `nombre_horario`, `hora_entrada`, `hora_salida`) VALUES
(1, '', '07:00:00', '07:45:00'),
(2, '', '07:45:00', '08:30:00'),
(3, '', '08:30:00', '09:15:00'),
(4, '', '09:15:00', '10:00:00'),
(5, '', '10:15:00', '11:00:00'),
(6, '', '11:00:00', '11:45:00'),
(7, '', '11:45:00', '12:30:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `horas_trabajadas`
--

CREATE TABLE `horas_trabajadas` (
  `id_hora` int(11) NOT NULL,
  `id_personal` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora_entrada` time NOT NULL,
  `hora_salida` time DEFAULT NULL,
  `total_horas` decimal(5,2) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `justificativos`
--

CREATE TABLE `justificativos` (
  `id` int(11) NOT NULL,
  `id_personal` int(11) NOT NULL,
  `causa` text NOT NULL,
  `archivo_adjunto` varchar(255) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `tipo_registro` varchar(50) DEFAULT 'FALTA'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `materias`
--

CREATE TABLE `materias` (
  `id_materia` int(11) NOT NULL,
  `nombre_materia` varchar(100) NOT NULL,
  `descripcion` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `materias`
--

INSERT INTO `materias` (`id_materia`, `nombre_materia`, `descripcion`) VALUES
(3, 'Programación', NULL),
(4, 'Soberanía', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `periodos`
--

CREATE TABLE `periodos` (
  `id_periodo` int(11) NOT NULL,
  `nombre_periodo` varchar(100) NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `estado` enum('Activo','Inactivo') DEFAULT 'Activo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `periodos`
--

INSERT INTO `periodos` (`id_periodo`, `nombre_periodo`, `fecha_inicio`, `fecha_fin`, `estado`) VALUES
(2, '2026 - 2027', '2026-06-22', '2027-07-22', 'Activo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personal`
--

CREATE TABLE `personal` (
  `id_personal` int(11) NOT NULL,
  `cedula` varchar(20) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `id_rol` int(11) NOT NULL,
  `nivel_academico` varchar(50) DEFAULT 'Bachiller',
  `sexo` enum('Masculino','Femenino','Otro') NOT NULL,
  `anios_servicio` date DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `correo` varchar(100) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `estado` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `personal`
--

INSERT INTO `personal` (`id_personal`, `cedula`, `nombre`, `apellido`, `id_rol`, `nivel_academico`, `sexo`, `anios_servicio`, `telefono`, `correo`, `fecha_registro`, `estado`) VALUES
(1, '31764488', 'Emanuel José', 'Zerpa Herrera', 1, 'Bachiller', 'Masculino', NULL, '04162801379', 'ezerpa586@gmail.com', '2026-06-22 23:25:52', 1),
(2, '31892712', 'Paola Valentina', 'Figuera Del Valle', 1, 'Bachiller', 'Femenino', '0000-00-00', '0424-8465628', 'paolafiguera2405@gmail.com', '2026-06-23 00:47:41', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles_personal`
--

CREATE TABLE `roles_personal` (
  `id_rol` int(11) NOT NULL,
  `nombre_rol` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles_personal`
--

INSERT INTO `roles_personal` (`id_rol`, `nombre_rol`) VALUES
(2, 'Administrativo'),
(1, 'Docente'),
(5, 'Madre Cocinera'),
(3, 'Obrero'),
(4, 'Vigilante');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `id_personal` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `usuario` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` varchar(50) NOT NULL DEFAULT 'Asistente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `asignaciones_personal`
--
ALTER TABLE `asignaciones_personal`
  ADD PRIMARY KEY (`id_asignacion`),
  ADD KEY `fk_asig_personal` (`id_personal`),
  ADD KEY `fk_asig_materia` (`id_materia`),
  ADD KEY `fk_asig_horario` (`id_horario`),
  ADD KEY `fk_asig_grado` (`id_grado`),
  ADD KEY `fk_asig_periodo` (`id_periodo`);

--
-- Indices de la tabla `asistencias`
--
ALTER TABLE `asistencias`
  ADD PRIMARY KEY (`id_asistencia`),
  ADD UNIQUE KEY `asistencia_unica` (`id_personal`,`fecha`);

--
-- Indices de la tabla `carga_familiar`
--
ALTER TABLE `carga_familiar`
  ADD PRIMARY KEY (`id_familiar`),
  ADD KEY `fk_familiar_personal` (`id_personal`);

--
-- Indices de la tabla `grados`
--
ALTER TABLE `grados`
  ADD PRIMARY KEY (`id_grado`),
  ADD KEY `fk_grados_docente` (`id_docente_guia`);

--
-- Indices de la tabla `horarios`
--
ALTER TABLE `horarios`
  ADD PRIMARY KEY (`id_horario`);

--
-- Indices de la tabla `horas_trabajadas`
--
ALTER TABLE `horas_trabajadas`
  ADD PRIMARY KEY (`id_hora`),
  ADD KEY `fk_horas_personal` (`id_personal`);

--
-- Indices de la tabla `justificativos`
--
ALTER TABLE `justificativos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_justificativos_personal` (`id_personal`);

--
-- Indices de la tabla `materias`
--
ALTER TABLE `materias`
  ADD PRIMARY KEY (`id_materia`);

--
-- Indices de la tabla `periodos`
--
ALTER TABLE `periodos`
  ADD PRIMARY KEY (`id_periodo`);

--
-- Indices de la tabla `personal`
--
ALTER TABLE `personal`
  ADD PRIMARY KEY (`id_personal`),
  ADD UNIQUE KEY `cedula` (`cedula`),
  ADD KEY `fk_personal_rol` (`id_rol`);

--
-- Indices de la tabla `roles_personal`
--
ALTER TABLE `roles_personal`
  ADD PRIMARY KEY (`id_rol`),
  ADD UNIQUE KEY `idx_nombre_rol` (`nombre_rol`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD KEY `fk_usuarios_personal` (`id_personal`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `asignaciones_personal`
--
ALTER TABLE `asignaciones_personal`
  MODIFY `id_asignacion` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de la tabla `asistencias`
--
ALTER TABLE `asistencias`
  MODIFY `id_asistencia` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `carga_familiar`
--
ALTER TABLE `carga_familiar`
  MODIFY `id_familiar` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `grados`
--
ALTER TABLE `grados`
  MODIFY `id_grado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `horarios`
--
ALTER TABLE `horarios`
  MODIFY `id_horario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `horas_trabajadas`
--
ALTER TABLE `horas_trabajadas`
  MODIFY `id_hora` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `justificativos`
--
ALTER TABLE `justificativos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `materias`
--
ALTER TABLE `materias`
  MODIFY `id_materia` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `periodos`
--
ALTER TABLE `periodos`
  MODIFY `id_periodo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `personal`
--
ALTER TABLE `personal`
  MODIFY `id_personal` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `roles_personal`
--
ALTER TABLE `roles_personal`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `asignaciones_personal`
--
ALTER TABLE `asignaciones_personal`
  ADD CONSTRAINT `fk_asig_grado` FOREIGN KEY (`id_grado`) REFERENCES `grados` (`id_grado`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_asig_horario` FOREIGN KEY (`id_horario`) REFERENCES `horarios` (`id_horario`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_asig_materia` FOREIGN KEY (`id_materia`) REFERENCES `materias` (`id_materia`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_asig_periodo` FOREIGN KEY (`id_periodo`) REFERENCES `periodos` (`id_periodo`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_asig_personal` FOREIGN KEY (`id_personal`) REFERENCES `personal` (`id_personal`) ON DELETE CASCADE;

--
-- Filtros para la tabla `asistencias`
--
ALTER TABLE `asistencias`
  ADD CONSTRAINT `fk_asistencias_personal` FOREIGN KEY (`id_personal`) REFERENCES `personal` (`id_personal`) ON DELETE CASCADE;

--
-- Filtros para la tabla `carga_familiar`
--
ALTER TABLE `carga_familiar`
  ADD CONSTRAINT `fk_familiar_personal` FOREIGN KEY (`id_personal`) REFERENCES `personal` (`id_personal`) ON DELETE CASCADE;

--
-- Filtros para la tabla `grados`
--
ALTER TABLE `grados`
  ADD CONSTRAINT `fk_grados_docente` FOREIGN KEY (`id_docente_guia`) REFERENCES `personal` (`id_personal`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `horas_trabajadas`
--
ALTER TABLE `horas_trabajadas`
  ADD CONSTRAINT `fk_horas_personal` FOREIGN KEY (`id_personal`) REFERENCES `personal` (`id_personal`) ON DELETE CASCADE;

--
-- Filtros para la tabla `justificativos`
--
ALTER TABLE `justificativos`
  ADD CONSTRAINT `fk_justificativos_personal` FOREIGN KEY (`id_personal`) REFERENCES `personal` (`id_personal`) ON DELETE CASCADE;

--
-- Filtros para la tabla `personal`
--
ALTER TABLE `personal`
  ADD CONSTRAINT `fk_personal_rol` FOREIGN KEY (`id_rol`) REFERENCES `roles_personal` (`id_rol`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `fk_usuarios_personal` FOREIGN KEY (`id_personal`) REFERENCES `personal` (`id_personal`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
