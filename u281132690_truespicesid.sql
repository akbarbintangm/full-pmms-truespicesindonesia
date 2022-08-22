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
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `crackings`
--

LOCK TABLES `crackings` WRITE;
/*!40000 ALTER TABLE `crackings` DISABLE KEYS */;
INSERT INTO `crackings` VALUES (1,1,1,1,0.00,32.00,34.00,0.20,0.00,0.00,0.00,0.00,'X.KAY.EFT.1/1/0','XKAYEFT110',0,6,6,'2022-08-20 10:18:49','2022-08-20 10:18:49'),(2,1,1,1,1.00,0.00,34.00,0.20,32.00,31.80,0.00,0.20,'X.KAY.EFT.1/1/1','XKAYEFT111',0,6,6,'2022-08-20 10:18:49','2022-08-20 10:26:15'),(3,1,1,2,0.00,32.00,34.00,0.20,0.00,0.00,0.00,0.00,'X.KAY.EFT.1/2/0','XKAYEFT120',0,6,6,'2022-08-20 10:19:24','2022-08-20 10:19:24'),(4,1,1,2,1.00,0.00,34.00,0.20,34.00,33.80,0.00,0.20,'X.KAY.EFT.1/2/1','XKAYEFT121',0,6,6,'2022-08-20 10:19:24','2022-08-20 10:22:51'),(5,1,1,3,0.00,31.00,32.00,0.20,0.00,0.00,0.00,0.00,'X.KAY.EFT.1/3/0','XKAYEFT130',0,6,6,'2022-08-20 10:19:38','2022-08-20 10:19:38'),(6,1,1,3,1.00,0.00,32.00,0.20,31.00,30.80,0.00,0.20,'X.KAY.EFT.1/3/1','XKAYEFT131',0,6,6,'2022-08-20 10:19:38','2022-08-20 10:23:02'),(7,1,1,4,0.00,29.00,31.00,0.20,0.00,0.00,0.00,0.00,'X.KAY.EFT.1/4/0','XKAYEFT140',0,6,6,'2022-08-20 10:20:00','2022-08-20 10:20:00'),(8,1,1,4,1.00,0.00,31.00,0.20,30.00,29.80,0.00,0.20,'X.KAY.EFT.1/4/1','XKAYEFT141',0,6,6,'2022-08-20 10:20:00','2022-08-20 10:23:24'),(9,1,1,5,0.00,34.00,36.00,0.20,0.00,0.00,0.00,0.00,'X.KAY.EFT.1/5/0','XKAYEFT150',0,6,6,'2022-08-20 10:20:09','2022-08-20 10:20:09'),(10,1,1,5,1.00,0.00,36.00,0.20,36.00,35.80,0.00,0.20,'X.KAY.EFT.1/5/1','XKAYEFT151',0,6,6,'2022-08-20 10:20:09','2022-08-20 10:23:59'),(11,1,1,6,0.00,34.00,37.00,0.20,0.00,0.00,0.00,0.00,'X.KAY.EFT.1/6/0','XKAYEFT160',0,6,6,'2022-08-20 10:20:21','2022-08-20 10:20:21'),(12,1,1,6,2.00,0.00,37.00,0.20,0.00,0.00,0.00,0.00,'X.KAY.EFT.1/6/1','XKAYEFT161',0,6,6,'2022-08-20 10:20:21','2022-08-20 10:20:21'),(13,1,1,7,0.00,36.00,36.00,0.20,0.00,0.00,0.00,0.00,'X.KAY.EFT.1/7/0','XKAYEFT170',0,6,6,'2022-08-20 10:20:33','2022-08-20 10:20:33'),(14,1,1,7,2.00,0.00,36.00,0.20,0.00,0.00,0.00,0.00,'X.KAY.EFT.1/7/1','XKAYEFT171',0,6,6,'2022-08-20 10:20:33','2022-08-20 10:20:33'),(15,1,1,8,0.00,37.00,38.00,0.20,0.00,0.00,0.00,0.00,'X.KAY.EFT.1/8/0','XKAYEFT180',0,6,6,'2022-08-20 10:20:41','2022-08-20 10:20:41'),(16,1,1,8,1.00,0.00,38.00,0.20,0.00,0.00,0.00,0.00,'X.KAY.EFT.1/8/1','XKAYEFT181',0,6,6,'2022-08-20 10:20:41','2022-08-20 10:20:41'),(17,1,1,9,0.00,38.00,39.00,0.20,0.00,0.00,0.00,0.00,'X.KAY.EFT.1/9/0','XKAYEFT190',0,6,6,'2022-08-20 10:20:53','2022-08-20 10:20:53'),(18,1,1,9,1.00,0.00,39.00,0.20,0.00,0.00,0.00,0.00,'X.KAY.EFT.1/9/1','XKAYEFT191',0,6,6,'2022-08-20 10:20:53','2022-08-20 10:20:53'),(19,1,1,10,0.00,27.00,30.00,0.20,0.00,0.00,0.00,0.00,'X.KAY.EFT.1/10/0','XKAYEFT1100',0,6,6,'2022-08-20 10:21:19','2022-08-20 10:21:19'),(20,1,1,10,2.00,0.00,30.00,0.20,0.00,0.00,0.00,0.00,'X.KAY.EFT.1/10/1','XKAYEFT1101',0,6,6,'2022-08-20 10:21:19','2022-08-20 10:21:19');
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
) ENGINE=InnoDB AUTO_INCREMENT=397 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `histories`
--

