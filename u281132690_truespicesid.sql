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
INSERT INTO `crackings` VALUES (2,1,1,2,0.00,0.00,26.00,0.50,25.00,24.50,0.00,1.00,'0','0',0,5,5,'2022-09-04 07:03:18','2022-09-04 07:03:40'),(4,2,1,1,0.00,0.00,60.00,0.50,59.00,58.50,0.00,1.00,'0','0',1,5,5,'2022-09-04 07:10:29','2022-09-04 07:16:41'),(5,2,1,2,0.00,0.00,61.00,0.50,60.00,59.50,0.00,1.00,'0','0',1,5,5,'2022-09-04 07:10:35','2022-09-04 08:49:19'),(6,2,1,3,0.00,0.00,45.00,0.50,43.00,42.50,0.00,2.00,'0','0',0,5,5,'2022-09-04 07:10:41','2022-09-04 07:11:09');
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
INSERT INTO `cuttings` VALUES (4,2,1,2,1,'Kulit',12.00,1.00,11.00,-1.00,1,3,5,5,'2022-09-04 12:32:03','2022-09-05 08:40:16'),(5,2,1,2,2,'Kulit',11.00,1.00,10.00,-1.00,1,3,5,5,'2022-09-04 12:32:03','2022-09-05 08:40:16'),(6,2,1,2,1,'Bwp',0.80,0.20,0.60,-0.20,0,1,5,5,'2022-09-04 12:32:13','2022-09-04 12:32:48');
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
) ENGINE=InnoDB AUTO_INCREMENT=153 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `histories`
--

