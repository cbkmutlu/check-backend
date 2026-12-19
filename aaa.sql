-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.13 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.20.0.7320
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for check
DROP DATABASE IF EXISTS `check`;
CREATE DATABASE IF NOT EXISTS `check` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `check`;

-- Dumping structure for table check.api_user_token
DROP TABLE IF EXISTS `api_user_token`;
CREATE TABLE IF NOT EXISTS `api_user_token` (
  `id` int NOT NULL AUTO_INCREMENT,
  `jti` varchar(32) COLLATE utf8mb4_general_ci NOT NULL,
  `next_id` int DEFAULT NULL,
  `user_id` int NOT NULL,
  `user_ip` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `hash_token` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `expires_at` timestamp(3) NOT NULL,
  `requested_at` timestamp(3) NULL DEFAULT NULL,
  `revoked_at` timestamp(3) NULL DEFAULT NULL,
  `created_at` timestamp(3) NOT NULL DEFAULT CURRENT_TIMESTAMP(3),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table check.api_user_token: ~0 rows (approximately)
INSERT INTO `api_user_token` (`id`, `jti`, `next_id`, `user_id`, `user_ip`, `user_agent`, `hash_token`, `expires_at`, `requested_at`, `revoked_at`, `created_at`) VALUES
	(1, '5a8bbcc419dc7137d722021c165a9294', 2, 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:162.0) Gecko/20100101 Firefox/162.0', '41cc56e7d351d61fe7a8c9df00289bbc32e07ae5ce94c786bc12e32cf249d9c9', '2027-02-17 12:30:08.043', '2026-12-19 13:33:53.027', '2026-12-19 13:33:53.030', '2026-12-19 12:30:08.044'),
	(2, '90e0c215781f82c9e2a06540615bd4e0', 3, 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:162.0) Gecko/20100101 Firefox/162.0', 'c0a68af13301411fd1bd37d2851d195cd13cbae1bff2ebab5123e77e11689804', '2027-02-17 13:33:53.029', '2026-12-19 18:52:09.320', '2026-12-19 18:52:09.323', '2026-12-19 13:33:53.029'),
	(3, '834be0f612e148f0174dc0cc0379321c', 4, 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:162.0) Gecko/20100101 Firefox/162.0', '2124f233bb3343e91161df01d1dde5b6af9574c683ac8cf2967eb1c66cc0724a', '2027-02-17 18:52:09.322', '2026-12-19 18:52:09.481', '2026-12-19 18:52:09.483', '2026-12-19 18:52:09.322'),
	(4, 'a3221e230194060049da0c3832ef5c91', NULL, 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:162.0) Gecko/20100101 Firefox/162.0', 'bbc0ccdd87abae6e71689252261daa81e0aceb0042209c5d888d62268cae693d', '2027-02-17 18:52:09.482', NULL, NULL, '2026-12-19 18:52:09.483'),
	(5, '6a93055518e171007a445d0e17dee291', NULL, 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:162.0) Gecko/20100101 Firefox/162.0', 'f858bdfbab247fb194095728c1ab976843b84b34e231c117f3e883081d4b23ed', '2027-02-17 19:53:11.354', NULL, NULL, '2026-12-19 19:53:11.354');

-- Dumping structure for table check.branch
DROP TABLE IF EXISTS `branch`;
CREATE TABLE IF NOT EXISTS `branch` (
  `id` int NOT NULL AUTO_INCREMENT,
  `region_id` int NOT NULL DEFAULT '0',
  `name` varchar(155) COLLATE utf8mb4_general_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL DEFAULT '0',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table check.branch: ~0 rows (approximately)

-- Dumping structure for table check.company
DROP TABLE IF EXISTS `company`;
CREATE TABLE IF NOT EXISTS `company` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL DEFAULT '0',
  `name` varchar(155) COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL DEFAULT '0',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table check.company: ~2 rows (approximately)
INSERT INTO `company` (`id`, `user_id`, `name`, `description`, `image`, `deleted_at`, `deleted_by`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 1, 'Test Firma', '', 'company/5eaa6dd5bfc67502c8b0ed4ff08a105c.jpg', NULL, NULL, '2026-12-19 11:10:53', 0, '2026-12-19 13:28:08', 0),
	(2, 0, 'Lotus', NULL, NULL, NULL, NULL, '2026-12-19 13:20:59', 0, '2026-12-19 13:20:59', 0);

-- Dumping structure for table check.directive_equipment
DROP TABLE IF EXISTS `directive_equipment`;
CREATE TABLE IF NOT EXISTS `directive_equipment` (
  `id` int NOT NULL AUTO_INCREMENT,
  `directive_id` int NOT NULL DEFAULT '0',
  `equipment_id` int NOT NULL DEFAULT '0',
  `order` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table check.directive_equipment: ~2 rows (approximately)
INSERT INTO `directive_equipment` (`id`, `directive_id`, `equipment_id`, `order`) VALUES
	(1, 1, 1, 1),
	(2, 1, 2, 2);

-- Dumping structure for table check.directive_responsible
DROP TABLE IF EXISTS `directive_responsible`;
CREATE TABLE IF NOT EXISTS `directive_responsible` (
  `id` int NOT NULL AUTO_INCREMENT,
  `directive_id` int NOT NULL DEFAULT '0',
  `employee_id` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table check.directive_responsible: ~1 rows (approximately)
INSERT INTO `directive_responsible` (`id`, `directive_id`, `employee_id`) VALUES
	(1, 1, 5);

-- Dumping structure for table check.employee
DROP TABLE IF EXISTS `employee`;
CREATE TABLE IF NOT EXISTS `employee` (
  `id` int NOT NULL AUTO_INCREMENT,
  `company_id` int NOT NULL DEFAULT '0',
  `name` varchar(155) COLLATE utf8mb4_general_ci NOT NULL,
  `surname` varchar(155) COLLATE utf8mb4_general_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `type` smallint NOT NULL DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL DEFAULT '0',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table check.employee: ~6 rows (approximately)
INSERT INTO `employee` (`id`, `company_id`, `name`, `surname`, `title`, `type`, `deleted_at`, `deleted_by`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 1, 'Onaylayan1', 'Test1', 'OnaylayanUnvan1', 100, NULL, NULL, '2026-12-19 11:10:53', 0, '2026-12-19 11:10:53', 0),
	(2, 1, 'Onaylayan2', 'Test2', 'OnaylayanUnvan2', 100, NULL, NULL, '2026-12-19 11:10:53', 0, '2026-12-19 11:10:53', 0),
	(3, 1, 'Hazırlayan1', 'Test3', 'HazırlayanUnvan1', 101, NULL, NULL, '2026-12-19 11:10:53', 0, '2026-12-19 11:10:53', 0),
	(4, 1, 'Hazırlayan2', 'Test4', 'HazırlayanUnvan2', 101, NULL, NULL, '2026-12-19 11:10:53', 0, '2026-12-19 11:10:53', 0),
	(5, 1, 'Sorumlu1', 'Test5', 'SorumluUnvan1', 102, NULL, NULL, '2026-12-19 11:10:53', 0, '2026-12-19 11:10:53', 0),
	(6, 1, 'Sorumlu2', 'Test6', 'SorumluUnvan2', 102, NULL, NULL, '2026-12-19 11:10:53', 0, '2026-12-19 11:10:53', 0),
	(7, 0, 'Alper', 'Atacan', NULL, 100, NULL, NULL, '2026-12-19 12:31:05', 0, '2026-12-19 12:31:05', 0);

-- Dumping structure for table check.employee_source
DROP TABLE IF EXISTS `employee_source`;
CREATE TABLE IF NOT EXISTS `employee_source` (
  `id` int NOT NULL AUTO_INCREMENT,
  `employee_id` int NOT NULL DEFAULT '0',
  `source_id` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table check.employee_source: ~6 rows (approximately)
INSERT INTO `employee_source` (`id`, `employee_id`, `source_id`) VALUES
	(1, 5, 1),
	(2, 5, 2),
	(3, 5, 3),
	(4, 6, 1),
	(5, 6, 4),
	(6, 6, 5);

-- Dumping structure for table check.equipment
DROP TABLE IF EXISTS `equipment`;
CREATE TABLE IF NOT EXISTS `equipment` (
  `id` int NOT NULL AUTO_INCREMENT,
  `company_id` int NOT NULL DEFAULT '0',
  `name` varchar(155) COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL DEFAULT '0',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table check.equipment: ~2 rows (approximately)
INSERT INTO `equipment` (`id`, `company_id`, `name`, `description`, `image`, `deleted_at`, `deleted_by`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 1, 'Devre Kesici ABB', 'Açıklama1', 'equipment/1.jpg', NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(2, 1, 'Kablolu Kilit', 'Açıklama2', 'equipment/2.jpg', NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(3, 0, '1', '1', NULL, '2026-12-19 13:10:35', NULL, '2026-12-19 13:10:28', 0, '2026-12-19 13:10:35', 0);

-- Dumping structure for table check.equipment_source
DROP TABLE IF EXISTS `equipment_source`;
CREATE TABLE IF NOT EXISTS `equipment_source` (
  `id` int NOT NULL AUTO_INCREMENT,
  `equipment_id` int NOT NULL DEFAULT '0',
  `source_id` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table check.equipment_source: ~2 rows (approximately)
INSERT INTO `equipment_source` (`id`, `equipment_id`, `source_id`) VALUES
	(1, 1, 1),
	(2, 2, 1);

-- Dumping structure for table check.facility
DROP TABLE IF EXISTS `facility`;
CREATE TABLE IF NOT EXISTS `facility` (
  `id` int NOT NULL AUTO_INCREMENT,
  `company_id` int NOT NULL DEFAULT '0',
  `name` varchar(155) COLLATE utf8mb4_general_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL DEFAULT '0',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table check.facility: ~2 rows (approximately)
INSERT INTO `facility` (`id`, `company_id`, `name`, `deleted_at`, `deleted_by`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 1, 'Test1 Tesisxx', NULL, NULL, '2026-12-19 11:10:53', 0, '2026-12-19 19:04:06', 0),
	(2, 1, 'Test2 Tesis', NULL, NULL, '2026-12-19 11:10:53', 0, '2026-12-19 14:22:22', 0);

-- Dumping structure for table check.image_source
DROP TABLE IF EXISTS `image_source`;
CREATE TABLE IF NOT EXISTS `image_source` (
  `id` int NOT NULL AUTO_INCREMENT,
  `image_id` int NOT NULL DEFAULT '0',
  `text` varchar(55) COLLATE utf8mb4_general_ci NOT NULL,
  `color` varchar(55) COLLATE utf8mb4_general_ci NOT NULL,
  `label_style` varchar(155) COLLATE utf8mb4_general_ci NOT NULL,
  `point_style` varchar(155) COLLATE utf8mb4_general_ci NOT NULL,
  `line_style` varchar(155) COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table check.image_source: ~0 rows (approximately)

-- Dumping structure for table check.method
DROP TABLE IF EXISTS `method`;
CREATE TABLE IF NOT EXISTS `method` (
  `id` int NOT NULL AUTO_INCREMENT,
  `company_id` int NOT NULL DEFAULT '0',
  `content` varchar(1000) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `type` smallint NOT NULL DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL DEFAULT '0',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table check.method: ~6 rows (approximately)
INSERT INTO `method` (`id`, `company_id`, `content`, `type`, `deleted_at`, `deleted_by`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 1, '{1} vanasını kapatın ve kilitleyin. Yan sütunda gösterilen EKED ekipmanlarını kullanın.', 300, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(2, 1, '{1} noktasındaki pako şalteri kapatın ve kilitleyin. Yan sütunda gösterilen EKED ekipmanlarını kullanın.', 300, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(3, 1, '{1} noktasındaki şalteri kapatın ve kilitleyin. Yan sütunda gösterilen EKED ekipmanlarını kullanın.', 300, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(4, 1, '{1} noktasındaki şalteri kapatın ve kilitleyin. Dijital multimetre kullanarak enerji olup olmadığını kontrol edin. Yan sütunda gösterilen EKED ekipmanlarını kullanın.', 300, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(5, 1, '{1} vanasını açma yönünde hareket ettirmeye çalışın. Vana açılmayacaktır.', 301, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(6, 1, 'Kilitlenen enerji noktasının kontrolünü, cihazın çalıştırma butonuna basarak sağlayınız. İlgili cihaz çalışmayacaktır.', 301, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0);

-- Dumping structure for table check.method_source
DROP TABLE IF EXISTS `method_source`;
CREATE TABLE IF NOT EXISTS `method_source` (
  `id` int NOT NULL AUTO_INCREMENT,
  `method_id` int NOT NULL DEFAULT '0',
  `source_id` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table check.method_source: ~25 rows (approximately)
INSERT INTO `method_source` (`id`, `method_id`, `source_id`) VALUES
	(1, 1, 2),
	(2, 1, 3),
	(3, 1, 4),
	(4, 1, 5),
	(5, 1, 6),
	(6, 1, 8),
	(7, 1, 9),
	(8, 2, 1),
	(9, 3, 1),
	(10, 4, 1),
	(11, 5, 2),
	(12, 5, 3),
	(13, 5, 4),
	(14, 5, 5),
	(15, 5, 6),
	(16, 5, 8),
	(17, 5, 9),
	(18, 6, 1),
	(19, 6, 2),
	(20, 6, 3),
	(21, 6, 4),
	(22, 6, 5),
	(23, 6, 6),
	(24, 6, 8),
	(25, 6, 9);

-- Dumping structure for table check.pictogram
DROP TABLE IF EXISTS `pictogram`;
CREATE TABLE IF NOT EXISTS `pictogram` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(155) COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `type` smallint NOT NULL DEFAULT '0',
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `order` int NOT NULL DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL DEFAULT '0',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=151 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table check.pictogram: ~150 rows (approximately)
INSERT INTO `pictogram` (`id`, `name`, `description`, `type`, `image`, `status`, `order`, `deleted_at`, `deleted_by`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'ISO_7010_W001', 'Genel uyarı', 200, 'pictogram/hazard/ISO_7010_W001.png', 1, 1, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(2, 'ISO_7010_W002', 'Patlayıcı madde', 200, 'pictogram/hazard/ISO_7010_W002.png', 1, 2, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(3, 'ISO_7010_W003', 'Radyoaktif madde / iyonize radyasyon', 200, 'pictogram/hazard/ISO_7010_W003.png', 1, 3, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(4, 'ISO_7010_W004', 'Lazer ışını', 200, 'pictogram/hazard/ISO_7010_W004.png', 1, 4, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(5, 'ISO_7010_W005', 'İyonize olmayan radyasyon', 200, 'pictogram/hazard/ISO_7010_W005.png', 1, 5, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(6, 'ISO_7010_W006', 'Manyetik alan', 200, 'pictogram/hazard/ISO_7010_W006.png', 1, 6, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(7, 'ISO_7010_W007', 'Zemin seviyesinde engel', 200, 'pictogram/hazard/ISO_7010_W007.png', 1, 7, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(8, 'ISO_7010_W008', 'Düşme tehlikesi', 200, 'pictogram/hazard/ISO_7010_W008.png', 1, 8, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(9, 'ISO_7010_W009', 'Biyolojik tehlike', 200, 'pictogram/hazard/ISO_7010_W009.png', 1, 9, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(10, 'ISO_7010_W010', 'Düşük sıcaklık / donma koşulları', 200, 'pictogram/hazard/ISO_7010_W010.png', 1, 10, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(11, 'ISO_7010_W011', 'Kaygan zemin', 200, 'pictogram/hazard/ISO_7010_W011.png', 1, 11, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(12, 'ISO_7010_W012', 'Elektrik', 200, 'pictogram/hazard/ISO_7010_W012.png', 1, 12, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(13, 'ISO_7010_W013', 'Koruma köpeği', 200, 'pictogram/hazard/ISO_7010_W013.png', 1, 13, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(14, 'ISO_7010_W014', 'Fork‑lift ve diğer endüstriyel araçlar', 200, 'pictogram/hazard/ISO_7010_W014.png', 1, 14, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(15, 'ISO_7010_W015', 'Baş üstü yük', 200, 'pictogram/hazard/ISO_7010_W015.png', 1, 15, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(16, 'ISO_7010_W016', 'Zehirli madde', 200, 'pictogram/hazard/ISO_7010_W016.png', 1, 16, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(17, 'ISO_7010_W017', 'Sıcak yüzey', 200, 'pictogram/hazard/ISO_7010_W017.png', 1, 17, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(18, 'ISO_7010_W018', 'Otomatik başlatma', 200, 'pictogram/hazard/ISO_7010_W018.png', 1, 18, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(19, 'ISO_7010_W019', 'Ezilme', 200, 'pictogram/hazard/ISO_7010_W019.png', 1, 19, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(20, 'ISO_7010_W020', 'Baş üstü engel', 200, 'pictogram/hazard/ISO_7010_W020.png', 1, 20, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(21, 'ISO_7010_W021', 'Kolay alevlenir madde', 200, 'pictogram/hazard/ISO_7010_W021.png', 1, 21, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(22, 'ISO_7010_W022', 'Keskin aksam', 200, 'pictogram/hazard/ISO_7010_W022.png', 1, 22, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(23, 'ISO_7010_W023', 'Aşındırıcı madde', 200, 'pictogram/hazard/ISO_7010_W023.png', 1, 23, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(24, 'ISO_7010_W024', 'Eller için ezilme tehlikesi', 200, 'pictogram/hazard/ISO_7010_W024.png', 1, 24, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(25, 'ISO_7010_W025', 'Zıt yönlü dönen silindirler', 200, 'pictogram/hazard/ISO_7010_W025.png', 1, 25, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(26, 'ISO_7010_W026', 'Akü şarjı', 200, 'pictogram/hazard/ISO_7010_W026.png', 1, 26, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(27, 'ISO_7010_W027', 'Optik radyasyon', 200, 'pictogram/hazard/ISO_7010_W027.png', 1, 27, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(28, 'ISO_7010_W028', 'Oksitleyici madde', 200, 'pictogram/hazard/ISO_7010_W028.png', 1, 28, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(29, 'ISO_7010_W029', 'Basınçlı silindir', 200, 'pictogram/hazard/ISO_7010_W029.png', 1, 29, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(30, 'ISO_7010_W030', 'Pres bacağındaki el ezilmesi tehlikesi', 200, 'pictogram/hazard/ISO_7010_W030.png', 1, 30, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(31, 'ISO_7010_W031', 'Pres bacağı ve malzeme arasında el ezilmesi', 200, 'pictogram/hazard/ISO_7010_W031.png', 1, 31, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(32, 'ISO_7010_W032', 'Pres bacağındaki malzemenin hızla hareketi', 200, 'pictogram/hazard/ISO_7010_W032.png', 1, 32, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(33, 'ISO_7010_W033', 'Dikenli tel', 200, 'pictogram/hazard/ISO_7010_W033.png', 1, 33, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(34, 'ISO_7010_W034', 'Boğa (hayvan tehlikesi)', 200, 'pictogram/hazard/ISO_7010_W034.png', 1, 34, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(35, 'ISO_7010_W035', 'Düşen nesneler tehlikesi', 200, 'pictogram/hazard/ISO_7010_W035.png', 1, 35, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(36, 'ISO_7010_W036', 'Kırılgan çatı', 200, 'pictogram/hazard/ISO_7010_W036.png', 1, 36, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(37, 'ISO_7010_W037', 'Uzaktan kumandalı makine altında kalma tehlikesi', 200, 'pictogram/hazard/ISO_7010_W037.png', 1, 37, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(38, 'ISO_7010_W038', 'Ani yüksek ses', 200, 'pictogram/hazard/ISO_7010_W038.png', 1, 38, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(39, 'ISO_7010_W039', 'Düşen buz tehlikesi', 200, 'pictogram/hazard/ISO_7010_W039.png', 1, 39, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(40, 'ISO_7010_W040', 'Çatı çığ tehlikesi', 200, 'pictogram/hazard/ISO_7010_W040.png', 1, 40, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(41, 'ISO_7010_W041', 'Boğucu atmosfer', 200, 'pictogram/hazard/ISO_7010_W041.png', 1, 41, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(42, 'ISO_7010_W042', 'Ark flaşı', 200, 'pictogram/hazard/ISO_7010_W042.png', 1, 42, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(43, 'ISO_7010_W043', 'İnce buz', 200, 'pictogram/hazard/ISO_7010_W043.png', 1, 43, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(44, 'ISO_7010_W044', 'Kızak rampası', 200, 'pictogram/hazard/ISO_7010_W044.png', 1, 44, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(45, 'ISO_7010_W045', 'Çekmeli su aktivitesi alanı', 200, 'pictogram/hazard/ISO_7010_W045.png', 1, 45, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(46, 'ISO_7010_W046', 'Sörf aracı alanı', 200, 'pictogram/hazard/ISO_7010_W046.png', 1, 46, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(47, 'ISO_7010_W047', 'Derin su', 200, 'pictogram/hazard/ISO_7010_W047.png', 1, 47, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(48, 'ISO_7010_W048', 'Sığ su (dalma için)', 200, 'pictogram/hazard/ISO_7010_W048.png', 1, 48, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(49, 'ISO_7010_W049', 'Su altında nesneler', 200, 'pictogram/hazard/ISO_7010_W049.png', 1, 49, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(50, 'ISO_7010_W050', 'Yüzme / dinlenme havuzlarında ani düşüş', 200, 'pictogram/hazard/ISO_7010_W050.png', 1, 50, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(51, 'ISO_7010_W051', 'Korumasız kenar', 200, 'pictogram/hazard/ISO_7010_W051.png', 1, 51, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(52, 'ISO_7010_W052', 'Dengesiz uçurum kenarı', 200, 'pictogram/hazard/ISO_7010_W052.png', 1, 52, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(53, 'ISO_7010_W053', 'Dengesiz uçurum', 200, 'pictogram/hazard/ISO_7010_W053.png', 1, 53, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(54, 'ISO_7010_W054', 'Köpekbalığı tehlikesi', 200, 'pictogram/hazard/ISO_7010_W054.png', 1, 54, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(55, 'ISO_7010_W055', 'Kanalizasyon deşarjı', 200, 'pictogram/hazard/ISO_7010_W055.png', 1, 55, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(56, 'ISO_7010_W056', 'Tsunami tehlike bölgesi', 200, 'pictogram/hazard/ISO_7010_W056.png', 1, 56, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(57, 'ISO_7010_W057', 'Güçlü akıntılar', 200, 'pictogram/hazard/ISO_7010_W057.png', 1, 57, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(58, 'ISO_7010_W058', 'Tekne alanı', 200, 'pictogram/hazard/ISO_7010_W058.png', 1, 58, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(59, 'ISO_7010_W059', 'Kum yelkenciliği alanı', 200, 'pictogram/hazard/ISO_7010_W059.png', 1, 59, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(60, 'ISO_7010_W060', 'Giren gelgitler', 200, 'pictogram/hazard/ISO_7010_W060.png', 1, 60, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(61, 'ISO_7010_W061', 'Sazlık ya da batak / derin çamur veya silt', 200, 'pictogram/hazard/ISO_7010_W061.png', 1, 61, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(62, 'ISO_7010_W062', 'Uçurtma sörfü', 200, 'pictogram/hazard/ISO_7010_W062.png', 1, 62, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(63, 'ISO_7010_W063', 'Parasailing (çekmeli paraşütle)', 200, 'pictogram/hazard/ISO_7010_W063.png', 1, 63, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(64, 'ISO_7010_W064', 'Kuvvetli rüzgâr', 200, 'pictogram/hazard/ISO_7010_W064.png', 1, 64, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(65, 'ISO_7010_W065', 'Yüksek dalga ya da büyük kırılan dalga', 200, 'pictogram/hazard/ISO_7010_W065.png', 1, 65, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(66, 'ISO_7010_W066', 'Derin raflı plaj', 200, 'pictogram/hazard/ISO_7010_W066.png', 1, 66, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(67, 'ISO_7010_W067', 'Timsahlar', 200, 'pictogram/hazard/ISO_7010_W067.png', 1, 67, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(68, 'ISO_7010_W068', 'Yüzen yüzeyden inerken ya da çıkarırken suya düşme tehlikesi', 200, 'pictogram/hazard/ISO_7010_W068.png', 1, 68, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(69, 'ISO_7010_W069', 'Denizanası', 200, 'pictogram/hazard/ISO_7010_W069.png', 1, 69, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(70, 'ISO_7010_W070', 'Basamak aşağı', 200, 'pictogram/hazard/ISO_7010_W070.png', 1, 70, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(71, 'ISO_7010_W071', 'Sağlık riski oluşturan madde ya da karışım', 200, 'pictogram/hazard/ISO_7010_W071.png', 1, 71, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(72, 'ISO_7010_W072', 'Çevresel tehlike oluşturabilecek madde ya da karışım', 200, 'pictogram/hazard/ISO_7010_W072.png', 1, 72, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(73, 'ISO_7010_W073', 'Büyük ölçekli yangın bölgesi', 200, 'pictogram/hazard/ISO_7010_W073.png', 1, 73, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(74, 'ISO_7010_W074', 'Hortum bölgesi', 200, 'pictogram/hazard/ISO_7010_W074.png', 1, 74, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(75, 'ISO_7010_W075', 'Aktif volkan bölgesi', 200, 'pictogram/hazard/ISO_7010_W075.png', 1, 75, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(76, 'ISO_7010_W076', 'Moloz akışı bölgesi', 200, 'pictogram/hazard/ISO_7010_W076.png', 1, 76, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(77, 'ISO_7010_W077', 'Sel bölgesi', 200, 'pictogram/hazard/ISO_7010_W077.png', 1, 77, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(78, 'ISO_7010_W078', 'Heyelan bölgesi', 200, 'pictogram/hazard/ISO_7010_W078.png', 1, 78, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(79, 'ISO_7010_W079', 'Sıcak içerik', 200, 'pictogram/hazard/ISO_7010_W079.png', 1, 79, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(80, 'ISO_7010_W080', 'Sıcak buhar', 200, 'pictogram/hazard/ISO_7010_W080.png', 1, 80, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(81, 'ISO_7010_W087', 'Yüksek ses seviyesi', 200, 'pictogram/hazard/ISO_7010_W087.png', 1, 81, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(82, 'ISO_7010_W088', 'Dönen bıçaklar', 200, 'pictogram/hazard/ISO_7010_W088.png', 1, 82, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(83, 'ISO_7010_W089', 'Dönen dişliler', 200, 'pictogram/hazard/ISO_7010_W089.png', 1, 83, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(84, 'ISO_7010_M001', 'Genel zorunlu eylem', 201, 'pictogram/mandatory/ISO_7010_M001.png', 1, 1, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(85, 'ISO_7010_M002', 'Kullanma kılavuzuna bakılmalı', 201, 'pictogram/mandatory/ISO_7010_M002.png', 1, 2, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(86, 'ISO_7010_M003', 'Kulak koruyucu takılmalı', 201, 'pictogram/mandatory/ISO_7010_M003.png', 1, 3, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(87, 'ISO_7010_M004', 'Göz koruyucu takılmalı', 201, 'pictogram/mandatory/ISO_7010_M004.png', 1, 4, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(88, 'ISO_7010_M005', 'Topraklama terminaline bağlantı yapılmalı', 201, 'pictogram/mandatory/ISO_7010_M005.png', 1, 5, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(89, 'ISO_7010_M006', 'Fiş elektrik prizinden çekilmeli', 201, 'pictogram/mandatory/ISO_7010_M006.png', 1, 6, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(90, 'ISO_7010_M007', 'Opak göz koruyucu takılmalı', 201, 'pictogram/mandatory/ISO_7010_M007.png', 1, 7, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(91, 'ISO_7010_M008', 'Ayak koruyucu giyilmeli', 201, 'pictogram/mandatory/ISO_7010_M008.png', 1, 8, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(92, 'ISO_7010_M009', 'El koruyucu giyilmeli', 201, 'pictogram/mandatory/ISO_7010_M009.png', 1, 9, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(93, 'ISO_7010_M010', 'Vücut koruyucu giyilmeli', 201, 'pictogram/mandatory/ISO_7010_M010.png', 1, 10, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(94, 'ISO_7010_M011', 'Eller yıkanmalı', 201, 'pictogram/mandatory/ISO_7010_M011.png', 1, 11, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(95, 'ISO_7010_M012', 'Korkuluk kullanılmalı', 201, 'pictogram/mandatory/ISO_7010_M012.png', 1, 12, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(96, 'ISO_7010_M013', 'Yüz siperi takılmalı', 201, 'pictogram/mandatory/ISO_7010_M013.png', 1, 13, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(97, 'ISO_7010_M014', 'Baş koruyucu takılmalı', 201, 'pictogram/mandatory/ISO_7010_M014.png', 1, 14, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(98, 'ISO_7010_M015', 'Yüksek görünürlüklü giysi giyilmeli', 201, 'pictogram/mandatory/ISO_7010_M015.png', 1, 15, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(99, 'ISO_7010_M016', 'Maske takılmalı', 201, 'pictogram/mandatory/ISO_7010_M016.png', 1, 16, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(100, 'ISO_7010_M017', 'Solunum koruyucu takılmalı', 201, 'pictogram/mandatory/ISO_7010_M017.png', 1, 17, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(101, 'ISO_7010_M018', 'Emniyet kemeri takılmalı', 201, 'pictogram/mandatory/ISO_7010_M018.png', 1, 18, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(102, 'ISO_7010_M019', 'Kaynak maskesi takılmalı', 201, 'pictogram/mandatory/ISO_7010_M019.png', 1, 19, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(103, 'ISO_7010_M020', 'Emniyet kemeri bağlanmalı', 201, 'pictogram/mandatory/ISO_7010_M020.png', 1, 20, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(104, 'ISO_7010_M021', 'Bakım veya onarım öncesi bağlantı kesilmeli', 201, 'pictogram/mandatory/ISO_7010_M021.png', 1, 21, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(105, 'ISO_7010_M022', 'Koruyucu bariyer krem kullanılmalı', 201, 'pictogram/mandatory/ISO_7010_M022.png', 1, 22, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(106, 'ISO_7010_M023', 'Yaya köprüsü kullanılmalı', 201, 'pictogram/mandatory/ISO_7010_M023.png', 1, 23, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(107, 'ISO_7010_M024', 'Yürüyüş yolu kullanılmalı', 201, 'pictogram/mandatory/ISO_7010_M024.png', 1, 24, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(108, 'ISO_7010_M025', 'Bebekler opak göz koruyucu ile korunmalı', 201, 'pictogram/mandatory/ISO_7010_M025.png', 1, 25, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(109, 'ISO_7010_M026', 'Koruyucu önlük kullanılmalı', 201, 'pictogram/mandatory/ISO_7010_M026.png', 1, 26, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(110, 'ISO_7010_M027', 'Korumayı kontrol edin', 201, 'pictogram/mandatory/ISO_7010_M027.png', 1, 27, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(111, 'ISO_7010_M028', 'Kilitli tutun', 201, 'pictogram/mandatory/ISO_7010_M028.png', 1, 28, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(112, 'ISO_7010_M029', 'Korna çalın', 201, 'pictogram/mandatory/ISO_7010_M029.png', 1, 29, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(113, 'ISO_7010_M030', 'Çöp kutusunu kullanın', 201, 'pictogram/mandatory/ISO_7010_M030.png', 1, 30, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(114, 'ISO_7010_M031', 'Tezgah testeresi koruyucusunu kullanın', 201, 'pictogram/mandatory/ISO_7010_M031.png', 1, 31, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(115, 'ISO_7010_M032', 'Anti-statik ayakkabı giyilmeli', 201, 'pictogram/mandatory/ISO_7010_M032.png', 1, 32, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(116, 'ISO_7010_M033', 'Emniyet barını kapatın', 201, 'pictogram/mandatory/ISO_7010_M033.png', 1, 33, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(117, 'ISO_7010_M034', 'Emniyet barını açın', 201, 'pictogram/mandatory/ISO_7010_M034.png', 1, 34, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(118, 'ISO_7010_M035', 'Düşme durumunda hemen çekme yolundan ayrılın', 201, 'pictogram/mandatory/ISO_7010_M035.png', 1, 35, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(119, 'ISO_7010_M036', 'Kayak uçlarını kaldırın', 201, 'pictogram/mandatory/ISO_7010_M036.png', 1, 36, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(120, 'ISO_7010_M037', 'Uygun zamanda kapakları kapatın ve kilitleyin', 201, 'pictogram/mandatory/ISO_7010_M037.png', 1, 37, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(121, 'ISO_7010_M038', 'Motoru uygun zamanda çalıştırın', 201, 'pictogram/mandatory/ISO_7010_M038.png', 1, 38, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(122, 'ISO_7010_M039', 'Cankurtaran botunu uygun zamanda suya indirin', 201, 'pictogram/mandatory/ISO_7010_M039.png', 1, 39, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(123, 'ISO_7010_M040', 'Can salını uygun zamanda suya indirin', 201, 'pictogram/mandatory/ISO_7010_M040.png', 1, 40, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(124, 'ISO_7010_M041', 'Kurtarma botunu uygun zamanda suya indirin', 201, 'pictogram/mandatory/ISO_7010_M041.png', 1, 41, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(125, 'ISO_7010_M042', 'Halatları uygun zamanda serbest bırakın', 201, 'pictogram/mandatory/ISO_7010_M042.png', 1, 42, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(126, 'ISO_7010_M043', 'Püstürkme sistemini uygun zamanda başlatın', 201, 'pictogram/mandatory/ISO_7010_M043.png', 1, 43, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(127, 'ISO_7010_M044', 'Fırlatma öncesi hava destek sistemini çalıştır', 201, 'pictogram/mandatory/ISO_7010_M044.png', 1, 44, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(128, 'ISO_7010_M045', 'Halatları serbest bırakın', 201, 'pictogram/mandatory/ISO_7010_M045.png', 1, 45, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(129, 'ISO_7010_M046', 'Gaz tüplerini sabitleyin', 201, 'pictogram/mandatory/ISO_7010_M046.png', 1, 46, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(130, 'ISO_7010_M047', 'Solunum ekipmanı kullanın', 201, 'pictogram/mandatory/ISO_7010_M047.png', 1, 47, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(131, 'ISO_7010_M048', 'Gaz dedektörü kullanın', 201, 'pictogram/mandatory/ISO_7010_M048.png', 1, 48, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(132, 'ISO_7010_M049', 'Spor için kişisel koruyucu ekipman kullanın', 201, 'pictogram/mandatory/ISO_7010_M049.png', 1, 49, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(133, 'ISO_7010_M050', 'Kızaktan sola inin', 201, 'pictogram/mandatory/ISO_7010_M050.png', 1, 50, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(134, 'ISO_7010_M051', 'Kızaktan sağa inin', 201, 'pictogram/mandatory/ISO_7010_M051.png', 1, 51, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(135, 'ISO_7010_M052', 'Mesafeyi koruyun', 201, 'pictogram/mandatory/ISO_7010_M052.png', 1, 52, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(136, 'ISO_7010_M053', 'Kişisel yüzdürme cihazı (can yeleği) takın', 201, 'pictogram/mandatory/ISO_7010_M053.png', 1, 53, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(137, 'ISO_7010_M054', 'Suda çocukları gözetim altında tutun', 201, 'pictogram/mandatory/ISO_7010_M054.png', 1, 54, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(138, 'ISO_7010_M055', 'Çocukların erişemeyeceği yerde saklayın', 201, 'pictogram/mandatory/ISO_7010_M055.png', 1, 55, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(139, 'ISO_7010_M056', 'Girmeden önce ve girerken havalandırın', 201, 'pictogram/mandatory/ISO_7010_M056.png', 1, 56, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(140, 'ISO_7010_M057', 'Sürekli havalandırmayı sağlayın', 201, 'pictogram/mandatory/ISO_7010_M057.png', 1, 57, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(141, 'ISO_7010_M058', 'Sadece dışarıda bir gözetmenle girin', 201, 'pictogram/mandatory/ISO_7010_M058.png', 1, 58, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(142, 'ISO_7010_M059', 'Laboratuvar önlüğü giyilmeli', 201, 'pictogram/mandatory/ISO_7010_M059.png', 1, 59, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(143, 'ISO_7010_M060', 'Araba/el arabası kolunu tutun', 201, 'pictogram/mandatory/ISO_7010_M060.png', 1, 60, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(144, 'ISO_7010_M061', 'Ellerinizi dezenfekte edin', 201, 'pictogram/mandatory/ISO_7010_M061.png', 1, 61, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(145, 'ISO_7010_M062', 'Yüzeyi dezenfekte edin', 201, 'pictogram/mandatory/ISO_7010_M062.png', 1, 62, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(146, 'ISO_7010_M068', 'Hareketli makine parçaları kilitlenmeli', 201, 'pictogram/mandatory/ISO_7010_M068.png', 1, 63, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(147, 'ISO_7010_M069', 'Aletler sabitlenmeli / bağlanmalı', 201, 'pictogram/mandatory/ISO_7010_M069.png', 1, 64, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(148, 'ISO_7010_M070', 'Aydıntlatma kullanılmalı', 201, 'pictogram/mandatory/ISO_7010_M070.png', 1, 65, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(149, 'ISO_7010_M071', 'Devrilme önleyici tertibat kullanılmalı', 201, 'pictogram/mandatory/ISO_7010_M071.png', 1, 66, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(150, 'ISO_7010_M072', 'Dekontaminasyon duşu kullanılmalı', 201, 'pictogram/mandatory/ISO_7010_M072.png', 1, 67, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0);

-- Dumping structure for table check.procedure
DROP TABLE IF EXISTS `procedure`;
CREATE TABLE IF NOT EXISTS `procedure` (
  `id` int NOT NULL AUTO_INCREMENT,
  `company_id` int NOT NULL DEFAULT '0',
  `procedure_id` int NOT NULL DEFAULT '0',
  `facility_id` int NOT NULL DEFAULT '0',
  `unit` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `no` varchar(55) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reference` varchar(155) COLLATE utf8mb4_general_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `notes` varchar(1000) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `steps` varchar(1000) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `removes` varchar(1000) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `version` int NOT NULL DEFAULT '0',
  `revised_at` timestamp NULL DEFAULT NULL,
  `revised_by` int NOT NULL DEFAULT '0',
  `prepared_at` timestamp(3) NULL DEFAULT NULL,
  `prepared_by` int NOT NULL DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL DEFAULT '0',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table check.procedure: ~3 rows (approximately)
INSERT INTO `procedure` (`id`, `company_id`, `procedure_id`, `facility_id`, `unit`, `no`, `reference`, `status`, `notes`, `steps`, `removes`, `version`, `revised_at`, `revised_by`, `prepared_at`, `prepared_by`, `deleted_at`, `deleted_by`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 1, 0, 1, 'Unite', '1', 'Referans', 1, 'aa', 'aaaxxxxxxx', 'hebelexxx', 1, NULL, 0, '2025-10-13 09:00:00.000', 3, NULL, NULL, '2026-12-19 11:10:53', 0, '2026-12-19 13:52:30', 0),
	(2, 0, 0, 1, '1', '2', '2SBNZY', 0, NULL, NULL, NULL, 0, NULL, 0, NULL, 3, NULL, NULL, '2026-12-19 12:31:16', 0, '2026-12-19 12:31:16', 0),
	(5, 0, 0, 1, '1', '5', '1X2PVS', 0, NULL, NULL, NULL, 0, NULL, 0, NULL, 3, NULL, NULL, '2026-12-19 12:34:37', 0, '2026-12-19 12:34:37', 0);

-- Dumping structure for table check.procedure_approver
DROP TABLE IF EXISTS `procedure_approver`;
CREATE TABLE IF NOT EXISTS `procedure_approver` (
  `id` int NOT NULL AUTO_INCREMENT,
  `procedure_id` int NOT NULL DEFAULT '0',
  `employee_id` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table check.procedure_approver: ~2 rows (approximately)
INSERT INTO `procedure_approver` (`id`, `procedure_id`, `employee_id`) VALUES
	(1, 1, 1),
	(2, 1, 2),
	(3, 2, 7),
	(5, 5, 7);

-- Dumping structure for table check.procedure_directive
DROP TABLE IF EXISTS `procedure_directive`;
CREATE TABLE IF NOT EXISTS `procedure_directive` (
  `id` int NOT NULL AUTO_INCREMENT,
  `procedure_id` int NOT NULL DEFAULT '0',
  `source_id` int NOT NULL DEFAULT '0',
  `no` int NOT NULL,
  `order` int NOT NULL DEFAULT '0',
  `application_method` varchar(1000) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `control_method` varchar(1000) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table check.procedure_directive: ~1 rows (approximately)
INSERT INTO `procedure_directive` (`id`, `procedure_id`, `source_id`, `no`, `order`, `application_method`, `control_method`) VALUES
	(1, 1, 1, 2, 1, 'E2 vanasını kapatın ve kilitleyin. Yan sütunda gösterilen EKED ekipmanlarını kullanın.', 'Kilitlenen enerji noktasının kontrolünü, cihazın çalıştırma butonuna basarak sağlayınız. İlgili cihaz çalışmayacaktır.');

-- Dumping structure for table check.procedure_image
DROP TABLE IF EXISTS `procedure_image`;
CREATE TABLE IF NOT EXISTS `procedure_image` (
  `id` int NOT NULL AUTO_INCREMENT,
  `procedure_id` int NOT NULL DEFAULT '0',
  `image_id` int NOT NULL DEFAULT '0',
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `length` int NOT NULL DEFAULT '0',
  `order` int NOT NULL DEFAULT '0',
  `image_style` varchar(155) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `image_rotate` int NOT NULL DEFAULT '0',
  `dimension_style` varchar(155) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `dimension_portrait` tinyint(1) NOT NULL DEFAULT '0',
  `dimension_ratio` varchar(55) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table check.procedure_image: ~2 rows (approximately)
INSERT INTO `procedure_image` (`id`, `procedure_id`, `image_id`, `image`, `length`, `order`, `image_style`, `image_rotate`, `dimension_style`, `dimension_portrait`, `dimension_ratio`) VALUES
	(1, 1, 0, 'procedure/1.jpg', 1, 1, NULL, 0, NULL, 0, '11'),
	(2, 1, 0, 'procedure/2.jpg', 1, 2, '{"width":"4427px","top":"-1802px","left":"-1913px","transform":"rotate(0deg)"}', 0, '{"width":"512px","height":"512px"}', 0, '11'),
	(3, 1, 2, 'procedure/efc042bbf79b41c20e106ae23678ebef.png', 0, 0, NULL, 0, NULL, 0, NULL);

-- Dumping structure for table check.procedure_pictogram
DROP TABLE IF EXISTS `procedure_pictogram`;
CREATE TABLE IF NOT EXISTS `procedure_pictogram` (
  `id` int NOT NULL AUTO_INCREMENT,
  `procedure_id` int NOT NULL DEFAULT '0',
  `pictogram_id` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table check.procedure_pictogram: ~10 rows (approximately)
INSERT INTO `procedure_pictogram` (`id`, `procedure_id`, `pictogram_id`) VALUES
	(1, 1, 24),
	(2, 1, 12),
	(3, 1, 1),
	(4, 1, 91),
	(5, 1, 92),
	(6, 1, 93),
	(7, 1, 99),
	(8, 1, 97),
	(9, 1, 87),
	(10, 1, 86);

-- Dumping structure for table check.region
DROP TABLE IF EXISTS `region`;
CREATE TABLE IF NOT EXISTS `region` (
  `id` int NOT NULL AUTO_INCREMENT,
  `company_id` int NOT NULL DEFAULT '0',
  `name` varchar(155) COLLATE utf8mb4_general_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL DEFAULT '0',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table check.region: ~0 rows (approximately)

-- Dumping structure for table check.source
DROP TABLE IF EXISTS `source`;
CREATE TABLE IF NOT EXISTS `source` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(155) COLLATE utf8mb4_general_ci NOT NULL,
  `abbr` varchar(55) COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `color` varchar(55) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `order` int NOT NULL DEFAULT '0',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL DEFAULT '0',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table check.source: ~9 rows (approximately)
INSERT INTO `source` (`id`, `name`, `abbr`, `image`, `color`, `order`, `deleted_at`, `deleted_by`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'Elektrik', 'E', 'source/electric.invert.png', '#FF0000', 1, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(2, 'Buhar', 'B', 'source/steam.invert.png', '#FFA500', 2, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(3, 'Hidrolik', 'H', 'source/hydraulic.invert.png', '#A52A2A', 3, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(4, 'Pnömatik', 'P', 'source/pneumatic.invert.png', '#0000FF', 4, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(5, 'Gaz', 'G', 'source/gas.invert.png', '#800080', 5, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(6, 'Kimyasal', 'K', 'source/chemical.invert.png', '#00AAAA', 6, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(7, 'Kinetik', 'K', 'source/kinetic.invert.png', '#808080', 7, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(8, 'Vana', 'V', 'source/valf.invert.png', '#FFFFFF', 8, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0),
	(9, 'Su', 'S', 'source/water.invert.png', '#00AA00', 9, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0);

-- Dumping structure for table check.unit
DROP TABLE IF EXISTS `unit`;
CREATE TABLE IF NOT EXISTS `unit` (
  `id` int NOT NULL AUTO_INCREMENT,
  `facility_id` int NOT NULL DEFAULT '0',
  `name` varchar(155) COLLATE utf8mb4_general_ci NOT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL DEFAULT '0',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table check.unit: ~0 rows (approximately)

-- Dumping structure for table check.user
DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(55) COLLATE utf8mb4_general_ci NOT NULL,
  `surname` varchar(55) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(155) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `deleted_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL DEFAULT '0',
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table check.user: ~1 rows (approximately)
INSERT INTO `user` (`id`, `name`, `surname`, `email`, `password`, `status`, `deleted_at`, `deleted_by`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
	(1, 'Name', 'Surname', 'admin@example.com', '$argon2id$v=19$m=65536,t=4,p=1$OG5zekZDaGVHNUtrYk8wNQ$3MWTEKPsdw/22SnIHFIrwFuAhQatwLs4U08wURa/VMQ', 1, NULL, NULL, '2026-12-19 11:10:52', 0, '2026-12-19 11:10:52', 0);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
