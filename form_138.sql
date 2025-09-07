-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 07, 2025 at 03:58 AM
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
-- Database: `form_138`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2a$12$eGQUsAqK4jf/24bMmkF7Kec0W3qJlh0wz.cNHD3KpvAniqzohblYm');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `no_of_school_days` int(11) DEFAULT NULL,
  `no_of_days_present` int(11) DEFAULT NULL,
  `no_of_days_absent` int(11) DEFAULT NULL,
  `monthyear` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `student_id`, `no_of_school_days`, `no_of_days_present`, `no_of_days_absent`, `monthyear`) VALUES
(1, 1, 20, 18, 2, '2024-06-01'),
(2, 1, 20, 19, 1, '2024-07-01'),
(3, 1, 20, 20, 0, '2024-08-01'),
(4, 1, 20, 18, 2, '2024-09-01'),
(5, 1, 20, 19, 1, '2024-10-01'),
(6, 1, 20, 20, 0, '2024-11-01'),
(7, 1, 20, 18, 2, '2024-12-01'),
(8, 1, 20, 19, 1, '2025-01-01'),
(9, 1, 20, 20, 0, '2025-02-01'),
(10, 1, 20, 18, 2, '2025-03-01'),
(11, 1, 20, 19, 1, '2025-04-01'),
(12, 2, 20, 19, 1, '2024-06-01'),
(13, 2, 20, 20, 0, '2024-07-01'),
(14, 2, 20, 18, 2, '2024-08-01'),
(15, 2, 20, 19, 1, '2024-09-01'),
(16, 2, 20, 20, 0, '2024-10-01'),
(17, 2, 20, 18, 2, '2024-11-01'),
(18, 2, 20, 19, 1, '2024-12-01'),
(19, 2, 20, 20, 0, '2025-01-01'),
(20, 2, 20, 18, 2, '2025-02-01'),
(21, 2, 20, 19, 1, '2025-03-01'),
(22, 2, 20, 20, 0, '2025-04-01'),
(23, 3, NULL, NULL, NULL, '2024-06-01'),
(24, 3, NULL, NULL, NULL, '2024-07-01'),
(25, 3, NULL, NULL, NULL, '2024-08-01'),
(26, 3, NULL, NULL, NULL, '2024-09-01'),
(27, 3, NULL, NULL, NULL, '2024-10-01'),
(28, 3, NULL, NULL, NULL, '2024-11-01'),
(29, 3, NULL, NULL, NULL, '2024-12-01'),
(30, 3, NULL, NULL, NULL, '2025-01-01'),
(31, 3, NULL, NULL, NULL, '2025-02-01'),
(32, 3, NULL, NULL, NULL, '2025-03-01'),
(33, 3, NULL, NULL, NULL, '2025-04-01'),
(34, 4, NULL, NULL, NULL, '2024-06-01'),
(35, 4, NULL, NULL, NULL, '2024-07-01'),
(36, 4, NULL, NULL, NULL, '2024-08-01'),
(37, 4, NULL, NULL, NULL, '2024-09-01'),
(38, 4, NULL, NULL, NULL, '2024-10-01'),
(39, 4, NULL, NULL, NULL, '2024-11-01'),
(40, 4, NULL, NULL, NULL, '2024-12-01'),
(41, 4, NULL, NULL, NULL, '2025-01-01'),
(42, 4, NULL, NULL, NULL, '2025-02-01'),
(43, 4, NULL, NULL, NULL, '2025-03-01'),
(44, 4, NULL, NULL, NULL, '2025-04-01'),
(45, 5, NULL, NULL, NULL, '2024-06-01'),
(46, 5, NULL, NULL, NULL, '2024-07-01'),
(47, 5, NULL, NULL, NULL, '2024-08-01'),
(48, 5, NULL, NULL, NULL, '2024-09-01'),
(49, 5, NULL, NULL, NULL, '2024-10-01'),
(50, 5, NULL, NULL, NULL, '2024-11-01'),
(51, 5, NULL, NULL, NULL, '2024-12-01'),
(52, 5, NULL, NULL, NULL, '2025-01-01'),
(53, 5, NULL, NULL, NULL, '2025-02-01'),
(54, 5, NULL, NULL, NULL, '2025-03-01'),
(55, 5, NULL, NULL, NULL, '2025-04-01'),
(56, 6, NULL, NULL, NULL, '2024-06-01'),
(57, 6, NULL, NULL, NULL, '2024-07-01'),
(58, 6, NULL, NULL, NULL, '2024-08-01'),
(59, 6, NULL, NULL, NULL, '2024-09-01'),
(60, 6, NULL, NULL, NULL, '2024-10-01'),
(61, 6, NULL, NULL, NULL, '2024-11-01'),
(62, 6, NULL, NULL, NULL, '2024-12-01'),
(63, 6, NULL, NULL, NULL, '2025-01-01'),
(64, 6, NULL, NULL, NULL, '2025-02-01'),
(65, 6, NULL, NULL, NULL, '2025-03-01'),
(66, 6, NULL, NULL, NULL, '2025-04-01'),
(67, 7, NULL, NULL, NULL, '2024-06-01'),
(68, 7, NULL, NULL, NULL, '2024-07-01'),
(69, 7, NULL, NULL, NULL, '2024-08-01'),
(70, 7, NULL, NULL, NULL, '2024-09-01'),
(71, 7, NULL, NULL, NULL, '2024-10-01'),
(72, 7, NULL, NULL, NULL, '2024-11-01'),
(73, 7, NULL, NULL, NULL, '2024-12-01'),
(74, 7, NULL, NULL, NULL, '2025-01-01'),
(75, 7, NULL, NULL, NULL, '2025-02-01'),
(76, 7, NULL, NULL, NULL, '2025-03-01'),
(77, 7, NULL, NULL, NULL, '2025-04-01'),
(78, 8, NULL, NULL, NULL, '2024-06-01'),
(79, 8, NULL, NULL, NULL, '2024-07-01'),
(80, 8, NULL, NULL, NULL, '2024-08-01'),
(81, 8, NULL, NULL, NULL, '2024-09-01'),
(82, 8, NULL, NULL, NULL, '2024-10-01'),
(83, 8, NULL, NULL, NULL, '2024-11-01'),
(84, 8, NULL, NULL, NULL, '2024-12-01'),
(85, 8, NULL, NULL, NULL, '2025-01-01'),
(86, 8, NULL, NULL, NULL, '2025-02-01'),
(87, 8, NULL, NULL, NULL, '2025-03-01'),
(88, 8, NULL, NULL, NULL, '2025-04-01'),
(89, 9, NULL, NULL, NULL, '2024-06-01'),
(90, 9, NULL, NULL, NULL, '2024-07-01'),
(91, 9, NULL, NULL, NULL, '2024-08-01'),
(92, 9, NULL, NULL, NULL, '2024-09-01'),
(93, 9, NULL, NULL, NULL, '2024-10-01'),
(94, 9, NULL, NULL, NULL, '2024-11-01'),
(95, 9, NULL, NULL, NULL, '2024-12-01'),
(96, 9, NULL, NULL, NULL, '2025-01-01'),
(97, 9, NULL, NULL, NULL, '2025-02-01'),
(98, 9, NULL, NULL, NULL, '2025-03-01'),
(99, 9, NULL, NULL, NULL, '2025-04-01'),
(100, 10, NULL, NULL, NULL, '2024-06-01'),
(101, 10, NULL, NULL, NULL, '2024-07-01'),
(102, 10, NULL, NULL, NULL, '2024-08-01'),
(103, 10, NULL, NULL, NULL, '2024-09-01'),
(104, 10, NULL, NULL, NULL, '2024-10-01'),
(105, 10, NULL, NULL, NULL, '2024-11-01'),
(106, 10, NULL, NULL, NULL, '2024-12-01'),
(107, 10, NULL, NULL, NULL, '2025-01-01'),
(108, 10, NULL, NULL, NULL, '2025-02-01'),
(109, 10, NULL, NULL, NULL, '2025-03-01'),
(110, 10, NULL, NULL, NULL, '2025-04-01'),
(111, 11, NULL, NULL, NULL, '2024-06-01'),
(112, 11, NULL, NULL, NULL, '2024-07-01'),
(113, 11, NULL, NULL, NULL, '2024-08-01'),
(114, 11, NULL, NULL, NULL, '2024-09-01'),
(115, 11, NULL, NULL, NULL, '2024-10-01'),
(116, 11, NULL, NULL, NULL, '2024-11-01'),
(117, 11, NULL, NULL, NULL, '2024-12-01'),
(118, 11, NULL, NULL, NULL, '2025-01-01'),
(119, 11, NULL, NULL, NULL, '2025-02-01'),
(120, 11, NULL, NULL, NULL, '2025-03-01'),
(121, 11, NULL, NULL, NULL, '2025-04-01');

