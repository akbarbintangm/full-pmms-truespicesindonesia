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
INSERT INTO `crackings` VALUES (1,1,1,1,0.00,0.00,18.00,0.20,17.00,16.80,0.00,1.00,'0','0',1,5,5,'2022-08-25 06:19:16','2022-08-25 16:23:39'),(2,1,1,2,0.00,0.00,27.00,0.20,25.00,24.80,0.00,2.00,'0','0',1,5,5,'2022-08-25 06:19:29','2022-08-25 16:23:35'),(3,1,1,3,0.00,0.00,19.00,0.20,19.00,18.80,0.00,0.00,'0','0',1,5,5,'2022-08-25 06:19:40','2022-08-25 16:23:32'),(4,1,1,4,0.00,0.00,31.00,0.20,30.00,29.80,0.00,1.00,'0','0',1,5,5,'2022-08-25 06:19:53','2022-08-25 16:23:28'),(5,1,1,5,0.00,0.00,40.00,0.20,35.00,34.80,0.00,5.00,'0','0',1,5,5,'2022-08-25 06:20:02','2022-08-25 16:23:24');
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
) ENGINE=InnoDB AUTO_INCREMENT=439 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `histories`
--

LOCK TABLES `histories` WRITE;
/*!40000 ALTER TABLE `histories` DISABLE KEYS */;
INSERT INTO `histories` VALUES (1,'Register','Pendaftaran Akun berhasil','success','user-add',1,1,1,'2022-08-25 05:59:17','2022-08-25 05:59:17'),(2,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,1,1,'2022-08-25 05:59:17','2022-08-25 05:59:17'),(3,'Register','Pendaftaran Akun berhasil','success','user-add',1,2,2,'2022-08-25 05:59:17','2022-08-25 05:59:17'),(4,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,2,2,'2022-08-25 05:59:17','2022-08-25 05:59:17'),(5,'Register','Pendaftaran Akun berhasil','success','user-add',1,3,3,'2022-08-25 05:59:17','2022-08-25 05:59:17'),(6,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,3,3,'2022-08-25 05:59:17','2022-08-25 05:59:17'),(7,'Register','Pendaftaran Akun berhasil','success','user-add',1,4,4,'2022-08-25 05:59:17','2022-08-25 05:59:17'),(8,'Unconfirm User','Akun Anda belum diverifikasi','danger','user-remove',1,4,4,'2022-08-25 05:59:17','2022-08-25 05:59:17'),(9,'Register','Pendaftaran Akun berhasil','success','user-add',1,5,5,'2022-08-25 05:59:17','2022-08-25 05:59:17'),(10,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,5,5,'2022-08-25 05:59:17','2022-08-25 05:59:17'),(11,'Logout','Logout berhasil','success','user-remove',1,5,5,'2022-08-25 06:03:24','2022-08-25 06:03:24'),(12,'Login','Login berhasil','success','user-check',1,5,5,'2022-08-25 06:03:46','2022-08-25 06:03:46'),(13,'Add Raw Materials','Tambah Bahan Baku: CLS - Cloves Stemps','success','plus',1,5,5,'2022-08-25 06:04:47','2022-08-25 06:04:47'),(14,'Add Sack Weight','Tambah Berat Sak - 0.2 Kg','success','plus',1,5,5,'2022-08-25 06:04:55','2022-08-25 06:04:55'),(15,'Add Supplier','Tambah Supplier: KDK - Kadek','success','plus',1,5,5,'2022-08-25 06:05:05','2022-08-25 06:05:05'),(16,'Add Label','Tambah Label Berhasil - X.CLS.KDK.1','success','check',1,5,5,'2022-08-25 06:05:15','2022-08-25 06:05:15'),(17,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/1','success','plus',1,5,5,'2022-08-25 06:05:25','2022-08-25 06:05:25'),(18,'Update Detail Label','Update Detail Label - 11','success','plus',1,5,5,'2022-08-25 06:05:37','2022-08-25 06:05:37'),(19,'Update Detail Label','Update Detail Label - 11','success','plus',1,5,5,'2022-08-25 06:05:38','2022-08-25 06:05:38'),(20,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/1','success','plus',1,5,5,'2022-08-25 06:06:12','2022-08-25 06:06:12'),(21,'Update Detail Label','Update Detail Label - 1hapus-detail','success','plus',1,5,5,'2022-08-25 06:08:21','2022-08-25 06:08:21'),(22,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-25 06:16:19','2022-08-25 06:16:19'),(23,'Print Detail Label','Print Detail Label - 11','success','plus',1,5,5,'2022-08-25 06:16:20','2022-08-25 06:16:20'),(24,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/2','success','plus',1,5,5,'2022-08-25 06:16:23','2022-08-25 06:16:23'),(25,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-25 06:16:28','2022-08-25 06:16:28'),(26,'Print Detail Label','Print Detail Label - 12','success','plus',1,5,5,'2022-08-25 06:16:30','2022-08-25 06:16:30'),(27,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/3','success','plus',1,5,5,'2022-08-25 06:16:32','2022-08-25 06:16:32'),(28,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-25 06:16:36','2022-08-25 06:16:36'),(29,'Print Detail Label','Print Detail Label - 13','success','plus',1,5,5,'2022-08-25 06:16:38','2022-08-25 06:16:38'),(30,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/4','success','plus',1,5,5,'2022-08-25 06:16:40','2022-08-25 06:16:40'),(31,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-25 06:16:44','2022-08-25 06:16:44'),(32,'Print Detail Label','Print Detail Label - 14','success','plus',1,5,5,'2022-08-25 06:16:45','2022-08-25 06:16:45'),(33,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/5','success','plus',1,5,5,'2022-08-25 06:16:51','2022-08-25 06:16:51'),(34,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-25 06:16:55','2022-08-25 06:16:55'),(35,'Print Detail Label','Print Detail Label - 15','success','plus',1,5,5,'2022-08-25 06:16:57','2022-08-25 06:16:57'),(36,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',1,5,5,'2022-08-25 06:17:13','2022-08-25 06:17:13'),(37,'Add Transfer Production','Tambah Transfer Produksi - 1 - 1','success','check',1,5,5,'2022-08-25 06:18:45','2022-08-25 06:18:45'),(38,'Update Label Detail','Update Label Detail - 1 - 1','success','check',1,5,5,'2022-08-25 06:18:45','2022-08-25 06:18:45'),(39,'Add Transfer Production','Tambah Transfer Produksi - 1 - 2','success','check',1,5,5,'2022-08-25 06:18:53','2022-08-25 06:18:53'),(40,'Update Label Detail','Update Label Detail - 1 - 2','success','check',1,5,5,'2022-08-25 06:18:53','2022-08-25 06:18:53'),(41,'Add Transfer Production','Tambah Transfer Produksi - 1 - 3','success','check',1,5,5,'2022-08-25 06:18:59','2022-08-25 06:18:59'),(42,'Update Label Detail','Update Label Detail - 1 - 3','success','check',1,5,5,'2022-08-25 06:18:59','2022-08-25 06:18:59'),(43,'Add Transfer Production','Tambah Transfer Produksi - 1 - 4','success','check',1,5,5,'2022-08-25 06:19:04','2022-08-25 06:19:04'),(44,'Update Label Detail','Update Label Detail - 1 - 4','success','check',1,5,5,'2022-08-25 06:19:04','2022-08-25 06:19:04'),(45,'Add Transfer Production','Tambah Transfer Produksi - 1 - 5','success','check',1,5,5,'2022-08-25 06:19:10','2022-08-25 06:19:10'),(46,'Update Label Detail','Update Label Detail - 1 - 5','success','check',1,5,5,'2022-08-25 06:19:10','2022-08-25 06:19:10'),(47,'Save Transfer Production','Simpan Transfer Produksi - 1 - 1','success','check',1,5,5,'2022-08-25 06:19:16','2022-08-25 06:19:16'),(48,'Save Cracking','Simpan Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 06:19:16','2022-08-25 06:19:16'),(49,'Save Transfer Production','Simpan Transfer Produksi - 1 - 2','success','check',1,5,5,'2022-08-25 06:19:29','2022-08-25 06:19:29'),(50,'Save Cracking','Simpan Cracking - 1 - 2','success','check',1,5,5,'2022-08-25 06:19:29','2022-08-25 06:19:29'),(51,'Save Transfer Production','Simpan Transfer Produksi - 1 - 3','success','check',1,5,5,'2022-08-25 06:19:40','2022-08-25 06:19:40'),(52,'Save Cracking','Simpan Cracking - 1 - 3','success','check',1,5,5,'2022-08-25 06:19:40','2022-08-25 06:19:40'),(53,'Save Transfer Production','Simpan Transfer Produksi - 1 - 4','success','check',1,5,5,'2022-08-25 06:19:53','2022-08-25 06:19:53'),(54,'Save Cracking','Simpan Cracking - 1 - 4','success','check',1,5,5,'2022-08-25 06:19:53','2022-08-25 06:19:53'),(55,'Save Transfer Production','Simpan Transfer Produksi - 1 - 5','success','check',1,5,5,'2022-08-25 06:20:02','2022-08-25 06:20:02'),(56,'Save Cracking','Simpan Cracking - 1 - 5','success','check',1,5,5,'2022-08-25 06:20:02','2022-08-25 06:20:02'),(57,'Save Cracking','Simpan Cracking Berhasil - 1 - 1','success','check',1,5,5,'2022-08-25 06:22:54','2022-08-25 06:22:54'),(58,'Save Cracking','Simpan Cracking Berhasil - 1 - 2','success','check',1,5,5,'2022-08-25 06:23:03','2022-08-25 06:23:03'),(59,'Save Cracking','Simpan Cracking Berhasil - 1 - 3','success','check',1,5,5,'2022-08-25 06:23:12','2022-08-25 06:23:12'),(60,'Save Cracking','Simpan Cracking Berhasil - 1 - 4','success','check',1,5,5,'2022-08-25 06:23:17','2022-08-25 06:23:17'),(61,'Save Cracking','Simpan Cracking Berhasil - 1 - 5','success','check',1,5,5,'2022-08-25 06:23:23','2022-08-25 06:23:23'),(62,'Add Share Line','Tambah Share Line','success','check',1,5,5,'2022-08-25 06:23:44','2022-08-25 06:23:44'),(63,'Delete Share Line','Hapus Share Line Berhasil - Line B','success','plus',1,5,5,'2022-08-25 06:23:48','2022-08-25 06:23:48'),(64,'Add Share Line','Tambah Share Line','success','check',1,5,5,'2022-08-25 06:24:39','2022-08-25 06:24:39'),(65,'Add Sorting Finish','Tambah Sortir Finish - 1 - 2','success','check',1,5,5,'2022-08-25 13:13:58','2022-08-25 13:13:58'),(66,'Update Cracking','Update Cracking - 1 - 2','success','check',1,5,5,'2022-08-25 13:13:58','2022-08-25 13:13:58'),(67,'Add Sorting Finish','Tambah Sortir Finish - 1 - 2','success','check',1,5,5,'2022-08-25 13:14:09','2022-08-25 13:14:09'),(68,'Update Cracking','Update Cracking - 1 - 2','success','check',1,5,5,'2022-08-25 13:14:09','2022-08-25 13:14:09'),(69,'Add Sorting Finish','Tambah Sortir Finish - 1 - 2','success','check',1,5,5,'2022-08-25 13:18:09','2022-08-25 13:18:09'),(70,'Update Cracking','Update Cracking - 1 - 2','success','check',1,5,5,'2022-08-25 13:18:09','2022-08-25 13:18:09'),(71,'Add Sorting Finish','Tambah Sortir Finish - 1 - 2','success','check',1,5,5,'2022-08-25 13:19:10','2022-08-25 13:19:10'),(72,'Update Cracking','Update Cracking - 1 - 2','success','check',1,5,5,'2022-08-25 13:19:10','2022-08-25 13:19:10'),(73,'Add Sorting Finish','Tambah Sortir Finish - 1 - 3','success','check',1,5,5,'2022-08-25 13:25:29','2022-08-25 13:25:29'),(74,'Update Cracking','Update Cracking - 1 - 3','success','check',1,5,5,'2022-08-25 13:25:29','2022-08-25 13:25:29'),(75,'Add Sorting Finish','Tambah Sortir Finish - 1 - 1','success','check',1,5,5,'2022-08-25 13:26:48','2022-08-25 13:26:48'),(76,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 13:26:48','2022-08-25 13:26:48'),(77,'Add Sorting Finish','Tambah Sortir Finish - 1 - 2','success','check',1,5,5,'2022-08-25 13:26:57','2022-08-25 13:26:57'),(78,'Update Cracking','Update Cracking - 1 - 2','success','check',1,5,5,'2022-08-25 13:26:57','2022-08-25 13:26:57'),(79,'Add Sorting Finish','Tambah Sortir Finish - 1 - 3','success','check',1,5,5,'2022-08-25 13:27:01','2022-08-25 13:27:01'),(80,'Update Cracking','Update Cracking - 1 - 3','success','check',1,5,5,'2022-08-25 13:27:01','2022-08-25 13:27:01'),(81,'Add Sorting Finish','Tambah Sortir Finish - 1 - 4','success','check',1,5,5,'2022-08-25 13:27:05','2022-08-25 13:27:05'),(82,'Update Cracking','Update Cracking - 1 - 4','success','check',1,5,5,'2022-08-25 13:27:05','2022-08-25 13:27:05'),(83,'Add Sorting Finish','Tambah Sortir Finish - 1 - 5','success','check',1,5,5,'2022-08-25 13:27:09','2022-08-25 13:27:09'),(84,'Update Cracking','Update Cracking - 1 - 5','success','check',1,5,5,'2022-08-25 13:27:09','2022-08-25 13:27:09'),(85,'Add Sorting Reject','Tambah Sortir Reject - 1 - 1','success','check',1,5,5,'2022-08-25 13:33:37','2022-08-25 13:33:37'),(86,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 13:33:37','2022-08-25 13:33:37'),(87,'Add Sorting Finish','Tambah Sortir Finish - 1 - 1','success','check',1,5,5,'2022-08-25 14:24:34','2022-08-25 14:24:34'),(88,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 14:24:34','2022-08-25 14:24:34'),(89,'Add Sorting Reject','Tambah Sortir Reject - 1 - 1','success','check',1,5,5,'2022-08-25 14:27:45','2022-08-25 14:27:45'),(90,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 14:27:45','2022-08-25 14:27:45'),(91,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 15:02:26','2022-08-25 15:02:26'),(92,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 15:10:17','2022-08-25 15:10:17'),(93,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 15:10:40','2022-08-25 15:10:40'),(94,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 15:11:02','2022-08-25 15:11:02'),(95,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 15:11:11','2022-08-25 15:11:11'),(96,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 15:18:57','2022-08-25 15:18:57'),(97,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 15:19:03','2022-08-25 15:19:03'),(98,'Add Sorting Finish','Tambah Sortir Finish - 1 - 2','success','check',1,5,5,'2022-08-25 15:19:57','2022-08-25 15:19:57'),(99,'Update Cracking','Update Cracking - 1 - 2','success','check',1,5,5,'2022-08-25 15:19:57','2022-08-25 15:19:57'),(100,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 15:20:15','2022-08-25 15:20:15'),(101,'Add Sorting Finish','Tambah Sortir Finish - 1 - 1','success','check',1,5,5,'2022-08-25 15:50:34','2022-08-25 15:50:34'),(102,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 15:50:34','2022-08-25 15:50:34'),(103,'Add Sorting Reject','Tambah Sortir Reject - 1 - 1','success','check',1,5,5,'2022-08-25 15:50:38','2022-08-25 15:50:38'),(104,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 15:50:38','2022-08-25 15:50:38'),(105,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 15:52:35','2022-08-25 15:52:35'),(106,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 15:52:35','2022-08-25 15:52:35'),(107,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 15:54:38','2022-08-25 15:54:38'),(108,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 15:54:38','2022-08-25 15:54:38'),(109,'Add Sorting Reject','Tambah Sortir Reject - 1 - 1','success','check',1,5,5,'2022-08-25 15:57:49','2022-08-25 15:57:49'),(110,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 15:57:49','2022-08-25 15:57:49'),(111,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 15:57:55','2022-08-25 15:57:55'),(112,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 15:57:55','2022-08-25 15:57:55'),(113,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 16:06:21','2022-08-25 16:06:21'),(114,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 16:06:21','2022-08-25 16:06:21'),(115,'Delete Sortir','Delete Sortir','success','plus',1,5,5,'2022-08-25 16:14:28','2022-08-25 16:14:28'),(116,'Delete Sortir','Delete Sortir','success','plus',1,5,5,'2022-08-25 16:14:41','2022-08-25 16:14:41'),(117,'Add Sorting Finish','Tambah Sortir Finish - 1 - 1','success','check',1,5,5,'2022-08-25 16:16:09','2022-08-25 16:16:09'),(118,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 16:16:09','2022-08-25 16:16:09'),(119,'Add Sorting Reject','Tambah Sortir Reject - 1 - 1','success','check',1,5,5,'2022-08-25 16:16:16','2022-08-25 16:16:16'),(120,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 16:16:16','2022-08-25 16:16:16'),(121,'Update Cracking','Update Cracking - 1','success','plus',1,5,5,'2022-08-25 16:16:28','2022-08-25 16:16:28'),(122,'Delete Sortir','Delete Sortir','success','plus',1,5,5,'2022-08-25 16:16:28','2022-08-25 16:16:28'),(123,'Add Sorting Finish','Tambah Sortir Finish - 1 - 1','success','check',1,5,5,'2022-08-25 16:18:21','2022-08-25 16:18:21'),(124,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 16:18:21','2022-08-25 16:18:21'),(125,'Delete Sortir','Delete Sortir','success','plus',1,5,5,'2022-08-25 16:18:42','2022-08-25 16:18:42'),(126,'Update Cracking','Update Cracking - 1','success','plus',1,5,5,'2022-08-25 16:18:54','2022-08-25 16:18:54'),(127,'Delete Sortir','Delete Sortir','success','plus',1,5,5,'2022-08-25 16:18:54','2022-08-25 16:18:54'),(128,'Add Sorting Reject','Tambah Sortir Reject - 1 - 1','success','check',1,5,5,'2022-08-25 16:18:59','2022-08-25 16:18:59'),(129,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 16:18:59','2022-08-25 16:18:59'),(130,'Add Sorting Finish','Tambah Sortir Finish - 1 - 1','success','check',1,5,5,'2022-08-25 16:19:07','2022-08-25 16:19:07'),(131,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 16:19:07','2022-08-25 16:19:07'),(132,'Delete Sortir','Delete Sortir','success','plus',1,5,5,'2022-08-25 16:19:16','2022-08-25 16:19:16'),(133,'Update Cracking','Update Cracking - 1','success','plus',1,5,5,'2022-08-25 16:20:51','2022-08-25 16:20:51'),(134,'Delete Sortir','Delete Sortir','success','plus',1,5,5,'2022-08-25 16:20:51','2022-08-25 16:20:51'),(135,'Add Sorting Finish','Tambah Sortir Finish - 1 - 1','success','check',1,5,5,'2022-08-25 16:20:58','2022-08-25 16:20:58'),(136,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 16:20:58','2022-08-25 16:20:58'),(137,'Add Sorting Reject','Tambah Sortir Reject - 1 - 1','success','check',1,5,5,'2022-08-25 16:21:02','2022-08-25 16:21:02'),(138,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 16:21:02','2022-08-25 16:21:02'),(139,'Delete Sortir','Delete Sortir','success','plus',1,5,5,'2022-08-25 16:21:15','2022-08-25 16:21:15'),(140,'Update Cracking','Update Cracking - 1','success','plus',1,5,5,'2022-08-25 16:21:22','2022-08-25 16:21:22'),(141,'Delete Sortir','Delete Sortir','success','plus',1,5,5,'2022-08-25 16:21:22','2022-08-25 16:21:22'),(142,'Add Sorting Finish','Tambah Sortir Finish - 1 - 1','success','check',1,5,5,'2022-08-25 16:23:04','2022-08-25 16:23:04'),(143,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 16:23:04','2022-08-25 16:23:04'),(144,'Add Sorting Finish','Tambah Sortir Finish - 1 - 2','success','check',1,5,5,'2022-08-25 16:23:08','2022-08-25 16:23:08'),(145,'Update Cracking','Update Cracking - 1 - 2','success','check',1,5,5,'2022-08-25 16:23:08','2022-08-25 16:23:08'),(146,'Add Sorting Finish','Tambah Sortir Finish - 1 - 3','success','check',1,5,5,'2022-08-25 16:23:12','2022-08-25 16:23:12'),(147,'Update Cracking','Update Cracking - 1 - 3','success','check',1,5,5,'2022-08-25 16:23:12','2022-08-25 16:23:12'),(148,'Add Sorting Finish','Tambah Sortir Finish - 1 - 4','success','check',1,5,5,'2022-08-25 16:23:16','2022-08-25 16:23:16'),(149,'Update Cracking','Update Cracking - 1 - 4','success','check',1,5,5,'2022-08-25 16:23:16','2022-08-25 16:23:16'),(150,'Add Sorting Finish','Tambah Sortir Finish - 1 - 5','success','check',1,5,5,'2022-08-25 16:23:20','2022-08-25 16:23:20'),(151,'Update Cracking','Update Cracking - 1 - 5','success','check',1,5,5,'2022-08-25 16:23:20','2022-08-25 16:23:20'),(152,'Add Sorting Reject','Tambah Sortir Reject - 1 - 5','success','check',1,5,5,'2022-08-25 16:23:24','2022-08-25 16:23:24'),(153,'Update Cracking','Update Cracking - 1 - 5','success','check',1,5,5,'2022-08-25 16:23:24','2022-08-25 16:23:24'),(154,'Add Sorting Reject','Tambah Sortir Reject - 1 - 4','success','check',1,5,5,'2022-08-25 16:23:28','2022-08-25 16:23:28'),(155,'Update Cracking','Update Cracking - 1 - 4','success','check',1,5,5,'2022-08-25 16:23:28','2022-08-25 16:23:28'),(156,'Add Sorting Reject','Tambah Sortir Reject - 1 - 3','success','check',1,5,5,'2022-08-25 16:23:32','2022-08-25 16:23:32'),(157,'Update Cracking','Update Cracking - 1 - 3','success','check',1,5,5,'2022-08-25 16:23:32','2022-08-25 16:23:32'),(158,'Add Sorting Reject','Tambah Sortir Reject - 1 - 2','success','check',1,5,5,'2022-08-25 16:23:35','2022-08-25 16:23:35'),(159,'Update Cracking','Update Cracking - 1 - 2','success','check',1,5,5,'2022-08-25 16:23:35','2022-08-25 16:23:35'),(160,'Add Sorting Reject','Tambah Sortir Reject - 1 - 1','success','check',1,5,5,'2022-08-25 16:23:39','2022-08-25 16:23:39'),(161,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 16:23:39','2022-08-25 16:23:39'),(162,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 16:24:50','2022-08-25 16:24:50'),(163,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 16:24:50','2022-08-25 16:24:50'),(164,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 16:24:58','2022-08-25 16:24:58'),(165,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 16:24:58','2022-08-25 16:24:58'),(166,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 16:25:14','2022-08-25 16:25:14'),(167,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 16:25:14','2022-08-25 16:25:14'),(168,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 16:26:26','2022-08-25 16:26:26'),(169,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 16:26:26','2022-08-25 16:26:26'),(170,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 16:26:41','2022-08-25 16:26:41'),(171,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 16:26:41','2022-08-25 16:26:41'),(172,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 16:27:35','2022-08-25 16:27:35'),(173,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 16:27:35','2022-08-25 16:27:35'),(174,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 16:27:47','2022-08-25 16:27:47'),(175,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 16:27:47','2022-08-25 16:27:47'),(176,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 16:28:00','2022-08-25 16:28:00'),(177,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 16:28:00','2022-08-25 16:28:00'),(178,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 16:28:07','2022-08-25 16:28:07'),(179,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 16:28:07','2022-08-25 16:28:07'),(180,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 16:28:13','2022-08-25 16:28:13'),(181,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 16:28:13','2022-08-25 16:28:13'),(182,'Update Detail Label','Update Detail Label - 1hapus-detail','success','plus',1,5,5,'2022-08-25 19:33:07','2022-08-25 19:33:07'),(183,'Update Ultraviolet','Update Ultraviolet - 1 - 1','success','check',1,5,5,'2022-08-25 20:05:36','2022-08-25 20:05:36'),(184,'Update Ultraviolet','Update Ultraviolet - 1 - 1','success','check',1,5,5,'2022-08-25 20:05:53','2022-08-25 20:05:53'),(185,'Update Ultraviolet','Update Ultraviolet - Z.CLS.KDK.1/250822/BI.1/1','success','check',1,5,5,'2022-08-25 20:05:53','2022-08-25 20:05:53'),(186,'Update Ultraviolet','Update Ultraviolet - 1 - 1','success','check',1,5,5,'2022-08-25 20:07:20','2022-08-25 20:07:20'),(187,'Update Ultraviolet','Update Ultraviolet - Z.CLS.KDK.1/250822/BI.1/1','success','check',1,5,5,'2022-08-25 20:07:20','2022-08-25 20:07:20'),(188,'Update Ultraviolet','Update Ultraviolet - 1 - 5','success','check',1,5,5,'2022-08-25 20:07:41','2022-08-25 20:07:41'),(189,'Update Ultraviolet','Update Ultraviolet - Z.CLS.KDK.1/250822/BI.1/5','success','check',1,5,5,'2022-08-25 20:07:41','2022-08-25 20:07:41'),(190,'Update Ultraviolet','Update Ultraviolet - 1 - 1','success','check',1,5,5,'2022-08-25 20:09:19','2022-08-25 20:09:19'),(191,'Update Ultraviolet','Update Ultraviolet - 1 - 1','success','check',1,5,5,'2022-08-25 20:09:27','2022-08-25 20:09:27'),(192,'Update Ultraviolet','Update Ultraviolet - 1 - 1','success','check',1,5,5,'2022-08-25 20:09:28','2022-08-25 20:09:28'),(193,'Update Ultraviolet','Update Ultraviolet - Y.CLS.KDK.1/250822/BI.1/1','success','check',1,5,5,'2022-08-25 20:09:28','2022-08-25 20:09:28'),(194,'Update Ultraviolet','Update Ultraviolet - 1 - 5','success','check',1,5,5,'2022-08-25 20:09:35','2022-08-25 20:09:35'),(195,'Update Ultraviolet','Update Ultraviolet - Z.CLS.KDK.1/250822/BI.1/5','success','check',1,5,5,'2022-08-25 20:09:35','2022-08-25 20:09:35'),(196,'Print Reject Ultraviolet','Print Reject Ultraviolet - 25','success','plus',1,5,5,'2022-08-25 20:09:57','2022-08-25 20:09:57'),(197,'Print Reject Ultraviolet','Print Reject Ultraviolet - 25-4-3-2-1','success','plus',1,5,5,'2022-08-25 20:10:14','2022-08-25 20:10:14'),(198,'Print Reject Ultraviolet','Print Reject Ultraviolet - 25-4-3-2-1','success','plus',1,5,5,'2022-08-25 20:10:15','2022-08-25 20:10:15'),(199,'Print Reject Ultraviolet','Print Reject Ultraviolet - 25-4-3-2-1','success','plus',1,5,5,'2022-08-25 20:10:17','2022-08-25 20:10:17'),(200,'Update Ultraviolet','Update Ultraviolet - 1 - 2','success','check',1,5,5,'2022-08-25 20:11:00','2022-08-25 20:11:00'),(201,'Update Ultraviolet','Update Ultraviolet - Y.CLS.KDK.1/250822/BI.1/2','success','check',1,5,5,'2022-08-25 20:11:00','2022-08-25 20:11:00'),(202,'Update Ultraviolet','Update Ultraviolet - 1 - 4','success','check',1,5,5,'2022-08-25 20:11:22','2022-08-25 20:11:22'),(203,'Update Ultraviolet','Update Ultraviolet - Y.CLS.KDK.1/250822/BI.1/4','success','check',1,5,5,'2022-08-25 20:11:22','2022-08-25 20:11:22'),(204,'Update Ultraviolet','Update Ultraviolet - 1 - 3','success','check',1,5,5,'2022-08-25 20:11:40','2022-08-25 20:11:40'),(205,'Update Ultraviolet','Update Ultraviolet - Y.CLS.KDK.1/250822/BI.1/3','success','check',1,5,5,'2022-08-25 20:11:40','2022-08-25 20:11:40'),(206,'Update Ultraviolet','Update Ultraviolet - 1 - 5','success','check',1,5,5,'2022-08-25 20:11:52','2022-08-25 20:11:52'),(207,'Update Ultraviolet','Update Ultraviolet - Y.CLS.KDK.1/250822/BI.1/5','success','check',1,5,5,'2022-08-25 20:11:52','2022-08-25 20:11:52'),(208,'Print Finish Ultraviolet','Print Finish Ultraviolet - 21-2-3-4-5','success','plus',1,5,5,'2022-08-25 20:12:07','2022-08-25 20:12:07'),(209,'Print Finish Ultraviolet','Print Finish Ultraviolet - 21-2','success','plus',1,5,5,'2022-08-25 20:16:20','2022-08-25 20:16:20'),(210,'Add Label','Tambah Label Berhasil - X.CLS.KDK.2','success','check',1,5,5,'2022-08-25 20:20:17','2022-08-25 20:20:17'),(211,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/1','success','plus',1,5,5,'2022-08-25 20:20:25','2022-08-25 20:20:25'),(212,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-25 20:20:30','2022-08-25 20:20:30'),(213,'Print Detail Label','Print Detail Label - 21','success','plus',1,5,5,'2022-08-25 20:20:32','2022-08-25 20:20:32'),(214,'Update Sortir','Update Sortir - 5','success','plus',1,5,5,'2022-08-25 20:33:22','2022-08-25 20:33:22'),(215,'Delete Ultraviolet','Delete Ultraviolet','success','plus',1,5,5,'2022-08-25 20:33:22','2022-08-25 20:33:22'),(216,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 20:33:35','2022-08-25 20:33:35'),(217,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 20:33:35','2022-08-25 20:33:35'),(218,'Update Sortir','Update Sortir - 5','success','plus',1,5,5,'2022-08-25 20:34:52','2022-08-25 20:34:52'),(219,'Delete Ultraviolet','Delete Ultraviolet','success','plus',1,5,5,'2022-08-25 20:34:52','2022-08-25 20:34:52'),(220,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 20:35:26','2022-08-25 20:35:26'),(221,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 20:35:26','2022-08-25 20:35:26'),(222,'Update Ultraviolet','Update Ultraviolet - 1 - 5','success','check',1,5,5,'2022-08-25 20:36:03','2022-08-25 20:36:03'),(223,'Update Ultraviolet','Update Ultraviolet - Y.CLS.KDK.1/250822/BI.1/5','success','check',1,5,5,'2022-08-25 20:36:03','2022-08-25 20:36:03'),(224,'Print Finish Ultraviolet','Print Finish Ultraviolet - 21-1-2-3-4-5','success','plus',1,5,5,'2022-08-25 20:36:08','2022-08-25 20:36:08'),(225,'Update Detail Label','Update Detail Label - 2hapus-detail','success','plus',1,5,5,'2022-08-26 01:49:35','2022-08-26 01:49:35'),(226,'Delete Detail Label','Delete Detail Label - 2','success','plus',1,5,5,'2022-08-26 02:05:30','2022-08-26 02:05:30'),(227,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/1','success','plus',1,5,5,'2022-08-26 02:07:13','2022-08-26 02:07:13'),(228,'Delete Detail Label','Delete Detail Label - 2','success','plus',1,5,5,'2022-08-26 02:07:18','2022-08-26 02:07:18'),(229,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/1','success','plus',1,5,5,'2022-08-26 02:07:34','2022-08-26 02:07:34'),(230,'Update Detail Label','Update Detail Label - 21','success','plus',1,5,5,'2022-08-26 02:07:37','2022-08-26 02:07:37'),(231,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/6','success','plus',1,5,5,'2022-08-27 05:07:13','2022-08-27 05:07:13'),(232,'Delete Detail Label','Delete Detail Label - 2','success','plus',1,5,5,'2022-08-27 05:28:45','2022-08-27 05:28:45'),(233,'Delete Detail Label','Delete Detail Label - 2','success','plus',1,5,5,'2022-08-27 05:28:52','2022-08-27 05:28:52'),(234,'Delete Detail Label','Delete Detail Label - 2','success','plus',1,5,5,'2022-08-27 05:30:03','2022-08-27 05:30:03'),(235,'Delete Detail Label','Delete Detail Label - 2','success','plus',1,5,5,'2022-08-27 05:30:45','2022-08-27 05:30:45'),(236,'Add Sack Weight','Tambah Berat Sak - 0.5 Kg','success','plus',1,5,5,'2022-08-27 05:32:18','2022-08-27 05:32:18'),(237,'Delete Detail Label','Delete Detail Label - 2','success','plus',1,5,5,'2022-08-27 05:32:24','2022-08-27 05:32:24'),(238,'Delete Detail Label','Delete Detail Label - 2','success','plus',1,5,5,'2022-08-27 05:32:38','2022-08-27 05:32:38'),(239,'Delete Detail Label','Delete Detail Label - 2','success','plus',1,5,5,'2022-08-27 05:39:38','2022-08-27 05:39:38'),(240,'Delete Detail Label','Delete Detail Label - 2','success','plus',1,5,5,'2022-08-27 05:39:46','2022-08-27 05:39:46'),(241,'Add Sack Weight','Tambah Berat Sak - 0.2 Kg','success','plus',1,5,5,'2022-08-27 05:39:54','2022-08-27 05:39:54'),(242,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/1','success','plus',1,5,5,'2022-08-27 05:40:06','2022-08-27 05:40:06'),(243,'Delete Detail Label','Delete Detail Label - 2','success','plus',1,5,5,'2022-08-27 05:40:22','2022-08-27 05:40:22'),(244,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/1','success','plus',1,5,5,'2022-08-27 05:40:40','2022-08-27 05:40:40'),(245,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-27 05:40:48','2022-08-27 05:40:48'),(246,'Print Detail Label','Print Detail Label - 21','success','plus',1,5,5,'2022-08-27 05:40:49','2022-08-27 05:40:49'),(247,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/2','success','plus',1,5,5,'2022-08-27 05:41:13','2022-08-27 05:41:13'),(248,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-27 05:44:07','2022-08-27 05:44:07'),(249,'Print Detail Label','Print Detail Label - 22','success','plus',1,5,5,'2022-08-27 05:44:10','2022-08-27 05:44:10'),(250,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/3','success','plus',1,5,5,'2022-08-27 05:44:14','2022-08-27 05:44:14'),(251,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-27 05:44:22','2022-08-27 05:44:22'),(252,'Print Detail Label','Print Detail Label - 23','success','plus',1,5,5,'2022-08-27 05:44:23','2022-08-27 05:44:23'),(253,'Update Detail Label','Update Detail Label - 23','success','plus',1,5,5,'2022-08-27 05:44:45','2022-08-27 05:44:45'),(254,'Update Detail Label','Update Detail Label - 22','success','plus',1,5,5,'2022-08-27 05:44:47','2022-08-27 05:44:47'),(255,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/2','success','plus',1,5,5,'2022-08-27 05:44:55','2022-08-27 05:44:55'),(256,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-27 05:45:04','2022-08-27 05:45:04'),(257,'Print Detail Label','Print Detail Label - 22','success','plus',1,5,5,'2022-08-27 05:45:05','2022-08-27 05:45:05'),(258,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/3','success','plus',1,5,5,'2022-08-27 05:50:00','2022-08-27 05:50:00'),(259,'Update Detail Label','Update Detail Label - 22','success','plus',1,5,5,'2022-08-27 05:50:02','2022-08-27 05:50:02'),(260,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-27 05:50:09','2022-08-27 05:50:09'),(261,'Print Detail Label','Print Detail Label - 23','success','plus',1,5,5,'2022-08-27 05:50:10','2022-08-27 05:50:10'),(262,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/4','success','plus',1,5,5,'2022-08-27 06:04:24','2022-08-27 06:04:24'),(263,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-27 06:04:30','2022-08-27 06:04:30'),(264,'Print Detail Label','Print Detail Label - 24','success','plus',1,5,5,'2022-08-27 06:04:31','2022-08-27 06:04:31'),(265,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/5','success','plus',1,5,5,'2022-08-27 06:04:59','2022-08-27 06:04:59'),(266,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-27 06:05:07','2022-08-27 06:05:07'),(267,'Print Detail Label','Print Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:05:08','2022-08-27 06:05:08'),(268,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/6','success','plus',1,5,5,'2022-08-27 06:05:12','2022-08-27 06:05:12'),(269,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-27 06:05:19','2022-08-27 06:05:19'),(270,'Print Detail Label','Print Detail Label - 26','success','plus',1,5,5,'2022-08-27 06:05:20','2022-08-27 06:05:20'),(271,'Update Detail Label','Update Detail Label - 26','success','plus',1,5,5,'2022-08-27 06:06:06','2022-08-27 06:06:06'),(272,'Update Detail Label','Update Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:06:08','2022-08-27 06:06:08'),(273,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/5','success','plus',1,5,5,'2022-08-27 06:06:14','2022-08-27 06:06:14'),(274,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-27 06:06:18','2022-08-27 06:06:18'),(275,'Print Detail Label','Print Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:06:20','2022-08-27 06:06:20'),(276,'Update Detail Label','Update Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:08:11','2022-08-27 06:08:11'),(277,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/5','success','plus',1,5,5,'2022-08-27 06:10:01','2022-08-27 06:10:01'),(278,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-27 06:10:06','2022-08-27 06:10:06'),(279,'Print Detail Label','Print Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:10:08','2022-08-27 06:10:08'),(280,'Update Detail Label','Update Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:10:29','2022-08-27 06:10:29'),(281,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/5','success','plus',1,5,5,'2022-08-27 06:10:46','2022-08-27 06:10:46'),(282,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-27 06:10:50','2022-08-27 06:10:50'),(283,'Print Detail Label','Print Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:10:52','2022-08-27 06:10:52'),(284,'Update Detail Label','Update Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:10:56','2022-08-27 06:10:56'),(285,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/5','success','plus',1,5,5,'2022-08-27 06:11:27','2022-08-27 06:11:27'),(286,'Update Detail Label','Update Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:11:30','2022-08-27 06:11:30'),(287,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/5','success','plus',1,5,5,'2022-08-27 06:11:34','2022-08-27 06:11:34'),(288,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-27 06:11:37','2022-08-27 06:11:37'),(289,'Print Detail Label','Print Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:11:38','2022-08-27 06:11:38'),(290,'Update Detail Label','Update Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:11:40','2022-08-27 06:11:40'),(291,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/5','success','plus',1,5,5,'2022-08-27 06:13:10','2022-08-27 06:13:10'),(292,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-27 06:13:14','2022-08-27 06:13:14'),(293,'Print Detail Label','Print Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:13:16','2022-08-27 06:13:16'),(294,'Update Detail Label','Update Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:13:20','2022-08-27 06:13:20'),(295,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/5','success','plus',1,5,5,'2022-08-27 06:15:24','2022-08-27 06:15:24'),(296,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-27 06:15:28','2022-08-27 06:15:28'),(297,'Print Detail Label','Print Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:15:30','2022-08-27 06:15:30'),(298,'Update Detail Label','Update Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:15:35','2022-08-27 06:15:35'),(299,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/5','success','plus',1,5,5,'2022-08-27 06:15:38','2022-08-27 06:15:38'),(300,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-27 06:15:42','2022-08-27 06:15:42'),(301,'Print Detail Label','Print Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:15:44','2022-08-27 06:15:44'),(302,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/6','success','plus',1,5,5,'2022-08-27 06:15:46','2022-08-27 06:15:46'),(303,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-27 06:15:49','2022-08-27 06:15:49'),(304,'Print Detail Label','Print Detail Label - 26','success','plus',1,5,5,'2022-08-27 06:15:50','2022-08-27 06:15:50'),(305,'Update Detail Label','Update Detail Label - 26','success','plus',1,5,5,'2022-08-27 06:17:03','2022-08-27 06:17:03'),(306,'Update Detail Label','Update Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:17:06','2022-08-27 06:17:06'),(307,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/5','success','plus',1,5,5,'2022-08-27 06:18:39','2022-08-27 06:18:39'),(308,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-27 06:18:48','2022-08-27 06:18:48'),(309,'Print Detail Label','Print Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:18:49','2022-08-27 06:18:49'),(310,'Update Detail Label','Update Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:19:42','2022-08-27 06:19:42'),(311,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/5','success','plus',1,5,5,'2022-08-27 06:20:01','2022-08-27 06:20:01'),(312,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-27 06:20:12','2022-08-27 06:20:12'),(313,'Print Detail Label','Print Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:20:14','2022-08-27 06:20:14'),(314,'Update Detail Label','Update Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:21:21','2022-08-27 06:21:21'),(315,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/5','success','plus',1,5,5,'2022-08-27 06:21:52','2022-08-27 06:21:52'),(316,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-27 06:21:56','2022-08-27 06:21:56'),(317,'Print Detail Label','Print Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:21:58','2022-08-27 06:21:58'),(318,'Update Detail Label','Update Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:22:33','2022-08-27 06:22:33'),(319,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/5','success','plus',1,5,5,'2022-08-27 06:23:13','2022-08-27 06:23:13'),(320,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-27 06:23:18','2022-08-27 06:23:18'),(321,'Print Detail Label','Print Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:23:20','2022-08-27 06:23:20'),(322,'Update Detail Label','Update Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:23:23','2022-08-27 06:23:23'),(323,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/5','success','plus',1,5,5,'2022-08-27 06:23:27','2022-08-27 06:23:27'),(324,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-27 06:23:32','2022-08-27 06:23:32'),(325,'Print Detail Label','Print Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:23:34','2022-08-27 06:23:34'),(326,'Update Detail Label','Update Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:24:40','2022-08-27 06:24:40'),(327,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/5','success','plus',1,5,5,'2022-08-27 06:24:43','2022-08-27 06:24:43'),(328,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-27 06:24:47','2022-08-27 06:24:47'),(329,'Print Detail Label','Print Detail Label - 25','success','plus',1,5,5,'2022-08-27 06:24:49','2022-08-27 06:24:49'),(330,'Print Detail Label','Print Detail Label - 21-3-4-5','success','plus',1,5,5,'2022-08-27 06:26:50','2022-08-27 06:26:50'),(331,'Delete Detail Label','Delete Detail Label - 2','success','plus',1,5,5,'2022-08-27 06:30:37','2022-08-27 06:30:37'),(332,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.2/1','success','plus',1,5,5,'2022-08-27 06:30:48','2022-08-27 06:30:48'),(333,'Delete Detail Label','Delete Detail Label - 2','success','plus',1,5,5,'2022-08-27 06:30:55','2022-08-27 06:30:55'),(334,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/7','success','plus',1,5,5,'2022-08-27 07:39:59','2022-08-27 07:39:59'),(335,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/8','success','plus',1,5,5,'2022-08-27 07:40:03','2022-08-27 07:40:03'),(336,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/9','success','plus',1,5,5,'2022-08-27 07:40:08','2022-08-27 07:40:08'),(337,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/10','success','plus',1,5,5,'2022-08-27 07:40:11','2022-08-27 07:40:11'),(338,'Update Transfer Production','Edit Transfer Produksi Berhasil','success','plus',1,5,5,'2022-08-27 07:40:50','2022-08-27 07:40:50'),(339,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/11','success','plus',1,5,5,'2022-08-27 07:41:23','2022-08-27 07:41:23'),(340,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-27 07:41:34','2022-08-27 07:41:34'),(341,'Print Detail Label','Print Detail Label - 16','success','plus',1,5,5,'2022-08-27 07:41:35','2022-08-27 07:41:35'),(342,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-27 07:41:39','2022-08-27 07:41:39'),(343,'Print Detail Label','Print Detail Label - 17','success','plus',1,5,5,'2022-08-27 07:41:40','2022-08-27 07:41:40'),(344,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-27 07:41:44','2022-08-27 07:41:44'),(345,'Print Detail Label','Print Detail Label - 18','success','plus',1,5,5,'2022-08-27 07:41:46','2022-08-27 07:41:46'),(346,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-27 07:41:51','2022-08-27 07:41:51'),(347,'Print Detail Label','Print Detail Label - 19','success','plus',1,5,5,'2022-08-27 07:41:52','2022-08-27 07:41:52'),(348,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-27 07:41:55','2022-08-27 07:41:55'),(349,'Print Detail Label','Print Detail Label - 110','success','plus',1,5,5,'2022-08-27 07:41:57','2022-08-27 07:41:57'),(350,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-27 07:42:00','2022-08-27 07:42:00'),(351,'Print Detail Label','Print Detail Label - 111','success','plus',1,5,5,'2022-08-27 07:42:02','2022-08-27 07:42:02'),(352,'Add Transfer Production','Tambah Transfer Produksi - 1 - 6','success','check',1,5,5,'2022-08-27 07:42:28','2022-08-27 07:42:28'),(353,'Update Label Detail','Update Label Detail - 1 - 6','success','check',1,5,5,'2022-08-27 07:42:28','2022-08-27 07:42:28'),(354,'Add Transfer Production','Tambah Transfer Produksi - 1 - 7','success','check',1,5,5,'2022-08-27 07:42:38','2022-08-27 07:42:38'),(355,'Update Label Detail','Update Label Detail - 1 - 7','success','check',1,5,5,'2022-08-27 07:42:38','2022-08-27 07:42:38'),(356,'Add Transfer Production','Tambah Transfer Produksi - 1 - 8','success','check',1,5,5,'2022-08-27 07:42:45','2022-08-27 07:42:45'),(357,'Update Label Detail','Update Label Detail - 1 - 8','success','check',1,5,5,'2022-08-27 07:42:45','2022-08-27 07:42:45'),(358,'Add Transfer Production','Tambah Transfer Produksi - 1 - 9','success','check',1,5,5,'2022-08-27 07:42:52','2022-08-27 07:42:52'),(359,'Update Label Detail','Update Label Detail - 1 - 9','success','check',1,5,5,'2022-08-27 07:42:52','2022-08-27 07:42:52'),(360,'Add Transfer Production','Tambah Transfer Produksi - 1 - 10','success','check',1,5,5,'2022-08-27 07:42:59','2022-08-27 07:42:59'),(361,'Update Label Detail','Update Label Detail - 1 - 10','success','check',1,5,5,'2022-08-27 07:42:59','2022-08-27 07:42:59'),(362,'Delete Transfer Production','Hapus Transfer Produksi - 1 - 10','success','check',1,5,5,'2022-08-27 07:49:20','2022-08-27 07:49:20'),(363,'Update Label Detail','Update Label Detail - 1 - 1','success','check',1,5,5,'2022-08-27 07:49:20','2022-08-27 07:49:20'),(364,'Add Transfer Production','Tambah Transfer Produksi - 1 - 10','success','check',1,5,5,'2022-08-27 07:49:51','2022-08-27 07:49:51'),(365,'Update Label Detail','Update Label Detail - 1 - 10','success','check',1,5,5,'2022-08-27 07:49:51','2022-08-27 07:49:51'),(366,'Add Transfer Production','Tambah Transfer Produksi - 1 - 11','success','check',1,5,5,'2022-08-27 07:50:23','2022-08-27 07:50:23'),(367,'Update Label Detail','Update Label Detail - 1 - 11','success','check',1,5,5,'2022-08-27 07:50:23','2022-08-27 07:50:23'),(368,'Delete Transfer Production','Hapus Transfer Produksi - 1 - 10','success','check',1,5,5,'2022-08-27 08:23:16','2022-08-27 08:23:16'),(369,'Update Label Detail','Update Label Detail - 1 - 1','success','check',1,5,5,'2022-08-27 08:23:16','2022-08-27 08:23:16'),(370,'Print Finish Ultraviolet','Print Finish Ultraviolet - 21-2-3-4-5','success','plus',1,5,5,'2022-08-27 10:46:40','2022-08-27 10:46:40'),(371,'Add Share Line','Tambah Share Line','success','check',1,5,5,'2022-08-27 12:31:29','2022-08-27 12:31:29'),(372,'Add Share Line','Tambah Share Line','success','check',1,5,5,'2022-08-27 13:21:47','2022-08-27 13:21:47'),(373,'Add Share Line','Tambah Share Line','success','check',1,5,5,'2022-08-27 13:21:52','2022-08-27 13:21:52'),(374,'Add Share Line','Tambah Share Line','success','check',1,5,5,'2022-08-27 13:21:53','2022-08-27 13:21:53'),(375,'Add Share Line','Tambah Share Line','success','check',1,5,5,'2022-08-27 13:21:54','2022-08-27 13:21:54'),(376,'Add Share Line','Tambah Share Line','success','check',1,5,5,'2022-08-27 13:21:55','2022-08-27 13:21:55'),(377,'Add Share Line','Tambah Share Line','success','check',1,5,5,'2022-08-27 13:21:56','2022-08-27 13:21:56'),(378,'Add Share Line','Tambah Share Line','success','check',1,5,5,'2022-08-27 13:21:58','2022-08-27 13:21:58'),(379,'Add Share Line','Tambah Share Line','success','check',1,5,5,'2022-08-27 13:24:30','2022-08-27 13:24:30'),(380,'Add Share Line','Tambah Share Line','success','check',1,5,5,'2022-08-27 13:26:08','2022-08-27 13:26:08'),(381,'Add Share Line','Tambah Share Line','success','check',1,5,5,'2022-08-27 13:26:10','2022-08-27 13:26:10'),(382,'Add Share Line','Tambah Share Line','success','check',1,5,5,'2022-08-27 13:27:57','2022-08-27 13:27:57'),(383,'Add Share Line','Tambah Share Line','success','check',1,5,5,'2022-08-27 13:28:40','2022-08-27 13:28:40'),(384,'Add Share Line','Tambah Share Line','success','check',1,5,5,'2022-08-27 13:29:29','2022-08-27 13:29:29'),(385,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:05','2022-08-27 13:32:05'),(386,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:06','2022-08-27 13:32:06'),(387,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:07','2022-08-27 13:32:07'),(388,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:08','2022-08-27 13:32:08'),(389,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:09','2022-08-27 13:32:09'),(390,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:10','2022-08-27 13:32:10'),(391,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:12','2022-08-27 13:32:12'),(392,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:13','2022-08-27 13:32:13'),(393,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:14','2022-08-27 13:32:14'),(394,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:16','2022-08-27 13:32:16'),(395,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:17','2022-08-27 13:32:17'),(396,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:17','2022-08-27 13:32:17'),(397,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:19','2022-08-27 13:32:19'),(398,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:20','2022-08-27 13:32:20'),(399,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:21','2022-08-27 13:32:21'),(400,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:22','2022-08-27 13:32:22'),(401,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:22','2022-08-27 13:32:22'),(402,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:23','2022-08-27 13:32:23'),(403,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:24','2022-08-27 13:32:24'),(404,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:24','2022-08-27 13:32:24'),(405,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:25','2022-08-27 13:32:25'),(406,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:26','2022-08-27 13:32:26'),(407,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:27','2022-08-27 13:32:27'),(408,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:28','2022-08-27 13:32:28'),(409,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:29','2022-08-27 13:32:29'),(410,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:30','2022-08-27 13:32:30'),(411,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:30','2022-08-27 13:32:30'),(412,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:31','2022-08-27 13:32:31'),(413,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:32','2022-08-27 13:32:32'),(414,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:33','2022-08-27 13:32:33'),(415,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:35','2022-08-27 13:32:35'),(416,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:35','2022-08-27 13:32:35'),(417,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:35','2022-08-27 13:32:35'),(418,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:32:36','2022-08-27 13:32:36'),(419,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:33:09','2022-08-27 13:33:09'),(420,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:33:34','2022-08-27 13:33:34'),(421,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:35:21','2022-08-27 13:35:21'),(422,'Add Share Line','Tambah Share Line','success','check',1,5,5,'2022-08-27 13:36:40','2022-08-27 13:36:40'),(423,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:36:54','2022-08-27 13:36:54'),(424,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:37:27','2022-08-27 13:37:27'),(425,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:42:26','2022-08-27 13:42:26'),(426,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:42:34','2022-08-27 13:42:34'),(427,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:42:34','2022-08-27 13:42:34'),(428,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:42:43','2022-08-27 13:42:43'),(429,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:42:43','2022-08-27 13:42:43'),(430,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:42:43','2022-08-27 13:42:43'),(431,'Delete Share Line','Hapus Share Line Berhasil - Line B','success','plus',1,5,5,'2022-08-27 13:42:53','2022-08-27 13:42:53'),(432,'Delete Share Line','Hapus Share Line Berhasil - Line B','success','plus',1,5,5,'2022-08-27 13:42:58','2022-08-27 13:42:58'),(433,'Add Share Line','Tambah Share Line','success','check',1,5,5,'2022-08-27 13:43:38','2022-08-27 13:43:38'),(434,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:43:56','2022-08-27 13:43:56'),(435,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:43:56','2022-08-27 13:43:56'),(436,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:43:56','2022-08-27 13:43:56'),(437,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:43:56','2022-08-27 13:43:56'),(438,'Update Share Line','Update Share Line','success','check',1,5,5,'2022-08-27 13:43:57','2022-08-27 13:43:57');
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
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `label_details`
--

