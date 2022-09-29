-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 29, 2022 at 04:39 AM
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
-- Database: `u281132690_truespicesdev`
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
(1, 5, 1, 1, 0.00, 0.00, 97.00, 1.00, 96.00, 95.00, 0.00, 1.00, '0', '0', 1, 6, 6, '2022-09-29 10:41:23', '2022-09-29 10:53:05'),
(2, 5, 1, 2, 0.00, 0.00, 97.00, 1.00, 96.00, 95.00, 0.00, 1.00, '0', '0', 1, 6, 6, '2022-09-29 10:41:33', '2022-09-29 11:01:56'),
(3, 5, 1, 3, 0.00, 0.00, 97.00, 1.00, 96.00, 95.00, 0.00, 1.00, '0', '0', 1, 6, 6, '2022-09-29 10:41:40', '2022-09-29 11:03:18'),
(4, 7, 2, 1, 0.00, 0.00, 20.00, 1.00, 19.00, 18.00, 0.00, 1.00, '0', '0', 0, 6, 6, '2022-09-29 10:48:31', '2022-09-29 10:48:42'),
(5, 7, 2, 2, 0.00, 0.00, 20.00, 1.00, 19.00, 18.00, 0.00, 1.00, '0', '0', 0, 6, 6, '2022-09-29 10:48:34', '2022-09-29 10:48:53');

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
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cuttings`
--

INSERT INTO `cuttings` (`id`, `id_production`, `id_label`, `id_share_line`, `no_bagian`, `no_urut`, `produk_bahan_baku`, `berat_bruto_cutting`, `berat_keranjang_cutting`, `berat_netto_cutting`, `susut_cutting`, `total_reproses`, `status_sorting`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(4, 5, 1, 1, 1, 2, 'Cloves Kulit', 15.00, 1.00, 14.00, 1.00, 0, 1, 1, 6, 6, '2022-09-29 11:05:37', '2022-09-29 11:05:44'),
(5, 5, 1, 1, 2, 2, 'Cloves Kulit', 15.00, 1.00, 14.00, 1.00, 0, 1, 1, 6, 6, '2022-09-29 11:05:37', '2022-09-29 11:05:49'),
(6, 5, 1, 1, 3, 2, 'Cloves Kulit', 15.00, 1.00, 14.00, 1.00, 0, 1, 1, 6, 6, '2022-09-29 11:05:37', '2022-09-29 11:05:53'),
(7, 5, 1, 1, 1, 4, 'BWP', 4.00, 1.00, 3.00, 2.00, 0, 0, 1, 6, 6, '2022-09-29 11:06:08', '2022-09-29 11:06:16'),
(8, 5, 1, 1, 2, 4, 'BWP', 4.00, 1.00, 3.00, 1.00, 0, 0, 1, 6, 6, '2022-09-29 11:06:08', '2022-09-29 11:06:18'),
(9, 5, 1, 1, 3, 4, 'BWP', 4.00, 1.00, 3.00, 2.00, 0, 0, 1, 6, 6, '2022-09-29 11:06:08', '2022-09-29 11:06:20');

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
(1, 'Register', 'Pendaftaran Akun berhasil', 'success', 'user-add', 1, 1, 1, '2022-09-28 07:03:58', '2022-09-28 07:03:58'),
(2, 'Confirm User', 'Akun Anda Terkonfirmasi', 'success', 'user-add', 1, 1, 1, '2022-09-28 07:03:58', '2022-09-28 07:03:58'),
(3, 'Register', 'Pendaftaran Akun berhasil', 'success', 'user-add', 1, 2, 2, '2022-09-28 07:03:58', '2022-09-28 07:03:58'),
(4, 'Confirm User', 'Akun Anda Terkonfirmasi', 'success', 'user-add', 1, 2, 2, '2022-09-28 07:03:58', '2022-09-28 07:03:58'),
(5, 'Register', 'Pendaftaran Akun berhasil', 'success', 'user-add', 1, 3, 3, '2022-09-28 07:03:58', '2022-09-28 07:03:58'),
(6, 'Confirm User', 'Akun Anda Terkonfirmasi', 'success', 'user-add', 1, 3, 3, '2022-09-28 07:03:58', '2022-09-28 07:03:58'),
(7, 'Register', 'Pendaftaran Akun berhasil', 'success', 'user-add', 1, 4, 4, '2022-09-28 07:03:58', '2022-09-28 07:03:58'),
(8, 'Unconfirm User', 'Akun Anda belum diverifikasi', 'danger', 'user-remove', 1, 4, 4, '2022-09-28 07:03:58', '2022-09-28 07:03:58'),
(9, 'Register', 'Pendaftaran Akun berhasil', 'success', 'user-add', 1, 5, 5, '2022-09-28 07:03:58', '2022-09-28 07:03:58'),
(10, 'Confirm User', 'Akun Anda Terkonfirmasi', 'success', 'user-add', 1, 5, 5, '2022-09-28 07:03:58', '2022-09-28 07:03:58'),
(11, 'Logout', 'Logout berhasil', 'success', 'user-remove', 1, 1, 1, '2022-09-29 10:19:28', '2022-09-29 10:19:28'),
(12, 'Register', 'Pendaftaran Akun berhasil', 'success', 'user-add', 1, 6, 6, '2022-09-29 10:21:47', '2022-09-29 10:21:47'),
(13, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2022-09-29 10:21:57', '2022-09-29 10:21:57'),
(14, 'Confirm User', 'Konfirmasi User robert@gmail.com', 'success', 'user-check', 1, 1, 1, '2022-09-29 10:22:03', '2022-09-29 10:22:03'),
(15, 'Confirm User', 'Akun Anda Terkonfirmasi', 'success', 'user-check', 1, 6, 6, '2022-09-29 10:22:03', '2022-09-29 10:22:03'),
(16, 'Logout', 'Logout berhasil', 'success', 'user-remove', 1, 1, 1, '2022-09-29 10:22:06', '2022-09-29 10:22:06'),
(17, 'Login', 'Login berhasil', 'success', 'user-check', 1, 6, 6, '2022-09-29 10:22:16', '2022-09-29 10:22:16'),
(18, 'Add Raw Materials', 'Tambah Bahan Baku: BNG - Benang', 'success', 'plus', 1, 6, 6, '2022-09-29 10:22:34', '2022-09-29 10:22:34'),
(19, 'Edit Raw Material', 'Edit Bahan Baku: BNG - Benang Merah', 'success', 'edit', 1, 6, 6, '2022-09-29 10:22:45', '2022-09-29 10:22:45'),
(20, 'Deactivate Raw Material', 'Nonaktif Bahan Baku: BNG - Benang Merah', 'danger', 'trash', 1, 6, 6, '2022-09-29 10:22:49', '2022-09-29 10:22:49'),
(21, 'Add Raw Materials', 'Tambah Bahan Baku: BNG - Benang Putih', 'success', 'plus', 1, 6, 6, '2022-09-29 10:23:03', '2022-09-29 10:23:03'),
(22, 'Deactivate Raw Material', 'Nonaktif Bahan Baku: BNG - Benang Putih', 'danger', 'trash', 1, 6, 6, '2022-09-29 10:23:09', '2022-09-29 10:23:09'),
(23, 'Add Raw Materials', 'Tambah Bahan Baku: BNG - Benang Putih', 'success', 'plus', 1, 6, 6, '2022-09-29 10:23:18', '2022-09-29 10:23:18'),
(24, 'Deactivate Raw Material', 'Nonaktif Bahan Baku: BNG - Benang Putih', 'danger', 'trash', 1, 6, 6, '2022-09-29 10:23:21', '2022-09-29 10:23:21'),
(25, 'Add Raw Materials', 'Tambah Bahan Baku: KAY - Kayu', 'success', 'plus', 1, 6, 6, '2022-09-29 10:23:53', '2022-09-29 10:23:53'),
(26, 'Add Sack Weight', 'Tambah Berat Sak - 2 Kg', 'success', 'plus', 1, 6, 6, '2022-09-29 10:23:57', '2022-09-29 10:23:57'),
(27, 'Edit Sack Weight', 'Edit Berat Sak - 3 Kg', 'success', 'edit', 1, 6, 6, '2022-09-29 10:24:00', '2022-09-29 10:24:00'),
(28, 'Delete Sack Weight', 'Hapus Berat Sak - 3 Kg', 'danger', 'trash', 1, 6, 6, '2022-09-29 10:24:02', '2022-09-29 10:24:02'),
(29, 'Add Sack Weight', 'Tambah Berat Sak - 3 Kg', 'success', 'plus', 1, 6, 6, '2022-09-29 10:24:05', '2022-09-29 10:24:05'),
(30, 'Delete Sack Weight', 'Hapus Berat Sak - 3 Kg', 'danger', 'trash', 1, 6, 6, '2022-09-29 10:24:07', '2022-09-29 10:24:07'),
(31, 'Add Sack Weight', 'Tambah Berat Sak - 1 Kg', 'success', 'plus', 1, 6, 6, '2022-09-29 10:24:10', '2022-09-29 10:24:10'),
(32, 'Add Pallet Production', 'Tambah Pallet pada P/1', 'success', 'plus', 1, 6, 6, '2022-09-29 10:24:16', '2022-09-29 10:24:16'),
(33, 'Add Pallet Production', 'Tambah Pallet pada P/2', 'success', 'plus', 1, 6, 6, '2022-09-29 10:24:20', '2022-09-29 10:24:20'),
(34, 'Add Shift', 'Tambah Shift 1, dengan Jam Kerja: 06:00 - 10:00', 'success', 'plus', 1, 6, 6, '2022-09-29 10:24:34', '2022-09-29 10:24:34'),
(35, 'Add Shift', 'Tambah Shift 2, dengan Jam Kerja: 12:00 - 15:00', 'success', 'plus', 1, 6, 6, '2022-09-29 10:24:40', '2022-09-29 10:24:40'),
(36, 'Delete Shift', 'Hapus Shift 1, dengan Jam Kerja:  - ', 'danger', 'trash', 1, 6, 6, '2022-09-29 10:24:44', '2022-09-29 10:24:44'),
(37, 'Delete Shift', 'Hapus Shift 2, dengan Jam Kerja:  - ', 'danger', 'trash', 1, 6, 6, '2022-09-29 10:24:50', '2022-09-29 10:24:50'),
(38, 'Add Shift', 'Tambah Shift 1, dengan Jam Kerja: 08:00 - 10:00', 'success', 'plus', 1, 6, 6, '2022-09-29 10:24:59', '2022-09-29 10:24:59'),
(39, 'Add Shift', 'Tambah Shift 2, dengan Jam Kerja: 11:00 - 13:00', 'success', 'plus', 1, 6, 6, '2022-09-29 10:25:08', '2022-09-29 10:25:08'),
(40, 'Add Lines', 'Tambah Line A', 'success', 'plus', 1, 6, 6, '2022-09-29 10:25:13', '2022-09-29 10:25:13'),
(41, 'Add Lines', 'Tambah Line B', 'success', 'plus', 1, 6, 6, '2022-09-29 10:25:15', '2022-09-29 10:25:15'),
(42, 'Add Supplier', 'Tambah Supplier: HMZ - Hamzah', 'success', 'plus', 1, 6, 6, '2022-09-29 10:25:24', '2022-09-29 10:25:24'),
(43, 'Delete Supplier', 'Hapus Supplier: HMZ - Hamzah', 'danger', 'trash', 1, 6, 6, '2022-09-29 10:25:26', '2022-09-29 10:25:26'),
(44, 'Add Supplier', 'Tambah Supplier: HMZ - Hamzah', 'success', 'plus', 1, 6, 6, '2022-09-29 10:25:31', '2022-09-29 10:25:31'),
(45, 'Edit Supplier', 'Edit Supplier: EFT - Elfath', 'success', 'edit', 1, 6, 6, '2022-09-29 10:25:41', '2022-09-29 10:25:41'),
(46, 'Add Label', 'Tambah Label Berhasil - X.KAY.EFT.1', 'success', 'plus', 1, 6, 6, '2022-09-29 10:25:50', '2022-09-29 10:25:50'),
(47, 'Add Sack Weight', 'Tambah Berat Sak - 2 Kg', 'success', 'plus', 1, 6, 6, '2022-09-29 10:26:44', '2022-09-29 10:26:44'),
(48, 'Add Detail Label', 'Tambah Detail Label - X.KAY.EFT.1/1', 'success', 'plus', 1, 6, 6, '2022-09-29 10:26:50', '2022-09-29 10:26:50'),
(49, 'Update Detail Label', 'Update Detail Label - X.KAY.EFT.1/1', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:26:54', '2022-09-29 10:26:54'),
(50, 'Print Detail Label', 'Print Detail Label - X.KAY.EFT.1/1', 'info', 'printer-fill', 1, 6, 6, '2022-09-29 10:26:54', '2022-09-29 10:26:54'),
(51, 'Add Detail Label', 'Tambah Detail Label - X.KAY.EFT.1/2', 'success', 'plus', 1, 6, 6, '2022-09-29 10:27:03', '2022-09-29 10:27:03'),
(52, 'Update Detail Label', 'Update Detail Label - X.KAY.EFT.1/2', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:27:06', '2022-09-29 10:27:06'),
(53, 'Print Detail Label', 'Print Detail Label - X.KAY.EFT.1/2', 'info', 'printer-fill', 1, 6, 6, '2022-09-29 10:27:06', '2022-09-29 10:27:06'),
(54, 'Delete Detail Label', 'Delete Detail Label - X.KAY.EFT.1', 'danger', 'trash', 1, 6, 6, '2022-09-29 10:27:35', '2022-09-29 10:27:35'),
(55, 'Add Detail Label', 'Tambah Detail Label - X.KAY.EFT.1/1', 'success', 'plus', 1, 6, 6, '2022-09-29 10:34:37', '2022-09-29 10:34:37'),
(56, 'Update Detail Label', 'Update Detail Label - X.KAY.EFT.1/1', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:34:41', '2022-09-29 10:34:41'),
(57, 'Print Detail Label', 'Print Detail Label - X.KAY.EFT.1/1', 'info', 'printer-fill', 1, 6, 6, '2022-09-29 10:34:41', '2022-09-29 10:34:41'),
(58, 'Add Detail Label', 'Tambah Detail Label - X.KAY.EFT.1/2', 'success', 'plus', 1, 6, 6, '2022-09-29 10:34:43', '2022-09-29 10:34:43'),
(59, 'Update Detail Label', 'Update Detail Label - X.KAY.EFT.1/2', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:34:46', '2022-09-29 10:34:46'),
(60, 'Print Detail Label', 'Print Detail Label - X.KAY.EFT.1/2', 'info', 'printer-fill', 1, 6, 6, '2022-09-29 10:34:46', '2022-09-29 10:34:46'),
(61, 'Add Detail Label', 'Tambah Detail Label - X.KAY.EFT.1/3', 'success', 'plus', 1, 6, 6, '2022-09-29 10:34:48', '2022-09-29 10:34:48'),
(62, 'Update Detail Label', 'Update Detail Label - X.KAY.EFT.1/3', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:34:51', '2022-09-29 10:34:51'),
(63, 'Print Detail Label', 'Print Detail Label - X.KAY.EFT.1/3', 'info', 'printer-fill', 1, 6, 6, '2022-09-29 10:34:51', '2022-09-29 10:34:51'),
(64, 'Add Detail Label', 'Tambah Detail Label - X.KAY.EFT.1/4', 'success', 'plus', 1, 6, 6, '2022-09-29 10:34:53', '2022-09-29 10:34:53'),
(65, 'Update Detail Label', 'Update Detail Label - X.KAY.EFT.1/4', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:34:56', '2022-09-29 10:34:56'),
(66, 'Print Detail Label', 'Print Detail Label - X.KAY.EFT.1/4', 'info', 'printer-fill', 1, 6, 6, '2022-09-29 10:34:56', '2022-09-29 10:34:56'),
(67, 'Add Detail Label', 'Tambah Detail Label - X.KAY.EFT.1/5', 'success', 'plus', 1, 6, 6, '2022-09-29 10:34:58', '2022-09-29 10:34:58'),
(68, 'Update Detail Label', 'Update Detail Label - X.KAY.EFT.1/5', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:35:01', '2022-09-29 10:35:01'),
(69, 'Print Detail Label', 'Print Detail Label - X.KAY.EFT.1/5', 'info', 'printer-fill', 1, 6, 6, '2022-09-29 10:35:01', '2022-09-29 10:35:01'),
(70, 'Add Transfer Production', 'Tambah Transfer Produksi. X.KAY.EFT.1 - 2022-09-29', 'success', 'plus', 1, 6, 6, '2022-09-29 10:35:54', '2022-09-29 10:35:54'),
(71, 'Delete Transfer Production', 'Hapus Transfer Produksi Berhasil - 2022-09-29', 'danger', 'trash', 1, 6, 6, '2022-09-29 10:36:09', '2022-09-29 10:36:09'),
(72, 'Add Transfer Production', 'Tambah Transfer Produksi. X.KAY.EFT.1 - 2022-09-29', 'success', 'plus', 1, 6, 6, '2022-09-29 10:36:19', '2022-09-29 10:36:19'),
(73, 'Delete Transfer Production', 'Hapus Transfer Produksi Berhasil - 2022-09-29', 'danger', 'trash', 1, 6, 6, '2022-09-29 10:37:56', '2022-09-29 10:37:56'),
(74, 'Add Transfer Production', 'Tambah Transfer Produksi. X.KAY.EFT.1 - 2022-09-29', 'success', 'plus', 1, 5, 5, '2022-09-29 10:39:11', '2022-09-29 10:39:11'),
(75, 'Add Transfer Production', 'Tambah Transfer Produksi. X.KAY.EFT.1 - 2022-09-29', 'success', 'plus', 1, 5, 5, '2022-09-29 10:39:11', '2022-09-29 10:39:11'),
(76, 'Delete Transfer Production', 'Hapus Transfer Produksi Berhasil - 2022-09-29', 'danger', 'trash', 1, 5, 5, '2022-09-29 10:39:15', '2022-09-29 10:39:15'),
(77, 'Delete Transfer Production', 'Hapus Transfer Produksi Berhasil - 2022-09-29', 'danger', 'trash', 1, 5, 5, '2022-09-29 10:39:33', '2022-09-29 10:39:33'),
(78, 'Add Transfer Production', 'Tambah Transfer Produksi. X.KAY.EFT.1 - 2022-09-29', 'success', 'plus', 1, 6, 6, '2022-09-29 10:40:21', '2022-09-29 10:40:21'),
(79, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 1', 'success', 'plus', 1, 6, 6, '2022-09-29 10:40:36', '2022-09-29 10:40:36'),
(80, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 1', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:40:36', '2022-09-29 10:40:36'),
(81, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 2', 'success', 'plus', 1, 6, 6, '2022-09-29 10:40:39', '2022-09-29 10:40:39'),
(82, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 2', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:40:39', '2022-09-29 10:40:39'),
(83, 'Add Demand', 'Tambah Permintaan 1 karung pada X.KAY.EFT.1', 'success', 'plus', 1, 6, 6, '2022-09-29 10:40:51', '2022-09-29 10:40:51'),
(84, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 3', 'success', 'plus', 1, 6, 6, '2022-09-29 10:40:56', '2022-09-29 10:40:56'),
(85, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 3', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:40:56', '2022-09-29 10:40:56'),
(86, 'Delete Transfer Production', 'Hapus Transfer Produksi - X.KAY.EFT.1 - 3', 'danger', 'trash', 1, 6, 6, '2022-09-29 10:40:59', '2022-09-29 10:40:59'),
(87, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:40:59', '2022-09-29 10:40:59'),
(88, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 3', 'success', 'plus', 1, 6, 6, '2022-09-29 10:41:07', '2022-09-29 10:41:07'),
(89, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 3', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:41:07', '2022-09-29 10:41:07'),
(90, 'Update Transfer Production', 'Update Transfer Produksi - X.KAY.EFT.1 - 1', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:41:23', '2022-09-29 10:41:23'),
(91, 'Save Cracking', 'Simpan Cracking - X.KAY.EFT.1 - 1', 'success', 'plus', 1, 6, 6, '2022-09-29 10:41:23', '2022-09-29 10:41:23'),
(92, 'Update Transfer Production', 'Update Transfer Produksi - X.KAY.EFT.1 - 2', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:41:33', '2022-09-29 10:41:33'),
(93, 'Save Cracking', 'Simpan Cracking - X.KAY.EFT.1 - 2', 'success', 'plus', 1, 6, 6, '2022-09-29 10:41:33', '2022-09-29 10:41:33'),
(94, 'Update Transfer Production', 'Update Transfer Produksi - X.KAY.EFT.1 - 3', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:41:40', '2022-09-29 10:41:40'),
(95, 'Save Cracking', 'Simpan Cracking - X.KAY.EFT.1 - 3', 'success', 'plus', 1, 6, 6, '2022-09-29 10:41:40', '2022-09-29 10:41:40'),
(96, 'Add Transfer Production', 'Tambah Transfer Produksi. X.KAY.EFT.1 - 2022-09-29', 'success', 'plus', 1, 6, 6, '2022-09-29 10:41:49', '2022-09-29 10:41:49'),
(97, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 4', 'success', 'plus', 1, 6, 6, '2022-09-29 10:42:02', '2022-09-29 10:42:02'),
(98, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 4', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:42:02', '2022-09-29 10:42:02'),
(99, 'Delete Transfer Production', 'Hapus Transfer Produksi - X.KAY.EFT.1 - 4', 'danger', 'trash', 1, 6, 6, '2022-09-29 10:43:07', '2022-09-29 10:43:07'),
(100, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:43:07', '2022-09-29 10:43:07'),
(101, 'Delete Transfer Production', 'Hapus Transfer Produksi Berhasil - 2022-09-29', 'danger', 'trash', 1, 6, 6, '2022-09-29 10:43:13', '2022-09-29 10:43:13'),
(102, 'Save Cracking', 'Simpan Cracking Berhasil - X.KAY.EFT.1 - 1', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:43:25', '2022-09-29 10:43:25'),
(103, 'Save Cracking', 'Simpan Cracking Berhasil - X.KAY.EFT.1 - 2', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:43:29', '2022-09-29 10:43:29'),
(104, 'Save Cracking', 'Simpan Cracking Berhasil - X.KAY.EFT.1 - 3', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:43:39', '2022-09-29 10:43:39'),
(105, 'Add Raw Materials', 'Tambah Bahan Baku: OLV - Olive', 'success', 'plus', 1, 6, 6, '2022-09-29 10:47:19', '2022-09-29 10:47:19'),
(106, 'Add Supplier', 'Tambah Supplier: RZA - Reza', 'success', 'plus', 1, 6, 6, '2022-09-29 10:47:33', '2022-09-29 10:47:33'),
(107, 'Add Label', 'Tambah Label Berhasil - X.OLV.RZA.1', 'success', 'plus', 1, 6, 6, '2022-09-29 10:47:45', '2022-09-29 10:47:45'),
(108, 'Add Detail Label', 'Tambah Detail Label - X.OLV.RZA.1/1', 'success', 'plus', 1, 6, 6, '2022-09-29 10:47:51', '2022-09-29 10:47:51'),
(109, 'Update Detail Label', 'Update Detail Label - X.OLV.RZA.1/1', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:47:53', '2022-09-29 10:47:53'),
(110, 'Print Detail Label', 'Print Detail Label - X.OLV.RZA.1/1', 'info', 'printer-fill', 1, 6, 6, '2022-09-29 10:47:54', '2022-09-29 10:47:54'),
(111, 'Add Detail Label', 'Tambah Detail Label - X.OLV.RZA.1/2', 'success', 'plus', 1, 6, 6, '2022-09-29 10:47:56', '2022-09-29 10:47:56'),
(112, 'Update Detail Label', 'Update Detail Label - X.OLV.RZA.1/2', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:47:57', '2022-09-29 10:47:57'),
(113, 'Print Detail Label', 'Print Detail Label - X.OLV.RZA.1/2', 'info', 'printer-fill', 1, 6, 6, '2022-09-29 10:47:58', '2022-09-29 10:47:58'),
(114, 'Add Transfer Production', 'Tambah Transfer Produksi. X.OLV.RZA.1 - 2022-09-29', 'success', 'plus', 1, 6, 6, '2022-09-29 10:48:05', '2022-09-29 10:48:05'),
(115, 'Add Transfer Production', 'Tambah Transfer Produksi - X.OLV.RZA.1 - 1', 'success', 'plus', 1, 6, 6, '2022-09-29 10:48:23', '2022-09-29 10:48:23'),
(116, 'Update Label Detail', 'Update Label Detail - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:48:23', '2022-09-29 10:48:23'),
(117, 'Add Transfer Production', 'Tambah Transfer Produksi - X.OLV.RZA.1 - 2', 'success', 'plus', 1, 6, 6, '2022-09-29 10:48:26', '2022-09-29 10:48:26'),
(118, 'Update Label Detail', 'Update Label Detail - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:48:26', '2022-09-29 10:48:26'),
(119, 'Update Transfer Production', 'Update Transfer Produksi - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:48:31', '2022-09-29 10:48:31'),
(120, 'Save Cracking', 'Simpan Cracking - X.OLV.RZA.1 - 1', 'success', 'plus', 1, 6, 6, '2022-09-29 10:48:31', '2022-09-29 10:48:31'),
(121, 'Update Transfer Production', 'Update Transfer Produksi - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:48:34', '2022-09-29 10:48:34'),
(122, 'Save Cracking', 'Simpan Cracking - X.OLV.RZA.1 - 2', 'success', 'plus', 1, 6, 6, '2022-09-29 10:48:34', '2022-09-29 10:48:34'),
(123, 'Save Cracking', 'Simpan Cracking Berhasil - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:48:42', '2022-09-29 10:48:42'),
(124, 'Save Cracking', 'Simpan Cracking Berhasil - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:48:53', '2022-09-29 10:48:53'),
(125, 'Add Share Line', 'Tambah Share Line - X.KAY.EFT.1', 'success', 'plus', 1, 6, 6, '2022-09-29 10:50:51', '2022-09-29 10:50:51'),
(126, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.KAY.EFT.1 - 1 - Cloves Ss', 'success', 'plus', 1, 6, 6, '2022-09-29 10:51:10', '2022-09-29 10:51:10'),
(127, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.KAY.EFT.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-29 10:51:10', '2022-09-29 10:51:10'),
(128, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.KAY.EFT.1 - 1 - Cloves Ab', 'success', 'plus', 1, 6, 6, '2022-09-29 10:51:10', '2022-09-29 10:51:10'),
(129, 'Update Cracking', 'Update Cracking - X.KAY.EFT.1 - 1', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:51:10', '2022-09-29 10:51:10'),
(130, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:51:16', '2022-09-29 10:51:16'),
(131, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:51:19', '2022-09-29 10:51:19'),
(132, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:51:22', '2022-09-29 10:51:22'),
(133, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KAY.EFT.1 - 1 - Kulit Tempel', 'success', 'plus', 1, 6, 6, '2022-09-29 10:51:41', '2022-09-29 10:51:41'),
(134, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KAY.EFT.1 - 1 - JAMUR', 'success', 'plus', 1, 6, 6, '2022-09-29 10:51:41', '2022-09-29 10:51:41'),
(135, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KAY.EFT.1 - 1 - DEBU', 'success', 'plus', 1, 6, 6, '2022-09-29 10:51:41', '2022-09-29 10:51:41'),
(136, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KAY.EFT.1 - 1 - BWP', 'success', 'plus', 1, 6, 6, '2022-09-29 10:51:41', '2022-09-29 10:51:41'),
(137, 'Update Cracking', 'Update Cracking - X.KAY.EFT.1 - 1', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:51:41', '2022-09-29 10:51:41'),
(138, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Kulit Tempel', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:51:46', '2022-09-29 10:51:46'),
(139, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - JAMUR', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:51:48', '2022-09-29 10:51:48'),
(140, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - DEBU', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:51:50', '2022-09-29 10:51:50'),
(141, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - BWP', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:51:52', '2022-09-29 10:51:52'),
(142, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-29 10:52:04', '2022-09-29 10:52:04'),
(143, 'Update Cracking', 'Update Cracking - X.KAY.EFT.1 - 1', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:52:04', '2022-09-29 10:52:04'),
(144, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:52:09', '2022-09-29 10:52:09'),
(145, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.KAY.EFT.1 - 1 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-29 10:52:18', '2022-09-29 10:52:18'),
(146, 'Update Sorting Reject', 'Update Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:52:18', '2022-09-29 10:52:18'),
(147, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.KAY.EFT.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:52:26', '2022-09-29 10:52:26'),
(148, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.KAY.EFT.1 - 1 - Cloves Ss', 'success', 'plus', 1, 6, 6, '2022-09-29 10:52:45', '2022-09-29 10:52:45'),
(149, 'Update Reprocess', 'Update Reproses - X.KAY.EFT.1 - 1', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:52:45', '2022-09-29 10:52:45'),
(150, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:52:49', '2022-09-29 10:52:49'),
(151, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-29 10:53:05', '2022-09-29 10:53:05'),
(152, 'Update Cracking', 'Update Cracking - X.KAY.EFT.1 - 1', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:53:05', '2022-09-29 10:53:05'),
(153, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:53:11', '2022-09-29 10:53:11'),
(154, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.KAY.EFT.1 - 1 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-29 10:53:52', '2022-09-29 10:53:52'),
(155, 'Update Sorting Reject', 'Update Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:53:52', '2022-09-29 10:53:52'),
(156, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.KAY.EFT.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:53:57', '2022-09-29 10:53:57'),
(157, 'Update Sorting', 'Update Sortir - X.KAY.EFT.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:54:02', '2022-09-29 10:54:02'),
(158, 'Delete Reprocess', 'Delete Reproses - X.KAY.EFT.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 6, 6, '2022-09-29 10:54:02', '2022-09-29 10:54:02'),
(159, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.KAY.EFT.1 - 2 - Cloves Ss', 'success', 'plus', 1, 6, 6, '2022-09-29 10:59:33', '2022-09-29 10:59:33'),
(160, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.KAY.EFT.1 - 2 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-29 10:59:33', '2022-09-29 10:59:33'),
(161, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.KAY.EFT.1 - 2 - Cloves Ab', 'success', 'plus', 1, 6, 6, '2022-09-29 10:59:33', '2022-09-29 10:59:33'),
(162, 'Update Cracking', 'Update Cracking - X.KAY.EFT.1 - 2', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:59:33', '2022-09-29 10:59:33'),
(163, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 2 - Cloves Ab', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:59:38', '2022-09-29 10:59:38'),
(164, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 2 - Cloves Ss', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:59:43', '2022-09-29 10:59:43'),
(165, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 2 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-29 10:59:46', '2022-09-29 10:59:46'),
(166, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KAY.EFT.1 - 2 - Kulit Tempel', 'success', 'plus', 1, 6, 6, '2022-09-29 11:00:06', '2022-09-29 11:00:06'),
(167, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KAY.EFT.1 - 2 - JAMUR', 'success', 'plus', 1, 6, 6, '2022-09-29 11:00:06', '2022-09-29 11:00:06'),
(168, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KAY.EFT.1 - 2 - DEBU', 'success', 'plus', 1, 6, 6, '2022-09-29 11:00:06', '2022-09-29 11:00:06'),
(169, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KAY.EFT.1 - 2 - BWP', 'success', 'plus', 1, 6, 6, '2022-09-29 11:00:06', '2022-09-29 11:00:06'),
(170, 'Update Cracking', 'Update Cracking - X.KAY.EFT.1 - 2', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:00:06', '2022-09-29 11:00:06'),
(171, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 2 - Kulit Tempel', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:00:12', '2022-09-29 11:00:12'),
(172, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 2 - JAMUR', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:00:14', '2022-09-29 11:00:14'),
(173, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 2 - DEBU', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:00:16', '2022-09-29 11:00:16'),
(174, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 2 - BWP', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:00:22', '2022-09-29 11:00:22'),
(175, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KAY.EFT.1 - 2 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-29 11:00:29', '2022-09-29 11:00:29'),
(176, 'Update Cracking', 'Update Cracking - X.KAY.EFT.1 - 2', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:00:29', '2022-09-29 11:00:29'),
(177, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:00:38', '2022-09-29 11:00:38'),
(178, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.KAY.EFT.1 - 1 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-29 11:01:05', '2022-09-29 11:01:05'),
(179, 'Update Sorting Reject', 'Update Sortir Reject - X.KAY.EFT.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:01:05', '2022-09-29 11:01:05'),
(180, 'Update Sorting', 'Update Sortir - X.KAY.EFT.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:01:08', '2022-09-29 11:01:08'),
(181, 'Delete Reprocess', 'Delete Reproses - X.KAY.EFT.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 6, 6, '2022-09-29 11:01:08', '2022-09-29 11:01:08'),
(182, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.KAY.EFT.1 - 2 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-29 11:01:24', '2022-09-29 11:01:24'),
(183, 'Update Sorting Reject', 'Update Sortir Reject - X.KAY.EFT.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:01:24', '2022-09-29 11:01:24'),
(184, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.KAY.EFT.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:01:29', '2022-09-29 11:01:29'),
(185, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.KAY.EFT.1 - 2 - Cloves Ss', 'success', 'plus', 1, 6, 6, '2022-09-29 11:01:41', '2022-09-29 11:01:41'),
(186, 'Update Reprocess', 'Update Reproses - X.KAY.EFT.1 - 2', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:01:41', '2022-09-29 11:01:41'),
(187, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 2 - Cloves Ss', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:01:48', '2022-09-29 11:01:48'),
(188, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KAY.EFT.1 - 2 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-29 11:01:56', '2022-09-29 11:01:56'),
(189, 'Update Cracking', 'Update Cracking - X.KAY.EFT.1 - 2', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:01:56', '2022-09-29 11:01:56'),
(190, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:02:06', '2022-09-29 11:02:06'),
(191, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.KAY.EFT.1 - 2 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-29 11:02:17', '2022-09-29 11:02:17'),
(192, 'Update Sorting Reject', 'Update Sortir Reject - X.KAY.EFT.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:02:17', '2022-09-29 11:02:17'),
(193, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.KAY.EFT.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:02:21', '2022-09-29 11:02:21'),
(194, 'Update Sorting', 'Update Sortir - X.KAY.EFT.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:02:22', '2022-09-29 11:02:22'),
(195, 'Delete Reprocess', 'Delete Reproses - X.KAY.EFT.1 - 2 - Pala Utuh', 'danger', 'trash', 1, 6, 6, '2022-09-29 11:02:22', '2022-09-29 11:02:22'),
(196, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.KAY.EFT.1 - 3 - Cloves Ss', 'success', 'plus', 1, 6, 6, '2022-09-29 11:02:35', '2022-09-29 11:02:35'),
(197, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.KAY.EFT.1 - 3 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-29 11:02:35', '2022-09-29 11:02:35'),
(198, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.KAY.EFT.1 - 3 - Cloves Ab', 'success', 'plus', 1, 6, 6, '2022-09-29 11:02:35', '2022-09-29 11:02:35'),
(199, 'Update Cracking', 'Update Cracking - X.KAY.EFT.1 - 3', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:02:35', '2022-09-29 11:02:35'),
(200, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 3 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:02:42', '2022-09-29 11:02:42'),
(201, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 3 - Cloves Ab', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:02:45', '2022-09-29 11:02:45'),
(202, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KAY.EFT.1 - 3 - Cloves Ss', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:02:48', '2022-09-29 11:02:48'),
(203, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KAY.EFT.1 - 3 - Kulit Tempel', 'success', 'plus', 1, 6, 6, '2022-09-29 11:02:59', '2022-09-29 11:02:59'),
(204, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KAY.EFT.1 - 3 - JAMUR', 'success', 'plus', 1, 6, 6, '2022-09-29 11:02:59', '2022-09-29 11:02:59'),
(205, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KAY.EFT.1 - 3 - DEBU', 'success', 'plus', 1, 6, 6, '2022-09-29 11:02:59', '2022-09-29 11:02:59'),
(206, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KAY.EFT.1 - 3 - BWP', 'success', 'plus', 1, 6, 6, '2022-09-29 11:02:59', '2022-09-29 11:02:59'),
(207, 'Update Cracking', 'Update Cracking - X.KAY.EFT.1 - 3', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:02:59', '2022-09-29 11:02:59'),
(208, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 3 - Kulit Tempel', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:03:05', '2022-09-29 11:03:05'),
(209, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 3 - BWP', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:03:07', '2022-09-29 11:03:07'),
(210, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 3 - JAMUR', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:03:09', '2022-09-29 11:03:09'),
(211, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 3 - DEBU', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:03:11', '2022-09-29 11:03:11'),
(212, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KAY.EFT.1 - 3 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-29 11:03:18', '2022-09-29 11:03:18'),
(213, 'Update Cracking', 'Update Cracking - X.KAY.EFT.1 - 3', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:03:18', '2022-09-29 11:03:18'),
(214, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KAY.EFT.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:03:24', '2022-09-29 11:03:24'),
(215, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.KAY.EFT.1 - 3 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-29 11:03:40', '2022-09-29 11:03:40'),
(216, 'Update Sorting Reject', 'Update Sortir Reject - X.KAY.EFT.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:03:40', '2022-09-29 11:03:40'),
(217, 'Update Sorting', 'Update Sortir - X.KAY.EFT.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:03:47', '2022-09-29 11:03:47'),
(218, 'Delete Reprocess', 'Delete Reproses - X.KAY.EFT.1 - 3 - Pala Utuh', 'danger', 'trash', 1, 6, 6, '2022-09-29 11:03:47', '2022-09-29 11:03:47'),
(219, 'Add Cutting Finish', 'Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-29 11:05:27', '2022-09-29 11:05:27'),
(220, 'Add Cutting Finish', 'Tambah Cutting Finish - X.KAY.EFT.1 - 2 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-29 11:05:27', '2022-09-29 11:05:27'),
(221, 'Add Cutting Finish', 'Tambah Cutting Finish - X.KAY.EFT.1 - 3 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-29 11:05:27', '2022-09-29 11:05:27'),
(222, 'Update Sorting Finish', 'Update Sortir Finish - X.KAY.EFT.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:05:27', '2022-09-29 11:05:27'),
(223, 'Update Sorting Finish', 'Update Sortir Finish - X.KAY.EFT.1 - 2 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:05:27', '2022-09-29 11:05:27'),
(224, 'Update Sorting Finish', 'Update Sortir Finish - X.KAY.EFT.1 - 3 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:05:27', '2022-09-29 11:05:27'),
(225, 'Update Sorting', 'Update Sortir - X.KAY.EFT.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:05:29', '2022-09-29 11:05:29'),
(226, 'Delete Cutting', 'Delete Cutting - X.KAY.EFT.1 - 1 - Cloves Kulit', 'danger', 'trash', 1, 6, 6, '2022-09-29 11:05:29', '2022-09-29 11:05:29'),
(227, 'Update Sorting', 'Update Sortir - X.KAY.EFT.1 - 2 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:05:30', '2022-09-29 11:05:30'),
(228, 'Delete Cutting', 'Delete Cutting - X.KAY.EFT.1 - 2 - Cloves Kulit', 'danger', 'trash', 1, 6, 6, '2022-09-29 11:05:30', '2022-09-29 11:05:30'),
(229, 'Update Sorting', 'Update Sortir - X.KAY.EFT.1 - 3 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:05:31', '2022-09-29 11:05:31'),
(230, 'Delete Cutting', 'Delete Cutting - X.KAY.EFT.1 - 3 - Cloves Kulit', 'danger', 'trash', 1, 6, 6, '2022-09-29 11:05:31', '2022-09-29 11:05:31'),
(231, 'Add Cutting Finish', 'Tambah Cutting Finish - X.KAY.EFT.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-29 11:05:37', '2022-09-29 11:05:37'),
(232, 'Add Cutting Finish', 'Tambah Cutting Finish - X.KAY.EFT.1 - 2 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-29 11:05:37', '2022-09-29 11:05:37'),
(233, 'Add Cutting Finish', 'Tambah Cutting Finish - X.KAY.EFT.1 - 3 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-29 11:05:37', '2022-09-29 11:05:37'),
(234, 'Update Sorting Finish', 'Update Sortir Finish - X.KAY.EFT.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:05:37', '2022-09-29 11:05:37'),
(235, 'Update Sorting Finish', 'Update Sortir Finish - X.KAY.EFT.1 - 2 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:05:37', '2022-09-29 11:05:37'),
(236, 'Update Sorting Finish', 'Update Sortir Finish - X.KAY.EFT.1 - 3 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:05:37', '2022-09-29 11:05:37'),
(237, 'Save Cutting Finish', 'Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:05:44', '2022-09-29 11:05:44'),
(238, 'Save Cutting Finish', 'Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 2 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:05:49', '2022-09-29 11:05:49'),
(239, 'Save Cutting Finish', 'Simpan Cutting Finish Berhasil - X.KAY.EFT.1 - 3 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:05:53', '2022-09-29 11:05:53'),
(240, 'Add Cutting Reject', 'Tambah Cutting Reject - X.KAY.EFT.1 - 1 - BWP', 'success', 'plus', 1, 6, 6, '2022-09-29 11:06:08', '2022-09-29 11:06:08'),
(241, 'Add Cutting Reject', 'Tambah Cutting Reject - X.KAY.EFT.1 - 2 - BWP', 'success', 'plus', 1, 6, 6, '2022-09-29 11:06:08', '2022-09-29 11:06:08'),
(242, 'Add Cutting Reject', 'Tambah Cutting Reject - X.KAY.EFT.1 - 3 - BWP', 'success', 'plus', 1, 6, 6, '2022-09-29 11:06:08', '2022-09-29 11:06:08'),
(243, 'Update Sorting Reject', 'Update Sortir Reject - X.KAY.EFT.1 - 1 - BWP', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:06:08', '2022-09-29 11:06:08'),
(244, 'Update Sorting Reject', 'Update Sortir Reject - X.KAY.EFT.1 - 2 - BWP', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:06:08', '2022-09-29 11:06:08'),
(245, 'Update Sorting Reject', 'Update Sortir Reject - X.KAY.EFT.1 - 3 - BWP', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:06:08', '2022-09-29 11:06:08'),
(246, 'Save Cutting Reject', 'Simpan Cutting Reject Berhasil - X.KAY.EFT.1 - 1 - BWP', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:06:16', '2022-09-29 11:06:16'),
(247, 'Save Cutting Reject', 'Simpan Cutting Reject Berhasil - X.KAY.EFT.1 - 2 - BWP', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:06:18', '2022-09-29 11:06:18'),
(248, 'Save Cutting Reject', 'Simpan Cutting Reject Berhasil - X.KAY.EFT.1 - 3 - BWP', 'warning', 'edit', 1, 6, 6, '2022-09-29 11:06:20', '2022-09-29 11:06:20'),
(249, 'Logout', 'Logout berhasil', 'success', 'user-remove', 1, 6, 6, '2022-09-29 11:10:33', '2022-09-29 11:10:33');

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
(1, 'X.KAY.EFT.1', 'XKAYEFT1', 1000, '1', 4, 2, 1, 6, 6, '2022-09-29 10:25:50', '2022-09-29 10:25:50'),
(2, 'X.OLV.RZA.1', 'XOLVRZA1', 200, '1', 5, 3, 1, 6, 6, '2022-09-29 10:47:45', '2022-09-29 10:47:45');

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
(3, 1, 1, 98.00, 1.00, 97.00, 'X.KAY.EFT.1/1', 'XKAYEFT11', 1, 6, 6, '2022-09-29 10:34:37', '2022-09-29 10:40:36'),
(4, 1, 2, 98.00, 1.00, 97.00, 'X.KAY.EFT.1/2', 'XKAYEFT12', 1, 6, 6, '2022-09-29 10:34:43', '2022-09-29 10:40:39'),
(5, 1, 3, 98.00, 1.00, 97.00, 'X.KAY.EFT.1/3', 'XKAYEFT13', 1, 6, 6, '2022-09-29 10:34:48', '2022-09-29 10:41:07'),
(6, 1, 4, 98.00, 1.00, 97.00, 'X.KAY.EFT.1/4', 'XKAYEFT14', 0, 6, 6, '2022-09-29 10:34:53', '2022-09-29 10:43:07'),
(7, 1, 5, 98.00, 1.00, 97.00, 'X.KAY.EFT.1/5', 'XKAYEFT15', 0, 6, 6, '2022-09-29 10:34:58', '2022-09-29 10:35:01'),
(8, 2, 1, 21.00, 1.00, 20.00, 'X.OLV.RZA.1/1', 'XOLVRZA11', 1, 6, 6, '2022-09-29 10:47:51', '2022-09-29 10:48:23'),
(9, 2, 2, 21.00, 1.00, 20.00, 'X.OLV.RZA.1/2', 'XOLVRZA12', 1, 6, 6, '2022-09-29 10:47:56', '2022-09-29 10:48:26');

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
(1, 'A', 1, 6, 6, '2022-09-29 10:25:13', '2022-09-29 10:25:13'),
(2, 'B', 1, 6, 6, '2022-09-29 10:25:15', '2022-09-29 10:25:15');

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
(1, 'Supervisor', 'SUP', 'Kedatangan Bahan Baku,Transfer Produksi,Cracking', 1, 1, 1, '2022-09-28 07:03:57', '2022-09-28 07:03:57'),
(2, 'Super Admin', 'SA', 'Kedatangan Bahan Baku,Transfer Produksi,Cracking', 1, 1, 1, '2022-09-28 07:03:57', '2022-09-28 07:03:57'),
(3, 'Finance', 'FIN', 'Kedatangan Bahan Baku', 1, 1, 1, '2022-09-28 07:03:57', '2022-09-28 07:03:57');

-- --------------------------------------------------------

--
-- Table structure for table `methal_detectors`
--

CREATE TABLE `methal_detectors` (
  `id` bigint(20) UNSIGNED NOT NULL,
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
(34, '2022_09_07_204017_create_methal_detectors_table', 1),
(35, '2022_09_07_204123_create_rackings_table', 1),
(36, '2022_09_15_005059_create_ultraviolet_details_table', 1),
(37, '2022_09_15_005125_create_work_in_progress_details_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `pallet_productions`
--

CREATE TABLE `pallet_productions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pallet_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pallet_content` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `created_by` bigint(20) DEFAULT NULL,
  `updated_by` bigint(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pallet_productions`
