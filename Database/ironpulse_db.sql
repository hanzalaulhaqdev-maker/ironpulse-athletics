-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2026 at 10:13 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ironpulse_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance_logs`
--

CREATE TABLE `attendance_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `member_code` varchar(20) DEFAULT NULL,
  `check_in_time` datetime DEFAULT NULL,
  `check_out_time` datetime DEFAULT NULL,
  `check_in_method` enum('QR_Scan','Front_Desk') DEFAULT 'QR_Scan',
  `verification_status` enum('VERIFIED_OK','PASSBACK_ALERT','OVERSTAY_FLAGGED','DENIED_EXPIRED') DEFAULT 'VERIFIED_OK',
  `verification_note` text DEFAULT NULL,
  `status` enum('inside','completed','denied') DEFAULT 'inside'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `attendance_logs`
--

INSERT INTO `attendance_logs` (`id`, `user_id`, `member_code`, `check_in_time`, `check_out_time`, `check_in_method`, `verification_status`, `verification_note`, `status`) VALUES
(1, 2, 'IP-84920', '2026-11-30 20:31:12', '2026-11-30 21:34:08', 'QR_Scan', 'VERIFIED_OK', 'Valid entry', 'completed'),
(2, 3, 'IP-84921', '2026-11-30 20:31:12', NULL, 'QR_Scan', 'VERIFIED_OK', 'Valid entry', 'inside'),
(3, 6, 'IP-84924', '2026-11-30 15:31:12', NULL, 'QR_Scan', 'OVERSTAY_FLAGGED', 'Inside for > 4 hours', 'inside'),
(4, 4, 'IP-84922', '2026-11-20 20:31:12', '2026-11-21 20:31:12', 'Front_Desk', 'DENIED_EXPIRED', 'Subscription expired', 'denied'),
(5, 7, 'IP-84925', '2026-11-30 20:31:12', NULL, 'QR_Scan', 'PASSBACK_ALERT', 'Duplicate scan within 10 mins', 'denied');

-- --------------------------------------------------------

--
-- Table structure for table `classes_schedule`
--

