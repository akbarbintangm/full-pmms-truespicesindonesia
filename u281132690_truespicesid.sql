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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `crackings`
--

LOCK TABLES `crackings` WRITE;
/*!40000 ALTER TABLE `crackings` DISABLE KEYS */;
INSERT INTO `crackings` VALUES (1,1,1,1,0.00,0.00,97.00,0.50,96.00,95.50,0.00,1.00,'0','0',1,6,6,'2022-09-17 21:23:43','2022-09-17 21:35:48'),(2,1,1,2,0.00,0.00,97.00,0.50,96.00,95.50,0.00,1.00,'0','0',1,6,6,'2022-09-17 21:23:47','2022-09-17 21:26:40'),(3,1,1,3,0.00,0.00,97.00,0.50,96.00,95.50,0.00,1.00,'0','0',1,6,6,'2022-09-17 21:23:50','2022-09-17 21:26:42'),(4,1,1,4,0.00,0.00,97.00,0.50,96.00,95.50,0.00,1.00,'0','0',0,6,6,'2022-09-17 21:23:54','2022-09-17 21:24:15'),(5,1,1,5,0.00,0.00,97.00,0.50,96.00,95.50,0.00,1.00,'0','0',0,6,6,'2022-09-17 21:23:57','2022-09-17 21:24:20');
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
  `produk_bahan_baku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `berat_bruto_cutting` double(10,2) NOT NULL,
  `berat_keranjang_cutting` double(10,2) NOT NULL,
  `berat_netto_cutting` double(10,2) NOT NULL,
  `susut_cutting` double(10,2) DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=410 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `histories`
--

LOCK TABLES `histories` WRITE;
/*!40000 ALTER TABLE `histories` DISABLE KEYS */;
INSERT INTO `histories` VALUES (1,'Register','Pendaftaran Akun berhasil','success','user-add',1,1,1,'2022-09-16 17:06:43','2022-09-16 17:06:43'),(2,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,1,1,'2022-09-16 17:06:43','2022-09-16 17:06:43'),(3,'Register','Pendaftaran Akun berhasil','success','user-add',1,2,2,'2022-09-16 17:06:43','2022-09-16 17:06:43'),(4,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,2,2,'2022-09-16 17:06:43','2022-09-16 17:06:43'),(5,'Register','Pendaftaran Akun berhasil','success','user-add',1,3,3,'2022-09-16 17:06:43','2022-09-16 17:06:43'),(6,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,3,3,'2022-09-16 17:06:43','2022-09-16 17:06:43'),(7,'Register','Pendaftaran Akun berhasil','success','user-add',1,4,4,'2022-09-16 17:06:43','2022-09-16 17:06:43'),(8,'Unconfirm User','Akun Anda belum diverifikasi','danger','user-remove',1,4,4,'2022-09-16 17:06:43','2022-09-16 17:06:43'),(9,'Register','Pendaftaran Akun berhasil','success','user-add',1,5,5,'2022-09-16 17:06:43','2022-09-16 17:06:43'),(10,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,5,5,'2022-09-16 17:06:43','2022-09-16 17:06:43'),(11,'Login','Login berhasil','success','user-check',1,1,1,'2022-09-17 21:12:48','2022-09-17 21:12:48'),(12,'Logout','Logout berhasil','success','user-remove',1,1,1,'2022-09-17 21:14:18','2022-09-17 21:14:18'),(13,'Register','Pendaftaran Akun berhasil','success','user-add',1,6,6,'2022-09-17 21:14:41','2022-09-17 21:14:41'),(14,'Login','Login berhasil','success','user-check',1,1,1,'2022-09-17 21:14:56','2022-09-17 21:14:56'),(15,'Confirm User','Konfirmasi User elfath1@gmail.com','success','user-check',1,1,1,'2022-09-17 21:15:04','2022-09-17 21:15:04'),(16,'Confirm User','Akun Anda Terkonfirmasi','success','user-check',1,6,6,'2022-09-17 21:15:04','2022-09-17 21:15:04'),(17,'Add User','Tambah User fatih1@gmail.com','success','plus',1,1,1,'2022-09-17 21:15:25','2022-09-17 21:15:25'),(18,'Add User','Tambah User coba9@gmail.com','success','plus',1,1,1,'2022-09-17 21:16:07','2022-09-17 21:16:07'),(19,'Logout','Logout berhasil','success','user-remove',1,1,1,'2022-09-17 21:17:02','2022-09-17 21:17:02'),(20,'Login','Login berhasil','success','user-check',1,6,6,'2022-09-17 21:17:19','2022-09-17 21:17:19'),(21,'Add Raw Materials','Tambah Bahan Baku: KUE - Kue Bolu','success','plus',1,6,6,'2022-09-17 21:21:17','2022-09-17 21:21:17'),(22,'Add Supplier','Tambah Supplier: GHF - Ghofur','success','plus',1,6,6,'2022-09-17 21:21:34','2022-09-17 21:21:34'),(23,'Add Pallet Production','Tambah 1 Pallet pada P/1','success','plus',1,6,6,'2022-09-17 21:21:44','2022-09-17 21:21:44'),(24,'Add Pallet Production','Tambah 2 Pallet pada P/2','success','plus',1,6,6,'2022-09-17 21:21:46','2022-09-17 21:21:46'),(25,'Add Pallet Production','Tambah 3 Pallet pada P/3','success','plus',1,6,6,'2022-09-17 21:21:48','2022-09-17 21:21:48'),(26,'Add Shift','Tambah Shift 1, dengan Jam Kerja: 07:30 - 11:30','success','plus',1,6,6,'2022-09-17 21:22:02','2022-09-17 21:22:02'),(27,'Add Shift','Tambah Shift 2, dengan Jam Kerja: 12:30 - 16:30','success','plus',1,6,6,'2022-09-17 21:22:11','2022-09-17 21:22:11'),(28,'Add Label','Tambah Label Berhasil - X.KUE.GHF.1','success','plus',1,6,6,'2022-09-17 21:22:25','2022-09-17 21:22:25'),(29,'Add Sack Weight','Tambah Berat Sak - 0.5 Kg','success','plus',1,6,6,'2022-09-17 21:22:36','2022-09-17 21:22:36'),(30,'Add Detail Label','Tambah Detail Label - X.KUE.GHF.1/1','success','plus',1,6,6,'2022-09-17 21:22:40','2022-09-17 21:22:40'),(31,'Update Detail Label','Update Detail Label - X.KUE.GHF.1/1','warning','edit',1,6,6,'2022-09-17 21:22:45','2022-09-17 21:22:45'),(32,'Print Detail Label','Print Detail Label - X.KUE.GHF.1/1','info','printer-fill',1,6,6,'2022-09-17 21:22:45','2022-09-17 21:22:45'),(33,'Add Detail Label','Tambah Detail Label - X.KUE.GHF.1/2','success','plus',1,6,6,'2022-09-17 21:22:47','2022-09-17 21:22:47'),(34,'Update Detail Label','Update Detail Label - X.KUE.GHF.1/2','warning','edit',1,6,6,'2022-09-17 21:22:51','2022-09-17 21:22:51'),(35,'Print Detail Label','Print Detail Label - X.KUE.GHF.1/2','info','printer-fill',1,6,6,'2022-09-17 21:22:52','2022-09-17 21:22:52'),(36,'Add Detail Label','Tambah Detail Label - X.KUE.GHF.1/3','success','plus',1,6,6,'2022-09-17 21:22:54','2022-09-17 21:22:54'),(37,'Update Detail Label','Update Detail Label - X.KUE.GHF.1/3','warning','edit',1,6,6,'2022-09-17 21:22:57','2022-09-17 21:22:57'),(38,'Print Detail Label','Print Detail Label - X.KUE.GHF.1/3','info','printer-fill',1,6,6,'2022-09-17 21:22:57','2022-09-17 21:22:57'),(39,'Add Detail Label','Tambah Detail Label - X.KUE.GHF.1/4','success','plus',1,6,6,'2022-09-17 21:23:01','2022-09-17 21:23:01'),(40,'Update Detail Label','Update Detail Label - X.KUE.GHF.1/4','warning','edit',1,6,6,'2022-09-17 21:23:03','2022-09-17 21:23:03'),(41,'Print Detail Label','Print Detail Label - X.KUE.GHF.1/4','info','printer-fill',1,6,6,'2022-09-17 21:23:04','2022-09-17 21:23:04'),(42,'Add Detail Label','Tambah Detail Label - X.KUE.GHF.1/5','success','plus',1,6,6,'2022-09-17 21:23:08','2022-09-17 21:23:08'),(43,'Update Detail Label','Update Detail Label - X.KUE.GHF.1/5','warning','edit',1,6,6,'2022-09-17 21:23:11','2022-09-17 21:23:11'),(44,'Print Detail Label','Print Detail Label - X.KUE.GHF.1/5','info','printer-fill',1,6,6,'2022-09-17 21:23:11','2022-09-17 21:23:11'),(45,'Add Transfer Production','Tambah Transfer Produksi. X.KUE.GHF.1 - 2022-09-17','success','plus',1,6,6,'2022-09-17 21:23:21','2022-09-17 21:23:21'),(46,'Add Transfer Production','Tambah Transfer Produksi - X.KUE.GHF.1 - 1','success','plus',1,6,6,'2022-09-17 21:23:30','2022-09-17 21:23:30'),(47,'Update Label Detail','Update Label Detail - X.KUE.GHF.1 - 1','warning','edit',1,6,6,'2022-09-17 21:23:30','2022-09-17 21:23:30'),(48,'Add Transfer Production','Tambah Transfer Produksi - X.KUE.GHF.1 - 2','success','plus',1,6,6,'2022-09-17 21:23:31','2022-09-17 21:23:31'),(49,'Update Label Detail','Update Label Detail - X.KUE.GHF.1 - 2','warning','edit',1,6,6,'2022-09-17 21:23:31','2022-09-17 21:23:31'),(50,'Add Transfer Production','Tambah Transfer Produksi - X.KUE.GHF.1 - 3','success','plus',1,6,6,'2022-09-17 21:23:33','2022-09-17 21:23:33'),(51,'Update Label Detail','Update Label Detail - X.KUE.GHF.1 - 3','warning','edit',1,6,6,'2022-09-17 21:23:33','2022-09-17 21:23:33'),(52,'Add Transfer Production','Tambah Transfer Produksi - X.KUE.GHF.1 - 4','success','plus',1,6,6,'2022-09-17 21:23:35','2022-09-17 21:23:35'),(53,'Update Label Detail','Update Label Detail - X.KUE.GHF.1 - 4','warning','edit',1,6,6,'2022-09-17 21:23:35','2022-09-17 21:23:35'),(54,'Add Transfer Production','Tambah Transfer Produksi - X.KUE.GHF.1 - 5','success','plus',1,6,6,'2022-09-17 21:23:36','2022-09-17 21:23:36'),(55,'Update Label Detail','Update Label Detail - X.KUE.GHF.1 - 5','warning','edit',1,6,6,'2022-09-17 21:23:36','2022-09-17 21:23:36'),(56,'Update Transfer Production','Update Transfer Produksi - X.KUE.GHF.1 - 1','warning','edit',1,6,6,'2022-09-17 21:23:43','2022-09-17 21:23:43'),(57,'Save Cracking','Simpan Cracking - X.KUE.GHF.1 - 1','success','plus',1,6,6,'2022-09-17 21:23:43','2022-09-17 21:23:43'),(58,'Update Transfer Production','Update Transfer Produksi - X.KUE.GHF.1 - 2','warning','edit',1,6,6,'2022-09-17 21:23:47','2022-09-17 21:23:47'),(59,'Save Cracking','Simpan Cracking - X.KUE.GHF.1 - 2','success','plus',1,6,6,'2022-09-17 21:23:47','2022-09-17 21:23:47'),(60,'Update Transfer Production','Update Transfer Produksi - X.KUE.GHF.1 - 3','warning','edit',1,6,6,'2022-09-17 21:23:50','2022-09-17 21:23:50'),(61,'Save Cracking','Simpan Cracking - X.KUE.GHF.1 - 3','success','plus',1,6,6,'2022-09-17 21:23:50','2022-09-17 21:23:50'),(62,'Update Transfer Production','Update Transfer Produksi - X.KUE.GHF.1 - 4','warning','edit',1,6,6,'2022-09-17 21:23:54','2022-09-17 21:23:54'),(63,'Save Cracking','Simpan Cracking - X.KUE.GHF.1 - 4','success','plus',1,6,6,'2022-09-17 21:23:54','2022-09-17 21:23:54'),(64,'Update Transfer Production','Update Transfer Produksi - X.KUE.GHF.1 - 5','warning','edit',1,6,6,'2022-09-17 21:23:57','2022-09-17 21:23:57'),(65,'Save Cracking','Simpan Cracking - X.KUE.GHF.1 - 5','success','plus',1,6,6,'2022-09-17 21:23:57','2022-09-17 21:23:57'),(66,'Save Cracking','Simpan Cracking Berhasil - X.KUE.GHF.1 - 1','warning','edit',1,6,6,'2022-09-17 21:24:04','2022-09-17 21:24:04'),(67,'Save Cracking','Simpan Cracking Berhasil - X.KUE.GHF.1 - 2','warning','edit',1,6,6,'2022-09-17 21:24:08','2022-09-17 21:24:08'),(68,'Save Cracking','Simpan Cracking Berhasil - X.KUE.GHF.1 - 3','warning','edit',1,6,6,'2022-09-17 21:24:12','2022-09-17 21:24:12'),(69,'Save Cracking','Simpan Cracking Berhasil - X.KUE.GHF.1 - 4','warning','edit',1,6,6,'2022-09-17 21:24:15','2022-09-17 21:24:15'),(70,'Save Cracking','Simpan Cracking Berhasil - X.KUE.GHF.1 - 5','warning','edit',1,6,6,'2022-09-17 21:24:20','2022-09-17 21:24:20'),(71,'Add Lines','Tambah Line A','success','plus',1,6,6,'2022-09-17 21:24:41','2022-09-17 21:24:41'),(72,'Add Lines','Tambah Line B','success','plus',1,6,6,'2022-09-17 21:24:44','2022-09-17 21:24:44'),(73,'Add Lines','Tambah Line C','success','plus',1,6,6,'2022-09-17 21:24:46','2022-09-17 21:24:46'),(74,'Add Share Line','Tambah Share Line - X.KUE.GHF.1','success','plus',1,6,6,'2022-09-17 21:25:04','2022-09-17 21:25:04'),(75,'Add Sorting Finish','Tambah By Product (Sortir) - X.KUE.GHF.1 - 1 - SS','success','plus',1,6,6,'2022-09-17 21:25:18','2022-09-17 21:25:18'),(76,'Add Sorting Finish','Tambah By Product (Sortir) - X.KUE.GHF.1 - 1 - AB','success','plus',1,6,6,'2022-09-17 21:25:18','2022-09-17 21:25:18'),(77,'Add Sorting Finish','Tambah By Product (Sortir) - X.KUE.GHF.1 - 1 - KULIT','success','plus',1,6,6,'2022-09-17 21:25:18','2022-09-17 21:25:18'),(78,'Update Cracking','Update Cracking - X.KUE.GHF.1 - 1','warning','edit',1,6,6,'2022-09-17 21:25:18','2022-09-17 21:25:18'),(79,'Add Sorting Finish','Tambah By Product (Sortir) - X.KUE.GHF.1 - 2 - SS','success','plus',1,6,6,'2022-09-17 21:25:20','2022-09-17 21:25:20'),(80,'Add Sorting Finish','Tambah By Product (Sortir) - X.KUE.GHF.1 - 2 - AB','success','plus',1,6,6,'2022-09-17 21:25:20','2022-09-17 21:25:20'),(81,'Add Sorting Finish','Tambah By Product (Sortir) - X.KUE.GHF.1 - 2 - KULIT','success','plus',1,6,6,'2022-09-17 21:25:20','2022-09-17 21:25:20'),(82,'Update Cracking','Update Cracking - X.KUE.GHF.1 - 2','warning','edit',1,6,6,'2022-09-17 21:25:20','2022-09-17 21:25:20'),(83,'Add Sorting Finish','Tambah By Product (Sortir) - X.KUE.GHF.1 - 3 - SS','success','plus',1,6,6,'2022-09-17 21:25:22','2022-09-17 21:25:22'),(84,'Add Sorting Finish','Tambah By Product (Sortir) - X.KUE.GHF.1 - 3 - AB','success','plus',1,6,6,'2022-09-17 21:25:22','2022-09-17 21:25:22'),(85,'Add Sorting Finish','Tambah By Product (Sortir) - X.KUE.GHF.1 - 3 - KULIT','success','plus',1,6,6,'2022-09-17 21:25:22','2022-09-17 21:25:22'),(86,'Update Cracking','Update Cracking - X.KUE.GHF.1 - 3','warning','edit',1,6,6,'2022-09-17 21:25:22','2022-09-17 21:25:22'),(87,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 1 - SS','warning','edit',1,6,6,'2022-09-17 21:25:52','2022-09-17 21:25:52'),(88,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 1 - AB','warning','edit',1,6,6,'2022-09-17 21:25:56','2022-09-17 21:25:56'),(89,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 1 - KULIT','warning','edit',1,6,6,'2022-09-17 21:26:00','2022-09-17 21:26:00'),(90,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 2 - SS','warning','edit',1,6,6,'2022-09-17 21:26:04','2022-09-17 21:26:04'),(91,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 2 - AB','warning','edit',1,6,6,'2022-09-17 21:26:08','2022-09-17 21:26:08'),(92,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 2 - KULIT','warning','edit',1,6,6,'2022-09-17 21:26:11','2022-09-17 21:26:11'),(93,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 3 - SS','warning','edit',1,6,6,'2022-09-17 21:26:14','2022-09-17 21:26:14'),(94,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 3 - AB','warning','edit',1,6,6,'2022-09-17 21:26:17','2022-09-17 21:26:17'),(95,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 3 - KULIT','warning','edit',1,6,6,'2022-09-17 21:26:20','2022-09-17 21:26:20'),(96,'Add Sorting Reject','Tambah Sortir Reject - X.KUE.GHF.1 - 1 - K Tempel','success','plus',1,6,6,'2022-09-17 21:26:39','2022-09-17 21:26:39'),(97,'Add Sorting Reject','Tambah Sortir Reject - X.KUE.GHF.1 - 1 - JAMUR','success','plus',1,6,6,'2022-09-17 21:26:39','2022-09-17 21:26:39'),(98,'Add Sorting Reject','Tambah Sortir Reject - X.KUE.GHF.1 - 1 - BWP','success','plus',1,6,6,'2022-09-17 21:26:39','2022-09-17 21:26:39'),(99,'Add Sorting Reject','Tambah Sortir Reject - X.KUE.GHF.1 - 1 - DEBU','success','plus',1,6,6,'2022-09-17 21:26:39','2022-09-17 21:26:39'),(100,'Update Cracking','Update Cracking - X.KUE.GHF.1 - 1','warning','edit',1,6,6,'2022-09-17 21:26:39','2022-09-17 21:26:39'),(101,'Add Sorting Reject','Tambah Sortir Reject - X.KUE.GHF.1 - 2 - K Tempel','success','plus',1,6,6,'2022-09-17 21:26:40','2022-09-17 21:26:40'),(102,'Add Sorting Reject','Tambah Sortir Reject - X.KUE.GHF.1 - 2 - JAMUR','success','plus',1,6,6,'2022-09-17 21:26:40','2022-09-17 21:26:40'),(103,'Add Sorting Reject','Tambah Sortir Reject - X.KUE.GHF.1 - 2 - BWP','success','plus',1,6,6,'2022-09-17 21:26:40','2022-09-17 21:26:40'),(104,'Add Sorting Reject','Tambah Sortir Reject - X.KUE.GHF.1 - 2 - DEBU','success','plus',1,6,6,'2022-09-17 21:26:40','2022-09-17 21:26:40'),(105,'Update Cracking','Update Cracking - X.KUE.GHF.1 - 2','warning','edit',1,6,6,'2022-09-17 21:26:40','2022-09-17 21:26:40'),(106,'Add Sorting Reject','Tambah Sortir Reject - X.KUE.GHF.1 - 3 - K Tempel','success','plus',1,6,6,'2022-09-17 21:26:42','2022-09-17 21:26:42'),(107,'Add Sorting Reject','Tambah Sortir Reject - X.KUE.GHF.1 - 3 - JAMUR','success','plus',1,6,6,'2022-09-17 21:26:42','2022-09-17 21:26:42'),(108,'Add Sorting Reject','Tambah Sortir Reject - X.KUE.GHF.1 - 3 - BWP','success','plus',1,6,6,'2022-09-17 21:26:42','2022-09-17 21:26:42'),(109,'Add Sorting Reject','Tambah Sortir Reject - X.KUE.GHF.1 - 3 - DEBU','success','plus',1,6,6,'2022-09-17 21:26:42','2022-09-17 21:26:42'),(110,'Update Cracking','Update Cracking - X.KUE.GHF.1 - 3','warning','edit',1,6,6,'2022-09-17 21:26:42','2022-09-17 21:26:42'),(111,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 1 - K Tempel','warning','edit',1,6,6,'2022-09-17 21:27:13','2022-09-17 21:27:13'),(112,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 1 - DEBU','warning','edit',1,6,6,'2022-09-17 21:27:15','2022-09-17 21:27:15'),(113,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 1 - JAMUR','warning','edit',1,6,6,'2022-09-17 21:27:20','2022-09-17 21:27:20'),(114,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 1 - BWP','warning','edit',1,6,6,'2022-09-17 21:27:22','2022-09-17 21:27:22'),(115,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 2 - BWP','warning','edit',1,6,6,'2022-09-17 21:27:25','2022-09-17 21:27:25'),(116,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 2 - K Tempel','warning','edit',1,6,6,'2022-09-17 21:27:28','2022-09-17 21:27:28'),(117,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 2 - DEBU','warning','edit',1,6,6,'2022-09-17 21:27:31','2022-09-17 21:27:31'),(118,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 2 - JAMUR','warning','edit',1,6,6,'2022-09-17 21:27:35','2022-09-17 21:27:35'),(119,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 3 - JAMUR','warning','edit',1,6,6,'2022-09-17 21:27:41','2022-09-17 21:27:41'),(120,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 3 - BWP','warning','edit',1,6,6,'2022-09-17 21:27:46','2022-09-17 21:27:46'),(121,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 3 - K Tempel','warning','edit',1,6,6,'2022-09-17 21:27:49','2022-09-17 21:27:49'),(122,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 3 - DEBU','warning','edit',1,6,6,'2022-09-17 21:27:51','2022-09-17 21:27:51'),(123,'Add Cutting Finish','Tambah Cutting Finish - X.KUE.GHF.1 - 1 - KULIT','success','plus',1,6,6,'2022-09-17 21:28:07','2022-09-17 21:28:07'),(124,'Add Cutting Finish','Tambah Cutting Finish - X.KUE.GHF.1 - 2 - KULIT','success','plus',1,6,6,'2022-09-17 21:28:07','2022-09-17 21:28:07'),(125,'Add Cutting Finish','Tambah Cutting Finish - X.KUE.GHF.1 - 3 - KULIT','success','plus',1,6,6,'2022-09-17 21:28:07','2022-09-17 21:28:07'),(126,'Update Sorting Finish','Update Sortir Finish - X.KUE.GHF.1 - 1 - KULIT','warning','edit',1,6,6,'2022-09-17 21:28:07','2022-09-17 21:28:07'),(127,'Update Sorting Finish','Update Sortir Finish - X.KUE.GHF.1 - 2 - KULIT','warning','edit',1,6,6,'2022-09-17 21:28:07','2022-09-17 21:28:07'),(128,'Update Sorting Finish','Update Sortir Finish - X.KUE.GHF.1 - 3 - KULIT','warning','edit',1,6,6,'2022-09-17 21:28:07','2022-09-17 21:28:07'),(129,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KUE.GHF.1 - 1 - KULIT','warning','edit',1,6,6,'2022-09-17 21:28:17','2022-09-17 21:28:17'),(130,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KUE.GHF.1 - 2 - KULIT','warning','edit',1,6,6,'2022-09-17 21:28:21','2022-09-17 21:28:21'),(131,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KUE.GHF.1 - 3 - KULIT','warning','edit',1,6,6,'2022-09-17 21:28:34','2022-09-17 21:28:34'),(132,'Add Cutting Reject','Tambah Cutting Reject - X.KUE.GHF.1 - 1 - K Tempel','success','plus',1,6,6,'2022-09-17 21:29:07','2022-09-17 21:29:07'),(133,'Add Cutting Reject','Tambah Cutting Reject - X.KUE.GHF.1 - 2 - K Tempel','success','plus',1,6,6,'2022-09-17 21:29:07','2022-09-17 21:29:07'),(134,'Add Cutting Reject','Tambah Cutting Reject - X.KUE.GHF.1 - 3 - K Tempel','success','plus',1,6,6,'2022-09-17 21:29:07','2022-09-17 21:29:07'),(135,'Update Sorting Reject','Update Sortir Reject - X.KUE.GHF.1 - 1 - K Tempel','warning','edit',1,6,6,'2022-09-17 21:29:07','2022-09-17 21:29:07'),(136,'Update Sorting Reject','Update Sortir Reject - X.KUE.GHF.1 - 2 - K Tempel','warning','edit',1,6,6,'2022-09-17 21:29:07','2022-09-17 21:29:07'),(137,'Update Sorting Reject','Update Sortir Reject - X.KUE.GHF.1 - 3 - K Tempel','warning','edit',1,6,6,'2022-09-17 21:29:07','2022-09-17 21:29:07'),(138,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KUE.GHF.1 - 1 - K Tempel','warning','edit',1,6,6,'2022-09-17 21:29:14','2022-09-17 21:29:14'),(139,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KUE.GHF.1 - 2 - K Tempel','warning','edit',1,6,6,'2022-09-17 21:29:17','2022-09-17 21:29:17'),(140,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KUE.GHF.1 - 3 - K Tempel','warning','edit',1,6,6,'2022-09-17 21:29:20','2022-09-17 21:29:20'),(141,'Add Reprocess Reject','Tambah Reproses Reject - X.KUE.GHF.1 - 1 - BWP','success','plus',1,6,6,'2022-09-17 21:29:57','2022-09-17 21:29:57'),(142,'Add Reprocess Reject','Tambah Reproses Reject - X.KUE.GHF.1 - 2 - BWP','success','plus',1,6,6,'2022-09-17 21:29:57','2022-09-17 21:29:57'),(143,'Add Reprocess Reject','Tambah Reproses Reject - X.KUE.GHF.1 - 3 - BWP','success','plus',1,6,6,'2022-09-17 21:29:57','2022-09-17 21:29:57'),(144,'Update Sorting Reject','Update Sortir Reject - X.KUE.GHF.1 - 1 - BWP','warning','edit',1,6,6,'2022-09-17 21:29:57','2022-09-17 21:29:57'),(145,'Update Sorting Reject','Update Sortir Reject - X.KUE.GHF.1 - 2 - BWP','warning','edit',1,6,6,'2022-09-17 21:29:57','2022-09-17 21:29:57'),(146,'Update Sorting Reject','Update Sortir Reject - X.KUE.GHF.1 - 3 - BWP','warning','edit',1,6,6,'2022-09-17 21:29:57','2022-09-17 21:29:57'),(147,'Save Reprocess Reject','Simpan Reproses Reject Berhasil - X.KUE.GHF.1 - 1 - BWP','warning','edit',1,6,6,'2022-09-17 21:30:04','2022-09-17 21:30:04'),(148,'Save Reprocess Reject','Simpan Reproses Reject Berhasil - X.KUE.GHF.1 - 2 - BWP','warning','edit',1,6,6,'2022-09-17 21:30:12','2022-09-17 21:30:12'),(149,'Save Reprocess Reject','Simpan Reproses Reject Berhasil - X.KUE.GHF.1 - 3 - BWP','warning','edit',1,6,6,'2022-09-17 21:30:14','2022-09-17 21:30:14'),(150,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - SS','success','plus',1,6,6,'2022-09-17 21:30:44','2022-09-17 21:30:44'),(151,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - AB','success','plus',1,6,6,'2022-09-17 21:30:44','2022-09-17 21:30:44'),(152,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - KULIT','success','plus',1,6,6,'2022-09-17 21:30:44','2022-09-17 21:30:44'),(153,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,6,6,'2022-09-17 21:30:44','2022-09-17 21:30:44'),(154,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 1 - SS','warning','edit',1,6,6,'2022-09-17 21:31:24','2022-09-17 21:31:24'),(155,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 1 - AB','warning','edit',1,6,6,'2022-09-17 21:31:27','2022-09-17 21:31:27'),(156,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 1 - KULIT','warning','edit',1,6,6,'2022-09-17 21:31:30','2022-09-17 21:31:30'),(157,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - JAMUR','success','plus',1,6,6,'2022-09-17 21:35:48','2022-09-17 21:35:48'),(158,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - BWP','success','plus',1,6,6,'2022-09-17 21:35:48','2022-09-17 21:35:48'),(159,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,6,6,'2022-09-17 21:35:48','2022-09-17 21:35:48'),(160,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 1 - JAMUR','warning','edit',1,6,6,'2022-09-17 21:35:59','2022-09-17 21:35:59'),(161,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 1 - BWP','warning','edit',1,6,6,'2022-09-17 21:36:05','2022-09-17 21:36:05'),(162,'Simpan Ultraviolet','Simpan Ultraviolet - AB - X.KUE.GHF.1 - 1','success','plus',1,6,6,'2022-09-17 21:43:55','2022-09-17 21:43:55'),(163,'Simpan Ultraviolet','Simpan Ultraviolet - KULIT - X.KUE.GHF.1 - 2','success','plus',1,6,6,'2022-09-17 21:44:08','2022-09-17 21:44:08'),(164,'Simpan Ultraviolet','Simpan Ultraviolet - SS - X.KUE.GHF.1 - 3','success','plus',1,6,6,'2022-09-17 21:44:24','2022-09-17 21:44:24'),(165,'Update UV Finish','Update UV Finish By Product, Product: AB - Label: Y.AB.GHF.1/170922/Bi.1','warning','edit',1,6,6,'2022-09-17 21:44:52','2022-09-17 21:44:52'),(166,'Update UV Finish','Update UV Finish By Product, Product: KULIT - Label: Y.KUL.GHF.1/170922/Bi.1','warning','edit',1,6,6,'2022-09-17 21:44:52','2022-09-17 21:44:52'),(167,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product AB, Label Y.AB.GHF.1/170922/Bi.1, 8 Karung.','info','printer-fill',1,6,6,'2022-09-17 21:44:52','2022-09-17 21:44:52'),(168,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product KULIT, Label Y.KUL.GHF.1/170922/Bi.1, 5 Karung.','info','printer-fill',1,6,6,'2022-09-17 21:44:52','2022-09-17 21:44:52'),(169,'Add WIP','Tambah WIP pada Pallet P/1, dengan Label: Y.AB.GHF.1/170922/Bi.1','success','plus',1,6,6,'2022-09-17 21:46:02','2022-09-17 21:46:02'),(170,'Update Ultraviolets','Update Ultraviolets, dengan Label: Y.AB.GHF.1/170922/Bi.1','success','plus',1,6,6,'2022-09-17 21:46:02','2022-09-17 21:46:02'),(171,'Add WIP','Tambah WIP pada Pallet P/2, dengan Label: Y.AB.GHF.1/170922/Bi.1','success','plus',1,6,6,'2022-09-17 21:46:10','2022-09-17 21:46:10'),(172,'Update Ultraviolets','Update Ultraviolets, dengan Label: Y.AB.GHF.1/170922/Bi.1','success','plus',1,6,6,'2022-09-17 21:46:10','2022-09-17 21:46:10'),(173,'Add WIP','Tambah WIP pada Pallet P/3, dengan Label: Y.KUL.GHF.1/170922/Bi.1','success','plus',1,6,6,'2022-09-17 21:46:27','2022-09-17 21:46:27'),(174,'Update Ultraviolets','Update Ultraviolets, dengan Label: Y.KUL.GHF.1/170922/Bi.1','success','plus',1,6,6,'2022-09-17 21:46:27','2022-09-17 21:46:27'),(175,'Update Sorting','Update Sortir - X.KUE.GHF.1 - SS','warning','edit',1,6,6,'2022-09-17 21:47:00','2022-09-17 21:47:00'),(176,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - SS','danger','trash',1,6,6,'2022-09-17 21:47:00','2022-09-17 21:47:00'),(177,'Simpan Ultraviolet','Simpan Ultraviolet - SS - X.KUE.GHF.1 - 3','success','plus',1,6,6,'2022-09-17 21:47:06','2022-09-17 21:47:06'),(178,'Update UV Finish','Update UV Finish By Product, Product: SS - Label: Y.SS.GHF.1/170922/Bi.1','warning','edit',1,6,6,'2022-09-17 21:47:14','2022-09-17 21:47:14'),(179,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product SS, Label Y.SS.GHF.1/170922/Bi.1, 8 Karung.','info','printer-fill',1,6,6,'2022-09-17 21:47:14','2022-09-17 21:47:14'),(180,'Add Pallet Production','Tambah 4 Pallet pada P/4','success','plus',1,6,6,'2022-09-17 21:47:43','2022-09-17 21:47:43'),(181,'Add Pallet Production','Tambah 5 Pallet pada P/5','success','plus',1,6,6,'2022-09-17 21:47:46','2022-09-17 21:47:46'),(182,'Add WIP','Tambah WIP pada Pallet P/4, dengan Label: Y.SS.GHF.1/170922/Bi.1','success','plus',1,6,6,'2022-09-17 21:48:02','2022-09-17 21:48:02'),(183,'Update Ultraviolets','Update Ultraviolets, dengan Label: Y.SS.GHF.1/170922/Bi.1','success','plus',1,6,6,'2022-09-17 21:48:02','2022-09-17 21:48:02'),(184,'Add WIP','Tambah WIP pada Pallet P/5, dengan Label: Y.SS.GHF.1/170922/Bi.1','success','plus',1,6,6,'2022-09-17 21:48:16','2022-09-17 21:48:16'),(185,'Update Ultraviolets','Update Ultraviolets, dengan Label: Y.SS.GHF.1/170922/Bi.1','success','plus',1,6,6,'2022-09-17 21:48:16','2022-09-17 21:48:16'),(186,'Add UV Reject','Tambah UV Reject By Product, Product: DEBU','success','plus',1,6,6,'2022-09-17 21:49:03','2022-09-17 21:49:03'),(187,'Add UV Reject','Tambah UV Reject By Product, Product: JAMUR','success','plus',1,6,6,'2022-09-17 21:49:03','2022-09-17 21:49:03'),(188,'Add UV Reject','Tambah UV Reject By Product, Product: K Tempel','success','plus',1,6,6,'2022-09-17 21:49:03','2022-09-17 21:49:03'),(189,'Update Sorting Reject','Update Sortir Reject By Product, Product: DEBU','warning','edit',1,6,6,'2022-09-17 21:49:03','2022-09-17 21:49:03'),(190,'Update Sorting Reject','Update Sortir Reject By Product, Product: JAMUR','warning','edit',1,6,6,'2022-09-17 21:49:03','2022-09-17 21:49:03'),(191,'Update Sorting Reject','Update Sortir Reject By Product, Product: K Tempel','warning','edit',1,6,6,'2022-09-17 21:49:03','2022-09-17 21:49:03'),(192,'Update Cutting Reject','Update Cutting Reject By Product, Product: DEBU','warning','edit',1,6,6,'2022-09-17 21:49:03','2022-09-17 21:49:03'),(193,'Update Cutting Reject','Update Cutting Reject By Product, Product: JAMUR','warning','edit',1,6,6,'2022-09-17 21:49:03','2022-09-17 21:49:03'),(194,'Update Cutting Reject','Update Cutting Reject By Product, Product: K Tempel','warning','edit',1,6,6,'2022-09-17 21:49:03','2022-09-17 21:49:03'),(195,'Print UV Reject','Print UV Reject By Product, Product: DEBU - Label: Z.DEB.GHF.1/170922/Bi.1','info','printer-fill',1,6,6,'2022-09-17 21:49:03','2022-09-17 21:49:03'),(196,'Print UV Reject','Print UV Reject By Product, Product: JAMUR - Label: Z.JAM.GHF.1/170922/Bi.1','info','printer-fill',1,6,6,'2022-09-17 21:49:03','2022-09-17 21:49:03'),(197,'Print UV Reject','Print UV Reject By Product, Product: K Tempel - Label: Z.KT.GHF.1/170922/Bi.1','info','printer-fill',1,6,6,'2022-09-17 21:49:03','2022-09-17 21:49:03'),(198,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 2-3-4','info','printer-fill',1,6,6,'2022-09-17 21:49:03','2022-09-17 21:49:03'),(199,'Update Sorting','Update Sortir - X.KUE.GHF.1 - DEBU','warning','edit',1,6,6,'2022-09-17 21:49:29','2022-09-17 21:49:29'),(200,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - DEBU','danger','trash',1,6,6,'2022-09-17 21:49:29','2022-09-17 21:49:29'),(201,'Update Sorting','Update Sortir - X.KUE.GHF.1 - JAMUR','warning','edit',1,6,6,'2022-09-17 21:49:31','2022-09-17 21:49:31'),(202,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - JAMUR','danger','trash',1,6,6,'2022-09-17 21:49:31','2022-09-17 21:49:31'),(203,'Update Sorting','Update Sortir - X.KUE.GHF.1 - K Tempel','warning','edit',1,6,6,'2022-09-17 21:49:37','2022-09-17 21:49:37'),(204,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - K Tempel','danger','trash',1,6,6,'2022-09-17 21:49:37','2022-09-17 21:49:37'),(205,'Add UV Reject','Tambah UV Reject By Product, Product: DEBU','success','plus',1,6,6,'2022-09-17 21:49:53','2022-09-17 21:49:53'),(206,'Add UV Reject','Tambah UV Reject By Product, Product: JAMUR','success','plus',1,6,6,'2022-09-17 21:49:53','2022-09-17 21:49:53'),(207,'Add UV Reject','Tambah UV Reject By Product, Product: K Tempel','success','plus',1,6,6,'2022-09-17 21:49:53','2022-09-17 21:49:53'),(208,'Add UV Reject','Tambah UV Reject By Product, Product: K Tempel','success','plus',1,6,6,'2022-09-17 21:49:53','2022-09-17 21:49:53'),(209,'Update Sorting Reject','Update Sortir Reject By Product, Product: DEBU','warning','edit',1,6,6,'2022-09-17 21:49:53','2022-09-17 21:49:53'),(210,'Update Sorting Reject','Update Sortir Reject By Product, Product: JAMUR','warning','edit',1,6,6,'2022-09-17 21:49:53','2022-09-17 21:49:53'),(211,'Update Sorting Reject','Update Sortir Reject By Product, Product: K Tempel','warning','edit',1,6,6,'2022-09-17 21:49:53','2022-09-17 21:49:53'),(212,'Update Sorting Reject','Update Sortir Reject By Product, Product: K Tempel','warning','edit',1,6,6,'2022-09-17 21:49:53','2022-09-17 21:49:53'),(213,'Update Cutting Reject','Update Cutting Reject By Product, Product: DEBU','warning','edit',1,6,6,'2022-09-17 21:49:53','2022-09-17 21:49:53'),(214,'Update Cutting Reject','Update Cutting Reject By Product, Product: JAMUR','warning','edit',1,6,6,'2022-09-17 21:49:53','2022-09-17 21:49:53'),(215,'Update Cutting Reject','Update Cutting Reject By Product, Product: K Tempel','warning','edit',1,6,6,'2022-09-17 21:49:53','2022-09-17 21:49:53'),(216,'Update Cutting Reject','Update Cutting Reject By Product, Product: K Tempel','warning','edit',1,6,6,'2022-09-17 21:49:53','2022-09-17 21:49:53'),(217,'Print UV Reject','Print UV Reject By Product, Product: DEBU - Label: Z.DEB.GHF.1/170922/Bi.1','info','printer-fill',1,6,6,'2022-09-17 21:49:53','2022-09-17 21:49:53'),(218,'Print UV Reject','Print UV Reject By Product, Product: JAMUR - Label: Z.JAM.GHF.1/170922/Bi.1','info','printer-fill',1,6,6,'2022-09-17 21:49:53','2022-09-17 21:49:53'),(219,'Print UV Reject','Print UV Reject By Product, Product: K Tempel - Label: Z.KT.GHF.1/170922/Bi.1','info','printer-fill',1,6,6,'2022-09-17 21:49:53','2022-09-17 21:49:53'),(220,'Print UV Reject','Print UV Reject By Product, Product: K Tempel - Label: Z.KT.GHF.1/170922/Bi.1','info','printer-fill',1,6,6,'2022-09-17 21:49:53','2022-09-17 21:49:53'),(221,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 2-3-4-5','info','printer-fill',1,6,6,'2022-09-17 21:49:53','2022-09-17 21:49:53'),(222,'Update Sorting','Update Sortir - X.KUE.GHF.1 - K Tempel','warning','edit',1,6,6,'2022-09-17 21:50:00','2022-09-17 21:50:00'),(223,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - K Tempel','danger','trash',1,6,6,'2022-09-17 21:50:00','2022-09-17 21:50:00'),(224,'Delete WIP','Hapus WIP pada Pallet P/5, dengan Label: Y.SS.GHF.1/170922/Bi.1','danger','trash',1,6,6,'2022-09-17 21:51:08','2022-09-17 21:51:08'),(225,'Update Pallet Production','Update Pallet Produksi, dengan Code: P/5','warning','edit',1,6,6,'2022-09-17 21:51:08','2022-09-17 21:51:08'),(226,'Update Ultraviolets','Update Ultraviolets, dengan Label: Y.SS.GHF.1/170922/Bi.1','warning','edit',1,6,6,'2022-09-17 21:51:08','2022-09-17 21:51:08'),(227,'Delete WIP','Hapus WIP pada Pallet P/4, dengan Label: Y.SS.GHF.1/170922/Bi.1','danger','trash',1,6,6,'2022-09-17 21:51:10','2022-09-17 21:51:10'),(228,'Update Pallet Production','Update Pallet Produksi, dengan Code: P/4','warning','edit',1,6,6,'2022-09-17 21:51:10','2022-09-17 21:51:10'),(229,'Update Ultraviolets','Update Ultraviolets, dengan Label: Y.SS.GHF.1/170922/Bi.1','warning','edit',1,6,6,'2022-09-17 21:51:10','2022-09-17 21:51:10'),(230,'Delete WIP','Hapus WIP pada Pallet P/3, dengan Label: Y.KUL.GHF.1/170922/Bi.1','danger','trash',1,6,6,'2022-09-17 21:51:12','2022-09-17 21:51:12'),(231,'Update Pallet Production','Update Pallet Produksi, dengan Code: P/3','warning','edit',1,6,6,'2022-09-17 21:51:12','2022-09-17 21:51:12'),(232,'Update Ultraviolets','Update Ultraviolets, dengan Label: Y.KUL.GHF.1/170922/Bi.1','warning','edit',1,6,6,'2022-09-17 21:51:12','2022-09-17 21:51:12'),(233,'Delete WIP','Hapus WIP pada Pallet P/2, dengan Label: Y.AB.GHF.1/170922/Bi.1','danger','trash',1,6,6,'2022-09-17 21:51:15','2022-09-17 21:51:15'),(234,'Update Pallet Production','Update Pallet Produksi, dengan Code: P/2','warning','edit',1,6,6,'2022-09-17 21:51:15','2022-09-17 21:51:15'),(235,'Update Ultraviolets','Update Ultraviolets, dengan Label: Y.AB.GHF.1/170922/Bi.1','warning','edit',1,6,6,'2022-09-17 21:51:15','2022-09-17 21:51:15'),(236,'Delete WIP','Hapus WIP pada Pallet P/1, dengan Label: Y.AB.GHF.1/170922/Bi.1','danger','trash',1,6,6,'2022-09-17 21:51:17','2022-09-17 21:51:17'),(237,'Update Pallet Production','Update Pallet Produksi, dengan Code: P/1','warning','edit',1,6,6,'2022-09-17 21:51:17','2022-09-17 21:51:17'),(238,'Update Ultraviolets','Update Ultraviolets, dengan Label: Y.AB.GHF.1/170922/Bi.1','warning','edit',1,6,6,'2022-09-17 21:51:17','2022-09-17 21:51:17'),(239,'Update Sorting','Update Sortir - X.KUE.GHF.1 - AB','warning','edit',1,6,6,'2022-09-17 21:51:27','2022-09-17 21:51:27'),(240,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - AB','danger','trash',1,6,6,'2022-09-17 21:51:27','2022-09-17 21:51:27'),(241,'Update Sorting','Update Sortir - X.KUE.GHF.1 - SS','warning','edit',1,6,6,'2022-09-17 21:51:28','2022-09-17 21:51:28'),(242,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - SS','danger','trash',1,6,6,'2022-09-17 21:51:28','2022-09-17 21:51:28'),(243,'Update Sorting','Update Sortir - X.KUE.GHF.1 - KULIT','warning','edit',1,6,6,'2022-09-17 21:51:30','2022-09-17 21:51:30'),(244,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - KULIT','danger','trash',1,6,6,'2022-09-17 21:51:30','2022-09-17 21:51:30'),(245,'Update Sorting','Update Sortir - X.KUE.GHF.1 - K Tempel','warning','edit',1,6,6,'2022-09-17 21:51:33','2022-09-17 21:51:33'),(246,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - K Tempel','danger','trash',1,6,6,'2022-09-17 21:51:33','2022-09-17 21:51:33'),(247,'Update Sorting','Update Sortir - X.KUE.GHF.1 - DEBU','warning','edit',1,6,6,'2022-09-17 21:51:34','2022-09-17 21:51:34'),(248,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - DEBU','danger','trash',1,6,6,'2022-09-17 21:51:34','2022-09-17 21:51:34'),(249,'Update Sorting','Update Sortir - X.KUE.GHF.1 - JAMUR','warning','edit',1,6,6,'2022-09-17 21:51:35','2022-09-17 21:51:35'),(250,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - JAMUR','danger','trash',1,6,6,'2022-09-17 21:51:35','2022-09-17 21:51:35'),(251,'Add UV Reject','Tambah UV Reject By Product, Product: DEBU','success','plus',1,6,6,'2022-09-17 21:51:39','2022-09-17 21:51:39'),(252,'Add UV Reject','Tambah UV Reject By Product, Product: JAMUR','success','plus',1,6,6,'2022-09-17 21:51:39','2022-09-17 21:51:39'),(253,'Add UV Reject','Tambah UV Reject By Product, Product: K Tempel','success','plus',1,6,6,'2022-09-17 21:51:39','2022-09-17 21:51:39'),(254,'Add UV Reject','Tambah UV Reject By Product, Product: K Tempel','success','plus',1,6,6,'2022-09-17 21:51:39','2022-09-17 21:51:39'),(255,'Update Sorting Reject','Update Sortir Reject By Product, Product: DEBU','warning','edit',1,6,6,'2022-09-17 21:51:39','2022-09-17 21:51:39'),(256,'Update Sorting Reject','Update Sortir Reject By Product, Product: JAMUR','warning','edit',1,6,6,'2022-09-17 21:51:39','2022-09-17 21:51:39'),(257,'Update Sorting Reject','Update Sortir Reject By Product, Product: K Tempel','warning','edit',1,6,6,'2022-09-17 21:51:39','2022-09-17 21:51:39'),(258,'Update Sorting Reject','Update Sortir Reject By Product, Product: K Tempel','warning','edit',1,6,6,'2022-09-17 21:51:39','2022-09-17 21:51:39'),(259,'Update Cutting Reject','Update Cutting Reject By Product, Product: DEBU','warning','edit',1,6,6,'2022-09-17 21:51:39','2022-09-17 21:51:39'),(260,'Update Cutting Reject','Update Cutting Reject By Product, Product: JAMUR','warning','edit',1,6,6,'2022-09-17 21:51:39','2022-09-17 21:51:39'),(261,'Update Cutting Reject','Update Cutting Reject By Product, Product: K Tempel','warning','edit',1,6,6,'2022-09-17 21:51:39','2022-09-17 21:51:39'),(262,'Update Cutting Reject','Update Cutting Reject By Product, Product: K Tempel','warning','edit',1,6,6,'2022-09-17 21:51:39','2022-09-17 21:51:39'),(263,'Print UV Reject','Print UV Reject By Product, Product: DEBU - Label: Z.DEB.GHF.1/170922/Bi.1','info','printer-fill',1,6,6,'2022-09-17 21:51:39','2022-09-17 21:51:39'),(264,'Print UV Reject','Print UV Reject By Product, Product: JAMUR - Label: Z.JAM.GHF.1/170922/Bi.1','info','printer-fill',1,6,6,'2022-09-17 21:51:39','2022-09-17 21:51:39'),(265,'Print UV Reject','Print UV Reject By Product, Product: K Tempel - Label: Z.KT.GHF.1/170922/Bi.1','info','printer-fill',1,6,6,'2022-09-17 21:51:39','2022-09-17 21:51:39'),(266,'Print UV Reject','Print UV Reject By Product, Product: K Tempel - Label: Z.KT.GHF.1/170922/Bi.1','info','printer-fill',1,6,6,'2022-09-17 21:51:39','2022-09-17 21:51:39'),(267,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 2-3-4-5','info','printer-fill',1,6,6,'2022-09-17 21:51:39','2022-09-17 21:51:39'),(268,'Update Sorting','Update Sortir - X.KUE.GHF.1 - K Tempel','warning','edit',1,6,6,'2022-09-17 21:51:43','2022-09-17 21:51:43'),(269,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - K Tempel','danger','trash',1,6,6,'2022-09-17 21:51:43','2022-09-17 21:51:43'),(270,'Update Sorting','Update Sortir - X.KUE.GHF.1 - DEBU','warning','edit',1,6,6,'2022-09-17 21:51:57','2022-09-17 21:51:57'),(271,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - DEBU','danger','trash',1,6,6,'2022-09-17 21:51:57','2022-09-17 21:51:57'),(272,'Update Sorting','Update Sortir - X.KUE.GHF.1 - JAMUR','warning','edit',1,6,6,'2022-09-17 21:51:58','2022-09-17 21:51:58'),(273,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - JAMUR','danger','trash',1,6,6,'2022-09-17 21:51:58','2022-09-17 21:51:58'),(274,'Update Sorting','Update Sortir - X.KUE.GHF.1 - K Tempel','warning','edit',1,6,6,'2022-09-17 21:52:00','2022-09-17 21:52:00'),(275,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - K Tempel','danger','trash',1,6,6,'2022-09-17 21:52:00','2022-09-17 21:52:00'),(276,'Add UV Reject','Tambah UV Reject By Product, Product: DEBU','success','plus',1,6,6,'2022-09-17 21:52:02','2022-09-17 21:52:02'),(277,'Add UV Reject','Tambah UV Reject By Product, Product: JAMUR','success','plus',1,6,6,'2022-09-17 21:52:02','2022-09-17 21:52:02'),(278,'Add UV Reject','Tambah UV Reject By Product, Product: K Tempel','success','plus',1,6,6,'2022-09-17 21:52:02','2022-09-17 21:52:02'),(279,'Add UV Reject','Tambah UV Reject By Product, Product: K Tempel','success','plus',1,6,6,'2022-09-17 21:52:02','2022-09-17 21:52:02'),(280,'Update Sorting Reject','Update Sortir Reject By Product, Product: DEBU','warning','edit',1,6,6,'2022-09-17 21:52:02','2022-09-17 21:52:02'),(281,'Update Sorting Reject','Update Sortir Reject By Product, Product: JAMUR','warning','edit',1,6,6,'2022-09-17 21:52:02','2022-09-17 21:52:02'),(282,'Update Sorting Reject','Update Sortir Reject By Product, Product: K Tempel','warning','edit',1,6,6,'2022-09-17 21:52:02','2022-09-17 21:52:02'),(283,'Update Sorting Reject','Update Sortir Reject By Product, Product: K Tempel','warning','edit',1,6,6,'2022-09-17 21:52:02','2022-09-17 21:52:02'),(284,'Update Cutting Reject','Update Cutting Reject By Product, Product: DEBU','warning','edit',1,6,6,'2022-09-17 21:52:02','2022-09-17 21:52:02'),(285,'Update Cutting Reject','Update Cutting Reject By Product, Product: JAMUR','warning','edit',1,6,6,'2022-09-17 21:52:02','2022-09-17 21:52:02'),(286,'Update Cutting Reject','Update Cutting Reject By Product, Product: K Tempel','warning','edit',1,6,6,'2022-09-17 21:52:02','2022-09-17 21:52:02'),(287,'Update Cutting Reject','Update Cutting Reject By Product, Product: K Tempel','warning','edit',1,6,6,'2022-09-17 21:52:02','2022-09-17 21:52:02'),(288,'Print UV Reject','Print UV Reject By Product, Product: DEBU - Label: Z.DEB.GHF.1/170922/Bi.1','info','printer-fill',1,6,6,'2022-09-17 21:52:02','2022-09-17 21:52:02'),(289,'Print UV Reject','Print UV Reject By Product, Product: JAMUR - Label: Z.JAM.GHF.1/170922/Bi.1','info','printer-fill',1,6,6,'2022-09-17 21:52:02','2022-09-17 21:52:02'),(290,'Print UV Reject','Print UV Reject By Product, Product: K Tempel - Label: Z.KT.GHF.1/170922/Bi.1','info','printer-fill',1,6,6,'2022-09-17 21:52:02','2022-09-17 21:52:02'),(291,'Print UV Reject','Print UV Reject By Product, Product: K Tempel - Label: Z.KT.GHF.1/170922/Bi.1','info','printer-fill',1,6,6,'2022-09-17 21:52:02','2022-09-17 21:52:02'),(292,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 2-3-4-5','info','printer-fill',1,6,6,'2022-09-17 21:52:03','2022-09-17 21:52:03'),(293,'Update Sorting','Update Sortir - X.KUE.GHF.1 - K Tempel','warning','edit',1,6,6,'2022-09-17 21:52:08','2022-09-17 21:52:08'),(294,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - K Tempel','danger','trash',1,6,6,'2022-09-17 21:52:08','2022-09-17 21:52:08'),(295,'Update Sorting','Update Sortir - X.KUE.GHF.1 - 1 - KULIT','warning','edit',1,6,6,'2022-09-17 21:52:42','2022-09-17 21:52:42'),(296,'Delete Cutting','Delete Cutting - X.KUE.GHF.1 - 1 - KULIT','danger','trash',1,6,6,'2022-09-17 21:52:42','2022-09-17 21:52:42'),(297,'Update Sorting','Update Sortir - X.KUE.GHF.1 - 2 - KULIT','warning','edit',1,6,6,'2022-09-17 21:52:43','2022-09-17 21:52:43'),(298,'Delete Cutting','Delete Cutting - X.KUE.GHF.1 - 2 - KULIT','danger','trash',1,6,6,'2022-09-17 21:52:43','2022-09-17 21:52:43'),(299,'Update Sorting','Update Sortir - X.KUE.GHF.1 - 3 - KULIT','warning','edit',1,6,6,'2022-09-17 21:52:44','2022-09-17 21:52:44'),(300,'Delete Cutting','Delete Cutting - X.KUE.GHF.1 - 3 - KULIT','danger','trash',1,6,6,'2022-09-17 21:52:44','2022-09-17 21:52:44'),(301,'Update Sorting','Update Sortir - X.KUE.GHF.1 - 1 - K Tempel','warning','edit',1,6,6,'2022-09-17 21:52:48','2022-09-17 21:52:48'),(302,'Delete Cutting','Delete Cutting - X.KUE.GHF.1 - 1 - K Tempel','danger','trash',1,6,6,'2022-09-17 21:52:48','2022-09-17 21:52:48'),(303,'Update Sorting','Update Sortir - X.KUE.GHF.1 - 2 - K Tempel','warning','edit',1,6,6,'2022-09-17 21:52:49','2022-09-17 21:52:49'),(304,'Delete Cutting','Delete Cutting - X.KUE.GHF.1 - 2 - K Tempel','danger','trash',1,6,6,'2022-09-17 21:52:49','2022-09-17 21:52:49'),(305,'Update Sorting','Update Sortir - X.KUE.GHF.1 - 3 - K Tempel','warning','edit',1,6,6,'2022-09-17 21:52:50','2022-09-17 21:52:50'),(306,'Delete Cutting','Delete Cutting - X.KUE.GHF.1 - 3 - K Tempel','danger','trash',1,6,6,'2022-09-17 21:52:50','2022-09-17 21:52:50'),(307,'Update Sorting','Update Sortir - X.KUE.GHF.1 - DEBU','warning','edit',1,6,6,'2022-09-17 21:53:13','2022-09-17 21:53:13'),(308,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - DEBU','danger','trash',1,6,6,'2022-09-17 21:53:13','2022-09-17 21:53:13'),(309,'Update Sorting','Update Sortir - X.KUE.GHF.1 - K Tempel','warning','edit',1,6,6,'2022-09-17 21:53:14','2022-09-17 21:53:14'),(310,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - K Tempel','danger','trash',1,6,6,'2022-09-17 21:53:14','2022-09-17 21:53:14'),(311,'Update Sorting','Update Sortir - X.KUE.GHF.1 - JAMUR','warning','edit',1,6,6,'2022-09-17 21:53:15','2022-09-17 21:53:15'),(312,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - JAMUR','danger','trash',1,6,6,'2022-09-17 21:53:15','2022-09-17 21:53:15'),(313,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1 - JAMUR','warning','edit',1,6,6,'2022-09-17 21:53:36','2022-09-17 21:53:36'),(314,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1 - BWP','warning','edit',1,6,6,'2022-09-17 21:53:38','2022-09-17 21:53:38'),(315,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1 - KULIT','warning','edit',1,6,6,'2022-09-17 21:53:55','2022-09-17 21:53:55'),(316,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1 - AB','warning','edit',1,6,6,'2022-09-17 21:53:57','2022-09-17 21:53:57'),(317,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1 - SS','warning','edit',1,6,6,'2022-09-17 21:53:59','2022-09-17 21:53:59'),(318,'Update Sorting','Update Sortir - X.KUE.GHF.1 - 1 - BWP','warning','edit',1,6,6,'2022-09-17 21:54:03','2022-09-17 21:54:03'),(319,'Delete Reprocess','Delete Reproses - X.KUE.GHF.1 - 1 - BWP','danger','trash',1,6,6,'2022-09-17 21:54:03','2022-09-17 21:54:03'),(320,'Update Sorting','Update Sortir - X.KUE.GHF.1 - 2 - BWP','warning','edit',1,6,6,'2022-09-17 21:54:04','2022-09-17 21:54:04'),(321,'Delete Reprocess','Delete Reproses - X.KUE.GHF.1 - 2 - BWP','danger','trash',1,6,6,'2022-09-17 21:54:04','2022-09-17 21:54:04'),(322,'Update Sorting','Update Sortir - X.KUE.GHF.1 - 3 - BWP','warning','edit',1,6,6,'2022-09-17 21:54:05','2022-09-17 21:54:05'),(323,'Delete Reprocess','Delete Reproses - X.KUE.GHF.1 - 3 - BWP','danger','trash',1,6,6,'2022-09-17 21:54:05','2022-09-17 21:54:05'),(324,'Logout','Logout berhasil','success','user-remove',1,6,6,'2022-09-17 21:54:34','2022-09-17 21:54:34'),(325,'Login','Login berhasil','success','user-check',1,5,5,'2022-09-17 15:42:46','2022-09-17 15:42:46'),(326,'Add UV Reject','Tambah UV Reject By Product, Product: BWP','success','plus',1,5,5,'2022-09-17 15:46:26','2022-09-17 15:46:26'),(327,'Add UV Reject','Tambah UV Reject By Product, Product: DEBU','success','plus',1,5,5,'2022-09-17 15:46:26','2022-09-17 15:46:26'),(328,'Add UV Reject','Tambah UV Reject By Product, Product: JAMUR','success','plus',1,5,5,'2022-09-17 15:46:26','2022-09-17 15:46:26'),(329,'Add UV Reject','Tambah UV Reject By Product, Product: K Tempel','success','plus',1,5,5,'2022-09-17 15:46:26','2022-09-17 15:46:26'),(330,'Update Sorting Reject','Update Sortir Reject By Product, Product: BWP','warning','edit',1,5,5,'2022-09-17 15:46:26','2022-09-17 15:46:26'),(331,'Update Sorting Reject','Update Sortir Reject By Product, Product: DEBU','warning','edit',1,5,5,'2022-09-17 15:46:26','2022-09-17 15:46:26'),(332,'Update Sorting Reject','Update Sortir Reject By Product, Product: JAMUR','warning','edit',1,5,5,'2022-09-17 15:46:26','2022-09-17 15:46:26'),(333,'Update Sorting Reject','Update Sortir Reject By Product, Product: K Tempel','warning','edit',1,5,5,'2022-09-17 15:46:26','2022-09-17 15:46:26'),(334,'Update Cutting Reject','Update Cutting Reject By Product, Product: BWP','warning','edit',1,5,5,'2022-09-17 15:46:26','2022-09-17 15:46:26'),(335,'Update Cutting Reject','Update Cutting Reject By Product, Product: DEBU','warning','edit',1,5,5,'2022-09-17 15:46:26','2022-09-17 15:46:26'),(336,'Update Cutting Reject','Update Cutting Reject By Product, Product: JAMUR','warning','edit',1,5,5,'2022-09-17 15:46:26','2022-09-17 15:46:26'),(337,'Update Cutting Reject','Update Cutting Reject By Product, Product: K Tempel','warning','edit',1,5,5,'2022-09-17 15:46:26','2022-09-17 15:46:26'),(338,'Print UV Reject','Print UV Reject By Product, Product: BWP - Label: Z.BWP.GHF.1/180922/Bi.1','info','printer-fill',1,5,5,'2022-09-17 15:46:26','2022-09-17 15:46:26'),(339,'Print UV Reject','Print UV Reject By Product, Product: DEBU - Label: Z.DEB.GHF.1/180922/Bi.1','info','printer-fill',1,5,5,'2022-09-17 15:46:26','2022-09-17 15:46:26'),(340,'Print UV Reject','Print UV Reject By Product, Product: JAMUR - Label: Z.JAM.GHF.1/180922/Bi.1','info','printer-fill',1,5,5,'2022-09-17 15:46:26','2022-09-17 15:46:26'),(341,'Print UV Reject','Print UV Reject By Product, Product: K Tempel - Label: Z.KT.GHF.1/180922/Bi.1','info','printer-fill',1,5,5,'2022-09-17 15:46:26','2022-09-17 15:46:26'),(342,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 1-2-3-4','info','printer-fill',1,5,5,'2022-09-17 15:46:27','2022-09-17 15:46:27'),(343,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 1-2-3-4','info','printer-fill',1,5,5,'2022-09-17 15:49:04','2022-09-17 15:49:04'),(344,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 1-2-3-4','info','printer-fill',1,5,5,'2022-09-17 15:49:10','2022-09-17 15:49:10'),(345,'Update Sorting','Update Sortir - X.KUE.GHF.1 - K Tempel','warning','edit',1,5,5,'2022-09-17 15:49:43','2022-09-17 15:49:43'),(346,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - K Tempel','danger','trash',1,5,5,'2022-09-17 15:49:43','2022-09-17 15:49:43'),(347,'Update Sorting','Update Sortir - X.KUE.GHF.1 - JAMUR','warning','edit',1,5,5,'2022-09-17 15:49:45','2022-09-17 15:49:45'),(348,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - JAMUR','danger','trash',1,5,5,'2022-09-17 15:49:45','2022-09-17 15:49:45'),(349,'Add UV Reject','Tambah UV Reject By Product, Product: JAMUR','success','plus',1,5,5,'2022-09-17 15:53:39','2022-09-17 15:53:39'),(350,'Add UV Reject','Tambah UV Reject By Product, Product: K Tempel','success','plus',1,5,5,'2022-09-17 15:53:39','2022-09-17 15:53:39'),(351,'Update Sorting Reject','Update Sortir Reject By Product, Product: JAMUR','warning','edit',1,5,5,'2022-09-17 15:53:39','2022-09-17 15:53:39'),(352,'Update Sorting Reject','Update Sortir Reject By Product, Product: K Tempel','warning','edit',1,5,5,'2022-09-17 15:53:39','2022-09-17 15:53:39'),(353,'Update Cutting Reject','Update Cutting Reject By Product, Product: JAMUR','warning','edit',1,5,5,'2022-09-17 15:53:39','2022-09-17 15:53:39'),(354,'Update Cutting Reject','Update Cutting Reject By Product, Product: K Tempel','warning','edit',1,5,5,'2022-09-17 15:53:39','2022-09-17 15:53:39'),(355,'Print UV Reject','Print UV Reject By Product, Product: JAMUR - Label: Z.JAM.GHF.1/180922/Bi.1','info','printer-fill',1,5,5,'2022-09-17 15:53:39','2022-09-17 15:53:39'),(356,'Print UV Reject','Print UV Reject By Product, Product: K Tempel - Label: Z.KT.GHF.1/180922/Bi.1','info','printer-fill',1,5,5,'2022-09-17 15:53:39','2022-09-17 15:53:39'),(357,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 3-4','info','printer-fill',1,5,5,'2022-09-17 15:53:39','2022-09-17 15:53:39'),(358,'Update Sorting','Update Sortir - X.KUE.GHF.1 - JAMUR','warning','edit',1,5,5,'2022-09-17 15:53:46','2022-09-17 15:53:46'),(359,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - JAMUR','danger','trash',1,5,5,'2022-09-17 15:53:46','2022-09-17 15:53:46'),(360,'Update Sorting','Update Sortir - X.KUE.GHF.1 - DEBU','warning','edit',1,5,5,'2022-09-17 15:53:48','2022-09-17 15:53:48'),(361,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - DEBU','danger','trash',1,5,5,'2022-09-17 15:53:48','2022-09-17 15:53:48'),(362,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 20-25','info','printer-fill',1,5,5,'2022-09-17 15:59:05','2022-09-17 15:59:05'),(363,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 20-25','info','printer-fill',1,5,5,'2022-09-17 15:59:09','2022-09-17 15:59:09'),(364,'Update Sorting','Update Sortir - X.KUE.GHF.1 - K Tempel','warning','edit',1,5,5,'2022-09-17 15:59:12','2022-09-17 15:59:12'),(365,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - K Tempel','danger','trash',1,5,5,'2022-09-17 15:59:12','2022-09-17 15:59:12'),(366,'Update Sorting','Update Sortir - X.KUE.GHF.1 - BWP','warning','edit',1,5,5,'2022-09-17 15:59:14','2022-09-17 15:59:14'),(367,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - BWP','danger','trash',1,5,5,'2022-09-17 15:59:14','2022-09-17 15:59:14'),(368,'Add UV Reject','Tambah UV Reject By Product, Product: BWP','success','plus',1,5,5,'2022-09-17 15:59:17','2022-09-17 15:59:17'),(369,'Add UV Reject','Tambah UV Reject By Product, Product: DEBU','success','plus',1,5,5,'2022-09-17 15:59:17','2022-09-17 15:59:17'),(370,'Add UV Reject','Tambah UV Reject By Product, Product: JAMUR','success','plus',1,5,5,'2022-09-17 15:59:17','2022-09-17 15:59:17'),(371,'Add UV Reject','Tambah UV Reject By Product, Product: K Tempel','success','plus',1,5,5,'2022-09-17 15:59:17','2022-09-17 15:59:17'),(372,'Update Sorting Reject','Update Sortir Reject By Product, Product: BWP','warning','edit',1,5,5,'2022-09-17 15:59:17','2022-09-17 15:59:17'),(373,'Update Sorting Reject','Update Sortir Reject By Product, Product: DEBU','warning','edit',1,5,5,'2022-09-17 15:59:17','2022-09-17 15:59:17'),(374,'Update Sorting Reject','Update Sortir Reject By Product, Product: JAMUR','warning','edit',1,5,5,'2022-09-17 15:59:17','2022-09-17 15:59:17'),(375,'Update Sorting Reject','Update Sortir Reject By Product, Product: K Tempel','warning','edit',1,5,5,'2022-09-17 15:59:17','2022-09-17 15:59:17'),(376,'Update Cutting Reject','Update Cutting Reject By Product, Product: BWP','warning','edit',1,5,5,'2022-09-17 15:59:17','2022-09-17 15:59:17'),(377,'Update Cutting Reject','Update Cutting Reject By Product, Product: DEBU','warning','edit',1,5,5,'2022-09-17 15:59:17','2022-09-17 15:59:17'),(378,'Update Cutting Reject','Update Cutting Reject By Product, Product: JAMUR','warning','edit',1,5,5,'2022-09-17 15:59:17','2022-09-17 15:59:17'),(379,'Update Cutting Reject','Update Cutting Reject By Product, Product: K Tempel','warning','edit',1,5,5,'2022-09-17 15:59:17','2022-09-17 15:59:17'),(380,'Print UV Reject','Print UV Reject By Product, Product: BWP - Label: Z.BWP.GHF.1/180922/Bi.1','info','printer-fill',1,5,5,'2022-09-17 15:59:17','2022-09-17 15:59:17'),(381,'Print UV Reject','Print UV Reject By Product, Product: DEBU - Label: Z.DEB.GHF.1/180922/Bi.1','info','printer-fill',1,5,5,'2022-09-17 15:59:17','2022-09-17 15:59:17'),(382,'Print UV Reject','Print UV Reject By Product, Product: JAMUR - Label: Z.JAM.GHF.1/180922/Bi.1','info','printer-fill',1,5,5,'2022-09-17 15:59:17','2022-09-17 15:59:17'),(383,'Print UV Reject','Print UV Reject By Product, Product: K Tempel - Label: Z.KT.GHF.1/180922/Bi.1','info','printer-fill',1,5,5,'2022-09-17 15:59:17','2022-09-17 15:59:17'),(384,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 1-2-3-4','info','printer-fill',1,5,5,'2022-09-17 15:59:18','2022-09-17 15:59:18'),(385,'Update Sorting','Update Sortir - X.KUE.GHF.1 - DEBU','warning','edit',1,5,5,'2022-09-17 15:59:22','2022-09-17 15:59:22'),(386,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - DEBU','danger','trash',1,5,5,'2022-09-17 15:59:22','2022-09-17 15:59:22'),(387,'Update Sorting','Update Sortir - X.KUE.GHF.1 - JAMUR','warning','edit',1,5,5,'2022-09-17 15:59:23','2022-09-17 15:59:23'),(388,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - JAMUR','danger','trash',1,5,5,'2022-09-17 15:59:23','2022-09-17 15:59:23'),(389,'Update Sorting','Update Sortir - X.KUE.GHF.1 - K Tempel','warning','edit',1,5,5,'2022-09-17 15:59:25','2022-09-17 15:59:25'),(390,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - K Tempel','danger','trash',1,5,5,'2022-09-17 15:59:25','2022-09-17 15:59:25'),(391,'Update Sorting','Update Sortir - X.KUE.GHF.1 - BWP','warning','edit',1,5,5,'2022-09-17 15:59:26','2022-09-17 15:59:26'),(392,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - BWP','danger','trash',1,5,5,'2022-09-17 15:59:26','2022-09-17 15:59:26'),(393,'Add UV Reject','Tambah UV Reject By Product, Product: BWP','success','plus',1,5,5,'2022-09-17 15:59:29','2022-09-17 15:59:29'),(394,'Add UV Reject','Tambah UV Reject By Product, Product: DEBU','success','plus',1,5,5,'2022-09-17 15:59:29','2022-09-17 15:59:29'),(395,'Add UV Reject','Tambah UV Reject By Product, Product: JAMUR','success','plus',1,5,5,'2022-09-17 15:59:29','2022-09-17 15:59:29'),(396,'Add UV Reject','Tambah UV Reject By Product, Product: K Tempel','success','plus',1,5,5,'2022-09-17 15:59:29','2022-09-17 15:59:29'),(397,'Update Sorting Reject','Update Sortir Reject By Product, Product: BWP','warning','edit',1,5,5,'2022-09-17 15:59:29','2022-09-17 15:59:29'),(398,'Update Sorting Reject','Update Sortir Reject By Product, Product: DEBU','warning','edit',1,5,5,'2022-09-17 15:59:29','2022-09-17 15:59:29'),(399,'Update Sorting Reject','Update Sortir Reject By Product, Product: JAMUR','warning','edit',1,5,5,'2022-09-17 15:59:29','2022-09-17 15:59:29'),(400,'Update Sorting Reject','Update Sortir Reject By Product, Product: K Tempel','warning','edit',1,5,5,'2022-09-17 15:59:29','2022-09-17 15:59:29'),(401,'Update Cutting Reject','Update Cutting Reject By Product, Product: BWP','warning','edit',1,5,5,'2022-09-17 15:59:29','2022-09-17 15:59:29'),(402,'Update Cutting Reject','Update Cutting Reject By Product, Product: DEBU','warning','edit',1,5,5,'2022-09-17 15:59:29','2022-09-17 15:59:29'),(403,'Update Cutting Reject','Update Cutting Reject By Product, Product: JAMUR','warning','edit',1,5,5,'2022-09-17 15:59:29','2022-09-17 15:59:29'),(404,'Update Cutting Reject','Update Cutting Reject By Product, Product: K Tempel','warning','edit',1,5,5,'2022-09-17 15:59:29','2022-09-17 15:59:29'),(405,'Print UV Reject','Print UV Reject By Product, Product: BWP - Label: Z.BWP.GHF.1/180922/Bi.1','info','printer-fill',1,5,5,'2022-09-17 15:59:29','2022-09-17 15:59:29'),(406,'Print UV Reject','Print UV Reject By Product, Product: DEBU - Label: Z.DEB.GHF.1/180922/Bi.1','info','printer-fill',1,5,5,'2022-09-17 15:59:29','2022-09-17 15:59:29'),(407,'Print UV Reject','Print UV Reject By Product, Product: JAMUR - Label: Z.JAM.GHF.1/180922/Bi.1','info','printer-fill',1,5,5,'2022-09-17 15:59:29','2022-09-17 15:59:29'),(408,'Print UV Reject','Print UV Reject By Product, Product: K Tempel - Label: Z.KT.GHF.1/180922/Bi.1','info','printer-fill',1,5,5,'2022-09-17 15:59:29','2022-09-17 15:59:29'),(409,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 1-2-3-4','info','printer-fill',1,5,5,'2022-09-17 15:59:30','2022-09-17 15:59:30');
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `label_details`
--

LOCK TABLES `label_details` WRITE;
/*!40000 ALTER TABLE `label_details` DISABLE KEYS */;
INSERT INTO `label_details` VALUES (1,1,1,99.00,0.50,98.50,'X.KUE.GHF.1/1','XKUEGHF11',1,6,6,'2022-09-17 21:22:40','2022-09-17 21:23:30'),(2,1,2,99.00,0.50,98.50,'X.KUE.GHF.1/2','XKUEGHF12',1,6,6,'2022-09-17 21:22:47','2022-09-17 21:23:31'),(3,1,3,99.00,0.50,98.50,'X.KUE.GHF.1/3','XKUEGHF13',1,6,6,'2022-09-17 21:22:54','2022-09-17 21:23:33'),(4,1,4,99.00,0.50,98.50,'X.KUE.GHF.1/4','XKUEGHF14',1,6,6,'2022-09-17 21:23:01','2022-09-17 21:23:35'),(5,1,5,99.00,0.50,98.50,'X.KUE.GHF.1/5','XKUEGHF15',1,6,6,'2022-09-17 21:23:08','2022-09-17 21:23:36');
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
INSERT INTO `labels` VALUES (1,'X.KUE.GHF.1','XKUEGHF1',900,'1',1,1,1,6,6,'2022-09-17 21:22:25','2022-09-17 21:22:25');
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
INSERT INTO `lines` VALUES (1,'A',1,6,6,'2022-09-17 21:24:41','2022-09-17 21:24:41'),(2,'B',1,6,6,'2022-09-17 21:24:44','2022-09-17 21:24:44'),(3,'C',1,6,6,'2022-09-17 21:24:46','2022-09-17 21:24:46');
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menu_accesses`
--

