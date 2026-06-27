-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 26-06-2026 a las 08:11:14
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
-- Base de datos: `biblioteca`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `historial_cambios`
--

CREATE TABLE `historial_cambios` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `modulo` varchar(50) NOT NULL,
  `registro_id` int(11) NOT NULL,
  `accion` enum('INSERT','UPDATE','SOFT DELETE') NOT NULL,
  `fecha_hora` datetime DEFAULT current_timestamp(),
  `hash_anterior` varchar(64) DEFAULT NULL,
  `hash_nuevo` varchar(64) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `historial_cambios`
--

INSERT INTO `historial_cambios` (`id`, `usuario_id`, `modulo`, `registro_id`, `accion`, `fecha_hora`, `hash_anterior`, `hash_nuevo`) VALUES
(1, 1, 'Libros', 9, 'SOFT DELETE', '2026-06-26 03:31:25', '52a2d06568ed5dda8794157e5864b45276bc853969e0d387b598e65702e70e8f', NULL),
(2, 1, 'Libros', 8, 'UPDATE', '2026-06-26 03:31:39', '52a2d06568ed5dda8794157e5864b45276bc853969e0d387b598e65702e70e8f', 'd51801ec35932b78157cb4a43e0c7ce86648942d4579914bf1ea3a8a1cfd587d'),
(3, 1, 'Libros', 8, 'SOFT DELETE', '2026-06-26 03:31:45', 'd51801ec35932b78157cb4a43e0c7ce86648942d4579914bf1ea3a8a1cfd587d', NULL),
(4, 1, 'Libros', 1, 'UPDATE', '2026-06-26 03:42:26', 'fa19ff08efd186169eae2bbee674a53026d4a18875ae332ad114b632ad4b9b05', 'fa19ff08efd186169eae2bbee674a53026d4a18875ae332ad114b632ad4b9b05'),
(5, 1, 'Libros', 7, 'SOFT DELETE', '2026-06-26 03:42:44', '52a2d06568ed5dda8794157e5864b45276bc853969e0d387b598e65702e70e8f', NULL),
(6, 1, 'Libros', 1, 'UPDATE', '2026-06-26 02:51:50', 'fa19ff08efd186169eae2bbee674a53026d4a18875ae332ad114b632ad4b9b05', 'fa19ff08efd186169eae2bbee674a53026d4a18875ae332ad114b632ad4b9b05'),
(7, 1, 'Libros', 1, 'UPDATE', '2026-06-26 02:53:19', 'fa19ff08efd186169eae2bbee674a53026d4a18875ae332ad114b632ad4b9b05', 'fa19ff08efd186169eae2bbee674a53026d4a18875ae332ad114b632ad4b9b05'),
(8, 1, 'Libros', 1, 'UPDATE', '2026-06-26 02:54:10', 'fa19ff08efd186169eae2bbee674a53026d4a18875ae332ad114b632ad4b9b05', '7b76ef7d6886254265934abf11a1db43dc03caaffea8fb917ab56534797bc767'),
(9, 1, 'Libros', 1, 'UPDATE', '2026-06-26 02:54:46', '7b76ef7d6886254265934abf11a1db43dc03caaffea8fb917ab56534797bc767', 'fa19ff08efd186169eae2bbee674a53026d4a18875ae332ad114b632ad4b9b05');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `libros`
--

