/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.20-13.0.2-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: vaiicko_db
-- ------------------------------------------------------
-- Server version	13.0.2-MariaDB-ubu2604

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `choreographies`
--

DROP TABLE IF EXISTS `choreographies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `choreographies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `author` varchar(100) NOT NULL,
  `duration_min` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `choreographies`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `choreographies` WRITE;
/*!40000 ALTER TABLE `choreographies` DISABLE KEYS */;
INSERT INTO `choreographies` VALUES (1,'Padajú oriešky','Ján Kováč',6,'Tance a piesne z obcí v okolí Bánoviec.');
INSERT INTO `choreographies` VALUES (2,'Chleba napiecť','Eva Nová',5,'Dievčenské spevy a tance.');
INSERT INTO `choreographies` VALUES (3,'Drapky','Ján Kováč',4,'Ľahký a hravý párový tanec.');
INSERT INTO `choreographies` VALUES (4,'Zbojnícky','Eva Nová',5,'Mužský tanec s valaškami.');
/*!40000 ALTER TABLE `choreographies` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `materials`
--

DROP TABLE IF EXISTS `materials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `materials` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `choreography_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `section` enum('music','dance') NOT NULL,
  `type` enum('sheet','audio','video','document') NOT NULL,
  `description` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_materials_choreography` (`choreography_id`),
  CONSTRAINT `fk_materials_choreography` FOREIGN KEY (`choreography_id`) REFERENCES `choreographies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `materials`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `materials` WRITE;
/*!40000 ALTER TABLE `materials` DISABLE KEYS */;
INSERT INTO `materials` VALUES (1,1,'Noty – 1. husle','music','sheet','A4, 2 strany');
INSERT INTO `materials` VALUES (2,1,'Nahrávka – celé číslo','music','audio',NULL);
INSERT INTO `materials` VALUES (3,1,'Video – celá choreografia','dance','video','Vystúpenie 2025');
INSERT INTO `materials` VALUES (4,2,'Noty – 1. a 2. husle','music','sheet',NULL);
INSERT INTO `materials` VALUES (5,3,'Popis krokov','dance','document','A4, 3 strany');
/*!40000 ALTER TABLE `materials` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('member','leader','admin') NOT NULL DEFAULT 'member',
  `section` enum('music','dance') DEFAULT NULL,
  `status` enum('pending','active','rejected','inactive') NOT NULL DEFAULT 'pending',
  `note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Hlavný','Vedúci','admin@drienovec.test','$2y$12$/fhBeJhUi82DHzvlW9AgLeoICmGmG0ZXSKLyKOMVTVhbejPOxoDo2','admin',NULL,'active',NULL,'2026-12-05 14:56:08');
INSERT INTO `users` VALUES (2,'Vedúci','Hudby','veduci@drienovec.test','$2y$12$kMSVDwXJqArfgi43ewn27.6h/L8PRC.nUV5iggk.CtUf1CjAwevTK','leader','music','active',NULL,'2026-12-05 14:56:08');
INSERT INTO `users` VALUES (3,'Člen','Tanca','clen@drienovec.test','$2y$12$uCyKWOot79Hl.iecJtT9cuGRaiL5wPT/WsyQFtA6l0t4nGt3HRhm.','member','dance','active',NULL,'2026-12-05 14:56:08');
INSERT INTO `users` VALUES (4,'Čakateľ','Nový','cakatel@drienovec.test','$2y$12$C83M8CbPN2ZpPIG.5NJMV.hYvNBp9h01oQyTcXI.kb7y0uNb4VsTa','member','music','pending',NULL,'2026-12-05 14:56:08');
INSERT INTO `users` VALUES (5,'Testovací','Členová','novy.clen@drienovec.test','$2y$12$rUxTC/IBXo0ZonLLOX9RM.O36LArRnsmICn8lAWHj6ee0xZqgiXpK','member','dance','pending','husle','2026-12-06 12:04:38');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed
