-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 29, 2025 at 01:28 AM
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
-- Database: `pets_groom_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` int(11) NOT NULL,
  `pet_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `staff_id` int(11) DEFAULT NULL,
  `payment_id` int(11) DEFAULT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `status` enum('Pending','Ongoing','Completed','Cancelled') DEFAULT 'Pending',
  `remarks` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `pet_id`, `service_id`, `staff_id`, `payment_id`, `appointment_date`, `appointment_time`, `status`, `remarks`, `created_at`) VALUES
(1, 1, 1, 2, 1, '2025-10-21', '09:30:00', 'Completed', 'Pet was well-behaved.', '2025-10-20 14:15:00'),
(2, 2, 2, 2, 2, '2025-10-22', '13:00:00', 'Completed', 'Pet is so behave', '2025-10-20 14:20:00'),
(4, 4, 2, 2, NULL, '2025-11-08', '11:00:00', 'Pending', 'be gentle', '2025-10-25 11:00:00'),
(6, 5, 3, 2, NULL, '2025-11-02', '10:00:00', 'Pending', 'be gentle', '2025-10-25 12:41:43'),
(8, 1, 2, NULL, NULL, '2025-11-03', '14:00:00', 'Pending', 'shy and behave', '2025-10-26 13:55:40'),
(11, 7, 3, NULL, NULL, '2025-11-05', '14:30:00', 'Pending', 'be gentle', '2025-10-26 14:33:51'),
(12, 5, 3, 2, 7, '2025-10-27', '14:00:00', 'Completed', 'be gentle', '2025-10-26 14:51:49'),
(13, 3, 1, 8, 8, '2025-12-08', '15:00:00', 'Pending', 'SHy', '2025-10-26 15:09:32'),
(14, 8, 5, 2, 9, '2025-11-05', '08:00:00', 'Pending', 'be gentle in cleaning her ear.', '2025-10-28 17:01:09'),
(15, 2, 6, 2, 10, '2025-10-31', '09:30:00', 'Pending', 'be careful', '2025-10-28 17:27:16'),
(16, 9, 4, 8, 11, '2025-10-31', '08:30:00', 'Pending', '', '2025-10-28 17:41:02'),
(17, 10, 6, 8, 12, '2025-10-28', '17:49:00', 'Completed', 'be gentle', '2025-10-28 17:49:06');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `appointment_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_status` enum('Paid','Unpaid','Refunded') DEFAULT 'Unpaid',
  `payment_date` datetime DEFAULT NULL,
  `recorded_by` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `appointment_id`, `amount`, `payment_status`, `payment_date`, `recorded_by`) VALUES
(1, 1, 800.00, 'Paid', '2025-10-21 10:45:00', 1),
(2, 2, 300.00, 'Paid', '2025-10-25 11:30:23', 1),
(5, 6, 400.00, 'Paid', '2025-10-28 16:02:24', 2),
(7, 12, 400.00, 'Unpaid', NULL, 2),
(8, 13, 800.00, 'Unpaid', NULL, 2),
(9, 14, 80.00, 'Unpaid', NULL, 2),
(10, 15, 250.00, 'Unpaid', NULL, NULL),
(11, 16, 100.00, 'Unpaid', NULL, 8),
(12, 17, 250.00, 'Paid', '2025-10-28 17:50:20', 8);

-- --------------------------------------------------------

--
-- Table structure for table `pets`
--

CREATE TABLE `pets` (
  `pet_id` int(11) NOT NULL,
  `owner_id` int(11) NOT NULL,
  `pet_name` varchar(50) NOT NULL,
  `species` varchar(50) NOT NULL,
  `breed` varchar(50) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` enum('Male','Female') DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `date_added` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pets`
--

INSERT INTO `pets` (`pet_id`, `owner_id`, `pet_name`, `species`, `breed`, `age`, `gender`, `notes`, `date_added`) VALUES
(1, 5, 'Princess', 'Dog', 'Shih Tzu', 3, 'Male', 'Friendly and energetic.', '2025-10-20 14:00:00'),
(2, 5, 'Mittens', 'Cat', 'Persian', 2, 'Female', 'Loves to sleep all day.', '2025-10-20 14:05:00'),
(3, 11, 'Lexy', 'Dog', 'Shih Tzu', 5, 'Female', 'sweet and lovely.', '2025-10-24 18:03:51'),
(4, 11, 'Chichi', 'Dog', 'Shih Tzu', 2, 'Female', 'shy', '2025-10-25 10:58:44'),
(5, 13, 'Rex', 'Dog', 'Shih Tzu', 5, 'Male', 'He is smart', '2025-10-25 12:40:50'),
(6, 11, 'Liah', 'Cat', 'Persian', 4, 'Female', 'Calm personality be gentle.', '2025-10-25 16:10:28'),
(7, 11, 'Mia', 'Cat', 'Savannah', 3, 'Female', 'cute', '2025-10-26 14:28:29'),
(8, 11, 'Jayahhh', 'Dog', 'Shih Tzu', 6, 'Female', 'She is kind.', '2025-10-28 16:50:35'),
(9, 13, 'Elyas', 'Dog', 'Shih Tzu', 2, 'Male', 'shy', '2025-10-28 17:39:24'),
(10, 14, 'Pilow', 'Dog', 'Chihuahua', 4, 'Female', 'beautiful', '2025-10-28 17:48:26');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `service_id` int(11) NOT NULL,
  `service_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `duration_minutes` int(11) DEFAULT NULL,
  `status` enum('Available','Unavailable') DEFAULT 'Available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`service_id`, `service_name`, `description`, `price`, `duration_minutes`, `status`) VALUES
