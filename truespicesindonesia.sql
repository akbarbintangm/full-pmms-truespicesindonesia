-- MariaDB dump 10.19  Distrib 10.4.22-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: truespicesindonesia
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
-- Table structure for table `authority_product_details`
--

DROP TABLE IF EXISTS `authority_product_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `authority_product_details` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_pallet_production` bigint(20) DEFAULT NULL,
  `id_authority_product_detail` bigint(20) NOT NULL,
  `id_racking` bigint(20) NOT NULL,
  `id_racking_detail` bigint(20) NOT NULL,
  `id_methal_detector` bigint(20) NOT NULL,
  `id_metal_detector_detail` bigint(20) NOT NULL,
  `id_plug_sample` bigint(20) NOT NULL,
  `id_plug_sample_detail` bigint(20) NOT NULL,
  `id_ultraviolet` bigint(20) NOT NULL,
  `status_sack` bigint(20) NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `authority_product_details`
--

LOCK TABLES `authority_product_details` WRITE;
/*!40000 ALTER TABLE `authority_product_details` DISABLE KEYS */;
/*!40000 ALTER TABLE `authority_product_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `authority_products`
--

DROP TABLE IF EXISTS `authority_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `authority_products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_pallet_production` bigint(20) NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `authority_products`
--

LOCK TABLES `authority_products` WRITE;
/*!40000 ALTER TABLE `authority_products` DISABLE KEYS */;
/*!40000 ALTER TABLE `authority_products` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `crackings`
--

LOCK TABLES `crackings` WRITE;
/*!40000 ALTER TABLE `crackings` DISABLE KEYS */;
INSERT INTO `crackings` VALUES (1,1,1,1,0.00,0.00,119.00,0.20,119.00,118.80,0.00,1.00,'0','0',1,5,5,'2023-01-07 08:18:59','2023-01-07 08:25:37'),(2,1,1,3,0.00,0.00,119.00,0.20,119.00,118.80,0.00,1.00,'0','0',0,5,5,'2023-01-07 08:19:09','2023-01-07 08:19:20'),(3,1,1,2,0.00,0.00,129.00,0.20,129.00,128.80,0.00,1.00,'0','0',0,5,5,'2023-01-07 08:19:16','2023-01-07 08:19:20');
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
  `id_production` bigint(20) NOT NULL,
  `id_label` bigint(20) NOT NULL,
  `id_share_line` bigint(20) NOT NULL,
  `no_bagian` bigint(20) NOT NULL,
  `no_urut` bigint(20) NOT NULL,
  `produk_bahan_baku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `berat_bruto_cutting` double(10,2) NOT NULL,
  `berat_keranjang_cutting` double(10,2) NOT NULL,
  `berat_netto_cutting` double(10,2) NOT NULL,
  `susut_cutting` double(10,2) DEFAULT NULL,
  `total_reproses` int(11) DEFAULT NULL,
  `status_sorting` int(11) NOT NULL,
  `finish_tracing` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reject_tracing` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cuttings`
--

LOCK TABLES `cuttings` WRITE;
/*!40000 ALTER TABLE `cuttings` DISABLE KEYS */;
INSERT INTO `cuttings` VALUES (1,1,1,1,1,1,'Nutmeg Bwp',19.00,1.00,18.00,1.00,0,1,NULL,NULL,99,5,5,'2023-01-07 08:24:08','2023-01-07 08:25:02'),(2,1,1,1,1,1,'Debu Ayakan Nutmeg Bwp',0.00,0.00,0.00,0.00,0,0,NULL,NULL,5,5,5,'2023-01-07 08:24:15','2023-01-07 08:24:15'),(3,1,1,1,1,1,'Jamur Nutmeg Bwp',0.00,0.00,0.00,1.00,0,0,NULL,NULL,6,5,5,'2023-01-07 08:24:15','2023-01-07 08:24:15'),(5,1,1,1,1,1,'Nutmeg Broken',19.00,1.00,18.00,1.00,0,1,'Nutmeg Bwp','0',3,5,5,'2023-01-07 08:25:02','2023-01-07 09:01:40');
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
) ENGINE=InnoDB AUTO_INCREMENT=233 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `histories`
--

LOCK TABLES `histories` WRITE;
/*!40000 ALTER TABLE `histories` DISABLE KEYS */;
INSERT INTO `histories` VALUES (1,'Register','Pendaftaran Akun berhasil','success','user-add',1,1,1,'2023-01-05 06:23:05','2023-01-05 06:23:05'),(2,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,1,1,'2023-01-05 06:23:05','2023-01-05 06:23:05'),(3,'Register','Pendaftaran Akun berhasil','success','user-add',1,2,2,'2023-01-05 06:23:05','2023-01-05 06:23:05'),(4,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,2,2,'2023-01-05 06:23:05','2023-01-05 06:23:05'),(5,'Register','Pendaftaran Akun berhasil','success','user-add',1,3,3,'2023-01-05 06:23:05','2023-01-05 06:23:05'),(6,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,3,3,'2023-01-05 06:23:05','2023-01-05 06:23:05'),(7,'Register','Pendaftaran Akun berhasil','success','user-add',1,4,4,'2023-01-05 06:23:05','2023-01-05 06:23:05'),(8,'Unconfirm User','Akun Anda belum diverifikasi','danger','user-remove',1,4,4,'2023-01-05 06:23:05','2023-01-05 06:23:05'),(9,'Register','Pendaftaran Akun berhasil','success','user-add',1,5,5,'2023-01-05 06:23:05','2023-01-05 06:23:05'),(10,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,5,5,'2023-01-05 06:23:05','2023-01-05 06:23:05'),(11,'Login','Login berhasil','success','user-check',1,5,5,'2023-01-05 12:52:33','2023-01-05 12:52:33'),(12,'Add Shift','Tambah Shift 1, dengan Jam Kerja: 07:00 - 14:00','success','plus',1,5,5,'2023-01-05 14:23:32','2023-01-05 14:23:32'),(13,'Update Shift','Update Shift 1, dengan Jam Kerja: 07:00:00 - 12:00','warning','edit',1,5,5,'2023-01-05 14:24:09','2023-01-05 14:24:09'),(14,'Add Shift','Tambah Shift 2, dengan Jam Kerja: 12:00 - 17:00','success','plus',1,5,5,'2023-01-05 14:24:28','2023-01-05 14:24:28'),(15,'Add Shift','Tambah Shift 3, dengan Jam Kerja: 19:00 - 00:00','success','plus',1,5,5,'2023-01-05 14:24:48','2023-01-05 14:24:48'),(16,'Add Lines','Tambah Line A','success','plus',1,5,5,'2023-01-05 14:25:04','2023-01-05 14:25:04'),(17,'Add Lines','Tambah Line B','success','plus',1,5,5,'2023-01-05 14:25:09','2023-01-05 14:25:09'),(18,'Add Lines','Tambah Line C','success','plus',1,5,5,'2023-01-05 14:25:12','2023-01-05 14:25:12'),(19,'Add Lines','Tambah Line D','success','plus',1,5,5,'2023-01-05 14:25:15','2023-01-05 14:25:15'),(20,'Add Supplier','Tambah Supplier: HDR - Hendra','success','plus',1,5,5,'2023-01-05 14:25:40','2023-01-05 14:25:40'),(21,'Add Pallet Production','Tambah Pallet pada P/1','success','plus',1,5,5,'2023-01-05 14:26:20','2023-01-05 14:26:20'),(22,'Add Pallet Production','Tambah Pallet pada P/2','success','plus',1,5,5,'2023-01-05 14:27:22','2023-01-05 14:27:22'),(23,'Add Pallet Production','Tambah Pallet pada P/3','success','plus',1,5,5,'2023-01-05 14:27:26','2023-01-05 14:27:26'),(24,'Add Pallet Production','Tambah Pallet pada P/4','success','plus',1,5,5,'2023-01-05 14:27:38','2023-01-05 14:27:38'),(25,'Add Sack Weight','Tambah Berat Sak - 0.2 Kg','success','plus',1,5,5,'2023-01-05 14:27:47','2023-01-05 14:27:47'),(26,'Add Sack Weight','Tambah Berat Sak - 0.5 Kg','success','plus',1,5,5,'2023-01-05 14:27:53','2023-01-05 14:27:53'),(27,'Add Sack Weight','Tambah Berat Sak - 0.75 Kg','success','plus',1,5,5,'2023-01-05 14:28:00','2023-01-05 14:28:00'),(28,'Add Sack Weight','Tambah Berat Sak - 1 Kg','success','plus',1,5,5,'2023-01-05 14:28:03','2023-01-05 14:28:03'),(29,'Add Sack Weight','Tambah Berat Sak - 2 Kg','success','plus',1,5,5,'2023-01-05 14:28:07','2023-01-05 14:28:07'),(30,'Add Raw Materials','Tambah Bahan Baku: NMSA - nutmeg in shell a','success','plus',1,5,5,'2023-01-05 14:29:45','2023-01-05 14:29:45'),(31,'Edit Raw Material','Edit Bahan Baku: NMSA - Nutmeg In Shell A','success','edit',1,5,5,'2023-01-05 14:30:10','2023-01-05 14:30:10'),(32,'Save Sample','Simpan Sample Berhasil - 1 - 01/05/2023','success','plus',1,5,5,'2023-01-05 14:45:42','2023-01-05 14:45:42'),(33,'Save Sample','Simpan Sample Berhasil - 1 - 01/12/2023','success','plus',1,5,5,'2023-01-05 14:47:21','2023-01-05 14:47:21'),(34,'Save Sample','Simpan Sample Berhasil - 1 - 12 Jan 2023','success','plus',1,5,5,'2023-01-05 14:50:59','2023-01-05 14:50:59'),(35,'Save Sample','Simpan Sample Berhasil - 1 - 12 Jan 2023','success','plus',1,5,5,'2023-01-05 14:51:04','2023-01-05 14:51:04'),(36,'Save Sample','Simpan Sample Berhasil - 1 - 12-Jan-2023','success','plus',1,5,5,'2023-01-05 14:51:18','2023-01-05 14:51:18'),(37,'Save Sample','Simpan Sample Berhasil - 1 - 2023-Jan-12','success','plus',1,5,5,'2023-01-05 14:51:51','2023-01-05 14:51:51'),(38,'Save Sample','Simpan Sample Berhasil - 1 - 2023-01-12','success','plus',1,5,5,'2023-01-05 14:52:20','2023-01-05 14:52:20'),(39,'Save Sample','Simpan Sample Berhasil - 1 - 2023-01-06','success','plus',1,5,5,'2023-01-05 14:54:29','2023-01-05 14:54:29'),(40,'Logout','Logout berhasil','success','user-remove',1,5,5,'2023-01-06 06:25:08','2023-01-06 06:25:08'),(41,'Login','Login berhasil','success','user-check',1,5,5,'2023-01-06 06:25:21','2023-01-06 06:25:21'),(42,'Add Label','Tambah Label Berhasil - X.NMSA.HDR.1','success','plus',1,5,5,'2023-01-07 07:45:05','2023-01-07 07:45:05'),(43,'Add Detail Label','Tambah Detail Label - X.NMSA.HDR.1/1','success','plus',1,5,5,'2023-01-07 07:45:23','2023-01-07 07:45:23'),(44,'Update Detail Label','Update Detail Label - X.NMSA.HDR.1/1','warning','edit',1,5,5,'2023-01-07 07:45:40','2023-01-07 07:45:40'),(45,'Print Detail Label','Print Detail Label - X.NMSA.HDR.1/1','info','printer-fill',1,5,5,'2023-01-07 07:45:41','2023-01-07 07:45:41'),(46,'Add Detail Label','Tambah Detail Label - X.NMSA.HDR.1/2','success','plus',1,5,5,'2023-01-07 07:45:45','2023-01-07 07:45:45'),(47,'Update Detail Label','Update Detail Label - X.NMSA.HDR.1/2','warning','edit',1,5,5,'2023-01-07 07:45:51','2023-01-07 07:45:51'),(48,'Print Detail Label','Print Detail Label - X.NMSA.HDR.1/2','info','printer-fill',1,5,5,'2023-01-07 07:45:52','2023-01-07 07:45:52'),(49,'Add Detail Label','Tambah Detail Label - X.NMSA.HDR.1/3','success','plus',1,5,5,'2023-01-07 07:45:53','2023-01-07 07:45:53'),(50,'Update Detail Label','Update Detail Label - X.NMSA.HDR.1/3','warning','edit',1,5,5,'2023-01-07 07:45:59','2023-01-07 07:45:59'),(51,'Print Detail Label','Print Detail Label - X.NMSA.HDR.1/3','info','printer-fill',1,5,5,'2023-01-07 07:46:00','2023-01-07 07:46:00'),(52,'Add Detail Label','Tambah Detail Label - X.NMSA.HDR.1/4','success','plus',1,5,5,'2023-01-07 07:46:03','2023-01-07 07:46:03'),(53,'Update Detail Label','Update Detail Label - X.NMSA.HDR.1/4','warning','edit',1,5,5,'2023-01-07 07:46:07','2023-01-07 07:46:07'),(54,'Print Detail Label','Print Detail Label - X.NMSA.HDR.1/4','info','printer-fill',1,5,5,'2023-01-07 07:46:08','2023-01-07 07:46:08'),(55,'Add Detail Label','Tambah Detail Label - X.NMSA.HDR.1/5','success','plus',1,5,5,'2023-01-07 07:46:12','2023-01-07 07:46:12'),(56,'Update Detail Label','Update Detail Label - X.NMSA.HDR.1/5','warning','edit',1,5,5,'2023-01-07 07:46:17','2023-01-07 07:46:17'),(57,'Print Detail Label','Print Detail Label - X.NMSA.HDR.1/5','info','printer-fill',1,5,5,'2023-01-07 07:46:18','2023-01-07 07:46:18'),(58,'Add Detail Label','Tambah Detail Label - X.NMSA.HDR.1/6','success','plus',1,5,5,'2023-01-07 07:54:42','2023-01-07 07:54:42'),(59,'Update Detail Label','Update Detail Label - X.NMSA.HDR.1/6','warning','edit',1,5,5,'2023-01-07 07:54:48','2023-01-07 07:54:48'),(60,'Print Detail Label','Print Detail Label - X.NMSA.HDR.1/6','info','printer-fill',1,5,5,'2023-01-07 07:54:49','2023-01-07 07:54:49'),(61,'Add Detail Label','Tambah Detail Label - X.NMSA.HDR.1/7','success','plus',1,5,5,'2023-01-07 07:54:52','2023-01-07 07:54:52'),(62,'Update Detail Label','Update Detail Label - X.NMSA.HDR.1/7','warning','edit',1,5,5,'2023-01-07 07:54:56','2023-01-07 07:54:56'),(63,'Print Detail Label','Print Detail Label - X.NMSA.HDR.1/7','info','printer-fill',1,5,5,'2023-01-07 07:54:58','2023-01-07 07:54:58'),(64,'Add Detail Label','Tambah Detail Label - X.NMSA.HDR.1/8','success','plus',1,5,5,'2023-01-07 07:55:37','2023-01-07 07:55:37'),(65,'Update Detail Label','Update Detail Label - X.NMSA.HDR.1/8','warning','edit',1,5,5,'2023-01-07 07:55:42','2023-01-07 07:55:42'),(66,'Print Detail Label','Print Detail Label - X.NMSA.HDR.1/8','info','printer-fill',1,5,5,'2023-01-07 07:55:44','2023-01-07 07:55:44'),(67,'Delete Detail Label','Hapus Detail Label - X.NMSA.HDR.1/8','danger','trash',1,5,5,'2023-01-07 07:55:50','2023-01-07 07:55:50'),(68,'Add Detail Label','Tambah Detail Label - X.NMSA.HDR.1/8','success','plus',1,5,5,'2023-01-07 07:55:59','2023-01-07 07:55:59'),(69,'Update Detail Label','Update Detail Label - X.NMSA.HDR.1/8','warning','edit',1,5,5,'2023-01-07 07:56:04','2023-01-07 07:56:04'),(70,'Print Detail Label','Print Detail Label - X.NMSA.HDR.1/8','info','printer-fill',1,5,5,'2023-01-07 07:56:06','2023-01-07 07:56:06'),(71,'Add Detail Label','Tambah Detail Label - X.NMSA.HDR.1/9','success','plus',1,5,5,'2023-01-07 07:56:10','2023-01-07 07:56:10'),(72,'Update Detail Label','Update Detail Label - X.NMSA.HDR.1/9','warning','edit',1,5,5,'2023-01-07 07:56:14','2023-01-07 07:56:14'),(73,'Print Detail Label','Print Detail Label - X.NMSA.HDR.1/9','info','printer-fill',1,5,5,'2023-01-07 07:56:16','2023-01-07 07:56:16'),(74,'Add Detail Label','Tambah Detail Label - X.NMSA.HDR.1/10','success','plus',1,5,5,'2023-01-07 07:56:21','2023-01-07 07:56:21'),(75,'Update Detail Label','Update Detail Label - X.NMSA.HDR.1/10','warning','edit',1,5,5,'2023-01-07 07:56:36','2023-01-07 07:56:36'),(76,'Print Detail Label','Print Detail Label - X.NMSA.HDR.1/10','info','printer-fill',1,5,5,'2023-01-07 07:56:37','2023-01-07 07:56:37'),(77,'Add Detail Label','Tambah Detail Label - X.NMSA.HDR.1/11','success','plus',1,5,5,'2023-01-07 07:56:39','2023-01-07 07:56:39'),(78,'Update Detail Label','Update Detail Label - X.NMSA.HDR.1/11','warning','edit',1,5,5,'2023-01-07 07:56:52','2023-01-07 07:56:52'),(79,'Print Detail Label','Print Detail Label - X.NMSA.HDR.1/11','info','printer-fill',1,5,5,'2023-01-07 07:56:53','2023-01-07 07:56:53'),(80,'Add Transfer Production','Tambah Transfer Produksi. X.NMSA.HDR.1 - 2023-01-07','success','plus',1,5,5,'2023-01-07 08:09:28','2023-01-07 08:09:28'),(81,'Add Transfer Production','Tambah Transfer Produksi - X.NMSA.HDR.1 - 1','success','plus',1,5,5,'2023-01-07 08:10:07','2023-01-07 08:10:07'),(82,'Update Label Detail','Update Label Detail - X.NMSA.HDR.1 - 1','warning','edit',1,5,5,'2023-01-07 08:10:07','2023-01-07 08:10:07'),(83,'Add Transfer Production','Tambah Transfer Produksi - X.NMSA.HDR.1 - 2','success','plus',1,5,5,'2023-01-07 08:18:03','2023-01-07 08:18:03'),(84,'Update Label Detail','Update Label Detail - X.NMSA.HDR.1 - 2','warning','edit',1,5,5,'2023-01-07 08:18:03','2023-01-07 08:18:03'),(85,'Add Transfer Production','Tambah Transfer Produksi - X.NMSA.HDR.1 - 3','success','plus',1,5,5,'2023-01-07 08:18:13','2023-01-07 08:18:13'),(86,'Update Label Detail','Update Label Detail - X.NMSA.HDR.1 - 3','warning','edit',1,5,5,'2023-01-07 08:18:13','2023-01-07 08:18:13'),(87,'Update Transfer Production','Update Transfer Produksi - X.NMSA.HDR.1 - 1','warning','edit',1,5,5,'2023-01-07 08:18:59','2023-01-07 08:18:59'),(88,'Save Cracking','Simpan Cracking - X.NMSA.HDR.1 - 1','success','plus',1,5,5,'2023-01-07 08:18:59','2023-01-07 08:18:59'),(89,'Update Transfer Production','Update Transfer Produksi - X.NMSA.HDR.1 - 3','warning','edit',1,5,5,'2023-01-07 08:19:09','2023-01-07 08:19:09'),(90,'Save Cracking','Simpan Cracking - X.NMSA.HDR.1 - 3','success','plus',1,5,5,'2023-01-07 08:19:09','2023-01-07 08:19:09'),(91,'Update Transfer Production','Update Transfer Produksi - X.NMSA.HDR.1 - 2','warning','edit',1,5,5,'2023-01-07 08:19:16','2023-01-07 08:19:16'),(92,'Save Cracking','Simpan Cracking - X.NMSA.HDR.1 - 2','success','plus',1,5,5,'2023-01-07 08:19:16','2023-01-07 08:19:16'),(93,'Update Cracking Without Save','Update Tanpa Cracking - X.NMSA.HDR.1','danger','trash',1,5,5,'2023-01-07 08:19:20','2023-01-07 08:19:20'),(94,'Add Share Line','Tambah Share Line - X.NMSA.HDR.1','success','plus',1,5,5,'2023-01-07 08:20:16','2023-01-07 08:20:16'),(95,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HDR.1 - 1 - Nutmeg Bwp','success','plus',1,5,5,'2023-01-07 08:21:31','2023-01-07 08:21:31'),(96,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HDR.1 - 1 - Nutmeg Abcd','success','plus',1,5,5,'2023-01-07 08:21:31','2023-01-07 08:21:31'),(97,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HDR.1 - 1 - Nutmeg Ss','success','plus',1,5,5,'2023-01-07 08:21:31','2023-01-07 08:21:31'),(98,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HDR.1 - 1 - Nutmeg 80-85','success','plus',1,5,5,'2023-01-07 08:21:31','2023-01-07 08:21:31'),(99,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HDR.1 - 1 - Shell Of Nutmeg','success','plus',1,5,5,'2023-01-07 08:21:31','2023-01-07 08:21:31'),(100,'Update Cracking','Update Cracking - X.NMSA.HDR.1 - 1','warning','edit',1,5,5,'2023-01-07 08:21:31','2023-01-07 08:21:31'),(101,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HDR.1 - 1 - Nutmeg Ss','warning','edit',1,5,5,'2023-01-07 08:22:10','2023-01-07 08:22:10'),(102,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HDR.1 - 1 - Nutmeg Bwp','warning','edit',1,5,5,'2023-01-07 08:22:24','2023-01-07 08:22:24'),(103,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HDR.1 - 1 - Nutmeg 80-85','warning','edit',1,5,5,'2023-01-07 08:22:30','2023-01-07 08:22:30'),(104,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HDR.1 - 1 - Nutmeg Abcd','warning','edit',1,5,5,'2023-01-07 08:22:38','2023-01-07 08:22:38'),(105,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HDR.1 - 1 - Shell Of Nutmeg','warning','edit',1,5,5,'2023-01-07 08:22:44','2023-01-07 08:22:44'),(106,'Add Cutting Finish','Tambah Cutting Finish - X.NMSA.HDR.1 - 1 - Nutmeg Bwp','success','plus',1,5,5,'2023-01-07 08:24:08','2023-01-07 08:24:08'),(107,'Update Sorting Finish','Update Sortir Finish - X.NMSA.HDR.1 - 1 - Nutmeg Bwp','warning','edit',1,5,5,'2023-01-07 08:24:08','2023-01-07 08:24:08'),(108,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.NMSA.HDR.1 - 1 - Nutmeg Bwp','warning','edit',1,5,5,'2023-01-07 08:24:15','2023-01-07 08:24:15'),(109,'Save Cutting Tracing','Simpan Cutting Produk Baru Berhasil - X.NMSA.HDR.1 - 1 - Nutmeg bro','success','plus',1,5,5,'2023-01-07 08:24:48','2023-01-07 08:24:48'),(110,'Update Cutting Old Finish Product','Update Cutting Produk Finish Lama Berhasil - X.NMSA.HDR.1 - 1 - Nutmeg Bwp','warning','edit',1,5,5,'2023-01-07 08:24:48','2023-01-07 08:24:48'),(111,'Update Cutting Old Reject Product','Update Cutting Produk Reject Lama Berhasil - X.NMSA.HDR.1 - 1 - 0','warning','edit',1,5,5,'2023-01-07 08:24:48','2023-01-07 08:24:48'),(112,'Update Cutting','Update Cutting - X.NMSA.HDR.1 - 1 - Nutmeg Bro','warning','edit',1,5,5,'2023-01-07 08:24:55','2023-01-07 08:24:55'),(113,'Save Cutting Tracing','Simpan Cutting Produk Baru Berhasil - X.NMSA.HDR.1 - 1 - Nutmeg Broken','success','plus',1,5,5,'2023-01-07 08:25:02','2023-01-07 08:25:02'),(114,'Update Cutting Old Finish Product','Update Cutting Produk Finish Lama Berhasil - X.NMSA.HDR.1 - 1 - Nutmeg Bwp','warning','edit',1,5,5,'2023-01-07 08:25:02','2023-01-07 08:25:02'),(115,'Update Cutting Old Reject Product','Update Cutting Produk Reject Lama Berhasil - X.NMSA.HDR.1 - 1 - 0','warning','edit',1,5,5,'2023-01-07 08:25:02','2023-01-07 08:25:02'),(116,'Delete Sortir','Delete Sortir - X.NMSA.HDR.1 - 1 - Nutmeg Ss','danger','trash',1,5,5,'2023-01-07 08:25:27','2023-01-07 08:25:27'),(117,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HDR.1 - 1 - Nutmeg Ss','success','plus',1,5,5,'2023-01-07 08:25:37','2023-01-07 08:25:37'),(118,'Update Cracking','Update Cracking - X.NMSA.HDR.1 - 1','warning','edit',1,5,5,'2023-01-07 08:25:37','2023-01-07 08:25:37'),(119,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HDR.1 - 1 - Nutmeg Ss','warning','edit',1,5,5,'2023-01-07 08:25:49','2023-01-07 08:25:49'),(120,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.HDR.1 - 1','success','plus',1,5,5,'2023-01-07 08:26:27','2023-01-07 08:26:27'),(121,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.HDR.1 - 1','success','plus',1,5,5,'2023-01-07 08:26:27','2023-01-07 08:26:27'),(122,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Broken - X.NMSA.HDR.1 - 2','success','plus',1,5,5,'2023-01-07 08:33:27','2023-01-07 08:33:27'),(123,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Broken - X.NMSA.HDR.1 - 2','success','plus',1,5,5,'2023-01-07 08:33:27','2023-01-07 08:33:27'),(124,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.HDR.1 - 3','success','plus',1,5,5,'2023-01-07 08:33:33','2023-01-07 08:33:33'),(125,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.HDR.1 - 3','success','plus',1,5,5,'2023-01-07 08:33:33','2023-01-07 08:33:33'),(126,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.HDR.1 - 4','success','plus',1,5,5,'2023-01-07 08:33:39','2023-01-07 08:33:39'),(127,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.HDR.1 - 4','success','plus',1,5,5,'2023-01-07 08:33:39','2023-01-07 08:33:39'),(128,'Update Sorting','Update Sortir - X.NMSA.HDR.1 - Nutmeg 80-85','warning','edit',1,5,5,'2023-01-07 08:33:45','2023-01-07 08:33:45'),(129,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HDR.1 - Nutmeg 80-85','danger','trash',1,5,5,'2023-01-07 08:33:45','2023-01-07 08:33:45'),(130,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.HDR.1 - 5','success','plus',1,5,5,'2023-01-07 08:33:53','2023-01-07 08:33:53'),(131,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.HDR.1 - 5','success','plus',1,5,5,'2023-01-07 08:33:53','2023-01-07 08:33:53'),(132,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.HDR.1/070123/Ai.1','warning','edit',1,5,5,'2023-01-07 08:54:38','2023-01-07 08:54:38'),(133,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Broken - Label: Y.NMBR.HDR.1/070123/Ai.1','warning','edit',1,5,5,'2023-01-07 08:54:38','2023-01-07 08:54:38'),(134,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMABCD.HDR.1/070123/Ai.1','warning','edit',1,5,5,'2023-01-07 08:54:38','2023-01-07 08:54:38'),(135,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg 80-85 - Label: Y.NM8085.HDR.1/070123/Ai.1','warning','edit',1,5,5,'2023-01-07 08:54:38','2023-01-07 08:54:38'),(136,'Update Sorting','Update Sortir - X.NMSA.HDR.1 - Nutmeg Ss','warning','edit',1,5,5,'2023-01-07 08:55:39','2023-01-07 08:55:39'),(137,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HDR.1 - Nutmeg Ss','danger','trash',1,5,5,'2023-01-07 08:55:39','2023-01-07 08:55:39'),(138,'Update Sorting','Update Sortir - X.NMSA.HDR.1 - Nutmeg Abcd','warning','edit',1,5,5,'2023-01-07 08:55:43','2023-01-07 08:55:43'),(139,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HDR.1 - Nutmeg Abcd','danger','trash',1,5,5,'2023-01-07 08:55:43','2023-01-07 08:55:43'),(140,'Update Cutting','Update Cutting - X.NMSA.HDR.1 - Nutmeg Broken','warning','edit',1,5,5,'2023-01-07 08:55:48','2023-01-07 08:55:48'),(141,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HDR.1 - Nutmeg Broken','danger','trash',1,5,5,'2023-01-07 08:55:48','2023-01-07 08:55:48'),(142,'Update Sorting','Update Sortir - X.NMSA.HDR.1 - Nutmeg 80-85','warning','edit',1,5,5,'2023-01-07 08:55:53','2023-01-07 08:55:53'),(143,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HDR.1 - Nutmeg 80-85','danger','trash',1,5,5,'2023-01-07 08:55:53','2023-01-07 08:55:53'),(144,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Broken - X.NMSA.HDR.1 - 1','success','plus',1,5,5,'2023-01-07 08:56:04','2023-01-07 08:56:04'),(145,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Broken - X.NMSA.HDR.1 - 1','success','plus',1,5,5,'2023-01-07 08:56:04','2023-01-07 08:56:04'),(146,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.HDR.1 - 2','success','plus',1,5,5,'2023-01-07 08:56:10','2023-01-07 08:56:10'),(147,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.HDR.1 - 2','success','plus',1,5,5,'2023-01-07 08:56:10','2023-01-07 08:56:10'),(148,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.HDR.1 - 3','success','plus',1,5,5,'2023-01-07 08:56:18','2023-01-07 08:56:18'),(149,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.HDR.1 - 3','success','plus',1,5,5,'2023-01-07 08:56:18','2023-01-07 08:56:18'),(150,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.HDR.1 - 4','success','plus',1,5,5,'2023-01-07 08:56:24','2023-01-07 08:56:24'),(151,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.HDR.1 - 4','success','plus',1,5,5,'2023-01-07 08:56:24','2023-01-07 08:56:24'),(152,'Update Cutting','Update Cutting - X.NMSA.HDR.1 - Nutmeg Broken','warning','edit',1,5,5,'2023-01-07 09:00:52','2023-01-07 09:00:52'),(153,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HDR.1 - Nutmeg Broken','danger','trash',1,5,5,'2023-01-07 09:00:52','2023-01-07 09:00:52'),(154,'Update Sorting','Update Sortir - X.NMSA.HDR.1 - Nutmeg 80-85','warning','edit',1,5,5,'2023-01-07 09:00:59','2023-01-07 09:00:59'),(155,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HDR.1 - Nutmeg 80-85','danger','trash',1,5,5,'2023-01-07 09:00:59','2023-01-07 09:00:59'),(156,'Update Sorting','Update Sortir - X.NMSA.HDR.1 - Nutmeg Abcd','warning','edit',1,5,5,'2023-01-07 09:01:05','2023-01-07 09:01:05'),(157,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HDR.1 - Nutmeg Abcd','danger','trash',1,5,5,'2023-01-07 09:01:05','2023-01-07 09:01:05'),(158,'Update Sorting','Update Sortir - X.NMSA.HDR.1 - Nutmeg Ss','warning','edit',1,5,5,'2023-01-07 09:01:12','2023-01-07 09:01:12'),(159,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HDR.1 - Nutmeg Ss','danger','trash',1,5,5,'2023-01-07 09:01:12','2023-01-07 09:01:12'),(160,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Broken - X.NMSA.HDR.1 - 1','success','plus',1,5,5,'2023-01-07 09:01:40','2023-01-07 09:01:40'),(161,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Broken - X.NMSA.HDR.1 - 1','success','plus',1,5,5,'2023-01-07 09:01:40','2023-01-07 09:01:40'),(162,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.HDR.1 - 2','success','plus',1,5,5,'2023-01-07 09:01:47','2023-01-07 09:01:47'),(163,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.HDR.1 - 2','success','plus',1,5,5,'2023-01-07 09:01:47','2023-01-07 09:01:47'),(164,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.HDR.1 - 3','success','plus',1,5,5,'2023-01-07 09:02:03','2023-01-07 09:02:03'),(165,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.HDR.1 - 3','success','plus',1,5,5,'2023-01-07 09:02:03','2023-01-07 09:02:03'),(166,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.HDR.1 - 4','success','plus',1,5,5,'2023-01-07 09:02:10','2023-01-07 09:02:10'),(167,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.HDR.1 - 4','success','plus',1,5,5,'2023-01-07 09:02:10','2023-01-07 09:02:10'),(168,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.HDR.1/070123/Ai.1','warning','edit',1,5,5,'2023-01-07 09:08:29','2023-01-07 09:08:29'),(169,'Update Sorting','Update Sortir - X.NMSA.HDR.1 - Nutmeg Ss','warning','edit',1,5,5,'2023-01-07 09:13:04','2023-01-07 09:13:04'),(170,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HDR.1 - Nutmeg Ss','danger','trash',1,5,5,'2023-01-07 09:13:04','2023-01-07 09:13:04'),(171,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.HDR.1 - 4','success','plus',1,5,5,'2023-01-07 09:13:19','2023-01-07 09:13:19'),(172,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.HDR.1 - 4','success','plus',1,5,5,'2023-01-07 09:13:19','2023-01-07 09:13:19'),(173,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.HDR.1/070123/Ai.1','warning','edit',1,5,5,'2023-01-07 09:13:50','2023-01-07 09:13:50'),(174,'Update Sorting','Update Sortir - X.NMSA.HDR.1 - Nutmeg Ss','warning','edit',1,5,5,'2023-01-07 09:17:23','2023-01-07 09:17:23'),(175,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HDR.1 - Nutmeg Ss','danger','trash',1,5,5,'2023-01-07 09:17:23','2023-01-07 09:17:23'),(176,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.HDR.1 - 4','success','plus',1,5,5,'2023-01-07 09:17:32','2023-01-07 09:17:32'),(177,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.HDR.1 - 4','success','plus',1,5,5,'2023-01-07 09:17:32','2023-01-07 09:17:32'),(178,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.HDR.1/070123/Ai.1','warning','edit',1,5,5,'2023-01-07 09:17:55','2023-01-07 09:17:55'),(179,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.HDR.1/070123/Ai.1','warning','edit',1,5,5,'2023-01-07 09:19:12','2023-01-07 09:19:12'),(180,'Save Sample','Simpan Sample Berhasil - 1 - 2023-01-07','success','plus',1,5,5,'2023-01-07 13:14:02','2023-01-07 13:14:02'),(181,'Login','Login berhasil','success','user-check',1,5,5,'2023-01-07 13:18:03','2023-01-07 13:18:03'),(182,'Update Sample','Update Sample Berhasil - 2 - 2023-01-14','warning','edit',1,5,5,'2023-01-07 13:43:49','2023-01-07 13:43:49'),(183,'Update Sample','Update Sample Berhasil - 1 - 2023-01-11','warning','edit',1,5,5,'2023-01-07 13:43:59','2023-01-07 13:43:59'),(184,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-11','danger','trash',1,5,5,'2023-01-07 13:56:41','2023-01-07 13:56:41'),(185,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-12','danger','trash',1,5,5,'2023-01-07 13:56:49','2023-01-07 13:56:49'),(186,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 0000-00-00','danger','trash',1,5,5,'2023-01-07 13:56:53','2023-01-07 13:56:53'),(187,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 0000-00-00','danger','trash',1,5,5,'2023-01-07 13:56:57','2023-01-07 13:56:57'),(188,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 0000-00-00','danger','trash',1,5,5,'2023-01-07 13:57:00','2023-01-07 13:57:00'),(189,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 0000-00-00','danger','trash',1,5,5,'2023-01-07 13:57:13','2023-01-07 13:57:13'),(190,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 0000-00-00','danger','trash',1,5,5,'2023-01-07 13:57:16','2023-01-07 13:57:16'),(191,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 0000-00-00','danger','trash',1,5,5,'2023-01-07 13:57:20','2023-01-07 13:57:20'),(192,'Save Sample','Simpan Sample Berhasil - 1 - 2023-01-07','success','plus',1,5,5,'2023-01-07 13:57:27','2023-01-07 13:57:27'),(193,'Add Detai Sample','Tambah Detail Sample Berhasil - YNMBRHDR1 - 1 Karung','success','plus',1,5,5,'2023-01-08 06:43:21','2023-01-08 06:43:21'),(194,'Add Detai Sample','Tambah Detail Sample Berhasil - YNMBRHDR1 - 1 Karung','success','plus',1,5,5,'2023-01-08 06:44:32','2023-01-08 06:44:32'),(195,'Add Detai Sample','Tambah Detail Sample Berhasil - YNMBRHDR1 - 5 Karung','success','plus',1,5,5,'2023-01-08 06:46:55','2023-01-08 06:46:55'),(196,'Add Detai Sample','Tambah Detail Sample Berhasil - YNMBRHDR1 - 5 Karung','success','plus',1,5,5,'2023-01-08 06:48:41','2023-01-08 06:48:41'),(197,'Add Detai Sample','Tambah Detail Sample Berhasil - YNM8085HDR1 - 5 Karung','success','plus',1,5,5,'2023-01-08 06:49:17','2023-01-08 06:49:17'),(198,'Update Detai Sample','Update Detail Sample Berhasil - YNMBRHDR1/ 1','warning','edit',1,5,5,'2023-01-08 08:22:06','2023-01-08 08:22:06'),(199,'Update Detai Sample','Update Detail Sample Berhasil - YNMBRHDR1/ 2','warning','edit',1,5,5,'2023-01-08 08:24:23','2023-01-08 08:24:23'),(200,'Update Detai Sample','Update Detail Sample Berhasil - YNMBRHDR1/ 3','warning','edit',1,5,5,'2023-01-08 08:24:28','2023-01-08 08:24:28'),(201,'Update Detai Sample','Update Detail Sample Berhasil - YNMBRHDR1/ 4','warning','edit',1,5,5,'2023-01-08 08:24:54','2023-01-08 08:24:54'),(202,'Update Detai Sample','Update Detail Sample Berhasil - YNMBRHDR1/ 5','warning','edit',1,5,5,'2023-01-08 08:24:58','2023-01-08 08:24:58'),(203,'Reset Detail Sample','Reset Detail Sample Berhasil - YNMBRHDR1/ 1','warning','edit',1,5,5,'2023-01-08 08:42:46','2023-01-08 08:42:46'),(204,'Reset Detail Sample','Reset Detail Sample Berhasil - YNMBRHDR1/ 2','warning','edit',1,5,5,'2023-01-08 08:42:50','2023-01-08 08:42:50'),(205,'Reset Detail Sample','Reset Detail Sample Berhasil - YNMBRHDR1/ 3','warning','edit',1,5,5,'2023-01-08 08:42:52','2023-01-08 08:42:52'),(206,'Reset Detail Sample','Reset Detail Sample Berhasil - YNMBRHDR1/ 4','warning','edit',1,5,5,'2023-01-08 08:42:55','2023-01-08 08:42:55'),(207,'Reset Detail Sample','Reset Detail Sample Berhasil - YNMBRHDR1/ 5','warning','edit',1,5,5,'2023-01-08 08:42:58','2023-01-08 08:42:58'),(208,'Add Detail Sample','Tambah Detail Sample Berhasil - YNMBRHDR1 - 0 Karung','success','plus',1,5,5,'2023-01-08 09:22:25','2023-01-08 09:22:25'),(209,'Add Detail Sample','Tambah Detail Sample Berhasil - YNMBRHDR1 - 0 Karung','success','plus',1,5,5,'2023-01-08 09:22:47','2023-01-08 09:22:47'),(210,'Add Detail Sample','Tambah Detail Sample Berhasil - YNMBRHDR1 - 0 Karung','success','plus',1,5,5,'2023-01-08 09:24:00','2023-01-08 09:24:00'),(211,'Add Detail Sample','Tambah Detail Sample Berhasil - YNM8085HDR1 - 5 Karung','success','plus',1,5,5,'2023-01-08 09:30:01','2023-01-08 09:30:01'),(212,'Delete Detail Sample','Hapus Detail Sample Berhasil - / ','warning','edit',1,5,5,'2023-01-08 09:31:34','2023-01-08 09:31:34'),(213,'Add Detail Sample','Tambah Detail Sample Berhasil - YNMBRHDR1 - 5 Karung','success','plus',1,5,5,'2023-01-08 09:32:31','2023-01-08 09:32:31'),(214,'Update Detail Sample','Update Detail Sample Berhasil - YNMBRHDR1/ 1','warning','edit',1,5,5,'2023-01-08 09:32:37','2023-01-08 09:32:37'),(215,'Update Detail Sample','Update Detail Sample Berhasil - YNMBRHDR1/ 2','warning','edit',1,5,5,'2023-01-08 09:32:40','2023-01-08 09:32:40'),(216,'Reset Detail Sample','Reset Detail Sample Berhasil - YNMBRHDR1/ 1','warning','edit',1,5,5,'2023-01-08 09:32:42','2023-01-08 09:32:42'),(217,'Reset Detail Sample','Reset Detail Sample Berhasil - YNMBRHDR1/ 2','warning','edit',1,5,5,'2023-01-08 09:32:44','2023-01-08 09:32:44'),(218,'Add Detail Sample','Tambah Detail Sample Berhasil - YNM8085HDR1 - 5 Karung','success','plus',1,5,5,'2023-01-08 09:33:59','2023-01-08 09:33:59'),(219,'Add Detail Sample','Tambah Detail Sample Berhasil - YNMBRHDR1 - 5 Karung','success','plus',1,5,5,'2023-01-08 09:35:40','2023-01-08 09:35:40'),(220,'Update Detail Sample','Update Detail Sample Berhasil - YNMBRHDR1/ 1','warning','edit',1,5,5,'2023-01-08 09:35:44','2023-01-08 09:35:44'),(221,'Reset Detail Sample','Reset Detail Sample Berhasil - YNMBRHDR1/ 1','warning','edit',1,5,5,'2023-01-08 09:35:46','2023-01-08 09:35:46'),(222,'Add Detail Sample','Tambah Detail Sample Berhasil - YNMBRHDR1 - 5 Karung','success','plus',1,5,5,'2023-01-08 09:37:14','2023-01-08 09:37:14'),(223,'Delete Detail Sample','Hapus Detail Sample Berhasil - / ','warning','edit',1,5,5,'2023-01-08 09:37:17','2023-01-08 09:37:17'),(224,'Add Detail Sample','Tambah Detail Sample Berhasil - YNM8085HDR1 - 5 Karung','success','plus',1,5,5,'2023-01-08 09:37:51','2023-01-08 09:37:51'),(225,'Delete Detail Sample','Hapus Detail Sample Berhasil - / ','warning','edit',1,5,5,'2023-01-08 09:37:54','2023-01-08 09:37:54'),(226,'Add Detail Sample','Tambah Detail Sample Berhasil - YNM8085HDR1 - 5 Karung','success','plus',1,5,5,'2023-01-08 09:39:24','2023-01-08 09:39:24'),(227,'Add Detail Sample','Tambah Detail Sample Berhasil - YNMBRHDR1 - 5 Karung','success','plus',1,5,5,'2023-01-08 09:41:17','2023-01-08 09:41:17'),(228,'Delete Detail Sample','Hapus Detail Sample Berhasil - YNMBRHDR1','warning','edit',1,5,5,'2023-01-08 09:43:02','2023-01-08 09:43:02'),(229,'Add Detail Sample','Tambah Detail Sample Berhasil - YNMBRHDR1 - 5 Karung','success','plus',1,5,5,'2023-01-08 09:44:49','2023-01-08 09:44:49'),(230,'Delete Detail Sample','Hapus Detail Sample Berhasil - YNMBRHDR1 - 5 Karung','danger','trash',1,5,5,'2023-01-08 09:44:53','2023-01-08 09:44:53'),(231,'Add Detail Sample','Tambah Detail Sample Berhasil - YNM8085HDR1 - 5 Karung','success','plus',1,5,5,'2023-01-08 09:45:40','2023-01-08 09:45:40'),(232,'Delete Detail Sample','Hapus Detail Sample Berhasil - YNM8085HDR1 - 5 Karung','danger','trash',1,5,5,'2023-01-08 09:45:57','2023-01-08 09:45:57');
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
INSERT INTO `label_details` VALUES (1,1,1,120.00,0.20,119.80,'X.NMSA.HDR.1/1','XNMSAHDR11',1,5,5,'2023-01-07 07:45:23','2023-01-07 08:10:07'),(2,1,2,130.00,0.20,129.80,'X.NMSA.HDR.1/2','XNMSAHDR12',1,5,5,'2023-01-07 07:45:45','2023-01-07 08:18:03'),(3,1,3,120.00,0.20,119.80,'X.NMSA.HDR.1/3','XNMSAHDR13',1,5,5,'2023-01-07 07:45:53','2023-01-07 08:18:13'),(4,1,4,150.00,0.20,149.80,'X.NMSA.HDR.1/4','XNMSAHDR14',0,5,5,'2023-01-07 07:46:02','2023-01-07 07:46:07'),(5,1,5,170.00,0.20,169.80,'X.NMSA.HDR.1/5','XNMSAHDR15',0,5,5,'2023-01-07 07:46:12','2023-01-07 07:46:17'),(6,1,6,120.00,0.20,119.80,'X.NMSA.HDR.1/6','XNMSAHDR16',0,5,5,'2023-01-07 07:54:42','2023-01-07 07:54:48'),(7,1,7,150.00,0.20,149.80,'X.NMSA.HDR.1/7','XNMSAHDR17',0,5,5,'2023-01-07 07:54:52','2023-01-07 07:54:56'),(9,1,8,120.00,0.20,119.80,'X.NMSA.HDR.1/8','XNMSAHDR18',0,5,5,'2023-01-07 07:55:59','2023-01-07 07:56:04'),(10,1,9,130.00,0.20,129.80,'X.NMSA.HDR.1/9','XNMSAHDR19',0,5,5,'2023-01-07 07:56:10','2023-01-07 07:56:14'),(11,1,10,150.00,0.20,149.80,'X.NMSA.HDR.1/10','XNMSAHDR110',0,5,5,'2023-01-07 07:56:21','2023-01-07 07:56:36'),(12,1,11,140.00,0.20,139.80,'X.NMSA.HDR.1/11','XNMSAHDR111',0,5,5,'2023-01-07 07:56:39','2023-01-07 07:56:52');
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
  `berat_estimasi` double(10,2) NOT NULL,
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
INSERT INTO `labels` VALUES (1,'X.NMSA.HDR.1','XNMSAHDR1',1500.00,'1',1,1,1,5,5,'2023-01-07 07:45:05','2023-01-07 07:45:05');
/*!40000 ALTER TABLE `labels` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lines`
--

