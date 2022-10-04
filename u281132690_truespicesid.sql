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
INSERT INTO `crackings` VALUES (1,5,1,1,0.00,0.00,97.00,1.00,96.00,95.00,0.00,1.00,'0','0',1,6,5,'2022-09-29 10:41:23','2022-10-04 15:32:37'),(2,5,1,2,0.00,0.00,97.00,1.00,96.00,95.00,0.00,1.00,'0','0',1,6,6,'2022-09-29 10:41:33','2022-09-29 11:01:56'),(3,5,1,3,0.00,0.00,97.00,1.00,96.00,95.00,0.00,1.00,'0','0',1,6,6,'2022-09-29 10:41:40','2022-09-29 11:03:18'),(4,7,2,1,0.00,0.00,20.00,1.00,19.00,18.00,0.00,1.00,'0','0',0,6,6,'2022-09-29 10:48:31','2022-09-29 10:48:42'),(5,7,2,2,0.00,0.00,20.00,1.00,19.00,18.00,0.00,1.00,'0','0',0,6,6,'2022-09-29 10:48:34','2022-09-29 10:48:53');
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
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cuttings`
--

LOCK TABLES `cuttings` WRITE;
/*!40000 ALTER TABLE `cuttings` DISABLE KEYS */;
INSERT INTO `cuttings` VALUES (29,5,1,1,1,2,'Cloves Kulit',15.00,1.00,14.00,1.00,0,1,NULL,NULL,99,5,5,'2022-10-04 12:23:09','2022-10-04 14:12:12'),(30,5,1,1,2,2,'Cloves Kulit',15.00,1.00,14.00,1.00,0,1,NULL,NULL,99,5,5,'2022-10-04 12:23:09','2022-10-04 14:13:20'),(31,5,1,1,3,2,'Cloves Kulit',15.00,1.00,14.00,1.00,0,1,NULL,NULL,1,5,5,'2022-10-04 12:23:09','2022-10-04 12:28:49'),(32,5,1,1,1,4,'BWP',5.00,1.00,4.00,1.00,0,0,NULL,NULL,99,5,5,'2022-10-04 12:23:20','2022-10-04 14:12:12'),(33,5,1,1,2,4,'BWP',4.00,1.00,3.00,1.00,0,0,NULL,NULL,99,5,5,'2022-10-04 12:23:20','2022-10-04 14:13:20'),(34,5,1,1,3,4,'BWP',5.00,1.00,4.00,1.00,0,0,NULL,NULL,1,5,5,'2022-10-04 12:23:20','2022-10-04 12:29:14'),(42,5,1,1,1,3,'Cloves Ab',15.00,1.00,14.00,1.00,0,1,NULL,NULL,1,5,5,'2022-10-04 12:28:10','2022-10-04 13:13:42'),(43,5,1,1,2,3,'Cloves Ab',15.00,1.00,14.00,1.00,0,1,NULL,NULL,1,5,5,'2022-10-04 12:28:10','2022-10-04 13:13:42'),(44,5,1,1,3,3,'Cloves Ab',15.00,1.00,14.00,1.00,0,1,NULL,NULL,1,5,5,'2022-10-04 12:28:10','2022-10-04 13:13:42'),(47,5,1,1,1,2,'Baku Baru',20.00,1.00,18.00,2.00,0,1,'Cloves Kulit','BWP',4,5,5,'2022-10-04 14:12:12','2022-10-04 14:12:12'),(48,5,1,1,2,2,'BAKU2',19.00,1.00,17.00,2.00,0,1,'Cloves Kulit','BWP',4,5,5,'2022-10-04 14:13:20','2022-10-04 14:13:20');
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
) ENGINE=InnoDB AUTO_INCREMENT=658 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `histories`
--

LOCK TABLES `histories` WRITE;
/*!40000 ALTER TABLE `histories` DISABLE KEYS */;
INSERT INTO `histories` VALUES (1,'Register','Pendaftaran Akun berhasil','success','user-add',1,1,1,'2022-09-28 07:03:58','2022-09-28 07:03:58'),(2,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,1,1,'2022-09-28 07:03:58','2022-09-28 07:03:58'),(3,'Register','Pendaftaran Akun berhasil','success','user-add',1,2,2,'2022-09-28 07:03:58','2022-09-28 07:03:58'),(4,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,2,2,'2022-09-28 07:03:58','2022-09-28 07:03:58'),(5,'Register','Pendaftaran Akun berhasil','success','user-add',1,3,3,'2022-09-28 07:03:58','2022-09-28 07:03:58'),(6,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,3,3,'2022-09-28 07:03:58','2022-09-28 07:03:58'),(7,'Register','Pendaftaran Akun berhasil','success','user-add',1,4,4,'2022-09-28 07:03:58','2022-09-28 07:03:58'),(8,'Unconfirm User','Akun Anda belum diverifikasi','danger','user-remove',1,4,4,'2022-09-28 07:03:58','2022-09-28 07:03:58'),(9,'Register','Pendaftaran Akun berhasil','success','user-add',1,5,5,'2022-09-28 07:03:58','2022-09-28 07:03:58'),(10,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,5,5,'2022-09-28 07:03:58','2022-09-28 07:03:58'),(11,'Logout','Logout berhasil','success','user-remove',1,1,1,'2022-09-29 10:19:28','2022-09-29 10:19:28'),(12,'Register','Pendaftaran Akun berhasil','success','user-add',1,6,6,'2022-09-29 10:21:47','2022-09-29 10:21:47'),(13,'Login','Login berhasil','success','user-check',1,1,1,'2022-09-29 10:21:57','2022-09-29 10:21:57'),(14,'Confirm User','Konfirmasi User robert@gmail.com','success','user-check',1,1,1,'2022-09-29 10:22:03','2022-09-29 10:22:03'),(15,'Confirm User','Akun Anda Terkonfirmasi','success','user-check',1,6,6,'2022-09-29 10:22:03','2022-09-29 10:22:03'),(16,'Logout','Logout berhasil','success','user-remove',1,1,1,'2022-09-29 10:22:06','2022-09-29 10:22:06'),(17,'Login','Login berhasil','success','user-check',1,6,6,'2022-09-29 10:22:16','2022-09-29 10:22:16'),(18,'Add Raw Materials','Tambah Bahan Baku: BNG - Benang','success','plus',1,6,6,'2022-09-29 10:22:34','2022-09-29 10:22:34'),(19,'Edit Raw Material','Edit Bahan Baku: BNG - Benang Merah','success','edit',1,6,6,'2022-09-29 10:22:45','2022-09-29 10:22:45'),(20,'Deactivate Raw Material','Nonaktif Bahan Baku: BNG - Benang Merah','danger','trash',1,6,6,'2022-09-29 10:22:49','2022-09-29 10:22:49'),(21,'Add Raw Materials','Tambah Bahan Baku: BNG - Benang Putih','success','plus',1,6,6,'2022-09-29 10:23:03','2022-09-29 10:23:03'),(22,'Deactivate Raw Material','Nonaktif Bahan Baku: BNG - Benang Putih','danger','trash',1,6,6,'2022-09-29 10:23:09','2022-09-29 10:23:09'),(23,'Add Raw Materials','Tambah Bahan Baku: BNG - Benang Putih','success','plus',1,6,6,'2022-09-29 10:23:18','2022-09-29 10:23:18'),(24,'Deactivate Raw Material','Nonaktif Bahan Baku: BNG - Benang Putih','danger','trash',1,6,6,'2022-09-29 10:23:21','2022-09-29 10:23:21'),(25,'Add Raw Materials','Tambah Bahan Baku: KAY - Kayu','success','plus',1,6,6,'2022-09-29 10:23:53','2022-09-29 10:23:53'),(26,'Add Sack Weight','Tambah Berat Sak - 2 Kg','success','plus',1,6,6,'2022-09-29 10:23:57','2022-09-29 10:23:57'),(27,'Edit Sack Weight','Edit Berat Sak - 3 Kg','success','edit',1,6,6,'2022-09-29 10:24:00','2022-09-29 10:24:00'),(28,'Delete Sack Weight','Hapus Berat Sak - 3 Kg','danger','trash',1,6,6,'2022-09-29 10:24:02','2022-09-29 10:24:02'),(29,'Add Sack Weight','Tambah Berat Sak - 3 Kg','success','plus',1,6,6,'2022-09-29 10:24:05','2022-09-29 10:24:05'),(30,'Delete Sack Weight','Hapus Berat Sak - 3 Kg','danger','trash',1,6,6,'2022-09-29 10:24:07','2022-09-29 10:24:07'),(31,'Add Sack Weight','Tambah Berat Sak - 1 Kg','success','plus',1,6,6,'2022-09-29 10:24:10','2022-09-29 10:24:10'),(32,'Add Pallet Production','Tambah Pallet pada P/1','success','plus',1,6,6,'2022-09-29 10:24:16','2022-09-29 10:24:16'),(33,'Add Pallet Production','Tambah Pallet pada P/2','success','plus',1,6,6,'2022-09-29 10:24:20','2022-09-29 10:24:20'),(34,'Add Shift','Tambah Shift 1, dengan Jam Kerja: 06:00 - 10:00','success','plus',1,6,6,'2022-09-29 10:24:34','2022-09-29 10:24:34'),(35,'Add Shift','Tambah Shift 2, dengan Jam Kerja: 12:00 - 15:00','success','plus',1,6,6,'2022-09-29 10:24:40','2022-09-29 10:24:40'),(36,'Delete Shift','Hapus Shift 1, dengan Jam Kerja:  - ','danger','trash',1,6,6,'2022-09-29 10:24:44','2022-09-29 10:24:44'),(37,'Delete Shift','Hapus Shift 2, dengan Jam Kerja:  - ','danger','trash',1,6,6,'2022-09-29 10:24:50','2022-09-29 10:24:50'),(38,'Add Shift','Tambah Shift 1, dengan Jam Kerja: 08:00 - 10:00','success','plus',1,6,6,'2022-09-29 10:24:59','2022-09-29 10:24:59'),(39,'Add Shift','Tambah Shift 2, dengan Jam Kerja: 11:00 - 13:00','success','plus',1,6,6,'2022-09-29 10:25:08','2022-09-29 10:25:08'),(40,'Add Lines','Tambah Line A','success','plus',1,6,6,'2022-09-29 10:25:13','2022-09-29 10:25:13'),(41,'Add Lines','Tambah Line B','success','plus',1,6,6,'2022-09-29 10:25:15','2022-09-29 10:25:15'),(42,'Add Supplier','Tambah Supplier: HMZ - Hamzah','success','plus',1,6,6,'2022-09-29 10:25:24','2022-09-29 10:25:24'),(43,'Delete Supplier','Hapus Supplier: HMZ - Hamzah','danger','trash',1,6,6,'2022-09-29 10:25:26','2022-09-29 10:25:26'),(44,'Add Supplier','Tambah Supplier: HMZ - Hamzah','success','plus',1,6,6,'2022-09-29 10:25:31','2022-09-29 10:25:31'),(45,'Edit Supplier','Edit Supplier: EFT - Elfath','success','edit',1,6,6,'2022-09-29 10:25:41','2022-09-29 10:25:41'),(46,'Add Label','Tambah Label Berhasil - X.KAY.EFT.1','success','plus',1,6,6,'2022-09-29 10:25:50','2022-09-29 10:25:50'),(47,'Add Sack Weight','Tambah Berat Sak - 2 Kg','success','plus',1,6,6,'2022-09-29 10:26:44','2022-09-29 10:26:44'),(48,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/1','success','plus',1,6,6,'2022-09-29 10:26:50','2022-09-29 10:26:50'),(49,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/1','warning','edit',1,6,6,'2022-09-29 10:26:54','2022-09-29 10:26:54'),(50,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/1','info','printer-fill',1,6,6,'2022-09-29 10:26:54','2022-09-29 10:26:54'),(51,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/2','success','plus',1,6,6,'2022-09-29 10:27:03','2022-09-29 10:27:03'),(52,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/2','warning','edit',1,6,6,'2022-09-29 10:27:06','2022-09-29 10:27:06'),(53,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/2','info','printer-fill',1,6,6,'2022-09-29 10:27:06','2022-09-29 10:27:06'),(54,'Delete Detail Label','Delete Detail Label - X.KAY.EFT.1','danger','trash',1,6,6,'2022-09-29 10:27:35','2022-09-29 10:27:35'),(55,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/1','success','plus',1,6,6,'2022-09-29 10:34:37','2022-09-29 10:34:37'),(56,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/1','warning','edit',1,6,6,'2022-09-29 10:34:41','2022-09-29 10:34:41'),(57,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/1','info','printer-fill',1,6,6,'2022-09-29 10:34:41','2022-09-29 10:34:41'),(58,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/2','success','plus',1,6,6,'2022-09-29 10:34:43','2022-09-29 10:34:43'),(59,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/2','warning','edit',1,6,6,'2022-09-29 10:34:46','2022-09-29 10:34:46'),(60,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/2','info','printer-fill',1,6,6,'2022-09-29 10:34:46','2022-09-29 10:34:46'),(61,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/3','success','plus',1,6,6,'2022-09-29 10:34:48','2022-09-29 10:34:48'),(62,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/3','warning','edit',1,6,6,'2022-09-29 10:34:51','2022-09-29 10:34:51'),(63,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/3','info','printer-fill',1,6,6,'2022-09-29 10:34:51','2022-09-29 10:34:51'),(64,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/4','success','plus',1,6,6,'2022-09-29 10:34:53','2022-09-29 10:34:53'),(65,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/4','warning','edit',1,6,6,'2022-09-29 10:34:56','2022-09-29 10:34:56'),(66,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/4','info','printer-fill',1,6,6,'2022-09-29 10:34:56','2022-09-29 10:34:56'),(67,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/5','success','plus',1,6,6,'2022-09-29 10:34:58','2022-09-29 10:34:58'),(68,'Update Detail Label','Update Detail Label - X.KAY.EFT.1/5','warning','edit',1,6,6,'2022-09-29 10:35:01','2022-09-29 10:35:01'),(69,'Print Detail Label','Print Detail Label - X.KAY.EFT.1/5','info','printer-fill',1,6,6,'2022-09-29 10:35:01','2022-09-29 10:35:01'),(70,'Add Transfer Production','Tambah Transfer Produksi. X.KAY.EFT.1 - 2022-09-29','success','plus',1,6,6,'2022-09-29 10:35:54','2022-09-29 10:35:54'),(71,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-09-29','danger','trash',1,6,6,'2022-09-29 10:36:09','2022-09-29 10:36:09'),(72,'Add Transfer Production','Tambah Transfer Produksi. X.KAY.EFT.1 - 2022-09-29','success','plus',1,6,6,'2022-09-29 10:36:19','2022-09-29 10:36:19'),(73,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-09-29','danger','trash',1,6,6,'2022-09-29 10:37:56','2022-09-29 10:37:56'),(74,'Add Transfer Production','Tambah Transfer Produksi. X.KAY.EFT.1 - 2022-09-29','success','plus',1,5,5,'2022-09-29 10:39:11','2022-09-29 10:39:11'),(75,'Add Transfer Production','Tambah Transfer Produksi. X.KAY.EFT.1 - 2022-09-29','success','plus',1,5,5,'2022-09-29 10:39:11','2022-09-29 10:39:11'),(76,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-09-29','danger','trash',1,5,5,'2022-09-29 10:39:15','2022-09-29 10:39:15'),(77,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-09-29','danger','trash',1,5,5,'2022-09-29 10:39:33','2022-09-29 10:39:33'),(78,'Add Transfer Production','Tambah Transfer Produksi. X.KAY.EFT.1 - 2022-09-29','success','plus',1,6,6,'2022-09-29 10:40:21','2022-09-29 10:40:21'),(79,'Add Transfer Production','Tambah Transfer Produksi - X.KAY.EFT.1 - 1','success','plus',1,6,6,'2022-09-29 10:40:36','2022-09-29 10:40:36'),(80,'Update Label Detail','Update Label Detail - X.KAY.EFT.1 - 1','warning','edit',1,6,6,'2022-09-29 10:40:36','2022-09-29 10:40:36'),(81,'Add Transfer Production','Tambah Transfer Produksi - X.KAY.EFT.1 - 2','success','plus',1,6,6,'2022-09-29 10:40:39','2022-09-29 10:40:39'),(82,'Update Label Detail','Update Label Detail - X.KAY.EFT.1 - 2','warning','edit',1,6,6,'2022-09-29 10:40:39','2022-09-29 10:40:39'),(83,'Add Demand','Tambah Permintaan 1 karung pada X.KAY.EFT.1','success','plus',1,6,6,'2022-09-29 10:40:51','2022-09-29 10:40:51'),(84,'Add Transfer Production','Tambah Transfer Produksi - X.KAY.EFT.1 - 3','success','plus',1,6,6,'2022-09-29 10:40:56','2022-09-29 10:40:56'),(85,'Update Label Detail','Update Label Detail - X.KAY.EFT.1 - 3','warning','edit',1,6,6,'2022-09-29 10:40:56','2022-09-29 10:40:56'),(86,'Delete Transfer Production','Hapus Transfer Produksi - X.KAY.EFT.1 - 3','danger','trash',1,6,6,'2022-09-29 10:40:59','2022-09-29 10:40:59'),(87,'Update Label Detail','Update Label Detail - X.KAY.EFT.1','warning','edit',1,6,6,'2022-09-29 10:40:59','2022-09-29 10:40:59'),(88,'Add Transfer Production','Tambah Transfer Produksi - X.KAY.EFT.1 - 3','success','plus',1,6,6,'2022-09-29 10:41:07','2022-09-29 10:41:07'),(89,'Update Label Detail','Update Label Detail - X.KAY.EFT.1 - 3','warning','edit',1,6,6,'2022-09-29 10:41:07','2022-09-29 10:41:07'),(90,'Update Transfer Production','Update Transfer Produksi - X.KAY.EFT.1 - 1','warning','edit',1,6,6,'2022-09-29 10:41:23','2022-09-29 10:41:23'),(91,'Save Cracking','Simpan Cracking - X.KAY.EFT.1 - 1','success','plus',1,6,6,'2022-09-29 10:41:23','2022-09-29 10:41:23'),(92,'Update Transfer Production','Update Transfer Produksi - X.KAY.EFT.1 - 2','warning','edit',1,6,6,'2022-09-29 10:41:33','2022-09-29 10:41:33'),(93,'Save Cracking','Simpan Cracking - X.KAY.EFT.1 - 2','success','plus',1,6,6,'2022-09-29 10:41:33','2022-09-29 10:41:33'),(94,'Update Transfer Production','Update Transfer Produksi - X.KAY.EFT.1 - 3','warning','edit',1,6,6,'2022-09-29 10:41:40','2022-09-29 10:41:40'),(95,'Save Cracking','Simpan Cracking - X.KAY.EFT.1 - 3','success','plus',1,6,6,'2022-09-29 10:41:40','2022-09-29 10:41:40'),(96,'Add Transfer Production','Tambah Transfer Produksi. X.KAY.EFT.1 - 2022-09-29','success','plus',1,6,6,'2022-09-29 10:41:49','2022-09-29 10:41:49'),(97,'Add Transfer Production','Tambah Transfer Produksi - X.KAY.EFT.1 - 4','success','plus',1,6,6,'2022-09-29 10:42:02','2022-09-29 10:42:02'),(98,'Update Label Detail','Update Label Detail - X.KAY.EFT.1 - 4','warning','edit',1,6,6,'2022-09-29 10:42:02','2022-09-29 10:42:02'),(99,'Delete Transfer Production','Hapus Transfer Produksi - X.KAY.EFT.1 - 4','danger','trash',1,6,6,'2022-09-29 10:43:07','2022-09-29 10:43:07'),(100,'Update Label Detail','Update Label Detail - X.KAY.EFT.1','warning','edit',1,6,6,'2022-09-29 10:43:07','2022-09-29 10:43:07'),(101,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-09-29','danger','trash',1,6,6,'2022-09-29 10:43:13','2022-09-29 10:43:13'),(102,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 1','warning','edit',1,6,6,'2022-09-29 10:43:25','2022-09-29 10:43:25'),(103,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 2','warning','edit',1,6,6,'2022-09-29 10:43:29','2022-09-29 10:43:29'),(104,'Save Cracking','Simpan Cracking Berhasil - X.KAY.EFT.1 - 3','warning','edit',1,6,6,'2022-09-29 10:43:39','2022-09-29 10:43:39'),(105,'Add Raw Materials','Tambah Bahan Baku: OLV - Olive','success','plus',1,6,6,'2022-09-29 10:47:19','2022-09-29 10:47:19'),(106,'Add Supplier','Tambah Supplier: RZA - Reza','success','plus',1,6,6,'2022-09-29 10:47:33','2022-09-29 10:47:33'),(107,'Add Label','Tambah Label Berhasil - X.OLV.RZA.1','success','plus',1,6,6,'2022-09-29 10:47:45','2022-09-29 10:47:45'),(108,'Add Detail Label','Tambah Detail Label - X.OLV.RZA.1/1','success','plus',1,6,6,'2022-09-29 10:47:51','2022-09-29 10:47:51'),(109,'Update Detail Label','Update Detail Label - X.OLV.RZA.1/1','warning','edit',1,6,6,'2022-09-29 10:47:53','2022-09-29 10:47:53'),(110,'Print Detail Label','Print Detail Label - X.OLV.RZA.1/1','info','printer-fill',1,6,6,'2022-09-29 10:47:54','2022-09-29 10:47:54'),(111,'Add Detail Label','Tambah Detail Label - X.OLV.RZA.1/2','success','plus',1,6,6,'2022-09-29 10:47:56','2022-09-29 10:47:56'),(112,'Update Detail Label','Update Detail Label - X.OLV.RZA.1/2','warning','edit',1,6,6,'2022-09-29 10:47:57','2022-09-29 10:47:57'),(113,'Print Detail Label','Print Detail Label - X.OLV.RZA.1/2','info','printer-fill',1,6,6,'2022-09-29 10:47:58','2022-09-29 10:47:58'),(114,'Add Transfer Production','Tambah Transfer Produksi. X.OLV.RZA.1 - 2022-09-29','success','plus',1,6,6,'2022-09-29 10:48:05','2022-09-29 10:48:05'),(115,'Add Transfer Production','Tambah Transfer Produksi - X.OLV.RZA.1 - 1','success','plus',1,6,6,'2022-09-29 10:48:23','2022-09-29 10:48:23'),(116,'Update Label Detail','Update Label Detail - X.OLV.RZA.1 - 1','warning','edit',1,6,6,'2022-09-29 10:48:23','2022-09-29 10:48:23'),(117,'Add Transfer Production','Tambah Transfer Produksi - X.OLV.RZA.1 - 2','success','plus',1,6,6,'2022-09-29 10:48:26','2022-09-29 10:48:26'),(118,'Update Label Detail','Update Label Detail - X.OLV.RZA.1 - 2','warning','edit',1,6,6,'2022-09-29 10:48:26','2022-09-29 10:48:26'),(119,'Update Transfer Production','Update Transfer Produksi - X.OLV.RZA.1 - 1','warning','edit',1,6,6,'2022-09-29 10:48:31','2022-09-29 10:48:31'),(120,'Save Cracking','Simpan Cracking - X.OLV.RZA.1 - 1','success','plus',1,6,6,'2022-09-29 10:48:31','2022-09-29 10:48:31'),(121,'Update Transfer Production','Update Transfer Produksi - X.OLV.RZA.1 - 2','warning','edit',1,6,6,'2022-09-29 10:48:34','2022-09-29 10:48:34'),(122,'Save Cracking','Simpan Cracking - X.OLV.RZA.1 - 2','success','plus',1,6,6,'2022-09-29 10:48:34','2022-09-29 10:48:34'),(123,'Save Cracking','Simpan Cracking Berhasil - X.OLV.RZA.1 - 1','warning','edit',1,6,6,'2022-09-29 10:48:42','2022-09-29 10:48:42'),(124,'Save Cracking','Simpan Cracking Berhasil - X.OLV.RZA.1 - 2','warning','edit',1,6,6,'2022-09-29 10:48:53','2022-09-29 10:48:53'),(125,'Add Share Line','Tambah Share Line - X.KAY.EFT.1','success','plus',1,6,6,'2022-09-29 10:50:51','2022-09-29 10:50:51'),(126,'Add Sorting Finish','Tambah By Product (Sortir) - X.KAY.EFT.1 - 1 - Cloves Ss','success','plus',1,6,6,'2022-09-29 10:51:10','2022-09-29 10:51:10'),(127,'Add Sorting Finish','Tambah By Product (Sortir) - X.KAY.EFT.1 - 1 - Cloves Kulit','success','plus',1,6,6,'2022-09-29 10:51:10','2022-09-29 10:51:10'),(128,'Add Sorting Finish','Tambah By Product (Sortir) - X.KAY.EFT.1 - 1 - Cloves Ab','success','plus',1,6,6,'2022-09-29 10:51:10','2022-09-29 10:51:10'),(129,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,6,6,'2022-09-29 10:51:10','2022-09-29 10:51:10'),(130,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 1 - Cloves Ss','warning','edit',1,6,6,'2022-09-29 10:51:16','2022-09-29 10:51:16'),(131,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,6,6,'2022-09-29 10:51:19','2022-09-29 10:51:19'),(132,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 1 - Cloves Ab','warning','edit',1,6,6,'2022-09-29 10:51:22','2022-09-29 10:51:22'),(133,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 1 - Kulit Tempel','success','plus',1,6,6,'2022-09-29 10:51:41','2022-09-29 10:51:41'),(134,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 1 - JAMUR','success','plus',1,6,6,'2022-09-29 10:51:41','2022-09-29 10:51:41'),(135,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 1 - DEBU','success','plus',1,6,6,'2022-09-29 10:51:41','2022-09-29 10:51:41'),(136,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 1 - BWP','success','plus',1,6,6,'2022-09-29 10:51:41','2022-09-29 10:51:41'),(137,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,6,6,'2022-09-29 10:51:41','2022-09-29 10:51:41'),(138,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Kulit Tempel','warning','edit',1,6,6,'2022-09-29 10:51:46','2022-09-29 10:51:46'),(139,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - JAMUR','warning','edit',1,6,6,'2022-09-29 10:51:48','2022-09-29 10:51:48'),(140,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - DEBU','warning','edit',1,6,6,'2022-09-29 10:51:50','2022-09-29 10:51:50'),(141,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - BWP','warning','edit',1,6,6,'2022-09-29 10:51:52','2022-09-29 10:51:52'),(142,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,6,6,'2022-09-29 10:52:04','2022-09-29 10:52:04'),(143,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,6,6,'2022-09-29 10:52:04','2022-09-29 10:52:04'),(144,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,6,6,'2022-09-29 10:52:09','2022-09-29 10:52:09'),(145,'Add Reprocess Reject','Tambah Reproses Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,6,6,'2022-09-29 10:52:18','2022-09-29 10:52:18'),(146,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,6,6,'2022-09-29 10:52:18','2022-09-29 10:52:18'),(147,'Save Reprocess Reject','Simpan Reproses Reject Berhasil - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,6,6,'2022-09-29 10:52:26','2022-09-29 10:52:26'),(148,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KAY.EFT.1 - 1 - Cloves Ss','success','plus',1,6,6,'2022-09-29 10:52:45','2022-09-29 10:52:45'),(149,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1','warning','edit',1,6,6,'2022-09-29 10:52:45','2022-09-29 10:52:45'),(150,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 1 - Cloves Ss','warning','edit',1,6,6,'2022-09-29 10:52:49','2022-09-29 10:52:49'),(151,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,6,6,'2022-09-29 10:53:05','2022-09-29 10:53:05'),(152,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,6,6,'2022-09-29 10:53:05','2022-09-29 10:53:05'),(153,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,6,6,'2022-09-29 10:53:11','2022-09-29 10:53:11'),(154,'Add Reprocess Reject','Tambah Reproses Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,6,6,'2022-09-29 10:53:52','2022-09-29 10:53:52'),(155,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,6,6,'2022-09-29 10:53:52','2022-09-29 10:53:52'),(156,'Save Reprocess Reject','Simpan Reproses Reject Berhasil - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,6,6,'2022-09-29 10:53:57','2022-09-29 10:53:57'),(157,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,6,6,'2022-09-29 10:54:02','2022-09-29 10:54:02'),(158,'Delete Reprocess','Delete Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','danger','trash',1,6,6,'2022-09-29 10:54:02','2022-09-29 10:54:02'),(159,'Add Sorting Finish','Tambah By Product (Sortir) - X.KAY.EFT.1 - 2 - Cloves Ss','success','plus',1,6,6,'2022-09-29 10:59:33','2022-09-29 10:59:33'),(160,'Add Sorting Finish','Tambah By Product (Sortir) - X.KAY.EFT.1 - 2 - Cloves Kulit','success','plus',1,6,6,'2022-09-29 10:59:33','2022-09-29 10:59:33'),(161,'Add Sorting Finish','Tambah By Product (Sortir) - X.KAY.EFT.1 - 2 - Cloves Ab','success','plus',1,6,6,'2022-09-29 10:59:33','2022-09-29 10:59:33'),(162,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 2','warning','edit',1,6,6,'2022-09-29 10:59:33','2022-09-29 10:59:33'),(163,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 2 - Cloves Ab','warning','edit',1,6,6,'2022-09-29 10:59:38','2022-09-29 10:59:38'),(164,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 2 - Cloves Ss','warning','edit',1,6,6,'2022-09-29 10:59:43','2022-09-29 10:59:43'),(165,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 2 - Cloves Kulit','warning','edit',1,6,6,'2022-09-29 10:59:46','2022-09-29 10:59:46'),(166,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 2 - Kulit Tempel','success','plus',1,6,6,'2022-09-29 11:00:06','2022-09-29 11:00:06'),(167,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 2 - JAMUR','success','plus',1,6,6,'2022-09-29 11:00:06','2022-09-29 11:00:06'),(168,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 2 - DEBU','success','plus',1,6,6,'2022-09-29 11:00:06','2022-09-29 11:00:06'),(169,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 2 - BWP','success','plus',1,6,6,'2022-09-29 11:00:06','2022-09-29 11:00:06'),(170,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 2','warning','edit',1,6,6,'2022-09-29 11:00:06','2022-09-29 11:00:06'),(171,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 2 - Kulit Tempel','warning','edit',1,6,6,'2022-09-29 11:00:12','2022-09-29 11:00:12'),(172,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 2 - JAMUR','warning','edit',1,6,6,'2022-09-29 11:00:14','2022-09-29 11:00:14'),(173,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 2 - DEBU','warning','edit',1,6,6,'2022-09-29 11:00:16','2022-09-29 11:00:16'),(174,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 2 - BWP','warning','edit',1,6,6,'2022-09-29 11:00:22','2022-09-29 11:00:22'),(175,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 2 - Pala Utuh','success','plus',1,6,6,'2022-09-29 11:00:29','2022-09-29 11:00:29'),(176,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 2','warning','edit',1,6,6,'2022-09-29 11:00:29','2022-09-29 11:00:29'),(177,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 2 - Pala Utuh','warning','edit',1,6,6,'2022-09-29 11:00:38','2022-09-29 11:00:38'),(178,'Add Reprocess Reject','Tambah Reproses Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,6,6,'2022-09-29 11:01:05','2022-09-29 11:01:05'),(179,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,6,6,'2022-09-29 11:01:05','2022-09-29 11:01:05'),(180,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,6,6,'2022-09-29 11:01:08','2022-09-29 11:01:08'),(181,'Delete Reprocess','Delete Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','danger','trash',1,6,6,'2022-09-29 11:01:08','2022-09-29 11:01:08'),(182,'Add Reprocess Reject','Tambah Reproses Reject - X.KAY.EFT.1 - 2 - Pala Utuh','success','plus',1,6,6,'2022-09-29 11:01:24','2022-09-29 11:01:24'),(183,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 2 - Pala Utuh','warning','edit',1,6,6,'2022-09-29 11:01:24','2022-09-29 11:01:24'),(184,'Save Reprocess Reject','Simpan Reproses Reject Berhasil - X.KAY.EFT.1 - 2 - Pala Utuh','warning','edit',1,6,6,'2022-09-29 11:01:29','2022-09-29 11:01:29'),(185,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KAY.EFT.1 - 2 - Cloves Ss','success','plus',1,6,6,'2022-09-29 11:01:41','2022-09-29 11:01:41'),(186,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 2','warning','edit',1,6,6,'2022-09-29 11:01:41','2022-09-29 11:01:41'),(187,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 2 - Cloves Ss','warning','edit',1,6,6,'2022-09-29 11:01:48','2022-09-29 11:01:48'),(188,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 2 - Pala Utuh','success','plus',1,6,6,'2022-09-29 11:01:56','2022-09-29 11:01:56'),(189,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 2','warning','edit',1,6,6,'2022-09-29 11:01:56','2022-09-29 11:01:56'),(190,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 2 - Pala Utuh','warning','edit',1,6,6,'2022-09-29 11:02:06','2022-09-29 11:02:06'),(191,'Add Reprocess Reject','Tambah Reproses Reject - X.KAY.EFT.1 - 2 - Pala Utuh','success','plus',1,6,6,'2022-09-29 11:02:17','2022-09-29 11:02:17'),(192,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 2 - Pala Utuh','warning','edit',1,6,6,'2022-09-29 11:02:17','2022-09-29 11:02:17'),(193,'Save Reprocess Reject','Simpan Reproses Reject Berhasil - X.KAY.EFT.1 - 2 - Pala Utuh','warning','edit',1,6,6,'2022-09-29 11:02:21','2022-09-29 11:02:21'),(194,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 2 - Pala Utuh','warning','edit',1,6,6,'2022-09-29 11:02:22','2022-09-29 11:02:22'),(195,'Delete Reprocess','Delete Reproses - X.KAY.EFT.1 - 2 - Pala Utuh','danger','trash',1,6,6,'2022-09-29 11:02:22','2022-09-29 11:02:22'),(196,'Add Sorting Finish','Tambah By Product (Sortir) - X.KAY.EFT.1 - 3 - Cloves Ss','success','plus',1,6,6,'2022-09-29 11:02:35','2022-09-29 11:02:35'),(197,'Add Sorting Finish','Tambah By Product (Sortir) - X.KAY.EFT.1 - 3 - Cloves Kulit','success','plus',1,6,6,'2022-09-29 11:02:35','2022-09-29 11:02:35'),(198,'Add Sorting Finish','Tambah By Product (Sortir) - X.KAY.EFT.1 - 3 - Cloves Ab','success','plus',1,6,6,'2022-09-29 11:02:35','2022-09-29 11:02:35'),(199,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 3','warning','edit',1,6,6,'2022-09-29 11:02:35','2022-09-29 11:02:35'),(200,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 3 - Cloves Kulit','warning','edit',1,6,6,'2022-09-29 11:02:42','2022-09-29 11:02:42'),(201,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 3 - Cloves Ab','warning','edit',1,6,6,'2022-09-29 11:02:45','2022-09-29 11:02:45'),(202,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 3 - Cloves Ss','warning','edit',1,6,6,'2022-09-29 11:02:48','2022-09-29 11:02:48'),(203,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 3 - Kulit Tempel','success','plus',1,6,6,'2022-09-29 11:02:59','2022-09-29 11:02:59'),(204,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 3 - JAMUR','success','plus',1,6,6,'2022-09-29 11:02:59','2022-09-29 11:02:59'),(205,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 3 - DEBU','success','plus',1,6,6,'2022-09-29 11:02:59','2022-09-29 11:02:59'),(206,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 3 - BWP','success','plus',1,6,6,'2022-09-29 11:02:59','2022-09-29 11:02:59'),(207,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 3','warning','edit',1,6,6,'2022-09-29 11:02:59','2022-09-29 11:02:59'),(208,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 3 - Kulit Tempel','warning','edit',1,6,6,'2022-09-29 11:03:05','2022-09-29 11:03:05'),(209,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 3 - BWP','warning','edit',1,6,6,'2022-09-29 11:03:07','2022-09-29 11:03:07'),(210,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 3 - JAMUR','warning','edit',1,6,6,'2022-09-29 11:03:09','2022-09-29 11:03:09'),(211,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 3 - DEBU','warning','edit',1,6,6,'2022-09-29 11:03:11','2022-09-29 11:03:11'),(212,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 3 - Pala Utuh','success','plus',1,6,6,'2022-09-29 11:03:18','2022-09-29 11:03:18'),(213,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 3','warning','edit',1,6,6,'2022-09-29 11:03:18','2022-09-29 11:03:18'),(214,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 3 - Pala Utuh','warning','edit',1,6,6,'2022-09-29 11:03:24','2022-09-29 11:03:24'),(215,'Add Reprocess Reject','Tambah Reproses Reject - X.KAY.EFT.1 - 3 - Pala Utuh','success','plus',1,6,6,'2022-09-29 11:03:40','2022-09-29 11:03:40'),(216,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 3 - Pala Utuh','warning','edit',1,6,6,'2022-09-29 11:03:40','2022-09-29 11:03:40'),(217,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 3 - Pala Utuh','warning','edit',1,6,6,'2022-09-29 11:03:47','2022-09-29 11:03:47'),(218,'Delete Reprocess','Delete Reproses - X.KAY.EFT.1 - 3 - Pala Utuh','danger','trash',1,6,6,'2022-09-29 11:03:47','2022-09-29 11:03:47'),(219,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Cloves Kulit','success','plus',1,6,6,'2022-09-29 11:05:27','2022-09-29 11:05:27'),(220,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 2 - Cloves Kulit','success','plus',1,6,6,'2022-09-29 11:05:27','2022-09-29 11:05:27'),(221,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 3 - Cloves Kulit','success','plus',1,6,6,'2022-09-29 11:05:27','2022-09-29 11:05:27'),(222,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,6,6,'2022-09-29 11:05:27','2022-09-29 11:05:27'),(223,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 2 - Cloves Kulit','warning','edit',1,6,6,'2022-09-29 11:05:27','2022-09-29 11:05:27'),(224,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 3 - Cloves Kulit','warning','edit',1,6,6,'2022-09-29 11:05:27','2022-09-29 11:05:27'),(225,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,6,6,'2022-09-29 11:05:29','2022-09-29 11:05:29'),(226,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 1 - Cloves Kulit','danger','trash',1,6,6,'2022-09-29 11:05:29','2022-09-29 11:05:29'),(227,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 2 - Cloves Kulit','warning','edit',1,6,6,'2022-09-29 11:05:30','2022-09-29 11:05:30'),(228,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 2 - Cloves Kulit','danger','trash',1,6,6,'2022-09-29 11:05:30','2022-09-29 11:05:30'),(229,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 3 - Cloves Kulit','warning','edit',1,6,6,'2022-09-29 11:05:31','2022-09-29 11:05:31'),(230,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 3 - Cloves Kulit','danger','trash',1,6,6,'2022-09-29 11:05:31','2022-09-29 11:05:31'),(231,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Cloves Kulit','success','plus',1,6,6,'2022-09-29 11:05:37','2022-09-29 11:05:37'),(232,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 2 - Cloves Kulit','success','plus',1,6,6,'2022-09-29 11:05:37','2022-09-29 11:05:37'),(233,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 3 - Cloves Kulit','success','plus',1,6,6,'2022-09-29 11:05:37','2022-09-29 11:05:37'),(234,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,6,6,'2022-09-29 11:05:37','2022-09-29 11:05:37'),(235,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 2 - Cloves Kulit','warning','edit',1,6,6,'2022-09-29 11:05:37','2022-09-29 11:05:37'),(236,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 3 - Cloves Kulit','warning','edit',1,6,6,'2022-09-29 11:05:37','2022-09-29 11:05:37'),(237,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,6,6,'2022-09-29 11:05:44','2022-09-29 11:05:44'),(238,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 2 - Cloves Kulit','warning','edit',1,6,6,'2022-09-29 11:05:49','2022-09-29 11:05:49'),(239,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 3 - Cloves Kulit','warning','edit',1,6,6,'2022-09-29 11:05:53','2022-09-29 11:05:53'),(240,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 1 - BWP','success','plus',1,6,6,'2022-09-29 11:06:08','2022-09-29 11:06:08'),(241,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 2 - BWP','success','plus',1,6,6,'2022-09-29 11:06:08','2022-09-29 11:06:08'),(242,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 3 - BWP','success','plus',1,6,6,'2022-09-29 11:06:08','2022-09-29 11:06:08'),(243,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - BWP','warning','edit',1,6,6,'2022-09-29 11:06:08','2022-09-29 11:06:08'),(244,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 2 - BWP','warning','edit',1,6,6,'2022-09-29 11:06:08','2022-09-29 11:06:08'),(245,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 3 - BWP','warning','edit',1,6,6,'2022-09-29 11:06:08','2022-09-29 11:06:08'),(246,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KAY.EFT.1 - 1 - BWP','warning','edit',1,6,6,'2022-09-29 11:06:16','2022-09-29 11:06:16'),(247,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KAY.EFT.1 - 2 - BWP','warning','edit',1,6,6,'2022-09-29 11:06:18','2022-09-29 11:06:18'),(248,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KAY.EFT.1 - 3 - BWP','warning','edit',1,6,6,'2022-09-29 11:06:20','2022-09-29 11:06:20'),(249,'Logout','Logout berhasil','success','user-remove',1,6,6,'2022-09-29 11:10:33','2022-09-29 11:10:33'),(250,'Login','Login berhasil','success','user-check',1,5,5,'2022-09-30 07:11:08','2022-09-30 07:11:08'),(251,'Logout','Logout berhasil','success','user-remove',1,5,5,'2022-10-01 13:55:43','2022-10-01 13:55:43'),(252,'Login','Login berhasil','success','user-check',1,5,5,'2022-10-01 13:55:57','2022-10-01 13:55:57'),(253,'Add Transfer Production','Tambah Transfer Produksi. X.KAY.EFT.1 - 2022-10-02','success','plus',1,5,5,'2022-10-02 14:01:16','2022-10-02 14:01:16'),(254,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-10-02','danger','trash',1,5,5,'2022-10-02 14:03:28','2022-10-02 14:03:28'),(255,'Add Transfer Production','Tambah Transfer Produksi. X.OLV.RZA.1 - 2022-10-02','success','plus',1,5,5,'2022-10-02 14:03:35','2022-10-02 14:03:35'),(256,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Kulit - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-10-02 14:06:13','2022-10-02 14:06:13'),(257,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Cloves Kulit - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-10-02 14:06:13','2022-10-02 14:06:13'),(258,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Ab - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-10-02 14:06:22','2022-10-02 14:06:22'),(259,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Cloves Ab - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-10-02 14:06:22','2022-10-02 14:06:22'),(260,'Update Sorting','Update Sortir - X.KAY.EFT.1 - Cloves Ab','warning','edit',1,5,5,'2022-10-02 14:06:53','2022-10-02 14:06:53'),(261,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Cloves Ab','danger','trash',1,5,5,'2022-10-02 14:06:53','2022-10-02 14:06:53'),(262,'Update Cutting','Update Cutting - X.KAY.EFT.1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-02 14:06:55','2022-10-02 14:06:55'),(263,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Cloves Kulit','danger','trash',1,5,5,'2022-10-02 14:06:55','2022-10-02 14:06:55'),(264,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Kulit - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-10-02 14:07:07','2022-10-02 14:07:07'),(265,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Cloves Kulit - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-10-02 14:07:07','2022-10-02 14:07:07'),(266,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Ab - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-10-02 14:07:14','2022-10-02 14:07:14'),(267,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Cloves Ab - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-10-02 14:07:14','2022-10-02 14:07:14'),(268,'Update Sorting','Update Sortir - X.KAY.EFT.1 - Cloves Ab','warning','edit',1,5,5,'2022-10-02 14:08:16','2022-10-02 14:08:16'),(269,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Cloves Ab','danger','trash',1,5,5,'2022-10-02 14:08:16','2022-10-02 14:08:16'),(270,'Update Cutting','Update Cutting - X.KAY.EFT.1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-02 14:08:17','2022-10-02 14:08:17'),(271,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Cloves Kulit','danger','trash',1,5,5,'2022-10-02 14:08:17','2022-10-02 14:08:17'),(272,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Kulit - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-10-02 14:09:03','2022-10-02 14:09:03'),(273,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Cloves Kulit - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-10-02 14:09:03','2022-10-02 14:09:03'),(274,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Ab - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-10-02 14:12:15','2022-10-02 14:12:15'),(275,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Cloves Ab - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-10-02 14:12:15','2022-10-02 14:12:15'),(276,'Update Sorting','Update Sortir - X.KAY.EFT.1 - Cloves Ab','warning','edit',1,5,5,'2022-10-02 14:12:24','2022-10-02 14:12:24'),(277,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Cloves Ab','danger','trash',1,5,5,'2022-10-02 14:12:24','2022-10-02 14:12:24'),(278,'Update Cutting','Update Cutting - X.KAY.EFT.1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-02 14:12:27','2022-10-02 14:12:27'),(279,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Cloves Kulit','danger','trash',1,5,5,'2022-10-02 14:12:27','2022-10-02 14:12:27'),(280,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Kulit - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-10-02 14:13:04','2022-10-02 14:13:04'),(281,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Cloves Kulit - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-10-02 14:13:04','2022-10-02 14:13:04'),(282,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Ab - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-10-02 14:13:12','2022-10-02 14:13:12'),(283,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Cloves Ab - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-10-02 14:13:12','2022-10-02 14:13:12'),(284,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Ss - X.KAY.EFT.1 - 3','success','plus',1,5,5,'2022-10-02 14:13:30','2022-10-02 14:13:30'),(285,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Cloves Ss - X.KAY.EFT.1 - 3','success','plus',1,5,5,'2022-10-02 14:13:30','2022-10-02 14:13:30'),(286,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Cloves Kulit - Label: Z.JUCK.EFT.1/290922/Ai.3','info','printer-fill',1,5,5,'2022-10-02 14:28:20','2022-10-02 14:28:20'),(287,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Cloves Ab - Label: Z.JUCA.EFT.1/290922/Ai.3','info','printer-fill',1,5,5,'2022-10-02 14:28:20','2022-10-02 14:28:20'),(288,'Print UV Reject','Print UV Reject By Product, Product: Jamur UV Cloves Ss - Label: Z.JUCS.EFT.1/290922/Ai.3','info','printer-fill',1,5,5,'2022-10-02 14:28:20','2022-10-02 14:28:20'),(289,'Update Sorting','Update Sortir - X.KAY.EFT.1 - Cloves Ss','warning','edit',1,5,5,'2022-10-02 14:45:15','2022-10-02 14:45:15'),(290,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Cloves Ss','danger','trash',1,5,5,'2022-10-02 14:45:15','2022-10-02 14:45:15'),(291,'Update Sorting','Update Sortir - X.KAY.EFT.1 - Cloves Ab','warning','edit',1,5,5,'2022-10-02 14:45:16','2022-10-02 14:45:16'),(292,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Cloves Ab','danger','trash',1,5,5,'2022-10-02 14:45:16','2022-10-02 14:45:16'),(293,'Update Cutting','Update Cutting - X.KAY.EFT.1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-02 14:45:17','2022-10-02 14:45:17'),(294,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Cloves Kulit','danger','trash',1,5,5,'2022-10-02 14:45:17','2022-10-02 14:45:17'),(295,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Cloves Ss','warning','edit',1,5,5,'2022-10-02 14:45:46','2022-10-02 14:45:46'),(296,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 14:49:07','2022-10-02 14:49:07'),(297,'Delete Reprocess','Delete Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','danger','trash',1,5,5,'2022-10-02 14:49:07','2022-10-02 14:49:07'),(298,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 14:49:21','2022-10-02 14:49:21'),(299,'Add Reprocess Reject','Tambah Reproses Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 14:50:23','2022-10-02 14:50:23'),(300,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 14:50:23','2022-10-02 14:50:23'),(301,'Save Reprocess Reject','Simpan Reproses Reject Berhasil - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 14:50:42','2022-10-02 14:50:42'),(302,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KAY.EFT.1 - 1 - Cloves Ss','success','plus',1,5,5,'2022-10-02 14:51:27','2022-10-02 14:51:27'),(303,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-02 14:51:27','2022-10-02 14:51:27'),(304,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 1 - Cloves Ss','warning','edit',1,5,5,'2022-10-02 14:51:46','2022-10-02 14:51:46'),(305,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 14:51:56','2022-10-02 14:51:56'),(306,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-02 14:51:56','2022-10-02 14:51:56'),(307,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 14:59:05','2022-10-02 14:59:05'),(308,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 14:59:36','2022-10-02 14:59:36'),(309,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-02 14:59:36','2022-10-02 14:59:36'),(310,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 14:59:36','2022-10-02 14:59:36'),(311,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-02 14:59:36','2022-10-02 14:59:36'),(312,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 14:59:47','2022-10-02 14:59:47'),(313,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:00:14','2022-10-02 15:00:14'),(314,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:00:40','2022-10-02 15:00:40'),(315,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-02 15:00:40','2022-10-02 15:00:40'),(316,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:01:05','2022-10-02 15:01:05'),(317,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:01:23','2022-10-02 15:01:23'),(318,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-02 15:01:23','2022-10-02 15:01:23'),(319,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:02:38','2022-10-02 15:02:38'),(320,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:02:46','2022-10-02 15:02:46'),(321,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:03:32','2022-10-02 15:03:32'),(322,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-02 15:03:32','2022-10-02 15:03:32'),(323,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:03:32','2022-10-02 15:03:32'),(324,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-02 15:03:32','2022-10-02 15:03:32'),(325,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:03:52','2022-10-02 15:03:52'),(326,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:04:10','2022-10-02 15:04:10'),(327,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-02 15:04:10','2022-10-02 15:04:10'),(328,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:04:20','2022-10-02 15:04:20'),(329,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:04:31','2022-10-02 15:04:31'),(330,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-02 15:04:31','2022-10-02 15:04:31'),(331,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:05:18','2022-10-02 15:05:18'),(332,'Add Reprocess Reject','Tambah Reproses Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:05:36','2022-10-02 15:05:36'),(333,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:05:36','2022-10-02 15:05:36'),(334,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:06:00','2022-10-02 15:06:00'),(335,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:06:10','2022-10-02 15:06:10'),(336,'Delete Reprocess','Delete Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','danger','trash',1,5,5,'2022-10-02 15:06:10','2022-10-02 15:06:10'),(337,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:06:54','2022-10-02 15:06:54'),(338,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-02 15:06:54','2022-10-02 15:06:54'),(339,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:07:13','2022-10-02 15:07:13'),(340,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-02 15:07:13','2022-10-02 15:07:13'),(341,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:07:26','2022-10-02 15:07:26'),(342,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:07:31','2022-10-02 15:07:31'),(343,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:07:41','2022-10-02 15:07:41'),(344,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-02 15:07:41','2022-10-02 15:07:41'),(345,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:07:55','2022-10-02 15:07:55'),(346,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-02 15:07:55','2022-10-02 15:07:55'),(347,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:16:14','2022-10-02 15:16:14'),(348,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:16:16','2022-10-02 15:16:16'),(349,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Cloves Ss','warning','edit',1,5,5,'2022-10-02 15:16:23','2022-10-02 15:16:23'),(350,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:16:27','2022-10-02 15:16:27'),(351,'Delete Reprocess','Delete Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','danger','trash',1,5,5,'2022-10-02 15:16:27','2022-10-02 15:16:27'),(352,'Add Reprocess Reject','Tambah Reproses Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:18:28','2022-10-02 15:18:28'),(353,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:18:28','2022-10-02 15:18:28'),(354,'Save Reprocess Reject','Simpan Reproses Reject Berhasil - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:18:37','2022-10-02 15:18:37'),(355,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:18:48','2022-10-02 15:18:48'),(356,'Delete Reprocess','Delete Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','danger','trash',1,5,5,'2022-10-02 15:18:48','2022-10-02 15:18:48'),(357,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - ','warning','edit',1,5,5,'2022-10-02 15:18:48','2022-10-02 15:18:48'),(358,'Add Reprocess Reject','Tambah Reproses Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:21:29','2022-10-02 15:21:29'),(359,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:21:29','2022-10-02 15:21:29'),(360,'Save Reprocess Reject','Simpan Reproses Reject Berhasil - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:21:35','2022-10-02 15:21:35'),(361,'Delete Reprocess','Delete Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','danger','trash',1,5,5,'2022-10-02 15:21:41','2022-10-02 15:21:41'),(362,'Add Reprocess Reject','Tambah Reproses Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:22:27','2022-10-02 15:22:27'),(363,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:22:27','2022-10-02 15:22:27'),(364,'Save Reprocess Reject','Simpan Reproses Reject Berhasil - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:22:30','2022-10-02 15:22:30'),(365,'Delete Reprocess','Delete Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','danger','trash',1,5,5,'2022-10-02 15:22:35','2022-10-02 15:22:35'),(366,'Add Reprocess Reject','Tambah Reproses Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:22:57','2022-10-02 15:22:57'),(367,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:22:57','2022-10-02 15:22:57'),(368,'Delete Reprocess','Delete Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','danger','trash',1,5,5,'2022-10-02 15:23:02','2022-10-02 15:23:02'),(369,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - ','warning','edit',1,5,5,'2022-10-02 15:23:02','2022-10-02 15:23:02'),(370,'Add Reprocess Reject','Tambah Reproses Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:24:30','2022-10-02 15:24:30'),(371,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:24:30','2022-10-02 15:24:30'),(372,'Delete Reprocess','Delete Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','danger','trash',1,5,5,'2022-10-02 15:24:36','2022-10-02 15:24:36'),(373,'Add Reprocess Reject','Tambah Reproses Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:25:27','2022-10-02 15:25:27'),(374,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:25:27','2022-10-02 15:25:27'),(375,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:28:11','2022-10-02 15:28:11'),(376,'Delete Reprocess','Delete Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','danger','trash',1,5,5,'2022-10-02 15:28:11','2022-10-02 15:28:11'),(377,'Add Reprocess Reject','Tambah Reproses Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:28:35','2022-10-02 15:28:35'),(378,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:28:35','2022-10-02 15:28:35'),(379,'Save Reprocess Reject','Simpan Reproses Reject Berhasil - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:28:39','2022-10-02 15:28:39'),(380,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KAY.EFT.1 - 1 - Cloves Ss','success','plus',1,5,5,'2022-10-02 15:28:58','2022-10-02 15:28:58'),(381,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-02 15:28:58','2022-10-02 15:28:58'),(382,'Save Sorting Finish','Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 1 - Cloves Ss','warning','edit',1,5,5,'2022-10-02 15:29:08','2022-10-02 15:29:08'),(383,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:29:16','2022-10-02 15:29:16'),(384,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-02 15:29:16','2022-10-02 15:29:16'),(385,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:30:13','2022-10-02 15:30:13'),(386,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-02 15:30:13','2022-10-02 15:30:13'),(387,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:33:08','2022-10-02 15:33:08'),(388,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:33:10','2022-10-02 15:33:10'),(389,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:33:25','2022-10-02 15:33:25'),(390,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-02 15:33:25','2022-10-02 15:33:25'),(391,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:34:16','2022-10-02 15:34:16'),(392,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:36:27','2022-10-02 15:36:27'),(393,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-02 15:36:27','2022-10-02 15:36:27'),(394,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:36:41','2022-10-02 15:36:41'),(395,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:37:06','2022-10-02 15:37:06'),(396,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-02 15:37:06','2022-10-02 15:37:06'),(397,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:37:36','2022-10-02 15:37:36'),(398,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:37:44','2022-10-02 15:37:44'),(399,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-02 15:37:44','2022-10-02 15:37:44'),(400,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:38:57','2022-10-02 15:38:57'),(401,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:39:04','2022-10-02 15:39:04'),(402,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-02 15:39:04','2022-10-02 15:39:04'),(403,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:42:09','2022-10-02 15:42:09'),(404,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:42:19','2022-10-02 15:42:19'),(405,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-02 15:42:19','2022-10-02 15:42:19'),(406,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:42:39','2022-10-02 15:42:39'),(407,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:42:44','2022-10-02 15:42:44'),(408,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-02 15:42:44','2022-10-02 15:42:44'),(409,'Save Sorting Reject','Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:43:09','2022-10-02 15:43:09'),(410,'Add Reprocess Reject','Tambah Reproses Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:43:22','2022-10-02 15:43:22'),(411,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:43:22','2022-10-02 15:43:22'),(412,'Save Reprocess Reject','Simpan Reproses Reject Berhasil - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:43:26','2022-10-02 15:43:26'),(413,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:43:39','2022-10-02 15:43:39'),(414,'Delete Reprocess','Delete Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','danger','trash',1,5,5,'2022-10-02 15:43:39','2022-10-02 15:43:39'),(415,'Add Reprocess Reject','Tambah Reproses Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-02 15:43:50','2022-10-02 15:43:50'),(416,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:43:50','2022-10-02 15:43:50'),(417,'Save Reprocess Reject','Simpan Reproses Reject Berhasil - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-02 15:43:56','2022-10-02 15:43:56'),(418,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Kulit - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-10-03 05:06:49','2022-10-03 05:06:49'),(419,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Cloves Kulit - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-10-03 05:06:49','2022-10-03 05:06:49'),(420,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Ab - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-10-03 05:07:00','2022-10-03 05:07:00'),(421,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Cloves Ab - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-10-03 05:07:00','2022-10-03 05:07:00'),(422,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Ss - X.KAY.EFT.1 - 3','success','plus',1,5,5,'2022-10-03 05:07:09','2022-10-03 05:07:09'),(423,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Cloves Ss - X.KAY.EFT.1 - 3','success','plus',1,5,5,'2022-10-03 05:07:09','2022-10-03 05:07:09'),(424,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Ss - X.KAY.EFT.1 - 4','success','plus',1,5,5,'2022-10-04 04:25:37','2022-10-04 04:25:37'),(425,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Cloves Ss - X.KAY.EFT.1 - 4','success','plus',1,5,5,'2022-10-04 04:25:37','2022-10-04 04:25:37'),(426,'Update Sorting','Update Sortir - X.KAY.EFT.1 - Cloves Ss','warning','edit',1,5,5,'2022-10-04 04:28:44','2022-10-04 04:28:44'),(427,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Cloves Ss','danger','trash',1,5,5,'2022-10-04 04:28:44','2022-10-04 04:28:44'),(428,'Update Sorting','Update Sortir - X.KAY.EFT.1 - Cloves Ab','warning','edit',1,5,5,'2022-10-04 04:28:46','2022-10-04 04:28:46'),(429,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Cloves Ab','danger','trash',1,5,5,'2022-10-04 04:28:46','2022-10-04 04:28:46'),(430,'Update Cutting','Update Cutting - X.KAY.EFT.1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 04:28:47','2022-10-04 04:28:47'),(431,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Cloves Kulit','danger','trash',1,5,5,'2022-10-04 04:28:47','2022-10-04 04:28:47'),(432,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Kulit - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-10-04 04:29:10','2022-10-04 04:29:10'),(433,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Ab - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-10-04 04:29:26','2022-10-04 04:29:26'),(434,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Cloves Ab - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-10-04 04:29:26','2022-10-04 04:29:26'),(435,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Kulit - X.KAY.EFT.1 - 3','success','plus',1,5,5,'2022-10-04 04:30:16','2022-10-04 04:30:16'),(436,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Cloves Kulit - X.KAY.EFT.1 - 3','success','plus',1,5,5,'2022-10-04 04:30:16','2022-10-04 04:30:16'),(437,'Update Cutting','Update Cutting - X.KAY.EFT.1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 04:36:22','2022-10-04 04:36:22'),(438,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Cloves Kulit','danger','trash',1,5,5,'2022-10-04 04:36:22','2022-10-04 04:36:22'),(439,'Update Sorting','Update Sortir - X.KAY.EFT.1 - Cloves Ab','warning','edit',1,5,5,'2022-10-04 04:36:24','2022-10-04 04:36:24'),(440,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Cloves Ab','danger','trash',1,5,5,'2022-10-04 04:36:24','2022-10-04 04:36:24'),(441,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Kulit - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-10-04 05:08:07','2022-10-04 05:08:07'),(442,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Cloves Kulit - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-10-04 05:08:07','2022-10-04 05:08:07'),(443,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Ab - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-10-04 05:08:27','2022-10-04 05:08:27'),(444,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Ab - X.KAY.EFT.1 - 3','success','plus',1,5,5,'2022-10-04 05:21:42','2022-10-04 05:21:42'),(445,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Cloves Ab - X.KAY.EFT.1 - 3','success','plus',1,5,5,'2022-10-04 05:21:42','2022-10-04 05:21:42'),(446,'Update Sorting','Update Sortir - X.KAY.EFT.1 - Cloves Ab','warning','edit',1,5,5,'2022-10-04 05:22:22','2022-10-04 05:22:22'),(447,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Cloves Ab','danger','trash',1,5,5,'2022-10-04 05:22:22','2022-10-04 05:22:22'),(448,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Ab - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-10-04 05:23:30','2022-10-04 05:23:30'),(449,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Cloves Ab - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-10-04 05:23:30','2022-10-04 05:23:30'),(450,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Ss - X.KAY.EFT.1 - 3','success','plus',1,5,5,'2022-10-04 05:23:39','2022-10-04 05:23:39'),(451,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Ss - X.KAY.EFT.1 - 4','success','plus',1,5,5,'2022-10-04 05:23:48','2022-10-04 05:23:48'),(452,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Cloves Ss - X.KAY.EFT.1 - 4','success','plus',1,5,5,'2022-10-04 05:23:48','2022-10-04 05:23:48'),(453,'Update Sorting','Update Sortir - X.KAY.EFT.1 - Cloves Ss','warning','edit',1,5,5,'2022-10-04 05:27:08','2022-10-04 05:27:08'),(454,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Cloves Ss','danger','trash',1,5,5,'2022-10-04 05:27:08','2022-10-04 05:27:08'),(455,'Update Sorting','Update Sortir - X.KAY.EFT.1 - Cloves Ab','warning','edit',1,5,5,'2022-10-04 05:27:10','2022-10-04 05:27:10'),(456,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Cloves Ab','danger','trash',1,5,5,'2022-10-04 05:27:10','2022-10-04 05:27:10'),(457,'Update Cutting','Update Cutting - X.KAY.EFT.1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 05:27:11','2022-10-04 05:27:11'),(458,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Cloves Kulit','danger','trash',1,5,5,'2022-10-04 05:27:11','2022-10-04 05:27:11'),(459,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Kulit - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-10-04 05:27:25','2022-10-04 05:27:25'),(460,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Kulit - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-10-04 05:31:01','2022-10-04 05:31:01'),(461,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Cloves Kulit - X.KAY.EFT.1 - 2','success','plus',1,5,5,'2022-10-04 05:31:01','2022-10-04 05:31:01'),(462,'Update Cutting','Update Cutting - X.KAY.EFT.1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 06:16:42','2022-10-04 06:16:42'),(463,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Cloves Kulit','danger','trash',1,5,5,'2022-10-04 06:16:42','2022-10-04 06:16:42'),(464,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 3 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 07:44:02','2022-10-04 07:44:02'),(465,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 3 - Cloves Kulit','danger','trash',1,5,5,'2022-10-04 07:44:02','2022-10-04 07:44:02'),(466,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 3 - BWP','warning','edit',1,5,5,'2022-10-04 07:44:05','2022-10-04 07:44:05'),(467,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 3 - BWP','danger','trash',1,5,5,'2022-10-04 07:44:05','2022-10-04 07:44:05'),(468,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 3 - Cloves Kulit','success','plus',1,5,5,'2022-10-04 07:44:29','2022-10-04 07:44:29'),(469,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 3 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 07:44:29','2022-10-04 07:44:29'),(470,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 3 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 07:45:52','2022-10-04 07:45:52'),(471,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 3 - BWP','success','plus',1,5,5,'2022-10-04 07:46:20','2022-10-04 07:46:20'),(472,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 3 - BWP','warning','edit',1,5,5,'2022-10-04 07:46:20','2022-10-04 07:46:20'),(473,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KAY.EFT.1 - 3 - BWP','warning','edit',1,5,5,'2022-10-04 07:46:25','2022-10-04 07:46:25'),(474,'Save Cutting Tracing','Simpan Cutting Produk Baru Berhasil - X.KAY.EFT.1 - 1 - CKBWP','success','plus',1,5,5,'2022-10-04 08:35:52','2022-10-04 08:35:52'),(475,'Update Cutting Old Finish Product','Update Cutting Produk Finish Lama Berhasil - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 08:35:52','2022-10-04 08:35:52'),(476,'Update Cutting Old Reject Product','Update Cutting Produk Reject Lama Berhasil - X.KAY.EFT.1 - 1 - BWP','warning','edit',1,5,5,'2022-10-04 08:35:52','2022-10-04 08:35:52'),(477,'Update Cutting','Update Cutting - X.KAY.EFT.1 - 1 - CKBWP','warning','edit',1,5,5,'2022-10-04 11:59:39','2022-10-04 11:59:39'),(478,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - ','warning','edit',1,5,5,'2022-10-04 11:59:46','2022-10-04 11:59:46'),(479,'Update Cutting','Update Cutting - X.KAY.EFT.1 - 3 - BWP','warning','edit',1,5,5,'2022-10-04 12:00:24','2022-10-04 12:00:24'),(480,'Update Cutting','Update Cutting - X.KAY.EFT.1 - 3 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:01:47','2022-10-04 12:01:47'),(481,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Cloves Kulit','success','plus',1,5,5,'2022-10-04 12:05:18','2022-10-04 12:05:18'),(482,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:05:18','2022-10-04 12:05:18'),(483,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Cloves Kulit','success','plus',1,5,5,'2022-10-04 12:05:19','2022-10-04 12:05:19'),(484,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:05:19','2022-10-04 12:05:19'),(485,'Update Cutting','Update Cutting - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:05:23','2022-10-04 12:05:23'),(486,'Update Cutting','Update Cutting - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:05:27','2022-10-04 12:05:27'),(487,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Cloves Kulit','success','plus',1,5,5,'2022-10-04 12:05:54','2022-10-04 12:05:54'),(488,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:05:54','2022-10-04 12:05:54'),(489,'Update Cutting','Update Cutting - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:06:36','2022-10-04 12:06:36'),(490,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Cloves Kulit','success','plus',1,5,5,'2022-10-04 12:08:25','2022-10-04 12:08:25'),(491,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:08:25','2022-10-04 12:08:25'),(492,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:08:31','2022-10-04 12:08:31'),(493,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 1 - Cloves Kulit','danger','trash',1,5,5,'2022-10-04 12:08:31','2022-10-04 12:08:31'),(494,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Cloves Kulit','success','plus',1,5,5,'2022-10-04 12:08:47','2022-10-04 12:08:47'),(495,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:08:47','2022-10-04 12:08:47'),(496,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Cloves Kulit','success','plus',1,5,5,'2022-10-04 12:08:48','2022-10-04 12:08:48'),(497,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:08:48','2022-10-04 12:08:48'),(498,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 1 - BWP','success','plus',1,5,5,'2022-10-04 12:08:58','2022-10-04 12:08:58'),(499,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - BWP','warning','edit',1,5,5,'2022-10-04 12:08:58','2022-10-04 12:08:58'),(500,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - BWP','warning','edit',1,5,5,'2022-10-04 12:09:01','2022-10-04 12:09:01'),(501,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 1 - BWP','danger','trash',1,5,5,'2022-10-04 12:09:01','2022-10-04 12:09:01'),(502,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - BWP','warning','edit',1,5,5,'2022-10-04 12:09:03','2022-10-04 12:09:03'),(503,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 1 - BWP','danger','trash',1,5,5,'2022-10-04 12:09:03','2022-10-04 12:09:03'),(504,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 2 - BWP','warning','edit',1,5,5,'2022-10-04 12:09:05','2022-10-04 12:09:05'),(505,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 2 - BWP','danger','trash',1,5,5,'2022-10-04 12:09:05','2022-10-04 12:09:05'),(506,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:09:14','2022-10-04 12:09:14'),(507,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 1 - Cloves Kulit','danger','trash',1,5,5,'2022-10-04 12:09:14','2022-10-04 12:09:14'),(508,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:09:16','2022-10-04 12:09:16'),(509,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 1 - Cloves Kulit','danger','trash',1,5,5,'2022-10-04 12:09:16','2022-10-04 12:09:16'),(510,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:09:17','2022-10-04 12:09:17'),(511,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 1 - Cloves Kulit','danger','trash',1,5,5,'2022-10-04 12:09:17','2022-10-04 12:09:17'),(512,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 2 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:09:27','2022-10-04 12:09:27'),(513,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 2 - Cloves Kulit','danger','trash',1,5,5,'2022-10-04 12:09:27','2022-10-04 12:09:27'),(514,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 2 - ','warning','edit',1,5,5,'2022-10-04 12:09:27','2022-10-04 12:09:27'),(515,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 1 - BWP','success','plus',1,5,5,'2022-10-04 12:10:09','2022-10-04 12:10:09'),(516,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 2 - BWP','success','plus',1,5,5,'2022-10-04 12:10:09','2022-10-04 12:10:09'),(517,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 3 - BWP','success','plus',1,5,5,'2022-10-04 12:10:09','2022-10-04 12:10:09'),(518,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - BWP','warning','edit',1,5,5,'2022-10-04 12:10:09','2022-10-04 12:10:09'),(519,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 2 - BWP','warning','edit',1,5,5,'2022-10-04 12:10:09','2022-10-04 12:10:09'),(520,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 3 - BWP','warning','edit',1,5,5,'2022-10-04 12:10:09','2022-10-04 12:10:09'),(521,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Cloves Kulit','success','plus',1,5,5,'2022-10-04 12:10:30','2022-10-04 12:10:30'),(522,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 2 - Cloves Kulit','success','plus',1,5,5,'2022-10-04 12:10:30','2022-10-04 12:10:30'),(523,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 3 - Cloves Kulit','success','plus',1,5,5,'2022-10-04 12:10:30','2022-10-04 12:10:30'),(524,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:10:30','2022-10-04 12:10:30'),(525,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 2 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:10:30','2022-10-04 12:10:30'),(526,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 3 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:10:30','2022-10-04 12:10:30'),(527,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:10:43','2022-10-04 12:10:43'),(528,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 2 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:10:46','2022-10-04 12:10:46'),(529,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 3 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:10:49','2022-10-04 12:10:49'),(530,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KAY.EFT.1 - 1 - BWP','warning','edit',1,5,5,'2022-10-04 12:10:54','2022-10-04 12:10:54'),(531,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KAY.EFT.1 - 2 - BWP','warning','edit',1,5,5,'2022-10-04 12:10:58','2022-10-04 12:10:58'),(532,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KAY.EFT.1 - 3 - BWP','warning','edit',1,5,5,'2022-10-04 12:11:05','2022-10-04 12:11:05'),(533,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 3 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:11:43','2022-10-04 12:11:43'),(534,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 3 - Cloves Kulit','danger','trash',1,5,5,'2022-10-04 12:11:43','2022-10-04 12:11:43'),(535,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 3 - Cloves Kulit','success','plus',1,5,5,'2022-10-04 12:11:51','2022-10-04 12:11:51'),(536,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 3 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:11:51','2022-10-04 12:11:51'),(537,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 3 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:11:56','2022-10-04 12:11:56'),(538,'Save Cutting Tracing','Simpan Cutting Produk Baru Berhasil - X.KAY.EFT.1 - 1 - CKBWP','success','plus',1,5,5,'2022-10-04 12:13:00','2022-10-04 12:13:00'),(539,'Update Cutting Old Finish Product','Update Cutting Produk Finish Lama Berhasil - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:13:00','2022-10-04 12:13:00'),(540,'Update Cutting Old Reject Product','Update Cutting Produk Reject Lama Berhasil - X.KAY.EFT.1 - 1 - BWP','warning','edit',1,5,5,'2022-10-04 12:13:00','2022-10-04 12:13:00'),(541,'Save Cutting Tracing','Simpan Cutting Produk Baru Berhasil - X.KAY.EFT.1 - 2 - CKBWP2','success','plus',1,5,5,'2022-10-04 12:13:14','2022-10-04 12:13:14'),(542,'Update Cutting Old Finish Product','Update Cutting Produk Finish Lama Berhasil - X.KAY.EFT.1 - 2 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:13:14','2022-10-04 12:13:14'),(543,'Update Cutting Old Reject Product','Update Cutting Produk Reject Lama Berhasil - X.KAY.EFT.1 - 2 - BWP','warning','edit',1,5,5,'2022-10-04 12:13:14','2022-10-04 12:13:14'),(544,'Update Cutting','Update Cutting - X.KAY.EFT.1 - 2 - CKBWP2','warning','edit',1,5,5,'2022-10-04 12:22:30','2022-10-04 12:22:30'),(545,'Update Cutting','Update Cutting - X.KAY.EFT.1 - 1 - CKBWP','warning','edit',1,5,5,'2022-10-04 12:22:34','2022-10-04 12:22:34'),(546,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 3 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:22:42','2022-10-04 12:22:42'),(547,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 3 - Cloves Kulit','danger','trash',1,5,5,'2022-10-04 12:22:42','2022-10-04 12:22:42'),(548,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:22:43','2022-10-04 12:22:43'),(549,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 1 - Cloves Kulit','danger','trash',1,5,5,'2022-10-04 12:22:43','2022-10-04 12:22:43'),(550,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 2 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:22:45','2022-10-04 12:22:45'),(551,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 2 - Cloves Kulit','danger','trash',1,5,5,'2022-10-04 12:22:45','2022-10-04 12:22:45'),(552,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - BWP','warning','edit',1,5,5,'2022-10-04 12:22:49','2022-10-04 12:22:49'),(553,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 1 - BWP','danger','trash',1,5,5,'2022-10-04 12:22:49','2022-10-04 12:22:49'),(554,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 2 - BWP','warning','edit',1,5,5,'2022-10-04 12:22:55','2022-10-04 12:22:55'),(555,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 2 - BWP','danger','trash',1,5,5,'2022-10-04 12:22:55','2022-10-04 12:22:55'),(556,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 2 - ','warning','edit',1,5,5,'2022-10-04 12:22:56','2022-10-04 12:22:56'),(557,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 3 - BWP','warning','edit',1,5,5,'2022-10-04 12:22:59','2022-10-04 12:22:59'),(558,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 3 - BWP','danger','trash',1,5,5,'2022-10-04 12:22:59','2022-10-04 12:22:59'),(559,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Cloves Kulit','success','plus',1,5,5,'2022-10-04 12:23:09','2022-10-04 12:23:09'),(560,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 2 - Cloves Kulit','success','plus',1,5,5,'2022-10-04 12:23:09','2022-10-04 12:23:09'),(561,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 3 - Cloves Kulit','success','plus',1,5,5,'2022-10-04 12:23:09','2022-10-04 12:23:09'),(562,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:23:09','2022-10-04 12:23:09'),(563,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 2 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:23:09','2022-10-04 12:23:09'),(564,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 3 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:23:09','2022-10-04 12:23:09'),(565,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 1 - BWP','success','plus',1,5,5,'2022-10-04 12:23:20','2022-10-04 12:23:20'),(566,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 2 - BWP','success','plus',1,5,5,'2022-10-04 12:23:20','2022-10-04 12:23:20'),(567,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 3 - BWP','success','plus',1,5,5,'2022-10-04 12:23:20','2022-10-04 12:23:20'),(568,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - BWP','warning','edit',1,5,5,'2022-10-04 12:23:20','2022-10-04 12:23:20'),(569,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 2 - BWP','warning','edit',1,5,5,'2022-10-04 12:23:20','2022-10-04 12:23:20'),(570,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 3 - BWP','warning','edit',1,5,5,'2022-10-04 12:23:20','2022-10-04 12:23:20'),(571,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:23:35','2022-10-04 12:23:35'),(572,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KAY.EFT.1 - 1 - BWP','warning','edit',1,5,5,'2022-10-04 12:23:42','2022-10-04 12:23:42'),(573,'Save Cutting Tracing','Simpan Cutting Produk Baru Berhasil - X.KAY.EFT.1 - 1 - CKBWP','success','plus',1,5,5,'2022-10-04 12:24:10','2022-10-04 12:24:10'),(574,'Update Cutting Old Finish Product','Update Cutting Produk Finish Lama Berhasil - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:24:10','2022-10-04 12:24:10'),(575,'Update Cutting Old Reject Product','Update Cutting Produk Reject Lama Berhasil - X.KAY.EFT.1 - 1 - BWP','warning','edit',1,5,5,'2022-10-04 12:24:10','2022-10-04 12:24:10'),(576,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 1 - Kulit Tempel','success','plus',1,5,5,'2022-10-04 12:27:30','2022-10-04 12:27:30'),(577,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 2 - Kulit Tempel','success','plus',1,5,5,'2022-10-04 12:27:30','2022-10-04 12:27:30'),(578,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 3 - Kulit Tempel','success','plus',1,5,5,'2022-10-04 12:27:30','2022-10-04 12:27:30'),(579,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Kulit Tempel','warning','edit',1,5,5,'2022-10-04 12:27:30','2022-10-04 12:27:30'),(580,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 2 - Kulit Tempel','warning','edit',1,5,5,'2022-10-04 12:27:30','2022-10-04 12:27:30'),(581,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 3 - Kulit Tempel','warning','edit',1,5,5,'2022-10-04 12:27:30','2022-10-04 12:27:30'),(582,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 1 - Kulit Tempel','success','plus',1,5,5,'2022-10-04 12:27:31','2022-10-04 12:27:31'),(583,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 2 - Kulit Tempel','success','plus',1,5,5,'2022-10-04 12:27:31','2022-10-04 12:27:31'),(584,'Add Cutting Reject','Tambah Cutting Reject - X.KAY.EFT.1 - 3 - Kulit Tempel','success','plus',1,5,5,'2022-10-04 12:27:32','2022-10-04 12:27:32'),(585,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Kulit Tempel','warning','edit',1,5,5,'2022-10-04 12:27:31','2022-10-04 12:27:31'),(586,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 2 - Kulit Tempel','warning','edit',1,5,5,'2022-10-04 12:27:31','2022-10-04 12:27:31'),(587,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 3 - Kulit Tempel','warning','edit',1,5,5,'2022-10-04 12:27:32','2022-10-04 12:27:32'),(588,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Kulit Tempel','warning','edit',1,5,5,'2022-10-04 12:27:45','2022-10-04 12:27:45'),(589,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 1 - Kulit Tempel','danger','trash',1,5,5,'2022-10-04 12:27:45','2022-10-04 12:27:45'),(590,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Kulit Tempel','warning','edit',1,5,5,'2022-10-04 12:27:47','2022-10-04 12:27:47'),(591,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 1 - Kulit Tempel','danger','trash',1,5,5,'2022-10-04 12:27:47','2022-10-04 12:27:47'),(592,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 2 - Kulit Tempel','warning','edit',1,5,5,'2022-10-04 12:27:50','2022-10-04 12:27:50'),(593,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 2 - Kulit Tempel','danger','trash',1,5,5,'2022-10-04 12:27:50','2022-10-04 12:27:50'),(594,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 2 - Kulit Tempel','warning','edit',1,5,5,'2022-10-04 12:27:52','2022-10-04 12:27:52'),(595,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 2 - Kulit Tempel','danger','trash',1,5,5,'2022-10-04 12:27:52','2022-10-04 12:27:52'),(596,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 3 - Kulit Tempel','warning','edit',1,5,5,'2022-10-04 12:27:55','2022-10-04 12:27:55'),(597,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 3 - Kulit Tempel','danger','trash',1,5,5,'2022-10-04 12:27:56','2022-10-04 12:27:56'),(598,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 3 - Kulit Tempel','warning','edit',1,5,5,'2022-10-04 12:27:57','2022-10-04 12:27:57'),(599,'Delete Cutting','Delete Cutting - X.KAY.EFT.1 - 3 - Kulit Tempel','danger','trash',1,5,5,'2022-10-04 12:27:57','2022-10-04 12:27:57'),(600,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Cloves Ab','success','plus',1,5,5,'2022-10-04 12:28:10','2022-10-04 12:28:10'),(601,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 2 - Cloves Ab','success','plus',1,5,5,'2022-10-04 12:28:10','2022-10-04 12:28:10'),(602,'Add Cutting Finish','Tambah Cutting Finish - X.KAY.EFT.1 - 3 - Cloves Ab','success','plus',1,5,5,'2022-10-04 12:28:10','2022-10-04 12:28:10'),(603,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 1 - Cloves Ab','warning','edit',1,5,5,'2022-10-04 12:28:10','2022-10-04 12:28:10'),(604,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 2 - Cloves Ab','warning','edit',1,5,5,'2022-10-04 12:28:10','2022-10-04 12:28:10'),(605,'Update Sorting Finish','Update Sortir Finish - X.KAY.EFT.1 - 3 - Cloves Ab','warning','edit',1,5,5,'2022-10-04 12:28:10','2022-10-04 12:28:10'),(606,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 1 - Cloves Ab','warning','edit',1,5,5,'2022-10-04 12:28:32','2022-10-04 12:28:32'),(607,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 2 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:28:35','2022-10-04 12:28:35'),(608,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 2 - Cloves Ab','warning','edit',1,5,5,'2022-10-04 12:28:39','2022-10-04 12:28:39'),(609,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 3 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 12:28:49','2022-10-04 12:28:49'),(610,'Save Cutting Finish','Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 3 - Cloves Ab','warning','edit',1,5,5,'2022-10-04 12:28:53','2022-10-04 12:28:53'),(611,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KAY.EFT.1 - 2 - BWP','warning','edit',1,5,5,'2022-10-04 12:29:08','2022-10-04 12:29:08'),(612,'Save Cutting Reject','Simpan Cutting Reject Berhasil - X.KAY.EFT.1 - 3 - BWP','warning','edit',1,5,5,'2022-10-04 12:29:14','2022-10-04 12:29:14'),(613,'Save Finish Ultraviolet','Simpan Finish Ultraviolet - Cloves Ab - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-10-04 12:37:30','2022-10-04 12:37:30'),(614,'Save Reject Ultraviolet','Simpan Reject Ultraviolet - Cloves Ab - X.KAY.EFT.1 - 1','success','plus',1,5,5,'2022-10-04 12:37:30','2022-10-04 12:37:30'),(615,'Update Cutting','Update Cutting - X.KAY.EFT.1 - Cloves Ab','warning','edit',1,5,5,'2022-10-04 13:13:42','2022-10-04 13:13:42'),(616,'Delete Ultraviolet','Delete Ultraviolet - X.KAY.EFT.1 - Cloves Ab','danger','trash',1,5,5,'2022-10-04 13:13:42','2022-10-04 13:13:42'),(617,'Save Cutting Tracing','Simpan Cutting Produk Baru Berhasil - X.KAY.EFT.1 - 2 - lalal','success','plus',1,5,5,'2022-10-04 13:52:37','2022-10-04 13:52:37'),(618,'Update Cutting Old Finish Product','Update Cutting Produk Finish Lama Berhasil - X.KAY.EFT.1 - 2 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 13:52:37','2022-10-04 13:52:37'),(619,'Update Cutting Old Reject Product','Update Cutting Produk Reject Lama Berhasil - X.KAY.EFT.1 - 2 - BWP','warning','edit',1,5,5,'2022-10-04 13:52:37','2022-10-04 13:52:37'),(620,'Save Cutting Tracing','Simpan Cutting Produk Baru Berhasil - X.KAY.EFT.1 - 2 - coba cutting baru','success','plus',1,5,5,'2022-10-04 13:59:01','2022-10-04 13:59:01'),(621,'Update Cutting Old Finish Product','Update Cutting Produk Finish Lama Berhasil - X.KAY.EFT.1 - 2 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 13:59:01','2022-10-04 13:59:01'),(622,'Update Cutting Old Reject Product','Update Cutting Produk Reject Lama Berhasil - X.KAY.EFT.1 - 2 - BWP','warning','edit',1,5,5,'2022-10-04 13:59:01','2022-10-04 13:59:01'),(623,'Update Cutting','Update Cutting - X.KAY.EFT.1 - 2 - Coba Cutting Baru','warning','edit',1,5,5,'2022-10-04 14:11:54','2022-10-04 14:11:54'),(624,'Update Cutting','Update Cutting - X.KAY.EFT.1 - 1 - CKBWP','warning','edit',1,5,5,'2022-10-04 14:11:58','2022-10-04 14:11:58'),(625,'Save Cutting Tracing','Simpan Cutting Produk Baru Berhasil - X.KAY.EFT.1 - 1 - BAku Baru','success','plus',1,5,5,'2022-10-04 14:12:12','2022-10-04 14:12:12'),(626,'Update Cutting Old Finish Product','Update Cutting Produk Finish Lama Berhasil - X.KAY.EFT.1 - 1 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 14:12:12','2022-10-04 14:12:12'),(627,'Update Cutting Old Reject Product','Update Cutting Produk Reject Lama Berhasil - X.KAY.EFT.1 - 1 - BWP','warning','edit',1,5,5,'2022-10-04 14:12:12','2022-10-04 14:12:12'),(628,'Save Cutting Tracing','Simpan Cutting Produk Baru Berhasil - X.KAY.EFT.1 - 2 - Baku2','success','plus',1,5,5,'2022-10-04 14:13:20','2022-10-04 14:13:20'),(629,'Update Cutting Old Finish Product','Update Cutting Produk Finish Lama Berhasil - X.KAY.EFT.1 - 2 - Cloves Kulit','warning','edit',1,5,5,'2022-10-04 14:13:20','2022-10-04 14:13:20'),(630,'Update Cutting Old Reject Product','Update Cutting Produk Reject Lama Berhasil - X.KAY.EFT.1 - 2 - BWP','warning','edit',1,5,5,'2022-10-04 14:13:20','2022-10-04 14:13:20'),(631,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-04 15:28:26','2022-10-04 15:28:26'),(632,'Delete Reprocess','Delete Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','danger','trash',1,5,5,'2022-10-04 15:28:26','2022-10-04 15:28:26'),(633,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Cloves Ss','warning','edit',1,5,5,'2022-10-04 15:28:38','2022-10-04 15:28:38'),(634,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-04 15:28:43','2022-10-04 15:28:43'),(635,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-04 15:28:49','2022-10-04 15:28:49'),(636,'Delete Reprocess','Delete Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','danger','trash',1,5,5,'2022-10-04 15:28:49','2022-10-04 15:28:49'),(637,'Add Reprocess Reject','Tambah Reproses Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-04 15:28:57','2022-10-04 15:28:57'),(638,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-04 15:28:57','2022-10-04 15:28:57'),(639,'Save Reprocess Reject','Simpan Reproses Reject Berhasil - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-04 15:29:02','2022-10-04 15:29:02'),(640,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KAY.EFT.1 - 1 - Cloves Ab','success','plus',1,5,5,'2022-10-04 15:29:39','2022-10-04 15:29:39'),(641,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-04 15:29:39','2022-10-04 15:29:39'),(642,'Add Sorting Reject','Tambah Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-04 15:29:54','2022-10-04 15:29:54'),(643,'Update Cracking','Update Cracking - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-04 15:29:54','2022-10-04 15:29:54'),(644,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-04 15:31:07','2022-10-04 15:31:07'),(645,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-04 15:31:19','2022-10-04 15:31:19'),(646,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-04 15:31:19','2022-10-04 15:31:19'),(647,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-04 15:31:38','2022-10-04 15:31:38'),(648,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1 - Cloves Ab','warning','edit',1,5,5,'2022-10-04 15:31:43','2022-10-04 15:31:43'),(649,'Update Sorting','Update Sortir - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-04 15:31:54','2022-10-04 15:31:54'),(650,'Delete Reprocess','Delete Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','danger','trash',1,5,5,'2022-10-04 15:31:54','2022-10-04 15:31:54'),(651,'Add Reprocess Reject','Tambah Reproses Reject - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-04 15:31:59','2022-10-04 15:31:59'),(652,'Update Sorting Reject','Update Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-04 15:31:59','2022-10-04 15:31:59'),(653,'Save Reprocess Reject','Simpan Reproses Reject Berhasil - X.KAY.EFT.1 - 1 - Pala Utuh','warning','edit',1,5,5,'2022-10-04 15:32:05','2022-10-04 15:32:05'),(654,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KAY.EFT.1 - 1 - Cloves Ab','success','plus',1,5,5,'2022-10-04 15:32:12','2022-10-04 15:32:12'),(655,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-04 15:32:12','2022-10-04 15:32:12'),(656,'Add Sorting Finish from Reprocess','Tambah By Product (Sortir) dari Reproses - X.KAY.EFT.1 - 1 - Pala Utuh','success','plus',1,5,5,'2022-10-04 15:32:37','2022-10-04 15:32:37'),(657,'Update Reprocess','Update Reproses - X.KAY.EFT.1 - 1','warning','edit',1,5,5,'2022-10-04 15:32:37','2022-10-04 15:32:37');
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
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `label_details`
--

LOCK TABLES `label_details` WRITE;
/*!40000 ALTER TABLE `label_details` DISABLE KEYS */;
INSERT INTO `label_details` VALUES (3,1,1,98.00,1.00,97.00,'X.KAY.EFT.1/1','XKAYEFT11',1,6,6,'2022-09-29 10:34:37','2022-09-29 10:40:36'),(4,1,2,98.00,1.00,97.00,'X.KAY.EFT.1/2','XKAYEFT12',1,6,6,'2022-09-29 10:34:43','2022-09-29 10:40:39'),(5,1,3,98.00,1.00,97.00,'X.KAY.EFT.1/3','XKAYEFT13',1,6,6,'2022-09-29 10:34:48','2022-09-29 10:41:07'),(6,1,4,98.00,1.00,97.00,'X.KAY.EFT.1/4','XKAYEFT14',0,6,6,'2022-09-29 10:34:53','2022-09-29 10:43:07'),(7,1,5,98.00,1.00,97.00,'X.KAY.EFT.1/5','XKAYEFT15',0,6,6,'2022-09-29 10:34:58','2022-09-29 10:35:01'),(8,2,1,21.00,1.00,20.00,'X.OLV.RZA.1/1','XOLVRZA11',1,6,6,'2022-09-29 10:47:51','2022-09-29 10:48:23'),(9,2,2,21.00,1.00,20.00,'X.OLV.RZA.1/2','XOLVRZA12',1,6,6,'2022-09-29 10:47:56','2022-09-29 10:48:26');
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
INSERT INTO `labels` VALUES (1,'X.KAY.EFT.1','XKAYEFT1',1000,'1',4,2,1,6,6,'2022-09-29 10:25:50','2022-09-29 10:25:50'),(2,'X.OLV.RZA.1','XOLVRZA1',200,'1',5,3,1,6,6,'2022-09-29 10:47:45','2022-09-29 10:47:45');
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lines`
--

