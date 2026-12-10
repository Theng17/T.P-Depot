-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: db_construction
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
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admins` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `admin_code` varchar(50) NOT NULL,
  `access_level` enum('super','normal') NOT NULL DEFAULT 'normal',
  `department` varchar(100) DEFAULT NULL,
  `can_write_off` tinyint(1) NOT NULL DEFAULT 0,
  `can_set_credit` tinyint(1) NOT NULL DEFAULT 1,
  `hired_date` date DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admins_user_id_unique` (`user_id`),
  UNIQUE KEY `admins_admin_code_unique` (`admin_code`),
  CONSTRAINT `admins_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admins`
--

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cashiers`
--

DROP TABLE IF EXISTS `cashiers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cashiers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `cashier_code` varchar(50) NOT NULL,
  `pos_terminal` varchar(50) DEFAULT NULL,
  `shift` enum('morning','evening','full') NOT NULL DEFAULT 'full',
  `commission_rate` decimal(5,2) NOT NULL DEFAULT 0.00,
  `daily_sale_target` decimal(10,2) NOT NULL DEFAULT 0.00,
  `can_discount` tinyint(1) NOT NULL DEFAULT 0,
  `max_discount_pct` decimal(5,2) NOT NULL DEFAULT 0.00,
  `hired_date` date DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cashiers_user_id_unique` (`user_id`),
  UNIQUE KEY `cashiers_cashier_code_unique` (`cashier_code`),
  CONSTRAINT `cashiers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cashiers`
--

LOCK TABLES `cashiers` WRITE;
/*!40000 ALTER TABLE `cashiers` DISABLE KEYS */;
INSERT INTO `cashiers` VALUES (4,1,'CASH-001',NULL,'full',0.00,0.00,0,0.00,NULL,NULL,'2026-06-28 20:38:16','2026-06-28 20:38:16'),(5,4,'CASH-004',NULL,'full',0.00,0.00,0,0.00,NULL,NULL,'2026-07-03 07:03:28','2026-07-03 07:03:28');
/*!40000 ALTER TABLE `cashiers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Cement',NULL,'2026-06-24 23:58:25','2026-06-24 23:58:25'),(2,'Steel Rebars',NULL,'2026-06-24 23:58:25','2026-06-24 23:58:25'),(3,'Bricks & Blocks',NULL,'2026-06-24 23:58:25','2026-06-24 23:58:25'),(4,'Plumbing',NULL,'2026-06-24 23:58:25','2026-06-24 23:58:25'),(5,'Lumber',NULL,'2026-06-24 23:58:25','2026-06-24 23:58:25'),(6,'PVC','ទុយោជ័រ','2026-07-07 14:35:27','2026-07-07 14:35:27'),(7,'បាវ','ប្រភេទស៊ីម៉ង់','2026-07-09 16:44:22','2026-07-09 16:44:22'),(8,'ស៊ីម៉ង់',NULL,'2026-07-09 16:45:44','2026-07-09 16:45:44');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customer_type`
--

DROP TABLE IF EXISTS `customer_type`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customer_type` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `discount_pct` decimal(5,2) NOT NULL DEFAULT 0.00,
  `default_credit_limit` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_type`
--