LOCK TABLES `label_details` WRITE;
/*!40000 ALTER TABLE `label_details` DISABLE KEYS */;
INSERT INTO `label_details` VALUES (2,1,1,20.00,0.20,19.80,'X.CLS.KDK.1/1','XCLSKDK11',1,5,5,'2022-08-25 06:06:12','2022-08-25 06:18:45'),(3,1,2,30.00,0.20,29.80,'X.CLS.KDK.1/2','XCLSKDK12',1,5,5,'2022-08-25 06:16:23','2022-08-25 06:18:53'),(4,1,3,20.00,0.20,19.80,'X.CLS.KDK.1/3','XCLSKDK13',1,5,5,'2022-08-25 06:16:32','2022-08-25 06:18:59'),(5,1,4,40.00,0.20,39.80,'X.CLS.KDK.1/4','XCLSKDK14',1,5,5,'2022-08-25 06:16:40','2022-08-25 06:19:04'),(6,1,5,50.00,0.20,49.80,'X.CLS.KDK.1/5','XCLSKDK15',1,5,5,'2022-08-25 06:16:51','2022-08-25 06:19:10'),(10,1,6,25.00,0.20,24.80,'X.CLS.KDK.1/6','XCLSKDK16',1,5,5,'2022-08-27 05:07:13','2022-08-27 07:42:28'),(36,1,7,16.00,0.20,15.80,'X.CLS.KDK.1/7','XCLSKDK17',1,5,5,'2022-08-27 07:39:59','2022-08-27 07:42:38'),(37,1,8,17.00,0.20,16.80,'X.CLS.KDK.1/8','XCLSKDK18',1,5,5,'2022-08-27 07:40:03','2022-08-27 07:42:45'),(38,1,9,19.00,0.20,18.80,'X.CLS.KDK.1/9','XCLSKDK19',1,5,5,'2022-08-27 07:40:08','2022-08-27 07:42:52'),(39,1,10,20.00,0.20,19.80,'X.CLS.KDK.1/10','XCLSKDK110',0,5,5,'2022-08-27 07:40:11','2022-08-27 08:23:16'),(40,1,11,11.00,0.20,10.80,'X.CLS.KDK.1/11','XCLSKDK111',1,5,5,'2022-08-27 07:41:23','2022-08-27 07:50:23');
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `labels`
--

