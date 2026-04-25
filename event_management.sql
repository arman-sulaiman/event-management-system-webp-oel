-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Apr 25, 2026 at 05:18 PM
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
-- Database: `event_managment`
--

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `organizer_id` int(11) DEFAULT NULL,
  `title` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `event_type` varchar(50) DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `event_time` time DEFAULT NULL,
  `location` varchar(150) DEFAULT NULL,
  `capacity` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `organizer_id`, `title`, `description`, `event_type`, `event_date`, `event_time`, `location`, `capacity`, `created_at`) VALUES
(1, 1, 'Web Development Workshop', 'A practical workshop on HTML, CSS, PHP, and MySQL for beginner students.', 'Workshop', '2026-05-05', '10:00:00', 'ULAB Computer Lab 1', 40, '2026-04-25 13:42:28'),
(2, 1, 'Career Seminar 2026', 'A career guideline seminar for CSE students with industry experts.', 'Seminar', '2026-05-10', '11:30:00', 'ULAB Auditorium', 100, '2026-04-25 13:42:28'),
(3, 2, 'Database Design Meeting', 'A meeting about database design, ER diagram, and project planning.', 'Meeting', '2026-05-12', '14:00:00', 'Room 501', 25, '2026-04-25 13:42:28'),
(4, 2, 'Cyber Security Awareness Seminar', 'A seminar about password safety, data privacy, and secure web browsing.', 'Seminar', '2026-05-18', '12:00:00', 'ULAB Seminar Hall', 80, '2026-04-25 13:42:28'),
(5, 3, 'PHP Project Development Workshop', 'Hands-on workshop on building a dynamic event management system using PHP and MySQL.', 'Workshop', '2026-05-22', '09:30:00', 'CSE Lab 2', 35, '2026-04-25 13:42:28'),
(6, 10, 'IEEE Seminar\' 2026', 'IEEE Conferences, Events & Experiences produce and amplify events and conferences as part of its overall mission and in support of the IEEE Conferences Committee, which oversees IEEE conferences.', 'Seminar', '2026-05-01', '10:50:00', 'Forum Hall, University of Liberal Arts Bangladesh', 55, '2026-04-25 14:41:25');

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `id` int(11) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `participant_id` int(11) DEFAULT NULL,
  `status` enum('registered','cancelled') DEFAULT 'registered',
  `registered_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registrations`
--

INSERT INTO `registrations` (`id`, `event_id`, `participant_id`, `status`, `registered_at`) VALUES
(1, 2, 5, 'cancelled', '2026-04-25 13:47:58'),
(2, 6, 6, 'registered', '2026-04-25 14:44:33'),
(3, 6, 7, 'registered', '2026-04-25 14:45:11'),
(4, 6, 9, 'registered', '2026-04-25 14:45:33'),
(5, 6, 5, 'registered', '2026-04-25 14:46:12'),
(6, 4, 5, 'registered', '2026-04-25 14:53:14');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('organizer','participant') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Ali Arman Sulaim', 'arman@email.com', '$2y$12$LwQM41hj.C1nxaUiukAE7.b2OSznU.pXhwU497/jkUAtJiQxt454u', 'organizer', '2026-04-25 13:32:04'),
(2, 'Arman Sulaiman', 'arman.organizer@gmail.com', '$2y$12$LwQM41hj.C1nxaUiukAE7.b2OSznU.pXhwU497/jkUAtJiQxt454u', 'organizer', '2026-04-25 13:42:28'),
(3, 'Nafis Rahman', 'nafis.organizer@gmail.com', '$2y$12$LwQM41hj.C1nxaUiukAE7.b2OSznU.pXhwU497/jkUAtJiQxt454u', 'organizer', '2026-04-25 13:42:28'),
(4, 'Sadia Akter', 'sadia.organizer@gmail.com', '$2y$12$LwQM41hj.C1nxaUiukAE7.b2OSznU.pXhwU497/jkUAtJiQxt454u', 'organizer', '2026-04-25 13:42:28'),
(5, 'Tamim Hasan', 'tamim@gmail.com', '$2y$12$LwQM41hj.C1nxaUiukAE7.b2OSznU.pXhwU497/jkUAtJiQxt454u', 'participant', '2026-04-25 13:42:28'),
(6, 'Mehedi Islam', 'mehedi@gmail.com', '$2y$12$LwQM41hj.C1nxaUiukAE7.b2OSznU.pXhwU497/jkUAtJiQxt454u', 'participant', '2026-04-25 13:42:28'),
(7, 'Nusrat Jahan', 'nusrat@gmail.com', '$2y$12$LwQM41hj.C1nxaUiukAE7.b2OSznU.pXhwU497/jkUAtJiQxt454u', 'participant', '2026-04-25 13:42:28'),
(8, 'Rakib Ahmed', 'rakib@gmail.com', '$2y$12$LwQM41hj.C1nxaUiukAE7.b2OSznU.pXhwU497/jkUAtJiQxt454u', 'participant', '2026-04-25 13:42:28'),
(9, 'Farhana Rahman', 'farhana@gmail.com', '$2y$12$LwQM41hj.C1nxaUiukAE7.b2OSznU.pXhwU497/jkUAtJiQxt454u', 'participant', '2026-04-25 13:42:28'),
(10, 'Ibrahim Khan', 'ibrahim@email.com', '$2y$10$aZdp6Br1HrAj/WS8YAOQCOXQWZiJztuK3vmG8SUesdGQANkduKjQq', 'organizer', '2026-04-25 14:36:36');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `organizer_id` (`organizer_id`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `event_id` (`event_id`,`participant_id`),
  ADD KEY `participant_id` (`participant_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_ibfk_1` FOREIGN KEY (`organizer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `registrations`
--
ALTER TABLE `registrations`
  ADD CONSTRAINT `registrations_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `registrations_ibfk_2` FOREIGN KEY (`participant_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
