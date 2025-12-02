-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 02-12-2025 a las 14:04:41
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
-- Base de datos: `shinrai_medical`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `citas`
--

CREATE TABLE `citas` (
  `id` int(11) NOT NULL,
  `paciente_id` int(11) NOT NULL,
  `medico_id` int(11) NOT NULL,
  `sede_id` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `motivo` text NOT NULL,
  `tipo_consulta` enum('Control Rutinario','Emergencia','Primera Consulta','Seguimiento') NOT NULL,
  `estado` enum('Pendiente','Confirmada','Atendido','Cancelado') DEFAULT 'Pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `citas`
--

INSERT INTO `citas` (`id`, `paciente_id`, `medico_id`, `sede_id`, `fecha`, `hora`, `motivo`, `tipo_consulta`, `estado`) VALUES
(1, 3, 2, 1, '2025-08-10', '09:00:00', 'Dolor de pecho', 'Emergencia', 'Atendido'),
(2, 5, 2, 1, '2025-08-12', '10:00:00', 'Chequeo', 'Control Rutinario', 'Atendido'),
(3, 6, 2, 1, '2025-08-15', '11:00:00', 'Consulta general', 'Primera Consulta', 'Atendido'),
(4, 3, 2, 1, '2025-09-05', '09:00:00', 'Revision resultados', 'Seguimiento', 'Atendido'),
(5, 5, 2, 1, '2025-09-20', '16:00:00', 'Presion alta', 'Control Rutinario', 'Atendido'),
(6, 3, 2, 1, '2025-10-02', '10:00:00', 'Alergia', 'Primera Consulta', 'Atendido'),
(7, 6, 2, 1, '2025-10-15', '11:00:00', 'Desmayo', 'Emergencia', 'Atendido'),
(8, 5, 2, 1, '2025-10-30', '12:00:00', 'Control anual', 'Control Rutinario', 'Atendido'),
(9, 3, 2, 1, '2025-11-10', '09:00:00', 'Control de presión arterial', 'Control Rutinario', 'Pendiente'),
(10, 1, 2, 1, '2025-11-10', '10:30:00', 'Seguimiento post-operatorio', 'Seguimiento', 'Pendiente'),
(11, 2, 2, 1, '2025-11-10', '11:00:00', 'Consulta general - Primera vez', 'Primera Consulta', 'Atendido'),
(12, 3, 2, 1, '2025-11-15', '10:30:00', 'Control de presión arterial', 'Control Rutinario', 'Confirmada'),
(13, 3, 4, 1, '2025-11-22', '14:00:00', 'Consulta general dermatológica', 'Control Rutinario', 'Pendiente'),
(14, 3, 2, 2, '2025-11-01', '08:00:00', 'Cita Puno', 'Control Rutinario', 'Atendido'),
(15, 3, 2, 2, '2025-11-02', '09:00:00', 'Cita Puno 2', 'Emergencia', 'Atendido'),
(16, 3, 2, 3, '2025-11-03', '10:00:00', 'Cita Moquegua', 'Primera Consulta', 'Atendido'),
(17, 3, 2, 4, '2025-11-04', '11:00:00', 'Cita Tacna', 'Seguimiento', 'Atendido');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `perfil_admin`
--

CREATE TABLE `perfil_admin` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `cargo` varchar(100) DEFAULT 'Administrador'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `perfil_admin`
--

INSERT INTO `perfil_admin` (`id`, `usuario_id`, `nombres`, `apellidos`, `cargo`) VALUES
(1, 1, 'Laura Patricia', 'Mamani Gomez', 'Administrador General');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `perfil_medico`
--

CREATE TABLE `perfil_medico` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `especialidad` varchar(100) NOT NULL,
  `cmp` varchar(20) NOT NULL,
  `sede_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `perfil_medico`
--

INSERT INTO `perfil_medico` (`id`, `usuario_id`, `nombres`, `apellidos`, `especialidad`, `cmp`, `sede_id`) VALUES
(1, 2, 'Carlos Andrés', 'Pérez Mamani', 'Cardiología', 'CMP-12345', 1),
(2, 4, 'Ana', 'Torres', 'Dermatología', 'CMP-67890', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `perfil_paciente`
--

CREATE TABLE `perfil_paciente` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `nombres` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `dni` varchar(20) NOT NULL,
  `numero_historia` varchar(20) NOT NULL,
  `fecha_nacimiento` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `perfil_paciente`
--

INSERT INTO `perfil_paciente` (`id`, `usuario_id`, `nombres`, `apellidos`, `dni`, `numero_historia`, `fecha_nacimiento`) VALUES
(1, 3, 'María Elena', 'González Paz', '45123789', 'HC-2024-001234', '1980-05-15'),
(2, 5, 'Juan Carlos', 'Pérez López', '32456789', 'HC-2024-001567', '1962-08-20'),
(3, 6, 'Ana Sofía', 'Martínez Rojas', '41234567', 'HC-2024-002134', '1987-02-10');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `recetas`
--

CREATE TABLE `recetas` (
  `id` int(11) NOT NULL,
  `cita_id` int(11) NOT NULL,
  `diagnostico` text NOT NULL,
  `medicamentos` text NOT NULL,
  `fecha_emision` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `recetas`
--

INSERT INTO `recetas` (`id`, `cita_id`, `diagnostico`, `medicamentos`, `fecha_emision`) VALUES
(1, 1, 'Hipertension Leve', 'Losartán 50mg', '2025-11-29 13:15:01'),
(2, 2, 'Chequeo General', 'Vitaminas B12', '2025-11-29 13:15:01'),
(3, 3, 'Gripe Estacional', 'Paracetamol 500mg', '2025-11-29 13:15:01');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `nombre`) VALUES
(1, 'admin'),
(2, 'medico'),
(3, 'paciente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sedes`
--

CREATE TABLE `sedes` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `direccion` varchar(200) DEFAULT NULL,
  `estado_sync` enum('En Linea','Sincronizando','Sin Conexion') DEFAULT 'En Linea'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `sedes`
--

INSERT INTO `sedes` (`id`, `nombre`, `direccion`, `estado_sync`) VALUES
(1, 'Sede Shinrai - Arequipa', NULL, 'En Linea'),
(2, 'Sede Shinrai - Puno', NULL, 'En Linea'),
(3, 'Sede Shinrai - Moquegua', NULL, 'Sincronizando'),
(4, 'Sede Shinrai - Tacna', NULL, 'Sin Conexion');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `rol_id` int(11) NOT NULL,
  `avatar` varchar(100) DEFAULT 'default.png',
  `estado` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `password`, `email`, `rol_id`, `avatar`, `estado`, `created_at`) VALUES
