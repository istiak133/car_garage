-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Aug 08, 2025 at 03:44 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `garaj2`
--

-- --------------------------------------------------------

--
-- Stand-in structure for view `admin_appointments_view`
-- (See below for the actual view)
--
CREATE TABLE `admin_appointments_view` (
`appointment_id` int(11)
,`appointment_date` date
,`appointment_time` time
,`appointment_status` enum('Active','Completed','Cancelled','In Progress')
,`car_license_number` varchar(20)
,`car_engine_number` varchar(50)
,`service_type` varchar(100)
,`estimated_cost` decimal(10,2)
,`actual_cost` decimal(10,2)
,`notes` text
,`created_date` timestamp
,`user_id` int(11)
,`client_name` varchar(100)
,`client_email` varchar(100)
,`client_phone` varchar(20)
,`client_address` text
,`mechanic_id` int(11)
,`mechanic_name` varchar(100)
,`mechanic_specialization` varchar(100)
,`mechanic_phone` varchar(20)
);

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('Super Admin','Admin','Manager') DEFAULT 'Admin',
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`admin_id`, `username`, `password`, `full_name`, `email`, `role`, `status`, `created_date`, `last_login`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'System Administrator', 'admin@garaj.com', 'Super Admin', 'Active', '2025-08-08 13:09:14', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `mechanic_id` int(11) NOT NULL,
  `car_license_number` varchar(20) NOT NULL,
  `car_engine_number` varchar(50) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time DEFAULT '09:00:00',
  `status` enum('Active','Completed','Cancelled','In Progress') DEFAULT 'Active',
  `service_type` varchar(100) DEFAULT 'General Service',
  `estimated_cost` decimal(10,2) DEFAULT 0.00,
  `actual_cost` decimal(10,2) DEFAULT 0.00,
  `notes` text DEFAULT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `user_id`, `mechanic_id`, `car_license_number`, `car_engine_number`, `appointment_date`, `appointment_time`, `status`, `service_type`, `estimated_cost`, `actual_cost`, `notes`, `created_date`, `updated_date`) VALUES
(1, 1, 1, 'DHAKA-GA-11-2024', 'ENG123456789', '2025-08-10', '09:00:00', 'Active', 'Engine Check & Oil Change', 2500.00, 0.00, NULL, '2025-08-08 13:09:14', '2025-08-08 13:09:14'),
(2, 2, 3, 'DHAKA-KHA-22-2023', 'ENG987654321', '2025-08-12', '09:00:00', 'Active', 'Electrical System Diagnosis', 1800.00, 0.00, NULL, '2025-08-08 13:09:14', '2025-08-08 13:09:14');

-- --------------------------------------------------------

--
-- Table structure for table `appointment_changes`
--

