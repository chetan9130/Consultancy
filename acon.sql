-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 15, 2025 at 07:28 AM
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
-- Database: `acon`
--

-- --------------------------------------------------------

--
-- Table structure for table `active_sessions`
--

CREATE TABLE `active_sessions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `login_time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `full_name`, `email`, `password`, `created_at`) VALUES
(1, 'Yogesh Patil', 'acon@gmail.com', '$2y$10$RA9Xl.22h0xQZ20L7zxTO.1mcBGXz1BwPKQYyrjIPMqE93EVcxfgC', '2024-12-26 14:06:06'),
(3, 'Chetan Sonawane', 'chetansonawane2006@gmail.com', '$2y$10$q8obq9z3nSwv8wepO8grc.mCVkgTEHNovD5PKZuT748y1ygop8XQG', '2025-01-07 13:34:53');

-- --------------------------------------------------------

--
-- Table structure for table `admin_password_resets`
--

CREATE TABLE `admin_password_resets` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `token` varchar(64) NOT NULL,
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_password_resets`
--

INSERT INTO `admin_password_resets` (`id`, `admin_id`, `token`, `expires_at`) VALUES
(1, 3, '2556a8faae863646f1c24b7e514c3789b8dd804eeba7933922a44df5a9378897', '2025-01-13 14:35:39'),
(2, 3, '28a22451a9efe78edd05d6c298aebb5946586b32b5e430b24f4897b4db619be9', '2025-01-13 14:39:00'),
(3, 3, 'd83b7773235a897cc8652c77b144778a428c5d0fefa586ef17f4bd0fce919cfa', '2025-01-13 14:39:51');

-- --------------------------------------------------------

--
-- Table structure for table `barcode_submissions`
--

CREATE TABLE `barcode_submissions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `company_type` enum('proprietorship','partnership','pvtLtd','other') NOT NULL,
  `pan_card` varchar(255) NOT NULL,
  `balance_sheet` varchar(255) NOT NULL,
  `barcode_request_letter` varchar(255) NOT NULL,
  `proprietorship_proof` varchar(255) DEFAULT NULL,
  `partnership_proof` varchar(255) DEFAULT NULL,
  `gst_certificate` varchar(255) DEFAULT NULL,
  `roc_certificate` varchar(255) DEFAULT NULL,
  `other_proof` varchar(255) DEFAULT NULL,
  `cancelled_cheque` varchar(255) NOT NULL,
  `submission_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `form_name` varchar(500) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `company_incorporation`
--

CREATE TABLE `company_incorporation` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `business_type` varchar(50) DEFAULT NULL,
  `paid_up_capital` bigint(20) DEFAULT NULL,
  `equity_shares` bigint(20) DEFAULT NULL,
  `authorized_share_capital` bigint(20) DEFAULT NULL,
  `promoters_pan` varchar(255) DEFAULT NULL,
  `address_proof` varchar(255) DEFAULT NULL,
  `email_ids` varchar(500) DEFAULT NULL,
  `mobile_nos` varchar(500) DEFAULT NULL,
  `occupation` varchar(255) DEFAULT NULL,
  `nationality` varchar(255) DEFAULT NULL,
  `office_owner_name` varchar(255) DEFAULT NULL,
  `office_proof` varchar(255) DEFAULT NULL,
  `digital_signature` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `police_station` varchar(255) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `submission_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_submissions`
--

CREATE TABLE `contact_submissions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_read` tinyint(1) DEFAULT 0,
  `status` varchar(255) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_submissions`
--

INSERT INTO `contact_submissions` (`id`, `user_id`, `name`, `email`, `phone`, `message`, `created_at`, `is_read`, `status`) VALUES
(9, 44, 'Chetan Sonawane', 'chetansonawane2006@gmail.com', '09130731260', 'Hello', '2025-01-06 13:43:24', 0, 'checked'),
(10, 44, 'Chetan Sonawane', 'chetansonawane2006@gmail.com', '09130731260', 'Acon\r\n', '2025-01-06 13:43:32', 0, 'Pending'),
(11, 44, 'Chetan Sonawane', 'chetansonawane2006@gmail.com', '09130731260', 'Help for login\r\n', '2025-01-06 13:43:47', 0, 'Pending'),
(12, 44, 'Chetan Sonawane', 'chetansonawane2006@gmail.com', '09130731260', 'helloo', '2025-01-13 13:06:34', 0, 'checked');