LOCK TABLES `lines` WRITE;
/*!40000 ALTER TABLE `lines` DISABLE KEYS */;
INSERT INTO `lines` VALUES (1,'A',1,6,6,'2022-09-29 10:25:13','2022-09-29 10:25:13'),(2,'B',1,6,6,'2022-09-29 10:25:15','2022-09-29 10:25:15');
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
INSERT INTO `menu_accesses` VALUES (1,'Supervisor','SUP','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2022-09-28 07:03:57','2022-09-28 07:03:57'),(2,'Super Admin','SA','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2022-09-28 07:03:57','2022-09-28 07:03:57'),(3,'Finance','FIN','Kedatangan Bahan Baku',1,1,1,'2022-09-28 07:03:57','2022-09-28 07:03:57');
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pallet_productions`
--

LOCK TABLES `pallet_productions` WRITE;
/*!40000 ALTER TABLE `pallet_productions` DISABLE KEYS */;
INSERT INTO `pallet_productions` VALUES (1,'P/1',0,1,6,6,'2022-09-29 10:24:16','2022-09-29 10:24:16'),(2,'P/2',0,1,6,6,'2022-09-29 10:24:20','2022-09-29 10:24:20');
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
INSERT INTO `production_details` VALUES (1,5,1,1,97.00,1.00,97.00,96.00,1.00,1,6,6,'2022-09-29 10:40:36','2022-09-29 10:41:23'),(2,5,1,2,97.00,1.00,97.00,96.00,1.00,1,6,6,'2022-09-29 10:40:39','2022-09-29 10:41:33'),(4,5,1,3,97.00,1.00,97.00,96.00,1.00,1,6,6,'2022-09-29 10:41:07','2022-09-29 10:41:40'),(6,7,2,1,20.00,1.00,20.00,19.00,1.00,1,6,6,'2022-09-29 10:48:23','2022-09-29 10:48:31'),(7,7,2,2,20.00,1.00,20.00,19.00,1.00,1,6,6,'2022-09-29 10:48:26','2022-09-29 10:48:34');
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
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `productions`
--

LOCK TABLES `productions` WRITE;
/*!40000 ALTER TABLE `productions` DISABLE KEYS */;
INSERT INTO `productions` VALUES (5,'2022-09-29',1,3,3,1,6,6,'2022-09-29 10:40:21','2022-09-29 10:40:51'),(7,'2022-09-29',2,3,2,1,6,6,'2022-09-29 10:48:05','2022-09-29 10:48:05'),(9,'2022-10-02',2,3,345,1,5,5,'2022-10-02 14:03:35','2022-10-02 14:03:35');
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
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `raw_materials`
--

LOCK TABLES `raw_materials` WRITE;
/*!40000 ALTER TABLE `raw_materials` DISABLE KEYS */;
INSERT INTO `raw_materials` VALUES (4,1,'KAY','Kayu','Cloves Ss,Cloves Kulit,Cloves Ab,Pala Utuh,Kulit Tempel,JAMUR,DEBU,BWP',1,6,6,'2022-09-29 10:23:53','2022-09-29 10:23:53'),(5,2,'OLV','Olive','Cloves Ss,Cloves Ab,Cloves Kulit',1,6,6,'2022-09-29 10:47:19','2022-09-29 10:47:19');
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
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reprocesses`
--

