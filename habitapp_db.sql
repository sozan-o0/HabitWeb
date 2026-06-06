-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 10, 2025 at 04:34 PM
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
-- Database: `habitapp_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_messages`
--

DROP TABLE IF EXISTS `admin_messages`;
CREATE TABLE IF NOT EXISTS `admin_messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `habits`
--

DROP TABLE IF EXISTS `habits`;
CREATE TABLE IF NOT EXISTS `habits` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `type` enum('good','bad') NOT NULL,
  `title` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `habits`
--

INSERT INTO `habits` (`id`, `user_id`, `type`, `title`, `date`, `created_at`) VALUES
(1, 2, 'good', 'drink water', '0000-00-00', '2025-11-07 06:56:33'),
(2, 2, 'bad', 'skip breakfast', '0000-00-00', '2025-11-07 06:56:33'),
(3, 2, 'good', 'drink a water', '2025-11-07', '2025-11-07 08:08:36'),
(4, 2, 'bad', 'skip breakfast', '2025-11-07', '2025-11-07 08:08:40'),
(5, 2, 'good', 'do homework', '2025-11-07', '2025-11-07 08:08:53'),
(6, 2, 'bad', 'not do homework', '2025-11-07', '2025-11-07 08:09:13'),
(7, 2, 'good', 'wake up early', '2025-11-08', '2025-11-08 08:54:36'),
(8, 2, 'bad', 'not do workout', '2025-11-08', '2025-11-08 08:55:45'),
(9, 5, 'bad', 'skip breakfast', '2025-11-08', '2025-11-08 13:44:43'),
(10, 5, 'good', 'drink water', '2025-11-08', '2025-11-08 13:44:48'),
(11, 2, 'bad', 'skip breakfast', '2025-11-09', '2025-11-09 06:13:48'),
(12, 2, 'good', 'wake up early', '2025-11-09', '2025-11-09 06:13:52'),
(17, 2, 'good', 'do homework', '2025-11-09', '2025-11-09 12:05:42'),
(14, 2, 'bad', 'not do workout', '2025-11-09', '2025-11-09 10:26:13'),
(19, 2, 'bad', 'not do workout', '2025-11-07', '2025-11-09 12:55:03'),
(18, 2, 'good', 'wake up early.', '2025-11-07', '2025-11-09 12:54:45'),
(20, 2, 'good', 'drink water', '2025-11-09', '2025-11-09 12:55:39'),
(21, 2, 'bad', 'not do homework', '2025-11-09', '2025-11-09 12:55:56'),
(22, 2, 'good', 'do workout', '2025-11-09', '2025-11-09 12:56:05'),
(23, 2, 'bad', 'not drink water as needed', '2025-11-09', '2025-11-09 12:56:26'),
(24, 2, 'good', 'drink water', '2025-11-10', '2025-11-10 15:04:29'),
(25, 2, 'good', 'do homework', '2025-11-10', '2025-11-10 15:04:32'),
(26, 2, 'good', 'wake up early', '2025-11-10', '2025-11-10 15:04:35'),
(27, 2, 'good', 'do workout', '2025-11-10', '2025-11-10 15:04:40'),
(28, 2, 'bad', 'skip breakfast', '2025-11-10', '2025-11-10 15:04:44'),
(29, 2, 'bad', 'not do workout', '2025-11-10', '2025-11-10 15:04:48'),
(30, 2, 'bad', 'not do homework', '2025-11-10', '2025-11-10 15:04:59'),
(31, 2, 'bad', 'not drink water as needed', '2025-11-10', '2025-11-10 15:05:04'),
(35, 2, 'good', 'drink water', '2025-11-12', '2025-11-12 07:58:42'),
(34, 2, 'good', 'do homework', '2025-11-12', '2025-11-12 07:58:39'),
(36, 2, 'good', 'do workout', '2025-11-12', '2025-11-12 07:58:45'),
(37, 2, 'good', 'wake up early', '2025-11-12', '2025-11-12 07:58:49'),
(38, 2, 'bad', 'skip breakfast', '2025-11-12', '2025-11-12 07:58:53'),
(39, 2, 'bad', 'not do workout', '2025-11-12', '2025-11-12 07:58:56'),
(40, 2, 'bad', 'not do homework', '2025-11-12', '2025-11-12 07:59:01'),
(41, 2, 'bad', 'not drink water as needed', '2025-11-12', '2025-11-12 07:59:05'),
(42, 2, 'good', 'do homework', '2025-11-14', '2025-11-14 16:33:10'),
(43, 2, 'bad', 'skip breakfast', '2025-11-14', '2025-11-14 16:33:14'),
(44, 2, 'bad', 'not do workout', '2025-11-14', '2025-11-14 16:33:17'),
(45, 2, 'good', 'do workout', '2025-11-14', '2025-11-14 16:33:25'),
(46, 2, 'good', 'drink water', '2025-11-16', '2025-11-16 07:06:30'),
(47, 2, 'bad', 'skip breakfast', '2025-11-16', '2025-11-16 07:06:34'),
(48, 2, 'good', 'drink water', '2025-11-18', '2025-11-18 08:05:03'),
(49, 2, 'bad', 'not do workout', '2025-11-18', '2025-11-18 08:05:07'),
(50, 2, 'good', 'wake up early', '2025-11-19', '2025-11-19 18:37:37'),
(51, 2, 'bad', 'skip breakfast', '2025-11-19', '2025-11-19 18:37:41');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE IF NOT EXISTS `password_resets` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(150) NOT NULL,
  `token` varchar(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`)
) ENGINE=MyISAM AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `email`, `token`, `expires_at`, `created_at`) VALUES
(16, 'admin@gmail.com', 'a6619a68dc18c6e395ffe75813348100abb29548a06d1626131ccb26b8cc091d', '2025-11-10 21:07:10', '2025-11-10 20:52:10');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `user_type` enum('user','admin') NOT NULL DEFAULT 'user',
  `status` enum('active','blocked') NOT NULL DEFAULT 'active',
  `last_login_at` datetime DEFAULT NULL,
  `last_login_ip` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `theme` enum('light','dark') NOT NULL DEFAULT 'light',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `avatar`, `password_hash`, `user_type`, `status`, `last_login_at`, `last_login_ip`, `created_at`, `theme`) VALUES
