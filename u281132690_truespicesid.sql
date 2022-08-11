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
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `crackings`
--

LOCK TABLES `crackings` WRITE;
/*!40000 ALTER TABLE `crackings` DISABLE KEYS */;
/*!40000 ALTER TABLE `crackings` ENABLE KEYS */;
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
  `created_by` bigint(20) NOT NULL,
  `updated_by` bigint(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=76 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `histories`
--

LOCK TABLES `histories` WRITE;
/*!40000 ALTER TABLE `histories` DISABLE KEYS */;
INSERT INTO `histories` VALUES (1,'Register','Pendaftaran Akun berhasil','success','user-check',1,1,'2022-08-09 17:03:46','2022-08-09 17:03:46'),(2,'Confirm User','Akun Anda Terkonfirmasi','success','check',1,1,'2022-08-09 17:03:46','2022-08-09 17:03:46'),(3,'Register','Pendaftaran Akun berhasil','success','user-check',2,2,'2022-08-09 17:03:46','2022-08-09 17:03:46'),(4,'Confirm User','Akun Anda Terkonfirmasi','success','check',2,2,'2022-08-09 17:03:46','2022-08-09 17:03:46'),(5,'Register','Pendaftaran Akun berhasil','success','user-check',3,3,'2022-08-09 17:03:46','2022-08-09 17:03:46'),(6,'Confirm User','Akun Anda Terkonfirmasi','success','check',3,3,'2022-08-09 17:03:46','2022-08-09 17:03:46'),(7,'Register','Pendaftaran Akun berhasil','success','user-check',4,4,'2022-08-09 17:03:46','2022-08-09 17:03:46'),(8,'Unconfirm User','Akun Anda belum diverifikasi','danger','minus',4,4,'2022-08-09 17:03:46','2022-08-09 17:03:46'),(9,'Register','Pendaftaran Akun berhasil','success','user-check',5,5,'2022-08-09 17:03:46','2022-08-09 17:03:46'),(10,'Confirm User','Akun Anda Terkonfirmasi','success','check',5,5,'2022-08-09 17:03:46','2022-08-09 17:03:46'),(11,'Add Sack Weight','Tambah Berat Sak - 1 Kg','success','plus',5,5,'2022-08-09 17:30:35','2022-08-09 17:30:35'),(12,'Deactivate Raw Material','Nonaktif Berat Sak - 1 Kg','danger','trash',5,5,'2022-08-09 17:30:39','2022-08-09 17:30:39'),(13,'Add Sack Weight','Tambah Berat Sak - 2 Kg','success','plus',5,5,'2022-08-09 17:30:46','2022-08-09 17:30:46'),(14,'Update Sack Weight','Update Berat Sak - 3 Kg','success','plus',5,5,'2022-08-09 17:30:51','2022-08-09 17:30:51'),(15,'Deactivate Raw Material','Nonaktif Berat Sak - 3 Kg','danger','trash',5,5,'2022-08-09 17:30:55','2022-08-09 17:30:55'),(16,'Login','Login berhasil','success','user-check',5,5,'2022-08-10 03:55:46','2022-08-10 03:55:46'),(17,'Add Raw Materials','Tambah Bahan Baku - Cloves Stemps','success','plus',5,5,'2022-08-10 03:58:23','2022-08-10 03:58:23'),(18,'Add Raw Materials','Tambah Bahan Baku - Kue Bolu','success','plus',5,5,'2022-08-10 04:00:13','2022-08-10 04:00:13'),(19,'Add Raw Materials','Tambah Bahan Baku - Gula','success','plus',5,5,'2022-08-10 04:01:20','2022-08-10 04:01:20'),(20,'Add Raw Materials','Tambah Bahan Baku - Beras','success','plus',5,5,'2022-08-10 04:01:27','2022-08-10 04:01:27'),(21,'Add Sack Weight','Tambah Berat Sak - 0.2 Kg','success','plus',5,5,'2022-08-10 04:01:52','2022-08-10 04:01:52'),(22,'Add Sack Weight','Tambah Berat Sak - 0.5 Kg','success','plus',5,5,'2022-08-10 04:01:58','2022-08-10 04:01:58'),(23,'Add Sack Weight','Tambah Berat Sak - 1 Kg','success','plus',5,5,'2022-08-10 04:02:02','2022-08-10 04:02:02'),(24,'Add Sack Weight','Tambah Berat Sak - 1.5 Kg','success','plus',5,5,'2022-08-10 04:02:26','2022-08-10 04:02:26'),(25,'Add Sack Weight','Tambah Berat Sak - 2 Kg','success','plus',5,5,'2022-08-10 04:02:32','2022-08-10 04:02:32'),(26,'Add Supplier','Tambah Supplier - Kadek','success','plus',5,5,'2022-08-10 04:02:51','2022-08-10 04:02:51'),(27,'Add Supplier','Tambah Supplier - Hendra','success','plus',5,5,'2022-08-10 04:03:04','2022-08-10 04:03:04'),(28,'Add Supplier','Tambah Supplier - Surya','success','plus',5,5,'2022-08-10 04:03:21','2022-08-10 04:03:21'),(29,'Add Label','Tambah Label Berhasil - X.GL.HDR.1','success','check',5,5,'2022-08-10 10:07:23','2022-08-10 10:07:23'),(30,'Add Label','Tambah Label Berhasil - X.GL.HDR.1','success','check',5,5,'2022-08-10 10:07:25','2022-08-10 10:07:25'),(31,'Delete Label','Hapus Label X.GL.HDR.1','danger','trash',5,5,'2022-08-10 10:10:58','2022-08-10 10:10:58'),(32,'Delete Label','Hapus Label X.GL.HDR.1','danger','trash',5,5,'2022-08-10 10:11:02','2022-08-10 10:11:02'),(33,'Delete Label','Hapus Label X.GL.HDR.1','danger','trash',5,5,'2022-08-10 10:11:28','2022-08-10 10:11:28'),(34,'Delete Label','Hapus Label X.GL.HDR.1','danger','trash',5,5,'2022-08-10 10:11:40','2022-08-10 10:11:40'),(35,'Add Label','Tambah Label Berhasil - X.GL.HDR.1','success','check',5,5,'2022-08-10 10:11:50','2022-08-10 10:11:50'),(36,'Add Label','Tambah Label Berhasil - X.GL.HDR.1','success','check',5,5,'2022-08-10 10:12:14','2022-08-10 10:12:14'),(37,'Add Label','Tambah Label Berhasil - X.GL.HDR.1','success','check',5,5,'2022-08-10 10:12:55','2022-08-10 10:12:55'),(38,'Add Label','Tambah Label Berhasil - X.GL.SRY.1','success','check',5,5,'2022-08-10 10:13:07','2022-08-10 10:13:07'),(39,'Edit Label','Update Label Berhasil - X.KUE.KDK.1','success','check',5,5,'2022-08-10 10:15:06','2022-08-10 10:15:06'),(40,'Edit Label','Update Label Berhasil - X.BR.HDR.1','success','check',5,5,'2022-08-10 10:16:09','2022-08-10 10:16:09'),(41,'Delete Label','Hapus Label X.KUE.KDK.1','danger','trash',5,5,'2022-08-10 10:16:39','2022-08-10 10:16:39'),(42,'Delete Label','Hapus Label X.BR.HDR.1','danger','trash',5,5,'2022-08-10 10:16:43','2022-08-10 10:16:43'),(43,'Delete Label','Hapus Label X.GL.HDR.1','danger','trash',5,5,'2022-08-10 10:16:46','2022-08-10 10:16:46'),(44,'Delete Label','Hapus Label X.GL.HDR.1','danger','trash',5,5,'2022-08-10 10:16:49','2022-08-10 10:16:49'),(45,'Add Label','Tambah Label Berhasil - X.BR.HDR.1','success','check',5,5,'2022-08-10 10:19:14','2022-08-10 10:19:14'),(46,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-08-10','success','plus',1,1,'2022-08-10 13:55:24','2022-08-10 13:55:24'),(47,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',5,5,'2022-08-10 13:56:26','2022-08-10 13:56:26'),(48,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',5,5,'2022-08-10 13:56:40','2022-08-10 13:56:40'),(49,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-08-10','success','plus',4,4,'2022-08-10 13:57:26','2022-08-10 13:57:26'),(50,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-08-10','success','plus',2,2,'2022-08-10 13:57:31','2022-08-10 13:57:31'),(51,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-08-10','success','plus',3,3,'2022-08-10 13:57:34','2022-08-10 13:57:34'),(52,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',5,5,'2022-08-10 13:57:45','2022-08-10 13:57:45'),(53,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',5,5,'2022-08-10 14:04:09','2022-08-10 14:04:09'),(54,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',5,5,'2022-08-10 14:05:25','2022-08-10 14:05:25'),(55,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',5,5,'2022-08-10 14:05:51','2022-08-10 14:05:51'),(56,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-08-10','success','plus',8,8,'2022-08-10 14:06:26','2022-08-10 14:06:26'),(57,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',5,5,'2022-08-10 14:06:35','2022-08-10 14:06:35'),(58,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',5,5,'2022-08-10 14:07:22','2022-08-10 14:07:22'),(59,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',5,5,'2022-08-10 14:10:22','2022-08-10 14:10:22'),(60,'Add Transfer Production','Tambah Transfer Produksi Berhasil','success','plus',5,5,'2022-08-10 14:11:54','2022-08-10 14:11:54'),(61,'Delete Transfer Production','Hapus Transfer Produksi Berhasil - 2022-08-10','success','plus',5,5,'2022-08-10 14:13:07','2022-08-10 14:13:07'),(62,'Update Transfer Production','Edit Transfer Produksi Berhasil','success','plus',5,5,'2022-08-10 14:16:38','2022-08-10 14:16:38'),(63,'Update Transfer Production','Edit Transfer Produksi Berhasil','success','plus',5,5,'2022-08-10 14:16:46','2022-08-10 14:16:46'),(64,'Update Transfer Production','Edit Transfer Produksi Berhasil','success','plus',5,5,'2022-08-10 14:16:46','2022-08-10 14:16:46'),(65,'Add Sack Weight','Tambah Berat Sak - 100 Kg','success','plus',5,5,'2022-08-10 16:27:03','2022-08-10 16:27:03'),(66,'Add Sack Weight','Tambah Berat Sak - 500 Kg','success','plus',5,5,'2022-08-10 16:27:29','2022-08-10 16:27:29'),(67,'Add Sack Weight','Tambah Berat Sak - 90 Kg','success','plus',5,5,'2022-08-10 16:28:27','2022-08-10 16:28:27'),(68,'Add Sack Weight','Tambah Berat Sak - 100 Kg','success','plus',5,5,'2022-08-10 16:41:13','2022-08-10 16:41:13'),(69,'Add Sack Weight','Tambah Berat Sak - 250 Kg','success','plus',5,5,'2022-08-10 16:41:30','2022-08-10 16:41:30'),(70,'Deactivate Raw Material','Nonaktif Berat Sak - 250 Kg','danger','trash',5,5,'2022-08-10 16:42:21','2022-08-10 16:42:21'),(71,'Deactivate Raw Material','Nonaktif Berat Sak - 100 Kg','danger','trash',5,5,'2022-08-10 16:42:29','2022-08-10 16:42:29'),(72,'Deactivate Raw Material','Nonaktif Berat Sak - 90 Kg','danger','trash',5,5,'2022-08-10 16:43:10','2022-08-10 16:43:10'),(73,'Deactivate Raw Material','Nonaktif Berat Sak - 100 Kg','danger','trash',5,5,'2022-08-10 16:43:17','2022-08-10 16:43:17'),(74,'Add Sack Weight','Tambah Berat Sak - 90 Kg','success','plus',5,5,'2022-08-10 16:43:52','2022-08-10 16:43:52'),(75,'Add Sack Weight','Tambah Berat Sak - 20000 Kg','success','plus',5,5,'2022-08-10 16:54:50','2022-08-10 16:54:50');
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
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `label_details`
--

LOCK TABLES `label_details` WRITE;
/*!40000 ALTER TABLE `label_details` DISABLE KEYS */;
INSERT INTO `label_details` VALUES (16,10,1,90.00,2.00,88.00,'X.BR.HDR.1/1','XBRHDR11','Sudah ditransfer',5,5,'2022-08-11 06:50:08','2022-08-11 09:36:50'),(17,10,2,90.00,2.00,88.00,'X.BR.HDR.1/2','XBRHDR12','Belum ditransfer',5,5,'2022-08-11 06:50:13','2022-08-11 08:43:59'),(18,10,3,90.00,2.00,88.00,'X.BR.HDR.1/3','XBRHDR13','Belum ditransfer',5,5,'2022-08-11 06:50:16','2022-08-11 08:07:44'),(19,10,4,90.00,2.00,88.00,'X.BR.HDR.1/4','XBRHDR14','Belum ditransfer',5,5,'2022-08-11 07:15:50','2022-08-11 08:12:50');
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
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `labels`
--

LOCK TABLES `labels` WRITE;
/*!40000 ALTER TABLE `labels` DISABLE KEYS */;
INSERT INTO `labels` VALUES (10,'X.BR.HDR.1','XBRHDR1',100,'1',4,2,5,5,'2022-08-10 10:19:14','2022-08-10 10:19:14');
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
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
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
INSERT INTO `menu_accesses` VALUES (1,'Supervisor','SUP','Kedatangan Bahan Baku,Transfer Produksi,Cracking','Aktif',1,1,'2022-08-09 17:03:45','2022-08-09 17:03:45'),(2,'Super Admin','SA','Kedatangan Bahan Baku,Transfer Produksi,Cracking','Aktif',1,1,'2022-08-09 17:03:45','2022-08-09 17:03:45'),(3,'Finance','FIN','Kedatangan Bahan Baku','Aktif',1,1,'2022-08-09 17:03:45','2022-08-09 17:03:45');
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
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'2014_10_12_000000_create_users_table',1),(2,'2014_10_12_100000_create_password_resets_table',1),(3,'2014_10_12_200000_add_two_factor_columns_to_users_table',1),(4,'2019_08_19_000000_create_failed_jobs_table',1),(5,'2019_12_14_000001_create_personal_access_tokens_table',1),(6,'2022_03_30_122740_create_activity_log_table',1),(7,'2022_03_30_122741_add_event_column_to_activity_log_table',1),(8,'2022_03_30_122742_add_batch_uuid_column_to_activity_log_table',1),(9,'2022_07_17_161027_create_labels_table',1),(10,'2022_07_17_161046_create_label_details_table',1),(11,'2022_07_17_161305_create_websites_table',1),(12,'2022_07_17_161312_create_raw_materials_table',1),(13,'2022_07_17_161321_create_productions_table',1),(14,'2022_07_17_161353_create_transactions_table',1),(15,'2022_07_17_161412_create_suppliers_table',1),(16,'2022_07_17_161449_create_reports_table',1),(17,'2022_07_17_161507_create_crackings_table',1),(18,'2022_07_17_161536_create_histories_table',1),(19,'2022_07_17_161543_create_menu_accesses_table',1),(20,'2022_07_22_003213_create_production_details_table',1),(21,'2022_08_09_223450_create_sack_weights_table',1);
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
  `berat_bersih` double(10,2) NOT NULL,
  `susut` double(10,2) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `production_details`
