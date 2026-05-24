-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 15, 2025 at 10:20 PM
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
-- Database: `hospital management system`
--
CREATE DATABASE IF NOT EXISTS `hospital management system` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `hospital management system`;

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `admin_id` bigint(15) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `address` text DEFAULT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`admin_id`, `first_name`, `last_name`, `email`, `phone_number`, `address`, `password`) VALUES
(2716, 'Rohit', 'Sharma', 'admin@example.com', '9876543210', '123 Admin Street, Mumbai', '$2y$10$yoYV2DjzGoX9KKstx.c2DeET9V3jt3sbettM94CONkaSlJbsoVC2y');

-- --------------------------------------------------------

--
-- Table structure for table `ambulances`
--

CREATE TABLE `ambulances` (
  `ambulance_id` varchar(8) NOT NULL,
  `car_number` int(11) NOT NULL,
  `vehicle_number` varchar(20) NOT NULL,
  `status` enum('available','dispatched','under_maintenance') DEFAULT 'available',
  `dispatch_address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ambulances`
--

INSERT INTO `ambulances` (`ambulance_id`, `car_number`, `vehicle_number`, `status`, `dispatch_address`, `created_at`, `updated_at`) VALUES
('am2F55A0', 2, 'UP32AB1235', 'available', NULL, '2025-04-14 00:01:21', '2025-06-15 19:12:15'),
('am97E82F', 8, 'WB32AB1234', 'under_maintenance', NULL, '2025-06-14 16:10:31', '2025-06-14 16:12:45'),
('amA81ADD', 5, 'UP32AB1238', 'available', NULL, '2025-04-14 00:01:32', '2025-04-14 00:01:32'),
('amC669FA', 4, 'UP32AB1237', 'under_maintenance', NULL, '2025-04-14 00:01:28', '2025-04-14 00:02:38'),
('amD69A2F', 3, 'UP32AB1236', 'dispatched', '16/1 Basanta Lal saha road', '2025-04-14 00:01:25', '2025-04-14 00:02:22'),
('amD96D9E', 1, 'UP32AB1234', 'dispatched', '42/1/1A NSC Bose Road', '2025-04-14 00:01:14', '2025-04-14 00:01:53'),
('amFADF0F', 7, 'UP32AB1240', 'under_maintenance', NULL, '2025-04-14 00:01:41', '2025-06-14 16:10:10'),
('amFB53CC', 6, 'UP32AB1239', 'available', NULL, '2025-04-14 00:01:35', '2025-04-14 00:01:35');

-- --------------------------------------------------------

--
-- Table structure for table `appointments`
--

CREATE TABLE `appointments` (
  `appointment_id` varchar(6) NOT NULL,
  `slot_id` varchar(6) NOT NULL,
  `patient_id` bigint(20) NOT NULL,
  `doctor_id` bigint(20) NOT NULL,
  `department_id` varchar(6) DEFAULT NULL,
  `appointment_date` date NOT NULL,
  `slot_time` time NOT NULL,
  `slot_number` int(11) NOT NULL,
  `type` enum('Physical','Online') DEFAULT 'Physical',
  `status` enum('Booked','Completed','Cancelled') DEFAULT 'Booked',
  `payment_id` varchar(255) DEFAULT NULL,
  `payment_status` varchar(50) DEFAULT NULL,
  `amount_paid` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointments`
--

INSERT INTO `appointments` (`appointment_id`, `slot_id`, `patient_id`, `doctor_id`, `department_id`, `appointment_date`, `slot_time`, `slot_number`, `type`, `status`, `payment_id`, `payment_status`, `amount_paid`) VALUES
('4EXM8B', 'VrUuRr', 999675812596, 100000000006, '69A878', '2025-06-22', '08:30:00', 4, 'Online', 'Booked', 'pay_QhWP15OHxXmPoY', 'paid', 50.00),
('4ROI6C', 'AvlyQD', 999675812596, 430256557256, 'F0779F', '2025-06-15', '07:30:00', 2, 'Physical', 'Cancelled', NULL, NULL, NULL),
('50IQY4', 'sjKQVE', 999675812596, 573384085262, '86AA71', '2025-06-21', '16:00:00', 3, 'Online', 'Booked', 'pay_Qh8g8E9Xpcfkzb', 'paid', 50.00),
('5N83QM', '2UrNML', 999675812596, 597981312506, '04CA03', '2025-06-15', '08:30:00', 4, 'Online', 'Cancelled', NULL, NULL, NULL),
('7LBPKE', '6jvsMF', 106957755446, 123503132034, '04CA03', '2025-06-14', '09:30:00', 6, 'Online', 'Completed', NULL, NULL, NULL),
('7ZHSUO', 'RSfc9C', 999675812596, 708515323510, '79548C', '2025-06-15', '10:30:00', 2, 'Physical', 'Completed', NULL, NULL, NULL),
('BDRYNX', 'C9lLRe', 999675812596, 123503132034, '04CA03', '2025-06-14', '08:00:00', 3, 'Online', 'Completed', NULL, NULL, NULL),
('I6ER0C', '6lG2pQ', 999675812596, 750338792215, 'F0779F', '2025-06-20', '13:00:00', 3, 'Online', 'Booked', 'pay_Qh3QTOGPnKX8C4', 'paid', 50.00),
('M7E54F', 'N7ytzc', 106957755446, 708515323510, '79548C', '2025-06-15', '10:00:00', 1, 'Physical', 'Completed', NULL, NULL, NULL),
('NTCHVK', '4cajDi', 106957755446, 331054411322, '69A878', '2025-06-15', '10:00:00', 1, 'Online', 'Booked', NULL, NULL, NULL),
('UKB78V', 'u33VL9', 999675812596, 750338792215, 'F0779F', '2025-06-20', '12:00:00', 1, 'Physical', 'Completed', 'pay_Qh2avfLqPysZ26', 'paid', 50.00);

-- --------------------------------------------------------

--
-- Table structure for table `beds`
--

CREATE TABLE `beds` (
  `bed_id` varchar(50) NOT NULL,
  `patient_id` bigint(20) NOT NULL,
  `bed_type` varchar(50) NOT NULL,
  `bed_number` int(11) NOT NULL,
  `floor` int(11) NOT NULL,
  `status` enum('Occupied','Available') DEFAULT 'Occupied',
  `assigned_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `beds`
--

INSERT INTO `beds` (`bed_id`, `patient_id`, `bed_type`, `bed_number`, `floor`, `status`, `assigned_at`) VALUES
('EM_3_301', 931714415625, 'Emergency Bed', 301, 3, 'Occupied', '2025-04-13 20:26:54'),
('IC_1_105', 999675812596, 'ICU Bed', 105, 1, 'Available', '2025-04-13 06:17:24'),
('IC_1_106', 437453660556, 'ICU Bed', 106, 1, 'Available', '2025-04-13 20:06:18'),
('IC_1_120', 999675812596, 'ICU Bed', 120, 1, 'Occupied', '2025-04-13 20:30:38'),
('NO_1_105', 825939753672, 'Normal Bed', 105, 1, 'Occupied', '2025-04-13 06:20:48'),
('NO_1_112', 106957755446, 'Normal Bed', 112, 1, 'Occupied', '2025-04-13 20:30:16'),
('NO_2_205', 556024148454, 'Normal Bed', 205, 2, 'Occupied', '2025-04-13 06:19:54'),
('NO_2_206', 267877193330, 'Normal Bed', 206, 2, 'Occupied', '2025-04-13 20:26:10'),
('NO_2_207', 527951174556, 'Normal Bed', 207, 2, 'Occupied', '2025-04-13 20:28:44'),
('NO_2_208', 804789421203, 'Normal Bed', 208, 2, 'Occupied', '2025-04-13 20:29:19');

-- --------------------------------------------------------

--
-- Table structure for table `billing`
--

CREATE TABLE `billing` (
  `billing_id` bigint(20) NOT NULL,
  `patient_id` bigint(20) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `details` text DEFAULT NULL,
  `billing_date` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `blood_inventory`
--

CREATE TABLE `blood_inventory` (
  `blood_id` varchar(6) NOT NULL,
  `blood_group` varchar(5) NOT NULL,
  `quantity` int(11) NOT NULL,
  `expiration_date` date NOT NULL,
  `status` enum('available','expired','unavailable') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blood_inventory`
--

INSERT INTO `blood_inventory` (`blood_id`, `blood_group`, `quantity`, `expiration_date`, `status`) VALUES
('BD123', 'A+', 5, '2025-06-30', 'available'),
('BD3244', 'AB+', 50, '2025-06-25', 'available'),
('BD3265', 'A-', 10, '2032-06-20', 'available'),
('BD3287', 'B+', 20, '2025-06-21', 'available'),
('BLD684', 'O+', 0, '2025-06-30', 'unavailable');

-- --------------------------------------------------------

--
-- Table structure for table `blood_requests`
--

CREATE TABLE `blood_requests` (
  `request_id` int(11) NOT NULL,
  `patient_id` bigint(20) NOT NULL,
  `blood_group` varchar(5) NOT NULL,
  `quantity` int(11) NOT NULL,
  `status` enum('pending','approved','rejected','fulfilled') DEFAULT 'pending',
  `request_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blood_requests`
--

INSERT INTO `blood_requests` (`request_id`, `patient_id`, `blood_group`, `quantity`, `status`, `request_date`) VALUES
(10, 804789421203, 'O+', 5, 'rejected', '2025-06-13 22:25:33'),
(14, 804789421203, 'A+', 5, 'fulfilled', '2025-06-13 23:54:44'),
(15, 106957755446, 'B+', 9, 'fulfilled', '2025-06-14 15:54:37'),
(16, 106957755446, 'B+', 100, 'pending', '2025-06-14 15:56:02'),
(17, 999675812596, 'O+', 5, 'approved', '2025-06-14 15:56:26');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `department_id` varchar(6) NOT NULL,
  `department_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`department_id`, `department_name`, `description`) VALUES
('04CA03', 'Cardiology', 'Specializes in diagnosis and treatment of heart and blood vessel disorders.'),
('2FDB91', 'Radiology', 'Uses imaging technologies like X-rays, MRI, and CT scans for diagnosis and treatment planning'),
('69A878', 'Dermatology', 'Focuses on skin, hair, and nail disorders and their treatments.'),
('79548C', 'Neurology', 'Focuses on disorders of the nervous system including the brain, spinal cord, and nerves.'),
('86AA71', 'Orthopedics', 'Deals with conditions involving the musculoskeletal system such as bones, joints, and muscles.'),
('970280', 'Emergency Medicine', 'Provides immediate care for acute illnesses and injuries requiring urgent attention'),
('B3753D', 'Psychiatry', 'Provides diagnosis, treatment, and prevention of mental, emotional, and behavioral disorders.'),
('B5B95E', 'Pediatrics', 'Provides medical care for infants, children, and adolescents.'),
('B9B724', 'Gynecology', 'Deals with female reproductive system health and disorders.'),
('F0779F', 'Oncology', 'Specializes in the diagnosis and treatment of cancer.');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `doctor_id` bigint(15) NOT NULL,
  `user_id` varchar(6) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `department_id` varchar(6) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`doctor_id`, `user_id`, `first_name`, `last_name`, `email`, `phone_number`, `department_id`, `profile_image`, `address`, `dob`, `gender`, `password`) VALUES
(100000000001, 'c10001', 'Rajeev', 'Pillai', 'rajeev.pillai@hospital.com', '9876543001', '04CA03', 'Sample_Doctor_photo.jpg', '12 Cardio Street, Mumbai', '1979-03-20', 'Male', '$2b$12$Q1caQz/15U6nA.kiGqalkOtQLJYo2d4GEICXt2UnmYQxUuZyq3EVi'),
(100000000002, 'c10002', 'Meena', 'Joshi', 'meena.joshi@hospital.com', '9876543002', '04CA03', 'Sample_Doctor_photo.jpg', '9 Heartland Ave, Pune', '1983-07-11', 'Female', '$2b$12$Q1caQz/15U6nA.kiGqalkOtQLJYo2d4GEICXt2UnmYQxUuZyq3EVi'),
(100000000003, 'r10001', 'Karan', 'Mehta', 'karan.mehta@hospital.com', '9876543003', '2FDB91', 'Sample_Doctor_photo.jpg', '22 Radiology Lane, Surat', '1980-02-01', 'Male', '$2b$12$Q1caQz/15U6nA.kiGqalkOtQLJYo2d4GEICXt2UnmYQxUuZyq3EVi'),
(100000000004, 'r10002', 'Sonal', 'Kapoor', 'sonal.kapoor@hospital.com', '9876543004', '2FDB91', 'Sample_Doctor_photo.jpg', '11 Imaging Park, Bhopal', '1986-10-09', 'Female', '$2b$12$Q1caQz/15U6nA.kiGqalkOtQLJYo2d4GEICXt2UnmYQxUuZyq3EVi'),
(100000000005, 'r10003', 'Tariq', 'Ansari', 'tariq.ansari@hospital.com', '9876543005', '2FDB91', 'Sample_Doctor_photo.jpg', '5 X-Ray Blvd, Kanpur', '1991-05-18', 'Male', '$2b$12$Q1caQz/15U6nA.kiGqalkOtQLJYo2d4GEICXt2UnmYQxUuZyq3EVi'),
(100000000006, 'd10001', 'Anjali', 'Mishra', 'anjali.mishra@hospital.com', '9876543006', '69A878', 'Sample_Doctor_photo.jpg', '44 Skin Blvd, Noida', '1987-06-06', 'Female', '$2b$12$Q1caQz/15U6nA.kiGqalkOtQLJYo2d4GEICXt2UnmYQxUuZyq3EVi'),
(100000000007, 'd10002', 'Rohit', 'Deshmukh', 'rohit.deshmukh@hospital.com', '9876543007', '69A878', 'Sample_Doctor_photo.jpg', '88 Skin Ave, Thane', '1992-08-14', 'Male', '$2b$12$Q1caQz/15U6nA.kiGqalkOtQLJYo2d4GEICXt2UnmYQxUuZyq3EVi'),
(100000000008, 'n10001', 'Vinay', 'Shukla', 'vinay.shukla@hospital.com', '9876543008', '79548C', 'Sample_Doctor_photo.jpg', '66 Neuro Path, Hyderabad', '1984-11-01', 'Male', '$2b$12$Q1caQz/15U6nA.kiGqalkOtQLJYo2d4GEICXt2UnmYQxUuZyq3EVi'),
(100000000009, 'n10002', 'Shraddha', 'Gopal', 'shraddha.gopal@hospital.com', '9876543009', '79548C', 'Sample_Doctor_photo.jpg', '33 Brain Health Lane, Indore', '1989-03-25', 'Female', '$2b$12$Q1caQz/15U6nA.kiGqalkOtQLJYo2d4GEICXt2UnmYQxUuZyq3EVi'),
(100000000010, 'p10001', 'Sameer', 'Naik', 'sameer.naik@hospital.com', '9876543010', 'B3753D', 'Sample_Doctor_photo.jpg', '4 Mental Health Rd, Patna', '1977-01-20', 'Male', '$2b$12$Q1caQz/15U6nA.kiGqalkOtQLJYo2d4GEICXt2UnmYQxUuZyq3EVi'),
(100000000011, 'p10002', 'Divya', 'Rathi', 'divya.rathi@hospital.com', '9876543011', 'B3753D', 'Sample_Doctor_photo.jpg', '7 Psychology Street, Nagpur', '1981-09-10', 'Female', '$2b$12$Q1caQz/15U6nA.kiGqalkOtQLJYo2d4GEICXt2UnmYQxUuZyq3EVi'),
(100000000012, 'g10001', 'Neha', 'Jain', 'neha.jain@hospital.com', '9876543012', 'B9B724', 'Sample_Doctor_photo.jpg', '11 Women Health Lane, Udaipur', '1980-04-14', 'Female', '$2b$12$Q1caQz/15U6nA.kiGqalkOtQLJYo2d4GEICXt2UnmYQxUuZyq3EVi'),
(100000000013, 'g10002', 'Rajani', 'Iyer', 'rajani.iyer@hospital.com', '9876543013', 'B9B724', 'Sample_Doctor_photo.jpg', '19 Care Avenue, Ranchi', '1985-12-01', 'Female', '$2b$12$Q1caQz/15U6nA.kiGqalkOtQLJYo2d4GEICXt2UnmYQxUuZyq3EVi'),
(100000000014, 'g10003', 'Rekha', 'Rao', 'rekha.rao@hospital.com', '9876543014', 'B9B724', 'Sample_Doctor_photo.jpg', '31 Motherhood Rd, Mysore', '1982-05-19', 'Female', '$2b$12$Q1caQz/15U6nA.kiGqalkOtQLJYo2d4GEICXt2UnmYQxUuZyq3EVi'),
(100000000015, 'g10004', 'Sudha', 'Bhatt', 'sudha.bhatt@hospital.com', '9876543015', 'B9B724', 'Sample_Doctor_photo.jpg', '47 Health Blvd, Vadodara', '1976-08-22', 'Female', '$2b$12$Q1caQz/15U6nA.kiGqalkOtQLJYo2d4GEICXt2UnmYQxUuZyq3EVi'),
(123503132034, 'ce066c', 'Arvind', 'Nair', 'arvind.nair@hospital.com', '9876543201', '04CA03', 'Doc1.jpg', '45 Heart Lane, Kochi', '1975-06-15', 'Male', '$2y$10$TTQ0GpGUj6UvosL2Qd/h1Oee4yTTPaVIH8GcodvvcmeXCxBGG7OR.'),
(331054411322, 'bb4266', 'Nidham', 'Rao', 'nidhi.rao@hospital.com', '9456123789', '69A878', 'Doc6.jpg', ' 23 Skin Health Lane, Bangalore', '1988-07-17', 'Male', '$2y$10$HRLmQywEjaR3K.dSQC5nZuGQs1UBaRK1y7mp.I387JPKnd88bAvKC'),
(371588343832, 'dfe07f', 'Pooja', 'Sharma', 'pooja.sharma@hospital.com', '9090901234', 'B5B95E', 'Doc4.jpg', '66 Little Care Ave, Jaipur', '1985-09-09', 'Female', '$2y$10$h3NpSudi4N1J7ezHb2Gzwu5eUDEgvJ2RvQ4v5g9BZ3mrN3w4.lKXi'),
(430256557256, '7e6155', 'Aman', 'Verma', 'aman.verma@hospital.com', '9345678912', 'F0779F', 'Doc5.jpg', '99 Cancer Wing Road, Chandigarh', '1978-12-28', 'Male', '$2y$10$teq1ZlAfxqROK/CoQtjUp.77AYq2qbNaCzbiT1yCCs0cCXpHetv5K'),
(573384085262, 'c1bec4', 'Rakesh', 'Kapoor', 'rakesh.kapoor@hospital.com', '9123456709', '86AA71', 'Doc3.jpg', '12 Bone Street, Delhi', '1970-03-04', 'Male', '$2y$10$wxq6DnzXoDe/1p6arq59ZeRt5vYH2VZlO8tvJ21Dk41rmap0uvKxq'),
(597981312506, 'b60927', 'Kavya', 'Menon', 'kavya.menon@hospital.com', '9812345670', '04CA03', 'staff1.jpg', '77 Women Care Blvd, Trivandrum', '1993-04-11', 'Female', '$2y$10$h0Cl7I38Yqm1k6z5Z3KeQOXjHmOD6xI/9R6dZ75KCk5QTsd.JZBz.'),
(708515323510, '701cce', 'Sneha', 'Iyer', 'sneha.iyer@hospital.com', '9988776655', '79548C', 'Doc2.jpg', '18 Brain Blvd, Pune', '1982-11-21', 'Female', '$2y$10$qm3ikaR.ut6oLyJ/fg4SYu0HaO.62Mp2RZt4M/GRzGJviIeCl6mFW'),
(750338792215, 'dddbde', 'Sidhama', 'Mehta', 'sidha.mehta@hospital.com', '9933445566', 'F0779F', 'staff2.jpg', ' 5 Mind Wellness Road, Ahmedabad', '1980-10-01', 'Female', '$2y$10$DBYOS.aExHmyJ2ZCguvHqeImfOOPnuOsNi9JBLNGgABwNBTi9coUW'),
(946360206262, '721d84', 'Deepika', 'Singh', 'deepika.singh@hospital.com', '9876065432', '2FDB91', 'staff3.jpg', '39 Imaging Hub, Lucknow', '1990-05-03', 'Female', '$2y$10$1O5hAqnq7g1/P5Aet3roAuph0Plkdp3hwkWm4qig.1cADGH.0iLBW');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_slots`
--

CREATE TABLE `doctor_slots` (
  `slot_id` varchar(6) NOT NULL,
  `doctor_id` bigint(20) NOT NULL,
  `slot_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `slot_number` int(11) DEFAULT NULL,
  `is_booked` int(11) DEFAULT 0,
  `parent_slot_id` varchar(6) DEFAULT NULL,
  `total_slots` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctor_slots`
--

INSERT INTO `doctor_slots` (`slot_id`, `doctor_id`, `slot_date`, `start_time`, `end_time`, `slot_number`, `is_booked`, `parent_slot_id`, `total_slots`) VALUES
('2UrNML', 597981312506, '2025-06-15', '08:30:00', '09:00:00', 4, 0, 'iT51Xt', NULL),
('3ale4K', 750338792215, '2025-06-20', '12:00:00', '14:00:00', NULL, 0, NULL, 4),
('4cajDi', 331054411322, '2025-06-15', '10:00:00', '10:30:00', 1, 1, 'iYIvwH', NULL),
('6jvsMF', 123503132034, '2025-06-14', '09:30:00', '10:00:00', 6, 1, 'movQSJ', NULL),
('6lG2pQ', 750338792215, '2025-06-20', '13:00:00', '13:30:00', 3, 1, '3ale4K', NULL),
('7ra1mt', 597981312506, '2025-06-15', '09:00:00', '09:30:00', 5, 0, 'iT51Xt', NULL),
('AvlyQD', 430256557256, '2025-06-15', '07:30:00', '08:00:00', 2, 0, 'mCsMeH', NULL),
('bfKU75', 331054411322, '2025-06-15', '11:30:00', '12:00:00', 4, 0, 'iYIvwH', NULL),
('C9lLRe', 123503132034, '2025-06-14', '08:00:00', '08:30:00', 3, 0, 'movQSJ', NULL),
('d4BKeF', 597981312506, '2025-06-15', '09:30:00', '10:00:00', 6, 0, 'iT51Xt', NULL),
('FpRJ84', 123503132034, '2025-06-14', '09:00:00', '09:30:00', 5, 0, 'movQSJ', NULL),
('gZoIWN', 331054411322, '2025-06-15', '10:30:00', '11:00:00', 2, 0, 'iYIvwH', NULL),
('hi4ezP', 573384085262, '2025-06-21', '15:30:00', '16:00:00', 2, 0, 'sLejmW', NULL),
('iN8AXu', 100000000006, '2025-06-22', '09:30:00', '10:00:00', 6, 0, 'UBlyid', NULL),
('iT51Xt', 597981312506, '2025-06-15', '07:00:00', '10:00:00', NULL, 0, NULL, 6),
('iYIvwH', 331054411322, '2025-06-15', '10:00:00', '12:00:00', NULL, 0, NULL, 4),
('jNCPjZ', 123503132034, '2025-06-14', '08:30:00', '09:00:00', 4, 0, 'movQSJ', NULL),
('mCsMeH', 430256557256, '2025-06-15', '07:00:00', '08:00:00', NULL, 0, NULL, 2),
('movQSJ', 123503132034, '2025-06-14', '07:00:00', '10:00:00', NULL, 0, NULL, 6),
('N7ytzc', 708515323510, '2025-06-15', '10:00:00', '10:30:00', 1, 0, 'tDNCUE', NULL),
('NkZ2Mm', 100000000006, '2025-06-22', '09:00:00', '09:30:00', 5, 0, 'UBlyid', NULL),
('OAg62F', 597981312506, '2025-06-15', '07:00:00', '07:30:00', 1, 0, 'iT51Xt', NULL),
('puK65g', 331054411322, '2025-06-15', '11:00:00', '11:30:00', 3, 0, 'iYIvwH', NULL),
('pVhJYw', 100000000006, '2025-06-22', '07:30:00', '08:00:00', 2, 0, 'UBlyid', NULL),
('q5kJhR', 100000000006, '2025-06-22', '08:00:00', '08:30:00', 3, 0, 'UBlyid', NULL),
('RSfc9C', 708515323510, '2025-06-15', '10:30:00', '11:00:00', 2, 0, 'tDNCUE', NULL),
('sJBqQH', 123503132034, '2025-06-14', '07:00:00', '07:30:00', 1, 0, 'movQSJ', NULL),
('sjKQVE', 573384085262, '2025-06-21', '16:00:00', '16:30:00', 3, 1, 'sLejmW', NULL),
('sLejmW', 573384085262, '2025-06-21', '15:00:00', '17:00:00', NULL, 0, NULL, 4),
('tDNCUE', 708515323510, '2025-06-15', '10:00:00', '11:00:00', NULL, 0, NULL, 2),
('u33VL9', 750338792215, '2025-06-20', '12:00:00', '12:30:00', 1, 0, '3ale4K', NULL),
('UBlyid', 100000000006, '2025-06-22', '07:00:00', '10:00:00', NULL, 0, NULL, 4),
('ugwYBm', 750338792215, '2025-06-20', '12:30:00', '13:00:00', 2, 0, '3ale4K', NULL),
('VrUuRr', 100000000006, '2025-06-22', '08:30:00', '09:00:00', 4, 1, 'UBlyid', NULL),
('VuAaXQ', 597981312506, '2025-06-15', '07:30:00', '08:00:00', 2, 0, 'iT51Xt', NULL),
('xtXDQb', 123503132034, '2025-06-14', '07:30:00', '08:00:00', 2, 0, 'movQSJ', NULL),
('xWaDKi', 573384085262, '2025-06-21', '15:00:00', '15:30:00', 1, 0, 'sLejmW', NULL),
('Xwd5sT', 750338792215, '2025-06-20', '13:30:00', '14:00:00', 4, 0, '3ale4K', NULL),
('xzgfIu', 573384085262, '2025-06-21', '16:30:00', '17:00:00', 4, 0, 'sLejmW', NULL),
('zpaoh2', 430256557256, '2025-06-15', '07:00:00', '07:30:00', 1, 0, 'mCsMeH', NULL),
('Zyw7w2', 597981312506, '2025-06-15', '08:00:00', '08:30:00', 3, 0, 'iT51Xt', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `medical_records`
--

CREATE TABLE `medical_records` (
  `record_id` bigint(20) NOT NULL,
  `patient_id` bigint(20) NOT NULL,
  `title` varchar(255) NOT NULL,
  `department_id` varchar(6) NOT NULL,
  `doctor_id` bigint(20) NOT NULL,
  `date_issued` date NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `record_type` enum('Prescription','Report','Test Result','Discharge Summary','Imaging Scan','Other') NOT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medical_records`
--

INSERT INTO `medical_records` (`record_id`, `patient_id`, `title`, `department_id`, `doctor_id`, `date_issued`, `file_path`, `record_type`, `uploaded_at`) VALUES
(1, 106957755446, 'Blood record', '04CA03', 123503132034, '2025-06-09', 'uploads/record_684705ab7b83b.pdf', 'Report', '2025-06-09 16:02:51'),
(2, 804789421203, 'ECG ', '69A878', 331054411322, '2025-06-10', 'uploads/record_68470a1410ec6.pdf', 'Test Result', '2025-06-09 16:21:40'),
(3, 999675812596, 'ECG', '86AA71', 573384085262, '2025-06-13', 'uploads/record_684be8eba7e31.pdf', 'Report', '2025-06-13 09:01:31'),
(4, 106957755446, 'Covid Test report', '04CA03', 123503132034, '2025-06-14', 'uploads/record_684d9d8305d9e.pdf', 'Report', '2025-06-14 16:04:19');

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `patient_id` bigint(12) NOT NULL,
  `user_id` varchar(6) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` text DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `city` varchar(100) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `blood_group` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`patient_id`, `user_id`, `first_name`, `last_name`, `phone_number`, `email`, `address`, `dob`, `gender`, `profile_image`, `password`, `city`, `country`, `blood_group`) VALUES
(106957755446, 'YtyQNx', 'Ayesha', 'Khan', '9876543210', 'ayesha.khan@example.com', '14 Rosewood Lane, Mumbai', '2004-02-12', 'Female', 'patient1.jpg', '$2y$10$yoYV2DjzGoX9KKstx.c2DeET9V3jt3sbettM94CONkaSlJbsoVC2y', 'Mumbai', 'India', 'O+'),
(267877193330, 'Trif2h', 'Neha', 'Sharma', '9812345678', 'neha.sharma@example.com', '88 Central Avenue, Pune', '1992-11-23', 'Female', 'patient2.jpg', '$2y$10$Eyj/5XfNN14BR4U9PhuiG.9/UqOXGQwz5TkZz.J2406SUuvQLmaq2', 'Pune', 'India', 'A+'),
(437453660556, '0aXDnN', 'Kavita', 'Iyer', '9765432109', 'kavita.iyer@example.com', '76 Ocean View, Kochi', '1997-06-27', 'Female', 'patient3.jpg', '$2y$10$Aa3kpnVvplWBvLTKMaqyduu8NWZYAemLGCB.ay0vbPbg3Gqwt06hu', 'Kochi', 'India', 'B+'),
(454641010541, 'KiyEw6', 'Swati', 'Nair', '9445678901', 'swati.nair@example.com', '5 Lotus Colony, Chennai', '1995-09-10', 'Male', 'patient4.jpg', '$2y$10$Brd5EAM7mfB9WwnJKgak7uELRtJTbI2kh/scgA9ZtBcul6d/8C9hO', 'Chennai', 'India', 'AB-'),
(527951174556, 'A2H9nL', 'Raj', 'Mehta', '9123456789', 'raj.mehta@example.com', '202 Green Park, Delhi', '1995-08-05', 'Male', 'patient5.jpg', '$2y$10$BWSpwVT1gLMQJlekp4fCW.hwpb28A.UTGn.d5EkgTAWlSn32BuKkq', 'Delhi', 'India', 'O-'),
(556024148454, 'ACLmyq', 'Arjun', 'Reddy', '9001234567', 'arjun.reddy@example.com', '45 Lakeview Road, Hyderabad', '1988-07-16', 'Male', 'patient6.jpg', '$2y$10$gnClSO4QUrNWVxQ0xnKqpeW.uv7z.B/gI5hYfUY6PSUrLqfSKVcBC', 'Hyderabad', 'India', 'A-'),
(804789421203, 'FvQN6p', 'Priya', 'Das', '9334567890', 'priya.das@example.com', '10 Park Street, Kolkata', '1991-04-30', 'Female', 'patient7.jpg', '$2y$10$OO/xf9ZmyHIjPOz8bIlYM.xls0a1u.slQkfiaLAuFMxI.xpmr63na', 'Kolkata', 'India', 'B-'),
(825939753672, 'TbUwgq', 'Rohit', 'Singh', '9100234567', 'rohit.singh@example.com', '32 Maple Drive, Bhopal', '1987-01-19', 'Male', 'patient8.jpg', '$2y$10$/U8j8.zjKcw8a5.cUAISpOhi00TlrWMaoq9i1VeCD6MFu4RtMJdk6', 'Bhopal', 'India', 'O+'),
(931714415625, 'MaWdE3', 'Manish', 'Verma', '9786543210', 'manish.verma@example.com', '17 Garden Estate, Jaipur', '1990-02-02', 'Male', 'patient9.jpg', '$2y$10$1.XpXB5uUuFwGpl69Wxt5eOapNR38KHZlg2xaaz6bv4/rMjrEwh1G', 'Jaipur', 'India', 'AB+'),
(999675812596, 'P123', 'Ankit', 'Chauhan', '9898989898', 'ankit.chauhan@example.com', '12 Sunrise Towers, Lucknow', '1989-12-14', 'Male', '684d8147c1ce4_patient10.jpg', '$2y$10$t9qVuUBuULLsMoMgl2uJ2ONF.BRtr44YJzculyX38vI2JNjRnVum2', 'Lucknow', 'India', 'A+');

-- --------------------------------------------------------

--
-- Table structure for table `patient_history`
--

CREATE TABLE `patient_history` (
  `history_id` bigint(20) NOT NULL,
  `patient_id` bigint(20) NOT NULL,
  `doctor_id` bigint(20) DEFAULT NULL,
  `disease` varchar(255) DEFAULT NULL,
  `admission_date` date DEFAULT NULL,
  `discharge_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient_history`
--

INSERT INTO `patient_history` (`history_id`, `patient_id`, `doctor_id`, `disease`, `admission_date`, `discharge_date`, `notes`) VALUES
(173429, 556024148454, 430256557256, 'Skin cancer', '2025-03-30', '0000-00-00', '--'),
(269588, 825939753672, 597981312506, 'Breathing Problem', '2025-04-02', '0000-00-00', '-'),
(386706, 437453660556, 597981312506, 'Lung Cancer', '2025-04-12', '0000-00-00', '--'),
(466649, 267877193330, 331054411322, 'Allergee', '2025-04-10', '0000-00-00', '-'),
(573244, 931714415625, 708515323510, 'Alzheimer\'s Disease', '2025-04-10', '0000-00-00', '-'),
(596947, 527951174556, 430256557256, 'Brain Cancer', '2025-04-01', '0000-00-00', ''),
(619833, 804789421203, 750338792215, 'Leukemias', '2025-04-05', '0000-00-00', ''),
(701105, 437453660556, 708515323510, 'Brain Tumour', '2025-04-12', '0000-00-00', '--'),
(829974, 106957755446, 123503132034, 'Heart Attack', '2025-04-13', '2025-06-13', '-'),
(983324, 999675812596, 597981312506, 'Cardiomyopathy', '2025-04-08', '2025-06-14', 'Patient dead');

-- --------------------------------------------------------

--
-- Table structure for table `staffs`
--

CREATE TABLE `staffs` (
  `staff_id` bigint(15) NOT NULL,
  `user_id` varchar(6) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `address` text DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `gender` enum('Male','Female','Other') DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `staff_department_id` varchar(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staffs`
--

INSERT INTO `staffs` (`staff_id`, `user_id`, `first_name`, `last_name`, `email`, `phone_number`, `address`, `dob`, `gender`, `password`, `staff_department_id`) VALUES
(259317582256, 'S123', 'Zoya', 'Khan', 'zoya.khan21@lifespan.org', '+91 79938 22278', '36, Garden View, Lucknow, UP', '1989-03-17', 'Female', '$2y$10$6oiilI9khkzfaR/620Pw/exB0yo0gr3PafuaTa3oGU57UqsCy42qi', 'f6aa11'),
(537877276787, '39742a', 'Aarav', 'Shetty', 'aarav.shetty02@medcare.in', '+91 98124 44109', '98, Sector 7, HSR Layout, Bengaluru', '1992-08-02', 'Male', '$2y$10$ChPq7hr9CE15DG23eREKKO8ecjYGgSz1nNsiyKjbEVKST0EqXbE4S', '8f1904'),
(686168050925, '45693e', 'Priya', 'Priya', 'priya.mehra87@healthlink.in', '+91 93845 28714', '14, Lakeview Enclave, Pune, Maharashtra', '1987-11-23', 'Female', '$2y$10$n5ijArarIC7IvGON2TesbOr4F8.wbDwRKRhPH5PWU8YMhQpNEKx1K', '37dcac');

-- --------------------------------------------------------

--
-- Table structure for table `staff_departments`
--

CREATE TABLE `staff_departments` (
  `department_id` varchar(6) NOT NULL,
  `department_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff_departments`
--

INSERT INTO `staff_departments` (`department_id`, `department_name`) VALUES
('37dcac', 'Discharge Desk'),
('8f1904', 'Reception'),
('a861ca', 'Nursing'),
('b37327', 'Pharmacy'),
('df9852', 'OPD Support'),
('f6aa11', 'Medical Records');

-- --------------------------------------------------------

--
-- Table structure for table `total_beds`
--

CREATE TABLE `total_beds` (
  `department_id` varchar(6) NOT NULL,
  `total_beds` int(11) NOT NULL,
  `available_beds` int(11) NOT NULL,
  `bed_type` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `total_beds`
--

INSERT INTO `total_beds` (`department_id`, `total_beds`, `available_beds`, `bed_type`) VALUES
('04CA03', 20, 12, 'ICU Bed'),
('04CA03', 50, 34, 'Normal Bed'),
('69A878', 60, 39, 'Normal Bed'),
('970280', 60, 44, 'Emergency Bed'),
('B5B95E', 50, 39, 'Normal Bed'),
('B9B724', 10, 2, 'Normal Bed'),
('F0779F', 10, 2, 'Normal Bed');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` varchar(6) NOT NULL,
  `patient_id` bigint(15) DEFAULT NULL,
  `doctor_id` bigint(15) DEFAULT NULL,
  `admin_id` bigint(15) DEFAULT NULL,
  `staff_id` bigint(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `patient_id`, `doctor_id`, `admin_id`, `staff_id`) VALUES
('04qojg', 485939001745, NULL, NULL, NULL),
('0aXDnN', 437453660556, NULL, NULL, NULL),
('1e7lV8', NULL, NULL, NULL, NULL),
('39742a', NULL, NULL, NULL, 537877276787),
('45693e', NULL, NULL, NULL, 686168050925),
('701cce', NULL, 708515323510, NULL, NULL),
('721d84', NULL, 946360206262, NULL, NULL),
('7e6155', NULL, 430256557256, NULL, NULL),
('9dgUSH', 255913076332, NULL, NULL, NULL),
('A2H9nL', 527951174556, NULL, NULL, NULL),
('ACLmyq', 556024148454, NULL, NULL, NULL),
('AtF8Ta', NULL, NULL, NULL, NULL),
('b60927', NULL, 597981312506, NULL, NULL),
('bb4266', NULL, 331054411322, NULL, NULL),
('c10001', NULL, 100000000001, NULL, NULL),
('c10002', NULL, 100000000002, NULL, NULL),
('c1bec4', NULL, 573384085262, NULL, NULL),
('ce066c', NULL, 123503132034, NULL, NULL),
('d10001', NULL, 100000000006, NULL, NULL),
('d10002', NULL, 100000000007, NULL, NULL),
('dddbde', NULL, 750338792215, NULL, NULL),
('dfe07f', NULL, 371588343832, NULL, NULL),
('ErLBte', 291461490830, NULL, NULL, NULL),
('FvQN6p', 804789421203, NULL, NULL, NULL),
('g10001', NULL, 100000000012, NULL, NULL),
('g10002', NULL, 100000000013, NULL, NULL),
('g10003', NULL, 100000000014, NULL, NULL),
('g10004', NULL, 100000000015, NULL, NULL),
('KiyEw6', 454641010541, NULL, NULL, NULL),
('MaWdE3', 931714415625, NULL, NULL, NULL),
('n10001', NULL, 100000000008, NULL, NULL),
('n10002', NULL, 100000000009, NULL, NULL),
('p10001', NULL, 100000000010, NULL, NULL),
('p10002', NULL, 100000000011, NULL, NULL),
('P123', 999675812596, NULL, NULL, NULL),
('r10001', NULL, 100000000003, NULL, NULL),
('r10002', NULL, 100000000004, NULL, NULL),
('r10003', NULL, 100000000005, NULL, NULL),
('S123', NULL, NULL, NULL, 259317582256),
('TbUwgq', 825939753672, NULL, NULL, NULL),
('Trif2h', 267877193330, NULL, NULL, NULL),
('YtyQNx', 106957755446, NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `ambulances`
--
ALTER TABLE `ambulances`
  ADD PRIMARY KEY (`ambulance_id`),
  ADD UNIQUE KEY `vehicle_number` (`vehicle_number`),
  ADD UNIQUE KEY `vehicle_number_2` (`vehicle_number`),
  ADD UNIQUE KEY `car_number` (`car_number`);

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`appointment_id`),
  ADD KEY `slot_id` (`slot_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`),
  ADD KEY `department_id` (`department_id`);

--
-- Indexes for table `beds`
--
ALTER TABLE `beds`
  ADD PRIMARY KEY (`bed_id`),
  ADD KEY `fk_patient_beds` (`patient_id`);

--
-- Indexes for table `billing`
--
ALTER TABLE `billing`
  ADD PRIMARY KEY (`billing_id`),
  ADD KEY `patient_id` (`patient_id`);

--
-- Indexes for table `blood_inventory`
--
ALTER TABLE `blood_inventory`
  ADD PRIMARY KEY (`blood_id`);

--
-- Indexes for table `blood_requests`
--
ALTER TABLE `blood_requests`
  ADD PRIMARY KEY (`request_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`department_id`),
  ADD UNIQUE KEY `department_name` (`department_name`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`doctor_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `doctors_ibfk_2` (`department_id`);

--
-- Indexes for table `doctor_slots`
--
ALTER TABLE `doctor_slots`
  ADD PRIMARY KEY (`slot_id`),
  ADD KEY `doctor_id` (`doctor_id`),
  ADD KEY `fk_parent_slot` (`parent_slot_id`);

--
-- Indexes for table `medical_records`
--
ALTER TABLE `medical_records`
  ADD PRIMARY KEY (`record_id`),
  ADD KEY `fk_medical_patient` (`patient_id`),
  ADD KEY `fk_medical_doctor` (`doctor_id`),
  ADD KEY `fk_medical_department` (`department_id`);

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`patient_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `patient_id` (`patient_id`),
  ADD KEY `patients_ibfk_1` (`user_id`);

--
-- Indexes for table `patient_history`
--
ALTER TABLE `patient_history`
  ADD PRIMARY KEY (`history_id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `staffs`
--
ALTER TABLE `staffs`
  ADD PRIMARY KEY (`staff_id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `staff_department_id` (`staff_department_id`);

--
-- Indexes for table `staff_departments`
--
ALTER TABLE `staff_departments`
  ADD PRIMARY KEY (`department_id`);

--
-- Indexes for table `total_beds`
--
ALTER TABLE `total_beds`
  ADD PRIMARY KEY (`department_id`,`bed_type`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `patient_id` (`patient_id`),
  ADD UNIQUE KEY `doctor_id` (`doctor_id`),
  ADD KEY `fk_admin_id` (`admin_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `admin_id` bigint(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=123458;

--
-- AUTO_INCREMENT for table `billing`
--
ALTER TABLE `billing`
  MODIFY `billing_id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `blood_requests`
--
ALTER TABLE `blood_requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `medical_records`
--
ALTER TABLE `medical_records`
  MODIFY `record_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `patient_history`
--
ALTER TABLE `patient_history`
  MODIFY `history_id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=983325;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`slot_id`) REFERENCES `doctor_slots` (`slot_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_3` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`doctor_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `appointments_ibfk_4` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`) ON DELETE SET NULL;

--
-- Constraints for table `beds`
--
ALTER TABLE `beds`
  ADD CONSTRAINT `fk_patient_beds` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`) ON DELETE CASCADE;

--
-- Constraints for table `billing`
--
ALTER TABLE `billing`
  ADD CONSTRAINT `billing_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`);

--
-- Constraints for table `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `doctors_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `doctors_ibfk_2` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `doctor_slots`
--
ALTER TABLE `doctor_slots`
  ADD CONSTRAINT `fk_parent_slot` FOREIGN KEY (`parent_slot_id`) REFERENCES `doctor_slots` (`slot_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `medical_records`
--
ALTER TABLE `medical_records`
  ADD CONSTRAINT `fk_medical_department` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_medical_doctor` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`doctor_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_medical_patient` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`) ON DELETE CASCADE;

--
-- Constraints for table `patients`
--
ALTER TABLE `patients`
  ADD CONSTRAINT `patients_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `patient_history`
--
ALTER TABLE `patient_history`
  ADD CONSTRAINT `patient_history_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `patient_history_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`doctor_id`) ON DELETE SET NULL;

--
-- Constraints for table `staffs`
--
ALTER TABLE `staffs`
  ADD CONSTRAINT `staffs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `staffs_ibfk_2` FOREIGN KEY (`staff_department_id`) REFERENCES `staff_departments` (`department_id`) ON DELETE CASCADE;

--
-- Constraints for table `total_beds`
--
ALTER TABLE `total_beds`
  ADD CONSTRAINT `total_beds_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `fk_admin_id` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`admin_id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
