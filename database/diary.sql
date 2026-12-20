-- My Diary database: every table the app needs, plus two demo diaries for testing.
-- Import this into an EMPTY MySQL/MariaDB database (phpMyAdmin > Import), then set DB_* in .env.
-- Demo logins (password demo1234): amina@demo.test (woman), juma@demo.test (man).
-- Delete the demo accounts before real people start using the app.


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
DROP TABLE IF EXISTS `checklist_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `checklist_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `note_id` bigint unsigned NOT NULL,
  `text` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_done` tinyint(1) NOT NULL DEFAULT '0',
  `position` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `checklist_items_note_id_foreign` (`note_id`),
  CONSTRAINT `checklist_items_note_id_foreign` FOREIGN KEY (`note_id`) REFERENCES `notes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `checklist_items` WRITE;
/*!40000 ALTER TABLE `checklist_items` DISABLE KEYS */;
INSERT INTO `checklist_items` VALUES (15,39,'Laundry',1,0,'2026-12-20 10:19:38','2026-12-20 10:19:38'),(16,39,'Call grandma',0,1,'2026-12-20 10:19:38','2026-12-20 10:19:38'),(17,39,'Market for vegetables',0,2,'2026-12-20 10:19:39','2026-12-20 10:19:39'),(18,40,'Run 3 km without stopping',1,0,'2026-12-20 10:19:40','2026-12-20 10:19:40'),(19,40,'Run 5 km',1,1,'2026-12-20 10:19:40','2026-12-20 10:19:40'),(20,40,'Run 8 km',0,2,'2026-12-20 10:19:42','2026-12-20 10:19:42'),(21,40,'Sign up for the race',0,3,'2026-12-20 10:19:43','2026-12-20 10:19:43'),(22,57,'Laundry',1,0,'2026-12-20 10:22:05','2026-12-20 10:22:05'),(23,57,'Call grandma',0,1,'2026-12-20 10:22:06','2026-12-20 10:22:06'),(24,57,'Market for vegetables',0,2,'2026-12-20 10:22:08','2026-12-20 10:22:08'),(25,58,'Run 3 km without stopping',1,0,'2026-12-20 10:22:09','2026-12-20 10:22:09'),(26,58,'Run 5 km',1,1,'2026-12-20 10:22:10','2026-12-20 10:22:10'),(27,58,'Run 8 km',0,2,'2026-12-20 10:22:10','2026-12-20 10:22:10'),(28,58,'Sign up for the race',0,3,'2026-12-20 10:22:15','2026-12-20 10:22:15');
/*!40000 ALTER TABLE `checklist_items` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cycle_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cycle_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `started_on` date NOT NULL,
  `ended_on` date DEFAULT NULL,
  `flow` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'medium',
  `symptoms` json DEFAULT NULL,
  `mood` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cycle_logs_user_id_started_on_unique` (`user_id`,`started_on`),
  CONSTRAINT `cycle_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cycle_logs` WRITE;
/*!40000 ALTER TABLE `cycle_logs` DISABLE KEYS */;
INSERT INTO `cycle_logs` VALUES (4,1,'2026-09-23','2026-09-27','medium','[\"cramps\", \"fatigue\"]','😴',NULL,'2026-12-20 10:21:39','2026-12-20 10:21:39'),(5,1,'2026-10-23','2026-10-28','medium','[\"cramps\", \"fatigue\"]','😴',NULL,'2026-12-20 10:21:47','2026-12-20 10:21:47'),(6,1,'2026-11-21','2026-11-25','medium','[\"cramps\", \"fatigue\"]','😴',NULL,'2026-12-20 10:21:49','2026-12-20 10:21:49');
/*!40000 ALTER TABLE `cycle_logs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `folders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `folders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `name` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `emoji` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 0xF09F9381,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `folders_user_id_foreign` (`user_id`),
  CONSTRAINT `folders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `folders` WRITE;
/*!40000 ALTER TABLE `folders` DISABLE KEYS */;
INSERT INTO `folders` VALUES (3,1,'Family','👨‍👩‍👧','2026-12-20 10:19:26','2026-12-20 10:19:26'),(4,2,'Family','👨‍👩‍👧','2026-12-20 10:21:57','2026-12-20 10:21:57');
/*!40000 ALTER TABLE `folders` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_20_000001_create_diary_tables',1),(5,'2026_12_20_125648_add_promised_to_to_notes_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `note_photos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `note_photos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `note_id` bigint unsigned NOT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `note_photos_note_id_foreign` (`note_id`),
  CONSTRAINT `note_photos_note_id_foreign` FOREIGN KEY (`note_id`) REFERENCES `notes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `note_photos` WRITE;
/*!40000 ALTER TABLE `note_photos` DISABLE KEYS */;
/*!40000 ALTER TABLE `note_photos` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `notes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `folder_id` bigint unsigned DEFAULT NULL,
  `kind` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(160) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body` text COLLATE utf8mb4_unicode_ci,
  `mood` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `place` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `promised_to` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `happened_on` date DEFAULT NULL,
  `due_on` date DEFAULT NULL,
  `progress` tinyint unsigned NOT NULL DEFAULT '0',
  `is_pinned` tinyint(1) NOT NULL DEFAULT '0',
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notes_user_id_foreign` (`user_id`),
  KEY `notes_folder_id_foreign` (`folder_id`),
  KEY `notes_kind_index` (`kind`),
  KEY `notes_happened_on_index` (`happened_on`),
  CONSTRAINT `notes_folder_id_foreign` FOREIGN KEY (`folder_id`) REFERENCES `folders` (`id`) ON DELETE SET NULL,
  CONSTRAINT `notes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=67 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `notes` WRITE;
/*!40000 ALTER TABLE `notes` DISABLE KEYS */;
INSERT INTO `notes` VALUES (31,1,NULL,'note','Welcome to my diary','This is my private place.\nEverything here is only for me.',NULL,NULL,NULL,NULL,NULL,0,1,NULL,'2026-12-20 16:30:00','2026-12-20 16:30:00'),(32,1,NULL,'moment','Graduation day','Mum cried, I cried, everybody cried. Best day ever!','🥰','Arusha',NULL,'2025-12-20',NULL,0,0,NULL,'2026-12-18 16:30:00','2026-12-18 16:30:00'),(33,1,NULL,'experience','First time trying sushi','Did not expect to love it this much. The wasabi was a surprise!','🤩','Masaki',NULL,'2026-12-14',NULL,0,0,NULL,'2026-12-19 16:30:00','2026-12-19 16:30:00'),(34,1,3,'memory','Grandma\'s kitchen','The smell of chapati every Sunday morning, and her stories about the old days.','😌',NULL,NULL,'2014-12-20',NULL,0,0,NULL,'2026-12-17 16:30:00','2026-12-17 16:30:00'),(35,1,3,'event','Sister\'s wedding','Buy the gift and collect the outfit from the tailor.',NULL,'Dodoma',NULL,'2026-12-29',NULL,0,0,NULL,'2026-12-20 16:30:00','2026-12-20 16:30:00'),(36,1,NULL,'event','Dentist',NULL,NULL,'City clinic',NULL,'2026-12-22',NULL,0,0,NULL,'2026-12-16 16:30:00','2026-12-16 16:30:00'),(37,1,NULL,'wish','Visit Zanzibar','Stone Town, spice farm and the beach at Nungwi.',NULL,NULL,NULL,NULL,NULL,0,0,NULL,'2026-12-15 16:30:00','2026-12-15 16:30:00'),(38,1,NULL,'wish','Own a good camera',NULL,NULL,NULL,NULL,NULL,NULL,0,0,'2026-12-09 21:00:00','2026-11-30 16:30:00','2026-11-30 16:30:00'),(39,1,NULL,'todo','This weekend',NULL,NULL,NULL,NULL,NULL,'2026-12-22',0,0,NULL,'2026-12-20 16:30:00','2026-12-20 16:30:00'),(40,1,NULL,'goal','Run a 10 km race','For my health and to prove to myself that I can.',NULL,NULL,NULL,NULL,'2027-03-20',0,0,NULL,'2026-12-19 16:30:00','2026-12-19 16:30:00'),(41,1,NULL,'goal','Read 12 books this year',NULL,NULL,NULL,NULL,NULL,NULL,60,0,NULL,'2026-12-12 16:30:00','2026-12-12 16:30:00'),(42,1,NULL,'promise','Visit grandma every month','She asked me at Christmas. I want her to always have something to look forward to.',NULL,NULL,'Grandma',NULL,'2027-01-01',0,0,NULL,'2026-12-18 16:30:00','2026-12-18 16:30:00'),(43,1,NULL,'promise','Sleep before 11 pm on weekdays',NULL,NULL,NULL,'Myself',NULL,'2026-12-17',0,0,NULL,'2026-12-14 16:30:00','2026-12-14 16:30:00'),(44,1,NULL,'promise','Help my brother with his school fees',NULL,NULL,NULL,'My family',NULL,'2026-12-06',0,0,'2026-12-04 21:00:00','2026-11-20 16:30:00','2026-11-20 16:30:00'),(45,1,NULL,'note','Quick thought','Grateful for good friends.','😄',NULL,NULL,NULL,NULL,0,0,NULL,'2026-12-19 16:30:00','2026-12-19 16:30:00'),(46,1,NULL,'note','Quick thought','Long day, but a good one.','😴',NULL,NULL,NULL,NULL,0,0,NULL,'2026-12-18 16:30:00','2026-12-18 16:30:00'),(47,1,NULL,'note','Quick thought','Tried a new recipe today.','🤩',NULL,NULL,NULL,NULL,0,0,NULL,'2026-12-17 16:30:00','2026-12-17 16:30:00'),(48,1,NULL,'note','Quick thought','Feeling hopeful.','😌',NULL,NULL,NULL,NULL,0,0,NULL,'2026-12-16 16:30:00','2026-12-16 16:30:00'),(49,2,NULL,'note','Welcome to my diary','This is my private place.\nEverything here is only for me.',NULL,NULL,NULL,NULL,NULL,0,1,NULL,'2026-12-20 16:30:00','2026-12-20 16:30:00'),(50,2,NULL,'moment','Climbed Kilimanjaro','Reached Uhuru Peak at sunrise. Legs gone, heart full.','🥰','Arusha',NULL,'2025-12-20',NULL,0,0,NULL,'2026-12-18 16:30:00','2026-12-18 16:30:00'),(51,2,NULL,'experience','First time trying sushi','Did not expect to love it this much. The wasabi was a surprise!','🤩','Masaki',NULL,'2026-12-14',NULL,0,0,NULL,'2026-12-19 16:30:00','2026-12-19 16:30:00'),(52,2,4,'memory','Grandma\'s kitchen','The smell of chapati every Sunday morning, and her stories about the old days.','😌',NULL,NULL,'2014-12-20',NULL,0,0,NULL,'2026-12-17 16:30:00','2026-12-17 16:30:00'),(53,2,4,'event','Sister\'s wedding','Buy the gift and collect the outfit from the tailor.',NULL,'Dodoma',NULL,'2026-12-29',NULL,0,0,NULL,'2026-12-20 16:30:00','2026-12-20 16:30:00'),(54,2,NULL,'event','Dentist',NULL,NULL,'City clinic',NULL,'2026-12-22',NULL,0,0,NULL,'2026-12-16 16:30:00','2026-12-16 16:30:00'),(55,2,NULL,'wish','Visit Zanzibar','Stone Town, spice farm and the beach at Nungwi.',NULL,NULL,NULL,NULL,NULL,0,0,NULL,'2026-12-15 16:30:00','2026-12-15 16:30:00'),(56,2,NULL,'wish','Own a good camera',NULL,NULL,NULL,NULL,NULL,NULL,0,0,'2026-12-09 21:00:00','2026-11-30 16:30:00','2026-11-30 16:30:00'),(57,2,NULL,'todo','This weekend',NULL,NULL,NULL,NULL,NULL,'2026-12-22',0,0,NULL,'2026-12-20 16:30:00','2026-12-20 16:30:00'),(58,2,NULL,'goal','Run a 10 km race','For my health and to prove to myself that I can.',NULL,NULL,NULL,NULL,'2027-03-20',0,0,NULL,'2026-12-19 16:30:00','2026-12-19 16:30:00'),(59,2,NULL,'goal','Read 12 books this year',NULL,NULL,NULL,NULL,NULL,NULL,60,0,NULL,'2026-12-12 16:30:00','2026-12-12 16:30:00'),(60,2,NULL,'promise','Visit grandma every month','She asked me at Christmas. I want her to always have something to look forward to.',NULL,NULL,'Grandma',NULL,'2027-01-01',0,0,NULL,'2026-12-18 16:30:00','2026-12-18 16:30:00'),(61,2,NULL,'promise','Sleep before 11 pm on weekdays',NULL,NULL,NULL,'Myself',NULL,'2026-12-17',0,0,NULL,'2026-12-14 16:30:00','2026-12-14 16:30:00'),(62,2,NULL,'promise','Help my brother with his school fees',NULL,NULL,NULL,'My family',NULL,'2026-12-06',0,0,'2026-12-04 21:00:00','2026-11-20 16:30:00','2026-11-20 16:30:00'),(63,2,NULL,'note','Quick thought','Grateful for good friends.','😄',NULL,NULL,NULL,NULL,0,0,NULL,'2026-12-19 16:30:00','2026-12-19 16:30:00'),(64,2,NULL,'note','Quick thought','Long day, but a good one.','😴',NULL,NULL,NULL,NULL,0,0,NULL,'2026-12-18 16:30:00','2026-12-18 16:30:00'),(65,2,NULL,'note','Quick thought','Tried a new recipe today.','🤩',NULL,NULL,NULL,NULL,0,0,NULL,'2026-12-17 16:30:00','2026-12-17 16:30:00'),(66,2,NULL,'note','Quick thought','Feeling hopeful.','😌',NULL,NULL,NULL,NULL,0,0,NULL,'2026-12-16 16:30:00','2026-12-16 16:30:00');
/*!40000 ALTER TABLE `notes` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `currency` varchar(8) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'TZS',
  `cycle_length` tinyint unsigned NOT NULL DEFAULT '28',
  `period_length` tinyint unsigned NOT NULL DEFAULT '5',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Amina','amina@demo.test','female','TZS',28,5,NULL,'$2y$12$yUozWXsVRMg0XO.4/KYfaOxrKvvGy5nVOqBqAGgMCzwvKYn2j4X4u',NULL,'2026-12-20 08:31:04','2026-12-20 10:19:25'),(2,'Juma','juma@demo.test','male','TZS',28,5,NULL,'$2y$12$/apnwFBQoi9kpAEIEkHiW.lVlMerewRxhODVRwkLDFOuIkjioYsem',NULL,'2026-12-20 08:31:10','2026-12-20 10:21:53');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `wealth_entries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `wealth_entries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `type` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `recorded_on` date NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `wealth_entries_user_id_foreign` (`user_id`),
  KEY `wealth_entries_recorded_on_index` (`recorded_on`),
  CONSTRAINT `wealth_entries_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `wealth_entries` WRITE;
/*!40000 ALTER TABLE `wealth_entries` DISABLE KEYS */;
INSERT INTO `wealth_entries` VALUES (9,2,'asset','Plot in Dodoma',15000000.00,'2026-01-20',NULL,'2026-12-20 10:22:22','2026-12-20 10:22:22'),(10,2,'savings','Bank savings',2500000.00,'2026-03-20',NULL,'2026-12-20 10:22:22','2026-12-20 10:22:22'),(11,2,'debt','Motorbike loan',3000000.00,'2026-04-20',NULL,'2026-12-20 10:22:22','2026-12-20 10:22:22'),(12,2,'investment','UTT fund',1200000.00,'2026-06-20',NULL,'2026-12-20 10:22:23','2026-12-20 10:22:23'),(13,2,'savings','Bank savings top-up',1000000.00,'2026-09-20',NULL,'2026-12-20 10:22:23','2026-12-20 10:22:23'),(14,2,'asset','Motorbike',3500000.00,'2026-04-20',NULL,'2026-12-20 10:22:26','2026-12-20 10:22:26'),(15,2,'income','Salary',1800000.00,'2026-12-01',NULL,'2026-12-20 10:22:31','2026-12-20 10:22:31'),(16,2,'investment','Shares',800000.00,'2026-12-15',NULL,'2026-12-20 10:22:38','2026-12-20 10:22:38');
/*!40000 ALTER TABLE `wealth_entries` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;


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
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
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
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

