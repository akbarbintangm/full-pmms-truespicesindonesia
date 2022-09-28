-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 28, 2022 at 09:01 AM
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
(1, 1, 1, 1, 0.00, 0.00, 97.00, 1.00, 96.00, 95.00, 0.00, 1.00, '0', '0', 1, 6, 1, '2022-09-27 16:15:36', '2022-09-27 21:20:01'),
(2, 1, 1, 2, 0.00, 0.00, 97.00, 1.00, 96.00, 95.00, 0.00, 1.00, '0', '0', 1, 6, 1, '2022-09-27 16:15:39', '2022-09-27 21:21:46'),
(3, 1, 1, 3, 0.00, 0.00, 97.00, 1.00, 96.00, 95.00, 0.00, 1.00, '0', '0', 1, 6, 1, '2022-09-27 16:15:42', '2022-09-27 21:27:38'),
(4, 1, 1, 4, 0.00, 0.00, 97.00, 1.00, 96.00, 95.00, 0.00, 1.00, '0', '0', 1, 6, 1, '2022-09-27 16:15:46', '2022-09-27 21:37:22'),
(5, 1, 1, 5, 0.00, 0.00, 97.00, 1.00, 96.00, 95.00, 0.00, 1.00, '0', '0', 0, 6, 1, '2022-09-27 16:15:49', '2022-09-27 20:51:22'),
(6, 1, 1, 6, 0.00, 0.00, 97.00, 1.00, 96.00, 95.00, 0.00, 1.00, '0', '0', 1, 6, 1, '2022-09-27 16:15:51', '2022-09-27 20:27:41'),
(7, 1, 1, 7, 0.00, 0.00, 97.00, 1.00, 96.00, 95.00, 0.00, 1.00, '0', '0', 0, 6, 1, '2022-09-27 16:15:53', '2022-09-27 19:00:45');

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
(1, 'Register', 'Pendaftaran Akun berhasil', 'success', 'user-add', 1, 1, 1, '2022-09-27 08:56:22', '2022-09-27 08:56:22'),
(2, 'Confirm User', 'Akun Anda Terkonfirmasi', 'success', 'user-add', 1, 1, 1, '2022-09-27 08:56:22', '2022-09-27 08:56:22'),
(3, 'Register', 'Pendaftaran Akun berhasil', 'success', 'user-add', 1, 2, 2, '2022-09-27 08:56:22', '2022-09-27 08:56:22'),
(4, 'Confirm User', 'Akun Anda Terkonfirmasi', 'success', 'user-add', 1, 2, 2, '2022-09-27 08:56:22', '2022-09-27 08:56:22'),
(5, 'Register', 'Pendaftaran Akun berhasil', 'success', 'user-add', 1, 3, 3, '2022-09-27 08:56:22', '2022-09-27 08:56:22'),
(6, 'Confirm User', 'Akun Anda Terkonfirmasi', 'success', 'user-add', 1, 3, 3, '2022-09-27 08:56:22', '2022-09-27 08:56:22'),
(7, 'Register', 'Pendaftaran Akun berhasil', 'success', 'user-add', 1, 4, 4, '2022-09-27 08:56:22', '2022-09-27 08:56:22'),
(8, 'Unconfirm User', 'Akun Anda belum diverifikasi', 'danger', 'user-remove', 1, 4, 4, '2022-09-27 08:56:22', '2022-09-27 08:56:22'),
(9, 'Register', 'Pendaftaran Akun berhasil', 'success', 'user-add', 1, 5, 5, '2022-09-27 08:56:22', '2022-09-27 08:56:22'),
(10, 'Confirm User', 'Akun Anda Terkonfirmasi', 'success', 'user-add', 1, 5, 5, '2022-09-27 08:56:22', '2022-09-27 08:56:22'),
(11, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2022-09-27 15:58:44', '2022-09-27 15:58:44'),
(12, 'Logout', 'Logout berhasil', 'success', 'user-remove', 1, 1, 1, '2022-09-27 15:59:11', '2022-09-27 15:59:11'),
(13, 'Register', 'Pendaftaran Akun berhasil', 'success', 'user-add', 1, 6, 6, '2022-09-27 15:59:30', '2022-09-27 15:59:30'),
(14, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2022-09-27 15:59:33', '2022-09-27 15:59:33'),
(15, 'Confirm User', 'Konfirmasi User bernad@gmail.com', 'success', 'user-check', 1, 1, 1, '2022-09-27 15:59:38', '2022-09-27 15:59:38'),
(16, 'Confirm User', 'Akun Anda Terkonfirmasi', 'success', 'user-check', 1, 6, 6, '2022-09-27 15:59:38', '2022-09-27 15:59:38'),
(17, 'Logout', 'Logout berhasil', 'success', 'user-remove', 1, 1, 1, '2022-09-27 15:59:42', '2022-09-27 15:59:42'),
(18, 'Login', 'Login berhasil', 'success', 'user-check', 1, 6, 6, '2022-09-27 15:59:51', '2022-09-27 15:59:51'),
(19, 'Add Raw Materials', 'Tambah Bahan Baku: OLV - Olive', 'success', 'plus', 1, 6, 6, '2022-09-27 16:00:33', '2022-09-27 16:00:33'),
(20, 'Add Sack Weight', 'Tambah Berat Sak - 1 Kg', 'success', 'plus', 1, 6, 6, '2022-09-27 16:00:41', '2022-09-27 16:00:41'),
(21, 'Add Pallet Production', 'Tambah Pallet pada P/1', 'success', 'plus', 1, 6, 6, '2022-09-27 16:00:47', '2022-09-27 16:00:47'),
(22, 'Add Pallet Production', 'Tambah Pallet pada P/2', 'success', 'plus', 1, 6, 6, '2022-09-27 16:00:49', '2022-09-27 16:00:49'),
(23, 'Add Shift', 'Tambah Shift 1, dengan Jam Kerja: 07:00 - 10:00', 'success', 'plus', 1, 6, 6, '2022-09-27 16:01:02', '2022-09-27 16:01:02'),
(24, 'Add Shift', 'Tambah Shift 2, dengan Jam Kerja: 12:00 - 16:00', 'success', 'plus', 1, 6, 6, '2022-09-27 16:01:08', '2022-09-27 16:01:08'),
(25, 'Add Shift', 'Tambah Shift 3, dengan Jam Kerja: 18:00 - 21:00', 'success', 'plus', 1, 6, 6, '2022-09-27 16:01:17', '2022-09-27 16:01:17'),
(26, 'Add Lines', 'Tambah Line A', 'success', 'plus', 1, 6, 6, '2022-09-27 16:01:22', '2022-09-27 16:01:22'),
(27, 'Logout', 'Logout berhasil', 'success', 'user-remove', 1, 6, 6, '2022-09-27 16:09:21', '2022-09-27 16:09:21'),
(28, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2022-09-27 16:09:29', '2022-09-27 16:09:29'),
(29, 'Logout', 'Logout berhasil', 'success', 'user-remove', 1, 1, 1, '2022-09-27 16:09:35', '2022-09-27 16:09:35'),
(30, 'Login', 'Login berhasil', 'success', 'user-check', 1, 6, 6, '2022-09-27 16:09:42', '2022-09-27 16:09:42'),
(31, 'Add Lines', 'Tambah Line B', 'success', 'plus', 1, 6, 6, '2022-09-27 16:09:55', '2022-09-27 16:09:55'),
(32, 'Add Lines', 'Tambah Line C', 'success', 'plus', 1, 6, 6, '2022-09-27 16:09:58', '2022-09-27 16:09:58'),
(33, 'Add Lines', 'Tambah Line D', 'success', 'plus', 1, 6, 6, '2022-09-27 16:10:03', '2022-09-27 16:10:03'),
(34, 'Add Supplier', 'Tambah Supplier: RZA - Reza', 'success', 'plus', 1, 6, 6, '2022-09-27 16:10:32', '2022-09-27 16:10:32'),
(35, 'Add Label', 'Tambah Label Berhasil - X.OLV.RZA.1', 'success', 'plus', 1, 6, 6, '2022-09-27 16:10:41', '2022-09-27 16:10:41'),
(36, 'Add Sack Weight', 'Tambah Berat Sak - 0.5 Kg', 'success', 'plus', 1, 6, 6, '2022-09-27 16:10:50', '2022-09-27 16:10:50'),
(37, 'Add Detail Label', 'Tambah Detail Label - X.OLV.RZA.1/1', 'success', 'plus', 1, 6, 6, '2022-09-27 16:10:53', '2022-09-27 16:10:53'),
(38, 'Delete Detail Label', 'Delete Detail Label - X.OLV.RZA.1', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:10:59', '2022-09-27 16:10:59'),
(39, 'Add Detail Label', 'Tambah Detail Label - X.OLV.RZA.1/1', 'success', 'plus', 1, 6, 6, '2022-09-27 16:11:03', '2022-09-27 16:11:03'),
(40, 'Update Detail Label', 'Update Detail Label - X.OLV.RZA.1/1', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:11:09', '2022-09-27 16:11:09'),
(41, 'Print Detail Label', 'Print Detail Label - X.OLV.RZA.1/1', 'info', 'printer-fill', 1, 6, 6, '2022-09-27 16:11:09', '2022-09-27 16:11:09'),
(42, 'Add Detail Label', 'Tambah Detail Label - X.OLV.RZA.1/2', 'success', 'plus', 1, 6, 6, '2022-09-27 16:11:12', '2022-09-27 16:11:12'),
(43, 'Update Detail Label', 'Update Detail Label - X.OLV.RZA.1/2', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:11:15', '2022-09-27 16:11:15'),
(44, 'Print Detail Label', 'Print Detail Label - X.OLV.RZA.1/2', 'info', 'printer-fill', 1, 6, 6, '2022-09-27 16:11:15', '2022-09-27 16:11:15'),
(45, 'Add Detail Label', 'Tambah Detail Label - X.OLV.RZA.1/3', 'success', 'plus', 1, 6, 6, '2022-09-27 16:11:18', '2022-09-27 16:11:18'),
(46, 'Update Detail Label', 'Update Detail Label - X.OLV.RZA.1/3', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:11:22', '2022-09-27 16:11:22'),
(47, 'Print Detail Label', 'Print Detail Label - X.OLV.RZA.1/3', 'info', 'printer-fill', 1, 6, 6, '2022-09-27 16:11:22', '2022-09-27 16:11:22'),
(48, 'Add Detail Label', 'Tambah Detail Label - X.OLV.RZA.1/4', 'success', 'plus', 1, 6, 6, '2022-09-27 16:11:25', '2022-09-27 16:11:25'),
(49, 'Update Detail Label', 'Update Detail Label - X.OLV.RZA.1/4', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:11:28', '2022-09-27 16:11:28'),
(50, 'Print Detail Label', 'Print Detail Label - X.OLV.RZA.1/4', 'info', 'printer-fill', 1, 6, 6, '2022-09-27 16:11:28', '2022-09-27 16:11:28'),
(51, 'Add Detail Label', 'Tambah Detail Label - X.OLV.RZA.1/5', 'success', 'plus', 1, 6, 6, '2022-09-27 16:11:31', '2022-09-27 16:11:31'),
(52, 'Update Detail Label', 'Update Detail Label - X.OLV.RZA.1/5', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:11:35', '2022-09-27 16:11:35'),
(53, 'Print Detail Label', 'Print Detail Label - X.OLV.RZA.1/5', 'info', 'printer-fill', 1, 6, 6, '2022-09-27 16:11:35', '2022-09-27 16:11:35'),
(54, 'Add Detail Label', 'Tambah Detail Label - X.OLV.RZA.1/6', 'success', 'plus', 1, 6, 6, '2022-09-27 16:11:38', '2022-09-27 16:11:38'),
(55, 'Update Detail Label', 'Update Detail Label - X.OLV.RZA.1/6', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:11:41', '2022-09-27 16:11:41'),
(56, 'Print Detail Label', 'Print Detail Label - X.OLV.RZA.1/6', 'info', 'printer-fill', 1, 6, 6, '2022-09-27 16:11:41', '2022-09-27 16:11:41'),
(57, 'Add Detail Label', 'Tambah Detail Label - X.OLV.RZA.1/7', 'success', 'plus', 1, 6, 6, '2022-09-27 16:11:43', '2022-09-27 16:11:43'),
(58, 'Update Detail Label', 'Update Detail Label - X.OLV.RZA.1/7', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:11:47', '2022-09-27 16:11:47'),
(59, 'Print Detail Label', 'Print Detail Label - X.OLV.RZA.1/7', 'info', 'printer-fill', 1, 6, 6, '2022-09-27 16:11:47', '2022-09-27 16:11:47'),
(60, 'Add Transfer Production', 'Tambah Transfer Produksi. X.OLV.RZA.1 - 2022-09-27', 'success', 'plus', 1, 6, 6, '2022-09-27 16:12:04', '2022-09-27 16:12:04'),
(61, 'Add Transfer Production', 'Tambah Transfer Produksi - X.OLV.RZA.1 - 1', 'success', 'plus', 1, 6, 6, '2022-09-27 16:14:52', '2022-09-27 16:14:52'),
(62, 'Update Label Detail', 'Update Label Detail - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:14:52', '2022-09-27 16:14:52'),
(63, 'Add Transfer Production', 'Tambah Transfer Produksi - X.OLV.RZA.1 - 2', 'success', 'plus', 1, 6, 6, '2022-09-27 16:14:53', '2022-09-27 16:14:53'),
(64, 'Update Label Detail', 'Update Label Detail - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:14:53', '2022-09-27 16:14:53'),
(65, 'Add Transfer Production', 'Tambah Transfer Produksi - X.OLV.RZA.1 - 3', 'success', 'plus', 1, 6, 6, '2022-09-27 16:14:55', '2022-09-27 16:14:55'),
(66, 'Update Label Detail', 'Update Label Detail - X.OLV.RZA.1 - 3', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:14:55', '2022-09-27 16:14:55'),
(67, 'Add Transfer Production', 'Tambah Transfer Produksi - X.OLV.RZA.1 - 4', 'success', 'plus', 1, 6, 6, '2022-09-27 16:14:56', '2022-09-27 16:14:56'),
(68, 'Update Label Detail', 'Update Label Detail - X.OLV.RZA.1 - 4', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:14:56', '2022-09-27 16:14:56'),
(69, 'Add Transfer Production', 'Tambah Transfer Produksi - X.OLV.RZA.1 - 5', 'success', 'plus', 1, 6, 6, '2022-09-27 16:14:57', '2022-09-27 16:14:57'),
(70, 'Update Label Detail', 'Update Label Detail - X.OLV.RZA.1 - 5', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:14:57', '2022-09-27 16:14:57'),
(71, 'Add Transfer Production', 'Tambah Transfer Produksi - X.OLV.RZA.1 - 6', 'success', 'plus', 1, 6, 6, '2022-09-27 16:15:00', '2022-09-27 16:15:00'),
(72, 'Update Label Detail', 'Update Label Detail - X.OLV.RZA.1 - 6', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:15:00', '2022-09-27 16:15:00'),
(73, 'Add Demand', 'Tambah Permintaan 1 karung pada X.OLV.RZA.1', 'success', 'plus', 1, 6, 6, '2022-09-27 16:15:05', '2022-09-27 16:15:05'),
(74, 'Add Transfer Production', 'Tambah Transfer Produksi - X.OLV.RZA.1 - 7', 'success', 'plus', 1, 6, 6, '2022-09-27 16:15:09', '2022-09-27 16:15:09'),
(75, 'Update Label Detail', 'Update Label Detail - X.OLV.RZA.1 - 7', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:15:09', '2022-09-27 16:15:09'),
(76, 'Update Transfer Production', 'Update Transfer Produksi - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:15:36', '2022-09-27 16:15:36'),
(77, 'Save Cracking', 'Simpan Cracking - X.OLV.RZA.1 - 1', 'success', 'plus', 1, 6, 6, '2022-09-27 16:15:36', '2022-09-27 16:15:36'),
(78, 'Update Transfer Production', 'Update Transfer Produksi - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:15:39', '2022-09-27 16:15:39'),
(79, 'Save Cracking', 'Simpan Cracking - X.OLV.RZA.1 - 2', 'success', 'plus', 1, 6, 6, '2022-09-27 16:15:39', '2022-09-27 16:15:39'),
(80, 'Update Transfer Production', 'Update Transfer Produksi - X.OLV.RZA.1 - 3', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:15:42', '2022-09-27 16:15:42'),
(81, 'Save Cracking', 'Simpan Cracking - X.OLV.RZA.1 - 3', 'success', 'plus', 1, 6, 6, '2022-09-27 16:15:42', '2022-09-27 16:15:42'),
(82, 'Update Transfer Production', 'Update Transfer Produksi - X.OLV.RZA.1 - 4', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:15:46', '2022-09-27 16:15:46'),
(83, 'Save Cracking', 'Simpan Cracking - X.OLV.RZA.1 - 4', 'success', 'plus', 1, 6, 6, '2022-09-27 16:15:46', '2022-09-27 16:15:46'),
(84, 'Update Transfer Production', 'Update Transfer Produksi - X.OLV.RZA.1 - 5', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:15:49', '2022-09-27 16:15:49'),
(85, 'Save Cracking', 'Simpan Cracking - X.OLV.RZA.1 - 5', 'success', 'plus', 1, 6, 6, '2022-09-27 16:15:49', '2022-09-27 16:15:49'),
(86, 'Update Transfer Production', 'Update Transfer Produksi - X.OLV.RZA.1 - 6', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:15:51', '2022-09-27 16:15:51'),
(87, 'Save Cracking', 'Simpan Cracking - X.OLV.RZA.1 - 6', 'success', 'plus', 1, 6, 6, '2022-09-27 16:15:51', '2022-09-27 16:15:51'),
(88, 'Update Transfer Production', 'Update Transfer Produksi - X.OLV.RZA.1 - 7', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:15:53', '2022-09-27 16:15:53'),
(89, 'Save Cracking', 'Simpan Cracking - X.OLV.RZA.1 - 7', 'success', 'plus', 1, 6, 6, '2022-09-27 16:15:53', '2022-09-27 16:15:53'),
(90, 'Save Cracking', 'Simpan Cracking Berhasil - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:16:04', '2022-09-27 16:16:04'),
(91, 'Save Cracking', 'Simpan Cracking Berhasil - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:16:07', '2022-09-27 16:16:07'),
(92, 'Save Cracking', 'Simpan Cracking Berhasil - X.OLV.RZA.1 - 3', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:16:09', '2022-09-27 16:16:09'),
(93, 'Save Cracking', 'Simpan Cracking Berhasil - X.OLV.RZA.1 - 4', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:16:10', '2022-09-27 16:16:10'),
(94, 'Save Cracking', 'Simpan Cracking Berhasil - X.OLV.RZA.1 - 5', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:16:13', '2022-09-27 16:16:13'),
(95, 'Save Cracking', 'Simpan Cracking Berhasil - X.OLV.RZA.1 - 6', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:16:15', '2022-09-27 16:16:15'),
(96, 'Save Cracking', 'Simpan Cracking Berhasil - X.OLV.RZA.1 - 7', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:16:17', '2022-09-27 16:16:17'),
(97, 'Add Share Line', 'Tambah Share Line - X.OLV.RZA.1', 'success', 'plus', 1, 6, 6, '2022-09-27 16:16:51', '2022-09-27 16:16:51'),
(98, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 6, 6, '2022-09-27 16:17:04', '2022-09-27 16:17:04'),
(99, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-27 16:17:04', '2022-09-27 16:17:04'),
(100, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 1 - Cloves Ab', 'success', 'plus', 1, 6, 6, '2022-09-27 16:17:04', '2022-09-27 16:17:04'),
(101, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:17:04', '2022-09-27 16:17:04'),
(102, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:17:46', '2022-09-27 16:17:46'),
(103, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:17:49', '2022-09-27 16:17:49'),
(104, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:17:50', '2022-09-27 16:17:50'),
(105, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - Kulit Tempel', 'success', 'plus', 1, 6, 6, '2022-09-27 16:18:09', '2022-09-27 16:18:09'),
(106, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-27 16:18:09', '2022-09-27 16:18:09'),
(107, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - JAMUR', 'success', 'plus', 1, 6, 6, '2022-09-27 16:18:09', '2022-09-27 16:18:09'),
(108, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - DEBU', 'success', 'plus', 1, 6, 6, '2022-09-27 16:18:09', '2022-09-27 16:18:09'),
(109, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - BWP', 'success', 'plus', 1, 6, 6, '2022-09-27 16:18:09', '2022-09-27 16:18:09'),
(110, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:18:09', '2022-09-27 16:18:09'),
(111, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Kulit Tempel', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:18:21', '2022-09-27 16:18:21'),
(112, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - DEBU', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:18:24', '2022-09-27 16:18:24'),
(113, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - JAMUR', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:18:27', '2022-09-27 16:18:27'),
(114, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - BWP', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:18:35', '2022-09-27 16:18:35'),
(115, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:18:52', '2022-09-27 16:18:52'),
(116, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-27 16:21:30', '2022-09-27 16:21:30'),
(117, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:21:30', '2022-09-27 16:21:30'),
(118, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:21:41', '2022-09-27 16:21:41'),
(119, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 6, 6, '2022-09-27 16:22:03', '2022-09-27 16:22:03'),
(120, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-27 16:22:03', '2022-09-27 16:22:03'),
(121, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ab', 'success', 'plus', 1, 6, 6, '2022-09-27 16:22:03', '2022-09-27 16:22:03'),
(122, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:22:03', '2022-09-27 16:22:03'),
(123, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:22:17', '2022-09-27 16:22:17'),
(124, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:22:21', '2022-09-27 16:22:21'),
(125, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:22:47', '2022-09-27 16:22:47'),
(126, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - DEBU', 'success', 'plus', 1, 6, 6, '2022-09-27 16:23:12', '2022-09-27 16:23:12'),
(127, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-27 16:23:12', '2022-09-27 16:23:12'),
(128, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Kulit Tempel', 'success', 'plus', 1, 6, 6, '2022-09-27 16:23:12', '2022-09-27 16:23:12'),
(129, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:23:12', '2022-09-27 16:23:12'),
(130, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Kulit Tempel', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:23:16', '2022-09-27 16:23:16'),
(131, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - DEBU', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:23:19', '2022-09-27 16:23:19'),
(132, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:23:27', '2022-09-27 16:23:27'),
(133, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-27 16:24:08', '2022-09-27 16:24:08'),
(134, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:24:08', '2022-09-27 16:24:08'),
(135, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:24:44', '2022-09-27 16:24:44'),
(136, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:24:44', '2022-09-27 16:24:44'),
(137, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-27 16:25:02', '2022-09-27 16:25:02'),
(138, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:25:02', '2022-09-27 16:25:02'),
(139, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:25:07', '2022-09-27 16:25:07'),
(140, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:25:07', '2022-09-27 16:25:07'),
(141, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-27 16:25:28', '2022-09-27 16:25:28'),
(142, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:25:28', '2022-09-27 16:25:28'),
(143, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:25:32', '2022-09-27 16:25:32'),
(144, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 6, 6, '2022-09-27 16:25:47', '2022-09-27 16:25:47'),
(145, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:25:47', '2022-09-27 16:25:47'),
(146, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:25:54', '2022-09-27 16:25:54'),
(147, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:26:55', '2022-09-27 16:26:55'),
(148, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:27:00', '2022-09-27 16:27:00'),
(149, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:27:00', '2022-09-27 16:27:00'),
(150, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:27:09', '2022-09-27 16:27:09'),
(151, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:27:10', '2022-09-27 16:27:10'),
(152, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:27:11', '2022-09-27 16:27:11'),
(153, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:27:15', '2022-09-27 16:27:15'),
(154, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Kulit Tempel', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:27:16', '2022-09-27 16:27:16'),
(155, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - DEBU', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:27:17', '2022-09-27 16:27:17'),
(156, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 6, 6, '2022-09-27 16:27:43', '2022-09-27 16:27:43'),
(157, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-27 16:27:43', '2022-09-27 16:27:43'),
(158, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ab', 'success', 'plus', 1, 6, 6, '2022-09-27 16:27:43', '2022-09-27 16:27:43'),
(159, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:27:43', '2022-09-27 16:27:43'),
(160, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:27:49', '2022-09-27 16:27:49'),
(161, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:27:52', '2022-09-27 16:27:52'),
(162, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:27:55', '2022-09-27 16:27:55'),
(163, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:28:53', '2022-09-27 16:28:53'),
(164, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:28:55', '2022-09-27 16:28:55'),
(165, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:28:56', '2022-09-27 16:28:56'),
(166, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:29:06', '2022-09-27 16:29:06'),
(167, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:29:06', '2022-09-27 16:29:06'),
(168, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-27 16:29:11', '2022-09-27 16:29:11'),
(169, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:29:11', '2022-09-27 16:29:11'),
(170, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:29:15', '2022-09-27 16:29:15'),
(171, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 6, 6, '2022-09-27 16:29:29', '2022-09-27 16:29:29'),
(172, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-27 16:29:29', '2022-09-27 16:29:29'),
(173, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ab', 'success', 'plus', 1, 6, 6, '2022-09-27 16:29:29', '2022-09-27 16:29:29'),
(174, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:29:29', '2022-09-27 16:29:29'),
(175, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:29:40', '2022-09-27 16:29:40'),
(176, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:29:48', '2022-09-27 16:29:48'),
(177, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:29:53', '2022-09-27 16:29:53'),
(178, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-27 16:30:11', '2022-09-27 16:30:11'),
(179, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - DEBU', 'success', 'plus', 1, 6, 6, '2022-09-27 16:30:11', '2022-09-27 16:30:11'),
(180, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:30:11', '2022-09-27 16:30:11'),
(181, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - DEBU', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:30:19', '2022-09-27 16:30:19'),
(182, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:30:23', '2022-09-27 16:30:23'),
(183, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-27 16:31:32', '2022-09-27 16:31:32'),
(184, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:31:32', '2022-09-27 16:31:32'),
(185, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:32:15', '2022-09-27 16:32:15'),
(186, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:32:15', '2022-09-27 16:32:15'),
(187, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-27 16:33:19', '2022-09-27 16:33:19'),
(188, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:33:19', '2022-09-27 16:33:19'),
(189, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:33:38', '2022-09-27 16:33:38'),
(190, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 6, 6, '2022-09-27 16:34:01', '2022-09-27 16:34:01'),
(191, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:34:01', '2022-09-27 16:34:01'),
(192, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:34:05', '2022-09-27 16:34:05'),
(193, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:34:23', '2022-09-27 16:34:23'),
(194, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:34:39', '2022-09-27 16:34:39'),
(195, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:34:39', '2022-09-27 16:34:39'),
(196, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Ss', 'success', 'plus', 1, 6, 6, '2022-09-27 16:35:14', '2022-09-27 16:35:14'),
(197, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-27 16:35:14', '2022-09-27 16:35:14'),
(198, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Ab', 'success', 'plus', 1, 6, 6, '2022-09-27 16:35:14', '2022-09-27 16:35:14'),
(199, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:35:14', '2022-09-27 16:35:14'),
(200, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 3 - Cloves Ss', 'success', 'plus', 1, 6, 6, '2022-09-27 16:35:22', '2022-09-27 16:35:22'),
(201, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 3 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-27 16:35:22', '2022-09-27 16:35:22'),
(202, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 3 - Cloves Ab', 'success', 'plus', 1, 6, 6, '2022-09-27 16:35:22', '2022-09-27 16:35:22'),
(203, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 3', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:35:22', '2022-09-27 16:35:22'),
(204, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - Cloves Ss', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:35:31', '2022-09-27 16:35:31'),
(205, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - Cloves Kulit', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:35:32', '2022-09-27 16:35:32'),
(206, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 3 - Cloves Ab', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:35:33', '2022-09-27 16:35:33'),
(207, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - Cloves Ab', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:35:33', '2022-09-27 16:35:33'),
(208, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Ss', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:35:39', '2022-09-27 16:35:39'),
(209, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:35:42', '2022-09-27 16:35:42'),
(210, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Ab', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:35:44', '2022-09-27 16:35:44'),
(211, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Kulit Tempel', 'success', 'plus', 1, 6, 6, '2022-09-27 16:36:00', '2022-09-27 16:36:00'),
(212, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-27 16:36:00', '2022-09-27 16:36:00'),
(213, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - JAMUR', 'success', 'plus', 1, 6, 6, '2022-09-27 16:36:00', '2022-09-27 16:36:00'),
(214, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - DEBU', 'success', 'plus', 1, 6, 6, '2022-09-27 16:36:00', '2022-09-27 16:36:00'),
(215, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - BWP', 'success', 'plus', 1, 6, 6, '2022-09-27 16:36:00', '2022-09-27 16:36:00'),
(216, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:36:00', '2022-09-27 16:36:00'),
(217, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 2 - JAMUR', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:36:10', '2022-09-27 16:36:10'),
(218, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 2 - DEBU', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:36:12', '2022-09-27 16:36:12'),
(219, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 2 - BWP', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:36:19', '2022-09-27 16:36:19'),
(220, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 2 - Kulit Tempel', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:36:21', '2022-09-27 16:36:21'),
(221, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:36:30', '2022-09-27 16:36:30'),
(222, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 2 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-27 16:36:47', '2022-09-27 16:36:47'),
(223, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:36:47', '2022-09-27 16:36:47'),
(224, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:36:51', '2022-09-27 16:36:51'),
(225, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 2 - Cloves Ss', 'success', 'plus', 1, 6, 6, '2022-09-27 16:37:09', '2022-09-27 16:37:09'),
(226, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:37:09', '2022-09-27 16:37:09'),
(227, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Ss', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:37:45', '2022-09-27 16:37:45'),
(228, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 3 - Cloves Ss', 'success', 'plus', 1, 6, 6, '2022-09-27 16:38:30', '2022-09-27 16:38:30'),
(229, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 3 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-27 16:38:30', '2022-09-27 16:38:30'),
(230, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 3 - Cloves Ab', 'success', 'plus', 1, 6, 6, '2022-09-27 16:38:30', '2022-09-27 16:38:30'),
(231, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 3', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:38:30', '2022-09-27 16:38:30'),
(232, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - Cloves Kulit', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:39:08', '2022-09-27 16:39:08'),
(233, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - Cloves Ab', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:39:09', '2022-09-27 16:39:09'),
(234, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 3 - Cloves Ss', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:39:10', '2022-09-27 16:39:10'),
(235, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - Cloves Ss', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:39:10', '2022-09-27 16:39:10'),
(236, 'Add Cutting Finish', 'Tambah Cutting Finish - X.OLV.RZA.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-27 16:40:03', '2022-09-27 16:40:03'),
(237, 'Add Cutting Finish', 'Tambah Cutting Finish - X.OLV.RZA.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-27 16:40:03', '2022-09-27 16:40:03'),
(238, 'Add Cutting Finish', 'Tambah Cutting Finish - X.OLV.RZA.1 - 2 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-27 16:40:03', '2022-09-27 16:40:03'),
(239, 'Update Sorting Finish', 'Update Sortir Finish - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:40:03', '2022-09-27 16:40:03'),
(240, 'Update Sorting Finish', 'Update Sortir Finish - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:40:03', '2022-09-27 16:40:03'),
(241, 'Update Sorting Finish', 'Update Sortir Finish - X.OLV.RZA.1 - 2 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:40:03', '2022-09-27 16:40:03'),
(242, 'Save Cutting Finish', 'Simpan Cutting Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:40:09', '2022-09-27 16:40:09'),
(243, 'Save Cutting Finish', 'Simpan Cutting Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:40:16', '2022-09-27 16:40:16'),
(244, 'Save Cutting Finish', 'Simpan Cutting Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:40:21', '2022-09-27 16:40:21'),
(245, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 3 - Cloves Ss', 'success', 'plus', 1, 6, 6, '2022-09-27 16:41:58', '2022-09-27 16:41:58'),
(246, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 3 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-27 16:41:58', '2022-09-27 16:41:58'),
(247, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 3 - Cloves Ab', 'success', 'plus', 1, 6, 6, '2022-09-27 16:41:58', '2022-09-27 16:41:58'),
(248, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 3', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:41:58', '2022-09-27 16:41:58'),
(249, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 4 - Cloves Ss', 'success', 'plus', 1, 6, 6, '2022-09-27 16:42:00', '2022-09-27 16:42:00'),
(250, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 4 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-27 16:42:00', '2022-09-27 16:42:00'),
(251, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 4 - Cloves Ab', 'success', 'plus', 1, 6, 6, '2022-09-27 16:42:00', '2022-09-27 16:42:00'),
(252, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 4', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:42:00', '2022-09-27 16:42:00'),
(253, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 5 - Cloves Ss', 'success', 'plus', 1, 6, 6, '2022-09-27 16:42:01', '2022-09-27 16:42:01'),
(254, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 5 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-27 16:42:01', '2022-09-27 16:42:01'),
(255, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 5 - Cloves Ab', 'success', 'plus', 1, 6, 6, '2022-09-27 16:42:01', '2022-09-27 16:42:01'),
(256, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 5', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:42:01', '2022-09-27 16:42:01'),
(257, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 6 - Cloves Ss', 'success', 'plus', 1, 6, 6, '2022-09-27 16:42:05', '2022-09-27 16:42:05'),
(258, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 6 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-27 16:42:05', '2022-09-27 16:42:05'),
(259, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 6 - Cloves Ab', 'success', 'plus', 1, 6, 6, '2022-09-27 16:42:05', '2022-09-27 16:42:05'),
(260, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 6', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:42:06', '2022-09-27 16:42:06'),
(261, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 7 - Cloves Ss', 'success', 'plus', 1, 6, 6, '2022-09-27 16:42:07', '2022-09-27 16:42:07'),
(262, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 7 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-27 16:42:07', '2022-09-27 16:42:07'),
(263, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 7 - Cloves Ab', 'success', 'plus', 1, 6, 6, '2022-09-27 16:42:07', '2022-09-27 16:42:07'),
(264, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 7', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:42:07', '2022-09-27 16:42:07'),
(265, 'Add Share Line', 'Tambah Share Line - X.OLV.RZA.1', 'success', 'plus', 1, 6, 6, '2022-09-27 16:44:34', '2022-09-27 16:44:34'),
(266, 'Delete Share Line', 'Hapus Share Line Berhasil - Line B, Label X.OLV.RZA.1', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:46:52', '2022-09-27 16:46:52'),
(267, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 3 - Cloves Ab', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:47:32', '2022-09-27 16:47:32'),
(268, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 3 - Cloves Ss', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:47:35', '2022-09-27 16:47:35'),
(269, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 3 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:47:37', '2022-09-27 16:47:37'),
(270, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - Kulit Tempel', 'success', 'plus', 1, 6, 6, '2022-09-27 16:47:50', '2022-09-27 16:47:50'),
(271, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-27 16:47:50', '2022-09-27 16:47:50'),
(272, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - JAMUR', 'success', 'plus', 1, 6, 6, '2022-09-27 16:47:50', '2022-09-27 16:47:50'),
(273, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - DEBU', 'success', 'plus', 1, 6, 6, '2022-09-27 16:47:50', '2022-09-27 16:47:50'),
(274, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - BWP', 'success', 'plus', 1, 6, 6, '2022-09-27 16:47:50', '2022-09-27 16:47:50'),
(275, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 3', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:47:50', '2022-09-27 16:47:50'),
(276, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - Kulit Tempel', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:47:58', '2022-09-27 16:47:58'),
(277, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - DEBU', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:48:01', '2022-09-27 16:48:01'),
(278, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - JAMUR', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:48:03', '2022-09-27 16:48:03'),
(279, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - BWP', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:48:06', '2022-09-27 16:48:06'),
(280, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:48:09', '2022-09-27 16:48:09'),
(281, 'Add Cutting Reject', 'Tambah Cutting Reject - X.OLV.RZA.1 - 1 - BWP', 'success', 'plus', 1, 6, 6, '2022-09-27 16:49:46', '2022-09-27 16:49:46'),
(282, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - BWP', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:49:46', '2022-09-27 16:49:46'),
(283, 'Save Cutting Reject', 'Simpan Cutting Reject Berhasil - X.OLV.RZA.1 - 1 - BWP', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:50:08', '2022-09-27 16:50:08'),
(284, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - Cloves Ss', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:50:44', '2022-09-27 16:50:44'),
(285, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:50:48', '2022-09-27 16:50:48'),
(286, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 2 - Pala Utuh', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:50:48', '2022-09-27 16:50:48'),
(287, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 2 - Pala Utuh', 'success', 'plus', 1, 6, 6, '2022-09-27 16:50:56', '2022-09-27 16:50:56'),
(288, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:50:56', '2022-09-27 16:50:56'),
(289, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 3 - JAMUR', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:53:23', '2022-09-27 16:53:23'),
(290, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 3 - DEBU', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:53:24', '2022-09-27 16:53:24'),
(291, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 3 - BWP', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:53:25', '2022-09-27 16:53:25'),
(292, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:53:26', '2022-09-27 16:53:26'),
(293, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 3 - Kulit Tempel', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:53:26', '2022-09-27 16:53:26'),
(294, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 7 - Cloves Kulit', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:53:33', '2022-09-27 16:53:33'),
(295, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 7 - Cloves Ab', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:53:34', '2022-09-27 16:53:34'),
(296, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 7 - Cloves Ss', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:53:34', '2022-09-27 16:53:34'),
(297, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 7 - Cloves Ss', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:53:34', '2022-09-27 16:53:34'),
(298, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 6 - Cloves Ab', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:53:35', '2022-09-27 16:53:35'),
(299, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 6 - Cloves Kulit', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:53:35', '2022-09-27 16:53:35'),
(300, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 6 - Cloves Ss', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:53:36', '2022-09-27 16:53:36'),
(301, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 6 - Cloves Ss', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:53:36', '2022-09-27 16:53:36'),
(302, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 5 - Cloves Ab', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:53:37', '2022-09-27 16:53:37'),
(303, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 5 - Cloves Kulit', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:53:37', '2022-09-27 16:53:37'),
(304, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 5 - Cloves Ss', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:53:38', '2022-09-27 16:53:38'),
(305, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 5 - Cloves Ss', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:53:38', '2022-09-27 16:53:38'),
(306, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 4 - Cloves Ab', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:53:38', '2022-09-27 16:53:38'),
(307, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 4 - Cloves Kulit', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:53:39', '2022-09-27 16:53:39'),
(308, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 4 - Cloves Ss', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:53:40', '2022-09-27 16:53:40'),
(309, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 4 - Cloves Ss', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:53:40', '2022-09-27 16:53:40'),
(310, 'Add Cutting Finish', 'Tambah Cutting Finish - X.OLV.RZA.1 - 3 - Cloves Kulit', 'success', 'plus', 1, 6, 6, '2022-09-27 16:55:31', '2022-09-27 16:55:31'),
(311, 'Update Sorting Finish', 'Update Sortir Finish - X.OLV.RZA.1 - 3 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:55:31', '2022-09-27 16:55:31'),
(312, 'Save Cutting Finish', 'Simpan Cutting Finish Berhasil - X.OLV.RZA.1 - 3 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:55:35', '2022-09-27 16:55:35'),
(313, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 3 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:55:42', '2022-09-27 16:55:42'),
(314, 'Delete Cutting', 'Delete Cutting - X.OLV.RZA.1 - 3 - Cloves Kulit', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:55:42', '2022-09-27 16:55:42'),
(315, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 2 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:55:43', '2022-09-27 16:55:43'),
(316, 'Delete Cutting', 'Delete Cutting - X.OLV.RZA.1 - 2 - Cloves Kulit', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:55:43', '2022-09-27 16:55:43'),
(317, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:55:43', '2022-09-27 16:55:43'),
(318, 'Delete Cutting', 'Delete Cutting - X.OLV.RZA.1 - 1 - Cloves Kulit', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:55:43', '2022-09-27 16:55:43'),
(319, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 6, 6, '2022-09-27 16:55:44', '2022-09-27 16:55:44'),
(320, 'Delete Cutting', 'Delete Cutting - X.OLV.RZA.1 - 1 - Cloves Kulit', 'danger', 'trash', 1, 6, 6, '2022-09-27 16:55:44', '2022-09-27 16:55:44'),
(321, 'Logout', 'Logout berhasil', 'success', 'user-remove', 1, 6, 6, '2022-09-27 16:57:14', '2022-09-27 16:57:14'),
(322, 'Login', 'Login berhasil', 'success', 'user-check', 1, 5, 5, '2022-09-27 18:28:34', '2022-09-27 18:28:34'),
(323, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2022-09-27 18:30:48', '2022-09-27 18:30:48'),
(324, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2022-09-27 18:31:23', '2022-09-27 18:31:23'),
(325, 'Add Transfer Production', 'Tambah Transfer Produksi. X.OLV.RZA.1 - 2022-09-27', 'success', 'plus', 1, 5, 5, '2022-09-27 18:38:35', '2022-09-27 18:38:35'),
(326, 'Add Share Line', 'Tambah Share Line - X.OLV.RZA.1', 'success', 'plus', 1, 1, 1, '2022-09-27 18:55:15', '2022-09-27 18:55:15'),
(327, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 4 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 18:56:12', '2022-09-27 18:56:12'),
(328, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 4 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 18:56:12', '2022-09-27 18:56:12'),
(329, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 4 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 18:56:12', '2022-09-27 18:56:12'),
(330, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 4', 'warning', 'edit', 1, 1, 1, '2022-09-27 18:56:12', '2022-09-27 18:56:12'),
(331, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 4 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 18:56:41', '2022-09-27 18:56:41'),
(332, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 4 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 18:56:43', '2022-09-27 18:56:43');
INSERT INTO `histories` (`id`, `name_history`, `content_history`, `alert_history`, `action_history`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(333, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 4 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 18:56:46', '2022-09-27 18:56:46'),
(334, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 18:56:58', '2022-09-27 18:56:58'),
(335, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 18:56:58', '2022-09-27 18:56:58'),
(336, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 18:56:58', '2022-09-27 18:56:58'),
(337, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 18:56:58', '2022-09-27 18:56:58'),
(338, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 18:56:58', '2022-09-27 18:56:58'),
(339, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-27 18:56:58', '2022-09-27 18:56:58'),
(340, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - Kulit Tempel', 'danger', 'trash', 1, 1, 1, '2022-09-27 18:57:18', '2022-09-27 18:57:18'),
(341, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 18:57:19', '2022-09-27 18:57:19'),
(342, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - JAMUR', 'danger', 'trash', 1, 1, 1, '2022-09-27 18:57:19', '2022-09-27 18:57:19'),
(343, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - DEBU', 'danger', 'trash', 1, 1, 1, '2022-09-27 18:57:20', '2022-09-27 18:57:20'),
(344, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - BWP', 'danger', 'trash', 1, 1, 1, '2022-09-27 18:57:21', '2022-09-27 18:57:21'),
(345, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 4 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 18:57:35', '2022-09-27 18:57:35'),
(346, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 4 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 18:57:35', '2022-09-27 18:57:35'),
(347, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 4 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 18:57:35', '2022-09-27 18:57:35'),
(348, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 4 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 18:57:35', '2022-09-27 18:57:35'),
(349, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 4 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 18:57:35', '2022-09-27 18:57:35'),
(350, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 4', 'warning', 'edit', 1, 1, 1, '2022-09-27 18:57:35', '2022-09-27 18:57:35'),
(351, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 4 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 18:57:46', '2022-09-27 18:57:46'),
(352, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 4 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 18:57:50', '2022-09-27 18:57:50'),
(353, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 4 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 18:57:53', '2022-09-27 18:57:53'),
(354, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 4 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 18:57:56', '2022-09-27 18:57:56'),
(355, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 4 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 18:58:00', '2022-09-27 18:58:00'),
(356, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 4 - JAMUR', 'danger', 'trash', 1, 1, 1, '2022-09-27 18:58:11', '2022-09-27 18:58:11'),
(357, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 4 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 18:58:24', '2022-09-27 18:58:24'),
(358, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 4', 'warning', 'edit', 1, 1, 1, '2022-09-27 18:58:24', '2022-09-27 18:58:24'),
(359, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 4 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 18:58:34', '2022-09-27 18:58:34'),
(360, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 5 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 18:58:54', '2022-09-27 18:58:54'),
(361, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 5 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 18:58:54', '2022-09-27 18:58:54'),
(362, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 5 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 18:58:54', '2022-09-27 18:58:54'),
(363, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 5', 'warning', 'edit', 1, 1, 1, '2022-09-27 18:58:54', '2022-09-27 18:58:54'),
(364, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 6 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 18:58:56', '2022-09-27 18:58:56'),
(365, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 6 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 18:58:56', '2022-09-27 18:58:56'),
(366, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 6 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 18:58:56', '2022-09-27 18:58:56'),
(367, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 6', 'warning', 'edit', 1, 1, 1, '2022-09-27 18:58:56', '2022-09-27 18:58:56'),
(368, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 5 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 18:59:09', '2022-09-27 18:59:09'),
(369, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 5 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 18:59:09', '2022-09-27 18:59:09'),
(370, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 5 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 18:59:09', '2022-09-27 18:59:09'),
(371, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 5 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 18:59:09', '2022-09-27 18:59:09'),
(372, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 5 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 18:59:09', '2022-09-27 18:59:09'),
(373, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 5', 'warning', 'edit', 1, 1, 1, '2022-09-27 18:59:09', '2022-09-27 18:59:09'),
(374, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 6 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 18:59:15', '2022-09-27 18:59:15'),
(375, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 6 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 18:59:15', '2022-09-27 18:59:15'),
(376, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 6 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 18:59:15', '2022-09-27 18:59:15'),
(377, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 6 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 18:59:15', '2022-09-27 18:59:15'),
(378, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 6 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 18:59:15', '2022-09-27 18:59:15'),
(379, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 6', 'warning', 'edit', 1, 1, 1, '2022-09-27 18:59:15', '2022-09-27 18:59:15'),
(380, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 7 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 18:59:32', '2022-09-27 18:59:32'),
(381, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 7 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 18:59:32', '2022-09-27 18:59:32'),
(382, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 7 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 18:59:32', '2022-09-27 18:59:32'),
(383, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 7 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 18:59:32', '2022-09-27 18:59:32'),
(384, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 7 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 18:59:32', '2022-09-27 18:59:32'),
(385, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 7', 'warning', 'edit', 1, 1, 1, '2022-09-27 18:59:32', '2022-09-27 18:59:32'),
(386, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 7 - JAMUR', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:00:41', '2022-09-27 19:00:41'),
(387, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 7 - DEBU', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:00:43', '2022-09-27 19:00:43'),
(388, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 7 - BWP', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:00:43', '2022-09-27 19:00:43'),
(389, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 7 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:00:44', '2022-09-27 19:00:44'),
(390, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 7 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:00:45', '2022-09-27 19:00:45'),
(391, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 7 - Kulit Tempel', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:00:45', '2022-09-27 19:00:45'),
(392, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 6 - BWP', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:00:45', '2022-09-27 19:00:45'),
(393, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 6 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:00:46', '2022-09-27 19:00:46'),
(394, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 6 - JAMUR', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:00:47', '2022-09-27 19:00:47'),
(395, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 6 - DEBU', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:00:48', '2022-09-27 19:00:48'),
(396, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 6 - Kulit Tempel', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:00:48', '2022-09-27 19:00:48'),
(397, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 5 - DEBU', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:00:49', '2022-09-27 19:00:49'),
(398, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 5 - BWP', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:00:50', '2022-09-27 19:00:50'),
(399, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 5 - Kulit Tempel', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:00:50', '2022-09-27 19:00:50'),
(400, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 5 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:00:51', '2022-09-27 19:00:51'),
(401, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 5 - JAMUR', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:00:51', '2022-09-27 19:00:51'),
(402, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 4 - DEBU', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:00:52', '2022-09-27 19:00:52'),
(403, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 4 - BWP', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:00:53', '2022-09-27 19:00:53'),
(404, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 4 - JAMUR', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:00:54', '2022-09-27 19:00:54'),
(405, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 4 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:00:55', '2022-09-27 19:00:55'),
(406, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 4 - Kulit Tempel', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:00:56', '2022-09-27 19:00:56'),
(407, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 4 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:01:09', '2022-09-27 19:01:09'),
(408, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 4 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:01:10', '2022-09-27 19:01:10'),
(409, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 4 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:01:10', '2022-09-27 19:01:10'),
(410, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 4 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:01:10', '2022-09-27 19:01:10'),
(411, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 5 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:01:11', '2022-09-27 19:01:11'),
(412, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 5 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:01:11', '2022-09-27 19:01:11'),
(413, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 5 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:01:12', '2022-09-27 19:01:12'),
(414, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 5 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:01:12', '2022-09-27 19:01:12'),
(415, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 6 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:01:13', '2022-09-27 19:01:13'),
(416, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 6 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:01:14', '2022-09-27 19:01:14'),
(417, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 6 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:01:14', '2022-09-27 19:01:14'),
(418, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 6 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:01:14', '2022-09-27 19:01:14'),
(419, 'Delete Share Line', 'Hapus Share Line Berhasil - Line D, Label X.OLV.RZA.1', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:01:20', '2022-09-27 19:01:20'),
(420, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - BWP', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:01:43', '2022-09-27 19:01:43'),
(421, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - DEBU', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:01:44', '2022-09-27 19:01:44'),
(422, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Kulit Tempel', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:01:45', '2022-09-27 19:01:45'),
(423, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:01:47', '2022-09-27 19:01:47'),
(424, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:01:48', '2022-09-27 19:01:48'),
(425, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:01:57', '2022-09-27 19:01:57'),
(426, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:01:58', '2022-09-27 19:01:58'),
(427, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:01:59', '2022-09-27 19:01:59'),
(428, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:02:04', '2022-09-27 19:02:04'),
(429, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 2 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:02:04', '2022-09-27 19:02:04'),
(430, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:02:05', '2022-09-27 19:02:05'),
(431, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:02:05', '2022-09-27 19:02:05'),
(432, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:02:09', '2022-09-27 19:02:09'),
(433, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:02:10', '2022-09-27 19:02:10'),
(434, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:02:11', '2022-09-27 19:02:11'),
(435, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:02:11', '2022-09-27 19:02:11'),
(436, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:02:22', '2022-09-27 19:02:22'),
(437, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:02:23', '2022-09-27 19:02:23'),
(438, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:02:23', '2022-09-27 19:02:23'),
(439, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:02:24', '2022-09-27 19:02:24'),
(440, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 3 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:02:25', '2022-09-27 19:02:25'),
(441, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:02:25', '2022-09-27 19:02:25'),
(442, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Kulit Tempel', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:05:07', '2022-09-27 19:05:07'),
(443, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:05:08', '2022-09-27 19:05:08'),
(444, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:05:13', '2022-09-27 19:05:13'),
(445, 'Delete Cutting', 'Delete Cutting - X.OLV.RZA.1 - 1 - BWP', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:05:13', '2022-09-27 19:05:13'),
(446, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - JAMUR', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:05:20', '2022-09-27 19:05:20'),
(447, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - DEBU', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:05:21', '2022-09-27 19:05:21'),
(448, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 1 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:05:22', '2022-09-27 19:05:22'),
(449, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - BWP', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:05:22', '2022-09-27 19:05:22'),
(450, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:05:23', '2022-09-27 19:05:23'),
(451, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:05:24', '2022-09-27 19:05:24'),
(452, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - JAMUR', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:05:24', '2022-09-27 19:05:24'),
(453, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 19:05:41', '2022-09-27 19:05:41'),
(454, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 19:05:41', '2022-09-27 19:05:41'),
(455, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 1 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 19:05:41', '2022-09-27 19:05:41'),
(456, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:05:41', '2022-09-27 19:05:41'),
(457, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 19:05:48', '2022-09-27 19:05:48'),
(458, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 19:05:48', '2022-09-27 19:05:48'),
(459, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 19:05:48', '2022-09-27 19:05:48'),
(460, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:05:48', '2022-09-27 19:05:48'),
(461, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 3 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 19:05:49', '2022-09-27 19:05:49'),
(462, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 3 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 19:05:49', '2022-09-27 19:05:49'),
(463, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 3 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 19:05:49', '2022-09-27 19:05:49'),
(464, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:05:49', '2022-09-27 19:05:49'),
(465, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 19:06:02', '2022-09-27 19:06:02'),
(466, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 19:06:02', '2022-09-27 19:06:02'),
(467, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 19:06:02', '2022-09-27 19:06:02'),
(468, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 19:06:02', '2022-09-27 19:06:02'),
(469, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 19:06:02', '2022-09-27 19:06:02'),
(470, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:06:02', '2022-09-27 19:06:02'),
(471, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 19:06:04', '2022-09-27 19:06:04'),
(472, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 19:06:04', '2022-09-27 19:06:04'),
(473, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 19:06:04', '2022-09-27 19:06:04'),
(474, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 19:06:04', '2022-09-27 19:06:04'),
(475, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 19:06:04', '2022-09-27 19:06:04'),
(476, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:06:04', '2022-09-27 19:06:04'),
(477, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 19:06:05', '2022-09-27 19:06:05'),
(478, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 19:06:05', '2022-09-27 19:06:05'),
(479, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 19:06:05', '2022-09-27 19:06:05'),
(480, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 19:06:05', '2022-09-27 19:06:05'),
(481, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 19:06:05', '2022-09-27 19:06:05'),
(482, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:06:05', '2022-09-27 19:06:05'),
(483, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:06:36', '2022-09-27 19:06:36'),
(484, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:06:45', '2022-09-27 19:06:45'),
(485, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:06:47', '2022-09-27 19:06:47'),
(486, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:06:53', '2022-09-27 19:06:53'),
(487, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:06:56', '2022-09-27 19:06:56'),
(488, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:06:58', '2022-09-27 19:06:58'),
(489, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 3 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:07:00', '2022-09-27 19:07:00'),
(490, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 3 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:07:03', '2022-09-27 19:07:03'),
(491, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 3 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:07:05', '2022-09-27 19:07:05'),
(492, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:07:12', '2022-09-27 19:07:12'),
(493, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:07:14', '2022-09-27 19:07:14'),
(494, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:07:17', '2022-09-27 19:07:17'),
(495, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:07:20', '2022-09-27 19:07:20'),
(496, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:07:30', '2022-09-27 19:07:30'),
(497, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:07:35', '2022-09-27 19:07:35'),
(498, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 2 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:07:38', '2022-09-27 19:07:38'),
(499, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 2 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:07:40', '2022-09-27 19:07:40'),
(500, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 2 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:07:45', '2022-09-27 19:07:45'),
(501, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 2 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:07:47', '2022-09-27 19:07:47'),
(502, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:07:50', '2022-09-27 19:07:50'),
(503, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:07:55', '2022-09-27 19:07:55'),
(504, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:07:57', '2022-09-27 19:07:57'),
(505, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:08:00', '2022-09-27 19:08:00'),
(506, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:08:15', '2022-09-27 19:08:15'),
(507, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - BWP', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:08:32', '2022-09-27 19:08:32'),
(508, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 19:08:43', '2022-09-27 19:08:43'),
(509, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:08:43', '2022-09-27 19:08:43'),
(510, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:08:48', '2022-09-27 19:08:48'),
(511, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - BWP', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:08:52', '2022-09-27 19:08:52'),
(512, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 19:08:59', '2022-09-27 19:08:59'),
(513, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:08:59', '2022-09-27 19:08:59'),
(514, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:09:04', '2022-09-27 19:09:04'),
(515, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 19:09:29', '2022-09-27 19:09:29'),
(516, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 2 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 19:09:29', '2022-09-27 19:09:29'),
(517, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 3 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 19:09:29', '2022-09-27 19:09:29'),
(518, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:09:29', '2022-09-27 19:09:29'),
(519, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:09:29', '2022-09-27 19:09:29'),
(520, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:09:29', '2022-09-27 19:09:29'),
(521, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:09:37', '2022-09-27 19:09:37'),
(522, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:09:41', '2022-09-27 19:09:41'),
(523, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:09:44', '2022-09-27 19:09:44'),
(524, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 19:09:56', '2022-09-27 19:09:56'),
(525, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 19:09:56', '2022-09-27 19:09:56'),
(526, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 19:09:56', '2022-09-27 19:09:56'),
(527, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:09:56', '2022-09-27 19:09:56'),
(528, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:10:36', '2022-09-27 19:10:36'),
(529, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:10:41', '2022-09-27 19:10:41'),
(530, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:10:45', '2022-09-27 19:10:45'),
(531, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:11:19', '2022-09-27 19:11:19'),
(532, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:11:21', '2022-09-27 19:11:21'),
(533, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:11:22', '2022-09-27 19:11:22'),
(534, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:11:40', '2022-09-27 19:11:40'),
(535, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 3 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:11:40', '2022-09-27 19:11:40'),
(536, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:11:41', '2022-09-27 19:11:41'),
(537, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 2 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:11:41', '2022-09-27 19:11:41'),
(538, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 19:11:54', '2022-09-27 19:11:54'),
(539, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 19:11:54', '2022-09-27 19:11:54'),
(540, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 19:11:54', '2022-09-27 19:11:54'),
(541, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:11:54', '2022-09-27 19:11:54'),
(542, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:12:05', '2022-09-27 19:12:05'),
(543, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:12:10', '2022-09-27 19:12:10'),
(544, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:12:13', '2022-09-27 19:12:13'),
(545, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 2 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 19:12:24', '2022-09-27 19:12:24'),
(546, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:12:24', '2022-09-27 19:12:24'),
(547, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:12:33', '2022-09-27 19:12:33'),
(548, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 2 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 19:12:42', '2022-09-27 19:12:42'),
(549, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 2 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 19:12:42', '2022-09-27 19:12:42'),
(550, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 2 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 19:12:42', '2022-09-27 19:12:42'),
(551, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:12:42', '2022-09-27 19:12:42'),
(552, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 2 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 19:13:12', '2022-09-27 19:13:12'),
(553, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 2 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 19:13:12', '2022-09-27 19:13:12'),
(554, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 2 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 19:13:12', '2022-09-27 19:13:12'),
(555, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 2 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 19:13:12', '2022-09-27 19:13:12'),
(556, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 2 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 19:13:12', '2022-09-27 19:13:12'),
(557, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:13:12', '2022-09-27 19:13:12'),
(558, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 2 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:13:53', '2022-09-27 19:13:53'),
(559, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 2 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:13:55', '2022-09-27 19:13:55'),
(560, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:13:57', '2022-09-27 19:13:57'),
(561, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 2 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:13:59', '2022-09-27 19:13:59'),
(562, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 2 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:14:02', '2022-09-27 19:14:02'),
(563, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:15:12', '2022-09-27 19:15:12'),
(564, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:15:13', '2022-09-27 19:15:13'),
(565, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:15:14', '2022-09-27 19:15:14'),
(566, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:15:16', '2022-09-27 19:15:16'),
(567, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:15:17', '2022-09-27 19:15:17'),
(568, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:15:18', '2022-09-27 19:15:18'),
(569, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:15:22', '2022-09-27 19:15:22'),
(570, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:15:22', '2022-09-27 19:15:22'),
(571, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:15:23', '2022-09-27 19:15:23'),
(572, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:15:24', '2022-09-27 19:15:24'),
(573, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:15:25', '2022-09-27 19:15:25'),
(574, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:15:26', '2022-09-27 19:15:26'),
(575, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:15:27', '2022-09-27 19:15:27'),
(576, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:15:27', '2022-09-27 19:15:27'),
(577, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:15:28', '2022-09-27 19:15:28'),
(578, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Kulit Tempel', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:16:38', '2022-09-27 19:16:38'),
(579, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - BWP', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:16:40', '2022-09-27 19:16:40'),
(580, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - JAMUR', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:16:41', '2022-09-27 19:16:41'),
(581, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - DEBU', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:16:41', '2022-09-27 19:16:41'),
(582, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - JAMUR', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:16:43', '2022-09-27 19:16:43'),
(583, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - DEBU', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:16:43', '2022-09-27 19:16:43'),
(584, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - BWP', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:16:44', '2022-09-27 19:16:44'),
(585, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:16:45', '2022-09-27 19:16:45'),
(586, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:16:45', '2022-09-27 19:16:45'),
(587, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:16:46', '2022-09-27 19:16:46'),
(588, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:16:46', '2022-09-27 19:16:46'),
(589, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Kulit Tempel', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:16:47', '2022-09-27 19:16:47'),
(590, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:16:48', '2022-09-27 19:16:48'),
(591, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:16:49', '2022-09-27 19:16:49'),
(592, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - JAMUR', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:16:50', '2022-09-27 19:16:50'),
(593, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - DEBU', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:16:51', '2022-09-27 19:16:51'),
(594, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - BWP', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:16:53', '2022-09-27 19:16:53'),
(595, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 3 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:16:53', '2022-09-27 19:16:53'),
(596, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - Kulit Tempel', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:16:53', '2022-09-27 19:16:53'),
(597, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:16:57', '2022-09-27 19:16:57'),
(598, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 2 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:16:57', '2022-09-27 19:16:57'),
(599, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:16:58', '2022-09-27 19:16:58'),
(600, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:16:58', '2022-09-27 19:16:58'),
(601, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:17:05', '2022-09-27 19:17:05'),
(602, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:17:05', '2022-09-27 19:17:05'),
(603, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:17:06', '2022-09-27 19:17:06'),
(604, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:17:06', '2022-09-27 19:17:06'),
(605, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 19:17:30', '2022-09-27 19:17:30'),
(606, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 19:17:30', '2022-09-27 19:17:30'),
(607, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 1 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 19:17:30', '2022-09-27 19:17:30'),
(608, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:17:30', '2022-09-27 19:17:30'),
(609, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:17:39', '2022-09-27 19:17:39'),
(610, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:17:41', '2022-09-27 19:17:41'),
(611, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:17:43', '2022-09-27 19:17:43'),
(612, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 19:17:54', '2022-09-27 19:17:54'),
(613, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 19:17:54', '2022-09-27 19:17:54'),
(614, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 19:17:54', '2022-09-27 19:17:54'),
(615, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 19:17:54', '2022-09-27 19:17:54'),
(616, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 19:17:54', '2022-09-27 19:17:54'),
(617, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:17:54', '2022-09-27 19:17:54'),
(618, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:17:57', '2022-09-27 19:17:57'),
(619, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:18:00', '2022-09-27 19:18:00'),
(620, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:18:03', '2022-09-27 19:18:03'),
(621, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:18:06', '2022-09-27 19:18:06'),
(622, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:18:08', '2022-09-27 19:18:08'),
(623, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 19:18:18', '2022-09-27 19:18:18'),
(624, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:18:18', '2022-09-27 19:18:18'),
(625, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:18:22', '2022-09-27 19:18:22'),
(626, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 19:18:34', '2022-09-27 19:18:34'),
(627, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 19:18:34', '2022-09-27 19:18:34'),
(628, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 19:18:34', '2022-09-27 19:18:34'),
(629, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:18:34', '2022-09-27 19:18:34'),
(630, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:18:39', '2022-09-27 19:18:39'),
(631, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:18:45', '2022-09-27 19:18:45'),
(632, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:18:51', '2022-09-27 19:18:51'),
(633, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 19:19:05', '2022-09-27 19:19:05'),
(634, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 19:19:05', '2022-09-27 19:19:05'),
(635, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 19:19:05', '2022-09-27 19:19:05'),
(636, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 19:19:05', '2022-09-27 19:19:05'),
(637, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 19:19:05', '2022-09-27 19:19:05'),
(638, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:19:05', '2022-09-27 19:19:05'),
(639, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:19:11', '2022-09-27 19:19:11'),
(640, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:19:13', '2022-09-27 19:19:13'),
(641, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:19:15', '2022-09-27 19:19:15'),
(642, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:19:55', '2022-09-27 19:19:55'),
(643, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:20:23', '2022-09-27 19:20:23'),
(644, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 19:20:38', '2022-09-27 19:20:38'),
(645, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:20:38', '2022-09-27 19:20:38'),
(646, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:20:49', '2022-09-27 19:20:49'),
(647, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 19:21:05', '2022-09-27 19:21:05'),
(648, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:21:05', '2022-09-27 19:21:05'),
(649, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:21:10', '2022-09-27 19:21:10'),
(650, 'Add Cutting Finish', 'Tambah Cutting Finish - X.OLV.RZA.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 19:21:29', '2022-09-27 19:21:29'),
(651, 'Add Cutting Finish', 'Tambah Cutting Finish - X.OLV.RZA.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 19:21:29', '2022-09-27 19:21:29'),
(652, 'Update Sorting Finish', 'Update Sortir Finish - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:21:29', '2022-09-27 19:21:29'),
(653, 'Update Sorting Finish', 'Update Sortir Finish - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:21:29', '2022-09-27 19:21:29'),
(654, 'Save Cutting Finish', 'Simpan Cutting Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:21:35', '2022-09-27 19:21:35'),
(655, 'Save Cutting Finish', 'Simpan Cutting Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:21:38', '2022-09-27 19:21:38'),
(656, 'Add Cutting Reject', 'Tambah Cutting Reject - X.OLV.RZA.1 - 1 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 19:21:49', '2022-09-27 19:21:49');
INSERT INTO `histories` (`id`, `name_history`, `content_history`, `alert_history`, `action_history`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(657, 'Add Cutting Reject', 'Tambah Cutting Reject - X.OLV.RZA.1 - 1 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 19:21:49', '2022-09-27 19:21:49'),
(658, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:21:49', '2022-09-27 19:21:49'),
(659, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:21:49', '2022-09-27 19:21:49'),
(660, 'Save Cutting Reject', 'Simpan Cutting Reject Berhasil - X.OLV.RZA.1 - 1 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:21:57', '2022-09-27 19:21:57'),
(661, 'Save Cutting Reject', 'Simpan Cutting Reject Berhasil - X.OLV.RZA.1 - 1 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:22:01', '2022-09-27 19:22:01'),
(662, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 19:22:27', '2022-09-27 19:22:27'),
(663, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 19:22:27', '2022-09-27 19:22:27'),
(664, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 19:22:27', '2022-09-27 19:22:27'),
(665, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:22:27', '2022-09-27 19:22:27'),
(666, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:22:34', '2022-09-27 19:22:34'),
(667, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:22:37', '2022-09-27 19:22:37'),
(668, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:22:39', '2022-09-27 19:22:39'),
(669, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 19:22:54', '2022-09-27 19:22:54'),
(670, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 19:22:54', '2022-09-27 19:22:54'),
(671, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 19:22:54', '2022-09-27 19:22:54'),
(672, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 19:22:54', '2022-09-27 19:22:54'),
(673, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 19:22:54', '2022-09-27 19:22:54'),
(674, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:22:54', '2022-09-27 19:22:54'),
(675, 'Add Raw Materials', 'Tambah Bahan Baku: KAY - Kayu', 'success', 'plus', 1, 1, 1, '2022-09-27 19:24:56', '2022-09-27 19:24:56'),
(676, 'Add Supplier', 'Tambah Supplier: EFT - Elfath', 'success', 'plus', 1, 1, 1, '2022-09-27 19:25:04', '2022-09-27 19:25:04'),
(677, 'Add Label', 'Tambah Label Berhasil - X.KAY.EFT.1', 'success', 'plus', 1, 1, 1, '2022-09-27 19:25:14', '2022-09-27 19:25:14'),
(678, 'Add Detail Label', 'Tambah Detail Label - X.KAY.EFT.1/1', 'success', 'plus', 1, 1, 1, '2022-09-27 19:25:22', '2022-09-27 19:25:22'),
(679, 'Update Detail Label', 'Update Detail Label - X.KAY.EFT.1/1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:25:27', '2022-09-27 19:25:27'),
(680, 'Print Detail Label', 'Print Detail Label - X.KAY.EFT.1/1', 'info', 'printer-fill', 1, 1, 1, '2022-09-27 19:25:27', '2022-09-27 19:25:27'),
(681, 'Add Detail Label', 'Tambah Detail Label - X.KAY.EFT.1/2', 'success', 'plus', 1, 1, 1, '2022-09-27 19:25:29', '2022-09-27 19:25:29'),
(682, 'Update Detail Label', 'Update Detail Label - X.KAY.EFT.1/2', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:25:32', '2022-09-27 19:25:32'),
(683, 'Print Detail Label', 'Print Detail Label - X.KAY.EFT.1/2', 'info', 'printer-fill', 1, 1, 1, '2022-09-27 19:25:32', '2022-09-27 19:25:32'),
(684, 'Add Detail Label', 'Tambah Detail Label - X.KAY.EFT.1/3', 'success', 'plus', 1, 1, 1, '2022-09-27 19:25:34', '2022-09-27 19:25:34'),
(685, 'Update Detail Label', 'Update Detail Label - X.KAY.EFT.1/3', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:25:37', '2022-09-27 19:25:37'),
(686, 'Print Detail Label', 'Print Detail Label - X.KAY.EFT.1/3', 'info', 'printer-fill', 1, 1, 1, '2022-09-27 19:25:37', '2022-09-27 19:25:37'),
(687, 'Add Transfer Production', 'Tambah Transfer Produksi. X.KAY.EFT.1 - 2022-09-27', 'success', 'plus', 1, 1, 1, '2022-09-27 19:25:49', '2022-09-27 19:25:49'),
(688, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 1', 'success', 'plus', 1, 1, 1, '2022-09-27 19:27:14', '2022-09-27 19:27:14'),
(689, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:27:14', '2022-09-27 19:27:14'),
(690, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 2', 'success', 'plus', 1, 1, 1, '2022-09-27 19:27:17', '2022-09-27 19:27:17'),
(691, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:27:17', '2022-09-27 19:27:17'),
(692, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 3', 'success', 'plus', 1, 1, 1, '2022-09-27 19:27:18', '2022-09-27 19:27:18'),
(693, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:27:18', '2022-09-27 19:27:18'),
(694, 'Add Demand', 'Tambah Permintaan 1 karung pada X.KAY.EFT.1', 'success', 'plus', 1, 1, 1, '2022-09-27 19:27:36', '2022-09-27 19:27:36'),
(695, 'Add Detail Label', 'Tambah Detail Label - X.KAY.EFT.1/4', 'success', 'plus', 1, 1, 1, '2022-09-27 19:27:54', '2022-09-27 19:27:54'),
(696, 'Update Detail Label', 'Update Detail Label - X.KAY.EFT.1/4', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:27:57', '2022-09-27 19:27:57'),
(697, 'Print Detail Label', 'Print Detail Label - X.KAY.EFT.1/4', 'info', 'printer-fill', 1, 1, 1, '2022-09-27 19:27:58', '2022-09-27 19:27:58'),
(698, 'Add Detail Label', 'Tambah Detail Label - X.KAY.EFT.1/5', 'success', 'plus', 1, 1, 1, '2022-09-27 19:27:59', '2022-09-27 19:27:59'),
(699, 'Update Detail Label', 'Update Detail Label - X.KAY.EFT.1/5', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:28:02', '2022-09-27 19:28:02'),
(700, 'Print Detail Label', 'Print Detail Label - X.KAY.EFT.1/5', 'info', 'printer-fill', 1, 1, 1, '2022-09-27 19:28:02', '2022-09-27 19:28:02'),
(701, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 4', 'success', 'plus', 1, 1, 1, '2022-09-27 19:28:21', '2022-09-27 19:28:21'),
(702, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 4', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:28:21', '2022-09-27 19:28:21'),
(703, 'Add Demand', 'Tambah Permintaan 1 karung pada X.KAY.EFT.1', 'success', 'plus', 1, 1, 1, '2022-09-27 19:28:34', '2022-09-27 19:28:34'),
(704, 'Delete Transfer Production', 'Hapus Transfer Produksi - X.KAY.EFT.1 - 4', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:31:56', '2022-09-27 19:31:56'),
(705, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:31:56', '2022-09-27 19:31:56'),
(706, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 4', 'success', 'plus', 1, 1, 1, '2022-09-27 19:32:07', '2022-09-27 19:32:07'),
(707, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 4', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:32:07', '2022-09-27 19:32:07'),
(708, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 5', 'success', 'plus', 1, 1, 1, '2022-09-27 19:32:09', '2022-09-27 19:32:09'),
(709, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 5', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:32:09', '2022-09-27 19:32:09'),
(710, 'Delete Transfer Production', 'Hapus Transfer Produksi - X.KAY.EFT.1 - 1', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:32:23', '2022-09-27 19:32:23'),
(711, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:32:23', '2022-09-27 19:32:23'),
(712, 'Delete Transfer Production', 'Hapus Transfer Produksi - X.KAY.EFT.1 - 2', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:32:25', '2022-09-27 19:32:25'),
(713, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:32:25', '2022-09-27 19:32:25'),
(714, 'Delete Transfer Production', 'Hapus Transfer Produksi - X.KAY.EFT.1 - 3', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:32:26', '2022-09-27 19:32:26'),
(715, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:32:26', '2022-09-27 19:32:26'),
(716, 'Delete Transfer Production', 'Hapus Transfer Produksi - X.KAY.EFT.1 - 4', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:32:27', '2022-09-27 19:32:27'),
(717, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:32:27', '2022-09-27 19:32:27'),
(718, 'Delete Transfer Production', 'Hapus Transfer Produksi - X.KAY.EFT.1 - 5', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:32:27', '2022-09-27 19:32:27'),
(719, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:32:27', '2022-09-27 19:32:27'),
(720, 'Delete Transfer Production', 'Hapus Transfer Produksi Berhasil - 2022-09-27', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:32:33', '2022-09-27 19:32:33'),
(721, 'Add Transfer Production', 'Tambah Transfer Produksi. X.KAY.EFT.1 - 2022-09-27', 'success', 'plus', 1, 1, 1, '2022-09-27 19:32:42', '2022-09-27 19:32:42'),
(722, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 1', 'success', 'plus', 1, 1, 1, '2022-09-27 19:32:58', '2022-09-27 19:32:58'),
(723, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:32:58', '2022-09-27 19:32:58'),
(724, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 2', 'success', 'plus', 1, 1, 1, '2022-09-27 19:32:59', '2022-09-27 19:32:59'),
(725, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:32:59', '2022-09-27 19:32:59'),
(726, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 3', 'success', 'plus', 1, 1, 1, '2022-09-27 19:33:00', '2022-09-27 19:33:00'),
(727, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:33:00', '2022-09-27 19:33:00'),
(728, 'Add Demand', 'Tambah Permintaan 1 karung pada X.KAY.EFT.1', 'success', 'plus', 1, 1, 1, '2022-09-27 19:33:07', '2022-09-27 19:33:07'),
(729, 'Delete Transfer Production', 'Hapus Transfer Produksi - X.KAY.EFT.1 - 3', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:34:40', '2022-09-27 19:34:40'),
(730, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:34:40', '2022-09-27 19:34:40'),
(731, 'Delete Transfer Production', 'Hapus Transfer Produksi - X.KAY.EFT.1 - 2', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:34:41', '2022-09-27 19:34:41'),
(732, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:34:41', '2022-09-27 19:34:41'),
(733, 'Delete Transfer Production', 'Hapus Transfer Produksi - X.KAY.EFT.1 - 1', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:34:42', '2022-09-27 19:34:42'),
(734, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:34:42', '2022-09-27 19:34:42'),
(735, 'Delete Transfer Production', 'Hapus Transfer Produksi Berhasil - 2022-09-27', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:34:47', '2022-09-27 19:34:47'),
(736, 'Add Transfer Production', 'Tambah Transfer Produksi. X.KAY.EFT.1 - 2022-09-27', 'success', 'plus', 1, 1, 1, '2022-09-27 19:35:45', '2022-09-27 19:35:45'),
(737, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 1', 'success', 'plus', 1, 1, 1, '2022-09-27 19:35:55', '2022-09-27 19:35:55'),
(738, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:35:55', '2022-09-27 19:35:55'),
(739, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 2', 'success', 'plus', 1, 1, 1, '2022-09-27 19:35:56', '2022-09-27 19:35:56'),
(740, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:35:56', '2022-09-27 19:35:56'),
(741, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 3', 'success', 'plus', 1, 1, 1, '2022-09-27 19:35:57', '2022-09-27 19:35:57'),
(742, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:35:57', '2022-09-27 19:35:57'),
(743, 'Add Demand', 'Tambah Permintaan 1 karung pada X.KAY.EFT.1', 'success', 'plus', 1, 1, 1, '2022-09-27 19:36:03', '2022-09-27 19:36:03'),
(744, 'Delete Transfer Production', 'Hapus Transfer Produksi - X.KAY.EFT.1 - 3', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:38:03', '2022-09-27 19:38:03'),
(745, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:38:03', '2022-09-27 19:38:03'),
(746, 'Delete Transfer Production', 'Hapus Transfer Produksi - X.KAY.EFT.1 - 2', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:38:05', '2022-09-27 19:38:05'),
(747, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:38:05', '2022-09-27 19:38:05'),
(748, 'Delete Transfer Production', 'Hapus Transfer Produksi - X.KAY.EFT.1 - 1', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:38:06', '2022-09-27 19:38:06'),
(749, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:38:06', '2022-09-27 19:38:06'),
(750, 'Delete Transfer Production', 'Hapus Transfer Produksi Berhasil - 2022-09-27', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:42:07', '2022-09-27 19:42:07'),
(751, 'Add Transfer Production', 'Tambah Transfer Produksi. X.KAY.EFT.1 - 2022-09-27', 'success', 'plus', 1, 1, 1, '2022-09-27 19:42:16', '2022-09-27 19:42:16'),
(752, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 1', 'success', 'plus', 1, 1, 1, '2022-09-27 19:42:59', '2022-09-27 19:42:59'),
(753, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:42:59', '2022-09-27 19:42:59'),
(754, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 2', 'success', 'plus', 1, 1, 1, '2022-09-27 19:43:01', '2022-09-27 19:43:01'),
(755, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:43:01', '2022-09-27 19:43:01'),
(756, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 3', 'success', 'plus', 1, 1, 1, '2022-09-27 19:43:03', '2022-09-27 19:43:03'),
(757, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:43:03', '2022-09-27 19:43:03'),
(758, 'Delete Transfer Production', 'Hapus Transfer Produksi - X.KAY.EFT.1 - 3', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:43:07', '2022-09-27 19:43:07'),
(759, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:43:07', '2022-09-27 19:43:07'),
(760, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:46:32', '2022-09-27 19:46:32'),
(761, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:46:33', '2022-09-27 19:46:33'),
(762, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:46:34', '2022-09-27 19:46:34'),
(763, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:46:35', '2022-09-27 19:46:35'),
(764, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:46:36', '2022-09-27 19:46:36'),
(765, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:47:14', '2022-09-27 19:47:14'),
(766, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 19:47:29', '2022-09-27 19:47:29'),
(767, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 19:47:29', '2022-09-27 19:47:29'),
(768, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 19:47:29', '2022-09-27 19:47:29'),
(769, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 19:47:29', '2022-09-27 19:47:29'),
(770, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 19:47:29', '2022-09-27 19:47:29'),
(771, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:47:29', '2022-09-27 19:47:29'),
(772, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:47:40', '2022-09-27 19:47:40'),
(773, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:47:41', '2022-09-27 19:47:41'),
(774, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:47:42', '2022-09-27 19:47:42'),
(775, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:47:43', '2022-09-27 19:47:43'),
(776, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:47:45', '2022-09-27 19:47:45'),
(777, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:47:52', '2022-09-27 19:47:52'),
(778, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:47:52', '2022-09-27 19:47:52'),
(779, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 19:48:09', '2022-09-27 19:48:09'),
(780, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 19:48:09', '2022-09-27 19:48:09'),
(781, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 19:48:09', '2022-09-27 19:48:09'),
(782, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 19:48:09', '2022-09-27 19:48:09'),
(783, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 19:48:09', '2022-09-27 19:48:09'),
(784, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:48:09', '2022-09-27 19:48:09'),
(785, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 3', 'success', 'plus', 1, 1, 1, '2022-09-27 19:50:25', '2022-09-27 19:50:25'),
(786, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:50:25', '2022-09-27 19:50:25'),
(787, 'Delete Transfer Production', 'Hapus Transfer Produksi - X.KAY.EFT.1 - 3', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:50:32', '2022-09-27 19:50:32'),
(788, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:50:32', '2022-09-27 19:50:32'),
(789, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 3', 'success', 'plus', 1, 1, 1, '2022-09-27 19:50:39', '2022-09-27 19:50:39'),
(790, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:50:39', '2022-09-27 19:50:39'),
(791, 'Add Demand', 'Tambah Permintaan 1 karung pada X.KAY.EFT.1', 'success', 'plus', 1, 1, 1, '2022-09-27 19:50:44', '2022-09-27 19:50:44'),
(792, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 4', 'success', 'plus', 1, 1, 1, '2022-09-27 19:50:49', '2022-09-27 19:50:49'),
(793, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 4', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:50:49', '2022-09-27 19:50:49'),
(794, 'Delete Transfer Production', 'Hapus Transfer Produksi - X.KAY.EFT.1 - 4', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:50:53', '2022-09-27 19:50:53'),
(795, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:50:53', '2022-09-27 19:50:53'),
(796, 'Delete Transfer Production', 'Hapus Transfer Produksi - X.KAY.EFT.1 - 3', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:50:56', '2022-09-27 19:50:56'),
(797, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:50:56', '2022-09-27 19:50:56'),
(798, 'Delete Transfer Production', 'Hapus Transfer Produksi - X.KAY.EFT.1 - 2', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:50:56', '2022-09-27 19:50:56'),
(799, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:50:56', '2022-09-27 19:50:56'),
(800, 'Delete Transfer Production', 'Hapus Transfer Produksi - X.KAY.EFT.1 - 1', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:50:57', '2022-09-27 19:50:57'),
(801, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:50:57', '2022-09-27 19:50:57'),
(802, 'Delete Transfer Production', 'Hapus Transfer Produksi Berhasil - 2022-09-27', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:51:02', '2022-09-27 19:51:02'),
(803, 'Add Transfer Production', 'Tambah Transfer Produksi. X.KAY.EFT.1 - 2022-09-27', 'success', 'plus', 1, 1, 1, '2022-09-27 19:51:09', '2022-09-27 19:51:09'),
(804, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 1', 'success', 'plus', 1, 1, 1, '2022-09-27 19:51:27', '2022-09-27 19:51:27'),
(805, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:51:27', '2022-09-27 19:51:27'),
(806, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 2', 'success', 'plus', 1, 1, 1, '2022-09-27 19:51:27', '2022-09-27 19:51:27'),
(807, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:51:27', '2022-09-27 19:51:27'),
(808, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 3', 'success', 'plus', 1, 1, 1, '2022-09-27 19:51:28', '2022-09-27 19:51:28'),
(809, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:51:28', '2022-09-27 19:51:28'),
(810, 'Delete Transfer Production', 'Hapus Transfer Produksi - X.KAY.EFT.1 - 1', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:51:31', '2022-09-27 19:51:31'),
(811, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:51:31', '2022-09-27 19:51:31'),
(812, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KAY.EFT.1 - 1', 'success', 'plus', 1, 1, 1, '2022-09-27 19:51:40', '2022-09-27 19:51:40'),
(813, 'Update Label Detail', 'Update Label Detail - X.KAY.EFT.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:51:40', '2022-09-27 19:51:40'),
(814, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - JAMUR', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:52:44', '2022-09-27 19:52:44'),
(815, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:52:46', '2022-09-27 19:52:46'),
(816, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - DEBU', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:52:46', '2022-09-27 19:52:46'),
(817, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - BWP', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:52:48', '2022-09-27 19:52:48'),
(818, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Kulit Tempel', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:52:49', '2022-09-27 19:52:49'),
(819, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:53:47', '2022-09-27 19:53:47'),
(820, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:53:49', '2022-09-27 19:53:49'),
(821, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:53:50', '2022-09-27 19:53:50'),
(822, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:53:58', '2022-09-27 19:53:58'),
(823, 'Delete Cutting', 'Delete Cutting - X.OLV.RZA.1 - 1 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:53:58', '2022-09-27 19:53:58'),
(824, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:53:59', '2022-09-27 19:53:59'),
(825, 'Delete Cutting', 'Delete Cutting - X.OLV.RZA.1 - 1 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:53:59', '2022-09-27 19:53:59'),
(826, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:54:01', '2022-09-27 19:54:01'),
(827, 'Delete Cutting', 'Delete Cutting - X.OLV.RZA.1 - 1 - BWP', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:54:01', '2022-09-27 19:54:01'),
(828, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:54:02', '2022-09-27 19:54:02'),
(829, 'Delete Cutting', 'Delete Cutting - X.OLV.RZA.1 - 1 - BWP', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:54:02', '2022-09-27 19:54:02'),
(830, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:54:13', '2022-09-27 19:54:13'),
(831, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:54:14', '2022-09-27 19:54:14'),
(832, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:54:15', '2022-09-27 19:54:15'),
(833, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:54:18', '2022-09-27 19:54:18'),
(834, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:54:20', '2022-09-27 19:54:20'),
(835, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:54:20', '2022-09-27 19:54:20'),
(836, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:54:20', '2022-09-27 19:54:20'),
(837, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:54:24', '2022-09-27 19:54:24'),
(838, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:54:26', '2022-09-27 19:54:26'),
(839, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:54:30', '2022-09-27 19:54:30'),
(840, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:54:30', '2022-09-27 19:54:30'),
(841, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 19:54:49', '2022-09-27 19:54:49'),
(842, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:54:49', '2022-09-27 19:54:49'),
(843, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:55:03', '2022-09-27 19:55:03'),
(844, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:55:03', '2022-09-27 19:55:03'),
(845, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 19:55:10', '2022-09-27 19:55:10'),
(846, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:55:10', '2022-09-27 19:55:10'),
(847, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:55:16', '2022-09-27 19:55:16'),
(848, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 19:55:29', '2022-09-27 19:55:29'),
(849, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 19:55:29', '2022-09-27 19:55:29'),
(850, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 19:55:29', '2022-09-27 19:55:29'),
(851, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:55:29', '2022-09-27 19:55:29'),
(852, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:55:33', '2022-09-27 19:55:33'),
(853, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:55:39', '2022-09-27 19:55:39'),
(854, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:55:43', '2022-09-27 19:55:43'),
(855, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 19:56:34', '2022-09-27 19:56:34'),
(856, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 19:56:34', '2022-09-27 19:56:34'),
(857, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:56:34', '2022-09-27 19:56:34'),
(858, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:56:40', '2022-09-27 19:56:40'),
(859, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:56:45', '2022-09-27 19:56:45'),
(860, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 19:57:06', '2022-09-27 19:57:06'),
(861, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:57:06', '2022-09-27 19:57:06'),
(862, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:57:11', '2022-09-27 19:57:11'),
(863, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:57:17', '2022-09-27 19:57:17'),
(864, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:57:17', '2022-09-27 19:57:17'),
(865, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 19:58:36', '2022-09-27 19:58:36'),
(866, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:58:36', '2022-09-27 19:58:36'),
(867, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:58:40', '2022-09-27 19:58:40'),
(868, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:58:46', '2022-09-27 19:58:46'),
(869, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 19:58:46', '2022-09-27 19:58:46'),
(870, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 19:58:57', '2022-09-27 19:58:57'),
(871, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:58:57', '2022-09-27 19:58:57'),
(872, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:59:01', '2022-09-27 19:59:01'),
(873, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 19:59:22', '2022-09-27 19:59:22'),
(874, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:59:22', '2022-09-27 19:59:22'),
(875, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 19:59:26', '2022-09-27 19:59:26'),
(876, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:01:45', '2022-09-27 20:01:45'),
(877, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:01:49', '2022-09-27 20:01:49'),
(878, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:01:49', '2022-09-27 20:01:49'),
(879, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:01:54', '2022-09-27 20:01:54'),
(880, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:01:55', '2022-09-27 20:01:55'),
(881, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:01:56', '2022-09-27 20:01:56'),
(882, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:01:59', '2022-09-27 20:01:59'),
(883, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:02:00', '2022-09-27 20:02:00'),
(884, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:02:08', '2022-09-27 20:02:08'),
(885, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:02:08', '2022-09-27 20:02:08'),
(886, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:02:19', '2022-09-27 20:02:19'),
(887, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:02:19', '2022-09-27 20:02:19'),
(888, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:02:23', '2022-09-27 20:02:23'),
(889, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 20:02:43', '2022-09-27 20:02:43'),
(890, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 20:02:43', '2022-09-27 20:02:43'),
(891, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 20:02:43', '2022-09-27 20:02:43'),
(892, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:02:43', '2022-09-27 20:02:43'),
(893, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:02:47', '2022-09-27 20:02:47'),
(894, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:02:49', '2022-09-27 20:02:49'),
(895, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:02:52', '2022-09-27 20:02:52'),
(896, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 20:03:05', '2022-09-27 20:03:05'),
(897, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:03:05', '2022-09-27 20:03:05'),
(898, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 20:03:05', '2022-09-27 20:03:05'),
(899, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 20:03:05', '2022-09-27 20:03:05'),
(900, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 20:03:05', '2022-09-27 20:03:05'),
(901, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:03:05', '2022-09-27 20:03:05'),
(902, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:03:10', '2022-09-27 20:03:10'),
(903, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:03:12', '2022-09-27 20:03:12'),
(904, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:03:15', '2022-09-27 20:03:15'),
(905, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:03:25', '2022-09-27 20:03:25'),
(906, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:03:28', '2022-09-27 20:03:28'),
(907, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:03:41', '2022-09-27 20:03:41'),
(908, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:03:41', '2022-09-27 20:03:41'),
(909, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:03:45', '2022-09-27 20:03:45'),
(910, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 20:04:06', '2022-09-27 20:04:06'),
(911, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:04:06', '2022-09-27 20:04:06'),
(912, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:04:10', '2022-09-27 20:04:10'),
(913, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 20:04:33', '2022-09-27 20:04:33'),
(914, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 20:04:33', '2022-09-27 20:04:33'),
(915, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 20:04:33', '2022-09-27 20:04:33'),
(916, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:04:33', '2022-09-27 20:04:33'),
(917, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:04:38', '2022-09-27 20:04:38'),
(918, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:04:45', '2022-09-27 20:04:45'),
(919, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:04:48', '2022-09-27 20:04:48'),
(920, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 20:05:05', '2022-09-27 20:05:05'),
(921, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:05:05', '2022-09-27 20:05:05'),
(922, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 20:05:05', '2022-09-27 20:05:05'),
(923, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 20:05:05', '2022-09-27 20:05:05'),
(924, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 20:05:05', '2022-09-27 20:05:05'),
(925, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:05:05', '2022-09-27 20:05:05'),
(926, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:09:46', '2022-09-27 20:09:46'),
(927, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:09:48', '2022-09-27 20:09:48'),
(928, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:09:49', '2022-09-27 20:09:49'),
(929, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:09:50', '2022-09-27 20:09:50'),
(930, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:09:51', '2022-09-27 20:09:51'),
(931, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:09:58', '2022-09-27 20:09:58'),
(932, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:09:58', '2022-09-27 20:09:58'),
(933, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 20:10:11', '2022-09-27 20:10:11'),
(934, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:10:11', '2022-09-27 20:10:11'),
(935, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:10:16', '2022-09-27 20:10:16'),
(936, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:10:22', '2022-09-27 20:10:22'),
(937, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:10:38', '2022-09-27 20:10:38'),
(938, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 20:10:38', '2022-09-27 20:10:38'),
(939, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 20:10:38', '2022-09-27 20:10:38'),
(940, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 20:10:38', '2022-09-27 20:10:38'),
(941, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 20:10:38', '2022-09-27 20:10:38'),
(942, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:10:38', '2022-09-27 20:10:38'),
(943, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:11:34', '2022-09-27 20:11:34'),
(944, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 20:11:47', '2022-09-27 20:11:47'),
(945, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:11:47', '2022-09-27 20:11:47'),
(946, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 20:11:47', '2022-09-27 20:11:47'),
(947, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 20:11:47', '2022-09-27 20:11:47'),
(948, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 20:11:47', '2022-09-27 20:11:47'),
(949, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:11:47', '2022-09-27 20:11:47'),
(950, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:11:55', '2022-09-27 20:11:55'),
(951, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:12:00', '2022-09-27 20:12:00'),
(952, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:12:02', '2022-09-27 20:12:02'),
(953, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:12:08', '2022-09-27 20:12:08'),
(954, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:12:11', '2022-09-27 20:12:11'),
(955, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:12:12', '2022-09-27 20:12:12'),
(956, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:12:13', '2022-09-27 20:12:13'),
(957, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:12:14', '2022-09-27 20:12:14'),
(958, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:12:15', '2022-09-27 20:12:15'),
(959, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:12:16', '2022-09-27 20:12:16'),
(960, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 20:13:02', '2022-09-27 20:13:02'),
(961, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:13:02', '2022-09-27 20:13:02'),
(962, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 20:13:02', '2022-09-27 20:13:02'),
(963, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 20:13:02', '2022-09-27 20:13:02'),
(964, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 20:13:02', '2022-09-27 20:13:02'),
(965, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:13:02', '2022-09-27 20:13:02'),
(966, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:13:46', '2022-09-27 20:13:46'),
(967, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:13:47', '2022-09-27 20:13:47'),
(968, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:13:48', '2022-09-27 20:13:48'),
(969, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:13:50', '2022-09-27 20:13:50'),
(970, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:13:50', '2022-09-27 20:13:50'),
(971, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:13:51', '2022-09-27 20:13:51'),
(972, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:13:52', '2022-09-27 20:13:52'),
(973, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:13:52', '2022-09-27 20:13:52'),
(974, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:13:53', '2022-09-27 20:13:53'),
(975, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:13:54', '2022-09-27 20:13:54'),
(976, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Kulit Tempel', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:13:59', '2022-09-27 20:13:59'),
(977, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - BWP', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:14:00', '2022-09-27 20:14:00'),
(978, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:14:01', '2022-09-27 20:14:01'),
(979, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:14:02', '2022-09-27 20:14:02'),
(980, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:14:03', '2022-09-27 20:14:03'),
(981, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:14:03', '2022-09-27 20:14:03'),
(982, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:14:04', '2022-09-27 20:14:04'),
(983, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:14:05', '2022-09-27 20:14:05'),
(984, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:14:06', '2022-09-27 20:14:06');
INSERT INTO `histories` (`id`, `name_history`, `content_history`, `alert_history`, `action_history`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(985, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - JAMUR', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:14:06', '2022-09-27 20:14:06'),
(986, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - DEBU', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:14:08', '2022-09-27 20:14:08'),
(987, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:14:09', '2022-09-27 20:14:09'),
(988, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:14:10', '2022-09-27 20:14:10'),
(989, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:14:11', '2022-09-27 20:14:11'),
(990, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:14:12', '2022-09-27 20:14:12'),
(991, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:14:12', '2022-09-27 20:14:12'),
(992, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:14:14', '2022-09-27 20:14:14'),
(993, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:14:14', '2022-09-27 20:14:14'),
(994, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:14:18', '2022-09-27 20:14:18'),
(995, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:14:18', '2022-09-27 20:14:18'),
(996, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:14:19', '2022-09-27 20:14:19'),
(997, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:14:19', '2022-09-27 20:14:19'),
(998, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:14:23', '2022-09-27 20:14:23'),
(999, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:14:23', '2022-09-27 20:14:23'),
(1000, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 20:14:42', '2022-09-27 20:14:42'),
(1001, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 20:14:42', '2022-09-27 20:14:42'),
(1002, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 1 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 20:14:42', '2022-09-27 20:14:42'),
(1003, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:14:42', '2022-09-27 20:14:42'),
(1004, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:14:47', '2022-09-27 20:14:47'),
(1005, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:14:49', '2022-09-27 20:14:49'),
(1006, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:14:58', '2022-09-27 20:14:58'),
(1007, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 20:15:15', '2022-09-27 20:15:15'),
(1008, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:15:15', '2022-09-27 20:15:15'),
(1009, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 20:15:15', '2022-09-27 20:15:15'),
(1010, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 20:15:15', '2022-09-27 20:15:15'),
(1011, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 20:15:15', '2022-09-27 20:15:15'),
(1012, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:15:15', '2022-09-27 20:15:15'),
(1013, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:15:22', '2022-09-27 20:15:22'),
(1014, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:15:24', '2022-09-27 20:15:24'),
(1015, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:15:27', '2022-09-27 20:15:27'),
(1016, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:15:30', '2022-09-27 20:15:30'),
(1017, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:15:33', '2022-09-27 20:15:33'),
(1018, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:15:42', '2022-09-27 20:15:42'),
(1019, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:15:42', '2022-09-27 20:15:42'),
(1020, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:15:47', '2022-09-27 20:15:47'),
(1021, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 20:16:19', '2022-09-27 20:16:19'),
(1022, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:16:19', '2022-09-27 20:16:19'),
(1023, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:16:26', '2022-09-27 20:16:26'),
(1024, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 20:16:39', '2022-09-27 20:16:39'),
(1025, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:16:39', '2022-09-27 20:16:39'),
(1026, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:16:49', '2022-09-27 20:16:49'),
(1027, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 20:17:18', '2022-09-27 20:17:18'),
(1028, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 20:17:18', '2022-09-27 20:17:18'),
(1029, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 20:17:18', '2022-09-27 20:17:18'),
(1030, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:17:18', '2022-09-27 20:17:18'),
(1031, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:17:25', '2022-09-27 20:17:25'),
(1032, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:17:28', '2022-09-27 20:17:28'),
(1033, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:17:30', '2022-09-27 20:17:30'),
(1034, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 20:18:55', '2022-09-27 20:18:55'),
(1035, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:18:55', '2022-09-27 20:18:55'),
(1036, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 2 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:19:06', '2022-09-27 20:19:06'),
(1037, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 3 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 20:19:26', '2022-09-27 20:19:26'),
(1038, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 3 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 20:19:26', '2022-09-27 20:19:26'),
(1039, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 3 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 20:19:26', '2022-09-27 20:19:26'),
(1040, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:19:26', '2022-09-27 20:19:26'),
(1041, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 3 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:19:32', '2022-09-27 20:19:32'),
(1042, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 3 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:19:34', '2022-09-27 20:19:34'),
(1043, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 3 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:19:36', '2022-09-27 20:19:36'),
(1044, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:19:44', '2022-09-27 20:19:44'),
(1045, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 20:19:44', '2022-09-27 20:19:44'),
(1046, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:19:44', '2022-09-27 20:19:44'),
(1047, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:19:53', '2022-09-27 20:19:53'),
(1048, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:19:56', '2022-09-27 20:19:56'),
(1049, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 3 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:20:06', '2022-09-27 20:20:06'),
(1050, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:20:06', '2022-09-27 20:20:06'),
(1051, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:20:11', '2022-09-27 20:20:11'),
(1052, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 3 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 20:20:24', '2022-09-27 20:20:24'),
(1053, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:20:24', '2022-09-27 20:20:24'),
(1054, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 3 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:20:42', '2022-09-27 20:20:42'),
(1055, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 3 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 20:20:51', '2022-09-27 20:20:51'),
(1056, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:20:51', '2022-09-27 20:20:51'),
(1057, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:20:57', '2022-09-27 20:20:57'),
(1058, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 4 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 20:21:09', '2022-09-27 20:21:09'),
(1059, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 4 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 20:21:09', '2022-09-27 20:21:09'),
(1060, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 4 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 20:21:09', '2022-09-27 20:21:09'),
(1061, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 4', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:21:09', '2022-09-27 20:21:09'),
(1062, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 4 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:21:18', '2022-09-27 20:21:18'),
(1063, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 4 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:21:20', '2022-09-27 20:21:20'),
(1064, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 4 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:21:23', '2022-09-27 20:21:23'),
(1065, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 4 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 20:21:50', '2022-09-27 20:21:50'),
(1066, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 4 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:21:50', '2022-09-27 20:21:50'),
(1067, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 4', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:21:50', '2022-09-27 20:21:50'),
(1068, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 4 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:21:56', '2022-09-27 20:21:56'),
(1069, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 4 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:22:00', '2022-09-27 20:22:00'),
(1070, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 4 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:22:08', '2022-09-27 20:22:08'),
(1071, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 4 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:22:08', '2022-09-27 20:22:08'),
(1072, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 4 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:22:12', '2022-09-27 20:22:12'),
(1073, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 4 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 20:22:21', '2022-09-27 20:22:21'),
(1074, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 4', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:22:21', '2022-09-27 20:22:21'),
(1075, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 4 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:22:31', '2022-09-27 20:22:31'),
(1076, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 4 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 20:23:23', '2022-09-27 20:23:23'),
(1077, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 4', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:23:23', '2022-09-27 20:23:23'),
(1078, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 4 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:23:28', '2022-09-27 20:23:28'),
(1079, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 5 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 20:23:38', '2022-09-27 20:23:38'),
(1080, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 5 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 20:23:38', '2022-09-27 20:23:38'),
(1081, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 5 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 20:23:38', '2022-09-27 20:23:38'),
(1082, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 5', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:23:38', '2022-09-27 20:23:38'),
(1083, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 5 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:23:43', '2022-09-27 20:23:43'),
(1084, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 5 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:23:45', '2022-09-27 20:23:45'),
(1085, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 5 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:23:48', '2022-09-27 20:23:48'),
(1086, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 5 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:24:01', '2022-09-27 20:24:01'),
(1087, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 5', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:24:01', '2022-09-27 20:24:01'),
(1088, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 5 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:24:18', '2022-09-27 20:24:18'),
(1089, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 5 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:24:29', '2022-09-27 20:24:29'),
(1090, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 5 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:24:29', '2022-09-27 20:24:29'),
(1091, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 5 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:24:33', '2022-09-27 20:24:33'),
(1092, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 5 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 20:24:49', '2022-09-27 20:24:49'),
(1093, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 5', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:24:49', '2022-09-27 20:24:49'),
(1094, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 5 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:25:01', '2022-09-27 20:25:01'),
(1095, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 5 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:25:08', '2022-09-27 20:25:08'),
(1096, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 5', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:25:08', '2022-09-27 20:25:08'),
(1097, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 5 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:25:24', '2022-09-27 20:25:24'),
(1098, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 5 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:25:53', '2022-09-27 20:25:53'),
(1099, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 5 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:25:53', '2022-09-27 20:25:53'),
(1100, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 5 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:26:01', '2022-09-27 20:26:01'),
(1101, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 5 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 20:26:19', '2022-09-27 20:26:19'),
(1102, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 5', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:26:19', '2022-09-27 20:26:19'),
(1103, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 5 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:26:30', '2022-09-27 20:26:30'),
(1104, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 5 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 20:26:45', '2022-09-27 20:26:45'),
(1105, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 5', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:26:45', '2022-09-27 20:26:45'),
(1106, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 5 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:26:54', '2022-09-27 20:26:54'),
(1107, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 6 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 20:27:10', '2022-09-27 20:27:10'),
(1108, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 6 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 20:27:10', '2022-09-27 20:27:10'),
(1109, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 6 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 20:27:10', '2022-09-27 20:27:10'),
(1110, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 6', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:27:10', '2022-09-27 20:27:10'),
(1111, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 6 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:27:22', '2022-09-27 20:27:22'),
(1112, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 6 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:27:25', '2022-09-27 20:27:25'),
(1113, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 6 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:27:27', '2022-09-27 20:27:27'),
(1114, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 6 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:27:41', '2022-09-27 20:27:41'),
(1115, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 6', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:27:41', '2022-09-27 20:27:41'),
(1116, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 6 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:29:39', '2022-09-27 20:29:39'),
(1117, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 6 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:29:40', '2022-09-27 20:29:40'),
(1118, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 6 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:29:41', '2022-09-27 20:29:41'),
(1119, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 5 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:29:43', '2022-09-27 20:29:43'),
(1120, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 6 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:29:53', '2022-09-27 20:29:53'),
(1121, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 5 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:30:08', '2022-09-27 20:30:08'),
(1122, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 5 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:30:08', '2022-09-27 20:30:08'),
(1123, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 5 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:30:17', '2022-09-27 20:30:17'),
(1124, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 5 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:30:39', '2022-09-27 20:30:39'),
(1125, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 5 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:30:47', '2022-09-27 20:30:47'),
(1126, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 5 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:31:42', '2022-09-27 20:31:42'),
(1127, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 5 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:31:42', '2022-09-27 20:31:42'),
(1128, 'Add Transfer Production', 'Tambah Transfer Produksi. X.OLV.RZA.1 - 2022-09-27', 'success', 'plus', 1, 1, 1, '2022-09-27 20:46:19', '2022-09-27 20:46:19'),
(1129, 'Add Transfer Production', 'Tambah Transfer Produksi. X.OLV.RZA.1 - 2022-09-27', 'success', 'plus', 1, 1, 1, '2022-09-27 20:49:43', '2022-09-27 20:49:43'),
(1130, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:50:57', '2022-09-27 20:50:57'),
(1131, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:50:58', '2022-09-27 20:50:58'),
(1132, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:51:00', '2022-09-27 20:51:00'),
(1133, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:01', '2022-09-27 20:51:01'),
(1134, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:02', '2022-09-27 20:51:02'),
(1135, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:03', '2022-09-27 20:51:03'),
(1136, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:03', '2022-09-27 20:51:03'),
(1137, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:04', '2022-09-27 20:51:04'),
(1138, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:05', '2022-09-27 20:51:05'),
(1139, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:05', '2022-09-27 20:51:05'),
(1140, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 3 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:51:07', '2022-09-27 20:51:07'),
(1141, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 4 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:07', '2022-09-27 20:51:07'),
(1142, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 4 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:08', '2022-09-27 20:51:08'),
(1143, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 4 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:08', '2022-09-27 20:51:08'),
(1144, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 4 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:51:09', '2022-09-27 20:51:09'),
(1145, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 5 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:10', '2022-09-27 20:51:10'),
(1146, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 5 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:11', '2022-09-27 20:51:11'),
(1147, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 5 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:12', '2022-09-27 20:51:12'),
(1148, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Kulit Tempel', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:14', '2022-09-27 20:51:14'),
(1149, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - BWP', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:15', '2022-09-27 20:51:15'),
(1150, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:51:16', '2022-09-27 20:51:16'),
(1151, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - JAMUR', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:17', '2022-09-27 20:51:17'),
(1152, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - DEBU', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:18', '2022-09-27 20:51:18'),
(1153, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:51:18', '2022-09-27 20:51:18'),
(1154, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - JAMUR', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:18', '2022-09-27 20:51:18'),
(1155, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 3 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:51:19', '2022-09-27 20:51:19'),
(1156, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - JAMUR', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:20', '2022-09-27 20:51:20'),
(1157, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 4 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:51:21', '2022-09-27 20:51:21'),
(1158, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 4 - JAMUR', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:21', '2022-09-27 20:51:21'),
(1159, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 5 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:51:22', '2022-09-27 20:51:22'),
(1160, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 5 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:22', '2022-09-27 20:51:22'),
(1161, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:51:26', '2022-09-27 20:51:26'),
(1162, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:26', '2022-09-27 20:51:26'),
(1163, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:51:27', '2022-09-27 20:51:27'),
(1164, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 3 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:27', '2022-09-27 20:51:27'),
(1165, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 4 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:51:28', '2022-09-27 20:51:28'),
(1166, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 4 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:28', '2022-09-27 20:51:28'),
(1167, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:51:31', '2022-09-27 20:51:31'),
(1168, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:31', '2022-09-27 20:51:31'),
(1169, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:51:32', '2022-09-27 20:51:32'),
(1170, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 3 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:32', '2022-09-27 20:51:32'),
(1171, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 4 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:51:33', '2022-09-27 20:51:33'),
(1172, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 4 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:51:33', '2022-09-27 20:51:33'),
(1173, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 20:52:03', '2022-09-27 20:52:03'),
(1174, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 20:52:03', '2022-09-27 20:52:03'),
(1175, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 1 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 20:52:03', '2022-09-27 20:52:03'),
(1176, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:52:03', '2022-09-27 20:52:03'),
(1177, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:52:12', '2022-09-27 20:52:12'),
(1178, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:52:14', '2022-09-27 20:52:14'),
(1179, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:52:16', '2022-09-27 20:52:16'),
(1180, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:53:52', '2022-09-27 20:53:52'),
(1181, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 20:53:52', '2022-09-27 20:53:52'),
(1182, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 20:53:52', '2022-09-27 20:53:52'),
(1183, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 20:53:52', '2022-09-27 20:53:52'),
(1184, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 20:53:52', '2022-09-27 20:53:52'),
(1185, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:53:52', '2022-09-27 20:53:52'),
(1186, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:54:03', '2022-09-27 20:54:03'),
(1187, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:54:34', '2022-09-27 20:54:34'),
(1188, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:54:37', '2022-09-27 20:54:37'),
(1189, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:54:43', '2022-09-27 20:54:43'),
(1190, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:54:47', '2022-09-27 20:54:47'),
(1191, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:55:09', '2022-09-27 20:55:09'),
(1192, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:55:09', '2022-09-27 20:55:09'),
(1193, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:55:12', '2022-09-27 20:55:12'),
(1194, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 20:55:21', '2022-09-27 20:55:21'),
(1195, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:55:21', '2022-09-27 20:55:21'),
(1196, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:55:30', '2022-09-27 20:55:30'),
(1197, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:56:19', '2022-09-27 20:56:19'),
(1198, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:56:19', '2022-09-27 20:56:19'),
(1199, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:56:27', '2022-09-27 20:56:27'),
(1200, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:57:07', '2022-09-27 20:57:07'),
(1201, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:57:07', '2022-09-27 20:57:07'),
(1202, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:57:13', '2022-09-27 20:57:13'),
(1203, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 20:57:28', '2022-09-27 20:57:28'),
(1204, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:57:28', '2022-09-27 20:57:28'),
(1205, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:57:35', '2022-09-27 20:57:35'),
(1206, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 20:58:08', '2022-09-27 20:58:08'),
(1207, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 20:58:08', '2022-09-27 20:58:08'),
(1208, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 20:58:08', '2022-09-27 20:58:08'),
(1209, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:58:08', '2022-09-27 20:58:08'),
(1210, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:58:15', '2022-09-27 20:58:15'),
(1211, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:58:17', '2022-09-27 20:58:17'),
(1212, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:58:19', '2022-09-27 20:58:19'),
(1213, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 20:58:29', '2022-09-27 20:58:29'),
(1214, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:58:29', '2022-09-27 20:58:29'),
(1215, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 20:58:29', '2022-09-27 20:58:29'),
(1216, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 20:58:29', '2022-09-27 20:58:29'),
(1217, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 20:58:29', '2022-09-27 20:58:29'),
(1218, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:58:29', '2022-09-27 20:58:29'),
(1219, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:58:47', '2022-09-27 20:58:47'),
(1220, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:58:48', '2022-09-27 20:58:48'),
(1221, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:58:49', '2022-09-27 20:58:49'),
(1222, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:58:50', '2022-09-27 20:58:50'),
(1223, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:58:51', '2022-09-27 20:58:51'),
(1224, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:58:59', '2022-09-27 20:58:59'),
(1225, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 20:59:10', '2022-09-27 20:59:10'),
(1226, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:59:10', '2022-09-27 20:59:10'),
(1227, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 20:59:10', '2022-09-27 20:59:10'),
(1228, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 20:59:10', '2022-09-27 20:59:10'),
(1229, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 20:59:10', '2022-09-27 20:59:10'),
(1230, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:59:10', '2022-09-27 20:59:10'),
(1231, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:59:13', '2022-09-27 20:59:13'),
(1232, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:59:14', '2022-09-27 20:59:14'),
(1233, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:59:15', '2022-09-27 20:59:15'),
(1234, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:59:16', '2022-09-27 20:59:16'),
(1235, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:59:17', '2022-09-27 20:59:17'),
(1236, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:59:21', '2022-09-27 20:59:21'),
(1237, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 20:59:21', '2022-09-27 20:59:21'),
(1238, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 20:59:37', '2022-09-27 20:59:37'),
(1239, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 20:59:37', '2022-09-27 20:59:37'),
(1240, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 20:59:37', '2022-09-27 20:59:37'),
(1241, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 20:59:37', '2022-09-27 20:59:37'),
(1242, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 20:59:37', '2022-09-27 20:59:37'),
(1243, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 20:59:37', '2022-09-27 20:59:37'),
(1244, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:00:14', '2022-09-27 21:00:14'),
(1245, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:00:16', '2022-09-27 21:00:16'),
(1246, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:00:17', '2022-09-27 21:00:17'),
(1247, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:00:18', '2022-09-27 21:00:18'),
(1248, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 2 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:00:19', '2022-09-27 21:00:19'),
(1249, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 21:01:17', '2022-09-27 21:01:17'),
(1250, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:01:17', '2022-09-27 21:01:17'),
(1251, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:01:21', '2022-09-27 21:01:21'),
(1252, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:01:27', '2022-09-27 21:01:27'),
(1253, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:01:28', '2022-09-27 21:01:28'),
(1254, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:01:29', '2022-09-27 21:01:29'),
(1255, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:01:29', '2022-09-27 21:01:29'),
(1256, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 21:01:43', '2022-09-27 21:01:43'),
(1257, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:01:43', '2022-09-27 21:01:43'),
(1258, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:01:48', '2022-09-27 21:01:48'),
(1259, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 21:01:57', '2022-09-27 21:01:57'),
(1260, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 21:01:57', '2022-09-27 21:01:57'),
(1261, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 21:01:57', '2022-09-27 21:01:57'),
(1262, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:01:57', '2022-09-27 21:01:57'),
(1263, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:02:02', '2022-09-27 21:02:02'),
(1264, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:02:03', '2022-09-27 21:02:03'),
(1265, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:02:04', '2022-09-27 21:02:04'),
(1266, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 21:02:08', '2022-09-27 21:02:08'),
(1267, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 21:02:08', '2022-09-27 21:02:08'),
(1268, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 21:02:08', '2022-09-27 21:02:08'),
(1269, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:02:08', '2022-09-27 21:02:08'),
(1270, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 21:02:18', '2022-09-27 21:02:18'),
(1271, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:02:18', '2022-09-27 21:02:18'),
(1272, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - DEBU', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:02:44', '2022-09-27 21:02:44'),
(1273, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - JAMUR', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:02:46', '2022-09-27 21:02:46'),
(1274, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - DEBU', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:02:48', '2022-09-27 21:02:48'),
(1275, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:02:49', '2022-09-27 21:02:49'),
(1276, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Kulit Tempel', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:02:50', '2022-09-27 21:02:50'),
(1277, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - BWP', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:02:50', '2022-09-27 21:02:50'),
(1278, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:02:51', '2022-09-27 21:02:51'),
(1279, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:02:55', '2022-09-27 21:02:55'),
(1280, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:02:55', '2022-09-27 21:02:55'),
(1281, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:03:00', '2022-09-27 21:03:00'),
(1282, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:03:01', '2022-09-27 21:03:01'),
(1283, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:03:01', '2022-09-27 21:03:01'),
(1284, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:03:01', '2022-09-27 21:03:01'),
(1285, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:03:02', '2022-09-27 21:03:02'),
(1286, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:03:03', '2022-09-27 21:03:03'),
(1287, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:03:03', '2022-09-27 21:03:03'),
(1288, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 1 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:03:04', '2022-09-27 21:03:04'),
(1289, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:03:07', '2022-09-27 21:03:07'),
(1290, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 21:04:56', '2022-09-27 21:04:56'),
(1291, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 21:04:56', '2022-09-27 21:04:56'),
(1292, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 1 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 21:04:56', '2022-09-27 21:04:56'),
(1293, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:04:56', '2022-09-27 21:04:56'),
(1294, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:05:04', '2022-09-27 21:05:04'),
(1295, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:05:04', '2022-09-27 21:05:04'),
(1296, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:05:05', '2022-09-27 21:05:05'),
(1297, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 21:05:29', '2022-09-27 21:05:29'),
(1298, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 21:05:29', '2022-09-27 21:05:29'),
(1299, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 1 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 21:05:29', '2022-09-27 21:05:29'),
(1300, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:05:29', '2022-09-27 21:05:29'),
(1301, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 21:05:46', '2022-09-27 21:05:46'),
(1302, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 21:05:46', '2022-09-27 21:05:46'),
(1303, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 21:05:46', '2022-09-27 21:05:46'),
(1304, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 21:05:46', '2022-09-27 21:05:46'),
(1305, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 21:05:46', '2022-09-27 21:05:46'),
(1306, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:05:46', '2022-09-27 21:05:46'),
(1307, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:13:48', '2022-09-27 21:13:48');
INSERT INTO `histories` (`id`, `name_history`, `content_history`, `alert_history`, `action_history`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(1308, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:13:48', '2022-09-27 21:13:48'),
(1309, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:13:56', '2022-09-27 21:13:56'),
(1310, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:13:57', '2022-09-27 21:13:57'),
(1311, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:13:57', '2022-09-27 21:13:57'),
(1312, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:14:00', '2022-09-27 21:14:00'),
(1313, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:14:01', '2022-09-27 21:14:01'),
(1314, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:14:01', '2022-09-27 21:14:01'),
(1315, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:14:02', '2022-09-27 21:14:02'),
(1316, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:14:03', '2022-09-27 21:14:03'),
(1317, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 21:14:19', '2022-09-27 21:14:19'),
(1318, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 21:14:19', '2022-09-27 21:14:19'),
(1319, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 1 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 21:14:19', '2022-09-27 21:14:19'),
(1320, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:14:19', '2022-09-27 21:14:19'),
(1321, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:14:25', '2022-09-27 21:14:25'),
(1322, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:14:29', '2022-09-27 21:14:29'),
(1323, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:14:33', '2022-09-27 21:14:33'),
(1324, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 21:15:11', '2022-09-27 21:15:11'),
(1325, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 21:15:11', '2022-09-27 21:15:11'),
(1326, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 21:15:11', '2022-09-27 21:15:11'),
(1327, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 21:15:11', '2022-09-27 21:15:11'),
(1328, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 21:15:11', '2022-09-27 21:15:11'),
(1329, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:15:11', '2022-09-27 21:15:11'),
(1330, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:15:25', '2022-09-27 21:15:25'),
(1331, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:15:28', '2022-09-27 21:15:28'),
(1332, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:15:31', '2022-09-27 21:15:31'),
(1333, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:15:34', '2022-09-27 21:15:34'),
(1334, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:15:38', '2022-09-27 21:15:38'),
(1335, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 21:15:50', '2022-09-27 21:15:50'),
(1336, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:15:50', '2022-09-27 21:15:50'),
(1337, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:15:54', '2022-09-27 21:15:54'),
(1338, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 21:16:00', '2022-09-27 21:16:00'),
(1339, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:16:00', '2022-09-27 21:16:00'),
(1340, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:16:20', '2022-09-27 21:16:20'),
(1341, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 21:16:28', '2022-09-27 21:16:28'),
(1342, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:16:28', '2022-09-27 21:16:28'),
(1343, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:16:35', '2022-09-27 21:16:35'),
(1344, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 21:16:50', '2022-09-27 21:16:50'),
(1345, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:16:50', '2022-09-27 21:16:50'),
(1346, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:16:53', '2022-09-27 21:16:53'),
(1347, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 21:17:11', '2022-09-27 21:17:11'),
(1348, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:17:11', '2022-09-27 21:17:11'),
(1349, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:17:24', '2022-09-27 21:17:24'),
(1350, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 21:17:41', '2022-09-27 21:17:41'),
(1351, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:17:41', '2022-09-27 21:17:41'),
(1352, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:17:45', '2022-09-27 21:17:45'),
(1353, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 21:18:04', '2022-09-27 21:18:04'),
(1354, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 21:18:04', '2022-09-27 21:18:04'),
(1355, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 21:18:04', '2022-09-27 21:18:04'),
(1356, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:18:04', '2022-09-27 21:18:04'),
(1357, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:18:14', '2022-09-27 21:18:14'),
(1358, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:18:16', '2022-09-27 21:18:16'),
(1359, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:18:18', '2022-09-27 21:18:18'),
(1360, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 21:18:28', '2022-09-27 21:18:28'),
(1361, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 21:18:28', '2022-09-27 21:18:28'),
(1362, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 21:18:28', '2022-09-27 21:18:28'),
(1363, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 21:18:28', '2022-09-27 21:18:28'),
(1364, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 21:18:28', '2022-09-27 21:18:28'),
(1365, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:18:28', '2022-09-27 21:18:28'),
(1366, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - JAMUR', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:19:24', '2022-09-27 21:19:24'),
(1367, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - DEBU', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:19:27', '2022-09-27 21:19:27'),
(1368, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - BWP', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:19:28', '2022-09-27 21:19:28'),
(1369, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:19:29', '2022-09-27 21:19:29'),
(1370, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Kulit Tempel', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:19:30', '2022-09-27 21:19:30'),
(1371, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:19:34', '2022-09-27 21:19:34'),
(1372, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:19:34', '2022-09-27 21:19:34'),
(1373, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:19:35', '2022-09-27 21:19:35'),
(1374, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:19:35', '2022-09-27 21:19:35'),
(1375, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 21:19:46', '2022-09-27 21:19:46'),
(1376, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:19:46', '2022-09-27 21:19:46'),
(1377, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:19:51', '2022-09-27 21:19:51'),
(1378, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 21:20:01', '2022-09-27 21:20:01'),
(1379, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:20:01', '2022-09-27 21:20:01'),
(1380, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:20:05', '2022-09-27 21:20:05'),
(1381, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 21:20:24', '2022-09-27 21:20:24'),
(1382, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 21:20:24', '2022-09-27 21:20:24'),
(1383, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 21:20:24', '2022-09-27 21:20:24'),
(1384, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:20:24', '2022-09-27 21:20:24'),
(1385, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:20:28', '2022-09-27 21:20:28'),
(1386, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:20:30', '2022-09-27 21:20:30'),
(1387, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:20:32', '2022-09-27 21:20:32'),
(1388, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:20:44', '2022-09-27 21:20:44'),
(1389, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:20:45', '2022-09-27 21:20:45'),
(1390, 'Delete Sortir', 'Delete Sortir - X.OLV.RZA.1 - 2 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:20:45', '2022-09-27 21:20:45'),
(1391, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 21:20:53', '2022-09-27 21:20:53'),
(1392, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 21:20:53', '2022-09-27 21:20:53'),
(1393, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 2 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 21:20:53', '2022-09-27 21:20:53'),
(1394, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:20:53', '2022-09-27 21:20:53'),
(1395, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:20:59', '2022-09-27 21:20:59'),
(1396, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:21:01', '2022-09-27 21:21:01'),
(1397, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 2 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:21:03', '2022-09-27 21:21:03'),
(1398, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 21:21:46', '2022-09-27 21:21:46'),
(1399, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 21:21:46', '2022-09-27 21:21:46'),
(1400, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 21:21:46', '2022-09-27 21:21:46'),
(1401, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 21:21:46', '2022-09-27 21:21:46'),
(1402, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 2 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 21:21:46', '2022-09-27 21:21:46'),
(1403, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:21:46', '2022-09-27 21:21:46'),
(1404, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 3 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 21:24:49', '2022-09-27 21:24:49'),
(1405, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 3 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 21:24:49', '2022-09-27 21:24:49'),
(1406, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 3 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 21:24:49', '2022-09-27 21:24:49'),
(1407, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:24:49', '2022-09-27 21:24:49'),
(1408, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 3 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:24:56', '2022-09-27 21:24:56'),
(1409, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 3 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:24:58', '2022-09-27 21:24:58'),
(1410, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 3 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:25:00', '2022-09-27 21:25:00'),
(1411, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 21:25:13', '2022-09-27 21:25:13'),
(1412, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 21:25:13', '2022-09-27 21:25:13'),
(1413, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 21:25:13', '2022-09-27 21:25:13'),
(1414, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 21:25:13', '2022-09-27 21:25:13'),
(1415, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 21:25:13', '2022-09-27 21:25:13'),
(1416, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:25:13', '2022-09-27 21:25:13'),
(1417, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:25:32', '2022-09-27 21:25:32'),
(1418, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:25:34', '2022-09-27 21:25:34'),
(1419, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:25:37', '2022-09-27 21:25:37'),
(1420, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:25:40', '2022-09-27 21:25:40'),
(1421, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:25:45', '2022-09-27 21:25:45'),
(1422, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 3 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 21:25:57', '2022-09-27 21:25:57'),
(1423, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:25:57', '2022-09-27 21:25:57'),
(1424, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:26:01', '2022-09-27 21:26:01'),
(1425, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 3 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 21:26:13', '2022-09-27 21:26:13'),
(1426, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:26:13', '2022-09-27 21:26:13'),
(1427, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 3 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:26:18', '2022-09-27 21:26:18'),
(1428, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 3 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 21:26:25', '2022-09-27 21:26:25'),
(1429, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:26:25', '2022-09-27 21:26:25'),
(1430, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:26:41', '2022-09-27 21:26:41'),
(1431, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:27:20', '2022-09-27 21:27:20'),
(1432, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 3 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 21:27:38', '2022-09-27 21:27:38'),
(1433, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 3 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 21:27:38', '2022-09-27 21:27:38'),
(1434, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 3 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 21:27:38', '2022-09-27 21:27:38'),
(1435, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 3 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 21:27:38', '2022-09-27 21:27:38'),
(1436, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 3 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 21:27:38', '2022-09-27 21:27:38'),
(1437, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:27:38', '2022-09-27 21:27:38'),
(1438, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:27:44', '2022-09-27 21:27:44'),
(1439, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:27:48', '2022-09-27 21:27:48'),
(1440, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:27:51', '2022-09-27 21:27:51'),
(1441, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:27:53', '2022-09-27 21:27:53'),
(1442, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 3 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:27:56', '2022-09-27 21:27:56'),
(1443, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 4 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 21:34:38', '2022-09-27 21:34:38'),
(1444, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 4 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-27 21:34:38', '2022-09-27 21:34:38'),
(1445, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.OLV.RZA.1 - 4 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-27 21:34:38', '2022-09-27 21:34:38'),
(1446, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 4', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:34:38', '2022-09-27 21:34:38'),
(1447, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 4 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:34:44', '2022-09-27 21:34:44'),
(1448, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 4 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:34:46', '2022-09-27 21:34:46'),
(1449, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 4 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:34:50', '2022-09-27 21:34:50'),
(1450, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 4 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-27 21:35:23', '2022-09-27 21:35:23'),
(1451, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 4 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 21:35:23', '2022-09-27 21:35:23'),
(1452, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 4 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-27 21:35:23', '2022-09-27 21:35:23'),
(1453, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 4 - DEBU', 'success', 'plus', 1, 1, 1, '2022-09-27 21:35:23', '2022-09-27 21:35:23'),
(1454, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 4 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-27 21:35:23', '2022-09-27 21:35:23'),
(1455, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 4', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:35:23', '2022-09-27 21:35:23'),
(1456, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 4 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:35:34', '2022-09-27 21:35:34'),
(1457, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 4 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:35:37', '2022-09-27 21:35:37'),
(1458, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 4 - DEBU', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:35:39', '2022-09-27 21:35:39'),
(1459, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 4 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:35:41', '2022-09-27 21:35:41'),
(1460, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 4 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:35:44', '2022-09-27 21:35:44'),
(1461, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 4 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 21:36:14', '2022-09-27 21:36:14'),
(1462, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 4 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:36:14', '2022-09-27 21:36:14'),
(1463, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 4 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:36:20', '2022-09-27 21:36:20'),
(1464, 'Add Sorting Reject', 'Tambah Sortir Reject - X.OLV.RZA.1 - 4 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-27 21:36:45', '2022-09-27 21:36:45'),
(1465, 'Update Cracking', 'Update Cracking - X.OLV.RZA.1 - 4', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:36:45', '2022-09-27 21:36:45'),
(1466, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 4 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:37:00', '2022-09-27 21:37:00'),
(1467, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.OLV.RZA.1 - 4 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-27 21:37:22', '2022-09-27 21:37:22'),
(1468, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 4', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:37:22', '2022-09-27 21:37:22'),
(1469, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.OLV.RZA.1 - 4 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:37:30', '2022-09-27 21:37:30'),
(1470, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:41:29', '2022-09-27 21:41:29'),
(1471, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:41:31', '2022-09-27 21:41:31'),
(1472, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:41:41', '2022-09-27 21:41:41'),
(1473, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:41:41', '2022-09-27 21:41:41'),
(1474, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-27 21:41:42', '2022-09-27 21:41:42'),
(1475, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-27 21:41:42', '2022-09-27 21:41:42'),
(1476, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Cloves Ab - X.OLV.RZA.1 - 1', 'success', 'plus', 1, 1, 1, '2022-09-27 21:56:42', '2022-09-27 21:56:42'),
(1477, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Cloves Ab - X.OLV.RZA.1 - 1', 'success', 'plus', 1, 1, 1, '2022-09-27 21:56:42', '2022-09-27 21:56:42'),
(1478, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Cloves Ss - X.OLV.RZA.1 - 2', 'success', 'plus', 1, 1, 1, '2022-09-27 21:56:51', '2022-09-27 21:56:51'),
(1479, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Cloves Ss - X.OLV.RZA.1 - 2', 'success', 'plus', 1, 1, 1, '2022-09-27 21:56:51', '2022-09-27 21:56:51'),
(1480, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2022-09-27 22:00:44', '2022-09-27 22:00:44'),
(1481, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Cloves Kulit - X.OLV.RZA.1 - 3', 'success', 'plus', 1, 1, 1, '2022-09-27 22:01:45', '2022-09-27 22:01:45'),
(1482, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Cloves Kulit - X.OLV.RZA.1 - 3', 'success', 'plus', 1, 1, 1, '2022-09-27 22:01:45', '2022-09-27 22:01:45'),
(1483, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 22:01:47', '2022-09-27 22:01:47'),
(1484, 'Delete Ultraviolet', 'Delete Ultraviolet - X.OLV.RZA.1 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 22:01:47', '2022-09-27 22:01:47'),
(1485, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 22:01:48', '2022-09-27 22:01:48'),
(1486, 'Delete Ultraviolet', 'Delete Ultraviolet - X.OLV.RZA.1 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 22:01:48', '2022-09-27 22:01:48'),
(1487, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 22:01:49', '2022-09-27 22:01:49'),
(1488, 'Delete Ultraviolet', 'Delete Ultraviolet - X.OLV.RZA.1 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 22:01:49', '2022-09-27 22:01:49'),
(1489, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Cloves Ab - X.OLV.RZA.1 - 1', 'success', 'plus', 1, 5, 5, '2022-09-27 22:02:53', '2022-09-27 22:02:53'),
(1490, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Cloves Ab - X.OLV.RZA.1 - 1', 'success', 'plus', 1, 5, 5, '2022-09-27 22:02:53', '2022-09-27 22:02:53'),
(1491, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Cloves Ss - X.OLV.RZA.1 - 2', 'success', 'plus', 1, 5, 5, '2022-09-27 22:03:02', '2022-09-27 22:03:02'),
(1492, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Cloves Ss - X.OLV.RZA.1 - 2', 'success', 'plus', 1, 5, 5, '2022-09-27 22:03:02', '2022-09-27 22:03:02'),
(1493, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-27 22:04:34', '2022-09-27 22:04:34'),
(1494, 'Delete Ultraviolet', 'Delete Ultraviolet - X.OLV.RZA.1 - Cloves Ss', 'danger', 'trash', 1, 1, 1, '2022-09-27 22:04:34', '2022-09-27 22:04:34'),
(1495, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 22:04:35', '2022-09-27 22:04:35'),
(1496, 'Delete Ultraviolet', 'Delete Ultraviolet - X.OLV.RZA.1 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 22:04:35', '2022-09-27 22:04:35'),
(1497, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Cloves Ab - X.OLV.RZA.1 - 1', 'success', 'plus', 1, 1, 1, '2022-09-27 22:04:48', '2022-09-27 22:04:48'),
(1498, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Cloves Ab - X.OLV.RZA.1 - 1', 'success', 'plus', 1, 1, 1, '2022-09-27 22:04:48', '2022-09-27 22:04:48'),
(1499, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Cloves Kulit - X.OLV.RZA.1 - 2', 'success', 'plus', 1, 1, 1, '2022-09-27 22:05:04', '2022-09-27 22:05:04'),
(1500, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Cloves Kulit - X.OLV.RZA.1 - 2', 'success', 'plus', 1, 1, 1, '2022-09-27 22:05:04', '2022-09-27 22:05:04'),
(1501, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-27 22:05:14', '2022-09-27 22:05:14'),
(1502, 'Delete Ultraviolet', 'Delete Ultraviolet - X.OLV.RZA.1 - Cloves Kulit', 'danger', 'trash', 1, 1, 1, '2022-09-27 22:05:14', '2022-09-27 22:05:14'),
(1503, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-27 22:05:16', '2022-09-27 22:05:16'),
(1504, 'Delete Ultraviolet', 'Delete Ultraviolet - X.OLV.RZA.1 - Cloves Ab', 'danger', 'trash', 1, 1, 1, '2022-09-27 22:05:16', '2022-09-27 22:05:16'),
(1505, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Cloves Ab - X.OLV.RZA.1 - 1', 'success', 'plus', 1, 1, 1, '2022-09-27 22:05:22', '2022-09-27 22:05:22'),
(1506, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Cloves Ab - X.OLV.RZA.1 - 1', 'success', 'plus', 1, 1, 1, '2022-09-27 22:05:22', '2022-09-27 22:05:22'),
(1507, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Cloves Ss - X.OLV.RZA.1 - 2', 'success', 'plus', 1, 1, 1, '2022-09-27 22:05:29', '2022-09-27 22:05:29'),
(1508, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Cloves Ss - X.OLV.RZA.1 - 2', 'success', 'plus', 1, 1, 1, '2022-09-27 22:05:29', '2022-09-27 22:05:29'),
(1509, 'Save Finish Ultraviolet', 'Simpan Finish Ultraviolet - Cloves Kulit - X.OLV.RZA.1 - 3', 'success', 'plus', 1, 1, 1, '2022-09-27 22:05:37', '2022-09-27 22:05:37'),
(1510, 'Save Reject Ultraviolet', 'Simpan Reject Ultraviolet - Cloves Kulit - X.OLV.RZA.1 - 3', 'success', 'plus', 1, 1, 1, '2022-09-27 22:05:37', '2022-09-27 22:05:37'),
(1511, 'Update Detail Label', 'Update Detail Label - X.KAY.EFT.1/1', 'warning', 'edit', 1, 5, 5, '2022-09-27 22:26:02', '2022-09-27 22:26:02'),
(1512, 'Print Detail Label', 'Print Detail Label - X.KAY.EFT.1/1', 'info', 'printer-fill', 1, 5, 5, '2022-09-27 22:26:03', '2022-09-27 22:26:03'),
(1513, 'Update Detail Label', 'Update Detail Label - X.KAY.EFT.1/1', 'warning', 'edit', 1, 5, 5, '2022-09-27 22:26:10', '2022-09-27 22:26:10'),
(1514, 'Print Detail Label', 'Print Detail Label - X.KAY.EFT.1/1', 'info', 'printer-fill', 1, 5, 5, '2022-09-27 22:26:10', '2022-09-27 22:26:10'),
(1515, 'Update Detail Label', 'Update Detail Label - X.KAY.EFT.1/1', 'warning', 'edit', 1, 5, 5, '2022-09-27 22:27:27', '2022-09-27 22:27:27'),
(1516, 'Print Detail Label', 'Print Detail Label - X.KAY.EFT.1/1', 'info', 'printer-fill', 1, 5, 5, '2022-09-27 22:27:27', '2022-09-27 22:27:27'),
(1517, 'Logout', 'Logout berhasil', 'success', 'user-remove', 1, 1, 1, '2022-09-27 22:30:08', '2022-09-27 22:30:08'),
(1518, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - Cloves Ab', 'warning', 'edit', 1, 5, 5, '2022-09-27 15:55:10', '2022-09-27 15:55:10'),
(1519, 'Delete Ultraviolet', 'Delete Ultraviolet - X.OLV.RZA.1 - Cloves Ab', 'danger', 'trash', 1, 5, 5, '2022-09-27 15:55:10', '2022-09-27 15:55:10'),
(1520, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - Cloves Kulit', 'warning', 'edit', 1, 5, 5, '2022-09-27 15:55:11', '2022-09-27 15:55:11'),
(1521, 'Delete Ultraviolet', 'Delete Ultraviolet - X.OLV.RZA.1 - Cloves Kulit', 'danger', 'trash', 1, 5, 5, '2022-09-27 15:55:11', '2022-09-27 15:55:11'),
(1522, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - Cloves Ss', 'warning', 'edit', 1, 5, 5, '2022-09-27 15:55:12', '2022-09-27 15:55:12'),
(1523, 'Delete Ultraviolet', 'Delete Ultraviolet - X.OLV.RZA.1 - Cloves Ss', 'danger', 'trash', 1, 5, 5, '2022-09-27 15:55:12', '2022-09-27 15:55:12'),
(1524, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 4 - Cloves Ss', 'warning', 'edit', 1, 5, 5, '2022-09-27 16:09:42', '2022-09-27 16:09:42'),
(1525, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 3 - Cloves Ss', 'warning', 'edit', 1, 5, 5, '2022-09-27 16:09:43', '2022-09-27 16:09:43'),
(1526, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 5, 5, '2022-09-27 16:09:48', '2022-09-27 16:09:48'),
(1527, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 5, 5, '2022-09-27 16:09:55', '2022-09-27 16:09:55'),
(1528, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 5, 5, '2022-09-27 16:09:56', '2022-09-27 16:09:56'),
(1529, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 4 - Pala Utuh', 'warning', 'edit', 1, 5, 5, '2022-09-27 16:10:03', '2022-09-27 16:10:03'),
(1530, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 4 - Pala Utuh', 'danger', 'trash', 1, 5, 5, '2022-09-27 16:10:03', '2022-09-27 16:10:03'),
(1531, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 5, 5, '2022-09-27 16:10:05', '2022-09-27 16:10:05'),
(1532, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 5, 5, '2022-09-27 16:10:05', '2022-09-27 16:10:05'),
(1533, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 3 - BWP', 'warning', 'edit', 1, 5, 5, '2022-09-27 16:10:26', '2022-09-27 16:10:26'),
(1534, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 3 - JAMUR', 'warning', 'edit', 1, 5, 5, '2022-09-27 16:10:33', '2022-09-27 16:10:33'),
(1535, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 4 - Pala Utuh', 'warning', 'edit', 1, 5, 5, '2022-09-27 16:10:35', '2022-09-27 16:10:35'),
(1536, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 3 - DEBU', 'warning', 'edit', 1, 5, 5, '2022-09-27 16:10:40', '2022-09-27 16:10:40'),
(1537, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 3 - Kulit Tempel', 'warning', 'edit', 1, 5, 5, '2022-09-27 16:10:42', '2022-09-27 16:10:42'),
(1538, 'Update Reprocess', 'Update Reproses - X.OLV.RZA.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 5, 5, '2022-09-27 16:10:49', '2022-09-27 16:10:49'),
(1539, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 5, 5, '2022-09-27 16:11:00', '2022-09-27 16:11:00'),
(1540, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 3 - Pala Utuh', 'danger', 'trash', 1, 5, 5, '2022-09-27 16:11:00', '2022-09-27 16:11:00'),
(1541, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 5, 5, '2022-09-27 16:11:57', '2022-09-27 16:11:57'),
(1542, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 3 - Pala Utuh', 'success', 'plus', 1, 5, 5, '2022-09-27 16:11:57', '2022-09-27 16:11:57'),
(1543, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 4 - Pala Utuh', 'success', 'plus', 1, 5, 5, '2022-09-27 16:11:57', '2022-09-27 16:11:57'),
(1544, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 5, 5, '2022-09-27 16:11:57', '2022-09-27 16:11:57'),
(1545, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 5, 5, '2022-09-27 16:11:57', '2022-09-27 16:11:57'),
(1546, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 4 - Pala Utuh', 'warning', 'edit', 1, 5, 5, '2022-09-27 16:11:57', '2022-09-27 16:11:57'),
(1547, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 5, 5, '2022-09-27 16:13:37', '2022-09-27 16:13:37'),
(1548, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 2 - Pala Utuh', 'success', 'plus', 1, 5, 5, '2022-09-27 16:13:53', '2022-09-27 16:13:53'),
(1549, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 5, 5, '2022-09-27 16:13:53', '2022-09-27 16:13:53'),
(1550, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 5, 5, '2022-09-27 16:14:03', '2022-09-27 16:14:03'),
(1551, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 5, 5, '2022-09-27 16:14:12', '2022-09-27 16:14:12'),
(1552, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 5, 5, '2022-09-27 16:14:16', '2022-09-27 16:14:16'),
(1553, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 5, 5, '2022-09-27 16:14:21', '2022-09-27 16:14:21'),
(1554, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.OLV.RZA.1 - 4 - Pala Utuh', 'warning', 'edit', 1, 5, 5, '2022-09-27 16:14:28', '2022-09-27 16:14:28'),
(1555, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 4 - JAMUR', 'success', 'plus', 1, 5, 5, '2022-09-28 06:53:08', '2022-09-28 06:53:08'),
(1556, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 4 - JAMUR', 'warning', 'edit', 1, 5, 5, '2022-09-28 06:53:08', '2022-09-28 06:53:08'),
(1557, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 4 - JAMUR', 'warning', 'edit', 1, 5, 5, '2022-09-28 06:54:59', '2022-09-28 06:54:59'),
(1558, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 4 - JAMUR', 'danger', 'trash', 1, 5, 5, '2022-09-28 06:54:59', '2022-09-28 06:54:59'),
(1559, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 5, 5, '2022-09-28 06:55:01', '2022-09-28 06:55:01'),
(1560, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 5, 5, '2022-09-28 06:55:01', '2022-09-28 06:55:01'),
(1561, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 5, 5, '2022-09-28 06:55:02', '2022-09-28 06:55:02'),
(1562, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 2 - Pala Utuh', 'danger', 'trash', 1, 5, 5, '2022-09-28 06:55:02', '2022-09-28 06:55:02'),
(1563, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 5, 5, '2022-09-28 06:55:03', '2022-09-28 06:55:03'),
(1564, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 3 - Pala Utuh', 'danger', 'trash', 1, 5, 5, '2022-09-28 06:55:03', '2022-09-28 06:55:03'),
(1565, 'Update Sorting', 'Update Sortir - X.OLV.RZA.1 - 4 - Pala Utuh', 'warning', 'edit', 1, 5, 5, '2022-09-28 06:55:04', '2022-09-28 06:55:04'),
(1566, 'Delete Reprocess', 'Delete Reproses - X.OLV.RZA.1 - 4 - Pala Utuh', 'danger', 'trash', 1, 5, 5, '2022-09-28 06:55:04', '2022-09-28 06:55:04'),
(1567, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'success', 'plus', 1, 5, 5, '2022-09-28 06:55:09', '2022-09-28 06:55:09'),
(1568, 'Update Sorting Reject', 'Update Sortir Reject - X.OLV.RZA.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 5, 5, '2022-09-28 06:55:09', '2022-09-28 06:55:09');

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
(1, 'X.OLV.RZA.1', 'XOLVRZA1', 1000, '1', 1, 1, 1, 6, 6, '2022-09-27 16:10:41', '2022-09-27 16:10:41'),
(2, 'X.KAY.EFT.1', 'XKAYEFT1', 1000, '1', 2, 2, 1, 1, 1, '2022-09-27 19:25:14', '2022-09-27 19:25:14');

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
(2, 1, 1, 98.00, 1.00, 97.00, 'X.OLV.RZA.1/1', 'XOLVRZA11', 1, 6, 6, '2022-09-27 16:11:03', '2022-09-27 16:14:52'),
(3, 1, 2, 98.00, 1.00, 97.00, 'X.OLV.RZA.1/2', 'XOLVRZA12', 1, 6, 6, '2022-09-27 16:11:12', '2022-09-27 16:14:53'),
(4, 1, 3, 98.00, 1.00, 97.00, 'X.OLV.RZA.1/3', 'XOLVRZA13', 1, 6, 6, '2022-09-27 16:11:18', '2022-09-27 16:14:55'),
(5, 1, 4, 98.00, 1.00, 97.00, 'X.OLV.RZA.1/4', 'XOLVRZA14', 1, 6, 6, '2022-09-27 16:11:25', '2022-09-27 16:14:56'),
(6, 1, 5, 98.00, 1.00, 97.00, 'X.OLV.RZA.1/5', 'XOLVRZA15', 1, 6, 6, '2022-09-27 16:11:31', '2022-09-27 16:14:57'),
(7, 1, 6, 98.00, 1.00, 97.00, 'X.OLV.RZA.1/6', 'XOLVRZA16', 1, 6, 6, '2022-09-27 16:11:38', '2022-09-27 16:15:00'),
(8, 1, 7, 98.00, 1.00, 97.00, 'X.OLV.RZA.1/7', 'XOLVRZA17', 1, 6, 6, '2022-09-27 16:11:43', '2022-09-27 16:15:09'),
(9, 2, 1, 81.00, 1.00, 80.00, 'X.KAY.EFT.1/1', 'XKAYEFT11', 1, 1, 5, '2022-09-27 19:25:22', '2022-09-27 22:27:27'),
(10, 2, 2, 81.00, 1.00, 80.00, 'X.KAY.EFT.1/2', 'XKAYEFT12', 1, 1, 1, '2022-09-27 19:25:29', '2022-09-27 19:51:27'),
(11, 2, 3, 81.00, 1.00, 80.00, 'X.KAY.EFT.1/3', 'XKAYEFT13', 1, 1, 1, '2022-09-27 19:25:34', '2022-09-27 19:51:28'),
(12, 2, 4, 90.00, 1.00, 89.00, 'X.KAY.EFT.1/4', 'XKAYEFT14', 0, 1, 1, '2022-09-27 19:27:54', '2022-09-27 19:50:53'),
(13, 2, 5, 91.00, 1.00, 90.00, 'X.KAY.EFT.1/5', 'XKAYEFT15', 0, 1, 1, '2022-09-27 19:27:59', '2022-09-27 19:32:27');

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
(1, 'A', 1, 6, 6, '2022-09-27 16:01:22', '2022-09-27 16:01:22'),
(2, 'B', 1, 6, 6, '2022-09-27 16:09:55', '2022-09-27 16:09:55'),
(3, 'C', 1, 6, 6, '2022-09-27 16:09:58', '2022-09-27 16:09:58'),
(4, 'D', 1, 6, 6, '2022-09-27 16:10:03', '2022-09-27 16:10:03');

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
(1, 'Supervisor', 'SUP', 'Kedatangan Bahan Baku,Transfer Produksi,Cracking', 1, 1, 1, '2022-09-27 08:56:19', '2022-09-27 08:56:19'),
(2, 'Super Admin', 'SA', 'Kedatangan Bahan Baku,Transfer Produksi,Cracking', 1, 1, 1, '2022-09-27 08:56:19', '2022-09-27 08:56:19'),
(3, 'Finance', 'FIN', 'Kedatangan Bahan Baku', 1, 1, 1, '2022-09-27 08:56:19', '2022-09-27 08:56:19');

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
(1, 'P/1', 0, 1, 6, 6, '2022-09-27 16:00:47', '2022-09-27 16:00:47'),
(2, 'P/2', 0, 1, 6, 6, '2022-09-27 16:00:49', '2022-09-27 16:00:49');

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
(1, '2022-09-27', 1, 1, 7, 1, 6, 6, '2022-09-27 16:12:04', '2022-09-27 16:15:05'),
(2, '2022-09-27', 1, 2, 7, 1, 5, 5, '2022-09-27 18:38:35', '2022-09-27 18:38:35'),
(7, '2022-09-27', 2, 3, 3, 1, 1, 1, '2022-09-27 19:51:09', '2022-09-27 19:51:09'),
(8, '2022-09-27', 1, 3, 4, 1, 1, 1, '2022-09-27 20:46:19', '2022-09-27 20:46:19'),
(9, '2022-09-27', 1, 3, 9, 1, 1, 1, '2022-09-27 20:49:43', '2022-09-27 20:49:43');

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
(1, 1, 1, 1, 97.00, 1.00, 97.00, 96.00, 1.00, 1, 6, 6, '2022-09-27 16:14:52', '2022-09-27 16:15:36'),
(2, 1, 1, 2, 97.00, 1.00, 97.00, 96.00, 1.00, 1, 6, 6, '2022-09-27 16:14:53', '2022-09-27 16:15:39'),
(3, 1, 1, 3, 97.00, 1.00, 97.00, 96.00, 1.00, 1, 6, 6, '2022-09-27 16:14:55', '2022-09-27 16:15:42'),
(4, 1, 1, 4, 97.00, 1.00, 97.00, 96.00, 1.00, 1, 6, 6, '2022-09-27 16:14:56', '2022-09-27 16:15:46'),
(5, 1, 1, 5, 97.00, 1.00, 97.00, 96.00, 1.00, 1, 6, 6, '2022-09-27 16:14:57', '2022-09-27 16:15:49'),
(6, 1, 1, 6, 97.00, 1.00, 97.00, 96.00, 1.00, 1, 6, 6, '2022-09-27 16:15:00', '2022-09-27 16:15:51'),
(7, 1, 1, 7, 97.00, 1.00, 97.00, 96.00, 1.00, 1, 6, 6, '2022-09-27 16:15:09', '2022-09-27 16:15:53'),
(27, 7, 2, 2, 0.00, 1.00, 80.00, 0.00, 0.00, 0, 1, 1, '2022-09-27 19:51:27', '2022-09-27 19:51:27'),
(28, 7, 2, 3, 0.00, 1.00, 80.00, 0.00, 0.00, 0, 1, 1, '2022-09-27 19:51:28', '2022-09-27 19:51:28'),
(29, 7, 2, 1, 0.00, 1.00, 80.00, 0.00, 0.00, 0, 1, 1, '2022-09-27 19:51:40', '2022-09-27 19:51:40');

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
(1, 1, 'OLV', 'Olive', 'Cloves Ss,Cloves Kulit,Cloves Ab,Kulit Tempel,Pala Utuh,JAMUR,DEBU,BWP', 1, 6, 6, '2022-09-27 16:00:33', '2022-09-27 16:00:33'),
(2, 2, 'KAY', 'Kayu', 'AAA,BBB,CCC', 1, 1, 1, '2022-09-27 19:24:56', '2022-09-27 19:24:56');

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
  `no_urut` bigint(20) DEFAULT NULL,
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
(41, 1, 1, 1, 1, 2, 'Pala Utuh', 0.00, 0.00, 0.00, 0.00, 1, NULL, NULL, 0, 2, 5, 5, '2022-09-28 06:55:09', '2022-09-28 06:55:09');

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
(1, 1.00, 1, 6, 6, '2022-09-27 16:00:41', '2022-09-27 16:00:41'),
(2, 0.50, 1, 6, 6, '2022-09-27 16:10:50', '2022-09-27 16:10:50');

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
(1, 1, 1, 'A', 5, '2,1,3', 6, 1, 1, 6, 6, '2022-09-27 16:16:51', '2022-09-27 16:16:51');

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
(1, 'Shift 1', '07:00:00', '10:00:00', 1, 6, 6, '2022-09-27 16:01:02', '2022-09-27 16:01:02'),
(2, 'Shift 2', '12:00:00', '16:00:00', 1, 6, 6, '2022-09-27 16:01:08', '2022-09-27 16:01:08'),
(3, 'Shift 3', '18:00:00', '21:00:00', 1, 6, 6, '2022-09-27 16:01:17', '2022-09-27 16:01:17');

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
(298, 1, 1, 1, 1, 1, 'Cloves Ss', 21.00, 1.00, 20.00, 1.00, 0, 1, 0, 1, 5, '2022-09-27 21:14:19', '2022-09-27 16:09:56'),
(299, 1, 1, 1, 1, 2, 'Cloves Kulit', 21.00, 1.00, 20.00, 1.00, 0, 1, 0, 1, 5, '2022-09-27 21:14:19', '2022-09-27 16:09:56'),
(300, 1, 1, 1, 1, 3, 'Cloves Ab', 21.00, 1.00, 20.00, 1.00, 0, 1, 0, 1, 5, '2022-09-27 21:14:19', '2022-09-27 16:09:56'),
(301, 1, 1, 1, 1, 1, 'Kulit Tempel', 2.00, 1.00, 1.00, 1.00, 0, 0, 0, 1, 5, '2022-09-27 21:15:11', '2022-09-27 16:09:56'),
(302, 1, 1, 1, 1, 2, 'Pala Utuh', 27.00, 1.00, 26.00, 1.00, 0, 0, 2, 1, 5, '2022-09-27 21:15:11', '2022-09-28 06:55:09'),
(303, 1, 1, 1, 1, 3, 'JAMUR', 2.00, 1.00, 1.00, 1.00, 0, 0, 0, 1, 5, '2022-09-27 21:15:11', '2022-09-27 16:09:56'),
(304, 1, 1, 1, 1, 4, 'DEBU', 2.00, 1.00, 1.00, 1.00, 0, 0, 0, 1, 5, '2022-09-27 21:15:11', '2022-09-27 16:09:56'),
(305, 1, 1, 1, 1, 5, 'BWP', 6.00, 1.00, 5.00, 1.00, 0, 0, 0, 1, 5, '2022-09-27 21:15:11', '2022-09-27 16:09:56'),
(322, 1, 1, 1, 2, 1, 'Cloves Ss', 21.00, 1.00, 20.00, 31.00, 0, 1, 0, 1, 5, '2022-09-27 21:20:53', '2022-09-27 16:13:37'),
(323, 1, 1, 1, 2, 2, 'Cloves Kulit', 21.00, 1.00, 20.00, 31.00, 0, 1, 0, 1, 5, '2022-09-27 21:20:53', '2022-09-27 16:13:37'),
(324, 1, 1, 1, 2, 3, 'Cloves Ab', 21.00, 1.00, 20.00, 31.00, 0, 1, 0, 1, 5, '2022-09-27 21:20:53', '2022-09-27 16:13:37'),
(325, 1, 1, 1, 2, 1, 'Kulit Tempel', 0.00, 0.00, 0.00, 31.00, 0, 0, 0, 1, 5, '2022-09-27 21:21:46', '2022-09-27 16:13:37'),
(326, 1, 1, 1, 2, 2, 'Pala Utuh', 5.00, 1.00, 4.00, 31.00, 0, 0, 0, 1, 5, '2022-09-27 21:21:46', '2022-09-28 06:55:02'),
(327, 1, 1, 1, 2, 3, 'JAMUR', 0.00, 0.00, 0.00, 31.00, 0, 0, 0, 1, 5, '2022-09-27 21:21:46', '2022-09-27 16:13:37'),
(328, 1, 1, 1, 2, 4, 'DEBU', 0.00, 0.00, 0.00, 31.00, 0, 0, 0, 1, 5, '2022-09-27 21:21:46', '2022-09-27 16:13:37'),
(329, 1, 1, 1, 2, 5, 'BWP', 0.00, 0.00, 0.00, 31.00, 0, 0, 0, 1, 5, '2022-09-27 21:21:46', '2022-09-27 16:13:37'),
(330, 1, 1, 1, 3, 1, 'Cloves Ss', 21.00, 1.00, 20.00, 27.00, 0, 1, 0, 1, 5, '2022-09-27 21:24:49', '2022-09-27 16:10:49'),
(331, 1, 1, 1, 3, 2, 'Cloves Kulit', 21.00, 1.00, 20.00, 27.00, 0, 1, 0, 1, 5, '2022-09-27 21:24:49', '2022-09-27 16:10:49'),
(332, 1, 1, 1, 3, 3, 'Cloves Ab', 21.00, 1.00, 20.00, 27.00, 0, 1, 0, 1, 5, '2022-09-27 21:24:49', '2022-09-27 16:10:49'),
(333, 1, 1, 1, 3, 1, 'Kulit Tempel', 2.00, 1.00, 1.00, 27.00, 0, 0, 0, 1, 5, '2022-09-27 21:25:13', '2022-09-27 16:10:49'),
(334, 1, 1, 1, 3, 2, 'Pala Utuh', 27.00, 1.00, 26.00, 27.00, 0, 0, 0, 1, 5, '2022-09-27 21:25:13', '2022-09-28 06:55:03'),
(335, 1, 1, 1, 3, 3, 'JAMUR', 2.00, 1.00, 1.00, 27.00, 0, 0, 0, 1, 5, '2022-09-27 21:25:13', '2022-09-27 16:10:49'),
(336, 1, 1, 1, 3, 4, 'DEBU', 2.00, 1.00, 1.00, 27.00, 0, 0, 0, 1, 5, '2022-09-27 21:25:13', '2022-09-27 16:10:49'),
(337, 1, 1, 1, 3, 5, 'BWP', 6.00, 1.00, 5.00, 27.00, 0, 0, 0, 1, 5, '2022-09-27 21:25:13', '2022-09-27 16:10:49'),
(345, 1, 1, 1, 4, 1, 'Cloves Ss', 21.00, 1.00, 20.00, 27.00, 0, 1, 0, 1, 5, '2022-09-27 21:34:38', '2022-09-27 16:10:35'),
(346, 1, 1, 1, 4, 2, 'Cloves Kulit', 21.00, 1.00, 20.00, 27.00, 0, 1, 0, 1, 5, '2022-09-27 21:34:38', '2022-09-27 16:10:35'),
(347, 1, 1, 1, 4, 3, 'Cloves Ab', 21.00, 1.00, 20.00, 27.00, 0, 1, 0, 1, 5, '2022-09-27 21:34:38', '2022-09-27 16:10:35'),
(348, 1, 1, 1, 4, 1, 'Kulit Tempel', 2.00, 1.00, 1.00, 27.00, 0, 0, 0, 1, 5, '2022-09-27 21:35:23', '2022-09-27 16:10:35'),
(349, 1, 1, 1, 4, 2, 'Pala Utuh', 27.00, 1.00, 26.00, 27.00, 0, 0, 0, 1, 5, '2022-09-27 21:35:23', '2022-09-28 06:55:04'),
(350, 1, 1, 1, 4, 3, 'JAMUR', 2.00, 1.00, 1.00, 27.00, 0, 0, 0, 1, 5, '2022-09-27 21:35:23', '2022-09-28 06:54:59'),
(351, 1, 1, 1, 4, 4, 'DEBU', 2.00, 1.00, 1.00, 27.00, 0, 0, 0, 1, 5, '2022-09-27 21:35:23', '2022-09-27 16:10:35'),
(352, 1, 1, 1, 4, 5, 'BWP', 6.00, 1.00, 5.00, 27.00, 0, 0, 0, 1, 5, '2022-09-27 21:35:23', '2022-09-27 16:10:35');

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
(1, 'Reza', 'RZA', 1, 1, 6, 6, '2022-09-27 16:10:32', '2022-09-27 16:10:32'),
(2, 'Elfath', 'EFT', 2, 1, 1, 1, '2022-09-27 19:25:04', '2022-09-27 19:25:04');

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
(1, 'Administrator', NULL, NULL, NULL, 1, 'SA', 'administrator@gmail.com', NULL, '$2y$10$tdpjB87mZSuN82Fj53VvCuK18UmrVBHaRoEEyvk4HhGAEa/yjsXkW', NULL, NULL, NULL, 1, 1, NULL, '2022-09-27 08:56:17', '2022-09-27 08:56:17'),
(2, 'Developer', NULL, NULL, NULL, 1, 'SA', 'developer@gmail.com', NULL, '$2y$10$nTOV86eKrwIAKjyd1keJWuQmAtD4AZ3e2p3hQdUErNouVv9KCzowS', NULL, NULL, NULL, 2, 2, NULL, '2022-09-27 08:56:17', '2022-09-27 08:56:17'),
(3, 'Programmer', NULL, NULL, NULL, 1, 'SA', 'programmer@gmail.com', NULL, '$2y$10$zbcHpBnJWrMH8pIigTpGO.2OjDo8ozrzjXgVam3JC0J4PnS1.3Tfi', NULL, NULL, NULL, 3, 3, NULL, '2022-09-27 08:56:17', '2022-09-27 08:56:17'),
(4, 'User', NULL, NULL, NULL, 0, 'FIN', 'user@gmail.com', NULL, '$2y$10$tb8ClKxqoBAYu9pfEuz.NuE.34scrSPfNdRFw0J/CGd3azmF0fy2m', NULL, NULL, NULL, 4, 4, NULL, '2022-09-27 08:56:17', '2022-09-27 08:56:17'),
(5, 'Akbar Bintang Mahendra', NULL, NULL, NULL, 1, 'SA', 'akbarbintangmahendra@gmail.com', NULL, '$2y$10$S8IBNW4TDiczT1XmNJTpIOl7Y6PHAjPYB4xwyfjtxQmaUixB0Wy8K', NULL, NULL, NULL, 5, 5, 'FwyJJ19Cegb97lYVgGKZxwOdrPET0cyAJC0tgaYxY8FGWdGpFjvpchBY7d9j', '2022-09-27 08:56:17', '2022-09-27 08:56:17'),
(6, 'Bernad Otto', NULL, NULL, NULL, 1, 'FIN', 'bernad@gmail.com', NULL, '$2y$10$AMtq/J.D6ivv50.Biy56VeW4k2I5oTZHnqhHJZiTBQVGkHtm2NOba', NULL, NULL, NULL, 6, 1, NULL, '2022-09-27 15:59:30', '2022-09-27 15:59:38');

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1569;

--
-- AUTO_INCREMENT for table `labels`
--
ALTER TABLE `labels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `label_details`
--
ALTER TABLE `label_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `lines`
--
ALTER TABLE `lines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `production_details`
--
ALTER TABLE `production_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `reprocesses`
--
ALTER TABLE `reprocesses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `sack_weights`
--
ALTER TABLE `sack_weights`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `share_lines`
--
ALTER TABLE `share_lines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `shifts`
--
ALTER TABLE `shifts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sortings`
--
ALTER TABLE `sortings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=355;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ultraviolets`
--
ALTER TABLE `ultraviolets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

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