LOCK TABLES `labels` WRITE;
/*!40000 ALTER TABLE `labels` DISABLE KEYS */;
INSERT INTO `labels` VALUES (1,'X.CLS.KDK.1','XCLSKDK1',100,'1',1,1,1,5,5,'2022-08-25 06:05:15','2022-08-25 06:05:15'),(2,'X.CLS.KDK.2','XCLSKDK2',50,'2',1,1,1,5,5,'2022-08-25 20:20:17','2022-08-25 20:20:17');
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
INSERT INTO `menu_accesses` VALUES (1,'Supervisor','SUP','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2022-08-25 05:59:16','2022-08-25 05:59:16'),(2,'Super Admin','SA','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2022-08-25 05:59:16','2022-08-25 05:59:16'),(3,'Finance','FIN','Kedatangan Bahan Baku',1,1,1,'2022-08-25 05:59:16','2022-08-25 05:59:16');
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
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `production_details`
--

LOCK TABLES `production_details` WRITE;
/*!40000 ALTER TABLE `production_details` DISABLE KEYS */;
INSERT INTO `production_details` VALUES (1,1,1,1,18.00,0.20,19.80,17.80,2.00,1,5,5,'2022-08-25 06:18:45','2022-08-25 06:19:16'),(2,1,1,2,27.00,0.20,29.80,26.80,3.00,1,5,5,'2022-08-25 06:18:53','2022-08-25 06:19:29'),(3,1,1,3,19.00,0.20,19.80,18.80,1.00,1,5,5,'2022-08-25 06:18:59','2022-08-25 06:19:40'),(4,1,1,4,31.00,0.20,39.80,30.80,9.00,1,5,5,'2022-08-25 06:19:04','2022-08-25 06:19:53'),(5,1,1,5,40.00,0.20,49.80,39.80,10.00,1,5,5,'2022-08-25 06:19:10','2022-08-25 06:20:02'),(6,1,1,6,0.00,0.20,24.80,0.00,0.00,0,5,5,'2022-08-27 07:42:28','2022-08-27 07:42:28'),(7,1,1,7,0.00,0.20,15.80,0.00,0.00,0,5,5,'2022-08-27 07:42:38','2022-08-27 07:42:38'),(8,1,1,8,0.00,0.20,16.80,0.00,0.00,0,5,5,'2022-08-27 07:42:45','2022-08-27 07:42:45'),(9,1,1,9,0.00,0.20,18.80,0.00,0.00,0,5,5,'2022-08-27 07:42:52','2022-08-27 07:42:52'),(12,1,1,11,0.00,0.20,10.80,0.00,0.00,0,5,5,'2022-08-27 07:50:23','2022-08-27 07:50:23');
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
INSERT INTO `productions` VALUES (1,'2022-08-27',1,1,11,1,5,5,'2022-08-27 07:40:50','2022-08-27 07:50:00');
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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `raw_materials`
--

