-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 26, 2021 at 01:12 PM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 7.4.23

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `vateslanka`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbcandidates`
--

CREATE TABLE `tbcandidates` (
  `candidate_id` int(11) NOT NULL,
  `candidate_name` varchar(100) NOT NULL,
  `party` varchar(100) NOT NULL,
  `candidate_votes` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbcandidates`
--

INSERT INTO `tbcandidates` (`candidate_id`, `candidate_name`, `party`, `candidate_votes`) VALUES
(24, 'Mahinda Rajapaksha', '17', 1),
(25, 'Namal Rajapacksha', '17', 1),
(26, 'Anura Disanayake', '16', 1),
(27, 'Maithripala Sirisena', '15', 1),
(28, 'Ranil Wikramasinghe', '13', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tblvotes`
--

CREATE TABLE `tblvotes` (
  `id` int(11) NOT NULL,
  `voterid` int(5) NOT NULL,
  `partyid` int(5) NOT NULL,
  `candidateid` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tblvotes`
--

INSERT INTO `tblvotes` (`id`, `voterid`, `partyid`, `candidateid`) VALUES
(11, 26, 17, 24),
(12, 27, 17, 25),
(14, 27, 15, 27),
(15, 27, 16, 26);

-- --------------------------------------------------------

--
-- Table structure for table `tbmembers`
--

CREATE TABLE `tbmembers` (
  `member_id` int(5) NOT NULL,
  `first_name` varchar(45) NOT NULL,
  `last_name` varchar(45) NOT NULL,
  `nic` varchar(12) NOT NULL,
  `address` varchar(100) NOT NULL,
  `contact` int(10) NOT NULL,
  `email` varchar(45) NOT NULL,
  `password` varchar(45) NOT NULL,
  `isactive` int(11) NOT NULL,
  `user_type` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbmembers`
--

INSERT INTO `tbmembers` (`member_id`, `first_name`, `last_name`, `nic`, `address`, `contact`, `email`, `password`, `isactive`, `user_type`) VALUES
(26, 'maleesha', 'hettiarachchi', '200002903380', '235/b pannipitiya', 766317182, 'maleesha.pramodh.mph@gmail.com', 'maleesha123', 1, 1),
(27, 'biman', 'gunarathne', '200012345678', '23/c IDH', 778909879, 'biman@gmail.com', '1234', 1, 2);

-- --------------------------------------------------------

--
-- Table structure for table `tbpositions`
--

CREATE TABLE `tbpositions` (
  `party_id` int(5) NOT NULL,
  `party_name` varchar(200) NOT NULL,
  `abbreviation` varchar(200) NOT NULL,
  `image` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `tbpositions`
--

INSERT INTO `tbpositions` (`party_id`, `party_name`, `abbreviation`, `image`) VALUES
(13, 'United National Party', 'UNP', 'United_National_Party_logo.png'),
(15, 'Sri Lanka Freedom Party', 'SLFP', 'Sri_Lanka_Freedom_Party_election_symbol.png'),
(16, 'Janatha Vimukthi Peramuna', 'JVP', '95px-JVP_election_symbol.png'),
(17, 'Sri Lanka Podujana Peramuna', 'SLPP', 'Sri_Lanka_Podujana_Peramuna_logo.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbcandidates`
--
ALTER TABLE `tbcandidates`
  ADD PRIMARY KEY (`candidate_id`);

--
-- Indexes for table `tblvotes`
--
ALTER TABLE `tblvotes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk` (`voterid`),
  ADD KEY `fkd` (`partyid`),
  ADD KEY `fkg` (`candidateid`);

--
-- Indexes for table `tbmembers`
--
ALTER TABLE `tbmembers`
  ADD PRIMARY KEY (`member_id`),
  ADD UNIQUE KEY `nic` (`nic`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `tbpositions`
--
ALTER TABLE `tbpositions`
  ADD PRIMARY KEY (`party_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbcandidates`
--
ALTER TABLE `tbcandidates`
  MODIFY `candidate_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `tblvotes`
--
ALTER TABLE `tblvotes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `tbmembers`
--
ALTER TABLE `tbmembers`
  MODIFY `member_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `tbpositions`
--
ALTER TABLE `tbpositions`
  MODIFY `party_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tblvotes`
--
ALTER TABLE `tblvotes`
  ADD CONSTRAINT `fk` FOREIGN KEY (`voterid`) REFERENCES `tbmembers` (`member_id`),
  ADD CONSTRAINT `fkd` FOREIGN KEY (`partyid`) REFERENCES `tbpositions` (`party_id`),
  ADD CONSTRAINT `fkg` FOREIGN KEY (`candidateid`) REFERENCES `tbcandidates` (`candidate_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
