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
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `crackings`
--

LOCK TABLES `crackings` WRITE;
/*!40000 ALTER TABLE `crackings` DISABLE KEYS */;
INSERT INTO `crackings` VALUES (2,1,1,2,0.00,0.00,26.00,0.50,25.00,24.50,0.00,1.00,'0','0',0,5,5,'2022-09-04 07:03:18','2022-09-04 07:03:40'),(4,2,1,1,0.00,0.00,60.00,0.50,59.00,58.50,0.00,1.00,'0','0',1,5,5,'2022-09-04 07:10:29','2022-09-04 07:16:41'),(5,2,1,2,0.00,0.00,61.00,0.50,60.00,59.50,0.00,1.00,'0','0',1,5,5,'2022-09-04 07:10:35','2022-09-04 08:49:19'),(6,2,1,3,0.00,0.00,45.00,0.50,43.00,42.50,0.00,2.00,'0','0',1,5,1,'2022-09-04 07:10:41','2022-09-05 12:39:43'),(7,2,1,4,0.00,0.00,64.00,0.50,62.00,61.50,0.00,2.00,'0','0',1,1,1,'2022-09-05 12:28:21','2022-09-05 12:50:12'),(8,2,1,5,0.00,0.00,52.00,0.50,50.00,49.50,0.00,2.00,'0','0',0,1,1,'2022-09-05 12:28:26','2022-09-05 12:29:23'),(9,2,1,6,0.00,0.00,41.00,0.50,39.00,38.50,0.00,2.00,'0','0',0,1,1,'2022-09-05 12:28:31','2022-09-05 12:29:30'),(10,4,3,1,0.00,0.00,48.00,0.30,46.00,45.70,0.00,2.00,'0','0',1,1,5,'2022-09-06 09:24:28','2022-09-12 06:20:50'),(11,4,3,2,0.00,0.00,58.00,0.30,56.00,55.70,0.00,2.00,'0','0',1,1,1,'2022-09-06 09:24:32','2022-09-06 09:26:40'),(12,4,3,3,0.00,0.00,68.00,0.30,65.00,64.70,0.00,3.00,'0','0',0,1,1,'2022-09-06 09:24:36','2022-09-06 09:25:12'),(13,4,3,4,0.00,0.00,78.00,0.30,75.00,74.70,0.00,3.00,'0','0',0,1,1,'2022-09-06 09:24:39','2022-09-06 09:25:21'),(14,4,3,5,0.00,0.00,87.00,0.30,85.00,84.70,0.00,2.00,'0','0',0,1,1,'2022-09-06 09:24:45','2022-09-06 09:25:29'),(15,4,3,6,0.00,0.00,37.00,0.30,35.00,34.70,0.00,2.00,'0','0',0,1,1,'2022-09-06 09:24:53','2022-09-06 09:25:40');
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
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cuttings`
--

LOCK TABLES `cuttings` WRITE;
/*!40000 ALTER TABLE `cuttings` DISABLE KEYS */;
INSERT INTO `cuttings` VALUES (4,2,1,2,1,'Kulit',12.00,1.00,11.00,-1.00,NULL,1,1,5,5,'2022-09-04 12:32:03','2022-09-11 18:35:47'),(5,2,1,2,2,'Kulit',11.00,1.00,10.00,-1.00,NULL,1,1,5,5,'2022-09-04 12:32:03','2022-09-11 18:35:47'),(6,2,1,2,1,'Bwp',0.80,0.20,0.60,-0.20,NULL,0,3,5,5,'2022-09-04 12:32:13','2022-09-11 18:31:09'),(7,2,1,2,3,'Kulit',10.00,1.00,9.00,-1.00,NULL,1,1,1,5,'2022-09-05 12:55:51','2022-09-11 18:35:47'),(8,2,1,2,4,'Kulit',10.00,1.00,9.00,-1.00,NULL,1,1,1,5,'2022-09-05 12:55:51','2022-09-11 18:35:47'),(10,2,1,2,3,'Bwp',16.00,1.00,15.00,-1.00,NULL,0,3,1,5,'2022-09-05 13:00:50','2022-09-11 18:31:09'),(16,2,1,2,1,'Pala Utuh',0.00,0.00,0.00,0.00,NULL,0,3,5,5,'2022-09-06 13:39:19','2022-09-11 18:31:09'),(17,4,3,6,1,'Cokelat',0.00,0.00,0.00,0.00,1,1,3,5,5,'2022-09-12 08:30:00','2022-09-12 08:43:39'),(18,4,3,6,1,'Strawberry',0.00,0.00,0.00,0.00,1,1,3,5,5,'2022-09-12 08:30:00','2022-09-12 08:43:50');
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
) ENGINE=InnoDB AUTO_INCREMENT=1002 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `histories`
--

LOCK TABLES `histories` WRITE;
/*!40000 ALTER TABLE `histories` DISABLE KEYS */;
INSERT INTO `histories` VALUES (1,'Register','Pendaftaran Akun berhasil','success','user-add',1,1,1,'2022-09-04 06:58:39','2022-09-04 06:58:39'),(2,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,1,1,'2022-09-04 06:58:39','2022-09-04 06:58:39'),(3,'Register','Pendaftaran Akun berhasil','success','user-add',1,2,2,'2022-09-04 06:58:39','2022-09-04 06:58:39'),(4,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,2,2,'2022-09-04 06:58:39','2022-09-04 06:58:39'),(5,'Register','Pendaftaran Akun berhasil','success','user-add',1,3,3,'2022-09-04 06:58:39','2022-09-04 06:58:39'),(6,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,3,3,'2022-09-04 06:58:39','2022-09-04 06:58:39'),(7,'Register','Pendaftaran Akun berhasil','success','user-add',1,4,4,'2022-09-04 06:58:39','2022-09-04 06:58:39'),(8,'Unconfirm User','Akun Anda belum diverifikasi','danger','user-remove',1,4,4,'2022-09-04 06:58:39','2022-09-04 06:58:39'),(9,'Register','Pendaftaran Akun berhasil','success','user-add',1,5,5,'2022-09-04 06:58:39','2022-09-04 06:58:39'),(10,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,5,5,'2022-09-04 06:58:39','2022-09-04 06:58:39'),(11,'Logout','Logout berhasil','success','user-remove',1,5,5,'2022-09-04 06:58:41','2022-09-04 06:58:41'),(12,'Login','Login berhasil','success','user-check',1,5,5,'2022-09-04 06:58:50','2022-09-04 06:58:50'),(13,'Add Supplier','Tambah Supplier: EFT - Elfath','success','plus',1,5,5,'2022-09-04 06:59:23','2022-09-04 06:59:23'),(14,'Add Raw Materials','Tambah Bahan Baku: KAY - Kayu','success','plus',1,5,5,'2022-09-04 07:00:50','2022-09-04 07:00:50'),(15,'Add Label','Tambah Label Berhasil - X.KAY.EFT.1','success','plus',1,5,5,'2022-09-04 07:01:16','2022-09-04 07:01:16'),(16,'Add Sack Weight','Tambah Berat Sak - 0,5 Kg','success','plus',1,5,5,'2022-09-04 07:01:28','2022-09-04 07:01:28'),(17,'Add Sack Weight','Tambah Berat Sak - 0.5 Kg','success','plus',1,5,5,'2022-09-04 07:01:42','2022-09-04 07:01:42'),(18,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/1','success','plus',1,5,5,'2022-09-04 07:01:47','2022-09-04 07:01:47'),(19,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/1','warning','edit',1,5,5,'2022-09-04 07:01:53','2022-09-04 07:01:53'),(20,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/1','info','printer-fill',1,5,5,'2022-09-04 07:01:55','2022-09-04 07:01:55'),(21,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/2','success','plus',1,5,5,'2022-09-04 07:01:56','2022-09-04 07:01:56'),(22,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/2','warning','edit',1,5,5,'2022-09-04 07:02:01','2022-09-04 07:02:01'),(23,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/2','info','printer-fill',1,5,5,'2022-09-04 07:02:04','2022-09-04 07:02:04'),(24,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/3','success','plus',1,5,5,'2022-09-04 07:02:06','2022-09-04 07:02:06'),(25,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/3','warning','edit',1,5,5,'2022-09-04 07:02:11','2022-09-04 07:02:11'),(26,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/3','info','printer-fill',1,5,5,'2022-09-04 07:02:13','2022-09-04 07:02:13'),(27,'Add Transfer Production','Tambah Transfer Produksi. X.KAY.EFT.1 - 2022-09-04','success','plus',1,5,5,'2022-09-04 07:02:30','2022-09-04 07:02:30'),(28,'Add Transfer Production','Tambah Transfer Produksi - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-04 07:02:52','2022-09-04 07:02:52'),(29,'Update Label Detail','Update Label Detail - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-04 07:02:52','2022-09-04 07:02:52'),(30,'Add Transfer Production','Tambah Transfer Produksi - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-09-04 07:02:55','2022-09-04 07:02:55'),(31,'Update Label Detail','Update Label Detail - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-04 07:02:55','2022-09-04 07:02:55'),(32,'Add Transfer Production','Tambah Transfer Produksi - X.KAY.EFT.1 - 3','success','plus',1,5,5,'2022-09-04 07:02:58','2022-09-04 07:02:58'),(33,'Update Label Detail','Update Label Detail - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-04 07:02:58','2022-09-04 07:02:58'),(34,'Update Transfer Production','Update Transfer Produksi - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-04 07:03:13','2022-09-04 07:03:13'),(35,'Save Cracking','Simpan Cracking - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-04 07:03:14','2022-09-04 07:03:14'),(36,'Update Transfer Production','Update Transfer Produksi - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-04 07:03:18','2022-09-04 07:03:18'),(37,'Save Cracking','Simpan Cracking - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-09-04 07:03:18','2022-09-04 07:03:18'),(38,'Update Transfer Production','Update Transfer Produksi - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-04 07:03:24','2022-09-04 07:03:24'),(39,'Save Cracking','Simpan Cracking - X.KAY.EFT.1 - 3','success','plus',1,5,5,'2022-09-04 07:03:24','2022-09-04 07:03:24'),(40,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-04 07:03:36','2022-09-04 07:03:36'),(41,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-04 07:03:40','2022-09-04 07:03:40'),(42,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-04 07:03:44','2022-09-04 07:03:44'),(43,'Add Share Line','Tambah Share Line - X.KAY.EFT.1','success','plus',1,5,5,'2022-09-04 07:04:09','2022-09-04 07:04:09'),(44,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Ab','success','plus',1,5,5,'2022-09-04 07:04:48','2022-09-04 07:04:48'),(45,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Ss','success','plus',1,5,5,'2022-09-04 07:04:48','2022-09-04 07:04:48'),(46,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Kulit','success','plus',1,5,5,'2022-09-04 07:04:48','2022-09-04 07:04:48'),(47,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-04 07:04:48','2022-09-04 07:04:48'),(48,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/1','warning','edit',1,5,5,'2022-09-04 07:08:36','2022-09-04 07:08:36'),(49,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/1','info','printer-fill',1,5,5,'2022-09-04 07:08:39','2022-09-04 07:08:39'),(50,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/2','warning','edit',1,5,5,'2022-09-04 07:08:40','2022-09-04 07:08:40'),(51,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/2','warning','edit',1,5,5,'2022-09-04 07:08:43','2022-09-04 07:08:43'),(52,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/2','info','printer-fill',1,5,5,'2022-09-04 07:08:43','2022-09-04 07:08:43'),(53,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/3','warning','edit',1,5,5,'2022-09-04 07:08:47','2022-09-04 07:08:47'),(54,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/3','info','printer-fill',1,5,5,'2022-09-04 07:08:52','2022-09-04 07:08:52'),(55,'Add Transfer Production','Tambah Transfer Produksi. X.KAY.EFT.1 - 2022-09-04','success','plus',1,5,5,'2022-09-04 07:09:10','2022-09-04 07:09:10'),(56,'Add Transfer Production','Tambah Transfer Produksi - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-04 07:09:50','2022-09-04 07:09:50'),(57,'Update Label Detail','Update Label Detail - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-04 07:09:50','2022-09-04 07:09:50'),(58,'Add Transfer Production','Tambah Transfer Produksi - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-09-04 07:09:59','2022-09-04 07:09:59'),(59,'Update Label Detail','Update Label Detail - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-04 07:09:59','2022-09-04 07:09:59'),(60,'Add Transfer Production','Tambah Transfer Produksi - X.KAY.EFT.1 - 3','success','plus',1,5,5,'2022-09-04 07:10:02','2022-09-04 07:10:02'),(61,'Update Label Detail','Update Label Detail - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-04 07:10:02','2022-09-04 07:10:02'),(62,'Update Transfer Production','Update Transfer Produksi - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-04 07:10:29','2022-09-04 07:10:29'),(63,'Save Cracking','Simpan Cracking - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-04 07:10:29','2022-09-04 07:10:29'),(64,'Update Transfer Production','Update Transfer Produksi - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-04 07:10:35','2022-09-04 07:10:35'),(65,'Save Cracking','Simpan Cracking - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-09-04 07:10:35','2022-09-04 07:10:35'),(66,'Update Transfer Production','Update Transfer Produksi - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-04 07:10:41','2022-09-04 07:10:41'),(67,'Save Cracking','Simpan Cracking - X.KAY.EFT.1 - 3','success','plus',1,5,5,'2022-09-04 07:10:42','2022-09-04 07:10:42'),(68,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-04 07:10:54','2022-09-04 07:10:54'),(69,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-04 07:10:56','2022-09-04 07:10:56'),(70,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-04 07:11:01','2022-09-04 07:11:01'),(71,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-04 07:11:09','2022-09-04 07:11:09'),(72,'Add Share Line','Tambah Share Line - X.KAY.EFT.1','success','plus',1,5,5,'2022-09-04 07:11:29','2022-09-04 07:11:29'),(73,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Ab','success','plus',1,5,5,'2022-09-04 07:11:51','2022-09-04 07:11:51'),(74,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Ss','success','plus',1,5,5,'2022-09-04 07:11:51','2022-09-04 07:11:51'),(75,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Kulit','success','plus',1,5,5,'2022-09-04 07:11:51','2022-09-04 07:11:51'),(76,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-04 07:11:51','2022-09-04 07:11:51'),(77,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 1 - Ab','warning','edit',1,5,5,'2022-09-04 07:12:39','2022-09-04 07:12:39'),(78,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 1 - Ss','warning','edit',1,5,5,'2022-09-04 07:12:48','2022-09-04 07:12:48'),(79,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 1 - Kulit','warning','edit',1,5,5,'2022-09-04 07:12:54','2022-09-04 07:12:54'),(80,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Kulit Tempel','success','plus',1,5,5,'2022-09-04 07:13:41','2022-09-04 07:13:41'),(81,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-09-04 07:13:41','2022-09-04 07:13:41'),(82,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Bwp','success','plus',1,5,5,'2022-09-04 07:13:41','2022-09-04 07:13:41'),(83,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Jamur','success','plus',1,5,5,'2022-09-04 07:13:41','2022-09-04 07:13:41'),(84,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Debu','success','plus',1,5,5,'2022-09-04 07:13:41','2022-09-04 07:13:41'),(85,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-04 07:13:41','2022-09-04 07:13:41'),(86,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Jamur','warning','edit',1,5,5,'2022-09-04 07:14:17','2022-09-04 07:14:17'),(87,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Kulit Tempel','warning','edit',1,5,5,'2022-09-04 07:14:23','2022-09-04 07:14:23'),(88,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Debu','warning','edit',1,5,5,'2022-09-04 07:14:33','2022-09-04 07:14:33'),(89,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 1 - Jamur','danger','trash',1,5,5,'2022-09-04 07:14:45','2022-09-04 07:14:45'),(90,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 1 - Debu','danger','trash',1,5,5,'2022-09-04 07:14:49','2022-09-04 07:14:49'),(91,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 1 - Kulit Tempel','danger','trash',1,5,5,'2022-09-04 07:14:56','2022-09-04 07:14:56'),(92,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 1 - Pala Utuh','danger','trash',1,5,5,'2022-09-04 07:14:59','2022-09-04 07:14:59'),(93,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 1 - Bwp','danger','trash',1,5,5,'2022-09-04 07:15:02','2022-09-04 07:15:02'),(94,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Kulit Tempel','success','plus',1,5,5,'2022-09-04 07:15:09','2022-09-04 07:15:09'),(95,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-09-04 07:15:09','2022-09-04 07:15:09'),(96,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Bwp','success','plus',1,5,5,'2022-09-04 07:15:09','2022-09-04 07:15:09'),(97,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Jamur','success','plus',1,5,5,'2022-09-04 07:15:09','2022-09-04 07:15:09'),(98,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Debu','success','plus',1,5,5,'2022-09-04 07:15:09','2022-09-04 07:15:09'),(99,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-04 07:15:09','2022-09-04 07:15:09'),(100,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Jamur','warning','edit',1,5,5,'2022-09-04 07:15:25','2022-09-04 07:15:25'),(101,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Kulit Tempel','warning','edit',1,5,5,'2022-09-04 07:15:48','2022-09-04 07:15:48'),(102,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Debu','warning','edit',1,5,5,'2022-09-04 07:16:00','2022-09-04 07:16:00'),(103,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-09-04 07:16:14','2022-09-04 07:16:14'),(104,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 1 - Jamur','danger','trash',1,5,5,'2022-09-04 07:16:23','2022-09-04 07:16:23'),(105,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Jamur','success','plus',1,5,5,'2022-09-04 07:16:41','2022-09-04 07:16:41'),(106,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-04 07:16:41','2022-09-04 07:16:41'),(107,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Jamur','warning','edit',1,5,5,'2022-09-04 07:16:57','2022-09-04 07:16:57'),(108,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Bwp','warning','edit',1,5,5,'2022-09-04 07:17:11','2022-09-04 07:17:11'),(109,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Kulit','success','plus',1,5,5,'2022-09-04 07:19:09','2022-09-04 07:19:09'),(110,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Kulit','warning','edit',1,5,5,'2022-09-04 07:19:09','2022-09-04 07:19:09'),(111,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 1 - Kulit Tempel','success','plus',1,5,5,'2022-09-04 07:19:59','2022-09-04 07:19:59'),(112,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 1 - Bwp','success','plus',1,5,5,'2022-09-04 07:19:59','2022-09-04 07:19:59'),(113,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Kulit Tempel','warning','edit',1,5,5,'2022-09-04 07:19:59','2022-09-04 07:19:59'),(114,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Bwp','warning','edit',1,5,5,'2022-09-04 07:19:59','2022-09-04 07:19:59'),(115,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 1 - Kulit','warning','edit',1,5,5,'2022-09-04 07:20:14','2022-09-04 07:20:14'),(116,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KAY.EFT.1 - 1 - Kulit Tempel','warning','edit',1,5,5,'2022-09-04 07:20:23','2022-09-04 07:20:23'),(117,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KAY.EFT.1 - 1 - Bwp','warning','edit',1,5,5,'2022-09-04 07:20:44','2022-09-04 07:20:44'),(118,'Add Share Line','Tambah Share Line - X.KAY.EFT.1','success','plus',1,5,5,'2022-09-04 07:32:15','2022-09-04 07:32:15'),(119,'Add Share Line','Tambah Share Line - X.KAY.EFT.1','success','plus',1,5,5,'2022-09-04 07:32:16','2022-09-04 07:32:16'),(120,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 2 - Ab','success','plus',1,5,5,'2022-09-04 08:49:19','2022-09-04 08:49:19'),(121,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 2 - Ss','success','plus',1,5,5,'2022-09-04 08:49:19','2022-09-04 08:49:19'),(122,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 2 - Kulit','success','plus',1,5,5,'2022-09-04 08:49:19','2022-09-04 08:49:19'),(123,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-04 08:49:19','2022-09-04 08:49:19'),(124,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 2 - Ab','warning','edit',1,5,5,'2022-09-04 08:49:45','2022-09-04 08:49:45'),(125,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 2 - Ss','warning','edit',1,5,5,'2022-09-04 08:49:53','2022-09-04 08:49:53'),(126,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 2 - Kulit','warning','edit',1,5,5,'2022-09-04 08:49:59','2022-09-04 08:49:59'),(127,'Delete Share Line','Hapus Share Line Berhasil - Line A, Label X.KAY.EFT.1','danger','trash',1,5,5,'2022-09-04 12:11:57','2022-09-04 12:11:57'),(128,'Delete Share Line','Hapus Share Line Berhasil - Line A, Label X.KAY.EFT.1','danger','trash',1,5,5,'2022-09-04 12:12:03','2022-09-04 12:12:03'),(129,'Delete Share Line','Hapus Share Line Berhasil - Line A, Label X.KAY.EFT.1','danger','trash',1,5,5,'2022-09-04 12:13:34','2022-09-04 12:13:34'),(130,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Kulit','warning','edit',1,5,5,'2022-09-04 12:30:45','2022-09-04 12:30:45'),(131,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 1 - Kulit','danger','trash',1,5,5,'2022-09-04 12:30:45','2022-09-04 12:30:45'),(132,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - ','warning','edit',1,5,5,'2022-09-04 12:30:46','2022-09-04 12:30:46'),(133,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Kulit Tempel','warning','edit',1,5,5,'2022-09-04 12:30:54','2022-09-04 12:30:54'),(134,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 1 - Kulit Tempel','danger','trash',1,5,5,'2022-09-04 12:30:54','2022-09-04 12:30:54'),(135,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Bwp','warning','edit',1,5,5,'2022-09-04 12:30:57','2022-09-04 12:30:57'),(136,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 1 - Bwp','danger','trash',1,5,5,'2022-09-04 12:30:57','2022-09-04 12:30:57'),(137,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Kulit','success','plus',1,5,5,'2022-09-04 12:32:03','2022-09-04 12:32:03'),(138,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 2 - Kulit','success','plus',1,5,5,'2022-09-04 12:32:03','2022-09-04 12:32:03'),(139,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Kulit','warning','edit',1,5,5,'2022-09-04 12:32:03','2022-09-04 12:32:03'),(140,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 2 - Kulit','warning','edit',1,5,5,'2022-09-04 12:32:03','2022-09-04 12:32:03'),(141,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 1 - Bwp','success','plus',1,5,5,'2022-09-04 12:32:13','2022-09-04 12:32:13'),(142,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Bwp','warning','edit',1,5,5,'2022-09-04 12:32:13','2022-09-04 12:32:13'),(143,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 1 - Kulit','warning','edit',1,5,5,'2022-09-04 12:32:27','2022-09-04 12:32:27'),(144,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 2 - Kulit','warning','edit',1,5,5,'2022-09-04 12:32:35','2022-09-04 12:32:35'),(145,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KAY.EFT.1 - 1 - Bwp','warning','edit',1,5,5,'2022-09-04 12:32:48','2022-09-04 12:32:48'),(146,'Login','Login berhasil','success','user-check',1,1,1,'2022-09-05 10:49:22','2022-09-05 10:49:22'),(147,'Logout','Logout berhasil','success','user-remove',1,1,1,'2022-09-05 11:29:54','2022-09-05 11:29:54'),(148,'Register','Pendaftaran Akun berhasil','success','user-add',1,6,6,'2022-09-05 11:30:06','2022-09-05 11:30:06'),(149,'Login','Login berhasil','success','user-check',1,1,1,'2022-09-05 11:30:19','2022-09-05 11:30:19'),(150,'Add Supplier','Tambah Supplier: KAH - Kahitna','success','plus',1,1,1,'2022-09-05 12:02:08','2022-09-05 12:02:08'),(151,'Edit Supplier','Edit Supplier: KHT - Kahitnaa','success','edit',1,1,1,'2022-09-05 12:02:19','2022-09-05 12:02:19'),(152,'Deactivate Supplier','Nonaktif Supplier: KHT - Kahitnaa','danger','trash',1,1,1,'2022-09-05 12:02:23','2022-09-05 12:02:23'),(153,'Add User','Tambah User doni@gmail.com','success','plus',1,1,1,'2022-09-05 12:02:46','2022-09-05 12:02:46'),(154,'Add User','Registrasi User oleh Admin','success','user-add',1,7,7,'2022-09-05 12:02:46','2022-09-05 12:02:46'),(155,'Add User','Tambah User ','success','plus',1,1,1,'2022-09-05 12:02:46','2022-09-05 12:02:46'),(156,'Add User','Registrasi User oleh Admin','success','user-add',1,8,8,'2022-09-05 12:02:46','2022-09-05 12:02:46'),(157,'Add Raw Materials','Tambah Bahan Baku: CL - Cloves','success','plus',1,1,1,'2022-09-05 12:03:56','2022-09-05 12:03:56'),(158,'Edit Raw Material','Edit Bahan Baku: CL - Cloves','success','edit',1,1,1,'2022-09-05 12:04:24','2022-09-05 12:04:24'),(159,'Edit Raw Material','Edit Bahan Baku: CLS - Clovess','success','edit',1,1,1,'2022-09-05 12:04:30','2022-09-05 12:04:30'),(160,'Deactivate Raw Material','Nonaktif Bahan Baku: CLS - Clovess','danger','trash',1,1,1,'2022-09-05 12:04:33','2022-09-05 12:04:33'),(161,'Add Sack Weight','Tambah Berat Sak - 0.8 Kg','success','plus',1,1,1,'2022-09-05 12:04:54','2022-09-05 12:04:54'),(162,'Edit Sack Weight','Edit Berat Sak - 0.9 Kg','success','edit',1,1,1,'2022-09-05 12:05:00','2022-09-05 12:05:00'),(163,'Deactivate Sack Weight','Nonaktif Berat Sak - 0.9 Kg','danger','trash',1,1,1,'2022-09-05 12:05:09','2022-09-05 12:05:09'),(164,'Add Raw Materials','Tambah Bahan Baku: CLU - Cloves Unggul','success','plus',1,1,1,'2022-09-05 12:14:53','2022-09-05 12:14:53'),(165,'Add Supplier','Tambah Supplier: JKO - Joko','success','plus',1,1,1,'2022-09-05 12:15:18','2022-09-05 12:15:18'),(166,'Add Label','Tambah Label Berhasil - X.CLU.JKO.1','success','plus',1,1,1,'2022-09-05 12:15:31','2022-09-05 12:15:31'),(167,'Delete Detail Label','Delete Detail Label - X.CLU.JKO.1','danger','trash',1,1,1,'2022-09-05 12:15:50','2022-09-05 12:15:50'),(168,'Add Detail Label','Tambah Detail Label - X.CLU.JKO.1/1','success','plus',1,1,1,'2022-09-05 12:15:53','2022-09-05 12:15:53'),(169,'Update Detail Label','Update Detail Label - X.CLU.JKO.1/1','warning','edit',1,1,1,'2022-09-05 12:15:57','2022-09-05 12:15:57'),(170,'Print Detail Label','Print Detail Label - X.CLU.JKO.1/1','info','printer-fill',1,1,1,'2022-09-05 12:15:57','2022-09-05 12:15:57'),(171,'Add Detail Label','Tambah Detail Label - X.CLU.JKO.1/2','success','plus',1,1,1,'2022-09-05 12:16:00','2022-09-05 12:16:00'),(172,'Update Detail Label','Update Detail Label - X.CLU.JKO.1/2','warning','edit',1,1,1,'2022-09-05 12:16:02','2022-09-05 12:16:02'),(173,'Print Detail Label','Print Detail Label - X.CLU.JKO.1/2','info','printer-fill',1,1,1,'2022-09-05 12:16:03','2022-09-05 12:16:03'),(174,'Add Detail Label','Tambah Detail Label - X.CLU.JKO.1/3','success','plus',1,1,1,'2022-09-05 12:16:06','2022-09-05 12:16:06'),(175,'Update Detail Label','Update Detail Label - X.CLU.JKO.1/3','warning','edit',1,1,1,'2022-09-05 12:16:11','2022-09-05 12:16:11'),(176,'Print Detail Label','Print Detail Label - X.CLU.JKO.1/3','info','printer-fill',1,1,1,'2022-09-05 12:16:11','2022-09-05 12:16:11'),(177,'Print Detail Label','Print Detail Label X.CLU.JKO.1, No Karung: 1,2,3','info','printer-fill',1,1,1,'2022-09-05 12:16:16','2022-09-05 12:16:16'),(178,'Delete Detail Label','Delete Detail Label - X.CLU.JKO.1','danger','trash',1,1,1,'2022-09-05 12:16:30','2022-09-05 12:16:30'),(179,'Add Sack Weight','Tambah Berat Sak - 0.3 Kg','success','plus',1,1,1,'2022-09-05 12:16:40','2022-09-05 12:16:40'),(180,'Add Detail Label','Tambah Detail Label - X.CLU.JKO.1/1','success','plus',1,1,1,'2022-09-05 12:16:44','2022-09-05 12:16:44'),(181,'Update Detail Label','Update Detail Label - X.CLU.JKO.1/1','warning','edit',1,1,1,'2022-09-05 12:16:47','2022-09-05 12:16:47'),(182,'Print Detail Label','Print Detail Label - X.CLU.JKO.1/1','info','printer-fill',1,1,1,'2022-09-05 12:16:47','2022-09-05 12:16:47'),(183,'Add Detail Label','Tambah Detail Label - X.CLU.JKO.1/2','success','plus',1,1,1,'2022-09-05 12:16:49','2022-09-05 12:16:49'),(184,'Update Detail Label','Update Detail Label - X.CLU.JKO.1/2','warning','edit',1,1,1,'2022-09-05 12:16:51','2022-09-05 12:16:51'),(185,'Print Detail Label','Print Detail Label - X.CLU.JKO.1/2','info','printer-fill',1,1,1,'2022-09-05 12:16:51','2022-09-05 12:16:51'),(186,'Add Transfer Production','Tambah Transfer Produksi. X.CLU.JKO.1 - 2022-09-05','success','plus',1,1,1,'2022-09-05 12:17:08','2022-09-05 12:17:08'),(187,'Edit Label','Update Label Berhasil - X.CLU.EFT.1','warning','edit',1,1,1,'2022-09-05 12:17:23','2022-09-05 12:17:23'),(188,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-09-05','danger','trash',1,1,1,'2022-09-05 12:20:57','2022-09-05 12:20:57'),(189,'Delete Detail Label','Hapus Detail Label - X.CLU.EFT.1/2','danger','trash',1,1,1,'2022-09-05 12:21:32','2022-09-05 12:21:32'),(190,'Delete Detail Label','Hapus Detail Label - X.CLU.EFT.1/1','danger','trash',1,1,1,'2022-09-05 12:21:33','2022-09-05 12:21:33'),(191,'Delete Label','Hapus Label X.CLU.EFT.1','danger','trash',1,1,1,'2022-09-05 12:21:51','2022-09-05 12:21:51'),(192,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/4','success','plus',1,1,1,'2022-09-05 12:24:52','2022-09-05 12:24:52'),(193,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/4','warning','edit',1,1,1,'2022-09-05 12:24:58','2022-09-05 12:24:58'),(194,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/4','info','printer-fill',1,1,1,'2022-09-05 12:24:58','2022-09-05 12:24:58'),(195,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/5','success','plus',1,1,1,'2022-09-05 12:26:47','2022-09-05 12:26:47'),(196,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/5','warning','edit',1,1,1,'2022-09-05 12:26:51','2022-09-05 12:26:51'),(197,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/5','info','printer-fill',1,1,1,'2022-09-05 12:26:51','2022-09-05 12:26:51'),(198,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/6','success','plus',1,1,1,'2022-09-05 12:26:54','2022-09-05 12:26:54'),(199,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/6','warning','edit',1,1,1,'2022-09-05 12:26:58','2022-09-05 12:26:58'),(200,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/6','info','printer-fill',1,1,1,'2022-09-05 12:26:58','2022-09-05 12:26:58'),(201,'Update Transfer Production','Edit Transfer Produksi Berhasil X.KAY.EFT.1 - 2022-09-05','warning','edit',1,1,1,'2022-09-05 12:27:20','2022-09-05 12:27:20'),(202,'Add Transfer Production','Tambah Transfer Produksi - X.KAY.EFT.1 - 4','success','plus',1,1,1,'2022-09-05 12:27:58','2022-09-05 12:27:58'),(203,'Update Label Detail','Update Label Detail - X.KAY.EFT.1 - 4','warning','edit',1,1,1,'2022-09-05 12:27:58','2022-09-05 12:27:58'),(204,'Add Transfer Production','Tambah Transfer Produksi - X.KAY.EFT.1 - 5','success','plus',1,1,1,'2022-09-05 12:28:00','2022-09-05 12:28:00'),(205,'Update Label Detail','Update Label Detail - X.KAY.EFT.1 - 5','warning','edit',1,1,1,'2022-09-05 12:28:00','2022-09-05 12:28:00'),(206,'Add Transfer Production','Tambah Transfer Produksi - X.KAY.EFT.1 - 6','success','plus',1,1,1,'2022-09-05 12:28:02','2022-09-05 12:28:02'),(207,'Update Label Detail','Update Label Detail - X.KAY.EFT.1 - 6','warning','edit',1,1,1,'2022-09-05 12:28:02','2022-09-05 12:28:02'),(208,'Update Transfer Production','Update Transfer Produksi - X.KAY.EFT.1 - 4','warning','edit',1,1,1,'2022-09-05 12:28:21','2022-09-05 12:28:21'),(209,'Save Cracking','Simpan Cracking - X.KAY.EFT.1 - 4','success','plus',1,1,1,'2022-09-05 12:28:21','2022-09-05 12:28:21'),(210,'Update Transfer Production','Update Transfer Produksi - X.KAY.EFT.1 - 5','warning','edit',1,1,1,'2022-09-05 12:28:26','2022-09-05 12:28:26'),(211,'Save Cracking','Simpan Cracking - X.KAY.EFT.1 - 5','success','plus',1,1,1,'2022-09-05 12:28:26','2022-09-05 12:28:26'),(212,'Update Transfer Production','Update Transfer Produksi - X.KAY.EFT.1 - 6','warning','edit',1,1,1,'2022-09-05 12:28:31','2022-09-05 12:28:31'),(213,'Save Cracking','Simpan Cracking - X.KAY.EFT.1 - 6','success','plus',1,1,1,'2022-09-05 12:28:31','2022-09-05 12:28:31'),(214,'Add Demand','Tambah Permintaan 1 karung pada X.KAY.EFT.1','success','plus',1,1,1,'2022-09-05 12:28:39','2022-09-05 12:28:39'),(215,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 4','warning','edit',1,1,1,'2022-09-05 12:29:18','2022-09-05 12:29:18'),(216,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 5','warning','edit',1,1,1,'2022-09-05 12:29:23','2022-09-05 12:29:23'),(217,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 6','warning','edit',1,1,1,'2022-09-05 12:29:30','2022-09-05 12:29:30'),(218,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3 - Ab','success','plus',1,1,1,'2022-09-05 12:30:40','2022-09-05 12:30:40'),(219,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3 - Ss','success','plus',1,1,1,'2022-09-05 12:30:40','2022-09-05 12:30:40'),(220,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3 - Kulit','success','plus',1,1,1,'2022-09-05 12:30:40','2022-09-05 12:30:40'),(221,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 3','warning','edit',1,1,1,'2022-09-05 12:30:40','2022-09-05 12:30:40'),(222,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 3 - Ss','warning','edit',1,1,1,'2022-09-05 12:31:15','2022-09-05 12:31:15'),(223,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 3 - Kulit','warning','edit',1,1,1,'2022-09-05 12:34:07','2022-09-05 12:34:07'),(224,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 3 - Ab','warning','edit',1,1,1,'2022-09-05 12:34:24','2022-09-05 12:34:24'),(225,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3 - Kulit Tempel','success','plus',1,1,1,'2022-09-05 12:35:31','2022-09-05 12:35:31'),(226,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3 - Pala Utuh','success','plus',1,1,1,'2022-09-05 12:35:31','2022-09-05 12:35:31'),(227,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3 - Jamur','success','plus',1,1,1,'2022-09-05 12:35:31','2022-09-05 12:35:31'),(228,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3 - Debu','success','plus',1,1,1,'2022-09-05 12:35:31','2022-09-05 12:35:31'),(229,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3 - Bwp','success','plus',1,1,1,'2022-09-05 12:35:31','2022-09-05 12:35:31'),(230,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 3','warning','edit',1,1,1,'2022-09-05 12:35:31','2022-09-05 12:35:31'),(231,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 3 - Pala Utuh','danger','trash',1,1,1,'2022-09-05 12:36:37','2022-09-05 12:36:37'),(232,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 3 - Jamur','danger','trash',1,1,1,'2022-09-05 12:36:38','2022-09-05 12:36:38'),(233,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 3 - Debu','danger','trash',1,1,1,'2022-09-05 12:36:38','2022-09-05 12:36:38'),(234,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 3 - Bwp','danger','trash',1,1,1,'2022-09-05 12:36:39','2022-09-05 12:36:39'),(235,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 3 - Kulit Tempel','danger','trash',1,1,1,'2022-09-05 12:36:40','2022-09-05 12:36:40'),(236,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3 - Kulit Tempel','success','plus',1,1,1,'2022-09-05 12:36:49','2022-09-05 12:36:49'),(237,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3 - Pala Utuh','success','plus',1,1,1,'2022-09-05 12:36:49','2022-09-05 12:36:49'),(238,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3 - Jamur','success','plus',1,1,1,'2022-09-05 12:36:49','2022-09-05 12:36:49'),(239,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3 - Debu','success','plus',1,1,1,'2022-09-05 12:36:49','2022-09-05 12:36:49'),(240,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3 - Bwp','success','plus',1,1,1,'2022-09-05 12:36:49','2022-09-05 12:36:49'),(241,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 3','warning','edit',1,1,1,'2022-09-05 12:36:49','2022-09-05 12:36:49'),(242,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 4 - Ab','success','plus',1,1,1,'2022-09-05 12:37:00','2022-09-05 12:37:00'),(243,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 4 - Ss','success','plus',1,1,1,'2022-09-05 12:37:00','2022-09-05 12:37:00'),(244,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 4 - Kulit','success','plus',1,1,1,'2022-09-05 12:37:00','2022-09-05 12:37:00'),(245,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 4','warning','edit',1,1,1,'2022-09-05 12:37:00','2022-09-05 12:37:00'),(246,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 4 - Kulit Tempel','success','plus',1,1,1,'2022-09-05 12:37:26','2022-09-05 12:37:26'),(247,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 4 - Pala Utuh','success','plus',1,1,1,'2022-09-05 12:37:26','2022-09-05 12:37:26'),(248,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 4 - Jamur','success','plus',1,1,1,'2022-09-05 12:37:26','2022-09-05 12:37:26'),(249,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 4 - Debu','success','plus',1,1,1,'2022-09-05 12:37:26','2022-09-05 12:37:26'),(250,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 4 - Bwp','success','plus',1,1,1,'2022-09-05 12:37:26','2022-09-05 12:37:26'),(251,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 4','warning','edit',1,1,1,'2022-09-05 12:37:26','2022-09-05 12:37:26'),(252,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 3 - Pala Utuh','danger','trash',1,1,1,'2022-09-05 12:39:37','2022-09-05 12:39:37'),(253,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3 - Pala Utuh','success','plus',1,1,1,'2022-09-05 12:39:43','2022-09-05 12:39:43'),(254,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 3','warning','edit',1,1,1,'2022-09-05 12:39:43','2022-09-05 12:39:43'),(255,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 3 - Debu','warning','edit',1,1,1,'2022-09-05 12:40:11','2022-09-05 12:40:11'),(256,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 3 - Pala Utuh','warning','edit',1,1,1,'2022-09-05 12:40:15','2022-09-05 12:40:15'),(257,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 3 - Bwp','warning','edit',1,1,1,'2022-09-05 12:40:24','2022-09-05 12:40:24'),(258,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 3 - Kulit Tempel','warning','edit',1,1,1,'2022-09-05 12:40:29','2022-09-05 12:40:29'),(259,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 3 - Kulit Tempel','warning','edit',1,1,1,'2022-09-05 12:40:32','2022-09-05 12:40:32'),(260,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 3 - Jamur','warning','edit',1,1,1,'2022-09-05 12:40:41','2022-09-05 12:40:41'),(261,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 4 - Ss','danger','trash',1,1,1,'2022-09-05 12:48:26','2022-09-05 12:48:26'),(262,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 4 - Kulit','danger','trash',1,1,1,'2022-09-05 12:48:30','2022-09-05 12:48:30'),(263,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 4 - Ab','danger','trash',1,1,1,'2022-09-05 12:48:38','2022-09-05 12:48:38'),(264,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 4 - Ab','success','plus',1,1,1,'2022-09-05 12:50:12','2022-09-05 12:50:12'),(265,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 4 - Ss','success','plus',1,1,1,'2022-09-05 12:50:12','2022-09-05 12:50:12'),(266,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 4 - Kulit','success','plus',1,1,1,'2022-09-05 12:50:12','2022-09-05 12:50:12'),(267,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 4','warning','edit',1,1,1,'2022-09-05 12:50:12','2022-09-05 12:50:12'),(268,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 4 - Ss','warning','edit',1,1,1,'2022-09-05 12:55:05','2022-09-05 12:55:05'),(269,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 4 - Kulit','warning','edit',1,1,1,'2022-09-05 12:55:10','2022-09-05 12:55:10'),(270,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 4 - Ab','warning','edit',1,1,1,'2022-09-05 12:55:14','2022-09-05 12:55:14'),(271,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 3 - Kulit','success','plus',1,1,1,'2022-09-05 12:55:51','2022-09-05 12:55:51'),(272,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 4 - Kulit','success','plus',1,1,1,'2022-09-05 12:55:51','2022-09-05 12:55:51'),(273,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 3 - Kulit','warning','edit',1,1,1,'2022-09-05 12:55:51','2022-09-05 12:55:51'),(274,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 4 - Kulit','warning','edit',1,1,1,'2022-09-05 12:55:51','2022-09-05 12:55:51'),(275,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 3 - Kulit','warning','edit',1,1,1,'2022-09-05 12:59:21','2022-09-05 12:59:21'),(276,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 4 - Kulit','warning','edit',1,1,1,'2022-09-05 12:59:29','2022-09-05 12:59:29'),(277,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 3 - Bwp','success','plus',1,1,1,'2022-09-05 12:59:59','2022-09-05 12:59:59'),(278,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 3 - Bwp','warning','edit',1,1,1,'2022-09-05 12:59:59','2022-09-05 12:59:59'),(279,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 3 - Bwp','warning','edit',1,1,1,'2022-09-05 13:00:10','2022-09-05 13:00:10'),(280,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 3 - Bwp','danger','trash',1,1,1,'2022-09-05 13:00:10','2022-09-05 13:00:10'),(281,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 3 - Bwp','success','plus',1,1,1,'2022-09-05 13:00:50','2022-09-05 13:00:50'),(282,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 3 - Bwp','warning','edit',1,1,1,'2022-09-05 13:00:50','2022-09-05 13:00:50'),(283,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KAY.EFT.1 - 3 - Bwp','warning','edit',1,1,1,'2022-09-05 13:01:01','2022-09-05 13:01:01'),(284,'Add Share Line','Tambah Share Line - X.KAY.EFT.1','success','plus',1,1,1,'2022-09-05 13:11:17','2022-09-05 13:11:17'),(285,'Delete Share Line','Hapus Share Line Berhasil - Line B, Label X.KAY.EFT.1','danger','trash',1,1,1,'2022-09-05 13:11:21','2022-09-05 13:11:21'),(286,'Login','Login berhasil','success','user-check',1,1,1,'2022-09-05 13:43:02','2022-09-05 13:43:02'),(287,'Login','Login berhasil','success','user-check',1,1,1,'2022-09-05 13:51:11','2022-09-05 13:51:11'),(288,'Logout','Logout berhasil','success','user-remove',1,1,1,'2022-09-05 15:38:56','2022-09-05 15:38:56'),(289,'Login','Login berhasil','success','user-check',1,5,5,'2022-09-06 01:17:05','2022-09-06 01:17:05'),(290,'Login','Login berhasil','success','user-check',1,1,1,'2022-09-06 08:20:18','2022-09-06 08:20:18'),(291,'Simpan Ultraviolet','Simpan Ultraviolet - Ab - X.KAY.EFT.1 - 1','success','plus',1,1,1,'2022-09-06 08:53:14','2022-09-06 08:53:14'),(292,'Simpan Ultraviolet','Simpan Ultraviolet - Ss - X.KAY.EFT.1 - 1','success','plus',1,1,1,'2022-09-06 08:53:31','2022-09-06 08:53:31'),(293,'Simpan Ultraviolet','Simpan Ultraviolet - Kulit - X.KAY.EFT.1 - 1','success','plus',1,1,1,'2022-09-06 08:53:46','2022-09-06 08:53:46'),(294,'Add Supplier','Tambah Supplier: GHF - Ghofur','success','plus',1,1,1,'2022-09-06 09:21:27','2022-09-06 09:21:27'),(295,'Add Raw Materials','Tambah Bahan Baku: KUE - Kue Bolu','success','plus',1,1,1,'2022-09-06 09:21:54','2022-09-06 09:21:54'),(296,'Add Label','Tambah Label Berhasil - X.KUE.GHF.1','success','plus',1,1,1,'2022-09-06 09:22:06','2022-09-06 09:22:06'),(297,'Add Detail Label','Tambah Detail Label - X.KUE.GHF.1/1','success','plus',1,1,1,'2022-09-06 09:22:19','2022-09-06 09:22:19'),(298,'Update Detail Label','Update Detail Label - X.KUE.GHF.1/1','warning','edit',1,1,1,'2022-09-06 09:22:29','2022-09-06 09:22:29'),(299,'Print Detail Label','Print Detail Label - X.KUE.GHF.1/1','info','printer-fill',1,1,1,'2022-09-06 09:22:29','2022-09-06 09:22:29'),(300,'Add Detail Label','Tambah Detail Label - X.KUE.GHF.1/2','success','plus',1,1,1,'2022-09-06 09:22:31','2022-09-06 09:22:31'),(301,'Update Detail Label','Update Detail Label - X.KUE.GHF.1/2','warning','edit',1,1,1,'2022-09-06 09:22:35','2022-09-06 09:22:35'),(302,'Print Detail Label','Print Detail Label - X.KUE.GHF.1/2','info','printer-fill',1,1,1,'2022-09-06 09:22:35','2022-09-06 09:22:35'),(303,'Add Detail Label','Tambah Detail Label - X.KUE.GHF.1/3','success','plus',1,1,1,'2022-09-06 09:22:39','2022-09-06 09:22:39'),(304,'Update Detail Label','Update Detail Label - X.KUE.GHF.1/3','warning','edit',1,1,1,'2022-09-06 09:22:44','2022-09-06 09:22:44'),(305,'Print Detail Label','Print Detail Label - X.KUE.GHF.1/3','info','printer-fill',1,1,1,'2022-09-06 09:22:44','2022-09-06 09:22:44'),(306,'Add Detail Label','Tambah Detail Label - X.KUE.GHF.1/4','success','plus',1,1,1,'2022-09-06 09:22:46','2022-09-06 09:22:46'),(307,'Update Detail Label','Update Detail Label - X.KUE.GHF.1/4','warning','edit',1,1,1,'2022-09-06 09:22:51','2022-09-06 09:22:51'),(308,'Print Detail Label','Print Detail Label - X.KUE.GHF.1/4','info','printer-fill',1,1,1,'2022-09-06 09:22:51','2022-09-06 09:22:51'),(309,'Add Detail Label','Tambah Detail Label - X.KUE.GHF.1/5','success','plus',1,1,1,'2022-09-06 09:22:54','2022-09-06 09:22:54'),(310,'Update Detail Label','Update Detail Label - X.KUE.GHF.1/5','warning','edit',1,1,1,'2022-09-06 09:23:05','2022-09-06 09:23:05'),(311,'Print Detail Label','Print Detail Label - X.KUE.GHF.1/5','info','printer-fill',1,1,1,'2022-09-06 09:23:05','2022-09-06 09:23:05'),(312,'Add Detail Label','Tambah Detail Label - X.KUE.GHF.1/6','success','plus',1,1,1,'2022-09-06 09:23:07','2022-09-06 09:23:07'),(313,'Update Detail Label','Update Detail Label - X.KUE.GHF.1/6','warning','edit',1,1,1,'2022-09-06 09:23:20','2022-09-06 09:23:20'),(314,'Print Detail Label','Print Detail Label - X.KUE.GHF.1/6','info','printer-fill',1,1,1,'2022-09-06 09:23:20','2022-09-06 09:23:20'),(315,'Add Transfer Production','Tambah Transfer Produksi. X.KUE.GHF.1 - 2022-09-06','success','plus',1,1,1,'2022-09-06 09:23:32','2022-09-06 09:23:32'),(316,'Update Transfer Production','Edit Transfer Produksi Berhasil X.KUE.GHF.1 - 2022-09-06','warning','edit',1,1,1,'2022-09-06 09:23:45','2022-09-06 09:23:45'),(317,'Add Transfer Production','Tambah Transfer Produksi - X.KUE.GHF.1 - 1','success','plus',1,1,1,'2022-09-06 09:23:56','2022-09-06 09:23:56'),(318,'Update Label Detail','Update Label Detail - X.KUE.GHF.1 - 1','warning','edit',1,1,1,'2022-09-06 09:23:56','2022-09-06 09:23:56'),(319,'Add Transfer Production','Tambah Transfer Produksi - X.KUE.GHF.1 - 2','success','plus',1,1,1,'2022-09-06 09:23:59','2022-09-06 09:23:59'),(320,'Update Label Detail','Update Label Detail - X.KUE.GHF.1 - 2','warning','edit',1,1,1,'2022-09-06 09:23:59','2022-09-06 09:23:59'),(321,'Add Transfer Production','Tambah Transfer Produksi - X.KUE.GHF.1 - 3','success','plus',1,1,1,'2022-09-06 09:24:01','2022-09-06 09:24:01'),(322,'Update Label Detail','Update Label Detail - X.KUE.GHF.1 - 3','warning','edit',1,1,1,'2022-09-06 09:24:01','2022-09-06 09:24:01'),(323,'Add Transfer Production','Tambah Transfer Produksi - X.KUE.GHF.1 - 4','success','plus',1,1,1,'2022-09-06 09:24:04','2022-09-06 09:24:04'),(324,'Update Label Detail','Update Label Detail - X.KUE.GHF.1 - 4','warning','edit',1,1,1,'2022-09-06 09:24:04','2022-09-06 09:24:04'),(325,'Add Transfer Production','Tambah Transfer Produksi - X.KUE.GHF.1 - 5','success','plus',1,1,1,'2022-09-06 09:24:05','2022-09-06 09:24:05'),(326,'Update Label Detail','Update Label Detail - X.KUE.GHF.1 - 5','warning','edit',1,1,1,'2022-09-06 09:24:05','2022-09-06 09:24:05'),(327,'Add Demand','Tambah Permintaan 1 karung pada X.KUE.GHF.1','success','plus',1,1,1,'2022-09-06 09:24:14','2022-09-06 09:24:14'),(328,'Add Transfer Production','Tambah Transfer Produksi - X.KUE.GHF.1 - 6','success','plus',1,1,1,'2022-09-06 09:24:17','2022-09-06 09:24:17'),(329,'Update Label Detail','Update Label Detail - X.KUE.GHF.1 - 6','warning','edit',1,1,1,'2022-09-06 09:24:17','2022-09-06 09:24:17'),(330,'Update Transfer Production','Update Transfer Produksi - X.KUE.GHF.1 - 1','warning','edit',1,1,1,'2022-09-06 09:24:28','2022-09-06 09:24:28'),(331,'Save Cracking','Simpan Cracking - X.KUE.GHF.1 - 1','success','plus',1,1,1,'2022-09-06 09:24:28','2022-09-06 09:24:28'),(332,'Update Transfer Production','Update Transfer Produksi - X.KUE.GHF.1 - 2','warning','edit',1,1,1,'2022-09-06 09:24:32','2022-09-06 09:24:32'),(333,'Save Cracking','Simpan Cracking - X.KUE.GHF.1 - 2','success','plus',1,1,1,'2022-09-06 09:24:32','2022-09-06 09:24:32'),(334,'Update Transfer Production','Update Transfer Produksi - X.KUE.GHF.1 - 3','warning','edit',1,1,1,'2022-09-06 09:24:36','2022-09-06 09:24:36'),(335,'Save Cracking','Simpan Cracking - X.KUE.GHF.1 - 3','success','plus',1,1,1,'2022-09-06 09:24:36','2022-09-06 09:24:36'),(336,'Update Transfer Production','Update Transfer Produksi - X.KUE.GHF.1 - 4','warning','edit',1,1,1,'2022-09-06 09:24:39','2022-09-06 09:24:39'),(337,'Save Cracking','Simpan Cracking - X.KUE.GHF.1 - 4','success','plus',1,1,1,'2022-09-06 09:24:39','2022-09-06 09:24:39'),(338,'Update Transfer Production','Update Transfer Produksi - X.KUE.GHF.1 - 5','warning','edit',1,1,1,'2022-09-06 09:24:45','2022-09-06 09:24:45'),(339,'Save Cracking','Simpan Cracking - X.KUE.GHF.1 - 5','success','plus',1,1,1,'2022-09-06 09:24:45','2022-09-06 09:24:45'),(340,'Update Transfer Production','Update Transfer Produksi - X.KUE.GHF.1 - 6','warning','edit',1,1,1,'2022-09-06 09:24:53','2022-09-06 09:24:53'),(341,'Save Cracking','Simpan Cracking - X.KUE.GHF.1 - 6','success','plus',1,1,1,'2022-09-06 09:24:53','2022-09-06 09:24:53'),(342,'Save Cracking','Simpan Cracking Berhasil - X.KUE.GHF.1 - 1','warning','edit',1,1,1,'2022-09-06 09:25:04','2022-09-06 09:25:04'),(343,'Save Cracking','Simpan Cracking Berhasil - X.KUE.GHF.1 - 2','warning','edit',1,1,1,'2022-09-06 09:25:07','2022-09-06 09:25:07'),(344,'Save Cracking','Simpan Cracking Berhasil - X.KUE.GHF.1 - 3','warning','edit',1,1,1,'2022-09-06 09:25:12','2022-09-06 09:25:12'),(345,'Save Cracking','Simpan Cracking Berhasil - X.KUE.GHF.1 - 4','warning','edit',1,1,1,'2022-09-06 09:25:21','2022-09-06 09:25:21'),(346,'Save Cracking','Simpan Cracking Berhasil - X.KUE.GHF.1 - 5','warning','edit',1,1,1,'2022-09-06 09:25:29','2022-09-06 09:25:29'),(347,'Save Cracking','Simpan Cracking Berhasil - X.KUE.GHF.1 - 6','warning','edit',1,1,1,'2022-09-06 09:25:40','2022-09-06 09:25:40'),(348,'Add Share Line','Tambah Share Line - X.KUE.GHF.1','success','plus',1,1,1,'2022-09-06 09:25:59','2022-09-06 09:25:59'),(349,'Add Sorting Finish','Tambah Sortir Finish - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,1,1,'2022-09-06 09:26:19','2022-09-06 09:26:19'),(350,'Add Sorting Finish','Tambah Sortir Finish - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,1,1,'2022-09-06 09:26:19','2022-09-06 09:26:19'),(351,'Update Cracking','Update Cracking - X.KUE.GHF.1 - 1','warning','edit',1,1,1,'2022-09-06 09:26:19','2022-09-06 09:26:19'),(352,'Add Sorting Finish','Tambah Sortir Finish - X.KUE.GHF.1 - 2 - Cokelat','success','plus',1,1,1,'2022-09-06 09:26:22','2022-09-06 09:26:22'),(353,'Add Sorting Finish','Tambah Sortir Finish - X.KUE.GHF.1 - 2 - Strawberry','success','plus',1,1,1,'2022-09-06 09:26:22','2022-09-06 09:26:22'),(354,'Update Cracking','Update Cracking - X.KUE.GHF.1 - 2','warning','edit',1,1,1,'2022-09-06 09:26:22','2022-09-06 09:26:22'),(355,'Add Sorting Finish','Tambah Sortir Finish - X.KUE.GHF.1 - 1 - Kacang','success','plus',1,1,1,'2022-09-06 09:26:34','2022-09-06 09:26:34'),(356,'Add Sorting Finish','Tambah Sortir Finish - X.KUE.GHF.1 - 1 - Meses','success','plus',1,1,1,'2022-09-06 09:26:34','2022-09-06 09:26:34'),(357,'Update Cracking','Update Cracking - X.KUE.GHF.1 - 1','warning','edit',1,1,1,'2022-09-06 09:26:34','2022-09-06 09:26:34'),(358,'Add Sorting Finish','Tambah Sortir Finish - X.KUE.GHF.1 - 2 - Kacang','success','plus',1,1,1,'2022-09-06 09:26:40','2022-09-06 09:26:40'),(359,'Add Sorting Finish','Tambah Sortir Finish - X.KUE.GHF.1 - 2 - Meses','success','plus',1,1,1,'2022-09-06 09:26:40','2022-09-06 09:26:40'),(360,'Update Cracking','Update Cracking - X.KUE.GHF.1 - 2','warning','edit',1,1,1,'2022-09-06 09:26:40','2022-09-06 09:26:40'),(361,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 1 - Cokelat','warning','edit',1,1,1,'2022-09-06 09:27:14','2022-09-06 09:27:14'),(362,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 1 - Strawberry','warning','edit',1,1,1,'2022-09-06 09:27:17','2022-09-06 09:27:17'),(363,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 2 - Strawberry','warning','edit',1,1,1,'2022-09-06 09:27:24','2022-09-06 09:27:24'),(364,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 2 - Cokelat','warning','edit',1,1,1,'2022-09-06 09:27:27','2022-09-06 09:27:27'),(365,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 1 - Kacang','warning','edit',1,1,1,'2022-09-06 09:27:41','2022-09-06 09:27:41'),(366,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 1 - Meses','warning','edit',1,1,1,'2022-09-06 09:27:48','2022-09-06 09:27:48'),(367,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 2 - Meses','warning','edit',1,1,1,'2022-09-06 09:27:51','2022-09-06 09:27:51'),(368,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 2 - Kacang','warning','edit',1,1,1,'2022-09-06 09:27:54','2022-09-06 09:27:54'),(369,'Add Cutting Reject','Tambah Cutting Reject - X.KUE.GHF.1 - 1 - Meses','success','plus',1,1,1,'2022-09-06 09:28:10','2022-09-06 09:28:10'),(370,'Update Sorting Reject','Update Sortir Reject - X.KUE.GHF.1 - 1 - Meses','warning','edit',1,1,1,'2022-09-06 09:28:10','2022-09-06 09:28:10'),(371,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KUE.GHF.1 - 1 - Meses','warning','edit',1,1,1,'2022-09-06 09:28:22','2022-09-06 09:28:22'),(372,'Add Cutting Finish','Tambah Cutting Finish - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,1,1,'2022-09-06 09:28:31','2022-09-06 09:28:31'),(373,'Update Sorting Finish','Update Sortir Finish - X.KUE.GHF.1 - 1 - Cokelat','warning','edit',1,1,1,'2022-09-06 09:28:31','2022-09-06 09:28:31'),(374,'Update Sorting','Update Sortir - X.KUE.GHF.1 - 1 - Cokelat','warning','edit',1,1,1,'2022-09-06 09:28:34','2022-09-06 09:28:34'),(375,'Delete Cutting','Delete Cutting - X.KUE.GHF.1 - 1 - Cokelat','danger','trash',1,1,1,'2022-09-06 09:28:34','2022-09-06 09:28:34'),(376,'Add Cutting Finish','Tambah Cutting Finish - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,1,1,'2022-09-06 09:28:41','2022-09-06 09:28:41'),(377,'Update Sorting Finish','Update Sortir Finish - X.KUE.GHF.1 - 1 - Cokelat','warning','edit',1,1,1,'2022-09-06 09:28:41','2022-09-06 09:28:41'),(378,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KUE.GHF.1 - 1 - Cokelat','warning','edit',1,1,1,'2022-09-06 09:29:04','2022-09-06 09:29:04'),(379,'Update Sorting','Update Sortir - X.KUE.GHF.1 - 1 - Cokelat','warning','edit',1,1,1,'2022-09-06 09:29:22','2022-09-06 09:29:22'),(380,'Delete Cutting','Delete Cutting - X.KUE.GHF.1 - 1 - Cokelat','danger','trash',1,1,1,'2022-09-06 09:29:22','2022-09-06 09:29:22'),(381,'Update Sorting','Update Sortir - X.KUE.GHF.1 - 1 - Meses','warning','edit',1,1,1,'2022-09-06 09:29:35','2022-09-06 09:29:35'),(382,'Delete Cutting','Delete Cutting - X.KUE.GHF.1 - 1 - Meses','danger','trash',1,1,1,'2022-09-06 09:29:35','2022-09-06 09:29:35'),(383,'Add Cutting Reject','Tambah Cutting Reject - X.KUE.GHF.1 - 1 - Meses','success','plus',1,1,1,'2022-09-06 09:29:40','2022-09-06 09:29:40'),(384,'Update Sorting Reject','Update Sortir Reject - X.KUE.GHF.1 - 1 - Meses','warning','edit',1,1,1,'2022-09-06 09:29:40','2022-09-06 09:29:40'),(385,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KUE.GHF.1 - 1 - Meses','warning','edit',1,1,1,'2022-09-06 09:29:51','2022-09-06 09:29:51'),(386,'Update Sorting','Update Sortir - X.KUE.GHF.1 - 1 - Meses','warning','edit',1,1,1,'2022-09-06 09:29:58','2022-09-06 09:29:58'),(387,'Delete Cutting','Delete Cutting - X.KUE.GHF.1 - 1 - Meses','danger','trash',1,1,1,'2022-09-06 09:29:58','2022-09-06 09:29:58'),(388,'Add Cutting Reject','Tambah Cutting Reject - X.KUE.GHF.1 - 1 - Meses','success','plus',1,1,1,'2022-09-06 09:30:02','2022-09-06 09:30:02'),(389,'Update Sorting Reject','Update Sortir Reject - X.KUE.GHF.1 - 1 - Meses','warning','edit',1,1,1,'2022-09-06 09:30:02','2022-09-06 09:30:02'),(390,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KUE.GHF.1 - 1 - Meses','warning','edit',1,1,1,'2022-09-06 09:30:11','2022-09-06 09:30:11'),(391,'Update Sorting','Update Sortir - X.KUE.GHF.1 - 1 - Meses','warning','edit',1,1,1,'2022-09-06 09:30:20','2022-09-06 09:30:20'),(392,'Delete Cutting','Delete Cutting - X.KUE.GHF.1 - 1 - Meses','danger','trash',1,1,1,'2022-09-06 09:30:20','2022-09-06 09:30:20'),(393,'Simpan Ultraviolet','Simpan Ultraviolet - Cokelat - X.KUE.GHF.1 - 1','success','plus',1,1,1,'2022-09-06 09:30:45','2022-09-06 09:30:45'),(394,'Simpan Ultraviolet','Simpan Ultraviolet - Strawberry - X.KUE.GHF.1 - 1','success','plus',1,1,1,'2022-09-06 09:32:10','2022-09-06 09:32:10'),(395,'Logout','Logout berhasil','success','user-remove',1,1,1,'2022-09-06 09:33:30','2022-09-06 09:33:30'),(396,'Simpan Ultraviolet','Simpan Ultraviolet - Kulit - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-06 06:31:36','2022-09-06 06:31:36'),(397,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-09-06 13:39:19','2022-09-06 13:39:19'),(398,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-09-06 13:39:19','2022-09-06 13:39:19'),(399,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 14:15:13','2022-09-06 14:15:13'),(400,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 14:15:13','2022-09-06 14:15:13'),(401,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 14:20:29','2022-09-06 14:20:29'),(402,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 14:20:29','2022-09-06 14:20:29'),(403,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 14:24:12','2022-09-06 14:24:12'),(404,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 14:24:12','2022-09-06 14:24:12'),(405,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 14:24:35','2022-09-06 14:24:35'),(406,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 14:24:35','2022-09-06 14:24:35'),(407,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 14:26:21','2022-09-06 14:26:21'),(408,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 14:26:21','2022-09-06 14:26:21'),(409,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 14:27:22','2022-09-06 14:27:22'),(410,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 14:27:22','2022-09-06 14:27:22'),(411,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 14:27:26','2022-09-06 14:27:26'),(412,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 14:27:26','2022-09-06 14:27:26'),(413,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 14:27:44','2022-09-06 14:27:44'),(414,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 14:27:44','2022-09-06 14:27:44'),(415,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 14:28:22','2022-09-06 14:28:22'),(416,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 14:28:22','2022-09-06 14:28:22'),(417,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 14:31:37','2022-09-06 14:31:37'),(418,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 14:31:37','2022-09-06 14:31:37'),(419,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Ab, Label Y.AB.EFT.1/040922/Ai.1, 3 Karung.','info','printer-fill',1,5,5,'2022-09-06 16:53:59','2022-09-06 16:53:59'),(420,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Ss, Label Y.SS.EFT.1/040922/Ai.1, 3 Karung.','info','printer-fill',1,5,5,'2022-09-06 16:53:59','2022-09-06 16:53:59'),(421,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Kulit, Label Y.KUL.EFT.1/040922/Ai.1, 1 Karung.','info','printer-fill',1,5,5,'2022-09-06 16:53:59','2022-09-06 16:53:59'),(422,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Ab, Label Y.AB.EFT.1/040922/Ai.1, 3 Karung.','info','printer-fill',1,5,5,'2022-09-06 16:54:04','2022-09-06 16:54:04'),(423,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Ss, Label Y.SS.EFT.1/040922/Ai.1, 3 Karung.','info','printer-fill',1,5,5,'2022-09-06 16:54:04','2022-09-06 16:54:04'),(424,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Kulit, Label Y.KUL.EFT.1/040922/Ai.1, 1 Karung.','info','printer-fill',1,5,5,'2022-09-06 16:54:04','2022-09-06 16:54:04'),(425,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Ab, Label Y.AB.EFT.1/040922/Ai.1, 3 Karung.','info','printer-fill',1,5,5,'2022-09-06 16:55:00','2022-09-06 16:55:00'),(426,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Ss, Label Y.SS.EFT.1/040922/Ai.1, 3 Karung.','info','printer-fill',1,5,5,'2022-09-06 16:55:00','2022-09-06 16:55:00'),(427,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Kulit, Label Y.KUL.EFT.1/040922/Ai.1, 1 Karung.','info','printer-fill',1,5,5,'2022-09-06 16:55:00','2022-09-06 16:55:00'),(428,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 16:59:13','2022-09-06 16:59:13'),(429,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 16:59:13','2022-09-06 16:59:13'),(430,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 16:59:47','2022-09-06 16:59:47'),(431,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 16:59:47','2022-09-06 16:59:47'),(432,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 17:00:26','2022-09-06 17:00:26'),(433,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 17:00:26','2022-09-06 17:00:26'),(434,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 17:00:30','2022-09-06 17:00:30'),(435,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 17:00:30','2022-09-06 17:00:30'),(436,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 17:01:34','2022-09-06 17:01:34'),(437,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 17:01:34','2022-09-06 17:01:34'),(438,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 17:02:19','2022-09-06 17:02:19'),(439,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 17:02:19','2022-09-06 17:02:19'),(440,'Login','Login berhasil','success','user-check',1,5,5,'2022-09-06 17:03:09','2022-09-06 17:03:09'),(441,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 17:03:47','2022-09-06 17:03:47'),(442,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 17:03:47','2022-09-06 17:03:47'),(443,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 17:04:30','2022-09-06 17:04:30'),(444,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 17:04:30','2022-09-06 17:04:30'),(445,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 17:05:30','2022-09-06 17:05:30'),(446,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 17:05:30','2022-09-06 17:05:30'),(447,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 17:06:17','2022-09-06 17:06:17'),(448,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 17:06:17','2022-09-06 17:06:17'),(449,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 17:06:18','2022-09-06 17:06:18'),(450,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 17:06:18','2022-09-06 17:06:18'),(451,'Login','Login berhasil','success','user-check',1,5,5,'2022-09-06 17:18:30','2022-09-06 17:18:30'),(452,'Login','Login berhasil','success','user-check',1,5,5,'2022-09-06 17:38:47','2022-09-06 17:38:47'),(453,'Login','Login berhasil','success','user-check',1,5,5,'2022-09-06 18:17:03','2022-09-06 18:17:03'),(454,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 18:26:34','2022-09-06 18:26:34'),(455,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 18:27:08','2022-09-06 18:27:08'),(456,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 18:27:14','2022-09-06 18:27:14'),(457,'Login','Login berhasil','success','user-check',1,5,5,'2022-09-06 18:27:38','2022-09-06 18:27:38'),(458,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-06 18:27:44','2022-09-06 18:27:44'),(459,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-07 12:24:42','2022-09-07 12:24:42'),(460,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label ,  Karung.','info','printer-fill',1,5,5,'2022-09-07 12:50:50','2022-09-07 12:50:50'),(461,'Add Sack Weight','Tambah Berat Sak - 0.25 Kg','success','plus',1,5,5,'2022-09-07 15:02:56','2022-09-07 15:02:56'),(462,'Add Sack Weight','Tambah Berat Sak - 0.2 Kg','success','plus',1,5,5,'2022-09-07 15:03:02','2022-09-07 15:03:02'),(463,'Add Sack Weight','Tambah Berat Sak - 0.75 Kg','success','plus',1,5,5,'2022-09-07 15:03:12','2022-09-07 15:03:12'),(464,'Add Sack Weight','Tambah Berat Sak - 1 Kg','success','plus',1,5,5,'2022-09-07 15:03:15','2022-09-07 15:03:15'),(465,'Add Shift','Tambah Shift: Shift 2, dengan Jam Kerja: 12:30 AM - 01:30 AM','success','plus',1,5,5,'2022-09-07 16:46:05','2022-09-07 16:46:05'),(466,'Add Shift','Tambah Shift: Shift 3, dengan Jam Kerja: 12:30 AM - 01:30 AM','success','plus',1,5,5,'2022-09-07 16:49:55','2022-09-07 16:49:55'),(467,'Update Shift','Update Shift: Shift 3, dengan Jam Kerja: 01:30 PM - 03:00 AM','warning','edit',1,5,5,'2022-09-07 16:50:01','2022-09-07 16:50:01'),(468,'Delete Shift','Hapus Shift: Shift 3, dengan Jam Kerja:  - ','danger','trash',1,5,5,'2022-09-07 16:50:08','2022-09-07 16:50:08'),(469,'Add Shift','Tambah Shift: Shift 3, dengan Jam Kerja: 12:30 AM - 01:00 AM','success','plus',1,5,5,'2022-09-07 16:51:34','2022-09-07 16:51:34'),(470,'Update Shift','Update Shift: Shift 3, dengan Jam Kerja: 12:30:00 - 02:30 AM','warning','edit',1,5,5,'2022-09-07 16:51:42','2022-09-07 16:51:42'),(471,'Update Shift','Update Shift: Shift 3, dengan Jam Kerja: 08:00 PM - 04:00 PM','warning','edit',1,5,5,'2022-09-07 16:52:07','2022-09-07 16:52:07'),(472,'Add Shift','Tambah Shift: Shift 4, dengan Jam Kerja: 08:00 AM - 04:00 PM','success','plus',1,5,5,'2022-09-07 16:52:25','2022-09-07 16:52:25'),(473,'Add Lines','Tambah Line a','success','plus',1,5,5,'2022-09-07 17:54:23','2022-09-07 17:54:23'),(474,'Add Lines','Tambah Line B','success','plus',1,5,5,'2022-09-07 17:55:53','2022-09-07 17:55:53'),(475,'Update Lines','Update Line AASDASDAS','warning','edit',1,5,5,'2022-09-07 17:57:33','2022-09-07 17:57:33'),(476,'Update Lines','Update Line AASDASDAS','warning','edit',1,5,5,'2022-09-07 17:57:34','2022-09-07 17:57:34'),(477,'Delete Lines','Hapus Line AASDASDAS','danger','trash',1,5,5,'2022-09-07 17:57:46','2022-09-07 17:57:46'),(478,'Delete Lines','Hapus Line B','danger','trash',1,5,5,'2022-09-07 17:57:49','2022-09-07 17:57:49'),(479,'Add Lines','Tambah Line A','success','plus',1,5,5,'2022-09-07 17:57:53','2022-09-07 17:57:53'),(480,'Update Lines','Update Line B','warning','edit',1,5,5,'2022-09-07 17:58:00','2022-09-07 17:58:00'),(481,'Delete Lines','Hapus Line B','danger','trash',1,5,5,'2022-09-07 17:58:33','2022-09-07 17:58:33'),(482,'Add Lines','Tambah Line A','success','plus',1,5,5,'2022-09-07 17:58:37','2022-09-07 17:58:37'),(483,'Delete Lines','Hapus Line A','danger','trash',1,5,5,'2022-09-07 17:58:40','2022-09-07 17:58:40'),(484,'Add Lines','Tambah Line A','success','plus',1,5,5,'2022-09-07 17:59:03','2022-09-07 17:59:03'),(485,'Add Lines','Tambah Line B','success','plus',1,5,5,'2022-09-07 17:59:12','2022-09-07 17:59:12'),(486,'Add Lines','Tambah Line C','success','plus',1,5,5,'2022-09-07 17:59:15','2022-09-07 17:59:15'),(487,'Delete Lines','Hapus Line B','danger','trash',1,5,5,'2022-09-07 17:59:18','2022-09-07 17:59:18'),(488,'Add Shift','Tambah Shift 1, dengan Jam Kerja: 12:30 AM - 01:00 AM','success','plus',1,5,5,'2022-09-07 19:00:34','2022-09-07 19:00:34'),(489,'Add Shift','Tambah Shift 2, dengan Jam Kerja: 12:30 AM - 12:30 AM','success','plus',1,5,5,'2022-09-07 19:00:44','2022-09-07 19:00:44'),(490,'Add Pallet Production','Tambah 10 Pallet pada P/1','success','plus',1,5,5,'2022-09-07 19:03:15','2022-09-07 19:03:15'),(491,'Add Pallet Production','Tambah 1000 Pallet pada P/1','success','plus',1,5,5,'2022-09-07 19:09:26','2022-09-07 19:09:26'),(492,'Add Pallet Production','Tambah 200 Pallet pada P/2','success','plus',1,5,5,'2022-09-07 19:10:01','2022-09-07 19:10:01'),(493,'Add Pallet Production','Tambah 200 Pallet pada P/3','success','plus',1,5,5,'2022-09-07 19:10:30','2022-09-07 19:10:30'),(494,'Delete Pallet Production','Hapus Pallet P/3','danger','trash',1,5,5,'2022-09-07 19:25:15','2022-09-07 19:25:15'),(495,'Delete Pallet Production','Hapus Pallet P/2','danger','trash',1,5,5,'2022-09-07 19:25:19','2022-09-07 19:25:19'),(496,'Add Shift','Tambah Shift 3, dengan Jam Kerja: 12:30 AM - 01:00 AM','success','plus',1,5,5,'2022-09-07 19:37:00','2022-09-07 19:37:00'),(497,'Login','Login berhasil','success','user-check',1,5,5,'2022-09-08 06:44:01','2022-09-08 06:44:01'),(498,'Add Raw Materials','Tambah Bahan Baku: TST - Test','success','plus',1,5,5,'2022-09-08 13:23:40','2022-09-08 13:23:40'),(499,'Add Raw Materials','Tambah Bahan Baku: GTSTSTG - Coba Ganteng Beut','success','plus',1,5,5,'2022-09-08 13:48:29','2022-09-08 13:48:29'),(500,'Add Raw Materials','Tambah Bahan Baku: KPI - Kopi','success','plus',1,5,5,'2022-09-08 14:01:02','2022-09-08 14:01:02'),(501,'Add Raw Materials','Tambah Bahan Baku: PC - Komponen Pc','success','plus',1,5,5,'2022-09-08 14:16:44','2022-09-08 14:16:44'),(502,'Deactivate Raw Material','Nonaktif Bahan Baku: PC - Komponen Pc','danger','trash',1,5,5,'2022-09-08 14:16:59','2022-09-08 14:16:59'),(503,'Deactivate Raw Material','Nonaktif Bahan Baku: KPI - Kopi','danger','trash',1,5,5,'2022-09-08 14:17:03','2022-09-08 14:17:03'),(504,'Deactivate Raw Material','Nonaktif Bahan Baku: GTSTSTG - Coba Ganteng Beut','danger','trash',1,5,5,'2022-09-08 14:17:07','2022-09-08 14:17:07'),(505,'Deactivate Raw Material','Nonaktif Bahan Baku: TST - Test','danger','trash',1,5,5,'2022-09-08 14:17:11','2022-09-08 14:17:11'),(506,'Add Raw Materials','Tambah Bahan Baku: UOI - Coba Whitespaces','success','plus',1,5,5,'2022-09-08 14:19:35','2022-09-08 14:19:35'),(507,'Add Supplier','Tambah Supplier: ASDJKHAKSJD - Jkqwhek Jqwhek H Q Wjkheqkjwhekqjwhek Jh H H Qjkwehqkwje','success','plus',1,5,5,'2022-09-08 14:25:27','2022-09-08 14:25:27'),(508,'Deactivate Supplier','Nonaktif Supplier: ASDJKHAKSJD - Jkqwhek Jqwhek H Q Wjkheqkjwhekqjwhek Jh H H Qjkwehqkwje','danger','trash',1,5,5,'2022-09-08 14:25:45','2022-09-08 14:25:45'),(509,'Add User','Tambah User 234234234234@gmail.com','success','plus',1,5,5,'2022-09-08 14:27:41','2022-09-08 14:27:41'),(510,'Add User','Registrasi User oleh Admin','success','user-add',1,6,6,'2022-09-08 14:27:41','2022-09-08 14:27:41'),(511,'Add Menu Access','Tambah Menu Akses: KKY - kadekk kkkk Ya kkk kk','success','plus',1,5,5,'2022-09-08 14:33:10','2022-09-08 14:33:10'),(512,'Add Transfer Production','Tambah Transfer Produksi. X.KAY.EFT.1 - 2022-09-08','success','plus',1,5,5,'2022-09-08 16:46:12','2022-09-08 16:46:12'),(513,'Add Label','Tambah Label Berhasil - X.CLU.EFT.34534','success','plus',1,5,5,'2022-09-08 16:51:17','2022-09-08 16:51:17'),(514,'Add Label','Tambah Label Berhasil - X.KAY.JKO.2','success','plus',1,5,5,'2022-09-08 16:52:04','2022-09-08 16:52:04'),(515,'Edit Menu Access','Edit Menu Akses: KP - kadek pokoknya','success','edit',1,5,5,'2022-09-08 16:59:27','2022-09-08 16:59:27'),(516,'Edit Menu Access','Edit Menu Akses: KP - kadek pokoknya','success','edit',1,5,5,'2022-09-08 16:59:33','2022-09-08 16:59:33'),(517,'Edit Menu Access','Edit Menu Akses: FIN - finance','success','edit',1,5,5,'2022-09-08 16:59:42','2022-09-08 16:59:42'),(518,'Add Raw Materials','Tambah Bahan Baku: WRKHWJEHR - Wejrhkwe Hwkejrhwkjerhkwjer Werwerwe','success','plus',1,5,5,'2022-09-08 17:04:55','2022-09-08 17:04:55'),(519,'Deactivate Raw Material','Nonaktif Bahan Baku: WRKHWJEHR - Wejrhkwe Hwkejrhwkjerhkwjer Werwerwe','danger','trash',1,5,5,'2022-09-08 17:05:02','2022-09-08 17:05:02'),(520,'Deactivate Raw Material','Nonaktif Bahan Baku: UOI - Coba Whitespaces','danger','trash',1,5,5,'2022-09-08 17:05:05','2022-09-08 17:05:05'),(521,'Add Lines','Tambah Line B','success','plus',1,5,5,'2022-09-08 17:15:56','2022-09-08 17:15:56'),(522,'Add Sack Weight','Tambah Berat Sak - 1231231asdasd Kg','success','plus',1,5,5,'2022-09-08 17:16:53','2022-09-08 17:16:53'),(523,'Add User','Tambah User ','success','plus',1,5,5,'2022-09-08 17:17:21','2022-09-08 17:17:21'),(524,'Add User','Registrasi User oleh Admin','success','user-add',1,7,7,'2022-09-08 17:17:21','2022-09-08 17:17:21'),(525,'Delete Label','Hapus Label X.KAY.JKO.2','danger','trash',1,5,5,'2022-09-08 17:19:45','2022-09-08 17:19:45'),(526,'Deactivate Menu Access','Nonaktif Menu Akses: FIN - finance','danger','trash',1,5,5,'2022-09-08 17:20:30','2022-09-08 17:20:30'),(527,'Add Lines','Tambah Line A','success','plus',1,5,5,'2022-09-08 17:52:22','2022-09-08 17:52:22'),(528,'Add Lines','Tambah Line B','success','plus',1,5,5,'2022-09-08 17:52:25','2022-09-08 17:52:25'),(529,'Add Lines','Tambah Line C','success','plus',1,5,5,'2022-09-08 17:52:27','2022-09-08 17:52:27'),(530,'Add Share Line','Tambah Share Line - X.KAY.EFT.1','success','plus',1,5,5,'2022-09-08 19:30:09','2022-09-08 19:30:09'),(531,'Add Raw Materials','Tambah Bahan Baku: TL - Asjd Asdjh','success','plus',1,5,5,'2022-09-09 07:03:36','2022-09-09 07:03:36'),(532,'Add Raw Materials','Tambah Bahan Baku: UP - Uppokok E','success','plus',1,5,5,'2022-09-09 07:17:20','2022-09-09 07:17:20'),(533,'Add Raw Materials','Tambah Bahan Baku: TOPM - Aksjd','success','plus',1,5,5,'2022-09-09 07:24:43','2022-09-09 07:24:43'),(534,'Add Raw Materials','Tambah Bahan Baku: TOPAO - Asdkj Sdf Asd','success','plus',1,5,5,'2022-09-09 07:27:28','2022-09-09 07:27:28'),(535,'Add Raw Materials','Tambah Bahan Baku: TOPJ - Troit Rt Rrt','success','plus',1,5,5,'2022-09-09 07:27:59','2022-09-09 07:27:59'),(536,'Add Raw Materials','Tambah Bahan Baku: COBA - Coba 1','success','plus',1,5,5,'2022-09-09 09:19:34','2022-09-09 09:19:34'),(537,'Add Raw Materials','Tambah Bahan Baku: COBAA - Satu 1','success','plus',1,5,5,'2022-09-09 09:19:59','2022-09-09 09:19:59'),(538,'Add Raw Materials','Tambah Bahan Baku: 2K3J - 2L3Lkld','success','plus',1,5,5,'2022-09-09 09:20:47','2022-09-09 09:20:47'),(539,'Add Raw Materials','Tambah Bahan Baku: COBA2 - Isi 2','success','plus',1,5,5,'2022-09-09 09:21:45','2022-09-09 09:21:45'),(540,'Add Raw Materials','Tambah Bahan Baku: KOD - Kode 1','success','plus',1,5,5,'2022-09-09 09:23:39','2022-09-09 09:23:39'),(541,'Add Raw Materials','Tambah Bahan Baku: KOD44 - Kode 2','success','plus',1,5,5,'2022-09-09 09:24:59','2022-09-09 09:24:59'),(542,'Add Raw Materials','Tambah Bahan Baku: ASDK - Aksjdkasd Jaskdjaks','success','plus',1,5,5,'2022-09-09 09:29:41','2022-09-09 09:29:41'),(543,'Add Raw Materials','Tambah Bahan Baku: QLWJELQKW - Alkjdk Kasjd','success','plus',1,5,5,'2022-09-09 09:30:11','2022-09-09 09:30:11'),(544,'Add Raw Materials','Tambah Bahan Baku: KLJWEQLWJE - Qlkwjeklq Qlwkejlq','success','plus',1,5,5,'2022-09-09 09:30:58','2022-09-09 09:30:58'),(545,'Add Raw Materials','Tambah Bahan Baku: LKQWJE - Kljasdk Asdlkj','success','plus',1,5,5,'2022-09-09 09:31:23','2022-09-09 09:31:23'),(546,'Add Raw Materials','Tambah Bahan Baku: LAST - Last Standing','success','plus',1,5,5,'2022-09-09 09:34:03','2022-09-09 09:34:03'),(547,'Edit Raw Material','Edit Bahan Baku: COBA123423434O5P - Coba 345345345','success','edit',1,5,5,'2022-09-09 09:52:23','2022-09-09 09:52:23'),(548,'Edit Raw Material','Edit Bahan Baku: COBAA - Satu 12','success','edit',1,5,5,'2022-09-09 09:53:51','2022-09-09 09:53:51'),(549,'Edit Raw Material','Edit Bahan Baku: LAST - Last Standing','success','edit',1,5,5,'2022-09-09 09:57:04','2022-09-09 09:57:04'),(550,'Edit Raw Material','Edit Bahan Baku: LAST - Last Standing','success','edit',1,5,5,'2022-09-09 09:57:21','2022-09-09 09:57:21'),(551,'Add Raw Materials','Tambah Bahan Baku: KLJ - Lkl Asdkl','success','plus',1,5,5,'2022-09-09 09:58:14','2022-09-09 09:58:14'),(552,'Edit Raw Material','Edit Bahan Baku: KLJ - Lkl Asdkl','success','edit',1,5,5,'2022-09-09 09:58:43','2022-09-09 09:58:43'),(553,'Edit Raw Material','Edit Bahan Baku: KLJ - Lkl Asdkl','success','edit',1,5,5,'2022-09-09 09:59:22','2022-09-09 09:59:22'),(554,'Logout','Logout berhasil','success','user-remove',1,5,5,'2022-09-10 12:29:43','2022-09-10 12:29:43'),(555,'Login','Login berhasil','success','user-check',1,5,5,'2022-09-10 12:55:35','2022-09-10 12:55:35'),(556,'Add Reprocess Reject','Tambah Reproses Reject - X.KUE.GHF.1 - 1 - Kacang','success','plus',1,5,5,'2022-09-10 17:44:43','2022-09-10 17:44:43'),(557,'Add Reprocess Reject','Tambah Reproses Reject - X.KUE.GHF.1 - 1 - Meses','success','plus',1,5,5,'2022-09-10 17:44:43','2022-09-10 17:44:43'),(558,'Update Sorting Reject','Update Sortir Reject - X.KUE.GHF.1 - 1 - Kacang','warning','edit',1,5,5,'2022-09-10 17:44:43','2022-09-10 17:44:43'),(559,'Update Sorting Reject','Update Sortir Reject - X.KUE.GHF.1 - 1 - Meses','warning','edit',1,5,5,'2022-09-10 17:44:43','2022-09-10 17:44:43'),(560,'Save Reprocess Reject','Simpan Reproses Reject Berhasil - X.KUE.GHF.1 - 1 - Kacang','warning','edit',1,5,5,'2022-09-10 18:09:00','2022-09-10 18:09:00'),(561,'Update Sorting','Update Sortir - X.KUE.GHF.1 - 1 - Kacang','warning','edit',1,5,5,'2022-09-10 18:10:11','2022-09-10 18:10:11'),(562,'Delete Reprocess','Delete Reproses - X.KUE.GHF.1 - 1 - Kacang','danger','trash',1,5,5,'2022-09-10 18:10:11','2022-09-10 18:10:11'),(563,'Add Reprocess Reject','Tambah Reproses Reject - X.KUE.GHF.1 - 1 - Kacang','success','plus',1,5,5,'2022-09-10 18:11:33','2022-09-10 18:11:33'),(564,'Update Sorting Reject','Update Sortir Reject - X.KUE.GHF.1 - 1 - Kacang','warning','edit',1,5,5,'2022-09-10 18:11:33','2022-09-10 18:11:33'),(565,'Update UV Finish','Update By Product (UV), Product: Strawberry - Label: Y.STR.GHF.1/060922/Ci.2','warning','edit',1,5,5,'2022-09-10 18:18:30','2022-09-10 18:18:30'),(566,'Update UV Finish','Update By Product (UV), Product: Cokelat - Label: Y.COK.GHF.1/060922/Ci.2','warning','edit',1,5,5,'2022-09-10 18:18:30','2022-09-10 18:18:30'),(567,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label Y.STR.GHF.1/060922/Ci.2, 2 Karung.','info','printer-fill',1,5,5,'2022-09-10 18:18:33','2022-09-10 18:18:33'),(568,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label Y.COK.GHF.1/060922/Ci.2, 1 Karung.','info','printer-fill',1,5,5,'2022-09-10 18:18:33','2022-09-10 18:18:33'),(569,'Update UV Finish','Update By Product (UV), Product: Strawberry - Label: Y.STR.GHF.1/060922/Ci.2','warning','edit',1,5,5,'2022-09-10 18:36:03','2022-09-10 18:36:03'),(570,'Update UV Finish','Update By Product (UV), Product: Cokelat - Label: Y.COK.GHF.1/060922/Ci.2','warning','edit',1,5,5,'2022-09-10 18:36:03','2022-09-10 18:36:03'),(571,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label Y.STR.GHF.1/060922/Ci.2, 1 Karung.','info','printer-fill',1,5,5,'2022-09-10 18:36:43','2022-09-10 18:36:43'),(572,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label Y.COK.GHF.1/060922/Ci.2, 1 Karung.','info','printer-fill',1,5,5,'2022-09-10 18:36:43','2022-09-10 18:36:43'),(573,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:36:27','2022-09-11 07:36:27'),(574,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:36:27','2022-09-11 07:36:27'),(575,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:36:27','2022-09-11 07:36:27'),(576,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:36:27','2022-09-11 07:36:27'),(577,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:36:27','2022-09-11 07:36:27'),(578,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:36:27','2022-09-11 07:36:27'),(579,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:37:36','2022-09-11 07:37:36'),(580,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:37:36','2022-09-11 07:37:36'),(581,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:37:36','2022-09-11 07:37:36'),(582,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:37:36','2022-09-11 07:37:36'),(583,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:37:36','2022-09-11 07:37:36'),(584,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:37:36','2022-09-11 07:37:36'),(585,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:38:35','2022-09-11 07:38:35'),(586,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:38:35','2022-09-11 07:38:35'),(587,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:38:35','2022-09-11 07:38:35'),(588,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:38:35','2022-09-11 07:38:35'),(589,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:38:35','2022-09-11 07:38:35'),(590,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:38:35','2022-09-11 07:38:35'),(591,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:39:20','2022-09-11 07:39:20'),(592,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:39:20','2022-09-11 07:39:20'),(593,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:39:20','2022-09-11 07:39:20'),(594,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:39:20','2022-09-11 07:39:20'),(595,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:39:20','2022-09-11 07:39:20'),(596,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:39:20','2022-09-11 07:39:20'),(597,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:40:23','2022-09-11 07:40:23'),(598,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:40:23','2022-09-11 07:40:23'),(599,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:40:23','2022-09-11 07:40:23'),(600,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:40:23','2022-09-11 07:40:23'),(601,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:40:23','2022-09-11 07:40:23'),(602,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:40:23','2022-09-11 07:40:23'),(603,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:40:32','2022-09-11 07:40:32'),(604,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:40:32','2022-09-11 07:40:32'),(605,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:40:32','2022-09-11 07:40:32'),(606,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:40:32','2022-09-11 07:40:32'),(607,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:40:32','2022-09-11 07:40:32'),(608,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:40:32','2022-09-11 07:40:32'),(609,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:42:06','2022-09-11 07:42:06'),(610,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:42:06','2022-09-11 07:42:06'),(611,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:42:06','2022-09-11 07:42:06'),(612,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:42:06','2022-09-11 07:42:06'),(613,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:42:06','2022-09-11 07:42:06'),(614,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:42:06','2022-09-11 07:42:06'),(615,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:45:04','2022-09-11 07:45:04'),(616,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:45:04','2022-09-11 07:45:04'),(617,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:45:04','2022-09-11 07:45:04'),(618,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:45:04','2022-09-11 07:45:04'),(619,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:45:04','2022-09-11 07:45:04'),(620,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:45:04','2022-09-11 07:45:04'),(621,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:45:19','2022-09-11 07:45:19'),(622,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:45:19','2022-09-11 07:45:19'),(623,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:45:19','2022-09-11 07:45:19'),(624,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:45:19','2022-09-11 07:45:19'),(625,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:45:19','2022-09-11 07:45:19'),(626,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:45:19','2022-09-11 07:45:19'),(627,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:45:55','2022-09-11 07:45:55'),(628,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:45:55','2022-09-11 07:45:55'),(629,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:45:55','2022-09-11 07:45:55'),(630,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:45:55','2022-09-11 07:45:55'),(631,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:45:55','2022-09-11 07:45:55'),(632,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:45:55','2022-09-11 07:45:55'),(633,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:46:57','2022-09-11 07:46:57'),(634,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:46:57','2022-09-11 07:46:57'),(635,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:46:57','2022-09-11 07:46:57'),(636,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:46:57','2022-09-11 07:46:57'),(637,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:46:57','2022-09-11 07:46:57'),(638,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:46:57','2022-09-11 07:46:57'),(639,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:47:11','2022-09-11 07:47:11'),(640,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:47:11','2022-09-11 07:47:11'),(641,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:47:11','2022-09-11 07:47:11'),(642,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:47:11','2022-09-11 07:47:11'),(643,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:47:11','2022-09-11 07:47:11'),(644,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:47:11','2022-09-11 07:47:11'),(645,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:47:46','2022-09-11 07:47:46'),(646,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:47:46','2022-09-11 07:47:46'),(647,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:47:46','2022-09-11 07:47:46'),(648,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:47:46','2022-09-11 07:47:46'),(649,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:47:46','2022-09-11 07:47:46'),(650,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:47:46','2022-09-11 07:47:46'),(651,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:50:10','2022-09-11 07:50:10'),(652,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:50:10','2022-09-11 07:50:10'),(653,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:50:10','2022-09-11 07:50:10'),(654,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:50:21','2022-09-11 07:50:21'),(655,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:50:21','2022-09-11 07:50:21'),(656,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:50:21','2022-09-11 07:50:21'),(657,'Add UV Reject','Tambah UV Reject By Product, Product: ','success','plus',1,5,5,'2022-09-11 07:51:00','2022-09-11 07:51:00'),(658,'Update Sorting Reject','Update Sortir Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:51:00','2022-09-11 07:51:00'),(659,'Update Cutting Reject','Update Cutting Reject By Product, Product: ','warning','edit',1,5,5,'2022-09-11 07:51:00','2022-09-11 07:51:00'),(660,'Add UV Reject','Tambah UV Reject By Product, Product: Kacang','success','plus',1,5,5,'2022-09-11 08:10:36','2022-09-11 08:10:36'),(661,'Update Sorting Reject','Update Sortir Reject By Product, Product: Kacang','warning','edit',1,5,5,'2022-09-11 08:10:36','2022-09-11 08:10:36'),(662,'Update Cutting Reject','Update Cutting Reject By Product, Product: Kacang','warning','edit',1,5,5,'2022-09-11 08:10:36','2022-09-11 08:10:36'),(663,'Add UV Reject','Tambah UV Reject By Product, Product: Kacang','success','plus',1,5,5,'2022-09-11 08:11:05','2022-09-11 08:11:05'),(664,'Update Sorting Reject','Update Sortir Reject By Product, Product: Kacang','warning','edit',1,5,5,'2022-09-11 08:11:05','2022-09-11 08:11:05'),(665,'Update Cutting Reject','Update Cutting Reject By Product, Product: Kacang','warning','edit',1,5,5,'2022-09-11 08:11:05','2022-09-11 08:11:05'),(666,'Print UV Reject','Print UV Reject By Product, Product: Kacang - Label: Z.KAC.GHF.1/060922/Ci.2','info','printer-fill',1,5,5,'2022-09-11 08:11:05','2022-09-11 08:11:05'),(667,'Add UV Reject','Tambah UV Reject By Product, Product: Kacang','success','plus',1,5,5,'2022-09-11 08:11:16','2022-09-11 08:11:16'),(668,'Update Sorting Reject','Update Sortir Reject By Product, Product: Kacang','warning','edit',1,5,5,'2022-09-11 08:11:16','2022-09-11 08:11:16'),(669,'Update Cutting Reject','Update Cutting Reject By Product, Product: Kacang','warning','edit',1,5,5,'2022-09-11 08:11:16','2022-09-11 08:11:16'),(670,'Print UV Reject','Print UV Reject By Product, Product: Kacang - Label: Z.KAC.GHF.1/060922/Ci.2','info','printer-fill',1,5,5,'2022-09-11 08:11:16','2022-09-11 08:11:16'),(671,'Add UV Reject','Tambah UV Reject By Product, Product: Kacang','success','plus',1,5,5,'2022-09-11 08:11:53','2022-09-11 08:11:53'),(672,'Update Sorting Reject','Update Sortir Reject By Product, Product: Kacang','warning','edit',1,5,5,'2022-09-11 08:11:53','2022-09-11 08:11:53'),(673,'Update Cutting Reject','Update Cutting Reject By Product, Product: Kacang','warning','edit',1,5,5,'2022-09-11 08:11:53','2022-09-11 08:11:53'),(674,'Add UV Reject','Tambah UV Reject By Product, Product: Kacang','success','plus',1,5,5,'2022-09-11 08:12:23','2022-09-11 08:12:23'),(675,'Update Sorting Reject','Update Sortir Reject By Product, Product: Kacang','warning','edit',1,5,5,'2022-09-11 08:12:23','2022-09-11 08:12:23'),(676,'Update Cutting Reject','Update Cutting Reject By Product, Product: Kacang','warning','edit',1,5,5,'2022-09-11 08:12:23','2022-09-11 08:12:23'),(677,'Print UV Reject','Print UV Reject By Product, Product: Kacang - Label: Z.KAC.GHF.1/060922/Ci.2','info','printer-fill',1,5,5,'2022-09-11 08:12:23','2022-09-11 08:12:23'),(678,'Add UV Reject','Tambah UV Reject By Product, Product: Kacang','success','plus',1,5,5,'2022-09-11 08:14:00','2022-09-11 08:14:00'),(679,'Add UV Reject','Tambah UV Reject By Product, Product: Meses','success','plus',1,5,5,'2022-09-11 08:14:00','2022-09-11 08:14:00'),(680,'Update Sorting Reject','Update Sortir Reject By Product, Product: Kacang','warning','edit',1,5,5,'2022-09-11 08:14:00','2022-09-11 08:14:00'),(681,'Update Sorting Reject','Update Sortir Reject By Product, Product: Meses','warning','edit',1,5,5,'2022-09-11 08:14:00','2022-09-11 08:14:00'),(682,'Update Cutting Reject','Update Cutting Reject By Product, Product: Kacang','warning','edit',1,5,5,'2022-09-11 08:14:00','2022-09-11 08:14:00'),(683,'Update Cutting Reject','Update Cutting Reject By Product, Product: Meses','warning','edit',1,5,5,'2022-09-11 08:14:00','2022-09-11 08:14:00'),(684,'Print UV Reject','Print UV Reject By Product, Product: Kacang - Label: Z.KAC.GHF.1/060922/Ci.2','info','printer-fill',1,5,5,'2022-09-11 08:14:00','2022-09-11 08:14:00'),(685,'Print UV Reject','Print UV Reject By Product, Product: Meses - Label: Z.MES.GHF.1/060922/Ci.2','info','printer-fill',1,5,5,'2022-09-11 08:14:00','2022-09-11 08:14:00'),(686,'Add UV Reject','Tambah UV Reject By Product, Product: Kacang','success','plus',1,5,5,'2022-09-11 08:18:28','2022-09-11 08:18:28'),(687,'Add UV Reject','Tambah UV Reject By Product, Product: Meses','success','plus',1,5,5,'2022-09-11 08:18:28','2022-09-11 08:18:28'),(688,'Update Sorting Reject','Update Sortir Reject By Product, Product: Kacang','warning','edit',1,5,5,'2022-09-11 08:18:28','2022-09-11 08:18:28'),(689,'Update Sorting Reject','Update Sortir Reject By Product, Product: Meses','warning','edit',1,5,5,'2022-09-11 08:18:28','2022-09-11 08:18:28'),(690,'Update Cutting Reject','Update Cutting Reject By Product, Product: Kacang','warning','edit',1,5,5,'2022-09-11 08:18:28','2022-09-11 08:18:28'),(691,'Update Cutting Reject','Update Cutting Reject By Product, Product: Meses','warning','edit',1,5,5,'2022-09-11 08:18:28','2022-09-11 08:18:28'),(692,'Print UV Reject','Print UV Reject By Product, Product: Kacang - Label: Z.KAC.GHF.1/060922/Ci.2','info','printer-fill',1,5,5,'2022-09-11 08:18:28','2022-09-11 08:18:28'),(693,'Print UV Reject','Print UV Reject By Product, Product: Meses - Label: Z.MES.GHF.1/060922/Ci.2','info','printer-fill',1,5,5,'2022-09-11 08:18:28','2022-09-11 08:18:28'),(694,'Add UV Reject','Tambah UV Reject By Product, Product: Kacang','success','plus',1,5,5,'2022-09-11 08:34:10','2022-09-11 08:34:10'),(695,'Add UV Reject','Tambah UV Reject By Product, Product: Meses','success','plus',1,5,5,'2022-09-11 08:34:10','2022-09-11 08:34:10'),(696,'Update Sorting Reject','Update Sortir Reject By Product, Product: Kacang','warning','edit',1,5,5,'2022-09-11 08:34:10','2022-09-11 08:34:10'),(697,'Update Sorting Reject','Update Sortir Reject By Product, Product: Meses','warning','edit',1,5,5,'2022-09-11 08:34:10','2022-09-11 08:34:10'),(698,'Update Cutting Reject','Update Cutting Reject By Product, Product: Kacang','warning','edit',1,5,5,'2022-09-11 08:34:10','2022-09-11 08:34:10'),(699,'Update Cutting Reject','Update Cutting Reject By Product, Product: Meses','warning','edit',1,5,5,'2022-09-11 08:34:10','2022-09-11 08:34:10'),(700,'Print UV Reject','Print UV Reject By Product, Product: Kacang - Label: Z.KAC.GHF.1/060922/Ci.2','info','printer-fill',1,5,5,'2022-09-11 08:34:10','2022-09-11 08:34:10'),(701,'Print UV Reject','Print UV Reject By Product, Product: Meses - Label: Z.MES.GHF.1/060922/Ci.2','info','printer-fill',1,5,5,'2022-09-11 08:34:10','2022-09-11 08:34:10'),(702,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 1-2','info','printer-fill',1,5,5,'2022-09-11 08:34:13','2022-09-11 08:34:13'),(703,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 82-83','info','printer-fill',1,5,5,'2022-09-11 08:36:19','2022-09-11 08:36:19'),(704,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 82-83','info','printer-fill',1,5,5,'2022-09-11 08:42:39','2022-09-11 08:42:39'),(705,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 82-83','info','printer-fill',1,5,5,'2022-09-11 08:43:32','2022-09-11 08:43:32'),(706,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 82-83','info','printer-fill',1,5,5,'2022-09-11 08:43:47','2022-09-11 08:43:47'),(707,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 82-83','info','printer-fill',1,5,5,'2022-09-11 08:43:49','2022-09-11 08:43:49'),(708,'Add UV Reject','Tambah UV Reject By Product, Product: Kacang','success','plus',1,5,5,'2022-09-11 08:44:28','2022-09-11 08:44:28'),(709,'Add UV Reject','Tambah UV Reject By Product, Product: Meses','success','plus',1,5,5,'2022-09-11 08:44:28','2022-09-11 08:44:28'),(710,'Update Sorting Reject','Update Sortir Reject By Product, Product: Kacang','warning','edit',1,5,5,'2022-09-11 08:44:28','2022-09-11 08:44:28'),(711,'Update Sorting Reject','Update Sortir Reject By Product, Product: Meses','warning','edit',1,5,5,'2022-09-11 08:44:28','2022-09-11 08:44:28'),(712,'Update Cutting Reject','Update Cutting Reject By Product, Product: Kacang','warning','edit',1,5,5,'2022-09-11 08:44:28','2022-09-11 08:44:28'),(713,'Update Cutting Reject','Update Cutting Reject By Product, Product: Meses','warning','edit',1,5,5,'2022-09-11 08:44:28','2022-09-11 08:44:28'),(714,'Print UV Reject','Print UV Reject By Product, Product: Kacang - Label: Z.KAC.GHF.1/060922/Ci.2','info','printer-fill',1,5,5,'2022-09-11 08:44:29','2022-09-11 08:44:29'),(715,'Print UV Reject','Print UV Reject By Product, Product: Meses - Label: Z.MES.GHF.1/060922/Ci.2','info','printer-fill',1,5,5,'2022-09-11 08:44:29','2022-09-11 08:44:29'),(716,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 1-2','info','printer-fill',1,5,5,'2022-09-11 08:44:30','2022-09-11 08:44:30'),(717,'Add UV Reject','Tambah UV Reject By Product, Product: Kacang','success','plus',1,5,5,'2022-09-11 08:47:35','2022-09-11 08:47:35'),(718,'Add UV Reject','Tambah UV Reject By Product, Product: Meses','success','plus',1,5,5,'2022-09-11 08:47:35','2022-09-11 08:47:35'),(719,'Update Sorting Reject','Update Sortir Reject By Product, Product: Kacang','warning','edit',1,5,5,'2022-09-11 08:47:35','2022-09-11 08:47:35'),(720,'Update Sorting Reject','Update Sortir Reject By Product, Product: Meses','warning','edit',1,5,5,'2022-09-11 08:47:35','2022-09-11 08:47:35'),(721,'Update Cutting Reject','Update Cutting Reject By Product, Product: Kacang','warning','edit',1,5,5,'2022-09-11 08:47:35','2022-09-11 08:47:35'),(722,'Update Cutting Reject','Update Cutting Reject By Product, Product: Meses','warning','edit',1,5,5,'2022-09-11 08:47:35','2022-09-11 08:47:35'),(723,'Print UV Reject','Print UV Reject By Product, Product: Kacang - Label: Z.KAC.GHF.1/060922/Ci.2','info','printer-fill',1,5,5,'2022-09-11 08:47:35','2022-09-11 08:47:35'),(724,'Print UV Reject','Print UV Reject By Product, Product: Meses - Label: Z.MES.GHF.1/060922/Ci.2','info','printer-fill',1,5,5,'2022-09-11 08:47:35','2022-09-11 08:47:35'),(725,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 1-2','info','printer-fill',1,5,5,'2022-09-11 08:47:37','2022-09-11 08:47:37'),(726,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 86-87','info','printer-fill',1,5,5,'2022-09-11 08:47:51','2022-09-11 08:47:51'),(727,'Save Reprocess Reject','Simpan Reproses Reject Berhasil - X.KUE.GHF.1 - 1 - Meses','warning','edit',1,5,5,'2022-09-11 13:20:47','2022-09-11 13:20:47'),(728,'Update Sorting','Update Sortir - X.KAY.EFT.1 - Kulit','warning','edit',1,5,5,'2022-09-11 18:16:37','2022-09-11 18:16:37'),(729,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Kulit','danger','trash',1,5,5,'2022-09-11 18:16:38','2022-09-11 18:16:38'),(730,'Simpan Ultraviolet','Simpan Ultraviolet - Kulit - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-11 18:17:02','2022-09-11 18:17:02'),(731,'Update Sorting','Update Sortir - X.KAY.EFT.1 - Ss','warning','edit',1,5,5,'2022-09-11 18:17:08','2022-09-11 18:17:08'),(732,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Ss','danger','trash',1,5,5,'2022-09-11 18:17:08','2022-09-11 18:17:08'),(733,'Update Sorting','Update Sortir - X.KAY.EFT.1 - Ab','warning','edit',1,5,5,'2022-09-11 18:25:45','2022-09-11 18:25:45'),(734,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Ab','danger','trash',1,5,5,'2022-09-11 18:25:45','2022-09-11 18:25:45'),(735,'Update Sorting','Update Sortir - X.KAY.EFT.1 - Kulit','warning','edit',1,5,5,'2022-09-11 18:26:01','2022-09-11 18:26:01'),(736,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Kulit','danger','trash',1,5,5,'2022-09-11 18:26:01','2022-09-11 18:26:01'),(737,'Add UV Reject','Tambah UV Reject By Product, Product: Bwp','success','plus',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(738,'Add UV Reject','Tambah UV Reject By Product, Product: Debu','success','plus',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(739,'Add UV Reject','Tambah UV Reject By Product, Product: Jamur','success','plus',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(740,'Add UV Reject','Tambah UV Reject By Product, Product: Kulit Tempel','success','plus',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(741,'Add UV Reject','Tambah UV Reject By Product, Product: Pala Utuh','success','plus',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(742,'Add UV Reject','Tambah UV Reject By Product, Product: Pala Utuh','success','plus',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(743,'Add UV Reject','Tambah UV Reject By Product, Product: Bwp','success','plus',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(744,'Update Sorting Reject','Update Sortir Reject By Product, Product: Bwp','warning','edit',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(745,'Update Sorting Reject','Update Sortir Reject By Product, Product: Debu','warning','edit',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(746,'Update Sorting Reject','Update Sortir Reject By Product, Product: Jamur','warning','edit',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(747,'Update Sorting Reject','Update Sortir Reject By Product, Product: Kulit Tempel','warning','edit',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(748,'Update Sorting Reject','Update Sortir Reject By Product, Product: Pala Utuh','warning','edit',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(749,'Update Sorting Reject','Update Sortir Reject By Product, Product: Pala Utuh','warning','edit',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(750,'Update Sorting Reject','Update Sortir Reject By Product, Product: Bwp','warning','edit',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(751,'Update Cutting Reject','Update Cutting Reject By Product, Product: Bwp','warning','edit',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(752,'Update Cutting Reject','Update Cutting Reject By Product, Product: Debu','warning','edit',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(753,'Update Cutting Reject','Update Cutting Reject By Product, Product: Jamur','warning','edit',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(754,'Update Cutting Reject','Update Cutting Reject By Product, Product: Kulit Tempel','warning','edit',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(755,'Update Cutting Reject','Update Cutting Reject By Product, Product: Pala Utuh','warning','edit',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(756,'Update Cutting Reject','Update Cutting Reject By Product, Product: Pala Utuh','warning','edit',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(757,'Update Cutting Reject','Update Cutting Reject By Product, Product: Bwp','warning','edit',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(758,'Print UV Reject','Print UV Reject By Product, Product: Bwp - Label: Z.BWP.EFT.1/040922/Ai.1','info','printer-fill',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(759,'Print UV Reject','Print UV Reject By Product, Product: Debu - Label: Z.DEB.EFT.1/040922/Ai.1','info','printer-fill',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(760,'Print UV Reject','Print UV Reject By Product, Product: Jamur - Label: Z.JAM.EFT.1/040922/Ai.1','info','printer-fill',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(761,'Print UV Reject','Print UV Reject By Product, Product: Kulit Tempel - Label: Z.KT.EFT.1/040922/Ai.1','info','printer-fill',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(762,'Print UV Reject','Print UV Reject By Product, Product: Pala Utuh - Label: Z.PU.EFT.1/040922/Ai.1','info','printer-fill',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(763,'Print UV Reject','Print UV Reject By Product, Product: Pala Utuh - Label: Z.PU.EFT.1/040922/Ai.1','info','printer-fill',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(764,'Print UV Reject','Print UV Reject By Product, Product: Bwp - Label: Z.BWP.EFT.1/040922/Ai.1','info','printer-fill',1,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(765,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KAY.EFT.1, No Karung 1-2-3-4-5-6-6','info','printer-fill',1,5,5,'2022-09-11 18:31:11','2022-09-11 18:31:11'),(766,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KAY.EFT.1, No Karung 89-90-91-92-93-94-95','info','printer-fill',1,5,5,'2022-09-11 18:31:42','2022-09-11 18:31:42'),(767,'Simpan Ultraviolet','Simpan Ultraviolet - Ab - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-11 18:35:16','2022-09-11 18:35:16'),(768,'Simpan Ultraviolet','Simpan Ultraviolet - Kulit - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-11 18:35:29','2022-09-11 18:35:29'),(769,'Update Sorting','Update Sortir - X.KAY.EFT.1 - Kulit','warning','edit',1,5,5,'2022-09-11 18:35:47','2022-09-11 18:35:47'),(770,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Kulit','danger','trash',1,5,5,'2022-09-11 18:35:47','2022-09-11 18:35:47'),(771,'Update Sorting','Update Sortir - X.KUE.GHF.1 - Cokelat','warning','edit',1,5,5,'2022-09-11 18:38:18','2022-09-11 18:38:18'),(772,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - Cokelat','danger','trash',1,5,5,'2022-09-11 18:38:18','2022-09-11 18:38:18'),(773,'Update Sorting','Update Sortir - X.KUE.GHF.1 - Strawberry','warning','edit',1,5,5,'2022-09-11 18:38:21','2022-09-11 18:38:21'),(774,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - Strawberry','danger','trash',1,5,5,'2022-09-11 18:38:21','2022-09-11 18:38:21'),(775,'Simpan Ultraviolet','Simpan Ultraviolet - Cokelat - X.KUE.GHF.1 - 1','success','plus',1,5,5,'2022-09-11 18:40:13','2022-09-11 18:40:13'),(776,'Update Sorting','Update Sortir - X.KUE.GHF.1 - Cokelat','warning','edit',1,5,5,'2022-09-11 18:40:25','2022-09-11 18:40:25'),(777,'Delete Ultraviolet','Delete Ultraviolet - X.KUE.GHF.1 - Cokelat','danger','trash',1,5,5,'2022-09-11 18:40:25','2022-09-11 18:40:25'),(778,'Update Sorting','Update Sortir - X.KUE.GHF.1 - 1 - Meses','warning','edit',1,5,5,'2022-09-12 05:35:17','2022-09-12 05:35:17'),(779,'Delete Reprocess','Delete Reproses - X.KUE.GHF.1 - 1 - Meses','danger','trash',1,5,5,'2022-09-12 05:35:17','2022-09-12 05:35:17'),(780,'Add Reprocess Reject','Tambah Reproses Reject - X.KUE.GHF.1 - 1 - Meses','success','plus',1,5,5,'2022-09-12 05:36:48','2022-09-12 05:36:48'),(781,'Update Sorting Reject','Update Sortir Reject - X.KUE.GHF.1 - 1 - Meses','warning','edit',1,5,5,'2022-09-12 05:36:48','2022-09-12 05:36:48'),(782,'Save Reprocess Reject','Simpan Reproses Reject Berhasil - X.KUE.GHF.1 - 1 - Meses','warning','edit',1,5,5,'2022-09-12 05:38:43','2022-09-12 05:38:43'),(783,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 05:54:25','2022-09-12 05:54:25'),(784,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 05:54:25','2022-09-12 05:54:25'),(785,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 05:54:25','2022-09-12 05:54:25'),(786,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 05:58:39','2022-09-12 05:58:39'),(787,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 05:58:39','2022-09-12 05:58:39'),(788,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 05:58:39','2022-09-12 05:58:39'),(789,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 05:58:40','2022-09-12 05:58:40'),(790,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 05:58:40','2022-09-12 05:58:40'),(791,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 05:58:40','2022-09-12 05:58:40'),(792,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Cokelat','danger','trash',1,5,5,'2022-09-12 05:59:16','2022-09-12 05:59:16'),(793,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Strawberry','danger','trash',1,5,5,'2022-09-12 05:59:19','2022-09-12 05:59:19'),(794,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Cokelat','danger','trash',1,5,5,'2022-09-12 05:59:22','2022-09-12 05:59:22'),(795,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Strawberry','danger','trash',1,5,5,'2022-09-12 05:59:25','2022-09-12 05:59:25'),(796,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 2 - Cokelat','success','plus',1,5,5,'2022-09-12 05:59:39','2022-09-12 05:59:39'),(797,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 2 - Strawberry','success','plus',1,5,5,'2022-09-12 05:59:39','2022-09-12 05:59:39'),(798,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 2','warning','edit',1,5,5,'2022-09-12 05:59:39','2022-09-12 05:59:39'),(799,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 2 - Cokelat','success','plus',1,5,5,'2022-09-12 05:59:40','2022-09-12 05:59:40'),(800,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 2 - Strawberry','success','plus',1,5,5,'2022-09-12 05:59:40','2022-09-12 05:59:40'),(801,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 2','warning','edit',1,5,5,'2022-09-12 05:59:40','2022-09-12 05:59:40'),(802,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 2 - Strawberry','danger','trash',1,5,5,'2022-09-12 05:59:49','2022-09-12 05:59:49'),(803,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 2 - Cokelat','danger','trash',1,5,5,'2022-09-12 05:59:55','2022-09-12 05:59:55'),(804,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 2 - Strawberry','danger','trash',1,5,5,'2022-09-12 05:59:58','2022-09-12 05:59:58'),(805,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 2 - Cokelat','danger','trash',1,5,5,'2022-09-12 06:00:01','2022-09-12 06:00:01'),(806,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:01:23','2022-09-12 06:01:23'),(807,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:01:23','2022-09-12 06:01:23'),(808,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:01:23','2022-09-12 06:01:23'),(809,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:01:24','2022-09-12 06:01:24'),(810,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:01:24','2022-09-12 06:01:24'),(811,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:01:24','2022-09-12 06:01:24'),(812,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Strawberry','danger','trash',1,5,5,'2022-09-12 06:02:28','2022-09-12 06:02:28'),(813,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Cokelat','danger','trash',1,5,5,'2022-09-12 06:02:33','2022-09-12 06:02:33'),(814,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Strawberry','danger','trash',1,5,5,'2022-09-12 06:02:36','2022-09-12 06:02:36'),(815,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Cokelat','danger','trash',1,5,5,'2022-09-12 06:02:39','2022-09-12 06:02:39'),(816,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:02:51','2022-09-12 06:02:51'),(817,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:02:51','2022-09-12 06:02:51'),(818,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:02:51','2022-09-12 06:02:51'),(819,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:02:58','2022-09-12 06:02:58'),(820,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:02:58','2022-09-12 06:02:58'),(821,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:02:58','2022-09-12 06:02:58'),(822,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Strawberry','danger','trash',1,5,5,'2022-09-12 06:03:09','2022-09-12 06:03:09'),(823,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Cokelat','danger','trash',1,5,5,'2022-09-12 06:03:17','2022-09-12 06:03:17'),(824,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Cokelat','danger','trash',1,5,5,'2022-09-12 06:03:21','2022-09-12 06:03:21'),(825,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Strawberry','danger','trash',1,5,5,'2022-09-12 06:03:24','2022-09-12 06:03:24'),(826,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:04:28','2022-09-12 06:04:28'),(827,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:04:28','2022-09-12 06:04:28'),(828,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:04:28','2022-09-12 06:04:28'),(829,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Strawberry','danger','trash',1,5,5,'2022-09-12 06:06:53','2022-09-12 06:06:53'),(830,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Cokelat','danger','trash',1,5,5,'2022-09-12 06:06:58','2022-09-12 06:06:58'),(831,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:07:04','2022-09-12 06:07:04'),(832,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:07:04','2022-09-12 06:07:04'),(833,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:07:04','2022-09-12 06:07:04'),(834,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Cokelat','danger','trash',1,5,5,'2022-09-12 06:07:25','2022-09-12 06:07:25'),(835,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Strawberry','danger','trash',1,5,5,'2022-09-12 06:07:28','2022-09-12 06:07:28'),(836,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:09:10','2022-09-12 06:09:10'),(837,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:09:10','2022-09-12 06:09:10'),(838,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:09:10','2022-09-12 06:09:10'),(839,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:09:17','2022-09-12 06:09:17'),(840,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:09:17','2022-09-12 06:09:17'),(841,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:09:17','2022-09-12 06:09:17'),(842,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Strawberry','danger','trash',1,5,5,'2022-09-12 06:09:21','2022-09-12 06:09:21'),(843,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Cokelat','danger','trash',1,5,5,'2022-09-12 06:09:24','2022-09-12 06:09:24'),(844,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Strawberry','danger','trash',1,5,5,'2022-09-12 06:09:29','2022-09-12 06:09:29'),(845,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Cokelat','danger','trash',1,5,5,'2022-09-12 06:09:32','2022-09-12 06:09:32'),(846,'Add Reprocess Reject','Tambah Reproses Reject - X.KUE.GHF.1 - 1 - Kacang','success','plus',1,5,5,'2022-09-12 06:11:50','2022-09-12 06:11:50'),(847,'Update Sorting Reject','Update Sortir Reject - X.KUE.GHF.1 - 1 - Kacang','warning','edit',1,5,5,'2022-09-12 06:11:50','2022-09-12 06:11:50'),(848,'Save Reprocess Reject','Simpan Reproses Reject Berhasil - X.KUE.GHF.1 - 1 - Kacang','warning','edit',1,5,5,'2022-09-12 06:11:59','2022-09-12 06:11:59'),(849,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:12:38','2022-09-12 06:12:38'),(850,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:12:38','2022-09-12 06:12:38'),(851,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:12:38','2022-09-12 06:12:38'),(852,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:12:39','2022-09-12 06:12:39'),(853,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:12:39','2022-09-12 06:12:39'),(854,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:12:39','2022-09-12 06:12:39'),(855,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:12:44','2022-09-12 06:12:44'),(856,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:12:44','2022-09-12 06:12:44'),(857,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:12:44','2022-09-12 06:12:44'),(858,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:15:18','2022-09-12 06:15:18'),(859,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:15:18','2022-09-12 06:15:18'),(860,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:15:18','2022-09-12 06:15:18'),(861,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:15:23','2022-09-12 06:15:23'),(862,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:15:23','2022-09-12 06:15:23'),(863,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:15:23','2022-09-12 06:15:23'),(864,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Cokelat','danger','trash',1,5,5,'2022-09-12 06:15:31','2022-09-12 06:15:31'),(865,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Cokelat','danger','trash',1,5,5,'2022-09-12 06:15:35','2022-09-12 06:15:35'),(866,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Strawberry','danger','trash',1,5,5,'2022-09-12 06:15:41','2022-09-12 06:15:41'),(867,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Strawberry','danger','trash',1,5,5,'2022-09-12 06:15:47','2022-09-12 06:15:47'),(868,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:18:39','2022-09-12 06:18:39'),(869,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:18:39','2022-09-12 06:18:39'),(870,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:18:39','2022-09-12 06:18:39'),(871,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:18:44','2022-09-12 06:18:44'),(872,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:18:44','2022-09-12 06:18:44'),(873,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:18:44','2022-09-12 06:18:44'),(874,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Strawberry','danger','trash',1,5,5,'2022-09-12 06:18:57','2022-09-12 06:18:57'),(875,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Cokelat','danger','trash',1,5,5,'2022-09-12 06:19:01','2022-09-12 06:19:01'),(876,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Cokelat','danger','trash',1,5,5,'2022-09-12 06:20:34','2022-09-12 06:20:34'),(877,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Strawberry','danger','trash',1,5,5,'2022-09-12 06:20:38','2022-09-12 06:20:38'),(878,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Cokelat','danger','trash',1,5,5,'2022-09-12 06:20:43','2022-09-12 06:20:43'),(879,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Strawberry','danger','trash',1,5,5,'2022-09-12 06:20:45','2022-09-12 06:20:45'),(880,'Add Sorting Finish','Tambah By Product (Sortir) - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:20:50','2022-09-12 06:20:50'),(881,'Add Sorting Finish','Tambah By Product (Sortir) - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:20:50','2022-09-12 06:20:50'),(882,'Update Cracking','Update Cracking - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:20:50','2022-09-12 06:20:50'),(883,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:20:58','2022-09-12 06:20:58'),(884,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:20:58','2022-09-12 06:20:58'),(885,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:20:58','2022-09-12 06:20:58'),(886,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:22:25','2022-09-12 06:22:25'),(887,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:22:25','2022-09-12 06:22:25'),(888,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:22:26','2022-09-12 06:22:26'),(889,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:22:44','2022-09-12 06:22:44'),(890,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:22:44','2022-09-12 06:22:44'),(891,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:22:44','2022-09-12 06:22:44'),(892,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:22:46','2022-09-12 06:22:46'),(893,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:22:46','2022-09-12 06:22:46'),(894,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:22:46','2022-09-12 06:22:46'),(895,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:32:17','2022-09-12 06:32:17'),(896,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:32:17','2022-09-12 06:32:17'),(897,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:32:17','2022-09-12 06:32:17'),(898,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 1 - Cokelat','warning','edit',1,5,5,'2022-09-12 06:39:56','2022-09-12 06:39:56'),(899,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 1 - Strawberry','warning','edit',1,5,5,'2022-09-12 06:40:04','2022-09-12 06:40:04'),(900,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Strawberry','danger','trash',1,5,5,'2022-09-12 06:48:40','2022-09-12 06:48:40'),(901,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Cokelat','danger','trash',1,5,5,'2022-09-12 06:48:43','2022-09-12 06:48:43'),(902,'Add Reprocess Reject','Tambah Reproses Reject - X.KUE.GHF.1 - 1 - Kacang','success','plus',1,5,5,'2022-09-12 06:49:15','2022-09-12 06:49:15'),(903,'Update Sorting Reject','Update Sortir Reject - X.KUE.GHF.1 - 1 - Kacang','warning','edit',1,5,5,'2022-09-12 06:49:15','2022-09-12 06:49:15'),(904,'Save Reprocess Reject','Simpan Reproses Reject Berhasil - X.KUE.GHF.1 - 1 - Kacang','warning','edit',1,5,5,'2022-09-12 06:49:28','2022-09-12 06:49:28'),(905,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:50:11','2022-09-12 06:50:11'),(906,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:50:11','2022-09-12 06:50:11'),(907,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:50:11','2022-09-12 06:50:11'),(908,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Strawberry','danger','trash',1,5,5,'2022-09-12 06:50:41','2022-09-12 06:50:41'),(909,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Cokelat','danger','trash',1,5,5,'2022-09-12 06:50:50','2022-09-12 06:50:50'),(910,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:52:04','2022-09-12 06:52:04'),(911,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:52:04','2022-09-12 06:52:04'),(912,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:52:04','2022-09-12 06:52:04'),(913,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Strawberry','danger','trash',1,5,5,'2022-09-12 06:53:20','2022-09-12 06:53:20'),(914,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Cokelat','danger','trash',1,5,5,'2022-09-12 06:53:24','2022-09-12 06:53:24'),(915,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:54:00','2022-09-12 06:54:00'),(916,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:54:00','2022-09-12 06:54:00'),(917,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:54:00','2022-09-12 06:54:00'),(918,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Strawberry','danger','trash',1,5,5,'2022-09-12 06:54:16','2022-09-12 06:54:16'),(919,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Cokelat','danger','trash',1,5,5,'2022-09-12 06:54:19','2022-09-12 06:54:19'),(920,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 06:55:36','2022-09-12 06:55:36'),(921,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 06:55:36','2022-09-12 06:55:36'),(922,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 06:55:36','2022-09-12 06:55:36'),(923,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Kacang','success','plus',1,5,5,'2022-09-12 07:01:51','2022-09-12 07:01:51'),(924,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Meses','success','plus',1,5,5,'2022-09-12 07:01:51','2022-09-12 07:01:51'),(925,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 07:01:51','2022-09-12 07:01:51'),(926,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Kacang','danger','trash',1,5,5,'2022-09-12 07:03:35','2022-09-12 07:03:35'),(927,'Delete Sortir','Delete Sortir - X.KUE.GHF.1 - 1 - Meses','danger','trash',1,5,5,'2022-09-12 07:03:39','2022-09-12 07:03:39'),(928,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Kacang','success','plus',1,5,5,'2022-09-12 07:04:52','2022-09-12 07:04:52'),(929,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Meses','success','plus',1,5,5,'2022-09-12 07:04:52','2022-09-12 07:04:52'),(930,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 07:04:52','2022-09-12 07:04:52'),(931,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 1 - Kacang','warning','edit',1,5,5,'2022-09-12 07:06:07','2022-09-12 07:06:07'),(932,'Add Reprocess Reject','Tambah Reproses Reject - X.KUE.GHF.1 - 1 - Kacang','success','plus',1,5,5,'2022-09-12 07:34:01','2022-09-12 07:34:01'),(933,'Update Sorting Reject','Update Sortir Reject - X.KUE.GHF.1 - 1 - Kacang','warning','edit',1,5,5,'2022-09-12 07:34:01','2022-09-12 07:34:01'),(934,'Add Reprocess Reject','Tambah Reproses Reject - X.KUE.GHF.1 - 1 - Kacang','success','plus',1,5,5,'2022-09-12 07:48:55','2022-09-12 07:48:55'),(935,'Update Sorting Reject','Update Sortir Reject - X.KUE.GHF.1 - 1 - Kacang','warning','edit',1,5,5,'2022-09-12 07:48:55','2022-09-12 07:48:55'),(936,'Update Sorting','Update Sortir - X.KUE.GHF.1 - 1 - Kacang','warning','edit',1,5,5,'2022-09-12 07:49:49','2022-09-12 07:49:49'),(937,'Delete Reprocess','Delete Reproses - X.KUE.GHF.1 - 1 - Kacang','danger','trash',1,5,5,'2022-09-12 07:49:49','2022-09-12 07:49:49'),(938,'Add Reprocess Reject','Tambah Reproses Reject - X.KUE.GHF.1 - 1 - Kacang','success','plus',1,5,5,'2022-09-12 07:50:18','2022-09-12 07:50:18'),(939,'Update Sorting Reject','Update Sortir Reject - X.KUE.GHF.1 - 1 - Kacang','warning','edit',1,5,5,'2022-09-12 07:50:18','2022-09-12 07:50:18'),(940,'Update Sorting','Update Sortir - X.KUE.GHF.1 - 1 - Kacang','warning','edit',1,5,5,'2022-09-12 07:57:54','2022-09-12 07:57:54'),(941,'Delete Reprocess','Delete Reproses - X.KUE.GHF.1 - 1 - Kacang','danger','trash',1,5,5,'2022-09-12 07:57:54','2022-09-12 07:57:54'),(942,'Add Reprocess Reject','Tambah Reproses Reject - X.KUE.GHF.1 - 1 - Kacang','success','plus',1,5,5,'2022-09-12 07:59:30','2022-09-12 07:59:30'),(943,'Update Sorting Reject','Update Sortir Reject - X.KUE.GHF.1 - 1 - Kacang','warning','edit',1,5,5,'2022-09-12 07:59:30','2022-09-12 07:59:30'),(944,'Save Reprocess Reject','Simpan Reproses Reject Berhasil - X.KUE.GHF.1 - 1 - Kacang','warning','edit',1,5,5,'2022-09-12 08:00:25','2022-09-12 08:00:25'),(945,'Update Sorting','Update Sortir - X.KUE.GHF.1 - 1 - Kacang','warning','edit',1,5,5,'2022-09-12 08:00:57','2022-09-12 08:00:57'),(946,'Delete Reprocess','Delete Reproses - X.KUE.GHF.1 - 1 - Kacang','danger','trash',1,5,5,'2022-09-12 08:00:57','2022-09-12 08:00:57'),(947,'Add Reprocess Reject','Tambah Reproses Reject - X.KUE.GHF.1 - 1 - Kacang','success','plus',1,5,5,'2022-09-12 08:01:05','2022-09-12 08:01:05'),(948,'Update Sorting Reject','Update Sortir Reject - X.KUE.GHF.1 - 1 - Kacang','warning','edit',1,5,5,'2022-09-12 08:01:05','2022-09-12 08:01:05'),(949,'Add Reprocess Reject','Tambah Reproses Reject - X.KUE.GHF.1 - 1 - Kacang','success','plus',1,5,5,'2022-09-12 08:01:06','2022-09-12 08:01:06'),(950,'Update Sorting Reject','Update Sortir Reject - X.KUE.GHF.1 - 1 - Kacang','warning','edit',1,5,5,'2022-09-12 08:01:06','2022-09-12 08:01:06'),(951,'Update Sorting','Update Sortir - X.KUE.GHF.1 - 1 - Kacang','warning','edit',1,5,5,'2022-09-12 08:01:14','2022-09-12 08:01:14'),(952,'Delete Reprocess','Delete Reproses - X.KUE.GHF.1 - 1 - Kacang','danger','trash',1,5,5,'2022-09-12 08:01:14','2022-09-12 08:01:14'),(953,'Save Reprocess Reject','Simpan Reproses Reject Berhasil - X.KUE.GHF.1 - 1 - Kacang','warning','edit',1,5,5,'2022-09-12 08:01:20','2022-09-12 08:01:20'),(954,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 08:09:02','2022-09-12 08:09:02'),(955,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 08:09:02','2022-09-12 08:09:02'),(956,'Update Reprocess','Update Reproses - X.KUE.GHF.1 - 1','warning','edit',1,5,5,'2022-09-12 08:09:02','2022-09-12 08:09:02'),(957,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 1 - Strawberry','warning','edit',1,5,5,'2022-09-12 08:29:29','2022-09-12 08:29:29'),(958,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 1 - Cokelat','warning','edit',1,5,5,'2022-09-12 08:29:37','2022-09-12 08:29:37'),(959,'Add Cutting Finish','Tambah Cutting Finish - X.KUE.GHF.1 - 1 - Cokelat','success','plus',1,5,5,'2022-09-12 08:30:00','2022-09-12 08:30:00'),(960,'Add Cutting Finish','Tambah Cutting Finish - X.KUE.GHF.1 - 1 - Strawberry','success','plus',1,5,5,'2022-09-12 08:30:00','2022-09-12 08:30:00'),(961,'Update Sorting Finish','Update Sortir Finish - X.KUE.GHF.1 - 1 - Cokelat','warning','edit',1,5,5,'2022-09-12 08:30:00','2022-09-12 08:30:00'),(962,'Update Sorting Finish','Update Sortir Finish - X.KUE.GHF.1 - 1 - Strawberry','warning','edit',1,5,5,'2022-09-12 08:30:00','2022-09-12 08:30:00'),(963,'Add Reprocess Reject','Tambah Reproses Reject - X.KUE.GHF.1 - 1 - Kacang','success','plus',1,5,5,'2022-09-12 08:36:59','2022-09-12 08:36:59'),(964,'Update Sorting Reject','Update Sortir Reject - X.KUE.GHF.1 - 1 - Kacang','warning','edit',1,5,5,'2022-09-12 08:36:59','2022-09-12 08:36:59'),(965,'Simpan Ultraviolet','Simpan Ultraviolet - Cokelat - X.KUE.GHF.1 - 1','success','plus',1,5,5,'2022-09-12 08:43:39','2022-09-12 08:43:39'),(966,'Simpan Ultraviolet','Simpan Ultraviolet - Strawberry - X.KUE.GHF.1 - 1','success','plus',1,5,5,'2022-09-12 08:43:50','2022-09-12 08:43:50'),(967,'Update UV Finish','Update UV Finish By Product, Product: Cokelat - Label: Y.COK.GHF.1/060922/Ci.2','warning','edit',1,5,5,'2022-09-12 08:44:20','2022-09-12 08:44:20'),(968,'Update UV Finish','Update UV Finish By Product, Product: Strawberry - Label: Y.STR.GHF.1/060922/Ci.2','warning','edit',1,5,5,'2022-09-12 08:44:20','2022-09-12 08:44:20'),(969,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label Y.COK.GHF.1/060922/Ci.2, 1 Karung.','info','printer-fill',1,5,5,'2022-09-12 08:44:22','2022-09-12 08:44:22'),(970,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label Y.STR.GHF.1/060922/Ci.2, 1 Karung.','info','printer-fill',1,5,5,'2022-09-12 08:44:22','2022-09-12 08:44:22'),(971,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 1-2-86-87','info','printer-fill',1,5,5,'2022-09-12 08:44:40','2022-09-12 08:44:40'),(972,'Update UV Finish','Update UV Finish By Product, Product: Cokelat - Label: Y.COK.GHF.1/060922/Ci.2','warning','edit',1,5,5,'2022-09-12 17:05:36','2022-09-12 17:05:36'),(973,'Update UV Finish','Update UV Finish By Product, Product: Strawberry - Label: Y.STR.GHF.1/060922/Ci.2','warning','edit',1,5,5,'2022-09-12 17:05:36','2022-09-12 17:05:36'),(974,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label Y.COK.GHF.1/060922/Ci.2, 2 Karung.','info','printer-fill',1,5,5,'2022-09-12 17:05:38','2022-09-12 17:05:38'),(975,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label Y.STR.GHF.1/060922/Ci.2, 2 Karung.','info','printer-fill',1,5,5,'2022-09-12 17:05:38','2022-09-12 17:05:38'),(976,'Add UV Reject','Tambah UV Reject By Product, Product: Kacang','success','plus',1,5,5,'2022-09-12 17:25:18','2022-09-12 17:25:18'),(977,'Add UV Reject','Tambah UV Reject By Product, Product: Meses','success','plus',1,5,5,'2022-09-12 17:25:18','2022-09-12 17:25:18'),(978,'Update Sorting Reject','Update Sortir Reject By Product, Product: Kacang','warning','edit',1,5,5,'2022-09-12 17:25:18','2022-09-12 17:25:18'),(979,'Update Sorting Reject','Update Sortir Reject By Product, Product: Meses','warning','edit',1,5,5,'2022-09-12 17:25:18','2022-09-12 17:25:18'),(980,'Update Cutting Reject','Update Cutting Reject By Product, Product: Kacang','warning','edit',1,5,5,'2022-09-12 17:25:18','2022-09-12 17:25:18'),(981,'Update Cutting Reject','Update Cutting Reject By Product, Product: Meses','warning','edit',1,5,5,'2022-09-12 17:25:18','2022-09-12 17:25:18'),(982,'Print UV Reject','Print UV Reject By Product, Product: Kacang - Label: Z.KAC.GHF.1/060922/Ci.2','info','printer-fill',1,5,5,'2022-09-12 17:25:18','2022-09-12 17:25:18'),(983,'Print UV Reject','Print UV Reject By Product, Product: Meses - Label: Z.MES.GHF.1/060922/Ci.2','info','printer-fill',1,5,5,'2022-09-12 17:25:18','2022-09-12 17:25:18'),(984,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 1-2','info','printer-fill',1,5,5,'2022-09-12 17:25:20','2022-09-12 17:25:20'),(985,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 1 - Meses','warning','edit',1,5,5,'2022-09-12 17:31:44','2022-09-12 17:31:44'),(986,'Add UV Reject','Tambah UV Reject By Product, Product: Kacang','success','plus',1,5,5,'2022-09-12 17:32:04','2022-09-12 17:32:04'),(987,'Add UV Reject','Tambah UV Reject By Product, Product: Meses','success','plus',1,5,5,'2022-09-12 17:32:04','2022-09-12 17:32:04'),(988,'Update Sorting Reject','Update Sortir Reject By Product, Product: Kacang','warning','edit',1,5,5,'2022-09-12 17:32:04','2022-09-12 17:32:04'),(989,'Update Sorting Reject','Update Sortir Reject By Product, Product: Meses','warning','edit',1,5,5,'2022-09-12 17:32:04','2022-09-12 17:32:04'),(990,'Update Cutting Reject','Update Cutting Reject By Product, Product: Kacang','warning','edit',1,5,5,'2022-09-12 17:32:04','2022-09-12 17:32:04'),(991,'Update Cutting Reject','Update Cutting Reject By Product, Product: Meses','warning','edit',1,5,5,'2022-09-12 17:32:04','2022-09-12 17:32:04'),(992,'Print UV Reject','Print UV Reject By Product, Product: Kacang - Label: Z.KAC.GHF.1/060922/Ci.2','info','printer-fill',1,5,5,'2022-09-12 17:32:04','2022-09-12 17:32:04'),(993,'Print UV Reject','Print UV Reject By Product, Product: Meses - Label: Z.MES.GHF.1/060922/Ci.2','info','printer-fill',1,5,5,'2022-09-12 17:32:04','2022-09-12 17:32:04'),(994,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 1-2','info','printer-fill',1,5,5,'2022-09-12 17:32:06','2022-09-12 17:32:06'),(995,'Update UV Finish','Update UV Finish By Product, Product: Cokelat - Label: Y.COK.GHF.1/060922/Ci.2','warning','edit',1,5,5,'2022-09-12 17:36:03','2022-09-12 17:36:03'),(996,'Update UV Finish','Update UV Finish By Product, Product: Strawberry - Label: Y.STR.GHF.1/060922/Ci.2','warning','edit',1,5,5,'2022-09-12 17:36:03','2022-09-12 17:36:03'),(997,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label Y.COK.GHF.1/060922/Ci.2, 2 Karung.','info','printer-fill',1,5,5,'2022-09-12 17:36:05','2022-09-12 17:36:05'),(998,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label Y.STR.GHF.1/060922/Ci.2, 2 Karung.','info','printer-fill',1,5,5,'2022-09-12 17:36:05','2022-09-12 17:36:05'),(999,'Print Reject Ultraviolet','Print Reject Ultraviolet - Label X.KUE.GHF.1, No Karung 1-1','info','printer-fill',1,5,5,'2022-09-12 18:00:55','2022-09-12 18:00:55'),(1000,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Cokelat, Label Y.COK.GHF.1/060922/Ci.2, 2 Karung.','info','printer-fill',1,5,5,'2022-09-12 18:09:42','2022-09-12 18:09:42'),(1001,'Print Finish Ultraviolet','Print Finish Ultraviolet - By Product Strawberry, Label Y.STR.GHF.1/060922/Ci.2, 2 Karung.','info','printer-fill',1,5,5,'2022-09-12 18:09:42','2022-09-12 18:09:42');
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
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `label_details`
--

LOCK TABLES `label_details` WRITE;
/*!40000 ALTER TABLE `label_details` DISABLE KEYS */;
INSERT INTO `label_details` VALUES (1,1,1,62.00,0.50,61.50,'X.KAY.EFT.1/1','XKAYEFT11',1,5,5,'2022-09-04 07:01:47','2022-09-04 07:09:50'),(2,1,2,63.00,0.50,62.50,'X.KAY.EFT.1/2','XKAYEFT12',1,5,5,'2022-09-04 07:01:56','2022-09-04 07:09:59'),(3,1,3,48.00,0.50,47.50,'X.KAY.EFT.1/3','XKAYEFT13',1,5,5,'2022-09-04 07:02:06','2022-09-04 07:10:02'),(9,1,4,67.00,0.50,66.50,'X.KAY.EFT.1/4','XKAYEFT14',1,1,1,'2022-09-05 12:24:52','2022-09-05 12:27:58'),(10,1,5,53.00,0.50,52.50,'X.KAY.EFT.1/5','XKAYEFT15',1,1,1,'2022-09-05 12:26:47','2022-09-05 12:28:00'),(11,1,6,42.00,0.50,41.50,'X.KAY.EFT.1/6','XKAYEFT16',1,1,1,'2022-09-05 12:26:54','2022-09-05 12:28:02'),(12,3,1,50.00,0.30,49.70,'X.KUE.GHF.1/1','XKUEGHF11',1,1,1,'2022-09-06 09:22:19','2022-09-06 09:23:56'),(13,3,2,60.00,0.30,59.70,'X.KUE.GHF.1/2','XKUEGHF12',1,1,1,'2022-09-06 09:22:31','2022-09-06 09:23:59'),(14,3,3,70.00,0.30,69.70,'X.KUE.GHF.1/3','XKUEGHF13',1,1,1,'2022-09-06 09:22:39','2022-09-06 09:24:01'),(15,3,4,80.00,0.30,79.70,'X.KUE.GHF.1/4','XKUEGHF14',1,1,1,'2022-09-06 09:22:46','2022-09-06 09:24:04'),(16,3,5,90.00,0.30,89.70,'X.KUE.GHF.1/5','XKUEGHF15',1,1,1,'2022-09-06 09:22:54','2022-09-06 09:24:05'),(17,3,6,40.00,0.30,39.70,'X.KUE.GHF.1/6','XKUEGHF16',1,1,1,'2022-09-06 09:23:07','2022-09-06 09:24:17');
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `labels`
--

LOCK TABLES `labels` WRITE;
/*!40000 ALTER TABLE `labels` DISABLE KEYS */;
INSERT INTO `labels` VALUES (1,'X.KAY.EFT.1','XKAYEFT1',100,'1',1,1,1,5,5,'2022-09-04 07:01:16','2022-09-04 07:01:16'),(3,'X.KUE.GHF.1','XKUEGHF1',500,'1',4,4,1,1,1,'2022-09-06 09:22:06','2022-09-06 09:22:06'),(4,'X.CLU.EFT.34534','XCLUEFT34534',10,'34534',3,1,1,5,5,'2022-09-08 16:51:17','2022-09-08 16:51:17');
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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lines`
--

