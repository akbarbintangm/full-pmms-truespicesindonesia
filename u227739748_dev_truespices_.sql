-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jan 18, 2023 at 08:57 AM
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
`id_merger_to_pallet` bigint(20) DEFAULT NULL,
`status` int(11) NOT NULL,
`created_by` bigint(20) DEFAULT NULL,
`updated_by` bigint(20) DEFAULT NULL,
`created_at` timestamp NULL DEFAULT NULL,
`updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Indexes for dumped tables
--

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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `metal_detectors`
--
ALTER TABLE `metal_detectors`
MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `metal_detector_details`
--
ALTER TABLE `metal_detector_details`
MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `pallet_productions`
--
ALTER TABLE `pallet_productions`
MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pallet_warehouses`
--
ALTER TABLE `pallet_warehouses`
MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `plug_samples`
--
ALTER TABLE `plug_samples`
MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `plug_sample_details`
--
ALTER TABLE `plug_sample_details`
MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `rackings`
--
ALTER TABLE `rackings`
MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `racking_details`
--
ALTER TABLE `racking_details`
MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rapid_tests`
--
ALTER TABLE `rapid_tests`
MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `rapid_test_details`
--
ALTER TABLE `rapid_test_details`
MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
