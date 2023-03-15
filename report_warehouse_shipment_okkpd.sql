--
-- Table structure for table `report_download_authority_products`
--

DROP TABLE IF EXISTS `report_download_authority_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `report_download_authority_products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_authority_product` bigint NOT NULL,
  `id_report_first_authority_product` bigint DEFAULT NULL,
  `id_report_second_authority_product` bigint DEFAULT NULL,
  `id_report_third_authority_product` bigint DEFAULT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `report_download_authority_products`
--

LOCK TABLES `report_download_authority_products` WRITE;
/*!40000 ALTER TABLE `report_download_authority_products` DISABLE KEYS */;
/*!40000 ALTER TABLE `report_download_authority_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `report_download_first_authority_products`
--

DROP TABLE IF EXISTS `report_download_first_authority_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `report_download_first_authority_products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_authority_product` bigint NOT NULL,
  `id_report_authority_product` bigint NOT NULL,
  `number_sack` bigint NOT NULL,
  `label_pallet_number_1` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_3` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_4` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_5` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_6` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_7` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_8` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_9` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_10` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_11` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_12` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_13` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_14` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_15` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_16` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_17` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_18` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_19` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_20` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_21` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_22` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_23` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_24` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_25` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_26` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_27` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_28` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_29` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_30` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_31` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_32` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_33` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_34` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_35` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_36` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_37` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_38` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_39` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_40` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_41` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_42` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_43` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_44` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_45` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_46` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_47` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_48` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_49` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_50` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `report_download_first_authority_products`
--

LOCK TABLES `report_download_first_authority_products` WRITE;
/*!40000 ALTER TABLE `report_download_first_authority_products` DISABLE KEYS */;
/*!40000 ALTER TABLE `report_download_first_authority_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `report_download_first_shipments`
--

DROP TABLE IF EXISTS `report_download_first_shipments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `report_download_first_shipments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_shipment` bigint NOT NULL,
  `id_report_shipment` bigint NOT NULL,
  `number_sack` bigint NOT NULL,
  `label_pallet_number_1` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_3` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_4` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_5` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_6` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_7` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_8` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_9` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_10` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_11` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_12` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_13` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_14` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_15` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_16` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_17` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_18` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_19` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_20` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_21` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_22` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_23` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_24` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_25` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_26` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_27` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_28` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_29` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_30` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_31` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_32` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_33` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_34` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_35` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_36` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_37` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_38` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_39` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_40` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_41` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_42` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_43` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_44` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_45` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_46` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_47` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_48` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_49` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_50` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `report_download_first_shipments`
--

LOCK TABLES `report_download_first_shipments` WRITE;
/*!40000 ALTER TABLE `report_download_first_shipments` DISABLE KEYS */;
/*!40000 ALTER TABLE `report_download_first_shipments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `report_download_second_authority_products`
--

DROP TABLE IF EXISTS `report_download_second_authority_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `report_download_second_authority_products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_authority_product` bigint NOT NULL,
  `id_report_authority_product` bigint NOT NULL,
  `number_sack` bigint NOT NULL,
  `label_pallet_number_51` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_52` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_53` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_54` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_55` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_56` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_57` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_58` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_59` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_60` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_61` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_62` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_63` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_64` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_65` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_66` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_67` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_68` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_69` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_70` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_71` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_72` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_73` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_74` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_75` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_76` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_77` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_78` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_79` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_80` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_81` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_82` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_83` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_84` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_85` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_86` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_87` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_88` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_89` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_90` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_91` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_92` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_93` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_94` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_95` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_96` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_97` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_98` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_99` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_100` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `report_download_second_authority_products`
--

LOCK TABLES `report_download_second_authority_products` WRITE;
/*!40000 ALTER TABLE `report_download_second_authority_products` DISABLE KEYS */;
/*!40000 ALTER TABLE `report_download_second_authority_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `report_download_second_shipments`
--

DROP TABLE IF EXISTS `report_download_second_shipments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `report_download_second_shipments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_shipment` bigint NOT NULL,
  `id_report_shipment` bigint NOT NULL,
  `number_sack` bigint NOT NULL,
  `label_pallet_number_51` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_52` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_53` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_54` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_55` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_56` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_57` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_58` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_59` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_60` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_61` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_62` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_63` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_64` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_65` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_66` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_67` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_68` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_69` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_70` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_71` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_72` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_73` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_74` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_75` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_76` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_77` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_78` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_79` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_80` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_81` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_82` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_83` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_84` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_85` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_86` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_87` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_88` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_89` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_90` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_91` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_92` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_93` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_94` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_95` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_96` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_97` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_98` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_99` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_100` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `report_download_second_shipments`
--

LOCK TABLES `report_download_second_shipments` WRITE;
/*!40000 ALTER TABLE `report_download_second_shipments` DISABLE KEYS */;
/*!40000 ALTER TABLE `report_download_second_shipments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `report_download_shipments`
--

DROP TABLE IF EXISTS `report_download_shipments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `report_download_shipments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_shipment` bigint NOT NULL,
  `id_report_first_shipment` bigint DEFAULT NULL,
  `id_report_second_shipment` bigint DEFAULT NULL,
  `id_report_third_shipment` bigint DEFAULT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `report_download_shipments`
--

LOCK TABLES `report_download_shipments` WRITE;
/*!40000 ALTER TABLE `report_download_shipments` DISABLE KEYS */;
/*!40000 ALTER TABLE `report_download_shipments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `report_download_third_authority_products`
--

DROP TABLE IF EXISTS `report_download_third_authority_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `report_download_third_authority_products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_authority_product` bigint NOT NULL,
  `id_report_authority_product` bigint NOT NULL,
  `number_sack` bigint NOT NULL,
  `label_pallet_number_101` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_102` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_103` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_104` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_105` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_106` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_107` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_108` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_109` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_110` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_111` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_112` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_113` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_114` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_115` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_116` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_117` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_118` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_119` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_120` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_121` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_122` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_123` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_124` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_125` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_126` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_127` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_128` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_129` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_130` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_131` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_132` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_133` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_134` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_135` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_136` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_137` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_138` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_139` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_140` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_141` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_142` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_143` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_144` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_145` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_146` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_147` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_148` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_149` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_150` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `report_download_third_authority_products`
--

LOCK TABLES `report_download_third_authority_products` WRITE;
/*!40000 ALTER TABLE `report_download_third_authority_products` DISABLE KEYS */;
/*!40000 ALTER TABLE `report_download_third_authority_products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `report_download_third_shipments`
--

DROP TABLE IF EXISTS `report_download_third_shipments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `report_download_third_shipments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `id_shipment` bigint NOT NULL,
  `id_report_shipment` bigint NOT NULL,
  `number_sack` bigint NOT NULL,
  `label_pallet_number_101` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_102` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_103` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_104` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_105` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_106` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_107` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_108` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_109` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_110` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_111` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_112` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_113` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_114` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_115` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_116` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_117` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_118` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_119` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_120` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_121` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_122` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_123` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_124` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_125` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_126` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_127` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_128` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_129` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_130` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_131` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_132` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_133` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_134` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_135` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_136` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_137` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_138` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_139` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_140` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_141` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_142` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_143` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_144` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_145` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_146` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_147` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_148` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_149` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `label_pallet_number_150` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` bigint DEFAULT NULL,
  `updated_by` bigint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `report_download_third_shipments`
--

LOCK TABLES `report_download_third_shipments` WRITE;
/*!40000 ALTER TABLE `report_download_third_shipments` DISABLE KEYS */;
/*!40000 ALTER TABLE `report_download_third_shipments` ENABLE KEYS */;
UNLOCK TABLES;
