-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 11, 2025 at 10:02 AM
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
-- Database: `termproject_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `BRANCH`
--

CREATE TABLE `BRANCH` (
  `BRANCH_ID` int(11) NOT NULL,
  `CITY` varchar(80) NOT NULL,
  `ADDRESS` varchar(100) NOT NULL,
  `CONTACT_INFO` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `BRANCH`
--

INSERT INTO `BRANCH` (`BRANCH_ID`, `CITY`, `ADDRESS`, `CONTACT_INFO`) VALUES
(101, 'Newark', '132 Carson Rd, NJ, 07114', '844-727-2982'),
(102, 'Jersey City', '832 Communipaw Ave, NJ, 07304 ', '201-434-2424'),
(103, 'Hoboken', '112-134 River St, NJ, 07030', '201-963-7123'),
(104, 'San Diego', '355 Admiral Boland Way, CA, 92101', '833-763-1739'),
(105, 'Kailua-Kona', '73-107 Aulepe St, HI, 96740', '844-914-1549'),
(106, 'Newark', '107 Hope St, NJ, 07114', '555-124-1500');

-- --------------------------------------------------------

--
-- Table structure for table `CAR`
--

CREATE TABLE `CAR` (
  `CAR_ID` int(11) NOT NULL,
  `LICENSE_PLATE` varchar(10) NOT NULL,
  `YEAR_OF_MANUFACTURE` int(11) NOT NULL,
  `BRANCH_ID` int(11) NOT NULL,
  `BRAND_MODEL` varchar(40) NOT NULL,
  `RENTAL_STATUS` varchar(30) DEFAULT NULL,
  `CATEGORY` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `CAR`
--

INSERT INTO `CAR` (`CAR_ID`, `LICENSE_PLATE`, `YEAR_OF_MANUFACTURE`, `BRANCH_ID`, `BRAND_MODEL`, `RENTAL_STATUS`, `CATEGORY`) VALUES
(7103, 'TZU5944', 2020, 103, 'Honda Civic', 'Available', 'Hatchback'),
(7105, '094SLD', 2019, 101, 'Toyota RAV4', 'Available', 'SUV'),
(7107, 'PGH052', 2023, 102, 'Subaru Outback', 'Available', 'SUV'),
(8112, 'BEC 874', 2021, 105, 'Ford F-150', 'Available', 'Truck'),
(8114, 'ADF 867', 2020, 101, 'Honda Accord', 'Available', 'sedan'),
(9101, '8LTX872', 2018, 104, 'Nissan Sentra ', 'Available', 'Sedan');

-- --------------------------------------------------------

--
-- Table structure for table `CUSTOMER`
--

CREATE TABLE `CUSTOMER` (
  `CUSTOMER_ID` int(11) NOT NULL,
  `NAME` varchar(50) NOT NULL,
  `DATE_OF_BIRTH` date NOT NULL,
  `ADDRESS` varchar(100) NOT NULL,
  `EMAIL` varchar(50) NOT NULL,
  `PHONE` varchar(20) NOT NULL,
  `PASSWORD_HASH` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `CUSTOMER`
--

INSERT INTO `CUSTOMER` (`CUSTOMER_ID`, `NAME`, `DATE_OF_BIRTH`, `ADDRESS`, `EMAIL`, `PHONE`, `PASSWORD_HASH`) VALUES
(203194, 'Tim Shaw', '1986-08-19', '374 Loe Street, Los Angeles, California, 90012', 'shaw4589@outlook.com', '2135550184', '$2y$10$yZPS8HVJNmw9gj9Aev38D.4o92II4SWwLtQNDZ5V51/Faf0yNJLGO'),
(310348, 'Jared Stevenson', '1976-01-10', '737 Glory Road, Loretto, TN, 38469', 'jsteven28@gmail.com', '9738741226', '$2y$10$TZbWNUzPr2/mL2eGxqXlfOtmWHFwH3b.29WRHtcfGwxt19IaavvHy'),
(314117, 'Leia Hayes', '1971-12-02', '1488 Adamsville Road, Laredo, TX, 78040', 'LeHayes12@gmail.com', '7324695678', '$2y$10$3Kro8Ze3EixtY2dy.k1Rr.Bh0MLFC8iv2mno0Fs00/blcWw3U7.9.'),
(458362, 'Danielle Jacobson', '1980-08-18', '310 Marshall DR, Hoboken, NJ, 07030', 'danielle_jacobson_119@gmail.com', '2018025678', '$2y$10$ahn.w6ljDd1C7x1I7C2jXuM8BnrUrnNpvtYDkbdeMJhFBW6l.8oQ2'),
(696144, 'Paige Barlow', '1984-06-21', '374 Kyle Street, North Loup, Nebraska, 68859', 'PB7899@hotmail.com', '3084962683', '$2y$10$vSuzG541sDT15760yfzhoOb4WHTuwidRgQv/qir/jKhV6m5OynT16'),
(768640, 'Mario McCall', '1990-02-02', '3114 Flynn Street, Hanover, Maryland, 21076', 'mm123@hotmail.com', '7577549377', '$2y$10$mxNxpGK6synAUo7C3XUGfOO1oLocYz906nbYPit6EQY1FYyYqO5lW');

-- --------------------------------------------------------

--
-- Table structure for table `EMPLOYEE`
--

CREATE TABLE `EMPLOYEE` (
  `EMPLOYEE_ID` int(11) NOT NULL,
  `NAME` varchar(50) NOT NULL,
  `ROLE` varchar(50) NOT NULL,
  `SALARY` decimal(8,2) NOT NULL,
  `BRANCH_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `EMPLOYEE`
