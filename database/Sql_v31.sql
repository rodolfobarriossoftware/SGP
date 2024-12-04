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
-- Dumping data for table `categoriaproducto`
--

LOCK TABLES `categoriaproducto` WRITE;
/*!40000 ALTER TABLE `categoriaproducto` DISABLE KEYS */;
INSERT INTO `categoriaproducto` VALUES (1,'Platos Fuertes'),(2,'Sopas y Caldos'),(3,'Postres'),(4,'Bebidas Frías'),(5,'Bebida Calientes'),(6,'Meriendas');
/*!40000 ALTER TABLE `categoriaproducto` ENABLE KEYS */;
UNLOCK TABLES;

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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cocina`
--

LOCK TABLES `cocina` WRITE;
/*!40000 ALTER TABLE `cocina` DISABLE KEYS */;
INSERT INTO `cocina` VALUES (1,29,1,11,1),(2,29,1,9,1),(3,1,1,7,1),(4,1,1,2,1),(5,2,1,5,2);
/*!40000 ALTER TABLE `cocina` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `combo`
--

LOCK TABLES `combo` WRITE;
/*!40000 ALTER TABLE `combo` DISABLE KEYS */;
INSERT INTO `combo` VALUES (1,'Desayuno Tico',1,3955.00,3500.00,'Desayuno Tico.png',455.00),(2,'Ligero',6,2825.00,2500.00,'Ligero.jpg',325.00),(3,'Tradicional',1,3390.00,3000.00,'Tradicional.jpg',390.00),(4,'Dulce Mañana',6,2825.00,2500.00,'Dulce Mañana.jpg',325.00),(5,'Almuerzo Completo',1,6780.00,6000.00,'Almuerzo Completo.jpg',780.00),(6,'Tradición Costarricense',1,6215.00,5500.00,'Tradición Costarricense.jpg',715.00),(7,'Liviano',1,3955.00,3500.00,'Liviano.jpg',455.00),(8,'Ejecutivo',1,5085.00,4500.00,'Ejecutivo.jpg',585.00),(9,'Cena Ligera',1,2825.00,2500.00,'Cena Ligera.jpg',325.00),(10,'Delicia Nocturna',2,6780.00,6000.00,'Delicia Nocturna.jpg',780.00),(11,'Dulce Noche',6,2825.00,2500.00,'Dulce Noche.jpg',325.00),(12,'Cena Tradicional',1,3955.00,3500.00,'Cena Tradicional.jpg',455.00),(13,'Combo Promoción',1,5650.00,5000.00,'imagen_combo.jpg',650.00),(14,'Combo Promoción',1,5650.00,5000.00,'imagen_combo.jpg',650.00),(15,'Pura Vida',6,9040.00,8000.00,'iii.jpg',1040.00),(16,'Combo Premium',3,3360.00,3000.00,'Premium.jpg',3360.00);
/*!40000 ALTER TABLE `combo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contador`
--

DROP TABLE IF EXISTS `contador`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contador` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contador`
--

LOCK TABLES `contador` WRITE;
/*!40000 ALTER TABLE `contador` DISABLE KEYS */;
INSERT INTO `contador` VALUES (1),(2),(3),(4),(5),(6),(7),(8),(9),(10),(11),(12),(13),(14),(15),(16),(17),(18),(19),(20),(21),(22),(23),(24),(25),(26),(27),(28),(29),(30),(31),(32),(33),(34),(35),(36),(37);
/*!40000 ALTER TABLE `contador` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `estacion`
--

LOCK TABLES `estacion` WRITE;
/*!40000 ALTER TABLE `estacion` DISABLE KEYS */;
INSERT INTO `estacion` VALUES (1,'Los ingredientes se estan lavando y cortando.','Estación de preparación de ingredientes'),(2,'Los ingredientes se estan hirviendo, cociendo, horneando.','Estación de cocción básica'),(3,'Los ingredientes se estan friendo, o estan en la parrilla cortes.','Estación de fritura y parrilla'),(4,'Los ingredientes se estan mezclando o licuando.','Estación de mezcla y licuado'),(5,'Los ingredientes se estan sirviendo.','Estación de emplatado'),(6,'Al platillo se le estan aplicando los ulimos toques finales.','Estación de decoración y extras');
/*!40000 ALTER TABLE `estacion` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `estadofactura`
--

LOCK TABLES `estadofactura` WRITE;
/*!40000 ALTER TABLE `estadofactura` DISABLE KEYS */;
INSERT INTO `estadofactura` VALUES (1,'Pendiente de Pago'),(2,'Aceptada'),(3,'Preparacion'),(4,'Procesando'),(5,'Entregada');
/*!40000 ALTER TABLE `estadofactura` ENABLE KEYS */;
UNLOCK TABLES;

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
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `facturadetalle`
--

LOCK TABLES `facturadetalle` WRITE;
/*!40000 ALTER TABLE `facturadetalle` DISABLE KEYS */;
INSERT INTO `facturadetalle` VALUES (1,1,NULL,1,1,10000.00,1300.00),(1,2,5,NULL,2,5000.00,650.00),(2,3,NULL,1,1,10000.00,1300.00),(2,4,5,NULL,2,5000.00,650.00),(3,5,NULL,1,1,10000.00,1300.00),(3,6,5,NULL,2,5000.00,650.00),(4,7,NULL,1,1,10000.00,1300.00),(4,8,5,NULL,2,5000.00,650.00),(5,9,NULL,1,1,10000.00,1300.00),(5,10,5,NULL,2,5000.00,650.00),(6,11,NULL,1,1,10000.00,1300.00),(6,12,5,NULL,2,5000.00,650.00),(7,13,NULL,1,1,10000.00,1300.00),(7,14,5,NULL,2,5000.00,650.00),(8,15,NULL,1,1,10000.00,1300.00),(8,16,5,NULL,2,5000.00,650.00),(9,17,NULL,1,1,10000.00,1300.00),(9,18,5,NULL,2,5000.00,650.00),(10,19,NULL,1,1,10000.00,1300.00),(10,20,5,NULL,2,5000.00,650.00),(11,21,NULL,1,1,10000.00,1300.00),(11,22,5,NULL,2,5000.00,650.00),(100,24,5,NULL,2,5000.00,650.00),(100,25,NULL,1,1,10000.00,1300.00),(33,26,4,NULL,1,1500.00,195.00),(33,27,8,NULL,1,500.00,65.00),(33,28,7,NULL,1,500.00,65.00),(33,29,NULL,12,1,3500.00,455.00),(34,30,4,NULL,1,1500.00,195.00),(34,31,8,NULL,1,500.00,65.00),(34,32,7,NULL,1,500.00,65.00),(35,33,4,NULL,2,1500.00,195.00),(35,34,8,NULL,2,500.00,65.00),(36,35,4,NULL,2,1500.00,195.00),(36,36,8,NULL,2,500.00,65.00),(36,37,7,NULL,2,500.00,65.00),(37,38,4,NULL,1,1500.00,195.00),(37,39,8,NULL,2,500.00,65.00),(37,40,NULL,11,1,2500.00,325.00);
/*!40000 ALTER TABLE `facturadetalle` ENABLE KEYS */;
UNLOCK TABLES;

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
) ENGINE=InnoDB AUTO_INCREMENT=101 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `facturaencabezado`
--

LOCK TABLES `facturaencabezado` WRITE;
/*!40000 ALTER TABLE `facturaencabezado` DISABLE KEYS */;
INSERT INTO `facturaencabezado` VALUES (1,'2024-11-22',1,1,1,25000.00,5),(2,'2024-11-22',2,1,1,25000.00,5),(3,'2024-11-22',2,1,1,25000.00,5),(4,'2024-11-22',3,1,1,25000.00,5),(5,'2024-11-22',3,1,1,25000.00,5),(6,'2024-11-22',5,1,1,25000.00,5),(7,'2024-11-22',5,1,1,25000.00,5),(8,'2024-11-22',4,1,1,25000.00,5),(9,'2024-11-22',4,1,1,25000.00,5),(10,'2024-11-22',4,1,1,25000.00,5),(11,'2024-11-22',4,1,1,25000.00,5),(12,'2024-11-22',4,1,1,25000.00,1),(33,'2024-11-27',6,1,1,6780.00,5),(34,'2024-11-27',5,1,2,2825.00,3),(35,'2024-11-27',1,2,2,4520.00,2),(36,'2024-11-27',5,2,3,5650.00,2),(37,'2024-11-27',3,1,2,5650.00,2),(100,'2024-11-22',4,1,1,25000.00,5);
/*!40000 ALTER TABLE `facturaencabezado` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `ingrediente`
--

LOCK TABLES `ingrediente` WRITE;
/*!40000 ALTER TABLE `ingrediente` DISABLE KEYS */;
INSERT INTO `ingrediente` VALUES (1,'Arroz Blanco'),(2,'Frijoles'),(3,'Carne'),(4,'Plátano Maduro'),(5,'Ensalada'),(6,'Tortillas de maíz'),(7,'Picadillo'),(8,'Huevo frito'),(9,'Culantro'),(10,'Cebolla'),(11,'Ajo'),(12,'Salsa Lizano'),(13,'Yuca'),(14,'Elote'),(15,'Papa'),(16,'Chayote'),(17,'Camote'),(18,'Zanahoria'),(19,'Ayote'),(20,'Maíz tierno'),(21,'Harina'),(22,'Leche'),(23,'Azúcar'),(24,'Natilla'),(25,'Coco rallado'),(26,'Leche condensada'),(27,'Canela'),(28,'Esencia de vainilla'),(29,'Bizcocho esponjoso'),(30,'Leche evaporada'),(31,'Leche condensada'),(32,'Crema de leche'),(33,'Granos de café molido'),(34,'Tapa de dulce'),(35,'Frutas frescas'),(36,'Pollo');
/*!40000 ALTER TABLE `ingrediente` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `iva`
--

LOCK TABLES `iva` WRITE;
/*!40000 ALTER TABLE `iva` DISABLE KEYS */;
INSERT INTO `iva` VALUES (1,0.13);
/*!40000 ALTER TABLE `iva` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `menu`
--

LOCK TABLES `menu` WRITE;
/*!40000 ALTER TABLE `menu` DISABLE KEYS */;
INSERT INTO `menu` VALUES ('M001','2024-11-18','2024-12-31','12:00:00','22:00:00',3),('M002','2024-11-20','2024-12-20','08:00:00','16:00:00',3),('M003','2024-11-18','2024-12-31','06:00:00','15:30:00',1);
/*!40000 ALTER TABLE `menu` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `menu_combo`
--

LOCK TABLES `menu_combo` WRITE;
/*!40000 ALTER TABLE `menu_combo` DISABLE KEYS */;
INSERT INTO `menu_combo` VALUES ('M001',9),('M001',11),('M001',12),('M002',10),('M002',12),('M003',1),('M003',2),('M003',3),('M003',4);
/*!40000 ALTER TABLE `menu_combo` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `menu_producto`
--

LOCK TABLES `menu_producto` WRITE;
/*!40000 ALTER TABLE `menu_producto` DISABLE KEYS */;
INSERT INTO `menu_producto` VALUES ('M001',3),('M001',4),('M001',7),('M001',8),('M001',9),('M001',10),('M001',11),('M001',12),('M002',1),('M002',2),('M002',3),('M003',2),('M003',4),('M003',7),('M003',8),('M003',9);
/*!40000 ALTER TABLE `menu_producto` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `menucategoria`
--

LOCK TABLES `menucategoria` WRITE;
/*!40000 ALTER TABLE `menucategoria` DISABLE KEYS */;
INSERT INTO `menucategoria` VALUES (1,'Desayuno'),(2,'Almuerzo'),(3,'Cena'),(4,'Navideño');
/*!40000 ALTER TABLE `menucategoria` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `metodoentrega`
--

LOCK TABLES `metodoentrega` WRITE;
/*!40000 ALTER TABLE `metodoentrega` DISABLE KEYS */;
INSERT INTO `metodoentrega` VALUES (1,'Entrega a Domicilio'),(2,'Recogida en tienda');
/*!40000 ALTER TABLE `metodoentrega` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `metodopago`
--

LOCK TABLES `metodopago` WRITE;
/*!40000 ALTER TABLE `metodopago` DISABLE KEYS */;
INSERT INTO `metodopago` VALUES (1,'Efectivo'),(3,'Sinpe'),(2,'Tarjeta');
/*!40000 ALTER TABLE `metodopago` ENABLE KEYS */;
UNLOCK TABLES;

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
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `proceso_preparacion`
--

LOCK TABLES `proceso_preparacion` WRITE;
/*!40000 ALTER TABLE `proceso_preparacion` DISABLE KEYS */;
INSERT INTO `proceso_preparacion` VALUES (1,1,1,1),(2,1,2,2),(3,1,3,3),(4,1,5,4),(5,1,6,5),(6,2,1,1),(7,2,2,2),(8,2,3,3),(9,2,4,4),(10,2,5,5),(11,3,1,1),(12,3,2,2),(13,3,4,3),(14,3,5,4),(15,3,6,5),(16,4,1,1),(17,4,4,2),(18,4,3,3),(19,4,5,4),(20,5,1,1),(21,5,4,2),(22,5,2,3),(23,5,5,4),(24,6,1,1),(25,6,2,2),(26,6,4,3),(27,6,5,4),(28,6,6,5),(29,7,1,1),(30,7,2,2),(31,7,5,3),(32,7,6,4),(33,8,1,1),(34,8,2,2),(35,8,5,3),(36,9,1,1),(37,9,4,2),(38,9,5,3),(39,10,5,1),(40,12,1,1),(41,12,3,2),(42,12,5,3),(43,12,6,4);
/*!40000 ALTER TABLE `proceso_preparacion` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `producto`
--

LOCK TABLES `producto` WRITE;
/*!40000 ALTER TABLE `producto` DISABLE KEYS */;
INSERT INTO `producto` VALUES (1,'Casado',1,'Casado.jpg',3500.00,3955.00,455.00),(2,'Gallo Pinto',1,'Pinto.jpg',2000.00,2260.00,260.00),(3,'Olla de Carne',2,'Olla de Carne.jpg',4000.00,4520.00,520.00),(4,'Chorreadas',6,'Chorreadas.jpg',1500.00,1695.00,195.00),(5,'Cocadas',3,'Cocadas.jpg',1000.00,1130.00,130.00),(6,'Tres Leches',3,'Tres Leches.jpg',2500.00,2825.00,325.00),(7,'Café',5,'Cafe.jpg',500.00,565.00,65.00),(8,'Agua Dulce',5,'Agua Dulce.jpg',500.00,565.00,65.00),(9,'Refrescos Naturales',4,'Fresco Natural.jpg',800.00,904.00,104.00),(10,'Refrescos Gaseosos',4,'Gaseosas.jpg',800.00,904.00,104.00),(11,'Arroz con Pollo',1,'Arroz con Pollo.jpg',3500.00,3955.00,455.00),(12,'Papas',2,'Papas.jpg',3000.00,3390.00,3390.00);
/*!40000 ALTER TABLE `producto` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `producto_combo`
--

LOCK TABLES `producto_combo` WRITE;
/*!40000 ALTER TABLE `producto_combo` DISABLE KEYS */;
INSERT INTO `producto_combo` VALUES (1,6),(1,8),(1,9),(1,13),(1,14),(1,15),(2,1),(2,3),(2,13),(3,5),(3,10),(3,14),(5,4),(5,6),(6,5),(6,10),(6,11),(7,1),(7,4),(7,11),(8,9),(9,2),(9,3),(9,5),(9,6),(9,7),(9,10),(9,12),(10,8),(11,7),(11,12);
/*!40000 ALTER TABLE `producto_combo` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `producto_ingrediente`
--

LOCK TABLES `producto_ingrediente` WRITE;
/*!40000 ALTER TABLE `producto_ingrediente` DISABLE KEYS */;
INSERT INTO `producto_ingrediente` VALUES (1,1),(1,2),(1,3),(1,4),(1,5),(1,6),(1,7),(1,8),(2,1),(2,2),(2,9),(2,10),(2,11),(2,12),(3,3),(3,9),(3,10),(3,11),(3,13),(3,14),(3,15),(3,16),(3,17),(3,18),(3,19),(5,21),(5,25),(5,26),(5,27),(5,28),(6,27),(6,28),(6,29),(6,30),(6,31),(6,32),(7,33),(8,34),(9,35),(11,1),(11,9),(11,10),(11,11),(11,12),(11,18),(11,36);
/*!40000 ALTER TABLE `producto_ingrediente` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `rol`
--

LOCK TABLES `rol` WRITE;
/*!40000 ALTER TABLE `rol` DISABLE KEYS */;
INSERT INTO `rol` VALUES (4,'Administrador'),(1,'Cliente'),(3,'Cocinero'),(2,'Repartidor');
/*!40000 ALTER TABLE `rol` ENABLE KEYS */;
UNLOCK TABLES;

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
  `FechaVencimiento` varchar(5) DEFAULT NULL,
  PRIMARY KEY (`IdTarjeta`),
  KEY `IdUsuario` (`IdUsuario`),
  CONSTRAINT `tarjetas_ibfk_1` FOREIGN KEY (`IdUsuario`) REFERENCES `usuario` (`IdUsuario`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tarjetas`