LOCK TABLES `histories` WRITE;
/*!40000 ALTER TABLE `histories` DISABLE KEYS */;
INSERT INTO `histories` VALUES (1,'Register','Pendaftaran Akun berhasil','success','user-add',1,1,1,'2022-08-19 18:39:53','2022-08-19 18:39:53'),(2,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,1,1,'2022-08-19 18:39:53','2022-08-19 18:39:53'),(3,'Register','Pendaftaran Akun berhasil','success','user-add',1,2,2,'2022-08-19 18:39:53','2022-08-19 18:39:53'),(4,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,2,2,'2022-08-19 18:39:53','2022-08-19 18:39:53'),(5,'Register','Pendaftaran Akun berhasil','success','user-add',1,3,3,'2022-08-19 18:39:53','2022-08-19 18:39:53'),(6,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,3,3,'2022-08-19 18:39:53','2022-08-19 18:39:53'),(7,'Register','Pendaftaran Akun berhasil','success','user-add',1,4,4,'2022-08-19 18:39:53','2022-08-19 18:39:53'),(8,'Unconfirm User','Akun Anda belum diverifikasi','danger','user-remove',1,4,4,'2022-08-19 18:39:53','2022-08-19 18:39:53'),(9,'Register','Pendaftaran Akun berhasil','success','user-add',1,5,5,'2022-08-19 18:39:53','2022-08-19 18:39:53'),(10,'Confirm User','Akun Anda Terkonfirmasi','success','user-add',1,5,5,'2022-08-19 18:39:53','2022-08-19 18:39:53'),(11,'Logout','Logout berhasil','success','user-remove',1,5,5,'2022-08-20 01:40:51','2022-08-20 01:40:51'),(12,'Login','Login berhasil','success','user-check',1,1,1,'2022-08-20 09:15:44','2022-08-20 09:15:44'),(13,'Logout','Logout berhasil','success','user-remove',1,1,1,'2022-08-20 09:17:08','2022-08-20 09:17:08'),(14,'Register','Pendaftaran Akun berhasil','success','user-add',1,6,6,'2022-08-20 09:19:17','2022-08-20 09:19:17'),(15,'Login','Login berhasil','success','user-check',1,1,1,'2022-08-20 09:20:02','2022-08-20 09:20:02'),(16,'Confirm User','Konfirmasi User antonio13@gmail.com','success','user-check',1,1,1,'2022-08-20 09:20:14','2022-08-20 09:20:14'),(17,'Confirm User','Akun Anda Terkonfirmasi','success','user-check',1,6,6,'2022-08-20 09:20:14','2022-08-20 09:20:14'),(18,'Logout','Logout berhasil','success','user-remove',1,1,1,'2022-08-20 09:20:29','2022-08-20 09:20:29'),(19,'Login','Login berhasil','success','user-check',1,6,6,'2022-08-20 09:20:38','2022-08-20 09:20:38'),(20,'Update Profile','Update Data Profil','success','account-setting',1,6,6,'2022-08-20 09:21:10','2022-08-20 09:21:10'),(21,'Add Supplier','Tambah Supplier: JMS - James','success','plus',1,6,6,'2022-08-20 09:23:19','2022-08-20 09:23:19'),(22,'Add Supplier','Tambah Supplier: GRD - Gerrad','success','plus',1,6,6,'2022-08-20 09:23:36','2022-08-20 09:23:36'),(23,'Deactivate Supplier','Nonaktif Supplier: JMS - James','danger','trash',1,6,6,'2022-08-20 09:23:47','2022-08-20 09:23:47'),(24,'Edit Supplier','Edit Supplier: GED - Gerrads','success','edit',1,6,6,'2022-08-20 09:24:05','2022-08-20 09:24:05'),(25,'Edit Supplier','Edit Supplier: GRD - Gerrad','success','edit',1,6,6,'2022-08-20 09:24:14','2022-08-20 09:24:14'),(26,'Edit Supplier','Edit Supplier: GRD - Gerrad','success','edit',1,6,6,'2022-08-20 09:24:14','2022-08-20 09:24:14'),(27,'Edit Supplier','Edit Supplier: GES - Gerras','success','edit',1,6,6,'2022-08-20 09:24:38','2022-08-20 09:24:38'),(28,'Edit Supplier','Edit Supplier: GES - Gerras','success','edit',1,6,6,'2022-08-20 09:24:38','2022-08-20 09:24:38'),(29,'Edit Supplier','Edit Supplier: GES - Gerras','success','edit',1,6,6,'2022-08-20 09:24:38','2022-08-20 09:24:38'),(30,'Add Supplier','Tambah Supplier: THM - Thomas','success','plus',1,6,6,'2022-08-20 09:25:07','2022-08-20 09:25:07'),(31,'Edit Supplier','Edit Supplier: THZ - Thomaz','success','edit',1,6,6,'2022-08-20 09:25:22','2022-08-20 09:25:22'),(32,'Edit Supplier','Edit Supplier: THA - Thoma','success','edit',1,6,6,'2022-08-20 09:25:33','2022-08-20 09:25:33'),(33,'Edit Supplier','Edit Supplier: THA - Thoma','success','edit',1,6,6,'2022-08-20 09:25:33','2022-08-20 09:25:33'),(34,'Add Raw Materials','Tambah Bahan Baku: CBE - Cabai Panjang','success','plus',1,6,6,'2022-08-20 09:27:04','2022-08-20 09:27:04'),(35,'Add Raw Materials','Tambah Bahan Baku: JHE - Jahe','success','plus',1,6,6,'2022-08-20 09:27:25','2022-08-20 09:27:25'),(36,'Edit Raw Material','Edit Bahan Baku: CBA - Cabai Pendek','success','edit',1,6,6,'2022-08-20 09:27:39','2022-08-20 09:27:39'),(37,'Edit Raw Material','Edit Bahan Baku: CBI - Cabai Segar','success','edit',1,6,6,'2022-08-20 09:27:52','2022-08-20 09:27:52'),(38,'Edit Raw Material','Edit Bahan Baku: CBI - Cabai Segar','success','edit',1,6,6,'2022-08-20 09:27:52','2022-08-20 09:27:52'),(39,'Deactivate Raw Material','Nonaktif Bahan Baku: CBI - Cabai Segar','danger','trash',1,6,6,'2022-08-20 09:28:14','2022-08-20 09:28:14'),(40,'Edit Supplier','Edit Supplier: THA - Thomas','success','edit',1,6,6,'2022-08-20 09:28:59','2022-08-20 09:28:59'),(41,'Edit Supplier','Edit Supplier: LPR - Lampard','success','edit',1,6,6,'2022-08-20 09:29:13','2022-08-20 09:29:13'),(42,'Edit Supplier','Edit Supplier: LPR - Lampard','success','edit',1,6,6,'2022-08-20 09:29:13','2022-08-20 09:29:13'),(43,'Add Supplier','Tambah Supplier: DST - Dustin','success','plus',1,6,6,'2022-08-20 09:29:40','2022-08-20 09:29:40'),(44,'Deactivate Supplier','Nonaktif Supplier: LPR - Lampard','danger','trash',1,6,6,'2022-08-20 09:29:46','2022-08-20 09:29:46'),(45,'Deactivate Supplier','Nonaktif Supplier: LPR - Lampard','danger','trash',1,6,6,'2022-08-20 09:29:48','2022-08-20 09:29:48'),(46,'Add Supplier','Tambah Supplier: TRT - Tretan','success','plus',1,6,6,'2022-08-20 09:29:57','2022-08-20 09:29:57'),(47,'Edit Supplier','Edit Supplier: DUS - Dustinz','success','edit',1,6,6,'2022-08-20 09:30:05','2022-08-20 09:30:05'),(48,'Edit Supplier','Edit Supplier: DTZ - Dustinz Tiffany','success','edit',1,6,6,'2022-08-20 09:30:25','2022-08-20 09:30:25'),(49,'Edit Supplier','Edit Supplier: DTZ - Dustinz Tiffany','success','edit',1,6,6,'2022-08-20 09:30:25','2022-08-20 09:30:25'),(50,'Edit Supplier','Edit Supplier: TRE - Tretan Muslim','success','edit',1,6,6,'2022-08-20 09:30:34','2022-08-20 09:30:34'),(51,'Edit Supplier','Edit Supplier: TRE - Tretan Muslim','success','edit',1,6,6,'2022-08-20 09:30:34','2022-08-20 09:30:34'),(52,'Edit Supplier','Edit Supplier: TRE - Tretan Muslim','success','edit',1,6,6,'2022-08-20 09:30:34','2022-08-20 09:30:34'),(53,'Edit Supplier','Edit Supplier: TTM - Tretan Muslimz','success','edit',1,6,6,'2022-08-20 09:30:45','2022-08-20 09:30:45'),(54,'Edit Supplier','Edit Supplier: TTM - Tretan Muslimz','success','edit',1,6,6,'2022-08-20 09:30:46','2022-08-20 09:30:46'),(55,'Edit Supplier','Edit Supplier: TTM - Tretan Muslimz','success','edit',1,6,6,'2022-08-20 09:30:46','2022-08-20 09:30:46'),(56,'Edit Supplier','Edit Supplier: TTM - Tretan Muslimz','success','edit',1,6,6,'2022-08-20 09:30:46','2022-08-20 09:30:46'),(57,'Deactivate Supplier','Nonaktif Supplier: TTM - Tretan Muslimz','danger','trash',1,6,6,'2022-08-20 09:31:00','2022-08-20 09:31:00'),(58,'Deactivate Supplier','Nonaktif Supplier: TTM - Tretan Muslimz','danger','trash',1,6,6,'2022-08-20 09:31:03','2022-08-20 09:31:03'),(59,'Add Supplier','Tambah Supplier: MES - Messi','success','plus',1,6,6,'2022-08-20 09:31:19','2022-08-20 09:31:19'),(60,'Add Supplier','Tambah Supplier: CR7 - Ronaldo','success','plus',1,6,6,'2022-08-20 09:31:27','2022-08-20 09:31:27'),(61,'Edit Supplier','Edit Supplier: LM10 - Leo Messi','success','edit',1,6,6,'2022-08-20 09:31:55','2022-08-20 09:31:55'),(62,'Edit Supplier','Edit Supplier: MSS - Messsi','success','edit',1,6,6,'2022-08-20 09:32:15','2022-08-20 09:32:15'),(63,'Edit Supplier','Edit Supplier: MSS - Messsi','success','edit',1,6,6,'2022-08-20 09:32:15','2022-08-20 09:32:15'),(64,'Edit Supplier','Edit Supplier: RON - Ronaldo Santos','success','edit',1,6,6,'2022-08-20 09:32:30','2022-08-20 09:32:30'),(65,'Edit Supplier','Edit Supplier: RON - Ronaldo Santos','success','edit',1,6,6,'2022-08-20 09:32:30','2022-08-20 09:32:30'),(66,'Edit Supplier','Edit Supplier: RON - Ronaldo Santos','success','edit',1,6,6,'2022-08-20 09:32:30','2022-08-20 09:32:30'),(67,'Deactivate Supplier','Nonaktif Supplier: RON - Ronaldo Santos','danger','trash',1,6,6,'2022-08-20 09:32:37','2022-08-20 09:32:37'),(68,'Deactivate Supplier','Nonaktif Supplier: RON - Ronaldo Santos','danger','trash',1,6,6,'2022-08-20 09:32:39','2022-08-20 09:32:39'),(69,'Add Supplier','Tambah Supplier: RIO - Rio','success','plus',1,6,6,'2022-08-20 09:32:51','2022-08-20 09:32:51'),(70,'Add Supplier','Tambah Supplier: MGH - Maguaire','success','plus',1,6,6,'2022-08-20 09:32:58','2022-08-20 09:32:58'),(71,'Edit Supplier','Edit Supplier: HMG - Harry Maguaire','success','edit',1,6,6,'2022-08-20 09:33:09','2022-08-20 09:33:09'),(72,'Edit Supplier','Edit Supplier: HMG - Harry Maguaire','success','edit',1,6,6,'2022-08-20 09:33:09','2022-08-20 09:33:09'),(73,'Edit Supplier','Edit Supplier: HMG - Harry Maguaire','success','edit',1,6,6,'2022-08-20 09:33:09','2022-08-20 09:33:09'),(74,'Edit Supplier','Edit Supplier: HMG - Harry Maguaire','success','edit',1,6,6,'2022-08-20 09:33:09','2022-08-20 09:33:09'),(75,'Edit Supplier','Edit Supplier: HMI - Harry Maguaer','success','edit',1,6,6,'2022-08-20 09:33:27','2022-08-20 09:33:27'),(76,'Edit Supplier','Edit Supplier: HMI - Harry Maguaer','success','edit',1,6,6,'2022-08-20 09:33:27','2022-08-20 09:33:27'),(77,'Edit Supplier','Edit Supplier: HMI - Harry Maguaer','success','edit',1,6,6,'2022-08-20 09:33:27','2022-08-20 09:33:27'),(78,'Edit Supplier','Edit Supplier: HMI - Harry Maguaer','success','edit',1,6,6,'2022-08-20 09:33:27','2022-08-20 09:33:27'),(79,'Edit Supplier','Edit Supplier: HMI - Harry Maguaer','success','edit',1,6,6,'2022-08-20 09:33:28','2022-08-20 09:33:28'),(80,'Edit Supplier','Edit Supplier: GMH - Gerry Maguir','success','edit',1,6,6,'2022-08-20 09:33:43','2022-08-20 09:33:43'),(81,'Edit Supplier','Edit Supplier: GMH - Gerry Maguir','success','edit',1,6,6,'2022-08-20 09:33:43','2022-08-20 09:33:43'),(82,'Edit Supplier','Edit Supplier: GMH - Gerry Maguir','success','edit',1,6,6,'2022-08-20 09:33:43','2022-08-20 09:33:43'),(83,'Edit Supplier','Edit Supplier: GMH - Gerry Maguir','success','edit',1,6,6,'2022-08-20 09:33:43','2022-08-20 09:33:43'),(84,'Edit Supplier','Edit Supplier: GMH - Gerry Maguir','success','edit',1,6,6,'2022-08-20 09:33:43','2022-08-20 09:33:43'),(85,'Edit Supplier','Edit Supplier: GMH - Gerry Maguir','success','edit',1,6,6,'2022-08-20 09:33:43','2022-08-20 09:33:43'),(86,'Edit Supplier','Edit Supplier: GMI - Gerry Maguire','success','edit',1,6,6,'2022-08-20 09:33:51','2022-08-20 09:33:51'),(87,'Edit Supplier','Edit Supplier: GMI - Gerry Maguire','success','edit',1,6,6,'2022-08-20 09:33:52','2022-08-20 09:33:52'),(88,'Edit Supplier','Edit Supplier: GMI - Gerry Maguire','success','edit',1,6,6,'2022-08-20 09:33:52','2022-08-20 09:33:52'),(89,'Edit Supplier','Edit Supplier: GMI - Gerry Maguire','success','edit',1,6,6,'2022-08-20 09:33:52','2022-08-20 09:33:52'),(90,'Edit Supplier','Edit Supplier: GMI - Gerry Maguire','success','edit',1,6,6,'2022-08-20 09:33:52','2022-08-20 09:33:52'),(91,'Edit Supplier','Edit Supplier: GMI - Gerry Maguire','success','edit',1,6,6,'2022-08-20 09:33:52','2022-08-20 09:33:52'),(92,'Edit Supplier','Edit Supplier: GMI - Gerry Maguire','success','edit',1,6,6,'2022-08-20 09:33:52','2022-08-20 09:33:52'),(93,'Edit Supplier','Edit Supplier: GMII - Gerry Maguiree','success','edit',1,6,6,'2022-08-20 09:34:02','2022-08-20 09:34:02'),(94,'Edit Supplier','Edit Supplier: GMII - Gerry Maguiree','success','edit',1,6,6,'2022-08-20 09:34:02','2022-08-20 09:34:02'),(95,'Edit Supplier','Edit Supplier: GMII - Gerry Maguiree','success','edit',1,6,6,'2022-08-20 09:34:02','2022-08-20 09:34:02'),(96,'Edit Supplier','Edit Supplier: GMII - Gerry Maguiree','success','edit',1,6,6,'2022-08-20 09:34:02','2022-08-20 09:34:02'),(97,'Edit Supplier','Edit Supplier: GMII - Gerry Maguiree','success','edit',1,6,6,'2022-08-20 09:34:02','2022-08-20 09:34:02'),(98,'Edit Supplier','Edit Supplier: GMII - Gerry Maguiree','success','edit',1,6,6,'2022-08-20 09:34:02','2022-08-20 09:34:02'),(99,'Edit Supplier','Edit Supplier: GMII - Gerry Maguiree','success','edit',1,6,6,'2022-08-20 09:34:02','2022-08-20 09:34:02'),(100,'Edit Supplier','Edit Supplier: GMII - Gerry Maguiree','success','edit',1,6,6,'2022-08-20 09:34:02','2022-08-20 09:34:02'),(101,'Edit Supplier','Edit Supplier: SON - Son','success','edit',1,6,6,'2022-08-20 09:34:12','2022-08-20 09:34:12'),(102,'Edit Supplier','Edit Supplier: SON - Son','success','edit',1,6,6,'2022-08-20 09:34:12','2022-08-20 09:34:12'),(103,'Edit Supplier','Edit Supplier: SON - Son','success','edit',1,6,6,'2022-08-20 09:34:12','2022-08-20 09:34:12'),(104,'Edit Supplier','Edit Supplier: SON - Son','success','edit',1,6,6,'2022-08-20 09:34:13','2022-08-20 09:34:13'),(105,'Edit Supplier','Edit Supplier: SON - Son','success','edit',1,6,6,'2022-08-20 09:34:13','2022-08-20 09:34:13'),(106,'Edit Supplier','Edit Supplier: SON - Son','success','edit',1,6,6,'2022-08-20 09:34:13','2022-08-20 09:34:13'),(107,'Edit Supplier','Edit Supplier: SON - Son','success','edit',1,6,6,'2022-08-20 09:34:13','2022-08-20 09:34:13'),(108,'Edit Supplier','Edit Supplier: SON - Son','success','edit',1,6,6,'2022-08-20 09:34:13','2022-08-20 09:34:13'),(109,'Edit Supplier','Edit Supplier: SON - Son','success','edit',1,6,6,'2022-08-20 09:34:13','2022-08-20 09:34:13'),(110,'Deactivate Supplier','Nonaktif Supplier: SON - Son','danger','trash',1,6,6,'2022-08-20 09:35:43','2022-08-20 09:35:43'),(111,'Deactivate Supplier','Nonaktif Supplier: SON - Son','danger','trash',1,6,6,'2022-08-20 09:35:47','2022-08-20 09:35:47'),(112,'Add Supplier','Tambah Supplier: SUZ - Suarez','success','plus',1,6,6,'2022-08-20 09:35:58','2022-08-20 09:35:58'),(113,'Add Raw Materials','Tambah Bahan Baku: RMP - Rempah','success','plus',1,6,6,'2022-08-20 09:36:13','2022-08-20 09:36:13'),(114,'Edit Raw Material','Edit Bahan Baku: JAH - Jahe Merah','success','edit',1,6,6,'2022-08-20 09:36:24','2022-08-20 09:36:24'),(115,'Edit Raw Material','Edit Bahan Baku: JAC - Jahe Cokelat','success','edit',1,6,6,'2022-08-20 09:36:46','2022-08-20 09:36:46'),(116,'Edit Raw Material','Edit Bahan Baku: JAC - Jahe Cokelat','success','edit',1,6,6,'2022-08-20 09:36:46','2022-08-20 09:36:46'),(117,'Edit Raw Material','Edit Bahan Baku: REM - Rempah Rempah','success','edit',1,6,6,'2022-08-20 09:36:58','2022-08-20 09:36:58'),(118,'Edit Raw Material','Edit Bahan Baku: REM - Rempah Rempah','success','edit',1,6,6,'2022-08-20 09:36:58','2022-08-20 09:36:58'),(119,'Edit Raw Material','Edit Bahan Baku: REM - Rempah Rempah','success','edit',1,6,6,'2022-08-20 09:36:58','2022-08-20 09:36:58'),(120,'Deactivate Raw Material','Nonaktif Bahan Baku: REM - Rempah Rempah','danger','trash',1,6,6,'2022-08-20 09:39:43','2022-08-20 09:39:43'),(121,'Deactivate Raw Material','Nonaktif Bahan Baku: REM - Rempah Rempah','danger','trash',1,6,6,'2022-08-20 09:39:45','2022-08-20 09:39:45'),(122,'Add Raw Materials','Tambah Bahan Baku: KAP - Kapas','success','plus',1,6,6,'2022-08-20 09:39:53','2022-08-20 09:39:53'),(123,'Add Raw Materials','Tambah Bahan Baku: TSU - Tisu','success','plus',1,6,6,'2022-08-20 09:40:03','2022-08-20 09:40:03'),(124,'Edit Raw Material','Edit Bahan Baku: KAM - Kapas Merah','success','edit',1,6,6,'2022-08-20 09:40:18','2022-08-20 09:40:18'),(125,'Edit Raw Material','Edit Bahan Baku: KAM - Kapas Merah','success','edit',1,6,6,'2022-08-20 09:40:18','2022-08-20 09:40:18'),(126,'Edit Raw Material','Edit Bahan Baku: KAM - Kapas Merah','success','edit',1,6,6,'2022-08-20 09:40:18','2022-08-20 09:40:18'),(127,'Edit Raw Material','Edit Bahan Baku: KAM - Kapas Merah','success','edit',1,6,6,'2022-08-20 09:40:18','2022-08-20 09:40:18'),(128,'Edit Raw Material','Edit Bahan Baku: KAM - Kapas Merah','success','edit',1,6,6,'2022-08-20 09:40:19','2022-08-20 09:40:19'),(129,'Edit Raw Material','Edit Bahan Baku: KAM - Kapas Merah','success','edit',1,6,6,'2022-08-20 09:40:19','2022-08-20 09:40:19'),(130,'Edit Raw Material','Edit Bahan Baku: KAP - Kapas Putih','success','edit',1,6,6,'2022-08-20 09:40:33','2022-08-20 09:40:33'),(131,'Edit Raw Material','Edit Bahan Baku: KAP - Kapas Putih','success','edit',1,6,6,'2022-08-20 09:40:34','2022-08-20 09:40:34'),(132,'Edit Raw Material','Edit Bahan Baku: KAP - Kapas Putih','success','edit',1,6,6,'2022-08-20 09:40:34','2022-08-20 09:40:34'),(133,'Edit Raw Material','Edit Bahan Baku: KAP - Kapas Putih','success','edit',1,6,6,'2022-08-20 09:40:34','2022-08-20 09:40:34'),(134,'Edit Raw Material','Edit Bahan Baku: KAP - Kapas Putih','success','edit',1,6,6,'2022-08-20 09:40:34','2022-08-20 09:40:34'),(135,'Edit Raw Material','Edit Bahan Baku: KAP - Kapas Putih','success','edit',1,6,6,'2022-08-20 09:40:34','2022-08-20 09:40:34'),(136,'Edit Raw Material','Edit Bahan Baku: KAP - Kapas Putih','success','edit',1,6,6,'2022-08-20 09:40:34','2022-08-20 09:40:34'),(137,'Edit Raw Material','Edit Bahan Baku: TIS - Tisu Putih','success','edit',1,6,6,'2022-08-20 09:40:48','2022-08-20 09:40:48'),(138,'Edit Raw Material','Edit Bahan Baku: TIS - Tisu Putih','success','edit',1,6,6,'2022-08-20 09:40:48','2022-08-20 09:40:48'),(139,'Edit Raw Material','Edit Bahan Baku: TIS - Tisu Putih','success','edit',1,6,6,'2022-08-20 09:40:49','2022-08-20 09:40:49'),(140,'Edit Raw Material','Edit Bahan Baku: TIS - Tisu Putih','success','edit',1,6,6,'2022-08-20 09:40:49','2022-08-20 09:40:49'),(141,'Edit Raw Material','Edit Bahan Baku: TIS - Tisu Putih','success','edit',1,6,6,'2022-08-20 09:40:49','2022-08-20 09:40:49'),(142,'Edit Raw Material','Edit Bahan Baku: TIS - Tisu Putih','success','edit',1,6,6,'2022-08-20 09:40:49','2022-08-20 09:40:49'),(143,'Edit Raw Material','Edit Bahan Baku: TIS - Tisu Putih','success','edit',1,6,6,'2022-08-20 09:40:49','2022-08-20 09:40:49'),(144,'Edit Raw Material','Edit Bahan Baku: TIS - Tisu Putih','success','edit',1,6,6,'2022-08-20 09:40:49','2022-08-20 09:40:49'),(145,'Deactivate Raw Material','Nonaktif Bahan Baku: TIS - Tisu Putih','danger','trash',1,6,6,'2022-08-20 09:42:33','2022-08-20 09:42:33'),(146,'Deactivate Raw Material','Nonaktif Bahan Baku: TIS - Tisu Putih','danger','trash',1,6,6,'2022-08-20 09:42:36','2022-08-20 09:42:36'),(147,'Add Raw Materials','Tambah Bahan Baku: KAY - Kayu','success','plus',1,6,6,'2022-08-20 09:42:47','2022-08-20 09:42:47'),(148,'Edit Supplier','Edit Supplier: EFT - Elmassalafi','success','edit',1,6,6,'2022-08-20 09:43:21','2022-08-20 09:43:21'),(149,'Add Label','Tambah Label Berhasil - X.KAY.EFT.1','success','check',1,6,6,'2022-08-20 09:43:32','2022-08-20 09:43:32'),(150,'Add Sack Weight','Tambah Berat Sak - 0.2 Kg','success','plus',1,6,6,'2022-08-20 09:44:21','2022-08-20 09:44:21'),(151,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/1','success','plus',1,6,6,'2022-08-20 09:44:23','2022-08-20 09:44:23'),(152,'Update Detail Label','Update Detail Label - 1','success','plus',1,6,6,'2022-08-20 09:44:27','2022-08-20 09:44:27'),(153,'Print Detail Label','Print Detail Label - 11','success','plus',1,6,6,'2022-08-20 09:44:27','2022-08-20 09:44:27'),(154,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/2','success','plus',1,6,6,'2022-08-20 09:44:30','2022-08-20 09:44:30'),(155,'Update Detail Label','Update Detail Label - 1','success','plus',1,6,6,'2022-08-20 09:44:35','2022-08-20 09:44:35'),(156,'Print Detail Label','Print Detail Label - 12','success','plus',1,6,6,'2022-08-20 09:44:35','2022-08-20 09:44:35'),(157,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/3','success','plus',1,6,6,'2022-08-20 09:44:37','2022-08-20 09:44:37'),(158,'Update Detail Label','Update Detail Label - 1','success','plus',1,6,6,'2022-08-20 09:44:42','2022-08-20 09:44:42'),(159,'Print Detail Label','Print Detail Label - 13','success','plus',1,6,6,'2022-08-20 09:44:42','2022-08-20 09:44:42'),(160,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/4','success','plus',1,6,6,'2022-08-20 09:44:44','2022-08-20 09:44:44'),(161,'Update Detail Label','Update Detail Label - 1','success','plus',1,6,6,'2022-08-20 09:44:51','2022-08-20 09:44:51'),(162,'Print Detail Label','Print Detail Label - 14','success','plus',1,6,6,'2022-08-20 09:44:51','2022-08-20 09:44:51'),(163,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/5','success','plus',1,6,6,'2022-08-20 09:44:55','2022-08-20 09:44:55'),(164,'Update Detail Label','Update Detail Label - 1','success','plus',1,6,6,'2022-08-20 09:45:01','2022-08-20 09:45:01'),(165,'Print Detail Label','Print Detail Label - 15','success','plus',1,6,6,'2022-08-20 09:45:01','2022-08-20 09:45:01'),(166,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/6','success','plus',1,6,6,'2022-08-20 09:45:13','2022-08-20 09:45:13'),(167,'Update Detail Label','Update Detail Label - 1','success','plus',1,6,6,'2022-08-20 09:45:26','2022-08-20 09:45:26'),(168,'Print Detail Label','Print Detail Label - 16','success','plus',1,6,6,'2022-08-20 09:45:26','2022-08-20 09:45:26'),(169,'Update Detail Label','Update Detail Label - 16','success','plus',1,6,6,'2022-08-20 09:45:31','2022-08-20 09:45:31'),(170,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/6','success','plus',1,6,6,'2022-08-20 09:45:34','2022-08-20 09:45:34'),(171,'Update Detail Label','Update Detail Label - 16','success','plus',1,6,6,'2022-08-20 09:45:37','2022-08-20 09:45:37'),(172,'Print Detail Label','Print Detail Label - 11-2-3-4-5','success','plus',1,6,6,'2022-08-20 09:45:55','2022-08-20 09:45:55'),(173,'Update Detail Label','Update Detail Label - 15','success','plus',1,6,6,'2022-08-20 09:46:00','2022-08-20 09:46:00'),(174,'Update Detail Label','Update Detail Label - 13','success','plus',1,6,6,'2022-08-20 09:46:01','2022-08-20 09:46:01'),(175,'Update Detail Label','Update Detail Label - 14','success','plus',1,6,6,'2022-08-20 09:46:02','2022-08-20 09:46:02'),(176,'Update Detail Label','Update Detail Label - 12','success','plus',1,6,6,'2022-08-20 09:46:03','2022-08-20 09:46:03'),(177,'Update Detail Label','Update Detail Label - 11','success','plus',1,6,6,'2022-08-20 09:46:04','2022-08-20 09:46:04'),(178,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/1','success','plus',1,6,6,'2022-08-20 09:46:08','2022-08-20 09:46:08'),(179,'Update Detail Label','Update Detail Label - 1','success','plus',1,6,6,'2022-08-20 09:46:14','2022-08-20 09:46:14'),(180,'Print Detail Label','Print Detail Label - 11','success','plus',1,6,6,'2022-08-20 09:46:14','2022-08-20 09:46:14'),(181,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/2','success','plus',1,6,6,'2022-08-20 09:46:17','2022-08-20 09:46:17'),(182,'Update Detail Label','Update Detail Label - 1','success','plus',1,6,6,'2022-08-20 09:46:23','2022-08-20 09:46:23'),(183,'Print Detail Label','Print Detail Label - 12','success','plus',1,6,6,'2022-08-20 09:46:23','2022-08-20 09:46:23'),(184,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/3','success','plus',1,6,6,'2022-08-20 09:46:25','2022-08-20 09:46:25'),(185,'Update Detail Label','Update Detail Label - 1','success','plus',1,6,6,'2022-08-20 09:46:34','2022-08-20 09:46:34'),(186,'Print Detail Label','Print Detail Label - 13','success','plus',1,6,6,'2022-08-20 09:46:34','2022-08-20 09:46:34'),(187,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/4','success','plus',1,6,6,'2022-08-20 09:46:36','2022-08-20 09:46:36'),(188,'Update Detail Label','Update Detail Label - 1','success','plus',1,6,6,'2022-08-20 09:46:41','2022-08-20 09:46:41'),(189,'Print Detail Label','Print Detail Label - 14','success','plus',1,6,6,'2022-08-20 09:46:42','2022-08-20 09:46:42'),(190,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/5','success','plus',1,6,6,'2022-08-20 09:46:44','2022-08-20 09:46:44'),(191,'Update Detail Label','Update Detail Label - 1','success','plus',1,6,6,'2022-08-20 09:46:50','2022-08-20 09:46:50'),(192,'Print Detail Label','Print Detail Label - 15','success','plus',1,6,6,'2022-08-20 09:46:50','2022-08-20 09:46:50'),(193,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/6','success','plus',1,6,6,'2022-08-20 09:46:53','2022-08-20 09:46:53'),(194,'Update Detail Label','Update Detail Label - 1','success','plus',1,6,6,'2022-08-20 09:46:57','2022-08-20 09:46:57'),(195,'Print Detail Label','Print Detail Label - 16','success','plus',1,6,6,'2022-08-20 09:46:57','2022-08-20 09:46:57'),(196,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/7','success','plus',1,6,6,'2022-08-20 09:46:58','2022-08-20 09:46:58'),(197,'Update Detail Label','Update Detail Label - 1','success','plus',1,6,6,'2022-08-20 09:47:03','2022-08-20 09:47:03'),(198,'Print Detail Label','Print Detail Label - 17','success','plus',1,6,6,'2022-08-20 09:47:04','2022-08-20 09:47:04'),(199,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/8','success','plus',1,6,6,'2022-08-20 09:47:06','2022-08-20 09:47:06'),(200,'Update Detail Label','Update Detail Label - 1','success','plus',1,6,6,'2022-08-20 09:47:11','2022-08-20 09:47:11'),(201,'Print Detail Label','Print Detail Label - 18','success','plus',1,6,6,'2022-08-20 09:47:12','2022-08-20 09:47:12'),(202,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/9','success','plus',1,6,6,'2022-08-20 09:47:16','2022-08-20 09:47:16'),(203,'Update Detail Label','Update Detail Label - 1','success','plus',1,6,6,'2022-08-20 09:47:20','2022-08-20 09:47:20'),(204,'Print Detail Label','Print Detail Label - 19','success','plus',1,6,6,'2022-08-20 09:47:21','2022-08-20 09:47:21'),(205,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/10','success','plus',1,6,6,'2022-08-20 09:47:26','2022-08-20 09:47:26'),(206,'Update Detail Label','Update Detail Label - 1','success','plus',1,6,6,'2022-08-20 09:47:29','2022-08-20 09:47:29'),(207,'Print Detail Label','Print Detail Label - 110','success','plus',1,6,6,'2022-08-20 09:47:29','2022-08-20 09:47:29'),(208,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/11','success','plus',1,6,6,'2022-08-20 09:47:33','2022-08-20 09:47:33'),(209,'Update Detail Label','Update Detail Label - 1','success','plus',1,6,6,'2022-08-20 09:47:45','2022-08-20 09:47:45'),(210,'Print Detail Label','Print Detail Label - 111','success','plus',1,6,6,'2022-08-20 09:47:45','2022-08-20 09:47:45'),(211,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/12','success','plus',1,6,6,'2022-08-20 09:47:48','2022-08-20 09:47:48'),(212,'Update Detail Label','Update Detail Label - 1','success','plus',1,6,6,'2022-08-20 09:47:51','2022-08-20 09:47:51'),(213,'Print Detail Label','Print Detail Label - 112','success','plus',1,6,6,'2022-08-20 09:47:51','2022-08-20 09:47:51'),(214,'Add Detail Label','Tambah Detail Label - X.KAY.EFT.1/13','success','plus',1,6,6,'2022-08-20 09:47:56','2022-08-20 09:47:56'),(215,'Update Detail Label','Update Detail Label - 1','success','plus',1,6,6,'2022-08-20 09:48:02','2022-08-20 09:48:02'),(216,'Print Detail Label','Print Detail Label - 113','success','plus',1,6,6,'2022-08-20 09:48:02','2022-08-20 09:48:02'),(217,'Print Detail Label','Print Detail Label - 11-2-3-4-5-6-7-8-9-10-11-12-13','success','plus',1,6,6,'2022-08-20 09:48:17','2022-08-20 09:48:17'),(218,'Add User','Tambah User husen13@gmail.com','success','plus',1,6,6,'2022-08-20 09:50:59','2022-08-20 09:50:59'),(220,'Logout','Logout berhasil','success','user-remove',1,6,6,'2022-08-20 09:51:06','2022-08-20 09:51:06'),(221,'Login','Login berhasil','success','user-check',1,6,6,'2022-08-20 09:51:22','2022-08-20 09:51:22'),(222,'Confirm User','Konfirmasi User husen13@gmail.com','success','user-check',1,6,6,'2022-08-20 09:51:35','2022-08-20 09:51:35'),(224,'Logout','Logout berhasil','success','user-remove',1,6,6,'2022-08-20 09:51:40','2022-08-20 09:51:40'),(227,'Login','Login berhasil','success','user-check',1,6,6,'2022-08-20 09:52:15','2022-08-20 09:52:15'),(228,'Add User','Tambah User adam77@gmail.com','success','plus',1,6,6,'2022-08-20 09:52:38','2022-08-20 09:52:38'),(229,'Add User','Registrasi User oleh Admin','success','user-add',1,8,8,'2022-08-20 09:52:38','2022-08-20 09:52:38'),(230,'Logout','Logout berhasil','success','user-remove',1,6,6,'2022-08-20 09:53:09','2022-08-20 09:53:09'),(231,'Login','Login berhasil','success','user-check',1,6,6,'2022-08-20 09:53:24','2022-08-20 09:53:24'),(232,'Confirm User','Konfirmasi User adam77@gmail.com','success','user-check',1,6,6,'2022-08-20 09:53:36','2022-08-20 09:53:36'),(233,'Confirm User','Akun Anda Terkonfirmasi','success','user-check',1,8,8,'2022-08-20 09:53:36','2022-08-20 09:53:36'),(234,'Update User','Update User adam777@gmail.com','success','edit',1,6,6,'2022-08-20 09:53:46','2022-08-20 09:53:46'),(235,'Delete User','Hapus User husen13@gmail.com','danger','user-cross',1,6,6,'2022-08-20 09:54:05','2022-08-20 09:54:05'),(236,'Logout','Logout berhasil','success','user-remove',1,6,6,'2022-08-20 09:56:00','2022-08-20 09:56:00'),(237,'Login','Login berhasil','success','user-check',1,8,8,'2022-08-20 09:56:25','2022-08-20 09:56:25'),(238,'Update Password Profile','Update Password Profil','success','shield',1,8,8,'2022-08-20 09:57:43','2022-08-20 09:57:43'),(239,'Login','Login berhasil','success','user-check',1,8,8,'2022-08-20 09:58:06','2022-08-20 09:58:06'),(240,'Logout','Logout berhasil','success','user-remove',1,8,8,'2022-08-20 09:59:00','2022-08-20 09:59:00'),(241,'Login','Login berhasil','success','user-check',1,6,6,'2022-08-20 09:59:56','2022-08-20 09:59:56'),(242,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',1,6,6,'2022-08-20 10:01:23','2022-08-20 10:01:23'),(243,'Add Transfer Production','Tambah Transfer Produksi - 1 - 1','success','check',1,6,6,'2022-08-20 10:01:45','2022-08-20 10:01:45'),(244,'Update Label Detail','Update Label Detail - 1 - 1','success','check',1,6,6,'2022-08-20 10:01:45','2022-08-20 10:01:45'),(245,'Add Transfer Production','Tambah Transfer Produksi - 1 - 2','success','check',1,6,6,'2022-08-20 10:01:50','2022-08-20 10:01:50'),(246,'Update Label Detail','Update Label Detail - 1 - 2','success','check',1,6,6,'2022-08-20 10:01:50','2022-08-20 10:01:50'),(247,'Add Transfer Production','Tambah Transfer Produksi - 1 - 3','success','check',1,6,6,'2022-08-20 10:01:53','2022-08-20 10:01:53'),(248,'Update Label Detail','Update Label Detail - 1 - 3','success','check',1,6,6,'2022-08-20 10:01:53','2022-08-20 10:01:53'),(249,'Add Transfer Production','Tambah Transfer Produksi - 1 - 4','success','check',1,6,6,'2022-08-20 10:02:46','2022-08-20 10:02:46'),(250,'Update Label Detail','Update Label Detail - 1 - 4','success','check',1,6,6,'2022-08-20 10:02:46','2022-08-20 10:02:46'),(251,'Add Transfer Production','Tambah Transfer Produksi - 1 - 5','success','check',1,6,6,'2022-08-20 10:02:50','2022-08-20 10:02:50'),(252,'Update Label Detail','Update Label Detail - 1 - 5','success','check',1,6,6,'2022-08-20 10:02:50','2022-08-20 10:02:50'),(253,'Add Transfer Production','Tambah Transfer Produksi - 1 - 6','success','check',1,6,6,'2022-08-20 10:02:56','2022-08-20 10:02:56'),(254,'Update Label Detail','Update Label Detail - 1 - 6','success','check',1,6,6,'2022-08-20 10:02:56','2022-08-20 10:02:56'),(255,'Add Transfer Production','Tambah Transfer Produksi - 1 - 7','success','check',1,6,6,'2022-08-20 10:02:59','2022-08-20 10:02:59'),(256,'Update Label Detail','Update Label Detail - 1 - 7','success','check',1,6,6,'2022-08-20 10:02:59','2022-08-20 10:02:59'),(257,'Add Transfer Production','Tambah Transfer Produksi - 1 - 8','success','check',1,6,6,'2022-08-20 10:03:01','2022-08-20 10:03:01'),(258,'Update Label Detail','Update Label Detail - 1 - 8','success','check',1,6,6,'2022-08-20 10:03:01','2022-08-20 10:03:01'),(259,'Add Transfer Production','Tambah Transfer Produksi - 1 - 9','success','check',1,6,6,'2022-08-20 10:03:04','2022-08-20 10:03:04'),(260,'Update Label Detail','Update Label Detail - 1 - 9','success','check',1,6,6,'2022-08-20 10:03:04','2022-08-20 10:03:04'),(261,'Add Transfer Production','Tambah Transfer Produksi - 1 - 10','success','check',1,6,6,'2022-08-20 10:03:06','2022-08-20 10:03:06'),(262,'Update Label Detail','Update Label Detail - 1 - 10','success','check',1,6,6,'2022-08-20 10:03:06','2022-08-20 10:03:06'),(263,'Save Transfer Production','Simpan Transfer Produksi - 1 - 1','success','check',1,6,6,'2022-08-20 10:05:29','2022-08-20 10:05:29'),(264,'Save Transfer Production','Simpan Transfer Produksi - 1 - 2','success','check',1,6,6,'2022-08-20 10:05:30','2022-08-20 10:05:30'),(265,'Save Transfer Production','Simpan Transfer Produksi - 1 - 3','success','check',1,6,6,'2022-08-20 10:05:50','2022-08-20 10:05:50'),(266,'Save Transfer Production','Simpan Transfer Produksi - 1 - 4','success','check',1,6,6,'2022-08-20 10:06:34','2022-08-20 10:06:34'),(267,'Save Transfer Production','Simpan Transfer Produksi - 1 - 5','success','check',1,6,6,'2022-08-20 10:07:22','2022-08-20 10:07:22'),(268,'Save Transfer Production','Simpan Transfer Produksi - 1 - 6','success','check',1,6,6,'2022-08-20 10:07:27','2022-08-20 10:07:27'),(269,'Save Transfer Production','Simpan Transfer Produksi - 1 - 7','success','check',1,6,6,'2022-08-20 10:07:31','2022-08-20 10:07:31'),(270,'Save Transfer Production','Simpan Transfer Produksi - 1 - 8','success','check',1,6,6,'2022-08-20 10:07:37','2022-08-20 10:07:37'),(271,'Save Transfer Production','Simpan Transfer Produksi - 1 - 9','success','check',1,6,6,'2022-08-20 10:07:41','2022-08-20 10:07:41'),(272,'Save Transfer Production','Simpan Transfer Produksi - 1 - 10','success','check',1,6,6,'2022-08-20 10:07:46','2022-08-20 10:07:46'),(273,'Add Pre Cracking','Tambah Pre Cracking - 1 - 1','success','check',1,6,6,'2022-08-20 10:07:56','2022-08-20 10:07:56'),(274,'Update Detail Transfer','Update Detail Transfer - 1 - 1','success','plus',1,6,6,'2022-08-20 10:07:56','2022-08-20 10:07:56'),(275,'Add Pre Cracking','Tambah Pre Cracking - 1 - 2','success','check',1,6,6,'2022-08-20 10:08:10','2022-08-20 10:08:10'),(276,'Update Detail Transfer','Update Detail Transfer - 1 - 2','success','plus',1,6,6,'2022-08-20 10:08:10','2022-08-20 10:08:10'),(277,'Add Pre Cracking','Tambah Pre Cracking - 1 - 3','success','check',1,6,6,'2022-08-20 10:08:13','2022-08-20 10:08:13'),(278,'Update Detail Transfer','Update Detail Transfer - 1 - 3','success','plus',1,6,6,'2022-08-20 10:08:13','2022-08-20 10:08:13'),(279,'Add Pre Cracking','Tambah Pre Cracking - 1 - 4','success','check',1,6,6,'2022-08-20 10:08:17','2022-08-20 10:08:17'),(280,'Update Detail Transfer','Update Detail Transfer - 1 - 4','success','plus',1,6,6,'2022-08-20 10:08:18','2022-08-20 10:08:18'),(281,'Add Pre Cracking','Tambah Pre Cracking - 1 - 5','success','check',1,6,6,'2022-08-20 10:08:23','2022-08-20 10:08:23'),(282,'Update Detail Transfer','Update Detail Transfer - 1 - 5','success','plus',1,6,6,'2022-08-20 10:08:23','2022-08-20 10:08:23'),(283,'Add Pre Cracking','Tambah Pre Cracking - 1 - 6','success','check',1,6,6,'2022-08-20 10:08:26','2022-08-20 10:08:26'),(284,'Update Detail Transfer','Update Detail Transfer - 1 - 6','success','plus',1,6,6,'2022-08-20 10:08:26','2022-08-20 10:08:26'),(285,'Add Pre Cracking','Tambah Pre Cracking - 1 - 7','success','check',1,6,6,'2022-08-20 10:08:30','2022-08-20 10:08:30'),(286,'Update Detail Transfer','Update Detail Transfer - 1 - 7','success','plus',1,6,6,'2022-08-20 10:08:30','2022-08-20 10:08:30'),(287,'Add Pre Cracking','Tambah Pre Cracking - 1 - 8','success','check',1,6,6,'2022-08-20 10:09:04','2022-08-20 10:09:04'),(288,'Update Detail Transfer','Update Detail Transfer - 1 - 8','success','plus',1,6,6,'2022-08-20 10:09:04','2022-08-20 10:09:04'),(289,'Add Pre Cracking','Tambah Pre Cracking - 1 - 9','success','check',1,6,6,'2022-08-20 10:09:08','2022-08-20 10:09:08'),(290,'Update Detail Transfer','Update Detail Transfer - 1 - 9','success','plus',1,6,6,'2022-08-20 10:09:08','2022-08-20 10:09:08'),(291,'Add Pre Cracking','Tambah Pre Cracking - 1 - 10','success','check',1,6,6,'2022-08-20 10:09:13','2022-08-20 10:09:13'),(292,'Update Detail Transfer','Update Detail Transfer - 1 - 10','success','plus',1,6,6,'2022-08-20 10:09:13','2022-08-20 10:09:13'),(293,'Save Pre Cracking','Simpan Pre Cracking - 1 - 1','success','check',1,6,6,'2022-08-20 10:18:49','2022-08-20 10:18:49'),(294,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 1','success','check',1,6,6,'2022-08-20 10:18:49','2022-08-20 10:18:49'),(295,'Save Cracking','Simpan Cracking Kusam - 1 - 1','success','check',1,6,6,'2022-08-20 10:18:49','2022-08-20 10:18:49'),(296,'Print Cracking','Print Cracking - 111','success','plus',1,6,6,'2022-08-20 10:18:49','2022-08-20 10:18:49'),(297,'Save Pre Cracking','Simpan Pre Cracking - 1 - 2','success','check',1,6,6,'2022-08-20 10:19:24','2022-08-20 10:19:24'),(298,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 2','success','check',1,6,6,'2022-08-20 10:19:24','2022-08-20 10:19:24'),(299,'Save Cracking','Simpan Cracking Kusam - 1 - 2','success','check',1,6,6,'2022-08-20 10:19:24','2022-08-20 10:19:24'),(300,'Print Cracking','Print Cracking - 112','success','plus',1,6,6,'2022-08-20 10:19:24','2022-08-20 10:19:24'),(301,'Save Pre Cracking','Simpan Pre Cracking - 1 - 3','success','check',1,6,6,'2022-08-20 10:19:38','2022-08-20 10:19:38'),(302,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 3','success','check',1,6,6,'2022-08-20 10:19:38','2022-08-20 10:19:38'),(303,'Save Cracking','Simpan Cracking Kusam - 1 - 3','success','check',1,6,6,'2022-08-20 10:19:38','2022-08-20 10:19:38'),(304,'Print Cracking','Print Cracking - 113','success','plus',1,6,6,'2022-08-20 10:19:38','2022-08-20 10:19:38'),(305,'Save Pre Cracking','Simpan Pre Cracking - 1 - 4','success','check',1,6,6,'2022-08-20 10:20:00','2022-08-20 10:20:00'),(306,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 4','success','check',1,6,6,'2022-08-20 10:20:00','2022-08-20 10:20:00'),(307,'Save Cracking','Simpan Cracking Kusam - 1 - 4','success','check',1,6,6,'2022-08-20 10:20:00','2022-08-20 10:20:00'),(308,'Print Cracking','Print Cracking - 114','success','plus',1,6,6,'2022-08-20 10:20:00','2022-08-20 10:20:00'),(309,'Save Pre Cracking','Simpan Pre Cracking - 1 - 5','success','check',1,6,6,'2022-08-20 10:20:09','2022-08-20 10:20:09'),(310,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 5','success','check',1,6,6,'2022-08-20 10:20:09','2022-08-20 10:20:09'),(311,'Save Cracking','Simpan Cracking Kusam - 1 - 5','success','check',1,6,6,'2022-08-20 10:20:09','2022-08-20 10:20:09'),(312,'Print Cracking','Print Cracking - 115','success','plus',1,6,6,'2022-08-20 10:20:09','2022-08-20 10:20:09'),(313,'Save Pre Cracking','Simpan Pre Cracking - 1 - 6','success','check',1,6,6,'2022-08-20 10:20:21','2022-08-20 10:20:21'),(314,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 6','success','check',1,6,6,'2022-08-20 10:20:21','2022-08-20 10:20:21'),(315,'Save Cracking','Simpan Cracking Kusam - 1 - 6','success','check',1,6,6,'2022-08-20 10:20:21','2022-08-20 10:20:21'),(316,'Print Cracking','Print Cracking - 116','success','plus',1,6,6,'2022-08-20 10:20:22','2022-08-20 10:20:22'),(317,'Save Pre Cracking','Simpan Pre Cracking - 1 - 7','success','check',1,6,6,'2022-08-20 10:20:33','2022-08-20 10:20:33'),(318,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 7','success','check',1,6,6,'2022-08-20 10:20:33','2022-08-20 10:20:33'),(319,'Save Cracking','Simpan Cracking Kusam - 1 - 7','success','check',1,6,6,'2022-08-20 10:20:33','2022-08-20 10:20:33'),(320,'Print Cracking','Print Cracking - 117','success','plus',1,6,6,'2022-08-20 10:20:33','2022-08-20 10:20:33'),(321,'Save Pre Cracking','Simpan Pre Cracking - 1 - 8','success','check',1,6,6,'2022-08-20 10:20:41','2022-08-20 10:20:41'),(322,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 8','success','check',1,6,6,'2022-08-20 10:20:41','2022-08-20 10:20:41'),(323,'Save Cracking','Simpan Cracking Kusam - 1 - 8','success','check',1,6,6,'2022-08-20 10:20:41','2022-08-20 10:20:41'),(324,'Print Cracking','Print Cracking - 118','success','plus',1,6,6,'2022-08-20 10:20:41','2022-08-20 10:20:41'),(325,'Save Pre Cracking','Simpan Pre Cracking - 1 - 9','success','check',1,6,6,'2022-08-20 10:20:53','2022-08-20 10:20:53'),(326,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 9','success','check',1,6,6,'2022-08-20 10:20:53','2022-08-20 10:20:53'),(327,'Save Cracking','Simpan Cracking Kusam - 1 - 9','success','check',1,6,6,'2022-08-20 10:20:53','2022-08-20 10:20:53'),(328,'Print Cracking','Print Cracking - 119','success','plus',1,6,6,'2022-08-20 10:20:53','2022-08-20 10:20:53'),(329,'Save Pre Cracking','Simpan Pre Cracking - 1 - 10','success','check',1,6,6,'2022-08-20 10:21:19','2022-08-20 10:21:19'),(330,'Save Cracking','Simpan Cracking Tidak Kusam - 1 - 10','success','check',1,6,6,'2022-08-20 10:21:19','2022-08-20 10:21:19'),(331,'Save Cracking','Simpan Cracking Kusam - 1 - 10','success','check',1,6,6,'2022-08-20 10:21:19','2022-08-20 10:21:19'),(332,'Print Cracking','Print Cracking - 1110','success','plus',1,6,6,'2022-08-20 10:21:19','2022-08-20 10:21:19'),(333,'Save Cracking','Simpan Cracking Berhasil - 1 - 1','success','check',1,6,6,'2022-08-20 10:22:25','2022-08-20 10:22:25'),(334,'Print Cracking','Print Cracking - 1112','success','plus',1,6,6,'2022-08-20 10:22:25','2022-08-20 10:22:25'),(335,'Save Cracking','Simpan Cracking Berhasil - 1 - 2','success','check',1,6,6,'2022-08-20 10:22:51','2022-08-20 10:22:51'),(336,'Print Cracking','Print Cracking - 1124','success','plus',1,6,6,'2022-08-20 10:22:51','2022-08-20 10:22:51'),(337,'Save Cracking','Simpan Cracking Berhasil - 1 - 3','success','check',1,6,6,'2022-08-20 10:23:02','2022-08-20 10:23:02'),(338,'Print Cracking','Print Cracking - 1136','success','plus',1,6,6,'2022-08-20 10:23:02','2022-08-20 10:23:02'),(339,'Save Cracking','Simpan Cracking Berhasil - 1 - 4','success','check',1,6,6,'2022-08-20 10:23:24','2022-08-20 10:23:24'),(340,'Print Cracking','Print Cracking - 1148','success','plus',1,6,6,'2022-08-20 10:23:24','2022-08-20 10:23:24'),(341,'Save Cracking','Simpan Cracking Berhasil - 1 - 1','success','check',1,6,6,'2022-08-20 10:23:38','2022-08-20 10:23:38'),(342,'Print Cracking','Print Cracking - 1112','success','plus',1,6,6,'2022-08-20 10:23:39','2022-08-20 10:23:39'),(343,'Save Cracking','Simpan Cracking Berhasil - 1 - 5','success','check',1,6,6,'2022-08-20 10:23:59','2022-08-20 10:23:59'),(344,'Print Cracking','Print Cracking - 11510','success','plus',1,6,6,'2022-08-20 10:23:59','2022-08-20 10:23:59'),(345,'Save Cracking','Simpan Cracking Berhasil - 1 - 1','success','check',1,6,6,'2022-08-20 10:26:15','2022-08-20 10:26:15'),(346,'Print Cracking','Print Cracking - 1112','success','plus',1,6,6,'2022-08-20 10:26:15','2022-08-20 10:26:15'),(347,'Add Share Line','Tambah Share Line','success','check',1,6,6,'2022-08-20 10:27:12','2022-08-20 10:27:12'),(348,'Logout','Logout berhasil','success','user-remove',1,6,6,'2022-08-20 11:13:58','2022-08-20 11:13:58'),(349,'Login','Login berhasil','success','user-check',1,6,6,'2022-08-20 12:51:17','2022-08-20 12:51:17'),(350,'Logout','Logout berhasil','success','user-remove',1,6,6,'2022-08-20 12:51:24','2022-08-20 12:51:24'),(351,'Login','Login berhasil','success','user-check',1,1,1,'2022-08-20 12:52:13','2022-08-20 12:52:13'),(352,'Logout','Logout berhasil','success','user-remove',1,1,1,'2022-08-20 12:52:32','2022-08-20 12:52:32'),(353,'Login','Login berhasil','success','user-check',1,6,6,'2022-08-20 12:52:35','2022-08-20 12:52:35'),(354,'Logout','Logout berhasil','success','user-remove',1,6,6,'2022-08-20 12:52:44','2022-08-20 12:52:44'),(355,'Login','Login berhasil','success','user-check',1,8,8,'2022-08-20 12:53:30','2022-08-20 12:53:30'),(356,'Login','Login berhasil','success','user-check',1,5,5,'2022-08-20 13:02:04','2022-08-20 13:02:04'),(357,'Add User','Tambah User galang123@gmail.com','success','plus',1,8,8,'2022-08-20 13:04:09','2022-08-20 13:04:09'),(359,'Confirm User','Konfirmasi User galang123@gmail.com','success','user-check',1,8,8,'2022-08-20 13:04:18','2022-08-20 13:04:18'),(361,'Update User','Update User galang1234@gmail.com','success','edit',1,8,8,'2022-08-20 13:04:32','2022-08-20 13:04:32'),(362,'Add User','Tambah User rini112@gmail.com','success','plus',1,8,8,'2022-08-20 13:04:59','2022-08-20 13:04:59'),(364,'Confirm User','Konfirmasi User rini112@gmail.com','success','user-check',1,8,8,'2022-08-20 13:05:03','2022-08-20 13:05:03'),(366,'Update User','Update User rini1123@gmail.com','success','edit',1,8,8,'2022-08-20 13:05:16','2022-08-20 13:05:16'),(367,'Delete User','Hapus User rini1123@gmail.com','danger','user-cross',1,8,8,'2022-08-20 13:14:34','2022-08-20 13:14:34'),(368,'Delete User','Hapus User rini112@gmail.com','danger','user-cross',1,8,8,'2022-08-20 13:14:38','2022-08-20 13:14:38'),(369,'Logout','Logout berhasil','success','user-remove',1,8,8,'2022-08-20 13:14:52','2022-08-20 13:14:52'),(370,'Login','Login berhasil','success','user-check',1,6,6,'2022-08-20 13:14:55','2022-08-20 13:14:55'),(371,'Update User','Update User adam777@gmail.com','success','edit',1,6,6,'2022-08-20 13:15:15','2022-08-20 13:15:15'),(372,'Logout','Logout berhasil','success','user-remove',1,6,6,'2022-08-20 13:23:54','2022-08-20 13:23:54'),(373,'Add Raw Materials','Tambah Bahan Baku: GL - Gula','success','plus',1,5,5,'2022-08-20 14:03:30','2022-08-20 14:03:30'),(374,'Add Sack Weight','Tambah Berat Sak - 1 Kg','success','plus',1,5,5,'2022-08-20 14:03:38','2022-08-20 14:03:38'),(375,'Add Supplier','Tambah Supplier: HDR - Hendra','success','plus',1,5,5,'2022-08-20 14:04:19','2022-08-20 14:04:19'),(376,'Add Label','Tambah Label Berhasil - X.GL.HDR.1','success','check',1,5,5,'2022-08-20 14:04:33','2022-08-20 14:04:33'),(377,'Add Detail Label','Tambah Detail Label - X.GL.HDR.1/1','success','plus',1,5,5,'2022-08-20 14:04:50','2022-08-20 14:04:50'),(378,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-20 14:05:02','2022-08-20 14:05:02'),(379,'Print Detail Label','Print Detail Label - 21','success','plus',1,5,5,'2022-08-20 14:05:03','2022-08-20 14:05:03'),(380,'Add Detail Label','Tambah Detail Label - X.GL.HDR.1/2','success','plus',1,5,5,'2022-08-20 14:05:09','2022-08-20 14:05:09'),(381,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-20 14:05:13','2022-08-20 14:05:13'),(382,'Print Detail Label','Print Detail Label - 22','success','plus',1,5,5,'2022-08-20 14:05:13','2022-08-20 14:05:13'),(383,'Add Detail Label','Tambah Detail Label - X.GL.HDR.1/3','success','plus',1,5,5,'2022-08-20 14:05:16','2022-08-20 14:05:16'),(384,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-20 14:05:22','2022-08-20 14:05:22'),(385,'Print Detail Label','Print Detail Label - 23','success','plus',1,5,5,'2022-08-20 14:05:23','2022-08-20 14:05:23'),(386,'Add Detail Label','Tambah Detail Label - X.GL.HDR.1/4','success','plus',1,5,5,'2022-08-20 14:05:27','2022-08-20 14:05:27'),(387,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-20 14:05:32','2022-08-20 14:05:32'),(388,'Print Detail Label','Print Detail Label - 24','success','plus',1,5,5,'2022-08-20 14:05:33','2022-08-20 14:05:33'),(389,'Update Detail Label','Update Detail Label - 2','success','plus',1,5,5,'2022-08-20 14:05:39','2022-08-20 14:05:39'),(390,'Print Detail Label','Print Detail Label - 24','success','plus',1,5,5,'2022-08-20 14:05:39','2022-08-20 14:05:39'),(391,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',1,5,5,'2022-08-20 14:06:08','2022-08-20 14:06:08'),(392,'Add Transfer Production','Tambah Transfer Produksi - 2 - 4','success','check',1,5,5,'2022-08-20 14:06:42','2022-08-20 14:06:42'),(393,'Update Label Detail','Update Label Detail - 2 - 4','success','check',1,5,5,'2022-08-20 14:06:42','2022-08-20 14:06:42'),(394,'Delete Transfer Production','Hapus Transfer Produksi - 2 - 4','success','check',1,5,5,'2022-08-20 14:06:52','2022-08-20 14:06:52'),(395,'Update Label Detail','Update Label Detail - 2 - 2','success','check',1,5,5,'2022-08-20 14:06:52','2022-08-20 14:06:52'),(396,'Login','Login berhasil','success','user-check',1,5,5,'2022-08-21 08:25:08','2022-08-21 08:25:08');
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
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `label_details`
--