--
-- Triggers `attendance`
--
DELIMITER $$
CREATE TRIGGER `calculate_absent_days` BEFORE UPDATE ON `attendance` FOR EACH ROW BEGIN
    -- Check if both no_of_school_days and no_of_days_present are not NULL
    IF NEW.no_of_school_days IS NOT NULL AND NEW.no_of_days_present IS NOT NULL THEN
        -- Calculate no_of_days_absent only if no NULL values are present
        SET NEW.no_of_days_absent = NEW.no_of_school_days - NEW.no_of_days_present;
    ELSE
        -- If either field is NULL, set no_of_days_absent to NULL
        SET NEW.no_of_days_absent = NULL;
    END IF;
END
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `calculate_total_attendance` AFTER UPDATE ON `attendance` FOR EACH ROW BEGIN
    DECLARE done INT DEFAULT 0;
    DECLARE current_student_id INT;
    DECLARE total_school_days INT;
    DECLARE total_days_present INT;
    DECLARE total_days_absent INT;
    DECLARE school_year YEAR;

    -- Declare a cursor to iterate through all unique student IDs in the attendance table
    DECLARE student_cursor CURSOR FOR
        SELECT DISTINCT student_id
        FROM attendance
        WHERE monthyear BETWEEN CONCAT(school_year, '-06-01') AND CONCAT((school_year + 1), '-04-01');

    -- Declare a handler for when no more rows are found
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET done = 1;

    -- Fetch the start_school_year from the schools table
    SELECT start_school_year INTO school_year
    FROM schools
    LIMIT 1;

    -- Open the cursor
    OPEN student_cursor;

    -- Loop through each student
    student_loop: LOOP
        FETCH student_cursor INTO current_student_id;

        -- Exit the loop if no more students are found
        IF done THEN
            LEAVE student_loop;
        END IF;

        -- Check if any NULL values exist in the relevant fields for the current student within the date range
        IF NOT EXISTS (
            SELECT 1
            FROM attendance
            WHERE student_id = current_student_id
              AND monthyear BETWEEN CONCAT(school_year, '-06-01') AND CONCAT((school_year + 1), '-04-01')
              AND (no_of_school_days IS NULL OR no_of_days_present IS NULL OR no_of_days_absent IS NULL)
        ) THEN
            -- Calculate total school days, days present, and days absent for the current student
            SELECT SUM(no_of_school_days), SUM(no_of_days_present), SUM(no_of_days_absent)
            INTO total_school_days, total_days_present, total_days_absent
            FROM attendance
            WHERE student_id = current_student_id
              AND monthyear BETWEEN CONCAT(school_year, '-06-01') AND CONCAT((school_year + 1), '-04-01');

            -- Update total attendance in the total_attendance table
            UPDATE total_attendance
            SET 
                total_school_days = total_school_days,
                total_days_present = total_days_present,
                total_days_absent = total_days_absent
            WHERE student_id = current_student_id;
        END IF;
    END LOOP;

    -- Close the cursor
    CLOSE student_cursor;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `core_values`
