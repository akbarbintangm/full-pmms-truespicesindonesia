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
) ENGINE=InnoDB AUTO_INCREMENT=182 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `histories`
--

LOCK TABLES `histories` WRITE;
/*!40000 ALTER TABLE `histories` DISABLE KEYS */;
INSERT INTO `histories` VALUES (1,'Register','Pendaftaran Akun berhasil','success','user-add',1,1,1,'2022-08-25 05:59:17','2022-08-25 05:59:17'),(2,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,1,1,'2022-08-25 05:59:17','2022-08-25 05:59:17'),(3,'Register','Pendaftaran Akun berhasil','success','user-add',1,2,2,'2022-08-25 05:59:17','2022-08-25 05:59:17'),(4,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,2,2,'2022-08-25 05:59:17','2022-08-25 05:59:17'),(5,'Register','Pendaftaran Akun berhasil','success','user-add',1,3,3,'2022-08-25 05:59:17','2022-08-25 05:59:17'),(6,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,3,3,'2022-08-25 05:59:17','2022-08-25 05:59:17'),(7,'Register','Pendaftaran Akun berhasil','success','user-add',1,4,4,'2022-08-25 05:59:17','2022-08-25 05:59:17'),(8,'Unconfirm User','Akun Anda belum diverifikasi','danger','user-remove',1,4,4,'2022-08-25 05:59:17','2022-08-25 05:59:17'),(9,'Register','Pendaftaran Akun berhasil','success','user-add',1,5,5,'2022-08-25 05:59:17','2022-08-25 05:59:17'),(10,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,5,5,'2022-08-25 05:59:17','2022-08-25 05:59:17'),(11,'Logout','Logout berhasil','success','user-remove',1,5,5,'2022-08-25 06:03:24','2022-08-25 06:03:24'),(12,'Login','Login berhasil','success','user-check',1,5,5,'2022-08-25 06:03:46','2022-08-25 06:03:46'),(13,'Add Raw Materials','Tambah Bahan Baku: CLS - Cloves Stemps','success','plus',1,5,5,'2022-08-25 06:04:47','2022-08-25 06:04:47'),(14,'Add Sack Weight','Tambah Berat Sak - 0.2 Kg','success','plus',1,5,5,'2022-08-25 06:04:55','2022-08-25 06:04:55'),(15,'Add Supplier','Tambah Supplier: KDK - Kadek','success','plus',1,5,5,'2022-08-25 06:05:05','2022-08-25 06:05:05'),(16,'Add Label','Tambah Label Berhasil - X.CLS.KDK.1','success','check',1,5,5,'2022-08-25 06:05:15','2022-08-25 06:05:15'),(17,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/1','success','plus',1,5,5,'2022-08-25 06:05:25','2022-08-25 06:05:25'),(18,'Update Detail Label','Update Detail Label - 11','success','plus',1,5,5,'2022-08-25 06:05:37','2022-08-25 06:05:37'),(19,'Update Detail Label','Update Detail Label - 11','success','plus',1,5,5,'2022-08-25 06:05:38','2022-08-25 06:05:38'),(20,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/1','success','plus',1,5,5,'2022-08-25 06:06:12','2022-08-25 06:06:12'),(21,'Update Detail Label','Update Detail Label - 1hapus-detail','success','plus',1,5,5,'2022-08-25 06:08:21','2022-08-25 06:08:21'),(22,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-25 06:16:19','2022-08-25 06:16:19'),(23,'Print Detail Label','Print Detail Label - 11','success','plus',1,5,5,'2022-08-25 06:16:20','2022-08-25 06:16:20'),(24,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/2','success','plus',1,5,5,'2022-08-25 06:16:23','2022-08-25 06:16:23'),(25,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-25 06:16:28','2022-08-25 06:16:28'),(26,'Print Detail Label','Print Detail Label - 12','success','plus',1,5,5,'2022-08-25 06:16:30','2022-08-25 06:16:30'),(27,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/3','success','plus',1,5,5,'2022-08-25 06:16:32','2022-08-25 06:16:32'),(28,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-25 06:16:36','2022-08-25 06:16:36'),(29,'Print Detail Label','Print Detail Label - 13','success','plus',1,5,5,'2022-08-25 06:16:38','2022-08-25 06:16:38'),(30,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/4','success','plus',1,5,5,'2022-08-25 06:16:40','2022-08-25 06:16:40'),(31,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-25 06:16:44','2022-08-25 06:16:44'),(32,'Print Detail Label','Print Detail Label - 14','success','plus',1,5,5,'2022-08-25 06:16:45','2022-08-25 06:16:45'),(33,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/5','success','plus',1,5,5,'2022-08-25 06:16:51','2022-08-25 06:16:51'),(34,'Update Detail Label','Update Detail Label - 1','success','plus',1,5,5,'2022-08-25 06:16:55','2022-08-25 06:16:55'),(35,'Print Detail Label','Print Detail Label - 15','success','plus',1,5,5,'2022-08-25 06:16:57','2022-08-25 06:16:57'),(36,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',1,5,5,'2022-08-25 06:17:13','2022-08-25 06:17:13'),(37,'Add Transfer Production','Tambah Transfer Produksi - 1 - 1','success','check',1,5,5,'2022-08-25 06:18:45','2022-08-25 06:18:45'),(38,'Update Label Detail','Update Label Detail - 1 - 1','success','check',1,5,5,'2022-08-25 06:18:45','2022-08-25 06:18:45'),(39,'Add Transfer Production','Tambah Transfer Produksi - 1 - 2','success','check',1,5,5,'2022-08-25 06:18:53','2022-08-25 06:18:53'),(40,'Update Label Detail','Update Label Detail - 1 - 2','success','check',1,5,5,'2022-08-25 06:18:53','2022-08-25 06:18:53'),(41,'Add Transfer Production','Tambah Transfer Produksi - 1 - 3','success','check',1,5,5,'2022-08-25 06:18:59','2022-08-25 06:18:59'),(42,'Update Label Detail','Update Label Detail - 1 - 3','success','check',1,5,5,'2022-08-25 06:18:59','2022-08-25 06:18:59'),(43,'Add Transfer Production','Tambah Transfer Produksi - 1 - 4','success','check',1,5,5,'2022-08-25 06:19:04','2022-08-25 06:19:04'),(44,'Update Label Detail','Update Label Detail - 1 - 4','success','check',1,5,5,'2022-08-25 06:19:04','2022-08-25 06:19:04'),(45,'Add Transfer Production','Tambah Transfer Produksi - 1 - 5','success','check',1,5,5,'2022-08-25 06:19:10','2022-08-25 06:19:10'),(46,'Update Label Detail','Update Label Detail - 1 - 5','success','check',1,5,5,'2022-08-25 06:19:10','2022-08-25 06:19:10'),(47,'Save Transfer Production','Simpan Transfer Produksi - 1 - 1','success','check',1,5,5,'2022-08-25 06:19:16','2022-08-25 06:19:16'),(48,'Save Cracking','Simpan Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 06:19:16','2022-08-25 06:19:16'),(49,'Save Transfer Production','Simpan Transfer Produksi - 1 - 2','success','check',1,5,5,'2022-08-25 06:19:29','2022-08-25 06:19:29'),(50,'Save Cracking','Simpan Cracking - 1 - 2','success','check',1,5,5,'2022-08-25 06:19:29','2022-08-25 06:19:29'),(51,'Save Transfer Production','Simpan Transfer Produksi - 1 - 3','success','check',1,5,5,'2022-08-25 06:19:40','2022-08-25 06:19:40'),(52,'Save Cracking','Simpan Cracking - 1 - 3','success','check',1,5,5,'2022-08-25 06:19:40','2022-08-25 06:19:40'),(53,'Save Transfer Production','Simpan Transfer Produksi - 1 - 4','success','check',1,5,5,'2022-08-25 06:19:53','2022-08-25 06:19:53'),(54,'Save Cracking','Simpan Cracking - 1 - 4','success','check',1,5,5,'2022-08-25 06:19:53','2022-08-25 06:19:53'),(55,'Save Transfer Production','Simpan Transfer Produksi - 1 - 5','success','check',1,5,5,'2022-08-25 06:20:02','2022-08-25 06:20:02'),(56,'Save Cracking','Simpan Cracking - 1 - 5','success','check',1,5,5,'2022-08-25 06:20:02','2022-08-25 06:20:02'),(57,'Save Cracking','Simpan Cracking Berhasil - 1 - 1','success','check',1,5,5,'2022-08-25 06:22:54','2022-08-25 06:22:54'),(58,'Save Cracking','Simpan Cracking Berhasil - 1 - 2','success','check',1,5,5,'2022-08-25 06:23:03','2022-08-25 06:23:03'),(59,'Save Cracking','Simpan Cracking Berhasil - 1 - 3','success','check',1,5,5,'2022-08-25 06:23:12','2022-08-25 06:23:12'),(60,'Save Cracking','Simpan Cracking Berhasil - 1 - 4','success','check',1,5,5,'2022-08-25 06:23:17','2022-08-25 06:23:17'),(61,'Save Cracking','Simpan Cracking Berhasil - 1 - 5','success','check',1,5,5,'2022-08-25 06:23:23','2022-08-25 06:23:23'),(62,'Add Share Line','Tambah Share Line','success','check',1,5,5,'2022-08-25 06:23:44','2022-08-25 06:23:44'),(63,'Delete Share Line','Hapus Share Line Berhasil - Line B','success','plus',1,5,5,'2022-08-25 06:23:48','2022-08-25 06:23:48'),(64,'Add Share Line','Tambah Share Line','success','check',1,5,5,'2022-08-25 06:24:39','2022-08-25 06:24:39'),(65,'Add Sorting Finish','Tambah Sortir Finish - 1 - 2','success','check',1,5,5,'2022-08-25 13:13:58','2022-08-25 13:13:58'),(66,'Update Cracking','Update Cracking - 1 - 2','success','check',1,5,5,'2022-08-25 13:13:58','2022-08-25 13:13:58'),(67,'Add Sorting Finish','Tambah Sortir Finish - 1 - 2','success','check',1,5,5,'2022-08-25 13:14:09','2022-08-25 13:14:09'),(68,'Update Cracking','Update Cracking - 1 - 2','success','check',1,5,5,'2022-08-25 13:14:09','2022-08-25 13:14:09'),(69,'Add Sorting Finish','Tambah Sortir Finish - 1 - 2','success','check',1,5,5,'2022-08-25 13:18:09','2022-08-25 13:18:09'),(70,'Update Cracking','Update Cracking - 1 - 2','success','check',1,5,5,'2022-08-25 13:18:09','2022-08-25 13:18:09'),(71,'Add Sorting Finish','Tambah Sortir Finish - 1 - 2','success','check',1,5,5,'2022-08-25 13:19:10','2022-08-25 13:19:10'),(72,'Update Cracking','Update Cracking - 1 - 2','success','check',1,5,5,'2022-08-25 13:19:10','2022-08-25 13:19:10'),(73,'Add Sorting Finish','Tambah Sortir Finish - 1 - 3','success','check',1,5,5,'2022-08-25 13:25:29','2022-08-25 13:25:29'),(74,'Update Cracking','Update Cracking - 1 - 3','success','check',1,5,5,'2022-08-25 13:25:29','2022-08-25 13:25:29'),(75,'Add Sorting Finish','Tambah Sortir Finish - 1 - 1','success','check',1,5,5,'2022-08-25 13:26:48','2022-08-25 13:26:48'),(76,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 13:26:48','2022-08-25 13:26:48'),(77,'Add Sorting Finish','Tambah Sortir Finish - 1 - 2','success','check',1,5,5,'2022-08-25 13:26:57','2022-08-25 13:26:57'),(78,'Update Cracking','Update Cracking - 1 - 2','success','check',1,5,5,'2022-08-25 13:26:57','2022-08-25 13:26:57'),(79,'Add Sorting Finish','Tambah Sortir Finish - 1 - 3','success','check',1,5,5,'2022-08-25 13:27:01','2022-08-25 13:27:01'),(80,'Update Cracking','Update Cracking - 1 - 3','success','check',1,5,5,'2022-08-25 13:27:01','2022-08-25 13:27:01'),(81,'Add Sorting Finish','Tambah Sortir Finish - 1 - 4','success','check',1,5,5,'2022-08-25 13:27:05','2022-08-25 13:27:05'),(82,'Update Cracking','Update Cracking - 1 - 4','success','check',1,5,5,'2022-08-25 13:27:05','2022-08-25 13:27:05'),(83,'Add Sorting Finish','Tambah Sortir Finish - 1 - 5','success','check',1,5,5,'2022-08-25 13:27:09','2022-08-25 13:27:09'),(84,'Update Cracking','Update Cracking - 1 - 5','success','check',1,5,5,'2022-08-25 13:27:09','2022-08-25 13:27:09'),(85,'Add Sorting Reject','Tambah Sortir Reject - 1 - 1','success','check',1,5,5,'2022-08-25 13:33:37','2022-08-25 13:33:37'),(86,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 13:33:37','2022-08-25 13:33:37'),(87,'Add Sorting Finish','Tambah Sortir Finish - 1 - 1','success','check',1,5,5,'2022-08-25 14:24:34','2022-08-25 14:24:34'),(88,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 14:24:34','2022-08-25 14:24:34'),(89,'Add Sorting Reject','Tambah Sortir Reject - 1 - 1','success','check',1,5,5,'2022-08-25 14:27:45','2022-08-25 14:27:45'),(90,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 14:27:45','2022-08-25 14:27:45'),(91,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 15:02:26','2022-08-25 15:02:26'),(92,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 15:10:17','2022-08-25 15:10:17'),(93,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 15:10:40','2022-08-25 15:10:40'),(94,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 15:11:02','2022-08-25 15:11:02'),(95,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 15:11:11','2022-08-25 15:11:11'),(96,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 15:18:57','2022-08-25 15:18:57'),(97,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 15:19:03','2022-08-25 15:19:03'),(98,'Add Sorting Finish','Tambah Sortir Finish - 1 - 2','success','check',1,5,5,'2022-08-25 15:19:57','2022-08-25 15:19:57'),(99,'Update Cracking','Update Cracking - 1 - 2','success','check',1,5,5,'2022-08-25 15:19:57','2022-08-25 15:19:57'),(100,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 15:20:15','2022-08-25 15:20:15'),(101,'Add Sorting Finish','Tambah Sortir Finish - 1 - 1','success','check',1,5,5,'2022-08-25 15:50:34','2022-08-25 15:50:34'),(102,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 15:50:34','2022-08-25 15:50:34'),(103,'Add Sorting Reject','Tambah Sortir Reject - 1 - 1','success','check',1,5,5,'2022-08-25 15:50:38','2022-08-25 15:50:38'),(104,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 15:50:38','2022-08-25 15:50:38'),(105,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 15:52:35','2022-08-25 15:52:35'),(106,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 15:52:35','2022-08-25 15:52:35'),(107,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 15:54:38','2022-08-25 15:54:38'),(108,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 15:54:38','2022-08-25 15:54:38'),(109,'Add Sorting Reject','Tambah Sortir Reject - 1 - 1','success','check',1,5,5,'2022-08-25 15:57:49','2022-08-25 15:57:49'),(110,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 15:57:49','2022-08-25 15:57:49'),(111,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 15:57:55','2022-08-25 15:57:55'),(112,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 15:57:55','2022-08-25 15:57:55'),(113,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 16:06:21','2022-08-25 16:06:21'),(114,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 16:06:21','2022-08-25 16:06:21'),(115,'Delete Sortir','Delete Sortir','success','plus',1,5,5,'2022-08-25 16:14:28','2022-08-25 16:14:28'),(116,'Delete Sortir','Delete Sortir','success','plus',1,5,5,'2022-08-25 16:14:41','2022-08-25 16:14:41'),(117,'Add Sorting Finish','Tambah Sortir Finish - 1 - 1','success','check',1,5,5,'2022-08-25 16:16:09','2022-08-25 16:16:09'),(118,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 16:16:09','2022-08-25 16:16:09'),(119,'Add Sorting Reject','Tambah Sortir Reject - 1 - 1','success','check',1,5,5,'2022-08-25 16:16:16','2022-08-25 16:16:16'),(120,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 16:16:16','2022-08-25 16:16:16'),(121,'Update Cracking','Update Cracking - 1','success','plus',1,5,5,'2022-08-25 16:16:28','2022-08-25 16:16:28'),(122,'Delete Sortir','Delete Sortir','success','plus',1,5,5,'2022-08-25 16:16:28','2022-08-25 16:16:28'),(123,'Add Sorting Finish','Tambah Sortir Finish - 1 - 1','success','check',1,5,5,'2022-08-25 16:18:21','2022-08-25 16:18:21'),(124,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 16:18:21','2022-08-25 16:18:21'),(125,'Delete Sortir','Delete Sortir','success','plus',1,5,5,'2022-08-25 16:18:42','2022-08-25 16:18:42'),(126,'Update Cracking','Update Cracking - 1','success','plus',1,5,5,'2022-08-25 16:18:54','2022-08-25 16:18:54'),(127,'Delete Sortir','Delete Sortir','success','plus',1,5,5,'2022-08-25 16:18:54','2022-08-25 16:18:54'),(128,'Add Sorting Reject','Tambah Sortir Reject - 1 - 1','success','check',1,5,5,'2022-08-25 16:18:59','2022-08-25 16:18:59'),(129,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 16:18:59','2022-08-25 16:18:59'),(130,'Add Sorting Finish','Tambah Sortir Finish - 1 - 1','success','check',1,5,5,'2022-08-25 16:19:07','2022-08-25 16:19:07'),(131,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 16:19:07','2022-08-25 16:19:07'),(132,'Delete Sortir','Delete Sortir','success','plus',1,5,5,'2022-08-25 16:19:16','2022-08-25 16:19:16'),(133,'Update Cracking','Update Cracking - 1','success','plus',1,5,5,'2022-08-25 16:20:51','2022-08-25 16:20:51'),(134,'Delete Sortir','Delete Sortir','success','plus',1,5,5,'2022-08-25 16:20:51','2022-08-25 16:20:51'),(135,'Add Sorting Finish','Tambah Sortir Finish - 1 - 1','success','check',1,5,5,'2022-08-25 16:20:58','2022-08-25 16:20:58'),(136,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 16:20:58','2022-08-25 16:20:58'),(137,'Add Sorting Reject','Tambah Sortir Reject - 1 - 1','success','check',1,5,5,'2022-08-25 16:21:02','2022-08-25 16:21:02'),(138,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 16:21:02','2022-08-25 16:21:02'),(139,'Delete Sortir','Delete Sortir','success','plus',1,5,5,'2022-08-25 16:21:15','2022-08-25 16:21:15'),(140,'Update Cracking','Update Cracking - 1','success','plus',1,5,5,'2022-08-25 16:21:22','2022-08-25 16:21:22'),(141,'Delete Sortir','Delete Sortir','success','plus',1,5,5,'2022-08-25 16:21:22','2022-08-25 16:21:22'),(142,'Add Sorting Finish','Tambah Sortir Finish - 1 - 1','success','check',1,5,5,'2022-08-25 16:23:04','2022-08-25 16:23:04'),(143,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 16:23:04','2022-08-25 16:23:04'),(144,'Add Sorting Finish','Tambah Sortir Finish - 1 - 2','success','check',1,5,5,'2022-08-25 16:23:08','2022-08-25 16:23:08'),(145,'Update Cracking','Update Cracking - 1 - 2','success','check',1,5,5,'2022-08-25 16:23:08','2022-08-25 16:23:08'),(146,'Add Sorting Finish','Tambah Sortir Finish - 1 - 3','success','check',1,5,5,'2022-08-25 16:23:12','2022-08-25 16:23:12'),(147,'Update Cracking','Update Cracking - 1 - 3','success','check',1,5,5,'2022-08-25 16:23:12','2022-08-25 16:23:12'),(148,'Add Sorting Finish','Tambah Sortir Finish - 1 - 4','success','check',1,5,5,'2022-08-25 16:23:16','2022-08-25 16:23:16'),(149,'Update Cracking','Update Cracking - 1 - 4','success','check',1,5,5,'2022-08-25 16:23:16','2022-08-25 16:23:16'),(150,'Add Sorting Finish','Tambah Sortir Finish - 1 - 5','success','check',1,5,5,'2022-08-25 16:23:20','2022-08-25 16:23:20'),(151,'Update Cracking','Update Cracking - 1 - 5','success','check',1,5,5,'2022-08-25 16:23:20','2022-08-25 16:23:20'),(152,'Add Sorting Reject','Tambah Sortir Reject - 1 - 5','success','check',1,5,5,'2022-08-25 16:23:24','2022-08-25 16:23:24'),(153,'Update Cracking','Update Cracking - 1 - 5','success','check',1,5,5,'2022-08-25 16:23:24','2022-08-25 16:23:24'),(154,'Add Sorting Reject','Tambah Sortir Reject - 1 - 4','success','check',1,5,5,'2022-08-25 16:23:28','2022-08-25 16:23:28'),(155,'Update Cracking','Update Cracking - 1 - 4','success','check',1,5,5,'2022-08-25 16:23:28','2022-08-25 16:23:28'),(156,'Add Sorting Reject','Tambah Sortir Reject - 1 - 3','success','check',1,5,5,'2022-08-25 16:23:32','2022-08-25 16:23:32'),(157,'Update Cracking','Update Cracking - 1 - 3','success','check',1,5,5,'2022-08-25 16:23:32','2022-08-25 16:23:32'),(158,'Add Sorting Reject','Tambah Sortir Reject - 1 - 2','success','check',1,5,5,'2022-08-25 16:23:35','2022-08-25 16:23:35'),(159,'Update Cracking','Update Cracking - 1 - 2','success','check',1,5,5,'2022-08-25 16:23:35','2022-08-25 16:23:35'),(160,'Add Sorting Reject','Tambah Sortir Reject - 1 - 1','success','check',1,5,5,'2022-08-25 16:23:39','2022-08-25 16:23:39'),(161,'Update Cracking','Update Cracking - 1 - 1','success','check',1,5,5,'2022-08-25 16:23:39','2022-08-25 16:23:39'),(162,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 16:24:50','2022-08-25 16:24:50'),(163,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 16:24:50','2022-08-25 16:24:50'),(164,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 16:24:58','2022-08-25 16:24:58'),(165,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 16:24:58','2022-08-25 16:24:58'),(166,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 16:25:14','2022-08-25 16:25:14'),(167,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 16:25:14','2022-08-25 16:25:14'),(168,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 16:26:26','2022-08-25 16:26:26'),(169,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 16:26:26','2022-08-25 16:26:26'),(170,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 16:26:41','2022-08-25 16:26:41'),(171,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 16:26:41','2022-08-25 16:26:41'),(172,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 16:27:35','2022-08-25 16:27:35'),(173,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 16:27:35','2022-08-25 16:27:35'),(174,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 16:27:47','2022-08-25 16:27:47'),(175,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 16:27:47','2022-08-25 16:27:47'),(176,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 16:28:00','2022-08-25 16:28:00'),(177,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 16:28:00','2022-08-25 16:28:00'),(178,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 16:28:07','2022-08-25 16:28:07'),(179,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 16:28:07','2022-08-25 16:28:07'),(180,'Save Sorting','Simpan Sorting Berhasil - ','success','check',1,5,5,'2022-08-25 16:28:13','2022-08-25 16:28:13'),(181,'Save Ultraviolet','Simpan Ultraviolet Berhasil - ','success','check',1,5,5,'2022-08-25 16:28:13','2022-08-25 16:28:13');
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `label_details`
--