LOCK TABLES `histories` WRITE;
/*!40000 ALTER TABLE `histories` DISABLE KEYS */;
INSERT INTO `histories` VALUES (1,'Register','Pendaftaran Akun berhasil','success','user-add',1,1,1,'2022-09-04 06:58:39','2022-09-04 06:58:39'),(2,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,1,1,'2022-09-04 06:58:39','2022-09-04 06:58:39'),(3,'Register','Pendaftaran Akun berhasil','success','user-add',1,2,2,'2022-09-04 06:58:39','2022-09-04 06:58:39'),(4,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,2,2,'2022-09-04 06:58:39','2022-09-04 06:58:39'),(5,'Register','Pendaftaran Akun berhasil','success','user-add',1,3,3,'2022-09-04 06:58:39','2022-09-04 06:58:39'),(6,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,3,3,'2022-09-04 06:58:39','2022-09-04 06:58:39'),(7,'Register','Pendaftaran Akun berhasil','success','user-add',1,4,4,'2022-09-04 06:58:39','2022-09-04 06:58:39'),(8,'Unconfirm User','Akun Anda belum diverifikasi','danger','user-remove',1,4,4,'2022-09-04 06:58:39','2022-09-04 06:58:39'),(9,'Register','Pendaftaran Akun berhasil','success','user-add',1,5,5,'2022-09-04 06:58:39','2022-09-04 06:58:39'),(10,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,5,5,'2022-09-04 06:58:39','2022-09-04 06:58:39'),(11,'Logout','Logout berhasil','success','user-remove',1,5,5,'2022-09-04 06:58:41','2022-09-04 06:58:41'),(12,'Login','Login berhasil','success','user-check',1,5,5,'2022-09-04 06:58:50','2022-09-04 06:58:50'),(13,'Add Supplier','Tambah Supplier: EFT - Elfath','success','plus',1,5,5,'2022-09-04 06:59:23','2022-09-04 06:59:23'),(14,'Add Raw Materials','Tambah Bahan Baku: KAY - Kayu','success','plus',1,5,5,'2022-09-04 07:00:50','2022-09-04 07:00:50'),(15,'Add Label','Tambah Label Berhasil - X.KAY.EFT.1','success','plus',1,5,5,'2022-09-04 07:01:16','2022-09-04 07:01:16'),(16,'Add Sack Weight','Tambah Berat Sak - 0,5 Kg','success','plus',1,5,5,'2022-09-04 07:01:28','2022-09-04 07:01:28'),(17,'Add Sack Weight','Tambah Berat Sak - 0.5 Kg','success','plus',1,5,5,'2022-09-04 07:01:42','2022-09-04 07:01:42'),(18,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/1','success','plus',1,5,5,'2022-09-04 07:01:47','2022-09-04 07:01:47'),(19,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/1','warning','edit',1,5,5,'2022-09-04 07:01:53','2022-09-04 07:01:53'),(20,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/1','info','printer-fill',1,5,5,'2022-09-04 07:01:55','2022-09-04 07:01:55'),(21,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/2','success','plus',1,5,5,'2022-09-04 07:01:56','2022-09-04 07:01:56'),(22,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/2','warning','edit',1,5,5,'2022-09-04 07:02:01','2022-09-04 07:02:01'),(23,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/2','info','printer-fill',1,5,5,'2022-09-04 07:02:04','2022-09-04 07:02:04'),(24,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/3','success','plus',1,5,5,'2022-09-04 07:02:06','2022-09-04 07:02:06'),(25,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/3','warning','edit',1,5,5,'2022-09-04 07:02:11','2022-09-04 07:02:11'),(26,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/3','info','printer-fill',1,5,5,'2022-09-04 07:02:13','2022-09-04 07:02:13'),(27,'Add Transfer Production','Tambah Transfer Produksi. X.KAY.EFT.1 - 2022-09-04','success','plus',1,5,5,'2022-09-04 07:02:30','2022-09-04 07:02:30'),(28,'Add Transfer Production','Tambah Transfer Produksi - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-04 07:02:52','2022-09-04 07:02:52'),(29,'Update Label Detail','Update Label Detail - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-04 07:02:52','2022-09-04 07:02:52'),(30,'Add Transfer Production','Tambah Transfer Produksi - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-09-04 07:02:55','2022-09-04 07:02:55'),(31,'Update Label Detail','Update Label Detail - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-04 07:02:55','2022-09-04 07:02:55'),(32,'Add Transfer Production','Tambah Transfer Produksi - X.KAY.EFT.1 - 3','success','plus',1,5,5,'2022-09-04 07:02:58','2022-09-04 07:02:58'),(33,'Update Label Detail','Update Label Detail - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-04 07:02:58','2022-09-04 07:02:58'),(34,'Update Transfer Production','Update Transfer Produksi - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-04 07:03:13','2022-09-04 07:03:13'),(35,'Save Cracking','Simpan Cracking - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-04 07:03:14','2022-09-04 07:03:14'),(36,'Update Transfer Production','Update Transfer Produksi - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-04 07:03:18','2022-09-04 07:03:18'),(37,'Save Cracking','Simpan Cracking - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-09-04 07:03:18','2022-09-04 07:03:18'),(38,'Update Transfer Production','Update Transfer Produksi - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-04 07:03:24','2022-09-04 07:03:24'),(39,'Save Cracking','Simpan Cracking - X.KAY.EFT.1 - 3','success','plus',1,5,5,'2022-09-04 07:03:24','2022-09-04 07:03:24'),(40,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-04 07:03:36','2022-09-04 07:03:36'),(41,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-04 07:03:40','2022-09-04 07:03:40'),(42,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-04 07:03:44','2022-09-04 07:03:44'),(43,'Add Share Line','Tambah Share Line - X.KAY.EFT.1','success','plus',1,5,5,'2022-09-04 07:04:09','2022-09-04 07:04:09'),(44,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Ab','success','plus',1,5,5,'2022-09-04 07:04:48','2022-09-04 07:04:48'),(45,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Ss','success','plus',1,5,5,'2022-09-04 07:04:48','2022-09-04 07:04:48'),(46,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Kulit','success','plus',1,5,5,'2022-09-04 07:04:48','2022-09-04 07:04:48'),(47,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-04 07:04:48','2022-09-04 07:04:48'),(48,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/1','warning','edit',1,5,5,'2022-09-04 07:08:36','2022-09-04 07:08:36'),(49,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/1','info','printer-fill',1,5,5,'2022-09-04 07:08:39','2022-09-04 07:08:39'),(50,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/2','warning','edit',1,5,5,'2022-09-04 07:08:40','2022-09-04 07:08:40'),(51,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/2','warning','edit',1,5,5,'2022-09-04 07:08:43','2022-09-04 07:08:43'),(52,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/2','info','printer-fill',1,5,5,'2022-09-04 07:08:43','2022-09-04 07:08:43'),(53,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/3','warning','edit',1,5,5,'2022-09-04 07:08:47','2022-09-04 07:08:47'),(54,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/3','info','printer-fill',1,5,5,'2022-09-04 07:08:52','2022-09-04 07:08:52'),(55,'Add Transfer Production','Tambah Transfer Produksi. X.KAY.EFT.1 - 2022-09-04','success','plus',1,5,5,'2022-09-04 07:09:10','2022-09-04 07:09:10'),(56,'Add Transfer Production','Tambah Transfer Produksi - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-04 07:09:50','2022-09-04 07:09:50'),(57,'Update Label Detail','Update Label Detail - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-04 07:09:50','2022-09-04 07:09:50'),(58,'Add Transfer Production','Tambah Transfer Produksi - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-09-04 07:09:59','2022-09-04 07:09:59'),(59,'Update Label Detail','Update Label Detail - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-04 07:09:59','2022-09-04 07:09:59'),(60,'Add Transfer Production','Tambah Transfer Produksi - X.KAY.EFT.1 - 3','success','plus',1,5,5,'2022-09-04 07:10:02','2022-09-04 07:10:02'),(61,'Update Label Detail','Update Label Detail - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-04 07:10:02','2022-09-04 07:10:02'),(62,'Update Transfer Production','Update Transfer Produksi - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-04 07:10:29','2022-09-04 07:10:29'),(63,'Save Cracking','Simpan Cracking - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-04 07:10:29','2022-09-04 07:10:29'),(64,'Update Transfer Production','Update Transfer Produksi - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-04 07:10:35','2022-09-04 07:10:35'),(65,'Save Cracking','Simpan Cracking - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-09-04 07:10:35','2022-09-04 07:10:35'),(66,'Update Transfer Production','Update Transfer Produksi - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-04 07:10:41','2022-09-04 07:10:41'),(67,'Save Cracking','Simpan Cracking - X.KAY.EFT.1 - 3','success','plus',1,5,5,'2022-09-04 07:10:42','2022-09-04 07:10:42'),(68,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-04 07:10:54','2022-09-04 07:10:54'),(69,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-04 07:10:56','2022-09-04 07:10:56'),(70,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-04 07:11:01','2022-09-04 07:11:01'),(71,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-04 07:11:09','2022-09-04 07:11:09'),(72,'Add Share Line','Tambah Share Line - X.KAY.EFT.1','success','plus',1,5,5,'2022-09-04 07:11:29','2022-09-04 07:11:29'),(73,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Ab','success','plus',1,5,5,'2022-09-04 07:11:51','2022-09-04 07:11:51'),(74,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Ss','success','plus',1,5,5,'2022-09-04 07:11:51','2022-09-04 07:11:51'),(75,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Kulit','success','plus',1,5,5,'2022-09-04 07:11:51','2022-09-04 07:11:51'),(76,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-04 07:11:51','2022-09-04 07:11:51'),(77,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 1 - Ab','warning','edit',1,5,5,'2022-09-04 07:12:39','2022-09-04 07:12:39'),(78,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 1 - Ss','warning','edit',1,5,5,'2022-09-04 07:12:48','2022-09-04 07:12:48'),(79,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 1 - Kulit','warning','edit',1,5,5,'2022-09-04 07:12:54','2022-09-04 07:12:54'),(80,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Kulit Tempel','success','plus',1,5,5,'2022-09-04 07:13:41','2022-09-04 07:13:41'),(81,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-09-04 07:13:41','2022-09-04 07:13:41'),(82,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Bwp','success','plus',1,5,5,'2022-09-04 07:13:41','2022-09-04 07:13:41'),(83,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Jamur','success','plus',1,5,5,'2022-09-04 07:13:41','2022-09-04 07:13:41'),(84,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Debu','success','plus',1,5,5,'2022-09-04 07:13:41','2022-09-04 07:13:41'),(85,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-04 07:13:41','2022-09-04 07:13:41'),(86,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Jamur','warning','edit',1,5,5,'2022-09-04 07:14:17','2022-09-04 07:14:17'),(87,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Kulit Tempel','warning','edit',1,5,5,'2022-09-04 07:14:23','2022-09-04 07:14:23'),(88,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Debu','warning','edit',1,5,5,'2022-09-04 07:14:33','2022-09-04 07:14:33'),(89,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 1 - Jamur','danger','trash',1,5,5,'2022-09-04 07:14:45','2022-09-04 07:14:45'),(90,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 1 - Debu','danger','trash',1,5,5,'2022-09-04 07:14:49','2022-09-04 07:14:49'),(91,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 1 - Kulit Tempel','danger','trash',1,5,5,'2022-09-04 07:14:56','2022-09-04 07:14:56'),(92,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 1 - Pala Utuh','danger','trash',1,5,5,'2022-09-04 07:14:59','2022-09-04 07:14:59'),(93,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 1 - Bwp','danger','trash',1,5,5,'2022-09-04 07:15:02','2022-09-04 07:15:02'),(94,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Kulit Tempel','success','plus',1,5,5,'2022-09-04 07:15:09','2022-09-04 07:15:09'),(95,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-09-04 07:15:09','2022-09-04 07:15:09'),(96,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Bwp','success','plus',1,5,5,'2022-09-04 07:15:09','2022-09-04 07:15:09'),(97,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Jamur','success','plus',1,5,5,'2022-09-04 07:15:09','2022-09-04 07:15:09'),(98,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Debu','success','plus',1,5,5,'2022-09-04 07:15:09','2022-09-04 07:15:09'),(99,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-04 07:15:09','2022-09-04 07:15:09'),(100,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Jamur','warning','edit',1,5,5,'2022-09-04 07:15:25','2022-09-04 07:15:25'),(101,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Kulit Tempel','warning','edit',1,5,5,'2022-09-04 07:15:48','2022-09-04 07:15:48'),(102,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Debu','warning','edit',1,5,5,'2022-09-04 07:16:00','2022-09-04 07:16:00'),(103,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-09-04 07:16:14','2022-09-04 07:16:14'),(104,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 1 - Jamur','danger','trash',1,5,5,'2022-09-04 07:16:23','2022-09-04 07:16:23'),(105,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Jamur','success','plus',1,5,5,'2022-09-04 07:16:41','2022-09-04 07:16:41'),(106,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-04 07:16:41','2022-09-04 07:16:41'),(107,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Jamur','warning','edit',1,5,5,'2022-09-04 07:16:57','2022-09-04 07:16:57'),(108,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Bwp','warning','edit',1,5,5,'2022-09-04 07:17:11','2022-09-04 07:17:11'),(109,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Kulit','success','plus',1,5,5,'2022-09-04 07:19:09','2022-09-04 07:19:09'),(110,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Kulit','warning','edit',1,5,5,'2022-09-04 07:19:09','2022-09-04 07:19:09'),(111,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 1 - Kulit Tempel','success','plus',1,5,5,'2022-09-04 07:19:59','2022-09-04 07:19:59'),(112,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 1 - Bwp','success','plus',1,5,5,'2022-09-04 07:19:59','2022-09-04 07:19:59'),(113,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Kulit Tempel','warning','edit',1,5,5,'2022-09-04 07:19:59','2022-09-04 07:19:59'),(114,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Bwp','warning','edit',1,5,5,'2022-09-04 07:19:59','2022-09-04 07:19:59'),(115,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 1 - Kulit','warning','edit',1,5,5,'2022-09-04 07:20:14','2022-09-04 07:20:14'),(116,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KAY.EFT.1 - 1 - Kulit Tempel','warning','edit',1,5,5,'2022-09-04 07:20:23','2022-09-04 07:20:23'),(117,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KAY.EFT.1 - 1 - Bwp','warning','edit',1,5,5,'2022-09-04 07:20:44','2022-09-04 07:20:44'),(118,'Add Share Line','Tambah Share Line - X.KAY.EFT.1','success','plus',1,5,5,'2022-09-04 07:32:15','2022-09-04 07:32:15'),(119,'Add Share Line','Tambah Share Line - X.KAY.EFT.1','success','plus',1,5,5,'2022-09-04 07:32:16','2022-09-04 07:32:16'),(120,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 2 - Ab','success','plus',1,5,5,'2022-09-04 08:49:19','2022-09-04 08:49:19'),(121,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 2 - Ss','success','plus',1,5,5,'2022-09-04 08:49:19','2022-09-04 08:49:19'),(122,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 2 - Kulit','success','plus',1,5,5,'2022-09-04 08:49:19','2022-09-04 08:49:19'),(123,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-04 08:49:19','2022-09-04 08:49:19'),(124,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 2 - Ab','warning','edit',1,5,5,'2022-09-04 08:49:45','2022-09-04 08:49:45'),(125,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 2 - Ss','warning','edit',1,5,5,'2022-09-04 08:49:53','2022-09-04 08:49:53'),(126,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 2 - Kulit','warning','edit',1,5,5,'2022-09-04 08:49:59','2022-09-04 08:49:59'),(127,'Delete Share Line','Hapus Share Line Berhasil - Line A, Label X.KAY.EFT.1','danger','trash',1,5,5,'2022-09-04 12:11:57','2022-09-04 12:11:57'),(128,'Delete Share Line','Hapus Share Line Berhasil - Line A, Label X.KAY.EFT.1','danger','trash',1,5,5,'2022-09-04 12:12:03','2022-09-04 12:12:03'),(129,'Delete Share Line','Hapus Share Line Berhasil - Line A, Label X.KAY.EFT.1','danger','trash',1,5,5,'2022-09-04 12:13:34','2022-09-04 12:13:34'),(130,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Kulit','warning','edit',1,5,5,'2022-09-04 12:30:45','2022-09-04 12:30:45'),(131,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 1 - Kulit','danger','trash',1,5,5,'2022-09-04 12:30:45','2022-09-04 12:30:45'),(132,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - ','warning','edit',1,5,5,'2022-09-04 12:30:46','2022-09-04 12:30:46'),(133,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Kulit Tempel','warning','edit',1,5,5,'2022-09-04 12:30:54','2022-09-04 12:30:54'),(134,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 1 - Kulit Tempel','danger','trash',1,5,5,'2022-09-04 12:30:54','2022-09-04 12:30:54'),(135,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Bwp','warning','edit',1,5,5,'2022-09-04 12:30:57','2022-09-04 12:30:57'),(136,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 1 - Bwp','danger','trash',1,5,5,'2022-09-04 12:30:57','2022-09-04 12:30:57'),(137,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Kulit','success','plus',1,5,5,'2022-09-04 12:32:03','2022-09-04 12:32:03'),(138,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 2 - Kulit','success','plus',1,5,5,'2022-09-04 12:32:03','2022-09-04 12:32:03'),(139,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Kulit','warning','edit',1,5,5,'2022-09-04 12:32:03','2022-09-04 12:32:03'),(140,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 2 - Kulit','warning','edit',1,5,5,'2022-09-04 12:32:03','2022-09-04 12:32:03'),(141,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 1 - Bwp','success','plus',1,5,5,'2022-09-04 12:32:13','2022-09-04 12:32:13'),(142,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Bwp','warning','edit',1,5,5,'2022-09-04 12:32:13','2022-09-04 12:32:13'),(143,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 1 - Kulit','warning','edit',1,5,5,'2022-09-04 12:32:27','2022-09-04 12:32:27'),(144,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 2 - Kulit','warning','edit',1,5,5,'2022-09-04 12:32:35','2022-09-04 12:32:35'),(145,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KAY.EFT.1 - 1 - Bwp','warning','edit',1,5,5,'2022-09-04 12:32:48','2022-09-04 12:32:48'),(146,'Simpan Ultraviolet','Simpan Ultraviolet - Ab - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-05 07:35:42','2022-09-05 07:35:42'),(147,'Simpan Ultraviolet','Simpan Ultraviolet - Ab - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-05 08:10:20','2022-09-05 08:10:20'),(148,'Simpan Ultraviolet','Simpan Ultraviolet - Ss - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-05 08:30:54','2022-09-05 08:30:54'),(149,'Simpan Ultraviolet','Simpan Ultraviolet - Kulit - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-05 08:32:43','2022-09-05 08:32:43'),(150,'Simpan Ultraviolet','Simpan Ultraviolet - Ab - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-05 08:36:17','2022-09-05 08:36:17'),(151,'Simpan Ultraviolet','Simpan Ultraviolet - Kulit - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-09-05 08:40:16','2022-09-05 08:40:16'),(152,'Simpan Ultraviolet','Simpan Ultraviolet - Ss - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-05 18:05:33','2022-09-05 18:05:33');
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `label_details`
--

LOCK TABLES `label_details` WRITE;
/*!40000 ALTER TABLE `label_details` DISABLE KEYS */;
INSERT INTO `label_details` VALUES (1,1,1,62.00,0.50,61.50,'X.KAY.EFT.1/1','XKAYEFT11',1,5,5,'2022-09-04 07:01:47','2022-09-04 07:09:50'),(2,1,2,63.00,0.50,62.50,'X.KAY.EFT.1/2','XKAYEFT12',1,5,5,'2022-09-04 07:01:56','2022-09-04 07:09:59'),(3,1,3,48.00,0.50,47.50,'X.KAY.EFT.1/3','XKAYEFT13',1,5,5,'2022-09-04 07:02:06','2022-09-04 07:10:02');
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
INSERT INTO `labels` VALUES (1,'X.KAY.EFT.1','XKAYEFT1',100,'1',1,1,1,5,5,'2022-09-04 07:01:16','2022-09-04 07:01:16');
/*!40000 ALTER TABLE `labels` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `management`
--

DROP TABLE IF EXISTS `management`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `management` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `management`
--

LOCK TABLES `management` WRITE;
/*!40000 ALTER TABLE `management` DISABLE KEYS */;
/*!40000 ALTER TABLE `management` ENABLE KEYS */;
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
INSERT INTO `menu_accesses` VALUES (1,'Supervisor','SUP','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2022-09-04 06:58:38','2022-09-04 06:58:38'),(2,'Super Admin','SA','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2022-09-04 06:58:38','2022-09-04 06:58:38'),(3,'Finance','FIN','Kedatangan Bahan Baku',1,1,1,'2022-09-04 06:58:38','2022-09-04 06:58:38');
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
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_resets_table',1),(3,'2014_10_12_200000_add_two_factor_columns_to_users_table',1),(4,'2019_08_19_000000_create_failed_jobs_table',1),(5,'2019_12_14_000001_create_personal_access_tokens_table',1),(6,'2022_03_30_122740_create_activity_log_table',1),(7,'2022_03_30_122741_add_event_column_to_activity_log_table',1),(8,'2022_03_30_122742_add_batch_uuid_column_to_activity_log_table',1),(9,'2022_07_17_161027_create_labels_table',1),(10,'2022_07_17_161046_create_label_details_table',1),(11,'2022_07_17_161305_create_websites_table',1),(12,'2022_07_17_161312_create_raw_materials_table',1),(13,'2022_07_17_161321_create_productions_table',1),(14,'2022_07_17_161353_create_transactions_table',1),(15,'2022_07_17_161412_create_suppliers_table',1),(16,'2022_07_17_161449_create_reports_table',1),(17,'2022_07_17_161507_create_crackings_table',1),(18,'2022_07_17_161536_create_histories_table',1),(19,'2022_07_17_161543_create_menu_accesses_table',1),(20,'2022_07_22_003213_create_production_details_table',1),(21,'2022_08_09_223450_create_sack_weights_table',1),(22,'2022_08_12_220044_create_pre_crackings_table',1),(23,'2022_08_12_220136_create_share_lines_table',1),(24,'2022_08_19_182812_create_sortings_table',1),(25,'2022_08_19_182904_create_cuttings_table',1),(26,'2022_08_19_183026_create_work_in_progress_table',1),(27,'2022_08_19_183108_create_rapid_tests_table',1),(28,'2022_08_19_183333_create_ultraviolets_table',1),(29,'2022_08_30_232512_create_reprocesses_table',1),(30,'2022_08_30_232607_create_management_table',1),(31,'2022_08_30_232645_create_pallet_productions_table',1),(32,'2022_08_30_232725_create_pallet_warehouses_table',1);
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
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pallet_productions`
--

LOCK TABLES `pallet_productions` WRITE;
/*!40000 ALTER TABLE `pallet_productions` DISABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `production_details`
--

LOCK TABLES `production_details` WRITE;
/*!40000 ALTER TABLE `production_details` DISABLE KEYS */;
INSERT INTO `production_details` VALUES (4,2,1,1,60.00,0.50,61.50,59.50,2.00,1,5,5,'2022-09-04 07:09:50','2022-09-04 07:10:29'),(5,2,1,2,61.00,0.50,62.50,60.50,2.00,1,5,5,'2022-09-04 07:09:59','2022-09-04 07:10:35'),(6,2,1,3,45.00,0.50,47.50,44.50,3.00,1,5,5,'2022-09-04 07:10:02','2022-09-04 07:10:41');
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `productions`
--

LOCK TABLES `productions` WRITE;
/*!40000 ALTER TABLE `productions` DISABLE KEYS */;
INSERT INTO `productions` VALUES (2,'2022-09-04',1,1,3,1,5,5,'2022-09-04 07:09:10','2022-09-04 07:09:10');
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
INSERT INTO `raw_materials` VALUES (1,1,'KAY','Kayu','Ab,Ss,Kulit,Kulit Tempel,Pala Utuh,Bwp,Jamur,Debu',1,5,5,'2022-09-04 07:00:50','2022-09-04 07:00:50');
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
  `status_sorting` int(11) NOT NULL,
  `label_reproses` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_reproses_barcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sack_weights`
--

LOCK TABLES `sack_weights` WRITE;
/*!40000 ALTER TABLE `sack_weights` DISABLE KEYS */;
INSERT INTO `sack_weights` VALUES (1,0.00,1,5,5,'2022-09-04 07:01:28','2022-09-04 07:01:28'),(2,0.50,1,5,5,'2022-09-04 07:01:42','2022-09-04 07:01:42');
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
INSERT INTO `share_lines` VALUES (2,2,1,'A',1,'2,3',5,1,1,5,5,'2022-09-04 07:11:29','2022-09-04 07:11:29');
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
  `produk_bahan_baku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sortings`
--

LOCK TABLES `sortings` WRITE;
/*!40000 ALTER TABLE `sortings` DISABLE KEYS */;
INSERT INTO `sortings` VALUES (4,2,1,2,1,'Ab',8.00,1.00,7.00,26.50,1,3,5,5,'2022-09-04 07:11:51','2022-09-05 08:36:17'),(5,2,1,2,1,'Ss',12.00,1.00,11.00,26.50,1,3,5,5,'2022-09-04 07:11:51','2022-09-05 18:05:33'),(6,2,1,2,1,'Kulit',14.00,1.00,13.00,26.50,1,3,5,5,'2022-09-04 07:11:51','2022-09-05 08:40:16'),(12,2,1,2,1,'Kulit Tempel',24.00,1.00,23.00,26.50,0,0,5,5,'2022-09-04 07:15:09','2022-09-04 12:30:54'),(13,2,1,2,1,'Pala Utuh',24.00,1.00,23.00,26.50,0,0,5,5,'2022-09-04 07:15:09','2022-09-04 07:16:41'),(14,2,1,2,1,'Bwp',2.00,1.00,1.00,57.50,0,1,5,5,'2022-09-04 07:15:09','2022-09-04 12:32:13'),(16,2,1,2,1,'Debu',2.00,1.00,1.00,26.50,0,0,5,5,'2022-09-04 07:15:09','2022-09-04 07:16:41'),(17,2,1,2,1,'Jamur',2.00,1.00,1.00,57.50,0,0,5,5,'2022-09-04 07:16:41','2022-09-04 07:16:57'),(18,2,1,2,2,'Ab',7.00,1.00,6.00,53.50,1,3,5,5,'2022-09-04 08:49:19','2022-09-05 08:36:17'),(19,2,1,2,2,'Ss',11.00,1.00,10.00,49.50,1,3,5,5,'2022-09-04 08:49:19','2022-09-05 18:05:33'),(20,2,1,2,2,'Kulit',13.00,1.00,12.00,47.50,1,3,5,5,'2022-09-04 08:49:19','2022-09-05 08:40:16');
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
INSERT INTO `suppliers` VALUES (1,'Elfath','EFT',1,1,5,5,'2022-09-04 06:59:23','2022-09-04 06:59:23');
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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ultraviolets`
--

LOCK TABLES `ultraviolets` WRITE;
/*!40000 ALTER TABLE `ultraviolets` DISABLE KEYS */;
INSERT INTO `ultraviolets` VALUES (5,2,1,2,1,'Ab',12.00,1.00,11.00,1.00,1,1,13.00,NULL,NULL,NULL,NULL,NULL,0,5,5,'2022-09-05 08:36:17','2022-09-05 08:36:17'),(6,2,1,2,2,'Kulit',20.00,1.00,19.00,1.00,1,1,21.00,NULL,NULL,NULL,NULL,NULL,0,5,5,'2022-09-05 08:40:16','2022-09-05 08:40:16'),(7,2,1,2,0,'Ss',20.00,1.00,19.00,1.00,1,1,21.00,NULL,NULL,NULL,NULL,NULL,0,5,5,'2022-09-05 18:04:55','2022-09-05 18:04:55'),(8,2,1,2,1,'Ss',20.00,1.00,19.00,1.00,1,1,21.00,NULL,NULL,NULL,NULL,NULL,0,5,5,'2022-09-05 18:05:33','2022-09-05 18:05:33');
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
INSERT INTO `users` VALUES (1,'Administrator',NULL,NULL,NULL,1,'SA','administrator@gmail.com',NULL,'$2y$10$UAc2aJHibMQHlDCV/xgG2uV7OwU.2f6hcYxm2.FtRWM36YmFE/Gsa',NULL,NULL,NULL,1,1,NULL,'2022-09-04 06:58:37','2022-09-04 06:58:37'),(2,'Developer',NULL,NULL,NULL,1,'SA','developer@gmail.com',NULL,'$2y$10$XAnOfIhDxl2kTVxftwyq9OfBLQOLRPM93JPSXOqhjjmbo3Oyx2Use',NULL,NULL,NULL,2,2,NULL,'2022-09-04 06:58:37','2022-09-04 06:58:37'),(3,'Programmer',NULL,NULL,NULL,1,'SA','programmer@gmail.com',NULL,'$2y$10$fgKWg/vaJVP9or2hfPncPueMgvdejv13bs/eUibp6BEvoVsQfQgfi',NULL,NULL,NULL,3,3,NULL,'2022-09-04 06:58:37','2022-09-04 06:58:37'),(4,'User',NULL,NULL,NULL,0,'FIN','user@gmail.com',NULL,'$2y$10$RQ7O27I.VIY6wHmzwNBxgugG/qUgfWgQLTrd7VLBWKmSI5zsXTBWy',NULL,NULL,NULL,4,4,NULL,'2022-09-04 06:58:37','2022-09-04 06:58:37'),(5,'Akbar Bintang Mahendra',NULL,NULL,NULL,1,'SA','akbarbintangmahendra@gmail.com',NULL,'$2y$10$7arU6AJTLkyna1QY5k/Tb.r5J3sVwvZzu6VjQm2MXe3B9yDOJEFSS',NULL,NULL,NULL,5,5,'tr9PKJ8NOhEnxvyS9erQWBztTATmw4gdzK19DyiGktB9VpNxgX32iwdVofE7','2022-09-04 06:58:37','2022-09-04 06:58:37');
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

-- Dump completed on 2022-09-06  1:10:04
