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
  `berat_bruto_cracking` double(10,2) NOT NULL,
  `berat_sak_cracking` double(10,2) NOT NULL,
  `berat_netto_cracking` double(10,2) NOT NULL,
  `berat_bersih_cracking` double(10,2) NOT NULL,
  `susut_cracking` double(10,2) NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `crackings`
--

LOCK TABLES `crackings` WRITE;
/*!40000 ALTER TABLE `crackings` DISABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=90 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `histories`
--

LOCK TABLES `histories` WRITE;
/*!40000 ALTER TABLE `histories` DISABLE KEYS */;
INSERT INTO `histories` VALUES (1,'Logout','Logout berhasil','success','user-remove',5,5,'2022-08-12 18:01:22','2022-08-12 18:01:22'),(2,'Register','Pendaftaran Akun berhasil','success','user-check',1,1,'2022-08-12 18:01:23','2022-08-12 18:01:23'),(3,'Confirm User','Akun Anda Terkonfirmasi','success','check',1,1,'2022-08-12 18:01:23','2022-08-12 18:01:23'),(4,'Register','Pendaftaran Akun berhasil','success','user-check',2,2,'2022-08-12 18:01:23','2022-08-12 18:01:23'),(5,'Confirm User','Akun Anda Terkonfirmasi','success','check',2,2,'2022-08-12 18:01:23','2022-08-12 18:01:23'),(6,'Register','Pendaftaran Akun berhasil','success','user-check',3,3,'2022-08-12 18:01:23','2022-08-12 18:01:23'),(7,'Confirm User','Akun Anda Terkonfirmasi','success','check',3,3,'2022-08-12 18:01:23','2022-08-12 18:01:23'),(8,'Register','Pendaftaran Akun berhasil','success','user-check',4,4,'2022-08-12 18:01:23','2022-08-12 18:01:23'),(9,'Unconfirm User','Akun Anda belum diverifikasi','danger','minus',4,4,'2022-08-12 18:01:23','2022-08-12 18:01:23'),(10,'Register','Pendaftaran Akun berhasil','success','user-check',5,5,'2022-08-12 18:01:23','2022-08-12 18:01:23'),(11,'Confirm User','Akun Anda Terkonfirmasi','success','check',5,5,'2022-08-12 18:01:23','2022-08-12 18:01:23'),(12,'Login','Login berhasil','success','user-check',5,5,'2022-08-12 18:01:36','2022-08-12 18:01:36'),(13,'Add Supplier','Tambah Supplier - Kadek','success','plus',5,5,'2022-08-12 18:03:07','2022-08-12 18:03:07'),(14,'Add Raw Materials','Tambah Bahan Baku - Cloves Stemps','success','plus',5,5,'2022-08-12 18:03:17','2022-08-12 18:03:17'),(15,'Add Label','Tambah Label Berhasil - X.CLS.KDK.1','success','check',5,5,'2022-08-12 18:03:36','2022-08-12 18:03:36'),(16,'Add Sack Weight','Tambah Berat Sak - 0.2 Kg','success','plus',5,5,'2022-08-12 18:04:03','2022-08-12 18:04:03'),(17,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/1','success','plus',5,5,'2022-08-12 18:04:09','2022-08-12 18:04:09'),(18,'Update Detail Label','Update Detail Label - 1','success','plus',5,5,'2022-08-12 18:04:16','2022-08-12 18:04:16'),(19,'Print Detail Label','Print Detail Label - 11','success','plus',5,5,'2022-08-12 18:04:17','2022-08-12 18:04:17'),(20,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/2','success','plus',5,5,'2022-08-12 18:04:23','2022-08-12 18:04:23'),(21,'Update Detail Label','Update Detail Label - 1','success','plus',5,5,'2022-08-12 18:04:30','2022-08-12 18:04:30'),(22,'Print Detail Label','Print Detail Label - 12','success','plus',5,5,'2022-08-12 18:04:31','2022-08-12 18:04:31'),(23,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/3','success','plus',5,5,'2022-08-12 18:04:39','2022-08-12 18:04:39'),(24,'Update Detail Label','Update Detail Label - 1','success','plus',5,5,'2022-08-12 18:04:45','2022-08-12 18:04:45'),(25,'Print Detail Label','Print Detail Label - 13','success','plus',5,5,'2022-08-12 18:04:47','2022-08-12 18:04:47'),(26,'Print Detail Label','Print Detail Label - 11-2-3','success','plus',5,5,'2022-08-12 18:06:00','2022-08-12 18:06:00'),(27,'Print Detail Label','Print Detail Label - 11-2-3','success','plus',5,5,'2022-08-12 18:06:12','2022-08-12 18:06:12'),(28,'Print Detail Label','Print Detail Label - 12-3','success','plus',5,5,'2022-08-12 18:06:21','2022-08-12 18:06:21'),(29,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',5,5,'2022-08-12 18:06:54','2022-08-12 18:06:54'),(30,'Add Transfer Production','Tambah Transfer Produksi - 1 - 1','success','check',5,5,'2022-08-12 18:07:13','2022-08-12 18:07:13'),(31,'Save Transfer Production','Simpan Transfer Produksi - 1 - 1','success','check',5,5,'2022-08-12 18:07:30','2022-08-12 18:07:30'),(32,'Add Transfer Production','Tambah Transfer Produksi - 1 - 2','success','check',5,5,'2022-08-12 18:07:39','2022-08-12 18:07:39'),(33,'Save Transfer Production','Simpan Transfer Produksi - 1 - 2','success','check',5,5,'2022-08-12 18:07:47','2022-08-12 18:07:47'),(34,'Add Label','Tambah Label Berhasil - X.CLS.KDK.1','success','check',5,5,'2022-08-13 08:06:08','2022-08-13 08:06:08'),(35,'Edit Label','Update Label Berhasil - X.CLS.KDK.2','success','check',5,5,'2022-08-13 08:06:25','2022-08-13 08:06:25'),(36,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',5,5,'2022-08-13 08:06:51','2022-08-13 08:06:51'),(37,'Logout','Logout berhasil','success','user-remove',5,5,'2022-08-13 09:16:48','2022-08-13 09:16:48'),(38,'Login','Login berhasil','success','user-check',5,5,'2022-08-13 09:17:26','2022-08-13 09:17:26'),(39,'Delete Transfer Production','Hapus Transfer Produksi - 1 - 2','success','check',5,5,'2022-08-13 15:18:38','2022-08-13 15:18:38'),(40,'Delete Transfer Production','Hapus Transfer Produksi - 1 - 1','success','check',5,5,'2022-08-13 15:52:34','2022-08-13 15:52:34'),(41,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',5,5,'2022-08-13 15:56:25','2022-08-13 15:56:25'),(42,'Add Transfer Production','Tambah Transfer Produksi - 1 - 1','success','check',5,5,'2022-08-13 16:17:13','2022-08-13 16:17:13'),(43,'Delete Transfer Production','Hapus Transfer Produksi - 1 - 1','success','check',5,5,'2022-08-13 16:43:18','2022-08-13 16:43:18'),(44,'Add Transfer Production','Tambah Transfer Produksi - 1 - 1','success','check',5,5,'2022-08-13 16:44:05','2022-08-13 16:44:05'),(45,'Add Transfer Production','Tambah Transfer Produksi - 1 - 2','success','check',5,5,'2022-08-13 17:29:53','2022-08-13 17:29:53'),(46,'Save Transfer Production','Simpan Transfer Produksi - 1 - 1','success','check',5,5,'2022-08-14 06:24:16','2022-08-14 06:24:16'),(47,'Save Transfer Production','Simpan Transfer Produksi - 1 - 2','success','check',5,5,'2022-08-14 06:24:18','2022-08-14 06:24:18'),(48,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-14 07:23:31','2022-08-14 07:23:31'),(49,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-14 07:23:50','2022-08-14 07:23:50'),(50,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-14 07:23:59','2022-08-14 07:23:59'),(51,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-14 07:32:59','2022-08-14 07:32:59'),(52,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-14 07:34:38','2022-08-14 07:34:38'),(53,'Print Pre Cracking','Print Pre Cracking - 311','success','plus',5,5,'2022-08-14 07:36:23','2022-08-14 07:36:23'),(54,'Print Pre Cracking','Print Pre Cracking - 311','success','plus',5,5,'2022-08-14 07:39:16','2022-08-14 07:39:16'),(55,'Print Pre Cracking','Print Pre Cracking - 311','success','plus',5,5,'2022-08-14 07:39:18','2022-08-14 07:39:18'),(56,'Print Pre Cracking','Print Pre Cracking - 311','success','plus',5,5,'2022-08-14 07:40:01','2022-08-14 07:40:01'),(57,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-14 07:40:09','2022-08-14 07:40:09'),(58,'Print Pre Cracking','Print Pre Cracking - 311','success','plus',5,5,'2022-08-14 07:40:11','2022-08-14 07:40:11'),(59,'Print Pre Cracking','Print Pre Cracking - 311','success','plus',5,5,'2022-08-14 07:42:33','2022-08-14 07:42:33'),(60,'Print Pre Cracking','Print Pre Cracking - 311','success','plus',5,5,'2022-08-14 07:44:02','2022-08-14 07:44:02'),(61,'Print Pre Cracking','Print Pre Cracking - 311','success','plus',5,5,'2022-08-14 07:44:10','2022-08-14 07:44:10'),(62,'Print Pre Cracking','Print Pre Cracking - 311','success','plus',5,5,'2022-08-14 07:44:13','2022-08-14 07:44:13'),(63,'Print Pre Cracking','Print Pre Cracking - 311','success','plus',5,5,'2022-08-14 07:44:43','2022-08-14 07:44:43'),(64,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-14 07:50:29','2022-08-14 07:50:29'),(65,'Print Pre Cracking','Print Pre Cracking - 311','success','plus',5,5,'2022-08-14 07:50:30','2022-08-14 07:50:30'),(66,'Print Pre Cracking','Print Pre Cracking - 311','success','plus',5,5,'2022-08-14 07:50:35','2022-08-14 07:50:35'),(67,'Print Pre Cracking','Print Pre Cracking - 311','success','plus',5,5,'2022-08-14 07:51:46','2022-08-14 07:51:46'),(68,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-14 07:55:05','2022-08-14 07:55:05'),(69,'Print Pre Cracking','Print Pre Cracking - 311','success','plus',5,5,'2022-08-14 07:55:06','2022-08-14 07:55:06'),(70,'Print Pre Cracking','Print Pre Cracking - 311','success','plus',5,5,'2022-08-14 07:55:17','2022-08-14 07:55:17'),(71,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-14 07:55:50','2022-08-14 07:55:50'),(72,'Print Pre Cracking','Print Pre Cracking - 311','success','plus',5,5,'2022-08-14 07:55:51','2022-08-14 07:55:51'),(73,'Save Pre Cracking','Simpan Pre Cracking - 1 - 2','success','check',5,5,'2022-08-14 08:08:06','2022-08-14 08:08:06'),(74,'Print Pre Cracking','Print Pre Cracking - 312','success','plus',5,5,'2022-08-14 08:08:07','2022-08-14 08:08:07'),(75,'Delete Pre Cracking','Delete Pre Cracking - 12','success','plus',5,5,'2022-08-14 08:11:03','2022-08-14 08:11:03'),(76,'Add Pre Cracking','Tambah Pre Cracking - 1 - 2','success','check',5,5,'2022-08-14 08:19:53','2022-08-14 08:19:53'),(77,'Add Pre Cracking','Tambah Pre Cracking - 1 - 3','success','check',5,5,'2022-08-14 08:20:28','2022-08-14 08:20:28'),(78,'Delete Pre Cracking','Delete Pre Cracking - 12','success','plus',5,5,'2022-08-14 08:25:04','2022-08-14 08:25:04'),(79,'Add Pre Cracking','Tambah Pre Cracking - 1 - 2','success','check',5,5,'2022-08-14 08:25:11','2022-08-14 08:25:11'),(80,'Delete Pre Cracking','Delete Pre Cracking - 12','success','plus',5,5,'2022-08-14 08:30:20','2022-08-14 08:30:20'),(81,'Add Pre Cracking','Tambah Pre Cracking - 1 - 2','success','check',5,5,'2022-08-14 08:34:53','2022-08-14 08:34:53'),(82,'Add Pre Cracking','Tambah Pre Cracking - 1 - 3','success','check',5,5,'2022-08-14 08:35:36','2022-08-14 08:35:36'),(83,'Delete Pre Cracking','Delete Pre Cracking - 13','success','plus',5,5,'2022-08-14 08:37:25','2022-08-14 08:37:25'),(84,'Add Pre Cracking','Tambah Pre Cracking - 1 - 3','success','check',5,5,'2022-08-14 08:38:38','2022-08-14 08:38:38'),(85,'Add Pre Cracking','Tambah Pre Cracking - 1 - 3','success','check',5,5,'2022-08-14 08:41:27','2022-08-14 08:41:27'),(86,'Delete Pre Cracking','Delete Pre Cracking - 12','success','plus',5,5,'2022-08-14 08:43:54','2022-08-14 08:43:54'),(87,'Add Pre Cracking','Tambah Pre Cracking - 1 - 2','success','check',5,5,'2022-08-14 08:44:07','2022-08-14 08:44:07'),(88,'Delete Pre Cracking','Delete Pre Cracking - 12','success','plus',5,5,'2022-08-14 08:44:19','2022-08-14 08:44:19'),(89,'Add Pre Cracking','Tambah Pre Cracking - 1 - 2','success','check',5,5,'2022-08-14 08:44:36','2022-08-14 08:44:36');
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `label_details`
--

LOCK TABLES `label_details` WRITE;
/*!40000 ALTER TABLE `label_details` DISABLE KEYS */;
INSERT INTO `label_details` VALUES (1,1,1,80.00,0.20,79.80,'X.CLS.KDK.1/1','XCLSKDK11','1',5,5,'2022-08-12 18:04:09','2022-08-13 16:44:05'),(2,1,2,70.00,0.20,69.80,'X.CLS.KDK.1/2','XCLSKDK12','1',5,5,'2022-08-12 18:04:23','2022-08-13 17:29:53'),(3,1,3,60.00,0.20,59.80,'X.CLS.KDK.1/3','XCLSKDK13','0',5,5,'2022-08-12 18:04:39','2022-08-12 18:04:45');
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
INSERT INTO `labels` VALUES (1,'X.CLS.KDK.1','XCLSKDK1',100,'1',1,1,5,5,'2022-08-12 18:03:36','2022-08-12 18:03:36'),(2,'X.CLS.KDK.2','XCLSKDK2',100,'2',1,1,5,5,'2022-08-13 08:06:25','2022-08-13 08:06:25');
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
INSERT INTO `menu_accesses` VALUES (1,'Supervisor','SUP','Kedatangan Bahan Baku,Transfer Produksi,Cracking','Aktif',1,1,'2022-08-12 18:01:22','2022-08-12 18:01:22'),(2,'Super Admin','SA','Kedatangan Bahan Baku,Transfer Produksi,Cracking','Aktif',1,1,'2022-08-12 18:01:22','2022-08-12 18:01:22'),(3,'Finance','FIN','Kedatangan Bahan Baku','Aktif',1,1,'2022-08-12 18:01:22','2022-08-12 18:01:22');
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
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pre_crackings`
--

LOCK TABLES `pre_crackings` WRITE;
/*!40000 ALTER TABLE `pre_crackings` DISABLE KEYS */;
INSERT INTO `pre_crackings` VALUES (1,3,1,1,79.80,2.00,2.00,'0',5,5,'2022-08-13 16:44:05','2022-08-14 07:55:50'),(13,3,1,2,69.80,0.00,0.00,'0',5,5,'2022-08-14 08:44:36','2022-08-14 08:44:36');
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `production_details`
--

LOCK TABLES `production_details` WRITE;
/*!40000 ALTER TABLE `production_details` DISABLE KEYS */;
INSERT INTO `production_details` VALUES (4,3,1,1,70.00,0.20,79.80,69.80,10.00,'1',5,5,'2022-08-13 16:44:05','2022-08-14 06:24:16'),(5,3,1,2,50.00,0.20,69.80,49.80,20.00,'1',5,5,'2022-08-13 17:29:53','2022-08-14 08:44:36');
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `productions`
--

LOCK TABLES `productions` WRITE;
/*!40000 ALTER TABLE `productions` DISABLE KEYS */;
INSERT INTO `productions` VALUES (1,'2022-08-13',1,1,2,5,5,'2022-08-12 18:06:54','2022-08-12 18:06:54'),(2,'2022-08-13',2,2,200,5,5,'2022-08-13 08:06:51','2022-08-13 08:06:51'),(3,'2022-08-13',1,1,6,5,5,'2022-08-13 15:56:25','2022-08-13 15:56:25');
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
INSERT INTO `raw_materials` VALUES (1,1,'CLS','Cloves Stemps','Aktif',5,5,'2022-08-12 18:03:17','2022-08-12 18:03:17');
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
INSERT INTO `sack_weights` VALUES (1,0.20,'Aktif',5,5,'2022-08-12 18:04:03','2022-08-12 18:04:03');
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
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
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
INSERT INTO `suppliers` VALUES (1,'Kadek','KDK',1,'Aktif',5,5,'2022-08-12 18:03:07','2022-08-12 18:03:07');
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
INSERT INTO `users` VALUES (1,'Administrator',NULL,NULL,NULL,'Aktif','SA','administrator@gmail.com',NULL,'$2y$10$2HnmWeOdnT1BwkTzuLIJset5v6bHctwLt9VWMpJhkgqt10E3RtKKC',NULL,NULL,NULL,1,1,NULL,'2022-08-12 18:01:20','2022-08-12 18:01:20'),(2,'Developer',NULL,NULL,NULL,'Aktif','SA','developer@gmail.com',NULL,'$2y$10$v1xrKZKMPFvIoiAy3TKLn.lXFER0msN.L2bfs31RX08tmJJiJLb16',NULL,NULL,NULL,2,2,NULL,'2022-08-12 18:01:20','2022-08-12 18:01:20'),(3,'Programmer',NULL,NULL,NULL,'Aktif','SA','programmer@gmail.com',NULL,'$2y$10$8mQia1ZmAUQY8k24pscbMuq1f9qcbGP2BcWHQBKjECMgxEBzGDBW2',NULL,NULL,NULL,3,3,NULL,'2022-08-12 18:01:20','2022-08-12 18:01:20'),(4,'User',NULL,NULL,NULL,'Nonaktif','FIN','user@gmail.com',NULL,'$2y$10$PQD/0qxQjAnlfW61rZek8ORYnXly7.tUZLIloq0MccJHURbV3E2oi',NULL,NULL,NULL,4,4,NULL,'2022-08-12 18:01:20','2022-08-12 18:01:20'),(5,'Akbar Bintang Mahendra',NULL,NULL,NULL,'Aktif','SA','akbarbintangmahendra@gmail.com',NULL,'$2y$10$PjdphJQnHCYSKVPd35HXOug0PbhBWpkAkFFJcCCU1SKkklyTX.cfq',NULL,NULL,NULL,5,5,'9K7su8OlWy9v4NpSxUPLnXq9bbkD4FxpaZZJHspwwZGBF0OzlT3cxMCTuTW6','2022-08-12 18:01:21','2022-08-12 18:01:21');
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

-- Dump completed on 2022-08-14 15:48:13
