-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 02-03-2026 a las 20:10:49
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

USE `sistemaweb`;


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `sistemaweb`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `autenticacion_editar`
--

CREATE TABLE `autenticacion_editar` (
  `id` int(11) NOT NULL,
  `clave` varchar(100) NOT NULL,
  `actualizado_en` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `autenticacion_editar`
--

INSERT INTO `autenticacion_editar` (`id`, `clave`, `actualizado_en`) VALUES
(1, '$2y$12$WtmQwHTTtuC3q7Dh.8E2ve9TiG6K7TNhNk3S3dvA0lFzovaCmzPSa', '2025-12-11 18:35:05');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `descripcion` text NOT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`, `descripcion`, `estado`) VALUES
(1, 'Acuáticos / Frescos', 'Fragancias frescas, marinas o limpias', 1),
(2, 'Amaderados', 'Fragancias cálidas y profundas con notas de madera', 1),
(3, 'Aromáticos / Especiados', 'Fragancias masculinas con especias y hierbas', 1),
(4, 'Cítricos', 'Fragancias frescas con notas de limón, verbena o bergamota', 1),
(5, 'Dulces / Orientales', 'Fragancias dulces, intensas o sensuales', 1),
(6, 'Premium / Alta perfumería', 'Fragancias de gama alta o nicho', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clientes`
--

CREATE TABLE `clientes` (
  `id` int(11) NOT NULL,
  `documento` varchar(20) NOT NULL,
  `nombre` varchar(200) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `correo` varchar(150) DEFAULT NULL,
  `estado` tinyint(4) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


--
-- Estructura de tabla para la tabla `inventario_compras`
--

CREATE TABLE `inventario_compras` (
  `id` int(11) NOT NULL,
  `id_proveedor` int(11) DEFAULT NULL,
  `tipo_movimiento` enum('COMPRA','AJUSTE_POSITIVO','AJUSTE_NEGATIVO') NOT NULL,
  `fecha` datetime DEFAULT current_timestamp(),
  `numero_documento` varchar(50) DEFAULT NULL,
  `observacion` varchar(255) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



--
-- Estructura de tabla para la tabla `inventario_detalle`
--

CREATE TABLE `inventario_detalle` (
  `id` int(11) NOT NULL,
  `id_inventario` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_compra` decimal(10,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inventario_historial`
--

CREATE TABLE `inventario_historial` (
  `id` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `tipo_movimiento` enum('ENTRADA','SALIDA') NOT NULL,
  `cantidad` int(11) NOT NULL,
  `numero_documento` varchar(50) DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  `usuario` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


--
-- Estructura de tabla para la tabla `opciones`
--

CREATE TABLE `opciones` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `ruta` varchar(255) DEFAULT NULL,
  `icono` varchar(50) DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `opciones`
--

INSERT INTO `opciones` (`id`, `nombre`, `ruta`, `icono`, `estado`) VALUES
(1, 'Dashboard', 'dashboard', 'fas fa-tachometer-alt', 1),
(2, 'Perfiles', 'perfiles', 'fas fa-user-tag', 1),
(3, 'Usuarios', 'usuarios', 'fas fa-users', 1),
(4, 'Clientes', 'clientes', 'fas fa-handshake', 1),
(6, 'Productos', 'productos', 'fas fa-boxes', 1),
(7, 'Categorías', 'categorias', 'fas fa-tags', 1),
(8, 'Proveedores', 'proveedores', 'fas fa-truck-loading', 1),
(9, 'Inventario', 'inventario', 'fas fa-warehouse', 1),
(10, 'Ventas', 'ventas', 'fas fa-shopping-cart', 1),
(11, 'Reportes', 'reportes', 'fas fa-chart-line', 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `perfiles`
--

CREATE TABLE `perfiles` (
  `id_perfil` int(11) NOT NULL,
  `nombre_perfil` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `perfiles`
--

INSERT INTO `perfiles` (`id_perfil`, `nombre_perfil`, `descripcion`, `estado`) VALUES
(1, 'Administrador', 'Acceso total al sistema y gestión de usuarios', 1),
(2, 'Vendedor', 'Gestiona ventas y productos.', 2),
(3, 'Cajero', 'Procesa pagos y cierra caja.', 2),
(4, 'Contador', 'Acceso a reportes financieros.', 2),
(5, 'Invitado', 'Solo puede ver la tienda pública.', 0),
(6, 'Vendedor', 'Sin acceso a perfiles', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `perfil_opcion`
--

CREATE TABLE `perfil_opcion` (
  `id_perfil` int(11) NOT NULL,
  `id_opcion` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `perfil_opcion`
--

INSERT INTO `perfil_opcion` (`id_perfil`, `id_opcion`) VALUES
(4, 1),
(4, 3),
(2, 6),
(6, 1),
(6, 4),
(6, 6),
(6, 7),
(6, 8),
(6, 9),
(6, 10),
(6, 11),
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 6),
(1, 7),
(1, 8),
(1, 9),
(1, 10),
(1, 11);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `descripcion` text NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `imagen_url` varchar(255) DEFAULT 'assets/images/default.png',
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  `id_categoria` int(11) NOT NULL,
  `id_proveedor` int(11) DEFAULT NULL COMMENT 'Proveedor principal del producto',
  `stock` int(11) DEFAULT 0,
  `stock_minimo` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `precio`, `imagen_url`, `estado`, `id_categoria`, `stock`, `stock_minimo`) VALUES
(16, 'Invictus EDT 200 ml Rabanne Hombre', 'Duradero,Perfumado,Refrescante', 749.00, 'uploads/692537f427f77-Captura de pantalla 2025-11-24 223514.png', 1, 4, 18, 10),
(17, 'Acqua Di Gio Edt 200 ml GIORGIO ARMANI. Hombre', 'Cítrico,Floral,Aromática,Acuática,Ambar', 799.00, 'uploads/690e45f51ba30-Captura de pantalla 2025-11-07 141728.png', 1, 1, 30, 10),
(18, 'Eau de Toilette Verbena 100ml', 'Enriquecida con un extracto de verbena de la Provenza, el Eau de Toilette Verbena es una fragancia chispeante con una frescura cítrica vigorizante.', 269.00, 'uploads/690e465678a1a-Captura de pantalla 2025-11-07 141848.png', 1, 4, 28, 10),
(19, 'AMBASSADOR MEN EAU DE PARFUM 50ML', 'Una fragancia masculina vibrante y carismática que exuda confianza y sofisticación.', 329.00, 'uploads/690e46e7b7b53-Captura de pantalla 2025-11-07 142108.png', 1, 3, 23, 10),
(20, 'Versace Eros Flame Edp 200 Ml', 'Especias,Amaderado,Cítrico,Dulce,Ambar', 749.00, 'uploads/690e478dc6a71-Captura de pantalla 2025-11-07 142358.png', 1, 5, 20, 10),
(21, 'Ralph Lauren Frag Polo Blue Hombre Edp 125 ml', 'Una fragancia que logra el equilibrio perfecto entre la frescura de la bergamota y la intensidad seductora del vétiver y las maderas ambarinas.', 539.00, 'uploads/690e484899c69-Captura de pantalla 2025-11-07 142704.png', 1, 1, 20, 10),
(22, 'Acqua Di Gio Profondo Edp 100 Ml Hombre', 'Notas Marinas Y Cítricas, Esencias Aromáticas, Mineral Amaderado.', 579.00, 'uploads/690e48a13d3ce-Captura de pantalla 2025-11-07 142832.png', 1, 1, 20, 10),
(23, 'Boss Bottled Eau de Toilette para Hombre 200ml', 'Amaderado,Frutal,Especias', 799.00, 'uploads/690e48f1af162-Captura de pantalla 2025-11-07 143021.png', 1, 2, 20, 10),
(24, 'Le Male EDP 125 ml Jean Paul Gaultier Hombre', 'Con su traje de oficial negro y dorado, este eau de parfum intenso asume el control de la línea olfativa de Le Male con estilo y fuerza.', 539.00, 'uploads/690e496477802-Captura de pantalla 2025-11-07 143208.png', 1, 5, 20, 10),
(25, 'Gentleman Reserve Privée Eau de Parfum 200 ml', 'Esencia de bergamota de Italia, absoluto de whisky de Escocia, esencia de cedro de Virginia, esencia de vetiver de Haití', 799.00, 'uploads/690e49be1ec88-Captura de pantalla 2025-11-07 143342.png', 1, 3, 20, 10),
(26, 'Rabanne Invictus Victory Edp 200ml Hombre', 'Amaderado,Dulce', 759.00, 'uploads/690e4a1870d2f-Captura de pantalla 2025-11-07 143511.png', 1, 5, 20, 10),
(27, 'Born In Roma Uomo Edt 100ml', 'Fragancia que celebra la individualidad y personalidad, características que definen a la reconocida marca Valentino.', 529.00, 'uploads/690e4a92b7b1e-Captura de pantalla 2025-11-07 143712.png', 1, 2, 5, 10),
(28, 'Born In Roma Uomo Yellow Edt 100ml', 'Transmite una energía contagiosa de optimismo, capturando la esencia de la eterna ciudad de Roma e inspirando sueños.', 529.00, 'uploads/690e4ae3e6e88-Captura de pantalla 2025-11-07 143833.png', 1, 3, 5, 10),
(29, 'Perfume Hombre CK One Calvin Klein EDT 200 ml', 'Sumérgete en la frescura única y juvenil del Eau de Toilette CK One de Calvin Klein para hombres.', 235.00, 'uploads/690e4c0f77996-Captura de pantalla 2025-11-07 144315.png', 1, 4, 20, 10),
(30, 'OUVERTURE EAU DE PARFUM 100ML', 'Una fragancia elegante y sofisticada que combina notas de cítricos frescos, flores exquisitas y maderas nobles.', 1099.00, 'uploads/690e4c5593de6-Captura de pantalla 2025-11-07 144445.png', 1, 6, 20, 10),
(31, 'Dior Sauvage Eau de Toilette 60ML', 'Inspirado en la naturaleza en la hora magica.', 749.00, 'uploads/690e4ce6d2f0a-Captura de pantalla 2025-11-07 144609.png', 1, 3, 20, 10),
(37, 'Born In Roma Uomo Edp Intense 100ml', 'Born In Roma Intense permite al hombre moderno mostrar su personalidad con intensidad y vivir la vida con abundancia y dualidad.', 629.00, 'uploads/6927bef1e4e28-Captura de pantalla 2025-11-26 220058.png', 1, 2, 5, 10);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedor`
--

CREATE TABLE `proveedor` (
  `id_proveedor` int(11) NOT NULL,
  `nombre_proveedor` varchar(200) NOT NULL,
  `ruc` varchar(11) NOT NULL,
  `representante` varchar(150) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `correo` varchar(150) DEFAULT NULL,
  `direccion` varchar(250) DEFAULT NULL,
  `estado` tinyint(1) DEFAULT 1,
  `fecha_registro` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `proveedor`
--

INSERT INTO `proveedor` (`id_proveedor`, `nombre_proveedor`, `ruc`, `representante`, `telefono`, `correo`, `direccion`, `estado`, `fecha_registro`) VALUES
(1, 'Fragancias Elite SAC', '20567891234', 'Carlos Ramírez', '987654321', 'contacto@fraganciaselite.pe', 'Av. Arequipa 1234, San Isidro, Lima', 1, '2025-11-25 10:12:00'),
(2, 'Perfume & Co Importaciones', '20456789012', 'María Soto', '976543210', 'ventas@perfumeandco.com.pe', 'Jr. Puno 345, Cercado de Lima', 1, '2025-11-25 10:25:27'),
(3, 'Hombres Aromas Internacional', '20876543210', 'Luis Fernández', '999888777', 'info@hombresaromas.com', 'Calle Los Olivos 567, Surco, Lima', 1, '2025-11-25 10:27:21'),
(4, 'Esencia Masculina S.A.C.', '20345678901', 'Jorge Torres', '995445566', 'esencia@masculina.com.pe', 'Av. Javier Prado 789, San Borja, Lima', 1, '2025-11-25 10:28:32');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `series_comprobantes`
--

CREATE TABLE `series_comprobantes` (
  `id` int(10) UNSIGNED NOT NULL,
  `tipo_comprobante` varchar(10) NOT NULL,
  `serie` varchar(10) NOT NULL,
  `correlativo_actual` int(10) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `series_comprobantes`
--

INSERT INTO `series_comprobantes` (`id`, `tipo_comprobante`, `serie`, `correlativo_actual`) VALUES
(1, 'FACTURA', 'F001', 5),
(2, 'BOLETA', 'B001', 44),
(3, 'NOTA', 'N001', 19);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `usuario` varchar(50) NOT NULL,
  `clave` varchar(255) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `dni` varchar(8) DEFAULT NULL COMMENT 'DNI del empleado',
  `apellidos` varchar(120) DEFAULT NULL COMMENT 'Apellidos del empleado',
  `cargo` varchar(80) DEFAULT NULL COMMENT 'Cargo laboral',
  `telefono` varchar(15) DEFAULT NULL,
  `fecha_inicio_contrato` date DEFAULT NULL,
  `fecha_fin_contrato` date DEFAULT NULL,
  `correo` varchar(255) DEFAULT NULL,
  `id_perfil` int(11) NOT NULL DEFAULT 5,
  `estado` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `usuario`, `clave`, `nombre`, `dni`, `apellidos`, `cargo`, `telefono`, `fecha_inicio_contrato`, `fecha_fin_contrato`, `correo`, `id_perfil`, `estado`) VALUES
(1, 'admin', '$2y$10$y0M7gt3mksuoNXPwEdwFUOlSyXk1c//.b5OOM8BpZrzb8n/uUhqnO', 'Jhey', NULL, 'Barboza Mondragon', 'Administrador', NULL, NULL, NULL, 'jheymybm@hotmail.com', 1, 1),
(2, 'vendedor', '$2y$12$WtmQwHTTtuC3q7Dh.8E2ve9TiG6K7TNhNk3S3dvA0lFzovaCmzPSa', 'Cesar', NULL, 'Acosta', 'Vendedor', NULL, NULL, NULL, 'CesarAcosta@ejemplo.com', 6, 0),
(3, 'invitado', '$2y$12$WtmQwHTTtuC3q7Dh.8E2ve9TiG6K7TNhNk3S3dvA0lFzovaCmzPSa', 'Carlos', NULL, NULL, NULL, NULL, NULL, NULL, 'carlos@example.com', 5, 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id_venta` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `tipo_comprobante` varchar(10) NOT NULL,
  `serie` varchar(10) NOT NULL,
  `correlativo` int(11) NOT NULL,
  `nro_documento` varchar(20) NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  `forma_pago` varchar(10) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `pago_inicial` decimal(10,2) NOT NULL DEFAULT 0.00,
  `deuda_total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `num_cuotas` int(11) DEFAULT NULL,
  `periodicidad` varchar(10) DEFAULT NULL,
  `estado_credito` varchar(15) DEFAULT NULL,
  `estado_original` varchar(20) DEFAULT NULL,
  `progreso_credito` varchar(10) NOT NULL DEFAULT '0/0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ventas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas_cuotas`
--

CREATE TABLE `ventas_cuotas` (
  `id_cuota` int(11) NOT NULL,
  `id_venta` int(11) NOT NULL,
  `numero_cuota` int(11) NOT NULL,
  `fecha_programada` date NOT NULL,
  `monto_cuota` decimal(10,2) NOT NULL,
  `estado` varchar(15) NOT NULL DEFAULT 'PENDIENTE',
  `estado_original` varchar(20) DEFAULT NULL,
  `fecha_pago` date DEFAULT NULL,
  `monto_pagado` decimal(10,2) NOT NULL DEFAULT 0.00,
  `saldo` decimal(10,2) NOT NULL,
  `monto_pagado_original` decimal(10,2) DEFAULT NULL,
  `saldo_original` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ventas_cuotas`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas_detalle`
--

CREATE TABLE `ventas_detalle` (
  `id_detalle` int(11) NOT NULL,
  `id_venta` int(11) NOT NULL,
  `id_producto` int(11) NOT NULL,
  `nombre_producto` varchar(150) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `descuento` decimal(10,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ventas_detalle`
--

--
-- Indices de la tabla `autenticacion_editar`
--
ALTER TABLE `autenticacion_editar`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `inventario_compras`
--
ALTER TABLE `inventario_compras`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inventario_compras_ibfk_1` (`id_proveedor`);

--
-- Indices de la tabla `inventario_detalle`
--
ALTER TABLE `inventario_detalle`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_inventario` (`id_inventario`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `inventario_historial`
--
ALTER TABLE `inventario_historial`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `opciones`
--
ALTER TABLE `opciones`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `perfiles`
--
ALTER TABLE `perfiles`
  ADD PRIMARY KEY (`id_perfil`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_producto_proveedor` (`id_proveedor`);

--
-- Indices de la tabla `proveedor`
--
ALTER TABLE `proveedor`
  ADD PRIMARY KEY (`id_proveedor`),
  ADD UNIQUE KEY `ruc` (`ruc`);

--
-- Indices de la tabla `series_comprobantes`
--
ALTER TABLE `series_comprobantes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_tipo_serie` (`tipo_comprobante`,`serie`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id_venta`),
  ADD KEY `fk_venta_cliente` (`id_cliente`),
  ADD KEY `fk_venta_usuario` (`id_usuario`);

--
-- Indices de la tabla `ventas_cuotas`
--
ALTER TABLE `ventas_cuotas`
  ADD PRIMARY KEY (`id_cuota`),
  ADD KEY `fk_cuota_venta` (`id_venta`);

--
-- Indices de la tabla `ventas_detalle`
--
ALTER TABLE `ventas_detalle`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `fk_detalle_venta` (`id_venta`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `autenticacion_editar`
--
ALTER TABLE `autenticacion_editar`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `clientes`
--
ALTER TABLE `clientes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT de la tabla `inventario_compras`
--
ALTER TABLE `inventario_compras`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `inventario_detalle`
--
ALTER TABLE `inventario_detalle`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `inventario_historial`
--
ALTER TABLE `inventario_historial`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `perfiles`
--
ALTER TABLE `perfiles`
  MODIFY `id_perfil` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT de la tabla `proveedor`
--
ALTER TABLE `proveedor`
  MODIFY `id_proveedor` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `series_comprobantes`
--
ALTER TABLE `series_comprobantes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT de la tabla `ventas_cuotas`
--
ALTER TABLE `ventas_cuotas`
  MODIFY `id_cuota` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- AUTO_INCREMENT de la tabla `ventas_detalle`
--
ALTER TABLE `ventas_detalle`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `inventario_compras`
--
ALTER TABLE `inventario_compras`
  ADD CONSTRAINT `inventario_compras_ibfk_1` FOREIGN KEY (`id_proveedor`) REFERENCES `proveedor` (`id_proveedor`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `productos` (proveedor)
--
ALTER TABLE `productos`
  ADD CONSTRAINT `fk_producto_proveedor` FOREIGN KEY (`id_proveedor`) REFERENCES `proveedor` (`id_proveedor`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Filtros para la tabla `inventario_detalle`
--
ALTER TABLE `inventario_detalle`
  ADD CONSTRAINT `inventario_detalle_ibfk_1` FOREIGN KEY (`id_inventario`) REFERENCES `inventario_compras` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inventario_detalle_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `inventario_historial`
--
ALTER TABLE `inventario_historial`
  ADD CONSTRAINT `inventario_historial_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `fk_venta_cliente` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`id`),
  ADD CONSTRAINT `fk_venta_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `ventas_cuotas`
--
ALTER TABLE `ventas_cuotas`
  ADD CONSTRAINT `fk_cuota_venta` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`);

--
-- Filtros para la tabla `ventas_detalle`
--
ALTER TABLE `ventas_detalle`
  ADD CONSTRAINT `fk_detalle_venta` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
