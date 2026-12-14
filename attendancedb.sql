-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2026 at 02:59 PM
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
-- Database: `attendancedb`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance_log`
--

CREATE TABLE `attendance_log` (
  `log_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `schedule_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `time_in` time DEFAULT NULL,
  `status` enum('Present','Late','Absent','Excused') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance_log`
--

INSERT INTO `attendance_log` (`log_id`, `student_id`, `schedule_id`, `date`, `time_in`, `status`) VALUES
(1, 22, 7, '2026-12-14', '19:40:13', 'Late'),
(2, 29, 7, '2026-12-14', '19:40:13', 'Present'),
(3, 24, 7, '2026-12-14', '19:40:13', 'Present'),
(4, 31, 7, '2026-12-14', '19:40:13', 'Present'),
(5, 30, 7, '2026-12-14', '19:40:13', 'Present'),
(6, 27, 7, '2026-12-14', '19:40:13', 'Present'),
(7, 28, 7, '2026-12-14', '19:40:13', 'Present'),
(8, 23, 7, '2026-12-14', '19:40:13', 'Present'),
(9, 25, 7, '2026-12-14', '19:40:13', 'Present'),
(10, 26, 7, '2026-12-14', '19:40:13', 'Present'),
(11, 2, 4, '2026-12-14', '19:43:31', 'Late'),
(12, 3, 4, '2026-12-14', '19:41:04', 'Present'),
(13, 8, 4, '2026-12-14', '19:41:04', 'Present'),
(14, 15, 4, '2026-12-14', '19:41:04', 'Present'),
(15, 6, 4, '2026-12-14', '19:41:04', 'Present'),
(16, 10, 4, '2026-12-14', '19:41:04', 'Present'),
(17, 9, 4, '2026-12-14', '19:41:04', 'Present'),
(18, 1, 4, '2026-12-14', '19:41:04', 'Present'),
(19, 5, 4, '2026-12-14', '19:41:04', 'Present'),
(20, 7, 4, '2026-12-14', '19:41:04', 'Present'),
(21, 4, 4, '2026-12-14', '19:41:04', 'Present'),
(132, 2, 1, '2026-12-14', '19:47:56', 'Present'),
(133, 3, 1, '2026-12-14', '19:47:56', 'Present'),
(134, 8, 1, '2026-12-14', '19:47:56', 'Present'),
(135, 15, 1, '2026-12-14', '19:47:56', 'Present'),
(136, 6, 1, '2026-12-14', '19:47:56', 'Present'),
(137, 10, 1, '2026-12-14', '19:47:56', 'Present'),
(138, 9, 1, '2026-12-14', '19:47:56', 'Present'),
(139, 1, 1, '2026-12-14', '19:47:56', 'Present'),
(140, 5, 1, '2026-12-14', '19:47:56', 'Present'),
(141, 7, 1, '2026-12-14', '19:47:56', 'Present'),
(142, 4, 1, '2026-12-14', '19:47:56', 'Present');

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `schedule_id` int(11) NOT NULL,
  `section_id` int(11) NOT NULL,
  `staff_id` int(11) NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `day_of_week` enum('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday') NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`schedule_id`, `section_id`, `staff_id`, `subject_name`, `day_of_week`, `start_time`, `end_time`) VALUES
