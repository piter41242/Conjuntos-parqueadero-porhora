-- phpMyAdmin SQL Dump
-- version 4.7.4
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 24-11-2025 a las 02:02:30
-- Versión del servidor: 10.1.28-MariaDB
-- Versión de PHP: 7.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `porhora`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `buzon`
--

CREATE TABLE `buzon` (
  `id` int(11) NOT NULL,
  `asunto` text NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apartamento` varchar(20) NOT NULL,
  `torre` varchar(20) NOT NULL,
  `estado` int(11) NOT NULL,
  `recibe` varchar(30) DEFAULT NULL,
  `fechaIngreso` datetime DEFAULT NULL,
  `fechaEntrega` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cliente`
--

CREATE TABLE `cliente` (
  `idCliente` int(255) NOT NULL,
  `nit` varchar(50) DEFAULT NULL,
  `nombre` varchar(50) NOT NULL,
  `direccion` varchar(60) DEFAULT NULL,
  `telefono` varchar(30) NOT NULL,
  `correo` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `cliente`
--

INSERT INTO `cliente` (`idCliente`, `nit`, `nombre`, `direccion`, `telefono`, `correo`) VALUES
(1, 'N/A', 'Cliente Casual', 'N/A', 'N/A', 'N/A');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalleentrada`
--

CREATE TABLE `detalleentrada` (
  `idDetalle` int(11) NOT NULL,
  `fechaEntrada` datetime DEFAULT NULL,
  `fechaSalida` datetime DEFAULT NULL,
  `entrada` int(255) NOT NULL,
  `estado` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `entrada`
--

CREATE TABLE `entrada` (
  `idEntrada` int(255) NOT NULL,
  `fechaInicio` datetime NOT NULL,
  `fechaFin` datetime DEFAULT NULL,
  `multa` double DEFAULT NULL,
  `diasMora` int(11) DEFAULT NULL,
  `total` double DEFAULT NULL,
  `pagacon` double DEFAULT NULL,
  `cambio` double DEFAULT NULL,
  `vehiculo` int(255) NOT NULL,
  `tarifa` int(11) NOT NULL,
  `modopago` int(11) NOT NULL,
  `estadoentrada` int(11) NOT NULL,
  `usuario` int(255) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `apartamento` varchar(20) DEFAULT NULL,
  `torre` varchar(20) DEFAULT NULL,
  `tiempo` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `entrada`
--

INSERT INTO `entrada` (`idEntrada`, `fechaInicio`, `fechaFin`, `multa`, `diasMora`, `total`, `pagacon`, `cambio`, `vehiculo`, `tarifa`, `modopago`, `estadoentrada`, `usuario`, `nombre`, `apartamento`, `torre`, `tiempo`) VALUES
(1, '2025-11-17 11:08:50', '2025-11-17 23:07:20', 5000, NULL, 16500, 21500, 0, 1, 2, 1, 1, 3, 'FRANCY', '303', 'C', NULL),
(2, '2025-11-17 11:10:09', '2025-11-17 12:10:43', 0, NULL, 1500, 1500, 0, 2, 5, 1, 1, 3, 'PEDRO', '302', 'A', NULL),
(3, '2025-11-17 12:14:08', NULL, NULL, NULL, NULL, NULL, NULL, 1, 2, 1, 1, 3, 'PEDRO', '303', 'C', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estado`
--

CREATE TABLE `estado` (
  `idEstado` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `estado`
--

INSERT INTO `estado` (`idEstado`, `nombre`) VALUES
(1, 'Activo'),
(2, 'Bloqueado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estadodetalle`
--

CREATE TABLE `estadodetalle` (
  `idEstado` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `estadodetalle`
--

INSERT INTO `estadodetalle` (`idEstado`, `nombre`) VALUES
(1, 'AL dia'),
(2, 'Deuda');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `estadoentrada`
--

CREATE TABLE `estadoentrada` (
  `idEstado` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `estadoentrada`
--

INSERT INTO `estadoentrada` (`idEstado`, `nombre`) VALUES
(1, 'AL dia'),
(2, 'Deuda');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gastos`
--

CREATE TABLE `gastos` (
  `idGasto` int(255) NOT NULL,
  `fecha` datetime NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `valor` double NOT NULL,
  `usuario` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `gastos`
--

INSERT INTO `gastos` (`idGasto`, `fecha`, `nombre`, `valor`, `usuario`) VALUES
(1, '2025-11-14 22:15:50', 'PITER', 8500, 3),
(2, '2025-11-14 22:15:55', 'PITER', 8500, 3),
(3, '2025-11-14 22:16:09', 'EMPANADA', 8500, 3),
(4, '2025-11-14 22:38:44', 'socoda', 2000, 3),
(5, '2025-11-14 22:41:28', 'sopa', 3000, 3),
(6, '2025-11-14 22:41:36', 'sopa', 3000, 3),
(7, '2025-11-14 22:46:04', 't', 1000, 3),
(8, '2025-11-14 22:47:41', 'tr', 1000, 3),
(9, '2025-11-17 12:33:54', 'empanada', 2000, 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `modopago`
--

CREATE TABLE `modopago` (
  `idModopago` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `modopago`
--

INSERT INTO `modopago` (`idModopago`, `nombre`) VALUES
(1, 'Efectivo'),
(2, 'Credito'),
(3, 'Nequi'),
(4, 'Daviplata'),
(5, 'PSE'),
(6, 'Mercado Pago'),
(7, 'Cheque'),
(8, 'Tarjeta');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `negocio`
--

CREATE TABLE `negocio` (
  `idNegocio` int(255) NOT NULL,
  `nit` varchar(50) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `direccion` varchar(60) NOT NULL,
  `telefono` varchar(30) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `logo` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `negocio`
--

INSERT INTO `negocio` (`idNegocio`, `nit`, `nombre`, `direccion`, `telefono`, `correo`, `logo`) VALUES
(1, '80048332-9', 'Evensoft', 'Kr 10 # 21-06 Loc 135', '3224758988/3155449971', 'evensoft41242@gmail.com', '../../archivos/Evensoft/Evensoft.png'),
(3, '901068224-4', 'C.R. Bosque de Alsacia Etapa 1', 'Cr 78 # 11c 21', '0', 'alsacia@gmail.com', '../../archivos/C.R. Bosque de Alsacia Etapa 1/logo.png');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permiso`
--

CREATE TABLE `permiso` (
  `idPermiso` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `permiso`
--

INSERT INTO `permiso` (`idPermiso`, `nombre`) VALUES
(1, 'Desarrollador'),
(2, 'Administrador'),
(3, 'Vendedor');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tarifa`
--

CREATE TABLE `tarifa` (
  `idTarifa` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `tipoVehiculo` int(11) NOT NULL,
  `valor` double NOT NULL,
  `tipotarifa` int(11) DEFAULT NULL,
  `imagen` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `tarifa`
--

INSERT INTO `tarifa` (`idTarifa`, `nombre`, `tipoVehiculo`, `valor`, `tipotarifa`, `imagen`) VALUES
(1, 'Carro Minuto', 1, 77, 1, '../../archivos/Carro Minuto/Carro Minuto.jpg'),
(2, 'Carro Hora', 1, 1500, 2, '../../archivos/Carro Hora/Carro Hora.jpg'),
(3, 'Carro Dia', 1, 8000, 3, '../../archivos/Carro Dia/Carro Dia.jpg'),
(4, 'Moto Minuto', 2, 47, 1, '../../archivos/Moto Minuto/Moto Minuto.jpg'),
(5, 'Moto Hora', 2, 1500, 2, '../../archivos/Moto Hora/MotoHora.jpg'),
(6, 'Moto Dia', 2, 6000, 3, '../../archivos/Moto Dia/Moto Dia.jpg'),
(7, 'Moto Mes', 2, 40000, 5, '../../archivos/Moto Mes/Moto Mes.jpg'),
(8, 'Mes 24 Horas', 2, 70000, 5, '../../archivos/Mes 24 Horas/Mes 24 Horas.jpg'),
(9, 'Bici Minuto', 3, 10, 1, '../../archivos/Bici Minuto/Bici Minuto.png'),
(10, 'Bici Dia', 3, 3000, 3, '../../archivos/Bici Dia/Bici Dia.jpg'),
(11, 'EXTRA', 4, 0, 7, '../../archivos/EXTRA/EXTRA.jpg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipotarifa`
--

CREATE TABLE `tipotarifa` (
  `idTipo` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `tipotarifa`
--

INSERT INTO `tipotarifa` (`idTipo`, `nombre`) VALUES
(1, 'Minuto'),
(2, 'Hora'),
(3, 'Dia'),
(4, 'Noche'),
(5, 'Mes'),
(6, '15 Dias'),
(7, 'Extras');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipovehiculo`
--

CREATE TABLE `tipovehiculo` (
  `idTipovehiculo` int(11) NOT NULL,
  `nombre` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `tipovehiculo`
--

INSERT INTO `tipovehiculo` (`idTipovehiculo`, `nombre`) VALUES
(1, 'Carro'),
(2, 'Moto'),
(3, 'Bicicletas'),
(4, 'Chazas'),
(5, 'Camiones'),
(6, 'Camionetas');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuario`
--

CREATE TABLE `usuario` (
  `idUsuario` int(255) NOT NULL,
  `nombre` varchar(50) NOT NULL,
  `usuario` varchar(100) NOT NULL,
  `clave` varchar(255) NOT NULL,
  `direccion` varchar(60) DEFAULT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `permiso` int(11) NOT NULL,
  `negocio` int(255) NOT NULL,
  `estado` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `usuario`
--

INSERT INTO `usuario` (`idUsuario`, `nombre`, `usuario`, `clave`, `direccion`, `telefono`, `permiso`, `negocio`, `estado`) VALUES
(1, 'Evensoft', 'evensoft', '$2y$10$djkC0Gl3Z8LWEZVFYzHBIeaswwuqyI5MjpEAP0CAYFHPntnDUAacO', 'cr 10 # 21-06', '3224758988', 1, 1, 1),
(2, 'Administrador', 'admin', '$2y$10$djkC0Gl3Z8LWEZVFYzHBIeaswwuqyI5MjpEAP0CAYFHPntnDUAacO', 'cr 10 # 21-06', '3224758988', 2, 1, 1),
(3, 'Piter', 'piter', '$2y$10$l9oYrNFWBUtdgVCcVhfpLODTTNqrdTVN8GfoGA.CoJZjWlp3D7u3.', 'cr 10 # 21-06', '3224758988', 3, 1, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `vehiculo`
--

CREATE TABLE `vehiculo` (
  `idVehiculo` int(255) NOT NULL,
  `placa` varchar(50) NOT NULL,
  `modelo` varchar(50) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `cliente` int(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `vehiculo`
--

INSERT INTO `vehiculo` (`idVehiculo`, `placa`, `modelo`, `color`, `cliente`) VALUES
(1, 'ASD123', '', '', 1),
(2, 'TYQK', '', '', 1);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `buzon`
--
ALTER TABLE `buzon`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `cliente`
--
ALTER TABLE `cliente`
  ADD PRIMARY KEY (`idCliente`);

--
-- Indices de la tabla `detalleentrada`
--
ALTER TABLE `detalleentrada`
  ADD PRIMARY KEY (`idDetalle`),
  ADD KEY `entrada` (`entrada`),
  ADD KEY `estado` (`estado`);

--
-- Indices de la tabla `entrada`
--
ALTER TABLE `entrada`
  ADD PRIMARY KEY (`idEntrada`),
  ADD KEY `vehiculo` (`vehiculo`),
  ADD KEY `tarifa` (`tarifa`),
  ADD KEY `modopago` (`modopago`),
  ADD KEY `estadoentrada` (`estadoentrada`),
  ADD KEY `usuario` (`usuario`);

--
-- Indices de la tabla `estado`
--
ALTER TABLE `estado`
  ADD PRIMARY KEY (`idEstado`);

--
-- Indices de la tabla `estadodetalle`
--
ALTER TABLE `estadodetalle`
  ADD PRIMARY KEY (`idEstado`);

--
-- Indices de la tabla `estadoentrada`
--
ALTER TABLE `estadoentrada`
  ADD PRIMARY KEY (`idEstado`);

--
-- Indices de la tabla `gastos`
--
ALTER TABLE `gastos`
  ADD PRIMARY KEY (`idGasto`),
  ADD KEY `usuario` (`usuario`);

--
-- Indices de la tabla `modopago`
--
ALTER TABLE `modopago`
  ADD PRIMARY KEY (`idModopago`);

--
-- Indices de la tabla `negocio`
--
ALTER TABLE `negocio`
  ADD PRIMARY KEY (`idNegocio`);

--
-- Indices de la tabla `permiso`
--
ALTER TABLE `permiso`
  ADD PRIMARY KEY (`idPermiso`);

--
-- Indices de la tabla `tarifa`
--
ALTER TABLE `tarifa`
  ADD PRIMARY KEY (`idTarifa`),
  ADD KEY `tipoVehiculo` (`tipoVehiculo`),
  ADD KEY `tipotarifa` (`tipotarifa`);

--
-- Indices de la tabla `tipotarifa`
--
ALTER TABLE `tipotarifa`
  ADD PRIMARY KEY (`idTipo`);

--
-- Indices de la tabla `tipovehiculo`
--
ALTER TABLE `tipovehiculo`
  ADD PRIMARY KEY (`idTipovehiculo`);

--
-- Indices de la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD PRIMARY KEY (`idUsuario`),
  ADD KEY `permiso` (`permiso`),
  ADD KEY `negocio` (`negocio`),
  ADD KEY `estado` (`estado`);

--
-- Indices de la tabla `vehiculo`
--
ALTER TABLE `vehiculo`
  ADD PRIMARY KEY (`idVehiculo`),
  ADD KEY `cliente` (`cliente`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `buzon`
--
ALTER TABLE `buzon`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `cliente`
--
ALTER TABLE `cliente`
  MODIFY `idCliente` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `detalleentrada`
--
ALTER TABLE `detalleentrada`
  MODIFY `idDetalle` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `entrada`
--
ALTER TABLE `entrada`
  MODIFY `idEntrada` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `estado`
--
ALTER TABLE `estado`
  MODIFY `idEstado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `estadodetalle`
--
ALTER TABLE `estadodetalle`
  MODIFY `idEstado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `estadoentrada`
--
ALTER TABLE `estadoentrada`
  MODIFY `idEstado` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `gastos`
--
ALTER TABLE `gastos`
  MODIFY `idGasto` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT de la tabla `modopago`
--
ALTER TABLE `modopago`
  MODIFY `idModopago` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `negocio`
--
ALTER TABLE `negocio`
  MODIFY `idNegocio` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `permiso`
--
ALTER TABLE `permiso`
  MODIFY `idPermiso` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `tarifa`
--
ALTER TABLE `tarifa`
  MODIFY `idTarifa` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `tipotarifa`
--
ALTER TABLE `tipotarifa`
  MODIFY `idTipo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `tipovehiculo`
--
ALTER TABLE `tipovehiculo`
  MODIFY `idTipovehiculo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `usuario`
--
ALTER TABLE `usuario`
  MODIFY `idUsuario` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `vehiculo`
--
ALTER TABLE `vehiculo`
  MODIFY `idVehiculo` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalleentrada`
--
ALTER TABLE `detalleentrada`
  ADD CONSTRAINT `detalleentrada_ibfk_1` FOREIGN KEY (`entrada`) REFERENCES `entrada` (`idEntrada`),
  ADD CONSTRAINT `detalleentrada_ibfk_2` FOREIGN KEY (`estado`) REFERENCES `estadodetalle` (`idEstado`);

--
-- Filtros para la tabla `entrada`
--
ALTER TABLE `entrada`
  ADD CONSTRAINT `entrada_ibfk_1` FOREIGN KEY (`vehiculo`) REFERENCES `vehiculo` (`idVehiculo`),
  ADD CONSTRAINT `entrada_ibfk_2` FOREIGN KEY (`tarifa`) REFERENCES `tarifa` (`idTarifa`),
  ADD CONSTRAINT `entrada_ibfk_3` FOREIGN KEY (`modopago`) REFERENCES `modopago` (`idModopago`),
  ADD CONSTRAINT `entrada_ibfk_4` FOREIGN KEY (`estadoentrada`) REFERENCES `estadoentrada` (`idEstado`),
  ADD CONSTRAINT `entrada_ibfk_5` FOREIGN KEY (`usuario`) REFERENCES `usuario` (`idUsuario`);

--
-- Filtros para la tabla `gastos`
--
ALTER TABLE `gastos`
  ADD CONSTRAINT `gastos_ibfk_1` FOREIGN KEY (`usuario`) REFERENCES `usuario` (`idUsuario`);

--
-- Filtros para la tabla `tarifa`
--
ALTER TABLE `tarifa`
  ADD CONSTRAINT `tarifa_ibfk_1` FOREIGN KEY (`tipoVehiculo`) REFERENCES `tipovehiculo` (`idTipovehiculo`),
  ADD CONSTRAINT `tarifa_ibfk_2` FOREIGN KEY (`tipotarifa`) REFERENCES `tipotarifa` (`idTipo`);

--
-- Filtros para la tabla `usuario`
--
ALTER TABLE `usuario`
  ADD CONSTRAINT `usuario_ibfk_1` FOREIGN KEY (`permiso`) REFERENCES `permiso` (`idPermiso`),
  ADD CONSTRAINT `usuario_ibfk_2` FOREIGN KEY (`negocio`) REFERENCES `negocio` (`idNegocio`),
  ADD CONSTRAINT `usuario_ibfk_3` FOREIGN KEY (`estado`) REFERENCES `estado` (`idEstado`);

--
-- Filtros para la tabla `vehiculo`
--
ALTER TABLE `vehiculo`
  ADD CONSTRAINT `vehiculo_ibfk_1` FOREIGN KEY (`cliente`) REFERENCES `cliente` (`idCliente`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
