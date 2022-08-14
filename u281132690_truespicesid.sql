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
  `label_cracking` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_cracking_barcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=87 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `histories`
--

LOCK TABLES `histories` WRITE;
/*!40000 ALTER TABLE `histories` DISABLE KEYS */;
INSERT INTO `histories` VALUES (1,'Logout','Logout berhasil','success','user-remove',5,5,'2022-08-14 16:28:58','2022-08-14 16:28:58'),(2,'Register','Pendaftaran Akun berhasil','success','user-check',1,1,'2022-08-14 16:28:59','2022-08-14 16:28:59'),(3,'Confirm User','Akun Anda Terkonfirmasi','success','check',1,1,'2022-08-14 16:28:59','2022-08-14 16:28:59'),(4,'Register','Pendaftaran Akun berhasil','success','user-check',2,2,'2022-08-14 16:28:59','2022-08-14 16:28:59'),(5,'Confirm User','Akun Anda Terkonfirmasi','success','check',2,2,'2022-08-14 16:28:59','2022-08-14 16:28:59'),(6,'Register','Pendaftaran Akun berhasil','success','user-check',3,3,'2022-08-14 16:28:59','2022-08-14 16:28:59'),(7,'Confirm User','Akun Anda Terkonfirmasi','success','check',3,3,'2022-08-14 16:28:59','2022-08-14 16:28:59'),(8,'Register','Pendaftaran Akun berhasil','success','user-check',4,4,'2022-08-14 16:28:59','2022-08-14 16:28:59'),(9,'Unconfirm User','Akun Anda belum diverifikasi','danger','minus',4,4,'2022-08-14 16:28:59','2022-08-14 16:28:59'),(10,'Register','Pendaftaran Akun berhasil','success','user-check',5,5,'2022-08-14 16:28:59','2022-08-14 16:28:59'),(11,'Confirm User','Akun Anda Terkonfirmasi','success','check',5,5,'2022-08-14 16:28:59','2022-08-14 16:28:59'),(12,'Login','Login berhasil','success','user-check',5,5,'2022-08-14 16:29:04','2022-08-14 16:29:04'),(13,'Add Supplier','Tambah Supplier - Kadek','success','plus',5,5,'2022-08-14 16:29:26','2022-08-14 16:29:26'),(14,'Add Raw Materials','Tambah Bahan Baku - Cloves Stemps','success','plus',5,5,'2022-08-14 16:29:34','2022-08-14 16:29:34'),(15,'Add Sack Weight','Tambah Berat Sak - 0.5 Kg','success','plus',5,5,'2022-08-14 16:29:42','2022-08-14 16:29:42'),(16,'Add Raw Materials','Tambah Bahan Baku - Gula','success','plus',5,5,'2022-08-14 16:32:39','2022-08-14 16:32:39'),(17,'Deactivate Raw Material','Nonaktif Bahan Baku - GL','danger','trash',5,5,'2022-08-14 16:32:43','2022-08-14 16:32:43'),(18,'Add Label','Tambah Label Berhasil - X.CLS.KDK.25','success','check',5,5,'2022-08-14 16:33:08','2022-08-14 16:33:08'),(19,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.25/1','success','plus',5,5,'2022-08-14 16:36:00','2022-08-14 16:36:00'),(20,'Update Detail Label','Update Detail Label - 1','success','plus',5,5,'2022-08-14 16:36:10','2022-08-14 16:36:10'),(21,'Print Detail Label','Print Detail Label - 11','success','plus',5,5,'2022-08-14 16:36:12','2022-08-14 16:36:12'),(22,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.25/2','success','plus',5,5,'2022-08-14 16:36:22','2022-08-14 16:36:22'),(23,'Update Detail Label','Update Detail Label - 1','success','plus',5,5,'2022-08-14 16:36:32','2022-08-14 16:36:32'),(24,'Print Detail Label','Print Detail Label - 12','success','plus',5,5,'2022-08-14 16:36:34','2022-08-14 16:36:34'),(25,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.25/3','success','plus',5,5,'2022-08-14 16:36:35','2022-08-14 16:36:35'),(26,'Update Detail Label','Update Detail Label - 1','success','plus',5,5,'2022-08-14 16:36:40','2022-08-14 16:36:40'),(27,'Print Detail Label','Print Detail Label - 13','success','plus',5,5,'2022-08-14 16:36:42','2022-08-14 16:36:42'),(28,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.25/4','success','plus',5,5,'2022-08-14 16:36:46','2022-08-14 16:36:46'),(29,'Update Detail Label','Update Detail Label - 1','success','plus',5,5,'2022-08-14 16:36:52','2022-08-14 16:36:52'),(30,'Print Detail Label','Print Detail Label - 14','success','plus',5,5,'2022-08-14 16:36:53','2022-08-14 16:36:53'),(31,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.25/5','success','plus',5,5,'2022-08-14 16:36:58','2022-08-14 16:36:58'),(32,'Update Detail Label','Update Detail Label - 1','success','plus',5,5,'2022-08-14 16:37:02','2022-08-14 16:37:02'),(33,'Print Detail Label','Print Detail Label - 15','success','plus',5,5,'2022-08-14 16:37:03','2022-08-14 16:37:03'),(34,'Print Detail Label','Print Detail Label - 11-2-3-4-5','success','plus',5,5,'2022-08-14 16:37:14','2022-08-14 16:37:14'),(35,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',5,5,'2022-08-14 16:40:07','2022-08-14 16:40:07'),(36,'Add Transfer Production','Tambah Transfer Produksi - 1 - 1','success','check',5,5,'2022-08-14 16:41:45','2022-08-14 16:41:45'),(37,'Add Transfer Production','Tambah Transfer Produksi - 1 - 2','success','check',5,5,'2022-08-14 16:41:58','2022-08-14 16:41:58'),(38,'Add Transfer Production','Tambah Transfer Produksi - 1 - 3','success','check',5,5,'2022-08-14 16:42:08','2022-08-14 16:42:08'),(39,'Save Transfer Production','Simpan Transfer Produksi - 1 - 1','success','check',5,5,'2022-08-14 16:42:47','2022-08-14 16:42:47'),(40,'Save Transfer Production','Simpan Transfer Produksi - 1 - 2','success','check',5,5,'2022-08-14 16:42:49','2022-08-14 16:42:49'),(41,'Save Transfer Production','Simpan Transfer Produksi - 1 - 3','success','check',5,5,'2022-08-14 16:42:50','2022-08-14 16:42:50'),(42,'Add Pre Cracking','Tambah Pre Cracking - 1 - 1','success','check',5,5,'2022-08-14 17:03:45','2022-08-14 17:03:45'),(43,'Delete Pre Cracking','Delete Pre Cracking - 11','success','plus',5,5,'2022-08-14 17:14:43','2022-08-14 17:14:43'),(44,'Add Pre Cracking','Tambah Pre Cracking - 1 - 1','success','check',5,5,'2022-08-14 17:17:38','2022-08-14 17:17:38'),(45,'Delete Pre Cracking','Delete Pre Cracking - 11','success','plus',5,5,'2022-08-14 17:18:05','2022-08-14 17:18:05'),(46,'Add Pre Cracking','Tambah Pre Cracking - 1 - 1','success','check',5,5,'2022-08-14 17:18:09','2022-08-14 17:18:09'),(47,'Delete Pre Cracking','Delete Pre Cracking - 11','success','plus',5,5,'2022-08-14 17:18:27','2022-08-14 17:18:27'),(48,'Add Pre Cracking','Tambah Pre Cracking - 1 - 1','success','check',5,5,'2022-08-14 17:18:45','2022-08-14 17:18:45'),(49,'Delete Pre Cracking','Delete Pre Cracking - 11','success','plus',5,5,'2022-08-14 17:35:50','2022-08-14 17:35:50'),(50,'Add Pre Cracking','Tambah Pre Cracking - 1 - 1','success','check',5,5,'2022-08-14 17:36:23','2022-08-14 17:36:23'),(51,'Delete Pre Cracking','Delete Pre Cracking - 11','success','plus',5,5,'2022-08-14 17:37:10','2022-08-14 17:37:10'),(52,'Add Pre Cracking','Tambah Pre Cracking - 1 - 1','success','check',5,5,'2022-08-14 17:37:37','2022-08-14 17:37:37'),(53,'Delete Transfer Production','Hapus Transfer Produksi - 1 - 3','success','check',5,5,'2022-08-14 17:39:38','2022-08-14 17:39:38'),(54,'Add Pre Cracking','Tambah Pre Cracking - 1 - 2','success','check',5,5,'2022-08-14 17:39:58','2022-08-14 17:39:58'),(55,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-14 17:55:17','2022-08-14 17:55:17'),(56,'Add Transfer Production','Tambah Transfer Produksi - 1 - 3','success','check',5,5,'2022-08-14 18:08:14','2022-08-14 18:08:14'),(57,'Delete Transfer Production','Hapus Transfer Produksi - 1 - 3','success','check',5,5,'2022-08-14 18:08:35','2022-08-14 18:08:35'),(58,'Add Transfer Production','Tambah Transfer Produksi - 1 - 3','success','check',5,5,'2022-08-14 18:08:38','2022-08-14 18:08:38'),(59,'Save Transfer Production','Simpan Transfer Produksi - 1 - 3','success','check',5,5,'2022-08-14 18:08:56','2022-08-14 18:08:56'),(60,'Delete Transfer Production','Hapus Transfer Produksi - 1 - 3','success','check',5,5,'2022-08-14 18:10:28','2022-08-14 18:10:28'),(61,'Add Transfer Production','Tambah Transfer Produksi - 1 - 3','success','check',5,5,'2022-08-14 18:10:35','2022-08-14 18:10:35'),(62,'Save Transfer Production','Simpan Transfer Produksi - 1 - 3','success','check',5,5,'2022-08-14 18:10:40','2022-08-14 18:10:40'),(63,'Delete Pre Cracking','Delete Pre Cracking - 12','success','plus',5,5,'2022-08-14 18:11:21','2022-08-14 18:11:21'),(64,'Delete Pre Cracking','Delete Pre Cracking - 11','success','plus',5,5,'2022-08-14 18:11:23','2022-08-14 18:11:23'),(65,'Add Pre Cracking','Tambah Pre Cracking - 1 - 1','success','check',5,5,'2022-08-14 18:11:31','2022-08-14 18:11:31'),(66,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-14 18:11:35','2022-08-14 18:11:35'),(67,'Print Pre Cracking','Print Pre Cracking - 111','success','plus',5,5,'2022-08-14 18:11:37','2022-08-14 18:11:37'),(68,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-14 18:15:06','2022-08-14 18:15:06'),(69,'Print Pre Cracking','Print Pre Cracking - 111','success','plus',5,5,'2022-08-14 18:15:08','2022-08-14 18:15:08'),(70,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-14 18:18:13','2022-08-14 18:18:13'),(71,'Print Pre Cracking','Print Pre Cracking - 111','success','plus',5,5,'2022-08-14 18:18:15','2022-08-14 18:18:15'),(72,'Print Pre Cracking','Print Pre Cracking - 111','success','plus',5,5,'2022-08-14 18:19:02','2022-08-14 18:19:02'),(73,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',5,5,'2022-08-14 18:20:13','2022-08-14 18:20:13'),(74,'Print Pre Cracking','Print Pre Cracking - 111','success','plus',5,5,'2022-08-14 18:20:15','2022-08-14 18:20:15'),(75,'Add Pre Cracking','Tambah Pre Cracking - 1 - 3','success','check',5,5,'2022-08-14 18:20:41','2022-08-14 18:20:41'),(76,'Add Pre Cracking','Tambah Pre Cracking - 1 - 2','success','check',5,5,'2022-08-14 18:21:23','2022-08-14 18:21:23'),(77,'Delete Pre Cracking','Delete Pre Cracking - 13','success','plus',5,5,'2022-08-14 18:22:01','2022-08-14 18:22:01'),(78,'Save Pre Cracking','Simpan Pre Cracking - 1 - 2','success','check',5,5,'2022-08-14 18:26:15','2022-08-14 18:26:15'),(79,'Save Pre Cracking','Simpan Pre Cracking - 1 - 2','success','check',5,5,'2022-08-14 18:26:45','2022-08-14 18:26:45'),(80,'Print Pre Cracking','Print Pre Cracking - 112','success','plus',5,5,'2022-08-14 18:26:47','2022-08-14 18:26:47'),(81,'Add Pre Cracking','Tambah Pre Cracking - 1 - 3','success','check',5,5,'2022-08-14 18:28:24','2022-08-14 18:28:24'),(82,'Delete Pre Cracking','Delete Pre Cracking - 13','success','plus',5,5,'2022-08-14 18:28:29','2022-08-14 18:28:29'),(83,'Save Pre Cracking','Simpan Pre Cracking - 1 - 2','success','check',5,5,'2022-08-14 18:29:05','2022-08-14 18:29:05'),(84,'Print Pre Cracking','Print Pre Cracking - 112','success','plus',5,5,'2022-08-14 18:29:06','2022-08-14 18:29:06'),(85,'Save Pre Cracking','Simpan Pre Cracking - 1 - 2','success','check',5,5,'2022-08-14 18:29:24','2022-08-14 18:29:24'),(86,'Print Pre Cracking','Print Pre Cracking - 112','success','plus',5,5,'2022-08-14 18:29:25','2022-08-14 18:29:25');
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
INSERT INTO `label_details` VALUES (1,1,1,25.00,0.50,24.50,'X.CLS.KDK.25/1','XCLSKDK251','1',5,5,'2022-08-14 16:36:00','2022-08-14 16:41:45'),(2,1,2,30.00,0.50,29.50,'X.CLS.KDK.25/2','XCLSKDK252','1',5,5,'2022-08-14 16:36:22','2022-08-14 16:41:58'),(3,1,3,15.00,0.50,14.50,'X.CLS.KDK.25/3','XCLSKDK253','1',5,5,'2022-08-14 16:36:35','2022-08-14 18:10:35'),(4,1,4,40.00,0.50,39.50,'X.CLS.KDK.25/4','XCLSKDK254','0',5,5,'2022-08-14 16:36:46','2022-08-14 16:36:52'),(5,1,5,50.00,0.50,49.50,'X.CLS.KDK.25/5','XCLSKDK255','0',5,5,'2022-08-14 16:36:58','2022-08-14 16:37:02');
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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `labels`
--

LOCK TABLES `labels` WRITE;
/*!40000 ALTER TABLE `labels` DISABLE KEYS */;
INSERT INTO `labels` VALUES (1,'X.CLS.KDK.25','XCLSKDK25',100,'25',1,1,5,5,'2022-08-14 16:33:08','2022-08-14 16:33:08');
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
INSERT INTO `menu_accesses` VALUES (1,'Supervisor','SUP','Kedatangan Bahan Baku,Transfer Produksi,Cracking','Aktif',1,1,'2022-08-14 16:28:58','2022-08-14 16:28:58'),(2,'Super Admin','SA','Kedatangan Bahan Baku,Transfer Produksi,Cracking','Aktif',1,1,'2022-08-14 16:28:58','2022-08-14 16:28:58'),(3,'Finance','FIN','Kedatangan Bahan Baku','Aktif',1,1,'2022-08-14 16:28:58','2022-08-14 16:28:58');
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
  `label_pre_crack` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pre_crack_barcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pre_crackings`
--

LOCK TABLES `pre_crackings` WRITE;
/*!40000 ALTER TABLE `pre_crackings` DISABLE KEYS */;
INSERT INTO `pre_crackings` VALUES (8,1,1,1,24.50,1.00,0.00,'X.CLS.KDK.25/1/1','XCLSKDK2511','0',5,5,'2022-08-14 18:11:31','2022-08-14 18:20:13'),(10,1,1,2,29.50,3.00,2.00,'X.CLS.KDK.25/1/0','XCLSKDK2520','0',5,5,'2022-08-14 18:21:23','2022-08-14 18:29:24');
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
INSERT INTO `production_details` VALUES (1,1,1,1,23.00,0.50,24.50,22.50,2.00,'1',5,5,'2022-08-14 16:41:45','2022-08-14 18:11:31'),(2,1,1,2,27.00,0.50,29.50,26.50,3.00,'1',5,5,'2022-08-14 16:41:58','2022-08-14 18:21:23'),(6,1,1,3,14.00,0.50,14.50,13.50,1.00,'0',5,5,'2022-08-14 18:10:35','2022-08-14 18:28:24');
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
INSERT INTO `productions` VALUES (1,'2022-08-14',1,1,3,5,5,'2022-08-14 16:40:07','2022-08-14 16:40:07');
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `raw_materials`
--

LOCK TABLES `raw_materials` WRITE;
/*!40000 ALTER TABLE `raw_materials` DISABLE KEYS */;
INSERT INTO `raw_materials` VALUES (1,1,'CLS','Cloves Stemps','Aktif',5,5,'2022-08-14 16:29:34','2022-08-14 16:29:34'),(2,2,'GL','Gula','Nonaktif',5,5,'2022-08-14 16:32:39','2022-08-14 16:32:43');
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
INSERT INTO `sack_weights` VALUES (1,0.50,'Aktif',5,5,'2022-08-14 16:29:42','2022-08-14 16:29:42');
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
  `id_user_line` bigint(20) NOT NULL,
  `id_supervisor` bigint(20) NOT NULL,
  `shift` bigint(20) NOT NULL,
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
INSERT INTO `suppliers` VALUES (1,'Kadek','KDK',1,'Aktif',5,5,'2022-08-14 16:29:26','2022-08-14 16:29:26');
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
INSERT INTO `users` VALUES (1,'Administrator',NULL,NULL,NULL,'Aktif','SA','administrator@gmail.com',NULL,'$2y$10$Psx5yaJ8vBWbZlrCmqIq2uKgX/U.eBdrhtABji.32nnEOkCwBmoki',NULL,NULL,NULL,1,1,NULL,'2022-08-14 16:28:57','2022-08-14 16:28:57'),(2,'Developer',NULL,NULL,NULL,'Aktif','SA','developer@gmail.com',NULL,'$2y$10$zbqH2npH91auPOcCSnwQ5.dRtIgaqipG4yjfiGYmHrtlkxMNI9xqe',NULL,NULL,NULL,2,2,NULL,'2022-08-14 16:28:57','2022-08-14 16:28:57'),(3,'Programmer',NULL,NULL,NULL,'Aktif','SA','programmer@gmail.com',NULL,'$2y$10$T86FW7f9KsIciSvbhSjjvuWFFrQQg5ryuVtP0pn82Zf9aY1za0ABK',NULL,NULL,NULL,3,3,NULL,'2022-08-14 16:28:57','2022-08-14 16:28:57'),(4,'User',NULL,NULL,NULL,'Nonaktif','FIN','user@gmail.com',NULL,'$2y$10$duKxRXARHv.8bSsr1Z78ZeMj.ppYIFU4QR9WGGvLbUZzqqVLgYiFe',NULL,NULL,NULL,4,4,NULL,'2022-08-14 16:28:57','2022-08-14 16:28:57'),(5,'Akbar Bintang Mahendra',NULL,NULL,NULL,'Aktif','SA','akbarbintangmahendra@gmail.com',NULL,'$2y$10$Hbmhp848YjADArZFlRD0YOBSQqavtZHE8W9UWJ0BBB29BIipvd8.u',NULL,NULL,NULL,5,5,'zGwuNQqlSDkw0NIt3ognFpiJAxcsskF90vaV0n5t3axBf8OTWV6lNysUg5Ka','2022-08-14 16:28:57','2022-08-14 16:28:57');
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

-- Dump completed on 2022-08-15  1:44:38