--

LOCK TABLES `tarjetas` WRITE;
/*!40000 ALTER TABLE `tarjetas` DISABLE KEYS */;
INSERT INTO `tarjetas` VALUES (1,1,'1234567890123456','Visa','02/28'),(2,2,'1234567890123456','Mastercard','03/28'),(3,3,'1234567890123456','American Expresess','04/28'),(4,4,'1234567890123456','Visa','05/28'),(5,5,'1234567890123456','Mastercard','06/28'),(6,6,'1234567890123456','American Express','07/28');
/*!40000 ALTER TABLE `tarjetas` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `telefono`
--

LOCK TABLES `telefono` WRITE;
/*!40000 ALTER TABLE `telefono` DISABLE KEYS */;
/*!40000 ALTER TABLE `telefono` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `usuario`
--

LOCK TABLES `usuario` WRITE;
/*!40000 ALTER TABLE `usuario` DISABLE KEYS */;
INSERT INTO `usuario` VALUES (1,1,'cliente@example.com','cliente123','Carlos','Gómez','López','San José, Costa Rica'),(2,2,'maria@example.com','maria2023','María','Fernández','Hernández','Heredia, Costa Rica'),(3,3,'juan@example.com','juanpass','Juan','Pérez','Vargas','Alajuela, Costa Rica'),(4,1,'ana@example.com','anaSecure','Ana','Jiménez','Salas','Cartago, Costa Rica'),(5,1,'jose@example.com','jose1234','José','Ramírez','Campos','Puntarenas, Costa Rica'),(6,4,'admin@example.com','adminSecure','Junana','Pereira','Salas','Limon, Costa Rica'),(11111111,4,'ErSolisno@example.com','$2y$10$6hOnISn0n','Ericka','Solis','Nomeacuerdo','Alajuela,Grecia'),(118460089,4,'kebarriosca@example.com','$2y$10$f3xa2VLLf','Kendal','Barrios','Calderon','Alajuela,Guacima');
/*!40000 ALTER TABLE `usuario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary view structure for view `vistacantidadpedidosporestado`
--

DROP TABLE IF EXISTS `vistacantidadpedidosporestado`;
/*!50001 DROP VIEW IF EXISTS `vistacantidadpedidosporestado`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `vistacantidadpedidosporestado` AS SELECT 
 1 AS `IdEstado`,
 1 AS `EstadoFactura`,
 1 AS `CantidadPedidos`*/;