-- --------------------------------------------------------

--
-- Table structure for table `directors`
--

CREATE TABLE `directors` (
  `id` int(11) NOT NULL,
  `submission_id` int(11) DEFAULT NULL,
  `director_name` varchar(255) NOT NULL,
  `director_address` varchar(255) NOT NULL,
  `director_contact` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `document_submissions`
--

CREATE TABLE `document_submissions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `owner_aadhar` varchar(255) DEFAULT NULL,
  `owner_pan` varchar(255) DEFAULT NULL,
  `owner_photo` varchar(255) DEFAULT NULL,
  `partnership_deed` varchar(255) DEFAULT NULL,
  `cert_of_incorporation` varchar(255) DEFAULT NULL,
  `moa` varchar(255) DEFAULT NULL,
  `board_resolution` varchar(255) DEFAULT NULL,
  `property_712` varchar(255) DEFAULT NULL,
  `namunna_8` varchar(255) DEFAULT NULL,
  `tax_receipt` varchar(255) DEFAULT NULL,
  `noc` varchar(255) DEFAULT NULL,
  `light_bill` varchar(255) DEFAULT NULL,
  `location_plan` varchar(255) DEFAULT NULL,
  `pharmacist_aadhar` varchar(255) DEFAULT NULL,
  `pharmacist_photo` varchar(255) DEFAULT NULL,
  `last_year_marksheet` varchar(255) DEFAULT NULL,
  `reg_certificate` varchar(255) DEFAULT NULL,
  `ppp_card` varchar(255) DEFAULT NULL,
  `fridge_bill` varchar(255) DEFAULT NULL,
  `submission_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `form_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `drug_license_submissions`
--

CREATE TABLE `drug_license_submissions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `entity_type` enum('proprietor','partnership','pvtLtd') NOT NULL,
  `aadhar_card_path` varchar(255) DEFAULT NULL,
  `pan_card_path` varchar(255) DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `partnership_deed_path` varchar(255) DEFAULT NULL,
  `certificate_of_incorporation_path` varchar(255) DEFAULT NULL,
  `moa_path` varchar(255) DEFAULT NULL,
  `board_resolution_path` varchar(255) DEFAULT NULL,
  `submission_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `form_name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `gst_submissions`
--

CREATE TABLE `gst_submissions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `form_name` varchar(255) NOT NULL,
  `entity_type` varchar(50) NOT NULL,
  `aadhar_card_path` varchar(255) DEFAULT NULL,
  `pan_card_path` varchar(255) DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `partnership_deed_path` varchar(255) DEFAULT NULL,
  `certificate_of_incorporation_path` varchar(255) DEFAULT NULL,
  `moa_path` varchar(255) DEFAULT NULL,
  `aoa_path` varchar(255) DEFAULT NULL,
  `submission_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leave_license_submissions`
--

CREATE TABLE `leave_license_submissions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `form_name` varchar(255) NOT NULL,
  `entity_type` enum('individual','partnership','pvtLtd') NOT NULL,
  `aadhar_card_individual` varchar(255) DEFAULT NULL,
  `pan_card_individual` varchar(255) DEFAULT NULL,
  `partnership_deed` varchar(255) DEFAULT NULL,
  `aadhar_card_partners` varchar(255) DEFAULT NULL,
  `pan_card_partners` varchar(255) DEFAULT NULL,
  `board_resolution_partners` varchar(255) DEFAULT NULL,
  `certificate_of_incorporation` varchar(255) DEFAULT NULL,
  `moa` varchar(255) DEFAULT NULL,
  `aoa` varchar(255) DEFAULT NULL,
  `aadhar_card_directors` varchar(255) DEFAULT NULL,
  `pan_card_directors` varchar(255) DEFAULT NULL,
  `board_resolution_directors` varchar(255) DEFAULT NULL,
  `place_document` varchar(255) DEFAULT NULL,
  `witness_aadhar` varchar(255) DEFAULT NULL,
  `submission_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mpcb_submission`
--

CREATE TABLE `mpcb_submission` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `business_type` enum('individual','partnership','pvtLtd') NOT NULL,
  `owner_aadhar` varchar(255) DEFAULT NULL,
  `owner_pan` varchar(255) DEFAULT NULL,
  `owner_photo` varchar(255) DEFAULT NULL,
  `partners_docs` varchar(255) DEFAULT NULL,
  `partnership_deed` varchar(255) DEFAULT NULL,
  `directors_docs` varchar(255) DEFAULT NULL,
  `certificate_incorporation` varchar(255) DEFAULT NULL,
  `moa` varchar(255) DEFAULT NULL,
  `board_resolution` varchar(255) DEFAULT NULL,
  `property_docs` varchar(255) DEFAULT NULL,
  `ca_certificate` varchar(255) DEFAULT NULL,
  `flow_chart` varchar(255) DEFAULT NULL,
  `stp_declaration` varchar(255) DEFAULT NULL,
  `machinery_list` varchar(255) DEFAULT NULL,
  `submission_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `mpcb_submissions`
--
-- Error reading structure for table acon.mpcb_submissions: #1932 - Table &#039;acon.mpcb_submissions&#039; doesn&#039;t exist in engine
-- Error reading data for table acon.mpcb_submissions: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near &#039;FROM `acon`.`mpcb_submissions`&#039; at line 1

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `message` text NOT NULL,
  `status` enum('unread','read') DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `message`, `status`, `created_at`) VALUES
(1, 'A new user registered: Chetan Sonwane (chetansonwane1260@gmail.com).', 'read', '2024-12-26 12:30:24'),
(2, 'A new user registered: Tauhid  (tauhid@gmail.com).', 'read', '2024-12-26 12:55:32'),
(3, 'A new user registered: Mayur Tayade (mayur@gmail.com).', 'read', '2024-12-30 13:23:58'),
(4, 'A new user registered: Mayur Tayade (mayurtayade5573@gmail.com).', 'read', '2024-12-30 13:26:44'),
(5, 'A new user registered: Mayur Tayade (mayur@gmail.com).', 'read', '2024-12-30 13:56:58'),
(6, 'A new user registered: Bhargav (abc@gmail.com).', 'read', '2024-12-30 14:04:37'),
(7, 'A new user registered: Bhargav (chetansonwane2006@gmail.com).', 'read', '2025-01-04 14:28:53'),
(8, 'A new user registered: Chetan Sonawane (chetansonwane1260@gmail.com).', 'read', '2025-01-04 14:33:18'),
(9, 'A new user registered: Mayur Tayade (mayur@gmail.com).', 'read', '2025-01-06 13:14:47');

-- --------------------------------------------------------

--
-- Table structure for table `nursing_submissions`
--

CREATE TABLE `nursing_submissions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `entity_type` enum('proprietor','partnership','pvtLtd') NOT NULL,
  `aadhar_card_path` varchar(255) DEFAULT NULL,
  `pan_card_path` varchar(255) DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `place_document_path` varchar(255) DEFAULT NULL,
  `mpcb_consent_path` varchar(255) DEFAULT NULL,
  `tax_receipt_path` varchar(255) DEFAULT NULL,
  `water_bill_path` varchar(255) DEFAULT NULL,
  `fire_noc_path` varchar(255) DEFAULT NULL,
  `rent_agreement_path` varchar(255) DEFAULT NULL,
  `plan_path` varchar(255) DEFAULT NULL,
  `bio_medical_waste_path` varchar(255) DEFAULT NULL,
  `corporation_noc_path` varchar(255) DEFAULT NULL,
  `doctor_aadhar_path` varchar(255) DEFAULT NULL,
  `doctor_photo_path` varchar(255) DEFAULT NULL,
  `degree_certificate_path` varchar(255) DEFAULT NULL,
  `visiting_surgeon_affidavit_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `nursing_submissions`
--

INSERT INTO `nursing_submissions` (`id`, `user_id`, `entity_type`, `aadhar_card_path`, `pan_card_path`, `photo_path`, `place_document_path`, `mpcb_consent_path`, `tax_receipt_path`, `water_bill_path`, `fire_noc_path`, `rent_agreement_path`, `plan_path`, `bio_medical_waste_path`, `corporation_noc_path`, `doctor_aadhar_path`, `doctor_photo_path`, `degree_certificate_path`, `visiting_surgeon_affidavit_path`, `created_at`) VALUES
(2, 44, 'proprietor', 'uploads/6787539692cbb_passPort.jpg', 'uploads/6787539692ec7_sign.jpg', 'uploads/6787539693074_passPort.jpg', 'uploads/67875396931de_Screenshot 2024-08-31 202602.png', 'uploads/6787539693349_Screenshot 2024-09-03 191704.png', 'uploads/67875396934cb_Screenshot 2024-07-11 195847.png', 'uploads/6787539693646_Screenshot 2024-08-31 202602.png', 'uploads/6787539696756_Screenshot 2024-08-31 202602.png', 'uploads/678753969696b_Screenshot 2024-08-31 202602.png', 'uploads/6787539696d47_Screenshot 2024-09-03 191704.png', 'uploads/6787539696ecb_Screenshot 2024-07-11 195847.png', 'uploads/6787539697069_Screenshot 2024-09-03 191704.png', 'uploads/67875396971ec_Screenshot 2024-07-11 195847.png', 'uploads/678753969739c_Screenshot 2024-08-31 202602.png', 'uploads/6787539697556_Screenshot 2024-07-11 195847.png', 'uploads/67875396976f0_Screenshot 2024-09-03 191704.png', '2025-01-15 06:20:06'),
(3, 44, 'proprietor', 'uploads/678754038a97e_passPort.jpg', 'uploads/678754038ab76_sign.jpg', 'uploads/678754038adbc_passPort.jpg', 'uploads/678754038afe3_Screenshot 2024-08-31 202602.png', 'uploads/678754038b213_Screenshot 2024-09-03 191704.png', 'uploads/678754038b415_Screenshot 2024-07-11 195847.png', 'uploads/678754038b5fd_Screenshot 2024-08-31 202602.png', 'uploads/678754038b82e_Screenshot 2024-08-31 202602.png', 'uploads/678754038ba33_Screenshot 2024-08-31 202602.png', 'uploads/678754038bbda_Screenshot 2024-09-03 191704.png', 'uploads/678754038bdd1_Screenshot 2024-07-11 195847.png', 'uploads/678754038bfb7_Screenshot 2024-09-03 191704.png', 'uploads/678754038c13d_Screenshot 2024-07-11 195847.png', 'uploads/678754038c31e_Screenshot 2024-08-31 202602.png', 'uploads/678754038c4f8_Screenshot 2024-07-11 195847.png', 'uploads/678754038c6d0_Screenshot 2024-09-03 191704.png', '2025-01-15 06:21:55');

-- --------------------------------------------------------

--
-- Table structure for table `partnership_submissions`
--

CREATE TABLE `partnership_submissions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `director_name` varchar(255) NOT NULL,
  `director_address` varchar(255) NOT NULL,
  `director_contact` varchar(20) NOT NULL,
  `photo_id_proof` varchar(255) NOT NULL,
  `possession_proof` varchar(255) NOT NULL,
  `firm_constitution` varchar(255) NOT NULL,
  `nomination_clause` varchar(255) DEFAULT NULL,
  `water_report` varchar(255) DEFAULT NULL,
  `iec_document` varchar(255) DEFAULT NULL,
  `recall_plan` varchar(255) DEFAULT NULL,
  `vehicle_list` text DEFAULT NULL,
  `submission_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `user_id`, `token`, `expires_at`) VALUES
(11, 44, '83bed0ef07f8d99397ae4e247e5e3a3d173d8405227c19bcfbd578054fa083928bd4ab1cdc6e0f5fe1c416f818d6604a491f', '2024-12-24 17:21:26'),
(12, 44, 'eff2ac42e9b41b35ee83bb392907d3315ff87a91474d2c500ef56ffbd0a788f903653ade94fa9ae7fadea95f7c708fd9af54', '2024-12-24 17:22:10'),
(13, 44, 'dfa410523243c14f5ba188b50629a5faf91c4fe3f5454b15fa0a8e7fab4b984c5d9f8c5a6e83cd132782e01b5d7112bcab03', '2024-12-24 17:22:19'),
(14, 44, 'a1489a9a7b52db8df9c2e557267e393ad6ced8f600188a6dfd307d27a3ca6663faac8589b9ca4ef064a5448fd4b6b1b4157c', '2024-12-24 17:25:36'),
(15, 44, 'bcb83077e5e02a331a088079701fde613e0011684f35dbfdabf00344d3c5fdda14d0d6bc38815cfd30ddf31ff54d3136777e', '2024-12-24 17:38:21'),
(16, 44, '2fd8683ceeae08653430d30c083d0a3bed0b1815510a1dd7f0d5765c5a41d17abf372a7169b9c637d8a031b71f3eaa982c7f', '2024-12-24 17:39:01');

-- --------------------------------------------------------

--
-- Table structure for table `shop_act_submissions`
--

CREATE TABLE `shop_act_submissions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `entity_type` varchar(50) NOT NULL,
  `aadhar_card_path` varchar(255) DEFAULT NULL,
  `pan_card_path` varchar(255) DEFAULT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `partnership_deed_path` varchar(255) DEFAULT NULL,
  `certificate_of_incorporation_path` varchar(255) DEFAULT NULL,
  `moa_path` varchar(255) DEFAULT NULL,
  `submission_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `form_name` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL,
  `site_title` varchar(255) NOT NULL,
  `site_email` varchar(255) NOT NULL,
  `maintenance_mode` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `site_title`, `site_email`, `maintenance_mode`) VALUES
(1, 'Aaradhya Consultancy Services', 'admin@example.com', 1);

-- --------------------------------------------------------

--
-- Table structure for table `trademark_submissions`
--

CREATE TABLE `trademark_submissions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `business_type` enum('proprietorship','partnership','pvtLtd') NOT NULL,
  `owner_aadhar` varchar(255) NOT NULL,
  `owner_pan` varchar(255) NOT NULL,
  `owner_photo` varchar(255) NOT NULL,
  `partners_docs` varchar(255) DEFAULT NULL,
  `partnership_deed` varchar(255) DEFAULT NULL,
  `directors_docs` varchar(255) DEFAULT NULL,
  `certificate_incorporation` varchar(255) DEFAULT NULL,
  `moa` varchar(255) DEFAULT NULL,
  `board_resolution` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `old_document` varchar(255) DEFAULT NULL,
  `submission_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `udhyam_submissions`
--

CREATE TABLE `udhyam_submissions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `business_type` enum('proprietor','partnership','pvtLtd') NOT NULL,
  `owner_aadhar` varchar(255) DEFAULT NULL,
  `owner_pan` varchar(255) DEFAULT NULL,
  `partners_docs` varchar(255) DEFAULT NULL,
  `partnership_deed` varchar(255) DEFAULT NULL,
  `directors_docs` varchar(255) DEFAULT NULL,
  `certificates` varchar(255) DEFAULT NULL,
  `moa` varchar(255) DEFAULT NULL,
  `board_resolution` varchar(255) DEFAULT NULL,
  `bank_details` bigint(20) DEFAULT NULL,
  `submission_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `udhyam_submissions`
--

INSERT INTO `udhyam_submissions` (`id`, `user_id`, `business_type`, `owner_aadhar`, `owner_pan`, `partners_docs`, `partnership_deed`, `directors_docs`, `certificates`, `moa`, `board_resolution`, `bank_details`, `submission_date`) VALUES
(5, 44, 'partnership', 'uploads/Chetan OG Passport.jpg', 'uploads/Ration Card.jpg', 'uploads/UC-20411fad-565c-4fbf-9fba-6b775c2b224b.jpg', 'uploads/Ration Card.jpg', NULL, NULL, NULL, NULL, NULL, '2024-12-24 16:36:33'),
(6, 44, 'proprietor', 'uploads/sign.jpg', 'uploads/passPort.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '2025-01-15 06:17:35');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `aadhaar` varchar(50) DEFAULT NULL,
  `birth_date` date NOT NULL,
  `gender` enum('male','female','prefer not to say') NOT NULL,
  `address_line1` varchar(255) NOT NULL,
  `address_line2` varchar(255) DEFAULT NULL,
  `country` varchar(100) NOT NULL,
  `city` varchar(100) NOT NULL,
  `region` varchar(100) NOT NULL,
  `postal_code` varchar(20) NOT NULL,
  `time_created` date NOT NULL DEFAULT current_timestamp(),
  `photo` varchar(100) DEFAULT NULL,
  `sign` varchar(100) DEFAULT NULL,
  `pass` varchar(255) NOT NULL,
  `membership_start_date` date DEFAULT NULL,
  `membership_end_date` date DEFAULT NULL,
  `form_status` enum('Submitted','Review','Accepted','Rejected') DEFAULT 'Submitted',
  `reset_token` varchar(255) DEFAULT NULL,
  `token_expiry` datetime DEFAULT NULL,
  `password_resets` varchar(100) DEFAULT NULL,
  `payment_ss` varchar(500) DEFAULT NULL,
  `is_logged_in` tinyint(1) DEFAULT 0,
  `last_login_time` datetime DEFAULT NULL,
  `document_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `phone`, `aadhaar`, `birth_date`, `gender`, `address_line1`, `address_line2`, `country`, `city`, `region`, `postal_code`, `time_created`, `photo`, `sign`, `pass`, `membership_start_date`, `membership_end_date`, `form_status`, `reset_token`, `token_expiry`, `password_resets`, `payment_ss`, `is_logged_in`, `last_login_time`, `document_path`) VALUES
