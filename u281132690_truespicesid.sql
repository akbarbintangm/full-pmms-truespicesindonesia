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
INSERT INTO `crackings` VALUES (1,1,2,1,0.00,0.00,17.00,1.00,16.00,15.00,0.00,1.00,'0','0',1,5,5,'2022-09-01 15:33:01','2022-09-03 08:08:53'),(3,1,2,3,0.00,0.00,23.00,1.00,21.00,20.00,0.00,2.00,'0','0',1,5,5,'2022-09-01 15:33:20','2022-09-03 08:09:00'),(4,1,2,4,0.00,0.00,28.00,1.00,27.00,26.00,0.00,1.00,'0','0',1,5,5,'2022-09-01 15:33:27','2022-09-03 08:09:04'),(5,1,2,2,0.00,0.00,28.00,1.00,27.00,26.00,0.00,1.00,'0','0',1,5,5,'2022-09-01 15:33:58','2022-09-03 08:08:58');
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
) ENGINE=InnoDB AUTO_INCREMENT=60 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cuttings`
--

LOCK TABLES `cuttings` WRITE;
/*!40000 ALTER TABLE `cuttings` DISABLE KEYS */;
INSERT INTO `cuttings` VALUES (56,1,2,1,1,'Rosewood',13.00,1.00,12.00,-12.00,1,1,5,5,'2022-09-03 08:29:40','2022-09-03 08:40:44'),(58,1,2,1,1,'Rosewood',3.00,1.00,2.00,-2.00,0,1,5,5,'2022-09-03 08:41:50','2022-09-03 08:44:04'),(59,1,2,1,1,'Ash',4.00,1.00,3.00,-3.00,0,1,5,5,'2022-09-03 08:41:50','2022-09-03 08:44:11');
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
) ENGINE=InnoDB AUTO_INCREMENT=286 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `histories`
--

LOCK TABLES `histories` WRITE;
/*!40000 ALTER TABLE `histories` DISABLE KEYS */;
INSERT INTO `histories` VALUES (1,'Register','Pendaftaran Akun berhasil','success','user-add',1,1,1,'2022-09-01 13:10:35','2022-09-01 13:10:35'),(2,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,1,1,'2022-09-01 13:10:35','2022-09-01 13:10:35'),(3,'Register','Pendaftaran Akun berhasil','success','user-add',1,2,2,'2022-09-01 13:10:35','2022-09-01 13:10:35'),(4,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,2,2,'2022-09-01 13:10:35','2022-09-01 13:10:35'),(5,'Register','Pendaftaran Akun berhasil','success','user-add',1,3,3,'2022-09-01 13:10:35','2022-09-01 13:10:35'),(6,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,3,3,'2022-09-01 13:10:35','2022-09-01 13:10:35'),(7,'Register','Pendaftaran Akun berhasil','success','user-add',1,4,4,'2022-09-01 13:10:35','2022-09-01 13:10:35'),(8,'Unconfirm User','Akun Anda belum diverifikasi','danger','user-remove',1,4,4,'2022-09-01 13:10:35','2022-09-01 13:10:35'),(9,'Register','Pendaftaran Akun berhasil','success','user-add',1,5,5,'2022-09-01 13:10:35','2022-09-01 13:10:35'),(10,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,5,5,'2022-09-01 13:10:35','2022-09-01 13:10:35'),(11,'Add Raw Materials','Tambah Bahan Baku: CLS - Cloves Stemps','success','plus',1,5,5,'2022-09-01 13:49:48','2022-09-01 13:49:48'),(12,'Edit Raw Material','Edit Bahan Baku: CLS - Cloves Stemps','success','edit',1,5,5,'2022-09-01 13:53:02','2022-09-01 13:53:02'),(13,'Add Raw Materials','Tambah Bahan Baku: KAY - Kayu','success','plus',1,5,5,'2022-09-01 13:53:40','2022-09-01 13:53:40'),(14,'Edit Raw Material','Edit Bahan Baku: KAY - Kayu','success','edit',1,5,5,'2022-09-01 13:53:48','2022-09-01 13:53:48'),(15,'Edit Raw Material','Edit Bahan Baku: CLS - Kayu','success','edit',1,5,5,'2022-09-01 13:53:58','2022-09-01 13:53:58'),(16,'Edit Raw Material','Edit Bahan Baku: KAY - Kayu','success','edit',1,5,5,'2022-09-01 13:54:10','2022-09-01 13:54:10'),(17,'Edit Raw Material','Edit Bahan Baku: CLS - Kayu','success','edit',1,5,5,'2022-09-01 13:55:21','2022-09-01 13:55:21'),(18,'Edit Raw Material','Edit Bahan Baku: KAY - Kayu','success','edit',1,5,5,'2022-09-01 13:55:29','2022-09-01 13:55:29'),(19,'Edit Raw Material','Edit Bahan Baku: KAY - Kayu','success','edit',1,5,5,'2022-09-01 14:06:11','2022-09-01 14:06:11'),(20,'Edit Raw Material','Edit Bahan Baku: KAY - Kayu','success','edit',1,5,5,'2022-09-01 14:06:13','2022-09-01 14:06:13'),(21,'Edit Raw Material','Edit Bahan Baku: KAY - Kayu','success','edit',1,5,5,'2022-09-01 14:06:27','2022-09-01 14:06:27'),(22,'Edit Raw Material','Edit Bahan Baku: KAY - Kayu','success','edit',1,5,5,'2022-09-01 14:07:01','2022-09-01 14:07:01'),(23,'Edit Raw Material','Edit Bahan Baku: KAY - Kayu','success','edit',1,5,5,'2022-09-01 14:07:34','2022-09-01 14:07:34'),(24,'Add Supplier','Tambah Supplier: KDK - Kadek','success','plus',1,5,5,'2022-09-01 14:12:15','2022-09-01 14:12:15'),(25,'Add Supplier','Tambah Supplier: HDR - Hendra','success','plus',1,5,5,'2022-09-01 14:12:25','2022-09-01 14:12:25'),(26,'Edit Supplier','Edit Supplier: KDK - Kadek','success','edit',1,5,5,'2022-09-01 14:12:47','2022-09-01 14:12:47'),(27,'Add Sack Weight','Tambah Berat Sak - 0.2 Kg','success','plus',1,5,5,'2022-09-01 14:13:00','2022-09-01 14:13:00'),(28,'Add Sack Weight','Tambah Berat Sak - 0.5 Kg','success','plus',1,5,5,'2022-09-01 14:13:06','2022-09-01 14:13:06'),(29,'Edit Sack Weight','Edit Berat Sak - 0.2 Kg','success','edit',1,5,5,'2022-09-01 14:13:20','2022-09-01 14:13:20'),(30,'Edit Sack Weight','Edit Berat Sak - 0.75 Kg','success','edit',1,5,5,'2022-09-01 14:16:03','2022-09-01 14:16:03'),(31,'Add Label','Tambah Label Berhasil - X.CLS.KDK.1','success','plus',1,5,5,'2022-09-01 14:16:23','2022-09-01 14:16:23'),(32,'Add Detail Label','Tambah Detail Label - X.CLS.KDK.1/1','success','plus',1,5,5,'2022-09-01 14:16:30','2022-09-01 14:16:30'),(33,'Add Sack Weight','Tambah Berat Sak - 1 Kg','success','plus',1,5,5,'2022-09-01 14:26:36','2022-09-01 14:26:36'),(34,'Add User','Tambah User contoh@gmail.com','success','plus',1,5,5,'2022-09-01 14:43:51','2022-09-01 14:43:51'),(35,'Add User','Registrasi User oleh Admin','success','user-add',1,6,6,'2022-09-01 14:43:51','2022-09-01 14:43:51'),(36,'Add User','Tambah User contoh2@gmail.com','success','plus',1,5,5,'2022-09-01 14:44:19','2022-09-01 14:44:19'),(37,'Add User','Registrasi User oleh Admin','success','user-add',1,7,7,'2022-09-01 14:44:19','2022-09-01 14:44:19'),(38,'Add User','Tambah User kadek@gmail.com','success','plus',1,5,5,'2022-09-01 14:45:47','2022-09-01 14:45:47'),(39,'Add User','Registrasi User oleh Admin','success','user-add',1,8,8,'2022-09-01 14:45:47','2022-09-01 14:45:47'),(40,'Add Supplier','Tambah Supplier: EFT - Elfath','success','plus',1,5,5,'2022-09-01 15:30:41','2022-09-01 15:30:41'),(41,'Add Label','Tambah Label Berhasil - X.KAY.EFT.1','success','plus',1,5,5,'2022-09-01 15:30:57','2022-09-01 15:30:57'),(42,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/1','success','plus',1,5,5,'2022-09-01 15:31:06','2022-09-01 15:31:06'),(43,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/1','warning','edit',1,5,5,'2022-09-01 15:31:14','2022-09-01 15:31:14'),(44,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/1','info','printer-fill',1,5,5,'2022-09-01 15:31:16','2022-09-01 15:31:16'),(45,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/2','success','plus',1,5,5,'2022-09-01 15:31:17','2022-09-01 15:31:17'),(46,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/2','warning','edit',1,5,5,'2022-09-01 15:31:22','2022-09-01 15:31:22'),(47,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/2','info','printer-fill',1,5,5,'2022-09-01 15:31:25','2022-09-01 15:31:25'),(48,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/3','success','plus',1,5,5,'2022-09-01 15:31:26','2022-09-01 15:31:26'),(49,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/3','warning','edit',1,5,5,'2022-09-01 15:31:30','2022-09-01 15:31:30'),(50,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/3','info','printer-fill',1,5,5,'2022-09-01 15:31:32','2022-09-01 15:31:32'),(51,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/4','success','plus',1,5,5,'2022-09-01 15:31:34','2022-09-01 15:31:34'),(52,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/4','warning','edit',1,5,5,'2022-09-01 15:32:08','2022-09-01 15:32:08'),(53,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/4','info','printer-fill',1,5,5,'2022-09-01 15:32:11','2022-09-01 15:32:11'),(54,'Add Transfer Production','Tambah Transfer Produksi. X.KAY.EFT.1 - 2022-09-01','success','plus',1,5,5,'2022-09-01 15:32:32','2022-09-01 15:32:32'),(55,'Add Transfer Production','Tambah Transfer Produksi - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-01 15:32:41','2022-09-01 15:32:41'),(56,'Update Label Detail','Update Label Detail - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-01 15:32:41','2022-09-01 15:32:41'),(57,'Add Transfer Production','Tambah Transfer Produksi - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-09-01 15:32:43','2022-09-01 15:32:43'),(58,'Update Label Detail','Update Label Detail - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-01 15:32:43','2022-09-01 15:32:43'),(59,'Add Transfer Production','Tambah Transfer Produksi - X.KAY.EFT.1 - 3','success','plus',1,5,5,'2022-09-01 15:32:45','2022-09-01 15:32:45'),(60,'Update Label Detail','Update Label Detail - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-01 15:32:45','2022-09-01 15:32:45'),(61,'Add Transfer Production','Tambah Transfer Produksi - X.KAY.EFT.1 - 4','success','plus',1,5,5,'2022-09-01 15:32:50','2022-09-01 15:32:50'),(62,'Update Label Detail','Update Label Detail - X.KAY.EFT.1 - 4','warning','edit',1,5,5,'2022-09-01 15:32:50','2022-09-01 15:32:50'),(63,'Update Transfer Production','Update Transfer Produksi - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-01 15:33:01','2022-09-01 15:33:01'),(64,'Save Cracking','Simpan Cracking - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-01 15:33:01','2022-09-01 15:33:01'),(65,'Update Transfer Production','Update Transfer Produksi - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-01 15:33:14','2022-09-01 15:33:14'),(66,'Save Cracking','Simpan Cracking - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-09-01 15:33:14','2022-09-01 15:33:14'),(67,'Update Transfer Production','Update Transfer Produksi - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-01 15:33:20','2022-09-01 15:33:20'),(68,'Save Cracking','Simpan Cracking - X.KAY.EFT.1 - 3','success','plus',1,5,5,'2022-09-01 15:33:20','2022-09-01 15:33:20'),(69,'Update Transfer Production','Update Transfer Produksi - X.KAY.EFT.1 - 4','warning','edit',1,5,5,'2022-09-01 15:33:27','2022-09-01 15:33:27'),(70,'Save Cracking','Simpan Cracking - X.KAY.EFT.1 - 4','success','plus',1,5,5,'2022-09-01 15:33:27','2022-09-01 15:33:27'),(71,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-01 15:33:38','2022-09-01 15:33:38'),(72,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-01 15:33:44','2022-09-01 15:33:44'),(73,'Delete Cracking','Delete Cracking - X.KAY.EFT.1 - 2','danger','trash',1,5,5,'2022-09-01 15:33:48','2022-09-01 15:33:48'),(74,'Update Production Detail Cracking','Update Detail Produksi - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-01 15:33:48','2022-09-01 15:33:48'),(75,'Update Transfer Production','Update Transfer Produksi - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-01 15:33:58','2022-09-01 15:33:58'),(76,'Save Cracking','Simpan Cracking - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-09-01 15:33:58','2022-09-01 15:33:58'),(77,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-01 15:34:10','2022-09-01 15:34:10'),(78,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-01 15:34:16','2022-09-01 15:34:16'),(79,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 4','warning','edit',1,5,5,'2022-09-01 15:34:21','2022-09-01 15:34:21'),(80,'Add Share Line','Tambah Share Line - X.KAY.EFT.1','success','plus',1,5,5,'2022-09-01 15:34:44','2022-09-01 15:34:44'),(81,'Login','Login berhasil','success','user-check',1,5,5,'2022-09-02 06:32:08','2022-09-02 06:32:08'),(82,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-02 07:40:58','2022-09-02 07:40:58'),(83,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-02 07:40:58','2022-09-02 07:40:58'),(84,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-09-02 07:43:00','2022-09-02 07:43:00'),(85,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-02 07:43:00','2022-09-02 07:43:00'),(86,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-02 07:50:33','2022-09-02 07:50:33'),(87,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-02 07:50:33','2022-09-02 07:50:33'),(88,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 1','danger','trash',1,5,5,'2022-09-02 07:51:10','2022-09-02 07:51:10'),(89,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-02 07:51:15','2022-09-02 07:51:15'),(90,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 1','danger','trash',1,5,5,'2022-09-02 07:51:15','2022-09-02 07:51:15'),(91,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-02 07:51:18','2022-09-02 07:51:18'),(92,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 2','danger','trash',1,5,5,'2022-09-02 07:51:18','2022-09-02 07:51:18'),(93,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-02 07:51:36','2022-09-02 07:51:36'),(94,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-02 07:51:36','2022-09-02 07:51:36'),(95,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-02 07:58:38','2022-09-02 07:58:38'),(96,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-02 07:58:38','2022-09-02 07:58:38'),(97,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-02 08:22:12','2022-09-02 08:22:12'),(98,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-02 08:22:12','2022-09-02 08:22:12'),(99,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-02 08:22:30','2022-09-02 08:22:30'),(100,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-02 08:22:30','2022-09-02 08:22:30'),(101,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-09-02 08:29:23','2022-09-02 08:29:23'),(102,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-02 08:29:23','2022-09-02 08:29:23'),(103,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-09-02 08:29:34','2022-09-02 08:29:34'),(104,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-02 08:29:34','2022-09-02 08:29:34'),(105,'Save Sorting Finish','Simpan Sorting Finish Berhasil - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-02 08:48:19','2022-09-02 08:48:19'),(106,'Save Sorting Finish','Simpan Sorting Finish Berhasil - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-02 08:56:36','2022-09-02 08:56:36'),(107,'Save Sorting Finish','Simpan Sorting Finish Berhasil - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-02 08:56:44','2022-09-02 08:56:44'),(108,'Save Sorting Finish','Simpan Sorting Finish Berhasil - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-02 08:56:54','2022-09-02 08:56:54'),(109,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-09-02 08:58:01','2022-09-02 08:58:01'),(110,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-02 08:58:01','2022-09-02 08:58:01'),(111,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-09-02 08:58:10','2022-09-02 08:58:10'),(112,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-02 08:58:10','2022-09-02 08:58:10'),(113,'Save  Reject','Simpan  Reject Berhasil - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-02 08:58:20','2022-09-02 08:58:20'),(114,'Save  Reject','Simpan  Reject Berhasil - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-02 08:58:28','2022-09-02 08:58:28'),(115,'Save  Reject','Simpan  Reject Berhasil - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-02 08:58:34','2022-09-02 08:58:34'),(116,'Save  Reject','Simpan  Reject Berhasil - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-02 08:58:43','2022-09-02 08:58:43'),(117,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-03 05:20:17','2022-09-03 05:20:17'),(118,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-09-03 05:20:17','2022-09-03 05:20:17'),(119,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-09-03 05:20:17','2022-09-03 05:20:17'),(120,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-09-03 05:20:17','2022-09-03 05:20:17'),(121,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-03 05:20:17','2022-09-03 05:20:17'),(122,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-03 05:20:17','2022-09-03 05:20:17'),(123,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-03 05:20:17','2022-09-03 05:20:17'),(124,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-03 05:20:17','2022-09-03 05:20:17'),(125,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Rosewood','success','plus',1,5,5,'2022-09-03 05:22:44','2022-09-03 05:22:44'),(126,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Ash','success','plus',1,5,5,'2022-09-03 05:22:44','2022-09-03 05:22:44'),(127,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 2 - Ash','success','plus',1,5,5,'2022-09-03 05:22:44','2022-09-03 05:22:44'),(128,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 2 - Rosewood','success','plus',1,5,5,'2022-09-03 05:22:44','2022-09-03 05:22:44'),(129,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Rosewood','warning','edit',1,5,5,'2022-09-03 05:22:44','2022-09-03 05:22:44'),(130,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Ash','warning','edit',1,5,5,'2022-09-03 05:22:44','2022-09-03 05:22:44'),(131,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 2 - Ash','warning','edit',1,5,5,'2022-09-03 05:22:44','2022-09-03 05:22:44'),(132,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 2 - Rosewood','warning','edit',1,5,5,'2022-09-03 05:22:44','2022-09-03 05:22:44'),(133,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Ash','success','plus',1,5,5,'2022-09-03 05:37:26','2022-09-03 05:37:26'),(134,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Rosewood','success','plus',1,5,5,'2022-09-03 05:37:26','2022-09-03 05:37:26'),(135,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 2 - Rosewood','success','plus',1,5,5,'2022-09-03 05:37:26','2022-09-03 05:37:26'),(136,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 2 - Ash','success','plus',1,5,5,'2022-09-03 05:37:26','2022-09-03 05:37:26'),(137,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Ash','warning','edit',1,5,5,'2022-09-03 05:37:26','2022-09-03 05:37:26'),(138,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Rosewood','warning','edit',1,5,5,'2022-09-03 05:37:26','2022-09-03 05:37:26'),(139,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 2 - Rosewood','warning','edit',1,5,5,'2022-09-03 05:37:26','2022-09-03 05:37:26'),(140,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 2 - Ash','warning','edit',1,5,5,'2022-09-03 05:37:26','2022-09-03 05:37:26'),(141,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Rosewood','success','plus',1,5,5,'2022-09-03 05:41:59','2022-09-03 05:41:59'),(142,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Ash','success','plus',1,5,5,'2022-09-03 05:41:59','2022-09-03 05:41:59'),(143,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 2 - Ash','success','plus',1,5,5,'2022-09-03 05:41:59','2022-09-03 05:41:59'),(144,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 2 - Rosewood','success','plus',1,5,5,'2022-09-03 05:41:59','2022-09-03 05:41:59'),(145,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Rosewood','warning','edit',1,5,5,'2022-09-03 05:41:59','2022-09-03 05:41:59'),(146,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Ash','warning','edit',1,5,5,'2022-09-03 05:41:59','2022-09-03 05:41:59'),(147,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 2 - Ash','warning','edit',1,5,5,'2022-09-03 05:41:59','2022-09-03 05:41:59'),(148,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 2 - Rosewood','warning','edit',1,5,5,'2022-09-03 05:41:59','2022-09-03 05:41:59'),(149,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Rosewood','success','plus',1,5,5,'2022-09-03 05:42:39','2022-09-03 05:42:39'),(150,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Ash','success','plus',1,5,5,'2022-09-03 05:42:39','2022-09-03 05:42:39'),(151,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 2 - Ash','success','plus',1,5,5,'2022-09-03 05:42:39','2022-09-03 05:42:39'),(152,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 2 - Rosewood','success','plus',1,5,5,'2022-09-03 05:42:39','2022-09-03 05:42:39'),(153,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Rosewood','warning','edit',1,5,5,'2022-09-03 05:42:39','2022-09-03 05:42:39'),(154,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Ash','warning','edit',1,5,5,'2022-09-03 05:42:39','2022-09-03 05:42:39'),(155,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 2 - Ash','warning','edit',1,5,5,'2022-09-03 05:42:39','2022-09-03 05:42:39'),(156,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 2 - Rosewood','warning','edit',1,5,5,'2022-09-03 05:42:39','2022-09-03 05:42:39'),(157,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Rosewood','success','plus',1,5,5,'2022-09-03 05:43:25','2022-09-03 05:43:25'),(158,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Ash','success','plus',1,5,5,'2022-09-03 05:43:25','2022-09-03 05:43:25'),(159,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 2 - Ash','success','plus',1,5,5,'2022-09-03 05:43:25','2022-09-03 05:43:25'),(160,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 2 - Rosewood','success','plus',1,5,5,'2022-09-03 05:43:26','2022-09-03 05:43:26'),(161,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Rosewood','warning','edit',1,5,5,'2022-09-03 05:43:25','2022-09-03 05:43:25'),(162,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Ash','warning','edit',1,5,5,'2022-09-03 05:43:25','2022-09-03 05:43:25'),(163,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 2 - Ash','warning','edit',1,5,5,'2022-09-03 05:43:25','2022-09-03 05:43:25'),(164,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 2 - Rosewood','warning','edit',1,5,5,'2022-09-03 05:43:26','2022-09-03 05:43:26'),(165,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 1 - Ash','success','plus',1,5,5,'2022-09-03 05:47:17','2022-09-03 05:47:17'),(166,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 1 - Rosewood','success','plus',1,5,5,'2022-09-03 05:47:17','2022-09-03 05:47:17'),(167,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 2 - Rosewood','success','plus',1,5,5,'2022-09-03 05:47:17','2022-09-03 05:47:17'),(168,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 2 - Ash','success','plus',1,5,5,'2022-09-03 05:47:17','2022-09-03 05:47:17'),(169,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Ash','warning','edit',1,5,5,'2022-09-03 05:47:17','2022-09-03 05:47:17'),(170,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Rosewood','warning','edit',1,5,5,'2022-09-03 05:47:17','2022-09-03 05:47:17'),(171,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 2 - Rosewood','warning','edit',1,5,5,'2022-09-03 05:47:17','2022-09-03 05:47:17'),(172,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 2 - Ash','warning','edit',1,5,5,'2022-09-03 05:47:17','2022-09-03 05:47:17'),(173,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3','success','plus',1,5,5,'2022-09-03 07:09:00','2022-09-03 07:09:00'),(174,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-03 07:09:00','2022-09-03 07:09:00'),(175,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 3','danger','trash',1,5,5,'2022-09-03 07:09:52','2022-09-03 07:09:52'),(176,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-03 07:09:54','2022-09-03 07:09:54'),(177,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 3','danger','trash',1,5,5,'2022-09-03 07:09:54','2022-09-03 07:09:54'),(178,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3','success','plus',1,5,5,'2022-09-03 07:10:14','2022-09-03 07:10:14'),(179,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-03 07:10:14','2022-09-03 07:10:14'),(180,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 4','success','plus',1,5,5,'2022-09-03 07:11:40','2022-09-03 07:11:40'),(181,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 4','warning','edit',1,5,5,'2022-09-03 07:11:40','2022-09-03 07:11:40'),(182,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 4','danger','trash',1,5,5,'2022-09-03 07:13:30','2022-09-03 07:13:30'),(183,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 4','warning','edit',1,5,5,'2022-09-03 07:13:34','2022-09-03 07:13:34'),(184,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 4','danger','trash',1,5,5,'2022-09-03 07:13:34','2022-09-03 07:13:34'),(185,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 3','danger','trash',1,5,5,'2022-09-03 07:13:37','2022-09-03 07:13:37'),(186,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-03 07:13:40','2022-09-03 07:13:40'),(187,'Delete Sortir','Delete Sortir - X.KAY.EFT.1 - 3','danger','trash',1,5,5,'2022-09-03 07:13:40','2022-09-03 07:13:40'),(188,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3','success','plus',1,5,5,'2022-09-03 07:13:55','2022-09-03 07:13:55'),(189,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-03 07:13:55','2022-09-03 07:13:55'),(190,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 4 - Rosewood','success','plus',1,5,5,'2022-09-03 07:17:33','2022-09-03 07:17:33'),(191,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 4 - Ash','success','plus',1,5,5,'2022-09-03 07:17:33','2022-09-03 07:17:33'),(192,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 4','warning','edit',1,5,5,'2022-09-03 07:17:33','2022-09-03 07:17:33'),(193,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3 - Rosewood','success','plus',1,5,5,'2022-09-03 07:21:53','2022-09-03 07:21:53'),(194,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3 - Ash','success','plus',1,5,5,'2022-09-03 07:21:53','2022-09-03 07:21:53'),(195,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-03 07:21:53','2022-09-03 07:21:53'),(196,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 4 - Rosewood','success','plus',1,5,5,'2022-09-03 07:21:59','2022-09-03 07:21:59'),(197,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 4 - Ash','success','plus',1,5,5,'2022-09-03 07:21:59','2022-09-03 07:21:59'),(198,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 4','warning','edit',1,5,5,'2022-09-03 07:21:59','2022-09-03 07:21:59'),(199,'Save Sorting Finish','Simpan Sorting Finish Berhasil - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-03 07:24:47','2022-09-03 07:24:47'),(200,'Save Sorting Finish','Simpan Sorting Finish Berhasil - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-03 07:24:55','2022-09-03 07:24:55'),(201,'Save  Reject','Simpan  Reject Berhasil - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-03 07:25:11','2022-09-03 07:25:11'),(202,'Save  Reject','Simpan  Reject Berhasil - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-03 07:25:17','2022-09-03 07:25:17'),(203,'Save  Reject','Simpan  Reject Berhasil - X.KAY.EFT.1 - 4','warning','edit',1,5,5,'2022-09-03 07:26:15','2022-09-03 07:26:15'),(204,'Save  Reject','Simpan  Reject Berhasil - X.KAY.EFT.1 - 4','warning','edit',1,5,5,'2022-09-03 07:26:20','2022-09-03 07:26:20'),(205,'Save Sorting Finish','Simpan Sorting Finish Berhasil - X.KAY.EFT.1 - 4','warning','edit',1,5,5,'2022-09-03 07:26:31','2022-09-03 07:26:31'),(206,'Save Sorting Finish','Simpan Sorting Finish Berhasil - X.KAY.EFT.1 - 4','warning','edit',1,5,5,'2022-09-03 07:26:36','2022-09-03 07:26:36'),(207,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Rosewood','success','plus',1,5,5,'2022-09-03 07:28:03','2022-09-03 07:28:03'),(208,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Ash','success','plus',1,5,5,'2022-09-03 07:28:03','2022-09-03 07:28:03'),(209,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-03 07:28:03','2022-09-03 07:28:03'),(210,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Rosewood','success','plus',1,5,5,'2022-09-03 07:28:31','2022-09-03 07:28:31'),(211,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Ash','success','plus',1,5,5,'2022-09-03 07:28:31','2022-09-03 07:28:31'),(212,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-03 07:28:31','2022-09-03 07:28:31'),(213,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 2 - Rosewood','success','plus',1,5,5,'2022-09-03 07:28:49','2022-09-03 07:28:49'),(214,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 2 - Ash','success','plus',1,5,5,'2022-09-03 07:28:49','2022-09-03 07:28:49'),(215,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-03 07:28:49','2022-09-03 07:28:49'),(216,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 2 - Rosewood','success','plus',1,5,5,'2022-09-03 07:29:30','2022-09-03 07:29:30'),(217,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 2 - Ash','success','plus',1,5,5,'2022-09-03 07:29:30','2022-09-03 07:29:30'),(218,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-03 07:29:30','2022-09-03 07:29:30'),(219,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3 - Rosewood','success','plus',1,5,5,'2022-09-03 07:31:33','2022-09-03 07:31:33'),(220,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3 - Ash','success','plus',1,5,5,'2022-09-03 07:31:33','2022-09-03 07:31:33'),(221,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-03 07:31:33','2022-09-03 07:31:33'),(222,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 4 - Rosewood','success','plus',1,5,5,'2022-09-03 07:31:36','2022-09-03 07:31:36'),(223,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 4 - Ash','success','plus',1,5,5,'2022-09-03 07:31:36','2022-09-03 07:31:36'),(224,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 4','warning','edit',1,5,5,'2022-09-03 07:31:36','2022-09-03 07:31:36'),(225,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3 - Rosewood','success','plus',1,5,5,'2022-09-03 07:31:57','2022-09-03 07:31:57'),(226,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3 - Ash','success','plus',1,5,5,'2022-09-03 07:31:57','2022-09-03 07:31:57'),(227,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-03 07:31:57','2022-09-03 07:31:57'),(228,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 4 - Rosewood','success','plus',1,5,5,'2022-09-03 07:32:00','2022-09-03 07:32:00'),(229,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 4 - Ash','success','plus',1,5,5,'2022-09-03 07:32:00','2022-09-03 07:32:00'),(230,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 4','warning','edit',1,5,5,'2022-09-03 07:32:00','2022-09-03 07:32:00'),(231,'Save Sorting Finish','Simpan Sorting Finish Berhasil - X.KAY.EFT.1 - 1 - Rosewood','warning','edit',1,5,5,'2022-09-03 07:38:50','2022-09-03 07:38:50'),(232,'Save Sorting Finish','Simpan Sorting Finish Berhasil - X.KAY.EFT.1 - 1 - Ash','warning','edit',1,5,5,'2022-09-03 07:39:01','2022-09-03 07:39:01'),(233,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Rosewood','success','plus',1,5,5,'2022-09-03 07:49:26','2022-09-03 07:49:26'),(234,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Ash','success','plus',1,5,5,'2022-09-03 07:49:26','2022-09-03 07:49:26'),(235,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Rosewood','warning','edit',1,5,5,'2022-09-03 07:49:26','2022-09-03 07:49:26'),(236,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Ash','warning','edit',1,5,5,'2022-09-03 07:49:26','2022-09-03 07:49:26'),(237,'Save Sorting Finish','Simpan Sorting Finish Berhasil - X.KAY.EFT.1 - 2 - Ash','warning','edit',1,5,5,'2022-09-03 07:50:50','2022-09-03 07:50:50'),(238,'Save Sorting Finish','Simpan Sorting Finish Berhasil - X.KAY.EFT.1 - 2 - Rosewood','warning','edit',1,5,5,'2022-09-03 07:50:56','2022-09-03 07:50:56'),(239,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 2 - Rosewood','success','plus',1,5,5,'2022-09-03 07:51:16','2022-09-03 07:51:16'),(240,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 2 - Rosewood','warning','edit',1,5,5,'2022-09-03 07:51:16','2022-09-03 07:51:16'),(241,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 2 - Ash','success','plus',1,5,5,'2022-09-03 07:51:21','2022-09-03 07:51:21'),(242,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 2 - Ash','warning','edit',1,5,5,'2022-09-03 07:51:21','2022-09-03 07:51:21'),(243,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Rosewood','success','plus',1,5,5,'2022-09-03 08:08:18','2022-09-03 08:08:18'),(244,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Ash','success','plus',1,5,5,'2022-09-03 08:08:18','2022-09-03 08:08:18'),(245,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-03 08:08:18','2022-09-03 08:08:18'),(246,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 2 - Rosewood','success','plus',1,5,5,'2022-09-03 08:08:22','2022-09-03 08:08:22'),(247,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 2 - Ash','success','plus',1,5,5,'2022-09-03 08:08:22','2022-09-03 08:08:22'),(248,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-03 08:08:22','2022-09-03 08:08:22'),(249,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3 - Rosewood','success','plus',1,5,5,'2022-09-03 08:08:25','2022-09-03 08:08:25'),(250,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3 - Ash','success','plus',1,5,5,'2022-09-03 08:08:25','2022-09-03 08:08:25'),(251,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-03 08:08:25','2022-09-03 08:08:25'),(252,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 4 - Rosewood','success','plus',1,5,5,'2022-09-03 08:08:30','2022-09-03 08:08:30'),(253,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 4 - Ash','success','plus',1,5,5,'2022-09-03 08:08:30','2022-09-03 08:08:30'),(254,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 4','warning','edit',1,5,5,'2022-09-03 08:08:30','2022-09-03 08:08:30'),(255,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Rosewood','success','plus',1,5,5,'2022-09-03 08:08:53','2022-09-03 08:08:53'),(256,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 1 - Ash','success','plus',1,5,5,'2022-09-03 08:08:53','2022-09-03 08:08:53'),(257,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-09-03 08:08:53','2022-09-03 08:08:53'),(258,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 2 - Rosewood','success','plus',1,5,5,'2022-09-03 08:08:58','2022-09-03 08:08:58'),(259,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 2 - Ash','success','plus',1,5,5,'2022-09-03 08:08:58','2022-09-03 08:08:58'),(260,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 2','warning','edit',1,5,5,'2022-09-03 08:08:58','2022-09-03 08:08:58'),(261,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3 - Rosewood','success','plus',1,5,5,'2022-09-03 08:09:00','2022-09-03 08:09:00'),(262,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 3 - Ash','success','plus',1,5,5,'2022-09-03 08:09:00','2022-09-03 08:09:00'),(263,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 3','warning','edit',1,5,5,'2022-09-03 08:09:00','2022-09-03 08:09:00'),(264,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 4 - Rosewood','success','plus',1,5,5,'2022-09-03 08:09:04','2022-09-03 08:09:04'),(265,'Add Sorting Finish','Tambah Sortir Finish - X.KAY.EFT.1 - 4 - Ash','success','plus',1,5,5,'2022-09-03 08:09:04','2022-09-03 08:09:04'),(266,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 4','warning','edit',1,5,5,'2022-09-03 08:09:04','2022-09-03 08:09:04'),(267,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 1 - Rosewood','warning','edit',1,5,5,'2022-09-03 08:26:00','2022-09-03 08:26:00'),(268,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 1 - Ash','warning','edit',1,5,5,'2022-09-03 08:26:09','2022-09-03 08:26:09'),(269,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Rosewood','warning','edit',1,5,5,'2022-09-03 08:26:48','2022-09-03 08:26:48'),(270,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Ash','warning','edit',1,5,5,'2022-09-03 08:26:53','2022-09-03 08:26:53'),(271,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Rosewood','success','plus',1,5,5,'2022-09-03 08:29:40','2022-09-03 08:29:40'),(272,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Ash','success','plus',1,5,5,'2022-09-03 08:29:40','2022-09-03 08:29:40'),(273,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Rosewood','warning','edit',1,5,5,'2022-09-03 08:29:40','2022-09-03 08:29:40'),(274,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Ash','warning','edit',1,5,5,'2022-09-03 08:29:40','2022-09-03 08:29:40'),(275,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 1 - Rosewood','warning','edit',1,5,5,'2022-09-03 08:40:44','2022-09-03 08:40:44'),(276,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 1 - Ash','warning','edit',1,5,5,'2022-09-03 08:41:12','2022-09-03 08:41:12'),(277,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 1 - Rosewood','success','plus',1,5,5,'2022-09-03 08:41:50','2022-09-03 08:41:50'),(278,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 1 - Ash','success','plus',1,5,5,'2022-09-03 08:41:50','2022-09-03 08:41:50'),(279,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Rosewood','warning','edit',1,5,5,'2022-09-03 08:41:50','2022-09-03 08:41:50'),(280,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Ash','warning','edit',1,5,5,'2022-09-03 08:41:50','2022-09-03 08:41:50'),(281,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KAY.EFT.1 - 1 - Rosewood','warning','edit',1,5,5,'2022-09-03 08:44:04','2022-09-03 08:44:04'),(282,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KAY.EFT.1 - 1 - Ash','warning','edit',1,5,5,'2022-09-03 08:44:11','2022-09-03 08:44:11'),(283,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Ash','warning','edit',1,5,5,'2022-09-03 08:53:10','2022-09-03 08:53:10'),(284,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 1 - Ash','danger','trash',1,5,5,'2022-09-03 08:53:10','2022-09-03 08:53:10'),(285,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - ','warning','edit',1,5,5,'2022-09-03 08:53:13','2022-09-03 08:53:13');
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
INSERT INTO `label_details` VALUES (1,1,1,0.00,0.75,0.00,'X.CLS.KDK.1/1','XCLSKDK11',0,5,5,'2022-09-01 14:16:30','2022-09-01 14:16:30'),(2,2,1,20.00,1.00,19.00,'X.KAY.EFT.1/1','XKAYEFT11',1,5,5,'2022-09-01 15:31:06','2022-09-01 15:32:41'),(3,2,2,30.00,1.00,29.00,'X.KAY.EFT.1/2','XKAYEFT12',1,5,5,'2022-09-01 15:31:17','2022-09-01 15:32:43'),(4,2,3,25.00,1.00,24.00,'X.KAY.EFT.1/3','XKAYEFT13',1,5,5,'2022-09-01 15:31:26','2022-09-01 15:32:45'),(5,2,4,30.00,1.00,29.00,'X.KAY.EFT.1/4','XKAYEFT14',1,5,5,'2022-09-01 15:31:34','2022-09-01 15:32:50');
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
INSERT INTO `labels` VALUES (1,'X.CLS.KDK.1','XCLSKDK1',100,'1',1,1,1,5,5,'2022-09-01 14:16:23','2022-09-01 14:16:23'),(2,'X.KAY.EFT.1','XKAYEFT1',50,'1',2,3,1,5,5,'2022-09-01 15:30:57','2022-09-01 15:30:57');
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
INSERT INTO `menu_accesses` VALUES (1,'Supervisor','SUP','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2022-09-01 13:10:35','2022-09-01 13:10:35'),(2,'Super Admin','SA','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2022-09-01 13:10:35','2022-09-01 13:10:35'),(3,'Finance','FIN','Kedatangan Bahan Baku',1,1,1,'2022-09-01 13:10:35','2022-09-01 13:10:35');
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `production_details`
--

LOCK TABLES `production_details` WRITE;
/*!40000 ALTER TABLE `production_details` DISABLE KEYS */;
INSERT INTO `production_details` VALUES (1,1,2,1,17.00,1.00,19.00,16.00,3.00,1,5,5,'2022-09-01 15:32:41','2022-09-01 15:33:01'),(2,1,2,2,28.00,1.00,29.00,27.00,2.00,1,5,5,'2022-09-01 15:32:43','2022-09-01 15:33:58'),(3,1,2,3,23.00,1.00,24.00,22.00,2.00,1,5,5,'2022-09-01 15:32:45','2022-09-01 15:33:20'),(4,1,2,4,28.00,1.00,29.00,27.00,2.00,1,5,5,'2022-09-01 15:32:50','2022-09-01 15:33:27');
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
INSERT INTO `productions` VALUES (1,'2022-09-01',2,1,4,1,5,5,'2022-09-01 15:32:32','2022-09-01 15:32:32');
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `raw_materials`
--

LOCK TABLES `raw_materials` WRITE;
/*!40000 ALTER TABLE `raw_materials` DISABLE KEYS */;
INSERT INTO `raw_materials` VALUES (1,1,'CLS','Cloves Stemps','Produk 1, Produk 2,Produk 3',1,5,5,'2022-09-01 13:49:48','2022-09-01 13:53:02'),(2,2,'KAY','Kayu','Rosewood,Ash',1,5,5,'2022-09-01 13:53:40','2022-09-01 14:07:34');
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sack_weights`
--