LOCK TABLES `reprocesses` WRITE;
/*!40000 ALTER TABLE `reprocesses` DISABLE KEYS */;
INSERT INTO `reprocesses` VALUES (4,5,1,1,2,1,'Pala Utuh',40.00,1.00,39.00,1.00,1,1,0,0,2,6,6,'2022-09-29 11:01:24','2022-09-29 11:01:41'),(19,5,1,1,1,1,'Pala Utuh',40.00,1.00,39.00,1.00,1,1,1,0,2,5,5,'2022-10-04 15:31:59','2022-10-04 15:32:37');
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sack_weights`
--

LOCK TABLES `sack_weights` WRITE;
/*!40000 ALTER TABLE `sack_weights` DISABLE KEYS */;
INSERT INTO `sack_weights` VALUES (3,1.00,1,6,6,'2022-09-29 10:24:10','2022-09-29 10:24:10'),(4,2.00,1,6,6,'2022-09-29 10:26:44','2022-09-29 10:26:44');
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
INSERT INTO `share_lines` VALUES (1,5,1,'A',1,'2,3',6,3,1,6,6,'2022-09-29 10:50:51','2022-09-29 10:50:51');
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `shifts`
--

LOCK TABLES `shifts` WRITE;
/*!40000 ALTER TABLE `shifts` DISABLE KEYS */;
INSERT INTO `shifts` VALUES (3,'Shift 1','08:00:00','10:00:00',1,6,6,'2022-09-29 10:24:59','2022-09-29 10:24:59'),(4,'Shift 2','11:00:00','13:00:00',1,6,6,'2022-09-29 10:25:08','2022-09-29 10:25:08');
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
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sortings`
--