SET character_set_client = @saved_cs_client;

--
-- Temporary view structure for view `vistacombomascomprado`
--

DROP TABLE IF EXISTS `vistacombomascomprado`;
/*!50001 DROP VIEW IF EXISTS `vistacombomascomprado`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `vistacombomascomprado` AS SELECT 
 1 AS `IdCombo`,
 1 AS `Nombre`,
 1 AS `TotalCantidadVendida`*/;
SET character_set_client = @saved_cs_client;

--
-- Temporary view structure for view `vistacombosmenoscomprados`
--

DROP TABLE IF EXISTS `vistacombosmenoscomprados`;
/*!50001 DROP VIEW IF EXISTS `vistacombosmenoscomprados`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `vistacombosmenoscomprados` AS SELECT 
 1 AS `IdCombo`,
 1 AS `Nombre`,
 1 AS `TotalCantidadVendida`*/;
SET character_set_client = @saved_cs_client;

--
-- Temporary view structure for view `vistaproductomascomprado`
--

DROP TABLE IF EXISTS `vistaproductomascomprado`;
/*!50001 DROP VIEW IF EXISTS `vistaproductomascomprado`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `vistaproductomascomprado` AS SELECT 
 1 AS `IdProducto`,
 1 AS `Nombre`,
 1 AS `TotalCantidadVendida`*/;