LOCK TABLES `customer_type` WRITE;
/*!40000 ALTER TABLE `customer_type` DISABLE KEYS */;
INSERT INTO `customer_type` VALUES (1,'Retail',0.00,0.00,'2026-06-29 22:06:08','2026-06-29 22:06:08'),(2,'Contractor',5.00,0.00,'2026-06-29 22:06:08','2026-06-29 22:06:08');
/*!40000 ALTER TABLE `customer_type` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customer_type_and_tax_tables`
--

DROP TABLE IF EXISTS `customer_type_and_tax_tables`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customer_type_and_tax_tables` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customer_type_and_tax_tables`
--

LOCK TABLES `customer_type_and_tax_tables` WRITE;
/*!40000 ALTER TABLE `customer_type_and_tax_tables` DISABLE KEYS */;
/*!40000 ALTER TABLE `customer_type_and_tax_tables` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `customer_type_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `credit_limit` decimal(10,2) NOT NULL DEFAULT 0.00,
  `last_payment_date` datetime DEFAULT NULL,
  `total_purchased` decimal(10,2) NOT NULL DEFAULT 0.00,
  `debt_status` enum('good','warning','overdue','blacklist') NOT NULL DEFAULT 'good',
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `customers_debt_status_index` (`debt_status`),
  KEY `customers_customer_type_id_foreign` (`customer_type_id`),
  CONSTRAINT `customers_customer_type_id_foreign` FOREIGN KEY (`customer_type_id`) REFERENCES `customer_type` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customers`
--

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
INSERT INTO `customers` VALUES (5,2,'Ravy','09876543',NULL,830.72,2000.00,'2026-12-06 16:06:35',0.00,'good',NULL,'2026-06-29 15:29:10','2026-12-06 09:25:15'),(6,2,'dfv','s',NULL,1043.02,2222.00,'2026-12-06 16:07:37',0.00,'good',NULL,'2026-06-29 15:34:41','2026-12-06 09:33:17'),(7,1,'Soem Chantheng','67 365 531','Kompong kdei',0.00,5000.00,'2026-12-06 16:08:03',0.00,'good',NULL,'2026-07-09 15:14:25','2026-12-06 09:08:03');
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `debts`
--

DROP TABLE IF EXISTS `debts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `debts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `debt_code` varchar(50) NOT NULL,
  `debtor_type` varchar(50) NOT NULL,
  `debtor_id` bigint(20) unsigned NOT NULL,
  `sale_id` bigint(20) unsigned DEFAULT NULL,
  `purchase_id` bigint(20) unsigned DEFAULT NULL,
  `direction` enum('receivable','payable') NOT NULL,
  `original_amount` decimal(10,2) NOT NULL,
  `paid_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `remaining_amount` decimal(10,2) NOT NULL,
  `due_date` date NOT NULL,
  `aging_days` int(11) NOT NULL DEFAULT 0,
  `aging_bucket` enum('current','0-30','31-60','61-90','90+') NOT NULL DEFAULT 'current',
  `status` enum('active','partial','paid','overdue','written_off') NOT NULL DEFAULT 'active',
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `debts_debt_code_unique` (`debt_code`),
  KEY `debts_sale_id_foreign` (`sale_id`),
  KEY `debts_purchase_id_foreign` (`purchase_id`),
  KEY `debts_debtor_type_debtor_id_index` (`debtor_type`,`debtor_id`),
  KEY `debts_status_index` (`status`),
  KEY `debts_aging_bucket_index` (`aging_bucket`),
  KEY `debts_direction_index` (`direction`),
  KEY `debts_due_date_index` (`due_date`),
  CONSTRAINT `debts_purchase_id_foreign` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`),
  CONSTRAINT `debts_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `debts`
--

LOCK TABLES `debts` WRITE;
/*!40000 ALTER TABLE `debts` DISABLE KEYS */;
INSERT INTO `debts` VALUES (1,'DEBT-0001','App\\Models\\Customer',2,2,NULL,'receivable',75.00,130.00,20.00,'2026-08-30',0,'current','partial',NULL,'2026-06-28 23:09:45','2026-06-29 12:31:47'),(2,'DEBT-0002','App\\Models\\Customer',2,4,NULL,'receivable',28.80,28.80,28.80,'2026-07-29',0,'current','active',NULL,'2026-06-29 04:34:32','2026-06-29 04:34:32'),(3,'DEBT-0003','App\\Models\\Customer',1,5,NULL,'receivable',540.00,540.00,540.00,'2026-07-29',0,'current','active',NULL,'2026-06-29 04:38:49','2026-06-29 04:38:49'),(4,'DEBT-0004','App\\Models\\Customer',1,6,NULL,'receivable',30.62,30.63,30.62,'2026-08-29',0,'current','active',NULL,'2026-06-29 07:03:08','2026-06-29 07:03:08'),(5,'DEBT-0005','App\\Models\\Customer',3,7,NULL,'receivable',437.50,437.50,437.50,'2026-08-29',0,'current','active',NULL,'2026-06-29 07:29:27','2026-06-29 07:29:27'),(6,'DEBT-0006','App\\Models\\Customer',1,8,NULL,'receivable',350.00,700.00,0.00,'2026-08-29',0,'current','paid',NULL,'2026-06-29 09:10:08','2026-06-29 09:11:01'),(7,'DEBT-0007','App\\Models\\Customer',1,9,NULL,'receivable',2400.00,2400.00,2400.00,'2026-08-29',0,'current','active',NULL,'2026-06-29 09:12:38','2026-06-29 09:12:38'),(8,'DEBT-0008','App\\Models\\Customer',1,11,NULL,'receivable',9.12,9.13,9.12,'2026-08-29',0,'current','active',NULL,'2026-06-29 09:46:58','2026-06-29 09:46:58'),(9,'DEBT-0009','App\\Models\\Customer',1,12,NULL,'receivable',1.62,3.25,0.00,'2026-08-04',0,'current','paid',NULL,'2026-06-29 12:25:33','2026-06-29 12:31:09'),(10,'DEBT-0010','App\\Models\\Customer',1,13,NULL,'receivable',1.30,2.60,0.00,'2026-07-04',0,'current','paid',NULL,'2026-06-29 12:27:23','2026-06-29 12:28:22'),(11,'DEBT-0011','App\\Models\\Customer',6,14,NULL,'receivable',1377.50,2755.00,0.00,'2026-07-29',0,'current','paid',NULL,'2026-06-29 15:36:13','2026-12-06 09:07:37'),(12,'DEBT-0012','App\\Models\\Customer',6,16,NULL,'receivable',49.87,99.75,0.00,'2026-08-06',0,'current','paid',NULL,'2026-07-07 14:10:16','2026-12-06 09:07:26'),(13,'DEBT-0013','App\\Models\\Customer',6,17,NULL,'receivable',92.67,185.34,0.00,'2026-08-06',0,'current','paid',NULL,'2026-07-07 14:13:07','2026-12-06 09:07:16'),(14,'DEBT-0014','App\\Models\\Customer',5,18,NULL,'receivable',106.45,212.89,0.00,'2026-08-07',0,'current','paid',NULL,'2026-07-08 03:34:13','2026-12-06 09:06:35'),(15,'DEBT-0015','App\\Models\\Customer',6,19,NULL,'receivable',97.37,194.75,0.00,'2026-08-08',0,'current','paid',NULL,'2026-07-09 09:53:14','2026-12-06 09:07:07'),(16,'DEBT-0016','App\\Models\\Customer',6,20,NULL,'receivable',57.00,114.00,0.00,'2026-07-11',0,'current','paid',NULL,'2026-07-09 09:53:56','2026-12-06 09:06:53'),(17,'DEBT-0017','App\\Models\\Customer',5,21,NULL,'receivable',8.75,23.75,0.00,'2026-08-08',0,'current','paid',NULL,'2026-07-09 15:26:40','2026-12-06 09:06:24'),(18,'DEBT-0018','App\\Models\\Customer',7,22,NULL,'receivable',475.00,950.00,0.00,'2026-07-15',0,'current','paid',NULL,'2026-07-14 03:49:53','2026-12-06 09:08:03'),(19,'DEBT-0019','App\\Models\\Customer',7,23,NULL,'receivable',1494.20,2988.40,0.00,'2026-07-15',0,'current','paid',NULL,'2026-07-14 09:48:03','2026-12-06 09:07:55'),(20,'DEBT-0020','App\\Models\\Customer',7,24,NULL,'receivable',338.00,676.00,0.00,'2026-07-15',0,'current','paid',NULL,'2026-07-14 09:48:47','2026-12-06 09:07:47'),(22,'DEBT-0021','App\\Models\\Supplier',2,NULL,2,'payable',330.00,330.00,0.00,'2026-12-31',0,'current','paid',NULL,'2026-12-01 02:00:05','2026-12-01 02:02:54'),(23,'DEBT-0023','App\\Models\\Supplier',2,NULL,3,'payable',150.00,150.00,0.00,'2026-12-31',0,'current','paid',NULL,'2026-12-01 02:02:04','2026-12-06 09:43:29'),(24,'DEBT-0024','App\\Models\\Customer',5,26,NULL,'receivable',830.72,830.73,830.72,'2027-01-05',0,'current','active',NULL,'2026-12-06 09:25:15','2026-12-06 09:25:15'),(25,'DEBT-0025','App\\Models\\Customer',6,27,NULL,'receivable',1043.02,1043.03,1043.02,'2027-01-20',0,'current','active',NULL,'2026-12-06 09:33:17','2026-12-06 09:33:17');
/*!40000 ALTER TABLE `debts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_06_25_041909_create_admins_table',1),(5,'2026_06_25_041957_create_stock_keepers_table',1),(6,'2026_06_25_042016_create_cashiers_table',1),(7,'2026_06_25_042034_create_categories_products_table',1),(8,'2026_06_25_042051_create_customers_suppliers_table',1),(9,'2026_06_25_042105_create_purchases_table',1),(10,'2026_06_25_042119_create_sales_table',1),(11,'2026_06_25_042130_create_debts_table',1),(12,'2026_06_25_042141_create_payments_table',1),(13,'2026_06_25_084233_create_stock_movements_table',2),(14,'2026_06_27_152841_create_customer_type_and_tax_tables',3),(15,'2026_06_27_152842_add_foreign_keys_to_customers_sales_users',3),(16,'2026_07_03_000000_change_seller_to_cashier_in_users_role',4),(17,'2026_07_07_222027_add_avatar_to_users_table',5),(18,'2026_07_09_170102_add_lockout_fields_to_users_table',6),(19,'2026_12_06_141524_change_payment_method_enum_to_cash_bank',7),(20,'2026_12_06_174025_make_debt_id_nullable_on_payments',8);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
INSERT INTO `password_reset_tokens` VALUES ('toutphirum168@gmail.com','$2y$12$ahhq9t0BXq23Vv.Hb4GoSuJY7mwLZ480N8JsnP.KVBi2hsejAEmdG','2026-12-06 12:13:05');
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `debt_id` bigint(20) unsigned DEFAULT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `reference_no` varchar(50) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `direction` enum('in','out') NOT NULL,
  `payment_method` enum('cash','bank') NOT NULL DEFAULT 'cash',
  `payment_date` datetime NOT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_reference_no_unique` (`reference_no`),
  KEY `payments_user_id_foreign` (`user_id`),
  KEY `payments_payment_date_index` (`payment_date`),
  KEY `payments_debt_id_index` (`debt_id`),
  CONSTRAINT `payments_debt_id_foreign` FOREIGN KEY (`debt_id`) REFERENCES `debts` (`id`),
  CONSTRAINT `payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,1,1,'PAY-0001',75.00,'in','cash','2026-06-29 06:09:45',NULL,'2026-06-28 23:09:45','2026-06-28 23:09:45'),(2,2,1,'PAY-0002',28.80,'in','cash','2026-06-29 11:34:32',NULL,'2026-06-29 04:34:32','2026-06-29 04:34:32'),(3,3,1,'PAY-0003',540.00,'in','cash','2026-06-29 11:38:49',NULL,'2026-06-29 04:38:49','2026-06-29 04:38:49'),(4,4,1,'PAY-0004',30.63,'in','cash','2026-06-29 14:03:08',NULL,'2026-06-29 07:03:08','2026-06-29 07:03:08'),(5,5,1,'PAY-0005',437.50,'in','cash','2026-06-29 14:29:27',NULL,'2026-06-29 07:29:27','2026-06-29 07:29:27'),(6,6,1,'PAY-0006',350.00,'in','cash','2026-06-29 16:10:08',NULL,'2026-06-29 09:10:08','2026-06-29 09:10:08'),(7,6,1,'PAY-0007',350.00,'in','cash','2026-06-29 16:11:01',NULL,'2026-06-29 09:11:01','2026-06-29 09:11:01'),(8,7,1,'PAY-0008',2400.00,'in','cash','2026-06-29 16:12:38',NULL,'2026-06-29 09:12:38','2026-06-29 09:12:38'),(9,8,1,'PAY-0009',9.13,'in','cash','2026-06-29 16:46:58',NULL,'2026-06-29 09:46:58','2026-06-29 09:46:58'),(10,9,1,'PAY-0010',1.63,'in','cash','2026-06-29 19:25:33',NULL,'2026-06-29 12:25:33','2026-06-29 12:25:33'),(11,10,1,'PAY-0011',1.30,'in','cash','2026-06-29 19:27:23',NULL,'2026-06-29 12:27:23','2026-06-29 12:27:23'),(12,10,1,'PAY-0012',1.30,'in','cash','2026-06-29 19:28:22',NULL,'2026-06-29 12:28:22','2026-06-29 12:28:22'),(13,9,1,'PAY-0013',1.00,'in','cash','2026-06-29 19:30:27',NULL,'2026-06-29 12:30:27','2026-06-29 12:30:27'),(14,9,1,'PAY-0014',0.62,'in','cash','2026-06-29 19:31:09',NULL,'2026-06-29 12:31:09','2026-06-29 12:31:09'),(15,1,1,'PAY-0015',50.00,'in','cash','2026-06-29 19:31:26',NULL,'2026-06-29 12:31:26','2026-06-29 12:31:26'),(16,1,1,'PAY-0016',5.00,'in','cash','2026-06-29 19:31:47',NULL,'2026-06-29 12:31:47','2026-06-29 12:31:47'),(17,11,1,'PAY-0017',1377.50,'in','cash','2026-06-29 22:36:13',NULL,'2026-06-29 15:36:13','2026-06-29 15:36:13'),(18,11,1,'PAY-0018',1000.00,'in','cash','2026-07-01 08:22:22',NULL,'2026-07-01 01:22:22','2026-07-01 01:22:22'),(19,11,1,'PAY-0019',77.50,'in','cash','2026-07-01 08:32:59',NULL,'2026-07-01 01:32:59','2026-07-01 01:32:59'),(20,12,1,'PAY-0020',49.88,'in','cash','2026-07-07 21:10:16',NULL,'2026-07-07 14:10:16','2026-07-07 14:10:16'),(21,13,1,'PAY-0021',92.67,'in','cash','2026-07-07 21:13:07',NULL,'2026-07-07 14:13:07','2026-07-07 14:13:07'),(22,14,1,'PAY-0022',106.44,'in','cash','2026-07-08 10:34:13',NULL,'2026-07-08 03:34:13','2026-07-08 03:34:13'),(23,15,1,'PAY-0023',97.38,'in','cash','2026-07-09 16:53:14',NULL,'2026-07-09 09:53:14','2026-07-09 09:53:14'),(24,16,1,'PAY-0024',57.00,'in','cash','2026-07-09 16:53:56',NULL,'2026-07-09 09:53:56','2026-07-09 09:53:56'),(25,17,1,'PAY-0025',15.00,'in','cash','2026-07-09 22:26:40',NULL,'2026-07-09 15:26:40','2026-07-09 15:26:40'),(26,18,1,'PAY-0026',475.00,'in','cash','2026-07-14 10:49:53',NULL,'2026-07-14 03:49:53','2026-07-14 03:49:53'),(27,19,1,'PAY-0027',1494.20,'in','cash','2026-07-14 16:48:03',NULL,'2026-07-14 09:48:03','2026-07-14 09:48:03'),(28,20,1,'PAY-0028',338.00,'in','cash','2026-07-14 16:48:47',NULL,'2026-07-14 09:48:47','2026-07-14 09:48:47'),(31,22,1,'PAY-0029',330.00,'out','cash','2026-12-01 09:00:05',NULL,'2026-12-01 02:00:05','2026-12-01 02:00:05'),(32,23,1,'PAY-0032',150.00,'out','cash','2026-12-01 09:02:04',NULL,'2026-12-01 02:02:04','2026-12-01 02:02:04'),(33,22,1,'PAY-0033',330.00,'out','cash','2026-12-01 09:02:54',NULL,'2026-12-01 02:02:54','2026-12-01 02:02:54'),(34,23,1,'PAY-0034',100.00,'out','cash','2026-12-06 14:10:53',NULL,'2026-12-06 07:10:53','2026-12-06 07:10:53'),(35,17,1,'PAY-0035',8.75,'in','cash','2026-12-06 16:06:24',NULL,'2026-12-06 09:06:24','2026-12-06 09:06:24'),(36,14,1,'PAY-0036',106.45,'in','cash','2026-12-06 16:06:35',NULL,'2026-12-06 09:06:35','2026-12-06 09:06:35'),(37,16,1,'PAY-0037',57.00,'in','cash','2026-12-06 16:06:53',NULL,'2026-12-06 09:06:53','2026-12-06 09:06:53'),(38,15,1,'PAY-0038',97.37,'in','cash','2026-12-06 16:07:07',NULL,'2026-12-06 09:07:07','2026-12-06 09:07:07'),(39,13,1,'PAY-0039',92.67,'in','cash','2026-12-06 16:07:16',NULL,'2026-12-06 09:07:16','2026-12-06 09:07:16'),(40,12,1,'PAY-0040',49.87,'in','cash','2026-12-06 16:07:26',NULL,'2026-12-06 09:07:26','2026-12-06 09:07:26'),(41,11,1,'PAY-0041',300.00,'in','cash','2026-12-06 16:07:37',NULL,'2026-12-06 09:07:37','2026-12-06 09:07:37'),(42,20,1,'PAY-0042',338.00,'in','cash','2026-12-06 16:07:47',NULL,'2026-12-06 09:07:47','2026-12-06 09:07:47'),(43,19,1,'PAY-0043',1494.20,'in','cash','2026-12-06 16:07:55',NULL,'2026-12-06 09:07:55','2026-12-06 09:07:55'),(44,18,1,'PAY-0044',475.00,'in','cash','2026-12-06 16:08:03',NULL,'2026-12-06 09:08:03','2026-12-06 09:08:03'),(45,24,1,'PAY-0045',830.73,'in','cash','2026-12-06 16:25:15',NULL,'2026-12-06 09:25:15','2026-12-06 09:25:15'),(46,25,1,'PAY-0046',1043.03,'in','cash','2026-12-06 16:33:17',NULL,'2026-12-06 09:33:17','2026-12-06 09:33:17'),(47,23,1,'PAY-0047',50.00,'out','bank','2026-12-06 16:43:29',NULL,'2026-12-06 09:43:29','2026-12-06 09:43:29');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned NOT NULL,
  `code` varchar(50) DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `unit` varchar(30) NOT NULL,
  `cost_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `sell_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `stock_qty` int(11) NOT NULL DEFAULT 0,
  `stock_alert` int(11) NOT NULL DEFAULT 10,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_code_unique` (`code`),
  KEY `products_category_id_foreign` (`category_id`),
  KEY `products_name_index` (`name`),
  KEY `products_is_active_index` (`is_active`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,1,'CMT-425-001','Portland Cement (Grade 42.5)','Bags',10.00,12.50,436,100,NULL,1,'2026-06-24 23:58:25','2026-12-06 10:41:36'),(2,2,'STL-12M-089','Steel Rebar 12mm x 6m','Units',40.00,48.20,853,200,NULL,1,'2026-06-24 23:58:25','2026-12-06 09:33:17'),(3,3,'BRK-RED-500','Facing Bricks (Red)','Pcs',1.00,0.65,24953,1000,NULL,1,'2026-06-24 23:58:25','2026-12-06 09:33:17'),(4,4,'PVC-4IN-012','Industrial PVC Pipe 4\"','Units',18.00,24.99,252,50,NULL,1,'2026-06-24 23:58:25','2026-07-08 03:34:13'),(5,5,'WOD-2X4-08F','Structural Timber 2x4 (8ft)','Units',6.00,8.75,336,100,NULL,1,'2026-06-24 23:58:25','2026-12-06 09:25:15'),(6,3,'eeee','Stell','Bags',10.00,15.00,1998,10,NULL,1,'2026-06-25 05:24:44','2026-07-09 14:12:38'),(7,1,'E3F4','Sold Sand','20',5.00,13.00,199938,10,NULL,1,'2026-06-25 05:28:57','2026-12-06 09:25:15'),(9,2,'-47047D','ដែកគោល','តឹក',10.00,20.00,181,10,NULL,1,'2026-06-25 09:49:08','2026-12-06 09:25:15'),(11,4,'-41D4D8','ថ្នាំពេទ្យ','20000',30.00,50.00,5360,10,NULL,1,'2026-06-25 09:55:00','2026-12-06 09:33:17'),(12,3,'WW-096C31','ww','w',10.00,0.00,3332,10,NULL,1,'2026-06-25 10:10:56','2026-07-08 03:34:13'),(13,3,'-9E2731','ថ្នាំញៀន','កញ្ចប់',2.00,5.00,207,10,NULL,0,'2026-06-27 10:25:29','2026-09-14 11:05:49'),(14,1,'KCE-EC68CC','K-Cement','Pcs',9.00,12.00,230,20,NULL,1,'2026-06-29 04:36:46','2026-07-08 03:34:13'),(15,6,'2e2e','KAP','ដើម',2.00,5.00,9,10,NULL,1,'2026-07-07 14:36:50','2026-07-14 03:49:53'),(17,3,'E2E2','WE','pcs',3.00,5.00,22208,10,NULL,1,'2026-07-07 14:53:12','2026-12-06 09:33:17'),(19,3,'Ewwew','EEEW','Pcs',5.00,4.00,1976,10,'products/VSgeeMeYtImALDvIENuZEk30cVmYDugmEQlfl3SC.png',1,'2026-07-07 15:35:34','2026-12-06 09:33:17'),(20,3,'RT30','Toung','Pcs',2.00,6.00,1208,10,NULL,1,'2026-07-08 03:30:51','2026-12-06 09:25:15'),(21,4,'VVV','Plumbings','Bags',9.00,20.00,2040,10,NULL,1,'2026-07-08 03:31:21','2026-12-01 02:00:05'),(22,1,'BBB-9F01C5','K-Cement','Pcs',2.00,20.00,2000,10,NULL,1,'2026-07-08 03:32:25','2026-07-09 14:10:08'),(23,4,'FF-0873D8','FF','Pcs',2.00,5.00,2000,10,NULL,1,'2026-07-08 03:33:36','2026-07-08 03:33:36'),(25,8,'C2C2','ស៊ីម៉ង់អូដ្ខ','ប៉ាវ',5.00,10.00,2006,10,NULL,1,'2026-07-09 16:46:33','2026-12-06 09:25:15'),(26,2,'SEL-99F589','Sell_V','ដើម',10.00,15.00,284,10,'products/gcUR3QTptp5UUZO1xov4W8Q2vzHNJWCeQgEUyomY.jpg',1,'2026-12-01 08:48:58','2026-12-06 09:33:17');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchase_items`
--

DROP TABLE IF EXISTS `purchase_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `purchase_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `purchase_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `qty` int(11) NOT NULL,
  `cost_price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `purchase_items_purchase_id_foreign` (`purchase_id`),
  KEY `purchase_items_product_id_foreign` (`product_id`),
  CONSTRAINT `purchase_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  CONSTRAINT `purchase_items_purchase_id_foreign` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchase_items`
--

LOCK TABLES `purchase_items` WRITE;
/*!40000 ALTER TABLE `purchase_items` DISABLE KEYS */;
INSERT INTO `purchase_items` VALUES (2,2,21,40,9.00,360.00,'2026-12-01 02:00:05','2026-12-01 02:00:05'),(3,2,5,50,6.00,300.00,'2026-12-01 02:00:05','2026-12-01 02:00:05'),(4,3,1,20,10.00,200.00,'2026-12-01 02:02:04','2026-12-01 02:02:04'),(5,3,25,20,5.00,100.00,'2026-12-01 02:02:04','2026-12-01 02:02:04');
/*!40000 ALTER TABLE `purchase_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `purchases`
--

DROP TABLE IF EXISTS `purchases`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `purchases` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `reference_no` varchar(50) NOT NULL,
  `supplier_id` bigint(20) unsigned NOT NULL,
  `stock_keeper_id` bigint(20) unsigned NOT NULL,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `paid` decimal(10,2) NOT NULL DEFAULT 0.00,
  `debt` decimal(10,2) NOT NULL DEFAULT 0.00,
  `due_date` date DEFAULT NULL,
  `status` enum('pending','paid','partial') NOT NULL DEFAULT 'pending',
  `purchase_date` datetime NOT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `purchases_reference_no_unique` (`reference_no`),
  KEY `purchases_stock_keeper_id_foreign` (`stock_keeper_id`),
  KEY `purchases_purchase_date_index` (`purchase_date`),
  KEY `purchases_status_index` (`status`),
  KEY `purchases_supplier_id_index` (`supplier_id`),
  CONSTRAINT `purchases_stock_keeper_id_foreign` FOREIGN KEY (`stock_keeper_id`) REFERENCES `stock_keepers` (`id`),
  CONSTRAINT `purchases_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `purchases`
--

LOCK TABLES `purchases` WRITE;
/*!40000 ALTER TABLE `purchases` DISABLE KEYS */;
INSERT INTO `purchases` VALUES (2,'PO-0001',2,3,660.00,660.00,0.00,'2026-12-31','paid','2026-12-01 00:00:00',NULL,'2026-12-01 02:00:05','2026-12-01 02:02:54'),(3,'PO-0003',2,3,300.00,300.00,0.00,'2026-12-31','paid','2026-12-01 00:00:00',NULL,'2026-12-01 02:02:04','2026-12-06 09:43:29');
/*!40000 ALTER TABLE `purchases` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sale_items`
--

DROP TABLE IF EXISTS `sale_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sale_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `sale_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `qty` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `cost_price` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `sale_items_sale_id_foreign` (`sale_id`),
  KEY `sale_items_product_id_foreign` (`product_id`),
  CONSTRAINT `sale_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  CONSTRAINT `sale_items_sale_id_foreign` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=71 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sale_items`
--

LOCK TABLES `sale_items` WRITE;
/*!40000 ALTER TABLE `sale_items` DISABLE KEYS */;
INSERT INTO `sale_items` VALUES (1,1,3,5,0.65,1.00,3.25,'2026-06-28 23:08:13','2026-06-28 23:08:13'),(2,2,6,10,15.00,10.00,150.00,'2026-06-28 23:09:45','2026-06-28 23:09:45'),(3,3,6,1,15.00,10.00,15.00,'2026-06-28 23:11:40','2026-06-28 23:11:40'),(4,3,2,15,48.20,40.00,723.00,'2026-06-28 23:11:40','2026-06-28 23:11:40'),(5,4,2,1,48.20,40.00,48.20,'2026-06-29 04:34:32','2026-06-29 04:34:32'),(6,4,3,1,0.65,1.00,0.65,'2026-06-29 04:34:32','2026-06-29 04:34:32'),(7,4,5,1,8.75,6.00,8.75,'2026-06-29 04:34:32','2026-06-29 04:34:32'),(8,5,14,90,12.00,9.00,1080.00,'2026-06-29 04:38:49','2026-06-29 04:38:49'),(9,6,5,7,8.75,6.00,61.25,'2026-06-29 07:03:08','2026-06-29 07:03:08'),(10,7,1,30,12.50,10.00,375.00,'2026-06-29 07:29:27','2026-06-29 07:29:27'),(11,7,11,10,50.00,30.00,500.00,'2026-06-29 07:29:27','2026-06-29 07:29:27'),(12,8,11,14,50.00,30.00,700.00,'2026-06-29 09:10:08','2026-06-29 09:10:08'),(13,9,11,96,50.00,30.00,4800.00,'2026-06-29 09:12:38','2026-06-29 09:12:38'),(14,10,3,4,0.65,1.00,2.60,'2026-06-29 09:46:23','2026-06-29 09:46:23'),(15,11,6,1,15.00,10.00,15.00,'2026-06-29 09:46:58','2026-06-29 09:46:58'),(16,11,3,5,0.65,1.00,3.25,'2026-06-29 09:46:58','2026-06-29 09:46:58'),(17,12,3,5,0.65,1.00,3.25,'2026-06-29 12:25:33','2026-06-29 12:25:33'),(18,13,3,4,0.65,1.00,2.60,'2026-06-29 12:27:23','2026-06-29 12:27:23'),(19,14,11,58,50.00,30.00,2900.00,'2026-06-29 15:36:13','2026-06-29 15:36:13'),(20,15,3,1,0.65,1.00,0.65,'2026-07-01 01:32:24','2026-07-01 01:32:24'),(21,16,5,12,8.75,6.00,105.00,'2026-07-07 14:10:16','2026-07-07 14:10:16'),(22,17,4,1,24.99,18.00,24.99,'2026-07-07 14:13:07','2026-07-07 14:13:07'),(23,17,1,1,12.50,10.00,12.50,'2026-07-07 14:13:07','2026-07-07 14:13:07'),(24,17,2,1,48.20,40.00,48.20,'2026-07-07 14:13:07','2026-07-07 14:13:07'),(25,17,5,1,8.75,6.00,8.75,'2026-07-07 14:13:07','2026-07-07 14:13:07'),(26,17,3,1,0.65,1.00,0.65,'2026-07-07 14:13:07','2026-07-07 14:13:07'),(27,17,11,1,50.00,30.00,50.00,'2026-07-07 14:13:07','2026-07-07 14:13:07'),(28,17,9,1,20.00,10.00,20.00,'2026-07-07 14:13:07','2026-07-07 14:13:07'),(29,17,7,1,13.00,5.00,13.00,'2026-07-07 14:13:07','2026-07-07 14:13:07'),(30,17,13,1,5.00,2.00,5.00,'2026-07-07 14:13:07','2026-07-07 14:13:07'),(31,17,14,1,12.00,9.00,12.00,'2026-07-07 14:13:07','2026-07-07 14:13:07'),(32,18,1,1,12.50,10.00,12.50,'2026-07-08 03:34:13','2026-07-08 03:34:13'),(33,18,2,1,48.20,40.00,48.20,'2026-07-08 03:34:13','2026-07-08 03:34:13'),(34,18,3,1,0.65,1.00,0.65,'2026-07-08 03:34:13','2026-07-08 03:34:13'),(35,18,6,1,15.00,10.00,15.00,'2026-07-08 03:34:13','2026-07-08 03:34:13'),(36,18,5,1,8.75,6.00,8.75,'2026-07-08 03:34:13','2026-07-08 03:34:13'),(37,18,4,1,24.99,18.00,24.99,'2026-07-08 03:34:13','2026-07-08 03:34:13'),(38,18,7,1,13.00,5.00,13.00,'2026-07-08 03:34:13','2026-07-08 03:34:13'),(39,18,9,1,20.00,10.00,20.00,'2026-07-08 03:34:13','2026-07-08 03:34:13'),(40,18,11,1,50.00,30.00,50.00,'2026-07-08 03:34:13','2026-07-08 03:34:13'),(41,18,14,1,12.00,9.00,12.00,'2026-07-08 03:34:13','2026-07-08 03:34:13'),(42,18,13,1,5.00,2.00,5.00,'2026-07-08 03:34:13','2026-07-08 03:34:13'),(43,18,12,1,0.00,10.00,0.00,'2026-07-08 03:34:13','2026-07-08 03:34:13'),(44,18,15,1,5.00,2.00,5.00,'2026-07-08 03:34:13','2026-07-08 03:34:13'),(45,18,17,1,5.00,3.00,5.00,'2026-07-08 03:34:13','2026-07-08 03:34:13'),(46,18,19,1,4.00,2.00,4.00,'2026-07-08 03:34:13','2026-07-08 03:34:13'),(47,19,13,41,5.00,2.00,205.00,'2026-07-09 09:53:14','2026-07-09 09:53:14'),(48,20,9,6,20.00,10.00,120.00,'2026-07-09 09:53:56','2026-07-09 09:53:56'),(49,21,1,2,12.50,10.00,25.00,'2026-07-09 15:26:40','2026-07-09 15:26:40'),(50,22,15,190,5.00,2.00,950.00,'2026-07-14 03:49:53','2026-07-14 03:49:53'),(51,23,2,62,48.20,40.00,2988.40,'2026-07-14 09:48:03','2026-07-14 09:48:03'),(52,24,7,52,13.00,5.00,676.00,'2026-07-14 09:48:47','2026-07-14 09:48:47'),(55,26,2,20,48.20,40.00,964.00,'2026-12-06 09:25:15','2026-12-06 09:25:15'),(56,26,3,13,0.65,1.00,8.45,'2026-12-06 09:25:15','2026-12-06 09:25:15'),(57,26,7,8,13.00,5.00,104.00,'2026-12-06 09:25:15','2026-12-06 09:25:15'),(58,26,5,12,8.75,6.00,105.00,'2026-12-06 09:25:15','2026-12-06 09:25:15'),(59,26,9,11,20.00,10.00,220.00,'2026-12-06 09:25:15','2026-12-06 09:25:15'),(60,26,20,14,6.00,2.00,84.00,'2026-12-06 09:25:15','2026-12-06 09:25:15'),(61,26,25,14,10.00,5.00,140.00,'2026-12-06 09:25:15','2026-12-06 09:25:15'),(62,26,19,9,4.00,5.00,36.00,'2026-12-06 09:25:15','2026-12-06 09:25:15'),(63,27,2,20,48.20,40.00,964.00,'2026-12-06 09:33:17','2026-12-06 09:33:17'),(64,27,3,17,0.65,1.00,11.05,'2026-12-06 09:33:17','2026-12-06 09:33:17'),(65,27,17,13,5.00,3.00,65.00,'2026-12-06 09:33:17','2026-12-06 09:33:17'),(66,27,19,14,4.00,5.00,56.00,'2026-12-06 09:33:17','2026-12-06 09:33:17'),(67,27,26,16,15.00,10.00,240.00,'2026-12-06 09:33:17','2026-12-06 09:33:17'),(68,27,11,15,50.00,30.00,750.00,'2026-12-06 09:33:17','2026-12-06 09:33:17');
/*!40000 ALTER TABLE `sale_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sales`
--

DROP TABLE IF EXISTS `sales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sales` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `invoice_no` varchar(50) NOT NULL,
  `customer_id` bigint(20) unsigned NOT NULL,
  `cashier_id` bigint(20) unsigned NOT NULL,
  `tax_id` bigint(20) unsigned DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `paid` decimal(10,2) NOT NULL DEFAULT 0.00,
  `credit` decimal(10,2) NOT NULL DEFAULT 0.00,
  `change_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `due_date` date DEFAULT NULL,
  `is_written_off` tinyint(1) NOT NULL DEFAULT 0,
  `aging_bucket` varchar(20) NOT NULL DEFAULT 'current',
  `payment_method` enum('cash','credit','transfer') NOT NULL DEFAULT 'cash',
  `status` enum('completed','cancelled','refunded') NOT NULL DEFAULT 'completed',
  `sale_date` datetime NOT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sales_invoice_no_unique` (`invoice_no`),
  KEY `sales_customer_id_foreign` (`customer_id`),
  KEY `sales_sale_date_index` (`sale_date`),
  KEY `sales_cashier_id_sale_date_index` (`cashier_id`,`sale_date`),
  KEY `sales_status_index` (`status`),
  KEY `sales_tax_id_foreign` (`tax_id`),
  CONSTRAINT `sales_cashier_id_foreign` FOREIGN KEY (`cashier_id`) REFERENCES `cashiers` (`id`),
  CONSTRAINT `sales_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  CONSTRAINT `sales_tax_id_foreign` FOREIGN KEY (`tax_id`) REFERENCES `tax` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sales`
--

LOCK TABLES `sales` WRITE;
/*!40000 ALTER TABLE `sales` DISABLE KEYS */;
INSERT INTO `sales` VALUES (1,'INV-0001',2,4,NULL,3.25,0.00,3.25,3.25,0.00,0.00,NULL,0,'current','cash','completed','2026-06-29 06:08:13',NULL,'2026-06-28 23:08:13','2026-06-28 23:08:13'),(2,'INV-0002',2,4,NULL,150.00,0.00,150.00,130.00,20.00,0.00,'2026-08-30',0,'current','credit','completed','2026-06-29 06:09:45',NULL,'2026-06-28 23:09:45','2026-06-29 12:31:47'),(3,'INV-0003',1,4,NULL,738.00,0.00,738.00,738.00,0.00,0.00,NULL,0,'current','cash','completed','2026-06-29 06:11:40',NULL,'2026-06-28 23:11:40','2026-06-28 23:11:40'),(4,'INV-0004',2,4,NULL,57.60,0.00,57.60,28.80,28.80,0.00,'2026-07-29',0,'current','credit','completed','2026-06-29 11:34:32',NULL,'2026-06-29 04:34:32','2026-06-29 04:34:32'),(5,'INV-0005',1,4,NULL,1080.00,0.00,1080.00,540.00,540.00,0.00,'2026-07-29',0,'current','credit','completed','2026-06-29 11:38:49',NULL,'2026-06-29 04:38:49','2026-06-29 04:38:49'),(6,'INV-0006',1,4,NULL,61.25,0.00,61.25,30.63,30.62,0.00,'2026-08-29',0,'current','credit','completed','2026-06-29 14:03:08',NULL,'2026-06-29 07:03:08','2026-06-29 07:03:08'),(7,'INV-0007',3,4,NULL,875.00,0.00,875.00,437.50,437.50,0.00,'2026-08-29',0,'current','credit','completed','2026-06-29 14:29:27',NULL,'2026-06-29 07:29:27','2026-06-29 07:29:27'),(8,'INV-0008',1,4,NULL,700.00,0.00,700.00,700.00,0.00,0.00,'2026-08-29',0,'current','credit','completed','2026-06-29 16:10:08',NULL,'2026-06-29 09:10:08','2026-06-29 09:11:01'),(9,'INV-0009',1,4,NULL,4800.00,0.00,4800.00,2400.00,2400.00,0.00,'2026-08-29',0,'current','credit','completed','2026-06-29 16:12:38',NULL,'2026-06-29 09:12:38','2026-06-29 09:12:38'),(10,'INV-0010',1,4,NULL,2.60,0.00,2.60,2.60,0.00,0.00,NULL,0,'current','cash','completed','2026-06-29 16:46:23',NULL,'2026-06-29 09:46:23','2026-06-29 09:46:23'),(11,'INV-0011',1,4,NULL,18.25,0.00,18.25,9.13,9.12,0.00,'2026-08-29',0,'current','credit','completed','2026-06-29 16:46:58',NULL,'2026-06-29 09:46:58','2026-06-29 09:46:58'),(12,'INV-0012',1,4,NULL,3.25,0.00,3.25,3.25,0.00,0.00,'2026-08-04',0,'current','credit','completed','2026-06-29 19:25:33',NULL,'2026-06-29 12:25:33','2026-06-29 12:31:09'),(13,'INV-0013',1,4,NULL,2.60,0.00,2.60,2.60,0.00,0.00,'2026-07-04',0,'current','credit','completed','2026-06-29 19:27:23',NULL,'2026-06-29 12:27:23','2026-06-29 12:28:22'),(14,'INV-0014',6,4,NULL,2900.00,145.00,2755.00,2755.00,0.00,0.00,'2026-07-29',0,'current','credit','completed','2026-06-29 22:36:13',NULL,'2026-06-29 15:36:13','2026-12-06 09:07:37'),(15,'INV-0015',5,4,NULL,0.65,0.03,0.62,0.62,0.00,0.00,NULL,0,'current','cash','completed','2026-07-01 08:32:24',NULL,'2026-07-01 01:32:24','2026-07-01 01:32:24'),(16,'INV-0016',6,4,NULL,105.00,5.25,99.75,99.75,0.00,0.00,'2026-08-06',0,'current','credit','completed','2026-07-07 21:10:16',NULL,'2026-07-07 14:10:16','2026-12-06 09:07:26'),(17,'INV-0017',6,4,NULL,195.09,9.75,185.34,185.34,0.00,0.00,'2026-08-06',0,'current','credit','completed','2026-07-07 21:13:07',NULL,'2026-07-07 14:13:07','2026-12-06 09:07:16'),(18,'INV-0018',5,4,NULL,224.09,11.20,212.89,212.89,0.00,0.00,'2026-08-07',0,'current','credit','completed','2026-07-08 10:34:13',NULL,'2026-07-08 03:34:13','2026-12-06 09:06:35'),(19,'INV-0019',6,4,NULL,205.00,10.25,194.75,194.75,0.00,0.00,'2026-08-08',0,'current','credit','completed','2026-07-09 16:53:14',NULL,'2026-07-09 09:53:14','2026-12-06 09:07:07'),(20,'INV-0020',6,4,NULL,120.00,6.00,114.00,114.00,0.00,0.00,'2026-07-11',0,'current','credit','completed','2026-07-09 16:53:56',NULL,'2026-07-09 09:53:56','2026-12-06 09:06:53'),(21,'INV-0021',5,4,NULL,25.00,1.25,23.75,23.75,0.00,0.00,'2026-08-08',0,'current','credit','completed','2026-07-09 22:26:40',NULL,'2026-07-09 15:26:40','2026-12-06 09:06:24'),(22,'INV-0022',7,4,NULL,950.00,0.00,950.00,950.00,0.00,0.00,'2026-07-15',0,'current','credit','completed','2026-07-14 10:49:53',NULL,'2026-07-14 03:49:53','2026-12-06 09:08:03'),(23,'INV-0023',7,4,NULL,2988.40,0.00,2988.40,2988.40,0.00,0.00,'2026-07-15',0,'current','credit','completed','2026-07-14 16:48:03',NULL,'2026-07-14 09:48:03','2026-12-06 09:07:55'),(24,'INV-0024',7,4,NULL,676.00,0.00,676.00,676.00,0.00,0.00,'2026-07-15',0,'current','credit','completed','2026-07-14 16:48:47',NULL,'2026-07-14 09:48:47','2026-12-06 09:07:47'),(26,'INV-0025',5,4,NULL,1661.45,0.00,1661.45,830.73,830.72,0.00,'2027-01-05',0,'current','credit','completed','2026-12-06 16:25:15',NULL,'2026-12-06 09:25:15','2026-12-06 09:25:15'),(27,'INV-0027',6,4,NULL,2086.05,0.00,2086.05,1043.03,1043.02,0.00,'2027-01-20',0,'current','credit','completed','2026-12-06 16:33:17',NULL,'2026-12-06 09:33:17','2026-12-06 09:33:17');
/*!40000 ALTER TABLE `sales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
INSERT INTO `sessions` VALUES ('6aXrremG9wcszIzX36wXaAZg3hwOH0buCXNMsD1h',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/149.0.7827.55 Safari/537.36','eyJfdG9rZW4iOiJ4Q0lZZ1hRQnVFMW92U1BEWGdCODk1bm1pMGtiNFdoTzZaOUdzM3pnIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9yZXBvcnRzIiwicm91dGUiOiJyZXBvcnRzLmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9',1796552189),('BJXJJUkRgri4oTQotirlmMxXkF5kskRZz6zslBN3',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiIyTWtWUmZ0MHVwTFFCb0VOS2JROENXN1VXeUpFenZPMUdlOXhtNG9hIiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2Rhc2hib2FyZCJ9LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2ZvcmdvdC1wYXNzd29yZCIsInJvdXRlIjoicGFzc3dvcmQucmVxdWVzdCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19',1796559149),('bZxsexsReVTGyTurUqfyAxIGzoytG0MR37p1mu3O',4,'127.0.0.1','Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Safari/605.1.15','eyJfdG9rZW4iOiJvaWY5enhWNFdOcjRWYlJLalZiZ0NueHN6UFNWU2h3Yk8wa3FucnZ1IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2Rhc2hib2FyZCIsInJvdXRlIjoiZGFzaGJvYXJkIn0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjo0fQ==',1796555168),('CnDQXsSGtFmoTWEyMpq4Z44XuRFtkgcOPllFKbMV',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/149.0.7827.55 Safari/537.36','eyJfdG9rZW4iOiI0N0hsNTFWSEhCa1owb01aSHF0Ukg5VDdvMWlhMkFHT1FQMmlVcnpaIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9zYWxlc1wvMjVcL3ByaW50Iiwicm91dGUiOiJzYWxlcy5wcmludCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ==',1796548870),('FeFpnCy04uGqOhgA9C8h1kRRpxzPOm01zJX1Px5K',NULL,'127.0.0.1','curl/8.19.0','eyJfdG9rZW4iOiJ4RlhOaUM5NWg3NWVFaUJ1OFZqYkxsZzZJd3NEZEtXMkdVU3lnUUF3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1796548247),('GgA5AlxqyAY8txOjPS9o5xRQBMuKoO7GNSv5SRur',NULL,'127.0.0.1','curl/8.19.0','eyJfdG9rZW4iOiJhRm5OVDB3WmtuQ21KRUlraXBnWUN3c1BROWlmSUc5VzdlemNUN0tLIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1796553574),('GXzFJAiynDn4y4YwVGCC9KQC1fzKNnQlBZegIbhA',NULL,'127.0.0.1','curl/8.19.0','eyJfdG9rZW4iOiJRUG5YUVd6MGNkTVl1dWt0eEtxaVlXU0NRNkVYY1FoZm9IM1lEYVB0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1796548837),('HfuBeybMBvGZqdpVqlfFwRESC9PCR4qUHsQVqPTW',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/149.0.7827.55 Safari/537.36','eyJfdG9rZW4iOiJhOEE2YmljRVI3dHE3YW12aFFVd2tzRTFWQUJSU3ptakVOU1MyRkhMIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9zYWxlc1wvMjlcL3ByaW50Iiwicm91dGUiOiJzYWxlcy5wcmludCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ==',1796553678),('IOLzKswfEwTAg5J6qR6PpuvzTyYLPWi0phP0D63O',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/149.0.7827.55 Safari/537.36','eyJfdG9rZW4iOiJtMHkyVXdIVEpiektZWnRaOTIzQnpaZUVVS0IwTzNSVzFva0lxM0JlIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9zYWxlc1wvMjZcL3ByaW50Iiwicm91dGUiOiJzYWxlcy5wcmludCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ==',1796549358),('OYboQkerWfNMcgBeTlkaeFETVXPkeDz5ChAVi6ww',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJOZVA1NEEyOFpDd3VkeDBpZHRKNnVFekJNOEloSEFYbnVlTUJjZGxXIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==',1796560225),('P9vy1KzpiFs5LazHYYSMd51TWz6jGXUzpG9kzLvM',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/149.0.7827.55 Safari/537.36','eyJfdG9rZW4iOiJxZTFubDlROENIT3NkZGFaSkZCdWNQdXIwa2J5V1U3SmRGSEoxalVyIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9zYWxlcyIsInJvdXRlIjoic2FsZXMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0=',1796552175),('qvv7100xh4jQNSErPur7Ds9F3C0V2NssaqsgxS6X',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/149.0.7827.55 Safari/537.36','eyJfdG9rZW4iOiJ2SWNrb3E5enA0cHF2SnNuZktKNEJNNVpTcjF2M09TV0xZeThDcE9hIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9jdXN0b21lcnMiLCJyb3V0ZSI6ImN1c3RvbWVycy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ==',1796548259),('T1gWomLuaoIw5yxDFW3XfGOlF38RGOExC4lTIYDa',NULL,'127.0.0.1','curl/8.19.0','eyJfdG9rZW4iOiJLY0hiUlREYm5PckIyY2R6ZkJTODh4MHl5VFg5elkydVFLeWZxaDlxIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1796552141),('T3GTkjOUsq58kTEdGAr80jqaKnNTRXY2ksZY5QO0',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJzSzNBZU40QXRhbkV0SlY1bmhyOHIwb2lrT1BFRjhqRlhST2NyQ1E3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9zZXR0aW5ncyIsInJvdXRlIjoic2V0dGluZ3MuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0=',1796615917),('XmR0HQ3Cos8ay0gUbLuPScOEcUjJCyq2iBNe5Pte',NULL,'127.0.0.1','curl/8.19.0','eyJfdG9rZW4iOiJUczBKRFQ1MEpwY0dUWVA0Mk9hcjdCNmUwMkE0WWhMYnpRdHlnM1FiIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9sb2dpbiIsInJvdXRlIjoibG9naW4ifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==',1796549338),('YrACVxhaN0OxBfJm8iORHYJ6VJxgwiDnYsokKhYG',1,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/149.0.7827.55 Safari/537.36','eyJfdG9rZW4iOiJRNXpRMkJZUDdIQzUycTlTTWNCWjJmV2J5aTJNUU5FY2k3TVcxbzN4IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9zYWxlcyIsInJvdXRlIjoic2FsZXMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0=',1796553604);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_keepers`
--

DROP TABLE IF EXISTS `stock_keepers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `stock_keepers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `keeper_code` varchar(50) NOT NULL,
  `warehouse_zone` varchar(100) DEFAULT NULL,
  `shift` enum('morning','evening','full') NOT NULL DEFAULT 'full',
  `can_approve_purchase` tinyint(1) NOT NULL DEFAULT 0,
  `max_purchase_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `hired_date` date DEFAULT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `stock_keepers_user_id_unique` (`user_id`),
  UNIQUE KEY `stock_keepers_keeper_code_unique` (`keeper_code`),
  CONSTRAINT `stock_keepers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_keepers`
--

LOCK TABLES `stock_keepers` WRITE;
/*!40000 ALTER TABLE `stock_keepers` DISABLE KEYS */;
INSERT INTO `stock_keepers` VALUES (2,6,'KEEP-006','Main','full',0,0.00,NULL,NULL,'2026-07-06 00:56:35','2026-07-06 00:56:35'),(3,1,'KEEP-001','Main','full',0,0.00,NULL,NULL,'2026-11-17 17:58:34','2026-11-17 17:58:34');
/*!40000 ALTER TABLE `stock_keepers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock_movements`
--

DROP TABLE IF EXISTS `stock_movements`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `stock_movements` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `type` enum('restock','sale','adjustment','return') NOT NULL,
  `qty` int(11) NOT NULL,
  `stock_before` int(11) NOT NULL,
  `stock_after` int(11) NOT NULL,
  `cost_price` decimal(10,2) DEFAULT NULL,
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `stock_movements_user_id_foreign` (`user_id`),
  KEY `stock_movements_product_id_created_at_index` (`product_id`,`created_at`),
  KEY `stock_movements_type_index` (`type`),
  CONSTRAINT `stock_movements_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `stock_movements_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock_movements`
--

LOCK TABLES `stock_movements` WRITE;
/*!40000 ALTER TABLE `stock_movements` DISABLE KEYS */;
INSERT INTO `stock_movements` VALUES (1,3,3,'restock',20000,5000,25000,1.00,'Ravy Chan','2026-06-25 05:26:19','2026-06-25 05:26:19'),(2,7,3,'restock',200000,0,200000,5.00,NULL,'2026-06-25 05:29:28','2026-06-25 05:29:28'),(4,4,1,'restock',20,12,32,18.00,'Tester','2026-06-25 09:57:01','2026-06-25 09:57:01'),(5,3,3,'restock',10,25000,25010,1.00,NULL,'2026-06-25 09:58:46','2026-06-25 09:58:46'),(6,6,1,'restock',2000,-1,1999,10.00,NULL,'2026-07-08 03:31:39','2026-07-08 03:31:39'),(7,12,1,'restock',3333,0,3333,10.00,NULL,'2026-07-08 03:31:55','2026-07-08 03:31:55'),(8,14,1,'restock',222,9,231,9.00,NULL,'2026-07-08 03:32:37','2026-07-08 03:32:37'),(9,4,1,'restock',222,31,253,18.00,NULL,'2026-07-08 03:32:47','2026-07-08 03:32:47'),(10,2,1,'restock',888,68,956,40.00,NULL,'2026-07-08 03:32:54','2026-07-08 03:32:54'),(11,13,1,'restock',200,7,207,2.00,NULL,'2026-07-14 03:48:16','2026-07-14 03:48:16'),(13,21,1,'restock',40,2000,2040,9.00,'Purchase PO-0001','2026-12-01 02:00:05','2026-12-01 02:00:05'),(14,5,1,'restock',50,298,348,6.00,'Purchase PO-0001','2026-12-01 02:00:05','2026-12-01 02:00:05'),(15,1,1,'restock',20,416,436,10.00,'Purchase PO-0003','2026-12-01 02:02:04','2026-12-01 02:02:04'),(16,25,1,'restock',20,2000,2020,5.00,'Purchase PO-0003','2026-12-01 02:02:04','2026-12-01 02:02:04');
/*!40000 ALTER TABLE `stock_movements` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `suppliers`
--

DROP TABLE IF EXISTS `suppliers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `suppliers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `balance` decimal(10,2) NOT NULL DEFAULT 0.00,
  `last_payment_date` datetime DEFAULT NULL,
  `total_purchased` decimal(10,2) NOT NULL DEFAULT 0.00,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `suppliers`
--

LOCK TABLES `suppliers` WRITE;
/*!40000 ALTER TABLE `suppliers` DISABLE KEYS */;
INSERT INTO `suppliers` VALUES (2,'Depot Big','098563654','soemchantheng2000@gmail.com','St 1 songkat Russey krom khan pealpok Takeo Province',0.00,'2026-12-06 16:43:29',960.00,'This supplier is the best.','2026-12-01 01:56:06','2026-12-06 09:43:29');
/*!40000 ALTER TABLE `suppliers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `tax`
--

DROP TABLE IF EXISTS `tax`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `tax` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `rate` decimal(5,2) NOT NULL DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tax`
--

LOCK TABLES `tax` WRITE;
/*!40000 ALTER TABLE `tax` DISABLE KEYS */;
/*!40000 ALTER TABLE `tax` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','cashier','stock_keeper') NOT NULL DEFAULT 'cashier',
  `created_by` bigint(20) unsigned DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `failed_login_attempts` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `locked_at` timestamp NULL DEFAULT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`),
  KEY `users_is_active_index` (`is_active`),
  KEY `users_created_by_foreign` (`created_by`),
  CONSTRAINT `users_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'System Admin','toutphirum168@gmail.com',NULL,'$2y$12$OHyOGlw8jGcB5xujlMUBUeLsWTNgQWW5oV8UWl30A80XmW4CYx/N6','admin',NULL,NULL,'avatars/BsCnqJFwhYjcJeP5mPE6zmxZ6wIejdVAqwGguN8S.jpg',1,0,NULL,'2026-12-07 10:56:32','hnxoOwcXKsryMm2D1P2lU5Dk0kL91PShbgPcxA3ABnx6rUBWkSeTWFGMHE1z','2026-06-25 00:13:09','2026-12-07 03:56:32'),(3,'Cashier One','cashier@pos.local',NULL,'$2y$12$AkXMh8/P2hfrUrAM82VFOOjz7ZAj0flujfEd6HrTjDly6vqtR.20O','cashier',NULL,NULL,NULL,1,0,NULL,'2026-06-27 17:01:16',NULL,'2026-06-25 00:13:09','2026-06-27 10:01:16'),(4,'Ravy','ravychan@gmail.com',NULL,'$2y$12$NpXUa8o8pmb2P13psE0zhu1GWC3.pSAuArF7msEJSpww0IbFxxpdm','cashier',1,'0987568998',NULL,1,0,NULL,'2026-12-06 18:55:24',NULL,'2026-07-03 07:03:28','2026-12-06 11:55:24'),(6,'Theng','ratana007@gmail.com',NULL,'$2y$12$SEJtbY7Wuni2LK4UHB365uhWNz8dvbCk1sQlQpxbPSi5LE0mVT3Xu','stock_keeper',1,'0997543578',NULL,1,0,NULL,'2026-12-06 18:02:58',NULL,'2026-07-06 00:56:35','2026-12-06 11:02:58');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-07 11:08:29