--

INSERT INTO `pallet_productions` (`id`, `pallet_code`, `pallet_content`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'P/1', 0, 1, 6, 6, '2022-09-29 10:24:16', '2022-09-29 10:24:16'),
(2, 'P/2', 0, 1, 6, 6, '2022-09-29 10:24:20', '2022-09-29 10:24:20');

-- --------------------------------------------------------

--
-- Table structure for table `pallet_warehouses`
--

CREATE TABLE `pallet_warehouses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(5, '2022-09-29', 1, 3, 3, 1, 6, 6, '2022-09-29 10:40:21', '2022-09-29 10:40:51'),
(7, '2022-09-29', 2, 3, 2, 1, 6, 6, '2022-09-29 10:48:05', '2022-09-29 10:48:05');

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
(1, 5, 1, 1, 97.00, 1.00, 97.00, 96.00, 1.00, 1, 6, 6, '2022-09-29 10:40:36', '2022-09-29 10:41:23'),
(2, 5, 1, 2, 97.00, 1.00, 97.00, 96.00, 1.00, 1, 6, 6, '2022-09-29 10:40:39', '2022-09-29 10:41:33'),
(4, 5, 1, 3, 97.00, 1.00, 97.00, 96.00, 1.00, 1, 6, 6, '2022-09-29 10:41:07', '2022-09-29 10:41:40'),
(6, 7, 2, 1, 20.00, 1.00, 20.00, 19.00, 1.00, 1, 6, 6, '2022-09-29 10:48:23', '2022-09-29 10:48:31'),
(7, 7, 2, 2, 20.00, 1.00, 20.00, 19.00, 1.00, 1, 6, 6, '2022-09-29 10:48:26', '2022-09-29 10:48:34');

-- --------------------------------------------------------

--
-- Table structure for table `rackings`
--

CREATE TABLE `rackings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `rapid_tests`
--