LOCK TABLES `label_details` WRITE;
/*!40000 ALTER TABLE `label_details` DISABLE KEYS */;
INSERT INTO `label_details` VALUES (8,1,1,35.00,0.20,34.80,'X.KAY.EFT.1/1','XKAYEFT11',1,6,6,'2022-08-20 09:46:08','2022-08-20 10:01:45'),(9,1,2,34.00,0.20,33.80,'X.KAY.EFT.1/2','XKAYEFT12',1,6,6,'2022-08-20 09:46:17','2022-08-20 10:01:50'),(10,1,3,32.00,0.20,31.80,'X.KAY.EFT.1/3','XKAYEFT13',1,6,6,'2022-08-20 09:46:25','2022-08-20 10:01:53'),(11,1,4,31.00,0.20,30.80,'X.KAY.EFT.1/4','XKAYEFT14',1,6,6,'2022-08-20 09:46:36','2022-08-20 10:02:46'),(12,1,5,36.00,0.20,35.80,'X.KAY.EFT.1/5','XKAYEFT15',1,6,6,'2022-08-20 09:46:44','2022-08-20 10:02:50'),(13,1,6,37.00,0.20,36.80,'X.KAY.EFT.1/6','XKAYEFT16',1,6,6,'2022-08-20 09:46:53','2022-08-20 10:02:56'),(14,1,7,38.00,0.20,37.80,'X.KAY.EFT.1/7','XKAYEFT17',1,6,6,'2022-08-20 09:46:58','2022-08-20 10:02:59'),(15,1,8,39.00,0.20,38.80,'X.KAY.EFT.1/8','XKAYEFT18',1,6,6,'2022-08-20 09:47:06','2022-08-20 10:03:01'),(16,1,9,40.00,0.20,39.80,'X.KAY.EFT.1/9','XKAYEFT19',1,6,6,'2022-08-20 09:47:16','2022-08-20 10:03:04'),(17,1,10,30.00,0.20,29.80,'X.KAY.EFT.1/10','XKAYEFT110',1,6,6,'2022-08-20 09:47:26','2022-08-20 10:03:06'),(18,1,11,41.00,0.20,40.80,'X.KAY.EFT.1/11','XKAYEFT111',0,6,6,'2022-08-20 09:47:33','2022-08-20 09:47:45'),(19,1,12,42.00,0.20,41.80,'X.KAY.EFT.1/12','XKAYEFT112',0,6,6,'2022-08-20 09:47:48','2022-08-20 09:47:51'),(20,1,13,43.00,0.20,42.80,'X.KAY.EFT.1/13','XKAYEFT113',0,6,6,'2022-08-20 09:47:56','2022-08-20 09:48:02'),(21,2,1,20.00,1.00,19.00,'X.GL.HDR.1/1','XGLHDR11',0,5,5,'2022-08-20 14:04:50','2022-08-20 14:05:02'),(22,2,2,30.00,1.00,29.00,'X.GL.HDR.1/2','XGLHDR12',0,5,5,'2022-08-20 14:05:09','2022-08-20 14:05:13'),(23,2,3,25.00,1.00,24.00,'X.GL.HDR.1/3','XGLHDR13',0,5,5,'2022-08-20 14:05:16','2022-08-20 14:05:22'),(24,2,4,40.00,1.00,39.00,'X.GL.HDR.1/4','XGLHDR14',0,5,5,'2022-08-20 14:05:27','2022-08-20 14:06:52');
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
INSERT INTO `labels` VALUES (1,'X.KAY.EFT.1','XKAYEFT1',500,'1',6,10,1,6,6,'2022-08-20 09:43:32','2022-08-20 09:43:32'),(2,'X.GL.HDR.1','XGLHDR1',100,'1',7,11,1,5,5,'2022-08-20 14:04:33','2022-08-20 14:04:33');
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
INSERT INTO `menu_accesses` VALUES (1,'Supervisor','SUP','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2022-08-19 18:39:52','2022-08-19 18:39:52'),(2,'Super Admin','SA','Kedatangan Bahan Baku,Transfer Produksi,Cracking',1,1,1,'2022-08-19 18:39:52','2022-08-19 18:39:52'),(3,'Finance','FIN','Kedatangan Bahan Baku',1,1,1,'2022-08-19 18:39:52','2022-08-19 18:39:52');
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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pre_crackings`
--

LOCK TABLES `pre_crackings` WRITE;
/*!40000 ALTER TABLE `pre_crackings` DISABLE KEYS */;
INSERT INTO `pre_crackings` VALUES (1,1,1,1,34.80,1.00,32.00,1.80,1,6,6,'2022-08-20 10:07:56','2022-08-20 10:18:49'),(2,1,1,2,33.80,1.00,32.00,0.80,1,6,6,'2022-08-20 10:08:10','2022-08-20 10:19:24'),(3,1,1,3,31.80,1.00,31.00,-0.20,1,6,6,'2022-08-20 10:08:13','2022-08-20 10:19:38'),(4,1,1,4,30.80,1.00,29.00,0.80,1,6,6,'2022-08-20 10:08:17','2022-08-20 10:20:00'),(5,1,1,5,35.80,1.00,34.00,0.80,1,6,6,'2022-08-20 10:08:23','2022-08-20 10:20:09'),(6,1,1,6,36.80,2.00,34.00,0.80,1,6,6,'2022-08-20 10:08:26','2022-08-20 10:20:21'),(7,1,1,7,37.80,2.00,36.00,-0.20,1,6,6,'2022-08-20 10:08:30','2022-08-20 10:20:33'),(8,1,1,8,38.80,1.00,37.00,0.80,1,6,6,'2022-08-20 10:09:04','2022-08-20 10:20:41'),(9,1,1,9,39.80,1.00,38.00,0.80,1,6,6,'2022-08-20 10:09:08','2022-08-20 10:20:53'),(10,1,1,10,29.80,2.00,27.00,0.80,1,6,6,'2022-08-20 10:09:13','2022-08-20 10:21:19');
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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `production_details`
--

LOCK TABLES `production_details` WRITE;
/*!40000 ALTER TABLE `production_details` DISABLE KEYS */;
INSERT INTO `production_details` VALUES (1,1,1,1,34.00,0.20,34.80,33.80,1.00,1,6,6,'2022-08-20 10:01:45','2022-08-20 10:07:56'),(2,1,1,2,34.00,0.20,33.80,33.80,0.00,1,6,6,'2022-08-20 10:01:50','2022-08-20 10:08:10'),(3,1,1,3,32.00,0.20,31.80,31.80,0.00,1,6,6,'2022-08-20 10:01:53','2022-08-20 10:08:13'),(4,1,1,4,31.00,0.20,30.80,30.80,0.00,1,6,6,'2022-08-20 10:02:46','2022-08-20 10:08:17'),(5,1,1,5,36.00,0.20,35.80,35.80,0.00,1,6,6,'2022-08-20 10:02:50','2022-08-20 10:08:23'),(6,1,1,6,37.00,0.20,36.80,36.80,0.00,1,6,6,'2022-08-20 10:02:56','2022-08-20 10:08:26'),(7,1,1,7,36.00,0.20,37.80,35.80,2.00,1,6,6,'2022-08-20 10:02:59','2022-08-20 10:08:30'),(8,1,1,8,38.00,0.20,38.80,37.80,1.00,1,6,6,'2022-08-20 10:03:01','2022-08-20 10:09:04'),(9,1,1,9,39.00,0.20,39.80,38.80,1.00,1,6,6,'2022-08-20 10:03:04','2022-08-20 10:09:08'),(10,1,1,10,30.00,0.20,29.80,29.80,0.00,1,6,6,'2022-08-20 10:03:06','2022-08-20 10:09:13');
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
INSERT INTO `productions` VALUES (1,'2022-08-20',1,1,10,1,6,6,'2022-08-20 10:01:23','2022-08-20 10:01:23'),(2,'2022-08-20',2,1,5,1,5,5,'2022-08-20 14:06:08','2022-08-20 14:06:08');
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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `raw_materials`
--

LOCK TABLES `raw_materials` WRITE;
/*!40000 ALTER TABLE `raw_materials` DISABLE KEYS */;
INSERT INTO `raw_materials` VALUES (1,1,'CBI','Cabai Segar',0,6,6,'2022-08-20 09:27:04','2022-08-20 09:28:14'),(2,2,'TIS','Tisu Putih',0,6,6,'2022-08-20 09:27:25','2022-08-20 09:40:49'),(3,3,'TIS','Tisu Putih',0,6,6,'2022-08-20 09:36:13','2022-08-20 09:40:49'),(4,4,'TIS','Tisu Putih',0,6,6,'2022-08-20 09:39:53','2022-08-20 09:42:36'),(5,5,'TIS','Tisu Putih',0,6,6,'2022-08-20 09:40:03','2022-08-20 09:42:33'),(6,6,'KAY','Kayu',1,6,6,'2022-08-20 09:42:47','2022-08-20 09:42:47'),(7,7,'GL','Gula',1,5,5,'2022-08-20 14:03:30','2022-08-20 14:03:30');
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sack_weights`
--

