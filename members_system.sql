-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: May 11, 2026 at 05:44 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `members_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE `members` (
  `id` int(11) NOT NULL,
  `NIC` varchar(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(10) NOT NULL,
  `address` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `NIC` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `NIC`, `email`, `password`, `created_at`) VALUES
(1, 'chanuka', '', 'vidurangachanuka479@gmail.com', '$2y$10$CiF5yv2W6vtDfQRx/GraAuBe6UE3RwjuUCZCBLDBgrxX/MLT1mJUy', '2025-06-06 10:23:44'),
(2, 'chanuka', '', 'vidurangachanuka479@gmail.com', '$2y$10$CeHMrkyt9ee6BDcSg5uw6OKi7p99V.yvlvvJJOS8EhGuBUNkXOjcC', '2025-06-06 10:23:53'),
(3, 'chanuka', '', 'vidu@gmail', '$2y$10$i25gU.HeZuwYpQwvYhRm2.QDQHP7DyVWvBK1TMSIyYcGNdFvjMday', '2025-06-06 10:37:27'),
(4, 'vidurangachanuka479@gmail.com', '', 'vidurangachanuka479@gmail.com', '$2y$10$qWIPsYTSfk5W.AqqWHYqieDcI.Fs26itA/mzjS33ZRZsoN0VaWJTK', '2025-06-06 11:38:32'),
(5, 'viduranga', '', 'vidu@gmail', '$2y$10$5/IJhy1Ej6MlLTPev6FUcOlMKCfP6XPQlZAZLPOtMTzHhsAW8SDwW', '2025-06-06 11:59:47'),
(6, 'viduranga', '', 'vidura234@gmail.com', '$2y$10$kdu91SRBtrJZc0KSlCjrPOLQxkgffdGyNv2Toh6eOrL5P1Qqx7u9y', '2025-06-06 12:03:30'),
(7, 'cvg', '', 'vidura234@gmail.com', '$2y$10$I2Zkh7r/XAokxm96E8Yce.iS5esVR9.JJ2tG5xh9KFbC9YliIcjPW', '2025-06-06 12:30:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `members`
--
ALTER TABLE `members`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `members`
--
ALTER TABLE `members`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
