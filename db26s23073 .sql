-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 22, 2026 at 03:16 PM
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
-- Database: `db26s23073`
--

-- --------------------------------------------------------

--
-- Table structure for table `infmovie`
--

CREATE TABLE `infmovie` (
  `movnam` varchar(50) NOT NULL,
  `movid` int(11) NOT NULL,
  `movdate` int(11) NOT NULL,
  `genre` varchar(50) NOT NULL,
  `country` varchar(50) DEFAULT NULL,
  `trailer_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `infmovie`
--

INSERT INTO `infmovie` (`movnam`, `movid`, `movdate`, `genre`, `country`, `trailer_url`) VALUES
('Harry Potter and the Philosopher s Stone', 101, 2001, 'Fantasy ', 'United Kingdom', 'https://www.youtube.com/watch?v=VyHV0BRtdxo'),
('Tubelight', 102, 2017, 'Drama', 'India', 'https://www.youtube.com/watch?v=PGQRNKHJwH4'),
('Hope', 103, 2013, 'Drama', 'South Korea', 'https://www.youtube.com/watch?v=WCkkwl-9bmw'),
('The Nun', 104, 2018, 'Horror', 'Romania', 'https://www.youtube.com/watch?v=pzD9zGcUNrw'),
('Frozen', 105, 2013, 'Family', 'Norway', 'https://www.youtube.com/watch?v=Zi4LMpSDccc'),
('Maleficent: Mistress of Evil', 106, 2019, 'Adventure', 'American', 'https://www.youtube.com/watch?v=getvJuIybxw'),
('Turning Red', 107, 2023, 'Comedy / Animation', 'American ', 'https://www.youtube.com/watch?v=XdKzUbAiswE'),
('Bajrangi Bhaijaan', 108, 2015, 'Drama', 'India', 'https://www.youtube.com/watch?v=4nwAra0mz_Q'),
('COCO', 115, 2017, 'Family', 'American ', 'https://www.youtube.com/watch?v=xlnPHQ3TLX8');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `reviewid` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `movid` int(11) DEFAULT NULL,
  `rating` int(5) DEFAULT NULL
) ;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`reviewid`, `user_id`, `movid`, `rating`) VALUES
(1, 4, 102, 5),
(2, 3, 103, 2),
(3, 4, 103, 5),
(4, 2, 106, 5),
(5, 2, 101, 5),
(8, 4, 104, 5),
(9, 1, 106, 2),
(11, 1, 115, 5),
(12, 5, 115, 3);

-- --------------------------------------------------------

--
-- Table structure for table `sports`
--

CREATE TABLE `sports` (
  `SportID` int(11) NOT NULL,
  `SportName` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `student`
--

CREATE TABLE `student` (
  `StudID` varchar(20) NOT NULL,
  `StudName` varchar(100) NOT NULL,
  `StudDept` varchar(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student`
--

INSERT INTO `student` (`StudID`, `StudName`, `StudDept`) VALUES
('1', 'Fatma', 'IT'),
('2', 'Sara', 'ENG');

-- --------------------------------------------------------

--
-- Table structure for table `studsports`
--

CREATE TABLE `studsports` (
  `ID` int(11) NOT NULL,
  `StudID` varchar(20) NOT NULL,
  `SportID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(40) NOT NULL,
  `password` varchar(15) NOT NULL,
  `country` varchar(50) DEFAULT NULL,
  `gender` enum('Male','Female') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `username`, `email`, `password`, `country`, `gender`) VALUES
(1, 'Fatma', 'faii_50', 'alaamrifa123@gmail.com', '202cb962ac59075', 'Oman', 'Female'),
(2, 'Ahmed', 'ahmed_523', 'ahmed565@gmail.com', '202cb962ac59075', 'UAE', 'Male'),
(3, 'Sara', 'sara_54', 'sara9980@gmail.com', '202cb962ac59075', 'Qatar', 'Female'),
(4, 'Omar', 'om_56_ar', 'omar9898@gmail.com', '202cb962ac59075', 'Oman', 'Male'),
(5, 'Suha', 'su_51', 'suha253@gmail.com', '202cb962ac59075', 'Syria', 'Female'),
(6, 'Nasser', 'nas_7_o', 'nasser884@gmail.com', '202cb962ac59075', 'Oman', 'Male');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `infmovie`
--
ALTER TABLE `infmovie`
  ADD PRIMARY KEY (`movid`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`reviewid`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `fk_movie_reviews` (`movid`);

--
-- Indexes for table `sports`
--
ALTER TABLE `sports`
  ADD PRIMARY KEY (`SportID`);

--
-- Indexes for table `student`
--
ALTER TABLE `student`
  ADD PRIMARY KEY (`StudID`);

--
-- Indexes for table `studsports`
--
ALTER TABLE `studsports`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `SportID` (`SportID`),
  ADD KEY `studsports_ibfk_1` (`StudID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `infmovie`
--
ALTER TABLE `infmovie`
  MODIFY `movid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=117;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `reviewid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sports`
--
ALTER TABLE `sports`
  MODIFY `SportID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_movie_reviews` FOREIGN KEY (`movid`) REFERENCES `infmovie` (`movid`),
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`movid`) REFERENCES `infmovie` (`movid`),
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `studsports`
--
ALTER TABLE `studsports`
  ADD CONSTRAINT `studsports_ibfk_1` FOREIGN KEY (`StudID`) REFERENCES `student` (`StudID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
