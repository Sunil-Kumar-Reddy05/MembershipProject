-- phpMyAdmin SQL Dump
-- Database: `membership_engine`

-- Create the database if it doesn't exist
CREATE DATABASE IF NOT EXISTS `membership_engine`;
USE `membership_engine`;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `subscription` enum('Basic','Premium','Pro') NOT NULL DEFAULT 'Basic',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `content`
--

CREATE TABLE `content` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `required_tier` enum('Basic','Premium','Pro') NOT NULL DEFAULT 'Basic',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Dumping data for table `content`
--

INSERT INTO `content` (`id`, `title`, `description`, `required_tier`) VALUES
(1, 'Welcome to the Platform (Basic)', 'This is introductory content accessible to everyone, including Basic members.', 'Basic'),
(2, 'HTML & CSS Basics (Basic)', 'A beginner guide to styling and structure for the web.', 'Basic'),
(3, 'Advanced PHP Techniques (Premium)', 'Learn how to handle sessions, security, and advanced concepts in PHP. Available to Premium and Pro members.', 'Premium'),
(4, 'Database Optimization (Premium)', 'Techniques to speed up your MySQL databases.', 'Premium'),
(5, 'Full-Stack Architecture Patterns (Pro)', 'Expert-level content discussing how to build scalable full-stack applications. Exclusive to Pro members.', 'Pro'),
(6, '1-on-1 Mentorship Session Booking (Pro)', 'Book your private mentoring session with industry experts.', 'Pro');

-- --------------------------------------------------------

--
-- Dumping data for table `users`
-- Note: All passwords are 'password123' hashed using BCRYPT
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `subscription`) VALUES
(1, 'Admin User', 'admin@example.com', '$2y$10$tZ2R.cK3dGgK9k7oY8H1P.H314u3u4g.j9n2h1j3mK94n2q1p3u4m', 'Pro'),
(2, 'Basic User', 'basic@example.com', '$2y$10$tZ2R.cK3dGgK9k7oY8H1P.H314u3u4g.j9n2h1j3mK94n2q1p3u4m', 'Basic'),
(3, 'Premium User', 'premium@example.com', '$2y$10$tZ2R.cK3dGgK9k7oY8H1P.H314u3u4g.j9n2h1j3mK94n2q1p3u4m', 'Premium');