LOCK TABLES `menu_accesses` WRITE;
/*!40000 ALTER TABLE `menu_accesses` DISABLE KEYS */;
INSERT INTO `menu_accesses` VALUES (1,'Supervisor','SUP','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2022-09-16 17:06:42','2022-09-16 17:06:42'),(2,'Super Admin','SA','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2022-09-16 17:06:42','2022-09-16 17:06:42'),(3,'Finance','FIN','Kedatangan Bahan Baku',1,1,1,'2022-09-16 17:06:42','2022-09-16 17:06:42');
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
  `pallet_content` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pallet_productions`
--

LOCK TABLES `pallet_productions` WRITE;
/*!40000 ALTER TABLE `pallet_productions` DISABLE KEYS */;
INSERT INTO `pallet_productions` VALUES (1,'P/1',1,1,6,6,'2022-09-17 21:21:44','2022-09-17 21:51:17'),(2,'P/2',2,1,6,6,'2022-09-17 21:21:46','2022-09-17 21:51:15'),(3,'P/3',3,1,6,6,'2022-09-17 21:21:48','2022-09-17 21:51:12'),(4,'P/4',4,1,6,6,'2022-09-17 21:47:43','2022-09-17 21:51:10'),(5,'P/5',5,1,6,6,'2022-09-17 21:47:46','2022-09-17 21:51:08');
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `production_details`
--

LOCK TABLES `production_details` WRITE;
/*!40000 ALTER TABLE `production_details` DISABLE KEYS */;
INSERT INTO `production_details` VALUES (1,1,1,1,97.00,0.50,98.50,96.50,2.00,1,6,6,'2022-09-17 21:23:30','2022-09-17 21:23:43'),(2,1,1,2,97.00,0.50,98.50,96.50,2.00,1,6,6,'2022-09-17 21:23:31','2022-09-17 21:23:47'),(3,1,1,3,97.00,0.50,98.50,96.50,2.00,1,6,6,'2022-09-17 21:23:33','2022-09-17 21:23:50'),(4,1,1,4,97.00,0.50,98.50,96.50,2.00,1,6,6,'2022-09-17 21:23:35','2022-09-17 21:23:54'),(5,1,1,5,97.00,0.50,98.50,96.50,2.00,1,6,6,'2022-09-17 21:23:36','2022-09-17 21:23:57');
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
INSERT INTO `productions` VALUES (1,'2022-09-17',1,1,5,1,6,6,'2022-09-17 21:23:21','2022-09-17 21:23:21');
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
INSERT INTO `raw_materials` VALUES (1,1,'KUE','Kue Bolu','K Tempel,SS,AB,KULIT,JAMUR,BWP,DEBU',1,6,6,'2022-09-17 21:21:17','2022-09-17 21:21:17');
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
INSERT INTO `sack_weights` VALUES (1,0.50,1,6,6,'2022-09-17 21:22:36','2022-09-17 21:22:36');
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
INSERT INTO `share_lines` VALUES (1,1,1,'B',5,'1,2,3',6,1,1,6,6,'2022-09-17 21:25:04','2022-09-17 21:25:04');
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shifts`
--