CREATE TABLE `classes_schedule` (
  `id` int(11) NOT NULL,
  `class_name` varchar(100) NOT NULL,
  `trainer_id` int(11) DEFAULT NULL,
  `day_of_week` varchar(20) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `max_capacity` int(11) DEFAULT NULL,
  `enrolled_count` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes_schedule`
--

INSERT INTO `classes_schedule` (`id`, `class_name`, `trainer_id`, `day_of_week`, `start_time`, `end_time`, `max_capacity`, `enrolled_count`) VALUES
(1, 'Morning HIIT Blast', 2, 'Monday', '07:00:00', '08:00:00', 20, 15),
(2, 'Strength Foundations', 1, 'Monday', '18:00:00', '19:30:00', 15, 12),
(3, 'Yoga & Mobility', 3, 'Wednesday', '08:00:00', '09:00:00', 25, 20),
(4, 'Powerlifting 101', 1, 'Friday', '19:00:00', '21:00:00', 10, 8),
(5, 'Weekend Warrior Cardio', 2, 'Saturday', '09:00:00', '10:30:00', 30, 25);

-- --------------------------------------------------------

--
-- Table structure for table `faq_entries`
--

CREATE TABLE `faq_entries` (
  `id` int(11) NOT NULL,
  `category` varchar(50) NOT NULL,
  `question` text NOT NULL,
  `answer` text NOT NULL,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `member_subscriptions`
--

CREATE TABLE `member_subscriptions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `program_id` int(11) DEFAULT NULL,
  `trainer_id` int(11) DEFAULT NULL,
  `duration_days` int(11) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `discount_applied` decimal(10,2) DEFAULT NULL,
  `payment_method` varchar(50) DEFAULT NULL,
  `transaction_ref` varchar(100) DEFAULT NULL,
  `qr_token` varchar(255) DEFAULT NULL,
  `payment_status` enum('paid','pending') DEFAULT 'paid',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `member_subscriptions`
--

INSERT INTO `member_subscriptions` (`id`, `user_id`, `program_id`, `trainer_id`, `duration_days`, `start_date`, `end_date`, `total_amount`, `discount_applied`, `payment_method`, `transaction_ref`, `qr_token`, `payment_status`, `created_at`) VALUES
(1, 2, 1, NULL, 30, '2026-11-30', '2026-12-30', 6500.00, 7000.00, 'EasyPaisa', 'TXN-1001', 'qr_84920_1', 'paid', '2026-11-30 15:31:12'),
(2, 3, 5, 4, 30, '2026-11-30', '2026-12-30', 28000.00, 26000.00, 'Bank Card', 'TXN-1002', 'qr_84921_1', 'paid', '2026-11-30 15:31:12'),
(3, 4, 1, NULL, 15, '2026-11-10', '2026-11-25', 6750.00, 0.00, 'JazzCash', 'TXN-1003', 'qr_84922_1', 'paid', '2026-11-30 15:31:12'),
(4, 5, 2, 2, 30, '2026-11-30', '2026-12-30', 5500.00, 6500.00, 'SadaPay', 'TXN-1004', 'qr_84923_1', 'paid', '2026-11-30 15:31:12'),
(5, 6, 3, 3, 30, '2026-11-30', '2026-12-30', 8500.00, 9500.00, 'EasyPaisa', 'TXN-1005', 'qr_84924_1', 'paid', '2026-11-30 15:31:12'),
(6, 7, 4, 1, 30, '2026-11-30', '2026-12-30', 15000.00, 15000.00, 'Bank Card', 'TXN-1006', 'qr_84925_1', 'paid', '2026-11-30 15:31:12'),
(7, 8, 1, NULL, 7, '2026-11-15', '2026-11-22', 3150.00, 0.00, 'JazzCash', 'TXN-1007', 'qr_84926_1', 'paid', '2026-11-30 15:31:12'),
(8, 9, 1, NULL, 30, '2026-11-30', '2026-12-30', 6500.00, 7000.00, 'EasyPaisa', 'TXN-1008', 'qr_84927_1', 'paid', '2026-11-30 15:31:12'),
(9, 10, 2, 2, 30, '2026-11-30', '2026-12-30', 5500.00, 6500.00, 'SadaPay', 'TXN-1009', 'qr_84928_1', 'paid', '2026-11-30 15:31:12'),
(10, 11, 5, 4, 30, '2026-11-30', '2026-12-30', 28000.00, 26000.00, 'Bank Card', 'TXN-1010', 'qr_84929_1', 'paid', '2026-11-30 15:31:12');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `review_text` text NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL DEFAULT 5,
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `user_id`, `review_text`, `rating`, `is_approved`, `created_at`) VALUES
(1, 3, 'Best gym in Karachi! The ladies wing is completely private and the trainers actually care about your form.', 5, 1, '2026-12-02 14:41:52'),
(2, 2, 'Lost 18kg in 4 months on the semi-personal plan. Worth every rupee.', 5, 1, '2026-12-02 14:41:52'),
(3, 4, 'Equipment is world-class. Eleiko bars and Hammer Strength machines make a huge difference.', 4, 1, '2026-12-02 14:41:52');

-- --------------------------------------------------------

--
-- Table structure for table `trainers`
--

