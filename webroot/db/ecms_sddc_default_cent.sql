-- phpMyAdmin SQL Dump
-- version 4.0.10deb1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2015 at 03:22 AM
-- Server version: 5.5.44-0ubuntu0.14.04.1
-- PHP Version: 5.5.9-1ubuntu4.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `ecms_sddc`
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
  `branchId` int(11) DEFAULT NULL,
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
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(500) DEFAULT NULL,
  `account_type_id` int(11) DEFAULT NULL,
  `account_header_id` int(11) DEFAULT NULL,
  `header` tinyint(1) NOT NULL DEFAULT '0',
  `delete` tinyint(1) DEFAULT '1',
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=61 ;

--
-- Dumping data for table `accounts`
--

INSERT INTO `accounts` (`id`, `code`, `name`, `description`, `account_type_id`, `account_header_id`, `header`, `delete`, `visible`, `created`, `modified`) VALUES
(1, NULL, 'Current assets', NULL, 1, NULL, 0, 1, 0, '2014-11-25 01:59:40', '2014-12-11 23:21:28'),
(2, NULL, 'Cash on hand', NULL, 1, NULL, 0, 1, 1, '2014-11-25 02:00:01', '2014-11-25 02:00:01'),
(3, NULL, 'Loans and receivables, net', NULL, 1, NULL, 0, 1, 1, '2014-11-25 02:00:31', '2014-11-25 02:00:31'),
(4, NULL, 'Merchandise inventory', NULL, 1, NULL, 0, 1, 1, '2014-11-25 02:01:07', '2014-11-25 02:01:07'),
(5, NULL, 'Total current assets', NULL, 1, NULL, 0, 1, 0, '2014-11-25 02:01:17', '2014-12-11 23:18:19'),
(6, NULL, 'Non-current assets', NULL, 1, NULL, 0, 1, 0, '2014-11-25 02:01:29', '2014-12-11 23:18:29'),
(7, NULL, 'Long term investments', NULL, 1, NULL, 0, 1, 1, '2014-11-25 02:01:40', '2014-11-25 02:01:40'),
(8, NULL, 'Property and equipments', NULL, 1, NULL, 0, 1, 1, '2014-11-25 02:01:54', '2014-11-25 02:01:54'),
(9, NULL, 'Total non-current assets', NULL, 1, NULL, 0, 1, 0, '2014-11-25 02:02:07', '2014-12-11 23:20:31'),
(10, NULL, 'Current liabilities', NULL, 2, NULL, 0, 1, 0, '2014-11-25 02:02:21', '2014-11-25 02:08:49'),
(11, NULL, 'Deposits', NULL, 2, NULL, 0, 1, 1, '2014-11-25 02:02:33', '2014-11-25 02:02:33'),
(12, NULL, 'Accrued expenses', NULL, 2, NULL, 0, 1, 1, '2014-11-25 02:02:57', '2014-11-25 02:02:57'),
(13, NULL, 'Loans payable - short term', NULL, 2, NULL, 0, 1, 1, '2014-11-25 02:03:19', '2014-11-25 02:03:19'),
(14, NULL, 'Due to union/federations', NULL, 2, NULL, 0, 1, 1, '2014-11-25 02:03:38', '2014-11-25 02:03:38'),
(15, NULL, 'Interest on share capital payables', NULL, 2, NULL, 0, 1, 1, '2014-11-25 02:04:25', '2014-11-25 02:04:25'),
(16, NULL, 'Patronage refund payables', NULL, 2, NULL, 0, 1, 1, '2014-11-25 02:04:41', '2014-11-25 02:04:41'),
(17, NULL, 'Retirement fund payable', NULL, 2, NULL, 0, 1, 1, '2014-11-25 02:09:33', '2014-11-25 02:09:33'),
(18, NULL, 'Other non-current liabilities', NULL, 2, NULL, 0, 1, 1, '2014-11-25 02:09:50', '2014-11-25 02:09:50'),
(19, NULL, 'Share Capital', NULL, 3, NULL, 0, 1, 1, '2014-11-25 02:10:28', '2014-11-25 02:10:28'),
(20, NULL, 'Statutory funds', NULL, 3, NULL, 0, 1, 1, '2014-11-25 02:10:44', '2014-11-25 02:10:44'),
(21, NULL, 'Income from credit operation', NULL, 4, NULL, 0, 1, 1, '2014-11-25 02:29:42', '2014-11-25 02:29:42'),
(22, NULL, 'Income from consumer operation', NULL, 4, NULL, 0, 1, 1, '2014-11-25 02:29:58', '2014-11-25 02:29:58'),
(23, NULL, 'Other income', NULL, 4, NULL, 0, 1, 1, '2014-11-25 02:30:08', '2014-11-25 02:30:08'),
(24, NULL, 'Financing costs', NULL, 5, NULL, 0, 1, 1, '2014-11-25 02:30:35', '2014-11-25 02:30:35'),
(25, NULL, 'Administrative costs', NULL, 5, NULL, 0, 1, 1, '2014-11-25 02:30:50', '2014-11-25 02:30:50'),
(26, NULL, 'Non-current Liabilities', NULL, 2, NULL, 0, 1, 1, '2014-12-11 23:27:41', '2014-12-11 23:27:41'),
(27, NULL, 'Cash in bank - PNB Pulilan Branch-Current', NULL, 1, NULL, 0, 1, 1, '2015-01-24 00:19:53', '2015-01-24 00:19:53'),
(28, NULL, 'Petty Cash Fund', NULL, 1, NULL, 0, 1, 1, '2015-01-24 00:20:56', '2015-01-24 00:20:56'),
(29, NULL, 'Interest', NULL, 4, NULL, 0, 1, 1, '2015-02-02 23:49:24', '2015-02-02 23:49:24'),
(30, NULL, 'Interest', NULL, 1, NULL, 0, 1, 0, '2015-02-02 23:50:43', '2015-02-02 23:50:52'),
(31, NULL, 'Service Fee', NULL, 4, NULL, 0, 1, 1, '2015-02-03 00:43:47', '2015-02-03 00:43:47'),
(32, NULL, 'Service Fee', NULL, 4, NULL, 0, 1, 1, '2015-02-03 00:45:09', '2015-02-03 00:45:09'),
(33, NULL, 'Membership fee', NULL, 4, NULL, 0, 1, 1, '2015-02-03 02:26:09', '2015-02-03 02:26:09'),
(34, NULL, 'loan guarantee fund', NULL, 2, NULL, 0, 1, 1, '2015-02-04 23:59:14', '2015-02-04 23:59:14'),
(35, NULL, 'office supplies', 'expenses', 5, NULL, 0, 1, 1, '2015-02-11 03:44:15', '2015-02-11 03:44:15'),
(36, NULL, 'Repair and Maintenance', 'Expense', 5, NULL, 0, 1, 1, '2015-02-11 21:34:51', '2015-02-11 21:34:51'),
(37, NULL, 'Loan Payable', 'Liability', 2, NULL, 0, 1, 1, '2015-02-11 21:47:02', '2015-02-11 21:47:02'),
(38, NULL, 'MEMBERS BENEFIT', 'EXPENSE', 5, NULL, 0, 1, 1, '2015-02-13 02:48:24', '2015-02-13 02:48:24'),
(39, NULL, 'TRANSPORTATION ALLOWANCE', 'EXPENSE', 5, NULL, 0, 1, 1, '2015-02-17 02:44:16', '2015-02-17 02:44:16'),
(40, NULL, 'REPRESENTATION AND ENTERTAINMENT', NULL, 5, NULL, 0, 1, 1, '2015-02-17 20:57:50', '2015-02-17 20:57:50'),
(41, NULL, 'POWER LIGHT AND WATER', NULL, 5, NULL, 0, 1, 1, '2015-02-18 20:37:20', '2015-02-18 20:37:20'),
(42, NULL, 'TAXES AND LICENSES', NULL, 5, NULL, 0, 1, 1, '2015-02-18 21:12:16', '2015-02-18 21:12:16'),
(43, NULL, 'SALARIES AND WAGES', NULL, 5, NULL, 0, 1, 1, '2015-02-19 02:41:08', '2015-02-19 02:41:08'),
(44, NULL, 'MONTHLY ALLOWANCE', NULL, 5, NULL, 0, 1, 1, '2015-02-19 02:44:06', '2015-02-19 02:44:06'),
(45, NULL, 'OFFICE SUPPLIES', NULL, 5, NULL, 0, 1, 1, '2015-02-19 19:47:37', '2015-02-19 19:47:37'),
(46, NULL, 'COLLECTION', NULL, 5, NULL, 0, 1, 1, '2015-02-19 20:04:14', '2015-02-19 20:04:14'),
(47, NULL, 'COMMUNICATION', NULL, 5, NULL, 0, 1, 1, '2015-02-20 01:55:24', '2015-02-20 01:55:24'),
(48, NULL, 'SOCIAL SERVICE', NULL, 5, NULL, 0, 1, 1, '2015-02-23 23:54:55', '2015-02-23 23:54:55'),
(49, NULL, 'SAmple1', NULL, 3, NULL, 0, 1, 0, '2015-05-09 04:07:54', '2015-05-09 04:08:07'),
(50, NULL, 'Donation/Grants', NULL, 3, NULL, 0, 1, 1, '2015-05-26 03:22:22', '2015-05-26 03:22:22'),
(51, NULL, 'Other Current Liabilities', NULL, 2, NULL, 0, 1, 1, '2015-05-26 03:27:56', '2015-05-26 03:27:56'),
(52, NULL, NULL, NULL, NULL, NULL, 0, 1, 1, '2015-10-30 02:24:30', '2015-10-30 02:24:30'),
(53, NULL, NULL, NULL, NULL, NULL, 0, 1, 1, '2015-10-30 02:49:16', '2015-10-30 02:49:16'),
(54, NULL, NULL, NULL, NULL, NULL, 0, 1, 1, '2015-10-30 02:55:27', '2015-10-30 02:55:27'),
(55, NULL, NULL, NULL, NULL, NULL, 0, 1, 1, '2015-10-30 02:56:33', '2015-10-30 02:56:33'),
(56, NULL, NULL, NULL, NULL, NULL, 0, 1, 1, '2015-10-30 03:08:31', '2015-10-30 03:08:31'),
(57, NULL, 'sample', NULL, 0, NULL, 0, 1, 1, '2015-10-30 03:13:08', '2015-10-30 03:13:08'),
(58, NULL, 'aasdf', NULL, 0, NULL, 0, 1, 1, '2015-10-30 03:18:45', '2015-10-30 03:18:45'),
(59, NULL, 'jsajkfbff', NULL, 1, NULL, 0, 1, 0, '2015-10-30 03:22:24', '2015-10-30 03:40:17'),
(60, NULL, 'sample gain', NULL, 6, NULL, 0, 1, 1, '2015-10-30 03:40:53', '2015-10-30 03:40:53');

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
(1, 'SDDC', NULL, 1, NULL, NULL),
(2, 'MAIN', NULL, 1, NULL, NULL),
(3, 'PASUQUIN', NULL, 1, NULL, NULL),
(4, 'SAN JOSE', NULL, 1, NULL, NULL),
(5, 'BINALONAN', NULL, 1, NULL, NULL),
(6, 'SINAIT', NULL, 1, NULL, NULL),
(7, 'PIDDIG', NULL, 1, NULL, NULL),
(8, 'DINGRAS', NULL, 1, NULL, NULL),
(9, 'LUNA', NULL, 1, NULL, NULL),
(10, 'UMINGAN', NULL, 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `branch_settings`
--

CREATE TABLE IF NOT EXISTS `branch_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branchId` int(11) DEFAULT NULL,
  `settingId` int(11) DEFAULT NULL,
  `value` varchar(255) DEFAULT NULL,
  `visible` tinyint(4) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE IF NOT EXISTS `departments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `description` varchar(2500) DEFAULT NULL,
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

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
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `interest_types`
--

INSERT INTO `interest_types` (`id`, `name`, `description`, `visible`, `created`, `modified`) VALUES
(1, 'Flat Interest', NULL, 1, NULL, NULL),
(2, 'Declining Balance', NULL, 1, NULL, NULL);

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
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `interest_type_subs`
--

INSERT INTO `interest_type_subs` (`id`, `interest_type_id`, `name`, `description`, `visible`, `created`, `modified`) VALUES
(1, 2, 'Straight Line', NULL, 1, NULL, NULL),
(2, 2, 'Diminishing Balance', NULL, 1, NULL, NULL),
(3, 2, 'Annual Diminishing', 'Annual Diminishing', 1, '2014-11-05 00:00:00', '2014-11-05 00:00:00');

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
  `applied_amount` decimal(11,2) DEFAULT NULL,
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
  `visible` tinyint(1) DEFAULT '1',
  `created` datetime DEFAULT NULL,
  `modified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=18 ;

--
-- Dumping data for table `loan_fees`
--

INSERT INTO `loan_fees` (`id`, `name`, `fixed`, `value`, `type`, `visible`, `created`, `modified`) VALUES
(1, 'Service Fee', 1, '3', '1', 1, '2015-11-03 11:07:05', '2015-11-03 11:07:05'),
(2, 'Loan Redemption Fund', 1, '1', '2', 1, '2015-11-03 11:07:22', '2015-11-03 11:07:22'),
(3, 'Filing Fee', 1, '1', '1', 1, '2015-11-03 11:13:56', '2015-11-03 11:13:56'),
(4, 'Collection Fee', 1, '1', '1', 1, '2015-11-03 11:14:06', '2015-11-03 11:14:06'),
(5, 'Share Capital', 1, '5', '2', 0, '2015-11-03 11:14:36', '2015-11-04 23:22:50'),
(6, 'sample', 0, '', '1', 0, '2015-11-03 11:44:13', '2015-11-03 11:44:19'),
(7, 'Notarial Fee', 0, NULL, '2', 0, '2015-11-03 11:44:48', '2015-11-04 23:23:40'),
(8, 'Loan Annotation Fee', 0, NULL, '2', 0, '2015-11-03 11:45:02', '2015-11-04 23:24:10'),
(9, 'Doc. Stamp', 0, NULL, '2', 0, '2015-11-03 11:49:05', '2015-11-04 23:24:33'),
(10, 'MAS', 0, NULL, '2', 0, '2015-11-03 11:49:21', '2015-11-04 23:24:51'),
(11, 'Other Charges', 0, NULL, '1', 1, '2015-11-03 11:49:38', '2015-11-03 11:49:38'),
(12, 'CLPP', 0, NULL, '2', 1, '2015-11-04 23:22:31', '2015-11-04 23:22:31'),
(13, 'Share Capital', 1, '5', '2', 1, '2015-11-04 23:23:12', '2015-11-04 23:23:12'),
(14, 'Notarial Fee', 0, NULL, '2', 1, '2015-11-04 23:23:35', '2015-11-04 23:23:35'),
(15, 'Loan Annotation Fee', 0, NULL, '2', 1, '2015-11-04 23:23:57', '2015-11-04 23:23:57'),
(16, 'Doc. Stamp', 0, '', '2', 1, '2015-11-04 23:24:29', '2015-11-04 23:24:29'),
(17, 'MAS', 0, NULL, '2', 1, '2015-11-04 23:24:46', '2015-11-04 23:24:46');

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
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

-- --------------------------------------------------------

--
-- Table structure for table `loan_sub_fees`
--

CREATE TABLE IF NOT EXISTS `loan_sub_fees` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `loan_id` int(11) DEFAULT NULL,
  `loan_fee_id` int(11) DEFAULT NULL,
  `value` varchar(255) DEFAULT NULL,
  `amount` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8 AUTO_INCREMENT=1 ;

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
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 AUTO_INCREMENT=22 ;

--
-- Dumping data for table `membership_types`
--

INSERT INTO `membership_types` (`id`, `code`, `name`, `description`, `visible`, `created`, `modified`) VALUES
(1, 'regular', 'Regular', NULL, 1, NULL, NULL),
(2, 'associate', 'Associate', 'asdf', 1, NULL, '2015-11-02 04:57:45'),
(3, 'Balikatan', 'balikatan', '', 1, '2014-12-21 21:48:26', '2014-12-21 21:48:26');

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
  `visible` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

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
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `code`, `name`, `description`, `visible`, `created`, `modified`) VALUES
(1, 'superuser', 'Superuser', NULL, 1, NULL, NULL),
(2, 'admin', 'Administrator', NULL, 1, NULL, NULL);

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
(13, 'active_year', 'Active Year', '2015', 1, '2014-11-25 00:00:00', '2014-11-25 00:00:00'),
(14, 'branch_name', 'Branch Name', 'Luna Branch', 1, '2015-10-15 08:56:34', '2015-10-15 08:56:34'),
(15, 'buss_registration', 'Business Registration', 'CDA Registration No. DAG – 4494', 1, '2015-10-17 17:21:57', '2015-10-17 17:21:57'),
(16, 'branch_manager', 'Branch Manager', 'Mart Anthony Figueras', 1, '2015-10-19 16:51:17', '2015-10-19 16:51:17'),
(17, 'area_manager', 'Area Manager', 'MART ANTHONY FIGUERAS', 1, '2015-10-23 22:40:33', '2015-10-23 22:40:33'),
(18, 'chief_executive_officer', 'Chief Executive Officer', 'GEORGE S.TADENA', 1, '2015-10-23 22:41:00', '2015-10-23 22:41:00'),
(19, 'loan_officer', 'Loan Officer', 'ROMMEL RABINO', 1, '2015-10-23 22:47:55', '2015-10-23 22:47:55'),
(20, 'accounting_staff', 'Accounting Staff', 'SANDRA LYNN VINALON', 1, '2015-10-23 22:48:15', '2015-10-23 22:48:15');

-- --------------------------------------------------------

--
-- Table structure for table `share_capitals`
--

CREATE TABLE IF NOT EXISTS `share_capitals` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `branchId` int(11) DEFAULT NULL,
  `member_id` int(11) DEFAULT NULL,
  `amount` decimal(11,2) DEFAULT NULL,
  `remarks` varchar(500) DEFAULT NULL,
  `date` date DEFAULT NULL,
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
  `branchId` int(11) DEFAULT NULL,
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
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