LOCK TABLES `shifts` WRITE;
/*!40000 ALTER TABLE `shifts` DISABLE KEYS */;
INSERT INTO `shifts` VALUES (1,'Shift 1','07:30:00','11:30:00',1,6,6,'2022-09-17 21:22:02','2022-09-17 21:22:02'),(2,'Shift 2','12:30:00','16:30:00',1,6,6,'2022-09-17 21:22:11','2022-09-17 21:22:11');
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
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sortings`
--

LOCK TABLES `sortings` WRITE;
/*!40000 ALTER TABLE `sortings` DISABLE KEYS */;
INSERT INTO `sortings` VALUES (1,1,1,1,1,'SS',28.00,1.00,27.00,-8.50,NULL,1,0,6,6,'2022-09-17 21:25:18','2022-09-17 21:51:28'),(2,1,1,1,1,'AB',28.00,1.00,27.00,-8.50,NULL,1,0,6,6,'2022-09-17 21:25:18','2022-09-17 21:51:27'),(3,1,1,1,1,'KULIT',28.00,1.00,27.00,-8.50,NULL,1,0,6,6,'2022-09-17 21:25:18','2022-09-17 21:52:42'),(4,1,1,1,2,'SS',28.00,1.00,27.00,2.50,NULL,1,0,6,6,'2022-09-17 21:25:20','2022-09-17 21:51:28'),(5,1,1,1,2,'AB',28.00,1.00,27.00,2.50,NULL,1,0,6,6,'2022-09-17 21:25:20','2022-09-17 21:51:27'),(6,1,1,1,2,'KULIT',28.00,1.00,27.00,2.50,NULL,1,0,6,6,'2022-09-17 21:25:20','2022-09-17 21:52:43'),(7,1,1,1,3,'SS',28.00,1.00,27.00,2.50,NULL,1,0,6,6,'2022-09-17 21:25:22','2022-09-17 21:51:28'),(8,1,1,1,3,'AB',28.00,1.00,27.00,2.50,NULL,1,0,6,6,'2022-09-17 21:25:22','2022-09-17 21:51:27'),(9,1,1,1,3,'KULIT',28.00,1.00,27.00,2.50,NULL,1,0,6,6,'2022-09-17 21:25:22','2022-09-17 21:52:44'),(10,1,1,1,1,'K Tempel',4.00,1.00,3.00,-8.50,NULL,0,3,6,5,'2022-09-17 21:26:39','2022-09-17 15:59:29'),(11,1,1,1,1,'JAMUR',4.00,1.00,3.00,-8.50,NULL,0,3,6,5,'2022-09-17 21:26:39','2022-09-17 15:59:29'),(12,1,1,1,1,'BWP',4.00,1.00,3.00,-8.50,NULL,0,3,6,5,'2022-09-17 21:26:39','2022-09-17 15:59:29'),(13,1,1,1,1,'DEBU',4.00,1.00,3.00,-8.50,NULL,0,3,6,5,'2022-09-17 21:26:39','2022-09-17 15:59:29'),(14,1,1,1,2,'K Tempel',4.00,1.00,3.00,2.50,NULL,0,3,6,5,'2022-09-17 21:26:40','2022-09-17 15:59:29'),(15,1,1,1,2,'JAMUR',4.00,1.00,3.00,2.50,NULL,0,3,6,5,'2022-09-17 21:26:40','2022-09-17 15:59:29'),(16,1,1,1,2,'BWP',4.00,1.00,3.00,2.50,NULL,0,3,6,5,'2022-09-17 21:26:40','2022-09-17 15:59:29'),(17,1,1,1,2,'DEBU',4.00,1.00,3.00,2.50,NULL,0,3,6,5,'2022-09-17 21:26:40','2022-09-17 15:59:29'),(18,1,1,1,3,'K Tempel',4.00,1.00,3.00,2.50,NULL,0,3,6,5,'2022-09-17 21:26:42','2022-09-17 15:59:29'),(19,1,1,1,3,'JAMUR',4.00,1.00,3.00,2.50,NULL,0,3,6,5,'2022-09-17 21:26:42','2022-09-17 15:59:29'),(20,1,1,1,3,'BWP',4.00,1.00,3.00,2.50,NULL,0,3,6,5,'2022-09-17 21:26:42','2022-09-17 15:59:29'),(21,1,1,1,3,'DEBU',4.00,1.00,3.00,2.50,NULL,0,3,6,5,'2022-09-17 21:26:42','2022-09-17 15:59:29');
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
INSERT INTO `suppliers` VALUES (1,'Ghofur','GHF',1,1,6,6,'2022-09-17 21:21:34','2022-09-17 21:21:34');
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
  `id_share_line` bigint(20) NOT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ultraviolets`