LOCK TABLES `raw_materials` WRITE;
/*!40000 ALTER TABLE `raw_materials` DISABLE KEYS */;
INSERT INTO `raw_materials` VALUES (1,1,'CLS','Cloves Stemps',1,5,5,'2022-08-25 06:04:47','2022-08-25 06:04:47');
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sack_weights`
--

LOCK TABLES `sack_weights` WRITE;
/*!40000 ALTER TABLE `sack_weights` DISABLE KEYS */;
INSERT INTO `sack_weights` VALUES (1,0.20,1,5,5,'2022-08-25 06:04:55','2022-08-25 06:04:55'),(2,0.50,1,5,5,'2022-08-27 05:32:18','2022-08-27 05:32:18'),(3,0.20,1,5,5,'2022-08-27 05:39:54','2022-08-27 05:39:54');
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `share_lines`
--

LOCK TABLES `share_lines` WRITE;
/*!40000 ALTER TABLE `share_lines` DISABLE KEYS */;
INSERT INTO `share_lines` VALUES (2,1,1,'A',3,'1,3',3,1,1,5,5,'2022-08-25 06:24:39','2022-08-27 13:43:57'),(5,1,1,'A',3,'1,3',3,1,1,5,5,'2022-08-27 13:43:38','2022-08-27 13:43:56');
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
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sortings`
--

