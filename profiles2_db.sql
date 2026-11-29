-- phpMyAdmin SQL Dump
-- version 5.2.1deb3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 29, 2026 at 03:09 PM
-- Server version: 8.0.46-0ubuntu0.24.04.5
-- PHP Version: 8.3.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `profiles2_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `author_id` int NOT NULL,
  `title` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `body` text COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `firstname` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `lastname` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `username` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `role` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `entry_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `avatar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `jumbotron` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `email`, `username`, `password`, `role`, `entry_date`, `avatar`, `jumbotron`) VALUES
(1, 'Dwight', 'Mckenzie', 'dmckenzie@example.com', 'Dwight1980', '$2y$10$ihqmFSopx8xXwzKTAbJGtO0GElnoiUGrKoyTZ/1tAbH6jpS6knr/G', 'admin', '2026-10-16 23:18:40', NULL, NULL),
(2, 'John', 'Doe', 'johnyD@example.com', 'johnnydoe', '$2y$10$tgpJV9DW9W540Jx30pPw6eZRUUhH61fPmjk6EG8kTX8/86O9OXvme', 'user', '2026-10-16 23:18:40', NULL, NULL),
(5, 'Jane', 'John', 'jjohn@example.io', 'jayJohn', '$2y$10$NrlDrgVjMoN7ij8YKzsPCuUrTGSNZuBkwkDX8ehGDamiljUB4w1I2', 'user', '2026-11-27 20:12:12', NULL, NULL),
(6, 'Jessi', 'Longduc', 'jduc@example.com', 'jduc', '$2y$10$8jcMuDQwIW92Y7QGGcl.wex7SHOhZDNHI1KSZwnpUN3g9BNpL7eaS', 'admin', '2026-11-27 20:50:49', NULL, NULL),
(7, 'Jane', 'Donut', 'janeD@example.com', 'janeD', '$2y$10$mGIMST1rRQJp9FrVXlvltu16hGySvnBEBhUQ7ARJI8bzeOeyPp7rS', 'user', '2026-11-27 23:05:30', NULL, NULL),
(8, 'Erica', 'Doe', 'eDoe@example.com', 'Edoe', '$2y$10$ftfdX6a4Jsr53CpJy/Iv0OUixS4U2ReATq9u/M.D41diiIGTRDK8G', 'user', '2026-11-28 22:16:34', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `author_id` (`author_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `posts_ibfk_2` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
