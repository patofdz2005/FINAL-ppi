-- MySQL dump 10.13  Distrib 8.1.0, for Linux (x86_64)
--
-- Host: localhost    Database: tienda_peces
-- ------------------------------------------------------
-- Server version	8.1.0

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `tienda_peces`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `tienda_peces` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `tienda_peces`;

--
-- Table structure for table `carrito`
--

DROP TABLE IF EXISTS `carrito`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `carrito` (
  `id_carrito` int NOT NULL AUTO_INCREMENT,
  `id_usuario` int NOT NULL,
  `id_producto` int NOT NULL,
  `cantidad` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`id_carrito`),
  UNIQUE KEY `id_usuario` (`id_usuario`,`id_producto`),
  KEY `id_producto` (`id_producto`),
  CONSTRAINT `carrito_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE,
  CONSTRAINT `carrito_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `categorias`
--

DROP TABLE IF EXISTS `categorias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categorias` (
  `id_categoria` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  PRIMARY KEY (`id_categoria`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `compras`
--

DROP TABLE IF EXISTS `compras`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `compras` (
  `id_compra` int NOT NULL AUTO_INCREMENT,
  `id_usuario` int NOT NULL,
  `fecha_compra` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `total` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id_compra`),
  KEY `id_usuario` (`id_usuario`),
  CONSTRAINT `compras_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `detalle_compra`
--

DROP TABLE IF EXISTS `detalle_compra`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `detalle_compra` (
  `id_detalle` int NOT NULL AUTO_INCREMENT,
  `id_compra` int NOT NULL,
  `id_producto` int NOT NULL,
  `cantidad` int NOT NULL DEFAULT '1',
  `precio_unitario` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id_detalle`),
  KEY `id_compra` (`id_compra`),
  KEY `id_producto` (`id_producto`),
  CONSTRAINT `detalle_compra_ibfk_1` FOREIGN KEY (`id_compra`) REFERENCES `compras` (`id_compra`) ON DELETE CASCADE,
  CONSTRAINT `detalle_compra_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `fotos_producto`
--

DROP TABLE IF EXISTS `fotos_producto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fotos_producto` (
  `id_foto` int NOT NULL AUTO_INCREMENT,
  `id_producto` int NOT NULL,
  `ruta_foto` varchar(255) NOT NULL,
  PRIMARY KEY (`id_foto`),
  KEY `id_producto` (`id_producto`),
  CONSTRAINT `fotos_producto_ibfk_1` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=89 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `peces_usuario`
--

DROP TABLE IF EXISTS `peces_usuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `peces_usuario` (
  `id_pez_usuario` int NOT NULL AUTO_INCREMENT,
  `id_usuario` int NOT NULL,
  `id_producto` int NOT NULL,
  `id_detalle` int DEFAULT NULL,
  `pos_x` int DEFAULT '0',
  `pos_y` int DEFAULT '0',
  PRIMARY KEY (`id_pez_usuario`),
  KEY `id_usuario` (`id_usuario`),
  KEY `id_producto` (`id_producto`),
  KEY `id_detalle` (`id_detalle`),
  CONSTRAINT `peces_usuario_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE,
  CONSTRAINT `peces_usuario_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`),
  CONSTRAINT `peces_usuario_ibfk_3` FOREIGN KEY (`id_detalle`) REFERENCES `detalle_compra` (`id_detalle`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `productos`
--

DROP TABLE IF EXISTS `productos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `productos` (
  `id_producto` int NOT NULL AUTO_INCREMENT,
  `id_categoria` int NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text,
  `precio` decimal(10,2) NOT NULL,
  `cantidad_almacen` int NOT NULL DEFAULT '0',
  `fabricante` varchar(100) DEFAULT NULL,
  `origen` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_producto`),
  KEY `id_categoria` (`id_categoria`),
  CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`)
) ENGINE=InnoDB AUTO_INCREMENT=89 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sombreros_usuario`
--

DROP TABLE IF EXISTS `sombreros_usuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sombreros_usuario` (
  `id_sombrero_usuario` int NOT NULL AUTO_INCREMENT,
  `id_usuario` int NOT NULL,
  `id_producto` int NOT NULL,
  `id_detalle` int DEFAULT NULL,
  `id_pez_usuario` int DEFAULT NULL,
  PRIMARY KEY (`id_sombrero_usuario`),
  UNIQUE KEY `id_pez_usuario` (`id_pez_usuario`),
  KEY `id_usuario` (`id_usuario`),
  KEY `id_producto` (`id_producto`),
  KEY `id_detalle` (`id_detalle`),
  CONSTRAINT `sombreros_usuario_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id_usuario`) ON DELETE CASCADE,
  CONSTRAINT `sombreros_usuario_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`),
  CONSTRAINT `sombreros_usuario_ibfk_3` FOREIGN KEY (`id_detalle`) REFERENCES `detalle_compra` (`id_detalle`) ON DELETE SET NULL,
  CONSTRAINT `sombreros_usuario_ibfk_4` FOREIGN KEY (`id_pez_usuario`) REFERENCES `peces_usuario` (`id_pez_usuario`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `id_usuario` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(150) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `fecha_nacimiento` date NOT NULL,
  `numero_tarjeta` varchar(19) DEFAULT NULL,
  `direccion_postal` varchar(255) DEFAULT NULL,
  `es_admin` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `correo` (`correo`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-03 20:17:33
-- MySQL dump 10.13  Distrib 8.1.0, for Linux (x86_64)
--
-- Host: localhost    Database: tienda_peces
-- ------------------------------------------------------
-- Server version	8.1.0

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Dumping data for table `categorias`
--

LOCK TABLES `categorias` WRITE;
/*!40000 ALTER TABLE `categorias` DISABLE KEYS */;
INSERT INTO `categorias` VALUES (2,'Caña'),(3,'Carnada'),(1,'Pez'),(4,'Sombrero');
/*!40000 ALTER TABLE `categorias` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `productos`
--

LOCK TABLES `productos` WRITE;
/*!40000 ALTER TABLE `productos` DISABLE KEYS */;
INSERT INTO `productos` VALUES (1,1,'Anchoa','¡Quitense de mi pizza!',200.00,60,'Dios','Mar Mediterráneo'),(2,1,'Pez ángel','No comprarlo es pecado',3000.00,20,'Dios','Amazonas'),(3,1,'Arapaima','Es ENOOOOORME',10000.00,7,'Dios','Amazonas'),(4,1,'Arowana','El pez de la semana',10000.00,7,'Dios','Sudeste Asiático'),(5,1,'Pez cuchillo barrado','Este pez nos asaltó',5000.00,20,'Dios','Pacífico Occidental'),(6,1,'Macropinna','Tiene mucho en que pensar',15000.00,3,'Dios','Pacífico Norte'),(7,1,'Betta','Todavía no sale el completo',2500.00,20,'Dios','Sudeste Asiático'),(8,1,'Rodeo amargo','Este pez tuvo un pasado oscuro',900.00,40,'Dios','Asia Oriental'),(9,1,'Lobina negra','Lo que me confunde es que nisiquiera es negro',400.00,60,'Dios','Norteamérica'),(10,1,'Pez Globo','Tócalo',5000.00,20,'Dios','Japón'),(11,1,'Marlín azul','Al final del día, este pez tiene un punto',10000.00,7,'Dios','Atlántico Tropical'),(12,1,'Agallas azules','No cualquiera es como él',180.00,60,'Dios','Norteamérica'),(13,1,'Pez mariposa','Una vez lo aventamos del barco para ver si volaba',1000.00,40,'Dios','Indo-Pacífico'),(14,1,'Carpa','Compra cuatro para montar un circo',300.00,60,'Dios','Eurasia'),(15,1,'Pez gato','Yo soy más de peces perro',800.00,40,'Dios','Norteamérica'),(16,1,'Salvelino','Rompimos como cuatro leyes internacionales para atrapar este pez',3800.00,20,'Dios','Ártico'),(17,1,'Salmón cerezo','Iría bien encima de tu helado',1000.00,40,'Dios','Japón'),(18,1,'Pez payaso','Es tan simpático que nos ayudó a escribir algunas descripciones de esta página',650.00,40,'Dios','Indo-Pacífico'),(19,1,'Celacanto','Su voz es hermosa',15000.00,2,'Dios','Islas Comoras'),(20,1,'Carpín','Compra cuatro para montar un cirquín',160.00,60,'Dios','Eurasia'),(21,1,'Gallo','Buscamos en internet por horas y no encontramos la coherencia de porqué se llama así',300.00,59,'Dios','Atlántico Norte'),(22,1,'Cacho','Compra muchos para armar el pez completo',240.00,60,'Dios','Europa'),(23,1,'Dorado','Se vende caro',15000.00,3,'Dios','Sudamérica'),(24,1,'Pez Balón','Por favor dejen de mandarnos videos de ustedes pateando este pobre pez al mar',2500.00,20,'Dios','Mar Profundo'),(25,1,'Gobio de río','Es feo cómo el mismo',400.00,60,'Dios','Asia Oriental'),(26,1,'Pejelagarto','SE METIÓ OTRO PEJELAGARTO',6000.00,8,'Dios','Norteamérica'),(27,1,'Cabeza de serpiente gigante','Hijo de su madre',5500.00,8,'Dios','Sudeste Asiático'),(28,1,'Jurel gigante','Mide 1.80 btw',4500.00,20,'Dios','Indo-Pacífico'),(29,1,'Trucha dorada','Este pez invirtió en bitcoin en 2009',15000.00,3,'Dios','Sierra Nevada'),(30,1,'Pez dorado','De dorado no tiene nada',1300.00,40,'Dios','China'),(31,1,'Gran tiburón blanco','Casi perdemos 3 pescadores consiguiendo este pez',15000.00,2,'Dios','Mares Templados'),(32,1,'Guppy','??????',1300.00,40,'Dios','Sudamérica'),(33,1,'Tiburón martillo','De los mejores chalanes que uno puede pedir',8000.00,8,'Dios','Mares Tropicales'),(34,1,'Jurel','Hasta eso nunca rompe su palabra',150.00,60,'Dios','Atlántico Norte'),(35,1,'Pez Killi','Pescar este pez hizo más seguro los mares',300.00,60,'Dios','Norteamérica'),(36,1,'Salmón real','Queríamos aclarar que este salmon no era fake',1800.00,20,'Dios','Pacífico Norte'),(37,1,'Koi','Para los otakus',4000.00,20,'Dios','Japón'),(38,1,'Locha','La verdad se nos están acabando las ideas para descripciones de estos peces',400.00,60,'Dios','Asia Oriental'),(39,1,'Mahi-mahi','Con un nombre así, este pez nunca conocerá la depresión',6000.00,8,'Dios','Mares Tropicales'),(40,1,'Morena','La esperanza de México',2000.00,20,'Dios','Arrecifes Tropicales'),(41,1,'Pez napoleón','Si lo dejas libre inmediatamente intentará conquistar Austria',10000.00,8,'Dios','Indo-Pacífico'),(42,1,'Tetra neón','Estúpidamente fácil de pescar',500.00,60,'Dios','Amazonas'),(43,1,'Pez doctor','Este pez gana muy bien',1500.00,40,'Dios','Medio Oriente'),(44,1,'Pez remo','Esa madre no la hizo Dios',9000.00,7,'Satanás','Mar Profundo'),(45,1,'Pez luna','No se necesita bloqueador para pescar este pez',4000.00,19,'Dios','Océanos Templados'),(46,1,'Lenguado japonés','No le intentes hacer plática que no lo vas a entender',800.00,39,'Dios','Japón'),(47,1,'Cacho pálido','El único pez que usa bloqueador',200.00,60,'Dios','Asia Oriental'),(48,1,'Lucio','Por su nombre, pensábamos que era brasileño',1800.00,20,'Dios','Hemisferio Norte'),(49,1,'Piraña','Si siguen ordenándonos este pez, nos vamos a quedar sin dedos',2500.00,20,'Dios','Amazonas'),(50,1,'Eperlano de estanque','Huele terrible',500.00,60,'Dios','Japón'),(51,1,'Pez dorado telescopio','Es muy fácil de perder tengan cuidado',1300.00,40,'Dios','China'),(52,1,'Pez erizo','No es tan rápido y azul como esperábamos, no lo toquen ',250.00,60,'Dios','Indo-Pacífico'),(53,1,'Pez arcoíris','¿Feliz pride?',800.00,39,'Dios','Australia'),(54,1,'Ranchú','Supongo que darle ensalada sería algo ad hoc',4500.00,20,'Dios','Japón'),(55,1,'Raya','Los peces de nuestro acuario tratan al pobre como tapete',3000.00,20,'Dios','Mares Tropicales'),(56,1,'Huachinango','Si no eres mexicano este pez se llama \"Pargo Rojo\"',3000.00,20,'Dios','Golfo Mexicano'),(57,1,'Anguila cinta','Luego las usamos para atar los peces que enviamos de regalo',600.00,38,'Dios','Indo-Pacífico'),(58,1,'Bichir ensillado','Para que se sienten a reflexionar',4000.00,20,'Dios','África Central'),(59,1,'Salmón','No tengo absolutamente nada que decir sobre este pez',700.00,40,'Dios','Atlántico Norte'),(60,1,'Tiburón sierra','El verdadero chainsaw man',12000.00,2,'Dios','Pacífico Sur'),(61,1,'Lubina','El pez más genérico de todos los tiempos, este pez escucha Coldplay',400.00,59,'Dios','Mar Mediterráneo'),(62,1,'Caballito de mar','A veces los ponemos a competir por dinero',1100.00,40,'Dios','Aguas Costeras'),(63,1,'Calamar','Es cómo el de Splatoon pero más aburrido',500.00,60,'Dios','Océano Pacífico'),(64,1,'Taimen','¡Estos pueden vivir hasta 20 años! Me pregunto si saben hacer derivadas parciales',15000.00,3,'Dios','Siberia'),(65,1,'Esturión','Es de esos peces que ves y te das cuenta  que su apariencia no ha cambiado en los 300 millones de años que ha existido',10000.00,8,'Dios','Mar Caspio'),(66,1,'Rémora','Cuando lo vimos por primera ves pensamos que alguien lo había pisado',1500.00,40,'Dios','Mares Tropicales'),(67,1,'Pez cirujano','Este gana más que el pez doctor',1000.00,40,'Dios','Indo-Pacífico'),(68,1,'Ayu','Creo que llegamos demasiado tarde...',900.00,40,'Dios','Japón'),(69,1,'Tilapia','Este pez come de todo. Al igual que yo, tengo problemas alimenticios',800.00,40,'Dios','Río Nilo'),(70,1,'Atún','Estos peces pueden nadar mientras duermen, algo parecido a mí trabajando en descripciones de peces a las 2 de la mañana',7000.00,7,'Dios','Atlántico Norte'),(71,1,'Tiburón ballena','No tengo ni idea de cómo mi equipo logró pescar este pez, ni de cómo vas a guardar este pez',13000.00,3,'Dios','Aguas Tropicales'),(72,1,'Perca amarilla','Algo curioso de este pobre pez es que casi toda la cadena alimenticia se lo quiere comer',300.00,60,'Dios','Norteamérica'),(73,1,'Pez león cebra','El pobre tiene una crisis de identidad seria',500.00,60,'Dios','Indo-Pacífico'),(74,4,'Gorra de béisbol','¿Crees que todos los peces le irían a los Marlins de Miami? ¿O depende de su región?',80.00,50,'Fish Hat Co.','Estados Unidos'),(75,4,'Gorro de fiesta','Reserva este gorro al pez que mejor te cae, no todos merecen este honor',90.00,49,'Fish Hat Co.','Estados Unidos'),(76,4,'Gorro de dormir','Para el pez más flojo, evidentemente ni el Pez Atún ni yo llevaríamos este sombrero',100.00,49,'Fish Hat Co.','Europa'),(77,4,'Gorro de Año Nuevo','Estamos intentando deshacernos de como 40 gorros de \"Feliz 2014\" que encontramos en el almacén ',120.00,39,'Fish Hat Co.','Nueva York'),(78,4,'Sombrero','Para tu pez más mexicano',150.00,40,'Fish Hat Co.','México'),(79,4,'Birrete','Para tu pez que se tuvo que desvelar corrigiendo código de SQL por 4 años',180.00,39,'Fish Hat Co.','Oxford'),(80,4,'Sombrero vaquero de ratán','Nunca entendí estos gorros, ¿quieres protegerte del sol poniéndole hoyos a tu sombrero?',200.00,40,'Fish Hat Co.','Oeste Americano'),(81,4,'Sombrero vaquero de cuero crudo','Para tu pez que monta y dice Yihaw',220.00,30,'Fish Hat Co.','Oeste Americano'),(82,4,'Sombrero de copa','Solo los peces más distinguidos portan este sombrero',250.00,28,'Fish Hat Co.','Londres'),(83,4,'Sombrero ranger gris','Este sombrero aumentará el factor \"cool\" de tus peces por un 75%',280.00,29,'Fish Hat Co.','Texas'),(84,4,'Sombrero ranger café','No se puede pedir un sombrero más western',280.00,29,'Fish Hat Co.','Texas'),(85,4,'Sombrero de mago','Tus peces requieren cierto nivel de poder para no pulverizarse inmediatamente al portar este gorro',300.00,23,'Fish Hat Co.','Persia'),(86,4,'Sombrero de hechicero','Solo el más sabio y poderoso de tus peces puede portar este sombrero, o también cualquier Salmón',350.00,20,'Fish Hat Co.','Europa Medieval'),(87,4,'Gorro de Santa','Santa es real y es tu pez de mascota',130.00,40,'Fish Hat Co.','Laponia'),(88,4,'Gorro de menso','Para tu pez más tonto',20.00,50,'Tonto Co.','México');
/*!40000 ALTER TABLE `productos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping data for table `fotos_producto`
--

LOCK TABLES `fotos_producto` WRITE;
/*!40000 ALTER TABLE `fotos_producto` DISABLE KEYS */;
INSERT INTO `fotos_producto` VALUES (1,1,'img_peces/Anchovy.webp'),(2,2,'img_peces/Angelfish.webp'),(3,3,'img_peces/Arapaima.webp'),(4,4,'img_peces/Arowana.webp'),(5,5,'img_peces/Barred Knifejaw.webp'),(6,6,'img_peces/Barreleye.webp'),(7,7,'img_peces/Betta.webp'),(8,8,'img_peces/Bitterling.webp'),(9,9,'img_peces/Black Bass.webp'),(10,10,'img_peces/Blowfish.webp'),(11,11,'img_peces/Blue Marlin.webp'),(12,12,'img_peces/Bluegill.webp'),(13,13,'img_peces/Butterfly Fish.webp'),(14,14,'img_peces/Carp.webp'),(15,15,'img_peces/Catfish.webp'),(16,16,'img_peces/Char.webp'),(17,17,'img_peces/Cherry Salmon.webp'),(18,18,'img_peces/Clown Fish.webp'),(19,19,'img_peces/Coelacanth.webp'),(20,20,'img_peces/Crucian Carp.webp'),(21,21,'img_peces/Dab.webp'),(22,22,'img_peces/Dace.webp'),(23,23,'img_peces/Dorado.webp'),(24,24,'img_peces/Football Fish.webp'),(25,25,'img_peces/Freshwater Goby.webp'),(26,26,'img_peces/Gar.webp'),(27,27,'img_peces/Giant Snakehead.webp'),(28,28,'img_peces/Giant Trevally.webp'),(29,29,'img_peces/Golden Trout.webp'),(30,30,'img_peces/Goldfish.webp'),(31,31,'img_peces/Great White Shark.webp'),(32,32,'img_peces/Guppy.webp'),(33,33,'img_peces/Hammerhead Shark.webp'),(34,34,'img_peces/Horse Mackerel.webp'),(35,35,'img_peces/Killifish.webp'),(36,36,'img_peces/King Salmon.webp'),(37,37,'img_peces/Koi.webp'),(38,38,'img_peces/Loach.webp'),(39,39,'img_peces/Mahi-mahi.webp'),(40,40,'img_peces/Moray Eel.webp'),(41,41,'img_peces/Napoleonfish.webp'),(42,42,'img_peces/Neon Tetra.webp'),(43,43,'img_peces/Nibble Fish.webp'),(44,44,'img_peces/Oarfish.webp'),(45,45,'img_peces/Ocean Sunfish.webp'),(46,46,'img_peces/Olive Flounder.webp'),(47,47,'img_peces/Pale Chub.webp'),(48,48,'img_peces/Pike.webp'),(49,49,'img_peces/Piranha.webp'),(50,50,'img_peces/Pond Smelt.webp'),(51,51,'img_peces/Pop-eyed Goldfish.webp'),(52,52,'img_peces/Puffer Fish.webp'),(53,53,'img_peces/Rainbowfish.webp'),(54,54,'img_peces/Ranchu Goldfish.webp'),(55,55,'img_peces/Ray.webp'),(56,56,'img_peces/Red Snapper.webp'),(57,57,'img_peces/Ribbon Eel.webp'),(58,58,'img_peces/Saddled Bichir.webp'),(59,59,'img_peces/Salmon.webp'),(60,60,'img_peces/Saw Shark.webp'),(61,61,'img_peces/Sea Bass.webp'),(62,62,'img_peces/Seahorse.webp'),(63,63,'img_peces/Squid.webp'),(64,64,'img_peces/Stringfish.webp'),(65,65,'img_peces/Sturgeon.webp'),(66,66,'img_peces/Suckerfish.webp'),(67,67,'img_peces/Surgeonfish.webp'),(68,68,'img_peces/Sweetfish.webp'),(69,69,'img_peces/Tilapia.webp'),(70,70,'img_peces/Tuna.webp'),(71,71,'img_peces/Whale Shark.webp'),(72,72,'img_peces/Yellow Perch.webp'),(73,73,'img_peces/Zebra Turkeyfish.webp'),(74,74,'img_sombreros/Baseball_Cap.png'),(75,75,'img_sombreros/Party_hat.png'),(76,76,'img_sombreros/Sleepy_hat.webp'),(77,77,'img_sombreros/New_year_hat.webp'),(78,78,'img_sombreros/Sombrero.webp'),(79,79,'img_sombreros/Scholar_hat.webp'),(80,80,'img_sombreros/Rattan_cowboy_hat.png'),(81,81,'img_sombreros/Rawhide_cowboy_hat.png'),(82,82,'img_sombreros/Tuxedo_hat.png'),(83,83,'img_sombreros/Ranger_grey_hat.png'),(84,84,'img_sombreros/Ranger_brown_hat.png'),(85,85,'img_sombreros/Mage_hat.webp'),(86,86,'img_sombreros/Wizard_hat.webp'),(87,87,'img_sombreros/Santa_Hat.webp'),(88,88,'img_productos/1796327784.webp');
/*!40000 ALTER TABLE `fotos_producto` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-03 20:17:45
