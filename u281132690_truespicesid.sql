-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 27, 2022 at 11:34 AM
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
(1, 1, 1, 1, 0.00, 0.00, 97.00, 1.00, 96.00, 95.00, 0.00, 1.00, '0', '0', 1, 6, 6, '2022-09-27 16:15:36', '2022-09-27 16:34:01'),
(2, 1, 1, 2, 0.00, 0.00, 97.00, 1.00, 96.00, 95.00, 0.00, 1.00, '0', '0', 1, 6, 6, '2022-09-27 16:15:39', '2022-09-27 16:37:09'),
(3, 1, 1, 3, 0.00, 0.00, 97.00, 1.00, 96.00, 95.00, 0.00, 1.00, '0', '0', 1, 6, 6, '2022-09-27 16:15:42', '2022-09-27 16:47:50'),
(4, 1, 1, 4, 0.00, 0.00, 97.00, 1.00, 96.00, 95.00, 0.00, 1.00, '0', '0', 0, 6, 6, '2022-09-27 16:15:46', '2022-09-27 16:53:40'),
(5, 1, 1, 5, 0.00, 0.00, 97.00, 1.00, 96.00, 95.00, 0.00, 1.00, '0', '0', 0, 6, 6, '2022-09-27 16:15:49', '2022-09-27 16:53:38'),
(6, 1, 1, 6, 0.00, 0.00, 97.00, 1.00, 96.00, 95.00, 0.00, 1.00, '0', '0', 0, 6, 6, '2022-09-27 16:15:51', '2022-09-27 16:53:36'),
(7, 1, 1, 7, 0.00, 0.00, 97.00, 1.00, 96.00, 95.00, 0.00, 1.00, '0', '0', 0, 6, 6, '2022-09-27 16:15:53', '2022-09-27 16:53:34');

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
(4, 1, 1, 1, 1, 5, 'BWP', 6.00, 1.00, 5.00, 0.00, 0, 0, 1, 6, 6, '2022-09-27 16:49:46', '2022-09-27 16:50:08');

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
(324, 'Login', 'Login berhasil', 'success', 'user-check', 1, 1, 1, '2022-09-27 18:31:23', '2022-09-27 18:31:23');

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
(1, 'X.OLV.RZA.1', 'XOLVRZA1', 1000, '1', 1, 1, 1, 6, 6, '2022-09-27 16:10:41', '2022-09-27 16:10:41');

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
(8, 1, 7, 98.00, 1.00, 97.00, 'X.OLV.RZA.1/7', 'XOLVRZA17', 1, 6, 6, '2022-09-27 16:11:43', '2022-09-27 16:15:09');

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
(1, '2022-09-27', 1, 1, 7, 1, 6, 6, '2022-09-27 16:12:04', '2022-09-27 16:15:05');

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
(7, 1, 1, 7, 97.00, 1.00, 97.00, 96.00, 1.00, 1, 6, 6, '2022-09-27 16:15:09', '2022-09-27 16:15:53');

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
(1, 1, 'OLV', 'Olive', 'Cloves Ss,Cloves Kulit,Cloves Ab,Kulit Tempel,Pala Utuh,JAMUR,DEBU,BWP', 1, 6, 6, '2022-09-27 16:00:33', '2022-09-27 16:00:33');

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

