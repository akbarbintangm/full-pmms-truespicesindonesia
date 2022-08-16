-- MariaDB dump 10.19  Distrib 10.4.22-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: u281132690_truespicesid
-- ------------------------------------------------------
-- Server version	10.4.22-MariaDB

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
-- Table structure for table `crackings`
--

DROP TABLE IF EXISTS `crackings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `crackings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_production` bigint(20) NOT NULL,
  `id_label` bigint(20) NOT NULL,
  `no_bagian` bigint(20) NOT NULL,
  `berat_kusam_cracking` double(10,2) NOT NULL,
  `berat_tidak_kusam_cracking` double(10,2) NOT NULL,
  `berat_bruto_tf_cracking` double(10,2) NOT NULL,
  `berat_sak_tf_cracking` double(10,2) NOT NULL,
  `berat_bruto_cracking` double(10,2) NOT NULL,
  `berat_netto_cracking` double(10,2) NOT NULL,
  `berat_bersih_cracking` double(10,2) NOT NULL,
  `susut_cracking` double(10,2) NOT NULL,
  `label_cracking` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_cracking_barcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `crackings`
--

LOCK TABLES `crackings` WRITE;
/*!40000 ALTER TABLE `crackings` DISABLE KEYS */;
INSERT INTO `crackings` VALUES (16,1,1,1,0.00,4.00,18.00,0.50,5.00,4.50,0.00,0.50,'X.CLS.KDK.50/1/0','XCLSKDK5010','0',5,5,'2022-08-15 15:21:46','2022-08-15 19:06:15'),(17,1,1,1,3.00,0.00,18.00,0.50,15.00,14.50,0.00,0.50,'X.CLS.KDK.50/1/1','XCLSKDK5011','0',5,5,'2022-08-15 15:21:46','2022-08-15 18:13:47'),(26,1,1,2,0.00,4.00,29.00,0.50,4.00,3.50,0.00,0.50,'X.CLS.KDK.50/2/0','XCLSKDK5020','0',5,5,'2022-08-15 18:17:31','2022-08-15 19:07:22'),(27,1,1,2,5.00,0.00,29.00,0.50,25.00,24.50,0.00,0.50,'X.CLS.KDK.50/2/1','XCLSKDK5021','0',5,5,'2022-08-15 18:17:31','2022-08-15 19:06:50'),(28,1,1,3,0.00,10.00,18.00,0.50,5.00,4.50,0.00,0.50,'X.CLS.KDK.50/3/0','XCLSKDK5030','0',5,5,'2022-08-15 18:17:37','2022-08-15 19:07:31'),(29,1,1,3,5.00,0.00,18.00,0.50,16.00,15.50,0.00,0.50,'X.CLS.KDK.50/3/1','XCLSKDK5031','0',5,5,'2022-08-15 18:17:37','2022-08-15 19:07:09');
/*!40000 ALTER TABLE `crackings` ENABLE KEYS */;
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
  `name_history` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content_history` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `alert_history` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `action_history` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint(20) NOT NULL,
  `updated_by` bigint(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=168 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `histories`
--

LOCK TABLES `histories` WRITE;
/*!40000 ALTER TABLE `histories` DISABLE KEYS */;
INSERT INTO `histories` VALUES (1,'Register','Pendaftaran Akun berhasil','success','user-check',1,1,'2022-08-15 08:31:59','2022-08-15 08:31:59'),(2,'Confirm User','Akun Anda Terkonfirmasi','success','check',1,1,'2022-08-15 08:31:59','2022-08-15 08:31:59'),(3,'Register','Pendaftaran Akun berhasil','success','user-check',2,2,'2022-08-15 08:31:59','2022-08-15 08:31:59'),(4,'Confirm User','Akun Anda Terkonfirmasi','success','check',2,2,'2022-08-15 08:31:59','2022-08-15 08:31:59'),(5,'Register','Pendaftaran Akun berhasil','success','user-check',3,3,'2022-08-15 08:31:59','2022-08-15 08:31:59'),(6,'Confirm User','Akun Anda Terkonfirmasi','success','check',3,3,'2022-08-15 08:31:59','2022-08-15 08:31:59'),(7,'Register','Pendaftaran Akun berhasil','success','user-check',4,4,'2022-08-15 08:31:59','2022-08-15 08:31:59'),(8,'Unconfirm User','Akun Anda belum diverifikasi','danger','minus',4,4,'2022-08-15 08:31:59','2022-08-15 08:31:59'),(9,'Register','Pendaftaran Akun berhasil','success','user-check',5,5,'2022-08-15 08:31:59','2022-08-15 08:31:59'),(10,'Confirm User','Akun Anda Terkonfirmasi','success','check',5,5,'2022-08-15 08:31:59','2022-08-15 08:31:59'),(11,'Login','Login berhasil','success','user-check',5,5,'2022-08-15 08:32:21','2022-08-15 08:32:21'),(12,'Add Supplier','Tambah Supplier - Kadek','success','plus',5,5,'2022-08-15 08:32:38','2022-08-15 08:32:38'),(13,'Add Raw Materials','Tambah Bahan Baku - Cloves Stemps','success','plus',5,5,'2022-08-15 08:32:48','2022-08-15 08:32:48'),(14,'Add Sack Weight','Tambah Berat Sak - 0.5 Kg','success','plus',5,5,'2022-08-15 08:32:54','2022-08-15 08:32:54'),(15,'Add Label','Tambah Label Berhasil - X.CLS.KDK.50','success','check',5,5,'2022-08-15 08:33:07','2022-08-15 08:33:07'),(16,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.50/1','success','plus',5,5,'2022-08-15 08:33:15','2022-08-15 08:33:15'),(17,'Update Detail Label','Update Detail Label - 1hapus-detail','success','plus',5,5,'2022-08-15 08:33:20','2022-08-15 08:33:20'),(18,'Update Detail Label','Update Detail Label - 1hapus-detail','success','plus',5,5,'2022-08-15 08:33:42','2022-08-15 08:33:42'),(19,'Update Detail Label','Update Detail Label - 1','success','plus',5,5,'2022-08-15 08:34:25','2022-08-15 08:34:25'),(20,'Print Detail Label','Print Detail Label - 11','success','plus',5,5,'2022-08-15 08:34:26','2022-08-15 08:34:26'),(21,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.50/2','success','plus',5,5,'2022-08-15 08:34:33','2022-08-15 08:34:33'),(22,'Update Detail Label','Update Detail Label - 1','success','plus',5,5,'2022-08-15 08:34:38','2022-08-15 08:34:38'),(23,'Print Detail Label','Print Detail Label - 12','success','plus',5,5,'2022-08-15 08:34:39','2022-08-15 08:34:39'),(24,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.50/3','success','plus',5,5,'2022-08-15 08:34:42','2022-08-15 08:34:42'),(25,'Update Detail Label','Update Detail Label - 1','success','plus',5,5,'2022-08-15 08:34:46','2022-08-15 08:34:46'),(26,'Print Detail Label','Print Detail Label - 13','success','plus',5,5,'2022-08-15 08:34:48','2022-08-15 08:34:48'),(27,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.50/4','success','plus',5,5,'2022-08-15 08:34:50','2022-08-15 08:34:50'),(28,'Update Detail Label','Update Detail Label - 1','success','plus',5,5,'2022-08-15 08:34:54','2022-08-15 08:34:54'),(29,'Print Detail Label','Print Detail Label - 14','success','plus',5,5,'2022-08-15 08:34:55','2022-08-15 08:34:55'),(30,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.50/5','success','plus',5,5,'2022-08-15 08:34:58','2022-08-15 08:34:58'),(31,'Update Detail Label','Update Detail Label - 1','success','plus',5,5,'2022-08-15 08:35:02','2022-08-15 08:35:02'),(32,'Print Detail Label','Print Detail Label - 15','success','plus',5,5,'2022-08-15 08:35:04','2022-08-15 08:35:04'),(33,'Print Detail Label','Print Detail Label - 11-2-3-4-5','success','plus',5,5,'2022-08-15 08:35:10','2022-08-15 08:35:10'),(34,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',5,5,'2022-08-15 08:35:44','2022-08-15 08:35:44'),(35,'Add Transfer Production','Tambah Transfer Produksi - 1 - 1','success','check',5,5,'2022-08-15 08:51:20','2022-08-15 08:51:20'),(36,'Add Transfer Production','Tambah Transfer Produksi - 1 - 2','success','check',5,5,'2022-08-15 08:52:00','2022-08-15 08:52:00'),(37,'Add Transfer Production','Tambah Transfer Produksi - 1 - 3','success','check',5,5,'2022-08-15 08:52:16','2022-08-15 08:52:16'),(38,'Add Transfer Production','Tambah Transfer Produksi - 1 - 4','success','check',5,5,'2022-08-15 08:52:22','2022-08-15 08:52:22'),(39,'Add Transfer Production','Tambah Transfer Produksi - 1 - 5','success','check',5,5,'2022-08-15 08:52:24','2022-08-15 08:52:24'),(40,'Save Transfer Production','Simpan Transfer Produksi - 1 - 1','success','check',5,5,'2022-08-15 08:53:16','2022-08-15 08:53:16'),(41,'Save Transfer Production','Simpan Transfer Produksi - 1 - 2','success','check',5,5,'2022-08-15 08:53:17','2022-08-15 08:53:17'),(42,'Save Transfer Production','Simpan Transfer Produksi - 1 - 4','success','check',5,5,'2022-08-15 08:53:19','2022-08-15 08:53:19'),(43,'Save Transfer Production','Simpan Transfer Produksi - 1 - 5','success','check',5,5,'2022-08-15 08:53:20','2022-08-15 08:53:20'),(44,'Save Transfer Production','Simpan Transfer Produksi - 1 - 3','success','check',5,5,'2022-08-15 08:53:22','2022-08-15 08:53:22'),(45,'Save Transfer Production','Simpan Transfer Produksi - 1 - 3','success','check',5,5,'2022-08-15 08:53:23','2022-08-15 08:53:23'),(46,'Save Transfer Production','Simpan Transfer Produksi - 1 - 3','success','check',5,5,'2022-08-15 08:53:24','2022-08-15 08:53:24'),(47,'Save Transfer Production','Simpan Transfer Produksi - 1 - 4','success','check',5,5,'2022-08-15 08:53:27','2022-08-15 08:53:27'),(48,'Delete Transfer Production','Hapus Transfer Produksi - 1 - 5','success','check',5,5,'2022-08-15 08:53:42','2022-08-15 08:53:42'),(49,'Add Transfer Production','Tambah Transfer Produksi - 1 - 5','success','check',5,5,'2022-08-15 08:53:46','2022-08-15 08:53:46'),(50,'Save Transfer Production','Simpan Transfer Produksi - 1 - 5','success','check',5,5,'2022-08-15 08:53:56','2022-08-15 08:53:56'),(51,'Add Pre Cracking','Tambah Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 08:56:04','2022-08-15 08:56:04'),(52,'Add Pre Cracking','Tambah Pre Cracking - 1 - 2','success','check',5,5,'2022-08-15 08:56:15','2022-08-15 08:56:15'),(53,'Add Pre Cracking','Tambah Pre Cracking - 1 - 3','success','check',5,5,'2022-08-15 08:56:24','2022-08-15 08:56:24'),(54,'Login','Login berhasil','success','user-check',5,5,'2022-08-15 09:15:34','2022-08-15 09:15:34'),(55,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 09:24:22','2022-08-15 09:24:22'),(56,'Print Pre Cracking','Print Pre Cracking - 111','success','plus',5,5,'2022-08-15 09:24:23','2022-08-15 09:24:23'),(57,'Save Pre Cracking','Simpan Pre Cracking - 1 - 2','success','check',5,5,'2022-08-15 09:24:35','2022-08-15 09:24:35'),(58,'Print Pre Cracking','Print Pre Cracking - 112','success','plus',5,5,'2022-08-15 09:24:37','2022-08-15 09:24:37'),(59,'Save Pre Cracking','Simpan Pre Cracking - 1 - 3','success','check',5,5,'2022-08-15 09:24:46','2022-08-15 09:24:46'),(60,'Print Pre Cracking','Print Pre Cracking - 113','success','plus',5,5,'2022-08-15 09:24:47','2022-08-15 09:24:47'),(61,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 09:25:33','2022-08-15 09:25:33'),(62,'Print Pre Cracking','Print Pre Cracking - 111','success','plus',5,5,'2022-08-15 09:25:34','2022-08-15 09:25:34'),(63,'Save Pre Cracking','Simpan Pre Cracking - 1 - 2','success','check',5,5,'2022-08-15 09:25:36','2022-08-15 09:25:36'),(64,'Print Pre Cracking','Print Pre Cracking - 112','success','plus',5,5,'2022-08-15 09:25:37','2022-08-15 09:25:37'),(65,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 09:26:39','2022-08-15 09:26:39'),(66,'Print Pre Cracking','Print Pre Cracking - 111','success','plus',5,5,'2022-08-15 09:26:41','2022-08-15 09:26:41'),(67,'Save Pre Cracking','Simpan Pre Cracking - 1 - 2','success','check',5,5,'2022-08-15 09:26:44','2022-08-15 09:26:44'),(68,'Print Pre Cracking','Print Pre Cracking - 112','success','plus',5,5,'2022-08-15 09:26:46','2022-08-15 09:26:46'),(69,'Save Pre Cracking','Simpan Pre Cracking - 1 - 3','success','check',5,5,'2022-08-15 09:26:48','2022-08-15 09:26:48'),(70,'Print Pre Cracking','Print Pre Cracking - 113','success','plus',5,5,'2022-08-15 09:26:50','2022-08-15 09:26:50'),(71,'Add Cracking','Tambah Cracking - 1 - 1','success','check',5,5,'2022-08-15 09:32:14','2022-08-15 09:32:14'),(72,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 13:55:48','2022-08-15 13:55:48'),(73,'Print Pre Cracking','Print Pre Cracking - 111','success','plus',5,5,'2022-08-15 13:55:51','2022-08-15 13:55:51'),(74,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 13:56:27','2022-08-15 13:56:27'),(75,'Print Pre Cracking','Print Pre Cracking - 111','success','plus',5,5,'2022-08-15 13:56:30','2022-08-15 13:56:30'),(76,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 13:58:04','2022-08-15 13:58:04'),(77,'Print Pre Cracking','Print Pre Cracking - 111','success','plus',5,5,'2022-08-15 13:58:07','2022-08-15 13:58:07'),(78,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 14:18:24','2022-08-15 14:18:24'),(79,'Print Pre Cracking','Print Pre Cracking - 111','success','plus',5,5,'2022-08-15 14:18:27','2022-08-15 14:18:27'),(80,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 15:04:41','2022-08-15 15:04:41'),(81,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 15:05:35','2022-08-15 15:05:35'),(82,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 15:05:36','2022-08-15 15:05:36'),(83,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 15:06:50','2022-08-15 15:06:50'),(84,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 15:06:58','2022-08-15 15:06:58'),(85,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 15:07:45','2022-08-15 15:07:45'),(86,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 15:08:15','2022-08-15 15:08:15'),(87,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 15:08:25','2022-08-15 15:08:25'),(88,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 15:09:19','2022-08-15 15:09:19'),(89,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 15:10:39','2022-08-15 15:10:39'),(90,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 15:10:51','2022-08-15 15:10:51'),(91,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 15:11:29','2022-08-15 15:11:29'),(92,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 1','success','check',5,5,'2022-08-15 15:11:29','2022-08-15 15:11:29'),(93,'Save Cracking','Simpan Cracking Kusam - 1 - 1','success','check',5,5,'2022-08-15 15:11:29','2022-08-15 15:11:29'),(94,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 15:12:02','2022-08-15 15:12:02'),(95,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 15:12:41','2022-08-15 15:12:41'),(96,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 1','success','check',5,5,'2022-08-15 15:12:41','2022-08-15 15:12:41'),(97,'Save Cracking','Simpan Cracking Kusam - 1 - 1','success','check',5,5,'2022-08-15 15:12:41','2022-08-15 15:12:41'),(98,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 15:13:21','2022-08-15 15:13:21'),(99,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 1','success','check',5,5,'2022-08-15 15:13:21','2022-08-15 15:13:21'),(100,'Save Cracking','Simpan Cracking Kusam - 1 - 1','success','check',5,5,'2022-08-15 15:13:21','2022-08-15 15:13:21'),(101,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 15:13:23','2022-08-15 15:13:23'),(102,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 1','success','check',5,5,'2022-08-15 15:13:23','2022-08-15 15:13:23'),(103,'Save Cracking','Simpan Cracking Kusam - 1 - 1','success','check',5,5,'2022-08-15 15:13:23','2022-08-15 15:13:23'),(104,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 15:14:14','2022-08-15 15:14:14'),(105,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 15:15:14','2022-08-15 15:15:14'),(106,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 1','success','check',5,5,'2022-08-15 15:15:14','2022-08-15 15:15:14'),(107,'Save Cracking','Simpan Cracking Kusam - 1 - 1','success','check',5,5,'2022-08-15 15:15:14','2022-08-15 15:15:14'),(108,'Save Pre Cracking','Simpan Pre Cracking - 1 - 2','success','check',5,5,'2022-08-15 15:18:04','2022-08-15 15:18:04'),(109,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 2','success','check',5,5,'2022-08-15 15:18:04','2022-08-15 15:18:04'),(110,'Save Cracking','Simpan Cracking Kusam - 1 - 2','success','check',5,5,'2022-08-15 15:18:04','2022-08-15 15:18:04'),(111,'Print Pre Cracking','Print Pre Cracking - 112','success','plus',5,5,'2022-08-15 15:18:06','2022-08-15 15:18:06'),(112,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-15 15:21:46','2022-08-15 15:21:46'),(113,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 1','success','check',5,5,'2022-08-15 15:21:46','2022-08-15 15:21:46'),(114,'Save Cracking','Simpan Cracking Kusam - 1 - 1','success','check',5,5,'2022-08-15 15:21:46','2022-08-15 15:21:46'),(115,'Print Cracking','Print Cracking - 111','success','plus',5,5,'2022-08-15 15:21:48','2022-08-15 15:21:48'),(116,'Print Cracking','Print Cracking - 111','success','plus',5,5,'2022-08-15 15:22:23','2022-08-15 15:22:23'),(117,'Save Pre Cracking','Simpan Pre Cracking - 1 - 2','success','check',5,5,'2022-08-15 15:22:51','2022-08-15 15:22:51'),(118,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 2','success','check',5,5,'2022-08-15 15:22:51','2022-08-15 15:22:51'),(119,'Save Cracking','Simpan Cracking Kusam - 1 - 2','success','check',5,5,'2022-08-15 15:22:51','2022-08-15 15:22:51'),(120,'Print Cracking','Print Cracking - 112','success','plus',5,5,'2022-08-15 15:22:53','2022-08-15 15:22:53'),(121,'Save Pre Cracking','Simpan Pre Cracking - 1 - 3','success','check',5,5,'2022-08-15 15:23:00','2022-08-15 15:23:00'),(122,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 3','success','check',5,5,'2022-08-15 15:23:00','2022-08-15 15:23:00'),(123,'Save Cracking','Simpan Cracking Kusam - 1 - 3','success','check',5,5,'2022-08-15 15:23:00','2022-08-15 15:23:00'),(124,'Print Cracking','Print Cracking - 113','success','plus',5,5,'2022-08-15 15:23:01','2022-08-15 15:23:01'),(125,'Delete Pre Cracking','Delete Pre Cracking - 13','success','plus',5,5,'2022-08-15 17:44:53','2022-08-15 17:44:53'),(126,'Delete Pre Cracking','Delete Pre Cracking - 13','success','plus',5,5,'2022-08-15 17:45:13','2022-08-15 17:45:13'),(127,'Add Pre Cracking','Tambah Pre Cracking - 1 - 3','success','check',5,5,'2022-08-15 17:46:56','2022-08-15 17:46:56'),(128,'Save Pre Cracking','Simpan Pre Cracking - 1 - 3','success','check',5,5,'2022-08-15 17:47:50','2022-08-15 17:47:50'),(129,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 3','success','check',5,5,'2022-08-15 17:47:50','2022-08-15 17:47:50'),(130,'Save Cracking','Simpan Cracking Kusam - 1 - 3','success','check',5,5,'2022-08-15 17:47:50','2022-08-15 17:47:50'),(131,'Print Cracking','Print Cracking - 113','success','plus',5,5,'2022-08-15 17:47:51','2022-08-15 17:47:51'),(132,'Save Pre Cracking','Simpan Pre Cracking - 1 - 3','success','check',5,5,'2022-08-15 17:50:56','2022-08-15 17:50:56'),(133,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 3','success','check',5,5,'2022-08-15 17:50:56','2022-08-15 17:50:56'),(134,'Save Cracking','Simpan Cracking Kusam - 1 - 3','success','check',5,5,'2022-08-15 17:50:56','2022-08-15 17:50:56'),(135,'Print Cracking','Print Cracking - 113','success','plus',5,5,'2022-08-15 17:50:57','2022-08-15 17:50:57'),(136,'Delete Cracking','Delete Cracking - 13','success','plus',5,5,'2022-08-15 17:51:29','2022-08-15 17:51:29'),(137,'Save Cracking','Simpan Cracking - 1 - 1','success','check',5,5,'2022-08-15 18:01:24','2022-08-15 18:01:24'),(138,'Save Cracking','Simpan Cracking - 1 - 2','success','check',5,5,'2022-08-15 18:04:50','2022-08-15 18:04:50'),(139,'Save Cracking','Simpan Cracking - 1 - 1','success','check',5,5,'2022-08-15 18:07:37','2022-08-15 18:07:37'),(140,'Save Cracking','Simpan Cracking - 1 - 1','success','check',5,5,'2022-08-15 18:11:04','2022-08-15 18:11:04'),(141,'Save Cracking','Simpan Cracking - 1 - 1','success','check',5,5,'2022-08-15 18:12:31','2022-08-15 18:12:31'),(142,'Save Cracking','Simpan Cracking - 1 - 1','success','check',5,5,'2022-08-15 18:13:22','2022-08-15 18:13:22'),(143,'Save Cracking','Simpan Cracking - 1 - 1','success','check',5,5,'2022-08-15 18:13:47','2022-08-15 18:13:47'),(144,'Print Cracking','Print Cracking - 11117','success','plus',5,5,'2022-08-15 18:13:48','2022-08-15 18:13:48'),(145,'Delete Cracking','Delete Cracking - 12','success','plus',5,5,'2022-08-15 18:17:15','2022-08-15 18:17:15'),(146,'Save Pre Cracking','Simpan Pre Cracking - 1 - 2','success','check',5,5,'2022-08-15 18:17:31','2022-08-15 18:17:31'),(147,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 2','success','check',5,5,'2022-08-15 18:17:31','2022-08-15 18:17:31'),(148,'Save Cracking','Simpan Cracking Kusam - 1 - 2','success','check',5,5,'2022-08-15 18:17:31','2022-08-15 18:17:31'),(149,'Print Cracking','Print Cracking - 112','success','plus',5,5,'2022-08-15 18:17:33','2022-08-15 18:17:33'),(150,'Save Pre Cracking','Simpan Pre Cracking - 1 - 3','success','check',5,5,'2022-08-15 18:17:37','2022-08-15 18:17:37'),(151,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 3','success','check',5,5,'2022-08-15 18:17:37','2022-08-15 18:17:37'),(152,'Save Cracking','Simpan Cracking Kusam - 1 - 3','success','check',5,5,'2022-08-15 18:17:37','2022-08-15 18:17:37'),(153,'Print Cracking','Print Cracking - 113','success','plus',5,5,'2022-08-15 18:17:39','2022-08-15 18:17:39'),(154,'Save Cracking','Simpan Cracking - 1 - 1','success','check',5,5,'2022-08-15 19:06:15','2022-08-15 19:06:15'),(155,'Print Cracking','Print Cracking - 11116','success','plus',5,5,'2022-08-15 19:06:16','2022-08-15 19:06:16'),(156,'Save Cracking','Simpan Cracking - 1 - 2','success','check',5,5,'2022-08-15 19:06:50','2022-08-15 19:06:50'),(157,'Print Cracking','Print Cracking - 11227','success','plus',5,5,'2022-08-15 19:06:52','2022-08-15 19:06:52'),(158,'Save Cracking','Simpan Cracking - 1 - 3','success','check',5,5,'2022-08-15 19:07:09','2022-08-15 19:07:09'),(159,'Print Cracking','Print Cracking - 11329','success','plus',5,5,'2022-08-15 19:07:10','2022-08-15 19:07:10'),(160,'Save Cracking','Simpan Cracking - 1 - 2','success','check',5,5,'2022-08-15 19:07:22','2022-08-15 19:07:22'),(161,'Print Cracking','Print Cracking - 11226','success','plus',5,5,'2022-08-15 19:07:24','2022-08-15 19:07:24'),(162,'Save Cracking','Simpan Cracking - 1 - 3','success','check',5,5,'2022-08-15 19:07:31','2022-08-15 19:07:31'),(163,'Print Cracking','Print Cracking - 11328','success','plus',5,5,'2022-08-15 19:07:32','2022-08-15 19:07:32'),(164,'Add Label','Tambah Label Berhasil - X.CLS.KDK.25','success','check',5,5,'2022-08-16 02:12:11','2022-08-16 02:12:11'),(165,'Add Share Line','Tambah Share Line','success','check',5,5,'2022-08-16 04:24:14','2022-08-16 04:24:14'),(166,'Add Share Line','Tambah Share Line','success','check',5,5,'2022-08-16 04:24:48','2022-08-16 04:24:48'),(167,'Add Share Line','Tambah Share Line','success','check',5,5,'2022-08-16 04:25:40','2022-08-16 04:25:40');
/*!40000 ALTER TABLE `histories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `label_details`
--

DROP TABLE IF EXISTS `label_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `label_details` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_label` bigint(20) NOT NULL,
  `no_bagian` bigint(20) NOT NULL,
  `berat_bruto` double(10,2) NOT NULL,
  `berat_sak` double(10,2) NOT NULL,
  `berat_netto` double(10,2) NOT NULL,
  `label_detail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_detail_barcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `label_details`
--

LOCK TABLES `label_details` WRITE;
/*!40000 ALTER TABLE `label_details` DISABLE KEYS */;
INSERT INTO `label_details` VALUES (1,1,1,20.00,0.50,19.50,'X.CLS.KDK.50/1','XCLSKDK501','1',5,5,'2022-08-15 08:33:15','2022-08-15 08:51:20'),(2,1,2,30.00,0.50,29.50,'X.CLS.KDK.50/2','XCLSKDK502','1',5,5,'2022-08-15 08:34:33','2022-08-15 08:52:00'),(3,1,3,20.00,0.50,19.50,'X.CLS.KDK.50/3','XCLSKDK503','1',5,5,'2022-08-15 08:34:42','2022-08-15 08:52:16'),(4,1,4,50.00,0.50,49.50,'X.CLS.KDK.50/4','XCLSKDK504','1',5,5,'2022-08-15 08:34:50','2022-08-15 08:52:22'),(5,1,5,60.00,0.50,59.50,'X.CLS.KDK.50/5','XCLSKDK505','1',5,5,'2022-08-15 08:34:58','2022-08-15 08:53:46');
/*!40000 ALTER TABLE `label_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `labels`
--

DROP TABLE IF EXISTS `labels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `labels` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `label` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label_barcode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `berat_estimasi` int(11) NOT NULL,
  `no_po` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_bahan_baku` bigint(20) NOT NULL,
  `id_supplier` bigint(20) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `labels`
--

LOCK TABLES `labels` WRITE;
/*!40000 ALTER TABLE `labels` DISABLE KEYS */;
INSERT INTO `labels` VALUES (1,'X.CLS.KDK.50','XCLSKDK50',100,'50',1,1,5,5,'2022-08-15 08:33:07','2022-08-15 08:33:07'),(2,'X.CLS.KDK.25','XCLSKDK25',100,'25',1,1,5,5,'2022-08-16 02:12:11','2022-08-16 02:12:11');
/*!40000 ALTER TABLE `labels` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menu_accesses`
--

DROP TABLE IF EXISTS `menu_accesses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `menu_accesses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `list_menu` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menu_accesses`
--

LOCK TABLES `menu_accesses` WRITE;
/*!40000 ALTER TABLE `menu_accesses` DISABLE KEYS */;
INSERT INTO `menu_accesses` VALUES (1,'Supervisor','SUP','Kedatangan Bahan Baku,Transfer Produksi,Cracking','Aktif',1,1,'2022-08-15 08:31:58','2022-08-15 08:31:58'),(2,'Super Admin','SA','Kedatangan Bahan Baku,Transfer Produksi,Cracking','Aktif',1,1,'2022-08-15 08:31:58','2022-08-15 08:31:58'),(3,'Finance','FIN','Kedatangan Bahan Baku','Aktif',1,1,'2022-08-15 08:31:58','2022-08-15 08:31:58');
/*!40000 ALTER TABLE `menu_accesses` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_resets_table',1),(3,'2014_10_12_200000_add_two_factor_columns_to_users_table',1),(4,'2019_08_19_000000_create_failed_jobs_table',1),(5,'2019_12_14_000001_create_personal_access_tokens_table',1),(6,'2022_03_30_122740_create_activity_log_table',1),(7,'2022_03_30_122741_add_event_column_to_activity_log_table',1),(8,'2022_03_30_122742_add_batch_uuid_column_to_activity_log_table',1),(9,'2022_07_17_161027_create_labels_table',1),(10,'2022_07_17_161046_create_label_details_table',1),(11,'2022_07_17_161305_create_websites_table',1),(12,'2022_07_17_161312_create_raw_materials_table',1),(13,'2022_07_17_161321_create_productions_table',1),(14,'2022_07_17_161353_create_transactions_table',1),(15,'2022_07_17_161412_create_suppliers_table',1),(16,'2022_07_17_161449_create_reports_table',1),(17,'2022_07_17_161507_create_crackings_table',1),(18,'2022_07_17_161536_create_histories_table',1),(19,'2022_07_17_161543_create_menu_accesses_table',1),(20,'2022_07_22_003213_create_production_details_table',1),(21,'2022_08_09_223450_create_sack_weights_table',1),(22,'2022_08_12_220044_create_pre_crackings_table',1),(23,'2022_08_12_220136_create_share_lines_table',1);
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
-- Table structure for table `pre_crackings`
--

DROP TABLE IF EXISTS `pre_crackings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pre_crackings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_production` bigint(20) NOT NULL,
  `id_label` bigint(20) NOT NULL,
  `no_bagian` bigint(20) NOT NULL,
  `berat_netto_pre_crack` double(10,2) NOT NULL,
  `berat_kusam` double(10,2) NOT NULL,
  `berat_tidak_kusam` double(10,2) NOT NULL,
  `susut_pre_crack` double(10,2) NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pre_crackings`
--

LOCK TABLES `pre_crackings` WRITE;
/*!40000 ALTER TABLE `pre_crackings` DISABLE KEYS */;
INSERT INTO `pre_crackings` VALUES (1,1,1,1,19.50,3.00,4.00,3.00,'1',5,5,'2022-08-15 08:56:04','2022-08-15 15:21:46'),(2,1,1,2,29.50,5.00,4.00,1.00,'1',5,5,'2022-08-15 08:56:15','2022-08-15 18:17:31'),(4,1,1,3,19.50,5.00,10.00,4.50,'1',5,5,'2022-08-15 17:46:56','2022-08-15 18:17:37');
/*!40000 ALTER TABLE `pre_crackings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `production_details`
--

DROP TABLE IF EXISTS `production_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `production_details` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_production` bigint(20) NOT NULL,
  `id_label` bigint(20) NOT NULL,
  `no_bagian` bigint(20) NOT NULL,
  `berat_bruto_tf` double(10,2) NOT NULL,
  `berat_sak_tf` double(10,2) NOT NULL,
  `berat_netto_tf` double(10,2) NOT NULL,
  `berat_bersih` double(10,2) NOT NULL,
  `susut` double(10,2) NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `production_details`
--

LOCK TABLES `production_details` WRITE;
/*!40000 ALTER TABLE `production_details` DISABLE KEYS */;
INSERT INTO `production_details` VALUES (1,1,1,1,18.00,0.50,19.50,17.50,2.00,'1',5,5,'2022-08-15 08:51:20','2022-08-15 08:56:04'),(2,1,1,2,29.00,0.50,29.50,28.50,1.00,'1',5,5,'2022-08-15 08:52:00','2022-08-15 08:56:15'),(3,1,1,3,18.00,0.50,19.50,17.50,2.00,'1',5,5,'2022-08-15 08:52:16','2022-08-15 17:46:56'),(4,1,1,4,48.00,0.50,49.50,47.50,2.00,'0',5,5,'2022-08-15 08:52:22','2022-08-15 08:53:27'),(6,1,1,5,57.00,0.50,59.50,56.50,3.00,'0',5,5,'2022-08-15 08:53:46','2022-08-15 08:53:56');
/*!40000 ALTER TABLE `production_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `productions`
--

DROP TABLE IF EXISTS `productions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `productions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `tanggal_permintaan` date NOT NULL,
  `id_label` bigint(20) NOT NULL,
  `shift` int(11) NOT NULL,
  `jumlah_permintaan` bigint(20) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `productions`
--

LOCK TABLES `productions` WRITE;
/*!40000 ALTER TABLE `productions` DISABLE KEYS */;
INSERT INTO `productions` VALUES (1,'2022-08-15',1,1,5,5,5,'2022-08-15 08:35:44','2022-08-15 08:35:44');
/*!40000 ALTER TABLE `productions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `raw_materials`
--

DROP TABLE IF EXISTS `raw_materials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `raw_materials` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `no_kode_bahan_baku` bigint(20) DEFAULT NULL,
  `kode_bahan_baku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_bahan_baku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `raw_materials`
--

LOCK TABLES `raw_materials` WRITE;
/*!40000 ALTER TABLE `raw_materials` DISABLE KEYS */;
INSERT INTO `raw_materials` VALUES (1,1,'CLS','Cloves Stemps','Aktif',5,5,'2022-08-15 08:32:48','2022-08-15 08:32:48');
/*!40000 ALTER TABLE `raw_materials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reports`
--

DROP TABLE IF EXISTS `reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reports` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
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
-- Table structure for table `sack_weights`
--

DROP TABLE IF EXISTS `sack_weights`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sack_weights` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `sack_weight` double(10,2) NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sack_weights`
--

LOCK TABLES `sack_weights` WRITE;
/*!40000 ALTER TABLE `sack_weights` DISABLE KEYS */;
INSERT INTO `sack_weights` VALUES (1,0.50,'Aktif',5,5,'2022-08-15 08:32:54','2022-08-15 08:32:54');
/*!40000 ALTER TABLE `sack_weights` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `share_lines`
--

DROP TABLE IF EXISTS `share_lines`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `share_lines` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_production` bigint(20) NOT NULL,
  `id_label` bigint(20) NOT NULL,
  `line` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_leader` bigint(20) NOT NULL,
  `id_user_line` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_supervisor` bigint(20) NOT NULL,
  `shift` bigint(20) NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `share_lines`
--

LOCK TABLES `share_lines` WRITE;
/*!40000 ALTER TABLE `share_lines` DISABLE KEYS */;
INSERT INTO `share_lines` VALUES (1,1,1,'A',2,'5',1,1,'Aktif',1,1,'2022-08-15 08:35:44','2022-08-15 08:35:44'),(2,1,1,'A',5,'2,3',3,1,'Aktif',5,5,'2022-08-16 04:24:14','2022-08-16 04:24:14'),(3,1,1,'B',5,'2,3',3,1,'Aktif',5,5,'2022-08-16 04:24:48','2022-08-16 04:24:48'),(4,1,1,'F',5,'2,3',3,2,'Aktif',5,5,'2022-08-16 04:25:40','2022-08-16 04:25:40');
/*!40000 ALTER TABLE `share_lines` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `suppliers`
--

DROP TABLE IF EXISTS `suppliers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `suppliers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nama_supplier` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_supplier` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_kode_supplier` bigint(20) NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `suppliers`
--

LOCK TABLES `suppliers` WRITE;
/*!40000 ALTER TABLE `suppliers` DISABLE KEYS */;
INSERT INTO `suppliers` VALUES (1,'Kadek','KDK',1,'Aktif',5,5,'2022-08-15 08:32:38','2022-08-15 08:32:38');
/*!40000 ALTER TABLE `suppliers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transactions`
--

DROP TABLE IF EXISTS `transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `transactions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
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
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `staff_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_sdm` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `two_factor_secret` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `two_factor_recovery_codes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator',NULL,NULL,NULL,'Aktif','SA','administrator@gmail.com',NULL,'$2y$10$4YwTpnJdlxN84mrzrXpVpOIxupHZQPFRN24iumPPsc7fky1QESwa.',NULL,NULL,NULL,1,1,NULL,'2022-08-15 08:31:57','2022-08-15 08:31:57'),(2,'Developer',NULL,NULL,NULL,'Aktif','SA','developer@gmail.com',NULL,'$2y$10$OKiKzV1JlnxrJAGT/JCPsupAl7LGw3qCxIVYhIro5ihKEeflVdI6.',NULL,NULL,NULL,2,2,NULL,'2022-08-15 08:31:57','2022-08-15 08:31:57'),(3,'Programmer',NULL,NULL,NULL,'Aktif','SA','programmer@gmail.com',NULL,'$2y$10$XL6EFrLOaeiq84W13NvcZO2CoyDUlCV5zLNmAz.dmxXTmS879FY4O',NULL,NULL,NULL,3,3,NULL,'2022-08-15 08:31:58','2022-08-15 08:31:58'),(4,'User',NULL,NULL,NULL,'Nonaktif','FIN','user@gmail.com',NULL,'$2y$10$5FAb6y56re17/Ogw0fpRT.h0vFgXkfd0LUFoXCJSRfdgj33oNqZJm',NULL,NULL,NULL,4,4,NULL,'2022-08-15 08:31:58','2022-08-15 08:31:58'),(5,'Akbar Bintang Mahendra',NULL,NULL,NULL,'Aktif','SA','akbarbintangmahendra@gmail.com',NULL,'$2y$10$JVo4a.oR78XZ7TuYKBnpYuEwX6JsqXBGtrXSybItFlBa9zrHbBdY2',NULL,NULL,NULL,5,5,'hYyFYFHUaQrKAqcIIceksR7UCbh4qMDCxoVxuMjLr45HkRSnr3E5M5rdCN4t','2022-08-15 08:31:58','2022-08-15 08:31:58');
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
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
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

-- Dump completed on 2022-08-16 11:27:59
