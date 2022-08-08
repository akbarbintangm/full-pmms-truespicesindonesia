-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 08, 2022 at 09:06 PM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.1.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u281132690_truespicesid`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_log`
--

CREATE TABLE `activity_log` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `log_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `causer_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `causer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`properties`)),
  `batch_uuid` char(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `crackings`
--

CREATE TABLE `crackings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `histories`
--

CREATE TABLE `histories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name_history` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content_history` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `alert_history` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `action_history` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint(20) NOT NULL,
  `updated_by` bigint(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `histories`
--

INSERT INTO `histories` (`id`, `name_history`, `content_history`, `alert_history`, `action_history`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Add User', 'Tambah User akbarbintangmahendra.freelancer@gmail.com', 'success', 'plus', 5, 5, '2022-08-08 18:12:20', '2022-08-08 18:12:20'),
(2, 'Add User', 'Registrasi User oleh Admin', 'success', 'plus', 6, 6, '2022-08-08 18:12:20', '2022-08-08 18:12:20'),
(3, 'Add Supplier', 'Tambah Supplier - Kadek', 'success', 'plus', 5, 5, '2022-08-08 18:13:54', '2022-08-08 18:13:54'),
(4, 'Add User', 'Tambah User akbarbintangmahendrahnn@gmail.com', 'success', 'plus', 5, 5, '2022-08-08 18:15:17', '2022-08-08 18:15:17'),
(5, 'Add User', 'Registrasi User oleh Admin', 'success', 'plus', 7, 7, '2022-08-08 18:15:17', '2022-08-08 18:15:17'),
(6, 'Add User', 'Tambah User eqeqweqe@gmail.com', 'success', 'plus', 5, 5, '2022-08-08 18:17:41', '2022-08-08 18:17:41'),
(7, 'Add User', 'Registrasi User oleh Admin', 'success', 'plus', 8, 8, '2022-08-08 18:17:41', '2022-08-08 18:17:41'),
(8, 'Add User', 'Tambah User asdasdad@gmail.com', 'success', 'plus', 5, 5, '2022-08-08 18:19:37', '2022-08-08 18:19:37'),
(9, 'Add User', 'Registrasi User oleh Admin', 'success', 'plus', 9, 9, '2022-08-08 18:19:37', '2022-08-08 18:19:37'),
(10, 'Login', 'Login berhasil', 'success', 'user-check', 5, 5, '2022-08-08 18:38:10', '2022-08-08 18:38:10'),
(11, 'Add User', 'Tambah User 456456@gmail.com', 'success', 'plus', 5, 5, '2022-08-08 18:38:24', '2022-08-08 18:38:24'),
(12, 'Add User', 'Registrasi User oleh Admin', 'success', 'plus', 10, 10, '2022-08-08 18:38:24', '2022-08-08 18:38:24'),
(13, 'Add User', 'Tambah User rgfgdfdgfdg@gmail.com', 'success', 'plus', 5, 5, '2022-08-08 18:40:26', '2022-08-08 18:40:26'),
(14, 'Add User', 'Registrasi User oleh Admin', 'success', 'plus', 11, 11, '2022-08-08 18:40:26', '2022-08-08 18:40:26'),
(15, 'Add User', 'Tambah User 456456456@gmail.com', 'success', 'plus', 5, 5, '2022-08-08 18:41:50', '2022-08-08 18:41:50'),
(16, 'Add User', 'Registrasi User oleh Admin', 'success', 'plus', 12, 12, '2022-08-08 18:41:50', '2022-08-08 18:41:50'),
(17, 'Add User', 'Tambah User 345345345@gmail.com', 'success', 'plus', 5, 5, '2022-08-08 18:42:15', '2022-08-08 18:42:15'),
(18, 'Add User', 'Registrasi User oleh Admin', 'success', 'plus', 13, 13, '2022-08-08 18:42:15', '2022-08-08 18:42:15'),
(19, 'Add User', 'Tambah User 32434234@gmail.com', 'success', 'plus', 5, 5, '2022-08-08 18:43:38', '2022-08-08 18:43:38'),
(20, 'Add User', 'Registrasi User oleh Admin', 'success', 'plus', 14, 14, '2022-08-08 18:43:38', '2022-08-08 18:43:38'),
(21, 'Add User', 'Tambah User 4353534ffsd@gmail.com', 'success', 'plus', 5, 5, '2022-08-08 18:44:37', '2022-08-08 18:44:37'),
(22, 'Add User', 'Registrasi User oleh Admin', 'success', 'plus', 15, 15, '2022-08-08 18:44:37', '2022-08-08 18:44:37'),
(23, 'Add User', 'Tambah User 234234234@gmail.com', 'success', 'plus', 5, 5, '2022-08-08 18:46:26', '2022-08-08 18:46:26'),
(24, 'Add User', 'Registrasi User oleh Admin', 'success', 'plus', 16, 16, '2022-08-08 18:46:26', '2022-08-08 18:46:26'),
(25, 'Add User', 'Tambah User 23226262636326@gmail.com', 'success', 'plus', 5, 5, '2022-08-08 18:47:21', '2022-08-08 18:47:21'),
(26, 'Add User', 'Registrasi User oleh Admin', 'success', 'plus', 17, 17, '2022-08-08 18:47:21', '2022-08-08 18:47:21'),
(27, 'Add User', 'Tambah User 8932748973@8979.com', 'success', 'plus', 5, 5, '2022-08-08 19:01:49', '2022-08-08 19:01:49'),
(28, 'Add User', 'Registrasi User oleh Admin', 'success', 'plus', 18, 18, '2022-08-08 19:01:49', '2022-08-08 19:01:49'),
(29, 'Add User', 'Tambah User 345454545434545@gmail.com', 'success', 'plus', 5, 5, '2022-08-08 19:02:40', '2022-08-08 19:02:40'),
(30, 'Add User', 'Registrasi User oleh Admin', 'success', 'plus', 19, 19, '2022-08-08 19:02:40', '2022-08-08 19:02:40'),
(31, 'Add User', 'Tambah User 43544@gmail.com', 'success', 'plus', 5, 5, '2022-08-08 19:03:06', '2022-08-08 19:03:06'),
(32, 'Add User', 'Registrasi User oleh Admin', 'success', 'plus', 20, 20, '2022-08-08 19:03:06', '2022-08-08 19:03:06'),
(33, 'Add User', 'Tambah User 788979@gmail.com', 'success', 'plus', 5, 5, '2022-08-08 19:04:05', '2022-08-08 19:04:05'),
(34, 'Add User', 'Registrasi User oleh Admin', 'success', 'plus', 21, 21, '2022-08-08 19:04:05', '2022-08-08 19:04:05');

-- --------------------------------------------------------

--
-- Table structure for table `labels`
--

CREATE TABLE `labels` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `label` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label_barcode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `berat_estimasi` int(11) NOT NULL,
  `no_po` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_bahan_baku` bigint(20) NOT NULL,
  `id_supplier` bigint(20) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `label_details`
