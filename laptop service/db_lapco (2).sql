-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Aug 07, 2025 at 06:53 AM
-- Server version: 9.1.0
-- PHP Version: 8.3.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_lapco`
--

-- --------------------------------------------------------

--
-- Table structure for table `tbl_district`
--

DROP TABLE IF EXISTS `tbl_district`;
CREATE TABLE IF NOT EXISTS `tbl_district` (
  `district_id` int NOT NULL AUTO_INCREMENT,
  `district_name` varchar(30) NOT NULL,
  PRIMARY KEY (`district_id`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_district`
--

INSERT INTO `tbl_district` (`district_id`, `district_name`) VALUES
(1, 'Ernakulam'),
(3, 'IDUKKI'),
(4, 'KOTTAYAM'),
(5, 'MALAPURAM'),
(6, 'tvm'),
(7, 'Kollam');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_location`
--

DROP TABLE IF EXISTS `tbl_location`;
CREATE TABLE IF NOT EXISTS `tbl_location` (
  `location_id` int NOT NULL AUTO_INCREMENT,
  `location_name` varchar(30) NOT NULL,
  `district_id` int NOT NULL,
  PRIMARY KEY (`location_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tbl_location`
--

INSERT INTO `tbl_location` (`location_id`, `location_name`, `district_id`) VALUES
(1, 'Muvattupuzha', 1),
(2, 'Anikadu', 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_model`
--

DROP TABLE IF EXISTS `tbl_model`;
CREATE TABLE IF NOT EXISTS `tbl_model` (
  `model_id` int NOT NULL AUTO_INCREMENT,
  `model_name` varchar(100) NOT NULL,
  `company_id` int NOT NULL,
  `model_description` varchar(300) NOT NULL,
  `img` varchar(500) NOT NULL,
  PRIMARY KEY (`model_id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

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
-- Table structure for table `tbl_servicecenter`
--

DROP TABLE IF EXISTS `tbl_servicecenter`;
CREATE TABLE IF NOT EXISTS `tbl_servicecenter` (
  `servicecenter_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `image` varchar(300) NOT NULL,
  `email` varchar(200) NOT NULL,
  `phone` bigint NOT NULL,
  `id_proof` varchar(300) NOT NULL,
  `reg_date` date NOT NULL,
  `district_id` int NOT NULL,
  `location_id` int NOT NULL,
  `status` varchar(300) NOT NULL,
  `username` varchar(200) NOT NULL,
  `password` varchar(100) NOT NULL,
  PRIMARY KEY (`servicecenter_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tb_admin`
--

DROP TABLE IF EXISTS `tb_admin`;
CREATE TABLE IF NOT EXISTS `tb_admin` (
  `userid` int NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(30) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_admin`
--

INSERT INTO `tb_admin` (`userid`, `username`, `password`) VALUES
(1, 'admin@gmail.com', '123456');

-- --------------------------------------------------------

--
-- Table structure for table `tb_company`
--

DROP TABLE IF EXISTS `tb_company`;
CREATE TABLE IF NOT EXISTS `tb_company` (
  `company_id` int NOT NULL AUTO_INCREMENT,
  `company_name` varchar(30) NOT NULL,
  `logo` varchar(500) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  PRIMARY KEY (`company_id`)
) ENGINE=MyISAM AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tb_company`
--

INSERT INTO `tb_company` (`company_id`, `company_name`, `logo`) VALUES
(19, 'MAC BOOK', 'mac.jpg'),
(18, 'HP', 'hp-logo.png'),
(20, 'LENOV0', 'lenovo.jpg'),
(21, 'ASUS1', 'asus.jpg');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
