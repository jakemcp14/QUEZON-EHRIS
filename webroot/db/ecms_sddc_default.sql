-- phpMyAdmin SQL Dump
-- version 4.1.14
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Jan 04, 2016 at 03:41 AM
-- Server version: 5.6.17
-- PHP Version: 5.5.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `ecms_sddc_default`
--

-- --------------------------------------------------------

--
-- Table structure for table `accounting_books`
--

CREATE TABLE IF NOT EXISTS `accounting_books` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(20) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(2500) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6 ;

--
-- Dumping data for table `accounting_books`
--

INSERT INTO `accounting_books` (`id`, `code`, `name`, `description`, `visible`, `created`, `modified`) VALUES
(1, 'revolving_fund', 'Revolving Fund', NULL, 1, NULL, NULL),
(2, 'cash_disbursement', 'Cash Disbursement', NULL, 1, NULL, NULL),
(3, 'cash_receipt', 'Cash Receipt', NULL, 1, NULL, NULL),
(4, 'general_journal', 'General Journal', NULL, 1, NULL, NULL),
(5, 'general_ledger', 'General Ledger', NULL, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `accounting_entries`
--

CREATE TABLE IF NOT EXISTS `accounting_entries` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branchId` int(3) DEFAULT NULL,
  `accounting_book_id` int(11) DEFAULT NULL,
  `code` varchar(20) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `explanation` varchar(1500) DEFAULT NULL,
  `member_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `amount` decimal(11,2) DEFAULT '0.00',
  `beginning_balance` tinyint(1) DEFAULT '0',
  `encoder` varchar(255) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `accounting_entry_logs`
--

CREATE TABLE IF NOT EXISTS `accounting_entry_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `table_name` varchar(255) DEFAULT NULL,
  `table_id` int(11) DEFAULT NULL,
  `accounting_entry_id` int(11) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `accounting_entry_subs`
--

CREATE TABLE IF NOT EXISTS `accounting_entry_subs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `accounting_entry_id` int(11) DEFAULT NULL,
  `account_id` int(11) DEFAULT NULL,
  `debit` decimal(11,2) DEFAULT '0.00',
  `credit` decimal(11,2) DEFAULT '0.00',
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `accounts`
--

CREATE TABLE IF NOT EXISTS `accounts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(20) DEFAULT NULL,
  `name` text,
  `description` varchar(500) DEFAULT NULL,
  `account_type_id` int(11) DEFAULT NULL,
  `account_header_id` int(11) DEFAULT NULL,
  `account_sup_id` int(11) DEFAULT NULL,
  `header` smallint(1) NOT NULL DEFAULT '0',
  `delete` tinyint(1) DEFAULT '1',
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=176 ;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `code`, `name`, `description`, `account_type_id`, `account_header_id`, `account_sup_id`, `header`, `delete`, `visible`, `created`, `modified`) VALUES
(1, '11100', 'Cash and Cash Equivalents', NULL, 1, NULL, 1, 0, 1, 1, '2015-12-26 21:34:53', '2015-12-26 21:34:53'),
(2, '11110', 'Cash on Hand', NULL, 1, NULL, 1, 1, 1, 1, '2015-12-26 21:34:53', '2015-12-26 21:34:53'),
(3, '11120', 'Checks & Other Cash Items (COCI)', NULL, 1, NULL, 1, 1, 1, 1, '2015-12-26 21:37:01', '2015-12-26 21:37:01'),
(4, '11130', 'Cash in Bank', NULL, 1, NULL, 1, 1, 1, 1, '2015-12-26 21:37:20', '2015-12-26 21:37:20'),
(5, '11140', 'Cash in Cooperative Federation', NULL, 1, NULL, 1, 1, 1, 1, '2015-12-26 21:37:39', '2015-12-26 21:37:39'),
(6, '11150', 'Petty Cash Fund', NULL, 1, NULL, 1, 1, 1, 1, '2015-12-26 21:37:55', '2015-12-26 21:37:55'),
(7, '11160', 'Revolving Fund', NULL, 1, NULL, 1, 1, 1, 1, '2015-12-26 21:38:10', '2015-12-26 21:38:10'),
(8, '11170', 'Change Fund', NULL, 1, NULL, 1, 1, 1, 1, '2015-12-26 21:38:23', '2015-12-26 21:38:23'),
(9, '11200', 'Investment at Fair Value through Profit or Loss', NULL, 1, NULL, 1, 0, 1, 1, '2015-12-26 21:39:13', '2015-12-26 21:39:13'),
(10, '11300', 'Held-to-Maturity (HTM) Financial Assets', NULL, 1, NULL, 1, 0, 1, 1, '2015-12-26 21:40:19', '2015-12-26 21:40:19'),
(11, '11310', 'Unamortized Discount/Premium - HTM', NULL, 1, NULL, 1, 10, 1, 1, '2015-12-26 21:41:00', '2015-12-26 21:41:00'),
(12, '11400', 'Available-for-Sale (AFS) Financial Assets', NULL, 1, NULL, 1, 0, 1, 1, '2015-12-26 21:41:29', '2015-12-26 21:41:29'),
(13, '11410', 'Accumulated Gains/Losses - AFS', NULL, 1, NULL, 1, 12, 1, 1, '2015-12-26 21:41:56', '2015-12-26 21:41:56'),
(14, '11420', 'Allowance for Probable Losses - AFS FA', NULL, 1, NULL, 1, 12, 1, 1, '2015-12-26 21:48:27', '2015-12-26 21:48:27'),
(15, '11500', 'Unquoted Debt Securities Classified As Loans', NULL, 1, NULL, 1, 0, 1, 1, '2015-12-26 22:03:14', '2015-12-26 22:03:14'),
(16, '11600', 'Investment in Non-Marketable Equity Securities (INMES)', NULL, 1, NULL, 1, 0, 1, 1, '2015-12-26 22:06:59', '2015-12-26 22:06:59'),
(17, '11610', 'Allowance for Probable Losses - INMES', NULL, 1, NULL, 1, 16, 1, 1, '2015-12-26 22:09:38', '2015-12-26 22:09:38'),
(18, '11700', 'Loans and Receivables', NULL, 1, NULL, 1, 0, 1, 1, '2015-12-26 22:10:20', '2015-12-26 22:10:20'),
(19, '11711', 'Loans Receivable - Current', NULL, 1, NULL, 1, 18, 1, 1, '2015-12-26 22:10:59', '2015-12-26 22:10:59'),
(20, '11712', 'Loans Receivable - Past Due', NULL, 1, NULL, 1, 18, 1, 1, '2015-12-26 22:11:15', '2015-12-26 22:11:15'),
(21, '11713', 'Loans Receivable Restructured', NULL, 1, NULL, 1, 18, 1, 1, '2015-12-26 22:11:57', '2015-12-26 22:11:57'),
(22, '11714', 'Loans Receivable - Loans in Litigation', NULL, 1, NULL, 1, 18, 1, 1, '2015-12-26 22:13:10', '2015-12-26 22:13:10'),
(23, '11715', 'Unearned Interests and Discounts', NULL, 1, NULL, 1, 18, 1, 1, '2015-12-26 22:13:35', '2015-12-26 22:13:35'),
(24, '11716', 'Allowance for Probable Losses on Loans', NULL, 1, NULL, 1, 18, 1, 1, '2015-12-26 22:14:15', '2015-12-26 22:14:15'),
(25, '11721', 'Accounts Receivables Trade - Current', NULL, 1, NULL, 1, 18, 1, 1, '2015-12-26 22:15:33', '2015-12-26 22:15:33'),
(26, '11722', 'Accounts Receivables Trade - Past Due', NULL, 1, NULL, 1, 18, 1, 1, '2015-12-26 22:16:06', '2015-12-26 22:16:06'),
(27, '11723', 'Accounts Receivables Trade - Restructured', NULL, 1, NULL, 1, 18, 1, 1, '2015-12-26 22:16:37', '2015-12-26 22:16:37'),
(28, '11724', 'Accounts Receivables Trade - in Litigation', NULL, 1, NULL, 1, 18, 1, 1, '2015-12-26 22:16:55', '2015-12-26 22:16:55'),
(29, '11725', 'Allowance for Probable Losses on Accounts Receivable Trade', NULL, 1, NULL, 1, 18, 1, 1, '2015-12-26 22:17:33', '2015-12-26 22:17:33'),
(30, '11730', 'Installment Receivables - Current', NULL, 1, NULL, 1, 18, 1, 1, '2015-12-26 22:19:10', '2015-12-26 22:19:10'),
(31, '11731', 'Installment Receivables - Past Due', NULL, 1, NULL, 1, 18, 1, 1, '2015-12-26 22:19:24', '2015-12-26 22:19:24'),
(32, '11733', 'Installment Receivables - Restructured', NULL, 1, NULL, 1, 18, 1, 1, '2015-12-26 22:19:33', '2015-12-26 22:19:33'),
(33, '11734', 'Installment Receivables - in Litigation', NULL, 1, NULL, 1, 18, 1, 1, '2015-12-26 22:19:46', '2015-12-26 22:19:46'),
(34, '11735', 'Allowance for Probable Losses on Installment Receivables', NULL, 1, NULL, 1, 18, 1, 1, '2015-12-26 22:20:33', '2015-12-26 22:20:33'),
(35, '11736', 'Unrealized Gross Margin', NULL, 1, NULL, 1, 18, 1, 1, '2015-12-26 22:20:51', '2015-12-26 22:20:51'),
(36, '11740', 'Sales Contract Receivable', NULL, 1, NULL, 1, 0, 1, 1, '2015-12-26 22:21:23', '2015-12-26 22:21:23'),
(37, '11741', 'Allowance for Probable Losses - Sales Contract Receivables', NULL, 1, NULL, 1, 36, 1, 1, '2015-12-26 22:24:46', '2015-12-26 22:24:46'),
(38, '11750', 'Advances to Officers, Employees and Members', NULL, 1, NULL, 1, 36, 1, 1, '2015-12-26 22:25:15', '2015-12-26 22:25:15'),
(39, '11760', 'Due from Accountable Officers and Employees', NULL, 1, NULL, 1, 36, 1, 1, '2015-12-26 22:25:40', '2015-12-26 22:25:40'),
(40, '11770', 'Finance Lease Receivable', NULL, 1, NULL, 1, 36, 1, 1, '2015-12-26 22:26:29', '2015-12-26 22:26:29'),
(41, '11780', 'Other Current Receivables', NULL, 1, NULL, 1, 36, 1, 1, '2015-12-26 22:26:49', '2015-12-26 22:26:49'),
(42, '11800', 'Inventories', NULL, 1, NULL, 1, 0, 1, 1, '2015-12-26 22:27:08', '2015-12-26 22:27:08'),
(43, '11810', 'Merchandise Inventory', NULL, 1, NULL, 1, 42, 1, 1, '2015-12-26 22:27:49', '2015-12-26 22:27:49'),
(44, '11820', 'Repossessed Inventories', NULL, 1, NULL, 1, 42, 1, 1, '2015-12-26 22:28:13', '2015-12-26 22:28:13'),
(45, '11830', 'Spare Parts/Materials & Other Goods Inventory', NULL, 1, NULL, 1, 42, 1, 1, '2015-12-26 22:28:43', '2015-12-26 22:28:43'),
(46, '11840', 'Raw Materials Inventory', NULL, 1, NULL, 1, 42, 1, 1, '2015-12-26 22:29:03', '2015-12-26 22:29:03'),
(47, '11850', 'Work in Process Inventory', NULL, 1, NULL, 1, 42, 1, 1, '2015-12-26 22:29:20', '2015-12-26 22:29:20'),
(48, '11860', 'Finished Goods Inventory', NULL, 1, NULL, 1, 42, 1, 1, '2015-12-26 22:29:34', '2015-12-26 22:29:34'),
(49, '11870', 'Agricultural Produce', NULL, 1, NULL, 1, 42, 1, 1, '2015-12-26 22:29:51', '2015-12-26 22:29:51'),
(50, '11880', 'Equipment for Lease Inventory', NULL, 1, NULL, 1, 42, 1, 1, '2015-12-26 22:30:15', '2015-12-26 22:30:15'),
(51, '11890', 'Allowance for the Decline in Value of Inventory', NULL, 1, NULL, 1, 42, 1, 1, '2015-12-26 22:30:50', '2015-12-26 22:30:50'),
(52, '11900', 'Biological Assets', NULL, 1, NULL, 1, 0, 1, 1, '2015-12-27 05:39:41', '2015-12-27 05:39:41'),
(53, '12000', 'Other Current Assets', NULL, 1, NULL, 1, 0, 1, 1, '2015-12-27 05:42:22', '2015-12-27 05:42:22'),
(54, '12100', 'Input Tax', NULL, 1, NULL, 1, 53, 1, 1, '2015-12-27 05:45:02', '2015-12-27 05:45:02'),
(55, '12200', 'Deposit to Suppliers', NULL, 1, NULL, 1, 53, 1, 1, '2015-12-27 05:45:23', '2015-12-27 05:45:23'),
(56, '12300', 'Unused Supplies', NULL, 1, NULL, 1, 53, 1, 1, '2015-12-27 05:45:42', '2015-12-27 05:45:42'),
(57, '12400', 'Prepaid Expenses', NULL, 1, NULL, 1, 53, 1, 1, '2015-12-27 05:45:54', '2015-12-27 05:45:54'),
(58, '13100', 'Held-to-Maturity (HTM) Financial Assets', NULL, 1, NULL, 2, 0, 1, 1, '2015-12-27 05:47:07', '2015-12-27 05:47:07'),
(59, '13110', 'Un-amortized Discount/Premium - HTM', NULL, 1, NULL, 2, 58, 1, 1, '2015-12-27 05:48:09', '2015-12-27 05:48:09'),
(60, '13120', 'Allowance for Probable Losses - HTM-LT FA', NULL, 1, NULL, 2, 58, 1, 1, '2015-12-27 05:48:50', '2015-12-27 05:48:50'),
(61, '13200', 'Available-for-Sale (AFS) Financial Assets', NULL, 1, NULL, 2, 0, 1, 1, '2015-12-27 05:49:49', '2015-12-27 05:49:49'),
(62, '13210', 'Accumulated Gains/Losses - AFS', NULL, 1, NULL, 2, 61, 1, 1, '2015-12-27 05:50:22', '2015-12-27 05:50:22'),
(63, '13220', 'Allowance for Probable Losses - AFS FA', NULL, 1, NULL, 2, 61, 1, 1, '2015-12-27 05:50:57', '2015-12-27 05:50:57'),
(64, '13300', 'Unquoted Debt Securities Classified As Loans', NULL, 1, NULL, 2, 0, 1, 1, '2015-12-27 05:51:30', '2015-12-27 05:51:30'),
(65, '13400', 'Investment in Non-Marketable Equity Securities (INMES)', NULL, 1, NULL, 2, 0, 1, 1, '2015-12-27 05:51:56', '2015-12-27 05:51:56'),
(66, '13410', 'Allowance for Probable Losses - INMES', NULL, 1, NULL, 2, 65, 1, 1, '2015-12-27 05:52:21', '2015-12-27 05:52:21'),
(67, '13500', 'Investment in Subsidiaries/Associates and Joint Ventures', NULL, 1, NULL, 2, 0, 1, 1, '2015-12-27 05:53:21', '2015-12-27 05:53:21'),
(68, '13600', 'Investment Property', NULL, 1, NULL, 2, 0, 1, 1, '2015-12-27 05:53:32', '2015-12-27 05:53:32'),
(69, '13610', 'Investment Property - Land', NULL, 1, NULL, 2, 68, 1, 1, '2015-12-27 05:53:54', '2015-12-27 05:53:54'),
(70, '13620', 'Investment Property - Building', NULL, 1, NULL, 2, 68, 1, 1, '2015-12-27 05:54:09', '2015-12-27 05:54:09'),
(71, '13630', 'Accumulated Depreciation & Impairment - Investment Property-Bldg.', NULL, 1, NULL, 2, 68, 1, 1, '2015-12-27 05:59:04', '2015-12-27 05:59:04'),
(72, '13700', 'Real and Other Properties Acquired (ROPA)', NULL, 1, NULL, 2, 0, 1, 1, '2015-12-27 06:00:16', '2015-12-27 06:00:16'),
(73, '13710', 'Allowance for Probable Losses - ROPA', NULL, 1, NULL, 2, 72, 1, 1, '2015-12-27 06:02:39', '2015-12-27 06:02:39'),
(74, '14000', 'Property, Plant and Equipment', NULL, 1, NULL, 2, 0, 1, 1, '2015-12-27 06:03:10', '2015-12-27 06:03:10'),
(75, '14110', 'Land', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:04:02', '2015-12-27 06:04:02'),
(76, '14111', 'Accumulated Impairment Loss', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:04:25', '2015-12-27 06:04:25'),
(77, '14120', 'Land Improvements', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:04:41', '2015-12-27 06:04:41'),
(78, '14121', 'Accumulated Depreciation - Land Improvements', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:05:09', '2015-12-27 06:05:09'),
(79, '14130', 'Building and Improvements', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:05:26', '2015-12-27 06:05:26'),
(80, '14131', 'Accumulated Depreciation - Building and Improvements', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:05:42', '2015-12-27 06:05:42'),
(81, '14140', 'Building on Leased/Usufruct Land', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:06:34', '2015-12-27 06:06:34'),
(82, '14141', 'Accumulated Depreciation - Building on Leased/Usufruct Land', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:07:03', '2015-12-27 06:07:03'),
(83, '14150', 'Utility Plant', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:07:29', '2015-12-27 06:07:29'),
(84, '14151', 'Accumulated Depreciation - Utility Plant', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:07:41', '2015-12-27 06:07:41'),
(85, '14160', 'Property, Plant & Equipment - Under Finance Lease', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:08:23', '2015-12-27 06:08:23'),
(86, '14161', 'Accumulated Depreciation - Property, Plant & Equipment - Under Finance Lease', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:08:41', '2015-12-27 06:08:41'),
(87, '14170', 'Construction in Progress', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:09:10', '2015-12-27 06:09:10'),
(88, '14180', 'Furniture, Fixtures & Equipment (FFE)', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:09:35', '2015-12-27 06:09:35'),
(89, '14181', 'Accumulated Depreciation - FFE', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:09:50', '2015-12-27 06:09:50'),
(90, '14190', 'Machineries, Tools and Equipment', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:10:26', '2015-12-27 06:10:26'),
(91, '14191', 'Accumulated Depreciation - Machineries, Tools and Equipment', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:10:37', '2015-12-27 06:10:37'),
(92, '14200', 'Kitchen, Canteen & Catering Equipment/Utensils', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:11:21', '2015-12-27 06:11:21'),
(93, '14201', 'Accumulated Depreciation - Kitchen, Canteen & Catering Equipment/Utensils', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:11:30', '2015-12-27 06:11:30'),
(94, '14210', 'Transportation Equipment', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:12:07', '2015-12-27 06:12:07'),
(95, '14211', 'Accumulated Depreciation - Transportation Equipment', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:12:22', '2015-12-27 06:12:22'),
(96, '14220', 'Linens and Uniforms', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:12:40', '2015-12-27 06:12:40'),
(97, '14221', 'Accumulated Depreciation - Linens and Uniforms', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:12:47', '2015-12-27 06:12:47'),
(98, '14230', 'Nursery/Greenhouses', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:13:03', '2015-12-27 06:13:03'),
(99, '14231', 'Accumulated Depreciation - Nursery/Greenhouses', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:13:11', '2015-12-27 06:13:11'),
(100, '14240', 'Leasehold Rights & Improvements', NULL, 1, NULL, 2, 74, 1, 1, '2015-12-27 06:13:34', '2015-12-27 06:13:34'),
(101, '15100', 'Biological Assets-Animals', NULL, 1, NULL, 2, 0, 1, 1, '2015-12-27 06:14:19', '2015-12-27 06:14:19'),
(102, '15101', 'Accumulated Depreciation - Biological Assets-Animals', NULL, 1, NULL, 2, 101, 1, 1, '2015-12-27 06:15:23', '2015-12-27 06:15:23'),
(103, '15200', 'Biological Assets-Plants', NULL, 1, NULL, 2, 0, 1, 1, '2015-12-27 06:15:54', '2015-12-27 06:15:54'),
(104, '15201', 'Accumulated Depreciation - Biological Assets-Plants', NULL, 1, NULL, 2, 103, 1, 1, '2015-12-27 06:16:17', '2015-12-27 06:16:17'),
(105, '16000', 'Intangible Assets', NULL, 1, NULL, 2, 0, 1, 1, '2015-12-27 06:16:33', '2015-12-27 06:16:33'),
(106, '16100', 'Franchise', NULL, 1, NULL, 2, 105, 1, 1, '2015-12-27 06:16:48', '2015-12-27 06:16:48'),
(107, '16200', 'Franchise Cost', NULL, 1, NULL, 2, 105, 1, 1, '2015-12-27 06:54:20', '2015-12-27 06:54:20'),
(108, '16300', 'Copyright', NULL, 1, NULL, 2, 105, 1, 1, '2015-12-27 06:54:35', '2015-12-27 06:54:35'),
(109, '16400', 'Patent', NULL, 1, NULL, 2, 105, 1, 1, '2015-12-27 06:54:43', '2015-12-27 06:54:43'),
(110, '17000', 'Other Non-Current Assets', NULL, 1, NULL, 2, 0, 1, 1, '2015-12-27 06:55:12', '2015-12-27 06:55:12'),
(111, '17100', 'Cooperative Development  Cost', NULL, 1, NULL, 2, 110, 1, 1, '2015-12-27 06:55:46', '2015-12-27 06:55:46'),
(112, '17200', 'Product/Business Development Cost', NULL, 1, NULL, 2, 110, 1, 1, '2015-12-27 06:57:18', '2015-12-27 06:57:18'),
(113, '17300', 'Computerization Cost', NULL, 1, NULL, 2, 110, 1, 1, '2015-12-27 06:57:35', '2015-12-27 06:57:35'),
(114, '17400', 'Other Funds and Deposits', NULL, 1, NULL, 2, 110, 1, 1, '2015-12-27 06:57:49', '2015-12-27 06:57:49'),
(115, '17500', 'Finance Lease Receivable', NULL, 1, NULL, 2, 110, 1, 1, '2015-12-27 06:58:07', '2015-12-27 06:58:07'),
(116, '17600', 'Due from Head Office/Branch/Subsidiary', NULL, 1, NULL, 2, 110, 1, 1, '2015-12-27 06:58:39', '2015-12-27 06:58:39'),
(117, '17700', 'Assets Held for Sale', NULL, 1, NULL, 2, 110, 1, 1, '2015-12-27 06:58:55', '2015-12-27 06:58:55'),
(118, '17800', 'Deposit on Returnable Containers', NULL, 1, NULL, 2, 110, 1, 1, '2015-12-27 06:59:18', '2015-12-27 06:59:18'),
(119, '17900', 'Miscellaneous Assets', NULL, 1, NULL, 2, 110, 1, 1, '2015-12-27 06:59:36', '2015-12-27 06:59:36'),
(120, '21100', 'Saving Deposits', NULL, 2, NULL, 3, 0, 1, 1, '2015-12-27 07:04:40', '2015-12-27 07:04:40'),
(121, '21200', 'Time Deposits', NULL, 2, NULL, 3, 0, 1, 1, '2015-12-27 07:10:32', '2015-12-27 07:10:32'),
(122, '21300', 'Accounts Payable - Trade', NULL, 2, NULL, 3, 0, 1, 1, '2015-12-27 07:11:03', '2015-12-27 07:11:03'),
(123, '21400', 'Accounts Payable - Non-Trade', NULL, 2, NULL, 3, 0, 1, 1, '2015-12-27 07:11:15', '2015-12-27 07:11:15'),
(124, '21500', 'Loans Payable - Current', NULL, 2, NULL, 3, 0, 1, 1, '2015-12-27 07:11:33', '2015-12-27 07:11:33'),
(125, '21600', 'Finance Lease Payable - Current', NULL, 2, NULL, 3, 0, 1, 1, '2015-12-27 07:11:51', '2015-12-27 07:11:51'),
(126, '21700', 'Due to Regulatory Agencies', NULL, 2, NULL, 3, 0, 1, 1, '2015-12-27 07:12:07', '2015-12-27 07:12:07'),
(127, '21800', 'Cash Bond Payable', NULL, 2, NULL, 3, 0, 1, 1, '2015-12-27 07:12:27', '2015-12-27 07:12:27'),
(128, '21900', 'SSS/ECC/Philhealth/Pag-ibig Premium Contributions Payable', NULL, 2, NULL, 3, 0, 1, 1, '2015-12-27 07:13:18', '2015-12-27 07:13:18'),
(129, '22000', 'SSS/Pag-ibig Loans Payable', NULL, 2, NULL, 3, 0, 1, 1, '2015-12-27 07:13:42', '2015-12-27 07:13:42'),
(130, '22100', 'Withholding Tax Payable', NULL, 2, NULL, 3, 0, 1, 1, '2015-12-27 07:14:01', '2015-12-27 07:14:01'),
(131, '22200', 'Output Tax', NULL, 2, NULL, 3, 0, 1, 1, '2015-12-27 07:14:16', '2015-12-27 07:14:16'),
(132, '22300', 'VAT Payable', NULL, 2, NULL, 3, 0, 1, 1, '2015-12-27 07:14:36', '2015-12-27 07:14:36'),
(133, '22400', 'Accrued Expenses', NULL, 2, NULL, 3, 0, 1, 1, '2015-12-27 07:14:54', '2015-12-27 07:14:54'),
(134, '22500', 'Interest on Share Capital Payable', NULL, 2, NULL, 3, 0, 1, 1, '2015-12-27 07:15:19', '2015-12-27 07:15:19'),
(135, '22600', 'Patronage Refund Payable', NULL, 2, NULL, 3, 0, 1, 1, '2015-12-27 07:15:38', '2015-12-27 07:15:38'),
(136, '22700', 'Due to Union/Federation (CETF)', NULL, 2, NULL, 3, 0, 1, 1, '2015-12-27 07:16:02', '2015-12-27 07:16:02'),
(137, '22800', 'Deposit from Customers', NULL, 2, NULL, 3, 0, 1, 1, '2015-12-27 07:16:16', '2015-12-27 07:16:16'),
(138, '22900', 'Advances from Customers', NULL, 2, NULL, 3, 0, 1, 1, '2015-12-27 07:16:26', '2015-12-27 07:16:26'),
(139, '23000', 'School Program Support Fund Payable', NULL, 2, NULL, 3, 0, 1, 1, '2015-12-27 07:16:45', '2015-12-27 07:16:45'),
(140, '23100', 'Other Current Liabilities', NULL, 2, NULL, 3, 0, 1, 1, '2015-12-27 07:17:01', '2015-12-27 07:17:01'),
(141, '24000', 'Non-Current Liabilities', NULL, 2, NULL, 4, 0, 1, 0, '2015-12-27 07:17:40', '2015-12-27 07:17:40'),
(142, '24100', 'Loans Payable', NULL, 2, NULL, 4, 0, 1, 1, '2015-12-27 07:17:54', '2015-12-27 07:17:54'),
(143, '24200', 'Discounts on Loans Payable', NULL, 2, NULL, 4, 0, 1, 1, '2015-12-27 07:18:14', '2015-12-27 07:18:14'),
(144, '24300', 'Bonds Payable', NULL, 2, NULL, 4, 0, 1, 1, '2015-12-27 07:18:32', '2015-12-27 07:18:32'),
(145, '24400', 'Unamortized Bond Discount/Premium', NULL, 2, NULL, 4, 144, 1, 1, '2015-12-27 07:19:20', '2015-12-27 07:19:20'),
(146, '24500', 'Revolving Capital Payable', NULL, 2, NULL, 4, 0, 1, 1, '2015-12-27 07:19:45', '2015-12-27 07:19:45'),
(147, '24600', 'Retirement Fund Payable', NULL, 2, NULL, 4, 0, 1, 1, '2015-12-27 07:20:03', '2015-12-27 07:20:03'),
(148, '24700', 'Finance Lease Payable - Long Term', NULL, 2, NULL, 4, 0, 1, 1, '2015-12-27 07:20:55', '2015-12-27 07:20:55'),
(149, '24800', 'Other Non-Current Liabilities', NULL, 2, NULL, 4, 0, 1, 1, '2015-12-27 07:23:04', '2015-12-27 07:23:04'),
(150, '24810', 'Project Subsidy Fund', NULL, 2, NULL, 4, 149, 1, 1, '2015-12-27 07:23:27', '2015-12-27 07:23:27'),
(151, '24820', 'Members Benefit and Other Funds Payable', NULL, 2, NULL, 4, 149, 1, 1, '2015-12-27 07:27:25', '2015-12-27 07:27:25'),
(152, '24830', 'Due from Head Office/Branch/Subsidiary', NULL, 2, NULL, 4, 149, 1, 1, '2015-12-27 07:28:03', '2015-12-27 07:28:03'),
(153, '24840', 'Other Non-Current Liabilities', NULL, 2, NULL, 4, 149, 1, 1, '2015-12-27 07:28:26', '2015-12-27 07:28:26'),
(154, '30110', 'Authorized Share Capital - Common', NULL, 3, NULL, NULL, 0, 1, 1, '2015-12-27 07:36:46', '2015-12-27 07:36:46'),
(155, '30120', 'Unissued Share Capital - Common', NULL, 3, NULL, NULL, 0, 1, 1, '2015-12-27 07:37:02', '2015-12-27 07:37:02'),
(156, '30130', 'Susbscribed Share Capital - Common', NULL, 3, NULL, NULL, 0, 1, 1, '2015-12-27 07:37:25', '2015-12-27 07:37:25'),
(157, '30140', 'Subscription Receivable - Common', NULL, 3, NULL, NULL, 0, 1, 1, '2015-12-27 07:38:10', '2015-12-27 07:38:10'),
(158, '30150', 'Paid-up Share Capital - Common', NULL, 3, NULL, NULL, 0, 1, 1, '2015-12-27 07:38:35', '2015-12-27 07:38:35'),
(159, '30160', 'Treasury Shares Capital - Common', NULL, 3, NULL, NULL, 0, 1, 1, '2015-12-27 07:38:53', '2015-12-27 07:38:53'),
(160, '30170', 'Authorized Shared Capital - Preferred', NULL, 3, NULL, NULL, 0, 1, 1, '2015-12-27 07:39:18', '2015-12-27 07:39:18'),
(161, '30180', 'Unissued Shared Capital - Preferred', NULL, 3, NULL, NULL, 0, 1, 1, '2015-12-27 07:39:31', '2015-12-27 07:39:31'),
(162, '30190', 'Subscribed Shared Capital - Preferred', NULL, 3, NULL, NULL, 0, 1, 1, '2015-12-27 07:41:30', '2015-12-27 07:41:30'),
(163, '30200', 'Subscription Receivable - Preferred', NULL, 3, NULL, NULL, 0, 1, 1, '2015-12-27 07:42:04', '2015-12-27 07:42:04'),
(164, '30210', 'Paid-up Share Capital - Preferred', NULL, 3, NULL, NULL, 0, 1, 1, '2015-12-27 07:42:21', '2015-12-27 07:42:21'),
(165, '30220', 'Treasury Share Capital - Preferred', NULL, 3, NULL, NULL, 0, 1, 1, '2015-12-27 07:42:41', '2015-12-27 07:42:41'),
(166, '30230', 'Deposit for Share Capital Subscription', NULL, 3, NULL, NULL, 0, 1, 1, '2015-12-27 07:43:07', '2015-12-27 07:43:07'),
(167, '30300', 'Undivided Net Surplus', NULL, 3, NULL, NULL, 0, 1, 1, '2015-12-27 07:43:52', '2015-12-27 07:43:52'),
(168, '30400', 'Net Loss', NULL, 3, NULL, NULL, 0, 1, 1, '2015-12-27 07:44:02', '2015-12-27 07:44:02'),
(169, '30500', 'Donations/Grants', NULL, 3, NULL, NULL, 0, 1, 1, '2015-12-27 07:45:02', '2015-12-27 07:45:02'),
(170, '30600', 'Statutory Funds', NULL, 3, NULL, NULL, 0, 1, 1, '2015-12-27 07:45:27', '2015-12-27 07:45:27'),
(171, '30610', 'Reserve Fund', NULL, 3, NULL, NULL, 170, 1, 1, '2015-12-27 07:45:41', '2015-12-27 07:45:41'),
(172, '30620', 'Coop. Education and Training Fund', NULL, 3, NULL, NULL, 170, 1, 1, '2015-12-27 07:46:16', '2015-12-27 07:46:16'),
(173, '30630', 'Community Development Fund', NULL, 3, NULL, NULL, 170, 1, 1, '2015-12-27 07:46:38', '2015-12-27 07:46:38'),
(174, '30640', 'Optional Fund', NULL, 3, NULL, NULL, 170, 1, 1, '2015-12-27 07:47:09', '2015-12-27 07:47:09'),
(175, '30700', 'Unrealized Gains/Lossess', NULL, 3, NULL, NULL, 0, 1, 1, '2015-12-27 07:47:33', '2015-12-27 07:47:33');

-- --------------------------------------------------------

--
-- Table structure for table `account_headers`
--

CREATE TABLE IF NOT EXISTS `account_headers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `account_subs`
--

CREATE TABLE IF NOT EXISTS `account_subs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(20) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `account_id` int(11) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `account_sups`
--

CREATE TABLE IF NOT EXISTS `account_sups` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(20) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=5 ;

--
-- Dumping data for table `account_sups`
--

INSERT INTO `account_sups` (`id`, `code`, `name`, `description`, `visible`, `created`, `modified`) VALUES
(1, NULL, 'Current Asset', NULL, 1, NULL, NULL),
(2, NULL, 'Non-Current Asset', NULL, 1, NULL, NULL),
(3, NULL, 'Current Liabilities', NULL, 1, NULL, NULL),
(4, NULL, 'Non-Current Liabilities', NULL, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `account_types`
--

CREATE TABLE IF NOT EXISTS `account_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(100) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(500) DEFAULT NULL,
  `side` tinyint(1) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=8 ;

--
-- Dumping data for table `account_types`
--

INSERT INTO `account_types` (`id`, `code`, `name`, `description`, `side`, `visible`, `created`, `modified`) VALUES
(1, 'asset', 'Asset', NULL, 1, 1, NULL, NULL),
(2, 'liability', 'Liability', NULL, 0, 1, NULL, NULL),
(3, 'equity', 'Equity', NULL, 0, 1, NULL, NULL),
(4, 'revenue', 'Revenue', NULL, 0, 1, NULL, NULL),
(5, 'expense', 'Expense', NULL, 1, 1, NULL, NULL),
(6, 'gain', 'Gains', NULL, 0, 1, NULL, NULL),
(7, 'loss', 'Losses', NULL, 1, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE IF NOT EXISTS `activities` (
  `activity_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_browser` varchar(255) DEFAULT NULL,
  `user_ip` varchar(15) DEFAULT NULL,
  `user_id` varchar(15) DEFAULT NULL,
  `user_accessed` datetime DEFAULT NULL,
  `model` varchar(30) DEFAULT NULL,
  `action` varchar(30) DEFAULT NULL,
  `clicked_from` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`activity_id`)
) ENGINE=MyISAM  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4047 ;

--
-- Dumping data for table `activities`
--

INSERT INTO `activities` (`activity_id`, `user_browser`, `user_ip`, `user_id`, `user_accessed`, `model`, `action`, `clicked_from`) VALUES
(4046, 'Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/45.0.2404.0 Safari/537.36', '112.198.64.6', '2', '2015-05-17 22:14:16', 'dashboard', 'webroot', NULL),
(4042, 'Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/45.0.2404.0 Safari/537.36', '112.198.64.6', '2', '2015-05-17 22:05:12', 'cash_books', 'webroot', NULL),
(4045, 'Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/45.0.2404.0 Safari/537.36', '112.198.64.6', '2', '2015-05-17 22:14:14', 'front', 'webroot', NULL),
(4043, 'Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/45.0.2404.0 Safari/537.36', '112.198.64.6', '2', '2015-05-17 22:09:31', 'payment_notifications', 'webroot', NULL),
(4044, 'Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/45.0.2404.0 Safari/537.36', '112.198.64.6', '2', '2015-05-17 22:10:44', 'collection_reports', 'webroot', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE IF NOT EXISTS `branches` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=11 ;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`id`, `name`, `address`, `visible`, `created`, `modified`) VALUES
(1, 'HEAD', NULL, 1, NULL, NULL),
(2, 'MAIN', NULL, 1, NULL, NULL),
(3, 'UMINGAN', NULL, 1, NULL, NULL),
(4, 'SAN JOSE', NULL, 1, NULL, NULL),
(5, 'BINALONAN', NULL, 1, NULL, NULL),
(6, 'SINAIT', NULL, 1, NULL, NULL),
(7, 'PIDDIG', NULL, 1, NULL, NULL),
(8, 'DINGRAS', NULL, 1, NULL, NULL),
(9, 'LUNA', NULL, 1, NULL, NULL),
(10, 'PASUQUIN', NULL, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `branch_settings`
--

CREATE TABLE IF NOT EXISTS `branch_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branchId` int(11) DEFAULT NULL,
  `settingId` int(11) DEFAULT NULL,
  `value` varchar(255) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=141 ;

--
-- Dumping data for table `branch_settings`
--

INSERT INTO `branch_settings` (`id`, `branchId`, `settingId`, `value`, `visible`, `created`, `modified`) VALUES
(1, 1, 1, 'Sto. Domingo Development Cooperative', 1, '2015-12-06 06:40:29', '2015-12-06 06:40:29'),
(2, 1, 2, '', 1, '2015-12-06 06:40:29', '2015-12-06 06:40:29'),
(3, 1, 5, '+63 00 000 0000', 1, '2015-12-06 06:40:29', '2015-12-06 06:40:29'),
(4, 1, 7, '', 1, '2015-12-06 06:40:29', '2015-12-06 06:40:29'),
(5, 1, 8, '', 1, '2015-12-06 06:40:29', '2015-12-06 06:40:29'),
(6, 1, 12, 'Cooperative Management System', 1, '2015-12-06 06:40:29', '2015-12-06 06:40:29'),
(7, 1, 13, '2016', 1, '2015-12-06 06:40:29', '2015-12-06 06:40:29'),
(8, 1, 14, 'Head Branch', 1, '2015-12-06 06:40:29', '2015-12-06 06:40:29'),
(9, 1, 15, 'CDA Registration No. DAG – 4494', 1, '2015-12-06 06:40:29', '2015-12-06 06:40:29'),
(10, 1, 16, '', 1, '2015-12-06 06:40:29', '2015-12-06 06:40:29'),
(11, 1, 17, '', 1, '2015-12-06 06:40:29', '2015-12-06 06:40:29'),
(12, 1, 18, '', 1, '2015-12-06 06:40:29', '2015-12-06 06:40:29'),
(13, 1, 19, '', 1, '2015-12-06 06:40:29', '2015-12-06 06:40:29'),
(14, 1, 20, '', 1, '2015-12-06 06:40:29', '2015-12-06 06:40:29'),
(15, 2, 1, 'Sto. Domingo Development Cooperative', 1, '2015-12-06 06:41:01', '2015-12-06 06:41:01'),
(16, 2, 2, '', 1, '2015-12-06 06:41:01', '2015-12-06 06:41:01'),
(17, 2, 5, '+63 00 000 0000', 1, '2015-12-06 06:41:01', '2015-12-06 06:41:01'),
(18, 2, 7, '', 1, '2015-12-06 06:41:01', '2015-12-06 06:41:01'),
(19, 2, 8, '', 1, '2015-12-06 06:41:01', '2015-12-06 06:41:01'),
(20, 2, 12, 'Cooperative Management System', 1, '2015-12-06 06:41:01', '2015-12-06 06:41:01'),
(21, 2, 13, '2016', 1, '2015-12-06 06:41:01', '2015-12-06 06:41:01'),
(22, 2, 14, 'Main Branch', 1, '2015-12-06 06:41:01', '2015-12-06 06:41:01'),
(23, 2, 15, 'CDA Registration No. DAG – 4494', 1, '2015-12-06 06:41:01', '2015-12-06 06:41:01'),
(24, 2, 16, '', 1, '2015-12-06 06:41:01', '2015-12-06 06:41:01'),
(25, 2, 17, '', 1, '2015-12-06 06:41:01', '2015-12-06 06:41:01'),
(26, 2, 18, '', 1, '2015-12-06 06:41:01', '2015-12-06 06:41:01'),
(27, 2, 19, '', 1, '2015-12-06 06:41:01', '2015-12-06 06:41:01'),
(28, 2, 20, '', 1, '2015-12-06 06:41:01', '2015-12-06 06:41:01'),
(29, 3, 1, 'Sto. Domingo Development Cooperative', 1, '2015-12-06 06:41:43', '2015-12-06 06:41:43'),
(30, 3, 2, '', 1, '2015-12-06 06:41:43', '2015-12-06 06:41:43'),
(31, 3, 5, '+63 00 000 0000', 1, '2015-12-06 06:41:43', '2015-12-06 06:41:43'),
(32, 3, 7, '', 1, '2015-12-06 06:41:43', '2015-12-06 06:41:43'),
(33, 3, 8, '', 1, '2015-12-06 06:41:43', '2015-12-06 06:41:43'),
(34, 3, 12, 'Cooperative Management System', 1, '2015-12-06 06:41:43', '2015-12-06 06:41:43'),
(35, 3, 13, '2016', 1, '2015-12-06 06:41:43', '2015-12-06 06:41:43'),
(36, 3, 14, 'Umingan Branch', 1, '2015-12-06 06:41:43', '2015-12-06 06:41:43'),
(37, 3, 15, 'CDA Registration No. DAG – 4494', 1, '2015-12-06 06:41:43', '2015-12-06 06:41:43'),
(38, 3, 16, '', 1, '2015-12-06 06:41:43', '2015-12-06 06:41:43'),
(39, 3, 17, '', 1, '2015-12-06 06:41:43', '2015-12-06 06:41:43'),
(40, 3, 18, '', 1, '2015-12-06 06:41:43', '2015-12-06 06:41:43'),
(41, 3, 19, '', 1, '2015-12-06 06:41:43', '2015-12-06 06:41:43'),
(42, 3, 20, '', 1, '2015-12-06 06:41:43', '2015-12-06 06:41:43'),
(43, 4, 1, 'Sto. Domingo Development Cooperative', 1, '2015-12-06 06:41:58', '2015-12-06 06:41:58'),
(44, 4, 2, '', 1, '2015-12-06 06:41:58', '2015-12-06 06:41:58'),
(45, 4, 5, '+63 00 000 0000', 1, '2015-12-06 06:41:58', '2015-12-06 06:41:58'),
(46, 4, 7, '', 1, '2015-12-06 06:41:58', '2015-12-06 06:41:58'),
(47, 4, 8, '', 1, '2015-12-06 06:41:58', '2015-12-06 06:41:58'),
(48, 4, 12, 'Cooperative Management System', 1, '2015-12-06 06:41:58', '2015-12-06 06:41:58'),
(49, 4, 13, '2016', 1, '2015-12-06 06:41:58', '2015-12-06 06:41:58'),
(50, 4, 14, 'San Jose Branch', 1, '2015-12-06 06:41:58', '2015-12-06 06:41:58'),
(51, 4, 15, 'CDA Registration No. DAG – 4494', 1, '2015-12-06 06:41:58', '2015-12-06 06:41:58'),
(52, 4, 16, '', 1, '2015-12-06 06:41:58', '2015-12-06 06:41:58'),
(53, 4, 17, '', 1, '2015-12-06 06:41:58', '2015-12-06 06:41:58'),
(54, 4, 18, '', 1, '2015-12-06 06:41:58', '2015-12-06 06:41:58'),
(55, 4, 19, '', 1, '2015-12-06 06:41:58', '2015-12-06 06:41:58'),
(56, 4, 20, '', 1, '2015-12-06 06:41:58', '2015-12-06 06:41:58'),
(57, 5, 1, 'Sto. Domingo Development Cooperative', 1, '2015-12-06 06:42:13', '2015-12-06 06:42:13'),
(58, 5, 2, '', 1, '2015-12-06 06:42:13', '2015-12-06 06:42:13'),
(59, 5, 5, '+63 00 000 0000', 1, '2015-12-06 06:42:13', '2015-12-06 06:42:13'),
(60, 5, 7, '', 1, '2015-12-06 06:42:13', '2015-12-06 06:42:13'),
(61, 5, 8, '', 1, '2015-12-06 06:42:13', '2015-12-06 06:42:13'),
(62, 5, 12, 'Cooperative Management System', 1, '2015-12-06 06:42:13', '2015-12-06 06:42:13'),
(63, 5, 13, '2016', 1, '2015-12-06 06:42:13', '2015-12-06 06:42:13'),
(64, 5, 14, 'Binalonan Branch', 1, '2015-12-06 06:42:13', '2015-12-06 06:42:13'),
(65, 5, 15, 'CDA Registration No. DAG – 4494', 1, '2015-12-06 06:42:13', '2015-12-06 06:42:13'),
(66, 5, 16, '', 1, '2015-12-06 06:42:13', '2015-12-06 06:42:13'),
(67, 5, 17, '', 1, '2015-12-06 06:42:13', '2015-12-06 06:42:13'),
(68, 5, 18, '', 1, '2015-12-06 06:42:13', '2015-12-06 06:42:13'),
(69, 5, 19, '', 1, '2015-12-06 06:42:13', '2015-12-06 06:42:13'),
(70, 5, 20, '', 1, '2015-12-06 06:42:13', '2015-12-06 06:42:13'),
(71, 6, 1, 'Sto. Domingo Development Cooperative', 1, '2015-12-06 06:42:26', '2015-12-06 06:42:26'),
(72, 6, 2, '', 1, '2015-12-06 06:42:26', '2015-12-06 06:42:26'),
(73, 6, 5, '+63 00 000 0000', 1, '2015-12-06 06:42:26', '2015-12-06 06:42:26'),
(74, 6, 7, '', 1, '2015-12-06 06:42:26', '2015-12-06 06:42:26'),
(75, 6, 8, '', 1, '2015-12-06 06:42:26', '2015-12-06 06:42:26'),
(76, 6, 12, 'Cooperative Management System', 1, '2015-12-06 06:42:26', '2015-12-06 06:42:26'),
(77, 6, 13, '2016', 1, '2015-12-06 06:42:26', '2015-12-06 06:42:26'),
(78, 6, 14, 'Sinait Branch', 1, '2015-12-06 06:42:26', '2015-12-06 06:42:26'),
(79, 6, 15, 'CDA Registration No. DAG – 4494', 1, '2015-12-06 06:42:26', '2015-12-06 06:42:26'),
(80, 6, 16, '', 1, '2015-12-06 06:42:26', '2015-12-06 06:42:26'),
(81, 6, 17, '', 1, '2015-12-06 06:42:26', '2015-12-06 06:42:26'),
(82, 6, 18, '', 1, '2015-12-06 06:42:26', '2015-12-06 06:42:26'),
(83, 6, 19, '', 1, '2015-12-06 06:42:26', '2015-12-06 06:42:26'),
(84, 6, 20, '', 1, '2015-12-06 06:42:26', '2015-12-06 06:42:26'),
(85, 7, 1, 'Sto. Domingo Development Cooperative', 1, '2015-12-06 06:42:41', '2015-12-06 06:42:41'),
(86, 7, 2, '', 1, '2015-12-06 06:42:41', '2015-12-06 06:42:41'),
(87, 7, 5, '+63 00 000 0000', 1, '2015-12-06 06:42:41', '2015-12-06 06:42:41'),
(88, 7, 7, '', 1, '2015-12-06 06:42:41', '2015-12-06 06:42:41'),
(89, 7, 8, '', 1, '2015-12-06 06:42:41', '2015-12-06 06:42:41'),
(90, 7, 12, 'Cooperative Management System', 1, '2015-12-06 06:42:41', '2015-12-06 06:42:41'),
(91, 7, 13, '2016', 1, '2015-12-06 06:42:41', '2015-12-06 06:42:41'),
(92, 7, 14, 'Piddig Branch', 1, '2015-12-06 06:42:41', '2015-12-06 06:42:41'),
(93, 7, 15, 'CDA Registration No. DAG – 4494', 1, '2015-12-06 06:42:41', '2015-12-06 06:42:41'),
(94, 7, 16, '', 1, '2015-12-06 06:42:41', '2015-12-06 06:42:41'),
(95, 7, 17, '', 1, '2015-12-06 06:42:41', '2015-12-06 06:42:41'),
(96, 7, 18, '', 1, '2015-12-06 06:42:41', '2015-12-06 06:42:41'),
(97, 7, 19, '', 1, '2015-12-06 06:42:41', '2015-12-06 06:42:41'),
(98, 7, 20, '', 1, '2015-12-06 06:42:41', '2015-12-06 06:42:41'),
(99, 8, 1, 'Sto. Domingo Development Cooperative', 1, '2015-12-06 06:43:01', '2015-12-06 06:43:01'),
(100, 8, 2, '', 1, '2015-12-06 06:43:01', '2015-12-06 06:43:01'),
(101, 8, 5, '+63 00 000 0000', 1, '2015-12-06 06:43:01', '2015-12-06 06:43:01'),
(102, 8, 7, '', 1, '2015-12-06 06:43:01', '2015-12-06 06:43:01'),
(103, 8, 8, '', 1, '2015-12-06 06:43:01', '2015-12-06 06:43:01'),
(104, 8, 12, 'Cooperative Management System', 1, '2015-12-06 06:43:01', '2015-12-06 06:43:01'),
(105, 8, 13, '2016', 1, '2015-12-06 06:43:01', '2015-12-06 06:43:01'),
(106, 8, 14, 'Dingras Branch', 1, '2015-12-06 06:43:01', '2015-12-06 06:43:01'),
(107, 8, 15, 'CDA Registration No. DAG – 4494', 1, '2015-12-06 06:43:01', '2015-12-06 06:43:01'),
(108, 8, 16, '', 1, '2015-12-06 06:43:01', '2015-12-06 06:43:01'),
(109, 8, 17, '', 1, '2015-12-06 06:43:01', '2015-12-06 06:43:01'),
(110, 8, 18, '', 1, '2015-12-06 06:43:01', '2015-12-06 06:43:01'),
(111, 8, 19, '', 1, '2015-12-06 06:43:01', '2015-12-06 06:43:01'),
(112, 8, 20, '', 1, '2015-12-06 06:43:01', '2015-12-06 06:43:01'),
(113, 9, 1, 'Sto. Domingo Development Cooperative', 1, '2015-12-06 06:43:16', '2015-12-06 06:43:16'),
(114, 9, 2, '', 1, '2015-12-06 06:43:16', '2015-12-06 06:43:16'),
(115, 9, 5, '+63 00 000 0000', 1, '2015-12-06 06:43:16', '2015-12-06 06:43:16'),
(116, 9, 7, '', 1, '2015-12-06 06:43:16', '2015-12-06 06:43:16'),
(117, 9, 8, '', 1, '2015-12-06 06:43:16', '2015-12-06 06:43:16'),
(118, 9, 12, 'Cooperative Management System', 1, '2015-12-06 06:43:16', '2015-12-06 06:43:16'),
(119, 9, 13, '2016', 1, '2015-12-06 06:43:16', '2015-12-06 06:43:16'),
(120, 9, 14, 'Luna Branch', 1, '2015-12-06 06:43:16', '2015-12-06 06:43:16'),
(121, 9, 15, 'CDA Registration No. DAG – 4494', 1, '2015-12-06 06:43:16', '2015-12-06 06:43:16'),
(122, 9, 16, '', 1, '2015-12-06 06:43:16', '2015-12-06 06:43:16'),
(123, 9, 17, '', 1, '2015-12-06 06:43:16', '2015-12-06 06:43:16'),
(124, 9, 18, '', 1, '2015-12-06 06:43:16', '2015-12-06 06:43:16'),
(125, 9, 19, '', 1, '2015-12-06 06:43:16', '2015-12-06 06:43:16'),
(126, 9, 20, '', 1, '2015-12-06 06:43:16', '2015-12-06 06:43:16'),
(127, 10, 1, 'Sto. Domingo Development Cooperative', 1, '2015-12-06 06:43:29', '2015-12-06 06:43:29'),
(128, 10, 2, '', 1, '2015-12-06 06:43:29', '2015-12-06 06:43:29'),
(129, 10, 5, '+63 00 000 0000', 1, '2015-12-06 06:43:29', '2015-12-06 06:43:29'),
(130, 10, 7, '', 1, '2015-12-06 06:43:29', '2015-12-06 06:43:29'),
(131, 10, 8, '', 1, '2015-12-06 06:43:29', '2015-12-06 06:43:29'),
(132, 10, 12, 'Cooperative Management System', 1, '2015-12-06 06:43:29', '2015-12-06 06:43:29'),
(133, 10, 13, '2016', 1, '2015-12-06 06:43:29', '2015-12-06 06:43:29'),
(134, 10, 14, 'Pasuquin Branch', 1, '2015-12-06 06:43:29', '2015-12-06 06:43:29'),
(135, 10, 15, 'CDA Registration No. DAG – 4494', 1, '2015-12-06 06:43:29', '2015-12-06 06:43:29'),
(136, 10, 16, '', 1, '2015-12-06 06:43:29', '2015-12-06 06:43:29'),
(137, 10, 17, '', 1, '2015-12-06 06:43:29', '2015-12-06 06:43:29'),
(138, 10, 18, '', 1, '2015-12-06 06:43:29', '2015-12-06 06:43:29'),
(139, 10, 19, '', 1, '2015-12-06 06:43:29', '2015-12-06 06:43:29'),
(140, 10, 20, '', 1, '2015-12-06 06:43:29', '2015-12-06 06:43:29');

-- --------------------------------------------------------

--
-- Table structure for table `civil_statuses`
--

CREATE TABLE IF NOT EXISTS `civil_statuses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=6 ;

--
-- Dumping data for table `civil_statuses`
--

INSERT INTO `civil_statuses` (`id`, `name`, `description`, `visible`, `created`, `modified`) VALUES
(1, 'Single', 'Single', 1, NULL, NULL),
(2, 'Married', 'Married', 1, NULL, NULL),
(3, 'Separated', 'Separated', 1, NULL, NULL),
(4, 'Divorced', 'Divorced', 1, NULL, NULL),
(5, 'Annulled', 'Annulled', 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `comakers`
--

CREATE TABLE IF NOT EXISTS `comakers` (
  `ref_id` varchar(45) NOT NULL,
  `smu_branch_name` varchar(45) DEFAULT NULL,
  `lsa_member_id` varchar(45) DEFAULT NULL,
  `lsa_loan_id` varchar(45) DEFAULT NULL,
  `lsa_name` varchar(255) DEFAULT NULL,
  `lsa_contactno` varchar(20) DEFAULT NULL,
  `lsa_address` varchar(255) DEFAULT NULL,
  `created_by` varchar(45) DEFAULT NULL,
  `date_created` datetime DEFAULT NULL,
  `modified_by` varchar(45) DEFAULT NULL,
  `date_modified` datetime DEFAULT NULL,
  `GCRecord` int(11) DEFAULT NULL,
  `OptimisticLockField` int(11) DEFAULT NULL,
  PRIMARY KEY (`ref_id`),
  KEY `ilsa_member_id_ls_comakers` (`lsa_member_id`),
  KEY `iGCRecord_ls_comakers` (`GCRecord`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE IF NOT EXISTS `companies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(20) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `main` tinyint(1) DEFAULT '0',
  `address` varchar(500) DEFAULT NULL,
  `address_2` varchar(500) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `telephone` varchar(50) DEFAULT NULL,
  `fax` varchar(50) DEFAULT NULL,
  `visibile` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `company_personnels`
--

CREATE TABLE IF NOT EXISTS `company_personnels` (
  `id` int(11) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `confidential_background_investigations`
--

CREATE TABLE IF NOT EXISTS `confidential_background_investigations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `createdBy` varchar(255) DEFAULT NULL,
  `modifiedBy` varchar(255) DEFAULT NULL,
  `brgy` varchar(255) DEFAULT NULL,
  `visible` tinyint(1) NOT NULL DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `confidential_background_investigation_subs`
--

CREATE TABLE IF NOT EXISTS `confidential_background_investigation_subs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cbiId` int(11) DEFAULT NULL,
  `memberId` varchar(255) DEFAULT NULL,
  `amount` decimal(11,2) DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `visible` tinyint(1) NOT NULL DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `customer_logs`
--

CREATE TABLE IF NOT EXISTS `customer_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branchId` int(11) DEFAULT NULL,
  `name` varchar(250) DEFAULT NULL,
  `concern` varchar(2500) DEFAULT NULL,
  `department` varchar(200) DEFAULT NULL,
  `served` tinyint(4) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `customer_logs`
--

INSERT INTO `customer_logs` (`id`, `branchId`, `name`, `concern`, `department`, `served`, `visible`, `created`, `modified`) VALUES
(1, NULL, 'asdf', 'asdf', 'Sample', NULL, 1, '2015-12-05 23:01:38', '2015-12-05 23:01:38'),
(2, 2, 'sample', 'asdfg', 'Sample', NULL, 1, '2015-12-05 23:03:44', '2015-12-05 23:03:44'),
(3, 2, 'ewdsfcjj', 'concern', 'Main Dept', NULL, 1, '2015-12-05 23:13:15', '2015-12-05 23:13:15');

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE IF NOT EXISTS `departments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branchId` int(3) DEFAULT NULL,
  `code` varchar(50) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(2500) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `branchId`, `code`, `name`, `description`, `visible`, `created`, `modified`) VALUES
(1, NULL, 'sample', 'Sample', '', 1, '2015-12-05 23:01:22', '2015-12-05 23:01:22'),
(2, 2, 'main-dept', 'Main Dept', '', 1, '2015-12-05 23:11:29', '2015-12-05 23:11:29');

-- --------------------------------------------------------

--
-- Table structure for table `employment_statuses`
--

CREATE TABLE IF NOT EXISTS `employment_statuses` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=9 ;

--
-- Dumping data for table `employment_statuses`
--

INSERT INTO `employment_statuses` (`id`, `name`, `description`, `visible`, `created`, `modified`) VALUES
(1, 'Non-Teaching', NULL, 1, NULL, NULL),
(2, 'Temporary', NULL, 1, NULL, NULL),
(3, 'Job Order', NULL, 1, NULL, NULL),
(4, 'Permanent', NULL, 1, NULL, NULL),
(5, 'Regular', NULL, 1, NULL, NULL),
(6, 'Contractual', NULL, 1, NULL, NULL),
(7, 'Cashual', NULL, 1, NULL, NULL),
(8, 'Part Timer', NULL, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `interest_types`
--

CREATE TABLE IF NOT EXISTS `interest_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(500) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `interest_types`
--

INSERT INTO `interest_types` (`id`, `name`, `description`, `visible`, `created`, `modified`) VALUES
(1, 'Flat Interest', NULL, 1, NULL, NULL),
(2, 'Declining Balance', NULL, 1, NULL, NULL),
(3, 'Straight Interest', NULL, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `interest_type_subs`
--

CREATE TABLE IF NOT EXISTS `interest_type_subs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `interest_type_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(500) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6 ;

--
-- Dumping data for table `interest_type_subs`
--

INSERT INTO `interest_type_subs` (`id`, `interest_type_id`, `name`, `description`, `visible`, `created`, `modified`) VALUES
(1, 2, 'Straight Line', NULL, 1, NULL, NULL),
(2, 2, 'Diminishing Balance', NULL, 1, NULL, NULL),
(3, 2, 'Annual Diminishing', 'Annual Diminishing', 1, '2014-11-05 00:00:00', '2014-11-05 00:00:00'),
(4, 3, 'Advance Interest', NULL, 1, NULL, NULL),
(5, 3, 'Add-Up Interest', NULL, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `inventories`
--

CREATE TABLE IF NOT EXISTS `inventories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branchId` int(11) DEFAULT NULL,
  `code` varchar(100) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `price` varchar(255) DEFAULT NULL,
  `description` varchar(5000) DEFAULT NULL,
  `image` varchar(500) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `inventory_subs`
--

CREATE TABLE IF NOT EXISTS `inventory_subs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `inventory_id` int(11) DEFAULT NULL,
  `in` decimal(11,2) DEFAULT '0.00',
  `out` decimal(11,2) DEFAULT '0.00',
  `name` varchar(255) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `loaners`
--

CREATE TABLE IF NOT EXISTS `loaners` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(200) DEFAULT NULL,
  `contact_no` varchar(250) DEFAULT NULL,
  `monthly_income` varchar(250) DEFAULT NULL,
  `occupation` varchar(250) DEFAULT NULL,
  `address` varchar(500) DEFAULT NULL,
  `spouse_name` varchar(250) DEFAULT NULL,
  `spouse_contact_no` varchar(250) DEFAULT NULL,
  `spouse_occupation` varchar(250) DEFAULT NULL,
  `spouse_monthly_income` varchar(250) DEFAULT NULL,
  `spouse_address` varchar(500) DEFAULT NULL,
  `closed` tinyint(4) DEFAULT '0',
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `loans`
--

CREATE TABLE IF NOT EXISTS `loans` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branchId` int(11) DEFAULT NULL,
  `code` varchar(20) DEFAULT NULL,
  `date_applied` date DEFAULT NULL,
  `loaners_id` int(11) DEFAULT NULL,
  `loan_purpose` varchar(255) DEFAULT NULL,
  `amount` decimal(11,2) DEFAULT NULL,
  `loan_type_id` int(11) DEFAULT NULL,
  `amount_in_words` text,
  `loan_payment_type_id` int(11) NOT NULL,
  `months` varchar(20) DEFAULT NULL,
  `terms` varchar(20) DEFAULT NULL,
  `weeks` varchar(20) DEFAULT NULL,
  `amount_per_amortization` decimal(11,2) DEFAULT NULL,
  `interest_type_id` int(11) DEFAULT NULL,
  `interest_type_sub_id` int(11) DEFAULT NULL,
  `advance_interest` tinyint(1) DEFAULT '0',
  `member_id_2` int(11) DEFAULT NULL,
  `member_id_3` int(11) DEFAULT NULL,
  `interest` decimal(11,2) DEFAULT NULL,
  `date_approved` date DEFAULT NULL,
  `date_released` date DEFAULT NULL,
  `amortization_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `closed` tinyint(4) DEFAULT '0',
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `loans_skkp`
--

CREATE TABLE IF NOT EXISTS `loans_skkp` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(20) DEFAULT NULL,
  `date_applied` date DEFAULT NULL,
  `member_id` int(11) DEFAULT NULL,
  `interest_type_id` int(11) DEFAULT NULL,
  `interest_type_sub_id` int(11) DEFAULT NULL,
  `advance_interest` tinyint(1) DEFAULT '0',
  `member_id_2` int(11) DEFAULT NULL,
  `member_id_3` int(11) DEFAULT NULL,
  `loan_type_id` int(11) DEFAULT NULL,
  `amount` decimal(11,2) DEFAULT NULL,
  `interest` decimal(11,2) DEFAULT NULL,
  `date_approved` date DEFAULT NULL,
  `loan_payment_type_id` int(11) NOT NULL,
  `date_released` date DEFAULT NULL,
  `terms` varchar(20) DEFAULT NULL,
  `amortization_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `closed` tinyint(4) DEFAULT '0',
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  `loaners_name` varchar(200) DEFAULT NULL,
  `loaners_contact_number` varchar(250) DEFAULT NULL,
  `loaners_monthly_income` varchar(250) DEFAULT NULL,
  `loaners_occupation` varchar(250) DEFAULT NULL,
  `loaners_address` varchar(500) DEFAULT NULL,
  `loaners_spouse_name` varchar(250) DEFAULT NULL,
  `loaners_spouse_contact_number` varchar(250) DEFAULT NULL,
  `loaners_spouse_occupation` varchar(250) DEFAULT NULL,
  `loaners_spouse_monthly_income` varchar(250) DEFAULT NULL,
  `loaners_spouse_address` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `loan_comakers`
--

CREATE TABLE IF NOT EXISTS `loan_comakers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `loan_id` int(11) DEFAULT NULL,
  `member_id` int(11) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `loan_fees`
--

CREATE TABLE IF NOT EXISTS `loan_fees` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `fixed` tinyint(1) DEFAULT '0',
  `value` varchar(20) DEFAULT NULL,
  `type` varchar(2) DEFAULT NULL,
  `accounting_id` int(11) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=12 ;

--
-- Dumping data for table `loan_fees`
--

INSERT INTO `loan_fees` (`id`, `name`, `fixed`, `value`, `type`, `accounting_id`, `visible`, `created`, `modified`) VALUES
(1, 'Service Fee', 0, '3', '1', NULL, 1, NULL, NULL),
(2, 'Filing Fee', 0, '1', '1', NULL, 1, NULL, NULL),
(3, 'Collection Fee', 0, '1', '1', NULL, 1, NULL, NULL),
(4, 'Other Charges', 1, '0', '1', NULL, 1, NULL, NULL),
(5, 'Loan Redemption Fund', 0, '1', '2', NULL, 1, NULL, NULL),
(6, 'CLPP', 1, '0', '2', NULL, 1, NULL, NULL),
(7, 'Share Capital', 0, '5', '2', NULL, 1, NULL, NULL),
(8, 'Notarial Fee', 1, '0', '2', NULL, 1, NULL, NULL),
(9, 'Loan Annotation Fee', 1, '0', '2', NULL, 1, NULL, NULL),
(10, 'Doc. Stamp', 1, '0', '2', NULL, 1, NULL, NULL),
(11, 'MAS', 1, '0', '2', NULL, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `loan_payments`
--

CREATE TABLE IF NOT EXISTS `loan_payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `or_number` varchar(20) DEFAULT NULL,
  `loan_id` int(11) DEFAULT NULL,
  `loan_sub_id` int(11) DEFAULT NULL,
  `principal` int(11) DEFAULT NULL,
  `interest` int(11) DEFAULT NULL,
  `penalty` int(11) DEFAULT NULL,
  `note` varchar(500) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `loan_payment_types`
--

CREATE TABLE IF NOT EXISTS `loan_payment_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `index` int(11) DEFAULT NULL,
  `code` varchar(50) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `value` decimal(11,2) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=8 ;

--
-- Dumping data for table `loan_payment_types`
--

INSERT INTO `loan_payment_types` (`id`, `index`, `code`, `name`, `value`, `description`, `visible`, `created`, `modified`) VALUES
(1, 1, 'weekly', 'WEEKLY', '0.25', NULL, 1, NULL, NULL),
(2, 2, 'bi_monthly', 'SEMI-MONTHLY', '0.50', NULL, 1, NULL, NULL),
(3, 3, 'monthly', 'MONTHLY', '1.00', NULL, 1, NULL, NULL),
(4, 4, 'quarterly', 'QUARTERLY', '3.00', NULL, 0, NULL, NULL),
(5, 5, 'bi_yearly', 'SEMI-YEARLY', '6.00', NULL, 0, NULL, NULL),
(6, 6, 'yearly', 'YEARLY', '12.00', NULL, 0, NULL, NULL),
(7, 7, 'daily', 'DAILY', '0.03', NULL, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `loan_recommendations`
--

CREATE TABLE IF NOT EXISTS `loan_recommendations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `loan_id` int(11) DEFAULT NULL,
  `ado_recommendation` varchar(255) DEFAULT NULL,
  `lo_recommendation` varchar(255) DEFAULT NULL,
  `bm_recommendation` varchar(255) DEFAULT NULL,
  `visible` tinyint(1) NOT NULL DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `loan_release_types`
--

CREATE TABLE IF NOT EXISTS `loan_release_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `loan_subs`
--

CREATE TABLE IF NOT EXISTS `loan_subs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `loan_id` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `balance` decimal(11,2) DEFAULT NULL,
  `principal` decimal(11,2) DEFAULT NULL,
  `interest` decimal(11,2) DEFAULT NULL,
  `installment` decimal(11,2) DEFAULT NULL,
  `penalty` decimal(11,2) DEFAULT NULL,
  `rebate` decimal(11,2) DEFAULT '0.00',
  `note` varchar(2500) DEFAULT NULL,
  `paid` tinyint(1) DEFAULT '0',
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `loan_subs`
--

INSERT INTO `loan_subs` (`id`, `loan_id`, `date`, `balance`, `principal`, `interest`, `installment`, `penalty`, `rebate`, `note`, `paid`, `visible`, `created`, `modified`) VALUES
(1, 1, '2016-02-10', '8000.00', '4000.00', '0.00', '4000.00', '0.00', '0.00', NULL, 0, 1, '2016-01-01 20:21:58', '2016-01-01 20:21:58'),
(2, 1, '2016-03-10', '4000.00', '4000.00', '0.00', '4000.00', '0.00', '0.00', NULL, 0, 1, '2016-01-01 20:21:58', '2016-01-01 20:21:58'),
(3, 1, '2016-04-10', '0.00', '4000.00', '0.00', '4000.00', '0.00', '0.00', NULL, 0, 1, '2016-01-01 20:21:58', '2016-01-01 20:21:58');

-- --------------------------------------------------------

--
-- Table structure for table `loan_sub_fees`
--

CREATE TABLE IF NOT EXISTS `loan_sub_fees` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `loan_id` int(11) DEFAULT NULL,
  `loan_fee_id` int(11) DEFAULT NULL,
  `fixed` tinyint(1) DEFAULT NULL,
  `value` varchar(255) DEFAULT NULL,
  `amount` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=12 ;

--
-- Dumping data for table `loan_sub_fees`
--

INSERT INTO `loan_sub_fees` (`id`, `loan_id`, `loan_fee_id`, `fixed`, `value`, `amount`) VALUES
(1, 1, 6, 1, '27.00', '27.00'),
(2, 1, 3, 0, '1', '120'),
(3, 1, 10, 1, '0', '0'),
(4, 1, 2, 0, '1', '120'),
(5, 1, 9, 1, '0', '0'),
(6, 1, 5, 0, '1', '120'),
(7, 1, 11, 1, '0', '0'),
(8, 1, 8, 1, '0', '0'),
(9, 1, 4, 1, '0', '0'),
(10, 1, 1, 0, '3', '360'),
(11, 1, 7, 0, '5', '600');

-- --------------------------------------------------------

--
-- Table structure for table `loan_types`
--

CREATE TABLE IF NOT EXISTS `loan_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `interest_fixed` tinyint(1) DEFAULT '0',
  `interest` decimal(11,2) DEFAULT NULL,
  `penalty_fixed` tinyint(1) DEFAULT '0',
  `penalty` decimal(11,2) DEFAULT NULL,
  `comaker` tinyint(1) DEFAULT '1',
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=19 ;

--
-- Dumping data for table `loan_types`
--

INSERT INTO `loan_types` (`id`, `name`, `description`, `interest_fixed`, `interest`, `penalty_fixed`, `penalty`, `comaker`, `visible`, `created`, `modified`) VALUES
(1, 'Business Loan', '', 0, NULL, 0, NULL, 1, 1, '2014-11-25 09:02:51', '2014-11-25 09:02:51'),
(2, 'Character Loan', NULL, 0, NULL, 0, NULL, 1, 1, '2014-11-25 09:03:00', '2014-11-25 09:03:00'),
(3, 'Agricultural Loan', NULL, 0, NULL, 0, NULL, 1, 1, '2014-11-25 09:03:13', '2014-11-25 09:03:13'),
(4, 'Educational Loan', NULL, 0, NULL, 0, NULL, 1, 1, '2014-11-25 09:03:23', '2014-11-25 09:03:23'),
(5, 'Medical Loan', NULL, 0, NULL, 0, NULL, 1, 1, '2014-11-25 09:03:46', '2014-11-25 09:03:46'),
(6, 'Accidental Loan', NULL, 0, NULL, 0, NULL, 1, 1, '2014-11-25 09:03:59', '2014-11-25 09:03:59'),
(7, 'Life Insurance', NULL, 0, NULL, 0, NULL, 1, 1, '2014-11-25 09:04:08', '2014-11-25 09:04:08'),
(8, 'Regular Loan', NULL, 0, NULL, 0, NULL, 1, 1, '2014-11-25 09:04:17', '2014-11-25 09:04:17'),
(9, 'Special Loan', NULL, 0, NULL, 0, NULL, 1, 1, '2014-11-25 09:04:25', '2014-11-25 09:04:25'),
(10, 'Term Loan', NULL, 0, NULL, 0, NULL, 1, 1, '2014-11-25 09:04:30', '2014-11-25 09:04:30'),
(11, 'ATM LOAN', NULL, 0, NULL, 0, NULL, 1, 1, '2015-02-02 19:41:09', '2015-02-02 19:41:09'),
(12, 'APPLIANCES LOAN', '', 0, NULL, 0, NULL, 1, 1, '2015-02-17 03:49:34', '2015-02-17 03:49:34'),
(13, 'co-maker loan', NULL, 0, NULL, 0, NULL, 1, 1, '2015-02-21 02:33:06', '2015-02-21 02:33:06'),
(14, 'EMERGENCY LOAN', NULL, 0, NULL, 0, NULL, 1, 1, '2015-02-24 00:46:28', '2015-02-24 00:46:28'),
(15, 'A1', 'LOREM', 0, NULL, 0, NULL, 1, 0, '2015-03-25 03:35:01', '2015-03-25 03:35:11'),
(16, 'salary loan', NULL, 0, NULL, 0, NULL, 1, 1, '2015-05-25 02:17:14', '2015-05-25 02:17:14'),
(17, 'samplee', 'ss', 0, NULL, 0, NULL, 1, 0, '2015-10-24 07:47:52', '2015-10-24 07:55:19'),
(18, 'testloan', NULL, 0, NULL, 0, NULL, 1, 0, '2015-10-28 02:18:25', '2015-10-28 02:18:32');

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE IF NOT EXISTS `logs` (
  `id` int(50) DEFAULT NULL,
  `branchId` int(11) DEFAULT NULL,
  `title` varchar(30) DEFAULT NULL,
  `created` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE IF NOT EXISTS `members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) DEFAULT NULL,
  `branchId` int(11) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `lastName` varchar(100) DEFAULT NULL,
  `firstName` varchar(100) DEFAULT NULL,
  `middleName` varchar(100) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `civilStatusId` int(11) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `birthDate` date DEFAULT NULL,
  `occupation` varchar(255) DEFAULT NULL,
  `occupationAddress` varchar(255) DEFAULT NULL,
  `contactNo` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `spouseName` varchar(255) DEFAULT NULL,
  `spouseAge` int(11) DEFAULT NULL,
  `spouseOccupation` varchar(255) DEFAULT NULL,
  `salary` decimal(11,2) DEFAULT NULL,
  `salaryType` varchar(255) DEFAULT NULL,
  `otherIncome` int(255) DEFAULT NULL,
  `landOwnedName` int(255) DEFAULT NULL,
  `landLocation` varchar(255) DEFAULT NULL,
  `cropProduction` varchar(255) DEFAULT NULL,
  `annualIncome` decimal(11,2) DEFAULT NULL,
  `livesStock` varchar(255) DEFAULT NULL,
  `othersSourceofIncome` varchar(255) DEFAULT NULL,
  `active` tinyint(1) DEFAULT '1',
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `members`
--

INSERT INTO `members` (`id`, `code`, `branchId`, `image`, `lastName`, `firstName`, `middleName`, `age`, `civilStatusId`, `gender`, `birthDate`, `occupation`, `occupationAddress`, `contactNo`, `address`, `spouseName`, `spouseAge`, `spouseOccupation`, `salary`, `salaryType`, `otherIncome`, `landOwnedName`, `landLocation`, `cropProduction`, `annualIncome`, `livesStock`, `othersSourceofIncome`, `active`, `visible`, `created`, `modified`) VALUES
(1, '1023', 2, NULL, 'baldos', 'veronica', NULL, 22, NULL, 'Female', '1993-10-23', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, '2015-12-05 23:26:18', '2015-12-05 23:26:18'),
(2, '01024', 2, NULL, 'nickz', 'baldos', NULL, NULL, NULL, 'Female', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 1, '2015-12-06 14:08:39', '2015-12-06 14:08:39');

-- --------------------------------------------------------

--
-- Table structure for table `membership_types`
--

CREATE TABLE IF NOT EXISTS `membership_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(100) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` varchar(500) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `membership_types`
--

INSERT INTO `membership_types` (`id`, `code`, `name`, `description`, `visible`, `created`, `modified`) VALUES
(1, 'regular', 'Regular', NULL, 1, NULL, NULL),
(2, 'associate', 'Associate', 'asdf', 1, NULL, '2015-11-02 04:57:45'),
(3, 'Balikatan', 'balikatan', '', 0, '2014-12-21 21:48:26', '2015-12-05 23:27:14');

-- --------------------------------------------------------

--
-- Table structure for table `member_bank_accounts`
--

CREATE TABLE IF NOT EXISTS `member_bank_accounts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `number` varchar(100) DEFAULT NULL,
  `bank_name` varchar(100) DEFAULT NULL,
  `bank_code` varchar(50) DEFAULT NULL,
  `active` tinyint(1) DEFAULT '1',
  `is_visible` int(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `member_certification_signees`
--

CREATE TABLE IF NOT EXISTS `member_certification_signees` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order` int(1) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `visible` tinyint(1) NOT NULL DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `member_childrens`
--

CREATE TABLE IF NOT EXISTS `member_childrens` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `memberId` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `worked` tinyint(1) NOT NULL DEFAULT '0',
  `visible` tinyint(1) NOT NULL DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `member_dividends`
--

CREATE TABLE IF NOT EXISTS `member_dividends` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `is_visible` int(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `member_memberships`
--

CREATE TABLE IF NOT EXISTS `member_memberships` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(20) DEFAULT NULL,
  `member_id` int(11) DEFAULT NULL,
  `membership_type_id` int(11) DEFAULT NULL,
  `membership_date` date DEFAULT NULL,
  `membership_fee` decimal(11,2) DEFAULT '0.00',
  `membership_or_number` varchar(20) DEFAULT NULL,
  `visible` tinyint(1) NOT NULL DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `member_memberships`
--

INSERT INTO `member_memberships` (`id`, `code`, `member_id`, `membership_type_id`, `membership_date`, `membership_fee`, `membership_or_number`, `visible`, `created`, `modified`) VALUES
(1, NULL, 1, 2, '2015-12-09', '400.00', '10234', 1, NULL, '2015-12-06 08:56:27'),
(2, NULL, 2, 2, '2015-12-01', '0.00', NULL, 1, '2015-12-06 14:08:40', '2015-12-06 14:08:40');

-- --------------------------------------------------------

--
-- Table structure for table `patronage_rates`
--

CREATE TABLE IF NOT EXISTS `patronage_rates` (
  `ref_id` varchar(45) NOT NULL,
  `cmp_year` datetime DEFAULT NULL,
  `cmp_patronage_rate` double DEFAULT NULL,
  `cmp_date_created` datetime DEFAULT NULL,
  `cmp_created_by` varchar(45) DEFAULT NULL,
  `cmp_date_modified` datetime DEFAULT NULL,
  `cmp_modified_by` varchar(45) DEFAULT NULL,
  `cmp_flag` char(1) DEFAULT NULL,
  `OptimisticLockField` int(11) DEFAULT NULL,
  `GCRecord` int(11) DEFAULT NULL,
  `smu_branch_name` varchar(45) DEFAULT NULL,
  `created_by` varchar(45) DEFAULT NULL,
  `date_created` datetime DEFAULT NULL,
  `modified_by` varchar(45) DEFAULT NULL,
  `date_modified` datetime DEFAULT NULL,
  PRIMARY KEY (`ref_id`),
  KEY `iGCRecord_cm_patronage_rates` (`GCRecord`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `patronage_refund`
--

CREATE TABLE IF NOT EXISTS `patronage_refund` (
  `ref_id` varchar(45) NOT NULL,
  `cmp_member_id` varchar(45) DEFAULT NULL,
  `cmd_year` datetime DEFAULT NULL,
  `cmp_payments_made` double DEFAULT NULL,
  `cmp_patronage_rate` varchar(45) DEFAULT NULL,
  `cmp_patronage_amount` double DEFAULT NULL,
  `cmp_remarks` text,
  `cmp_status` varchar(100) DEFAULT NULL,
  `cmp_created_by` varchar(45) DEFAULT NULL,
  `cmp_date_created` datetime DEFAULT NULL,
  `cmp_modified_by` varchar(45) DEFAULT NULL,
  `cmp_date_modified` datetime DEFAULT NULL,
  `cmp_flag` char(1) DEFAULT NULL,
  `OptimisticLockField` int(11) DEFAULT NULL,
  `GCRecord` int(11) DEFAULT NULL,
  `smu_branch_name` varchar(45) DEFAULT NULL,
  `created_by` varchar(45) DEFAULT NULL,
  `date_created` datetime DEFAULT NULL,
  `modified_by` varchar(45) DEFAULT NULL,
  `date_modified` datetime DEFAULT NULL,
  PRIMARY KEY (`ref_id`),
  KEY `iGCRecord_cm_patronage_refund` (`GCRecord`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `positions`
--

CREATE TABLE IF NOT EXISTS `positions` (
  `ref_id` varchar(45) NOT NULL,
  `cpo_position_short_name` text,
  `cpo_position_long_name` varchar(255) DEFAULT NULL,
  `flag` char(1) DEFAULT NULL,
  `GCRecord` int(11) DEFAULT NULL,
  `created_by` varchar(45) DEFAULT NULL,
  `date_created` datetime DEFAULT NULL,
  `modified_by` varchar(45) DEFAULT NULL,
  `date_modified` datetime DEFAULT NULL,
  `OptimisticLockField` int(11) DEFAULT NULL,
  PRIMARY KEY (`ref_id`),
  KEY `iGCRecord_cm_positions` (`GCRecord`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `positions`
--

INSERT INTO `positions` (`ref_id`, `cpo_position_short_name`, `cpo_position_long_name`, `flag`, `GCRecord`, `created_by`, `date_created`, `modified_by`, `date_modified`, `OptimisticLockField`) VALUES
('3015A9B4-E473-48F9-8021-1ADFB1177628', 'NA', 'NOT APPLICABLE', '\0', NULL, NULL, NULL, '03425D32-12D4-44E2-8B83-1CB24EF017C7', '2014-03-27 06:07:11', NULL),
('6FE6C044-3159-4714-B1E1-7F9F0C02399A', 'SECRETARY', 'SECRETARY', '\0', NULL, NULL, NULL, '03425D32-12D4-44E2-8B83-1CB24EF017C7', '2014-03-27 06:07:23', NULL),
('72662DC1-1F8F-4380-8883-06489BF910D8', 'AAIDE', 'ADMINSTRATIVE AIDE', '\0', NULL, NULL, NULL, '03425D32-12D4-44E2-8B83-1CB24EF017C7', '2014-03-27 06:08:01', NULL),
('82073D10-1A02-4B7F-A2BB-92734E3C32A3', 'ACCOUNTING CLERK', 'ACCOUTING CLERK', '\0', NULL, NULL, NULL, NULL, NULL, NULL),
('A965931B-77A7-4E46-A787-5D7E3E39C70F', 'VICEPRES', 'VICE PRESIDENT', '\0', NULL, NULL, NULL, '03425D32-12D4-44E2-8B83-1CB24EF017C7', '2014-03-27 06:07:35', NULL),
('BCF1EA98-D69D-49B4-A18B-5220BDB81942', 'OFFCCLERK', 'OFFICE CLERK', '\0', NULL, NULL, NULL, '03425D32-12D4-44E2-8B83-1CB24EF017C7', '2014-03-27 06:07:45', NULL),
('BE9F91B8-A501-4F78-9A59-C30C5633D8FA', 'PROFESSOR', 'PROFESSOR', '\0', NULL, NULL, NULL, NULL, NULL, NULL),
('C0E7965A-5F61-4433-8A15-98C90C6CA134', 'SECRETARY', 'SECRETARY', '\0', NULL, NULL, NULL, NULL, NULL, NULL),
('C5DABF1E-339A-43C2-B755-80CD85C48270', 'DEAN', 'DEAN', '\0', NULL, NULL, NULL, NULL, NULL, NULL),
('C751BC04-8776-40F5-99AC-FF67163FD1F8', 'JANITOR', 'JANITOR', '\0', NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `request_logs`
--

CREATE TABLE IF NOT EXISTS `request_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(250) DEFAULT NULL,
  `description` varchar(5000) DEFAULT NULL,
  `answer` varchar(5000) DEFAULT NULL,
  `status` tinyint(1) DEFAULT '0',
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modifed` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE IF NOT EXISTS `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `code`, `name`, `description`, `visible`, `created`, `modified`) VALUES
(1, 'superuser', 'Superuser', NULL, 1, NULL, NULL),
(2, 'admin', 'Administrator', NULL, 1, NULL, NULL),
(3, 'branch_admin', 'Administrator', NULL, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `savings`
--

CREATE TABLE IF NOT EXISTS `savings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branchId` int(11) DEFAULT NULL,
  `code` varchar(50) DEFAULT NULL,
  `or_number` varchar(20) DEFAULT NULL,
  `member_id` int(11) DEFAULT NULL,
  `saving_type_id` int(11) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `saving_subs`
--

CREATE TABLE IF NOT EXISTS `saving_subs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(20) DEFAULT NULL,
  `saving_id` int(11) DEFAULT NULL,
  `amount` decimal(11,2) DEFAULT NULL,
  `type` tinyint(1) DEFAULT NULL,
  `payment_type` varchar(100) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `date` date DEFAULT NULL,
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `saving_types`
--

CREATE TABLE IF NOT EXISTS `saving_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `saving_types`
--

INSERT INTO `saving_types` (`id`, `name`) VALUES
(1, 'Regular Savings'),
(2, 'Time Deposit'),
(3, 'Youth Tipid Movement');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE IF NOT EXISTS `settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `value` varchar(255) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=21 ;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `code`, `name`, `value`, `visible`, `created`, `modified`) VALUES
(1, 'cooperative_name', 'Cooperative Name', 'STO. DOMINGO DEVELOPMENT COOPERATIVE', 1, NULL, '2014-11-14 04:58:14'),
(2, 'address', 'Address', 'Mun. St. Ext., Poblacion East, Umingan, Pangasinan', 1, NULL, '2014-10-23 04:21:38'),
(3, 'logo', 'Logo', NULL, 0, NULL, NULL),
(4, 'email', 'Email', NULL, 0, NULL, NULL),
(5, 'telephone', 'Telephone', '+63 00 000 0000', 1, NULL, '2014-10-23 04:21:53'),
(6, 'fax', 'Fax', NULL, 0, NULL, NULL),
(7, 'chairman', 'Chairman', 'MIRRIAM MEDRANO', 1, NULL, '2015-10-15 08:59:54'),
(8, 'general_manager', 'General Manager', NULL, 1, NULL, NULL),
(9, 'interest_type', 'Interest Type', '1', 0, NULL, NULL),
(10, 'amortization_type', 'Amortization Type', NULL, 0, NULL, NULL),
(11, 'ecms', 'eCMS', 'SDDC-CMS', 0, NULL, NULL),
(12, 'system_title', 'System Title', 'COOPERATIVE MANAGEMENT SYSTEM', 1, NULL, '2014-11-25 01:58:32'),
(13, 'active_year', 'Active Year', '2016', 1, '2014-11-25 00:00:00', '2014-11-25 00:00:00'),
(14, 'branch_name', 'Branch Name', 'Luna Branch', 1, '2015-10-15 08:56:34', '2015-10-15 08:56:34'),
(15, 'buss_registration', 'Business Registration', 'CDA Registration No. DAG – 4494', 1, '2015-10-17 17:21:57', '2015-10-17 17:21:57'),
(16, 'branch_manager', 'Branch Manager', 'Mart Anthony Figueras', 1, '2015-10-19 16:51:17', '2015-10-19 16:51:17'),
(17, 'area_manager', 'Area Manager', 'MART ANTHONY FIGUERAS', 1, '2015-10-23 22:40:33', '2015-10-23 22:40:33'),
(18, 'chief_executive_officer', 'Chief Executive Officer', 'GEORGE S.TADENA', 1, '2015-10-23 22:41:00', '2015-10-23 22:41:00'),
(19, 'loan_officer', 'Loan Officer', 'ROMMEL RABINO', 1, '2015-10-23 22:47:55', '2015-10-23 22:47:55'),
(20, 'accounting_staff', 'Accounting Staff', 'SANDRA LYNN VINALON', 1, '2015-10-23 22:48:15', '2015-10-23 22:48:15');

-- --------------------------------------------------------

--
-- Table structure for table `settings_`
--

CREATE TABLE IF NOT EXISTS `settings_` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=21 ;

--
-- Dumping data for table `settings_`
--

INSERT INTO `settings_` (`id`, `code`, `name`, `visible`, `created`, `modified`) VALUES
(1, 'cooperative_name', 'Cooperative Name', 1, NULL, '2014-11-14 04:58:14'),
(2, 'address', 'Address', 1, NULL, '2014-10-23 04:21:38'),
(3, 'logo', 'Logo', 0, NULL, NULL),
(4, 'email', 'Email', 0, NULL, NULL),
(5, 'telephone', 'Telephone', 1, NULL, '2014-10-23 04:21:53'),
(6, 'fax', 'Fax', 0, NULL, NULL),
(7, 'chairman', 'Chairman', 1, NULL, '2015-10-15 08:59:54'),
(8, 'general_manager', 'General Manager', 1, NULL, NULL),
(9, 'interest_type', 'Interest Type', 0, NULL, NULL),
(10, 'amortization_type', 'Amortization Type', 0, NULL, NULL),
(11, 'ecms', 'eCMS', 0, NULL, NULL),
(12, 'system_title', 'System Title', 1, NULL, '2014-11-25 01:58:32'),
(13, 'active_year', 'Active Year', 1, '2014-11-25 00:00:00', '2014-11-25 00:00:00'),
(14, 'branch_name', 'Branch Name', 1, '2015-10-15 08:56:34', '2015-10-15 08:56:34'),
(15, 'buss_registration', 'Business Registration', 1, '2015-10-17 17:21:57', '2015-10-17 17:21:57'),
(16, 'branch_manager', 'Branch Manager', 1, '2015-10-19 16:51:17', '2015-10-19 16:51:17'),
(17, 'area_manager', 'Area Manager', 1, '2015-10-23 22:40:33', '2015-10-23 22:40:33'),
(18, 'chief_executive_officer', 'Chief Executive Officer', 1, '2015-10-23 22:41:00', '2015-10-23 22:41:00'),
(19, 'loan_officer', 'Loan Officer', 1, '2015-10-23 22:47:55', '2015-10-23 22:47:55'),
(20, 'accounting_staff', 'Accounting Staff', 1, '2015-10-23 22:48:15', '2015-10-23 22:48:15');

-- --------------------------------------------------------

--
-- Table structure for table `share_capitals`
--

CREATE TABLE IF NOT EXISTS `share_capitals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branchId` int(3) DEFAULT NULL,
  `member_id` int(11) DEFAULT NULL,
  `controllNo` varchar(20) DEFAULT NULL,
  `amount` decimal(11,2) DEFAULT NULL,
  `remarks` varchar(500) DEFAULT NULL,
  `date` date DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=8 ;

--
-- Dumping data for table `share_capitals`
--

INSERT INTO `share_capitals` (`id`, `branchId`, `member_id`, `controllNo`, `amount`, `remarks`, `date`, `visible`, `created`, `modified`) VALUES
(1, 2, 1, NULL, '400.00', NULL, '2015-12-06', 1, '2015-12-06 12:57:25', '2015-12-06 12:57:25'),
(2, 2, 1, NULL, '150.00', NULL, '2015-12-07', 1, '2015-12-06 12:58:41', '2015-12-06 12:58:41'),
(3, NULL, 2, NULL, '750.00', NULL, '2015-12-27', 1, '2015-12-26 21:11:22', '2015-12-26 21:11:22'),
(4, NULL, 2, NULL, '750.00', NULL, '2015-12-27', 1, '2015-12-26 21:11:42', '2015-12-26 21:11:42'),
(5, NULL, 1, NULL, '750.00', NULL, '1970-01-01', 1, '2016-01-01 20:08:52', '2016-01-01 20:08:52'),
(6, NULL, 1, NULL, '750.00', NULL, '2016-01-10', 1, '2016-01-01 20:10:11', '2016-01-01 20:10:11'),
(7, NULL, 1, NULL, '600.00', NULL, '2016-01-10', 1, '2016-01-01 20:21:58', '2016-01-01 20:21:58');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branchId` int(3) DEFAULT NULL,
  `code` varchar(100) DEFAULT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `token` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `middle_name` varchar(255) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `image` varchar(500) DEFAULT NULL,
  `roleId` int(11) DEFAULT NULL,
  `active` tinyint(1) DEFAULT '1',
  `verified` tinyint(1) DEFAULT '0',
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=6 ;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `branchId`, `code`, `username`, `password`, `token`, `last_name`, `first_name`, `middle_name`, `gender`, `email`, `image`, `roleId`, `active`, `verified`, `visible`, `created`, `modified`) VALUES
(1, 2, 'veron', 'veron', '90085e262765be2ca50fd742a48a6b86e300e98f', NULL, 'Baldos', 'Veronica', NULL, NULL, NULL, NULL, 2, 1, 1, 1, '2015-12-05 21:04:59', '2016-01-01 23:35:11'),
(2, 2, 'emil', 'emil', '48d6b50266ce333b122d89bdf4d8bf6a0fd17405', NULL, 'Lacson', 'Emil', NULL, NULL, NULL, NULL, 2, 1, 1, 1, '2015-12-05 21:05:00', '2016-01-01 23:35:11'),
(3, 1, NULL, 'head', 'bb2ec17f146dc07233d8d60cb701e9dc31e30611', NULL, NULL, 'Head', NULL, NULL, NULL, NULL, 3, 1, 1, 1, '2015-12-05 21:23:55', '2015-12-05 21:25:54'),
(4, 2, NULL, 'main', '586aed36d5af4bbddf74ccfdc838420cf680b5b6', NULL, NULL, 'Main', NULL, NULL, NULL, NULL, 3, 1, 1, 1, '2015-12-05 21:25:54', '2016-01-01 23:35:11'),
(5, 3, NULL, 'umingan', 'a4e686bae576d9ff6189361c0cfd4ad7ece2168c', NULL, NULL, 'Umingan', NULL, NULL, NULL, NULL, 3, 1, 1, 1, '2015-12-05 21:31:42', '2015-12-06 06:04:26');

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
