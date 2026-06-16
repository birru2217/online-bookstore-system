-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: May 21, 2026 at 04:15 PM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bhu_clearance_db`
--
CREATE DATABASE IF NOT EXISTS `bhu_clearance_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `bhu_clearance_db`;

-- --------------------------------------------------------

--
-- Table structure for table `clearances`
--

DROP TABLE IF EXISTS `clearances`;
CREATE TABLE IF NOT EXISTS `clearances` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `office` enum('library','cafeteria','dormitory','finance','sports') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','cleared','hold') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `updated_by` int DEFAULT NULL,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_student_office` (`student_id`,`office`),
  KEY `fk_clr_user` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=64 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clearances`
--

INSERT INTO `clearances` (`id`, `student_id`, `office`, `status`, `remarks`, `updated_by`, `updated_at`) VALUES
(1, 1, 'sports', 'hold', 'University Sport Kit not returned.', 6, '2026-05-21 12:14:45'),
(2, 1, 'finance', 'cleared', 'No outstanding balance.', 5, '2026-05-21 12:14:44'),
(3, 1, 'dormitory', 'hold', 'Room blanket not returned.', 4, '2026-05-21 12:14:44'),
(4, 1, 'cafeteria', 'cleared', 'Cafeteria tray returned.', 3, '2026-05-21 12:14:44'),
(5, 1, 'library', 'cleared', 'All books returned.', 2, '2026-05-21 12:14:44'),
(6, 2, 'sports', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(7, 2, 'finance', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(8, 2, 'dormitory', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(9, 2, 'cafeteria', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(10, 2, 'library', 'hold', '1 Java Programming book missing.', 2, '2026-05-21 12:14:45'),
(11, 3, 'sports', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(12, 3, 'finance', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(13, 3, 'dormitory', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(14, 3, 'cafeteria', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(15, 3, 'library', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(16, 4, 'sports', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(17, 4, 'finance', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(18, 4, 'dormitory', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(19, 4, 'cafeteria', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(20, 4, 'library', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(21, 5, 'sports', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(22, 5, 'finance', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(23, 5, 'dormitory', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(24, 5, 'cafeteria', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(25, 5, 'library', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(26, 6, 'sports', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(27, 6, 'finance', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(28, 6, 'dormitory', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(29, 6, 'cafeteria', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(30, 6, 'library', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(31, 7, 'sports', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(32, 7, 'finance', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(33, 7, 'dormitory', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(34, 7, 'cafeteria', 'pending', NULL, NULL, '2026-05-21 12:14:44'),
(35, 7, 'library', 'pending', NULL, NULL, '2026-05-21 12:14:44');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

DROP TABLE IF EXISTS `departments`;
CREATE TABLE IF NOT EXISTS `departments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `college` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `code`, `name`, `college`) VALUES
(1, 'CSE', 'Computer Science & Engineering', 'College of Informatics'),
(2, 'IT', 'Information Technology', 'College of Informatics'),
(3, 'ACC', 'Accounting & Finance', 'College of Business'),
(4, 'MGT', 'Management', 'College of Business'),
(5, 'ME', 'Mechanical Engineering', 'College of Engineering');

-- --------------------------------------------------------

--
-- Table structure for table `final_approval`
--