--

LOCK TABLES `ultraviolets` WRITE;
/*!40000 ALTER TABLE `ultraviolets` DISABLE KEYS */;
INSERT INTO `ultraviolets` VALUES (30,1,1,1,1,'BWP',0.00,0.00,0.00,0.00,0,0,9.00,0.00,0,0.00,0,'Z.BWP.GHF.1/180922/Bi.1','ZBWPGHF1180922Bi1',0,0,5,5,'2022-09-17 15:59:29','2022-09-17 15:59:29'),(31,1,1,1,1,'DEBU',0.00,0.00,0.00,0.00,0,0,9.00,0.00,0,0.00,0,'Z.DEB.GHF.1/180922/Bi.1','ZDEBGHF1180922Bi1',0,0,5,5,'2022-09-17 15:59:29','2022-09-17 15:59:29'),(32,1,1,1,1,'JAMUR',0.00,0.00,0.00,0.00,0,0,9.00,0.00,0,0.00,0,'Z.JAM.GHF.1/180922/Bi.1','ZJAMGHF1180922Bi1',0,0,5,5,'2022-09-17 15:59:29','2022-09-17 15:59:29'),(33,1,1,1,1,'K Tempel',0.00,0.00,0.00,0.00,0,0,9.00,0.00,0,0.00,0,'Z.KT.GHF.1/180922/Bi.1','ZKTGHF1180922Bi1',0,0,5,5,'2022-09-17 15:59:29','2022-09-17 15:59:29');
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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator',NULL,NULL,NULL,1,'SA','administrator@gmail.com',NULL,'$2y$10$8a.ix4Ey0lAORnMSDQ9iauZE3rmZLLxJLHCeH9.98jxs1Rwilpk4.',NULL,NULL,NULL,1,1,NULL,'2022-09-16 17:06:39','2022-09-16 17:06:39'),(2,'Developer',NULL,NULL,NULL,1,'SA','developer@gmail.com',NULL,'$2y$10$4CwzHlghLbGr/lqv2YDz0.3myqQJrlDLUJggpcqZLp9AXJyHg.YSq',NULL,NULL,NULL,2,2,NULL,'2022-09-16 17:06:39','2022-09-16 17:06:39'),(3,'Programmer',NULL,NULL,NULL,1,'SA','programmer@gmail.com',NULL,'$2y$10$ASS0V4t3hm3kCmN9k0qiUO0Z1oW8Y4dnyvk/4qP7Bgmo8upX5iTk6',NULL,NULL,NULL,3,3,NULL,'2022-09-16 17:06:39','2022-09-16 17:06:39'),(4,'User',NULL,NULL,NULL,0,'FIN','user@gmail.com',NULL,'$2y$10$VN4vRWux.tW5c39OTgKHxe9rfPbBJ6n1A02A3.uRB6Mqg0y1QgO8C',NULL,NULL,NULL,4,4,NULL,'2022-09-16 17:06:39','2022-09-16 17:06:39'),(5,'Akbar Bintang Mahendra',NULL,NULL,NULL,1,'SA','akbarbintangmahendra@gmail.com',NULL,'$2y$10$fcTc7c7L3QhJA5vPvgFm7uKvjkO2M5QJNGRfB6o/Fw5fR9Adtt0Aq',NULL,NULL,NULL,5,5,'LBJZfj5bj8SFTj3eAqK8pFHfGs2hRkI8rJWqH0wYY1Cr4L727ShYTTmywx0x','2022-09-16 17:06:39','2022-09-16 17:06:39'),(6,'Elfath',NULL,NULL,NULL,1,'FIN','elfath1@gmail.com',NULL,'$2y$10$u0Mw4XvMDYEKVdLnCNl9U./54EDKj2qavdqV9f0gtcnPmUIQGqBKK',NULL,NULL,NULL,6,1,NULL,'2022-09-17 21:14:41','2022-09-17 21:15:04'),(7,'Fatih','111222333444',NULL,NULL,0,'SUP','fatih1@gmail.com',NULL,'$2y$10$hf9reWrdtwLDLQ2YdXC7UeiPnUoiAYfp5QdhdOyUA2eeGBVJ46KsK',NULL,NULL,NULL,1,1,NULL,'2022-09-17 21:15:25','2022-09-17 21:15:25'),(8,'Coba Jam 9','000999888777',NULL,NULL,0,'SUP','coba9@gmail.com',NULL,'$2y$10$YWI3zbAZcTLrOOUOv23/bumyCVimXZKKOo0.GYKVrx6.Kw4UXuAei',NULL,NULL,NULL,1,1,NULL,'2022-09-17 21:16:07','2022-09-17 21:16:07');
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
  `id_ultraviolet` bigint(20) NOT NULL,
  `total_karung` int(11) NOT NULL,
  `status_contains` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
  `no_bagian` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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

-- Dump completed on 2022-09-17 23:11:10
