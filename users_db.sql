-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Oct 20, 2025 at 12:20 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `users_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `date_of_birth` date NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `license_type` enum('L','P1','P2','O') NOT NULL,
  `role` enum('Student','Instructor') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `phone_number`, `date_of_birth`, `email`, `password`, `license_type`, `role`) VALUES
(1, 'Tsai Chun Lin', '0434690000', '2025-10-19', 'tsaichunlin12345@gmail.com', '$2y$10$uZ6Wa7JVZm8SF50Tsqo2eeQzdx8bYUSjHv/03OvUcahPAdmRIy.oa', 'L', 'Student'),
(3, 'Aden Clare', '0412345679', '1990-01-05', 'AdenClare12345@gmail.com', '$2y$10$r34wOPsv2NSYVTsa7eH7e.15aHspNAMGnjUbPLgES.fgZbGYWdK/y', 'O', 'Instructor'),
(4, 'Jack Morrison', '0409876543', '1984-03-15', 'JackMorrison12345@gmail.com', '$2y$10$mBCcYLnHQep2YhW5DcxIauZQFYXlzokkWf.5weJLIyy3iuEN4tgI2', 'O', 'Instructor'),
(5, 'Gabby Kanizay', '0456789032', '1989-02-11', 'GabbyKanizay12345@gmail.com', '$2y$10$StD2Mw6USMGt2/2L8bBKluMMCquT0hswdMqqPA4LTHP7TKyZO2uY2', 'O', 'Instructor');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