DROP TABLE IF EXISTS `lines`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `lines` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `line` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lines`
--

LOCK TABLES `lines` WRITE;
/*!40000 ALTER TABLE `lines` DISABLE KEYS */;
INSERT INTO `lines` VALUES (1,'A',1,5,5,'2023-01-05 14:25:04','2023-01-05 14:25:04'),(2,'B',1,5,5,'2023-01-05 14:25:09','2023-01-05 14:25:09'),(3,'C',1,5,5,'2023-01-05 14:25:12','2023-01-05 14:25:12'),(4,'D',1,5,5,'2023-01-05 14:25:15','2023-01-05 14:25:15');
/*!40000 ALTER TABLE `lines` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menu_accesses`
--

LOCK TABLES `menu_accesses` WRITE;
/*!40000 ALTER TABLE `menu_accesses` DISABLE KEYS */;
INSERT INTO `menu_accesses` VALUES (1,'Supervisor','SUP','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2023-01-05 06:23:04','2023-01-05 06:23:04'),(2,'Supervisor Produksi','SP','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2023-01-05 06:23:04','2023-01-05 06:23:04'),(3,'Super Admin','SA','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2023-01-05 06:23:04','2023-01-05 06:23:04'),(4,'Finance','FIN','Kedatangan Bahan Baku',1,1,1,'2023-01-05 06:23:04','2023-01-05 06:23:04'),(5,'Direktur Utama','DU','Kedatangan Bahan Baku',1,1,1,'2023-01-05 06:23:04','2023-01-05 06:23:04'),(6,'Manager Operasional','MO','Kedatangan Bahan Baku',1,1,1,'2023-01-05 06:23:04','2023-01-05 06:23:04'),(7,'HRD','HRD','Kedatangan Bahan Baku',1,1,1,'2023-01-05 06:23:04','2023-01-05 06:23:04'),(8,'Auditor','AUD','Kedatangan Bahan Baku',1,1,1,'2023-01-05 06:23:04','2023-01-05 06:23:04'),(9,'Kepala Warehouse','KWH','Kedatangan Bahan Baku',1,1,1,'2023-01-05 06:23:04','2023-01-05 06:23:04'),(10,'Admin Warehouse','AWH','Kedatangan Bahan Baku',1,1,1,'2023-01-05 06:23:04','2023-01-05 06:23:04'),(11,'Kepala Produksi','KP','Kedatangan Bahan Baku',1,1,1,'2023-01-05 06:23:04','2023-01-05 06:23:04'),(12,'Admin Produksi','AP','Kedatangan Bahan Baku',1,1,1,'2023-01-05 06:23:04','2023-01-05 06:23:04'),(13,'Karyawan Buruh','KB','Transfer Produksi,Cracking',1,1,1,'2023-01-05 06:23:04','2023-01-05 06:23:04'),(14,'Kepala Quality Control','KQC','Transfer Produksi,Cracking',1,1,1,'2023-01-05 06:23:04','2023-01-05 06:23:04'),(15,'Staff Quality Control','SQC','Transfer Produksi,Cracking',1,1,1,'2023-01-05 06:23:04','2023-01-05 06:23:04');
/*!40000 ALTER TABLE `menu_accesses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `methal_detector_details`
--

DROP TABLE IF EXISTS `methal_detector_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `methal_detector_details` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_pallet_production` bigint(20) DEFAULT NULL,
  `id_methal_detector` bigint(20) NOT NULL,
  `id_plug_sample` bigint(20) NOT NULL,
  `id_plug_sample_detail` bigint(20) NOT NULL,
  `id_ultraviolet` bigint(20) NOT NULL,
  `status_sack` bigint(20) NOT NULL,
  `status_sample` bigint(20) NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `methal_detector_details`
--

LOCK TABLES `methal_detector_details` WRITE;
/*!40000 ALTER TABLE `methal_detector_details` DISABLE KEYS */;
/*!40000 ALTER TABLE `methal_detector_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `methal_detectors`
--

DROP TABLE IF EXISTS `methal_detectors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `methal_detectors` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_pallet_production` bigint(20) NOT NULL,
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
-- Dumping data for table `methal_detectors`
--

LOCK TABLES `methal_detectors` WRITE;
/*!40000 ALTER TABLE `methal_detectors` DISABLE KEYS */;
/*!40000 ALTER TABLE `methal_detectors` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_resets_table',1),(3,'2014_10_12_200000_add_two_factor_columns_to_users_table',1),(4,'2019_08_19_000000_create_failed_jobs_table',1),(5,'2019_12_14_000001_create_personal_access_tokens_table',1),(6,'2022_03_30_122740_create_activity_log_table',1),(7,'2022_03_30_122741_add_event_column_to_activity_log_table',1),(8,'2022_03_30_122742_add_batch_uuid_column_to_activity_log_table',1),(9,'2022_07_17_161027_create_labels_table',1),(10,'2022_07_17_161046_create_label_details_table',1),(11,'2022_07_17_161305_create_websites_table',1),(12,'2022_07_17_161312_create_raw_materials_table',1),(13,'2022_07_17_161321_create_productions_table',1),(14,'2022_07_17_161353_create_transactions_table',1),(15,'2022_07_17_161412_create_suppliers_table',1),(16,'2022_07_17_161449_create_reports_table',1),(17,'2022_07_17_161507_create_crackings_table',1),(18,'2022_07_17_161536_create_histories_table',1),(19,'2022_07_17_161543_create_menu_accesses_table',1),(20,'2022_07_22_003213_create_production_details_table',1),(21,'2022_08_09_223450_create_sack_weights_table',1),(22,'2022_08_12_220044_create_pre_crackings_table',1),(23,'2022_08_12_220136_create_share_lines_table',1),(24,'2022_08_19_182812_create_sortings_table',1),(25,'2022_08_19_182904_create_cuttings_table',1),(26,'2022_08_19_183026_create_work_in_progress_table',1),(27,'2022_08_19_183108_create_rapid_tests_table',1),(28,'2022_08_19_183333_create_ultraviolets_table',1),(29,'2022_08_30_232512_create_reprocesses_table',1),(30,'2022_08_30_232645_create_pallet_productions_table',1),(31,'2022_08_30_232725_create_pallet_warehouses_table',1),(32,'2022_09_07_203812_create_shifts_table',1),(33,'2022_09_07_203908_create_lines_table',1),(34,'2022_09_07_204017_create_methal_detectors_table',1),(35,'2022_09_07_204123_create_rackings_table',1),(36,'2022_09_15_005125_create_work_in_progress_details_table',1),(37,'2022_12_09_134904_create_rapid_test_details_table',1),(38,'2022_12_09_134921_create_methal_detector_details_table',1),(39,'2022_12_29_131945_create_plug_samples_table',1),(40,'2022_12_29_132004_create_plug_sample_details_table',1),(41,'2022_12_29_132025_create_racking_details_table',1),(42,'2022_12_29_132041_create_authority_products_table',1),(43,'2022_12_29_132057_create_authority_product_details_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pallet_productions`
--

DROP TABLE IF EXISTS `pallet_productions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pallet_productions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `pallet_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pallet_code_barcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pallet_content` int(11) DEFAULT NULL,
  `status` int(11) NOT NULL,
  `status_sample` int(11) DEFAULT NULL,
  `status_methal_detector` int(11) DEFAULT NULL,
  `status_rapid_test` int(11) DEFAULT NULL,
  `status_racking` int(11) DEFAULT NULL,
  `status_authority_product` int(11) DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pallet_productions`
--

LOCK TABLES `pallet_productions` WRITE;
/*!40000 ALTER TABLE `pallet_productions` DISABLE KEYS */;
INSERT INTO `pallet_productions` VALUES (1,'P/1','P1',0,1,NULL,1,1,NULL,NULL,5,5,'2023-01-05 14:26:20','2023-01-05 14:26:20'),(2,'P/2','P2',0,1,1,1,1,NULL,NULL,5,5,'2023-01-05 14:27:22','2023-01-05 14:27:22'),(3,'P/3','P3',0,1,1,1,1,NULL,NULL,5,5,'2023-01-05 14:27:26','2023-01-05 14:27:26'),(4,'P/4','P4',0,1,1,1,1,NULL,NULL,5,5,'2023-01-05 14:27:38','2023-01-05 14:27:38');
/*!40000 ALTER TABLE `pallet_productions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pallet_warehouses`
--

DROP TABLE IF EXISTS `pallet_warehouses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pallet_warehouses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pallet_warehouses`
--

LOCK TABLES `pallet_warehouses` WRITE;
/*!40000 ALTER TABLE `pallet_warehouses` DISABLE KEYS */;
/*!40000 ALTER TABLE `pallet_warehouses` ENABLE KEYS */;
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
-- Table structure for table `plug_sample_details`
--