LOCK TABLES `lines` WRITE;
/*!40000 ALTER TABLE `lines` DISABLE KEYS */;
INSERT INTO `lines` VALUES (9,'A',1,5,5,'2022-09-08 17:52:22','2022-09-08 17:52:22'),(10,'B',1,5,5,'2022-09-08 17:52:25','2022-09-08 17:52:25'),(11,'C',1,5,5,'2022-09-08 17:52:27','2022-09-08 17:52:27');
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `menu_accesses`
--

LOCK TABLES `menu_accesses` WRITE;
/*!40000 ALTER TABLE `menu_accesses` DISABLE KEYS */;
INSERT INTO `menu_accesses` VALUES (1,'Supervisor','SUP','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2022-09-07 14:45:29','2022-09-07 14:45:29'),(2,'Super Admin','SA','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2022-09-07 14:45:29','2022-09-07 14:45:29'),(3,'Finance','FIN','Kedatangan Bahan Baku',1,1,1,'2022-09-07 14:45:29','2022-09-07 14:45:29'),(4,'finance','FIN','Kedatangan Bahan Baku',0,5,5,'2022-09-08 14:33:10','2022-09-08 17:20:30');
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
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_resets_table',1),(3,'2014_10_12_200000_add_two_factor_columns_to_users_table',1),(4,'2019_08_19_000000_create_failed_jobs_table',1),(5,'2019_12_14_000001_create_personal_access_tokens_table',1),(6,'2022_03_30_122740_create_activity_log_table',1),(7,'2022_03_30_122741_add_event_column_to_activity_log_table',1),(8,'2022_03_30_122742_add_batch_uuid_column_to_activity_log_table',1),(9,'2022_07_17_161027_create_labels_table',1),(10,'2022_07_17_161046_create_label_details_table',1),(11,'2022_07_17_161305_create_websites_table',1),(12,'2022_07_17_161312_create_raw_materials_table',1),(13,'2022_07_17_161321_create_productions_table',1),(14,'2022_07_17_161353_create_transactions_table',1),(15,'2022_07_17_161412_create_suppliers_table',1),(16,'2022_07_17_161449_create_reports_table',1),(17,'2022_07_17_161507_create_crackings_table',1),(18,'2022_07_17_161536_create_histories_table',1),(19,'2022_07_17_161543_create_menu_accesses_table',1),(20,'2022_07_22_003213_create_production_details_table',1),(21,'2022_08_09_223450_create_sack_weights_table',1),(22,'2022_08_12_220044_create_pre_crackings_table',1),(23,'2022_08_12_220136_create_share_lines_table',1),(24,'2022_08_19_182812_create_sortings_table',1),(25,'2022_08_19_182904_create_cuttings_table',1),(26,'2022_08_19_183026_create_work_in_progress_table',1),(27,'2022_08_19_183108_create_rapid_tests_table',1),(28,'2022_08_19_183333_create_ultraviolets_table',1),(29,'2022_08_30_232512_create_reprocesses_table',1),(30,'2022_08_30_232645_create_pallet_productions_table',1),(31,'2022_08_30_232725_create_pallet_warehouses_table',1),(32,'2022_09_07_203812_create_shifts_table',1),(33,'2022_09_07_203908_create_lines_table',1),(34,'2022_09_07_204017_create_methal_detectors_table',1),(35,'2022_09_07_204123_create_rackings_table',1);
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pallet_productions`
--

LOCK TABLES `pallet_productions` WRITE;
/*!40000 ALTER TABLE `pallet_productions` DISABLE KEYS */;
INSERT INTO `pallet_productions` VALUES (2,'P/1',1000,1,5,5,'2022-09-07 19:09:26','2022-09-07 19:09:26');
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
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `production_details`
--

LOCK TABLES `production_details` WRITE;
/*!40000 ALTER TABLE `production_details` DISABLE KEYS */;
INSERT INTO `production_details` VALUES (4,2,1,1,60.00,0.50,61.50,59.50,2.00,1,5,5,'2022-09-04 07:09:50','2022-09-04 07:10:29'),(5,2,1,2,61.00,0.50,62.50,60.50,2.00,1,5,5,'2022-09-04 07:09:59','2022-09-04 07:10:35'),(6,2,1,3,45.00,0.50,47.50,44.50,3.00,1,5,5,'2022-09-04 07:10:02','2022-09-04 07:10:41'),(7,2,1,4,64.00,0.50,66.50,63.50,3.00,1,1,1,'2022-09-05 12:27:58','2022-09-05 12:28:21'),(8,2,1,5,52.00,0.50,52.50,51.50,1.00,1,1,1,'2022-09-05 12:28:00','2022-09-05 12:28:26'),(9,2,1,6,41.00,0.50,41.50,40.50,1.00,1,1,1,'2022-09-05 12:28:02','2022-09-05 12:28:31'),(10,4,3,1,48.00,0.30,49.70,47.70,2.00,1,1,1,'2022-09-06 09:23:56','2022-09-06 09:24:28'),(11,4,3,2,58.00,0.30,59.70,57.70,2.00,1,1,1,'2022-09-06 09:23:59','2022-09-06 09:24:32'),(12,4,3,3,68.00,0.30,69.70,67.70,2.00,1,1,1,'2022-09-06 09:24:01','2022-09-06 09:24:36'),(13,4,3,4,78.00,0.30,79.70,77.70,2.00,1,1,1,'2022-09-06 09:24:04','2022-09-06 09:24:39'),(14,4,3,5,87.00,0.30,89.70,86.70,3.00,1,1,1,'2022-09-06 09:24:05','2022-09-06 09:24:45'),(15,4,3,6,37.00,0.30,39.70,36.70,3.00,1,1,1,'2022-09-06 09:24:17','2022-09-06 09:24:53');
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `productions`
--

LOCK TABLES `productions` WRITE;
/*!40000 ALTER TABLE `productions` DISABLE KEYS */;
INSERT INTO `productions` VALUES (2,'2022-09-05',1,1,7,1,1,1,'2022-09-05 12:27:20','2022-09-05 12:28:39'),(4,'2022-09-06',3,2,6,1,1,1,'2022-09-06 09:23:45','2022-09-06 09:24:14'),(5,'2022-09-08',1,1,23423,1,5,5,'2022-09-08 16:46:12','2022-09-08 16:46:12');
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
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `raw_materials`
--

LOCK TABLES `raw_materials` WRITE;
/*!40000 ALTER TABLE `raw_materials` DISABLE KEYS */;
INSERT INTO `raw_materials` VALUES (1,1,'KAY','Kayu','Ab,Ss,Kulit,Kulit Tempel,Pala Utuh,Bwp,Jamur,Debu',1,5,5,'2022-09-04 07:00:50','2022-09-04 07:00:50'),(2,2,'CLS','Clovess','Cloves Stemps, Cloves Hpl,Cloves Abcd, Cloves Ss,Cloves Baru',0,1,1,'2022-09-05 12:03:56','2022-09-05 12:04:33'),(3,3,'CLU','Cloves Unggul','Cloves Herbal,Cloves Ijo,Cloves Bersih',1,1,1,'2022-09-05 12:14:53','2022-09-05 12:14:53'),(4,4,'KUE','Kue Bolu','Cokelat,Strawberry,Kacang,Meses',1,1,1,'2022-09-06 09:21:54','2022-09-06 09:21:54'),(5,5,'TST','Test','TES 1,TES,TES 2,TESSS,YA',0,5,5,'2022-09-08 13:23:40','2022-09-08 14:17:11'),(6,6,'GTSTSTG','Coba Ganteng Beut','Coba 1,GTG,BEUT BGD,HAHA,WKWK',0,5,5,'2022-09-08 13:48:29','2022-09-08 14:17:07'),(7,7,'KPI','Kopi','wb,bb,sb,pala utuh,kopi jawa',0,5,5,'2022-09-08 14:01:02','2022-09-08 14:17:03'),(8,8,'PC','Komponen Pc','coba 1,      ram,dram,case cpu,processor intel,processor amd',0,5,5,'2022-09-08 14:16:44','2022-09-08 14:16:59'),(9,9,'UOI','Coba Whitespaces','White Spaces,Multi White Spaces,Multi,SINGLE,HAHA',0,5,5,'2022-09-08 14:19:35','2022-09-08 17:05:05'),(10,10,'WRKHWJEHR','Wejrhkwe Hwkejrhwkjerhkwjer Werwerwe','Werw Ewer,R,WE,W,ER,WER,R',0,5,5,'2022-09-08 17:04:55','2022-09-08 17:05:02'),(11,11,'TL','Asjd Asdjh','Produk 1,Produkk 2,PROD',1,5,5,'2022-09-09 07:03:36','2022-09-09 07:03:36'),(12,12,'UP','Uppokok E','Produk 1,Produk 2,Produk 3',1,5,5,'2022-09-09 07:17:20','2022-09-09 07:17:20'),(13,13,'TOPM','Aksjd','Produk 1,Produk 2,White Space',1,5,5,'2022-09-09 07:24:43','2022-09-09 07:24:43'),(14,14,'TOPAO','Asdkj Sdf Asd',',,',1,5,5,'2022-09-09 07:27:28','2022-09-09 07:27:28'),(15,15,'TOPJ','Troit Rt Rrt',',Produk 1,Proddd Kks,',1,5,5,'2022-09-09 07:27:59','2022-09-09 07:27:59'),(16,16,'COBA123423434O5P','Coba 345345345',',YA',1,5,5,'2022-09-09 09:19:34','2022-09-09 09:52:23'),(17,17,'COBAA','Satu 12',',,Uu 2,AS,YU,',1,5,5,'2022-09-09 09:19:59','2022-09-09 09:53:51'),(18,18,'2K3J','2L3Lkld','',1,5,5,'2022-09-09 09:20:47','2022-09-09 09:20:47'),(19,19,'COBA2','Isi 2',',Isi 2',1,5,5,'2022-09-09 09:21:45','2022-09-09 09:21:45'),(20,20,'KOD','Kode 1','Prodkk 1',1,5,5,'2022-09-09 09:23:39','2022-09-09 09:23:39'),(21,21,'KOD44','Kode 2','',1,5,5,'2022-09-09 09:24:59','2022-09-09 09:24:59'),(22,22,'ASDK','Aksjdkasd Jaskdjaks',',Prod 1',1,5,5,'2022-09-09 09:29:41','2022-09-09 09:29:41'),(23,23,'QLWJELQKW','Alkjdk Kasjd',',Qkwje,Qwlekqw 1',1,5,5,'2022-09-09 09:30:11','2022-09-09 09:30:11'),(24,24,'KLJWEQLWJE','Qlkwjeklq Qlwkejlq','Asdas Asd',1,5,5,'2022-09-09 09:30:58','2022-09-09 09:30:58'),(25,25,'LKQWJE','Kljasdk Asdlkj','Jaskdj Kdj',1,5,5,'2022-09-09 09:31:23','2022-09-09 09:31:23'),(26,26,'LAST','Last Standing',',Wk,Wk Wk,WK,,',1,5,5,'2022-09-09 09:34:03','2022-09-09 09:57:21'),(27,27,'KLJ','Lkl Asdkl','Jh Jhshd Jsdh,COBA,COBOL',1,5,5,'2022-09-09 09:58:14','2022-09-09 09:59:22');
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
) ENGINE=InnoDB AUTO_INCREMENT=67 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reprocesses`
--