SET character_set_client = @saved_cs_client;

--
-- Temporary view structure for view `vistaproductosmenoscomprados`
--

DROP TABLE IF EXISTS `vistaproductosmenoscomprados`;
/*!50001 DROP VIEW IF EXISTS `vistaproductosmenoscomprados`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `vistaproductosmenoscomprados` AS SELECT 
 1 AS `IdProducto`,
 1 AS `Nombre`,
 1 AS `TotalCantidadVendida`*/;
SET character_set_client = @saved_cs_client;

--
-- Dumping events for database 'db_sgp'
--

--
-- Dumping routines for database 'db_sgp'
--

--
-- Final view structure for view `vistacantidadpedidosporestado`
--

/*!50001 DROP VIEW IF EXISTS `vistacantidadpedidosporestado`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `vistacantidadpedidosporestado` AS select `ef`.`IdEstadoFactura` AS `IdEstado`,`ef`.`Nombre` AS `EstadoFactura`,count(`fe`.`IdFacturaE`) AS `CantidadPedidos` from (`estadofactura` `ef` left join `facturaencabezado` `fe` on(`fe`.`IdEstado` = `ef`.`IdEstadoFactura`)) group by `ef`.`IdEstadoFactura`,`ef`.`Nombre` order by `ef`.`IdEstadoFactura` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `vistacombomascomprado`
--

/*!50001 DROP VIEW IF EXISTS `vistacombomascomprado`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `vistacombomascomprado` AS select `c`.`IdCombo` AS `IdCombo`,`c`.`Nombre` AS `Nombre`,sum(`fd`.`Cantidad`) AS `TotalCantidadVendida` from (`facturadetalle` `fd` join `combo` `c` on(`fd`.`IdCombo` = `c`.`IdCombo`)) group by `c`.`IdCombo`,`c`.`Nombre` order by sum(`fd`.`Cantidad`) desc limit 3 */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `vistacombosmenoscomprados`
--

