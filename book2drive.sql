-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Oct 20, 2025 at 12:27 PM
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
-- Database: `book2drive`
--

-- --------------------------------------------------------

--
-- Table structure for table `book_lesson`
--

CREATE TABLE `book_lesson` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `lesson_date` date NOT NULL,
  `lesson_time` time NOT NULL,
  `status` varchar(20) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book_lesson`
--

INSERT INTO `book_lesson` (`id`, `user_id`, `instructor_id`, `lesson_date`, `lesson_time`, `status`) VALUES
(21, 1, 2, '2025-10-23', '13:00:00', 'pending'),
(22, 1, 1, '2025-10-31', '14:30:00', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `instructor`
--

CREATE TABLE `instructor` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `instructor`
--

INSERT INTO `instructor` (`id`, `name`) VALUES
(1, 'Aden Clare'),
(2, 'Jack Morrison'),
(3, 'Gabby Kanizay');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(50) DEFAULT 'info',
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `message`, `type`, `is_read`, `created_at`) VALUES
(10, 3, 'You cancelled the lesson with student Tsai Chun Lin on Oct 22, 2025 at 9:00 AM.', 'cancellation', 0, '2025-10-20 07:20:11'),
(11, 3, 'Your profile has been updated successfully.', 'profile_update', 0, '2025-10-20 07:21:42'),
(13, 3, 'A new lesson was booked by tsaichunlin12345@gmail.com for Oct 24, 2025 at 9:00 AM.', 'booking', 0, '2025-10-20 07:22:18'),
(23, 1, 'Your profile has been updated successfully.', 'profile_update', 0, '2025-10-20 07:59:04'),
(31, 1, 'You cancelled your lesson with instructor Aden Clare scheduled for Oct 22, 2025 at 11:30 AM.', 'cancellation', 0, '2025-10-20 08:04:03'),
(32, 1, 'You successfully booked a lesson with Jack Morrison on Oct 23, 2025 at 1:00 PM.', 'booking', 0, '2025-10-20 08:04:40'),
(33, 4, 'A new lesson was booked by tsaichunlin12345@gmail.com for Oct 23, 2025 at 1:00 PM.', 'booking', 0, '2025-10-20 08:04:40'),
(34, 1, 'You successfully booked a lesson with Aden Clare on Oct 31, 2025 at 2:30 PM.', 'booking', 0, '2025-10-20 10:11:44');

-- --------------------------------------------------------

--
-- Table structure for table `practice_notes`
--

CREATE TABLE `practice_notes` (
  `id` int(11) NOT NULL,
  `lesson_id` int(11) NOT NULL,
  `instructor_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `lesson_date` date NOT NULL,
  `lesson_time` time NOT NULL,
  `note_content` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `practice_notes`
--

INSERT INTO `practice_notes` (`id`, `lesson_id`, `instructor_id`, `student_id`, `lesson_date`, `lesson_time`, `note_content`, `created_at`, `updated_at`) VALUES
(14, 21, 2, 1, '2025-10-23', '13:00:00', '', '2025-10-20 08:04:40', '2025-10-20 08:04:40'),
(15, 22, 1, 1, '2025-10-31', '14:30:00', '', '2025-10-20 10:11:44', '2025-10-20 10:11:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `book_lesson`
--
ALTER TABLE `book_lesson`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `instructor`
--
ALTER TABLE `instructor`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_is_read` (`is_read`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `practice_notes`
--
ALTER TABLE `practice_notes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lesson_id` (`lesson_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `book_lesson`
--
ALTER TABLE `book_lesson`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `instructor`
--
ALTER TABLE `instructor`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `practice_notes`
--
ALTER TABLE `practice_notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `practice_notes`
--
ALTER TABLE `practice_notes`
  ADD CONSTRAINT `practice_notes_ibfk_1` FOREIGN KEY (`lesson_id`) REFERENCES `book_lesson` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
