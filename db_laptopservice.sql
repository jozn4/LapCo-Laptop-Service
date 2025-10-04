-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 04, 2025 at 05:00 PM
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
-- Database: `db_laptopservice`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_customer`
--

CREATE TABLE `tbl_customer` (
  `cus_id` int(11) NOT NULL,
  `cus_name` varchar(50) NOT NULL,
  `cus_address` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `reg_date` date NOT NULL,
  `cus_phone` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_customer`
--

INSERT INTO `tbl_customer` (`cus_id`, `cus_name`, `cus_address`, `username`, `email`, `password`, `reg_date`, `cus_phone`) VALUES
(1, 'werty', '', 'asdf', 'wsa@gmail.com', '96532', '2025-08-11', 78542164512),
(2, 'esdrtfgy', '', 'sdfghj', 'huy@gmail.com', 'asdfghjkl;.', '2025-08-11', 7845613),
(3, 'sdf', '', 'dfd', 'sdfgh@gmail.com', 'asdfg', '2025-08-11', 45679876542),
(4, 'sdfghj', 'dfghdfg', 'dfgh', 'asdfg@gmail.com', 'sdfgh', '2025-08-11', 234567809876),
(5, 'afiysn', 'vadakkedath', 'afiyan', 'afiyan@gmail.com', 'afiyan', '2025-08-24', 2356897412),
(6, 'joy', 'Thodupuzha', 'joy', 'josnag481@gmail.com', 'joy123', '2025-09-29', 4535464546);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_district`
--

CREATE TABLE `tbl_district` (
  `district_id` int(11) NOT NULL,
  `district_name` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_district`
--

INSERT INTO `tbl_district` (`district_id`, `district_name`) VALUES
(1, 'Ernakulam'),
(3, 'IDUKKI'),
(4, 'KOTTAYAM'),
(5, 'MALAPURAM'),
(7, 'Kollam');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_location`
--

CREATE TABLE `tbl_location` (
  `location_id` int(11) NOT NULL,
  `location_name` varchar(30) NOT NULL,
  `district_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_location`
--

INSERT INTO `tbl_location` (`location_id`, `location_name`, `district_id`) VALUES
(1, 'Muvattupuzha', 1),
(2, 'Anikadu', 1),
(3, 'thodupuzha', 3),
(4, 'adimali', 3),
(5, 'kothamangalam', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_model`
--