DROP TABLE IF EXISTS `plug_sample_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `plug_sample_details` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_plug_sample` bigint(20) NOT NULL,
  `id_ultraviolet` bigint(20) DEFAULT NULL,
  `label_sample` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_bagian` int(11) NOT NULL,
  `berat_sampel` float(10,2) DEFAULT NULL,
  `sampel` double(10,2) DEFAULT NULL,
  `hasil_sampel` double(10,2) DEFAULT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=81 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `plug_sample_details`
--

LOCK TABLES `plug_sample_details` WRITE;
/*!40000 ALTER TABLE `plug_sample_details` DISABLE KEYS */;
/*!40000 ALTER TABLE `plug_sample_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `plug_samples`
--

DROP TABLE IF EXISTS `plug_samples`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `plug_samples` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `shift` bigint(20) NOT NULL,
  `date_sample` date NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `plug_samples`
--

LOCK TABLES `plug_samples` WRITE;
/*!40000 ALTER TABLE `plug_samples` DISABLE KEYS */;
INSERT INTO `plug_samples` VALUES (10,1,'2023-01-07',0,5,5,'2023-01-07 13:57:27','2023-01-07 13:57:27');
/*!40000 ALTER TABLE `plug_samples` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `production_details`
--

LOCK TABLES `production_details` WRITE;
/*!40000 ALTER TABLE `production_details` DISABLE KEYS */;
INSERT INTO `production_details` VALUES (1,1,1,1,119.00,0.20,119.80,118.80,1.00,1,5,5,'2023-01-07 08:10:07','2023-01-07 08:18:59'),(2,1,1,2,129.00,0.20,129.80,128.80,1.00,1,5,5,'2023-01-07 08:18:03','2023-01-07 08:19:16'),(3,1,1,3,119.00,0.20,119.80,118.80,1.00,1,5,5,'2023-01-07 08:18:13','2023-01-07 08:19:09');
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
INSERT INTO `productions` VALUES (1,'2023-01-07',1,1,3,1,5,5,'2023-01-07 08:09:28','2023-01-07 08:09:28');
/*!40000 ALTER TABLE `productions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `racking_details`
--

DROP TABLE IF EXISTS `racking_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `racking_details` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_pallet_production` bigint(20) DEFAULT NULL,
  `id_racking` bigint(20) NOT NULL,
  `id_methal_detector` bigint(20) NOT NULL,
  `id_metal_detector_detail` bigint(20) NOT NULL,
  `id_plug_sample` bigint(20) NOT NULL,
  `id_plug_sample_detail` bigint(20) NOT NULL,
  `id_ultraviolet` bigint(20) NOT NULL,
  `status_sack` bigint(20) NOT NULL,
  `status_merge` bigint(20) NOT NULL,
  `id_merger_to_pallet` bigint(20) NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `racking_details`
--

LOCK TABLES `racking_details` WRITE;
/*!40000 ALTER TABLE `racking_details` DISABLE KEYS */;
/*!40000 ALTER TABLE `racking_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rackings`
--

DROP TABLE IF EXISTS `rackings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rackings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_pallet_production` bigint(20) NOT NULL,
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
-- Dumping data for table `rackings`
--

LOCK TABLES `rackings` WRITE;
/*!40000 ALTER TABLE `rackings` DISABLE KEYS */;
/*!40000 ALTER TABLE `rackings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rapid_test_details`
--

DROP TABLE IF EXISTS `rapid_test_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rapid_test_details` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rapid_test_details`
--

LOCK TABLES `rapid_test_details` WRITE;
/*!40000 ALTER TABLE `rapid_test_details` DISABLE KEYS */;
/*!40000 ALTER TABLE `rapid_test_details` ENABLE KEYS */;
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
  `produk_bahan_baku` text COLLATE utf8mb4_unicode_ci NOT NULL,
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
INSERT INTO `raw_materials` VALUES (1,1,'NMSA','Nutmeg In Shell A','Nutmeg Bwp,Jamur Abcd Visual,Jamur Bwp Visual,Jamur Ss Visual,Shell Of Nutmeg,Kulit Tempel,Debu Shell,Nutmeg Abcd,Nutmeg Ss,Nutmeg 80-85',1,5,5,'2023-01-05 14:29:45','2023-01-05 14:30:10');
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
-- Table structure for table `reprocesses`
--