CREATE TABLE `appointment_changes` (
  `change_id` int(11) NOT NULL,
  `appointment_id` int(11) NOT NULL,
  `changed_by_admin` int(11) DEFAULT NULL,
  `old_appointment_date` date DEFAULT NULL,
  `new_appointment_date` date DEFAULT NULL,
  `old_mechanic_id` int(11) DEFAULT NULL,
  `new_mechanic_id` int(11) DEFAULT NULL,
  `old_status` varchar(20) DEFAULT NULL,
  `new_status` varchar(20) DEFAULT NULL,
  `change_reason` text DEFAULT NULL,
  `change_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mechanics`
--

CREATE TABLE `mechanics` (
  `mechanic_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `specialization` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `experience_years` int(11) DEFAULT 0,
  `daily_capacity` int(11) DEFAULT 4,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `hire_date` date NOT NULL,
  `created_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mechanics`
--

INSERT INTO `mechanics` (`mechanic_id`, `name`, `specialization`, `phone`, `email`, `experience_years`, `daily_capacity`, `status`, `hire_date`, `created_date`) VALUES
(1, 'Mohammad Rahman', 'Engine Specialist', '+8801712345678', 'rahman@garaj.com', 8, 4, 'Active', '2020-01-15', '2025-08-08 13:09:14'),
(2, 'Abdul Karim', 'Transmission Expert', '+8801812345679', 'karim@garaj.com', 6, 4, 'Active', '2021-03-20', '2025-08-08 13:09:14'),
(3, 'Shahidul Islam', 'Electrical Systems', '+8801912345680', 'shahid@garaj.com', 5, 4, 'Active', '2021-08-10', '2025-08-08 13:09:14'),
(4, 'Rafiqul Alam', 'Body Work & Paint', '+8801612345681', 'rafiq@garaj.com', 10, 4, 'Active', '2019-06-05', '2025-08-08 13:09:14'),
(5, 'Nazrul Haque', 'General Maintenance', '+8801512345682', 'nazrul@garaj.com', 4, 4, 'Active', '2022-01-12', '2025-08-08 13:09:14');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `registration_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `phone`, `address`, `password`, `status`, `registration_date`, `last_login`) VALUES
(1, 'Ahmed Hassan', 'ahmed@example.com', '+8801712345683', 'House 15, Road 8, Dhanmondi, Dhaka', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Active', '2025-08-08 13:09:14', NULL),
(2, 'Fatema Khatun', 'fatema@example.com', '+8801812345684', 'Apartment 3B, Gulshan Avenue, Dhaka', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Active', '2025-08-08 13:09:14', NULL);

-- --------------------------------------------------------

--
-- Structure for view `admin_appointments_view`
--
DROP TABLE IF EXISTS `admin_appointments_view`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `admin_appointments_view`  AS SELECT `a`.`appointment_id` AS `appointment_id`, `a`.`appointment_date` AS `appointment_date`, `a`.`appointment_time` AS `appointment_time`, `a`.`status` AS `appointment_status`, `a`.`car_license_number` AS `car_license_number`, `a`.`car_engine_number` AS `car_engine_number`, `a`.`service_type` AS `service_type`, `a`.`estimated_cost` AS `estimated_cost`, `a`.`actual_cost` AS `actual_cost`, `a`.`notes` AS `notes`, `a`.`created_date` AS `created_date`, `u`.`user_id` AS `user_id`, `u`.`full_name` AS `client_name`, `u`.`email` AS `client_email`, `u`.`phone` AS `client_phone`, `u`.`address` AS `client_address`, `m`.`mechanic_id` AS `mechanic_id`, `m`.`name` AS `mechanic_name`, `m`.`specialization` AS `mechanic_specialization`, `m`.`phone` AS `mechanic_phone` FROM ((`appointments` `a` join `users` `u` on(`a`.`user_id` = `u`.`user_id`)) join `mechanics` `m` on(`a`.`mechanic_id` = `m`.`mechanic_id`)) ORDER BY `a`.`appointment_date` DESC, `a`.`created_date` DESC ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`),
  ADD UNIQUE KEY `unique_user_mechanic_date` (`user_id`,`mechanic_id`,`appointment_date`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_mechanic_id` (`mechanic_id`),
  ADD KEY `idx_appointment_date` (`appointment_date`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_mechanic_date` (`mechanic_id`,`appointment_date`),
  ADD KEY `idx_user_date` (`user_id`,`appointment_date`),
  ADD KEY `idx_appointments_date_status` (`appointment_date`,`status`);

--
-- Indexes for table `appointment_changes`
--
ALTER TABLE `appointment_changes`
  ADD PRIMARY KEY (`change_id`),
  ADD KEY `changed_by_admin` (`changed_by_admin`),
  ADD KEY `old_mechanic_id` (`old_mechanic_id`),
  ADD KEY `new_mechanic_id` (`new_mechanic_id`),
  ADD KEY `idx_appointment_id` (`appointment_id`),
  ADD KEY `idx_change_date` (`change_date`);

--
-- Indexes for table `mechanics`
--
ALTER TABLE `mechanics`
  ADD PRIMARY KEY (`mechanic_id`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_specialization` (`specialization`),
  ADD KEY `idx_mechanics_experience` (`experience_years`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_phone` (`phone`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_users_registration_date` (`registration_date`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `appointment_changes`
--
ALTER TABLE `appointment_changes`
  MODIFY `change_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mechanics`
--
ALTER TABLE `mechanics`
  MODIFY `mechanic_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`mechanic_id`) REFERENCES `mechanics` (`mechanic_id`);

--
-- Constraints for table `appointment_changes`
--
ALTER TABLE `appointment_changes`
  ADD CONSTRAINT `appointment_changes_ibfk_1` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`appointment_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointment_changes_ibfk_2` FOREIGN KEY (`changed_by_admin`) REFERENCES `admin_users` (`admin_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `appointment_changes_ibfk_3` FOREIGN KEY (`old_mechanic_id`) REFERENCES `mechanics` (`mechanic_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `appointment_changes_ibfk_4` FOREIGN KEY (`new_mechanic_id`) REFERENCES `mechanics` (`mechanic_id`) ON DELETE SET NULL;

-- Delete the existing services table
DROP TABLE IF EXISTS `services`;

-- Recreate the services table with the specified columns
CREATE TABLE `services` (
  `service_id` INT(11) NOT NULL AUTO_INCREMENT,
  `service_name` VARCHAR(100) NOT NULL,
  `estimated_cost` DECIMAL(10,2) DEFAULT 0.00,
  `mechanic_id` INT(11) NOT NULL,
  PRIMARY KEY (`service_id`),
  CONSTRAINT `fk_services_mechanic` FOREIGN KEY (`mechanic_id`) REFERENCES `mechanics`(`mechanic_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample data into the services table
INSERT INTO `services` (`service_name`, `estimated_cost`, `mechanic_id`)
VALUES
('Engine Check & Oil Change', 2500.00, 1),
('Transmission Repair', 3000.00, 2),
('Electrical System Diagnosis', 1800.00, 3),
('Body Work & Paint', 4000.00, 4),
('General Maintenance', 1500.00, 5);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
