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
  `id_rapid_test` bigint NOT NULL,
  `id_rapid_test_detail` bigint NOT NULL,
  `id_metal_detector` bigint NOT NULL,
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
INSERT INTO `crackings` VALUES (1,1,1,1,0.00,0.00,149.00,0.20,149.00,148.80,0.00,1.00,'0','0',1,5,5,'2023-01-15 04:03:06','2023-01-15 04:05:31'),(2,1,1,2,0.00,0.00,149.00,0.20,149.00,148.80,0.00,1.00,'0','0',1,5,5,'2023-01-15 04:03:13','2023-01-15 07:19:36'),(3,1,1,3,0.00,0.00,149.00,0.20,149.00,148.80,0.00,1.00,'0','0',1,5,5,'2023-01-15 04:03:28','2023-01-15 07:26:58');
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
) ENGINE=InnoDB AUTO_INCREMENT=523 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `histories`
--

LOCK TABLES `histories` WRITE;
/*!40000 ALTER TABLE `histories` DISABLE KEYS */;
INSERT INTO `histories` VALUES (1,'Register','Pendaftaran Akun berhasil','success','user-add',1,1,1,'2023-01-14 17:36:49','2023-01-14 17:36:49'),(2,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,1,1,'2023-01-14 17:36:49','2023-01-14 17:36:49'),(3,'Register','Pendaftaran Akun berhasil','success','user-add',1,2,2,'2023-01-14 17:36:49','2023-01-14 17:36:49'),(4,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,2,2,'2023-01-14 17:36:49','2023-01-14 17:36:49'),(5,'Register','Pendaftaran Akun berhasil','success','user-add',1,3,3,'2023-01-14 17:36:49','2023-01-14 17:36:49'),(6,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,3,3,'2023-01-14 17:36:49','2023-01-14 17:36:49'),(7,'Register','Pendaftaran Akun berhasil','success','user-add',1,4,4,'2023-01-14 17:36:49','2023-01-14 17:36:49'),(8,'Unconfirm User','Akun Anda belum diverifikasi','danger','user-remove',1,4,4,'2023-01-14 17:36:49','2023-01-14 17:36:49'),(9,'Register','Pendaftaran Akun berhasil','success','user-add',1,5,5,'2023-01-14 17:36:49','2023-01-14 17:36:49'),(10,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,5,5,'2023-01-14 17:36:49','2023-01-14 17:36:49'),(11,'Login','Login berhasil','success','user-check',1,5,5,'2023-01-15 02:32:33','2023-01-15 02:32:33'),(12,'Add Shift','Tambah Shift 1, dengan Jam Kerja: 07:00 - 12:00','success','plus',1,5,5,'2023-01-15 02:59:27','2023-01-15 02:59:27'),(13,'Add Shift','Tambah Shift 2, dengan Jam Kerja: 12:00 - 17:00','success','plus',1,5,5,'2023-01-15 02:59:39','2023-01-15 02:59:39'),(14,'Add Shift','Tambah Shift 3, dengan Jam Kerja: 18:00 - 23:00','success','plus',1,5,5,'2023-01-15 02:59:52','2023-01-15 02:59:52'),(15,'Add Pallet Production','Tambah Pallet pada P/1','success','plus',1,5,5,'2023-01-15 02:59:57','2023-01-15 02:59:57'),(16,'Add Pallet Production','Tambah Pallet pada P/2','success','plus',1,5,5,'2023-01-15 03:00:00','2023-01-15 03:00:00'),(17,'Add Pallet Production','Tambah Pallet pada P/3','success','plus',1,5,5,'2023-01-15 03:00:01','2023-01-15 03:00:01'),(18,'Add Pallet Production','Tambah Pallet pada P/4','success','plus',1,5,5,'2023-01-15 03:00:05','2023-01-15 03:00:05'),(19,'Add Pallet Production','Tambah Pallet pada P/5','success','plus',1,5,5,'2023-01-15 03:00:07','2023-01-15 03:00:07'),(20,'Add Lines','Tambah Line A','success','plus',1,5,5,'2023-01-15 03:00:17','2023-01-15 03:00:17'),(21,'Add Lines','Tambah Line B','success','plus',1,5,5,'2023-01-15 03:00:20','2023-01-15 03:00:20'),(22,'Add Lines','Tambah Line C','success','plus',1,5,5,'2023-01-15 03:00:23','2023-01-15 03:00:23'),(23,'Add Lines','Tambah Line D','success','plus',1,5,5,'2023-01-15 03:00:28','2023-01-15 03:00:28'),(24,'Add Supplier','Tambah Supplier: HDR - Hendra','success','plus',1,5,5,'2023-01-15 03:00:41','2023-01-15 03:00:41'),(25,'Add Sack Weight','Tambah Berat Sak - 0.2 Kg','success','plus',1,5,5,'2023-01-15 03:00:55','2023-01-15 03:00:55'),(26,'Add Sack Weight','Tambah Berat Sak - 0.5 Kg','success','plus',1,5,5,'2023-01-15 03:01:00','2023-01-15 03:01:00'),(27,'Add Sack Weight','Tambah Berat Sak - 1 Kg','success','plus',1,5,5,'2023-01-15 03:01:02','2023-01-15 03:01:02'),(28,'Save Rapid Test','Simpan Rapid Test Berhasil - Shift 1 - P/1','success','plus',1,5,5,'2023-01-15 03:01:12','2023-01-15 03:01:12'),(29,'Update Rapid Test','Update Rapid Test Berhasil - Shift 2 - P/2','warning','edit',1,5,5,'2023-01-15 03:08:56','2023-01-15 03:08:56'),(30,'Delete Rapid Test','Hapus Rapid Test Berhasil - Shift 2 - P/2','danger','trash',1,5,5,'2023-01-15 03:09:00','2023-01-15 03:09:00'),(31,'Save Racking','Simpan Racking Berhasil - P/2','success','plus',1,5,5,'2023-01-15 03:25:13','2023-01-15 03:25:13'),(32,'Delete Racking','Hapus Racking Berhasil  - P/1','danger','trash',1,5,5,'2023-01-15 03:40:53','2023-01-15 03:40:53'),(33,'Delete Racking','Hapus Racking Berhasil  - P/2','danger','trash',1,5,5,'2023-01-15 03:40:57','2023-01-15 03:40:57'),(34,'Add Raw Materials','Tambah Bahan Baku: NMSAT - nutmeg In Shell Auto','success','plus',1,5,5,'2023-01-15 03:44:36','2023-01-15 03:44:36'),(35,'Edit Raw Material','Edit Bahan Baku: NMSAT - Nutmeg In Shell Auto','success','edit',1,5,5,'2023-01-15 03:45:40','2023-01-15 03:45:40'),(36,'Add Label','Tambah Label Berhasil - X.NMSAT.HDR.1','success','plus',1,5,5,'2023-01-15 03:46:23','2023-01-15 03:46:23'),(37,'Add Detail Label','Tambah Detail Label - X.NMSAT.HDR.1/1','success','plus',1,5,5,'2023-01-15 03:46:36','2023-01-15 03:46:36'),(38,'Update Detail Label','Update Detail Label - X.NMSAT.HDR.1/1','warning','edit',1,5,5,'2023-01-15 03:46:46','2023-01-15 03:46:46'),(39,'Print Detail Label','Print Detail Label - X.NMSAT.HDR.1/1','info','printer-fill',1,5,5,'2023-01-15 03:46:49','2023-01-15 03:46:49'),(40,'Add Detail Label','Tambah Detail Label - X.NMSAT.HDR.1/2','success','plus',1,5,5,'2023-01-15 03:46:55','2023-01-15 03:46:55'),(41,'Update Detail Label','Update Detail Label - X.NMSAT.HDR.1/2','warning','edit',1,5,5,'2023-01-15 03:47:00','2023-01-15 03:47:00'),(42,'Print Detail Label','Print Detail Label - X.NMSAT.HDR.1/2','info','printer-fill',1,5,5,'2023-01-15 03:47:02','2023-01-15 03:47:02'),(43,'Add Detail Label','Tambah Detail Label - X.NMSAT.HDR.1/3','success','plus',1,5,5,'2023-01-15 03:47:06','2023-01-15 03:47:06'),(44,'Update Detail Label','Update Detail Label - X.NMSAT.HDR.1/3','warning','edit',1,5,5,'2023-01-15 03:47:12','2023-01-15 03:47:12'),(45,'Print Detail Label','Print Detail Label - X.NMSAT.HDR.1/3','info','printer-fill',1,5,5,'2023-01-15 03:47:14','2023-01-15 03:47:14'),(46,'Add Detail Label','Tambah Detail Label - X.NMSAT.HDR.1/4','success','plus',1,5,5,'2023-01-15 03:47:19','2023-01-15 03:47:19'),(47,'Update Detail Label','Update Detail Label - X.NMSAT.HDR.1/4','warning','edit',1,5,5,'2023-01-15 03:47:24','2023-01-15 03:47:24'),(48,'Print Detail Label','Print Detail Label - X.NMSAT.HDR.1/4','info','printer-fill',1,5,5,'2023-01-15 03:47:26','2023-01-15 03:47:26'),(49,'Add Detail Label','Tambah Detail Label - X.NMSAT.HDR.1/5','success','plus',1,5,5,'2023-01-15 03:47:31','2023-01-15 03:47:31'),(50,'Update Detail Label','Update Detail Label - X.NMSAT.HDR.1/5','warning','edit',1,5,5,'2023-01-15 03:47:36','2023-01-15 03:47:36'),(51,'Print Detail Label','Print Detail Label - X.NMSAT.HDR.1/5','info','printer-fill',1,5,5,'2023-01-15 03:47:38','2023-01-15 03:47:38'),(52,'Add Detail Label','Tambah Detail Label - X.NMSAT.HDR.1/6','success','plus',1,5,5,'2023-01-15 03:47:40','2023-01-15 03:47:40'),(53,'Update Detail Label','Update Detail Label - X.NMSAT.HDR.1/6','warning','edit',1,5,5,'2023-01-15 03:47:45','2023-01-15 03:47:45'),(54,'Print Detail Label','Print Detail Label - X.NMSAT.HDR.1/6','info','printer-fill',1,5,5,'2023-01-15 03:47:47','2023-01-15 03:47:47'),(55,'Add Detail Label','Tambah Detail Label - X.NMSAT.HDR.1/7','success','plus',1,5,5,'2023-01-15 03:47:54','2023-01-15 03:47:54'),(56,'Update Detail Label','Update Detail Label - X.NMSAT.HDR.1/7','warning','edit',1,5,5,'2023-01-15 03:48:18','2023-01-15 03:48:18'),(57,'Print Detail Label','Print Detail Label - X.NMSAT.HDR.1/7','info','printer-fill',1,5,5,'2023-01-15 03:48:21','2023-01-15 03:48:21'),(58,'Add Transfer Production','Tambah Transfer Produksi. X.NMSAT.HDR.1 - 2023-01-15','success','plus',1,5,5,'2023-01-15 03:48:50','2023-01-15 03:48:50'),(59,'Add Transfer Production','Tambah Transfer Produksi. X.NMSAT.HDR.1 - 2023-01-15','success','plus',1,5,5,'2023-01-15 03:49:03','2023-01-15 03:49:03'),(60,'Update Transfer Production','Edit Transfer Produksi Berhasil X.NMSAT.HDR.1 - 2023-01-15','warning','edit',1,5,5,'2023-01-15 03:49:16','2023-01-15 03:49:16'),(61,'Add Transfer Production','Tambah Transfer Produksi - X.NMSAT.HDR.1 - 1','success','plus',1,5,5,'2023-01-15 03:49:46','2023-01-15 03:49:46'),(62,'Update Label Detail','Update Label Detail - X.NMSAT.HDR.1 - 1','warning','edit',1,5,5,'2023-01-15 03:49:46','2023-01-15 03:49:46'),(63,'Add Transfer Production','Tambah Transfer Produksi - X.NMSAT.HDR.1 - 2','success','plus',1,5,5,'2023-01-15 03:49:57','2023-01-15 03:49:57'),(64,'Update Label Detail','Update Label Detail - X.NMSAT.HDR.1 - 2','warning','edit',1,5,5,'2023-01-15 03:49:57','2023-01-15 03:49:57'),(65,'Add Transfer Production','Tambah Transfer Produksi - X.NMSAT.HDR.1 - 3','success','plus',1,5,5,'2023-01-15 03:50:42','2023-01-15 03:50:42'),(66,'Update Label Detail','Update Label Detail - X.NMSAT.HDR.1 - 3','warning','edit',1,5,5,'2023-01-15 03:50:42','2023-01-15 03:50:42'),(67,'Update Transfer Production','Update Transfer Produksi - X.NMSAT.HDR.1 - 1','warning','edit',1,5,5,'2023-01-15 04:03:06','2023-01-15 04:03:06'),(68,'Save Cracking','Simpan Cracking - X.NMSAT.HDR.1 - 1','success','plus',1,5,5,'2023-01-15 04:03:06','2023-01-15 04:03:06'),(69,'Update Transfer Production','Update Transfer Produksi - X.NMSAT.HDR.1 - 2','warning','edit',1,5,5,'2023-01-15 04:03:13','2023-01-15 04:03:13'),(70,'Save Cracking','Simpan Cracking - X.NMSAT.HDR.1 - 2','success','plus',1,5,5,'2023-01-15 04:03:13','2023-01-15 04:03:13'),(71,'Update Transfer Production','Update Transfer Produksi - X.NMSAT.HDR.1 - 3','warning','edit',1,5,5,'2023-01-15 04:03:28','2023-01-15 04:03:28'),(72,'Save Cracking','Simpan Cracking - X.NMSAT.HDR.1 - 3','success','plus',1,5,5,'2023-01-15 04:03:28','2023-01-15 04:03:28'),(73,'Update Cracking Without Save','Update Tanpa Cracking - X.NMSAT.HDR.1','danger','trash',1,5,5,'2023-01-15 04:03:33','2023-01-15 04:03:33'),(74,'Add Share Line','Tambah Share Line - X.NMSAT.HDR.1','success','plus',1,5,5,'2023-01-13 17:00:00','2023-01-13 17:00:00'),(75,'Add Share Line','Tambah Share Line - X.NMSAT.HDR.1','success','plus',1,5,5,'2023-01-13 17:00:00','2023-01-13 17:00:00'),(76,'Add Share Line','Tambah Share Line - X.NMSAT.HDR.1','success','plus',1,5,5,'2023-01-13 17:00:00','2023-01-13 17:00:00'),(77,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSAT.HDR.1 - 1 - Shell Of Nutmeg','success','plus',1,5,5,'2023-01-15 04:05:31','2023-01-15 04:05:31'),(78,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSAT.HDR.1 - 1 - Nutmeg Ab','success','plus',1,5,5,'2023-01-15 04:05:31','2023-01-15 04:05:31'),(79,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSAT.HDR.1 - 1 - Nutmeg Aa','success','plus',1,5,5,'2023-01-15 04:05:31','2023-01-15 04:05:31'),(80,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSAT.HDR.1 - 1 - Nutmeg Ss','success','plus',1,5,5,'2023-01-15 04:05:31','2023-01-15 04:05:31'),(81,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSAT.HDR.1 - 1 - Nutmeg Ba','success','plus',1,5,5,'2023-01-15 04:05:31','2023-01-15 04:05:31'),(82,'Update Cracking','Update Cracking - X.NMSAT.HDR.1 - 1','warning','edit',1,5,5,'2023-01-15 04:05:31','2023-01-15 04:05:31'),(83,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSAT.HDR.1 - 1 - Shell Of Nutmeg','warning','edit',1,5,5,'2023-01-15 04:06:16','2023-01-15 04:06:16'),(84,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSAT.HDR.1 - 1 - Nutmeg Ab','warning','edit',1,5,5,'2023-01-15 04:06:27','2023-01-15 04:06:27'),(85,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSAT.HDR.1 - 1 - Nutmeg Aa','warning','edit',1,5,5,'2023-01-15 04:06:32','2023-01-15 04:06:32'),(86,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSAT.HDR.1 - 1 - Nutmeg Ss','warning','edit',1,5,5,'2023-01-15 04:06:39','2023-01-15 04:06:39'),(87,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSAT.HDR.1 - 1 - Nutmeg Ba','warning','edit',1,5,5,'2023-01-15 04:06:44','2023-01-15 04:06:44'),(88,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Shell Of Nutmeg - X.NMSAT.HDR.1 - 1','success','plus',1,5,5,'2023-01-15 04:07:00','2023-01-15 04:07:00'),(89,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Shell Of Nutmeg - X.NMSAT.HDR.1 - 1','success','plus',1,5,5,'2023-01-15 04:07:01','2023-01-15 04:07:01'),(90,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ab - X.NMSAT.HDR.1 - 2','success','plus',1,5,5,'2023-01-15 04:07:06','2023-01-15 04:07:06'),(91,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ab - X.NMSAT.HDR.1 - 2','success','plus',1,5,5,'2023-01-15 04:07:06','2023-01-15 04:07:06'),(92,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Aa - X.NMSAT.HDR.1 - 3','success','plus',1,5,5,'2023-01-15 04:07:11','2023-01-15 04:07:11'),(93,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Aa - X.NMSAT.HDR.1 - 3','success','plus',1,5,5,'2023-01-15 04:07:11','2023-01-15 04:07:11'),(94,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSAT.HDR.1 - 4','success','plus',1,5,5,'2023-01-15 04:07:17','2023-01-15 04:07:17'),(95,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSAT.HDR.1 - 4','success','plus',1,5,5,'2023-01-15 04:07:17','2023-01-15 04:07:17'),(96,'Update Sorting','Update Sortir - X.NMSAT.HDR.1 - Nutmeg Aa','warning','edit',1,5,5,'2023-01-15 04:07:23','2023-01-15 04:07:23'),(97,'Delete Ultraviolet','Delete Ultraviolet - X.NMSAT.HDR.1 - Nutmeg Aa','danger','trash',1,5,5,'2023-01-15 04:07:23','2023-01-15 04:07:23'),(98,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Aa - X.NMSAT.HDR.1 - 5','success','plus',1,5,5,'2023-01-15 04:07:31','2023-01-15 04:07:31'),(99,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Aa - X.NMSAT.HDR.1 - 5','success','plus',1,5,5,'2023-01-15 04:07:31','2023-01-15 04:07:31'),(100,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ba - X.NMSAT.HDR.1 - 6','success','plus',1,5,5,'2023-01-15 04:07:38','2023-01-15 04:07:38'),(101,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ba - X.NMSAT.HDR.1 - 6','success','plus',1,5,5,'2023-01-15 04:07:38','2023-01-15 04:07:38'),(102,'Update Sorting','Update Sortir - X.NMSAT.HDR.1 - Shell Of Nutmeg','warning','edit',1,5,5,'2023-01-15 04:07:50','2023-01-15 04:07:50'),(103,'Delete Ultraviolet','Delete Ultraviolet - X.NMSAT.HDR.1 - Shell Of Nutmeg','danger','trash',1,5,5,'2023-01-15 04:07:50','2023-01-15 04:07:50'),(104,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSAT.HDR.1 - 7','success','plus',1,5,5,'2023-01-15 04:08:02','2023-01-15 04:08:02'),(105,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/140123/Ai.1','info','printer-fill',1,5,5,'2023-01-15 04:08:02','2023-01-15 04:08:02'),(106,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Ab - Label: Y.NMSATAB.HDR.1/140123/Ai.1','warning','edit',1,5,5,'2023-01-15 04:09:42','2023-01-15 04:09:42'),(107,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSATSS.HDR.1/140123/Ai.1','warning','edit',1,5,5,'2023-01-15 04:09:42','2023-01-15 04:09:42'),(108,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Aa - Label: Y.NMSATAA.HDR.1/140123/Ai.1','warning','edit',1,5,5,'2023-01-15 04:09:42','2023-01-15 04:09:42'),(109,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Ba - Label: Y.NMSATBA.HDR.1/140123/Ai.1','warning','edit',1,5,5,'2023-01-15 04:09:42','2023-01-15 04:09:42'),(110,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/140123/Ai.1','warning','edit',1,5,5,'2023-01-15 04:10:22','2023-01-15 04:10:22'),(111,'Save Rapid Test','Simpan Rapid Test Berhasil - Shift 1 - P/1','success','plus',1,5,5,'2023-01-15 06:19:03','2023-01-15 06:19:03'),(112,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSAT.HDR.1 - 2 - Shell Of Nutmeg','success','plus',1,5,5,'2023-01-15 07:19:36','2023-01-15 07:19:36'),(113,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSAT.HDR.1 - 2 - Nutmeg Ab','success','plus',1,5,5,'2023-01-15 07:19:36','2023-01-15 07:19:36'),(114,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSAT.HDR.1 - 2 - Nutmeg Ss','success','plus',1,5,5,'2023-01-15 07:19:36','2023-01-15 07:19:36'),(115,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSAT.HDR.1 - 2 - Nutmeg Aa','success','plus',1,5,5,'2023-01-15 07:19:36','2023-01-15 07:19:36'),(116,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSAT.HDR.1 - 2 - Nutmeg Ba','success','plus',1,5,5,'2023-01-15 07:19:36','2023-01-15 07:19:36'),(117,'Update Cracking','Update Cracking - X.NMSAT.HDR.1 - 2','warning','edit',1,5,5,'2023-01-15 07:19:36','2023-01-15 07:19:36'),(118,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSAT.HDR.1 - 2 - Nutmeg Ba','warning','edit',1,5,5,'2023-01-15 07:20:03','2023-01-15 07:20:03'),(119,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSAT.HDR.1 - 2 - Nutmeg Aa','warning','edit',1,5,5,'2023-01-15 07:20:09','2023-01-15 07:20:09'),(120,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSAT.HDR.1 - 2 - Nutmeg Ss','warning','edit',1,5,5,'2023-01-15 07:20:14','2023-01-15 07:20:14'),(121,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSAT.HDR.1 - 2 - Nutmeg Ab','warning','edit',1,5,5,'2023-01-15 07:20:21','2023-01-15 07:20:21'),(122,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSAT.HDR.1 - 2 - Shell Of Nutmeg','warning','edit',1,5,5,'2023-01-15 07:20:27','2023-01-15 07:20:27'),(123,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ab - X.NMSAT.HDR.1 - 1','success','plus',1,5,5,'2023-01-15 07:20:49','2023-01-15 07:20:49'),(124,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ab - X.NMSAT.HDR.1 - 1','success','plus',1,5,5,'2023-01-15 07:20:49','2023-01-15 07:20:49'),(125,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSAT.HDR.1 - 2','success','plus',1,5,5,'2023-01-15 07:20:55','2023-01-15 07:20:55'),(126,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSAT.HDR.1 - 2','success','plus',1,5,5,'2023-01-15 07:20:55','2023-01-15 07:20:55'),(127,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Aa - X.NMSAT.HDR.1 - 3','success','plus',1,5,5,'2023-01-15 07:21:02','2023-01-15 07:21:02'),(128,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Aa - X.NMSAT.HDR.1 - 3','success','plus',1,5,5,'2023-01-15 07:21:02','2023-01-15 07:21:02'),(129,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ba - X.NMSAT.HDR.1 - 4','success','plus',1,5,5,'2023-01-15 07:21:07','2023-01-15 07:21:07'),(130,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ba - X.NMSAT.HDR.1 - 4','success','plus',1,5,5,'2023-01-15 07:21:07','2023-01-15 07:21:07'),(131,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSAT.HDR.1 - 5','success','plus',1,5,5,'2023-01-15 07:21:18','2023-01-15 07:21:18'),(132,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/140123/Bi.1','info','printer-fill',1,5,5,'2023-01-15 07:21:18','2023-01-15 07:21:18'),(133,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/140123/Bi.1','warning','edit',1,5,5,'2023-01-15 07:21:43','2023-01-15 07:21:43'),(134,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Ab - Label: Y.NMSATAB.HDR.1/140123/Bi.1','warning','edit',1,5,5,'2023-01-15 07:22:20','2023-01-15 07:22:20'),(135,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSATSS.HDR.1/140123/Bi.1','warning','edit',1,5,5,'2023-01-15 07:22:20','2023-01-15 07:22:20'),(136,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Aa - Label: Y.NMSATAA.HDR.1/140123/Bi.1','warning','edit',1,5,5,'2023-01-15 07:22:20','2023-01-15 07:22:20'),(137,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Ba - Label: Y.NMSATBA.HDR.1/140123/Bi.1','warning','edit',1,5,5,'2023-01-15 07:22:20','2023-01-15 07:22:20'),(138,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg Aa dari UV.','success','plus',1,5,5,'2023-01-15 07:24:20','2023-01-15 07:24:20'),(139,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg Ab dari UV.','success','plus',1,5,5,'2023-01-15 07:24:26','2023-01-15 07:24:26'),(140,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg Ba dari UV.','success','plus',1,5,5,'2023-01-15 07:24:32','2023-01-15 07:24:32'),(141,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg Ss dari UV.','success','plus',1,5,5,'2023-01-15 07:24:38','2023-01-15 07:24:38'),(142,'Add Remaining of UV','Tambah Sisa Hasil Shell Of Nutmeg dari UV.','success','plus',1,5,5,'2023-01-15 07:24:45','2023-01-15 07:24:45'),(143,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-15 07:25:15','2023-01-15 07:25:15'),(144,'Save Sample','Simpan Sample Berhasil - 2 - 1970-01-01','success','plus',1,5,5,'2023-01-15 07:25:24','2023-01-15 07:25:24'),(145,'Delete Sample','Hapus Sample Berhasil - Shift 2 - 2023-01-15','danger','trash',1,5,5,'2023-01-15 07:25:28','2023-01-15 07:25:28'),(146,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-15 07:26:04','2023-01-15 07:26:04'),(147,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-15','danger','trash',1,5,5,'2023-01-15 07:26:07','2023-01-15 07:26:07'),(148,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-15','danger','trash',1,5,5,'2023-01-15 07:26:39','2023-01-15 07:26:39'),(149,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSAT.HDR.1 - 3 - Shell Of Nutmeg','success','plus',1,5,5,'2023-01-15 07:26:58','2023-01-15 07:26:58'),(150,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSAT.HDR.1 - 3 - Nutmeg Ab','success','plus',1,5,5,'2023-01-15 07:26:58','2023-01-15 07:26:58'),(151,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSAT.HDR.1 - 3 - Nutmeg Aa','success','plus',1,5,5,'2023-01-15 07:26:58','2023-01-15 07:26:58'),(152,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSAT.HDR.1 - 3 - Nutmeg Ss','success','plus',1,5,5,'2023-01-15 07:26:58','2023-01-15 07:26:58'),(153,'Add Sorting Finish','Tambah By Product (Sortir) - X.NMSAT.HDR.1 - 3 - Nutmeg Ba','success','plus',1,5,5,'2023-01-15 07:26:58','2023-01-15 07:26:58'),(154,'Update Cracking','Update Cracking - X.NMSAT.HDR.1 - 3','warning','edit',1,5,5,'2023-01-15 07:26:58','2023-01-15 07:26:58'),(155,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSAT.HDR.1 - 3 - Nutmeg Ba','warning','edit',1,5,5,'2023-01-15 07:27:11','2023-01-15 07:27:11'),(156,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSAT.HDR.1 - 3 - Nutmeg Ss','warning','edit',1,5,5,'2023-01-15 07:27:17','2023-01-15 07:27:17'),(157,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSAT.HDR.1 - 3 - Nutmeg Aa','warning','edit',1,5,5,'2023-01-15 07:27:23','2023-01-15 07:27:23'),(158,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSAT.HDR.1 - 3 - Nutmeg Ab','warning','edit',1,5,5,'2023-01-15 07:27:29','2023-01-15 07:27:29'),(159,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.NMSAT.HDR.1 - 3 - Shell Of Nutmeg','warning','edit',1,5,5,'2023-01-15 07:27:36','2023-01-15 07:27:36'),(160,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Shell Of Nutmeg - X.NMSAT.HDR.1 - 1','success','plus',1,5,5,'2023-01-15 07:27:52','2023-01-15 07:27:52'),(161,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Shell Of Nutmeg - X.NMSAT.HDR.1 - 1','success','plus',1,5,5,'2023-01-15 07:27:52','2023-01-15 07:27:52'),(162,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ab - X.NMSAT.HDR.1 - 2','success','plus',1,5,5,'2023-01-15 07:27:58','2023-01-15 07:27:58'),(163,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ab - X.NMSAT.HDR.1 - 2','success','plus',1,5,5,'2023-01-15 07:27:58','2023-01-15 07:27:58'),(164,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Aa - X.NMSAT.HDR.1 - 3','success','plus',1,5,5,'2023-01-15 07:28:04','2023-01-15 07:28:04'),(165,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Aa - X.NMSAT.HDR.1 - 3','success','plus',1,5,5,'2023-01-15 07:28:04','2023-01-15 07:28:04'),(166,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSAT.HDR.1 - 4','success','plus',1,5,5,'2023-01-15 07:28:10','2023-01-15 07:28:10'),(167,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSAT.HDR.1 - 4','success','plus',1,5,5,'2023-01-15 07:28:10','2023-01-15 07:28:10'),(168,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Nutmeg Ba - X.NMSAT.HDR.1 - 5','success','plus',1,5,5,'2023-01-15 07:28:18','2023-01-15 07:28:18'),(169,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Nutmeg Ba - X.NMSAT.HDR.1 - 5','success','plus',1,5,5,'2023-01-15 07:28:18','2023-01-15 07:28:18'),(170,'Update Sorting','Update Sortir - X.NMSAT.HDR.1 - Shell Of Nutmeg','warning','edit',1,5,5,'2023-01-15 07:28:28','2023-01-15 07:28:28'),(171,'Delete Ultraviolet','Delete Ultraviolet - X.NMSAT.HDR.1 - Shell Of Nutmeg','danger','trash',1,5,5,'2023-01-15 07:28:28','2023-01-15 07:28:28'),(172,'Save Not Ultraviolet','Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSAT.HDR.1 - 6','success','plus',1,5,5,'2023-01-15 07:28:40','2023-01-15 07:28:40'),(173,'Print UV Not Ultraviolet','Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/140123/Ci.1','info','printer-fill',1,5,5,'2023-01-15 07:28:40','2023-01-15 07:28:40'),(174,'Update Not Ultraviolet','Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.HDR.1/140123/Ci.1','warning','edit',1,5,5,'2023-01-15 07:29:34','2023-01-15 07:29:34'),(175,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Ab - Label: Y.XNMSATAB.HDR.1/140123/Ci.1','warning','edit',1,5,5,'2023-01-15 07:31:00','2023-01-15 07:31:00'),(176,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Aa - Label: Y.XNMSATAA.HDR.1/140123/Ci.1','warning','edit',1,5,5,'2023-01-15 07:31:00','2023-01-15 07:31:00'),(177,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.XNMSATSS.HDR.1/140123/Ci.1','warning','edit',1,5,5,'2023-01-15 07:31:00','2023-01-15 07:31:00'),(178,'Update UV Finish','Update UV Finish By Product, Product: Nutmeg Ba - Label: Y.XNMSATBA.HDR.1/140123/Ci.1','warning','edit',1,5,5,'2023-01-15 07:31:00','2023-01-15 07:31:00'),(179,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2023-01-15 07:31:24','2023-01-15 07:31:24'),(180,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2023-01-15 07:31:34','2023-01-15 07:31:34'),(181,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2023-01-15 07:31:46','2023-01-15 07:31:46'),(182,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2023-01-15 07:31:54','2023-01-15 07:31:54'),(183,'Delete Remaining of UV','Reset Sisa Hasil dari UV.','danger','trash',1,5,5,'2023-01-15 07:32:10','2023-01-15 07:32:10'),(184,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg Aa dari UV.','success','plus',1,5,5,'2023-01-15 07:32:28','2023-01-15 07:32:28'),(185,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg Ab dari UV.','success','plus',1,5,5,'2023-01-15 07:32:34','2023-01-15 07:32:34'),(186,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg Ba dari UV.','success','plus',1,5,5,'2023-01-15 07:32:44','2023-01-15 07:32:44'),(187,'Add Remaining of UV','Tambah Sisa Hasil Nutmeg Ss dari UV.','success','plus',1,5,5,'2023-01-15 07:32:52','2023-01-15 07:32:52'),(188,'Add Remaining of UV','Tambah Sisa Hasil Shell Of Nutmeg dari UV.','success','plus',1,5,5,'2023-01-15 07:33:00','2023-01-15 07:33:00'),(189,'Save Sample','Simpan Sample Berhasil - 1 - 2023-01-15','success','plus',1,5,5,'2023-01-15 07:33:19','2023-01-15 07:33:19'),(190,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-15 07:33:28','2023-01-15 07:33:28'),(191,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSATAA.HDR.1/150123/GBi.1/ 1','warning','edit',1,5,5,'2023-01-15 07:33:47','2023-01-15 07:33:47'),(192,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSATAB.HDR.1/150123/GBi.1/ 1','warning','edit',1,5,5,'2023-01-15 07:33:51','2023-01-15 07:33:51'),(193,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSATBA.HDR.1/150123/GBi.1/ 1','warning','edit',1,5,5,'2023-01-15 07:33:54','2023-01-15 07:33:54'),(194,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSATSS.HDR.1/150123/GBi.1/ 1','warning','edit',1,5,5,'2023-01-15 07:33:58','2023-01-15 07:33:58'),(195,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSATSON.HDR.1/150123/GBi.1/ 1','warning','edit',1,5,5,'2023-01-15 07:34:01','2023-01-15 07:34:01'),(196,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-15 07:34:33','2023-01-15 07:34:33'),(197,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 2','warning','edit',1,5,5,'2023-01-15 07:34:43','2023-01-15 07:34:43'),(198,'Save Metal Detector','Simpan Metal Detector Berhasil - Shift 1 - P/1','success','plus',1,5,5,'2023-01-15 07:35:08','2023-01-15 07:35:08'),(199,'Add Detail Metal Detector','Tambah Detail Metal Detector Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1','success','plus',1,5,5,'2023-01-15 07:35:48','2023-01-15 07:35:48'),(200,'Add Detail Metal Detector','Tambah Detail Metal Detector Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/2','success','plus',1,5,5,'2023-01-15 07:35:55','2023-01-15 07:35:55'),(201,'Update Detail Metal Detector','Update Detail Metal Detector Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-15 07:37:05','2023-01-15 07:37:05'),(202,'Update Detail Metal Detector','Update Detail Metal Detector Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 2','warning','edit',1,5,5,'2023-01-15 07:37:20','2023-01-15 07:37:20'),(203,'Delete Rapid Test','Hapus Rapid Test Berhasil - Shift 1 - P/1','danger','trash',1,5,5,'2023-01-15 07:37:34','2023-01-15 07:37:34'),(204,'Save Rapid Test','Simpan Rapid Test Berhasil - Shift 1 - P/1','success','plus',1,5,5,'2023-01-15 07:37:39','2023-01-15 07:37:39'),(205,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-15 07:54:52','2023-01-15 07:54:52'),(206,'Reset Detail Rapid Test','Reset Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-15 07:55:04','2023-01-15 07:55:04'),(207,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-15 07:55:07','2023-01-15 07:55:07'),(208,'Reset Detail Rapid Test','Reset Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-15 07:59:50','2023-01-15 07:59:50'),(209,'Add Detail Rapid Test','Tambah Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1','success','plus',1,5,5,'2023-01-15 08:03:48','2023-01-15 08:03:48'),(210,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-15 08:04:00','2023-01-15 08:04:00'),(211,'Reset Detail Rapid Test','Reset Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-15 08:04:02','2023-01-15 08:04:02'),(212,'Delete Detail Rapid Test','Hapus Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1','danger','trash',1,5,5,'2023-01-15 08:05:45','2023-01-15 08:05:45'),(213,'Add Detail Rapid Test','Tambah Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1','success','plus',1,5,5,'2023-01-15 08:06:01','2023-01-15 08:06:01'),(214,'Add Detail Rapid Test','Tambah Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/2','success','plus',1,5,5,'2023-01-15 08:06:14','2023-01-15 08:06:14'),(215,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-15 08:06:18','2023-01-15 08:06:18'),(216,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 2','warning','edit',1,5,5,'2023-01-15 08:06:20','2023-01-15 08:06:20'),(217,'Reset Detail Rapid Test','Reset Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-15 08:11:41','2023-01-15 08:11:41'),(218,'Reset Detail Rapid Test','Reset Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 2','warning','edit',1,5,5,'2023-01-15 08:11:44','2023-01-15 08:11:44'),(219,'Save Racking','Simpan Racking Berhasil - P/1','success','plus',1,5,5,'2023-01-15 08:14:46','2023-01-15 08:14:46'),(220,'Delete Detail Rapid Test','Hapus Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1','danger','trash',1,5,5,'2023-01-15 13:11:42','2023-01-15 13:11:42'),(221,'Delete Detail Rapid Test','Hapus Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/2','danger','trash',1,5,5,'2023-01-15 13:11:42','2023-01-15 13:11:42'),(222,'Delete Rapid Test','Hapus Rapid Test Berhasil - Shift 1 - P/1','danger','trash',1,5,5,'2023-01-15 13:11:50','2023-01-15 13:11:50'),(223,'Save Rapid Test','Simpan Rapid Test Berhasil - 2023-01-16 - P/1','success','plus',1,5,5,'2023-01-15 15:09:54','2023-01-15 15:09:54'),(224,'Update Rapid Test','Update Rapid Test Berhasil - 2023-01-17 - P/2','warning','edit',1,5,5,'2023-01-15 15:30:47','2023-01-15 15:30:47'),(225,'Delete Rapid Test','Hapus Rapid Test Berhasil - 2023-01-17 - P/2','danger','trash',1,5,5,'2023-01-15 15:30:53','2023-01-15 15:30:53'),(226,'Save Rapid Test','Simpan Rapid Test Berhasil - 2023-01-16 - P/1','success','plus',1,5,5,'2023-01-15 15:30:58','2023-01-15 15:30:58'),(227,'Add Detail Rapid Test','Tambah Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1','success','plus',1,5,5,'2023-01-15 15:53:44','2023-01-15 15:53:44'),(228,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:23:12','2023-01-15 17:23:12'),(229,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 17:25:12','2023-01-15 17:25:12'),(230,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:27:09','2023-01-15 17:27:09'),(231,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 17:30:04','2023-01-15 17:30:04'),(232,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:30:42','2023-01-15 17:30:42'),(233,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 17:30:54','2023-01-15 17:30:54'),(234,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:32:04','2023-01-15 17:32:04'),(235,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 17:33:32','2023-01-15 17:33:32'),(236,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:34:25','2023-01-15 17:34:25'),(237,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 17:35:03','2023-01-15 17:35:03'),(238,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:37:15','2023-01-15 17:37:15'),(239,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 17:40:47','2023-01-15 17:40:47'),(240,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:41:05','2023-01-15 17:41:05'),(241,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 17:41:24','2023-01-15 17:41:24'),(242,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:42:08','2023-01-15 17:42:08'),(243,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 17:42:50','2023-01-15 17:42:50'),(244,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:42:53','2023-01-15 17:42:53'),(245,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 17:42:56','2023-01-15 17:42:56'),(246,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:43:00','2023-01-15 17:43:00'),(247,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 17:43:02','2023-01-15 17:43:02'),(248,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:43:05','2023-01-15 17:43:05'),(249,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 17:43:08','2023-01-15 17:43:08'),(250,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:43:11','2023-01-15 17:43:11'),(251,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-15 17:43:19','2023-01-15 17:43:19'),(252,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 17:43:35','2023-01-15 17:43:35'),(253,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:43:39','2023-01-15 17:43:39'),(254,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 17:44:17','2023-01-15 17:44:17'),(255,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:44:21','2023-01-15 17:44:21'),(256,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 17:46:46','2023-01-15 17:46:46'),(257,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:46:55','2023-01-15 17:46:55'),(258,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-15 17:46:59','2023-01-15 17:46:59'),(259,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 17:47:41','2023-01-15 17:47:41'),(260,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:48:26','2023-01-15 17:48:26'),(261,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-15 17:48:31','2023-01-15 17:48:31'),(262,'Pindah ke Sisa Hasil Detail Rapid Test','Pindah ke Sisa Hasil Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-15 17:48:51','2023-01-15 17:48:51'),(263,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:51:36','2023-01-15 17:51:36'),(264,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-15 17:51:41','2023-01-15 17:51:41'),(265,'Reset Detail Rapid Test','Reset Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-15 17:52:27','2023-01-15 17:52:27'),(266,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-15 17:52:58','2023-01-15 17:52:58'),(267,'Reset Detail Rapid Test','Reset Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-15 17:53:00','2023-01-15 17:53:00'),(268,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-15 17:53:06','2023-01-15 17:53:06'),(269,'Pindah ke Sisa Hasil Detail Rapid Test','Pindah ke Sisa Hasil Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-15 17:53:08','2023-01-15 17:53:08'),(270,'Add Detail Rapid Test','Tambah Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/2','success','plus',1,5,5,'2023-01-15 17:54:08','2023-01-15 17:54:08'),(271,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:55:48','2023-01-15 17:55:48'),(272,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 17:55:50','2023-01-15 17:55:50'),(273,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:57:00','2023-01-15 17:57:00'),(274,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 17:57:03','2023-01-15 17:57:03'),(275,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:57:28','2023-01-15 17:57:28'),(276,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 17:57:31','2023-01-15 17:57:31'),(277,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:57:33','2023-01-15 17:57:33'),(278,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 17:57:57','2023-01-15 17:57:57'),(279,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:58:01','2023-01-15 17:58:01'),(280,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 17:58:03','2023-01-15 17:58:03'),(281,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:58:05','2023-01-15 17:58:05'),(282,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 17:58:36','2023-01-15 17:58:36'),(283,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:58:38','2023-01-15 17:58:38'),(284,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 17:58:40','2023-01-15 17:58:40'),(285,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:58:43','2023-01-15 17:58:43'),(286,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 17:58:46','2023-01-15 17:58:46'),(287,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 17:58:50','2023-01-15 17:58:50'),(288,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 18:00:31','2023-01-15 18:00:31'),(289,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 18:00:37','2023-01-15 18:00:37'),(290,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 18:00:49','2023-01-15 18:00:49'),(291,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 18:00:53','2023-01-15 18:00:53'),(292,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 18:00:55','2023-01-15 18:00:55'),(293,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 18:00:58','2023-01-15 18:00:58'),(294,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 18:01:01','2023-01-15 18:01:01'),(295,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 18:08:46','2023-01-15 18:08:46'),(296,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 18:08:53','2023-01-15 18:08:53'),(297,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 18:08:56','2023-01-15 18:08:56'),(298,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 18:09:02','2023-01-15 18:09:02'),(299,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 18:13:04','2023-01-15 18:13:04'),(300,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-15 18:13:59','2023-01-15 18:13:59'),(301,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-15 18:14:23','2023-01-15 18:14:23'),(302,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-15 18:14:33','2023-01-15 18:14:33'),(303,'Pindah ke Sisa Hasil Detail Rapid Test','Pindah ke Sisa Hasil Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-15 18:14:37','2023-01-15 18:14:37'),(304,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 2','warning','edit',1,5,5,'2023-01-15 18:14:59','2023-01-15 18:14:59'),(305,'Pindah ke Sisa Hasil Detail Rapid Test','Pindah ke Sisa Hasil Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 2','warning','edit',1,5,5,'2023-01-15 18:15:07','2023-01-15 18:15:07'),(306,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-16 09:04:29','2023-01-16 09:04:29'),(307,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-16 09:04:32','2023-01-16 09:04:32'),(308,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-16 09:04:35','2023-01-16 09:04:35'),(309,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-16 09:04:37','2023-01-16 09:04:37'),(310,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-16 09:07:24','2023-01-16 09:07:24'),(311,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-16 09:07:42','2023-01-16 09:07:42'),(312,'Pindah ke Sisa Hasil Detail Rapid Test','Pindah ke Sisa Hasil Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-16 09:07:55','2023-01-16 09:07:55'),(313,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-16 09:23:47','2023-01-16 09:23:47'),(314,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-16 09:25:44','2023-01-16 09:25:44'),(315,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-16 09:26:12','2023-01-16 09:26:12'),(316,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-16 09:26:15','2023-01-16 09:26:15'),(317,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-16 09:26:17','2023-01-16 09:26:17'),(318,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-16 09:26:20','2023-01-16 09:26:20'),(319,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-16 09:26:22','2023-01-16 09:26:22'),(320,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-16 09:26:25','2023-01-16 09:26:25'),(321,'Pindah ke Sisa Hasil Detail Rapid Test','Pindah ke Sisa Hasil Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-16 09:26:30','2023-01-16 09:26:30'),(322,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-16 09:28:20','2023-01-16 09:28:20'),(323,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-16 09:28:27','2023-01-16 09:28:27'),(324,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-16 09:28:30','2023-01-16 09:28:30'),(325,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-16 09:38:05','2023-01-16 09:38:05'),(326,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-16 09:38:07','2023-01-16 09:38:07'),(327,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-16 09:38:10','2023-01-16 09:38:10'),(328,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-16 09:38:18','2023-01-16 09:38:18'),(329,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 2','warning','edit',1,5,5,'2023-01-16 09:38:22','2023-01-16 09:38:22'),(330,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-16 09:38:25','2023-01-16 09:38:25'),(331,'Reset Detail Rapid Test','Reset Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 2','warning','edit',1,5,5,'2023-01-16 09:38:36','2023-01-16 09:38:36'),(332,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-16 09:39:08','2023-01-16 09:39:08'),(333,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-16 09:39:10','2023-01-16 09:39:10'),(334,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-16 09:39:48','2023-01-16 09:39:48'),(335,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-16 09:39:52','2023-01-16 09:39:52'),(336,'Reset Status Detail Rapid Test','Reset Status Detail Rapid Test Berhasil - P/1','warning','edit',1,5,5,'2023-01-16 09:39:55','2023-01-16 09:39:55'),(337,'Print Pallet Label','Print Pallet Label - P/1','info','printer-fill',1,5,5,'2023-01-17 04:54:36','2023-01-17 04:54:36'),(338,'Add Pallet Production','Tambah Pallet pada P/6','success','plus',1,5,5,'2023-01-17 05:07:40','2023-01-17 05:07:40'),(339,'Add Pallet Production','Tambah Pallet pada P/','success','plus',1,5,5,'2023-01-17 05:07:52','2023-01-17 05:07:52'),(340,'Delete Pallet Production','Hapus Pallet P/','danger','trash',1,5,5,'2023-01-17 05:08:28','2023-01-17 05:08:28'),(341,'Add Pallet Production','Tambah Pallet pada P/','success','plus',1,5,5,'2023-01-17 05:08:34','2023-01-17 05:08:34'),(342,'Delete Pallet Production','Hapus Pallet P/','danger','trash',1,5,5,'2023-01-17 05:08:39','2023-01-17 05:08:39'),(343,'Add Pallet Production','Tambah Pallet pada P/7','success','plus',1,5,5,'2023-01-17 05:09:14','2023-01-17 05:09:14'),(344,'Add Pallet Production','Tambah Pallet pada P/12','success','plus',1,5,5,'2023-01-17 05:09:21','2023-01-17 05:09:21'),(345,'Delete Pallet Production','Hapus Pallet P/12','danger','trash',1,5,5,'2023-01-17 05:09:27','2023-01-17 05:09:27'),(346,'Save Metal Detector','Simpan Metal Detector Berhasil - 2023-01-18 - Shift 1 - P/1 - Administrator','success','plus',1,5,5,'2023-01-17 06:58:17','2023-01-17 06:58:17'),(347,'Delete Metal Detector','Hapus Metal Detector Berhasil - Shift 1 - P/1','danger','trash',1,5,5,'2023-01-17 07:00:27','2023-01-17 07:00:27'),(348,'Delete Rapid Test','Hapus Rapid Test Berhasil - 2023-01-16 - P/1','danger','trash',1,5,5,'2023-01-17 07:01:38','2023-01-17 07:01:38'),(349,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-15','danger','trash',1,5,5,'2023-01-17 07:01:47','2023-01-17 07:01:47'),(350,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-15','danger','trash',1,5,5,'2023-01-17 07:01:51','2023-01-17 07:01:51'),(351,'Delete Racking','Hapus Racking Berhasil  - P/1','danger','trash',1,5,5,'2023-01-17 07:02:00','2023-01-17 07:02:00'),(352,'Save Metal Detector','Simpan Metal Detector Berhasil - 2023-01-17 - Shift 1 - P/1 - Administrator','success','plus',1,5,5,'2023-01-17 07:58:01','2023-01-17 07:58:01'),(353,'Save Rapid Test','Simpan Rapid Test Berhasil - 2023-01-18 - P/1','success','plus',1,5,5,'2023-01-17 16:17:01','2023-01-17 16:17:01'),(354,'Save Metal Detector','Simpan Metal Detector Berhasil - 2023-01-18 - Shift 1 - P/2 - Administrator','success','plus',1,5,5,'2023-01-17 16:17:09','2023-01-17 16:17:09'),(355,'Finish Metal Detector','Finish Metal Detector Berhasil - Shift 1 - P/2','danger','trash',1,5,5,'2023-01-17 16:21:47','2023-01-17 16:21:47'),(356,'Finish Metal Detector','Finish Metal Detector Berhasil - Shift 1 - P/2','danger','trash',1,5,5,'2023-01-17 16:21:50','2023-01-17 16:21:50'),(357,'Finish Metal Detector','Finish Metal Detector Berhasil - Shift 1 - P/2','danger','trash',1,5,5,'2023-01-17 16:22:07','2023-01-17 16:22:07'),(358,'Finish Metal Detector','Finish Metal Detector Berhasil - Shift 1 - P/2','danger','trash',1,5,5,'2023-01-17 16:22:10','2023-01-17 16:22:10'),(359,'Finish Metal Detector','Finish Metal Detector Berhasil - Shift 1 - P/2','danger','trash',1,5,5,'2023-01-17 16:23:13','2023-01-17 16:23:13'),(360,'Delete Metal Detector','Hapus Metal Detector Berhasil - Shift 1 - P/2','danger','trash',1,5,5,'2023-01-17 16:27:32','2023-01-17 16:27:32'),(361,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-18 01:58:38','2023-01-18 01:58:38'),(362,'Save Sample','Simpan Sample Berhasil - 1 - 2023-01-18','success','plus',1,5,5,'2023-01-18 01:58:56','2023-01-18 01:58:56'),(363,'Delete Metal Detector','Hapus Metal Detector Berhasil - Shift 1 - P/1','danger','trash',1,5,5,'2023-01-18 01:59:15','2023-01-18 01:59:15'),(364,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSATAA.HDR.1/150123/GBi.1/ 1','warning','edit',1,5,5,'2023-01-18 01:59:27','2023-01-18 01:59:27'),(365,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSATAB.HDR.1/150123/GBi.1/ 1','warning','edit',1,5,5,'2023-01-18 01:59:30','2023-01-18 01:59:30'),(366,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSATBA.HDR.1/150123/GBi.1/ 1','warning','edit',1,5,5,'2023-01-18 01:59:33','2023-01-18 01:59:33'),(367,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSATSS.HDR.1/150123/GBi.1/ 1','warning','edit',1,5,5,'2023-01-18 01:59:36','2023-01-18 01:59:36'),(368,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSATSON.HDR.1/150123/GBi.1/ 1','warning','edit',1,5,5,'2023-01-18 02:04:20','2023-01-18 02:04:20'),(369,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 02:04:48','2023-01-18 02:04:48'),(370,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 2','warning','edit',1,5,5,'2023-01-18 02:05:00','2023-01-18 02:05:00'),(371,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSATSS.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 02:05:07','2023-01-18 02:05:07'),(372,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSATSS.HDR.1/140123/Ai.1/ 2','warning','edit',1,5,5,'2023-01-18 02:05:11','2023-01-18 02:05:11'),(373,'Save Metal Detector','Simpan Metal Detector Berhasil - 2023-01-18 - Shift 1 - P/1 - Akbar Bintang Mahendra','success','plus',1,5,5,'2023-01-18 02:05:25','2023-01-18 02:05:25'),(374,'Add Detail Metal Detector','Tambah Detail Metal Detector Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1','success','plus',1,5,5,'2023-01-18 04:45:45','2023-01-18 04:45:45'),(375,'Add Detail Metal Detector','Tambah Detail Metal Detector Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/2','success','plus',1,5,5,'2023-01-18 04:45:58','2023-01-18 04:45:58'),(376,'Update Detail Metal Detector','Update Detail Metal Detector Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 04:46:04','2023-01-18 04:46:04'),(377,'Update Detail Metal Detector','Update Detail Metal Detector Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 2','warning','edit',1,5,5,'2023-01-18 04:46:08','2023-01-18 04:46:08'),(378,'Add Detail Rapid Test','Tambah Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1','success','plus',1,5,5,'2023-01-18 04:46:13','2023-01-18 04:46:13'),(379,'Add Detail Rapid Test','Tambah Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/2','success','plus',1,5,5,'2023-01-18 04:47:02','2023-01-18 04:47:02'),(380,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 2','warning','edit',1,5,5,'2023-01-18 08:01:16','2023-01-18 08:01:16'),(381,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 08:01:39','2023-01-18 08:01:39'),(382,'Reset Detail Reprocess Rapid Test','Reset Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 2','warning','edit',1,5,5,'2023-01-18 08:10:39','2023-01-18 08:10:39'),(383,'Reset Detail Reprocess Rapid Test','Reset Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 08:10:50','2023-01-18 08:10:50'),(384,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 08:13:27','2023-01-18 08:13:27'),(385,'Reset Detail Reprocess Rapid Test','Reset Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 08:13:29','2023-01-18 08:13:29'),(386,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 08:13:33','2023-01-18 08:13:33'),(387,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 08:13:44','2023-01-18 08:13:44'),(388,'Reset Detail Reprocess Rapid Test','Reset Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 08:13:57','2023-01-18 08:13:57'),(389,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 08:14:02','2023-01-18 08:14:02'),(390,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 08:14:11','2023-01-18 08:14:11'),(391,'Reset Detail Reprocess Rapid Test','Reset Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 08:14:20','2023-01-18 08:14:20'),(392,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 08:16:46','2023-01-18 08:16:46'),(393,'Reset Detail Reprocess Rapid Test','Reset Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 08:16:50','2023-01-18 08:16:50'),(394,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 08:22:26','2023-01-18 08:22:26'),(395,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 08:22:34','2023-01-18 08:22:34'),(396,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 2','warning','edit',1,5,5,'2023-01-18 08:32:08','2023-01-18 08:32:08'),(397,'Reset Detail Reprocess Rapid Test','Reset Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 2','warning','edit',1,5,5,'2023-01-18 08:59:49','2023-01-18 08:59:49'),(398,'Reset Detail Reprocess Rapid Test','Reset Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 08:59:51','2023-01-18 08:59:51'),(399,'Delete Detail Rapid Test','Hapus Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1','danger','trash',1,5,5,'2023-01-18 08:59:53','2023-01-18 08:59:53'),(400,'Delete Detail Rapid Test','Hapus Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/2','danger','trash',1,5,5,'2023-01-18 08:59:53','2023-01-18 08:59:53'),(401,'Delete Detail Metal Detector','Hapus Detail Metal Detector Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1','danger','trash',1,5,5,'2023-01-18 09:00:06','2023-01-18 09:00:06'),(402,'Delete Detail Metal Detector','Hapus Detail Metal Detector Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/2','danger','trash',1,5,5,'2023-01-18 09:00:06','2023-01-18 09:00:06'),(403,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-18','danger','trash',1,5,5,'2023-01-18 09:00:46','2023-01-18 09:00:46'),(404,'Delete Sample','Hapus Sample Berhasil - Shift 1 - 2023-01-18','danger','trash',1,5,5,'2023-01-18 09:00:50','2023-01-18 09:00:50'),(405,'Add Pallet Production','Tambah Pallet pada P/1','success','plus',1,5,5,'2023-01-18 12:42:43','2023-01-18 12:42:43'),(406,'Add Pallet Production','Tambah Pallet pada P/2','success','plus',1,5,5,'2023-01-18 12:43:00','2023-01-18 12:43:00'),(407,'Add Pallet Production','Tambah Pallet pada P/3','success','plus',1,5,5,'2023-01-18 12:44:06','2023-01-18 12:44:06'),(408,'Add Rack Warehouse','Tambah Rack pada I-A1','success','plus',1,5,5,'2023-01-18 12:46:43','2023-01-18 12:46:43'),(409,'Print Pallet Label','Print Pallet Label - P/1','info','printer-fill',1,5,5,'2023-01-18 12:46:50','2023-01-18 12:46:50'),(410,'Add Pallet Production','Tambah Pallet pada P/4','success','plus',1,5,5,'2023-01-18 12:48:29','2023-01-18 12:48:29'),(411,'Add Rack Warehouse','Tambah Rack pada I-A2','success','plus',1,5,5,'2023-01-18 12:49:44','2023-01-18 12:49:44'),(412,'Print Rack Label','Print Rack Label - I-A1','info','printer-fill',1,5,5,'2023-01-18 12:50:39','2023-01-18 12:50:39'),(413,'Print Rack Label','Print Rack Label - I-A1','info','printer-fill',1,5,5,'2023-01-18 12:50:46','2023-01-18 12:50:46'),(414,'Print Rack Label','Print Rack Label - I-A1','info','printer-fill',1,5,5,'2023-01-18 12:51:36','2023-01-18 12:51:36'),(415,'Save Sample','Simpan Sample Berhasil - 1 - 1970-01-01','success','plus',1,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25'),(416,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 14:01:53','2023-01-18 14:01:53'),(417,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 2','warning','edit',1,5,5,'2023-01-18 14:01:57','2023-01-18 14:01:57'),(418,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSATSS.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 14:02:03','2023-01-18 14:02:03'),(419,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSATSS.HDR.1/140123/Ai.1/ 2','warning','edit',1,5,5,'2023-01-18 14:02:08','2023-01-18 14:02:08'),(420,'Save Metal Detector','Simpan Metal Detector Berhasil - 2023-01-18 - Shift 1 - P/1 - Akbar Bintang Mahendra','success','plus',1,5,5,'2023-01-18 14:02:39','2023-01-18 14:02:39'),(421,'Add Detail Metal Detector','Tambah Detail Metal Detector Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1','success','plus',1,5,5,'2023-01-18 14:02:57','2023-01-18 14:02:57'),(422,'Add Detail Metal Detector','Tambah Detail Metal Detector Berhasil - Y.NMSATSS.HDR.1/140123/Ai.1/1','success','plus',1,5,5,'2023-01-18 14:03:20','2023-01-18 14:03:20'),(423,'Update Detail Metal Detector','Update Detail Metal Detector Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 14:03:30','2023-01-18 14:03:30'),(424,'Update Detail Metal Detector','Update Detail Metal Detector Berhasil - Y.NMSATSS.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 14:03:34','2023-01-18 14:03:34'),(425,'Finish Metal Detector','Finish Metal Detector Berhasil - Shift 1 - P/1','danger','trash',1,5,5,'2023-01-18 14:04:05','2023-01-18 14:04:05'),(426,'Save Rapid Test','Simpan Rapid Test Berhasil - 2023-01-18 - P/1','success','plus',1,5,5,'2023-01-18 14:04:30','2023-01-18 14:04:30'),(427,'Add Detail Rapid Test','Tambah Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1','success','plus',1,5,5,'2023-01-18 14:05:43','2023-01-18 14:05:43'),(428,'Add Detail Rapid Test','Tambah Detail Rapid Test Berhasil - Y.NMSATSS.HDR.1/140123/Ai.1/1','success','plus',1,5,5,'2023-01-18 14:05:53','2023-01-18 14:05:53'),(429,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 14:06:57','2023-01-18 14:06:57'),(430,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 14:10:43','2023-01-18 14:10:43'),(431,'Reset Detail Reprocess Rapid Test','Reset Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 14:12:37','2023-01-18 14:12:37'),(432,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 14:12:52','2023-01-18 14:12:52'),(433,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATSS.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 14:13:10','2023-01-18 14:13:10'),(434,'Reset Detail Reprocess Rapid Test','Reset Detail Reprocess Rapid Test Berhasil - Y.NMSATSS.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 14:14:02','2023-01-18 14:14:02'),(435,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATSS.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 14:14:28','2023-01-18 14:14:28'),(436,'Reset Detail Reprocess Rapid Test','Reset Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 14:15:09','2023-01-18 14:15:09'),(437,'Reset Detail Reprocess Rapid Test','Reset Detail Reprocess Rapid Test Berhasil - Y.NMSATSS.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 15:37:45','2023-01-18 15:37:45'),(438,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATSS.HDR.1/140123/Ai.1/1 - Reprocess ke - ','warning','edit',1,5,5,'2023-01-18 15:37:49','2023-01-18 15:37:49'),(439,'Reset Detail Reprocess Rapid Test','Reset Detail Reprocess Rapid Test Berhasil - Y.NMSATSS.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 15:37:52','2023-01-18 15:37:52'),(440,'Update Status Detail Rapid Test','Update Status Detail Rapid Test Berhasil - P/1','success','edit',1,5,5,'2023-01-18 15:37:57','2023-01-18 15:37:57'),(441,'Reset Detail Reprocess Rapid Test','Reset Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-18 15:38:03','2023-01-18 15:38:03'),(442,'Delete Detail Rapid Test','Hapus Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1','danger','trash',1,5,5,'2023-01-18 15:39:26','2023-01-18 15:39:26'),(443,'Delete Detail Rapid Test','Hapus Detail Rapid Test Berhasil - Y.NMSATSS.HDR.1/140123/Ai.1/1','danger','trash',1,5,5,'2023-01-18 15:39:26','2023-01-18 15:39:26'),(444,'Add Detail Rapid Test','Tambah Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1','success','plus',1,5,5,'2023-01-18 15:40:16','2023-01-18 15:40:16'),(445,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1','warning','edit',1,5,5,'2023-01-18 15:40:20','2023-01-18 15:40:20'),(446,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1 - Reprocess ke - ','warning','edit',1,5,5,'2023-01-18 15:40:32','2023-01-18 15:40:32'),(447,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1 - Reprocess ke - ','warning','edit',1,5,5,'2023-01-18 15:41:08','2023-01-18 15:41:08'),(448,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1 - Reprocess ke - ','warning','edit',1,5,5,'2023-01-18 15:42:50','2023-01-18 15:42:50'),(449,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1 - Reprocess ke - ','warning','edit',1,5,5,'2023-01-18 15:47:19','2023-01-18 15:47:19'),(450,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1 - Reprocess ke - ','warning','edit',1,5,5,'2023-01-18 15:47:32','2023-01-18 15:47:32'),(451,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1 - Reprocess ke - ','warning','edit',1,5,5,'2023-01-18 15:50:10','2023-01-18 15:50:10'),(452,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1 - Reprocess ke - ','warning','edit',1,5,5,'2023-01-18 15:51:30','2023-01-18 15:51:30'),(453,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1 - Reprocess ke - ','warning','edit',1,5,5,'2023-01-18 15:52:26','2023-01-18 15:52:26'),(454,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1 - Reprocess ke - ','warning','edit',1,5,5,'2023-01-18 15:52:31','2023-01-18 15:52:31'),(455,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1 - Reprocess ke - ','warning','edit',1,5,5,'2023-01-18 15:53:02','2023-01-18 15:53:02'),(456,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1 - Reprocess ke - ','warning','edit',1,5,5,'2023-01-18 15:53:37','2023-01-18 15:53:37'),(457,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1 - Reprocess ke - ','warning','edit',1,5,5,'2023-01-18 15:53:52','2023-01-18 15:53:52'),(458,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1 - Reprocess ke - ','warning','edit',1,5,5,'2023-01-18 15:54:48','2023-01-18 15:54:48'),(459,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1 - Reprocess ke - ','warning','edit',1,5,5,'2023-01-18 15:54:59','2023-01-18 15:54:59'),(460,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1 - Reprocess ke - ','warning','edit',1,5,5,'2023-01-18 16:01:57','2023-01-18 16:01:57'),(461,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1 - Reprocess ke - ','warning','edit',1,5,5,'2023-01-18 16:02:01','2023-01-18 16:02:01'),(462,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1 - Reprocess ke - ','warning','edit',1,5,5,'2023-01-18 16:02:05','2023-01-18 16:02:05'),(463,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1 - Reprocess ke - ','warning','edit',1,5,5,'2023-01-18 16:02:12','2023-01-18 16:02:12'),(464,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1 - Reprocess ke - ','warning','edit',1,5,5,'2023-01-18 16:02:15','2023-01-18 16:02:15'),(465,'Reset Detail Reprocess Rapid Test','Reset Detail Reprocess Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-19 01:09:10','2023-01-19 01:09:10'),(466,'Add Detail Rapid Test','Tambah Detail Rapid Test Berhasil - Y.NMSATSS.HDR.1/140123/Ai.1/1','success','plus',1,5,5,'2023-01-19 01:09:21','2023-01-19 01:09:21'),(467,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1','warning','edit',1,5,5,'2023-01-19 01:09:29','2023-01-19 01:09:29'),(468,'Update Detail Rapid Test','Update Detail Rapid Test Berhasil - Y.NMSATSS.HDR.1/140123/Ai.1/1','warning','edit',1,5,5,'2023-01-19 01:09:32','2023-01-19 01:09:32'),(469,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATSS.HDR.1/140123/Ai.1/1 - Reprocess ke - ','warning','edit',1,5,5,'2023-01-19 01:09:49','2023-01-19 01:09:49'),(470,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATSS.HDR.1/140123/Ai.1/1 - Reprocess ke - ','warning','edit',1,5,5,'2023-01-19 01:09:56','2023-01-19 01:09:56'),(471,'Update Detail Reprocess Rapid Test','Update Detail Reprocess Rapid Test Berhasil - Y.NMSATSS.HDR.1/140123/Ai.1/1 - Reprocess ke - ','warning','edit',1,5,5,'2023-01-19 01:10:03','2023-01-19 01:10:03'),(472,'Finish Metal Detector','Finish Metal Detector Berhasil - P/1','danger','trash',1,5,5,'2023-01-19 01:20:37','2023-01-19 01:20:37'),(473,'Finish Rapid Test','Finish Rapid Test Berhasil - P/1','danger','trash',1,5,5,'2023-01-19 01:20:57','2023-01-19 01:20:57'),(474,'Finish Rapid Test','Finish Rapid Test Berhasil - P/1','danger','trash',1,5,5,'2023-01-19 01:21:00','2023-01-19 01:21:00'),(475,'Finish Rapid Test','Finish Rapid Test Berhasil - P/1','danger','trash',1,5,5,'2023-01-19 01:22:03','2023-01-19 01:22:03'),(476,'Finish Rapid Test','Finish Rapid Test Berhasil - P/1','danger','trash',1,5,5,'2023-01-19 01:22:29','2023-01-19 01:22:29'),(477,'Finish Rapid Test','Finish Rapid Test Berhasil - P/1','danger','trash',1,5,5,'2023-01-19 01:22:33','2023-01-19 01:22:33'),(478,'Finish Rapid Test','Finish Rapid Test Berhasil - P/1','danger','trash',1,5,5,'2023-01-19 01:22:55','2023-01-19 01:22:55'),(479,'Save Racking','Simpan Racking Berhasil - P/1 - I-A1','success','plus',1,5,5,'2023-01-19 04:09:13','2023-01-19 04:09:13'),(480,'Save Racking','Simpan Racking Berhasil - P/2 - I-A2','success','plus',1,5,5,'2023-01-19 04:14:28','2023-01-19 04:14:28'),(481,'Save Rapid Test','Simpan Rapid Test Berhasil - 2023-01-19 - P/2','success','plus',1,5,5,'2023-01-19 05:46:29','2023-01-19 05:46:29'),(482,'Delete Racking','Hapus Racking Berhasil  - P/1 - I-A1','danger','trash',1,5,5,'2023-01-19 06:20:39','2023-01-19 06:20:39'),(483,'Delete Racking','Hapus Racking Berhasil  - P/1 - I-A1','danger','trash',1,5,5,'2023-01-19 06:20:44','2023-01-19 06:20:44'),(484,'Save Racking','Simpan Racking Berhasil - P/1 - I-A1','success','plus',1,5,5,'2023-01-19 06:21:31','2023-01-19 06:21:31'),(485,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSATAA.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-19 08:23:51','2023-01-19 08:23:51'),(486,'Update Detail Sample','Update Detail Sample Berhasil - Y.NMSATAA.HDR.1/140123/Ai.1/ 2','warning','edit',1,5,5,'2023-01-19 08:23:57','2023-01-19 08:23:57'),(487,'Add Detail Metal Detector','Tambah Detail Metal Detector Berhasil - Y.NMSATAA.HDR.1/140123/Ai.1/1','success','plus',1,5,5,'2023-01-19 08:25:16','2023-01-19 08:25:16'),(488,'Update Detail Metal Detector','Update Detail Metal Detector Berhasil - Y.NMSATAA.HDR.1/140123/Ai.1/ 1','warning','edit',1,5,5,'2023-01-19 08:25:30','2023-01-19 08:25:30'),(489,'Add Detail Racking from Metal Detector','Tambah Detail Racking dari Metal Detector Berhasil - Y.NMSATAA.HDR.1/140123/Ai.1/1','success','plus',1,5,5,'2023-01-19 12:32:34','2023-01-19 12:32:34'),(490,'Add Detail Racking from Rapid Test','Tambah Detail Racking dari Rapid Test Berhasil - Y.NMSATSS.HDR.1/140123/Ai.1/1','success','plus',1,5,5,'2023-01-19 13:23:16','2023-01-19 13:23:16'),(491,'Add Detail Racking from Rapid Test','Tambah Detail Racking dari Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1','success','plus',1,5,5,'2023-01-19 13:24:28','2023-01-19 13:24:28'),(492,'Add Detail Racking from Rapid Test','Tambah Detail Racking dari Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1','success','plus',1,5,5,'2023-01-19 13:29:14','2023-01-19 13:29:14'),(493,'Add Detail Racking from Rapid Test','Tambah Detail Racking dari Rapid Test Berhasil - Y.NMSATSS.HDR.1/140123/Ai.1/1','success','plus',1,5,5,'2023-01-19 13:29:23','2023-01-19 13:29:23'),(494,'Add Detail Racking from Metal Detector','Tambah Detail Racking dari Metal Detector Berhasil - Y.NMSATAA.HDR.1/140123/Ai.1/1','success','plus',1,5,5,'2023-01-19 13:29:34','2023-01-19 13:29:34'),(495,'Move Racking','Pemindahan Racking Berhasil dari P/2 ke P/1','warning','edit',1,5,5,'2023-01-19 15:11:48','2023-01-19 15:11:48'),(496,'Delete Detail Racking','Hapus Detail Racking Berhasil - Y.NMSATAA.HDR.1/140123/Ai.1/1','danger','trash',1,5,5,'2023-01-19 15:16:30','2023-01-19 15:16:30'),(497,'Delete Detail Racking','Hapus Detail Racking Berhasil - Y.NMSATAA.HDR.1/140123/Ai.1/1','danger','trash',1,5,5,'2023-01-19 15:16:59','2023-01-19 15:16:59'),(498,'Delete Detail Racking','Hapus Detail Racking Berhasil - Y.NMSATAA.HDR.1/140123/Ai.1/1','danger','trash',1,5,5,'2023-01-19 15:18:02','2023-01-19 15:18:02'),(499,'Add Detail Racking from Metal Detector','Tambah Detail Racking dari Metal Detector Berhasil - Y.NMSATAA.HDR.1/140123/Ai.1/1','success','plus',1,5,5,'2023-01-19 15:18:06','2023-01-19 15:18:06'),(500,'Add Rack Warehouse','Tambah Rack pada I-A3','success','plus',1,5,5,'2023-01-19 15:18:59','2023-01-19 15:18:59'),(501,'Save Racking','Simpan Racking Berhasil - P/3 - I-A3','success','plus',1,5,5,'2023-01-19 15:19:06','2023-01-19 15:19:06'),(502,'Delete Racking','Hapus Racking Berhasil  - P/2 - I-A2','danger','trash',1,5,5,'2023-01-19 15:23:19','2023-01-19 15:23:19'),(503,'Delete Racking','Hapus Racking Berhasil  - P/1 - I-A1','danger','trash',1,5,5,'2023-01-19 15:23:24','2023-01-19 15:23:24'),(504,'Delete Racking','Hapus Racking Berhasil  - P/3 - I-A3','danger','trash',1,5,5,'2023-01-19 15:23:32','2023-01-19 15:23:32'),(505,'Save Racking','Simpan Racking Berhasil - P/1 - I-A1','success','plus',1,5,5,'2023-01-19 15:24:08','2023-01-19 15:24:08'),(506,'Save Racking','Simpan Racking Berhasil - P/2 - I-A2','success','plus',1,5,5,'2023-01-19 15:24:15','2023-01-19 15:24:15'),(507,'Save Racking','Simpan Racking Berhasil - P/3 - I-A3','success','plus',1,5,5,'2023-01-19 15:24:22','2023-01-19 15:24:22'),(508,'Add Detail Racking from Rapid Test','Tambah Detail Racking dari Rapid Test Berhasil - Y.NMSATAB.HDR.1/140123/Ai.1/1','success','plus',1,5,5,'2023-01-19 15:26:03','2023-01-19 15:26:03'),(509,'Add Detail Racking from Metal Detector','Tambah Detail Racking dari Metal Detector Berhasil - Y.NMSATAA.HDR.1/140123/Ai.1/1','success','plus',1,5,5,'2023-01-19 15:26:10','2023-01-19 15:26:10'),(510,'Add Detail Racking from Rapid Test','Tambah Detail Racking dari Rapid Test Berhasil - Y.NMSATSS.HDR.1/140123/Ai.1/1','success','plus',1,5,5,'2023-01-19 15:26:22','2023-01-19 15:26:22'),(511,'Add Detail Metal Detector','Tambah Detail Metal Detector Berhasil - Y.NMSATAA.HDR.1/140123/Ai.1/2','success','plus',1,5,5,'2023-01-19 16:26:05','2023-01-19 16:26:05'),(512,'Update Detail Metal Detector','Update Detail Metal Detector Berhasil - Y.NMSATAA.HDR.1/140123/Ai.1/ 2','warning','edit',1,5,5,'2023-01-19 16:26:10','2023-01-19 16:26:10'),(513,'Add Detail Racking from Metal Detector','Tambah Detail Racking dari Metal Detector Berhasil - Y.NMSATAA.HDR.1/140123/Ai.1/2','success','plus',1,5,5,'2023-01-19 16:26:25','2023-01-19 16:26:25'),(514,'Move Racking','Pemindahan Racking Berhasil dari P/2 ke P/1','warning','edit',1,5,5,'2023-01-19 16:32:58','2023-01-19 16:32:58'),(515,'Move Racking','Pemindahan Racking Berhasil dari P/2 ke P/3','warning','edit',1,5,5,'2023-01-19 16:33:13','2023-01-19 16:33:13'),(516,'Move Racking','Pemindahan Racking Berhasil dari P/2 ke P/1','warning','edit',1,5,5,'2023-01-19 16:33:31','2023-01-19 16:33:31'),(517,'Move Racking','Pemindahan Racking Berhasil dari P/3 ke P/3','warning','edit',1,5,5,'2023-01-19 16:37:53','2023-01-19 16:37:53'),(518,'Move Racking','Pemindahan Racking Berhasil dari P/1 ke P/1','warning','edit',1,5,5,'2023-01-19 16:39:07','2023-01-19 16:39:07'),(519,'Move Racking','Pemindahan Racking Berhasil dari P/1 ke P/2','warning','edit',1,5,5,'2023-01-19 17:07:10','2023-01-19 17:07:10'),(520,'Move Racking','Pemindahan Racking Berhasil dari P/1 ke P/3','warning','edit',1,5,5,'2023-01-19 17:08:34','2023-01-19 17:08:34'),(521,'Move Racking','Pemindahan Racking Berhasil Y.NMSATAB.HDR.1/140123/Ai.1/1 dari P/1 ke P/2','warning','edit',1,5,5,'2023-01-20 07:30:32','2023-01-20 07:30:32'),(522,'Save Metal Detector','Simpan Metal Detector Berhasil - 2023-01-22 - Shift 1 - P/1 - Administrator','success','plus',1,5,5,'2023-01-22 13:34:25','2023-01-22 13:34:25');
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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `label_details`
--

LOCK TABLES `label_details` WRITE;
/*!40000 ALTER TABLE `label_details` DISABLE KEYS */;
INSERT INTO `label_details` VALUES (1,1,1,150.00,0.20,149.80,'X.NMSAT.HDR.1/1','XNMSATHDR11',1,5,5,'2023-01-15 03:46:36','2023-01-15 03:49:46'),(2,1,2,150.00,0.20,149.80,'X.NMSAT.HDR.1/2','XNMSATHDR12',1,5,5,'2023-01-15 03:46:55','2023-01-15 03:49:57'),(3,1,3,150.00,0.20,149.80,'X.NMSAT.HDR.1/3','XNMSATHDR13',1,5,5,'2023-01-15 03:47:06','2023-01-15 03:50:42'),(4,1,4,150.00,0.20,149.80,'X.NMSAT.HDR.1/4','XNMSATHDR14',0,5,5,'2023-01-15 03:47:19','2023-01-15 03:47:24'),(5,1,5,150.00,0.20,149.80,'X.NMSAT.HDR.1/5','XNMSATHDR15',0,5,5,'2023-01-15 03:47:31','2023-01-15 03:47:36'),(6,1,6,150.00,0.20,149.80,'X.NMSAT.HDR.1/6','XNMSATHDR16',0,5,5,'2023-01-15 03:47:40','2023-01-15 03:47:45'),(7,1,7,100.00,0.20,99.80,'X.NMSAT.HDR.1/7','XNMSATHDR17',0,5,5,'2023-01-15 03:47:54','2023-01-15 03:48:18');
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
INSERT INTO `labels` VALUES (1,'X.NMSAT.HDR.1','XNMSATHDR1',1000.00,'1',1,1,1,5,5,'2023-01-15 03:46:23','2023-01-15 03:46:23');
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
INSERT INTO `lines` VALUES (1,'A',1,5,5,'2023-01-15 03:00:17','2023-01-15 03:00:17'),(2,'B',1,5,5,'2023-01-15 03:00:20','2023-01-15 03:00:20'),(3,'C',1,5,5,'2023-01-15 03:00:23','2023-01-15 03:00:23'),(4,'D',1,5,5,'2023-01-15 03:00:28','2023-01-15 03:00:28');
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
INSERT INTO `menu_accesses` VALUES (1,'Supervisor','SUP','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2023-01-14 17:36:48','2023-01-14 17:36:48'),(2,'Supervisor Produksi','SP','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2023-01-14 17:36:48','2023-01-14 17:36:48'),(3,'Super Admin','SA','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2023-01-14 17:36:48','2023-01-14 17:36:48'),(4,'Finance','FIN','Kedatangan Bahan Baku',1,1,1,'2023-01-14 17:36:48','2023-01-14 17:36:48'),(5,'Direktur Utama','DU','Kedatangan Bahan Baku',1,1,1,'2023-01-14 17:36:48','2023-01-14 17:36:48'),(6,'Manager Operasional','MO','Kedatangan Bahan Baku',1,1,1,'2023-01-14 17:36:48','2023-01-14 17:36:48'),(7,'HRD','HRD','Kedatangan Bahan Baku',1,1,1,'2023-01-14 17:36:48','2023-01-14 17:36:48'),(8,'Auditor','AUD','Kedatangan Bahan Baku',1,1,1,'2023-01-14 17:36:48','2023-01-14 17:36:48'),(9,'Kepala Warehouse','KWH','Kedatangan Bahan Baku',1,1,1,'2023-01-14 17:36:48','2023-01-14 17:36:48'),(10,'Admin Warehouse','AWH','Kedatangan Bahan Baku',1,1,1,'2023-01-14 17:36:48','2023-01-14 17:36:48'),(11,'Kepala Produksi','KP','Kedatangan Bahan Baku',1,1,1,'2023-01-14 17:36:48','2023-01-14 17:36:48'),(12,'Admin Produksi','AP','Kedatangan Bahan Baku',1,1,1,'2023-01-14 17:36:48','2023-01-14 17:36:48'),(13,'Karyawan Buruh','KB','Transfer Produksi,Cracking',1,1,1,'2023-01-14 17:36:48','2023-01-14 17:36:48'),(14,'Kepala Quality Control','KQC','Transfer Produksi,Cracking',1,1,1,'2023-01-14 17:36:48','2023-01-14 17:36:48'),(15,'Staff Quality Control','SQC','Transfer Produksi,Cracking',1,1,1,'2023-01-14 17:36:48','2023-01-14 17:36:48');
/*!40000 ALTER TABLE `menu_accesses` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `metal_detector_details`
--

DROP TABLE IF EXISTS `metal_detector_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `metal_detector_details` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_pallet_production` bigint DEFAULT NULL,
  `id_metal_detector` bigint NOT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `metal_detector_details`
--

LOCK TABLES `metal_detector_details` WRITE;
/*!40000 ALTER TABLE `metal_detector_details` DISABLE KEYS */;
INSERT INTO `metal_detector_details` VALUES (14,6,6,6,31,3,1,1,1,5,5,'2023-01-18 14:02:57','2023-01-19 13:24:28'),(15,6,6,6,33,7,1,1,1,5,5,'2023-01-18 14:03:20','2023-01-19 13:23:16'),(16,6,6,6,35,9,1,1,2,5,5,'2023-01-19 08:25:16','2023-01-19 15:26:10'),(17,6,6,6,36,9,1,1,2,5,5,'2023-01-19 16:26:05','2023-01-19 16:26:25');
/*!40000 ALTER TABLE `metal_detector_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `metal_detectors`
--

DROP TABLE IF EXISTS `metal_detectors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `metal_detectors` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_pallet_production` bigint NOT NULL,
  `shift` bigint NOT NULL,
  `date_metal_detector` date NOT NULL,
  `id_supervisor` bigint NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `metal_detectors`
--

LOCK TABLES `metal_detectors` WRITE;
/*!40000 ALTER TABLE `metal_detectors` DISABLE KEYS */;
INSERT INTO `metal_detectors` VALUES (6,6,1,'2023-01-18',5,1,5,5,'2023-01-18 14:02:39','2023-01-18 14:04:05'),(7,6,1,'2023-01-22',1,0,5,5,'2023-01-22 13:34:24','2023-01-22 13:34:24');
/*!40000 ALTER TABLE `metal_detectors` ENABLE KEYS */;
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
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_resets_table',1),(3,'2014_10_12_200000_add_two_factor_columns_to_users_table',1),(4,'2019_08_19_000000_create_failed_jobs_table',1),(5,'2019_12_14_000001_create_personal_access_tokens_table',1),(6,'2022_03_30_122740_create_activity_log_table',1),(7,'2022_03_30_122741_add_event_column_to_activity_log_table',1),(8,'2022_03_30_122742_add_batch_uuid_column_to_activity_log_table',1),(9,'2022_07_17_161027_create_labels_table',1),(10,'2022_07_17_161046_create_label_details_table',1),(11,'2022_07_17_161305_create_websites_table',1),(12,'2022_07_17_161312_create_raw_materials_table',1),(13,'2022_07_17_161321_create_productions_table',1),(14,'2022_07_17_161353_create_transactions_table',1),(15,'2022_07_17_161412_create_suppliers_table',1),(16,'2022_07_17_161449_create_reports_table',1),(17,'2022_07_17_161507_create_crackings_table',1),(18,'2022_07_17_161536_create_histories_table',1),(19,'2022_07_17_161543_create_menu_accesses_table',1),(20,'2022_07_22_003213_create_production_details_table',1),(21,'2022_08_09_223450_create_sack_weights_table',1),(22,'2022_08_12_220044_create_pre_crackings_table',1),(23,'2022_08_12_220136_create_share_lines_table',1),(24,'2022_08_19_182812_create_sortings_table',1),(25,'2022_08_19_182904_create_cuttings_table',1),(26,'2022_08_19_183026_create_work_in_progress_table',1),(27,'2022_08_19_183108_create_rapid_tests_table',1),(28,'2022_08_19_183333_create_ultraviolets_table',1),(29,'2022_08_30_232512_create_reprocesses_table',1),(30,'2022_08_30_232645_create_pallet_productions_table',1),(31,'2022_08_30_232725_create_pallet_warehouses_table',1),(32,'2022_09_07_203812_create_shifts_table',1),(33,'2022_09_07_203908_create_lines_table',1),(34,'2022_09_07_204017_create_metal_detectors_table',1),(35,'2022_09_07_204123_create_rackings_table',1),(36,'2022_09_15_005125_create_work_in_progress_details_table',1),(37,'2022_12_09_134904_create_rapid_test_details_table',1),(38,'2022_12_09_134921_create_metal_detector_details_table',1),(39,'2022_12_29_131945_create_plug_samples_table',1),(40,'2022_12_29_132004_create_plug_sample_details_table',1),(41,'2022_12_29_132025_create_racking_details_table',1),(42,'2022_12_29_132041_create_authority_products_table',1),(43,'2022_12_29_132057_create_authority_product_details_table',1);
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
  `pallet_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `pallet_code_barcode` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pallet_content` int DEFAULT NULL,
  `status` int NOT NULL,
  `status_sample` int DEFAULT NULL,
  `status_metal_detector` int DEFAULT NULL,
  `status_rapid_test` int DEFAULT NULL,
  `status_racking` int DEFAULT NULL,
  `status_authority_product` int DEFAULT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pallet_productions`
--

LOCK TABLES `pallet_productions` WRITE;
/*!40000 ALTER TABLE `pallet_productions` DISABLE KEYS */;
INSERT INTO `pallet_productions` VALUES (6,'P/1','P1',0,1,1,0,1,0,1,5,5,'2023-01-18 12:42:43','2023-01-22 13:34:24'),(7,'P/2','P2',0,1,1,1,0,0,1,5,5,'2023-01-18 12:43:00','2023-01-19 15:24:15'),(8,'P/3','P3',0,1,1,1,1,0,1,5,5,'2023-01-18 12:44:06','2023-01-19 15:24:22'),(9,'P/4','P4',0,1,1,1,1,1,1,5,5,'2023-01-18 12:48:29','2023-01-18 12:48:29');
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
  `pallet_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `pallet_code_barcode` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pallet_content` int DEFAULT NULL,
  `status` int NOT NULL,
  `status_sample` int DEFAULT NULL,
  `status_metal_detector` int DEFAULT NULL,
  `status_rapid_test` int DEFAULT NULL,
  `status_racking` int DEFAULT NULL,
  `status_authority_product` int DEFAULT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pallet_warehouses`
--

LOCK TABLES `pallet_warehouses` WRITE;
/*!40000 ALTER TABLE `pallet_warehouses` DISABLE KEYS */;
INSERT INTO `pallet_warehouses` VALUES (6,'I-A1','IA1',0,1,1,1,1,0,1,5,5,'2023-01-18 12:46:43','2023-01-19 15:24:08'),(7,'I-A2','IA2',0,1,1,1,1,0,1,5,5,'2023-01-18 12:49:44','2023-01-19 15:24:15'),(8,'I-A3','IA3',0,1,1,1,1,0,1,5,5,'2023-01-19 15:18:59','2023-01-19 15:24:22');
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
  `label_sample` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `label_sample_barcode` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_bagian` int NOT NULL,
  `berat_sampel` double(10,2) DEFAULT NULL,
  `sampel` double(10,2) DEFAULT NULL,
  `hasil_sampel` double(10,2) DEFAULT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=61 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `plug_sample_details`
--

LOCK TABLES `plug_sample_details` WRITE;
/*!40000 ALTER TABLE `plug_sample_details` DISABLE KEYS */;
INSERT INTO `plug_sample_details` VALUES (31,6,3,'Y.NMSATAB.HDR.1/140123/Ai.1/1','YNMSATABHDR1140123Ai11',1,10.04,0.10,9.94,1,5,5,'2023-01-18 14:01:25','2023-01-18 14:02:57'),(32,6,3,'Y.NMSATAB.HDR.1/140123/Ai.1/2','YNMSATABHDR1140123Ai12',2,10.04,0.10,9.94,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:57'),(33,6,7,'Y.NMSATSS.HDR.1/140123/Ai.1/1','YNMSATSSHDR1140123Ai11',1,10.04,0.10,9.94,1,5,5,'2023-01-18 14:01:25','2023-01-18 14:03:20'),(34,6,7,'Y.NMSATSS.HDR.1/140123/Ai.1/2','YNMSATSSHDR1140123Ai12',2,10.04,0.10,9.94,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:02:08'),(35,6,9,'Y.NMSATAA.HDR.1/140123/Ai.1/1','YNMSATAAHDR1140123Ai11',1,10.04,0.00,10.04,1,5,5,'2023-01-18 14:01:25','2023-01-19 08:25:16'),(36,6,9,'Y.NMSATAA.HDR.1/140123/Ai.1/2','YNMSATAAHDR1140123Ai12',2,10.04,0.00,10.04,1,5,5,'2023-01-18 14:01:25','2023-01-19 16:26:05'),(37,6,11,'Y.NMSATBA.HDR.1/140123/Ai.1/1','YNMSATBAHDR1140123Ai11',1,10.04,NULL,0.00,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25'),(38,6,11,'Y.NMSATBA.HDR.1/140123/Ai.1/2','YNMSATBAHDR1140123Ai12',2,10.04,NULL,0.00,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25'),(39,6,13,'Y.NMSATSON.HDR.1/140123/Ai.1/1','YNMSATSONHDR1140123Ai11',1,10.04,NULL,0.00,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25'),(40,6,13,'Y.NMSATSON.HDR.1/140123/Ai.1/2','YNMSATSONHDR1140123Ai12',2,10.04,NULL,0.00,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25'),(41,6,14,'Y.NMSATAB.HDR.1/140123/Bi.1/1','YNMSATABHDR1140123Bi11',1,10.04,NULL,0.00,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25'),(42,6,14,'Y.NMSATAB.HDR.1/140123/Bi.1/2','YNMSATABHDR1140123Bi12',2,10.04,NULL,0.00,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25'),(43,6,16,'Y.NMSATSS.HDR.1/140123/Bi.1/1','YNMSATSSHDR1140123Bi11',1,10.04,NULL,0.00,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25'),(44,6,16,'Y.NMSATSS.HDR.1/140123/Bi.1/2','YNMSATSSHDR1140123Bi12',2,10.04,NULL,0.00,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25'),(45,6,18,'Y.NMSATAA.HDR.1/140123/Bi.1/1','YNMSATAAHDR1140123Bi11',1,10.04,NULL,0.00,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25'),(46,6,18,'Y.NMSATAA.HDR.1/140123/Bi.1/2','YNMSATAAHDR1140123Bi12',2,10.04,NULL,0.00,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25'),(47,6,20,'Y.NMSATBA.HDR.1/140123/Bi.1/1','YNMSATBAHDR1140123Bi11',1,10.04,NULL,0.00,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25'),(48,6,20,'Y.NMSATBA.HDR.1/140123/Bi.1/2','YNMSATBAHDR1140123Bi12',2,10.04,NULL,0.00,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25'),(49,6,22,'Y.NMSATSON.HDR.1/140123/Bi.1/1','YNMSATSONHDR1140123Bi11',1,10.04,NULL,0.00,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25'),(50,6,22,'Y.NMSATSON.HDR.1/140123/Bi.1/2','YNMSATSONHDR1140123Bi12',2,10.04,NULL,0.00,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25'),(51,6,30,'Y.XNMSATAB.HDR.1/140123/Ci.1/1','YXNMSATABHDR1140123Ci11',1,10.04,NULL,0.00,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25'),(52,6,30,'Y.XNMSATAB.HDR.1/140123/Ci.1/2','YXNMSATABHDR1140123Ci12',2,10.04,NULL,0.00,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25'),(53,6,32,'Y.XNMSATAA.HDR.1/140123/Ci.1/1','YXNMSATAAHDR1140123Ci11',1,10.04,NULL,0.00,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25'),(54,6,32,'Y.XNMSATAA.HDR.1/140123/Ci.1/2','YXNMSATAAHDR1140123Ci12',2,10.04,NULL,0.00,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25'),(55,6,34,'Y.XNMSATSS.HDR.1/140123/Ci.1/1','YXNMSATSSHDR1140123Ci11',1,10.04,NULL,0.00,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25'),(56,6,34,'Y.XNMSATSS.HDR.1/140123/Ci.1/2','YXNMSATSSHDR1140123Ci12',2,10.04,NULL,0.00,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25'),(57,6,36,'Y.XNMSATBA.HDR.1/140123/Ci.1/1','YXNMSATBAHDR1140123Ci11',1,10.04,NULL,0.00,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25'),(58,6,36,'Y.XNMSATBA.HDR.1/140123/Ci.1/2','YXNMSATBAHDR1140123Ci12',2,10.04,NULL,0.00,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25'),(59,6,38,'Y.NMSATSON.HDR.1/140123/Ci.1/1','YNMSATSONHDR1140123Ci11',1,10.04,NULL,0.00,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25'),(60,6,38,'Y.NMSATSON.HDR.1/140123/Ci.1/2','YNMSATSONHDR1140123Ci12',2,10.04,NULL,0.00,0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25');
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
  `shift` bigint DEFAULT NULL,
  `id_production` bigint DEFAULT NULL,
  `id_label` bigint DEFAULT NULL,
  `date_sample` date NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `plug_samples`
--

LOCK TABLES `plug_samples` WRITE;
/*!40000 ALTER TABLE `plug_samples` DISABLE KEYS */;
INSERT INTO `plug_samples` VALUES (6,1,1,1,'2023-01-18',0,5,5,'2023-01-18 14:01:25','2023-01-18 14:01:25');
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
INSERT INTO `production_details` VALUES (1,1,1,1,149.00,0.20,149.80,148.80,1.00,1,5,5,'2023-01-15 03:49:46','2023-01-15 04:03:06'),(2,1,1,2,149.00,0.20,149.80,148.80,1.00,1,5,5,'2023-01-15 03:49:57','2023-01-15 04:03:13'),(3,1,1,3,149.00,0.20,149.80,148.80,1.00,1,5,5,'2023-01-15 03:50:42','2023-01-15 04:03:28');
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `productions`
--

LOCK TABLES `productions` WRITE;
/*!40000 ALTER TABLE `productions` DISABLE KEYS */;
INSERT INTO `productions` VALUES (1,'2023-01-15',1,1,3,1,5,5,'2023-01-15 03:48:50','2023-01-15 03:48:50'),(2,'2023-01-15',1,2,4,1,5,5,'2023-01-15 03:49:16','2023-01-15 03:49:16');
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
  `id_pallet_warehouse` bigint DEFAULT NULL,
  `id_racking` bigint NOT NULL,
  `id_rapid_test` bigint DEFAULT NULL,
  `id_rapid_test_detail` bigint DEFAULT NULL,
  `id_metal_detector` bigint DEFAULT NULL,
  `id_metal_detector_detail` bigint DEFAULT NULL,
  `id_plug_sample` bigint NOT NULL,
  `id_plug_sample_detail` bigint NOT NULL,
  `id_ultraviolet` bigint NOT NULL,
  `status_sack` bigint DEFAULT NULL,
  `status_merge` bigint DEFAULT NULL,
  `id_merger_from_pallet` bigint DEFAULT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `racking_details`
--

LOCK TABLES `racking_details` WRITE;
/*!40000 ALTER TABLE `racking_details` DISABLE KEYS */;
INSERT INTO `racking_details` VALUES (8,6,6,9,5,7,6,14,6,31,3,NULL,NULL,7,0,5,5,'2023-01-19 15:26:03','2023-01-20 07:30:32'),(9,6,6,8,NULL,NULL,6,16,6,35,9,NULL,NULL,NULL,0,5,5,'2023-01-19 15:26:10','2023-01-19 15:26:10'),(10,6,6,8,5,8,6,15,6,33,7,NULL,NULL,NULL,0,5,5,'2023-01-19 15:26:22','2023-01-19 15:26:22'),(11,6,7,10,NULL,NULL,6,17,6,36,9,NULL,NULL,8,0,5,5,'2023-01-19 16:26:25','2023-01-19 17:08:34');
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
  `id_pallet_production` bigint DEFAULT NULL,
  `id_pallet_warehouse` bigint DEFAULT NULL,
  `date_movement` date NOT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rackings`
--

LOCK TABLES `rackings` WRITE;
/*!40000 ALTER TABLE `rackings` DISABLE KEYS */;
INSERT INTO `rackings` VALUES (8,6,6,'2023-01-19',0,5,5,'2023-01-19 15:24:08','2023-01-19 15:24:08'),(9,7,7,'2023-01-19',0,5,5,'2023-01-19 15:24:15','2023-01-19 15:24:15'),(10,8,8,'2023-01-19',0,5,5,'2023-01-19 15:24:22','2023-01-19 15:24:22');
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
  `id_pallet_production` bigint DEFAULT NULL,
  `id_rapid_test` bigint DEFAULT NULL,
  `id_metal_detector` bigint NOT NULL,
  `id_metal_detector_detail` bigint NOT NULL,
  `id_plug_sample` bigint NOT NULL,
  `id_plug_sample_detail` bigint NOT NULL,
  `id_ultraviolet` bigint NOT NULL,
  `reprocess` int NOT NULL,
  `sack_weight` float(10,2) DEFAULT NULL,
  `sack_weight_to_production` float(10,2) DEFAULT NULL,
  `sack_weight_after_reprocess` float(10,2) DEFAULT NULL,
  `status_sack` bigint DEFAULT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rapid_test_details`
--

LOCK TABLES `rapid_test_details` WRITE;
/*!40000 ALTER TABLE `rapid_test_details` DISABLE KEYS */;
INSERT INTO `rapid_test_details` VALUES (7,6,5,6,14,6,31,3,0,9.94,NULL,NULL,1,1,5,5,'2023-01-18 15:40:16','2023-01-19 15:26:03'),(8,6,5,6,15,6,33,7,1,9.94,8.00,9.00,0,1,5,5,'2023-01-19 01:09:21','2023-01-19 15:26:22');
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
  `id_pallet_production` bigint NOT NULL,
  `shift` bigint DEFAULT NULL,
  `date_rapid_test` date NOT NULL,
  `status_rapid_test` int DEFAULT NULL,
  `status` int NOT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rapid_tests`
--

LOCK TABLES `rapid_tests` WRITE;
/*!40000 ALTER TABLE `rapid_tests` DISABLE KEYS */;
INSERT INTO `rapid_tests` VALUES (5,6,NULL,'2023-01-18',1,1,5,5,'2023-01-18 14:04:30','2023-01-19 01:22:55'),(6,7,NULL,'2023-01-19',NULL,0,5,5,'2023-01-19 05:46:29','2023-01-19 05:46:29');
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
INSERT INTO `raw_materials` VALUES (1,1,'NMSAT','Nutmeg In Shell Auto','Shell Of Nutmeg,Nutmeg Ab,Nutmeg Ss,Nutmeg Aa,Nutmeg Ba',1,5,5,'2023-01-15 03:44:36','2023-01-15 03:45:40');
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sack_weights`
--

LOCK TABLES `sack_weights` WRITE;
/*!40000 ALTER TABLE `sack_weights` DISABLE KEYS */;
INSERT INTO `sack_weights` VALUES (1,0.20,1,5,5,'2023-01-15 03:00:55','2023-01-15 03:00:55'),(2,0.50,1,5,5,'2023-01-15 03:01:00','2023-01-15 03:01:00'),(3,1.00,1,5,5,'2023-01-15 03:01:02','2023-01-15 03:01:02');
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
INSERT INTO `share_lines` VALUES (1,1,1,'A',1,'5',5,1,1,5,5,'2023-01-13 17:00:00','2023-01-13 17:00:00'),(2,1,1,'B',1,'2,3',5,1,1,5,5,'2023-01-13 17:00:00','2023-01-13 17:00:00'),(3,1,1,'C',1,'2,3',5,1,1,5,5,'2023-01-13 17:00:00','2023-01-13 17:00:00');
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
INSERT INTO `shifts` VALUES (1,'Shift 1','07:00:00','12:00:00',1,5,5,'2023-01-15 02:59:27','2023-01-15 02:59:27'),(2,'Shift 2','12:00:00','17:00:00',1,5,5,'2023-01-15 02:59:39','2023-01-15 02:59:39'),(3,'Shift 3','18:00:00','23:00:00',1,5,5,'2023-01-15 02:59:52','2023-01-15 02:59:52');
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
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sortings`
--

LOCK TABLES `sortings` WRITE;
/*!40000 ALTER TABLE `sortings` DISABLE KEYS */;
INSERT INTO `sortings` VALUES (1,1,1,1,1,1,'Shell Of Nutmeg',28.00,1.00,27.00,13.80,0,1,9,5,5,'2023-01-15 04:05:31','2023-01-15 04:08:02'),(2,1,1,1,1,2,'Nutmeg Ab',28.00,1.00,27.00,13.80,0,1,3,5,5,'2023-01-15 04:05:31','2023-01-15 04:07:06'),(3,1,1,1,1,3,'Nutmeg Aa',28.00,1.00,27.00,13.80,0,1,3,5,5,'2023-01-15 04:05:31','2023-01-15 04:07:31'),(4,1,1,1,1,4,'Nutmeg Ss',28.00,1.00,27.00,13.80,0,1,3,5,5,'2023-01-15 04:05:31','2023-01-15 04:07:17'),(5,1,1,1,1,5,'Nutmeg Ba',28.00,1.00,27.00,13.80,0,1,3,5,5,'2023-01-15 04:05:31','2023-01-15 04:07:38'),(6,1,1,2,2,1,'Shell Of Nutmeg',28.00,1.00,27.00,13.80,0,1,9,5,5,'2023-01-15 07:19:36','2023-01-15 07:21:18'),(7,1,1,2,2,2,'Nutmeg Ab',28.00,1.00,27.00,13.80,0,1,3,5,5,'2023-01-15 07:19:36','2023-01-15 07:20:49'),(8,1,1,2,2,3,'Nutmeg Ss',28.00,1.00,27.00,13.80,0,1,3,5,5,'2023-01-15 07:19:36','2023-01-15 07:20:55'),(9,1,1,2,2,4,'Nutmeg Aa',28.00,1.00,27.00,13.80,0,1,3,5,5,'2023-01-15 07:19:36','2023-01-15 07:21:02'),(10,1,1,2,2,5,'Nutmeg Ba',28.00,1.00,27.00,13.80,0,1,3,5,5,'2023-01-15 07:19:36','2023-01-15 07:21:07'),(11,1,1,3,3,1,'Shell Of Nutmeg',28.00,1.00,27.00,13.80,0,1,9,5,5,'2023-01-15 07:26:58','2023-01-15 07:28:40'),(12,1,1,3,3,2,'Nutmeg Ab',28.00,1.00,27.00,13.80,0,1,3,5,5,'2023-01-15 07:26:58','2023-01-15 07:27:58'),(13,1,1,3,3,3,'Nutmeg Aa',28.00,1.00,27.00,13.80,0,1,3,5,5,'2023-01-15 07:26:58','2023-01-15 07:28:04'),(14,1,1,3,3,4,'Nutmeg Ss',28.00,1.00,27.00,13.80,0,1,3,5,5,'2023-01-15 07:26:58','2023-01-15 07:28:10'),(15,1,1,3,3,5,'Nutmeg Ba',28.00,1.00,27.00,13.80,0,1,3,5,5,'2023-01-15 07:26:58','2023-01-15 07:28:18');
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
INSERT INTO `suppliers` VALUES (1,'Hendra','HDR',1,1,5,5,'2023-01-15 03:00:41','2023-01-15 03:00:41');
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
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ultraviolets`
--

LOCK TABLES `ultraviolets` WRITE;
/*!40000 ALTER TABLE `ultraviolets` DISABLE KEYS */;
INSERT INTO `ultraviolets` VALUES (3,1,1,1,2,'Nutmeg Ab',27.00,1.00,26.00,1.00,1,1,27.00,10.04,2,5.92,NULL,NULL,NULL,NULL,0,'Y.NMSATAB.HDR.1/140123/Ai.1','YNMSATABHDR1140123Ai1','YNMSATABHDR1',1,1,5,5,'2023-01-15 04:07:06','2023-01-18 14:01:25'),(4,1,1,1,2,'Jamur UV Nutmeg Ab',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-15 04:07:06','2023-01-15 04:07:06'),(7,1,1,1,4,'Nutmeg Ss',27.00,1.00,26.00,1.00,1,1,27.00,10.04,2,5.92,NULL,NULL,NULL,NULL,0,'Y.NMSATSS.HDR.1/140123/Ai.1','YNMSATSSHDR1140123Ai1','YNMSATSSHDR1',1,1,5,5,'2023-01-15 04:07:17','2023-01-18 14:01:25'),(8,1,1,1,4,'Jamur UV Nutmeg Ss',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-15 04:07:17','2023-01-15 04:07:17'),(9,1,1,1,5,'Nutmeg Aa',27.00,1.00,26.00,1.00,1,1,27.00,10.04,2,5.92,NULL,NULL,NULL,NULL,0,'Y.NMSATAA.HDR.1/140123/Ai.1','YNMSATAAHDR1140123Ai1','YNMSATAAHDR1',1,1,5,5,'2023-01-15 04:07:31','2023-01-18 14:01:25'),(10,1,1,1,5,'Jamur UV Nutmeg Aa',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-15 04:07:31','2023-01-15 04:07:31'),(11,1,1,1,6,'Nutmeg Ba',27.00,1.00,26.00,1.00,1,1,27.00,10.04,2,5.92,NULL,NULL,NULL,NULL,0,'Y.NMSATBA.HDR.1/140123/Ai.1','YNMSATBAHDR1140123Ai1','YNMSATBAHDR1',1,1,5,5,'2023-01-15 04:07:38','2023-01-18 14:01:25'),(12,1,1,1,6,'Jamur UV Nutmeg Ba',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-15 04:07:38','2023-01-15 04:07:38'),(13,1,1,1,1,'Shell Of Nutmeg',28.00,1.00,27.00,13.80,1,1,27.00,10.04,2,6.92,NULL,NULL,NULL,NULL,95,'Y.NMSATSON.HDR.1/140123/Ai.1','YNMSATSONHDR1140123Ai1','YNMSATSONHDR1',1,1,5,5,'2023-01-15 04:08:02','2023-01-18 14:01:25'),(14,1,1,2,1,'Nutmeg Ab',27.00,1.00,26.00,1.00,1,1,27.00,10.04,2,5.92,NULL,NULL,NULL,NULL,0,'Y.NMSATAB.HDR.1/140123/Bi.1','YNMSATABHDR1140123Bi1','YNMSATABHDR1',1,1,5,5,'2023-01-15 07:20:49','2023-01-18 14:01:25'),(15,1,1,2,1,'Jamur UV Nutmeg Ab',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-15 07:20:49','2023-01-15 07:20:49'),(16,1,1,2,2,'Nutmeg Ss',27.00,1.00,26.00,1.00,1,1,27.00,10.04,2,5.92,NULL,NULL,NULL,NULL,0,'Y.NMSATSS.HDR.1/140123/Bi.1','YNMSATSSHDR1140123Bi1','YNMSATSSHDR1',1,1,5,5,'2023-01-15 07:20:55','2023-01-18 14:01:25'),(17,1,1,2,2,'Jamur UV Nutmeg Ss',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-15 07:20:55','2023-01-15 07:20:55'),(18,1,1,2,3,'Nutmeg Aa',27.00,1.00,26.00,1.00,1,1,27.00,10.04,2,5.92,NULL,NULL,NULL,NULL,0,'Y.NMSATAA.HDR.1/140123/Bi.1','YNMSATAAHDR1140123Bi1','YNMSATAAHDR1',1,1,5,5,'2023-01-15 07:21:02','2023-01-18 14:01:25'),(19,1,1,2,3,'Jamur UV Nutmeg Aa',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-15 07:21:02','2023-01-15 07:21:02'),(20,1,1,2,4,'Nutmeg Ba',27.00,1.00,26.00,1.00,1,1,27.00,10.04,2,5.92,NULL,NULL,NULL,NULL,0,'Y.NMSATBA.HDR.1/140123/Bi.1','YNMSATBAHDR1140123Bi1','YNMSATBAHDR1',1,1,5,5,'2023-01-15 07:21:07','2023-01-18 14:01:25'),(21,1,1,2,4,'Jamur UV Nutmeg Ba',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-15 07:21:07','2023-01-15 07:21:07'),(22,1,1,2,2,'Shell Of Nutmeg',28.00,1.00,27.00,13.80,1,1,27.00,10.04,2,6.92,NULL,NULL,NULL,NULL,95,'Y.NMSATSON.HDR.1/140123/Bi.1','YNMSATSONHDR1140123Bi1','YNMSATSONHDR1',1,1,5,5,'2023-01-15 07:21:17','2023-01-18 14:01:25'),(30,1,1,3,2,'Nutmeg Ab',27.00,1.00,26.00,1.00,1,1,27.00,10.04,2,5.92,NULL,NULL,NULL,NULL,0,'Y.XNMSATAB.HDR.1/140123/Ci.1','YXNMSATABHDR1140123Ci1','YXNMSATABHDR1',1,1,5,5,'2023-01-15 07:27:58','2023-01-18 14:01:25'),(31,1,1,3,2,'Jamur UV Nutmeg Ab',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-15 07:27:58','2023-01-15 07:27:58'),(32,1,1,3,3,'Nutmeg Aa',27.00,1.00,26.00,1.00,1,1,27.00,10.04,2,5.92,NULL,NULL,NULL,NULL,0,'Y.XNMSATAA.HDR.1/140123/Ci.1','YXNMSATAAHDR1140123Ci1','YXNMSATAAHDR1',1,1,5,5,'2023-01-15 07:28:04','2023-01-18 14:01:25'),(33,1,1,3,3,'Jamur UV Nutmeg Aa',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-15 07:28:04','2023-01-15 07:28:04'),(34,1,1,3,4,'Nutmeg Ss',27.00,1.00,26.00,1.00,1,1,27.00,10.04,2,5.92,NULL,NULL,NULL,NULL,0,'Y.XNMSATSS.HDR.1/140123/Ci.1','YXNMSATSSHDR1140123Ci1','YXNMSATSSHDR1',1,1,5,5,'2023-01-15 07:28:10','2023-01-18 14:01:25'),(35,1,1,3,4,'Jamur UV Nutmeg Ss',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-15 07:28:10','2023-01-15 07:28:10'),(36,1,1,3,5,'Nutmeg Ba',27.00,1.00,26.00,1.00,1,1,27.00,10.04,2,5.92,NULL,NULL,NULL,NULL,0,'Y.XNMSATBA.HDR.1/140123/Ci.1','YXNMSATBAHDR1140123Ci1','YXNMSATBAHDR1',1,1,5,5,'2023-01-15 07:28:18','2023-01-18 14:01:25'),(37,1,1,3,5,'Jamur UV Nutmeg Ba',1.00,0.00,1.00,1.00,0,0,1.00,NULL,NULL,NULL,NULL,NULL,NULL,NULL,0,NULL,NULL,NULL,0,0,5,5,'2023-01-15 07:28:18','2023-01-15 07:28:18'),(38,1,1,3,3,'Shell Of Nutmeg',28.00,1.00,27.00,13.80,1,1,27.00,10.04,2,6.92,NULL,NULL,NULL,NULL,95,'Y.NMSATSON.HDR.1/140123/Ci.1','YNMSATSONHDR1140123Ci1','YNMSATSONHDR1',1,1,5,5,'2023-01-15 07:28:40','2023-01-18 14:01:25'),(39,0,1,NULL,1,'Nutmeg Aa',0.00,0.00,0.00,0.00,1,1,17.76,15.00,1,2.76,2.76,NULL,NULL,NULL,93,'Y.NMSATAA.HDR.1/150123/GBi.1','YNMSATAAHDR1150123GBi1','YNMSATAAHDR1',0,0,5,5,'2023-01-15 07:32:28','2023-01-18 09:00:50'),(40,0,1,NULL,1,'Nutmeg Ab',0.00,0.00,0.00,0.00,1,1,17.76,15.00,1,2.76,2.76,NULL,NULL,NULL,93,'Y.NMSATAB.HDR.1/150123/GBi.1','YNMSATABHDR1150123GBi1','YNMSATABHDR1',0,0,5,5,'2023-01-15 07:32:34','2023-01-18 09:00:50'),(41,0,1,NULL,1,'Nutmeg Ba',0.00,0.00,0.00,0.00,1,1,17.76,15.00,1,2.76,2.76,NULL,NULL,NULL,93,'Y.NMSATBA.HDR.1/150123/GBi.1','YNMSATBAHDR1150123GBi1','YNMSATBAHDR1',0,0,5,5,'2023-01-15 07:32:44','2023-01-18 09:00:50'),(42,0,1,NULL,1,'Nutmeg Ss',0.00,0.00,0.00,0.00,1,1,17.76,15.00,1,2.76,2.76,NULL,NULL,NULL,93,'Y.NMSATSS.HDR.1/150123/GBi.1','YNMSATSSHDR1150123GBi1','YNMSATSSHDR1',0,0,5,5,'2023-01-15 07:32:52','2023-01-18 09:00:50'),(43,0,1,NULL,1,'Shell Of Nutmeg',0.00,0.00,0.00,0.00,1,1,20.76,15.00,1,5.76,5.76,NULL,NULL,NULL,93,'Y.NMSATSON.HDR.1/150123/GBi.1','YNMSATSONHDR1150123GBi1','YNMSATSONHDR1',0,0,5,5,'2023-01-15 07:33:00','2023-01-18 09:00:50');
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
INSERT INTO `users` VALUES (1,'Administrator',NULL,NULL,NULL,1,'SA','administrator@gmail.com',NULL,'$2y$10$qYBsPtOSc2auJTeFJN3zUu62TVpP0L0un6JPEBqvad4SQNvaIkih.',NULL,NULL,NULL,1,1,NULL,'2023-01-14 17:36:47','2023-01-14 17:36:47'),(2,'Developer',NULL,NULL,NULL,1,'SA','developer@gmail.com',NULL,'$2y$10$MmZc1JqrgBrJAW2KTEbU7eGHnp0fnYH86UR/M0bpssvaI/iKFBHym',NULL,NULL,NULL,2,2,NULL,'2023-01-14 17:36:47','2023-01-14 17:36:47'),(3,'Programmer',NULL,NULL,NULL,1,'SA','programmer@gmail.com',NULL,'$2y$10$lYRoETPLFJJL5yGIxNrqIOZgSge5rcQgBZp4ql55vtto7dUTlitCS',NULL,NULL,NULL,3,3,NULL,'2023-01-14 17:36:47','2023-01-14 17:36:47'),(4,'User',NULL,NULL,NULL,0,'FIN','user@gmail.com',NULL,'$2y$10$8vER8mX1sUtHEanMq12cBObNUldmQEkEtVM2jZKgd.0bAScHB3iQC',NULL,NULL,NULL,4,4,NULL,'2023-01-14 17:36:47','2023-01-14 17:36:47'),(5,'Akbar Bintang Mahendra',NULL,NULL,NULL,1,'SA','akbarbintangmahendra@gmail.com',NULL,'$2y$10$mTvraGGQBuP1Zjffk/fTB.9wsB3aOj6wmZNqzCfa7grg.7RoJjW2e',NULL,NULL,NULL,5,5,'YMXaSIpJAHU661ZjBR4QJrxVsZaI4925YlvsJUF5mF4Tjs42cToMZdP5ilQJ','2023-01-14 17:36:48','2023-01-14 17:36:48');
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

-- Dump completed on 2023-01-22 20:41:59
