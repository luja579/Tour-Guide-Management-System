-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 04, 2025 at 10:06 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `journease`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `package_id` int(11) NOT NULL,
  `destination_id` int(11) NOT NULL,
  `booking_from` date NOT NULL,
  `booking_upto` date NOT NULL,
  `no_of_people` varchar(225) NOT NULL,
  `message` varchar(2225) NOT NULL,
  `status` enum('Pending','Confirmed','Cancelled') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`booking_id`, `user_id`, `package_id`, `destination_id`, `booking_from`, `booking_upto`, `no_of_people`, `message`, `status`) VALUES
(23, 7, 18, 8, '2025-02-20', '2025-02-25', '5', 'hello', 'Cancelled'),
(24, 7, 19, 4, '2025-02-21', '2025-02-25', '6', 'Cancelled ', 'Cancelled'),
(26, 11, 20, 9, '2025-02-22', '2025-02-27', '5', 'mustang', 'Confirmed'),
(27, 12, 18, 8, '2025-02-26', '2025-03-03', '5', 'User has cancelled the booking.', 'Cancelled'),
(28, 7, 18, 8, '2025-02-26', '2025-03-03', '3', 'Cancelled ', 'Confirmed'),
(29, 13, 18, 8, '2025-03-01', '2025-03-03', '5', 'hello', 'Confirmed'),
(30, 14, 18, 8, '2025-03-01', '2025-03-05', '4', 'hello', 'Pending'),
(32, 16, 18, 8, '2025-03-01', '2025-03-05', '4', 'hello', 'Confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `contact_id` int(11) NOT NULL,
  `contact_title` varchar(255) NOT NULL,
  `place` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`contact_id`, `contact_title`, `place`, `email`, `phone`) VALUES
(1, 'Get In Touch', 'Chandragiri,KTM', 'journease999@gmail.com', '+977654356443');

-- --------------------------------------------------------

--
-- Table structure for table `destination`
--

