-- phpMyAdmin SQL Dump
-- version 4.0.10deb1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Jun 19, 2015 at 08:54 AM
-- Server version: 5.5.43-0ubuntu0.14.04.1
-- PHP Version: 5.5.9-1ubuntu4.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `econs`
--

-- --------------------------------------------------------

--
-- Table structure for table `daily_time_records`
--

CREATE TABLE IF NOT EXISTS `daily_time_records` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `employeeId` int(11) DEFAULT NULL,
  `timeIn` datetime DEFAULT NULL,
  `timeOut` datetime DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `daily_time_records`
--

INSERT INTO `daily_time_records` (`id`, `employeeId`, `timeIn`, `timeOut`, `status`, `visible`, `created`, `modified`) VALUES
(1, 1, '2014-10-15 00:00:00', '2014-10-15 15:37:00', NULL, 1, '2014-10-15 00:00:00', '2014-10-15 00:00:00'),
(2, 2, '2014-10-15 00:00:00', '2014-10-15 15:37:00', NULL, 1, '2014-10-15 00:00:00', '2014-10-15 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE IF NOT EXISTS `departments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(2500) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=7 ;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `code`, `name`, `description`, `visible`, `created`, `modified`) VALUES
(1, NULL, 'Accounting', NULL, 1, '2014-09-03 00:00:00', '2014-09-19 13:59:50'),
(2, NULL, 'Engineering', NULL, 1, '2014-09-25 00:00:00', '2014-09-25 00:00:00'),
(3, NULL, 'Human Resource', NULL, 1, '2014-09-23 13:49:08', '2014-09-23 13:49:08'),
(4, NULL, 'Maintenance', NULL, 1, '2014-09-23 13:48:57', '2014-09-23 13:48:57'),
(5, NULL, 'Purchasing', NULL, 1, '2014-09-03 00:00:00', '2014-09-04 03:23:46'),
(6, NULL, 'Warehouse', NULL, 1, '2014-09-23 13:49:19', '2014-09-23 13:49:19');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE IF NOT EXISTS `cats` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(2500) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=7 ;

--
-- Dumping data for table `categories`
--

INSERT INTO `cats` (`id`, `code`, `name`, `description`, `visible`, `created`, `modified`) VALUES
(1, NULL, 'cat1', NULL, 1, '2014-09-03 00:00:00', '2014-09-19 13:59:50'),
(2, NULL, 'cat2', NULL, 1, '2014-09-25 00:00:00', '2014-09-25 00:00:00'),
(3, NULL, 'cat3', NULL, 1, '2014-09-23 13:49:08', '2014-09-23 13:49:08'),
(4, NULL, 'cat4', NULL, 1, '2014-09-23 13:48:57', '2014-09-23 13:48:57'),
(5, NULL, 'Purchasing', NULL, 1, '2014-09-03 00:00:00', '2014-09-04 03:23:46'),
(6, NULL, 'Warehouse', NULL, 1, '2014-09-23 13:49:19', '2014-09-23 13:49:19');

-- --------------------------------------------------------


--
-- Table structure for table `employees`
--

CREATE TABLE IF NOT EXISTS `employees` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `employeeNumber` varchar(100) DEFAULT NULL,
  `lastName` varchar(255) DEFAULT NULL,
  `firstName` varchar(255) DEFAULT NULL,
  `middleName` varchar(255) DEFAULT NULL,
  `departmentId` int(11) DEFAULT NULL,
  `employmentStatusId` int(11) DEFAULT NULL,
  `employeePositionId` int(11) DEFAULT NULL,
  `employmentTypeId` int(11) DEFAULT NULL,
  `image` varchar(2500) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `employeeNumber`, `lastName`, `firstName`, `middleName`, `departmentId`, `employmentStatusId`, `employeePositionId`, `employmentTypeId`, `image`, `visible`, `created`, `modified`) VALUES
(1, NULL, 'Baldos', 'Tesda', 'asds', 2, 1, 1, NULL, NULL, 1, '2015-06-03 13:27:19', '2015-06-16 14:40:11'),
(2, NULL, 'Baldos', 'Veronica', 'Peralta', 3, 2, 2, NULL, NULL, 1, '2015-06-16 14:15:38', '2015-06-16 14:17:13');

-- --------------------------------------------------------

--
-- Table structure for table `employee_positions`
--

CREATE TABLE IF NOT EXISTS `employee_positions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(500) DEFAULT NULL,
  `departmentId` int(11) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=30 ;

--
-- Dumping data for table `employee_positions`
--

INSERT INTO `employee_positions` (`id`, `name`, `description`, `departmentId`, `visible`, `created`, `modified`) VALUES
(1, 'Finance Officer', NULL, 1, 1, NULL, NULL),
(2, 'Bookkeeper', NULL, 1, 1, NULL, NULL),
(3, 'Payroll Clerk', NULL, 1, 1, NULL, NULL),
(4, 'A/P Processor', NULL, 1, 1, NULL, NULL),
(5, 'Encoder', NULL, 1, 1, NULL, NULL),
(6, 'Secretary', NULL, 1, 1, NULL, NULL),
(7, 'Quality Internal Auditor', NULL, 1, 1, NULL, NULL),
(8, 'Project Engineer', NULL, 2, 1, NULL, NULL),
(9, 'Project Manager', NULL, 2, 1, NULL, NULL),
(10, 'Office Engineer', NULL, 2, 1, NULL, NULL),
(11, 'Warehouseman', NULL, 2, 1, NULL, NULL),
(12, 'Checker', NULL, 2, 1, NULL, NULL),
(13, 'Timekeeper', NULL, 2, 1, NULL, NULL),
(14, 'Laborer', NULL, 2, 1, NULL, NULL),
(15, 'HR Officer', NULL, 3, 1, NULL, NULL),
(16, 'HR Assisstant', NULL, 3, 1, NULL, NULL),
(17, 'Driver', NULL, 4, 1, NULL, NULL),
(18, 'Operator', NULL, 4, 1, NULL, NULL),
(19, 'Mechanic', NULL, 4, 1, NULL, NULL),
(20, 'Electrician', NULL, 4, 1, NULL, NULL),
(21, 'Machinist', NULL, 4, 1, NULL, NULL),
(22, 'Welders', NULL, 4, 1, NULL, NULL),
(23, 'Dispatching Team', NULL, 4, 1, NULL, NULL),
(24, 'Purchasing Officer', NULL, 5, 1, NULL, NULL),
(25, 'Purchasing Assistant', NULL, 5, 1, NULL, NULL),
(26, 'Purchasing Clerk', NULL, 5, 1, NULL, NULL),
(27, 'Inventory Clerk', NULL, 5, 1, NULL, NULL),
(28, 'Warehouseman', NULL, 5, 1, NULL, NULL),
(29, 'Assistant Warehouseman', NULL, 5, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `employment_statuses`
--

CREATE TABLE IF NOT EXISTS `employment_statuses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(1000) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `employment_statuses`
--