CREATE TABLE `rapid_tests` (
  `id` bigint(20) UNSIGNED NOT NULL,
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
(4, 1, 'KAY', 'Kayu', 'Cloves Ss,Cloves Kulit,Cloves Ab,Pala Utuh,Kulit Tempel,JAMUR,DEBU,BWP', 1, 6, 6, '2022-09-29 10:23:53', '2022-09-29 10:23:53'),
(5, 2, 'OLV', 'Olive', 'Cloves Ss,Cloves Ab,Cloves Kulit', 1, 6, 6, '2022-09-29 10:47:19', '2022-09-29 10:47:19');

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

--
-- Dumping data for table `reprocesses`
--

INSERT INTO `reprocesses` (`id`, `id_production`, `id_label`, `id_share_line`, `no_bagian`, `no_urut`, `produk_bahan_baku`, `berat_bruto_reproses`, `berat_keranjang_reproses`, `berat_netto_reproses`, `susut_reproses`, `total_reproses`, `transfer_finish_sorting`, `transfer_reject_sorting`, `status_sorting`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 5, 1, 1, 1, 1, 'Pala Utuh', 40.00, 1.00, 39.00, 1.00, 1, 1, 0, 0, 2, 6, 6, '2022-09-29 10:52:18', '2022-09-29 10:52:45'),
(4, 5, 1, 1, 2, 1, 'Pala Utuh', 40.00, 1.00, 39.00, 1.00, 1, 1, 0, 0, 2, 6, 6, '2022-09-29 11:01:24', '2022-09-29 11:01:41');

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
(3, 1.00, 1, 6, 6, '2022-09-29 10:24:10', '2022-09-29 10:24:10'),
(4, 2.00, 1, 6, 6, '2022-09-29 10:26:44', '2022-09-29 10:26:44');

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
(1, 5, 1, 'A', 1, '2,3', 6, 3, 1, 6, 6, '2022-09-29 10:50:51', '2022-09-29 10:50:51');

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
(3, 'Shift 1', '08:00:00', '10:00:00', 1, 6, 6, '2022-09-29 10:24:59', '2022-09-29 10:24:59'),
(4, 'Shift 2', '11:00:00', '13:00:00', 1, 6, 6, '2022-09-29 10:25:08', '2022-09-29 10:25:08');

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
(1, 5, 1, 1, 1, 1, 'Cloves Ss', 16.00, 1.00, 15.00, 5.00, 0, 1, 0, 6, 6, '2022-09-29 10:51:10', '2022-09-29 10:53:11'),
(2, 5, 1, 1, 1, 2, 'Cloves Kulit', 16.00, 1.00, 15.00, 5.00, 0, 1, 1, 6, 6, '2022-09-29 10:51:10', '2022-09-29 11:05:37'),
(3, 5, 1, 1, 1, 3, 'Cloves Ab', 16.00, 1.00, 15.00, 5.00, 0, 1, 0, 6, 6, '2022-09-29 10:51:10', '2022-09-29 10:53:11'),
(4, 5, 1, 1, 1, 1, 'Kulit Tempel', 2.00, 1.00, 1.00, 5.00, 0, 0, 0, 6, 6, '2022-09-29 10:51:41', '2022-09-29 10:53:11'),
(5, 5, 1, 1, 1, 2, 'JAMUR', 2.00, 1.00, 1.00, 5.00, 0, 0, 0, 6, 6, '2022-09-29 10:51:41', '2022-09-29 10:53:11'),
(6, 5, 1, 1, 1, 3, 'DEBU', 2.00, 1.00, 1.00, 5.00, 0, 0, 0, 6, 6, '2022-09-29 10:51:41', '2022-09-29 10:53:11'),
(7, 5, 1, 1, 1, 4, 'BWP', 6.00, 1.00, 5.00, 5.00, 0, 0, 1, 6, 6, '2022-09-29 10:51:41', '2022-09-29 11:06:08'),
(8, 5, 1, 1, 1, 1, 'Pala Utuh', 41.00, 1.00, 40.00, 5.00, 0, 0, 2, 6, 6, '2022-09-29 10:52:04', '2022-09-29 10:53:11'),
(9, 5, 1, 1, 1, 1, 'Cloves Ss', 21.00, 1.00, 20.00, 5.00, 1, 1, 0, 6, 6, '2022-09-29 10:52:45', '2022-09-29 10:53:11'),
(10, 5, 1, 1, 1, 1, 'Pala Utuh', 18.00, 1.00, 17.00, 5.00, 1, 0, 2, 6, 6, '2022-09-29 10:53:05', '2022-09-29 11:01:05'),
(11, 5, 1, 1, 2, 1, 'Cloves Ss', 16.00, 1.00, 15.00, 6.00, 0, 1, 0, 6, 6, '2022-09-29 10:59:33', '2022-09-29 11:02:06'),
(12, 5, 1, 1, 2, 2, 'Cloves Kulit', 16.00, 1.00, 15.00, 6.00, 0, 1, 1, 6, 6, '2022-09-29 10:59:33', '2022-09-29 11:05:37'),
(13, 5, 1, 1, 2, 3, 'Cloves Ab', 16.00, 1.00, 15.00, 6.00, 0, 1, 0, 6, 6, '2022-09-29 10:59:33', '2022-09-29 11:02:06'),
(14, 5, 1, 1, 2, 1, 'Kulit Tempel', 2.00, 1.00, 1.00, 6.00, 0, 0, 0, 6, 6, '2022-09-29 11:00:06', '2022-09-29 11:02:06'),
(15, 5, 1, 1, 2, 2, 'JAMUR', 2.00, 1.00, 1.00, 6.00, 0, 0, 0, 6, 6, '2022-09-29 11:00:06', '2022-09-29 11:02:06'),
(16, 5, 1, 1, 2, 3, 'DEBU', 2.00, 1.00, 1.00, 6.00, 0, 0, 0, 6, 6, '2022-09-29 11:00:06', '2022-09-29 11:02:06'),
(17, 5, 1, 1, 2, 4, 'BWP', 5.00, 1.00, 4.00, 6.00, 0, 0, 1, 6, 6, '2022-09-29 11:00:06', '2022-09-29 11:06:08'),
(18, 5, 1, 1, 2, 1, 'Pala Utuh', 41.00, 1.00, 40.00, 6.00, 0, 0, 2, 6, 6, '2022-09-29 11:00:29', '2022-09-29 11:02:06'),
(19, 5, 1, 1, 2, 1, 'Cloves Ss', 21.00, 1.00, 20.00, 6.00, 1, 1, 0, 6, 6, '2022-09-29 11:01:41', '2022-09-29 11:02:06'),
(20, 5, 1, 1, 2, 1, 'Pala Utuh', 18.00, 1.00, 17.00, 6.00, 1, 0, 2, 6, 6, '2022-09-29 11:01:56', '2022-09-29 11:02:17'),
(21, 5, 1, 1, 3, 1, 'Cloves Ss', 16.00, 1.00, 15.00, 3.00, 0, 1, 0, 6, 6, '2022-09-29 11:02:35', '2022-09-29 11:03:24'),
(22, 5, 1, 1, 3, 2, 'Cloves Kulit', 16.00, 1.00, 15.00, 3.00, 0, 1, 1, 6, 6, '2022-09-29 11:02:35', '2022-09-29 11:05:37'),
(23, 5, 1, 1, 3, 3, 'Cloves Ab', 16.00, 1.00, 15.00, 3.00, 0, 1, 0, 6, 6, '2022-09-29 11:02:35', '2022-09-29 11:03:24'),
(24, 5, 1, 1, 3, 1, 'Kulit Tempel', 2.00, 1.00, 1.00, 3.00, 0, 0, 0, 6, 6, '2022-09-29 11:02:59', '2022-09-29 11:03:24'),
(25, 5, 1, 1, 3, 2, 'JAMUR', 2.00, 1.00, 1.00, 3.00, 0, 0, 0, 6, 6, '2022-09-29 11:02:59', '2022-09-29 11:03:24'),
(26, 5, 1, 1, 3, 3, 'DEBU', 2.00, 1.00, 1.00, 3.00, 0, 0, 0, 6, 6, '2022-09-29 11:02:59', '2022-09-29 11:03:24'),
(27, 5, 1, 1, 3, 4, 'BWP', 6.00, 1.00, 5.00, 3.00, 0, 0, 1, 6, 6, '2022-09-29 11:02:59', '2022-09-29 11:06:08'),
(28, 5, 1, 1, 3, 1, 'Pala Utuh', 40.00, 1.00, 39.00, 3.00, 0, 0, 2, 6, 6, '2022-09-29 11:03:18', '2022-09-29 11:03:40');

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
(2, 'Elfath', 'EFT', 1, 1, 6, 6, '2022-09-29 10:25:31', '2022-09-29 10:25:41'),
(3, 'Reza', 'RZA', 2, 1, 6, 6, '2022-09-29 10:47:33', '2022-09-29 10:47:33');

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
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ultraviolet_details`
--

CREATE TABLE `ultraviolet_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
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
(1, 'Administrator', NULL, NULL, NULL, 1, 'SA', 'administrator@gmail.com', NULL, '$2y$10$gMAhgG.CXJfjI5DbxJq0ku8Q/s7AiGUjRYwPVoPv8T7iI.hTUA8bG', NULL, NULL, NULL, 1, 1, NULL, '2022-09-28 07:03:55', '2022-09-28 07:03:55'),
(2, 'Developer', NULL, NULL, NULL, 1, 'SA', 'developer@gmail.com', NULL, '$2y$10$PdfBmhSVofeabhGxWd/gi.r3CDAQxiKhY9AvqRm8YOUCqum2zhJ4K', NULL, NULL, NULL, 2, 2, NULL, '2022-09-28 07:03:55', '2022-09-28 07:03:55'),
(3, 'Programmer', NULL, NULL, NULL, 1, 'SA', 'programmer@gmail.com', NULL, '$2y$10$wcZ6lBRYNJvfHQPlaYQ0je2wDMjCxfWC4zJw52DD0RII54L9Fmhia', NULL, NULL, NULL, 3, 3, NULL, '2022-09-28 07:03:55', '2022-09-28 07:03:55'),
(4, 'User', NULL, NULL, NULL, 0, 'FIN', 'user@gmail.com', NULL, '$2y$10$aO8hbFxoAnymKvhWopx5V.op0m5UkTfwehpCxLySd6g83bUpuooCy', NULL, NULL, NULL, 4, 4, NULL, '2022-09-28 07:03:56', '2022-09-28 07:03:56'),
(5, 'Akbar Bintang Mahendra', NULL, NULL, NULL, 1, 'SA', 'akbarbintangmahendra@gmail.com', NULL, '$2y$10$2qP5wT/qk2rmT0yqpVJ.Ye1I0MPB5axqLMvqMlVx8rwyo5i2NUyhm', NULL, NULL, NULL, 5, 5, NULL, '2022-09-28 07:03:56', '2022-09-28 07:03:56'),
(6, 'Robert', NULL, NULL, NULL, 1, 'FIN', 'robert@gmail.com', NULL, '$2y$10$xIDLlCiXZfahvN4sl/HdH.yvHHMQQ.0WxhfVmzMQW6JfwSFGlk.a6', NULL, NULL, NULL, 6, 1, NULL, '2022-09-29 10:21:47', '2022-09-29 10:22:03');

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
  `id_ultraviolet` bigint(20) NOT NULL,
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
  `no_bagian` int(11) NOT NULL,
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
-- Indexes for table `methal_detectors`
--
ALTER TABLE `methal_detectors`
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
-- Indexes for table `rapid_tests`
--
ALTER TABLE `rapid_tests`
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
-- Indexes for table `ultraviolet_details`
--
ALTER TABLE `ultraviolet_details`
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
-- AUTO_INCREMENT for table `crackings`
--
ALTER TABLE `crackings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `cuttings`
--
ALTER TABLE `cuttings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `histories`
--
ALTER TABLE `histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=250;

--
-- AUTO_INCREMENT for table `labels`
--
ALTER TABLE `labels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `label_details`
--
ALTER TABLE `label_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `lines`
--
ALTER TABLE `lines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `menu_accesses`
--
ALTER TABLE `menu_accesses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `methal_detectors`
--
ALTER TABLE `methal_detectors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `pallet_productions`
--
ALTER TABLE `pallet_productions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pallet_warehouses`
--
ALTER TABLE `pallet_warehouses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pre_crackings`
--
ALTER TABLE `pre_crackings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `productions`
--
ALTER TABLE `productions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `production_details`
--
ALTER TABLE `production_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `rackings`
--
ALTER TABLE `rackings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rapid_tests`
--
ALTER TABLE `rapid_tests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `raw_materials`
--
ALTER TABLE `raw_materials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reprocesses`
--
ALTER TABLE `reprocesses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `sack_weights`
--
ALTER TABLE `sack_weights`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `share_lines`
--
ALTER TABLE `share_lines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `shifts`
--
ALTER TABLE `shifts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `sortings`
--
ALTER TABLE `sortings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ultraviolet_details`
--
ALTER TABLE `ultraviolet_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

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
