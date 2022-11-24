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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `crackings`
--

LOCK TABLES `crackings` WRITE;
/*!40000 ALTER TABLE `crackings` DISABLE KEYS */;
INSERT INTO `crackings` VALUES (4,1,1,1,0.00,0.00,99.00,0.20,99.00,99.80,0.00,1.00,'0','0',1,5,5,'2022-11-14 16:19:08','2022-11-14 16:20:51'),(5,1,1,3,0.00,0.00,123.00,0.20,123.00,124.80,0.00,2.00,'0','0',1,5,5,'2022-11-14 16:19:52','2022-11-14 17:02:51'),(6,1,1,2,0.00,0.00,119.00,0.20,119.00,119.80,0.00,1.00,'0','0',1,5,5,'2022-11-14 16:20:07','2022-11-14 16:42:38');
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
) ENGINE=InnoDB AUTO_INCREMENT=960 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `histories`
--

LOCK TABLES `histories` WRITE;
/*!40000 ALTER TABLE `histories` DISABLE KEYS */;
INSERT INTO `histories` VALUES (1,'Register','Pendaftaran Akun berhasil','success','user-add',1,1,1,'2022-11-14 15:43:11','2022-11-14 15:43:11'),(2,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,1,1,'2022-11-14 15:43:11','2022-11-14 15:43:11'),(3,'Register','Pendaftaran Akun berhasil','success','user-add',1,2,2,'2022-11-14 15:43:11','2022-11-14 15:43:11'),(4,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,2,2,'2022-11-14 15:43:12','2022-11-14 15:43:12'),(5,'Register','Pendaftaran Akun berhasil','success','user-add',1,3,3,'2022-11-14 15:43:12','2022-11-14 15:43:12'),(6,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,3,3,'2022-11-14 15:43:12','2022-11-14 15:43:12'),(7,'Register','Pendaftaran Akun berhasil','success','user-add',1,4,4,'2022-11-14 15:43:12','2022-11-14 15:43:12'),(8,'Unconfirm User','Akun Anda belum diverifikasi','danger','user-remove',1,4,4,'2022-11-14 15:43:12','2022-11-14 15:43:12'),(9,'Register','Pendaftaran Akun berhasil','success','user-add',1,5,5,'2022-11-14 15:43:12','2022-11-14 15:43:12'),(10,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,5,5,'2022-11-14 15:43:12','2022-11-14 15:43:12'),(11,'Add Raw Materials','Tambah Bahan Baku: NMSA - Nutmeg In Shell A','success','plus',1,5,5,'2022-11-14 15:46:14','2022-11-14 15:46:14'),(12,'Add Sack Weight','Tambah Berat Sak - 0.2 Kg','success','plus',1,5,5,'2022-11-14 15:46:35','2022-11-14 15:46:35'),(13,'Add Pallet Production','Tambah Pallet pada P/1','success','plus',1,5,5,'2022-11-14 15:46:42','2022-11-14 15:46:42'),(14,'Add Shift','Tambah Shift 1, dengan Jam Kerja: 07:00 - 13:00','success','plus',1,5,5,'2022-11-14 15:46:56','2022-11-14 15:46:56'),(15,'Update Shift','Update Shift 1, dengan Jam Kerja: 07:00:00 - 12:00','warning','edit',1,5,5,'2022-11-14 15:47:37','2022-11-14 15:47:37'),(16,'Add Shift','Tambah Shift 2, dengan Jam Kerja: 12:00 - 17:00','success','plus',1,5,5,'2022-11-14 15:48:07','2022-11-14 15:48:07'),(17,'Add Shift','Tambah Shift 3, dengan Jam Kerja: 17:00 - 23:00','success','plus',1,5,5,'2022-11-14 15:48:17','2022-11-14 15:48:17'),(18,'Update Shift','Update Shift 3, dengan Jam Kerja: 17:00:00 - 22:00','warning','edit',1,5,5,'2022-11-14 15:48:28','2022-11-14 15:48:28'),(19,'Add Lines','Tambah Line A','success','plus',1,5,5,'2022-11-14 15:48:35','2022-11-14 15:48:35'),(20,'Add Lines','Tambah Line B','success','plus',1,5,5,'2022-11-14 15:48:38','2022-11-14 15:48:38'),(21,'Add Lines','Tambah Line C','success','plus',1,5,5,'2022-11-14 15:48:40','2022-11-14 15:48:40'),(22,'Add Supplier','Tambah Supplier: HENDRA - Hendra','success','plus',1,5,5,'2022-11-14 15:48:52','2022-11-14 15:48:52'),(23,'Add Label','Tambah Label Berhasil - X.NMSA.HENDRA.1','success','plus',1,5,5,'2022-11-14 15:49:06','2022-11-14 15:49:06'),(24,'Add Detail Label','Tambah Detail Label - X.NMSA.HENDRA.1/1','success','plus',1,5,5,'2022-11-14 15:49:29','2022-11-14 15:49:29'),(25,'Update Detail Label','Update Detail Label - X.NMSA.HENDRA.1/1','warning','edit',1,5,5,'2022-11-14 15:49:41','2022-11-14 15:49:41'),(26,'Print Detail Label','Print Detail Label - X.NMSA.HENDRA.1/1','info','printer-fill',1,5,5,'2022-11-14 15:49:42','2022-11-14 15:49:42'),(27,'Add Detail Label','Tambah Detail Label - X.NMSA.HENDRA.1/2','success','plus',1,5,5,'2022-11-14 15:49:44','2022-11-14 15:49:44'),(28,'Update Detail Label','Update Detail Label - X.NMSA.HENDRA.1/2','warning','edit',1,5,5,'2022-11-14 15:49:50','2022-11-14 15:49:50'),(29,'Print Detail Label','Print Detail Label - X.NMSA.HENDRA.1/2','info','printer-fill',1,5,5,'2022-11-14 15:49:51','2022-11-14 15:49:51'),(30,'Add Detail Label','Tambah Detail Label - X.NMSA.HENDRA.1/3','success','plus',1,5,5,'2022-11-14 15:49:53','2022-11-14 15:49:53'),(31,'Update Detail Label','Update Detail Label - X.NMSA.HENDRA.1/3','warning','edit',1,5,5,'2022-11-14 15:50:04','2022-11-14 15:50:04'),(32,'Print Detail Label','Print Detail Label - X.NMSA.HENDRA.1/3','info','printer-fill',1,5,5,'2022-11-14 15:50:05','2022-11-14 15:50:05'),(33,'Add Detail Label','Tambah Detail Label - X.NMSA.HENDRA.1/4','success','plus',1,5,5,'2022-11-14 15:50:08','2022-11-14 15:50:08'),(34,'Delete Detail Label','Hapus Detail Label - X.NMSA.HENDRA.1/4','danger','trash',1,5,5,'2022-11-14 15:50:14','2022-11-14 15:50:14'),(35,'Edit Label','Update Label Berhasil - X.NMSA.HENDRA.1','warning','edit',1,5,5,'2022-11-14 15:50:30','2022-11-14 15:50:30'),(36,'Add Transfer Production','Tambah Transfer Produksi. X.NMSA.HENDRA.1 - 2022-11-14','success','plus',1,5,5,'2022-11-14 15:51:21','2022-11-14 15:51:21'),(37,'Add Transfer Production','Tambah Transfer Produksi - X.NMSA.HENDRA.1 - 1','success','plus',1,5,5,'2022-11-14 15:51:53','2022-11-14 15:51:53'),(38,'Update Label Detail','Update Label Detail - X.NMSA.HENDRA.1 - 1','warning','edit',1,5,5,'2022-11-14 15:51:53','2022-11-14 15:51:53'),(39,'Add Transfer Production','Tambah Transfer Produksi - X.NMSA.HENDRA.1 - 2','success','plus',1,5,5,'2022-11-14 15:52:04','2022-11-14 15:52:04'),(40,'Update Label Detail','Update Label Detail - X.NMSA.HENDRA.1 - 2','warning','edit',1,5,5,'2022-11-14 15:52:04','2022-11-14 15:52:04'),(41,'Add Transfer Production','Tambah Transfer Produksi - X.NMSA.HENDRA.1 - 3','success','plus',1,5,5,'2022-11-14 15:52:15','2022-11-14 15:52:15'),(42,'Update Label Detail','Update Label Detail - X.NMSA.HENDRA.1 - 3','warning','edit',1,5,5,'2022-11-14 15:52:15','2022-11-14 15:52:15'),(43,'Update Transfer Production','Update Transfer Produksi - X.NMSA.HENDRA.1 - 1','warning','edit',1,5,5,'2022-11-14 15:52:40','2022-11-14 15:52:40'),(44,'Save Cracking','Simpan Cracking - X.NMSA.HENDRA.1 - 1','success','plus',1,5,5,'2022-11-14 15:52:40','2022-11-14 15:52:40'),(45,'Update Transfer Production','Update Transfer Produksi - X.NMSA.HENDRA.1 - 2','warning','edit',1,5,5,'2022-11-14 15:52:52','2022-11-14 15:52:52'),(46,'Save Cracking','Simpan Cracking - X.NMSA.HENDRA.1 - 2','success','plus',1,5,5,'2022-11-14 15:52:52','2022-11-14 15:52:52'),(47,'Update Transfer Production','Update Transfer Produksi - X.NMSA.HENDRA.1 - 3','warning','edit',1,5,5,'2022-11-14 15:53:04','2022-11-14 15:53:04'),(48,'Save Cracking','Simpan Cracking - X.NMSA.HENDRA.1 - 3','success','plus',1,5,5,'2022-11-14 15:53:04','2022-11-14 15:53:04'),(49,'Add Share Line','Tambah Share Line - X.NMSA.HENDRA.1','success','plus',1,5,5,'2022-11-14 15:54:50','2022-11-14 15:54:50'),(50,'Add Share Line','Tambah Share Line - X.NMSA.HENDRA.1','success','plus',1,5,5,'2022-11-14 15:54:58','2022-11-14 15:54:58'),(51,'Add Share Line','Tambah Share Line - X.NMSA.HENDRA.1','success','plus',1,5,5,'2022-11-14 15:55:05','2022-11-14 15:55:05'),(52,'Delete Share Line','Hapus Share Line Berhasil - Line C, Label X.NMSA.HENDRA.1','danger','trash',1,5,5,'2022-11-14 15:55:13','2022-11-14 15:55:13'),(53,'Add Share Line','Tambah Share Line - X.NMSA.HENDRA.1','success','plus',1,5,5,'2022-11-14 15:55:36','2022-11-14 15:55:36'),(54,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 1 - Nutmeg Bwp','success','plus',1,5,5,'2022-11-14 15:56:43','2022-11-14 15:56:43'),(55,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 1 - Shell Of Nutmeg','success','plus',1,5,5,'2022-11-14 15:56:43','2022-11-14 15:56:43'),(56,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 1 - Nutmeg 80-85','success','plus',1,5,5,'2022-11-14 15:56:43','2022-11-14 15:56:43'),(57,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 1 - Nutmeg Ss','success','plus',1,5,5,'2022-11-14 15:56:43','2022-11-14 15:56:43'),(58,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 1 - Nutmeg Abcd','success','plus',1,5,5,'2022-11-14 15:56:43','2022-11-14 15:56:43'),(59,'Update Cracking','Update Cracking - X.NMSA.HENDRA.1 - 1','warning','edit',1,5,5,'2022-11-14 15:56:43','2022-11-14 15:56:43'),(60,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 1 - Jamur Abcd Visual','success','plus',1,5,5,'2022-11-14 15:57:17','2022-11-14 15:57:17'),(61,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 1 - Jamur Bwp Visual','success','plus',1,5,5,'2022-11-14 15:57:17','2022-11-14 15:57:17'),(62,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 1 - Jamur Ss Visual','success','plus',1,5,5,'2022-11-14 15:57:17','2022-11-14 15:57:17'),(63,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 1 - Kulit Tempel','success','plus',1,5,5,'2022-11-14 15:57:17','2022-11-14 15:57:17'),(64,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 1 - Debu Shell','success','plus',1,5,5,'2022-11-14 15:57:17','2022-11-14 15:57:17'),(65,'Update Cracking','Update Cracking - X.NMSA.HENDRA.1 - 1','warning','edit',1,5,5,'2022-11-14 15:57:17','2022-11-14 15:57:17'),(66,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 1 - Nutmeg Bwp','warning','edit',1,5,5,'2022-11-14 16:11:14','2022-11-14 16:11:14'),(67,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 1 - Nutmeg Ss','warning','edit',1,5,5,'2022-11-14 16:11:19','2022-11-14 16:11:19'),(68,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 1 - Shell Of Nutmeg','warning','edit',1,5,5,'2022-11-14 16:11:28','2022-11-14 16:11:28'),(69,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 1 - Nutmeg Abcd','warning','edit',1,5,5,'2022-11-14 16:11:33','2022-11-14 16:11:33'),(70,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 1 - Nutmeg 80-85','warning','edit',1,5,5,'2022-11-14 16:11:37','2022-11-14 16:11:37'),(71,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 1 - Jamur Abcd Visual','warning','edit',1,5,5,'2022-11-14 16:12:01','2022-11-14 16:12:01'),(72,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 1 - Kulit Tempel','warning','edit',1,5,5,'2022-11-14 16:12:09','2022-11-14 16:12:09'),(73,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 1 - Debu Shell','warning','edit',1,5,5,'2022-11-14 16:12:17','2022-11-14 16:12:17'),(74,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 1 - Jamur Ss Visual','warning','edit',1,5,5,'2022-11-14 16:12:39','2022-11-14 16:12:39'),(75,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 1 - Jamur Bwp Visual','warning','edit',1,5,5,'2022-11-14 16:12:44','2022-11-14 16:12:44'),(76,'Delete Sortir','Delete Sortir - X.NMSA.HENDRA.1 - 1 - Nutmeg Bwp','danger','trash',1,5,5,'2022-11-14 16:13:29','2022-11-14 16:13:29'),(77,'Delete Sortir','Delete Sortir - X.NMSA.HENDRA.1 - 1 - Shell Of Nutmeg','danger','trash',1,5,5,'2022-11-14 16:13:31','2022-11-14 16:13:31'),(78,'Delete Sortir','Delete Sortir - X.NMSA.HENDRA.1 - 1 - Nutmeg 80-85','danger','trash',1,5,5,'2022-11-14 16:13:33','2022-11-14 16:13:33'),(79,'Delete Sortir','Delete Sortir - X.NMSA.HENDRA.1 - 1 - Nutmeg Ss','danger','trash',1,5,5,'2022-11-14 16:13:35','2022-11-14 16:13:35'),(80,'Delete Sortir','Delete Sortir - X.NMSA.HENDRA.1 - 1 - Nutmeg Abcd','danger','trash',1,5,5,'2022-11-14 16:13:37','2022-11-14 16:13:37'),(81,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 1 - Nutmeg Bwp','success','plus',1,5,5,'2022-11-14 16:13:53','2022-11-14 16:13:53'),(82,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 1 - Nutmeg Abcd','success','plus',1,5,5,'2022-11-14 16:13:53','2022-11-14 16:13:53'),(83,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 1 - Nutmeg Ss','success','plus',1,5,5,'2022-11-14 16:13:53','2022-11-14 16:13:53'),(84,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 1 - Nutmeg 80-85','success','plus',1,5,5,'2022-11-14 16:13:53','2022-11-14 16:13:53'),(85,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 1 - Shell Of Nutmeg','success','plus',1,5,5,'2022-11-14 16:13:53','2022-11-14 16:13:53'),(86,'Update Cracking','Update Cracking - X.NMSA.HENDRA.1 - 1','warning','edit',1,5,5,'2022-11-14 16:13:53','2022-11-14 16:13:53'),(87,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 1 - Shell Of Nutmeg','warning','edit',1,5,5,'2022-11-14 16:14:17','2022-11-14 16:14:17'),(88,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 1 - Nutmeg Bwp','warning','edit',1,5,5,'2022-11-14 16:14:28','2022-11-14 16:14:28'),(89,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 1 - Nutmeg 80-85','warning','edit',1,5,5,'2022-11-14 16:14:34','2022-11-14 16:14:34'),(90,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 1 - Nutmeg Abcd','warning','edit',1,5,5,'2022-11-14 16:14:41','2022-11-14 16:14:41'),(91,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 1 - Nutmeg Ss','warning','edit',1,5,5,'2022-11-14 16:14:47','2022-11-14 16:14:47'),(92,'Delete Sortir','Delete Sortir - X.NMSA.HENDRA.1 - 1 - Nutmeg Bwp','danger','trash',1,5,5,'2022-11-14 16:15:53','2022-11-14 16:15:53'),(93,'Delete Sortir','Delete Sortir - X.NMSA.HENDRA.1 - 1 - Nutmeg Abcd','danger','trash',1,5,5,'2022-11-14 16:15:54','2022-11-14 16:15:54'),(94,'Delete Sortir','Delete Sortir - X.NMSA.HENDRA.1 - 1 - Nutmeg Ss','danger','trash',1,5,5,'2022-11-14 16:15:55','2022-11-14 16:15:55'),(95,'Delete Sortir','Delete Sortir - X.NMSA.HENDRA.1 - 1 - Nutmeg 80-85','danger','trash',1,5,5,'2022-11-14 16:15:57','2022-11-14 16:15:57'),(96,'Delete Sortir','Delete Sortir - X.NMSA.HENDRA.1 - 1 - Shell Of Nutmeg','danger','trash',1,5,5,'2022-11-14 16:16:01','2022-11-14 16:16:01'),(97,'Delete Sortir','Delete Sortir - X.NMSA.HENDRA.1 - 1 - Jamur Ss Visual','danger','trash',1,5,5,'2022-11-14 16:16:04','2022-11-14 16:16:04'),(98,'Delete Sortir','Delete Sortir - X.NMSA.HENDRA.1 - 1 - Jamur Abcd Visual','danger','trash',1,5,5,'2022-11-14 16:16:05','2022-11-14 16:16:05'),(99,'Delete Sortir','Delete Sortir - X.NMSA.HENDRA.1 - 1 - Kulit Tempel','danger','trash',1,5,5,'2022-11-14 16:16:06','2022-11-14 16:16:06'),(100,'Delete Sortir','Delete Sortir - X.NMSA.HENDRA.1 - 1 - Debu Shell','danger','trash',1,5,5,'2022-11-14 16:16:11','2022-11-14 16:16:11'),(101,'Update Cracking','Update Cracking - X.NMSA.HENDRA.1 - 1 - Jamur Bwp Visual','warning','edit',1,5,5,'2022-11-14 16:16:12','2022-11-14 16:16:12'),(102,'Delete Sortir','Delete Sortir - X.NMSA.HENDRA.1 - 1 - Jamur Bwp Visual','danger','trash',1,5,5,'2022-11-14 16:16:12','2022-11-14 16:16:12'),(103,'Edit Label','Update Label Berhasil - X.NMSA.HENDRA.1','warning','edit',1,5,5,'2022-11-14 16:16:52','2022-11-14 16:16:52'),(104,'Delete Cracking','Delete Cracking - X.NMSA.HENDRA.1 - 1','danger','trash',1,5,5,'2022-11-14 16:17:13','2022-11-14 16:17:13'),(105,'Update Production Detail Cracking','Update Detail Produksi - X.NMSA.HENDRA.1 - 1','warning','edit',1,5,5,'2022-11-14 16:17:13','2022-11-14 16:17:13'),(106,'Delete Cracking','Delete Cracking - X.NMSA.HENDRA.1 - 2','danger','trash',1,5,5,'2022-11-14 16:17:14','2022-11-14 16:17:14'),(107,'Update Production Detail Cracking','Update Detail Produksi - X.NMSA.HENDRA.1 - 2','warning','edit',1,5,5,'2022-11-14 16:17:14','2022-11-14 16:17:14'),(108,'Delete Cracking','Delete Cracking - X.NMSA.HENDRA.1 - 3','danger','trash',1,5,5,'2022-11-14 16:17:15','2022-11-14 16:17:15'),(109,'Update Production Detail Cracking','Update Detail Produksi - X.NMSA.HENDRA.1 - 3','warning','edit',1,5,5,'2022-11-14 16:17:15','2022-11-14 16:17:15'),(110,'Delete Transfer Production','Hapus Transfer Produksi - X.NMSA.HENDRA.1 - 1','danger','trash',1,5,5,'2022-11-14 16:17:29','2022-11-14 16:17:29'),(111,'Update Label Detail','Update Label Detail - X.NMSA.HENDRA.1','warning','edit',1,5,5,'2022-11-14 16:17:29','2022-11-14 16:17:29'),(112,'Delete Transfer Production','Hapus Transfer Produksi - X.NMSA.HENDRA.1 - 2','danger','trash',1,5,5,'2022-11-14 16:17:30','2022-11-14 16:17:30'),(113,'Update Label Detail','Update Label Detail - X.NMSA.HENDRA.1','warning','edit',1,5,5,'2022-11-14 16:17:30','2022-11-14 16:17:30'),(114,'Delete Transfer Production','Hapus Transfer Produksi - X.NMSA.HENDRA.1 - 3','danger','trash',1,5,5,'2022-11-14 16:17:31','2022-11-14 16:17:31'),(115,'Update Label Detail','Update Label Detail - X.NMSA.HENDRA.1','warning','edit',1,5,5,'2022-11-14 16:17:31','2022-11-14 16:17:31'),(116,'Add Transfer Production','Tambah Transfer Produksi - X.NMSA.HENDRA.1 - 1','success','plus',1,5,5,'2022-11-14 16:17:38','2022-11-14 16:17:38'),(117,'Update Label Detail','Update Label Detail - X.NMSA.HENDRA.1 - 1','warning','edit',1,5,5,'2022-11-14 16:17:38','2022-11-14 16:17:38'),(118,'Delete Transfer Production','Hapus Transfer Produksi - X.NMSA.HENDRA.1 - 1','danger','trash',1,5,5,'2022-11-14 16:17:41','2022-11-14 16:17:41'),(119,'Update Label Detail','Update Label Detail - X.NMSA.HENDRA.1','warning','edit',1,5,5,'2022-11-14 16:17:41','2022-11-14 16:17:41'),(120,'Delete Detail Label','Hapus Detail Label - X.NMSA.HENDRA.1/3','danger','trash',1,5,5,'2022-11-14 16:17:48','2022-11-14 16:17:48'),(121,'Delete Detail Label','Hapus Detail Label - X.NMSA.HENDRA.1/2','danger','trash',1,5,5,'2022-11-14 16:17:49','2022-11-14 16:17:49'),(122,'Delete Detail Label','Hapus Detail Label - X.NMSA.HENDRA.1/1','danger','trash',1,5,5,'2022-11-14 16:17:50','2022-11-14 16:17:50'),(123,'Add Detail Label','Tambah Detail Label - X.NMSA.HENDRA.1/1','success','plus',1,5,5,'2022-11-14 16:18:02','2022-11-14 16:18:02'),(124,'Update Detail Label','Update Detail Label - X.NMSA.HENDRA.1/1','warning','edit',1,5,5,'2022-11-14 16:18:09','2022-11-14 16:18:09'),(125,'Print Detail Label','Print Detail Label - X.NMSA.HENDRA.1/1','info','printer-fill',1,5,5,'2022-11-14 16:18:10','2022-11-14 16:18:10'),(126,'Add Detail Label','Tambah Detail Label - X.NMSA.HENDRA.1/2','success','plus',1,5,5,'2022-11-14 16:18:12','2022-11-14 16:18:12'),(127,'Update Detail Label','Update Detail Label - X.NMSA.HENDRA.1/2','warning','edit',1,5,5,'2022-11-14 16:18:18','2022-11-14 16:18:18'),(128,'Print Detail Label','Print Detail Label - X.NMSA.HENDRA.1/2','info','printer-fill',1,5,5,'2022-11-14 16:18:19','2022-11-14 16:18:19'),(129,'Add Detail Label','Tambah Detail Label - X.NMSA.HENDRA.1/3','success','plus',1,5,5,'2022-11-14 16:18:22','2022-11-14 16:18:22'),(130,'Update Detail Label','Update Detail Label - X.NMSA.HENDRA.1/3','warning','edit',1,5,5,'2022-11-14 16:18:34','2022-11-14 16:18:34'),(131,'Print Detail Label','Print Detail Label - X.NMSA.HENDRA.1/3','info','printer-fill',1,5,5,'2022-11-14 16:18:34','2022-11-14 16:18:34'),(132,'Add Transfer Production','Tambah Transfer Produksi - X.NMSA.HENDRA.1 - 1','success','plus',1,5,5,'2022-11-14 16:18:46','2022-11-14 16:18:46'),(133,'Update Label Detail','Update Label Detail - X.NMSA.HENDRA.1 - 1','warning','edit',1,5,5,'2022-11-14 16:18:46','2022-11-14 16:18:46'),(134,'Add Transfer Production','Tambah Transfer Produksi - X.NMSA.HENDRA.1 - 2','success','plus',1,5,5,'2022-11-14 16:18:54','2022-11-14 16:18:54'),(135,'Update Label Detail','Update Label Detail - X.NMSA.HENDRA.1 - 2','warning','edit',1,5,5,'2022-11-14 16:18:54','2022-11-14 16:18:54'),(136,'Add Transfer Production','Tambah Transfer Produksi - X.NMSA.HENDRA.1 - 3','success','plus',1,5,5,'2022-11-14 16:19:02','2022-11-14 16:19:02'),(137,'Update Label Detail','Update Label Detail - X.NMSA.HENDRA.1 - 3','warning','edit',1,5,5,'2022-11-14 16:19:02','2022-11-14 16:19:02'),(138,'Update Transfer Production','Update Transfer Produksi - X.NMSA.HENDRA.1 - 1','warning','edit',1,5,5,'2022-11-14 16:19:08','2022-11-14 16:19:08'),(139,'Save Cracking','Simpan Cracking - X.NMSA.HENDRA.1 - 1','success','plus',1,5,5,'2022-11-14 16:19:08','2022-11-14 16:19:08'),(140,'Update Transfer Production','Update Transfer Produksi - X.NMSA.HENDRA.1 - 3','warning','edit',1,5,5,'2022-11-14 16:19:52','2022-11-14 16:19:52'),(141,'Save Cracking','Simpan Cracking - X.NMSA.HENDRA.1 - 3','success','plus',1,5,5,'2022-11-14 16:19:52','2022-11-14 16:19:52'),(142,'Update Transfer Production','Update Transfer Produksi - X.NMSA.HENDRA.1 - 2','warning','edit',1,5,5,'2022-11-14 16:20:07','2022-11-14 16:20:07'),(143,'Save Cracking','Simpan Cracking - X.NMSA.HENDRA.1 - 2','success','plus',1,5,5,'2022-11-14 16:20:07','2022-11-14 16:20:07'),(144,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 1 - Nutmeg Abcd','success','plus',1,5,5,'2022-11-14 16:20:41','2022-11-14 16:20:41'),(145,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 1 - Nutmeg Ss','success','plus',1,5,5,'2022-11-14 16:20:41','2022-11-14 16:20:41'),(146,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 1 - Nutmeg 80-85','success','plus',1,5,5,'2022-11-14 16:20:41','2022-11-14 16:20:41'),(147,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 1 - Nutmeg Bwp','success','plus',1,5,5,'2022-11-14 16:20:41','2022-11-14 16:20:41'),(148,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 1 - Shell Of Nutmeg','success','plus',1,5,5,'2022-11-14 16:20:41','2022-11-14 16:20:41'),(149,'Update Cracking','Update Cracking - X.NMSA.HENDRA.1 - 1','warning','edit',1,5,5,'2022-11-14 16:20:41','2022-11-14 16:20:41'),(150,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 1 - Jamur Abcd Visual','success','plus',1,5,5,'2022-11-14 16:20:51','2022-11-14 16:20:51'),(151,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 1 - Jamur Bwp Visual','success','plus',1,5,5,'2022-11-14 16:20:51','2022-11-14 16:20:51'),(152,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 1 - Jamur Ss Visual','success','plus',1,5,5,'2022-11-14 16:20:51','2022-11-14 16:20:51'),(153,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 1 - Kulit Tempel','success','plus',1,5,5,'2022-11-14 16:20:51','2022-11-14 16:20:51'),(154,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 1 - Debu Shell','success','plus',1,5,5,'2022-11-14 16:20:51','2022-11-14 16:20:51'),(155,'Update Cracking','Update Cracking - X.NMSA.HENDRA.1 - 1','warning','edit',1,5,5,'2022-11-14 16:20:51','2022-11-14 16:20:51'),(156,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 1 - Nutmeg Ss','warning','edit',1,5,5,'2022-11-14 16:21:36','2022-11-14 16:21:36'),(157,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 1 - Shell Of Nutmeg','warning','edit',1,5,5,'2022-11-14 16:21:42','2022-11-14 16:21:42'),(158,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 1 - Nutmeg 80-85','warning','edit',1,5,5,'2022-11-14 16:21:47','2022-11-14 16:21:47'),(159,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 1 - Nutmeg Abcd','warning','edit',1,5,5,'2022-11-14 16:22:33','2022-11-14 16:22:33'),(160,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 1 - Nutmeg Bwp','warning','edit',1,5,5,'2022-11-14 16:22:44','2022-11-14 16:22:44'),(161,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 1 - Kulit Tempel','warning','edit',1,5,5,'2022-11-14 16:23:15','2022-11-14 16:23:15'),(162,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 1 - Jamur Bwp Visual','warning','edit',1,5,5,'2022-11-14 16:24:28','2022-11-14 16:24:28'),(163,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 1 - Debu Shell','warning','edit',1,5,5,'2022-11-14 16:24:33','2022-11-14 16:24:33'),(164,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 1 - Jamur Ss Visual','warning','edit',1,5,5,'2022-11-14 16:26:24','2022-11-14 16:26:24'),(165,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 1 - Jamur Abcd Visual','warning','edit',1,5,5,'2022-11-14 16:26:29','2022-11-14 16:26:29'),(166,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 1','success','plus',1,5,5,'2022-11-14 16:27:41','2022-11-14 16:27:41'),(167,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 1','success','plus',1,5,5,'2022-11-14 16:27:41','2022-11-14 16:27:41'),(168,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.HENDRA.1 - 2','success','plus',1,5,5,'2022-11-14 16:27:46','2022-11-14 16:27:46'),(169,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.HENDRA.1 - 2','success','plus',1,5,5,'2022-11-14 16:27:46','2022-11-14 16:27:46'),(170,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Bwp - X.NMSA.HENDRA.1 - 3','success','plus',1,5,5,'2022-11-14 16:27:51','2022-11-14 16:27:51'),(171,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Bwp - X.NMSA.HENDRA.1 - 3','success','plus',1,5,5,'2022-11-14 16:27:51','2022-11-14 16:27:51'),(172,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.HENDRA.1 - 4','success','plus',1,5,5,'2022-11-14 16:27:56','2022-11-14 16:27:56'),(173,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.HENDRA.1 - 4','success','plus',1,5,5,'2022-11-14 16:27:56','2022-11-14 16:27:56'),(174,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.HENDRA.1 - 5','success','plus',1,5,5,'2022-11-14 16:28:39','2022-11-14 16:28:39'),(175,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.HENDRA.1 - 5','success','plus',1,5,5,'2022-11-14 16:28:39','2022-11-14 16:28:39'),(176,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.HENDRA.1 - 6','success','plus',1,5,5,'2022-11-14 16:28:44','2022-11-14 16:28:44'),(177,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.HENDRA.1 - 6','success','plus',1,5,5,'2022-11-14 16:28:44','2022-11-14 16:28:44'),(178,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur Bwp Visual - X.NMSA.HENDRA.1 - 6','success','plus',1,5,5,'2022-11-14 16:28:59','2022-11-14 16:28:59'),(179,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Jamur Bwp Visual - X.NMSA.HENDRA.1 - 6','success','plus',1,5,5,'2022-11-14 16:28:59','2022-11-14 16:28:59'),(180,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur Bwp Visual - X.NMSA.HENDRA.1 - 7','success','plus',1,5,5,'2022-11-14 16:29:06','2022-11-14 16:29:06'),(181,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Jamur Bwp Visual - X.NMSA.HENDRA.1 - 7','success','plus',1,5,5,'2022-11-14 16:29:06','2022-11-14 16:29:06'),(182,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.HENDRA.1 - 7','success','plus',1,5,5,'2022-11-14 16:29:26','2022-11-14 16:29:26'),(183,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.HENDRA.1 - 7','success','plus',1,5,5,'2022-11-14 16:29:26','2022-11-14 16:29:26'),(184,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg Bwp','warning','edit',1,5,5,'2022-11-14 16:31:05','2022-11-14 16:31:05'),(185,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg Bwp','danger','trash',1,5,5,'2022-11-14 16:31:05','2022-11-14 16:31:05'),(186,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Bwp - X.NMSA.HENDRA.1 - 8','success','plus',1,5,5,'2022-11-14 16:31:11','2022-11-14 16:31:11'),(187,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Bwp - X.NMSA.HENDRA.1 - 8','success','plus',1,5,5,'2022-11-14 16:31:11','2022-11-14 16:31:11'),(188,'Save Not Ultraviolet','Simpan Produk Bukan UV - Debu Shell - X.NMSA.HENDRA.1 - 9','success','plus',1,5,5,'2022-11-14 16:35:15','2022-11-14 16:35:15'),(189,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Debu Shell - Label: Z.DS.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-14 16:35:15','2022-11-14 16:35:15'),(190,'Save Not Ultraviolet','Simpan Produk Bukan UV - Kulit Tempel - X.NMSA.HENDRA.1 - 9','success','plus',1,5,5,'2022-11-14 16:35:19','2022-11-14 16:35:19'),(191,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Kulit Tempel - Label: Z.KT.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-14 16:35:19','2022-11-14 16:35:19'),(192,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.HENDRA.1 - 9','success','plus',1,5,5,'2022-11-14 16:35:25','2022-11-14 16:35:25'),(193,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-14 16:35:25','2022-11-14 16:35:25'),(194,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-14 16:36:10','2022-11-14 16:36:10'),(195,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg 80-85 - Label: Y.NUTME.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-14 16:38:41','2022-11-14 16:38:41'),(196,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NA.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-14 16:38:41','2022-11-14 16:38:41'),(197,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NS.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-14 16:38:41','2022-11-14 16:38:41'),(198,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Bwp - Label: Y.NB.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-14 16:38:41','2022-11-14 16:38:41'),(199,'Print UV Reject','Print UV Reject By Product, Product: Jamur Abcd Visual - Label: Z.JAV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-14 16:39:08','2022-11-14 16:39:08'),(200,'Print UV Reject','Print UV Reject By Product, Product: Jamur Bwp Visual - Label: Z.JBV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-14 16:39:08','2022-11-14 16:39:08'),(201,'Print UV Reject','Print UV Reject By Product, Product: Jamur Ss Visual - Label: Z.JSV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-14 16:39:08','2022-11-14 16:39:08'),(202,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.JUN.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-14 16:39:17','2022-11-14 16:39:17'),(203,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.JUNA.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-14 16:39:17','2022-11-14 16:39:17'),(204,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Ss - Label: Z.JUNS.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-14 16:39:17','2022-11-14 16:39:17'),(205,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.JUJAV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-14 16:39:17','2022-11-14 16:39:17'),(206,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.JUJAV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-14 16:39:17','2022-11-14 16:39:17'),(207,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.JUJBV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-14 16:39:17','2022-11-14 16:39:17'),(208,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.JUJBV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-14 16:39:17','2022-11-14 16:39:17'),(209,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.JUJSV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-14 16:39:17','2022-11-14 16:39:17'),(210,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.JUNB.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-14 16:39:17','2022-11-14 16:39:17'),(211,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 2 - Nutmeg Abcd','success','plus',1,5,5,'2022-11-14 16:42:25','2022-11-14 16:42:25'),(212,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 2 - Nutmeg Ss','success','plus',1,5,5,'2022-11-14 16:42:25','2022-11-14 16:42:25'),(213,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 2 - Nutmeg 80-85','success','plus',1,5,5,'2022-11-14 16:42:25','2022-11-14 16:42:25'),(214,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 2 - Nutmeg Bwp','success','plus',1,5,5,'2022-11-14 16:42:25','2022-11-14 16:42:25'),(215,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 2 - Shell Of Nutmeg','success','plus',1,5,5,'2022-11-14 16:42:25','2022-11-14 16:42:25'),(216,'Update Cracking','Update Cracking - X.NMSA.HENDRA.1 - 2','warning','edit',1,5,5,'2022-11-14 16:42:25','2022-11-14 16:42:25'),(217,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 2 - Jamur Bwp Visual','success','plus',1,5,5,'2022-11-14 16:42:38','2022-11-14 16:42:38'),(218,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 2 - Jamur Abcd Visual','success','plus',1,5,5,'2022-11-14 16:42:38','2022-11-14 16:42:38'),(219,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 2 - Jamur Ss Visual','success','plus',1,5,5,'2022-11-14 16:42:38','2022-11-14 16:42:38'),(220,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 2 - Kulit Tempel','success','plus',1,5,5,'2022-11-14 16:42:38','2022-11-14 16:42:38'),(221,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 2 - Debu Shell','success','plus',1,5,5,'2022-11-14 16:42:38','2022-11-14 16:42:38'),(222,'Update Cracking','Update Cracking - X.NMSA.HENDRA.1 - 2','warning','edit',1,5,5,'2022-11-14 16:42:38','2022-11-14 16:42:38'),(223,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 3 - Nutmeg Abcd','success','plus',1,5,5,'2022-11-14 16:43:00','2022-11-14 16:43:00'),(224,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 3 - Nutmeg Ss','success','plus',1,5,5,'2022-11-14 16:43:00','2022-11-14 16:43:00'),(225,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 3 - Nutmeg 80-85','success','plus',1,5,5,'2022-11-14 16:43:00','2022-11-14 16:43:00'),(226,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 3 - Nutmeg Bwp','success','plus',1,5,5,'2022-11-14 16:43:00','2022-11-14 16:43:00'),(227,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HENDRA.1 - 3 - Shell Of Nutmeg','success','plus',1,5,5,'2022-11-14 16:43:00','2022-11-14 16:43:00'),(228,'Update Cracking','Update Cracking - X.NMSA.HENDRA.1 - 3','warning','edit',1,5,5,'2022-11-14 16:43:00','2022-11-14 16:43:00'),(229,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 3 - Jamur Abcd Visual','success','plus',1,5,5,'2022-11-14 16:43:08','2022-11-14 16:43:08'),(230,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 3 - Jamur Bwp Visual','success','plus',1,5,5,'2022-11-14 16:43:08','2022-11-14 16:43:08'),(231,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 3 - Jamur Ss Visual','success','plus',1,5,5,'2022-11-14 16:43:08','2022-11-14 16:43:08'),(232,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 3 - Kulit Tempel','success','plus',1,5,5,'2022-11-14 16:43:08','2022-11-14 16:43:08'),(233,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 3 - Debu Shell','success','plus',1,5,5,'2022-11-14 16:43:08','2022-11-14 16:43:08'),(234,'Update Cracking','Update Cracking - X.NMSA.HENDRA.1 - 3','warning','edit',1,5,5,'2022-11-14 16:43:08','2022-11-14 16:43:08'),(235,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 2 - Shell Of Nutmeg','warning','edit',1,5,5,'2022-11-14 16:44:40','2022-11-14 16:44:40'),(236,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 2 - Nutmeg 80-85','warning','edit',1,5,5,'2022-11-14 16:44:47','2022-11-14 16:44:47'),(237,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 2 - Nutmeg Abcd','warning','edit',1,5,5,'2022-11-14 16:44:52','2022-11-14 16:44:52'),(238,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 2 - Nutmeg Bwp','warning','edit',1,5,5,'2022-11-14 16:44:58','2022-11-14 16:44:58'),(239,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 2 - Nutmeg Ss','warning','edit',1,5,5,'2022-11-14 16:45:05','2022-11-14 16:45:05'),(240,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 2 - Kulit Tempel','warning','edit',1,5,5,'2022-11-14 16:45:18','2022-11-14 16:45:18'),(241,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 2 - Debu Shell','warning','edit',1,5,5,'2022-11-14 16:45:25','2022-11-14 16:45:25'),(242,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 2 - Jamur Bwp Visual','warning','edit',1,5,5,'2022-11-14 16:45:30','2022-11-14 16:45:30'),(243,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 2 - Jamur Abcd Visual','warning','edit',1,5,5,'2022-11-14 16:45:34','2022-11-14 16:45:34'),(244,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 2 - Jamur Ss Visual','warning','edit',1,5,5,'2022-11-14 16:45:39','2022-11-14 16:45:39'),(245,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 1','success','plus',1,5,5,'2022-11-14 16:45:54','2022-11-14 16:45:54'),(246,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 1','success','plus',1,5,5,'2022-11-14 16:45:54','2022-11-14 16:45:54'),(247,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.HENDRA.1 - 2','success','plus',1,5,5,'2022-11-14 16:46:03','2022-11-14 16:46:03'),(248,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.HENDRA.1 - 2','success','plus',1,5,5,'2022-11-14 16:46:03','2022-11-14 16:46:03'),(249,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Bwp - X.NMSA.HENDRA.1 - 3','success','plus',1,5,5,'2022-11-14 16:46:09','2022-11-14 16:46:09'),(250,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Bwp - X.NMSA.HENDRA.1 - 3','success','plus',1,5,5,'2022-11-14 16:46:09','2022-11-14 16:46:09'),(251,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.HENDRA.1 - 4','success','plus',1,5,5,'2022-11-14 16:46:14','2022-11-14 16:46:14'),(252,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.HENDRA.1 - 4','success','plus',1,5,5,'2022-11-14 16:46:14','2022-11-14 16:46:14'),(253,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.HENDRA.1 - 5','success','plus',1,5,5,'2022-11-14 16:46:27','2022-11-14 16:46:27'),(254,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.HENDRA.1 - 5','success','plus',1,5,5,'2022-11-14 16:46:27','2022-11-14 16:46:27'),(255,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur Bwp Visual - X.NMSA.HENDRA.1 - 6','success','plus',1,5,5,'2022-11-14 16:46:35','2022-11-14 16:46:35'),(256,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Jamur Bwp Visual - X.NMSA.HENDRA.1 - 6','success','plus',1,5,5,'2022-11-14 16:46:35','2022-11-14 16:46:35'),(257,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.HENDRA.1 - 7','success','plus',1,5,5,'2022-11-14 16:46:42','2022-11-14 16:46:42'),(258,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.HENDRA.1 - 7','success','plus',1,5,5,'2022-11-14 16:46:42','2022-11-14 16:46:42'),(259,'Print UV Reject','Print UV Reject By Product, Product: Jamur Abcd Visual - Label: Z.JAV.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-14 16:46:49','2022-11-14 16:46:49'),(260,'Print UV Reject','Print UV Reject By Product, Product: Jamur Bwp Visual - Label: Z.JBV.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-14 16:46:49','2022-11-14 16:46:49'),(261,'Print UV Reject','Print UV Reject By Product, Product: Jamur Ss Visual - Label: Z.JSV.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-14 16:46:49','2022-11-14 16:46:49'),(262,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.JUN.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-14 16:47:01','2022-11-14 16:47:01'),(263,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.JUNA.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-14 16:47:01','2022-11-14 16:47:01'),(264,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.JUNB.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-14 16:47:01','2022-11-14 16:47:01'),(265,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Ss - Label: Z.JUNS.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-14 16:47:01','2022-11-14 16:47:01'),(266,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.JUJAV.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-14 16:47:01','2022-11-14 16:47:01'),(267,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.JUJBV.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-14 16:47:01','2022-11-14 16:47:01'),(268,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.JUJSV.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-14 16:47:01','2022-11-14 16:47:01'),(269,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg 80-85 - Label: Y.NUTME.HENDRA.1/141122/Ai.1','warning','edit',1,5,5,'2022-11-14 16:47:45','2022-11-14 16:47:45'),(270,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NA.HENDRA.1/141122/Ai.1','warning','edit',1,5,5,'2022-11-14 16:47:45','2022-11-14 16:47:45'),(271,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Bwp - Label: Y.NB.HENDRA.1/141122/Ai.1','warning','edit',1,5,5,'2022-11-14 16:47:45','2022-11-14 16:47:45'),(272,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NS.HENDRA.1/141122/Ai.1','warning','edit',1,5,5,'2022-11-14 16:47:45','2022-11-14 16:47:45'),(273,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.HENDRA.1 - 8','success','plus',1,5,5,'2022-11-14 16:47:57','2022-11-14 16:47:57'),(274,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-14 16:47:57','2022-11-14 16:47:57'),(275,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.HENDRA.1/141122/Ai.1','warning','edit',1,5,5,'2022-11-14 16:48:10','2022-11-14 16:48:10'),(276,'Save Not Ultraviolet','Simpan Produk Bukan UV - Debu Shell - X.NMSA.HENDRA.1 - 8','success','plus',1,5,5,'2022-11-14 16:48:15','2022-11-14 16:48:15'),(277,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Debu Shell - Label: Z.DS.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-14 16:48:15','2022-11-14 16:48:15'),(278,'Save Not Ultraviolet','Simpan Produk Bukan UV - Kulit Tempel - X.NMSA.HENDRA.1 - 8','success','plus',1,5,5,'2022-11-14 16:48:18','2022-11-14 16:48:18'),(279,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Kulit Tempel - Label: Z.KT.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-14 16:48:18','2022-11-14 16:48:18'),(280,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 3 - Shell Of Nutmeg','warning','edit',1,5,5,'2022-11-14 17:01:04','2022-11-14 17:01:04'),(281,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 3 - Nutmeg Abcd','warning','edit',1,5,5,'2022-11-14 17:01:09','2022-11-14 17:01:09'),(282,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 3 - Nutmeg Bwp','warning','edit',1,5,5,'2022-11-14 17:01:17','2022-11-14 17:01:17'),(283,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 3 - Nutmeg Ss','warning','edit',1,5,5,'2022-11-14 17:01:21','2022-11-14 17:01:21'),(284,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HENDRA.1 - 3 - Nutmeg 80-85','warning','edit',1,5,5,'2022-11-14 17:01:26','2022-11-14 17:01:26'),(285,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 3 - Kulit Tempel','warning','edit',1,5,5,'2022-11-14 17:01:34','2022-11-14 17:01:34'),(286,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 3 - Debu Shell','warning','edit',1,5,5,'2022-11-14 17:01:38','2022-11-14 17:01:38'),(287,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 3 - Jamur Abcd Visual','warning','edit',1,5,5,'2022-11-14 17:02:04','2022-11-14 17:02:04'),(288,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 3 - Jamur Bwp Visual','warning','edit',1,5,5,'2022-11-14 17:02:07','2022-11-14 17:02:07'),(289,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 3 - Jamur Ss Visual','warning','edit',1,5,5,'2022-11-14 17:02:22','2022-11-14 17:02:22'),(290,'Delete Sortir','Delete Sortir - X.NMSA.HENDRA.1 - 3 - Jamur Bwp Visual','danger','trash',1,5,5,'2022-11-14 17:02:24','2022-11-14 17:02:24'),(291,'Delete Sortir','Delete Sortir - X.NMSA.HENDRA.1 - 3 - Kulit Tempel','danger','trash',1,5,5,'2022-11-14 17:02:35','2022-11-14 17:02:35'),(292,'Delete Sortir','Delete Sortir - X.NMSA.HENDRA.1 - 3 - Jamur Ss Visual','danger','trash',1,5,5,'2022-11-14 17:02:36','2022-11-14 17:02:36'),(293,'Delete Sortir','Delete Sortir - X.NMSA.HENDRA.1 - 3 - Debu Shell','danger','trash',1,5,5,'2022-11-14 17:02:37','2022-11-14 17:02:37'),(294,'Delete Sortir','Delete Sortir - X.NMSA.HENDRA.1 - 3 - Jamur Abcd Visual','danger','trash',1,5,5,'2022-11-14 17:02:38','2022-11-14 17:02:38'),(295,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 3 - Jamur Abcd Visual','success','plus',1,5,5,'2022-11-14 17:02:51','2022-11-14 17:02:51'),(296,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 3 - Jamur Bwp Visual','success','plus',1,5,5,'2022-11-14 17:02:51','2022-11-14 17:02:51'),(297,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 3 - Jamur Ss Visual','success','plus',1,5,5,'2022-11-14 17:02:51','2022-11-14 17:02:51'),(298,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 3 - Kulit Tempel','success','plus',1,5,5,'2022-11-14 17:02:51','2022-11-14 17:02:51'),(299,'Add Sorting Reject','Tambah Sortir Reject - X.NMSA.HENDRA.1 - 3 - Debu Shell','success','plus',1,5,5,'2022-11-14 17:02:51','2022-11-14 17:02:51'),(300,'Update Cracking','Update Cracking - X.NMSA.HENDRA.1 - 3','warning','edit',1,5,5,'2022-11-14 17:02:51','2022-11-14 17:02:51'),(301,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 3 - Kulit Tempel','warning','edit',1,5,5,'2022-11-14 17:03:23','2022-11-14 17:03:23'),(302,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 3 - Jamur Bwp Visual','warning','edit',1,5,5,'2022-11-14 17:03:28','2022-11-14 17:03:28'),(303,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 3 - Debu Shell','warning','edit',1,5,5,'2022-11-14 17:03:31','2022-11-14 17:03:31'),(304,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 3 - Jamur Ss Visual','warning','edit',1,5,5,'2022-11-14 17:03:35','2022-11-14 17:03:35'),(305,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.NMSA.HENDRA.1 - 3 - Jamur Abcd Visual','warning','edit',1,5,5,'2022-11-14 17:03:39','2022-11-14 17:03:39'),(306,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 1','success','plus',1,5,5,'2022-11-14 17:03:55','2022-11-14 17:03:55'),(307,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 1','success','plus',1,5,5,'2022-11-14 17:03:55','2022-11-14 17:03:55'),(308,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.HENDRA.1 - 2','success','plus',1,5,5,'2022-11-14 17:04:00','2022-11-14 17:04:00'),(309,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.HENDRA.1 - 2','success','plus',1,5,5,'2022-11-14 17:04:00','2022-11-14 17:04:00'),(310,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Bwp - X.NMSA.HENDRA.1 - 3','success','plus',1,5,5,'2022-11-14 17:04:03','2022-11-14 17:04:03'),(311,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Bwp - X.NMSA.HENDRA.1 - 3','success','plus',1,5,5,'2022-11-14 17:04:04','2022-11-14 17:04:04'),(312,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.HENDRA.1 - 4','success','plus',1,5,5,'2022-11-14 17:04:09','2022-11-14 17:04:09'),(313,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.HENDRA.1 - 4','success','plus',1,5,5,'2022-11-14 17:04:09','2022-11-14 17:04:09'),(314,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.HENDRA.1 - 5','success','plus',1,5,5,'2022-11-14 17:04:19','2022-11-14 17:04:19'),(315,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.HENDRA.1 - 5','success','plus',1,5,5,'2022-11-14 17:04:19','2022-11-14 17:04:19'),(316,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur Bwp Visual - X.NMSA.HENDRA.1 - 6','success','plus',1,5,5,'2022-11-14 17:04:31','2022-11-14 17:04:31'),(317,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Jamur Bwp Visual - X.NMSA.HENDRA.1 - 6','success','plus',1,5,5,'2022-11-14 17:04:31','2022-11-14 17:04:31'),(318,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.HENDRA.1 - 7','success','plus',1,5,5,'2022-11-14 17:04:37','2022-11-14 17:04:37'),(319,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.HENDRA.1 - 7','success','plus',1,5,5,'2022-11-14 17:04:37','2022-11-14 17:04:37'),(320,'Print UV Reject','Print UV Reject By Product, Product: Jamur Abcd Visual - Label: Z.JAV.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-14 17:04:46','2022-11-14 17:04:46'),(321,'Print UV Reject','Print UV Reject By Product, Product: Jamur Bwp Visual - Label: Z.JBV.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-14 17:04:46','2022-11-14 17:04:46'),(322,'Print UV Reject','Print UV Reject By Product, Product: Jamur Ss Visual - Label: Z.JSV.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-14 17:04:46','2022-11-14 17:04:46'),(323,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.JUN.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-14 17:04:59','2022-11-14 17:04:59'),(324,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.JUNA.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-14 17:04:59','2022-11-14 17:04:59'),(325,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.JUNB.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-14 17:04:59','2022-11-14 17:04:59'),(326,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Ss - Label: Z.JUNS.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-14 17:04:59','2022-11-14 17:04:59'),(327,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.JUJAV.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-14 17:04:59','2022-11-14 17:04:59'),(328,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.JUJBV.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-14 17:04:59','2022-11-14 17:04:59'),(329,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.JUJSV.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-14 17:04:59','2022-11-14 17:04:59'),(330,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg 80-85 - Label: Y.NUTME.HENDRA.1/141122/Bi.2','warning','edit',1,5,5,'2022-11-14 17:05:18','2022-11-14 17:05:18'),(331,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NA.HENDRA.1/141122/Bi.2','warning','edit',1,5,5,'2022-11-14 17:05:18','2022-11-14 17:05:18'),(332,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Bwp - Label: Y.NB.HENDRA.1/141122/Bi.2','warning','edit',1,5,5,'2022-11-14 17:05:18','2022-11-14 17:05:18'),(333,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NS.HENDRA.1/141122/Bi.2','warning','edit',1,5,5,'2022-11-14 17:05:18','2022-11-14 17:05:18'),(334,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.HENDRA.1 - 8','success','plus',1,5,5,'2022-11-14 17:05:24','2022-11-14 17:05:24'),(335,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-14 17:05:24','2022-11-14 17:05:24'),(336,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.HENDRA.1/141122/Bi.2','warning','edit',1,5,5,'2022-11-14 17:05:37','2022-11-14 17:05:37'),(337,'Save Not Ultraviolet','Simpan Produk Bukan UV - Debu Shell - X.NMSA.HENDRA.1 - 8','success','plus',1,5,5,'2022-11-14 17:05:41','2022-11-14 17:05:41'),(338,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Debu Shell - Label: Z.DS.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-14 17:05:41','2022-11-14 17:05:41'),(339,'Save Not Ultraviolet','Simpan Produk Bukan UV - Kulit Tempel - X.NMSA.HENDRA.1 - 8','success','plus',1,5,5,'2022-11-14 17:05:43','2022-11-14 17:05:43'),(340,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Kulit Tempel - Label: Z.KT.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-14 17:05:43','2022-11-14 17:05:43'),(341,'Login','Login berhasil','success','user-check',1,5,5,'2022-11-15 04:38:44','2022-11-15 04:38:44'),(342,'Add Detail Label','Tambah Detail Label - X.NMSA.HENDRA.1/4','success','plus',1,5,5,'2022-11-16 07:40:24','2022-11-16 07:40:24'),(343,'Update Detail Label','Update Detail Label - X.NMSA.HENDRA.1/4','warning','edit',1,5,5,'2022-11-16 07:40:31','2022-11-16 07:40:31'),(344,'Print Detail Label','Print Detail Label - X.NMSA.HENDRA.1/4','info','printer-fill',1,5,5,'2022-11-16 07:40:32','2022-11-16 07:40:32'),(345,'Update Detail Label','Update Detail Label - X.NMSA.HENDRA.1/4','warning','edit',1,5,5,'2022-11-16 07:40:36','2022-11-16 07:40:36'),(346,'Print Detail Label','Print Detail Label - X.NMSA.HENDRA.1/4','info','printer-fill',1,5,5,'2022-11-16 07:40:37','2022-11-16 07:40:37'),(347,'Print UV Reject','Print UV Reject By Product, Product: Jamur Abcd Visual - Label: Z.JAV.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 07:54:02','2022-11-16 07:54:02'),(348,'Print UV Reject','Print UV Reject By Product, Product: Jamur Bwp Visual - Label: Z.JBV.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 07:54:02','2022-11-16 07:54:02'),(349,'Print UV Reject','Print UV Reject By Product, Product: Jamur Ss Visual - Label: Z.JSV.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 07:54:02','2022-11-16 07:54:02'),(350,'Print UV Reject','Print UV Reject By Product, Product: Jamur Abcd Visual - Label: Z.JAV.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 08:00:47','2022-11-16 08:00:47'),(351,'Print UV Reject','Print UV Reject By Product, Product: Jamur Bwp Visual - Label: Z.JBV.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 08:00:47','2022-11-16 08:00:47'),(352,'Print UV Reject','Print UV Reject By Product, Product: Jamur Ss Visual - Label: Z.JSV.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 08:00:47','2022-11-16 08:00:47'),(353,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.JUN.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 08:00:58','2022-11-16 08:00:58'),(354,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.JUNA.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 08:00:58','2022-11-16 08:00:58'),(355,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.JUNB.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 08:00:58','2022-11-16 08:00:58'),(356,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Ss - Label: Z.JUNS.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 08:00:58','2022-11-16 08:00:58'),(357,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.JUJAV.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 08:00:58','2022-11-16 08:00:58'),(358,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.JUJBV.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 08:00:58','2022-11-16 08:00:58'),(359,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.JUJSV.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 08:00:58','2022-11-16 08:00:58'),(360,'Add WIP','Tambah WIP pada Pallet P/1, dengan Label: Y.SON.HENDRA.1/141122/Ai.1','success','plus',1,5,5,'2022-11-16 08:10:05','2022-11-16 08:10:05'),(361,'Update Ultraviolets','Update Ultraviolets, dengan Label: Y.SON.HENDRA.1/141122/Ai.1','success','plus',1,5,5,'2022-11-16 08:10:05','2022-11-16 08:10:05'),(362,'Delete WIP','Hapus WIP pada Pallet P/1, dengan Label: Y.SON.HENDRA.1/141122/Ai.1','danger','trash',1,5,5,'2022-11-16 08:10:18','2022-11-16 08:10:18'),(363,'Update Pallet Production','Update Pallet Produksi, dengan Code: P/1','warning','edit',1,5,5,'2022-11-16 08:10:18','2022-11-16 08:10:18'),(364,'Update Ultraviolets','Update Ultraviolets, dengan Label: Y.SON.HENDRA.1/141122/Ai.1','warning','edit',1,5,5,'2022-11-16 08:10:18','2022-11-16 08:10:18'),(365,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2022-11-16 12:15:53','2022-11-16 12:15:53'),(366,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2022-11-16 12:18:22','2022-11-16 12:18:22'),(367,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2022-11-16 14:45:06','2022-11-16 14:45:06'),(368,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2022-11-16 14:45:59','2022-11-16 14:45:59'),(369,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2022-11-16 15:05:43','2022-11-16 15:05:43'),(370,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2022-11-16 15:08:19','2022-11-16 15:08:19'),(371,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2022-11-16 15:09:22','2022-11-16 15:09:22'),(372,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2022-11-16 15:12:45','2022-11-16 15:12:45'),(373,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2022-11-16 15:13:56','2022-11-16 15:13:56'),(374,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2022-11-16 15:14:12','2022-11-16 15:14:12'),(375,'Add Remaining of UV','Tambah Sisa Hasil Debu Shell dari UV.','success','plus',1,5,5,'2022-11-16 15:27:10','2022-11-16 15:27:10'),(376,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-16 16:14:07','2022-11-16 16:14:07'),(377,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2022-11-16 16:17:07','2022-11-16 16:17:07'),(378,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-16 16:17:16','2022-11-16 16:17:16'),(379,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2022-11-16 16:17:52','2022-11-16 16:17:52'),(380,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-16 16:18:19','2022-11-16 16:18:19'),(381,'Add Remaining of UV','Tambah Sisa Hasil Debu Shell dari UV.','success','plus',1,5,5,'2022-11-16 16:18:32','2022-11-16 16:18:32'),(382,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-16 16:21:04','2022-11-16 16:21:04'),(383,'Add Remaining of UV','Tambah Sisa Hasil Debu Shell dari UV.','success','plus',1,5,5,'2022-11-16 16:21:19','2022-11-16 16:21:19'),(384,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-16 16:21:33','2022-11-16 16:21:33'),(385,'Add Remaining of UV','Tambah Sisa Hasil Debu Shell dari UV.','success','plus',1,5,5,'2022-11-16 16:22:43','2022-11-16 16:22:43'),(386,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-16 16:24:02','2022-11-16 16:24:02'),(387,'Add Remaining of UV','Tambah Sisa Hasil Debu Shell dari UV.','success','plus',1,5,5,'2022-11-16 16:24:06','2022-11-16 16:24:06'),(388,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-16 16:24:23','2022-11-16 16:24:23'),(389,'Add Remaining of UV','Tambah Sisa Hasil Debu Shell dari UV.','success','plus',1,5,5,'2022-11-16 16:36:11','2022-11-16 16:36:11'),(390,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-16 16:36:30','2022-11-16 16:36:30'),(391,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg 80-85','warning','edit',1,5,5,'2022-11-16 16:38:01','2022-11-16 16:38:01'),(392,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg 80-85','danger','trash',1,5,5,'2022-11-16 16:38:01','2022-11-16 16:38:01'),(393,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg Abcd','warning','edit',1,5,5,'2022-11-16 16:38:04','2022-11-16 16:38:04'),(394,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg Abcd','danger','trash',1,5,5,'2022-11-16 16:38:04','2022-11-16 16:38:04'),(395,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg Bwp','warning','edit',1,5,5,'2022-11-16 16:38:06','2022-11-16 16:38:06'),(396,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg Bwp','danger','trash',1,5,5,'2022-11-16 16:38:06','2022-11-16 16:38:06'),(397,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg Ss','warning','edit',1,5,5,'2022-11-16 16:38:07','2022-11-16 16:38:07'),(398,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg Ss','danger','trash',1,5,5,'2022-11-16 16:38:07','2022-11-16 16:38:07'),(399,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Jamur Abcd Visual','warning','edit',1,5,5,'2022-11-16 16:38:15','2022-11-16 16:38:15'),(400,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Jamur Abcd Visual','danger','trash',1,5,5,'2022-11-16 16:38:15','2022-11-16 16:38:15'),(401,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Jamur Bwp Visual','warning','edit',1,5,5,'2022-11-16 16:38:17','2022-11-16 16:38:17'),(402,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Jamur Bwp Visual','danger','trash',1,5,5,'2022-11-16 16:38:17','2022-11-16 16:38:17'),(403,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Jamur Ss Visual','warning','edit',1,5,5,'2022-11-16 16:38:19','2022-11-16 16:38:19'),(404,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Jamur Ss Visual','danger','trash',1,5,5,'2022-11-16 16:38:19','2022-11-16 16:38:19'),(405,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Shell Of Nutmeg','warning','edit',1,5,5,'2022-11-16 16:38:27','2022-11-16 16:38:27'),(406,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Shell Of Nutmeg','danger','trash',1,5,5,'2022-11-16 16:38:27','2022-11-16 16:38:27'),(407,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Debu Shell','warning','edit',1,5,5,'2022-11-16 16:38:29','2022-11-16 16:38:29'),(408,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Debu Shell','danger','trash',1,5,5,'2022-11-16 16:38:29','2022-11-16 16:38:29'),(409,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Kulit Tempel','warning','edit',1,5,5,'2022-11-16 16:38:32','2022-11-16 16:38:32'),(410,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Kulit Tempel','danger','trash',1,5,5,'2022-11-16 16:38:32','2022-11-16 16:38:32'),(411,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg 80-85','warning','edit',1,5,5,'2022-11-16 16:38:46','2022-11-16 16:38:46'),(412,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg 80-85','danger','trash',1,5,5,'2022-11-16 16:38:46','2022-11-16 16:38:46'),(413,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg Abcd','warning','edit',1,5,5,'2022-11-16 16:38:48','2022-11-16 16:38:48'),(414,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg Abcd','danger','trash',1,5,5,'2022-11-16 16:38:48','2022-11-16 16:38:48'),(415,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg Bwp','warning','edit',1,5,5,'2022-11-16 16:38:50','2022-11-16 16:38:50'),(416,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg Bwp','danger','trash',1,5,5,'2022-11-16 16:38:50','2022-11-16 16:38:50'),(417,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg Ss','warning','edit',1,5,5,'2022-11-16 16:38:54','2022-11-16 16:38:54'),(418,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg Ss','danger','trash',1,5,5,'2022-11-16 16:38:54','2022-11-16 16:38:54'),(419,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Jamur Abcd Visual','warning','edit',1,5,5,'2022-11-16 16:38:58','2022-11-16 16:38:58'),(420,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Jamur Abcd Visual','danger','trash',1,5,5,'2022-11-16 16:38:58','2022-11-16 16:38:58'),(421,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Jamur Bwp Visual','warning','edit',1,5,5,'2022-11-16 16:39:00','2022-11-16 16:39:00'),(422,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Jamur Bwp Visual','danger','trash',1,5,5,'2022-11-16 16:39:00','2022-11-16 16:39:00'),(423,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Jamur Ss Visual','warning','edit',1,5,5,'2022-11-16 16:39:01','2022-11-16 16:39:01'),(424,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Jamur Ss Visual','danger','trash',1,5,5,'2022-11-16 16:39:01','2022-11-16 16:39:01'),(425,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Shell Of Nutmeg','warning','edit',1,5,5,'2022-11-16 16:39:07','2022-11-16 16:39:07'),(426,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Shell Of Nutmeg','danger','trash',1,5,5,'2022-11-16 16:39:07','2022-11-16 16:39:07'),(427,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Debu Shell','warning','edit',1,5,5,'2022-11-16 16:39:09','2022-11-16 16:39:09'),(428,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Debu Shell','danger','trash',1,5,5,'2022-11-16 16:39:09','2022-11-16 16:39:09'),(429,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Kulit Tempel','warning','edit',1,5,5,'2022-11-16 16:39:10','2022-11-16 16:39:10'),(430,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Kulit Tempel','danger','trash',1,5,5,'2022-11-16 16:39:10','2022-11-16 16:39:10'),(431,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg 80-85','warning','edit',1,5,5,'2022-11-16 16:39:19','2022-11-16 16:39:19'),(432,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg 80-85','danger','trash',1,5,5,'2022-11-16 16:39:19','2022-11-16 16:39:19'),(433,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg Abcd','warning','edit',1,5,5,'2022-11-16 16:39:22','2022-11-16 16:39:22'),(434,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg Abcd','danger','trash',1,5,5,'2022-11-16 16:39:22','2022-11-16 16:39:22'),(435,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg Ss','warning','edit',1,5,5,'2022-11-16 16:39:24','2022-11-16 16:39:24'),(436,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg Ss','danger','trash',1,5,5,'2022-11-16 16:39:24','2022-11-16 16:39:24'),(437,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg Bwp','warning','edit',1,5,5,'2022-11-16 16:39:25','2022-11-16 16:39:25'),(438,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg Bwp','danger','trash',1,5,5,'2022-11-16 16:39:25','2022-11-16 16:39:25'),(439,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Jamur Abcd Visual','warning','edit',1,5,5,'2022-11-16 16:39:29','2022-11-16 16:39:29'),(440,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Jamur Abcd Visual','danger','trash',1,5,5,'2022-11-16 16:39:29','2022-11-16 16:39:29'),(441,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Jamur Bwp Visual','warning','edit',1,5,5,'2022-11-16 16:39:31','2022-11-16 16:39:31'),(442,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Jamur Bwp Visual','danger','trash',1,5,5,'2022-11-16 16:39:31','2022-11-16 16:39:31'),(443,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Jamur Ss Visual','warning','edit',1,5,5,'2022-11-16 16:39:33','2022-11-16 16:39:33'),(444,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Jamur Ss Visual','danger','trash',1,5,5,'2022-11-16 16:39:33','2022-11-16 16:39:33'),(445,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 2','success','plus',1,5,5,'2022-11-16 16:39:53','2022-11-16 16:39:53'),(446,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 2','success','plus',1,5,5,'2022-11-16 16:39:53','2022-11-16 16:39:53'),(447,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.HENDRA.1 - 3','success','plus',1,5,5,'2022-11-16 16:39:57','2022-11-16 16:39:57'),(448,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.HENDRA.1 - 3','success','plus',1,5,5,'2022-11-16 16:39:57','2022-11-16 16:39:57'),(449,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Bwp - X.NMSA.HENDRA.1 - 4','success','plus',1,5,5,'2022-11-16 16:40:02','2022-11-16 16:40:02'),(450,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Bwp - X.NMSA.HENDRA.1 - 4','success','plus',1,5,5,'2022-11-16 16:40:02','2022-11-16 16:40:02'),(451,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.HENDRA.1 - 5','success','plus',1,5,5,'2022-11-16 16:40:07','2022-11-16 16:40:07'),(452,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.HENDRA.1 - 5','success','plus',1,5,5,'2022-11-16 16:40:07','2022-11-16 16:40:07'),(453,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.HENDRA.1 - 6','success','plus',1,5,5,'2022-11-16 16:40:13','2022-11-16 16:40:13'),(454,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.HENDRA.1 - 6','success','plus',1,5,5,'2022-11-16 16:40:13','2022-11-16 16:40:13'),(455,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur Bwp Visual - X.NMSA.HENDRA.1 - 7','success','plus',1,5,5,'2022-11-16 16:40:17','2022-11-16 16:40:17'),(456,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Jamur Bwp Visual - X.NMSA.HENDRA.1 - 7','success','plus',1,5,5,'2022-11-16 16:40:17','2022-11-16 16:40:17'),(457,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.HENDRA.1 - 8','success','plus',1,5,5,'2022-11-16 16:40:23','2022-11-16 16:40:23'),(458,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.HENDRA.1 - 8','success','plus',1,5,5,'2022-11-16 16:40:23','2022-11-16 16:40:23'),(459,'Print Not Ultraviolet','Print Bukan Ultraviolet - Label X.NMSA.HENDRA.1, No Karung 21','info','printer-fill',1,5,5,'2022-11-16 16:40:36','2022-11-16 16:40:36'),(460,'Print Not Ultraviolet','Print Bukan Ultraviolet - Label X.NMSA.HENDRA.1, No Karung 22','info','printer-fill',1,5,5,'2022-11-16 16:40:39','2022-11-16 16:40:39'),(461,'Print Not Ultraviolet','Print Bukan Ultraviolet - Label X.NMSA.HENDRA.1, No Karung 23','info','printer-fill',1,5,5,'2022-11-16 16:40:42','2022-11-16 16:40:42'),(462,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Debu Shell','warning','edit',1,5,5,'2022-11-16 16:40:56','2022-11-16 16:40:56'),(463,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Debu Shell','danger','trash',1,5,5,'2022-11-16 16:40:56','2022-11-16 16:40:56'),(464,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Kulit Tempel','warning','edit',1,5,5,'2022-11-16 16:40:59','2022-11-16 16:40:59'),(465,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Kulit Tempel','danger','trash',1,5,5,'2022-11-16 16:40:59','2022-11-16 16:40:59'),(466,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Shell Of Nutmeg','warning','edit',1,5,5,'2022-11-16 16:41:01','2022-11-16 16:41:01'),(467,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Shell Of Nutmeg','danger','trash',1,5,5,'2022-11-16 16:41:01','2022-11-16 16:41:01'),(468,'Save Not Ultraviolet','Simpan Produk Bukan UV - Debu Shell - X.NMSA.HENDRA.1 - 9','success','plus',1,5,5,'2022-11-16 16:41:05','2022-11-16 16:41:05'),(469,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Debu Shell - Label: Z.DS.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-16 16:41:05','2022-11-16 16:41:05'),(470,'Save Not Ultraviolet','Simpan Produk Bukan UV - Kulit Tempel - X.NMSA.HENDRA.1 - 9','success','plus',1,5,5,'2022-11-16 16:41:07','2022-11-16 16:41:07'),(471,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Kulit Tempel - Label: Z.KT.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-16 16:41:07','2022-11-16 16:41:07'),(472,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.HENDRA.1 - 9','success','plus',1,5,5,'2022-11-16 16:41:09','2022-11-16 16:41:09'),(473,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-16 16:41:09','2022-11-16 16:41:09'),(474,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-16 16:41:21','2022-11-16 16:41:21'),(475,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.JUN.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-16 16:41:39','2022-11-16 16:41:39'),(476,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.JUNA.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-16 16:41:39','2022-11-16 16:41:39'),(477,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.JUNB.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-16 16:41:39','2022-11-16 16:41:39'),(478,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Ss - Label: Z.JUNS.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-16 16:41:39','2022-11-16 16:41:39'),(479,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.JUJAV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-16 16:41:39','2022-11-16 16:41:39'),(480,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.JUJBV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-16 16:41:39','2022-11-16 16:41:39'),(481,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.JUJSV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-16 16:41:39','2022-11-16 16:41:39'),(482,'Print UV Reject','Print UV Reject By Product, Product: Jamur Abcd Visual - Label: Z.JAV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-16 16:41:50','2022-11-16 16:41:50'),(483,'Print UV Reject','Print UV Reject By Product, Product: Jamur Bwp Visual - Label: Z.JBV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-16 16:41:50','2022-11-16 16:41:50'),(484,'Print UV Reject','Print UV Reject By Product, Product: Jamur Ss Visual - Label: Z.JSV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-16 16:41:50','2022-11-16 16:41:50'),(485,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg 80-85 - Label: Y.NUTME.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-16 16:42:21','2022-11-16 16:42:21'),(486,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NA.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-16 16:42:21','2022-11-16 16:42:21'),(487,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Bwp - Label: Y.NB.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-16 16:42:21','2022-11-16 16:42:21'),(488,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NS.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-16 16:42:21','2022-11-16 16:42:21'),(489,'Print UV Reject','Print UV Reject By Product, Product: Jamur Abcd Visual - Label: Z.JAV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-16 16:45:21','2022-11-16 16:45:21'),(490,'Print UV Reject','Print UV Reject By Product, Product: Jamur Bwp Visual - Label: Z.JBV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-16 16:45:21','2022-11-16 16:45:21'),(491,'Print UV Reject','Print UV Reject By Product, Product: Jamur Ss Visual - Label: Z.JSV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-16 16:45:21','2022-11-16 16:45:21'),(492,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.JUN.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-16 16:45:27','2022-11-16 16:45:27'),(493,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.JUNA.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-16 16:45:27','2022-11-16 16:45:27'),(494,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.JUNB.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-16 16:45:27','2022-11-16 16:45:27'),(495,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Ss - Label: Z.JUNS.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-16 16:45:27','2022-11-16 16:45:27'),(496,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.JUJAV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-16 16:45:27','2022-11-16 16:45:27'),(497,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.JUJBV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-16 16:45:27','2022-11-16 16:45:27'),(498,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.JUJSV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-16 16:45:27','2022-11-16 16:45:27'),(499,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 1','success','plus',1,5,5,'2022-11-16 16:46:03','2022-11-16 16:46:03'),(500,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 1','success','plus',1,5,5,'2022-11-16 16:46:03','2022-11-16 16:46:03'),(501,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.HENDRA.1 - 2','success','plus',1,5,5,'2022-11-16 16:46:08','2022-11-16 16:46:08'),(502,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.HENDRA.1 - 2','success','plus',1,5,5,'2022-11-16 16:46:08','2022-11-16 16:46:08'),(503,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Bwp - X.NMSA.HENDRA.1 - 3','success','plus',1,5,5,'2022-11-16 16:46:12','2022-11-16 16:46:12'),(504,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Bwp - X.NMSA.HENDRA.1 - 3','success','plus',1,5,5,'2022-11-16 16:46:12','2022-11-16 16:46:12'),(505,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.HENDRA.1 - 4','success','plus',1,5,5,'2022-11-16 16:46:16','2022-11-16 16:46:16'),(506,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.HENDRA.1 - 4','success','plus',1,5,5,'2022-11-16 16:46:16','2022-11-16 16:46:16'),(507,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg 80-85 - Label: Y.NUTME.HENDRA.1/141122/Bi.2','warning','edit',1,5,5,'2022-11-16 16:46:47','2022-11-16 16:46:47'),(508,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NA.HENDRA.1/141122/Bi.2','warning','edit',1,5,5,'2022-11-16 16:46:47','2022-11-16 16:46:47'),(509,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Bwp - Label: Y.NB.HENDRA.1/141122/Bi.2','warning','edit',1,5,5,'2022-11-16 16:46:47','2022-11-16 16:46:47'),(510,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NS.HENDRA.1/141122/Bi.2','warning','edit',1,5,5,'2022-11-16 16:46:47','2022-11-16 16:46:47'),(511,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Debu Shell - X.NMSA.HENDRA.1 - 5','success','plus',1,5,5,'2022-11-16 16:47:04','2022-11-16 16:47:04'),(512,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Debu Shell - X.NMSA.HENDRA.1 - 5','success','plus',1,5,5,'2022-11-16 16:47:04','2022-11-16 16:47:04'),(513,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.HENDRA.1 - 6','success','plus',1,5,5,'2022-11-16 16:47:06','2022-11-16 16:47:06'),(514,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.HENDRA.1 - 6','success','plus',1,5,5,'2022-11-16 16:47:06','2022-11-16 16:47:06'),(515,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Debu Shell','warning','edit',1,5,5,'2022-11-16 16:47:09','2022-11-16 16:47:09'),(516,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Debu Shell','danger','trash',1,5,5,'2022-11-16 16:47:09','2022-11-16 16:47:09'),(517,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur Bwp Visual - X.NMSA.HENDRA.1 - 7','success','plus',1,5,5,'2022-11-16 16:47:18','2022-11-16 16:47:18'),(518,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Jamur Bwp Visual - X.NMSA.HENDRA.1 - 7','success','plus',1,5,5,'2022-11-16 16:47:18','2022-11-16 16:47:18'),(519,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.HENDRA.1 - 8','success','plus',1,5,5,'2022-11-16 16:47:25','2022-11-16 16:47:25'),(520,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.HENDRA.1 - 8','success','plus',1,5,5,'2022-11-16 16:47:25','2022-11-16 16:47:25'),(521,'Print UV Reject','Print UV Reject By Product, Product: Jamur Abcd Visual - Label: Z.JAV.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-16 16:48:18','2022-11-16 16:48:18'),(522,'Print UV Reject','Print UV Reject By Product, Product: Jamur Bwp Visual - Label: Z.JBV.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-16 16:48:18','2022-11-16 16:48:18'),(523,'Print UV Reject','Print UV Reject By Product, Product: Jamur Ss Visual - Label: Z.JSV.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-16 16:48:18','2022-11-16 16:48:18'),(524,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.JUN.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-16 16:48:27','2022-11-16 16:48:27'),(525,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.JUNA.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-16 16:48:27','2022-11-16 16:48:27'),(526,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.JUNB.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-16 16:48:27','2022-11-16 16:48:27'),(527,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Ss - Label: Z.JUNS.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-16 16:48:27','2022-11-16 16:48:27'),(528,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.JUJAV.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-16 16:48:27','2022-11-16 16:48:27'),(529,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.JUJBV.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-16 16:48:27','2022-11-16 16:48:27'),(530,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.JUJSV.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-16 16:48:27','2022-11-16 16:48:27'),(531,'Save Not Ultraviolet','Simpan Produk Bukan UV - Debu Shell - X.NMSA.HENDRA.1 - 9','success','plus',1,5,5,'2022-11-16 16:48:35','2022-11-16 16:48:35'),(532,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Debu Shell - Label: Z.DS.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-16 16:48:35','2022-11-16 16:48:35'),(533,'Save Not Ultraviolet','Simpan Produk Bukan UV - Kulit Tempel - X.NMSA.HENDRA.1 - 9','success','plus',1,5,5,'2022-11-16 16:48:38','2022-11-16 16:48:38'),(534,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Kulit Tempel - Label: Z.KT.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-16 16:48:38','2022-11-16 16:48:38'),(535,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.HENDRA.1 - 9','success','plus',1,5,5,'2022-11-16 16:48:40','2022-11-16 16:48:40'),(536,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HENDRA.1/141122/Bi.2','info','printer-fill',1,5,5,'2022-11-16 16:48:40','2022-11-16 16:48:40'),(537,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.HENDRA.1/141122/Bi.2','warning','edit',1,5,5,'2022-11-16 16:48:49','2022-11-16 16:48:49'),(538,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 1','success','plus',1,5,5,'2022-11-16 16:49:02','2022-11-16 16:49:02'),(539,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 1','success','plus',1,5,5,'2022-11-16 16:49:02','2022-11-16 16:49:02'),(540,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.HENDRA.1 - 2','success','plus',1,5,5,'2022-11-16 16:49:06','2022-11-16 16:49:06'),(541,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.HENDRA.1 - 2','success','plus',1,5,5,'2022-11-16 16:49:06','2022-11-16 16:49:06'),(542,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Bwp - X.NMSA.HENDRA.1 - 3','success','plus',1,5,5,'2022-11-16 16:49:14','2022-11-16 16:49:14'),(543,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Bwp - X.NMSA.HENDRA.1 - 3','success','plus',1,5,5,'2022-11-16 16:49:14','2022-11-16 16:49:14'),(544,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.HENDRA.1 - 4','success','plus',1,5,5,'2022-11-16 16:49:17','2022-11-16 16:49:17'),(545,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.HENDRA.1 - 4','success','plus',1,5,5,'2022-11-16 16:49:17','2022-11-16 16:49:17'),(546,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg 80-85 - Label: Y.NUTME.HENDRA.1/141122/Ai.1','warning','edit',1,5,5,'2022-11-16 16:49:47','2022-11-16 16:49:47'),(547,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NA.HENDRA.1/141122/Ai.1','warning','edit',1,5,5,'2022-11-16 16:49:47','2022-11-16 16:49:47'),(548,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Bwp - Label: Y.NB.HENDRA.1/141122/Ai.1','warning','edit',1,5,5,'2022-11-16 16:49:47','2022-11-16 16:49:47'),(549,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NS.HENDRA.1/141122/Ai.1','warning','edit',1,5,5,'2022-11-16 16:49:47','2022-11-16 16:49:47'),(550,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.HENDRA.1 - 5','success','plus',1,5,5,'2022-11-16 16:49:58','2022-11-16 16:49:58'),(551,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.HENDRA.1 - 5','success','plus',1,5,5,'2022-11-16 16:49:58','2022-11-16 16:49:58'),(552,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur Bwp Visual - X.NMSA.HENDRA.1 - 6','success','plus',1,5,5,'2022-11-16 16:50:02','2022-11-16 16:50:02'),(553,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Jamur Bwp Visual - X.NMSA.HENDRA.1 - 6','success','plus',1,5,5,'2022-11-16 16:50:02','2022-11-16 16:50:02'),(554,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.HENDRA.1 - 7','success','plus',1,5,5,'2022-11-16 16:50:07','2022-11-16 16:50:07'),(555,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.HENDRA.1 - 7','success','plus',1,5,5,'2022-11-16 16:50:07','2022-11-16 16:50:07'),(556,'Print UV Reject','Print UV Reject By Product, Product: Jamur Abcd Visual - Label: Z.JAV.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 16:50:10','2022-11-16 16:50:10'),(557,'Print UV Reject','Print UV Reject By Product, Product: Jamur Bwp Visual - Label: Z.JBV.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 16:50:10','2022-11-16 16:50:10'),(558,'Print UV Reject','Print UV Reject By Product, Product: Jamur Ss Visual - Label: Z.JSV.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 16:50:10','2022-11-16 16:50:10'),(559,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.JUN.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 16:50:18','2022-11-16 16:50:18'),(560,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.JUNA.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 16:50:18','2022-11-16 16:50:18'),(561,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.JUNB.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 16:50:18','2022-11-16 16:50:18'),(562,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Ss - Label: Z.JUNS.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 16:50:18','2022-11-16 16:50:18'),(563,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.JUJAV.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 16:50:18','2022-11-16 16:50:18'),(564,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.JUJBV.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 16:50:18','2022-11-16 16:50:18'),(565,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.JUJSV.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 16:50:18','2022-11-16 16:50:18'),(566,'Save Not Ultraviolet','Simpan Produk Bukan UV - Debu Shell - X.NMSA.HENDRA.1 - 8','success','plus',1,5,5,'2022-11-16 16:50:24','2022-11-16 16:50:24'),(567,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Debu Shell - Label: Z.DS.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 16:50:24','2022-11-16 16:50:24'),(568,'Save Not Ultraviolet','Simpan Produk Bukan UV - Kulit Tempel - X.NMSA.HENDRA.1 - 8','success','plus',1,5,5,'2022-11-16 16:50:26','2022-11-16 16:50:26'),(569,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Kulit Tempel - Label: Z.KT.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 16:50:26','2022-11-16 16:50:26'),(570,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.HENDRA.1 - 8','success','plus',1,5,5,'2022-11-16 16:50:29','2022-11-16 16:50:29'),(571,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HENDRA.1/141122/Ai.1','info','printer-fill',1,5,5,'2022-11-16 16:50:29','2022-11-16 16:50:29'),(572,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.HENDRA.1/141122/Ai.1','warning','edit',1,5,5,'2022-11-16 16:50:36','2022-11-16 16:50:36'),(573,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2022-11-16 16:50:55','2022-11-16 16:50:55'),(574,'Add Remaining of UV','Tambah Sisa Hasil Debu Shell dari UV.','success','plus',1,5,5,'2022-11-16 16:51:04','2022-11-16 16:51:04'),(575,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-16 16:51:30','2022-11-16 16:51:30'),(576,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-16 16:51:34','2022-11-16 16:51:34'),(577,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2022-11-16 16:53:46','2022-11-16 16:53:46'),(578,'Add Remaining of UV','Tambah Sisa Hasil Debu Shell dari UV.','success','plus',1,5,5,'2022-11-16 16:53:51','2022-11-16 16:53:51'),(579,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-16 16:54:49','2022-11-16 16:54:49'),(580,'Add Remaining of UV','Tambah Sisa Hasil Debu Shell dari UV.','success','plus',1,5,5,'2022-11-16 16:54:52','2022-11-16 16:54:52'),(581,'Add Remaining of UV','Tambah Sisa Hasil Jamur Abcd Visual dari UV.','success','plus',1,5,5,'2022-11-16 17:01:20','2022-11-16 17:01:20'),(582,'Add Remaining of UV','Tambah Sisa Hasil Jamur UV Jamur Abcd Visual dari UV.','success','plus',1,5,5,'2022-11-16 17:01:30','2022-11-16 17:01:30'),(583,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-16 17:03:53','2022-11-16 17:03:53'),(584,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-16 17:03:55','2022-11-16 17:03:55'),(585,'Add Remaining of UV','Tambah Sisa Hasil Jamur UV Jamur Abcd Visual dari UV.','success','plus',1,5,5,'2022-11-16 17:04:56','2022-11-16 17:04:56'),(586,'Add Remaining of UV','Tambah Sisa Hasil Debu Shell dari UV.','success','plus',1,5,5,'2022-11-16 17:05:03','2022-11-16 17:05:03'),(587,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-16 17:05:12','2022-11-16 17:05:12'),(588,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2022-11-16 17:05:16','2022-11-16 17:05:16'),(589,'Add Remaining of UV','Tambah Sisa Hasil Jamur Abcd Visual dari UV.','success','plus',1,5,5,'2022-11-17 03:17:54','2022-11-17 03:17:54'),(590,'Add Remaining of UV','Tambah Sisa Hasil Jamur Bwp Visual dari UV.','success','plus',1,5,5,'2022-11-17 03:18:16','2022-11-17 03:18:16'),(591,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-17 03:18:33','2022-11-17 03:18:33'),(592,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-17 03:18:41','2022-11-17 03:18:41'),(593,'Add Remaining of UV','Tambah Sisa Hasil Jamur UV Jamur Abcd Visual dari UV.','success','plus',1,5,5,'2022-11-17 03:18:44','2022-11-17 03:18:44'),(594,'Add Remaining of UV','Tambah Sisa Hasil Jamur UV Jamur Bwp Visual dari UV.','success','plus',1,5,5,'2022-11-17 03:18:46','2022-11-17 03:18:46'),(595,'Add Remaining of UV','Tambah Sisa Hasil Jamur UV Jamur Bwp Visual dari UV.','success','plus',1,5,5,'2022-11-17 03:18:49','2022-11-17 03:18:49'),(596,'Add Remaining of UV','Tambah Sisa Hasil Jamur UV Jamur Ss Visual dari UV.','success','plus',1,5,5,'2022-11-17 03:18:53','2022-11-17 03:18:53'),(597,'Add Remaining of UV','Tambah Sisa Hasil Jamur UV Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2022-11-17 03:18:55','2022-11-17 03:18:55'),(598,'Add Remaining of UV','Tambah Sisa Hasil Jamur UV Nutmeg Abcd dari UV.','success','plus',1,5,5,'2022-11-17 03:18:57','2022-11-17 03:18:57'),(599,'Add Remaining of UV','Tambah Sisa Hasil Jamur UV Nutmeg Bwp dari UV.','success','plus',1,5,5,'2022-11-17 03:19:00','2022-11-17 03:19:00'),(600,'Add Remaining of UV','Tambah Sisa Hasil Jamur UV Nutmeg Ss dari UV.','success','plus',1,5,5,'2022-11-17 03:19:01','2022-11-17 03:19:01'),(601,'Add Remaining of UV','Tambah Sisa Hasil Jamur Ss Visual dari UV.','success','plus',1,5,5,'2022-11-17 03:19:09','2022-11-17 03:19:09'),(602,'Add Remaining of UV','Tambah Sisa Hasil Kulit Tempel dari UV.','success','plus',1,5,5,'2022-11-17 03:19:11','2022-11-17 03:19:11'),(603,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-17 03:19:28','2022-11-17 03:19:28'),(604,'Add Remaining of UV','Tambah Sisa Hasil Debu Shell dari UV.','success','plus',1,5,5,'2022-11-17 03:20:28','2022-11-17 03:20:28'),(605,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-17 03:21:00','2022-11-17 03:21:00'),(606,'Add Remaining of UV','Tambah Sisa Hasil Debu Shell dari UV.','success','plus',1,5,5,'2022-11-17 03:21:54','2022-11-17 03:21:54'),(607,'Add Remaining of UV','Tambah Sisa Hasil Debu Shell dari UV.','success','plus',1,5,5,'2022-11-17 03:22:01','2022-11-17 03:22:01'),(608,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-17 03:36:32','2022-11-17 03:36:32'),(609,'Add Remaining of UV','Tambah Sisa Hasil Debu Shell dari UV.','success','plus',1,5,5,'2022-11-17 03:39:41','2022-11-17 03:39:41'),(610,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-17 03:42:36','2022-11-17 03:42:36'),(611,'Add Remaining of UV','Tambah Sisa Hasil Debu Shell dari UV.','success','plus',1,5,5,'2022-11-17 03:42:45','2022-11-17 03:42:45'),(612,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-17 03:42:51','2022-11-17 03:42:51'),(613,'Add Remaining of UV','Tambah Sisa Hasil Debu Shell dari UV.','success','plus',1,5,5,'2022-11-17 03:43:02','2022-11-17 03:43:02'),(614,'Add Remaining of UV','Tambah Sisa Hasil Debu Shell dari UV.','success','plus',1,5,5,'2022-11-17 03:45:07','2022-11-17 03:45:07'),(615,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg 80-85, Label Y.NUTME.HENDRA.1/141122/SHi.1, 2 Karung.','info','printer-fill',1,5,5,'2022-11-17 05:34:37','2022-11-17 05:34:37'),(616,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg 80-85, Label Y.NUTME.HENDRA.1/141122/SHi.1, 2 Karung.','info','printer-fill',1,5,5,'2022-11-17 05:34:58','2022-11-17 05:34:58'),(617,'Print Remaining UV Reject Ultraviolet','Print Sisa Hasil Ultraviolet Reject - By Product Debu Shell, Label Z.DS.HENDRA.1/141122/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2022-11-17 05:35:25','2022-11-17 05:35:25'),(618,'Print Remaining UV Reject Ultraviolet','Print Sisa Hasil Ultraviolet Reject - By Product Debu Shell, Label Z.DS.HENDRA.1/141122/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2022-11-17 05:35:48','2022-11-17 05:35:48'),(619,'Print Remaining UV Reject Ultraviolet','Print Sisa Hasil Ultraviolet Reject - By Product Debu Shell, Label Z.DS.HENDRA.1/141122/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2022-11-17 05:35:59','2022-11-17 05:35:59'),(620,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg 80-85, Label Y.NUTME.HENDRA.1/141122/SHi.1, 2 Karung.','info','printer-fill',1,5,5,'2022-11-17 05:36:12','2022-11-17 05:36:12'),(621,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg Abcd dari UV.','success','plus',1,5,5,'2022-11-17 05:36:24','2022-11-17 05:36:24'),(622,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Abcd, Label Y.NA.HENDRA.1/141122/Ci.3, 1 Karung.','info','printer-fill',1,5,5,'2022-11-17 05:36:24','2022-11-17 05:36:24'),(623,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg Bwp dari UV.','success','plus',1,5,5,'2022-11-17 05:36:38','2022-11-17 05:36:38'),(624,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Bwp, Label Y.NB.HENDRA.1/141122/Ci.3, 1 Karung.','info','printer-fill',1,5,5,'2022-11-17 05:36:38','2022-11-17 05:36:38'),(625,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Abcd, Label Y.NA.HENDRA.1/141122/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2022-11-17 05:36:53','2022-11-17 05:36:53'),(626,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Bwp, Label Y.NB.HENDRA.1/141122/SHi.1, 2 Karung.','info','printer-fill',1,5,5,'2022-11-17 05:36:58','2022-11-17 05:36:58'),(627,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-17 05:40:04','2022-11-17 05:40:04'),(628,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg 80-85, Label Y.NUTME.HENDRA.1/141122/SHi.1, 2 Karung.','info','printer-fill',1,5,5,'2022-11-17 05:40:12','2022-11-17 05:40:12'),(629,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg Bwp dari UV.','success','plus',1,5,5,'2022-11-17 05:40:19','2022-11-17 05:40:19'),(630,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Bwp, Label Y.NB.HENDRA.1/141122/SHi.1, 2 Karung.','info','printer-fill',1,5,5,'2022-11-17 05:40:20','2022-11-17 05:40:20'),(631,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-17 05:40:45','2022-11-17 05:40:45'),(632,'Add Remaining of UV','Tambah Sisa Hasil Kulit Tempel dari UV.','success','plus',1,5,5,'2022-11-17 05:40:51','2022-11-17 05:40:51'),(633,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-17 05:41:00','2022-11-17 05:41:00'),(634,'Add Remaining of UV','Tambah Sisa Hasil Kulit Tempel dari UV.','success','plus',1,5,5,'2022-11-17 05:41:06','2022-11-17 05:41:06'),(635,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-17 05:42:02','2022-11-17 05:42:02'),(636,'Add Remaining of UV','Tambah Sisa Hasil Jamur UV Nutmeg Ss dari UV.','success','plus',1,5,5,'2022-11-17 05:42:05','2022-11-17 05:42:05'),(637,'Print Remaining UV Reject Ultraviolet','Print Sisa Hasil Ultraviolet Reject - By Product Jamur UV Nutmeg Ss, Label Z.JUNS.HENDRA.1/141122/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2022-11-17 05:42:05','2022-11-17 05:42:05'),(638,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg Ss dari UV.','success','plus',1,5,5,'2022-11-17 05:42:29','2022-11-17 05:42:29'),(639,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Ss, Label Y.NS.HENDRA.1/141122/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2022-11-17 05:42:30','2022-11-17 05:42:30'),(640,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-17 05:42:37','2022-11-17 05:42:37'),(641,'Add Remaining of UV','Tambah Sisa Hasil Kulit Tempel dari UV.','success','plus',1,5,5,'2022-11-17 05:42:39','2022-11-17 05:42:39'),(642,'Print Remaining UV Reject Ultraviolet','Print Sisa Hasil Ultraviolet Reject - By Product Kulit Tempel, Label Z.KT.HENDRA.1/141122/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2022-11-17 05:42:40','2022-11-17 05:42:40'),(643,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-17 05:42:45','2022-11-17 05:42:45'),(644,'Add Remaining of UV','Tambah Sisa Hasil Jamur UV Jamur Abcd Visual dari UV.','success','plus',1,5,5,'2022-11-17 05:42:49','2022-11-17 05:42:49'),(645,'Print Remaining UV Reject Ultraviolet','Print Sisa Hasil Ultraviolet Reject - By Product Jamur UV Jamur Abcd Visual, Label Z.JUJAV.HENDRA.1/141122/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2022-11-17 05:42:50','2022-11-17 05:42:50'),(646,'Print Not Ultraviolet','Print Bukan Ultraviolet - Label X.NMSA.HENDRA.1, No Karung 135','info','printer-fill',1,5,5,'2022-11-17 06:06:37','2022-11-17 06:06:37'),(647,'Print Not Ultraviolet','Print Bukan Ultraviolet - Label X.NMSA.HENDRA.1, No Karung 133','info','printer-fill',1,5,5,'2022-11-17 06:06:45','2022-11-17 06:06:45'),(648,'Print Not Ultraviolet','Print Bukan Ultraviolet - Label X.NMSA.HENDRA.1, No Karung 134','info','printer-fill',1,5,5,'2022-11-17 06:06:52','2022-11-17 06:06:52'),(649,'Print Not Ultraviolet','Print Bukan Ultraviolet - Label X.NMSA.HENDRA.1, No Karung 135','info','printer-fill',1,5,5,'2022-11-17 06:06:57','2022-11-17 06:06:57'),(650,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-22 08:57:42','2022-11-22 08:57:42'),(651,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-22 08:57:44','2022-11-22 08:57:44'),(652,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-22 08:57:46','2022-11-22 08:57:46'),(653,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-22 08:57:47','2022-11-22 08:57:47'),(654,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-22 08:57:54','2022-11-22 08:57:54'),(655,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-22 08:57:55','2022-11-22 08:57:55'),(656,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-22 08:57:57','2022-11-22 08:57:57'),(657,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-22 08:57:59','2022-11-22 08:57:59'),(658,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-22 08:58:00','2022-11-22 08:58:00'),(659,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-22 08:58:03','2022-11-22 08:58:03'),(660,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-22 08:58:04','2022-11-22 08:58:04'),(661,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-22 08:58:06','2022-11-22 08:58:06'),(662,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-22 08:58:07','2022-11-22 08:58:07'),(663,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-22 08:58:09','2022-11-22 08:58:09'),(664,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-22 08:58:10','2022-11-22 08:58:10'),(665,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-22 08:58:12','2022-11-22 08:58:12'),(666,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg 80-85','warning','edit',1,5,5,'2022-11-22 08:58:34','2022-11-22 08:58:34'),(667,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg 80-85','danger','trash',1,5,5,'2022-11-22 08:58:34','2022-11-22 08:58:34'),(668,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg Abcd','warning','edit',1,5,5,'2022-11-22 08:58:38','2022-11-22 08:58:38'),(669,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg Abcd','danger','trash',1,5,5,'2022-11-22 08:58:38','2022-11-22 08:58:38'),(670,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg Bwp','warning','edit',1,5,5,'2022-11-22 08:58:40','2022-11-22 08:58:40'),(671,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg Bwp','danger','trash',1,5,5,'2022-11-22 08:58:40','2022-11-22 08:58:40'),(672,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg Ss','warning','edit',1,5,5,'2022-11-22 08:58:42','2022-11-22 08:58:42'),(673,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg Ss','danger','trash',1,5,5,'2022-11-22 08:58:42','2022-11-22 08:58:42'),(674,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 9','success','plus',1,5,5,'2022-11-22 08:58:46','2022-11-22 08:58:46'),(675,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 9','success','plus',1,5,5,'2022-11-22 08:58:46','2022-11-22 08:58:46'),(676,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.HENDRA.1 - 10','success','plus',1,5,5,'2022-11-22 08:58:50','2022-11-22 08:58:50'),(677,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.HENDRA.1 - 10','success','plus',1,5,5,'2022-11-22 08:58:50','2022-11-22 08:58:50'),(678,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Bwp - X.NMSA.HENDRA.1 - 11','success','plus',1,5,5,'2022-11-22 08:58:54','2022-11-22 08:58:54'),(679,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Bwp - X.NMSA.HENDRA.1 - 11','success','plus',1,5,5,'2022-11-22 08:58:54','2022-11-22 08:58:54'),(680,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.HENDRA.1 - 12','success','plus',1,5,5,'2022-11-22 08:58:59','2022-11-22 08:58:59'),(681,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.HENDRA.1 - 12','success','plus',1,5,5,'2022-11-22 08:58:59','2022-11-22 08:58:59'),(682,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur UV Nutmeg Abcd - X.NMSA.HENDRA.1 - 177','success','plus',1,5,5,'2022-11-22 08:59:24','2022-11-22 08:59:24'),(683,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.NMSA.HENDRA.1, No Karung 177','info','printer-fill',1,5,5,'2022-11-22 08:59:25','2022-11-22 08:59:25'),(684,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg 80-85','warning','edit',1,5,5,'2022-11-22 09:01:11','2022-11-22 09:01:11'),(685,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg 80-85','danger','trash',1,5,5,'2022-11-22 09:01:11','2022-11-22 09:01:11'),(686,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg Abcd','warning','edit',1,5,5,'2022-11-22 09:01:13','2022-11-22 09:01:13'),(687,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg Abcd','danger','trash',1,5,5,'2022-11-22 09:01:13','2022-11-22 09:01:13'),(688,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg Bwp','warning','edit',1,5,5,'2022-11-22 09:01:14','2022-11-22 09:01:14'),(689,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg Bwp','danger','trash',1,5,5,'2022-11-22 09:01:14','2022-11-22 09:01:14'),(690,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg Ss','warning','edit',1,5,5,'2022-11-22 09:01:17','2022-11-22 09:01:17'),(691,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg Ss','danger','trash',1,5,5,'2022-11-22 09:01:17','2022-11-22 09:01:17'),(692,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 9','success','plus',1,5,5,'2022-11-22 09:01:32','2022-11-22 09:01:32'),(693,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 9','success','plus',1,5,5,'2022-11-22 09:01:32','2022-11-22 09:01:32'),(694,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur UV Nutmeg 80-85 - X.NMSA.HENDRA.1 - 183','success','plus',1,5,5,'2022-11-22 09:01:43','2022-11-22 09:01:43'),(695,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.NMSA.HENDRA.1, No Karung 183','info','printer-fill',1,5,5,'2022-11-22 09:01:44','2022-11-22 09:01:44'),(696,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg 80-85','warning','edit',1,5,5,'2022-11-22 09:02:14','2022-11-22 09:02:14'),(697,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg 80-85','danger','trash',1,5,5,'2022-11-22 09:02:14','2022-11-22 09:02:14'),(698,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 9','success','plus',1,5,5,'2022-11-22 09:02:19','2022-11-22 09:02:19'),(699,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 9','success','plus',1,5,5,'2022-11-22 09:02:19','2022-11-22 09:02:19'),(700,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur UV Nutmeg 80-85 - X.NMSA.HENDRA.1 - 185','success','plus',1,5,5,'2022-11-22 09:02:23','2022-11-22 09:02:23'),(701,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.NMSA.HENDRA.1, No Karung 185','info','printer-fill',1,5,5,'2022-11-22 09:02:24','2022-11-22 09:02:24'),(702,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg 80-85','warning','edit',1,5,5,'2022-11-22 09:04:09','2022-11-22 09:04:09'),(703,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg 80-85','danger','trash',1,5,5,'2022-11-22 09:04:09','2022-11-22 09:04:09'),(704,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 9','success','plus',1,5,5,'2022-11-22 09:04:20','2022-11-22 09:04:20'),(705,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 9','success','plus',1,5,5,'2022-11-22 09:04:20','2022-11-22 09:04:20'),(706,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur UV Nutmeg 80-85 - X.NMSA.HENDRA.1 - 187','success','plus',1,5,5,'2022-11-22 09:04:26','2022-11-22 09:04:26'),(707,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.NMSA.HENDRA.1, No Karung 187','info','printer-fill',1,5,5,'2022-11-22 09:04:27','2022-11-22 09:04:27'),(708,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg 80-85','warning','edit',1,5,5,'2022-11-22 09:08:57','2022-11-22 09:08:57'),(709,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg 80-85','danger','trash',1,5,5,'2022-11-22 09:08:57','2022-11-22 09:08:57'),(710,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 9','success','plus',1,5,5,'2022-11-22 09:09:06','2022-11-22 09:09:06'),(711,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 9','success','plus',1,5,5,'2022-11-22 09:09:06','2022-11-22 09:09:06'),(712,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Jamur UV Nutmeg 80-85 - X.NMSA.HENDRA.1 - 189','success','plus',1,5,5,'2022-11-22 09:09:18','2022-11-22 09:09:18'),(713,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.NMSA.HENDRA.1, No Karung 189','info','printer-fill',1,5,5,'2022-11-22 09:09:19','2022-11-22 09:09:19'),(714,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.HENDRA.1 - 10','success','plus',1,5,5,'2022-11-22 09:22:03','2022-11-22 09:22:03'),(715,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.HENDRA.1 - 10','success','plus',1,5,5,'2022-11-22 09:22:03','2022-11-22 09:22:03'),(716,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Bwp - X.NMSA.HENDRA.1 - 11','success','plus',1,5,5,'2022-11-22 09:22:07','2022-11-22 09:22:07'),(717,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Bwp - X.NMSA.HENDRA.1 - 11','success','plus',1,5,5,'2022-11-22 09:22:07','2022-11-22 09:22:07'),(718,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.HENDRA.1 - 12','success','plus',1,5,5,'2022-11-22 09:22:11','2022-11-22 09:22:11'),(719,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.HENDRA.1 - 12','success','plus',1,5,5,'2022-11-22 09:22:11','2022-11-22 09:22:11'),(720,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg 80-85 - Label: Y.NUTME.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 09:22:29','2022-11-22 09:22:29'),(721,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NA.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 09:22:29','2022-11-22 09:22:29'),(722,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Bwp - Label: Y.NB.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 09:22:29','2022-11-22 09:22:29'),(723,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NS.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 09:22:29','2022-11-22 09:22:29'),(724,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2022-11-22 09:30:06','2022-11-22 09:30:06'),(725,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg 80-85, Label Y.NUTME.HENDRA.1/221122/SHi., 1 Karung.','info','printer-fill',1,5,5,'2022-11-22 09:30:07','2022-11-22 09:30:07'),(726,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-22 09:37:39','2022-11-22 09:37:39'),(727,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg 80-85','warning','edit',1,5,5,'2022-11-22 09:37:46','2022-11-22 09:37:46'),(728,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg 80-85','danger','trash',1,5,5,'2022-11-22 09:37:46','2022-11-22 09:37:46'),(729,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 13','success','plus',1,5,5,'2022-11-22 09:37:51','2022-11-22 09:37:51'),(730,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 13','success','plus',1,5,5,'2022-11-22 09:37:51','2022-11-22 09:37:51'),(731,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg Abcd','warning','edit',1,5,5,'2022-11-22 11:26:46','2022-11-22 11:26:46'),(732,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg Abcd','danger','trash',1,5,5,'2022-11-22 11:26:46','2022-11-22 11:26:46'),(733,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg Bwp','warning','edit',1,5,5,'2022-11-22 11:26:48','2022-11-22 11:26:48'),(734,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg Bwp','danger','trash',1,5,5,'2022-11-22 11:26:48','2022-11-22 11:26:48'),(735,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg Ss','warning','edit',1,5,5,'2022-11-22 11:26:50','2022-11-22 11:26:50'),(736,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg Ss','danger','trash',1,5,5,'2022-11-22 11:26:50','2022-11-22 11:26:50'),(737,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Nutmeg 80-85','warning','edit',1,5,5,'2022-11-22 11:26:51','2022-11-22 11:26:51'),(738,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Nutmeg 80-85','danger','trash',1,5,5,'2022-11-22 11:26:51','2022-11-22 11:26:51'),(739,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 9','success','plus',1,5,5,'2022-11-22 11:26:56','2022-11-22 11:26:56'),(740,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.HENDRA.1 - 9','success','plus',1,5,5,'2022-11-22 11:26:56','2022-11-22 11:26:56'),(741,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.HENDRA.1 - 10','success','plus',1,5,5,'2022-11-22 11:27:01','2022-11-22 11:27:01'),(742,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.HENDRA.1 - 10','success','plus',1,5,5,'2022-11-22 11:27:01','2022-11-22 11:27:01'),(743,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Bwp - X.NMSA.HENDRA.1 - 11','success','plus',1,5,5,'2022-11-22 11:27:06','2022-11-22 11:27:06'),(744,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Bwp - X.NMSA.HENDRA.1 - 11','success','plus',1,5,5,'2022-11-22 11:27:06','2022-11-22 11:27:06'),(745,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.HENDRA.1 - 12','success','plus',1,5,5,'2022-11-22 11:27:13','2022-11-22 11:27:13'),(746,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.HENDRA.1 - 12','success','plus',1,5,5,'2022-11-22 11:27:13','2022-11-22 11:27:13'),(747,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg 80-85 - Label: Y.CIAH.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 14:04:20','2022-11-22 14:04:20'),(748,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Shell Of Nutmeg','warning','edit',1,5,5,'2022-11-22 14:51:09','2022-11-22 14:51:09'),(749,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Shell Of Nutmeg','danger','trash',1,5,5,'2022-11-22 14:51:09','2022-11-22 14:51:09'),(750,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.HENDRA.1 - 13','success','plus',1,5,5,'2022-11-22 14:51:14','2022-11-22 14:51:14'),(751,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-22 14:51:14','2022-11-22 14:51:14'),(752,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 15:01:45','2022-11-22 15:01:45'),(753,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product:  - Label: Z.DBSH.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 15:25:08','2022-11-22 15:25:08'),(754,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product:  - Label: Z.KTEMS.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 15:25:08','2022-11-22 15:25:08'),(755,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Kulit Tempel','warning','edit',1,5,5,'2022-11-22 15:26:06','2022-11-22 15:26:06'),(756,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Kulit Tempel','danger','trash',1,5,5,'2022-11-22 15:26:06','2022-11-22 15:26:06'),(757,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Debu Shell','warning','edit',1,5,5,'2022-11-22 15:26:10','2022-11-22 15:26:10'),(758,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Debu Shell','danger','trash',1,5,5,'2022-11-22 15:26:10','2022-11-22 15:26:10'),(759,'Update Sorting','Update Sortir - X.NMSA.HENDRA.1 - Shell Of Nutmeg','warning','edit',1,5,5,'2022-11-22 15:26:12','2022-11-22 15:26:12'),(760,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HENDRA.1 - Shell Of Nutmeg','danger','trash',1,5,5,'2022-11-22 15:26:12','2022-11-22 15:26:12'),(761,'Save Not Ultraviolet','Simpan Produk Bukan UV - Debu Shell - X.NMSA.HENDRA.1 - 13','success','plus',1,5,5,'2022-11-22 15:26:19','2022-11-22 15:26:19'),(762,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Debu Shell - Label: Z.DS.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-22 15:26:19','2022-11-22 15:26:19'),(763,'Save Not Ultraviolet','Simpan Produk Bukan UV - Kulit Tempel - X.NMSA.HENDRA.1 - 13','success','plus',1,5,5,'2022-11-22 15:26:21','2022-11-22 15:26:21'),(764,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Kulit Tempel - Label: Z.KT.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-22 15:26:21','2022-11-22 15:26:21'),(765,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.HENDRA.1 - 13','success','plus',1,5,5,'2022-11-22 15:26:24','2022-11-22 15:26:24'),(766,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-22 15:26:24','2022-11-22 15:26:24'),(767,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 15:26:45','2022-11-22 15:26:45'),(768,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product:  - Label: Y.SHOFN.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 15:27:09','2022-11-22 15:27:09'),(769,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product:  - Label: Z.DBSH.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 15:27:09','2022-11-22 15:27:09'),(770,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product:  - Label: Z.KLTM.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 15:27:09','2022-11-22 15:27:09'),(771,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SHOFN.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 15:29:26','2022-11-22 15:29:26'),(772,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Debu Shell - Label: Z.DBSH.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 15:29:26','2022-11-22 15:29:26'),(773,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Kulit Tempel - Label: Z.KLTM.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 15:29:26','2022-11-22 15:29:26'),(774,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SHOFN.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 15:31:06','2022-11-22 15:31:06'),(775,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Debu Shell - Label: Z.DBSH.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 15:31:06','2022-11-22 15:31:06'),(776,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Kulit Tempel - Label: Z.KLTM.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 15:31:06','2022-11-22 15:31:06'),(777,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SHOFN.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 15:31:20','2022-11-22 15:31:20'),(778,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Debu Shell - Label: Z.DBSH.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 15:31:20','2022-11-22 15:31:20'),(779,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Kulit Tempel - Label: Z.KLTM.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 15:31:20','2022-11-22 15:31:20'),(780,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Debu Shell - Label: Z.DBSHSD.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 15:34:27','2022-11-22 15:34:27'),(781,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Kulit Tempel - Label: Z.KLTMSD.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 15:34:27','2022-11-22 15:34:27'),(782,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SHOFNSD.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 15:34:27','2022-11-22 15:34:27'),(783,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.JUJAV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-22 16:06:20','2022-11-22 16:06:20'),(784,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.JUJBV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-22 16:06:20','2022-11-22 16:06:20'),(785,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.JUJSV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-22 16:06:20','2022-11-22 16:06:20'),(786,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.JUN.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-22 16:06:20','2022-11-22 16:06:20'),(787,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.JUNA.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-22 16:06:21','2022-11-22 16:06:21'),(788,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.JUNB.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-22 16:06:21','2022-11-22 16:06:21'),(789,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Nutmeg Ss - Label: Z.JUNS.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-22 16:06:21','2022-11-22 16:06:21'),(790,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.KJHKJH.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:12:33','2022-11-22 16:12:33'),(791,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.KJH.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:12:33','2022-11-22 16:12:33'),(792,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.JHK.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:12:33','2022-11-22 16:12:33'),(793,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.J.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:12:33','2022-11-22 16:12:33'),(794,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.KJH.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:12:33','2022-11-22 16:12:33'),(795,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.KJ.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:12:33','2022-11-22 16:12:33'),(796,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Ss - Label: Z.HK.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:12:33','2022-11-22 16:12:33'),(797,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.GOUYG.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:13:11','2022-11-22 16:13:11'),(798,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.OUY.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:13:11','2022-11-22 16:13:11'),(799,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.OUY.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:13:11','2022-11-22 16:13:11'),(800,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.GOU.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:13:11','2022-11-22 16:13:11'),(801,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.G.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:13:11','2022-11-22 16:13:11'),(802,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.YG.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:13:11','2022-11-22 16:13:11'),(803,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Ss - Label: Z.OU.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:13:11','2022-11-22 16:13:11'),(804,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.KJHKJHKJHG.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:16:42','2022-11-22 16:16:42'),(805,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.JHG.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:16:42','2022-11-22 16:16:42'),(806,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.KJHG.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:16:42','2022-11-22 16:16:42'),(807,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.KJHG.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:16:42','2022-11-22 16:16:42'),(808,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.KJH.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:16:42','2022-11-22 16:16:42'),(809,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.KJ.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:16:42','2022-11-22 16:16:42'),(810,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Ss - Label: Z.GKJ.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:16:42','2022-11-22 16:16:42'),(811,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Abcd Visual - Label: Z.JHVKJHVKJHVKJHV.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:17:04','2022-11-22 16:17:04'),(812,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Bwp Visual - Label: Z.KHJVKJHVKJHVK.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:17:04','2022-11-22 16:17:04'),(813,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Ss Visual - Label: Z.VKJHVKJHVKHJ.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:17:04','2022-11-22 16:17:04'),(814,'Print UV Reject','Print UV Reject By Product, Product: Jamur Abcd Visual - Label: Z.JAV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-22 16:17:33','2022-11-22 16:17:33'),(815,'Print UV Reject','Print UV Reject By Product, Product: Jamur Bwp Visual - Label: Z.JBV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-22 16:17:33','2022-11-22 16:17:33'),(816,'Print UV Reject','Print UV Reject By Product, Product: Jamur Ss Visual - Label: Z.JSV.HENDRA.1/141122/Ci.3','info','printer-fill',1,5,5,'2022-11-22 16:17:33','2022-11-22 16:17:33'),(817,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Abcd Visual - Label: Z.KJHKJHK.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:20:30','2022-11-22 16:20:30'),(818,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Bwp Visual - Label: Z.JHK.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:20:30','2022-11-22 16:20:30'),(819,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Ss Visual - Label: Z.JHK.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:20:30','2022-11-22 16:20:30'),(820,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Abcd Visual - Label: Z.1.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:22:08','2022-11-22 16:22:08'),(821,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Bwp Visual - Label: Z.2.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:22:08','2022-11-22 16:22:08'),(822,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Ss Visual - Label: Z.3.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:22:08','2022-11-22 16:22:08'),(823,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Abcd Visual - Label: Z.1.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:22:52','2022-11-22 16:22:52'),(824,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Bwp Visual - Label: Z.2.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:22:52','2022-11-22 16:22:52'),(825,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Ss Visual - Label: Z.3.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:22:52','2022-11-22 16:22:52'),(826,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Abcd Visual - Label: Z.4.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:25:06','2022-11-22 16:25:06'),(827,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Bwp Visual - Label: Z.5.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:25:06','2022-11-22 16:25:06'),(828,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Ss Visual - Label: Z.6.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:25:06','2022-11-22 16:25:06'),(829,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.765.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:25:30','2022-11-22 16:25:30'),(830,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.765.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:25:30','2022-11-22 16:25:30'),(831,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.765.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:25:30','2022-11-22 16:25:30'),(832,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.765765.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:25:30','2022-11-22 16:25:30'),(833,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.6757.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:25:30','2022-11-22 16:25:30'),(834,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.765.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:25:30','2022-11-22 16:25:30'),(835,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Ss - Label: Z.7865.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:25:30','2022-11-22 16:25:30'),(836,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Abcd Visual - Label: Z.456.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:27:39','2022-11-22 16:27:39'),(837,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Bwp Visual - Label: Z.456.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:27:39','2022-11-22 16:27:39'),(838,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Ss Visual - Label: Z.457.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:27:39','2022-11-22 16:27:39'),(839,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.9879.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:28:02','2022-11-22 16:28:02'),(840,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.798798.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:28:02','2022-11-22 16:28:02'),(841,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.798.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:28:02','2022-11-22 16:28:02'),(842,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.798.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:28:02','2022-11-22 16:28:02'),(843,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.798.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:28:02','2022-11-22 16:28:02'),(844,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.798.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:28:02','2022-11-22 16:28:02'),(845,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Ss - Label: Z.798.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:28:02','2022-11-22 16:28:02'),(846,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.9879.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:28:08','2022-11-22 16:28:08'),(847,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.798798.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:28:08','2022-11-22 16:28:08'),(848,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.798.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:28:08','2022-11-22 16:28:08'),(849,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.798.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:28:08','2022-11-22 16:28:08'),(850,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.798.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:28:08','2022-11-22 16:28:08'),(851,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.798.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:28:08','2022-11-22 16:28:08'),(852,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Ss - Label: Z.798.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:28:08','2022-11-22 16:28:08'),(853,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.98798.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:29:22','2022-11-22 16:29:22'),(854,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.798798798.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:29:22','2022-11-22 16:29:22'),(855,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.798798789.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:29:22','2022-11-22 16:29:22'),(856,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.897987.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:29:22','2022-11-22 16:29:22'),(857,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.987.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:29:22','2022-11-22 16:29:22'),(858,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.89798798.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:29:22','2022-11-22 16:29:22'),(859,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Ss - Label: Z.897897.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:29:22','2022-11-22 16:29:22'),(860,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Abcd Visual - Label: Z.28394729837.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:30:14','2022-11-22 16:30:14'),(861,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Bwp Visual - Label: Z.8798.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:30:14','2022-11-22 16:30:14'),(862,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Ss Visual - Label: Z.7.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:30:14','2022-11-22 16:30:14'),(863,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.987987.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:30:30','2022-11-22 16:30:30'),(864,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.987.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:30:30','2022-11-22 16:30:30'),(865,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.987.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:30:30','2022-11-22 16:30:30'),(866,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.98798.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:30:30','2022-11-22 16:30:30'),(867,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.87.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:30:30','2022-11-22 16:30:30'),(868,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.7.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:30:30','2022-11-22 16:30:30'),(869,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Ss - Label: Z.987.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:30:30','2022-11-22 16:30:30'),(870,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Abcd Visual - Label: Z.234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:31:37','2022-11-22 16:31:37'),(871,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Bwp Visual - Label: Z.234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:31:37','2022-11-22 16:31:37'),(872,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Ss Visual - Label: Z.23.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:31:37','2022-11-22 16:31:37'),(873,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:32:50','2022-11-22 16:32:50'),(874,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:32:50','2022-11-22 16:32:50'),(875,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:32:50','2022-11-22 16:32:50'),(876,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:32:50','2022-11-22 16:32:50'),(877,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.234234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:32:50','2022-11-22 16:32:50'),(878,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.23423423.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:32:50','2022-11-22 16:32:50'),(879,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Ss - Label: Z.234234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:32:50','2022-11-22 16:32:50'),(880,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.34534534.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:34:15','2022-11-22 16:34:15'),(881,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.5345345.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:34:15','2022-11-22 16:34:15'),(882,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.345345.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:34:15','2022-11-22 16:34:15'),(883,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.345345.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:34:15','2022-11-22 16:34:15'),(884,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.345345.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:34:15','2022-11-22 16:34:15'),(885,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.345345.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:34:15','2022-11-22 16:34:15'),(886,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Ss - Label: Z.345345.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:34:15','2022-11-22 16:34:15'),(887,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Abcd Visual - Label: Z.456456.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:41:19','2022-11-22 16:41:19'),(888,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Bwp Visual - Label: Z.456456.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:41:19','2022-11-22 16:41:19'),(889,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Ss Visual - Label: Z.456456.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:41:19','2022-11-22 16:41:19'),(890,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.WERWERWER.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:41:42','2022-11-22 16:41:42'),(891,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.WERWERWERWER.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:41:42','2022-11-22 16:41:42'),(892,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.WERWERWE.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:41:42','2022-11-22 16:41:42'),(893,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.WERWER.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:41:42','2022-11-22 16:41:42'),(894,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.TRETRETR.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:41:42','2022-11-22 16:41:42'),(895,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.ETRERTETR.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:41:42','2022-11-22 16:41:42'),(896,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Ss - Label: Z.ETRERT.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:41:42','2022-11-22 16:41:42'),(897,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.WERWERWER.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:43:12','2022-11-22 16:43:12'),(898,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.WERWERWERWER.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:43:12','2022-11-22 16:43:12'),(899,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.WERWERWE.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:43:12','2022-11-22 16:43:12'),(900,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.WERWER.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:43:12','2022-11-22 16:43:12'),(901,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.TRETRETR.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:43:12','2022-11-22 16:43:12'),(902,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.ETRERTETR.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:43:12','2022-11-22 16:43:12'),(903,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Ss - Label: Z.ETRERT.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:43:12','2022-11-22 16:43:12'),(904,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:43:57','2022-11-22 16:43:57'),(905,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:43:57','2022-11-22 16:43:57'),(906,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:43:57','2022-11-22 16:43:57'),(907,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.23423.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:43:57','2022-11-22 16:43:57'),(908,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:43:57','2022-11-22 16:43:57'),(909,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:43:57','2022-11-22 16:43:57'),(910,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Ss - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 16:43:57','2022-11-22 16:43:57'),(911,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2022-11-22 17:21:18','2022-11-22 17:21:18'),(912,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg 80-85, Label Y.NUTME.HENDRA.1/231122/Bi2.1, 1 Karung.','info','printer-fill',1,5,5,'2022-11-22 17:21:19','2022-11-22 17:21:19'),(913,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-22 17:24:28','2022-11-22 17:24:28'),(914,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2022-11-22 17:24:32','2022-11-22 17:24:32'),(915,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg 80-85, Label Y.NUTME.HENDRA.1/231122/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2022-11-22 17:24:32','2022-11-22 17:24:32'),(916,'Add Remaining of UV','Tambah Sisa Hasil Debu Shell dari UV.','success','plus',1,5,5,'2022-11-22 17:30:16','2022-11-22 17:30:16'),(917,'Print Remaining UV Reject Ultraviolet','Print Sisa Hasil Ultraviolet Reject - By Product Debu Shell, Label Z.DS.HENDRA.1/231122/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2022-11-22 17:30:17','2022-11-22 17:30:17'),(918,'Add Remaining of UV','Tambah Sisa Hasil Jamur UV Jamur Abcd Visual dari UV.','success','plus',1,5,5,'2022-11-22 17:30:22','2022-11-22 17:30:22'),(919,'Print Remaining UV Reject Ultraviolet','Print Sisa Hasil Ultraviolet Reject - By Product Jamur UV Jamur Abcd Visual, Label Z.234234.HENDRA.1/231122/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2022-11-22 17:30:22','2022-11-22 17:30:22'),(920,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-22 17:34:33','2022-11-22 17:34:33'),(921,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:35:59','2022-11-22 17:35:59'),(922,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:35:59','2022-11-22 17:35:59'),(923,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:35:59','2022-11-22 17:35:59'),(924,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.23423.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:35:59','2022-11-22 17:35:59'),(925,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:35:59','2022-11-22 17:35:59'),(926,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:35:59','2022-11-22 17:35:59'),(927,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Ss - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:35:59','2022-11-22 17:35:59'),(928,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Abcd Visual - Label: Z.234234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:36:12','2022-11-22 17:36:12'),(929,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Bwp Visual - Label: Z.234342.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:36:12','2022-11-22 17:36:12'),(930,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Ss Visual - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:36:12','2022-11-22 17:36:12'),(931,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Abcd Visual - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:40:46','2022-11-22 17:40:46'),(932,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Bwp Visual - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:40:46','2022-11-22 17:40:46'),(933,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Ss Visual - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:40:46','2022-11-22 17:40:46'),(934,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Abcd Visual - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:41:27','2022-11-22 17:41:27'),(935,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Bwp Visual - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:41:27','2022-11-22 17:41:27'),(936,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Ss Visual - Label: Z.234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:41:27','2022-11-22 17:41:27'),(937,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Abcd Visual - Label: Z.34234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:41:59','2022-11-22 17:41:59'),(938,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Bwp Visual - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:41:59','2022-11-22 17:41:59'),(939,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Ss Visual - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:41:59','2022-11-22 17:41:59'),(940,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.234234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:42:16','2022-11-22 17:42:16'),(941,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:42:16','2022-11-22 17:42:16'),(942,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:42:16','2022-11-22 17:42:16'),(943,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:42:16','2022-11-22 17:42:16'),(944,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:42:16','2022-11-22 17:42:16'),(945,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:42:16','2022-11-22 17:42:16'),(946,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Ss - Label: Z.234234.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:42:16','2022-11-22 17:42:16'),(947,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Abcd Visual - Label: Z.2342376.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:44:38','2022-11-22 17:44:38'),(948,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Bwp Visual - Label: Z.76.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:44:38','2022-11-22 17:44:38'),(949,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Jamur Ss Visual - Label: Z.7.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:44:38','2022-11-22 17:44:38'),(950,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg 80-85 - Label: Z.576.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:44:38','2022-11-22 17:44:38'),(951,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Abcd - Label: Z.76.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:44:38','2022-11-22 17:44:38'),(952,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Bwp - Label: Z.7.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:44:38','2022-11-22 17:44:38'),(953,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur UV Nutmeg Ss - Label: Z.5.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:44:38','2022-11-22 17:44:38'),(954,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Abcd Visual - Label: Z.7987987.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:44:53','2022-11-22 17:44:53'),(955,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Bwp Visual - Label: Z.87.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:44:53','2022-11-22 17:44:53'),(956,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Jamur Ss Visual - Label: Z.87.HENDRA.1/141122/Ci.3','warning','edit',1,5,5,'2022-11-22 17:44:53','2022-11-22 17:44:53'),(957,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2022-11-24 14:04:48','2022-11-24 14:04:48'),(958,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg 80-85, Label Y.NUTME.HENDRA.1/241122/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2022-11-24 14:04:48','2022-11-24 14:04:48'),(959,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2022-11-24 14:04:55','2022-11-24 14:04:55');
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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `label_details`
--

LOCK TABLES `label_details` WRITE;
/*!40000 ALTER TABLE `label_details` DISABLE KEYS */;
INSERT INTO `label_details` VALUES (5,1,1,100.00,0.20,99.80,'X.NMSA.HENDRA.1/1','XNMSAHENDRA11',1,5,5,'2022-11-14 16:18:02','2022-11-14 16:18:46'),(6,1,2,120.00,0.20,119.80,'X.NMSA.HENDRA.1/2','XNMSAHENDRA12',1,5,5,'2022-11-14 16:18:12','2022-11-14 16:18:54'),(7,1,3,125.00,0.20,124.80,'X.NMSA.HENDRA.1/3','XNMSAHENDRA13',1,5,5,'2022-11-14 16:18:22','2022-11-14 16:19:02'),(8,1,4,214.00,0.20,213.80,'X.NMSA.HENDRA.1/4','XNMSAHENDRA14',0,5,5,'2022-11-16 07:40:24','2022-11-16 07:40:36');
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
  `berat_estimasi` float(10,2) NOT NULL,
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
INSERT INTO `labels` VALUES (1,'X.NMSA.HENDRA.1','XNMSAHENDRA1',1000.00,'1',1,1,1,5,5,'2022-11-14 16:16:52','2022-11-14 16:16:52');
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lines`
--

LOCK TABLES `lines` WRITE;
/*!40000 ALTER TABLE `lines` DISABLE KEYS */;
INSERT INTO `lines` VALUES (1,'A',1,5,5,'2022-11-14 15:48:35','2022-11-14 15:48:35'),(2,'B',1,5,5,'2022-11-14 15:48:38','2022-11-14 15:48:38'),(3,'C',1,5,5,'2022-11-14 15:48:40','2022-11-14 15:48:40');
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
INSERT INTO `menu_accesses` VALUES (1,'Supervisor','SUP','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2022-11-14 15:43:10','2022-11-14 15:43:10'),(2,'Supervisor Produksi','SP','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2022-11-14 15:43:10','2022-11-14 15:43:10'),(3,'Super Admin','SA','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2022-11-14 15:43:10','2022-11-14 15:43:10'),(4,'Finance','FIN','Kedatangan Bahan Baku',1,1,1,'2022-11-14 15:43:10','2022-11-14 15:43:10'),(5,'Direktur Utama','DU','Kedatangan Bahan Baku',1,1,1,'2022-11-14 15:43:10','2022-11-14 15:43:10'),(6,'Manager Operasional','MO','Kedatangan Bahan Baku',1,1,1,'2022-11-14 15:43:10','2022-11-14 15:43:10'),(7,'HRD','HRD','Kedatangan Bahan Baku',1,1,1,'2022-11-14 15:43:10','2022-11-14 15:43:10'),(8,'Auditor','AUD','Kedatangan Bahan Baku',1,1,1,'2022-11-14 15:43:10','2022-11-14 15:43:10'),(9,'Kepala Warehouse','KWH','Kedatangan Bahan Baku',1,1,1,'2022-11-14 15:43:10','2022-11-14 15:43:10'),(10,'Admin Warehouse','AWH','Kedatangan Bahan Baku',1,1,1,'2022-11-14 15:43:10','2022-11-14 15:43:10'),(11,'Kepala Produksi','KP','Kedatangan Bahan Baku',1,1,1,'2022-11-14 15:43:10','2022-11-14 15:43:10'),(12,'Admin Produksi','AP','Kedatangan Bahan Baku',1,1,1,'2022-11-14 15:43:10','2022-11-14 15:43:10'),(13,'Karyawan Buruh','KB','Transfer Produksi,Cracking',1,1,1,'2022-11-14 15:43:10','2022-11-14 15:43:10'),(14,'Kepala Quality Control','KQC','Transfer Produksi,Cracking',1,1,1,'2022-11-14 15:43:10','2022-11-14 15:43:10'),(15,'Staff Quality Control','SQC','Transfer Produksi,Cracking',1,1,1,'2022-11-14 15:43:10','2022-11-14 15:43:10');
/*!40000 ALTER TABLE `menu_accesses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `methal_detectors`
--

DROP TABLE IF EXISTS `methal_detectors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `methal_detectors` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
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
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_resets_table',1),(3,'2014_10_12_200000_add_two_factor_columns_to_users_table',1),(4,'2019_08_19_000000_create_failed_jobs_table',1),(5,'2019_12_14_000001_create_personal_access_tokens_table',1),(6,'2022_03_30_122740_create_activity_log_table',1),(7,'2022_03_30_122741_add_event_column_to_activity_log_table',1),(8,'2022_03_30_122742_add_batch_uuid_column_to_activity_log_table',1),(9,'2022_07_17_161027_create_labels_table',1),(10,'2022_07_17_161046_create_label_details_table',1),(11,'2022_07_17_161305_create_websites_table',1),(12,'2022_07_17_161312_create_raw_materials_table',1),(13,'2022_07_17_161321_create_productions_table',1),(14,'2022_07_17_161353_create_transactions_table',1),(15,'2022_07_17_161412_create_suppliers_table',1),(16,'2022_07_17_161449_create_reports_table',1),(17,'2022_07_17_161507_create_crackings_table',1),(18,'2022_07_17_161536_create_histories_table',1),(19,'2022_07_17_161543_create_menu_accesses_table',1),(20,'2022_07_22_003213_create_production_details_table',1),(21,'2022_08_09_223450_create_sack_weights_table',1),(22,'2022_08_12_220044_create_pre_crackings_table',1),(23,'2022_08_12_220136_create_share_lines_table',1),(24,'2022_08_19_182812_create_sortings_table',1),(25,'2022_08_19_182904_create_cuttings_table',1),(26,'2022_08_19_183026_create_work_in_progress_table',1),(27,'2022_08_19_183108_create_rapid_tests_table',1),(28,'2022_08_19_183333_create_ultraviolets_table',1),(29,'2022_08_30_232512_create_reprocesses_table',1),(30,'2022_08_30_232645_create_pallet_productions_table',1),(31,'2022_08_30_232725_create_pallet_warehouses_table',1),(32,'2022_09_07_203812_create_shifts_table',1),(33,'2022_09_07_203908_create_lines_table',1),(34,'2022_09_07_204017_create_methal_detectors_table',1),(35,'2022_09_07_204123_create_rackings_table',1),(36,'2022_09_15_005059_create_ultraviolet_details_table',1),(37,'2022_09_15_005125_create_work_in_progress_details_table',1);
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
  `pallet_content` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pallet_productions`
--

LOCK TABLES `pallet_productions` WRITE;
/*!40000 ALTER TABLE `pallet_productions` DISABLE KEYS */;
INSERT INTO `pallet_productions` VALUES (1,'P/1','P1',0,1,5,5,'2022-11-14 15:46:42','2022-11-16 08:10:18');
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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `production_details`
--

LOCK TABLES `production_details` WRITE;
/*!40000 ALTER TABLE `production_details` DISABLE KEYS */;
INSERT INTO `production_details` VALUES (5,1,1,1,99.00,0.20,99.80,98.80,1.00,1,5,5,'2022-11-14 16:18:46','2022-11-14 16:19:08'),(6,1,1,2,119.00,0.20,119.80,118.80,1.00,1,5,5,'2022-11-14 16:18:54','2022-11-14 16:20:07'),(7,1,1,3,123.00,0.20,124.80,122.80,2.00,1,5,5,'2022-11-14 16:19:02','2022-11-14 16:19:52');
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
INSERT INTO `productions` VALUES (1,'2022-11-14',1,1,5,1,5,5,'2022-11-14 15:51:21','2022-11-14 15:51:21');
/*!40000 ALTER TABLE `productions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rackings`
--

DROP TABLE IF EXISTS `rackings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rackings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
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
INSERT INTO `raw_materials` VALUES (1,1,'NMSA','Nutmeg In Shell A','Nutmeg Bwp,Jamur Abcd Visual,Jamur Bwp Visual,Jamur Ss Visual,Shell Of Nutmeg,Kulit Tempel,Debu Shell,Nutmeg Abcd,Nutmeg Ss,Nutmeg 80-85',1,5,5,'2022-11-14 15:46:14','2022-11-14 15:46:14');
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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sack_weights`
--

LOCK TABLES `sack_weights` WRITE;
/*!40000 ALTER TABLE `sack_weights` DISABLE KEYS */;
INSERT INTO `sack_weights` VALUES (1,0.20,1,5,5,'2022-11-14 15:46:35','2022-11-14 15:46:35');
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `share_lines`
--

LOCK TABLES `share_lines` WRITE;
/*!40000 ALTER TABLE `share_lines` DISABLE KEYS */;
INSERT INTO `share_lines` VALUES (1,1,1,'A',5,'2,3',1,1,1,5,5,'2022-11-14 15:54:50','2022-11-14 15:54:50'),(2,1,1,'B',5,'2,3',1,2,1,5,5,'2022-11-14 15:54:58','2022-11-14 15:54:58'),(4,1,1,'C',5,'2,3',1,3,1,5,5,'2022-11-14 15:55:36','2022-11-14 15:55:36');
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
INSERT INTO `shifts` VALUES (1,'Shift 1','07:00:00','12:00:00',1,5,5,'2022-11-14 15:46:56','2022-11-14 15:47:37'),(2,'Shift 2','12:00:00','17:00:00',1,5,5,'2022-11-14 15:48:07','2022-11-14 15:48:07'),(3,'Shift 3','17:00:00','22:00:00',1,5,5,'2022-11-14 15:48:17','2022-11-14 15:48:28');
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
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sortings`
--

LOCK TABLES `sortings` WRITE;
/*!40000 ALTER TABLE `sortings` DISABLE KEYS */;
INSERT INTO `sortings` VALUES (16,1,1,4,1,1,'Nutmeg Abcd',16.00,1.00,15.00,6.80,0,1,3,5,5,'2022-11-14 16:20:41','2022-11-22 11:27:01'),(17,1,1,4,1,2,'Nutmeg Ss',17.00,1.00,16.00,6.80,0,1,3,5,5,'2022-11-14 16:20:41','2022-11-22 11:27:13'),(18,1,1,4,1,3,'Nutmeg 80-85',18.00,1.00,17.00,6.80,0,1,3,5,5,'2022-11-14 16:20:41','2022-11-22 11:26:56'),(19,1,1,4,1,4,'Nutmeg Bwp',20.00,1.00,19.00,6.80,0,1,3,5,5,'2022-11-14 16:20:41','2022-11-22 11:27:06'),(20,1,1,4,1,5,'Shell Of Nutmeg',15.00,1.00,14.00,6.80,0,1,9,5,5,'2022-11-14 16:20:41','2022-11-22 15:26:24'),(21,1,1,4,1,1,'Jamur Abcd Visual',4.00,1.00,3.00,6.80,0,0,3,5,5,'2022-11-14 16:20:51','2022-11-16 16:40:13'),(22,1,1,4,1,2,'Jamur Bwp Visual',3.00,1.00,2.00,6.80,0,0,3,5,5,'2022-11-14 16:20:51','2022-11-16 16:40:17'),(23,1,1,4,1,3,'Jamur Ss Visual',4.00,1.00,3.00,6.80,0,0,3,5,5,'2022-11-14 16:20:51','2022-11-16 16:40:23'),(24,1,1,4,1,4,'Kulit Tempel',2.00,1.00,1.00,6.80,0,0,9,5,5,'2022-11-14 16:20:51','2022-11-22 15:26:21'),(25,1,1,4,1,5,'Debu Shell',4.00,1.00,3.00,6.80,0,0,9,5,5,'2022-11-14 16:20:51','2022-11-22 15:26:19'),(26,1,1,1,2,1,'Nutmeg Abcd',20.00,1.00,19.00,1.80,0,1,3,5,5,'2022-11-14 16:42:25','2022-11-16 16:49:06'),(27,1,1,1,2,2,'Nutmeg Ss',15.00,1.00,14.00,1.80,0,1,3,5,5,'2022-11-14 16:42:25','2022-11-16 16:49:17'),(28,1,1,1,2,3,'Nutmeg 80-85',30.00,1.00,29.00,1.80,0,1,3,5,5,'2022-11-14 16:42:25','2022-11-16 16:49:02'),(29,1,1,1,2,4,'Nutmeg Bwp',20.00,1.00,19.00,1.80,0,1,3,5,5,'2022-11-14 16:42:25','2022-11-16 16:49:14'),(30,1,1,1,2,5,'Shell Of Nutmeg',20.00,1.00,19.00,1.80,0,1,9,5,5,'2022-11-14 16:42:25','2022-11-16 16:50:29'),(31,1,1,1,2,1,'Jamur Bwp Visual',3.00,1.00,2.00,1.80,0,0,3,5,5,'2022-11-14 16:42:38','2022-11-16 16:50:02'),(32,1,1,1,2,2,'Jamur Abcd Visual',4.00,1.00,3.00,1.80,0,0,3,5,5,'2022-11-14 16:42:38','2022-11-16 16:49:58'),(33,1,1,1,2,3,'Jamur Ss Visual',3.00,1.00,2.00,1.80,0,0,3,5,5,'2022-11-14 16:42:38','2022-11-16 16:50:07'),(34,1,1,1,2,4,'Kulit Tempel',7.00,1.00,6.00,1.80,0,0,9,5,5,'2022-11-14 16:42:38','2022-11-16 16:50:26'),(35,1,1,1,2,5,'Debu Shell',6.00,1.00,5.00,1.80,0,0,9,5,5,'2022-11-14 16:42:38','2022-11-16 16:50:24'),(36,1,1,2,3,1,'Nutmeg Abcd',20.00,1.00,19.00,0.80,0,1,3,5,5,'2022-11-14 16:43:00','2022-11-16 16:46:08'),(37,1,1,2,3,2,'Nutmeg Ss',30.00,1.00,29.00,0.80,0,1,3,5,5,'2022-11-14 16:43:00','2022-11-16 16:46:16'),(38,1,1,2,3,3,'Nutmeg 80-85',30.00,1.00,29.00,0.80,0,1,3,5,5,'2022-11-14 16:43:00','2022-11-16 16:46:03'),(39,1,1,2,3,4,'Nutmeg Bwp',17.00,1.00,16.00,0.80,0,1,3,5,5,'2022-11-14 16:43:00','2022-11-16 16:46:12'),(40,1,1,2,3,5,'Shell Of Nutmeg',25.00,1.00,24.00,0.80,0,1,9,5,5,'2022-11-14 16:43:00','2022-11-16 16:48:40'),(46,1,1,2,3,1,'Jamur Abcd Visual',3.00,1.00,2.00,0.80,0,0,3,5,5,'2022-11-14 17:02:51','2022-11-16 16:47:06'),(47,1,1,2,3,2,'Jamur Bwp Visual',2.00,1.00,1.00,0.80,0,0,3,5,5,'2022-11-14 17:02:51','2022-11-16 16:47:18'),(48,1,1,2,3,3,'Jamur Ss Visual',3.00,1.00,2.00,0.80,0,0,3,5,5,'2022-11-14 17:02:51','2022-11-16 16:47:25'),(49,1,1,2,3,4,'Kulit Tempel',2.00,1.00,1.00,0.80,0,0,9,5,5,'2022-11-14 17:02:51','2022-11-16 16:48:38'),(50,1,1,2,3,5,'Debu Shell',2.00,1.00,1.00,0.80,0,0,9,5,5,'2022-11-14 17:02:51','2022-11-16 16:48:35');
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
INSERT INTO `suppliers` VALUES (1,'Hendra','HENDRA',1,1,5,5,'2022-11-14 15:48:52','2022-11-14 15:48:52');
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
-- Table structure for table `ultraviolet_details`
--

DROP TABLE IF EXISTS `ultraviolet_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ultraviolet_details` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ultraviolet_details`
--

LOCK TABLES `ultraviolet_details` WRITE;
/*!40000 ALTER TABLE `ultraviolet_details` DISABLE KEYS */;
/*!40000 ALTER TABLE `ultraviolet_details` ENABLE KEYS */;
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
  `status` int(11) NOT NULL,
  `status_wip` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=216 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ultraviolets`
--

LOCK TABLES `ultraviolets` WRITE;
/*!40000 ALTER TABLE `ultraviolets` DISABLE KEYS */;
INSERT INTO `ultraviolets` VALUES (91,1,1,4,6,'Jamur Abcd Visual',3.00,1.00,2.00,1.00,0,1,3.00,NULL,NULL,2.00,2.00,NULL,NULL,NULL,0,'Z.7987987.HENDRA.1/141122/Ci.3','Z7987987HENDRA1141122Ci3',0,0,5,5,'2022-11-16 16:40:13','2022-11-22 17:44:53'),(92,1,1,4,6,'Jamur UV Jamur Abcd Visual',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,1.00,NULL,NULL,NULL,NULL,0,'Z.2342376.HENDRA.1/141122/Ci.3','Z2342376HENDRA1141122Ci3',0,0,5,5,'2022-11-16 16:40:13','2022-11-22 17:44:38'),(93,1,1,4,7,'Jamur Bwp Visual',2.00,1.00,1.00,1.00,0,1,2.00,NULL,NULL,1.00,1.00,NULL,NULL,NULL,0,'Z.87.HENDRA.1/141122/Ci.3','Z87HENDRA1141122Ci3',0,0,5,5,'2022-11-16 16:40:17','2022-11-22 17:44:53'),(94,1,1,4,7,'Jamur UV Jamur Bwp Visual',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,1.00,1.00,NULL,NULL,NULL,0,'Z.76.HENDRA.1/141122/Ci.3','Z76HENDRA1141122Ci3',0,0,5,5,'2022-11-16 16:40:17','2022-11-22 17:44:38'),(95,1,1,4,8,'Jamur Ss Visual',3.00,1.00,2.00,1.00,0,1,3.00,NULL,NULL,2.00,2.00,NULL,NULL,NULL,0,'Z.87.HENDRA.1/141122/Ci.3','Z87HENDRA1141122Ci3',0,0,5,5,'2022-11-16 16:40:23','2022-11-22 17:44:53'),(96,1,1,4,8,'Jamur UV Jamur Ss Visual',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,1.00,1.00,NULL,NULL,NULL,0,'Z.7.HENDRA.1/141122/Ci.3','Z7HENDRA1141122Ci3',0,0,5,5,'2022-11-16 16:40:23','2022-11-22 17:44:38'),(100,1,1,2,1,'Nutmeg 80-85',29.00,1.00,28.00,1.00,1,1,29.00,10.04,2,7.92,7.92,NULL,NULL,NULL,0,'Y.NUTME.HENDRA.1/141122/Bi.2','YNUTMEHENDRA1141122Bi2',0,0,5,5,'2022-11-16 16:46:03','2022-11-24 14:04:48'),(101,1,1,2,1,'Jamur UV Nutmeg 80-85',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,1.00,1.00,NULL,NULL,NULL,0,'Z.JUN.HENDRA.1/141122/Bi.2','ZJUNHENDRA1141122Bi2',0,0,5,5,'2022-11-16 16:46:03','2022-11-17 03:18:55'),(102,1,1,2,2,'Nutmeg Abcd',19.00,1.00,18.00,1.00,1,1,19.00,10.04,1,7.96,7.96,NULL,NULL,NULL,0,'Y.NA.HENDRA.1/141122/Bi.2','YNAHENDRA1141122Bi2',0,0,5,5,'2022-11-16 16:46:08','2022-11-17 05:36:24'),(103,1,1,2,2,'Jamur UV Nutmeg Abcd',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,1.00,1.00,NULL,NULL,NULL,0,'Z.JUNA.HENDRA.1/141122/Bi.2','ZJUNAHENDRA1141122Bi2',0,0,5,5,'2022-11-16 16:46:08','2022-11-17 03:18:57'),(104,1,1,2,3,'Nutmeg Bwp',16.00,1.00,15.00,1.00,1,1,16.00,10.04,1,4.96,4.96,NULL,NULL,NULL,0,'Y.NB.HENDRA.1/141122/Bi.2','YNBHENDRA1141122Bi2',0,0,5,5,'2022-11-16 16:46:12','2022-11-17 05:40:19'),(105,1,1,2,3,'Jamur UV Nutmeg Bwp',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,1.00,1.00,NULL,NULL,NULL,0,'Z.JUNB.HENDRA.1/141122/Bi.2','ZJUNBHENDRA1141122Bi2',0,0,5,5,'2022-11-16 16:46:12','2022-11-17 03:19:00'),(106,1,1,2,4,'Nutmeg Ss',29.00,1.00,28.00,1.00,1,1,29.00,10.04,2,7.92,7.92,NULL,NULL,NULL,0,'Y.NS.HENDRA.1/141122/Bi.2','YNSHENDRA1141122Bi2',0,0,5,5,'2022-11-16 16:46:16','2022-11-17 05:42:29'),(107,1,1,2,4,'Jamur UV Nutmeg Ss',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,1.00,1.00,NULL,NULL,NULL,0,'Z.JUNS.HENDRA.1/141122/Bi.2','ZJUNSHENDRA1141122Bi2',0,0,5,5,'2022-11-16 16:46:16','2022-11-17 05:42:05'),(110,1,1,2,6,'Jamur Abcd Visual',2.00,1.00,1.00,1.00,0,1,2.00,NULL,NULL,1.00,1.00,NULL,NULL,NULL,0,'Z.JAV.HENDRA.1/141122/Bi.2','ZJAVHENDRA1141122Bi2',0,0,5,5,'2022-11-16 16:47:06','2022-11-17 03:17:54'),(111,1,1,2,6,'Jamur UV Jamur Abcd Visual',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,1.00,NULL,NULL,NULL,NULL,0,'Z.JUJAV.HENDRA.1/141122/Bi.2','ZJUJAVHENDRA1141122Bi2',0,0,5,5,'2022-11-16 16:47:06','2022-11-22 17:30:22'),(112,1,1,2,7,'Jamur Bwp Visual',1.00,1.00,0.00,1.00,0,1,1.00,NULL,NULL,0.00,0.00,NULL,NULL,NULL,0,'Z.JBV.HENDRA.1/141122/Bi.2','ZJBVHENDRA1141122Bi2',0,0,5,5,'2022-11-16 16:47:18','2022-11-17 03:18:16'),(113,1,1,2,7,'Jamur UV Jamur Bwp Visual',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,1.00,1.00,NULL,NULL,NULL,0,'Z.JUJBV.HENDRA.1/141122/Bi.2','ZJUJBVHENDRA1141122Bi2',0,0,5,5,'2022-11-16 16:47:18','2022-11-17 03:18:46'),(114,1,1,2,8,'Jamur Ss Visual',2.00,1.00,1.00,1.00,0,1,2.00,NULL,NULL,1.00,1.00,NULL,NULL,NULL,0,'Z.JSV.HENDRA.1/141122/Bi.2','ZJSVHENDRA1141122Bi2',0,0,5,5,'2022-11-16 16:47:25','2022-11-17 03:19:09'),(115,1,1,2,8,'Jamur UV Jamur Ss Visual',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,1.00,1.00,NULL,NULL,NULL,0,'Z.JUJSV.HENDRA.1/141122/Bi.2','ZJUJSVHENDRA1141122Bi2',0,0,5,5,'2022-11-16 16:47:25','2022-11-17 03:18:53'),(116,1,1,2,3,'Debu Shell',2.00,1.00,1.00,0.80,0,1,1.00,NULL,NULL,1.00,NULL,NULL,NULL,NULL,95,'Z.DS.HENDRA.1/141122/Bi.2','ZDSHENDRA1141122Bi2',0,0,5,5,'2022-11-16 16:48:35','2022-11-22 17:30:16'),(117,1,1,2,3,'Kulit Tempel',2.00,1.00,1.00,0.80,0,1,1.00,NULL,NULL,1.00,1.00,NULL,NULL,NULL,95,'Z.KT.HENDRA.1/141122/Bi.2','ZKTHENDRA1141122Bi2',0,0,5,5,'2022-11-16 16:48:38','2022-11-17 05:42:39'),(118,1,1,2,3,'Shell Of Nutmeg',25.00,1.00,24.00,0.80,1,1,24.00,10.04,2,3.92,3.92,NULL,NULL,NULL,95,'Y.SON.HENDRA.1/141122/Bi.2','YSONHENDRA1141122Bi2',0,0,5,5,'2022-11-16 16:48:40','2022-11-16 16:48:49'),(119,1,1,1,1,'Nutmeg 80-85',29.00,1.00,28.00,1.00,1,1,29.00,10.04,2,7.92,7.92,NULL,NULL,NULL,0,'Y.NUTME.HENDRA.1/141122/Ai.1','YNUTMEHENDRA1141122Ai1',0,0,5,5,'2022-11-16 16:49:02','2022-11-24 14:04:48'),(120,1,1,1,1,'Jamur UV Nutmeg 80-85',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,1.00,1.00,NULL,NULL,NULL,0,'Z.JUN.HENDRA.1/141122/Ai.1','ZJUNHENDRA1141122Ai1',0,0,5,5,'2022-11-16 16:49:02','2022-11-17 03:18:55'),(121,1,1,1,2,'Nutmeg Abcd',19.00,1.00,18.00,1.00,1,1,19.00,10.04,1,7.96,7.96,NULL,NULL,NULL,0,'Y.NA.HENDRA.1/141122/Ai.1','YNAHENDRA1141122Ai1',0,0,5,5,'2022-11-16 16:49:06','2022-11-17 05:36:24'),(122,1,1,1,2,'Jamur UV Nutmeg Abcd',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,1.00,1.00,NULL,NULL,NULL,0,'Z.JUNA.HENDRA.1/141122/Ai.1','ZJUNAHENDRA1141122Ai1',0,0,5,5,'2022-11-16 16:49:06','2022-11-17 03:18:57'),(123,1,1,1,3,'Nutmeg Bwp',19.00,1.00,18.00,1.00,1,1,19.00,10.04,1,7.96,7.96,NULL,NULL,NULL,0,'Y.NB.HENDRA.1/141122/Ai.1','YNBHENDRA1141122Ai1',0,0,5,5,'2022-11-16 16:49:14','2022-11-17 05:40:19'),(124,1,1,1,3,'Jamur UV Nutmeg Bwp',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,1.00,1.00,NULL,NULL,NULL,0,'Z.JUNB.HENDRA.1/141122/Ai.1','ZJUNBHENDRA1141122Ai1',0,0,5,5,'2022-11-16 16:49:14','2022-11-17 03:19:00'),(125,1,1,1,4,'Nutmeg Ss',14.00,1.00,13.00,1.00,1,1,14.00,10.04,1,2.96,2.96,NULL,NULL,NULL,0,'Y.NS.HENDRA.1/141122/Ai.1','YNSHENDRA1141122Ai1',0,0,5,5,'2022-11-16 16:49:17','2022-11-17 05:42:29'),(126,1,1,1,4,'Jamur UV Nutmeg Ss',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,1.00,1.00,NULL,NULL,NULL,0,'Z.JUNS.HENDRA.1/141122/Ai.1','ZJUNSHENDRA1141122Ai1',0,0,5,5,'2022-11-16 16:49:17','2022-11-17 05:42:05'),(127,1,1,1,5,'Jamur Abcd Visual',3.00,1.00,2.00,1.00,0,1,3.00,NULL,NULL,2.00,2.00,NULL,NULL,NULL,0,'Z.JAV.HENDRA.1/141122/Ai.1','ZJAVHENDRA1141122Ai1',0,0,5,5,'2022-11-16 16:49:58','2022-11-17 03:17:54'),(128,1,1,1,5,'Jamur UV Jamur Abcd Visual',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,1.00,NULL,NULL,NULL,NULL,0,'Z.JUJAV.HENDRA.1/141122/Ai.1','ZJUJAVHENDRA1141122Ai1',0,0,5,5,'2022-11-16 16:49:58','2022-11-22 17:30:22'),(129,1,1,1,6,'Jamur Bwp Visual',2.00,1.00,1.00,1.00,0,1,2.00,NULL,NULL,1.00,1.00,NULL,NULL,NULL,0,'Z.JBV.HENDRA.1/141122/Ai.1','ZJBVHENDRA1141122Ai1',0,0,5,5,'2022-11-16 16:50:02','2022-11-17 03:18:16'),(130,1,1,1,6,'Jamur UV Jamur Bwp Visual',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,1.00,1.00,NULL,NULL,NULL,0,'Z.JUJBV.HENDRA.1/141122/Ai.1','ZJUJBVHENDRA1141122Ai1',0,0,5,5,'2022-11-16 16:50:02','2022-11-17 03:18:46'),(131,1,1,1,7,'Jamur Ss Visual',2.00,1.00,1.00,1.00,0,1,2.00,NULL,NULL,1.00,1.00,NULL,NULL,NULL,0,'Z.JSV.HENDRA.1/141122/Ai.1','ZJSVHENDRA1141122Ai1',0,0,5,5,'2022-11-16 16:50:07','2022-11-17 03:19:09'),(132,1,1,1,7,'Jamur UV Jamur Ss Visual',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,1.00,1.00,NULL,NULL,NULL,0,'Z.JUJSV.HENDRA.1/141122/Ai.1','ZJUJSVHENDRA1141122Ai1',0,0,5,5,'2022-11-16 16:50:07','2022-11-17 03:18:53'),(133,1,1,1,2,'Debu Shell',6.00,1.00,5.00,1.80,0,1,5.00,NULL,NULL,5.00,NULL,NULL,NULL,NULL,95,'Z.DS.HENDRA.1/141122/Ai.1','ZDSHENDRA1141122Ai1',0,0,5,5,'2022-11-16 16:50:24','2022-11-22 17:30:16'),(134,1,1,1,2,'Kulit Tempel',7.00,1.00,6.00,1.80,0,1,6.00,NULL,NULL,6.00,6.00,NULL,NULL,NULL,95,'Z.KT.HENDRA.1/141122/Ai.1','ZKTHENDRA1141122Ai1',0,0,5,5,'2022-11-16 16:50:26','2022-11-17 05:42:39'),(135,1,1,1,2,'Shell Of Nutmeg',20.00,1.00,19.00,1.80,1,1,19.00,10.04,1,8.96,8.96,NULL,NULL,NULL,95,'Y.SON.HENDRA.1/141122/Ai.1','YSONHENDRA1141122Ai1',0,0,5,5,'2022-11-16 16:50:29','2022-11-16 16:50:36'),(199,1,1,4,9,'Nutmeg 80-85',15.00,1.00,14.00,3.00,1,1,17.00,10.04,1,3.96,3.96,NULL,NULL,NULL,0,'Y.CIAH.HENDRA.1/141122/Ci.3','YCIAHHENDRA1141122Ci3',0,0,5,5,'2022-11-22 11:26:56','2022-11-24 14:04:48'),(200,1,1,4,9,'Jamur UV Nutmeg 80-85',3.00,0.00,3.00,3.00,0,0,3.00,NULL,NULL,3.00,3.00,NULL,NULL,NULL,0,'Z.576.HENDRA.1/141122/Ci.3','Z576HENDRA1141122Ci3',0,0,5,5,'2022-11-22 11:26:56','2022-11-22 17:44:38'),(201,1,1,4,10,'Nutmeg Abcd',14.00,1.00,13.00,2.00,1,1,15.00,NULL,NULL,13.00,13.00,NULL,NULL,NULL,0,NULL,NULL,0,0,5,5,'2022-11-22 11:27:01','2022-11-22 11:27:01'),(202,1,1,4,10,'Jamur UV Nutmeg Abcd',2.00,0.00,2.00,2.00,0,0,2.00,NULL,NULL,2.00,2.00,NULL,NULL,NULL,0,'Z.76.HENDRA.1/141122/Ci.3','Z76HENDRA1141122Ci3',0,0,5,5,'2022-11-22 11:27:01','2022-11-22 17:44:38'),(203,1,1,4,11,'Nutmeg Bwp',19.00,1.00,18.00,1.00,1,1,19.00,NULL,NULL,18.00,18.00,NULL,NULL,NULL,0,NULL,NULL,0,0,5,5,'2022-11-22 11:27:06','2022-11-22 11:27:06'),(204,1,1,4,11,'Jamur UV Nutmeg Bwp',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,1.00,1.00,NULL,NULL,NULL,0,'Z.7.HENDRA.1/141122/Ci.3','Z7HENDRA1141122Ci3',0,0,5,5,'2022-11-22 11:27:06','2022-11-22 17:44:38'),(205,1,1,4,12,'Nutmeg Ss',14.00,1.00,13.00,3.00,1,1,16.00,NULL,NULL,13.00,13.00,NULL,NULL,NULL,0,NULL,NULL,0,0,5,5,'2022-11-22 11:27:13','2022-11-22 11:27:13'),(206,1,1,4,12,'Jamur UV Nutmeg Ss',3.00,0.00,3.00,3.00,0,0,3.00,NULL,NULL,3.00,3.00,NULL,NULL,NULL,0,'Z.5.HENDRA.1/141122/Ci.3','Z5HENDRA1141122Ci3',0,0,5,5,'2022-11-22 11:27:13','2022-11-22 17:44:38'),(208,1,1,4,1,'Debu Shell',4.00,1.00,3.00,6.80,0,1,3.00,NULL,NULL,3.00,NULL,NULL,NULL,NULL,95,'Z.DS.HENDRA.1/141122/Ci.3','ZDSHENDRA1141122Ci3',0,0,5,5,'2022-11-22 15:26:19','2022-11-22 17:30:16'),(209,1,1,4,1,'Kulit Tempel',2.00,1.00,1.00,6.80,0,1,1.00,NULL,NULL,1.00,1.00,NULL,NULL,NULL,95,'Z.KT.HENDRA.1/141122/Ci.3','ZKTHENDRA1141122Ci3',0,0,5,5,'2022-11-22 15:26:21','2022-11-22 15:26:21'),(210,1,1,4,1,'Shell Of Nutmeg',15.00,1.00,14.00,6.80,1,1,14.00,10.04,1,3.96,3.96,NULL,NULL,NULL,95,'Y.SHOFNSD.HENDRA.1/141122/Ci.3','YSHOFNSDHENDRA1141122Ci3',0,0,5,5,'2022-11-22 15:26:24','2022-11-22 15:34:27'),(213,0,1,NULL,1,'Debu Shell',0.00,0.00,0.00,0.00,0,1,9.00,NULL,NULL,9.00,9.00,NULL,NULL,NULL,93,'Z.DS.HENDRA.1/231122/SHi.1','ZDSHENDRA1231122SHi1',0,0,5,5,'2022-11-22 17:30:16','2022-11-22 17:30:16'),(214,0,1,NULL,1,'Jamur UV Jamur Abcd Visual',0.00,0.00,0.00,0.00,0,0,3.00,NULL,NULL,3.00,3.00,NULL,NULL,NULL,93,'Z.234234.HENDRA.1/231122/SHi.1','Z234234HENDRA1231122SHi1',0,0,5,5,'2022-11-22 17:30:22','2022-11-22 17:30:22');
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
INSERT INTO `users` VALUES (1,'Administrator',NULL,NULL,NULL,1,'SA','administrator@gmail.com',NULL,'$2y$10$PD477vSYwl8uwRwJGy7IkewknzDt9SSgxNGFtTY/9xT02g4UazvMG',NULL,NULL,NULL,1,1,NULL,'2022-11-14 15:43:08','2022-11-14 15:43:08'),(2,'Developer',NULL,NULL,NULL,1,'SA','developer@gmail.com',NULL,'$2y$10$lNoRxRPHU0IBKyEqpA31O.d2p53fL.l3wdvewRTC.yskXtOq2Nlr6',NULL,NULL,NULL,2,2,NULL,'2022-11-14 15:43:08','2022-11-14 15:43:08'),(3,'Programmer',NULL,NULL,NULL,1,'SA','programmer@gmail.com',NULL,'$2y$10$UkmpCJjQPyN.o/9G1.y9zemwlteNp.CExTMAmMTHA1RXw7yTiNBnq',NULL,NULL,NULL,3,3,NULL,'2022-11-14 15:43:08','2022-11-14 15:43:08'),(4,'User',NULL,NULL,NULL,0,'FIN','user@gmail.com',NULL,'$2y$10$W0gZf621ELKCHZhh/vUEcuT3oBQTzbkdMKYWUkDcWh6/kPATBM2VK',NULL,NULL,NULL,4,4,NULL,'2022-11-14 15:43:08','2022-11-14 15:43:08'),(5,'Akbar Bintang Mahendra',NULL,NULL,NULL,1,'SA','akbarbintangmahendra@gmail.com',NULL,'$2y$10$LttEVWx6GYckgsf7jz2PjeHNTtc/UrzV5v.RT1ue9aUbHNI5yKX7K',NULL,NULL,NULL,5,5,'vkBzVCda2IWFiNhrYB3A1Y74dDE7efiqbE3EOWxoR4JZ2WVFTm1PRTDoLKow','2022-11-14 15:43:08','2022-11-14 15:43:08');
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
  `id_ultraviolet` bigint(20) DEFAULT NULL,
  `total_karung` int(11) NOT NULL,
  `max_contains` int(11) NOT NULL,
  `status_contains` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
  `id_ultraviolet` bigint(20) DEFAULT NULL,
  `no_bagian` int(11) NOT NULL,
  `sampel` double(10,2) NOT NULL,
  `hasil_sampel` double(10,2) NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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

-- Dump completed on 2022-11-24 21:51:01
