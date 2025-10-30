-- phpMyAdmin SQL Dump
-- version 5.0.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 23, 2020 at 05:52 PM
-- Server version: 10.4.14-MariaDB
-- PHP Version: 7.4.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*
Author: Vijay Adithya B K (vijayadithyabk@gmail.com)
insure.sql (c) 2021
Desc: Hard Coded
Created:  Mon Jan 04 2021 21:33:39 GMT+0530 (India Standard Time)
Modified: Mon Jan 04 2021 21:33:39 GMT+0530 (India Standard Time)*/

--
-- Database: `insure`
--

-- --------------------------------------------------------

--
-- Table structure for table `claimbike`
--

CREATE TABLE `claimbike` (
  `policyno` int(11) NOT NULL,
  `rc` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `dl` varchar(255) NOT NULL,
  `brief` varchar(500) NOT NULL,
  `url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `claimbike`
--

INSERT INTO `claimbike` (`policyno`, `rc`, `date`, `dl`, `brief`, `url`) VALUES
(312, '132', '2020-12-29', '1231', 'dasewd', 'https://b.com'),
(3121231, '132', '2020-12-04', '1231', 'dasewd', 'https://b.com');

-- --------------------------------------------------------

--
-- Table structure for table `claimcar`
--

CREATE TABLE `claimcar` (
  `policyno` int(11) NOT NULL,
  `rc` varchar(255) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `dl` varchar(255) DEFAULT NULL,
  `brief` varchar(500) DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `claimcar`
--

INSERT INTO `claimcar` (`policyno`, `rc`, `date`, `dl`, `brief`, `url`) VALUES
(312, '132', '2020-12-05', '2132', 'dasewd', 'https://a.com');

-- --------------------------------------------------------

--
-- Table structure for table `claimlife`
--

CREATE TABLE `claimlife` (
  `policyno` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `dob` date NOT NULL,
  `deathplace` varchar(500) NOT NULL,
  `deathcause` varchar(500) NOT NULL,
  `url` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `claimlife`
--

INSERT INTO `claimlife` (`policyno`, `username`, `dob`, `deathplace`, `deathcause`, `url`) VALUES
(132, 'Vijay Adithya B K', '2020-12-17', 'test1', 'test1', 'https://asSas.com'),
(21133123, 'Vijay Adithya B K', '2020-12-11', 'test1', 'test1', 'https://asSas.com');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `userid` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`userid`, `username`, `email`, `subject`, `message`) VALUES
(0, '', '', 'test1', 'aawdsd'),
(1047215753, 'Vijay Adithya B K', 'vijayadithyabk@gmail.com', 'test1', 'aawdsd');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `userid` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`userid`, `username`, `email`, `password`) VALUES
(1047215753, 'Vijay Adithya B K', 'vijayadithyabk@gmail.com', '4f9fecabbd77fba02d2497f880f44e6f');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `claimbike`
--
ALTER TABLE `claimbike`
  ADD PRIMARY KEY (`policyno`);

--
-- Indexes for table `claimcar`
--
ALTER TABLE `claimcar`
  ADD PRIMARY KEY (`policyno`);

--
-- Indexes for table `claimlife`
--
ALTER TABLE `claimlife`
  ADD PRIMARY KEY (`policyno`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`userid`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`userid`),
  ADD UNIQUE KEY `user_id` (`userid`),
  ADD UNIQUE KEY `user_email` (`email`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
