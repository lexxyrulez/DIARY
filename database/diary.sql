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
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `checklist_items` WRITE;
/*!40000 ALTER TABLE `checklist_items` DISABLE KEYS */;
INSERT INTO `checklist_items` VALUES (1,9,'Laundry',1,0,'2026-12-20 08:31:08','2026-12-20 08:31:08'),(2,9,'Call grandma',0,1,'2026-12-20 08:31:08','2026-12-20 08:31:08'),(3,9,'Market for vegetables',0,2,'2026-12-20 08:31:08','2026-12-20 08:31:08'),(4,10,'Run 3 km without stopping',1,0,'2026-12-20 08:31:09','2026-12-20 08:31:09'),(5,10,'Run 5 km',1,1,'2026-12-20 08:31:09','2026-12-20 08:31:09'),(6,10,'Run 8 km',0,2,'2026-12-20 08:31:09','2026-12-20 08:31:09'),(7,10,'Sign up for the race',0,3,'2026-12-20 08:31:09','2026-12-20 08:31:09'),(8,24,'Laundry',1,0,'2026-12-20 08:31:15','2026-12-20 08:31:15'),(9,24,'Call grandma',0,1,'2026-12-20 08:31:15','2026-12-20 08:31:15'),(10,24,'Market for vegetables',0,2,'2026-12-20 08:31:15','2026-12-20 08:31:15'),(11,25,'Run 3 km without stopping',1,0,'2026-12-20 08:31:15','2026-12-20 08:31:15'),(12,25,'Run 5 km',1,1,'2026-12-20 08:31:16','2026-12-20 08:31:16'),(13,25,'Run 8 km',0,2,'2026-12-20 08:31:16','2026-12-20 08:31:16'),(14,25,'Sign up for the race',0,3,'2026-12-20 08:31:16','2026-12-20 08:31:16');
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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cycle_logs` WRITE;
/*!40000 ALTER TABLE `cycle_logs` DISABLE KEYS */;
INSERT INTO `cycle_logs` VALUES (1,1,'2026-09-23','2026-09-27','medium','[\"cramps\", \"fatigue\"]','😴',NULL,'2026-12-20 08:31:10','2026-12-20 08:31:10'),(2,1,'2026-10-23','2026-10-28','medium','[\"cramps\", \"fatigue\"]','😴',NULL,'2026-12-20 08:31:10','2026-12-20 08:31:10'),(3,1,'2026-11-21','2026-11-25','medium','[\"cramps\", \"fatigue\"]','😴',NULL,'2026-12-20 08:31:10','2026-12-20 08:31:10');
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
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `folders` WRITE;
/*!40000 ALTER TABLE `folders` DISABLE KEYS */;
INSERT INTO `folders` VALUES (1,1,'Family','👨‍👩‍👧','2026-12-20 08:31:05','2026-12-20 08:31:05'),(2,2,'Family','👨‍👩‍👧','2026-12-20 08:31:12','2026-12-20 08:31:12');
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
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_20_000001_create_diary_tables',1);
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
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `notes` WRITE;
/*!40000 ALTER TABLE `notes` DISABLE KEYS */;
INSERT INTO `notes` VALUES (1,1,NULL,'note','Welcome to my diary','This is my private place.\nEverything here is only for me.',NULL,NULL,NULL,NULL,0,1,NULL,'2026-12-20 16:30:00','2026-12-20 16:30:00'),(2,1,NULL,'moment','Graduation day','Mum cried, I cried, everybody cried. Best day ever!','🥰','Arusha','2025-12-20',NULL,0,0,NULL,'2026-12-18 16:30:00','2026-12-18 16:30:00'),(3,1,NULL,'experience','First time trying sushi','Did not expect to love it this much. The wasabi was a surprise!','🤩','Masaki','2026-12-14',NULL,0,0,NULL,'2026-12-19 16:30:00','2026-12-19 16:30:00'),(4,1,1,'memory','Grandma\'s kitchen','The smell of chapati every Sunday morning, and her stories about the old days.','😌',NULL,'2014-12-20',NULL,0,0,NULL,'2026-12-17 16:30:00','2026-12-17 16:30:00'),(5,1,1,'event','Sister\'s wedding','Buy the gift and collect the outfit from the tailor.',NULL,'Dodoma','2026-12-29',NULL,0,0,NULL,'2026-12-20 16:30:00','2026-12-20 16:30:00'),(6,1,NULL,'event','Dentist',NULL,NULL,'City clinic','2026-12-22',NULL,0,0,NULL,'2026-12-16 16:30:00','2026-12-16 16:30:00'),(7,1,NULL,'wish','Visit Zanzibar','Stone Town, spice farm and the beach at Nungwi.',NULL,NULL,NULL,NULL,0,0,NULL,'2026-12-15 16:30:00','2026-12-15 16:30:00'),(8,1,NULL,'wish','Own a good camera',NULL,NULL,NULL,NULL,NULL,0,0,'2026-12-09 21:00:00','2026-11-30 16:30:00','2026-11-30 16:30:00'),(9,1,NULL,'todo','This weekend',NULL,NULL,NULL,NULL,'2026-12-22',0,0,NULL,'2026-12-20 16:30:00','2026-12-20 16:30:00'),(10,1,NULL,'goal','Run a 10 km race','For my health and to prove to myself that I can.',NULL,NULL,NULL,'2027-03-20',0,0,NULL,'2026-12-19 16:30:00','2026-12-19 16:30:00'),(11,1,NULL,'goal','Read 12 books this year',NULL,NULL,NULL,NULL,NULL,60,0,NULL,'2026-12-12 16:30:00','2026-12-12 16:30:00'),(12,1,NULL,'note','Quick thought','Grateful for good friends.','😄',NULL,NULL,NULL,0,0,NULL,'2026-12-19 16:30:00','2026-12-19 16:30:00'),(13,1,NULL,'note','Quick thought','Long day, but a good one.','😴',NULL,NULL,NULL,0,0,NULL,'2026-12-18 16:30:00','2026-12-18 16:30:00'),(14,1,NULL,'note','Quick thought','Tried a new recipe today.','🤩',NULL,NULL,NULL,0,0,NULL,'2026-12-17 16:30:00','2026-12-17 16:30:00'),(15,1,NULL,'note','Quick thought','Feeling hopeful.','😌',NULL,NULL,NULL,0,0,NULL,'2026-12-16 16:30:00','2026-12-16 16:30:00'),(16,2,NULL,'note','Welcome to my diary','This is my private place.\nEverything here is only for me.',NULL,NULL,NULL,NULL,0,1,NULL,'2026-12-20 16:30:00','2026-12-20 16:30:00'),(17,2,NULL,'moment','Climbed Kilimanjaro','Reached Uhuru Peak at sunrise. Legs gone, heart full.','🥰','Arusha','2025-12-20',NULL,0,0,NULL,'2026-12-18 16:30:00','2026-12-18 16:30:00'),(18,2,NULL,'experience','First time trying sushi','Did not expect to love it this much. The wasabi was a surprise!','🤩','Masaki','2026-12-14',NULL,0,0,NULL,'2026-12-19 16:30:00','2026-12-19 16:30:00'),(19,2,2,'memory','Grandma\'s kitchen','The smell of chapati every Sunday morning, and her stories about the old days.','😌',NULL,'2014-12-20',NULL,0,0,NULL,'2026-12-17 16:30:00','2026-12-17 16:30:00'),(20,2,2,'event','Sister\'s wedding','Buy the gift and collect the outfit from the tailor.',NULL,'Dodoma','2026-12-29',NULL,0,0,NULL,'2026-12-20 16:30:00','2026-12-20 16:30:00'),(21,2,NULL,'event','Dentist',NULL,NULL,'City clinic','2026-12-22',NULL,0,0,NULL,'2026-12-16 16:30:00','2026-12-16 16:30:00'),(22,2,NULL,'wish','Visit Zanzibar','Stone Town, spice farm and the beach at Nungwi.',NULL,NULL,NULL,NULL,0,0,NULL,'2026-12-15 16:30:00','2026-12-15 16:30:00'),(23,2,NULL,'wish','Own a good camera',NULL,NULL,NULL,NULL,NULL,0,0,'2026-12-09 21:00:00','2026-11-30 16:30:00','2026-11-30 16:30:00'),(24,2,NULL,'todo','This weekend',NULL,NULL,NULL,NULL,'2026-12-22',0,0,NULL,'2026-12-20 16:30:00','2026-12-20 16:30:00'),(25,2,NULL,'goal','Run a 10 km race','For my health and to prove to myself that I can.',NULL,NULL,NULL,'2027-03-20',0,0,NULL,'2026-12-19 16:30:00','2026-12-19 16:30:00'),(26,2,NULL,'goal','Read 12 books this year',NULL,NULL,NULL,NULL,NULL,60,0,NULL,'2026-12-12 16:30:00','2026-12-12 16:30:00'),(27,2,NULL,'note','Quick thought','Grateful for good friends.','😄',NULL,NULL,NULL,0,0,NULL,'2026-12-19 16:30:00','2026-12-19 16:30:00'),(28,2,NULL,'note','Quick thought','Long day, but a good one.','😴',NULL,NULL,NULL,0,0,NULL,'2026-12-18 16:30:00','2026-12-18 16:30:00'),(29,2,NULL,'note','Quick thought','Tried a new recipe today.','🤩',NULL,NULL,NULL,0,0,NULL,'2026-12-17 16:30:00','2026-12-17 16:30:00'),(30,2,NULL,'note','Quick thought','Feeling hopeful.','😌',NULL,NULL,NULL,0,0,NULL,'2026-12-16 16:30:00','2026-12-16 16:30:00');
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
INSERT INTO `users` VALUES (1,'Amina','amina@demo.test','female','TZS',28,5,NULL,'$2y$12$gOGucTryyvnsWf/dOYLTOeX96ufIIVerDa88ObI0jEau27jk9BQB6',NULL,'2026-12-20 08:31:04','2026-12-20 08:31:04'),(2,'Juma','juma@demo.test','male','TZS',28,5,NULL,'$2y$12$s/8AulU1ESM00o02PHqXJuLnGzcqz0BgJZNthdm1rAL4lBmnDa9Wi',NULL,'2026-12-20 08:31:10','2026-12-20 08:31:10');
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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `wealth_entries` WRITE;
/*!40000 ALTER TABLE `wealth_entries` DISABLE KEYS */;
INSERT INTO `wealth_entries` VALUES (1,2,'asset','Plot in Dodoma',15000000.00,'2026-01-20',NULL,'2026-12-20 08:31:18','2026-12-20 08:31:18'),(2,2,'savings','Bank savings',2500000.00,'2026-03-20',NULL,'2026-12-20 08:31:18','2026-12-20 08:31:18'),(3,2,'debt','Motorbike loan',3000000.00,'2026-04-20',NULL,'2026-12-20 08:31:18','2026-12-20 08:31:18'),(4,2,'investment','UTT fund',1200000.00,'2026-06-20',NULL,'2026-12-20 08:31:18','2026-12-20 08:31:18'),(5,2,'savings','Bank savings top-up',1000000.00,'2026-09-20',NULL,'2026-12-20 08:31:19','2026-12-20 08:31:19'),(6,2,'asset','Motorbike',3500000.00,'2026-04-20',NULL,'2026-12-20 08:31:19','2026-12-20 08:31:19'),(7,2,'income','Salary',1800000.00,'2026-12-01',NULL,'2026-12-20 08:31:19','2026-12-20 08:31:19'),(8,2,'investment','Shares',800000.00,'2026-12-15',NULL,'2026-12-20 08:31:19','2026-12-20 08:31:19');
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

