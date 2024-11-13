CREATE DATABASE  IF NOT EXISTS `db_sgp` /*!40100 DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci */;
USE `db_sgp`;
-- MySQL dump 10.13  Distrib 8.0.38, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: db_sgp
-- ------------------------------------------------------
-- Server version	5.5.5-10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `categoriaproducto`
--

DROP TABLE IF EXISTS `categoriaproducto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categoriaproducto` (
  `IdCategoriaProducto` int(11) NOT NULL AUTO_INCREMENT,
  `Nombre` varchar(100) NOT NULL,
  PRIMARY KEY (`IdCategoriaProducto`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `cocina`
--

DROP TABLE IF EXISTS `cocina`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cocina` (
  `IdCocina` int(11) NOT NULL AUTO_INCREMENT,
  `IdFacturaD` int(11) DEFAULT NULL,
  `IdEstacion` int(11) DEFAULT NULL,
  `IdProducto` int(11) DEFAULT NULL,
  `Cantidad` int(11) DEFAULT NULL,
  PRIMARY KEY (`IdCocina`),
  KEY `IdFacturaD` (`IdFacturaD`),
  KEY `IdEstacion` (`IdEstacion`),
  KEY `IdProducto` (`IdProducto`),
  CONSTRAINT `cocina_ibfk_1` FOREIGN KEY (`IdFacturaD`) REFERENCES `facturadetalle` (`IdFacturaD`),
  CONSTRAINT `cocina_ibfk_2` FOREIGN KEY (`IdEstacion`) REFERENCES `estacion` (`IdEstacion`),
  CONSTRAINT `cocina_ibfk_3` FOREIGN KEY (`IdProducto`) REFERENCES `producto` (`IdProducto`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `combo`
--

DROP TABLE IF EXISTS `combo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `combo` (
  `IdCombo` int(11) NOT NULL AUTO_INCREMENT,
  `Nombre` varchar(100) NOT NULL,
  `IdCategoriaProducto` int(11) DEFAULT NULL,
  `PrecioVenta` decimal(10,2) DEFAULT NULL,
  `Precio` decimal(10,2) DEFAULT NULL,
  `Imagen` varchar(255) DEFAULT NULL,
  `TotalIVA` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`IdCombo`),
  KEY `IdCategoriaCombo` (`IdCategoriaProducto`),
  CONSTRAINT `FK_Categoria` FOREIGN KEY (`IdCategoriaProducto`) REFERENCES `categoriaproducto` (`IdCategoriaProducto`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `estacion`
--

DROP TABLE IF EXISTS `estacion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `estacion` (
  `IdEstacion` int(11) NOT NULL AUTO_INCREMENT,
  `Detalle` varchar(100) DEFAULT NULL,
  `Nombre` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`IdEstacion`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `estadofactura`
--

DROP TABLE IF EXISTS `estadofactura`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `estadofactura` (
  `IdEstadoFactura` int(11) NOT NULL AUTO_INCREMENT,
  `Nombre` varchar(18) DEFAULT NULL,
  PRIMARY KEY (`IdEstadoFactura`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `facturadetalle`
--

DROP TABLE IF EXISTS `facturadetalle`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `facturadetalle` (
  `IdFacturaE` int(11) DEFAULT NULL,
  `IdFacturaD` int(11) NOT NULL AUTO_INCREMENT,
  `IdProducto` int(11) DEFAULT NULL,
  `IdCombo` int(11) DEFAULT NULL,
  `Cantidad` int(11) DEFAULT NULL,
  `Precio` decimal(10,2) DEFAULT NULL,
  `TotalIVA` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`IdFacturaD`),
  KEY `IdFacturaE` (`IdFacturaE`),
  KEY `IdProducto` (`IdProducto`),
  KEY `IdCombo` (`IdCombo`),
  CONSTRAINT `facturadetalle_ibfk_1` FOREIGN KEY (`IdFacturaE`) REFERENCES `facturaencabezado` (`IdFacturaE`),
  CONSTRAINT `facturadetalle_ibfk_2` FOREIGN KEY (`IdCombo`) REFERENCES `combo` (`IdCombo`),
  CONSTRAINT `facturadetalle_ibfk_3` FOREIGN KEY (`IdProducto`) REFERENCES `producto` (`IdProducto`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `facturaencabezado`
--

DROP TABLE IF EXISTS `facturaencabezado`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `facturaencabezado` (
  `IdFacturaE` int(11) NOT NULL AUTO_INCREMENT,
  `Fecha` date DEFAULT NULL,
  `IdUsuario` int(11) DEFAULT NULL,
  `IdCategoriaEntrega` int(11) DEFAULT NULL,
  `IdMetodoPago` int(11) DEFAULT NULL,
  `PrecioVenta` decimal(10,2) DEFAULT NULL,
  `IdEstado` int(11) DEFAULT NULL,
  PRIMARY KEY (`IdFacturaE`),
  KEY `IdUsuario` (`IdUsuario`),
  KEY `IdCategoriaEntrega` (`IdCategoriaEntrega`),
  KEY `FK_IdMetodoPago` (`IdMetodoPago`),
  KEY `FK_Estado` (`IdEstado`),
  CONSTRAINT `FK_Estado` FOREIGN KEY (`IdEstado`) REFERENCES `estadofactura` (`IdEstadoFactura`),
  CONSTRAINT `FkMetodoPago` FOREIGN KEY (`IdMetodoPago`) REFERENCES `metodopago` (`IdMetodo`),
  CONSTRAINT `FkUsuario` FOREIGN KEY (`IdUsuario`) REFERENCES `usuario` (`IdUsuario`),
  CONSTRAINT `facturaencabezado_ibfk_2` FOREIGN KEY (`IdCategoriaEntrega`) REFERENCES `metodoentrega` (`IdCategoriaEntrega`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `ingrediente`
--

DROP TABLE IF EXISTS `ingrediente`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ingrediente` (
  `IdIngrediente` int(11) NOT NULL AUTO_INCREMENT,
  `Nombre` varchar(100) NOT NULL,
  PRIMARY KEY (`IdIngrediente`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `iva`
--

DROP TABLE IF EXISTS `iva`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `iva` (
  `Id` int(11) NOT NULL,
  `Porcentaje` decimal(5,2) DEFAULT NULL,
  PRIMARY KEY (`Id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `menu`
--

DROP TABLE IF EXISTS `menu`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menu` (
  `Codigo` varchar(6) NOT NULL,
  `FechaInicio` date DEFAULT NULL,
  `FechaFinal` date DEFAULT NULL,
  `HoraInicio` time DEFAULT NULL,
  `HoraFinal` time DEFAULT NULL,
  `IdCategoria` int(11) DEFAULT NULL,
  PRIMARY KEY (`Codigo`),
  KEY `FK_Id_Categoria` (`IdCategoria`),
  CONSTRAINT `FK_Id_Categoria` FOREIGN KEY (`IdCategoria`) REFERENCES `menucategoria` (`IdCategoria`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `menu_combo`
--

DROP TABLE IF EXISTS `menu_combo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menu_combo` (
  `Codigo` varchar(6) NOT NULL,
  `IdCombo` int(11) NOT NULL,
  PRIMARY KEY (`Codigo`,`IdCombo`),
  KEY `IdCombo` (`IdCombo`),
  CONSTRAINT `menu_combo_ibfk_1` FOREIGN KEY (`Codigo`) REFERENCES `menu` (`Codigo`),
  CONSTRAINT `menu_combo_ibfk_2` FOREIGN KEY (`IdCombo`) REFERENCES `combo` (`IdCombo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `menu_producto`
--

DROP TABLE IF EXISTS `menu_producto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menu_producto` (
  `Codigo` varchar(6) NOT NULL,
  `IdProducto` int(11) NOT NULL,
  PRIMARY KEY (`Codigo`,`IdProducto`),
  KEY `IdProducto` (`IdProducto`),
  CONSTRAINT `menu_producto_ibfk_1` FOREIGN KEY (`Codigo`) REFERENCES `menu` (`Codigo`),
  CONSTRAINT `menu_producto_ibfk_2` FOREIGN KEY (`IdProducto`) REFERENCES `producto` (`IdProducto`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `menucategoria`
--

DROP TABLE IF EXISTS `menucategoria`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menucategoria` (
  `IdCategoria` int(11) NOT NULL AUTO_INCREMENT,
  `Nombre` varchar(15) DEFAULT NULL,
  PRIMARY KEY (`IdCategoria`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `metodoentrega`
--

DROP TABLE IF EXISTS `metodoentrega`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `metodoentrega` (
  `IdCategoriaEntrega` int(11) NOT NULL AUTO_INCREMENT,
  `Detalle` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`IdCategoriaEntrega`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `metodopago`
--

DROP TABLE IF EXISTS `metodopago`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `metodopago` (
  `IdMetodo` int(11) NOT NULL AUTO_INCREMENT,
  `Descripcion` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`IdMetodo`),
  UNIQUE KEY `Descripcion` (`Descripcion`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `proceso_preparacion`
--

DROP TABLE IF EXISTS `proceso_preparacion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `proceso_preparacion` (
  `IdProceso` int(11) NOT NULL AUTO_INCREMENT,
  `IdProducto` int(11) NOT NULL,
  `IdEstacion` int(11) NOT NULL,
  `Orden` int(11) NOT NULL,
  PRIMARY KEY (`IdProceso`),
  KEY `IdProducto` (`IdProducto`),
  KEY `IdEstacion` (`IdEstacion`),
  CONSTRAINT `FK_Proceso` FOREIGN KEY (`IdProducto`) REFERENCES `producto` (`IdProducto`),
  CONSTRAINT `FK_Proceso2` FOREIGN KEY (`IdEstacion`) REFERENCES `estacion` (`IdEstacion`)
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `producto`
--

DROP TABLE IF EXISTS `producto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `producto` (
  `IdProducto` int(11) NOT NULL AUTO_INCREMENT,
  `Nombre` varchar(100) NOT NULL,
  `IdCategoriaProducto` int(11) DEFAULT NULL,
  `Imagen` varchar(255) DEFAULT NULL,
  `Precio` decimal(10,2) DEFAULT NULL,
  `PrecioVenta` decimal(10,2) DEFAULT NULL,
  `TotalIVA` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`IdProducto`),
  KEY `IdCategoriaProducto` (`IdCategoriaProducto`),
  CONSTRAINT `producto_ibfk_1` FOREIGN KEY (`IdCategoriaProducto`) REFERENCES `categoriaproducto` (`IdCategoriaProducto`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `producto_combo`
--

DROP TABLE IF EXISTS `producto_combo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `producto_combo` (
  `IdProducto` int(11) NOT NULL,
  `IdCombo` int(11) NOT NULL,
  PRIMARY KEY (`IdProducto`,`IdCombo`),
  KEY `IdCombo` (`IdCombo`),
  CONSTRAINT `producto_combo_ibfk_1` FOREIGN KEY (`IdProducto`) REFERENCES `producto` (`IdProducto`),
  CONSTRAINT `producto_combo_ibfk_2` FOREIGN KEY (`IdCombo`) REFERENCES `combo` (`IdCombo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `producto_ingrediente`
--

DROP TABLE IF EXISTS `producto_ingrediente`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `producto_ingrediente` (
  `IdProducto` int(11) NOT NULL,
  `IdIngrediente` int(11) NOT NULL,
  PRIMARY KEY (`IdProducto`,`IdIngrediente`),
  KEY `IdIngrediente` (`IdIngrediente`),
  CONSTRAINT `producto_ingrediente_ibfk_1` FOREIGN KEY (`IdProducto`) REFERENCES `producto` (`IdProducto`),
  CONSTRAINT `producto_ingrediente_ibfk_2` FOREIGN KEY (`IdIngrediente`) REFERENCES `ingrediente` (`IdIngrediente`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `rol`
--

DROP TABLE IF EXISTS `rol`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rol` (
  `IdRol` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`IdRol`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tarjetas`
--

DROP TABLE IF EXISTS `tarjetas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tarjetas` (
  `IdTarjeta` int(11) NOT NULL AUTO_INCREMENT,
  `IdUsuario` int(11) DEFAULT NULL,
  `NumeroTarjeta` varchar(16) NOT NULL,
  `NombreTarjeta` varchar(100) DEFAULT NULL,
  `FechaVencimiento` date DEFAULT NULL,
  PRIMARY KEY (`IdTarjeta`),
  KEY `IdUsuario` (`IdUsuario`),
  CONSTRAINT `tarjetas_ibfk_1` FOREIGN KEY (`IdUsuario`) REFERENCES `usuario` (`IdUsuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `telefono`
--

DROP TABLE IF EXISTS `telefono`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `telefono` (
  `IdTelefono` int(11) NOT NULL AUTO_INCREMENT,
  `IdUsuario` int(11) DEFAULT NULL,
  `NumeroTelefono` int(8) DEFAULT NULL,
  `TipoTelefono` varchar(10) DEFAULT NULL,
  PRIMARY KEY (`IdTelefono`),
  KEY `IdUsuario` (`IdUsuario`),
  CONSTRAINT `telefono_ibfk_1` FOREIGN KEY (`IdUsuario`) REFERENCES `usuario` (`IdUsuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `usuario`
--

DROP TABLE IF EXISTS `usuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuario` (
  `IdUsuario` int(11) NOT NULL,
  `IdRol` int(11) DEFAULT NULL,
  `Correo` varchar(100) DEFAULT NULL,
  `Contrasenna` varchar(16) DEFAULT NULL,
  `Nombre` varchar(15) DEFAULT NULL,
  `PrimerApellido` varchar(15) DEFAULT NULL,
  `SegundoApellido` varchar(15) DEFAULT NULL,
  `DireccionDomicilio` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`IdUsuario`),
  UNIQUE KEY `Correo` (`Correo`),
  KEY `IdRol` (`IdRol`),
  CONSTRAINT `usuario_ibfk_1` FOREIGN KEY (`IdRol`) REFERENCES `rol` (`IdRol`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping events for database 'db_sgp'
--

--
-- Dumping routines for database 'db_sgp'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2024-11-13 13:11:57
