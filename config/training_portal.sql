-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Feb 28, 2026 at 05:14 AM
-- Server version: 8.0.44
-- PHP Version: 8.4.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `training_portal`
--

-- --------------------------------------------------------

--
-- Table structure for table `circulars`
--

CREATE TABLE `circulars` (
  `id` int NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text,
  `pdf_file` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `circulars`
--

INSERT INTO `circulars` (`id`, `title`, `description`, `pdf_file`, `created_at`, `status`) VALUES
(3, 'Safety Awareness Circular', 'Safety Awareness Circular', '../uploads/circulars/1770371562_SAFETY AWARENESS CIRCULAR.pdf', '2026-02-06 09:52:42', 'active'),
(4, 'Updated Penalties Airside Violation avc', 'Updated Penalties Airside Violation', '../uploads/circulars/1770371639_Updated Penalties_Airside Violation.pdf', '2026-02-06 09:53:59', 'active'),
(5, 'ddddddd', 'wwwwww', '../uploads/circulars/1771410990_9781801818964_ColorImages.pdf', '2026-02-18 10:36:30', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `circular_acknowledgements`
--

CREATE TABLE `circular_acknowledgements` (
  `id` int NOT NULL,
  `employee_id` int DEFAULT NULL,
  `circular_id` int DEFAULT NULL,
  `acknowledged_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `pdf_opened` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employee_module_progress`
--

CREATE TABLE `employee_module_progress` (
  `id` int NOT NULL,
  `employee_id` int DEFAULT NULL,
  `module_id` int DEFAULT NULL,
  `status` enum('pending','completed') DEFAULT 'pending',
  `attempts` int DEFAULT '0',
  `marks` int DEFAULT '0',
  `completion_date` datetime DEFAULT NULL,
  `pdf_opened` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `employee_module_progress`
--

INSERT INTO `employee_module_progress` (`id`, `employee_id`, `module_id`, `status`, `attempts`, `marks`, `completion_date`, `pdf_opened`) VALUES
(30, 3, 3, 'completed', 1, 100, '2026-02-21 11:35:11', 1);

-- --------------------------------------------------------

--
-- Table structure for table `modules`
--

CREATE TABLE `modules` (
  `id` int NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text,
  `pdf_file` varchar(255) DEFAULT NULL,
  `passing_marks` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `modules`
--

INSERT INTO `modules` (`id`, `title`, `description`, `pdf_file`, `passing_marks`, `created_at`) VALUES
(3, 'QC Check During Refueling', 'QC Check During Refueling', '../uploads/modules_pdf/1770354286_SIC_Topic_012026 QC check during refuelling.pdf', 100, '2026-02-06 05:04:46'),
(4, 'Reversing of vehicles', 'Reversing of vehicles', '../uploads/modules_pdf/1770354320_SIC_Topic_022026 Reversing of vehicles.pdf', 100, '2026-02-06 05:05:20'),
(5, 'Unsafe Positioning', 'Unsafe Positioning edited', '../uploads/modules_pdf/1770354354_SIC_Topic_032026 Unsafe positioning.pdf', 100, '2026-02-06 05:05:54');

-- --------------------------------------------------------

--
-- Table structure for table `quizzes`
--

CREATE TABLE `quizzes` (
  `id` int NOT NULL,
  `module_id` int DEFAULT NULL,
  `question` text,
  `option1` text,
  `option2` text,
  `option3` text,
  `option4` text,
  `correct_option` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `quizzes`
--

INSERT INTO `quizzes` (`id`, `module_id`, `question`, `option1`, `option2`, `option3`, `option4`, `correct_option`) VALUES
(4, 3, 'qwqww', 'ss', 'd', 'sd', 'dsd', 4);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `emp_code` varchar(50) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('admin','employee') DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `emp_code`, `name`, `department`, `password`, `role`, `status`) VALUES
(2, '20429', 'Sandeep', 'Fuel Farm', '$2y$12$kbZDdpwN159Hk4/oIQ1M7uXgdLu/HCI0BEpsSZ6vT0y7h.kAz9cQO', 'admin', 'active'),
(3, '20430', 'Lalit', 'IOSDPL', '$2y$12$kbZDdpwN159Hk4/oIQ1M7uXgdLu/HCI0BEpsSZ6vT0y7h.kAz9cQO', 'employee', 'active'),
(4, '20424', 'Lalit Mohan', 'IOSDPL', '$2y$12$/1GC1ThLKIbFlUSo5qgZC./RFesgVgXwX3FjxnMVzu.XqHTg4Vk0.', 'employee', 'active'),
(5, '20229', 'Tojo Toms', 'IOSDPL', '$2y$12$tQVsKMdD0GitomPju1AfueflWDIVV8Jv8.vmRNbG8.x3gtaNgMZb6', 'admin', 'active'),
(6, '20595', 'Ramjan', 'IOSDPL', '$2y$12$deKtBIfFi.YQyAa3qRx2tOZWWSaHMZH6x3j6KretPYRM.A3fgW/6m', 'employee', 'active'),
(7, '20474', 'Sagar', 'IOSDPL', '$2y$12$Zinup0WjxJCr0rUDghSbX.ipsrZ9BJZBtdxU1zYyhP7zBglDjjKD2', 'employee', 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `circulars`
--
ALTER TABLE `circulars`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `circular_acknowledgements`
--
ALTER TABLE `circular_acknowledgements`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_emp_circular` (`employee_id`,`circular_id`);

--
-- Indexes for table `employee_module_progress`
--
ALTER TABLE `employee_module_progress`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_emp_module` (`employee_id`,`module_id`);

--
-- Indexes for table `modules`
--
ALTER TABLE `modules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `module_id` (`module_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `circulars`
--
ALTER TABLE `circulars`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `circular_acknowledgements`
--
ALTER TABLE `circular_acknowledgements`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `employee_module_progress`
--
ALTER TABLE `employee_module_progress`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `modules`
--
ALTER TABLE `modules`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `quizzes`
--
ALTER TABLE `quizzes`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `quizzes`
--
ALTER TABLE `quizzes`
  ADD CONSTRAINT `quizzes_ibfk_1` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