LOCK TABLES `reprocesses` WRITE;
/*!40000 ALTER TABLE `reprocesses` DISABLE KEYS */;
INSERT INTO `reprocesses` VALUES (59,4,3,6,1,'Kacang',8.00,1.00,7.00,2.00,1,1,1,0,2,5,5,'2022-09-12 06:49:15','2022-09-12 07:04:52'),(64,4,3,6,1,'Kacang',7.00,1.00,6.00,3.00,2,1,0,0,2,5,5,'2022-09-12 08:01:05','2022-09-12 08:09:02'),(66,4,3,6,1,'Kacang',0.00,0.00,0.00,0.00,2,NULL,NULL,0,2,5,5,'2022-09-12 08:36:59','2022-09-12 08:36:59');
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
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sack_weights`
--

LOCK TABLES `sack_weights` WRITE;
/*!40000 ALTER TABLE `sack_weights` DISABLE KEYS */;
INSERT INTO `sack_weights` VALUES (1,0.00,1,5,5,'2022-09-04 07:01:28','2022-09-04 07:01:28'),(2,0.50,1,5,5,'2022-09-04 07:01:42','2022-09-04 07:01:42'),(3,0.90,0,1,1,'2022-09-05 12:04:54','2022-09-05 12:05:09'),(4,0.30,1,1,1,'2022-09-05 12:16:40','2022-09-05 12:16:40'),(5,0.25,1,5,5,'2022-09-07 15:02:56','2022-09-07 15:02:56'),(6,0.20,1,5,5,'2022-09-07 15:03:02','2022-09-07 15:03:02'),(7,0.75,1,5,5,'2022-09-07 15:03:12','2022-09-07 15:03:12'),(8,1.00,1,5,5,'2022-09-07 15:03:15','2022-09-07 15:03:15'),(9,1231231.00,1,5,5,'2022-09-08 17:16:53','2022-09-08 17:16:53');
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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `share_lines`
--

LOCK TABLES `share_lines` WRITE;
/*!40000 ALTER TABLE `share_lines` DISABLE KEYS */;
INSERT INTO `share_lines` VALUES (2,2,1,'A',1,'2,3',5,1,1,5,5,'2022-09-04 07:11:29','2022-09-04 07:11:29'),(6,4,3,'C',1,'2,3',5,2,1,1,1,'2022-09-06 09:25:59','2022-09-06 09:25:59'),(7,5,1,'B',1,'2',5,6,1,5,5,'2022-09-08 19:30:09','2022-09-08 19:30:09');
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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shifts`
--

