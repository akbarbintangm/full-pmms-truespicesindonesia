-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jan 29, 2023 at 10:53 AM
-- Server version: 10.5.12-MariaDB-cll-lve
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u227739748_dev_truespices`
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
-- Table structure for table `authority_products`
--

CREATE TABLE `authority_products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_pallet_production` bigint(20) NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `authority_product_details`
--

CREATE TABLE `authority_product_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_pallet_production` bigint(20) DEFAULT NULL,
  `id_authority_product_detail` bigint(20) NOT NULL,
  `id_racking` bigint(20) NOT NULL,
  `id_racking_detail` bigint(20) NOT NULL,
  `id_rapid_test` bigint(20) NOT NULL,
  `id_rapid_test_detail` bigint(20) NOT NULL,
  `id_metal_detector` bigint(20) NOT NULL,
  `id_metal_detector_detail` bigint(20) NOT NULL,
  `id_plug_sample` bigint(20) NOT NULL,
  `id_plug_sample_detail` bigint(20) NOT NULL,
  `id_ultraviolet` bigint(20) NOT NULL,
  `status_sack` bigint(20) NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `crackings`
--

CREATE TABLE `crackings` (
  `id` bigint(20) UNSIGNED NOT NULL,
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
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `crackings`
--

INSERT INTO `crackings` (`id`, `id_production`, `id_label`, `no_bagian`, `berat_kusam_cracking`, `berat_tidak_kusam_cracking`, `berat_bruto_tf_cracking`, `berat_sak_tf_cracking`, `berat_bruto_cracking`, `berat_netto_cracking`, `berat_bersih_cracking`, `susut_cracking`, `label_cracking`, `label_cracking_barcode`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 0.00, 0.00, 89.00, 1.00, 89.00, 88.00, 0.00, 1.00, '0', '0', 1, 1, 1, '2023-01-15 11:03:38', '2023-01-15 11:04:17'),
(2, 1, 1, 2, 0.00, 0.00, 89.00, 1.00, 89.00, 88.00, 0.00, 1.00, '0', '0', 1, 1, 1, '2023-01-15 11:03:41', '2023-01-15 11:07:26'),
(3, 2, 1, 3, 0.00, 0.00, 134.00, 1.00, 134.00, 133.00, 0.00, 16.00, '0', '0', 1, 1, 1, '2023-01-15 11:10:47', '2023-01-15 11:11:24'),
(4, 2, 1, 4, 0.00, 0.00, 134.00, 1.00, 134.00, 133.00, 0.00, 16.00, '0', '0', 1, 1, 1, '2023-01-15 11:10:51', '2023-01-15 11:29:16'),
(5, 3, 2, 1, 0.00, 0.00, 190.00, 1.00, 190.00, 189.00, 0.00, 10.00, '0', '0', 1, 1, 1, '2023-01-20 16:15:52', '2023-01-20 16:20:19'),
(6, 3, 2, 2, 0.00, 0.00, 190.00, 1.00, 190.00, 189.00, 0.00, 10.00, '0', '0', 1, 1, 1, '2023-01-20 16:16:11', '2023-01-20 16:23:32'),
(7, 4, 2, 3, 0.00, 0.00, 198.00, 1.00, 198.00, 197.00, 0.00, 2.00, '0', '0', 1, 1, 1, '2023-01-20 16:39:26', '2023-01-20 16:40:03'),
(8, 5, 3, 1, 0.00, 0.00, 298.00, 1.00, 298.00, 297.00, 0.00, 2.00, '0', '0', 1, 1, 1, '2023-01-21 07:47:34', '2023-01-21 08:03:35'),
(9, 5, 3, 2, 0.00, 0.00, 298.00, 1.00, 298.00, 297.00, 0.00, 2.00, '0', '0', 1, 1, 1, '2023-01-21 07:47:38', '2023-01-21 08:04:30'),
(10, 6, 3, 3, 0.00, 0.00, 298.00, 1.00, 298.00, 297.00, 0.00, 2.00, '0', '0', 1, 1, 1, '2023-01-21 08:08:48', '2023-01-21 08:09:21'),
(11, 7, 3, 4, 0.00, 0.00, 298.00, 1.00, 298.00, 297.00, 0.00, 2.00, '0', '0', 1, 1, 1, '2023-01-21 10:16:08', '2023-01-21 10:17:07'),
(12, 8, 4, 1, 0.00, 0.00, 298.00, 1.00, 298.00, 297.00, 0.00, 2.00, '0', '0', 1, 1, 1, '2023-01-21 10:25:44', '2023-01-21 10:26:12'),
(13, 8, 4, 2, 0.00, 0.00, 298.00, 1.00, 298.00, 297.00, 0.00, 2.00, '0', '0', 1, 1, 1, '2023-01-21 10:25:48', '2023-01-21 10:27:19'),
(14, 9, 4, 3, 0.00, 0.00, 298.00, 1.00, 298.00, 297.00, 0.00, 2.00, '0', '0', 1, 1, 1, '2023-01-21 10:32:35', '2023-01-21 10:33:01'),
(15, 10, 4, 4, 0.00, 0.00, 98.00, 1.00, 98.00, 97.00, 0.00, 202.00, '0', '0', 1, 1, 1, '2023-01-21 10:37:07', '2023-01-21 13:24:42'),
(16, 10, 4, 5, 0.00, 0.00, 89.00, 1.00, 89.00, 88.00, 0.00, 1.00, '0', '0', 1, 1, 1, '2023-01-21 12:11:05', '2023-01-21 13:25:15'),
(17, 10, 4, 6, 0.00, 0.00, 89.00, 1.00, 89.00, 88.00, 0.00, 1.00, '0', '0', 1, 1, 1, '2023-01-21 13:24:41', '2023-01-21 13:25:09'),
(18, 11, 4, 7, 0.00, 0.00, 97.00, 1.00, 97.00, 96.00, 0.00, 1.00, '0', '0', 1, 1, 1, '2023-01-23 11:00:47', '2023-01-23 11:01:53'),
(19, 11, 4, 8, 0.00, 0.00, 97.00, 1.00, 97.00, 96.00, 0.00, 1.00, '0', '0', 1, 1, 1, '2023-01-23 11:00:50', '2023-01-23 11:02:47'),
(20, 12, 5, 1, 0.00, 0.00, 179.00, 1.00, 179.00, 178.00, 0.00, 2.00, '0', '0', 1, 1, 1, '2023-01-24 09:51:25', '2023-01-24 09:52:41'),
(21, 12, 5, 2, 0.00, 0.00, 179.00, 1.00, 179.00, 178.00, 0.00, 2.00, '0', '0', 1, 1, 1, '2023-01-24 09:51:31', '2023-01-24 13:40:30'),
(22, 12, 5, 3, 0.00, 0.00, 180.00, 1.00, 180.00, 179.00, 0.00, 1.00, '0', '0', 1, 1, 1, '2023-01-24 09:51:35', '2023-01-24 10:09:37'),
(23, 13, 4, 9, 0.00, 0.00, 289.00, 1.00, 289.00, 288.00, 0.00, 11.00, '0', '0', 1, 1, 1, '2023-01-28 08:22:08', '2023-01-28 08:23:05'),
(24, 13, 4, 10, 0.00, 0.00, 289.00, 1.00, 289.00, 288.00, 0.00, 11.00, '0', '0', 1, 1, 1, '2023-01-28 08:22:13', '2023-01-28 08:27:15');

-- --------------------------------------------------------

--
-- Table structure for table `cuttings`
--

CREATE TABLE `cuttings` (
  `id` bigint(20) UNSIGNED NOT NULL,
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
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cuttings`
--

INSERT INTO `cuttings` (`id`, `id_production`, `id_label`, `id_share_line`, `no_bagian`, `no_urut`, `produk_bahan_baku`, `berat_bruto_cutting`, `berat_keranjang_cutting`, `berat_netto_cutting`, `susut_cutting`, `total_reproses`, `status_sorting`, `finish_tracing`, `reject_tracing`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 3, 2, 6, 1, 3, 'Nutmeg Bwp', 17.00, 1.00, 16.00, 3.00, 0, 1, NULL, NULL, 99, 1, 1, '2023-01-20 16:20:37', '2023-01-20 16:21:12'),
(2, 3, 2, 6, 1, 3, 'Debu Ayakan Nutmeg Bwp', 0.50, 0.00, 0.50, 0.50, 0, 0, NULL, NULL, 5, 1, 1, '2023-01-20 16:20:43', '2023-01-20 16:21:00'),
(3, 3, 2, 6, 1, 3, 'Jamur Nutmeg Bwp', 3.00, 1.00, 2.00, 1.00, 0, 0, NULL, NULL, 9, 1, 1, '2023-01-20 16:20:43', '2023-01-20 16:33:20'),
(4, 3, 2, 6, 1, 3, 'Nutmeg Broken', 17.00, 1.00, 16.00, 3.00, 0, 1, 'Nutmeg Bwp', '0', 3, 1, 1, '2023-01-20 16:21:12', '2023-01-20 16:33:44'),
(5, 3, 2, 7, 2, 3, 'Nutmeg Bwp', 18.00, 1.00, 17.00, 4.00, 0, 1, NULL, NULL, 99, 1, 1, '2023-01-20 16:24:18', '2023-01-20 16:24:46'),
(6, 3, 2, 7, 2, 3, 'Debu Ayakan Nutmeg Bwp', 0.50, 0.00, 0.50, 0.50, 0, 0, NULL, NULL, 5, 1, 1, '2023-01-20 16:24:31', '2023-01-20 16:24:38'),
(7, 3, 2, 7, 2, 3, 'Jamur Nutmeg Bwp', 4.00, 1.00, 3.00, 1.00, 0, 0, NULL, NULL, 9, 1, 1, '2023-01-20 16:24:31', '2023-01-20 16:33:29'),
(8, 3, 2, 7, 2, 3, 'Nutmeg Broken', 18.00, 1.00, 17.00, 4.00, 0, 1, 'Nutmeg Bwp', '0', 3, 1, 1, '2023-01-20 16:24:46', '2023-01-20 16:34:33'),
(9, 12, 5, 21, 1, 3, 'Nutmeg Bwp', 11.00, 0.50, 10.50, 11.00, 0, 1, NULL, NULL, 99, 1, 1, '2023-01-24 09:54:33', '2023-01-24 09:55:10'),
(10, 12, 5, 21, 1, 3, 'Debu Ayakan Nutmeg Bwp', 2.00, 0.00, 2.00, 2.00, 0, 0, NULL, NULL, 5, 1, 1, '2023-01-24 09:54:40', '2023-01-24 09:54:54'),
(11, 12, 5, 21, 1, 3, 'Jamur Nutmeg Bwp', 9.00, 0.50, 8.50, 2.50, 0, 0, NULL, NULL, 9, 1, 1, '2023-01-24 09:54:40', '2023-01-24 09:55:21'),
(12, 12, 5, 21, 1, 3, 'Nutmeg Broken', 11.00, 0.50, 10.50, 11.00, 0, 1, 'Nutmeg Bwp', '0', 3, 1, 1, '2023-01-24 09:55:10', '2023-01-24 09:56:03'),
(13, 12, 5, 22, 2, 3, 'Nutmeg Bwp', 28.00, 1.00, 27.00, 8.00, 0, 1, NULL, NULL, 99, 1, 1, '2023-01-24 09:59:48', '2023-01-24 10:00:09'),
(14, 12, 5, 22, 2, 3, 'Debu Ayakan Nutmeg Bwp', 2.00, 0.00, 2.00, 2.00, 0, 0, NULL, NULL, 5, 1, 1, '2023-01-24 09:59:54', '2023-01-24 10:00:02'),
(15, 12, 5, 22, 2, 3, 'Jamur Nutmeg Bwp', 6.00, 1.00, 5.00, 3.00, 0, 0, NULL, NULL, 9, 1, 1, '2023-01-24 09:59:54', '2023-01-24 10:01:25'),
(16, 12, 5, 22, 2, 3, 'Nutmeg Broken', 28.00, 1.00, 27.00, 8.00, 0, 1, 'Nutmeg Bwp', '0', 3, 1, 1, '2023-01-24 10:00:09', '2023-01-24 11:34:02'),
(17, 12, 5, 23, 3, 3, 'Nutmeg Bwp', 28.00, 1.00, 27.00, 5.00, 0, 1, NULL, NULL, 99, 1, 1, '2023-01-24 10:10:54', '2023-01-24 10:12:24'),
(18, 12, 5, 23, 3, 3, 'Debu Ayakan Nutmeg Bwp', 1.00, 0.00, 1.00, 1.00, 0, 0, NULL, NULL, 5, 1, 1, '2023-01-24 10:11:05', '2023-01-24 10:11:11'),
(19, 12, 5, 23, 3, 3, 'Jamur Nutmeg Bwp', 3.00, 1.00, 2.00, 3.00, 0, 0, NULL, NULL, 9, 1, 1, '2023-01-24 10:11:05', '2023-01-24 10:11:21'),
(20, 12, 5, 23, 3, 3, 'Nutmeg Broken', 28.00, 1.00, 27.00, 5.00, 0, 1, 'Nutmeg Bwp', '0', 3, 1, 1, '2023-01-24 10:12:24', '2023-01-24 10:12:39');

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
  `status` int(11) NOT NULL,
  `created_by` bigint(20) NOT NULL,
  `updated_by` bigint(20) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `histories`
--

INSERT INTO `histories` (`id`, `name_history`, `content_history`, `alert_history`, `action_history`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Register', 'Pendaftaran Akun berhasil', 'success', 'user-add', 1, 1, 1, '2023-01-14 17:36:49', '2023-01-14 17:36:49'),
(2, 'Confirm User', 'Akun Anda Terkonfirmasi', 'success', 'user-add', 1, 1, 1, '2023-01-14 17:36:49', '2023-01-14 17:36:49'),
(3, 'Register', 'Pendaftaran Akun berhasil', 'success', 'user-add', 1, 2, 2, '2023-01-14 17:36:49', '2023-01-14 17:36:49'),
(4, 'Confirm User', 'Akun Anda Terkonfirmasi', 'success', 'user-add', 1, 2, 2, '2023-01-14 17:36:49', '2023-01-14 17:36:49'),
(5, 'Register', 'Pendaftaran Akun berhasil', 'success', 'user-add', 1, 3, 3, '2023-01-14 17:36:49', '2023-01-14 17:36:49'),
(6, 'Confirm User', 'Akun Anda Terkonfirmasi', 'success', 'user-add', 1, 3, 3, '2023-01-14 17:36:49', '2023-01-14 17:36:49'),
(7, 'Register', 'Pendaftaran Akun berhasil', 'success', 'user-add', 1, 4, 4, '2023-01-14 17:36:49', '2023-01-14 17:36:49'),
(8, 'Unconfirm User', 'Akun Anda belum diverifikasi', 'danger', 'user-remove', 1, 4, 4, '2023-01-14 17:36:49', '2023-01-14 17:36:49'),
(9, 'Register', 'Pendaftaran Akun berhasil', 'success', 'user-add', 1, 5, 5, '2023-01-14 17:36:49', '2023-01-14 17:36:49'),
(10, 'Confirm User', 'Akun Anda Terkonfirmasi', 'success', 'user-add', 1, 5, 5, '2023-01-14 17:36:49', '2023-01-14 17:36:49'),
(11, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-15 10:48:55', '2023-01-15 10:48:55'),
(12, 'Add Raw Materials', 'Tambah Bahan Baku: NMSA - Nutmeg In Shell A', 'success', 'plus', 1, 1, 1, '2023-01-15 10:59:40', '2023-01-15 10:59:40'),
(13, 'Add Supplier', 'Tambah Supplier: ELM - Elmassalafi', 'success', 'plus', 1, 1, 1, '2023-01-15 11:01:46', '2023-01-15 11:01:46'),
(14, 'Add Lines', 'Tambah Line A', 'success', 'plus', 1, 1, 1, '2023-01-15 11:01:50', '2023-01-15 11:01:50'),
(15, 'Add Lines', 'Tambah Line B', 'success', 'plus', 1, 1, 1, '2023-01-15 11:01:52', '2023-01-15 11:01:52'),
(16, 'Add Shift', 'Tambah Shift 1, dengan Jam Kerja: 07:00 - 15:00', 'success', 'plus', 1, 1, 1, '2023-01-15 11:02:08', '2023-01-15 11:02:08'),
(17, 'Add Shift', 'Tambah Shift 2, dengan Jam Kerja: 15:00 - 23:00', 'success', 'plus', 1, 1, 1, '2023-01-15 11:02:16', '2023-01-15 11:02:16'),
(18, 'Add Pallet Production', 'Tambah Pallet pada P/1', 'success', 'plus', 1, 1, 1, '2023-01-15 11:02:21', '2023-01-15 11:02:21'),
(19, 'Add Pallet Production', 'Tambah Pallet pada P/2', 'success', 'plus', 1, 1, 1, '2023-01-15 11:02:22', '2023-01-15 11:02:22'),
(20, 'Add Sack Weight', 'Tambah Berat Sak - 1 Kg', 'success', 'plus', 1, 1, 1, '2023-01-15 11:02:29', '2023-01-15 11:02:29'),
(21, 'Add Label', 'Tambah Label Berhasil - X.NMSA.ELM.9999', 'success', 'plus', 1, 1, 1, '2023-01-15 11:02:47', '2023-01-15 11:02:47'),
(22, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.ELM.9999/1', 'success', 'plus', 1, 1, 1, '2023-01-15 11:02:52', '2023-01-15 11:02:52'),
(23, 'Update Detail Label', 'Update Detail Label - X.NMSA.ELM.9999/1', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:02:57', '2023-01-15 11:02:57'),
(24, 'Print Detail Label', 'Print Detail Label - X.NMSA.ELM.9999/1', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 11:02:57', '2023-01-15 11:02:57'),
(25, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.ELM.9999/2', 'success', 'plus', 1, 1, 1, '2023-01-15 11:02:58', '2023-01-15 11:02:58'),
(26, 'Update Detail Label', 'Update Detail Label - X.NMSA.ELM.9999/2', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:03:03', '2023-01-15 11:03:03'),
(27, 'Print Detail Label', 'Print Detail Label - X.NMSA.ELM.9999/2', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 11:03:04', '2023-01-15 11:03:04'),
(28, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.ELM.9999/3', 'success', 'plus', 1, 1, 1, '2023-01-15 11:03:05', '2023-01-15 11:03:05'),
(29, 'Update Detail Label', 'Update Detail Label - X.NMSA.ELM.9999/3', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:03:09', '2023-01-15 11:03:09'),
(30, 'Print Detail Label', 'Print Detail Label - X.NMSA.ELM.9999/3', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 11:03:09', '2023-01-15 11:03:09'),
(31, 'Add Transfer Production', 'Tambah Transfer Produksi. X.NMSA.ELM.9999 - 2023-01-15', 'success', 'plus', 1, 1, 1, '2023-01-15 11:03:19', '2023-01-15 11:03:19'),
(32, 'Add Transfer Production', 'Tambah Transfer Produksi - X.NMSA.ELM.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-15 11:03:29', '2023-01-15 11:03:29'),
(33, 'Update Label Detail', 'Update Label Detail - X.NMSA.ELM.9999 - 1', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:03:29', '2023-01-15 11:03:29'),
(34, 'Add Transfer Production', 'Tambah Transfer Produksi - X.NMSA.ELM.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-15 11:03:32', '2023-01-15 11:03:32'),
(35, 'Update Label Detail', 'Update Label Detail - X.NMSA.ELM.9999 - 2', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:03:32', '2023-01-15 11:03:32'),
(36, 'Update Transfer Production', 'Update Transfer Produksi - X.NMSA.ELM.9999 - 1', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:03:38', '2023-01-15 11:03:38'),
(37, 'Save Cracking', 'Simpan Cracking - X.NMSA.ELM.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-15 11:03:38', '2023-01-15 11:03:38'),
(38, 'Update Transfer Production', 'Update Transfer Produksi - X.NMSA.ELM.9999 - 2', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:03:41', '2023-01-15 11:03:41'),
(39, 'Save Cracking', 'Simpan Cracking - X.NMSA.ELM.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-15 11:03:41', '2023-01-15 11:03:41'),
(40, 'Update Cracking Without Save', 'Update Tanpa Cracking - X.NMSA.ELM.9999', 'danger', 'trash', 1, 1, 1, '2023-01-15 11:03:42', '2023-01-15 11:03:42'),
(41, 'Add Share Line', 'Tambah Share Line - X.NMSA.ELM.9999', 'success', 'plus', 1, 1, 1, '2023-01-14 00:00:00', '2023-01-14 00:00:00'),
(42, 'Add Share Line', 'Tambah Share Line - X.NMSA.ELM.9999', 'success', 'plus', 1, 1, 1, '2023-01-14 00:00:00', '2023-01-14 00:00:00'),
(43, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ELM.9999 - 1 - Nutmeg Abcd', 'success', 'plus', 1, 1, 1, '2023-01-15 11:04:11', '2023-01-15 11:04:11'),
(44, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ELM.9999 - 1 - Nutmeg Ss', 'success', 'plus', 1, 1, 1, '2023-01-15 11:04:11', '2023-01-15 11:04:11'),
(45, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ELM.9999 - 1 - Shell Of Nutmeg', 'success', 'plus', 1, 1, 1, '2023-01-15 11:04:11', '2023-01-15 11:04:11'),
(46, 'Update Cracking', 'Update Cracking - X.NMSA.ELM.9999 - 1', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:04:11', '2023-01-15 11:04:11'),
(47, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.ELM.9999 - 1 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-15 11:04:17', '2023-01-15 11:04:17'),
(48, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.ELM.9999 - 1 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-15 11:04:17', '2023-01-15 11:04:17'),
(49, 'Update Cracking', 'Update Cracking - X.NMSA.ELM.9999 - 1', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:04:17', '2023-01-15 11:04:17'),
(50, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ELM.9999 - 1 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:04:34', '2023-01-15 11:04:34'),
(51, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ELM.9999 - 1 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:04:37', '2023-01-15 11:04:37'),
(52, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ELM.9999 - 1 - Shell Of Nutmeg', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:05:04', '2023-01-15 11:05:04'),
(53, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.ELM.9999 - 1 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:05:09', '2023-01-15 11:05:09'),
(54, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.ELM.9999 - 1 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:05:10', '2023-01-15 11:05:10'),
(55, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.ELM.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-15 11:05:23', '2023-01-15 11:05:23'),
(56, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.ELM.9999/140123/Ai.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 11:05:23', '2023-01-15 11:05:23'),
(57, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.ELM.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-15 11:05:27', '2023-01-15 11:05:27'),
(58, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.ELM.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-15 11:05:27', '2023-01-15 11:05:27'),
(59, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.ELM.9999 - 3', 'success', 'plus', 1, 1, 1, '2023-01-15 11:05:30', '2023-01-15 11:05:30'),
(60, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.ELM.9999 - 3', 'success', 'plus', 1, 1, 1, '2023-01-15 11:05:30', '2023-01-15 11:05:30'),
(61, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.ELM.9999 - 4', 'success', 'plus', 1, 1, 1, '2023-01-15 11:05:36', '2023-01-15 11:05:36'),
(62, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.ELM.9999 - 4', 'success', 'plus', 1, 1, 1, '2023-01-15 11:05:36', '2023-01-15 11:05:36'),
(63, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.ELM.9999 - 5', 'success', 'plus', 1, 1, 1, '2023-01-15 11:05:40', '2023-01-15 11:05:40'),
(64, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.ELM.9999 - 5', 'success', 'plus', 1, 1, 1, '2023-01-15 11:05:40', '2023-01-15 11:05:40'),
(65, 'Update Sorting', 'Update Sortir - X.NMSA.ELM.9999 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:05:51', '2023-01-15 11:05:51'),
(66, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ELM.9999 - Nutmeg Ss', 'danger', 'trash', 1, 1, 1, '2023-01-15 11:05:51', '2023-01-15 11:05:51'),
(67, 'Update Sorting', 'Update Sortir - X.NMSA.ELM.9999 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:06:15', '2023-01-15 11:06:15'),
(68, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ELM.9999 - Nutmeg Abcd', 'danger', 'trash', 1, 1, 1, '2023-01-15 11:06:15', '2023-01-15 11:06:15'),
(69, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.ELM.9999 - 6', 'success', 'plus', 1, 1, 1, '2023-01-15 11:06:24', '2023-01-15 11:06:24'),
(70, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.ELM.9999 - 6', 'success', 'plus', 1, 1, 1, '2023-01-15 11:06:24', '2023-01-15 11:06:24'),
(71, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.ELM.9999 - 7', 'success', 'plus', 1, 1, 1, '2023-01-15 11:06:28', '2023-01-15 11:06:28'),
(72, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.ELM.9999 - 7', 'success', 'plus', 1, 1, 1, '2023-01-15 11:06:28', '2023-01-15 11:06:28'),
(73, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.ELM.9999/140123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:06:49', '2023-01-15 11:06:49'),
(74, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.ELM.9999/140123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:06:49', '2023-01-15 11:06:49'),
(75, 'Update Not Ultraviolet', 'Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.ELM.9999/140123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:07:03', '2023-01-15 11:07:03'),
(76, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ELM.9999 - 2 - Nutmeg Abcd', 'success', 'plus', 1, 1, 1, '2023-01-15 11:07:17', '2023-01-15 11:07:17'),
(77, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ELM.9999 - 2 - Nutmeg Ss', 'success', 'plus', 1, 1, 1, '2023-01-15 11:07:17', '2023-01-15 11:07:17'),
(78, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ELM.9999 - 2 - Shell Of Nutmeg', 'success', 'plus', 1, 1, 1, '2023-01-15 11:07:17', '2023-01-15 11:07:17'),
(79, 'Update Cracking', 'Update Cracking - X.NMSA.ELM.9999 - 2', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:07:17', '2023-01-15 11:07:17'),
(80, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.ELM.9999 - 2 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-15 11:07:26', '2023-01-15 11:07:26'),
(81, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.ELM.9999 - 2 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-15 11:07:26', '2023-01-15 11:07:26'),
(82, 'Update Cracking', 'Update Cracking - X.NMSA.ELM.9999 - 2', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:07:26', '2023-01-15 11:07:26'),
(83, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ELM.9999 - 2 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:07:32', '2023-01-15 11:07:32'),
(84, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ELM.9999 - 2 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:07:35', '2023-01-15 11:07:35'),
(85, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ELM.9999 - 2 - Shell Of Nutmeg', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:07:54', '2023-01-15 11:07:54'),
(86, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.ELM.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-15 11:08:03', '2023-01-15 11:08:03'),
(87, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.ELM.9999/140123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 11:08:03', '2023-01-15 11:08:03'),
(88, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.ELM.9999 - 3', 'success', 'plus', 1, 1, 1, '2023-01-15 11:08:08', '2023-01-15 11:08:08'),
(89, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.ELM.9999 - 3', 'success', 'plus', 1, 1, 1, '2023-01-15 11:08:08', '2023-01-15 11:08:08'),
(90, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.ELM.9999 - 4', 'success', 'plus', 1, 1, 1, '2023-01-15 11:08:11', '2023-01-15 11:08:11'),
(91, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.ELM.9999 - 4', 'success', 'plus', 1, 1, 1, '2023-01-15 11:08:11', '2023-01-15 11:08:11'),
(92, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.ELM.9999/140123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:08:23', '2023-01-15 11:08:23'),
(93, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.ELM.9999/140123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:08:23', '2023-01-15 11:08:23'),
(94, 'Update Not Ultraviolet', 'Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.ELM.9999/140123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:08:34', '2023-01-15 11:08:34'),
(95, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Abcd dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-14 00:00:00', '2023-01-14 00:00:00'),
(96, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Abcd, Label Y.NMAB.ELM.9999/140123/GBi.1, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-14 00:00:00', '2023-01-14 00:00:00'),
(97, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Ss dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-14 00:00:00', '2023-01-14 00:00:00'),
(98, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Ss, Label Y.NMSS.ELM.9999/140123/GBi.1, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-14 00:00:00', '2023-01-14 00:00:00'),
(99, 'Add Remaining of UV', 'Tambah Sisa Hasil Shell Of Nutmeg dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-14 00:00:00', '2023-01-14 00:00:00'),
(100, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Shell Of Nutmeg, Label Y.NMSHL.ELM.9999/140123/GBi.1, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-14 00:00:00', '2023-01-14 00:00:00'),
(101, 'Delete Detail Label', 'Hapus Detail Label - X.NMSA.ELM.9999/3', 'danger', 'trash', 1, 1, 1, '2023-01-15 11:10:02', '2023-01-15 11:10:02'),
(102, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.ELM.9999/3', 'success', 'plus', 1, 1, 1, '2023-01-15 11:10:03', '2023-01-15 11:10:03'),
(103, 'Update Detail Label', 'Update Detail Label - X.NMSA.ELM.9999/3', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:10:12', '2023-01-15 11:10:12'),
(104, 'Print Detail Label', 'Print Detail Label - X.NMSA.ELM.9999/3', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 11:10:12', '2023-01-15 11:10:12'),
(105, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.ELM.9999/4', 'success', 'plus', 1, 1, 1, '2023-01-15 11:10:14', '2023-01-15 11:10:14'),
(106, 'Update Detail Label', 'Update Detail Label - X.NMSA.ELM.9999/4', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:10:17', '2023-01-15 11:10:17'),
(107, 'Print Detail Label', 'Print Detail Label - X.NMSA.ELM.9999/4', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 11:10:17', '2023-01-15 11:10:17'),
(108, 'Add Transfer Production', 'Tambah Transfer Produksi. X.NMSA.ELM.9999 - 2023-01-15', 'success', 'plus', 1, 1, 1, '2023-01-15 11:10:24', '2023-01-15 11:10:24'),
(109, 'Add Transfer Production', 'Tambah Transfer Produksi - X.NMSA.ELM.9999 - 3', 'success', 'plus', 1, 1, 1, '2023-01-15 11:10:34', '2023-01-15 11:10:34'),
(110, 'Update Label Detail', 'Update Label Detail - X.NMSA.ELM.9999 - 3', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:10:34', '2023-01-15 11:10:34'),
(111, 'Add Transfer Production', 'Tambah Transfer Produksi - X.NMSA.ELM.9999 - 4', 'success', 'plus', 1, 1, 1, '2023-01-15 11:10:38', '2023-01-15 11:10:38'),
(112, 'Update Label Detail', 'Update Label Detail - X.NMSA.ELM.9999 - 4', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:10:38', '2023-01-15 11:10:38'),
(113, 'Update Transfer Production', 'Update Transfer Produksi - X.NMSA.ELM.9999 - 3', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:10:47', '2023-01-15 11:10:47'),
(114, 'Save Cracking', 'Simpan Cracking - X.NMSA.ELM.9999 - 3', 'success', 'plus', 1, 1, 1, '2023-01-15 11:10:47', '2023-01-15 11:10:47'),
(115, 'Update Transfer Production', 'Update Transfer Produksi - X.NMSA.ELM.9999 - 4', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:10:51', '2023-01-15 11:10:51'),
(116, 'Save Cracking', 'Simpan Cracking - X.NMSA.ELM.9999 - 4', 'success', 'plus', 1, 1, 1, '2023-01-15 11:10:51', '2023-01-15 11:10:51'),
(117, 'Update Cracking Without Save', 'Update Tanpa Cracking - X.NMSA.ELM.9999', 'danger', 'trash', 1, 1, 1, '2023-01-15 11:10:52', '2023-01-15 11:10:52'),
(118, 'Add Share Line', 'Tambah Share Line - X.NMSA.ELM.9999', 'success', 'plus', 1, 1, 1, '2023-01-14 00:00:00', '2023-01-14 00:00:00'),
(119, 'Add Share Line', 'Tambah Share Line - X.NMSA.ELM.9999', 'success', 'plus', 1, 1, 1, '2023-01-14 00:00:00', '2023-01-14 00:00:00'),
(120, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ELM.9999 - 3 - Nutmeg Abcd', 'success', 'plus', 1, 1, 1, '2023-01-15 11:11:17', '2023-01-15 11:11:17'),
(121, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ELM.9999 - 3 - Nutmeg Ss', 'success', 'plus', 1, 1, 1, '2023-01-15 11:11:17', '2023-01-15 11:11:17'),
(122, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ELM.9999 - 3 - Shell Of Nutmeg', 'success', 'plus', 1, 1, 1, '2023-01-15 11:11:17', '2023-01-15 11:11:17'),
(123, 'Update Cracking', 'Update Cracking - X.NMSA.ELM.9999 - 3', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:11:17', '2023-01-15 11:11:17'),
(124, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.ELM.9999 - 3 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-15 11:11:24', '2023-01-15 11:11:24'),
(125, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.ELM.9999 - 3 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-15 11:11:24', '2023-01-15 11:11:24'),
(126, 'Update Cracking', 'Update Cracking - X.NMSA.ELM.9999 - 3', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:11:24', '2023-01-15 11:11:24'),
(127, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ELM.9999 - 3 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:11:30', '2023-01-15 11:11:30'),
(128, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ELM.9999 - 3 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:11:32', '2023-01-15 11:11:32'),
(129, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ELM.9999 - 3 - Shell Of Nutmeg', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:11:39', '2023-01-15 11:11:39'),
(130, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.ELM.9999 - 3 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:15:10', '2023-01-15 11:15:10'),
(131, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.ELM.9999 - 3 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:15:12', '2023-01-15 11:15:12'),
(132, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.ELM.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-15 11:15:17', '2023-01-15 11:15:17'),
(133, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.ELM.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-15 11:15:17', '2023-01-15 11:15:17'),
(134, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.ELM.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-15 11:15:20', '2023-01-15 11:15:20'),
(135, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.ELM.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-15 11:15:20', '2023-01-15 11:15:20'),
(136, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.ELM.9999 - 3', 'success', 'plus', 1, 1, 1, '2023-01-15 11:15:22', '2023-01-15 11:15:22'),
(137, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.ELM.9999/140123/Ai.2', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 11:15:22', '2023-01-15 11:15:22'),
(138, 'Update Not Ultraviolet', 'Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.ELM.9999/140123/Ai.2', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:15:31', '2023-01-15 11:15:31'),
(139, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.ELM.9999/140123/Ai.2', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:15:45', '2023-01-15 11:15:45'),
(140, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.ELM.9999/140123/Ai.2', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:15:45', '2023-01-15 11:15:45'),
(141, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Abcd dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-15 11:16:10', '2023-01-15 11:16:10'),
(142, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Abcd, Label Y.NMAB.ELM.9999/140123/GBi.1, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 11:16:10', '2023-01-15 11:16:10'),
(143, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Ss dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-15 11:24:06', '2023-01-15 11:24:06'),
(144, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Ss, Label Y.NMSS.ELM.9999/140123/GBi.1, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 11:24:06', '2023-01-15 11:24:06'),
(145, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-15 11:26:32', '2023-01-15 11:26:32'),
(146, 'Add Remaining of UV', 'Tambah Sisa Hasil Shell Of Nutmeg dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-15 11:26:45', '2023-01-15 11:26:45'),
(147, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Shell Of Nutmeg, Label Y.NMSHL.ELM.9999/150123/GBi.1, 2 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 11:26:45', '2023-01-15 11:26:45'),
(148, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ELM.9999 - 4 - Nutmeg Abcd', 'success', 'plus', 1, 1, 1, '2023-01-15 11:29:10', '2023-01-15 11:29:10'),
(149, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ELM.9999 - 4 - Nutmeg Ss', 'success', 'plus', 1, 1, 1, '2023-01-15 11:29:10', '2023-01-15 11:29:10'),
(150, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ELM.9999 - 4 - Shell Of Nutmeg', 'success', 'plus', 1, 1, 1, '2023-01-15 11:29:10', '2023-01-15 11:29:10'),
(151, 'Update Cracking', 'Update Cracking - X.NMSA.ELM.9999 - 4', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:29:10', '2023-01-15 11:29:10'),
(152, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.ELM.9999 - 4 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-15 11:29:16', '2023-01-15 11:29:16'),
(153, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.ELM.9999 - 4 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-15 11:29:16', '2023-01-15 11:29:16'),
(154, 'Update Cracking', 'Update Cracking - X.NMSA.ELM.9999 - 4', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:29:16', '2023-01-15 11:29:16'),
(155, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ELM.9999 - 4 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:29:38', '2023-01-15 11:29:38'),
(156, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ELM.9999 - 4 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:29:40', '2023-01-15 11:29:40'),
(157, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ELM.9999 - 4 - Shell Of Nutmeg', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:29:43', '2023-01-15 11:29:43'),
(158, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.ELM.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-15 11:29:48', '2023-01-15 11:29:48'),
(159, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.ELM.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-15 11:29:48', '2023-01-15 11:29:48'),
(160, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.ELM.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-15 11:29:51', '2023-01-15 11:29:51'),
(161, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.ELM.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-15 11:29:51', '2023-01-15 11:29:51'),
(162, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.ELM.9999 - 3', 'success', 'plus', 1, 1, 1, '2023-01-15 11:29:54', '2023-01-15 11:29:54'),
(163, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.ELM.9999/140123/Bi.2', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 11:29:54', '2023-01-15 11:29:54'),
(164, 'Update Not Ultraviolet', 'Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.ELM.9999/140123/Bi.2', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:30:02', '2023-01-15 11:30:02'),
(165, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.ELM.9999/140123/Bi.2', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:30:14', '2023-01-15 11:30:14'),
(166, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.ELM.9999/140123/Bi.2', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:30:14', '2023-01-15 11:30:14'),
(167, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Abcd dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-15 11:30:29', '2023-01-15 11:30:29'),
(168, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Abcd, Label Y.NMAB.ELM.9999/140123/GBi.1, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 11:30:29', '2023-01-15 11:30:29'),
(169, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Abcd, Label Y.NMAB.ELM.9999/140123/GBi.1, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 11:31:34', '2023-01-15 11:31:34'),
(170, 'Print Finish Ultraviolet', 'Print Finish Ultraviolet - By Product Nutmeg Abcd, Label Y.NMAB.ELM.9999/140123/Bi.2, 2 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 11:36:54', '2023-01-15 11:36:54'),
(171, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Ss dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-15 11:49:56', '2023-01-15 11:49:56'),
(172, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Ss, Label Y.NMSS.ELM.9999/140123/GBi.1, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 11:49:56', '2023-01-15 11:49:56'),
(173, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Ss, Label Y.NMSS.ELM.9999/150123/140123GBi.1, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 11:51:08', '2023-01-15 11:51:08'),
(174, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Ss, Label Y.NMSS.ELM.9999/150123/140123GBi.1, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 11:51:26', '2023-01-15 11:51:26'),
(175, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-15 11:54:12', '2023-01-15 11:54:12'),
(176, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-15 11:54:17', '2023-01-15 11:54:17'),
(177, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-15 11:54:19', '2023-01-15 11:54:19'),
(178, 'Update Sorting', 'Update Sortir - X.NMSA.ELM.9999 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:55:05', '2023-01-15 11:55:05'),
(179, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ELM.9999 - Nutmeg Ss', 'danger', 'trash', 1, 1, 1, '2023-01-15 11:55:05', '2023-01-15 11:55:05'),
(180, 'Update Sorting', 'Update Sortir - X.NMSA.ELM.9999 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:55:06', '2023-01-15 11:55:06'),
(181, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ELM.9999 - Nutmeg Abcd', 'danger', 'trash', 1, 1, 1, '2023-01-15 11:55:06', '2023-01-15 11:55:06'),
(182, 'Update Sorting', 'Update Sortir - X.NMSA.ELM.9999 - Shell Of Nutmeg', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:55:10', '2023-01-15 11:55:10'),
(183, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ELM.9999 - Shell Of Nutmeg', 'danger', 'trash', 1, 1, 1, '2023-01-15 11:55:10', '2023-01-15 11:55:10'),
(184, 'Update Sorting', 'Update Sortir - X.NMSA.ELM.9999 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:55:18', '2023-01-15 11:55:18'),
(185, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ELM.9999 - Nutmeg Ss', 'danger', 'trash', 1, 1, 1, '2023-01-15 11:55:18', '2023-01-15 11:55:18'),
(186, 'Update Sorting', 'Update Sortir - X.NMSA.ELM.9999 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:55:19', '2023-01-15 11:55:19'),
(187, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ELM.9999 - Nutmeg Abcd', 'danger', 'trash', 1, 1, 1, '2023-01-15 11:55:19', '2023-01-15 11:55:19'),
(188, 'Update Sorting', 'Update Sortir - X.NMSA.ELM.9999 - Shell Of Nutmeg', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:55:23', '2023-01-15 11:55:23'),
(189, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ELM.9999 - Shell Of Nutmeg', 'danger', 'trash', 1, 1, 1, '2023-01-15 11:55:23', '2023-01-15 11:55:23'),
(190, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Abcd dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-14 00:00:00', '2023-01-14 00:00:00'),
(191, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Abcd, Label Y.NMAB.ELM.9999/140123/GBi.1, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-14 00:00:00', '2023-01-14 00:00:00'),
(192, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Ss dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-14 00:00:00', '2023-01-14 00:00:00'),
(193, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Ss, Label Y.NMSS.ELM.9999/140123/GBi.1, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-14 00:00:00', '2023-01-14 00:00:00'),
(194, 'Add Remaining of UV', 'Tambah Sisa Hasil Shell Of Nutmeg dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-14 00:00:00', '2023-01-14 00:00:00'),
(195, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Shell Of Nutmeg, Label Y.NMSHL.ELM.9999/140123/GBi.1, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-14 00:00:00', '2023-01-14 00:00:00'),
(196, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.ELM.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-15 11:56:31', '2023-01-15 11:56:31'),
(197, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.ELM.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-15 11:56:31', '2023-01-15 11:56:31'),
(198, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.ELM.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-15 11:56:34', '2023-01-15 11:56:34'),
(199, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.ELM.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-15 11:56:34', '2023-01-15 11:56:34'),
(200, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.ELM.9999 - 3', 'success', 'plus', 1, 1, 1, '2023-01-15 11:56:37', '2023-01-15 11:56:37'),
(201, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.ELM.9999/140123/Ai.2', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 11:56:37', '2023-01-15 11:56:37'),
(202, 'Update Not Ultraviolet', 'Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.ELM.9999/140123/Ai.2', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:56:43', '2023-01-15 11:56:43'),
(203, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.ELM.9999/140123/Ai.2', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:56:57', '2023-01-15 11:56:57'),
(204, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.ELM.9999/140123/Ai.2', 'warning', 'edit', 1, 1, 1, '2023-01-15 11:56:57', '2023-01-15 11:56:57'),
(205, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Abcd dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-15 11:57:12', '2023-01-15 11:57:12'),
(206, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Abcd, Label Y.NMAB.ELM.9999/140123/GBi.1, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 11:57:12', '2023-01-15 11:57:12'),
(207, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Abcd, Label Y.NMAB.ELM.9999/150123/GBi.1, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 11:57:25', '2023-01-15 11:57:25'),
(208, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Abcd, Label Y.NMAB.ELM.9999/140123/GBi.1, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 11:59:09', '2023-01-15 11:59:09'),
(209, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Abcd, Label Y.NMAB.ELM.9999/150123/GBi.1, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 11:59:14', '2023-01-15 11:59:14'),
(210, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Ss dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-15 12:10:16', '2023-01-15 12:10:16'),
(211, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Ss, Label Y.NMSS.ELM.9999/140123/GBi.1, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 12:10:16', '2023-01-15 12:10:16'),
(212, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Ss, Label Y.NMSS.ELM.9999/150123/GBi.1, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-15 12:10:20', '2023-01-15 12:10:20'),
(213, 'Save Sample', 'Simpan Sample Berhasil - 1 - 2023-01-15', 'success', 'plus', 1, 1, 1, '2023-01-15 12:10:38', '2023-01-15 12:10:38'),
(214, 'Save Sample', 'Simpan Sample Berhasil - 1 - 1970-01-01', 'success', 'plus', 1, 1, 1, '2023-01-15 12:11:21', '2023-01-15 12:11:21'),
(215, 'Save Sample', 'Simpan Sample Berhasil - 2 - 1970-01-01', 'success', 'plus', 1, 1, 1, '2023-01-15 12:11:35', '2023-01-15 12:11:35'),
(216, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-15 12:11:49', '2023-01-15 12:11:49'),
(217, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-15 12:11:51', '2023-01-15 12:11:51'),
(218, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-15 12:11:53', '2023-01-15 12:11:53'),
(219, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-15 12:11:56', '2023-01-15 12:11:56'),
(220, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSHL.ELM.9999/140123/Ai.2/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-15 12:11:58', '2023-01-15 12:11:58'),
(221, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - Shift 1 - P/1', 'success', 'plus', 1, 1, 1, '2023-01-15 12:12:08', '2023-01-15 12:12:08'),
(222, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/1', 'success', 'plus', 1, 1, 1, '2023-01-15 12:15:59', '2023-01-15 12:15:59'),
(223, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/2', 'success', 'plus', 1, 1, 1, '2023-01-15 12:16:05', '2023-01-15 12:16:05'),
(224, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/1', 'success', 'plus', 1, 1, 1, '2023-01-15 12:16:25', '2023-01-15 12:16:25'),
(225, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/2', 'success', 'plus', 1, 1, 1, '2023-01-15 12:16:32', '2023-01-15 12:16:32'),
(226, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-15 12:17:36', '2023-01-15 12:17:36'),
(227, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-15 12:17:40', '2023-01-15 12:17:40'),
(228, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-15 12:17:43', '2023-01-15 12:17:43'),
(229, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-15 12:17:47', '2023-01-15 12:17:47'),
(230, 'Save Rapid Test', 'Simpan Rapid Test Berhasil - Shift 1 - P/1', 'success', 'plus', 1, 1, 1, '2023-01-15 12:17:58', '2023-01-15 12:17:58'),
(231, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-15 16:05:40', '2023-01-15 16:05:40'),
(232, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-15 16:09:06', '2023-01-15 16:09:06'),
(233, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-16 07:21:17', '2023-01-16 07:21:17'),
(234, 'Save Rapid Test', 'Simpan Rapid Test Berhasil - 2023-01-16 - P/1', 'success', 'plus', 1, 1, 1, '2023-01-16 07:22:36', '2023-01-16 07:22:36'),
(235, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/1', 'success', 'plus', 1, 1, 1, '2023-01-16 07:23:06', '2023-01-16 07:23:06'),
(236, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/2', 'success', 'plus', 1, 1, 1, '2023-01-16 07:23:14', '2023-01-16 07:23:14'),
(237, 'Update Status Detail Rapid Test', 'Update Status Detail Rapid Test Berhasil - P/1', 'success', 'edit', 1, 1, 1, '2023-01-16 07:47:08', '2023-01-16 07:47:08'),
(238, 'Reset Status Detail Rapid Test', 'Reset Status Detail Rapid Test Berhasil - P/1', 'warning', 'edit', 1, 1, 1, '2023-01-16 07:47:13', '2023-01-16 07:47:13'),
(239, 'Update Status Detail Rapid Test', 'Update Status Detail Rapid Test Berhasil - P/1', 'success', 'edit', 1, 1, 1, '2023-01-16 07:47:16', '2023-01-16 07:47:16'),
(240, 'Reset Status Detail Rapid Test', 'Reset Status Detail Rapid Test Berhasil - P/1', 'warning', 'edit', 1, 1, 1, '2023-01-16 07:47:22', '2023-01-16 07:47:22'),
(241, 'Update Status Detail Rapid Test', 'Update Status Detail Rapid Test Berhasil - P/1', 'success', 'edit', 1, 1, 1, '2023-01-16 07:47:25', '2023-01-16 07:47:25'),
(242, 'Reset Status Detail Rapid Test', 'Reset Status Detail Rapid Test Berhasil - P/1', 'warning', 'edit', 1, 1, 1, '2023-01-16 07:52:21', '2023-01-16 07:52:21'),
(243, 'Update Status Detail Rapid Test', 'Update Status Detail Rapid Test Berhasil - P/1', 'success', 'edit', 1, 1, 1, '2023-01-16 07:52:24', '2023-01-16 07:52:24'),
(244, 'Reset Status Detail Rapid Test', 'Reset Status Detail Rapid Test Berhasil - P/1', 'warning', 'edit', 1, 1, 1, '2023-01-16 07:52:36', '2023-01-16 07:52:36'),
(245, 'Update Status Detail Rapid Test', 'Update Status Detail Rapid Test Berhasil - P/1', 'success', 'edit', 1, 1, 1, '2023-01-16 07:52:45', '2023-01-16 07:52:45'),
(246, 'Reset Status Detail Rapid Test', 'Reset Status Detail Rapid Test Berhasil - P/1', 'warning', 'edit', 1, 1, 1, '2023-01-16 07:52:47', '2023-01-16 07:52:47'),
(247, 'Update Status Detail Rapid Test', 'Update Status Detail Rapid Test Berhasil - P/1', 'success', 'edit', 1, 1, 1, '2023-01-16 07:52:48', '2023-01-16 07:52:48'),
(248, 'Reset Status Detail Rapid Test', 'Reset Status Detail Rapid Test Berhasil - P/1', 'warning', 'edit', 1, 1, 1, '2023-01-16 07:52:50', '2023-01-16 07:52:50'),
(249, 'Update Status Detail Rapid Test', 'Update Status Detail Rapid Test Berhasil - P/1', 'success', 'edit', 1, 1, 1, '2023-01-16 07:52:53', '2023-01-16 07:52:53'),
(250, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-16 07:53:12', '2023-01-16 07:53:12'),
(251, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-16 07:53:20', '2023-01-16 07:53:20'),
(252, 'Reset Detail Rapid Test', 'Reset Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-16 07:53:20', '2023-01-16 07:53:20'),
(253, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-16 07:53:24', '2023-01-16 07:53:24'),
(254, 'Pindah ke Sisa Hasil Detail Rapid Test', 'Pindah ke Sisa Hasil Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-16 07:53:25', '2023-01-16 07:53:25'),
(255, 'Reset Detail Rapid Test', 'Reset Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-16 07:53:43', '2023-01-16 07:53:43'),
(256, 'Reset Status Detail Rapid Test', 'Reset Status Detail Rapid Test Berhasil - P/1', 'warning', 'edit', 1, 1, 1, '2023-01-16 07:53:44', '2023-01-16 07:53:44'),
(257, 'Update Status Detail Rapid Test', 'Update Status Detail Rapid Test Berhasil - P/1', 'success', 'edit', 1, 1, 1, '2023-01-16 07:54:16', '2023-01-16 07:54:16'),
(258, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - Shift 1 - P/2', 'success', 'plus', 1, 1, 1, '2023-01-16 08:54:18', '2023-01-16 08:54:18'),
(259, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-16 08:55:02', '2023-01-16 08:55:02'),
(260, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-16 08:55:05', '2023-01-16 08:55:05'),
(261, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSHL.ELM.9999/140123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-16 08:55:15', '2023-01-16 08:55:15'),
(262, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/150123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-16 08:55:18', '2023-01-16 08:55:18'),
(263, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/150123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-16 08:55:21', '2023-01-16 08:55:21'),
(264, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/GBi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-16 08:55:29', '2023-01-16 08:55:29'),
(265, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-16 08:55:33', '2023-01-16 08:55:33'),
(266, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/150123/GBi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-16 08:56:15', '2023-01-16 08:56:15'),
(267, 'Logout', 'Logout berhasil', 'success', 'user-remove', 1, 1, 1, '2023-01-16 09:24:46', '2023-01-16 09:24:46'),
(268, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-16 11:01:28', '2023-01-16 11:01:28'),
(269, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.ELM.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-16 11:05:37', '2023-01-16 11:05:37'),
(270, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.ELM.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-16 11:05:37', '2023-01-16 11:05:37'),
(271, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-16 12:27:20', '2023-01-16 12:27:20'),
(272, 'Reset Status Detail Rapid Test', 'Reset Status Detail Rapid Test Berhasil - P/1', 'warning', 'edit', 1, 1, 1, '2023-01-16 12:34:02', '2023-01-16 12:34:02'),
(273, 'Update Status Detail Rapid Test', 'Update Status Detail Rapid Test Berhasil - P/1', 'success', 'edit', 1, 1, 1, '2023-01-16 12:34:06', '2023-01-16 12:34:06'),
(274, 'Reset Status Detail Rapid Test', 'Reset Status Detail Rapid Test Berhasil - P/1', 'warning', 'edit', 1, 1, 1, '2023-01-16 12:34:09', '2023-01-16 12:34:09'),
(275, 'Update Status Detail Rapid Test', 'Update Status Detail Rapid Test Berhasil - P/1', 'success', 'edit', 1, 1, 1, '2023-01-16 12:34:15', '2023-01-16 12:34:15'),
(276, 'Reset Status Detail Rapid Test', 'Reset Status Detail Rapid Test Berhasil - P/1', 'warning', 'edit', 1, 1, 1, '2023-01-16 12:34:30', '2023-01-16 12:34:30'),
(277, 'Update Status Detail Rapid Test', 'Update Status Detail Rapid Test Berhasil - P/1', 'success', 'edit', 1, 1, 1, '2023-01-16 12:34:36', '2023-01-16 12:34:36'),
(278, 'Reset Detail Metal Detector', 'Reset Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-16 13:33:59', '2023-01-16 13:33:59'),
(279, 'Reset Status Detail Rapid Test', 'Reset Status Detail Rapid Test Berhasil - P/1', 'warning', 'edit', 1, 1, 1, '2023-01-16 13:44:59', '2023-01-16 13:44:59'),
(280, 'Update Status Detail Rapid Test', 'Update Status Detail Rapid Test Berhasil - P/1', 'success', 'edit', 1, 1, 1, '2023-01-16 13:45:09', '2023-01-16 13:45:09'),
(281, 'Reset Status Detail Rapid Test', 'Reset Status Detail Rapid Test Berhasil - P/1', 'warning', 'edit', 1, 1, 1, '2023-01-16 13:45:17', '2023-01-16 13:45:17'),
(282, 'Update Status Detail Rapid Test', 'Update Status Detail Rapid Test Berhasil - P/1', 'success', 'edit', 1, 1, 1, '2023-01-16 13:45:20', '2023-01-16 13:45:20'),
(283, 'Reset Status Detail Rapid Test', 'Reset Status Detail Rapid Test Berhasil - P/1', 'warning', 'edit', 1, 1, 1, '2023-01-16 13:46:17', '2023-01-16 13:46:17'),
(284, 'Update Status Detail Rapid Test', 'Update Status Detail Rapid Test Berhasil - P/1', 'success', 'edit', 1, 1, 1, '2023-01-16 13:46:30', '2023-01-16 13:46:30'),
(285, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-16 13:51:53', '2023-01-16 13:51:53'),
(286, 'Reset Detail Rapid Test', 'Reset Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-16 14:24:10', '2023-01-16 14:24:10'),
(287, 'Reset Status Detail Rapid Test', 'Reset Status Detail Rapid Test Berhasil - P/1', 'warning', 'edit', 1, 1, 1, '2023-01-16 14:24:16', '2023-01-16 14:24:16'),
(288, 'Update Status Detail Rapid Test', 'Update Status Detail Rapid Test Berhasil - P/1', 'success', 'edit', 1, 1, 1, '2023-01-16 14:24:23', '2023-01-16 14:24:23'),
(289, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-16 14:44:02', '2023-01-16 14:44:02'),
(290, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Abcd, Label Y.NMAB.ELM.9999/140123/GBi.1, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-16 16:33:27', '2023-01-16 16:33:27'),
(291, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-16 21:05:09', '2023-01-16 21:05:09'),
(292, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-16 21:09:56', '2023-01-16 21:09:56'),
(293, 'Reset Status Detail Rapid Test', 'Reset Status Detail Rapid Test Berhasil - P/1', 'warning', 'edit', 1, 1, 1, '2023-01-16 21:23:11', '2023-01-16 21:23:11'),
(294, 'Update Status Detail Rapid Test', 'Update Status Detail Rapid Test Berhasil - P/1', 'success', 'edit', 1, 1, 1, '2023-01-16 21:23:15', '2023-01-16 21:23:15'),
(295, 'Reset Status Detail Rapid Test', 'Reset Status Detail Rapid Test Berhasil - P/1', 'warning', 'edit', 1, 1, 1, '2023-01-16 21:23:39', '2023-01-16 21:23:39'),
(296, 'Update Status Detail Rapid Test', 'Update Status Detail Rapid Test Berhasil - P/1', 'success', 'edit', 1, 1, 1, '2023-01-16 21:23:45', '2023-01-16 21:23:45'),
(297, 'Reset Status Detail Rapid Test', 'Reset Status Detail Rapid Test Berhasil - P/1', 'warning', 'edit', 1, 1, 1, '2023-01-16 21:24:06', '2023-01-16 21:24:06'),
(298, 'Update Status Detail Rapid Test', 'Update Status Detail Rapid Test Berhasil - P/1', 'success', 'edit', 1, 1, 1, '2023-01-16 21:24:07', '2023-01-16 21:24:07'),
(299, 'Reset Status Detail Rapid Test', 'Reset Status Detail Rapid Test Berhasil - P/1', 'warning', 'edit', 1, 1, 1, '2023-01-16 21:24:08', '2023-01-16 21:24:08'),
(300, 'Update Status Detail Rapid Test', 'Update Status Detail Rapid Test Berhasil - P/1', 'success', 'edit', 1, 1, 1, '2023-01-16 21:24:20', '2023-01-16 21:24:20'),
(301, 'Reset Status Detail Rapid Test', 'Reset Status Detail Rapid Test Berhasil - P/1', 'warning', 'edit', 1, 1, 1, '2023-01-16 21:27:54', '2023-01-16 21:27:54'),
(302, 'Update Status Detail Rapid Test', 'Update Status Detail Rapid Test Berhasil - P/1', 'success', 'edit', 1, 1, 1, '2023-01-16 21:28:03', '2023-01-16 21:28:03'),
(303, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-16 21:28:44', '2023-01-16 21:28:44');
INSERT INTO `histories` (`id`, `name_history`, `content_history`, `alert_history`, `action_history`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(304, 'Reset Status Detail Rapid Test', 'Reset Status Detail Rapid Test Berhasil - P/1', 'warning', 'edit', 1, 1, 1, '2023-01-16 21:29:57', '2023-01-16 21:29:57'),
(305, 'Update Status Detail Rapid Test', 'Update Status Detail Rapid Test Berhasil - P/1', 'success', 'edit', 1, 1, 1, '2023-01-16 21:30:03', '2023-01-16 21:30:03'),
(306, 'Reset Status Detail Rapid Test', 'Reset Status Detail Rapid Test Berhasil - P/1', 'warning', 'edit', 1, 1, 1, '2023-01-16 21:30:06', '2023-01-16 21:30:06'),
(307, 'Update Status Detail Rapid Test', 'Update Status Detail Rapid Test Berhasil - P/1', 'success', 'edit', 1, 1, 1, '2023-01-16 21:30:11', '2023-01-16 21:30:11'),
(308, 'Reset Status Detail Rapid Test', 'Reset Status Detail Rapid Test Berhasil - P/1', 'warning', 'edit', 1, 1, 1, '2023-01-16 21:30:18', '2023-01-16 21:30:18'),
(309, 'Update Status Detail Rapid Test', 'Update Status Detail Rapid Test Berhasil - P/1', 'success', 'edit', 1, 1, 1, '2023-01-16 21:30:24', '2023-01-16 21:30:24'),
(310, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-16 21:32:18', '2023-01-16 21:32:18'),
(311, 'Save Rapid Test', 'Simpan Rapid Test Berhasil - 2023-01-16 - P/2', 'success', 'plus', 1, 1, 1, '2023-01-16 21:55:46', '2023-01-16 21:55:46'),
(312, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/1', 'success', 'plus', 1, 1, 1, '2023-01-16 21:56:31', '2023-01-16 21:56:31'),
(313, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/2', 'success', 'plus', 1, 1, 1, '2023-01-16 21:56:49', '2023-01-16 21:56:49'),
(314, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-16 22:02:43', '2023-01-16 22:02:43'),
(315, 'Login', 'Login berhasil', 'success', 'user-check', 1, 5, 5, '2023-01-17 08:56:48', '2023-01-17 08:56:48'),
(316, 'Delete Sample', 'Hapus Sample Berhasil - Shift 1 - 2023-01-15', 'danger', 'trash', 1, 5, 5, '2023-01-17 08:56:54', '2023-01-17 08:56:54'),
(317, 'Delete Sample', 'Hapus Sample Berhasil - Shift 1 - 2023-01-15', 'danger', 'trash', 1, 5, 5, '2023-01-17 08:56:57', '2023-01-17 08:56:57'),
(318, 'Delete Sample', 'Hapus Sample Berhasil - Shift 2 - 2023-01-15', 'danger', 'trash', 1, 5, 5, '2023-01-17 08:56:59', '2023-01-17 08:56:59'),
(319, 'Delete Metal Detector', 'Hapus Metal Detector Berhasil - Shift 1 - P/2', 'danger', 'trash', 1, 5, 5, '2023-01-17 08:57:03', '2023-01-17 08:57:03'),
(320, 'Delete Metal Detector', 'Hapus Metal Detector Berhasil - Shift 2 - P/1', 'danger', 'trash', 1, 5, 5, '2023-01-17 08:57:06', '2023-01-17 08:57:06'),
(321, 'Delete Rapid Test', 'Hapus Rapid Test Berhasil - 2023-01-16 - P/1', 'danger', 'trash', 1, 5, 5, '2023-01-17 08:57:12', '2023-01-17 08:57:12'),
(322, 'Delete Rapid Test', 'Hapus Rapid Test Berhasil - 2023-01-16 - P/2', 'danger', 'trash', 1, 5, 5, '2023-01-17 08:57:14', '2023-01-17 08:57:14'),
(323, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-17 09:12:33', '2023-01-17 09:12:33'),
(324, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-17 09:13:48', '2023-01-17 09:13:48'),
(325, 'Add Remaining of UV', 'Tambah Sisa Hasil Shell Of Nutmeg dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-17 09:14:32', '2023-01-17 09:14:32'),
(326, 'Save Sample', 'Simpan Sample Berhasil - 1 - 1970-01-01', 'success', 'plus', 1, 1, 1, '2023-01-17 09:39:12', '2023-01-17 09:39:12'),
(327, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSHL.ELM.9999/140123/Ai.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-17 09:39:36', '2023-01-17 09:39:36'),
(328, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-17 09:39:39', '2023-01-17 09:39:39'),
(329, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-17 09:39:42', '2023-01-17 09:39:42'),
(330, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-17 09:39:45', '2023-01-17 09:39:45'),
(331, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-17 09:39:47', '2023-01-17 09:39:47'),
(332, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSHL.ELM.9999/140123/Bi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-17 09:39:52', '2023-01-17 09:39:52'),
(333, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-17 09:39:56', '2023-01-17 09:39:56'),
(334, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-17 09:39:58', '2023-01-17 09:39:58'),
(335, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-17 09:40:01', '2023-01-17 09:40:01'),
(336, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-17 09:40:03', '2023-01-17 09:40:03'),
(337, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - Shift 1 - P/1', 'success', 'plus', 1, 1, 1, '2023-01-17 09:40:15', '2023-01-17 09:40:15'),
(338, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-17 09:43:48', '2023-01-17 09:43:48'),
(339, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2', 'success', 'plus', 1, 1, 1, '2023-01-17 09:43:56', '2023-01-17 09:43:56'),
(340, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-17 09:44:02', '2023-01-17 09:44:02'),
(341, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/2', 'success', 'plus', 1, 1, 1, '2023-01-17 09:44:12', '2023-01-17 09:44:12'),
(342, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-17 09:44:18', '2023-01-17 09:44:18'),
(343, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-17 09:44:31', '2023-01-17 09:44:31'),
(344, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2', 'success', 'plus', 1, 1, 1, '2023-01-17 09:44:53', '2023-01-17 09:44:53'),
(345, 'Reset Detail Sample', 'Reset Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-17 09:45:31', '2023-01-17 09:45:31'),
(346, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-17 09:45:52', '2023-01-17 09:45:52'),
(347, 'Reset Detail Sample', 'Reset Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-17 09:45:54', '2023-01-17 09:45:54'),
(348, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-17 09:47:18', '2023-01-17 09:47:18'),
(349, 'Save Racking', 'Simpan Racking Berhasil - P/2', 'success', 'plus', 1, 1, 1, '2023-01-17 12:20:10', '2023-01-17 12:20:10'),
(350, 'Delete Racking', 'Hapus Racking Berhasil  - P/2', 'danger', 'trash', 1, 1, 1, '2023-01-17 12:21:51', '2023-01-17 12:21:51'),
(351, 'Reset Detail Sample', 'Reset Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-17 13:16:14', '2023-01-17 13:16:14'),
(352, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-17 13:16:18', '2023-01-17 13:16:18'),
(353, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - 2023-01-16 - Shift 1 - P/1 - Developer', 'success', 'plus', 1, 1, 1, '2023-01-17 13:19:47', '2023-01-17 13:19:47'),
(354, 'Logout', 'Logout berhasil', 'success', 'user-remove', 1, 1, 1, '2023-01-17 15:03:59', '2023-01-17 15:03:59'),
(355, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-17 15:21:31', '2023-01-17 15:21:31'),
(356, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-17 15:27:18', '2023-01-17 15:27:18'),
(357, 'Add Pallet Production', 'Tambah Pallet pada P/27', 'success', 'plus', 1, 1, 1, '2023-01-17 15:27:38', '2023-01-17 15:27:38'),
(358, 'Add Pallet Production', 'Tambah Pallet pada P/28', 'success', 'plus', 1, 1, 1, '2023-01-17 15:28:16', '2023-01-17 15:28:16'),
(359, 'Add Pallet Production', 'Tambah Pallet pada P/3', 'success', 'plus', 1, 1, 1, '2023-01-17 15:28:22', '2023-01-17 15:28:22'),
(360, 'Print Pallet Label', 'Print Pallet Label - P/2', 'info', 'printer-fill', 1, 1, 1, '2023-01-17 15:28:27', '2023-01-17 15:28:27'),
(361, 'Print Pallet Label', 'Print Pallet Label - P/28', 'info', 'printer-fill', 1, 1, 1, '2023-01-17 15:28:34', '2023-01-17 15:28:34'),
(362, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - 2023-01-15 - Shift 2 - P/27 - Programmer', 'success', 'plus', 1, 1, 1, '2023-01-17 15:29:24', '2023-01-17 15:29:24'),
(363, 'Save Sample', 'Simpan Sample Berhasil - 2 - 1970-01-01', 'success', 'plus', 1, 1, 1, '2023-01-17 15:36:08', '2023-01-17 15:36:08'),
(364, 'Save Rapid Test', 'Simpan Rapid Test Berhasil - 2022-12-25 - P/1', 'success', 'plus', 1, 1, 1, '2023-01-17 16:40:21', '2023-01-17 16:40:21'),
(365, 'Save Racking', 'Simpan Racking Berhasil - P/1', 'success', 'plus', 1, 1, 1, '2023-01-17 16:40:32', '2023-01-17 16:40:32'),
(366, 'Delete Rapid Test', 'Hapus Rapid Test Berhasil - 2022-12-25 - P/1', 'danger', 'trash', 1, 5, 5, '2023-01-18 15:50:45', '2023-01-18 15:50:45'),
(367, 'Delete Metal Detector', 'Hapus Metal Detector Berhasil - Shift 1 - P/1', 'danger', 'trash', 1, 5, 5, '2023-01-18 15:50:50', '2023-01-18 15:50:50'),
(368, 'Delete Metal Detector', 'Hapus Metal Detector Berhasil - Shift 2 - P/28', 'danger', 'trash', 1, 5, 5, '2023-01-18 15:50:54', '2023-01-18 15:50:54'),
(369, 'Delete Sample', 'Hapus Sample Berhasil - Shift 1 - 2023-01-17', 'danger', 'trash', 1, 5, 5, '2023-01-18 15:51:07', '2023-01-18 15:51:07'),
(370, 'Delete Sample', 'Hapus Sample Berhasil - Shift 2 - 2023-01-17', 'danger', 'trash', 1, 5, 5, '2023-01-18 15:51:09', '2023-01-18 15:51:09'),
(371, 'Add Pallet Production', 'Tambah Pallet pada P/1', 'success', 'plus', 1, 5, 5, '2023-01-18 19:59:38', '2023-01-18 19:59:38'),
(372, 'Add Rack Warehouse', 'Tambah Rack pada I-A1', 'success', 'plus', 1, 5, 5, '2023-01-18 19:59:45', '2023-01-18 19:59:45'),
(373, 'Add Rack Warehouse', 'Tambah Rack pada I-A2', 'success', 'plus', 1, 5, 5, '2023-01-18 19:59:53', '2023-01-18 19:59:53'),
(374, 'Add Pallet Production', 'Tambah Pallet pada P/2', 'success', 'plus', 1, 5, 5, '2023-01-18 19:59:59', '2023-01-18 19:59:59'),
(375, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-18 20:37:30', '2023-01-18 20:37:30'),
(376, 'Save Racking', 'Simpan Racking Berhasil - P/1', 'success', 'plus', 1, 1, 1, '2023-01-18 20:37:46', '2023-01-18 20:37:46'),
(377, 'Add Rack Warehouse', 'Tambah Rack pada I-B2', 'success', 'plus', 1, 1, 1, '2023-01-18 20:41:58', '2023-01-18 20:41:58'),
(378, 'Save Rapid Test', 'Simpan Rapid Test Berhasil - 2023-01-18 - P/1', 'success', 'plus', 1, 1, 1, '2023-01-18 20:45:17', '2023-01-18 20:45:17'),
(379, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-18 21:04:25', '2023-01-18 21:04:25'),
(380, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - 2023-01-18 - Shift 1 - P/1 - Developer', 'success', 'plus', 1, 1, 1, '2023-01-18 21:04:38', '2023-01-18 21:04:38'),
(381, 'Add Rack Warehouse', 'Tambah Rack pada I-C3', 'success', 'plus', 1, 1, 1, '2023-01-18 21:24:04', '2023-01-18 21:24:04'),
(382, 'Save Racking', 'Simpan Racking Berhasil - P/2', 'success', 'plus', 1, 1, 1, '2023-01-18 21:24:21', '2023-01-18 21:24:21'),
(383, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-19 08:30:22', '2023-01-19 08:30:22'),
(384, 'Save Sample', 'Simpan Sample Berhasil - 1 - 2023-01-19', 'success', 'plus', 1, 1, 1, '2023-01-19 09:22:40', '2023-01-19 09:22:40'),
(385, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Abcd dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-19 09:23:26', '2023-01-19 09:23:26'),
(386, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Ss dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-19 09:23:32', '2023-01-19 09:23:32'),
(387, 'Add Remaining of UV', 'Tambah Sisa Hasil Shell Of Nutmeg dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-19 09:23:49', '2023-01-19 09:23:49'),
(388, 'Delete Sample', 'Hapus Sample Berhasil - Shift 1 - 2023-01-19', 'danger', 'trash', 1, 1, 1, '2023-01-19 09:24:01', '2023-01-19 09:24:01'),
(389, 'Save Sample', 'Simpan Sample Berhasil - 1 - 2023-01-19', 'success', 'plus', 1, 1, 1, '2023-01-19 09:24:05', '2023-01-19 09:24:05'),
(390, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-19 09:24:33', '2023-01-19 09:24:33'),
(391, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:24:39', '2023-01-19 09:24:39'),
(392, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:24:42', '2023-01-19 09:24:42'),
(393, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSHL.ELM.9999/140123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:24:45', '2023-01-19 09:24:45'),
(394, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/150123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:24:48', '2023-01-19 09:24:48'),
(395, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/150123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:24:50', '2023-01-19 09:24:50'),
(396, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSHL.ELM.9999/170123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:24:54', '2023-01-19 09:24:54'),
(397, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/190123/Pi/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:24:57', '2023-01-19 09:24:57'),
(398, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/190123/Pi/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:25:00', '2023-01-19 09:25:00'),
(399, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSHL.ELM.9999/190123/Pi/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:25:02', '2023-01-19 09:25:02'),
(400, 'Delete Metal Detector', 'Hapus Metal Detector Berhasil - Shift 1 - P/1', 'danger', 'trash', 1, 1, 1, '2023-01-19 09:25:16', '2023-01-19 09:25:16'),
(401, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - 2023-01-19 - Shift 1 - P/1 - Administrator', 'success', 'plus', 1, 1, 1, '2023-01-19 09:25:28', '2023-01-19 09:25:28'),
(402, 'Save Sample', 'Simpan Sample Berhasil - 1 - 1970-01-01', 'success', 'plus', 1, 1, 1, '2023-01-19 09:26:00', '2023-01-19 09:26:00'),
(403, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSHL.ELM.9999/140123/Ai.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:26:17', '2023-01-19 09:26:17'),
(404, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:26:21', '2023-01-19 09:26:21'),
(405, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:26:23', '2023-01-19 09:26:23'),
(406, 'Reset Detail Sample', 'Reset Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:26:28', '2023-01-19 09:26:28'),
(407, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:26:31', '2023-01-19 09:26:31'),
(408, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:26:34', '2023-01-19 09:26:34'),
(409, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:26:37', '2023-01-19 09:26:37'),
(410, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSHL.ELM.9999/140123/Bi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:26:41', '2023-01-19 09:26:41'),
(411, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:26:45', '2023-01-19 09:26:45'),
(412, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:26:48', '2023-01-19 09:26:48'),
(413, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:26:50', '2023-01-19 09:26:50'),
(414, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:26:53', '2023-01-19 09:26:53'),
(415, 'Reset Detail Sample', 'Reset Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:26:56', '2023-01-19 09:26:56'),
(416, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:28:28', '2023-01-19 09:28:28'),
(417, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-19 09:29:29', '2023-01-19 09:29:29'),
(418, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'success', 'plus', 1, 1, 1, '2023-01-19 09:29:38', '2023-01-19 09:29:38'),
(419, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2', 'success', 'plus', 1, 1, 1, '2023-01-19 09:29:49', '2023-01-19 09:29:49'),
(420, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-19 09:29:54', '2023-01-19 09:29:54'),
(421, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:30:47', '2023-01-19 09:30:47'),
(422, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:31:41', '2023-01-19 09:31:41'),
(423, 'Reset Detail Metal Detector', 'Reset Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:32:16', '2023-01-19 09:32:16'),
(424, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:32:21', '2023-01-19 09:32:21'),
(425, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:32:26', '2023-01-19 09:32:26'),
(426, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:32:29', '2023-01-19 09:32:29'),
(427, 'Delete Rapid Test', 'Hapus Rapid Test Berhasil - 2023-01-18 - P/1', 'danger', 'trash', 1, 1, 1, '2023-01-19 09:37:01', '2023-01-19 09:37:01'),
(428, 'Save Rapid Test', 'Simpan Rapid Test Berhasil - 2023-01-19 - P/1', 'success', 'plus', 1, 1, 1, '2023-01-19 09:37:08', '2023-01-19 09:37:08'),
(429, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2', 'success', 'plus', 1, 1, 1, '2023-01-19 09:37:17', '2023-01-19 09:37:17'),
(430, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-19 09:37:23', '2023-01-19 09:37:23'),
(431, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'success', 'plus', 1, 1, 1, '2023-01-19 09:37:32', '2023-01-19 09:37:32'),
(432, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-19 09:37:43', '2023-01-19 09:37:43'),
(433, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:38:21', '2023-01-19 09:38:21'),
(434, 'Reset Detail Sample', 'Reset Detail Sample Berhasil - Y.NMSHL.ELM.9999/140123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:41:30', '2023-01-19 09:41:30'),
(435, 'Reset Detail Sample', 'Reset Detail Sample Berhasil - Y.NMSHL.ELM.9999/170123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:46:10', '2023-01-19 09:46:10'),
(436, 'Reset Detail Sample', 'Reset Detail Sample Berhasil - Y.NMSHL.ELM.9999/190123/Pi/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:46:15', '2023-01-19 09:46:15'),
(437, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-19 09:46:34', '2023-01-19 09:46:34'),
(438, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-19 09:46:38', '2023-01-19 09:46:38'),
(439, 'Add Remaining of UV', 'Tambah Sisa Hasil Shell Of Nutmeg dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-19 09:46:52', '2023-01-19 09:46:52'),
(440, 'Reset Detail Sample', 'Reset Detail Sample Berhasil - Y.NMSS.ELM.9999/190123/Pi/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:47:54', '2023-01-19 09:47:54'),
(441, 'Reset Detail Sample', 'Reset Detail Sample Berhasil - Y.NMAB.ELM.9999/190123/Pi/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:47:55', '2023-01-19 09:47:55'),
(442, 'Reset Detail Sample', 'Reset Detail Sample Berhasil - Y.NMSS.ELM.9999/150123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:47:55', '2023-01-19 09:47:55'),
(443, 'Reset Detail Sample', 'Reset Detail Sample Berhasil - Y.NMAB.ELM.9999/150123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:47:56', '2023-01-19 09:47:56'),
(444, 'Reset Detail Sample', 'Reset Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:47:57', '2023-01-19 09:47:57'),
(445, 'Reset Detail Sample', 'Reset Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:47:59', '2023-01-19 09:47:59'),
(446, 'Delete Sample', 'Hapus Sample Berhasil - Shift 1 - 2023-01-19', 'danger', 'trash', 1, 1, 1, '2023-01-19 09:48:11', '2023-01-19 09:48:11'),
(447, 'Save Sample', 'Simpan Sample Berhasil - 1 - 2023-01-19', 'success', 'plus', 1, 1, 1, '2023-01-19 09:48:17', '2023-01-19 09:48:17'),
(448, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:48:30', '2023-01-19 09:48:30'),
(449, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:48:32', '2023-01-19 09:48:32'),
(450, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/150123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:48:35', '2023-01-19 09:48:35'),
(451, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/150123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:48:38', '2023-01-19 09:48:38'),
(452, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/190123/Pi/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:48:40', '2023-01-19 09:48:40'),
(453, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/190123/Pi/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:48:42', '2023-01-19 09:48:42'),
(454, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSHL.ELM.9999/190123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:48:44', '2023-01-19 09:48:44'),
(455, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSHL.ELM.9999/190123/GB/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:48:46', '2023-01-19 09:48:46'),
(456, 'Finish Metal Detector', 'Finish Metal Detector Berhasil - Shift 1 - P/1', 'danger', 'trash', 1, 1, 1, '2023-01-19 09:50:30', '2023-01-19 09:50:30'),
(457, 'Reset Detail Sample', 'Reset Detail Sample Berhasil - Y.NMSHL.ELM.9999/190123/GB/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:55:38', '2023-01-19 09:55:38'),
(458, 'Reset Detail Sample', 'Reset Detail Sample Berhasil - Y.NMSHL.ELM.9999/190123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:55:54', '2023-01-19 09:55:54'),
(459, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-19 09:56:10', '2023-01-19 09:56:10'),
(460, 'Delete Sample', 'Hapus Sample Berhasil - Shift 1 - 2023-01-19', 'danger', 'trash', 1, 1, 1, '2023-01-19 09:57:47', '2023-01-19 09:57:47'),
(461, 'Add Remaining of UV', 'Tambah Sisa Hasil Shell Of Nutmeg dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-19 09:58:13', '2023-01-19 09:58:13'),
(462, 'Save Sample', 'Simpan Sample Berhasil - 1 - 2023-01-19', 'success', 'plus', 1, 1, 1, '2023-01-19 09:58:25', '2023-01-19 09:58:25'),
(463, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:58:51', '2023-01-19 09:58:51'),
(464, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:58:53', '2023-01-19 09:58:53'),
(465, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/150123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:58:55', '2023-01-19 09:58:55'),
(466, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/150123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:58:59', '2023-01-19 09:58:59'),
(467, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/190123/Pi/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:59:01', '2023-01-19 09:59:01'),
(468, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/190123/Pi/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:59:03', '2023-01-19 09:59:03'),
(469, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSHL.ELM.9999/190123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:59:05', '2023-01-19 09:59:05'),
(470, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSHL.ELM.9999/190123/GB/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 09:59:08', '2023-01-19 09:59:08'),
(471, 'Delete Sample', 'Hapus Sample Berhasil - Shift 1 - 2023-01-19', 'danger', 'trash', 1, 1, 1, '2023-01-19 09:59:17', '2023-01-19 09:59:17'),
(472, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:00:54', '2023-01-19 10:00:54'),
(473, 'Delete Rapid Test', 'Hapus Rapid Test Berhasil - 2023-01-19 - P/1', 'danger', 'trash', 1, 1, 1, '2023-01-19 10:06:04', '2023-01-19 10:06:04'),
(474, 'Delete Metal Detector', 'Hapus Metal Detector Berhasil - Shift 1 - P/1', 'danger', 'trash', 1, 1, 1, '2023-01-19 10:06:18', '2023-01-19 10:06:18'),
(475, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - 2023-01-19 - Shift 1 - P/1 - Akbar Bintang Mahendra', 'success', 'plus', 1, 1, 1, '2023-01-19 10:07:51', '2023-01-19 10:07:51'),
(476, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-19 10:07:58', '2023-01-19 10:07:58'),
(477, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2', 'success', 'plus', 1, 1, 1, '2023-01-19 10:08:04', '2023-01-19 10:08:04'),
(478, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-19 10:08:14', '2023-01-19 10:08:14'),
(479, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'success', 'plus', 1, 1, 1, '2023-01-19 10:08:18', '2023-01-19 10:08:18'),
(480, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:08:25', '2023-01-19 10:08:25'),
(481, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:08:29', '2023-01-19 10:08:29'),
(482, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:08:35', '2023-01-19 10:08:35'),
(483, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:08:39', '2023-01-19 10:08:39'),
(484, 'Reset Detail Metal Detector', 'Reset Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:09:21', '2023-01-19 10:09:21'),
(485, 'Reset Detail Metal Detector', 'Reset Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:09:22', '2023-01-19 10:09:22'),
(486, 'Reset Detail Metal Detector', 'Reset Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:09:22', '2023-01-19 10:09:22'),
(487, 'Reset Detail Metal Detector', 'Reset Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:09:23', '2023-01-19 10:09:23'),
(488, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:09:30', '2023-01-19 10:09:30'),
(489, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:09:34', '2023-01-19 10:09:34'),
(490, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:09:39', '2023-01-19 10:09:39'),
(491, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:09:43', '2023-01-19 10:09:43'),
(492, 'Save Rapid Test', 'Simpan Rapid Test Berhasil - 2023-01-19 - P/1', 'success', 'plus', 1, 1, 1, '2023-01-19 10:09:59', '2023-01-19 10:09:59'),
(493, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-19 10:10:04', '2023-01-19 10:10:04'),
(494, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'success', 'plus', 1, 1, 1, '2023-01-19 10:10:09', '2023-01-19 10:10:09'),
(495, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-19 10:10:23', '2023-01-19 10:10:23'),
(496, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2', 'success', 'plus', 1, 1, 1, '2023-01-19 10:10:28', '2023-01-19 10:10:28'),
(497, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/1', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:11:46', '2023-01-19 10:11:46'),
(498, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:11:52', '2023-01-19 10:11:52'),
(499, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:11:54', '2023-01-19 10:11:54'),
(500, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:15:48', '2023-01-19 10:15:48'),
(501, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:16:09', '2023-01-19 10:16:09'),
(502, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:16:14', '2023-01-19 10:16:14'),
(503, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:16:15', '2023-01-19 10:16:15'),
(504, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:17:30', '2023-01-19 10:17:30'),
(505, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:17:46', '2023-01-19 10:17:46'),
(506, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:17:48', '2023-01-19 10:17:48'),
(507, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:17:49', '2023-01-19 10:17:49'),
(508, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:18:40', '2023-01-19 10:18:40'),
(509, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:18:44', '2023-01-19 10:18:44'),
(510, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:18:47', '2023-01-19 10:18:47'),
(511, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:18:56', '2023-01-19 10:18:56'),
(512, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:19:08', '2023-01-19 10:19:08'),
(513, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:19:12', '2023-01-19 10:19:12'),
(514, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:20:19', '2023-01-19 10:20:19'),
(515, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:20:23', '2023-01-19 10:20:23'),
(516, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:20:26', '2023-01-19 10:20:26'),
(517, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:20:33', '2023-01-19 10:20:33'),
(518, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:20:34', '2023-01-19 10:20:34'),
(519, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:21:19', '2023-01-19 10:21:19'),
(520, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:21:26', '2023-01-19 10:21:26'),
(521, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:21:28', '2023-01-19 10:21:28'),
(522, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:22:14', '2023-01-19 10:22:14'),
(523, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/1', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:27:41', '2023-01-19 10:27:41'),
(524, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:28:00', '2023-01-19 10:28:00'),
(525, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:28:07', '2023-01-19 10:28:07'),
(526, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:28:12', '2023-01-19 10:28:12'),
(527, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:28:26', '2023-01-19 10:28:26'),
(528, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:28:46', '2023-01-19 10:28:46'),
(529, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:30:29', '2023-01-19 10:30:29'),
(530, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:33:04', '2023-01-19 10:33:04'),
(531, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:33:08', '2023-01-19 10:33:08'),
(532, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:33:23', '2023-01-19 10:33:23'),
(533, 'Finish Metal Detector', 'Finish Metal Detector Berhasil - Shift 1 - P/1', 'danger', 'trash', 1, 1, 1, '2023-01-19 10:34:22', '2023-01-19 10:34:22'),
(534, 'Save Sample', 'Simpan Sample Berhasil - 2 - 2023-01-19', 'success', 'plus', 1, 1, 1, '2023-01-19 10:37:00', '2023-01-19 10:37:00'),
(535, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 10:37:38', '2023-01-19 10:37:38'),
(536, 'Add Pallet Production', 'Tambah Pallet pada P/3', 'success', 'plus', 1, 1, 1, '2023-01-19 10:38:05', '2023-01-19 10:38:05'),
(537, 'Add Pallet Production', 'Tambah Pallet pada P/26', 'success', 'plus', 1, 1, 1, '2023-01-19 10:38:10', '2023-01-19 10:38:10'),
(538, 'Add Rack Warehouse', 'Tambah Rack pada II-F1', 'success', 'plus', 1, 1, 1, '2023-01-19 10:38:21', '2023-01-19 10:38:21'),
(539, 'Print Rack Label', 'Print Rack Label - II-F1', 'info', 'printer-fill', 1, 1, 1, '2023-01-19 10:38:26', '2023-01-19 10:38:26'),
(540, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - 2023-01-19 - Shift 1 - P/2 - Administrator', 'success', 'plus', 1, 1, 1, '2023-01-19 11:23:09', '2023-01-19 11:23:09'),
(541, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 14:29:12', '2023-01-19 14:29:12'),
(542, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 14:29:14', '2023-01-19 14:29:14'),
(543, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/150123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 14:29:17', '2023-01-19 14:29:17'),
(544, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/150123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 14:29:19', '2023-01-19 14:29:19'),
(545, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/190123/Pi/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 14:29:22', '2023-01-19 14:29:22'),
(546, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/190123/Pi/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 14:29:26', '2023-01-19 14:29:26'),
(547, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSHL.ELM.9999/190123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 14:29:29', '2023-01-19 14:29:29'),
(548, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSHL.ELM.9999/190123/GB/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-19 14:30:12', '2023-01-19 14:30:12'),
(549, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-19 14:33:43', '2023-01-19 14:33:43'),
(550, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - 2023-01-19 - Shift 2 - P/3 - Programmer', 'success', 'plus', 1, 1, 1, '2023-01-19 14:45:42', '2023-01-19 14:45:42'),
(551, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/150123/GBi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-19 14:46:06', '2023-01-19 14:46:06'),
(552, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/GBi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-19 14:46:52', '2023-01-19 14:46:52'),
(553, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/150123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 14:47:01', '2023-01-19 14:47:01'),
(554, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/GBi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 14:47:05', '2023-01-19 14:47:05'),
(555, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/190123/Pi/1', 'success', 'plus', 1, 1, 1, '2023-01-19 14:47:29', '2023-01-19 14:47:29'),
(556, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/190123/Pi/1', 'success', 'plus', 1, 1, 1, '2023-01-19 14:47:47', '2023-01-19 14:47:47'),
(557, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/190123/Pi/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 14:47:52', '2023-01-19 14:47:52'),
(558, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/190123/Pi/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-19 14:47:56', '2023-01-19 14:47:56'),
(559, 'Save Rapid Test', 'Simpan Rapid Test Berhasil - 2023-01-19 - P/3', 'success', 'plus', 1, 1, 1, '2023-01-19 14:48:11', '2023-01-19 14:48:11'),
(560, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/190123/Pi/1', 'success', 'plus', 1, 1, 1, '2023-01-19 14:48:56', '2023-01-19 14:48:56'),
(561, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/190123/Pi/1', 'success', 'plus', 1, 1, 1, '2023-01-19 14:49:07', '2023-01-19 14:49:07'),
(562, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/190123/Pi/1', 'warning', 'edit', 1, 1, 1, '2023-01-19 14:49:15', '2023-01-19 14:49:15'),
(563, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/190123/Pi/1', 'warning', 'edit', 1, 1, 1, '2023-01-19 14:49:18', '2023-01-19 14:49:18'),
(564, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/190123/Pi/1 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-19 14:49:24', '2023-01-19 14:49:24'),
(565, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/190123/Pi/1 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-19 14:49:27', '2023-01-19 14:49:27'),
(566, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/190123/Pi/1 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-19 14:49:38', '2023-01-19 14:49:38'),
(567, 'Logout', 'Logout berhasil', 'success', 'user-remove', 1, 1, 1, '2023-01-19 17:14:02', '2023-01-19 17:14:02'),
(568, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-20 09:01:47', '2023-01-20 09:01:47'),
(569, 'Save Racking', 'Simpan Racking Berhasil - P/3 - II-F1', 'success', 'plus', 1, 1, 1, '2023-01-20 09:04:37', '2023-01-20 09:04:37'),
(570, 'Delete Racking', 'Hapus Racking Berhasil  - P/3 - II-F1', 'danger', 'trash', 1, 1, 1, '2023-01-20 09:04:52', '2023-01-20 09:04:52'),
(571, 'Save Racking', 'Simpan Racking Berhasil - P/26 - II-F1', 'success', 'plus', 1, 1, 1, '2023-01-20 09:05:06', '2023-01-20 09:05:06'),
(572, 'Delete Racking', 'Hapus Racking Berhasil  - P/26 - II-F1', 'danger', 'trash', 1, 1, 1, '2023-01-20 09:05:21', '2023-01-20 09:05:21'),
(573, 'Print Rack Label', 'Print Rack Label - II-F1', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 09:05:46', '2023-01-20 09:05:46'),
(574, 'Save Racking', 'Simpan Racking Berhasil - P/26 - II-F1', 'success', 'plus', 1, 1, 1, '2023-01-20 09:06:03', '2023-01-20 09:06:03'),
(575, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 09:07:32', '2023-01-20 09:07:32'),
(576, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 09:07:45', '2023-01-20 09:07:45'),
(577, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 09:07:58', '2023-01-20 09:07:58'),
(578, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 09:08:28', '2023-01-20 09:08:28'),
(579, 'Delete Racking', 'Hapus Racking Berhasil  - P/26 - II-F1', 'danger', 'trash', 1, 1, 1, '2023-01-20 09:11:29', '2023-01-20 09:11:29'),
(580, 'Add Rack Warehouse', 'Tambah Rack pada III-D4', 'success', 'plus', 1, 1, 1, '2023-01-20 09:11:50', '2023-01-20 09:11:50'),
(581, 'Save Racking', 'Simpan Racking Berhasil - P/26 - III-D4', 'success', 'plus', 1, 1, 1, '2023-01-20 09:12:05', '2023-01-20 09:12:05'),
(582, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 09:14:17', '2023-01-20 09:14:17'),
(583, 'Move Racking', 'Pemindahan Racking Berhasil dari P/26 ke P/2', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:14:27', '2023-01-20 09:14:27'),
(584, 'Delete Racking', 'Hapus Racking Berhasil  - P/26 - III-D4', 'danger', 'trash', 1, 1, 1, '2023-01-20 09:14:42', '2023-01-20 09:14:42'),
(585, 'Delete Rapid Test', 'Hapus Rapid Test Berhasil - 2023-01-19 - P/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 09:15:29', '2023-01-20 09:15:29'),
(586, 'Delete Rapid Test', 'Hapus Rapid Test Berhasil - 2023-01-19 - P/3', 'danger', 'trash', 1, 1, 1, '2023-01-20 09:15:32', '2023-01-20 09:15:32'),
(587, 'Delete Metal Detector', 'Hapus Metal Detector Berhasil - Shift 2 - P/3', 'danger', 'trash', 1, 1, 1, '2023-01-20 09:15:37', '2023-01-20 09:15:37'),
(588, 'Delete Metal Detector', 'Hapus Metal Detector Berhasil - Shift 1 - P/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 09:15:40', '2023-01-20 09:15:40'),
(589, 'Delete Metal Detector', 'Hapus Metal Detector Berhasil - Shift 1 - P/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 09:15:43', '2023-01-20 09:15:43'),
(590, 'Delete Sample', 'Hapus Sample Berhasil - Shift 2 - 2023-01-19', 'danger', 'trash', 1, 1, 1, '2023-01-20 09:15:49', '2023-01-20 09:15:49'),
(591, 'Delete Sample', 'Hapus Sample Berhasil - Shift 1 - 2023-01-19', 'danger', 'trash', 1, 1, 1, '2023-01-20 09:15:51', '2023-01-20 09:15:51'),
(592, 'Save Sample', 'Simpan Sample Berhasil - 2 - 2023-01-20', 'success', 'plus', 1, 1, 1, '2023-01-20 09:19:56', '2023-01-20 09:19:56'),
(593, 'Save Sample', 'Simpan Sample Berhasil - 1 - 1970-01-01', 'success', 'plus', 1, 1, 1, '2023-01-20 09:20:05', '2023-01-20 09:20:05'),
(594, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSHL.ELM.9999/140123/Ai.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:20:52', '2023-01-20 09:20:52'),
(595, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:20:57', '2023-01-20 09:20:57'),
(596, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:21:00', '2023-01-20 09:21:00'),
(597, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:21:02', '2023-01-20 09:21:02'),
(598, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:21:05', '2023-01-20 09:21:05'),
(599, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSHL.ELM.9999/140123/Bi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:21:08', '2023-01-20 09:21:08'),
(600, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:21:12', '2023-01-20 09:21:12'),
(601, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:21:14', '2023-01-20 09:21:14'),
(602, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:21:17', '2023-01-20 09:21:17'),
(603, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:21:19', '2023-01-20 09:21:19'),
(604, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - 2023-01-20 - Shift 1 - P/1 - Administrator', 'success', 'plus', 1, 1, 1, '2023-01-20 09:21:44', '2023-01-20 09:21:44');
INSERT INTO `histories` (`id`, `name_history`, `content_history`, `alert_history`, `action_history`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(605, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 09:23:40', '2023-01-20 09:23:40'),
(606, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 09:23:48', '2023-01-20 09:23:48'),
(607, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 09:23:53', '2023-01-20 09:23:53'),
(608, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 09:24:00', '2023-01-20 09:24:00'),
(609, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:24:08', '2023-01-20 09:24:08'),
(610, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:24:12', '2023-01-20 09:24:12'),
(611, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:24:37', '2023-01-20 09:24:37'),
(612, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:24:41', '2023-01-20 09:24:41'),
(613, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 09:25:37', '2023-01-20 09:25:37'),
(614, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/140123/Ai.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:25:43', '2023-01-20 09:25:43'),
(615, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 09:26:08', '2023-01-20 09:26:08'),
(616, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/140123/Bi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:26:13', '2023-01-20 09:26:13'),
(617, 'Save Rapid Test', 'Simpan Rapid Test Berhasil - 2023-01-20 - P/1', 'success', 'plus', 1, 1, 1, '2023-01-20 09:27:53', '2023-01-20 09:27:53'),
(618, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 09:28:28', '2023-01-20 09:28:28'),
(619, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 09:28:46', '2023-01-20 09:28:46'),
(620, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 09:28:56', '2023-01-20 09:28:56'),
(621, 'Reset Detail Metal Detector', 'Reset Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:29:31', '2023-01-20 09:29:31'),
(622, 'Reset Detail Sample', 'Reset Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:29:41', '2023-01-20 09:29:41'),
(623, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 09:30:11', '2023-01-20 09:30:11'),
(624, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:30:27', '2023-01-20 09:30:27'),
(625, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 09:30:38', '2023-01-20 09:30:38'),
(626, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:30:45', '2023-01-20 09:30:45'),
(627, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 09:30:51', '2023-01-20 09:30:51'),
(628, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:31:06', '2023-01-20 09:31:06'),
(629, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:31:11', '2023-01-20 09:31:11'),
(630, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:31:18', '2023-01-20 09:31:18'),
(631, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:31:27', '2023-01-20 09:31:27'),
(632, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:31:29', '2023-01-20 09:31:29'),
(633, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:31:38', '2023-01-20 09:31:38'),
(634, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:31:46', '2023-01-20 09:31:46'),
(635, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:31:48', '2023-01-20 09:31:48'),
(636, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:31:52', '2023-01-20 09:31:52'),
(637, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:32:05', '2023-01-20 09:32:05'),
(638, 'Save Racking', 'Simpan Racking Berhasil - P/26 - III-D4', 'success', 'plus', 1, 1, 1, '2023-01-20 09:33:39', '2023-01-20 09:33:39'),
(639, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 09:35:26', '2023-01-20 09:35:26'),
(640, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 09:37:21', '2023-01-20 09:37:21'),
(641, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 09:37:30', '2023-01-20 09:37:30'),
(642, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 09:37:37', '2023-01-20 09:37:37'),
(643, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 09:40:41', '2023-01-20 09:40:41'),
(644, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 09:40:45', '2023-01-20 09:40:45'),
(645, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 09:40:56', '2023-01-20 09:40:56'),
(646, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 09:41:00', '2023-01-20 09:41:00'),
(647, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:41:07', '2023-01-20 09:41:07'),
(648, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:41:11', '2023-01-20 09:41:11'),
(649, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:41:15', '2023-01-20 09:41:15'),
(650, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:41:19', '2023-01-20 09:41:19'),
(651, 'Save Rapid Test', 'Simpan Rapid Test Berhasil - 2023-01-20 - P/2', 'success', 'plus', 1, 1, 1, '2023-01-20 09:41:39', '2023-01-20 09:41:39'),
(652, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 09:41:49', '2023-01-20 09:41:49'),
(653, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 09:41:54', '2023-01-20 09:41:54'),
(654, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 09:42:02', '2023-01-20 09:42:02'),
(655, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 09:42:07', '2023-01-20 09:42:07'),
(656, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:42:25', '2023-01-20 09:42:25'),
(657, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/2', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:42:30', '2023-01-20 09:42:30'),
(658, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:42:37', '2023-01-20 09:42:37'),
(659, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:42:41', '2023-01-20 09:42:41'),
(660, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:42:43', '2023-01-20 09:42:43'),
(661, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:42:51', '2023-01-20 09:42:51'),
(662, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:42:53', '2023-01-20 09:42:53'),
(663, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:42:59', '2023-01-20 09:42:59'),
(664, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:43:02', '2023-01-20 09:43:02'),
(665, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:43:04', '2023-01-20 09:43:04'),
(666, 'Save Racking', 'Simpan Racking Berhasil - P/3 - II-F1', 'success', 'plus', 1, 1, 1, '2023-01-20 09:43:29', '2023-01-20 09:43:29'),
(667, 'Delete Racking', 'Hapus Racking Berhasil  - P/3 - II-F1', 'danger', 'trash', 1, 1, 1, '2023-01-20 09:43:41', '2023-01-20 09:43:41'),
(668, 'Save Racking', 'Simpan Racking Berhasil - P/3 - II-F1', 'success', 'plus', 1, 1, 1, '2023-01-20 09:43:54', '2023-01-20 09:43:54'),
(669, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 09:44:06', '2023-01-20 09:44:06'),
(670, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 09:44:10', '2023-01-20 09:44:10'),
(671, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 09:44:22', '2023-01-20 09:44:22'),
(672, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 09:44:25', '2023-01-20 09:44:25'),
(673, 'Add Pallet Production', 'Tambah Pallet pada P/27', 'success', 'plus', 1, 1, 1, '2023-01-20 09:45:22', '2023-01-20 09:45:22'),
(674, 'Save Racking', 'Simpan Racking Berhasil - P/27 - I-A2', 'success', 'plus', 1, 1, 1, '2023-01-20 09:45:37', '2023-01-20 09:45:37'),
(675, 'Move Racking', 'Pemindahan Racking Berhasil dari P/3 ke P/27', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:45:59', '2023-01-20 09:45:59'),
(676, 'Add Pallet Production', 'Tambah Pallet pada P/28', 'success', 'plus', 1, 1, 1, '2023-01-20 09:49:30', '2023-01-20 09:49:30'),
(677, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - 2023-01-20 - Shift 2 - P/28 - Programmer', 'success', 'plus', 1, 1, 1, '2023-01-20 09:49:36', '2023-01-20 09:49:36'),
(678, 'Move Racking', 'Pemindahan Racking Berhasil dari P/3 ke P/26', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:50:47', '2023-01-20 09:50:47'),
(679, 'Move Racking', 'Pemindahan Racking Berhasil dari P/3 ke P/3', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:51:12', '2023-01-20 09:51:12'),
(680, 'Delete Racking', 'Hapus Racking Berhasil  - P/27 - I-A2', 'danger', 'trash', 1, 1, 1, '2023-01-20 09:51:18', '2023-01-20 09:51:18'),
(681, 'Move Racking', 'Pemindahan Racking Berhasil dari P/3 ke P/26', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:51:35', '2023-01-20 09:51:35'),
(682, 'Save Racking', 'Simpan Racking Berhasil - P/28 - I-A2', 'success', 'plus', 1, 1, 1, '2023-01-20 09:52:53', '2023-01-20 09:52:53'),
(683, 'Move Racking', 'Pemindahan Racking Berhasil dari P/3 ke P/28', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:53:03', '2023-01-20 09:53:03'),
(684, 'Move Racking', 'Pemindahan Racking Berhasil dari P/3 ke P/3', 'warning', 'edit', 1, 1, 1, '2023-01-20 09:58:42', '2023-01-20 09:58:42'),
(685, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMSHL.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 09:58:54', '2023-01-20 09:58:54'),
(686, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMSHL.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 09:59:01', '2023-01-20 09:59:01'),
(687, 'Finish Metal Detector', 'Finish Metal Detector Berhasil - Shift 2 - P/28', 'danger', 'trash', 1, 1, 1, '2023-01-20 10:04:45', '2023-01-20 10:04:45'),
(688, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - 2023-01-21 - Shift 2 - P/28 - Akbar Bintang Mahendra', 'success', 'plus', 1, 1, 1, '2023-01-20 10:04:59', '2023-01-20 10:04:59'),
(689, 'Finish Metal Detector', 'Finish Metal Detector Berhasil - Shift 2 - P/28', 'danger', 'trash', 1, 1, 1, '2023-01-20 10:05:16', '2023-01-20 10:05:16'),
(690, 'Save Rapid Test', 'Simpan Rapid Test Berhasil - 2023-01-21 - P/27', 'success', 'plus', 1, 1, 1, '2023-01-20 10:09:02', '2023-01-20 10:09:02'),
(691, 'Finish Rapid Test', 'Finish Rapid Test Berhasil - P/27', 'danger', 'trash', 1, 1, 1, '2023-01-20 10:09:09', '2023-01-20 10:09:09'),
(692, 'Add Pallet Production', 'Tambah Pallet pada P/29', 'success', 'plus', 1, 1, 1, '2023-01-20 10:11:54', '2023-01-20 10:11:54'),
(693, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - 2023-01-20 - Shift 1 - P/29 - Akbar Bintang Mahendra', 'success', 'plus', 1, 1, 1, '2023-01-20 10:12:11', '2023-01-20 10:12:11'),
(694, 'Delete Sample', 'Hapus Sample Berhasil - Shift 2 - 2023-01-20', 'danger', 'trash', 1, 1, 1, '2023-01-20 10:12:34', '2023-01-20 10:12:34'),
(695, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-20 10:12:56', '2023-01-20 10:12:56'),
(696, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-20 10:12:57', '2023-01-20 10:12:57'),
(697, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-20 10:13:01', '2023-01-20 10:13:01'),
(698, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-20 10:13:05', '2023-01-20 10:13:05'),
(699, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Abcd dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-20 10:13:12', '2023-01-20 10:13:12'),
(700, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Ss dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-20 10:13:17', '2023-01-20 10:13:17'),
(701, 'Save Sample', 'Simpan Sample Berhasil - 2 - 2023-01-20', 'success', 'plus', 1, 1, 1, '2023-01-20 10:13:35', '2023-01-20 10:13:35'),
(702, 'Delete Metal Detector', 'Hapus Metal Detector Berhasil - Shift 2 - P/28', 'danger', 'trash', 1, 1, 1, '2023-01-20 10:14:25', '2023-01-20 10:14:25'),
(703, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSHL.ELM.9999/190123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:16:26', '2023-01-20 10:16:26'),
(704, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSHL.ELM.9999/190123/GB/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:16:28', '2023-01-20 10:16:28'),
(705, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/200123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:16:34', '2023-01-20 10:16:34'),
(706, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/200123/GB/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:16:37', '2023-01-20 10:16:37'),
(707, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/200123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:16:42', '2023-01-20 10:16:42'),
(708, 'Delete Metal Detector', 'Hapus Metal Detector Berhasil - Shift 1 - P/29', 'danger', 'trash', 1, 1, 1, '2023-01-20 10:16:52', '2023-01-20 10:16:52'),
(709, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - 2023-01-20 - Shift 2 - P/29 - Developer', 'success', 'plus', 1, 1, 1, '2023-01-20 10:17:13', '2023-01-20 10:17:13'),
(710, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/190123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-20 10:19:09', '2023-01-20 10:19:09'),
(711, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/190123/GB/2', 'success', 'plus', 1, 1, 1, '2023-01-20 10:19:17', '2023-01-20 10:19:17'),
(712, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/200123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-20 10:19:25', '2023-01-20 10:19:25'),
(713, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/200123/GB/2', 'success', 'plus', 1, 1, 1, '2023-01-20 10:19:33', '2023-01-20 10:19:33'),
(714, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/200123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-20 10:19:39', '2023-01-20 10:19:39'),
(715, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/190123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:20:19', '2023-01-20 10:20:19'),
(716, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/190123/GB/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:20:23', '2023-01-20 10:20:23'),
(717, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/200123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:20:25', '2023-01-20 10:20:25'),
(718, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/200123/GB/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:20:29', '2023-01-20 10:20:29'),
(719, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/200123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:20:32', '2023-01-20 10:20:32'),
(720, 'Save Rapid Test', 'Simpan Rapid Test Berhasil - 2023-01-20 - P/29', 'success', 'plus', 1, 1, 1, '2023-01-20 10:20:56', '2023-01-20 10:20:56'),
(721, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/200123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-20 10:21:16', '2023-01-20 10:21:16'),
(722, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/200123/GB/2', 'success', 'plus', 1, 1, 1, '2023-01-20 10:21:46', '2023-01-20 10:21:46'),
(723, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/200123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-20 10:21:56', '2023-01-20 10:21:56'),
(724, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/200123/GB/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:23:08', '2023-01-20 10:23:08'),
(725, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/200123/GB/2', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:23:11', '2023-01-20 10:23:11'),
(726, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/200123/GB/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:23:15', '2023-01-20 10:23:15'),
(727, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/200123/GB/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:23:22', '2023-01-20 10:23:22'),
(728, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/200123/GB/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:23:28', '2023-01-20 10:23:28'),
(729, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/200123/GB/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:23:31', '2023-01-20 10:23:31'),
(730, 'Save Racking', 'Simpan Racking Berhasil - P/29 - I-A2', 'success', 'plus', 1, 1, 1, '2023-01-20 10:23:52', '2023-01-20 10:23:52'),
(731, 'Add Rack Warehouse', 'Tambah Rack pada I-D5', 'success', 'plus', 1, 1, 1, '2023-01-20 10:24:26', '2023-01-20 10:24:26'),
(732, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMAB.ELM.9999/200123/GB/2', 'success', 'plus', 1, 1, 1, '2023-01-20 10:24:58', '2023-01-20 10:24:58'),
(733, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMAB.ELM.9999/200123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-20 10:25:26', '2023-01-20 10:25:26'),
(734, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMSS.ELM.9999/200123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-20 10:25:33', '2023-01-20 10:25:33'),
(735, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMSHL.ELM.9999/190123/GB/2', 'success', 'plus', 1, 1, 1, '2023-01-20 10:25:42', '2023-01-20 10:25:42'),
(736, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMSHL.ELM.9999/190123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-20 10:25:45', '2023-01-20 10:25:45'),
(737, 'Add Rack Warehouse', 'Tambah Rack pada IV-E5', 'success', 'plus', 1, 1, 1, '2023-01-20 10:28:12', '2023-01-20 10:28:12'),
(738, 'Save Racking', 'Simpan Racking Berhasil - P/27 - IV-E5', 'success', 'plus', 1, 1, 1, '2023-01-20 10:28:23', '2023-01-20 10:28:23'),
(739, 'Delete Racking', 'Hapus Racking Berhasil  - P/27 - IV-E5', 'danger', 'trash', 1, 1, 1, '2023-01-20 10:28:54', '2023-01-20 10:28:54'),
(740, 'Add Share Line', 'Tambah Share Line - X.NMSA.ELM.9999', 'success', 'plus', 1, 1, 1, '2023-01-20 10:47:21', '2023-01-20 10:47:21'),
(741, 'Delete Share Line', 'Hapus Share Line Berhasil - Line B, Label X.NMSA.ELM.9999', 'danger', 'trash', 1, 1, 1, '2023-01-20 10:47:25', '2023-01-20 10:47:25'),
(742, 'Save Sample', 'Simpan Sample Berhasil - 2 - 1970-01-01', 'success', 'plus', 1, 1, 1, '2023-01-20 10:55:31', '2023-01-20 10:55:31'),
(743, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:56:27', '2023-01-20 10:56:27'),
(744, 'Reset Detail Sample', 'Reset Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:56:28', '2023-01-20 10:56:28'),
(745, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:56:31', '2023-01-20 10:56:31'),
(746, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:56:34', '2023-01-20 10:56:34'),
(747, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:56:37', '2023-01-20 10:56:37'),
(748, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:56:39', '2023-01-20 10:56:39'),
(749, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSHL.ELM.9999/140123/Ai.2/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:56:41', '2023-01-20 10:56:41'),
(750, 'Add Pallet Production', 'Tambah Pallet pada P/30', 'success', 'plus', 1, 1, 1, '2023-01-20 10:57:04', '2023-01-20 10:57:04'),
(751, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - 2023-01-20 - Shift 2 - P/30 - Developer', 'success', 'plus', 1, 1, 1, '2023-01-20 10:57:17', '2023-01-20 10:57:17'),
(752, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/1', 'success', 'plus', 1, 1, 1, '2023-01-20 10:59:13', '2023-01-20 10:59:13'),
(753, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/2', 'success', 'plus', 1, 1, 1, '2023-01-20 10:59:18', '2023-01-20 10:59:18'),
(754, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:59:22', '2023-01-20 10:59:22'),
(755, 'Reset Detail Metal Detector', 'Reset Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:59:24', '2023-01-20 10:59:24'),
(756, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:59:28', '2023-01-20 10:59:28'),
(757, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/1', 'success', 'plus', 1, 1, 1, '2023-01-20 10:59:40', '2023-01-20 10:59:40'),
(758, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/2', 'success', 'plus', 1, 1, 1, '2023-01-20 10:59:44', '2023-01-20 10:59:44'),
(759, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/140123/Ai.2/1', 'success', 'plus', 1, 1, 1, '2023-01-20 10:59:51', '2023-01-20 10:59:51'),
(760, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:59:55', '2023-01-20 10:59:55'),
(761, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 10:59:58', '2023-01-20 10:59:58'),
(762, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 11:00:02', '2023-01-20 11:00:02'),
(763, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/140123/Ai.2/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 11:00:05', '2023-01-20 11:00:05'),
(764, 'Save Rapid Test', 'Simpan Rapid Test Berhasil - 2023-01-20 - P/30', 'success', 'plus', 1, 1, 1, '2023-01-20 11:00:15', '2023-01-20 11:00:15'),
(765, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/1', 'success', 'plus', 1, 1, 1, '2023-01-20 11:00:25', '2023-01-20 11:00:25'),
(766, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/2', 'success', 'plus', 1, 1, 1, '2023-01-20 11:00:47', '2023-01-20 11:00:47'),
(767, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 11:01:31', '2023-01-20 11:01:31'),
(768, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 11:01:37', '2023-01-20 11:01:37'),
(769, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 11:01:43', '2023-01-20 11:01:43'),
(770, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/1 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 11:01:53', '2023-01-20 11:01:53'),
(771, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/1 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 11:01:56', '2023-01-20 11:01:56'),
(772, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/1 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 11:01:59', '2023-01-20 11:01:59'),
(773, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 11:02:02', '2023-01-20 11:02:02'),
(774, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 11:02:07', '2023-01-20 11:02:07'),
(775, 'Save Racking', 'Simpan Racking Berhasil - P/30 - IV-E5', 'success', 'plus', 1, 1, 1, '2023-01-20 13:50:44', '2023-01-20 13:50:44'),
(776, 'Save Racking', 'Simpan Racking Berhasil - P/27 - I-D5', 'success', 'plus', 1, 1, 1, '2023-01-20 13:51:17', '2023-01-20 13:51:17'),
(777, 'Delete Racking', 'Hapus Racking Berhasil  - P/27 - I-D5', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:51:32', '2023-01-20 13:51:32'),
(778, 'Delete Racking', 'Hapus Racking Berhasil  - P/30 - IV-E5', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:51:35', '2023-01-20 13:51:35'),
(779, 'Save Racking', 'Simpan Racking Berhasil - P/30 - IV-E5', 'success', 'plus', 1, 1, 1, '2023-01-20 13:52:21', '2023-01-20 13:52:21'),
(780, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMSHL.ELM.9999/190123/GB/2 dari P/29 ke P/30', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:52:33', '2023-01-20 13:52:33'),
(781, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMSHL.ELM.9999/190123/GB/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:54:38', '2023-01-20 13:54:38'),
(782, 'Delete Racking', 'Hapus Racking Berhasil  - P/30 - IV-E5', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:54:46', '2023-01-20 13:54:46'),
(783, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/200123/GB/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:54:51', '2023-01-20 13:54:51'),
(784, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/200123/GB/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:54:51', '2023-01-20 13:54:51'),
(785, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMSS.ELM.9999/200123/GB/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:54:51', '2023-01-20 13:54:51'),
(786, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMSHL.ELM.9999/190123/GB/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:54:51', '2023-01-20 13:54:51'),
(787, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMSHL.ELM.9999/140123/Ai.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:54:58', '2023-01-20 13:54:58'),
(788, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMSHL.ELM.9999/140123/Bi.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:54:58', '2023-01-20 13:54:58'),
(789, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:55:04', '2023-01-20 13:55:04'),
(790, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:55:04', '2023-01-20 13:55:04'),
(791, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:55:04', '2023-01-20 13:55:04'),
(792, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:55:04', '2023-01-20 13:55:04'),
(793, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:55:12', '2023-01-20 13:55:12'),
(794, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:55:12', '2023-01-20 13:55:12'),
(795, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:55:12', '2023-01-20 13:55:12'),
(796, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:55:12', '2023-01-20 13:55:12'),
(797, 'Delete Racking', 'Hapus Racking Berhasil  - P/26 - III-D4', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:55:17', '2023-01-20 13:55:17'),
(798, 'Delete Racking', 'Hapus Racking Berhasil  - P/3 - II-F1', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:55:20', '2023-01-20 13:55:20'),
(799, 'Delete Racking', 'Hapus Racking Berhasil  - P/28 - I-A2', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:55:22', '2023-01-20 13:55:22'),
(800, 'Delete Racking', 'Hapus Racking Berhasil  - P/29 - I-A2', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:55:24', '2023-01-20 13:55:24'),
(801, 'Delete Detail Rapid Test', 'Hapus Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:55:36', '2023-01-20 13:55:36'),
(802, 'Delete Detail Rapid Test', 'Hapus Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:55:36', '2023-01-20 13:55:36'),
(803, 'Delete Detail Rapid Test', 'Hapus Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/200123/GB/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:55:42', '2023-01-20 13:55:42'),
(804, 'Delete Detail Rapid Test', 'Hapus Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/200123/GB/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:55:42', '2023-01-20 13:55:42'),
(805, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/200123/GB/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:55:52', '2023-01-20 13:55:52'),
(806, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/200123/GB/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:55:54', '2023-01-20 13:55:54'),
(807, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/200123/GB/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:56:01', '2023-01-20 13:56:01'),
(808, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/200123/GB/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:56:03', '2023-01-20 13:56:03'),
(809, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/200123/GB/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:56:05', '2023-01-20 13:56:05'),
(810, 'Delete Detail Rapid Test', 'Hapus Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/200123/GB/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:56:08', '2023-01-20 13:56:08'),
(811, 'Delete Rapid Test', 'Hapus Rapid Test Berhasil - 2023-01-20 - P/29', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:56:15', '2023-01-20 13:56:15'),
(812, 'Delete Rapid Test', 'Hapus Rapid Test Berhasil - 2023-01-20 - P/30', 'danger', 'trash', 1, 1, 1, '2023-01-20 13:56:17', '2023-01-20 13:56:17'),
(813, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:56:26', '2023-01-20 13:56:26'),
(814, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:56:49', '2023-01-20 13:56:49'),
(815, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:56:51', '2023-01-20 13:56:51'),
(816, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:57:02', '2023-01-20 13:57:02'),
(817, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:57:06', '2023-01-20 13:57:06'),
(818, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:57:10', '2023-01-20 13:57:10'),
(819, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:57:12', '2023-01-20 13:57:12'),
(820, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:57:14', '2023-01-20 13:57:14'),
(821, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:57:20', '2023-01-20 13:57:20'),
(822, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:57:23', '2023-01-20 13:57:23'),
(823, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:57:28', '2023-01-20 13:57:28'),
(824, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:57:38', '2023-01-20 13:57:38'),
(825, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:57:48', '2023-01-20 13:57:48'),
(826, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:57:55', '2023-01-20 13:57:55'),
(827, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:57:57', '2023-01-20 13:57:57'),
(828, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:58:07', '2023-01-20 13:58:07'),
(829, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:58:12', '2023-01-20 13:58:12'),
(830, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:58:15', '2023-01-20 13:58:15'),
(831, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:58:18', '2023-01-20 13:58:18'),
(832, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:58:25', '2023-01-20 13:58:25'),
(833, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:58:28', '2023-01-20 13:58:28'),
(834, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:58:30', '2023-01-20 13:58:30'),
(835, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:58:36', '2023-01-20 13:58:36'),
(836, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:58:41', '2023-01-20 13:58:41'),
(837, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:59:02', '2023-01-20 13:59:02'),
(838, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:59:14', '2023-01-20 13:59:14'),
(839, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2', 'warning', 'edit', 1, 1, 1, '2023-01-20 13:59:36', '2023-01-20 13:59:36'),
(840, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 14:00:05', '2023-01-20 14:00:05'),
(841, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 14:00:09', '2023-01-20 14:00:09'),
(842, 'Delete Detail Rapid Test', 'Hapus Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:00:47', '2023-01-20 14:00:47'),
(843, 'Delete Detail Rapid Test', 'Hapus Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:00:47', '2023-01-20 14:00:47'),
(844, 'Delete Detail Rapid Test', 'Hapus Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:00:47', '2023-01-20 14:00:47'),
(845, 'Delete Detail Rapid Test', 'Hapus Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:00:47', '2023-01-20 14:00:47'),
(846, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 14:00:54', '2023-01-20 14:00:54'),
(847, 'Delete Detail Rapid Test', 'Hapus Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:00:58', '2023-01-20 14:00:58'),
(848, 'Delete Detail Rapid Test', 'Hapus Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:00:58', '2023-01-20 14:00:58'),
(849, 'Delete Detail Rapid Test', 'Hapus Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:00:58', '2023-01-20 14:00:58'),
(850, 'Delete Detail Rapid Test', 'Hapus Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:00:58', '2023-01-20 14:00:58'),
(851, 'Delete Rapid Test', 'Hapus Rapid Test Berhasil - 2023-01-20 - P/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:02', '2023-01-20 14:01:02'),
(852, 'Delete Rapid Test', 'Hapus Rapid Test Berhasil - 2023-01-20 - P/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:04', '2023-01-20 14:01:04'),
(853, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:16', '2023-01-20 14:01:16'),
(854, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:16', '2023-01-20 14:01:16'),
(855, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:16', '2023-01-20 14:01:16'),
(856, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:16', '2023-01-20 14:01:16'),
(857, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/140123/Ai.2/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:16', '2023-01-20 14:01:16'),
(858, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/190123/GB/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:21', '2023-01-20 14:01:21'),
(859, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/190123/GB/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:21', '2023-01-20 14:01:21'),
(860, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/200123/GB/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:21', '2023-01-20 14:01:21'),
(861, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/200123/GB/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:21', '2023-01-20 14:01:21'),
(862, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/200123/GB/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:21', '2023-01-20 14:01:21'),
(863, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:28', '2023-01-20 14:01:28'),
(864, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:28', '2023-01-20 14:01:28'),
(865, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:28', '2023-01-20 14:01:28'),
(866, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/140123/Ai.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:28', '2023-01-20 14:01:28'),
(867, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/140123/Bi.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:28', '2023-01-20 14:01:28'),
(868, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:28', '2023-01-20 14:01:28'),
(869, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:28', '2023-01-20 14:01:28'),
(870, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:28', '2023-01-20 14:01:28'),
(871, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:28', '2023-01-20 14:01:28'),
(872, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:28', '2023-01-20 14:01:28'),
(873, 'Delete Metal Detector', 'Hapus Metal Detector Berhasil - Shift 1 - P/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:32', '2023-01-20 14:01:32'),
(874, 'Delete Metal Detector', 'Hapus Metal Detector Berhasil - Shift 2 - P/29', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:35', '2023-01-20 14:01:35'),
(875, 'Delete Metal Detector', 'Hapus Metal Detector Berhasil - Shift 2 - P/30', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:37', '2023-01-20 14:01:37'),
(876, 'Delete Metal Detector', 'Hapus Metal Detector Berhasil - Shift 2 - P/28', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:01:41', '2023-01-20 14:01:41'),
(877, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - 2023-01-20 - Shift 1 - P/1 - Administrator', 'success', 'plus', 1, 1, 1, '2023-01-20 14:42:05', '2023-01-20 14:42:05'),
(878, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 14:43:07', '2023-01-20 14:43:07'),
(879, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 14:43:13', '2023-01-20 14:43:13'),
(880, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 14:43:18', '2023-01-20 14:43:18'),
(881, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 14:43:24', '2023-01-20 14:43:24'),
(882, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 14:43:36', '2023-01-20 14:43:36'),
(883, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 14:43:41', '2023-01-20 14:43:41'),
(884, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 14:43:48', '2023-01-20 14:43:48'),
(885, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 14:43:55', '2023-01-20 14:43:55');
INSERT INTO `histories` (`id`, `name_history`, `content_history`, `alert_history`, `action_history`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(886, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 14:44:00', '2023-01-20 14:44:00'),
(887, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 14:44:07', '2023-01-20 14:44:07'),
(888, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 14:44:13', '2023-01-20 14:44:13'),
(889, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 14:44:17', '2023-01-20 14:44:17'),
(890, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 14:44:22', '2023-01-20 14:44:22'),
(891, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 14:44:27', '2023-01-20 14:44:27'),
(892, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/140123/Ai.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 14:44:31', '2023-01-20 14:44:31'),
(893, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/140123/Bi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 14:44:35', '2023-01-20 14:44:35'),
(894, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 14:44:39', '2023-01-20 14:44:39'),
(895, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 14:44:43', '2023-01-20 14:44:43'),
(896, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 14:44:47', '2023-01-20 14:44:47'),
(897, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 14:44:51', '2023-01-20 14:44:51'),
(898, 'Save Rapid Test', 'Simpan Rapid Test Berhasil - 2023-01-20 - P/1', 'success', 'plus', 1, 1, 1, '2023-01-20 14:45:39', '2023-01-20 14:45:39'),
(899, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 14:45:47', '2023-01-20 14:45:47'),
(900, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 14:45:55', '2023-01-20 14:45:55'),
(901, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 14:46:03', '2023-01-20 14:46:03'),
(902, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 14:46:09', '2023-01-20 14:46:09'),
(903, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 14:46:21', '2023-01-20 14:46:21'),
(904, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'warning', 'edit', 1, 1, 1, '2023-01-20 14:46:25', '2023-01-20 14:46:25'),
(905, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 14:46:46', '2023-01-20 14:46:46'),
(906, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2', 'warning', 'edit', 1, 1, 1, '2023-01-20 14:46:48', '2023-01-20 14:46:48'),
(907, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 14:46:55', '2023-01-20 14:46:55'),
(908, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 14:46:58', '2023-01-20 14:46:58'),
(909, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 14:47:02', '2023-01-20 14:47:02'),
(910, 'Save Racking', 'Simpan Racking Berhasil - P/3 - I-A1', 'success', 'plus', 1, 1, 1, '2023-01-20 14:52:43', '2023-01-20 14:52:43'),
(911, 'Delete Racking', 'Hapus Racking Berhasil  - P/3 - I-A1', 'danger', 'trash', 1, 1, 1, '2023-01-20 14:52:59', '2023-01-20 14:52:59'),
(912, 'Save Racking', 'Simpan Racking Berhasil - P/3 - I-A2', 'success', 'plus', 1, 1, 1, '2023-01-20 14:53:26', '2023-01-20 14:53:26'),
(913, 'Delete Racking', 'Hapus Racking Berhasil  - P/3 - I-A2', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:00:07', '2023-01-20 15:00:07'),
(914, 'Save Racking', 'Simpan Racking Berhasil - P/3 - I-A2', 'success', 'plus', 1, 1, 1, '2023-01-20 15:00:15', '2023-01-20 15:00:15'),
(915, 'Delete Racking', 'Hapus Racking Berhasil  - P/3 - I-A2', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:00:18', '2023-01-20 15:00:18'),
(916, 'Save Racking', 'Simpan Racking Berhasil - P/3 - I-A1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:00:28', '2023-01-20 15:00:28'),
(917, 'Save Racking', 'Simpan Racking Berhasil - P/26 - I-A2', 'success', 'plus', 1, 1, 1, '2023-01-20 15:00:35', '2023-01-20 15:00:35'),
(918, 'Save Racking', 'Simpan Racking Berhasil - P/27 - I-A1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:00:42', '2023-01-20 15:00:42'),
(919, 'Delete Racking', 'Hapus Racking Berhasil  - P/27 - I-A1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:01:02', '2023-01-20 15:01:02'),
(920, 'Delete Racking', 'Hapus Racking Berhasil  - P/26 - I-A2', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:01:05', '2023-01-20 15:01:05'),
(921, 'Delete Racking', 'Hapus Racking Berhasil  - P/3 - I-A1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:01:07', '2023-01-20 15:01:07'),
(922, 'Save Racking', 'Simpan Racking Berhasil - P/1 - I-A1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:01:59', '2023-01-20 15:01:59'),
(923, 'Save Racking', 'Simpan Racking Berhasil - P/2 - I-A2', 'success', 'plus', 1, 1, 1, '2023-01-20 15:02:11', '2023-01-20 15:02:11'),
(924, 'Save Racking', 'Simpan Racking Berhasil - P/3 - I-B2', 'success', 'plus', 1, 1, 1, '2023-01-20 15:02:20', '2023-01-20 15:02:20'),
(925, 'Delete Racking', 'Hapus Racking Berhasil  - P/3 - I-B2', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:03:38', '2023-01-20 15:03:38'),
(926, 'Delete Racking', 'Hapus Racking Berhasil  - P/2 - I-A2', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:03:40', '2023-01-20 15:03:40'),
(927, 'Delete Racking', 'Hapus Racking Berhasil  - P/1 - I-A1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:03:42', '2023-01-20 15:03:42'),
(928, 'Save Racking', 'Simpan Racking Berhasil - P/3 - I-A1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:04:27', '2023-01-20 15:04:27'),
(929, 'Delete Racking', 'Hapus Racking Berhasil  - P/3 - I-A1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:04:47', '2023-01-20 15:04:47'),
(930, 'Save Racking', 'Simpan Racking Berhasil - P/2 - I-A1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:05:15', '2023-01-20 15:05:15'),
(931, 'Delete Racking', 'Hapus Racking Berhasil  - P/2 - I-A1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:05:19', '2023-01-20 15:05:19'),
(932, 'Save Racking', 'Simpan Racking Berhasil - P/2 - I-A1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:05:34', '2023-01-20 15:05:34'),
(933, 'Delete Racking', 'Hapus Racking Berhasil  - P/2 - I-A1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:05:40', '2023-01-20 15:05:40'),
(934, 'Save Racking', 'Simpan Racking Berhasil - P/2 - I-A1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:05:52', '2023-01-20 15:05:52'),
(935, 'Delete Racking', 'Hapus Racking Berhasil  - P/2 - I-A1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:06:07', '2023-01-20 15:06:07'),
(936, 'Save Racking', 'Simpan Racking Berhasil - P/2 - I-A1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:06:20', '2023-01-20 15:06:20'),
(937, 'Delete Racking', 'Hapus Racking Berhasil  - P/2 - I-A1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:06:45', '2023-01-20 15:06:45'),
(938, 'Save Racking', 'Simpan Racking Berhasil - P/2 - II-F1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:07:04', '2023-01-20 15:07:04'),
(939, 'Delete Racking', 'Hapus Racking Berhasil  - P/2 - II-F1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:07:14', '2023-01-20 15:07:14'),
(940, 'Save Racking', 'Simpan Racking Berhasil - P/2 - I-C3', 'success', 'plus', 1, 1, 1, '2023-01-20 15:07:25', '2023-01-20 15:07:25'),
(941, 'Delete Racking', 'Hapus Racking Berhasil  - P/2 - I-C3', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:07:43', '2023-01-20 15:07:43'),
(942, 'Save Racking', 'Simpan Racking Berhasil - P/30 - IV-E5', 'success', 'plus', 1, 1, 1, '2023-01-20 15:08:15', '2023-01-20 15:08:15'),
(943, 'Delete Racking', 'Hapus Racking Berhasil  - P/30 - IV-E5', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:08:24', '2023-01-20 15:08:24'),
(944, 'Save Racking', 'Simpan Racking Berhasil - P/30 - IV-E5', 'success', 'plus', 1, 1, 1, '2023-01-20 15:08:54', '2023-01-20 15:08:54'),
(945, 'Delete Racking', 'Hapus Racking Berhasil  - P/30 - IV-E5', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:09:09', '2023-01-20 15:09:09'),
(946, 'Save Racking', 'Simpan Racking Berhasil - P/30 - IV-E5', 'success', 'plus', 1, 1, 1, '2023-01-20 15:09:18', '2023-01-20 15:09:18'),
(947, 'Delete Racking', 'Hapus Racking Berhasil  - P/30 - IV-E5', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:09:33', '2023-01-20 15:09:33'),
(948, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - 2023-01-20 - Shift 2 - P/2 - Developer', 'success', 'plus', 1, 1, 1, '2023-01-20 15:13:15', '2023-01-20 15:13:15'),
(949, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/190123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:13:48', '2023-01-20 15:13:48'),
(950, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/190123/GB/2', 'success', 'plus', 1, 1, 1, '2023-01-20 15:13:54', '2023-01-20 15:13:54'),
(951, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/200123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:13:59', '2023-01-20 15:13:59'),
(952, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/200123/GB/2', 'success', 'plus', 1, 1, 1, '2023-01-20 15:14:05', '2023-01-20 15:14:05'),
(953, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/200123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:14:10', '2023-01-20 15:14:10'),
(954, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/190123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:14:20', '2023-01-20 15:14:20'),
(955, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/190123/GB/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:14:25', '2023-01-20 15:14:25'),
(956, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/200123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:14:28', '2023-01-20 15:14:28'),
(957, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/200123/GB/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:14:31', '2023-01-20 15:14:31'),
(958, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/200123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:14:34', '2023-01-20 15:14:34'),
(959, 'Save Rapid Test', 'Simpan Rapid Test Berhasil - 2023-01-20 - P/2', 'success', 'plus', 1, 1, 1, '2023-01-20 15:14:51', '2023-01-20 15:14:51'),
(960, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/200123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:15:34', '2023-01-20 15:15:34'),
(961, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/200123/GB/2', 'success', 'plus', 1, 1, 1, '2023-01-20 15:15:40', '2023-01-20 15:15:40'),
(962, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/200123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:15:46', '2023-01-20 15:15:46'),
(963, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/200123/GB/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:19:45', '2023-01-20 15:19:45'),
(964, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMAB.ELM.9999/200123/GB/2', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:19:49', '2023-01-20 15:19:49'),
(965, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/200123/GB/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:19:51', '2023-01-20 15:19:51'),
(966, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMSS.ELM.9999/200123/GB/1 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:19:57', '2023-01-20 15:19:57'),
(967, 'Save Racking', 'Simpan Racking Berhasil - P/1 - I-A1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:20:20', '2023-01-20 15:20:20'),
(968, 'Delete Racking', 'Hapus Racking Berhasil  - P/1 - I-A1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:20:53', '2023-01-20 15:20:53'),
(969, 'Save Racking', 'Simpan Racking Berhasil - P/1 - I-A1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:21:14', '2023-01-20 15:21:14'),
(970, 'Save Racking', 'Simpan Racking Berhasil - P/3 - I-A2', 'success', 'plus', 1, 1, 1, '2023-01-20 15:21:27', '2023-01-20 15:21:27'),
(971, 'Save Racking', 'Simpan Racking Berhasil - P/26 - I-C3', 'success', 'plus', 1, 1, 1, '2023-01-20 15:21:37', '2023-01-20 15:21:37'),
(972, 'Save Racking', 'Simpan Racking Berhasil - P/27 - II-F1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:21:45', '2023-01-20 15:21:45'),
(973, 'Save Racking', 'Simpan Racking Berhasil - P/28 - III-D4', 'success', 'plus', 1, 1, 1, '2023-01-20 15:21:49', '2023-01-20 15:21:49'),
(974, 'Save Racking', 'Simpan Racking Berhasil - P/29 - I-D5', 'success', 'plus', 1, 1, 1, '2023-01-20 15:21:54', '2023-01-20 15:21:54'),
(975, 'Save Racking', 'Simpan Racking Berhasil - P/30 - IV-E5', 'success', 'plus', 1, 1, 1, '2023-01-20 15:22:00', '2023-01-20 15:22:00'),
(976, 'Delete Racking', 'Hapus Racking Berhasil  - P/30 - IV-E5', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:22:51', '2023-01-20 15:22:51'),
(977, 'Delete Racking', 'Hapus Racking Berhasil  - P/29 - I-D5', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:23:35', '2023-01-20 15:23:35'),
(978, 'Delete Racking', 'Hapus Racking Berhasil  - P/28 - III-D4', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:23:37', '2023-01-20 15:23:37'),
(979, 'Delete Racking', 'Hapus Racking Berhasil  - P/27 - II-F1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:23:40', '2023-01-20 15:23:40'),
(980, 'Delete Racking', 'Hapus Racking Berhasil  - P/26 - I-C3', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:23:42', '2023-01-20 15:23:42'),
(981, 'Delete Racking', 'Hapus Racking Berhasil  - P/3 - I-A2', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:25:01', '2023-01-20 15:25:01'),
(982, 'Delete Racking', 'Hapus Racking Berhasil  - P/1 - I-A1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:25:03', '2023-01-20 15:25:03'),
(983, 'Save Racking', 'Simpan Racking Berhasil - P/1 - I-A1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:33:49', '2023-01-20 15:33:49'),
(984, 'Delete Racking', 'Hapus Racking Berhasil  - P/1 - I-A1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:33:54', '2023-01-20 15:33:54'),
(985, 'Save Racking', 'Simpan Racking Berhasil - P/1 - I-A1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:34:00', '2023-01-20 15:34:00'),
(986, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:34:27', '2023-01-20 15:34:27'),
(987, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 15:34:34', '2023-01-20 15:34:34'),
(988, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:34:42', '2023-01-20 15:34:42'),
(989, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 15:34:48', '2023-01-20 15:34:48'),
(990, 'Save Racking', 'Simpan Racking Berhasil - P/2 - I-A2', 'success', 'plus', 1, 1, 1, '2023-01-20 15:35:24', '2023-01-20 15:35:24'),
(991, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMSS.ELM.9999/140123/Ai.1/1 dari P/1 ke P/2', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:36:11', '2023-01-20 15:36:11'),
(992, 'Save Racking', 'Simpan Racking Berhasil - P/3 - I-B2', 'success', 'plus', 1, 1, 1, '2023-01-20 15:36:26', '2023-01-20 15:36:26'),
(993, 'Delete Racking', 'Hapus Racking Berhasil  - P/3 - I-B2', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:36:30', '2023-01-20 15:36:30'),
(994, 'Save Racking', 'Simpan Racking Berhasil - P/3 - I-B2', 'success', 'plus', 1, 1, 1, '2023-01-20 15:36:36', '2023-01-20 15:36:36'),
(995, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMSS.ELM.9999/140123/Ai.1/1 dari P/1 ke P/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:37:09', '2023-01-20 15:37:09'),
(996, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMSS.ELM.9999/140123/Ai.1/1 dari P/1 ke P/2', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:37:24', '2023-01-20 15:37:24'),
(997, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:38:06', '2023-01-20 15:38:06'),
(998, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMAB.ELM.9999/140123/Ai.1/1 dari P/3 ke P/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:38:15', '2023-01-20 15:38:15'),
(999, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMAB.ELM.9999/140123/Ai.1/1 dari P/3 ke P/2', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:38:37', '2023-01-20 15:38:37'),
(1000, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMAB.ELM.9999/140123/Ai.1/1 dari P/3 ke P/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:39:10', '2023-01-20 15:39:10'),
(1001, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMSS.ELM.9999/140123/Ai.1/1 dari P/1 ke P/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:39:23', '2023-01-20 15:39:23'),
(1002, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMSS.ELM.9999/140123/Ai.1/2 dari P/1 ke P/2', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:39:54', '2023-01-20 15:39:54'),
(1003, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMSS.ELM.9999/140123/Ai.1/2 dari P/1 ke P/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:40:36', '2023-01-20 15:40:36'),
(1004, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:40:47', '2023-01-20 15:40:47'),
(1005, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:40:47', '2023-01-20 15:40:47'),
(1006, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:40:47', '2023-01-20 15:40:47'),
(1007, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:40:47', '2023-01-20 15:40:47'),
(1008, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:40:47', '2023-01-20 15:40:47'),
(1009, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:40:56', '2023-01-20 15:40:56'),
(1010, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 15:41:07', '2023-01-20 15:41:07'),
(1011, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:41:14', '2023-01-20 15:41:14'),
(1012, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMAB.ELM.9999/140123/Ai.1/1 dari P/1 ke P/2', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:41:25', '2023-01-20 15:41:25'),
(1013, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMAB.ELM.9999/140123/Ai.1/1 dari P/1 ke P/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:41:43', '2023-01-20 15:41:43'),
(1014, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:41:51', '2023-01-20 15:41:51'),
(1015, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:42:01', '2023-01-20 15:42:01'),
(1016, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:42:13', '2023-01-20 15:42:13'),
(1017, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:42:13', '2023-01-20 15:42:13'),
(1018, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:42:13', '2023-01-20 15:42:13'),
(1019, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:42:18', '2023-01-20 15:42:18'),
(1020, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 15:42:24', '2023-01-20 15:42:24'),
(1021, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:42:30', '2023-01-20 15:42:30'),
(1022, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:42:49', '2023-01-20 15:42:49'),
(1023, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:42:49', '2023-01-20 15:42:49'),
(1024, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:42:49', '2023-01-20 15:42:49'),
(1025, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:42:53', '2023-01-20 15:42:53'),
(1026, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 15:43:00', '2023-01-20 15:43:00'),
(1027, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:43:05', '2023-01-20 15:43:05'),
(1028, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMAB.ELM.9999/140123/Bi.1/1 dari P/3 ke P/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:43:10', '2023-01-20 15:43:10'),
(1029, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:45:07', '2023-01-20 15:45:07'),
(1030, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:45:07', '2023-01-20 15:45:07'),
(1031, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:45:17', '2023-01-20 15:45:17'),
(1032, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:46:02', '2023-01-20 15:46:02'),
(1033, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 15:46:09', '2023-01-20 15:46:09'),
(1034, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:46:15', '2023-01-20 15:46:15'),
(1035, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 15:46:20', '2023-01-20 15:46:20'),
(1036, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMAB.ELM.9999/140123/Ai.1/1 dari P/1 ke P/2', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:46:40', '2023-01-20 15:46:40'),
(1037, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMAB.ELM.9999/140123/Ai.1/2 dari P/1 ke P/2', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:46:55', '2023-01-20 15:46:55'),
(1038, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMAB.ELM.9999/140123/Ai.1/1 dari P/1 ke P/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:47:06', '2023-01-20 15:47:06'),
(1039, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMAB.ELM.9999/140123/Ai.1/2 dari P/1 ke P/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:47:09', '2023-01-20 15:47:09'),
(1040, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:47:40', '2023-01-20 15:47:40'),
(1041, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:47:40', '2023-01-20 15:47:40'),
(1042, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:47:40', '2023-01-20 15:47:40'),
(1043, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:47:40', '2023-01-20 15:47:40'),
(1044, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 15:47:47', '2023-01-20 15:47:47'),
(1045, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:47:53', '2023-01-20 15:47:53'),
(1046, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMAB.ELM.9999/140123/Bi.1/2 dari P/3 ke P/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:47:56', '2023-01-20 15:47:56'),
(1047, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMAB.ELM.9999/140123/Bi.1/1 dari P/3 ke P/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:48:01', '2023-01-20 15:48:01'),
(1048, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMAB.ELM.9999/140123/Bi.1/2 dari P/3 ke P/2', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:48:09', '2023-01-20 15:48:09'),
(1049, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMAB.ELM.9999/140123/Bi.1/2 dari P/3 ke P/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:49:30', '2023-01-20 15:49:30'),
(1050, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:50:01', '2023-01-20 15:50:01'),
(1051, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:50:01', '2023-01-20 15:50:01'),
(1052, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:50:18', '2023-01-20 15:50:18'),
(1053, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 15:50:22', '2023-01-20 15:50:22'),
(1054, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:50:37', '2023-01-20 15:50:37'),
(1055, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:50:37', '2023-01-20 15:50:37'),
(1056, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:50:47', '2023-01-20 15:50:47'),
(1057, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 15:50:50', '2023-01-20 15:50:50'),
(1058, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMAB.ELM.9999/140123/Bi.1/1 dari P/3 ke P/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:50:58', '2023-01-20 15:50:58'),
(1059, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:51:11', '2023-01-20 15:51:11'),
(1060, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-20 15:51:15', '2023-01-20 15:51:15'),
(1061, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:52:07', '2023-01-20 15:52:07'),
(1062, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/2', 'success', 'plus', 1, 1, 1, '2023-01-20 15:52:11', '2023-01-20 15:52:11'),
(1063, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMAB.ELM.9999/140123/Bi.1/1 dari P/1 ke P/3', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:52:15', '2023-01-20 15:52:15'),
(1064, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMAB.ELM.9999/140123/Bi.1/2 dari P/1 ke P/2', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:52:21', '2023-01-20 15:52:21'),
(1065, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMAB.ELM.9999/140123/Bi.1/2 dari P/1 ke P/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:52:32', '2023-01-20 15:52:32'),
(1066, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/1', 'success', 'plus', 1, 1, 1, '2023-01-20 15:53:33', '2023-01-20 15:53:33'),
(1067, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMAB.ELM.9999/140123/Ai.1/1 dari P/1 ke P/2', 'warning', 'edit', 1, 1, 1, '2023-01-20 15:54:11', '2023-01-20 15:54:11'),
(1068, 'Delete Detail Sample', 'Hapus Detail Sample Berhasil - Y.NMAB.ELM.9999/140123/Ai.2/1 - 2 Karung', 'danger', 'trash', 1, 1, 1, '2023-01-20 16:03:19', '2023-01-20 16:03:19'),
(1069, 'Delete Detail Sample', 'Hapus Detail Sample Berhasil - Y.NMSS.ELM.9999/140123/Ai.2/1 - 2 Karung', 'danger', 'trash', 1, 1, 1, '2023-01-20 16:03:19', '2023-01-20 16:03:19'),
(1070, 'Delete Detail Sample', 'Hapus Detail Sample Berhasil - Y.NMSHL.ELM.9999/140123/Ai.2/1 - 1 Karung', 'danger', 'trash', 1, 1, 1, '2023-01-20 16:03:19', '2023-01-20 16:03:19'),
(1071, 'Add Supplier', 'Tambah Supplier: FATH - Elfath', 'success', 'plus', 1, 1, 1, '2023-01-20 16:13:44', '2023-01-20 16:13:44'),
(1072, 'Add Label', 'Tambah Label Berhasil - X.NMSA.FATH.1801', 'success', 'plus', 1, 1, 1, '2023-01-20 16:13:58', '2023-01-20 16:13:58'),
(1073, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.FATH.1801/1', 'success', 'plus', 1, 1, 1, '2023-01-20 16:14:21', '2023-01-20 16:14:21'),
(1074, 'Update Detail Label', 'Update Detail Label - X.NMSA.FATH.1801/1', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:14:25', '2023-01-20 16:14:25'),
(1075, 'Print Detail Label', 'Print Detail Label - X.NMSA.FATH.1801/1', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:14:26', '2023-01-20 16:14:26'),
(1076, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.FATH.1801/2', 'success', 'plus', 1, 1, 1, '2023-01-20 16:14:28', '2023-01-20 16:14:28'),
(1077, 'Update Detail Label', 'Update Detail Label - X.NMSA.FATH.1801/2', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:14:35', '2023-01-20 16:14:35'),
(1078, 'Print Detail Label', 'Print Detail Label - X.NMSA.FATH.1801/2', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:14:36', '2023-01-20 16:14:36'),
(1079, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.FATH.1801/3', 'success', 'plus', 1, 1, 1, '2023-01-20 16:14:37', '2023-01-20 16:14:37'),
(1080, 'Update Detail Label', 'Update Detail Label - X.NMSA.FATH.1801/3', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:14:39', '2023-01-20 16:14:39'),
(1081, 'Print Detail Label', 'Print Detail Label - X.NMSA.FATH.1801/3', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:14:39', '2023-01-20 16:14:39'),
(1082, 'Add Transfer Production', 'Tambah Transfer Produksi. X.NMSA.FATH.1801 - 2023-01-20', 'success', 'plus', 1, 1, 1, '2023-01-20 16:14:53', '2023-01-20 16:14:53'),
(1083, 'Add Transfer Production', 'Tambah Transfer Produksi - X.NMSA.FATH.1801 - 1', 'success', 'plus', 1, 1, 1, '2023-01-20 16:15:37', '2023-01-20 16:15:37'),
(1084, 'Update Label Detail', 'Update Label Detail - X.NMSA.FATH.1801 - 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:15:37', '2023-01-20 16:15:37'),
(1085, 'Add Transfer Production', 'Tambah Transfer Produksi - X.NMSA.FATH.1801 - 2', 'success', 'plus', 1, 1, 1, '2023-01-20 16:15:46', '2023-01-20 16:15:46'),
(1086, 'Update Label Detail', 'Update Label Detail - X.NMSA.FATH.1801 - 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:15:46', '2023-01-20 16:15:46'),
(1087, 'Update Transfer Production', 'Update Transfer Produksi - X.NMSA.FATH.1801 - 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:15:52', '2023-01-20 16:15:52'),
(1088, 'Save Cracking', 'Simpan Cracking - X.NMSA.FATH.1801 - 1', 'success', 'plus', 1, 1, 1, '2023-01-20 16:15:52', '2023-01-20 16:15:52'),
(1089, 'Update Transfer Production', 'Update Transfer Produksi - X.NMSA.FATH.1801 - 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:16:11', '2023-01-20 16:16:11'),
(1090, 'Save Cracking', 'Simpan Cracking - X.NMSA.FATH.1801 - 2', 'success', 'plus', 1, 1, 1, '2023-01-20 16:16:11', '2023-01-20 16:16:11'),
(1091, 'Update Cracking Without Save', 'Update Tanpa Cracking - X.NMSA.FATH.1801', 'danger', 'trash', 1, 1, 1, '2023-01-20 16:16:22', '2023-01-20 16:16:22'),
(1092, 'Add Share Line', 'Tambah Share Line - X.NMSA.FATH.1801', 'success', 'plus', 1, 1, 1, '2023-01-20 16:16:43', '2023-01-20 16:16:43'),
(1093, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.1801 - 1 - Nutmeg Abcd', 'success', 'plus', 1, 1, 1, '2023-01-20 16:17:21', '2023-01-20 16:17:21'),
(1094, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.1801 - 1 - Nutmeg Ss', 'success', 'plus', 1, 1, 1, '2023-01-20 16:17:21', '2023-01-20 16:17:21'),
(1095, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.1801 - 1 - Nutmeg Bwp', 'success', 'plus', 1, 1, 1, '2023-01-20 16:17:21', '2023-01-20 16:17:21'),
(1096, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.1801 - 1 - Shell Of Nutmeg', 'success', 'plus', 1, 1, 1, '2023-01-20 16:17:21', '2023-01-20 16:17:21'),
(1097, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.1801 - 1 - Nutmeg 80-85', 'success', 'plus', 1, 1, 1, '2023-01-20 16:17:21', '2023-01-20 16:17:21'),
(1098, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.1801 - 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:17:21', '2023-01-20 16:17:21'),
(1099, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.1801 - 1 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-20 16:17:28', '2023-01-20 16:17:28'),
(1100, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.1801 - 1 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-20 16:17:28', '2023-01-20 16:17:28'),
(1101, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.1801 - 1 - Debu Shell', 'success', 'plus', 1, 1, 1, '2023-01-20 16:17:28', '2023-01-20 16:17:28'),
(1102, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.1801 - 1 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2023-01-20 16:17:28', '2023-01-20 16:17:28'),
(1103, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.1801 - 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:17:28', '2023-01-20 16:17:28'),
(1104, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.1801 - 1 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:17:59', '2023-01-20 16:17:59'),
(1105, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.1801 - 1 - Shell Of Nutmeg', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:18:14', '2023-01-20 16:18:14'),
(1106, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.1801 - 1 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:18:28', '2023-01-20 16:18:28'),
(1107, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.1801 - 1 - Nutmeg 80-85', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:18:41', '2023-01-20 16:18:41'),
(1108, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.1801 - 1 - Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:19:02', '2023-01-20 16:19:02'),
(1109, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.1801 - 1 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:19:18', '2023-01-20 16:19:18'),
(1110, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.1801 - 1 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:19:21', '2023-01-20 16:19:21'),
(1111, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.1801 - 1 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:19:26', '2023-01-20 16:19:26'),
(1112, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.1801 - 1 - Debu Shell', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:19:36', '2023-01-20 16:19:36'),
(1113, 'Add Share Line', 'Tambah Share Line - X.NMSA.FATH.1801', 'success', 'plus', 1, 1, 1, '2023-01-20 16:20:00', '2023-01-20 16:20:00'),
(1114, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.1801 - 2 - Nutmeg Abcd', 'success', 'plus', 1, 1, 1, '2023-01-20 16:20:13', '2023-01-20 16:20:13'),
(1115, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.1801 - 2 - Nutmeg Ss', 'success', 'plus', 1, 1, 1, '2023-01-20 16:20:13', '2023-01-20 16:20:13'),
(1116, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.1801 - 2 - Nutmeg Bwp', 'success', 'plus', 1, 1, 1, '2023-01-20 16:20:13', '2023-01-20 16:20:13'),
(1117, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.1801 - 2 - Nutmeg 80-85', 'success', 'plus', 1, 1, 1, '2023-01-20 16:20:13', '2023-01-20 16:20:13'),
(1118, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.1801 - 2 - Shell Of Nutmeg', 'success', 'plus', 1, 1, 1, '2023-01-20 16:20:13', '2023-01-20 16:20:13'),
(1119, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.1801 - 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:20:13', '2023-01-20 16:20:13'),
(1120, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.1801 - 1 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-20 16:20:19', '2023-01-20 16:20:19'),
(1121, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.1801 - 1 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-20 16:20:19', '2023-01-20 16:20:19'),
(1122, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.1801 - 1 - Debu Shell', 'success', 'plus', 1, 1, 1, '2023-01-20 16:20:19', '2023-01-20 16:20:19'),
(1123, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.1801 - 1 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2023-01-20 16:20:19', '2023-01-20 16:20:19'),
(1124, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.1801 - 1', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:20:19', '2023-01-20 16:20:19'),
(1125, 'Add Cutting Finish', 'Tambah Cutting Finish - X.NMSA.FATH.1801 - 1 - Nutmeg Bwp', 'success', 'plus', 1, 1, 1, '2023-01-20 16:20:37', '2023-01-20 16:20:37'),
(1126, 'Update Sorting Finish', 'Update Sortir Finish - X.NMSA.FATH.1801 - 1 - Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:20:37', '2023-01-20 16:20:37'),
(1127, 'Save Cutting Finish', 'Simpan Cutting Finish Berhasil - X.NMSA.FATH.1801 - 1 - Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:20:43', '2023-01-20 16:20:43'),
(1128, 'Save Cutting Reject', 'Simpan Cutting Reject Berhasil - X.NMSA.FATH.1801 - 1 - Jamur Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:20:46', '2023-01-20 16:20:46'),
(1129, 'Save Cutting Jamur', 'Simpan Cutting Jamur Berhasil - X.NMSA.FATH.1801 - 1 - Debu Ayakan Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:21:00', '2023-01-20 16:21:00'),
(1130, 'Save Cutting Tracing', 'Simpan Cutting Produk Baru Berhasil - X.NMSA.FATH.1801 - 1 - Nutmeg Broken', 'success', 'plus', 1, 1, 1, '2023-01-20 16:21:12', '2023-01-20 16:21:12'),
(1131, 'Update Cutting Old Finish Product', 'Update Cutting Produk Finish Lama Berhasil - X.NMSA.FATH.1801 - 1 - Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:21:12', '2023-01-20 16:21:12'),
(1132, 'Update Cutting Old Reject Product', 'Update Cutting Produk Reject Lama Berhasil - X.NMSA.FATH.1801 - 1 - 0', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:21:12', '2023-01-20 16:21:12'),
(1133, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.1801 - 2 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:22:17', '2023-01-20 16:22:17'),
(1134, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.1801 - 2 - Nutmeg 80-85', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:22:35', '2023-01-20 16:22:35'),
(1135, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.1801 - 2 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:23:00', '2023-01-20 16:23:00'),
(1136, 'Delete Sortir', 'Delete Sortir - X.NMSA.FATH.1801 - 1 - Jamur Abcd Visual', 'danger', 'trash', 1, 1, 1, '2023-01-20 16:23:19', '2023-01-20 16:23:19'),
(1137, 'Delete Sortir', 'Delete Sortir - X.NMSA.FATH.1801 - 1 - Jamur Ss Visual', 'danger', 'trash', 1, 1, 1, '2023-01-20 16:23:21', '2023-01-20 16:23:21'),
(1138, 'Delete Sortir', 'Delete Sortir - X.NMSA.FATH.1801 - 1 - Debu Shell', 'danger', 'trash', 1, 1, 1, '2023-01-20 16:23:22', '2023-01-20 16:23:22'),
(1139, 'Delete Sortir', 'Delete Sortir - X.NMSA.FATH.1801 - 1 - Kulit Tempel', 'danger', 'trash', 1, 1, 1, '2023-01-20 16:23:24', '2023-01-20 16:23:24'),
(1140, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.1801 - 2 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-20 16:23:32', '2023-01-20 16:23:32'),
(1141, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.1801 - 2 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-20 16:23:32', '2023-01-20 16:23:32'),
(1142, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.1801 - 2 - Debu Shell', 'success', 'plus', 1, 1, 1, '2023-01-20 16:23:32', '2023-01-20 16:23:32'),
(1143, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.1801 - 2 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2023-01-20 16:23:32', '2023-01-20 16:23:32'),
(1144, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.1801 - 2', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:23:32', '2023-01-20 16:23:32'),
(1145, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.1801 - 2 - Shell Of Nutmeg', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:23:48', '2023-01-20 16:23:48'),
(1146, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.1801 - 2 - Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:24:13', '2023-01-20 16:24:13'),
(1147, 'Add Cutting Finish', 'Tambah Cutting Finish - X.NMSA.FATH.1801 - 2 - Nutmeg Bwp', 'success', 'plus', 1, 1, 1, '2023-01-20 16:24:18', '2023-01-20 16:24:18'),
(1148, 'Update Sorting Finish', 'Update Sortir Finish - X.NMSA.FATH.1801 - 2 - Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:24:18', '2023-01-20 16:24:18'),
(1149, 'Save Cutting Finish', 'Simpan Cutting Finish Berhasil - X.NMSA.FATH.1801 - 2 - Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:24:31', '2023-01-20 16:24:31'),
(1150, 'Save Cutting Reject', 'Simpan Cutting Reject Berhasil - X.NMSA.FATH.1801 - 2 - Jamur Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:24:35', '2023-01-20 16:24:35'),
(1151, 'Save Cutting Jamur', 'Simpan Cutting Jamur Berhasil - X.NMSA.FATH.1801 - 2 - Debu Ayakan Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:24:38', '2023-01-20 16:24:38'),
(1152, 'Save Cutting Tracing', 'Simpan Cutting Produk Baru Berhasil - X.NMSA.FATH.1801 - 2 - Nutmeg Broken', 'success', 'plus', 1, 1, 1, '2023-01-20 16:24:46', '2023-01-20 16:24:46'),
(1153, 'Update Cutting Old Finish Product', 'Update Cutting Produk Finish Lama Berhasil - X.NMSA.FATH.1801 - 2 - Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:24:46', '2023-01-20 16:24:46'),
(1154, 'Update Cutting Old Reject Product', 'Update Cutting Produk Reject Lama Berhasil - X.NMSA.FATH.1801 - 2 - 0', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:24:46', '2023-01-20 16:24:46'),
(1155, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.1801 - 2 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:24:58', '2023-01-20 16:24:58'),
(1156, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.1801 - 2 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:25:02', '2023-01-20 16:25:02'),
(1157, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.1801 - 2 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:33:04', '2023-01-20 16:33:04'),
(1158, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.1801 - 2 - Debu Shell', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:33:07', '2023-01-20 16:33:07'),
(1159, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Jamur Nutmeg Bwp - X.NMSA.FATH.1801 - 1', 'success', 'plus', 1, 1, 1, '2023-01-20 16:33:20', '2023-01-20 16:33:20'),
(1160, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Jamur Nutmeg Bwp - Label: Z.JNB.FATH.1801/200123/Ai.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:33:20', '2023-01-20 16:33:20'),
(1161, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Debu Shell - X.NMSA.FATH.1801 - 2', 'success', 'plus', 1, 1, 1, '2023-01-20 16:33:21', '2023-01-20 16:33:21'),
(1162, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Debu Shell - Label: Z.DS.FATH.1801/200123/Ai.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:33:21', '2023-01-20 16:33:21'),
(1163, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Kulit Tempel - X.NMSA.FATH.1801 - 2', 'success', 'plus', 1, 1, 1, '2023-01-20 16:33:23', '2023-01-20 16:33:23'),
(1164, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Kulit Tempel - Label: Z.KT.FATH.1801/200123/Ai.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:33:23', '2023-01-20 16:33:23'),
(1165, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.FATH.1801 - 2', 'success', 'plus', 1, 1, 1, '2023-01-20 16:33:25', '2023-01-20 16:33:25'),
(1166, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.FATH.1801/200123/Ai.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:33:25', '2023-01-20 16:33:25'),
(1167, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Jamur Nutmeg Bwp - X.NMSA.FATH.1801 - 1', 'success', 'plus', 1, 1, 1, '2023-01-20 16:33:29', '2023-01-20 16:33:29'),
(1168, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Jamur Nutmeg Bwp - Label: Z.JNB.FATH.1801/200123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:33:29', '2023-01-20 16:33:29'),
(1169, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Debu Shell - X.NMSA.FATH.1801 - 3', 'success', 'plus', 1, 1, 1, '2023-01-20 16:33:30', '2023-01-20 16:33:30'),
(1170, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Debu Shell - Label: Z.DS.FATH.1801/200123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:33:30', '2023-01-20 16:33:30'),
(1171, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Kulit Tempel - X.NMSA.FATH.1801 - 3', 'success', 'plus', 1, 1, 1, '2023-01-20 16:33:32', '2023-01-20 16:33:32'),
(1172, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Kulit Tempel - Label: Z.KT.FATH.1801/200123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:33:32', '2023-01-20 16:33:32'),
(1173, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.FATH.1801 - 3', 'success', 'plus', 1, 1, 1, '2023-01-20 16:33:34', '2023-01-20 16:33:34'),
(1174, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.FATH.1801/200123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:33:34', '2023-01-20 16:33:34'),
(1175, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Broken - X.NMSA.FATH.1801 - 2', 'success', 'plus', 1, 1, 1, '2023-01-20 16:33:44', '2023-01-20 16:33:44'),
(1176, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Broken - X.NMSA.FATH.1801 - 2', 'success', 'plus', 1, 1, 1, '2023-01-20 16:33:44', '2023-01-20 16:33:44'),
(1177, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.FATH.1801 - 3', 'success', 'plus', 1, 1, 1, '2023-01-20 16:33:47', '2023-01-20 16:33:47'),
(1178, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.FATH.1801 - 3', 'success', 'plus', 1, 1, 1, '2023-01-20 16:33:47', '2023-01-20 16:33:47'),
(1179, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.1801 - 4', 'success', 'plus', 1, 1, 1, '2023-01-20 16:33:51', '2023-01-20 16:33:51'),
(1180, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.1801 - 4', 'success', 'plus', 1, 1, 1, '2023-01-20 16:33:51', '2023-01-20 16:33:51'),
(1181, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.1801 - 5', 'success', 'plus', 1, 1, 1, '2023-01-20 16:33:55', '2023-01-20 16:33:55'),
(1182, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.1801 - 5', 'success', 'plus', 1, 1, 1, '2023-01-20 16:33:55', '2023-01-20 16:33:55');
INSERT INTO `histories` (`id`, `name_history`, `content_history`, `alert_history`, `action_history`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1183, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.FATH.1801 - 6', 'success', 'plus', 1, 1, 1, '2023-01-20 16:34:01', '2023-01-20 16:34:01'),
(1184, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.FATH.1801 - 6', 'success', 'plus', 1, 1, 1, '2023-01-20 16:34:01', '2023-01-20 16:34:01'),
(1185, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.FATH.1801 - 7', 'success', 'plus', 1, 1, 1, '2023-01-20 16:34:04', '2023-01-20 16:34:04'),
(1186, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.FATH.1801 - 7', 'success', 'plus', 1, 1, 1, '2023-01-20 16:34:04', '2023-01-20 16:34:04'),
(1187, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg Broken - X.NMSA.FATH.1801 - 66', 'success', 'plus', 1, 1, 1, '2023-01-20 16:34:09', '2023-01-20 16:34:09'),
(1188, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.FATH.1801, No Karung 66', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:34:09', '2023-01-20 16:34:09'),
(1189, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg 80-85 - X.NMSA.FATH.1801 - 68', 'success', 'plus', 1, 1, 1, '2023-01-20 16:34:13', '2023-01-20 16:34:13'),
(1190, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.FATH.1801, No Karung 68', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:34:14', '2023-01-20 16:34:14'),
(1191, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg Abcd - X.NMSA.FATH.1801 - 70', 'success', 'plus', 1, 1, 1, '2023-01-20 16:34:17', '2023-01-20 16:34:17'),
(1192, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.FATH.1801, No Karung 70', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:34:18', '2023-01-20 16:34:18'),
(1193, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg Ss - X.NMSA.FATH.1801 - 72', 'success', 'plus', 1, 1, 1, '2023-01-20 16:34:21', '2023-01-20 16:34:21'),
(1194, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.FATH.1801, No Karung 72', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:34:21', '2023-01-20 16:34:21'),
(1195, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Jamur Abcd Visual - X.NMSA.FATH.1801 - 74', 'success', 'plus', 1, 1, 1, '2023-01-20 16:34:25', '2023-01-20 16:34:25'),
(1196, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.FATH.1801, No Karung 74', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:34:25', '2023-01-20 16:34:25'),
(1197, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Jamur Ss Visual - X.NMSA.FATH.1801 - 76', 'success', 'plus', 1, 1, 1, '2023-01-20 16:34:28', '2023-01-20 16:34:28'),
(1198, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.FATH.1801, No Karung 76', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:34:28', '2023-01-20 16:34:28'),
(1199, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Broken - X.NMSA.FATH.1801 - 3', 'success', 'plus', 1, 1, 1, '2023-01-20 16:34:33', '2023-01-20 16:34:33'),
(1200, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Broken - X.NMSA.FATH.1801 - 3', 'success', 'plus', 1, 1, 1, '2023-01-20 16:34:33', '2023-01-20 16:34:33'),
(1201, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.FATH.1801 - 4', 'success', 'plus', 1, 1, 1, '2023-01-20 16:34:36', '2023-01-20 16:34:36'),
(1202, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.FATH.1801 - 4', 'success', 'plus', 1, 1, 1, '2023-01-20 16:34:36', '2023-01-20 16:34:36'),
(1203, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.1801 - 5', 'success', 'plus', 1, 1, 1, '2023-01-20 16:34:39', '2023-01-20 16:34:39'),
(1204, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.1801 - 5', 'success', 'plus', 1, 1, 1, '2023-01-20 16:34:39', '2023-01-20 16:34:39'),
(1205, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.1801 - 6', 'success', 'plus', 1, 1, 1, '2023-01-20 16:34:42', '2023-01-20 16:34:42'),
(1206, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.1801 - 6', 'success', 'plus', 1, 1, 1, '2023-01-20 16:34:42', '2023-01-20 16:34:42'),
(1207, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.FATH.1801 - 7', 'success', 'plus', 1, 1, 1, '2023-01-20 16:34:46', '2023-01-20 16:34:46'),
(1208, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.FATH.1801 - 7', 'success', 'plus', 1, 1, 1, '2023-01-20 16:34:46', '2023-01-20 16:34:46'),
(1209, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.FATH.1801 - 8', 'success', 'plus', 1, 1, 1, '2023-01-20 16:34:48', '2023-01-20 16:34:48'),
(1210, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.FATH.1801 - 8', 'success', 'plus', 1, 1, 1, '2023-01-20 16:34:48', '2023-01-20 16:34:48'),
(1211, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg Broken - X.NMSA.FATH.1801 - 78', 'success', 'plus', 1, 1, 1, '2023-01-20 16:34:54', '2023-01-20 16:34:54'),
(1212, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.FATH.1801, No Karung 78', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:34:54', '2023-01-20 16:34:54'),
(1213, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg 80-85 - X.NMSA.FATH.1801 - 80', 'success', 'plus', 1, 1, 1, '2023-01-20 16:34:58', '2023-01-20 16:34:58'),
(1214, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.FATH.1801, No Karung 80', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:34:58', '2023-01-20 16:34:58'),
(1215, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg Abcd - X.NMSA.FATH.1801 - 82', 'success', 'plus', 1, 1, 1, '2023-01-20 16:35:02', '2023-01-20 16:35:02'),
(1216, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.FATH.1801, No Karung 82', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:35:02', '2023-01-20 16:35:02'),
(1217, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg Ss - X.NMSA.FATH.1801 - 84', 'success', 'plus', 1, 1, 1, '2023-01-20 16:35:05', '2023-01-20 16:35:05'),
(1218, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.FATH.1801, No Karung 84', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:35:05', '2023-01-20 16:35:05'),
(1219, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Jamur Abcd Visual - X.NMSA.FATH.1801 - 86', 'success', 'plus', 1, 1, 1, '2023-01-20 16:35:09', '2023-01-20 16:35:09'),
(1220, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.FATH.1801, No Karung 86', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:35:09', '2023-01-20 16:35:09'),
(1221, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Jamur Ss Visual - X.NMSA.FATH.1801 - 88', 'success', 'plus', 1, 1, 1, '2023-01-20 16:35:13', '2023-01-20 16:35:13'),
(1222, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.FATH.1801, No Karung 88', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:35:13', '2023-01-20 16:35:13'),
(1223, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Broken - Label: Y.NMBR.FATH.1801/200123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:37:17', '2023-01-20 16:37:17'),
(1224, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg 80-85 - Label: Y.NM80.FATH.1801/200123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:37:17', '2023-01-20 16:37:17'),
(1225, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.FATH.1801/200123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:37:17', '2023-01-20 16:37:17'),
(1226, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.FATH.1801/200123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:37:17', '2023-01-20 16:37:17'),
(1227, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Broken - Label: Y.NMBR.FATH.1801/200123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:37:46', '2023-01-20 16:37:46'),
(1228, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg 80-85 - Label: Y.NM80.FATH.1801/200123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:37:46', '2023-01-20 16:37:46'),
(1229, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.FATH.1801/200123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:37:46', '2023-01-20 16:37:46'),
(1230, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.FATH.1801/200123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:37:46', '2023-01-20 16:37:46'),
(1231, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Abcd dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-20 16:38:11', '2023-01-20 16:38:11'),
(1232, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Broken dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-20 16:38:27', '2023-01-20 16:38:27'),
(1233, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Ss dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-20 16:38:32', '2023-01-20 16:38:32'),
(1234, 'Add Remaining of UV', 'Tambah Sisa Hasil Shell Of Nutmeg dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-20 16:38:37', '2023-01-20 16:38:37'),
(1235, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Abcd, Label Y.NMAB.FATH.1801/200123/GB, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:38:50', '2023-01-20 16:38:50'),
(1236, 'Add Transfer Production', 'Tambah Transfer Produksi. X.NMSA.FATH.1801 - 2023-01-20', 'success', 'plus', 1, 1, 1, '2023-01-20 16:39:15', '2023-01-20 16:39:15'),
(1237, 'Add Transfer Production', 'Tambah Transfer Produksi - X.NMSA.FATH.1801 - 3', 'success', 'plus', 1, 1, 1, '2023-01-20 16:39:20', '2023-01-20 16:39:20'),
(1238, 'Update Label Detail', 'Update Label Detail - X.NMSA.FATH.1801 - 3', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:39:20', '2023-01-20 16:39:20'),
(1239, 'Update Transfer Production', 'Update Transfer Produksi - X.NMSA.FATH.1801 - 3', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:39:26', '2023-01-20 16:39:26'),
(1240, 'Save Cracking', 'Simpan Cracking - X.NMSA.FATH.1801 - 3', 'success', 'plus', 1, 1, 1, '2023-01-20 16:39:26', '2023-01-20 16:39:26'),
(1241, 'Update Cracking Without Save', 'Update Tanpa Cracking - X.NMSA.FATH.1801', 'danger', 'trash', 1, 1, 1, '2023-01-20 16:39:27', '2023-01-20 16:39:27'),
(1242, 'Add Share Line', 'Tambah Share Line - X.NMSA.FATH.1801', 'success', 'plus', 1, 1, 1, '2023-01-20 16:39:42', '2023-01-20 16:39:42'),
(1243, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.1801 - 3 - Nutmeg Abcd', 'success', 'plus', 1, 1, 1, '2023-01-20 16:39:55', '2023-01-20 16:39:55'),
(1244, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.1801 - 3 - Nutmeg Ss', 'success', 'plus', 1, 1, 1, '2023-01-20 16:39:55', '2023-01-20 16:39:55'),
(1245, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.1801 - 3 - Nutmeg Bwp', 'success', 'plus', 1, 1, 1, '2023-01-20 16:39:55', '2023-01-20 16:39:55'),
(1246, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.1801 - 3 - Nutmeg 80-85', 'success', 'plus', 1, 1, 1, '2023-01-20 16:39:55', '2023-01-20 16:39:55'),
(1247, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.1801 - 3 - Shell Of Nutmeg', 'success', 'plus', 1, 1, 1, '2023-01-20 16:39:55', '2023-01-20 16:39:55'),
(1248, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.1801 - 3', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:39:55', '2023-01-20 16:39:55'),
(1249, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.1801 - 3 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-20 16:40:03', '2023-01-20 16:40:03'),
(1250, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.1801 - 3 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-20 16:40:03', '2023-01-20 16:40:03'),
(1251, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.1801 - 3 - Debu Shell', 'success', 'plus', 1, 1, 1, '2023-01-20 16:40:03', '2023-01-20 16:40:03'),
(1252, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.1801 - 3 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2023-01-20 16:40:03', '2023-01-20 16:40:03'),
(1253, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.1801 - 3', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:40:03', '2023-01-20 16:40:03'),
(1254, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.1801 - 3 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:40:57', '2023-01-20 16:40:57'),
(1255, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.1801 - 3 - Nutmeg 80-85', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:41:02', '2023-01-20 16:41:02'),
(1256, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.1801 - 3 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:41:05', '2023-01-20 16:41:05'),
(1257, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.1801 - 3 - Shell Of Nutmeg', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:41:22', '2023-01-20 16:41:22'),
(1258, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.1801 - 3 - Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:41:25', '2023-01-20 16:41:25'),
(1259, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.1801 - 3 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:41:29', '2023-01-20 16:41:29'),
(1260, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.1801 - 3 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:41:33', '2023-01-20 16:41:33'),
(1261, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.1801 - 3 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:41:35', '2023-01-20 16:41:35'),
(1262, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.1801 - 3 - Debu Shell', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:41:39', '2023-01-20 16:41:39'),
(1263, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Debu Shell - X.NMSA.FATH.1801 - 1', 'success', 'plus', 1, 1, 1, '2023-01-20 16:41:44', '2023-01-20 16:41:44'),
(1264, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Debu Shell - Label: Z.DS.FATH.1801/200123/Ai.2', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:41:44', '2023-01-20 16:41:44'),
(1265, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Kulit Tempel - X.NMSA.FATH.1801 - 4', 'success', 'plus', 1, 1, 1, '2023-01-20 16:41:45', '2023-01-20 16:41:45'),
(1266, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Kulit Tempel - Label: Z.KT.FATH.1801/200123/Ai.2', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:41:45', '2023-01-20 16:41:45'),
(1267, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.FATH.1801 - 4', 'success', 'plus', 1, 1, 1, '2023-01-20 16:41:47', '2023-01-20 16:41:47'),
(1268, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.FATH.1801/200123/Ai.2', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:41:47', '2023-01-20 16:41:47'),
(1269, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.FATH.1801 - 4', 'success', 'plus', 1, 1, 1, '2023-01-20 16:41:57', '2023-01-20 16:41:57'),
(1270, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.FATH.1801 - 4', 'success', 'plus', 1, 1, 1, '2023-01-20 16:41:57', '2023-01-20 16:41:57'),
(1271, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.1801 - 5', 'success', 'plus', 1, 1, 1, '2023-01-20 16:42:01', '2023-01-20 16:42:01'),
(1272, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.1801 - 5', 'success', 'plus', 1, 1, 1, '2023-01-20 16:42:01', '2023-01-20 16:42:01'),
(1273, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Bwp - X.NMSA.FATH.1801 - 6', 'success', 'plus', 1, 1, 1, '2023-01-20 16:42:04', '2023-01-20 16:42:04'),
(1274, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Bwp - X.NMSA.FATH.1801 - 6', 'success', 'plus', 1, 1, 1, '2023-01-20 16:42:04', '2023-01-20 16:42:04'),
(1275, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.1801 - 7', 'success', 'plus', 1, 1, 1, '2023-01-20 16:42:07', '2023-01-20 16:42:07'),
(1276, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.1801 - 7', 'success', 'plus', 1, 1, 1, '2023-01-20 16:42:07', '2023-01-20 16:42:07'),
(1277, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.FATH.1801 - 8', 'success', 'plus', 1, 1, 1, '2023-01-20 16:42:14', '2023-01-20 16:42:14'),
(1278, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.FATH.1801 - 8', 'success', 'plus', 1, 1, 1, '2023-01-20 16:42:14', '2023-01-20 16:42:14'),
(1279, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.FATH.1801 - 9', 'success', 'plus', 1, 1, 1, '2023-01-20 16:42:16', '2023-01-20 16:42:16'),
(1280, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.FATH.1801 - 9', 'success', 'plus', 1, 1, 1, '2023-01-20 16:42:16', '2023-01-20 16:42:16'),
(1281, 'Print Finish Ultraviolet', 'Print Finish Ultraviolet - By Product Nutmeg Abcd, Label ,  Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-20 16:50:37', '2023-01-20 16:50:37'),
(1282, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.FATH.1801/200123/Ai.2', 'warning', 'edit', 1, 1, 1, '2023-01-20 16:50:52', '2023-01-20 16:50:52'),
(1283, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg 80-85 dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-20 16:59:53', '2023-01-20 16:59:53'),
(1284, 'Logout', 'Logout berhasil', 'success', 'user-remove', 1, 1, 1, '2023-01-20 17:15:28', '2023-01-20 17:15:28'),
(1285, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-20 19:16:53', '2023-01-20 19:16:53'),
(1286, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-20 23:14:07', '2023-01-20 23:14:07'),
(1287, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-21 07:32:37', '2023-01-21 07:32:37'),
(1288, 'Add Label', 'Tambah Label Berhasil - X.NMSA.FATH.7777', 'success', 'plus', 1, 1, 1, '2023-01-21 07:46:26', '2023-01-21 07:46:26'),
(1289, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.FATH.7777/1', 'success', 'plus', 1, 1, 1, '2023-01-21 07:46:32', '2023-01-21 07:46:32'),
(1290, 'Update Detail Label', 'Update Detail Label - X.NMSA.FATH.7777/1', 'warning', 'edit', 1, 1, 1, '2023-01-21 07:46:37', '2023-01-21 07:46:37'),
(1291, 'Print Detail Label', 'Print Detail Label - X.NMSA.FATH.7777/1', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 07:46:37', '2023-01-21 07:46:37'),
(1292, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.FATH.7777/2', 'success', 'plus', 1, 1, 1, '2023-01-21 07:46:50', '2023-01-21 07:46:50'),
(1293, 'Update Detail Label', 'Update Detail Label - X.NMSA.FATH.7777/2', 'warning', 'edit', 1, 1, 1, '2023-01-21 07:46:55', '2023-01-21 07:46:55'),
(1294, 'Print Detail Label', 'Print Detail Label - X.NMSA.FATH.7777/2', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 07:46:56', '2023-01-21 07:46:56'),
(1295, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.FATH.7777/3', 'success', 'plus', 1, 1, 1, '2023-01-21 07:46:58', '2023-01-21 07:46:58'),
(1296, 'Update Detail Label', 'Update Detail Label - X.NMSA.FATH.7777/3', 'warning', 'edit', 1, 1, 1, '2023-01-21 07:47:01', '2023-01-21 07:47:01'),
(1297, 'Print Detail Label', 'Print Detail Label - X.NMSA.FATH.7777/3', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 07:47:01', '2023-01-21 07:47:01'),
(1298, 'Add Transfer Production', 'Tambah Transfer Produksi. X.NMSA.FATH.7777 - 2023-01-21', 'success', 'plus', 1, 1, 1, '2023-01-21 07:47:12', '2023-01-21 07:47:12'),
(1299, 'Add Transfer Production', 'Tambah Transfer Produksi - X.NMSA.FATH.7777 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 07:47:24', '2023-01-21 07:47:24'),
(1300, 'Update Label Detail', 'Update Label Detail - X.NMSA.FATH.7777 - 1', 'warning', 'edit', 1, 1, 1, '2023-01-21 07:47:24', '2023-01-21 07:47:24'),
(1301, 'Add Transfer Production', 'Tambah Transfer Produksi - X.NMSA.FATH.7777 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 07:47:28', '2023-01-21 07:47:28'),
(1302, 'Update Label Detail', 'Update Label Detail - X.NMSA.FATH.7777 - 2', 'warning', 'edit', 1, 1, 1, '2023-01-21 07:47:28', '2023-01-21 07:47:28'),
(1303, 'Update Transfer Production', 'Update Transfer Produksi - X.NMSA.FATH.7777 - 1', 'warning', 'edit', 1, 1, 1, '2023-01-21 07:47:34', '2023-01-21 07:47:34'),
(1304, 'Save Cracking', 'Simpan Cracking - X.NMSA.FATH.7777 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 07:47:34', '2023-01-21 07:47:34'),
(1305, 'Update Transfer Production', 'Update Transfer Produksi - X.NMSA.FATH.7777 - 2', 'warning', 'edit', 1, 1, 1, '2023-01-21 07:47:38', '2023-01-21 07:47:38'),
(1306, 'Save Cracking', 'Simpan Cracking - X.NMSA.FATH.7777 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 07:47:38', '2023-01-21 07:47:38'),
(1307, 'Update Cracking Without Save', 'Update Tanpa Cracking - X.NMSA.FATH.7777', 'danger', 'trash', 1, 1, 1, '2023-01-21 07:47:41', '2023-01-21 07:47:41'),
(1308, 'Add Share Line', 'Tambah Share Line - X.NMSA.FATH.7777', 'success', 'plus', 1, 1, 1, '2023-01-21 07:47:52', '2023-01-21 07:47:52'),
(1309, 'Add Share Line', 'Tambah Share Line - X.NMSA.FATH.7777', 'success', 'plus', 1, 1, 1, '2023-01-21 07:47:56', '2023-01-21 07:47:56'),
(1310, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.7777 - 1 - Nutmeg Abcd', 'success', 'plus', 1, 1, 1, '2023-01-21 07:48:13', '2023-01-21 07:48:13'),
(1311, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.7777 - 1 - Nutmeg Ss', 'success', 'plus', 1, 1, 1, '2023-01-21 07:48:13', '2023-01-21 07:48:13'),
(1312, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.7777 - 1 - Nutmeg Bwp', 'success', 'plus', 1, 1, 1, '2023-01-21 07:48:13', '2023-01-21 07:48:13'),
(1313, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.7777 - 1 - Shell Of Nutmeg', 'success', 'plus', 1, 1, 1, '2023-01-21 07:48:13', '2023-01-21 07:48:13'),
(1314, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.7777 - 1 - Nutmeg 80-85', 'success', 'plus', 1, 1, 1, '2023-01-21 07:48:13', '2023-01-21 07:48:13'),
(1315, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.7777 - 1', 'warning', 'edit', 1, 1, 1, '2023-01-21 07:48:13', '2023-01-21 07:48:13'),
(1316, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.7777 - 1 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-21 07:48:20', '2023-01-21 07:48:20'),
(1317, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.7777 - 1 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-21 07:48:20', '2023-01-21 07:48:20'),
(1318, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.7777 - 1 - Debu Shell', 'success', 'plus', 1, 1, 1, '2023-01-21 07:48:20', '2023-01-21 07:48:20'),
(1319, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.7777 - 1 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2023-01-21 07:48:20', '2023-01-21 07:48:20'),
(1320, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.7777 - 1', 'warning', 'edit', 1, 1, 1, '2023-01-21 07:48:20', '2023-01-21 07:48:20'),
(1321, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.7777 - 1 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-21 07:57:25', '2023-01-21 07:57:25'),
(1322, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.7777 - 1 - Shell Of Nutmeg', 'warning', 'edit', 1, 1, 1, '2023-01-21 07:57:39', '2023-01-21 07:57:39'),
(1323, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.7777 - 1 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-21 07:57:58', '2023-01-21 07:57:58'),
(1324, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.7777 - 1 - Nutmeg 80-85', 'warning', 'edit', 1, 1, 1, '2023-01-21 07:58:01', '2023-01-21 07:58:01'),
(1325, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.7777 - 1 - Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-21 07:58:04', '2023-01-21 07:58:04'),
(1326, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.7777 - 1 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-21 07:58:12', '2023-01-21 07:58:12'),
(1327, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.7777 - 1 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2023-01-21 07:58:16', '2023-01-21 07:58:16'),
(1328, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.7777 - 1 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-21 07:58:18', '2023-01-21 07:58:18'),
(1329, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.7777 - 1 - Debu Shell', 'warning', 'edit', 1, 1, 1, '2023-01-21 07:58:22', '2023-01-21 07:58:22'),
(1330, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Debu Shell - X.NMSA.FATH.7777 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 07:59:46', '2023-01-21 07:59:46'),
(1331, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Debu Shell - Label: Z.DS.FATH.7777/210123/Ai.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 07:59:46', '2023-01-21 07:59:46'),
(1332, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Kulit Tempel - X.NMSA.FATH.7777 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 07:59:48', '2023-01-21 07:59:48'),
(1333, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Kulit Tempel - Label: Z.KT.FATH.7777/210123/Ai.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 07:59:48', '2023-01-21 07:59:48'),
(1334, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.FATH.7777 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 07:59:52', '2023-01-21 07:59:52'),
(1335, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.FATH.7777/210123/Ai.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 07:59:52', '2023-01-21 07:59:52'),
(1336, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.FATH.7777 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 07:59:59', '2023-01-21 07:59:59'),
(1337, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.FATH.7777 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 07:59:59', '2023-01-21 07:59:59'),
(1338, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.7777 - 3', 'success', 'plus', 1, 1, 1, '2023-01-21 08:00:03', '2023-01-21 08:00:03'),
(1339, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.7777 - 3', 'success', 'plus', 1, 1, 1, '2023-01-21 08:00:03', '2023-01-21 08:00:03'),
(1340, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Bwp - X.NMSA.FATH.7777 - 4', 'success', 'plus', 1, 1, 1, '2023-01-21 08:00:07', '2023-01-21 08:00:07'),
(1341, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Bwp - X.NMSA.FATH.7777 - 4', 'success', 'plus', 1, 1, 1, '2023-01-21 08:00:07', '2023-01-21 08:00:07'),
(1342, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.7777 - 5', 'success', 'plus', 1, 1, 1, '2023-01-21 08:00:10', '2023-01-21 08:00:10'),
(1343, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.7777 - 5', 'success', 'plus', 1, 1, 1, '2023-01-21 08:00:10', '2023-01-21 08:00:10'),
(1344, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.FATH.7777 - 6', 'success', 'plus', 1, 1, 1, '2023-01-21 08:00:16', '2023-01-21 08:00:16'),
(1345, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.FATH.7777 - 6', 'success', 'plus', 1, 1, 1, '2023-01-21 08:00:16', '2023-01-21 08:00:16'),
(1346, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.FATH.7777 - 7', 'success', 'plus', 1, 1, 1, '2023-01-21 08:00:19', '2023-01-21 08:00:19'),
(1347, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.FATH.7777 - 7', 'success', 'plus', 1, 1, 1, '2023-01-21 08:00:19', '2023-01-21 08:00:19'),
(1348, 'Update Not Ultraviolet', 'Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.FATH.7777/210123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:01:07', '2023-01-21 08:01:07'),
(1349, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg 80-85 - Label: Y.NM80.FATH.7777/210123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:02:39', '2023-01-21 08:02:39'),
(1350, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.FATH.7777/210123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:02:39', '2023-01-21 08:02:39'),
(1351, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Bwp - Label: Y.NMBW.FATH.7777/210123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:02:39', '2023-01-21 08:02:39'),
(1352, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.FATH.7777/210123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:02:39', '2023-01-21 08:02:39'),
(1353, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.7777 - 2 - Nutmeg Abcd', 'success', 'plus', 1, 1, 1, '2023-01-21 08:03:27', '2023-01-21 08:03:27'),
(1354, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.7777 - 2 - Nutmeg Ss', 'success', 'plus', 1, 1, 1, '2023-01-21 08:03:27', '2023-01-21 08:03:27'),
(1355, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.7777 - 2 - Nutmeg Bwp', 'success', 'plus', 1, 1, 1, '2023-01-21 08:03:27', '2023-01-21 08:03:27'),
(1356, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.7777 - 2 - Nutmeg 80-85', 'success', 'plus', 1, 1, 1, '2023-01-21 08:03:27', '2023-01-21 08:03:27'),
(1357, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.7777 - 2 - Shell Of Nutmeg', 'success', 'plus', 1, 1, 1, '2023-01-21 08:03:27', '2023-01-21 08:03:27'),
(1358, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.7777 - 2', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:03:27', '2023-01-21 08:03:27'),
(1359, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.7777 - 1 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-21 08:03:35', '2023-01-21 08:03:35'),
(1360, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.7777 - 1 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-21 08:03:35', '2023-01-21 08:03:35'),
(1361, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.7777 - 1 - Debu Shell', 'success', 'plus', 1, 1, 1, '2023-01-21 08:03:35', '2023-01-21 08:03:35'),
(1362, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.7777 - 1 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2023-01-21 08:03:35', '2023-01-21 08:03:35'),
(1363, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.7777 - 1', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:03:35', '2023-01-21 08:03:35'),
(1364, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.7777 - 2 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:03:48', '2023-01-21 08:03:48'),
(1365, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.7777 - 2 - Nutmeg 80-85', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:03:51', '2023-01-21 08:03:51'),
(1366, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.7777 - 2 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:03:54', '2023-01-21 08:03:54'),
(1367, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.7777 - 2 - Shell Of Nutmeg', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:04:02', '2023-01-21 08:04:02'),
(1368, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.7777 - 2 - Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:04:06', '2023-01-21 08:04:06'),
(1369, 'Delete Sortir', 'Delete Sortir - X.NMSA.FATH.7777 - 1 - Jamur Abcd Visual', 'danger', 'trash', 1, 1, 1, '2023-01-21 08:04:13', '2023-01-21 08:04:13'),
(1370, 'Delete Sortir', 'Delete Sortir - X.NMSA.FATH.7777 - 1 - Jamur Ss Visual', 'danger', 'trash', 1, 1, 1, '2023-01-21 08:04:14', '2023-01-21 08:04:14'),
(1371, 'Delete Sortir', 'Delete Sortir - X.NMSA.FATH.7777 - 1 - Debu Shell', 'danger', 'trash', 1, 1, 1, '2023-01-21 08:04:17', '2023-01-21 08:04:17'),
(1372, 'Delete Sortir', 'Delete Sortir - X.NMSA.FATH.7777 - 1 - Kulit Tempel', 'danger', 'trash', 1, 1, 1, '2023-01-21 08:04:18', '2023-01-21 08:04:18'),
(1373, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.7777 - 2 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-21 08:04:30', '2023-01-21 08:04:30'),
(1374, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.7777 - 2 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-21 08:04:30', '2023-01-21 08:04:30'),
(1375, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.7777 - 2 - Debu Shell', 'success', 'plus', 1, 1, 1, '2023-01-21 08:04:30', '2023-01-21 08:04:30'),
(1376, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.7777 - 2 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2023-01-21 08:04:30', '2023-01-21 08:04:30'),
(1377, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.7777 - 2', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:04:30', '2023-01-21 08:04:30'),
(1378, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.7777 - 2 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:04:59', '2023-01-21 08:04:59'),
(1379, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.7777 - 2 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:05:01', '2023-01-21 08:05:01'),
(1380, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.7777 - 2 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:05:04', '2023-01-21 08:05:04'),
(1381, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.7777 - 2 - Debu Shell', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:05:08', '2023-01-21 08:05:08'),
(1382, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Debu Shell - X.NMSA.FATH.7777 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 08:05:15', '2023-01-21 08:05:15'),
(1383, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Debu Shell - Label: Z.DS.FATH.7777/210123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 08:05:15', '2023-01-21 08:05:15'),
(1384, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Kulit Tempel - X.NMSA.FATH.7777 - 3', 'success', 'plus', 1, 1, 1, '2023-01-21 08:05:17', '2023-01-21 08:05:17'),
(1385, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Kulit Tempel - Label: Z.KT.FATH.7777/210123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 08:05:17', '2023-01-21 08:05:17'),
(1386, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.FATH.7777 - 3', 'success', 'plus', 1, 1, 1, '2023-01-21 08:05:19', '2023-01-21 08:05:19'),
(1387, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.FATH.7777/210123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 08:05:19', '2023-01-21 08:05:19'),
(1388, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.FATH.7777 - 3', 'success', 'plus', 1, 1, 1, '2023-01-21 08:05:28', '2023-01-21 08:05:28'),
(1389, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.FATH.7777 - 3', 'success', 'plus', 1, 1, 1, '2023-01-21 08:05:28', '2023-01-21 08:05:28'),
(1390, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.7777 - 4', 'success', 'plus', 1, 1, 1, '2023-01-21 08:05:32', '2023-01-21 08:05:32'),
(1391, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.7777 - 4', 'success', 'plus', 1, 1, 1, '2023-01-21 08:05:32', '2023-01-21 08:05:32'),
(1392, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Bwp - X.NMSA.FATH.7777 - 5', 'success', 'plus', 1, 1, 1, '2023-01-21 08:05:35', '2023-01-21 08:05:35'),
(1393, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Bwp - X.NMSA.FATH.7777 - 5', 'success', 'plus', 1, 1, 1, '2023-01-21 08:05:35', '2023-01-21 08:05:35'),
(1394, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.7777 - 6', 'success', 'plus', 1, 1, 1, '2023-01-21 08:05:38', '2023-01-21 08:05:38'),
(1395, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.7777 - 6', 'success', 'plus', 1, 1, 1, '2023-01-21 08:05:38', '2023-01-21 08:05:38'),
(1396, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.FATH.7777 - 7', 'success', 'plus', 1, 1, 1, '2023-01-21 08:06:03', '2023-01-21 08:06:03'),
(1397, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.FATH.7777 - 7', 'success', 'plus', 1, 1, 1, '2023-01-21 08:06:03', '2023-01-21 08:06:03'),
(1398, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.FATH.7777 - 8', 'success', 'plus', 1, 1, 1, '2023-01-21 08:06:06', '2023-01-21 08:06:06'),
(1399, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.FATH.7777 - 8', 'success', 'plus', 1, 1, 1, '2023-01-21 08:06:06', '2023-01-21 08:06:06'),
(1400, 'Update Not Ultraviolet', 'Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.FATH.7777/210123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:06:17', '2023-01-21 08:06:17'),
(1401, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg 80-85 - Label: Y.NM80.FATH.7777/210123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:06:55', '2023-01-21 08:06:55'),
(1402, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.FATH.7777/210123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:06:55', '2023-01-21 08:06:55'),
(1403, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Bwp - Label: Y.NMBW.FATH.7777/210123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:06:55', '2023-01-21 08:06:55'),
(1404, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.FATH.7777/210123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:06:55', '2023-01-21 08:06:55'),
(1405, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg 80-85 dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-21 08:07:24', '2023-01-21 08:07:24'),
(1406, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Abcd dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-21 08:07:30', '2023-01-21 08:07:30'),
(1407, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Bwp dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-21 08:07:35', '2023-01-21 08:07:35'),
(1408, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Ss dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-21 08:07:40', '2023-01-21 08:07:40'),
(1409, 'Add Remaining of UV', 'Tambah Sisa Hasil Shell Of Nutmeg dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-21 08:07:49', '2023-01-21 08:07:49'),
(1410, 'Add Transfer Production', 'Tambah Transfer Produksi. X.NMSA.FATH.7777 - 2023-01-21', 'success', 'plus', 1, 1, 1, '2023-01-21 08:08:15', '2023-01-21 08:08:15'),
(1411, 'Add Transfer Production', 'Tambah Transfer Produksi - X.NMSA.FATH.7777 - 3', 'success', 'plus', 1, 1, 1, '2023-01-21 08:08:42', '2023-01-21 08:08:42'),
(1412, 'Update Label Detail', 'Update Label Detail - X.NMSA.FATH.7777 - 3', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:08:42', '2023-01-21 08:08:42'),
(1413, 'Update Transfer Production', 'Update Transfer Produksi - X.NMSA.FATH.7777 - 3', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:08:48', '2023-01-21 08:08:48'),
(1414, 'Save Cracking', 'Simpan Cracking - X.NMSA.FATH.7777 - 3', 'success', 'plus', 1, 1, 1, '2023-01-21 08:08:48', '2023-01-21 08:08:48'),
(1415, 'Update Cracking Without Save', 'Update Tanpa Cracking - X.NMSA.FATH.7777', 'danger', 'trash', 1, 1, 1, '2023-01-21 08:08:49', '2023-01-21 08:08:49'),
(1416, 'Add Share Line', 'Tambah Share Line - X.NMSA.FATH.7777', 'success', 'plus', 1, 1, 1, '2023-01-21 08:08:59', '2023-01-21 08:08:59'),
(1417, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.7777 - 3 - Nutmeg Abcd', 'success', 'plus', 1, 1, 1, '2023-01-21 08:09:12', '2023-01-21 08:09:12'),
(1418, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.7777 - 3 - Nutmeg Ss', 'success', 'plus', 1, 1, 1, '2023-01-21 08:09:12', '2023-01-21 08:09:12'),
(1419, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.7777 - 3 - Nutmeg Bwp', 'success', 'plus', 1, 1, 1, '2023-01-21 08:09:12', '2023-01-21 08:09:12'),
(1420, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.7777 - 3 - Nutmeg 80-85', 'success', 'plus', 1, 1, 1, '2023-01-21 08:09:12', '2023-01-21 08:09:12'),
(1421, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.7777 - 3 - Shell Of Nutmeg', 'success', 'plus', 1, 1, 1, '2023-01-21 08:09:12', '2023-01-21 08:09:12'),
(1422, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.7777 - 3', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:09:12', '2023-01-21 08:09:12'),
(1423, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.7777 - 3 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-21 08:09:21', '2023-01-21 08:09:21'),
(1424, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.7777 - 3 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-21 08:09:21', '2023-01-21 08:09:21'),
(1425, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.7777 - 3 - Debu Shell', 'success', 'plus', 1, 1, 1, '2023-01-21 08:09:21', '2023-01-21 08:09:21'),
(1426, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.7777 - 3 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2023-01-21 08:09:21', '2023-01-21 08:09:21'),
(1427, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.7777 - 3', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:09:21', '2023-01-21 08:09:21'),
(1428, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.7777 - 3 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:10:53', '2023-01-21 08:10:53'),
(1429, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.7777 - 3 - Nutmeg 80-85', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:10:56', '2023-01-21 08:10:56'),
(1430, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.7777 - 3 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:10:58', '2023-01-21 08:10:58'),
(1431, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.7777 - 3 - Shell Of Nutmeg', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:11:17', '2023-01-21 08:11:17'),
(1432, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.7777 - 3 - Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:11:20', '2023-01-21 08:11:20'),
(1433, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.7777 - 3 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:11:26', '2023-01-21 08:11:26'),
(1434, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.7777 - 3 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:11:28', '2023-01-21 08:11:28'),
(1435, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.7777 - 3 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:11:30', '2023-01-21 08:11:30'),
(1436, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.7777 - 3 - Debu Shell', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:11:34', '2023-01-21 08:11:34'),
(1437, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Debu Shell - X.NMSA.FATH.7777 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 08:11:49', '2023-01-21 08:11:49'),
(1438, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Debu Shell - Label: Z.DS.FATH.7777/210123/Ai.2', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 08:11:49', '2023-01-21 08:11:49'),
(1439, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Kulit Tempel - X.NMSA.FATH.7777 - 4', 'success', 'plus', 1, 1, 1, '2023-01-21 08:11:51', '2023-01-21 08:11:51'),
(1440, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Kulit Tempel - Label: Z.KT.FATH.7777/210123/Ai.2', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 08:11:51', '2023-01-21 08:11:51'),
(1441, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.FATH.7777 - 4', 'success', 'plus', 1, 1, 1, '2023-01-21 08:11:53', '2023-01-21 08:11:53'),
(1442, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.FATH.7777/210123/Ai.2', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 08:11:53', '2023-01-21 08:11:53'),
(1443, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.FATH.7777 - 4', 'success', 'plus', 1, 1, 1, '2023-01-21 08:11:57', '2023-01-21 08:11:57'),
(1444, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.FATH.7777 - 4', 'success', 'plus', 1, 1, 1, '2023-01-21 08:11:57', '2023-01-21 08:11:57'),
(1445, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.7777 - 5', 'success', 'plus', 1, 1, 1, '2023-01-21 08:12:00', '2023-01-21 08:12:00'),
(1446, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.7777 - 5', 'success', 'plus', 1, 1, 1, '2023-01-21 08:12:00', '2023-01-21 08:12:00'),
(1447, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Bwp - X.NMSA.FATH.7777 - 6', 'success', 'plus', 1, 1, 1, '2023-01-21 08:12:02', '2023-01-21 08:12:02'),
(1448, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Bwp - X.NMSA.FATH.7777 - 6', 'success', 'plus', 1, 1, 1, '2023-01-21 08:12:02', '2023-01-21 08:12:02'),
(1449, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.7777 - 7', 'success', 'plus', 1, 1, 1, '2023-01-21 08:12:06', '2023-01-21 08:12:06'),
(1450, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.7777 - 7', 'success', 'plus', 1, 1, 1, '2023-01-21 08:12:06', '2023-01-21 08:12:06'),
(1451, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.FATH.7777 - 8', 'success', 'plus', 1, 1, 1, '2023-01-21 08:12:10', '2023-01-21 08:12:10'),
(1452, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.FATH.7777 - 8', 'success', 'plus', 1, 1, 1, '2023-01-21 08:12:10', '2023-01-21 08:12:10'),
(1453, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.FATH.7777 - 9', 'success', 'plus', 1, 1, 1, '2023-01-21 08:12:13', '2023-01-21 08:12:13'),
(1454, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.FATH.7777 - 9', 'success', 'plus', 1, 1, 1, '2023-01-21 08:12:13', '2023-01-21 08:12:13'),
(1455, 'Update Not Ultraviolet', 'Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.FATH.7777/210123/Ai.2', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:12:26', '2023-01-21 08:12:26'),
(1456, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg 80-85 - Label: Y.NM80.FATH.7777/210123/Ai.2', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:13:06', '2023-01-21 08:13:06'),
(1457, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.FATH.7777/210123/Ai.2', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:13:06', '2023-01-21 08:13:06'),
(1458, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Bwp - Label: Y.NMBW.FATH.7777/210123/Ai.2', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:13:06', '2023-01-21 08:13:06'),
(1459, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.FATH.7777/210123/Ai.2', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:13:06', '2023-01-21 08:13:06'),
(1460, 'Add Remaining of UV', 'Tambah Sisa Hasil Debu Shell dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-21 08:16:30', '2023-01-21 08:16:30'),
(1461, 'Print Remaining UV Reject Ultraviolet', 'Print Sisa Hasil Ultraviolet Reject - By Product Debu Shell, Label Z.DS.FATH.7777/210123/GB, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 08:16:30', '2023-01-21 08:16:30'),
(1462, 'Update Sorting', 'Update Sortir - X.NMSA.FATH.7777 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:19:20', '2023-01-21 08:19:20'),
(1463, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.FATH.7777 - Jamur Ss Visual', 'danger', 'trash', 1, 1, 1, '2023-01-21 08:19:20', '2023-01-21 08:19:20'),
(1464, 'Update Sorting', 'Update Sortir - X.NMSA.FATH.7777 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:19:22', '2023-01-21 08:19:22'),
(1465, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.FATH.7777 - Jamur Abcd Visual', 'danger', 'trash', 1, 1, 1, '2023-01-21 08:19:22', '2023-01-21 08:19:22'),
(1466, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-21 08:19:27', '2023-01-21 08:19:27'),
(1467, 'Add Remaining of UV', 'Tambah Sisa Hasil Debu Shell dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-21 08:19:38', '2023-01-21 08:19:38'),
(1468, 'Print Remaining UV Reject Ultraviolet', 'Print Sisa Hasil Ultraviolet Reject - By Product Debu Shell, Label Z.DS.FATH.7777/210123/GB, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 08:19:38', '2023-01-21 08:19:38'),
(1469, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-21 08:19:43', '2023-01-21 08:19:43'),
(1470, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.FATH.7777 - 7', 'success', 'plus', 1, 1, 1, '2023-01-21 08:20:00', '2023-01-21 08:20:00'),
(1471, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.FATH.7777 - 7', 'success', 'plus', 1, 1, 1, '2023-01-21 08:20:00', '2023-01-21 08:20:00'),
(1472, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.FATH.7777 - 8', 'success', 'plus', 1, 1, 1, '2023-01-21 08:20:03', '2023-01-21 08:20:03'),
(1473, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.FATH.7777 - 8', 'success', 'plus', 1, 1, 1, '2023-01-21 08:20:03', '2023-01-21 08:20:03'),
(1474, 'Update Sorting', 'Update Sortir - X.NMSA.FATH.7777 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:20:09', '2023-01-21 08:20:09');
INSERT INTO `histories` (`id`, `name_history`, `content_history`, `alert_history`, `action_history`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1475, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.FATH.7777 - Jamur Abcd Visual', 'danger', 'trash', 1, 1, 1, '2023-01-21 08:20:09', '2023-01-21 08:20:09'),
(1476, 'Update Sorting', 'Update Sortir - X.NMSA.FATH.7777 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-21 08:20:11', '2023-01-21 08:20:11'),
(1477, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.FATH.7777 - Jamur Ss Visual', 'danger', 'trash', 1, 1, 1, '2023-01-21 08:20:11', '2023-01-21 08:20:11'),
(1478, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Abcd Visual - Label: Z.JAV.FATH.7777/210123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 08:20:27', '2023-01-21 08:20:27'),
(1479, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Ss Visual - Label: Z.JSV.FATH.7777/210123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 08:20:27', '2023-01-21 08:20:27'),
(1480, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Abcd Visual - Label: Z.JAV.FATH.7777/210123/Ai.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 08:20:31', '2023-01-21 08:20:31'),
(1481, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Ss Visual - Label: Z.JSV.FATH.7777/210123/Ai.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 08:20:31', '2023-01-21 08:20:31'),
(1482, 'Add Remaining of UV', 'Tambah Sisa Hasil Jamur Abcd Visual dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-21 08:20:36', '2023-01-21 08:20:36'),
(1483, 'Print Remaining UV Reject Ultraviolet', 'Print Sisa Hasil Ultraviolet Reject - By Product Jamur Abcd Visual, Label Z.JAV.FATH.7777/210123/GB, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 08:20:37', '2023-01-21 08:20:37'),
(1484, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.FATH.7777 - 8', 'success', 'plus', 1, 1, 1, '2023-01-21 08:20:51', '2023-01-21 08:20:51'),
(1485, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.FATH.7777 - 8', 'success', 'plus', 1, 1, 1, '2023-01-21 08:20:51', '2023-01-21 08:20:51'),
(1486, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.FATH.7777 - 9', 'success', 'plus', 1, 1, 1, '2023-01-21 08:20:54', '2023-01-21 08:20:54'),
(1487, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.FATH.7777 - 9', 'success', 'plus', 1, 1, 1, '2023-01-21 08:20:54', '2023-01-21 08:20:54'),
(1488, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Abcd Visual - Label: Z.JAV.FATH.7777/210123/Ai.2', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 08:20:56', '2023-01-21 08:20:56'),
(1489, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Ss Visual - Label: Z.JSV.FATH.7777/210123/Ai.2', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 08:20:56', '2023-01-21 08:20:56'),
(1490, 'Add Remaining of UV', 'Tambah Sisa Hasil Jamur Abcd Visual dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-21 08:21:16', '2023-01-21 08:21:16'),
(1491, 'Print Remaining UV Reject Ultraviolet', 'Print Sisa Hasil Ultraviolet Reject - By Product Jamur Abcd Visual, Label Z.JAV.FATH.7777/210123/GB, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 08:21:16', '2023-01-21 08:21:16'),
(1492, 'Print Finish Ultraviolet', 'Print Finish Ultraviolet - By Product Nutmeg 80-85, Label Y.NM80.FATH.7777/210123/Ai.2, 2 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 09:52:58', '2023-01-21 09:52:58'),
(1493, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.FATH.7777/4', 'success', 'plus', 1, 1, 1, '2023-01-21 10:14:58', '2023-01-21 10:14:58'),
(1494, 'Update Detail Label', 'Update Detail Label - X.NMSA.FATH.7777/4', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:15:01', '2023-01-21 10:15:01'),
(1495, 'Print Detail Label', 'Print Detail Label - X.NMSA.FATH.7777/4', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 10:15:01', '2023-01-21 10:15:01'),
(1496, 'Add Shift', 'Tambah Shift 3, dengan Jam Kerja: 22:00 - 07:00', 'success', 'plus', 1, 1, 1, '2023-01-21 10:15:22', '2023-01-21 10:15:22'),
(1497, 'Add Transfer Production', 'Tambah Transfer Produksi. X.NMSA.FATH.7777 - 2023-01-21', 'success', 'plus', 1, 1, 1, '2023-01-21 10:15:32', '2023-01-21 10:15:32'),
(1498, 'Add Transfer Production', 'Tambah Transfer Produksi - X.NMSA.FATH.7777 - 4', 'success', 'plus', 1, 1, 1, '2023-01-21 10:16:04', '2023-01-21 10:16:04'),
(1499, 'Update Label Detail', 'Update Label Detail - X.NMSA.FATH.7777 - 4', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:16:04', '2023-01-21 10:16:04'),
(1500, 'Update Transfer Production', 'Update Transfer Produksi - X.NMSA.FATH.7777 - 4', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:16:08', '2023-01-21 10:16:08'),
(1501, 'Save Cracking', 'Simpan Cracking - X.NMSA.FATH.7777 - 4', 'success', 'plus', 1, 1, 1, '2023-01-21 10:16:08', '2023-01-21 10:16:08'),
(1502, 'Update Cracking Without Save', 'Update Tanpa Cracking - X.NMSA.FATH.7777', 'danger', 'trash', 1, 1, 1, '2023-01-21 10:16:09', '2023-01-21 10:16:09'),
(1503, 'Add Share Line', 'Tambah Share Line - X.NMSA.FATH.7777', 'success', 'plus', 1, 1, 1, '2023-01-21 10:16:21', '2023-01-21 10:16:21'),
(1504, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.7777 - 4 - Nutmeg 80-85', 'success', 'plus', 1, 1, 1, '2023-01-21 10:17:07', '2023-01-21 10:17:07'),
(1505, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.7777 - 4', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:17:07', '2023-01-21 10:17:07'),
(1506, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.7777 - 4 - Nutmeg 80-85', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:17:12', '2023-01-21 10:17:12'),
(1507, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.FATH.7777 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 10:17:17', '2023-01-21 10:17:17'),
(1508, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.FATH.7777 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 10:17:17', '2023-01-21 10:17:17'),
(1509, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg 80-85 - Label: Y.NM80.FATH.7777/210123/Ai.3', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:17:27', '2023-01-21 10:17:27'),
(1510, 'Add Label', 'Tambah Label Berhasil - X.NMSA.FATH.9999', 'success', 'plus', 1, 1, 1, '2023-01-21 10:24:46', '2023-01-21 10:24:46'),
(1511, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.FATH.9999/1', 'success', 'plus', 1, 1, 1, '2023-01-21 10:24:52', '2023-01-21 10:24:52'),
(1512, 'Update Detail Label', 'Update Detail Label - X.NMSA.FATH.9999/1', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:24:54', '2023-01-21 10:24:54'),
(1513, 'Print Detail Label', 'Print Detail Label - X.NMSA.FATH.9999/1', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 10:24:54', '2023-01-21 10:24:54'),
(1514, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.FATH.9999/2', 'success', 'plus', 1, 1, 1, '2023-01-21 10:24:56', '2023-01-21 10:24:56'),
(1515, 'Update Detail Label', 'Update Detail Label - X.NMSA.FATH.9999/2', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:25:03', '2023-01-21 10:25:03'),
(1516, 'Print Detail Label', 'Print Detail Label - X.NMSA.FATH.9999/2', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 10:25:03', '2023-01-21 10:25:03'),
(1517, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.FATH.9999/3', 'success', 'plus', 1, 1, 1, '2023-01-21 10:25:05', '2023-01-21 10:25:05'),
(1518, 'Update Detail Label', 'Update Detail Label - X.NMSA.FATH.9999/3', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:25:07', '2023-01-21 10:25:07'),
(1519, 'Print Detail Label', 'Print Detail Label - X.NMSA.FATH.9999/3', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 10:25:07', '2023-01-21 10:25:07'),
(1520, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.FATH.9999/4', 'success', 'plus', 1, 1, 1, '2023-01-21 10:25:08', '2023-01-21 10:25:08'),
(1521, 'Update Detail Label', 'Update Detail Label - X.NMSA.FATH.9999/4', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:25:11', '2023-01-21 10:25:11'),
(1522, 'Print Detail Label', 'Print Detail Label - X.NMSA.FATH.9999/4', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 10:25:11', '2023-01-21 10:25:11'),
(1523, 'Add Transfer Production', 'Tambah Transfer Produksi. X.NMSA.FATH.9999 - 2023-01-21', 'success', 'plus', 1, 1, 1, '2023-01-21 10:25:20', '2023-01-21 10:25:20'),
(1524, 'Add Transfer Production', 'Tambah Transfer Produksi - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 10:25:35', '2023-01-21 10:25:35'),
(1525, 'Update Label Detail', 'Update Label Detail - X.NMSA.FATH.9999 - 1', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:25:35', '2023-01-21 10:25:35'),
(1526, 'Add Transfer Production', 'Tambah Transfer Produksi - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 10:25:41', '2023-01-21 10:25:41'),
(1527, 'Update Label Detail', 'Update Label Detail - X.NMSA.FATH.9999 - 2', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:25:41', '2023-01-21 10:25:41'),
(1528, 'Update Transfer Production', 'Update Transfer Produksi - X.NMSA.FATH.9999 - 1', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:25:44', '2023-01-21 10:25:44'),
(1529, 'Save Cracking', 'Simpan Cracking - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 10:25:44', '2023-01-21 10:25:44'),
(1530, 'Update Transfer Production', 'Update Transfer Produksi - X.NMSA.FATH.9999 - 2', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:25:48', '2023-01-21 10:25:48'),
(1531, 'Save Cracking', 'Simpan Cracking - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 10:25:48', '2023-01-21 10:25:48'),
(1532, 'Update Cracking Without Save', 'Update Tanpa Cracking - X.NMSA.FATH.9999', 'danger', 'trash', 1, 1, 1, '2023-01-21 10:25:48', '2023-01-21 10:25:48'),
(1533, 'Add Share Line', 'Tambah Share Line - X.NMSA.FATH.9999', 'success', 'plus', 1, 1, 1, '2023-01-21 10:25:57', '2023-01-21 10:25:57'),
(1534, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.9999 - 1 - Nutmeg Abcd', 'success', 'plus', 1, 1, 1, '2023-01-21 10:26:04', '2023-01-21 10:26:04'),
(1535, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.9999 - 1 - Nutmeg Ss', 'success', 'plus', 1, 1, 1, '2023-01-21 10:26:04', '2023-01-21 10:26:04'),
(1536, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.9999 - 1', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:26:04', '2023-01-21 10:26:04'),
(1537, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.9999 - 1 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-21 10:26:12', '2023-01-21 10:26:12'),
(1538, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.9999 - 1 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-21 10:26:12', '2023-01-21 10:26:12'),
(1539, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.9999 - 1', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:26:12', '2023-01-21 10:26:12'),
(1540, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.9999 - 1 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:26:20', '2023-01-21 10:26:20'),
(1541, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.9999 - 1 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:26:21', '2023-01-21 10:26:21'),
(1542, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.9999 - 1 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:26:24', '2023-01-21 10:26:24'),
(1543, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.9999 - 1 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:26:26', '2023-01-21 10:26:26'),
(1544, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 10:26:32', '2023-01-21 10:26:32'),
(1545, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 10:26:32', '2023-01-21 10:26:32'),
(1546, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 10:26:34', '2023-01-21 10:26:34'),
(1547, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 10:26:34', '2023-01-21 10:26:34'),
(1548, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.FATH.9999/210123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:26:47', '2023-01-21 10:26:47'),
(1549, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.FATH.9999/210123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:26:47', '2023-01-21 10:26:47'),
(1550, 'Add Share Line', 'Tambah Share Line - X.NMSA.FATH.9999', 'success', 'plus', 1, 1, 1, '2023-01-21 10:27:02', '2023-01-21 10:27:02'),
(1551, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.9999 - 2 - Nutmeg Abcd', 'success', 'plus', 1, 1, 1, '2023-01-21 10:27:11', '2023-01-21 10:27:11'),
(1552, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.9999 - 2 - Nutmeg Ss', 'success', 'plus', 1, 1, 1, '2023-01-21 10:27:11', '2023-01-21 10:27:11'),
(1553, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.9999 - 2', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:27:11', '2023-01-21 10:27:11'),
(1554, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.9999 - 2 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-21 10:27:19', '2023-01-21 10:27:19'),
(1555, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.9999 - 2 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-21 10:27:19', '2023-01-21 10:27:19'),
(1556, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.9999 - 2', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:27:19', '2023-01-21 10:27:19'),
(1557, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.9999 - 2 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:27:27', '2023-01-21 10:27:27'),
(1558, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.9999 - 2 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:27:29', '2023-01-21 10:27:29'),
(1559, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.9999 - 2 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:27:32', '2023-01-21 10:27:32'),
(1560, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.9999 - 2 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:27:34', '2023-01-21 10:27:34'),
(1561, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 10:27:39', '2023-01-21 10:27:39'),
(1562, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 10:27:39', '2023-01-21 10:27:39'),
(1563, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 10:27:42', '2023-01-21 10:27:42'),
(1564, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 10:27:42', '2023-01-21 10:27:42'),
(1565, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.FATH.9999/210123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:27:55', '2023-01-21 10:27:55'),
(1566, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.FATH.9999/210123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:27:55', '2023-01-21 10:27:55'),
(1567, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Abcd dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-21 10:31:28', '2023-01-21 10:31:28'),
(1568, 'Add Transfer Production', 'Tambah Transfer Produksi. X.NMSA.FATH.9999 - 2023-01-21', 'success', 'plus', 1, 1, 1, '2023-01-21 10:32:03', '2023-01-21 10:32:03'),
(1569, 'Add Transfer Production', 'Tambah Transfer Produksi - X.NMSA.FATH.9999 - 3', 'success', 'plus', 1, 1, 1, '2023-01-21 10:32:32', '2023-01-21 10:32:32'),
(1570, 'Update Label Detail', 'Update Label Detail - X.NMSA.FATH.9999 - 3', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:32:32', '2023-01-21 10:32:32'),
(1571, 'Update Transfer Production', 'Update Transfer Produksi - X.NMSA.FATH.9999 - 3', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:32:35', '2023-01-21 10:32:35'),
(1572, 'Save Cracking', 'Simpan Cracking - X.NMSA.FATH.9999 - 3', 'success', 'plus', 1, 1, 1, '2023-01-21 10:32:35', '2023-01-21 10:32:35'),
(1573, 'Update Cracking Without Save', 'Update Tanpa Cracking - X.NMSA.FATH.9999', 'danger', 'trash', 1, 1, 1, '2023-01-21 10:32:36', '2023-01-21 10:32:36'),
(1574, 'Add Share Line', 'Tambah Share Line - X.NMSA.FATH.9999', 'success', 'plus', 1, 1, 1, '2023-01-21 10:32:47', '2023-01-21 10:32:47'),
(1575, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.9999 - 3 - Nutmeg Abcd', 'success', 'plus', 1, 1, 1, '2023-01-21 10:32:54', '2023-01-21 10:32:54'),
(1576, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.9999 - 3 - Nutmeg Ss', 'success', 'plus', 1, 1, 1, '2023-01-21 10:32:54', '2023-01-21 10:32:54'),
(1577, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.9999 - 3', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:32:54', '2023-01-21 10:32:54'),
(1578, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.9999 - 3 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-21 10:33:01', '2023-01-21 10:33:01'),
(1579, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.9999 - 3 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-21 10:33:01', '2023-01-21 10:33:01'),
(1580, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.9999 - 3', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:33:01', '2023-01-21 10:33:01'),
(1581, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.9999 - 3 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:33:11', '2023-01-21 10:33:11'),
(1582, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.9999 - 3 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:33:14', '2023-01-21 10:33:14'),
(1583, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 10:33:20', '2023-01-21 10:33:20'),
(1584, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 10:33:20', '2023-01-21 10:33:20'),
(1585, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 10:33:23', '2023-01-21 10:33:23'),
(1586, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 10:33:23', '2023-01-21 10:33:23'),
(1587, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.9999 - 3 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:33:31', '2023-01-21 10:33:31'),
(1588, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.9999 - 3 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:33:33', '2023-01-21 10:33:33'),
(1589, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.FATH.9999/210123/Ai.2', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:33:46', '2023-01-21 10:33:46'),
(1590, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.FATH.9999/210123/Ai.2', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:33:46', '2023-01-21 10:33:46'),
(1591, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Ss dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-21 10:34:56', '2023-01-21 10:34:56'),
(1592, 'Add Transfer Production', 'Tambah Transfer Produksi. X.NMSA.FATH.9999 - 2023-01-21', 'success', 'plus', 1, 1, 1, '2023-01-21 10:36:37', '2023-01-21 10:36:37'),
(1593, 'Add Transfer Production', 'Tambah Transfer Produksi - X.NMSA.FATH.9999 - 4', 'success', 'plus', 1, 1, 1, '2023-01-21 10:36:45', '2023-01-21 10:36:45'),
(1594, 'Update Label Detail', 'Update Label Detail - X.NMSA.FATH.9999 - 4', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:36:45', '2023-01-21 10:36:45'),
(1595, 'Update Transfer Production', 'Update Transfer Produksi - X.NMSA.FATH.9999 - 4', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:37:07', '2023-01-21 10:37:07'),
(1596, 'Save Cracking', 'Simpan Cracking - X.NMSA.FATH.9999 - 4', 'success', 'plus', 1, 1, 1, '2023-01-21 10:37:07', '2023-01-21 10:37:07'),
(1597, 'Update Cracking Without Save', 'Update Tanpa Cracking - X.NMSA.FATH.9999', 'danger', 'trash', 1, 1, 1, '2023-01-21 10:37:07', '2023-01-21 10:37:07'),
(1598, 'Add Share Line', 'Tambah Share Line - X.NMSA.FATH.9999', 'success', 'plus', 1, 1, 1, '2023-01-21 10:47:49', '2023-01-21 10:47:49'),
(1599, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.9999 - 4 - Nutmeg Abcd', 'success', 'plus', 1, 1, 1, '2023-01-21 10:48:02', '2023-01-21 10:48:02'),
(1600, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.9999 - 4 - Nutmeg Ss', 'success', 'plus', 1, 1, 1, '2023-01-21 10:48:02', '2023-01-21 10:48:02'),
(1601, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.9999 - 4', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:48:02', '2023-01-21 10:48:02'),
(1602, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.9999 - 4 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-21 10:48:10', '2023-01-21 10:48:10'),
(1603, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.9999 - 4 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-21 10:48:10', '2023-01-21 10:48:10'),
(1604, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.9999 - 4', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:48:10', '2023-01-21 10:48:10'),
(1605, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.9999 - 4 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:48:24', '2023-01-21 10:48:24'),
(1606, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.9999 - 4 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:48:29', '2023-01-21 10:48:29'),
(1607, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.9999 - 4 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:48:33', '2023-01-21 10:48:33'),
(1608, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.9999 - 4 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:48:35', '2023-01-21 10:48:35'),
(1609, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 10:49:09', '2023-01-21 10:49:09'),
(1610, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 10:49:09', '2023-01-21 10:49:09'),
(1611, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 10:49:12', '2023-01-21 10:49:12'),
(1612, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 10:49:12', '2023-01-21 10:49:12'),
(1613, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.FATH.9999/210123/Ai.3', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:49:26', '2023-01-21 10:49:26'),
(1614, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.FATH.9999/210123/Ai.3', 'warning', 'edit', 1, 1, 1, '2023-01-21 10:49:26', '2023-01-21 10:49:26'),
(1615, 'Update Sorting', 'Update Sortir - X.NMSA.FATH.9999 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-21 11:02:41', '2023-01-21 11:02:41'),
(1616, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.FATH.9999 - Nutmeg Ss', 'danger', 'trash', 1, 1, 1, '2023-01-21 11:02:41', '2023-01-21 11:02:41'),
(1617, 'Update Sorting', 'Update Sortir - X.NMSA.FATH.9999 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-21 11:02:43', '2023-01-21 11:02:43'),
(1618, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.FATH.9999 - Nutmeg Abcd', 'danger', 'trash', 1, 1, 1, '2023-01-21 11:02:43', '2023-01-21 11:02:43'),
(1619, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Abcd dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-21 11:43:30', '2023-01-21 11:43:30'),
(1620, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-21 11:57:21', '2023-01-21 11:57:21'),
(1621, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-21 11:58:09', '2023-01-21 11:58:09'),
(1622, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Ss dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-21 11:58:14', '2023-01-21 11:58:14'),
(1623, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 12:00:22', '2023-01-21 12:00:22'),
(1624, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 12:00:22', '2023-01-21 12:00:22'),
(1625, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 12:00:25', '2023-01-21 12:00:25'),
(1626, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 12:00:25', '2023-01-21 12:00:25'),
(1627, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.FATH.9999/210123/Ai.3', 'warning', 'edit', 1, 1, 1, '2023-01-21 12:00:38', '2023-01-21 12:00:38'),
(1628, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.FATH.9999/210123/Ai.3', 'warning', 'edit', 1, 1, 1, '2023-01-21 12:00:38', '2023-01-21 12:00:38'),
(1629, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Ss dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-21 12:05:57', '2023-01-21 12:05:57'),
(1630, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-21 12:06:02', '2023-01-21 12:06:02'),
(1631, 'Update Sorting', 'Update Sortir - X.NMSA.FATH.9999 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-21 12:07:16', '2023-01-21 12:07:16'),
(1632, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.FATH.9999 - Nutmeg Abcd', 'danger', 'trash', 1, 1, 1, '2023-01-21 12:07:16', '2023-01-21 12:07:16'),
(1633, 'Update Sorting', 'Update Sortir - X.NMSA.FATH.9999 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-21 12:07:17', '2023-01-21 12:07:17'),
(1634, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.FATH.9999 - Nutmeg Ss', 'danger', 'trash', 1, 1, 1, '2023-01-21 12:07:17', '2023-01-21 12:07:17'),
(1635, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 12:08:18', '2023-01-21 12:08:18'),
(1636, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 12:08:18', '2023-01-21 12:08:18'),
(1637, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 12:08:21', '2023-01-21 12:08:21'),
(1638, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 12:08:21', '2023-01-21 12:08:21'),
(1639, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.FATH.9999/210123/Ai.3', 'warning', 'edit', 1, 1, 1, '2023-01-21 12:08:48', '2023-01-21 12:08:48'),
(1640, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.FATH.9999/210123/Ai.3', 'warning', 'edit', 1, 1, 1, '2023-01-21 12:08:48', '2023-01-21 12:08:48'),
(1641, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.FATH.9999/5', 'success', 'plus', 1, 1, 1, '2023-01-21 12:10:20', '2023-01-21 12:10:20'),
(1642, 'Update Detail Label', 'Update Detail Label - X.NMSA.FATH.9999/5', 'warning', 'edit', 1, 1, 1, '2023-01-21 12:10:27', '2023-01-21 12:10:27'),
(1643, 'Print Detail Label', 'Print Detail Label - X.NMSA.FATH.9999/5', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 12:10:27', '2023-01-21 12:10:27'),
(1644, 'Update Transfer Production', 'Edit Transfer Produksi Berhasil X.NMSA.FATH.9999 - 2023-01-21', 'warning', 'edit', 1, 1, 1, '2023-01-21 12:10:46', '2023-01-21 12:10:46'),
(1645, 'Add Transfer Production', 'Tambah Transfer Produksi - X.NMSA.FATH.9999 - 5', 'success', 'plus', 1, 1, 1, '2023-01-21 12:11:00', '2023-01-21 12:11:00'),
(1646, 'Update Label Detail', 'Update Label Detail - X.NMSA.FATH.9999 - 5', 'warning', 'edit', 1, 1, 1, '2023-01-21 12:11:00', '2023-01-21 12:11:00'),
(1647, 'Update Transfer Production', 'Update Transfer Produksi - X.NMSA.FATH.9999 - 5', 'warning', 'edit', 1, 1, 1, '2023-01-21 12:11:05', '2023-01-21 12:11:05'),
(1648, 'Save Cracking', 'Simpan Cracking - X.NMSA.FATH.9999 - 5', 'success', 'plus', 1, 1, 1, '2023-01-21 12:11:05', '2023-01-21 12:11:05'),
(1649, 'Update Cracking Without Save', 'Update Tanpa Cracking - X.NMSA.FATH.9999', 'danger', 'trash', 1, 1, 1, '2023-01-21 12:11:05', '2023-01-21 12:11:05'),
(1650, 'Add Share Line', 'Tambah Share Line - X.NMSA.FATH.9999', 'success', 'plus', 1, 1, 1, '2023-01-21 12:11:20', '2023-01-21 12:11:20'),
(1651, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.9999 - 5 - Nutmeg Abcd', 'success', 'plus', 1, 1, 1, '2023-01-21 12:11:27', '2023-01-21 12:11:27'),
(1652, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.9999 - 5 - Nutmeg Ss', 'success', 'plus', 1, 1, 1, '2023-01-21 12:11:27', '2023-01-21 12:11:27'),
(1653, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.9999 - 5', 'warning', 'edit', 1, 1, 1, '2023-01-21 12:11:27', '2023-01-21 12:11:27'),
(1654, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.9999 - 5 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-21 12:11:32', '2023-01-21 12:11:32'),
(1655, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.9999 - 5 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-21 12:11:32', '2023-01-21 12:11:32'),
(1656, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.9999 - 5', 'warning', 'edit', 1, 1, 1, '2023-01-21 12:11:32', '2023-01-21 12:11:32'),
(1657, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.9999 - 5 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-21 12:11:46', '2023-01-21 12:11:46'),
(1658, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.9999 - 5 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-21 12:11:48', '2023-01-21 12:11:48'),
(1659, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.9999 - 5 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-21 12:11:57', '2023-01-21 12:11:57'),
(1660, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.9999 - 5 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-21 12:12:01', '2023-01-21 12:12:01'),
(1661, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 12:12:05', '2023-01-21 12:12:05'),
(1662, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 12:12:05', '2023-01-21 12:12:05'),
(1663, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 12:12:08', '2023-01-21 12:12:08'),
(1664, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 12:12:08', '2023-01-21 12:12:08'),
(1665, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.FATH.9999/210123/Bi.3', 'warning', 'edit', 1, 1, 1, '2023-01-21 12:12:18', '2023-01-21 12:12:18'),
(1666, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.FATH.9999/210123/Bi.3', 'warning', 'edit', 1, 1, 1, '2023-01-21 12:12:18', '2023-01-21 12:12:18'),
(1667, 'Print Finish Ultraviolet', 'Print Finish Ultraviolet - By Product Nutmeg Abcd, Label Y.NMAB.FATH.9999/210123/Ai.3, 2 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 12:41:00', '2023-01-21 12:41:00'),
(1668, 'Print Finish Ultraviolet', 'Print Finish Ultraviolet - By Product Nutmeg Abcd, Label Y.NMAB.FATH.9999/210123/Ai.3, 2 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 12:41:19', '2023-01-21 12:41:19'),
(1669, 'Print Finish Ultraviolet', 'Print Finish Ultraviolet - By Product Nutmeg Abcd, Label Y.NMAB.FATH.9999/210123/Ai.3, 2 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 12:42:29', '2023-01-21 12:42:29'),
(1670, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Abcd dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-21 12:50:09', '2023-01-21 12:50:09'),
(1671, 'Update Sorting', 'Update Sortir - X.NMSA.FATH.9999 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-21 12:50:23', '2023-01-21 12:50:23'),
(1672, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.FATH.9999 - Nutmeg Abcd', 'danger', 'trash', 1, 1, 1, '2023-01-21 12:50:23', '2023-01-21 12:50:23'),
(1673, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 3', 'success', 'plus', 1, 1, 1, '2023-01-21 12:50:28', '2023-01-21 12:50:28'),
(1674, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 3', 'success', 'plus', 1, 1, 1, '2023-01-21 12:50:28', '2023-01-21 12:50:28'),
(1675, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.FATH.9999/210123/Bi.3', 'warning', 'edit', 1, 1, 1, '2023-01-21 12:50:37', '2023-01-21 12:50:37'),
(1676, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-21 13:21:10', '2023-01-21 13:21:10'),
(1677, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-21 13:21:46', '2023-01-21 13:21:46'),
(1678, 'Update Sorting', 'Update Sortir - X.NMSA.FATH.9999 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:21:56', '2023-01-21 13:21:56'),
(1679, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.FATH.9999 - Nutmeg Ss', 'danger', 'trash', 1, 1, 1, '2023-01-21 13:21:56', '2023-01-21 13:21:56'),
(1680, 'Update Sorting', 'Update Sortir - X.NMSA.FATH.9999 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:22:01', '2023-01-21 13:22:01'),
(1681, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.FATH.9999 - Nutmeg Abcd', 'danger', 'trash', 1, 1, 1, '2023-01-21 13:22:01', '2023-01-21 13:22:01'),
(1682, 'Update Sorting', 'Update Sortir - X.NMSA.FATH.9999 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:22:03', '2023-01-21 13:22:03'),
(1683, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.FATH.9999 - Nutmeg Ss', 'danger', 'trash', 1, 1, 1, '2023-01-21 13:22:03', '2023-01-21 13:22:03'),
(1684, 'Update Sorting', 'Update Sortir - X.NMSA.FATH.9999 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:22:26', '2023-01-21 13:22:26'),
(1685, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.FATH.9999 - Nutmeg Abcd', 'danger', 'trash', 1, 1, 1, '2023-01-21 13:22:26', '2023-01-21 13:22:26'),
(1686, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-21 13:22:30', '2023-01-21 13:22:30'),
(1687, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Abcd dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-21 13:22:34', '2023-01-21 13:22:34'),
(1688, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Ss dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-21 13:22:38', '2023-01-21 13:22:38'),
(1689, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 13:22:48', '2023-01-21 13:22:48'),
(1690, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 13:22:48', '2023-01-21 13:22:48'),
(1691, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 13:22:52', '2023-01-21 13:22:52'),
(1692, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 13:22:52', '2023-01-21 13:22:52'),
(1693, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 13:23:00', '2023-01-21 13:23:00'),
(1694, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 13:23:00', '2023-01-21 13:23:00'),
(1695, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 13:23:04', '2023-01-21 13:23:04'),
(1696, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 13:23:04', '2023-01-21 13:23:04'),
(1697, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.FATH.9999/210123/Ai.3', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:23:16', '2023-01-21 13:23:16'),
(1698, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.FATH.9999/210123/Ai.3', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:23:16', '2023-01-21 13:23:16'),
(1699, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.FATH.9999/210123/Bi.3', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:23:27', '2023-01-21 13:23:27'),
(1700, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.FATH.9999/210123/Bi.3', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:23:27', '2023-01-21 13:23:27'),
(1701, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.FATH.9999/6', 'success', 'plus', 1, 1, 1, '2023-01-21 13:24:18', '2023-01-21 13:24:18'),
(1702, 'Update Detail Label', 'Update Detail Label - X.NMSA.FATH.9999/6', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:24:21', '2023-01-21 13:24:21'),
(1703, 'Print Detail Label', 'Print Detail Label - X.NMSA.FATH.9999/6', 'info', 'printer-fill', 1, 1, 1, '2023-01-21 13:24:21', '2023-01-21 13:24:21'),
(1704, 'Update Transfer Production', 'Edit Transfer Produksi Berhasil X.NMSA.FATH.9999 - 2023-01-21', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:24:31', '2023-01-21 13:24:31'),
(1705, 'Add Transfer Production', 'Tambah Transfer Produksi - X.NMSA.FATH.9999 - 6', 'success', 'plus', 1, 1, 1, '2023-01-21 13:24:38', '2023-01-21 13:24:38'),
(1706, 'Update Label Detail', 'Update Label Detail - X.NMSA.FATH.9999 - 6', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:24:38', '2023-01-21 13:24:38'),
(1707, 'Update Transfer Production', 'Update Transfer Produksi - X.NMSA.FATH.9999 - 6', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:24:41', '2023-01-21 13:24:41'),
(1708, 'Save Cracking', 'Simpan Cracking - X.NMSA.FATH.9999 - 6', 'success', 'plus', 1, 1, 1, '2023-01-21 13:24:41', '2023-01-21 13:24:41'),
(1709, 'Update Cracking Without Save', 'Update Tanpa Cracking - X.NMSA.FATH.9999', 'danger', 'trash', 1, 1, 1, '2023-01-21 13:24:42', '2023-01-21 13:24:42'),
(1710, 'Add Lines', 'Tambah Line C', 'success', 'plus', 1, 1, 1, '2023-01-21 13:24:50', '2023-01-21 13:24:50'),
(1711, 'Add Share Line', 'Tambah Share Line - X.NMSA.FATH.9999', 'success', 'plus', 1, 1, 1, '2023-01-21 13:25:03', '2023-01-21 13:25:03'),
(1712, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.9999 - 6 - Nutmeg Abcd', 'success', 'plus', 1, 1, 1, '2023-01-21 13:25:09', '2023-01-21 13:25:09'),
(1713, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.9999 - 6 - Nutmeg Ss', 'success', 'plus', 1, 1, 1, '2023-01-21 13:25:09', '2023-01-21 13:25:09'),
(1714, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.9999 - 6', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:25:09', '2023-01-21 13:25:09'),
(1715, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.9999 - 5 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-21 13:25:15', '2023-01-21 13:25:15'),
(1716, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.9999 - 5 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-21 13:25:15', '2023-01-21 13:25:15'),
(1717, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.9999 - 5', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:25:15', '2023-01-21 13:25:15'),
(1718, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.9999 - 6 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:25:20', '2023-01-21 13:25:20'),
(1719, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.9999 - 6 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:25:22', '2023-01-21 13:25:22'),
(1720, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.9999 - 5 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:25:26', '2023-01-21 13:25:26'),
(1721, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.9999 - 5 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:25:28', '2023-01-21 13:25:28'),
(1722, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 13:25:33', '2023-01-21 13:25:33'),
(1723, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 13:25:33', '2023-01-21 13:25:33'),
(1724, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 13:25:36', '2023-01-21 13:25:36'),
(1725, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 13:25:36', '2023-01-21 13:25:36'),
(1726, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.FATH.9999/210123/Ci.3', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:25:47', '2023-01-21 13:25:47'),
(1727, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.FATH.9999/210123/Ci.3', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:25:47', '2023-01-21 13:25:47'),
(1728, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Abcd dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-21 13:31:02', '2023-01-21 13:31:02'),
(1729, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-21 13:35:08', '2023-01-21 13:35:08'),
(1730, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-21 13:35:23', '2023-01-21 13:35:23'),
(1731, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-21 13:35:25', '2023-01-21 13:35:25'),
(1732, 'Update Sorting', 'Update Sortir - X.NMSA.FATH.9999 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:35:32', '2023-01-21 13:35:32'),
(1733, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.FATH.9999 - Nutmeg Ss', 'danger', 'trash', 1, 1, 1, '2023-01-21 13:35:32', '2023-01-21 13:35:32'),
(1734, 'Update Sorting', 'Update Sortir - X.NMSA.FATH.9999 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:35:34', '2023-01-21 13:35:34'),
(1735, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.FATH.9999 - Nutmeg Abcd', 'danger', 'trash', 1, 1, 1, '2023-01-21 13:35:34', '2023-01-21 13:35:34'),
(1736, 'Update Sorting', 'Update Sortir - X.NMSA.FATH.9999 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:35:37', '2023-01-21 13:35:37'),
(1737, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.FATH.9999 - Nutmeg Ss', 'danger', 'trash', 1, 1, 1, '2023-01-21 13:35:37', '2023-01-21 13:35:37'),
(1738, 'Update Sorting', 'Update Sortir - X.NMSA.FATH.9999 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:35:38', '2023-01-21 13:35:38'),
(1739, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.FATH.9999 - Nutmeg Abcd', 'danger', 'trash', 1, 1, 1, '2023-01-21 13:35:38', '2023-01-21 13:35:38'),
(1740, 'Update Sorting', 'Update Sortir - X.NMSA.FATH.9999 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:35:41', '2023-01-21 13:35:41'),
(1741, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.FATH.9999 - Nutmeg Ss', 'danger', 'trash', 1, 1, 1, '2023-01-21 13:35:41', '2023-01-21 13:35:41'),
(1742, 'Update Sorting', 'Update Sortir - X.NMSA.FATH.9999 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:35:43', '2023-01-21 13:35:43'),
(1743, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.FATH.9999 - Nutmeg Abcd', 'danger', 'trash', 1, 1, 1, '2023-01-21 13:35:43', '2023-01-21 13:35:43'),
(1744, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Abcd dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-21 13:35:54', '2023-01-21 13:35:54'),
(1745, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 13:36:03', '2023-01-21 13:36:03'),
(1746, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 13:36:03', '2023-01-21 13:36:03'),
(1747, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 13:36:05', '2023-01-21 13:36:05'),
(1748, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 13:36:05', '2023-01-21 13:36:05'),
(1749, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.FATH.9999/210123/Ai.3', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:36:17', '2023-01-21 13:36:17'),
(1750, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.FATH.9999/210123/Ai.3', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:36:17', '2023-01-21 13:36:17'),
(1751, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 13:36:21', '2023-01-21 13:36:21'),
(1752, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 13:36:21', '2023-01-21 13:36:21'),
(1753, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 13:36:23', '2023-01-21 13:36:23'),
(1754, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 13:36:23', '2023-01-21 13:36:23'),
(1755, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.FATH.9999/210123/Bi.3', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:36:32', '2023-01-21 13:36:32'),
(1756, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.FATH.9999/210123/Bi.3', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:36:32', '2023-01-21 13:36:32'),
(1757, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 13:36:36', '2023-01-21 13:36:36'),
(1758, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 13:36:36', '2023-01-21 13:36:36'),
(1759, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 13:36:39', '2023-01-21 13:36:39'),
(1760, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 13:36:39', '2023-01-21 13:36:39'),
(1761, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.FATH.9999/210123/Ci.3', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:36:48', '2023-01-21 13:36:48'),
(1762, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.FATH.9999/210123/Ci.3', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:36:48', '2023-01-21 13:36:48'),
(1763, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Abcd dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-21 13:37:00', '2023-01-21 13:37:00'),
(1764, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Ss dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-21 13:38:04', '2023-01-21 13:38:04'),
(1765, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - 2023-01-21 - Shift 1 - P/3 - Developer', 'success', 'plus', 1, 1, 1, '2023-01-21 13:45:42', '2023-01-21 13:45:42'),
(1766, 'Save Rapid Test', 'Simpan Rapid Test Berhasil - 2023-01-21 - P/27', 'success', 'plus', 1, 1, 1, '2023-01-21 13:46:28', '2023-01-21 13:46:28'),
(1767, 'Update Rapid Test', 'Update Rapid Test Berhasil - 2023-01-20 - P/30', 'warning', 'edit', 1, 1, 1, '2023-01-21 13:46:36', '2023-01-21 13:46:36'),
(1768, 'Delete Rapid Test', 'Hapus Rapid Test Berhasil - 2023-01-20 - P/30', 'danger', 'trash', 1, 1, 1, '2023-01-21 13:46:42', '2023-01-21 13:46:42'),
(1769, 'Save Racking', 'Simpan Racking Berhasil - P/29 - I-D5', 'success', 'plus', 1, 1, 1, '2023-01-21 13:47:50', '2023-01-21 13:47:50'),
(1770, 'Delete Racking', 'Hapus Racking Berhasil  - P/29 - I-D5', 'danger', 'trash', 1, 1, 1, '2023-01-21 13:48:22', '2023-01-21 13:48:22'),
(1771, 'Save Racking', 'Simpan Racking Berhasil - P/29 - I-D5', 'success', 'plus', 1, 1, 1, '2023-01-21 13:48:28', '2023-01-21 13:48:28'),
(1772, 'Delete Racking', 'Hapus Racking Berhasil  - P/29 - I-D5', 'danger', 'trash', 1, 1, 1, '2023-01-21 13:48:33', '2023-01-21 13:48:33'),
(1773, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-21 22:10:45', '2023-01-21 22:10:45'),
(1774, 'Add Transfer Finish Ultraviolet', 'Tambah Penggabungan Finish Ultraviolet - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 22:12:23', '2023-01-21 22:12:23'),
(1775, 'Add Transfer Finish Ultraviolet', 'Tambah Penggabungan Finish Ultraviolet - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 22:12:25', '2023-01-21 22:12:25'),
(1776, 'Delete Transfer Ultraviolet', 'Delete Penggabungan Gabung Ultraviolet - 239', 'danger', 'trash', 1, 1, 1, '2023-01-21 22:12:31', '2023-01-21 22:12:31'),
(1777, 'Delete Transfer Ultraviolet', 'Delete Penggabungan Gabung Ultraviolet - 240', 'danger', 'trash', 1, 1, 1, '2023-01-21 22:12:41', '2023-01-21 22:12:41'),
(1778, 'Add Transfer Finish Ultraviolet', 'Tambah Penggabungan Finish Ultraviolet - 1', 'success', 'plus', 1, 1, 1, '2023-01-21 22:12:42', '2023-01-21 22:12:42'),
(1779, 'Add Transfer Finish Ultraviolet', 'Tambah Penggabungan Finish Ultraviolet - 2', 'success', 'plus', 1, 1, 1, '2023-01-21 22:12:42', '2023-01-21 22:12:42');
INSERT INTO `histories` (`id`, `name_history`, `content_history`, `alert_history`, `action_history`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1780, 'Add Transfer Finish Ultraviolet', 'Tambah Penggabungan Finish Ultraviolet - 3', 'success', 'plus', 1, 1, 1, '2023-01-21 22:12:43', '2023-01-21 22:12:43'),
(1781, 'Delete Transfer Ultraviolet', 'Delete Penggabungan Gabung Ultraviolet - 242', 'danger', 'trash', 1, 1, 1, '2023-01-21 22:12:59', '2023-01-21 22:12:59'),
(1782, 'Delete Transfer Ultraviolet', 'Delete Penggabungan Gabung Ultraviolet - 241', 'danger', 'trash', 1, 1, 1, '2023-01-21 22:13:09', '2023-01-21 22:13:09'),
(1783, 'Delete Transfer Ultraviolet', 'Delete Penggabungan Gabung Ultraviolet - 243', 'danger', 'trash', 1, 1, 1, '2023-01-21 22:13:13', '2023-01-21 22:13:13'),
(1784, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-22 20:12:38', '2023-01-22 20:12:38'),
(1785, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-22 20:28:27', '2023-01-22 20:28:27'),
(1786, 'Delete Metal Detector', 'Hapus Metal Detector Berhasil - Shift 2 - P/30', 'danger', 'trash', 1, 1, 1, '2023-01-22 20:44:44', '2023-01-22 20:44:44'),
(1787, 'Reset Detail Metal Detector', 'Reset Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/190123/GB/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-22 20:50:44', '2023-01-22 20:50:44'),
(1788, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/190123/GB/2', 'danger', 'trash', 1, 1, 1, '2023-01-22 20:50:50', '2023-01-22 20:50:50'),
(1789, 'Reset Detail Sample', 'Reset Detail Sample Berhasil - Y.NMSHL.ELM.9999/190123/GB/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-22 20:51:01', '2023-01-22 20:51:01'),
(1790, 'Delete Detail Sample', 'Hapus Detail Sample Berhasil - Y.NMSHL.ELM.9999/190123/GB/1 - 2 Karung', 'danger', 'trash', 1, 1, 1, '2023-01-22 20:51:09', '2023-01-22 20:51:09'),
(1791, 'Delete Sample', 'Hapus Sample Berhasil - Shift 2 - 2023-01-20', 'danger', 'trash', 1, 1, 1, '2023-01-22 20:51:24', '2023-01-22 20:51:24'),
(1792, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-23 10:56:49', '2023-01-23 10:56:49'),
(1793, 'Save Sample', 'Simpan Sample Berhasil - 1 - 2023-01-23', 'success', 'plus', 1, 1, 1, '2023-01-23 10:59:04', '2023-01-23 10:59:04'),
(1794, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.FATH.9999/7', 'success', 'plus', 1, 1, 1, '2023-01-23 10:59:43', '2023-01-23 10:59:43'),
(1795, 'Update Detail Label', 'Update Detail Label - X.NMSA.FATH.9999/7', 'warning', 'edit', 1, 1, 1, '2023-01-23 10:59:46', '2023-01-23 10:59:46'),
(1796, 'Print Detail Label', 'Print Detail Label - X.NMSA.FATH.9999/7', 'info', 'printer-fill', 1, 1, 1, '2023-01-23 10:59:46', '2023-01-23 10:59:46'),
(1797, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.FATH.9999/8', 'success', 'plus', 1, 1, 1, '2023-01-23 10:59:48', '2023-01-23 10:59:48'),
(1798, 'Update Detail Label', 'Update Detail Label - X.NMSA.FATH.9999/8', 'warning', 'edit', 1, 1, 1, '2023-01-23 10:59:50', '2023-01-23 10:59:50'),
(1799, 'Print Detail Label', 'Print Detail Label - X.NMSA.FATH.9999/8', 'info', 'printer-fill', 1, 1, 1, '2023-01-23 10:59:50', '2023-01-23 10:59:50'),
(1800, 'Add Transfer Production', 'Tambah Transfer Produksi. X.NMSA.FATH.9999 - 2023-01-23', 'success', 'plus', 1, 1, 1, '2023-01-23 11:00:18', '2023-01-23 11:00:18'),
(1801, 'Add Transfer Production', 'Tambah Transfer Produksi - X.NMSA.FATH.9999 - 7', 'success', 'plus', 1, 1, 1, '2023-01-23 11:00:36', '2023-01-23 11:00:36'),
(1802, 'Update Label Detail', 'Update Label Detail - X.NMSA.FATH.9999 - 7', 'warning', 'edit', 1, 1, 1, '2023-01-23 11:00:36', '2023-01-23 11:00:36'),
(1803, 'Add Transfer Production', 'Tambah Transfer Produksi - X.NMSA.FATH.9999 - 8', 'success', 'plus', 1, 1, 1, '2023-01-23 11:00:41', '2023-01-23 11:00:41'),
(1804, 'Update Label Detail', 'Update Label Detail - X.NMSA.FATH.9999 - 8', 'warning', 'edit', 1, 1, 1, '2023-01-23 11:00:41', '2023-01-23 11:00:41'),
(1805, 'Update Transfer Production', 'Update Transfer Produksi - X.NMSA.FATH.9999 - 7', 'warning', 'edit', 1, 1, 1, '2023-01-23 11:00:47', '2023-01-23 11:00:47'),
(1806, 'Save Cracking', 'Simpan Cracking - X.NMSA.FATH.9999 - 7', 'success', 'plus', 1, 1, 1, '2023-01-23 11:00:47', '2023-01-23 11:00:47'),
(1807, 'Update Transfer Production', 'Update Transfer Produksi - X.NMSA.FATH.9999 - 8', 'warning', 'edit', 1, 1, 1, '2023-01-23 11:00:50', '2023-01-23 11:00:50'),
(1808, 'Save Cracking', 'Simpan Cracking - X.NMSA.FATH.9999 - 8', 'success', 'plus', 1, 1, 1, '2023-01-23 11:00:50', '2023-01-23 11:00:50'),
(1809, 'Update Cracking Without Save', 'Update Tanpa Cracking - X.NMSA.FATH.9999', 'danger', 'trash', 1, 1, 1, '2023-01-23 11:00:52', '2023-01-23 11:00:52'),
(1810, 'Add Share Line', 'Tambah Share Line - X.NMSA.FATH.9999', 'success', 'plus', 1, 1, 1, '2023-01-23 11:01:12', '2023-01-23 11:01:12'),
(1811, 'Add Share Line', 'Tambah Share Line - X.NMSA.FATH.9999', 'success', 'plus', 1, 1, 1, '2023-01-23 11:01:20', '2023-01-23 11:01:20'),
(1812, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.9999 - 7 - Nutmeg Abcd', 'success', 'plus', 1, 1, 1, '2023-01-23 11:01:26', '2023-01-23 11:01:26'),
(1813, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.9999 - 7 - Nutmeg Ss', 'success', 'plus', 1, 1, 1, '2023-01-23 11:01:26', '2023-01-23 11:01:26'),
(1814, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.9999 - 7', 'warning', 'edit', 1, 1, 1, '2023-01-23 11:01:26', '2023-01-23 11:01:26'),
(1815, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.9999 - 7 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-23 11:01:43', '2023-01-23 11:01:43'),
(1816, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.9999 - 7 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-23 11:01:46', '2023-01-23 11:01:46'),
(1817, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.9999 - 7 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-23 11:01:53', '2023-01-23 11:01:53'),
(1818, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.9999 - 7 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-23 11:01:53', '2023-01-23 11:01:53'),
(1819, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.9999 - 7', 'warning', 'edit', 1, 1, 1, '2023-01-23 11:01:53', '2023-01-23 11:01:53'),
(1820, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.9999 - 7 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-23 11:01:55', '2023-01-23 11:01:55'),
(1821, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.9999 - 7 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-23 11:01:56', '2023-01-23 11:01:56'),
(1822, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-23 11:02:01', '2023-01-23 11:02:01'),
(1823, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-23 11:02:01', '2023-01-23 11:02:01'),
(1824, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-23 11:02:04', '2023-01-23 11:02:04'),
(1825, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-23 11:02:04', '2023-01-23 11:02:04'),
(1826, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.FATH.9999/230123/Ai.2', 'warning', 'edit', 1, 1, 1, '2023-01-23 11:02:17', '2023-01-23 11:02:17'),
(1827, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.FATH.9999/230123/Ai.2', 'warning', 'edit', 1, 1, 1, '2023-01-23 11:02:17', '2023-01-23 11:02:17'),
(1828, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.9999 - 8 - Nutmeg Abcd', 'success', 'plus', 1, 1, 1, '2023-01-23 11:02:41', '2023-01-23 11:02:41'),
(1829, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.9999 - 8 - Nutmeg Ss', 'success', 'plus', 1, 1, 1, '2023-01-23 11:02:41', '2023-01-23 11:02:41'),
(1830, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.9999 - 8', 'warning', 'edit', 1, 1, 1, '2023-01-23 11:02:41', '2023-01-23 11:02:41'),
(1831, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.9999 - 8 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-23 11:02:47', '2023-01-23 11:02:47'),
(1832, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.9999 - 8 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-23 11:02:47', '2023-01-23 11:02:47'),
(1833, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.9999 - 8', 'warning', 'edit', 1, 1, 1, '2023-01-23 11:02:47', '2023-01-23 11:02:47'),
(1834, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.9999 - 8 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-23 11:02:49', '2023-01-23 11:02:49'),
(1835, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.9999 - 8 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-23 11:02:50', '2023-01-23 11:02:50'),
(1836, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.9999 - 8 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-23 11:02:54', '2023-01-23 11:02:54'),
(1837, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.9999 - 8 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-23 11:02:59', '2023-01-23 11:02:59'),
(1838, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-23 11:03:04', '2023-01-23 11:03:04'),
(1839, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-23 11:03:04', '2023-01-23 11:03:04'),
(1840, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-23 11:03:06', '2023-01-23 11:03:06'),
(1841, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-23 11:03:06', '2023-01-23 11:03:06'),
(1842, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.FATH.9999/230123/Bi.2', 'warning', 'edit', 1, 1, 1, '2023-01-23 11:03:16', '2023-01-23 11:03:16'),
(1843, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.FATH.9999/230123/Bi.2', 'warning', 'edit', 1, 1, 1, '2023-01-23 11:03:16', '2023-01-23 11:03:16'),
(1844, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Abcd dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-23 11:03:33', '2023-01-23 11:03:33'),
(1845, 'Save Sample', 'Simpan Sample Berhasil - 1 - 2023-01-23', 'success', 'plus', 1, 1, 1, '2023-01-23 11:04:03', '2023-01-23 11:04:03'),
(1846, 'Delete Detail Sample', 'Hapus Detail Sample Berhasil - Y.NMAB.FATH.9999/230123/GB/1 - 1 Karung', 'danger', 'trash', 1, 1, 1, '2023-01-23 11:04:20', '2023-01-23 11:04:20'),
(1847, 'Delete Sample', 'Hapus Sample Berhasil - Shift 1 - 2023-01-23', 'danger', 'trash', 1, 1, 1, '2023-01-23 11:04:26', '2023-01-23 11:04:26'),
(1848, 'Logout', 'Logout berhasil', 'success', 'user-remove', 1, 1, 1, '2023-01-23 11:15:13', '2023-01-23 11:15:13'),
(1849, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-23 14:58:23', '2023-01-23 14:58:23'),
(1850, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-24 09:36:54', '2023-01-24 09:36:54'),
(1851, 'Reset Detail Metal Detector', 'Reset Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/140123/Ai.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:39:02', '2023-01-24 09:39:02'),
(1852, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/140123/Ai.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:39:10', '2023-01-24 09:39:10'),
(1853, 'Reset Detail Metal Detector', 'Reset Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/140123/Bi.1/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:39:15', '2023-01-24 09:39:15'),
(1854, 'Print Pallet Label', 'Print Pallet Label - P/27', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 09:46:07', '2023-01-24 09:46:07'),
(1855, 'Print Rack Label', 'Print Rack Label - I-A1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 09:46:16', '2023-01-24 09:46:16'),
(1856, 'Add Supplier', 'Tambah Supplier: ENRC - Enrico', 'success', 'plus', 1, 1, 1, '2023-01-24 09:46:31', '2023-01-24 09:46:31'),
(1857, 'Add Label', 'Tambah Label Berhasil - X.NMSA.ENRC.1515', 'success', 'plus', 1, 1, 1, '2023-01-24 09:46:48', '2023-01-24 09:46:48'),
(1858, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.ENRC.1515/1', 'success', 'plus', 1, 1, 1, '2023-01-24 09:47:09', '2023-01-24 09:47:09'),
(1859, 'Update Detail Label', 'Update Detail Label - X.NMSA.ENRC.1515/1', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:47:17', '2023-01-24 09:47:17'),
(1860, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.ENRC.1515/2', 'success', 'plus', 1, 1, 1, '2023-01-24 09:47:19', '2023-01-24 09:47:19'),
(1861, 'Update Detail Label', 'Update Detail Label - X.NMSA.ENRC.1515/2', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:47:21', '2023-01-24 09:47:21'),
(1862, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.ENRC.1515/3', 'success', 'plus', 1, 1, 1, '2023-01-24 09:47:22', '2023-01-24 09:47:22'),
(1863, 'Update Detail Label', 'Update Detail Label - X.NMSA.ENRC.1515/3', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:47:24', '2023-01-24 09:47:24'),
(1864, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.ENRC.1515/4', 'success', 'plus', 1, 1, 1, '2023-01-24 09:47:24', '2023-01-24 09:47:24'),
(1865, 'Update Detail Label', 'Update Detail Label - X.NMSA.ENRC.1515/4', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:47:26', '2023-01-24 09:47:26'),
(1866, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.ENRC.1515/5', 'success', 'plus', 1, 1, 1, '2023-01-24 09:47:27', '2023-01-24 09:47:27'),
(1867, 'Update Detail Label', 'Update Detail Label - X.NMSA.ENRC.1515/5', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:47:29', '2023-01-24 09:47:29'),
(1868, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.ENRC.1515/6', 'success', 'plus', 1, 1, 1, '2023-01-24 09:47:30', '2023-01-24 09:47:30'),
(1869, 'Update Detail Label', 'Update Detail Label - X.NMSA.ENRC.1515/6', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:47:32', '2023-01-24 09:47:32'),
(1870, 'Add Transfer Production', 'Tambah Transfer Produksi. X.NMSA.ENRC.1515 - 2023-01-24', 'success', 'plus', 1, 1, 1, '2023-01-24 09:48:10', '2023-01-24 09:48:10'),
(1871, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.ENRC.1515/7', 'success', 'plus', 1, 1, 1, '2023-01-24 09:48:20', '2023-01-24 09:48:20'),
(1872, 'Update Detail Label', 'Update Detail Label - X.NMSA.ENRC.1515/7', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:48:35', '2023-01-24 09:48:35'),
(1873, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.ENRC.1515/8', 'success', 'plus', 1, 1, 1, '2023-01-24 09:48:36', '2023-01-24 09:48:36'),
(1874, 'Update Detail Label', 'Update Detail Label - X.NMSA.ENRC.1515/8', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:48:38', '2023-01-24 09:48:38'),
(1875, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.ENRC.1515/9', 'success', 'plus', 1, 1, 1, '2023-01-24 09:48:39', '2023-01-24 09:48:39'),
(1876, 'Update Detail Label', 'Update Detail Label - X.NMSA.ENRC.1515/9', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:48:41', '2023-01-24 09:48:41'),
(1877, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.ENRC.1515/10', 'success', 'plus', 1, 1, 1, '2023-01-24 09:48:41', '2023-01-24 09:48:41'),
(1878, 'Update Detail Label', 'Update Detail Label - X.NMSA.ENRC.1515/10', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:48:44', '2023-01-24 09:48:44'),
(1879, 'Add Transfer Production', 'Tambah Transfer Produksi - X.NMSA.ENRC.1515 - 1', 'success', 'plus', 1, 1, 1, '2023-01-24 09:49:11', '2023-01-24 09:49:11'),
(1880, 'Update Label Detail', 'Update Label Detail - X.NMSA.ENRC.1515 - 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:49:11', '2023-01-24 09:49:11'),
(1881, 'Add Transfer Production', 'Tambah Transfer Produksi - X.NMSA.ENRC.1515 - 2', 'success', 'plus', 1, 1, 1, '2023-01-24 09:49:16', '2023-01-24 09:49:16'),
(1882, 'Update Label Detail', 'Update Label Detail - X.NMSA.ENRC.1515 - 2', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:49:16', '2023-01-24 09:49:16'),
(1883, 'Add Transfer Production', 'Tambah Transfer Produksi - X.NMSA.ENRC.1515 - 3', 'success', 'plus', 1, 1, 1, '2023-01-24 09:49:21', '2023-01-24 09:49:21'),
(1884, 'Update Label Detail', 'Update Label Detail - X.NMSA.ENRC.1515 - 3', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:49:21', '2023-01-24 09:49:21'),
(1885, 'Update Transfer Production', 'Update Transfer Produksi - X.NMSA.ENRC.1515 - 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:51:25', '2023-01-24 09:51:25'),
(1886, 'Save Cracking', 'Simpan Cracking - X.NMSA.ENRC.1515 - 1', 'success', 'plus', 1, 1, 1, '2023-01-24 09:51:25', '2023-01-24 09:51:25'),
(1887, 'Update Transfer Production', 'Update Transfer Produksi - X.NMSA.ENRC.1515 - 2', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:51:31', '2023-01-24 09:51:31'),
(1888, 'Save Cracking', 'Simpan Cracking - X.NMSA.ENRC.1515 - 2', 'success', 'plus', 1, 1, 1, '2023-01-24 09:51:31', '2023-01-24 09:51:31'),
(1889, 'Update Transfer Production', 'Update Transfer Produksi - X.NMSA.ENRC.1515 - 3', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:51:35', '2023-01-24 09:51:35'),
(1890, 'Save Cracking', 'Simpan Cracking - X.NMSA.ENRC.1515 - 3', 'success', 'plus', 1, 1, 1, '2023-01-24 09:51:35', '2023-01-24 09:51:35'),
(1891, 'Update Cracking Without Save', 'Update Tanpa Cracking - X.NMSA.ENRC.1515', 'danger', 'trash', 1, 1, 1, '2023-01-24 09:51:38', '2023-01-24 09:51:38'),
(1892, 'Add Share Line', 'Tambah Share Line - X.NMSA.ENRC.1515', 'success', 'plus', 1, 1, 1, '2023-01-24 09:51:55', '2023-01-24 09:51:55'),
(1893, 'Add Share Line', 'Tambah Share Line - X.NMSA.ENRC.1515', 'success', 'plus', 1, 1, 1, '2023-01-24 09:51:59', '2023-01-24 09:51:59'),
(1894, 'Add Share Line', 'Tambah Share Line - X.NMSA.ENRC.1515', 'success', 'plus', 1, 1, 1, '2023-01-24 09:52:02', '2023-01-24 09:52:02'),
(1895, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ENRC.1515 - 1 - Nutmeg Abcd', 'success', 'plus', 1, 1, 1, '2023-01-24 09:52:32', '2023-01-24 09:52:32'),
(1896, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ENRC.1515 - 1 - Nutmeg Ss', 'success', 'plus', 1, 1, 1, '2023-01-24 09:52:32', '2023-01-24 09:52:32'),
(1897, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ENRC.1515 - 1 - Nutmeg Bwp', 'success', 'plus', 1, 1, 1, '2023-01-24 09:52:32', '2023-01-24 09:52:32'),
(1898, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ENRC.1515 - 1 - Nutmeg 80-85', 'success', 'plus', 1, 1, 1, '2023-01-24 09:52:32', '2023-01-24 09:52:32'),
(1899, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ENRC.1515 - 1 - Shell Of Nutmeg', 'success', 'plus', 1, 1, 1, '2023-01-24 09:52:32', '2023-01-24 09:52:32'),
(1900, 'Update Cracking', 'Update Cracking - X.NMSA.ENRC.1515 - 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:52:32', '2023-01-24 09:52:32'),
(1901, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.ENRC.1515 - 1 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-24 09:52:41', '2023-01-24 09:52:41'),
(1902, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.ENRC.1515 - 1 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-24 09:52:41', '2023-01-24 09:52:41'),
(1903, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.ENRC.1515 - 1 - Debu Shell', 'success', 'plus', 1, 1, 1, '2023-01-24 09:52:41', '2023-01-24 09:52:41'),
(1904, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.ENRC.1515 - 1 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2023-01-24 09:52:41', '2023-01-24 09:52:41'),
(1905, 'Update Cracking', 'Update Cracking - X.NMSA.ENRC.1515 - 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:52:41', '2023-01-24 09:52:41'),
(1906, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ENRC.1515 - 1 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:53:05', '2023-01-24 09:53:05'),
(1907, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ENRC.1515 - 1 - Nutmeg 80-85', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:53:12', '2023-01-24 09:53:12'),
(1908, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ENRC.1515 - 1 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:53:20', '2023-01-24 09:53:20'),
(1909, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ENRC.1515 - 1 - Shell Of Nutmeg', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:53:26', '2023-01-24 09:53:26'),
(1910, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ENRC.1515 - 1 - Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:53:44', '2023-01-24 09:53:44'),
(1911, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.ENRC.1515 - 1 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:53:53', '2023-01-24 09:53:53'),
(1912, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.ENRC.1515 - 1 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:53:58', '2023-01-24 09:53:58'),
(1913, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.ENRC.1515 - 1 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:54:02', '2023-01-24 09:54:02'),
(1914, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.ENRC.1515 - 1 - Debu Shell', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:54:06', '2023-01-24 09:54:06'),
(1915, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.ENRC.1515 - 1', 'success', 'plus', 1, 1, 1, '2023-01-24 09:54:18', '2023-01-24 09:54:18'),
(1916, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.ENRC.1515/240123/Ai.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 09:54:18', '2023-01-24 09:54:18'),
(1917, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Debu Shell - X.NMSA.ENRC.1515 - 2', 'success', 'plus', 1, 1, 1, '2023-01-24 09:54:21', '2023-01-24 09:54:21'),
(1918, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Debu Shell - Label: Z.DS.ENRC.1515/240123/Ai.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 09:54:21', '2023-01-24 09:54:21'),
(1919, 'Add Cutting Finish', 'Tambah Cutting Finish - X.NMSA.ENRC.1515 - 1 - Nutmeg Bwp', 'success', 'plus', 1, 1, 1, '2023-01-24 09:54:33', '2023-01-24 09:54:33'),
(1920, 'Update Sorting Finish', 'Update Sortir Finish - X.NMSA.ENRC.1515 - 1 - Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:54:33', '2023-01-24 09:54:33'),
(1921, 'Save Cutting Finish', 'Simpan Cutting Finish Berhasil - X.NMSA.ENRC.1515 - 1 - Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:54:40', '2023-01-24 09:54:40'),
(1922, 'Save Cutting Reject', 'Simpan Cutting Reject Berhasil - X.NMSA.ENRC.1515 - 1 - Jamur Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:54:47', '2023-01-24 09:54:47'),
(1923, 'Save Cutting Jamur', 'Simpan Cutting Jamur Berhasil - X.NMSA.ENRC.1515 - 1 - Debu Ayakan Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:54:54', '2023-01-24 09:54:54'),
(1924, 'Save Cutting Tracing', 'Simpan Cutting Produk Baru Berhasil - X.NMSA.ENRC.1515 - 1 - Nutmeg Broken', 'success', 'plus', 1, 1, 1, '2023-01-24 09:55:10', '2023-01-24 09:55:10'),
(1925, 'Update Cutting Old Finish Product', 'Update Cutting Produk Finish Lama Berhasil - X.NMSA.ENRC.1515 - 1 - Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:55:10', '2023-01-24 09:55:10'),
(1926, 'Update Cutting Old Reject Product', 'Update Cutting Produk Reject Lama Berhasil - X.NMSA.ENRC.1515 - 1 - 0', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:55:10', '2023-01-24 09:55:10'),
(1927, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Jamur Nutmeg Bwp - X.NMSA.ENRC.1515 - 2', 'success', 'plus', 1, 1, 1, '2023-01-24 09:55:21', '2023-01-24 09:55:21'),
(1928, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Jamur Nutmeg Bwp - Label: Z.JNB.ENRC.1515/240123/Ai.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 09:55:21', '2023-01-24 09:55:21'),
(1929, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Broken - X.NMSA.ENRC.1515 - 2', 'success', 'plus', 1, 1, 1, '2023-01-24 09:56:03', '2023-01-24 09:56:03'),
(1930, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Broken - X.NMSA.ENRC.1515 - 2', 'success', 'plus', 1, 1, 1, '2023-01-24 09:56:03', '2023-01-24 09:56:03'),
(1931, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.ENRC.1515 - 3', 'success', 'plus', 1, 1, 1, '2023-01-24 09:56:29', '2023-01-24 09:56:29'),
(1932, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.ENRC.1515 - 3', 'success', 'plus', 1, 1, 1, '2023-01-24 09:56:29', '2023-01-24 09:56:29'),
(1933, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.ENRC.1515 - 4', 'success', 'plus', 1, 1, 1, '2023-01-24 09:56:35', '2023-01-24 09:56:35'),
(1934, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.ENRC.1515 - 4', 'success', 'plus', 1, 1, 1, '2023-01-24 09:56:35', '2023-01-24 09:56:35'),
(1935, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.ENRC.1515 - 5', 'success', 'plus', 1, 1, 1, '2023-01-24 09:56:41', '2023-01-24 09:56:41'),
(1936, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.ENRC.1515 - 5', 'success', 'plus', 1, 1, 1, '2023-01-24 09:56:41', '2023-01-24 09:56:41'),
(1937, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.ENRC.1515 - 6', 'success', 'plus', 1, 1, 1, '2023-01-24 09:57:03', '2023-01-24 09:57:03'),
(1938, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.ENRC.1515 - 6', 'success', 'plus', 1, 1, 1, '2023-01-24 09:57:03', '2023-01-24 09:57:03'),
(1939, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.ENRC.1515 - 7', 'success', 'plus', 1, 1, 1, '2023-01-24 09:57:06', '2023-01-24 09:57:06'),
(1940, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.ENRC.1515 - 7', 'success', 'plus', 1, 1, 1, '2023-01-24 09:57:06', '2023-01-24 09:57:06'),
(1941, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Kulit Tempel - X.NMSA.ENRC.1515 - 8', 'success', 'plus', 1, 1, 1, '2023-01-24 09:57:10', '2023-01-24 09:57:10'),
(1942, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Kulit Tempel - Label: Z.KT.ENRC.1515/240123/Ai.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 09:57:10', '2023-01-24 09:57:10'),
(1943, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg Broken - X.NMSA.ENRC.1515 - 257', 'success', 'plus', 1, 1, 1, '2023-01-24 09:57:22', '2023-01-24 09:57:22'),
(1944, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg 80-85 - X.NMSA.ENRC.1515 - 259', 'success', 'plus', 1, 1, 1, '2023-01-24 09:57:26', '2023-01-24 09:57:26'),
(1945, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg Abcd - X.NMSA.ENRC.1515 - 261', 'success', 'plus', 1, 1, 1, '2023-01-24 09:57:32', '2023-01-24 09:57:32'),
(1946, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg Ss - X.NMSA.ENRC.1515 - 263', 'success', 'plus', 1, 1, 1, '2023-01-24 09:57:35', '2023-01-24 09:57:35'),
(1947, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Jamur Abcd Visual - X.NMSA.ENRC.1515 - 265', 'success', 'plus', 1, 1, 1, '2023-01-24 09:57:37', '2023-01-24 09:57:37'),
(1948, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Jamur Ss Visual - X.NMSA.ENRC.1515 - 267', 'success', 'plus', 1, 1, 1, '2023-01-24 09:57:39', '2023-01-24 09:57:39'),
(1949, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ENRC.1515 - 2 - Nutmeg Abcd', 'success', 'plus', 1, 1, 1, '2023-01-24 09:58:19', '2023-01-24 09:58:19'),
(1950, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ENRC.1515 - 2 - Nutmeg Ss', 'success', 'plus', 1, 1, 1, '2023-01-24 09:58:19', '2023-01-24 09:58:19'),
(1951, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ENRC.1515 - 2 - Nutmeg Bwp', 'success', 'plus', 1, 1, 1, '2023-01-24 09:58:19', '2023-01-24 09:58:19'),
(1952, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ENRC.1515 - 2 - Nutmeg 80-85', 'success', 'plus', 1, 1, 1, '2023-01-24 09:58:19', '2023-01-24 09:58:19'),
(1953, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ENRC.1515 - 2 - Shell Of Nutmeg', 'success', 'plus', 1, 1, 1, '2023-01-24 09:58:19', '2023-01-24 09:58:19'),
(1954, 'Update Cracking', 'Update Cracking - X.NMSA.ENRC.1515 - 2', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:58:19', '2023-01-24 09:58:19'),
(1955, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.ENRC.1515 - 2 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-24 09:58:27', '2023-01-24 09:58:27'),
(1956, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.ENRC.1515 - 2 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-24 09:58:27', '2023-01-24 09:58:27'),
(1957, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.ENRC.1515 - 2 - Debu Shell', 'success', 'plus', 1, 1, 1, '2023-01-24 09:58:27', '2023-01-24 09:58:27'),
(1958, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.ENRC.1515 - 2 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2023-01-24 09:58:27', '2023-01-24 09:58:27'),
(1959, 'Update Cracking', 'Update Cracking - X.NMSA.ENRC.1515 - 2', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:58:27', '2023-01-24 09:58:27'),
(1960, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ENRC.1515 - 2 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:58:37', '2023-01-24 09:58:37'),
(1961, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ENRC.1515 - 2 - Nutmeg 80-85', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:58:41', '2023-01-24 09:58:41'),
(1962, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ENRC.1515 - 2 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:58:46', '2023-01-24 09:58:46'),
(1963, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ENRC.1515 - 2 - Shell Of Nutmeg', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:58:59', '2023-01-24 09:58:59'),
(1964, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ENRC.1515 - 2 - Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:59:05', '2023-01-24 09:59:05'),
(1965, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.ENRC.1515 - 2 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:59:23', '2023-01-24 09:59:23'),
(1966, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.ENRC.1515 - 2 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:59:28', '2023-01-24 09:59:28'),
(1967, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.ENRC.1515 - 2 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:59:35', '2023-01-24 09:59:35'),
(1968, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.ENRC.1515 - 2 - Debu Shell', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:59:40', '2023-01-24 09:59:40'),
(1969, 'Add Cutting Finish', 'Tambah Cutting Finish - X.NMSA.ENRC.1515 - 2 - Nutmeg Bwp', 'success', 'plus', 1, 1, 1, '2023-01-24 09:59:48', '2023-01-24 09:59:48'),
(1970, 'Update Sorting Finish', 'Update Sortir Finish - X.NMSA.ENRC.1515 - 2 - Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:59:48', '2023-01-24 09:59:48'),
(1971, 'Save Cutting Finish', 'Simpan Cutting Finish Berhasil - X.NMSA.ENRC.1515 - 2 - Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:59:54', '2023-01-24 09:59:54'),
(1972, 'Save Cutting Reject', 'Simpan Cutting Reject Berhasil - X.NMSA.ENRC.1515 - 2 - Jamur Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-24 09:59:59', '2023-01-24 09:59:59'),
(1973, 'Save Cutting Jamur', 'Simpan Cutting Jamur Berhasil - X.NMSA.ENRC.1515 - 2 - Debu Ayakan Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:00:02', '2023-01-24 10:00:02'),
(1974, 'Save Cutting Tracing', 'Simpan Cutting Produk Baru Berhasil - X.NMSA.ENRC.1515 - 2 - Nutmeg Broken', 'success', 'plus', 1, 1, 1, '2023-01-24 10:00:09', '2023-01-24 10:00:09'),
(1975, 'Update Cutting Old Finish Product', 'Update Cutting Produk Finish Lama Berhasil - X.NMSA.ENRC.1515 - 2 - Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:00:09', '2023-01-24 10:00:09'),
(1976, 'Update Cutting Old Reject Product', 'Update Cutting Produk Reject Lama Berhasil - X.NMSA.ENRC.1515 - 2 - 0', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:00:09', '2023-01-24 10:00:09'),
(1977, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Broken - X.NMSA.ENRC.1515 - 1', 'success', 'plus', 1, 1, 1, '2023-01-24 10:00:45', '2023-01-24 10:00:45'),
(1978, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Broken - X.NMSA.ENRC.1515 - 1', 'success', 'plus', 1, 1, 1, '2023-01-24 10:00:45', '2023-01-24 10:00:45'),
(1979, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.ENRC.1515 - 2', 'success', 'plus', 1, 1, 1, '2023-01-24 10:00:49', '2023-01-24 10:00:49'),
(1980, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.ENRC.1515 - 2', 'success', 'plus', 1, 1, 1, '2023-01-24 10:00:49', '2023-01-24 10:00:49'),
(1981, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.ENRC.1515 - 3', 'success', 'plus', 1, 1, 1, '2023-01-24 10:00:54', '2023-01-24 10:00:54'),
(1982, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.ENRC.1515 - 3', 'success', 'plus', 1, 1, 1, '2023-01-24 10:00:54', '2023-01-24 10:00:54'),
(1983, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.ENRC.1515 - 4', 'success', 'plus', 1, 1, 1, '2023-01-24 10:01:11', '2023-01-24 10:01:11'),
(1984, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.ENRC.1515 - 4', 'success', 'plus', 1, 1, 1, '2023-01-24 10:01:11', '2023-01-24 10:01:11'),
(1985, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.ENRC.1515 - 5', 'success', 'plus', 1, 1, 1, '2023-01-24 10:01:17', '2023-01-24 10:01:17'),
(1986, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.ENRC.1515/240123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 10:01:17', '2023-01-24 10:01:17'),
(1987, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Kulit Tempel - X.NMSA.ENRC.1515 - 5', 'success', 'plus', 1, 1, 1, '2023-01-24 10:01:19', '2023-01-24 10:01:19'),
(1988, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Kulit Tempel - Label: Z.KT.ENRC.1515/240123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 10:01:19', '2023-01-24 10:01:19'),
(1989, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Debu Shell - X.NMSA.ENRC.1515 - 5', 'success', 'plus', 1, 1, 1, '2023-01-24 10:01:20', '2023-01-24 10:01:20'),
(1990, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Debu Shell - Label: Z.DS.ENRC.1515/240123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 10:01:20', '2023-01-24 10:01:20'),
(1991, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Jamur Nutmeg Bwp - X.NMSA.ENRC.1515 - 5', 'success', 'plus', 1, 1, 1, '2023-01-24 10:01:25', '2023-01-24 10:01:25'),
(1992, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Jamur Nutmeg Bwp - Label: Z.JNB.ENRC.1515/240123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 10:01:25', '2023-01-24 10:01:25'),
(1993, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.ENRC.1515 - 5', 'success', 'plus', 1, 1, 1, '2023-01-24 10:01:48', '2023-01-24 10:01:48'),
(1994, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.ENRC.1515 - 5', 'success', 'plus', 1, 1, 1, '2023-01-24 10:01:48', '2023-01-24 10:01:48'),
(1995, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.ENRC.1515 - 6', 'success', 'plus', 1, 1, 1, '2023-01-24 10:01:53', '2023-01-24 10:01:53'),
(1996, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.ENRC.1515 - 6', 'success', 'plus', 1, 1, 1, '2023-01-24 10:01:53', '2023-01-24 10:01:53'),
(1997, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg Broken - X.NMSA.ENRC.1515 - 270', 'success', 'plus', 1, 1, 1, '2023-01-24 10:02:00', '2023-01-24 10:02:00'),
(1998, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg 80-85 - X.NMSA.ENRC.1515 - 272', 'success', 'plus', 1, 1, 1, '2023-01-24 10:02:07', '2023-01-24 10:02:07'),
(1999, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg Abcd - X.NMSA.ENRC.1515 - 274', 'success', 'plus', 1, 1, 1, '2023-01-24 10:02:10', '2023-01-24 10:02:10'),
(2000, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg Ss - X.NMSA.ENRC.1515 - 276', 'success', 'plus', 1, 1, 1, '2023-01-24 10:02:17', '2023-01-24 10:02:17'),
(2001, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Jamur Abcd Visual - X.NMSA.ENRC.1515 - 282', 'success', 'plus', 1, 1, 1, '2023-01-24 10:02:25', '2023-01-24 10:02:25'),
(2002, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Jamur Ss Visual - X.NMSA.ENRC.1515 - 284', 'success', 'plus', 1, 1, 1, '2023-01-24 10:02:28', '2023-01-24 10:02:28'),
(2003, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ENRC.1515 - 3 - Nutmeg Abcd', 'success', 'plus', 1, 1, 1, '2023-01-24 10:09:11', '2023-01-24 10:09:11'),
(2004, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ENRC.1515 - 3 - Nutmeg Ss', 'success', 'plus', 1, 1, 1, '2023-01-24 10:09:11', '2023-01-24 10:09:11'),
(2005, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ENRC.1515 - 3 - Nutmeg Bwp', 'success', 'plus', 1, 1, 1, '2023-01-24 10:09:11', '2023-01-24 10:09:11'),
(2006, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ENRC.1515 - 3 - Nutmeg 80-85', 'success', 'plus', 1, 1, 1, '2023-01-24 10:09:11', '2023-01-24 10:09:11'),
(2007, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ENRC.1515 - 3 - Shell Of Nutmeg', 'success', 'plus', 1, 1, 1, '2023-01-24 10:09:11', '2023-01-24 10:09:11'),
(2008, 'Update Cracking', 'Update Cracking - X.NMSA.ENRC.1515 - 3', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:09:11', '2023-01-24 10:09:11'),
(2009, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.ENRC.1515 - 3 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-24 10:09:37', '2023-01-24 10:09:37'),
(2010, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.ENRC.1515 - 3 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-24 10:09:37', '2023-01-24 10:09:37'),
(2011, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.ENRC.1515 - 3 - Debu Shell', 'success', 'plus', 1, 1, 1, '2023-01-24 10:09:37', '2023-01-24 10:09:37'),
(2012, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.ENRC.1515 - 3 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2023-01-24 10:09:37', '2023-01-24 10:09:37'),
(2013, 'Update Cracking', 'Update Cracking - X.NMSA.ENRC.1515 - 3', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:09:37', '2023-01-24 10:09:37'),
(2014, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ENRC.1515 - 3 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:09:49', '2023-01-24 10:09:49'),
(2015, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ENRC.1515 - 3 - Nutmeg 80-85', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:09:52', '2023-01-24 10:09:52'),
(2016, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ENRC.1515 - 3 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:09:57', '2023-01-24 10:09:57'),
(2017, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ENRC.1515 - 3 - Shell Of Nutmeg', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:10:01', '2023-01-24 10:10:01'),
(2018, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ENRC.1515 - 3 - Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:10:06', '2023-01-24 10:10:06'),
(2019, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.ENRC.1515 - 3 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:10:16', '2023-01-24 10:10:16'),
(2020, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.ENRC.1515 - 3 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:10:38', '2023-01-24 10:10:38'),
(2021, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.ENRC.1515 - 3 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:10:40', '2023-01-24 10:10:40'),
(2022, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.ENRC.1515 - 3 - Debu Shell', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:10:44', '2023-01-24 10:10:44'),
(2023, 'Add Cutting Finish', 'Tambah Cutting Finish - X.NMSA.ENRC.1515 - 3 - Nutmeg Bwp', 'success', 'plus', 1, 1, 1, '2023-01-24 10:10:54', '2023-01-24 10:10:54'),
(2024, 'Update Sorting Finish', 'Update Sortir Finish - X.NMSA.ENRC.1515 - 3 - Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:10:54', '2023-01-24 10:10:54'),
(2025, 'Save Cutting Finish', 'Simpan Cutting Finish Berhasil - X.NMSA.ENRC.1515 - 3 - Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:11:05', '2023-01-24 10:11:05'),
(2026, 'Save Cutting Reject', 'Simpan Cutting Reject Berhasil - X.NMSA.ENRC.1515 - 3 - Jamur Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:11:09', '2023-01-24 10:11:09'),
(2027, 'Save Cutting Jamur', 'Simpan Cutting Jamur Berhasil - X.NMSA.ENRC.1515 - 3 - Debu Ayakan Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:11:11', '2023-01-24 10:11:11'),
(2028, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.ENRC.1515 - 1', 'success', 'plus', 1, 1, 1, '2023-01-24 10:11:18', '2023-01-24 10:11:18'),
(2029, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.ENRC.1515/240123/Ci.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 10:11:18', '2023-01-24 10:11:18'),
(2030, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Jamur Nutmeg Bwp - X.NMSA.ENRC.1515 - 4', 'success', 'plus', 1, 1, 1, '2023-01-24 10:11:21', '2023-01-24 10:11:21'),
(2031, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Jamur Nutmeg Bwp - Label: Z.JNB.ENRC.1515/240123/Ci.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 10:11:21', '2023-01-24 10:11:21'),
(2032, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Kulit Tempel - X.NMSA.ENRC.1515 - 4', 'success', 'plus', 1, 1, 1, '2023-01-24 10:11:23', '2023-01-24 10:11:23'),
(2033, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Kulit Tempel - Label: Z.KT.ENRC.1515/240123/Ci.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 10:11:23', '2023-01-24 10:11:23'),
(2034, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.ENRC.1515 - 3 - Debu Shell', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:11:45', '2023-01-24 10:11:45'),
(2035, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Debu Shell - X.NMSA.ENRC.1515 - 4', 'success', 'plus', 1, 1, 1, '2023-01-24 10:11:52', '2023-01-24 10:11:52'),
(2036, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Debu Shell - Label: Z.DS.ENRC.1515/240123/Ci.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 10:11:52', '2023-01-24 10:11:52'),
(2037, 'Save Cutting Tracing', 'Simpan Cutting Produk Baru Berhasil - X.NMSA.ENRC.1515 - 3 - Nutmeg Broken', 'success', 'plus', 1, 1, 1, '2023-01-24 10:12:24', '2023-01-24 10:12:24'),
(2038, 'Update Cutting Old Finish Product', 'Update Cutting Produk Finish Lama Berhasil - X.NMSA.ENRC.1515 - 3 - Nutmeg Bwp', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:12:24', '2023-01-24 10:12:24'),
(2039, 'Update Cutting Old Reject Product', 'Update Cutting Produk Reject Lama Berhasil - X.NMSA.ENRC.1515 - 3 - 0', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:12:24', '2023-01-24 10:12:24'),
(2040, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Broken - X.NMSA.ENRC.1515 - 4', 'success', 'plus', 1, 1, 1, '2023-01-24 10:12:39', '2023-01-24 10:12:39'),
(2041, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Broken - X.NMSA.ENRC.1515 - 4', 'success', 'plus', 1, 1, 1, '2023-01-24 10:12:39', '2023-01-24 10:12:39'),
(2042, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg 80-85 - X.NMSA.ENRC.1515 - 5', 'success', 'plus', 1, 1, 1, '2023-01-24 10:12:44', '2023-01-24 10:12:44'),
(2043, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg 80-85 - X.NMSA.ENRC.1515 - 5', 'success', 'plus', 1, 1, 1, '2023-01-24 10:12:44', '2023-01-24 10:12:44'),
(2044, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.ENRC.1515 - 6', 'success', 'plus', 1, 1, 1, '2023-01-24 10:12:51', '2023-01-24 10:12:51'),
(2045, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.ENRC.1515 - 6', 'success', 'plus', 1, 1, 1, '2023-01-24 10:12:51', '2023-01-24 10:12:51'),
(2046, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.ENRC.1515 - 7', 'success', 'plus', 1, 1, 1, '2023-01-24 10:12:59', '2023-01-24 10:12:59'),
(2047, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.ENRC.1515 - 7', 'success', 'plus', 1, 1, 1, '2023-01-24 10:12:59', '2023-01-24 10:12:59'),
(2048, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.ENRC.1515 - 8', 'success', 'plus', 1, 1, 1, '2023-01-24 10:13:07', '2023-01-24 10:13:07'),
(2049, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.ENRC.1515 - 8', 'success', 'plus', 1, 1, 1, '2023-01-24 10:13:07', '2023-01-24 10:13:07'),
(2050, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.ENRC.1515 - 9', 'success', 'plus', 1, 1, 1, '2023-01-24 10:13:11', '2023-01-24 10:13:11'),
(2051, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.ENRC.1515 - 9', 'success', 'plus', 1, 1, 1, '2023-01-24 10:13:11', '2023-01-24 10:13:11'),
(2052, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg Broken - X.NMSA.ENRC.1515 - 290', 'success', 'plus', 1, 1, 1, '2023-01-24 10:13:15', '2023-01-24 10:13:15'),
(2053, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg 80-85 - X.NMSA.ENRC.1515 - 292', 'success', 'plus', 1, 1, 1, '2023-01-24 10:13:17', '2023-01-24 10:13:17'),
(2054, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg Abcd - X.NMSA.ENRC.1515 - 294', 'success', 'plus', 1, 1, 1, '2023-01-24 10:13:20', '2023-01-24 10:13:20'),
(2055, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg Ss - X.NMSA.ENRC.1515 - 296', 'success', 'plus', 1, 1, 1, '2023-01-24 10:13:24', '2023-01-24 10:13:24'),
(2056, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Jamur Abcd Visual - X.NMSA.ENRC.1515 - 298', 'success', 'plus', 1, 1, 1, '2023-01-24 10:13:27', '2023-01-24 10:13:27'),
(2057, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Jamur Ss Visual - X.NMSA.ENRC.1515 - 300', 'success', 'plus', 1, 1, 1, '2023-01-24 10:13:29', '2023-01-24 10:13:29'),
(2058, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Broken - Label: Y.NMBR.ENRC.1515/240123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:14:12', '2023-01-24 10:14:12'),
(2059, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg 80-85 - Label: Y.N80.ENRC.1515/240123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:14:12', '2023-01-24 10:14:12'),
(2060, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.ENRC.1515/240123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:14:12', '2023-01-24 10:14:12'),
(2061, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Broken - Label: Y.NMBR.ENRC.1515/240123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:14:55', '2023-01-24 10:14:55'),
(2062, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg 80-85 - Label: Y.N80.ENRC.1515/240123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:14:55', '2023-01-24 10:14:55'),
(2063, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.ENRC.1515/240123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:14:55', '2023-01-24 10:14:55'),
(2064, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.ENRC.1515/240123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:14:55', '2023-01-24 10:14:55'),
(2065, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg 80-85 - Label: Y.N80.ENRC.1515/240123/Ci.1', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:15:33', '2023-01-24 10:15:33'),
(2066, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.ENRC.1515/240123/Ci.1', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:15:33', '2023-01-24 10:15:33'),
(2067, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.ENRC.1515/240123/Ci.1', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:15:45', '2023-01-24 10:15:45'),
(2068, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Broken dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 10:16:27', '2023-01-24 10:16:27'),
(2069, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Ss dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 10:16:56', '2023-01-24 10:16:56'),
(2070, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-24 10:44:56', '2023-01-24 10:44:56'),
(2071, 'Print Finish Ultraviolet', 'Print Finish Ultraviolet - By Product Nutmeg Abcd, Label Y.NMAB.ENRC.1515/240123/Ci.1, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 10:51:14', '2023-01-24 10:51:14'),
(2072, 'Print Finish Ultraviolet', 'Print Finish Ultraviolet - By Product Nutmeg Broken, Label ,  Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 10:51:22', '2023-01-24 10:51:22'),
(2073, 'Print Finish Ultraviolet', 'Print Finish Ultraviolet - By Product Nutmeg Broken, Label Y.NMBR.ENRC.1515/240123/Bi.1, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 10:51:41', '2023-01-24 10:51:41'),
(2074, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Abcd Visual - Label: Z.JAV.ENRC.1515/240123/Ci.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 10:52:52', '2023-01-24 10:52:52'),
(2075, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Ss Visual - Label: Z.JSV.ENRC.1515/240123/Ci.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 10:52:52', '2023-01-24 10:52:52');
INSERT INTO `histories` (`id`, `name_history`, `content_history`, `alert_history`, `action_history`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(2076, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.ENRC.1515, No Karung 297', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 10:52:55', '2023-01-24 10:52:55'),
(2077, 'Update Not Ultraviolet', 'Update Bukan Ultraviolet By Product, Product: Jamur Ss Visual - Label: Z.JSSV.MOLD.ENRC.1515/240123/Ci.1', 'warning', 'edit', 1, 1, 1, '2023-01-24 10:53:49', '2023-01-24 10:53:49'),
(2078, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Ss Visual - Label: Z.JSV.ENRC.1515/240123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 10:54:15', '2023-01-24 10:54:15'),
(2079, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Ss Visual - Label: Z.JSV.ENRC.1515/240123/Ai.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 10:54:19', '2023-01-24 10:54:19'),
(2080, 'Add Remaining of UV', 'Tambah Sisa Hasil Jamur Ss Visual dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 10:54:30', '2023-01-24 10:54:30'),
(2081, 'Print Remaining UV Reject Ultraviolet', 'Print Sisa Hasil Ultraviolet Reject - By Product Jamur Ss Visual, Label Z.JSV.ENRC.1515/240123/GB, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 10:54:31', '2023-01-24 10:54:31'),
(2082, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.ENRC.1515, No Karung 299', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 10:55:04', '2023-01-24 10:55:04'),
(2083, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-24 10:55:15', '2023-01-24 10:55:15'),
(2084, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.ENRC.1515, No Karung 283', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:05:09', '2023-01-24 11:05:09'),
(2085, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.ENRC.1515, No Karung 281', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:05:15', '2023-01-24 11:05:15'),
(2086, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.ENRC.1515, No Karung 297', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:05:21', '2023-01-24 11:05:21'),
(2087, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.ENRC.1515, No Karung 264', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:05:34', '2023-01-24 11:05:34'),
(2088, 'Update Sorting', 'Update Sortir - X.NMSA.ENRC.1515 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:05:40', '2023-01-24 11:05:40'),
(2089, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ENRC.1515 - Jamur Abcd Visual', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:05:40', '2023-01-24 11:05:40'),
(2090, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.ENRC.1515 - 10', 'success', 'plus', 1, 1, 1, '2023-01-24 11:05:44', '2023-01-24 11:05:44'),
(2091, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.ENRC.1515 - 10', 'success', 'plus', 1, 1, 1, '2023-01-24 11:05:44', '2023-01-24 11:05:44'),
(2092, 'Save Sample', 'Simpan Sample Berhasil - 2 - 2023-01-24', 'success', 'plus', 1, 1, 1, '2023-01-24 11:13:31', '2023-01-24 11:13:31'),
(2093, 'Add Remaining of UV', 'Tambah Sisa Hasil Shell Of Nutmeg dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 11:13:48', '2023-01-24 11:13:48'),
(2094, 'Save Sample', 'Simpan Sample Berhasil - 2 - 2023-01-24', 'success', 'plus', 1, 1, 1, '2023-01-24 11:14:04', '2023-01-24 11:14:04'),
(2095, 'Add Remaining of UV', 'Tambah Sisa Hasil Jamur Ss Visual dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 11:15:59', '2023-01-24 11:15:59'),
(2096, 'Print Remaining UV Reject Ultraviolet', 'Print Sisa Hasil Ultraviolet Reject - By Product Jamur Ss Visual, Label Z.JSV.ENRC.1515/240123/GB, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:15:59', '2023-01-24 11:15:59'),
(2097, 'Update Sorting', 'Update Sortir - X.NMSA.ENRC.1515 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:26:53', '2023-01-24 11:26:53'),
(2098, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ENRC.1515 - Jamur Ss Visual', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:26:53', '2023-01-24 11:26:53'),
(2099, 'Update Sorting', 'Update Sortir - X.NMSA.ENRC.1515 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:26:55', '2023-01-24 11:26:55'),
(2100, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ENRC.1515 - Jamur Abcd Visual', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:26:55', '2023-01-24 11:26:55'),
(2101, 'Update Sorting', 'Update Sortir - X.NMSA.ENRC.1515 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:26:58', '2023-01-24 11:26:58'),
(2102, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ENRC.1515 - Jamur Abcd Visual', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:26:58', '2023-01-24 11:26:58'),
(2103, 'Update Sorting', 'Update Sortir - X.NMSA.ENRC.1515 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:26:59', '2023-01-24 11:26:59'),
(2104, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ENRC.1515 - Jamur Ss Visual', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:26:59', '2023-01-24 11:26:59'),
(2105, 'Update Sorting', 'Update Sortir - X.NMSA.ENRC.1515 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:27:02', '2023-01-24 11:27:02'),
(2106, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ENRC.1515 - Jamur Ss Visual', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:27:02', '2023-01-24 11:27:02'),
(2107, 'Update Sorting', 'Update Sortir - X.NMSA.ENRC.1515 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:27:04', '2023-01-24 11:27:04'),
(2108, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ENRC.1515 - Jamur Abcd Visual', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:27:04', '2023-01-24 11:27:04'),
(2109, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:27:16', '2023-01-24 11:27:16'),
(2110, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.ENRC.1515 - 6', 'success', 'plus', 1, 1, 1, '2023-01-24 11:27:26', '2023-01-24 11:27:26'),
(2111, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.ENRC.1515 - 6', 'success', 'plus', 1, 1, 1, '2023-01-24 11:27:26', '2023-01-24 11:27:26'),
(2112, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.ENRC.1515 - 7', 'success', 'plus', 1, 1, 1, '2023-01-24 11:27:30', '2023-01-24 11:27:30'),
(2113, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.ENRC.1515 - 7', 'success', 'plus', 1, 1, 1, '2023-01-24 11:27:30', '2023-01-24 11:27:30'),
(2114, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.ENRC.1515 - 5', 'success', 'plus', 1, 1, 1, '2023-01-24 11:27:39', '2023-01-24 11:27:39'),
(2115, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.ENRC.1515 - 5', 'success', 'plus', 1, 1, 1, '2023-01-24 11:27:39', '2023-01-24 11:27:39'),
(2116, 'Update Sorting', 'Update Sortir - X.NMSA.ENRC.1515 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:27:43', '2023-01-24 11:27:43'),
(2117, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ENRC.1515 - Jamur Abcd Visual', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:27:43', '2023-01-24 11:27:43'),
(2118, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.ENRC.1515 - 5', 'success', 'plus', 1, 1, 1, '2023-01-24 11:27:48', '2023-01-24 11:27:48'),
(2119, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.ENRC.1515 - 5', 'success', 'plus', 1, 1, 1, '2023-01-24 11:27:48', '2023-01-24 11:27:48'),
(2120, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.ENRC.1515 - 6', 'success', 'plus', 1, 1, 1, '2023-01-24 11:27:51', '2023-01-24 11:27:51'),
(2121, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.ENRC.1515 - 6', 'success', 'plus', 1, 1, 1, '2023-01-24 11:27:51', '2023-01-24 11:27:51'),
(2122, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.ENRC.1515 - 8', 'success', 'plus', 1, 1, 1, '2023-01-24 11:27:57', '2023-01-24 11:27:57'),
(2123, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.ENRC.1515 - 8', 'success', 'plus', 1, 1, 1, '2023-01-24 11:27:57', '2023-01-24 11:27:57'),
(2124, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.ENRC.1515 - 9', 'success', 'plus', 1, 1, 1, '2023-01-24 11:28:00', '2023-01-24 11:28:00'),
(2125, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.ENRC.1515 - 9', 'success', 'plus', 1, 1, 1, '2023-01-24 11:28:00', '2023-01-24 11:28:00'),
(2126, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Abcd Visual - Label: Z.JAV.ENRC.1515/240123/Ai.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:28:06', '2023-01-24 11:28:06'),
(2127, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Ss Visual - Label: Z.JSV.ENRC.1515/240123/Ai.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:28:06', '2023-01-24 11:28:06'),
(2128, 'Update Not Ultraviolet', 'Update Bukan Ultraviolet By Product, Product: Jamur Abcd Visual - Label: Z.JAV.MLD.UV.ENRC.1515/240123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:29:38', '2023-01-24 11:29:38'),
(2129, 'Update Not Ultraviolet', 'Update Bukan Ultraviolet By Product, Product: Jamur Ss Visual - Label: Z.JSV.MLD.UV.ENRC.1515/240123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:29:38', '2023-01-24 11:29:38'),
(2130, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Abcd Visual - Label: Z.JAV.ENRC.1515/240123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:29:45', '2023-01-24 11:29:45'),
(2131, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Ss Visual - Label: Z.JSV.ENRC.1515/240123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:29:45', '2023-01-24 11:29:45'),
(2132, 'Update Not Ultraviolet', 'Update Bukan Ultraviolet By Product, Product: Jamur Abcd Visual - Label: Z.JAV.MLD.ENRC.1515/240123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:30:00', '2023-01-24 11:30:00'),
(2133, 'Update Not Ultraviolet', 'Update Bukan Ultraviolet By Product, Product: Jamur Ss Visual - Label: Z.JSV.MLD.ENRC.1515/240123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:30:00', '2023-01-24 11:30:00'),
(2134, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Abcd Visual - Label: Z.JAV.ENRC.1515/240123/Ci.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:30:08', '2023-01-24 11:30:08'),
(2135, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Ss Visual - Label: Z.JSV.ENRC.1515/240123/Ci.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:30:08', '2023-01-24 11:30:08'),
(2136, 'Update Not Ultraviolet', 'Update Bukan Ultraviolet By Product, Product: Jamur Abcd Visual - Label: Z.JAV UV.ENRC.1515/240123/Ci.1', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:30:27', '2023-01-24 11:30:27'),
(2137, 'Update Not Ultraviolet', 'Update Bukan Ultraviolet By Product, Product: Jamur Ss Visual - Label: Z.JSV UV.ENRC.1515/240123/Ci.1', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:30:27', '2023-01-24 11:30:27'),
(2138, 'Add Remaining of UV', 'Tambah Sisa Hasil Jamur Abcd Visual dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 11:30:35', '2023-01-24 11:30:35'),
(2139, 'Print Remaining UV Reject Ultraviolet', 'Print Sisa Hasil Ultraviolet Reject - By Product Jamur Abcd Visual, Label Z.JAV.MLD.UV/240123/GB, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:30:36', '2023-01-24 11:30:36'),
(2140, 'Add Remaining of UV', 'Tambah Sisa Hasil Jamur Ss Visual dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 11:30:46', '2023-01-24 11:30:46'),
(2141, 'Print Remaining UV Reject Ultraviolet', 'Print Sisa Hasil Ultraviolet Reject - By Product Jamur Ss Visual, Label Z.JSV.MLD.UV/240123/GB, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:30:46', '2023-01-24 11:30:46'),
(2142, 'Add Remaining of UV', 'Tambah Sisa Hasil Kulit Tempel dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 11:30:58', '2023-01-24 11:30:58'),
(2143, 'Print Remaining UV Reject Ultraviolet', 'Print Sisa Hasil Ultraviolet Reject - By Product Kulit Tempel, Label Z.KT.ENRC.1515/240123/GB, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:30:58', '2023-01-24 11:30:58'),
(2144, 'Add Remaining of UV', 'Tambah Sisa Hasil Jamur Nutmeg Bwp dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 11:31:06', '2023-01-24 11:31:06'),
(2145, 'Print Remaining UV Reject Ultraviolet', 'Print Sisa Hasil Ultraviolet Reject - By Product Jamur Nutmeg Bwp, Label Z.JNB.ENRC.1515/240123/GB, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:31:06', '2023-01-24 11:31:06'),
(2146, 'Add Remaining of UV', 'Tambah Sisa Hasil Debu Shell dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 11:31:13', '2023-01-24 11:31:13'),
(2147, 'Print Remaining UV Reject Ultraviolet', 'Print Sisa Hasil Ultraviolet Reject - By Product Debu Shell, Label Z.DS.ENRC.1515/240123/GB, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:31:13', '2023-01-24 11:31:13'),
(2148, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Uv Nutmeg Broken - Label: Z.JUNB.ENRC.1515/240123/Ai.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:31:41', '2023-01-24 11:31:41'),
(2149, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Uv Nutmeg Broken - Label: Z.JUNB.ENRC.1515/240123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:31:49', '2023-01-24 11:31:49'),
(2150, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Uv Nutmeg Broken - Label: Z.JUNB.ENRC.1515/240123/Ci.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:31:52', '2023-01-24 11:31:52'),
(2151, 'Add Remaining of UV', 'Tambah Sisa Hasil Jamur Uv Nutmeg Broken dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 11:32:01', '2023-01-24 11:32:01'),
(2152, 'Print Remaining UV Reject Ultraviolet', 'Print Sisa Hasil Ultraviolet Reject - By Product Jamur Uv Nutmeg Broken, Label Z.JUNB.ENRC.1515/240123/GB, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:32:01', '2023-01-24 11:32:01'),
(2153, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ENRC.1515 - Jamur Uv Nutmeg Broken', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:32:13', '2023-01-24 11:32:13'),
(2154, 'Delete Detail Sample', 'Hapus Detail Sample Berhasil - Y.SON.ENRC.1515/240123/GB/1 - 8 Karung', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:32:49', '2023-01-24 11:32:49'),
(2155, 'Delete Detail Sample', 'Hapus Detail Sample Berhasil - Y.NMBR.ENRC.1515/240123/GB/1 - 1 Karung', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:32:57', '2023-01-24 11:32:57'),
(2156, 'Delete Detail Sample', 'Hapus Detail Sample Berhasil - Y.NMSS.ENRC.1515/240123/GB/1 - 1 Karung', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:32:57', '2023-01-24 11:32:57'),
(2157, 'Delete Sample', 'Hapus Sample Berhasil - Shift 2 - 2023-01-24', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:33:04', '2023-01-24 11:33:04'),
(2158, 'Delete Sample', 'Hapus Sample Berhasil - Shift 2 - 2023-01-24', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:33:07', '2023-01-24 11:33:07'),
(2159, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:33:19', '2023-01-24 11:33:19'),
(2160, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:33:21', '2023-01-24 11:33:21'),
(2161, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:33:23', '2023-01-24 11:33:23'),
(2162, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:33:29', '2023-01-24 11:33:29'),
(2163, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:33:30', '2023-01-24 11:33:30'),
(2164, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:33:32', '2023-01-24 11:33:32'),
(2165, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:33:33', '2023-01-24 11:33:33'),
(2166, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:33:35', '2023-01-24 11:33:35'),
(2167, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:33:39', '2023-01-24 11:33:39'),
(2168, 'Update Cutting', 'Update Cutting - X.NMSA.ENRC.1515 - Nutmeg Broken', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:33:58', '2023-01-24 11:33:58'),
(2169, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ENRC.1515 - Nutmeg Broken', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:33:58', '2023-01-24 11:33:58'),
(2170, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Broken - X.NMSA.ENRC.1515 - 7', 'success', 'plus', 1, 1, 1, '2023-01-24 11:34:02', '2023-01-24 11:34:02'),
(2171, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Broken - X.NMSA.ENRC.1515 - 7', 'success', 'plus', 1, 1, 1, '2023-01-24 11:34:02', '2023-01-24 11:34:02'),
(2172, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Broken - Label: Y.NMBR.ENRC.1515/240123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:34:14', '2023-01-24 11:34:14'),
(2173, 'Update Sorting', 'Update Sortir - X.NMSA.ENRC.1515 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:35:49', '2023-01-24 11:35:49'),
(2174, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ENRC.1515 - Jamur Ss Visual', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:35:49', '2023-01-24 11:35:49'),
(2175, 'Add Remaining of UV', 'Tambah Sisa Hasil Jamur Ss Visual dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 11:36:06', '2023-01-24 11:36:06'),
(2176, 'Print Remaining UV Reject Ultraviolet', 'Print Sisa Hasil Ultraviolet Reject - By Product Jamur Ss Visual, Label Z.JSV.MLD.UV/240123/GB, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:36:06', '2023-01-24 11:36:06'),
(2177, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.ENRC.1515 - 9', 'success', 'plus', 1, 1, 1, '2023-01-24 11:36:15', '2023-01-24 11:36:15'),
(2178, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.ENRC.1515 - 9', 'success', 'plus', 1, 1, 1, '2023-01-24 11:36:15', '2023-01-24 11:36:15'),
(2179, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Ss Visual - Label: Z.JSV.ENRC.1515/240123/Ci.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:36:48', '2023-01-24 11:36:48'),
(2180, 'Add Remaining of UV', 'Tambah Sisa Hasil Jamur Ss Visual dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 11:36:54', '2023-01-24 11:36:54'),
(2181, 'Print Remaining UV Reject Ultraviolet', 'Print Sisa Hasil Ultraviolet Reject - By Product Jamur Ss Visual, Label Z.JSV.MLD.UV/240123/GB, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:36:54', '2023-01-24 11:36:54'),
(2182, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Jamur Ss Visual - X.NMSA.ENRC.1515 - 311', 'success', 'plus', 1, 1, 1, '2023-01-24 11:38:18', '2023-01-24 11:38:18'),
(2183, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.ENRC.1515, No Karung 311', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:38:18', '2023-01-24 11:38:18'),
(2184, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Jamur Ss Visual - X.NMSA.ENRC.1515 - 317', 'success', 'plus', 1, 1, 1, '2023-01-24 11:38:23', '2023-01-24 11:38:23'),
(2185, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.ENRC.1515, No Karung 317', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:38:24', '2023-01-24 11:38:24'),
(2186, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Uv Jamur Ss Visual - Label: Z.JUJSV.ENRC.1515/240123/Ai.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:39:00', '2023-01-24 11:39:00'),
(2187, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Uv Jamur Ss Visual - Label: Z.JUJSV.ENRC.1515/240123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:39:06', '2023-01-24 11:39:06'),
(2188, 'Add Remaining of UV', 'Tambah Sisa Hasil Jamur Uv Jamur Ss Visual dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 11:39:13', '2023-01-24 11:39:13'),
(2189, 'Print Remaining UV Reject Ultraviolet', 'Print Sisa Hasil Ultraviolet Reject - By Product Jamur Uv Jamur Ss Visual, Label Z.JUJSV.ENRC.1515/240123/GB, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:39:13', '2023-01-24 11:39:13'),
(2190, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Jamur Ss Visual - X.NMSA.ENRC.1515 - 332', 'success', 'plus', 1, 1, 1, '2023-01-24 11:39:31', '2023-01-24 11:39:31'),
(2191, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.ENRC.1515, No Karung 332', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:39:31', '2023-01-24 11:39:31'),
(2192, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Uv Jamur Ss Visual - Label: Z.JUJSV.ENRC.1515/240123/Ci.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:39:35', '2023-01-24 11:39:35'),
(2193, 'Add Remaining of UV', 'Tambah Sisa Hasil Jamur Uv Jamur Ss Visual dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 11:39:45', '2023-01-24 11:39:45'),
(2194, 'Print Remaining UV Reject Ultraviolet', 'Print Sisa Hasil Ultraviolet Reject - By Product Jamur Uv Jamur Ss Visual, Label Z.JUJSV.ENRC.1515/240123/GB, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:39:45', '2023-01-24 11:39:45'),
(2195, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg 80-85 dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 11:42:34', '2023-01-24 11:42:34'),
(2196, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:42:39', '2023-01-24 11:42:39'),
(2197, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Jamur Abcd Visual - X.NMSA.ENRC.1515 - 319', 'success', 'plus', 1, 1, 1, '2023-01-24 11:44:51', '2023-01-24 11:44:51'),
(2198, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.ENRC.1515, No Karung 319', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:44:51', '2023-01-24 11:44:51'),
(2199, 'Update Not Ultraviolet', 'Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.ENRC.1515/240123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:51:32', '2023-01-24 11:51:32'),
(2200, 'Update Sorting', 'Update Sortir - X.NMSA.ENRC.1515 - Shell Of Nutmeg', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:51:43', '2023-01-24 11:51:43'),
(2201, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ENRC.1515 - Shell Of Nutmeg', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:51:43', '2023-01-24 11:51:43'),
(2202, 'Delete Sortir', 'Delete Sortir - X.NMSA.ENRC.1515 - 2 - Shell Of Nutmeg', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:52:03', '2023-01-24 11:52:03'),
(2203, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ENRC.1515 - 2 - Shell Of Nutmeg', 'success', 'plus', 1, 1, 1, '2023-01-24 11:52:14', '2023-01-24 11:52:14'),
(2204, 'Update Cracking', 'Update Cracking - X.NMSA.ENRC.1515 - 2', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:52:14', '2023-01-24 11:52:14'),
(2205, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ENRC.1515 - 2 - Shell Of Nutmeg', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:52:21', '2023-01-24 11:52:21'),
(2206, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.ENRC.1515 - 8', 'success', 'plus', 1, 1, 1, '2023-01-24 11:52:25', '2023-01-24 11:52:25'),
(2207, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.ENRC.1515/240123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:52:25', '2023-01-24 11:52:25'),
(2208, 'Update Not Ultraviolet', 'Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.ENRC.1515/240123/Ci.1', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:52:58', '2023-01-24 11:52:58'),
(2209, 'Add Remaining of UV', 'Tambah Sisa Hasil Shell Of Nutmeg dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 11:53:30', '2023-01-24 11:53:30'),
(2210, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:56:11', '2023-01-24 11:56:11'),
(2211, 'Update Sorting', 'Update Sortir - X.NMSA.ENRC.1515 - Shell Of Nutmeg', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:56:18', '2023-01-24 11:56:18'),
(2212, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ENRC.1515 - Shell Of Nutmeg', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:56:18', '2023-01-24 11:56:18'),
(2213, 'Delete Sortir', 'Delete Sortir - X.NMSA.ENRC.1515 - 2 - Shell Of Nutmeg', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:56:23', '2023-01-24 11:56:23'),
(2214, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ENRC.1515 - 2 - Shell Of Nutmeg', 'success', 'plus', 1, 1, 1, '2023-01-24 11:56:28', '2023-01-24 11:56:28'),
(2215, 'Update Cracking', 'Update Cracking - X.NMSA.ENRC.1515 - 2', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:56:28', '2023-01-24 11:56:28'),
(2216, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ENRC.1515 - 2 - Shell Of Nutmeg', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:56:41', '2023-01-24 11:56:41'),
(2217, 'Add Remaining of UV', 'Tambah Sisa Hasil Shell Of Nutmeg dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 11:56:55', '2023-01-24 11:56:55'),
(2218, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.ENRC.1515 - 8', 'success', 'plus', 1, 1, 1, '2023-01-24 11:57:05', '2023-01-24 11:57:05'),
(2219, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.ENRC.1515/240123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:57:05', '2023-01-24 11:57:05'),
(2220, 'Add Remaining of UV', 'Tambah Sisa Hasil Shell Of Nutmeg dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 11:57:24', '2023-01-24 11:57:24'),
(2221, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:57:32', '2023-01-24 11:57:32'),
(2222, 'Update Sorting', 'Update Sortir - X.NMSA.ENRC.1515 - Shell Of Nutmeg', 'warning', 'edit', 1, 1, 1, '2023-01-24 11:57:37', '2023-01-24 11:57:37'),
(2223, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ENRC.1515 - Shell Of Nutmeg', 'danger', 'trash', 1, 1, 1, '2023-01-24 11:57:37', '2023-01-24 11:57:37'),
(2224, 'Add Remaining of UV', 'Tambah Sisa Hasil Shell Of Nutmeg dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 11:57:45', '2023-01-24 11:57:45'),
(2225, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.ENRC.1515 - 8', 'success', 'plus', 1, 1, 1, '2023-01-24 11:57:48', '2023-01-24 11:57:48'),
(2226, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.ENRC.1515/240123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 11:57:48', '2023-01-24 11:57:48'),
(2227, 'Add Remaining of UV', 'Tambah Sisa Hasil Shell Of Nutmeg dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 11:58:02', '2023-01-24 11:58:02'),
(2228, 'Add Remaining of UV', 'Tambah Sisa Hasil Shell Of Nutmeg dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 11:58:09', '2023-01-24 11:58:09'),
(2229, 'Save Sample', 'Simpan Sample Berhasil - 2 - 2023-01-24', 'success', 'plus', 1, 1, 1, '2023-01-24 11:58:22', '2023-01-24 11:58:22'),
(2230, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.ENRC.1515, No Karung 310', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 12:00:22', '2023-01-24 12:00:22'),
(2231, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.ENRC.1515, No Karung 316', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 12:00:29', '2023-01-24 12:00:29'),
(2232, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.ENRC.1515, No Karung 331', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 12:00:36', '2023-01-24 12:00:36'),
(2233, 'Add Remaining of UV', 'Tambah Sisa Hasil Jamur Abcd Visual dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 12:00:53', '2023-01-24 12:00:53'),
(2234, 'Print Remaining UV Reject Ultraviolet', 'Print Sisa Hasil Ultraviolet Reject - By Product Jamur Abcd Visual, Label Z.JAV.MLD.UV/240123/GB, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 12:00:53', '2023-01-24 12:00:53'),
(2235, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-24 12:01:00', '2023-01-24 12:01:00'),
(2236, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.ENRC.1515, No Karung 308', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 12:01:04', '2023-01-24 12:01:04'),
(2237, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.ENRC.1515, No Karung 314', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 12:01:12', '2023-01-24 12:01:12'),
(2238, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.ENRC.1515, No Karung 318', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 12:01:20', '2023-01-24 12:01:20'),
(2239, 'Update Sorting', 'Update Sortir - X.NMSA.ENRC.1515 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-24 12:01:24', '2023-01-24 12:01:24'),
(2240, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ENRC.1515 - Jamur Abcd Visual', 'danger', 'trash', 1, 1, 1, '2023-01-24 12:01:24', '2023-01-24 12:01:24'),
(2241, 'Update Sorting', 'Update Sortir - X.NMSA.ENRC.1515 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-24 12:01:27', '2023-01-24 12:01:27'),
(2242, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ENRC.1515 - Jamur Abcd Visual', 'danger', 'trash', 1, 1, 1, '2023-01-24 12:01:27', '2023-01-24 12:01:27'),
(2243, 'Update Sorting', 'Update Sortir - X.NMSA.ENRC.1515 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-24 12:01:31', '2023-01-24 12:01:31'),
(2244, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.ENRC.1515 - Jamur Abcd Visual', 'danger', 'trash', 1, 1, 1, '2023-01-24 12:01:31', '2023-01-24 12:01:31'),
(2245, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.ENRC.1515 - 8', 'success', 'plus', 1, 1, 1, '2023-01-24 12:01:34', '2023-01-24 12:01:34'),
(2246, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.ENRC.1515 - 8', 'success', 'plus', 1, 1, 1, '2023-01-24 12:01:34', '2023-01-24 12:01:34'),
(2247, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.ENRC.1515 - 8', 'success', 'plus', 1, 1, 1, '2023-01-24 12:02:05', '2023-01-24 12:02:05'),
(2248, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.ENRC.1515 - 8', 'success', 'plus', 1, 1, 1, '2023-01-24 12:02:05', '2023-01-24 12:02:05'),
(2249, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.ENRC.1515 - 10', 'success', 'plus', 1, 1, 1, '2023-01-24 12:02:10', '2023-01-24 12:02:10'),
(2250, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.ENRC.1515 - 10', 'success', 'plus', 1, 1, 1, '2023-01-24 12:02:10', '2023-01-24 12:02:10'),
(2251, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Abcd Visual - Label: Z.JAV.ENRC.1515/240123/Ai.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 12:02:22', '2023-01-24 12:02:22'),
(2252, 'Update Not Ultraviolet', 'Update Bukan Ultraviolet By Product, Product: Jamur Abcd Visual - Label: Z.JAB.MLD.UV.ENRC.1515/240123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-24 12:02:45', '2023-01-24 12:02:45'),
(2253, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Abcd Visual - Label: Z.JAV.ENRC.1515/240123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 12:02:51', '2023-01-24 12:02:51'),
(2254, 'Update Not Ultraviolet', 'Update Bukan Ultraviolet By Product, Product: Jamur Abcd Visual - Label: Z.JAB.UV.ENRC.1515/240123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-24 12:03:12', '2023-01-24 12:03:12'),
(2255, 'Add Remaining of UV', 'Tambah Sisa Hasil Jamur Abcd Visual dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 12:03:22', '2023-01-24 12:03:22'),
(2256, 'Print Remaining UV Reject Ultraviolet', 'Print Sisa Hasil Ultraviolet Reject - By Product Jamur Abcd Visual, Label Z.JAB.MLD.UV/240123/GB, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 12:03:22', '2023-01-24 12:03:22'),
(2257, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.ENRC.1515, No Karung 351', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 12:04:15', '2023-01-24 12:04:15'),
(2258, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Abcd Visual - Label: Z.JAV.ENRC.1515/240123/Ci.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 12:04:19', '2023-01-24 12:04:19'),
(2259, 'Update Not Ultraviolet', 'Update Bukan Ultraviolet By Product, Product: Jamur Abcd Visual - Label: Z.JABV.ENRC.1515/240123/Ci.1', 'warning', 'edit', 1, 1, 1, '2023-01-24 12:04:27', '2023-01-24 12:04:27'),
(2260, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.ENRC.1515, No Karung 351', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 12:04:30', '2023-01-24 12:04:30'),
(2261, 'Add Remaining of UV', 'Tambah Sisa Hasil Jamur Abcd Visual dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 12:05:14', '2023-01-24 12:05:14'),
(2262, 'Print Remaining UV Reject Ultraviolet', 'Print Sisa Hasil Ultraviolet Reject - By Product Jamur Abcd Visual, Label Z.JAB.MLD.UV/240123/GB, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 12:05:14', '2023-01-24 12:05:14'),
(2263, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Shell Of Nutmeg, Label Y.NSON.ENRC.1515/240123/GB, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 12:06:36', '2023-01-24 12:06:36'),
(2264, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Shell Of Nutmeg, Label Y.NSON.ENRC.1515/240123/P, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 12:06:42', '2023-01-24 12:06:42'),
(2265, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.ENRC.1515 - 2 - Shell Of Nutmeg', 'success', 'plus', 1, 1, 1, '2023-01-24 13:40:30', '2023-01-24 13:40:30'),
(2266, 'Update Cracking', 'Update Cracking - X.NMSA.ENRC.1515 - 2', 'warning', 'edit', 1, 1, 1, '2023-01-24 13:40:30', '2023-01-24 13:40:30'),
(2267, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.ENRC.1515 - 2 - Shell Of Nutmeg', 'warning', 'edit', 1, 1, 1, '2023-01-24 13:40:35', '2023-01-24 13:40:35'),
(2268, 'Delete Sortir', 'Delete Sortir - X.NMSA.ENRC.1515 - 2 - Shell Of Nutmeg', 'danger', 'trash', 1, 1, 1, '2023-01-24 13:42:37', '2023-01-24 13:42:37'),
(2269, 'Logout', 'Logout berhasil', 'success', 'user-remove', 1, 1, 1, '2023-01-24 13:47:32', '2023-01-24 13:47:32'),
(2270, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-24 14:51:49', '2023-01-24 14:51:49'),
(2271, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Broken dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 14:52:27', '2023-01-24 14:52:27'),
(2272, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Ss dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 14:52:32', '2023-01-24 14:52:32'),
(2273, 'Add Remaining of UV', 'Tambah Sisa Hasil Debu Shell dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 14:52:50', '2023-01-24 14:52:50'),
(2274, 'Print Remaining UV Reject Ultraviolet', 'Print Sisa Hasil Ultraviolet Reject - By Product Debu Shell, Label Z.DS.ENRC.1515/240123/GB, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 14:52:50', '2023-01-24 14:52:50'),
(2275, 'Add Remaining of UV', 'Tambah Sisa Hasil Kulit Tempel dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-24 14:52:59', '2023-01-24 14:52:59'),
(2276, 'Print Remaining UV Reject Ultraviolet', 'Print Sisa Hasil Ultraviolet Reject - By Product Kulit Tempel, Label Z.KT.ENRC.1515/240123/GB, 1 Karung.', 'info', 'printer-fill', 1, 1, 1, '2023-01-24 14:52:59', '2023-01-24 14:52:59'),
(2277, 'Save Sample', 'Simpan Sample Berhasil - 1 - 2023-01-24', 'success', 'plus', 1, 1, 1, '2023-01-24 14:53:37', '2023-01-24 14:53:37'),
(2278, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMBR.ENRC.1515/240123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 14:54:08', '2023-01-24 14:54:08'),
(2279, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.ENRC.1515/240123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 14:54:10', '2023-01-24 14:54:10'),
(2280, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NSON.ENRC.1515/240123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 14:54:21', '2023-01-24 14:54:21'),
(2281, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NSON.ENRC.1515/240123/GB/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-24 14:54:23', '2023-01-24 14:54:23'),
(2282, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NSON.ENRC.1515/240123/GB/ 3', 'warning', 'edit', 1, 1, 1, '2023-01-24 14:54:26', '2023-01-24 14:54:26'),
(2283, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NSON.ENRC.1515/240123/P/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 14:54:29', '2023-01-24 14:54:29'),
(2284, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - 2023-01-24 - Shift 1 - P/1 - Administrator', 'success', 'plus', 1, 1, 1, '2023-01-24 14:54:42', '2023-01-24 14:54:42'),
(2285, 'Delete Metal Detector', 'Hapus Metal Detector Berhasil - Shift 1 - P/1', 'danger', 'trash', 1, 1, 1, '2023-01-24 14:55:02', '2023-01-24 14:55:02'),
(2286, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - 2023-01-24 - Shift 1 - P/1 - Administrator', 'success', 'plus', 1, 1, 1, '2023-01-24 14:55:10', '2023-01-24 14:55:10'),
(2287, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMBR.ENRC.1515/240123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-24 14:55:47', '2023-01-24 14:55:47'),
(2288, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ENRC.1515/240123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-24 14:55:58', '2023-01-24 14:55:58'),
(2289, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-24 14:56:29', '2023-01-24 14:56:29'),
(2290, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/GB/2', 'success', 'plus', 1, 1, 1, '2023-01-24 14:56:34', '2023-01-24 14:56:34'),
(2291, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/GB/3', 'success', 'plus', 1, 1, 1, '2023-01-24 14:56:37', '2023-01-24 14:56:37'),
(2292, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/P/1', 'success', 'plus', 1, 1, 1, '2023-01-24 14:57:01', '2023-01-24 14:57:01'),
(2293, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMBR.ENRC.1515/240123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 14:57:07', '2023-01-24 14:57:07'),
(2294, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ENRC.1515/240123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 14:57:11', '2023-01-24 14:57:11'),
(2295, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 14:57:17', '2023-01-24 14:57:17'),
(2296, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/GB/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-24 14:57:21', '2023-01-24 14:57:21'),
(2297, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/GB/ 3', 'warning', 'edit', 1, 1, 1, '2023-01-24 14:57:25', '2023-01-24 14:57:25'),
(2298, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/P/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 14:57:29', '2023-01-24 14:57:29'),
(2299, 'Delete Rapid Test', 'Hapus Rapid Test Berhasil - 2023-01-21 - P/27', 'danger', 'trash', 1, 1, 1, '2023-01-24 14:58:28', '2023-01-24 14:58:28'),
(2300, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:01:31', '2023-01-24 15:01:31'),
(2301, 'Delete Racking', 'Hapus Racking Berhasil  - P/3 - I-B2', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:01:37', '2023-01-24 15:01:37'),
(2302, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:01:42', '2023-01-24 15:01:42'),
(2303, 'Delete Racking', 'Hapus Racking Berhasil  - P/2 - I-A2', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:01:46', '2023-01-24 15:01:46'),
(2304, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:01:52', '2023-01-24 15:01:52'),
(2305, 'Delete Racking', 'Hapus Racking Berhasil  - P/1 - I-A1', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:01:57', '2023-01-24 15:01:57'),
(2306, 'Delete Detail Rapid Test', 'Hapus Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:02:13', '2023-01-24 15:02:13'),
(2307, 'Delete Detail Rapid Test', 'Hapus Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:02:13', '2023-01-24 15:02:13'),
(2308, 'Delete Detail Rapid Test', 'Hapus Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:02:13', '2023-01-24 15:02:13'),
(2309, 'Delete Detail Rapid Test', 'Hapus Detail Rapid Test Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:02:13', '2023-01-24 15:02:13'),
(2310, 'Delete Rapid Test', 'Hapus Rapid Test Berhasil - 2023-01-20 - P/1', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:02:20', '2023-01-24 15:02:20'),
(2311, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:02:36', '2023-01-24 15:02:36'),
(2312, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Ai.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:02:36', '2023-01-24 15:02:36'),
(2313, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:02:36', '2023-01-24 15:02:36'),
(2314, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMSS.ELM.9999/140123/Bi.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:02:36', '2023-01-24 15:02:36'),
(2315, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/140123/Ai.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:02:36', '2023-01-24 15:02:36'),
(2316, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMSHL.ELM.9999/140123/Bi.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:02:36', '2023-01-24 15:02:36'),
(2317, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:02:36', '2023-01-24 15:02:36'),
(2318, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Ai.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:02:36', '2023-01-24 15:02:36'),
(2319, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/1', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:02:36', '2023-01-24 15:02:36'),
(2320, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMAB.ELM.9999/140123/Bi.1/2', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:02:36', '2023-01-24 15:02:36'),
(2321, 'Delete Metal Detector', 'Hapus Metal Detector Berhasil - Shift 2 - P/29', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:02:48', '2023-01-24 15:02:48'),
(2322, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMBR.ENRC.1515/240123/GB/1', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:03:03', '2023-01-24 15:03:03'),
(2323, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NMSS.ENRC.1515/240123/GB/1', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:03:03', '2023-01-24 15:03:03'),
(2324, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/GB/1', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:03:03', '2023-01-24 15:03:03'),
(2325, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/GB/2', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:03:03', '2023-01-24 15:03:03'),
(2326, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/GB/3', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:03:03', '2023-01-24 15:03:03'),
(2327, 'Delete Detail Metal Detector', 'Hapus Detail Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/P/1', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:03:03', '2023-01-24 15:03:03'),
(2328, 'Delete Metal Detector', 'Hapus Metal Detector Berhasil - Shift 1 - P/1', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:04:33', '2023-01-24 15:04:33'),
(2329, 'Delete Metal Detector', 'Hapus Metal Detector Berhasil - Shift 2 - P/30', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:05:11', '2023-01-24 15:05:11'),
(2330, 'Delete Rapid Test', 'Hapus Rapid Test Berhasil - 2023-01-20 - P/2', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:05:35', '2023-01-24 15:05:35'),
(2331, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - 2023-01-24 - Shift 1 - P/1 - Administrator', 'success', 'plus', 1, 1, 1, '2023-01-24 15:06:06', '2023-01-24 15:06:06'),
(2332, 'Save Rapid Test', 'Simpan Rapid Test Berhasil - 2023-01-24 - P/2', 'success', 'plus', 1, 1, 1, '2023-01-24 15:06:31', '2023-01-24 15:06:31'),
(2333, 'Delete Metal Detector', 'Hapus Metal Detector Berhasil - Shift 1 - P/1', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:06:41', '2023-01-24 15:06:41'),
(2334, 'Delete Rapid Test', 'Hapus Rapid Test Berhasil - 2023-01-24 - P/2', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:08:12', '2023-01-24 15:08:12'),
(2335, 'Save Rapid Test', 'Simpan Rapid Test Berhasil - 2023-01-24 - P/1', 'success', 'plus', 1, 1, 1, '2023-01-24 15:08:24', '2023-01-24 15:08:24'),
(2336, 'Delete Rapid Test', 'Hapus Rapid Test Berhasil - 2023-01-24 - P/1', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:08:30', '2023-01-24 15:08:30'),
(2337, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - 2023-01-23 - Shift 2 - P/30 - Programmer', 'success', 'plus', 1, 1, 1, '2023-01-24 15:11:27', '2023-01-24 15:11:27'),
(2338, 'Delete Metal Detector', 'Hapus Metal Detector Berhasil - Shift 1 - P/30', 'danger', 'trash', 1, 1, 1, '2023-01-24 15:12:24', '2023-01-24 15:12:24'),
(2339, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - 2023-01-24 - Shift 1 - P/1 - Administrator', 'success', 'plus', 1, 1, 1, '2023-01-24 15:13:10', '2023-01-24 15:13:10'),
(2340, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMBR.ENRC.1515/240123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-24 15:14:54', '2023-01-24 15:14:54'),
(2341, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.ENRC.1515/240123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-24 15:15:00', '2023-01-24 15:15:00'),
(2342, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-24 15:15:07', '2023-01-24 15:15:07'),
(2343, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/GB/2', 'success', 'plus', 1, 1, 1, '2023-01-24 15:15:11', '2023-01-24 15:15:11'),
(2344, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/GB/3', 'success', 'plus', 1, 1, 1, '2023-01-24 15:15:14', '2023-01-24 15:15:14'),
(2345, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/P/1', 'success', 'plus', 1, 1, 1, '2023-01-24 15:15:17', '2023-01-24 15:15:17'),
(2346, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMBR.ENRC.1515/240123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 15:15:23', '2023-01-24 15:15:23'),
(2347, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.ENRC.1515/240123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 15:15:27', '2023-01-24 15:15:27'),
(2348, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 15:15:31', '2023-01-24 15:15:31'),
(2349, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/GB/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-24 15:15:34', '2023-01-24 15:15:34'),
(2350, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/GB/ 3', 'warning', 'edit', 1, 1, 1, '2023-01-24 15:15:38', '2023-01-24 15:15:38'),
(2351, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/P/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 15:15:42', '2023-01-24 15:15:42'),
(2352, 'Reset Detail Metal Detector', 'Reset Detail Metal Detector Berhasil - Y.NMBR.ENRC.1515/240123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 15:16:00', '2023-01-24 15:16:00'),
(2353, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMBR.ENRC.1515/240123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 15:16:03', '2023-01-24 15:16:03'),
(2354, 'Reset Detail Metal Detector', 'Reset Detail Metal Detector Berhasil - Y.NMBR.ENRC.1515/240123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 15:16:50', '2023-01-24 15:16:50'),
(2355, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMBR.ENRC.1515/240123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 15:16:57', '2023-01-24 15:16:57'),
(2356, 'Reset Detail Metal Detector', 'Reset Detail Metal Detector Berhasil - Y.NMBR.ENRC.1515/240123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 15:17:17', '2023-01-24 15:17:17'),
(2357, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMBR.ENRC.1515/240123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-24 15:17:22', '2023-01-24 15:17:22'),
(2358, 'Save Rapid Test', 'Simpan Rapid Test Berhasil - 2023-01-24 - P/1', 'success', 'plus', 1, 1, 1, '2023-01-24 15:17:38', '2023-01-24 15:17:38'),
(2359, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMBR.ENRC.1515/240123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-24 15:18:06', '2023-01-24 15:18:06');
INSERT INTO `histories` (`id`, `name_history`, `content_history`, `alert_history`, `action_history`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(2360, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMSS.ENRC.1515/240123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-24 15:18:14', '2023-01-24 15:18:14'),
(2361, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMBR.ENRC.1515/240123/GB/1', 'warning', 'edit', 1, 1, 1, '2023-01-24 15:18:17', '2023-01-24 15:18:17'),
(2362, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMSS.ENRC.1515/240123/GB/1', 'warning', 'edit', 1, 1, 1, '2023-01-24 15:18:19', '2023-01-24 15:18:19'),
(2363, 'Save Racking', 'Simpan Racking Berhasil - P/1 - IV-E5', 'success', 'plus', 1, 1, 1, '2023-01-24 15:18:35', '2023-01-24 15:18:35'),
(2364, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMSS.ENRC.1515/240123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-24 15:18:42', '2023-01-24 15:18:42'),
(2365, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMBR.ENRC.1515/240123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-24 15:18:50', '2023-01-24 15:18:50'),
(2366, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-24 15:19:12', '2023-01-24 15:19:12'),
(2367, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/GB/2', 'success', 'plus', 1, 1, 1, '2023-01-24 15:19:17', '2023-01-24 15:19:17'),
(2368, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/GB/3', 'success', 'plus', 1, 1, 1, '2023-01-24 15:19:20', '2023-01-24 15:19:20'),
(2369, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/P/1', 'success', 'plus', 1, 1, 1, '2023-01-24 15:19:24', '2023-01-24 15:19:24'),
(2370, 'Save Racking', 'Simpan Racking Berhasil - P/2 - I-D5', 'success', 'plus', 1, 1, 1, '2023-01-24 15:25:18', '2023-01-24 15:25:18'),
(2371, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMSS.ENRC.1515/240123/GB/1 dari P/1 ke P/2', 'warning', 'edit', 1, 1, 1, '2023-01-24 15:25:24', '2023-01-24 15:25:24'),
(2372, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMSS.ENRC.1515/240123/GB/1 dari P/1 ke P/1', 'warning', 'edit', 1, 1, 1, '2023-01-24 15:25:35', '2023-01-24 15:25:35'),
(2373, 'Logout', 'Logout berhasil', 'success', 'user-remove', 1, 1, 1, '2023-01-24 16:19:01', '2023-01-24 16:19:01'),
(2374, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-24 18:31:40', '2023-01-24 18:31:40'),
(2375, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - 2023-01-18 - Shift 1 - P/2 - Administrator', 'success', 'plus', 1, 1, 1, '2023-01-24 18:32:17', '2023-01-24 18:32:17'),
(2376, 'Delete Metal Detector', 'Hapus Metal Detector Berhasil - Shift 2 - P/3', 'danger', 'trash', 1, 1, 1, '2023-01-24 18:32:39', '2023-01-24 18:32:39'),
(2377, 'Save Racking', 'Simpan Racking Berhasil - P/3 - I-A2', 'success', 'plus', 1, 1, 1, '2023-01-24 19:32:22', '2023-01-24 19:32:22'),
(2378, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-25 11:09:08', '2023-01-25 11:09:08'),
(2379, 'Save Rapid Test', 'Simpan Rapid Test Berhasil - 2023-01-26 - P/3', 'success', 'plus', 1, 1, 1, '2023-01-25 11:23:58', '2023-01-25 11:23:58'),
(2380, 'Delete Rapid Test', 'Hapus Rapid Test Berhasil - 2023-01-26 - P/3', 'danger', 'trash', 1, 1, 1, '2023-01-25 11:24:15', '2023-01-25 11:24:15'),
(2381, 'Save Rapid Test', 'Simpan Rapid Test Berhasil - 2023-01-26 - P/2', 'success', 'plus', 1, 1, 1, '2023-01-25 11:24:47', '2023-01-25 11:24:47'),
(2382, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMBR.ENRC.1515/240123/GB/1 dari P/1 ke P/2', 'warning', 'edit', 1, 1, 1, '2023-01-25 11:35:15', '2023-01-25 11:35:15'),
(2383, 'Save Racking', 'Simpan Racking Berhasil - P/27 - I-A1', 'success', 'plus', 1, 1, 1, '2023-01-25 11:58:36', '2023-01-25 11:58:36'),
(2384, 'Finish Rapid Test', 'Finish Rapid Test Berhasil - P/2', 'danger', 'trash', 1, 1, 1, '2023-01-25 11:59:41', '2023-01-25 11:59:41'),
(2385, 'Add Rack Warehouse', 'Tambah Rack pada LORONG 1-A1', 'success', 'plus', 1, 1, 1, '2023-01-25 14:39:01', '2023-01-25 14:39:01'),
(2386, 'Print Rack Label', 'Print Rack Label - LORONG 1-A1', 'info', 'printer-fill', 1, 1, 1, '2023-01-25 14:39:23', '2023-01-25 14:39:23'),
(2387, 'Save Racking', 'Simpan Racking Berhasil - P/28 - LORONG 1-A1', 'success', 'plus', 1, 1, 1, '2023-01-25 14:39:49', '2023-01-25 14:39:49'),
(2388, 'Delete Racking', 'Hapus Racking Berhasil  - P/28 - LORONG 1-A1', 'danger', 'trash', 1, 1, 1, '2023-01-25 14:40:10', '2023-01-25 14:40:10'),
(2389, 'Save Racking', 'Simpan Racking Berhasil - P/28 - II-F1', 'success', 'plus', 1, 1, 1, '2023-01-25 14:40:22', '2023-01-25 14:40:22'),
(2390, 'Delete Racking', 'Hapus Racking Berhasil  - P/28 - II-F1', 'danger', 'trash', 1, 1, 1, '2023-01-25 14:40:38', '2023-01-25 14:40:38'),
(2391, 'Delete Rack Warehouse', 'Hapus Rack LORONG 1-A1', 'danger', 'trash', 1, 1, 1, '2023-01-25 14:40:54', '2023-01-25 14:40:54'),
(2392, 'Save Racking', 'Simpan Racking Berhasil - P/28 - I-C3', 'success', 'plus', 1, 1, 1, '2023-01-25 14:41:14', '2023-01-25 14:41:14'),
(2393, 'Delete Racking', 'Hapus Racking Berhasil  - P/28 - I-C3', 'danger', 'trash', 1, 1, 1, '2023-01-25 14:42:24', '2023-01-25 14:42:24'),
(2394, 'Delete Racking', 'Hapus Racking Berhasil  - P/27 - I-A1', 'danger', 'trash', 1, 1, 1, '2023-01-25 14:51:51', '2023-01-25 14:51:51'),
(2395, 'Delete Racking', 'Hapus Racking Berhasil  - P/3 - I-A2', 'danger', 'trash', 1, 1, 1, '2023-01-25 14:51:56', '2023-01-25 14:51:56'),
(2396, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMBR.ENRC.1515/240123/GB/1', 'danger', 'trash', 1, 1, 1, '2023-01-25 14:52:18', '2023-01-25 14:52:18'),
(2397, 'Delete Racking', 'Hapus Racking Berhasil  - P/2 - I-D5', 'danger', 'trash', 1, 1, 1, '2023-01-25 14:52:32', '2023-01-25 14:52:32'),
(2398, 'Save Racking', 'Simpan Racking Berhasil - P/2 - I-D5', 'success', 'plus', 1, 1, 1, '2023-01-25 14:53:50', '2023-01-25 14:53:50'),
(2399, 'Delete Racking', 'Hapus Racking Berhasil  - P/2 - I-D5', 'danger', 'trash', 1, 1, 1, '2023-01-25 14:54:02', '2023-01-25 14:54:02'),
(2400, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMSS.ENRC.1515/240123/GB/1', 'danger', 'trash', 1, 1, 1, '2023-01-25 14:55:06', '2023-01-25 14:55:06'),
(2401, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NSON.ENRC.1515/240123/GB/1', 'danger', 'trash', 1, 1, 1, '2023-01-25 14:55:06', '2023-01-25 14:55:06'),
(2402, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NSON.ENRC.1515/240123/GB/2', 'danger', 'trash', 1, 1, 1, '2023-01-25 14:55:06', '2023-01-25 14:55:06'),
(2403, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NSON.ENRC.1515/240123/GB/3', 'danger', 'trash', 1, 1, 1, '2023-01-25 14:55:06', '2023-01-25 14:55:06'),
(2404, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NSON.ENRC.1515/240123/P/1', 'danger', 'trash', 1, 1, 1, '2023-01-25 14:55:06', '2023-01-25 14:55:06'),
(2405, 'Delete Racking', 'Hapus Racking Berhasil  - P/1 - IV-E5', 'danger', 'trash', 1, 1, 1, '2023-01-25 14:55:26', '2023-01-25 14:55:26'),
(2406, 'Save Racking', 'Simpan Racking Berhasil - P/28 - IV-E5', 'success', 'plus', 1, 1, 1, '2023-01-25 14:55:43', '2023-01-25 14:55:43'),
(2407, 'Delete Racking', 'Hapus Racking Berhasil  - P/28 - IV-E5', 'danger', 'trash', 1, 1, 1, '2023-01-25 14:56:14', '2023-01-25 14:56:14'),
(2408, 'Save Racking', 'Simpan Racking Berhasil - P/2 - I-D5', 'success', 'plus', 1, 1, 1, '2023-01-25 14:56:28', '2023-01-25 14:56:28'),
(2409, 'Delete Racking', 'Hapus Racking Berhasil  - P/2 - I-D5', 'danger', 'trash', 1, 1, 1, '2023-01-25 14:56:33', '2023-01-25 14:56:33'),
(2410, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-26 15:05:32', '2023-01-26 15:05:32'),
(2411, 'Save Racking', 'Simpan Racking Berhasil - P/1 - I-A1', 'success', 'plus', 1, 1, 1, '2023-01-26 15:06:05', '2023-01-26 15:06:05'),
(2412, 'Save Racking', 'Simpan Racking Berhasil - P/3 - II-F1', 'success', 'plus', 1, 1, 1, '2023-01-26 15:06:15', '2023-01-26 15:06:15'),
(2413, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMBR.ENRC.1515/240123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-26 15:06:52', '2023-01-26 15:06:52'),
(2414, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMBR.ENRC.1515/240123/GB/1 dari P/1 ke P/3', 'warning', 'edit', 1, 1, 1, '2023-01-26 15:06:59', '2023-01-26 15:06:59'),
(2415, 'Logout', 'Logout berhasil', 'success', 'user-remove', 1, 5, 5, '2023-01-26 23:17:51', '2023-01-26 23:17:51'),
(2416, 'Login', 'Login berhasil', 'success', 'user-check', 1, 5, 5, '2023-01-26 23:23:12', '2023-01-26 23:23:12'),
(2417, 'Update Detail Label', 'Update Detail Label - X.NMSA.ELM.9999/1', 'warning', 'edit', 1, 5, 5, '2023-01-26 23:39:05', '2023-01-26 23:39:05'),
(2418, 'Print Detail Label', 'Print Detail Label - X.NMSA.ELM.9999/1', 'info', 'printer-fill', 1, 5, 5, '2023-01-26 23:39:05', '2023-01-26 23:39:05'),
(2419, 'Print Finish Ultraviolet', 'Print Finish Ultraviolet - By Product Nutmeg Broken, Label ,  Karung.', 'info', 'printer-fill', 1, 5, 5, '2023-01-26 23:45:41', '2023-01-26 23:45:41'),
(2420, 'Print Finish Ultraviolet', 'Print Finish Ultraviolet - By Product Nutmeg Ss, Label Y.NMSS.ENRC.1515/240123/Ci.1, 1 Karung.', 'info', 'printer-fill', 1, 5, 5, '2023-01-26 23:45:47', '2023-01-26 23:45:47'),
(2421, 'Print Remaining UV Ultraviolet Finish', 'Print Sisa Hasil Ultraviolet Finish - By Product Nutmeg Broken, Label Y.NMBR.ENRC.1515/240123/GB, 1 Karung.', 'info', 'printer-fill', 1, 5, 5, '2023-01-26 23:46:54', '2023-01-26 23:46:54'),
(2422, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-27 13:16:24', '2023-01-27 13:16:24'),
(2423, 'Reset Detail Metal Detector', 'Reset Detail Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/P/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-27 13:16:34', '2023-01-27 13:16:34'),
(2424, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/P/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-27 13:20:40', '2023-01-27 13:20:40'),
(2425, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMSS.ENRC.1515/240123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-27 13:20:55', '2023-01-27 13:20:55'),
(2426, 'Save Racking', 'Simpan Racking Berhasil - P/27 - I-D5', 'success', 'plus', 1, 1, 1, '2023-01-27 13:21:11', '2023-01-27 13:21:11'),
(2427, 'Delete Racking', 'Hapus Racking Berhasil  - P/27 - I-D5', 'danger', 'trash', 1, 1, 1, '2023-01-27 13:21:16', '2023-01-27 13:21:16'),
(2428, 'Delete Racking', 'Hapus Racking Berhasil  - P/1 - I-A1', 'danger', 'trash', 1, 1, 1, '2023-01-27 13:21:19', '2023-01-27 13:21:19'),
(2429, 'Save Racking', 'Simpan Racking Berhasil - P/27 - III-D4', 'success', 'plus', 1, 1, 1, '2023-01-27 13:25:16', '2023-01-27 13:25:16'),
(2430, 'Delete Racking', 'Hapus Racking Berhasil  - P/27 - III-D4', 'danger', 'trash', 1, 1, 1, '2023-01-27 13:26:35', '2023-01-27 13:26:35'),
(2431, 'Reset Detail Metal Detector', 'Reset Detail Metal Detector Berhasil - Y.NSON.ENRC.1515/240123/P/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-27 14:11:49', '2023-01-27 14:11:49'),
(2432, 'Save Rapid Test', 'Simpan Rapid Test Berhasil - 2023-01-27 - P/2', 'success', 'plus', 1, 1, 1, '2023-01-27 15:11:30', '2023-01-27 15:11:30'),
(2433, 'Logout', 'Logout berhasil', 'success', 'user-remove', 1, 1, 1, '2023-01-27 15:14:05', '2023-01-27 15:14:05'),
(2434, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-27 18:18:59', '2023-01-27 18:18:59'),
(2435, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-28 08:17:18', '2023-01-28 08:17:18'),
(2436, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Ss dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-28 08:19:51', '2023-01-28 08:19:51'),
(2437, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.FATH.9999/9', 'success', 'plus', 1, 1, 1, '2023-01-28 08:20:20', '2023-01-28 08:20:20'),
(2438, 'Update Detail Label', 'Update Detail Label - X.NMSA.FATH.9999/9', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:21:03', '2023-01-28 08:21:03'),
(2439, 'Print Detail Label', 'Print Detail Label - X.NMSA.FATH.9999/9', 'info', 'printer-fill', 1, 1, 1, '2023-01-28 08:21:04', '2023-01-28 08:21:04'),
(2440, 'Add Detail Label', 'Tambah Detail Label - X.NMSA.FATH.9999/10', 'success', 'plus', 1, 1, 1, '2023-01-28 08:21:06', '2023-01-28 08:21:06'),
(2441, 'Update Detail Label', 'Update Detail Label - X.NMSA.FATH.9999/10', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:21:08', '2023-01-28 08:21:08'),
(2442, 'Print Detail Label', 'Print Detail Label - X.NMSA.FATH.9999/10', 'info', 'printer-fill', 1, 1, 1, '2023-01-28 08:21:09', '2023-01-28 08:21:09'),
(2443, 'Add Transfer Production', 'Tambah Transfer Produksi. X.NMSA.FATH.9999 - 2023-01-28', 'success', 'plus', 1, 1, 1, '2023-01-28 08:21:31', '2023-01-28 08:21:31'),
(2444, 'Add Transfer Production', 'Tambah Transfer Produksi - X.NMSA.FATH.9999 - 9', 'success', 'plus', 1, 1, 1, '2023-01-28 08:21:49', '2023-01-28 08:21:49'),
(2445, 'Update Label Detail', 'Update Label Detail - X.NMSA.FATH.9999 - 9', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:21:49', '2023-01-28 08:21:49'),
(2446, 'Add Transfer Production', 'Tambah Transfer Produksi - X.NMSA.FATH.9999 - 10', 'success', 'plus', 1, 1, 1, '2023-01-28 08:21:59', '2023-01-28 08:21:59'),
(2447, 'Update Label Detail', 'Update Label Detail - X.NMSA.FATH.9999 - 10', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:21:59', '2023-01-28 08:21:59'),
(2448, 'Update Transfer Production', 'Update Transfer Produksi - X.NMSA.FATH.9999 - 9', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:22:08', '2023-01-28 08:22:08'),
(2449, 'Save Cracking', 'Simpan Cracking - X.NMSA.FATH.9999 - 9', 'success', 'plus', 1, 1, 1, '2023-01-28 08:22:08', '2023-01-28 08:22:08'),
(2450, 'Update Transfer Production', 'Update Transfer Produksi - X.NMSA.FATH.9999 - 10', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:22:13', '2023-01-28 08:22:13'),
(2451, 'Save Cracking', 'Simpan Cracking - X.NMSA.FATH.9999 - 10', 'success', 'plus', 1, 1, 1, '2023-01-28 08:22:13', '2023-01-28 08:22:13'),
(2452, 'Update Cracking Without Save', 'Update Tanpa Cracking - X.NMSA.FATH.9999', 'danger', 'trash', 1, 1, 1, '2023-01-28 08:22:24', '2023-01-28 08:22:24'),
(2453, 'Add Share Line', 'Tambah Share Line - X.NMSA.FATH.9999', 'success', 'plus', 1, 1, 1, '2023-01-28 08:22:35', '2023-01-28 08:22:35'),
(2454, 'Add Share Line', 'Tambah Share Line - X.NMSA.FATH.9999', 'success', 'plus', 1, 1, 1, '2023-01-28 08:22:43', '2023-01-28 08:22:43'),
(2455, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.9999 - 9 - Nutmeg Abcd', 'success', 'plus', 1, 1, 1, '2023-01-28 08:22:57', '2023-01-28 08:22:57'),
(2456, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.9999 - 9 - Nutmeg Ss', 'success', 'plus', 1, 1, 1, '2023-01-28 08:22:57', '2023-01-28 08:22:57'),
(2457, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.9999 - 9 - Shell Of Nutmeg', 'success', 'plus', 1, 1, 1, '2023-01-28 08:22:57', '2023-01-28 08:22:57'),
(2458, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.9999 - 9', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:22:57', '2023-01-28 08:22:57'),
(2459, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.9999 - 9 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-28 08:23:05', '2023-01-28 08:23:05'),
(2460, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.9999 - 9 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-28 08:23:05', '2023-01-28 08:23:05'),
(2461, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.9999 - 9', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:23:05', '2023-01-28 08:23:05'),
(2462, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.9999 - 9 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:23:18', '2023-01-28 08:23:18'),
(2463, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.9999 - 9 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:23:21', '2023-01-28 08:23:21'),
(2464, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.9999 - 9 - Shell Of Nutmeg', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:23:30', '2023-01-28 08:23:30'),
(2465, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.9999 - 9 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:23:46', '2023-01-28 08:23:46'),
(2466, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.9999 - 9 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:23:52', '2023-01-28 08:23:52'),
(2467, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-28 08:24:13', '2023-01-28 08:24:13'),
(2468, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-28 08:24:13', '2023-01-28 08:24:13'),
(2469, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-28 08:24:17', '2023-01-28 08:24:17'),
(2470, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-28 08:24:17', '2023-01-28 08:24:17'),
(2471, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.FATH.9999 - 3', 'success', 'plus', 1, 1, 1, '2023-01-28 08:24:24', '2023-01-28 08:24:24'),
(2472, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.FATH.9999 - 3', 'success', 'plus', 1, 1, 1, '2023-01-28 08:24:24', '2023-01-28 08:24:24'),
(2473, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.FATH.9999 - 4', 'success', 'plus', 1, 1, 1, '2023-01-28 08:24:28', '2023-01-28 08:24:28'),
(2474, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.FATH.9999 - 4', 'success', 'plus', 1, 1, 1, '2023-01-28 08:24:28', '2023-01-28 08:24:28'),
(2475, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg Abcd - X.NMSA.FATH.9999 - 361', 'success', 'plus', 1, 1, 1, '2023-01-28 08:24:35', '2023-01-28 08:24:35'),
(2476, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.FATH.9999, No Karung 361', 'info', 'printer-fill', 1, 1, 1, '2023-01-28 08:24:35', '2023-01-28 08:24:35'),
(2477, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg Ss - X.NMSA.FATH.9999 - 363', 'success', 'plus', 1, 1, 1, '2023-01-28 08:24:41', '2023-01-28 08:24:41'),
(2478, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.FATH.9999, No Karung 363', 'info', 'printer-fill', 1, 1, 1, '2023-01-28 08:24:41', '2023-01-28 08:24:41'),
(2479, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Jamur Abcd Visual - X.NMSA.FATH.9999 - 365', 'success', 'plus', 1, 1, 1, '2023-01-28 08:24:46', '2023-01-28 08:24:46'),
(2480, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.FATH.9999, No Karung 365', 'info', 'printer-fill', 1, 1, 1, '2023-01-28 08:24:46', '2023-01-28 08:24:46'),
(2481, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Jamur Ss Visual - X.NMSA.FATH.9999 - 367', 'success', 'plus', 1, 1, 1, '2023-01-28 08:24:51', '2023-01-28 08:24:51'),
(2482, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.FATH.9999, No Karung 367', 'info', 'printer-fill', 1, 1, 1, '2023-01-28 08:24:51', '2023-01-28 08:24:51'),
(2483, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.FATH.9999 - 5', 'success', 'plus', 1, 1, 1, '2023-01-28 08:24:58', '2023-01-28 08:24:58'),
(2484, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.FATH.9999/280123/Ai.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-28 08:24:58', '2023-01-28 08:24:58'),
(2485, 'Update Not Ultraviolet', 'Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.FATH.9999/280123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:25:10', '2023-01-28 08:25:10'),
(2486, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.FATH.9999/280123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:25:40', '2023-01-28 08:25:40'),
(2487, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.FATH.9999/280123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:25:40', '2023-01-28 08:25:40'),
(2488, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.9999 - 10 - Nutmeg Abcd', 'success', 'plus', 1, 1, 1, '2023-01-28 08:27:09', '2023-01-28 08:27:09'),
(2489, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.9999 - 10 - Nutmeg Ss', 'success', 'plus', 1, 1, 1, '2023-01-28 08:27:09', '2023-01-28 08:27:09'),
(2490, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.NMSA.FATH.9999 - 10 - Shell Of Nutmeg', 'success', 'plus', 1, 1, 1, '2023-01-28 08:27:09', '2023-01-28 08:27:09'),
(2491, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.9999 - 10', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:27:09', '2023-01-28 08:27:09'),
(2492, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.9999 - 10 - Jamur Abcd Visual', 'success', 'plus', 1, 1, 1, '2023-01-28 08:27:15', '2023-01-28 08:27:15'),
(2493, 'Add Sorting Reject', 'Tambah Sortir Reject - X.NMSA.FATH.9999 - 10 - Jamur Ss Visual', 'success', 'plus', 1, 1, 1, '2023-01-28 08:27:15', '2023-01-28 08:27:15'),
(2494, 'Update Cracking', 'Update Cracking - X.NMSA.FATH.9999 - 10', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:27:15', '2023-01-28 08:27:15'),
(2495, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.9999 - 10 - Nutmeg Abcd', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:27:40', '2023-01-28 08:27:40'),
(2496, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.9999 - 10 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:27:43', '2023-01-28 08:27:43'),
(2497, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.NMSA.FATH.9999 - 10 - Shell Of Nutmeg', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:27:49', '2023-01-28 08:27:49'),
(2498, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.9999 - 10 - Jamur Abcd Visual', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:27:53', '2023-01-28 08:27:53'),
(2499, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.NMSA.FATH.9999 - 10 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:27:56', '2023-01-28 08:27:56'),
(2500, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-28 08:28:02', '2023-01-28 08:28:02'),
(2501, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Abcd - X.NMSA.FATH.9999 - 1', 'success', 'plus', 1, 1, 1, '2023-01-28 08:28:02', '2023-01-28 08:28:02'),
(2502, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-28 08:28:07', '2023-01-28 08:28:07'),
(2503, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 2', 'success', 'plus', 1, 1, 1, '2023-01-28 08:28:07', '2023-01-28 08:28:07'),
(2504, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Abcd Visual - X.NMSA.FATH.9999 - 3', 'success', 'plus', 1, 1, 1, '2023-01-28 08:28:11', '2023-01-28 08:28:11'),
(2505, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Abcd Visual - X.NMSA.FATH.9999 - 3', 'success', 'plus', 1, 1, 1, '2023-01-28 08:28:11', '2023-01-28 08:28:11'),
(2506, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.FATH.9999 - 4', 'success', 'plus', 1, 1, 1, '2023-01-28 08:28:15', '2023-01-28 08:28:15'),
(2507, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.FATH.9999 - 4', 'success', 'plus', 1, 1, 1, '2023-01-28 08:28:15', '2023-01-28 08:28:15'),
(2508, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg Abcd - X.NMSA.FATH.9999 - 370', 'success', 'plus', 1, 1, 1, '2023-01-28 08:28:21', '2023-01-28 08:28:21'),
(2509, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.FATH.9999, No Karung 370', 'info', 'printer-fill', 1, 1, 1, '2023-01-28 08:28:21', '2023-01-28 08:28:21'),
(2510, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg Ss - X.NMSA.FATH.9999 - 372', 'success', 'plus', 1, 1, 1, '2023-01-28 08:28:25', '2023-01-28 08:28:25'),
(2511, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.FATH.9999, No Karung 372', 'info', 'printer-fill', 1, 1, 1, '2023-01-28 08:28:25', '2023-01-28 08:28:25'),
(2512, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Jamur Abcd Visual - X.NMSA.FATH.9999 - 374', 'success', 'plus', 1, 1, 1, '2023-01-28 08:28:29', '2023-01-28 08:28:29'),
(2513, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.FATH.9999, No Karung 374', 'info', 'printer-fill', 1, 1, 1, '2023-01-28 08:28:29', '2023-01-28 08:28:29'),
(2514, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Jamur Ss Visual - X.NMSA.FATH.9999 - 376', 'success', 'plus', 1, 1, 1, '2023-01-28 08:28:33', '2023-01-28 08:28:33'),
(2515, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.FATH.9999, No Karung 376', 'info', 'printer-fill', 1, 1, 1, '2023-01-28 08:28:33', '2023-01-28 08:28:33'),
(2516, 'Save Not Ultraviolet', 'Simpan Produk Bukan UV - Shell Of Nutmeg - X.NMSA.FATH.9999 - 5', 'success', 'plus', 1, 1, 1, '2023-01-28 08:28:37', '2023-01-28 08:28:37'),
(2517, 'Print UV Not Ultraviolet', 'Print UV Bukan Ultraviolet, Product: Shell Of Nutmeg - Label: Y.SON.FATH.9999/280123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-28 08:28:37', '2023-01-28 08:28:37'),
(2518, 'Update Not Ultraviolet', 'Update Bukan Ultraviolet By Product, Product: Shell Of Nutmeg - Label: Y.SON.FATH.9999/280123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:28:48', '2023-01-28 08:28:48'),
(2519, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Abcd - Label: Y.NMAB.FATH.9999/280123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:29:30', '2023-01-28 08:29:30'),
(2520, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.FATH.9999/280123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:29:30', '2023-01-28 08:29:30'),
(2521, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Abcd dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-28 08:29:50', '2023-01-28 08:29:50'),
(2522, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Ss dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-28 08:30:00', '2023-01-28 08:30:00'),
(2523, 'Update Sorting', 'Update Sortir - X.NMSA.FATH.9999 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:30:15', '2023-01-28 08:30:15'),
(2524, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.FATH.9999 - Nutmeg Ss', 'danger', 'trash', 1, 1, 1, '2023-01-28 08:30:15', '2023-01-28 08:30:15'),
(2525, 'Update Sorting', 'Update Sortir - X.NMSA.FATH.9999 - Nutmeg Ss', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:30:18', '2023-01-28 08:30:18'),
(2526, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.FATH.9999 - Nutmeg Ss', 'danger', 'trash', 1, 1, 1, '2023-01-28 08:30:18', '2023-01-28 08:30:18'),
(2527, 'Delete Remaining of UV', 'Reset Sisa Hasil dari UV.', 'danger', 'trash', 1, 1, 1, '2023-01-28 08:30:23', '2023-01-28 08:30:23'),
(2528, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Ss dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-28 08:30:28', '2023-01-28 08:30:28'),
(2529, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 10', 'success', 'plus', 1, 1, 1, '2023-01-28 08:30:40', '2023-01-28 08:30:40'),
(2530, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 10', 'success', 'plus', 1, 1, 1, '2023-01-28 08:30:40', '2023-01-28 08:30:40'),
(2531, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 11', 'success', 'plus', 1, 1, 1, '2023-01-28 08:31:07', '2023-01-28 08:31:07'),
(2532, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Nutmeg Ss - X.NMSA.FATH.9999 - 11', 'success', 'plus', 1, 1, 1, '2023-01-28 08:31:07', '2023-01-28 08:31:07'),
(2533, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.FATH.9999/280123/Bi.1', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:31:42', '2023-01-28 08:31:42'),
(2534, 'Update UV Finish', 'Update UV Finish By Product, Product: Nutmeg Ss - Label: Y.NMSS.FATH.9999/280123/Ai.1', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:31:53', '2023-01-28 08:31:53'),
(2535, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg Ss - X.NMSA.FATH.9999 - 384', 'success', 'plus', 1, 1, 1, '2023-01-28 08:32:16', '2023-01-28 08:32:16'),
(2536, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.FATH.9999, No Karung 384', 'info', 'printer-fill', 1, 1, 1, '2023-01-28 08:32:16', '2023-01-28 08:32:16'),
(2537, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur UV Nutmeg Ss - X.NMSA.FATH.9999 - 382', 'success', 'plus', 1, 1, 1, '2023-01-28 08:32:21', '2023-01-28 08:32:21'),
(2538, 'Print Reject Ultraviolet', 'Print Reject Ultraviolet - Label X.NMSA.FATH.9999, No Karung 382', 'info', 'printer-fill', 1, 1, 1, '2023-01-28 08:32:21', '2023-01-28 08:32:21'),
(2539, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Ss dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-28 08:32:29', '2023-01-28 08:32:29'),
(2540, 'Add Remaining of UV', 'Tambah Sisa Hasil Shell Of Nutmeg dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-28 08:34:38', '2023-01-28 08:34:38'),
(2541, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Abcd dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-28 08:36:46', '2023-01-28 08:36:46'),
(2542, 'Add Remaining of UV', 'Tambah Sisa Hasil Nutmeg Ss dari UV.', 'success', 'plus', 1, 1, 1, '2023-01-28 08:36:52', '2023-01-28 08:36:52'),
(2543, 'Save Sample', 'Simpan Sample Berhasil - 1 - 2023-01-28', 'success', 'plus', 1, 1, 1, '2023-01-28 08:37:22', '2023-01-28 08:37:22'),
(2544, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.FATH.9999/230123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:37:36', '2023-01-28 08:37:36'),
(2545, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMAB.FATH.9999/280123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:37:40', '2023-01-28 08:37:40'),
(2546, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.FATH.9999/280123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:37:44', '2023-01-28 08:37:44'),
(2547, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.FATH.9999/280123/GB/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:37:46', '2023-01-28 08:37:46'),
(2548, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.FATH.9999/280123/GB/ 3', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:37:49', '2023-01-28 08:37:49'),
(2549, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.FATH.9999/280123/GB/ 4', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:37:53', '2023-01-28 08:37:53'),
(2550, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.FATH.9999/280123/GB/ 5', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:37:57', '2023-01-28 08:37:57'),
(2551, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.FATH.9999/280123/GB/ 6', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:38:00', '2023-01-28 08:38:00'),
(2552, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSS.FATH.9999/280123/GB/ 7', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:38:02', '2023-01-28 08:38:02'),
(2553, 'Update Detail Sample', 'Update Detail Sample Berhasil - Y.NMSHL.FATH.9999/280123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:38:05', '2023-01-28 08:38:05'),
(2554, 'Save Metal Detector', 'Simpan Metal Detector Berhasil - 2023-01-28 - Shift 1 - P/2 - Administrator', 'success', 'plus', 1, 1, 1, '2023-01-28 08:38:19', '2023-01-28 08:38:19'),
(2555, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMBR.ENRC.1515/240123/GB/1', 'danger', 'trash', 1, 1, 1, '2023-01-28 08:39:04', '2023-01-28 08:39:04'),
(2556, 'Delete Racking', 'Hapus Racking Berhasil  - P/3 - II-F1', 'danger', 'trash', 1, 1, 1, '2023-01-28 08:39:09', '2023-01-28 08:39:09'),
(2557, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.FATH.9999/230123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-28 08:43:32', '2023-01-28 08:43:32'),
(2558, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMAB.FATH.9999/280123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-28 08:43:40', '2023-01-28 08:43:40'),
(2559, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.FATH.9999/280123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-28 08:43:45', '2023-01-28 08:43:45'),
(2560, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.FATH.9999/280123/GB/2', 'success', 'plus', 1, 1, 1, '2023-01-28 08:43:51', '2023-01-28 08:43:51'),
(2561, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.FATH.9999/280123/GB/3', 'success', 'plus', 1, 1, 1, '2023-01-28 08:43:59', '2023-01-28 08:43:59'),
(2562, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.FATH.9999/280123/GB/4', 'success', 'plus', 1, 1, 1, '2023-01-28 08:44:06', '2023-01-28 08:44:06'),
(2563, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.FATH.9999/280123/GB/5', 'success', 'plus', 1, 1, 1, '2023-01-28 08:44:12', '2023-01-28 08:44:12'),
(2564, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSS.FATH.9999/280123/GB/6', 'success', 'plus', 1, 1, 1, '2023-01-28 08:44:18', '2023-01-28 08:44:18'),
(2565, 'Add Detail Metal Detector', 'Tambah Detail Metal Detector Berhasil - Y.NMSHL.FATH.9999/280123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-28 08:44:24', '2023-01-28 08:44:24'),
(2566, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMAB.FATH.9999/230123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:45:16', '2023-01-28 08:45:16'),
(2567, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMAB.FATH.9999/280123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:45:20', '2023-01-28 08:45:20'),
(2568, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.FATH.9999/280123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:45:29', '2023-01-28 08:45:29'),
(2569, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.FATH.9999/280123/GB/ 2', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:45:33', '2023-01-28 08:45:33'),
(2570, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.FATH.9999/280123/GB/ 3', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:45:38', '2023-01-28 08:45:38'),
(2571, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.FATH.9999/280123/GB/ 5', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:45:45', '2023-01-28 08:45:45'),
(2572, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.FATH.9999/280123/GB/ 6', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:45:49', '2023-01-28 08:45:49'),
(2573, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSHL.FATH.9999/280123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:45:54', '2023-01-28 08:45:54'),
(2574, 'Reset Detail Metal Detector', 'Reset Detail Metal Detector Berhasil - Y.NMSS.FATH.9999/280123/GB/ 3', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:46:32', '2023-01-28 08:46:32'),
(2575, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.FATH.9999/280123/GB/ 3', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:46:35', '2023-01-28 08:46:35'),
(2576, 'Update Detail Metal Detector', 'Update Detail Metal Detector Berhasil - Y.NMSS.FATH.9999/280123/GB/ 4', 'warning', 'edit', 1, 1, 1, '2023-01-28 08:53:11', '2023-01-28 08:53:11'),
(2577, 'Delete Rapid Test', 'Hapus Rapid Test Berhasil - 2023-01-27 - P/2', 'danger', 'trash', 1, 1, 1, '2023-01-28 09:20:47', '2023-01-28 09:20:47'),
(2578, 'Save Rapid Test', 'Simpan Rapid Test Berhasil - 2023-01-28 - P/2', 'success', 'plus', 1, 1, 1, '2023-01-28 09:21:05', '2023-01-28 09:21:05'),
(2579, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMAB.FATH.9999/230123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-28 09:21:20', '2023-01-28 09:21:20'),
(2580, 'Add Detail Rapid Test', 'Tambah Detail Rapid Test Berhasil - Y.NMAB.FATH.9999/280123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-28 09:21:25', '2023-01-28 09:21:25'),
(2581, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMAB.FATH.9999/230123/GB/1', 'warning', 'edit', 1, 1, 1, '2023-01-28 09:21:30', '2023-01-28 09:21:30'),
(2582, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMAB.FATH.9999/280123/GB/1', 'warning', 'edit', 1, 1, 1, '2023-01-28 09:21:33', '2023-01-28 09:21:33'),
(2583, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.FATH.9999/280123/GB/1 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-28 09:21:52', '2023-01-28 09:21:52'),
(2584, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.FATH.9999/280123/GB/1 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-28 09:21:57', '2023-01-28 09:21:57'),
(2585, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.FATH.9999/280123/GB/1 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-28 09:22:01', '2023-01-28 09:22:01'),
(2586, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.FATH.9999/280123/GB/1 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-28 09:22:09', '2023-01-28 09:22:09'),
(2587, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMAB.FATH.9999/280123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-28 09:22:15', '2023-01-28 09:22:15'),
(2588, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMAB.FATH.9999/280123/GB/1', 'warning', 'edit', 1, 1, 1, '2023-01-28 09:22:18', '2023-01-28 09:22:18'),
(2589, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.FATH.9999/280123/GB/1 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-28 09:22:21', '2023-01-28 09:22:21'),
(2590, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.FATH.9999/280123/GB/1 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-28 09:22:24', '2023-01-28 09:22:24'),
(2591, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.FATH.9999/280123/GB/1 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-28 09:22:26', '2023-01-28 09:22:26'),
(2592, 'Reset Detail Reprocess Rapid Test', 'Reset Detail Reprocess Rapid Test Berhasil - Y.NMAB.FATH.9999/280123/GB/ 1', 'warning', 'edit', 1, 1, 1, '2023-01-28 09:22:55', '2023-01-28 09:22:55'),
(2593, 'Update Detail Rapid Test', 'Update Detail Rapid Test Berhasil - Y.NMAB.FATH.9999/280123/GB/1', 'warning', 'edit', 1, 1, 1, '2023-01-28 09:23:07', '2023-01-28 09:23:07'),
(2594, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.FATH.9999/280123/GB/1 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-28 09:23:11', '2023-01-28 09:23:11'),
(2595, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.FATH.9999/280123/GB/1 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-28 09:23:16', '2023-01-28 09:23:16'),
(2596, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.FATH.9999/280123/GB/1 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-28 09:23:50', '2023-01-28 09:23:50'),
(2597, 'Update Detail Reprocess Rapid Test', 'Update Detail Reprocess Rapid Test Berhasil - Y.NMAB.FATH.9999/280123/GB/1 - Reprocess ke - ', 'warning', 'edit', 1, 1, 1, '2023-01-28 09:24:00', '2023-01-28 09:24:00'),
(2598, 'Save Racking', 'Simpan Racking Berhasil - P/2 - IV-E5', 'success', 'plus', 1, 1, 1, '2023-01-28 09:25:00', '2023-01-28 09:25:00'),
(2599, 'Save Racking', 'Simpan Racking Berhasil - P/3 - I-A2', 'success', 'plus', 1, 1, 1, '2023-01-28 09:25:39', '2023-01-28 09:25:39'),
(2600, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMAB.FATH.9999/280123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-28 09:25:52', '2023-01-28 09:25:52'),
(2601, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMSS.FATH.9999/280123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-28 09:25:58', '2023-01-28 09:25:58'),
(2602, 'Delete Detail Racking', 'Hapus Detail Racking Berhasil - Y.NMSS.FATH.9999/280123/GB/1', 'danger', 'trash', 1, 1, 1, '2023-01-28 09:26:09', '2023-01-28 09:26:09'),
(2603, 'Add Detail Racking from Rapid Test', 'Tambah Detail Racking dari Rapid Test Berhasil - Y.NMAB.FATH.9999/230123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-28 09:26:22', '2023-01-28 09:26:22'),
(2604, 'Add Detail Racking from Metal Detector', 'Tambah Detail Racking dari Metal Detector Berhasil - Y.NMSHL.FATH.9999/280123/GB/1', 'success', 'plus', 1, 1, 1, '2023-01-28 09:27:24', '2023-01-28 09:27:24'),
(2605, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMSHL.FATH.9999/280123/GB/1 dari P/2 ke P/3', 'warning', 'edit', 1, 1, 1, '2023-01-28 09:27:41', '2023-01-28 09:27:41'),
(2606, 'Save Racking', 'Simpan Racking Berhasil - P/27 - III-D4', 'success', 'plus', 1, 1, 1, '2023-01-28 09:28:32', '2023-01-28 09:28:32'),
(2607, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMSHL.FATH.9999/280123/GB/1 dari P/2 ke P/27', 'warning', 'edit', 1, 1, 1, '2023-01-28 09:28:42', '2023-01-28 09:28:42'),
(2608, 'Print Rack Label', 'Print Rack Label - IV-E5', 'info', 'printer-fill', 1, 1, 1, '2023-01-28 09:39:50', '2023-01-28 09:39:50'),
(2609, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-28 14:30:14', '2023-01-28 14:30:14'),
(2610, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-29 11:40:22', '2023-01-29 11:40:22'),
(2611, 'Add Label', 'Tambah Label Berhasil - X.NMSA.FATH.10', 'success', 'plus', 1, 1, 1, '2023-01-29 11:48:40', '2023-01-29 11:48:40'),
(2612, 'Logout', 'Logout berhasil', 'success', 'user-remove', 1, 1, 1, '2023-01-29 11:48:54', '2023-01-29 11:48:54'),
(2613, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-29 11:49:06', '2023-01-29 11:49:06'),
(2614, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-29 11:59:02', '2023-01-29 11:59:02'),
(2615, 'Save Racking', 'Simpan Racking Berhasil - P/28 - I-B2', 'success', 'plus', 1, 1, 1, '2023-01-29 12:13:01', '2023-01-29 12:13:01'),
(2616, 'Save Racking', 'Simpan Racking Berhasil - P/1 - I-C3', 'success', 'plus', 1, 1, 1, '2023-01-29 12:13:31', '2023-01-29 12:13:31'),
(2617, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-29 15:47:55', '2023-01-29 15:47:55'),
(2618, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2023-01-29 15:48:37', '2023-01-29 15:48:37'),
(2619, 'Move Racking', 'Pemindahan Racking Berhasil Y.NMSHL.FATH.9999/280123/GB/1 dari P/2 ke P/2', 'warning', 'edit', 1, 1, 1, '2023-01-29 16:01:00', '2023-01-29 16:01:00'),
(2620, 'Update Sorting', 'Update Sortir - X.NMSA.FATH.9999 - Jamur Ss Visual', 'warning', 'edit', 1, 1, 1, '2023-01-29 17:17:30', '2023-01-29 17:17:30'),
(2621, 'Delete Ultraviolet', 'Delete Ultraviolet - X.NMSA.FATH.9999 - Jamur Ss Visual', 'danger', 'trash', 1, 1, 1, '2023-01-29 17:17:30', '2023-01-29 17:17:30'),
(2622, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Jamur Ss Visual - X.NMSA.FATH.9999 - 12', 'success', 'plus', 1, 1, 1, '2023-01-29 17:17:39', '2023-01-29 17:17:39'),
(2623, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Jamur Ss Visual - X.NMSA.FATH.9999 - 12', 'success', 'plus', 1, 1, 1, '2023-01-29 17:17:39', '2023-01-29 17:17:39'),
(2624, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Abcd Visual - Label: Z.JAV.FATH.9999/280123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-29 17:17:45', '2023-01-29 17:17:45'),
(2625, 'Print UV Reject', 'Print UV Reject By Product, Product: Jamur Ss Visual - Label: Z.JSV.FATH.9999/280123/Bi.1', 'info', 'printer-fill', 1, 1, 1, '2023-01-29 17:17:45', '2023-01-29 17:17:45');

-- --------------------------------------------------------

--
-- Table structure for table `labels`
--

CREATE TABLE `labels` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `label` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label_barcode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `berat_estimasi` double(10,2) NOT NULL,
  `no_po` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_bahan_baku` bigint(20) NOT NULL,
  `id_supplier` bigint(20) NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `labels`
--

INSERT INTO `labels` (`id`, `label`, `label_barcode`, `berat_estimasi`, `no_po`, `id_bahan_baku`, `id_supplier`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'X.NMSA.ELM.9999', 'XNMSAELM9999', 10000.00, '9999', 1, 1, 1, 1, 1, '2023-01-15 11:02:47', '2023-01-15 11:02:47'),
(2, 'X.NMSA.FATH.1801', 'XNMSAFATH1801', 1000.00, '1801', 1, 2, 1, 1, 1, '2023-01-20 16:13:58', '2023-01-20 16:13:58'),
(3, 'X.NMSA.FATH.7777', 'XNMSAFATH7777', 1000.00, '7777', 1, 2, 1, 1, 1, '2023-01-21 07:46:26', '2023-01-21 07:46:26'),
(4, 'X.NMSA.FATH.9999', 'XNMSAFATH9999', 1000.00, '9999', 1, 2, 1, 1, 1, '2023-01-21 10:24:46', '2023-01-21 10:24:46'),
(5, 'X.NMSA.ENRC.1515', 'XNMSAENRC1515', 100000.00, '1515', 1, 3, 1, 1, 1, '2023-01-24 09:46:48', '2023-01-24 09:46:48'),
(6, 'X.NMSA.FATH.10', 'XNMSAFATH10', 100.00, '10', 1, 2, 1, 1, 1, '2023-01-29 11:48:40', '2023-01-29 11:48:40');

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
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `label_details`
--

INSERT INTO `label_details` (`id`, `id_label`, `no_bagian`, `berat_bruto`, `berat_sak`, `berat_netto`, `label_detail`, `label_detail_barcode`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 90.00, 1.00, 89.00, 'X.NMSA.ELM.9999/1', 'XNMSAELM99991', 1, 1, 5, '2023-01-15 11:02:52', '2023-01-26 23:39:05'),
(2, 1, 2, 90.00, 1.00, 89.00, 'X.NMSA.ELM.9999/2', 'XNMSAELM99992', 1, 1, 1, '2023-01-15 11:02:58', '2023-01-15 11:03:32'),
(4, 1, 3, 150.00, 1.00, 149.00, 'X.NMSA.ELM.9999/3', 'XNMSAELM99993', 1, 1, 1, '2023-01-15 11:10:03', '2023-01-15 11:10:34'),
(5, 1, 4, 150.00, 1.00, 149.00, 'X.NMSA.ELM.9999/4', 'XNMSAELM99994', 1, 1, 1, '2023-01-15 11:10:14', '2023-01-15 11:10:38'),
(6, 2, 1, 200.00, 1.00, 199.00, 'X.NMSA.FATH.1801/1', 'XNMSAFATH18011', 1, 1, 1, '2023-01-20 16:14:21', '2023-01-20 16:15:37'),
(7, 2, 2, 200.00, 1.00, 199.00, 'X.NMSA.FATH.1801/2', 'XNMSAFATH18012', 1, 1, 1, '2023-01-20 16:14:28', '2023-01-20 16:15:46'),
(8, 2, 3, 200.00, 1.00, 199.00, 'X.NMSA.FATH.1801/3', 'XNMSAFATH18013', 1, 1, 1, '2023-01-20 16:14:37', '2023-01-20 16:39:20'),
(9, 3, 1, 300.00, 1.00, 299.00, 'X.NMSA.FATH.7777/1', 'XNMSAFATH77771', 1, 1, 1, '2023-01-21 07:46:32', '2023-01-21 07:47:24'),
(10, 3, 2, 300.00, 1.00, 299.00, 'X.NMSA.FATH.7777/2', 'XNMSAFATH77772', 1, 1, 1, '2023-01-21 07:46:50', '2023-01-21 07:47:28'),
(11, 3, 3, 300.00, 1.00, 299.00, 'X.NMSA.FATH.7777/3', 'XNMSAFATH77773', 1, 1, 1, '2023-01-21 07:46:58', '2023-01-21 08:08:42'),
(12, 3, 4, 300.00, 1.00, 299.00, 'X.NMSA.FATH.7777/4', 'XNMSAFATH77774', 1, 1, 1, '2023-01-21 10:14:58', '2023-01-21 10:16:04'),
(13, 4, 1, 300.00, 1.00, 299.00, 'X.NMSA.FATH.9999/1', 'XNMSAFATH99991', 1, 1, 1, '2023-01-21 10:24:52', '2023-01-21 10:25:35'),
(14, 4, 2, 300.00, 1.00, 299.00, 'X.NMSA.FATH.9999/2', 'XNMSAFATH99992', 1, 1, 1, '2023-01-21 10:24:56', '2023-01-21 10:25:41'),
(15, 4, 3, 300.00, 1.00, 299.00, 'X.NMSA.FATH.9999/3', 'XNMSAFATH99993', 1, 1, 1, '2023-01-21 10:25:05', '2023-01-21 10:32:32'),
(16, 4, 4, 300.00, 1.00, 299.00, 'X.NMSA.FATH.9999/4', 'XNMSAFATH99994', 1, 1, 1, '2023-01-21 10:25:08', '2023-01-21 10:36:45'),
(17, 4, 5, 90.00, 1.00, 89.00, 'X.NMSA.FATH.9999/5', 'XNMSAFATH99995', 1, 1, 1, '2023-01-21 12:10:20', '2023-01-21 12:11:00'),
(18, 4, 6, 90.00, 1.00, 89.00, 'X.NMSA.FATH.9999/6', 'XNMSAFATH99996', 1, 1, 1, '2023-01-21 13:24:18', '2023-01-21 13:24:38'),
(19, 4, 7, 98.00, 1.00, 97.00, 'X.NMSA.FATH.9999/7', 'XNMSAFATH99997', 1, 1, 1, '2023-01-23 10:59:43', '2023-01-23 11:00:36'),
(20, 4, 8, 98.00, 1.00, 97.00, 'X.NMSA.FATH.9999/8', 'XNMSAFATH99998', 1, 1, 1, '2023-01-23 10:59:48', '2023-01-23 11:00:41'),
(21, 5, 1, 181.00, 1.00, 180.00, 'X.NMSA.ENRC.1515/1', 'XNMSAENRC15151', 1, 1, 1, '2023-01-24 09:47:09', '2023-01-24 09:49:11'),
(22, 5, 2, 181.00, 1.00, 180.00, 'X.NMSA.ENRC.1515/2', 'XNMSAENRC15152', 1, 1, 1, '2023-01-24 09:47:19', '2023-01-24 09:49:16'),
(23, 5, 3, 181.00, 1.00, 180.00, 'X.NMSA.ENRC.1515/3', 'XNMSAENRC15153', 1, 1, 1, '2023-01-24 09:47:22', '2023-01-24 09:49:21'),
(24, 5, 4, 181.00, 1.00, 180.00, 'X.NMSA.ENRC.1515/4', 'XNMSAENRC15154', 0, 1, 1, '2023-01-24 09:47:24', '2023-01-24 09:47:26'),
(25, 5, 5, 181.00, 1.00, 180.00, 'X.NMSA.ENRC.1515/5', 'XNMSAENRC15155', 0, 1, 1, '2023-01-24 09:47:27', '2023-01-24 09:47:29'),
(26, 5, 6, 181.00, 1.00, 180.00, 'X.NMSA.ENRC.1515/6', 'XNMSAENRC15156', 0, 1, 1, '2023-01-24 09:47:30', '2023-01-24 09:47:32'),
(27, 5, 7, 181.00, 1.00, 180.00, 'X.NMSA.ENRC.1515/7', 'XNMSAENRC15157', 0, 1, 1, '2023-01-24 09:48:20', '2023-01-24 09:48:35'),
(28, 5, 8, 181.00, 1.00, 180.00, 'X.NMSA.ENRC.1515/8', 'XNMSAENRC15158', 0, 1, 1, '2023-01-24 09:48:36', '2023-01-24 09:48:38'),
(29, 5, 9, 181.00, 1.00, 180.00, 'X.NMSA.ENRC.1515/9', 'XNMSAENRC15159', 0, 1, 1, '2023-01-24 09:48:39', '2023-01-24 09:48:41'),
(30, 5, 10, 181.00, 1.00, 180.00, 'X.NMSA.ENRC.1515/10', 'XNMSAENRC151510', 0, 1, 1, '2023-01-24 09:48:41', '2023-01-24 09:48:44'),
(31, 4, 9, 300.00, 1.00, 299.00, 'X.NMSA.FATH.9999/9', 'XNMSAFATH99999', 1, 1, 1, '2023-01-28 08:20:20', '2023-01-28 08:21:49'),
(32, 4, 10, 300.00, 1.00, 299.00, 'X.NMSA.FATH.9999/10', 'XNMSAFATH999910', 1, 1, 1, '2023-01-28 08:21:06', '2023-01-28 08:21:59');

-- --------------------------------------------------------

--
-- Table structure for table `lines`
--

CREATE TABLE `lines` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `line` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lines`
--

INSERT INTO `lines` (`id`, `line`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'A', 1, 1, 1, '2023-01-15 11:01:50', '2023-01-15 11:01:50'),
(2, 'B', 1, 1, 1, '2023-01-15 11:01:52', '2023-01-15 11:01:52'),
(3, 'C', 1, 1, 1, '2023-01-21 13:24:50', '2023-01-21 13:24:50');

-- --------------------------------------------------------

--
-- Table structure for table `menu_accesses`
--

CREATE TABLE `menu_accesses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `list_menu` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menu_accesses`
--

INSERT INTO `menu_accesses` (`id`, `role`, `kode_role`, `list_menu`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Supervisor', 'SUP', 'Kedatangan Bahan Baku,Transfer Produksi,Cracking', 1, 1, 1, '2023-01-14 17:36:48', '2023-01-14 17:36:48'),
(2, 'Supervisor Produksi', 'SP', 'Kedatangan Bahan Baku,Transfer Produksi,Cracking', 1, 1, 1, '2023-01-14 17:36:48', '2023-01-14 17:36:48'),
(3, 'Super Admin', 'SA', 'Kedatangan Bahan Baku,Transfer Produksi,Cracking', 1, 1, 1, '2023-01-14 17:36:48', '2023-01-14 17:36:48'),
(4, 'Finance', 'FIN', 'Kedatangan Bahan Baku', 1, 1, 1, '2023-01-14 17:36:48', '2023-01-14 17:36:48'),
(5, 'Direktur Utama', 'DU', 'Kedatangan Bahan Baku', 1, 1, 1, '2023-01-14 17:36:48', '2023-01-14 17:36:48'),
(6, 'Manager Operasional', 'MO', 'Kedatangan Bahan Baku', 1, 1, 1, '2023-01-14 17:36:48', '2023-01-14 17:36:48'),
(7, 'HRD', 'HRD', 'Kedatangan Bahan Baku', 1, 1, 1, '2023-01-14 17:36:48', '2023-01-14 17:36:48'),
(8, 'Auditor', 'AUD', 'Kedatangan Bahan Baku', 1, 1, 1, '2023-01-14 17:36:48', '2023-01-14 17:36:48'),
(9, 'Kepala Warehouse', 'KWH', 'Kedatangan Bahan Baku', 1, 1, 1, '2023-01-14 17:36:48', '2023-01-14 17:36:48'),
(10, 'Admin Warehouse', 'AWH', 'Kedatangan Bahan Baku', 1, 1, 1, '2023-01-14 17:36:48', '2023-01-14 17:36:48'),
(11, 'Kepala Produksi', 'KP', 'Kedatangan Bahan Baku', 1, 1, 1, '2023-01-14 17:36:48', '2023-01-14 17:36:48'),
(12, 'Admin Produksi', 'AP', 'Kedatangan Bahan Baku', 1, 1, 1, '2023-01-14 17:36:48', '2023-01-14 17:36:48'),
(13, 'Karyawan Buruh', 'KB', 'Transfer Produksi,Cracking', 1, 1, 1, '2023-01-14 17:36:48', '2023-01-14 17:36:48'),
(14, 'Kepala Quality Control', 'KQC', 'Transfer Produksi,Cracking', 1, 1, 1, '2023-01-14 17:36:48', '2023-01-14 17:36:48'),
(15, 'Staff Quality Control', 'SQC', 'Transfer Produksi,Cracking', 1, 1, 1, '2023-01-14 17:36:48', '2023-01-14 17:36:48');

-- --------------------------------------------------------

--
-- Table structure for table `metal_detectors`
--

CREATE TABLE `metal_detectors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_pallet_production` bigint(20) NOT NULL,
  `shift` bigint(20) NOT NULL,
  `date_metal_detector` date NOT NULL,
  `id_supervisor` bigint(20) NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `metal_detectors`
--

INSERT INTO `metal_detectors` (`id`, `id_pallet_production`, `shift`, `date_metal_detector`, `id_supervisor`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(24, 6, 1, '2023-01-24', 1, 0, 1, 1, '2023-01-24 15:13:10', '2023-01-24 15:13:10'),
(26, 7, 1, '2023-01-28', 1, 0, 1, 1, '2023-01-28 08:38:19', '2023-01-28 08:38:19');

-- --------------------------------------------------------

--
-- Table structure for table `metal_detector_details`
--

CREATE TABLE `metal_detector_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_pallet_production` bigint(20) DEFAULT NULL,
  `id_metal_detector` bigint(20) NOT NULL,
  `id_plug_sample` bigint(20) NOT NULL,
  `id_plug_sample_detail` bigint(20) NOT NULL,
  `id_ultraviolet` bigint(20) NOT NULL,
  `status_sack` bigint(20) DEFAULT NULL,
  `status_sample` bigint(20) DEFAULT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `metal_detector_details`
--

INSERT INTO `metal_detector_details` (`id`, `id_pallet_production`, `id_metal_detector`, `id_plug_sample`, `id_plug_sample_detail`, `id_ultraviolet`, `status_sack`, `status_sample`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(68, 6, 24, 21, 131, 355, 1, 1, 1, 1, 1, '2023-01-24 15:14:54', '2023-01-24 15:18:06'),
(69, 6, 24, 21, 132, 356, 1, 1, 1, 1, 1, '2023-01-24 15:15:00', '2023-01-24 15:18:14'),
(70, 6, 24, 20, 127, 342, 1, 1, 0, 1, 1, '2023-01-24 15:15:07', '2023-01-25 14:55:06'),
(71, 6, 24, 20, 128, 344, 1, 1, 0, 1, 1, '2023-01-24 15:15:11', '2023-01-25 14:55:06'),
(72, 6, 24, 20, 129, 344, 1, 1, 0, 1, 1, '2023-01-24 15:15:14', '2023-01-25 14:55:06'),
(73, 6, 24, 20, 130, 345, NULL, NULL, 0, 1, 1, '2023-01-24 15:15:17', '2023-01-27 14:11:49'),
(74, 7, 26, 22, 133, 252, 1, 1, 1, 1, 1, '2023-01-28 08:43:32', '2023-01-28 09:21:20'),
(75, 7, 26, 22, 134, 378, 1, 1, 1, 1, 1, '2023-01-28 08:43:40', '2023-01-28 09:21:25'),
(76, 7, 26, 22, 135, 380, 1, 1, 0, 1, 1, '2023-01-28 08:43:45', '2023-01-28 09:26:09'),
(77, 7, 26, 22, 136, 380, 0, 0, 0, 1, 1, '2023-01-28 08:43:51', '2023-01-28 08:45:33'),
(78, 7, 26, 22, 137, 380, 1, 0, 0, 1, 1, '2023-01-28 08:43:59', '2023-01-28 08:46:35'),
(79, 7, 26, 22, 138, 380, 1, 1, 0, 1, 1, '2023-01-28 08:44:06', '2023-01-28 08:53:11'),
(80, 7, 26, 22, 139, 380, 1, 1, 0, 1, 1, '2023-01-28 08:44:12', '2023-01-28 08:45:45'),
(81, 7, 26, 22, 140, 380, 1, 1, 0, 1, 1, '2023-01-28 08:44:18', '2023-01-28 08:45:49'),
(82, 7, 26, 22, 142, 386, 1, 1, 2, 1, 1, '2023-01-28 08:44:24', '2023-01-28 09:27:24');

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
(20, '2022_07_22_003213_create_production_details_table', 1),
(21, '2022_08_09_223450_create_sack_weights_table', 1),
(22, '2022_08_12_220044_create_pre_crackings_table', 1),
(23, '2022_08_12_220136_create_share_lines_table', 1),
(24, '2022_08_19_182812_create_sortings_table', 1),
(25, '2022_08_19_182904_create_cuttings_table', 1),
(26, '2022_08_19_183026_create_work_in_progress_table', 1),
(27, '2022_08_19_183108_create_rapid_tests_table', 1),
(28, '2022_08_19_183333_create_ultraviolets_table', 1),
(29, '2022_08_30_232512_create_reprocesses_table', 1),
(30, '2022_08_30_232645_create_pallet_productions_table', 1),
(31, '2022_08_30_232725_create_pallet_warehouses_table', 1),
(32, '2022_09_07_203812_create_shifts_table', 1),
(33, '2022_09_07_203908_create_lines_table', 1),
(34, '2022_09_07_204017_create_metal_detectors_table', 1),
(35, '2022_09_07_204123_create_rackings_table', 1),
(36, '2022_09_15_005125_create_work_in_progress_details_table', 1),
(37, '2022_12_09_134904_create_rapid_test_details_table', 1),
(38, '2022_12_09_134921_create_metal_detector_details_table', 1),
(39, '2022_12_29_131945_create_plug_samples_table', 1),
(40, '2022_12_29_132004_create_plug_sample_details_table', 1),
(41, '2022_12_29_132025_create_racking_details_table', 1),
(42, '2022_12_29_132041_create_authority_products_table', 1),
(43, '2022_12_29_132057_create_authority_product_details_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pallet_productions`
--

CREATE TABLE `pallet_productions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pallet_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pallet_code_barcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pallet_content` int(11) DEFAULT NULL,
  `status` int(11) NOT NULL,
  `status_sample` int(11) DEFAULT NULL,
  `status_metal_detector` int(11) DEFAULT NULL,
  `status_rapid_test` int(11) DEFAULT NULL,
  `status_racking` int(11) DEFAULT NULL,
  `status_authority_product` int(11) DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pallet_productions`
--

INSERT INTO `pallet_productions` (`id`, `pallet_code`, `pallet_code_barcode`, `pallet_content`, `status`, `status_sample`, `status_metal_detector`, `status_rapid_test`, `status_racking`, `status_authority_product`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(6, 'P/1', 'P1', 0, 1, 1, 0, 0, 0, 1, 5, 1, '2023-01-18 19:59:38', '2023-01-29 12:13:31'),
(7, 'P/2', 'P2', 0, 1, 1, 0, 0, 0, 1, 5, 1, '2023-01-18 19:59:59', '2023-01-28 09:25:00'),
(8, 'P/3', 'P3', 0, 1, 1, 1, 1, 0, 1, 1, 1, '2023-01-19 10:38:05', '2023-01-28 09:25:39'),
(9, 'P/26', 'P26', 0, 1, 1, 1, 1, 0, 1, 1, 1, '2023-01-19 10:38:10', '2023-01-23 11:09:33'),
(10, 'P/27', 'P27', 0, 1, 1, 1, 1, 0, 1, 1, 1, '2023-01-20 09:45:22', '2023-01-28 09:28:32'),
(11, 'P/28', 'P28', 0, 1, 1, 1, 1, 0, 1, 1, 1, '2023-01-20 09:49:30', '2023-01-29 12:13:01'),
(12, 'P/29', 'P29', 0, 1, 1, 1, 1, 0, 1, 1, 1, '2023-01-20 10:11:54', '2023-01-24 15:02:48'),
(13, 'P/30', 'P30', 0, 1, 1, 1, 1, 0, 1, 1, 1, '2023-01-20 10:57:04', '2023-01-24 15:12:24');

-- --------------------------------------------------------

--
-- Table structure for table `pallet_warehouses`
--

CREATE TABLE `pallet_warehouses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pallet_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pallet_code_barcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pallet_content` int(11) DEFAULT NULL,
  `status` int(11) NOT NULL,
  `status_sample` int(11) DEFAULT NULL,
  `status_metal_detector` int(11) DEFAULT NULL,
  `status_rapid_test` int(11) DEFAULT NULL,
  `status_racking` int(11) DEFAULT NULL,
  `status_authority_product` int(11) DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pallet_warehouses`
--

INSERT INTO `pallet_warehouses` (`id`, `pallet_code`, `pallet_code_barcode`, `pallet_content`, `status`, `status_sample`, `status_metal_detector`, `status_rapid_test`, `status_racking`, `status_authority_product`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(6, 'I-A1', 'IA1', 0, 1, 1, 1, 1, 1, 1, 5, 1, '2023-01-18 19:59:45', '2023-01-27 13:21:19'),
(7, 'I-A2', 'IA2', 0, 1, 1, 1, 1, 0, 1, 5, 1, '2023-01-18 19:59:53', '2023-01-28 09:25:39'),
(8, 'I-B2', 'IB2', 0, 1, 1, 1, 1, 0, 1, 1, 1, '2023-01-18 20:41:58', '2023-01-29 12:13:01'),
(9, 'I-C3', 'IC3', 0, 1, 1, 1, 1, 0, 1, 1, 1, '2023-01-18 21:24:04', '2023-01-29 12:13:31'),
(10, 'II-F1', 'IIF1', 0, 1, 1, 1, 1, 1, 1, 1, 1, '2023-01-19 10:38:21', '2023-01-28 08:39:09'),
(11, 'III-D4', 'IIID4', 0, 1, 1, 1, 1, 0, 1, 1, 1, '2023-01-20 09:11:50', '2023-01-28 09:28:32'),
(12, 'I-D5', 'ID5', 0, 1, 1, 1, 1, 1, 1, 1, 1, '2023-01-20 10:24:26', '2023-01-27 13:21:16'),
(13, 'IV-E5', 'IVE5', 0, 1, 1, 1, 1, 0, 1, 1, 1, '2023-01-20 10:28:12', '2023-01-28 09:25:00');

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
-- Table structure for table `plug_samples`
--

CREATE TABLE `plug_samples` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `shift` bigint(20) DEFAULT NULL,
  `id_production` bigint(20) DEFAULT NULL,
  `id_label` bigint(20) DEFAULT NULL,
  `date_sample` date NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `plug_samples`
--

INSERT INTO `plug_samples` (`id`, `shift`, `id_production`, `id_label`, `date_sample`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(13, 1, 1, 1, '2023-01-20', 0, 1, 1, '2023-01-20 09:20:05', '2023-01-20 09:20:05'),
(14, 2, 0, 1, '2023-01-20', 0, 1, 1, '2023-01-20 10:13:35', '2023-01-20 10:13:35'),
(16, 1, 0, 4, '2023-01-23', 0, 1, 1, '2023-01-23 10:59:04', '2023-01-23 10:59:04'),
(20, 2, 0, 5, '2023-01-24', 0, 1, 1, '2023-01-24 11:58:22', '2023-01-24 11:58:22'),
(21, 1, 0, 5, '2023-01-24', 0, 1, 1, '2023-01-24 14:53:37', '2023-01-24 14:53:37'),
(22, 1, 0, 4, '2023-01-28', 0, 1, 1, '2023-01-28 08:37:22', '2023-01-28 08:37:22');

-- --------------------------------------------------------

--
-- Table structure for table `plug_sample_details`
--

CREATE TABLE `plug_sample_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_plug_sample` bigint(20) NOT NULL,
  `id_ultraviolet` bigint(20) NOT NULL,
  `label_sample` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label_sample_barcode` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_bagian` int(11) NOT NULL,
  `berat_sampel` double(10,2) DEFAULT NULL,
  `sampel` double(10,2) DEFAULT NULL,
  `hasil_sampel` double(10,2) DEFAULT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `plug_sample_details`
--

INSERT INTO `plug_sample_details` (`id`, `id_plug_sample`, `id_ultraviolet`, `label_sample`, `label_sample_barcode`, `no_bagian`, `berat_sampel`, `sampel`, `hasil_sampel`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(88, 13, 1, 'Y.NMSHL.ELM.9999/140123/Ai.1/1', 'YNMSHLELM9999140123Ai11', 1, 15.00, 0.00, 15.00, 0, 1, 1, '2023-01-20 09:20:05', '2023-01-24 15:02:36'),
(89, 13, 10, 'Y.NMSS.ELM.9999/140123/Ai.1/1', 'YNMSSELM9999140123Ai11', 1, 10.04, 0.04, 10.00, 0, 1, 1, '2023-01-20 09:20:05', '2023-01-24 15:02:36'),
(90, 13, 10, 'Y.NMSS.ELM.9999/140123/Ai.1/2', 'YNMSSELM9999140123Ai12', 2, 10.04, 0.04, 10.00, 0, 1, 1, '2023-01-20 09:20:05', '2023-01-24 15:02:36'),
(91, 13, 12, 'Y.NMAB.ELM.9999/140123/Ai.1/1', 'YNMABELM9999140123Ai11', 1, 10.04, 0.04, 10.00, 0, 1, 1, '2023-01-20 09:20:05', '2023-01-24 15:02:36'),
(92, 13, 12, 'Y.NMAB.ELM.9999/140123/Ai.1/2', 'YNMABELM9999140123Ai12', 2, 10.04, 0.04, 10.00, 0, 1, 1, '2023-01-20 09:20:05', '2023-01-24 15:02:36'),
(93, 13, 14, 'Y.NMSHL.ELM.9999/140123/Bi.1/1', 'YNMSHLELM9999140123Bi11', 1, 15.00, 0.00, 15.00, 0, 1, 1, '2023-01-20 09:20:05', '2023-01-24 15:02:36'),
(94, 13, 15, 'Y.NMAB.ELM.9999/140123/Bi.1/1', 'YNMABELM9999140123Bi11', 1, 10.04, 0.04, 10.00, 0, 1, 1, '2023-01-20 09:20:05', '2023-01-24 15:02:36'),
(95, 13, 15, 'Y.NMAB.ELM.9999/140123/Bi.1/2', 'YNMABELM9999140123Bi12', 2, 10.04, 0.04, 10.00, 0, 1, 1, '2023-01-20 09:20:05', '2023-01-24 15:02:36'),
(96, 13, 17, 'Y.NMSS.ELM.9999/140123/Bi.1/1', 'YNMSSELM9999140123Bi11', 1, 10.04, 0.04, 10.00, 0, 1, 1, '2023-01-20 09:20:05', '2023-01-24 15:02:36'),
(97, 13, 17, 'Y.NMSS.ELM.9999/140123/Bi.1/2', 'YNMSSELM9999140123Bi12', 2, 10.04, 0.04, 10.00, 0, 1, 1, '2023-01-20 09:20:05', '2023-01-24 15:02:36'),
(100, 14, 55, 'Y.NMAB.ELM.9999/200123/GB/1', 'YNMABELM9999200123GB1', 1, 25.10, 0.10, 25.00, 1, 1, 1, '2023-01-20 10:13:35', '2023-01-20 15:13:59'),
(101, 14, 55, 'Y.NMAB.ELM.9999/200123/GB/2', 'YNMABELM9999200123GB2', 2, 25.10, 0.10, 25.00, 1, 1, 1, '2023-01-20 10:13:35', '2023-01-20 15:14:05'),
(102, 14, 56, 'Y.NMSS.ELM.9999/200123/GB/1', 'YNMSSELM9999200123GB1', 1, 25.10, 0.10, 25.00, 1, 1, 1, '2023-01-20 10:13:35', '2023-01-20 15:14:10'),
(108, 16, 224, 'Y.NMAB.FATH.9999/210123/GB/1', 'YNMABFATH9999210123GB1', 1, 10.04, NULL, 0.00, 0, 1, 1, '2023-01-23 10:59:04', '2023-01-23 10:59:04'),
(109, 16, 224, 'Y.NMAB.FATH.9999/210123/GB/2', 'YNMABFATH9999210123GB2', 2, 10.04, NULL, 0.00, 0, 1, 1, '2023-01-23 10:59:04', '2023-01-23 10:59:04'),
(110, 16, 237, 'Y.NMAB.FATH.9999/210123/GB/3', 'YNMABFATH9999210123GB3', 3, 10.04, NULL, 0.00, 0, 1, 1, '2023-01-23 10:59:04', '2023-01-23 10:59:04'),
(111, 16, 237, 'Y.NMAB.FATH.9999/210123/GB/4', 'YNMABFATH9999210123GB4', 4, 10.04, NULL, 0.00, 0, 1, 1, '2023-01-23 10:59:04', '2023-01-23 10:59:04'),
(112, 16, 238, 'Y.NMSS.FATH.9999/210123/GB/1', 'YNMSSFATH9999210123GB1', 1, 10.04, NULL, 0.00, 0, 1, 1, '2023-01-23 10:59:04', '2023-01-23 10:59:04'),
(113, 16, 238, 'Y.NMSS.FATH.9999/210123/GB/2', 'YNMSSFATH9999210123GB2', 2, 10.04, NULL, 0.00, 0, 1, 1, '2023-01-23 10:59:04', '2023-01-23 10:59:04'),
(114, 16, 238, 'Y.NMSS.FATH.9999/210123/GB/3', 'YNMSSFATH9999210123GB3', 3, 10.04, NULL, 0.00, 0, 1, 1, '2023-01-23 10:59:04', '2023-01-23 10:59:04'),
(115, 16, 238, 'Y.NMSS.FATH.9999/210123/GB/4', 'YNMSSFATH9999210123GB4', 4, 10.04, NULL, 0.00, 0, 1, 1, '2023-01-23 10:59:04', '2023-01-23 10:59:04'),
(127, 20, 342, 'Y.NSON.ENRC.1515/240123/GB/1', 'YNSONENRC1515240123GB1', 1, 15.00, 0.00, 15.00, 1, 1, 1, '2023-01-24 11:58:22', '2023-01-24 15:15:07'),
(128, 20, 344, 'Y.NSON.ENRC.1515/240123/GB/2', 'YNSONENRC1515240123GB2', 2, 15.00, 0.00, 15.00, 1, 1, 1, '2023-01-24 11:58:22', '2023-01-24 15:15:11'),
(129, 20, 344, 'Y.NSON.ENRC.1515/240123/GB/3', 'YNSONENRC1515240123GB3', 3, 15.00, 0.00, 15.00, 1, 1, 1, '2023-01-24 11:58:22', '2023-01-24 15:15:14'),
(130, 20, 345, 'Y.NSON.ENRC.1515/240123/P/1', 'YNSONENRC1515240123P1', 1, 15.00, 0.00, 15.00, 1, 1, 1, '2023-01-24 11:58:22', '2023-01-24 15:15:17'),
(131, 21, 355, 'Y.NMBR.ENRC.1515/240123/GB/1', 'YNMBRENRC1515240123GB1', 1, 25.10, 0.10, 25.00, 1, 1, 1, '2023-01-24 14:53:37', '2023-01-24 15:14:54'),
(132, 21, 356, 'Y.NMSS.ENRC.1515/240123/GB/1', 'YNMSSENRC1515240123GB1', 1, 25.10, 0.10, 25.00, 1, 1, 1, '2023-01-24 14:53:37', '2023-01-24 15:15:00'),
(133, 22, 252, 'Y.NMAB.FATH.9999/230123/GB/1', 'YNMABFATH9999230123GB1', 1, 10.04, 0.04, 10.00, 1, 1, 1, '2023-01-28 08:37:22', '2023-01-28 08:43:32'),
(134, 22, 378, 'Y.NMAB.FATH.9999/280123/GB/1', 'YNMABFATH9999280123GB1', 1, 10.04, 0.04, 10.00, 1, 1, 1, '2023-01-28 08:37:22', '2023-01-28 08:43:40'),
(135, 22, 380, 'Y.NMSS.FATH.9999/280123/GB/1', 'YNMSSFATH9999280123GB1', 1, 10.04, 0.04, 10.00, 1, 1, 1, '2023-01-28 08:37:22', '2023-01-28 08:43:45'),
(136, 22, 380, 'Y.NMSS.FATH.9999/280123/GB/2', 'YNMSSFATH9999280123GB2', 2, 10.04, 0.04, 10.00, 1, 1, 1, '2023-01-28 08:37:22', '2023-01-28 08:43:51'),
(137, 22, 380, 'Y.NMSS.FATH.9999/280123/GB/3', 'YNMSSFATH9999280123GB3', 3, 10.04, 0.04, 10.00, 1, 1, 1, '2023-01-28 08:37:22', '2023-01-28 08:43:59'),
(138, 22, 380, 'Y.NMSS.FATH.9999/280123/GB/4', 'YNMSSFATH9999280123GB4', 4, 10.04, 0.04, 10.00, 1, 1, 1, '2023-01-28 08:37:22', '2023-01-28 08:44:06'),
(139, 22, 380, 'Y.NMSS.FATH.9999/280123/GB/5', 'YNMSSFATH9999280123GB5', 5, 10.04, 0.04, 10.00, 1, 1, 1, '2023-01-28 08:37:22', '2023-01-28 08:44:12'),
(140, 22, 380, 'Y.NMSS.FATH.9999/280123/GB/6', 'YNMSSFATH9999280123GB6', 6, 10.04, 0.04, 10.00, 1, 1, 1, '2023-01-28 08:37:22', '2023-01-28 08:44:18'),
(141, 22, 385, 'Y.NMSS.FATH.9999/280123/GB/7', 'YNMSSFATH9999280123GB7', 7, 10.04, 0.04, 10.00, 0, 1, 1, '2023-01-28 08:37:22', '2023-01-28 08:38:02'),
(142, 22, 386, 'Y.NMSHL.FATH.9999/280123/GB/1', 'YNMSHLFATH9999280123GB1', 1, 15.00, 0.00, 15.00, 1, 1, 1, '2023-01-28 08:37:22', '2023-01-28 08:44:24'),
(143, 22, 387, 'Y.NMAB.FATH.9999/280123/P/1', 'YNMABFATH9999280123P1', 1, 10.04, NULL, 0.00, 0, 1, 1, '2023-01-28 08:37:22', '2023-01-28 08:37:22'),
(144, 22, 387, 'Y.NMAB.FATH.9999/280123/P/2', 'YNMABFATH9999280123P2', 2, 10.04, NULL, 0.00, 0, 1, 1, '2023-01-28 08:37:22', '2023-01-28 08:37:22'),
(145, 22, 388, 'Y.NMSS.FATH.9999/280123/P/1', 'YNMSSFATH9999280123P1', 1, 10.04, NULL, 0.00, 0, 1, 1, '2023-01-28 08:37:22', '2023-01-28 08:37:22');

-- --------------------------------------------------------

--
-- Table structure for table `pre_crackings`
--

CREATE TABLE `pre_crackings` (
  `id` bigint(20) UNSIGNED NOT NULL,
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
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `productions`
--

INSERT INTO `productions` (`id`, `tanggal_permintaan`, `id_label`, `shift`, `jumlah_permintaan`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, '2023-01-15', 1, 1, 2, 1, 1, 1, '2023-01-15 11:03:19', '2023-01-15 11:03:19'),
(2, '2023-01-15', 1, 2, 2, 1, 1, 1, '2023-01-15 11:10:24', '2023-01-15 11:10:24'),
(3, '2023-01-20', 2, 1, 2, 1, 1, 1, '2023-01-20 16:14:53', '2023-01-20 16:14:53'),
(4, '2023-01-20', 2, 2, 1, 1, 1, 1, '2023-01-20 16:39:15', '2023-01-20 16:39:15'),
(5, '2023-01-21', 3, 1, 2, 1, 1, 1, '2023-01-21 07:47:12', '2023-01-21 07:47:12'),
(6, '2023-01-21', 3, 2, 2, 1, 1, 1, '2023-01-21 08:08:15', '2023-01-21 08:08:15'),
(7, '2023-01-21', 3, 3, 1, 1, 1, 1, '2023-01-21 10:15:32', '2023-01-21 10:15:32'),
(8, '2023-01-21', 4, 1, 2, 1, 1, 1, '2023-01-21 10:25:20', '2023-01-21 10:25:20'),
(9, '2023-01-21', 4, 2, 2, 1, 1, 1, '2023-01-21 10:32:03', '2023-01-21 10:32:03'),
(10, '2023-01-21', 4, 3, 3, 1, 1, 1, '2023-01-21 13:24:31', '2023-01-21 13:24:31'),
(11, '2023-01-23', 4, 2, 2, 1, 1, 1, '2023-01-23 11:00:18', '2023-01-23 11:00:18'),
(12, '2023-01-24', 5, 1, 3, 1, 1, 1, '2023-01-24 09:48:10', '2023-01-24 09:48:10'),
(13, '2023-01-28', 4, 1, 2, 1, 1, 1, '2023-01-28 08:21:31', '2023-01-28 08:21:31');

-- --------------------------------------------------------

--
-- Table structure for table `production_details`
--

CREATE TABLE `production_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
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
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `production_details`
--

INSERT INTO `production_details` (`id`, `id_production`, `id_label`, `no_bagian`, `berat_bruto_tf`, `berat_sak_tf`, `berat_netto_tf`, `berat_bersih`, `susut`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 89.00, 1.00, 89.00, 88.00, 1.00, 1, 1, 1, '2023-01-15 11:03:29', '2023-01-15 11:03:38'),
(2, 1, 1, 2, 89.00, 1.00, 89.00, 88.00, 1.00, 1, 1, 1, '2023-01-15 11:03:32', '2023-01-15 11:03:41'),
(3, 2, 1, 3, 134.00, 1.00, 149.00, 133.00, 16.00, 1, 1, 1, '2023-01-15 11:10:34', '2023-01-15 11:10:47'),
(4, 2, 1, 4, 134.00, 1.00, 149.00, 133.00, 16.00, 1, 1, 1, '2023-01-15 11:10:38', '2023-01-15 11:10:51'),
(5, 3, 2, 1, 190.00, 1.00, 199.00, 189.00, 10.00, 1, 1, 1, '2023-01-20 16:15:37', '2023-01-20 16:15:52'),
(6, 3, 2, 2, 190.00, 1.00, 199.00, 189.00, 10.00, 1, 1, 1, '2023-01-20 16:15:46', '2023-01-20 16:16:11'),
(7, 4, 2, 3, 198.00, 1.00, 199.00, 197.00, 2.00, 1, 1, 1, '2023-01-20 16:39:20', '2023-01-20 16:39:26'),
(8, 5, 3, 1, 298.00, 1.00, 299.00, 297.00, 2.00, 1, 1, 1, '2023-01-21 07:47:24', '2023-01-21 07:47:34'),
(9, 5, 3, 2, 298.00, 1.00, 299.00, 297.00, 2.00, 1, 1, 1, '2023-01-21 07:47:28', '2023-01-21 07:47:38'),
(10, 6, 3, 3, 298.00, 1.00, 299.00, 297.00, 2.00, 1, 1, 1, '2023-01-21 08:08:42', '2023-01-21 08:08:48'),
(11, 7, 3, 4, 298.00, 1.00, 299.00, 297.00, 2.00, 1, 1, 1, '2023-01-21 10:16:04', '2023-01-21 10:16:08'),
(12, 8, 4, 1, 298.00, 1.00, 299.00, 297.00, 2.00, 1, 1, 1, '2023-01-21 10:25:35', '2023-01-21 10:25:44'),
(13, 8, 4, 2, 298.00, 1.00, 299.00, 297.00, 2.00, 1, 1, 1, '2023-01-21 10:25:41', '2023-01-21 10:25:48'),
(14, 9, 4, 3, 298.00, 1.00, 299.00, 297.00, 2.00, 1, 1, 1, '2023-01-21 10:32:32', '2023-01-21 10:32:35'),
(15, 10, 4, 4, 98.00, 1.00, 299.00, 97.00, 202.00, 1, 1, 1, '2023-01-21 10:36:45', '2023-01-21 10:37:07'),
(16, 10, 4, 5, 89.00, 1.00, 89.00, 88.00, 1.00, 1, 1, 1, '2023-01-21 12:11:00', '2023-01-21 12:11:05'),
(17, 10, 4, 6, 89.00, 1.00, 89.00, 88.00, 1.00, 1, 1, 1, '2023-01-21 13:24:38', '2023-01-21 13:24:41'),
(18, 11, 4, 7, 97.00, 1.00, 97.00, 96.00, 1.00, 1, 1, 1, '2023-01-23 11:00:36', '2023-01-23 11:00:47'),
(19, 11, 4, 8, 97.00, 1.00, 97.00, 96.00, 1.00, 1, 1, 1, '2023-01-23 11:00:41', '2023-01-23 11:00:50'),
(20, 12, 5, 1, 179.00, 1.00, 180.00, 178.00, 2.00, 1, 1, 1, '2023-01-24 09:49:11', '2023-01-24 09:51:25'),
(21, 12, 5, 2, 179.00, 1.00, 180.00, 178.00, 2.00, 1, 1, 1, '2023-01-24 09:49:16', '2023-01-24 09:51:31'),
(22, 12, 5, 3, 180.00, 1.00, 180.00, 179.00, 1.00, 1, 1, 1, '2023-01-24 09:49:21', '2023-01-24 09:51:35'),
(23, 13, 4, 9, 289.00, 1.00, 299.00, 288.00, 11.00, 1, 1, 1, '2023-01-28 08:21:49', '2023-01-28 08:22:08'),
(24, 13, 4, 10, 289.00, 1.00, 299.00, 288.00, 11.00, 1, 1, 1, '2023-01-28 08:21:59', '2023-01-28 08:22:13');

-- --------------------------------------------------------

--
-- Table structure for table `rackings`
--

CREATE TABLE `rackings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_pallet_production` bigint(20) DEFAULT NULL,
  `id_pallet_warehouse` bigint(20) DEFAULT NULL,
  `date_movement` date NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rackings`
--

INSERT INTO `rackings` (`id`, `id_pallet_production`, `id_pallet_warehouse`, `date_movement`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(67, 7, 13, '2023-01-28', 0, 1, 1, '2023-01-28 09:25:00', '2023-01-28 09:25:00'),
(68, 8, 7, '2023-01-28', 0, 1, 1, '2023-01-28 09:25:39', '2023-01-28 09:25:39'),
(69, 10, 11, '2023-01-28', 0, 1, 1, '2023-01-28 09:28:32', '2023-01-28 09:28:32'),
(70, 11, 8, '2023-01-29', 0, 1, 1, '2023-01-29 12:13:01', '2023-01-29 12:13:01'),
(71, 6, 9, '1970-01-01', 0, 1, 1, '2023-01-29 12:13:31', '2023-01-29 12:13:31');

-- --------------------------------------------------------

--
-- Table structure for table `racking_details`
--

CREATE TABLE `racking_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_pallet_production` bigint(20) DEFAULT NULL,
  `id_pallet_warehouse` bigint(20) DEFAULT NULL,
  `id_racking` bigint(20) NOT NULL,
  `id_rapid_test` bigint(20) DEFAULT NULL,
  `id_rapid_test_detail` bigint(20) DEFAULT NULL,
  `id_metal_detector` bigint(20) DEFAULT NULL,
  `id_metal_detector_detail` bigint(20) DEFAULT NULL,
  `id_plug_sample` bigint(20) NOT NULL,
  `id_plug_sample_detail` bigint(20) NOT NULL,
  `id_ultraviolet` bigint(20) NOT NULL,
  `status_sack` bigint(20) DEFAULT NULL,
  `status_merge` bigint(20) DEFAULT NULL,
  `id_merger_from_pallet` bigint(20) DEFAULT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `racking_details`
--

INSERT INTO `racking_details` (`id`, `id_pallet_production`, `id_pallet_warehouse`, `id_racking`, `id_rapid_test`, `id_rapid_test_detail`, `id_metal_detector`, `id_metal_detector_detail`, `id_plug_sample`, `id_plug_sample_detail`, `id_ultraviolet`, `status_sack`, `status_merge`, `id_merger_from_pallet`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(56, 7, 13, 67, 23, 38, 26, 75, 22, 134, 378, NULL, NULL, NULL, 0, 1, 1, '2023-01-28 09:25:52', '2023-01-28 09:25:52'),
(58, 7, 13, 67, 23, 37, 26, 74, 22, 133, 252, NULL, NULL, NULL, 0, 1, 1, '2023-01-28 09:26:22', '2023-01-28 09:26:22'),
(59, 7, 13, 67, NULL, NULL, 26, 82, 22, 142, 386, NULL, NULL, 7, 0, 1, 1, '2023-01-28 09:27:24', '2023-01-29 16:01:00');

-- --------------------------------------------------------

--
-- Table structure for table `rapid_tests`
--

CREATE TABLE `rapid_tests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_pallet_production` bigint(20) NOT NULL,
  `shift` bigint(20) DEFAULT NULL,
  `date_rapid_test` date NOT NULL,
  `status_rapid_test` int(11) DEFAULT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rapid_tests`
--

INSERT INTO `rapid_tests` (`id`, `id_pallet_production`, `shift`, `date_rapid_test`, `status_rapid_test`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(19, 6, NULL, '2023-01-24', NULL, 0, 1, 1, '2023-01-24 15:17:38', '2023-01-24 15:17:38'),
(21, 7, NULL, '2023-01-26', NULL, 1, 1, 1, '2023-01-25 11:24:47', '2023-01-25 11:59:41'),
(23, 7, NULL, '2023-01-28', NULL, 0, 1, 1, '2023-01-28 09:21:05', '2023-01-28 09:21:05');

-- --------------------------------------------------------

--
-- Table structure for table `rapid_test_details`
--

CREATE TABLE `rapid_test_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_pallet_production` bigint(20) DEFAULT NULL,
  `id_rapid_test` bigint(20) DEFAULT NULL,
  `id_metal_detector` bigint(20) NOT NULL,
  `id_metal_detector_detail` bigint(20) NOT NULL,
  `id_plug_sample` bigint(20) NOT NULL,
  `id_plug_sample_detail` bigint(20) NOT NULL,
  `id_ultraviolet` bigint(20) NOT NULL,
  `reprocess` int(11) NOT NULL,
  `sack_weight` float(10,2) DEFAULT NULL,
  `sack_weight_to_production` float(10,2) DEFAULT NULL,
  `sack_weight_after_reprocess` float(10,2) DEFAULT NULL,
  `status_sack` bigint(20) DEFAULT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rapid_test_details`
--

INSERT INTO `rapid_test_details` (`id`, `id_pallet_production`, `id_rapid_test`, `id_metal_detector`, `id_metal_detector_detail`, `id_plug_sample`, `id_plug_sample_detail`, `id_ultraviolet`, `reprocess`, `sack_weight`, `sack_weight_to_production`, `sack_weight_after_reprocess`, `status_sack`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(35, 6, 19, 24, 68, 21, 131, 355, 0, 25.00, NULL, NULL, 1, 0, 1, 1, '2023-01-24 15:18:06', '2023-01-28 08:39:04'),
(36, 6, 19, 24, 69, 21, 132, 356, 0, 25.00, NULL, NULL, 0, 0, 1, 1, '2023-01-24 15:18:14', '2023-01-27 13:20:55'),
(37, 7, 23, 26, 74, 22, 133, 252, 0, 10.00, NULL, NULL, 1, 1, 1, 1, '2023-01-28 09:21:20', '2023-01-28 09:26:22'),
(38, 7, 23, 26, 75, 22, 134, 378, 2, 10.00, 9.00, 10.00, 1, 1, 1, 1, '2023-01-28 09:21:25', '2023-01-28 09:25:52');

-- --------------------------------------------------------

--
-- Table structure for table `raw_materials`
--

CREATE TABLE `raw_materials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_kode_bahan_baku` bigint(20) DEFAULT NULL,
  `kode_bahan_baku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_bahan_baku` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `produk_bahan_baku` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `raw_materials`
--

INSERT INTO `raw_materials` (`id`, `no_kode_bahan_baku`, `kode_bahan_baku`, `nama_bahan_baku`, `produk_bahan_baku`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'NMSA', 'Nutmeg In Shell A', 'Nutmeg Abcd,Nutmeg Ss,Nutmeg Bwp,Nutmeg 80-85,Shell Of Nutmeg,Jamur Abcd Visual,Jamur Ss Visual,Debu Shell,Kulit Tempel', 1, 1, 1, '2023-01-15 10:59:40', '2023-01-15 10:59:40');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reprocesses`
--

CREATE TABLE `reprocesses` (
  `id` bigint(20) UNSIGNED NOT NULL,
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
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sack_weights`
--

CREATE TABLE `sack_weights` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sack_weight` double(10,2) NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sack_weights`
--

INSERT INTO `sack_weights` (`id`, `sack_weight`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 1.00, 1, 1, 1, '2023-01-15 11:02:29', '2023-01-15 11:02:29');

-- --------------------------------------------------------

--
-- Table structure for table `share_lines`
--

CREATE TABLE `share_lines` (
  `id` bigint(20) UNSIGNED NOT NULL,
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
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `share_lines`
--

INSERT INTO `share_lines` (`id`, `id_production`, `id_label`, `line`, `id_leader`, `id_user_line`, `id_supervisor`, `shift`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'A', 1, '1', 1, 1, 1, 1, 1, '2023-01-14 00:00:00', '2023-01-14 00:00:00'),
(2, 1, 1, 'B', 1, '1', 1, 1, 1, 1, 1, '2023-01-14 00:00:00', '2023-01-14 00:00:00'),
(3, 2, 1, 'A', 2, '2', 2, 2, 1, 1, 1, '2023-01-14 00:00:00', '2023-01-14 00:00:00'),
(4, 2, 1, 'B', 2, '2', 2, 2, 1, 1, 1, '2023-01-14 00:00:00', '2023-01-14 00:00:00'),
(6, 3, 2, 'A', 3, '3', 3, 1, 1, 1, 1, '2023-01-20 16:16:43', '2023-01-20 16:16:43'),
(7, 3, 2, 'B', 3, '3', 3, 1, 1, 1, 1, '2023-01-20 16:20:00', '2023-01-20 16:20:00'),
(8, 4, 2, 'A', 5, '5', 5, 2, 1, 1, 1, '2023-01-20 16:39:42', '2023-01-20 16:39:42'),
(9, 5, 3, 'A', 1, '1', 1, 1, 1, 1, 1, '2023-01-21 07:47:52', '2023-01-21 07:47:52'),
(10, 5, 3, 'B', 1, '1', 1, 1, 1, 1, 1, '2023-01-21 07:47:56', '2023-01-21 07:47:56'),
(11, 6, 3, 'A', 2, '2', 2, 2, 1, 1, 1, '2023-01-21 08:08:59', '2023-01-21 08:08:59'),
(12, 7, 3, 'A', 2, '2', 2, 3, 1, 1, 1, '2023-01-21 10:16:21', '2023-01-21 10:16:21'),
(13, 8, 4, 'A', 1, '1', 1, 1, 1, 1, 1, '2023-01-21 10:25:57', '2023-01-21 10:25:57'),
(14, 8, 4, 'B', 1, '1', 1, 1, 1, 1, 1, '2023-01-21 10:27:02', '2023-01-21 10:27:02'),
(15, 9, 4, 'A', 5, '5', 5, 2, 1, 1, 1, '2023-01-21 10:32:47', '2023-01-21 10:32:47'),
(16, 10, 4, 'A', 2, '2', 2, 3, 1, 1, 1, '2023-01-21 10:47:49', '2023-01-21 10:47:49'),
(17, 10, 4, 'B', 2, '2', 2, 3, 1, 1, 1, '2023-01-21 12:11:20', '2023-01-21 12:11:20'),
(18, 10, 4, 'C', 2, '2', 2, 3, 1, 1, 1, '2023-01-21 13:25:03', '2023-01-21 13:25:03'),
(19, 11, 4, 'A', 1, '1', 1, 2, 1, 1, 1, '2023-01-23 11:01:12', '2023-01-23 11:01:12'),
(20, 11, 4, 'B', 2, '2', 1, 2, 1, 1, 1, '2023-01-23 11:01:20', '2023-01-23 11:01:20'),
(21, 12, 5, 'A', 1, '1', 1, 1, 1, 1, 1, '2023-01-24 09:51:55', '2023-01-24 09:51:55'),
(22, 12, 5, 'B', 1, '1', 1, 1, 1, 1, 1, '2023-01-24 09:51:59', '2023-01-24 09:51:59'),
(23, 12, 5, 'C', 1, '1', 1, 1, 1, 1, 1, '2023-01-24 09:52:02', '2023-01-24 09:52:02'),
(24, 13, 4, 'A', 2, '2', 2, 1, 1, 1, 1, '2023-01-28 08:22:35', '2023-01-28 08:22:35'),
(25, 13, 4, 'B', 2, '2', 2, 1, 1, 1, 1, '2023-01-28 08:22:43', '2023-01-28 08:22:43');

-- --------------------------------------------------------

--
-- Table structure for table `shifts`
--

CREATE TABLE `shifts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `shift` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `work_hour_first` time NOT NULL,
  `work_hour_last` time NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shifts`
--

INSERT INTO `shifts` (`id`, `shift`, `work_hour_first`, `work_hour_last`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Shift 1', '07:00:00', '15:00:00', 1, 1, 1, '2023-01-15 11:02:08', '2023-01-15 11:02:08'),
(2, 'Shift 2', '15:00:00', '23:00:00', 1, 1, 1, '2023-01-15 11:02:16', '2023-01-15 11:02:16'),
(3, 'Shift 3', '22:00:00', '07:00:00', 1, 1, 1, '2023-01-21 10:15:22', '2023-01-21 10:15:22');

-- --------------------------------------------------------

--
-- Table structure for table `sortings`
--

CREATE TABLE `sortings` (
  `id` bigint(20) UNSIGNED NOT NULL,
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
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sortings`
--

INSERT INTO `sortings` (`id`, `id_production`, `id_label`, `id_share_line`, `no_bagian`, `no_urut`, `produk_bahan_baku`, `berat_bruto_sorting`, `berat_keranjang_sorting`, `berat_netto_sorting`, `susut_sorting`, `total_reproses`, `status_sorting`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 1, 1, 'Nutmeg Abcd', 31.00, 1.00, 30.00, 1.00, 0, 1, 3, 1, 1, '2023-01-15 11:04:11', '2023-01-15 11:06:28'),
(2, 1, 1, 1, 1, 2, 'Nutmeg Ss', 31.00, 1.00, 30.00, 1.00, 0, 1, 3, 1, 1, '2023-01-15 11:04:11', '2023-01-15 11:06:24'),
(3, 1, 1, 1, 1, 3, 'Shell Of Nutmeg', 26.00, 1.00, 25.00, 1.00, 0, 1, 9, 1, 1, '2023-01-15 11:04:11', '2023-01-15 11:05:23'),
(4, 1, 1, 1, 1, 1, 'Jamur Abcd Visual', 2.00, 1.00, 1.00, 1.00, 0, 0, 3, 1, 1, '2023-01-15 11:04:17', '2023-01-15 11:05:36'),
(5, 1, 1, 1, 1, 2, 'Jamur Ss Visual', 2.00, 1.00, 1.00, 1.00, 0, 0, 3, 1, 1, '2023-01-15 11:04:17', '2023-01-15 11:05:40'),
(6, 1, 1, 2, 2, 1, 'Nutmeg Abcd', 31.00, 1.00, 30.00, -1.00, 0, 1, 3, 1, 1, '2023-01-15 11:07:17', '2023-01-15 11:08:08'),
(7, 1, 1, 2, 2, 2, 'Nutmeg Ss', 31.00, 1.00, 30.00, -1.00, 0, 1, 3, 1, 1, '2023-01-15 11:07:17', '2023-01-15 11:08:11'),
(8, 1, 1, 2, 2, 3, 'Shell Of Nutmeg', 30.00, 1.00, 29.00, -1.00, 0, 1, 9, 1, 1, '2023-01-15 11:07:17', '2023-01-15 11:08:03'),
(9, 1, 1, 2, 2, 1, 'Jamur Abcd Visual', 0.00, 0.00, 0.00, -1.00, 0, 0, 0, 1, 1, '2023-01-15 11:07:26', '2023-01-15 11:07:54'),
(10, 1, 1, 2, 2, 2, 'Jamur Ss Visual', 0.00, 0.00, 0.00, -1.00, 0, 0, 0, 1, 1, '2023-01-15 11:07:26', '2023-01-15 11:07:54'),
(11, 2, 1, 3, 3, 1, 'Nutmeg Abcd', 31.00, 1.00, 30.00, 35.00, 0, 1, 3, 1, 1, '2023-01-15 11:11:17', '2023-01-15 11:56:31'),
(12, 2, 1, 3, 3, 2, 'Nutmeg Ss', 31.00, 1.00, 30.00, 35.00, 0, 1, 3, 1, 1, '2023-01-15 11:11:17', '2023-01-15 11:56:34'),
(13, 2, 1, 3, 3, 3, 'Shell Of Nutmeg', 29.00, 1.00, 28.00, 35.00, 0, 1, 9, 1, 1, '2023-01-15 11:11:17', '2023-01-15 11:56:37'),
(14, 2, 1, 3, 3, 1, 'Jamur Abcd Visual', 6.00, 1.00, 5.00, 35.00, 0, 0, 0, 1, 1, '2023-01-15 11:11:24', '2023-01-15 11:15:12'),
(15, 2, 1, 3, 3, 2, 'Jamur Ss Visual', 6.00, 1.00, 5.00, 35.00, 0, 0, 0, 1, 1, '2023-01-15 11:11:24', '2023-01-15 11:15:12'),
(16, 2, 1, 4, 4, 1, 'Nutmeg Abcd', 31.00, 1.00, 30.00, 45.00, 0, 1, 3, 1, 1, '2023-01-15 11:29:10', '2023-01-16 11:05:37'),
(17, 2, 1, 4, 4, 2, 'Nutmeg Ss', 31.00, 1.00, 30.00, 45.00, 0, 1, 0, 1, 1, '2023-01-15 11:29:10', '2023-01-15 11:55:05'),
(18, 2, 1, 4, 4, 3, 'Shell Of Nutmeg', 29.00, 1.00, 28.00, 45.00, 0, 1, 0, 1, 1, '2023-01-15 11:29:10', '2023-01-15 11:55:10'),
(19, 2, 1, 4, 4, 1, 'Jamur Abcd Visual', 0.00, 0.00, 0.00, 45.00, 0, 0, 0, 1, 1, '2023-01-15 11:29:16', '2023-01-15 11:29:43'),
(20, 2, 1, 4, 4, 2, 'Jamur Ss Visual', 0.00, 0.00, 0.00, 45.00, 0, 0, 0, 1, 1, '2023-01-15 11:29:16', '2023-01-15 11:29:43'),
(21, 3, 2, 6, 1, 1, 'Nutmeg Abcd', 71.00, 1.00, 70.00, 1.00, 0, 1, 3, 1, 1, '2023-01-20 16:17:21', '2023-01-20 16:33:51'),
(22, 3, 2, 6, 1, 2, 'Nutmeg Ss', 49.00, 1.00, 48.00, 1.00, 0, 1, 3, 1, 1, '2023-01-20 16:17:21', '2023-01-20 16:33:55'),
(23, 3, 2, 6, 1, 3, 'Nutmeg Bwp', 20.00, 1.00, 19.00, 1.00, 0, 1, 1, 1, 1, '2023-01-20 16:17:21', '2023-01-20 16:20:37'),
(24, 3, 2, 6, 1, 4, 'Shell Of Nutmeg', 16.00, 1.00, 15.00, 1.00, 0, 1, 9, 1, 1, '2023-01-20 16:17:21', '2023-01-20 16:33:25'),
(25, 3, 2, 6, 1, 5, 'Nutmeg 80-85', 13.00, 1.00, 12.00, 1.00, 0, 1, 3, 1, 1, '2023-01-20 16:17:21', '2023-01-20 16:33:47'),
(26, 3, 2, 6, 1, 1, 'Jamur Abcd Visual', 8.00, 1.00, 7.00, 1.00, 0, 0, 3, 1, 1, '2023-01-20 16:17:28', '2023-01-20 16:34:01'),
(27, 3, 2, 6, 1, 2, 'Jamur Ss Visual', 8.00, 1.00, 7.00, 1.00, 0, 0, 3, 1, 1, '2023-01-20 16:17:28', '2023-01-20 16:34:04'),
(28, 3, 2, 6, 1, 3, 'Debu Shell', 4.00, 1.00, 3.00, 1.00, 0, 0, 9, 1, 1, '2023-01-20 16:17:28', '2023-01-20 16:33:21'),
(29, 3, 2, 6, 1, 4, 'Kulit Tempel', 8.00, 1.00, 7.00, 1.00, 0, 0, 9, 1, 1, '2023-01-20 16:17:28', '2023-01-20 16:33:23'),
(30, 3, 2, 7, 2, 1, 'Nutmeg Abcd', 62.00, 1.00, 61.00, 1.00, 0, 1, 3, 1, 1, '2023-01-20 16:20:13', '2023-01-20 16:34:39'),
(31, 3, 2, 7, 2, 2, 'Nutmeg Ss', 31.00, 1.00, 30.00, 1.00, 0, 1, 3, 1, 1, '2023-01-20 16:20:13', '2023-01-20 16:34:42'),
(32, 3, 2, 7, 2, 3, 'Nutmeg Bwp', 22.00, 1.00, 21.00, 1.00, 0, 1, 1, 1, 1, '2023-01-20 16:20:13', '2023-01-20 16:33:07'),
(33, 3, 2, 7, 2, 4, 'Nutmeg 80-85', 21.00, 1.00, 20.00, 1.00, 0, 1, 3, 1, 1, '2023-01-20 16:20:13', '2023-01-20 16:34:36'),
(34, 3, 2, 7, 2, 5, 'Shell Of Nutmeg', 17.00, 1.00, 16.00, 1.00, 0, 1, 9, 1, 1, '2023-01-20 16:20:13', '2023-01-20 16:33:34'),
(39, 3, 2, 7, 2, 1, 'Jamur Abcd Visual', 13.00, 1.00, 12.00, 1.00, 0, 0, 3, 1, 1, '2023-01-20 16:23:32', '2023-01-20 16:34:46'),
(40, 3, 2, 7, 2, 2, 'Jamur Ss Visual', 13.00, 1.00, 12.00, 1.00, 0, 0, 3, 1, 1, '2023-01-20 16:23:32', '2023-01-20 16:34:48'),
(41, 3, 2, 7, 2, 3, 'Debu Shell', 9.00, 1.00, 8.00, 1.00, 0, 0, 9, 1, 1, '2023-01-20 16:23:32', '2023-01-20 16:33:30'),
(42, 3, 2, 7, 2, 4, 'Kulit Tempel', 9.00, 1.00, 8.00, 1.00, 0, 0, 9, 1, 1, '2023-01-20 16:23:32', '2023-01-20 16:33:32'),
(43, 4, 2, 8, 3, 1, 'Nutmeg Abcd', 27.00, 1.00, 26.00, 13.00, 0, 1, 3, 1, 1, '2023-01-20 16:39:55', '2023-01-20 16:42:01'),
(44, 4, 2, 8, 3, 2, 'Nutmeg Ss', 27.00, 1.00, 26.00, 13.00, 0, 1, 3, 1, 1, '2023-01-20 16:39:55', '2023-01-20 16:42:07'),
(45, 4, 2, 8, 3, 3, 'Nutmeg Bwp', 27.00, 1.00, 26.00, 13.00, 0, 1, 3, 1, 1, '2023-01-20 16:39:55', '2023-01-20 16:42:04'),
(46, 4, 2, 8, 3, 4, 'Nutmeg 80-85', 27.00, 1.00, 26.00, 13.00, 0, 1, 3, 1, 1, '2023-01-20 16:39:55', '2023-01-20 16:41:57'),
(47, 4, 2, 8, 3, 5, 'Shell Of Nutmeg', 45.00, 1.00, 44.00, 13.00, 0, 1, 9, 1, 1, '2023-01-20 16:39:55', '2023-01-20 16:41:47'),
(48, 4, 2, 8, 3, 1, 'Jamur Abcd Visual', 12.00, 1.00, 11.00, 13.00, 0, 0, 3, 1, 1, '2023-01-20 16:40:03', '2023-01-20 16:42:14'),
(49, 4, 2, 8, 3, 2, 'Jamur Ss Visual', 12.00, 1.00, 11.00, 13.00, 0, 0, 3, 1, 1, '2023-01-20 16:40:03', '2023-01-20 16:42:16'),
(50, 4, 2, 8, 3, 3, 'Debu Shell', 8.00, 1.00, 7.00, 13.00, 0, 0, 9, 1, 1, '2023-01-20 16:40:03', '2023-01-20 16:41:44'),
(51, 4, 2, 8, 3, 4, 'Kulit Tempel', 8.00, 1.00, 7.00, 13.00, 0, 0, 9, 1, 1, '2023-01-20 16:40:03', '2023-01-20 16:41:45'),
(52, 5, 3, 9, 1, 1, 'Nutmeg Abcd', 30.00, 1.00, 29.00, 21.00, 0, 1, 3, 1, 1, '2023-01-21 07:48:13', '2023-01-21 08:00:03'),
(53, 5, 3, 9, 1, 2, 'Nutmeg Ss', 30.00, 1.00, 29.00, 21.00, 0, 1, 3, 1, 1, '2023-01-21 07:48:13', '2023-01-21 08:00:10'),
(54, 5, 3, 9, 1, 3, 'Nutmeg Bwp', 30.00, 1.00, 29.00, 21.00, 0, 1, 3, 1, 1, '2023-01-21 07:48:13', '2023-01-21 08:00:07'),
(55, 5, 3, 9, 1, 4, 'Shell Of Nutmeg', 45.00, 1.00, 44.00, 21.00, 0, 1, 9, 1, 1, '2023-01-21 07:48:13', '2023-01-21 07:59:52'),
(56, 5, 3, 9, 1, 5, 'Nutmeg 80-85', 30.00, 1.00, 29.00, 21.00, 0, 1, 3, 1, 1, '2023-01-21 07:48:13', '2023-01-21 07:59:59'),
(57, 5, 3, 9, 1, 1, 'Jamur Abcd Visual', 30.00, 1.00, 29.00, 21.00, 0, 0, 3, 1, 1, '2023-01-21 07:48:20', '2023-01-21 08:00:16'),
(58, 5, 3, 9, 1, 2, 'Jamur Ss Visual', 30.00, 1.00, 29.00, 21.00, 0, 0, 3, 1, 1, '2023-01-21 07:48:20', '2023-01-21 08:00:19'),
(59, 5, 3, 9, 1, 3, 'Debu Shell', 30.00, 1.00, 29.00, 21.00, 0, 0, 9, 1, 1, '2023-01-21 07:48:20', '2023-01-21 07:59:46'),
(60, 5, 3, 9, 1, 4, 'Kulit Tempel', 30.00, 1.00, 29.00, 21.00, 0, 0, 9, 1, 1, '2023-01-21 07:48:20', '2023-01-21 07:59:48'),
(61, 5, 3, 10, 2, 1, 'Nutmeg Abcd', 30.00, 1.00, 29.00, 21.00, 0, 1, 3, 1, 1, '2023-01-21 08:03:27', '2023-01-21 08:05:32'),
(62, 5, 3, 10, 2, 2, 'Nutmeg Ss', 30.00, 1.00, 29.00, 21.00, 0, 1, 3, 1, 1, '2023-01-21 08:03:27', '2023-01-21 08:05:38'),
(63, 5, 3, 10, 2, 3, 'Nutmeg Bwp', 30.00, 1.00, 29.00, 21.00, 0, 1, 3, 1, 1, '2023-01-21 08:03:27', '2023-01-21 08:05:35'),
(64, 5, 3, 10, 2, 4, 'Nutmeg 80-85', 30.00, 1.00, 29.00, 21.00, 0, 1, 3, 1, 1, '2023-01-21 08:03:27', '2023-01-21 08:05:28'),
(65, 5, 3, 10, 2, 5, 'Shell Of Nutmeg', 45.00, 1.00, 44.00, 21.00, 0, 1, 9, 1, 1, '2023-01-21 08:03:27', '2023-01-21 08:05:19'),
(70, 5, 3, 10, 2, 1, 'Jamur Abcd Visual', 30.00, 1.00, 29.00, 21.00, 0, 0, 3, 1, 1, '2023-01-21 08:04:30', '2023-01-21 08:20:00'),
(71, 5, 3, 10, 2, 2, 'Jamur Ss Visual', 30.00, 1.00, 29.00, 21.00, 0, 0, 3, 1, 1, '2023-01-21 08:04:30', '2023-01-21 08:20:03'),
(72, 5, 3, 10, 2, 3, 'Debu Shell', 30.00, 1.00, 29.00, 21.00, 0, 0, 9, 1, 1, '2023-01-21 08:04:30', '2023-01-21 08:05:15'),
(73, 5, 3, 10, 2, 4, 'Kulit Tempel', 30.00, 1.00, 29.00, 21.00, 0, 0, 9, 1, 1, '2023-01-21 08:04:30', '2023-01-21 08:05:17'),
(74, 6, 3, 11, 3, 1, 'Nutmeg Abcd', 24.00, 1.00, 23.00, 97.00, 0, 1, 3, 1, 1, '2023-01-21 08:09:12', '2023-01-21 08:12:00'),
(75, 6, 3, 11, 3, 2, 'Nutmeg Ss', 24.00, 1.00, 23.00, 97.00, 0, 1, 3, 1, 1, '2023-01-21 08:09:12', '2023-01-21 08:12:06'),
(76, 6, 3, 11, 3, 3, 'Nutmeg Bwp', 24.00, 1.00, 23.00, 97.00, 0, 1, 3, 1, 1, '2023-01-21 08:09:12', '2023-01-21 08:12:02'),
(77, 6, 3, 11, 3, 4, 'Nutmeg 80-85', 24.00, 1.00, 23.00, 97.00, 0, 1, 3, 1, 1, '2023-01-21 08:09:12', '2023-01-21 08:11:57'),
(78, 6, 3, 11, 3, 5, 'Shell Of Nutmeg', 17.00, 1.00, 16.00, 97.00, 0, 1, 9, 1, 1, '2023-01-21 08:09:12', '2023-01-21 08:11:53'),
(79, 6, 3, 11, 3, 1, 'Jamur Abcd Visual', 24.00, 1.00, 23.00, 97.00, 0, 0, 3, 1, 1, '2023-01-21 08:09:21', '2023-01-21 08:20:51'),
(80, 6, 3, 11, 3, 2, 'Jamur Ss Visual', 24.00, 1.00, 23.00, 97.00, 0, 0, 3, 1, 1, '2023-01-21 08:09:21', '2023-01-21 08:20:54'),
(81, 6, 3, 11, 3, 3, 'Debu Shell', 24.00, 1.00, 23.00, 97.00, 0, 0, 9, 1, 1, '2023-01-21 08:09:21', '2023-01-21 08:11:49'),
(82, 6, 3, 11, 3, 4, 'Kulit Tempel', 24.00, 1.00, 23.00, 97.00, 0, 0, 9, 1, 1, '2023-01-21 08:09:21', '2023-01-21 08:11:51'),
(83, 7, 3, 12, 4, 1, 'Nutmeg 80-85', 30.00, 1.00, 29.00, 268.00, 0, 1, 3, 1, 1, '2023-01-21 10:17:07', '2023-01-21 10:17:17'),
(84, 8, 4, 13, 1, 1, 'Nutmeg Abcd', 31.00, 1.00, 30.00, 197.00, 0, 1, 3, 1, 1, '2023-01-21 10:26:04', '2023-01-21 10:26:32'),
(85, 8, 4, 13, 1, 2, 'Nutmeg Ss', 31.00, 1.00, 30.00, 197.00, 0, 1, 3, 1, 1, '2023-01-21 10:26:04', '2023-01-21 10:26:34'),
(86, 8, 4, 13, 1, 1, 'Jamur Abcd Visual', 21.00, 1.00, 20.00, 197.00, 0, 0, 0, 1, 1, '2023-01-21 10:26:12', '2023-01-21 10:26:26'),
(87, 8, 4, 13, 1, 2, 'Jamur Ss Visual', 21.00, 1.00, 20.00, 197.00, 0, 0, 0, 1, 1, '2023-01-21 10:26:12', '2023-01-21 10:26:26'),
(88, 8, 4, 14, 2, 1, 'Nutmeg Abcd', 31.00, 1.00, 30.00, 197.00, 0, 1, 3, 1, 1, '2023-01-21 10:27:11', '2023-01-21 10:27:39'),
(89, 8, 4, 14, 2, 2, 'Nutmeg Ss', 31.00, 1.00, 30.00, 197.00, 0, 1, 3, 1, 1, '2023-01-21 10:27:11', '2023-01-21 10:27:42'),
(90, 8, 4, 14, 2, 1, 'Jamur Abcd Visual', 21.00, 1.00, 20.00, 197.00, 0, 0, 0, 1, 1, '2023-01-21 10:27:19', '2023-01-21 10:27:34'),
(91, 8, 4, 14, 2, 2, 'Jamur Ss Visual', 21.00, 1.00, 20.00, 197.00, 0, 0, 0, 1, 1, '2023-01-21 10:27:19', '2023-01-21 10:27:34'),
(92, 9, 4, 15, 3, 1, 'Nutmeg Abcd', 28.00, 1.00, 27.00, 203.00, 0, 1, 3, 1, 1, '2023-01-21 10:32:54', '2023-01-21 10:33:33'),
(93, 9, 4, 15, 3, 2, 'Nutmeg Ss', 28.00, 1.00, 27.00, 203.00, 0, 1, 3, 1, 1, '2023-01-21 10:32:54', '2023-01-21 10:33:33'),
(94, 9, 4, 15, 3, 1, 'Jamur Abcd Visual', 21.00, 1.00, 20.00, 203.00, 0, 0, 0, 1, 1, '2023-01-21 10:33:01', '2023-01-21 10:33:33'),
(95, 9, 4, 15, 3, 2, 'Jamur Ss Visual', 21.00, 1.00, 20.00, 203.00, 0, 0, 0, 1, 1, '2023-01-21 10:33:01', '2023-01-21 10:33:33'),
(96, 10, 4, 16, 4, 1, 'Nutmeg Abcd', 30.00, 1.00, 29.00, 1.00, 0, 1, 3, 1, 1, '2023-01-21 10:48:02', '2023-01-21 13:36:03'),
(97, 10, 4, 16, 4, 2, 'Nutmeg Ss', 30.00, 1.00, 29.00, 1.00, 0, 1, 3, 1, 1, '2023-01-21 10:48:02', '2023-01-21 13:36:05'),
(98, 10, 4, 16, 4, 1, 'Jamur Abcd Visual', 20.00, 1.00, 19.00, 1.00, 0, 0, 0, 1, 1, '2023-01-21 10:48:10', '2023-01-21 10:48:35'),
(99, 10, 4, 16, 4, 2, 'Jamur Ss Visual', 20.00, 1.00, 19.00, 1.00, 0, 0, 0, 1, 1, '2023-01-21 10:48:10', '2023-01-21 10:48:35'),
(100, 10, 4, 17, 5, 1, 'Nutmeg Abcd', 31.00, 1.00, 30.00, -12.00, 0, 1, 3, 1, 1, '2023-01-21 12:11:27', '2023-01-21 13:36:21'),
(101, 10, 4, 17, 5, 2, 'Nutmeg Ss', 31.00, 1.00, 30.00, -12.00, 0, 1, 3, 1, 1, '2023-01-21 12:11:27', '2023-01-21 13:36:23'),
(102, 10, 4, 17, 5, 1, 'Jamur Abcd Visual', 21.00, 1.00, 20.00, -12.00, 0, 0, 0, 1, 1, '2023-01-21 12:11:32', '2023-01-21 12:12:01'),
(103, 10, 4, 17, 5, 2, 'Jamur Ss Visual', 21.00, 1.00, 20.00, -12.00, 0, 0, 0, 1, 1, '2023-01-21 12:11:32', '2023-01-21 12:12:01'),
(104, 10, 4, 18, 6, 1, 'Nutmeg Abcd', 31.00, 1.00, 30.00, 28.00, 0, 1, 3, 1, 1, '2023-01-21 13:25:09', '2023-01-21 13:36:36'),
(105, 10, 4, 18, 6, 2, 'Nutmeg Ss', 31.00, 1.00, 30.00, 28.00, 0, 1, 3, 1, 1, '2023-01-21 13:25:09', '2023-01-21 13:36:39'),
(106, 10, 4, 18, 5, 1, 'Jamur Abcd Visual', 21.00, 1.00, 20.00, 48.00, 0, 0, 0, 1, 1, '2023-01-21 13:25:15', '2023-01-21 13:25:28'),
(107, 10, 4, 18, 5, 2, 'Jamur Ss Visual', 21.00, 1.00, 20.00, 48.00, 0, 0, 0, 1, 1, '2023-01-21 13:25:15', '2023-01-21 13:25:28'),
(108, 11, 4, 19, 7, 1, 'Nutmeg Abcd', 32.00, 1.00, 31.00, 32.00, 0, 1, 3, 1, 1, '2023-01-23 11:01:26', '2023-01-23 11:02:01'),
(109, 11, 4, 19, 7, 2, 'Nutmeg Ss', 32.00, 1.00, 31.00, 32.00, 0, 1, 3, 1, 1, '2023-01-23 11:01:26', '2023-01-23 11:02:04'),
(110, 11, 4, 19, 7, 1, 'Jamur Abcd Visual', 2.00, 1.00, 1.00, 32.00, 0, 0, 0, 1, 1, '2023-01-23 11:01:53', '2023-01-23 11:01:56'),
(111, 11, 4, 19, 7, 2, 'Jamur Ss Visual', 2.00, 1.00, 1.00, 32.00, 0, 0, 0, 1, 1, '2023-01-23 11:01:53', '2023-01-23 11:01:56'),
(112, 11, 4, 20, 8, 1, 'Nutmeg Abcd', 32.00, 1.00, 31.00, 32.00, 0, 1, 3, 1, 1, '2023-01-23 11:02:41', '2023-01-23 11:03:04'),
(113, 11, 4, 20, 8, 2, 'Nutmeg Ss', 32.00, 1.00, 31.00, 32.00, 0, 1, 3, 1, 1, '2023-01-23 11:02:41', '2023-01-23 11:03:06'),
(114, 11, 4, 20, 8, 1, 'Jamur Abcd Visual', 2.00, 1.00, 1.00, 32.00, 0, 0, 0, 1, 1, '2023-01-23 11:02:47', '2023-01-23 11:02:59'),
(115, 11, 4, 20, 8, 2, 'Jamur Ss Visual', 2.00, 1.00, 1.00, 32.00, 0, 0, 0, 1, 1, '2023-01-23 11:02:47', '2023-01-23 11:02:59'),
(116, 12, 5, 21, 1, 1, 'Nutmeg Abcd', 21.00, 0.50, 20.50, 5.50, 0, 1, 3, 1, 1, '2023-01-24 09:52:32', '2023-01-24 09:56:35'),
(117, 12, 5, 21, 1, 2, 'Nutmeg Ss', 40.00, 0.50, 39.50, 5.50, 0, 1, 3, 1, 1, '2023-01-24 09:52:32', '2023-01-24 09:56:41'),
(118, 12, 5, 21, 1, 3, 'Nutmeg Bwp', 22.00, 0.50, 21.50, 5.50, 0, 1, 1, 1, 1, '2023-01-24 09:52:32', '2023-01-24 09:54:33'),
(119, 12, 5, 21, 1, 4, 'Nutmeg 80-85', 3.00, 0.50, 2.50, 5.50, 0, 1, 3, 1, 1, '2023-01-24 09:52:32', '2023-01-24 09:56:29'),
(120, 12, 5, 21, 1, 5, 'Shell Of Nutmeg', 54.00, 0.50, 53.50, 5.50, 0, 1, 9, 1, 1, '2023-01-24 09:52:32', '2023-01-24 09:54:18'),
(121, 12, 5, 21, 1, 1, 'Jamur Abcd Visual', 10.00, 0.50, 9.50, 5.50, 0, 0, 3, 1, 1, '2023-01-24 09:52:41', '2023-01-24 12:01:34'),
(122, 12, 5, 21, 1, 2, 'Jamur Ss Visual', 10.00, 0.50, 9.50, 5.50, 0, 0, 3, 1, 1, '2023-01-24 09:52:41', '2023-01-24 11:27:30'),
(123, 12, 5, 21, 1, 3, 'Debu Shell', 6.00, 0.50, 5.50, 5.50, 0, 0, 9, 1, 1, '2023-01-24 09:52:41', '2023-01-24 09:54:21'),
(124, 12, 5, 21, 1, 4, 'Kulit Tempel', 11.00, 0.50, 10.50, 5.50, 0, 0, 9, 1, 1, '2023-01-24 09:52:41', '2023-01-24 09:57:10'),
(125, 12, 5, 22, 2, 1, 'Nutmeg Abcd', 35.00, 1.00, 34.00, 1.00, 0, 1, 3, 1, 1, '2023-01-24 09:58:19', '2023-01-24 11:56:41'),
(126, 12, 5, 22, 2, 2, 'Nutmeg Ss', 60.00, 1.00, 59.00, 1.00, 0, 1, 3, 1, 1, '2023-01-24 09:58:19', '2023-01-24 11:56:41'),
(127, 12, 5, 22, 2, 3, 'Nutmeg Bwp', 36.00, 1.00, 35.00, 1.00, 0, 1, 1, 1, 1, '2023-01-24 09:58:19', '2023-01-24 11:56:41'),
(128, 12, 5, 22, 2, 4, 'Nutmeg 80-85', 4.00, 1.00, 3.00, 1.00, 0, 1, 3, 1, 1, '2023-01-24 09:58:19', '2023-01-24 11:56:41'),
(130, 12, 5, 22, 2, 1, 'Jamur Abcd Visual', 2.00, 1.00, 1.00, 1.00, 0, 0, 3, 1, 1, '2023-01-24 09:58:27', '2023-01-24 12:02:05'),
(131, 12, 5, 22, 2, 2, 'Jamur Ss Visual', 4.00, 1.00, 3.00, 1.00, 0, 0, 3, 1, 1, '2023-01-24 09:58:27', '2023-01-24 11:56:41'),
(132, 12, 5, 22, 2, 3, 'Debu Shell', 2.00, 1.00, 1.00, 1.00, 0, 0, 9, 1, 1, '2023-01-24 09:58:27', '2023-01-24 11:56:41'),
(133, 12, 5, 22, 2, 4, 'Kulit Tempel', 2.00, 1.00, 1.00, 1.00, 0, 0, 9, 1, 1, '2023-01-24 09:58:27', '2023-01-24 11:56:41'),
(134, 12, 5, 23, 3, 1, 'Nutmeg Abcd', 33.00, 1.00, 32.00, 1.00, 0, 1, 3, 1, 1, '2023-01-24 10:09:11', '2023-01-24 10:12:51'),
(135, 12, 5, 23, 3, 2, 'Nutmeg Ss', 37.00, 1.00, 36.00, 1.00, 0, 1, 3, 1, 1, '2023-01-24 10:09:11', '2023-01-24 10:12:59'),
(136, 12, 5, 23, 3, 3, 'Nutmeg Bwp', 33.00, 1.00, 32.00, 1.00, 0, 1, 1, 1, 1, '2023-01-24 10:09:11', '2023-01-24 10:11:45'),
(137, 12, 5, 23, 3, 4, 'Nutmeg 80-85', 5.00, 1.00, 4.00, 1.00, 0, 1, 3, 1, 1, '2023-01-24 10:09:11', '2023-01-24 10:12:44'),
(138, 12, 5, 23, 3, 5, 'Shell Of Nutmeg', 40.00, 1.00, 39.00, 1.00, 0, 1, 9, 1, 1, '2023-01-24 10:09:11', '2023-01-24 10:11:45'),
(139, 12, 5, 23, 3, 1, 'Jamur Abcd Visual', 10.00, 1.00, 9.00, 1.00, 0, 0, 3, 1, 1, '2023-01-24 10:09:37', '2023-01-24 12:02:10'),
(140, 12, 5, 23, 3, 2, 'Jamur Ss Visual', 11.00, 1.00, 10.00, 1.00, 0, 0, 3, 1, 1, '2023-01-24 10:09:37', '2023-01-24 11:36:15'),
(141, 12, 5, 23, 3, 3, 'Debu Shell', 12.00, 1.00, 11.00, 1.00, 0, 0, 9, 1, 1, '2023-01-24 10:09:37', '2023-01-24 10:11:52'),
(142, 12, 5, 23, 3, 4, 'Kulit Tempel', 6.00, 1.00, 5.00, 1.00, 0, 0, 9, 1, 1, '2023-01-24 10:09:37', '2023-01-24 10:11:45'),
(144, 12, 5, 22, 2, 1, 'Shell Of Nutmeg', 41.00, 1.00, 40.00, 1.00, 0, 1, 9, 1, 1, '2023-01-24 11:56:28', '2023-01-24 11:57:48'),
(146, 13, 4, 24, 9, 1, 'Nutmeg Abcd', 41.00, 1.00, 40.00, 49.00, 0, 1, 3, 1, 1, '2023-01-28 08:22:57', '2023-01-28 08:24:13'),
(147, 13, 4, 24, 9, 2, 'Nutmeg Ss', 41.00, 1.00, 40.00, 49.00, 0, 1, 3, 1, 1, '2023-01-28 08:22:57', '2023-01-28 08:30:40'),
(148, 13, 4, 24, 9, 3, 'Shell Of Nutmeg', 60.00, 1.00, 59.00, 49.00, 0, 1, 9, 1, 1, '2023-01-28 08:22:57', '2023-01-28 08:24:58'),
(149, 13, 4, 24, 9, 1, 'Jamur Abcd Visual', 61.00, 1.00, 60.00, 49.00, 0, 0, 3, 1, 1, '2023-01-28 08:23:05', '2023-01-28 08:24:24'),
(150, 13, 4, 24, 9, 2, 'Jamur Ss Visual', 41.00, 1.00, 40.00, 49.00, 0, 0, 3, 1, 1, '2023-01-28 08:23:05', '2023-01-28 08:24:28'),
(151, 13, 4, 25, 10, 1, 'Nutmeg Abcd', 41.00, 1.00, 40.00, 89.00, 0, 1, 3, 1, 1, '2023-01-28 08:27:09', '2023-01-28 08:28:02'),
(152, 13, 4, 25, 10, 2, 'Nutmeg Ss', 41.00, 1.00, 40.00, 89.00, 0, 1, 3, 1, 1, '2023-01-28 08:27:09', '2023-01-28 08:31:07'),
(153, 13, 4, 25, 10, 3, 'Shell Of Nutmeg', 60.00, 1.00, 59.00, 89.00, 0, 1, 9, 1, 1, '2023-01-28 08:27:09', '2023-01-28 08:28:37'),
(154, 13, 4, 25, 10, 1, 'Jamur Abcd Visual', 31.00, 1.00, 30.00, 89.00, 0, 0, 3, 1, 1, '2023-01-28 08:27:15', '2023-01-28 08:28:11'),
(155, 13, 4, 25, 10, 2, 'Jamur Ss Visual', 31.00, 1.00, 30.00, 89.00, 0, 0, 3, 1, 1, '2023-01-28 08:27:15', '2023-01-29 17:17:39');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_supplier` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kode_supplier` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_kode_supplier` bigint(20) NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `nama_supplier`, `kode_supplier`, `no_kode_supplier`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'Elmassalafi', 'ELM', 1, 1, 1, 1, '2023-01-15 11:01:46', '2023-01-15 11:01:46'),
(2, 'Elfath', 'FATH', 2, 1, 1, 1, '2023-01-20 16:13:44', '2023-01-20 16:13:44'),
(3, 'Enrico', 'ENRC', 3, 1, 1, 1, '2023-01-24 09:46:31', '2023-01-24 09:46:31');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ultraviolets`
--

CREATE TABLE `ultraviolets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_production` bigint(20) NOT NULL,
  `id_label` bigint(20) NOT NULL,
  `id_share_line` bigint(20) DEFAULT NULL,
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
  `sisa_hasil_berat_sh` double(10,2) DEFAULT NULL,
  `produk_awal` bigint(20) DEFAULT NULL,
  `produk_akhir` bigint(20) DEFAULT NULL,
  `metode` int(11) DEFAULT NULL,
  `status_ultraviolet` int(11) NOT NULL,
  `label_ultraviolet` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_ultraviolet_barcode` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_sample` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` int(11) NOT NULL,
  `status_sample` int(11) DEFAULT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ultraviolets`
--

INSERT INTO `ultraviolets` (`id`, `id_production`, `id_label`, `id_share_line`, `no_bagian`, `produk_bahan_baku`, `berat_bruto_ultraviolet`, `berat_keranjang_ultraviolet`, `berat_netto_ultraviolet`, `susut_ultraviolet`, `status_sorting`, `status_final`, `total_berat`, `ketentuan_karung`, `hasil_bagi_karung`, `sisa_hasil_berat`, `sisa_hasil_berat_sh`, `produk_awal`, `produk_akhir`, `metode`, `status_ultraviolet`, `label_ultraviolet`, `label_ultraviolet_barcode`, `label_sample`, `status`, `status_sample`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 1, 'Shell Of Nutmeg', 26.00, 1.00, 25.00, 1.00, 1, 1, 25.00, 15.00, 1, 10.00, 10.00, NULL, NULL, NULL, 95, 'Y.NMSHL.ELM.9999/140123/Ai.1', 'YNMSHLELM9999140123Ai1', 'YNMSHLELM9999', 1, 1, 1, 1, '2023-01-15 11:05:23', '2023-01-20 09:20:05'),
(6, 1, 1, 1, 4, 'Jamur Abcd Visual', 1.00, 0.50, 0.50, 0.50, 0, 1, 1.00, NULL, NULL, 0.50, 0.50, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-15 11:05:36', '2023-01-15 11:05:36'),
(7, 1, 1, 1, 4, 'Jamur UV Jamur Abcd Visual', 0.50, 0.00, 0.50, 0.50, 0, 0, 0.50, NULL, NULL, 0.50, 0.50, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-15 11:05:36', '2023-01-15 11:05:36'),
(8, 1, 1, 1, 5, 'Jamur Ss Visual', 1.00, 0.50, 0.50, 0.50, 0, 1, 1.00, NULL, NULL, 0.50, 0.50, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-15 11:05:40', '2023-01-15 11:05:40'),
(9, 1, 1, 1, 5, 'Jamur UV Jamur Ss Visual', 0.50, 0.00, 0.50, 0.50, 0, 0, 0.50, NULL, NULL, 0.50, 0.50, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-15 11:05:40', '2023-01-15 11:05:40'),
(10, 1, 1, 1, 6, 'Nutmeg Ss', 30.00, 1.00, 29.00, 1.00, 1, 1, 30.00, 10.04, 2, 8.92, 8.92, NULL, NULL, NULL, 0, 'Y.NMSS.ELM.9999/140123/Ai.1', 'YNMSSELM9999140123Ai1', 'YNMSSELM9999', 1, 1, 1, 1, '2023-01-15 11:06:24', '2023-01-20 10:13:17'),
(11, 1, 1, 1, 6, 'Jamur UV Nutmeg Ss', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-15 11:06:24', '2023-01-15 11:06:24'),
(12, 1, 1, 1, 7, 'Nutmeg Abcd', 30.00, 1.00, 29.00, 1.00, 1, 1, 30.00, 10.04, 2, 8.92, 8.92, NULL, NULL, NULL, 0, 'Y.NMAB.ELM.9999/140123/Ai.1', 'YNMABELM9999140123Ai1', 'YNMABELM9999', 1, 1, 1, 1, '2023-01-15 11:06:28', '2023-01-20 10:13:12'),
(13, 1, 1, 1, 7, 'Jamur UV Nutmeg Abcd', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-15 11:06:28', '2023-01-15 11:06:28'),
(14, 1, 1, 2, 2, 'Shell Of Nutmeg', 30.00, 1.00, 29.00, -1.00, 1, 1, 29.00, 15.00, 1, 14.00, 14.00, NULL, NULL, NULL, 95, 'Y.NMSHL.ELM.9999/140123/Bi.1', 'YNMSHLELM9999140123Bi1', 'YNMSHLELM9999', 1, 1, 1, 1, '2023-01-15 11:08:03', '2023-01-20 09:20:05'),
(15, 1, 1, 2, 3, 'Nutmeg Abcd', 30.00, 1.00, 29.00, 1.00, 1, 1, 30.00, 10.04, 2, 8.92, 8.92, NULL, NULL, NULL, 0, 'Y.NMAB.ELM.9999/140123/Bi.1', 'YNMABELM9999140123Bi1', 'YNMABELM9999', 1, 1, 1, 1, '2023-01-15 11:08:08', '2023-01-20 10:13:12'),
(16, 1, 1, 2, 3, 'Jamur UV Nutmeg Abcd', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-15 11:08:08', '2023-01-15 11:08:08'),
(17, 1, 1, 2, 4, 'Nutmeg Ss', 30.00, 1.00, 29.00, 1.00, 1, 1, 30.00, 10.04, 2, 8.92, 8.92, NULL, NULL, NULL, 0, 'Y.NMSS.ELM.9999/140123/Bi.1', 'YNMSSELM9999140123Bi1', 'YNMSSELM9999', 1, 1, 1, 1, '2023-01-15 11:08:11', '2023-01-20 10:13:17'),
(18, 1, 1, 2, 4, 'Jamur UV Nutmeg Ss', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-15 11:08:11', '2023-01-15 11:08:11'),
(40, 2, 1, 3, 1, 'Nutmeg Abcd', 30.00, 1.00, 29.00, 1.00, 1, 1, 30.00, 10.04, 2, 8.92, 8.92, NULL, NULL, NULL, 0, 'Y.NMAB.ELM.9999/140123/Ai.2', 'YNMABELM9999140123Ai2', 'YNMABELM9999', 0, 0, 1, 1, '2023-01-15 11:56:31', '2023-01-20 16:03:19'),
(41, 2, 1, 3, 1, 'Jamur UV Nutmeg Abcd', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-15 11:56:31', '2023-01-15 11:56:31'),
(42, 2, 1, 3, 2, 'Nutmeg Ss', 30.00, 1.00, 29.00, 1.00, 1, 1, 30.00, 10.04, 2, 8.92, 8.92, NULL, NULL, NULL, 0, 'Y.NMSS.ELM.9999/140123/Ai.2', 'YNMSSELM9999140123Ai2', 'YNMSSELM9999', 0, 0, 1, 1, '2023-01-15 11:56:34', '2023-01-20 16:03:19'),
(43, 2, 1, 3, 2, 'Jamur UV Nutmeg Ss', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-15 11:56:34', '2023-01-15 11:56:34'),
(44, 2, 1, 3, 3, 'Shell Of Nutmeg', 29.00, 1.00, 28.00, 35.00, 1, 1, 28.00, 15.00, 1, 13.00, 13.00, NULL, NULL, NULL, 95, 'Y.NMSHL.ELM.9999/140123/Ai.2', 'YNMSHLELM9999140123Ai2', 'YNMSHLELM9999', 0, 0, 1, 1, '2023-01-15 11:56:37', '2023-01-20 16:03:19'),
(47, 2, 1, 4, 1, 'Nutmeg Abcd', 30.00, 1.00, 29.00, 1.00, 1, 1, 30.00, NULL, NULL, 29.00, 29.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-16 11:05:37', '2023-01-20 10:13:12'),
(48, 2, 1, 4, 1, 'Jamur UV Nutmeg Abcd', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-16 11:05:37', '2023-01-16 11:05:37'),
(57, 3, 2, 6, 1, 'Jamur Nutmeg Bwp', 3.00, 1.00, 2.00, 1.00, 0, 1, 2.00, NULL, NULL, 2.00, 2.00, NULL, NULL, NULL, 95, 'Z.JNB.FATH.1801/200123/Ai.1', 'ZJNBFATH1801200123Ai1', 'ZJNBFATH1801', 0, 0, 1, 1, '2023-01-20 16:33:20', '2023-01-20 16:33:20'),
(58, 3, 2, 6, 1, 'Debu Shell', 4.00, 1.00, 3.00, 1.00, 0, 1, 3.00, NULL, NULL, 3.00, 3.00, NULL, NULL, NULL, 95, 'Z.DS.FATH.1801/200123/Ai.1', 'ZDSFATH1801200123Ai1', 'ZDSFATH1801', 0, 0, 1, 1, '2023-01-20 16:33:21', '2023-01-20 16:33:21'),
(59, 3, 2, 6, 1, 'Kulit Tempel', 8.00, 1.00, 7.00, 1.00, 0, 1, 7.00, NULL, NULL, 7.00, 7.00, NULL, NULL, NULL, 95, 'Z.KT.FATH.1801/200123/Ai.1', 'ZKTFATH1801200123Ai1', 'ZKTFATH1801', 0, 0, 1, 1, '2023-01-20 16:33:23', '2023-01-20 16:33:23'),
(60, 3, 2, 6, 1, 'Shell Of Nutmeg', 16.00, 1.00, 15.00, 1.00, 1, 1, 15.00, NULL, NULL, 15.00, 15.00, NULL, NULL, NULL, 95, 'Y.SON.FATH.1801/200123/Ai.1', 'YSONFATH1801200123Ai1', 'YSONFATH1801', 0, 0, 1, 1, '2023-01-20 16:33:25', '2023-01-20 16:38:37'),
(61, 3, 2, 7, 2, 'Jamur Nutmeg Bwp', 4.00, 1.00, 3.00, 1.00, 0, 1, 3.00, NULL, NULL, 3.00, 3.00, NULL, NULL, NULL, 95, 'Z.JNB.FATH.1801/200123/Bi.1', 'ZJNBFATH1801200123Bi1', 'ZJNBFATH1801', 0, 0, 1, 1, '2023-01-20 16:33:29', '2023-01-20 16:33:29'),
(62, 3, 2, 7, 2, 'Debu Shell', 9.00, 1.00, 8.00, 1.00, 0, 1, 8.00, NULL, NULL, 8.00, 8.00, NULL, NULL, NULL, 95, 'Z.DS.FATH.1801/200123/Bi.1', 'ZDSFATH1801200123Bi1', 'ZDSFATH1801', 0, 0, 1, 1, '2023-01-20 16:33:30', '2023-01-20 16:33:30'),
(63, 3, 2, 7, 2, 'Kulit Tempel', 9.00, 1.00, 8.00, 1.00, 0, 1, 8.00, NULL, NULL, 8.00, 8.00, NULL, NULL, NULL, 95, 'Z.KT.FATH.1801/200123/Bi.1', 'ZKTFATH1801200123Bi1', 'ZKTFATH1801', 0, 0, 1, 1, '2023-01-20 16:33:32', '2023-01-20 16:33:32'),
(64, 3, 2, 7, 2, 'Shell Of Nutmeg', 17.00, 1.00, 16.00, 1.00, 1, 1, 16.00, NULL, NULL, 16.00, 16.00, NULL, NULL, NULL, 95, 'Y.SON.FATH.1801/200123/Bi.1', 'YSONFATH1801200123Bi1', 'YSONFATH1801', 0, 0, 1, 1, '2023-01-20 16:33:34', '2023-01-20 16:38:37'),
(65, 3, 2, 6, 2, 'Nutmeg Broken', 16.00, 1.00, 15.00, 1.00, 1, 1, 16.00, 10.04, 1, 4.96, 4.96, NULL, NULL, NULL, 0, 'Y.NMBR.FATH.1801/200123/Ai.1', 'YNMBRFATH1801200123Ai1', 'YNMBRFATH1801', 0, 0, 1, 1, '2023-01-20 16:33:44', '2023-01-20 16:38:27'),
(66, 3, 2, 6, 2, 'Jamur Uv Nutmeg Broken', 0.50, 0.00, 0.50, 0.50, 0, 0, 1.00, NULL, NULL, 0.50, 0.50, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:33:44', '2023-01-20 16:34:09'),
(67, 3, 2, 6, 3, 'Nutmeg 80-85', 12.00, 1.00, 11.00, 1.00, 1, 1, 12.00, 10.04, 1, 0.96, 0.96, NULL, NULL, NULL, 0, 'Y.NM80.FATH.1801/200123/Ai.1', 'YNM80FATH1801200123Ai1', 'YNM80FATH1801', 0, 0, 1, 1, '2023-01-20 16:33:47', '2023-01-20 16:59:53'),
(68, 3, 2, 6, 3, 'Jamur Uv Nutmeg 80-85', 0.50, 0.00, 0.50, 0.50, 0, 0, 1.00, NULL, NULL, 0.50, 0.50, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:33:47', '2023-01-20 16:34:13'),
(69, 3, 2, 6, 4, 'Nutmeg Abcd', 70.00, 1.00, 69.00, 1.00, 1, 1, 70.00, 25.10, 2, 18.80, 18.80, NULL, NULL, NULL, 0, 'Y.NMAB.FATH.1801/200123/Ai.1', 'YNMABFATH1801200123Ai1', 'YNMABFATH1801', 0, 0, 1, 1, '2023-01-20 16:33:51', '2023-01-20 16:38:11'),
(70, 3, 2, 6, 4, 'Jamur Uv Nutmeg Abcd', 0.50, 0.00, 0.50, 0.50, 0, 0, 1.00, NULL, NULL, 0.50, 0.50, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:33:51', '2023-01-20 16:34:17'),
(71, 3, 2, 6, 5, 'Nutmeg Ss', 48.00, 1.00, 47.00, 1.00, 1, 1, 48.00, 25.10, 1, 21.90, 21.90, NULL, NULL, NULL, 0, 'Y.NMSS.FATH.1801/200123/Ai.1', 'YNMSSFATH1801200123Ai1', 'YNMSSFATH1801', 0, 0, 1, 1, '2023-01-20 16:33:55', '2023-01-20 16:38:32'),
(72, 3, 2, 6, 5, 'Jamur Uv Nutmeg Ss', 0.50, 0.00, 0.50, 0.50, 0, 0, 1.00, NULL, NULL, 0.50, 0.50, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:33:55', '2023-01-20 16:34:21'),
(73, 3, 2, 6, 6, 'Jamur Abcd Visual', 7.00, 1.00, 6.00, 1.00, 0, 1, 7.00, NULL, NULL, 6.00, 6.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:34:01', '2023-01-20 16:34:01'),
(74, 3, 2, 6, 6, 'Jamur Uv Jamur Abcd Visual', 0.50, 0.00, 0.50, 0.50, 0, 0, 1.00, NULL, NULL, 0.50, 0.50, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:34:01', '2023-01-20 16:34:25'),
(75, 3, 2, 6, 7, 'Jamur Ss Visual', 7.00, 1.00, 6.00, 1.00, 0, 1, 7.00, NULL, NULL, 6.00, 6.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:34:04', '2023-01-20 16:34:04'),
(76, 3, 2, 6, 7, 'Jamur Uv Jamur Ss Visual', 0.50, 0.00, 0.50, 0.50, 0, 0, 1.00, NULL, NULL, 0.50, 0.50, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:34:04', '2023-01-20 16:34:28'),
(77, 3, 2, 7, 3, 'Nutmeg Broken', 17.00, 1.00, 16.00, 1.00, 1, 1, 17.00, 10.04, 1, 5.96, 5.96, NULL, NULL, NULL, 0, 'Y.NMBR.FATH.1801/200123/Bi.1', 'YNMBRFATH1801200123Bi1', 'YNMBRFATH1801', 0, 0, 1, 1, '2023-01-20 16:34:33', '2023-01-20 16:38:27'),
(78, 3, 2, 7, 3, 'Jamur Uv Nutmeg Broken', 0.50, 0.00, 0.50, 0.50, 0, 0, 1.00, NULL, NULL, 0.50, 0.50, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:34:33', '2023-01-20 16:34:54'),
(79, 3, 2, 7, 4, 'Nutmeg 80-85', 20.00, 1.00, 19.00, 1.00, 1, 1, 20.00, 10.04, 1, 8.96, 8.96, NULL, NULL, NULL, 0, 'Y.NM80.FATH.1801/200123/Bi.1', 'YNM80FATH1801200123Bi1', 'YNM80FATH1801', 0, 0, 1, 1, '2023-01-20 16:34:36', '2023-01-20 16:59:53'),
(80, 3, 2, 7, 4, 'Jamur Uv Nutmeg 80-85', 0.50, 0.00, 0.50, 0.50, 0, 0, 1.00, NULL, NULL, 0.50, 0.50, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:34:36', '2023-01-20 16:34:58'),
(81, 3, 2, 7, 5, 'Nutmeg Abcd', 61.00, 1.00, 60.00, 1.00, 1, 1, 61.00, 25.10, 2, 9.80, 9.80, NULL, NULL, NULL, 0, 'Y.NMAB.FATH.1801/200123/Bi.1', 'YNMABFATH1801200123Bi1', 'YNMABFATH1801', 0, 0, 1, 1, '2023-01-20 16:34:39', '2023-01-20 16:38:11'),
(82, 3, 2, 7, 5, 'Jamur Uv Nutmeg Abcd', 0.50, 0.00, 0.50, 0.50, 0, 0, 1.00, NULL, NULL, 0.50, 0.50, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:34:39', '2023-01-20 16:35:02'),
(83, 3, 2, 7, 6, 'Nutmeg Ss', 30.00, 1.00, 29.00, 1.00, 1, 1, 30.00, 25.10, 1, 3.90, 3.90, NULL, NULL, NULL, 0, 'Y.NMSS.FATH.1801/200123/Bi.1', 'YNMSSFATH1801200123Bi1', 'YNMSSFATH1801', 0, 0, 1, 1, '2023-01-20 16:34:42', '2023-01-20 16:38:32'),
(84, 3, 2, 7, 6, 'Jamur Uv Nutmeg Ss', 0.50, 0.00, 0.50, 0.50, 0, 0, 1.00, NULL, NULL, 0.50, 0.50, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:34:42', '2023-01-20 16:35:05'),
(85, 3, 2, 7, 7, 'Jamur Abcd Visual', 12.00, 1.00, 11.00, 1.00, 0, 1, 12.00, NULL, NULL, 11.00, 11.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:34:46', '2023-01-20 16:34:46'),
(86, 3, 2, 7, 7, 'Jamur Uv Jamur Abcd Visual', 0.50, 0.00, 0.50, 0.50, 0, 0, 1.00, NULL, NULL, 0.50, 0.50, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:34:46', '2023-01-20 16:35:09'),
(87, 3, 2, 7, 8, 'Jamur Ss Visual', 12.00, 1.00, 11.00, 1.00, 0, 1, 12.00, NULL, NULL, 11.00, 11.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:34:48', '2023-01-20 16:34:48'),
(88, 3, 2, 7, 8, 'Jamur Uv Jamur Ss Visual', 0.50, 0.00, 0.50, 0.50, 0, 0, 1.00, NULL, NULL, 0.50, 0.50, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:34:48', '2023-01-20 16:35:13'),
(93, 4, 2, 8, 3, 'Debu Shell', 8.00, 1.00, 7.00, 13.00, 0, 1, 7.00, NULL, NULL, 7.00, 7.00, NULL, NULL, NULL, 95, 'Z.DS.FATH.1801/200123/Ai.2', 'ZDSFATH1801200123Ai2', 'ZDSFATH1801', 0, 0, 1, 1, '2023-01-20 16:41:44', '2023-01-20 16:41:44'),
(94, 4, 2, 8, 3, 'Kulit Tempel', 8.00, 1.00, 7.00, 13.00, 0, 1, 7.00, NULL, NULL, 7.00, 7.00, NULL, NULL, NULL, 95, 'Z.KT.FATH.1801/200123/Ai.2', 'ZKTFATH1801200123Ai2', 'ZKTFATH1801', 0, 0, 1, 1, '2023-01-20 16:41:45', '2023-01-20 16:41:45'),
(95, 4, 2, 8, 3, 'Shell Of Nutmeg', 45.00, 1.00, 44.00, 13.00, 1, 1, 44.00, NULL, NULL, 44.00, 44.00, NULL, NULL, NULL, 95, 'Y.SON.FATH.1801/200123/Ai.2', 'YSONFATH1801200123Ai2', 'YSONFATH1801', 0, 0, 1, 1, '2023-01-20 16:41:47', '2023-01-20 16:41:47'),
(96, 4, 2, 8, 4, 'Nutmeg 80-85', 27.00, 1.00, 26.00, 0.00, 1, 1, 26.00, NULL, NULL, 26.00, 26.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:41:57', '2023-01-20 16:59:53'),
(97, 4, 2, 8, 4, 'Jamur UV Nutmeg 80-85', 0.00, 0.00, 0.00, 0.00, 0, 0, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:41:57', '2023-01-20 16:41:57'),
(98, 4, 2, 8, 5, 'Nutmeg Abcd', 27.00, 1.00, 26.00, 0.00, 1, 1, 26.00, 25.10, 1, 0.90, 0.90, NULL, NULL, NULL, 0, 'Y.NMAB.FATH.1801/200123/Ai.2', 'YNMABFATH1801200123Ai2', 'YNMABFATH1801', 0, 0, 1, 1, '2023-01-20 16:42:01', '2023-01-20 16:50:52'),
(99, 4, 2, 8, 5, 'Jamur UV Nutmeg Abcd', 0.00, 0.00, 0.00, 0.00, 0, 0, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:42:01', '2023-01-20 16:42:01'),
(100, 4, 2, 8, 6, 'Nutmeg Bwp', 27.00, 1.00, 26.00, 0.00, 1, 1, 26.00, NULL, NULL, 26.00, 26.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:42:04', '2023-01-20 16:42:04'),
(101, 4, 2, 8, 6, 'Jamur UV Nutmeg Bwp', 0.00, 0.00, 0.00, 0.00, 0, 0, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:42:04', '2023-01-20 16:42:04'),
(102, 4, 2, 8, 7, 'Nutmeg Ss', 27.00, 1.00, 26.00, 0.00, 1, 1, 26.00, NULL, NULL, 26.00, 26.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:42:07', '2023-01-20 16:42:07'),
(103, 4, 2, 8, 7, 'Jamur UV Nutmeg Ss', 0.00, 0.00, 0.00, 0.00, 0, 0, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:42:07', '2023-01-20 16:42:07'),
(104, 4, 2, 8, 8, 'Jamur Abcd Visual', 12.00, 1.00, 11.00, 0.00, 0, 1, 11.00, NULL, NULL, 11.00, 11.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:42:14', '2023-01-20 16:42:14'),
(105, 4, 2, 8, 8, 'Jamur UV Jamur Abcd Visual', 0.00, 0.00, 0.00, 0.00, 0, 0, 0.00, NULL, NULL, 0.00, 0.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:42:14', '2023-01-20 16:42:14'),
(106, 4, 2, 8, 9, 'Jamur Ss Visual', 12.00, 1.00, 11.00, 0.00, 0, 1, 11.00, NULL, NULL, 11.00, 11.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:42:16', '2023-01-20 16:42:16'),
(107, 4, 2, 8, 9, 'Jamur UV Jamur Ss Visual', 0.00, 0.00, 0.00, 0.00, 0, 0, 0.00, NULL, NULL, 0.00, 0.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-20 16:42:16', '2023-01-20 16:42:16'),
(109, 5, 3, 9, 1, 'Debu Shell', 30.00, 1.00, 29.00, 21.00, 0, 1, 29.00, NULL, NULL, 29.00, 29.00, NULL, NULL, NULL, 95, 'Z.DS.FATH.7777/210123/Ai.1', 'ZDSFATH7777210123Ai1', 'ZDSFATH7777', 0, 0, 1, 1, '2023-01-21 07:59:46', '2023-01-21 08:19:38'),
(110, 5, 3, 9, 1, 'Kulit Tempel', 30.00, 1.00, 29.00, 21.00, 0, 1, 29.00, NULL, NULL, 29.00, 29.00, NULL, NULL, NULL, 95, 'Z.KT.FATH.7777/210123/Ai.1', 'ZKTFATH7777210123Ai1', 'ZKTFATH7777', 0, 0, 1, 1, '2023-01-21 07:59:48', '2023-01-21 07:59:48'),
(111, 5, 3, 9, 1, 'Shell Of Nutmeg', 45.00, 1.00, 44.00, 21.00, 1, 1, 44.00, 15.00, 2, 14.00, 14.00, NULL, NULL, NULL, 95, 'Y.NSON.FATH.7777/210123/Ai.1', 'YNSONFATH7777210123Ai1', 'YNSONFATH7777', 0, 0, 1, 1, '2023-01-21 07:59:52', '2023-01-21 08:07:49'),
(112, 5, 3, 9, 2, 'Nutmeg 80-85', 29.00, 1.00, 28.00, 1.00, 1, 1, 29.00, 10.04, 2, 7.92, 7.92, NULL, NULL, NULL, 0, 'Y.NM80.FATH.7777/210123/Ai.1', 'YNM80FATH7777210123Ai1', 'YNM80FATH7777', 0, 0, 1, 1, '2023-01-21 07:59:59', '2023-01-21 08:07:24'),
(113, 5, 3, 9, 2, 'Jamur UV Nutmeg 80-85', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 07:59:59', '2023-01-21 07:59:59'),
(114, 5, 3, 9, 3, 'Nutmeg Abcd', 29.00, 1.00, 28.00, 1.00, 1, 1, 29.00, 10.04, 2, 7.92, 7.92, NULL, NULL, NULL, 0, 'Y.NMAB.FATH.7777/210123/Ai.1', 'YNMABFATH7777210123Ai1', 'YNMABFATH7777', 0, 0, 1, 1, '2023-01-21 08:00:03', '2023-01-21 08:07:30'),
(115, 5, 3, 9, 3, 'Jamur UV Nutmeg Abcd', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 08:00:03', '2023-01-21 08:00:03'),
(116, 5, 3, 9, 4, 'Nutmeg Bwp', 29.00, 1.00, 28.00, 1.00, 1, 1, 29.00, 10.04, 2, 7.92, NULL, NULL, NULL, NULL, 0, 'Y.NMBW.FATH.7777/210123/Ai.1', 'YNMBWFATH7777210123Ai1', 'YNMBWFATH7777', 0, 0, 1, 1, '2023-01-21 08:00:07', '2023-01-21 08:07:35'),
(117, 5, 3, 9, 4, 'Jamur UV Nutmeg Bwp', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 08:00:07', '2023-01-21 08:00:07'),
(118, 5, 3, 9, 5, 'Nutmeg Ss', 29.00, 1.00, 28.00, 1.00, 1, 1, 29.00, 10.04, 2, 7.92, 7.92, NULL, NULL, NULL, 0, 'Y.NMSS.FATH.7777/210123/Ai.1', 'YNMSSFATH7777210123Ai1', 'YNMSSFATH7777', 0, 0, 1, 1, '2023-01-21 08:00:10', '2023-01-21 08:07:40'),
(119, 5, 3, 9, 5, 'Jamur UV Nutmeg Ss', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 08:00:10', '2023-01-21 08:00:10'),
(120, 5, 3, 9, 6, 'Jamur Abcd Visual', 29.00, 1.00, 28.00, 1.00, 0, 1, 29.00, NULL, NULL, 28.00, 28.00, NULL, NULL, NULL, 0, 'Z.JAV.FATH.7777/210123/Ai.1', 'ZJAVFATH7777210123Ai1', 'ZJAVFATH7777', 0, 0, 1, 1, '2023-01-21 08:00:16', '2023-01-21 08:20:36'),
(121, 5, 3, 9, 6, 'Jamur UV Jamur Abcd Visual', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, 1.00, 1.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 08:00:16', '2023-01-21 08:00:16'),
(122, 5, 3, 9, 7, 'Jamur Ss Visual', 29.00, 1.00, 28.00, 1.00, 0, 1, 29.00, NULL, NULL, 28.00, 28.00, NULL, NULL, NULL, 0, 'Z.JSV.FATH.7777/210123/Ai.1', 'ZJSVFATH7777210123Ai1', 'ZJSVFATH7777', 0, 0, 1, 1, '2023-01-21 08:00:19', '2023-01-21 08:20:31'),
(123, 5, 3, 9, 7, 'Jamur UV Jamur Ss Visual', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, 1.00, 1.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 08:00:19', '2023-01-21 08:00:19'),
(124, 5, 3, 10, 2, 'Debu Shell', 30.00, 1.00, 29.00, 21.00, 0, 1, 29.00, NULL, NULL, 29.00, 29.00, NULL, NULL, NULL, 95, 'Z.DS.FATH.7777/210123/Bi.1', 'ZDSFATH7777210123Bi1', 'ZDSFATH7777', 0, 0, 1, 1, '2023-01-21 08:05:15', '2023-01-21 08:19:38'),
(125, 5, 3, 10, 2, 'Kulit Tempel', 30.00, 1.00, 29.00, 21.00, 0, 1, 29.00, NULL, NULL, 29.00, 29.00, NULL, NULL, NULL, 95, 'Z.KT.FATH.7777/210123/Bi.1', 'ZKTFATH7777210123Bi1', 'ZKTFATH7777', 0, 0, 1, 1, '2023-01-21 08:05:17', '2023-01-21 08:05:17'),
(126, 5, 3, 10, 2, 'Shell Of Nutmeg', 45.00, 1.00, 44.00, 21.00, 1, 1, 44.00, 15.00, 2, 14.00, 14.00, NULL, NULL, NULL, 95, 'Y.NSON.FATH.7777/210123/Bi.1', 'YNSONFATH7777210123Bi1', 'YNSONFATH7777', 0, 0, 1, 1, '2023-01-21 08:05:19', '2023-01-21 08:07:49'),
(127, 5, 3, 10, 3, 'Nutmeg 80-85', 29.00, 1.00, 28.00, 1.00, 1, 1, 29.00, 10.04, 2, 7.92, 7.92, NULL, NULL, NULL, 0, 'Y.NM80.FATH.7777/210123/Bi.1', 'YNM80FATH7777210123Bi1', 'YNM80FATH7777', 0, 0, 1, 1, '2023-01-21 08:05:28', '2023-01-21 08:07:24'),
(128, 5, 3, 10, 3, 'Jamur UV Nutmeg 80-85', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 08:05:28', '2023-01-21 08:05:28'),
(129, 5, 3, 10, 4, 'Nutmeg Abcd', 29.00, 1.00, 28.00, 1.00, 1, 1, 29.00, 10.04, 2, 7.92, 7.92, NULL, NULL, NULL, 0, 'Y.NMAB.FATH.7777/210123/Bi.1', 'YNMABFATH7777210123Bi1', 'YNMABFATH7777', 0, 0, 1, 1, '2023-01-21 08:05:32', '2023-01-21 08:07:30'),
(130, 5, 3, 10, 4, 'Jamur UV Nutmeg Abcd', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 08:05:32', '2023-01-21 08:05:32'),
(131, 5, 3, 10, 5, 'Nutmeg Bwp', 29.00, 1.00, 28.00, 1.00, 1, 1, 29.00, 10.04, 2, 7.92, NULL, NULL, NULL, NULL, 0, 'Y.NMBW.FATH.7777/210123/Bi.1', 'YNMBWFATH7777210123Bi1', 'YNMBWFATH7777', 0, 0, 1, 1, '2023-01-21 08:05:35', '2023-01-21 08:07:35'),
(132, 5, 3, 10, 5, 'Jamur UV Nutmeg Bwp', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 08:05:35', '2023-01-21 08:05:35'),
(133, 5, 3, 10, 6, 'Nutmeg Ss', 29.00, 1.00, 28.00, 1.00, 1, 1, 29.00, 10.04, 2, 7.92, 7.92, NULL, NULL, NULL, 0, 'Y.NMSS.FATH.7777/210123/Bi.1', 'YNMSSFATH7777210123Bi1', 'YNMSSFATH7777', 0, 0, 1, 1, '2023-01-21 08:05:38', '2023-01-21 08:07:40'),
(134, 5, 3, 10, 6, 'Jamur UV Nutmeg Ss', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 08:05:38', '2023-01-21 08:05:38'),
(141, 0, 3, NULL, 1, 'Nutmeg Bwp', 0.00, 0.00, 0.00, 0.00, 1, 1, 15.84, 10.04, 1, 5.80, 5.80, NULL, NULL, NULL, 93, 'Y.NMBW.FATH.7777/210123/GB', 'YNMBWFATH7777210123GB', 'YNMBWFATH7777', 0, 0, 1, 1, '2023-01-21 08:07:35', '2023-01-21 08:07:35'),
(144, 6, 3, 11, 3, 'Debu Shell', 24.00, 1.00, 23.00, 97.00, 0, 1, 23.00, NULL, NULL, 23.00, 23.00, NULL, NULL, NULL, 95, 'Z.DS.FATH.7777/210123/Ai.2', 'ZDSFATH7777210123Ai2', 'ZDSFATH7777', 0, 0, 1, 1, '2023-01-21 08:11:49', '2023-01-21 08:19:38'),
(145, 6, 3, 11, 3, 'Kulit Tempel', 24.00, 1.00, 23.00, 97.00, 0, 1, 23.00, NULL, NULL, 23.00, 23.00, NULL, NULL, NULL, 95, 'Z.KT.FATH.7777/210123/Ai.2', 'ZKTFATH7777210123Ai2', 'ZKTFATH7777', 0, 0, 1, 1, '2023-01-21 08:11:51', '2023-01-21 08:11:51'),
(146, 6, 3, 11, 3, 'Shell Of Nutmeg', 17.00, 1.00, 16.00, 97.00, 1, 1, 16.00, 15.00, 1, 1.00, 1.00, NULL, NULL, NULL, 95, 'Y.NSON.FATH.7777/210123/Ai.2', 'YNSONFATH7777210123Ai2', 'YNSONFATH7777', 0, 0, 1, 1, '2023-01-21 08:11:53', '2023-01-21 08:12:26'),
(147, 6, 3, 11, 4, 'Nutmeg 80-85', 23.00, 1.00, 22.00, 1.00, 1, 1, 23.00, 10.04, 2, 1.92, 1.92, NULL, NULL, NULL, 0, 'Y.NM80.FATH.7777/210123/Ai.2', 'YNM80FATH7777210123Ai2', 'YNM80FATH7777', 0, 0, 1, 1, '2023-01-21 08:11:57', '2023-01-21 08:13:06'),
(148, 6, 3, 11, 4, 'Jamur UV Nutmeg 80-85', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 08:11:57', '2023-01-21 08:11:57'),
(149, 6, 3, 11, 5, 'Nutmeg Abcd', 23.00, 1.00, 22.00, 1.00, 1, 1, 23.00, 10.04, 2, 1.92, 1.92, NULL, NULL, NULL, 0, 'Y.NMAB.FATH.7777/210123/Ai.2', 'YNMABFATH7777210123Ai2', 'YNMABFATH7777', 0, 0, 1, 1, '2023-01-21 08:12:00', '2023-01-21 08:13:06'),
(150, 6, 3, 11, 5, 'Jamur UV Nutmeg Abcd', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 08:12:00', '2023-01-21 08:12:00'),
(151, 6, 3, 11, 6, 'Nutmeg Bwp', 23.00, 1.00, 22.00, 1.00, 1, 1, 23.00, 10.04, 2, 1.92, 1.92, NULL, NULL, NULL, 0, 'Y.NMBW.FATH.7777/210123/Ai.2', 'YNMBWFATH7777210123Ai2', 'YNMBWFATH7777', 0, 0, 1, 1, '2023-01-21 08:12:02', '2023-01-21 08:13:06'),
(152, 6, 3, 11, 6, 'Jamur UV Nutmeg Bwp', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 08:12:02', '2023-01-21 08:12:02'),
(153, 6, 3, 11, 7, 'Nutmeg Ss', 23.00, 1.00, 22.00, 1.00, 1, 1, 23.00, 10.04, 2, 1.92, 1.92, NULL, NULL, NULL, 0, 'Y.NMSS.FATH.7777/210123/Ai.2', 'YNMSSFATH7777210123Ai2', 'YNMSSFATH7777', 0, 0, 1, 1, '2023-01-21 08:12:06', '2023-01-21 08:13:06'),
(154, 6, 3, 11, 7, 'Jamur UV Nutmeg Ss', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 08:12:06', '2023-01-21 08:12:06'),
(161, 5, 3, 10, 7, 'Jamur Abcd Visual', 29.00, 1.00, 28.00, 1.00, 0, 1, 29.00, NULL, NULL, 28.00, 28.00, NULL, NULL, NULL, 0, 'Z.JAV.FATH.7777/210123/Bi.1', 'ZJAVFATH7777210123Bi1', 'ZJAVFATH7777', 0, 0, 1, 1, '2023-01-21 08:20:00', '2023-01-21 08:20:36'),
(162, 5, 3, 10, 7, 'Jamur UV Jamur Abcd Visual', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, 1.00, 1.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 08:20:00', '2023-01-21 08:20:00'),
(163, 5, 3, 10, 8, 'Jamur Ss Visual', 29.00, 1.00, 28.00, 1.00, 0, 1, 29.00, NULL, NULL, 28.00, 28.00, NULL, NULL, NULL, 0, 'Z.JSV.FATH.7777/210123/Bi.1', 'ZJSVFATH7777210123Bi1', 'ZJSVFATH7777', 0, 0, 1, 1, '2023-01-21 08:20:03', '2023-01-21 08:20:27'),
(164, 5, 3, 10, 8, 'Jamur UV Jamur Ss Visual', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, 1.00, 1.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 08:20:03', '2023-01-21 08:20:03'),
(166, 6, 3, 11, 8, 'Jamur Abcd Visual', 23.00, 1.00, 22.00, 1.00, 0, 1, 23.00, NULL, NULL, 22.00, 22.00, NULL, NULL, NULL, 0, 'Z.JAV.FATH.7777/210123/Ai.2', 'ZJAVFATH7777210123Ai2', 'ZJAVFATH7777', 0, 0, 1, 1, '2023-01-21 08:20:51', '2023-01-21 08:21:16'),
(167, 6, 3, 11, 8, 'Jamur UV Jamur Abcd Visual', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, 1.00, 1.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 08:20:51', '2023-01-21 08:20:51'),
(168, 6, 3, 11, 9, 'Jamur Ss Visual', 23.00, 1.00, 22.00, 1.00, 0, 1, 23.00, NULL, NULL, 22.00, 22.00, NULL, NULL, NULL, 0, 'Z.JSV.FATH.7777/210123/Ai.2', 'ZJSVFATH7777210123Ai2', 'ZJSVFATH7777', 0, 0, 1, 1, '2023-01-21 08:20:54', '2023-01-21 08:20:56'),
(169, 6, 3, 11, 9, 'Jamur UV Jamur Ss Visual', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, 1.00, 1.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 08:20:54', '2023-01-21 08:20:54'),
(171, 7, 3, 12, 1, 'Nutmeg 80-85', 29.00, 1.00, 28.00, 1.00, 1, 1, 29.00, 10.04, 2, 7.92, 7.92, NULL, NULL, NULL, 0, 'Y.NM80.FATH.7777/210123/Ai.3', 'YNM80FATH7777210123Ai3', 'YNM80FATH7777', 0, 0, 1, 1, '2023-01-21 10:17:17', '2023-01-21 10:17:27'),
(172, 7, 3, 12, 1, 'Jamur UV Nutmeg 80-85', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 10:17:17', '2023-01-21 10:17:17'),
(173, 8, 4, 13, 1, 'Nutmeg Abcd', 30.00, 1.00, 29.00, 1.00, 1, 1, 30.00, 10.04, 2, 8.92, NULL, NULL, NULL, NULL, 0, 'Y.NMAB.FATH.9999/210123/Ai.1', 'YNMABFATH9999210123Ai1', 'YNMABFATH9999', 0, 0, 1, 1, '2023-01-21 10:26:32', '2023-01-21 13:35:54'),
(174, 8, 4, 13, 1, 'Jamur UV Nutmeg Abcd', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 10:26:32', '2023-01-21 10:26:32'),
(175, 8, 4, 13, 2, 'Nutmeg Ss', 30.00, 1.00, 29.00, 1.00, 1, 1, 30.00, 10.04, 2, 8.92, NULL, NULL, NULL, NULL, 0, 'Y.NMSS.FATH.9999/210123/Ai.1', 'YNMSSFATH9999210123Ai1', 'YNMSSFATH9999', 0, 0, 1, 1, '2023-01-21 10:26:34', '2023-01-28 08:30:28'),
(176, 8, 4, 13, 2, 'Jamur UV Nutmeg Ss', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 10:26:34', '2023-01-21 10:26:34'),
(177, 8, 4, 14, 1, 'Nutmeg Abcd', 30.00, 1.00, 29.00, 1.00, 1, 1, 30.00, 10.04, 2, 8.92, NULL, NULL, NULL, NULL, 0, 'Y.NMAB.FATH.9999/210123/Bi.1', 'YNMABFATH9999210123Bi1', 'YNMABFATH9999', 0, 0, 1, 1, '2023-01-21 10:27:39', '2023-01-21 13:35:54'),
(178, 8, 4, 14, 1, 'Jamur UV Nutmeg Abcd', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 10:27:39', '2023-01-21 10:27:39'),
(179, 8, 4, 14, 2, 'Nutmeg Ss', 30.00, 1.00, 29.00, 1.00, 1, 1, 30.00, 10.04, 2, 8.92, NULL, NULL, NULL, NULL, 0, 'Y.NMSS.FATH.9999/210123/Bi.1', 'YNMSSFATH9999210123Bi1', 'YNMSSFATH9999', 0, 0, 1, 1, '2023-01-21 10:27:42', '2023-01-28 08:30:28'),
(180, 8, 4, 14, 2, 'Jamur UV Nutmeg Ss', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 10:27:42', '2023-01-21 10:27:42'),
(182, 9, 4, 15, 1, 'Nutmeg Abcd', 27.00, 1.00, 26.00, 1.00, 1, 1, 27.00, 10.04, 2, 5.92, NULL, NULL, NULL, NULL, 0, 'Y.NMAB.FATH.9999/210123/Ai.2', 'YNMABFATH9999210123Ai2', 'YNMABFATH9999', 0, 0, 1, 1, '2023-01-21 10:33:20', '2023-01-21 13:35:54'),
(183, 9, 4, 15, 1, 'Jamur UV Nutmeg Abcd', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 10:33:20', '2023-01-21 10:33:20'),
(184, 9, 4, 15, 2, 'Nutmeg Ss', 27.00, 1.00, 26.00, 1.00, 1, 1, 27.00, 10.04, 2, 5.92, NULL, NULL, NULL, NULL, 0, 'Y.NMSS.FATH.9999/210123/Ai.2', 'YNMSSFATH9999210123Ai2', 'YNMSSFATH9999', 0, 0, 1, 1, '2023-01-21 10:33:23', '2023-01-28 08:30:28'),
(185, 9, 4, 15, 2, 'Jamur UV Nutmeg Ss', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 10:33:23', '2023-01-21 10:33:23'),
(224, 0, 4, NULL, 1, 'Nutmeg Abcd', 0.00, 0.00, 0.00, 0.00, 1, 1, 23.76, 10.04, 2, 3.68, NULL, NULL, NULL, NULL, 93, 'Y.NMAB.FATH.9999/210123/GB', 'YNMABFATH9999210123GB', 'YNMABFATH9999', 1, 1, 1, 1, '2023-01-21 13:35:54', '2023-01-28 08:36:46'),
(225, 10, 4, 16, 1, 'Nutmeg Abcd', 29.00, 1.00, 28.00, 1.00, 1, 1, 29.00, 10.04, 2, 7.92, NULL, NULL, NULL, NULL, 0, 'Y.NMAB.FATH.9999/210123/Ai.3', 'YNMABFATH9999210123Ai3', 'YNMABFATH9999', 0, 0, 1, 1, '2023-01-21 13:36:03', '2023-01-21 13:37:00'),
(226, 10, 4, 16, 1, 'Jamur UV Nutmeg Abcd', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 13:36:03', '2023-01-21 13:36:03'),
(227, 10, 4, 16, 2, 'Nutmeg Ss', 29.00, 1.00, 28.00, 1.00, 1, 1, 29.00, 10.04, 2, 7.92, NULL, NULL, NULL, NULL, 0, 'Y.NMSS.FATH.9999/210123/Ai.3', 'YNMSSFATH9999210123Ai3', 'YNMSSFATH9999', 0, 0, 1, 1, '2023-01-21 13:36:05', '2023-01-28 08:30:28'),
(228, 10, 4, 16, 2, 'Jamur UV Nutmeg Ss', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 13:36:05', '2023-01-21 13:36:05'),
(229, 10, 4, 17, 1, 'Nutmeg Abcd', 30.00, 1.00, 29.00, 1.00, 1, 1, 30.00, 10.04, 2, 8.92, NULL, NULL, NULL, NULL, 0, 'Y.NMAB.FATH.9999/210123/Bi.3', 'YNMABFATH9999210123Bi3', 'YNMABFATH9999', 0, 0, 1, 1, '2023-01-21 13:36:21', '2023-01-21 13:37:00'),
(230, 10, 4, 17, 1, 'Jamur UV Nutmeg Abcd', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 13:36:21', '2023-01-21 13:36:21'),
(231, 10, 4, 17, 2, 'Nutmeg Ss', 30.00, 1.00, 29.00, 1.00, 1, 1, 30.00, 10.04, 2, 8.92, NULL, NULL, NULL, NULL, 0, 'Y.NMSS.FATH.9999/210123/Bi.3', 'YNMSSFATH9999210123Bi3', 'YNMSSFATH9999', 0, 0, 1, 1, '2023-01-21 13:36:23', '2023-01-28 08:30:28'),
(232, 10, 4, 17, 2, 'Jamur UV Nutmeg Ss', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 13:36:23', '2023-01-21 13:36:23'),
(233, 10, 4, 18, 1, 'Nutmeg Abcd', 30.00, 1.00, 29.00, 1.00, 1, 1, 30.00, 10.04, 2, 8.92, NULL, NULL, NULL, NULL, 0, 'Y.NMAB.FATH.9999/210123/Ci.3', 'YNMABFATH9999210123Ci3', 'YNMABFATH9999', 0, 0, 1, 1, '2023-01-21 13:36:36', '2023-01-21 13:37:00'),
(234, 10, 4, 18, 1, 'Jamur UV Nutmeg Abcd', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 13:36:36', '2023-01-21 13:36:36'),
(235, 10, 4, 18, 2, 'Nutmeg Ss', 30.00, 1.00, 29.00, 1.00, 1, 1, 30.00, 10.04, 2, 8.92, NULL, NULL, NULL, NULL, 0, 'Y.NMSS.FATH.9999/210123/Ci.3', 'YNMSSFATH9999210123Ci3', 'YNMSSFATH9999', 0, 0, 1, 1, '2023-01-21 13:36:39', '2023-01-28 08:30:28'),
(236, 10, 4, 18, 2, 'Jamur UV Nutmeg Ss', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-21 13:36:39', '2023-01-21 13:36:39'),
(237, 0, 4, NULL, 2, 'Nutmeg Abcd', 0.00, 0.00, 0.00, 0.00, 1, 1, 25.76, 10.04, 2, 5.68, NULL, NULL, NULL, NULL, 93, 'Y.NMAB.FATH.9999/210123/GB', 'YNMABFATH9999210123GB', 'YNMABFATH9999', 1, 1, 1, 1, '2023-01-21 13:37:00', '2023-01-28 08:36:46'),
(244, 11, 4, 19, 1, 'Nutmeg Abcd', 31.00, 1.00, 30.00, 1.00, 1, 1, 31.00, 10.04, 2, 9.92, NULL, NULL, NULL, NULL, 0, 'Y.NMAB.FATH.9999/230123/Ai.2', 'YNMABFATH9999230123Ai2', 'YNMABFATH9999', 0, 0, 1, 1, '2023-01-23 11:02:01', '2023-01-23 11:03:33'),
(245, 11, 4, 19, 1, 'Jamur UV Nutmeg Abcd', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-23 11:02:01', '2023-01-23 11:02:01'),
(246, 11, 4, 19, 2, 'Nutmeg Ss', 31.00, 1.00, 30.00, 1.00, 1, 1, 31.00, 10.04, 2, 9.92, NULL, NULL, NULL, NULL, 0, 'Y.NMSS.FATH.9999/230123/Ai.2', 'YNMSSFATH9999230123Ai2', 'YNMSSFATH9999', 0, 0, 1, 1, '2023-01-23 11:02:04', '2023-01-28 08:30:28'),
(247, 11, 4, 19, 2, 'Jamur UV Nutmeg Ss', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-23 11:02:04', '2023-01-23 11:02:04'),
(248, 11, 4, 20, 1, 'Nutmeg Abcd', 31.00, 1.00, 30.00, 1.00, 1, 1, 31.00, 10.04, 2, 9.92, NULL, NULL, NULL, NULL, 0, 'Y.NMAB.FATH.9999/230123/Bi.2', 'YNMABFATH9999230123Bi2', 'YNMABFATH9999', 0, 0, 1, 1, '2023-01-23 11:03:04', '2023-01-23 11:03:33'),
(249, 11, 4, 20, 1, 'Jamur UV Nutmeg Abcd', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-23 11:03:04', '2023-01-23 11:03:04'),
(250, 11, 4, 20, 2, 'Nutmeg Ss', 31.00, 1.00, 30.00, 1.00, 1, 1, 31.00, 10.04, 2, 9.92, NULL, NULL, NULL, NULL, 0, 'Y.NMSS.FATH.9999/230123/Bi.2', 'YNMSSFATH9999230123Bi2', 'YNMSSFATH9999', 0, 0, 1, 1, '2023-01-23 11:03:06', '2023-01-28 08:30:28'),
(251, 11, 4, 20, 2, 'Jamur UV Nutmeg Ss', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-23 11:03:06', '2023-01-23 11:03:06'),
(252, 0, 4, 20, 3, 'Nutmeg Abcd', 0.00, 0.00, 0.00, 0.00, 1, 1, 19.84, 10.04, 1, 9.80, NULL, NULL, NULL, NULL, 93, 'Y.NMAB.FATH.9999/230123/GB', 'YNMABFATH9999230123GB', 'YNMABFATH9999', 1, 1, 1, 1, '2023-01-23 11:03:33', '2023-01-28 08:37:22'),
(253, 12, 5, 21, 1, 'Shell Of Nutmeg', 54.00, 0.50, 53.50, 5.50, 1, 1, 53.50, 15.00, 3, 8.50, NULL, NULL, NULL, NULL, 95, 'Y.NSON.ENRC.1515/240123/Ai.1', 'YNSONENRC1515240123Ai1', 'YNSONENRC1515', 0, 0, 1, 1, '2023-01-24 09:54:18', '2023-01-24 11:57:45'),
(254, 12, 5, 21, 1, 'Debu Shell', 6.00, 0.50, 5.50, 5.50, 0, 1, 5.50, NULL, NULL, 5.50, NULL, NULL, NULL, NULL, 95, 'Z.DS.ENRC.1515/240123/Ai.1', 'ZDSENRC1515240123Ai1', 'ZDSENRC1515', 0, 0, 1, 1, '2023-01-24 09:54:21', '2023-01-24 14:52:50'),
(255, 12, 5, 21, 1, 'Jamur Nutmeg Bwp', 9.00, 0.50, 8.50, 2.50, 0, 1, 8.50, NULL, NULL, 8.50, 8.50, NULL, NULL, NULL, 95, 'Z.JNB.ENRC.1515/240123/Ai.1', 'ZJNBENRC1515240123Ai1', 'ZJNBENRC1515', 0, 0, 1, 1, '2023-01-24 09:55:21', '2023-01-24 11:31:06'),
(256, 12, 5, 21, 2, 'Nutmeg Broken', 10.00, 0.50, 9.50, 1.00, 1, 1, 10.50, 9.50, 1, 9.50, NULL, NULL, NULL, NULL, 0, 'Y.NMBR.ENRC.1515/240123/Ai.1', 'YNMBRENRC1515240123Ai1', 'YNMBRENRC1515', 0, 0, 1, 1, '2023-01-24 09:56:03', '2023-01-24 14:52:27'),
(257, 12, 5, 21, 2, 'Jamur Uv Nutmeg Broken', 0.50, 0.00, 0.50, 0.50, 0, 0, 1.00, NULL, NULL, 0.50, 0.50, NULL, NULL, NULL, 0, 'Z.JUNB.ENRC.1515/240123/Ai.1', 'ZJUNBENRC1515240123Ai1', 'ZJUNBENRC1515', 0, 0, 1, 1, '2023-01-24 09:56:03', '2023-01-24 11:32:01'),
(258, 12, 5, 21, 3, 'Nutmeg 80-85', 2.00, 0.50, 1.50, 1.00, 1, 1, 2.50, 1.50, 1, 1.50, 1.50, NULL, NULL, NULL, 0, 'Y.N80.ENRC.1515/240123/Ai.1', 'YN80ENRC1515240123Ai1', 'YN80ENRC1515', 0, 0, 1, 1, '2023-01-24 09:56:29', '2023-01-24 11:42:34'),
(259, 12, 5, 21, 3, 'Jamur Uv Nutmeg 80-85', 0.50, 0.00, 0.50, 0.50, 0, 0, 1.00, NULL, NULL, 0.50, 0.50, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-24 09:56:29', '2023-01-24 09:57:26'),
(260, 12, 5, 21, 4, 'Nutmeg Abcd', 19.00, 0.50, 18.50, 2.00, 1, 1, 20.50, NULL, NULL, 18.50, 18.50, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-24 09:56:35', '2023-01-24 09:56:35'),
(261, 12, 5, 21, 4, 'Jamur Uv Nutmeg Abcd', 1.00, 0.00, 1.00, 1.00, 0, 0, 2.00, NULL, NULL, 1.00, 1.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-24 09:56:35', '2023-01-24 09:57:32'),
(262, 12, 5, 21, 5, 'Nutmeg Ss', 38.00, 0.50, 37.50, 2.00, 1, 1, 39.50, 25.10, 1, 12.40, 12.40, NULL, NULL, NULL, 0, 'Y.NMSS.ENRC.1515/240123/Ai.1', 'YNMSSENRC1515240123Ai1', 'YNMSSENRC1515', 0, 0, 1, 1, '2023-01-24 09:56:41', '2023-01-24 14:52:32'),
(263, 12, 5, 21, 5, 'Jamur Uv Nutmeg Ss', 1.00, 0.00, 1.00, 1.00, 0, 0, 2.00, NULL, NULL, 1.00, 1.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-24 09:56:41', '2023-01-24 09:57:35'),
(268, 12, 5, 21, 1, 'Kulit Tempel', 11.00, 0.50, 10.50, 5.50, 0, 1, 10.50, NULL, NULL, 10.50, NULL, NULL, NULL, NULL, 95, 'Z.KT.ENRC.1515/240123/Ai.1', 'ZKTENRC1515240123Ai1', 'ZKTENRC1515', 0, 0, 1, 1, '2023-01-24 09:57:10', '2023-01-24 14:52:59'),
(271, 12, 5, 22, 2, 'Nutmeg 80-85', 3.00, 1.00, 2.00, 1.00, 1, 1, 3.00, 2.00, 1, 2.00, 2.00, NULL, NULL, NULL, 0, 'Y.N80.ENRC.1515/240123/Bi.1', 'YN80ENRC1515240123Bi1', 'YN80ENRC1515', 0, 0, 1, 1, '2023-01-24 10:00:49', '2023-01-24 11:42:34'),
(272, 12, 5, 22, 2, 'Jamur Uv Nutmeg 80-85', 0.50, 0.00, 0.50, 0.50, 0, 0, 1.00, NULL, NULL, 0.50, 0.50, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-24 10:00:49', '2023-01-24 10:02:07'),
(273, 12, 5, 22, 3, 'Nutmeg Abcd', 30.00, 1.00, 29.00, 5.00, 1, 1, 34.00, 25.10, 1, 3.90, 3.90, NULL, NULL, NULL, 0, 'Y.NMAB.ENRC.1515/240123/Bi.1', 'YNMABENRC1515240123Bi1', 'YNMABENRC1515', 0, 0, 1, 1, '2023-01-24 10:00:54', '2023-01-24 10:14:55'),
(274, 12, 5, 22, 3, 'Jamur Uv Nutmeg Abcd', 4.00, 0.00, 4.00, 1.00, 0, 0, 5.00, NULL, NULL, 4.00, 4.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-24 10:00:54', '2023-01-24 10:02:10'),
(275, 12, 5, 22, 4, 'Nutmeg Ss', 40.00, 1.00, 39.00, 20.00, 1, 1, 59.00, 25.10, 1, 13.90, 13.90, NULL, NULL, NULL, 0, 'Y.NMSS.ENRC.1515/240123/Bi.1', 'YNMSSENRC1515240123Bi1', 'YNMSSENRC1515', 0, 0, 1, 1, '2023-01-24 10:01:11', '2023-01-24 14:52:32'),
(276, 12, 5, 22, 4, 'Jamur Uv Nutmeg Ss', 11.00, 0.00, 11.00, 9.00, 0, 0, 20.00, NULL, NULL, 11.00, 11.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-24 10:01:11', '2023-01-24 10:02:17'),
(278, 12, 5, 22, 2, 'Kulit Tempel', 2.00, 1.00, 1.00, 2.00, 0, 1, 1.00, NULL, NULL, 1.00, NULL, NULL, NULL, NULL, 95, 'Z.KT.ENRC.1515/240123/Bi.1', 'ZKTENRC1515240123Bi1', 'ZKTENRC1515', 0, 0, 1, 1, '2023-01-24 10:01:19', '2023-01-24 14:52:59'),
(279, 12, 5, 22, 2, 'Debu Shell', 2.00, 1.00, 1.00, 2.00, 0, 1, 1.00, NULL, NULL, 1.00, NULL, NULL, NULL, NULL, 95, 'Z.DS.ENRC.1515/240123/Bi.1', 'ZDSENRC1515240123Bi1', 'ZDSENRC1515', 0, 0, 1, 1, '2023-01-24 10:01:20', '2023-01-24 14:52:50'),
(280, 12, 5, 22, 2, 'Jamur Nutmeg Bwp', 6.00, 1.00, 5.00, 3.00, 0, 1, 5.00, NULL, NULL, 5.00, 5.00, NULL, NULL, NULL, 95, 'Z.JNB.ENRC.1515/240123/Bi.1', 'ZJNBENRC1515240123Bi1', 'ZJNBENRC1515', 0, 0, 1, 1, '2023-01-24 10:01:25', '2023-01-24 11:31:06'),
(285, 12, 5, 23, 3, 'Shell Of Nutmeg', 40.00, 1.00, 39.00, 0.00, 1, 1, 39.00, 15.00, 2, 9.00, NULL, NULL, NULL, NULL, 95, 'Y.NSON.ENRC.1515/240123/Ci.1', 'YNSONENRC1515240123Ci1', 'YNSONENRC1515', 0, 0, 1, 1, '2023-01-24 10:11:18', '2023-01-24 11:57:45'),
(286, 12, 5, 23, 3, 'Jamur Nutmeg Bwp', 3.00, 1.00, 2.00, 3.00, 0, 1, 2.00, NULL, NULL, 2.00, 2.00, NULL, NULL, NULL, 95, 'Z.JNB.ENRC.1515/240123/Ci.1', 'ZJNBENRC1515240123Ci1', 'ZJNBENRC1515', 0, 0, 1, 1, '2023-01-24 10:11:21', '2023-01-24 11:31:06'),
(287, 12, 5, 23, 3, 'Kulit Tempel', 6.00, 1.00, 5.00, 0.00, 0, 1, 5.00, NULL, NULL, 5.00, NULL, NULL, NULL, NULL, 95, 'Z.KT.ENRC.1515/240123/Ci.1', 'ZKTENRC1515240123Ci1', 'ZKTENRC1515', 0, 0, 1, 1, '2023-01-24 10:11:23', '2023-01-24 14:52:59'),
(288, 12, 5, 23, 3, 'Debu Shell', 12.00, 1.00, 11.00, 1.00, 0, 1, 11.00, NULL, NULL, 11.00, NULL, NULL, NULL, NULL, 95, 'Z.DS.ENRC.1515/240123/Ci.1', 'ZDSENRC1515240123Ci1', 'ZDSENRC1515', 0, 0, 1, 1, '2023-01-24 10:11:52', '2023-01-24 14:52:50'),
(289, 12, 5, 23, 4, 'Nutmeg Broken', 25.00, 1.00, 24.00, 3.00, 1, 1, 27.00, NULL, NULL, 24.00, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-24 10:12:39', '2023-01-24 14:52:27'),
(290, 12, 5, 23, 4, 'Jamur Uv Nutmeg Broken', 2.00, 0.00, 2.00, 1.00, 0, 0, 3.00, NULL, NULL, 2.00, 2.00, NULL, NULL, NULL, 0, 'Z.JUNB.ENRC.1515/240123/Ci.1', 'ZJUNBENRC1515240123Ci1', 'ZJUNBENRC1515', 0, 0, 1, 1, '2023-01-24 10:12:39', '2023-01-24 11:32:01'),
(291, 12, 5, 23, 5, 'Nutmeg 80-85', 3.00, 1.00, 2.00, 2.00, 1, 1, 4.00, 2.00, 1, 2.00, 2.00, NULL, NULL, NULL, 0, 'Y.N80.ENRC.1515/240123/Ci.1', 'YN80ENRC1515240123Ci1', 'YN80ENRC1515', 0, 0, 1, 1, '2023-01-24 10:12:44', '2023-01-24 11:42:34'),
(292, 12, 5, 23, 5, 'Jamur Uv Nutmeg 80-85', 1.00, 0.00, 1.00, 1.00, 0, 0, 2.00, NULL, NULL, 1.00, 1.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-24 10:12:44', '2023-01-24 10:13:17'),
(293, 12, 5, 23, 6, 'Nutmeg Abcd', 28.00, 1.00, 27.00, 5.00, 1, 1, 32.00, 25.10, 1, 1.90, 1.90, NULL, NULL, NULL, 0, 'Y.NMAB.ENRC.1515/240123/Ci.1', 'YNMABENRC1515240123Ci1', 'YNMABENRC1515', 0, 0, 1, 1, '2023-01-24 10:12:51', '2023-01-24 10:15:33'),
(294, 12, 5, 23, 6, 'Jamur Uv Nutmeg Abcd', 4.00, 0.00, 4.00, 1.00, 0, 0, 5.00, NULL, NULL, 4.00, 4.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-24 10:12:51', '2023-01-24 10:13:20'),
(295, 12, 5, 23, 7, 'Nutmeg Ss', 31.00, 1.00, 30.00, 6.00, 1, 1, 36.00, 25.10, 1, 4.90, 4.90, NULL, NULL, NULL, 0, 'Y.NMSS.ENRC.1515/240123/Ci.1', 'YNMSSENRC1515240123Ci1', 'YNMSSENRC1515', 0, 0, 1, 1, '2023-01-24 10:12:59', '2023-01-24 14:52:32'),
(296, 12, 5, 23, 7, 'Jamur Uv Nutmeg Ss', 4.00, 0.00, 4.00, 2.00, 0, 0, 6.00, NULL, NULL, 4.00, 4.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-24 10:12:59', '2023-01-24 10:13:24'),
(310, 12, 5, 21, 7, 'Jamur Ss Visual', 9.00, 1.00, 8.00, 1.50, 0, 1, 9.50, NULL, NULL, 8.00, NULL, NULL, NULL, NULL, 0, 'Z.JSV.MLD.UV.ENRC.1515/240123/Ai.1', 'ZJSVMLDUVENRC1515240123', 'ZJSVMLDUV', 0, 0, 1, 1, '2023-01-24 11:27:30', '2023-01-24 11:36:06'),
(311, 12, 5, 21, 7, 'Jamur Uv Jamur Ss Visual', 1.00, 0.00, 1.00, 0.50, 0, 0, 1.50, NULL, NULL, 1.00, NULL, NULL, NULL, NULL, 0, 'Z.JUJSV.ENRC.1515/240123/Ai.1', 'ZJUJSVENRC1515240123Ai1', 'ZJUJSVENRC1515', 0, 0, 1, 1, '2023-01-24 11:27:30', '2023-01-24 11:39:13'),
(316, 12, 5, 22, 6, 'Jamur Ss Visual', 3.00, 1.00, 2.00, 1.00, 0, 1, 3.00, NULL, NULL, 2.00, NULL, NULL, NULL, NULL, 0, 'Z.JSV.MLD.ENRC.1515/240123/Bi.1', 'ZJSVMLDENRC1515240123Bi', 'ZJSVMLDENRC', 0, 0, 1, 1, '2023-01-24 11:27:51', '2023-01-24 11:36:06'),
(317, 12, 5, 22, 6, 'Jamur Uv Jamur Ss Visual', 1.00, 0.00, 1.00, 0.00, 0, 0, 1.00, NULL, NULL, 1.00, NULL, NULL, NULL, NULL, 0, 'Z.JUJSV.ENRC.1515/240123/Bi.1', 'ZJUJSVENRC1515240123Bi1', 'ZJUJSVENRC1515', 0, 0, 1, 1, '2023-01-24 11:27:51', '2023-01-24 11:39:13'),
(328, 12, 5, 22, 7, 'Nutmeg Broken', 27.00, 1.00, 26.00, 1.00, 1, 1, 27.00, 25.10, 1, 0.90, NULL, NULL, NULL, NULL, 0, 'Y.NMBR.ENRC.1515/240123/Bi.1', 'YNMBRENRC1515240123Bi1', 'YNMBRENRC1515', 0, 0, 1, 1, '2023-01-24 11:34:02', '2023-01-24 14:52:27'),
(329, 12, 5, 22, 7, 'Jamur UV Nutmeg Broken', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-24 11:34:02', '2023-01-24 11:34:02'),
(330, 0, 5, NULL, 1, 'Jamur Ss Visual', 0.00, 0.00, 0.00, 0.00, 0, 1, 10.00, NULL, NULL, 10.00, 10.00, NULL, NULL, NULL, 93, 'Z.JSV.MLD.UV/240123/GB', 'ZJSVMLDUV240123GB', 'ZJSVMLDUV', 0, 0, 1, 1, '2023-01-24 11:36:06', '2023-01-24 11:36:06'),
(331, 12, 5, 23, 9, 'Jamur Ss Visual', 10.00, 1.00, 9.00, 1.00, 0, 1, 10.00, NULL, NULL, 9.00, NULL, NULL, NULL, NULL, 0, 'Z.JSV.ENRC.1515/240123/Ci.1', 'ZJSVENRC1515240123Ci1', 'ZJSVENRC1515', 0, 0, 1, 1, '2023-01-24 11:36:15', '2023-01-24 11:36:54'),
(332, 12, 5, 23, 9, 'Jamur Uv Jamur Ss Visual', 0.90, 0.00, 0.90, 0.10, 0, 0, 1.00, NULL, NULL, 0.90, NULL, NULL, NULL, NULL, 0, 'Z.JUJSV.ENRC.1515/240123/Ci.1', 'ZJUJSVENRC1515240123Ci1', 'ZJUJSVENRC1515', 0, 0, 1, 1, '2023-01-24 11:36:15', '2023-01-24 11:39:45'),
(333, 0, 5, NULL, 2, 'Jamur Ss Visual', 0.00, 0.00, 0.00, 0.00, 0, 1, 9.00, NULL, NULL, 9.00, 9.00, NULL, NULL, NULL, 93, 'Z.JSV.MLD.UV/240123/GB', 'ZJSVMLDUV240123GB', 'ZJSVMLDUV', 0, 0, 1, 1, '2023-01-24 11:36:54', '2023-01-24 11:36:54'),
(334, 0, 5, NULL, 1, 'Jamur Uv Jamur Ss Visual', 0.00, 0.00, 0.00, 0.00, 0, 0, 3.00, NULL, NULL, 3.00, 3.00, NULL, NULL, NULL, 93, 'Z.JUJSV.ENRC.1515/240123/GB', 'ZJUJSVENRC1515240123GB', 'ZJUJSVENRC1515', 0, 0, 1, 1, '2023-01-24 11:39:13', '2023-01-24 11:39:13'),
(335, 0, 5, NULL, 2, 'Jamur Uv Jamur Ss Visual', 0.00, 0.00, 0.00, 0.00, 0, 0, 0.90, NULL, NULL, 0.90, 0.90, NULL, NULL, NULL, 93, 'Z.JUJSV.ENRC.1515/240123/GB', 'ZJUJSVENRC1515240123GB', 'ZJUJSVENRC1515', 0, 0, 1, 1, '2023-01-24 11:39:45', '2023-01-24 11:39:45'),
(342, 0, 5, NULL, 1, 'Shell Of Nutmeg', 0.00, 0.00, 0.00, 0.00, 1, 1, 17.50, 15.00, 1, 2.50, NULL, NULL, NULL, NULL, 93, 'Y.NSON.ENRC.1515/240123/GB', 'YNSONENRC1515240123GB', 'YNSONENRC1515', 1, 1, 1, 1, '2023-01-24 11:57:45', '2023-01-24 11:58:22'),
(343, 12, 5, 22, 2, 'Shell Of Nutmeg', 41.00, 1.00, 40.00, 1.00, 1, 1, 40.00, NULL, NULL, 40.00, NULL, NULL, NULL, NULL, 95, 'Y.SON.ENRC.1515/240123/Bi.1', 'YSONENRC1515240123Bi1', 'YSONENRC1515', 0, 0, 1, 1, '2023-01-24 11:57:48', '2023-01-24 11:58:02'),
(344, 0, 5, NULL, 2, 'Shell Of Nutmeg', 0.00, 0.00, 0.00, 0.00, 1, 1, 44.00, 15.00, 2, 14.00, NULL, NULL, NULL, NULL, 93, 'Y.NSON.ENRC.1515/240123/GB', 'YNSONENRC1515240123GB', 'YNSONENRC1515', 1, 1, 1, 1, '2023-01-24 11:58:02', '2023-01-24 11:58:22'),
(345, 0, 5, NULL, 1, 'Shell Of Nutmeg', 0.00, 0.00, 0.00, 0.00, 1, 1, 16.50, 15.00, 1, 1.50, 1.50, NULL, NULL, NULL, 92, 'Y.NSON.ENRC.1515/240123/P', 'YNSONENRC1515240123P', 'YNSONENRC1515', 1, 1, 1, 1, '2023-01-24 11:58:09', '2023-01-24 11:58:22'),
(347, 12, 5, 21, 8, 'Jamur Abcd Visual', 9.00, 1.00, 8.00, 1.50, 0, 1, 9.50, NULL, NULL, 8.00, NULL, NULL, NULL, NULL, 0, 'Z.JAB.MLD.UV.ENRC.1515/240123/Ai.1', 'ZJABMLDUVENRC1515240123', 'ZJABMLDUV', 0, 0, 1, 1, '2023-01-24 12:01:34', '2023-01-24 12:03:22'),
(348, 12, 5, 21, 8, 'Jamur UV Jamur Abcd Visual', 1.50, 0.00, 1.50, 1.50, 0, 0, 1.50, NULL, NULL, 1.50, 1.50, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-24 12:01:34', '2023-01-24 12:01:34'),
(349, 12, 5, 22, 8, 'Jamur Abcd Visual', 2.00, 1.00, 1.00, 0.00, 0, 1, 1.00, NULL, NULL, 1.00, NULL, NULL, NULL, NULL, 0, 'Z.JAB.UV.ENRC.1515/240123/Bi.1', 'ZJABUVENRC1515240123Bi', 'ZJABUVENRC', 0, 0, 1, 1, '2023-01-24 12:02:05', '2023-01-24 12:03:22'),
(350, 12, 5, 22, 8, 'Jamur UV Jamur Abcd Visual', 0.00, 0.00, 0.00, 0.00, 0, 0, 0.00, NULL, NULL, 0.00, 0.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-24 12:02:05', '2023-01-24 12:02:05'),
(351, 12, 5, 23, 10, 'Jamur Abcd Visual', 9.00, 1.00, 8.00, 1.00, 0, 1, 9.00, NULL, NULL, 8.00, NULL, NULL, NULL, NULL, 0, 'Z.JABV.ENRC.1515/240123/Ci.1', 'ZJABVENRC1515240123Ci1', 'ZJABVENRC1515', 0, 0, 1, 1, '2023-01-24 12:02:10', '2023-01-24 12:05:14'),
(352, 12, 5, 23, 10, 'Jamur UV Jamur Abcd Visual', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, 1.00, 1.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-24 12:02:10', '2023-01-24 12:02:10'),
(353, 0, 5, NULL, 1, 'Jamur Abcd Visual', 0.00, 0.00, 0.00, 0.00, 0, 1, 17.00, NULL, NULL, 17.00, 17.00, NULL, NULL, NULL, 93, 'Z.JAB.MLD.UV/240123/GB', 'ZJABMLDUV240123GB', 'ZJABMLDUV', 0, 0, 1, 1, '2023-01-24 12:03:22', '2023-01-24 12:03:22'),
(354, 0, 5, NULL, 2, 'Jamur Abcd Visual', 0.00, 0.00, 0.00, 0.00, 0, 1, 8.00, NULL, NULL, 8.00, 8.00, NULL, NULL, NULL, 93, 'Z.JAB.MLD.UV/240123/GB', 'ZJABMLDUV240123GB', 'ZJABMLDUV', 0, 0, 1, 1, '2023-01-24 12:05:14', '2023-01-24 12:05:14'),
(355, 0, 5, NULL, 1, 'Nutmeg Broken', 0.00, 0.00, 0.00, 0.00, 1, 1, 34.40, 25.10, 1, 9.30, 9.30, NULL, NULL, NULL, 93, 'Y.NMBR.ENRC.1515/240123/GB', 'YNMBRENRC1515240123GB', 'YNMBRENRC1515', 1, 1, 1, 1, '2023-01-24 14:52:27', '2023-01-24 14:53:37'),
(357, 0, 5, NULL, 1, 'Debu Shell', 0.00, 0.00, 0.00, 0.00, 0, 1, 17.50, NULL, NULL, 17.50, 17.50, NULL, NULL, NULL, 93, 'Z.DS.ENRC.1515/240123/GB', 'ZDSENRC1515240123GB', 'ZDSENRC1515', 0, 0, 1, 1, '2023-01-24 14:52:50', '2023-01-24 14:52:50'),
(358, 0, 5, NULL, 1, 'Kulit Tempel', 0.00, 0.00, 0.00, 0.00, 0, 1, 16.50, NULL, NULL, 16.50, 16.50, NULL, NULL, NULL, 93, 'Z.KT.ENRC.1515/240123/GB', 'ZKTENRC1515240123GB', 'ZKTENRC1515', 0, 0, 1, 1, '2023-01-24 14:52:59', '2023-01-24 14:52:59'),
(360, 13, 4, 24, 1, 'Nutmeg Abcd', 40.00, 1.00, 39.00, 1.00, 1, 1, 40.00, 10.04, 3, 8.88, NULL, NULL, NULL, NULL, 0, 'Y.NMAB.FATH.9999/280123/Ai.1', 'YNMABFATH9999280123Ai1', 'YNMABFATH9999', 0, 0, 1, 1, '2023-01-28 08:24:13', '2023-01-28 08:29:50'),
(361, 13, 4, 24, 1, 'Jamur Uv Nutmeg Abcd', 0.80, 0.00, 0.80, 0.20, 0, 0, 1.00, NULL, NULL, 0.80, 0.80, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-28 08:24:13', '2023-01-28 08:24:35'),
(364, 13, 4, 24, 3, 'Jamur Abcd Visual', 60.00, 1.00, 59.00, 1.00, 0, 1, 60.00, NULL, NULL, 59.00, 59.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-28 08:24:24', '2023-01-28 08:24:24'),
(365, 13, 4, 24, 3, 'Jamur Uv Jamur Abcd Visual', 0.80, 0.00, 0.80, 0.20, 0, 0, 1.00, NULL, NULL, 0.80, 0.80, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-28 08:24:24', '2023-01-28 08:24:46'),
(366, 13, 4, 24, 4, 'Jamur Ss Visual', 40.00, 1.00, 39.00, 1.00, 0, 1, 40.00, NULL, NULL, 39.00, 39.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-28 08:24:28', '2023-01-28 08:24:28'),
(367, 13, 4, 24, 4, 'Jamur Uv Jamur Ss Visual', 0.80, 0.00, 0.80, 0.20, 0, 0, 1.00, NULL, NULL, 0.80, 0.80, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-28 08:24:28', '2023-01-28 08:24:51');
INSERT INTO `ultraviolets` (`id`, `id_production`, `id_label`, `id_share_line`, `no_bagian`, `produk_bahan_baku`, `berat_bruto_ultraviolet`, `berat_keranjang_ultraviolet`, `berat_netto_ultraviolet`, `susut_ultraviolet`, `status_sorting`, `status_final`, `total_berat`, `ketentuan_karung`, `hasil_bagi_karung`, `sisa_hasil_berat`, `sisa_hasil_berat_sh`, `produk_awal`, `produk_akhir`, `metode`, `status_ultraviolet`, `label_ultraviolet`, `label_ultraviolet_barcode`, `label_sample`, `status`, `status_sample`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(368, 13, 4, 24, 9, 'Shell Of Nutmeg', 60.00, 1.00, 59.00, 49.00, 1, 1, 59.00, 15.00, 3, 14.00, NULL, NULL, NULL, NULL, 95, 'Y.NMSHL.FATH.9999/280123/Ai.1', 'YNMSHLFATH9999280123Ai1', 'YNMSHLFATH9999', 0, 0, 1, 1, '2023-01-28 08:24:58', '2023-01-28 08:34:38'),
(369, 13, 4, 25, 1, 'Nutmeg Abcd', 40.00, 1.00, 39.00, 1.00, 1, 1, 40.00, 10.04, 3, 8.88, NULL, NULL, NULL, NULL, 0, 'Y.NMAB.FATH.9999/280123/Bi.1', 'YNMABFATH9999280123Bi1', 'YNMABFATH9999', 0, 0, 1, 1, '2023-01-28 08:28:02', '2023-01-28 08:29:50'),
(370, 13, 4, 25, 1, 'Jamur Uv Nutmeg Abcd', 0.50, 0.00, 0.50, 0.50, 0, 0, 1.00, NULL, NULL, 0.50, 0.50, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-28 08:28:02', '2023-01-28 08:28:21'),
(373, 13, 4, 25, 3, 'Jamur Abcd Visual', 30.00, 1.00, 29.00, 1.00, 0, 1, 30.00, NULL, NULL, 29.00, 29.00, NULL, NULL, NULL, 0, 'Z.JAV.FATH.9999/280123/Bi.1', 'ZJAVFATH9999280123Bi1', 'ZJAVFATH9999', 0, 0, 1, 1, '2023-01-28 08:28:11', '2023-01-29 17:17:45'),
(374, 13, 4, 25, 3, 'Jamur Uv Jamur Abcd Visual', 0.50, 0.00, 0.50, 0.50, 0, 0, 1.00, NULL, NULL, 0.50, 0.50, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-28 08:28:11', '2023-01-28 08:28:29'),
(377, 13, 4, 25, 10, 'Shell Of Nutmeg', 60.00, 1.00, 59.00, 89.00, 1, 1, 59.00, 15.00, 3, 14.00, NULL, NULL, NULL, NULL, 95, 'Y.NMSHL.FATH.9999/280123/Bi.1', 'YNMSHLFATH9999280123Bi1', 'YNMSHLFATH9999', 0, 0, 1, 1, '2023-01-28 08:28:37', '2023-01-28 08:34:38'),
(378, 0, 4, NULL, 4, 'Nutmeg Abcd', 0.00, 0.00, 0.00, 0.00, 1, 1, 17.76, 10.04, 1, 7.72, NULL, NULL, NULL, NULL, 93, 'Y.NMAB.FATH.9999/280123/GB', 'YNMABFATH9999280123GB', 'YNMABFATH9999', 1, 1, 1, 1, '2023-01-28 08:29:50', '2023-01-28 08:37:22'),
(380, 0, 4, NULL, 1, 'Nutmeg Ss', 0.00, 0.00, 0.00, 0.00, 1, 1, 69.36, 10.04, 6, 9.12, NULL, NULL, NULL, NULL, 93, 'Y.NMSS.FATH.9999/280123/GB', 'YNMSSFATH9999280123GB', 'YNMSSFATH9999', 1, 1, 1, 1, '2023-01-28 08:30:28', '2023-01-28 08:37:22'),
(381, 13, 4, 24, 10, 'Nutmeg Ss', 38.00, 1.00, 37.00, 3.00, 1, 1, 40.00, 10.04, 3, 6.88, NULL, NULL, NULL, NULL, 0, 'Y.NMSS.FATH.9999/280123/Ai.1', 'YNMSSFATH9999280123Ai1', 'YNMSSFATH9999', 0, 0, 1, 1, '2023-01-28 08:30:40', '2023-01-28 08:32:29'),
(382, 13, 4, 24, 10, 'Jamur Uv Nutmeg Ss', 2.00, 0.00, 2.00, 1.00, 0, 0, 3.00, NULL, NULL, 2.00, 2.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-28 08:30:40', '2023-01-28 08:32:21'),
(383, 13, 4, 25, 11, 'Nutmeg Ss', 38.00, 1.00, 37.00, 3.00, 1, 1, 40.00, 10.04, 3, 6.88, NULL, NULL, NULL, NULL, 0, 'Y.NMSS.FATH.9999/280123/Bi.1', 'YNMSSFATH9999280123Bi1', 'YNMSSFATH9999', 0, 0, 1, 1, '2023-01-28 08:31:07', '2023-01-28 08:32:29'),
(384, 13, 4, 25, 11, 'Jamur Uv Nutmeg Ss', 2.00, 0.00, 2.00, 1.00, 0, 0, 3.00, NULL, NULL, 2.00, 2.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-28 08:31:07', '2023-01-28 08:32:16'),
(385, 0, 4, NULL, 2, 'Nutmeg Ss', 0.00, 0.00, 0.00, 0.00, 1, 1, 13.76, 10.04, 1, 3.72, NULL, NULL, NULL, NULL, 93, 'Y.NMSS.FATH.9999/280123/GB', 'YNMSSFATH9999280123GB', 'YNMSSFATH9999', 1, 1, 1, 1, '2023-01-28 08:32:29', '2023-01-28 08:37:22'),
(386, 0, 4, NULL, 1, 'Shell Of Nutmeg', 0.00, 0.00, 0.00, 0.00, 1, 1, 26.00, 15.00, 1, 11.00, 11.00, NULL, NULL, NULL, 93, 'Y.NMSHL.FATH.9999/280123/GB', 'YNMSHLFATH9999280123GB', 'YNMSHLFATH9999', 1, 1, 1, 1, '2023-01-28 08:34:38', '2023-01-28 08:37:22'),
(387, 0, 4, NULL, 1, 'Nutmeg Abcd', 0.00, 0.00, 0.00, 0.00, 1, 1, 26.88, 10.04, 2, 6.80, 6.80, NULL, NULL, NULL, 92, 'Y.NMAB.FATH.9999/280123/P', 'YNMABFATH9999280123P', 'YNMABFATH9999', 1, 1, 1, 1, '2023-01-28 08:36:46', '2023-01-28 08:37:22'),
(388, 0, 4, NULL, 1, 'Nutmeg Ss', 0.00, 0.00, 0.00, 0.00, 1, 1, 12.84, 10.04, 1, 2.80, 2.80, NULL, NULL, NULL, 92, 'Y.NMSS.FATH.9999/280123/P', 'YNMSSFATH9999280123P', 'YNMSSFATH9999', 1, 1, 1, 1, '2023-01-28 08:36:52', '2023-01-28 08:37:22'),
(389, 13, 4, 25, 12, 'Jamur Ss Visual', 30.00, 1.00, 29.00, 1.00, 0, 1, 30.00, NULL, NULL, 29.00, 29.00, NULL, NULL, NULL, 0, 'Z.JSV.FATH.9999/280123/Bi.1', 'ZJSVFATH9999280123Bi1', 'ZJSVFATH9999', 0, 0, 1, 1, '2023-01-29 17:17:39', '2023-01-29 17:17:45'),
(390, 13, 4, 25, 12, 'Jamur UV Jamur Ss Visual', 1.00, 0.00, 1.00, 1.00, 0, 0, 1.00, NULL, NULL, 1.00, 1.00, NULL, NULL, NULL, 0, NULL, NULL, NULL, 0, 0, 1, 1, '2023-01-29 17:17:39', '2023-01-29 17:17:39');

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
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `phone`, `staff_code`, `status_sdm`, `status`, `role`, `email`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `created_by`, `updated_by`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', NULL, NULL, NULL, 1, 'SA', 'administrator@gmail.com', NULL, '$2y$10$qYBsPtOSc2auJTeFJN3zUu62TVpP0L0un6JPEBqvad4SQNvaIkih.', NULL, NULL, NULL, 1, 1, NULL, '2023-01-14 17:36:47', '2023-01-14 17:36:47'),
(2, 'Developer', NULL, NULL, NULL, 1, 'SA', 'developer@gmail.com', NULL, '$2y$10$MmZc1JqrgBrJAW2KTEbU7eGHnp0fnYH86UR/M0bpssvaI/iKFBHym', NULL, NULL, NULL, 2, 2, NULL, '2023-01-14 17:36:47', '2023-01-14 17:36:47'),
(3, 'Programmer', NULL, NULL, NULL, 1, 'SA', 'programmer@gmail.com', NULL, '$2y$10$lYRoETPLFJJL5yGIxNrqIOZgSge5rcQgBZp4ql55vtto7dUTlitCS', NULL, NULL, NULL, 3, 3, NULL, '2023-01-14 17:36:47', '2023-01-14 17:36:47'),
(4, 'User', NULL, NULL, NULL, 0, 'FIN', 'user@gmail.com', NULL, '$2y$10$8vER8mX1sUtHEanMq12cBObNUldmQEkEtVM2jZKgd.0bAScHB3iQC', NULL, NULL, NULL, 4, 4, NULL, '2023-01-14 17:36:47', '2023-01-14 17:36:47'),
(5, 'Akbar Bintang Mahendra', NULL, NULL, NULL, 1, 'SA', 'akbarbintangmahendra@gmail.com', NULL, '$2y$10$mTvraGGQBuP1Zjffk/fTB.9wsB3aOj6wmZNqzCfa7grg.7RoJjW2e', NULL, NULL, NULL, 5, 5, 'zhp8ccsNliofEA0cqozsgGQcxfveSV0joiBTPX4MXnFrJcsn0ecEmnL5KBga', '2023-01-14 17:36:48', '2023-01-14 17:36:48');

-- --------------------------------------------------------

--
-- Table structure for table `websites`
--

CREATE TABLE `websites` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `work_in_progress`
--

CREATE TABLE `work_in_progress` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_pallet_production` bigint(20) NOT NULL,
  `id_ultraviolet` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_karung` int(11) NOT NULL,
  `max_contains` int(11) NOT NULL,
  `status_contains` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `work_in_progress_details`
--

CREATE TABLE `work_in_progress_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_work_in_progress` bigint(20) NOT NULL,
  `id_pallet_production` bigint(20) NOT NULL,
  `id_ultraviolet` bigint(20) NOT NULL,
  `label_wip` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `shift` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_bagian` int(11) NOT NULL,
  `sampel` double(10,2) NOT NULL,
  `hasil_sampel` double(10,2) NOT NULL,
  `status` int(11) NOT NULL,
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
-- Indexes for table `authority_products`
--
ALTER TABLE `authority_products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `authority_product_details`
--
ALTER TABLE `authority_product_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `crackings`
--
ALTER TABLE `crackings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cuttings`
--
ALTER TABLE `cuttings`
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
-- Indexes for table `lines`
--
ALTER TABLE `lines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_accesses`
--
ALTER TABLE `menu_accesses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `metal_detectors`
--
ALTER TABLE `metal_detectors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `metal_detector_details`
--
ALTER TABLE `metal_detector_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pallet_productions`
--
ALTER TABLE `pallet_productions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pallet_warehouses`
--
ALTER TABLE `pallet_warehouses`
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
-- Indexes for table `plug_samples`
--
ALTER TABLE `plug_samples`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `plug_sample_details`
--
ALTER TABLE `plug_sample_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pre_crackings`
--
ALTER TABLE `pre_crackings`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `rackings`
--
ALTER TABLE `rackings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `racking_details`
--
ALTER TABLE `racking_details`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rapid_tests`
--
ALTER TABLE `rapid_tests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rapid_test_details`
--
ALTER TABLE `rapid_test_details`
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
-- Indexes for table `reprocesses`
--
ALTER TABLE `reprocesses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sack_weights`
--
ALTER TABLE `sack_weights`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `share_lines`
--
ALTER TABLE `share_lines`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `shifts`
--
ALTER TABLE `shifts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sortings`
--
ALTER TABLE `sortings`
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
-- Indexes for table `ultraviolets`
--
ALTER TABLE `ultraviolets`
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
-- Indexes for table `work_in_progress`
--
ALTER TABLE `work_in_progress`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `work_in_progress_details`
--
ALTER TABLE `work_in_progress_details`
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
-- AUTO_INCREMENT for table `authority_products`
--
ALTER TABLE `authority_products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `authority_product_details`
--
ALTER TABLE `authority_product_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `crackings`
--
ALTER TABLE `crackings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `cuttings`
--
ALTER TABLE `cuttings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `histories`
--
ALTER TABLE `histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2626;

--
-- AUTO_INCREMENT for table `labels`
--
ALTER TABLE `labels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `label_details`
--
ALTER TABLE `label_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `lines`
--
ALTER TABLE `lines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `menu_accesses`
--
ALTER TABLE `menu_accesses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `metal_detectors`
--
ALTER TABLE `metal_detectors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `metal_detector_details`
--
ALTER TABLE `metal_detector_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `pallet_productions`
--
ALTER TABLE `pallet_productions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `pallet_warehouses`
--
ALTER TABLE `pallet_warehouses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `plug_samples`
--
ALTER TABLE `plug_samples`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `plug_sample_details`
--
ALTER TABLE `plug_sample_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=146;

--
-- AUTO_INCREMENT for table `pre_crackings`
--
ALTER TABLE `pre_crackings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `productions`
--
ALTER TABLE `productions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `production_details`
--
ALTER TABLE `production_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `rackings`
--
ALTER TABLE `rackings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `racking_details`
--
ALTER TABLE `racking_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `rapid_tests`
--
ALTER TABLE `rapid_tests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `rapid_test_details`
--
ALTER TABLE `rapid_test_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `raw_materials`
--
ALTER TABLE `raw_materials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reprocesses`
--
ALTER TABLE `reprocesses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sack_weights`
--
ALTER TABLE `sack_weights`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `share_lines`
--
ALTER TABLE `share_lines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `shifts`
--
ALTER TABLE `shifts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sortings`
--
ALTER TABLE `sortings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=156;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ultraviolets`
--
ALTER TABLE `ultraviolets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=391;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `websites`
--
ALTER TABLE `websites`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `work_in_progress`
--
ALTER TABLE `work_in_progress`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `work_in_progress_details`
--
ALTER TABLE `work_in_progress_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