(44, 'Chetan Sonawane', 'chetansonawane2006@gmail.com', '09130731260', '93361234556', '2004-08-06', 'male', '12,dfhsdfksdjfsdjlfg', '12 xysssssdfsd', 'India', 'Dhule', 'Maharastra', '424311', '2024-12-24', 'Chetan OG Passport.jpg', 'UC-20411fad-565c-4fbf-9fba-6b775c2b224b.jpg', '$2y$10$CwFfl1j3CT2MunU3ZWVRHe4gVk7UO8iinr2K/5ZW3AoB.2VCx.0Ra', '2025-06-24', '2025-06-24', 'Accepted', NULL, NULL, NULL, NULL, 1, '2025-01-15 11:20:34', 'uploads/Chetan OG Passport.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `user_documents`
--

CREATE TABLE `user_documents` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `document_name` varchar(255) NOT NULL,
  `document_path` varchar(255) NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_documents`
--

INSERT INTO `user_documents` (`id`, `user_id`, `document_name`, `document_path`, `uploaded_at`) VALUES
(1, 44, 'chetan non.pdf', 'uploads/chetan non.pdf', '2025-01-04 13:46:53'),
(2, 44, 'Clg List.pdf', 'uploads/Clg List.pdf', '2025-01-06 13:02:24'),
(4, 44, '_.__ State Common Entrance Test Cell, Government of Maharashtra __._.pdf', 'uploads/_.__ State Common Entrance Test Cell, Government of Maharashtra __._.pdf', '2025-01-13 13:09:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `active_sessions`
--
ALTER TABLE `active_sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `admin_password_resets`
--
ALTER TABLE `admin_password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `barcode_submissions`
--
ALTER TABLE `barcode_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `company_incorporation`
--
ALTER TABLE `company_incorporation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `directors`
--
ALTER TABLE `directors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `submission_id` (`submission_id`);

--
-- Indexes for table `document_submissions`
--
ALTER TABLE `document_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `drug_license_submissions`
--
ALTER TABLE `drug_license_submissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`entity_type`);

