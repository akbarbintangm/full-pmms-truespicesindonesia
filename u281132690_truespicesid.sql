-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 27, 2022 at 08:45 PM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 8.0.10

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
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

--
-- Dumping data for table `labels`
--

INSERT INTO `labels` (`id`, `label`, `label_barcode`, `berat_estimasi`, `no_po`, `id_bahan_baku`, `id_supplier`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(2, 'X.WSK.SPLR1.7', 'XWSKSPLR17', 1000, '7', 3, 1, 1, 1, '2022-07-22 13:43:14', '2022-07-22 13:43:14'),
(3, 'X.CLS.FRDY.7', 'XCLSFRDY7', 2500, '7', 5, 2, 7, 7, '2022-07-22 14:22:54', '2022-07-22 14:22:54'),
(5, 'X.NMAB.ELF.2', 'XNMABELF2', 1200, '2', 6, 3, 7, 7, '2022-07-25 09:42:32', '2022-07-25 09:42:32'),
(7, 'X.BAKU1.KDSP1.1', 'XBAKU1KDSP11', 100, '1', 8, 4, 4, 4, '2022-07-25 18:01:19', '2022-07-25 18:01:19'),
(8, 'X.KDBB12.SUP2.1', 'XKDBB12SUP21', 50, '1', 9, 5, 4, 4, '2022-07-25 18:03:27', '2022-07-25 18:03:27'),
(9, 'X.KDBB1.SPLR1.1', 'XKDBB1SPLR11', 200, '1', 7, 1, 4, 4, '2022-07-25 18:04:41', '2022-07-25 18:04:41');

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
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `label_details`
--

INSERT INTO `label_details` (`id`, `id_label`, `no_bagian`, `berat_bruto`, `berat_sak`, `berat_netto`, `label_detail`, `label_detail_barcode`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(200, 7, 1, 10.00, 0.50, 9.50, 'X.BAKU1.KDSP1.1/1', 'XBAKU1KDSP111', 4, 4, '2022-07-25 18:05:44', '2022-07-25 18:05:46'),
(201, 7, 2, 20.00, 0.50, 19.50, 'X.BAKU1.KDSP1.1/2', 'XBAKU1KDSP112', 4, 4, '2022-07-25 18:06:37', '2022-07-25 18:06:39'),
(202, 8, 1, 20.00, 1.00, 19.00, 'X.KDBB12.SUP2.1/1', 'XKDBB12SUP211', 4, 4, '2022-07-25 18:07:57', '2022-07-25 18:07:58'),
(203, 8, 2, 9.00, 1.00, 8.00, 'X.KDBB12.SUP2.1/2', 'XKDBB12SUP212', 4, 4, '2022-07-25 18:08:17', '2022-07-25 18:08:58'),
(206, 9, 1, 50.00, 0.50, 49.50, 'X.KDBB1.SPLR1.1/1', 'XKDBB1SPLR111', 4, 4, '2022-07-25 18:12:02', '2022-07-25 18:12:03'),
(207, 9, 2, 80.00, 0.50, 79.50, 'X.KDBB1.SPLR1.1/2', 'XKDBB1SPLR112', 4, 4, '2022-07-25 18:12:11', '2022-07-25 18:12:13');

-- --------------------------------------------------------

--
-- Table structure for table `menu_accesses`
--

CREATE TABLE `menu_accesses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `list_menu` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

--
-- Dumping data for table `productions`
--

INSERT INTO `productions` (`id`, `tanggal_permintaan`, `id_label`, `shift`, `jumlah_permintaan`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(3, '2022-07-22', 3, 1, 30, 7, 7, '2022-07-22 14:34:41', '2022-07-22 14:34:41'),
(4, '2022-07-25', 5, 2, 3, 7, 7, '2022-07-25 09:44:10', '2022-07-25 09:44:10'),
(5, '2022-07-25', 2, 1, 1, 7, 7, '2022-07-25 09:47:49', '2022-07-25 09:47:49'),
(6, '2022-07-25', 8, 1, 1, 4, 4, '2022-07-25 18:13:19', '2022-07-25 18:13:19'),
(7, '2022-07-25', 7, 1, 1, 4, 4, '2022-07-25 18:13:41', '2022-07-25 18:13:41'),
(9, '2022-07-26', 9, 1, 100, 4, 4, '2022-07-26 05:35:29', '2022-07-26 05:35:29');

-- --------------------------------------------------------

--
-- Table structure for table `production_details`
--

CREATE TABLE `production_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_production` bigint(20) NOT NULL,
  `id_label` bigint(20) NOT NULL,
  `berat_bersih` double(10,2) NOT NULL,
  `susut` double(10,2) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `production_details`
--

INSERT INTO `production_details` (`id`, `id_production`, `id_label`, `berat_bersih`, `susut`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(3, 4, 5, 0.00, 0.00, 7, 7, '2022-07-25 09:44:10', '2022-07-25 09:44:10'),
(4, 5, 2, 0.00, 0.00, 7, 7, '2022-07-25 09:47:49', '2022-07-25 09:47:49'),
(6, 7, 7, 0.00, 0.00, 4, 4, '2022-07-25 18:13:42', '2022-07-25 18:13:42'),
(19, 8, 8, 0.00, 0.00, 4, 4, '2022-07-25 19:07:37', '2022-07-25 19:07:37'),
(24, 9, 9, 0.00, 0.00, 4, 4, '2022-07-26 07:07:28', '2022-07-26 07:07:28');

-- --------------------------------------------------------

--
-- Table structure for table `raw_materials`
--

CREATE TABLE `raw_materials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_kode_bahan_baku` bigint(20) DEFAULT NULL,
  `kode_bahan_baku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_bahan_baku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `raw_materials`
--

INSERT INTO `raw_materials` (`id`, `no_kode_bahan_baku`, `kode_bahan_baku`, `nama_bahan_baku`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(3, 1, 'WSKK', 'WASEKK', 1, 1, '2022-07-22 14:18:03', '2022-07-22 14:18:03'),
(5, 2, 'CLS', 'Cloves Stemps', 7, 7, '2022-07-22 14:21:37', '2022-07-22 14:21:37'),
(6, 3, 'NMAB', 'Nutmeg ABCD', 7, 7, '2022-07-25 09:42:10', '2022-07-25 09:42:10'),
(7, 4, 'KDBB1', 'Bahan Baku 1', 4, 4, '2022-07-25 17:59:20', '2022-07-25 17:59:20'),
(8, 5, 'BAKU1', 'New Bahan Baku 1', 4, 4, '2022-07-25 17:59:41', '2022-07-25 17:59:41'),
(9, 6, 'KDBB12', 'Bahan Baku 12', 4, 4, '2022-07-25 18:00:06', '2022-07-25 18:00:06');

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
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `nama_supplier`, `kode_supplier`, `no_kode_supplier`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Supplier 2', 'SPLR1', 1, 1, 1, '2022-07-22 01:43:15', '2022-07-22 01:43:15'),
(2, 'Ferdyy', 'FRDY', 2, 7, 7, '2022-07-22 14:22:21', '2022-07-22 14:22:21'),
(3, 'Elfath', 'ELF', 3, 7, 7, '2022-07-25 09:41:54', '2022-07-25 09:41:54'),
(4, 'Supplier 1', 'KDSP1', 4, 4, 4, '2022-07-25 17:58:09', '2022-07-25 17:58:09'),
(5, 'Supplier 2', 'SUP2', 5, 4, 4, '2022-07-25 17:58:25', '2022-07-25 17:58:25'),
(6, 'New Supplier 1', 'SPLR1', 6, 4, 4, '2022-07-25 17:58:51', '2022-07-25 17:58:51');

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
(1, 'Administrator', NULL, NULL, NULL, 'Aktif', 'NMAB', 'administrator@gmail.com', NULL, '$2y$10$l0leA9R.5kKCQSwA7cYPROpWBddfAcS/XELPr2Crcd5WcdRqTxtjK', NULL, NULL, NULL, 1, 1, 'T5fVtkuAQyQyXMJWlphGraeNJkCkZw4nWjlXigHPNczZibucfYrSxlxa3AdR', '2022-07-22 00:47:03', '2022-07-22 00:47:03'),
(2, 'Developer', NULL, NULL, NULL, 'Aktif', 'NMAB', 'developer@gmail.com', NULL, '$2y$10$gx17byGDUooAhHN0UclQ2OQOuarGhfi8oY3iKdr3Vbr9uUWuSsa5y', NULL, NULL, NULL, 1, 1, NULL, '2022-07-22 00:47:04', '2022-07-22 00:47:04'),
(3, 'User', NULL, NULL, NULL, 'Nonaktif', 'MCF', 'user@gmail.com', NULL, '$2y$10$xSpV5iF3xnLwWEb.DLHUCOWdt8iTUxsT5TBvZXVlMAOQihJtCbd8y', NULL, NULL, NULL, 1, 1, NULL, '2022-07-22 00:47:04', '2022-07-22 00:47:04'),
(4, 'Akbar Bintang Mahendra', NULL, NULL, NULL, 'Aktif', 'NMAB', 'akbarbintangmahendra@gmail.com', NULL, '$2y$10$ig06nSj0YudzBjslhVUqZuPs6LHRhKLiYvh/FSMhrYNVip8.tB8..', NULL, NULL, NULL, 1, 1, '1ExbTIc0O3Fk2hSC7ucksIWcz8Gz8d3VY7XkxWMV0jHpRHQQ3vsCyUZG7I1X', '2022-07-22 00:47:04', '2022-07-22 00:47:04'),
(7, 'Fatih', NULL, NULL, NULL, 'Aktif', '2', 'fatih130@gmail.com', NULL, '$2y$10$9oIRLzJfDHYkbZPPL.2xIONoJbMWz7WoiVpME2OqgikGCqVEv.NfS', NULL, NULL, NULL, 1, 1, 'VD0z5WuqrEInZrvzvTGZYKyU1Wd6A7lkF3bxRx1lYCtfThaYb5hSAVbxL9gN', '2022-07-22 14:19:35', '2022-07-22 14:19:35');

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `labels`
--
ALTER TABLE `labels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `label_details`
--
ALTER TABLE `label_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=208;

--
-- AUTO_INCREMENT for table `menu_accesses`
--
ALTER TABLE `menu_accesses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `production_details`
--
ALTER TABLE `production_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `raw_materials`
--
ALTER TABLE `raw_materials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `websites`
--
ALTER TABLE `websites`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
