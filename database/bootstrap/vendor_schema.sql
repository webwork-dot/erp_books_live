-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: erp_client_kirtibookin
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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
-- Table structure for table `address`
--

DROP TABLE IF EXISTS `address`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `address` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `dial_code` varchar(10) DEFAULT '+91',
  `alternate_phone` varchar(100) DEFAULT NULL,
  `alternate_dial_code` varchar(10) DEFAULT NULL,
  `address` text NOT NULL,
  `country_id` int(11) DEFAULT NULL,
  `country_name` varchar(100) DEFAULT NULL,
  `area` varchar(200) DEFAULT NULL,
  `state` varchar(50) NOT NULL,
  `city` varchar(50) NOT NULL,
  `pincode` varchar(255) NOT NULL,
  `landmark` varchar(100) NOT NULL,
  `type` varchar(10) NOT NULL,
  `other_address` varchar(250) DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `email` varchar(50) DEFAULT NULL,
  `building_name` varchar(100) DEFAULT NULL,
  `flat_house_no` varchar(100) DEFAULT NULL,
  `location` longtext CHARACTER SET utf8 COLLATE utf8_general_ci DEFAULT NULL,
  `lattitude` varchar(50) DEFAULT NULL,
  `longitude` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=940 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `address_cities`
--

DROP TABLE IF EXISTS `address_cities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `address_cities` (
  `id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `long` varchar(255) DEFAULT NULL,
  `lat` varchar(255) DEFAULT NULL,
  `state_id` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `address_states`
--