--
-- Indexes for table `gst_submissions`
--
ALTER TABLE `gst_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `leave_license_submissions`
--
ALTER TABLE `leave_license_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `mpcb_submission`
--
ALTER TABLE `mpcb_submission`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `nursing_submissions`
--
ALTER TABLE `nursing_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `partnership_submissions`
--
ALTER TABLE `partnership_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `shop_act_submissions`
--
ALTER TABLE `shop_act_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_user` (`user_id`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trademark_submissions`
--
ALTER TABLE `trademark_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `udhyam_submissions`
--
ALTER TABLE `udhyam_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_documents`
--
ALTER TABLE `user_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `active_sessions`
--
ALTER TABLE `active_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `admin_password_resets`
--
ALTER TABLE `admin_password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `barcode_submissions`
--
ALTER TABLE `barcode_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `company_incorporation`
--
ALTER TABLE `company_incorporation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `directors`
--
ALTER TABLE `directors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `document_submissions`
--
ALTER TABLE `document_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `drug_license_submissions`
--
ALTER TABLE `drug_license_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `gst_submissions`
--
ALTER TABLE `gst_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `leave_license_submissions`
--
ALTER TABLE `leave_license_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `mpcb_submission`
--
ALTER TABLE `mpcb_submission`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `nursing_submissions`
--
ALTER TABLE `nursing_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `partnership_submissions`
--
ALTER TABLE `partnership_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `shop_act_submissions`
--
ALTER TABLE `shop_act_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `trademark_submissions`
--
ALTER TABLE `trademark_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `udhyam_submissions`
--
ALTER TABLE `udhyam_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `user_documents`
--
ALTER TABLE `user_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `active_sessions`
--
ALTER TABLE `active_sessions`
  ADD CONSTRAINT `active_sessions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `admin_password_resets`
--
ALTER TABLE `admin_password_resets`
  ADD CONSTRAINT `admin_password_resets_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `barcode_submissions`
--
ALTER TABLE `barcode_submissions`
  ADD CONSTRAINT `barcode_submissions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `company_incorporation`
--
ALTER TABLE `company_incorporation`
  ADD CONSTRAINT `company_incorporation_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `contact_submissions`
--
ALTER TABLE `contact_submissions`
  ADD CONSTRAINT `contact_submissions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `directors`
--
ALTER TABLE `directors`
  ADD CONSTRAINT `directors_ibfk_1` FOREIGN KEY (`submission_id`) REFERENCES `partnership_submissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `document_submissions`
--
ALTER TABLE `document_submissions`
  ADD CONSTRAINT `document_submissions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `drug_license_submissions`
--
ALTER TABLE `drug_license_submissions`
  ADD CONSTRAINT `drug_license_submissions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `gst_submissions`
--
ALTER TABLE `gst_submissions`
  ADD CONSTRAINT `gst_submissions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `leave_license_submissions`
--
ALTER TABLE `leave_license_submissions`
  ADD CONSTRAINT `leave_license_submissions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `mpcb_submission`
--
ALTER TABLE `mpcb_submission`
  ADD CONSTRAINT `mpcb_submission_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `nursing_submissions`
--
ALTER TABLE `nursing_submissions`
  ADD CONSTRAINT `nursing_submissions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `partnership_submissions`
--
ALTER TABLE `partnership_submissions`
  ADD CONSTRAINT `partnership_submissions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `shop_act_submissions`
--
ALTER TABLE `shop_act_submissions`
  ADD CONSTRAINT `fk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `trademark_submissions`
--
ALTER TABLE `trademark_submissions`
  ADD CONSTRAINT `trademark_submissions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `udhyam_submissions`
--
ALTER TABLE `udhyam_submissions`
  ADD CONSTRAINT `udhyam_submissions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `user_documents`
--
ALTER TABLE `user_documents`
  ADD CONSTRAINT `user_documents_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