DROP TABLE IF EXISTS `reprocesses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reprocesses` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_production` bigint(20) NOT NULL,
  `id_label` bigint(20) NOT NULL,
  `id_share_line` bigint(20) NOT NULL,
  `no_bagian` bigint(20) NOT NULL,
  `no_urut` bigint(20) NOT NULL,
  `produk_bahan_baku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `berat_bruto_reproses` double(10,2) NOT NULL,
  `berat_keranjang_reproses` double(10,2) NOT NULL,
  `berat_netto_reproses` double(10,2) NOT NULL,
  `susut_reproses` double(10,2) DEFAULT NULL,
  `total_reproses` int(11) DEFAULT NULL,
  `transfer_finish_sorting` int(11) DEFAULT NULL,
  `transfer_reject_sorting` int(11) DEFAULT NULL,
  `status_sorting` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reprocesses`
--

LOCK TABLES `reprocesses` WRITE;
/*!40000 ALTER TABLE `reprocesses` DISABLE KEYS */;
/*!40000 ALTER TABLE `reprocesses` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sack_weights`
--

LOCK TABLES `sack_weights` WRITE;
/*!40000 ALTER TABLE `sack_weights` DISABLE KEYS */;
INSERT INTO `sack_weights` VALUES (1,0.20,1,5,5,'2023-01-05 14:27:47','2023-01-05 14:27:47'),(2,0.50,1,5,5,'2023-01-05 14:27:53','2023-01-05 14:27:53'),(3,0.75,1,5,5,'2023-01-05 14:28:00','2023-01-05 14:28:00'),(4,1.00,1,5,5,'2023-01-05 14:28:03','2023-01-05 14:28:03'),(5,2.00,1,5,5,'2023-01-05 14:28:07','2023-01-05 14:28:07');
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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `share_lines`
--