DROP TABLE IF EXISTS `final_approval`;
CREATE TABLE IF NOT EXISTS `final_approval` (
  `student_id` int NOT NULL,
  `dept_status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `dept_remarks` text COLLATE utf8mb4_unicode_ci,
  `request_reason` text COLLATE utf8mb4_unicode_ci,
  `dept_approved_by` int DEFAULT NULL,
  `dept_approved_at` datetime DEFAULT NULL,
  `registrar_status` enum('pending','approved') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `registrar_approved_by` int DEFAULT NULL,
  `registrar_approved_at` datetime DEFAULT NULL,
  `certificate_code` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`student_id`),
  KEY `fk_fa_dept_user` (`dept_approved_by`),
  KEY `fk_fa_reg_user` (`registrar_approved_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `final_approval`
--

INSERT INTO `final_approval` (`student_id`, `dept_status`, `dept_remarks`, `request_reason`, `dept_approved_by`, `dept_approved_at`, `registrar_status`, `registrar_approved_by`, `registrar_approved_at`, `certificate_code`) VALUES
(1, 'pending', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL),
(2, 'pending', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL),
(3, 'pending', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL),
(4, 'pending', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL),
(5, 'pending', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL),
(6, 'pending', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL),
(7, 'pending', NULL, NULL, NULL, NULL, 'pending', NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_notif_student` (`student_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

DROP TABLE IF EXISTS `students`;
CREATE TABLE IF NOT EXISTS `students` (
  `id` int NOT NULL AUTO_INCREMENT,
  `student_id` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender` enum('M','F') COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `program` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `year` int DEFAULT NULL,
  `department_id` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `student_id` (`student_id`),
  KEY `fk_student_dept` (`department_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `student_id`, `password_hash`, `full_name`, `gender`, `email`, `phone`, `program`, `year`, `department_id`, `created_at`) VALUES
(1, 'BHU/0001/16', '$2y$12$s.SE4C0LZXvBBPU5LE3.euxR1b6Nl96FT/kdK1kYvRpJ6jwnDVzb.', 'Sara Demisse', 'F', 'sara@bhu.edu.et', '0911000001', 'Regular', 4, 1, '2026-05-21 12:14:44'),
(2, 'BHU/0002/16', '$2y$12$s.SE4C0LZXvBBPU5LE3.euxR1b6Nl96FT/kdK1kYvRpJ6jwnDVzb.', 'Yonas Tesfaye', 'M', 'yonas@bhu.edu.et', '0911000002', 'Regular', 4, 1, '2026-05-21 12:14:44'),
(3, 'BHU/0003/16', '$2y$12$s.SE4C0LZXvBBPU5LE3.euxR1b6Nl96FT/kdK1kYvRpJ6jwnDVzb.', 'Rahel Mekonnen', 'F', 'rahel@bhu.edu.et', '0911000003', 'Regular', 3, 2, '2026-05-21 12:14:44'),
(4, 'BHU/0004/16', '$2y$12$s.SE4C0LZXvBBPU5LE3.euxR1b6Nl96FT/kdK1kYvRpJ6jwnDVzb.', 'Kebede Worku', 'M', 'kebede@bhu.edu.et', '0911000004', 'Regular', 4, 3, '2026-05-21 12:14:44'),
(5, 'BHU/0005/16', '$2y$12$s.SE4C0LZXvBBPU5LE3.euxR1b6Nl96FT/kdK1kYvRpJ6jwnDVzb.', 'Liya Tariku', 'F', 'liya@bhu.edu.et', '0911000005', 'Regular', 4, 3, '2026-05-21 12:14:44'),
(6, 'BHU/0006/16', '$2y$12$s.SE4C0LZXvBBPU5LE3.euxR1b6Nl96FT/kdK1kYvRpJ6jwnDVzb.', 'Nathan Assefa', 'M', 'nathan@bhu.edu.et', '0911000006', 'Regular', 4, 4, '2026-05-21 12:14:44'),
(7, 'BHU/0007/16', '$2y$12$s.SE4C0LZXvBBPU5LE3.euxR1b6Nl96FT/kdK1kYvRpJ6jwnDVzb.', 'Marta Bekele', 'F', 'marta@bhu.edu.et', '0911000007', 'Regular', 4, 5, '2026-05-21 12:14:44');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','library','cafeteria','dormitory','finance','sports','depthead','registrar') COLLATE utf8mb4_unicode_ci NOT NULL,
  `office` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `department_id` int DEFAULT NULL,
  `experience_years` int NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  KEY `fk_user_dept` (`department_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password_hash`, `full_name`, `role`, `office`, `department_id`, `experience_years`, `created_at`) VALUES
(1, 'admin', '$2y$12$s.SE4C0LZXvBBPU5LE3.euxR1b6Nl96FT/kdK1kYvRpJ6jwnDVzb.', 'System Administrator', 'admin', NULL, NULL, 0, '2026-05-21 12:14:44'),
(2, 'library', '$2y$12$s.SE4C0LZXvBBPU5LE3.euxR1b6Nl96FT/kdK1kYvRpJ6jwnDVzb.', 'Abebe Bekele', 'library', 'library', NULL, 0, '2026-05-21 12:14:44'),
(3, 'cafeteria', '$2y$12$s.SE4C0LZXvBBPU5LE3.euxR1b6Nl96FT/kdK1kYvRpJ6jwnDVzb.', 'Hawi Tadesse', 'cafeteria', 'cafeteria', NULL, 0, '2026-05-21 12:14:44'),
(4, 'dormitory', '$2y$12$s.SE4C0LZXvBBPU5LE3.euxR1b6Nl96FT/kdK1kYvRpJ6jwnDVzb.', 'Chala Diriba', 'dormitory', 'dormitory', NULL, 0, '2026-05-21 12:14:44'),
(5, 'finance', '$2y$12$s.SE4C0LZXvBBPU5LE3.euxR1b6Nl96FT/kdK1kYvRpJ6jwnDVzb.', 'Selamawit Girma', 'finance', 'finance', NULL, 0, '2026-05-21 12:14:44'),
(6, 'sports', '$2y$12$s.SE4C0LZXvBBPU5LE3.euxR1b6Nl96FT/kdK1kYvRpJ6jwnDVzb.', 'Dawit Lemma', 'sports', 'sports', NULL, 0, '2026-05-21 12:14:44'),
(7, 'depthead_cse', '$2y$12$s.SE4C0LZXvBBPU5LE3.euxR1b6Nl96FT/kdK1kYvRpJ6jwnDVzb.', 'Dr. Mulugeta Hailu', 'depthead', NULL, 1, 0, '2026-05-21 12:14:44'),
(8, 'depthead_acc', '$2y$12$s.SE4C0LZXvBBPU5LE3.euxR1b6Nl96FT/kdK1kYvRpJ6jwnDVzb.', 'Dr. Tigist Alemu', 'depthead', NULL, 3, 0, '2026-05-21 12:14:44'),
(9, 'registrar', '$2y$12$s.SE4C0LZXvBBPU5LE3.euxR1b6Nl96FT/kdK1kYvRpJ6jwnDVzb.', 'Mr. Solomon Worku', 'registrar', NULL, NULL, 0, '2026-05-21 12:14:44');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `clearances`
--
ALTER TABLE `clearances`
  ADD CONSTRAINT `fk_clr_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_clr_user` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `final_approval`
--
ALTER TABLE `final_approval`
  ADD CONSTRAINT `fk_fa_dept_user` FOREIGN KEY (`dept_approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_fa_reg_user` FOREIGN KEY (`registrar_approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_fa_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `fk_notif_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `fk_student_dept` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_user_dept` FOREIGN KEY (`department_id`) REFERENCES `departments` (`id`) ON DELETE SET NULL;
--
-- Database: `bookstore`
--
CREATE DATABASE IF NOT EXISTS `bookstore` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `bookstore`;

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `admin_id` int UNSIGNED DEFAULT NULL,
  `user_id` int UNSIGNED DEFAULT NULL,
  `event` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `admin_id` (`admin_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `admin_id`, `user_id`, `event`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 1, NULL, 'settings.update', 'Updated super admin settings', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-20 16:05:12'),
(2, 1, NULL, 'settings.update', 'Updated super admin settings', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-05-21 10:09:06');

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','super_admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `created_by` int UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `created_by` (`created_by`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password_hash`, `role`, `created_by`, `created_at`) VALUES
(1, 'Site Admin', 'gemeda@gmail.com', '$2y$12$myFe4Io.SeNRU9AELgBC0.L8ZkvRtiYjIXHp9bnW6/Jdn4ua0QgLy', 'super_admin', NULL, '2026-05-20 09:25:15'),
(2, 'Gemeda Kefa', 'geme@gmail.com', '$2y$10$XC0wTAcOvZ9ty4mwD.hWJOSrfuoyUrdqwnysIdRP.i9S9vDf7wMaO', 'admin', 1, '2026-05-20 09:33:49'),
(3, 'Eyasu Guta', 'eyasu12@gmail.com', '$2y$10$YtI48tuc13mT6yaTy1o4EuWbLgDZEkIJ.SE142Ho7Dtg//pG9Ca72', 'admin', 1, '2026-05-21 08:05:00'),
(4, 'Temkin Mifta', 'temkin@gmail.com', '$2y$10$OoZPnhP1woo.rBQWka.wsOxc1h/6HV85mfySComWxqOQJ42Gfyi.u', 'admin', 1, '2026-05-21 08:06:12');

-- --------------------------------------------------------

--
-- Table structure for table `admin_permissions`
--

DROP TABLE IF EXISTS `admin_permissions`;
CREATE TABLE IF NOT EXISTS `admin_permissions` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin_roles`
--

DROP TABLE IF EXISTS `admin_roles`;
CREATE TABLE IF NOT EXISTS `admin_roles` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `slug` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `api_keys`
--

DROP TABLE IF EXISTS `api_keys`;
CREATE TABLE IF NOT EXISTS `api_keys` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `key_hash` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `scopes` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'read',
  `status` enum('active','revoked','expired') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `last_used_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `key_hash` (`key_hash`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `backup_jobs`
--

DROP TABLE IF EXISTS `backup_jobs`;
CREATE TABLE IF NOT EXISTS `backup_jobs` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `backup_type` enum('database','files') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'database',
  `status` enum('pending','running','completed','failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `completed_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

DROP TABLE IF EXISTS `books`;
CREATE TABLE IF NOT EXISTS `books` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `author` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `isbn` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(10,2) NOT NULL,
  `stock` int UNSIGNED NOT NULL DEFAULT '0',
  `category_id` int UNSIGNED NOT NULL,
  `subcategory_id` int UNSIGNED DEFAULT NULL,
  `cover_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pdf_file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `isbn` (`isbn`),
  KEY `category_id` (`category_id`),
  KEY `author` (`author`),
  KEY `price` (`price`),
  KEY `subcategory_id` (`subcategory_id`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `title`, `author`, `isbn`, `description`, `price`, `stock`, `category_id`, `subcategory_id`, `cover_image`, `pdf_file`, `created_at`) VALUES
(1, 'The Quiet Library', 'A. Morgan', '9780000000011', 'A literary mystery set in a small-town library.', 14.99, 24, 1, 1, NULL, NULL, '2026-05-20 09:25:15'),
(6, 'Python programming language', 'By Tutorials Point', NULL, 'This book is designed for software programmers who need to learn Python\r\nprogramming language from scratch.', 5.00, 10, 6, NULL, 'd89e73cf5c9b4c30.png', '', '2026-05-20 09:53:07'),
(7, 'Android programming', 'By Tutorials Point', NULL, 'This book has been prepared for beginners to help them understand basic \r\nAndroid programming. After completing this book, you will find yourself at a \r\nmoderate level of expertise in Android programming from where you can take \r\nyourself to next levels.', 6.00, 10, 6, NULL, '1cc1900c2bd3ec3c.png', NULL, '2026-05-20 09:56:34'),
(8, 'Hypertext Preprocessor (PHP) programming language', 'By Tutorials Point', NULL, 'This book has been designed to meet the requirements of all those readers who are \r\nkeen to learn the basics of PHP.', 6.00, 10, 6, NULL, 'd50001963fc05946.png', 'pdf_f8ff5e7f169b4abc.pdf', '2026-05-20 09:59:55'),
(9, 'JavaScript programming language', 'By Tutorials Point', NULL, 'This book has been prepared for JavaScript beginners to help them \r\nunderstand the basic functionality of JavaScript to build dynamic web pages and \r\nweb applications.', 5.00, 10, 6, NULL, '5b19a3a650c8964f.png', NULL, '2026-05-20 10:01:46'),
(10, 'HTML5', 'By Tutorials Point', NULL, 'This book has been designed for beginners in HTML5 to make them understand the \r\nbasic-to-advanced concepts of the subject.', 6.00, 10, 6, NULL, '5221c7c2bad47ea3.png', 'pdf_8c375fda0cd4dba1.pdf', '2026-05-20 10:09:32'),
(11, 'CSS', 'By Tutorials Point', NULL, 'This book will help both students as well as professionals who want to make their \r\nwebsites or personal blogs more attractive.', 5.00, 15, 6, NULL, '4edd0e17213e15c0.png', 'pdf_44b49dd2794b0fdd.pdf', '2026-05-20 10:11:15'),
(12, 'C++ programming language', 'By Tutorials Point', NULL, 'This book has been prepared for the beginners to help them understand the \r\nbasic to advanced concepts related to C++.', 5.99, 15, 6, NULL, 'cd37322573714aeb.png', 'pdf_dc59fd2545e805be.pdf', '2026-05-20 10:13:02'),
(13, 'C# programming language', 'By Tutorials Point', '100000000000000000', 'This book has been prepared for the beginners to help them understand basics of \r\nc# Programming.', 3.96, 10, 6, NULL, '84e9296265f3e36c.png', NULL, '2026-05-20 10:28:14'),
(14, 'Hyper Text Markup Language (HTML)', 'By Tutorials Point', NULL, 'This book is designed for the aspiring Web Designers and Developers with a need to \r\nunderstand the HTML in enough detail along with its simple overview, and practical \r\nexamples. This book will give you enough ingredients to start with HTML from where \r\nyou can take yourself at higher level of expertise.', 5.99, 21, 6, NULL, '4311f57caa6853ed.png', NULL, '2026-05-20 10:51:25'),
(15, 'Cagginoo', 'Caalaa Warquu Laayyeetiin', NULL, 'Bissii Walaloo', 7.00, 10, 7, NULL, 'c0dbbe2e1ea09472.png', 'pdf_5aa444e944a3ff5f.pdf', '2026-05-20 12:32:38'),
(16, 'Coqorsa Abdii', 'Galataa Tsaggaa Naggasaa', NULL, 'Coqorsa Abdii kan abdii kuteef abdii laattee kan abdii qabuuf abdii \r\ndabalti.', 7.99, 0, 7, NULL, 'c16c3ca864c784a8.png', 'pdf_0784f952f1188c0e.pdf', '2026-05-20 12:36:28'),
(17, 'Can’t Hurt Me', 'David Goggins', NULL, 'To unshackle your mind. Ditch the victim’s mentality forever.\r\nOwn all aspects of your life completely. Build an unbreakable foundation.', 4.99, 15, 10, NULL, '329ad2fc2b9d95af.png', NULL, '2026-05-20 12:39:22'),
(18, 'FALMII DHUGAA', 'Amaanu’eel Oljirraa', NULL, 'Osoo namootni baayyeen soba dhiisanii dhugaa\r\nhordofanii silaa jireenyi akka amma kana hin\r\nqaala’u ture.', 5.99, 11, 7, NULL, 'a738269b9bf412fb.png', 'pdf_b46d1607fa7dc292.pdf', '2026-05-20 12:43:22'),
(19, 'Firii', 'Siifan Biraanuu', NULL, 'Asoosama Gabaabaa', 4.99, 20, 7, NULL, '96c16d1bf3244d2d.png', 'pdf_014adcf45c3f3861.pdf', '2026-05-20 12:45:37'),
(20, 'Ganda Beeyladootaa', 'Joorji Oorweel', NULL, 'Kitaabni kuni kitaaba ‘Animal Farm’ © 1945 irraa, heeyyama \r\n‘Orwell Foundation’ irraa argameen gara Afaan Oromootti kan \r\nhiikameedha.', 15.00, 10, 7, NULL, '99847245aaecc148.png', NULL, '2026-05-20 12:48:27'),
(21, 'Jijjiirraa Hojii', 'Bilisummaa Shibbiruu Galataa', NULL, '', 9.99, 15, 7, NULL, '2cc13a640387ce3a.png', 'pdf_031edd7537ad8042.pdf', '2026-05-20 13:02:52'),
(22, 'Mil’uu Miliquu', 'Guutaa Rabbirraa Baqqaanaa', NULL, 'Asoosama Dheeraa', 8.99, 14, 7, NULL, '4b808b37726de1dc.png', 'pdf_dd0b305a2bd9498d.pdf', '2026-05-20 13:05:18'),
(23, 'NUUBIYYAA', 'IISAA HUSEEN', NULL, 'Asoosama gabaabaa', 6.99, 15, 7, NULL, '665477485e957a05.png', 'pdf_4cdabb069c1d1419.pdf', '2026-05-20 13:08:35'),
(24, 'OF ILAALLEE', 'Amaanu’eel Oljirraa', NULL, 'Ani gooftaa biraa hin qabu, gooftaan kiyya uummata\r\nOromooti', 6.98, 20, 7, NULL, '2ec00d5cc2fb8b9f.png', 'pdf_60035508737661af.pdf', '2026-05-20 13:10:49'),
(25, 'RAKKINNI HAA RAKKATU', 'Abdiisaa Ejjetaa Uuchee', NULL, '‘Waa’ keessa ‘waa’ jira\r\n‘Waa’ keessaa ‘waa’ baasi \r\n‘Waa’ keessaa ‘waa’ dhabdu\r\n“Waa!” jedhii asaasi!', 9.99, 15, 7, NULL, '0fe414b91d75549e.png', 'pdf_6472167574a398b7.pdf', '2026-05-20 13:12:50'),
(27, 'ታላላቅ ሰዎች', 'ከበደ ምካኤል', NULL, '', 9.99, 20, 9, NULL, '0afc825484c5bb5d.png', NULL, '2026-05-20 13:52:36'),
(28, 'መሪነት', 'ዶ.ር መስፍን ባንታየሁ', NULL, '', 20.00, 15, 9, NULL, '335aa9072db33148.png', NULL, '2026-05-20 14:12:18'),
(29, 'ጃኩሊን', 'አጋታ ክርስቲ', NULL, '', 12.00, 20, 9, NULL, '47a3d50dc6e82a2e.png', NULL, '2026-05-20 14:14:51'),
(31, 'የሰዎችን አዕምሮ የማንበብ ጥበብ', 'ሎብሳንግ ራምፓ', NULL, '', 9.99, 20, 9, NULL, 'bbdb126b1db1ccf4.png', NULL, '2026-05-20 14:22:19'),
(32, '12 Rules for Life', 'Jordan Peterson', NULL, '', 5.00, 15, 10, NULL, '83a0a8bb6cea44af.png', NULL, '2026-05-20 15:43:44'),
(33, 'Che Guevara A Biography', 'Richard L. Harris', 'ISBN: 978-0-313-3591', '', 14.90, 20, 10, NULL, '186ddfae66773060.png', 'pdf_6fab5c528ebc2c1c.pdf', '2026-05-20 15:46:46'),
(34, 'The Bear on the Stairs', 'Kathryn Harper', NULL, '', 9.98, 20, 5, NULL, 'b92df2410933c803.png', NULL, '2026-05-20 15:52:37'),
(35, 'The Camping Trip', 'Kirstie Grainger', NULL, '', 10.00, 20, 5, NULL, '752a1c4a238dfa63.png', NULL, '2026-05-20 15:55:52'),
(36, 'The Legend of King Arthur', 'Juliette Saumande', NULL, '', 10.00, 15, 5, NULL, 'ea0a8f86c86343f9.png', NULL, '2026-05-20 15:58:13'),
(37, 'Lost and Found', 'Danielle Steel', NULL, '', 6.02, 31, 1, NULL, '30754f32a7a22b97.png', 'pdf_fa412d506be7cab0.pdf', '2026-05-20 16:02:25'),
(38, 'Hibernate Notes For Professionals', 'GoalKiker', NULL, '', 9.97, 19, 6, NULL, 'adc775a1e4397706.png', 'pdf_2f86e9cb0511bba3.pdf', '2026-05-21 09:50:30');

-- --------------------------------------------------------

--
-- Table structure for table `book_purchases`
--

DROP TABLE IF EXISTS `book_purchases`;
CREATE TABLE IF NOT EXISTS `book_purchases` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int UNSIGNED NOT NULL,
  `book_id` int UNSIGNED NOT NULL,
  `order_id` int UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`,`book_id`),
  KEY `book_id` (`book_id`),
  KEY `order_id` (`order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `book_purchases`
--

INSERT INTO `book_purchases` (`id`, `user_id`, `book_id`, `order_id`, `created_at`) VALUES
(1, 1, 1, 1, '2026-05-20 09:31:16'),
(2, 1, 18, 2, '2026-05-20 12:59:26'),
(3, 3, 18, 3, '2026-05-21 08:17:02'),
(4, 5, 18, 5, '2026-05-21 09:47:16');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

DROP TABLE IF EXISTS `cart`;
CREATE TABLE IF NOT EXISTS `cart` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int UNSIGNED NOT NULL,
  `book_id` int UNSIGNED NOT NULL,
  `quantity` int UNSIGNED NOT NULL DEFAULT '1',
  `added_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`,`book_id`),
  KEY `book_id` (`book_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`) VALUES
(1, 'Fiction', 'fiction'),
(2, 'Non-Fiction', 'non-fiction'),
(3, 'Science', 'science'),
(4, 'Technology', 'technology'),
(5, 'Children', 'children'),
(6, 'Programming', 'programming'),
(7, 'Afaan Oromo', 'afaan-oromo'),
(9, 'Amharic', 'amharic'),
(10, 'English', 'english');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int UNSIGNED NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` enum('pending','paid','shipped','delivered','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `shipping_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `shipping_addr` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `shipping_phone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `status`, `shipping_name`, `shipping_addr`, `shipping_phone`, `created_at`) VALUES
(1, 1, 14.99, 'paid', 'Ayana', 'bhu', '0900000000', '2026-05-20 09:30:50'),
(2, 1, 29.95, 'paid', 'Ayana', 'bhu', '0900000000', '2026-05-20 12:59:02'),
(3, 3, 5.99, 'paid', 'temkin', 'jima', '0900000001', '2026-05-21 08:16:16'),
(4, 4, 5.99, 'pending', 'test', 'bhu', '0911223344', '2026-05-21 09:22:29'),
(5, 5, 5.99, 'paid', 'test2', 'bhu', '0911223344', '2026-05-21 09:46:45');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` int UNSIGNED NOT NULL,
  `book_id` int UNSIGNED NOT NULL,
  `quantity` int UNSIGNED NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  KEY `book_id` (`book_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `book_id`, `quantity`, `unit_price`) VALUES
(1, 1, 1, 1, 14.99),
(2, 2, 18, 5, 5.99),
(3, 3, 18, 1, 5.99),
(4, 4, 18, 1, 5.99),
(5, 5, 18, 1, 5.99);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE IF NOT EXISTS `payments` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` int UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `method` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'card',
  `card_last4` char(4) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('pending','completed','failed') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `transaction_ref` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `transaction_ref` (`transaction_ref`),
  KEY `order_id` (`order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `amount`, `method`, `card_last4`, `status`, `transaction_ref`, `created_at`) VALUES
(1, 1, 14.99, 'card', '1111', 'completed', 'C2D8321D77576A40', '2026-05-20 09:31:16'),
(2, 2, 29.95, 'card', '1111', 'completed', 'F66EB58287442E8B', '2026-05-20 12:59:26'),
(3, 3, 5.99, 'card', '1111', 'completed', 'F64EDB401F201A49', '2026-05-21 08:17:02'),
(4, 5, 5.99, 'card', '1111', 'completed', '15CC44C1EBC889B7', '2026-05-21 09:47:16');

-- --------------------------------------------------------

--
-- Table structure for table `recently_viewed`
--

DROP TABLE IF EXISTS `recently_viewed`;
CREATE TABLE IF NOT EXISTS `recently_viewed` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int UNSIGNED NOT NULL,
  `book_id` int UNSIGNED NOT NULL,
  `viewed_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`,`book_id`),
  KEY `book_id` (`book_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `recently_viewed`
--

INSERT INTO `recently_viewed` (`id`, `user_id`, `book_id`, `viewed_at`) VALUES
(1, 1, 18, '2026-05-20 13:00:08'),
(2, 3, 18, '2026-05-21 08:18:23'),
(7, 4, 18, '2026-05-21 09:21:33'),
(8, 4, 36, '2026-05-21 09:30:06'),
(9, 5, 18, '2026-05-21 09:47:37');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
CREATE TABLE IF NOT EXISTS `reviews` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int UNSIGNED NOT NULL,
  `book_id` int UNSIGNED NOT NULL,
  `rating` tinyint UNSIGNED NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`,`book_id`),
  KEY `book_id` (`book_id`)
) ;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `book_id`, `rating`, `body`, `created_at`) VALUES
(1, 3, 18, 5, '', '2026-05-21 08:18:23');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

DROP TABLE IF EXISTS `role_permissions`;
CREATE TABLE IF NOT EXISTS `role_permissions` (
  `role_id` int UNSIGNED NOT NULL,
  `permission_id` int UNSIGNED NOT NULL,
  PRIMARY KEY (`role_id`,`permission_id`),
  KEY `permission_id` (`permission_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
CREATE TABLE IF NOT EXISTS `settings` (
  `k` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `v` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `group` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`k`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`k`, `v`, `group`, `updated_at`) VALUES
('activity_logs', '0', 'general', '2026-05-20 16:05:12'),
('ai_generated_descriptions', '0', 'general', '2026-05-20 16:05:12'),
('ai_recommendations', '0', 'general', '2026-05-20 16:05:12'),
('allow_admin_creation', '0', 'general', '2026-05-20 16:05:12'),
('allow_registration', '1', 'general', '2026-05-20 09:28:26'),
('api_key_management', '0', 'general', '2026-05-20 16:05:12'),
('api_settings', '0', 'general', '2026-05-20 16:05:12'),
('ban_users', '0', 'general', '2026-05-20 16:05:12'),
('bank_transfer_details', '', 'general', '2026-05-20 16:05:12'),
('bank_transfer_enabled', '1', 'general', '2026-05-21 10:09:06'),
('banner_management', '0', 'general', '2026-05-20 16:05:12'),
('blog_management', '0', 'general', '2026-05-20 16:05:12'),
('book_performance_metrics', '0', 'general', '2026-05-20 16:05:12'),
('book_visibility', 'public', 'general', '2026-05-20 16:05:12'),
('cache_management', '0', 'general', '2026-05-20 16:05:12'),
('category_management', '0', 'general', '2026-05-20 16:05:12'),
('chapa_api_key', '', 'general', '2026-05-20 16:05:12'),
('chapa_enabled', '1', 'general', '2026-05-21 10:09:06'),
('chat_assistant', '0', 'general', '2026-05-20 16:05:12'),
('contact_email', 'support@pagenest.test', 'general', '2026-05-20 09:28:26'),
('coupon_management', '0', 'general', '2026-05-20 16:05:12'),
('cron_jobs', '0', 'general', '2026-05-20 16:05:12'),
('csrf_protection', '0', 'general', '2026-05-20 16:05:12'),
('currency', 'USD', 'general', '2026-05-20 16:05:12'),
('currency_conversion', '1', 'general', '2026-05-21 10:09:06'),
('currency_symbol', '$', 'general', '2026-05-20 09:28:26'),
('database_backup', '0', 'general', '2026-05-20 16:05:12'),
('default_language', 'en', 'general', '2026-05-20 16:05:12'),
('device_tracking', '0', 'general', '2026-05-20 16:05:12'),
('discount_system', '0', 'general', '2026-05-20 16:05:12'),
('email_from_address', '', 'general', '2026-05-20 16:05:12'),
('email_verification', '0', 'general', '2026-05-20 16:05:12'),
('encryption_settings', '0', 'general', '2026-05-20 16:05:12'),
('error_monitoring', '0', 'general', '2026-05-20 16:05:12'),
('export_reports', '0', 'general', '2026-05-20 16:05:12'),
('featured_books_manager', '0', 'general', '2026-05-20 16:05:12'),
('file_upload_limit_mb', '100', 'general', '2026-05-20 16:05:12'),
('firewall_enabled', '0', 'general', '2026-05-20 16:05:12'),
('free_shipping_threshold', '', 'general', '2026-05-20 16:05:12'),
('ga_tracking_id', '', 'general', '2026-05-20 16:05:12'),
('guest_checkout', '0', 'general', '2026-05-20 16:05:12'),
('homepage_hero_subtitle', '', 'general', '2026-05-20 16:05:12'),
('homepage_hero_title', '', 'general', '2026-05-20 16:05:12'),
('inventory_management', '0', 'general', '2026-05-20 16:05:12'),
('ip_blacklist', '', 'general', '2026-05-20 16:05:12'),
('login_attempt_limit', '', 'general', '2026-05-20 16:05:12'),
('login_logs', '0', 'general', '2026-05-20 16:05:12'),
('low_stock_alert_threshold', '', 'general', '2026-05-20 16:05:12'),
('maintenance_mode', '0', 'general', '2026-05-20 09:28:26'),
('meta_keywords', '', 'general', '2026-05-20 16:05:12'),
('newsletter_provider', '', 'general', '2026-05-20 16:05:12'),
('newsletter_settings', '0', 'general', '2026-05-20 16:05:12'),
('order_confirmation_subject', '', 'general', '2026-05-20 16:05:12'),
('password_min_length', '', 'general', '2026-05-20 16:05:12'),
('password_require_symbol', '0', 'general', '2026-05-20 16:05:12'),
('password_reset_subject', '', 'general', '2026-05-20 16:05:12'),
('payment_environment', 'sandbox', 'general', '2026-05-20 16:05:12'),
('payment_logging', '1', 'general', '2026-05-21 10:09:06'),
('paypal_client_id', '', 'general', '2026-05-20 16:05:12'),
('paypal_enabled', '1', 'general', '2026-05-21 10:09:05'),
('paypal_secret', '', 'general', '2026-05-20 16:05:12'),
('paywall_enabled', '1', 'general', '2026-05-20 09:28:26'),
('paywall_message', 'Purchase this book to read or download the PDF.', 'general', '2026-05-20 09:28:26'),
('personalized_recommendations', '0', 'general', '2026-05-20 16:05:12'),
('registration_enabled', '0', 'general', '2026-05-20 16:05:12'),
('revenue_reports', '0', 'general', '2026-05-20 16:05:12'),
('role_permissions_enabled', '0', 'general', '2026-05-20 16:05:12'),
('sales_analytics', '0', 'general', '2026-05-20 16:05:12'),
('seo_controls', '0', 'general', '2026-05-20 16:05:12'),
('session_timeout', '', 'general', '2026-05-20 16:05:12'),
('shipping_fee', '', 'general', '2026-05-20 16:05:12'),
('site_description', '', 'general', '2026-05-20 16:05:12'),
('site_name', 'PageNest Bookstore', 'general', '2026-05-20 09:28:26'),
('smart_search', '0', 'general', '2026-05-20 16:05:12'),
('smtp_host', '', 'general', '2026-05-20 16:05:12'),
('smtp_password', '', 'general', '2026-05-20 16:05:12'),
('smtp_port', '', 'general', '2026-05-20 16:05:12'),
('smtp_username', '', 'general', '2026-05-20 16:05:12'),
('sql_injection_protection', '0', 'general', '2026-05-20 16:05:12'),
('storage_limit_gb', '15', 'general', '2026-05-20 16:05:12'),
('stripe_enabled', '1', 'general', '2026-05-21 10:09:05'),
('stripe_public_key', '', 'general', '2026-05-20 16:05:12'),
('stripe_secret_key', '', 'general', '2026-05-20 16:05:12'),
('system_logs', '0', 'general', '2026-05-20 16:05:12'),
('tax_percentage', '', 'general', '2026-05-20 16:05:12'),
('telebirr_enabled', '1', 'general', '2026-05-21 10:09:06'),
('telebirr_shopid', '', 'general', '2026-05-20 16:05:12'),
('timezone', 'UTC', 'general', '2026-05-20 16:05:12'),
('transaction_fee_percent', '', 'general', '2026-05-20 16:05:12'),
('two_factor_auth', '0', 'general', '2026-05-20 16:05:12'),
('user_activity_dashboard', '0', 'general', '2026-05-20 16:05:12'),
('visitor_tracking', '0', 'general', '2026-05-20 16:05:12'),
('welcome_email_subject', '', 'general', '2026-05-20 16:05:12');

-- --------------------------------------------------------

--
-- Table structure for table `subcategories`
--

DROP TABLE IF EXISTS `subcategories`;
CREATE TABLE IF NOT EXISTS `subcategories` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` int UNSIGNED NOT NULL,
  `name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `category_id` (`category_id`,`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subcategories`
--

INSERT INTO `subcategories` (`id`, `category_id`, `name`, `slug`) VALUES
(1, 1, 'Mystery', 'mystery'),
(2, 1, 'Romance', 'romance'),
(3, 4, 'Programming', 'programming'),
(4, 4, 'AI & ML', 'ai-ml');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `phone`, `address`, `created_at`) VALUES
(1, 'Ayana', 'ayana@gmail.com', '$2y$10$QKE877NDV1t34ChyUKQ74u/HjEuYslaB/6eO4DDoj1BVqOvNkKQ4e', NULL, NULL, '2026-05-20 09:30:14'),
(2, 'temkin', 'temkin@gmail.com', '$2y$10$r09ZGrCpPbKip5XyvAZx8uaTYwg6g//mbOy6lZ3oawdlZRkB3uvuO', NULL, NULL, '2026-05-21 08:13:48'),
(3, 'temkin', 'temkin2@gmail.com', '$2y$10$jVlyel933axCiGLRPefO/udb4EaASW14s.jOA9A/EOqoOC4fWFgI6', NULL, NULL, '2026-05-21 08:14:59'),
(4, 'test', 'test@gmail.com', '$2y$10$bqkj9W2yd7c/..xxrOsfaOuHyHZ39i3oCcZvxYTOw8vUvYBcsWH8u', NULL, NULL, '2026-05-21 09:21:19'),
(5, 'test2', 'test2@gmail.com', '$2y$10$oNMKBcGiPA73CtDMZQ4yf.cy6kSAC.XUs2QlPU7p/bFDfaF.HM.Qa', NULL, NULL, '2026-05-21 09:43:46');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

DROP TABLE IF EXISTS `wishlist`;
CREATE TABLE IF NOT EXISTS `wishlist` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int UNSIGNED NOT NULL,
  `book_id` int UNSIGNED NOT NULL,
  `added_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`,`book_id`),
  KEY `book_id` (`book_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wishlist`
--

INSERT INTO `wishlist` (`id`, `user_id`, `book_id`, `added_at`) VALUES
(1, 3, 18, '2026-05-21 08:18:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books` ADD FULLTEXT KEY `ft_title_author_desc` (`title`,`author`,`description`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `activity_logs_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `admins_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `admins` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `books_ibfk_2` FOREIGN KEY (`subcategory_id`) REFERENCES `subcategories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `book_purchases`
--
ALTER TABLE `book_purchases`
  ADD CONSTRAINT `book_purchases_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `book_purchases_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `book_purchases_ibfk_3` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `recently_viewed`
--
ALTER TABLE `recently_viewed`
  ADD CONSTRAINT `recently_viewed_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `recently_viewed_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `admin_roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_permissions_ibfk_2` FOREIGN KEY (`permission_id`) REFERENCES `admin_permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD CONSTRAINT `subcategories_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `wishlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlist_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE;
--
-- Database: `gemify`
--
CREATE DATABASE IF NOT EXISTS `gemify` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `gemify`;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faqs`
--

DROP TABLE IF EXISTS `faqs`;
CREATE TABLE IF NOT EXISTS `faqs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `question` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `sort_order`) VALUES
(1, 'Are all gemstones certified?', 'Yes. Every stone over 0.50 ct is accompanied by an original GIA, SSEF, or Gübelin laboratory report. Smaller stones carry Gemify\'s in-house provenance documentation.', 1),
(2, 'Where do your gems come from?', 'We work directly with vetted mining cooperatives in Botswana, Sri Lanka, Colombia, Myanmar, and Mozambique. Every parcel is fully traceable from mine to vault.', 2),
(3, 'Can I commission a bespoke piece?', 'Absolutely. Patron and Maison members work one-on-one with our master jewelers in Antwerp and Jaipur to create heirloom pieces from a chosen stone.', 3),
(4, 'What is your return policy?', 'All purchases include a 14-day inspection period. Return any stone — in original sealed condition — for a full refund, no questions asked.', 4),
(5, 'Do you ship internationally?', 'Yes, we deliver to over 70 countries via Brink\'s, Malca-Amit, and FedEx Custom Critical, with full insurance and a signature requirement.', 5);

-- --------------------------------------------------------

--
-- Table structure for table `features`
--

DROP TABLE IF EXISTS `features`;
CREATE TABLE IF NOT EXISTS `features` (
  `id` int NOT NULL AUTO_INCREMENT,
  `icon` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `features`
--

INSERT INTO `features` (`id`, `icon`, `title`, `description`, `sort_order`) VALUES
(1, 'shield', 'GIA Certified', 'Every stone arrives with an independent grading report from the Gemological Institute of America.', 1),
(2, 'award', 'Master Gemologists', 'Curated by a team with over 120 years of combined experience across four continents.', 2),
(3, 'truck', 'Insured Worldwide Delivery', 'Hand-couriered, fully insured to your door — anywhere from Geneva to Tokyo.', 3),
(4, 'spark', 'Ethically Sourced', 'Traceable origin, fair-trade mining partners, and zero conflict guarantee on every gem.', 4);

-- --------------------------------------------------------

--
-- Table structure for table `gems`
--

DROP TABLE IF EXISTS `gems`;
CREATE TABLE IF NOT EXISTS `gems` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `carat` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `origin` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price_cents` bigint NOT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tone_class` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gems`
--

INSERT INTO `gems` (`id`, `name`, `carat`, `origin`, `price_cents`, `image_url`, `tone_class`, `sort_order`, `created_at`) VALUES
(1, 'Imperial Diamond', '2.04 ct', 'Botswana', 4850000, 'assets/gem-diamond.jpg', 'from-white/30 to-white/5', 1, '2026-05-19 14:53:45'),
(2, 'Royal Blue Sapphire', '3.10 ct', 'Kashmir', 7280000, 'assets/gem-sapphire.jpg', 'from-blue-500/40 to-blue-900/10', 2, '2026-05-19 14:53:45'),
(3, 'Colombian Emerald', '2.65 ct', 'Muzo Mine', 5420000, 'assets/gem-emerald.jpg', 'from-emerald-400/40 to-emerald-900/10', 3, '2026-05-19 14:53:45'),
(4, 'Pigeon Blood Ruby', '1.92 ct', 'Mogok, Burma', 6140000, 'assets/gem-ruby.jpg', 'from-red-500/40 to-red-900/10', 4, '2026-05-19 14:53:45');

-- --------------------------------------------------------

--
-- Table structure for table `membership_tiers`
--

DROP TABLE IF EXISTS `membership_tiers`;
CREATE TABLE IF NOT EXISTS `membership_tiers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price_label` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `suffix` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `cta_label` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `featured` tinyint(1) DEFAULT '0',
  `sort_order` int DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `membership_tiers`
--

INSERT INTO `membership_tiers` (`id`, `name`, `price_label`, `suffix`, `description`, `cta_label`, `featured`, `sort_order`) VALUES
(1, 'Connoisseur', 'Free', NULL, 'Begin your collection with curated weekly gem alerts.', 'Join Free', 0, 1),
(2, 'Patron', '$240', '/yr', 'For serious collectors and bespoke commissions.', 'Become a Patron', 1, 2),
(3, 'Maison', 'On request', NULL, 'Trade access for jewelers, designers, and estates.', 'Apply for Maison', 0, 3);

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
CREATE TABLE IF NOT EXISTS `testimonials` (
  `id` int NOT NULL AUTO_INCREMENT,
  `quote` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int DEFAULT '0',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `quote`, `name`, `role`, `sort_order`) VALUES
(1, 'Gemify found a Kashmir sapphire I\'d been searching for over a decade. Service that rivals the great auction houses.', 'Eleanora Vance', 'Private Collector, London', 1),
(2, 'The provenance documentation was extraordinary. I\'ve worked with the top houses — this is in another tier.', 'Marcus Holloway', 'Estate Jeweler, NYC', 2),
(3, 'A flawless emerald, delivered to Singapore in 48 hours. The presentation alone was a piece of theatre.', 'Aiko Tanaka', 'Designer, Tanaka Atelier', 3);

-- --------------------------------------------------------

--
-- Table structure for table `tier_features`
--

DROP TABLE IF EXISTS `tier_features`;
CREATE TABLE IF NOT EXISTS `tier_features` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tier_id` int NOT NULL,
  `label` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `tier_id` (`tier_id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tier_features`
--

INSERT INTO `tier_features` (`id`, `tier_id`, `label`, `sort_order`) VALUES
(1, 1, 'Weekly new arrivals', 1),
(2, 1, 'Market price index', 2),
(3, 1, 'Public auction previews', 3),
(4, 2, 'Private gem previews', 1),
(5, 2, 'Concierge sourcing', 2),
(6, 2, 'Quarterly atelier visits', 3),
(7, 2, 'Insured loan service', 4),
(8, 3, 'Wholesale pricing', 1),
(9, 3, 'Memo terms available', 2),
(10, 3, 'Dedicated gemologist', 3),
(11, 3, 'Custom cutting service', 4);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tier_features`
--
ALTER TABLE `tier_features`
  ADD CONSTRAINT `tier_features_ibfk_1` FOREIGN KEY (`tier_id`) REFERENCES `membership_tiers` (`id`) ON DELETE CASCADE;
--
-- Database: `gkstudio`
--
CREATE DATABASE IF NOT EXISTS `gkstudio` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `gkstudio`;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `display_order` int DEFAULT '0',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_slug` (`slug`),
  KEY `idx_order` (`display_order`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `icon`, `display_order`, `is_active`, `created_at`) VALUES
(1, 'Drama', 'drama', 'Emotional and dramatic storytelling', 'fa-masks-theater', 1, 1, '2026-05-19 19:18:13'),
(2, 'Comedy', 'comedy', 'Light-hearted and funny content', 'fa-face-laugh-beam', 2, 1, '2026-05-19 19:18:13'),
(3, 'Romance', 'romance', 'Love stories and romantic dramas', 'fa-heart', 3, 1, '2026-05-19 19:18:13'),
(4, 'Action', 'action', 'Action-packed thrillers', 'fa-explosion', 4, 1, '2026-05-19 19:18:13'),
(5, 'Thriller', 'thriller', 'Suspenseful and thrilling stories', 'fa-skull', 5, 1, '2026-05-19 19:18:13'),
(6, 'Horror', 'horror', 'Scary and horror content', 'fa-ghost', 6, 1, '2026-05-19 19:18:13'),
(7, 'Family', 'family', 'Family-friendly entertainment', 'fa-people-roof', 7, 1, '2026-05-19 19:18:13'),
(8, 'Documentary', 'documentary', 'Real stories and documentaries', 'fa-earth-africa', 8, 1, '2026-05-19 19:18:13'),
(9, 'Historical', 'historical', 'Ethiopian historical dramas', 'fa-landmark', 9, 1, '2026-05-19 19:18:13'),
(10, 'Musical', 'musical', 'Music and dance themed content', 'fa-music', 10, 1, '2026-05-19 19:18:13');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_read` (`is_read`),
  KEY `idx_date` (`created_at` DESC)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `content_types`
--

DROP TABLE IF EXISTS `content_types`;
CREATE TABLE IF NOT EXISTS `content_types` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `content_types`
--

INSERT INTO `content_types` (`id`, `name`, `slug`, `description`, `icon`, `created_at`) VALUES
(1, 'Movie', 'movie', 'Full-length feature films', 'fa-film', '2026-05-19 19:18:13'),
(2, 'Series', 'series', 'Multi-episode drama series', 'fa-tv', '2026-05-19 19:18:13'),
(3, 'Sitcom', 'sitcom', 'Comedy series and sitcoms', 'fa-face-laugh', '2026-05-19 19:18:13'),
(4, 'Short Film', 'short-film', 'Short film productions', 'fa-clapperboard', '2026-05-19 19:18:13'),
(5, 'Documentary', 'documentary', 'Documentary films and series', 'fa-camera', '2026-05-19 19:18:13');

-- --------------------------------------------------------

--
-- Table structure for table `episodes`
--

DROP TABLE IF EXISTS `episodes`;
CREATE TABLE IF NOT EXISTS `episodes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `season_id` int NOT NULL,
  `episode_number` int NOT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `thumbnail_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `duration_minutes` int DEFAULT NULL,
  `views_count` int DEFAULT '0',
  `air_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_season_episode` (`season_id`,`episode_number`),
  KEY `idx_season` (`season_id`),
  KEY `idx_air_date` (`air_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `films`
--

DROP TABLE IF EXISTS `films`;
CREATE TABLE IF NOT EXISTS `films` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(220) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_title` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `poster_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `banner_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `trailer_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content_type_id` int NOT NULL,
  `release_year` int DEFAULT NULL,
  `duration_minutes` int DEFAULT NULL COMMENT 'NULL for series',
  `language` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Amharic',
  `subtitle_languages` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Comma-separated: English,Amharic,Afaan Oromo',
  `rating` decimal(3,1) DEFAULT '0.0' COMMENT '0.0 - 10.0',
  `vote_count` int DEFAULT '0',
  `views_count` int DEFAULT '0',
  `status` enum('upcoming','ongoing','completed','cancelled') COLLATE utf8mb4_unicode_ci DEFAULT 'ongoing',
  `is_featured` tinyint(1) DEFAULT '0',
  `is_trending` tinyint(1) DEFAULT '0',
  `director` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `production_company` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT 'Ethiopia',
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `content_type_id` (`content_type_id`),
  KEY `created_by` (`created_by`),
  KEY `idx_slug` (`slug`),
  KEY `idx_rating` (`rating` DESC),
  KEY `idx_views` (`views_count` DESC),
  KEY `idx_featured` (`is_featured`),
  KEY `idx_trending` (`is_trending`),
  KEY `idx_year` (`release_year`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `films`
--

INSERT INTO `films` (`id`, `title`, `slug`, `original_title`, `description`, `short_description`, `poster_url`, `banner_url`, `trailer_url`, `content_type_id`, `release_year`, `duration_minutes`, `language`, `subtitle_languages`, `rating`, `vote_count`, `views_count`, `status`, `is_featured`, `is_trending`, `director`, `production_company`, `country`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Yewendoch Gude', 'yewendoch-gude', 'የወንዶች ጉድ', 'A gripping drama following three friends navigating life, love, and loss in modern Addis Ababa. Their bonds are tested when a secret from the past threatens to destroy everything they have built together.', 'Three friends face life-changing secrets in Addis Ababa', 'assets/images/movie1.png', 'assets/images/hero-banner.png', NULL, 1, 2024, 120, 'Amharic', NULL, 8.7, 1520, 45000, 'completed', 1, 1, 'Haile Gerima', 'GK Productions', 'Ethiopia', NULL, '2026-05-19 19:18:13', '2026-05-19 19:18:13'),
(2, 'Betoch', 'betoch', 'ቤቶች', 'Ethiopia\'s beloved family sitcom returns with more hilarious adventures of the extended family dealing with everyday life, cultural clashes between tradition and modernity, and the universal challenges of living under one roof.', 'Ethiopia\'s favorite family sitcom', 'assets/images/movie2.png', NULL, NULL, 3, 2023, NULL, 'Amharic', NULL, 9.1, 3200, 120000, 'ongoing', 1, 1, 'Abel Mulugeta', 'Ethiopian Broadcasting Corp', 'Ethiopia', NULL, '2026-05-19 19:18:13', '2026-05-19 19:18:13'),
(3, 'Fikir Eske Mekabir', 'fikir-eske-mekabir', 'ፍቅር እስከ መቃብር', 'An epic romantic series based on the classic Ethiopian novel. Set against the backdrop of feudal Ethiopia, this sweeping love story transcends class boundaries and social expectations, following the passionate but forbidden love between a noblewoman and a commoner.', 'A timeless love story set in feudal Ethiopia', 'assets/images/movie3.png', NULL, NULL, 2, 2024, NULL, 'Amharic', NULL, 9.4, 4100, 89000, 'ongoing', 1, 1, 'Kidane Alemayehu', 'Selam Productions', 'Ethiopia', NULL, '2026-05-19 19:18:13', '2026-05-19 19:18:13'),
(4, 'Difret', 'difret', 'ድፍረት', 'Based on true events, this powerful film tells the story of a young woman who defies tradition and fights for justice in a society where women\'s rights are often suppressed. Her courage sparks a national conversation about change.', 'A young woman fights for justice against tradition', 'assets/images/movie4.png', NULL, NULL, 1, 2023, 99, 'Amharic', NULL, 8.9, 890, 32000, 'completed', 0, 1, 'Zeresenay Berhane Mehari', 'Haile Gerima Films', 'Ethiopia', NULL, '2026-05-19 19:18:13', '2026-05-19 19:18:13'),
(5, 'Kezkaza Welafen', 'kezkaza-welafen', 'ከዝካዛ ወላፈን', 'A heartwarming comedy series about a young Ethiopian who returns home after years abroad, only to find that fitting back into his community is harder than he imagined. Cultural misunderstandings and hilarious situations ensue.', 'A hilarious return-to-home comedy series', 'assets/images/movie2.png', NULL, NULL, 3, 2024, NULL, 'Amharic', NULL, 8.3, 670, 28000, 'ongoing', 0, 0, 'Solomon Bekele', 'Laugh Factory ET', 'Ethiopia', NULL, '2026-05-19 19:18:13', '2026-05-19 19:18:13'),
(6, 'Tiru Work', 'tiru-work', 'ጥሩ ወርቅ', 'A historical drama depicting the life of Empress Tiru Work and the political intrigue of the Ethiopian imperial court. Lavish costumes and stunning scenery bring this important chapter of Ethiopian history to life.', 'The story of Empress Tiru Work comes alive', 'assets/images/movie1.png', NULL, NULL, 2, 2024, NULL, 'Amharic', NULL, 9.0, 1100, 52000, 'ongoing', 0, 1, 'Mikael Hailu', 'Royal Cinema Ethiopia', 'Ethiopia', NULL, '2026-05-19 19:18:13', '2026-05-19 19:18:13'),
(7, 'Ye Ethiopia Lij', 'ye-ethiopia-lij', 'የኢትዮጵያ ልጅ', 'A powerful documentary series exploring the diverse cultures, landscapes, and stories of Ethiopia. From the highlands of Tigray to the deserts of Afar, discover the soul of a nation through the eyes of its people.', 'Discover the soul of Ethiopia through its people', 'assets/images/movie3.png', NULL, NULL, 5, 2024, NULL, 'Amharic', NULL, 9.2, 560, 19000, 'ongoing', 0, 0, 'Samuel Yirga', 'Ethio Vision Media', 'Ethiopia', NULL, '2026-05-19 19:18:13', '2026-05-19 19:18:13'),
(8, 'Wof Kiber', 'wof-kiber', 'ወፍ ክብር', 'An action-packed thriller about an investigative journalist who uncovers a conspiracy that reaches the highest levels of power. Racing against time, he must expose the truth before those in power silence him forever.', 'A journalist races to expose a deadly conspiracy', 'assets/images/movie4.png', NULL, NULL, 1, 2025, 105, 'Amharic', NULL, 8.5, 420, 15000, 'completed', 1, 1, 'Dagmawi Abebe', 'Addis Films', 'Ethiopia', NULL, '2026-05-19 19:18:13', '2026-05-19 19:18:13');

-- --------------------------------------------------------

--
-- Table structure for table `film_cast`
--

DROP TABLE IF EXISTS `film_cast`;
CREATE TABLE IF NOT EXISTS `film_cast` (
  `id` int NOT NULL AUTO_INCREMENT,
  `film_id` int NOT NULL,
  `person_id` int NOT NULL,
  `character_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role_order` int DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_film_person` (`film_id`,`person_id`),
  KEY `idx_film` (`film_id`),
  KEY `idx_person` (`person_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `film_cast`
--

INSERT INTO `film_cast` (`id`, `film_id`, `person_id`, `character_name`, `role_order`) VALUES
(1, 1, 3, 'Hana', 1),
(2, 1, 6, 'Dagmawi', 2),
(3, 2, 2, 'Uncle Abebe', 1),
(4, 3, 3, 'Aziza', 1),
(5, 4, 5, 'Hirut', 1),
(6, 8, 6, 'Yohannes', 1);

-- --------------------------------------------------------

--
-- Table structure for table `film_categories`
--

DROP TABLE IF EXISTS `film_categories`;
CREATE TABLE IF NOT EXISTS `film_categories` (
  `film_id` int NOT NULL,
  `category_id` int NOT NULL,
  PRIMARY KEY (`film_id`,`category_id`),
  KEY `category_id` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `film_categories`
--

INSERT INTO `film_categories` (`film_id`, `category_id`) VALUES
(1, 1),
(3, 1),
(4, 1),
(6, 1),
(2, 2),
(5, 2),
(1, 3),
(3, 3),
(4, 4),
(8, 4),
(1, 5),
(4, 5),
(8, 5),
(2, 7),
(5, 7),
(7, 8),
(3, 9),
(6, 9);

-- --------------------------------------------------------

--
-- Table structure for table `film_crew`
--

DROP TABLE IF EXISTS `film_crew`;
CREATE TABLE IF NOT EXISTS `film_crew` (
  `id` int NOT NULL AUTO_INCREMENT,
  `film_id` int NOT NULL,
  `person_id` int NOT NULL,
  `role` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Director, Writer, Producer, etc.',
  PRIMARY KEY (`id`),
  KEY `idx_film` (`film_id`),
  KEY `idx_person` (`person_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `newsletter_subscribers`
--

DROP TABLE IF EXISTS `newsletter_subscribers`;
CREATE TABLE IF NOT EXISTS `newsletter_subscribers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) DEFAULT '1',
  `subscribed_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_email` (`email`),
  KEY `idx_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `people`
--

DROP TABLE IF EXISTS `people`;
CREATE TABLE IF NOT EXISTS `people` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `biography` text COLLATE utf8mb4_unicode_ci,
  `birth_date` date DEFAULT NULL,
  `nationality` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT 'Ethiopian',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `people`
--

INSERT INTO `people` (`id`, `name`, `slug`, `photo_url`, `biography`, `birth_date`, `nationality`, `is_active`, `created_at`) VALUES
(1, 'Haile Gerima', 'haile-gerima', NULL, 'Acclaimed Ethiopian filmmaker known for powerful storytelling and cultural narratives.', NULL, 'Ethiopian', 1, '2026-05-19 19:18:13'),
(2, 'Abel Mulugeta', 'abel-mulugeta', NULL, 'Popular Ethiopian comedian and actor, creator of hit sitcom series.', NULL, 'Ethiopian', 1, '2026-05-19 19:18:13'),
(3, 'Selam Tesfaye', 'selam-tesfaye', NULL, 'Award-winning Ethiopian actress known for her versatile performances in drama and romance.', NULL, 'Ethiopian', 1, '2026-05-19 19:18:13'),
(4, 'Mikael Hailu', 'mikael-hailu', NULL, 'Veteran Ethiopian director specializing in historical dramas.', NULL, 'Ethiopian', 1, '2026-05-19 19:18:13'),
(5, 'Tigist Worku', 'tigist-worku', NULL, 'Rising Ethiopian actress known for powerful performances in social dramas.', NULL, 'Ethiopian', 1, '2026-05-19 19:18:13'),
(6, 'Dagmawi Abebe', 'dagmawi-abebe', NULL, 'Ethiopian director known for thriller and action films.', NULL, 'Ethiopian', 1, '2026-05-19 19:18:13');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
CREATE TABLE IF NOT EXISTS `reviews` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `film_id` int NOT NULL,
  `rating` tinyint NOT NULL,
  `review_text` text COLLATE utf8mb4_unicode_ci,
  `is_spoiler` tinyint(1) DEFAULT '0',
  `is_approved` tinyint(1) DEFAULT '1',
  `helpful_count` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_user_film` (`user_id`,`film_id`),
  KEY `idx_film` (`film_id`),
  KEY `idx_user` (`user_id`),
  KEY `idx_rating` (`rating` DESC)
) ;

-- --------------------------------------------------------

--
-- Table structure for table `seasons`
--

DROP TABLE IF EXISTS `seasons`;
CREATE TABLE IF NOT EXISTS `seasons` (
  `id` int NOT NULL AUTO_INCREMENT,
  `film_id` int NOT NULL,
  `season_number` int NOT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `poster_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `release_year` int DEFAULT NULL,
  `episode_count` int DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_film_season` (`film_id`,`season_number`),
  KEY `idx_film` (`film_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seasons`
--

INSERT INTO `seasons` (`id`, `film_id`, `season_number`, `title`, `description`, `poster_url`, `release_year`, `episode_count`, `created_at`) VALUES
(1, 2, 1, 'Betoch Season 1', NULL, NULL, 2023, 26, '2026-05-19 19:18:13'),
(2, 2, 2, 'Betoch Season 2', NULL, NULL, 2024, 26, '2026-05-19 19:18:13'),
(3, 3, 1, 'Fikir Eske Mekabir - Part 1', NULL, NULL, 2024, 13, '2026-05-19 19:18:13'),
(4, 5, 1, 'Kezkaza Welafen Season 1', NULL, NULL, 2024, 13, '2026-05-19 19:18:13'),
(5, 6, 1, 'Tiru Work Season 1', NULL, NULL, 2024, 10, '2026-05-19 19:18:13');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'assets/images/default-avatar.png',
  `role` enum('admin','moderator','user') COLLATE utf8mb4_unicode_ci DEFAULT 'user',
  `is_active` tinyint(1) DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_email` (`email`),
  KEY `idx_username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `avatar`, `role`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@gkstudio.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'GK Studio Admin', 'assets/images/default-avatar.png', 'admin', 1, '2026-05-19 19:18:14', '2026-05-19 19:18:14');

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_films_detail`
-- (See below for the actual view)
--
DROP VIEW IF EXISTS `v_films_detail`;
CREATE TABLE IF NOT EXISTS `v_films_detail` (
`banner_url` varchar(255)
,`categories` text
,`category_slugs` text
,`content_type` varchar(50)
,`content_type_slug` varchar(60)
,`country` varchar(100)
,`description` text
,`director` varchar(100)
,`duration_minutes` int
,`id` int
,`is_featured` tinyint(1)
,`is_trending` tinyint(1)
,`language` varchar(50)
,`original_title` varchar(200)
,`poster_url` varchar(255)
,`production_company` varchar(150)
,`rating` decimal(3,1)
,`release_year` int
,`short_description` varchar(500)
,`slug` varchar(220)
,`status` enum('upcoming','ongoing','completed','cancelled')
,`title` varchar(200)
,`trailer_url` varchar(255)
,`views_count` int
,`vote_count` int
);

-- --------------------------------------------------------

--
-- Table structure for table `watchlist`
--

DROP TABLE IF EXISTS `watchlist`;
CREATE TABLE IF NOT EXISTS `watchlist` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `film_id` int NOT NULL,
  `list_type` enum('favorite','watchlist','watched') COLLATE utf8mb4_unicode_ci DEFAULT 'watchlist',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_user_film_type` (`user_id`,`film_id`,`list_type`),
  KEY `idx_user` (`user_id`),
  KEY `idx_film` (`film_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `films`
--
ALTER TABLE `films` ADD FULLTEXT KEY `idx_search` (`title`,`description`,`director`,`original_title`);

--
-- Indexes for table `people`
--
ALTER TABLE `people` ADD FULLTEXT KEY `idx_search` (`name`,`biography`);

-- --------------------------------------------------------

--
-- Structure for view `v_films_detail`
--
DROP TABLE IF EXISTS `v_films_detail`;

DROP VIEW IF EXISTS `v_films_detail`;
CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_films_detail`  AS SELECT `f`.`id` AS `id`, `f`.`title` AS `title`, `f`.`slug` AS `slug`, `f`.`original_title` AS `original_title`, `f`.`description` AS `description`, `f`.`short_description` AS `short_description`, `f`.`poster_url` AS `poster_url`, `f`.`banner_url` AS `banner_url`, `f`.`trailer_url` AS `trailer_url`, `f`.`release_year` AS `release_year`, `f`.`duration_minutes` AS `duration_minutes`, `f`.`language` AS `language`, `f`.`rating` AS `rating`, `f`.`vote_count` AS `vote_count`, `f`.`views_count` AS `views_count`, `f`.`status` AS `status`, `f`.`is_featured` AS `is_featured`, `f`.`is_trending` AS `is_trending`, `f`.`director` AS `director`, `f`.`production_company` AS `production_company`, `f`.`country` AS `country`, `ct`.`name` AS `content_type`, `ct`.`slug` AS `content_type_slug`, group_concat(distinct `c`.`name` separator ', ') AS `categories`, group_concat(distinct `c`.`slug` separator ',') AS `category_slugs` FROM (((`films` `f` left join `content_types` `ct` on((`f`.`content_type_id` = `ct`.`id`))) left join `film_categories` `fc` on((`f`.`id` = `fc`.`film_id`))) left join `categories` `c` on((`fc`.`category_id` = `c`.`id`))) GROUP BY `f`.`id` ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `episodes`
--
ALTER TABLE `episodes`
  ADD CONSTRAINT `episodes_ibfk_1` FOREIGN KEY (`season_id`) REFERENCES `seasons` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `films`
--
ALTER TABLE `films`
  ADD CONSTRAINT `films_ibfk_1` FOREIGN KEY (`content_type_id`) REFERENCES `content_types` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `films_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `film_cast`
--
ALTER TABLE `film_cast`
  ADD CONSTRAINT `film_cast_ibfk_1` FOREIGN KEY (`film_id`) REFERENCES `films` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `film_cast_ibfk_2` FOREIGN KEY (`person_id`) REFERENCES `people` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `film_categories`
--
ALTER TABLE `film_categories`
  ADD CONSTRAINT `film_categories_ibfk_1` FOREIGN KEY (`film_id`) REFERENCES `films` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `film_categories_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `film_crew`
--
ALTER TABLE `film_crew`
  ADD CONSTRAINT `film_crew_ibfk_1` FOREIGN KEY (`film_id`) REFERENCES `films` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `film_crew_ibfk_2` FOREIGN KEY (`person_id`) REFERENCES `people` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`film_id`) REFERENCES `films` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `seasons`
--
ALTER TABLE `seasons`
  ADD CONSTRAINT `seasons_ibfk_1` FOREIGN KEY (`film_id`) REFERENCES `films` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `watchlist`
--
ALTER TABLE `watchlist`
  ADD CONSTRAINT `watchlist_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `watchlist_ibfk_2` FOREIGN KEY (`film_id`) REFERENCES `films` (`id`) ON DELETE CASCADE;
--
-- Database: `gk_studio_db`
--
CREATE DATABASE IF NOT EXISTS `gk_studio_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `gk_studio_db`;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`) VALUES
(1, 'Drama', 'drama'),
(2, 'Comedy', 'comedy'),
(3, 'Action', 'action');

-- --------------------------------------------------------

--
-- Table structure for table `content`
--

DROP TABLE IF EXISTS `content`;
CREATE TABLE IF NOT EXISTS `content` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `category_id` int DEFAULT NULL,
  `type` enum('movie','sitcom','series') COLLATE utf8mb4_unicode_ci DEFAULT 'movie',
  `release_year` int DEFAULT NULL,
  `rating` decimal(3,1) DEFAULT NULL,
  `poster_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `category_id` (`category_id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `content`
--

INSERT INTO `content` (`id`, `title`, `description`, `category_id`, `type`, `release_year`, `rating`, `poster_url`, `is_featured`) VALUES
(1, 'Zemen', 'A critically acclaimed Ethiopian drama series.', 1, 'series', 2023, 8.9, 'poster1.jpg', 1),
(2, 'Min Litazez', 'The most popular Ethiopian sitcom set in a local café.', 2, 'sitcom', 2022, 9.2, 'poster2.jpg', 1),
(3, 'Lamba', 'A touching story of hope and struggle.', 1, 'movie', 2021, 8.5, 'poster3.jpg', 0);

-- --------------------------------------------------------

--
-- Table structure for table `plans`
--

DROP TABLE IF EXISTS `plans`;
CREATE TABLE IF NOT EXISTS `plans` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price_etb` decimal(10,2) DEFAULT NULL,
  `features` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