--

CREATE TABLE `core_values` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `quarter` enum('Q1','Q2','Q3','Q4') NOT NULL,
  `Maka_Diyos1` enum('AO','SO','RO','NO') DEFAULT NULL,
  `Maka_Diyos2` enum('AO','SO','RO','NO') DEFAULT NULL,
  `Makatao1` enum('AO','SO','RO','NO') DEFAULT NULL,
  `Makatao2` enum('AO','SO','RO','NO') DEFAULT NULL,
  `Makakalikasan1` enum('AO','SO','RO','NO') DEFAULT NULL,
  `Makabansa1` enum('AO','SO','RO','NO') DEFAULT NULL,
  `Makabansa2` enum('AO','SO','RO','NO') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `core_values`
--

INSERT INTO `core_values` (`id`, `student_id`, `quarter`, `Maka_Diyos1`, `Maka_Diyos2`, `Makatao1`, `Makatao2`, `Makakalikasan1`, `Makabansa1`, `Makabansa2`) VALUES
(1, 1, 'Q1', 'SO', 'AO', 'SO', 'AO', 'SO', 'AO', 'SO'),
(2, 1, 'Q2', 'AO', 'SO', 'NO', 'SO', 'AO', 'SO', 'RO'),
(3, 1, 'Q3', 'SO', 'AO', 'SO', 'AO', 'SO', 'AO', 'SO'),
(4, 1, 'Q4', 'AO', 'SO', 'NO', 'SO', 'RO', 'SO', 'AO'),
(5, 2, 'Q1', 'AO', 'SO', 'AO', 'SO', 'AO', 'SO', 'AO'),
(6, 2, 'Q2', 'SO', 'RO', 'NO', 'AO', 'SO', 'AO', 'SO'),
(7, 2, 'Q3', 'AO', 'SO', 'AO', 'SO', 'AO', 'NO', 'AO'),
(8, 2, 'Q4', 'SO', 'NO', 'SO', 'AO', 'SO', 'RO', 'SO'),
(9, 3, 'Q1', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(10, 3, 'Q2', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(11, 3, 'Q3', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(12, 3, 'Q4', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(13, 4, 'Q1', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(14, 4, 'Q2', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(15, 4, 'Q3', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(16, 4, 'Q4', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(17, 5, 'Q1', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(18, 5, 'Q2', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(19, 5, 'Q3', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(20, 5, 'Q4', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(21, 6, 'Q1', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(22, 6, 'Q2', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(23, 6, 'Q3', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(24, 6, 'Q4', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(25, 7, 'Q1', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(26, 7, 'Q2', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(27, 7, 'Q3', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(28, 7, 'Q4', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(29, 8, 'Q1', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(30, 8, 'Q2', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(31, 8, 'Q3', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(32, 8, 'Q4', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(33, 9, 'Q1', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(34, 9, 'Q2', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(35, 9, 'Q3', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(36, 9, 'Q4', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(37, 10, 'Q1', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(38, 10, 'Q2', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(39, 10, 'Q3', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(40, 10, 'Q4', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(41, 11, 'Q1', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(42, 11, 'Q2', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(43, 11, 'Q3', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(44, 11, 'Q4', NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `general_average`
--

CREATE TABLE `general_average` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `general_average` decimal(5,1) DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `general_average`
--

INSERT INTO `general_average` (`id`, `student_id`, `general_average`, `remarks`) VALUES
(1, 1, 89.2, 'Passed'),
(2, 2, 88.4, 'Passed'),
(3, 3, NULL, NULL),
(4, 4, NULL, NULL),
(5, 5, NULL, NULL),
(6, 6, NULL, NULL),
(7, 7, NULL, NULL),
(8, 8, NULL, NULL),
(9, 9, NULL, NULL),
(10, 10, NULL, NULL),
(11, 11, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `learning_progress`
--

CREATE TABLE `learning_progress` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `FIL` decimal(5,1) DEFAULT NULL,
  `FIL_remarks` varchar(20) DEFAULT NULL,
  `ENG` decimal(5,1) DEFAULT NULL,
  `ENG_remarks` varchar(20) DEFAULT NULL,
  `MATH` decimal(5,1) DEFAULT NULL,
  `MATH_remarks` varchar(20) DEFAULT NULL,
  `SCI` decimal(5,1) DEFAULT NULL,
  `SCI_remarks` varchar(20) DEFAULT NULL,
  `AP` decimal(5,1) DEFAULT NULL,
  `AP_remarks` varchar(20) DEFAULT NULL,
  `TLE` decimal(5,1) DEFAULT NULL,
  `TLE_remarks` varchar(20) DEFAULT NULL,
  `MAPEH` decimal(5,1) DEFAULT NULL,
  `MAPEH_remarks` varchar(20) DEFAULT NULL,
  `ESP` decimal(5,1) DEFAULT NULL,
  `ESP_remarks` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `learning_progress`
--

INSERT INTO `learning_progress` (`id`, `student_id`, `FIL`, `FIL_remarks`, `ENG`, `ENG_remarks`, `MATH`, `MATH_remarks`, `SCI`, `SCI_remarks`, `AP`, `AP_remarks`, `TLE`, `TLE_remarks`, `MAPEH`, `MAPEH_remarks`, `ESP`, `ESP_remarks`) VALUES
(1, 1, 90.3, 'Passed', 87.0, 'Passed', 89.0, 'Passed', 91.8, 'Passed', 88.8, 'Passed', 86.8, 'Passed', 89.3, 'Passed', 90.8, 'Passed'),
(2, 2, 89.5, 'Passed', 87.3, 'Passed', 88.5, 'Passed', 91.3, 'Passed', 84.3, 'Passed', 86.3, 'Passed', 89.0, 'Passed', 90.8, 'Passed'),
(3, 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(4, 4, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(5, 5, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(6, 6, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(7, 7, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(8, 8, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(9, 9, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(10, 10, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(11, 11, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

--
-- Triggers `learning_progress`
--
DELIMITER $$
CREATE TRIGGER `calculate_general_average` AFTER UPDATE ON `learning_progress` FOR EACH ROW BEGIN
    DECLARE general_avg DECIMAL(5,2);

    -- Check if any subject grade is NULL in the updated row
    IF NEW.FIL IS NOT NULL AND NEW.ENG IS NOT NULL AND NEW.MATH IS NOT NULL AND 
       NEW.SCI IS NOT NULL AND NEW.AP IS NOT NULL AND NEW.TLE IS NOT NULL AND 
       NEW.MAPEH IS NOT NULL AND NEW.ESP IS NOT NULL THEN
	

        -- Calculate general average
        SET general_avg = (NEW.FIL + NEW.ENG + NEW.MATH + NEW.SCI + NEW.AP + NEW.TLE + NEW.MAPEH + NEW.ESP) / 8;

        -- Update general_average in the general_average table
        UPDATE general_average
        SET 
            general_average = general_avg,
            remarks = CASE WHEN general_avg >= 75 THEN 'Passed' ELSE 'Failed' END
        WHERE student_id = NEW.student_id;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `mapeh_prgress`
--

CREATE TABLE `mapeh_prgress` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `quarter` enum('Q1','Q2','Q3','Q4') NOT NULL,
  `MUSIC` decimal(5,1) DEFAULT NULL CHECK (`MUSIC` between 0 and 100),
  `ARTS` decimal(5,1) DEFAULT NULL CHECK (`ARTS` between 0 and 100),
  `PE` decimal(5,1) DEFAULT NULL CHECK (`PE` between 0 and 100),
  `HEALTH` decimal(5,1) DEFAULT NULL CHECK (`HEALTH` between 0 and 100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `mapeh_prgress`
--

INSERT INTO `mapeh_prgress` (`id`, `student_id`, `quarter`, `MUSIC`, `ARTS`, `PE`, `HEALTH`) VALUES
(1, 1, 'Q1', 89.0, 91.0, 86.0, 88.0),
(2, 1, 'Q2', 88.0, 90.0, 87.0, 89.0),
(3, 1, 'Q3', 90.0, 92.0, 89.0, 91.0),
(4, 1, 'Q4', 89.0, 91.0, 88.0, 90.0),
(5, 2, 'Q1', 88.0, 90.0, 87.0, 89.0),
(6, 2, 'Q2', 88.0, 90.0, 87.0, 89.0),
(7, 2, 'Q3', 89.0, 91.0, 88.0, 90.0),
(8, 2, 'Q4', 89.0, 91.0, 88.0, 90.0),
(9, 3, 'Q1', NULL, NULL, NULL, NULL),
(10, 3, 'Q2', NULL, NULL, NULL, NULL),
(11, 3, 'Q3', NULL, NULL, NULL, NULL),
(12, 3, 'Q4', NULL, NULL, NULL, NULL),
(13, 4, 'Q1', NULL, NULL, NULL, NULL),
(14, 4, 'Q2', NULL, NULL, NULL, NULL),
(15, 4, 'Q3', NULL, NULL, NULL, NULL),
(16, 4, 'Q4', NULL, NULL, NULL, NULL),
(17, 5, 'Q1', NULL, NULL, NULL, NULL),
(18, 5, 'Q2', NULL, NULL, NULL, NULL),
(19, 5, 'Q3', NULL, NULL, NULL, NULL),
(20, 5, 'Q4', NULL, NULL, NULL, NULL),
(21, 6, 'Q1', NULL, NULL, NULL, NULL),
(22, 6, 'Q2', NULL, NULL, NULL, NULL),
(23, 6, 'Q3', NULL, NULL, NULL, NULL),
(24, 6, 'Q4', NULL, NULL, NULL, NULL),
(25, 7, 'Q1', NULL, NULL, NULL, NULL),
(26, 7, 'Q2', NULL, NULL, NULL, NULL),
(27, 7, 'Q3', NULL, NULL, NULL, NULL),
(28, 7, 'Q4', NULL, NULL, NULL, NULL),
(29, 8, 'Q1', NULL, NULL, NULL, NULL),
(30, 8, 'Q2', NULL, NULL, NULL, NULL),
(31, 8, 'Q3', NULL, NULL, NULL, NULL),
(32, 8, 'Q4', NULL, NULL, NULL, NULL),
(33, 9, 'Q1', NULL, NULL, NULL, NULL),
(34, 9, 'Q2', NULL, NULL, NULL, NULL),
(35, 9, 'Q3', NULL, NULL, NULL, NULL),
(36, 9, 'Q4', NULL, NULL, NULL, NULL),
(37, 10, 'Q1', NULL, NULL, NULL, NULL),
(38, 10, 'Q2', NULL, NULL, NULL, NULL),
(39, 10, 'Q3', NULL, NULL, NULL, NULL),
(40, 10, 'Q4', NULL, NULL, NULL, NULL),
(41, 11, 'Q1', NULL, NULL, NULL, NULL),
(42, 11, 'Q2', NULL, NULL, NULL, NULL),
(43, 11, 'Q3', NULL, NULL, NULL, NULL),
(44, 11, 'Q4', NULL, NULL, NULL, NULL);

--
-- Triggers `mapeh_prgress`
--
DELIMITER $$
CREATE TRIGGER `calculate_quarter_grade_for_mapeh` AFTER UPDATE ON `mapeh_prgress` FOR EACH ROW BEGIN
    DECLARE mapeh_grade DECIMAL(5,1) DEFAULT NULL;

    -- Check if all MAPEH components (MUSIC, ARTS, PE, HEALTH) are not NULL for the current quarter
    IF NEW.MUSIC IS NOT NULL AND NEW.ARTS IS NOT NULL AND NEW.PE IS NOT NULL AND NEW.HEALTH IS NOT NULL THEN
        -- Calculate MAPEH grade as the average of MUSIC, ARTS, PE, and HEALTH
        SET mapeh_grade = (NEW.MUSIC + NEW.ARTS + NEW.PE + NEW.HEALTH) / 4;
    END IF;

    -- Update the MAPEH column for the current row (specific quarter)
    UPDATE subject_grades
    SET MAPEH = mapeh_grade
    WHERE id = NEW.id;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `schools`
--

CREATE TABLE `schools` (
  `id` int(11) NOT NULL,
  `region` varchar(50) NOT NULL,
  `city` varchar(100) NOT NULL,
  `district` varchar(50) NOT NULL,
  `school_name` varchar(255) NOT NULL,
  `start_school_year` year(4) NOT NULL,
  `end_school_year` year(4) NOT NULL,
  `school_id` int(11) NOT NULL,
  `principal` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schools`
--

INSERT INTO `schools` (`id`, `region`, `city`, `district`, `school_name`, `start_school_year`, `end_school_year`, `school_id`, `principal`) VALUES
(1, 'V - Bicol', 'LEGAZPI CITY', 'Albay', 'Oro Site High School', '2024', '2025', 123456789, 'Freddierick C. Apuli');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `LRN` varchar(20) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `middle_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) NOT NULL,
  `suffix` varchar(255) NOT NULL,
  `age` int(11) NOT NULL,
  `grade_level` varchar(10) NOT NULL,
  `section` varchar(50) NOT NULL,
  `sex` enum('Male','Female','Other') NOT NULL,
  `school_year` year(4) NOT NULL,
  `teacher_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `LRN`, `first_name`, `middle_name`, `last_name`, `suffix`, `age`, `grade_level`, `section`, `sex`, `school_year`, `teacher_id`) VALUES
(1, '123456789001', 'Jon Eric', 'Deblois', 'Tripulca', '', 16, 'Grade 10', 'Section 1', 'Female', '2024', 1),
(2, '123456789002', 'Jon Kris', 'Deblois', 'Tripulca', '', 16, 'Grade 10', 'Section 1', 'Female', '2024', 1),
(3, '123456789003', 'Jan Marie', 'Deblois', 'Tripulca', '', 16, 'Grade 10', 'Section 2', 'Male', '2024', 2),
(4, '123456789004', 'Jan Jen', 'Deblois', 'Tripulca', '', 16, 'Grade 10', 'Section 2', 'Male', '2024', 2),
(5, '123456789005', 'Jum Jum', 'Ayo', 'Deblois', '', 16, 'Grade 10', 'Section 1', 'Female', '2024', 1),
(6, '123456789006', 'Lance Tristan', 'Ayo', 'Deblois', '', 16, 'Grade 10', 'Section 1', 'Female', '2024', 1),
(7, '123456789007', 'Dylan', 'Ayo', 'Deblois', '', 16, 'Grade 10', 'Section 2', 'Male', '2024', 2),
(8, '123456789008', 'Reynan', 'Deblois', 'Briones', '', 16, 'Grade 10', 'Section 2', 'Male', '2024', 2),
(9, '123456789009', 'Reynan', 'Deblois', 'Briones', '', 16, 'Grade 10', 'Section 2', 'Male', '2024', 1),
(10, '123456789010', 'Deanise', 'Ysabelle', 'Camacho', '', 16, 'Grade 10', 'Section 2', 'Male', '2024', 2),
(11, '123456789011', 'Marijoy', 'Deblois', 'Borras', '', 16, 'Grade 10', 'Section 2', '', '2024', 1);

--
-- Triggers `students`
--
DELIMITER $$
CREATE TRIGGER `insert_student_data` AFTER INSERT ON `students` FOR EACH ROW BEGIN
    -- Declare variables for months and quarters
    DECLARE month DATE;
    DECLARE quarter ENUM('Q1', 'Q2', 'Q3', 'Q4');
    DECLARE school_year YEAR;

    -- Fetch the start_school_year from the schools table
    SELECT start_school_year INTO school_year
    FROM schools
    LIMIT 1;
    
    -- Insert attendance records from June 2024 to April 2025 (blank data)
    SET month = CONCAT(school_year, '-06-01');
    WHILE month <= CONCAT((school_year + 1), '-04-01') DO
        INSERT INTO attendance (student_id, monthyear)
        VALUES (NEW.id, month);
        SET month = DATE_ADD(month, INTERVAL 1 MONTH);
    END WHILE;

    -- Insert subject grades records for Q1 to Q4 (blank data)
    SET quarter = 'Q1';
    WHILE quarter <= 'Q4' DO
        INSERT INTO subject_grades (student_id, quarter)
        VALUES (NEW.id, quarter);
        SET quarter = ELT(FIELD(quarter, 'Q1', 'Q2', 'Q3', 'Q4') + 1, 'Q1', 'Q2', 'Q3', 'Q4');
    END WHILE;
    
     -- Insert mapeh grades records for Q1 to Q4 (blank data)
    SET quarter = 'Q1';
    WHILE quarter <= 'Q4' DO
        INSERT INTO mapeh_prgress (student_id, quarter)
        VALUES (NEW.id, quarter);
        SET quarter = ELT(FIELD(quarter, 'Q1', 'Q2', 'Q3', 'Q4') + 1, 'Q1', 'Q2', 'Q3', 'Q4');
    END WHILE;

    -- Insert core values records for Q1 to Q4 (blank data)
    SET quarter = 'Q1';
    WHILE quarter <= 'Q4' DO
        INSERT INTO core_values (student_id, quarter)
        VALUES (NEW.id, quarter);
        SET quarter = ELT(FIELD(quarter, 'Q1', 'Q2', 'Q3', 'Q4') + 1, 'Q1', 'Q2', 'Q3', 'Q4');
    END WHILE;
    
    -- Insert initial blank data into total_attendance table
    INSERT INTO total_attendance (student_id)
    VALUES (NEW.id);

    -- Insert initial blank data into general_average table
    INSERT INTO general_average (student_id)
    VALUES (NEW.id);
    
    -- Insert initial blank data into learning_progress table
    INSERT INTO learning_progress (student_id)
    VALUES (NEW.id);
    
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `subject_grades`
--

CREATE TABLE `subject_grades` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `quarter` enum('Q1','Q2','Q3','Q4') NOT NULL,
  `FIL` decimal(5,1) DEFAULT NULL CHECK (`FIL` between 0 and 100),
  `ENG` decimal(5,1) DEFAULT NULL CHECK (`ENG` between 0 and 100),
  `MATH` decimal(5,1) DEFAULT NULL CHECK (`MATH` between 0 and 100),
  `SCI` decimal(5,1) DEFAULT NULL CHECK (`SCI` between 0 and 100),
  `AP` decimal(5,1) DEFAULT NULL CHECK (`AP` between 0 and 100),
  `TLE` decimal(5,1) DEFAULT NULL CHECK (`TLE` between 0 and 100),
  `MAPEH` decimal(5,1) DEFAULT NULL,
  `ESP` decimal(5,1) DEFAULT NULL CHECK (`ESP` between 0 and 100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subject_grades`
--

INSERT INTO `subject_grades` (`id`, `student_id`, `quarter`, `FIL`, `ENG`, `MATH`, `SCI`, `AP`, `TLE`, `MAPEH`, `ESP`) VALUES
(1, 1, 'Q1', 90.0, 85.0, 88.0, 92.0, 92.0, 87.0, 88.5, 90.0),
(2, 1, 'Q2', 88.0, 86.0, 87.0, 90.0, 85.0, 85.0, 88.5, 88.0),
(3, 1, 'Q3', 92.0, 89.0, 91.0, 93.0, 90.0, 88.0, 90.5, 93.0),
(4, 1, 'Q4', 91.0, 88.0, 90.0, 92.0, 88.0, 87.0, 89.5, 92.0),
(5, 2, 'Q1', 89.0, 87.0, 88.0, 91.0, 79.0, 86.0, 88.5, 91.0),
(6, 2, 'Q2', 88.0, 86.0, 87.0, 90.0, 90.0, 85.0, 88.5, 88.0),
(7, 2, 'Q3', 90.0, 88.0, 89.0, 92.0, 85.0, 87.0, 89.5, 92.0),
(8, 2, 'Q4', 91.0, 88.0, 90.0, 92.0, 83.0, 87.0, 89.5, 92.0),
(9, 3, 'Q1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(10, 3, 'Q2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(11, 3, 'Q3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(12, 3, 'Q4', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(13, 4, 'Q1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(14, 4, 'Q2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(15, 4, 'Q3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(16, 4, 'Q4', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(17, 5, 'Q1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(18, 5, 'Q2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(19, 5, 'Q3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(20, 5, 'Q4', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(21, 6, 'Q1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(22, 6, 'Q2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(23, 6, 'Q3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(24, 6, 'Q4', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(25, 7, 'Q1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(26, 7, 'Q2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(27, 7, 'Q3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(28, 7, 'Q4', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(29, 8, 'Q1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(30, 8, 'Q2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(31, 8, 'Q3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(32, 8, 'Q4', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(33, 9, 'Q1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(34, 9, 'Q2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(35, 9, 'Q3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(36, 9, 'Q4', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(37, 10, 'Q1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(38, 10, 'Q2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(39, 10, 'Q3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(40, 10, 'Q4', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(41, 11, 'Q1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(42, 11, 'Q2', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(43, 11, 'Q3', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(44, 11, 'Q4', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL);

--
-- Triggers `subject_grades`
--
DELIMITER $$
CREATE TRIGGER `calculate_final_grade_per_subject` AFTER UPDATE ON `subject_grades` FOR EACH ROW BEGIN
    DECLARE avg_FIL DECIMAL(5,2) DEFAULT NULL;
    DECLARE avg_ENG DECIMAL(5,2) DEFAULT NULL;
    DECLARE avg_MATH DECIMAL(5,2) DEFAULT NULL;
    DECLARE avg_SCI DECIMAL(5,2) DEFAULT NULL;
    DECLARE avg_AP DECIMAL(5,2) DEFAULT NULL;
    DECLARE avg_TLE DECIMAL(5,2) DEFAULT NULL;
    DECLARE avg_MAPEH DECIMAL(5,2) DEFAULT NULL;
    DECLARE avg_ESP DECIMAL(5,2) DEFAULT NULL;

    -- Check if all four quarters are present for each subject
    IF (SELECT COUNT(*) FROM subject_grades WHERE student_id = NEW.student_id) = 4 THEN
        -- Calculate averages for each subject only if no NULL grades exist
        SELECT 
            CASE WHEN SUM(CASE WHEN FIL IS NULL THEN 1 ELSE 0 END) = 0 THEN AVG(FIL) ELSE NULL END,
            CASE WHEN SUM(CASE WHEN ENG IS NULL THEN 1 ELSE 0 END) = 0 THEN AVG(ENG) ELSE NULL END,
            CASE WHEN SUM(CASE WHEN MATH IS NULL THEN 1 ELSE 0 END) = 0 THEN AVG(MATH) ELSE NULL END,
            CASE WHEN SUM(CASE WHEN SCI IS NULL THEN 1 ELSE 0 END) = 0 THEN AVG(SCI) ELSE NULL END,
            CASE WHEN SUM(CASE WHEN AP IS NULL THEN 1 ELSE 0 END) = 0 THEN AVG(AP) ELSE NULL END,
            CASE WHEN SUM(CASE WHEN TLE IS NULL THEN 1 ELSE 0 END) = 0 THEN AVG(TLE) ELSE NULL END,
            CASE WHEN SUM(CASE WHEN MAPEH IS NULL THEN 1 ELSE 0 END) = 0 THEN AVG(MAPEH) ELSE NULL END,
            CASE WHEN SUM(CASE WHEN ESP IS NULL THEN 1 ELSE 0 END) = 0 THEN AVG(ESP) ELSE NULL END
        INTO avg_FIL, avg_ENG, avg_MATH, avg_SCI, avg_AP, avg_TLE, avg_MAPEH, avg_ESP
        FROM subject_grades
        WHERE student_id = NEW.student_id;

        -- Insert or update learning_progress with calculated averages
        INSERT INTO learning_progress (
            student_id, 
            FIL, ENG, MATH, SCI, AP, TLE, MAPEH, ESP,
            FIL_remarks, ENG_remarks, MATH_remarks, SCI_remarks, AP_remarks, TLE_remarks,
            MAPEH_remarks, ESP_remarks
        )
        VALUES (
            NEW.student_id, 
            avg_FIL, avg_ENG, avg_MATH, avg_SCI, avg_AP, avg_TLE, avg_MAPEH, avg_ESP,
            CASE WHEN avg_FIL IS NOT NULL AND avg_FIL >= 75 THEN 'Passed' WHEN avg_FIL IS NOT NULL THEN 'Failed' ELSE NULL END,
            CASE WHEN avg_ENG IS NOT NULL AND avg_ENG >= 75 THEN 'Passed' WHEN avg_ENG IS NOT NULL THEN 'Failed' ELSE NULL END,
            CASE WHEN avg_MATH IS NOT NULL AND avg_MATH >= 75 THEN 'Passed' WHEN avg_MATH IS NOT NULL THEN 'Failed' ELSE NULL END,
            CASE WHEN avg_SCI IS NOT NULL AND avg_SCI >= 75 THEN 'Passed' WHEN avg_SCI IS NOT NULL THEN 'Failed' ELSE NULL END,
            CASE WHEN avg_AP IS NOT NULL AND avg_AP >= 75 THEN 'Passed' WHEN avg_AP IS NOT NULL THEN 'Failed' ELSE NULL END,
            CASE WHEN avg_TLE IS NOT NULL AND avg_TLE >= 75 THEN 'Passed' WHEN avg_TLE IS NOT NULL THEN 'Failed' ELSE NULL END,
            CASE WHEN avg_MAPEH IS NOT NULL AND avg_MAPEH >= 75 THEN 'Passed' WHEN avg_MAPEH IS NOT NULL THEN 'Failed' ELSE NULL END,
            CASE WHEN avg_ESP IS NOT NULL AND avg_ESP >= 75 THEN 'Passed' WHEN avg_ESP IS NOT NULL THEN 'Failed' ELSE NULL END
        )
        ON DUPLICATE KEY UPDATE
            FIL = CASE WHEN avg_FIL IS NOT NULL THEN avg_FIL ELSE FIL END,
            ENG = CASE WHEN avg_ENG IS NOT NULL THEN avg_ENG ELSE ENG END,
            MATH = CASE WHEN avg_MATH IS NOT NULL THEN avg_MATH ELSE MATH END,
            SCI = CASE WHEN avg_SCI IS NOT NULL THEN avg_SCI ELSE SCI END,
            AP = CASE WHEN avg_AP IS NOT NULL THEN avg_AP ELSE AP END,
            TLE = CASE WHEN avg_TLE IS NOT NULL THEN avg_TLE ELSE TLE END,
            MAPEH = CASE WHEN avg_MAPEH IS NOT NULL THEN avg_MAPEH ELSE MAPEH END,
            ESP = CASE WHEN avg_ESP IS NOT NULL THEN avg_ESP ELSE ESP END,
            FIL_remarks = CASE 
                WHEN avg_FIL IS NOT NULL AND avg_FIL >= 75 THEN 'Passed' 
                WHEN avg_FIL IS NOT NULL THEN 'Failed' 
                ELSE FIL_remarks 
            END,
            ENG_remarks = CASE 
                WHEN avg_ENG IS NOT NULL AND avg_ENG >= 75 THEN 'Passed' 
                WHEN avg_ENG IS NOT NULL THEN 'Failed' 
                ELSE ENG_remarks 
            END,
            MATH_remarks = CASE 
                WHEN avg_MATH IS NOT NULL AND avg_MATH >= 75 THEN 'Passed' 
                WHEN avg_MATH IS NOT NULL THEN 'Failed' 
                ELSE MATH_remarks 
            END,
            SCI_remarks = CASE 
                WHEN avg_SCI IS NOT NULL AND avg_SCI >= 75 THEN 'Passed' 
                WHEN avg_SCI IS NOT NULL THEN 'Failed' 
                ELSE SCI_remarks 
            END,
            AP_remarks = CASE 
                WHEN avg_AP IS NOT NULL AND avg_AP >= 75 THEN 'Passed' 
                WHEN avg_AP IS NOT NULL THEN 'Failed' 
                ELSE AP_remarks 
            END,
            TLE_remarks = CASE 
                WHEN avg_TLE IS NOT NULL AND avg_TLE >= 75 THEN 'Passed' 
                WHEN avg_TLE IS NOT NULL THEN 'Failed' 
                ELSE TLE_remarks 
            END,
            MAPEH_remarks = CASE 
                WHEN avg_MAPEH IS NOT NULL AND avg_MAPEH >= 75 THEN 'Passed' 
                WHEN avg_MAPEH IS NOT NULL THEN 'Failed' 
                ELSE MAPEH_remarks 
            END,
            ESP_remarks = CASE 
                WHEN avg_ESP IS NOT NULL AND avg_ESP >= 75 THEN 'Passed' 
                WHEN avg_ESP IS NOT NULL THEN 'Failed' 
                ELSE ESP_remarks 
            END;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `middle_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) NOT NULL,
  `suffix` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `grade_level` varchar(10) NOT NULL,
  `advisory_class` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `first_name`, `middle_name`, `last_name`, `suffix`, `username`, `password`, `grade_level`, `advisory_class`) VALUES
(1, 'Marijoy', 'Deblois', 'Boras', '', 'Teacher_Name1', '$2a$12$zLlNXMeBuGJS3vIKFmL.F.CtaygSACTKGNC6zlNO11ZF89p6klape', '10', 'Section 1'),
(2, 'Maricel', '', 'Bermas', '', 'Teacher_Name2', '$2a$12$ooMWjG66JCWtbd99rzxey.mXTCS3pK2k2ZSByj9llJ/JT2KiLjP1W', '10', 'Section 2');

-- --------------------------------------------------------

--
-- Table structure for table `total_attendance`
--

CREATE TABLE `total_attendance` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `total_school_days` int(11) DEFAULT NULL,
  `total_days_present` int(11) DEFAULT NULL,
  `total_days_absent` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `total_attendance`
--

INSERT INTO `total_attendance` (`id`, `student_id`, `total_school_days`, `total_days_present`, `total_days_absent`) VALUES
(1, 1, 220, 208, 12),
(2, 2, 220, 210, 10),
(3, 3, NULL, NULL, NULL),
(4, 4, NULL, NULL, NULL),
(5, 5, NULL, NULL, NULL),
(6, 6, NULL, NULL, NULL),
(7, 7, NULL, NULL, NULL),
(8, 8, NULL, NULL, NULL),
(9, 9, NULL, NULL, NULL),
(10, 10, NULL, NULL, NULL),
(11, 11, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `core_values`
--
ALTER TABLE `core_values`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `general_average`
--
ALTER TABLE `general_average`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- Indexes for table `learning_progress`
--
ALTER TABLE `learning_progress`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- Indexes for table `mapeh_prgress`
--
ALTER TABLE `mapeh_prgress`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `schools`
--
ALTER TABLE `schools`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `LRN` (`LRN`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `subject_grades`
--
ALTER TABLE `subject_grades`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `total_attendance`
--
ALTER TABLE `total_attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `student_id` (`student_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=122;

--
-- AUTO_INCREMENT for table `core_values`
--
ALTER TABLE `core_values`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `general_average`
--
ALTER TABLE `general_average`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `learning_progress`
--
ALTER TABLE `learning_progress`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `mapeh_prgress`
--
ALTER TABLE `mapeh_prgress`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `schools`
--
ALTER TABLE `schools`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `subject_grades`
--
ALTER TABLE `subject_grades`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `total_attendance`
--
ALTER TABLE `total_attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`);

--
-- Constraints for table `core_values`
--
ALTER TABLE `core_values`
  ADD CONSTRAINT `core_values_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`);

--
-- Constraints for table `general_average`
--
ALTER TABLE `general_average`
  ADD CONSTRAINT `general_average_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`);

--
-- Constraints for table `learning_progress`
--
ALTER TABLE `learning_progress`
  ADD CONSTRAINT `learning_progress_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`);

--
-- Constraints for table `mapeh_prgress`
--
ALTER TABLE `mapeh_prgress`
  ADD CONSTRAINT `mapeh_prgress_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`);

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`);

--
-- Constraints for table `subject_grades`
--
ALTER TABLE `subject_grades`
  ADD CONSTRAINT `subject_grades_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`);

--
-- Constraints for table `total_attendance`
--
ALTER TABLE `total_attendance`
  ADD CONSTRAINT `total_attendance_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