LOCK TABLES `share_lines` WRITE;
/*!40000 ALTER TABLE `share_lines` DISABLE KEYS */;
INSERT INTO `share_lines` VALUES (1,1,1,'A',1,'2,3',5,1,1,5,5,'2023-01-07 08:20:16','2023-01-07 08:20:16');
/*!40000 ALTER TABLE `share_lines` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shifts`
--

DROP TABLE IF EXISTS `shifts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `shifts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `shift` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `work_hour_first` time NOT NULL,
  `work_hour_last` time NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shifts`
--

LOCK TABLES `shifts` WRITE;
/*!40000 ALTER TABLE `shifts` DISABLE KEYS */;
INSERT INTO `shifts` VALUES (1,'Shift 1','07:00:00','12:00:00',1,5,5,'2023-01-05 14:23:32','2023-01-05 14:24:09'),(2,'Shift 2','12:00:00','17:00:00',1,5,5,'2023-01-05 14:24:28','2023-01-05 14:24:28'),(3,'Shift 3','19:00:00','00:00:00',1,5,5,'2023-01-05 14:24:48','2023-01-05 14:24:48');
/*!40000 ALTER TABLE `shifts` ENABLE KEYS */;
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
  `no_urut` bigint(20) NOT NULL,
  `produk_bahan_baku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `berat_bruto_sorting` double(10,2) NOT NULL,
  `berat_keranjang_sorting` double(10,2) NOT NULL,
  `berat_netto_sorting` double(10,2) NOT NULL,
  `susut_sorting` double(10,2) DEFAULT NULL,
  `total_reproses` int(11) DEFAULT NULL,
  `status_sorting` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sortings`
