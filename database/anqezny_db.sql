-- MySQL dump 10.13  Distrib 8.0.46, for Linux (x86_64)
--
-- Host: 127.0.0.1    Database: anqezny_db
-- ------------------------------------------------------
-- Server version	8.0.46-0ubuntu0.22.04.5

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `anqezny_assistance_requests`
--

DROP TABLE IF EXISTS `anqezny_assistance_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `anqezny_assistance_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint unsigned NOT NULL,
  `assigned_provider_id` bigint unsigned DEFAULT NULL,
  `request_number` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vehicle_type` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `issue_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `location_text` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `request_status` enum('open','assigned','accepted','on_the_way','arrived','in_progress','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `accepted_at` datetime DEFAULT NULL,
  `completed_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `anqezny_assistance_requests_request_number_unique` (`request_number`),
  KEY `idx_anq_open_requests` (`request_status`,`created_at`),
  KEY `idx_anq_assigned_provider` (`assigned_provider_id`,`request_status`),
  KEY `anqezny_assistance_requests_customer_id_foreign` (`customer_id`),
  CONSTRAINT `anqezny_assistance_requests_assigned_provider_id_foreign` FOREIGN KEY (`assigned_provider_id`) REFERENCES `anqezny_providers` (`id`),
  CONSTRAINT `anqezny_assistance_requests_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `anqezny_assistance_requests`
--

LOCK TABLES `anqezny_assistance_requests` WRITE;
/*!40000 ALTER TABLE `anqezny_assistance_requests` DISABLE KEYS */;
INSERT INTO `anqezny_assistance_requests` VALUES (1,2,7,'RS-261209-001','شيفروليه أوبترا 2019','بطارية — العربية مش بتدور وسمعت صوت طقطقة','شارع الجيش، المنصورة',NULL,NULL,'accepted','2026-12-09 01:20:06',NULL,'2026-12-09 01:20:06');
/*!40000 ALTER TABLE `anqezny_assistance_requests` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `anqezny_bookings`
--

DROP TABLE IF EXISTS `anqezny_bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `anqezny_bookings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint unsigned NOT NULL,
  `provider_id` bigint unsigned NOT NULL,
  `service_id` bigint unsigned DEFAULT NULL,
  `booking_number` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `scheduled_at` datetime DEFAULT NULL,
  `booking_status` enum('requested','accepted','confirmed','in_progress','completed','cancelled','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'requested',
  `customer_notes` text COLLATE utf8mb4_unicode_ci,
  `total_amount` decimal(12,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `anqezny_bookings_booking_number_unique` (`booking_number`),
  KEY `idx_anq_booking_provider` (`provider_id`,`scheduled_at`,`booking_status`),
  KEY `anqezny_bookings_customer_id_foreign` (`customer_id`),
  KEY `anqezny_bookings_service_id_foreign` (`service_id`),
  CONSTRAINT `anqezny_bookings_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`),
  CONSTRAINT `anqezny_bookings_provider_id_foreign` FOREIGN KEY (`provider_id`) REFERENCES `anqezny_providers` (`id`),
  CONSTRAINT `anqezny_bookings_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `anqezny_services` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `anqezny_bookings`
--

LOCK TABLES `anqezny_bookings` WRITE;
/*!40000 ALTER TABLE `anqezny_bookings` DISABLE KEYS */;
INSERT INTO `anqezny_bookings` VALUES (1,2,1,1,'BK-261209-001','2026-12-10 11:00:00','accepted','شيفروليه أوبترا 2019 — صوت في الفرامل الأمامية',250.00,'2026-12-09 01:20:06'),(2,3,3,6,'BK-261209-002','2026-12-11 16:30:00','requested','نيسان صني 2020 — إطار خلفي',150.00,'2026-12-09 01:20:06');
/*!40000 ALTER TABLE `anqezny_bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `anqezny_complaints`
--

DROP TABLE IF EXISTS `anqezny_complaints`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `anqezny_complaints` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint unsigned NOT NULL,
  `complaint_type` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `provider_name` varchar(180) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `details` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('new','reviewing','resolved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `admin_reply` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `anqezny_complaints_customer_id_foreign` (`customer_id`),
  CONSTRAINT `anqezny_complaints_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `anqezny_complaints`
--

LOCK TABLES `anqezny_complaints` WRITE;
/*!40000 ALTER TABLE `anqezny_complaints` DISABLE KEYS */;
INSERT INTO `anqezny_complaints` VALUES (1,3,'مشكلة في حجز صيانة','تاير بلس المنصورة','BK-261209-002','الحجز اتأخر ساعة عن الموعد المحدد ولم يتم إبلاغي.','reviewing','تم التواصل مع المركز وتأكيد الموعد الجديد، ونعتذر عن التأخير.','2026-12-08 23:20:06','2026-12-08 23:20:06');
/*!40000 ALTER TABLE `anqezny_complaints` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `anqezny_customer_cars`
--

DROP TABLE IF EXISTS `anqezny_customer_cars`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `anqezny_customer_cars` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint unsigned NOT NULL,
  `label` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `make` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `year` smallint unsigned DEFAULT NULL,
  `plate` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `anqezny_customer_cars_customer_id_foreign` (`customer_id`),
  CONSTRAINT `anqezny_customer_cars_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `anqezny_customer_cars`
--

LOCK TABLES `anqezny_customer_cars` WRITE;
/*!40000 ALTER TABLE `anqezny_customer_cars` DISABLE KEYS */;
INSERT INTO `anqezny_customer_cars` VALUES (1,2,'شيفروليه أوبترا 2019','شيفروليه','أوبترا',2019,NULL,'2026-12-09 01:20:04'),(2,2,'نيسان صني 2021','نيسان','صني',2021,NULL,'2026-12-09 01:20:04');
/*!40000 ALTER TABLE `anqezny_customer_cars` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `anqezny_part_orders`
--

DROP TABLE IF EXISTS `anqezny_part_orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `anqezny_part_orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint unsigned NOT NULL,
  `part_id` bigint unsigned NOT NULL,
  `quantity` smallint unsigned NOT NULL DEFAULT '1',
  `order_status` enum('requested','confirmed','unavailable','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'requested',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `anqezny_part_orders_customer_id_foreign` (`customer_id`),
  KEY `anqezny_part_orders_part_id_foreign` (`part_id`),
  CONSTRAINT `anqezny_part_orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`),
  CONSTRAINT `anqezny_part_orders_part_id_foreign` FOREIGN KEY (`part_id`) REFERENCES `anqezny_parts` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `anqezny_part_orders`
--

LOCK TABLES `anqezny_part_orders` WRITE;
/*!40000 ALTER TABLE `anqezny_part_orders` DISABLE KEYS */;
INSERT INTO `anqezny_part_orders` VALUES (1,2,1,1,'confirmed',NULL,'2026-12-09 01:20:06');
/*!40000 ALTER TABLE `anqezny_part_orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `anqezny_part_suppliers`
--

DROP TABLE IF EXISTS `anqezny_part_suppliers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `anqezny_part_suppliers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `business_name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `governorate` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'الدقهلية',
  `area` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `approval_status` enum('pending','approved','rejected','suspended') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'approved',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `anqezny_part_suppliers_user_id_foreign` (`user_id`),
  CONSTRAINT `anqezny_part_suppliers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `anqezny_part_suppliers`
--

LOCK TABLES `anqezny_part_suppliers` WRITE;
/*!40000 ALTER TABLE `anqezny_part_suppliers` DISABLE KEYS */;
INSERT INTO `anqezny_part_suppliers` VALUES (1,11,'متجر قطع الغيار الحديثة','الدقهلية','المنصورة','01011112222','approved','2026-12-09 01:20:06'),(2,12,'مؤسسة الأمان لقطع الغيار','الدقهلية','طلخا','01033334444','approved','2026-12-09 01:20:06');
/*!40000 ALTER TABLE `anqezny_part_suppliers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `anqezny_parts`
--

DROP TABLE IF EXISTS `anqezny_parts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `anqezny_parts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `supplier_id` bigint unsigned NOT NULL,
  `name` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `car_make` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `compatible_models` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `availability` enum('available','limited','on_order','out_of_stock') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'available',
  `description` text COLLATE utf8mb4_unicode_ci,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `anqezny_parts_supplier_id_foreign` (`supplier_id`),
  CONSTRAINT `anqezny_parts_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `anqezny_part_suppliers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `anqezny_parts`
--

LOCK TABLES `anqezny_parts` WRITE;
/*!40000 ALTER TABLE `anqezny_parts` DISABLE KEYS */;
INSERT INTO `anqezny_parts` VALUES (1,1,'تيل فرامل أمامي','هيونداي','هيونداي إلنترا HD',850.00,'available',NULL,1,'2026-12-08 23:20:06','2026-12-08 23:20:06'),(2,1,'سير مجموعة','هيونداي','هيونداي إلنترا HD',620.00,'available',NULL,1,'2026-12-08 23:20:06','2026-12-08 23:20:06'),(3,1,'فلتر هواء','تويوتا','تويوتا كورولا',260.00,'limited',NULL,1,'2026-12-08 23:20:06','2026-12-08 23:20:06'),(4,2,'فلتر زيت','هيونداي','هيونداي إلنترا / كيا سيراتو',180.00,'available',NULL,1,'2026-12-08 23:20:06','2026-12-08 23:20:06'),(5,2,'بطارية 70 أمبير','نيسان','نيسان صني / شيفروليه أوبترا',2450.00,'limited',NULL,1,'2026-12-08 23:20:06','2026-12-08 23:20:06'),(6,2,'طقم دبرياج','فيات','فيات تيبو',3900.00,'on_order',NULL,1,'2026-12-08 23:20:06','2026-12-08 23:20:06');
/*!40000 ALTER TABLE `anqezny_parts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `anqezny_providers`
--

DROP TABLE IF EXISTS `anqezny_providers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `anqezny_providers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `provider_type` enum('workshop','service_center','spare_parts','rescue') COLLATE utf8mb4_unicode_ci NOT NULL,
  `business_name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `governorate` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `area` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `approval_status` enum('pending','approved','rejected','suspended') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `service_radius_km` decimal(8,2) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `anqezny_providers_user_id_unique` (`user_id`),
  CONSTRAINT `anqezny_providers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `anqezny_providers`
--

LOCK TABLES `anqezny_providers` WRITE;
/*!40000 ALTER TABLE `anqezny_providers` DISABLE KEYS */;
INSERT INTO `anqezny_providers` VALUES (1,4,'service_center','مركز أوتو كير','الدقهلية','المنصورة','شارع الجيش','01012345678','approved',15.00,'2026-12-09 01:20:04'),(2,5,'service_center','مركز المهندس لصيانة السيارات','الدقهلية','حي الجامعة','شارع الجمهورية','01123456789','approved',15.00,'2026-12-09 01:20:05'),(3,6,'workshop','تاير بلس المنصورة','الدقهلية','المشاية','المشاية السفلية','01234567890','approved',15.00,'2026-12-09 01:20:05'),(4,7,'workshop','كار إلكتريك','الدقهلية','جديلة','جديلة','01512345678','approved',15.00,'2026-12-09 01:20:05'),(5,8,'service_center','مركز الصفا','الدقهلية','توريل','شارع قناة السويس','01098765432','approved',15.00,'2026-12-09 01:20:05'),(6,9,'workshop','ورشة النور','الدقهلية','سندوب','سندوب','01198765432','approved',15.00,'2026-12-09 01:20:05'),(7,10,'rescue','إنقاذ الدلتا لخدمات الطريق','الدقهلية','المنصورة','طريق المنصورة - طلخا','01234567891','approved',40.00,'2026-12-09 01:20:06'),(8,11,'spare_parts','متجر قطع الغيار الحديثة','الدقهلية','المنصورة',NULL,'01011112222','approved',NULL,'2026-12-09 01:20:06'),(9,12,'spare_parts','مؤسسة الأمان لقطع الغيار','الدقهلية','طلخا',NULL,'01033334444','approved',NULL,'2026-12-09 01:20:06');
/*!40000 ALTER TABLE `anqezny_providers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `anqezny_reviews`
--

DROP TABLE IF EXISTS `anqezny_reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `anqezny_reviews` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `customer_id` bigint unsigned NOT NULL,
  `provider_id` bigint unsigned DEFAULT NULL,
  `provider_name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` tinyint unsigned NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `anqezny_reviews_customer_id_foreign` (`customer_id`),
  KEY `anqezny_reviews_provider_id_foreign` (`provider_id`),
  CONSTRAINT `anqezny_reviews_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `users` (`id`),
  CONSTRAINT `anqezny_reviews_provider_id_foreign` FOREIGN KEY (`provider_id`) REFERENCES `anqezny_providers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `anqezny_reviews`
--

LOCK TABLES `anqezny_reviews` WRITE;
/*!40000 ALTER TABLE `anqezny_reviews` DISABLE KEYS */;
INSERT INTO `anqezny_reviews` VALUES (1,2,1,'مركز أوتو كير',5,'تجربة جيدة، الالتزام بالموعد كان ممتاز والسعر واضح من البداية.','approved','2026-12-09 01:20:06'),(2,3,1,'مركز أوتو كير',4,'الشغل جيد لكن الانتظار كان أطول من المتوقع.','approved','2026-12-09 01:20:06'),(3,2,2,'مركز المهندس لصيانة السيارات',4,'تشخيص دقيق للمشكلة وشرح واضح للتكلفة.','approved','2026-12-09 01:20:06'),(4,3,3,'تاير بلس المنصورة',5,'سرعة في تغيير الإطار والترصيص ممتاز.','approved','2026-12-09 01:20:06'),(5,2,5,'مركز الصفا',5,'صيانة دورية سريعة وبأسعار معقولة.','approved','2026-12-09 01:20:06'),(6,3,4,'كار إلكتريك',3,'أحتاج توضيحًا عن ضمان البطارية.','pending','2026-12-09 01:20:06');
/*!40000 ALTER TABLE `anqezny_reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `anqezny_services`
--

DROP TABLE IF EXISTS `anqezny_services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `anqezny_services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `provider_id` bigint unsigned NOT NULL,
  `service_name` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `base_price` decimal(12,2) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `anqezny_services_provider_id_foreign` (`provider_id`),
  CONSTRAINT `anqezny_services_provider_id_foreign` FOREIGN KEY (`provider_id`) REFERENCES `anqezny_providers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `anqezny_services`
--

LOCK TABLES `anqezny_services` WRITE;
/*!40000 ALTER TABLE `anqezny_services` DISABLE KEYS */;
INSERT INTO `anqezny_services` VALUES (1,1,'ميكانيكا','ميكانيكا داخل المنصورة',250.00,1),(2,1,'كهرباء','كهرباء داخل المنصورة',300.00,1),(3,1,'زيوت وفلاتر','زيوت وفلاتر داخل المنصورة',220.00,1),(4,2,'ميكانيكا','ميكانيكا داخل حي الجامعة',300.00,1),(5,2,'فرامل','فرامل داخل حي الجامعة',260.00,1),(6,3,'إطارات','إطارات داخل المشاية',150.00,1),(7,3,'ترصيص','ترصيص داخل المشاية',120.00,1),(8,4,'كهرباء','كهرباء داخل جديلة',200.00,1),(9,4,'بطاريات','بطاريات داخل جديلة',180.00,1),(10,5,'زيوت وفلاتر','زيوت وفلاتر داخل توريل',180.00,1),(11,5,'صيانة دورية','صيانة دورية داخل توريل',240.00,1),(12,6,'ميكانيكا عامة','ميكانيكا عامة داخل سندوب',220.00,1),(13,6,'عفشة','عفشة داخل سندوب',280.00,1);
/*!40000 ALTER TABLE `anqezny_services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `project_id` tinyint unsigned NOT NULL,
  `actor_user_id` bigint unsigned DEFAULT NULL,
  `entity_type` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity_id` bigint unsigned DEFAULT NULL,
  `action` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `old_values` json DEFAULT NULL,
  `new_values` json DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `audit_logs_project_id_entity_type_entity_id_index` (`project_id`,`entity_type`,`entity_id`),
  KEY `audit_logs_actor_user_id_foreign` (`actor_user_id`),
  CONSTRAINT `audit_logs_actor_user_id_foreign` FOREIGN KEY (`actor_user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `audit_logs_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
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
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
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
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000001_create_cache_table',1),(2,'0001_01_01_000002_create_jobs_table',1),(3,'0001_01_01_000003_create_sessions_table',1),(4,'2026_01_01_000000_create_anqezny_schema',1),(5,'2026_01_02_000000_create_password_reset_tokens_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `project_id` tinyint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `title` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `notifications_user_id_read_at_index` (`user_id`,`read_at`),
  KEY `notifications_project_id_foreign` (`project_id`),
  CONSTRAINT `notifications_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`),
  CONSTRAINT `notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_memberships`
--

DROP TABLE IF EXISTS `project_memberships`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_memberships` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `project_id` tinyint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `membership_status` enum('pending','active','suspended','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `approved_by` bigint unsigned DEFAULT NULL,
  `approved_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `project_memberships_project_id_user_id_unique` (`project_id`,`user_id`),
  KEY `project_memberships_user_id_foreign` (`user_id`),
  KEY `project_memberships_approved_by_foreign` (`approved_by`),
  CONSTRAINT `project_memberships_approved_by_foreign` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`),
  CONSTRAINT `project_memberships_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`),
  CONSTRAINT `project_memberships_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_memberships`
--

LOCK TABLES `project_memberships` WRITE;
/*!40000 ALTER TABLE `project_memberships` DISABLE KEYS */;
INSERT INTO `project_memberships` VALUES (1,1,1,'active',NULL,NULL,'2026-12-08 23:20:04'),(2,1,2,'active',NULL,NULL,'2026-12-08 23:20:04'),(3,1,3,'active',NULL,NULL,'2026-12-08 23:20:04'),(4,1,4,'active',NULL,NULL,'2026-12-08 23:20:04'),(5,1,5,'active',NULL,NULL,'2026-12-08 23:20:05'),(6,1,6,'active',NULL,NULL,'2026-12-08 23:20:05'),(7,1,7,'active',NULL,NULL,'2026-12-08 23:20:05'),(8,1,8,'active',NULL,NULL,'2026-12-08 23:20:05'),(9,1,9,'active',NULL,NULL,'2026-12-08 23:20:05'),(10,1,10,'active',NULL,NULL,'2026-12-08 23:20:06'),(11,1,11,'active',NULL,NULL,'2026-12-08 23:20:06'),(12,1,12,'active',NULL,NULL,'2026-12-08 23:20:06');
/*!40000 ALTER TABLE `project_memberships` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `project_user_profiles`
--

DROP TABLE IF EXISTS `project_user_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `project_user_profiles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `project_id` tinyint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `profile_data` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `project_user_profiles_project_id_user_id_unique` (`project_id`,`user_id`),
  KEY `project_user_profiles_user_id_foreign` (`user_id`),
  CONSTRAINT `project_user_profiles_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`),
  CONSTRAINT `project_user_profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `project_user_profiles`
--

LOCK TABLES `project_user_profiles` WRITE;
/*!40000 ALTER TABLE `project_user_profiles` DISABLE KEYS */;
/*!40000 ALTER TABLE `project_user_profiles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `projects`
--

DROP TABLE IF EXISTS `projects`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `projects` (
  `id` tinyint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_ar` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','deferred','planned') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `projects_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `projects`
--

LOCK TABLES `projects` WRITE;
/*!40000 ALTER TABLE `projects` DISABLE KEYS */;
INSERT INTO `projects` VALUES (1,'anqezny','أنقذني','active','2026-12-08 23:20:04');
/*!40000 ALTER TABLE `projects` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` smallint unsigned NOT NULL AUTO_INCREMENT,
  `project_id` tinyint unsigned NOT NULL,
  `role_code` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_name_ar` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_project_id_role_code_unique` (`project_id`,`role_code`),
  CONSTRAINT `roles_project_id_foreign` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,1,'customer','عميل'),(2,1,'provider','مقدم خدمة'),(3,1,'admin','إدارة');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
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
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_roles`
--

DROP TABLE IF EXISTS `user_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_roles` (
  `user_id` bigint unsigned NOT NULL,
  `role_id` smallint unsigned NOT NULL,
  `assigned_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`,`role_id`),
  KEY `user_roles_role_id_foreign` (`role_id`),
  CONSTRAINT `user_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`),
  CONSTRAINT `user_roles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_roles`
--

LOCK TABLES `user_roles` WRITE;
/*!40000 ALTER TABLE `user_roles` DISABLE KEYS */;
INSERT INTO `user_roles` VALUES (1,3,'2026-12-09 01:20:04'),(2,1,'2026-12-09 01:20:04'),(3,1,'2026-12-09 01:20:04'),(4,2,'2026-12-09 01:20:04'),(5,2,'2026-12-09 01:20:05'),(6,2,'2026-12-09 01:20:05'),(7,2,'2026-12-09 01:20:05'),(8,2,'2026-12-09 01:20:05'),(9,2,'2026-12-09 01:20:05'),(10,2,'2026-12-09 01:20:06'),(11,2,'2026-12-09 01:20:06'),(12,2,'2026-12-09 01:20:06');
/*!40000 ALTER TABLE `user_roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `account_status` enum('pending','active','suspended','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `email_verified_at` datetime DEFAULT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_phone_index` (`phone`),
  KEY `users_account_status_index` (`account_status`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'إسماعيل محمد','admin@anqezny.local','01000000001','$2y$12$FskpE0Yi6XB1j92fEaeMceaY/EeL3U65WD0pIZdQ/p2uMthnw74mS','active',NULL,NULL,'2026-12-08 23:20:04','2026-12-08 23:20:04',NULL),(2,'أحمد محمد','ahmed@anqezny.local','01012345678','$2y$12$w4mdtbAzAfF7Gv2IR/NskOOS7Zh/HozeyC9mgJc0azuSKU2izmWoq','active',NULL,NULL,'2026-12-08 23:20:04','2026-12-08 23:20:04',NULL),(3,'منى عبد الله','mona@anqezny.local','01123456789','$2y$12$EzqSQRt7K2x1QK/ZoGTSru3RFKg7jFZW8qVhV8gQd6Jd0x1kh8pf2','active',NULL,NULL,'2026-12-08 23:20:04','2026-12-08 23:20:04',NULL),(4,'مركز أوتو كير','provider1@anqezny.local','01012345678','$2y$12$r/jtt.2FBVIo9BBPgJfrhude1Dnh4FAurqfStlkBdAFoRy8p6Lk6m','active',NULL,NULL,'2026-12-08 23:20:04','2026-12-08 23:20:04',NULL),(5,'مركز المهندس لصيانة السيارات','provider2@anqezny.local','01123456789','$2y$12$0aQ/TgQKK6uj6DqdTzdZ8uV0N1wpgWCTrYrO2BRSHRAQLst2CN452','active',NULL,NULL,'2026-12-08 23:20:05','2026-12-08 23:20:05',NULL),(6,'تاير بلس المنصورة','provider3@anqezny.local','01234567890','$2y$12$AIQTz5frhxBtabsM6Eshtu7DLLg9ExeBTn5E.ST/7rKT1pHNEr9ge','active',NULL,NULL,'2026-12-08 23:20:05','2026-12-08 23:20:05',NULL),(7,'كار إلكتريك','provider4@anqezny.local','01512345678','$2y$12$Myqhmt3SzeVlqYqWA9CH5emkenL1DbTeTeZNg6cYz9QuchZldNcGi','active',NULL,NULL,'2026-12-08 23:20:05','2026-12-08 23:20:05',NULL),(8,'مركز الصفا','provider5@anqezny.local','01098765432','$2y$12$YDlws6Bg5uv1VhDxnM7QwOGuWNxRUxmjOVxcGpX0J5oAb1qeneitq','active',NULL,NULL,'2026-12-08 23:20:05','2026-12-08 23:20:05',NULL),(9,'ورشة النور','provider6@anqezny.local','01198765432','$2y$12$D22vRfJO69lckcKZBDuQ7.49Zs2W6OToipQb8Feed/z8XKpfj6hqW','active',NULL,NULL,'2026-12-08 23:20:05','2026-12-08 23:20:05',NULL),(10,'إنقاذ الدلتا','rescue@anqezny.local','01234567891','$2y$12$dkX.Ji1ffiCOcUtdygLQWOD/XJY4rAx5fguR4402yHKFtTUCVOS8S','active',NULL,NULL,'2026-12-08 23:20:06','2026-12-08 23:20:06',NULL),(11,'متجر قطع الغيار الحديثة','supplier1@anqezny.local','01011112222','$2y$12$uhEkIcvj7Z4r/ynX2e/9CeqZeV8xT01XLU2uKAzfTE56j5oYo6hm2','active',NULL,NULL,'2026-12-08 23:20:06','2026-12-08 23:20:06',NULL),(12,'مؤسسة الأمان لقطع الغيار','supplier2@anqezny.local','01033334444','$2y$12$vHBlfmCaKemuljSoNClDGeTqEi9LY4RZaGvPXnqtU6gOUMC9ZHgzu','active',NULL,NULL,'2026-12-08 23:20:06','2026-12-08 23:20:06',NULL);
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

-- Dump completed on 2026-12-09  3:20:06