LOCK TABLES `sack_weights` WRITE;
/*!40000 ALTER TABLE `sack_weights` DISABLE KEYS */;
INSERT INTO `sack_weights` VALUES (1,0.75,1,5,5,'2022-09-01 14:13:00','2022-09-01 14:16:03'),(2,0.50,1,5,5,'2022-09-01 14:13:06','2022-09-01 14:13:06'),(3,1.00,1,5,5,'2022-09-01 14:26:36','2022-09-01 14:26:36');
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
INSERT INTO `share_lines` VALUES (1,1,2,'A',1,'3,5',3,1,1,5,5,'2022-09-01 15:34:44','2022-09-01 15:34:44');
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
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sortings`
--

LOCK TABLES `sortings` WRITE;
/*!40000 ALTER TABLE `sortings` DISABLE KEYS */;
INSERT INTO `sortings` VALUES (42,1,2,1,1,'Rosewood',15.00,1.00,14.00,1.00,1,1,5,5,'2022-09-03 08:08:18','2022-09-03 08:29:40'),(43,1,2,1,1,'Ash',14.00,1.00,13.00,2.00,1,0,5,5,'2022-09-03 08:08:18','2022-09-03 08:53:10'),(44,1,2,1,2,'Rosewood',0.00,0.00,0.00,26.00,1,0,5,5,'2022-09-03 08:08:22','2022-09-03 08:08:58'),(45,1,2,1,2,'Ash',0.00,0.00,0.00,26.00,1,0,5,5,'2022-09-03 08:08:22','2022-09-03 08:08:58'),(46,1,2,1,3,'Rosewood',0.00,0.00,0.00,20.00,1,0,5,5,'2022-09-03 08:08:25','2022-09-03 08:09:00'),(47,1,2,1,3,'Ash',0.00,0.00,0.00,20.00,1,0,5,5,'2022-09-03 08:08:25','2022-09-03 08:09:00'),(48,1,2,1,4,'Rosewood',0.00,0.00,0.00,26.00,1,0,5,5,'2022-09-03 08:08:30','2022-09-03 08:09:04'),(49,1,2,1,4,'Ash',0.00,0.00,0.00,26.00,1,0,5,5,'2022-09-03 08:08:30','2022-09-03 08:09:04'),(50,1,2,1,1,'Rosewood',5.00,1.00,4.00,11.00,0,1,5,5,'2022-09-03 08:08:53','2022-09-03 08:41:50'),(51,1,2,1,1,'Ash',7.00,1.00,6.00,9.00,0,0,5,5,'2022-09-03 08:08:53','2022-09-03 08:53:10'),(52,1,2,1,2,'Rosewood',0.00,0.00,0.00,26.00,0,0,5,5,'2022-09-03 08:08:58','2022-09-03 08:08:58'),(53,1,2,1,2,'Ash',0.00,0.00,0.00,26.00,0,0,5,5,'2022-09-03 08:08:58','2022-09-03 08:08:58'),(54,1,2,1,3,'Rosewood',0.00,0.00,0.00,20.00,0,0,5,5,'2022-09-03 08:09:00','2022-09-03 08:09:00'),(55,1,2,1,3,'Ash',0.00,0.00,0.00,20.00,0,0,5,5,'2022-09-03 08:09:00','2022-09-03 08:09:00'),(56,1,2,1,4,'Rosewood',0.00,0.00,0.00,26.00,0,0,5,5,'2022-09-03 08:09:04','2022-09-03 08:09:04'),(57,1,2,1,4,'Ash',0.00,0.00,0.00,26.00,0,0,5,5,'2022-09-03 08:09:04','2022-09-03 08:09:04');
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `suppliers`
--

LOCK TABLES `suppliers` WRITE;
/*!40000 ALTER TABLE `suppliers` DISABLE KEYS */;
INSERT INTO `suppliers` VALUES (1,'Kadek','KDK',1,1,5,5,'2022-09-01 14:12:15','2022-09-01 14:12:47'),(2,'Hendra','HDR',2,1,5,5,'2022-09-01 14:12:25','2022-09-01 14:12:25'),(3,'Elfath','EFT',3,1,5,5,'2022-09-01 15:30:41','2022-09-01 15:30:41');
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
  `berat_netto_sorting` double(10,2) NOT NULL,
  `berat_bruto_ultraviolet` double(10,2) NOT NULL,
  `berat_keranjang_ultraviolet` double(10,2) NOT NULL,
  `berat_netto_ultraviolet` double(10,2) NOT NULL,
  `susut_ultraviolet` double(10,2) NOT NULL,
  `status_sorting` int(11) NOT NULL,
  `status_final` int(11) DEFAULT NULL,
  `label_ultraviolet` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_ultraviolet_barcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ultraviolets`
