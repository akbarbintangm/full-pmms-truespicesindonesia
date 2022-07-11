-- MariaDB dump 10.19  Distrib 10.4.21-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: classification_c45
-- ------------------------------------------------------
-- Server version	10.4.21-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `activity_log`
--

DROP TABLE IF EXISTS `activity_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_log` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `log_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint(20) unsigned DEFAULT NULL,
  `causer_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_id` bigint(20) unsigned DEFAULT NULL,
  `properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`properties`)),
  `batch_uuid` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `subject` (`subject_type`,`subject_id`),
  KEY `causer` (`causer_type`,`causer_id`),
  KEY `activity_log_log_name_index` (`log_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_log`
--

LOCK TABLES `activity_log` WRITE;
/*!40000 ALTER TABLE `activity_log` DISABLE KEYS */;
/*!40000 ALTER TABLE `activity_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `containers`
--

DROP TABLE IF EXISTS `containers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `containers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `container_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `container_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `inside_measurement` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `outside_measurement` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `roof_opening` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `door_open` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `swing_opening` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `load_capacity` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `container_weight` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `max_load_weight` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=301 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `containers`
--

LOCK TABLES `containers` WRITE;
/*!40000 ALTER TABLE `containers` DISABLE KEYS */;
INSERT INTO `containers` VALUES (1,'DRYU 232023-0','Dry','20 Feet','low','no','no','small','no','low','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(2,'DRYU 232023-1','Dry','40 Feet','medium','no','no','small','no','medium','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(3,'DRYU 232023-2','Dry','40 Feet High Cube','medium','no','no','small','no','high','medium','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(4,'DRYU 232023-3','Dry','45 Feet','high','no','no','small','no','super high','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(5,'CCLU 313833-0','Refeer','20 Feet','low','low','no','small','no','super low','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(6,'CCLU 313833-1','Refeer','40 Feet High Cube','medium','high','no','small','no','medium','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(7,'TAKU 602944-9','Flat Rack','20 Feet','low','low','no','no','no','super low','medium','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(8,'TAKU 602944-1','Flat Rack','40 Feet','medium','high','no','no','no','medium','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(9,'TGHU 276185-0','Open Top','20 Feet','low','no','medium','medium','small','low','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(10,'TGHU 276185-1','Open Top','40 Feet','medium','no','medium','large','small','medium','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(11,'TGHU 276185-2','Open Top','40 Feet High Cube','medium','no','medium','large','small','super high','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(12,'ICBU 250826-1','Dry','40 Feet','medium','no','no','medium','no','medium','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(13,'CICU 858944-4','Refeer','20 Feet','low','low','no','small','no','low','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(14,'ICBU 249113-2','Refeer','20 Feet','low','no','no','small','no','medium','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(15,'TERU 919651-5','Dry','20 Feet','low','no','no','large','no','super low','super light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(16,'ICBU 249434-2','Dry','45 Feet','high','high','no','large','no','high','heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(17,'TERU 190657-7','Refeer','40 Feet','high','high','no','large','no','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(18,'CICU 860108-8','Flat Rack','40 Feet','high','medium','no','no','no','super high','heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(19,'TAKU 245058-0','Open Top','40 Feet High Cube','medium','no','large','large','large','high','heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(20,'ICBU 248402-5','Dry','40 Feet High Cube','medium','no','no','large','no','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(21,'TERU 919643-3','Flat Rack','20 Feet','medium','medium','no','no','no','medium','medium','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(22,'TAKU 241854-6','Open Top','40 Feet','medium','high','large','medium','large','medium','medium','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(23,'ICBU 248911-4','Refeer','20 Feet','medium','medium','no','medium','no','medium','medium','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(24,'ICBU 250254-0','Dry','45 Feet','high','high','no','large','no','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(25,'TAKU 247828-9','Dry','45 Feet','high','high','no','large','no','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(26,'TAKU 242396-4','Open Top','40 Feet High Cube','high','high','medium','large','large','medium','medium','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(27,'ICBU 252353-8','Open Top','20 Feet','low','no','medium','small','no','low','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(28,'TAKU 243583-6','Dry','45 Feet','high','no','no','large','large','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(29,'TAKU 245795-9','Refeer','20 Feet','low','low','no','no','no','low','super light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(30,'ICBU 250768-7','Flat Rack','20 Feet','low','low','no','no','no','super low','super light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(31,'ICBU 251707-3','Dry','20 Feet','low','low','no','small','small','low','low','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(32,'TAKU 240781-3','Dry','40 Feet','medium','medium','no','large','no','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(33,'TAKU 247627-0','Refeer','40 Feet High Cube','medium','medium','no','large','large','medium','high','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(34,'TAKU 601863-5','Open Top','40 Feet High Cube','high','high','large','large','large','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(35,'CICU 860520-5','Refeer','20 Feet','low','low','no','small','large','super low','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(36,'TAKU 254974-1','Flat Rack','20 Feet','low','low','no','no','no','low','low','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(37,'TAKU 246856-8','Open Top','40 Feet High Cube','large','no','large','large','large','super high','medium','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(38,'ICBU 252758-0','Dry','20 Feet','low','low','no','small','no','medium','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(39,'TAKU 253207-6','Dry','40 Feet','medium','no','no','small','small','medium','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(40,'ICBU 250546-8','Refeer','40 Feet High Cube','medium','high','no','small','small','medium','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(41,'TAKU 245309-0','Refeer','40 Feet High Cube','high','high','no','large','large','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(42,'TERU 180949-1','Open Top','20 Feet','low','no','medium','medium','small','low','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(43,'CICU 859551-3','Dry','40 Feet','medium','no','no','large','no','medium','large','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(44,'TAKU 226378-4','Open Top','40 Feet','low','no','medium','medium','small','low','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(45,'ICBU 249874-9','Refeer','20 Feet','low','low','no','medium','no','super low','super light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(46,'TAKU 247769-9','Dry','40 Feet','medium','no','no','small','small','medium','medium','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(47,'TERU 180446-1','Flat Rack','40 Feet','medium','high','no','no','no','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(48,'ICBU 250625-3','Refeer','40 Feet High Cube','medium','medium','no','large','large','high','high','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(49,'TAKU 246952-2','Open Top','40 Feet High Cube','high','high','medium','large','large','super high','medium','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(50,'TAKU 244576-8','Refeer','20 Feet','low','low','no','small','small','super low','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(51,'ICBU 248532-0','Refeer','40 Feet High Cube','medium','high','no','small','small','medium','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(52,'TAKU 240233-9','Flat Rack','40 Feet','medium','high','no','no','no','high','heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(53,'TAKU 246842-3','Refeer','20 Feet','medium','medium','no','medium','medium','super low','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(54,'CICU 859148-3','Refeer','40 Feet High Cube','medium','high','no','medium','medium','medium','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(55,'ICBU 252571-5','Refeer','20 Feet','medium','medium','no','medium','medium','super low','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(56,'CICU 858792-4','Dry','45 Feet','high','no','no','large','large','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(57,'TAKU 245777-4','Refeer','40 Feet High Cube','high','high','no','large','large','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(58,'CICU 859222-1','Flat Rack','40 Feet','high','high','no','no','no','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(59,'TAKU 254277-3','Open Top','40 Feet High Cube','high','no','large','large','large','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(60,'TAKU 254712-1','Dry','20 Feet','low','no','no','small','no','low','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(61,'TERU 190961-4','Refeer','20 Feet','low','low','no','small','no','super low','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(62,'ICBU 252138-7','Flat Rack','20 Feet','low','low','no','no','no','super low','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(63,'TAKU 246614-3','Open Top','20 Feet','low','no','medium','medium','small','low','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(64,'CICU 860200-0','Flat Rack','20 Feet','low','low','no','no','no','low','super light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(65,'TAKU 241534-1','Open Top','40 Feet High Cube','high','high','large','large','large','high','heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(66,'TGHU 274482-1','Refeer','20 Feet','low','low','no','small','large','super low','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(67,'TAKU 233015-7','Refeer','20 Feet','low','low','no','small','small','super low','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(68,'TAKU 247830-8','Refeer','40 Feet High Cube','high','high','no','small','small','medium','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(69,'TERU 190557-4','Flat Rack','40 Feet','high','high','no','no','no','high','heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(70,'TAKU 225720-4','Open Top','20 Feet','low','no','no','medium','small','low','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(71,'TERU 190455-0','Open Top','40 Feet','medium','no','medium','large','small','medium','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(72,'TAKU 254292-1','Refeer','20 Feet','low','low','no','large','no','super low','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(73,'TAKU 239037-2','Dry','40 Feet','medium','no','no','large','no','medium','medium','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(74,'TAKU 247297-4','Refeer','20 Feet','low','low','no','small','large','super low','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(75,'TAKU 602055-0','Open Top','40 Feet','low','no','medium','medium','small','low','light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(76,'ICBU 251270-2','Dry','20 Feet','medium','no','no','small','no','low','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(77,'TAKU 227834-1','Refeer','20 Feet','low','low','no','small','no','super low','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(78,'TAKU 240933-3','Flat Rack','20 Feet','medium','low','no','no','no','super low','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(79,'ICBU 249789-2','Open Top','20 Feet','low','no','medium','medium','small','low','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(80,'TAKU 235185-9','Refeer','40 Feet High Cube','high','medium','no','large','large','medium','high','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(81,'ICBU 250601-6','Dry','45 Feet','high','no','no','large','large','super high','super heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(82,'TAKU 230452-2','Dry','45 Feet','high','no','no','large','large','high','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(83,'TAKU 255254-0','Flat Rack','20 Feet','low','low','no','no','no','low','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(84,'ICBU 249018-3','Open Top','20 Feet','medium','no','medium','medium','small','low','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(85,'ICBU 250952-4','Flat Rack','20 Feet','low','low','no','no','no','low','super light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(86,'TERU 919668-6','Open Top','40 Feet High Cube','high','high','large','large','large','super high','heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(87,'ICBU 250231-9','Refeer','20 Feet','medium','low','no','small','small','super low','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(88,'TAKU 234711-8','Dry','20 Feet','low','no','no','large','no','super low','super light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(89,'TAKU 238909-4','Dry','45 Feet','high','high','no','large','no','high','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(90,'ICBU 248176-7','Refeer','40 Feet','medium','high','no','large','no','super high','super heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(91,'CICU 858859-8','Refeer','40 Feet High Cube','high','high','no','large','large','super high','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(92,'TAKU 244306-6','Flat Rack','40 Feet','high','high','no','no','no','high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(93,'TERU 181050-9','Open Top','40 Feet High Cube','high','no','large','large','large','medium','medium','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(94,'TAKU 237856-7','Open Top','20 Feet','low','no','medium','small','no','low','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(95,'ICBU 250583-2','Dry','45 Feet','high','no','no','large','large','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(96,'TERU 190660-9','Refeer','20 Feet','low','low','no','no','no','low','super light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(97,'ICBU 252918-2','Flat Rack','20 Feet','low','low','no','no','no','super low','super light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(98,'TERU 190455-6','Open Top','40 Feet High Cube','high','no','large','large','large','high','super heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(99,'TAKU 247288-7','Dry','20 Feet','low','low','no','small','medium','low','low','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(100,'TERU 181052-3','Dry','40 Feet','medium','medium','no','large','no','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(101,'TAKU 231001-6','Flat Rack','20 Feet','medium','low','no','no','no','low','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(102,'TERU 919680-8','Open Top','20 Feet','medium','no','medium','medium','small','low','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(103,'TAKU 254370-1','Refeer','40 Feet High Cube','medium','high','no','small','small','medium','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(104,'DRYU 232505-5','Flat Rack','40 Feet','medium','high','no','no','no','high','heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(105,'ICBU 252981-3','Refeer','20 Feet','low','medium','no','medium','medium','super low','super light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(106,'ICBU 252099-2','Flat Rack','40 Feet High Cube','low','high','no','large','no','super high','light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(107,'ICBU 252080-0','Dry','20 Feet','medium','no','medium','medium','no','low','super heavy','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(108,'TAKU 247789-4','Refeer','20 Feet','medium','high','medium','no','medium','low','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(109,'TAKU 255247-3','Flat Rack','20 Feet','low','medium','no','large','no','medium','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(110,'TAKU 247383-6','Open Top','40 Feet High Cube','medium','medium','no','no','medium','super high','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(111,'TAKU 243264-7','Flat Rack','40 Feet','low','no','no','large','large','super high','heavy','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(112,'CICU 859361-3','Flat Rack','20 Feet','medium','high','medium','large','large','medium','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(113,'TERU 919677-3','Refeer','40 Feet','medium','no','medium','no','small','super high','light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(114,'TAKU 229514-3','Open Top','20 Feet','low','high','medium','large','small','super high','super heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(115,'TGHU 276184-0','Refeer','40 Feet High Cube','medium','no','no','no','medium','medium','super heavy','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(116,'CICU 860106-7','Open Top','40 Feet','low','high','medium','no','medium','medium','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(117,'CICU 859130-7','Dry','40 Feet','medium','medium','medium','large','small','low','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(118,'TAKU 229263-2','Refeer','20 Feet','low','high','no','large','large','medium','light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(119,'ICBU 249100-3','Open Top','20 Feet','high','high','no','no','small','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(120,'TAKU 246665-2','Refeer','40 Feet High Cube','medium','no','no','no','medium','medium','super heavy','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(121,'ICBU 250414-2','Dry','45 Feet','high','no','no','large','large','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(122,'TAKU 234239-5','Open Top','20 Feet','high','high','no','no','small','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(123,'ICBU 252500-0','Open Top','40 Feet','low','no','medium','medium','small','low','light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(124,'TAKU 244564-4','Flat Rack','40 Feet','medium','high','no','no','no','high','heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(125,'TAKU 237962-4','Dry','40 Feet','medium','medium','no','large','no','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(126,'ICBU 252228-0','Dry','40 Feet','medium','medium','no','large','no','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(127,'TAKU 243323-7','Refeer','20 Feet','low','no','no','small','no','medium','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(128,'CICU 858929-6','Dry','40 Feet','medium','no','no','medium','no','medium','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(129,'ICBU 251842-3','Refeer','40 Feet','high','high','no','large','no','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(130,'ICBU 250972-0','Open Top','20 Feet','medium','no','medium','medium','small','low','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(131,'TAKU 235952-5','Dry','20 Feet','low','no','no','large','no','super low','super light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(132,'TAKU 240414-1','Flat Rack','40 Feet','low','no','no','large','large','super high','heavy','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(133,'TERU 180343-3','Open Top','20 Feet','low','no','small','medium','small','low','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(134,'TERU 180342-9','Refeer','20 Feet','low','medium','no','medium','medium','super low','super light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(135,'TAKU 255866-1','Refeer','40 Feet','medium','high','no','large','no','super high','super heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(136,'TAKU 235597-8','Flat Rack','20 Feet','medium','low','no','no','no','low','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(137,'TAKU 236228-3','Dry','40 Feet','medium','no','no','small','small','medium','medium','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(138,'TAKU 254138-1','Open Top','20 Feet','medium','no','medium','medium','small','low','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(139,'TERU 120331-5','Flat Rack','20 Feet','low','low','no','no','no','super low','super light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(140,'TERU 160716-8','Open Top','40 Feet High Cube','high','no','large','large','large','high','super heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(141,'TAKU 229865-1','Refeer','40 Feet High Cube','medium','high','no','small','small','medium','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(142,'DRYU 600783-3','Dry','45 Feet','high','no','no','large','large','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(143,'ICBU 248278-4','Open Top','20 Feet','medium','no','medium','medium','small','low','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(144,'TAKU 254022-0','Open Top','20 Feet','medium','no','no','medium','large','low','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(145,'TAKU 226485-7','Dry','45 Feet','high','high','large','no','large','super high','super heavy','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(146,'TAKU 230791-7','Refeer','20 Feet','low','medium','no','medium','medium','super low','super light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(147,'TERU 140841-0','Flat Rack','40 Feet','low','no','medium','no','small','super low','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(148,'TAKU 244283-5','Flat Rack','40 Feet','low','high','large','small','no','low','super light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(149,'TAKU 229414-7','Dry','40 Feet High Cube','high','medium','no','large','small','super high','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(150,'TAKU 224169-8','Open Top','40 Feet High Cube','low','no','no','medium','small','medium','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(151,'TERU 180445-4','Flat Rack','40 Feet High Cube','low','no','medium','large','no','super high','light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(152,'TERU 190455-4','Refeer','40 Feet High Cube','low','medium','no','medium','no','super low','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(153,'ICBU 249710-4','Open Top','20 Feet','low','no','no','medium','large','low','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(154,'TAKU 241286-7','Dry','40 Feet','medium','medium','no','large','small','super high','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(155,'ICBU 249065-0','Flat Rack','20 Feet','low','no','no','large','no','super low','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(156,'ICBU 249638-7','Flat Rack','40 Feet','low','high','no','large','no','super high','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(157,'ICBU 249670-4','Refeer','40 Feet','medium','medium','medium','large','medium','medium','super light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(158,'TAKU 221210-7','Open Top','40 Feet High Cube','medium','no','medium','medium','large','low','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(159,'TAKU 223198-2','Dry','20 Feet','high','medium','no','large','medium','super high','super light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(160,'ICBU 252473-0','Refeer','20 Feet','high','medium','medium','small','no','super high','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(161,'TAKU 229425-5','Flat Rack','20 Feet','low','high','medium','large','no','low','light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(162,'ICBU 252545-9','Refeer','20 Feet','low','medium','no','medium','medium','super low','super light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(163,'ICBU 249312-0','Open Top','40 Feet','medium','no','no','medium','no','low','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(164,'ICBU 252538-2','Dry','40 Feet High Cube','low','medium','medium','large','large','super high','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(165,'TAKU 603195-6','Open Top','40 Feet','medium','low','no','large','no','low','medium','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(166,'TAKU 226676-2','Flat Rack','20 Feet','low','high','medium','large','no','low','light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(167,'TAKU 603416-9','Refeer','40 Feet','high','medium','no','medium','medium','super low','super light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(168,'TAKU 227238-5','Open Top','40 Feet High Cube','low','no','no','medium','no','low','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(169,'TAKU 226183-7','Dry','20 Feet','medium','low','medium','large','no','super high','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(170,'TAKU 244131-4','Flat Rack','20 Feet','low','no','medium','large','no','low','light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(171,'TAKU 253264-6','Refeer','40 Feet','low','medium','medium','medium','medium','super low','super light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(172,'ICBU 252136-6','Open Top','40 Feet High Cube','medium','no','no','medium','no','low','super heavy','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(173,'TERU 190658-7','Dry','40 Feet High Cube','low','no','medium','large','medium','super high','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(174,'TAKU 226738-9','Flat Rack','20 Feet','low','high','no','large','small','low','light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(175,'PJSU 261539-4','Refeer','40 Feet','medium','medium','medium','medium','no','super low','super light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(176,'ICBU 250228-4','Open Top','40 Feet High Cube','low','no','small','medium','no','low','medium','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(177,'TAKU 227716-0','Dry','40 Feet High Cube','medium','high','medium','large','large','super high','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(178,'TAKU 238056-4','Open Top','20 Feet','medium','high','no','large','no','low','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(179,'ICBU 605153-2','Open Top','20 Feet','low','no','medium','medium','large','low','super light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(180,'ICBU 604885-8','Open Top','20 Feet','medium','no','no','medium','large','low','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(181,'TAKU 229951-3','Dry','45 Feet','high','high','no','no','no','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(182,'TAKU 224720-6','Dry','20 Feet','high','medium','no','large','no','super high','super light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(183,'TAKU 227617-0','Refeer','20 Feet','high','medium','medium','small','no','super high','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(184,'TAKU 222842-2','Flat Rack','20 Feet','low','high','medium','large','no','low','light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(185,'ICBU 250294-1','Refeer','20 Feet','low','medium','no','no','no','super low','super light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(186,'TAKU 229848-2','Dry','20 Feet','medium','low','no','no','no','super high','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(187,'TAKU 228808-3','Flat Rack','20 Feet','low','no','medium','large','no','low','light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(188,'TAKU 225013-3','Refeer','40 Feet','low','medium','medium','medium','medium','super low','super light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(189,'TAKU 226414-2','Flat Rack','20 Feet','low','high','no','no','no','low','light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(190,'TAKU 237335-4','Refeer','20 Feet','low','medium','no','medium','medium','super low','super light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(191,'TAKU 601075-8','Open Top','40 Feet','medium','no','no','medium','no','low','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(192,'TAKU 605890-0','Dry','40 Feet High Cube','low','medium','medium','large','large','super high','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(193,'CICU 859449-8','Open Top','40 Feet','medium','low','no','no','no','low','high','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(194,'TAKU 223546-3','Flat Rack','20 Feet','low','high','medium','large','no','low','super light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(195,'TAKU 244655-3','Refeer','40 Feet','high','medium','no','medium','medium','super low','super light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(196,'TAKU 230835-9','Refeer','40 Feet High Cube','medium','medium','no','no','large','medium','high','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(197,'TAKU 245196-6','Dry','45 Feet','high','high','no','large','no','high','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(198,'TAKU 246007-9','Refeer','40 Feet','medium','high','no','large','no','high','heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(199,'ICBU 251104-9','Refeer','40 Feet High Cube','high','high','no','large','large','super high','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(200,'TAKU 240054-7','Flat Rack','40 Feet','high','high','no','no','no','high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(201,'TAKU 238755-3','Open Top','40 Feet High Cube','high','no','large','large','large','medium','medium','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(202,'TAKU 245303-8','Open Top','20 Feet','low','no','medium','small','no','low','medium','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(203,'TAKU 604187-2','Flat Rack','20 Feet','low','high','no','no','no','super high','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(204,'TAKU 224655-5','Refeer','40 Feet','medium','medium','no','medium','no','high','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(205,'ICBU 605546-1','Dry','40 Feet High Cube','medium','high','no','medium','large','high','light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(206,'TAKU 235263-9','Open Top','20 Feet','low','high','medium','medium','small','low','medium','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(207,'TERU 130336-8','Refeer','40 Feet','high','medium','no','large','no','high','heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(208,'TAKU 238612-0','Dry','40 Feet High Cube','high','high','no','large','no','super high','light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(209,'ICBU 252124-2','Flat Rack','20 Feet','low','low','no','no','no','medium','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(210,'TAKU 235219-8','Open Top','20 Feet','low','no','medium','small','medium','low','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(211,'ICBU 252851-9','Dry','45 Feet','high','high','no','no','no','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(212,'TAKU 246107-5','Dry','20 Feet','low','medium','no','large','no','high','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(213,'ICBU 250518-0','Flat Rack','40 Feet','high','no','no','no','no','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(214,'TAKU 225070-3','Open Top','40 Feet','low','no','large','large','medium','high','heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(215,'TAKU 235048-8','Refeer','20 Feet','low','medium','no','small','no','low','super light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(216,'TERU 180343-6','Open Top','40 Feet High Cube','medium','no','large','medium','medium','high','heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(217,'TERU 180446-0','Dry','40 Feet High Cube','low','no','no','large','no','super high','light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(218,'TAKU 228541-7','Flat Rack','20 Feet','low','high','no','no','no','medium','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(219,'TERU 130336-5','Refeer','40 Feet','high','medium','no','medium','no','high','super light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(220,'TAKU 229432-1','Refeer','40 Feet High Cube','medium','medium','no','large','no','medium','high','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(221,'ICBU 252655-8','Refeer','40 Feet','medium','medium','no','medium','no','medium','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(222,'TAKU 231406-9','Open Top','40 Feet High Cube','low','no','large','large','large','super high','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(223,'TAKU 604042-8','Dry','40 Feet High Cube','medium','high','no','medium','large','super high','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(224,'TAKU 605556-2','Flat Rack','40 Feet','low','no','no','no','small','high','medium','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(225,'TAKU 255189-9','Flat Rack','40 Feet','low','high','large','small','no','high','super light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(226,'TAKU 243543-5','Dry','40 Feet High Cube','high','medium','no','large','no','super high','medium','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(227,'CICU 859808-7','Refeer','20 Feet','low','medium','no','small','no','super low','super light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(228,'TAKU 242196-1','Refeer','40 Feet','medium','high','no','medium','no','medium','medium','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(229,'TERU 190659-5','Flat Rack','20 Feet','medium','low','no','no','no','super low','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(230,'TAKU 225063-7','Open Top','40 Feet High Cube','medium','no','medium','large','medium','high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(231,'ICBU 251380-1','Dry','40 Feet High Cube','low','no','no','medium','no','high','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(232,'ICBU 252673-2','Open Top','20 Feet','medium','no','no','small','small','medium','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(233,'ICBU 251348-4','Dry','20 Feet','low','medium','no','small','no','high','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(234,'TAKU 241571-6','Open Top','40 Feet','medium','low','large','large','medium','super high','high','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(235,'TAKU 253562-4','Flat Rack','40 Feet','medium','low','no','no','no','high','high','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(236,'ICBU 252936-7','Open Top','20 Feet','low','no','medium','large','small','super low','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(237,'TAKU 254548-0','Refeer','40 Feet High Cube','high','medium','no','medium','no','super high','super heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(238,'TAKU 254519-7','Flat Rack','20 Feet','low','no','no','no','no','super low','medium','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(239,'TAKU 246369-5','Flat Rack','20 Feet','low','high','no','no','no','medium','high','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(240,'TAKU 600235-1','Refeer','20 Feet','low','medium','no','medium','no','low','light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(241,'TAKU 246122-3','Open Top','40 Feet High Cube','medium','no','no','medium','no','low','super heavy','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(242,'CICU 858614-7','Dry','40 Feet High Cube','low','no','medium','large','no','high','super heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(243,'ICBU 248534-0','Flat Rack','40 Feet','high','high','no','medium','small','high','high','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(244,'TAKU 244838-7','Refeer','40 Feet','medium','medium','no','large','no','medium','super light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(245,'TAKU 253769-5','Refeer','40 Feet','low','medium','no','medium','no','high','heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(246,'TAKU 254628-0','Open Top','40 Feet High Cube','medium','no','large','large','medium','high','super heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(247,'TAKU 246205-0','Dry','40 Feet High Cube','low','no','no','medium','no','super high','light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(248,'TAKU 227406-9','Dry','40 Feet','medium','medium','no','large','small','high','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(249,'ICBU 251651-8','Flat Rack','20 Feet','low','no','no','no','no','low','heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(250,'TAKU 229977-1','Flat Rack','40 Feet','low','high','no','no','no','high','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(251,'TAKU 254874-5','Open Top','20 Feet','medium','no','medium','medium','small','low','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(252,'ICBU 249801-3','Dry','45 Feet','high','high','no','large','no','super high','heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(253,'TAKU 233633-0','Dry','20 Feet','high','medium','no','large','no','low','super light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(254,'CICU 858879-3','Flat Rack','40 Feet','medium','low','no','no','no','super high','heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(255,'TERU 919674-7','Open Top','20 Feet','low','no','large','medium','small','super low','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(256,'TAKU 600318-9','Refeer','40 Feet High Cube','high','medium','no','large','no','high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(257,'TAKU 228512-4','Dry','20 Feet','low','low','no','small','small','medium','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(258,'CICU 860301-2','Dry','40 Feet','medium','medium','no','large','no','high','heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(259,'TAKU 235693-2','Refeer','40 Feet High Cube','medium','medium','no','large','large','super high','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(260,'TAKU 241904-9','Refeer','20 Feet','high','medium','no','medium','no','medium','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(261,'TAKU 241568-1','Flat Rack','40 Feet','medium','high','no','large','no','super high','super heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(262,'ICBU 250078-5','Refeer','20 Feet','low','medium','no','medium','no','low','super light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(263,'TERU 120130-0','Flat Rack','20 Feet','low','high','no','no','no','medium','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(264,'TAKU 227067-5','Refeer','20 Feet','medium','medium','no','small','no','medium','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(265,'TAKU 221778-9','Flat Rack','20 Feet','low','high','no','no','no','super low','super light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(266,'TAKU 243940-4','Dry','45 Feet','high','high','no','medium','no','high','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(267,'TAKU 600174-0','Dry','45 Feet','high','high','no','large','no','super high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(268,'TAKU 238911-3','Open Top','40 Feet High Cube','high','high','large','large','large','high','heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(269,'TAKU 247688-2','Open Top','20 Feet','low','no','medium','small','no','medium','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(270,'TAKU 237945-5','Dry','20 Feet','low','medium','no','small','no','low','medium','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(271,'CICU 860541-6','Dry','40 Feet','medium','medium','no','large','no','high','heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(272,'TAKU 225196-8','Refeer','20 Feet','low','no','no','small','no','medium','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(273,'TERU 140138-3','Dry','20 Feet','medium','medium','no','medium','no','low','super light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(274,'TAKU 231113-6','Refeer','40 Feet High Cube','medium','medium','no','large','no','super high','heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(275,'TAKU 236131-1','Open Top','40 Feet High Cube','high','high','large','large','large','high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(276,'DRYU 600894-8','Refeer','40 Feet','high','medium','no','medium','no','high','medium','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(277,'TERU 180444-5','Flat Rack','20 Feet','low','low','no','no','no','low','medium','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(278,'TAKU 232970-5','Open Top','40 Feet','medium','high','large','large','medium','high','medium','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(279,'TAKU 243961-5','Flat Rack','20 Feet','low','high','no','no','no','medium','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(280,'TERU 131237-6','Refeer','40 Feet','high','medium','no','medium','no','super low','super light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(281,'TERU 190961-2','Open Top','40 Feet High Cube','low','no','medium','large','medium','super high','medium','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(282,'TAKU 238456-0','Refeer','40 Feet','medium','medium','no','large','no','super high','medium','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(283,'TAKU 229288-5','Open Top','40 Feet High Cube','medium','high','medium','large','medium','high','light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(284,'TGHU 225478-4','Dry','20 Feet','high','medium','no','small','no','medium','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(285,'TAKU 255873-8','Refeer','20 Feet','high','medium','no','small','no','high','heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(286,'TAKU 226189-0','Flat Rack','20 Feet','low','low','no','no','no','low','light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(287,'TAKU 231635-4','Flat Rack','40 Feet','medium','high','no','no','no','super high','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(288,'TAKU 229979-2','Open Top','20 Feet','low','no','medium','medium','small','super low','light','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(289,'TAKU 240628-9','Open Top','40 Feet','medium','no','large','large','medium','high','medium','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(290,'TAKU 246019-2','Open Top','40 Feet High Cube','medium','no','large','large','medium','super high','heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(291,'TAKU 234623-5','Dry','40 Feet','medium','medium','no','large','no','high','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(292,'TAKU 606408-1','Refeer','20 Feet','low','no','no','large','no','low','super light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(293,'TAKU 601557-5','Dry','40 Feet','medium','no','no','medium','no','medium','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(294,'ICBU 252461-6','Refeer','40 Feet','high','high','no','large','no','high','super heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(295,'TAKU 231238-5','Open Top','20 Feet','medium','no','large','medium','small','low','super light','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(296,'ICBU 249345-4','Dry','20 Feet','medium','low','no','medium','no','medium','heavy','medium','0000-00-00 00:00:00','0000-00-00 00:00:00'),(297,'CICU 859496-5','Flat Rack','20 Feet','low','no','no','no','no','medium','super light','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(298,'TAKU 254306-5','Refeer','20 Feet','low','medium','no','small','no','medium','medium','high','0000-00-00 00:00:00','0000-00-00 00:00:00'),(299,'TERU 140942-0','Open Top','40 Feet High Cube','medium','no','small','large','medium','high','super heavy','low','0000-00-00 00:00:00','0000-00-00 00:00:00'),(300,'CICU 860143-1','Dry','40 Feet High Cube','low','no','no','medium','no','super high','heavy','high','0000-00-00 00:00:00','0000-00-00 00:00:00');
/*!40000 ALTER TABLE `containers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `histories`
--

DROP TABLE IF EXISTS `histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `histories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `histories`
--

LOCK TABLES `histories` WRITE;
/*!40000 ALTER TABLE `histories` DISABLE KEYS */;
/*!40000 ALTER TABLE `histories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `homes`
--

DROP TABLE IF EXISTS `homes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `homes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `homes`
--

LOCK TABLES `homes` WRITE;
/*!40000 ALTER TABLE `homes` DISABLE KEYS */;
/*!40000 ALTER TABLE `homes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_resets_table',1),(3,'2014_10_12_200000_add_two_factor_columns_to_users_table',1),(4,'2019_08_19_000000_create_failed_jobs_table',1),(5,'2019_12_14_000001_create_personal_access_tokens_table',1),(6,'2022_05_10_035240_create_activity_log_table',1),(7,'2022_05_10_035241_add_event_column_to_activity_log_table',1),(8,'2022_05_10_035242_add_batch_uuid_column_to_activity_log_table',1),(9,'2022_05_10_041124_create_homes_table',1),(10,'2022_05_10_041230_create_websites_table',1),(11,'2022_05_10_041322_create_transactions_table',1),(12,'2022_05_10_041414_create_reports_table',1),(13,'2022_05_10_041505_create_histories_table',1),(14,'2022_06_14_030651_create_containers_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  KEY `password_resets_email_index` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_resets`
--

LOCK TABLES `password_resets` WRITE;
/*!40000 ALTER TABLE `password_resets` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_resets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `personal_access_tokens`
--

LOCK TABLES `personal_access_tokens` WRITE;
/*!40000 ALTER TABLE `personal_access_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `personal_access_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reports`
--

DROP TABLE IF EXISTS `reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reports` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reports`
--

LOCK TABLES `reports` WRITE;
/*!40000 ALTER TABLE `reports` DISABLE KEYS */;
/*!40000 ALTER TABLE `reports` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transactions`
--

DROP TABLE IF EXISTS `transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transactions`
--

LOCK TABLES `transactions` WRITE;
/*!40000 ALTER TABLE `transactions` DISABLE KEYS */;
/*!40000 ALTER TABLE `transactions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `two_factor_secret` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `two_factor_recovery_codes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `websites`
--

DROP TABLE IF EXISTS `websites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `websites` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `websites`
--

LOCK TABLES `websites` WRITE;
/*!40000 ALTER TABLE `websites` DISABLE KEYS */;
/*!40000 ALTER TABLE `websites` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2022-07-11 12:50:00
