-- MySQL dump 10.13  Distrib 8.0.23, for Win64 (x86_64)
--
-- Host: localhost    Database: truespicesindonesia
-- ------------------------------------------------------
-- Server version	8.0.23

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_log` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `log_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint unsigned DEFAULT NULL,
  `causer_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_id` bigint unsigned DEFAULT NULL,
  `properties` json DEFAULT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `authority_product_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_pallet_production` bigint DEFAULT NULL,
  `id_authority_product_detail` bigint NOT NULL,
  `id_racking` bigint NOT NULL,
  `id_racking_detail` bigint NOT NULL,
  `id_methal_detector` bigint NOT NULL,
  `id_metal_detector_detail` bigint NOT NULL,
  `id_plug_sample` bigint NOT NULL,
  `id_plug_sample_detail` bigint NOT NULL,
  `id_ultraviolet` bigint NOT NULL,
  `status_sack` bigint NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `authority_products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_pallet_production` bigint NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `crackings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_production` bigint NOT NULL,
  `id_label` bigint NOT NULL,
  `no_bagian` bigint NOT NULL,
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
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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
INSERT INTO `crackings` VALUES (1,1,1,1,0.00,0.00,119.00,0.20,119.00,118.80,0.00,1.00,'0','0',1,5,5,'2023-01-07 01:18:59','2023-01-07 01:25:37'),(2,1,1,3,0.00,0.00,119.00,0.20,119.00,118.80,0.00,1.00,'0','0',1,5,5,'2023-01-07 01:19:09','2023-01-14 03:13:15'),(3,1,1,2,0.00,0.00,129.00,0.20,129.00,128.80,0.00,1.00,'0','0',1,5,5,'2023-01-07 01:19:16','2023-01-13 11:50:09');
/*!40000 ALTER TABLE `crackings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cuttings`
--

DROP TABLE IF EXISTS `cuttings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cuttings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_production` bigint NOT NULL,
  `id_label` bigint NOT NULL,
  `id_share_line` bigint NOT NULL,
  `no_bagian` bigint NOT NULL,
  `no_urut` bigint NOT NULL,
  `produk_bahan_baku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `berat_bruto_cutting` double(10,2) NOT NULL,
  `berat_keranjang_cutting` double(10,2) NOT NULL,
  `berat_netto_cutting` double(10,2) NOT NULL,
  `susut_cutting` double(10,2) DEFAULT NULL,
  `total_reproses` int DEFAULT NULL,
  `status_sorting` int NOT NULL,
  `finish_tracing` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reject_tracing` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cuttings`
--

LOCK TABLES `cuttings` WRITE;
/*!40000 ALTER TABLE `cuttings` DISABLE KEYS */;
INSERT INTO `cuttings` VALUES (1,1,1,1,1,1,'Nutmeg Bwp',19.00,1.00,18.00,1.00,0,1,NULL,NULL,99,5,5,'2023-01-07 01:24:08','2023-01-07 01:25:02'),(2,1,1,1,1,1,'Debu Ayakan Nutmeg Bwp',0.00,0.00,0.00,0.00,0,0,NULL,NULL,5,5,5,'2023-01-07 01:24:15','2023-01-07 01:24:15'),(3,1,1,1,1,1,'Jamur Nutmeg Bwp',0.00,0.00,0.00,1.00,0,0,NULL,NULL,6,5,5,'2023-01-07 01:24:15','2023-01-07 01:24:15'),(5,1,1,1,1,1,'Nutmeg Broken',19.00,1.00,18.00,1.00,0,1,'Nutmeg Bwp','0',3,5,5,'2023-01-07 01:25:02','2023-01-07 02:01:40'),(6,1,1,2,2,1,'Nutmeg Bwp',19.00,1.00,18.00,1.00,0,1,NULL,NULL,99,5,5,'2023-01-13 11:51:02','2023-01-13 11:51:30'),(7,1,1,2,2,1,'Debu Ayakan Nutmeg Bwp',0.00,0.00,0.00,0.00,0,0,NULL,NULL,5,5,5,'2023-01-13 11:51:19','2023-01-13 11:51:19'),(8,1,1,2,2,1,'Jamur Nutmeg Bwp',0.00,0.00,0.00,1.00,0,0,NULL,NULL,6,5,5,'2023-01-13 11:51:19','2023-01-13 11:51:19'),(9,1,1,2,2,1,'Nutmeg Broken',19.00,1.00,18.00,1.00,0,1,'Nutmeg Bwp','0',3,5,5,'2023-01-13 11:51:30','2023-01-13 11:53:09'),(10,1,1,3,3,1,'Nutmeg Bwp',19.00,1.00,18.00,1.00,0,1,NULL,NULL,99,5,5,'2023-01-14 04:22:58','2023-01-14 04:23:15'),(11,1,1,3,3,1,'Debu Ayakan Nutmeg Bwp',0.00,0.00,0.00,0.00,0,0,NULL,NULL,5,5,5,'2023-01-14 04:23:04','2023-01-14 04:23:04'),(12,1,1,3,3,1,'Jamur Nutmeg Bwp',0.00,0.00,0.00,1.00,0,0,NULL,NULL,6,5,5,'2023-01-14 04:23:04','2023-01-14 04:23:04'),(13,1,1,3,3,1,'Nutmeg Broken',19.00,1.00,18.00,1.00,0,1,'Nutmeg Bwp','0',3,5,5,'2023-01-14 04:23:15','2023-01-14 04:23:53');
/*!40000 ALTER TABLE `cuttings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `histories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name_history` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content_history` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `alert_history` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `action_history` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint NOT NULL,
  `updated_by` bigint NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=394 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `histories`
--

LOCK TABLES `histories` WRITE;
/*!40000 ALTER TABLE `histories` DISABLE KEYS */;
INSERT INTO `histories` VALUES (1,'Register','Pendaftaran Akun berhasil','success','user-add',1,1,1,'2023-01-09 15:29:24','2023-01-09 15:29:24'),(2,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,1,1,'2023-01-09 15:29:24','2023-01-09 15:29:24'),(3,'Register','Pendaftaran Akun berhasil','success','user-add',1,2,2,'2023-01-09 15:29:24','2023-01-09 15:29:24'),(4,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,2,2,'2023-01-09 15:29:24','2023-01-09 15:29:24'),(5,'Register','Pendaftaran Akun berhasil','success','user-add',1,3,3,'2023-01-09 15:29:24','2023-01-09 15:29:24'),(6,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,3,3,'2023-01-09 15:29:24','2023-01-09 15:29:24'),(7,'Register','Pendaftaran Akun berhasil','success','user-add',1,4,4,'2023-01-09 15:29:24','2023-01-09 15:29:24'),(8,'Unconfirm User','Akun Anda belum diverifikasi','danger','user-remove',1,4,4,'2023-01-09 15:29:24','2023-01-09 15:29:24'),(9,'Register','Pendaftaran Akun berhasil','success','user-add',1,5,5,'2023-01-09 15:29:24','2023-01-09 15:29:24'),(10,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,5,5,'2023-01-09 15:29:24','2023-01-09 15:29:24'),(11,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-09 15:53:13','2023-01-09 15:53:13'),(12,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-09','danger','trash',1,5,5,'2023-01-09 15:54:26','2023-01-09 15:54:26'),(13,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-09 15:54:45','2023-01-09 15:54:45'),(14,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-09','danger','trash',1,5,5,'2023-01-09 15:55:02','2023-01-09 15:55:02'),(15,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.HDR.1 - 5','success','plus',1,5,5,'2023-01-09 15:55:24','2023-01-09 15:55:24'),(16,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/070123/Ai.1','info','printer-fill',1,5,5,'2023-01-09 15:55:24','2023-01-09 15:55:24'),(17,'Update Sorting','Update Sortir - X.NMSA.HDR.1 - Shell Of Nutmeg','warning','edit',1,5,5,'2023-01-09 16:00:00','2023-01-09 16:00:00'),(18,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HDR.1 - Shell Of Nutmeg','danger','trash',1,5,5,'2023-01-09 16:00:00','2023-01-09 16:00:00'),(19,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.HDR.1 - 5','success','plus',1,5,5,'2023-01-09 16:00:05','2023-01-09 16:00:05'),(20,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/070123/Ai.1','info','printer-fill',1,5,5,'2023-01-09 16:00:05','2023-01-09 16:00:05'),(21,'Update Sorting','Update Sortir - X.NMSA.HDR.1 - Shell Of Nutmeg','warning','edit',1,5,5,'2023-01-09 16:12:36','2023-01-09 16:12:36'),(22,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HDR.1 - Shell Of Nutmeg','danger','trash',1,5,5,'2023-01-09 16:12:36','2023-01-09 16:12:36'),(23,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.HDR.1 - 5','success','plus',1,5,5,'2023-01-09 16:12:43','2023-01-09 16:12:43'),(24,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/070123/Ai.1','info','printer-fill',1,5,5,'2023-01-09 16:12:43','2023-01-09 16:12:43'),(25,'Print Not Ultraviolet','Print Bukan Ultraviolet - Label X.NMSA.HDR.1, No Karung 33','info','printer-fill',1,5,5,'2023-01-09 16:12:49','2023-01-09 16:12:49'),(26,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-09 16:15:34','2023-01-09 16:15:34'),(27,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-09','danger','trash',1,5,5,'2023-01-09 16:15:40','2023-01-09 16:15:40'),(28,'Save Sample','Simpan Sample Berhasil - 2 - 1970-01-01','success','plus',1,5,5,'2023-01-09 16:17:02','2023-01-09 16:17:02'),(29,'Delete Sample','Hapus Sample Berhasil - Shift 2 - 2023-01-09','danger','trash',1,5,5,'2023-01-09 16:17:09','2023-01-09 16:17:09'),(30,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-09 16:17:22','2023-01-09 16:17:22'),(31,'Update Detail Sample','Update Detail Sample Berhasil - YNMBRHDR1/ 1','warning','edit',1,5,5,'2023-01-09 16:19:04','2023-01-09 16:19:04'),(32,'Reset Detail Sample','Reset Detail Sample Berhasil - YNMBRHDR1/ 1','warning','edit',1,5,5,'2023-01-09 16:19:08','2023-01-09 16:19:08'),(33,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-09','danger','trash',1,5,5,'2023-01-09 16:25:45','2023-01-09 16:25:45'),(34,'Save Sample','Simpan Sample Berhasil - 1 - 2023-01-10','success','plus',1,5,5,'2023-01-09 16:29:59','2023-01-09 16:29:59'),(35,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-09 16:30:15','2023-01-09 16:30:15'),(36,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 1970-01-01','danger','trash',1,5,5,'2023-01-09 16:30:27','2023-01-09 16:30:27'),(37,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-09 16:30:48','2023-01-09 16:30:48'),(38,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-09 16:32:10','2023-01-09 16:32:10'),(39,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-09','danger','trash',1,5,5,'2023-01-09 16:32:19','2023-01-09 16:32:19'),(40,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-09 16:32:30','2023-01-09 16:32:30'),(41,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-09','danger','trash',1,5,5,'2023-01-09 16:32:34','2023-01-09 16:32:34'),(42,'Save Sample','Simpan Sample Berhasil - 1 - 2023-01-10','success','plus',1,5,5,'2023-01-09 16:34:03','2023-01-09 16:34:03'),(43,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-09 16:34:12','2023-01-09 16:34:12'),(44,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-09 16:35:51','2023-01-09 16:35:51'),(45,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 1970-01-01','danger','trash',1,5,5,'2023-01-09 16:35:57','2023-01-09 16:35:57'),(46,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-10','danger','trash',1,5,5,'2023-01-09 16:36:01','2023-01-09 16:36:01'),(47,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 1970-01-01','danger','trash',1,5,5,'2023-01-09 16:36:05','2023-01-09 16:36:05'),(48,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-10','danger','trash',1,5,5,'2023-01-09 16:36:13','2023-01-09 16:36:13'),(49,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 1970-01-01','danger','trash',1,5,5,'2023-01-09 16:36:16','2023-01-09 16:36:16'),(50,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-09 16:36:36','2023-01-09 16:36:36'),(51,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 1970-01-01','danger','trash',1,5,5,'2023-01-09 16:40:58','2023-01-09 16:40:58'),(52,'Save Sample','Simpan Sample Berhasil - 1 - 2023-01-11','success','plus',1,5,5,'2023-01-09 16:41:09','2023-01-09 16:41:09'),(53,'Save Sample','Simpan Sample Berhasil - 1 - 2023-01-11','success','plus',1,5,5,'2023-01-09 16:41:11','2023-01-09 16:41:11'),(54,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-11','danger','trash',1,5,5,'2023-01-09 16:41:31','2023-01-09 16:41:31'),(55,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-11','danger','trash',1,5,5,'2023-01-09 16:41:34','2023-01-09 16:41:34'),(56,'Save Sample','Simpan Sample Berhasil - 1 - 2023-01-11','success','plus',1,5,5,'2023-01-09 16:42:02','2023-01-09 16:42:02'),(57,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-09 16:42:18','2023-01-09 16:42:18'),(58,'Save Sample','Simpan Sample Berhasil - 1 - 2023-01-11','success','plus',1,5,5,'2023-01-09 16:44:28','2023-01-09 16:44:28'),(59,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-09 16:44:41','2023-01-09 16:44:41'),(60,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-09 16:47:15','2023-01-09 16:47:15'),(61,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-09 16:49:13','2023-01-09 16:49:13'),(62,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-09 16:51:31','2023-01-09 16:51:31'),(63,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-09 16:54:43','2023-01-09 16:54:43'),(64,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-09 17:00:31','2023-01-09 17:00:31'),(65,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-10','danger','trash',1,5,5,'2023-01-09 17:00:52','2023-01-09 17:00:52'),(66,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-11','danger','trash',1,5,5,'2023-01-09 17:00:56','2023-01-09 17:00:56'),(67,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 1970-01-01','danger','trash',1,5,5,'2023-01-09 17:00:59','2023-01-09 17:00:59'),(68,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-11','danger','trash',1,5,5,'2023-01-09 17:01:02','2023-01-09 17:01:02'),(69,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 1970-01-01','danger','trash',1,5,5,'2023-01-09 17:01:05','2023-01-09 17:01:05'),(70,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 1970-01-01','danger','trash',1,5,5,'2023-01-09 17:01:08','2023-01-09 17:01:08'),(71,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 1970-01-01','danger','trash',1,5,5,'2023-01-09 17:01:12','2023-01-09 17:01:12'),(72,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 1970-01-01','danger','trash',1,5,5,'2023-01-09 17:01:15','2023-01-09 17:01:15'),(73,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 1970-01-01','danger','trash',1,5,5,'2023-01-09 17:01:18','2023-01-09 17:01:18'),(74,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-09 17:01:27','2023-01-09 17:01:27'),(75,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-09 17:01:38','2023-01-09 17:01:38'),(76,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-10','danger','trash',1,5,5,'2023-01-09 17:02:09','2023-01-09 17:02:09'),(77,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-10','danger','trash',1,5,5,'2023-01-09 17:02:13','2023-01-09 17:02:13'),(78,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-09 17:03:24','2023-01-09 17:03:24'),(79,'Save Sample','Simpan Sample Berhasil - 1 - 2023-01-10','success','plus',1,5,5,'2023-01-09 17:05:48','2023-01-09 17:05:48'),(80,'Save Sample','Simpan Sample Berhasil - 1 - 2023-01-12','success','plus',1,5,5,'2023-01-09 17:05:55','2023-01-09 17:05:55'),(81,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-12','danger','trash',1,5,5,'2023-01-09 17:06:00','2023-01-09 17:06:00'),(82,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-09 17:06:06','2023-01-09 17:06:06'),(83,'Save Sample','Simpan Sample Berhasil - 1 - 2023-01-13','success','plus',1,5,5,'2023-01-09 17:06:13','2023-01-09 17:06:13'),(84,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-13','danger','trash',1,5,5,'2023-01-09 17:06:17','2023-01-09 17:06:17'),(85,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-10','danger','trash',1,5,5,'2023-01-09 17:06:21','2023-01-09 17:06:21'),(86,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 1970-01-01','danger','trash',1,5,5,'2023-01-09 17:06:25','2023-01-09 17:06:25'),(87,'Save Sample','Simpan Sample Berhasil - 1 - 2023-01-10','success','plus',1,5,5,'2023-01-09 17:06:35','2023-01-09 17:06:35'),(88,'Save Metal Detector','Simpan Metal Detector Berhasil - Shift 1 - P/1','success','plus',1,5,5,'2023-01-09 18:28:09','2023-01-09 18:28:09'),(89,'Save Metal Detector','Simpan Metal Detector Berhasil - Shift 2 - P/2','success','plus',1,5,5,'2023-01-09 18:28:18','2023-01-09 18:28:18'),(90,'Update Metal Detector','Update Metal Detector Berhasil - Shift 1 - P/1','warning','edit',1,5,5,'2023-01-09 18:28:28','2023-01-09 18:28:28'),(91,'Delete Metal Detector','Hapus Metal Detector Berhasil - Shift 1 - P/1','danger','trash',1,5,5,'2023-01-09 18:30:05','2023-01-09 18:30:05'),(92,'Save Metal Detector','Simpan Metal Detector Berhasil - Shift 1 - P/1','success','plus',1,5,5,'2023-01-09 18:30:19','2023-01-09 18:30:19'),(93,'Print Not Ultraviolet','Print Bukan Ultraviolet - Label X.NMSA.HDR.1, No Karung 33','info','printer-fill',1,5,5,'2023-01-09 18:40:27','2023-01-09 18:40:27'),(94,'Update Sorting','Update Sortir - X.NMSA.HDR.1 - Shell Of Nutmeg','warning','edit',1,5,5,'2023-01-09 18:40:40','2023-01-09 18:40:40'),(95,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HDR.1 - Shell Of Nutmeg','danger','trash',1,5,5,'2023-01-09 18:40:40','2023-01-09 18:40:40'),(96,'Print Not Ultraviolet','Print Bukan Ultraviolet - Label X.NMSA.HDR.1, No Karung 33','info','printer-fill',1,5,5,'2023-01-09 18:40:44','2023-01-09 18:40:44'),(97,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.HDR.1 - 5','success','plus',1,5,5,'2023-01-09 18:41:11','2023-01-09 18:41:11'),(98,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/070123/Ai.1','info','printer-fill',1,5,5,'2023-01-09 18:41:11','2023-01-09 18:41:11'),(99,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.NMASDASDK.HDR.1/070123/Ai.1','warning','edit',1,5,5,'2023-01-09 18:43:06','2023-01-09 18:43:06'),(100,'Login','Login berhasil','success','user-check',1,5,5,'2023-01-10 04:01:03','2023-01-10 04:01:03'),(101,'Update Detail Metal Detector','Update Detail Metal Detector Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-10 05:39:04','2023-01-10 05:39:04'),(102,'Update Detail Metal Detector','Update Detail Metal Detector Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-10 05:42:21','2023-01-10 05:42:21'),(103,'Reset Detail Metal Detector','Reset Detail Metal Detector Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-10 05:43:40','2023-01-10 05:43:40'),(104,'Update Detail Metal Detector','Update Detail Metal Detector Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-10 05:43:44','2023-01-10 05:43:44'),(105,'Reset Detail Metal Detector','Reset Detail Metal Detector Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-10 05:44:33','2023-01-10 05:44:33'),(106,'Update Detail Metal Detector','Update Detail Metal Detector Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-10 05:44:40','2023-01-10 05:44:40'),(107,'Reset Detail Metal Detector','Reset Detail Metal Detector Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-10 05:48:25','2023-01-10 05:48:25'),(108,'Update Detail Metal Detector','Update Detail Metal Detector Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-10 05:48:29','2023-01-10 05:48:29'),(109,'Reset Detail Metal Detector','Reset Detail Metal Detector Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-10 05:48:33','2023-01-10 05:48:33'),(110,'Update Detail Metal Detector','Update Detail Metal Detector Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-10 05:48:39','2023-01-10 05:48:39'),(111,'Reset Detail Metal Detector','Reset Detail Metal Detector Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-10 05:50:08','2023-01-10 05:50:08'),(112,'Reset Detail Metal Detector','Reset Detail Metal Detector Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-10 05:50:11','2023-01-10 05:50:11'),(113,'Update Detail Metal Detector','Update Detail Metal Detector Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-10 05:52:59','2023-01-10 05:52:59'),(114,'Reset Detail Metal Detector','Reset Detail Metal Detector Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-10 05:53:02','2023-01-10 05:53:02'),(115,'Update Detail Metal Detector','Update Detail Metal Detector Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-10 05:53:06','2023-01-10 05:53:06'),(116,'Reset Detail Metal Detector','Reset Detail Metal Detector Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-10 05:53:35','2023-01-10 05:53:35'),(117,'Delete Detail Metal Detector','Hapus Detail Metal Detector Berhasil - Y.NMBR.HDR.1/070123/Ai.1/1','danger','trash',1,5,5,'2023-01-10 06:03:16','2023-01-10 06:03:16'),(118,'Add Detail Metal Detector','Tambah Detail Metal Detector Berhasil - Y.NMBR.HDR.1/070123/Ai.1/1','success','plus',1,5,5,'2023-01-10 09:14:26','2023-01-10 09:14:26'),(119,'Add Detail Metal Detector','Tambah Detail Metal Detector Berhasil - Y.NMBR.HDR.1/070123/Ai.1/1','success','plus',1,5,5,'2023-01-10 09:15:04','2023-01-10 09:15:04'),(120,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-10','danger','trash',1,5,5,'2023-01-11 11:54:41','2023-01-11 11:54:41'),(121,'Update Sorting','Update Sortir - X.NMSA.HDR.1 - Shell Of Nutmeg','warning','edit',1,5,5,'2023-01-12 10:06:09','2023-01-12 10:06:09'),(122,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HDR.1 - Shell Of Nutmeg','danger','trash',1,5,5,'2023-01-12 10:06:09','2023-01-12 10:06:09'),(123,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.HDR.1 - 5','success','plus',1,5,5,'2023-01-12 10:06:13','2023-01-12 10:06:13'),(124,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/070123/Ai.1','info','printer-fill',1,5,5,'2023-01-12 10:06:13','2023-01-12 10:06:13'),(125,'Update Sorting','Update Sortir - X.NMSA.HDR.1 - Shell Of Nutmeg','warning','edit',1,5,5,'2023-01-12 10:15:31','2023-01-12 10:15:31'),(126,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HDR.1 - Shell Of Nutmeg','danger','trash',1,5,5,'2023-01-12 10:15:31','2023-01-12 10:15:31'),(127,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.HDR.1 - 5','success','plus',1,5,5,'2023-01-12 10:15:37','2023-01-12 10:15:37'),(128,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/070123/Ai.1','info','printer-fill',1,5,5,'2023-01-12 10:15:37','2023-01-12 10:15:37'),(129,'Print Not Ultraviolet','Print Bukan Ultraviolet - Label X.NMSA.HDR.1, No Karung 36','info','printer-fill',1,5,5,'2023-01-12 10:16:11','2023-01-12 10:16:11'),(130,'Print Not Ultraviolet','Print Bukan Ultraviolet - Label X.NMSA.HDR.1, No Karung 36','info','printer-fill',1,5,5,'2023-01-12 10:16:17','2023-01-12 10:16:17'),(131,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/070123/Ai.1','warning','edit',1,5,5,'2023-01-12 10:45:32','2023-01-12 10:45:32'),(132,'Update Sorting','Update Sortir - X.NMSA.HDR.1 - Shell Of Nutmeg','warning','edit',1,5,5,'2023-01-12 10:49:07','2023-01-12 10:49:07'),(133,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HDR.1 - Shell Of Nutmeg','danger','trash',1,5,5,'2023-01-12 10:49:07','2023-01-12 10:49:07'),(134,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.HDR.1 - 5','success','plus',1,5,5,'2023-01-12 10:49:13','2023-01-12 10:49:13'),(135,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/070123/Ai.1','info','printer-fill',1,5,5,'2023-01-12 10:49:13','2023-01-12 10:49:13'),(136,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/070123/Ai.1','warning','edit',1,5,5,'2023-01-12 10:52:13','2023-01-12 10:52:13'),(137,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-10','danger','trash',1,5,5,'2023-01-12 14:40:44','2023-01-12 14:40:44'),(138,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-12 14:40:57','2023-01-12 14:40:57'),(139,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-12','danger','trash',1,5,5,'2023-01-12 14:41:02','2023-01-12 14:41:02'),(140,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-12 14:41:28','2023-01-12 14:41:28'),(141,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-12','danger','trash',1,5,5,'2023-01-12 14:43:26','2023-01-12 14:43:26'),(142,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-12 14:43:43','2023-01-12 14:43:43'),(143,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-12','danger','trash',1,5,5,'2023-01-12 14:43:47','2023-01-12 14:43:47'),(144,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-12 14:44:01','2023-01-12 14:44:01'),(145,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-12','danger','trash',1,5,5,'2023-01-12 14:44:31','2023-01-12 14:44:31'),(146,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-12 14:44:40','2023-01-12 14:44:40'),(147,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-12 14:47:31','2023-01-12 14:47:31'),(148,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-12','danger','trash',1,5,5,'2023-01-12 14:47:38','2023-01-12 14:47:38'),(149,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-12','danger','trash',1,5,5,'2023-01-12 14:47:43','2023-01-12 14:47:43'),(150,'Save Sample','Simpan Sample Berhasil - 3 - 1970-01-01','success','plus',1,5,5,'2023-01-12 14:47:52','2023-01-12 14:47:52'),(151,'Delete Sample','Hapus Sample Berhasil - Shift 3 - 2023-01-12','danger','trash',1,5,5,'2023-01-12 14:48:01','2023-01-12 14:48:01'),(152,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-12 14:48:17','2023-01-12 14:48:17'),(153,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-12','danger','trash',1,5,5,'2023-01-12 14:48:23','2023-01-12 14:48:23'),(154,'Add Share Line','Tambah Share Line - X.NMSA.HDR.1','success','plus',1,5,5,'2023-01-13 11:48:27','2023-01-13 11:48:27'),(155,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HDR.1 - 2 - Nutmeg Bwp','success','plus',1,5,5,'2023-01-13 11:50:09','2023-01-13 11:50:09'),(156,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HDR.1 - 2 - Shell Of Nutmeg','success','plus',1,5,5,'2023-01-13 11:50:09','2023-01-13 11:50:09'),(157,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HDR.1 - 2 - Nutmeg Abcd','success','plus',1,5,5,'2023-01-13 11:50:09','2023-01-13 11:50:09'),(158,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HDR.1 - 2 - Nutmeg Ss','success','plus',1,5,5,'2023-01-13 11:50:09','2023-01-13 11:50:09'),(159,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HDR.1 - 2 - Nutmeg 80-85','success','plus',1,5,5,'2023-01-13 11:50:09','2023-01-13 11:50:09'),(160,'Update Cracking','Update Cracking - X.NMSA.HDR.1 - 2','warning','edit',1,5,5,'2023-01-13 11:50:09','2023-01-13 11:50:09'),(161,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HDR.1 - 2 - Nutmeg 80-85','warning','edit',1,5,5,'2023-01-13 11:50:17','2023-01-13 11:50:17'),(162,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HDR.1 - 2 - Nutmeg Ss','warning','edit',1,5,5,'2023-01-13 11:50:25','2023-01-13 11:50:25'),(163,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HDR.1 - 2 - Nutmeg Abcd','warning','edit',1,5,5,'2023-01-13 11:50:35','2023-01-13 11:50:35'),(164,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HDR.1 - 2 - Shell Of Nutmeg','warning','edit',1,5,5,'2023-01-13 11:50:42','2023-01-13 11:50:42'),(165,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HDR.1 - 2 - Nutmeg Bwp','warning','edit',1,5,5,'2023-01-13 11:50:47','2023-01-13 11:50:47'),(166,'Add Cutting Finish','Tambah Cutting Finish - X.NMSA.HDR.1 - 2 - Nutmeg Bwp','success','plus',1,5,5,'2023-01-13 11:51:02','2023-01-13 11:51:02'),(167,'Update Sorting Finish','Update Sortir Finish - X.NMSA.HDR.1 - 2 - Nutmeg Bwp','warning','edit',1,5,5,'2023-01-13 11:51:02','2023-01-13 11:51:02'),(168,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.NMSA.HDR.1 - 2 - Nutmeg Bwp','warning','edit',1,5,5,'2023-01-13 11:51:19','2023-01-13 11:51:19'),(169,'Save Cutting Tracing','Simpan Cutting Produk Baru Berhasil - X.NMSA.HDR.1 - 2 - Nutmeg Broken','success','plus',1,5,5,'2023-01-13 11:51:30','2023-01-13 11:51:30'),(170,'Update Cutting Old Finish Product','Update Cutting Produk Finish Lama Berhasil - X.NMSA.HDR.1 - 2 - Nutmeg Bwp','warning','edit',1,5,5,'2023-01-13 11:51:30','2023-01-13 11:51:30'),(171,'Update Cutting Old Reject Product','Update Cutting Produk Reject Lama Berhasil - X.NMSA.HDR.1 - 2 - 0','warning','edit',1,5,5,'2023-01-13 11:51:30','2023-01-13 11:51:30'),(172,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.HDR.1 - 1','success','plus',1,5,5,'2023-01-13 11:52:43','2023-01-13 11:52:43'),(173,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/130123/Bi.2','info','printer-fill',1,5,5,'2023-01-13 11:52:43','2023-01-13 11:52:43'),(174,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/130123/Bi.2','warning','edit',1,5,5,'2023-01-13 11:52:58','2023-01-13 11:52:58'),(175,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Broken - X.NMSA.HDR.1 - 3','success','plus',1,5,5,'2023-01-13 11:53:09','2023-01-13 11:53:09'),(176,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Broken - X.NMSA.HDR.1 - 3','success','plus',1,5,5,'2023-01-13 11:53:09','2023-01-13 11:53:09'),(177,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.HDR.1 - 4','success','plus',1,5,5,'2023-01-13 11:53:19','2023-01-13 11:53:19'),(178,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.HDR.1 - 4','success','plus',1,5,5,'2023-01-13 11:53:19','2023-01-13 11:53:19'),(179,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.HDR.1 - 5','success','plus',1,5,5,'2023-01-13 11:53:25','2023-01-13 11:53:25'),(180,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.HDR.1 - 5','success','plus',1,5,5,'2023-01-13 11:53:25','2023-01-13 11:53:25'),(181,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.HDR.1 - 6','success','plus',1,5,5,'2023-01-13 11:53:30','2023-01-13 11:53:30'),(182,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.HDR.1 - 6','success','plus',1,5,5,'2023-01-13 11:53:30','2023-01-13 11:53:30'),(183,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Broken - Label: Y.NMBR.HDR.1/130123/Bi.2','warning','edit',1,5,5,'2023-01-13 11:54:06','2023-01-13 11:54:06'),(184,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMABCD.HDR.1/130123/Bi.2','warning','edit',1,5,5,'2023-01-13 11:54:06','2023-01-13 11:54:06'),(185,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.HDR.1/130123/Bi.2','warning','edit',1,5,5,'2023-01-13 11:54:06','2023-01-13 11:54:06'),(186,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg 80-85 - Label: Y.NM8085.HDR.1/130123/Bi.2','warning','edit',1,5,5,'2023-01-13 11:54:06','2023-01-13 11:54:06'),(187,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2023-01-13 11:54:52','2023-01-13 11:54:52'),(188,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg 80-85, Label Y.NM8085.HDR.1/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2023-01-13 11:54:54','2023-01-13 11:54:54'),(189,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg Abcd dari UV.','success','plus',1,5,5,'2023-01-13 11:54:58','2023-01-13 11:54:58'),(190,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Abcd, Label Y.NMABCD.HDR.1/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2023-01-13 11:54:59','2023-01-13 11:54:59'),(191,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg Broken dari UV.','success','plus',1,5,5,'2023-01-13 11:57:16','2023-01-13 11:57:16'),(192,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Broken, Label Y.NMBR.HDR.1/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2023-01-13 11:57:17','2023-01-13 11:57:17'),(193,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg Ss dari UV.','success','plus',1,5,5,'2023-01-13 11:57:23','2023-01-13 11:57:23'),(194,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Ss, Label Y.NMSS.HDR.1/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2023-01-13 11:57:24','2023-01-13 11:57:24'),(195,'Add Remaining of UV','Tambah Sisa Hasil Shell Of Nutmeg dari UV.','success','plus',1,5,5,'2023-01-13 11:57:29','2023-01-13 11:57:29'),(196,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Shell Of Nutmeg, Label Y.NMSON.HDR.1/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2023-01-13 11:57:30','2023-01-13 11:57:30'),(197,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-13','danger','trash',1,5,5,'2023-01-13 12:06:25','2023-01-13 12:06:25'),(198,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-13','danger','trash',1,5,5,'2023-01-13 12:06:29','2023-01-13 12:06:29'),(199,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-13','danger','trash',1,5,5,'2023-01-13 12:08:05','2023-01-13 12:08:05'),(200,'Save Sample','Simpan Sample Berhasil - 1 - 2023-01-13','success','plus',1,5,5,'2023-01-13 12:08:45','2023-01-13 12:08:45'),(201,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-13','danger','trash',1,5,5,'2023-01-13 12:08:51','2023-01-13 12:08:51'),(202,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2023-01-14 03:09:23','2023-01-14 03:09:23'),(203,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2023-01-14 03:09:26','2023-01-14 03:09:26'),(204,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2023-01-14 03:09:30','2023-01-14 03:09:30'),(205,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2023-01-14 03:09:35','2023-01-14 03:09:35'),(206,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2023-01-14 03:09:38','2023-01-14 03:09:38'),(207,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2023-01-14 03:09:43','2023-01-14 03:09:43'),(208,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg 80-85, Label Y.NM8085.HDR.1/140123/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2023-01-14 03:09:44','2023-01-14 03:09:44'),(209,'Add Share Line','Tambah Share Line - X.NMSA.HDR.1','success','plus',1,5,5,'2023-01-14 03:10:46','2023-01-14 03:10:46'),(210,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HDR.1 - 3 - Nutmeg Bwp','success','plus',1,5,5,'2023-01-14 03:13:15','2023-01-14 03:13:15'),(211,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HDR.1 - 3 - Nutmeg Abcd','success','plus',1,5,5,'2023-01-14 03:13:15','2023-01-14 03:13:15'),(212,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HDR.1 - 3 - Nutmeg Ss','success','plus',1,5,5,'2023-01-14 03:13:15','2023-01-14 03:13:15'),(213,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HDR.1 - 3 - Nutmeg 80-85','success','plus',1,5,5,'2023-01-14 03:13:15','2023-01-14 03:13:15'),(214,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSA.HDR.1 - 3 - Shell Of Nutmeg','success','plus',1,5,5,'2023-01-14 03:13:15','2023-01-14 03:13:15'),(215,'Update Cracking','Update Cracking - X.NMSA.HDR.1 - 3','warning','edit',1,5,5,'2023-01-14 03:13:15','2023-01-14 03:13:15'),(216,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HDR.1 - 3 - Shell Of Nutmeg','warning','edit',1,5,5,'2023-01-14 03:13:20','2023-01-14 03:13:20'),(217,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HDR.1 - 3 - Nutmeg 80-85','warning','edit',1,5,5,'2023-01-14 03:13:28','2023-01-14 03:13:28'),(218,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HDR.1 - 3 - Nutmeg 80-85','warning','edit',1,5,5,'2023-01-14 03:13:30','2023-01-14 03:13:30'),(219,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HDR.1 - 3 - Nutmeg Ss','warning','edit',1,5,5,'2023-01-14 03:13:36','2023-01-14 03:13:36'),(220,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HDR.1 - 3 - Nutmeg Abcd','warning','edit',1,5,5,'2023-01-14 03:13:40','2023-01-14 03:13:40'),(221,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSA.HDR.1 - 3 - Nutmeg Bwp','warning','edit',1,5,5,'2023-01-14 03:13:49','2023-01-14 03:13:49'),(222,'Add Cutting Finish','Tambah Cutting Finish - X.NMSA.HDR.1 - 3 - Nutmeg Bwp','success','plus',1,5,5,'2023-01-14 04:22:58','2023-01-14 04:22:58'),(223,'Update Sorting Finish','Update Sortir Finish - X.NMSA.HDR.1 - 3 - Nutmeg Bwp','warning','edit',1,5,5,'2023-01-14 04:22:58','2023-01-14 04:22:58'),(224,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.NMSA.HDR.1 - 3 - Nutmeg Bwp','warning','edit',1,5,5,'2023-01-14 04:23:04','2023-01-14 04:23:04'),(225,'Save Cutting Tracing','Simpan Cutting Produk Baru Berhasil - X.NMSA.HDR.1 - 3 - Nutmeg Broken','success','plus',1,5,5,'2023-01-14 04:23:15','2023-01-14 04:23:15'),(226,'Update Cutting Old Finish Product','Update Cutting Produk Finish Lama Berhasil - X.NMSA.HDR.1 - 3 - Nutmeg Bwp','warning','edit',1,5,5,'2023-01-14 04:23:15','2023-01-14 04:23:15'),(227,'Update Cutting Old Reject Product','Update Cutting Produk Reject Lama Berhasil - X.NMSA.HDR.1 - 3 - 0','warning','edit',1,5,5,'2023-01-14 04:23:15','2023-01-14 04:23:15'),(228,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.HDR.1 - 1','success','plus',1,5,5,'2023-01-14 04:23:47','2023-01-14 04:23:47'),(229,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.HDR.1 - 1','success','plus',1,5,5,'2023-01-14 04:23:47','2023-01-14 04:23:47'),(230,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Broken - X.NMSA.HDR.1 - 2','success','plus',1,5,5,'2023-01-14 04:23:53','2023-01-14 04:23:53'),(231,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Broken - X.NMSA.HDR.1 - 2','success','plus',1,5,5,'2023-01-14 04:23:53','2023-01-14 04:23:53'),(232,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.HDR.1 - 3','success','plus',1,5,5,'2023-01-14 04:24:22','2023-01-14 04:24:22'),(233,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.HDR.1 - 3','success','plus',1,5,5,'2023-01-14 04:24:22','2023-01-14 04:24:22'),(234,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.HDR.1 - 4','success','plus',1,5,5,'2023-01-14 04:24:27','2023-01-14 04:24:27'),(235,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.HDR.1 - 4','success','plus',1,5,5,'2023-01-14 04:24:27','2023-01-14 04:24:27'),(236,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg 80-85 - Label: Y.NM8085.HDR.1/140123/Ci.3','warning','edit',1,5,5,'2023-01-14 04:24:55','2023-01-14 04:24:55'),(237,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Broken - Label: Y.NMBR.HDR.1/140123/Ci.3','warning','edit',1,5,5,'2023-01-14 04:24:55','2023-01-14 04:24:55'),(238,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMABCD.HDR.1/140123/Ci.3','warning','edit',1,5,5,'2023-01-14 04:24:55','2023-01-14 04:24:55'),(239,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.HDR.1/140123/Ci.3','warning','edit',1,5,5,'2023-01-14 04:24:55','2023-01-14 04:24:55'),(240,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.HDR.1 - 5','success','plus',1,5,5,'2023-01-14 04:25:03','2023-01-14 04:25:03'),(241,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/140123/Ci.3','info','printer-fill',1,5,5,'2023-01-14 04:25:03','2023-01-14 04:25:03'),(242,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/140123/Ci.3','warning','edit',1,5,5,'2023-01-14 04:25:17','2023-01-14 04:25:17'),(243,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2023-01-14 04:25:30','2023-01-14 04:25:30'),(244,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg 80-85, Label Y.NM8085.HDR.1/140123/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2023-01-14 04:25:31','2023-01-14 04:25:31'),(245,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg 80-85, Label Y.NM8085.HDR.1/140123/SHi.1, 0 Karung.','info','printer-fill',1,5,5,'2023-01-14 04:39:52','2023-01-14 04:39:52'),(246,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg 80-85, Label Y.NM8085.HDR.1/140123/SHi.1, 0 Karung.','info','printer-fill',1,5,5,'2023-01-14 04:39:57','2023-01-14 04:39:57'),(247,'Update Sorting','Update Sortir - X.NMSA.HDR.1 - Shell Of Nutmeg','warning','edit',1,5,5,'2023-01-14 04:55:14','2023-01-14 04:55:14'),(248,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HDR.1 - Shell Of Nutmeg','danger','trash',1,5,5,'2023-01-14 04:55:14','2023-01-14 04:55:14'),(249,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.HDR.1 - 5','success','plus',1,5,5,'2023-01-14 04:55:32','2023-01-14 04:55:32'),(250,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/140123/Ci.3','info','printer-fill',1,5,5,'2023-01-14 04:55:32','2023-01-14 04:55:32'),(251,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/140123/Ci.3','warning','edit',1,5,5,'2023-01-14 04:55:51','2023-01-14 04:55:51'),(252,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2023-01-14 04:58:53','2023-01-14 04:58:53'),(253,'Update Sorting','Update Sortir - X.NMSA.HDR.1 - Shell Of Nutmeg','warning','edit',1,5,5,'2023-01-14 04:59:37','2023-01-14 04:59:37'),(254,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HDR.1 - Shell Of Nutmeg','danger','trash',1,5,5,'2023-01-14 04:59:37','2023-01-14 04:59:37'),(255,'Add Remaining of UV','Tambah Sisa Hasil Shell Of Nutmeg dari UV.','success','plus',1,5,5,'2023-01-14 04:59:48','2023-01-14 04:59:48'),(256,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Shell Of Nutmeg, Label Y.NMSON.HDR.1/140123/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2023-01-14 04:59:49','2023-01-14 04:59:49'),(257,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.HDR.1 - 5','success','plus',1,5,5,'2023-01-14 04:59:57','2023-01-14 04:59:57'),(258,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/140123/Ci.3','info','printer-fill',1,5,5,'2023-01-14 04:59:57','2023-01-14 04:59:57'),(259,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/140123/Ci.3','warning','edit',1,5,5,'2023-01-14 05:00:10','2023-01-14 05:00:10'),(260,'Add Remaining of UV','Tambah Sisa Hasil Shell Of Nutmeg dari UV.','success','plus',1,5,5,'2023-01-14 05:03:16','2023-01-14 05:03:16'),(261,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Shell Of Nutmeg, Label Y.NMSON.HDR.1/140123/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2023-01-14 05:03:18','2023-01-14 05:03:18'),(262,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2023-01-14 05:03:23','2023-01-14 05:03:23'),(263,'Update Sorting','Update Sortir - X.NMSA.HDR.1 - Shell Of Nutmeg','warning','edit',1,5,5,'2023-01-14 05:03:52','2023-01-14 05:03:52'),(264,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HDR.1 - Shell Of Nutmeg','danger','trash',1,5,5,'2023-01-14 05:03:52','2023-01-14 05:03:52'),(265,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.HDR.1 - 5','success','plus',1,5,5,'2023-01-14 05:04:24','2023-01-14 05:04:24'),(266,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/140123/Ci.3','info','printer-fill',1,5,5,'2023-01-14 05:04:25','2023-01-14 05:04:25'),(267,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/140123/Ci.3','warning','edit',1,5,5,'2023-01-14 05:04:59','2023-01-14 05:04:59'),(268,'Add Remaining of UV','Tambah Sisa Hasil Shell Of Nutmeg dari UV.','success','plus',1,5,5,'2023-01-14 05:05:25','2023-01-14 05:05:25'),(269,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Shell Of Nutmeg, Label Y.NMSON.HDR.1/140123/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2023-01-14 05:05:28','2023-01-14 05:05:28'),(270,'Add Remaining of UV','Tambah Sisa Hasil Shell Of Nutmeg dari UV.','success','plus',1,5,5,'2023-01-14 05:12:25','2023-01-14 05:12:25'),(271,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Shell Of Nutmeg, Label Y.NMSON.HDR.1/140123/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2023-01-14 05:12:27','2023-01-14 05:12:27'),(272,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Shell Of Nutmeg, Label Y.NMSON.HDR.1/140123/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2023-01-14 05:49:29','2023-01-14 05:49:29'),(273,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2023-01-14 05:54:12','2023-01-14 05:54:12'),(274,'Save Sample','Simpan Sample Berhasil - 1 - 2023-01-14','success','plus',1,5,5,'2023-01-14 05:58:13','2023-01-14 05:58:13'),(275,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2023-01-14 06:17:37','2023-01-14 06:17:37'),(276,'Add Remaining of UV','Tambah Sisa Hasil Shell Of Nutmeg dari UV.','success','plus',1,5,5,'2023-01-14 06:17:48','2023-01-14 06:17:48'),(277,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Shell Of Nutmeg, Label Y.NMSON.HDR.1/140123/SHi.1, 2 Karung.','info','printer-fill',1,5,5,'2023-01-14 06:17:50','2023-01-14 06:17:50'),(278,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2023-01-14 06:17:54','2023-01-14 06:17:54'),(279,'Add Remaining of UV','Tambah Sisa Hasil Shell Of Nutmeg dari UV.','success','plus',1,5,5,'2023-01-14 06:18:40','2023-01-14 06:18:40'),(280,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Shell Of Nutmeg, Label Y.NMSON.HDR.1/140123/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2023-01-14 06:18:42','2023-01-14 06:18:42'),(281,'Add Remaining of UV','Tambah Sisa Hasil Shell Of Nutmeg dari UV.','success','plus',1,5,5,'2023-01-14 06:19:05','2023-01-14 06:19:05'),(282,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Shell Of Nutmeg, Label Y.NMSON.HDR.1/140123/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2023-01-14 06:19:07','2023-01-14 06:19:07'),(283,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Shell Of Nutmeg, Label Y.NMSON.HDR.1/140123/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2023-01-14 06:19:15','2023-01-14 06:19:15'),(284,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Shell Of Nutmeg, Label Y.NMSON.HDR.1/140123/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2023-01-14 06:19:25','2023-01-14 06:19:25'),(285,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Shell Of Nutmeg, Label Y.NMSON.HDR.1/140123/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2023-01-14 06:19:31','2023-01-14 06:19:31'),(286,'Add Remaining of UV','Tambah Sisa Hasil Shell Of Nutmeg dari UV.','success','plus',1,5,5,'2023-01-14 06:19:43','2023-01-14 06:19:43'),(287,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Shell Of Nutmeg, Label Y.NMSON.HDR.1/140123/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2023-01-14 06:19:47','2023-01-14 06:19:47'),(288,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Shell Of Nutmeg, Label Y.NMSON.HDR.1/140123/Pi.1, 1 Karung.','info','printer-fill',1,5,5,'2023-01-14 07:15:48','2023-01-14 07:15:48'),(289,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2023-01-14 07:36:00','2023-01-14 07:36:00'),(290,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg 80-85, Label Y.NM8085.HDR.1/140123/SHi.1, 2 Karung.','info','printer-fill',1,5,5,'2023-01-14 07:36:01','2023-01-14 07:36:01'),(291,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg 80-85, Label Y.NM8085.HDR.1/140123/SHi.1, 2 Karung.','info','printer-fill',1,5,5,'2023-01-14 07:50:44','2023-01-14 07:50:44'),(292,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg Abcd dari UV.','success','plus',1,5,5,'2023-01-14 07:50:54','2023-01-14 07:50:54'),(293,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Abcd, Label Y.NMABCD.HDR.1/140123/SHi.1, 2 Karung.','info','printer-fill',1,5,5,'2023-01-14 07:50:56','2023-01-14 07:50:56'),(294,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2023-01-14 07:51:19','2023-01-14 07:51:19'),(295,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2023-01-14 07:51:25','2023-01-14 07:51:25'),(296,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2023-01-14 07:51:37','2023-01-14 07:51:37'),(297,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2023-01-14 07:52:36','2023-01-14 07:52:36'),(298,'Update Sorting','Update Sortir - X.NMSA.HDR.1 - Shell Of Nutmeg','warning','edit',1,5,5,'2023-01-14 07:52:57','2023-01-14 07:52:57'),(299,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HDR.1 - Shell Of Nutmeg','danger','trash',1,5,5,'2023-01-14 07:52:57','2023-01-14 07:52:57'),(300,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.HDR.1 - 5','success','plus',1,5,5,'2023-01-14 07:53:10','2023-01-14 07:53:10'),(301,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/140123/Ci.3','info','printer-fill',1,5,5,'2023-01-14 07:53:10','2023-01-14 07:53:10'),(302,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/140123/Ci.3','warning','edit',1,5,5,'2023-01-14 08:01:09','2023-01-14 08:01:09'),(303,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.NMSON.HDR.1/140123/Ci.3','warning','edit',1,5,5,'2023-01-14 08:02:20','2023-01-14 08:02:20'),(304,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.NMSON.HDR.1/140123/Ci.3','warning','edit',1,5,5,'2023-01-14 08:05:42','2023-01-14 08:05:42'),(305,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.NMSON.HDR.1/140123/Ci.3','warning','edit',1,5,5,'2023-01-14 08:05:51','2023-01-14 08:05:51'),(306,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.NMSON.HDR.1/140123/Ci.3','warning','edit',1,5,5,'2023-01-14 08:07:02','2023-01-14 08:07:02'),(307,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.NMSON.HDR.1/140123/Ci.3','warning','edit',1,5,5,'2023-01-14 08:07:31','2023-01-14 08:07:31'),(308,'Update Sorting','Update Sortir - X.NMSA.HDR.1 - Shell Of Nutmeg','warning','edit',1,5,5,'2023-01-14 08:11:05','2023-01-14 08:11:05'),(309,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HDR.1 - Shell Of Nutmeg','danger','trash',1,5,5,'2023-01-14 08:11:05','2023-01-14 08:11:05'),(310,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.HDR.1 - 5','success','plus',1,5,5,'2023-01-14 08:11:15','2023-01-14 08:11:15'),(311,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/140123/Ci.3','info','printer-fill',1,5,5,'2023-01-14 08:11:15','2023-01-14 08:11:15'),(312,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/140123/Ci.3','warning','edit',1,5,5,'2023-01-14 08:12:24','2023-01-14 08:12:24'),(313,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.NMSON.HDR.1/140123/Ci.3','warning','edit',1,5,5,'2023-01-14 08:13:58','2023-01-14 08:13:58'),(314,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.NMSON.HDR.1/140123/Ci.3','warning','edit',1,5,5,'2023-01-14 08:15:23','2023-01-14 08:15:23'),(315,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.NMSON.HDR.1/140123/Ci.3','warning','edit',1,5,5,'2023-01-14 08:18:06','2023-01-14 08:18:06'),(316,'Update Sorting','Update Sortir - X.NMSA.HDR.1 - Shell Of Nutmeg','warning','edit',1,5,5,'2023-01-14 08:18:54','2023-01-14 08:18:54'),(317,'Delete Ultraviolet','Delete Ultraviolet - X.NMSA.HDR.1 - Shell Of Nutmeg','danger','trash',1,5,5,'2023-01-14 08:18:54','2023-01-14 08:18:54'),(318,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.HDR.1 - 5','success','plus',1,5,5,'2023-01-14 08:18:59','2023-01-14 08:18:59'),(319,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/140123/Ci.3','info','printer-fill',1,5,5,'2023-01-14 08:18:59','2023-01-14 08:18:59'),(320,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/140123/Ci.3','warning','edit',1,5,5,'2023-01-14 08:19:17','2023-01-14 08:19:17'),(321,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2023-01-14 08:25:33','2023-01-14 08:25:33'),(322,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg 80-85, Label Y.NM8085.HDR.1/140123/SHi.1, 2 Karung.','info','printer-fill',1,5,5,'2023-01-14 08:25:34','2023-01-14 08:25:34'),(323,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg Abcd dari UV.','success','plus',1,5,5,'2023-01-14 08:25:40','2023-01-14 08:25:40'),(324,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Abcd, Label Y.NMABCD.HDR.1/140123/SHi.1, 2 Karung.','info','printer-fill',1,5,5,'2023-01-14 08:25:41','2023-01-14 08:25:41'),(325,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg Broken dari UV.','success','plus',1,5,5,'2023-01-14 08:25:47','2023-01-14 08:25:47'),(326,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Broken, Label Y.NMBR.HDR.1/140123/SHi.1, 2 Karung.','info','printer-fill',1,5,5,'2023-01-14 08:25:48','2023-01-14 08:25:48'),(327,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg Ss dari UV.','success','plus',1,5,5,'2023-01-14 08:25:53','2023-01-14 08:25:53'),(328,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Ss, Label Y.NMSS.HDR.1/140123/SHi.1, 2 Karung.','info','printer-fill',1,5,5,'2023-01-14 08:25:54','2023-01-14 08:25:54'),(329,'Add Remaining of UV','Tambah Sisa Hasil Shell Of Nutmeg dari UV.','success','plus',1,5,5,'2023-01-14 08:25:58','2023-01-14 08:25:58'),(330,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Shell Of Nutmeg, Label Y.NMSON.HDR.1/140123/SHi.1, 2 Karung.','info','printer-fill',1,5,5,'2023-01-14 08:25:59','2023-01-14 08:25:59'),(331,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-14','danger','trash',1,5,5,'2023-01-14 08:26:34','2023-01-14 08:26:34'),(332,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-14 08:27:16','2023-01-14 08:27:16'),(333,'Save Sample','Simpan Sample Berhasil - 1 - 2023-01-14','success','plus',1,5,5,'2023-01-14 08:28:33','2023-01-14 08:28:33'),(334,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-14 08:41:51','2023-01-14 08:41:51'),(335,'Reset Detail Sample','Reset Detail Sample Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-14 08:45:41','2023-01-14 08:45:41'),(336,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-14 08:45:48','2023-01-14 08:45:48'),(337,'Reset Detail Sample','Reset Detail Sample Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-14 08:45:51','2023-01-14 08:45:51'),(338,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-14','danger','trash',1,5,5,'2023-01-14 08:46:01','2023-01-14 08:46:01'),(339,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-14 08:46:12','2023-01-14 08:46:12'),(340,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-14 08:46:38','2023-01-14 08:46:38'),(341,'Save Metal Detector','Simpan Metal Detector Berhasil - Shift 1 - P/1','success','plus',1,5,5,'2023-01-14 08:48:07','2023-01-14 08:48:07'),(342,'Delete Metal Detector','Hapus Metal Detector Berhasil - Shift 1 - P/1','danger','trash',1,5,5,'2023-01-14 08:48:13','2023-01-14 08:48:13'),(343,'Delete Metal Detector','Hapus Metal Detector Berhasil - Shift 1 - P/1','danger','trash',1,5,5,'2023-01-14 08:48:17','2023-01-14 08:48:17'),(344,'Save Metal Detector','Simpan Metal Detector Berhasil - Shift 1 - P/1','success','plus',1,5,5,'2023-01-14 08:48:24','2023-01-14 08:48:24'),(345,'Add Detail Metal Detector','Tambah Detail Metal Detector Berhasil - Y.NMBR.HDR.1/070123/Ai.1/1','success','plus',1,5,5,'2023-01-14 08:48:42','2023-01-14 08:48:42'),(346,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 2','warning','edit',1,5,5,'2023-01-14 11:16:25','2023-01-14 11:16:25'),(347,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 3','warning','edit',1,5,5,'2023-01-14 13:41:13','2023-01-14 13:41:13'),(348,'Add Detail Metal Detector','Tambah Detail Metal Detector Berhasil - Y.NMBR.HDR.1/070123/Ai.1/3','success','plus',1,5,5,'2023-01-14 13:41:24','2023-01-14 13:41:24'),(349,'Delete Detail Metal Detector','Hapus Detail Metal Detector Berhasil - Y.NMBR.HDR.1/070123/Ai.1/1','danger','trash',1,5,5,'2023-01-14 13:41:37','2023-01-14 13:41:37'),(350,'Delete Detail Metal Detector','Hapus Detail Metal Detector Berhasil - Y.NMBR.HDR.1/070123/Ai.1/3','danger','trash',1,5,5,'2023-01-14 13:41:37','2023-01-14 13:41:37'),(351,'Reset Detail Sample','Reset Detail Sample Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-14 13:41:48','2023-01-14 13:41:48'),(352,'Reset Detail Sample','Reset Detail Sample Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 2','warning','edit',1,5,5,'2023-01-14 13:41:50','2023-01-14 13:41:50'),(353,'Reset Detail Sample','Reset Detail Sample Berhasil - Y.NMBR.HDR.1/070123/Ai.1/ 3','warning','edit',1,5,5,'2023-01-14 13:41:53','2023-01-14 13:41:53'),(354,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-14','danger','trash',1,5,5,'2023-01-14 15:20:39','2023-01-14 15:20:39'),(355,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-14','danger','trash',1,5,5,'2023-01-14 15:21:11','2023-01-14 15:21:11'),(356,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2023-01-14 15:21:40','2023-01-14 15:21:40'),(357,'Add Remaining of UV','Tambah Sisa Hasil Shell Of Nutmeg dari UV.','success','plus',1,5,5,'2023-01-14 15:22:23','2023-01-14 15:22:23'),(358,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Shell Of Nutmeg, Label Y.NMSON.HDR.1/140123/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2023-01-14 15:22:25','2023-01-14 15:22:25'),(359,'Add Remaining of UV','Tambah Sisa Hasil Shell Of Nutmeg dari UV.','success','plus',1,5,5,'2023-01-14 15:22:43','2023-01-14 15:22:43'),(360,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Shell Of Nutmeg, Label Y.NMSON.HDR.1/140123/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2023-01-14 15:22:44','2023-01-14 15:22:44'),(361,'Save Sample','Simpan Sample Berhasil - 1 - 2023-01-14','success','plus',1,5,5,'2023-01-14 15:23:44','2023-01-14 15:23:44'),(362,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-14','danger','trash',1,5,5,'2023-01-14 15:24:28','2023-01-14 15:24:28'),(363,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-14','danger','trash',1,5,5,'2023-01-14 15:24:32','2023-01-14 15:24:32'),(364,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2023-01-14 15:24:37','2023-01-14 15:24:37'),(365,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2023-01-14 15:24:46','2023-01-14 15:24:46'),(366,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2023-01-14 15:24:50','2023-01-14 15:24:50'),(367,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2023-01-14 15:24:55','2023-01-14 15:24:55'),(368,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg 80-85 dari UV.','success','plus',1,5,5,'2023-01-14 15:25:04','2023-01-14 15:25:04'),(369,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg 80-85, Label Y.NM8085.HDR.1/140123/SHi.1, 2 Karung.','info','printer-fill',1,5,5,'2023-01-14 15:25:05','2023-01-14 15:25:05'),(370,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg Abcd dari UV.','success','plus',1,5,5,'2023-01-14 15:25:10','2023-01-14 15:25:10'),(371,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Abcd, Label Y.NMABCD.HDR.1/140123/SHi.1, 2 Karung.','info','printer-fill',1,5,5,'2023-01-14 15:25:12','2023-01-14 15:25:12'),(372,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg Broken dari UV.','success','plus',1,5,5,'2023-01-14 15:25:17','2023-01-14 15:25:17'),(373,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Broken, Label Y.NMBR.HDR.1/140123/SHi.1, 2 Karung.','info','printer-fill',1,5,5,'2023-01-14 15:25:18','2023-01-14 15:25:18'),(374,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg Ss dari UV.','success','plus',1,5,5,'2023-01-14 15:25:24','2023-01-14 15:25:24'),(375,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Ss, Label Y.NMSS.HDR.1/140123/SHi.1, 2 Karung.','info','printer-fill',1,5,5,'2023-01-14 15:25:25','2023-01-14 15:25:25'),(376,'Add Remaining of UV','Tambah Sisa Hasil Shell Of Nutmeg dari UV.','success','plus',1,5,5,'2023-01-14 15:25:36','2023-01-14 15:25:36'),(377,'Print Remaining UV Ultraviolet Finish','Print Sisa Hasil Ultraviolet Finish - By Product Shell Of Nutmeg, Label Y.NMSON.HDR.1/140123/SHi.1, 1 Karung.','info','printer-fill',1,5,5,'2023-01-14 15:25:38','2023-01-14 15:25:38'),(378,'Save Sample','Simpan Sample Berhasil - 1 - 2023-01-14','success','plus',1,5,5,'2023-01-14 15:25:55','2023-01-14 15:25:55'),(379,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-14','danger','trash',1,5,5,'2023-01-14 15:27:34','2023-01-14 15:27:34'),(380,'Save Sample','Simpan Sample Berhasil - 1 - 2023-01-14','success','plus',1,5,5,'2023-01-14 15:27:42','2023-01-14 15:27:42'),(381,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-14','danger','trash',1,5,5,'2023-01-14 15:31:35','2023-01-14 15:31:35'),(382,'Save Sample','Simpan Sample Berhasil - 1 - 2023-01-14','success','plus',1,5,5,'2023-01-14 15:31:43','2023-01-14 15:31:43'),(383,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-14 15:37:46','2023-01-14 15:37:46'),(384,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSON.HDR.1/140123/SHi.1/ 1','warning','edit',1,5,5,'2023-01-14 15:38:26','2023-01-14 15:38:26'),(385,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSON.HDR.1/140123/SHi.1/ 2','warning','edit',1,5,5,'2023-01-14 15:38:32','2023-01-14 15:38:32'),(386,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSON.HDR.1/140123/Pi.1/ 1','warning','edit',1,5,5,'2023-01-14 15:38:40','2023-01-14 15:38:40'),(387,'Save Metal Detector','Simpan Metal Detector Berhasil - Shift 2 - P/2','success','plus',1,5,5,'2023-01-14 15:39:15','2023-01-14 15:39:15'),(388,'Delete Metal Detector','Hapus Metal Detector Berhasil - Shift 1 - P/1','danger','trash',1,5,5,'2023-01-14 15:42:52','2023-01-14 15:42:52'),(389,'Delete Metal Detector','Hapus Metal Detector Berhasil - Shift 1 - P/2','danger','trash',1,5,5,'2023-01-14 15:42:56','2023-01-14 15:42:56'),(390,'Save Metal Detector','Simpan Metal Detector Berhasil - Shift 3 - P/3','success','plus',1,5,5,'2023-01-14 15:43:02','2023-01-14 15:43:02'),(391,'Update Detail Sample','Update Detail Sample Berhasil - Y.NM8085.HDR.1/140123/SHi.1/ 1','warning','edit',1,5,5,'2023-01-14 15:49:17','2023-01-14 15:49:17'),(392,'Update Detail Sample','Update Detail Sample Berhasil - Y.NM8085.HDR.1/140123/SHi.1/ 2','warning','edit',1,5,5,'2023-01-14 15:49:23','2023-01-14 15:49:23'),(393,'Add Detail Metal Detector','Tambah Detail Metal Detector Berhasil - Y.NMSON.HDR.1/140123/SHi.1/1','success','plus',1,5,5,'2023-01-14 15:49:33','2023-01-14 15:49:33');
/*!40000 ALTER TABLE `histories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `label_details`
--

DROP TABLE IF EXISTS `label_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `label_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_label` bigint NOT NULL,
  `no_bagian` bigint NOT NULL,
  `berat_bruto` double(10,2) NOT NULL,
  `berat_sak` double(10,2) NOT NULL,
  `berat_netto` double(10,2) NOT NULL,
  `label_detail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_detail_barcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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
INSERT INTO `label_details` VALUES (1,1,1,120.00,0.20,119.80,'X.NMSA.HDR.1/1','XNMSAHDR11',1,5,5,'2023-01-07 00:45:23','2023-01-07 01:10:07'),(2,1,2,130.00,0.20,129.80,'X.NMSA.HDR.1/2','XNMSAHDR12',1,5,5,'2023-01-07 00:45:45','2023-01-07 01:18:03'),(3,1,3,120.00,0.20,119.80,'X.NMSA.HDR.1/3','XNMSAHDR13',1,5,5,'2023-01-07 00:45:53','2023-01-07 01:18:13'),(4,1,4,150.00,0.20,149.80,'X.NMSA.HDR.1/4','XNMSAHDR14',0,5,5,'2023-01-07 00:46:02','2023-01-07 00:46:07'),(5,1,5,170.00,0.20,169.80,'X.NMSA.HDR.1/5','XNMSAHDR15',0,5,5,'2023-01-07 00:46:12','2023-01-07 00:46:17'),(6,1,6,120.00,0.20,119.80,'X.NMSA.HDR.1/6','XNMSAHDR16',0,5,5,'2023-01-07 00:54:42','2023-01-07 00:54:48'),(7,1,7,150.00,0.20,149.80,'X.NMSA.HDR.1/7','XNMSAHDR17',0,5,5,'2023-01-07 00:54:52','2023-01-07 00:54:56'),(9,1,8,120.00,0.20,119.80,'X.NMSA.HDR.1/8','XNMSAHDR18',0,5,5,'2023-01-07 00:55:59','2023-01-07 00:56:04'),(10,1,9,130.00,0.20,129.80,'X.NMSA.HDR.1/9','XNMSAHDR19',0,5,5,'2023-01-07 00:56:10','2023-01-07 00:56:14'),(11,1,10,150.00,0.20,149.80,'X.NMSA.HDR.1/10','XNMSAHDR110',0,5,5,'2023-01-07 00:56:21','2023-01-07 00:56:36'),(12,1,11,140.00,0.20,139.80,'X.NMSA.HDR.1/11','XNMSAHDR111',0,5,5,'2023-01-07 00:56:39','2023-01-07 00:56:52');
/*!40000 ALTER TABLE `label_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `labels`
--

DROP TABLE IF EXISTS `labels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `labels` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `label` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label_barcode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `berat_estimasi` double(10,2) NOT NULL,
  `no_po` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_bahan_baku` bigint NOT NULL,
  `id_supplier` bigint NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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
INSERT INTO `labels` VALUES (1,'X.NMSA.HDR.1','XNMSAHDR1',1500.00,'1',1,1,1,5,5,'2023-01-07 00:45:05','2023-01-07 00:45:05');
/*!40000 ALTER TABLE `labels` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lines`
--

DROP TABLE IF EXISTS `lines`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lines` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `line` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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
INSERT INTO `lines` VALUES (1,'A',1,5,5,'2023-01-05 07:25:04','2023-01-05 07:25:04'),(2,'B',1,5,5,'2023-01-05 07:25:09','2023-01-05 07:25:09'),(3,'C',1,5,5,'2023-01-05 07:25:12','2023-01-05 07:25:12'),(4,'D',1,5,5,'2023-01-05 07:25:15','2023-01-05 07:25:15');
/*!40000 ALTER TABLE `lines` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `menu_accesses`
--

DROP TABLE IF EXISTS `menu_accesses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `menu_accesses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `list_menu` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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
INSERT INTO `menu_accesses` VALUES (1,'Supervisor','SUP','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2023-01-09 15:29:23','2023-01-09 15:29:23'),(2,'Supervisor Produksi','SP','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2023-01-09 15:29:23','2023-01-09 15:29:23'),(3,'Super Admin','SA','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2023-01-09 15:29:23','2023-01-09 15:29:23'),(4,'Finance','FIN','Kedatangan Bahan Baku',1,1,1,'2023-01-09 15:29:23','2023-01-09 15:29:23'),(5,'Direktur Utama','DU','Kedatangan Bahan Baku',1,1,1,'2023-01-09 15:29:23','2023-01-09 15:29:23'),(6,'Manager Operasional','MO','Kedatangan Bahan Baku',1,1,1,'2023-01-09 15:29:23','2023-01-09 15:29:23'),(7,'HRD','HRD','Kedatangan Bahan Baku',1,1,1,'2023-01-09 15:29:23','2023-01-09 15:29:23'),(8,'Auditor','AUD','Kedatangan Bahan Baku',1,1,1,'2023-01-09 15:29:23','2023-01-09 15:29:23'),(9,'Kepala Warehouse','KWH','Kedatangan Bahan Baku',1,1,1,'2023-01-09 15:29:23','2023-01-09 15:29:23'),(10,'Admin Warehouse','AWH','Kedatangan Bahan Baku',1,1,1,'2023-01-09 15:29:23','2023-01-09 15:29:23'),(11,'Kepala Produksi','KP','Kedatangan Bahan Baku',1,1,1,'2023-01-09 15:29:23','2023-01-09 15:29:23'),(12,'Admin Produksi','AP','Kedatangan Bahan Baku',1,1,1,'2023-01-09 15:29:23','2023-01-09 15:29:23'),(13,'Karyawan Buruh','KB','Transfer Produksi,Cracking',1,1,1,'2023-01-09 15:29:23','2023-01-09 15:29:23'),(14,'Kepala Quality Control','KQC','Transfer Produksi,Cracking',1,1,1,'2023-01-09 15:29:23','2023-01-09 15:29:23'),(15,'Staff Quality Control','SQC','Transfer Produksi,Cracking',1,1,1,'2023-01-09 15:29:23','2023-01-09 15:29:23');
/*!40000 ALTER TABLE `menu_accesses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `methal_detector_details`
--

DROP TABLE IF EXISTS `methal_detector_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `methal_detector_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_pallet_production` bigint DEFAULT NULL,
  `id_methal_detector` bigint NOT NULL,
  `id_plug_sample` bigint NOT NULL,
  `id_plug_sample_detail` bigint NOT NULL,
  `id_ultraviolet` bigint NOT NULL,
  `status_sack` bigint DEFAULT NULL,
  `status_sample` bigint DEFAULT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `methal_detector_details`
--

LOCK TABLES `methal_detector_details` WRITE;
/*!40000 ALTER TABLE `methal_detector_details` DISABLE KEYS */;
INSERT INTO `methal_detector_details` VALUES (7,3,7,58,228,84,NULL,NULL,0,5,5,'2023-01-14 15:49:32','2023-01-14 15:49:32');
/*!40000 ALTER TABLE `methal_detector_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `methal_detectors`
--

DROP TABLE IF EXISTS `methal_detectors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `methal_detectors` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_pallet_production` bigint NOT NULL,
  `shift` bigint NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `methal_detectors`
--

LOCK TABLES `methal_detectors` WRITE;
/*!40000 ALTER TABLE `methal_detectors` DISABLE KEYS */;
INSERT INTO `methal_detectors` VALUES (7,3,2,0,5,5,'2023-01-14 15:43:02','2023-01-14 15:43:02');
/*!40000 ALTER TABLE `methal_detectors` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pallet_productions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `pallet_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pallet_code_barcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pallet_content` int DEFAULT NULL,
  `status` int NOT NULL,
  `status_sample` int DEFAULT NULL,
  `status_methal_detector` int DEFAULT NULL,
  `status_rapid_test` int DEFAULT NULL,
  `status_racking` int DEFAULT NULL,
  `status_authority_product` int DEFAULT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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
INSERT INTO `pallet_productions` VALUES (1,'P/1','P1',0,1,NULL,1,1,NULL,NULL,5,5,'2023-01-05 07:26:20','2023-01-05 07:26:20'),(2,'P/2','P2',0,1,1,1,1,NULL,NULL,5,5,'2023-01-05 07:27:22','2023-01-05 07:27:22'),(3,'P/3','P3',0,1,1,1,1,NULL,NULL,5,5,'2023-01-05 07:27:26','2023-01-05 07:27:26'),(4,'P/4','P4',0,1,1,1,1,NULL,NULL,5,5,'2023-01-05 07:27:38','2023-01-05 07:27:38');
/*!40000 ALTER TABLE `pallet_productions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pallet_warehouses`
--

DROP TABLE IF EXISTS `pallet_warehouses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pallet_warehouses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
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
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `plug_sample_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_plug_sample` bigint NOT NULL,
  `id_ultraviolet` bigint NOT NULL,
  `label_sample` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `no_bagian` int NOT NULL,
  `berat_sampel` double(10,2) DEFAULT NULL,
  `sampel` double(10,2) DEFAULT NULL,
  `hasil_sampel` double(10,2) DEFAULT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `label_sample_barcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=255 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `plug_sample_details`
--

LOCK TABLES `plug_sample_details` WRITE;
/*!40000 ALTER TABLE `plug_sample_details` DISABLE KEYS */;
INSERT INTO `plug_sample_details` VALUES (228,58,84,'Y.NMSON.HDR.1/140123/SHi.1/1',1,10.04,0.00,10.04,1,5,5,'2023-01-14 15:31:42','2023-01-14 15:49:32','YNMSONHDR1140123SHi11'),(229,58,85,'Y.NMSON.HDR.1/140123/SHi.1/2',2,10.04,0.00,10.04,0,5,5,'2023-01-14 15:31:42','2023-01-14 15:38:32','YNMSONHDR1140123SHi12'),(230,58,86,'Y.NM8085.HDR.1/140123/SHi.1/1',1,10.04,0.10,9.94,0,5,5,'2023-01-14 15:31:42','2023-01-14 15:49:17','YNM8085HDR1140123SHi11'),(231,58,86,'Y.NM8085.HDR.1/140123/SHi.1/2',2,10.04,0.10,9.94,0,5,5,'2023-01-14 15:31:42','2023-01-14 15:49:23','YNM8085HDR1140123SHi12'),(232,58,87,'Y.NMABCD.HDR.1/140123/SHi.1/1',1,10.04,NULL,0.00,0,5,5,'2023-01-14 15:31:42','2023-01-14 15:31:42','YNMABCDHDR1140123SHi11'),(233,58,87,'Y.NMABCD.HDR.1/140123/SHi.1/2',2,10.04,NULL,0.00,0,5,5,'2023-01-14 15:31:42','2023-01-14 15:31:42','YNMABCDHDR1140123SHi12'),(234,58,88,'Y.NMBR.HDR.1/140123/SHi.1/1',1,10.04,NULL,0.00,0,5,5,'2023-01-14 15:31:43','2023-01-14 15:31:43','YNMBRHDR1140123SHi11'),(235,58,88,'Y.NMBR.HDR.1/140123/SHi.1/2',2,10.04,NULL,0.00,0,5,5,'2023-01-14 15:31:43','2023-01-14 15:31:43','YNMBRHDR1140123SHi12'),(236,58,89,'Y.NMSS.HDR.1/140123/SHi.1/1',1,10.04,NULL,0.00,0,5,5,'2023-01-14 15:31:43','2023-01-14 15:31:43','YNMSSHDR1140123SHi11'),(237,58,89,'Y.NMSS.HDR.1/140123/SHi.1/2',2,10.04,NULL,0.00,0,5,5,'2023-01-14 15:31:43','2023-01-14 15:31:43','YNMSSHDR1140123SHi12'),(238,58,90,'Y.NMSON.HDR.1/140123/Pi.1/1',1,10.04,0.00,10.04,0,5,5,'2023-01-14 15:31:43','2023-01-14 15:38:40','YNMSONHDR1140123Pi11'),(239,59,19,'Y.NMBR.HDR.1/070123/Ai.1/1',1,10.04,NULL,0.00,0,5,5,'2023-01-14 15:37:46','2023-01-14 15:37:46','YNMBRHDR1070123Ai11'),(240,59,19,'Y.NMBR.HDR.1/070123/Ai.1/2',2,10.04,NULL,0.00,0,5,5,'2023-01-14 15:37:46','2023-01-14 15:37:46','YNMBRHDR1070123Ai12'),(241,59,19,'Y.NMBR.HDR.1/070123/Ai.1/3',3,10.04,NULL,0.00,0,5,5,'2023-01-14 15:37:46','2023-01-14 15:37:46','YNMBRHDR1070123Ai13'),(242,59,19,'Y.NMBR.HDR.1/070123/Ai.1/4',4,10.04,NULL,0.00,0,5,5,'2023-01-14 15:37:46','2023-01-14 15:37:46','YNMBRHDR1070123Ai14'),(243,59,19,'Y.NMBR.HDR.1/070123/Ai.1/5',5,10.04,NULL,0.00,0,5,5,'2023-01-14 15:37:46','2023-01-14 15:37:46','YNMBRHDR1070123Ai15'),(244,59,21,'Y.NM8085.HDR.1/070123/Ai.1/1',1,10.04,NULL,0.00,0,5,5,'2023-01-14 15:37:46','2023-01-14 15:37:46','YNM8085HDR1070123Ai11'),(245,59,21,'Y.NM8085.HDR.1/070123/Ai.1/2',2,10.04,NULL,0.00,0,5,5,'2023-01-14 15:37:46','2023-01-14 15:37:46','YNM8085HDR1070123Ai12'),(246,59,21,'Y.NM8085.HDR.1/070123/Ai.1/3',3,10.04,NULL,0.00,0,5,5,'2023-01-14 15:37:46','2023-01-14 15:37:46','YNM8085HDR1070123Ai13'),(247,59,21,'Y.NM8085.HDR.1/070123/Ai.1/4',4,10.04,NULL,0.00,0,5,5,'2023-01-14 15:37:46','2023-01-14 15:37:46','YNM8085HDR1070123Ai14'),(248,59,21,'Y.NM8085.HDR.1/070123/Ai.1/5',5,10.04,NULL,0.00,0,5,5,'2023-01-14 15:37:46','2023-01-14 15:37:46','YNM8085HDR1070123Ai15'),(249,59,23,'Y.NMABCD.HDR.1/070123/Ai.1/1',1,10.04,NULL,0.00,0,5,5,'2023-01-14 15:37:46','2023-01-14 15:37:46','YNMABCDHDR1070123Ai11'),(250,59,23,'Y.NMABCD.HDR.1/070123/Ai.1/2',2,10.04,NULL,0.00,0,5,5,'2023-01-14 15:37:46','2023-01-14 15:37:46','YNMABCDHDR1070123Ai12'),(251,59,23,'Y.NMABCD.HDR.1/070123/Ai.1/3',3,10.04,NULL,0.00,0,5,5,'2023-01-14 15:37:46','2023-01-14 15:37:46','YNMABCDHDR1070123Ai13'),(252,59,23,'Y.NMABCD.HDR.1/070123/Ai.1/4',4,10.04,NULL,0.00,0,5,5,'2023-01-14 15:37:46','2023-01-14 15:37:46','YNMABCDHDR1070123Ai14'),(253,59,23,'Y.NMABCD.HDR.1/070123/Ai.1/5',5,10.04,NULL,0.00,0,5,5,'2023-01-14 15:37:46','2023-01-14 15:37:46','YNMABCDHDR1070123Ai15'),(254,59,37,'Y.NMSON.HDR.1/070123/Ai.1/1',1,10.04,NULL,0.00,0,5,5,'2023-01-14 15:37:46','2023-01-14 15:37:46','YNMSONHDR1070123Ai11');
/*!40000 ALTER TABLE `plug_sample_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `plug_samples`
--

DROP TABLE IF EXISTS `plug_samples`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `plug_samples` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `shift` bigint NOT NULL,
  `id_production` bigint DEFAULT NULL,
  `id_label` bigint DEFAULT NULL,
  `date_sample` date NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=60 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `plug_samples`
--

LOCK TABLES `plug_samples` WRITE;
/*!40000 ALTER TABLE `plug_samples` DISABLE KEYS */;
INSERT INTO `plug_samples` VALUES (58,1,0,1,'2023-01-14',0,5,5,'2023-01-14 15:31:42','2023-01-14 15:31:42'),(59,1,1,1,'2023-01-14',0,5,5,'2023-01-14 15:37:46','2023-01-14 15:37:46');
/*!40000 ALTER TABLE `plug_samples` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pre_crackings`
--

DROP TABLE IF EXISTS `pre_crackings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pre_crackings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_production` bigint NOT NULL,
  `id_label` bigint NOT NULL,
  `no_bagian` bigint NOT NULL,
  `berat_netto_pre_crack` double(10,2) NOT NULL,
  `berat_kusam` double(10,2) NOT NULL,
  `berat_tidak_kusam` double(10,2) NOT NULL,
  `susut_pre_crack` double(10,2) NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `production_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_production` bigint NOT NULL,
  `id_label` bigint NOT NULL,
  `no_bagian` bigint NOT NULL,
  `berat_bruto_tf` double(10,2) NOT NULL,
  `berat_sak_tf` double(10,2) NOT NULL,
  `berat_netto_tf` double(10,2) NOT NULL,
  `berat_bersih` double(10,2) NOT NULL,
  `susut` double(10,2) NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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
INSERT INTO `production_details` VALUES (1,1,1,1,119.00,0.20,119.80,118.80,1.00,1,5,5,'2023-01-07 01:10:07','2023-01-07 01:18:59'),(2,1,1,2,129.00,0.20,129.80,128.80,1.00,1,5,5,'2023-01-07 01:18:03','2023-01-07 01:19:16'),(3,1,1,3,119.00,0.20,119.80,118.80,1.00,1,5,5,'2023-01-07 01:18:13','2023-01-07 01:19:09');
/*!40000 ALTER TABLE `production_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `productions`
--

DROP TABLE IF EXISTS `productions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `productions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tanggal_permintaan` date NOT NULL,
  `id_label` bigint NOT NULL,
  `shift` int NOT NULL,
  `jumlah_permintaan` bigint NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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
INSERT INTO `productions` VALUES (1,'2023-01-07',1,1,3,1,5,5,'2023-01-07 01:09:28','2023-01-07 01:09:28');
/*!40000 ALTER TABLE `productions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `racking_details`
--

DROP TABLE IF EXISTS `racking_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `racking_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_pallet_production` bigint DEFAULT NULL,
  `id_racking` bigint NOT NULL,
  `id_methal_detector` bigint NOT NULL,
  `id_metal_detector_detail` bigint NOT NULL,
  `id_plug_sample` bigint NOT NULL,
  `id_plug_sample_detail` bigint NOT NULL,
  `id_ultraviolet` bigint NOT NULL,
  `status_sack` bigint NOT NULL,
  `status_merge` bigint NOT NULL,
  `id_merger_to_pallet` bigint NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rackings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_pallet_production` bigint NOT NULL,
  `shift` bigint NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rapid_test_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `rapid_tests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `raw_materials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `no_kode_bahan_baku` bigint DEFAULT NULL,
  `kode_bahan_baku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_bahan_baku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `produk_bahan_baku` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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
INSERT INTO `raw_materials` VALUES (1,1,'NMSA','Nutmeg In Shell A','Nutmeg Bwp,Jamur Abcd Visual,Jamur Bwp Visual,Jamur Ss Visual,Shell Of Nutmeg,Kulit Tempel,Debu Shell,Nutmeg Abcd,Nutmeg Ss,Nutmeg 80-85',1,5,5,'2023-01-05 07:29:45','2023-01-05 07:30:10');
/*!40000 ALTER TABLE `raw_materials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reports`
--

DROP TABLE IF EXISTS `reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reports` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reprocesses` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_production` bigint NOT NULL,
  `id_label` bigint NOT NULL,
  `id_share_line` bigint NOT NULL,
  `no_bagian` bigint NOT NULL,
  `no_urut` bigint NOT NULL,
  `produk_bahan_baku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `berat_bruto_reproses` double(10,2) NOT NULL,
  `berat_keranjang_reproses` double(10,2) NOT NULL,
  `berat_netto_reproses` double(10,2) NOT NULL,
  `susut_reproses` double(10,2) DEFAULT NULL,
  `total_reproses` int DEFAULT NULL,
  `transfer_finish_sorting` int DEFAULT NULL,
  `transfer_reject_sorting` int DEFAULT NULL,
  `status_sorting` int NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sack_weights` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sack_weight` double(10,2) NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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
INSERT INTO `sack_weights` VALUES (1,0.20,1,5,5,'2023-01-05 07:27:47','2023-01-05 07:27:47'),(2,0.50,1,5,5,'2023-01-05 07:27:53','2023-01-05 07:27:53'),(3,0.75,1,5,5,'2023-01-05 07:28:00','2023-01-05 07:28:00'),(4,1.00,1,5,5,'2023-01-05 07:28:03','2023-01-05 07:28:03'),(5,2.00,1,5,5,'2023-01-05 07:28:07','2023-01-05 07:28:07');
/*!40000 ALTER TABLE `sack_weights` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `share_lines`
--

DROP TABLE IF EXISTS `share_lines`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `share_lines` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_production` bigint NOT NULL,
  `id_label` bigint NOT NULL,
  `line` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_leader` bigint NOT NULL,
  `id_user_line` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_supervisor` bigint NOT NULL,
  `shift` bigint NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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
INSERT INTO `share_lines` VALUES (1,1,1,'A',1,'2,3',5,1,1,5,5,'2023-01-07 01:20:16','2023-01-07 01:20:16'),(2,1,1,'B',1,'2,3',5,2,1,5,5,'2023-01-13 11:48:27','2023-01-13 11:48:27'),(3,1,1,'C',1,'2,3',5,3,1,5,5,'2023-01-14 03:10:46','2023-01-14 03:10:46');
/*!40000 ALTER TABLE `share_lines` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `shifts`
--

DROP TABLE IF EXISTS `shifts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `shifts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `shift` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `work_hour_first` time NOT NULL,
  `work_hour_last` time NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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
INSERT INTO `shifts` VALUES (1,'Shift 1','07:00:00','12:00:00',1,5,5,'2023-01-05 07:23:32','2023-01-05 07:24:09'),(2,'Shift 2','12:00:00','17:00:00',1,5,5,'2023-01-05 07:24:28','2023-01-05 07:24:28'),(3,'Shift 3','19:00:00','00:00:00',1,5,5,'2023-01-05 07:24:48','2023-01-05 07:24:48');
/*!40000 ALTER TABLE `shifts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sortings`
--

DROP TABLE IF EXISTS `sortings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sortings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_production` bigint NOT NULL,
  `id_label` bigint NOT NULL,
  `id_share_line` bigint NOT NULL,
  `no_bagian` bigint NOT NULL,
  `no_urut` bigint NOT NULL,
  `produk_bahan_baku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `berat_bruto_sorting` double(10,2) NOT NULL,
  `berat_keranjang_sorting` double(10,2) NOT NULL,
  `berat_netto_sorting` double(10,2) NOT NULL,
  `susut_sorting` double(10,2) DEFAULT NULL,
  `total_reproses` int DEFAULT NULL,
  `status_sorting` int NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sortings`
--

LOCK TABLES `sortings` WRITE;
/*!40000 ALTER TABLE `sortings` DISABLE KEYS */;
INSERT INTO `sortings` VALUES (1,1,1,1,1,1,'Nutmeg Bwp',20.00,1.00,19.00,33.80,0,1,1,5,5,'2023-01-07 01:21:31','2023-01-07 01:25:49'),(2,1,1,1,1,2,'Nutmeg Abcd',20.00,1.00,19.00,33.80,0,1,3,5,5,'2023-01-07 01:21:31','2023-01-07 02:02:03'),(4,1,1,1,1,4,'Nutmeg 80-85',20.00,1.00,19.00,33.80,0,1,3,5,5,'2023-01-07 01:21:31','2023-01-07 02:01:47'),(5,1,1,1,1,5,'Shell Of Nutmeg',20.00,1.00,19.00,33.80,0,1,9,5,5,'2023-01-07 01:21:31','2023-01-12 10:49:13'),(6,1,1,1,1,1,'Nutmeg Ss',10.00,1.00,9.00,33.80,0,1,3,5,5,'2023-01-07 01:25:37','2023-01-07 02:17:32'),(7,1,1,2,2,1,'Nutmeg Bwp',20.00,1.00,19.00,33.80,0,1,1,5,5,'2023-01-13 11:50:09','2023-01-13 11:51:02'),(8,1,1,2,2,2,'Shell Of Nutmeg',20.00,1.00,19.00,33.80,0,1,9,5,5,'2023-01-13 11:50:09','2023-01-13 11:52:43'),(9,1,1,2,2,3,'Nutmeg Abcd',20.00,1.00,19.00,33.80,0,1,3,5,5,'2023-01-13 11:50:09','2023-01-13 11:53:19'),(10,1,1,2,2,4,'Nutmeg Ss',20.00,1.00,19.00,33.80,0,1,3,5,5,'2023-01-13 11:50:09','2023-01-13 11:53:25'),(11,1,1,2,2,5,'Nutmeg 80-85',20.00,1.00,19.00,33.80,0,1,3,5,5,'2023-01-13 11:50:09','2023-01-13 11:53:30'),(12,1,1,3,3,1,'Nutmeg Bwp',20.00,1.00,19.00,23.80,0,1,1,5,5,'2023-01-14 03:13:15','2023-01-14 04:22:58'),(13,1,1,3,3,2,'Nutmeg Abcd',20.00,1.00,19.00,23.80,0,1,3,5,5,'2023-01-14 03:13:15','2023-01-14 04:24:22'),(14,1,1,3,3,3,'Nutmeg Ss',20.00,1.00,19.00,23.80,0,1,3,5,5,'2023-01-14 03:13:15','2023-01-14 04:24:27'),(15,1,1,3,3,4,'Nutmeg 80-85',20.00,1.00,19.00,23.80,0,1,3,5,5,'2023-01-14 03:13:15','2023-01-14 04:23:47'),(16,1,1,3,3,5,'Shell Of Nutmeg',20.00,1.00,19.00,23.80,0,1,9,5,5,'2023-01-14 03:13:15','2023-01-14 08:18:59');
/*!40000 ALTER TABLE `sortings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `suppliers`
--

DROP TABLE IF EXISTS `suppliers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `suppliers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_supplier` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_supplier` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_kode_supplier` bigint NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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
INSERT INTO `suppliers` VALUES (1,'Hendra','HDR',1,1,5,5,'2023-01-05 07:25:40','2023-01-05 07:25:40');
/*!40000 ALTER TABLE `suppliers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `transactions`
--

DROP TABLE IF EXISTS `transactions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transactions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `ultraviolets` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_production` bigint NOT NULL,
  `id_label` bigint NOT NULL,
  `id_share_line` bigint DEFAULT NULL,
  `no_bagian` bigint NOT NULL,
  `produk_bahan_baku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `berat_bruto_ultraviolet` double(10,2) NOT NULL,
  `berat_keranjang_ultraviolet` double(10,2) NOT NULL,
  `berat_netto_ultraviolet` double(10,2) NOT NULL,
  `susut_ultraviolet` double(10,2) NOT NULL,
  `status_sorting` int NOT NULL,
  `status_final` int DEFAULT NULL,
  `total_berat` double(10,2) DEFAULT NULL,
  `ketentuan_karung` double(10,2) DEFAULT NULL,
  `hasil_bagi_karung` int DEFAULT NULL,
  `sisa_hasil_berat` double(10,2) DEFAULT NULL,
  `sisa_hasil_berat_sh` double(10,2) DEFAULT NULL,
  `produk_awal` bigint DEFAULT NULL,
  `produk_akhir` bigint DEFAULT NULL,
  `metode` int DEFAULT NULL,
  `status_ultraviolet` int NOT NULL,
  `label_ultraviolet` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_ultraviolet_barcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_sample` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int NOT NULL,
  `status_sample` int DEFAULT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=91 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ultraviolets`
--

LOCK TABLES `ultraviolets` WRITE;
/*!40000 ALTER TABLE `ultraviolets` DISABLE KEYS */;
INSERT INTO `ultraviolets` VALUES (19,1,1,1,1,'Nutmeg Broken',18.00,1.00,17.00,1.00,1,1,18.00,10.04,5,6.96,NULL,NULL,NULL,NULL,0,'Y.NMBR.HDR.1/070123/Ai.1','YNMBRHDR1070123Ai1','YNMBRHDR1',1,1,5,5,'2023-01-07 02:01:40','2023-01-14 15:37:46'),(20,1,1,1,1,'Jamur UV Nutmeg Broken',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-07 02:01:40','2023-01-07 02:01:40'),(21,1,1,1,2,'Nutmeg 80-85',19.00,1.00,18.00,1.00,1,1,19.00,10.04,5,7.96,NULL,NULL,NULL,NULL,0,'Y.NM8085.HDR.1/070123/Ai.1','YNM8085HDR1070123Ai1','YNM8085HDR1',1,1,5,5,'2023-01-07 02:01:47','2023-01-14 15:37:46'),(22,1,1,1,2,'Jamur UV Nutmeg 80-85',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-07 02:01:47','2023-01-07 02:01:47'),(23,1,1,1,3,'Nutmeg Abcd',19.00,1.00,18.00,1.00,1,1,19.00,10.04,5,7.96,NULL,NULL,NULL,NULL,0,'Y.NMABCD.HDR.1/070123/Ai.1','YNMABCDHDR1070123Ai1','YNMABCDHDR1',1,1,5,5,'2023-01-07 02:02:03','2023-01-14 15:37:46'),(24,1,1,1,3,'Jamur UV Nutmeg Abcd',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-07 02:02:03','2023-01-07 02:02:03'),(29,1,1,1,4,'Nutmeg Ss',9.00,1.00,8.00,1.00,1,1,9.00,8.00,1,8.00,NULL,NULL,NULL,NULL,0,'Y.NMSS.HDR.1/070123/Ai.1','YNMSSHDR1070123Ai1','YNMSSHDR1',0,0,5,5,'2023-01-07 02:17:31','2023-01-14 15:25:24'),(30,1,1,1,4,'Jamur UV Nutmeg Ss',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-07 02:17:32','2023-01-07 02:17:32'),(37,1,1,1,1,'Shell Of Nutmeg',20.00,1.00,19.00,33.80,1,1,19.00,10.04,1,8.96,NULL,NULL,NULL,NULL,95,'Y.NMSON.HDR.1/070123/Ai.1','YNMSONHDR1070123Ai1','YNMSONHDR1',1,1,5,5,'2023-01-12 10:49:13','2023-01-14 15:37:46'),(38,1,1,2,2,'Shell Of Nutmeg',20.00,1.00,19.00,33.80,1,1,19.00,10.04,1,8.96,NULL,NULL,NULL,NULL,95,'Y.NMSON.HDR.1/130123/Bi.2','YNMSONHDR1130123Bi2','YNMSONHDR1',0,0,5,5,'2023-01-13 11:52:43','2023-01-14 15:22:23'),(39,1,1,2,3,'Nutmeg Broken',18.00,1.00,17.00,1.00,1,1,18.00,10.04,1,6.96,NULL,NULL,NULL,NULL,0,'Y.NMBR.HDR.1/130123/Bi.2','YNMBRHDR1130123Bi2','YNMBRHDR1',0,0,5,5,'2023-01-13 11:53:09','2023-01-14 15:25:17'),(40,1,1,2,3,'Jamur UV Nutmeg Broken',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-13 11:53:09','2023-01-13 11:53:09'),(41,1,1,2,4,'Nutmeg Abcd',19.00,1.00,18.00,1.00,1,1,19.00,10.04,1,7.96,NULL,NULL,NULL,NULL,0,'Y.NMABCD.HDR.1/130123/Bi.2','YNMABCDHDR1130123Bi2','YNMABCDHDR1',0,0,5,5,'2023-01-13 11:53:19','2023-01-14 15:25:10'),(42,1,1,2,4,'Jamur UV Nutmeg Abcd',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-13 11:53:19','2023-01-13 11:53:19'),(43,1,1,2,5,'Nutmeg Ss',19.00,1.00,18.00,1.00,1,1,19.00,10.04,1,7.96,NULL,NULL,NULL,NULL,0,'Y.NMSS.HDR.1/130123/Bi.2','YNMSSHDR1130123Bi2','YNMSSHDR1',0,0,5,5,'2023-01-13 11:53:25','2023-01-14 15:25:24'),(44,1,1,2,5,'Jamur UV Nutmeg Ss',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-13 11:53:25','2023-01-13 11:53:25'),(45,1,1,2,6,'Nutmeg 80-85',19.00,1.00,18.00,1.00,1,1,19.00,10.04,1,7.96,NULL,NULL,NULL,NULL,0,'Y.NM8085.HDR.1/130123/Bi.2','YNM8085HDR1130123Bi2','YNM8085HDR1',0,0,5,5,'2023-01-13 11:53:30','2023-01-14 15:25:04'),(46,1,1,2,6,'Jamur UV Nutmeg 80-85',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-13 11:53:30','2023-01-13 11:53:30'),(53,1,1,3,1,'Nutmeg 80-85',19.00,1.00,18.00,1.00,1,1,19.00,10.04,1,7.96,NULL,NULL,NULL,NULL,0,'Y.NM8085.HDR.1/140123/Ci.3','YNM8085HDR1140123Ci3','YNM8085HDR1',0,0,5,5,'2023-01-14 04:23:47','2023-01-14 15:25:04'),(54,1,1,3,1,'Jamur UV Nutmeg 80-85',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-14 04:23:47','2023-01-14 04:23:47'),(55,1,1,3,2,'Nutmeg Broken',19.00,1.00,18.00,0.00,1,1,18.00,10.04,1,7.96,NULL,NULL,NULL,NULL,0,'Y.NMBR.HDR.1/140123/Ci.3','YNMBRHDR1140123Ci3','YNMBRHDR1',0,0,5,5,'2023-01-14 04:23:53','2023-01-14 15:25:17'),(56,1,1,3,2,'Jamur UV Nutmeg Broken',0.00,0.00,0.00,0.00,0,0,0.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-14 04:23:53','2023-01-14 04:23:53'),(57,1,1,3,3,'Nutmeg Abcd',19.00,1.00,18.00,1.00,1,1,19.00,10.04,1,7.96,NULL,NULL,NULL,NULL,0,'Y.NMABCD.HDR.1/140123/Ci.3','YNMABCDHDR1140123Ci3','YNMABCDHDR1',0,0,5,5,'2023-01-14 04:24:22','2023-01-14 15:25:10'),(58,1,1,3,3,'Jamur UV Nutmeg Abcd',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-14 04:24:22','2023-01-14 04:24:22'),(59,1,1,3,4,'Nutmeg Ss',19.00,1.00,18.00,1.00,1,1,19.00,10.04,1,7.96,NULL,NULL,NULL,NULL,0,'Y.NMSS.HDR.1/140123/Ci.3','YNMSSHDR1140123Ci3','YNMSSHDR1',0,0,5,5,'2023-01-14 04:24:27','2023-01-14 15:25:24'),(60,1,1,3,4,'Jamur UV Nutmeg Ss',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-14 04:24:27','2023-01-14 04:24:27'),(78,1,1,3,3,'Shell Of Nutmeg',20.00,1.00,19.00,23.80,1,1,19.00,10.04,1,8.96,NULL,NULL,NULL,NULL,95,'Y.NMSON.HDR.1/140123/Ci.3','YNMSONHDR1140123Ci3','YNMSONHDR1',0,0,5,5,'2023-01-14 08:18:59','2023-01-14 15:22:43'),(84,0,1,NULL,1,'Shell Of Nutmeg',0.00,0.00,0.00,0.00,1,1,17.92,10.04,1,7.88,NULL,NULL,NULL,NULL,93,'Y.NMSON.HDR.1/140123/SHi.1','YNMSONHDR1140123SHi1','YNMSONHDR1',1,1,5,5,'2023-01-14 15:22:23','2023-01-14 15:31:42'),(85,0,1,NULL,2,'Shell Of Nutmeg',0.00,0.00,0.00,0.00,1,1,16.84,10.04,1,6.80,NULL,NULL,NULL,NULL,93,'Y.NMSON.HDR.1/140123/SHi.1','YNMSONHDR1140123SHi1','YNMSONHDR1',1,1,5,5,'2023-01-14 15:22:43','2023-01-14 15:31:42'),(86,0,1,NULL,1,'Nutmeg 80-85',0.00,0.00,0.00,0.00,1,1,23.88,10.04,2,3.80,3.80,NULL,NULL,NULL,93,'Y.NM8085.HDR.1/140123/SHi.1','YNM8085HDR1140123SHi1','YNM8085HDR1',1,1,5,5,'2023-01-14 15:25:04','2023-01-14 15:31:42'),(87,0,1,NULL,1,'Nutmeg Abcd',0.00,0.00,0.00,0.00,1,1,23.88,10.04,2,3.80,3.80,NULL,NULL,NULL,93,'Y.NMABCD.HDR.1/140123/SHi.1','YNMABCDHDR1140123SHi1','YNMABCDHDR1',1,1,5,5,'2023-01-14 15:25:10','2023-01-14 15:31:42'),(88,0,1,NULL,1,'Nutmeg Broken',0.00,0.00,0.00,0.00,1,1,21.88,10.04,2,1.80,1.80,NULL,NULL,NULL,93,'Y.NMBR.HDR.1/140123/SHi.1','YNMBRHDR1140123SHi1','YNMBRHDR1',1,1,5,5,'2023-01-14 15:25:17','2023-01-14 15:31:43'),(89,0,1,NULL,1,'Nutmeg Ss',0.00,0.00,0.00,0.00,1,1,23.92,10.04,2,3.84,3.84,NULL,NULL,NULL,93,'Y.NMSS.HDR.1/140123/SHi.1','YNMSSHDR1140123SHi1','YNMSSHDR1',1,1,5,5,'2023-01-14 15:25:24','2023-01-14 15:31:43'),(90,0,1,NULL,1,'Shell Of Nutmeg',0.00,0.00,0.00,0.00,1,1,14.68,10.04,1,4.64,4.64,NULL,NULL,NULL,92,'Y.NMSON.HDR.1/140123/Pi.1','YNMSONHDR1140123Pi1','YNMSONHDR1',1,1,5,5,'2023-01-14 15:25:36','2023-01-14 15:31:43');
/*!40000 ALTER TABLE `ultraviolets` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `staff_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_sdm` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `two_factor_secret` text COLLATE utf8mb4_unicode_ci,
  `two_factor_recovery_codes` text COLLATE utf8mb4_unicode_ci,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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
INSERT INTO `users` VALUES (1,'Administrator',NULL,NULL,NULL,1,'SA','administrator@gmail.com',NULL,'$2y$10$d4lbXi0hiGjIbBbbekT7Mum4GsmcRrLJYSIiSw9mGT1kfRkNw1ShC',NULL,NULL,NULL,1,1,NULL,'2023-01-09 15:29:22','2023-01-09 15:29:22'),(2,'Developer',NULL,NULL,NULL,1,'SA','developer@gmail.com',NULL,'$2y$10$xgvuIzXs.nbgE/ohC5MzLe1.BIcYn6Oh2EjiMcf5G6fsDnck2vxRC',NULL,NULL,NULL,2,2,NULL,'2023-01-09 15:29:22','2023-01-09 15:29:22'),(3,'Programmer',NULL,NULL,NULL,1,'SA','programmer@gmail.com',NULL,'$2y$10$pmlnW7rP6ufq0Z2Tn2Iyjuz1eT4tNlMmadZaGjSWcwLlrj8E0tGA.',NULL,NULL,NULL,3,3,NULL,'2023-01-09 15:29:22','2023-01-09 15:29:22'),(4,'User',NULL,NULL,NULL,0,'FIN','user@gmail.com',NULL,'$2y$10$JTxDUiBW5ffGFQK3F/n.0u0cwcUJWnm.TdRNdyC72.6OCrT.02aPi',NULL,NULL,NULL,4,4,NULL,'2023-01-09 15:29:22','2023-01-09 15:29:22'),(5,'Akbar Bintang Mahendra',NULL,NULL,NULL,1,'SA','akbarbintangmahendra@gmail.com',NULL,'$2y$10$HkMPUKDatV4UeipaV3Y6aejV1gybvE7TKLLsyvaSOeJM8h7bqYsj.',NULL,NULL,NULL,5,5,'K65pBg84nob7VQwiiFGVtlXSRkc3yeDUUbTvOdfnKL8062rb4ZHvvEG0LzW7','2023-01-09 15:29:23','2023-01-09 15:29:23');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `websites`
--

DROP TABLE IF EXISTS `websites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `websites` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `work_in_progress` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_pallet_production` bigint NOT NULL,
  `id_ultraviolet` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_karung` int NOT NULL,
  `max_contains` int NOT NULL,
  `status_contains` int NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `work_in_progress_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_work_in_progress` bigint NOT NULL,
  `id_pallet_production` bigint NOT NULL,
  `id_ultraviolet` bigint NOT NULL,
  `label_wip` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `shift` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_bagian` int NOT NULL,
  `sampel` double(10,2) NOT NULL,
  `hasil_sampel` double(10,2) NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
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

-- Dump completed on 2023-01-14 22:54:00
