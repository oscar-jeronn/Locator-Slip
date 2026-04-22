-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 30, 2024 at 04:56 AM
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
-- Database: `locatorslipdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE `accounts` (
  `account_id` int(11) NOT NULL,
  `account_fullname` varchar(100) NOT NULL,
  `designation_id` int(11) NOT NULL,
  `contact_no` varchar(100) NOT NULL,
  `address` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `profile_img` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`account_id`, `account_fullname`, `designation_id`, `contact_no`, `address`, `email`, `username`, `password`, `profile_img`) VALUES
(1, 'Sarah Dacol', 2, '12345678910', 'Jimenez', 'sarah@gmail.com', 'sarah', 'sarah', '318735423_10157637834824567_8162907720544653900_n.jpg'),
(2, 'Lucille Mae S. Tare', 3, '12345678910', 'Panaon', 'lucille@gmail.com', 'lucille', 'lucille', 'nattipat-vesvarute-NQWaAFoPhPY-unsplash.jpg'),
(3, 'Sonny Obalo', 4, '12345678910', 'Jimenez', 'sonny@gmail.com', 'sonny', 'sonny', 'pexels-photo-747964.jpeg'),
(6, 'Jelly Grace Caw-it', 1, '09382037500', 'Panaon', 'jelly@gmail.com', 'jellygrace', 'jellygrace', '1661751438491.jpg'),
(7, 'Warner Amin', 1, '09381350687', 'Jimenez', 'warner@gmail.com', 'warner', 'warner', '4639564.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `designations`
--

CREATE TABLE `designations` (
  `designation_id` int(11) NOT NULL,
  `designation_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `designations`
--

INSERT INTO `designations` (`designation_id`, `designation_name`) VALUES
(1, 'IT Instructor'),
(2, 'School Treasurer'),
(3, 'HR Officer'),
(4, 'Security Guard'),
(5, 'MB Instructor'),
(6, 'TLE Instructor'),
(7, 'School Registrar');

-- --------------------------------------------------------

--
-- Table structure for table `slip`
--

CREATE TABLE `slip` (
  `slip_count` int(11) NOT NULL,
  `control_no` varchar(100) NOT NULL,
  `date_created` text NOT NULL,
  `account_id` int(11) NOT NULL,
  `designation_id` int(11) NOT NULL,
  `purpose` longtext NOT NULL,
  `destination` varchar(100) NOT NULL,
  `nature_travel` varchar(100) NOT NULL,
  `departure_time` text NOT NULL,
  `arrival_time` text NOT NULL,
  `hr_approval` varchar(100) NOT NULL,
  `guard_approval` varchar(100) NOT NULL,
  `rejection_reason` longtext NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `slip`
--

INSERT INTO `slip` (`slip_count`, `control_no`, `date_created`, `account_id`, `designation_id`, `purpose`, `destination`, `nature_travel`, `departure_time`, `arrival_time`, `hr_approval`, `guard_approval`, `rejection_reason`) VALUES
(20, '202409270207501', '09-27-2024', 1, 2, 'sadsads', 'asdasd', 'Official', '12:54', '23:54', 'Approved', 'Completed', ''),
(21, '202409271313251', '09-27-2024', 1, 2, 'Monthly meeting', 'Cagayan ustp main campus', 'Official', '08:00', '17:00', 'Approved', 'Completed', ''),
(22, '202409290822591', '09-29-2024', 1, 2, 'Nanganak ako asawa balik rako unya ', 'Hospital oroquieta ', 'Personal', '17:31', '19:30', 'Approved', 'Completed', ''),
(23, '202409290838531', '09-29-2024', 1, 2, 'uli sako balay', 'Jimenez', 'Personal', '17:40', '', 'Approved', 'Pending', ''),
(24, '202409300416542', '09-30-2024', 2, 3, '', '', 'Official', '', '', 'Rejected', 'Pending', ''),
(25, '202409300417042', '09-30-2024', 2, 3, '', '', 'Official', '', '', 'Rejected', 'Pending', 'There is no place for destination.'),
(26, '202409300418292', '09-30-2024', 2, 3, '', '', 'Official', '', '', 'Pending', '', '');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `accounts`
--
ALTER TABLE `accounts`
  ADD PRIMARY KEY (`account_id`);

--
-- Indexes for table `designations`
--
ALTER TABLE `designations`
  ADD PRIMARY KEY (`designation_id`);

--
-- Indexes for table `slip`
--
ALTER TABLE `slip`
  ADD PRIMARY KEY (`slip_count`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `accounts`
--
ALTER TABLE `accounts`
  MODIFY `account_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `designations`
--
ALTER TABLE `designations`
  MODIFY `designation_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `slip`
--
ALTER TABLE `slip`
  MODIFY `slip_count` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
