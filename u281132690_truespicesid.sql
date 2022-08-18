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
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `crackings`
--

LOCK TABLES `crackings` WRITE;
/*!40000 ALTER TABLE `crackings` DISABLE KEYS */;
INSERT INTO `crackings` VALUES (9,1,1,1,0.00,10.00,18.00,0.50,0.00,0.00,0.00,0.00,'X.CLS.KDK.1/1/0','XCLSKDK110',0,5,5,'2022-08-18 17:31:08','2022-08-18 17:31:08'),(10,1,1,1,8.00,0.00,18.00,0.50,16.00,15.50,0.00,0.50,'X.CLS.KDK.1/1/1','XCLSKDK111',0,5,5,'2022-08-18 17:31:08','2022-08-18 17:35:31'),(11,1,1,2,0.00,19.00,29.00,0.50,0.00,0.00,0.00,0.00,'X.CLS.KDK.1/2/0','XCLSKDK120',0,5,5,'2022-08-18 17:31:11','2022-08-18 17:31:11'),(12,1,1,2,10.00,0.00,29.00,0.50,0.00,0.00,0.00,0.00,'X.CLS.KDK.1/2/1','XCLSKDK121',0,5,5,'2022-08-18 17:31:11','2022-08-18 17:31:11'),(13,1,1,3,0.00,15.00,27.00,0.50,0.00,0.00,0.00,0.00,'X.CLS.KDK.1/3/0','XCLSKDK130',0,5,5,'2022-08-18 17:31:14','2022-08-18 17:31:14'),(14,1,1,3,12.00,0.00,27.00,0.50,0.00,0.00,0.00,0.00,'X.CLS.KDK.1/3/1','XCLSKDK131',0,5,5,'2022-08-18 17:31:14','2022-08-18 17:31:14');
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
  `status` int(11) NOT NULL,
  `created_by` bigint(20) NOT NULL,
  `updated_by` bigint(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=288 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `histories`
--

LOCK TABLES `histories` WRITE;
/*!40000 ALTER TABLE `histories` DISABLE KEYS */;
INSERT INTO `histories` VALUES (1,'Register','Pendaftaran Akun berhasil','success','user-check',1,1,1,'2022-08-17 16:56:54','2022-08-17 16:56:54'),(2,'Confirm User','Akun Anda Terkonfirmasi','success','check',1,1,1,'2022-08-17 16:56:54','2022-08-17 16:56:54'),(3,'Register','Pendaftaran Akun berhasil','success','user-check',1,2,2,'2022-08-17 16:56:54','2022-08-17 16:56:54'),(4,'Confirm User','Akun Anda Terkonfirmasi','success','check',1,2,2,'2022-08-17 16:56:55','2022-08-17 16:56:55'),(5,'Register','Pendaftaran Akun berhasil','success','user-check',1,3,3,'2022-08-17 16:56:55','2022-08-17 16:56:55'),(6,'Confirm User','Akun Anda Terkonfirmasi','success','check',1,3,3,'2022-08-17 16:56:55','2022-08-17 16:56:55'),(7,'Register','Pendaftaran Akun berhasil','success','user-check',1,4,4,'2022-08-17 16:56:55','2022-08-17 16:56:55'),(8,'Unconfirm User','Akun Anda belum diverifikasi','danger','minus',1,4,4,'2022-08-17 16:56:55','2022-08-17 16:56:55'),(9,'Register','Pendaftaran Akun berhasil','success','user-check',1,5,5,'2022-08-17 16:56:55','2022-08-17 16:56:55'),(10,'Confirm User','Akun Anda Terkonfirmasi','success','check',1,5,5,'2022-08-17 16:56:55','2022-08-17 16:56:55'),(11,'Logout','Logout berhasil','success','user-remove',1,5,5,'2022-08-17 17:13:02','2022-08-17 17:13:02'),(12,'Login','Login berhasil','success','user-check',1,5,5,'2022-08-17 17:13:11','2022-08-17 17:13:11'),(13,'Logout','Logout berhasil','success','user-remove',1,5,5,'2022-08-17 17:13:16','2022-08-17 17:13:16'),(14,'Login','Login berhasil','success','user-check',1,5,5,'2022-08-17 17:13:39','2022-08-17 17:13:39'),(15,'Logout','Logout berhasil','success','user-remove',1,5,5,'2022-08-18 15:48:56','2022-08-18 15:48:56'),(16,'Login','Login berhasil','success','user-check',1,5,5,'2022-08-18 15:49:05','2022-08-18 15:49:05'),(17,'Login','Login berhasil','success','user-check',1,5,5,'2022-08-18 15:49:18','2022-08-18 15:49:18'),(18,'Add User','Tambah User hendrasuryaakbar@gmail.com','success','plus',1,5,5,'2022-08-18 15:50:55','2022-08-18 15:50:55'),(19,'Add User','Registrasi User oleh Admin','success','plus',1,6,6,'2022-08-18 15:50:55','2022-08-18 15:50:55'),(20,'Logout','Logout berhasil','success','user-remove',1,5,5,'2022-08-18 15:57:06','2022-08-18 15:57:06'),(21,'Login','Login berhasil','success','user-check',1,5,5,'2022-08-18 15:57:44','2022-08-18 15:57:44'),(22,'Add Supplier','Tambah Supplier - Kadek','success','plus',1,5,5,'2022-08-18 16:34:15','2022-08-18 16:34:15'),(23,'Add Raw Materials','Tambah Bahan Baku - Cloves Stemps','success','plus',1,5,5,'2022-08-18 16:34:27','2022-08-18 16:34:27'),(24,'Add Label','Tambah Label Berhasil - X.CLS.KDK.1','success','check',1,5,5,'2022-08-18 16:34:38','2022-08-18 16:34:38'),(25,'Add Sack Weight','Tambah Berat Sak - 0.5 Kg','success','plus',1,5,5,'2022-08-18 16:34:50','2022-08-18 16:34:50'),(26,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/1','success','plus',1,5,5,'2022-08-18 16:35:08','2022-08-18 16:35:08'),(27,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-18 16:35:20','2022-08-18 16:35:20'),(28,'Print Detail Label','Print Detail Label - 11','success','plus',1,5,5,'2022-08-18 16:35:22','2022-08-18 16:35:22'),(29,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/2','success','plus',1,5,5,'2022-08-18 16:37:09','2022-08-18 16:37:09'),(30,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-18 16:37:14','2022-08-18 16:37:14'),(31,'Print Detail Label','Print Detail Label - 12','success','plus',1,5,5,'2022-08-18 16:37:16','2022-08-18 16:37:16'),(32,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/3','success','plus',1,5,5,'2022-08-18 16:37:57','2022-08-18 16:37:57'),(33,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-18 16:38:03','2022-08-18 16:38:03'),(34,'Print Detail Label','Print Detail Label - 13','success','plus',1,5,5,'2022-08-18 16:38:04','2022-08-18 16:38:04'),(35,'Update Detail Label','Update Detail Label - 13','success','plus',1,5,5,'2022-08-18 16:38:46','2022-08-18 16:38:46'),(36,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/3','success','plus',1,5,5,'2022-08-18 16:38:53','2022-08-18 16:38:53'),(37,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-18 16:38:58','2022-08-18 16:38:58'),(38,'Print Detail Label','Print Detail Label - 13','success','plus',1,5,5,'2022-08-18 16:38:59','2022-08-18 16:38:59'),(39,'Update Detail Label','Update Detail Label - 13','success','plus',1,5,5,'2022-08-18 16:40:04','2022-08-18 16:40:04'),(40,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/3','success','plus',1,5,5,'2022-08-18 16:40:08','2022-08-18 16:40:08'),(41,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-18 16:40:13','2022-08-18 16:40:13'),(42,'Print Detail Label','Print Detail Label - 13','success','plus',1,5,5,'2022-08-18 16:40:15','2022-08-18 16:40:15'),(43,'Update Detail Label','Update Detail Label - 13','success','plus',1,5,5,'2022-08-18 16:41:16','2022-08-18 16:41:16'),(44,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/3','success','plus',1,5,5,'2022-08-18 16:41:18','2022-08-18 16:41:18'),(45,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-18 16:41:24','2022-08-18 16:41:24'),(46,'Print Detail Label','Print Detail Label - 13','success','plus',1,5,5,'2022-08-18 16:41:25','2022-08-18 16:41:25'),(47,'Update Detail Label','Update Detail Label - 13','success','plus',1,5,5,'2022-08-18 16:41:38','2022-08-18 16:41:38'),(48,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/3','success','plus',1,5,5,'2022-08-18 16:41:40','2022-08-18 16:41:40'),(49,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-18 16:41:44','2022-08-18 16:41:44'),(50,'Print Detail Label','Print Detail Label - 13','success','plus',1,5,5,'2022-08-18 16:41:46','2022-08-18 16:41:46'),(51,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/4','success','plus',1,5,5,'2022-08-18 16:42:00','2022-08-18 16:42:00'),(52,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-18 16:42:04','2022-08-18 16:42:04'),(53,'Print Detail Label','Print Detail Label - 14','success','plus',1,5,5,'2022-08-18 16:42:06','2022-08-18 16:42:06'),(54,'Update Detail Label','Update Detail Label - 14','success','plus',1,5,5,'2022-08-18 16:42:11','2022-08-18 16:42:11'),(55,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/4','success','plus',1,5,5,'2022-08-18 16:42:15','2022-08-18 16:42:15'),(56,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-18 16:42:21','2022-08-18 16:42:21'),(57,'Print Detail Label','Print Detail Label - 14','success','plus',1,5,5,'2022-08-18 16:42:23','2022-08-18 16:42:23'),(58,'Update Detail Label','Update Detail Label - 14','success','plus',1,5,5,'2022-08-18 16:42:25','2022-08-18 16:42:25'),(59,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/4','success','plus',1,5,5,'2022-08-18 16:42:28','2022-08-18 16:42:28'),(60,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-18 16:42:53','2022-08-18 16:42:53'),(61,'Print Detail Label','Print Detail Label - 14','success','plus',1,5,5,'2022-08-18 16:42:55','2022-08-18 16:42:55'),(62,'Print Detail Label','Print Detail Label - 11-2','success','plus',1,5,5,'2022-08-18 16:47:43','2022-08-18 16:47:43'),(63,'Print Detail Label','Print Detail Label - 11-2-3-4','success','plus',1,5,5,'2022-08-18 16:47:48','2022-08-18 16:47:48'),(64,'Print Detail Label','Print Detail Label - 11-2-3-4','success','plus',1,5,5,'2022-08-18 16:47:54','2022-08-18 16:47:54'),(65,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',1,5,5,'2022-08-18 16:48:07','2022-08-18 16:48:07'),(66,'Add Transfer Production','Tambah Transfer Produksi - 1 - 1','success','check',1,5,5,'2022-08-18 16:50:41','2022-08-18 16:50:41'),(67,'Add Transfer Production','Tambah Transfer Produksi - 1 - 2','success','check',1,5,5,'2022-08-18 16:51:00','2022-08-18 16:51:00'),(68,'Add Transfer Production','Tambah Transfer Produksi - 1 - 3','success','check',1,5,5,'2022-08-18 16:51:06','2022-08-18 16:51:06'),(69,'Add Transfer Production','Tambah Transfer Produksi - 1 - 4','success','check',1,5,5,'2022-08-18 16:51:25','2022-08-18 16:51:25'),(70,'Save Transfer Production','Simpan Transfer Produksi - 1 - 1','success','check',1,5,5,'2022-08-18 16:53:35','2022-08-18 16:53:35'),(71,'Save Transfer Production','Simpan Transfer Produksi - 1 - 2','success','check',1,5,5,'2022-08-18 16:54:00','2022-08-18 16:54:00'),(72,'Save Transfer Production','Simpan Transfer Produksi - 1 - 3','success','check',1,5,5,'2022-08-18 16:54:07','2022-08-18 16:54:07'),(73,'Save Transfer Production','Simpan Transfer Produksi - 1 - 4','success','check',1,5,5,'2022-08-18 16:54:21','2022-08-18 16:54:21'),(74,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/5','success','plus',1,5,5,'2022-08-18 16:59:51','2022-08-18 16:59:51'),(75,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-18 16:59:56','2022-08-18 16:59:56'),(76,'Print Detail Label','Print Detail Label - 15','success','plus',1,5,5,'2022-08-18 16:59:57','2022-08-18 16:59:57'),(77,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/6','success','plus',1,5,5,'2022-08-18 17:00:39','2022-08-18 17:00:39'),(78,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-18 17:00:42','2022-08-18 17:00:42'),(79,'Print Detail Label','Print Detail Label - 16','success','plus',1,5,5,'2022-08-18 17:00:43','2022-08-18 17:00:43'),(80,'Update Detail Label','Update Detail Label - 16','success','plus',1,5,5,'2022-08-18 17:00:48','2022-08-18 17:00:48'),(81,'Update Detail Label','Update Detail Label - 15','success','plus',1,5,5,'2022-08-18 17:00:51','2022-08-18 17:00:51'),(82,'Add Pre Cracking','Tambah Pre Cracking - 1 - 1','success','check',1,5,5,'2022-08-18 17:01:49','2022-08-18 17:01:49'),(83,'Add Pre Cracking','Tambah Pre Cracking - 1 - 2','success','check',1,5,5,'2022-08-18 17:01:57','2022-08-18 17:01:57'),(84,'Add Pre Cracking','Tambah Pre Cracking - 1 - 3','success','check',1,5,5,'2022-08-18 17:02:05','2022-08-18 17:02:05'),(85,'Add Pre Cracking','Tambah Pre Cracking - 1 - 4','success','check',1,5,5,'2022-08-18 17:02:10','2022-08-18 17:02:10'),(86,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',1,5,5,'2022-08-18 17:03:30','2022-08-18 17:03:30'),(87,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 1','success','check',1,5,5,'2022-08-18 17:03:30','2022-08-18 17:03:30'),(88,'Save Cracking','Simpan Cracking Kusam - 1 - 1','success','check',1,5,5,'2022-08-18 17:03:30','2022-08-18 17:03:30'),(89,'Print Cracking','Print Cracking - 111','success','plus',1,5,5,'2022-08-18 17:03:32','2022-08-18 17:03:32'),(90,'Save Pre Cracking','Simpan Pre Cracking - 1 - 2','success','check',1,5,5,'2022-08-18 17:04:03','2022-08-18 17:04:03'),(91,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 2','success','check',1,5,5,'2022-08-18 17:04:03','2022-08-18 17:04:03'),(92,'Save Cracking','Simpan Cracking Kusam - 1 - 2','success','check',1,5,5,'2022-08-18 17:04:04','2022-08-18 17:04:04'),(93,'Print Cracking','Print Cracking - 112','success','plus',1,5,5,'2022-08-18 17:04:05','2022-08-18 17:04:05'),(94,'Save Pre Cracking','Simpan Pre Cracking - 1 - 3','success','check',1,5,5,'2022-08-18 17:04:24','2022-08-18 17:04:24'),(95,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 3','success','check',1,5,5,'2022-08-18 17:04:24','2022-08-18 17:04:24'),(96,'Save Cracking','Simpan Cracking Kusam - 1 - 3','success','check',1,5,5,'2022-08-18 17:04:24','2022-08-18 17:04:24'),(97,'Print Cracking','Print Cracking - 113','success','plus',1,5,5,'2022-08-18 17:04:25','2022-08-18 17:04:25'),(98,'Save Pre Cracking','Simpan Pre Cracking - 1 - 4','success','check',1,5,5,'2022-08-18 17:04:47','2022-08-18 17:04:47'),(99,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 4','success','check',1,5,5,'2022-08-18 17:04:47','2022-08-18 17:04:47'),(100,'Save Cracking','Simpan Cracking Kusam - 1 - 4','success','check',1,5,5,'2022-08-18 17:04:47','2022-08-18 17:04:47'),(101,'Print Cracking','Print Cracking - 114','success','plus',1,5,5,'2022-08-18 17:04:49','2022-08-18 17:04:49'),(102,'Edit Code Supplier','Edit Kode Supplier pada Label Incoming - X.CLS.KDEK.1','success','plus',1,5,5,'2022-08-18 17:15:00','2022-08-18 17:15:00'),(103,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/1','success','plus',1,5,5,'2022-08-18 17:15:00','2022-08-18 17:15:00'),(104,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/2','success','plus',1,5,5,'2022-08-18 17:15:00','2022-08-18 17:15:00'),(105,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/3','success','plus',1,5,5,'2022-08-18 17:15:00','2022-08-18 17:15:00'),(106,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/4','success','plus',1,5,5,'2022-08-18 17:15:00','2022-08-18 17:15:00'),(107,'Edit Code Supplier','Edit Kode Supplier pada Label Incoming - X.CLS.KDEK.1','success','plus',1,5,5,'2022-08-18 17:15:00','2022-08-18 17:15:00'),(108,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/1','success','plus',1,5,5,'2022-08-18 17:15:00','2022-08-18 17:15:00'),(109,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/2','success','plus',1,5,5,'2022-08-18 17:15:00','2022-08-18 17:15:00'),(110,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/3','success','plus',1,5,5,'2022-08-18 17:15:00','2022-08-18 17:15:00'),(111,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/4','success','plus',1,5,5,'2022-08-18 17:15:00','2022-08-18 17:15:00'),(112,'Edit Code Supplier','Edit Kode Supplier pada Label Incoming - X.CLS.KDEK.1','success','plus',1,5,5,'2022-08-18 17:15:08','2022-08-18 17:15:08'),(113,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/1','success','plus',1,5,5,'2022-08-18 17:15:08','2022-08-18 17:15:08'),(114,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/2','success','plus',1,5,5,'2022-08-18 17:15:08','2022-08-18 17:15:08'),(115,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/3','success','plus',1,5,5,'2022-08-18 17:15:08','2022-08-18 17:15:08'),(116,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/4','success','plus',1,5,5,'2022-08-18 17:15:08','2022-08-18 17:15:08'),(117,'Edit Code Supplier','Edit Kode Supplier pada Label Incoming - X.CLS.KDEK.1','success','plus',1,5,5,'2022-08-18 17:15:08','2022-08-18 17:15:08'),(118,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/1','success','plus',1,5,5,'2022-08-18 17:15:08','2022-08-18 17:15:08'),(119,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/2','success','plus',1,5,5,'2022-08-18 17:15:08','2022-08-18 17:15:08'),(120,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/3','success','plus',1,5,5,'2022-08-18 17:15:08','2022-08-18 17:15:08'),(121,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/4','success','plus',1,5,5,'2022-08-18 17:15:08','2022-08-18 17:15:08'),(122,'Edit Code Supplier','Edit Kode Supplier pada Label Incoming - X.CLS.KDEK.1','success','plus',1,5,5,'2022-08-18 17:15:20','2022-08-18 17:15:20'),(123,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/1','success','plus',1,5,5,'2022-08-18 17:15:20','2022-08-18 17:15:20'),(124,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/2','success','plus',1,5,5,'2022-08-18 17:15:20','2022-08-18 17:15:20'),(125,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/3','success','plus',1,5,5,'2022-08-18 17:15:20','2022-08-18 17:15:20'),(126,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/4','success','plus',1,5,5,'2022-08-18 17:15:20','2022-08-18 17:15:20'),(127,'Edit Code Supplier','Edit Kode Supplier pada Label Incoming - X.CLS.KDEK.1','success','plus',1,5,5,'2022-08-18 17:15:20','2022-08-18 17:15:20'),(128,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/1','success','plus',1,5,5,'2022-08-18 17:15:20','2022-08-18 17:15:20'),(129,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/2','success','plus',1,5,5,'2022-08-18 17:15:20','2022-08-18 17:15:20'),(130,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/3','success','plus',1,5,5,'2022-08-18 17:15:20','2022-08-18 17:15:20'),(131,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/4','success','plus',1,5,5,'2022-08-18 17:15:20','2022-08-18 17:15:20'),(132,'Edit Code Supplier','Edit Kode Supplier pada Label Incoming - X.CLS.KDEK.1','success','plus',1,5,5,'2022-08-18 17:15:33','2022-08-18 17:15:33'),(133,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/1','success','plus',1,5,5,'2022-08-18 17:15:33','2022-08-18 17:15:33'),(134,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/2','success','plus',1,5,5,'2022-08-18 17:15:33','2022-08-18 17:15:33'),(135,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/3','success','plus',1,5,5,'2022-08-18 17:15:33','2022-08-18 17:15:33'),(136,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/4','success','plus',1,5,5,'2022-08-18 17:15:33','2022-08-18 17:15:33'),(137,'Edit Code Supplier','Edit Kode Supplier pada Label Incoming - X.CLS.KDEK.1','success','plus',1,5,5,'2022-08-18 17:15:34','2022-08-18 17:15:34'),(138,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/1','success','plus',1,5,5,'2022-08-18 17:15:34','2022-08-18 17:15:34'),(139,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/2','success','plus',1,5,5,'2022-08-18 17:15:34','2022-08-18 17:15:34'),(140,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/3','success','plus',1,5,5,'2022-08-18 17:15:34','2022-08-18 17:15:34'),(141,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/4','success','plus',1,5,5,'2022-08-18 17:15:34','2022-08-18 17:15:34'),(142,'Edit Code Supplier','Edit Kode Supplier pada Label Incoming - X.CLS.KDEK.1','success','plus',1,5,5,'2022-08-18 17:15:56','2022-08-18 17:15:56'),(143,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/1','success','plus',1,5,5,'2022-08-18 17:15:56','2022-08-18 17:15:56'),(144,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/2','success','plus',1,5,5,'2022-08-18 17:15:56','2022-08-18 17:15:56'),(145,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/3','success','plus',1,5,5,'2022-08-18 17:15:56','2022-08-18 17:15:56'),(146,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/4','success','plus',1,5,5,'2022-08-18 17:15:56','2022-08-18 17:15:56'),(147,'Edit Code Supplier','Edit Kode Supplier pada Label Incoming - X.CLS.KDEK.1','success','plus',1,5,5,'2022-08-18 17:16:31','2022-08-18 17:16:31'),(148,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/1','success','plus',1,5,5,'2022-08-18 17:16:31','2022-08-18 17:16:31'),(149,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/2','success','plus',1,5,5,'2022-08-18 17:16:31','2022-08-18 17:16:31'),(150,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/3','success','plus',1,5,5,'2022-08-18 17:16:31','2022-08-18 17:16:31'),(151,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/4','success','plus',1,5,5,'2022-08-18 17:16:31','2022-08-18 17:16:31'),(152,'Edit Code Supplier','Edit Kode Supplier pada Label Incoming - X.CLS.KDEK.1','success','plus',1,5,5,'2022-08-18 17:16:59','2022-08-18 17:16:59'),(153,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/1','success','plus',1,5,5,'2022-08-18 17:16:59','2022-08-18 17:16:59'),(154,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/2','success','plus',1,5,5,'2022-08-18 17:16:59','2022-08-18 17:16:59'),(155,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/3','success','plus',1,5,5,'2022-08-18 17:16:59','2022-08-18 17:16:59'),(156,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDEK.1/4','success','plus',1,5,5,'2022-08-18 17:16:59','2022-08-18 17:16:59'),(157,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDEK.1/1/0','success','plus',1,5,5,'2022-08-18 17:16:59','2022-08-18 17:16:59'),(158,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDEK.1/1/1','success','plus',1,5,5,'2022-08-18 17:16:59','2022-08-18 17:16:59'),(159,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDEK.1/2/0','success','plus',1,5,5,'2022-08-18 17:16:59','2022-08-18 17:16:59'),(160,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDEK.1/2/1','success','plus',1,5,5,'2022-08-18 17:16:59','2022-08-18 17:16:59'),(161,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDEK.1/3/0','success','plus',1,5,5,'2022-08-18 17:16:59','2022-08-18 17:16:59'),(162,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDEK.1/3/1','success','plus',1,5,5,'2022-08-18 17:16:59','2022-08-18 17:16:59'),(163,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDEK.1/4/0','success','plus',1,5,5,'2022-08-18 17:16:59','2022-08-18 17:16:59'),(164,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDEK.1/4/1','success','plus',1,5,5,'2022-08-18 17:16:59','2022-08-18 17:16:59'),(165,'Edit Supplier','Edit Supplier - Kadek','success','plus',1,5,5,'2022-08-18 17:16:59','2022-08-18 17:16:59'),(166,'Edit Code Supplier','Edit Kode Supplier pada Label Incoming - X.CLS.KDK.1','success','plus',1,5,5,'2022-08-18 17:17:19','2022-08-18 17:17:19'),(167,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDK.1/1','success','plus',1,5,5,'2022-08-18 17:17:19','2022-08-18 17:17:19'),(168,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDK.1/2','success','plus',1,5,5,'2022-08-18 17:17:19','2022-08-18 17:17:19'),(169,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDK.1/3','success','plus',1,5,5,'2022-08-18 17:17:19','2022-08-18 17:17:19'),(170,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDK.1/4','success','plus',1,5,5,'2022-08-18 17:17:19','2022-08-18 17:17:19'),(171,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDK.1/1/0','success','plus',1,5,5,'2022-08-18 17:17:19','2022-08-18 17:17:19'),(172,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDK.1/1/1','success','plus',1,5,5,'2022-08-18 17:17:19','2022-08-18 17:17:19'),(173,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDK.1/2/0','success','plus',1,5,5,'2022-08-18 17:17:19','2022-08-18 17:17:19'),(174,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDK.1/2/1','success','plus',1,5,5,'2022-08-18 17:17:19','2022-08-18 17:17:19'),(175,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDK.1/3/0','success','plus',1,5,5,'2022-08-18 17:17:19','2022-08-18 17:17:19'),(176,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDK.1/3/1','success','plus',1,5,5,'2022-08-18 17:17:19','2022-08-18 17:17:19'),(177,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDK.1/4/0','success','plus',1,5,5,'2022-08-18 17:17:19','2022-08-18 17:17:19'),(178,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDK.1/4/1','success','plus',1,5,5,'2022-08-18 17:17:19','2022-08-18 17:17:19'),(179,'Edit Supplier','Edit Supplier - Kadek','success','plus',1,5,5,'2022-08-18 17:17:19','2022-08-18 17:17:19'),(180,'Edit Code Supplier','Edit Kode Supplier pada Label Incoming - X.CLS.KDKN.1','success','plus',1,5,5,'2022-08-18 17:18:10','2022-08-18 17:18:10'),(181,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDKN.1/1','success','plus',1,5,5,'2022-08-18 17:18:10','2022-08-18 17:18:10'),(182,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDKN.1/2','success','plus',1,5,5,'2022-08-18 17:18:10','2022-08-18 17:18:10'),(183,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDKN.1/3','success','plus',1,5,5,'2022-08-18 17:18:10','2022-08-18 17:18:10'),(184,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDKN.1/4','success','plus',1,5,5,'2022-08-18 17:18:10','2022-08-18 17:18:10'),(185,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDKN.1/1/0','success','plus',1,5,5,'2022-08-18 17:18:10','2022-08-18 17:18:10'),(186,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDKN.1/1/1','success','plus',1,5,5,'2022-08-18 17:18:10','2022-08-18 17:18:10'),(187,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDKN.1/2/0','success','plus',1,5,5,'2022-08-18 17:18:10','2022-08-18 17:18:10'),(188,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDKN.1/2/1','success','plus',1,5,5,'2022-08-18 17:18:10','2022-08-18 17:18:10'),(189,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDKN.1/3/0','success','plus',1,5,5,'2022-08-18 17:18:10','2022-08-18 17:18:10'),(190,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDKN.1/3/1','success','plus',1,5,5,'2022-08-18 17:18:10','2022-08-18 17:18:10'),(191,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDKN.1/4/0','success','plus',1,5,5,'2022-08-18 17:18:10','2022-08-18 17:18:10'),(192,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDKN.1/4/1','success','plus',1,5,5,'2022-08-18 17:18:10','2022-08-18 17:18:10'),(193,'Edit Supplier','Edit Supplier - Kadek','success','plus',1,5,5,'2022-08-18 17:18:10','2022-08-18 17:18:10'),(194,'Edit Code Supplier','Edit Kode Supplier pada Label Incoming - X.CLS.KDK.1','success','plus',1,5,5,'2022-08-18 17:18:31','2022-08-18 17:18:31'),(195,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDK.1/1','success','plus',1,5,5,'2022-08-18 17:18:31','2022-08-18 17:18:31'),(196,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDK.1/2','success','plus',1,5,5,'2022-08-18 17:18:31','2022-08-18 17:18:31'),(197,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDK.1/3','success','plus',1,5,5,'2022-08-18 17:18:31','2022-08-18 17:18:31'),(198,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDK.1/4','success','plus',1,5,5,'2022-08-18 17:18:31','2022-08-18 17:18:31'),(199,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDK.1/1/0','success','plus',1,5,5,'2022-08-18 17:18:31','2022-08-18 17:18:31'),(200,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDK.1/1/1','success','plus',1,5,5,'2022-08-18 17:18:31','2022-08-18 17:18:31'),(201,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDK.1/2/0','success','plus',1,5,5,'2022-08-18 17:18:31','2022-08-18 17:18:31'),(202,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDK.1/2/1','success','plus',1,5,5,'2022-08-18 17:18:31','2022-08-18 17:18:31'),(203,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDK.1/3/0','success','plus',1,5,5,'2022-08-18 17:18:31','2022-08-18 17:18:31'),(204,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDK.1/3/1','success','plus',1,5,5,'2022-08-18 17:18:31','2022-08-18 17:18:31'),(205,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDK.1/4/0','success','plus',1,5,5,'2022-08-18 17:18:31','2022-08-18 17:18:31'),(206,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDK.1/4/1','success','plus',1,5,5,'2022-08-18 17:18:31','2022-08-18 17:18:31'),(207,'Edit Supplier','Edit Supplier - Kadek','success','plus',1,5,5,'2022-08-18 17:18:31','2022-08-18 17:18:31'),(208,'Edit Code Supplier','Edit Kode Supplier pada Label Incoming - X.CLS.KDK.1','success','plus',1,5,5,'2022-08-18 17:18:32','2022-08-18 17:18:32'),(209,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDK.1/1','success','plus',1,5,5,'2022-08-18 17:18:32','2022-08-18 17:18:32'),(210,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDK.1/2','success','plus',1,5,5,'2022-08-18 17:18:32','2022-08-18 17:18:32'),(211,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDK.1/3','success','plus',1,5,5,'2022-08-18 17:18:32','2022-08-18 17:18:32'),(212,'Edit Code Supplier','Edit Kode Supplier pada Detaail Label Incoming - X.CLS.KDK.1/4','success','plus',1,5,5,'2022-08-18 17:18:32','2022-08-18 17:18:32'),(213,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDK.1/1/0','success','plus',1,5,5,'2022-08-18 17:18:32','2022-08-18 17:18:32'),(214,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDK.1/1/1','success','plus',1,5,5,'2022-08-18 17:18:32','2022-08-18 17:18:32'),(215,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDK.1/2/0','success','plus',1,5,5,'2022-08-18 17:18:32','2022-08-18 17:18:32'),(216,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDK.1/2/1','success','plus',1,5,5,'2022-08-18 17:18:32','2022-08-18 17:18:32'),(217,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDK.1/3/0','success','plus',1,5,5,'2022-08-18 17:18:32','2022-08-18 17:18:32'),(218,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDK.1/3/1','success','plus',1,5,5,'2022-08-18 17:18:32','2022-08-18 17:18:32'),(219,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDK.1/4/0','success','plus',1,5,5,'2022-08-18 17:18:32','2022-08-18 17:18:32'),(220,'Edit Code Supplier','Edit Kode Supplier pada Cracking - X.CLS.KDK.1/4/1','success','plus',1,5,5,'2022-08-18 17:18:32','2022-08-18 17:18:32'),(221,'Edit Supplier','Edit Supplier - Kadek','success','plus',1,5,5,'2022-08-18 17:18:32','2022-08-18 17:18:32'),(222,'Edit Code Raw Material','Edit Kode Bahan Baku pada Label Incoming - X.CLSV.KDK.1','success','plus',1,5,5,'2022-08-18 17:23:40','2022-08-18 17:23:40'),(223,'Edit Code Raw Material','Edit Kode Bahan Baku pada Detaail Label Incoming - X.CLSV.KDK.1/1','success','plus',1,5,5,'2022-08-18 17:23:40','2022-08-18 17:23:40'),(224,'Edit Code Raw Material','Edit Kode Bahan Baku pada Detaail Label Incoming - X.CLSV.KDK.1/2','success','plus',1,5,5,'2022-08-18 17:23:41','2022-08-18 17:23:41'),(225,'Edit Code Raw Material','Edit Kode Bahan Baku pada Detaail Label Incoming - X.CLSV.KDK.1/3','success','plus',1,5,5,'2022-08-18 17:23:41','2022-08-18 17:23:41'),(226,'Edit Code Raw Material','Edit Kode Bahan Baku pada Detaail Label Incoming - X.CLSV.KDK.1/4','success','plus',1,5,5,'2022-08-18 17:23:41','2022-08-18 17:23:41'),(227,'Edit Code Bahan Baku','Edit Kode Bahan Baku pada Cracking - X.CLSV.KDK.1/1/0','success','plus',1,5,5,'2022-08-18 17:23:41','2022-08-18 17:23:41'),(228,'Edit Code Bahan Baku','Edit Kode Bahan Baku pada Cracking - X.CLSV.KDK.1/1/1','success','plus',1,5,5,'2022-08-18 17:23:41','2022-08-18 17:23:41'),(229,'Edit Code Bahan Baku','Edit Kode Bahan Baku pada Cracking - X.CLSV.KDK.1/2/0','success','plus',1,5,5,'2022-08-18 17:23:41','2022-08-18 17:23:41'),(230,'Edit Code Bahan Baku','Edit Kode Bahan Baku pada Cracking - X.CLSV.KDK.1/2/1','success','plus',1,5,5,'2022-08-18 17:23:41','2022-08-18 17:23:41'),(231,'Edit Code Bahan Baku','Edit Kode Bahan Baku pada Cracking - X.CLSV.KDK.1/3/0','success','plus',1,5,5,'2022-08-18 17:23:41','2022-08-18 17:23:41'),(232,'Edit Code Bahan Baku','Edit Kode Bahan Baku pada Cracking - X.CLSV.KDK.1/3/1','success','plus',1,5,5,'2022-08-18 17:23:41','2022-08-18 17:23:41'),(233,'Edit Code Bahan Baku','Edit Kode Bahan Baku pada Cracking - X.CLSV.KDK.1/4/0','success','plus',1,5,5,'2022-08-18 17:23:41','2022-08-18 17:23:41'),(234,'Edit Code Bahan Baku','Edit Kode Bahan Baku pada Cracking - X.CLSV.KDK.1/4/1','success','plus',1,5,5,'2022-08-18 17:23:41','2022-08-18 17:23:41'),(235,'Edit Raw Material','Edit Bahan Baku - Cloves Stemps','success','plus',1,5,5,'2022-08-18 17:23:41','2022-08-18 17:23:41'),(236,'Edit Code Raw Material','Edit Kode Bahan Baku pada Label Incoming - X.CLS.KDK.1','success','plus',1,5,5,'2022-08-18 17:24:04','2022-08-18 17:24:04'),(237,'Edit Code Raw Material','Edit Kode Bahan Baku pada Detaail Label Incoming - X.CLS.KDK.1/1','success','plus',1,5,5,'2022-08-18 17:24:05','2022-08-18 17:24:05'),(238,'Edit Code Raw Material','Edit Kode Bahan Baku pada Detaail Label Incoming - X.CLS.KDK.1/2','success','plus',1,5,5,'2022-08-18 17:24:05','2022-08-18 17:24:05'),(239,'Edit Code Raw Material','Edit Kode Bahan Baku pada Detaail Label Incoming - X.CLS.KDK.1/3','success','plus',1,5,5,'2022-08-18 17:24:05','2022-08-18 17:24:05'),(240,'Edit Code Raw Material','Edit Kode Bahan Baku pada Detaail Label Incoming - X.CLS.KDK.1/4','success','plus',1,5,5,'2022-08-18 17:24:05','2022-08-18 17:24:05'),(241,'Edit Code Bahan Baku','Edit Kode Bahan Baku pada Cracking - X.CLS.KDK.1/1/0','success','plus',1,5,5,'2022-08-18 17:24:05','2022-08-18 17:24:05'),(242,'Edit Code Bahan Baku','Edit Kode Bahan Baku pada Cracking - X.CLS.KDK.1/1/1','success','plus',1,5,5,'2022-08-18 17:24:05','2022-08-18 17:24:05'),(243,'Edit Code Bahan Baku','Edit Kode Bahan Baku pada Cracking - X.CLS.KDK.1/2/0','success','plus',1,5,5,'2022-08-18 17:24:05','2022-08-18 17:24:05'),(244,'Edit Code Bahan Baku','Edit Kode Bahan Baku pada Cracking - X.CLS.KDK.1/2/1','success','plus',1,5,5,'2022-08-18 17:24:05','2022-08-18 17:24:05'),(245,'Edit Code Bahan Baku','Edit Kode Bahan Baku pada Cracking - X.CLS.KDK.1/3/0','success','plus',1,5,5,'2022-08-18 17:24:05','2022-08-18 17:24:05'),(246,'Edit Code Bahan Baku','Edit Kode Bahan Baku pada Cracking - X.CLS.KDK.1/3/1','success','plus',1,5,5,'2022-08-18 17:24:05','2022-08-18 17:24:05'),(247,'Edit Code Bahan Baku','Edit Kode Bahan Baku pada Cracking - X.CLS.KDK.1/4/0','success','plus',1,5,5,'2022-08-18 17:24:05','2022-08-18 17:24:05'),(248,'Edit Code Bahan Baku','Edit Kode Bahan Baku pada Cracking - X.CLS.KDK.1/4/1','success','plus',1,5,5,'2022-08-18 17:24:05','2022-08-18 17:24:05'),(249,'Edit Raw Material','Edit Bahan Baku - Cloves Stemps','success','plus',1,5,5,'2022-08-18 17:24:05','2022-08-18 17:24:05'),(250,'Edit Code Raw Material','Edit Kode Bahan Baku pada Label Incoming - X.CLS.KDK.1','success','plus',1,5,5,'2022-08-18 17:24:06','2022-08-18 17:24:06'),(251,'Edit Code Raw Material','Edit Kode Bahan Baku pada Detaail Label Incoming - X.CLS.KDK.1/1','success','plus',1,5,5,'2022-08-18 17:24:06','2022-08-18 17:24:06'),(252,'Edit Code Raw Material','Edit Kode Bahan Baku pada Detaail Label Incoming - X.CLS.KDK.1/2','success','plus',1,5,5,'2022-08-18 17:24:06','2022-08-18 17:24:06'),(253,'Edit Code Raw Material','Edit Kode Bahan Baku pada Detaail Label Incoming - X.CLS.KDK.1/3','success','plus',1,5,5,'2022-08-18 17:24:06','2022-08-18 17:24:06'),(254,'Edit Code Raw Material','Edit Kode Bahan Baku pada Detaail Label Incoming - X.CLS.KDK.1/4','success','plus',1,5,5,'2022-08-18 17:24:06','2022-08-18 17:24:06'),(255,'Edit Code Bahan Baku','Edit Kode Bahan Baku pada Cracking - X.CLS.KDK.1/1/0','success','plus',1,5,5,'2022-08-18 17:24:06','2022-08-18 17:24:06'),(256,'Edit Code Bahan Baku','Edit Kode Bahan Baku pada Cracking - X.CLS.KDK.1/1/1','success','plus',1,5,5,'2022-08-18 17:24:06','2022-08-18 17:24:06'),(257,'Edit Code Bahan Baku','Edit Kode Bahan Baku pada Cracking - X.CLS.KDK.1/2/0','success','plus',1,5,5,'2022-08-18 17:24:06','2022-08-18 17:24:06'),(258,'Edit Code Bahan Baku','Edit Kode Bahan Baku pada Cracking - X.CLS.KDK.1/2/1','success','plus',1,5,5,'2022-08-18 17:24:06','2022-08-18 17:24:06'),(259,'Edit Code Bahan Baku','Edit Kode Bahan Baku pada Cracking - X.CLS.KDK.1/3/0','success','plus',1,5,5,'2022-08-18 17:24:06','2022-08-18 17:24:06'),(260,'Edit Code Bahan Baku','Edit Kode Bahan Baku pada Cracking - X.CLS.KDK.1/3/1','success','plus',1,5,5,'2022-08-18 17:24:06','2022-08-18 17:24:06'),(261,'Edit Code Bahan Baku','Edit Kode Bahan Baku pada Cracking - X.CLS.KDK.1/4/0','success','plus',1,5,5,'2022-08-18 17:24:06','2022-08-18 17:24:06'),(262,'Edit Code Bahan Baku','Edit Kode Bahan Baku pada Cracking - X.CLS.KDK.1/4/1','success','plus',1,5,5,'2022-08-18 17:24:06','2022-08-18 17:24:06'),(263,'Edit Raw Material','Edit Bahan Baku - Cloves Stemps','success','plus',1,5,5,'2022-08-18 17:24:06','2022-08-18 17:24:06'),(264,'Delete Cracking','Delete Cracking - 14','success','plus',1,5,5,'2022-08-18 17:27:26','2022-08-18 17:27:26'),(265,'Delete Cracking','Delete Cracking - 13','success','plus',1,5,5,'2022-08-18 17:28:41','2022-08-18 17:28:41'),(266,'Delete Cracking','Delete Cracking - 12','success','plus',1,5,5,'2022-08-18 17:29:07','2022-08-18 17:29:07'),(267,'Delete Cracking','Delete Cracking - 11','success','plus',1,5,5,'2022-08-18 17:30:43','2022-08-18 17:30:43'),(268,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',1,5,5,'2022-08-18 17:31:08','2022-08-18 17:31:08'),(269,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 1','success','check',1,5,5,'2022-08-18 17:31:08','2022-08-18 17:31:08'),(270,'Save Cracking','Simpan Cracking Kusam - 1 - 1','success','check',1,5,5,'2022-08-18 17:31:08','2022-08-18 17:31:08'),(271,'Print Cracking','Print Cracking - 111','success','plus',1,5,5,'2022-08-18 17:31:09','2022-08-18 17:31:09'),(272,'Save Pre Cracking','Simpan Pre Cracking - 1 - 2','success','check',1,5,5,'2022-08-18 17:31:11','2022-08-18 17:31:11'),(273,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 2','success','check',1,5,5,'2022-08-18 17:31:11','2022-08-18 17:31:11'),(274,'Save Cracking','Simpan Cracking Kusam - 1 - 2','success','check',1,5,5,'2022-08-18 17:31:11','2022-08-18 17:31:11'),(275,'Print Cracking','Print Cracking - 112','success','plus',1,5,5,'2022-08-18 17:31:13','2022-08-18 17:31:13'),(276,'Save Pre Cracking','Simpan Pre Cracking - 1 - 3','success','check',1,5,5,'2022-08-18 17:31:14','2022-08-18 17:31:14'),(277,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 3','success','check',1,5,5,'2022-08-18 17:31:14','2022-08-18 17:31:14'),(278,'Save Cracking','Simpan Cracking Kusam - 1 - 3','success','check',1,5,5,'2022-08-18 17:31:14','2022-08-18 17:31:14'),(279,'Print Cracking','Print Cracking - 113','success','plus',1,5,5,'2022-08-18 17:31:16','2022-08-18 17:31:16'),(280,'Save Pre Cracking','Simpan Pre Cracking - 1 - 4','success','check',1,5,5,'2022-08-18 17:31:16','2022-08-18 17:31:16'),(281,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 4','success','check',1,5,5,'2022-08-18 17:31:16','2022-08-18 17:31:16'),(282,'Save Cracking','Simpan Cracking Kusam - 1 - 4','success','check',1,5,5,'2022-08-18 17:31:16','2022-08-18 17:31:16'),(283,'Print Cracking','Print Cracking - 114','success','plus',1,5,5,'2022-08-18 17:31:18','2022-08-18 17:31:18'),(284,'Delete Cracking','Delete Cracking - 14','success','plus',1,5,5,'2022-08-18 17:31:27','2022-08-18 17:31:27'),(285,'Update Cracking','Update Cracking - 1','success','plus',1,5,5,'2022-08-18 17:31:27','2022-08-18 17:31:27'),(286,'Save Cracking','Simpan Cracking - 1 - 1','success','check',1,5,5,'2022-08-18 17:35:31','2022-08-18 17:35:31'),(287,'Print Cracking','Print Cracking - 11110','success','plus',1,5,5,'2022-08-18 17:35:33','2022-08-18 17:35:33');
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
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `label_details`
--

LOCK TABLES `label_details` WRITE;
/*!40000 ALTER TABLE `label_details` DISABLE KEYS */;
INSERT INTO `label_details` VALUES (1,1,1,20.00,0.50,19.50,'X.CLS.KDK.1/1','XCLSKDK11',1,5,5,'2022-08-18 16:35:08','2022-08-18 17:24:06'),(2,1,2,30.00,0.50,29.50,'X.CLS.KDK.1/2','XCLSKDK12',1,5,5,'2022-08-18 16:37:09','2022-08-18 17:24:06'),(7,1,3,30.00,0.50,29.50,'X.CLS.KDK.1/3','XCLSKDK13',1,5,5,'2022-08-18 16:41:40','2022-08-18 17:24:06'),(10,1,4,22.00,0.50,21.50,'X.CLS.KDK.1/4','XCLSKDK14',1,5,5,'2022-08-18 16:42:28','2022-08-18 17:24:06');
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
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `labels`
--

LOCK TABLES `labels` WRITE;
/*!40000 ALTER TABLE `labels` DISABLE KEYS */;
INSERT INTO `labels` VALUES (1,'X.CLS.KDK.1','XCLSKDK1',100,'1',1,1,1,5,5,'2022-08-18 16:34:38','2022-08-18 16:34:38');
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
  `status` int(11) NOT NULL,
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
INSERT INTO `menu_accesses` VALUES (1,'Supervisor','SUP','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2022-08-17 16:56:54','2022-08-17 16:56:54'),(2,'Super Admin','SA','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2022-08-17 16:56:54','2022-08-17 16:56:54'),(3,'Finance','FIN','Kedatangan Bahan Baku',1,1,1,'2022-08-17 16:56:54','2022-08-17 16:56:54');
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
  `status` int(11) NOT NULL,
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
INSERT INTO `pre_crackings` VALUES (1,1,1,1,19.50,8.00,10.00,1.50,1,5,5,'2022-08-18 17:01:49','2022-08-18 17:31:08'),(2,1,1,2,29.50,10.00,19.00,0.50,1,5,5,'2022-08-18 17:01:57','2022-08-18 17:31:11'),(3,1,1,3,29.50,12.00,15.00,2.50,1,5,5,'2022-08-18 17:02:05','2022-08-18 17:31:14'),(4,1,1,4,21.50,8.00,10.00,3.50,0,5,5,'2022-08-18 17:02:10','2022-08-18 17:31:27');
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
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `production_details`
--

LOCK TABLES `production_details` WRITE;
/*!40000 ALTER TABLE `production_details` DISABLE KEYS */;
INSERT INTO `production_details` VALUES (1,1,1,1,18.00,0.50,19.50,17.50,2.00,1,5,5,'2022-08-18 16:50:41','2022-08-18 17:01:49'),(2,1,1,2,29.00,0.50,29.50,28.50,1.00,1,5,5,'2022-08-18 16:51:00','2022-08-18 17:01:57'),(3,1,1,3,27.00,0.50,29.50,26.50,3.00,1,5,5,'2022-08-18 16:51:06','2022-08-18 17:02:05'),(4,1,1,4,20.00,0.50,21.50,19.50,2.00,1,5,5,'2022-08-18 16:51:25','2022-08-18 17:02:10');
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
  `status` int(11) NOT NULL,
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
INSERT INTO `productions` VALUES (1,'2022-08-18',1,1,6,1,5,5,'2022-08-18 16:48:07','2022-08-18 16:48:07');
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
  `status` int(11) NOT NULL,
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
INSERT INTO `raw_materials` VALUES (1,1,'CLS','Cloves Stemps',1,5,5,'2022-08-18 16:34:27','2022-08-18 17:24:06');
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
  `status` int(11) NOT NULL,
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
  `status` int(11) NOT NULL,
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
INSERT INTO `sack_weights` VALUES (1,0.50,1,5,5,'2022-08-18 16:34:50','2022-08-18 16:34:50');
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
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `share_lines`
--

LOCK TABLES `share_lines` WRITE;
/*!40000 ALTER TABLE `share_lines` DISABLE KEYS */;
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
  `status` int(11) NOT NULL,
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
INSERT INTO `suppliers` VALUES (1,'Kadek','KDK',1,1,5,5,'2022-08-18 16:34:15','2022-08-18 17:18:32');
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
  `status` int(11) NOT NULL,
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
  `status` int(11) DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator',NULL,NULL,NULL,1,'SA','administrator@gmail.com',NULL,'$2y$10$gN4fPGG3O0QiaqJFTkveLeU72ESQHcOhtaGM4SwPMAZO46ryVjKn2',NULL,NULL,NULL,1,1,NULL,'2022-08-17 16:56:52','2022-08-17 16:56:52'),(2,'Developer',NULL,NULL,NULL,1,'SA','developer@gmail.com',NULL,'$2y$10$sSlV6p/4KqxBC1M3GcJpsObbpaaKBkVh5jixJ.2DWtMAd7TIBj0T6',NULL,NULL,NULL,2,2,NULL,'2022-08-17 16:56:52','2022-08-17 16:56:52'),(3,'Programmer',NULL,NULL,NULL,1,'SA','programmer@gmail.com',NULL,'$2y$10$d5hSOAlxAXG2SzvdjopCA.JuantqAz9zM6Jc/hVPG6NAIyQoGGb36',NULL,NULL,NULL,3,3,NULL,'2022-08-17 16:56:52','2022-08-17 16:56:52'),(4,'User',NULL,NULL,NULL,0,'FIN','user@gmail.com',NULL,'$2y$10$F92jVZlb7WdxEHzVF4vLJ.1gTJal94sxvLBhmjzbBqbfsSioArMgy',NULL,NULL,NULL,4,4,NULL,'2022-08-17 16:56:52','2022-08-17 16:56:52'),(5,'Akbar Bintang Mahendra',NULL,NULL,NULL,1,'SA','akbarbintangmahendra@gmail.com',NULL,'$2y$10$a4xshBj8yAZip9WlQXVShOe9Hu9cMoV0PtaWr3WeYizny1H1t9hBG',NULL,NULL,NULL,5,5,'hTMyz91IdLTQAHrHm1TufOkt7uwGUvglMWLj2vaW7aXjqwYNyXAnz8tixSIO','2022-08-17 16:56:52','2022-08-17 16:56:52'),(6,'Hendra Surya Akbar','087863385482',NULL,NULL,0,'SA','hendrasuryaakbar@gmail.com',NULL,'$2y$10$A64nPZ2i0xMhwXEEqY5sauduQAMRkVdchenJlMjiiFMC3CP0sOwKG',NULL,NULL,NULL,5,5,NULL,'2022-08-18 15:50:55','2022-08-18 15:50:55');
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
  `status` int(11) NOT NULL,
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

-- Dump completed on 2022-08-19  0:55:30