CREATE TABLE `tbl_model` (
  `model_id` int(11) NOT NULL,
  `model_name` varchar(100) NOT NULL,
  `company_id` int(11) NOT NULL,
  `model_description` varchar(300) NOT NULL,
  `img` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_model`
--

INSERT INTO `tbl_model` (`model_id`, `model_name`, `company_id`, `model_description`, `img`) VALUES
(1, 'hp', 17, 'aklaskdkkdo', ''),
(2, 'Asus', 17, 'trtfg', ''),
(3, 'VICTUS', 18, 'The HP Victus is a line of gaming laptops known for offering a balance of performance and affordability. They typically feature 15.6-inch or 16.1-inch displays, with options for both Intel and AMD processors', ''),
(4, 'LOQ', 20, 'The Lenovo LOQ is a line of gaming laptops designed for budget-conscious gamers, offering a balance of performance and features.', ''),
(6, 'assuds', 21, 'bbbb', ''),
(7, 'jjj', 18, 'kkk', ''),
(8, 'hhhh', 20, 'hhhh', ''),
(9, 'nbnbb', 20, 'uuu', '511211-wallpaper-abstract-nature-8k-os.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_payment`
--

CREATE TABLE `tbl_payment` (
  `payment_id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `amount` varchar(100) NOT NULL,
  `status` varchar(100) NOT NULL,
  `admin_commision` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_payment`
--

INSERT INTO `tbl_payment` (`payment_id`, `request_id`, `date`, `amount`, `status`, `admin_commision`) VALUES
(3, 9, '2025-09-22', '1000', 'paid', 30),
(4, 11, '2025-09-25', '400', 'paid', 10),
(5, 13, '2025-09-25', '500', 'paid', 20),
(6, 14, '2025-09-25', '600', 'paid', 10),
(7, 15, '2025-09-30', '970', 'paid', 30),
(8, 16, '2025-09-30', '19400', 'paid', 600);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_paymentplan`
--

CREATE TABLE `tbl_paymentplan` (
  `payid` int(11) NOT NULL,
  `pid` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `status` varchar(30) NOT NULL,
  `renewvaldate` date NOT NULL,
  `regdate` date NOT NULL,
  `servicecenter_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_paymentplan`
--

INSERT INTO `tbl_paymentplan` (`payid`, `pid`, `amount`, `status`, `renewvaldate`, `regdate`, `servicecenter_id`) VALUES
(10, 1, 1000, 'paid', '2026-09-29', '2025-09-29', 6),
(11, 3, 500, 'paid', '2025-12-28', '2025-09-29', 2),
(12, 1, 1000, 'paid', '2026-09-29', '2025-09-29', 4);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_plan`
--

CREATE TABLE `tbl_plan` (
  `pid` int(11) NOT NULL,
  `plan_name` varchar(30) NOT NULL,
  `amount` int(11) NOT NULL,
  `duration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_plan`
--

INSERT INTO `tbl_plan` (`pid`, `plan_name`, `amount`, `duration`) VALUES
(1, 'YEAR', 1000, 365),
(3, 'MONTHLY', 500, 90);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_request`
--

CREATE TABLE `tbl_request` (
  `request_id` int(11) NOT NULL,
  `cus_id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `reason` varchar(400) NOT NULL,
  `reg_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `amount` int(11) DEFAULT NULL,
  `status` varchar(100) NOT NULL,
  `servicecenter_id` int(11) NOT NULL,
  `model_id` int(11) NOT NULL,
  `tid` int(11) NOT NULL,
  `service_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_request`
--

INSERT INTO `tbl_request` (`request_id`, `cus_id`, `company_id`, `reason`, `reg_date`, `return_date`, `amount`, `status`, `servicecenter_id`, `model_id`, `tid`, `service_id`) VALUES
(9, 5, 18, 'sss', '2025-09-12', '2025-10-10', 1000, 'paid', 4, 3, 11, 8),
(10, 5, 18, 'ddddddd', '2025-09-12', '0000-00-00', 0, 'assigned', 4, 7, 11, 9),
(11, 5, 20, 'www', '2025-09-12', '2025-10-01', 400, 'paid', 5, 4, 19, 3),
(12, 5, 20, 'fghjk', '2025-09-12', '0000-00-00', 0, 'assigned', 4, 9, 11, 7),
(13, 5, 21, 'mt', '2025-09-25', '2025-10-04', 500, 'paid', 4, 6, 11, 7),
(14, 5, 18, 'asdfghjklnnnnnnew', '2025-09-25', '2025-10-09', 600, 'paid', 4, 3, 11, 8),
(15, 6, 18, 'update', '2025-09-30', '2025-10-01', 1000, 'paid', 4, 3, 11, 8),
(16, 6, 18, 'ffff', '2025-09-30', '2025-10-01', 20000, 'paid', 10, 3, 20, 9);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_service`
--

CREATE TABLE `tbl_service` (
  `service_id` int(11) NOT NULL,
  `company_id` int(11) NOT NULL,
  `model_id` int(11) NOT NULL,
  `description` varchar(2000) NOT NULL,
  `servicecenter_id` int(11) NOT NULL,
  `servicename` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_service`
--

INSERT INTO `tbl_service` (`service_id`, `company_id`, `model_id`, `description`, `servicecenter_id`, `servicename`) VALUES
(3, 18, 3, 'Our Laptop Service Center offers reliable and professional repair solutions for all major brands including Dell, HP, Lenovo, Acer, Asus, and Apple. From screen and keyboard replacement to motherboard repair, battery upgrades, software installation, and data recovery, we provide complete care for your device. With skilled technicians, genuine spare parts, and quick turnaround service, we ensure your laptop runs smoothly and efficiently—all at affordable prices with guaranteed customer satisfaction.', 5, 'Laptop service111'),
(6, 20, 8, 'Our Laptop Service Center offers reliable and professional repair solutions for all major brands including Dell, HP, Lenovo, Acer, Asus, and Apple. From screen and keyboard replacement to motherboard repair, battery upgrades, software installation, and data recovery, we provide complete care for your device. With skilled technicians, genuine spare parts, and quick turnaround service, we ensure your laptop runs smoothly and efficiently—all at affordable prices with guaranteed customer satisfaction.', 4, 'Brilleant'),
(7, 21, 6, 'Our Laptop Service Center offers reliable and professional repair solutions for all major brands including Dell, HP, Lenovo, Acer, Asus, and Apple. From screen and keyboard replacement to motherboard repair, battery upgrades, software installation, and data recovery, we provide complete care for your device. With skilled technicians, genuine spare parts, and quick turnaround service, we ensure your laptop runs smoothly and efficiently—all at affordable prices with guaranteed customer satisfaction.', 4, 'fast service'),
(8, 18, 3, 'Our Laptop Service Center offers reliable and professional repair solutions for all major brands including Dell, HP, Lenovo, Acer, Asus, and Apple. From screen and keyboard replacement to motherboard repair, battery upgrades, software installation, and data recovery, we provide complete care for your device. With skilled technicians, genuine spare parts, and quick turnaround service, we ensure your laptop runs smoothly and efficiently—all at affordable prices with guaranteed customer satisfaction.', 4, 'Latest updation'),
(9, 18, 3, 'Fast Service ', 10, 'Elegant Service');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_servicecenter`
--

CREATE TABLE `tbl_servicecenter` (
  `servicecenter_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `image` varchar(300) NOT NULL,
  `email` varchar(200) NOT NULL,
  `phone` bigint(20) NOT NULL,
  `id_proof` varchar(300) NOT NULL,
  `reg_date` date NOT NULL,
  `district_id` int(11) NOT NULL,
  `location_id` int(11) NOT NULL,
  `status` varchar(300) NOT NULL,
  `username` varchar(200) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_servicecenter`
--

INSERT INTO `tbl_servicecenter` (`servicecenter_id`, `name`, `image`, `email`, `phone`, `id_proof`, `reg_date`, `district_id`, `location_id`, `status`, `username`, `password`) VALUES
(2, 'TechCare Service Hub', 'lap.jpeg', 'jo@gmail.com', 3456789876543, '511211-wallpaper-abstract-nature-8k-os.jpg', '2025-09-01', 1, 1, 'accepted', 'tech', 'tech'),
(3, 'QuickFix Electronics Center', 'lap.jpeg', 'df@gmail.com', 4567898765, '511211-wallpaper-abstract-nature-8k-os.jpg', '2025-09-03', 1, 2, 'pending', 'center', '1234'),
(4, 'SmartServe Solutions', 'lap.jpeg', 'anu@gmail.com', 45675678567, 'mac.jpg', '2025-08-11', 1, 1, 'accepted', 'smart', 'smart'),
(5, 'ProCare Laptop & Mobile Service', 'lap.jpeg', 'afiyan@gmail.com', 8965234175, 'client-img.png', '2025-08-19', 3, 3, 'accepted', 'laptop', 'laptop'),
(6, 'Lapset', '1759212051_sc.jpeg', 'josnag481@gmail.com', 63736373637, 'WhatsApp Image 2025-09-18 at 11.56.32_6f4b32f4.jpg', '2025-09-29', 1, 5, 'accepted', 'lapset', 'lapset123'),
(7, 'lapcorner', '1759212051_sc.jpeg', 'josnag481@gmail.com', 8129483112, '511211-wallpaper-abstract-nature-8k-os.jpg', '2025-09-29', 1, 1, 'accepted', 'lapcorner', 'lap12345'),
(8, 'LapTech', '1759212051_sc.jpeg', 'josnag481@gmail.com', 7354673836, 'Screenshot 2025-02-28 062520.png', '2025-09-30', 1, 2, 'pending', 'laptech', 'lap@11'),
(9, 'Top10', 'OIP.jpeg', 'josnag481@gmail.com', 7354673836, 'OIP (1).jpeg', '2025-09-30', 1, 1, 'pending', 'top10', 'top@1'),
(10, 'Tech10', '1759212051_sc.jpeg', 'josnag481@gmail.com', 7354673836, '1759212051_sc1.jpeg', '2025-09-30', 1, 5, 'accepted', 'techy', 'techy@1');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_technician`
--

CREATE TABLE `tbl_technician` (
  `tid` int(11) NOT NULL,
  `tname` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `servicecenter_id` int(11) NOT NULL,
  `district_id` int(11) NOT NULL,
  `location_id` int(11) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `img` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_technician`
--

INSERT INTO `tbl_technician` (`tid`, `tname`, `username`, `password`, `servicecenter_id`, `district_id`, `location_id`, `phone`, `img`) VALUES
(10, 'Ram', 'ram', 'ram', 4, 3, 3, '2345678567', 'team-img2.png'),
(11, 'Ancy', 'ancy', 'ancy', 4, 3, 4, '8129465467', 'client-img1.png'),
(19, 'alan', 'alan', 'alan', 5, 3, 3, '2356897412', 'client-img1.png'),
(20, 'Jesnaa', 'jesna', 'john', 10, 0, 0, '8129483112', 'WhatsApp Image 2025-09-28 at 11.50.04_6f901f10.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `tb_admin`
--

CREATE TABLE `tb_admin` (
  `userid` int(11) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_admin`
--

INSERT INTO `tb_admin` (`userid`, `username`, `password`) VALUES
(1, 'admin@gmail.com', '123456');

-- --------------------------------------------------------

--
-- Table structure for table `tb_company`
--

CREATE TABLE `tb_company` (
  `company_id` int(11) NOT NULL,
  `company_name` varchar(30) NOT NULL,
  `logo` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_company`
--

INSERT INTO `tb_company` (`company_id`, `company_name`, `logo`) VALUES
(18, 'HP', 'hp-logo.png'),
(19, 'MAC BOOK', 'mac.jpg'),
(20, 'LENOV0', 'lenovo.jpg'),
(21, 'ASUS1', 'asus.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_customer`
--
ALTER TABLE `tbl_customer`
  ADD PRIMARY KEY (`cus_id`);

--
-- Indexes for table `tbl_district`
--
ALTER TABLE `tbl_district`
  ADD PRIMARY KEY (`district_id`);

--
-- Indexes for table `tbl_location`
--
ALTER TABLE `tbl_location`
  ADD PRIMARY KEY (`location_id`);

--
-- Indexes for table `tbl_model`
--
ALTER TABLE `tbl_model`
  ADD PRIMARY KEY (`model_id`);

--
-- Indexes for table `tbl_payment`
--
ALTER TABLE `tbl_payment`
  ADD PRIMARY KEY (`payment_id`);

--
-- Indexes for table `tbl_paymentplan`
--
ALTER TABLE `tbl_paymentplan`
  ADD PRIMARY KEY (`payid`);

--
-- Indexes for table `tbl_plan`
--
ALTER TABLE `tbl_plan`
  ADD PRIMARY KEY (`pid`);

--
-- Indexes for table `tbl_request`
--
ALTER TABLE `tbl_request`
  ADD PRIMARY KEY (`request_id`);

--
-- Indexes for table `tbl_service`
--
ALTER TABLE `tbl_service`
  ADD PRIMARY KEY (`service_id`);

--
-- Indexes for table `tbl_servicecenter`
--
ALTER TABLE `tbl_servicecenter`
  ADD PRIMARY KEY (`servicecenter_id`);

--
-- Indexes for table `tbl_technician`
--
ALTER TABLE `tbl_technician`
  ADD PRIMARY KEY (`tid`);

--
-- Indexes for table `tb_company`
--
ALTER TABLE `tb_company`
  ADD PRIMARY KEY (`company_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_customer`
--
ALTER TABLE `tbl_customer`
  MODIFY `cus_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_district`
--
ALTER TABLE `tbl_district`
  MODIFY `district_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_location`
--
ALTER TABLE `tbl_location`
  MODIFY `location_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `tbl_model`
--
ALTER TABLE `tbl_model`
  MODIFY `model_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_payment`
--
ALTER TABLE `tbl_payment`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tbl_paymentplan`
--
ALTER TABLE `tbl_paymentplan`
  MODIFY `payid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbl_plan`
--
ALTER TABLE `tbl_plan`
  MODIFY `pid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_request`
--
ALTER TABLE `tbl_request`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_service`
--
ALTER TABLE `tbl_service`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tbl_servicecenter`
--
ALTER TABLE `tbl_servicecenter`
  MODIFY `servicecenter_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_technician`
--
ALTER TABLE `tbl_technician`
  MODIFY `tid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `tb_company`
--
ALTER TABLE `tb_company`
  MODIFY `company_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