--

CREATE TABLE `label_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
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
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menu_accesses`
--

CREATE TABLE `menu_accesses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `list_menu` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu_accesses`
--

INSERT INTO `menu_accesses` (`id`, `role`, `kode_role`, `list_menu`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Supervisor', 'SUP', 'Kedatangan Bahan Baku,Transfer Produksi,Cracking', 'Aktif', 1, 1, '2022-08-08 18:11:43', '2022-08-08 18:11:43'),
(2, 'Super Admin', 'SA', 'Kedatangan Bahan Baku,Transfer Produksi,Cracking', 'Aktif', 1, 1, '2022-08-08 18:11:43', '2022-08-08 18:11:43'),
(3, 'Finance', 'FIN', 'Kedatangan Bahan Baku', 'Aktif', 1, 1, '2022-08-08 18:11:43', '2022-08-08 18:11:43');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_resets_table', 1),
(3, '2014_10_12_200000_add_two_factor_columns_to_users_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2022_03_30_122740_create_activity_log_table', 1),
(7, '2022_03_30_122741_add_event_column_to_activity_log_table', 1),
(8, '2022_03_30_122742_add_batch_uuid_column_to_activity_log_table', 1),
(9, '2022_07_17_161027_create_labels_table', 1),
(10, '2022_07_17_161046_create_label_details_table', 1),
(11, '2022_07_17_161305_create_websites_table', 1),
(12, '2022_07_17_161312_create_raw_materials_table', 1),
(13, '2022_07_17_161321_create_productions_table', 1),
(14, '2022_07_17_161353_create_transactions_table', 1),
(15, '2022_07_17_161412_create_suppliers_table', 1),
(16, '2022_07_17_161449_create_reports_table', 1),
(17, '2022_07_17_161507_create_crackings_table', 1),
(18, '2022_07_17_161536_create_histories_table', 1),
(19, '2022_07_17_161543_create_menu_accesses_table', 1),
(20, '2022_07_22_003213_create_production_details_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `productions`
--

CREATE TABLE `productions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tanggal_permintaan` date NOT NULL,
  `id_label` bigint(20) NOT NULL,
  `shift` int(11) NOT NULL,
  `jumlah_permintaan` bigint(20) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `production_details`
--

CREATE TABLE `production_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_production` bigint(20) NOT NULL,
  `id_label` bigint(20) NOT NULL,
  `no_bagian` bigint(20) NOT NULL,
  `berat_bersih` double(10,2) NOT NULL,
  `susut` double(10,2) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `raw_materials`
--

CREATE TABLE `raw_materials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_kode_bahan_baku` bigint(20) DEFAULT NULL,
  `kode_bahan_baku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_bahan_baku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_supplier` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_supplier` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_kode_supplier` bigint(20) NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `nama_supplier`, `kode_supplier`, `no_kode_supplier`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Kadek', 'TRYSPLR', 1, 'Aktif', 5, 5, '2022-08-08 18:13:54', '2022-08-08 18:13:54');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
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
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `phone`, `staff_code`, `status_sdm`, `status`, `role`, `email`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `created_by`, `updated_by`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', NULL, NULL, NULL, 'Aktif', 'SA', 'administrator@gmail.com', NULL, '$2y$10$Mj1rSOiR7nrpBTs88tNykeaTgLwMA0z0Ng9UZR3J7Y99dueAxBKxG', NULL, NULL, NULL, 1, 1, NULL, '2022-08-08 18:10:22', '2022-08-08 18:10:22'),
(2, 'Developer', NULL, NULL, NULL, 'Aktif', 'SA', 'developer@gmail.com', NULL, '$2y$10$ehUrNjfBD9vsus23TG193urmtqfwxtRJH9kYv2id9J2MQPi.aLDzW', NULL, NULL, NULL, 1, 1, NULL, '2022-08-08 18:10:22', '2022-08-08 18:10:22'),
(3, 'User', NULL, NULL, NULL, 'Nonaktif', 'FIN', 'user@gmail.com', NULL, '$2y$10$FPZGU5ezQ9ZPx0Zyw/7LyOuWdB32CGbIKxalpLi0PCZeD9uXg1d2O', NULL, NULL, NULL, 1, 1, NULL, '2022-08-08 18:10:22', '2022-08-08 18:10:22'),
(4, 'Programmer', NULL, NULL, NULL, 'Aktif', 'SA', 'programmer@gmail.com', NULL, '$2y$10$4p1iqOhgg3bEMXZmqySZ/OeMn5L.TtbXS5KFR/S1vFZuegYRIX5Oe', NULL, NULL, NULL, 1, 1, NULL, '2022-08-08 18:10:22', '2022-08-08 18:10:22'),
(5, 'Akbar Bintang Mahendra', NULL, NULL, NULL, 'Aktif', 'SA', 'akbarbintangmahendra@gmail.com', NULL, '$2y$10$f5hIjdoQmisf1n4o8h0MnONZ5hB3FoVoZCjXSq900jSX8ZwSQHeJe', NULL, NULL, NULL, 1, 1, 'rzrIQM9l6d6LzJRbhKQn5u9i4SG1GnQHd4ITkD2X022fThT7fFHkIzkrVYMN', '2022-08-08 18:10:22', '2022-08-08 18:10:22'),
(6, 'Hendra Surya Akbar', '+6287863385482', NULL, NULL, 'Nonaktif', 'SA', 'akbarbintangmahendra.freelancer@gmail.com', NULL, '$2y$10$WNiNocLd02eILdd7OC1iMezVi/QhgVDxwAou2keJ8uk8MaXMVsZ.e', NULL, NULL, NULL, 5, 5, NULL, '2022-08-08 18:12:20', '2022-08-08 18:12:20'),
(7, 'Hendra', '+6287863385482', NULL, NULL, 'Nonaktif', 'FIN', 'akbarbintangmahendrahnn@gmail.com', NULL, '$2y$10$GbYdrcOO76MTadBvTY1ADu9EL3xYTeywkQLr8D1EoqClGKexMHsoi', NULL, NULL, NULL, 5, 5, NULL, '2022-08-08 18:15:17', '2022-08-08 18:15:17'),
(8, 'Akbar Bintang Mahendra', '+6287863385482', NULL, NULL, 'Nonaktif', 'SA', 'eqeqweqe@gmail.com', NULL, '$2y$10$nzXddsfPZ70A9TT03o3O/.sTaG3OE.FfxMhp1HKhrHFX77ZXHb4su', NULL, NULL, NULL, 5, 5, NULL, '2022-08-08 18:17:41', '2022-08-08 18:17:41'),
(9, 'Akbar Bintang Mahendra', '+6287863385482', NULL, NULL, 'Nonaktif', 'FIN', 'asdasdad@gmail.com', NULL, '$2y$10$QPVOhjI1QT/Y.TJZe15opOs/OQi143ty6BTRXbfTr4QcMlho2C7Gu', NULL, NULL, NULL, 5, 5, NULL, '2022-08-08 18:19:37', '2022-08-08 18:19:37'),
(10, 'Akbar Bintang Mahendra', '+6287863385482', NULL, NULL, 'Nonaktif', 'FIN', '456456@gmail.com', NULL, '$2y$10$LJ3RmHbcbgrMO4q15cpiKeV5xBC9e.EflihTBp4XmO1AeFVmbDA7.', NULL, NULL, NULL, 5, 5, NULL, '2022-08-08 18:38:24', '2022-08-08 18:38:24'),
(11, 'Akbar Bintang Mahendra', '+6287863385482', NULL, NULL, 'Nonaktif', 'SA', 'rgfgdfdgfdg@gmail.com', NULL, '$2y$10$Kd3815h5k3S7Q/ctbmJPVu495.zTJb9sKGlJ3k1/D04w4c29aVGWy', NULL, NULL, NULL, 5, 5, NULL, '2022-08-08 18:40:26', '2022-08-08 18:40:26'),
(12, 'Akbar Bintang Mahendra', '+6287863385482', NULL, NULL, 'Nonaktif', 'SA', '456456456@gmail.com', NULL, '$2y$10$1ltTCHuxd7OiNdnPSixhruETP0skd6aQ./KrBpfBefikdejX/rSra', NULL, NULL, NULL, 5, 5, NULL, '2022-08-08 18:41:50', '2022-08-08 18:41:50'),
(13, 'Akbar Bintang Mahendra', '+6287863385482', NULL, NULL, 'Nonaktif', 'FIN', '345345345@gmail.com', NULL, '$2y$10$cYXAtpcp8qA.pWYNumWb4.MEeXvx32Y.8PcMty4snIIpGuW4ETjQK', NULL, NULL, NULL, 5, 5, NULL, '2022-08-08 18:42:15', '2022-08-08 18:42:15'),
(14, 'Akbar Bintang Mahendra', '+6287863385482', NULL, NULL, 'Nonaktif', 'SA', '32434234@gmail.com', NULL, '$2y$10$2O2ayRpChpeoGZBf0yWWNOThc/lN9CpSDZJ/Uwr23ngVN5CtlueV6', NULL, NULL, NULL, 5, 5, NULL, '2022-08-08 18:43:38', '2022-08-08 18:43:38'),
(15, 'Akbar Bintang Mahendra', '+6287863385482', NULL, NULL, 'Nonaktif', 'FIN', '4353534ffsd@gmail.com', NULL, '$2y$10$r16iEdv4qLa.l5ohp9VosuO907ZydqHYZlwsZSnCwXAGglNoXsbB.', NULL, NULL, NULL, 5, 5, NULL, '2022-08-08 18:44:37', '2022-08-08 18:44:37'),
(16, 'Akbar Bintang Mahendra', '+6287863385482', NULL, NULL, 'Nonaktif', 'FIN', '234234234@gmail.com', NULL, '$2y$10$dNBoRSti1HbV5v2hvOV8g.kkPbWNSiwXqeT7lmZR9R9QHKAEL5aoq', NULL, NULL, NULL, 5, 5, NULL, '2022-08-08 18:46:26', '2022-08-08 18:46:26'),
(17, 'Akbar Bintang Mahendra', '+6287863385482', NULL, NULL, 'Nonaktif', 'SA', '23226262636326@gmail.com', NULL, '$2y$10$EewaXF03JP7ZUDRJQAoauuRCxZqQfna1.wCt0/ruL24dKEkj9G12m', NULL, NULL, NULL, 5, 5, NULL, '2022-08-08 18:47:21', '2022-08-08 18:47:21'),
(18, 'Akbar Bintang Mahendra', '+6287863385482', NULL, NULL, 'Nonaktif', 'FIN', '8932748973@8979.com', NULL, '$2y$10$isnYNrPAcC0jZJ9dHdV/m.RL6TlLWiaK.48TC/uhbQ.IBkV1WY1qq', NULL, NULL, NULL, 5, 5, NULL, '2022-08-08 19:01:49', '2022-08-08 19:01:49'),
(19, 'Akbar Bintang Mahendra', '+6287863385482', NULL, NULL, 'Nonaktif', 'SUP', '345454545434545@gmail.com', NULL, '$2y$10$oR1aUSFw7U3jv5gUG8bS/OETA5VmN0wfm8b5yiYr7csV8KYYikQVW', NULL, NULL, NULL, 5, 5, NULL, '2022-08-08 19:02:40', '2022-08-08 19:02:40'),
(20, 'Akbar Bintang Mahendra', '+6287863385482', NULL, NULL, 'Nonaktif', 'FIN', '43544@gmail.com', NULL, '$2y$10$JSyAhQe1.gSfjcn4eEciBumQAF1wnUtzDi2iQWXyIlhcCzxFv/pmi', NULL, NULL, NULL, 5, 5, NULL, '2022-08-08 19:03:06', '2022-08-08 19:03:06'),
(21, 'Akbar Bintang Mahendra', '+6287863385482', NULL, NULL, 'Nonaktif', 'SA', '788979@gmail.com', NULL, '$2y$10$.Zevx3ujS7Af2sLzrIaVE.A77knGZMN0MgHOmLLC9ucqHhmqh0COm', NULL, NULL, NULL, 5, 5, NULL, '2022-08-08 19:04:05', '2022-08-08 19:04:05');

-- --------------------------------------------------------

--
-- Table structure for table `websites`
--

CREATE TABLE `websites` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_log`
--
ALTER TABLE `activity_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subject` (`subject_type`,`subject_id`),
  ADD KEY `causer` (`causer_type`,`causer_id`),
  ADD KEY `activity_log_log_name_index` (`log_name`);

--
-- Indexes for table `crackings`
--
ALTER TABLE `crackings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `histories`
--
ALTER TABLE `histories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `labels`
--
ALTER TABLE `labels`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `label_details`
--
ALTER TABLE `label_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_accesses`
--
ALTER TABLE `menu_accesses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `productions`
--
ALTER TABLE `productions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `production_details`
--
ALTER TABLE `production_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `raw_materials`
--
ALTER TABLE `raw_materials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `websites`
--
ALTER TABLE `websites`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_log`
--
ALTER TABLE `activity_log`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `crackings`
--
ALTER TABLE `crackings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `histories`
--
ALTER TABLE `histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `labels`
--
ALTER TABLE `labels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `label_details`
--
ALTER TABLE `label_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `menu_accesses`
--
ALTER TABLE `menu_accesses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `productions`
--
ALTER TABLE `productions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `production_details`
--
ALTER TABLE `production_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `raw_materials`
--
ALTER TABLE `raw_materials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `websites`
--
ALTER TABLE `websites`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