/*!50001 DROP VIEW IF EXISTS `vistacombosmenoscomprados`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `vistacombosmenoscomprados` AS select `c`.`IdCombo` AS `IdCombo`,`c`.`Nombre` AS `Nombre`,coalesce(sum(`fd`.`Cantidad`),0) AS `TotalCantidadVendida` from (`combo` `c` left join `facturadetalle` `fd` on(`c`.`IdCombo` = `fd`.`IdCombo`)) group by `c`.`IdCombo`,`c`.`Nombre` order by coalesce(sum(`fd`.`Cantidad`),0) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `vistaproductomascomprado`
--

/*!50001 DROP VIEW IF EXISTS `vistaproductomascomprado`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `vistaproductomascomprado` AS select `p`.`IdProducto` AS `IdProducto`,`p`.`Nombre` AS `Nombre`,sum(`fd`.`Cantidad`) AS `TotalCantidadVendida` from (`facturadetalle` `fd` join `producto` `p` on(`fd`.`IdProducto` = `p`.`IdProducto`)) group by `p`.`IdProducto`,`p`.`Nombre` order by sum(`fd`.`Cantidad`) desc limit 3 */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `vistaproductosmenoscomprados`
--

/*!50001 DROP VIEW IF EXISTS `vistaproductosmenoscomprados`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_general_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`localhost` SQL SECURITY DEFINER */
/*!50001 VIEW `vistaproductosmenoscomprados` AS select `p`.`IdProducto` AS `IdProducto`,`p`.`Nombre` AS `Nombre`,coalesce(sum(`fd`.`Cantidad`),0) AS `TotalCantidadVendida` from (`producto` `p` left join `facturadetalle` `fd` on(`p`.`IdProducto` = `fd`.`IdProducto`)) group by `p`.`IdProducto`,`p`.`Nombre` order by coalesce(sum(`fd`.`Cantidad`),0) */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

<<<<<<< HEAD
-- Dump completed on 2024-12-04  8:21:52
=======
-- Dump completed on 2024-12-03 12:54:24
>>>>>>> edf70733a0f219a9917e6c5da94ce8bc63484a97
