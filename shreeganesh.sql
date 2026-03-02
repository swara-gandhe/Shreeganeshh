-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 10, 2025 at 12:33 PM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `shreeganesh`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `username` varchar(100) NOT NULL,
  `password` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`username`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`username`, `password`) VALUES
('swara', 'swara'),
('deepu', 'deepu');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
CREATE TABLE IF NOT EXISTS `customers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `model` varchar(255) DEFAULT NULL,
  `price` int DEFAULT NULL,
  `custom` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `record_year` year NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `year_id` int DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `deleted_customers`
--

DROP TABLE IF EXISTS `deleted_customers`;
CREATE TABLE IF NOT EXISTS `deleted_customers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `city` varchar(255) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `model` varchar(255) DEFAULT NULL,
  `price` varchar(50) DEFAULT NULL,
  `custom` text,
  `deleted_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `record_year` year NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

DROP TABLE IF EXISTS `expenses`;
CREATE TABLE IF NOT EXISTS `expenses` (
  `id` int NOT NULL AUTO_INCREMENT,
  `category` varchar(50) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `description` text,
  `date` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `income`
--

DROP TABLE IF EXISTS `income`;
CREATE TABLE IF NOT EXISTS `income` (
  `id` int NOT NULL AUTO_INCREMENT,
  `customer_name` varchar(100) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `description` text,
  `date` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `workers`
--

DROP TABLE IF EXISTS `workers`;
CREATE TABLE IF NOT EXISTS `workers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `contact` varchar(15) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `worker_attendance`
--

DROP TABLE IF EXISTS `worker_attendance`;
CREATE TABLE IF NOT EXISTS `worker_attendance` (
  `id` int NOT NULL AUTO_INCREMENT,
  `worker_id` int NOT NULL,
  `date` date NOT NULL,
  `status` enum('Present','Absent','Leave','Halfday') NOT NULL DEFAULT 'Absent',
  PRIMARY KEY (`id`),
  KEY `worker_id` (`worker_id`)
) ENGINE=MyISAM AUTO_INCREMENT=63 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `worker_attendance`
--

INSERT INTO `worker_attendance` (`id`, `worker_id`, `date`, `status`) VALUES
(3, 1, '2025-01-03', ''),
(4, 1, '2025-01-04', ''),
(5, 1, '2025-01-05', ''),
(6, 1, '2025-01-06', ''),
(7, 1, '2025-01-07', ''),
(8, 1, '2025-01-08', ''),
(9, 1, '2025-01-09', ''),
(10, 1, '2025-01-10', ''),
(11, 1, '2025-01-11', ''),
(12, 1, '2025-11-01', ''),
(13, 1, '2025-11-02', ''),
(14, 1, '2025-11-03', ''),
(15, 1, '2025-11-04', ''),
(16, 1, '2025-11-05', ''),
(17, 1, '2025-11-06', ''),
(18, 1, '2025-11-07', ''),
(19, 1, '2025-11-08', ''),
(20, 2, '2025-11-01', ''),
(21, 2, '2025-11-02', ''),
(22, 2, '2025-11-03', ''),
(23, 2, '2025-11-04', ''),
(24, 2, '2025-11-05', ''),
(25, 2, '2025-11-06', 'Present'),
(26, 2, '2025-11-07', ''),
(27, 3, '2025-11-01', 'Present'),
(39, 3, '2025-11-02', 'Present'),
(29, 3, '2025-11-03', 'Present'),
(30, 3, '2025-11-04', 'Present'),
(31, 3, '2025-11-05', 'Absent'),
(32, 3, '2025-11-07', ''),
(33, 3, '2025-11-11', ''),
(34, 3, '2025-11-13', ''),
(35, 3, '2025-11-16', 'Present'),
(40, 3, '2025-11-10', 'Absent'),
(37, 3, '2025-11-08', 'Absent'),
(38, 3, '2025-11-09', ''),
(41, 3, '2025-11-14', 'Absent'),
(42, 3, '2025-11-12', 'Absent'),
(43, 2, '2025-11-08', 'Leave'),
(44, 2, '2025-11-10', 'Leave'),
(45, 2, '2025-11-12', 'Leave'),
(46, 2, '2025-11-14', 'Leave'),
(47, 2, '2025-11-16', 'Leave'),
(48, 3, '2025-11-15', 'Halfday'),
(49, 3, '2025-11-17', 'Halfday'),
(50, 3, '2025-11-18', 'Halfday'),
(51, 4, '2025-11-01', 'Present'),
(52, 4, '2025-11-02', 'Absent'),
(53, 4, '2025-11-03', 'Present'),
(54, 4, '2025-11-04', 'Halfday'),
(55, 4, '2025-11-05', 'Leave'),
(56, 4, '2025-11-06', 'Absent'),
(57, 4, '2025-11-07', 'Present'),
(58, 4, '2025-11-08', 'Leave'),
(59, 4, '2025-12-01', 'Present'),
(60, 4, '2025-12-02', 'Absent'),
(61, 4, '2025-12-03', 'Halfday'),
(62, 4, '2025-12-04', 'Leave');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