--

LOCK TABLES `ultraviolets` WRITE;
/*!40000 ALTER TABLE `ultraviolets` DISABLE KEYS */;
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
INSERT INTO `users` VALUES (1,'Administrator',NULL,NULL,NULL,1,'SA','administrator@gmail.com',NULL,'$2y$10$2xcoHuB15rr8USb.H7i6T.X7lH.PZtxjcBK9.CEq/Z9a6xO1UXrBq',NULL,NULL,NULL,1,1,NULL,'2022-09-01 13:10:33','2022-09-01 13:10:33'),(2,'Developer',NULL,NULL,NULL,1,'SA','developer@gmail.com',NULL,'$2y$10$F4994AqACUV7c2/WumSf..2RO.7o7R4lzNLSW72X72WFCTdDxaPTu',NULL,NULL,NULL,2,2,NULL,'2022-09-01 13:10:33','2022-09-01 13:10:33'),(3,'Programmer',NULL,NULL,NULL,1,'SA','programmer@gmail.com',NULL,'$2y$10$HXOgYv1WczC9ouHawMDWMu7SnfmJ3DaACV.pzjNOuV4lXuPAfTMAi',NULL,NULL,NULL,3,3,NULL,'2022-09-01 13:10:33','2022-09-01 13:10:33'),(4,'User',NULL,NULL,NULL,0,'FIN','user@gmail.com',NULL,'$2y$10$z5A9hvgMx8UrHiGkHMHQCed2SKli9AAuXyEmEasgEPVqT8Fyhg9Oq',NULL,NULL,NULL,4,4,NULL,'2022-09-01 13:10:33','2022-09-01 13:10:33'),(5,'Akbar Bintang Mahendra',NULL,NULL,NULL,1,'SA','akbarbintangmahendra@gmail.com',NULL,'$2y$10$gryx1C9N6hdMU81gihi49uQf9zyd69x4Dp.YjBKSIMkG23gnc6nCO',NULL,NULL,NULL,5,5,'K7NXtnvLbRLeTRkT1net0MvuoTCdPxDR25P1vtx5BDC5thkxog582CxceiKg','2022-09-01 13:10:33','2022-09-01 13:10:33'),(6,'Contoh',NULL,NULL,NULL,0,'SUP','contoh@gmail.com',NULL,'$2y$10$DUk8Wk1DntCbBbNlSxcQ7egwIv6xbfDbIb7KwBhKa/XxrHQhp4uQC',NULL,NULL,NULL,5,5,NULL,'2022-09-01 14:43:51','2022-09-01 14:43:51'),(7,'Contoh 2','0432034920394',NULL,NULL,0,'FIN','contoh2@gmail.com',NULL,'$2y$10$GdM.F2Ij5H0y1Nv6fZ3Fse38gD0wkxWtHcV.32z6WXX5cly3unFLy',NULL,NULL,NULL,5,5,NULL,'2022-09-01 14:44:19','2022-09-01 14:44:19'),(8,'Kadek','234234234234',NULL,NULL,0,'SUP','kadek@gmail.com',NULL,'$2y$10$IJtw4ntUyCvK.zYKXvwzf.uaHtOnNYM9BMq29/jftQobpPAgLhAR.',NULL,NULL,NULL,5,5,NULL,'2022-09-01 14:45:47','2022-09-01 14:45:47');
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

-- Dump completed on 2022-09-04  0:36:34