--

LOCK TABLES `production_details` WRITE;
/*!40000 ALTER TABLE `production_details` DISABLE KEYS */;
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
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `productions`
--

LOCK TABLES `productions` WRITE;
/*!40000 ALTER TABLE `productions` DISABLE KEYS */;
INSERT INTO `productions` VALUES (12,'2022-08-10',10,2,200000,5,5,'2022-08-10 14:16:46','2022-08-10 14:16:46');
/*!40000 ALTER TABLE `productions` ENABLE KEYS */;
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
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `raw_materials`
--

LOCK TABLES `raw_materials` WRITE;
/*!40000 ALTER TABLE `raw_materials` DISABLE KEYS */;
INSERT INTO `raw_materials` VALUES (1,1,'CLS','Cloves Stemps','Aktif',5,5,'2022-08-10 03:58:23','2022-08-10 03:58:23'),(2,2,'KUE','Kue Bolu','Aktif',5,5,'2022-08-10 04:00:13','2022-08-10 04:00:13'),(3,3,'GL','Gula','Aktif',5,5,'2022-08-10 04:01:20','2022-08-10 04:01:20'),(4,4,'BR','Beras','Aktif',5,5,'2022-08-10 04:01:27','2022-08-10 04:01:27');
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
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sack_weights`
--

LOCK TABLES `sack_weights` WRITE;
/*!40000 ALTER TABLE `sack_weights` DISABLE KEYS */;
INSERT INTO `sack_weights` VALUES (1,1.00,'Nonaktif',5,5,'2022-08-09 17:30:35','2022-08-09 17:30:39'),(2,3.00,'Nonaktif',5,5,'2022-08-09 17:30:46','2022-08-09 17:30:55'),(3,0.20,'Aktif',5,5,'2022-08-10 04:01:52','2022-08-10 04:01:52'),(4,0.50,'Aktif',5,5,'2022-08-10 04:01:58','2022-08-10 04:01:58'),(5,1.00,'Aktif',5,5,'2022-08-10 04:02:02','2022-08-10 04:02:02'),(6,1.50,'Aktif',5,5,'2022-08-10 04:02:26','2022-08-10 04:02:26'),(7,2.00,'Aktif',5,5,'2022-08-10 04:02:32','2022-08-10 04:02:32'),(8,100.00,'Nonaktif',5,5,'2022-08-10 16:27:03','2022-08-10 16:43:17'),(9,500.00,'Aktif',5,5,'2022-08-10 16:27:29','2022-08-10 16:27:29'),(10,90.00,'Nonaktif',5,5,'2022-08-10 16:28:27','2022-08-10 16:43:10'),(11,100.00,'Nonaktif',5,5,'2022-08-10 16:41:13','2022-08-10 16:42:29'),(12,250.00,'Nonaktif',5,5,'2022-08-10 16:41:30','2022-08-10 16:42:21'),(13,90.00,'Aktif',5,5,'2022-08-10 16:43:52','2022-08-10 16:43:52'),(14,20000.00,'Aktif',5,5,'2022-08-10 16:54:50','2022-08-10 16:54:50');
/*!40000 ALTER TABLE `sack_weights` ENABLE KEYS */;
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
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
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
INSERT INTO `suppliers` VALUES (1,'Kadek','KDK',1,'Aktif',5,5,'2022-08-10 04:02:50','2022-08-10 04:02:50'),(2,'Hendra','HDR',2,'Aktif',5,5,'2022-08-10 04:03:04','2022-08-10 04:03:04'),(3,'Surya','SRY',3,'Aktif',5,5,'2022-08-10 04:03:21','2022-08-10 04:03:21');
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
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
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
INSERT INTO `users` VALUES (1,'Administrator',NULL,NULL,NULL,'Aktif','SA','administrator@gmail.com',NULL,'$2y$10$OqOLY/6iXXMBjG5XJ6zVr.KEkZPOSVXapeVCcPzik7qK/.k5MNnNy',NULL,NULL,NULL,1,1,NULL,'2022-08-09 17:03:44','2022-08-09 17:03:44'),(2,'Developer',NULL,NULL,NULL,'Aktif','SA','developer@gmail.com',NULL,'$2y$10$QoI3xNThXMhGxJoqbfb/luoFNkTqADGO7FsLt2/MVRM7pTpJNERB.',NULL,NULL,NULL,2,2,NULL,'2022-08-09 17:03:44','2022-08-09 17:03:44'),(3,'Programmer',NULL,NULL,NULL,'Aktif','SA','programmer@gmail.com',NULL,'$2y$10$cE1XsGvi5F5Y8N8lbKB4GOUTB8M5iPaMJPHtYk1/9dLmxIIaW4psi',NULL,NULL,NULL,3,3,NULL,'2022-08-09 17:03:44','2022-08-09 17:03:44'),(4,'User',NULL,NULL,NULL,'Nonaktif','FIN','user@gmail.com',NULL,'$2y$10$gIa4VLF2GP.kdLV9.oSpxee.Se1xpYyxnmHE08IGeyObsoRANLvLq',NULL,NULL,NULL,4,4,NULL,'2022-08-09 17:03:44','2022-08-09 17:03:44'),(5,'Akbar Bintang Mahendra',NULL,NULL,NULL,'Aktif','SA','akbarbintangmahendra@gmail.com',NULL,'$2y$10$Tdo9Te9RK/HZDaf6TzuuKu2gv7ZC3Nbnp4U5wkePqGKOzK0.IuI4C',NULL,NULL,NULL,5,5,'1lZiafu5VGY2pGbeFN5ng32HDHz8amQZsM7Uan59LiOMssAB7kD7MqVaLHlf','2022-08-09 17:03:44','2022-08-09 17:03:44');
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
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2022-08-11 16:43:03