--

LOCK TABLES `sortings` WRITE;
/*!40000 ALTER TABLE `sortings` DISABLE KEYS */;
INSERT INTO `sortings` VALUES (1,1,1,1,1,1,'Nutmeg Bwp',20.00,1.00,19.00,33.80,0,1,1,5,5,'2023-01-07 08:21:31','2023-01-07 08:25:49'),(2,1,1,1,1,2,'Nutmeg Abcd',20.00,1.00,19.00,33.80,0,1,3,5,5,'2023-01-07 08:21:31','2023-01-07 09:02:03'),(4,1,1,1,1,4,'Nutmeg 80-85',20.00,1.00,19.00,33.80,0,1,3,5,5,'2023-01-07 08:21:31','2023-01-07 09:01:47'),(5,1,1,1,1,5,'Shell Of Nutmeg',20.00,1.00,19.00,33.80,0,1,0,5,5,'2023-01-07 08:21:31','2023-01-07 08:25:49'),(6,1,1,1,1,1,'Nutmeg Ss',10.00,1.00,9.00,33.80,0,1,3,5,5,'2023-01-07 08:25:37','2023-01-07 09:17:32');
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
INSERT INTO `suppliers` VALUES (1,'Hendra','HDR',1,1,5,5,'2023-01-05 14:25:40','2023-01-05 14:25:40');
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
  `id_share_line` bigint(20) DEFAULT NULL,
  `no_bagian` bigint(20) NOT NULL,
  `produk_bahan_baku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `berat_bruto_ultraviolet` double(10,2) NOT NULL,
  `berat_keranjang_ultraviolet` double(10,2) NOT NULL,
  `berat_netto_ultraviolet` double(10,2) NOT NULL,
  `susut_ultraviolet` double(10,2) NOT NULL,
  `status_sorting` int(11) NOT NULL,
  `status_final` int(11) DEFAULT NULL,
  `total_berat` double(10,2) DEFAULT NULL,
  `ketentuan_karung` double(10,2) DEFAULT NULL,
  `hasil_bagi_karung` int(11) DEFAULT NULL,
  `sisa_hasil_berat` double(10,2) DEFAULT NULL,
  `sisa_hasil_berat_sh` double(10,2) DEFAULT NULL,
  `produk_awal` bigint(20) DEFAULT NULL,
  `produk_akhir` bigint(20) DEFAULT NULL,
  `metode` int(11) DEFAULT NULL,
  `status_ultraviolet` int(11) NOT NULL,
  `label_ultraviolet` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_ultraviolet_barcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_sample` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int(11) NOT NULL,
  `status_sample` int(11) DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ultraviolets`
--

LOCK TABLES `ultraviolets` WRITE;
/*!40000 ALTER TABLE `ultraviolets` DISABLE KEYS */;
INSERT INTO `ultraviolets` VALUES (19,1,1,1,1,'Nutmeg Broken',18.00,1.00,17.00,1.00,1,1,18.00,10.04,5,6.96,6.96,NULL,NULL,NULL,0,'Y.NMBR.HDR.1/070123/Ai.1','YNMBRHDR1070123Ai1','YNMBRHDR1',0,0,5,5,'2023-01-07 09:01:40','2023-01-08 09:44:53'),(20,1,1,1,1,'Jamur UV Nutmeg Broken',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-07 09:01:40','2023-01-07 09:01:40'),(21,1,1,1,2,'Nutmeg 80-85',19.00,1.00,18.00,1.00,1,1,19.00,10.04,5,7.96,7.96,NULL,NULL,NULL,0,'Y.NM8085.HDR.1/070123/Ai.1','YNM8085HDR1070123Ai1','YNM8085HDR1',0,0,5,5,'2023-01-07 09:01:47','2023-01-08 09:45:57'),(22,1,1,1,2,'Jamur UV Nutmeg 80-85',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-07 09:01:47','2023-01-07 09:01:47'),(23,1,1,1,3,'Nutmeg Abcd',19.00,1.00,18.00,1.00,1,1,19.00,10.04,1,7.96,7.96,NULL,NULL,NULL,0,'Y.NMABCD.HDR.1/070123/Ai.1','YNMABCDHDR1070123Ai1','YNMABCDHDR1',0,0,5,5,'2023-01-07 09:02:03','2023-01-07 09:03:08'),(24,1,1,1,3,'Jamur UV Nutmeg Abcd',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-07 09:02:03','2023-01-07 09:02:03'),(29,1,1,1,4,'Nutmeg Ss',9.00,1.00,8.00,1.00,1,1,9.00,8.00,1,8.00,8.00,NULL,NULL,NULL,0,'Y.NMSS.HDR.1/070123/Ai.1','YNMSSHDR1070123Ai1','YNMSSHDR1',0,0,5,5,'2023-01-07 09:17:31','2023-01-07 09:19:12'),(30,1,1,1,4,'Jamur UV Nutmeg Ss',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-07 09:17:32','2023-01-07 09:17:32');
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator',NULL,NULL,NULL,1,'SA','administrator@gmail.com',NULL,'$2y$10$8fojUY5uFo45U.53SW9mdOqwEf.b3v18C95GZNN.5D253cV/x6rOO',NULL,NULL,NULL,1,1,NULL,'2023-01-05 06:23:03','2023-01-05 06:23:03'),(2,'Developer',NULL,NULL,NULL,1,'SA','developer@gmail.com',NULL,'$2y$10$H2cESsKMxpAhbEhQODUtVe191OaUzMpWgzTOlFnaDy5DDzg.QaqYa',NULL,NULL,NULL,2,2,NULL,'2023-01-05 06:23:03','2023-01-05 06:23:03'),(3,'Programmer',NULL,NULL,NULL,1,'SA','programmer@gmail.com',NULL,'$2y$10$JB3hAGKWr3HOmSfxkJK0BuGk29aw08PppTWAs2Iwu9Iqe4Pnz.1Km',NULL,NULL,NULL,3,3,NULL,'2023-01-05 06:23:04','2023-01-05 06:23:04'),(4,'User',NULL,NULL,NULL,0,'FIN','user@gmail.com',NULL,'$2y$10$lOZrPO6bVyQj6yAdRymi4OZGMcaCX4MXYlblo3hNyTwnhEUJUz8di',NULL,NULL,NULL,4,4,NULL,'2023-01-05 06:23:04','2023-01-05 06:23:04'),(5,'Akbar Bintang Mahendra',NULL,NULL,NULL,1,'SA','akbarbintangmahendra@gmail.com',NULL,'$2y$10$nrxXk7tGH2G9uXZTSRxqle0FZur0l4g1jB2mShPUCgFDVhGFkTTQW',NULL,NULL,NULL,5,5,'fsYTNA8FTJa6PkkTKmjHQp1rTsoAb6RCillU5fHvptBx4yZVxdfV0RlS7kqZ','2023-01-05 06:23:04','2023-01-05 06:23:04');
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
  `id_pallet_production` bigint(20) NOT NULL,
  `id_ultraviolet` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_karung` int(11) NOT NULL,
  `max_contains` int(11) NOT NULL,
  `status_contains` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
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

--
-- Table structure for table `work_in_progress_details`
--

DROP TABLE IF EXISTS `work_in_progress_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `work_in_progress_details` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_work_in_progress` bigint(20) NOT NULL,
  `id_pallet_production` bigint(20) NOT NULL,
  `id_ultraviolet` bigint(20) NOT NULL,
  `label_wip` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `shift` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_bagian` int(11) NOT NULL,
  `sampel` double(10,2) NOT NULL,
  `hasil_sampel` double(10,2) NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `work_in_progress_details`
--

LOCK TABLES `work_in_progress_details` WRITE;
/*!40000 ALTER TABLE `work_in_progress_details` DISABLE KEYS */;
/*!40000 ALTER TABLE `work_in_progress_details` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2023-01-08 16:51:21