LOCK TABLES `sortings` WRITE;
/*!40000 ALTER TABLE `sortings` DISABLE KEYS */;
INSERT INTO `sortings` VALUES (27,1,1,2,1,12.00,1.00,11.00,4.80,1,1,5,5,'2022-08-25 16:23:04','2022-08-25 16:28:13'),(28,1,1,2,2,19.00,1.00,18.00,3.80,1,1,5,5,'2022-08-25 16:23:08','2022-08-25 16:28:07'),(29,1,1,2,3,13.00,1.00,12.00,2.80,1,1,5,5,'2022-08-25 16:23:12','2022-08-25 16:28:00'),(30,1,1,2,4,24.00,1.00,23.00,3.80,1,1,5,5,'2022-08-25 16:23:16','2022-08-25 16:27:47'),(31,1,1,2,5,27.00,1.00,26.00,3.80,1,1,5,5,'2022-08-25 16:23:20','2022-08-25 20:35:26'),(32,1,1,2,5,6.00,1.00,5.00,3.80,0,1,5,5,'2022-08-25 16:23:24','2022-08-25 20:35:26'),(33,1,1,2,4,4.00,1.00,3.00,3.80,0,1,5,5,'2022-08-25 16:23:28','2022-08-25 16:27:47'),(34,1,1,2,3,5.00,1.00,4.00,2.80,0,1,5,5,'2022-08-25 16:23:32','2022-08-25 16:28:00'),(35,1,1,2,2,4.00,1.00,3.00,3.80,0,1,5,5,'2022-08-25 16:23:35','2022-08-25 16:28:07'),(36,1,1,2,1,2.00,1.00,1.00,4.80,0,1,5,5,'2022-08-25 16:23:39','2022-08-25 16:28:13');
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
INSERT INTO `suppliers` VALUES (1,'Kadek','KDK',1,1,5,5,'2022-08-25 06:05:05','2022-08-25 06:05:05');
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
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ultraviolets`
--

LOCK TABLES `ultraviolets` WRITE;
/*!40000 ALTER TABLE `ultraviolets` DISABLE KEYS */;
INSERT INTO `ultraviolets` VALUES (5,1,1,2,1,11.00,10.00,1.00,9.00,0.00,1,'Y.CLS.KDK.1/250822/BI.1/1','YCLSKDK1250822BI11',0,5,5,'2022-08-25 16:24:50','2022-08-25 20:09:28'),(6,1,1,2,2,18.00,5.00,1.00,4.00,0.00,1,'Y.CLS.KDK.1/250822/BI.1/2','YCLSKDK1250822BI12',0,5,5,'2022-08-25 16:24:58','2022-08-25 20:11:00'),(7,1,1,2,3,12.00,12.00,1.00,11.00,0.00,1,'Y.CLS.KDK.1/250822/BI.1/3','YCLSKDK1250822BI13',0,5,5,'2022-08-25 16:25:14','2022-08-25 20:11:40'),(8,1,1,2,4,23.00,20.00,1.00,19.00,0.00,1,'Y.CLS.KDK.1/250822/BI.1/4','YCLSKDK1250822BI14',0,5,5,'2022-08-25 16:26:26','2022-08-25 20:11:22'),(10,1,1,2,5,5.00,2.00,1.00,1.00,0.00,0,'Z.CLS.KDK.1/250822/BI.1/5','ZCLSKDK1250822BI15',0,5,5,'2022-08-25 16:27:35','2022-08-25 20:09:35'),(11,1,1,2,4,3.00,0.00,0.00,0.00,0.00,0,NULL,NULL,0,5,5,'2022-08-25 16:27:47','2022-08-25 16:27:47'),(12,1,1,2,3,4.00,0.00,0.00,0.00,0.00,0,NULL,NULL,0,5,5,'2022-08-25 16:28:00','2022-08-25 16:28:00'),(13,1,1,2,2,3.00,0.00,0.00,0.00,0.00,0,NULL,NULL,0,5,5,'2022-08-25 16:28:07','2022-08-25 16:28:07'),(14,1,1,2,1,1.00,0.00,0.00,0.00,0.00,0,NULL,NULL,0,5,5,'2022-08-25 16:28:13','2022-08-25 16:28:13'),(16,1,1,2,5,26.00,23.00,1.00,22.00,0.00,1,'Y.CLS.KDK.1/250822/BI.1/5','YCLSKDK1250822BI15',0,5,5,'2022-08-25 20:35:26','2022-08-25 20:36:03');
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
INSERT INTO `users` VALUES (1,'Administrator',NULL,NULL,NULL,1,'SA','administrator@gmail.com',NULL,'$2y$10$/fr1PQZCKFC0YkR9X3q7x.TDwZ9rl1tj5acyCu5fYPjt8mlM1Pl52',NULL,NULL,NULL,1,1,NULL,'2022-08-25 05:59:15','2022-08-25 05:59:15'),(2,'Developer',NULL,NULL,NULL,1,'SA','developer@gmail.com',NULL,'$2y$10$YpcbXcFK/JXVnJ0BhCU8uen1qAA97Kd6.4E/WEyvpcXqGzDomS38y',NULL,NULL,NULL,2,2,NULL,'2022-08-25 05:59:15','2022-08-25 05:59:15'),(3,'Programmer',NULL,NULL,NULL,1,'SA','programmer@gmail.com',NULL,'$2y$10$hF/QQEK87RzrRXWaOZ58UOg9PCPaPfEUzn3K45d.1Pceql8d0PkCO',NULL,NULL,NULL,3,3,NULL,'2022-08-25 05:59:15','2022-08-25 05:59:15'),(4,'User',NULL,NULL,NULL,0,'FIN','user@gmail.com',NULL,'$2y$10$Yec.AWbIDZ8iQliEH/O2Z.AXdMGg4ceFwUWnz9sepTumFf/Te6njK',NULL,NULL,NULL,4,4,NULL,'2022-08-25 05:59:15','2022-08-25 05:59:15'),(5,'Akbar Bintang Mahendra',NULL,NULL,NULL,1,'SA','akbarbintangmahendra@gmail.com',NULL,'$2y$10$Y4/mJDMTpLFHH22NstYJc.F7Vh5yg5pLRPM45VL31HVfrAOptB7hi',NULL,NULL,NULL,5,5,'aGHHbfpQGaZuCV50IhYFRNzzaAIOFvOQ2zgwmRSFyYd14rVA8Tihl93mRG3Y','2022-08-25 05:59:15','2022-08-25 05:59:15');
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

-- Dump completed on 2022-08-27 21:06:47