(1, 'Full Grooming', 'Includes bath, haircut, nail trimming, and ear cleaning.', 800.00, 90, 'Available'),
(2, 'Bath and Blow Dry', 'Basic bath with gentle shampoo and blow dry.', 300.00, 45, 'Available'),
(3, 'Haircut Only', 'Proffessional Trimming and styling based on pet breed', 400.00, NULL, 'Available'),
(4, 'Nail Trimming', 'Gentle Nail Trimming ', 100.00, NULL, 'Available'),
(5, 'Ear Cleaning', 'Clean ears to remove dirt and wax', 80.00, NULL, 'Available'),
(6, 'De-Shedding', 'Remove excess undercoat and loose hair.', 250.00, NULL, 'Available');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `middle_name` varchar(50) DEFAULT NULL,
  `last_name` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `house_no` varchar(20) DEFAULT NULL,
  `street` varchar(100) DEFAULT NULL,
  `barangay` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `province` varchar(100) DEFAULT NULL,
  `role` varchar(100) NOT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `first_name`, `middle_name`, `last_name`, `email`, `contact_number`, `house_no`, `street`, `barangay`, `city`, `province`, `role`, `status`, `created_at`) VALUES
(1, 'admin01', '$2y$10$3C6sw3b5jtRWXrwSXmDP9ulo8F4UNoz0txibvF5xz9FkhCLy1/fGS', 'Maria', 'Lopez', 'Santos', 'admin01@gmail.com', '09123456789', '201', 'Main Street', 'Pachoca', 'Calapan City', 'Oriental Mindoro', 'admin', 'Active', '2025-10-17 07:56:22'),
(2, 'staff01', '$2y$10$VY7RIo0UHIpf5zUH6pG9D.nFCgvvioY2MaqGXreAs1Jd1AbY9FsOO', 'John', 'Reyes', 'Dela Cruz', 'staff01@gmail.com', '09987654321', '123', 'Main Street', 'Mahabang Parang', 'Naujan', 'Oriental Mndoro', 'staff', 'Active', '2025-10-17 07:56:22'),
(5, 'customer02', '$2y$10$4WtGRhD9kyKuAkUKM6CxZOTv3g0N8f0V0jjeT5VMQjW0rudPq7HcW', 'Pollene Joy', 'Magtibay', 'De Chavez', 'dechavezpollenejoy@gmail.com', '09067107405', '200', 'Sitio Dalig', 'Batino', 'Calapan City', 'Oriental Mindoro', 'customer', 'Active', '2025-10-20 13:38:43'),
(8, 'staff03', '$2y$10$SY6q7awKc5ior/G4mKV.AOlCaRnWD7hqnYRr1j62ki3Xl8gDEGofu', 'Reya', 'Echon', 'Espiritu', 'reya@gmail.com', '09748329475', '341', 'Sitio Hulo', 'Batino', 'Calapan City', 'Oriental Mindoro', 'staff', 'Active', '2025-10-21 13:08:52'),
(10, 'staff04', '$2y$10$cZjslKDA1ts9nv/sozk/dOeI2hXrgpfjdRDdNtc6QzvMckyJoUioK', 'Irish', 'Alda', 'Villanueva', 'villanueva@gmail.com', '09873627151', '123', 'Sitio Hulo', 'Gulod', 'Calapan City', 'Oriental Mindoro', 'staff', 'Active', '2025-10-21 13:34:25'),
(11, 'customer04', '$2y$10$8oBklC63vqJGJIIinoHK7eGmOUPZlsQJlYO19OMBVloyqYELqDx1C', 'Kassandra', 'Malabanan', 'Andal', 'andal@gmail.com', '09827531981', '200', 'Avocado', 'Lumangbayan', 'Calapan City', 'Oriental Mindoro', 'customer', 'Active', '2025-10-23 10:54:16'),
(13, 'jade', '$2y$10$iL75AX9/wSOBj/pm8ubDl.YCTHCw3NnySVPz5whLdbUL/c2TMxD4G', 'Jade Patrick', 'Magtibay', 'De Chavez', 'jade@gmail.com', '09765281921', '098', 'Dalig', 'Batino', 'Calapan City', 'Oriental Mindoro', 'Customer', 'Active', '2025-10-24 18:02:57'),
(14, 'customer05', '$2y$10$7sJAFKSfn4pzD62cWZZlVuYYEkZsI6GXjvhp9wOLvkmA8LlEtcsFy', 'Thalia', 'Manalo', 'Chavez', 'thalia@gmail.com', '098725362718', '360', 'Sitio Cite', 'Camansihan', 'Calapan City', 'Oriental Mindoro', 'Customer', 'Active', '2025-10-28 17:46:40');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `pet_id` (`pet_id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `staff_id` (`staff_id`),
  ADD KEY `appointments_ibfk_5` (`payment_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `recorded_by` (`recorded_by`),
  ADD KEY `payments_ibfk_1` (`appointment_id`);

--
-- Indexes for table `pets`
--
ALTER TABLE `pets`
  ADD PRIMARY KEY (`pet_id`),
  ADD KEY `fk_pets_owner` (`owner_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`service_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `pets`
--
ALTER TABLE `pets`
  MODIFY `pet_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`pet_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_3` FOREIGN KEY (`service_id`) REFERENCES `services` (`service_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_4` FOREIGN KEY (`staff_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `appointments_ibfk_5` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`payment_id`) ON DELETE SET NULL;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`appointment_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `pets`
--
ALTER TABLE `pets`
  ADD CONSTRAINT `fk_pets_owner` FOREIGN KEY (`owner_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
