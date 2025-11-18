-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 18-11-2025 a las 02:12:07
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
-- Base de datos: `veterinaria`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `agendar_citas`
--

CREATE TABLE `agendar_citas` (
  `id_cita` int(11) NOT NULL,
  `dia` date NOT NULL,
  `hora` time NOT NULL,
  `especie` varchar(50) NOT NULL,
  `raza` varchar(50) NOT NULL,
  `edad` int(3) NOT NULL,
  `peso` decimal(5,2) NOT NULL,
  `sexo` enum('Macho','Hembra') NOT NULL,
  `id_usuario` int(18) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `agendar_citas`
--

INSERT INTO `agendar_citas` (`id_cita`, `dia`, `hora`, `especie`, `raza`, `edad`, `peso`, `sexo`, `id_usuario`) VALUES
(5, '2025-11-22', '12:00:00', 'Perro', 'BullDog', 9, 50.30, 'Hembra', 1),
(6, '2025-11-12', '09:00:00', 'Gato', 'Persa', 3, 15.30, 'Macho', 23),
(7, '2025-11-10', '15:00:00', 'Conejo', 'Mini Lop', 1, 3.50, 'Macho', 8),
(8, '2025-11-10', '13:00:00', 'Hamster', 'Dorado', 1, 1.02, 'Macho', 5),
(9, '2025-11-10', '11:00:00', 'Perro', 'Chihuahua', 4, 7.50, 'Macho', 23),
(10, '2025-11-13', '10:00:00', 'Perro', 'Akita', 3, 82.00, 'Hembra', 23),
(11, '2025-11-14', '08:00:00', 'Gato', 'Sin raza', 7, 8.30, 'Macho', 23),
(12, '2025-11-12', '12:00:00', 'Gato', 'Sin raza', 3, 6.70, 'Hembra', 8),
(13, '2025-11-11', '13:00:00', 'Gato', 'Gris', 8, 10.20, 'Hembra', 6),
(14, '2025-11-10', '14:00:00', 'Pez', 'Golden', 1, 0.10, 'Hembra', 6),
(15, '2025-11-20', '19:00:00', 'Pajaro', 'Loro', 5, 2.20, 'Macho', 22),
(16, '2025-11-18', '16:00:00', 'Perro', 'Husky', 5, 87.20, 'Hembra', 7);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `catalogo`
--

CREATE TABLE `catalogo` (
  `id_producto` int(11) NOT NULL,
  `nombre_prod` varchar(100) NOT NULL,
  `presentacion` varchar(200) NOT NULL,
  `disponibilidad` enum('Disponible','No Disponible') NOT NULL,
  `Imagen` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `catalogo`
--

INSERT INTO `catalogo` (`id_producto`, `nombre_prod`, `presentacion`, `disponibilidad`, `Imagen`) VALUES
(1, 'Maprelin', '50 ml - Solucion Inyectable', 'No Disponible', 'https://www.plmconnection.com/plmservices/VetSearchEngine/M%C3%A9xico/PEV1/sidef/384x512/bayer_maprelin.png'),
(2, 'Amoxin', 'Suspension 30 ml', 'Disponible', 'https://taypets.com/cdn/shop/products/Amoxin100.jpg?v=1653400931'),
(3, 'Enroxil', 'Solución Inyectable 5% - 250 ml', 'No Disponible', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTXrw9oBuklIC3cYkCMIFkXwMCcg0JZ_SFfJQ&s'),
(4, 'Jabon : \'Del Perro Consentido\'', '100 gr / 3.5 Oz.', 'No Disponible', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTbnQkgOZKeEZ5iytZ7i7wYDrs8wxuTrtfh7Q&s'),
(5, 'Felimazole', '100 tabletas de 2.5 mg ', 'No Disponible', 'https://estacionmascota.com/3558-medium_default/felimazole.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

CREATE TABLE `users` (
  `id_usuario` int(18) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `preg_recov` enum('primer_empleo','nombre_mascota','platillo_favorito','profesor_favorito','hospital_nacimiento','artista_favorito','lugar_vacaciones') NOT NULL,
  `respuesta_recov` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id_usuario`, `username`, `password`, `preg_recov`, `respuesta_recov`) VALUES
(1, 'user', '1234', 'nombre_mascota', 'Chiwis'),
(5, 'ivan_condado', 'narvaez', 'profesor_favorito', 'oratogod'),
(6, 'berenice2', 'cuamatzi', 'platillo_favorito', 'Pizza'),
(7, 'super_usuario', 'example1', 'profesor_favorito', 'Orato'),
(8, 'ale.gael11', 'jimenez', 'hospital_nacimiento', 'Clinica del IMSS xd'),
(9, 'jose.mendoza10', 'mendoza5', 'artista_favorito', 'Peso Pluma'),
(10, 'ivanp3', 'patas', 'lugar_vacaciones', 'en mi casa'),
(21, 'marco_gomez3', '1234', 'platillo_favorito', 'Suchi'),
(22, 'mate_maticas', 'sumas', 'lugar_vacaciones', 'Tepito'),
(23, 'salsa', 'roja', 'primer_empleo', 'Aviador'),
(24, 'aimep3', 'chiwis', 'primer_empleo', 'Adriana salte');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `agendar_citas`
--
ALTER TABLE `agendar_citas`
  ADD PRIMARY KEY (`id_cita`),
  ADD KEY `fk_cliente_cita` (`id_usuario`);

--
-- Indices de la tabla `catalogo`
--
ALTER TABLE `catalogo`
  ADD PRIMARY KEY (`id_producto`);

--
-- Indices de la tabla `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `agendar_citas`
--
ALTER TABLE `agendar_citas`
  MODIFY `id_cita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT de la tabla `catalogo`
--
ALTER TABLE `catalogo`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de la tabla `users`
--
ALTER TABLE `users`
  MODIFY `id_usuario` int(18) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `agendar_citas`
--
ALTER TABLE `agendar_citas`
  ADD CONSTRAINT `fk_cliente_cita` FOREIGN KEY (`id_usuario`) REFERENCES `users` (`id_usuario`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