INSERT INTO `employment_statuses` (`id`, `name`, `description`, `visible`, `created`, `modified`) VALUES
(1, 'Contractual', NULL, 1, NULL, NULL),
(2, 'Project-Based', NULL, 1, NULL, NULL),
(3, 'Probationary', NULL, 1, NULL, NULL),
(4, 'Regular', NULL, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `employment_types`
--

CREATE TABLE IF NOT EXISTS `employment_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(1000) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `employment_types`
--

INSERT INTO `employment_types` (`id`, `name`, `description`, `visible`, `created`, `modified`) VALUES
(1, 'New', NULL, 1, NULL, NULL),
(2, 'Additional', NULL, 1, NULL, NULL),
(3, 'Replacement', NULL, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `inventories`
--

CREATE TABLE IF NOT EXISTS `inventories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `dimension` varchar(255) DEFAULT NULL,
  `inventoryTypeId` int(11) DEFAULT NULL,
  `inventoryLocationId` int(11) DEFAULT NULL,
  `inventoryCategoryId` int(11) DEFAULT NULL,
  `inventoryUnitId` int(11) DEFAULT NULL,
  `inventoryStatusId` int(11) DEFAULT NULL,
  `description` varchar(10000) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `equipmentId` int(11) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=111 ;

--
-- Dumping data for table `inventories`
--

INSERT INTO `inventories` (`id`, `name`, `dimension`, `inventoryTypeId`, `inventoryLocationId`, `inventoryCategoryId`, `inventoryUnitId`, `inventoryStatusId`, `description`, `visible`, `equipmentId`, `created`, `modified`) VALUES
(1, 'Computer', 'n/a', 1, 1, 16, 2, 1, NULL, 0, NULL, '2014-09-11 16:02:26', '2014-09-15 14:14:18'),
(3, 'Computer', 'n/a', 1, 1, 16, 2, 2, NULL, 0, NULL, '2014-09-12 10:00:41', '2014-09-15 14:22:39'),
(4, 'Computer', 'n/a', 1, 1, 16, 2, 4, NULL, 0, NULL, '2014-09-12 10:23:12', '2014-09-15 14:22:35'),
(5, 'Item 1', 'n/a', 1, 1, 16, 4, 1, NULL, 0, NULL, '2014-09-13 11:15:36', '2014-09-15 14:22:43'),
(6, 'Test Material', 'n/a', 1, 1, 7, 6, 1, NULL, 1, NULL, '2014-09-15 13:20:51', '2014-09-15 13:20:51'),
(7, 'Air Condition', 'n/a', 1, 1, 4, 2, 1, NULL, 1, NULL, '2014-09-15 13:45:04', '2014-09-15 13:45:04'),
(8, 'Air Condition', 'n/a', 1, 1, 4, 2, 4, NULL, 1, NULL, '2014-09-15 13:48:01', '2014-09-15 13:48:01'),
(9, 'Air Condition', 'n/a', 1, 1, 4, 2, 2, NULL, 1, NULL, '2014-09-15 13:52:38', '2014-09-15 13:52:38'),
(10, 'Two Burner Stove', 'n/a', 1, 1, 4, 2, 2, NULL, 1, NULL, '2014-09-15 13:54:21', '2014-09-15 13:54:21'),
(11, 'Two Burner Stove', 'n/a', 1, 1, 4, 2, 4, NULL, 1, NULL, '2014-09-15 13:58:28', '2014-09-15 13:58:28'),
(12, 'Water Dispenser ', 'n/a', 1, 1, 4, 2, 4, NULL, 1, NULL, '2014-09-15 13:59:35', '2014-09-15 13:59:35'),
(13, 'Printer', 'n/a', 1, 1, 4, 2, 1, NULL, 1, NULL, '2014-09-15 14:01:45', '2014-09-15 14:01:45'),
(14, 'Folding bed w/ foam', 'n/a', 1, 1, 4, 1, 2, NULL, 1, NULL, '2014-09-15 14:03:19', '2014-09-15 14:03:19'),
(15, 'Paint brush', '2"', 1, 1, 18, 1, 1, NULL, 1, NULL, '2014-09-15 14:07:18', '2014-09-15 14:07:18'),
(16, 'QDE Red Oxide', 'n/a', 1, 1, 18, 12, 1, NULL, 1, NULL, '2014-09-15 14:09:38', '2014-09-15 14:09:38'),
(17, 'Concrete Barrier ', 'n/a', 1, 3, 10, 1, 1, NULL, 1, NULL, '2014-09-17 15:35:06', '2014-09-17 15:35:06'),
(18, 'testings', 'test', 1, 1, 16, 4, 1, NULL, 1, NULL, '2014-09-17 15:36:27', '2014-09-24 10:23:40'),
(19, 'RSB 10mm x 6m Mancatian', 'n/a', 1, 2, 9, 1, 1, NULL, 1, NULL, '2014-09-17 16:04:06', '2014-09-17 16:04:57'),
(20, 'RSB 16mm x 6m Mancatian', 'n/a', 1, 2, 9, 1, 1, NULL, 1, NULL, '2014-09-17 16:05:54', '2014-09-17 16:05:54'),
(21, 'RSB 12mm x 7.5m Mancatian', 'n/a', 1, 2, 9, 1, 1, NULL, 1, NULL, '2014-09-17 16:07:03', '2014-09-17 16:07:03'),
(22, 'RSB 12mm x 9m Mancatian', 'n/', 1, 2, 9, 1, 1, NULL, 0, NULL, '2014-09-17 16:08:05', '2014-09-17 16:09:06'),
(23, 'RSB 12mm x 9m Mancatian', 'n/a', 1, 2, 9, 1, 1, NULL, 1, NULL, '2014-09-17 16:10:10', '2014-09-17 16:10:10'),
(24, 'RSB 10mm x 7.5m Mancatian', 'n/a', 1, 2, 9, 1, 1, NULL, 1, NULL, '2014-09-17 16:11:25', '2014-09-17 16:11:25'),
(25, 'Asphalt Sealant', '25kg', 1, 1, 7, 15, 1, NULL, 1, NULL, '2014-09-17 16:14:43', '2014-09-24 11:47:28'),
(26, 'Sprayer', 'n/a', 1, 1, 7, 1, 1, NULL, 1, NULL, '2014-09-17 16:16:13', '2014-09-17 16:16:55'),
(27, 'Sprayer', 'n/a', 1, 1, 7, 1, 2, NULL, 1, NULL, '2014-09-17 16:19:04', '2014-09-17 16:19:04'),
(28, 'AC 60/70', 'n/a', 1, 1, 7, 9, 1, NULL, 1, NULL, '2014-09-17 16:21:20', '2014-09-17 16:21:20'),
(29, 'Admixture', 'n/a', 1, 1, 7, 9, 1, NULL, 1, NULL, '2014-09-17 16:22:24', '2014-09-17 16:22:24'),
(30, 'Admixture', 'n/a', 1, 1, 7, 9, 2, NULL, 1, NULL, '2014-09-17 16:24:51', '2014-09-17 16:24:51'),
(31, 'Curing Compound', 'n/a', 1, 1, 7, 9, 1, NULL, 1, NULL, '2014-09-17 16:27:46', '2014-09-17 16:27:46'),
(32, 'CSS-1', 'n/a', 1, 1, 7, 9, 0, NULL, 1, NULL, '2014-09-17 16:31:04', '2014-09-17 16:31:04'),
(33, 'Recon SL ( repairCon)', 'n/a', 1, 1, 7, 15, 1, NULL, 1, NULL, '2014-09-17 16:33:10', '2014-09-17 16:33:10'),
(34, 'Pile Splicing Epoxy', 'n/a', 1, 1, 7, 15, 1, NULL, 1, NULL, '2014-09-17 16:34:20', '2014-09-17 16:34:20'),
(35, 'Concrete Epoxy', 'n/a', 1, 1, 7, 15, 1, NULL, 1, NULL, '2014-09-17 16:35:31', '2014-09-17 16:35:31'),
(36, 'Concrete Epoxy', 'n/a', 1, 1, 7, 15, 2, NULL, 1, NULL, '2014-09-17 16:36:56', '2014-09-17 16:36:56'),
(37, 'Filter Cloth', '50 m', 1, 1, 10, 5, 2, NULL, 1, NULL, '2014-09-17 16:38:12', '2014-09-24 11:33:50'),
(38, 'PVC Pipe', '2"', 1, 1, 5, 1, 1, NULL, 1, NULL, '2014-09-18 15:10:24', '2014-09-18 15:10:24'),
(39, 'PVC Pipe ', '3"', 1, 1, 5, 1, 1, NULL, 1, NULL, '2014-09-18 15:12:04', '2014-09-18 15:12:04'),
(40, 'PVC Pipe', '4"', 1, 1, 5, 1, 1, NULL, 1, NULL, '2014-09-18 15:19:44', '2014-09-18 15:19:44'),
(41, 'Garden Hose', '1/2', 1, 1, 5, 16, 1, NULL, 1, NULL, '2014-09-18 15:22:49', '2014-09-18 15:22:49'),
(42, 'PVC Pipe Blue', '3/4', 1, 1, 5, 1, 1, NULL, 1, NULL, '2014-09-18 15:24:50', '2014-09-18 15:24:50'),
(43, 'Faucet', 'n/a', 1, 1, 5, 1, 1, NULL, 1, NULL, '2014-09-18 15:26:10', '2014-09-18 15:26:10'),
(44, 'PVC Elbow', '1/2', 1, 1, 5, 1, 1, NULL, 1, NULL, '2014-09-18 15:27:10', '2014-09-18 15:27:10'),
(45, 'Water Tank', '80 gallons', 1, 1, 5, 2, 2, NULL, 1, NULL, '2014-09-18 15:29:57', '2014-09-18 15:29:57'),
(46, 'Water Tank', 'n/a', 1, 1, 5, 2, 4, NULL, 1, NULL, '2014-09-18 15:32:57', '2014-09-18 15:32:57'),
(47, 'Getmatic Myers ', 'n/a', 1, 1, 5, 2, 2, NULL, 1, NULL, '2014-09-18 15:34:52', '2014-09-18 15:34:52'),
(48, 'Flourescent', '40w Delta', 1, 1, 6, 1, 2, NULL, 1, NULL, '2014-09-18 15:37:35', '2014-09-18 15:37:35'),
(49, 'Flourescent', 'Delta', 1, 1, 5, 1, 2, NULL, 1, NULL, '2014-09-18 15:38:52', '2014-09-18 15:38:52'),
(50, 'Gooseneck Lamp', 'n/a', 1, 1, 6, 1, 2, NULL, 1, NULL, '2014-09-18 15:41:39', '2014-09-18 15:41:39'),
(51, 'Flourescent', '20 watts', 1, 1, 6, 1, 2, NULL, 1, NULL, '2014-09-18 15:42:49', '2014-09-18 15:42:49'),
(52, 'Hallogen Bulb', '500 watts', 1, 1, 6, 1, 1, NULL, 1, NULL, '2014-09-18 15:43:56', '2014-09-18 15:43:56'),
(53, 'Bulb', '22 Watts', 1, 1, 6, 1, 1, NULL, 1, NULL, '2014-09-18 15:45:45', '2014-09-18 15:45:45'),
(54, 'Bulb Daylight', '23 watts', 1, 1, 6, 1, 1, NULL, 1, NULL, '2014-09-18 15:47:17', '2014-09-18 16:47:04'),
(55, 'Electrical Tape', 'n/a', 1, 1, 6, 1, 1, NULL, 1, NULL, '2014-09-18 16:02:21', '2014-09-18 16:02:21'),
(56, 'Ball Insulator', 'n/a', 1, 1, 6, 1, 2, NULL, 1, NULL, '2014-09-18 16:03:40', '2014-09-18 16:03:40'),
(57, 'Secondary Rack', 'n/a', 1, 1, 6, 1, 2, NULL, 1, NULL, '2014-09-18 16:04:54', '2014-09-18 16:04:54'),
(58, 'Bolt ', '1 x 30 cm (5cm thread)', 1, 1, 10, 1, 6, NULL, 1, NULL, '2014-09-18 16:09:38', '2014-09-18 16:09:38'),
(59, 'Bolt ', '1 x 25 cm (5cm thread)', 1, 1, 10, 1, 6, NULL, 1, NULL, '2014-09-18 16:12:19', '2014-09-18 16:12:19'),
(60, 'Bolt ', '1 x 22 cm (5cm thread)', 1, 1, 10, 1, 6, NULL, 1, NULL, '2014-09-18 16:15:55', '2014-09-18 16:15:55'),
(61, 'Bolt Nut', '1', 1, 1, 10, 1, 6, NULL, 1, NULL, '2014-09-18 16:17:20', '2014-09-18 16:17:20'),
(62, 'Bolt Washer', '1', 1, 1, 10, 1, 6, NULL, 1, NULL, '2014-09-18 16:18:30', '2014-09-18 16:18:30'),
(63, 'Bed Foam', 'n/a', 1, 1, 4, 1, 1, NULL, 1, NULL, '2014-09-18 16:21:11', '2014-09-18 16:21:11'),
(64, 'Monoblock Table', '0', 1, 1, 4, 1, 2, NULL, 1, NULL, '2014-09-18 16:23:48', '2014-09-18 16:23:48'),
(65, 'Wheel Guard', 'n/a', 1, 2, 10, 1, 2, NULL, 1, NULL, '2014-09-18 16:37:16', '2014-09-18 16:37:16'),
(66, 'Concrete Post (for Guard rails)', '0', 1, 3, 10, 1, 2, NULL, 1, NULL, '2014-09-18 16:38:17', '2014-09-18 16:38:17'),
(67, 'C purlins', '2" x 4" x 6m', 1, 3, 9, 1, 1, NULL, 1, NULL, '2014-09-18 16:39:43', '2014-09-18 16:51:08'),
(68, 'C purlins', '2" x 6" x 6m', 1, 3, 10, 1, 1, NULL, 1, NULL, '2014-09-18 16:40:48', '2014-09-18 16:49:53'),
(69, 'C purlins', '2" x 3" x 6m', 1, 3, 10, 1, 2, NULL, 1, NULL, '2014-09-18 16:41:49', '2014-09-18 16:41:49'),
(70, 'Beam Mold', '0', 1, 3, 10, 1, 2, NULL, 1, NULL, '2014-09-18 16:45:01', '2014-09-18 16:45:01'),
(71, 'Beam Mold', '0', 1, 3, 10, 1, 3, NULL, 1, NULL, '2014-09-18 16:45:57', '2014-09-18 16:45:57'),
(72, 'Cylinder Mold', '0', 1, 3, 10, 1, 1, NULL, 1, NULL, '2014-09-18 16:52:31', '2014-09-18 16:52:31'),
(73, 'RSB 16mm x 2.5m Cover', 'n/a', 1, 2, 9, 1, 1, NULL, 1, NULL, '2014-09-18 16:55:44', '2014-09-18 16:55:44'),
(74, 'RSB 12mm x 1.1m Uditch', 'n/a', 1, 2, 9, 1, 6, NULL, 1, NULL, '2014-09-18 16:57:42', '2014-09-18 16:57:42'),
(75, 'RSB 16mm x 3.8m Uditch', 'n/a', 1, 2, 9, 1, 6, NULL, 1, NULL, '2014-09-18 16:59:55', '2014-09-18 16:59:55'),
(76, 'RSB 16mm x 3m Uditch', 'n/a', 1, 2, 9, 1, 6, NULL, 1, NULL, '2014-09-18 17:01:30', '2014-09-18 17:01:30'),
(77, 'Steel Form Plain', '0.28m x 6m', 1, 2, 13, 1, 2, NULL, 1, NULL, '2014-09-19 13:35:01', '2014-09-19 13:35:01'),
(78, 'Steel Form Groove', '0.23m x 6m', 1, 3, 13, 1, 2, NULL, 1, NULL, '2014-09-19 13:40:29', '2014-09-19 13:40:29'),
(79, 'Steel Form', '0.21m x 6m', 1, 3, 13, 1, 2, NULL, 1, NULL, '2014-09-19 13:42:54', '2014-09-19 13:42:54'),
(80, 'Steel Form Groove', '0.28m x 6m', 1, 3, 13, 1, 2, NULL, 1, NULL, '2014-09-19 13:44:08', '2014-09-19 13:44:08'),
(81, 'RSB 16mm x 6m Pantabangan', 'n/a', 1, 2, 9, 1, 2, NULL, 1, NULL, '2014-09-19 13:57:20', '2014-09-19 13:57:20'),
(82, 'RSB 12mm x 6m', 'n/a', 1, 2, 9, 1, 1, NULL, 1, NULL, '2014-09-19 14:00:25', '2014-09-19 14:00:25'),
(83, 'RSB 20mm x 6m', 'n/a', 1, 2, 9, 1, 6, NULL, 1, NULL, '2014-09-19 14:02:29', '2014-09-19 14:02:29'),
(84, 'RSB 20mm x 7.5m', 'n/a', 1, 2, 9, 1, 6, NULL, 1, NULL, '2014-09-19 14:05:12', '2014-09-19 14:05:12'),
(85, 'RSB 20mm (Box Culvert)', 'n/a', 1, 2, 9, 1, 6, NULL, 1, NULL, '2014-09-19 14:08:26', '2014-09-19 14:08:26'),
(86, 'Marine Plywood', '1/2"', 1, 1, 12, 1, 1, NULL, 1, NULL, '2014-09-19 14:27:37', '2014-09-19 14:27:37'),
(87, 'Bar Cutter', 'n/a', 1, 1, 10, 1, 2, NULL, 1, NULL, '2014-09-19 14:30:04', '2014-09-19 14:30:04'),
(88, 'Bar Cutter', 'n/a', 1, 1, 10, 1, 4, NULL, 1, NULL, '2014-09-19 14:31:09', '2014-09-19 14:31:09'),
(89, 'Roofing Nail (Umbrella Nail)', '2"', 1, 1, 10, 1, 1, NULL, 1, NULL, '2014-09-19 14:33:38', '2014-09-19 14:33:38'),
(90, 'CWN (Common Wood Nail)', '1"', 1, 1, 10, 3, 1, NULL, 1, NULL, '2014-09-19 14:36:06', '2014-09-19 14:36:06'),
(91, 'CWN (Common Wood Nail)', '2"', 1, 1, 10, 4, 1, NULL, 1, NULL, '2014-09-19 14:45:02', '2014-09-19 14:45:02'),
(92, 'CWN (Common Wood Nail)', '2"', 1, 1, 10, 3, 1, NULL, 1, NULL, '2014-09-19 14:46:45', '2014-09-19 14:46:45'),
(93, 'CWN (Common Wood Nail)', '3"', 1, 1, 10, 4, 1, NULL, 1, NULL, '2014-09-19 14:51:44', '2014-09-19 14:51:44'),
(94, 'CWN (Common Wood Nail)', '3"', 1, 1, 10, 3, 1, NULL, 1, NULL, '2014-09-19 14:53:08', '2014-09-19 14:53:08'),
(95, 'CWN (Common Wood Nail)', '4"', 1, 1, 10, 4, 1, NULL, 1, NULL, '2014-09-19 14:55:43', '2014-09-19 14:55:43'),
(96, 'CWN (Common Wood Nail)', '4"', 1, 1, 10, 3, 1, NULL, 1, NULL, '2014-09-19 14:57:36', '2014-09-19 14:57:36'),
(97, 'Dish Drainer', 'n/a', 1, 1, 8, 1, 1, NULL, 1, NULL, '2014-09-19 16:41:04', '2014-09-19 16:41:04'),
(98, 'Plastic Cup', 'small, Pink', 1, 1, 8, 1, 1, NULL, 1, NULL, '2014-09-19 16:51:32', '2014-09-19 16:51:32'),
(99, 'Pither', '1 lit', 1, 1, 10, 1, 1, NULL, 1, NULL, '2014-09-19 16:53:01', '2014-09-19 16:53:01'),
(100, 'Air Condition', 'LG', 1, 1, 4, 2, 1, NULL, 1, NULL, '2014-09-19 16:57:32', '2014-09-19 16:57:32'),
(101, 'Air Condition', 'Koolin 1HP', 1, 1, 4, 2, 1, NULL, 1, NULL, '2014-09-19 17:01:24', '2014-09-19 17:01:24'),
(102, 'Tinting Color', 'Blue', 1, 1, 18, 6, 1, NULL, 1, NULL, '2014-09-19 17:04:02', '2014-09-19 17:04:02'),
(103, 'Item 1', 'n/a', 1, 1, 16, 2, 1, NULL, 1, NULL, '2014-09-22 15:09:30', '2014-09-22 15:09:30'),
(104, 'Item 2', 'n/a', 1, 1, 16, 6, 1, NULL, 1, NULL, '2014-09-22 15:09:30', '2014-09-22 15:09:30'),
(105, 'Item 3', 'n/a', 1, 1, 16, 4, 1, NULL, 1, NULL, '2014-09-22 15:09:30', '2014-09-22 15:09:30'),
(106, 'test spare', 'n/a', 2, 1, 22, 16, 1, NULL, 1, 1, '2014-09-22 16:27:46', '2014-09-22 16:43:02'),
(107, 'Gabion ', '2m x 1m x 1m', NULL, 2, 26, 1, 1, NULL, 1, NULL, '2014-09-24 11:17:41', '2014-09-24 11:17:41'),
(108, 'Mattress ', '6m x 2m x 0.3m', NULL, 2, 26, 1, 1, NULL, 1, NULL, '2014-09-24 11:24:27', '2014-09-24 11:24:27'),
(109, 'Filter Cloth', '660m', NULL, 2, 10, 5, 1, NULL, 0, NULL, '2014-09-24 11:30:24', '2014-09-24 11:32:20'),
(110, 'Asphalt Sealant', 'n/a', NULL, 1, 7, 15, 1, NULL, 0, NULL, '2014-09-24 11:45:22', '2014-09-24 11:45:41');

-- --------------------------------------------------------

--
-- Table structure for table `inventory_categories`
--

CREATE TABLE IF NOT EXISTS `inventory_categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` varchar(10000) NOT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=26 ;

--
-- Dumping data for table `inventory_categories`
--

INSERT INTO `inventory_categories` (`id`, `name`, `description`, `visible`, `created`, `modified`) VALUES
(1, 'Construction Material', '', 1, '2014-09-02 00:00:00', '2014-09-02 00:00:00'),
(2, 'Spare Parts (Heavy Equipment)', '', 0, '2014-09-02 00:00:00', '2014-09-19 09:18:20'),
(3, 'Spare Parts (Light Equipment)', '', 0, '2014-09-02 00:00:00', '2014-09-19 09:18:24'),
(4, 'Furniture and Office Fixture', '', 1, '2014-09-09 16:14:11', '2014-09-09 16:14:11'),
(5, 'Waterline', '', 1, '2014-09-09 16:14:23', '2014-09-09 16:14:23'),
(6, 'Electrical', '', 1, '2014-09-09 16:14:33', '2014-09-09 16:14:33'),
(7, 'Asphalting and Concreting', 'Asphalting and Concreting materials', 1, '2014-09-09 16:14:56', '2014-09-11 14:56:38'),
(8, 'Dining / Kitchen Utensils', '', 1, '2014-09-09 16:15:20', '2014-09-09 16:15:20'),
(9, 'Steel', '', 1, '2014-09-09 16:15:35', '2014-09-09 16:15:35'),
(10, 'Other Construction Material', '', 1, '2014-09-09 16:17:58', '2014-09-09 16:17:58'),
(11, 'Lumber', '', 1, '2014-09-09 16:37:17', '2014-09-09 16:37:17'),
(12, 'Plywood', '', 1, '2014-09-09 16:37:46', '2014-09-09 16:37:46'),
(13, 'Steel Form', '', 1, '2014-09-09 16:39:06', '2014-09-09 16:39:06'),
(14, 'Batching Plant Material', '', 1, '2014-09-09 16:39:26', '2014-09-09 16:39:26'),
(15, 'Concrete Barrier', '', 1, '2014-09-09 16:39:46', '2014-09-09 16:39:46'),
(16, 'Office Materials', 'Material used in office', 1, '2014-09-11 14:37:33', '2014-09-11 14:57:05'),
(17, 'Test', 'test', 0, '2014-09-11 14:49:24', '2014-09-11 15:01:16'),
(18, 'Painting', 'for painting', 1, '2014-09-15 14:06:16', '2014-09-15 14:06:16'),
(19, 'Spare Parts', 'Spare Parts of equipments', 0, '2014-09-17 12:35:43', '2014-09-19 09:18:16'),
(21, 'Spare Parts (Light Equipment)', '', 1, '2014-09-19 09:23:35', '2014-09-19 09:23:35'),
(22, 'Spare Parts (Heavy Equipment)', '', 1, '2014-09-19 09:23:52', '2014-09-19 09:23:52'),
(23, 'test inventory category', '', 0, '2014-09-19 10:49:08', '2014-09-19 10:49:27'),
(24, 'test warehouse categorysads', 'test', 0, '2014-09-19 10:49:45', '2014-09-19 10:49:55'),
(25, 'zzzz', 'testing', 0, '2014-09-24 08:41:50', '2014-09-24 08:42:50');

-- --------------------------------------------------------

--
-- Table structure for table `inventory_items`
--

CREATE TABLE IF NOT EXISTS `inventory_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `inventoryId` int(11) DEFAULT NULL,
  `type` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1=Ins, 0=Outs',
  `quantity` int(11) NOT NULL,
  `visible` tinyint(1) NOT NULL DEFAULT '1',
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=13 ;

--
-- Dumping data for table `inventory_items`
--

INSERT INTO `inventory_items` (`id`, `inventoryId`, `type`, `quantity`, `visible`, `created`, `modified`) VALUES
(1, 1, 1, 15, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(2, 1, 0, 8, 1, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(3, NULL, 1, 0, 1, '2015-06-08 08:28:35', '2015-06-08 08:28:35'),
(4, NULL, 1, 0, 1, '2015-06-08 08:28:42', '2015-06-08 08:28:42'),
(5, NULL, 1, 0, 1, '2015-06-08 08:28:44', '2015-06-08 08:28:44'),
(6, NULL, 1, 0, 1, '2015-06-08 08:28:44', '2015-06-08 08:28:44'),
(7, NULL, 1, 0, 1, '2015-06-08 08:29:02', '2015-06-08 08:29:02'),
(8, NULL, 1, 0, 1, '2015-06-08 08:29:23', '2015-06-08 08:29:23'),
(9, NULL, 1, 0, 1, '2015-06-08 08:50:46', '2015-06-08 08:50:46'),
(10, NULL, 1, 0, 1, '2015-06-08 08:50:54', '2015-06-08 08:50:54'),
(11, NULL, 1, 0, 1, '2015-06-08 08:50:55', '2015-06-08 08:50:55'),
(12, NULL, 1, 0, 1, '2015-06-08 14:24:49', '2015-06-08 14:24:49');

-- --------------------------------------------------------

--
-- Table structure for table `inventory_locations`
--

CREATE TABLE IF NOT EXISTS `inventory_locations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `address` varchar(500) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `inventory_locations`
--

INSERT INTO `inventory_locations` (`id`, `name`, `address`, `visible`, `created`, `modified`) VALUES
(1, 'Baras-Baras', NULL, 1, '2014-09-09 00:00:00', '2014-09-09 00:00:00'),
(2, 'Molave', NULL, 1, '2014-09-09 00:00:00', '2014-09-09 00:00:00'),
(3, 'Sta. Cruz', NULL, 1, '2014-09-09 00:00:00', '2014-09-09 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `inventory_statuses`
--

CREATE TABLE IF NOT EXISTS `inventory_statuses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=12 ;

--
-- Dumping data for table `inventory_statuses`
--

INSERT INTO `inventory_statuses` (`id`, `name`, `visible`, `created`, `modified`) VALUES
(1, 'New', 1, '2014-09-10 00:00:00', '2014-09-10 00:00:00'),
(2, 'Used', 1, '2014-09-10 00:00:00', '2014-09-10 00:00:00'),
(3, 'Repair', 1, '2014-09-10 00:00:00', '2014-09-10 00:00:00'),
(4, 'Scrap', 1, '2014-09-10 00:00:00', '2014-09-10 00:00:00'),
(5, 'Empty', 1, '2014-09-10 00:00:00', '2014-09-10 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `inventory_units`
--

CREATE TABLE IF NOT EXISTS `inventory_units` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=14 ;

--
-- Dumping data for table `inventory_units`
--

INSERT INTO `inventory_units` (`id`, `name`, `visible`, `created`, `modified`) VALUES
(1, 'Piece', 1, '2014-09-09 00:00:00', '2014-09-09 00:00:00'),
(2, 'Unit', 1, '2014-09-09 00:00:00', '2014-09-09 00:00:00'),
(3, 'Kilogram', 1, '2014-09-10 09:51:38', '2014-09-11 15:16:17'),
(4, 'Box', 1, '2014-09-10 10:16:05', '2014-09-23 14:49:05'),
(5, 'Roll', 1, '2014-09-10 10:19:18', '2014-09-10 10:19:18'),
(6, 'Liter', 1, '2014-09-11 15:07:00', '2014-09-11 15:07:00'),
(9, 'Drum', 1, '2014-09-11 15:19:11', '2014-09-11 15:19:11'),
(12, 'Gallon', 1, '2014-09-15 14:08:55', '2014-09-15 14:08:55'),
(13, 'Pail', 1, '2014-09-15 14:11:34', '2014-09-23 14:45:19');

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE IF NOT EXISTS `logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `controller` varchar(50) DEFAULT NULL,
  `code` varchar(255) DEFAULT NULL,
  `trackable_id` int(11) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `display` varchar(500) DEFAULT NULL,
  `parameters` varchar(5000) DEFAULT NULL,
  `is_visible` int(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `material_requests`
--

CREATE TABLE IF NOT EXISTS `material_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(100) DEFAULT NULL,
  `projectId` int(11) DEFAULT NULL,
  `materialsFor` varchar(255) DEFAULT NULL,
  `remarks` varchar(2500) DEFAULT NULL,
  `status` varchar(255) DEFAULT 'Material Request',
  `approved` tinyint(1) DEFAULT '0',
  `delivered` tinyint(1) DEFAULT '0',
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=21 ;

--
-- Dumping data for table `material_requests`
--

INSERT INTO `material_requests` (`id`, `code`, `projectId`, `materialsFor`, `remarks`, `status`, `approved`, `delivered`, `visible`, `created`, `modified`) VALUES
(20, NULL, 2, 'TEST', 'TEST', 'Material Request', NULL, 0, 1, '2014-11-06 00:00:00', '2014-11-13 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `material_request_items`
--

CREATE TABLE IF NOT EXISTS `material_request_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `materialRequestId` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `dimension` varchar(100) DEFAULT NULL,
  `quantity` decimal(11,2) DEFAULT NULL,
  `unit` varchar(100) DEFAULT NULL,
  `dateNeeded` date DEFAULT NULL,
  `remarks` varchar(2500) DEFAULT NULL,
  `status` varchar(100) DEFAULT 'Request',
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=64 ;

--
-- Dumping data for table `material_request_items`
--

INSERT INTO `material_request_items` (`id`, `materialRequestId`, `name`, `dimension`, `quantity`, `unit`, `dateNeeded`, `remarks`, `status`, `visible`, `created`, `modified`) VALUES
(59, 17, 'Item 1', 'n/a', '1.00', 'Unit', '2014-10-01', NULL, 'Request', 1, '2014-10-13 16:18:02', '2014-10-13 16:18:02'),
(60, 17, 'Item 2', 'n/a', '2.00', 'Liter', '2014-10-01', NULL, 'Request', 1, '2014-10-13 16:18:02', '2014-10-13 16:18:02'),
(61, 18, 'Item 1', 'n/a', '2.00', 'Unit', '2014-10-28', NULL, 'Request', 1, '2014-10-15 10:21:54', '2014-10-15 10:21:54'),
(62, 18, 'Item 2', 'n/a', '2.00', 'Liter', '2014-10-01', NULL, 'Request', 1, '2014-10-15 10:21:54', '2014-10-15 10:21:54'),
(63, 19, 'Test Material', 'n/a', '10.00', 'Liter', '2014-10-15', NULL, 'Request', 1, '2014-10-27 17:32:39', '2014-10-27 17:32:39');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE IF NOT EXISTS `permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `module` varchar(255) DEFAULT NULL,
  `controller` varchar(255) DEFAULT NULL,
  `action` varchar(255) DEFAULT NULL,
  `description` varchar(10000) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=68 ;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `code`, `name`, `module`, `controller`, `action`, `description`, `visible`, `created`, `modified`) VALUES
(1, NULL, 'can list room', 'hotel', 'rooms', 'index', NULL, 1, '2015-06-04 22:00:49', '2015-06-04 22:00:49'),
(2, NULL, 'can add room', 'hotel', 'rooms', 'add', NULL, 1, '2015-06-05 15:42:09', '2015-06-05 15:42:09'),
(3, NULL, 'can edit room', 'hotel', 'rooms', 'edit', NULL, 1, '2015-06-05 15:42:47', '2015-06-05 15:42:47'),
(4, NULL, 'can delete room', 'hotel', 'rooms', 'delete', NULL, 1, '2015-06-05 15:43:10', '2015-06-05 15:43:10'),
(5, NULL, 'can show hotel calendars', 'hotel', 'calendar', 'index', NULL, 1, '2015-06-05 15:43:46', '2015-06-05 15:43:46'),
(6, NULL, 'can list room type', 'hotel', 'room-types', 'index', NULL, 1, '2015-06-05 15:44:21', '2015-06-05 15:44:21'),
(7, NULL, 'can add room type', 'hotel', 'room-types', 'add', NULL, 1, '2015-06-05 15:44:42', '2015-06-05 15:44:42'),
(8, NULL, 'can edit room type', 'hotel', 'room-types', 'edit', NULL, 1, '2015-06-05 15:44:57', '2015-06-05 15:44:57'),
(9, NULL, 'can view room', 'hotel', 'rooms', 'view', NULL, 1, '2015-06-05 15:45:09', '2015-06-05 15:45:09'),
(10, NULL, 'can list menu', 'resto', 'menus', 'index', NULL, 1, '2015-06-05 16:02:56', '2015-06-05 16:02:56'),
(11, NULL, 'can delete room type', 'hotel', 'room-types', 'delete', NULL, 1, '2015-06-05 16:04:13', '2015-06-05 16:04:13'),
(12, NULL, 'can add menu', 'resto', 'menus', 'add', NULL, 1, '2015-06-05 16:04:15', '2015-06-05 16:04:15'),
(13, NULL, 'can edit menu', 'resto', 'menus', 'edit', NULL, 1, '2015-06-05 16:04:57', '2015-06-05 16:04:57'),
(14, NULL, 'can view menu', 'resto', 'menus', 'view', NULL, 1, '2015-06-05 16:06:09', '2015-06-05 16:06:09'),
(15, NULL, 'can delete menu', 'resto', 'menus', 'delete', NULL, 1, '2015-06-05 16:07:05', '2015-06-05 16:07:05'),
(16, NULL, 'can list table', 'resto', 'tables', 'index', NULL, 1, '2015-06-05 16:08:13', '2015-06-05 16:08:13'),
(17, NULL, 'can delete table', 'resto', 'tables', 'delete', NULL, 1, '2015-06-05 16:08:32', '2015-06-05 16:08:32'),
(18, NULL, 'can add table', 'resto', 'tables', 'add', NULL, 1, '2015-06-05 16:09:22', '2015-06-05 16:09:22'),
(19, NULL, 'can edit table', 'resto', 'tables', 'edit', NULL, 1, '2015-06-05 16:09:37', '2015-06-05 16:09:37'),
(20, NULL, 'can view table', 'resto', 'tables', 'view', NULL, 1, '2015-06-05 16:09:58', '2015-06-05 16:09:58'),
(21, NULL, 'can list inventory', 'resto', 'inventories', 'index', NULL, 1, '2015-06-05 16:10:50', '2015-06-05 16:10:50'),
(22, NULL, 'can add inventory', 'resto', 'inventories', 'add', NULL, 1, '2015-06-05 16:11:05', '2015-06-05 16:11:05'),
(23, NULL, 'can delete inventory', 'resto', 'inventories', 'delete', NULL, 1, '2015-06-05 16:11:18', '2015-06-05 16:11:18'),
(24, NULL, 'can view inventory', 'resto', 'inventories', 'view', NULL, 1, '2015-06-05 16:11:32', '2015-06-05 16:11:32'),
(25, NULL, 'can list supply', 'resto', 'suppliers', 'index', NULL, 1, '2015-06-05 16:12:05', '2015-06-05 16:12:05'),
(26, NULL, 'can delete supply', 'resto', 'suppliers', 'delete', NULL, 1, '2015-06-05 16:12:15', '2015-06-05 16:12:15'),
(27, NULL, 'can view supply', 'resto', 'suppliers', 'view', NULL, 1, '2015-06-05 16:12:28', '2015-06-05 16:12:28'),
(28, NULL, 'can edit supply', 'resto', 'suppliers', 'edit', NULL, 1, '2015-06-05 16:12:40', '2015-06-05 16:12:40'),
(29, NULL, 'can list bar menu', 'bar', 'menus', 'index', NULL, 1, '2015-06-05 16:13:50', '2015-06-05 16:13:50'),
(30, NULL, 'can list transaction', 'resto', 'transactions', 'index', NULL, 1, '2015-06-05 16:19:42', '2015-06-05 16:19:42'),
(31, NULL, 'can add transaction', 'resto', 'transactions', 'add', NULL, 1, '2015-06-05 16:19:58', '2015-06-05 16:19:58'),
(32, NULL, 'can edit transaction', 'resto', 'transactions', 'edit', NULL, 1, '2015-06-05 16:20:19', '2015-06-05 16:20:19'),
(33, NULL, 'can view transaction', 'resto', 'transactions', 'view', NULL, 1, '2015-06-05 16:20:34', '2015-06-05 16:20:34'),
(34, NULL, 'can add bar menu', 'bar', 'menus', 'add', NULL, 1, '2015-06-05 16:23:18', '2015-06-05 16:23:18'),
(35, NULL, 'can edit bar menu', 'bar', 'menus', 'edit', NULL, 1, '2015-06-05 16:24:38', '2015-06-05 16:24:38'),
(36, NULL, 'can delete bar menu', 'bar', 'menus', 'delete', NULL, 1, '2015-06-05 16:25:27', '2015-06-05 16:25:27'),
(37, NULL, 'can view bar menu', 'bar', 'menus', 'view', NULL, 1, '2015-06-05 16:27:35', '2015-06-05 16:27:35'),
(38, NULL, 'can add bar table', 'bar', 'tables', 'add', NULL, 1, '2015-06-05 16:28:37', '2015-06-05 16:28:37'),
(39, NULL, 'can edit bar table', 'bar', 'tables', 'edit', NULL, 1, '2015-06-05 16:33:15', '2015-06-05 16:33:15'),
(40, NULL, 'can view bar table', 'bar', 'tables', 'view', NULL, 1, '2015-06-05 16:33:31', '2015-06-05 16:33:31'),
(41, NULL, 'can delete bar table', 'bar', 'tables', 'delete', NULL, 1, '2015-06-05 16:33:56', '2015-06-05 16:33:56'),
(42, NULL, 'can list bar inventory', 'bar', 'inventories', 'index', NULL, 1, '2015-06-05 16:35:39', '2015-06-05 16:35:39'),
(43, NULL, 'can add bar inventory', 'bar', 'inventories', 'add', NULL, 1, '2015-06-05 16:37:35', '2015-06-05 16:37:35'),
(44, NULL, 'can edit bar inventory', 'bar', 'inventories', 'edit', NULL, 1, '2015-06-05 16:37:55', '2015-06-05 16:37:55'),
(45, NULL, 'can delete bar inventory', 'bar', 'inventories', 'delete', NULL, 1, '2015-06-05 16:38:15', '2015-06-05 16:38:15'),
(46, NULL, 'can view bar inventory', 'bar', 'inventories', 'view', NULL, 1, '2015-06-05 16:38:42', '2015-06-05 16:38:42'),
(47, NULL, 'can list bar supplier', 'bar', 'suppliers', 'index', NULL, 1, '2015-06-05 16:39:18', '2015-06-05 16:39:18'),
(48, NULL, 'can add bar supplier', 'bar', 'suppliers', 'add', NULL, 1, '2015-06-05 16:39:27', '2015-06-05 16:39:27'),
(49, NULL, 'can edit bar supplier', 'bar', 'suppliers', 'edit', NULL, 1, '2015-06-05 16:39:41', '2015-06-05 16:39:41'),
(50, NULL, 'can delete bar supplier', 'bar', 'suppliers', 'delete', NULL, 1, '2015-06-05 16:39:59', '2015-06-05 16:39:59'),
(51, NULL, 'can view bar supplier', 'bar', 'suppliers', 'view', NULL, 1, '2015-06-05 16:40:29', '2015-06-05 16:40:29'),
(52, NULL, 'can add bar transaction', 'bar', 'transactions', 'add', NULL, 1, '2015-06-05 16:41:09', '2015-06-05 16:41:09'),
(53, NULL, 'can list bar transaction', 'bar', 'transactions', 'index', NULL, 1, '2015-06-05 16:41:39', '2015-06-05 16:41:39'),
(54, NULL, 'can view bar transaction', 'bar', 'transactions', 'view', NULL, 1, '2015-06-05 16:42:07', '2015-06-05 16:42:07'),
(55, NULL, 'can edit bar transaction', 'bar', 'transactions', 'edit', NULL, 1, '2015-06-05 16:42:21', '2015-06-05 16:42:21'),
(56, NULL, 'can delete bar transaction', 'bar', 'transactions', 'delete', NULL, 1, '2015-06-05 16:42:40', '2015-06-05 16:42:40'),
(57, NULL, 'can list index', 'hotel', 'bookings', 'index', NULL, 1, '2015-06-06 10:05:06', '2015-06-06 10:05:06'),
(58, NULL, 'can add booking', 'hotel', 'bookings', 'add', NULL, 1, '2015-06-06 10:05:35', '2015-06-06 10:05:35'),
(59, NULL, 'can edit booking', 'hotel', 'bookings', 'edit', NULL, 1, '2015-06-06 10:05:48', '2015-06-06 10:05:48'),
(60, NULL, 'can view booking', 'hotel', 'bookings', 'view', NULL, 1, '2015-06-06 10:06:05', '2015-06-06 10:06:05'),
(61, NULL, 'can list cashiering', 'hotel', 'cashiering', 'index', NULL, 1, '2015-06-06 10:08:27', '2015-06-06 10:08:27'),
(62, NULL, 'can view cashiering', 'hotel', 'cashiering', 'view', NULL, 1, '2015-06-06 10:08:50', '2015-06-06 10:08:50'),
(63, NULL, 'can list guest', 'hotel', 'guests', 'index', NULL, 1, '2015-06-06 10:10:11', '2015-06-06 10:10:11'),
(64, NULL, 'can list outgoing guest', 'hotel', 'guests', 'outgoing', NULL, 1, '2015-06-06 10:17:10', '2015-06-06 10:17:10'),
(65, NULL, 'can list incoming guest', 'hotel', 'guests', 'incoming', NULL, 1, '2015-06-06 10:54:52', '2015-06-06 10:54:52'),
(66, NULL, 'cal list guest list', 'hotel', 'guests', 'list', NULL, 1, '2015-06-06 10:55:22', '2015-06-06 10:55:22'),
(67, NULL, 'can show hotel transactions', 'hotel', 'transactions', 'index', NULL, 1, '2015-06-06 12:59:30', '2015-06-06 12:59:30');

-- --------------------------------------------------------

--
-- Table structure for table `personnel_requests`
--

CREATE TABLE IF NOT EXISTS `personnel_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(100) DEFAULT NULL,
  `requestedBy` int(11) DEFAULT NULL,
  `requestDate` date DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `reviewedBy` int(11) DEFAULT NULL,
  `approvedBy` int(11) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `personnel_requests`
--

INSERT INTO `personnel_requests` (`id`, `code`, `requestedBy`, `requestDate`, `status`, `reviewedBy`, `approvedBy`, `visible`, `created`, `modified`) VALUES
(3, 'ER-00001', 762, NULL, 'New', NULL, NULL, 1, '2014-10-14 11:06:48', '2015-06-10 10:11:28'),
(4, 'ER-00002', NULL, NULL, 'New', NULL, NULL, 0, '2014-10-14 13:51:02', '2014-10-14 13:51:02');

-- --------------------------------------------------------

--
-- Table structure for table `personnel_request_items`
--

CREATE TABLE IF NOT EXISTS `personnel_request_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `personnelRequestId` int(11) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `departmentId` int(11) DEFAULT NULL,
  `employmentStatusId` int(11) DEFAULT NULL,
  `employmentTypeId` int(11) DEFAULT NULL,
  `numberOfEmployees` varchar(10) DEFAULT NULL,
  `dateNeeded` date DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=6 ;

--
-- Dumping data for table `personnel_request_items`
--

INSERT INTO `personnel_request_items` (`id`, `personnelRequestId`, `position`, `departmentId`, `employmentStatusId`, `employmentTypeId`, `numberOfEmployees`, `dateNeeded`, `visible`, `created`, `modified`) VALUES
(3, 3, 'test', 2, 1, 1, '2', '2014-10-22', 1, '2014-10-14 11:06:48', '2014-10-14 11:06:48'),
(4, 3, 'Test 2', 1, 1, 1, '2', '2014-10-28', 1, '2014-10-14 11:06:48', '2014-10-14 11:06:48'),
(5, NULL, 'Test', 1, 1, 1, '2', '2015-06-25', 1, '2014-10-14 13:51:02', '2015-06-09 15:14:54');

-- --------------------------------------------------------

--
-- Table structure for table `personnel_requisitions`
--

CREATE TABLE IF NOT EXISTS `personnel_requisitions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `control_number` varchar(100) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `requested_by` int(11) DEFAULT NULL,
  `reviewed_by` int(11) DEFAULT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `is_visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `personnel_requisitions`
--

INSERT INTO `personnel_requisitions` (`id`, `control_number`, `status`, `requested_by`, `reviewed_by`, `approved_by`, `user_id`, `is_visible`, `created`, `modified`) VALUES
(3, 'ER-00001', 'New', 762, NULL, NULL, 762, 1, '2014-10-14 11:06:48', '2015-06-10 10:11:28'),
(4, 'ER-00002', 'New', NULL, NULL, NULL, 1, 0, '2014-10-14 13:51:02', '2014-10-14 13:51:02');

-- --------------------------------------------------------

--
-- Table structure for table `personnel_requisition_items`
--

CREATE TABLE IF NOT EXISTS `personnel_requisition_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `personnel_requisition_id` int(11) DEFAULT NULL,
  `position` varchar(255) DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL,
  `employment_status_id` int(11) DEFAULT NULL,
  `employment_type_id` int(11) DEFAULT NULL,
  `number_of_employees` varchar(10) DEFAULT NULL,
  `date_needed` date DEFAULT NULL,
  `is_visible` int(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=6 ;

--
-- Dumping data for table `personnel_requisition_items`
--

INSERT INTO `personnel_requisition_items` (`id`, `personnel_requisition_id`, `position`, `department_id`, `employment_status_id`, `employment_type_id`, `number_of_employees`, `date_needed`, `is_visible`, `created`, `modified`) VALUES
(3, 3, 'test', 2, 1, 1, '2', '2014-10-22', 1, '2014-10-14 11:06:48', '2014-10-14 11:06:48'),
(4, 3, 'Test 2', 1, 1, 1, '2', '2014-10-28', 1, '2014-10-14 11:06:48', '2014-10-14 11:06:48'),
(5, NULL, 'Test', 1, 1, 1, '2', '2015-06-25', 1, '2014-10-14 13:51:02', '2015-06-09 15:14:54');

-- --------------------------------------------------------

--
-- Table structure for table `personnel_requisition_settings`
--

CREATE TABLE IF NOT EXISTS `personnel_requisition_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `value` varchar(255) DEFAULT NULL,
  `is_visible` int(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `personnel_requisition_settings`
--

INSERT INTO `personnel_requisition_settings` (`id`, `name`, `value`, `is_visible`, `created`, `modified`) VALUES
(1, 'reviewed_by', '1', 1, '2014-09-25 00:00:00', '2014-09-25 00:00:00'),
(2, 'approved_by', '1', 1, '2014-09-25 00:00:00', '2014-09-25 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE IF NOT EXISTS `projects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(100) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `status` varchar(255) DEFAULT NULL,
  `description` varchar(5000) DEFAULT NULL,
  `image` varchar(500) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=29 ;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `code`, `name`, `location`, `status`, `description`, `image`, `visible`, `created`, `modified`) VALUES
(2, 'test', 'test', 'test', 'test', 'test', NULL, 1, '2014-09-11 12:26:26', '2014-09-11 13:29:31'),
(4, 'Test Project', 'Test Project', 'Tarlac City', 'New Project', 'test', NULL, 1, '2014-09-11 13:30:01', '2014-09-11 13:30:45'),
(5, 'Test Project', 'Test Project', 'Tarlac City', 'New Project', 'test', NULL, 1, '2014-09-11 13:30:21', '2014-09-11 13:30:35'),
(6, '100', 'TEST PROJECT', 'Tarlac City', 'test', 'zzzzzzzzzz', NULL, 1, '2014-09-11 13:31:23', '2014-11-04 18:36:55'),
(7, 'test 2', 'test 2', 'tst', NULL, 'tst', NULL, 1, '2014-09-18 16:59:59', '2014-09-18 17:00:05'),
(8, '21001', 'test', 'test', NULL, 'test', NULL, 1, '2014-09-19 11:29:19', '2014-09-19 11:29:30'),
(9, '14CJ0015', 'Paving Shoulder along Tarlac Sta Rosa Road, Tarlac City\r\nKO144+066.80v-vKO147+778.00 with exception', 'Maliwalo Tarlac City', NULL, '', NULL, 1, '2014-09-22 10:40:33', '2014-09-22 10:40:33'),
(10, '14OE0069', 'Rehabilitation/Construction/Upgrading of Damaged Paved Natl Roads including Drainage Based om Pavement Mgmt System/Hi-way Development and Management 4(HDM-4) (Intermittent sections) Natl Secondary Roads Dimasalang Street \r\na) C 000-C0241\r\nb) C 453.30 - C0', 'Sampaloc Manila', NULL, '', NULL, 1, '2014-09-22 10:44:42', '2014-09-22 10:54:43'),
(11, '14OE0071 ', 'Construction/Maintenance of Flood Mitigation Structures and Drainage System along Blumentritt Street C 512.30 ( near P. Margal St) to C 167.30 ( P Florentino St. ) Sampalaoc Manila', 'Sampaloc Manila', NULL, '', NULL, 1, '2014-09-22 10:58:51', '2014-09-22 10:58:51'),
(12, '11CO0026', 'Replacement of Cutcut Bridge and Approaches along Manila North road (MNR) ', 'Capas Tarlac City', NULL, '', NULL, 1, '2014-09-22 11:00:22', '2014-09-22 11:00:22'),
(13, '13CO0034', 'Improveab/Improvement of  McArthur Highway ( MNR) including Reh/Improvement of Existing Pavement and RROW (Paniqui-MOncada Section)', 'Paniqui Tarlac', NULL, '', NULL, 1, '2014-09-22 11:45:48', '2014-09-22 11:45:48'),
(14, '13CO0071', 'Improvement/Widening/Concreting of Manila Northt Road ( MNR ) including Drainage, Tarlac 1st Legislative District (Paniqui - MOncada Section) Tarlac Province', 'Paniqui Tarlac', NULL, '', NULL, 1, '2014-09-22 11:50:18', '2014-09-22 11:50:31'),
(15, '14CO0008', 'Construction and Maintenance  of Bridges along National Roads - Construction of New Bridge - Bangot Bridge along Tarlac - Zambales Road, Tarlac 3rd Legislative District', 'Sta Juliana Capas Tarlac', NULL, '', NULL, 1, '2014-09-22 11:53:00', '2014-09-22 11:53:00'),
(16, '14CO0022', 'Network Development -  Widening of National Roads - Secondary Roads, Widening of Road along Paniqui - Ramos Road ( Phase I and II ), Tarlac 1st Legislative District, Provincice of Tarla', 'Paniqui Tarlac', NULL, '', NULL, 1, '2014-09-22 11:55:31', '2014-09-22 11:55:31'),
(17, '14PO0022', 'IRAP Project to be implemented in Marcos Highway (Benguet) Marcos Highway (Baguio City) and Agoo-Baguio City Road ( Supply/Installation/Construction of Road Safety Devices along Marcos Highway) Agoo-Baguio City Road (along Marcos Highway)', 'Agoo La Union', NULL, '', NULL, 1, '2014-09-22 13:01:32', '2014-09-22 13:01:32'),
(18, '13CJ0175', 'Const/Rehab of Various Projects in Tarlac 1st LD (Const/Rehab of Anao-Ramos Road w/ Bridge Component, Anao Section, Anao)', 'Anao Ramos', NULL, '', NULL, 1, '2014-09-22 13:05:04', '2014-09-22 13:05:04'),
(19, '14OO0001 ', 'Improvement/Rehabilitation o f Payatas Road (Intermittent Sections) Quezon City, KO022+(-721)-KO022+(-121); KO027+066-KO027+556 (SO5179LZ)', 'Payatas Quezon City', NULL, '', NULL, 1, '2014-09-22 13:09:29', '2014-09-22 13:09:29'),
(20, '13ZO0025', 'AWP 1/PM-01A Preventive Maintenance (Daang Maharlika) San Nicolas - Bascaran Section KO266+000.00 toKO276+000.00 under RUPP, Asset Preservation Component Bayombong - Solano Nueva Vizcaya Region II', 'Solano Nueva Vizcaya', NULL, '', NULL, 1, '2014-09-22 13:16:54', '2014-09-22 13:16:54'),
(21, '13BO0011', 'Road Upgrading (Gravel to Paved) based on Gravel Road Strategies, Traffic Benchmark for Upgrading to Paved Road Standard (HDM-4 Project Analysis)(MFO-2) Intermittent Section, Aritao-Quirino, Kasibu, Nueva Vizcaya', 'Dine Kasibu ', NULL, '', NULL, 1, '2014-09-22 13:21:53', '2014-09-22 13:21:53'),
(22, '14CK0009', 'Rehabilitation of Dike along Sapang Cauayan, Sta 0+000 to Sta 0+560, Mabalacat,Pampanga and Bamban Tarlac', 'Bamban Tarlac', NULL, '', NULL, 1, '2014-09-22 13:28:04', '2014-09-22 13:28:04'),
(23, '12ZO0037- Mancatian Porac', 'Cluster No. RB41, Repair/Rehab of Various Roads Section in N.E. I & Rehab of Mancatian Bridge (Protection Works on Exposed Piers) in Pampanga 2nd, N.E. & Pampanga Province under POPSTIRP', 'Mancatian Porac Pampanga', NULL, '', NULL, 1, '2014-09-22 13:34:18', '2014-09-22 14:46:56'),
(24, '12ZO0037 - Pantabangan NE', 'Cluster No. RB41 Repair/Rehab of Various Roads Section in NE I & Rehab of Mancatian Bridge (Protection Works on Exposed Piers) in Pampanga 2nd, NE & Pampanga Province under POPSTIRP', 'Pantabangan Nueva Ecija', NULL, '', NULL, 1, '2014-09-22 13:37:50', '2014-09-22 14:44:44'),
(25, 'PROJ-00023', 'test', 'test', NULL, 'test', NULL, 1, '2014-11-04 18:13:53', '2014-11-04 18:37:54'),
(26, 'PROJ-00024', 'tesad', 'asdas', NULL, 'dasdasd', NULL, 1, '2014-11-04 18:27:50', '2014-11-04 18:39:23'),
(27, 'PROJ-00025', 'TEST', 'TEST', NULL, 'TEST', NULL, 1, '2014-11-13 01:17:00', '2014-11-13 01:17:00'),
(28, 'PROJ-00026', 'wqe', 'qwe', NULL, 'qwe', NULL, 1, '2014-11-13 01:44:39', '2014-11-13 01:44:39');

-- --------------------------------------------------------

--
-- Table structure for table `project_sites`
--

CREATE TABLE IF NOT EXISTS `project_sites` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `projectId` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(500) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE IF NOT EXISTS `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(100) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(500) DEFAULT NULL,
  `visible` int(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=14 ;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `code`, `name`, `description`, `visible`, `created`, `modified`) VALUES
(1, 'superuser', 'Superuser', 'System Administrator (Superuser)', 1, '2014-09-02 00:00:00', '2014-09-10 19:01:55'),
(2, 'admin', 'Administrator', 'Administrative User (Full Control)', 1, '2014-09-02 00:00:00', '2014-09-10 19:02:15'),
(3, 'user', 'User', 'Common Users (Limited Access)', 1, '2014-09-02 00:00:00', '2014-09-10 19:04:39'),
(4, 'mr_approver', 'Material Requisition Approver', 'The user who approves material requisition', 1, '2014-09-19 00:00:00', '2014-09-20 10:00:11'),
(5, 'po_approver', 'Purchase Order Approver', 'The user who approves purchase order', 1, '2014-09-20 09:59:14', '2014-09-20 09:59:14'),
(6, 'rs_approver', 'Request Slip Approver', 'The user who approved request slip', 1, '2014-09-20 09:59:41', '2014-09-20 09:59:41'),
(7, 'hr_admin', 'HR Admin', NULL, 1, '2014-09-30 00:00:00', '2014-09-30 00:00:00'),
(8, 'warehouse_admin', 'Warehouse Admin', NULL, 1, '2014-10-08 00:00:00', '2014-10-08 00:00:00'),
(9, 'purchasing_admin', 'Purchasing Admin', NULL, 1, '2014-10-15 00:00:00', '2014-10-15 00:00:00'),
(10, 'accounting_admin', 'Accounting Admin', NULL, 1, NULL, NULL),
(11, 'maintenance_admin', 'Maintenance Admin', NULL, 1, NULL, NULL),
(12, 'site_admin', 'Site Admin', NULL, 1, NULL, NULL),
(13, 'engineering_admin', 'Engineering Admin', 'Engineering Admin', 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `seminars`
--

CREATE TABLE IF NOT EXISTS `seminars` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(1000) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `seminars`
--

INSERT INTO `seminars` (`id`, `name`, `description`, `date`, `visible`, `created`, `modified`) VALUES
(1, 'Seminar 1', 'test datas', '2014-09-30', 1, '2014-09-30 00:00:00', '2014-10-14 13:47:54'),
(2, 'Seminar 2', 'test', NULL, 1, '2014-10-14 13:44:51', '2014-10-14 13:48:03'),
(3, 'test', 'TIME: 3:00PM ', NULL, 1, '2014-10-14 20:26:45', '2014-10-14 20:26:57');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE IF NOT EXISTS `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(30) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `value` varchar(255) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=26 ;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `code`, `name`, `value`, `visible`, `created`, `modified`) VALUES
(1, 'company-name', 'Company Name', 'Northern Builders', 1, NULL, '2014-11-14 04:58:14'),
(2, 'address', 'Address', 'North, Tarlac City, Tarlac', 1, NULL, '2014-10-23 04:21:38'),
(3, 'logo', 'Logo', NULL, 1, NULL, NULL),
(4, 'email', 'Email', NULL, 1, NULL, NULL),
(5, 'telephone', 'Telephone', '+63 00 000 0000', 1, NULL, '2014-10-23 04:21:53'),
(6, 'fax', 'Fax', NULL, 1, NULL, NULL),
(7, 'chairman', 'Chairman', NULL, 1, NULL, NULL),
(8, 'general-manager', 'General Manager', NULL, 1, NULL, NULL),
(11, 'econs', 'Econs', 'NORTHERN BUILDERS', 1, NULL, '2014-11-29 05:59:21'),
(12, 'system-title', 'System Title', 'CONSTRUCTION MANAGEMENT SYSTEM', 1, NULL, '2014-11-25 01:47:13'),
(14, 'qwe', 'Qwe', 'asd', 0, '2015-06-03 19:03:34', '2015-06-03 19:06:41'),
(15, 'aasd', 'Aasd', 'asd', 0, '2015-06-03 19:04:09', '2015-06-03 19:06:32'),
(16, 'aasds', 'Aasds', 'asdasd', 0, '2015-06-03 19:04:17', '2015-06-03 19:06:37'),
(17, 'test', 'Test', 'data', 0, '2015-06-03 20:12:39', '2015-06-03 20:12:46'),
(18, 'admin-system-title', 'Admin System Title', '', 1, '2015-06-04 21:11:06', '2015-06-04 21:11:06'),
(19, 'accounting-system-title', 'Accounting System Title', 'ACCOUNTING MANAGEMENT', 1, '2015-06-04 21:12:53', '2015-06-04 21:12:53'),
(20, 'engineering-system-title', 'Engineering System Title', 'ENGINEERING MANAGEMENT', 1, '2015-06-04 21:13:43', '2015-06-04 21:13:43'),
(21, 'maintenance-system-title', 'Maintenance System Title', 'MAINTENANCE MANAGEMENT', 1, '2015-06-04 21:14:16', '2015-06-04 21:14:16'),
(22, 'hr-system-title', 'Human Resource System Title', 'HUMAN RESOURCE MANAGEMENT', 1, '2015-06-04 21:14:50', '2015-06-04 21:14:50'),
(23, 'purchasing-system-title', 'Purchasing System Title', 'PURCHASING MANAGEMENT', 1, '2015-06-07 00:13:59', '2015-06-07 00:13:59'),
(25, 'warehouse-system-title', 'Warehouse System Title', 'WAREHOUSE MANAGEMENT', 1, '2015-06-07 00:29:16', '2015-06-07 00:29:16');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE IF NOT EXISTS `suppliers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `contactNumber` varchar(55) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `visible` tinyint(1) NOT NULL DEFAULT '1',
  `modified` datetime DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=16 ;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `name`, `contactNumber`, `address`, `visible`, `modified`, `created`) VALUES
(1, 'Resto Supplier 1', '09223655632', 'Balintawak', 1, '2015-06-04 20:13:29', '2015-06-04 20:13:29'),
(5, 'Resto Supplier 2', NULL, NULL, 1, '2015-06-04 20:38:25', '2015-06-04 20:38:25'),
(6, 'Resto Supplier 3', NULL, NULL, 1, '2015-06-04 20:38:31', '2015-06-04 20:38:31'),
(7, 'Resto Supplier 4', NULL, NULL, 1, '2015-06-04 20:38:53', '2015-06-04 20:38:53'),
(8, 'xxx', NULL, NULL, 0, '2015-06-04 20:39:48', '2015-06-04 20:39:19'),
(9, 'Xxx', NULL, NULL, 0, '2015-06-04 20:43:15', '2015-06-04 20:42:54'),
(10, 'Bar Supplier 1', NULL, NULL, 1, '2015-06-04 20:55:35', '2015-06-04 20:55:35'),
(11, 'Bar Supplier 2', NULL, NULL, 1, '2015-06-04 20:56:53', '2015-06-04 20:56:53'),
(12, 'Bar Supplier 3', NULL, NULL, 1, '2015-06-04 20:57:01', '2015-06-04 20:57:01'),
(13, 'Bar Supplier 4', NULL, NULL, 1, '2015-06-04 21:02:39', '2015-06-04 21:02:39'),
(14, 'Xxxx', NULL, NULL, 0, '2015-06-04 21:02:55', '2015-06-04 21:02:52'),
(15, 'Supplier 6', '0', NULL, 0, '2015-06-08 08:49:28', '2015-06-08 08:48:00');

-- --------------------------------------------------------

--
-- Table structure for table `supplier_items`
--

CREATE TABLE IF NOT EXISTS `supplier_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(2500) DEFAULT NULL,
  `price` int(11) DEFAULT NULL,
  `supplierId` int(11) DEFAULT NULL,
  `visible` tinyint(1) NOT NULL DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `trainings`
--

CREATE TABLE IF NOT EXISTS `trainings` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(1500) DEFAULT NULL,
  `is_visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  `date` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `trainings`
--

INSERT INTO `trainings` (`id`, `name`, `description`, `is_visible`, `created`, `modified`, `date`) VALUES
(1, 'Training 1', 'Computer Literation', 1, NULL, NULL, NULL);

-- --------------------------------------------------------

-- --------------------------------------------------------

--
-- Table structure for table `labors`
--

CREATE TABLE IF NOT EXISTS `labors` (
  `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(1500) DEFAULT NULL,
  `is_visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  `date` date DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

--
-- Dumping data for table `labors`
--

INSERT INTO `labors` (`id`, `name`, `description`, `is_visible`, `created`, `modified`, `date`) VALUES
(1, 'Labor 1', 'Computer Literation', 1, NULL, NULL, NULL);

-- --------------------------------------------------------

-- --------------------------------------------------------

--
-- Table structure for table `leaves`
--

CREATE TABLE IF NOT EXISTS `leaves` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(1000) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `leaves`
--

INSERT INTO `leaves` (`id`, `name`, `description`, `date`, `visible`, `created`, `modified`) VALUES
(1, 'Seminar 1', 'test datas', '2014-09-30', 1, '2014-09-30 00:00:00', '2014-10-14 13:47:54'),
(2, 'Seminar 2', 'test', NULL, 1, '2014-10-14 13:44:51', '2014-10-14 13:48:03'),
(3, 'test', 'TIME: 3:00PM ', NULL, 1, '2014-10-14 20:26:45', '2014-10-14 20:26:57');

-- --------------------------------------------------------
--
-- Table structure for table `transfer_requests`
--

CREATE TABLE IF NOT EXISTS `transfer_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(100) DEFAULT NULL,
  `requestedBy` int(11) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `date` datetime DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `transfer_request_items`
--

CREATE TABLE IF NOT EXISTS `transfer_request_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `transferRequestId` int(11) DEFAULT NULL,
  `employeeId` int(11) DEFAULT NULL,
  `from` varchar(255) DEFAULT NULL,
  `to` varchar(255) DEFAULT NULL,
  `effectivityDate` date DEFAULT NULL,
  `reason` varchar(500) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `lastName` varchar(255) DEFAULT NULL,
  `firstName` varchar(255) DEFAULT NULL,
  `middleName` varchar(255) DEFAULT NULL,
  `employeeId` int(11) DEFAULT NULL,
  `roleId` int(11) DEFAULT NULL,
  `developer` tinyint(1) DEFAULT '0',
  `highLevel` tinyint(1) NOT NULL DEFAULT '0',
  `activated` tinyint(1) DEFAULT '0',
  `image` varchar(2500) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=17 ;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `lastName`, `firstName`, `middleName`, `employeeId`, `roleId`, `developer`, `highLevel`, `activated`, `image`, `visible`, `created`, `modified`) VALUES
(1, 'red', '0cdac71c9d6d41786b98bd2804329d2be0554ecd', 'Anciro', 'Wilson', NULL, NULL, 1, 1, 0, 1, NULL, 1, '2014-10-13 00:00:00', '2015-06-11 02:52:54'),
(3, 'frontoffice', '5d00e235af81508fddf417255dcf511586738d41', 'Administrator', 'Front Office', NULL, NULL, NULL, 0, 0, 1, NULL, 1, NULL, '2015-06-06 18:04:10'),
(4, 'resto', '5d00e235af81508fddf417255dcf511586738d41', 'Administrator', 'Restaurant', NULL, NULL, NULL, 0, 0, 1, NULL, 1, NULL, '2015-06-05 16:30:24'),
(5, 'bar', '5d00e235af81508fddf417255dcf511586738d41', 'Administrator', 'Bar', NULL, NULL, NULL, 0, 0, 1, NULL, 1, NULL, '2015-05-26 09:32:13'),
(6, 'admin', '5d00e235af81508fddf417255dcf511586738d41', '-', '- Administrator', NULL, NULL, 2, 0, 0, 1, NULL, 1, '2014-10-13 00:00:00', '2015-06-06 09:43:49'),
(12, 'philip', '0cdac71c9d6d41786b98bd2804329d2be0554ecd', 'Ordiz', 'Philip', NULL, NULL, 2, 1, 0, 1, NULL, 1, '2015-06-03 18:19:29', '2015-06-06 19:40:01'),
(13, 'veron', '0cdac71c9d6d41786b98bd2804329d2be0554ecd', 'Baldos', 'Veronica', NULL, NULL, 2, 1, 0, 1, NULL, 1, '2015-06-03 18:19:53', '2015-06-05 16:03:25'),
(14, 'emil', '7ebcb5ec53f06daf126c4043f593e783fd520116', 'Lacson', 'Emiliano', NULL, NULL, 2, 1, 0, 1, NULL, 1, '2015-06-06 09:45:16', '2015-06-06 10:23:39'),
(15, 'anthony', 'c632fd08461ed3619f9b9234e128ace87bcc6d7b', 'Navasca', 'Anthony', NULL, NULL, 2, 1, 0, 1, NULL, 1, '2015-06-16 13:37:27', '2015-06-16 13:37:27');

-- --------------------------------------------------------

--
-- Table structure for table `user_permissions`
--

CREATE TABLE IF NOT EXISTS `user_permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `userId` int(11) DEFAULT NULL,
  `permissionId` int(11) DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=91 ;

--
-- Dumping data for table `user_permissions`
--

INSERT INTO `user_permissions` (`id`, `userId`, `permissionId`, `created`, `modified`) VALUES
(1, 3, 1, '2015-06-06 09:54:06', '2015-06-06 09:54:06'),
(5, 3, 5, '2015-06-06 09:54:06', '2015-06-06 09:54:06'),
(6, 3, 6, '2015-06-06 09:54:06', '2015-06-06 09:54:06'),
(9, 3, 9, '2015-06-06 09:54:06', '2015-06-06 09:54:06'),
(10, 3, 11, '2015-06-06 09:54:06', '2015-06-06 09:54:06'),
(11, 3, 57, '2015-06-06 10:07:08', '2015-06-06 10:07:08'),
(12, 3, 58, '2015-06-06 10:07:08', '2015-06-06 10:07:08'),
(13, 3, 59, '2015-06-06 10:07:08', '2015-06-06 10:07:08'),
(14, 3, 60, '2015-06-06 10:07:08', '2015-06-06 10:07:08'),
(15, 14, 1, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(16, 14, 2, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(17, 14, 3, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(18, 14, 4, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(19, 14, 5, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(20, 14, 6, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(21, 14, 7, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(22, 14, 8, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(23, 14, 9, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(24, 14, 10, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(25, 14, 11, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(26, 14, 12, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(27, 14, 13, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(28, 14, 14, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(29, 14, 15, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(30, 14, 16, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(31, 14, 17, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(32, 14, 18, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(33, 14, 19, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(34, 14, 20, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(35, 14, 21, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(36, 14, 22, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(37, 14, 23, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(38, 14, 24, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(39, 14, 25, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(40, 14, 26, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(41, 14, 27, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(42, 14, 28, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(43, 14, 29, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(44, 14, 30, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(45, 14, 31, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(46, 14, 32, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(47, 14, 33, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(48, 14, 34, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(49, 14, 35, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(50, 14, 36, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(51, 14, 37, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(52, 14, 38, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(53, 14, 39, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(54, 14, 40, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(55, 14, 41, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(56, 14, 42, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(57, 14, 43, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(58, 14, 44, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(59, 14, 45, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(60, 14, 46, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(61, 14, 47, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(62, 14, 48, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(63, 14, 49, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(64, 14, 50, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(65, 14, 51, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(66, 14, 52, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(67, 14, 53, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(68, 14, 54, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(69, 14, 55, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(70, 14, 56, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(71, 14, 57, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(72, 14, 58, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(73, 14, 59, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(74, 14, 60, '2015-06-06 10:08:04', '2015-06-06 10:08:04'),
(75, 3, 64, '2015-06-06 10:17:57', '2015-06-06 10:17:57'),
(76, 14, 61, '2015-06-06 10:18:05', '2015-06-06 10:18:05'),
(77, 14, 62, '2015-06-06 10:18:05', '2015-06-06 10:18:05'),
(78, 14, 63, '2015-06-06 10:18:05', '2015-06-06 10:18:05'),
(79, 14, 64, '2015-06-06 10:18:05', '2015-06-06 10:18:05'),
(80, 3, 2, '2015-06-06 10:20:02', '2015-06-06 10:20:02'),
(81, 3, 3, '2015-06-06 10:20:02', '2015-06-06 10:20:02'),
(82, 3, 4, '2015-06-06 10:20:02', '2015-06-06 10:20:02'),
(83, 3, 7, '2015-06-06 10:20:02', '2015-06-06 10:20:02'),
(84, 3, 8, '2015-06-06 10:20:02', '2015-06-06 10:20:02'),
(85, 3, 61, '2015-06-06 10:20:02', '2015-06-06 10:20:02'),
(86, 3, 62, '2015-06-06 10:20:02', '2015-06-06 10:20:02'),
(87, 3, 63, '2015-06-06 10:20:02', '2015-06-06 10:20:02'),
(88, 3, 65, '2015-06-06 10:55:57', '2015-06-06 10:55:57'),
(89, 3, 66, '2015-06-06 10:55:57', '2015-06-06 10:55:57'),
(90, 3, 67, '2015-06-06 12:59:54', '2015-06-06 12:59:54');

-- --------------------------------------------------------

--
-- Table structure for table `user_projects`
--

CREATE TABLE IF NOT EXISTS `user_projects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `userId` int(11) DEFAULT NULL,
  `expenseId` int(11) DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  `dateStart` date DEFAULT NULL,
  `dateEnd` date DEFAULT NULL,
  `canRequest` int(1) DEFAULT '0',
  `visible` int(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=28 ;

--
-- Dumping data for table `user_projects`
--

INSERT INTO `user_projects` (`id`, `userId`, `expenseId`, `role`, `dateStart`, `dateEnd`, `canRequest`, `visible`, `created`, `modified`) VALUES
(9, 2, 3, NULL, NULL, NULL, 1, 1, '2014-09-22 14:33:43', '2014-09-22 14:33:43'),
(10, 2, 1, NULL, NULL, NULL, 1, 1, '2014-09-22 14:33:45', '2014-09-22 14:33:45'),
(11, 2, 6, NULL, NULL, NULL, 1, 1, '2014-09-22 14:33:46', '2014-09-22 14:33:46'),
(12, 2, 21, NULL, NULL, NULL, 1, 1, '2014-09-22 14:34:23', '2014-09-22 14:34:23'),
(13, 2, 12, NULL, NULL, NULL, 1, 1, '2014-09-22 14:34:24', '2014-09-22 14:34:24'),
(14, 2, 10, NULL, NULL, NULL, 1, 1, '2014-09-22 14:34:25', '2014-09-22 14:34:25'),
(15, 2, 22, NULL, NULL, NULL, 1, 1, '2014-09-22 14:34:25', '2014-09-22 14:34:25'),
(16, 2, 9, NULL, NULL, NULL, 1, 1, '2014-09-22 14:34:26', '2014-09-22 14:34:26'),
(17, 2, 23, NULL, NULL, NULL, 1, 1, '2014-09-22 14:34:26', '2014-09-22 14:34:26'),
(18, 2, 16, NULL, NULL, NULL, 1, 1, '2014-09-22 14:34:26', '2014-09-22 14:34:26'),
(19, 2, 17, NULL, NULL, NULL, 1, 1, '2014-09-22 14:34:29', '2014-09-22 14:34:29'),
(20, 2, 14, NULL, NULL, NULL, 1, 1, '2014-09-22 14:34:29', '2014-09-22 14:34:29'),
(21, 2, 19, NULL, NULL, NULL, 1, 1, '2014-09-22 14:34:30', '2014-09-22 14:34:30'),
(22, 2, 13, NULL, NULL, NULL, 1, 1, '2014-09-22 14:34:33', '2014-09-22 14:34:33'),
(23, 2, 11, NULL, NULL, NULL, 1, 1, '2014-09-22 14:34:33', '2014-09-22 14:34:33'),
(24, 2, 15, NULL, NULL, NULL, 1, 1, '2014-09-22 14:34:35', '2014-09-22 14:34:35'),
(25, 2, 18, NULL, NULL, NULL, 1, 1, '2014-09-22 14:34:35', '2014-09-22 14:34:35'),
(26, 2, 24, NULL, NULL, NULL, 1, 1, '2014-09-22 14:34:36', '2014-09-22 14:34:36'),
(27, 2, 20, NULL, NULL, NULL, 1, 1, '2014-09-22 14:34:37', '2014-09-22 14:34:37');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