CREATE TABLE `trainers` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `specialty` varchar(100) NOT NULL,
  `experience_years` int(11) DEFAULT NULL,
  `rating` decimal(3,1) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trainers`
--

INSERT INTO `trainers` (`id`, `full_name`, `specialty`, `experience_years`, `rating`, `status`) VALUES
(1, 'Ali Khan', 'Strength & Hypertrophy', 8, 4.9, 'active'),
(2, 'Sara Ahmed', 'Cardio & HIIT', 5, 4.8, 'active'),
(3, 'Bilal Sheikh', 'Group Conditioning', 6, 4.7, 'active'),
(4, 'Zainab Raza', '1-on-1 Transformation', 10, 5.0, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `training_programs`
--

CREATE TABLE `training_programs` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `daily_rate_pkr` decimal(10,2) NOT NULL,
  `monthly_discounted_rate_pkr` decimal(10,2) NOT NULL,
  `description` text DEFAULT NULL,
  `features_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features_json`)),
  `is_popular` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `training_programs`
--

INSERT INTO `training_programs` (`id`, `name`, `slug`, `daily_rate_pkr`, `monthly_discounted_rate_pkr`, `description`, `features_json`, `is_popular`) VALUES
(1, 'Standard Gym Access', 'standard', 450.00, 6500.00, 'Full access to gym floor and standard equipment.', '[\"Olympic Lifting Platforms\", \"Dumbbell Rack\", \"Locker Room\"]', 1),
(2, 'Cardio & HIIT Zone', 'cardio-hiit', 400.00, 5500.00, 'Unlimited access to cardio machines and HIIT zones.', '[\"Assault AirBikes\", \"Concept2 Rowers\", \"HIIT Classes\"]', 0),
(3, 'Group Training Classes', 'group-training', 600.00, 8500.00, 'Join energetic group sessions led by expert trainers.', '[\"Small Groups\", \"Structured Workouts\", \"Community Vibe\"]', 1),
(4, 'Semi-Personal Training', 'semi-personal', 1000.00, 15000.00, 'Small group personal training for focused attention.', '[\"Max 4 people\", \"Customized Plans\", \"Trainer Guidance\"]', 0),
(5, '1-on-1 Personal Trainer', 'personal-trainer', 1800.00, 28000.00, 'Dedicated 1-on-1 coaching for maximum results.', '[\"Personalized Nutrition\", \"1-on-1 Sessions\", \"Progress Tracking\"]', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `member_code` varchar(20) DEFAULT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','member') DEFAULT 'member',
  `status` enum('active','frozen','expired','inactive') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `member_code`, `full_name`, `email`, `phone`, `password_hash`, `role`, `status`, `created_at`) VALUES
(1, 'IP-ADMIN', 'Admin User', 'admin@ironpulse.com', '03001234567', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active', '2026-11-30 15:31:12'),
(2, 'IP-84920', 'Hamza Malik', 'hamza@example.com', '03011111111', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member', 'active', '2026-11-30 15:31:12'),
(3, 'IP-84921', 'Ayesha Siddiqui', 'ayesha@example.com', '03022222222', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member', 'active', '2026-11-30 15:31:12'),
(4, 'IP-84922', 'Omar Farooq', 'omar@example.com', '03033333333', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member', 'expired', '2026-11-30 15:31:12'),
(5, 'IP-84923', 'Fatima Noor', 'fatima@example.com', '03044444444', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member', 'frozen', '2026-11-30 15:31:12'),
(6, 'IP-84924', 'Zaid Hassan', 'zaid@example.com', '03055555555', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member', 'active', '2026-11-30 15:31:12'),
(7, 'IP-84925', 'Hira Khan', 'hira@example.com', '03066666666', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member', 'active', '2026-11-30 15:31:12'),
(8, 'IP-84926', 'Tariq Jameel', 'tariq@example.com', '03077777777', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member', 'active', '2026-11-30 15:31:12'),
(9, 'IP-84927', 'Sana Mir', 'sana@example.com', '03088888888', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member', 'active', '2026-11-30 15:31:12'),
(10, 'IP-84928', 'Kamran Akmal', 'kamran@example.com', '03099999999', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member', 'active', '2026-11-30 15:31:12'),
(11, 'IP-84929', 'Nida Dar', 'nida@example.com', '03100000000', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'member', 'active', '2026-11-30 15:31:12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance_logs`
--
ALTER TABLE `attendance_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `classes_schedule`
--
ALTER TABLE `classes_schedule`
  ADD PRIMARY KEY (`id`),
  ADD KEY `trainer_id` (`trainer_id`);

--
-- Indexes for table `faq_entries`
--
ALTER TABLE `faq_entries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `member_subscriptions`
--
ALTER TABLE `member_subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `qr_token` (`qr_token`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `program_id` (`program_id`),
  ADD KEY `trainer_id` (`trainer_id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `trainers`
--
ALTER TABLE `trainers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `training_programs`
--
ALTER TABLE `training_programs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `member_code` (`member_code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance_logs`
--
ALTER TABLE `attendance_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `classes_schedule`
--
ALTER TABLE `classes_schedule`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `faq_entries`
--
ALTER TABLE `faq_entries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `member_subscriptions`
--
ALTER TABLE `member_subscriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `trainers`
--
ALTER TABLE `trainers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `training_programs`
--
ALTER TABLE `training_programs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance_logs`
--
ALTER TABLE `attendance_logs`
  ADD CONSTRAINT `attendance_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `classes_schedule`
--
ALTER TABLE `classes_schedule`
  ADD CONSTRAINT `classes_schedule_ibfk_1` FOREIGN KEY (`trainer_id`) REFERENCES `trainers` (`id`);

--
-- Constraints for table `member_subscriptions`
--
ALTER TABLE `member_subscriptions`
  ADD CONSTRAINT `member_subscriptions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `member_subscriptions_ibfk_2` FOREIGN KEY (`program_id`) REFERENCES `training_programs` (`id`),
  ADD CONSTRAINT `member_subscriptions_ibfk_3` FOREIGN KEY (`trainer_id`) REFERENCES `trainers` (`id`);

--
-- Constraints for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD CONSTRAINT `testimonials_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
