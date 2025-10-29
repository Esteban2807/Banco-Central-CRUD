-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 29-10-2025 a las 21:08:09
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
-- Base de datos: `ejemplo_banco`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `banco`
--

CREATE TABLE `banco` (
  `codigo` int(10) NOT NULL,
  `nombre` tinytext DEFAULT NULL,
  `codigo_transaccion` varchar(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci COMMENT='Esta es mi primera tabla en PHPmyadmin';

--
-- Volcado de datos para la tabla `banco`
--

INSERT INTO `banco` (`codigo`, `nombre`, `codigo_transaccion`) VALUES
(1, 'juan cami', 'abcd');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cajero`
--

CREATE TABLE `cajero` (
  `id` int(10) NOT NULL,
  `nombre` tinytext DEFAULT NULL,
  `usuario` tinytext DEFAULT NULL,
  `clave` text DEFAULT NULL,
  `estado` int(1) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci COMMENT='Esta es la tabla para el ejercicio cajero';

--
-- Volcado de datos para la tabla `cajero`
--

INSERT INTO `cajero` (`id`, `nombre`, `usuario`, `clave`, `estado`) VALUES
(1, 'Isabel Romero', 'isabelromer', 'hT4xQ9', 1),
(2, 'juan camilo', 'hernandegigi2727', 'qwedsa', 1),
(3, 'Verónica Paredes', 'veroparedes', 'Tq7Wx2', 1),
(4, 'Luis Cordero', 'lu_cordero', 'xY9rT6', 0),
(5, 'Ana Beltrán', 'anabeltran1', 'Rw8Lm4', 1),
(6, 'Felipe Vargas', 'felivargas', 'K7tWz9', 1),
(7, 'Claudia Moreno', 'cmoreno87', 'Pa4Tz2', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(200) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nombre` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `rol` int(11) NOT NULL,
  `f_creacion` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `password`, `nombre`, `email`, `rol`, `f_creacion`) VALUES
(1, 'admin', 'admin', 'Administrador', 'admin@gmail.com', 0, '2025-10-27'),
(2, 'lector', 'lector', 'Lector', 'lector@gmail.com', 2, '2025-10-27'),
(3, 'editor', 'editor', 'Editor', 'editor@gmail.com', 1, '2025-10-27'),
(4, 'lector1', 'lector1', 'Lector 1', 'lector1@gmail.com', 2, '2025-10-27');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `banco`
--
ALTER TABLE `banco`
  ADD PRIMARY KEY (`codigo`);

--
-- Indices de la tabla `cajero`
--
ALTER TABLE `cajero`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `banco`
--
ALTER TABLE `banco`
  MODIFY `codigo` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `cajero`
--
ALTER TABLE `cajero`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