CREATE TABLE `libros` (
  `id` int(11) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `autor` varchar(100) NOT NULL,
  `editorial` varchar(100) DEFAULT NULL,
  `anio` int(11) DEFAULT NULL,
  `isbn` varchar(20) DEFAULT NULL,
  `hash_integridad` varchar(64) NOT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `libros`
--

INSERT INTO `libros` (`id`, `titulo`, `autor`, `editorial`, `anio`, `isbn`, `hash_integridad`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'jurassic park 2', 'Michaelc Crichton', 'Ballantine Books', 1990, '9780345538987', 'fa19ff08efd186169eae2bbee674a53026d4a18875ae332ad114b632ad4b9b05', NULL, '2026-06-26 03:15:56', '2026-06-26 03:07:05'),
(2, 'Cien años de soledad', 'Gabriel Garcia Marquez', 'Sudamericana', 2007, '9789500728249', '8a10130028736b73177cd4f1d7973405b9949c757d75e24848b57aa9a7ebf7c1', NULL, '2026-06-26 03:18:00', '2026-06-26 03:24:59'),
(3, 'La sombra del viento', 'Carlos Ruiz Zafon', 'Planeta', 2001, '97884008037392', '5b59f63f524747e247fc61cf4aa87e60a6680e17ca2dac8612706d4849796041', NULL, '2026-06-26 03:19:12', '2026-06-26 03:19:12'),
(4, 'Rayuela', 'Julio Cortazar', 'Alfaguera', 2013, '9788420414706', '4f89ae2e29b16ddb06b7f9d37902a1cc9a79032fef9bd87be905046ddf989a50', '2026-06-26 06:32:09', '2026-06-26 03:31:59', '2026-06-26 03:32:09'),
(5, 'El infinito en un junco', 'Irene Vallejo', 'Debolsillo', 2020, '9789877254273', '52a2d06568ed5dda8794157e5864b45276bc853969e0d387b598e65702e70e8f', NULL, '2026-06-26 03:34:53', '2026-06-26 03:34:53'),
(6, 'El infinito en un junco', 'Irene Vallejo', 'Debolsillo', 2020, '9789877254273', '52a2d06568ed5dda8794157e5864b45276bc853969e0d387b598e65702e70e8f', NULL, '2026-06-26 03:43:28', '2026-06-26 03:43:28'),
(7, 'El infinito en un junco', 'Irene Vallejo', 'Debolsillo', 2020, '9789877254273', '52a2d06568ed5dda8794157e5864b45276bc853969e0d387b598e65702e70e8f', '2026-06-26 06:42:44', '2026-06-26 03:43:56', '2026-06-26 03:42:44'),
(8, 'El infinito en un junco', 'Irene Vallejos', 'Debolsillo', 2020, '9789877254273', 'd51801ec35932b78157cb4a43e0c7ce86648942d4579914bf1ea3a8a1cfd587d', '2026-06-26 06:31:45', '2026-06-26 02:47:06', '2026-06-26 03:31:45'),
(9, 'El infinito en un junco', 'Irene Vallejo', 'Debolsillo', 2020, '9789877254273', '52a2d06568ed5dda8794157e5864b45276bc853969e0d387b598e65702e70e8f', '2026-06-26 06:31:25', '2026-06-26 02:58:26', '2026-06-26 03:31:25'),
(10, 'El infinito en un junco', 'Irene Vallejo', 'Debolsillo', 2020, '9789877254273', '52a2d06568ed5dda8794157e5864b45276bc853969e0d387b598e65702e70e8f', '2026-06-26 06:27:54', '2026-06-26 03:03:43', '2026-06-26 03:27:54'),
(11, 'El infinito en un junco', 'Irene Vallejo', 'Debolsillo', 2020, '9789877254273', '52a2d06568ed5dda8794157e5864b45276bc853969e0d387b598e65702e70e8f', '2026-06-26 06:30:57', '2026-06-26 03:03:46', '2026-06-26 03:30:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `password`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'admin', '764836', 'Administrador', '2026-06-26 03:00:23', '2026-06-26 03:00:23');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `historial_cambios`
--
ALTER TABLE `historial_cambios`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `libros`
--
ALTER TABLE `libros`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `usuario` (`usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `historial_cambios`
--
ALTER TABLE `historial_cambios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `libros`
--
ALTER TABLE `libros`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `historial_cambios`
--
ALTER TABLE `historial_cambios`
  ADD CONSTRAINT `historial_cambios_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
