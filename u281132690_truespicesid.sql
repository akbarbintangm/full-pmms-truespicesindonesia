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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `crackings`
--

LOCK TABLES `crackings` WRITE;
/*!40000 ALTER TABLE `crackings` DISABLE KEYS */;
INSERT INTO `crackings` VALUES (4,14,1,1,0.00,0.00,18.00,0.20,15.00,14.80,0.00,3.00,'0','0',1,5,5,'2022-08-28 08:54:40','2022-08-28 09:23:24'),(5,14,1,2,0.00,0.00,25.00,0.20,20.00,19.80,0.00,5.00,'0','0',1,5,5,'2022-08-28 08:54:42','2022-08-28 09:23:44'),(6,14,1,3,0.00,0.00,38.00,0.20,37.00,36.80,0.00,1.00,'0','0',1,5,5,'2022-08-28 08:54:44','2022-08-28 09:25:58'),(7,15,4,1,0.00,0.00,9.00,0.20,8.00,7.80,0.00,1.00,'0','0',1,5,5,'2022-08-29 15:09:52','2022-08-29 15:11:06'),(8,15,4,2,0.00,0.00,29.00,0.20,28.00,27.80,0.00,1.00,'0','0',1,5,5,'2022-08-29 15:10:03','2022-08-29 15:11:21');
/*!40000 ALTER TABLE `crackings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cuttings`
--

DROP TABLE IF EXISTS `cuttings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cuttings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cuttings`
--

LOCK TABLES `cuttings` WRITE;
/*!40000 ALTER TABLE `cuttings` DISABLE KEYS */;
/*!40000 ALTER TABLE `cuttings` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=247 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `histories`
--

LOCK TABLES `histories` WRITE;
/*!40000 ALTER TABLE `histories` DISABLE KEYS */;
INSERT INTO `histories` VALUES (1,'Register','Pendaftaran Akun berhasil','success','user-add',1,1,1,'2022-08-27 17:11:43','2022-08-27 17:11:43'),(2,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,1,1,'2022-08-27 17:11:43','2022-08-27 17:11:43'),(3,'Register','Pendaftaran Akun berhasil','success','user-add',1,2,2,'2022-08-27 17:11:44','2022-08-27 17:11:44'),(4,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,2,2,'2022-08-27 17:11:44','2022-08-27 17:11:44'),(5,'Register','Pendaftaran Akun berhasil','success','user-add',1,3,3,'2022-08-27 17:11:44','2022-08-27 17:11:44'),(6,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,3,3,'2022-08-27 17:11:44','2022-08-27 17:11:44'),(7,'Register','Pendaftaran Akun berhasil','success','user-add',1,4,4,'2022-08-27 17:11:44','2022-08-27 17:11:44'),(8,'Unconfirm User','Akun Anda belum diverifikasi','danger','user-remove',1,4,4,'2022-08-27 17:11:44','2022-08-27 17:11:44'),(9,'Register','Pendaftaran Akun berhasil','success','user-add',1,5,5,'2022-08-27 17:11:44','2022-08-27 17:11:44'),(10,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,5,5,'2022-08-27 17:11:44','2022-08-27 17:11:44'),(11,'Login','Login berhasil','success','user-check',1,5,5,'2022-08-28 05:03:05','2022-08-28 05:03:05'),(12,'Add Raw Materials','Tambah Bahan Baku: CLS - Cloves Stemps','success','plus',1,5,5,'2022-08-28 06:28:30','2022-08-28 06:28:30'),(13,'Add Sack Weight','Tambah Berat Sak - 0.2 Kg','success','plus',1,5,5,'2022-08-28 06:28:41','2022-08-28 06:28:41'),(14,'Add Supplier','Tambah Supplier: KDK - Kadek','success','plus',1,5,5,'2022-08-28 06:29:03','2022-08-28 06:29:03'),(15,'Add Label','Tambah Label Berhasil - X.CLS.KDK.1','success','pluss',1,5,5,'2022-08-28 06:29:15','2022-08-28 06:29:15'),(16,'Edit Label','Update Label Berhasil - X.CLS.KDK.12','warning','edit',1,5,5,'2022-08-28 06:48:28','2022-08-28 06:48:28'),(17,'Add Label','Tambah Label Berhasil - X.CLS.KDK.1','success','plus',1,5,5,'2022-08-28 06:55:00','2022-08-28 06:55:00'),(18,'Add Label','Tambah Label Berhasil - X.CLS.KDK.1000','success','plus',1,5,5,'2022-08-28 07:18:32','2022-08-28 07:18:32'),(19,'Edit Label','Update Label Berhasil - X.CLS.KDK.1','warning','edit',1,5,5,'2022-08-28 07:18:43','2022-08-28 07:18:43'),(20,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.12/1','success','plus',1,5,5,'2022-08-28 07:20:50','2022-08-28 07:20:50'),(21,'Update Detail Label','Update Detail Label - X.CLS.KDK.12/1','success','plus',1,5,5,'2022-08-28 07:34:22','2022-08-28 07:34:22'),(22,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.12/1','success','plus',1,5,5,'2022-08-28 07:34:27','2022-08-28 07:34:27'),(23,'Update Detail Label','Update Detail Label - X.CLS.KDK.12/1','success','plus',1,5,5,'2022-08-28 07:34:46','2022-08-28 07:34:46'),(24,'Delete Detail Label','Delete Detail Label - X.CLS.KDK.12','danger','trash',1,5,5,'2022-08-28 07:36:22','2022-08-28 07:36:22'),(25,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.12/1','success','plus',1,5,5,'2022-08-28 07:36:34','2022-08-28 07:36:34'),(26,'Update Detail Label','Update Detail Label - X.CLS.KDK.12','success','plus',1,5,5,'2022-08-28 07:36:48','2022-08-28 07:36:48'),(27,'Update Detail Label','Update Detail Label - X.CLS.KDK.12','success','plus',1,5,5,'2022-08-28 07:37:46','2022-08-28 07:37:46'),(28,'Update Detail Label','Update Detail Label - X.CLS.KDK.12','success','plus',1,5,5,'2022-08-28 07:38:01','2022-08-28 07:38:01'),(29,'Print Detail Label','Print Detail Label - X.CLS.KDK.12/1','success','plus',1,5,5,'2022-08-28 07:38:03','2022-08-28 07:38:03'),(30,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.12/2','success','plus',1,5,5,'2022-08-28 07:38:08','2022-08-28 07:38:08'),(31,'Update Detail Label','Update Detail Label - X.CLS.KDK.12','success','plus',1,5,5,'2022-08-28 07:38:24','2022-08-28 07:38:24'),(32,'Print Detail Label','Print Detail Label - X.CLS.KDK.12/2','success','plus',1,5,5,'2022-08-28 07:38:26','2022-08-28 07:38:26'),(33,'Update Detail Label','Update Detail Label - X.CLS.KDK.12/2','success','plus',1,5,5,'2022-08-28 07:40:57','2022-08-28 07:40:57'),(34,'Print Detail Label','Print Detail Label - X.CLS.KDK.12/2','success','plus',1,5,5,'2022-08-28 07:40:59','2022-08-28 07:40:59'),(35,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.12/3','success','plus',1,5,5,'2022-08-28 07:41:15','2022-08-28 07:41:15'),(36,'Update Detail Label','Update Detail Label - X.CLS.KDK.12/3','success','plus',1,5,5,'2022-08-28 07:41:19','2022-08-28 07:41:19'),(37,'Print Detail Label','Print Detail Label - X.CLS.KDK.12/3','success','plus',1,5,5,'2022-08-28 07:41:21','2022-08-28 07:41:21'),(38,'Update Detail Label','Update Detail Label - X.CLS.KDK.12/3','info','print-fill',1,5,5,'2022-08-28 07:42:07','2022-08-28 07:42:07'),(39,'Print Detail Label','Print Detail Label - X.CLS.KDK.12/3','success','plus',1,5,5,'2022-08-28 07:42:09','2022-08-28 07:42:09'),(40,'Update Detail Label','Update Detail Label - X.CLS.KDK.12/3','info','printer-fill',1,5,5,'2022-08-28 07:42:47','2022-08-28 07:42:47'),(41,'Print Detail Label','Print Detail Label - X.CLS.KDK.12/3','success','plus',1,5,5,'2022-08-28 07:42:49','2022-08-28 07:42:49'),(42,'Update Detail Label','Update Detail Label - X.CLS.KDK.12/3','warning','edit',1,5,5,'2022-08-28 07:44:19','2022-08-28 07:44:19'),(43,'Print Detail Label','Print Detail Label - X.CLS.KDK.12/3','info','printer-fill',1,5,5,'2022-08-28 07:44:21','2022-08-28 07:44:21'),(44,'Delete Detail Label','Hapus Detail Label - X.CLS.KDK.12/3','danger','trash',1,5,5,'2022-08-28 07:44:50','2022-08-28 07:44:50'),(45,'Delete Detail Label','Delete Detail Label - X.CLS.KDK.12','danger','trash',1,5,5,'2022-08-28 07:45:02','2022-08-28 07:45:02'),(46,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.12/1','success','plus',1,5,5,'2022-08-28 07:45:13','2022-08-28 07:45:13'),(47,'Update Detail Label','Update Detail Label - X.CLS.KDK.12/1','warning','edit',1,5,5,'2022-08-28 07:45:19','2022-08-28 07:45:19'),(48,'Print Detail Label','Print Detail Label - X.CLS.KDK.12/1','info','printer-fill',1,5,5,'2022-08-28 07:45:22','2022-08-28 07:45:22'),(49,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.12/2','success','plus',1,5,5,'2022-08-28 07:45:23','2022-08-28 07:45:23'),(50,'Update Detail Label','Update Detail Label - X.CLS.KDK.12/2','warning','edit',1,5,5,'2022-08-28 07:45:27','2022-08-28 07:45:27'),(51,'Print Detail Label','Print Detail Label - X.CLS.KDK.12/2','info','printer-fill',1,5,5,'2022-08-28 07:45:29','2022-08-28 07:45:29'),(52,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.12/3','success','plus',1,5,5,'2022-08-28 07:45:30','2022-08-28 07:45:30'),(53,'Update Detail Label','Update Detail Label - X.CLS.KDK.12/3','warning','edit',1,5,5,'2022-08-28 07:45:34','2022-08-28 07:45:34'),(54,'Print Detail Label','Print Detail Label - X.CLS.KDK.12/3','info','printer-fill',1,5,5,'2022-08-28 07:45:36','2022-08-28 07:45:36'),(55,'Print Detail Label','Print Detail Label X.CLS.KDK.12, No Karung: 1-2-3','success','plus',1,5,5,'2022-08-28 07:46:04','2022-08-28 07:46:04'),(56,'Print Detail Label','Print Detail Label X.CLS.KDK.12, No Karung: 1,2,3','success','plus',1,5,5,'2022-08-28 07:47:18','2022-08-28 07:47:18'),(57,'Print Detail Label','Print Detail Label X.CLS.KDK.12, No Karung: 1,2,3','info','printer-fill',1,5,5,'2022-08-28 07:47:44','2022-08-28 07:47:44'),(58,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',1,5,5,'2022-08-28 07:55:56','2022-08-28 07:55:56'),(59,'Update Transfer Production','Edit Transfer Produksi Berhasil','success','plus',1,5,5,'2022-08-28 07:56:10','2022-08-28 07:56:10'),(60,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-08-28','success','plus',1,5,5,'2022-08-28 07:56:13','2022-08-28 07:56:13'),(61,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',1,5,5,'2022-08-28 07:57:26','2022-08-28 07:57:26'),(62,'Update Transfer Production','Edit Transfer Produksi Berhasil','success','plus',1,5,5,'2022-08-28 07:57:51','2022-08-28 07:57:51'),(63,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',1,5,5,'2022-08-28 08:04:50','2022-08-28 08:04:50'),(64,'Update Transfer Production','Edit Transfer Produksi Berhasil','success','plus',1,5,5,'2022-08-28 08:04:57','2022-08-28 08:04:57'),(65,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-08-28','success','plus',1,5,5,'2022-08-28 08:05:11','2022-08-28 08:05:11'),(66,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-08-28','success','plus',1,5,5,'2022-08-28 08:06:04','2022-08-28 08:06:04'),(67,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',1,5,5,'2022-08-28 08:07:20','2022-08-28 08:07:20'),(68,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',1,5,5,'2022-08-28 08:07:33','2022-08-28 08:07:33'),(69,'Update Transfer Production','Edit Transfer Produksi Berhasil','success','plus',1,5,5,'2022-08-28 08:07:42','2022-08-28 08:07:42'),(70,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-08-28','success','plus',1,5,5,'2022-08-28 08:07:48','2022-08-28 08:07:48'),(71,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-08-28','success','plus',1,5,5,'2022-08-28 08:09:02','2022-08-28 08:09:02'),(72,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',1,5,5,'2022-08-28 08:09:08','2022-08-28 08:09:08'),(73,'Update Transfer Production','Edit Transfer Produksi Berhasil','success','plus',1,5,5,'2022-08-28 08:09:15','2022-08-28 08:09:15'),(74,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',1,5,5,'2022-08-28 08:13:32','2022-08-28 08:13:32'),(75,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-08-28','success','plus',1,5,5,'2022-08-28 08:13:52','2022-08-28 08:13:52'),(76,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-08-28','success','plus',1,5,5,'2022-08-28 08:13:56','2022-08-28 08:13:56'),(77,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',1,5,5,'2022-08-28 08:14:05','2022-08-28 08:14:05'),(78,'Add Transfer Production','Tambah Transfer Produksi. X.CLS.KDK.12 - 2022-08-28','success','plus',1,5,5,'2022-08-28 08:23:29','2022-08-28 08:23:29'),(79,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-08-28','danger','trash',1,5,5,'2022-08-28 08:24:08','2022-08-28 08:24:08'),(80,'Add Transfer Production','Tambah Transfer Produksi. X.CLS.KDK.1 - 2022-08-28','success','plus',1,5,5,'2022-08-28 08:24:19','2022-08-28 08:24:19'),(81,'Add Transfer Production','Tambah Transfer Produksi. X.CLS.KDK.1 - 2022-08-28','success','plus',1,5,5,'2022-08-28 08:24:34','2022-08-28 08:24:34'),(82,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-08-28','danger','trash',1,5,5,'2022-08-28 08:24:38','2022-08-28 08:24:38'),(83,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-08-28','danger','trash',1,5,5,'2022-08-28 08:24:42','2022-08-28 08:24:42'),(84,'Add Transfer Production','Tambah Transfer Produksi. X.CLS.KDK.12 - 2022-08-28','success','plus',1,5,5,'2022-08-28 08:24:54','2022-08-28 08:24:54'),(85,'Add Transfer Production','Tambah Transfer Produksi. X.CLS.KDK.12 - 2022-08-28','success','plus',1,5,5,'2022-08-28 08:25:02','2022-08-28 08:25:02'),(86,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-08-28','danger','trash',1,5,5,'2022-08-28 08:25:08','2022-08-28 08:25:08'),(87,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-08-28','danger','trash',1,5,5,'2022-08-28 08:25:12','2022-08-28 08:25:12'),(88,'Add Transfer Production','Tambah Transfer Produksi. X.CLS.KDK.12 - 2022-08-28','success','plus',1,5,5,'2022-08-28 08:25:55','2022-08-28 08:25:55'),(89,'Add Transfer Production','Tambah Transfer Produksi - X.CLS.KDK.12 - 1','success','plus',1,5,5,'2022-08-28 08:38:21','2022-08-28 08:38:21'),(90,'Update Label Detail','Update Label Detail - X.CLS.KDK.12 - 1','warning','edit',1,5,5,'2022-08-28 08:38:21','2022-08-28 08:38:21'),(91,'Add Transfer Production','Tambah Transfer Produksi - X.CLS.KDK.12 - 2','success','plus',1,5,5,'2022-08-28 08:39:04','2022-08-28 08:39:04'),(92,'Update Label Detail','Update Label Detail - X.CLS.KDK.12 - 2','warning','edit',1,5,5,'2022-08-28 08:39:04','2022-08-28 08:39:04'),(93,'Add Transfer Production','Tambah Transfer Produksi - X.CLS.KDK.12 - 3','success','plus',1,5,5,'2022-08-28 08:39:19','2022-08-28 08:39:19'),(94,'Update Label Detail','Update Label Detail - X.CLS.KDK.12 - 3','warning','edit',1,5,5,'2022-08-28 08:39:19','2022-08-28 08:39:19'),(95,'Save Transfer Production','Simpan Transfer Produksi - X.CLS.KDK.12 - 1','success','plus',1,5,5,'2022-08-28 08:39:49','2022-08-28 08:39:49'),(96,'Save Cracking','Simpan Cracking - X.CLS.KDK.12 - 1','success','plus',1,5,5,'2022-08-28 08:39:49','2022-08-28 08:39:49'),(97,'Update Transfer Production','Update Transfer Produksi - X.CLS.KDK.12 - 2','warning','edit',1,5,5,'2022-08-28 08:41:22','2022-08-28 08:41:22'),(98,'Save Cracking','Simpan Cracking - X.CLS.KDK.12 - 2','success','plus',1,5,5,'2022-08-28 08:41:22','2022-08-28 08:41:22'),(99,'Add Demand','Tambah Permintaan 3 karung pada X.CLS.KDK.12','success','plus',1,5,5,'2022-08-28 08:41:35','2022-08-28 08:41:35'),(100,'Update Transfer Production','Update Transfer Produksi - X.CLS.KDK.12 - 3','warning','edit',1,5,5,'2022-08-28 08:41:51','2022-08-28 08:41:51'),(101,'Save Cracking','Simpan Cracking - X.CLS.KDK.12 - 3','success','plus',1,5,5,'2022-08-28 08:41:51','2022-08-28 08:41:51'),(102,'Save Cracking','Simpan Cracking Berhasil - X.CLS.KDK.12 - 1','warning','edit',1,5,5,'2022-08-28 08:52:29','2022-08-28 08:52:29'),(103,'Save Cracking','Simpan Cracking Berhasil - X.CLS.KDK.12 - 2','warning','edit',1,5,5,'2022-08-28 08:52:46','2022-08-28 08:52:46'),(104,'Save Cracking','Simpan Cracking Berhasil - X.CLS.KDK.12 - 3','warning','edit',1,5,5,'2022-08-28 08:52:50','2022-08-28 08:52:50'),(105,'Delete Cracking','Delete Cracking - X.CLS.KDK.12 - 3','warning','trash',1,5,5,'2022-08-28 08:53:05','2022-08-28 08:53:05'),(106,'Update Production Detail Cracking','Update Detail Produksi - X.CLS.KDK.12 - 3','warning','edit',1,5,5,'2022-08-28 08:53:05','2022-08-28 08:53:05'),(107,'Delete Cracking','Delete Cracking - X.CLS.KDK.12 - 2','danger','trash',1,5,5,'2022-08-28 08:53:22','2022-08-28 08:53:22'),(108,'Update Production Detail Cracking','Update Detail Produksi - X.CLS.KDK.12 - 2','warning','edit',1,5,5,'2022-08-28 08:53:22','2022-08-28 08:53:22'),(109,'Delete Cracking','Delete Cracking - X.CLS.KDK.12 - 1','danger','trash',1,5,5,'2022-08-28 08:53:34','2022-08-28 08:53:34'),(110,'Update Production Detail Cracking','Update Detail Produksi - X.CLS.KDK.12 - 1','warning','edit',1,5,5,'2022-08-28 08:53:34','2022-08-28 08:53:34'),(111,'Update Transfer Production','Update Transfer Produksi - X.CLS.KDK.12 - 1','warning','edit',1,5,5,'2022-08-28 08:54:40','2022-08-28 08:54:40'),(112,'Save Cracking','Simpan Cracking - X.CLS.KDK.12 - 1','success','plus',1,5,5,'2022-08-28 08:54:40','2022-08-28 08:54:40'),(113,'Update Transfer Production','Update Transfer Produksi - X.CLS.KDK.12 - 2','warning','edit',1,5,5,'2022-08-28 08:54:42','2022-08-28 08:54:42'),(114,'Save Cracking','Simpan Cracking - X.CLS.KDK.12 - 2','success','plus',1,5,5,'2022-08-28 08:54:42','2022-08-28 08:54:42'),(115,'Update Transfer Production','Update Transfer Produksi - X.CLS.KDK.12 - 3','warning','edit',1,5,5,'2022-08-28 08:54:44','2022-08-28 08:54:44'),(116,'Save Cracking','Simpan Cracking - X.CLS.KDK.12 - 3','success','plus',1,5,5,'2022-08-28 08:54:44','2022-08-28 08:54:44'),(117,'Save Cracking','Simpan Cracking Berhasil - X.CLS.KDK.12 - 1','warning','edit',1,5,5,'2022-08-28 08:54:58','2022-08-28 08:54:58'),(118,'Save Cracking','Simpan Cracking Berhasil - X.CLS.KDK.12 - 2','warning','edit',1,5,5,'2022-08-28 08:55:07','2022-08-28 08:55:07'),(119,'Save Cracking','Simpan Cracking Berhasil - X.CLS.KDK.12 - 3','warning','edit',1,5,5,'2022-08-28 08:55:13','2022-08-28 08:55:13'),(120,'Add Share Line','Tambah Share Line - X.CLS.KDK.12','success','plus',1,5,5,'2022-08-28 09:03:15','2022-08-28 09:03:15'),(121,'Update Share Line','Update Share Line - X.CLS.KDK.12','success','check',1,5,5,'2022-08-28 09:04:13','2022-08-28 09:04:13'),(122,'Update Share Line','Update Share Line - X.CLS.KDK.12','warning','edit',1,5,5,'2022-08-28 09:05:04','2022-08-28 09:05:04'),(123,'Update Share Line','Update Share Line - X.CLS.KDK.12','warning','edit',1,5,5,'2022-08-28 09:09:59','2022-08-28 09:09:59'),(124,'Update Share Line','Update Share Line - X.CLS.KDK.12','warning','edit',1,5,5,'2022-08-28 09:10:50','2022-08-28 09:10:50'),(125,'Update Share Line','Update Share Line - X.CLS.KDK.12','warning','edit',1,5,5,'2022-08-28 09:11:08','2022-08-28 09:11:08'),(126,'Delete Share Line','Hapus Share Line Berhasil - Line B, Label X.CLS.KDK.12','danger','trash',1,5,5,'2022-08-28 09:11:26','2022-08-28 09:11:26'),(127,'Add Share Line','Tambah Share Line - X.CLS.KDK.12','success','plus',1,5,5,'2022-08-28 09:12:07','2022-08-28 09:12:07'),(128,'Add Sorting Finish','Tambah Sortir Finish - X.CLS.KDK.12 - 1','success','plus',1,5,5,'2022-08-28 09:22:16','2022-08-28 09:22:16'),(129,'Update Cracking','Update Cracking - X.CLS.KDK.12 - 1','warning','edit',1,5,5,'2022-08-28 09:22:16','2022-08-28 09:22:16'),(130,'Add Sorting Finish','Tambah Sortir Finish - X.CLS.KDK.12 - 3','success','plus',1,5,5,'2022-08-28 09:22:46','2022-08-28 09:22:46'),(131,'Update Cracking','Update Cracking - X.CLS.KDK.12 - 3','warning','edit',1,5,5,'2022-08-28 09:22:46','2022-08-28 09:22:46'),(132,'Add Sorting Finish','Tambah Sortir Finish - X.CLS.KDK.12 - 2','success','plus',1,5,5,'2022-08-28 09:22:56','2022-08-28 09:22:56'),(133,'Update Cracking','Update Cracking - X.CLS.KDK.12 - 2','warning','edit',1,5,5,'2022-08-28 09:22:56','2022-08-28 09:22:56'),(134,'Add Sorting Finish','Tambah Sortir Finish - X.CLS.KDK.12 - 1','success','plus',1,5,5,'2022-08-28 09:23:24','2022-08-28 09:23:24'),(135,'Update Cracking','Update Cracking - X.CLS.KDK.12 - 1','warning','edit',1,5,5,'2022-08-28 09:23:24','2022-08-28 09:23:24'),(136,'Add Sorting Finish','Tambah Sortir Finish - X.CLS.KDK.12 - 2','success','plus',1,5,5,'2022-08-28 09:23:44','2022-08-28 09:23:44'),(137,'Update Cracking','Update Cracking - X.CLS.KDK.12 - 2','warning','edit',1,5,5,'2022-08-28 09:23:44','2022-08-28 09:23:44'),(138,'Add Sorting Finish','Tambah Sortir Finish - X.CLS.KDK.12 - 3','success','plus',1,5,5,'2022-08-28 09:23:57','2022-08-28 09:23:57'),(139,'Update Cracking','Update Cracking - X.CLS.KDK.12 - 3','warning','edit',1,5,5,'2022-08-28 09:23:57','2022-08-28 09:23:57'),(140,'Delete Sortir','Delete Sortir - X.CLS.KDK.12 - 6','danger','trash',1,5,5,'2022-08-28 09:24:01','2022-08-28 09:24:01'),(141,'Update Cracking','Update Cracking - X.CLS.KDK.12 - 2','warning','edit',1,5,5,'2022-08-28 09:24:11','2022-08-28 09:24:11'),(142,'Delete Sortir','Delete Sortir - X.CLS.KDK.12 - 2','danger','trash',1,5,5,'2022-08-28 09:24:11','2022-08-28 09:24:11'),(143,'Add Sorting Finish','Tambah Sortir Finish - X.CLS.KDK.12 - 3','success','plus',1,5,5,'2022-08-28 09:25:15','2022-08-28 09:25:15'),(144,'Update Cracking','Update Cracking - X.CLS.KDK.12 - 3','warning','edit',1,5,5,'2022-08-28 09:25:15','2022-08-28 09:25:15'),(145,'Update Cracking','Update Cracking - X.CLS.KDK.12 - 3','warning','edit',1,5,5,'2022-08-28 09:25:20','2022-08-28 09:25:20'),(146,'Delete Sortir','Delete Sortir - X.CLS.KDK.12 - 3','danger','trash',1,5,5,'2022-08-28 09:25:20','2022-08-28 09:25:20'),(147,'Add Sorting Finish','Tambah Sortir Finish - X.CLS.KDK.12 - 3','success','plus',1,5,5,'2022-08-28 09:25:27','2022-08-28 09:25:27'),(148,'Update Cracking','Update Cracking - X.CLS.KDK.12 - 3','warning','edit',1,5,5,'2022-08-28 09:25:27','2022-08-28 09:25:27'),(149,'Update Cracking','Update Cracking - X.CLS.KDK.12 - 3','warning','edit',1,5,5,'2022-08-28 09:25:30','2022-08-28 09:25:30'),(150,'Delete Sortir','Delete Sortir - X.CLS.KDK.12 - 3','danger','trash',1,5,5,'2022-08-28 09:25:30','2022-08-28 09:25:30'),(151,'Add Sorting Finish','Tambah Sortir Finish - X.CLS.KDK.12 - 3','success','plus',1,5,5,'2022-08-28 09:25:53','2022-08-28 09:25:53'),(152,'Update Cracking','Update Cracking - X.CLS.KDK.12 - 3','warning','edit',1,5,5,'2022-08-28 09:25:53','2022-08-28 09:25:53'),(153,'Add Sorting Finish','Tambah Sortir Finish - X.CLS.KDK.12 - 3','success','plus',1,5,5,'2022-08-28 09:25:58','2022-08-28 09:25:58'),(154,'Update Cracking','Update Cracking - X.CLS.KDK.12 - 3','warning','edit',1,5,5,'2022-08-28 09:25:58','2022-08-28 09:25:58'),(155,'Save Sorting Finish','Simpan Sorting Finish Berhasil - X.CLS.KDK.12 - 1','warning','edit',1,5,5,'2022-08-28 09:26:20','2022-08-28 09:26:20'),(156,'Save Ultraviolet Finish','Simpan Ultraviolet Finish Berhasil - X.CLS.KDK.12 - 1','success','plus',1,5,5,'2022-08-28 09:26:20','2022-08-28 09:26:20'),(157,'Save Sorting Finish','Simpan Sorting Finish Berhasil - X.CLS.KDK.12 - 2','warning','edit',1,5,5,'2022-08-28 09:26:51','2022-08-28 09:26:51'),(158,'Save Ultraviolet Finish','Simpan Ultraviolet Finish Berhasil - X.CLS.KDK.12 - 2','success','plus',1,5,5,'2022-08-28 09:26:51','2022-08-28 09:26:51'),(159,'Save Sorting Finish','Simpan Sorting Finish Berhasil - X.CLS.KDK.12 - 3','warning','edit',1,5,5,'2022-08-28 09:27:07','2022-08-28 09:27:07'),(160,'Save Ultraviolet Finish','Simpan Ultraviolet Finish Berhasil - X.CLS.KDK.12 - 3','success','plus',1,5,5,'2022-08-28 09:27:07','2022-08-28 09:27:07'),(161,'Save  Reject','Simpan  Reject Berhasil - X.CLS.KDK.12 - 1','warning','edit',1,5,5,'2022-08-28 09:27:19','2022-08-28 09:27:19'),(162,'Save Ultraviolet Reject','Simpan Ultraviolet Reject Berhasil - X.CLS.KDK.12 - 1','success','plus',1,5,5,'2022-08-28 09:27:19','2022-08-28 09:27:19'),(163,'Save  Reject','Simpan  Reject Berhasil - X.CLS.KDK.12 - 2','warning','edit',1,5,5,'2022-08-28 09:27:25','2022-08-28 09:27:25'),(164,'Save Ultraviolet Reject','Simpan Ultraviolet Reject Berhasil - X.CLS.KDK.12 - 2','success','plus',1,5,5,'2022-08-28 09:27:25','2022-08-28 09:27:25'),(165,'Save  Reject','Simpan  Reject Berhasil - X.CLS.KDK.12 - 3','warning','edit',1,5,5,'2022-08-28 09:27:31','2022-08-28 09:27:31'),(166,'Save Ultraviolet Reject','Simpan Ultraviolet Reject Berhasil - X.CLS.KDK.12 - 3','success','plus',1,5,5,'2022-08-28 09:27:31','2022-08-28 09:27:31'),(167,'Update Ultraviolet','Update Ultraviolet - X.CLS.KDK.12 - 1','warning','edit',1,5,5,'2022-08-28 09:35:46','2022-08-28 09:35:46'),(168,'Update Ultraviolet','Update Ultraviolet - Y.CLS.KDK.12/280822/AI.1/1','warning','edit',1,5,5,'2022-08-28 09:35:46','2022-08-28 09:35:46'),(169,'Update Ultraviolet','Update Ultraviolet - X.CLS.KDK.12 - 2','warning','edit',1,5,5,'2022-08-28 09:35:56','2022-08-28 09:35:56'),(170,'Update Ultraviolet','Update Ultraviolet - Y.CLS.KDK.12/280822/AI.1/2','warning','edit',1,5,5,'2022-08-28 09:35:56','2022-08-28 09:35:56'),(171,'Update Ultraviolet','Update Ultraviolet - X.CLS.KDK.12 - 3','warning','edit',1,5,5,'2022-08-28 09:36:07','2022-08-28 09:36:07'),(172,'Update Ultraviolet','Update Ultraviolet - Y.CLS.KDK.12/280822/AI.1/3','warning','edit',1,5,5,'2022-08-28 09:36:07','2022-08-28 09:36:07'),(173,'Print Finish Ultraviolet','Print Finish Ultraviolet - Label X.CLS.KDK.12, No Karung 1','info','printer-fill',1,5,5,'2022-08-28 09:36:14','2022-08-28 09:36:14'),(174,'Print Finish Ultraviolet','Print Finish Ultraviolet - Label X.CLS.KDK.12, No Karung 1-2-3','info','printer-fill',1,5,5,'2022-08-28 09:36:34','2022-08-28 09:36:34'),(175,'Update Ultraviolet','Update Ultraviolet - X.CLS.KDK.12 - 3','warning','edit',1,5,5,'2022-08-28 09:37:35','2022-08-28 09:37:35'),(176,'Update Ultraviolet','Update Ultraviolet - Z.CLS.KDK.12/280822/AI.1/3','warning','edit',1,5,5,'2022-08-28 09:37:35','2022-08-28 09:37:35'),(177,'Update Ultraviolet','Update Ultraviolet - X.CLS.KDK.12 - 1','warning','edit',1,5,5,'2022-08-28 09:37:43','2022-08-28 09:37:43'),(178,'Update Ultraviolet','Update Ultraviolet - Z.CLS.KDK.12/280822/AI.1/1','warning','edit',1,5,5,'2022-08-28 09:37:43','2022-08-28 09:37:43'),(179,'Update Ultraviolet','Update Ultraviolet - X.CLS.KDK.12 - 2','warning','edit',1,5,5,'2022-08-28 09:37:47','2022-08-28 09:37:47'),(180,'Update Ultraviolet','Update Ultraviolet - Z.CLS.KDK.12/280822/AI.1/2','warning','edit',1,5,5,'2022-08-28 09:37:47','2022-08-28 09:37:47'),(181,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.CLS.KDK.12, No Karung 1-2-3','info','printer-fill',1,5,5,'2022-08-28 09:38:00','2022-08-28 09:38:00'),(182,'Add User','Tambah User suryaintianekapangan01@gmail.com','success','plus',1,5,5,'2022-08-29 07:09:17','2022-08-29 07:09:17'),(184,'Delete User','Hapus User suryaintianekapangan01@gmail.com','danger','user-cross',1,5,5,'2022-08-29 07:09:26','2022-08-29 07:09:26'),(185,'Add Raw Materials','Tambah Bahan Baku: GL - Gula','success','plus',1,5,5,'2022-08-29 07:15:12','2022-08-29 07:15:12'),(186,'Add Label','Tambah Label Berhasil - X.GL.KDK.1','success','plus',1,5,5,'2022-08-29 12:17:29','2022-08-29 12:17:29'),(187,'Add Detail Label','Tambah Detail Label - X.GL.KDK.1/1','success','plus',1,5,5,'2022-08-29 12:25:44','2022-08-29 12:25:44'),(188,'Update Detail Label','Update Detail Label - X.GL.KDK.1/1','warning','edit',1,5,5,'2022-08-29 12:25:49','2022-08-29 12:25:49'),(189,'Print Detail Label','Print Detail Label - X.GL.KDK.1/1','info','printer-fill',1,5,5,'2022-08-29 12:25:51','2022-08-29 12:25:51'),(190,'Add Detail Label','Tambah Detail Label - X.GL.KDK.1/2','success','plus',1,5,5,'2022-08-29 12:25:52','2022-08-29 12:25:52'),(191,'Update Detail Label','Update Detail Label - X.GL.KDK.1/2','warning','edit',1,5,5,'2022-08-29 12:25:57','2022-08-29 12:25:57'),(192,'Print Detail Label','Print Detail Label - X.GL.KDK.1/2','info','printer-fill',1,5,5,'2022-08-29 12:25:59','2022-08-29 12:25:59'),(193,'Delete Label','Hapus Label X.CLS.KDK.1','danger','trash',1,5,5,'2022-08-29 12:37:17','2022-08-29 12:37:17'),(194,'Add Transfer Production','Tambah Transfer Produksi. X.GL.KDK.1 - 2022-08-29','success','plus',1,5,5,'2022-08-29 15:09:19','2022-08-29 15:09:19'),(195,'Add Transfer Production','Tambah Transfer Produksi - X.GL.KDK.1 - 1','success','plus',1,5,5,'2022-08-29 15:09:36','2022-08-29 15:09:36'),(196,'Update Label Detail','Update Label Detail - X.GL.KDK.1 - 1','warning','edit',1,5,5,'2022-08-29 15:09:36','2022-08-29 15:09:36'),(197,'Add Transfer Production','Tambah Transfer Produksi - X.GL.KDK.1 - 2','success','plus',1,5,5,'2022-08-29 15:09:42','2022-08-29 15:09:42'),(198,'Update Label Detail','Update Label Detail - X.GL.KDK.1 - 2','warning','edit',1,5,5,'2022-08-29 15:09:42','2022-08-29 15:09:42'),(199,'Update Transfer Production','Update Transfer Produksi - X.GL.KDK.1 - 1','warning','edit',1,5,5,'2022-08-29 15:09:52','2022-08-29 15:09:52'),(200,'Save Cracking','Simpan Cracking - X.GL.KDK.1 - 1','success','plus',1,5,5,'2022-08-29 15:09:52','2022-08-29 15:09:52'),(201,'Update Transfer Production','Update Transfer Produksi - X.GL.KDK.1 - 2','warning','edit',1,5,5,'2022-08-29 15:10:03','2022-08-29 15:10:03'),(202,'Save Cracking','Simpan Cracking - X.GL.KDK.1 - 2','success','plus',1,5,5,'2022-08-29 15:10:03','2022-08-29 15:10:03'),(203,'Save Cracking','Simpan Cracking Berhasil - X.GL.KDK.1 - 2','warning','edit',1,5,5,'2022-08-29 15:10:18','2022-08-29 15:10:18'),(204,'Save Cracking','Simpan Cracking Berhasil - X.GL.KDK.1 - 1','warning','edit',1,5,5,'2022-08-29 15:10:21','2022-08-29 15:10:21'),(205,'Add Share Line','Tambah Share Line - X.GL.KDK.1','success','plus',1,5,5,'2022-08-29 15:10:43','2022-08-29 15:10:43'),(206,'Add Sorting Finish','Tambah Sortir Finish - X.GL.KDK.1 - 2','success','plus',1,5,5,'2022-08-29 15:10:52','2022-08-29 15:10:52'),(207,'Update Cracking','Update Cracking - X.GL.KDK.1 - 2','warning','edit',1,5,5,'2022-08-29 15:10:52','2022-08-29 15:10:52'),(208,'Add Sorting Finish','Tambah Sortir Finish - X.GL.KDK.1 - 1','success','plus',1,5,5,'2022-08-29 15:11:01','2022-08-29 15:11:01'),(209,'Update Cracking','Update Cracking - X.GL.KDK.1 - 1','warning','edit',1,5,5,'2022-08-29 15:11:01','2022-08-29 15:11:01'),(210,'Add Sorting Finish','Tambah Sortir Finish - X.GL.KDK.1 - 1','success','plus',1,5,5,'2022-08-29 15:11:06','2022-08-29 15:11:06'),(211,'Update Cracking','Update Cracking - X.GL.KDK.1 - 1','warning','edit',1,5,5,'2022-08-29 15:11:06','2022-08-29 15:11:06'),(212,'Add Sorting Finish','Tambah Sortir Finish - X.GL.KDK.1 - 2','success','plus',1,5,5,'2022-08-29 15:11:21','2022-08-29 15:11:21'),(213,'Update Cracking','Update Cracking - X.GL.KDK.1 - 2','warning','edit',1,5,5,'2022-08-29 15:11:21','2022-08-29 15:11:21'),(214,'Save Sorting Finish','Simpan Sorting Finish Berhasil - X.GL.KDK.1 - 1','warning','edit',1,5,5,'2022-08-29 15:11:40','2022-08-29 15:11:40'),(215,'Save Ultraviolet Finish','Simpan Ultraviolet Finish Berhasil - X.GL.KDK.1 - 1','success','plus',1,5,5,'2022-08-29 15:11:40','2022-08-29 15:11:40'),(216,'Save Sorting Finish','Simpan Sorting Finish Berhasil - X.GL.KDK.1 - 2','warning','edit',1,5,5,'2022-08-29 15:11:48','2022-08-29 15:11:48'),(217,'Save Ultraviolet Finish','Simpan Ultraviolet Finish Berhasil - X.GL.KDK.1 - 2','success','plus',1,5,5,'2022-08-29 15:11:48','2022-08-29 15:11:48'),(218,'Save  Reject','Simpan  Reject Berhasil - X.GL.KDK.1 - 1','warning','edit',1,5,5,'2022-08-29 15:12:03','2022-08-29 15:12:03'),(219,'Save Ultraviolet Reject','Simpan Ultraviolet Reject Berhasil - X.GL.KDK.1 - 1','success','plus',1,5,5,'2022-08-29 15:12:03','2022-08-29 15:12:03'),(220,'Save  Reject','Simpan  Reject Berhasil - X.GL.KDK.1 - 2','warning','edit',1,5,5,'2022-08-29 15:12:10','2022-08-29 15:12:10'),(221,'Save Ultraviolet Reject','Simpan Ultraviolet Reject Berhasil - X.GL.KDK.1 - 2','success','plus',1,5,5,'2022-08-29 15:12:10','2022-08-29 15:12:10'),(222,'Print Finish Ultraviolet','Print Finish Ultraviolet - Label X.CLS.KDK.12, No Karung 1-2-3','info','printer-fill',1,5,5,'2022-08-29 16:24:19','2022-08-29 16:24:19'),(223,'Print Finish Ultraviolet','Print Finish Ultraviolet - Label X.CLS.KDK.12, No Karung 1-2','info','printer-fill',1,5,5,'2022-08-29 16:28:19','2022-08-29 16:28:19'),(224,'Print Finish Ultraviolet','Print Finish Ultraviolet - Label X.GL.KDK.1, No Karung 1-2','info','printer-fill',1,5,5,'2022-08-29 16:28:19','2022-08-29 16:28:19'),(225,'Print Finish Ultraviolet','Print Finish Ultraviolet - Label X.GL.KDK.1, No Karung 1-2','info','printer-fill',1,5,5,'2022-08-29 16:29:29','2022-08-29 16:29:29'),(226,'Print Finish Ultraviolet','Print Finish Ultraviolet - Label X.CLS.KDK.12, No Karung 1-2','info','printer-fill',1,5,5,'2022-08-29 16:29:29','2022-08-29 16:29:29'),(227,'Print Finish Ultraviolet','Print Finish Ultraviolet - Label X.CLS.KDK.12, No Karung 1-2-3','info','printer-fill',1,5,5,'2022-08-29 16:30:12','2022-08-29 16:30:12'),(228,'Print Finish Ultraviolet','Print Finish Ultraviolet - Label X.GL.KDK.1, No Karung 1-2-3','info','printer-fill',1,5,5,'2022-08-29 16:30:12','2022-08-29 16:30:12'),(229,'Print Finish Ultraviolet','Print Finish Ultraviolet - Label X.GL.KDK.1, No Karung 1-2-3','info','printer-fill',1,5,5,'2022-08-29 16:30:18','2022-08-29 16:30:18'),(230,'Print Finish Ultraviolet','Print Finish Ultraviolet - Label X.CLS.KDK.12, No Karung 1-2-3','info','printer-fill',1,5,5,'2022-08-29 16:30:18','2022-08-29 16:30:18'),(231,'Print Finish Ultraviolet','Print Finish Ultraviolet - Label X.GL.KDK.1, No Karung 1-2-3','info','printer-fill',1,5,5,'2022-08-29 16:30:28','2022-08-29 16:30:28'),(232,'Print Finish Ultraviolet','Print Finish Ultraviolet - Label X.CLS.KDK.12, No Karung 1-2-3','info','printer-fill',1,5,5,'2022-08-29 16:30:28','2022-08-29 16:30:28'),(233,'Print Finish Ultraviolet','Print Finish Ultraviolet - Label X.CLS.KDK.12, No Karung 1-2','info','printer-fill',1,5,5,'2022-08-29 16:30:51','2022-08-29 16:30:51'),(234,'Print Finish Ultraviolet','Print Finish Ultraviolet - Label X.GL.KDK.1, No Karung 1-2','info','printer-fill',1,5,5,'2022-08-29 16:30:52','2022-08-29 16:30:52'),(235,'Print Finish Ultraviolet','Print Finish Ultraviolet - Label X.CLS.KDK.12, No Karung 1-2','info','printer-fill',1,5,5,'2022-08-29 16:30:52','2022-08-29 16:30:52'),(236,'Print Finish Ultraviolet','Print Finish Ultraviolet - Label X.GL.KDK.1, No Karung 1-2','info','printer-fill',1,5,5,'2022-08-29 16:30:53','2022-08-29 16:30:53'),(237,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.GL.KDK.1, No Karung 1-2','info','printer-fill',1,5,5,'2022-08-29 16:34:19','2022-08-29 16:34:19'),(238,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.GL.KDK.1, No Karung 1-2','info','printer-fill',1,5,5,'2022-08-29 16:34:37','2022-08-29 16:34:37'),(239,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.GL.KDK.1, No Karung 1-2','info','printer-fill',1,5,5,'2022-08-29 16:34:45','2022-08-29 16:34:45'),(240,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.GL.KDK.1, No Karung 1-2','info','printer-fill',1,5,5,'2022-08-29 16:36:53','2022-08-29 16:36:53'),(241,'Print Finish Ultraviolet','Print Finish Ultraviolet - Label X.CLS.KDK.12, No Karung 1-2','info','printer-fill',1,5,5,'2022-08-29 16:38:17','2022-08-29 16:38:17'),(242,'Print Finish Ultraviolet','Print Finish Ultraviolet - Label X.GL.KDK.1, No Karung 1-2','info','printer-fill',1,5,5,'2022-08-29 16:38:17','2022-08-29 16:38:17'),(243,'Print Finish Ultraviolet','Print Finish Ultraviolet - Label X.GL.KDK.1, No Karung 1-2','info','printer-fill',1,5,5,'2022-08-29 16:38:33','2022-08-29 16:38:33'),(244,'Print Finish Ultraviolet','Print Finish Ultraviolet - Label X.GL.KDK.1, No Karung 1-2','info','printer-fill',1,5,5,'2022-08-29 16:40:07','2022-08-29 16:40:07'),(245,'Print Finish Ultraviolet','Print Finish Ultraviolet - Label X.CLS.KDK.12, No Karung 1-2','info','printer-fill',1,5,5,'2022-08-29 16:40:35','2022-08-29 16:40:35'),(246,'Logout','Logout berhasil','success','user-remove',1,5,5,'2022-08-29 16:55:12','2022-08-29 16:55:12');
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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `label_details`
--

LOCK TABLES `label_details` WRITE;
/*!40000 ALTER TABLE `label_details` DISABLE KEYS */;
INSERT INTO `label_details` VALUES (6,1,1,20.00,0.20,19.80,'X.CLS.KDK.12/1','XCLSKDK121',1,5,5,'2022-08-29 12:25:44','2022-08-29 12:25:44'),(7,1,2,30.00,0.20,29.80,'X.CLS.KDK.12/2','XCLSKDK122',1,5,5,'2022-08-29 12:25:44','2022-08-29 12:25:44'),(8,1,3,40.00,0.20,39.80,'X.CLS.KDK.12/3','XCLSKDK123',1,5,5,'2022-08-29 12:25:44','2022-08-29 12:25:44'),(9,4,1,10.00,0.20,9.80,'X.GL.KDK.1/1','XGLKDK11',1,5,5,'2022-08-29 12:25:44','2022-08-29 12:25:44'),(10,4,2,30.00,0.20,29.80,'X.GL.KDK.1/2','XGLKDK12',1,5,5,'2022-08-29 12:25:44','2022-08-29 12:25:44');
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `labels`
--

LOCK TABLES `labels` WRITE;
/*!40000 ALTER TABLE `labels` DISABLE KEYS */;
INSERT INTO `labels` VALUES (1,'X.CLS.KDK.12','XCLSKDK12',50,'12',1,1,1,5,5,'2022-08-29 15:10:43','2022-08-29 15:10:43'),(2,'X.CLS.KDK.1','XCLSKDK1',100,'1',1,1,1,5,5,'2022-08-29 15:10:43','2022-08-29 15:10:43'),(4,'X.GL.KDK.1','XGLKDK1',100,'1',2,1,1,5,5,'2022-08-29 15:10:43','2022-08-29 15:10:43');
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
INSERT INTO `menu_accesses` VALUES (1,'Supervisor','SUP','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2022-08-27 17:11:43','2022-08-27 17:11:43'),(2,'Super Admin','SA','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2022-08-27 17:11:43','2022-08-27 17:11:43'),(3,'Finance','FIN','Kedatangan Bahan Baku',1,1,1,'2022-08-27 17:11:43','2022-08-27 17:11:43');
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
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_resets_table',1),(3,'2014_10_12_200000_add_two_factor_columns_to_users_table',1),(4,'2019_08_19_000000_create_failed_jobs_table',1),(5,'2019_12_14_000001_create_personal_access_tokens_table',1),(6,'2022_03_30_122740_create_activity_log_table',1),(7,'2022_03_30_122741_add_event_column_to_activity_log_table',1),(8,'2022_03_30_122742_add_batch_uuid_column_to_activity_log_table',1),(9,'2022_07_17_161027_create_labels_table',1),(10,'2022_07_17_161046_create_label_details_table',1),(11,'2022_07_17_161305_create_websites_table',1),(12,'2022_07_17_161312_create_raw_materials_table',1),(13,'2022_07_17_161321_create_productions_table',1),(14,'2022_07_17_161353_create_transactions_table',1),(15,'2022_07_17_161412_create_suppliers_table',1),(16,'2022_07_17_161449_create_reports_table',1),(17,'2022_07_17_161507_create_crackings_table',1),(18,'2022_07_17_161536_create_histories_table',1),(19,'2022_07_17_161543_create_menu_accesses_table',1),(20,'2022_07_22_003213_create_production_details_table',1),(21,'2022_08_09_223450_create_sack_weights_table',1),(22,'2022_08_12_220044_create_pre_crackings_table',1),(23,'2022_08_12_220136_create_share_lines_table',1),(24,'2022_08_19_182812_create_sortings_table',1),(25,'2022_08_19_182904_create_cuttings_table',1),(26,'2022_08_19_183026_create_work_in_progress_table',1),(27,'2022_08_19_183108_create_rapid_tests_table',1),(28,'2022_08_19_183333_create_ultraviolets_table',1);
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pre_crackings`
--

LOCK TABLES `pre_crackings` WRITE;
/*!40000 ALTER TABLE `pre_crackings` DISABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `production_details`
--

LOCK TABLES `production_details` WRITE;
/*!40000 ALTER TABLE `production_details` DISABLE KEYS */;
INSERT INTO `production_details` VALUES (1,14,1,1,18.00,0.20,19.80,17.80,2.00,1,5,5,'2022-08-28 08:38:21','2022-08-28 08:54:40'),(2,14,1,2,25.00,0.20,29.80,24.80,5.00,1,5,5,'2022-08-28 08:39:04','2022-08-28 08:54:42'),(3,14,1,3,38.00,0.20,39.80,37.80,2.00,1,5,5,'2022-08-28 08:39:19','2022-08-28 08:54:44'),(4,15,4,1,9.00,0.20,9.80,8.80,1.00,1,5,5,'2022-08-29 15:09:35','2022-08-29 15:09:52'),(5,15,4,2,29.00,0.20,29.80,28.80,1.00,1,5,5,'2022-08-29 15:09:42','2022-08-29 15:10:03');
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
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `productions`
--

LOCK TABLES `productions` WRITE;
/*!40000 ALTER TABLE `productions` DISABLE KEYS */;
INSERT INTO `productions` VALUES (14,'2022-08-28',1,1,9,1,5,5,'2022-08-29 15:10:43','2022-08-29 15:10:43'),(15,'2022-08-29',4,2,2,1,5,5,'2022-08-29 15:09:19','2022-08-29 15:09:19');
/*!40000 ALTER TABLE `productions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rapid_tests`
--

DROP TABLE IF EXISTS `rapid_tests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rapid_tests` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rapid_tests`
--

LOCK TABLES `rapid_tests` WRITE;
/*!40000 ALTER TABLE `rapid_tests` DISABLE KEYS */;
/*!40000 ALTER TABLE `rapid_tests` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `raw_materials`
--

LOCK TABLES `raw_materials` WRITE;
/*!40000 ALTER TABLE `raw_materials` DISABLE KEYS */;
INSERT INTO `raw_materials` VALUES (1,1,'CLS','Cloves Stemps',1,5,5,'2022-08-28 06:28:30','2022-08-28 06:28:30'),(2,2,'GL','Gula',1,5,5,'2022-08-29 07:15:12','2022-08-29 07:15:12');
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
INSERT INTO `sack_weights` VALUES (1,0.20,1,5,5,'2022-08-28 06:28:41','2022-08-28 06:28:41');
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `share_lines`
--

LOCK TABLES `share_lines` WRITE;
/*!40000 ALTER TABLE `share_lines` DISABLE KEYS */;
INSERT INTO `share_lines` VALUES (2,14,1,'A',1,'1',5,1,1,5,5,'2022-08-29 15:10:43','2022-08-29 15:10:43'),(3,15,4,'B',1,'2,5',3,1,1,5,5,'2022-08-29 15:10:43','2022-08-29 15:10:43');
/*!40000 ALTER TABLE `share_lines` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sortings`
--

DROP TABLE IF EXISTS `sortings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sortings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_production` bigint(20) NOT NULL,
  `id_label` bigint(20) NOT NULL,
  `id_share_line` bigint(20) NOT NULL,
  `no_bagian` bigint(20) NOT NULL,
  `berat_bruto_sorting` double(10,2) NOT NULL,
  `berat_keranjang_sorting` double(10,2) NOT NULL,
  `berat_netto_sorting` double(10,2) NOT NULL,
  `susut_sorting` double(10,2) DEFAULT NULL,
  `status_sorting` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sortings`
--

LOCK TABLES `sortings` WRITE;
/*!40000 ALTER TABLE `sortings` DISABLE KEYS */;
INSERT INTO `sortings` VALUES (1,14,1,2,1,12.00,1.00,11.00,2.80,1,1,5,5,'2022-08-28 09:22:16','2022-08-28 09:27:19'),(3,14,1,2,2,17.00,1.00,16.00,2.80,1,1,5,5,'2022-08-28 09:22:56','2022-08-28 09:27:25'),(4,14,1,2,1,2.00,1.00,1.00,2.80,0,1,5,5,'2022-08-28 09:23:24','2022-08-28 09:27:19'),(5,14,1,2,2,2.00,1.00,1.00,2.80,0,1,5,5,'2022-08-28 09:23:44','2022-08-28 09:27:25'),(9,14,1,2,3,34.00,0.00,34.00,-1.20,1,1,5,5,'2022-08-28 09:25:53','2022-08-28 09:27:31'),(10,14,1,2,3,5.00,1.00,4.00,-1.20,0,1,5,5,'2022-08-28 09:25:58','2022-08-28 09:27:31'),(11,15,4,3,2,25.00,1.00,24.00,-0.20,1,1,5,5,'2022-08-29 15:10:52','2022-08-29 15:12:10'),(12,15,4,3,1,7.00,1.00,6.00,0.80,1,1,5,5,'2022-08-29 15:11:01','2022-08-29 15:12:03'),(13,15,4,3,1,2.00,1.00,1.00,0.80,0,1,5,5,'2022-08-29 15:11:06','2022-08-29 15:12:03'),(14,15,4,3,2,5.00,1.00,4.00,-0.20,0,1,5,5,'2022-08-29 15:11:21','2022-08-29 15:12:10');
/*!40000 ALTER TABLE `sortings` ENABLE KEYS */;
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
INSERT INTO `suppliers` VALUES (1,'Kadek','KDK',1,1,5,5,'2022-08-28 06:29:03','2022-08-28 06:29:03');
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
-- Table structure for table `ultraviolets`
--

DROP TABLE IF EXISTS `ultraviolets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ultraviolets` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_production` bigint(20) NOT NULL,
  `id_label` bigint(20) NOT NULL,
  `id_share_line` bigint(20) NOT NULL,
  `no_bagian` bigint(20) NOT NULL,
  `berat_netto_sorting` double(10,2) NOT NULL,
  `berat_bruto_ultraviolet` double(10,2) NOT NULL,
  `berat_keranjang_ultraviolet` double(10,2) NOT NULL,
  `berat_netto_ultraviolet` double(10,2) NOT NULL,
  `susut_ultraviolet` double(10,2) NOT NULL,
  `status_sorting` int(11) NOT NULL,
  `label_ultraviolet` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_ultraviolet_barcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ultraviolets`
--

LOCK TABLES `ultraviolets` WRITE;
/*!40000 ALTER TABLE `ultraviolets` DISABLE KEYS */;
INSERT INTO `ultraviolets` VALUES (1,14,1,2,1,11.00,10.00,1.00,9.00,0.00,1,'Y.CLS.KDK.12/280822/AI.1/1','YCLSKDK12280822AI11',0,5,5,'2022-08-28 09:26:20','2022-08-28 09:35:46'),(2,14,1,2,2,16.00,15.00,1.00,14.00,0.00,1,'Y.CLS.KDK.12/280822/AI.1/2','YCLSKDK12280822AI12',0,5,5,'2022-08-28 09:26:51','2022-08-28 09:35:56'),(3,14,1,2,3,34.00,30.00,1.00,29.00,0.00,1,'Y.CLS.KDK.12/280822/AI.1/3','YCLSKDK12280822AI13',0,5,5,'2022-08-28 09:27:07','2022-08-28 09:36:07'),(4,14,1,2,1,1.00,1.00,1.00,0.00,0.00,0,'Z.CLS.KDK.12/280822/AI.1/1','ZCLSKDK12280822AI11',0,5,5,'2022-08-28 09:27:19','2022-08-28 09:37:43'),(5,14,1,2,2,1.00,1.00,1.00,0.00,0.00,0,'Z.CLS.KDK.12/280822/AI.1/2','ZCLSKDK12280822AI12',0,5,5,'2022-08-28 09:27:25','2022-08-28 09:37:47'),(6,14,1,2,3,4.00,2.00,1.00,1.00,0.00,0,'Z.CLS.KDK.12/280822/AI.1/3','ZCLSKDK12280822AI13',0,5,5,'2022-08-28 09:27:31','2022-08-28 09:37:35'),(7,15,4,3,1,6.00,0.00,0.00,0.00,0.00,1,NULL,NULL,0,5,5,'2022-08-29 15:11:40','2022-08-29 15:11:40'),(8,15,4,3,2,24.00,0.00,0.00,0.00,0.00,1,NULL,NULL,0,5,5,'2022-08-29 15:11:48','2022-08-29 15:11:48'),(9,15,4,3,1,1.00,0.00,0.00,0.00,0.00,0,NULL,NULL,0,5,5,'2022-08-29 15:12:03','2022-08-29 15:12:03'),(10,15,4,3,2,4.00,0.00,0.00,0.00,0.00,0,NULL,NULL,0,5,5,'2022-08-29 15:12:10','2022-08-29 15:12:10');
/*!40000 ALTER TABLE `ultraviolets` ENABLE KEYS */;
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
INSERT INTO `users` VALUES (1,'Administrator',NULL,NULL,NULL,1,'SA','administrator@gmail.com',NULL,'$2y$10$myTtx94n0Zc6WY1pgLWRLelgbmuluzYZx0JfNzC0Jx1EEiaWWfbaq',NULL,NULL,NULL,1,1,NULL,'2022-08-27 17:11:42','2022-08-27 17:11:42'),(2,'Developer',NULL,NULL,NULL,1,'SA','developer@gmail.com',NULL,'$2y$10$cwJv72ErboggY4VEhar2Iu7tJkgO0yUYJOLxKDPs4pCdIRHzUY0R6',NULL,NULL,NULL,2,2,NULL,'2022-08-27 17:11:42','2022-08-27 17:11:42'),(3,'Programmer',NULL,NULL,NULL,1,'SA','programmer@gmail.com',NULL,'$2y$10$gdhSskjyBZmHhAi9F6cuH.VnQIjmjnRMDARSo8OKHgcnzaMjoHmoy',NULL,NULL,NULL,3,3,NULL,'2022-08-27 17:11:42','2022-08-27 17:11:42'),(4,'User',NULL,NULL,NULL,0,'FIN','user@gmail.com',NULL,'$2y$10$86UXsP0xJxRs9zUbRF7WFel.4Dnl8novuznKdEIrjfm8iPbklgdR6',NULL,NULL,NULL,4,4,NULL,'2022-08-27 17:11:42','2022-08-27 17:11:42'),(5,'Akbar Bintang Mahendra',NULL,NULL,NULL,1,'SA','akbarbintangmahendra@gmail.com',NULL,'$2y$10$QD5n1xY7zI3yRDaBhKGsAOgV5hEt6zJr/ufIHsuTq8xk/yoJoShse',NULL,NULL,NULL,5,5,'UDEhHfKFXMY0EuBoShcnsKkvCQJlQG2fYZjy3qO39gxGhYbWmwTAgRYVQacE','2022-08-27 17:11:42','2022-08-27 17:11:42');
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

--
-- Table structure for table `work_in_progress`
--

DROP TABLE IF EXISTS `work_in_progress`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `work_in_progress` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `work_in_progress`
--

LOCK TABLES `work_in_progress` WRITE;
/*!40000 ALTER TABLE `work_in_progress` DISABLE KEYS */;
/*!40000 ALTER TABLE `work_in_progress` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2022-08-29 23:55:25
