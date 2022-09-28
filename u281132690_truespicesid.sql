-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 28, 2022 at 08:13 AM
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
(1, 1, 1, 1, 0.00, 0.00, 82.00, 1.00, 81.00, 80.00, 0.00, 1.00, '0', '0', 1, 1, 1, '2022-09-28 14:14:48', '2022-09-28 14:42:26'),
(2, 1, 1, 2, 0.00, 0.00, 82.00, 1.00, 81.00, 80.00, 0.00, 1.00, '0', '0', 1, 1, 1, '2022-09-28 14:14:52', '2022-09-28 14:58:53'),
(3, 1, 1, 3, 0.00, 0.00, 82.00, 1.00, 81.00, 80.00, 0.00, 1.00, '0', '0', 1, 1, 1, '2022-09-28 14:14:55', '2022-09-28 15:05:52');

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
(1, 1, 1, 1, 1, 3, 'Cloves Kulit', 14.00, 1.00, 13.00, 2.00, 0, 1, 1, 1, 1, '2022-09-28 15:10:21', '2022-09-28 15:11:59'),
(2, 1, 1, 1, 2, 3, 'Cloves Kulit', 14.00, 1.00, 13.00, 2.00, 0, 1, 1, 1, 1, '2022-09-28 15:10:21', '2022-09-28 15:12:16'),
(3, 1, 1, 1, 3, 3, 'Cloves Kulit', 16.00, 1.00, 15.00, 0.00, 0, 1, 1, 1, 1, '2022-09-28 15:10:21', '2022-09-28 15:12:27');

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
(11, 'Add Raw Materials', 'Tambah Bahan Baku: KUE - Kue Bolu', 'success', 'plus', 1, 1, 1, '2022-09-28 14:10:23', '2022-09-28 14:10:23'),
(12, 'Add Pallet Production', 'Tambah Pallet pada P/1', 'success', 'plus', 1, 1, 1, '2022-09-28 14:11:52', '2022-09-28 14:11:52'),
(13, 'Add Pallet Production', 'Tambah Pallet pada P/2', 'success', 'plus', 1, 1, 1, '2022-09-28 14:11:53', '2022-09-28 14:11:53'),
(14, 'Add Shift', 'Tambah Shift 1, dengan Jam Kerja: 07:00 - 10:30', 'success', 'plus', 1, 1, 1, '2022-09-28 14:12:03', '2022-09-28 14:12:03'),
(15, 'Add Shift', 'Tambah Shift 2, dengan Jam Kerja: 12:00 - 14:00', 'success', 'plus', 1, 1, 1, '2022-09-28 14:12:09', '2022-09-28 14:12:09'),
(16, 'Add Shift', 'Tambah Shift 3, dengan Jam Kerja: 16:00 - 18:00', 'success', 'plus', 1, 1, 1, '2022-09-28 14:12:15', '2022-09-28 14:12:15'),
(17, 'Add Lines', 'Tambah Line A', 'success', 'plus', 1, 1, 1, '2022-09-28 14:12:19', '2022-09-28 14:12:19'),
(18, 'Add Lines', 'Tambah Line B', 'success', 'plus', 1, 1, 1, '2022-09-28 14:12:22', '2022-09-28 14:12:22'),
(19, 'Add Supplier', 'Tambah Supplier: GHF - Ghofur', 'success', 'plus', 1, 1, 1, '2022-09-28 14:12:35', '2022-09-28 14:12:35'),
(20, 'Add Label', 'Tambah Label Berhasil - X.KUE.GHF.1', 'success', 'plus', 1, 1, 1, '2022-09-28 14:13:01', '2022-09-28 14:13:01'),
(21, 'Add Sack Weight', 'Tambah Berat Sak - 1 Kg', 'success', 'plus', 1, 1, 1, '2022-09-28 14:13:08', '2022-09-28 14:13:08'),
(22, 'Add Detail Label', 'Tambah Detail Label - X.KUE.GHF.1/1', 'success', 'plus', 1, 1, 1, '2022-09-28 14:13:14', '2022-09-28 14:13:14'),
(23, 'Update Detail Label', 'Update Detail Label - X.KUE.GHF.1/1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:13:20', '2022-09-28 14:13:20'),
(24, 'Print Detail Label', 'Print Detail Label - X.KUE.GHF.1/1', 'info', 'printer-fill', 1, 1, 1, '2022-09-28 14:13:20', '2022-09-28 14:13:20'),
(25, 'Add Detail Label', 'Tambah Detail Label - X.KUE.GHF.1/2', 'success', 'plus', 1, 1, 1, '2022-09-28 14:13:22', '2022-09-28 14:13:22'),
(26, 'Update Detail Label', 'Update Detail Label - X.KUE.GHF.1/2', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:13:25', '2022-09-28 14:13:25'),
(27, 'Print Detail Label', 'Print Detail Label - X.KUE.GHF.1/2', 'info', 'printer-fill', 1, 1, 1, '2022-09-28 14:13:25', '2022-09-28 14:13:25'),
(28, 'Add Detail Label', 'Tambah Detail Label - X.KUE.GHF.1/3', 'success', 'plus', 1, 1, 1, '2022-09-28 14:13:27', '2022-09-28 14:13:27'),
(29, 'Update Detail Label', 'Update Detail Label - X.KUE.GHF.1/3', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:13:30', '2022-09-28 14:13:30'),
(30, 'Print Detail Label', 'Print Detail Label - X.KUE.GHF.1/3', 'info', 'printer-fill', 1, 1, 1, '2022-09-28 14:13:30', '2022-09-28 14:13:30'),
(31, 'Add Detail Label', 'Tambah Detail Label - X.KUE.GHF.1/4', 'success', 'plus', 1, 1, 1, '2022-09-28 14:13:33', '2022-09-28 14:13:33'),
(32, 'Update Detail Label', 'Update Detail Label - X.KUE.GHF.1/4', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:13:36', '2022-09-28 14:13:36'),
(33, 'Print Detail Label', 'Print Detail Label - X.KUE.GHF.1/4', 'info', 'printer-fill', 1, 1, 1, '2022-09-28 14:13:36', '2022-09-28 14:13:36'),
(34, 'Add Detail Label', 'Tambah Detail Label - X.KUE.GHF.1/5', 'success', 'plus', 1, 1, 1, '2022-09-28 14:13:38', '2022-09-28 14:13:38'),
(35, 'Update Detail Label', 'Update Detail Label - X.KUE.GHF.1/5', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:13:42', '2022-09-28 14:13:42'),
(36, 'Print Detail Label', 'Print Detail Label - X.KUE.GHF.1/5', 'info', 'printer-fill', 1, 1, 1, '2022-09-28 14:13:42', '2022-09-28 14:13:42'),
(37, 'Add Transfer Production', 'Tambah Transfer Produksi. X.KUE.GHF.1 - 15-03-34', 'success', 'plus', 1, 1, 1, '2022-09-28 14:13:53', '2022-09-28 14:13:53'),
(38, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KUE.GHF.1 - 2', 'success', 'plus', 1, 1, 1, '2022-09-28 14:14:21', '2022-09-28 14:14:21'),
(39, 'Update Label Detail', 'Update Label Detail - X.KUE.GHF.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:14:21', '2022-09-28 14:14:21'),
(40, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KUE.GHF.1 - 3', 'success', 'plus', 1, 1, 1, '2022-09-28 14:14:22', '2022-09-28 14:14:22'),
(41, 'Update Label Detail', 'Update Label Detail - X.KUE.GHF.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:14:22', '2022-09-28 14:14:22'),
(42, 'Add Transfer Production', 'Tambah Transfer Produksi - X.KUE.GHF.1 - 1', 'success', 'plus', 1, 1, 1, '2022-09-28 14:14:36', '2022-09-28 14:14:36'),
(43, 'Update Label Detail', 'Update Label Detail - X.KUE.GHF.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:14:36', '2022-09-28 14:14:36'),
(44, 'Update Transfer Production', 'Update Transfer Produksi - X.KUE.GHF.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:14:48', '2022-09-28 14:14:48'),
(45, 'Save Cracking', 'Simpan Cracking - X.KUE.GHF.1 - 1', 'success', 'plus', 1, 1, 1, '2022-09-28 14:14:48', '2022-09-28 14:14:48'),
(46, 'Update Transfer Production', 'Update Transfer Produksi - X.KUE.GHF.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:14:52', '2022-09-28 14:14:52'),
(47, 'Save Cracking', 'Simpan Cracking - X.KUE.GHF.1 - 2', 'success', 'plus', 1, 1, 1, '2022-09-28 14:14:52', '2022-09-28 14:14:52'),
(48, 'Update Transfer Production', 'Update Transfer Produksi - X.KUE.GHF.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:14:55', '2022-09-28 14:14:55'),
(49, 'Save Cracking', 'Simpan Cracking - X.KUE.GHF.1 - 3', 'success', 'plus', 1, 1, 1, '2022-09-28 14:14:55', '2022-09-28 14:14:55'),
(50, 'Save Cracking', 'Simpan Cracking Berhasil - X.KUE.GHF.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:15:05', '2022-09-28 14:15:05'),
(51, 'Save Cracking', 'Simpan Cracking Berhasil - X.KUE.GHF.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:15:07', '2022-09-28 14:15:07'),
(52, 'Save Cracking', 'Simpan Cracking Berhasil - X.KUE.GHF.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:15:10', '2022-09-28 14:15:10'),
(53, 'Add Share Line', 'Tambah Share Line - X.KUE.GHF.1', 'success', 'plus', 1, 1, 1, '2022-09-28 14:15:24', '2022-09-28 14:15:24'),
(54, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.KUE.GHF.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-28 14:15:39', '2022-09-28 14:15:39'),
(55, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.KUE.GHF.1 - 1 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-28 14:15:39', '2022-09-28 14:15:39'),
(56, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.KUE.GHF.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-28 14:15:39', '2022-09-28 14:15:39'),
(57, 'Update Cracking', 'Update Cracking - X.KUE.GHF.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:15:39', '2022-09-28 14:15:39'),
(58, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:15:48', '2022-09-28 14:15:48'),
(59, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 1 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:15:50', '2022-09-28 14:15:50'),
(60, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:15:55', '2022-09-28 14:15:55'),
(61, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 1 - Debu', 'success', 'plus', 1, 1, 1, '2022-09-28 14:16:11', '2022-09-28 14:16:11'),
(62, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 1 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-28 14:16:11', '2022-09-28 14:16:11'),
(63, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 1 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-28 14:16:11', '2022-09-28 14:16:11'),
(64, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 1 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-28 14:16:11', '2022-09-28 14:16:11'),
(65, 'Update Cracking', 'Update Cracking - X.KUE.GHF.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:16:11', '2022-09-28 14:16:11'),
(66, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 1 - Debu', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:16:15', '2022-09-28 14:16:15'),
(67, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 1 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:16:17', '2022-09-28 14:16:17'),
(68, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 1 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:16:18', '2022-09-28 14:16:18'),
(69, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 1 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:16:22', '2022-09-28 14:16:22'),
(70, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-28 14:16:36', '2022-09-28 14:16:36'),
(71, 'Update Cracking', 'Update Cracking - X.KUE.GHF.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:16:36', '2022-09-28 14:16:36'),
(72, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:16:43', '2022-09-28 14:16:43'),
(73, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.KUE.GHF.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-28 14:16:52', '2022-09-28 14:16:52'),
(74, 'Update Sorting Reject', 'Update Sortir Reject - X.KUE.GHF.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:16:52', '2022-09-28 14:16:52'),
(75, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.KUE.GHF.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:16:56', '2022-09-28 14:16:56'),
(76, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-28 14:17:51', '2022-09-28 14:17:51'),
(77, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:17:51', '2022-09-28 14:17:51'),
(78, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:17:59', '2022-09-28 14:17:59'),
(79, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Debu', 'success', 'plus', 1, 1, 1, '2022-09-28 14:18:39', '2022-09-28 14:18:39'),
(80, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:18:39', '2022-09-28 14:18:39'),
(81, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 1 - Debu', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:18:45', '2022-09-28 14:18:45'),
(82, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-28 14:18:57', '2022-09-28 14:18:57'),
(83, 'Update Cracking', 'Update Cracking - X.KUE.GHF.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:18:57', '2022-09-28 14:18:57'),
(84, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:19:13', '2022-09-28 14:19:13'),
(85, 'Delete Sortir', 'Delete Sortir - X.KUE.GHF.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-28 14:19:27', '2022-09-28 14:19:27'),
(86, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-28 14:19:44', '2022-09-28 14:19:44'),
(87, 'Update Cracking', 'Update Cracking - X.KUE.GHF.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:19:44', '2022-09-28 14:19:44'),
(88, 'Delete Sortir', 'Delete Sortir - X.KUE.GHF.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-28 14:19:50', '2022-09-28 14:19:50'),
(89, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 1 - Debu', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:19:52', '2022-09-28 14:19:52'),
(90, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-28 14:19:58', '2022-09-28 14:19:58'),
(91, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Debu', 'success', 'plus', 1, 1, 1, '2022-09-28 14:19:58', '2022-09-28 14:19:58'),
(92, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:19:58', '2022-09-28 14:19:58'),
(93, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:21:18', '2022-09-28 14:21:18'),
(94, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 1 - Debu', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:21:20', '2022-09-28 14:21:20'),
(95, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Debu', 'success', 'plus', 1, 1, 1, '2022-09-28 14:21:25', '2022-09-28 14:21:25'),
(96, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:21:25', '2022-09-28 14:21:25'),
(97, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 1 - Debu', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:21:29', '2022-09-28 14:21:29'),
(98, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-28 14:21:35', '2022-09-28 14:21:35'),
(99, 'Update Cracking', 'Update Cracking - X.KUE.GHF.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:21:35', '2022-09-28 14:21:35'),
(100, 'Delete Sortir', 'Delete Sortir - X.KUE.GHF.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-28 14:33:05', '2022-09-28 14:33:05'),
(101, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-28 14:33:36', '2022-09-28 14:33:36'),
(102, 'Update Cracking', 'Update Cracking - X.KUE.GHF.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:33:36', '2022-09-28 14:33:36'),
(103, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 1 - Debu', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:33:53', '2022-09-28 14:33:53'),
(104, 'Delete Sortir', 'Delete Sortir - X.KUE.GHF.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-28 14:33:56', '2022-09-28 14:33:56'),
(105, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Debu', 'success', 'plus', 1, 1, 1, '2022-09-28 14:34:05', '2022-09-28 14:34:05'),
(106, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:34:05', '2022-09-28 14:34:05'),
(107, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-28 14:34:14', '2022-09-28 14:34:14'),
(108, 'Update Cracking', 'Update Cracking - X.KUE.GHF.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:34:14', '2022-09-28 14:34:14'),
(109, 'Delete Sortir', 'Delete Sortir - X.KUE.GHF.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-28 14:34:17', '2022-09-28 14:34:17'),
(110, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 1 - Debu', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:36:40', '2022-09-28 14:36:40'),
(111, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:39:00', '2022-09-28 14:39:00'),
(112, 'Update Sorting', 'Update Sortir - X.KUE.GHF.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:39:04', '2022-09-28 14:39:04'),
(113, 'Delete Reprocess', 'Delete Reproses - X.KUE.GHF.1 - 1 - Pala Utuh', 'danger', 'trash', 1, 1, 1, '2022-09-28 14:39:04', '2022-09-28 14:39:04'),
(114, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.KUE.GHF.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-28 14:39:10', '2022-09-28 14:39:10'),
(115, 'Update Sorting Reject', 'Update Sortir Reject - X.KUE.GHF.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:39:10', '2022-09-28 14:39:10'),
(116, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.KUE.GHF.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:39:16', '2022-09-28 14:39:16'),
(117, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-28 14:39:24', '2022-09-28 14:39:24'),
(118, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:39:24', '2022-09-28 14:39:24'),
(119, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:39:29', '2022-09-28 14:39:29'),
(120, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Debu', 'success', 'plus', 1, 1, 1, '2022-09-28 14:39:36', '2022-09-28 14:39:36'),
(121, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:39:36', '2022-09-28 14:39:36'),
(122, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 1 - Debu', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:39:47', '2022-09-28 14:39:47'),
(123, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-28 14:39:54', '2022-09-28 14:39:54'),
(124, 'Update Cracking', 'Update Cracking - X.KUE.GHF.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:39:54', '2022-09-28 14:39:54'),
(125, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:40:22', '2022-09-28 14:40:22'),
(126, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.KUE.GHF.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-28 14:40:49', '2022-09-28 14:40:49'),
(127, 'Update Sorting Reject', 'Update Sortir Reject - X.KUE.GHF.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:40:49', '2022-09-28 14:40:49'),
(128, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.KUE.GHF.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:40:54', '2022-09-28 14:40:54'),
(129, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-28 14:41:05', '2022-09-28 14:41:05'),
(130, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:41:05', '2022-09-28 14:41:05'),
(131, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:41:11', '2022-09-28 14:41:11'),
(132, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:41:17', '2022-09-28 14:41:17'),
(133, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-28 14:41:20', '2022-09-28 14:41:20'),
(134, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:41:20', '2022-09-28 14:41:20'),
(135, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 1 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:41:28', '2022-09-28 14:41:28'),
(136, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-28 14:41:43', '2022-09-28 14:41:43'),
(137, 'Update Cracking', 'Update Cracking - X.KUE.GHF.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:41:43', '2022-09-28 14:41:43'),
(138, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:41:52', '2022-09-28 14:41:52'),
(139, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:42:03', '2022-09-28 14:42:03'),
(140, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 1 - Debu', 'success', 'plus', 1, 1, 1, '2022-09-28 14:42:15', '2022-09-28 14:42:15'),
(141, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:42:15', '2022-09-28 14:42:15'),
(142, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 1 - Debu', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:42:19', '2022-09-28 14:42:19'),
(143, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 1 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-28 14:42:26', '2022-09-28 14:42:26'),
(144, 'Update Cracking', 'Update Cracking - X.KUE.GHF.1 - 1', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:42:26', '2022-09-28 14:42:26'),
(145, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 1 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:42:58', '2022-09-28 14:42:58'),
(146, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.KUE.GHF.1 - 2 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-28 14:45:46', '2022-09-28 14:45:46'),
(147, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.KUE.GHF.1 - 2 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-28 14:45:46', '2022-09-28 14:45:46'),
(148, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.KUE.GHF.1 - 2 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-28 14:45:46', '2022-09-28 14:45:46'),
(149, 'Update Cracking', 'Update Cracking - X.KUE.GHF.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:45:46', '2022-09-28 14:45:46'),
(150, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 2 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:46:04', '2022-09-28 14:46:04'),
(151, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 2 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:46:07', '2022-09-28 14:46:07'),
(152, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 2 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:46:10', '2022-09-28 14:46:10'),
(153, 'Add Transfer Production', 'Tambah Transfer Produksi. X.KUE.GHF.1 - 2022-09-28', 'success', 'plus', 1, 5, 5, '2022-09-28 14:46:38', '2022-09-28 14:46:38'),
(154, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 2 - Debu', 'success', 'plus', 1, 1, 1, '2022-09-28 14:47:27', '2022-09-28 14:47:27'),
(155, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 2 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-28 14:47:27', '2022-09-28 14:47:27'),
(156, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 2 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-28 14:47:27', '2022-09-28 14:47:27'),
(157, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 2 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-28 14:47:27', '2022-09-28 14:47:27'),
(158, 'Update Cracking', 'Update Cracking - X.KUE.GHF.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:47:27', '2022-09-28 14:47:27'),
(159, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 2 - Debu', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:47:37', '2022-09-28 14:47:37'),
(160, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 2 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:47:42', '2022-09-28 14:47:42'),
(161, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 2 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:47:45', '2022-09-28 14:47:45'),
(162, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 2 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:47:53', '2022-09-28 14:47:53'),
(163, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 2 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-28 14:48:11', '2022-09-28 14:48:11'),
(164, 'Update Cracking', 'Update Cracking - X.KUE.GHF.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:48:11', '2022-09-28 14:48:11'),
(165, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:48:18', '2022-09-28 14:48:18'),
(166, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.KUE.GHF.1 - 2 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-28 14:54:15', '2022-09-28 14:54:15'),
(167, 'Update Sorting Reject', 'Update Sortir Reject - X.KUE.GHF.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:54:15', '2022-09-28 14:54:15'),
(168, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.KUE.GHF.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:54:46', '2022-09-28 14:54:46'),
(169, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 2 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-28 14:55:21', '2022-09-28 14:55:21'),
(170, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:55:21', '2022-09-28 14:55:21'),
(171, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 2 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:55:27', '2022-09-28 14:55:27'),
(172, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 2 - Debu', 'success', 'plus', 1, 1, 1, '2022-09-28 14:55:39', '2022-09-28 14:55:39'),
(173, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:55:39', '2022-09-28 14:55:39'),
(174, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 2 - Debu', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:55:48', '2022-09-28 14:55:48'),
(175, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 2 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-28 14:55:56', '2022-09-28 14:55:56'),
(176, 'Update Cracking', 'Update Cracking - X.KUE.GHF.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:55:56', '2022-09-28 14:55:56'),
(177, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:56:09', '2022-09-28 14:56:09'),
(178, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.KUE.GHF.1 - 2 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-28 14:57:05', '2022-09-28 14:57:05'),
(179, 'Update Sorting Reject', 'Update Sortir Reject - X.KUE.GHF.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:57:05', '2022-09-28 14:57:05'),
(180, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.KUE.GHF.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:57:23', '2022-09-28 14:57:23'),
(181, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 2 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-28 14:57:42', '2022-09-28 14:57:42'),
(182, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:57:42', '2022-09-28 14:57:42'),
(183, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 2 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:57:48', '2022-09-28 14:57:48'),
(184, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 2 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-28 14:57:55', '2022-09-28 14:57:55'),
(185, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:57:55', '2022-09-28 14:57:55'),
(186, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 2 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:58:03', '2022-09-28 14:58:03'),
(187, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 2 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-28 14:58:53', '2022-09-28 14:58:53'),
(188, 'Update Cracking', 'Update Cracking - X.KUE.GHF.1 - 2', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:58:53', '2022-09-28 14:58:53'),
(189, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 2 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 14:59:02', '2022-09-28 14:59:02'),
(190, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.KUE.GHF.1 - 3 - Cloves Ss', 'success', 'plus', 1, 1, 1, '2022-09-28 15:00:10', '2022-09-28 15:00:10'),
(191, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.KUE.GHF.1 - 3 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-28 15:00:10', '2022-09-28 15:00:10'),
(192, 'Add Sorting Finish', 'Tambah By Product (Sortir) - X.KUE.GHF.1 - 3 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-28 15:00:10', '2022-09-28 15:00:10'),
(193, 'Update Cracking', 'Update Cracking - X.KUE.GHF.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:00:10', '2022-09-28 15:00:10'),
(194, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 3 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:00:25', '2022-09-28 15:00:25'),
(195, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 3 - Cloves Ss', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:00:30', '2022-09-28 15:00:30'),
(196, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 3 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:00:34', '2022-09-28 15:00:34'),
(197, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 3 - Debu', 'success', 'plus', 1, 1, 1, '2022-09-28 15:00:48', '2022-09-28 15:00:48'),
(198, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 3 - Kulit Tempel', 'success', 'plus', 1, 1, 1, '2022-09-28 15:00:48', '2022-09-28 15:00:48'),
(199, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 3 - JAMUR', 'success', 'plus', 1, 1, 1, '2022-09-28 15:00:48', '2022-09-28 15:00:48'),
(200, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 3 - BWP', 'success', 'plus', 1, 1, 1, '2022-09-28 15:00:48', '2022-09-28 15:00:48'),
(201, 'Update Cracking', 'Update Cracking - X.KUE.GHF.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:00:48', '2022-09-28 15:00:48'),
(202, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 3 - Debu', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:00:56', '2022-09-28 15:00:56'),
(203, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 3 - Kulit Tempel', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:00:59', '2022-09-28 15:00:59'),
(204, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 3 - JAMUR', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:01:01', '2022-09-28 15:01:01'),
(205, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 3 - BWP', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:01:08', '2022-09-28 15:01:08'),
(206, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 3 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-28 15:01:37', '2022-09-28 15:01:37'),
(207, 'Update Cracking', 'Update Cracking - X.KUE.GHF.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:01:37', '2022-09-28 15:01:37'),
(208, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:02:00', '2022-09-28 15:02:00'),
(209, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.KUE.GHF.1 - 3 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-28 15:02:16', '2022-09-28 15:02:16'),
(210, 'Update Sorting Reject', 'Update Sortir Reject - X.KUE.GHF.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:02:16', '2022-09-28 15:02:16'),
(211, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.KUE.GHF.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:02:30', '2022-09-28 15:02:30'),
(212, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 3 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-28 15:02:41', '2022-09-28 15:02:41'),
(213, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:02:41', '2022-09-28 15:02:41'),
(214, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 3 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:02:55', '2022-09-28 15:02:55'),
(215, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 3 - Debu', 'success', 'plus', 1, 1, 1, '2022-09-28 15:03:16', '2022-09-28 15:03:16'),
(216, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:03:16', '2022-09-28 15:03:16'),
(217, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 3 - Debu', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:03:22', '2022-09-28 15:03:22'),
(218, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 3 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-28 15:03:30', '2022-09-28 15:03:30'),
(219, 'Update Cracking', 'Update Cracking - X.KUE.GHF.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:03:30', '2022-09-28 15:03:30'),
(220, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:04:11', '2022-09-28 15:04:11'),
(221, 'Add Reprocess Reject', 'Tambah Reproses Reject - X.KUE.GHF.1 - 3 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-28 15:04:27', '2022-09-28 15:04:27'),
(222, 'Update Sorting Reject', 'Update Sortir Reject - X.KUE.GHF.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:04:27', '2022-09-28 15:04:27'),
(223, 'Save Reprocess Reject', 'Simpan Reproses Reject Berhasil - X.KUE.GHF.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:04:39', '2022-09-28 15:04:39'),
(224, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 3 - Cloves Ab', 'success', 'plus', 1, 1, 1, '2022-09-28 15:04:59', '2022-09-28 15:04:59'),
(225, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:04:59', '2022-09-28 15:04:59'),
(226, 'Save Sorting Finish', 'Simpan Sortir Finish Berhasil - X.KUE.GHF.1 - 3 - Cloves Ab', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:05:21', '2022-09-28 15:05:21'),
(227, 'Add Sorting Finish from Reprocess', 'Tambah By Product (Sortir) dari Reproses - X.KUE.GHF.1 - 3 - Debu', 'success', 'plus', 1, 1, 1, '2022-09-28 15:05:32', '2022-09-28 15:05:32'),
(228, 'Update Reprocess', 'Update Reproses - X.KUE.GHF.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:05:32', '2022-09-28 15:05:32'),
(229, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 3 - Debu', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:05:41', '2022-09-28 15:05:41'),
(230, 'Add Sorting Reject', 'Tambah Sortir Reject - X.KUE.GHF.1 - 3 - Pala Utuh', 'success', 'plus', 1, 1, 1, '2022-09-28 15:05:52', '2022-09-28 15:05:52'),
(231, 'Update Cracking', 'Update Cracking - X.KUE.GHF.1 - 3', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:05:52', '2022-09-28 15:05:52'),
(232, 'Save Sorting Reject', 'Simpan Sortir Reject Berhasil - X.KUE.GHF.1 - 3 - Pala Utuh', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:06:06', '2022-09-28 15:06:06'),
(233, 'Add Cutting Finish', 'Tambah Cutting Finish - X.KUE.GHF.1 - 1 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-28 15:10:21', '2022-09-28 15:10:21'),
(234, 'Add Cutting Finish', 'Tambah Cutting Finish - X.KUE.GHF.1 - 2 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-28 15:10:21', '2022-09-28 15:10:21'),
(235, 'Add Cutting Finish', 'Tambah Cutting Finish - X.KUE.GHF.1 - 3 - Cloves Kulit', 'success', 'plus', 1, 1, 1, '2022-09-28 15:10:21', '2022-09-28 15:10:21'),
(236, 'Update Sorting Finish', 'Update Sortir Finish - X.KUE.GHF.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:10:21', '2022-09-28 15:10:21'),
(237, 'Update Sorting Finish', 'Update Sortir Finish - X.KUE.GHF.1 - 2 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:10:21', '2022-09-28 15:10:21'),
(238, 'Update Sorting Finish', 'Update Sortir Finish - X.KUE.GHF.1 - 3 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:10:21', '2022-09-28 15:10:21'),
(239, 'Save Cutting Finish', 'Simpan Cutting Finish Berhasil - X.KUE.GHF.1 - 1 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:11:59', '2022-09-28 15:11:59'),
(240, 'Save Cutting Finish', 'Simpan Cutting Finish Berhasil - X.KUE.GHF.1 - 2 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:12:16', '2022-09-28 15:12:16'),
(241, 'Save Cutting Finish', 'Simpan Cutting Finish Berhasil - X.KUE.GHF.1 - 3 - Cloves Kulit', 'warning', 'edit', 1, 1, 1, '2022-09-28 15:12:27', '2022-09-28 15:12:27');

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
(1, 'X.KUE.GHF.1', 'XKUEGHF1', 1000, '1', 1, 1, 1, 1, 1, '2022-09-28 14:13:01', '2022-09-28 14:13:01');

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
(1, 1, 1, 83.00, 1.00, 82.00, 'X.KUE.GHF.1/1', 'XKUEGHF11', 1, 1, 1, '2022-09-28 14:13:14', '2022-09-28 14:14:36'),
(2, 1, 2, 83.00, 1.00, 82.00, 'X.KUE.GHF.1/2', 'XKUEGHF12', 1, 1, 1, '2022-09-28 14:13:22', '2022-09-28 14:14:21'),
(3, 1, 3, 83.00, 1.00, 82.00, 'X.KUE.GHF.1/3', 'XKUEGHF13', 1, 1, 1, '2022-09-28 14:13:27', '2022-09-28 14:14:22'),
(4, 1, 4, 83.00, 1.00, 82.00, 'X.KUE.GHF.1/4', 'XKUEGHF14', 0, 1, 1, '2022-09-28 14:13:33', '2022-09-28 14:13:36'),
(5, 1, 5, 83.00, 1.00, 82.00, 'X.KUE.GHF.1/5', 'XKUEGHF15', 0, 1, 1, '2022-09-28 14:13:38', '2022-09-28 14:13:42');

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
(1, 'A', 1, 1, 1, '2022-09-28 14:12:19', '2022-09-28 14:12:19'),
(2, 'B', 1, 1, 1, '2022-09-28 14:12:22', '2022-09-28 14:12:22');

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
(1, 'P/1', 0, 1, 1, 1, '2022-09-28 14:11:52', '2022-09-28 14:11:52'),
(2, 'P/2', 0, 1, 1, 1, '2022-09-28 14:11:53', '2022-09-28 14:11:53');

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
(1, '0000-00-00', 1, 1, 3, 1, 1, 1, '2022-09-28 14:13:53', '2022-09-28 14:13:53'),
(2, '2022-09-28', 1, 3, 20, 1, 5, 5, '2022-09-28 14:46:38', '2022-09-28 14:46:38');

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
(1, 1, 1, 2, 82.00, 1.00, 82.00, 81.00, 1.00, 1, 1, 1, '2022-09-28 14:14:21', '2022-09-28 14:14:52'),
(2, 1, 1, 3, 82.00, 1.00, 82.00, 81.00, 1.00, 1, 1, 1, '2022-09-28 14:14:22', '2022-09-28 14:14:55'),
(3, 1, 1, 1, 82.00, 1.00, 82.00, 81.00, 1.00, 1, 1, 1, '2022-09-28 14:14:36', '2022-09-28 14:14:48');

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
(1, 1, 'KUE', 'Kue Bolu', 'Cloves Ss,Cloves Ab,Cloves Kulit,Debu,Kulit Tempel,Pala Utuh,JAMUR,BWP', 1, 1, 1, '2022-09-28 14:10:23', '2022-09-28 14:10:23');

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
(2, 1, 1, 1, 1, 1, 'Pala Utuh', 26.00, 1.00, 25.00, 1.00, 1, 1, 1, 0, 2, 1, 1, '2022-09-28 14:39:10', '2022-09-28 14:39:36'),
(3, 1, 1, 1, 1, 1, 'Pala Utuh', 13.00, 1.00, 12.00, 1.00, 2, 1, 1, 0, 2, 1, 1, '2022-09-28 14:40:49', '2022-09-28 14:42:15'),
(4, 1, 1, 1, 2, 1, 'Pala Utuh', 25.00, 1.00, 24.00, 1.00, 1, 1, 1, 0, 2, 1, 1, '2022-09-28 14:54:15', '2022-09-28 14:55:39'),
(5, 1, 1, 1, 2, 1, 'Pala Utuh', 22.00, 1.00, 21.00, 1.00, 2, 1, 1, 0, 2, 1, 1, '2022-09-28 14:57:05', '2022-09-28 14:57:55'),
(6, 1, 1, 1, 3, 1, 'Pala Utuh', 25.00, 1.00, 24.00, 1.00, 1, 1, 1, 0, 2, 1, 1, '2022-09-28 15:02:16', '2022-09-28 15:03:16'),
(7, 1, 1, 1, 3, 1, 'Pala Utuh', 22.00, 1.00, 21.00, 1.00, 2, 1, 1, 0, 2, 1, 1, '2022-09-28 15:04:27', '2022-09-28 15:05:32');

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
(1, 1.00, 1, 1, 1, '2022-09-28 14:13:08', '2022-09-28 14:13:08');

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
(1, 1, 1, 'A', 1, '2,3', 5, 1, 1, 1, 1, '2022-09-28 14:15:24', '2022-09-28 14:15:24');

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
(1, 'Shift 1', '07:00:00', '10:30:00', 1, 1, 1, '2022-09-28 14:12:03', '2022-09-28 14:12:03'),
(2, 'Shift 2', '12:00:00', '14:00:00', 1, 1, 1, '2022-09-28 14:12:09', '2022-09-28 14:12:09'),
(3, 'Shift 3', '16:00:00', '18:00:00', 1, 1, 1, '2022-09-28 14:12:15', '2022-09-28 14:12:15');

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
(1, 1, 1, 1, 1, 1, 'Cloves Ss', 16.00, 1.00, 15.00, 9.00, 0, 1, 0, 1, 1, '2022-09-28 14:15:39', '2022-09-28 14:42:58'),
(2, 1, 1, 1, 1, 2, 'Cloves Ab', 16.00, 1.00, 15.00, 9.00, 0, 1, 0, 1, 1, '2022-09-28 14:15:39', '2022-09-28 14:42:58'),
(3, 1, 1, 1, 1, 3, 'Cloves Kulit', 16.00, 1.00, 15.00, 9.00, 0, 1, 1, 1, 1, '2022-09-28 14:15:39', '2022-09-28 15:10:21'),
(4, 1, 1, 1, 1, 1, 'Debu', 2.00, 1.00, 1.00, 9.00, 0, 0, 0, 1, 1, '2022-09-28 14:16:11', '2022-09-28 14:42:58'),
(5, 1, 1, 1, 1, 2, 'Kulit Tempel', 2.00, 1.00, 1.00, 9.00, 0, 0, 0, 1, 1, '2022-09-28 14:16:11', '2022-09-28 14:42:58'),
(6, 1, 1, 1, 1, 3, 'JAMUR', 2.00, 1.00, 1.00, 9.00, 0, 0, 0, 1, 1, '2022-09-28 14:16:11', '2022-09-28 14:42:58'),
(7, 1, 1, 1, 1, 4, 'BWP', 5.00, 1.00, 4.00, 9.00, 0, 0, 0, 1, 1, '2022-09-28 14:16:11', '2022-09-28 14:42:58'),
(8, 1, 1, 1, 1, 1, 'Pala Utuh', 27.00, 1.00, 26.00, 9.00, 0, 0, 2, 1, 1, '2022-09-28 14:16:36', '2022-09-28 14:42:58'),
(20, 1, 1, 1, 1, 4, 'Cloves Ss', 11.00, 1.00, 10.00, 9.00, 1, 1, 0, 1, 1, '2022-09-28 14:39:24', '2022-09-28 14:42:58'),
(21, 1, 1, 1, 1, 2, 'Debu', 2.00, 1.00, 1.00, 9.00, 1, 0, 0, 1, 1, '2022-09-28 14:39:36', '2022-09-28 14:42:58'),
(22, 1, 1, 1, 1, 1, 'Pala Utuh', 14.00, 1.00, 13.00, 9.00, 1, 0, 2, 1, 1, '2022-09-28 14:39:54', '2022-09-28 14:42:58'),
(24, 1, 1, 1, 1, 5, 'Cloves Ss', 2.00, 1.00, 1.00, 9.00, 2, 1, 0, 1, 1, '2022-09-28 14:41:20', '2022-09-28 14:42:58'),
(26, 1, 1, 1, 1, 2, 'Debu', 2.00, 1.00, 1.00, 9.00, 2, 0, 0, 1, 1, '2022-09-28 14:42:15', '2022-09-28 14:42:58'),
(27, 1, 1, 1, 1, 1, 'Pala Utuh', 7.00, 1.00, 6.00, 9.00, 2, 0, 0, 1, 1, '2022-09-28 14:42:26', '2022-09-28 14:42:58'),
(28, 1, 1, 1, 2, 1, 'Cloves Ss', 16.00, 1.00, 15.00, 4.00, 0, 1, 0, 1, 1, '2022-09-28 14:45:46', '2022-09-28 14:59:02'),
(29, 1, 1, 1, 2, 2, 'Cloves Ab', 16.00, 1.00, 15.00, 4.00, 0, 1, 0, 1, 1, '2022-09-28 14:45:46', '2022-09-28 14:59:02'),
(30, 1, 1, 1, 2, 3, 'Cloves Kulit', 16.00, 1.00, 15.00, 4.00, 0, 1, 1, 1, 1, '2022-09-28 14:45:46', '2022-09-28 15:10:21'),
(31, 1, 1, 1, 2, 1, 'Debu', 2.00, 1.00, 1.00, 4.00, 0, 0, 0, 1, 1, '2022-09-28 14:47:27', '2022-09-28 14:59:02'),
(32, 1, 1, 1, 2, 2, 'Kulit Tempel', 2.00, 1.00, 1.00, 4.00, 0, 0, 0, 1, 1, '2022-09-28 14:47:27', '2022-09-28 14:59:02'),
(33, 1, 1, 1, 2, 3, 'JAMUR', 2.00, 1.00, 1.00, 4.00, 0, 0, 0, 1, 1, '2022-09-28 14:47:27', '2022-09-28 14:59:02'),
(34, 1, 1, 1, 2, 4, 'BWP', 5.00, 1.00, 4.00, 4.00, 0, 0, 0, 1, 1, '2022-09-28 14:47:27', '2022-09-28 14:59:02'),
(35, 1, 1, 1, 2, 1, 'Pala Utuh', 26.00, 1.00, 25.00, 4.00, 0, 0, 2, 1, 1, '2022-09-28 14:48:11', '2022-09-28 14:59:02'),
(36, 1, 1, 1, 2, 4, 'Cloves Ab', 2.00, 1.00, 1.00, 4.00, 1, 1, 0, 1, 1, '2022-09-28 14:55:21', '2022-09-28 14:59:02'),
(37, 1, 1, 1, 2, 2, 'Debu', 2.00, 1.00, 1.00, 4.00, 1, 0, 0, 1, 1, '2022-09-28 14:55:39', '2022-09-28 14:59:02'),
(38, 1, 1, 1, 2, 1, 'Pala Utuh', 23.00, 1.00, 22.00, 4.00, 1, 0, 2, 1, 1, '2022-09-28 14:55:56', '2022-09-28 14:59:02'),
(39, 1, 1, 1, 2, 5, 'Cloves Ab', 3.00, 1.00, 2.00, 4.00, 2, 1, 0, 1, 1, '2022-09-28 14:57:42', '2022-09-28 14:59:02'),
(40, 1, 1, 1, 2, 2, 'JAMUR', 2.00, 1.00, 1.00, 4.00, 2, 0, 0, 1, 1, '2022-09-28 14:57:55', '2022-09-28 14:59:02'),
(41, 1, 1, 1, 2, 1, 'Pala Utuh', 20.00, 1.00, 19.00, 4.00, 2, 0, 0, 1, 1, '2022-09-28 14:58:53', '2022-09-28 14:59:02'),
(42, 1, 1, 1, 3, 1, 'Cloves Ss', 16.00, 1.00, 15.00, 1.00, 0, 1, 0, 1, 1, '2022-09-28 15:00:10', '2022-09-28 15:06:06'),
(43, 1, 1, 1, 3, 2, 'Cloves Ab', 16.00, 1.00, 15.00, 1.00, 0, 1, 0, 1, 1, '2022-09-28 15:00:10', '2022-09-28 15:06:06'),
(44, 1, 1, 1, 3, 3, 'Cloves Kulit', 16.00, 1.00, 15.00, 1.00, 0, 1, 1, 1, 1, '2022-09-28 15:00:10', '2022-09-28 15:10:21'),
(45, 1, 1, 1, 3, 1, 'Debu', 2.00, 1.00, 1.00, 1.00, 0, 0, 0, 1, 1, '2022-09-28 15:00:48', '2022-09-28 15:06:06'),
(46, 1, 1, 1, 3, 2, 'Kulit Tempel', 2.00, 1.00, 1.00, 1.00, 0, 0, 0, 1, 1, '2022-09-28 15:00:48', '2022-09-28 15:06:06'),
(47, 1, 1, 1, 3, 3, 'JAMUR', 2.00, 1.00, 1.00, 1.00, 0, 0, 0, 1, 1, '2022-09-28 15:00:48', '2022-09-28 15:06:06'),
(48, 1, 1, 1, 3, 4, 'BWP', 6.00, 1.00, 5.00, 1.00, 0, 0, 0, 1, 1, '2022-09-28 15:00:48', '2022-09-28 15:06:06'),
(49, 1, 1, 1, 3, 1, 'Pala Utuh', 26.00, 1.00, 25.00, 1.00, 0, 0, 2, 1, 1, '2022-09-28 15:01:37', '2022-09-28 15:06:06'),
(50, 1, 1, 1, 3, 4, 'Cloves Ab', 6.00, 1.00, 5.00, 1.00, 1, 1, 0, 1, 1, '2022-09-28 15:02:41', '2022-09-28 15:06:06'),
(51, 1, 1, 1, 3, 2, 'Debu', 2.00, 1.00, 1.00, 1.00, 1, 0, 0, 1, 1, '2022-09-28 15:03:16', '2022-09-28 15:06:06'),
(52, 1, 1, 1, 3, 1, 'Pala Utuh', 23.00, 1.00, 22.00, 1.00, 1, 0, 2, 1, 1, '2022-09-28 15:03:30', '2022-09-28 15:06:06'),
(53, 1, 1, 1, 3, 5, 'Cloves Ab', 6.00, 1.00, 5.00, 1.00, 2, 1, 0, 1, 1, '2022-09-28 15:04:59', '2022-09-28 15:06:06'),
(54, 1, 1, 1, 3, 2, 'Debu', 2.00, 1.00, 1.00, 1.00, 2, 0, 0, 1, 1, '2022-09-28 15:05:32', '2022-09-28 15:06:06'),
(55, 1, 1, 1, 3, 1, 'Pala Utuh', 15.00, 1.00, 14.00, 1.00, 2, 0, 0, 1, 1, '2022-09-28 15:05:52', '2022-09-28 15:06:06');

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
(1, 'Ghofur', 'GHF', 1, 1, 1, 1, '2022-09-28 14:12:35', '2022-09-28 14:12:35');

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
(5, 'Akbar Bintang Mahendra', NULL, NULL, NULL, 1, 'SA', 'akbarbintangmahendra@gmail.com', NULL, '$2y$10$2qP5wT/qk2rmT0yqpVJ.Ye1I0MPB5axqLMvqMlVx8rwyo5i2NUyhm', NULL, NULL, NULL, 5, 5, NULL, '2022-09-28 07:03:56', '2022-09-28 07:03:56');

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `cuttings`
--
ALTER TABLE `cuttings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `histories`
--
ALTER TABLE `histories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=242;

--
-- AUTO_INCREMENT for table `labels`
--
ALTER TABLE `labels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `label_details`
--
ALTER TABLE `label_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `production_details`
--
ALTER TABLE `production_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `sack_weights`
--
ALTER TABLE `sack_weights`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `share_lines`
--
ALTER TABLE `share_lines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `shifts`
--
ALTER TABLE `shifts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sortings`
--
ALTER TABLE `sortings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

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