DROP TABLE IF EXISTS `address_states`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `address_states` (
  `id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `long` varchar(255) DEFAULT NULL,
  `lat` varchar(255) DEFAULT NULL,
  `country_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `banners`
--

DROP TABLE IF EXISTS `banners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `banners` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) NOT NULL,
  `banner_image` varchar(500) NOT NULL,
  `alt_text` varchar(255) DEFAULT NULL,
  `caption` varchar(500) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_vendor_id` (`vendor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `blogs`
--

DROP TABLE IF EXISTS `blogs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `blogs` (
  `id` int(11) NOT NULL,
  `slug` varchar(250) NOT NULL,
  `wp_url` varchar(250) NOT NULL,
  `name` varchar(250) NOT NULL,
  `author` varchar(250) NOT NULL,
  `date` date DEFAULT NULL,
  `image` varchar(250) NOT NULL,
  `yt_url` varchar(300) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `shrt_desc` text NOT NULL,
  `meta_title` varchar(250) NOT NULL,
  `meta_keyword` text NOT NULL,
  `meta_description` text NOT NULL,
  `created_at` datetime NOT NULL,
  `last_modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `parent_id` int(11) unsigned DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_parent_id` (`parent_id`),
  KEY `idx_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `chatbot_messages`
--

DROP TABLE IF EXISTS `chatbot_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `chatbot_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `session_id` varchar(100) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `sender` enum('bot','user') NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `session_id` (`session_id`),
  KEY `user_id` (`user_id`),
  KEY `created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=2965 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `ci_sessions`
--

DROP TABLE IF EXISTS `ci_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ci_sessions` (
  `id` varchar(100) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `timestamp` int(10) unsigned NOT NULL DEFAULT 0,
  `data` blob NOT NULL,
  PRIMARY KEY (`id`),
  KEY `ci_sessions_timestamp` (`timestamp`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `cities`
--

DROP TABLE IF EXISTS `cities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cities` (
  `id` mediumint(9) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `country_id` int(11) NOT NULL DEFAULT 101 COMMENT '101 = India',
  `state_id` mediumint(9) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_state_id` (`state_id`),
  KEY `idx_country_id` (`country_id`),
  CONSTRAINT `fk_cities_country` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cities_state` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=47960 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Cities';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `classes`
--

DROP TABLE IF EXISTS `classes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `classes` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `class_name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `client_settings`
--

DROP TABLE IF EXISTS `client_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `client_settings` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `client_users`
--

DROP TABLE IF EXISTS `client_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `client_users` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int(11) unsigned DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_username` (`username`),
  KEY `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `countries`
--

DROP TABLE IF EXISTS `countries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `countries` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(64) NOT NULL DEFAULT '',
  `iso_code` varchar(2) NOT NULL COMMENT 'ISO 3166-1 alpha-2 code',
  `isd_code` varchar(7) DEFAULT NULL COMMENT 'International Subscriber Dialing code',
  `flag` varchar(250) DEFAULT NULL COMMENT 'Flag image filename',
  PRIMARY KEY (`id`),
  KEY `idx_name` (`name`),
  KEY `idx_iso_code` (`iso_code`)
) ENGINE=InnoDB AUTO_INCREMENT=102 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Countries';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `cronjob_track`
--

DROP TABLE IF EXISTS `cronjob_track`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cronjob_track` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` varchar(50) DEFAULT NULL,
  `order_slot` varchar(150) DEFAULT NULL,
  `function_name` varchar(500) NOT NULL,
  `json_request` longtext DEFAULT NULL,
  `json_data` longtext DEFAULT NULL,
  `remark` text DEFAULT NULL,
  `created_date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=63 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `currencies`
--

DROP TABLE IF EXISTS `currencies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `currencies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `country` varchar(50) NOT NULL,
  `code` varchar(10) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `symbol` varchar(10) DEFAULT NULL,
  `currency_format` varchar(30) DEFAULT 'us',
  `symbol_direction` varchar(30) DEFAULT 'left',
  `space_money_symbol` tinyint(1) DEFAULT 0,
  `exchange_rate` decimal(16,4) DEFAULT 0.0000,
  `status` tinyint(1) DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customers` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_agent_users`
--

DROP TABLE IF EXISTS `erp_agent_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_agent_users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `is_delete` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` int(10) unsigned DEFAULT NULL,
  `updated_by` int(10) unsigned DEFAULT NULL,
  `last_login` datetime DEFAULT NULL,
  `unique_id` varchar(255) DEFAULT NULL,
  `fcm_token` text DEFAULT NULL,
  `platform` varchar(50) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_agent_username` (`username`),
  UNIQUE KEY `uniq_agent_email` (`email`),
  KEY `idx_agent_status` (`status`),
  KEY `idx_agent_unique_id` (`unique_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_bookset_package_products`
--

DROP TABLE IF EXISTS `erp_bookset_package_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_bookset_package_products` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `package_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_bookset_packages table',
  `product_type` enum('textbook','notebook') NOT NULL COMMENT 'Type of product (textbook or notebook)',
  `product_id` int(11) unsigned NOT NULL COMMENT 'Product ID (textbook_id or notebook_id)',
  `display_name` varchar(255) NOT NULL COMMENT 'Display Name for this product in the package',
  `quantity` int(11) NOT NULL DEFAULT 1 COMMENT 'Quantity',
  `discounted_mrp` decimal(10,2) NOT NULL COMMENT 'Discounted MRP',
  `is_it` enum('mandatory','optional','mandatory+optional') NOT NULL DEFAULT 'mandatory' COMMENT 'Is It? (mandatory, optional, or mandatory+optional)',
  `weight` decimal(10,2) NOT NULL COMMENT 'Weight of this product (in gm)',
  `note` text DEFAULT NULL COMMENT 'Note for this product',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_package_id` (`package_id`),
  KEY `idx_product_type` (`product_type`),
  KEY `idx_product_id` (`product_id`),
  KEY `idx_status` (`status`),
  CONSTRAINT `fk_bookset_package_products_package` FOREIGN KEY (`package_id`) REFERENCES `erp_bookset_packages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Products within Bookset Packages';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_bookset_packages`
--

DROP TABLE IF EXISTS `erp_bookset_packages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_bookset_packages` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_clients table',
  `bookset_id` int(11) unsigned DEFAULT NULL COMMENT 'Foreign key to erp_booksets table',
  `school_id` int(11) NOT NULL COMMENT 'Foreign key to erp_schools table',
  `board_id` int(11) NOT NULL COMMENT 'Foreign key to erp_school_boards table',
  `grade_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_textbook_grades table',
  `category_id` int(11) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL COMMENT 'Package category type: textbook, notebook, or stationery',
  `package_name` varchar(255) NOT NULL COMMENT 'Package Name',
  `package_price` decimal(10,2) DEFAULT 0.00 COMMENT 'Package Price',
  `package_offer_price` decimal(10,2) DEFAULT 0.00 COMMENT 'Package Offer Price',
  `gst` decimal(5,2) DEFAULT 0.00 COMMENT 'GST Percentage',
  `hsn` varchar(50) DEFAULT NULL COMMENT 'HSN Code',
  `package_weight` decimal(10,2) NOT NULL COMMENT 'Weight of Package (in gm)',
  `is_it` enum('mandatory','optional','mandatory+optional') NOT NULL DEFAULT 'mandatory' COMMENT 'Is It? (mandatory, optional, or mandatory+optional)',
  `note` text DEFAULT NULL COMMENT 'Note',
  `mandatory_count` int(11) NOT NULL DEFAULT 0 COMMENT 'Number of mandatory products',
  `optional_count` int(11) NOT NULL DEFAULT 0 COMMENT 'Number of optional products',
  `mandatory_optional_count` int(11) NOT NULL DEFAULT 0 COMMENT 'Number of mandatory+optional products',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `with_product` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 = Package with products, 0 = Package without products',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_board_id` (`board_id`),
  KEY `idx_grade_id` (`grade_id`),
  KEY `idx_category_id` (`category_id`),
  KEY `idx_status` (`status`),
  KEY `idx_is_it` (`is_it`),
  KEY `idx_with_product` (`with_product`),
  KEY `idx_bookset_id` (`bookset_id`),
  KEY `idx_category` (`category`),
  CONSTRAINT `fk_bookset_packages_board` FOREIGN KEY (`board_id`) REFERENCES `erp_school_boards` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_bookset_packages_grade` FOREIGN KEY (`grade_id`) REFERENCES `erp_textbook_grades` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_bookset_packages_school` FOREIGN KEY (`school_id`) REFERENCES `erp_schools` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=372 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bookset Packages';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_bookset_requirement_extras`
--

DROP TABLE IF EXISTS `erp_bookset_requirement_extras`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_bookset_requirement_extras` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `requirement_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_bookset_requirements table',
  `package_product_id` int(11) unsigned NOT NULL COMMENT 'Optional package product left out of this requirement',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_requirement_line` (`requirement_id`,`package_product_id`),
  KEY `idx_requirement_id` (`requirement_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Optional bookset lines excluded from a school requirement';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_bookset_requirements`
--

DROP TABLE IF EXISTS `erp_bookset_requirements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_bookset_requirements` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_clients table',
  `bookset_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_booksets table',
  `sets_required` int(11) unsigned NOT NULL DEFAULT 0 COMMENT 'Number of sets to buy for this bookset',
  `included` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 = included in the purchase, 0 = excluded',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_bookset_requirement` (`bookset_id`),
  KEY `idx_vendor_id` (`vendor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='School requirement set counts per bookset';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_booksets`
--

DROP TABLE IF EXISTS `erp_booksets`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_booksets` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_clients table',
  `school_id` int(11) NOT NULL COMMENT 'Foreign key to erp_schools table',
  `board_id` int(11) NOT NULL COMMENT 'Foreign key to erp_school_boards table',
  `grade_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_textbook_grades table',
  `bookset_name` varchar(255) DEFAULT NULL COMMENT 'Bookset Name (optional)',
  `note` text DEFAULT NULL COMMENT 'Optional bookset note (HTML)',
  `slug` varchar(255) DEFAULT NULL,
  `has_products` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 = Bookset with products, 0 = Bookset without products',
  `show_products_on_website` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 = show products and item prices on the storefront, 0 = storefront shows the package only',
  `mandatory_packages` int(11) NOT NULL DEFAULT 0 COMMENT 'Number of mandatory packages required',
  `total_packages` int(11) NOT NULL DEFAULT 0 COMMENT 'Total number of packages in this bookset',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `accounting_period` varchar(16) DEFAULT NULL,
  `carried_from_id` int(11) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_board_id` (`board_id`),
  KEY `idx_grade_id` (`grade_id`),
  KEY `idx_status` (`status`),
  KEY `idx_has_products` (`has_products`),
  KEY `idx_accounting_period` (`accounting_period`),
  KEY `idx_is_deleted` (`is_deleted`),
  KEY `idx_deleted_at` (`deleted_at`)
) ENGINE=InnoDB AUTO_INCREMENT=87 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Booksets - Groups of Packages';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_client_feature_subcategories`
--

DROP TABLE IF EXISTS `erp_client_feature_subcategories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_client_feature_subcategories` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `client_id` int(11) unsigned NOT NULL COMMENT 'Client/Vendor ID',
  `feature_id` int(11) unsigned NOT NULL COMMENT 'Main Feature ID (parent category)',
  `subcategory_id` int(11) unsigned NOT NULL COMMENT 'Sub-category Feature ID',
  `is_enabled` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Is sub-category enabled for this client',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_client_feature_subcategory` (`client_id`,`feature_id`,`subcategory_id`),
  KEY `idx_client_id` (`client_id`),
  KEY `idx_feature_id` (`feature_id`),
  KEY `idx_subcategory_id` (`subcategory_id`),
  CONSTRAINT `fk_client_feature_subcategories_client` FOREIGN KEY (`client_id`) REFERENCES `erp_clients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_client_feature_subcategories_feature` FOREIGN KEY (`feature_id`) REFERENCES `erp_features` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_client_feature_subcategories_subcategory` FOREIGN KEY (`subcategory_id`) REFERENCES `erp_features` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=60 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Sub-category assignments to clients/vendors';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_client_features`
--

DROP TABLE IF EXISTS `erp_client_features`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_client_features` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `client_id` int(11) unsigned NOT NULL COMMENT 'Client ID',
  `feature_id` int(11) unsigned NOT NULL COMMENT 'Feature ID',
  `is_enabled` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Is feature enabled for this client',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_client_feature` (`client_id`,`feature_id`),
  KEY `idx_client_id` (`client_id`),
  KEY `idx_feature_id` (`feature_id`),
  CONSTRAINT `fk_client_features_client` FOREIGN KEY (`client_id`) REFERENCES `erp_clients` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_client_features_feature` FOREIGN KEY (`feature_id`) REFERENCES `erp_features` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1013 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Feature assignments to clients';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_client_settings`
--

DROP TABLE IF EXISTS `erp_client_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_client_settings` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `client_id` int(11) unsigned NOT NULL COMMENT 'Client ID',
  `logo` varchar(255) DEFAULT NULL COMMENT 'Client logo path',
  `primary_color` varchar(7) DEFAULT '#007bff' COMMENT 'Primary brand color (hex)',
  `secondary_color` varchar(7) DEFAULT '#6c757d' COMMENT 'Secondary brand color (hex)',
  `theme` varchar(50) DEFAULT 'default' COMMENT 'Theme name',
  `sms_provider` varchar(50) DEFAULT NULL COMMENT 'SMS provider name',
  `sms_credentials` text DEFAULT NULL COMMENT 'SMS credentials (JSON)',
  `email_smtp_config` text DEFAULT NULL COMMENT 'Email SMTP configuration (JSON)',
  `whatsapp_config` text DEFAULT NULL COMMENT 'WhatsApp configuration (JSON)',
  `firebase_config` text DEFAULT NULL COMMENT 'Firebase configuration (JSON)',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `client_id` (`client_id`),
  KEY `idx_client_id` (`client_id`),
  CONSTRAINT `fk_client_settings_client` FOREIGN KEY (`client_id`) REFERENCES `erp_clients` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Client branding and configuration';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_clients`
--

DROP TABLE IF EXISTS `erp_clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_clients` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL COMMENT 'Client/Vendor name',
  `address` text DEFAULT NULL,
  `shop_2_address` text DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `pan` varchar(20) DEFAULT NULL,
  `gstin` varchar(20) DEFAULT NULL,
  `domain` varchar(255) NOT NULL COMMENT 'Client domain (e.g., shyam.com)',
  `username` varchar(100) DEFAULT NULL COMMENT 'Vendor login username',
  `password` varchar(255) DEFAULT NULL COMMENT 'Vendor login password (SHA1 hash)',
  `database_name` varchar(100) NOT NULL COMMENT 'Client database name',
  `db_username` varchar(100) DEFAULT NULL,
  `db_password` varchar(100) DEFAULT NULL,
  `out_of_stock_msg` varchar(500) DEFAULT NULL,
  `status` enum('active','suspended','inactive') NOT NULL DEFAULT 'active' COMMENT 'Client status',
  `sidebar_color` varchar(50) DEFAULT 'sidebarbg1' COMMENT 'Sidebar color theme (sidebarbg1-sidebarbg6)',
  `logo` varchar(255) DEFAULT NULL COMMENT 'Vendor logo file path',
  `favicon` varchar(255) DEFAULT NULL,
  `site_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `payment_gateway` varchar(50) DEFAULT '' COMMENT 'Payment gateway provider: razorpay|ccavenue|hdfc',
  `shipping_providers` varchar(255) DEFAULT NULL,
  `razorpay_key_id` varchar(255) DEFAULT NULL COMMENT 'Razorpay Key ID (Live)',
  `razorpay_key_secret` varchar(255) DEFAULT NULL COMMENT 'Razorpay Key Secret (Live)',
  `ccavenue_merchant_id` varchar(255) DEFAULT NULL COMMENT 'CCAvenue Merchant ID (Live)',
  `ccavenue_access_code` varchar(255) DEFAULT NULL COMMENT 'CCAvenue Access Code (Live)',
  `ccavenue_working_key` varchar(255) DEFAULT NULL COMMENT 'CCAvenue Working Key (Live)',
  `hdfc_merchant_id` varchar(255) DEFAULT NULL COMMENT 'HDFC SmartGateway Merchant ID',
  `hdfc_api_key` varchar(255) DEFAULT NULL COMMENT 'HDFC SmartGateway API Key',
  `hdfc_reseller_id` varchar(255) DEFAULT NULL COMMENT 'HDFC SmartGateway Reseller ID',
  `hdfc_session_url` varchar(512) DEFAULT NULL COMMENT 'HDFC session endpoint (prod or UAT)',
  `zepto_mail_api_key` varchar(255) DEFAULT NULL COMMENT 'Zepto Mail API Key',
  `zepto_mail_from_email` varchar(255) DEFAULT NULL COMMENT 'Zepto Mail From Email Address',
  `zepto_mail_from_name` varchar(255) DEFAULT NULL COMMENT 'Zepto Mail From Name',
  `firebase_api_key` varchar(255) DEFAULT NULL COMMENT 'Firebase API Key',
  `firebase_auth_domain` varchar(255) DEFAULT NULL COMMENT 'Firebase Auth Domain',
  `firebase_project_id` varchar(255) DEFAULT NULL COMMENT 'Firebase Project ID',
  `firebase_storage_bucket` varchar(255) DEFAULT NULL COMMENT 'Firebase Storage Bucket',
  `firebase_messaging_sender_id` varchar(255) DEFAULT NULL COMMENT 'Firebase Messaging Sender ID',
  `firebase_app_id` varchar(255) DEFAULT NULL COMMENT 'Firebase App ID',
  `whatsapp_support_api_token_hash` varchar(64) DEFAULT NULL COMMENT 'SHA-256 of WhatsApp Support API token',
  `whatsapp_support_api_token_prefix` varchar(16) DEFAULT NULL COMMENT 'Visible token prefix for admin UI',
  `whatsapp_support_api_token_status` enum('active','revoked') DEFAULT NULL COMMENT 'WhatsApp Support API token status',
  `whatsapp_support_api_token_created_at` datetime DEFAULT NULL COMMENT 'When current WhatsApp Support API token was issued',
  `whatsapp_support_api_token_last_used_at` datetime DEFAULT NULL COMMENT 'Last successful authenticated API call',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `domain` (`domain`),
  UNIQUE KEY `database_name` (`database_name`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `uq_whatsapp_support_api_token_hash` (`whatsapp_support_api_token_hash`),
  KEY `idx_domain` (`domain`),
  KEY `idx_status` (`status`),
  KEY `idx_username` (`username`),
  KEY `idx_sidebar_color` (`sidebar_color`),
  KEY `idx_logo` (`logo`),
  KEY `idx_payment_gateway` (`payment_gateway`),
  KEY `idx_site_title` (`site_title`)
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Client/Vendor information';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_features`
--

DROP TABLE IF EXISTS `erp_features`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_features` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` int(11) unsigned DEFAULT NULL COMMENT 'Parent feature ID (NULL for main category, feature_id for sub-category)',
  `name` varchar(100) NOT NULL COMMENT 'Feature name',
  `slug` varchar(100) NOT NULL COMMENT 'Feature slug (e.g., books, bookset, uniforms)',
  `description` text DEFAULT NULL COMMENT 'Feature description',
  `is_school` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Is this a school-specific feature',
  `is_active` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Is feature active globally',
  `has_variations` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Feature supports product variations',
  `has_size` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Feature supports size options',
  `has_colour` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Feature supports colour options',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_slug` (`slug`),
  KEY `idx_is_active` (`is_active`),
  KEY `idx_parent_id` (`parent_id`),
  CONSTRAINT `fk_features_parent` FOREIGN KEY (`parent_id`) REFERENCES `erp_features` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Available features';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_houses`
--

DROP TABLE IF EXISTS `erp_houses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_houses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `color_code` varchar(20) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_individual_product_categories`
--

DROP TABLE IF EXISTS `erp_individual_product_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_individual_product_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) NOT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `vendor_id` (`vendor_id`),
  KEY `status` (`status`),
  KEY `parent_id` (`parent_id`),
  CONSTRAINT `fk_category_parent` FOREIGN KEY (`parent_id`) REFERENCES `erp_individual_product_categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_individual_product_category_mapping`
--

DROP TABLE IF EXISTS `erp_individual_product_category_mapping`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_individual_product_category_mapping` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_product_category` (`product_id`,`category_id`),
  KEY `product_id` (`product_id`),
  KEY `category_id` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_individual_product_color_mapping`
--

DROP TABLE IF EXISTS `erp_individual_product_color_mapping`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_individual_product_color_mapping` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `color_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_product_color` (`product_id`,`color_id`),
  KEY `product_id` (`product_id`),
  KEY `color_id` (`color_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_individual_product_colors`
--

DROP TABLE IF EXISTS `erp_individual_product_colors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_individual_product_colors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `color_code` varchar(7) DEFAULT NULL COMMENT 'Hex color code',
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `vendor_id` (`vendor_id`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_individual_product_images`
--

DROP TABLE IF EXISTS `erp_individual_product_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_individual_product_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `image_path` varchar(500) NOT NULL,
  `image_order` int(11) NOT NULL DEFAULT 0,
  `is_main` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  KEY `is_main` (`is_main`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_individual_product_size_color_prices`
--

DROP TABLE IF EXISTS `erp_individual_product_size_color_prices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_individual_product_size_color_prices` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `size_id` int(11) DEFAULT NULL,
  `color_id` int(11) DEFAULT NULL,
  `mrp` decimal(10,2) NOT NULL DEFAULT 0.00,
  `selling_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_product_size_color` (`product_id`,`size_id`,`color_id`),
  KEY `product_id` (`product_id`),
  KEY `size_id` (`size_id`),
  KEY `color_id` (`color_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_individual_products`
--

DROP TABLE IF EXISTS `erp_individual_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_individual_products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `display_name` varchar(255) DEFAULT NULL,
  `isbn` varchar(100) DEFAULT NULL,
  `barcode` varchar(100) DEFAULT NULL,
  `sku` varchar(100) DEFAULT NULL,
  `min_quantity` int(11) NOT NULL DEFAULT 1,
  `days_to_exchange` int(11) DEFAULT NULL,
  `product_origin` varchar(255) DEFAULT NULL,
  `product_description` text DEFAULT NULL,
  `packaging_length` decimal(10,2) DEFAULT NULL,
  `packaging_width` decimal(10,2) DEFAULT NULL,
  `packaging_height` decimal(10,2) DEFAULT NULL,
  `packaging_weight` decimal(10,2) DEFAULT NULL,
  `gst_percentage` decimal(5,2) NOT NULL DEFAULT 0.00,
  `hsn` varchar(50) DEFAULT NULL,
  `mrp` decimal(10,2) NOT NULL DEFAULT 0.00,
  `selling_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `cost_price` decimal(14,2) NOT NULL DEFAULT 0.00,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `variation_type` enum('none','size','color','size_color') NOT NULL DEFAULT 'none',
  `size_chart_id` int(11) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `vendor_id` (`vendor_id`),
  KEY `size_chart_id` (`size_chart_id`),
  KEY `status` (`status`),
  KEY `idx_is_deleted` (`is_deleted`),
  KEY `idx_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_master_courier`
--

DROP TABLE IF EXISTS `erp_master_courier`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_master_courier` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(10) unsigned NOT NULL,
  `courier_name` varchar(150) NOT NULL,
  `tracking_link` varchar(255) DEFAULT NULL,
  `status` tinyint(1) DEFAULT 1 COMMENT '1=active,0=inactive',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_master_size_chart_images`
--

DROP TABLE IF EXISTS `erp_master_size_chart_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_master_size_chart_images` (
  `id` int(11) unsigned NOT NULL,
  `master_size_chart_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_master_size_charts',
  `image_path` varchar(512) NOT NULL COMMENT 'Path relative to assets/uploads',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Images for master size charts';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_master_size_charts`
--

DROP TABLE IF EXISTS `erp_master_size_charts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_master_size_charts` (
  `id` int(11) unsigned NOT NULL,
  `vendor_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_clients table',
  `name` varchar(255) NOT NULL COMMENT 'Display name',
  `product_kind` enum('uniform','shoe') NOT NULL DEFAULT 'uniform' COMMENT 'uniform|shoe — shared table, filtered by catalog context',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `chart_data` longtext DEFAULT NULL COMMENT 'JSON structured size chart table data (columns, rows, cell values)',
  KEY `idx_product_kind` (`product_kind`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Master size chart image galleries';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_materials`
--

DROP TABLE IF EXISTS `erp_materials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_materials` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Product Materials';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_notebook_images`
--

DROP TABLE IF EXISTS `erp_notebook_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_notebook_images` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `notebook_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_notebooks table',
  `image_path` varchar(500) NOT NULL COMMENT 'Image path',
  `image_order` int(11) NOT NULL DEFAULT 0 COMMENT 'Image order for display',
  `is_main` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Is Main Image',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_notebook_id` (`notebook_id`),
  KEY `idx_image_order` (`image_order`),
  KEY `idx_is_main` (`is_main`),
  CONSTRAINT `fk_notebook_images_notebook` FOREIGN KEY (`notebook_id`) REFERENCES `erp_notebooks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Notebook Images';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_notebook_type_mapping`
--

DROP TABLE IF EXISTS `erp_notebook_type_mapping`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_notebook_type_mapping` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `notebook_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_notebooks table',
  `type_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_textbook_types table',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_notebook_type` (`notebook_id`,`type_id`),
  KEY `idx_notebook_id` (`notebook_id`),
  KEY `idx_type_id` (`type_id`),
  CONSTRAINT `fk_notebook_type_mapping_notebook` FOREIGN KEY (`notebook_id`) REFERENCES `erp_notebooks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_notebook_type_mapping_type` FOREIGN KEY (`type_id`) REFERENCES `erp_textbook_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Notebook Type Mapping';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_notebooks`
--

DROP TABLE IF EXISTS `erp_notebooks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_notebooks` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_clients table',
  `brand_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_textbook_publishers table (used as brand)',
  `product_name` varchar(255) NOT NULL COMMENT 'Product Name/Display Name',
  `isbn` varchar(100) DEFAULT NULL COMMENT 'ISBN/Bar Code No./SKU',
  `size` varchar(100) DEFAULT NULL COMMENT 'Size',
  `binding_type` enum('center_binding','perfect_binding','spiral_binding') DEFAULT NULL COMMENT 'Binding Type',
  `no_of_pages` int(11) DEFAULT NULL COMMENT 'No. Of Pages',
  `min_quantity` int(11) NOT NULL DEFAULT 1 COMMENT 'Min Quantity',
  `days_to_exchange` int(11) DEFAULT NULL COMMENT 'Days To Exchange',
  `pointers` text DEFAULT NULL COMMENT 'Pointers / Highlights (CKEditor)',
  `product_description` text NOT NULL COMMENT 'Product Description (CKEditor)',
  `packaging_length` decimal(10,2) DEFAULT NULL COMMENT 'Length (in cm)',
  `packaging_width` decimal(10,2) DEFAULT NULL COMMENT 'Width (in cm)',
  `packaging_height` decimal(10,2) DEFAULT NULL COMMENT 'Height (in cm)',
  `packaging_weight` decimal(10,2) DEFAULT NULL COMMENT 'Weight (in gm)',
  `gst_percentage` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'GST (%)',
  `hsn` varchar(50) DEFAULT NULL COMMENT 'HSN',
  `product_code` varchar(100) DEFAULT NULL COMMENT 'Product Code (For control of school set)',
  `sku` varchar(100) DEFAULT NULL COMMENT 'SKU /Product Code',
  `mrp` decimal(10,2) NOT NULL COMMENT 'MRP',
  `selling_price` decimal(10,2) NOT NULL COMMENT 'Selling Price',
  `cost_price` decimal(14,2) NOT NULL DEFAULT 0.00,
  `meta_title` varchar(255) DEFAULT NULL COMMENT 'Meta Title',
  `meta_keywords` text DEFAULT NULL COMMENT 'Meta Keywords',
  `meta_description` text DEFAULT NULL COMMENT 'Meta Description',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `is_individual` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Is Individual Product',
  `is_set` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Is Set Product',
  `show_on_website` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=Visible on website, 0=System/POS only',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_brand_id` (`brand_id`),
  KEY `idx_status` (`status`),
  KEY `idx_is_individual` (`is_individual`),
  KEY `idx_is_set` (`is_set`),
  KEY `idx_is_deleted` (`is_deleted`),
  KEY `idx_deleted_at` (`deleted_at`),
  CONSTRAINT `fk_notebooks_brand` FOREIGN KEY (`brand_id`) REFERENCES `erp_textbook_publishers` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Notebooks';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_notification_events`
--

DROP TABLE IF EXISTS `erp_notification_events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_notification_events` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `event_key` varchar(100) NOT NULL,
  `title` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_event_key` (`event_key`),
  KEY `idx_is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Notification event types (tenant)';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_notification_master_templates`
--

DROP TABLE IF EXISTS `erp_notification_master_templates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_notification_master_templates` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `event_id` int(11) unsigned NOT NULL,
  `channel` varchar(20) NOT NULL COMMENT 'email|whatsapp|sms',
  `name` varchar(255) NOT NULL COMMENT 'Human label for selecting template',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `email_subject` varchar(255) DEFAULT NULL,
  `email_html` mediumtext DEFAULT NULL,
  `template_name` varchar(255) DEFAULT NULL,
  `language` varchar(20) DEFAULT NULL,
  `param_map_json` text DEFAULT NULL COMMENT 'JSON',
  `message_template` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_event_channel` (`event_id`,`channel`),
  KEY `idx_is_active` (`is_active`),
  CONSTRAINT `fk_master_templates_event` FOREIGN KEY (`event_id`) REFERENCES `erp_notification_events` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Master templates per event and channel';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_order_items`
--

DROP TABLE IF EXISTS `erp_order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_order_items` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_orders table',
  `product_type` enum('textbook','notebook','stationery','bookset','package') NOT NULL COMMENT 'Type of product',
  `product_id` int(11) unsigned DEFAULT NULL COMMENT 'ID of the product (varies by product_type)',
  `bookset_id` int(11) unsigned DEFAULT NULL COMMENT 'If product_type is bookset or package',
  `package_id` int(11) unsigned DEFAULT NULL COMMENT 'If product_type is package',
  `product_name` varchar(255) NOT NULL COMMENT 'Product name at time of order',
  `display_name` varchar(255) DEFAULT NULL COMMENT 'Display name if different',
  `sku` varchar(100) DEFAULT NULL COMMENT 'Product SKU/ISBN',
  `quantity` int(11) unsigned NOT NULL DEFAULT 1 COMMENT 'Quantity ordered',
  `unit_price` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Unit price at time of order',
  `discounted_price` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Discounted price per unit',
  `tax_percentage` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'Tax/GST percentage',
  `tax_amount` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Tax amount for this item',
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Discount amount for this item',
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Subtotal before tax',
  `total` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Total amount for this item',
  `weight` decimal(10,2) DEFAULT NULL COMMENT 'Product weight',
  `notes` text DEFAULT NULL COMMENT 'Item-specific notes',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_order_id` (`order_id`),
  KEY `idx_product_type_id` (`product_type`,`product_id`),
  KEY `idx_bookset_id` (`bookset_id`),
  KEY `idx_package_id` (`package_id`),
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `erp_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Order items table';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_order_status_history`
--

DROP TABLE IF EXISTS `erp_order_status_history`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_order_status_history` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_orders table',
  `status_type` enum('payment_status','order_status') NOT NULL COMMENT 'Type of status change',
  `old_status` varchar(50) DEFAULT NULL COMMENT 'Previous status',
  `new_status` varchar(50) NOT NULL COMMENT 'New status',
  `changed_by` int(11) unsigned DEFAULT NULL COMMENT 'User/vendor who made the change',
  `notes` text DEFAULT NULL COMMENT 'Notes about the status change',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_order_id` (`order_id`),
  KEY `idx_status_type` (`status_type`),
  CONSTRAINT `fk_order_status_history_order` FOREIGN KEY (`order_id`) REFERENCES `erp_orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Order status change history';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_orders`
--

DROP TABLE IF EXISTS `erp_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_orders` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_vendors table',
  `school_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_schools table',
  `customer_name` varchar(255) DEFAULT NULL COMMENT 'Customer name',
  `customer_email` varchar(255) DEFAULT NULL COMMENT 'Customer email',
  `customer_address` text DEFAULT NULL COMMENT 'Customer address',
  `order_number` varchar(50) NOT NULL COMMENT 'Unique order number/invoice number',
  `order_date` datetime NOT NULL COMMENT 'Date when order was placed',
  `delivery_date` datetime DEFAULT NULL COMMENT 'Expected or actual delivery date',
  `payment_status` enum('pending','failed','success') NOT NULL DEFAULT 'pending' COMMENT 'Payment status: pending (yellow), failed (red), success (green)',
  `order_status` enum('pending','processing','delivered','cancelled') NOT NULL DEFAULT 'pending' COMMENT 'Order status',
  `payment_method` varchar(50) DEFAULT NULL COMMENT 'Payment method (cash, card, online, etc.)',
  `payment_date` datetime DEFAULT NULL COMMENT 'Date when payment was made',
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Subtotal amount before tax',
  `tax_amount` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Tax/GST amount',
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Discount amount',
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Total order amount',
  `delivery_address` text DEFAULT NULL COMMENT 'Delivery address',
  `delivery_city` varchar(100) DEFAULT NULL,
  `delivery_state` varchar(100) DEFAULT NULL,
  `delivery_pincode` varchar(20) DEFAULT NULL,
  `delivery_phone` varchar(20) DEFAULT NULL,
  `notes` text DEFAULT NULL COMMENT 'Order notes/comments',
  `cancelled_at` datetime DEFAULT NULL COMMENT 'Date when order was cancelled',
  `cancellation_reason` text DEFAULT NULL COMMENT 'Reason for cancellation',
  `delivered_at` datetime DEFAULT NULL COMMENT 'Date when order was delivered',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_order_number` (`order_number`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_order_date` (`order_date`),
  KEY `idx_payment_status` (`payment_status`),
  KEY `idx_order_status` (`order_status`),
  KEY `idx_payment_order_status` (`payment_status`,`order_status`),
  KEY `idx_customer_email` (`customer_email`),
  KEY `idx_customer_name` (`customer_name`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Main orders table';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_pos_activity_log`
--

DROP TABLE IF EXISTS `erp_pos_activity_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_pos_activity_log` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(10) unsigned NOT NULL,
  `entity_type` varchar(40) NOT NULL,
  `entity_id` int(10) unsigned DEFAULT NULL,
  `entity_label` varchar(255) DEFAULT NULL,
  `action` varchar(40) NOT NULL,
  `action_label` varchar(255) DEFAULT NULL,
  `sale_mode` varchar(40) DEFAULT NULL,
  `actor_id` int(10) unsigned DEFAULT NULL,
  `actor_name` varchar(150) DEFAULT NULL,
  `meta_json` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_entity` (`entity_type`,`entity_id`),
  KEY `idx_sale_mode` (`sale_mode`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_pos_agent_school_access`
--

DROP TABLE IF EXISTS `erp_pos_agent_school_access`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_pos_agent_school_access` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `agent_user_id` int(10) unsigned NOT NULL,
  `vendor_id` int(10) unsigned NOT NULL,
  `school_id` int(10) unsigned NOT NULL,
  `upi_qr_id` bigint(20) unsigned DEFAULT NULL,
  `can_uniform` tinyint(1) NOT NULL DEFAULT 1,
  `can_bookset` tinyint(1) NOT NULL DEFAULT 1,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(10) unsigned DEFAULT NULL,
  `updated_by` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_agent_vendor_school` (`agent_user_id`,`vendor_id`,`school_id`),
  KEY `idx_vendor_school` (`vendor_id`,`school_id`),
  KEY `idx_agent_status` (`agent_user_id`,`status`)
) ENGINE=InnoDB AUTO_INCREMENT=83 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_product_images`
--

DROP TABLE IF EXISTS `erp_product_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_product_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL COMMENT 'Reference to erp_products.id',
  `image_path` varchar(500) NOT NULL,
  `image_order` int(11) NOT NULL DEFAULT 0,
  `is_main` tinyint(1) NOT NULL DEFAULT 0,
  `legacy_table` varchar(50) DEFAULT NULL COMMENT 'Original source table (erp_textbook_images, erp_notebook_images, etc)',
  `legacy_id` int(11) DEFAULT NULL COMMENT 'Original ID from source table',
  `vendor_id` int(11) NOT NULL COMMENT 'For filtering by vendor',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  KEY `vendor_id` (`vendor_id`),
  KEY `legacy_reference` (`legacy_table`,`legacy_id`),
  KEY `is_main` (`is_main`),
  KEY `image_order_index` (`image_order`),
  KEY `created_at_index` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=778 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Unified product images reference table';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_product_size_prices`
--

DROP TABLE IF EXISTS `erp_product_size_prices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_product_size_prices` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL COMMENT 'FK erp_products.id',
  `size_id` int(11) unsigned NOT NULL COMMENT 'FK erp_sizes.id',
  `mrp` decimal(10,2) DEFAULT NULL,
  `selling_price` decimal(10,2) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_product_size` (`product_id`,`size_id`),
  KEY `idx_product_id` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Per-size pricing for erp_products (cloths)';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_product_variation_types`
--

DROP TABLE IF EXISTS `erp_product_variation_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_product_variation_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `variation_type_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_product_variation_type` (`product_id`,`variation_type_id`),
  KEY `product_id` (`product_id`),
  KEY `variation_type_id` (`variation_type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_products`
--

DROP TABLE IF EXISTS `erp_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `type` enum('textbook','notebook','stationery','uniform','individual','other') NOT NULL DEFAULT 'other',
  `slug` varchar(500) DEFAULT NULL,
  `product_name` varchar(500) NOT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` varchar(150) DEFAULT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `board_id` varchar(200) DEFAULT NULL,
  `grade_age_type` varchar(20) DEFAULT NULL COMMENT 'grade|age',
  `grade_id` int(11) DEFAULT NULL,
  `subject_id` int(11) DEFAULT NULL,
  `color_id` int(11) DEFAULT NULL,
  `discount` int(2) NOT NULL DEFAULT 0,
  `discount_amount` decimal(16,2) NOT NULL DEFAULT 0.00,
  `selling_price` double(16,2) DEFAULT 0.00,
  `product_mrp` double(16,2) DEFAULT 0.00,
  `cost_price` decimal(14,2) NOT NULL DEFAULT 0.00,
  `gst` double(16,2) DEFAULT NULL,
  `gst_type` varchar(50) DEFAULT NULL,
  `isbn` varchar(100) DEFAULT NULL,
  `hsn` int(11) DEFAULT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `barcode` varchar(100) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `length` varchar(250) DEFAULT NULL,
  `width` varchar(250) DEFAULT NULL,
  `height` varchar(250) DEFAULT NULL,
  `weight` varchar(250) DEFAULT NULL,
  `meta_title` varchar(250) DEFAULT NULL,
  `meta_keyword` varchar(500) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `product_origin` int(11) DEFAULT NULL,
  `gender` varchar(100) DEFAULT NULL,
  `size_chart_id` int(11) DEFAULT NULL,
  `no_of_pages` int(11) DEFAULT NULL,
  `binding_type` varchar(100) DEFAULT NULL,
  `size` varchar(100) DEFAULT NULL,
  `material_id` int(11) DEFAULT NULL,
  `min_quantity` int(11) NOT NULL DEFAULT 0,
  `is_set` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Is Set Product',
  `is_individual` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Is Individual Product',
  `show_on_website` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=Visible on website, 0=System/POS only',
  `legacy_table` varchar(50) DEFAULT NULL,
  `legacy_id` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `product_code` varchar(100) DEFAULT NULL COMMENT 'Product Code (For control of school set)',
  `pointers` text DEFAULT NULL COMMENT 'Pointers / Highlights (CKEditor)',
  `cloth_type_id` int(11) unsigned DEFAULT NULL,
  `cloth_tag` varchar(100) DEFAULT NULL,
  `color` varchar(100) DEFAULT NULL,
  `master_size_chart_id` int(11) unsigned DEFAULT NULL,
  `days_to_exchange` int(11) DEFAULT NULL,
  `manufacturer_details` text DEFAULT NULL,
  `packer_details` text DEFAULT NULL,
  `customer_details` text DEFAULT NULL,
  `purchase_vendor_id` int(11) unsigned DEFAULT NULL COMMENT 'Optional purchase vendor (erp_purchase_vendors.id)',
  PRIMARY KEY (`id`),
  KEY `idx_purchase_vendor_id` (`purchase_vendor_id`),
  KEY `vendor_type_status` (`vendor_id`,`type`,`status`),
  KEY `slug_idx` (`slug`),
  KEY `sku_idx` (`sku`),
  KEY `isbn_idx` (`isbn`),
  KEY `legacy_idx` (`legacy_table`,`legacy_id`),
  KEY `idx_is_set` (`is_set`),
  KEY `idx_is_individual` (`is_individual`),
  KEY `idx_legacy` (`legacy_table`,`legacy_id`),
  KEY `idx_deleted_at` (`deleted_at`)
) ENGINE=InnoDB AUTO_INCREMENT=568 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Unified product mapping tables (keyed by erp_products.id)
--

CREATE TABLE IF NOT EXISTS `erp_product_grade_mapping` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(11) unsigned NOT NULL,
  `grade_id` int(11) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_product_ref` (`product_id`,`grade_id`),
  KEY `idx_product_id` (`product_id`),
  KEY `idx_ref_id` (`grade_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `erp_product_age_mapping` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(11) unsigned NOT NULL,
  `age_id` int(11) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_product_ref` (`product_id`,`age_id`),
  KEY `idx_product_id` (`product_id`),
  KEY `idx_ref_id` (`age_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `erp_product_subject_mapping` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(11) unsigned NOT NULL,
  `subject_id` int(11) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_product_ref` (`product_id`,`subject_id`),
  KEY `idx_product_id` (`product_id`),
  KEY `idx_ref_id` (`subject_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `erp_product_type_mapping` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(11) unsigned NOT NULL,
  `type_id` int(11) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_product_ref` (`product_id`,`type_id`),
  KEY `idx_product_id` (`product_id`),
  KEY `idx_ref_id` (`type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `erp_product_category_mapping` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(11) unsigned NOT NULL,
  `category_id` int(11) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_product_ref` (`product_id`,`category_id`),
  KEY `idx_product_id` (`product_id`),
  KEY `idx_ref_id` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `erp_product_brand_mapping` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(11) unsigned NOT NULL,
  `brand_id` int(11) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_product_ref` (`product_id`,`brand_id`),
  KEY `idx_product_id` (`product_id`),
  KEY `idx_ref_id` (`brand_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `erp_product_colour_mapping` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(11) unsigned NOT NULL,
  `colour_id` int(11) unsigned NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_product_ref` (`product_id`,`colour_id`),
  KEY `idx_product_id` (`product_id`),
  KEY `idx_ref_id` (`colour_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Table structure for table `erp_purchase_activity_log`
--

DROP TABLE IF EXISTS `erp_purchase_activity_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_purchase_activity_log` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(10) unsigned NOT NULL,
  `entity_type` varchar(40) NOT NULL,
  `entity_id` int(10) unsigned DEFAULT NULL,
  `entity_label` varchar(255) DEFAULT NULL,
  `action` varchar(40) NOT NULL,
  `action_label` varchar(255) DEFAULT NULL,
  `actor_id` int(10) unsigned DEFAULT NULL,
  `actor_name` varchar(150) DEFAULT NULL,
  `meta_json` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_entity` (`entity_type`,`entity_id`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_purchase_companies`
--

DROP TABLE IF EXISTS `erp_purchase_companies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_purchase_companies` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(10) unsigned NOT NULL,
  `company_name` varchar(200) NOT NULL,
  `contact_person_name` varchar(150) DEFAULT NULL,
  `contact_person_number` varchar(30) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `gst_name` varchar(200) DEFAULT NULL,
  `gst_no` varchar(50) DEFAULT NULL,
  `fssai_no` varchar(50) DEFAULT NULL,
  `address_1` text DEFAULT NULL,
  `address_2` text DEFAULT NULL,
  `address_3` text DEFAULT NULL,
  `state_id` int(10) unsigned DEFAULT NULL,
  `city_id` int(10) unsigned DEFAULT NULL,
  `pincode` varchar(20) DEFAULT NULL,
  `state_code` varchar(20) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_purchase_order_items`
--

DROP TABLE IF EXISTS `erp_purchase_order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_purchase_order_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `po_id` int(10) unsigned NOT NULL,
  `line_no` int(10) unsigned NOT NULL DEFAULT 1,
  `product_id` int(10) unsigned DEFAULT NULL,
  `product_type` varchar(50) DEFAULT NULL,
  `product_name` varchar(500) NOT NULL,
  `hsn` varchar(50) DEFAULT NULL,
  `school_id` int(10) unsigned DEFAULT NULL,
  `school_name` varchar(255) DEFAULT NULL,
  `warehouse_id` int(10) unsigned DEFAULT NULL,
  `gst_percent` decimal(8,2) NOT NULL DEFAULT 0.00,
  `qty` decimal(14,3) NOT NULL DEFAULT 1.000,
  `rate` decimal(14,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `basic_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `taxable_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `gst_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `line_total` decimal(14,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `item_type` varchar(40) NOT NULL DEFAULT '',
  `item_ref_id` int(10) unsigned NOT NULL DEFAULT 0,
  `item_name` varchar(255) DEFAULT NULL,
  `unit_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `gst_pct` decimal(8,2) DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `idx_po_id` (`po_id`),
  KEY `idx_product_id` (`product_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_warehouse_id` (`warehouse_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_purchase_orders`
--

DROP TABLE IF EXISTS `erp_purchase_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_purchase_orders` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(10) unsigned NOT NULL,
  `po_no` varchar(50) NOT NULL,
  `fy_label` varchar(10) NOT NULL,
  `po_seq` int(10) unsigned NOT NULL DEFAULT 1,
  `company_id` int(10) unsigned NOT NULL,
  `warehouse_id` int(10) unsigned NOT NULL,
  `purchase_vendor_id` int(10) unsigned NOT NULL,
  `po_date` date NOT NULL,
  `expected_date` date DEFAULT NULL,
  `without_gst` tinyint(1) NOT NULL DEFAULT 0,
  `direct_purchase` tinyint(1) NOT NULL DEFAULT 0,
  `notes` text DEFAULT NULL,
  `discount_percent` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `transport_percent` decimal(10,2) NOT NULL DEFAULT 0.00,
  `transport_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `other_charges_desc` varchar(255) DEFAULT NULL,
  `other_charges_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `round_off` decimal(14,2) NOT NULL DEFAULT 0.00,
  `apply_round_off` tinyint(1) NOT NULL DEFAULT 0,
  `basic_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `taxable_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `cgst_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `sgst_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `igst_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `grand_total` decimal(14,2) NOT NULL DEFAULT 0.00,
  `status` varchar(30) NOT NULL DEFAULT 'draft',
  `deleted_at` datetime DEFAULT NULL,
  `merged_into_po_id` int(10) unsigned DEFAULT NULL,
  `merge_note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `invoice_pdf_path` varchar(500) DEFAULT NULL,
  `po_number` varchar(80) NOT NULL DEFAULT '',
  `remarks` text DEFAULT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_po_no_vendor` (`vendor_id`,`po_no`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_company_id` (`company_id`),
  KEY `idx_warehouse_id` (`warehouse_id`),
  KEY `idx_purchase_vendor_id` (`purchase_vendor_id`),
  KEY `idx_fy_label` (`fy_label`),
  KEY `idx_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_purchase_receipt_items`
--

DROP TABLE IF EXISTS `erp_purchase_receipt_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_purchase_receipt_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `receipt_id` int(10) unsigned NOT NULL,
  `po_item_id` int(10) unsigned NOT NULL,
  `product_id` int(10) unsigned DEFAULT NULL,
  `product_type` varchar(50) DEFAULT NULL,
  `product_name` varchar(500) NOT NULL,
  `ordered_qty` decimal(14,3) NOT NULL DEFAULT 0.000,
  `receive_qty` decimal(14,3) NOT NULL DEFAULT 0.000,
  `rate` decimal(14,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `item_type` varchar(40) NOT NULL DEFAULT '',
  `item_ref_id` int(10) unsigned NOT NULL DEFAULT 0,
  `item_name` varchar(255) DEFAULT NULL,
  `qty_received` decimal(12,2) NOT NULL DEFAULT 0.00,
  `unit_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `gst_pct` decimal(8,2) DEFAULT 0.00,
  PRIMARY KEY (`id`),
  KEY `idx_receipt_id` (`receipt_id`),
  KEY `idx_po_item_id` (`po_item_id`),
  KEY `idx_product_id` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_purchase_receipts`
--

DROP TABLE IF EXISTS `erp_purchase_receipts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_purchase_receipts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(10) unsigned NOT NULL,
  `po_id` int(10) unsigned NOT NULL,
  `pr_no` varchar(50) NOT NULL,
  `fy_label` varchar(10) NOT NULL,
  `pr_seq` int(10) unsigned NOT NULL DEFAULT 1,
  `company_id` int(10) unsigned NOT NULL,
  `warehouse_id` int(10) unsigned NOT NULL,
  `purchase_vendor_id` int(10) unsigned NOT NULL,
  `invoice_no` varchar(100) DEFAULT NULL,
  `received_date` date NOT NULL,
  `transport_percent` decimal(10,2) NOT NULL DEFAULT 0.00,
  `transport_amount` decimal(14,2) NOT NULL DEFAULT 0.00,
  `items_total` decimal(14,2) NOT NULL DEFAULT 0.00,
  `grand_total` decimal(14,2) NOT NULL DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'posted',
  `deleted_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `invoice_pdf_path` varchar(500) DEFAULT NULL,
  `receipt_number` varchar(80) NOT NULL DEFAULT '',
  `invoice_date` date DEFAULT NULL,
  `receipt_date` date DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_pr_no_vendor` (`vendor_id`,`pr_no`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_po_id` (`po_id`),
  KEY `idx_fy_label` (`fy_label`),
  KEY `idx_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_purchase_settings`
--

DROP TABLE IF EXISTS `erp_purchase_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_purchase_settings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(10) unsigned NOT NULL,
  `stock_deduct_mode` varchar(20) NOT NULL DEFAULT 'automatic',
  `auto_deduct_strategy` varchar(40) NOT NULL DEFAULT 'highest_stock',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `stock_maintain` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_vendor_settings` (`vendor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_purchase_vendors`
--

DROP TABLE IF EXISTS `erp_purchase_vendors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_purchase_vendors` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(10) unsigned NOT NULL,
  `vendor_name` varchar(200) NOT NULL,
  `contact_person_name` varchar(150) DEFAULT NULL,
  `contact_person_number` varchar(30) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `gst_name` varchar(200) DEFAULT NULL,
  `gst_no` varchar(50) DEFAULT NULL,
  `fssai_no` varchar(50) DEFAULT NULL,
  `address_1` text DEFAULT NULL,
  `address_2` text DEFAULT NULL,
  `state_id` int(10) unsigned DEFAULT NULL,
  `city_id` int(10) unsigned DEFAULT NULL,
  `pincode` varchar(20) DEFAULT NULL,
  `state_code` varchar(20) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `bank_name` varchar(150) DEFAULT NULL,
  `bank_ifsc` varchar(30) DEFAULT NULL,
  `bank_account_no` varchar(50) DEFAULT NULL,
  `bank_branch` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_purchase_warehouse_companies`
--

DROP TABLE IF EXISTS `erp_purchase_warehouse_companies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_purchase_warehouse_companies` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `warehouse_id` int(10) unsigned NOT NULL,
  `company_id` int(10) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_warehouse_company` (`warehouse_id`,`company_id`),
  KEY `idx_company_id` (`company_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_purchase_warehouses`
--

DROP TABLE IF EXISTS `erp_purchase_warehouses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_purchase_warehouses` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(10) unsigned NOT NULL,
  `warehouse_name` varchar(200) NOT NULL,
  `is_stall` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1=stall (school/staff UI); still a normal warehouse for stock',
  `school_id` int(11) unsigned DEFAULT NULL COMMENT 'Optional school when is_stall=1',
  `address_1` text DEFAULT NULL,
  `address_2` text DEFAULT NULL,
  `address_3` text DEFAULT NULL,
  `state_id` int(10) unsigned DEFAULT NULL,
  `city_id` int(10) unsigned DEFAULT NULL,
  `pincode` varchar(20) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_status` (`status`),
  KEY `idx_is_stall` (`is_stall`),
  KEY `idx_school_id` (`school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Default warehouse seed (per-tenant vendor_id filled at provision / first stock page load).
-- Runtime: Purchase_in_model::ensure_default_main_warehouse() + Tenant_model seedDefaultMainWarehouse().
-- Creates only ONE warehouse when none exist (prefer id=1), moves leftover admin stock onto it.
-- Name "Main Warehouse" is editable under Purchase In → Warehouses.
--
-- INSERT INTO `erp_purchase_warehouses` (`id`,`vendor_id`,`warehouse_name`,`is_stall`,`status`)
-- VALUES (1, @vendor_id, 'Main Warehouse', 0, 1);
-- INSERT INTO `inventory_locations` (`location_type`,`location_ref_id`,`name`,`is_active`)
-- VALUES ('warehouse', 1, 'Main Warehouse', 1);
--

--
-- Table structure for table `erp_school_boards`
--

DROP TABLE IF EXISTS `erp_school_boards`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_school_boards` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) unsigned NOT NULL COMMENT 'Vendor who created this board',
  `board_name` varchar(100) NOT NULL COMMENT 'Board Name (e.g., CBSE, ICSE, etc.)',
  `description` text DEFAULT NULL COMMENT 'Board Description',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_status` (`status`),
  KEY `idx_board_name` (`board_name`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='School boards managed by vendors';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_school_boards_mapping`
--

DROP TABLE IF EXISTS `erp_school_boards_mapping`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_school_boards_mapping` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `school_id` int(11) NOT NULL COMMENT 'School ID',
  `board_id` int(11) NOT NULL COMMENT 'Board ID from erp_school_boards',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_school_board` (`school_id`,`board_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_board_id` (`board_id`),
  CONSTRAINT `fk_school_boards_mapping_board` FOREIGN KEY (`board_id`) REFERENCES `erp_school_boards` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_school_boards_mapping_school` FOREIGN KEY (`school_id`) REFERENCES `erp_schools` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=157 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Mapping table for schools and boards (many-to-many)';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_school_branches`
--

DROP TABLE IF EXISTS `erp_school_branches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_school_branches` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `school_id` int(11) NOT NULL COMMENT 'School ID from erp_schools table',
  `vendor_id` int(11) unsigned NOT NULL COMMENT 'Vendor who created this branch',
  `branch_name` varchar(255) NOT NULL COMMENT 'Branch Name',
  `slug` varchar(255) DEFAULT NULL,
  `address` text NOT NULL COMMENT 'Branch Address',
  `country_id` int(11) NOT NULL DEFAULT 101 COMMENT 'Country ID (default: 101 = India)',
  `state_id` mediumint(9) NOT NULL COMMENT 'State ID from states table',
  `city_id` mediumint(9) NOT NULL COMMENT 'City ID from cities table',
  `pincode` varchar(10) NOT NULL COMMENT 'Pincode',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `is_payment_required` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Payment mode: 0=pay later only, 1=pay online only, 2=both',
  `deliver_at_school` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Deliver at School (1=Yes/Address Required, 0=No/Address Not Required)',
  `deliver_at_home` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Allow home delivery (1=Yes)',
  `deliver_at_store` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Allow store pickup (1=Yes)',
  `deliver_at_stall` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Collect from stall exclusive (1=Yes; clears school/home/store)',
  `stall_note` text DEFAULT NULL COMMENT 'Note shown at storefront checkout when Collect from stall is enabled',
  `default_stall_id` int(10) unsigned DEFAULT NULL COMMENT 'Selected stall warehouse for website stall orders',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_state_id` (`state_id`),
  KEY `idx_city_id` (`city_id`),
  KEY `idx_status` (`status`),
  KEY `fk_school_branches_country` (`country_id`),
  CONSTRAINT `fk_school_branches_city` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`),
  CONSTRAINT `fk_school_branches_country` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`),
  CONSTRAINT `fk_school_branches_school` FOREIGN KEY (`school_id`) REFERENCES `erp_schools` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_school_branches_state` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='School branches managed by vendors';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_school_images`
--

DROP TABLE IF EXISTS `erp_school_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_school_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `school_id` int(11) NOT NULL COMMENT 'School ID',
  `image_path` varchar(255) NOT NULL COMMENT 'Image file path',
  `image_name` varchar(255) DEFAULT NULL COMMENT 'Original image name',
  `display_order` int(11) DEFAULT 0 COMMENT 'Display order for sorting',
  `is_primary` tinyint(1) DEFAULT 0 COMMENT 'Is primary image (1=yes, 0=no)',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_display_order` (`display_order`),
  CONSTRAINT `fk_school_images_school` FOREIGN KEY (`school_id`) REFERENCES `erp_schools` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=66 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='School images';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_school_upi_qr`
--

DROP TABLE IF EXISTS `erp_school_upi_qr`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_school_upi_qr` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(10) unsigned NOT NULL,
  `school_id` int(10) unsigned NOT NULL,
  `qr_image_path` varchar(255) NOT NULL,
  `qr_image_original_name` varchar(255) DEFAULT NULL,
  `upi_id` varchar(120) DEFAULT NULL,
  `payment_note` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `active_school_key` varchar(64) DEFAULT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  `updated_by` int(10) unsigned DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_active_school_key` (`active_school_key`),
  KEY `idx_school_active` (`vendor_id`,`school_id`,`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_schools`
--

DROP TABLE IF EXISTS `erp_schools`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_schools` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) unsigned NOT NULL COMMENT 'Vendor who created this school',
  `school_name` varchar(255) NOT NULL COMMENT 'School Name',
  `slug` varchar(255) NOT NULL,
  `school_board` varchar(100) NOT NULL COMMENT 'School Board (CBSE, ICSE, State Board, etc.)',
  `total_strength` int(11) DEFAULT NULL COMMENT 'Total School Strength',
  `school_description` text DEFAULT NULL COMMENT 'School Description',
  `affiliation_no` varchar(100) DEFAULT NULL COMMENT 'Affiliation Number',
  `address` text NOT NULL COMMENT 'Address',
  `country_id` int(11) NOT NULL DEFAULT 101 COMMENT 'Country ID (default: 101 = India)',
  `state_id` mediumint(9) NOT NULL COMMENT 'State ID from states table',
  `city_id` mediumint(9) NOT NULL COMMENT 'City ID from cities table',
  `pincode` varchar(10) NOT NULL COMMENT 'Pincode',
  `admin_name` varchar(255) NOT NULL COMMENT 'Admin Name',
  `admin_phone` varchar(20) NOT NULL COMMENT 'Admin Phone',
  `admin_email` varchar(255) NOT NULL COMMENT 'Admin Email',
  `admin_password` varchar(255) NOT NULL COMMENT 'Admin Password (SHA1 hash)',
  `status` enum('active','inactive','suspended') NOT NULL DEFAULT 'active',
  `is_private_bookset` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Private Bookset: hide from public listings (1=yes, 0=no)',
  `private_bookset_token` varchar(64) DEFAULT NULL COMMENT 'Secret token for private unique school-bookset URL',
  `short_code` varchar(12) DEFAULT NULL,
  `is_branch` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Is this school a branch? (1=yes, 0=no)',
  `parent_school_id` int(11) DEFAULT NULL COMMENT 'Parent school ID if this is a branch',
  `is_block_payment` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Payment Block Status (0=Active, 1=Blocked)',
  `is_national_block` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'National Delivery Block Status (0=Active, 1=Blocked)',
  `is_payment_required` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Payment mode: 0=pay later only, 1=pay online only, 2=both',
  `deliver_at_school` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Deliver at School (1=Yes/Address Required, 0=No/Address Not Required)',
  `deliver_at_home` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'Allow home delivery (1=Yes)',
  `deliver_at_store` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Allow store pickup (1=Yes)',
  `deliver_at_stall` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Collect from stall exclusive (1=Yes; clears school/home/store)',
  `stall_note` text DEFAULT NULL COMMENT 'Note shown at storefront checkout when Collect from stall is enabled',
  `default_stall_id` int(10) unsigned DEFAULT NULL COMMENT 'Selected stall warehouse for website stall orders',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_erp_schools_short_code` (`short_code`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_country_id` (`country_id`),
  KEY `idx_state_id` (`state_id`),
  KEY `idx_city_id` (`city_id`),
  KEY `idx_status` (`status`),
  KEY `idx_parent_school_id` (`parent_school_id`),
  KEY `idx_is_branch` (`is_branch`),
  CONSTRAINT `fk_schools_city` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`),
  CONSTRAINT `fk_schools_country` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`),
  CONSTRAINT `fk_schools_state` FOREIGN KEY (`state_id`) REFERENCES `states` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=233 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Schools managed by vendors';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_shipping_providers`
--

DROP TABLE IF EXISTS `erp_shipping_providers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_shipping_providers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `client_id` int(11) NOT NULL,
  `provider` varchar(50) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` text DEFAULT NULL,
  `company_id` varchar(255) DEFAULT NULL COMMENT 'bigship_access_key velocity_accno',
  `channel_id` varchar(100) DEFAULT NULL COMMENT 'velocity_secret_code',
  `token` text DEFAULT NULL,
  `token_expiry` datetime DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `last_updated` datetime DEFAULT NULL,
  `pickup_city` varchar(100) DEFAULT NULL,
  `pickup_state` varchar(100) DEFAULT NULL,
  `pickup_address` text DEFAULT NULL,
  `pickup_landmark` varchar(500) DEFAULT NULL,
  `pickup_pincode` varchar(10) DEFAULT NULL,
  `pickup_phoneno` varchar(20) DEFAULT NULL,
  `pickup_alt_phoneno` varchar(20) DEFAULT NULL,
  `pickup_name` varchar(150) DEFAULT NULL,
  `pickup_emailid` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_provider` (`client_id`,`provider`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_size_charts`
--

DROP TABLE IF EXISTS `erp_size_charts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_size_charts` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_clients table',
  `name` varchar(255) NOT NULL COMMENT 'Size Chart Name',
  `description` text DEFAULT NULL,
  `product_kind` enum('uniform','shoe') NOT NULL DEFAULT 'uniform' COMMENT 'uniform|shoe — shared table, filtered by catalog context',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_status` (`status`),
  KEY `idx_product_kind` (`product_kind`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Size Charts for Uniforms';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_sizes`
--

DROP TABLE IF EXISTS `erp_sizes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_sizes` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `size_chart_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_size_charts table',
  `name` varchar(100) NOT NULL COMMENT 'Size Name (e.g., S, M, L, XL, 28, 30, etc.)',
  `display_order` int(11) NOT NULL DEFAULT 0 COMMENT 'Order for display',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_size_chart_id` (`size_chart_id`),
  KEY `idx_status` (`status`),
  KEY `idx_display_order` (`display_order`),
  CONSTRAINT `fk_sizes_size_chart` FOREIGN KEY (`size_chart_id`) REFERENCES `erp_size_charts` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Sizes within Size Charts';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_stationery`
--

DROP TABLE IF EXISTS `erp_stationery`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_stationery` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_clients table',
  `category_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_stationery_categories table',
  `brand_id` int(11) unsigned DEFAULT NULL COMMENT 'Foreign key to erp_stationery_brands table',
  `colour_id` int(11) unsigned DEFAULT NULL COMMENT 'Foreign key to erp_stationery_colours table',
  `product_name` varchar(255) NOT NULL COMMENT 'Product Name/Display Name',
  `isbn` varchar(100) DEFAULT NULL COMMENT 'ISBN/Bar Code No./SKU',
  `sku` varchar(100) DEFAULT NULL COMMENT 'SKU /Product Code',
  `product_code` varchar(100) DEFAULT NULL COMMENT 'Product Code (For control of school set)',
  `min_quantity` int(11) NOT NULL DEFAULT 1 COMMENT 'Min Quantity',
  `days_to_exchange` int(11) DEFAULT NULL COMMENT 'Days To Exchange',
  `pointers` text DEFAULT NULL COMMENT 'Pointers / Highlights (CKEditor)',
  `product_description` text NOT NULL COMMENT 'Product Description (CKEditor)',
  `packaging_length` decimal(10,2) DEFAULT NULL COMMENT 'Length (in cm)',
  `packaging_width` decimal(10,2) DEFAULT NULL COMMENT 'Width (in cm)',
  `packaging_height` decimal(10,2) DEFAULT NULL COMMENT 'Height (in cm)',
  `packaging_weight` decimal(10,2) DEFAULT NULL COMMENT 'Weight (in gm)',
  `gst_percentage` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'GST (%)',
  `gst_type` enum('igst','cgst_sgst') DEFAULT NULL COMMENT 'Select GST',
  `hsn` varchar(50) DEFAULT NULL COMMENT 'HSN',
  `mrp` decimal(10,2) NOT NULL COMMENT 'MRP',
  `selling_price` decimal(10,2) NOT NULL COMMENT 'Selling Price',
  `cost_price` decimal(14,2) NOT NULL DEFAULT 0.00,
  `meta_title` varchar(255) DEFAULT NULL COMMENT 'Meta Title',
  `meta_keywords` text DEFAULT NULL COMMENT 'Meta Keywords',
  `meta_description` text DEFAULT NULL COMMENT 'Meta Description',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `is_individual` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Is Individual Product',
  `is_set` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Is Set Product',
  `show_on_website` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=Visible on website, 0=System/POS only',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_is_deleted` (`is_deleted`),
  KEY `idx_deleted_at` (`deleted_at`),
  KEY `idx_category_id` (`category_id`),
  KEY `idx_status` (`status`),
  KEY `idx_sku` (`sku`),
  KEY `idx_product_code` (`product_code`),
  KEY `idx_brand_id` (`brand_id`),
  KEY `idx_colour_id` (`colour_id`),
  KEY `idx_is_individual` (`is_individual`),
  KEY `idx_is_set` (`is_set`),
  CONSTRAINT `fk_stationery_brand` FOREIGN KEY (`brand_id`) REFERENCES `erp_stationery_brands` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_stationery_category` FOREIGN KEY (`category_id`) REFERENCES `erp_stationery_categories` (`id`),
  CONSTRAINT `fk_stationery_colour` FOREIGN KEY (`colour_id`) REFERENCES `erp_stationery_colours` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Stationery Products';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_stationery_brand_mapping`
--

DROP TABLE IF EXISTS `erp_stationery_brand_mapping`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_stationery_brand_mapping` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `stationery_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_stationery table',
  `brand_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_stationery_brands table',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_stationery_brand` (`stationery_id`,`brand_id`),
  KEY `idx_stationery_id` (`stationery_id`),
  KEY `idx_brand_id` (`brand_id`),
  CONSTRAINT `fk_stationery_brand_mapping_brand` FOREIGN KEY (`brand_id`) REFERENCES `erp_stationery_brands` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_stationery_brand_mapping_stationery` FOREIGN KEY (`stationery_id`) REFERENCES `erp_stationery` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Stationery-Brand Mapping';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_stationery_brands`
--

DROP TABLE IF EXISTS `erp_stationery_brands`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_stationery_brands` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_clients table',
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Stationery Brands';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_stationery_categories`
--

DROP TABLE IF EXISTS `erp_stationery_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_stationery_categories` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_clients table',
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Stationery Categories';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_stationery_colour_mapping`
--

DROP TABLE IF EXISTS `erp_stationery_colour_mapping`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_stationery_colour_mapping` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `stationery_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_stationery table',
  `colour_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_stationery_colours table',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_stationery_colour` (`stationery_id`,`colour_id`),
  KEY `idx_stationery_id` (`stationery_id`),
  KEY `idx_colour_id` (`colour_id`),
  CONSTRAINT `fk_stationery_colour_mapping_colour` FOREIGN KEY (`colour_id`) REFERENCES `erp_stationery_colours` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_stationery_colour_mapping_stationery` FOREIGN KEY (`stationery_id`) REFERENCES `erp_stationery` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Stationery-Colour Mapping';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_stationery_colours`
--

DROP TABLE IF EXISTS `erp_stationery_colours`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_stationery_colours` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_clients table',
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Stationery Colours';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_stationery_images`
--

DROP TABLE IF EXISTS `erp_stationery_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_stationery_images` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `stationery_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_stationery table',
  `image_path` varchar(500) NOT NULL,
  `image_order` int(11) NOT NULL DEFAULT 0,
  `is_main` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Is Main Image',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_stationery_id` (`stationery_id`),
  KEY `idx_image_order` (`image_order`),
  KEY `idx_is_main` (`is_main`),
  CONSTRAINT `fk_stationery_images_stationery` FOREIGN KEY (`stationery_id`) REFERENCES `erp_stationery` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=324 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Stationery Images';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_textbook_age_mapping`
--

DROP TABLE IF EXISTS `erp_textbook_age_mapping`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_textbook_age_mapping` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `textbook_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_textbooks table',
  `age_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_textbook_ages table',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_textbook_age` (`textbook_id`,`age_id`),
  KEY `idx_textbook_id` (`textbook_id`),
  KEY `idx_age_id` (`age_id`),
  CONSTRAINT `fk_textbook_age_mapping_age` FOREIGN KEY (`age_id`) REFERENCES `erp_textbook_ages` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_textbook_age_mapping_textbook` FOREIGN KEY (`textbook_id`) REFERENCES `erp_textbooks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Textbook-Age Mapping';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_textbook_ages`
--

DROP TABLE IF EXISTS `erp_textbook_ages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_textbook_ages` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_clients table',
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Textbook Ages';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_textbook_grade_mapping`
--

DROP TABLE IF EXISTS `erp_textbook_grade_mapping`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_textbook_grade_mapping` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `textbook_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_textbooks table',
  `grade_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_textbook_grades table',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_textbook_grade` (`textbook_id`,`grade_id`),
  KEY `idx_textbook_id` (`textbook_id`),
  KEY `idx_grade_id` (`grade_id`),
  CONSTRAINT `fk_textbook_grade_mapping_grade` FOREIGN KEY (`grade_id`) REFERENCES `erp_textbook_grades` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_textbook_grade_mapping_textbook` FOREIGN KEY (`textbook_id`) REFERENCES `erp_textbooks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=530 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Textbook-Grade Mapping';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_textbook_grades`
--

DROP TABLE IF EXISTS `erp_textbook_grades`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_textbook_grades` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_clients table',
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=325 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Textbook Grades';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_textbook_images`
--

DROP TABLE IF EXISTS `erp_textbook_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_textbook_images` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `textbook_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_textbooks table',
  `image_path` varchar(500) NOT NULL,
  `image_order` int(11) NOT NULL DEFAULT 0,
  `is_main` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Is Main Image',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_textbook_id` (`textbook_id`),
  KEY `idx_image_order` (`image_order`),
  KEY `idx_is_main` (`is_main`),
  CONSTRAINT `fk_textbook_images_textbook` FOREIGN KEY (`textbook_id`) REFERENCES `erp_textbooks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=456 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Textbook Images';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_textbook_publishers`
--

DROP TABLE IF EXISTS `erp_textbook_publishers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_textbook_publishers` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_clients table',
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `purchase_vendor_id` int(11) unsigned DEFAULT NULL COMMENT 'Optional purchase vendor (erp_purchase_vendors.id)',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_status` (`status`),
  KEY `idx_purchase_vendor_id` (`purchase_vendor_id`)
) ENGINE=InnoDB AUTO_INCREMENT=549 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Textbook Publishers';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_textbook_subject_mapping`
--

DROP TABLE IF EXISTS `erp_textbook_subject_mapping`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_textbook_subject_mapping` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `textbook_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_textbooks table',
  `subject_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_textbook_subjects table',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_textbook_subject` (`textbook_id`,`subject_id`),
  KEY `idx_textbook_id` (`textbook_id`),
  KEY `idx_subject_id` (`subject_id`),
  CONSTRAINT `fk_textbook_subject_mapping_subject` FOREIGN KEY (`subject_id`) REFERENCES `erp_textbook_subjects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_textbook_subject_mapping_textbook` FOREIGN KEY (`textbook_id`) REFERENCES `erp_textbooks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=530 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Textbook-Subject Mapping';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_textbook_subjects`
--

DROP TABLE IF EXISTS `erp_textbook_subjects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_textbook_subjects` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_clients table',
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=151 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Textbook Subjects';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_textbook_type_mapping`
--

DROP TABLE IF EXISTS `erp_textbook_type_mapping`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_textbook_type_mapping` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `textbook_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_textbooks table',
  `type_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_textbook_types table',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_textbook_type` (`textbook_id`,`type_id`),
  KEY `idx_textbook_id` (`textbook_id`),
  KEY `idx_type_id` (`type_id`),
  CONSTRAINT `fk_textbook_type_mapping_textbook` FOREIGN KEY (`textbook_id`) REFERENCES `erp_textbooks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_textbook_type_mapping_type` FOREIGN KEY (`type_id`) REFERENCES `erp_textbook_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Textbook-Type Mapping';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_textbook_types`
--

DROP TABLE IF EXISTS `erp_textbook_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_textbook_types` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_clients table',
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Textbook Types';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_textbooks`
--

DROP TABLE IF EXISTS `erp_textbooks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_textbooks` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_clients table',
  `publisher_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_textbook_publishers table',
  `board_id` int(11) NOT NULL COMMENT 'Foreign key to erp_school_boards table',
  `grade_age_type` enum('grade','age') DEFAULT NULL COMMENT 'Grade or Age selection type',
  `product_name` varchar(255) NOT NULL COMMENT 'Product Name/Display Name',
  `isbn` varchar(100) NOT NULL COMMENT 'ISBN/Bar Code No./SKU',
  `min_quantity` int(11) NOT NULL DEFAULT 1 COMMENT 'Min Quantity',
  `days_to_exchange` int(11) DEFAULT NULL COMMENT 'Days To Exchange',
  `pointers` text DEFAULT NULL COMMENT 'Pointers / Highlights (CKEditor)',
  `product_description` text NOT NULL COMMENT 'Product Description (CKEditor)',
  `packaging_length` decimal(10,2) DEFAULT NULL COMMENT 'Length (in cm)',
  `packaging_width` decimal(10,2) DEFAULT NULL COMMENT 'Width (in cm)',
  `packaging_height` decimal(10,2) DEFAULT NULL COMMENT 'Height (in cm)',
  `packaging_weight` decimal(10,2) DEFAULT NULL COMMENT 'Weight (in gm)',
  `gst_percentage` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'GST (%)',
  `gst_type` enum('igst','cgst_sgst') DEFAULT NULL COMMENT 'Select GST',
  `hsn` varchar(50) DEFAULT NULL COMMENT 'HSN',
  `product_code` varchar(100) DEFAULT NULL COMMENT 'Product Code (For control of school set)',
  `sku` varchar(100) DEFAULT NULL COMMENT 'SKU /Product Code',
  `mrp` decimal(10,2) NOT NULL COMMENT 'MRP',
  `selling_price` decimal(10,2) NOT NULL COMMENT 'Selling Price',
  `cost_price` decimal(14,2) NOT NULL DEFAULT 0.00,
  `meta_title` varchar(255) DEFAULT NULL COMMENT 'Meta Title',
  `meta_keywords` text DEFAULT NULL COMMENT 'Meta Keywords',
  `meta_description` text DEFAULT NULL COMMENT 'Meta Description',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `is_individual` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Is Individual Product',
  `is_set` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Is Set Product',
  `show_on_website` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=Visible on website, 0=System/POS only',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_is_deleted` (`is_deleted`),
  KEY `idx_deleted_at` (`deleted_at`),
  KEY `idx_publisher_id` (`publisher_id`),
  KEY `idx_board_id` (`board_id`),
  KEY `idx_status` (`status`),
  KEY `idx_isbn` (`isbn`),
  KEY `idx_sku` (`sku`),
  KEY `idx_product_code` (`product_code`),
  KEY `idx_is_individual` (`is_individual`),
  KEY `idx_is_set` (`is_set`),
  CONSTRAINT `fk_textbooks_board` FOREIGN KEY (`board_id`) REFERENCES `erp_school_boards` (`id`),
  CONSTRAINT `fk_textbooks_publisher` FOREIGN KEY (`publisher_id`) REFERENCES `erp_textbook_publishers` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=459 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Textbooks';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_uniform_images`
--

DROP TABLE IF EXISTS `erp_uniform_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_uniform_images` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `uniform_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_uniforms table',
  `image_path` varchar(500) NOT NULL,
  `image_order` int(11) NOT NULL DEFAULT 0,
  `is_main` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Is Main Image',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_uniform_id` (`uniform_id`),
  KEY `idx_is_main` (`is_main`),
  CONSTRAINT `fk_uniform_images_uniform` FOREIGN KEY (`uniform_id`) REFERENCES `erp_uniforms` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Uniform Images';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_uniform_size_prices`
--

DROP TABLE IF EXISTS `erp_uniform_size_prices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_uniform_size_prices` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `uniform_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_uniforms table',
  `size_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_sizes table',
  `class_id` int(11) unsigned NOT NULL DEFAULT 0,
  `mrp` decimal(10,2) NOT NULL COMMENT 'Maximum Retail Price',
  `selling_price` decimal(10,2) NOT NULL COMMENT 'Selling Price',
  `school_margin` decimal(10,2) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_uniform_size` (`uniform_id`,`size_id`),
  KEY `idx_uniform_id` (`uniform_id`),
  KEY `idx_size_id` (`size_id`),
  CONSTRAINT `fk_uniform_size_prices_size` FOREIGN KEY (`size_id`) REFERENCES `erp_sizes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_uniform_size_prices_uniform` FOREIGN KEY (`uniform_id`) REFERENCES `erp_uniforms` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Size-specific prices for uniforms';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_uniform_size_prices_old`
--

DROP TABLE IF EXISTS `erp_uniform_size_prices_old`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_uniform_size_prices_old` (
  `id` int(11) unsigned NOT NULL,
  `uniform_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_uniforms table',
  `size_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_sizes table',
  `class_id` int(11) unsigned NOT NULL DEFAULT 0,
  `mrp` decimal(10,2) NOT NULL COMMENT 'Maximum Retail Price',
  `selling_price` decimal(10,2) NOT NULL COMMENT 'Selling Price',
  `school_margin` decimal(10,2) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Size-specific prices for uniforms';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_uniform_types`
--

DROP TABLE IF EXISTS `erp_uniform_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_uniform_types` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `product_kind` enum('uniform','shoe') NOT NULL DEFAULT 'uniform',
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Uniform Types';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_uniforms`
--

DROP TABLE IF EXISTS `erp_uniforms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_uniforms` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_clients table',
  `uniform_type_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_uniform_types table',
  `school_id` int(11) NOT NULL COMMENT 'Foreign key to erp_schools table',
  `branch_id` int(11) DEFAULT NULL COMMENT 'Foreign key to erp_school_branches table',
  `board_id` int(11) DEFAULT NULL COMMENT 'Foreign key to erp_school_boards table',
  `gender` enum('male','female','unisex') NOT NULL,
  `color` varchar(100) DEFAULT NULL,
  `product_name` varchar(255) NOT NULL COMMENT 'Product Name/Display Name',
  `slug` varchar(255) DEFAULT NULL,
  `isbn` varchar(100) DEFAULT NULL COMMENT 'ISBN / Bar Code No./SKU No.',
  `min_quantity` int(11) NOT NULL DEFAULT 1 COMMENT 'Min Quantity',
  `days_to_exchange` int(11) DEFAULT NULL COMMENT 'Days To Exchange',
  `material_id` int(11) unsigned NOT NULL COMMENT 'Foreign key to erp_materials table',
  `product_origin` varchar(255) DEFAULT NULL,
  `product_description` text DEFAULT NULL COMMENT 'Product Description (CKEditor)',
  `manufacturer_details` text DEFAULT NULL COMMENT 'Manufacturer Details (CKEditor)',
  `packer_details` text DEFAULT NULL COMMENT 'Packer Details (CKEditor)',
  `customer_details` text DEFAULT NULL COMMENT 'Customer Details (CKEditor)',
  `price` decimal(10,2) DEFAULT NULL,
  `size_chart_id` int(11) unsigned DEFAULT NULL COMMENT 'Size Chart (for future use - leave empty for now)',
  `master_size_chart_id` int(11) unsigned DEFAULT NULL,
  `size_id` int(11) unsigned DEFAULT NULL COMMENT 'Size (for future use - leave empty for now)',
  `packaging_length` decimal(10,2) DEFAULT NULL COMMENT 'Length (in cm)',
  `packaging_width` decimal(10,2) DEFAULT NULL COMMENT 'Width (in cm)',
  `packaging_height` decimal(10,2) DEFAULT NULL COMMENT 'Height (in cm)',
  `packaging_weight` decimal(10,2) DEFAULT NULL COMMENT 'Weight (in gm)',
  `tax` decimal(10,2) DEFAULT NULL,
  `gst_percentage` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'GST (%)',
  `school_margin` decimal(10,2) DEFAULT NULL,
  `hsn` varchar(50) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `is_individual` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Is Individual Product',
  `is_set` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Is Set Product',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `school_commission_type` enum('fixed','percentage') DEFAULT NULL,
  `school_commission_value` decimal(10,2) DEFAULT NULL,
  `class_id` varchar(255) DEFAULT NULL COMMENT 'Reference to classes table',
  `house_ids` varchar(255) DEFAULT NULL,
  `uniform_tag` varchar(50) NOT NULL DEFAULT 'regular',
  `product_kind` enum('uniform','shoe') NOT NULL DEFAULT 'uniform',
  `accounting_period` varchar(16) DEFAULT NULL,
  `carried_from_id` int(11) unsigned DEFAULT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `deleted_at` datetime DEFAULT NULL,
  `deleted_by` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_is_deleted` (`is_deleted`),
  KEY `idx_deleted_at` (`deleted_at`),
  KEY `idx_accounting_period` (`accounting_period`),
  KEY `idx_uniform_type_id` (`uniform_type_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_branch_id` (`branch_id`),
  KEY `idx_board_id` (`board_id`),
  KEY `idx_material_id` (`material_id`),
  KEY `idx_status` (`status`),
  KEY `idx_is_individual` (`is_individual`),
  KEY `idx_is_set` (`is_set`),
  CONSTRAINT `fk_uniforms_board` FOREIGN KEY (`board_id`) REFERENCES `erp_school_boards` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_uniforms_branch` FOREIGN KEY (`branch_id`) REFERENCES `erp_school_branches` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_uniforms_material` FOREIGN KEY (`material_id`) REFERENCES `erp_materials` (`id`),
  CONSTRAINT `fk_uniforms_school` FOREIGN KEY (`school_id`) REFERENCES `erp_schools` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_uniforms_type` FOREIGN KEY (`uniform_type_id`) REFERENCES `erp_uniform_types` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Uniforms Products';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_user_roles`
--

DROP TABLE IF EXISTS `erp_user_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_user_roles` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL COMMENT 'Role name',
  `description` text DEFAULT NULL COMMENT 'Role description',
  `permissions` text DEFAULT NULL COMMENT 'Permissions (JSON)',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  KEY `idx_name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Super admin role definitions';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_users`
--

DROP TABLE IF EXISTS `erp_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_users` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL COMMENT 'Username',
  `email` varchar(255) NOT NULL COMMENT 'Email address',
  `password` varchar(255) NOT NULL COMMENT 'Hashed password',
  `role_id` int(11) unsigned DEFAULT NULL COMMENT 'Role ID',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT 'User status (1=active, 0=inactive)',
  `last_login` timestamp NULL DEFAULT NULL COMMENT 'Last login timestamp',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_username` (`username`),
  KEY `idx_email` (`email`),
  KEY `idx_role_id` (`role_id`),
  KEY `idx_status` (`status`),
  CONSTRAINT `fk_erp_users_role` FOREIGN KEY (`role_id`) REFERENCES `erp_user_roles` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Super admin users';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_variation_combination_prices`
--

DROP TABLE IF EXISTS `erp_variation_combination_prices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_variation_combination_prices` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `combination_id` int(11) NOT NULL,
  `mrp` decimal(10,2) NOT NULL DEFAULT 0.00,
  `selling_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `stock_quantity` int(11) DEFAULT NULL,
  `sku` varchar(100) DEFAULT NULL COMMENT 'Optional SKU for this combination',
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_product_combination_price` (`product_id`,`combination_id`),
  KEY `product_id` (`product_id`),
  KEY `combination_id` (`combination_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_variation_combination_values`
--

DROP TABLE IF EXISTS `erp_variation_combination_values`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_variation_combination_values` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `combination_id` int(11) NOT NULL,
  `variation_type_id` int(11) NOT NULL,
  `variation_value_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_combination_variation` (`combination_id`,`variation_type_id`),
  KEY `combination_id` (`combination_id`),
  KEY `variation_type_id` (`variation_type_id`),
  KEY `variation_value_id` (`variation_value_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_variation_combinations`
--

DROP TABLE IF EXISTS `erp_variation_combinations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_variation_combinations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `combination_key` varchar(500) NOT NULL COMMENT 'Serialized key: type_id:value_id|type_id:value_id',
  `combination_data` text DEFAULT NULL COMMENT 'JSON representation of the combination',
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_product_combination` (`product_id`,`combination_key`),
  KEY `product_id` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_variation_types`
--

DROP TABLE IF EXISTS `erp_variation_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_variation_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL COMMENT 'e.g., Size, Color, Material, Style',
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `vendor_id` (`vendor_id`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_variation_values`
--

DROP TABLE IF EXISTS `erp_variation_values`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_variation_values` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `variation_type_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL COMMENT 'e.g., Small, Red, Cotton',
  `value` varchar(255) DEFAULT NULL COMMENT 'Optional value code',
  `display_order` int(11) DEFAULT 0,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `variation_type_id` (`variation_type_id`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_vendor_email_templates`
--

DROP TABLE IF EXISTS `erp_vendor_email_templates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_vendor_email_templates` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) unsigned NOT NULL,
  `event_key` varchar(100) NOT NULL,
  `audience` enum('user','vendor') NOT NULL DEFAULT 'user',
  `to_emails` varchar(1000) DEFAULT NULL,
  `cc_emails` varchar(1000) DEFAULT NULL,
  `email_subject` varchar(255) NOT NULL,
  `email_html` mediumtext NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_vendor_email_event_key` (`vendor_id`,`event_key`,`audience`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_event_key` (`event_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Vendor Email templates (tenant)';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_vendor_notification_event_templates`
--

DROP TABLE IF EXISTS `erp_vendor_notification_event_templates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_vendor_notification_event_templates` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) unsigned NOT NULL COMMENT 'Reference to erp_clients.id',
  `event_id` int(11) unsigned NOT NULL,
  `channel` varchar(20) NOT NULL COMMENT 'email|whatsapp|sms',
  `master_template_id` int(11) unsigned DEFAULT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_vendor_event_channel` (`vendor_id`,`event_id`,`channel`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_event_id` (`event_id`),
  KEY `idx_template_id` (`master_template_id`),
  CONSTRAINT `fk_vendor_event_templates_event` FOREIGN KEY (`event_id`) REFERENCES `erp_notification_events` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_vendor_event_templates_master_template` FOREIGN KEY (`master_template_id`) REFERENCES `erp_notification_master_templates` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Vendor mapping: event/channel -> master template';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_vendor_notification_settings`
--

DROP TABLE IF EXISTS `erp_vendor_notification_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_vendor_notification_settings` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) unsigned NOT NULL,
  `email_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `email_smtp_host` varchar(255) DEFAULT NULL,
  `email_smtp_port` int(11) DEFAULT NULL,
  `email_smtp_user` varchar(255) DEFAULT NULL,
  `email_smtp_pass` varchar(255) DEFAULT NULL,
  `email_smtp_crypto` varchar(10) DEFAULT NULL COMMENT 'tls|ssl',
  `email_from_name` varchar(255) DEFAULT NULL,
  `email_from_email` varchar(255) DEFAULT NULL,
  `whatsapp_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `whatsapp_provider_name` varchar(100) DEFAULT NULL,
  `whatsapp_endpoint_url` text DEFAULT NULL,
  `whatsapp_http_method` varchar(10) DEFAULT NULL COMMENT 'GET|POST',
  `whatsapp_headers_json` text DEFAULT NULL COMMENT 'JSON',
  `whatsapp_default_params_json` text DEFAULT NULL COMMENT 'JSON',
  `sms_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `sms_provider_name` varchar(100) DEFAULT NULL,
  `sms_endpoint_url` text DEFAULT NULL,
  `sms_http_method` varchar(10) DEFAULT NULL COMMENT 'GET|POST',
  `sms_headers_json` text DEFAULT NULL COMMENT 'JSON',
  `sms_default_params_json` text DEFAULT NULL COMMENT 'JSON',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_vendor_id` (`vendor_id`),
  KEY `idx_vendor_id` (`vendor_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Vendor notification configuration (tenant)';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_vendor_sms_templates`
--

DROP TABLE IF EXISTS `erp_vendor_sms_templates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_vendor_sms_templates` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) unsigned NOT NULL,
  `template_key` varchar(100) NOT NULL,
  `event_key` varchar(100) DEFAULT NULL,
  `message_template` text NOT NULL,
  `var_map_json` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_vendor_template_key` (`vendor_id`,`template_key`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_template_key` (`template_key`),
  KEY `idx_event_key` (`event_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Vendor SMS templates (tenant)';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `erp_vendor_whatsapp_templates`
--

DROP TABLE IF EXISTS `erp_vendor_whatsapp_templates`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `erp_vendor_whatsapp_templates` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) unsigned NOT NULL,
  `template_key` varchar(100) NOT NULL,
  `event_key` varchar(100) DEFAULT NULL,
  `template_name` varchar(255) NOT NULL,
  `language` varchar(20) DEFAULT NULL,
  `param_map_json` text DEFAULT NULL COMMENT 'JSON',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_vendor_template_key` (`vendor_id`,`template_key`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_template_key` (`template_key`),
  KEY `idx_event_key` (`event_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Vendor WhatsApp templates (tenant)';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `inventory_locations`
--

DROP TABLE IF EXISTS `inventory_locations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inventory_locations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `location_type` varchar(40) NOT NULL,
  `location_ref_id` int(10) unsigned DEFAULT NULL,
  `school_id` int(10) unsigned DEFAULT NULL,
  `branch_id` int(10) unsigned DEFAULT NULL,
  `name` varchar(160) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_location` (`location_type`,`location_ref_id`,`school_id`,`branch_id`),
  KEY `idx_location_type` (`location_type`)
) ENGINE=InnoDB AUTO_INCREMENT=790 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `inventory_stock_movements`
--

DROP TABLE IF EXISTS `inventory_stock_movements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inventory_stock_movements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `movement_type` varchar(60) NOT NULL,
  `external_ref` varchar(120) DEFAULT NULL,
  `order_id` int(10) unsigned DEFAULT NULL,
  `order_item_id` int(10) unsigned DEFAULT NULL,
  `location_id` int(10) unsigned NOT NULL,
  `item_type` varchar(40) NOT NULL DEFAULT '',
  `item_ref_id` int(10) unsigned NOT NULL DEFAULT 0,
  `variation_key` varchar(80) DEFAULT NULL,
  `school_id` int(10) unsigned DEFAULT NULL,
  `branch_id` int(10) unsigned DEFAULT NULL,
  `qty_delta` decimal(12,2) NOT NULL,
  `qty_before` decimal(12,2) DEFAULT NULL,
  `qty_after` decimal(12,2) DEFAULT NULL,
  `actor_type` varchar(40) DEFAULT NULL,
  `actor_id` int(10) unsigned DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `meta_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta_json`)),
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_external_ref` (`external_ref`),
  KEY `idx_order` (`order_id`,`order_item_id`),
  KEY `idx_item_created` (`item_type`,`item_ref_id`,`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `inventory_stock_snapshot`
--

DROP TABLE IF EXISTS `inventory_stock_snapshot`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inventory_stock_snapshot` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `location_id` int(10) unsigned NOT NULL,
  `item_type` varchar(40) NOT NULL DEFAULT '',
  `item_ref_id` int(10) unsigned NOT NULL DEFAULT 0,
  `variation_key` varchar(80) DEFAULT NULL,
  `school_id` int(10) unsigned DEFAULT NULL,
  `branch_id` int(10) unsigned DEFAULT NULL,
  `qty_available` decimal(12,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_snapshot` (`location_id`,`item_type`,`item_ref_id`,`variation_key`,`school_id`,`branch_id`),
  KEY `idx_item` (`item_type`,`item_ref_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `mobile_slider`
--

DROP TABLE IF EXISTS `mobile_slider`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mobile_slider` (
  `id` int(11) NOT NULL,
  `type` varchar(10) DEFAULT NULL,
  `product_name` varchar(100) DEFAULT NULL,
  `category_name` varchar(100) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `app_path` varchar(20) DEFAULT NULL,
  `app_path_name` varchar(30) DEFAULT NULL,
  `app_path_id` int(11) NOT NULL,
  `link` text DEFAULT NULL,
  `item_order` int(11) DEFAULT 1,
  `status` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `offers`
--

DROP TABLE IF EXISTS `offers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `offers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `is_show` tinyint(1) NOT NULL DEFAULT 0,
  `is_app` tinyint(1) NOT NULL DEFAULT 0,
  `max_per_user` int(11) NOT NULL,
  `no_coupon` int(11) NOT NULL,
  `is_new_only` tinyint(1) NOT NULL DEFAULT 0,
  `offer_type` enum('discount_code','automatic_discount') NOT NULL,
  `discount_code` varchar(100) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `min_type` enum('quantity','amount') DEFAULT NULL,
  `min_value` decimal(10,2) DEFAULT NULL,
  `item_type` enum('all','categories','products') DEFAULT NULL,
  `item_type_list` text DEFAULT NULL,
  `variation_ids` text DEFAULT NULL,
  `offer_value_type` enum('percentage','amount','free','cashback') NOT NULL,
  `offer_value` decimal(10,2) DEFAULT NULL,
  `free_quantity` int(11) DEFAULT NULL,
  `item_type_get` enum('all','categories','products') DEFAULT NULL,
  `item_type_list_get` text DEFAULT NULL,
  `variation_ids_get` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_cashback` tinyint(1) NOT NULL DEFAULT 0,
  `cashback_value` decimal(10,2) DEFAULT NULL,
  `cashback_type` enum('flat','percentage') DEFAULT NULL,
  `is_upto` tinyint(1) DEFAULT 0,
  `upto_amount` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `discount_code` (`discount_code`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `order_products`
--

DROP TABLE IF EXISTS `order_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_products` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(11) unsigned NOT NULL,
  `product_id` int(11) unsigned NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order_id` (`order_id`),
  KEY `idx_product_id` (`product_id`),
  CONSTRAINT `fk_order_products_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_order_products_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `order_user_invoice`
--

DROP TABLE IF EXISTS `order_user_invoice`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_user_invoice` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) DEFAULT NULL,
  `vendor_id` int(11) DEFAULT NULL,
  `year` int(11) DEFAULT NULL,
  `user_invoice` varchar(500) DEFAULT NULL,
  `invoice_id` int(11) DEFAULT NULL,
  `invoice_url` varchar(500) DEFAULT NULL,
  `invoice_date` datetime DEFAULT NULL,
  `last_modified` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_id` (`order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=934 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(50) NOT NULL,
  `customer_id` int(11) unsigned NOT NULL,
  `school_id` int(11) unsigned DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('pending','confirmed','processing','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_number` (`order_number`),
  KEY `idx_customer_id` (`customer_id`),
  KEY `idx_school_id` (`school_id`),
  KEY `idx_order_number` (`order_number`),
  KEY `idx_status` (`status`),
  CONSTRAINT `fk_orders_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  CONSTRAINT `fk_orders_school` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `otp_requests`
--

DROP TABLE IF EXISTS `otp_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `otp_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `mobile_number` varchar(15) NOT NULL,
  `otp` varchar(10) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `used_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_mobile_created` (`mobile_number`,`created_at`),
  KEY `idx_ip_created` (`ip_address`,`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `press_release`
--

DROP TABLE IF EXISTS `press_release`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `press_release` (
  `id` int(11) NOT NULL,
  `title` text NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `product_images`
--

DROP TABLE IF EXISTS `product_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `is_main` tinyint(1) NOT NULL DEFAULT 0,
  `variation_id` int(11) DEFAULT 0,
  `product_id` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `thumb` varchar(200) DEFAULT NULL,
  `sort` int(11) DEFAULT 0,
  `last_modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `product_variations`
--

DROP TABLE IF EXISTS `product_variations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product_variations` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `code` varchar(50) DEFAULT NULL,
  `size` int(11) DEFAULT NULL,
  `color` int(11) DEFAULT NULL,
  `name` varchar(500) DEFAULT NULL,
  `sku` varchar(100) DEFAULT NULL,
  `hsn` varchar(150) DEFAULT NULL,
  `product_mrp` double(20,2) NOT NULL DEFAULT 0.00,
  `disc_per` decimal(16,2) NOT NULL DEFAULT 0.00,
  `selling_price` double(10,2) NOT NULL DEFAULT 0.00,
  `out_of_stock` tinyint(1) NOT NULL DEFAULT 0,
  `stock` int(11) DEFAULT 0,
  `weight` decimal(16,2) DEFAULT NULL,
  `height` decimal(16,2) DEFAULT NULL,
  `length` decimal(16,2) DEFAULT NULL,
  `width` decimal(16,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `type` enum('book','bookset','uniform','individual') NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount_price` decimal(10,2) DEFAULT NULL,
  `sku` varchar(100) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_stock` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_type` (`type`),
  KEY `idx_slug` (`slug`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `products_category`
--

DROP TABLE IF EXISTS `products_category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products_category` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(11) unsigned NOT NULL,
  `category_id` int(11) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_product_category` (`product_id`,`category_id`),
  KEY `idx_product_id` (`product_id`),
  KEY `idx_category_id` (`category_id`),
  CONSTRAINT `fk_products_category_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_products_category_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `products_warehouse_qty`
--

DROP TABLE IF EXISTS `products_warehouse_qty`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products_warehouse_qty` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` int(11) unsigned NOT NULL,
  `warehouse_id` int(11) unsigned NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_product_warehouse` (`product_id`,`warehouse_id`),
  KEY `idx_product_id` (`product_id`),
  KEY `idx_warehouse_id` (`warehouse_id`),
  CONSTRAINT `fk_products_warehouse_qty_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_products_warehouse_qty_warehouse` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `school_login`
--

DROP TABLE IF EXISTS `school_login`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `school_login` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `school_id` int(11) unsigned NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_school_username` (`school_id`,`username`),
  KEY `idx_school_id` (`school_id`),
  CONSTRAINT `fk_school_login_school` FOREIGN KEY (`school_id`) REFERENCES `schools` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `schools`
--

DROP TABLE IF EXISTS `schools`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `schools` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `shipping_track`
--

DROP TABLE IF EXISTS `shipping_track`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `shipping_track` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_slot` varchar(150) DEFAULT NULL,
  `function_name` varchar(500) NOT NULL,
  `wallet` decimal(16,2) DEFAULT NULL,
  `json_courier` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`json_courier`)),
  `master_awb` varchar(100) DEFAULT NULL,
  `json_request` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`json_request`)),
  `json_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`json_data`)),
  `remark` text DEFAULT NULL,
  `created_date` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `site_settings`
--

DROP TABLE IF EXISTS `site_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `site_name` varchar(255) DEFAULT 'Book Store',
  `site_logo` varchar(255) DEFAULT NULL,
  `primary_color` varchar(7) DEFAULT '#007bff',
  `secondary_color` varchar(7) DEFAULT '#6c757d',
  `footer_text` text DEFAULT NULL,
  `show_search` tinyint(1) DEFAULT 1,
  `show_cart` tinyint(1) DEFAULT 1,
  `show_wishlist` tinyint(1) DEFAULT 0,
  `enable_checkout` tinyint(1) DEFAULT 1,
  `homepage_title` varchar(255) DEFAULT NULL,
  `homepage_description` text DEFAULT NULL,
  `contact_email` varchar(255) DEFAULT NULL,
  `contact_phone` varchar(50) DEFAULT NULL,
  `contact_address` text DEFAULT NULL,
  `social_facebook` varchar(255) DEFAULT NULL,
  `social_twitter` varchar(255) DEFAULT NULL,
  `social_instagram` varchar(255) DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `slider`
--

DROP TABLE IF EXISTS `slider`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `slider` (
  `id` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `link` text DEFAULT NULL,
  `item_order` int(11) DEFAULT 1,
  `status` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `states`
--

DROP TABLE IF EXISTS `states`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `states` (
  `id` mediumint(9) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(100) DEFAULT NULL,
  `country_id` int(11) NOT NULL DEFAULT 101 COMMENT '101 = India',
  PRIMARY KEY (`id`),
  KEY `idx_country_id` (`country_id`),
  CONSTRAINT `fk_states_country` FOREIGN KEY (`country_id`) REFERENCES `countries` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1588 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='States';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sys_activity_log`
--

DROP TABLE IF EXISTS `sys_activity_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sys_activity_log` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `module` varchar(64) NOT NULL,
  `action` varchar(64) NOT NULL,
  `action_label` varchar(255) DEFAULT NULL,
  `actor_id` int(11) DEFAULT NULL,
  `actor_name` varchar(255) DEFAULT NULL,
  `actor_role` varchar(64) DEFAULT NULL,
  `reference_type` varchar(64) DEFAULT NULL,
  `reference_id` int(11) DEFAULT NULL,
  `reference_label` varchar(255) DEFAULT NULL,
  `meta_json` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_module_action` (`module`,`action`),
  KEY `idx_reference` (`reference_type`,`reference_id`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `sys_schema_migrations`
--

DROP TABLE IF EXISTS `sys_schema_migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sys_schema_migrations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) NOT NULL,
  `database_name` varchar(191) NOT NULL,
  `status` varchar(32) NOT NULL DEFAULT 'pending',
  `batch` int(11) NOT NULL DEFAULT 0,
  `message` text DEFAULT NULL,
  `applied_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_migration_database` (`migration`,`database_name`),
  KEY `idx_status` (`status`),
  KEY `idx_batch` (`batch`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tags`
--

DROP TABLE IF EXISTS `tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tags` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL DEFAULT 0,
  `slug` varchar(50) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `image` varchar(200) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tbl_order_address`
--

DROP TABLE IF EXISTS `tbl_order_address`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_order_address` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) DEFAULT NULL,
  `order_unique_id` text DEFAULT NULL,
  `address_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `address` varchar(500) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `district` varchar(100) NOT NULL,
  `state` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `landmark` varchar(100) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `mobile_no` varchar(12) DEFAULT NULL,
  `dial_code` varchar(10) DEFAULT '+91',
  `alter_mobile_no` varchar(12) DEFAULT NULL,
  `alternate_dial_code` varchar(10) DEFAULT '',
  `lattitude` varchar(150) DEFAULT NULL,
  `longitude` varchar(150) DEFAULT NULL,
  `map_location` text DEFAULT NULL,
  `address_type` varchar(30) DEFAULT NULL,
  `is_default` varchar(10) DEFAULT 'false',
  `billing_address_id` int(11) DEFAULT NULL,
  `billing_name` varchar(150) DEFAULT NULL,
  `billing_mobile_no` varchar(20) DEFAULT NULL,
  `billing_country` varchar(150) DEFAULT NULL,
  `billing_pincode` varchar(10) DEFAULT NULL,
  `billing_state` varchar(150) DEFAULT NULL,
  `billing_city` varchar(150) DEFAULT NULL,
  `billing_address` varchar(500) DEFAULT NULL,
  `created_at` varchar(150) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`,`address_id`,`user_id`,`is_default`,`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=1459 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tbl_order_bookset_products`
--

DROP TABLE IF EXISTS `tbl_order_bookset_products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_order_bookset_products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL COMMENT 'Order ID from tbl_order_details',
  `order_item_id` int(11) NOT NULL COMMENT 'Order item ID from tbl_order_items',
  `package_id` int(11) NOT NULL COMMENT 'Package ID from erp_bookset_packages',
  `package_name` varchar(255) NOT NULL COMMENT 'Package name at time of order',
  `package_price` decimal(10,2) DEFAULT 0.00 COMMENT 'Package price at time of order',
  `product_type` varchar(50) NOT NULL COMMENT 'Type: textbook, notebook, stationery',
  `product_id` int(11) NOT NULL COMMENT 'Product ID (textbook_id, notebook_id, or stationery_id)',
  `product_name` varchar(500) NOT NULL COMMENT 'Product name at time of order',
  `product_sku` varchar(255) DEFAULT NULL COMMENT 'Product SKU',
  `product_isbn` varchar(255) DEFAULT NULL COMMENT 'Product ISBN',
  `quantity` int(11) DEFAULT 1 COMMENT 'Quantity of this product',
  `unit_price` decimal(10,2) DEFAULT 0.00 COMMENT 'Unit price at time of order',
  `total_price` decimal(10,2) DEFAULT 0.00 COMMENT 'Total price (unit_price * quantity)',
  `weight` decimal(10,2) DEFAULT 0.00 COMMENT 'Product weight',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_order_id` (`order_id`),
  KEY `idx_order_item_id` (`order_item_id`),
  KEY `idx_package_id` (`package_id`),
  KEY `idx_product_type_id` (`product_type`,`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Individual products from bookset packages in orders';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tbl_order_details`
--

DROP TABLE IF EXISTS `tbl_order_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_order_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `is_invoice` tinyint(1) NOT NULL DEFAULT 0,
  `invoice_url` varchar(150) DEFAULT NULL,
  `order_unique_id` varchar(100) DEFAULT NULL,
  `pos_sale_ref` varchar(80) DEFAULT NULL,
  `coupon_id` int(11) NOT NULL DEFAULT 0,
  `shipping_label` text DEFAULT NULL,
  `barcode_path` varchar(500) DEFAULT NULL COMMENT 'Path to barcode/QR code image',
  `coupon_code` varchar(30) DEFAULT NULL,
  `user_id` int(11) NOT NULL,
  `user_name` varchar(150) DEFAULT NULL,
  `user_email` varchar(150) DEFAULT NULL,
  `user_phone` varchar(20) DEFAULT NULL,
  `dial_code` varchar(10) DEFAULT '+91',
  `order_date` datetime NOT NULL,
  `payment_status` varchar(155) DEFAULT NULL,
  `payment_method` varchar(155) DEFAULT 'cod',
  `order_type` enum('online','app') NOT NULL DEFAULT 'online',
  `source` varchar(10) NOT NULL DEFAULT 'web',
  `checkout_type` enum('user_checkout','guest_checkout','') NOT NULL DEFAULT 'user_checkout',
  `country` varchar(120) DEFAULT NULL,
  `currency_code` varchar(60) NOT NULL DEFAULT 'INR',
  `currency` varchar(60) NOT NULL DEFAULT '₹',
  `exchange_rate` double DEFAULT NULL,
  `payment_amount` double NOT NULL,
  `cf_order_id` varchar(15) DEFAULT NULL,
  `order_token` varchar(50) DEFAULT NULL,
  `payment_response` text DEFAULT NULL,
  `order_address` int(11) NOT NULL,
  `total_amt` double NOT NULL,
  `discount` varchar(10) DEFAULT '0',
  `discount_amt` double NOT NULL,
  `delivery_charge` varchar(5) NOT NULL DEFAULT '0',
  `freight_charges_excl` decimal(16,2) NOT NULL DEFAULT 0.00,
  `freight_gst` decimal(16,2) NOT NULL DEFAULT 0.00,
  `freight_gst_per` int(11) DEFAULT 0,
  `gst_total` decimal(16,2) NOT NULL DEFAULT 0.00,
  `round_off` decimal(16,2) NOT NULL DEFAULT 0.00,
  `payable_amt` double NOT NULL,
  `new_payable_amt` double NOT NULL COMMENT 'excl_gst taxable_value',
  `wallet_amount` decimal(16,2) NOT NULL DEFAULT 0.00,
  `refund_amt` double NOT NULL DEFAULT 0,
  `refund_per` double NOT NULL DEFAULT 0,
  `processing_date` datetime DEFAULT NULL,
  `shipment_date` datetime DEFAULT NULL,
  `delivery_date` datetime DEFAULT NULL,
  `delivered_by_user_id` int(10) unsigned DEFAULT NULL COMMENT 'Staff user id who marked delivered',
  `cancelled_date` datetime DEFAULT NULL,
  `return_date` datetime DEFAULT NULL,
  `order_status` int(11) NOT NULL DEFAULT -1,
  `type_order` varchar(50) DEFAULT NULL COMMENT 'Type of order: individual, bookset, uniform',
  `total_weight_gm` decimal(12,2) DEFAULT NULL COMMENT 'Total order weight in grams',
  `is_seen` int(11) NOT NULL DEFAULT 0,
  `remark` text DEFAULT NULL,
  `refund_type` enum('wallet','bank_account','') DEFAULT NULL,
  `refund_txnid` varchar(50) DEFAULT NULL,
  `is_refund` tinyint(1) NOT NULL DEFAULT 0,
  `refund_note` text DEFAULT NULL,
  `refunded_at` datetime DEFAULT NULL,
  `refunded_by` int(10) unsigned DEFAULT NULL,
  `payment_id` varchar(30) DEFAULT NULL,
  `razorpay_order_id` varchar(30) DEFAULT NULL,
  `invoice_no` varchar(50) DEFAULT NULL,
  `invoice_date` datetime DEFAULT NULL,
  `is_wallet` tinyint(1) NOT NULL DEFAULT 0,
  `is_cron` tinyint(1) NOT NULL DEFAULT 0,
  `cron_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`cron_data`)),
  `ship_order_id` varchar(150) DEFAULT NULL,
  `shipment_id` varchar(150) DEFAULT NULL,
  `tracking_id` varchar(250) DEFAULT NULL,
  `shipping_label_generated` tinyint(1) DEFAULT 0,
  `shipping_label_generated_at` datetime DEFAULT NULL,
  `track_url` text DEFAULT NULL,
  `track_date` datetime DEFAULT NULL,
  `awb_no` varchar(30) DEFAULT NULL,
  `courier` enum('shiprocket','manual','3rd_party','') DEFAULT NULL,
  `third_party_provider` varchar(50) DEFAULT NULL COMMENT 'shiprocket, bigship - when courier=3rd_party',
  `pkg_length_cm` decimal(10,2) DEFAULT NULL COMMENT 'Package length in cm',
  `pkg_breadth_cm` decimal(10,2) DEFAULT NULL COMMENT 'Package breadth in cm',
  `pkg_height_cm` decimal(10,2) DEFAULT NULL COMMENT 'Package height in cm',
  `pkg_weight_kg` decimal(10,2) DEFAULT NULL COMMENT 'Package weight in kg',
  `erp_courier_id` int(10) unsigned DEFAULT NULL COMMENT 'FK to erp_master_courier when courier=manual',
  `cancelled_by` enum('user','admin','') DEFAULT 'user',
  `cancelled_by_id` int(11) DEFAULT NULL,
  `emb_price` decimal(10,0) DEFAULT 0,
  `del_city_id` int(11) DEFAULT NULL COMMENT 'price_id',
  `del_city` varchar(150) DEFAULT NULL,
  `del_state_id` int(11) DEFAULT NULL,
  `del_state` varchar(150) DEFAULT NULL,
  `is_reselling` tinyint(1) NOT NULL DEFAULT 0,
  `margin` decimal(16,2) NOT NULL DEFAULT 0.00,
  `is_mail_sent` tinyint(1) NOT NULL DEFAULT 0,
  `is_mail_date` datetime DEFAULT NULL,
  `is_wati` tinyint(4) NOT NULL DEFAULT 0,
  `wati_date` datetime DEFAULT NULL,
  `is_track_sent` tinyint(1) NOT NULL DEFAULT 0,
  `track_sent_date` datetime DEFAULT NULL,
  `cancel_invoice_url` varchar(250) DEFAULT NULL,
  `is_cancel_invoice` tinyint(1) NOT NULL DEFAULT 0,
  `is_payment_required` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 = payment required, 0 = no payment required',
  `is_deliver_at_school` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1=deliver at school (student info), 0=deliver at address',
  `delivery_mode` varchar(20) NOT NULL DEFAULT 'home' COMMENT 'home|school|store|stall',
  `store_address` text DEFAULT NULL COMMENT 'Snapshot of vendor store address when delivery_mode=store',
  `store_pincode` varchar(20) DEFAULT NULL COMMENT 'Snapshot of vendor store pincode when delivery_mode=store',
  `ready_to_ship` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 = Order is ready to ship, 0 = Not ready',
  `ready_to_ship_time` datetime DEFAULT NULL COMMENT 'Timestamp when order was marked ready to ship',
  `courier_name` varchar(160) DEFAULT NULL,
  `delivered_by_name` varchar(150) DEFAULT NULL COMMENT 'Staff name who marked delivered',
  `delivery_type` varchar(40) DEFAULT NULL,
  `pos_location_id` int(11) DEFAULT NULL,
  `stall_name` varchar(160) DEFAULT NULL,
  `agent_id` int(11) NOT NULL DEFAULT 0,
  `school_id` int(11) NOT NULL DEFAULT 0,
  `class_id` int(11) DEFAULT NULL,
  `size_id` int(11) DEFAULT NULL,
  `children_count` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `children_data` longtext DEFAULT NULL,
  `calculation_snapshot` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_pos_sale_ref` (`pos_sale_ref`),
  KEY `idx_ready_to_ship` (`ready_to_ship`),
  KEY `idx_order_unique_id` (`order_unique_id`),
  KEY `idx_order_status_date` (`order_status`,`order_date`),
  KEY `idx_payment_status` (`payment_status`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_source` (`source`)
) ENGINE=InnoDB AUTO_INCREMENT=1645 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tbl_order_items`
--

DROP TABLE IF EXISTS `tbl_order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `inv_type` enum('self','easyecom','') DEFAULT NULL,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `category_id` varchar(100) DEFAULT NULL,
  `category` varchar(250) DEFAULT NULL,
  `product_id` int(11) NOT NULL,
  `product_title` varchar(100) NOT NULL,
  `product_qty` int(11) NOT NULL,
  `product_mrp` decimal(16,2) NOT NULL DEFAULT 0.00,
  `product_price` double NOT NULL,
  `product_sku` varchar(50) DEFAULT NULL,
  `hsn` varchar(150) DEFAULT NULL,
  `product_gst` decimal(16,2) DEFAULT NULL,
  `total_gst_amt` decimal(16,2) DEFAULT NULL,
  `total_price` double NOT NULL,
  `excl_price` decimal(16,2) NOT NULL DEFAULT 0.00,
  `excl_price_total` decimal(16,2) NOT NULL DEFAULT 0.00,
  `discounted_price_total` decimal(16,2) NOT NULL DEFAULT 0.00,
  `discount_amt` decimal(16,3) NOT NULL DEFAULT 0.000,
  `refund_amt` decimal(16,2) NOT NULL DEFAULT 0.00,
  `complaint_id` int(11) DEFAULT NULL,
  `pro_order_status` int(11) NOT NULL DEFAULT -1,
  `is_variation` int(11) NOT NULL DEFAULT 0,
  `variation_id` int(11) DEFAULT NULL,
  `variation_name` varchar(250) DEFAULT NULL,
  `weight` decimal(16,2) DEFAULT NULL,
  `length` decimal(16,2) DEFAULT NULL,
  `breadth` decimal(16,2) DEFAULT NULL,
  `height` decimal(16,2) DEFAULT NULL,
  `thumbnail_img` varchar(150) DEFAULT NULL,
  `is_embroidery` tinyint(4) NOT NULL DEFAULT 0,
  `emb_type` varchar(150) DEFAULT NULL,
  `embroidery_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL,
  `order_type` varchar(50) DEFAULT 'individual' COMMENT 'Type of order: individual, bookset',
  `package_id` varchar(255) DEFAULT NULL COMMENT 'Comma-separated package IDs for bookset',
  `f_name` varchar(255) DEFAULT NULL COMMENT 'First name for bookset personalization',
  `m_name` varchar(255) DEFAULT NULL COMMENT 'Middle name for bookset personalization',
  `s_name` varchar(255) DEFAULT NULL COMMENT 'Last name for bookset personalization',
  `dob` date DEFAULT NULL COMMENT 'Date of birth for bookset personalization',
  `school_id` int(11) DEFAULT NULL COMMENT 'School ID for bookset',
  `branch_id` int(11) DEFAULT NULL COMMENT 'Branch ID for uniform (erp_school_branches)',
  `board_id` int(11) DEFAULT NULL COMMENT 'Board ID for bookset',
  `grade_id` int(11) DEFAULT NULL COMMENT 'Grade ID for bookset',
  `grade` varchar(50) DEFAULT NULL COMMENT 'Grade/Class for student (when deliver_at_school=1)',
  `roll_number` varchar(50) DEFAULT NULL COMMENT 'Roll number for student (when deliver_at_school=1)',
  `remarks` varchar(250) DEFAULT NULL COMMENT 'Optional remarks for order item (250 chars max)',
  `bookset_packages_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'JSON data for bookset packages',
  `emb_rate` decimal(16,2) NOT NULL DEFAULT 0.00,
  `emb_qty` int(11) NOT NULL DEFAULT 0,
  `emb_price` decimal(16,2) NOT NULL DEFAULT 0.00,
  `del_price` decimal(16,2) NOT NULL DEFAULT 0.00,
  `has_products` tinyint(4) DEFAULT 0,
  `class_id` int(11) DEFAULT NULL,
  `size_id` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_order_id` (`order_id`),
  KEY `id` (`id`,`inv_type`,`order_id`,`user_id`,`category_id`,`product_id`),
  KEY `inv_type` (`inv_type`,`order_id`,`user_id`,`category_id`,`product_id`),
  KEY `idx_order_type` (`order_type`),
  KEY `idx_school_id` (`school_id`),
  KEY `order_type_idx` (`order_type`),
  KEY `school_id_idx` (`school_id`),
  KEY `idx_board_id` (`board_id`),
  KEY `idx_grade_id` (`grade_id`),
  KEY `idx_branch_id` (`branch_id`)
) ENGINE=InnoDB AUTO_INCREMENT=1672 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tbl_order_status`
--

DROP TABLE IF EXISTS `tbl_order_status`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_order_status` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `status_title` varchar(100) NOT NULL,
  `status_desc` text NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6114 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tbl_order_third_party_shipping`
--

DROP TABLE IF EXISTS `tbl_order_third_party_shipping`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_order_third_party_shipping` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL COMMENT 'FK to tbl_order_details.id',
  `order_unique_id` varchar(50) NOT NULL COMMENT 'Order unique ID',
  `order_number` varchar(50) DEFAULT NULL COMMENT 'Invoice/order number',
  `delivery_address_full` text DEFAULT NULL COMMENT 'Full delivery address of the order',
  `pickup_address_full` text DEFAULT NULL COMMENT 'Pickup address (from erp_clients)',
  `pickup_state` varchar(100) DEFAULT NULL,
  `pickup_country` varchar(100) DEFAULT NULL,
  `length_cm` decimal(10,2) DEFAULT NULL COMMENT 'Package length in cm',
  `breadth_cm` decimal(10,2) DEFAULT NULL COMMENT 'Package breadth in cm',
  `height_cm` decimal(10,2) DEFAULT NULL COMMENT 'Package height in cm',
  `weight_kg` decimal(10,2) DEFAULT NULL COMMENT 'Package weight in kg',
  `third_party_provider` varchar(50) NOT NULL COMMENT 'shiprocket, bigship',
  `pickup_provider` varchar(100) DEFAULT NULL COMMENT 'Mini shipping company for pickup (e.g. DTDC, Bluedart within Shiprocket)',
  `awb_no` varchar(100) DEFAULT NULL,
  `track_url` varchar(500) DEFAULT NULL,
  `schedule_date` date DEFAULT NULL,
  `from_time` time DEFAULT NULL,
  `to_time` time DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `system_order_id` varchar(100) DEFAULT NULL,
  `provider_response` longtext DEFAULT NULL,
  `provider_request` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`provider_request`)),
  `booking_time` datetime DEFAULT NULL,
  `courier` varchar(250) DEFAULT NULL,
  `courier_charge` decimal(16,2) DEFAULT 0.00,
  `courier_assign_date` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_order_id` (`order_id`),
  KEY `idx_order_unique_id` (`order_unique_id`),
  KEY `idx_third_party_provider` (`third_party_provider`)
) ENGINE=InnoDB AUTO_INCREMENT=906 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='3rd party shipping details (Shiprocket, Big Ship)';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tbl_package_gst_summary`
--

DROP TABLE IF EXISTS `tbl_package_gst_summary`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_package_gst_summary` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL COMMENT 'FK to tbl_order_details.id',
  `order_unique_id` varchar(100) DEFAULT NULL COMMENT 'Human order number e.g. KIR0155',
  `package_id` int(11) NOT NULL COMMENT 'FK to erp_bookset_packages.id',
  `school_id` int(11) NOT NULL COMMENT 'School ID from tbl_order_items',
  `gst` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'GST% from erp_bookset_packages',
  `gst_amt` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Calculated GST amount = offer_price * gst / 100',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_order_id` (`order_id`),
  KEY `idx_package_id` (`package_id`),
  KEY `idx_school_id` (`school_id`)
) ENGINE=InnoDB AUTO_INCREMENT=132 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Per-package GST summary for orders containing GST-bearing packages';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tbl_payment_security_logs`
--

DROP TABLE IF EXISTS `tbl_payment_security_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_payment_security_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) DEFAULT NULL,
  `order_unique_id` varchar(255) DEFAULT NULL,
  `gateway` varchar(100) DEFAULT NULL,
  `gateway_order_id` varchar(255) DEFAULT NULL,
  `payment_id` varchar(255) DEFAULT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `expected_amount` decimal(10,2) DEFAULT NULL,
  `received_amount` decimal(10,2) DEFAULT NULL,
  `currency` varchar(10) DEFAULT NULL,
  `payload_json` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tbl_popup`
--

DROP TABLE IF EXISTS `tbl_popup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_popup` (
  `id` int(11) NOT NULL,
  `image` text NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tbl_rating`
--

DROP TABLE IF EXISTS `tbl_rating`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_rating` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL DEFAULT 0,
  `product_type` varchar(32) NOT NULL DEFAULT 'product' COMMENT 'product|stationery|uniform|legacy',
  `prod_name` varchar(500) DEFAULT NULL,
  `cust_name` varchar(255) NOT NULL,
  `cust_email` varchar(255) DEFAULT NULL,
  `cust_city` varchar(128) DEFAULT NULL,
  `cust_phone` varchar(50) DEFAULT NULL,
  `user_id` int(11) DEFAULT 0,
  `order_id` int(11) DEFAULT 0,
  `avatar` varchar(500) DEFAULT NULL,
  `rating` decimal(2,1) NOT NULL DEFAULT 5.0,
  `rating_title` varchar(255) DEFAULT NULL,
  `rating_desc` text NOT NULL,
  `rating_date` date NOT NULL,
  `rating_time` time NOT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT 0,
  `is_global` tinyint(1) NOT NULL DEFAULT 0,
  `status` varchar(32) NOT NULL DEFAULT 'approved' COMMENT 'approved|pending|rejected',
  `display_status` tinyint(1) NOT NULL DEFAULT 1,
  `helpful_up` int(11) NOT NULL DEFAULT 0,
  `helpful_down` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_product` (`product_type`,`product_id`,`display_status`),
  KEY `idx_global` (`is_global`,`display_status`),
  KEY `idx_status` (`status`),
  KEY `idx_date` (`rating_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tbl_rating_images`
--

DROP TABLE IF EXISTS `tbl_rating_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_rating_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `parent_id` int(11) NOT NULL,
  `image` varchar(500) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_parent` (`parent_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tbl_review_settings`
--

DROP TABLE IF EXISTS `tbl_review_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_review_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) NOT NULL DEFAULT 0,
  `widget_layout` enum('carousel','grid','list') NOT NULL DEFAULT 'carousel',
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_vendor` (`vendor_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tbl_settings`
--

DROP TABLE IF EXISTS `tbl_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_settings` (
  `id` int(11) NOT NULL,
  `app_order_email` varchar(150) NOT NULL,
  `app_name` varchar(255) NOT NULL,
  `app_email` varchar(150) NOT NULL,
  `app_logo` varchar(255) NOT NULL,
  `web_favicon` varchar(150) NOT NULL,
  `app_author` varchar(255) NOT NULL,
  `app_contact` varchar(255) NOT NULL,
  `app_website` varchar(255) NOT NULL,
  `app_description` text NOT NULL,
  `app_developed_by` varchar(255) NOT NULL,
  `facebook_url` text NOT NULL,
  `twitter_url` text NOT NULL,
  `youtube_url` text NOT NULL,
  `instagram_url` text NOT NULL,
  `app_privacy_policy` text NOT NULL,
  `app_currency_code` varchar(30) NOT NULL,
  `app_currency_html_code` text NOT NULL,
  `cod_status` varchar(30) NOT NULL DEFAULT 'true',
  `paypal_status` varchar(30) NOT NULL DEFAULT 'true',
  `paypal_mode` varchar(10) NOT NULL,
  `paypal_client_id` text NOT NULL,
  `paypal_secret_key` text NOT NULL,
  `stripe_status` varchar(30) NOT NULL DEFAULT 'false',
  `stripe_key` text NOT NULL,
  `stripe_secret` text NOT NULL,
  `razorpay_status` varchar(20) NOT NULL DEFAULT 'false',
  `razorpay_key` text NOT NULL,
  `razorpay_secret` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tbl_status_title`
--

DROP TABLE IF EXISTS `tbl_status_title`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_status_title` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `pickup` varchar(50) DEFAULT NULL,
  `msg` varchar(100) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tbl_transaction`
--

DROP TABLE IF EXISTS `tbl_transaction`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_transaction` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `order_id` int(11) NOT NULL,
  `order_unique_id` text NOT NULL,
  `gateway` varchar(30) NOT NULL,
  `payment_amt` varchar(50) NOT NULL,
  `payment_id` varchar(255) NOT NULL,
  `razorpay_order_id` varchar(255) NOT NULL DEFAULT '0',
  `date` datetime DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`,`order_id`,`payment_id`,`razorpay_order_id`,`date`,`status`)
) ENGINE=InnoDB AUTO_INCREMENT=1635 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tbl_user_concerns`
--

DROP TABLE IF EXISTS `tbl_user_concerns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tbl_user_concerns` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `concern_type` enum('order_status','delivery','product','payment','other') DEFAULT 'other',
  `message` text NOT NULL,
  `contact_preference` enum('phone','email','whatsapp') DEFAULT 'phone',
  `status` enum('pending','in_progress','resolved') DEFAULT 'pending',
  `admin_response` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `order_id` (`order_id`),
  KEY `status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=60 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `temp_user`
--

DROP TABLE IF EXISTS `temp_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `temp_user` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_name` varchar(255) DEFAULT NULL,
  `user_email` varchar(255) DEFAULT NULL,
  `user_phone` varchar(15) NOT NULL,
  `otp` varchar(10) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_phone` (`user_phone`)
) ENGINE=InnoDB AUTO_INCREMENT=1949 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `job_title` varchar(150) NOT NULL,
  `rating` varchar(20) NOT NULL,
  `profile_image` varchar(250) NOT NULL,
  `description` longtext DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(255) DEFAULT NULL,
  `firm_name` varchar(250) DEFAULT NULL,
  `email` varchar(255) DEFAULT 'name@domain.com',
  `google_auth_id` text DEFAULT NULL,
  `phone_number` varchar(50) DEFAULT NULL,
  `dial_code` varchar(10) DEFAULT '+91',
  `country_code` varchar(2) DEFAULT 'IN',
  `password` varchar(255) DEFAULT NULL,
  `last_password` varchar(200) DEFAULT NULL,
  `otp` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `token` text DEFAULT NULL,
  `web_token` text DEFAULT NULL,
  `fcm_token` text DEFAULT NULL,
  `last_login` varchar(10) DEFAULT NULL,
  `last_login_date` varchar(30) DEFAULT NULL,
  `agent` varchar(10) NOT NULL DEFAULT 'web',
  `auth_token` text DEFAULT NULL,
  `order_series` varchar(100) DEFAULT NULL,
  `invoice_series` varchar(100) DEFAULT NULL,
  `slot_series` varchar(100) DEFAULT NULL,
  `vendor_id` int(11) NOT NULL DEFAULT 0,
  `role` varchar(20) DEFAULT 'member',
  `slug` varchar(255) DEFAULT NULL,
  `logo` varchar(100) DEFAULT NULL,
  `email_status` tinyint(1) DEFAULT 0,
  `approve` tinyint(1) DEFAULT 0,
  `approve_by` varchar(100) DEFAULT NULL,
  `approve_date` datetime DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `banned` tinyint(1) DEFAULT 0,
  `updated_date` datetime DEFAULT NULL,
  `access_manager` longtext DEFAULT NULL,
  `is_cod` tinyint(1) NOT NULL DEFAULT 1,
  `is_cod_free` tinyint(1) NOT NULL DEFAULT 0,
  `cod_amt` decimal(16,2) DEFAULT NULL,
  `wallet_amount` decimal(16,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1490 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `velocity_pincode`
--

DROP TABLE IF EXISTS `velocity_pincode`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `velocity_pincode` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `pincode` varchar(10) DEFAULT NULL,
  `area` varchar(60) DEFAULT NULL,
  `state` varchar(60) DEFAULT NULL,
  `parcel` varchar(10) DEFAULT NULL,
  `ecommerce` varchar(10) DEFAULT NULL,
  `cod` varchar(10) DEFAULT NULL,
  `pickup` varchar(10) DEFAULT NULL,
  `oda` varchar(10) DEFAULT NULL,
  `air_ndd` varchar(30) DEFAULT NULL,
  `surface_ndd` varchar(30) DEFAULT NULL,
  `tat_hub` varchar(30) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6121 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `vendor_feature_subcategories`
--

DROP TABLE IF EXISTS `vendor_feature_subcategories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vendor_feature_subcategories` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `feature_id` int(11) unsigned NOT NULL,
  `subcategory_id` int(11) unsigned NOT NULL,
  `subcategory_slug` varchar(255) NOT NULL,
  `subcategory_name` varchar(255) NOT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `synced_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_subcategory` (`feature_id`,`subcategory_id`),
  KEY `idx_feature_id` (`feature_id`),
  KEY `idx_is_enabled` (`is_enabled`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `vendor_features`
--

DROP TABLE IF EXISTS `vendor_features`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vendor_features` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `feature_id` int(11) unsigned NOT NULL COMMENT 'Reference to erp_features.id in master',
  `feature_slug` varchar(255) NOT NULL COMMENT 'Feature identifier for quick lookup',
  `feature_name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL COMMENT 'Vendor-uploaded image for this feature',
  `is_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `has_variations` tinyint(1) NOT NULL DEFAULT 0,
  `has_size` tinyint(1) NOT NULL DEFAULT 0,
  `has_colour` tinyint(1) NOT NULL DEFAULT 0,
  `synced_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp() COMMENT 'Last update timestamp for image',
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_feature_slug` (`feature_slug`),
  KEY `idx_feature_id` (`feature_id`),
  KEY `idx_is_enabled` (`is_enabled`),
  KEY `idx_image` (`image`)
) ENGINE=InnoDB AUTO_INCREMENT=622 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `vendor_staff`
--

DROP TABLE IF EXISTS `vendor_staff_warehouses`;
DROP TABLE IF EXISTS `vendor_staff_permissions`;
DROP TABLE IF EXISTS `vendor_staff`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vendor_staff` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL COMMENT 'SHA1 hash (matches vendor auth)',
  `status` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=active, 0=inactive',
  `app_only` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1=POS app login only; web ERP blocked',
  `app_counter_type` varchar(16) DEFAULT NULL COMMENT 'store|stall|school — POS stock source type',
  `app_school_id` int(11) unsigned DEFAULT NULL COMMENT 'School id when app_counter_type=school',
  `is_owner` tinyint(1) NOT NULL DEFAULT 0 COMMENT 'Reserved; owner uses erp_clients login',
  `last_login` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_vendor_staff_username` (`username`),
  KEY `idx_vendor_staff_email` (`email`),
  KEY `idx_vendor_staff_status` (`status`),
  KEY `idx_vendor_staff_app_only` (`app_only`),
  KEY `idx_vendor_staff_app_school` (`app_school_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Vendor panel staff users (per-tenant)';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `vendor_staff_permissions`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vendor_staff_permissions` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `staff_id` int(11) unsigned NOT NULL,
  `module_key` varchar(64) NOT NULL COMMENT 'Module permission key (orders, products, stock_management, ...)',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_staff_module` (`staff_id`,`module_key`),
  KEY `idx_staff_id` (`staff_id`),
  KEY `idx_module_key` (`module_key`),
  CONSTRAINT `fk_vendor_staff_permissions_staff` FOREIGN KEY (`staff_id`) REFERENCES `vendor_staff` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Staff module access (checkbox permissions)';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `vendor_staff_warehouses`
--

/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vendor_staff_warehouses` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `staff_id` int(11) unsigned NOT NULL,
  `warehouse_id` int(10) unsigned NOT NULL COMMENT 'erp_purchase_warehouses.id',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_staff_warehouse` (`staff_id`,`warehouse_id`),
  KEY `idx_staff_id` (`staff_id`),
  KEY `idx_warehouse_id` (`warehouse_id`),
  CONSTRAINT `fk_vendor_staff_warehouses_staff` FOREIGN KEY (`staff_id`) REFERENCES `vendor_staff` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Staff warehouse assignments (stored for future hard-restrict)';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `vendor_shipping_label`
--

DROP TABLE IF EXISTS `vendor_shipping_label`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vendor_shipping_label` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) NOT NULL COMMENT 'Vendor ID',
  `process_slot` varchar(150) DEFAULT NULL COMMENT 'Process slot number',
  `slot_no` varchar(150) NOT NULL COMMENT 'Shipping slot number (order_unique_id)',
  `ctype` enum('direct','bigship','') DEFAULT 'direct' COMMENT 'Courier type',
  `barcode_url` varchar(500) DEFAULT NULL COMMENT 'Relative path to barcode image',
  `barcode_awb_url` varchar(500) DEFAULT NULL COMMENT 'Relative path to AWB barcode image',
  `label_url` varchar(500) DEFAULT NULL COMMENT 'Relative path to shipping label PDF',
  `awb_number` varchar(100) DEFAULT NULL COMMENT 'AWB tracking number',
  `shipment_provider` varchar(100) DEFAULT NULL COMMENT 'Shipment provider name',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_slot_no` (`slot_no`),
  KEY `idx_vendor_id` (`vendor_id`),
  KEY `idx_process_slot` (`process_slot`)
) ENGINE=InnoDB AUTO_INCREMENT=1033 DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='Vendor shipping labels and barcodes';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `vendor_site_settings`
--

DROP TABLE IF EXISTS `vendor_site_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vendor_site_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `vendor_id` int(11) NOT NULL COMMENT 'Vendor ID (each vendor has their own database)',
  `site_title` varchar(255) DEFAULT NULL,
  `site_description` text DEFAULT NULL,
  `logo_path` varchar(500) DEFAULT NULL,
  `favicon_path` varchar(500) DEFAULT NULL,
  `primary_color` varchar(7) DEFAULT '#116B31',
  `secondary_color` varchar(7) DEFAULT '#ffffff',
  `accent_color` varchar(7) DEFAULT '#28a745',
  `header_bg_color` varchar(7) DEFAULT '#ffffff',
  `footer_bg_color` varchar(7) DEFAULT '#f8f9fa',
  `text_primary_color` varchar(7) DEFAULT '#333333',
  `text_secondary_color` varchar(7) DEFAULT '#666666',
  `link_color` varchar(7) DEFAULT '#116B31',
  `link_hover_color` varchar(7) DEFAULT '#0d5a26',
  `button_primary_bg` varchar(7) DEFAULT '#116B31',
  `button_primary_text` varchar(7) DEFAULT '#ffffff',
  `button_secondary_bg` varchar(7) DEFAULT '#6c757d',
  `button_secondary_text` varchar(7) DEFAULT '#ffffff',
  `modal_bg_gradient_start` varchar(7) DEFAULT '#116B31' COMMENT 'Modal background gradient start color',
  `modal_bg_gradient_end` varchar(7) DEFAULT '#28a745' COMMENT 'Modal background gradient end color',
  `modal_button_bg` varchar(7) DEFAULT '#ffffff' COMMENT 'Modal button background color',
  `modal_button_text` varchar(7) DEFAULT '#116B31' COMMENT 'Modal button text color',
  `since_text` varchar(255) DEFAULT 'SINCE 1952' COMMENT 'Since text displayed in modal',
  `shipping_charge` decimal(10,2) NOT NULL DEFAULT 60.00,
  `custom_css` text DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL COMMENT 'Custom meta title for SEO',
  `meta_keywords` text DEFAULT NULL COMMENT 'Custom meta keywords for SEO',
  `meta_description` text DEFAULT NULL COMMENT 'Custom meta description for SEO',
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `banner_image` varchar(500) DEFAULT NULL,
  `po_terms` text DEFAULT NULL,
  `po_declaration` text DEFAULT NULL,
  `po_signature_path` varchar(500) DEFAULT NULL,
  `order_prefix` varchar(20) DEFAULT NULL,
  `invoice_prefix` varchar(20) DEFAULT 'INV',
  `invoice_reset_month` tinyint(2) unsigned NOT NULL DEFAULT 4,
  `invoice_reset_month_locked` tinyint(1) unsigned NOT NULL DEFAULT 0,
  `accounting_start_period` varchar(16) DEFAULT NULL,
  `pos_order_prefix` varchar(20) DEFAULT NULL,
  `pos_invoice_prefix` varchar(20) DEFAULT NULL,
  `delivery_state_name` varchar(100) DEFAULT NULL,
  `delivery_city_name` varchar(100) DEFAULT NULL,
  `delivery_pincode` varchar(100) DEFAULT NULL,
  `receipt_print_json` text DEFAULT NULL,
  `allow_order_cancel` tinyint(1) unsigned NOT NULL DEFAULT 0,
  `allow_paid_order_cancel` tinyint(1) unsigned NOT NULL DEFAULT 0,
  `allow_paid_order_refund` tinyint(1) unsigned NOT NULL DEFAULT 0,
  `cancel_policy_note` varchar(500) DEFAULT NULL,
  `store_pickup_address` text DEFAULT NULL,
  `store_pickup_pincode` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_vendor` (`vendor_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `vendor_number_series`
-- Locked counters for order/invoice numbers (shared or POS-specific prefixes).
--

DROP TABLE IF EXISTS `vendor_number_series`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vendor_number_series` (
  `series_key` varchar(80) NOT NULL,
  `last_seq` int(10) unsigned NOT NULL DEFAULT 0,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`series_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Table structure for table `vendor_year_rollovers`
-- Tracks year-end carry-forward wizard completion per accounting period.
--

DROP TABLE IF EXISTS `vendor_year_rollovers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vendor_year_rollovers` (
  `period_key` varchar(16) NOT NULL,
  `source_period_key` varchar(16) DEFAULT NULL,
  `status` enum('pending','completed','skipped') NOT NULL DEFAULT 'pending',
  `summary_json` text DEFAULT NULL,
  `completed_by` int(10) unsigned DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  PRIMARY KEY (`period_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `warehouses`
--

DROP TABLE IF EXISTS `warehouses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `warehouses` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `address` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping routines for database 'erp_client_kirtibookin'
--
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
/*!50003 DROP FUNCTION IF EXISTS `is_feature_enabled` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`erp_master_dbz`@`localhost` FUNCTION `is_feature_enabled`(`p_feature_slug` VARCHAR(255)) RETURNS tinyint(1)
    READS SQL DATA
    DETERMINISTIC
BEGIN
    DECLARE v_enabled TINYINT(1) DEFAULT 0;
    SELECT is_enabled INTO v_enabled 
    FROM vendor_features 
    WHERE feature_slug = p_feature_slug AND is_enabled = 1
    LIMIT 1;
    RETURN IFNULL(v_enabled, 0);
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `check_feature_enabled` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`erp_master_dbz`@`localhost` PROCEDURE `check_feature_enabled`(IN `p_feature_slug` VARCHAR(255))
BEGIN
    SELECT is_enabled FROM vendor_features 
    WHERE feature_slug = p_feature_slug AND is_enabled = 1
    LIMIT 1;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'NO_AUTO_VALUE_ON_ZERO' */ ;
/*!50003 DROP PROCEDURE IF EXISTS `check_subcategory_enabled` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
DELIMITER ;;
CREATE DEFINER=`erp_master_dbz`@`localhost` PROCEDURE `check_subcategory_enabled`(IN `p_feature_id` INT(11) UNSIGNED, IN `p_subcategory_slug` VARCHAR(255))
BEGIN
    SELECT is_enabled FROM vendor_feature_subcategories 
    WHERE feature_id = p_feature_id 
    AND subcategory_slug = p_subcategory_slug 
    AND is_enabled = 1
    LIMIT 1;
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-07 17:30:14
