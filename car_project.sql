-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 11, 2025 at 12:04 AM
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
-- Database: `car_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time NOT NULL,
  `notes` text NOT NULL,
  `status` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`id`, `name`, `email`, `appointment_date`, `appointment_time`, `notes`, `status`) VALUES
(3, 'Habiba Ahmed', 'habiba@bravo.com', '2025-09-05', '12:37:00', 'Customer will reschedule', 0);

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(50) NOT NULL,
  `message` text NOT NULL,
  `status` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `name`, `email`, `subject`, `message`, `status`) VALUES
(2, 'Habiba Ahmed', 'habiba@bravo.com', 'hello', 'can you help me', 0),
(3, 'ahmed omar', 'ahmed@bravo1.com', 'hi', 'please help me', 0),
(4, 'Eman Mohamed', 'eman@bravo.com', 'hello', 'I have some problems', 0);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` int(11) NOT NULL,
  `duration` varchar(100) NOT NULL,
  `img` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `status` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `price`, `duration`, `img`, `description`, `status`) VALUES
(2, 'Diagnostic Test', 1200, '2 Hours', '29ae223e703186ae3dda64506dd56481.jpg', 'Complete car fault check using modern diagnostic tools', 0),
(3, 'Engine Servicing', 1850, '1 Day', 'c2fc3d57498c9b0810f0d4006f504a60.jpg', 'Full engine maintenance including cleaning and replacing damaged parts', 0),
(4, 'Tires Replacement', 800, '3 Hours', 'aa2a2b8e7729579378d19c0e24f51b66.jpg', 'Replacement of worn-out tires with high-quality new ones', 0),
(5, 'Oil Changing', 1500, '2 Hours', '62753dae2d54cacfd8bd704116856501.jpg', 'Engine oil change using high-quality oils', 0),
(6, 'Brake Inspection', 1300, 'one Hours', '9c7b02aa0e9ad6b96afc1658d0e7bf7a.jpg', 'Inspection Inspection and adjustment of the brake system to ensure driving safety', 1);

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `position` varchar(100) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `hire_date` date NOT NULL,
  `salary` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `img` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `name`, `email`, `position`, `phone`, `hire_date`, `salary`, `status`, `img`) VALUES
(2, 'Ahmed Ali', 'ahmed@bravo.com', 'Mechanic', '01154897689', '2025-07-27', 2500, 0, 'd4517a7f8d6a60d9d5c9cd7a8f4c1893.jpg'),
(3, 'ali omer', 'ali@bravo.com', 'Diagnostic Technician', '01555435694', '2025-01-07', 4500, 0, 'eb30724729e0cb51efd7b399d183699a.jpg'),
(4, 'hossam ahmed', 'hossam@bravo.com', 'Tire Specialist', '0109609689', '2025-06-17', 4000, 1, 'c43f7048162d01dd6ba75c2843fb4ae9.jpg'),
(5, 'zein ahmed', 'zein@bravo.com', 'Oil Change Specialist', '0114575889', '2025-05-02', 3000, 0, '48491c52fcfab89516c543b75fc539f2.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` int(11) NOT NULL,
  `gender` tinyint(4) NOT NULL,
  `address` varchar(50) NOT NULL,
  `priv` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `gender`, `address`, `priv`) VALUES
(1, 'Ahmed Ali', 'ahmed@bravo.com', '$2y$10$GWHgAqyOUvhPv6or7F6XsOKiP/NXne/MMbL/LjZHPfq51xFB173YG', 1154897689, 0, ' zagazig', 2),
(5, 'Ghada mortada', 'ghada@et.com', '$2y$10$gIq.PQpvp8Dg7nPnmwzlseszWE0hqsdjakBx4HfHnLn1sny/ovTK6', 2147483647, 1, 'mansoura', 0),
(6, 'Habiba Ahmed', 'habiba@bravo.com', '$2y$10$jyykVpqyAftdO.mymCxJIucAVnMsgG.yBQSGVSZnVglSzO3LpaC9G', 1555435695, 1, ' zagazig', 1),
(7, 'Eman Mohamed', 'eman@bravo.com', '$2y$10$BdauxBnnAPv9iQYtPwLHRuRMFcvt5yq676l1x/T03O2i2IXYx2QAq', 115049238, 1, 'zagazig', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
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
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