CREATE TABLE `destination` (
  `destination_id` int(11) NOT NULL,
  `title` varchar(225) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(225) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `destination`
--

INSERT INTO `destination` (`destination_id`, `title`, `description`, `image`) VALUES
(4, 'Ilam bazzar', 'Ilam is beautiful city .', 'ilam.jpg'),
(8, 'Pokhara', 'Pokhara is a city in central Nepal known for its natural beauty, adventure activities, and trekking base. Pokhara is located on the banks of Phewa Lake, about 120 miles west of Kathmandu. It\'s the second most populated city in Nepal and the largest metropolitan city by area. ', 'uploads/Colorful-boats-in-Fewa-Taal-Pokhara.webp'),
(11, 'Mustang', 'Mustang is a beautiful city.', 'uploads/Manang-and-Annapurna-circuit.webp'),
(13, 'Manang', 'Manang has many beautiful places.', 'uploads/manang.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `package`
--

CREATE TABLE `package` (
  `package_id` int(11) NOT NULL,
  `destination_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `package_name` varchar(200) NOT NULL,
  `duration` varchar(200) NOT NULL,
  `facilities` varchar(200) NOT NULL,
  `fee` decimal(10,2) NOT NULL,
  `company` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `package`
--

INSERT INTO `package` (`package_id`, `destination_id`, `user_id`, `package_name`, `duration`, `facilities`, `fee`, `company`) VALUES
(17, 4, 5, 'just', '2 weeks', 'accomodation', 9000.00, 'just chilll'),
(18, 8, 6, 'Pokhara Palace', '2 weeks', 'accomodation', 9000.00, 'Tuesday Company'),
(19, 4, 10, 'Ilam village', '1 weeks', 'accomodation', 6000.00, 'Lets goo'),
(21, 8, 5, 'dfg', '2 week', 'dinner', 8000.00, 'abc company'),
(23, 11, 6, 'Mustang  ride', '5 weeks', 'Breakfast,dinner', 15000.00, 'hello company'),
(24, 11, 6, 'Mustang  ride', '5 weeks', 'Breakfast,dinner', 5000.00, 'hello company'),
(25, 11, 6, 'Mustang  ride', '5 weeks', 'Breakfast,dinner', 5000.00, 'hello company');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `name` varchar(225) NOT NULL,
  `email` varchar(225) NOT NULL,
  `password` varchar(225) NOT NULL,
  `address` varchar(225) NOT NULL,
  `contact` varchar(225) NOT NULL,
  `role` varchar(225) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `email`, `password`, `address`, `contact`, `role`) VALUES
(1, 'Admin', 'journease111@gmail.com', 'Jour76@!', 'Kathmandu', '9860721620', 'admin'),
(3, 'some', 'juna233@gmail.com', '$2y$10$VMHhXFoKP6BxNW.SzDu0EudJi9YZy3KxDFICdLqrQ.jgChhQXG8.i', 'kalanki', '9836409273', 'user'),
(5, 'admin', 'journease999@gmail.com', '$2y$10$HbJ6N35Rij7JhKey2CDHI.VWCV0N1snPLXEnkgeCD1/jBrfCLjADy', 'Kathmandu', '9856432100', 'admin'),
(6, 'agent', 'agentmgr123@gmail.com', '$2y$10$WDg96xFwwRftL5w2wnka4ui9rdKsiNAJ64afuzSuGVFN/cGbqJdDy', 'Kathmandu', '9856432110', 'agent'),
(7, 'Susmita', 'susmita123@gmail.com', '$2y$10$xjmNbWA9TiSolMtExfkejumOCynK97041YFJt2eKTLDqFul6tvon6', 'thankot', '9836409273', 'user'),
(8, 'luja', 'lujamhrz111@gmail.com', '$2y$10$CcIPyStECXPBFozqmEOaOupuuOLIHj9ZIqSjuaJXsKJfZl3A2FURa', 'machchhegaun', '9857674834', 'user'),
(9, 'akash', 'akash123@gmail.com', '$2y$10$2235PTNPfW8tWWGSL/uC4urN5AgYERRJoZdoedzREn2ph0K7IxWm2', 'kathmandu', '9456345123', 'user'),
(10, 'manager', 'manager123@gmail.com', '$2y$10$JDSVysLJdjvlYywXOiZvO.tNNsjBgw4T5iJfF.tItxjPkdeySaJ/G', 'kathmandu', '9854858568', 'agent'),
(11, 'abc', 'abc123@gmail.com', '$2y$10$PLPEBeTA8VUaUXuZWQp2NOQfiSkzgAiK7fIWt4rB8XMggx//FCRrC', 'Kathmandu', '9867586758', 'user'),
(12, 'luja', 'luja123@gmail.com', '$2y$10$AtWO1t9jYmQI69w4ScW3XOOCq.RPqC3nkElcu1NaaGUldgLRns5lG', 'Kathmandu', '9867586758', 'user'),
(14, 'xyz', 'xyz123@gmail.com', '$2y$10$hFL4kJCXR8FlWtdhHmv8k.NZgn.Ge0ZSvPb9YbYzPyNmliIsCQMie', 'Kathmandu', '9584756324', 'user'),
(16, 'asd', 'asd123@gmail.com', '$2y$10$SbmArPEP9NHFXebKZKDHNe0bTsss28HIU7/fK378DPXzSoxuTfgAS', 'Kathmandu', '9865743456', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `user` (`user_id`),
  ADD KEY `destination` (`destination_id`),
  ADD KEY `package` (`package_id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`contact_id`);

--
-- Indexes for table `destination`
--
ALTER TABLE `destination`
  ADD PRIMARY KEY (`destination_id`);

--
-- Indexes for table `package`
--
ALTER TABLE `package`
  ADD PRIMARY KEY (`package_id`),
  ADD KEY `destination_id` (`destination_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `contact_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `destination`
--
ALTER TABLE `destination`
  MODIFY `destination_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `package`
--
ALTER TABLE `package`
  MODIFY `package_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `package`
--
ALTER TABLE `package`
  ADD CONSTRAINT `package_ibfk_1` FOREIGN KEY (`destination_id`) REFERENCES `destination` (`destination_id`),
  ADD CONSTRAINT `user_id` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
