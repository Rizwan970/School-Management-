-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 02, 2025 at 10:58 AM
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
-- Database: `smsdb`
--

-- --------------------------------------------------------

--
-- Table structure for table `addclass`
--

CREATE TABLE `addclass` (
  `id` int(11) NOT NULL,
  `class` varchar(100) NOT NULL,
  `section` varchar(200) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `addclass`
--

INSERT INTO `addclass` (`id`, `class`, `section`, `created_at`) VALUES
(12, 'sybca 123', 'C', '2025-02-27 21:34:21'),
(13, '4', 'E', '2025-02-28 14:27:29'),
(14, '6', 'A', '2025-02-28 17:27:05'),
(15, '7', 'C', '2025-02-28 17:27:20');

-- --------------------------------------------------------

--
-- Table structure for table `addstudent`
--

CREATE TABLE `addstudent` (
  `id` int(11) NOT NULL,
  `sname` varchar(100) NOT NULL,
  `dob` date DEFAULT NULL,
  `gender` varchar(20) NOT NULL,
  `studentId` int(11) DEFAULT NULL,
  `class` varchar(200) NOT NULL,
  `section` varchar(200) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(200) NOT NULL,
  `address` varchar(200) NOT NULL,
  `fatherPhone` varchar(20) NOT NULL,
  `motherName` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `addstudent`
--

INSERT INTO `addstudent` (`id`, `sname`, `dob`, `gender`, `studentId`, `class`, `section`, `phone`, `email`, `address`, `fatherPhone`, `motherName`) VALUES
(1, 'Reeda', '0000-00-00', 'Female', 1001, 'SYBCA', 'A', '+912343564758', 'reeda786@gmail.com', 'lonavla', '+917563835243', 'xyz'),
(3, 'Sonali Shinde', '2006-02-08', 'female', 104, '5', 'C', '3452637485', 'sonali23@gmail.com', '\r\ntalegaon', '34526879497', 'sunita'),
(4, 'Rizwan', '2001-02-08', 'male', 105, '4', 'A', '1425763571', 'rizwan123@gmai.com', 'lonavala', '8376273', 'xyz'),
(5, 'rahul', '2003-01-01', 'male', 106, '4', 'B', '1445335677', 'rahul123@gmail.com', '\r\nlonavala', '12345555', 'abc');

-- --------------------------------------------------------

--
-- Table structure for table `addteacher`
--

CREATE TABLE `addteacher` (
  `id` int(11) NOT NULL,
  `fname` varchar(100) NOT NULL,
  `lname` varchar(100) NOT NULL,
  `email` varchar(200) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(50) NOT NULL,
  `joining_date` date DEFAULT NULL,
  `qualification` varchar(100) NOT NULL,
  `experience` varchar(200) NOT NULL,
  `address` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `addteacher`
--

INSERT INTO `addteacher` (`id`, `fname`, `lname`, `email`, `phone`, `subject`, `joining_date`, `qualification`, `experience`, `address`) VALUES
(1, ' Rizwan', 'Sayyed', 'rizu123@gmail.com', '36739829938', 'Operating System', '2025-02-01', 'BCA', '3years', '\r\nlonavala'),
(2, 'Reeda', 'Sayyed', 'reeda786@gmail.com', '+916758394776', 'PHP', '2025-02-10', 'BCA', '2years', 'lonavala'),
(3, 'sonali', 'navale', 'abcd123@gmail.com', '3455678934', 'C++', '2005-02-08', 'bsc', '4years', 'stehfdgnhgfds'),
(4, 'dipali', 'khondge', 'dipali@gmail.com', '263572836', 'php', '1993-01-02', 'Bca', '8', 'lonavala'),
(6, 'Snehal', 'Tikone', 'snehal@gmail.com', '4536274849', 'Marathi', '2025-07-23', 'M.com', '3 years', 'pune');

-- --------------------------------------------------------

--
-- Table structure for table `login`
--

CREATE TABLE `login` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login`
--

INSERT INTO `login` (`id`, `username`, `password`) VALUES
(1, 'reeda', 'reeda123');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addclass`
--
ALTER TABLE `addclass`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `addstudent`
--
ALTER TABLE `addstudent`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `addteacher`
--
ALTER TABLE `addteacher`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addclass`
--
ALTER TABLE `addclass`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `addstudent`
--
ALTER TABLE `addstudent`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `addteacher`
--
ALTER TABLE `addteacher`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `login`
--
ALTER TABLE `login`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