INSERT INTO `reprocesses` (`id`, `id_production`, `id_label`, `id_share_line`, `no_bagian`, `produk_bahan_baku`, `berat_bruto_reproses`, `berat_keranjang_reproses`, `berat_netto_reproses`, `susut_reproses`, `total_reproses`, `transfer_finish_sorting`, `transfer_reject_sorting`, `status_sorting`, `status`, `created_by`, `updated_by`, `created_at`, `updated_at`) VALUES
(5, 1, 1, 1, 1, 'Pala Utuh', 26.00, 1.00, 25.00, 1.00, 1, 0, 0, 0, 2, 6, 6, '2022-09-27 16:29:11', '2022-09-27 16:53:26'),
(9, 1, 1, 1, 2, 'Pala Utuh', 27.00, 1.00, 26.00, 0.00, 1, 0, 0, 0, 2, 6, 6, '2022-09-27 16:50:56', '2022-09-27 16:53:26');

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
(1, 1, 1, 1, 1, 1, 'Cloves Ss', 21.00, 1.00, 20.00, -20.00, 0, 1, 0, 6, 6, '2022-09-27 16:17:04', '2022-09-27 16:34:23'),
(2, 1, 1, 1, 1, 2, 'Cloves Kulit', 21.00, 1.00, 20.00, -20.00, 0, 1, 0, 6, 6, '2022-09-27 16:17:04', '2022-09-27 16:55:44'),
(3, 1, 1, 1, 1, 3, 'Cloves Ab', 21.00, 1.00, 20.00, -20.00, 0, 1, 0, 6, 6, '2022-09-27 16:17:04', '2022-09-27 16:34:23'),
(4, 1, 1, 1, 1, 1, 'Kulit Tempel', 2.00, 1.00, 1.00, -20.00, 0, 0, 0, 6, 6, '2022-09-27 16:18:09', '2022-09-27 16:34:23'),
(5, 1, 1, 1, 1, 2, 'Pala Utuh', 27.00, 1.00, 26.00, -20.00, 0, 0, 0, 6, 6, '2022-09-27 16:18:09', '2022-09-27 16:34:39'),
(6, 1, 1, 1, 1, 3, 'JAMUR', 2.00, 1.00, 1.00, -20.00, 0, 0, 0, 6, 6, '2022-09-27 16:18:09', '2022-09-27 16:34:23'),
(7, 1, 1, 1, 1, 4, 'DEBU', 2.00, 1.00, 1.00, -20.00, 0, 0, 0, 6, 6, '2022-09-27 16:18:09', '2022-09-27 16:34:23'),
(8, 1, 1, 1, 1, 5, 'BWP', 6.00, 1.00, 5.00, -20.00, 0, 0, 1, 6, 6, '2022-09-27 16:18:09', '2022-09-27 16:49:46'),
(19, 1, 1, 1, 1, 4, 'Cloves Ss', 6.00, 1.00, 5.00, -20.00, 1, 1, 0, 6, 6, '2022-09-27 16:29:29', '2022-09-27 16:34:23'),
(20, 1, 1, 1, 1, 5, 'Cloves Kulit', 11.00, 1.00, 10.00, -20.00, 1, 1, 0, 6, 6, '2022-09-27 16:29:29', '2022-09-27 16:55:43'),
(21, 1, 1, 1, 1, 6, 'Cloves Ab', 6.00, 1.00, 5.00, -20.00, 1, 1, 0, 6, 6, '2022-09-27 16:29:29', '2022-09-27 16:34:23'),
(22, 1, 1, 1, 1, 6, 'Pala Utuh', 4.00, 1.00, 3.00, -20.00, 1, 0, 0, 6, 6, '2022-09-27 16:30:11', '2022-09-27 16:34:39'),
(23, 1, 1, 1, 1, 7, 'DEBU', 2.00, 1.00, 1.00, -20.00, 1, 0, 0, 6, 6, '2022-09-27 16:30:11', '2022-09-27 16:34:23'),
(25, 1, 1, 1, 2, 1, 'Cloves Ss', 21.00, 1.00, 20.00, 27.00, 0, 1, 0, 6, 6, '2022-09-27 16:35:14', '2022-09-27 16:50:44'),
(26, 1, 1, 1, 2, 2, 'Cloves Kulit', 21.00, 1.00, 20.00, 27.00, 0, 1, 0, 6, 6, '2022-09-27 16:35:14', '2022-09-27 16:55:43'),
(27, 1, 1, 1, 2, 3, 'Cloves Ab', 21.00, 1.00, 20.00, 27.00, 0, 1, 0, 6, 6, '2022-09-27 16:35:14', '2022-09-27 16:50:44'),
(31, 1, 1, 1, 2, 1, 'Kulit Tempel', 2.00, 1.00, 1.00, 27.00, 0, 0, 0, 6, 6, '2022-09-27 16:36:00', '2022-09-27 16:50:44'),
(32, 1, 1, 1, 2, 2, 'Pala Utuh', 27.00, 1.00, 26.00, 27.00, 0, 0, 2, 6, 6, '2022-09-27 16:36:00', '2022-09-27 16:50:56'),
(33, 1, 1, 1, 2, 3, 'JAMUR', 2.00, 1.00, 1.00, 27.00, 0, 0, 0, 6, 6, '2022-09-27 16:36:00', '2022-09-27 16:50:44'),
(34, 1, 1, 1, 2, 4, 'DEBU', 2.00, 1.00, 1.00, 27.00, 0, 0, 0, 6, 6, '2022-09-27 16:36:00', '2022-09-27 16:50:44'),
(35, 1, 1, 1, 2, 5, 'BWP', 6.00, 1.00, 5.00, 27.00, 0, 0, 0, 6, 6, '2022-09-27 16:36:00', '2022-09-27 16:50:44'),
(40, 1, 1, 1, 3, 1, 'Cloves Ss', 21.00, 1.00, 20.00, 35.00, 0, 1, 0, 6, 6, '2022-09-27 16:41:58', '2022-09-27 16:53:26'),
(41, 1, 1, 1, 3, 2, 'Cloves Kulit', 21.00, 1.00, 20.00, 35.00, 0, 1, 0, 6, 6, '2022-09-27 16:41:58', '2022-09-27 16:55:42'),
(42, 1, 1, 1, 3, 3, 'Cloves Ab', 21.00, 1.00, 20.00, 35.00, 0, 1, 0, 6, 6, '2022-09-27 16:41:58', '2022-09-27 16:53:26');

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
(1, 'Reza', 'RZA', 1, 1, 6, 6, '2022-09-27 16:10:32', '2022-09-27 16:10:32');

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `histories`
--
ALTER TABLE `histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=325;

--
-- AUTO_INCREMENT for table `labels`
--
ALTER TABLE `labels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `label_details`
--
ALTER TABLE `label_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `sack_weights`
--
ALTER TABLE `sack_weights`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `share_lines`
--
ALTER TABLE `share_lines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `shifts`
--
ALTER TABLE `shifts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sortings`
--
ALTER TABLE `sortings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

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
