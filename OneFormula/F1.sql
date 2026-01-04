-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 04-11-2024 a las 20:12:06
-- Versión del servidor: 10.4.22-MariaDB
-- Versión de PHP: 8.0.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `info`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `campeones`
--

CREATE TABLE `campeones` (
  `id` int(11) NOT NULL,
  `nombre_campeon` varchar(255) NOT NULL,
  `año_campeonato` int(11) NOT NULL,
  `piloto_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `campeones`
--

INSERT INTO `campeones` (`id`, `nombre_campeon`, `año_campeonato`, `piloto_id`) VALUES
(1, 'Giuseppe Farina', 1950, 1),
(2, 'Juan Manuel Fangio', 1951, 2),
(3, 'Alberto Ascari', 1952, 3),
(4, 'Alberto Ascari', 1953, 3),
(5, 'Juan Manuel Fangio', 1954, 4),
(6, 'Juan Manuel Fangio', 1955, 4),
(7, 'Juan Manuel Fangio', 1956, 4),
(8, 'Juan Manuel Fangio', 1957, 4),
(9, 'Mike Hawthorn', 1958, 5),
(10, 'Jack Brabham', 1959, 6),
(11, 'Jack Brabham', 1960, 6),
(12, 'Phil Hill', 1961, 7),
(13, 'Graham Hill', 1962, 8),
(14, 'Jim Clark', 1963, 9),
(15, 'John Surtees', 1964, 10),
(16, 'Jim Clark', 1965, 9),
(17, 'Jack Brabham', 1966, 6),
(18, 'Denny Hulme', 1967, 11),
(19, 'Graham Hill', 1968, 8),
(20, 'Jackie Stewart', 1969, 12),
(21, 'Jochen Rindt', 1970, 13),
(22, 'Jackie Stewart', 1971, 12),
(23, 'Emerson Fittipaldi', 1972, 14),
(24, 'Jackie Stewart', 1973, 12),
(25, 'Emerson Fittipaldi', 1974, 14),
(26, 'Niki Lauda', 1975, 15),
(27, 'James Hunt', 1976, 16),
(28, 'Niki Lauda', 1977, 15),
(29, 'Mario Andretti', 1978, 17),
(30, 'Jody Scheckter', 1979, 18),
(31, 'Alan Jones', 1980, 19),
(32, 'Nelson Piquet', 1981, 20),
(33, 'Keke Rosberg', 1982, 21),
(34, 'Nelson Piquet', 1983, 20),
(35, 'Niki Lauda', 1984, 15),
(36, 'Alain Prost', 1985, 22),
(37, 'Alain Prost', 1986, 22),
(38, 'Nelson Piquet', 1987, 20),
(39, 'Ayrton Senna', 1988, 23),
(40, 'Alain Prost', 1989, 22),
(41, 'Ayrton Senna', 1990, 23),
(42, 'Ayrton Senna', 1991, 23),
(43, 'Nigel Mansell', 1992, 24),
(44, 'Alain Prost', 1993, 22),
(45, 'Michael Schumacher', 1994, 25),
(46, 'Michael Schumacher', 1995, 25),
(47, 'Damon Hill', 1996, 26),
(48, 'Jacques Villeneuve', 1997, 27),
(49, 'Mika Häkkinen', 1998, 28),
(50, 'Mika Häkkinen', 1999, 28),
(51, 'Michael Schumacher', 2000, 25),
(52, 'Michael Schumacher', 2001, 25),
(53, 'Michael Schumacher', 2002, 25),
(54, 'Michael Schumacher', 2003, 25),
(55, 'Michael Schumacher', 2004, 25),
(56, 'Fernando Alonso', 2005, 29),
(57, 'Fernando Alonso', 2006, 29),
(58, 'Kimi Räikkönen', 2007, 30),
(59, 'Lewis Hamilton', 2008, 31),
(60, 'Jenson Button', 2009, 32),
(61, 'Sebastian Vettel', 2010, 33),
(62, 'Sebastian Vettel', 2011, 33),
(63, 'Sebastian Vettel', 2012, 33),
(64, 'Sebastian Vettel', 2013, 33),
(65, 'Lewis Hamilton', 2014, 31),
(66, 'Lewis Hamilton', 2015, 31),
(67, 'Nico Rosberg', 2016, 32),
(68, 'Lewis Hamilton', 2017, 31),
(69, 'Lewis Hamilton', 2018, 31),
(70, 'Lewis Hamilton', 2019, 31),
(71, 'Lewis Hamilton', 2020, 31),
(72, 'Max Verstappen', 2021, 34),
(73, 'Max Verstappen', 2022, 34),
(74, 'Max Verstappen', 2023, 34),
(75, 'Max Verstappen', 2024, 34);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pilotos`
--

CREATE TABLE `pilotos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `apellidos` varchar(255) NOT NULL,
  `nacionalidad` varchar(100) NOT NULL,
  `escuderia` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Volcado de datos para la tabla `pilotos`
--

INSERT INTO `pilotos` (`id`, `nombre`, `apellidos`, `nacionalidad`, `escuderia`) VALUES
(1, 'Giuseppe', 'Farina', 'Italia', 'Alfa Romeo'),
(2, 'Juan Manuel', 'Fangio', 'Argentina', 'Alfa Romeo'),
(3, 'Alberto', 'Ascari', 'Italia', 'Ferrari'),
(4, 'Juan Manuel', 'Fangio', 'Argentina', 'Mercedes'),
(5, 'Mike', 'Hawthorn', 'Reino Unido', 'Ferrari'),
(6, 'Jack', 'Brabham', 'Australia', 'Cooper-Climax'),
(7, 'Phil', 'Hill', 'Estados Unidos', 'Ferrari'),
(8, 'Graham', 'Hill', 'Reino Unido', 'BRM'),
(9, 'Jim', 'Clark', 'Reino Unido', 'Lotus-Climax'),
(10, 'John', 'Surtees', 'Reino Unido', 'Ferrari'),
(11, 'Denny', 'Hulme', 'Nueva Zelanda', 'Brabham-Repco'),
(12, 'Jackie', 'Stewart', 'Reino Unido', 'Matra-Ford'),
(13, 'Jochen', 'Rindt', 'Austria', 'Lotus-Ford'),
(14, 'Emerson', 'Fittipaldi', 'Brasil', 'Lotus-Ford'),
(15, 'Niki', 'Lauda', 'Austria', 'Ferrari'),
(16, 'James', 'Hunt', 'Reino Unido', 'McLaren-Ford'),
(17, 'Mario', 'Andretti', 'Estados Unidos', 'Lotus-Ford'),
(18, 'Jody', 'Scheckter', 'Sudafrica', 'Ferrari'),
(19, 'Alan', 'Jones', 'Australia', 'Williams-Ford'),
(20, 'Nelson', 'Piquet', 'Brazil', 'Brabham-Ford'),
(21, 'Keke', 'Rosberg', 'Finlandia', 'Williams-Ford'),
(22, 'Alain', 'Prost', 'Francia', 'McLaren-TAG'),
(23, 'Ayrton', 'Senna', 'Brasil', 'McLaren-Honda'),
(24, 'Nigel', 'Mansell', 'Reino Unido', 'Williams-Renault'),
(25, 'Michael', 'Schumacher', 'Alemania', 'Ferrari'),
(26, 'Damon', 'Hill', 'Reino Unido', 'Williams-Renault'),
(27, 'Jacques', 'Villeneuve', 'Canada', 'Williams-Renault'),
(28, 'Mika', 'Häkkinen', 'Finlandia', 'McLaren-Mercedes'),
(29, 'Fernando', 'Alonso', 'España', 'Renault'),
(30, 'Kimi', 'Räikkönen', 'Finlandia', 'Ferrari'),
(31, 'Lewis', 'Hamilton', 'Reino Unido', 'Mercedes'),
(32, 'Nico', 'Rosberg', 'Alemania', 'Mercedes'),
(33, 'Sebastian', 'Vettel', 'Alemania', 'Red Bull-Renault'),
(34, 'Max', 'Verstappen', 'Paises Bajos', 'Red Bull Racing-RBPT');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `campeones`
--
ALTER TABLE `campeones`
  ADD PRIMARY KEY (`id`),
  ADD KEY `piloto_id` (`piloto_id`);

--
-- Indices de la tabla `pilotos`
--
ALTER TABLE `pilotos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `campeones`
--
ALTER TABLE `campeones`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT de la tabla `pilotos`
--
ALTER TABLE `pilotos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `campeones`
--
ALTER TABLE `campeones`
  ADD CONSTRAINT `campeones_ibfk_1` FOREIGN KEY (`piloto_id`) REFERENCES `pilotos` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