LOCK TABLES `shifts` WRITE;
/*!40000 ALTER TABLE `shifts` DISABLE KEYS */;
INSERT INTO `shifts` VALUES (6,'Shift 1','12:30:00','01:00:00',1,5,5,'2022-09-07 19:00:34','2022-09-07 19:00:34'),(7,'Shift 2','12:30:00','12:30:00',1,5,5,'2022-09-07 19:00:44','2022-09-07 19:00:44'),(8,'Shift 3','12:30:00','01:00:00',1,5,5,'2022-09-07 19:37:00','2022-09-07 19:37:00');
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
) ENGINE=InnoDB AUTO_INCREMENT=128 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sortings`
--

LOCK TABLES `sortings` WRITE;
/*!40000 ALTER TABLE `sortings` DISABLE KEYS */;
INSERT INTO `sortings` VALUES (4,2,1,2,1,'Ab',8.00,1.00,7.00,26.50,NULL,1,3,5,5,'2022-09-04 07:11:51','2022-09-11 18:35:16'),(5,2,1,2,1,'Ss',12.00,1.00,11.00,26.50,NULL,1,0,5,5,'2022-09-04 07:11:51','2022-09-11 18:17:08'),(6,2,1,2,1,'Kulit',14.00,1.00,13.00,26.50,NULL,1,0,5,5,'2022-09-04 07:11:51','2022-09-11 18:35:47'),(12,2,1,2,1,'Kulit Tempel',24.00,1.00,23.00,26.50,NULL,0,3,5,5,'2022-09-04 07:15:09','2022-09-11 18:31:09'),(13,2,1,2,1,'Pala Utuh',24.00,1.00,23.00,26.50,NULL,0,3,5,5,'2022-09-04 07:15:09','2022-09-11 18:31:09'),(14,2,1,2,1,'Bwp',2.00,1.00,1.00,57.50,NULL,0,3,5,5,'2022-09-04 07:15:09','2022-09-11 18:31:09'),(16,2,1,2,1,'Debu',2.00,1.00,1.00,26.50,NULL,0,3,5,5,'2022-09-04 07:15:09','2022-09-11 18:31:09'),(17,2,1,2,1,'Jamur',2.00,1.00,1.00,57.50,NULL,0,3,5,5,'2022-09-04 07:16:41','2022-09-11 18:31:09'),(18,2,1,2,2,'Ab',7.00,1.00,6.00,53.50,NULL,1,3,5,5,'2022-09-04 08:49:19','2022-09-11 18:35:16'),(19,2,1,2,2,'Ss',11.00,1.00,10.00,49.50,NULL,1,0,5,5,'2022-09-04 08:49:19','2022-09-11 18:17:08'),(20,2,1,2,2,'Kulit',13.00,1.00,12.00,47.50,NULL,1,0,5,5,'2022-09-04 08:49:19','2022-09-11 18:35:47'),(21,2,1,2,3,'Ab',15.00,1.00,14.00,27.50,NULL,1,3,1,5,'2022-09-05 12:30:40','2022-09-11 18:35:16'),(22,2,1,2,3,'Ss',23.00,1.00,22.00,27.50,NULL,1,0,1,5,'2022-09-05 12:30:40','2022-09-11 18:17:08'),(23,2,1,2,3,'Kulit',12.00,1.00,11.00,27.50,NULL,1,0,1,5,'2022-09-05 12:30:40','2022-09-11 18:35:47'),(29,2,1,2,3,'Kulit Tempel',23.00,1.00,22.00,20.50,NULL,0,3,1,5,'2022-09-05 12:36:49','2022-09-11 18:31:09'),(31,2,1,2,3,'Jamur',4.00,1.00,3.00,39.50,NULL,0,3,1,5,'2022-09-05 12:36:49','2022-09-11 18:31:09'),(32,2,1,2,3,'Debu',2.00,1.00,1.00,41.50,NULL,0,3,1,5,'2022-09-05 12:36:49','2022-09-11 18:31:09'),(33,2,1,2,3,'Bwp',21.00,1.00,20.00,22.50,NULL,0,3,1,5,'2022-09-05 12:36:49','2022-09-11 18:31:09'),(37,2,1,2,4,'Kulit Tempel',0.00,0.00,0.00,61.50,NULL,0,3,1,5,'2022-09-05 12:37:26','2022-09-11 18:31:09'),(38,2,1,2,4,'Pala Utuh',0.00,0.00,0.00,61.50,NULL,0,3,1,5,'2022-09-05 12:37:26','2022-09-11 18:31:09'),(39,2,1,2,4,'Jamur',0.00,0.00,0.00,61.50,NULL,0,3,1,5,'2022-09-05 12:37:26','2022-09-11 18:31:09'),(40,2,1,2,4,'Debu',0.00,0.00,0.00,61.50,NULL,0,3,1,5,'2022-09-05 12:37:26','2022-09-11 18:31:09'),(41,2,1,2,4,'Bwp',0.00,0.00,0.00,61.50,NULL,0,3,1,5,'2022-09-05 12:37:26','2022-09-11 18:31:09'),(42,2,1,2,3,'Pala Utuh',2.00,1.00,1.00,41.50,NULL,0,3,1,5,'2022-09-05 12:39:43','2022-09-11 18:31:09'),(43,2,1,2,4,'Ab',12.00,1.00,11.00,50.50,NULL,1,3,1,5,'2022-09-05 12:50:12','2022-09-11 18:35:16'),(44,2,1,2,4,'Ss',12.00,1.00,11.00,50.50,NULL,1,0,1,5,'2022-09-05 12:50:12','2022-09-11 18:17:08'),(45,2,1,2,4,'Kulit',12.00,1.00,11.00,50.50,NULL,1,0,1,5,'2022-09-05 12:50:12','2022-09-11 18:35:47'),(48,4,3,6,2,'Cokelat',10.00,1.00,9.00,0.00,0,1,3,1,5,'2022-09-06 09:26:22','2022-09-12 08:43:39'),(49,4,3,6,2,'Strawberry',10.00,1.00,9.00,0.00,0,1,3,1,5,'2022-09-06 09:26:22','2022-09-12 08:43:50'),(50,4,3,6,1,'Kacang',10.00,1.00,9.00,0.00,0,0,3,1,5,'2022-09-06 09:26:34','2022-09-12 17:32:04'),(51,4,3,6,1,'Meses',10.00,1.00,9.00,0.00,0,0,3,1,5,'2022-09-06 09:26:34','2022-09-12 17:32:04'),(52,4,3,6,2,'Kacang',7.00,1.00,6.00,0.00,0,0,3,1,5,'2022-09-06 09:26:40','2022-09-12 17:32:04'),(53,4,3,6,2,'Meses',7.00,1.00,6.00,0.00,0,0,3,1,5,'2022-09-06 09:26:40','2022-09-12 17:32:04'),(102,4,3,6,1,'Cokelat',10.00,1.00,9.00,0.00,0,1,3,5,5,'2022-09-12 06:20:50','2022-09-12 08:43:39'),(103,4,3,6,1,'Strawberry',10.00,1.00,9.00,0.00,0,1,3,5,5,'2022-09-12 06:20:50','2022-09-12 08:43:50'),(120,4,3,6,1,'Cokelat',8.00,1.00,7.00,38.70,1,1,1,5,5,'2022-09-12 06:55:36','2022-09-12 08:30:00'),(121,4,3,6,1,'Strawberry',8.00,1.00,7.00,38.70,1,1,1,5,5,'2022-09-12 06:55:36','2022-09-12 08:30:00'),(124,4,3,6,1,'Kacang',8.00,1.00,7.00,0.00,1,0,3,5,5,'2022-09-12 07:04:52','2022-09-12 17:32:04'),(125,4,3,6,1,'Meses',7.00,1.00,6.00,39.70,1,0,3,5,5,'2022-09-12 07:04:52','2022-09-12 17:32:04'),(126,4,3,6,1,'Cokelat',0.00,0.00,0.00,0.00,2,1,3,5,5,'2022-09-12 08:09:02','2022-09-12 08:43:39'),(127,4,3,6,1,'Strawberry',0.00,0.00,0.00,0.00,2,1,3,5,5,'2022-09-12 08:09:02','2022-09-12 08:43:50');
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `suppliers`
--

LOCK TABLES `suppliers` WRITE;
/*!40000 ALTER TABLE `suppliers` DISABLE KEYS */;
INSERT INTO `suppliers` VALUES (1,'Elfath','EFT',1,1,5,5,'2022-09-04 06:59:23','2022-09-04 06:59:23'),(2,'Kahitnaa','KHT',2,0,1,1,'2022-09-05 12:02:08','2022-09-05 12:02:23'),(3,'Joko','JKO',3,1,1,1,'2022-09-05 12:15:18','2022-09-05 12:15:18'),(4,'Ghofur','GHF',4,1,1,1,'2022-09-06 09:21:27','2022-09-06 09:21:27'),(5,'Jkqwhek Jqwhek H Q Wjkheqkjwhekqjwhek Jh H H Qjkwehqkwje','ASDJKHAKSJD',5,0,5,5,'2022-09-08 14:25:27','2022-09-08 14:25:45');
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
  `produk_bahan_baku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `berat_bruto_ultraviolet` double(10,2) NOT NULL,
  `berat_keranjang_ultraviolet` double(10,2) NOT NULL,
  `berat_netto_ultraviolet` double(10,2) NOT NULL,
  `susut_ultraviolet` double(10,2) NOT NULL,
  `status_sorting` int(11) NOT NULL,
  `status_final` int(11) DEFAULT NULL,
  `total_berat` double(10,2) DEFAULT NULL,
  `ketentuan_karung` double(10,2) DEFAULT NULL,
  `hasil_bagi_karung` double(10,2) DEFAULT NULL,
  `sisa_hasil_berat` double(10,2) DEFAULT NULL,
  `label_ultraviolet` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_ultraviolet_barcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=105 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ultraviolets`
--

LOCK TABLES `ultraviolets` WRITE;
/*!40000 ALTER TABLE `ultraviolets` DISABLE KEYS */;
INSERT INTO `ultraviolets` VALUES (89,2,1,2,1,'Bwp',0.00,0.00,0.00,0.00,0,0,21.00,0.00,0.00,0.00,'Z.BWP.EFT.1/040922/Ai.1','ZBWPEFT1040922Ai1',0,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(90,2,1,2,1,'Debu',0.00,0.00,0.00,0.00,0,0,2.00,0.00,0.00,0.00,'Z.DEB.EFT.1/040922/Ai.1','ZDEBEFT1040922Ai1',0,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(91,2,1,2,1,'Jamur',0.00,0.00,0.00,0.00,0,0,4.00,0.00,0.00,0.00,'Z.JAM.EFT.1/040922/Ai.1','ZJAMEFT1040922Ai1',0,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(92,2,1,2,1,'Kulit Tempel',0.00,0.00,0.00,0.00,0,0,45.00,0.00,0.00,0.00,'Z.KT.EFT.1/040922/Ai.1','ZKTEFT1040922Ai1',0,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(93,2,1,2,1,'Pala Utuh',0.00,0.00,0.00,0.00,0,0,24.00,0.00,0.00,0.00,'Z.PU.EFT.1/040922/Ai.1','ZPUEFT1040922Ai1',0,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(94,2,1,2,1,'Pala Utuh',0.00,0.00,0.00,0.00,0,0,0.00,0.00,0.00,0.00,'Z.PU.EFT.1/040922/Ai.1','ZPUEFT1040922Ai1',0,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(95,2,1,2,1,'Bwp',0.00,0.00,0.00,0.00,0,0,15.60,0.00,0.00,0.00,'Z.BWP.EFT.1/040922/Ai.1','ZBWPEFT1040922Ai1',0,5,5,'2022-09-11 18:31:09','2022-09-11 18:31:09'),(96,2,1,2,1,'Ab',37.00,1.00,36.00,1.00,1,1,38.00,NULL,NULL,NULL,NULL,NULL,0,5,5,'2022-09-11 18:35:16','2022-09-11 18:35:16'),(99,4,3,6,1,'Cokelat',20.00,1.00,19.00,5.00,1,1,25.00,10.00,2.00,5.00,'Y.COK.GHF.1/060922/Ci.2','YCOKGHF1060922Ci2',0,5,5,'2022-09-12 08:43:39','2022-09-12 17:36:03'),(100,4,3,6,1,'Strawberry',23.00,1.00,22.00,2.00,1,1,25.00,10.00,2.00,5.00,'Y.STR.GHF.1/060922/Ci.2','YSTRGHF1060922Ci2',0,5,5,'2022-09-12 08:43:50','2022-09-12 17:36:03'),(103,4,3,6,1,'Kacang',0.00,0.00,0.00,0.00,0,0,22.00,0.00,0.00,0.00,'Z.KAC.GHF.1/060922/Ci.2','ZKACGHF1060922Ci2',0,5,5,'2022-09-12 17:32:04','2022-09-12 17:32:04'),(104,4,3,6,1,'Meses',0.00,0.00,0.00,0.00,0,0,21.00,0.00,0.00,0.00,'Z.MES.GHF.1/060922/Ci.2','ZMESGHF1060922Ci2',0,5,5,'2022-09-12 17:32:04','2022-09-12 17:32:04');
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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator',NULL,NULL,NULL,1,'SA','administrator@gmail.com',NULL,'$2y$10$YrQqlva7dsPat7/Y/hW1EOLiMz0YOtk.MhsmG51GlDmmignYPTdBG',NULL,NULL,NULL,1,1,NULL,'2022-09-07 14:45:28','2022-09-07 14:45:28'),(2,'Developer',NULL,NULL,NULL,1,'SA','developer@gmail.com',NULL,'$2y$10$Re4TSk5y1VeZ2Sy1UPGWy.vArDGEObkd8SjJABJ7p2LYcv.D0eMHu',NULL,NULL,NULL,2,2,NULL,'2022-09-07 14:45:28','2022-09-07 14:45:28'),(3,'Programmer',NULL,NULL,NULL,1,'SA','programmer@gmail.com',NULL,'$2y$10$ZOVSxm69cvbaUBsOh2BTJerhrU1oPiFbhyqDaqMpqKGVznHZJVCmm',NULL,NULL,NULL,3,3,NULL,'2022-09-07 14:45:28','2022-09-07 14:45:28'),(4,'User',NULL,NULL,NULL,0,'FIN','user@gmail.com',NULL,'$2y$10$/kFOTy5vWUqpH4f4IpeQx.JhuodQy70QXIuT1BWLImLXSDOpWi4ga',NULL,NULL,NULL,4,4,NULL,'2022-09-07 14:45:28','2022-09-07 14:45:28'),(5,'Akbar Bintang Mahendra',NULL,NULL,NULL,1,'SA','akbarbintangmahendra@gmail.com',NULL,'$2y$10$D5T.9Gp7QSvGeVc6ILDLyOhZFjcqGSWIjy6E0XsB9CizmS4cLC.Ey',NULL,NULL,NULL,5,5,'eTE3Voz198LRSKTQm3elaRZW5rpmPhlGwXSuSfLuqH1tHT4KDmxcEKzdJBKJ','2022-09-07 14:45:28','2022-09-07 14:45:28'),(6,'Akbar Bintang Mahendra 2389472983749283749823','+6287863385482',NULL,NULL,0,'SUP','234234234234@gmail.com',NULL,'$2y$10$GkVB0C.ZnpoxAyG59o695.FsTKfeovdJvt2fO4HXnVeR8dD2A/Amq',NULL,NULL,NULL,5,5,NULL,'2022-09-08 14:27:41','2022-09-08 14:27:41'),(7,'',NULL,NULL,NULL,0,'SUP','',NULL,'$2y$10$yeZzNZJ6vUK82OBZ9bIZA.XLSnl6wor6F5AfgU5ku7Zw7g55Out1K',NULL,NULL,NULL,5,5,NULL,'2022-09-08 17:17:21','2022-09-08 17:17:21');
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

-- Dump completed on 2022-09-13  1:14:05