LOCK TABLES `label_details` WRITE;
/*!40000 ALTER TABLE `label_details` DISABLE KEYS */;
INSERT INTO `label_details` VALUES (2,1,1,20.00,0.20,19.80,'X.CLS.KDK.1/1','XCLSKDK11',1,5,5,'2022-08-25 06:06:12','2022-08-25 06:18:45'),(3,1,2,30.00,0.20,29.80,'X.CLS.KDK.1/2','XCLSKDK12',1,5,5,'2022-08-25 06:16:23','2022-08-25 06:18:53'),(4,1,3,20.00,0.20,19.80,'X.CLS.KDK.1/3','XCLSKDK13',1,5,5,'2022-08-25 06:16:32','2022-08-25 06:18:59'),(5,1,4,40.00,0.20,39.80,'X.CLS.KDK.1/4','XCLSKDK14',1,5,5,'2022-08-25 06:16:40','2022-08-25 06:19:04'),(6,1,5,50.00,0.20,49.80,'X.CLS.KDK.1/5','XCLSKDK15',1,5,5,'2022-08-25 06:16:51','2022-08-25 06:19:10');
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
INSERT INTO `labels` VALUES (1,'X.CLS.KDK.1','XCLSKDK1',100,'1',1,1,1,5,5,'2022-08-25 06:05:15','2022-08-25 06:05:15');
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `production_details`
--