(1, 'Admin', 'admin@gmail.com', NULL, '$2y$10$zvfhA0WGQGZECVKptkpGquPWve1fTHKKjnB8GTVd7js1W2yblcAFW', 'admin', 'active', '2025-12-10 16:04:18', '::1', '2025-11-04 17:30:21', 'dark'),
(2, 'sozan', 'sozan@gmail.com', 'user_2_1763577505.avif', '$2y$10$TIU2o8qEpRX1gK9mf2wcA.kz4YrKZCHzWrPPTmLKasiBkVBOol5c.', 'user', 'active', '2025-12-10 11:35:21', '::1', '2025-11-04 18:10:18', 'light'),
(3, 'sara', 'sara@gmail.com', NULL, '$2y$10$xGF56iMLhN8dySRCR56aO.FPcVFrt9Dk.WNBLtSrLXcwKgtZna9jC', 'user', 'active', NULL, NULL, '2025-11-04 18:11:36', 'light'),
(4, 'sozan kakl', 'sozankakl@gmail.com', NULL, '$2y$10$kpZxzUfYTFU5vBBj56mqg.Gtf0lbZKu3mEUFh.5sjJ1NPTNKDHuXO', 'user', 'active', NULL, NULL, '2025-11-04 18:12:16', 'light'),
(5, 'sana', 'sana@gmail.com', 'user_5_1762610319.avif', '$2y$10$D.J3xr3JW2c5UJzPc..ZFesHOazZWRCnV52B5IRqLDqO5R82kEmyq', 'user', 'active', NULL, NULL, '2025-11-04 20:08:46', 'light'),
(7, 'lare', 'lare@gmail.com', NULL, '$2y$10$Nr/KZIMnQippSS8c8LRzbeBP5U8hCTldaPuuog2rUH/z8M/K36Ici', 'user', 'active', NULL, NULL, '2025-11-04 20:13:35', 'light'),
(8, 'sima', 'sima@gmail.com', NULL, '$2y$10$KAGbY876jvJRvegG9axtEubfy53Z7mzScj5xdyW3vajvMU2szqA9G', 'user', 'active', NULL, NULL, '2025-11-04 20:14:42', 'light'),
(9, 'noor', 'noor@gmail.com', NULL, '$2y$10$2tKC35DKLDP6e5aKoiXTFuzb3NFHORH61ZBBax4LOjOEMrPTIC8YG', 'user', 'active', NULL, NULL, '2025-11-05 06:21:04', 'light'),
(10, 'mina', 'mina@gmail.com', 'user_10_1762721285.png', '$2y$10$6zi8/Lrq89s9HsHHhUsyL.2XNhCYQq2POqfRp/Y1i6jnnhjuCo6bG', 'user', 'active', NULL, NULL, '2025-11-09 20:21:23', 'light');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
