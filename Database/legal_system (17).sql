-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 02, 2026 at 12:36 PM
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
-- Database: `legal_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `appointment_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `lawyer_id` int(11) NOT NULL,
  `service_id` int(11) DEFAULT NULL,
  `court_id` int(11) DEFAULT NULL,
  `appointment_datetime` datetime NOT NULL,
  `status` enum('Pending','Approved','Completed','Cancelled') DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`appointment_id`, `client_id`, `lawyer_id`, `service_id`, `court_id`, `appointment_datetime`, `status`, `created_at`) VALUES
(1, 2, 1, 1, 1, '2026-05-05 10:00:00', 'Pending', '2026-05-02 04:11:37'),
(2, 2, 2, 6, 19, '2026-05-02 08:03:38', 'Approved', '2026-05-02 06:04:07');

-- --------------------------------------------------------

--
-- Table structure for table `case_documents`
--

CREATE TABLE `case_documents` (
  `id` int(11) NOT NULL,
  `case_id` int(11) DEFAULT NULL,
  `lawyer_name` varchar(100) DEFAULT NULL,
  `practice_area` varchar(100) DEFAULT NULL,
  `file_name` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `qr_code` varchar(255) DEFAULT NULL,
  `token` varchar(255) DEFAULT NULL,
  `expiry_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `case_file`
--

CREATE TABLE `case_file` (
  `case_id` int(11) NOT NULL,
  `appointment_id` int(11) NOT NULL,
  `case_description` text DEFAULT NULL,
  `status` enum('Open','Closed','Ongoing') DEFAULT 'Open',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `case_file`
--

INSERT INTO `case_file` (`case_id`, `appointment_id`, `case_description`, `status`, `created_at`) VALUES
(1, 1, 'Family law case regarding marriage dispute', 'Open', '2026-05-02 04:12:02'),
(2, 2, 'Test', 'Open', '2026-05-02 06:04:34');

-- --------------------------------------------------------

--
-- Table structure for table `city`
--

CREATE TABLE `city` (
  `city_id` int(11) NOT NULL,
  `city_name` varchar(100) NOT NULL,
  `district_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `city`
--

INSERT INTO `city` (`city_id`, `city_name`, `district_id`) VALUES
(1, 'Colombo', 1),
(2, 'Mount Lavinia', 1),
(3, 'Kaduwela', 1),
(4, 'Homagama', 1),
(5, 'Avissawella', 1),
(6, 'Moratuwa', 1),
(7, 'Kesbewa', 1),
(8, 'Nugegoda', 1),
(9, 'Horana', 1),
(10, 'Maligakanda', 1);

-- --------------------------------------------------------

--
-- Table structure for table `client`
--

CREATE TABLE `client` (
  `client_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `permanent_address` varchar(255) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `nic` varchar(12) DEFAULT NULL,
  `mobile_no` varchar(15) DEFAULT NULL,
  `occupation` varchar(50) DEFAULT NULL,
  `qr_token` varchar(255) DEFAULT NULL,
  `term_accepted` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `client`
--

INSERT INTO `client` (`client_id`, `user_id`, `first_name`, `last_name`, `address`, `permanent_address`, `dob`, `gender`, `nic`, `mobile_no`, `occupation`, `qr_token`, `term_accepted`, `created_at`) VALUES
(2, 3, 'Binuthi', 'Bandara', 'No.92,G.H.Perera Mawatha,Raththanapitiya,Borelasgamuwa.', 'No.92,G.H.Perera Mawatha,Raththanapitiya,Borelasgamuwa.', '2004-09-16', 'Female', '200476000800', '0717890748', 'Software Engineer', 'b40d7beb8a1b169d5d8209d5f6001358', 1, '2026-04-18 10:37:39');

-- --------------------------------------------------------

--
-- Table structure for table `court`
--

CREATE TABLE `court` (
  `court_id` int(11) NOT NULL,
  `court_name` varchar(150) NOT NULL,
  `city_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `court`
--

INSERT INTO `court` (`court_id`, `court_name`, `city_id`) VALUES
(1, 'Supreme Court', 1),
(2, 'Court of Appeal', 1),
(3, 'District Court Colombo', 1),
(4, 'District Court Mount Lavinia', 2),
(5, 'District Court Kaduwela', 3),
(6, 'District Court Homagama', 4),
(7, 'District Court Avissawella', 5),
(8, 'District Court Moratuwa', 6),
(9, 'District Court Kesbewa', 7),
(10, 'Magistrate Court Colombo Fort', 1),
(11, 'Magistrate Court Hulftsdorp', 1),
(12, 'Magistrate Court Gangodawila (Nugegoda)', 8),
(13, 'Magistrate Court Moratuwa', 6),
(14, 'Magistrate Court Mount Lavinia', 2),
(15, 'Magistrate Court Kaduwela', 3),
(16, 'Magistrate Court Kesbewa', 7),
(17, 'Magistrate Court Homagama', 4),
(18, 'Magistrate Court Avissawella', 5),
(19, 'Magistrate Court Horana', 9),
(20, 'Magistrate Court Maligakanda', 10);

-- --------------------------------------------------------

--
-- Table structure for table `district`
--

CREATE TABLE `district` (
  `district_id` int(11) NOT NULL,
  `district_name` varchar(100) NOT NULL,
  `province_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `district`
--

INSERT INTO `district` (`district_id`, `district_name`, `province_id`) VALUES
(1, 'Colombo', 1);

-- --------------------------------------------------------

--
-- Table structure for table `document`
--

CREATE TABLE `document` (
  `document_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `case_id` int(11) NOT NULL,
  `file_name` varchar(255) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `document_type` varchar(100) DEFAULT NULL,
  `file_size` int(11) DEFAULT NULL,
  `file_type` varchar(50) DEFAULT NULL,
  `encrypted_filename` varchar(255) DEFAULT NULL,
  `encryption_key` longtext DEFAULT NULL,
  `is_encrypted` tinyint(1) DEFAULT 0,
  `file_hash` varchar(64) DEFAULT NULL COMMENT 'SHA-256 hash for file integrity verification',
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `document`
--

INSERT INTO `document` (`document_id`, `user_id`, `case_id`, `file_name`, `original_name`, `document_type`, `file_size`, `file_type`, `encrypted_filename`, `encryption_key`, `is_encrypted`, `file_hash`, `uploaded_at`) VALUES
(1, 3, 1, '1777695656_DSA - Exam (2) (1).pdf', 'DSA - Exam (2) (1).pdf', 'Evidence', 281182, 'application/pdf', NULL, NULL, 0, 'f83b8ed15f936d49bfd1f763804b6ff0caa725cb4dacd12a5ec0d46ba426ccdb', '2026-05-02 04:20:56');

-- --------------------------------------------------------

--
-- Table structure for table `lawyer`
--

CREATE TABLE `lawyer` (
  `lawyer_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `full_name` varchar(150) DEFAULT NULL,
  `phone_no` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `qualification` varchar(150) DEFAULT NULL,
  `experience_years` int(11) DEFAULT NULL,
  `consultation_fee` decimal(10,2) DEFAULT NULL,
  `profile_photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lawyer`
--

INSERT INTO `lawyer` (`lawyer_id`, `user_id`, `full_name`, `phone_no`, `address`, `qualification`, `experience_years`, `consultation_fee`, `profile_photo`, `created_at`) VALUES
(1, 4, 'Dilrukshi Lakmini', '0719930826', 'No 92,G.H.Perera Mawatha,Raththanapitiya,Borelasgamuwa.', 'llb', 10, 4999.00, NULL, '2026-05-02 03:09:56'),
(2, 5, 'Daya Bandara', '0717890748', 'Test', 'llb', 10, 5000.00, NULL, '2026-05-02 05:58:48');

-- --------------------------------------------------------

--
-- Table structure for table `lawyer_availability`
--

CREATE TABLE `lawyer_availability` (
  `availability_id` int(11) NOT NULL,
  `lawyer_id` int(11) NOT NULL,
  `available_date` date NOT NULL COMMENT 'Specific date for availability',
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_available` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lawyer_cases`
--

CREATE TABLE `lawyer_cases` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `appointment_id` int(11) NOT NULL,
  `case_summary` text DEFAULT NULL,
  `status` enum('Case Filed','In Progress','Hearing Scheduled','Evidence Submission','Case Closed') DEFAULT 'Case Filed',
  `next_hearing_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lawyer_cases`
--

INSERT INTO `lawyer_cases` (`id`, `user_id`, `appointment_id`, `case_summary`, `status`, `next_hearing_date`, `created_at`, `updated_at`) VALUES
(1, 3, 1, 'Test', 'Case Filed', '2026-05-21', '2026-05-02 04:20:26', '2026-05-02 04:20:26'),
(2, 5, 2, 'Test', 'In Progress', '2026-05-27', '2026-05-02 06:07:59', '2026-05-02 06:07:59');

-- --------------------------------------------------------

--
-- Table structure for table `lawyer_court`
--

CREATE TABLE `lawyer_court` (
  `id` int(11) NOT NULL,
  `lawyer_id` int(11) NOT NULL,
  `court_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lawyer_service`
--

CREATE TABLE `lawyer_service` (
  `id` int(11) NOT NULL,
  `lawyer_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `type` enum('appointment','case','system') DEFAULT 'system',
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `message`, `type`, `is_read`, `created_at`) VALUES
(1, 3, 'You logged in at 2026-05-02 04:58:50', 'system', 0, '2026-05-02 02:58:50'),
(2, 2, 'You logged in at 2026-05-02 05:08:41', 'system', 0, '2026-05-02 03:08:41'),
(3, 2, 'You logged in at 2026-05-02 05:16:11', 'system', 0, '2026-05-02 03:16:11'),
(4, 3, 'You logged in at 2026-05-02 06:12:37', 'system', 0, '2026-05-02 04:12:37'),
(5, 2, 'You logged in at 2026-05-02 07:07:05', 'system', 0, '2026-05-02 05:07:05'),
(6, 3, 'You logged in at 2026-05-02 07:22:20', 'system', 0, '2026-05-02 05:22:20'),
(9, 2, 'You logged in at 2026-05-02 07:49:00', 'system', 0, '2026-05-02 05:49:00'),
(10, 5, 'You logged in at 2026-05-02 07:59:07', 'system', 0, '2026-05-02 05:59:07'),
(11, 5, 'You logged in successfully at May 02, 2026 07:59 AM', 'system', 0, '2026-05-02 05:59:07'),
(12, 3, 'You logged in at 2026-05-02 08:05:19', 'system', 0, '2026-05-02 06:05:19'),
(13, 5, 'You logged in at 2026-05-02 08:10:21', 'system', 0, '2026-05-02 06:10:21'),
(14, 5, 'You logged in successfully at May 02, 2026 08:10 AM', 'system', 0, '2026-05-02 06:10:21'),
(15, 3, 'You logged in at 2026-05-02 08:13:09', 'system', 0, '2026-05-02 06:13:09'),
(16, 5, 'You logged in at 2026-05-02 08:17:09', 'system', 0, '2026-05-02 06:17:09'),
(17, 5, 'You logged in successfully at May 02, 2026 08:17 AM', 'system', 0, '2026-05-02 06:17:09'),
(18, 3, 'You logged in at 2026-05-02 08:43:00', 'system', 0, '2026-05-02 06:43:00'),
(19, 2, 'You logged in at 2026-05-02 11:43:51', 'system', 0, '2026-05-02 09:43:51');

-- --------------------------------------------------------

--
-- Table structure for table `otp_verification`
--

CREATE TABLE `otp_verification` (
  `otp_id` int(11) NOT NULL,
  `client_id` int(11) DEFAULT NULL,
  `otp_code` varchar(10) NOT NULL,
  `expiry_time` datetime NOT NULL,
  `is_used` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `otp_verification`
--

INSERT INTO `otp_verification` (`otp_id`, `client_id`, `otp_code`, `expiry_time`, `is_used`, `created_at`) VALUES
(6, 2, '718935', '2026-04-18 07:17:51', 1, '2026-04-18 05:07:51'),
(7, 2, '350936', '2026-04-18 08:15:42', 1, '2026-04-18 06:05:42'),
(9, 2, '867132', '2026-04-19 07:27:25', 1, '2026-04-19 05:17:25'),
(10, 2, '805843', '2026-04-19 08:48:06', 1, '2026-04-19 06:38:06'),
(11, 2, '972455', '2026-04-19 09:10:35', 1, '2026-04-19 07:00:35'),
(12, 2, '556702', '2026-04-19 14:41:08', 1, '2026-04-19 12:31:08'),
(13, 2, '293280', '2026-04-19 14:48:33', 1, '2026-04-19 12:38:33'),
(15, 2, '775248', '2026-04-19 14:54:42', 1, '2026-04-19 12:44:42'),
(16, 2, '553945', '2026-04-20 08:34:02', 1, '2026-04-20 06:24:02'),
(17, 2, '537465', '2026-04-20 15:21:58', 1, '2026-04-20 13:11:58'),
(18, 2, '438449', '2026-05-02 05:08:50', 1, '2026-05-02 02:58:50'),
(19, 2, '270387', '2026-05-02 06:22:37', 1, '2026-05-02 04:12:37'),
(20, 2, '517823', '2026-05-02 07:32:20', 1, '2026-05-02 05:22:20'),
(21, 2, '259174', '2026-05-02 08:15:19', 1, '2026-05-02 06:05:19'),
(22, 2, '922172', '2026-05-02 08:23:09', 1, '2026-05-02 06:13:09'),
(23, 2, '972116', '2026-05-02 08:53:00', 1, '2026-05-02 06:43:00');

-- --------------------------------------------------------

--
-- Table structure for table `province`
--

CREATE TABLE `province` (
  `province_id` int(11) NOT NULL,
  `province_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `province`
--

INSERT INTO `province` (`province_id`, `province_name`) VALUES
(1, 'Western Province');

-- --------------------------------------------------------

--
-- Table structure for table `service`
--

CREATE TABLE `service` (
  `service_id` int(11) NOT NULL,
  `service_name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `parent_service_id` int(11) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service`
--

INSERT INTO `service` (`service_id`, `service_name`, `description`, `parent_service_id`, `category`) VALUES
(1, 'Marriage & Divorce', NULL, NULL, 'Family Law'),
(2, 'Void Marriage', NULL, NULL, 'Family Law'),
(3, 'Judicial Separation', NULL, NULL, 'Family Law'),
(4, 'Alimony / Maintenance', NULL, NULL, 'Family Law'),
(5, 'Legal Adoption', NULL, NULL, 'Family Law'),
(6, 'Child Custody', NULL, NULL, 'Family Law'),
(7, 'Money Recovery', NULL, NULL, 'Civil Law'),
(8, 'Land Disputes', NULL, NULL, 'Civil Law'),
(9, 'Partition Actions', NULL, NULL, 'Civil Law'),
(10, 'Commercial Disputes', NULL, NULL, 'Civil Law'),
(11, 'Delict (Personal Injury)', NULL, NULL, 'Civil Law'),
(12, 'Land Registration', NULL, NULL, 'Property Law'),
(13, 'Common Property Partition', NULL, NULL, 'Property Law'),
(14, 'Adverse Possession', NULL, NULL, 'Property Law'),
(15, 'Condominium Ownership', NULL, NULL, 'Property Law'),
(16, 'State Land Alienation', NULL, NULL, 'Property Law'),
(17, 'Company Incorporation', NULL, NULL, 'Corporate Law'),
(18, 'Director Duties', NULL, NULL, 'Corporate Law'),
(19, 'Shareholder Rights', NULL, NULL, 'Corporate Law'),
(20, 'Corporate Governance', NULL, NULL, 'Corporate Law'),
(21, 'Foreign Investment', NULL, NULL, 'Corporate Law'),
(22, 'Insolvency', NULL, NULL, 'Corporate Law'),
(23, 'ETA & Visas', NULL, NULL, 'Immigration Law'),
(24, 'Digital Nomad Visa', NULL, NULL, 'Immigration Law'),
(25, 'Residence Visa', NULL, NULL, 'Immigration Law'),
(26, 'Dual Citizenship', NULL, NULL, 'Immigration Law'),
(27, 'Visa Extensions', NULL, NULL, 'Immigration Law'),
(28, 'Bank Licensing', NULL, NULL, 'Banking & Finance'),
(29, 'Debt Recovery', NULL, NULL, 'Banking & Finance'),
(30, 'AML & KYC', NULL, NULL, 'Banking & Finance'),
(31, 'Foreign Exchange', NULL, NULL, 'Banking & Finance'),
(32, 'Microfinance', NULL, NULL, 'Banking & Finance'),
(33, 'Securities & Capital Markets', NULL, NULL, 'Banking & Finance');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `user_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('Client','Lawyer','Admin') NOT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `reset_token` varchar(255) DEFAULT NULL,
  `token_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `user_name`, `email`, `password_hash`, `role`, `status`, `created_at`, `reset_token`, `token_expiry`) VALUES
(2, 'admin2', 'infojusticehub@gmail.com', '$2y$10$7jkRudCccaTUxk2mhXU.bOJhzJOyF5Aoc98ZDiXJCesNe1iu3IpGW', 'Admin', 'Active', '2026-04-17 06:13:38', NULL, NULL),
(3, 'binuthi', 'binuthibandara@gmail.com', '$2y$10$9Y/tNYK4A8oMR6GmAq9j0ueNRdgyXizr74XwBHSK/tb9AaEl.p.DW', 'Client', 'Active', '2026-04-18 05:07:39', NULL, NULL),
(4, 'dlakmini', 'dlakmini000@gmail.com', '$2y$10$q7kH2u2LP4jvBszn2tfSgeTXUNdXuORbowBT0ZLM4ea2MI6H.lBym', 'Lawyer', 'Active', '2026-05-02 03:09:56', NULL, NULL),
(5, 'daya', 'daya1234@gmail.com', '$2y$10$9Y/tNYK4A8oMR6GmAq9j0ueNRdgyXizr74XwBHSK/tb9AaEl.p.DW', 'Lawyer', 'Active', '2026-05-02 05:58:01', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `lawyer_id` (`lawyer_id`),
  ADD KEY `service_id` (`service_id`),
  ADD KEY `court_id` (`court_id`);

--
-- Indexes for table `case_file`
--
ALTER TABLE `case_file`
  ADD PRIMARY KEY (`case_id`),
  ADD KEY `appointment_id` (`appointment_id`);

--
-- Indexes for table `city`
--
ALTER TABLE `city`
  ADD PRIMARY KEY (`city_id`),
  ADD KEY `district_id` (`district_id`);

--
-- Indexes for table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`client_id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD UNIQUE KEY `nic` (`nic`),
  ADD UNIQUE KEY `qr_token` (`qr_token`);

--
-- Indexes for table `court`
--
ALTER TABLE `court`
  ADD PRIMARY KEY (`court_id`),
  ADD KEY `city_id` (`city_id`);

--
-- Indexes for table `district`
--
ALTER TABLE `district`
  ADD PRIMARY KEY (`district_id`),
  ADD KEY `province_id` (`province_id`);

--
-- Indexes for table `document`
--
ALTER TABLE `document`
  ADD PRIMARY KEY (`document_id`),
  ADD KEY `case_id` (`case_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `lawyer`
--
ALTER TABLE `lawyer`
  ADD PRIMARY KEY (`lawyer_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `lawyer_availability`
--
ALTER TABLE `lawyer_availability`
  ADD PRIMARY KEY (`availability_id`),
  ADD UNIQUE KEY `uq_lawyer_date` (`lawyer_id`,`available_date`),
  ADD KEY `lawyer_id` (`lawyer_id`);

--
-- Indexes for table `lawyer_cases`
--
ALTER TABLE `lawyer_cases`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_case_appointment` (`appointment_id`),
  ADD KEY `lawyer_cases_ibfk_1` (`user_id`);

--
-- Indexes for table `lawyer_court`
--
ALTER TABLE `lawyer_court`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `lawyer_id` (`lawyer_id`,`court_id`),
  ADD KEY `court_id` (`court_id`);

--
-- Indexes for table `lawyer_service`
--
ALTER TABLE `lawyer_service`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `lawyer_id` (`lawyer_id`,`service_id`),
  ADD KEY `service_id` (`service_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `otp_verification`
--
ALTER TABLE `otp_verification`
  ADD PRIMARY KEY (`otp_id`),
  ADD KEY `client_id` (`client_id`);

--
-- Indexes for table `province`
--
ALTER TABLE `province`
  ADD PRIMARY KEY (`province_id`);

--
-- Indexes for table `service`
--
ALTER TABLE `service`
  ADD PRIMARY KEY (`service_id`),
  ADD KEY `parent_service_id` (`parent_service_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `user_name` (`user_name`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `appointment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `case_file`
--
ALTER TABLE `case_file`
  MODIFY `case_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `city`
--
ALTER TABLE `city`
  MODIFY `city_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `client`
--
ALTER TABLE `client`
  MODIFY `client_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `court`
--
ALTER TABLE `court`
  MODIFY `court_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `district`
--
ALTER TABLE `district`
  MODIFY `district_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `document`
--
ALTER TABLE `document`
  MODIFY `document_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `lawyer`
--
ALTER TABLE `lawyer`
  MODIFY `lawyer_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `lawyer_availability`
--
ALTER TABLE `lawyer_availability`
  MODIFY `availability_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lawyer_cases`
--
ALTER TABLE `lawyer_cases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `lawyer_court`
--
ALTER TABLE `lawyer_court`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `lawyer_service`
--
ALTER TABLE `lawyer_service`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `otp_verification`
--
ALTER TABLE `otp_verification`
  MODIFY `otp_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `province`
--
ALTER TABLE `province`
  MODIFY `province_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `service`
--
ALTER TABLE `service`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointment`
--
ALTER TABLE `appointment`
  ADD CONSTRAINT `appointment_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `client` (`client_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointment_ibfk_2` FOREIGN KEY (`lawyer_id`) REFERENCES `lawyer` (`lawyer_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointment_ibfk_3` FOREIGN KEY (`service_id`) REFERENCES `service` (`service_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `appointment_ibfk_4` FOREIGN KEY (`court_id`) REFERENCES `court` (`court_id`) ON DELETE SET NULL;

--
-- Constraints for table `case_file`
--
ALTER TABLE `case_file`
  ADD CONSTRAINT `case_file_ibfk_1` FOREIGN KEY (`appointment_id`) REFERENCES `appointment` (`appointment_id`) ON DELETE CASCADE;

--
-- Constraints for table `city`
--
ALTER TABLE `city`
  ADD CONSTRAINT `city_ibfk_1` FOREIGN KEY (`district_id`) REFERENCES `district` (`district_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `client`
--
ALTER TABLE `client`
  ADD CONSTRAINT `client_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `court`
--
ALTER TABLE `court`
  ADD CONSTRAINT `court_ibfk_1` FOREIGN KEY (`city_id`) REFERENCES `city` (`city_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `district`
--
ALTER TABLE `district`
  ADD CONSTRAINT `district_ibfk_1` FOREIGN KEY (`province_id`) REFERENCES `province` (`province_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `document`
--
ALTER TABLE `document`
  ADD CONSTRAINT `document_ibfk_1` FOREIGN KEY (`case_id`) REFERENCES `lawyer_cases` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `document_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `lawyer`
--
ALTER TABLE `lawyer`
  ADD CONSTRAINT `lawyer_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `lawyer_availability`
--
ALTER TABLE `lawyer_availability`
  ADD CONSTRAINT `lawyer_availability_ibfk_1` FOREIGN KEY (`lawyer_id`) REFERENCES `lawyer` (`lawyer_id`) ON DELETE CASCADE;

--
-- Constraints for table `lawyer_cases`
--
ALTER TABLE `lawyer_cases`
  ADD CONSTRAINT `lawyer_cases_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lawyer_cases_ibfk_2` FOREIGN KEY (`appointment_id`) REFERENCES `appointment` (`appointment_id`) ON DELETE CASCADE;

--
-- Constraints for table `lawyer_court`
--
ALTER TABLE `lawyer_court`
  ADD CONSTRAINT `lawyer_court_ibfk_1` FOREIGN KEY (`lawyer_id`) REFERENCES `lawyer` (`lawyer_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lawyer_court_ibfk_2` FOREIGN KEY (`court_id`) REFERENCES `court` (`court_id`) ON DELETE CASCADE;

--
-- Constraints for table `lawyer_service`
--
ALTER TABLE `lawyer_service`
  ADD CONSTRAINT `lawyer_service_ibfk_1` FOREIGN KEY (`lawyer_id`) REFERENCES `lawyer` (`lawyer_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lawyer_service_ibfk_2` FOREIGN KEY (`service_id`) REFERENCES `service` (`service_id`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `otp_verification`
--
ALTER TABLE `otp_verification`
  ADD CONSTRAINT `otp_verification_ibfk_1` FOREIGN KEY (`client_id`) REFERENCES `client` (`client_id`) ON DELETE CASCADE;

--
-- Constraints for table `service`
--
ALTER TABLE `service`
  ADD CONSTRAINT `service_ibfk_1` FOREIGN KEY (`parent_service_id`) REFERENCES `service` (`service_id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