--

INSERT INTO `EMPLOYEE` (`EMPLOYEE_ID`, `NAME`, `ROLE`, `SALARY`, `BRANCH_ID`) VALUES
(10085394, 'Cindy Kidwell', 'Manager', 86000.00, 104),
(12249784, 'Rena Allison', 'Clerk', 35000.00, 101),
(18764397, 'Christopher Jones', 'Mechanic', 64000.00, 104),
(66553823, 'Olivia Kim', 'Manager', 86000.00, 105),
(72462024, 'George Drake', 'Manager', 75000.00, 102);

-- --------------------------------------------------------

--
-- Table structure for table `MAINTENANCE`
--

CREATE TABLE `MAINTENANCE` (
  `MAINTENANCE_ID` int(11) NOT NULL,
  `MAINTENANCE_DATE` date NOT NULL,
  `DESCRIPTION` varchar(100) NOT NULL,
  `COST` decimal(8,2) NOT NULL,
  `CAR_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `PAYMENT`
--

CREATE TABLE `PAYMENT` (
  `PAYMENT_ID` int(11) NOT NULL,
  `PAYMENT_DATE` date NOT NULL,
  `METHOD` varchar(50) NOT NULL,
  `AMOUNT` decimal(8,2) NOT NULL,
  `RENTAL_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `RENTAL`
--

CREATE TABLE `RENTAL` (
  `RENTAL_ID` int(11) NOT NULL,
  `START_DATE` date NOT NULL,
  `END_DATE` date NOT NULL,
  `DAILY_RATE` decimal(8,2) NOT NULL,
  `TOTAL_COST` decimal(8,2) NOT NULL,
  `CAR_ID` int(11) NOT NULL,
  `CUSTOMER_ID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `BRANCH`
--
ALTER TABLE `BRANCH`
  ADD PRIMARY KEY (`BRANCH_ID`);

--
-- Indexes for table `CAR`
--
ALTER TABLE `CAR`
  ADD PRIMARY KEY (`CAR_ID`),
  ADD UNIQUE KEY `LICENSE_PLATE` (`LICENSE_PLATE`),
  ADD KEY `BRANCH_ID` (`BRANCH_ID`);

--
-- Indexes for table `CUSTOMER`
--
ALTER TABLE `CUSTOMER`
  ADD PRIMARY KEY (`CUSTOMER_ID`);

--
-- Indexes for table `EMPLOYEE`
--
ALTER TABLE `EMPLOYEE`
  ADD PRIMARY KEY (`EMPLOYEE_ID`),
  ADD KEY `BRANCH_ID` (`BRANCH_ID`);

--
-- Indexes for table `MAINTENANCE`
--
ALTER TABLE `MAINTENANCE`
  ADD PRIMARY KEY (`MAINTENANCE_ID`),
  ADD KEY `CAR_ID` (`CAR_ID`);

--
-- Indexes for table `PAYMENT`
--
ALTER TABLE `PAYMENT`
  ADD PRIMARY KEY (`PAYMENT_ID`),
  ADD KEY `RENTAL_ID` (`RENTAL_ID`);

--
-- Indexes for table `RENTAL`
--
ALTER TABLE `RENTAL`
  ADD PRIMARY KEY (`RENTAL_ID`),
  ADD KEY `CUSTOMER_ID` (`CUSTOMER_ID`),
  ADD KEY `CAR_ID` (`CAR_ID`);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `CAR`
--
ALTER TABLE `CAR`
  ADD CONSTRAINT `car_ibfk_1` FOREIGN KEY (`BRANCH_ID`) REFERENCES `BRANCH` (`BRANCH_ID`);

--
-- Constraints for table `EMPLOYEE`
--
ALTER TABLE `EMPLOYEE`
  ADD CONSTRAINT `employee_ibfk_1` FOREIGN KEY (`BRANCH_ID`) REFERENCES `BRANCH` (`BRANCH_ID`);

--
-- Constraints for table `MAINTENANCE`
--
ALTER TABLE `MAINTENANCE`
  ADD CONSTRAINT `maintenance_ibfk_1` FOREIGN KEY (`CAR_ID`) REFERENCES `CAR` (`CAR_ID`);

--
-- Constraints for table `PAYMENT`
--
ALTER TABLE `PAYMENT`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`RENTAL_ID`) REFERENCES `RENTAL` (`RENTAL_ID`);

--
-- Constraints for table `RENTAL`
--
ALTER TABLE `RENTAL`
  ADD CONSTRAINT `rental_ibfk_1` FOREIGN KEY (`CUSTOMER_ID`) REFERENCES `CUSTOMER` (`CUSTOMER_ID`),
  ADD CONSTRAINT `rental_ibfk_2` FOREIGN KEY (`CAR_ID`) REFERENCES `CAR` (`CAR_ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
