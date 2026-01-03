-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2025 at 02:38 PM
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
-- Database: `registration_form`
--

-- --------------------------------------------------------

--
-- Table structure for table `registration`
--

CREATE TABLE `registration` (
  `Reg_ID` int(250) NOT NULL,
  `FirstName` varchar(50) NOT NULL,
  `LastName` varchar(50) NOT NULL,
  `DateofBirth` date NOT NULL,
  `Email_ID` varchar(50) NOT NULL,
  `MobileNumber` bigint(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registration`
--

INSERT INTO `registration` (`Reg_ID`, `FirstName`, `LastName`, `DateofBirth`, `Email_ID`, `MobileNumber`) VALUES
(1, 'Mishra', 'Muhammad Aamir', '2008-07-21', 'mishraaamir21@gmail.com', 3362262186),
(2, 'Afia', ' Muhammad Shahid', '2006-08-11', 'afiashahid06@gmail.com', 3232514263),
(3, 'Areesha', 'Ashraf', '2005-02-03', 'areeshaashraf03@gmail.com', 3186016510),
(4, 'Wania', 'Arshad', '2005-12-13', 'waniaarshad395@gmail.com', 3196423424),
(5, 'Bushra', 'Muhammad Aamir', '2010-02-05', 'bushraaamir05@gmail.com', 3128512375),
(6, 'Fatima', 'Saeed', '2007-01-25', 'fatima@gmail.com', 3185234826),
(7, 'Alishbah', 'Umair', '2009-02-24', 'alishbahgalani@gmail.com', 3132505136);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`Reg_ID`),
  ADD UNIQUE KEY `Email_ID` (`Email_ID`),
  ADD UNIQUE KEY `MobileNumber` (`MobileNumber`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `Reg_ID` int(250) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