LOCK TABLES `production_details` WRITE;
/*!40000 ALTER TABLE `production_details` DISABLE KEYS */;
INSERT INTO `production_details` VALUES (1,1,1,1,18.00,0.20,19.80,17.80,2.00,1,5,5,'2022-08-25 06:18:45','2022-08-25 06:19:16'),(2,1,1,2,27.00,0.20,29.80,26.80,3.00,1,5,5,'2022-08-25 06:18:53','2022-08-25 06:19:29'),(3,1,1,3,19.00,0.20,19.80,18.80,1.00,1,5,5,'2022-08-25 06:18:59','2022-08-25 06:19:40'),(4,1,1,4,31.00,0.20,39.80,30.80,9.00,1,5,5,'2022-08-25 06:19:04','2022-08-25 06:19:53'),(5,1,1,5,40.00,0.20,49.80,39.80,10.00,1,5,5,'2022-08-25 06:19:10','2022-08-25 06:20:02');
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
INSERT INTO `productions` VALUES (1,'2022-08-25',1,1,10,1,5,5,'2022-08-25 06:17:13','2022-08-25 06:17:13');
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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sack_weights`
--

LOCK TABLES `sack_weights` WRITE;
/*!40000 ALTER TABLE `sack_weights` DISABLE KEYS */;
INSERT INTO `sack_weights` VALUES (1,0.20,1,5,5,'2022-08-25 06:04:55','2022-08-25 06:04:55');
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `share_lines`
--

LOCK TABLES `share_lines` WRITE;
/*!40000 ALTER TABLE `share_lines` DISABLE KEYS */;
INSERT INTO `share_lines` VALUES (2,1,1,'B',2,'1,3',5,1,1,5,5,'2022-08-25 06:24:39','2022-08-25 06:24:39');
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
INSERT INTO `sortings` VALUES (27,1,1,2,1,12.00,1.00,11.00,4.80,1,1,5,5,'2022-08-25 16:23:04','2022-08-25 16:28:13'),(28,1,1,2,2,19.00,1.00,18.00,3.80,1,1,5,5,'2022-08-25 16:23:08','2022-08-25 16:28:07'),(29,1,1,2,3,13.00,1.00,12.00,2.80,1,1,5,5,'2022-08-25 16:23:12','2022-08-25 16:28:00'),(30,1,1,2,4,24.00,1.00,23.00,3.80,1,1,5,5,'2022-08-25 16:23:16','2022-08-25 16:27:47'),(31,1,1,2,5,27.00,1.00,26.00,3.80,1,1,5,5,'2022-08-25 16:23:20','2022-08-25 16:27:35'),(32,1,1,2,5,6.00,1.00,5.00,3.80,0,1,5,5,'2022-08-25 16:23:24','2022-08-25 16:27:35'),(33,1,1,2,4,4.00,1.00,3.00,3.80,0,1,5,5,'2022-08-25 16:23:28','2022-08-25 16:27:47'),(34,1,1,2,3,5.00,1.00,4.00,2.80,0,1,5,5,'2022-08-25 16:23:32','2022-08-25 16:28:00'),(35,1,1,2,2,4.00,1.00,3.00,3.80,0,1,5,5,'2022-08-25 16:23:35','2022-08-25 16:28:07'),(36,1,1,2,1,2.00,1.00,1.00,4.80,0,1,5,5,'2022-08-25 16:23:39','2022-08-25 16:28:13');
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
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ultraviolets`
--