(1, 'admin', '12345', 'l.mamani@hospitalshinrai.pe', 1, 'admin_laura.jpg', 1, '2025-11-29 13:15:00'),
(2, 'medico', '12345', 'carlos.perez@shinrai.com', 2, 'doc_carlos.jpg', 1, '2025-11-29 13:15:00'),
(3, 'paciente', '12345', 'maria.rodriguez@gmail.com', 3, 'pac_maria.jpg', 1, '2025-11-29 13:15:00'),
(4, 'doc2', '123', 'ana.torres@shinrai.com', 2, 'default.png', 1, '2025-11-29 13:15:00'),
(5, 'pac2', '123', 'juan.perez@gmail.com', 3, 'default.png', 1, '2025-11-29 13:15:00'),
(6, 'pac3', '123', 'luisa.m@gmail.com', 3, 'default.png', 1, '2025-11-29 13:15:00');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `citas`
--
ALTER TABLE `citas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sede_id` (`sede_id`);

--
-- Indices de la tabla `perfil_admin`
--
ALTER TABLE `perfil_admin`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `perfil_medico`
--
ALTER TABLE `perfil_medico`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`),
  ADD KEY `sede_id` (`sede_id`);

--
-- Indices de la tabla `perfil_paciente`
--
ALTER TABLE `perfil_paciente`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `recetas`
--
ALTER TABLE `recetas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cita_id` (`cita_id`);

--
-- Indices de la tabla `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `sedes`
--
ALTER TABLE `sedes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD KEY `rol_id` (`rol_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `citas`
--
ALTER TABLE `citas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT de la tabla `perfil_admin`
--
ALTER TABLE `perfil_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `perfil_medico`
--
ALTER TABLE `perfil_medico`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `perfil_paciente`
--
ALTER TABLE `perfil_paciente`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `recetas`
--
ALTER TABLE `recetas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `sedes`
--
ALTER TABLE `sedes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `citas`
--
ALTER TABLE `citas`
  ADD CONSTRAINT `citas_ibfk_1` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id`);

--
-- Filtros para la tabla `perfil_admin`
--
ALTER TABLE `perfil_admin`
  ADD CONSTRAINT `perfil_admin_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `perfil_medico`
--
ALTER TABLE `perfil_medico`
  ADD CONSTRAINT `perfil_medico_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `perfil_medico_ibfk_2` FOREIGN KEY (`sede_id`) REFERENCES `sedes` (`id`);

--
-- Filtros para la tabla `perfil_paciente`
--
ALTER TABLE `perfil_paciente`
  ADD CONSTRAINT `perfil_paciente_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `recetas`
--
ALTER TABLE `recetas`
  ADD CONSTRAINT `recetas_ibfk_1` FOREIGN KEY (`cita_id`) REFERENCES `citas` (`id`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`rol_id`) REFERENCES `roles` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