LOCK TABLES `sack_weights` WRITE;
/*!40000 ALTER TABLE `sack_weights` DISABLE KEYS */;
INSERT INTO `sack_weights` VALUES (1,0.20,1,6,6,'2022-08-20 09:44:21','2022-08-20 09:44:21'),(2,1.00,1,5,5,'2022-08-20 14:03:38','2022-08-20 14:03:38');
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
INSERT INTO `share_lines` VALUES (1,1,1,'A',6,'8',5,1,1,6,6,'2022-08-20 10:27:12','2022-08-20 10:27:12');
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
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sortings`
--

LOCK TABLES `sortings` WRITE;
/*!40000 ALTER TABLE `sortings` DISABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `suppliers`
--

LOCK TABLES `suppliers` WRITE;
/*!40000 ALTER TABLE `suppliers` DISABLE KEYS */;
INSERT INTO `suppliers` VALUES (1,'James','JMS',1,0,6,6,'2022-08-20 09:23:19','2022-08-20 09:23:47'),(2,'Lampard','LPR',2,0,6,6,'2022-08-20 09:23:36','2022-08-20 09:29:46'),(3,'Lampard','LPR',3,0,6,6,'2022-08-20 09:25:07','2022-08-20 09:29:48'),(4,'Tretan Muslimz','TTM',4,0,6,6,'2022-08-20 09:29:40','2022-08-20 09:31:03'),(5,'Tretan Muslimz','TTM',5,0,6,6,'2022-08-20 09:29:57','2022-08-20 09:31:00'),(6,'Son','SON',6,0,6,6,'2022-08-20 09:31:19','2022-08-20 09:34:12'),(7,'Son','SON',7,0,6,6,'2022-08-20 09:31:27','2022-08-20 09:34:12'),(8,'Son','SON',8,0,6,6,'2022-08-20 09:32:51','2022-08-20 09:35:43'),(9,'Son','SON',9,0,6,6,'2022-08-20 09:32:58','2022-08-20 09:35:47'),(10,'Elmassalafi','EFT',10,1,6,6,'2022-08-20 09:35:58','2022-08-20 09:43:21'),(11,'Hendra','HDR',11,1,5,5,'2022-08-20 14:04:19','2022-08-20 14:04:19');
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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Administrator',NULL,NULL,NULL,1,'SA','administrator@gmail.com',NULL,'$2y$10$70YLeQpcal7Orcs/mZQGjuNW4R6mIqwA96LlsTYxRnN00vCucjwC6',NULL,NULL,NULL,1,1,NULL,'2022-08-19 18:39:51','2022-08-19 18:39:51'),(2,'Developer',NULL,NULL,NULL,1,'SA','developer@gmail.com',NULL,'$2y$10$jg/rLElv8ctaKfxDnJLa3u2JlxatCaz2qM9wHYs./WDzSIEhgTW5C',NULL,NULL,NULL,2,2,NULL,'2022-08-19 18:39:51','2022-08-19 18:39:51'),(3,'Programmer',NULL,NULL,NULL,1,'SA','programmer@gmail.com',NULL,'$2y$10$Y20OuPDDPaQI2r5Vl12KYOLhpaA7kUNmdAB4V6tKxQhxiY0gMp7ce',NULL,NULL,NULL,3,3,NULL,'2022-08-19 18:39:51','2022-08-19 18:39:51'),(4,'User',NULL,NULL,NULL,0,'FIN','user@gmail.com',NULL,'$2y$10$u1vYbZKLAQLzIgeGAHDoQ.50Zw1/JT3k0YVlA61YN4KZdtmzsKFYO',NULL,NULL,NULL,4,4,NULL,'2022-08-19 18:39:51','2022-08-19 18:39:51'),(5,'Akbar Bintang Mahendra',NULL,NULL,NULL,1,'SA','akbarbintangmahendra@gmail.com',NULL,'$2y$10$N69xBNiYlnL1fKQxjt01hOyEIpMsc7nq8D1OriuhXJL/cFmMwILwK',NULL,NULL,NULL,5,5,'MheCfj9MLNsDgBldEk5F0WzpLrxMGcy5QPZCs8ljPVcOs25EnqSNFmyZok8q','2022-08-19 18:39:52','2022-08-19 18:39:52'),(6,'Antonio James','087345123678',NULL,NULL,1,'FIN','antonio13@gmail.com',NULL,'$2y$10$dldCRhg22jGHW0V63nXmOeQ4yat5F8cl0AwkrGKAqoHiS5PCdquQu',NULL,NULL,NULL,6,6,NULL,'2022-08-20 09:19:17','2022-08-20 09:21:10'),(8,'Adam Ali','111222333555',NULL,NULL,1,'FIN','adam777@gmail.com',NULL,'$2y$10$snT3v.Bb6Zfonugl5opDyOrMP/2VQRDnkZEBCnUa1wyukJ7djgbsq',NULL,NULL,NULL,6,6,NULL,'2022-08-20 09:52:38','2022-08-20 13:15:15');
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

-- Dump completed on 2022-08-22 23:12:25
