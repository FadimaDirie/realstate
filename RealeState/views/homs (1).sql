-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 09, 2025 at 09:57 PM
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
-- Database: `homs`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `property_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `booking_date` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `properties`
--

CREATE TABLE `properties` (
  `property_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` text NOT NULL,
  `description` text NOT NULL,
  `property_type` enum('house','apartment','villa','other') NOT NULL DEFAULT 'house',
  `status` enum('sale','rent') NOT NULL DEFAULT 'sale',
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `address` varchar(255) DEFAULT NULL,
  `bedrooms` int(11) NOT NULL DEFAULT 0,
  `bathrooms` int(11) NOT NULL DEFAULT 0,
  `propertyimage` varchar(150) NOT NULL,
  `listing_date` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `properties`
--

INSERT INTO `properties` (`property_id`, `user_id`, `title`, `description`, `property_type`, `status`, `price`, `address`, `bedrooms`, `bathrooms`, `propertyimage`, `listing_date`) VALUES
(6, 2, 'sdfvzx', 'Spacious and luxurious apartment', '', '', 432423.00, 'Hodan,Mogadishu', 34, 23, '', '2025-01-09 02:27:35'),
(7, 2, 'sdfvzx', 'Spacious and luxurious apartment', '', '', 432423.00, 'Hodan,Mogadishu', 34, 23, '', '2025-01-09 02:27:39'),
(8, 2, 'sdfvzx', 'Spacious and luxurious apartment', '', '', 432423.00, 'Hodan,Mogadishu', 34, 23, '', '2025-01-09 02:27:42'),
(9, 2, 'Modren House', 'Spacious and luxurious house', '', '', 2000.00, 'Hodan,Mogadishu', 4, 2, '', '2025-01-09 02:28:45'),
(10, 2, 'Modren House', 'Spacious and luxurious house', '', '', 2000.00, 'Hodan,Mogadishu', 4, 2, '', '2025-01-09 09:34:31'),
(11, 2, 'Modren House', 'Spacious and luxurious house', '', '', 2000.00, 'Hodan,Mogadishu', 4, 2, '', '2025-01-09 09:36:53'),
(12, 1, 'Modern Apartiment', 'Spacious and luxurious apartment', 'apartment', 'rent', 3000.00, 'Holwadaag,Mogadishu', 4, 2, '', '2025-01-09 09:37:43'),
(13, 1, 'Modern Apartiment', 'Spacious and luxurious apartment', 'apartment', 'rent', 3000.00, 'Holwadaag,Mogadishu', 4, 2, '', '2025-01-09 09:43:08'),
(14, 1, 'Modern Apartiment', 'Spacious and luxurious apartment', 'apartment', 'rent', 3000.00, 'Holwadaag,Mogadishu', 4, 2, '', '2025-01-09 09:43:45'),
(15, 1, 'Modern Apartiment', 'Spacious and luxurious apartment', 'apartment', 'rent', 3000.00, 'Holwadaag,Mogadishu', 4, 2, '', '2025-01-09 10:32:38'),
(16, 7, 'Modern Villa', 'Spacious and luxurious villa', 'villa', 'rent', 4000.00, 'Hodan,Mogadishu', 4, 2, '', '2025-01-09 22:27:19'),
(17, 21, '2-Apartiment', 'Spacious and luxurious apartment', 'apartment', 'sale', 3000.00, 'Holwadaag,Mogadishu', 4, 2, 'http://localhost/RealeState/assets/upload/678031aac911b_arizona-vacation-home-rentals-property-8.jpg', '2025-01-09 23:29:30'),
(18, 10, 'House', 'Spacious and luxurious house', 'house', 'sale', 5000.00, 'Holwadaag,Mogadishu', 4, 2, 'http://localhost/RealeState/assets/upload/6780321278eae_1714399126_image.webp', '2025-01-09 23:31:14'),
(19, 10, 'House', 'Spacious and luxurious house', 'house', 'sale', 5000.00, 'Holwadaag,Mogadishu', 4, 2, 'http://localhost/RealeState/assets/upload/678035a749c1d_1714399126_image.webp', '2025-01-09 23:46:31'),
(20, 16, 'Modern Home', 'Spacious and luxurious home', 'house', 'rent', 2000.00, 'Soobe,Mogadishu', 5, 2, 'http://localhost/RealeState/assets/upload/6780362e7157c_Jeeves Florida Rentals.jpeg', '2025-01-09 23:48:46'),
(21, 16, 'Modern Home', 'Spacious and luxurious home', 'house', 'rent', 2000.00, 'Soobe,Mogadishu', 5, 2, 'http://localhost/RealeState/assets/upload/678037542a4ab_Jeeves Florida Rentals.jpeg', '2025-01-09 23:53:40');

-- --------------------------------------------------------

--
-- Table structure for table `property_images`
--

CREATE TABLE `property_images` (
  `image_id` int(11) NOT NULL,
  `property_id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `uploaded_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `user_role` enum('buyer','agent','admin') NOT NULL DEFAULT 'buyer',
  `userphoto` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `password_hash`, `user_role`, `userphoto`, `created_at`, `updated_at`) VALUES
(1, 'Fadna Edan', 'fadna@gmail.com', '', 'admin', 'http://localhost/RealeState/assets/upload/67801dfa775f5_download.png', '2025-01-09 01:58:08', '2025-01-09 22:05:30'),
(2, 'Ahmed Ali', 'Ahmed@gmail.com', '1234', 'buyer', 'http://localhost/RealeState/assets/upload/6780221423d77_avatar4.png', '2025-01-09 01:58:32', '2025-01-09 22:23:00'),
(7, 'Fatima Dirie', 'fatima@gmail.co', '1234', 'agent', 'http://localhost/RealeState/assets/upload/677f9ea2ade88_391937a785f2a79525f563a8bf46b746c3e1bae6.png', '2025-01-09 13:02:10', '2025-01-09 13:02:10'),
(8, 'Ali Omar', 'Ali@gmail.com', '1234', 'agent', 'http://localhost/RealeState/assets/upload/677f9f4e24511_icon-5359553_1280.png', '2025-01-09 13:05:02', '2025-01-09 13:05:02'),
(10, 'Maryan Ahmed', 'marya000115@gmail.co', '12345', 'agent', 'http://localhost/RealeState/assets/upload/677fa10aca501_avatar3.png', '2025-01-09 13:12:26', '2025-01-09 13:12:26'),
(14, 'Amina Mohamed', 'amina@gmail.com', '12345', 'buyer', 'http://localhost/RealeState/assets/upload/677fc8092ef4e_profile-user (1).png', '2025-01-09 15:58:49', '2025-01-09 15:58:49'),
(16, 'Salma Ali', 'salma@gmail.com', '123', 'buyer', 'http://localhost/RealeState/assets/upload/677ff4d2f054c_avatar3.png', '2025-01-09 19:09:54', '2025-01-09 19:09:54'),
(18, 'Asma Abdinasir', 'asma@gmail.com', '123', 'buyer', 'http://localhost/RealeState/assets/upload/677ffd14eb932_profile-user.png', '2025-01-09 19:45:08', '2025-01-09 19:45:08'),
(19, 'Anas Abdinasir', 'amina@gmail.com', '123', 'agent', 'http://localhost/RealeState/assets/upload/6780185d7078f_b0c20f89-8320-4481-9619-6ba26cfffdf9.png', '2025-01-09 21:41:33', '2025-01-09 21:41:33'),
(21, 'Salman Khalif', 'salman@gmail.com', '654', 'agent', 'http://localhost/RealeState/assets/upload/678022cc06553_salmanpng.png', '2025-01-09 22:26:04', '2025-01-09 22:26:04');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `property_id` (`property_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `properties`
--
ALTER TABLE `properties`
  ADD PRIMARY KEY (`property_id`),
  ADD KEY `fk_properties_user_id` (`user_id`);

--
-- Indexes for table `property_images`
--
ALTER TABLE `property_images`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `fk_images_property_id` (`property_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `properties`
--
ALTER TABLE `properties`
  MODIFY `property_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `property_images`
--
ALTER TABLE `property_images`
  MODIFY `image_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`property_id`) REFERENCES `properties` (`property_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `properties`
--
ALTER TABLE `properties`
  ADD CONSTRAINT `fk_properties_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `property_images`
--
ALTER TABLE `property_images`
  ADD CONSTRAINT `fk_images_property_id` FOREIGN KEY (`property_id`) REFERENCES `properties` (`property_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