LOCK TABLES `ultraviolets` WRITE;
/*!40000 ALTER TABLE `ultraviolets` DISABLE KEYS */;
INSERT INTO `ultraviolets` VALUES (5,1,1,2,1,11.00,0.00,0.00,0.00,0.00,1,NULL,NULL,0,5,5,'2022-08-25 16:24:50','2022-08-25 16:24:50'),(6,1,1,2,2,18.00,0.00,0.00,0.00,0.00,1,NULL,NULL,0,5,5,'2022-08-25 16:24:58','2022-08-25 16:24:58'),(7,1,1,2,3,12.00,0.00,0.00,0.00,0.00,1,NULL,NULL,0,5,5,'2022-08-25 16:25:14','2022-08-25 16:25:14'),(8,1,1,2,4,23.00,0.00,0.00,0.00,0.00,1,NULL,NULL,0,5,5,'2022-08-25 16:26:26','2022-08-25 16:26:26'),(9,1,1,2,5,26.00,0.00,0.00,0.00,0.00,1,NULL,NULL,0,5,5,'2022-08-25 16:26:41','2022-08-25 16:26:41'),(10,1,1,2,5,5.00,0.00,0.00,0.00,0.00,0,NULL,NULL,0,5,5,'2022-08-25 16:27:35','2022-08-25 16:27:35'),(11,1,1,2,4,3.00,0.00,0.00,0.00,0.00,0,NULL,NULL,0,5,5,'2022-08-25 16:27:47','2022-08-25 16:27:47'),(12,1,1,2,3,4.00,0.00,0.00,0.00,0.00,0,NULL,NULL,0,5,5,'2022-08-25 16:28:00','2022-08-25 16:28:00'),(13,1,1,2,2,3.00,0.00,0.00,0.00,0.00,0,NULL,NULL,0,5,5,'2022-08-25 16:28:07','2022-08-25 16:28:07'),(14,1,1,2,1,1.00,0.00,0.00,0.00,0.00,0,NULL,NULL,0,5,5,'2022-08-25 16:28:13','2022-08-25 16:28:13');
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

-- Dump completed on 2022-08-25 23:33:31
