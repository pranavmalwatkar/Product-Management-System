-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 17, 2025 at 04:10 PM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `crud_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `category` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `category`, `created_at`) VALUES
(13, 'Mobile Phone', 22000.00, 'Electronics', '2025-12-17 14:20:02'),
(12, 'Laptop', 55000.00, 'Electronics', '2025-12-17 14:20:02'),
(14, 'Headphones', 2500.00, 'Accessories', '2025-12-17 14:20:02'),
(15, 'Keyboard', 1500.00, 'Accessories', '2025-12-17 14:20:02'),
(16, 'Mouse', 800.00, 'Accessories', '2025-12-17 14:20:02'),
(17, 'Office Chair', 7000.00, 'Furniture', '2025-12-17 14:20:02'),
(18, 'Study Table', 9000.00, 'Furniture', '2025-12-17 14:20:02'),
(19, 'Backpack', 1800.00, 'Bags', '2025-12-17 14:20:02'),
(20, 'Water Bottle', 400.00, 'Daily Use', '2025-12-17 14:20:02'),
(21, 'Notebook', 120.00, 'Stationery', '2025-12-17 14:20:02');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