LOCK TABLES `sortings` WRITE;
/*!40000 ALTER TABLE `sortings` DISABLE KEYS */;
INSERT INTO `sortings` VALUES (1,5,1,1,1,1,'Cloves Ss',16.00,1.00,15.00,42.00,0,1,0,6,5,'2022-09-29 10:51:10','2022-10-04 15:32:37'),(2,5,1,1,1,2,'Cloves Kulit',16.00,1.00,15.00,42.00,0,1,1,6,5,'2022-09-29 10:51:10','2022-10-04 15:32:37'),(3,5,1,1,1,3,'Cloves Ab',16.00,1.00,15.00,42.00,0,1,1,6,5,'2022-09-29 10:51:10','2022-10-04 15:32:37'),(4,5,1,1,1,1,'Kulit Tempel',2.00,1.00,1.00,42.00,0,0,0,6,5,'2022-09-29 10:51:41','2022-10-04 15:32:37'),(5,5,1,1,1,2,'JAMUR',2.00,1.00,1.00,42.00,0,0,0,6,5,'2022-09-29 10:51:41','2022-10-04 15:32:37'),(6,5,1,1,1,3,'DEBU',2.00,1.00,1.00,42.00,0,0,0,6,5,'2022-09-29 10:51:41','2022-10-04 15:32:37'),(7,5,1,1,1,4,'BWP',6.00,1.00,5.00,42.00,0,0,1,6,5,'2022-09-29 10:51:41','2022-10-04 15:32:37'),(8,5,1,1,1,1,'Pala Utuh',41.00,1.00,40.00,42.00,0,0,2,6,5,'2022-09-29 10:52:04','2022-10-04 15:32:37'),(11,5,1,1,2,1,'Cloves Ss',16.00,1.00,15.00,6.00,0,1,0,6,5,'2022-09-29 10:59:33','2022-10-04 05:27:08'),(12,5,1,1,2,2,'Cloves Kulit',16.00,1.00,15.00,6.00,0,1,1,6,5,'2022-09-29 10:59:33','2022-10-04 12:23:09'),(13,5,1,1,2,3,'Cloves Ab',16.00,1.00,15.00,6.00,0,1,1,6,5,'2022-09-29 10:59:33','2022-10-04 12:28:10'),(14,5,1,1,2,1,'Kulit Tempel',2.00,1.00,1.00,6.00,0,0,0,6,5,'2022-09-29 11:00:06','2022-10-04 12:27:52'),(15,5,1,1,2,2,'JAMUR',2.00,1.00,1.00,6.00,0,0,0,6,6,'2022-09-29 11:00:06','2022-09-29 11:02:06'),(16,5,1,1,2,3,'DEBU',2.00,1.00,1.00,6.00,0,0,0,6,6,'2022-09-29 11:00:06','2022-09-29 11:02:06'),(17,5,1,1,2,4,'BWP',5.00,1.00,4.00,6.00,0,0,1,6,5,'2022-09-29 11:00:06','2022-10-04 12:23:20'),(18,5,1,1,2,1,'Pala Utuh',41.00,1.00,40.00,6.00,0,0,2,6,6,'2022-09-29 11:00:29','2022-09-29 11:02:06'),(19,5,1,1,2,1,'Cloves Ss',21.00,1.00,20.00,6.00,1,1,0,6,5,'2022-09-29 11:01:41','2022-10-04 05:27:08'),(20,5,1,1,2,1,'Pala Utuh',18.00,1.00,17.00,6.00,1,0,2,6,6,'2022-09-29 11:01:56','2022-09-29 11:02:17'),(21,5,1,1,3,1,'Cloves Ss',16.00,1.00,15.00,3.00,0,1,0,6,5,'2022-09-29 11:02:35','2022-10-04 05:27:08'),(22,5,1,1,3,2,'Cloves Kulit',16.00,1.00,15.00,3.00,0,1,1,6,5,'2022-09-29 11:02:35','2022-10-04 12:23:09'),(23,5,1,1,3,3,'Cloves Ab',16.00,1.00,15.00,3.00,0,1,1,6,5,'2022-09-29 11:02:35','2022-10-04 12:28:10'),(24,5,1,1,3,1,'Kulit Tempel',2.00,1.00,1.00,3.00,0,0,0,6,5,'2022-09-29 11:02:59','2022-10-04 12:27:57'),(25,5,1,1,3,2,'JAMUR',2.00,1.00,1.00,3.00,0,0,0,6,6,'2022-09-29 11:02:59','2022-09-29 11:03:24'),(26,5,1,1,3,3,'DEBU',2.00,1.00,1.00,3.00,0,0,0,6,6,'2022-09-29 11:02:59','2022-09-29 11:03:24'),(27,5,1,1,3,4,'BWP',6.00,1.00,5.00,3.00,0,0,1,6,5,'2022-09-29 11:02:59','2022-10-04 12:23:20'),(28,5,1,1,3,1,'Pala Utuh',40.00,1.00,39.00,3.00,0,0,2,6,6,'2022-09-29 11:03:18','2022-09-29 11:03:40'),(56,5,1,1,1,3,'Cloves Ab',0.00,0.00,0.00,42.00,1,1,0,5,5,'2022-10-04 15:32:12','2022-10-04 15:32:37'),(57,5,1,1,1,1,'Pala Utuh',0.00,0.00,0.00,42.00,1,0,0,5,5,'2022-10-04 15:32:37','2022-10-04 15:32:37');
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
INSERT INTO `suppliers` VALUES (2,'Elfath','EFT',1,1,6,6,'2022-09-29 10:25:31','2022-09-29 10:25:41'),(3,'Reza','RZA',2,1,6,6,'2022-09-29 10:47:33','2022-09-29 10:47:33');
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
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator',NULL,NULL,NULL,1,'SA','administrator@gmail.com',NULL,'$2y$10$gMAhgG.CXJfjI5DbxJq0ku8Q/s7AiGUjRYwPVoPv8T7iI.hTUA8bG',NULL,NULL,NULL,1,1,NULL,'2022-09-28 07:03:55','2022-09-28 07:03:55'),(2,'Developer',NULL,NULL,NULL,1,'SA','developer@gmail.com',NULL,'$2y$10$PdfBmhSVofeabhGxWd/gi.r3CDAQxiKhY9AvqRm8YOUCqum2zhJ4K',NULL,NULL,NULL,2,2,NULL,'2022-09-28 07:03:55','2022-09-28 07:03:55'),(3,'Programmer',NULL,NULL,NULL,1,'SA','programmer@gmail.com',NULL,'$2y$10$wcZ6lBRYNJvfHQPlaYQ0je2wDMjCxfWC4zJw52DD0RII54L9Fmhia',NULL,NULL,NULL,3,3,NULL,'2022-09-28 07:03:55','2022-09-28 07:03:55'),(4,'User',NULL,NULL,NULL,0,'FIN','user@gmail.com',NULL,'$2y$10$aO8hbFxoAnymKvhWopx5V.op0m5UkTfwehpCxLySd6g83bUpuooCy',NULL,NULL,NULL,4,4,NULL,'2022-09-28 07:03:56','2022-09-28 07:03:56'),(5,'Akbar Bintang Mahendra',NULL,NULL,NULL,1,'SA','akbarbintangmahendra@gmail.com',NULL,'$2y$10$2qP5wT/qk2rmT0yqpVJ.Ye1I0MPB5axqLMvqMlVx8rwyo5i2NUyhm',NULL,NULL,NULL,5,5,'MrzKCeumMLD6J58ahNa2ZK43phmnMk1KKZU9kPZoRB3gEe7GjoDU0RuQkT0D','2022-09-28 07:03:56','2022-09-28 07:03:56'),(6,'Robert',NULL,NULL,NULL,1,'FIN','robert@gmail.com',NULL,'$2y$10$xIDLlCiXZfahvN4sl/HdH.yvHHMQQ.0WxhfVmzMQW6JfwSFGlk.a6',NULL,NULL,NULL,6,1,NULL,'2022-09-29 10:21:47','2022-09-29 10:22:03');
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
  `no_bagian` int(11) NOT NULL,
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

-- Dump completed on 2022-10-04 22:33:52