(1, 11, 5, 'Discrete II', 'Monday', '07:00:00', '09:00:00'),
(2, 11, 7, 'Digital Logic Design', 'Monday', '09:00:00', '12:00:00'),
(3, 11, 6, 'Analytical Geometry', 'Monday', '14:00:00', '16:00:00'),
(4, 11, 8, 'Object Oriented Programming', 'Monday', '16:00:00', '19:00:00'),
(5, 1, 8, 'Computer Programming I', 'Tuesday', '07:00:00', '10:00:00'),
(6, 1, 3, 'Ethics', 'Tuesday', '13:00:00', '15:00:00'),
(7, 4, 2, 'Purposive Communication', 'Monday', '09:00:00', '11:00:00'),
(8, 4, 3, 'Komunikasyon at Pananaliksik sa Wika at Kulturang Pilipino', 'Monday', '15:00:00', '17:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

CREATE TABLE `sections` (
  `section_id` int(11) NOT NULL,
  `year_section` varchar(20) NOT NULL,
  `course_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`section_id`, `year_section`, `course_name`) VALUES
(1, '101A', 'BSCS'),
(2, '101B', 'BSCS'),
(3, '101C', 'BSCS'),
(4, '101A', 'BSIT'),
(5, '101B', 'BSIT'),
(6, '101C', 'BSIT'),
(7, '101D', 'BSIT'),
(8, '201A', 'BSCS'),
(9, '201B', 'BSCS'),
(10, '201C', 'BSCS'),
(11, '201D', 'BSCS'),
(12, '201A', 'BSIT'),
(13, '201B', 'BSIT'),
(14, '301A', 'BSCS'),
(15, '301B', 'BSCS');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `staff_id` int(11) NOT NULL,
  `fullName` varchar(100) NOT NULL,
  `password` varchar(250) NOT NULL,
  `position` enum('Admin','Teacher','Staff') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`staff_id`, `fullName`, `password`, `position`, `created_at`) VALUES
(1, 'Administrator', '123adminpass', 'Admin', '2026-12-11 18:39:44'),
(2, 'Jasmine Smith', 'smithiespop124', 'Teacher', '2026-12-12 11:21:42'),
(3, 'Mimi Sanchez', 'mimiyuuuuh', 'Teacher', '2026-12-13 10:25:05'),
(4, 'Richard Hernandez', 'pogiako', 'Teacher', '2026-12-13 10:26:04'),
(5, 'James Pasco', 'dreaaa', 'Teacher', '2026-12-13 11:50:57'),
(6, 'Laurence Dela Cruz', 'laurie34', 'Teacher', '2026-12-13 11:52:13'),
(7, 'Mariah Deborah', 'naparabang5akit', 'Teacher', '2026-12-13 11:53:46'),
(8, 'Tony Opolentisima', 'ironman3000', 'Teacher', '2026-12-13 11:55:00');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` int(11) NOT NULL,
  `fullName` varchar(100) NOT NULL,
  `age` int(11) NOT NULL,
  `year_section` varchar(20) NOT NULL,
  `section_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `fullName`, `age`, `year_section`, `section_id`) VALUES
(1, 'Myoel Zane Rodeo', 0, '', 11),
(2, 'Antonio Dela Cruz', 0, '', 11),
(3, 'Carl Semilla', 0, '', 11),
(4, 'Vanessa Quieta', 0, '', 11),
(5, 'Omar Bernales', 0, '', 11),
(6, 'James Lorenz Doldol', 0, '', 11),
(7, 'Rayven Francisco', 0, '', 11),
(8, 'Grant Justine Gervacio', 0, '', 11),
(9, 'Kia Felizardo', 0, '', 11),
(10, 'John Jerick Guyod', 0, '', 11),
(11, 'Mateo Cruz', 0, '', 1),
(12, 'Clara Reyes', 0, '', 1),
(13, 'Adrian Santos', 0, '', 1),
(14, 'Camille Mendoza', 0, '', 1),
(15, 'Ian Paul Tiondo', 0, '', 11),
(16, 'Rafael Villanueva', 0, '', 1),
(17, 'Zharman Pecaoco', 0, '', 1),
(18, 'Hannah Bautista', 0, '', 1),
(19, 'Marco Aquino', 0, '', 1),
(20, 'Sofia Navarro', 0, '', 1),
(21, 'Daniel Soriano', 0, '', 1),
(22, 'Beatrice Ramos', 0, '', 4),
(23, 'Lucas Castillo', 0, '', 4),
(24, 'Chloe Rivera', 0, '', 4),
(25, 'Owen Bennet', 0, '', 4),
(26, 'Victor Morales', 0, '', 4),
(27, 'Leo Alvarez', 0, '', 4),
(28, 'Lorenzo Pascual', 0, '', 4),
(29, 'Bianca Tolentino', 0, '', 4),
(30, 'Gabriel Ocampo', 0, '', 4),
(31, 'Denise Salazar', 0, '', 4);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance_log`
--
ALTER TABLE `attendance_log`
  ADD PRIMARY KEY (`log_id`),
  ADD UNIQUE KEY `daily_subject` (`student_id`,`schedule_id`,`date`),
  ADD KEY `schedule_id` (`schedule_id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`schedule_id`),
  ADD KEY `section_id` (`section_id`),
  ADD KEY `staff_id` (`staff_id`);

--
-- Indexes for table `sections`
--
ALTER TABLE `sections`
  ADD PRIMARY KEY (`section_id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`staff_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD KEY `section_id` (`section_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance_log`
--
ALTER TABLE `attendance_log`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=143;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `schedule_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `section_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `staff_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance_log`
--
ALTER TABLE `attendance_log`
  ADD CONSTRAINT `attendance_log_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_log_ibfk_2` FOREIGN KEY (`schedule_id`) REFERENCES `schedules` (`schedule_id`) ON DELETE CASCADE;

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_ibfk_1` FOREIGN KEY (`section_id`) REFERENCES `sections` (`section_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedules_ibfk_2` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`staff_id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`section_id`) REFERENCES `sections` (`section_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
