-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2026 at 05:52 AM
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
(8, 4, 3, 'Komunikasyon at Pananaliksik sa Wika at Kulturang Pilipino', 'Monday', '15:00:00', '17:00:00'),
(9, 2, 3, 'Komunikasyon at Pananaliksik sa Wika at Kulturang Pilipino', 'Wednesday', '09:00:00', '11:00:00'),
(10, 2, 5, 'Discrete I', 'Wednesday', '13:00:00', '15:00:00'),
(11, 2, 5, 'Discrete I', 'Wednesday', '13:00:00', '15:00:00'),
(12, 5, 9, 'FITT 1', 'Thursday', '13:00:00', '15:00:00'),
(13, 5, 2, 'Purposive Communication', 'Thursday', '15:00:00', '17:00:00'),
(14, 6, 4, 'CWTS', 'Friday', '09:00:00', '12:00:00'),
(15, 7, 4, 'ROTC', 'Saturday', '13:00:00', '17:00:00');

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
(15, '401A', 'BSCS');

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
(8, 'Tony Opolentisima', 'ironman3000', 'Teacher', '2026-12-13 11:55:00'),
(9, 'Manny Osmena', '$2y$10$8q7C0Ykz//LgOur4JpSPIuX639whaJeklCTWdz1/8eX8WET0rnph.', 'Teacher', '2026-12-15 14:24:12');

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
(31, 'Denise Salazar', 0, '', 4),
(32, 'Camille Santos', 0, '', 2),
(33, 'Bea Reyes', 0, '', 2),
(34, 'Clarissa Cruz', 0, '', 2),
(35, 'Danica Ocampo', 0, '', 2),
(36, 'Bianca Garcia', 0, '', 2),
(37, 'Bianca Villanueva', 0, '', 2),
(38, 'Bianca Santos', 0, '', 2),
(39, 'Katrina Mendoza', 0, '', 2),
(40, 'Marco Ramos', 0, '', 2),
(41, 'Paolo Castro', 0, '', 5),
(42, 'Miguel Rivera', 0, '', 2),
(43, 'Rafael Tomas', 0, '', 5),
(44, 'Carlo Andrada', 0, '', 5),
(45, 'Gabriel Reyes', 0, '', 5),
(46, 'Adrian Cruz', 0, '', 5),
(47, 'Isabel Castillo', 0, '', 5),
(48, 'Alon Dizon', 0, '', 5),
(49, 'Carmelo Aquino', 0, '', 5),
(50, 'Derrick Salazar', 0, '', 5),
(51, 'Lebron Villanueva', 0, '', 5),
(52, 'Mikaela Tolentino', 0, '', 3),
(53, 'Denise Evangelista', 0, '', 3),
(54, 'Samantha Ilagan', 0, '', 3),
(55, 'Celine Cabrera', 0, '', 3),
(56, 'Rina Galvez', 0, '', 3),
(57, 'Nathaniel Miranda', 0, '', 3),
(58, 'Enzo Pangilinan', 0, '', 3),
(59, 'Dominic Javier', 0, '', 3),
(60, 'Cedric Samson', 0, '', 3),
(61, 'Christian Arellano', 0, '', 3),
(62, 'Jomar Esguerra', 0, '', 6),
(63, 'Arvin Sarmiento', 0, '', 6),
(64, 'Renz David', 0, '', 6),
(65, 'Nico Corpuz', 0, '', 6),
(66, 'Francis Lim', 0, '', 6),
(67, 'Nadine Alcaraz', 0, '', 6),
(68, 'Aira Marasigan', 0, '', 6),
(69, 'Eunice Valenzuela', 0, '', 6),
(70, 'Joycelyn Perez', 0, '', 6),
(71, 'Lucia Zamora', 0, '', 7),
(72, 'Mateo Luna', 0, '', 7),
(73, 'Esteban Burgos', 0, '', 7),
(74, 'Joaquin Jacobe', 0, '', 7),
(75, 'Kyline Guevarra', 0, '', 7),
(76, 'Alyssa Vergara', 0, '', 7),
(77, 'Shaira Serrano', 0, '', 7),
(78, 'Lovely Ignacio', 0, '', 7),
(79, 'Aldrin Solis', 0, '', 7),
(80, 'Joshua Manansala', 0, '', 7),
(81, 'Jimi Rodriguez', 0, '', 8),
(82, 'Rosario Laurel', 0, '', 8),
(83, 'Milagros Recto', 0, '', 8),
(84, 'Pilar Osmeña', 0, '', 8),
(85, 'Emilio Quirino', 0, '', 8),
(86, 'Vicente Roxas', 0, '', 8),
(87, 'Roi Abordo', 0, '', 8),
(88, 'Jastine Cabatingan', 0, '', 8),
(89, 'Angela Bayan', 0, '', 8),
(90, 'Paul Conception', 0, '', 8),
(91, 'Kaye Hernandez', 0, '', 12),
(92, 'Abigail Medina', 0, '', 12),
(93, 'Sheena Aguilar', 0, '', 12),
(94, 'Rica Morales', 0, '', 12),
(95, 'Jessa Gutierrez', 0, '', 12),
(96, 'Patrick Villanueva', 0, '', 12),
(97, 'Jerald Carreon', 0, '', 12),
(98, 'Ronnel Mercado', 0, '', 12),
(99, 'Dennis Fajardo', 0, '', 12),
(100, 'Macky Peligrino', 0, '', 12),
(101, 'Irish Jose', 0, '', 9),
(102, 'Lianne Suarez', 0, '', 9),
(103, 'Charmaine Robles', 0, '', 9),
(104, 'Mylene Lozano', 0, '', 9),
(105, 'Hazel Valencia', 0, '', 9),
(106, 'Alvin Manlapaz', 0, '', 9),
(107, 'Christian Salgado', 0, '', 9),
(108, 'Marvin Enriquez', 0, '', 9),
(109, 'Troy Galang', 0, '', 9),
(110, 'Kean Montemayor', 0, '', 9),
(112, 'Amparo Ayala', 0, '', 13),
(113, 'Arturo Legarda', 0, '', 13),
(114, 'Concepcion Elizalde', 0, '', 13),
(115, 'Ignacio Calderon', 0, '', 13),
(116, 'Yna Borromeo', 0, '', 13),
(117, 'Krisha Alonzo', 0, '', 13),
(118, 'Daryl Montelibano', 0, '', 13),
(119, 'Kurt Alcantara', 0, '', 13),
(120, 'Brix Romualdez', 0, '', 13),
(121, 'Mark Talamo', 0, '', 13),
(122, 'Liezel Ropero', 0, '', 10),
(123, 'Josh Rivera', 0, '', 10),
(124, 'Jocelle Pascual', 0, '', 10),
(125, 'Denise Zamoras', 0, '', 10),
(126, 'Arion Ryle De Ocampo', 0, '', 10),
(127, 'Lance Pitagan', 0, '', 10),
(128, 'Mikko Saquilayan', 0, '', 10),
(129, 'Joshua Suela', 0, '', 10),
(130, 'Richem Tulao', 0, '', 10),
(131, 'Samuel Songalia', 0, '', 10),
(132, 'Renz Sta. Maria', 0, '', 10),
(133, 'Vaughn Elrick Magsino', 0, '', 14),
(134, 'Christian Gregorio', 0, '', 14),
(135, 'Dian Loterte', 0, '', 14),
(136, 'Keith Legaspi', 0, '', 14),
(137, 'Ferlizalyn Ledesma', 0, '', 14),
(138, 'Paulo Laparan', 0, '', 14),
(139, 'James Paul Dela Pena', 0, '', 14),
(140, 'Marron James Cruz', 0, '', 14),
(141, 'Mark Benedict Estocapio', 0, '', 14),
(142, 'Irish Jade Lopez', 0, '', 14),
(143, 'Chriztian Alvarez', 0, '', 15),
(144, 'Fhaye Delantar', 0, '', 15),
(145, 'Tothapi Aguilar', 0, '', 15),
(146, 'Shean Lorde', 0, '', 15),
(147, 'Lany Milano', 0, '', 15),
(148, 'Alex Crichton', 0, '', 15),
(149, 'Zayn Joe', 0, '', 15),
(150, 'John David Dela Rama', 0, '', 15),
(151, 'Avril Lavigne', 0, '', 15),
(152, 'Charice Jones De Guzman', 0, '', 15);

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
  MODIFY `schedule_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `sections`
--
ALTER TABLE `sections`
  MODIFY `section_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `staff_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=153;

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
