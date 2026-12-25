-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 25, 2026 at 07:00 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 7.4.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `dhan_chaal_khata`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'লগইন করা ইউজারের আইডি',
  `credential_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'login_credential.id',
  `user_type` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'staff, member, trainer',
  `role_id` int(10) UNSIGNED DEFAULT NULL,
  `module_name` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'যেমন: salary, fund_transfer, ledger, stock, auth',
  `table_name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'যেমন: acc_fund_transfers, ledger_entries, staff, login_credential',
  `record_id` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'সংশ্লিষ্ট রেকর্ডের ID বা Voucher No',
  `action_type` enum('INSERT','UPDATE','DELETE','LOGIN','LOGOUT','FAILED_LOGIN') COLLATE utf8mb4_unicode_ci NOT NULL,
  `old_values` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'UPDATE বা DELETE-এর আগের ডেটা (JSON)',
  `new_values` longtext COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'INSERT বা UPDATE-এর পরের ডেটা (JSON)',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'সহজ ভাষায় কাজের বিবরণ',
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='সকল Insert, Update, Delete ও Login অডিট লগ';

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `credential_id`, `user_type`, `role_id`, `module_name`, `table_name`, `record_id`, `action_type`, `old_values`, `new_values`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(29, 1, 1, 'staff', 1, 'party', 'parties', '12', 'INSERT', NULL, '{\"party_code\":null,\"party_name\":\"efsf\",\"phone\":\"35544543\",\"email\":null,\"party_type\":\"Customer\",\"commission_type\":\"Per_Bag\",\"commission_rate\":0,\"business_name\":null,\"address\":\"\",\"opening_balance\":0,\"opening_balance_side\":\"Receivable\",\"current_balance\":0,\"current_balance_side\":\"Receivable\",\"is_active\":1,\"created_by\":1}', 'New party created: efsf', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 09:04:21'),
(30, 1, 1, 'staff', 1, 'party', 'parties', '13', 'INSERT', NULL, '{\"party_code\":null,\"party_name\":\"Md Hasa Ali\",\"phone\":\"017282522\",\"email\":null,\"party_type\":\"Customer\",\"commission_type\":\"Per_Bag\",\"commission_rate\":0,\"business_name\":null,\"address\":\"555\",\"opening_balance\":5000,\"opening_balance_side\":\"Receivable\",\"current_balance\":5000,\"current_balance_side\":\"Receivable\",\"is_active\":1,\"created_by\":1}', 'New party created: Md Hasa Ali', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 09:06:07'),
(31, 1, 1, 'staff', 1, 'customer_receipt', 'customer_receipts', '11', 'INSERT', NULL, '{\"receipt_no\":\"CR-2612001\",\"receipt_date\":\"2026-12-25\",\"customer_id\":13,\"receive_account_id\":44,\"receipt_type\":\"Due\",\"amount\":500,\"narration\":\"5000\",\"created_by\":1}', 'Customer receipt created: CR-2612001 (500)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 09:06:35'),
(32, 1, 1, 'staff', 1, 'customer_receipt', 'customer_receipts', '11', 'UPDATE', '{\"id\":\"11\",\"receipt_no\":\"CR-2612001\",\"receipt_date\":\"2026-12-25\",\"customer_id\":\"13\",\"receive_account_id\":\"44\",\"receipt_type\":\"Due\",\"amount\":\"500.00\",\"narration\":\"5000\",\"created_by\":\"1\",\"created_at\":\"2026-12-25 09:06:35\",\"updated_at\":null}', '{\"receipt_date\":\"2026-12-25\",\"customer_id\":13,\"receive_account_id\":44,\"receipt_type\":\"Due\",\"amount\":5000,\"narration\":\"5000\"}', 'Customer receipt updated: CR-2612001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 09:07:01'),
(33, 1, 1, 'staff', 1, 'party', 'parties', '14', 'INSERT', NULL, '{\"party_code\":null,\"party_name\":\"Auto  Mill\",\"phone\":\"0145455\",\"email\":null,\"party_type\":\"Supplier\",\"commission_type\":\"Per_Bag\",\"commission_rate\":0,\"business_name\":null,\"address\":\"\",\"opening_balance\":5000,\"opening_balance_side\":\"Payable\",\"current_balance\":5000,\"current_balance_side\":\"Payable\",\"is_active\":1,\"created_by\":1}', 'New party created: Auto  Mill', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 09:07:29'),
(34, 1, 1, 'staff', 1, 'party', 'parties', '15', 'INSERT', NULL, '{\"party_code\":null,\"party_name\":\"M\\/S Rice Mill\",\"phone\":\"08182625\",\"email\":null,\"party_type\":\"Both\",\"commission_type\":\"Per_Bag\",\"commission_rate\":0,\"business_name\":null,\"address\":\"dhaka\",\"opening_balance\":50,\"opening_balance_side\":\"Receivable\",\"current_balance\":50,\"current_balance_side\":\"Receivable\",\"is_active\":1,\"created_by\":1}', 'New party created: M/S Rice Mill', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 09:40:27'),
(35, 1, 1, 'staff', 1, 'party', 'parties', '12', 'UPDATE', '{\"id\":\"12\",\"party_code\":null,\"party_name\":\"efsf\",\"phone\":\"35544543\",\"email\":null,\"party_type\":\"Customer\",\"commission_type\":\"Per_Bag\",\"commission_rate\":\"0.00\",\"vat_reg_no\":null,\"nid_no\":null,\"tin_no\":null,\"business_name\":null,\"address\":\"\",\"city\":null,\"postal_code\":null,\"opening_balance\":\"0.00\",\"opening_balance_side\":\"Receivable\",\"current_balance\":\"0.00\",\"current_balance_side\":\"Receivable\",\"photo\":null,\"is_active\":\"1\",\"created_by\":\"1\",\"created_at\":\"2026-12-25 09:04:21\",\"updated_at\":null}', '{\"party_name\":\"efsf\",\"phone\":\"35544543\",\"email\":null,\"party_type\":\"Customer\",\"commission_type\":\"Per_Bag\",\"commission_rate\":\"0.00\",\"business_name\":null,\"is_active\":\"1\",\"address\":\"Tnagila\",\"opening_balance\":0,\"opening_balance_side\":\"Receivable\"}', 'Party updated: efsf', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 09:40:44'),
(36, 1, 1, 'staff', 1, 'party', 'parties', '12', 'UPDATE', '{\"id\":\"12\",\"party_code\":null,\"party_name\":\"efsf\",\"phone\":\"35544543\",\"email\":null,\"party_type\":\"Customer\",\"commission_type\":\"Per_Bag\",\"commission_rate\":\"0.00\",\"vat_reg_no\":null,\"nid_no\":null,\"tin_no\":null,\"business_name\":null,\"address\":\"Tnagila\",\"city\":null,\"postal_code\":null,\"opening_balance\":\"0.00\",\"opening_balance_side\":\"Receivable\",\"current_balance\":\"0.00\",\"current_balance_side\":\"Receivable\",\"photo\":null,\"is_active\":\"1\",\"created_by\":\"1\",\"created_at\":\"2026-12-25 09:04:21\",\"updated_at\":\"2026-12-25 09:40:44\"}', '{\"party_name\":\"Ali Hasan\",\"phone\":\"35544543\",\"email\":null,\"party_type\":\"Customer\",\"commission_type\":\"Per_Bag\",\"commission_rate\":\"0.00\",\"business_name\":null,\"is_active\":\"1\",\"address\":\"Tangail\",\"opening_balance\":0,\"opening_balance_side\":\"Receivable\"}', 'Party updated: Ali Hasan', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 09:40:57'),
(37, 1, 1, 'staff', 1, 'party', 'parties', '16', 'INSERT', NULL, '{\"party_code\":null,\"party_name\":\"Alahi traders এলাহি ট্রেডার্স\",\"phone\":\"22222222\",\"email\":null,\"party_type\":\"Customer\",\"commission_type\":\"Per_Bag\",\"commission_rate\":0,\"business_name\":null,\"address\":\"\",\"opening_balance\":0,\"opening_balance_side\":\"Receivable\",\"current_balance\":0,\"current_balance_side\":\"Receivable\",\"is_active\":1,\"created_by\":1}', 'New party created: Alahi traders এলাহি ট্রেডার্স', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 09:42:58'),
(38, 1, 1, 'staff', 1, 'party', 'parties', '17', 'INSERT', NULL, '{\"party_code\":null,\"party_name\":\"তারেক tarek\",\"phone\":\"012345\",\"email\":null,\"party_type\":\"Broker\",\"commission_type\":\"Per_Bag\",\"commission_rate\":0,\"business_name\":null,\"address\":\"\",\"opening_balance\":300,\"opening_balance_side\":\"Payable\",\"current_balance\":300,\"current_balance_side\":\"Payable\",\"is_active\":1,\"created_by\":1}', 'New party created: তারেক tarek', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 09:44:18'),
(39, 1, 1, 'staff', 1, 'party', 'parties', '17', 'DELETE', '[]', NULL, 'Party deleted: ', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 09:44:34'),
(40, 1, 1, 'staff', 1, 'party', 'parties', '18', 'INSERT', NULL, '{\"party_code\":null,\"party_name\":\"ALiM\",\"phone\":\"0444\",\"email\":null,\"party_type\":\"Supplier\",\"commission_type\":\"Per_Bag\",\"commission_rate\":0,\"business_name\":null,\"address\":\"\",\"opening_balance\":0,\"opening_balance_side\":\"Payable\",\"current_balance\":0,\"current_balance_side\":\"Payable\",\"is_active\":1,\"created_by\":1}', 'New party created: ALiM', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 10:49:58'),
(41, 1, 1, 'staff', 1, 'customer_receipt', 'customer_receipts', '12', 'INSERT', NULL, '{\"receipt_no\":\"CR-2612002\",\"receipt_date\":\"2026-12-25\",\"customer_id\":12,\"receive_account_id\":44,\"receipt_type\":\"Advance\",\"amount\":6000,\"narration\":\"\",\"created_by\":1}', 'Customer receipt created: CR-2612002 (6000)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 10:52:17'),
(42, 1, 1, 'staff', 1, 'supplier_payment', 'supplier_payments', '1', 'INSERT', NULL, '{\"payment_no\":\"SP-2612001\",\"payment_date\":\"2026-12-25\",\"supplier_id\":14,\"pay_account_id\":47,\"payment_type\":\"Advance\",\"amount\":55,\"narration\":\"\",\"created_by\":1}', 'Supplier payment created: SP-2612001 (55)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 11:14:09'),
(43, 1, 1, 'staff', 1, 'party', 'parties', '19', 'INSERT', NULL, '{\"party_code\":null,\"party_name\":\"Mmam\",\"phone\":\"1111\",\"email\":null,\"party_type\":\"Broker\",\"commission_type\":\"Per_Bag\",\"commission_rate\":0,\"business_name\":null,\"address\":\"\",\"opening_balance\":0,\"opening_balance_side\":\"Receivable\",\"current_balance\":0,\"current_balance_side\":\"Receivable\",\"is_active\":1,\"created_by\":1}', 'New party created: Mmam', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 11:24:21'),
(44, 1, 1, 'staff', 1, 'broker_payment', 'broker_payments', '1', 'INSERT', NULL, '{\"payment_no\":\"BP-2612001\",\"payment_date\":\"2026-12-25\",\"broker_id\":19,\"pay_account_id\":47,\"payment_type\":\"Advance\",\"amount\":40,\"narration\":\"6\",\"created_by\":1}', 'Broker payment created: BP-2612001 (40)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 11:24:37');

-- --------------------------------------------------------

--
-- Table structure for table `broker_payments`
--

CREATE TABLE `broker_payments` (
  `id` int(11) NOT NULL,
  `payment_no` varchar(50) NOT NULL,
  `payment_date` date NOT NULL,
  `broker_id` int(11) NOT NULL,
  `pay_account_id` int(11) NOT NULL,
  `payment_type` enum('Due','Advance') NOT NULL DEFAULT 'Due',
  `amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `narration` text DEFAULT NULL,
  `created_by` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `broker_payments`
--

INSERT INTO `broker_payments` (`id`, `payment_no`, `payment_date`, `broker_id`, `pay_account_id`, `payment_type`, `amount`, `narration`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'BP-2612001', '2026-12-25', 19, 47, 'Advance', '40.00', '6', 1, '2026-12-25 05:24:37', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `chart_of_accounts`
--

CREATE TABLE `chart_of_accounts` (
  `id` int(11) NOT NULL,
  `account_code` varchar(20) NOT NULL,
  `account_slug` varchar(100) DEFAULT NULL,
  `account_name` varchar(255) NOT NULL,
  `parent_id` int(11) NOT NULL DEFAULT 0,
  `tree_level` int(11) NOT NULL DEFAULT 1,
  `root_type` enum('Assets','Liabilities','Equity','Income','Expense') NOT NULL,
  `account_category` varchar(100) DEFAULT NULL,
  `system_tag` enum('None','Cash','Bank','Receivable','Payable','Inventory','COGS','Sales','VAT') NOT NULL DEFAULT 'None',
  `is_posting_allowed` tinyint(1) NOT NULL DEFAULT 1,
  `is_balance_sheet` tinyint(1) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_system_account` tinyint(1) NOT NULL DEFAULT 0,
  `notes` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `chart_of_accounts`
--

INSERT INTO `chart_of_accounts` (`id`, `account_code`, `account_slug`, `account_name`, `parent_id`, `tree_level`, `root_type`, `account_category`, `system_tag`, `is_posting_allowed`, `is_balance_sheet`, `is_active`, `is_system_account`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES
(1, '1000', 'assets', 'Assets', 0, 1, 'Assets', 'Asset', 'None', 0, 1, 1, 1, 'সব ধরনের সম্পদ হিসাব', 1, '2026-12-23 16:04:03', NULL),
(2, '2000', 'liabilities', 'Liabilities', 0, 1, 'Liabilities', 'Liability', 'None', 0, 1, 1, 1, 'সব ধরনের দায় হিসাব', 1, '2026-12-23 16:04:03', NULL),
(3, '3000', 'equity', 'Equity', 0, 1, 'Equity', 'Equity', 'None', 0, 1, 1, 1, 'শেয়ার, মূলধন ও ওপেনিং ইক্যুইটি হিসাব', 1, '2026-12-23 16:04:03', NULL),
(4, '4000', 'income', 'Income', 0, 1, 'Income', 'Income', 'None', 0, 0, 1, 1, 'সব ধরনের আয় হিসাব', 1, '2026-12-23 16:04:03', NULL),
(5, '5000', 'expense', 'Expense', 0, 1, 'Expense', 'Expense', 'None', 0, 0, 1, 1, 'সব ধরনের ব্যয় ও খরচ হিসাব', 1, '2026-12-23 16:04:03', NULL),
(6, '1010', 'fixed_assets', 'Fixed Assets', 1, 2, 'Assets', 'Fixed Asset', 'None', 0, 1, 1, 1, 'স্থায়ী সম্পদ', 1, '2026-12-23 16:04:03', NULL),
(7, '1020', 'current_assets', 'Current Assets', 1, 2, 'Assets', 'Current Asset', 'None', 0, 1, 1, 1, 'চলতি সম্পদ', 1, '2026-12-23 16:04:03', NULL),
(8, '2010', 'current_liabilities', 'Current Liabilities', 2, 2, 'Liabilities', 'Current Liability', 'None', 0, 1, 1, 1, 'চলতি দায়', 1, '2026-12-23 16:04:03', NULL),
(9, '3010', 'retained_earnings', 'Retained Earnings', 3, 2, 'Equity', 'Equity', 'None', 1, 1, 1, 1, 'অবন্টিত মুনাফা বা পূর্ববর্তী বছরের লাভ/ক্ষতি', 1, '2026-12-23 16:04:03', NULL),
(10, '3020', 'share_owner_capital', 'Share & Owner Capital', 3, 2, 'Equity', 'Equity', 'None', 1, 1, 1, 1, 'শেয়ারহোল্ডার ও মালিকের মূলধন হিসাব', 1, '2026-12-23 16:04:03', NULL),
(11, '3030', 'opening_balance_equity', 'Opening Balance Equity', 3, 2, 'Equity', 'Equity', 'None', 1, 1, 1, 1, 'ওপেনিং ব্যালেন্স সমন্বয় ও প্রাথমিক ইক্যুইটি', 1, '2026-12-23 16:04:03', NULL),
(12, '4010', 'sales_revenue', 'Sales Revenue', 4, 2, 'Income', 'Direct Income', 'Sales', 1, 0, 1, 1, 'চাল বিক্রয় আয়', 1, '2026-12-23 16:04:03', NULL),
(13, '4020', 'milling_bill_income', 'Milling Bill Income', 4, 2, 'Income', 'Indirect Income', 'None', 1, 0, 1, 1, 'মিলিং বা চাল ছাঁটাই আয়', 1, '2026-12-23 16:04:03', NULL),
(14, '4030', 'other_income', 'Other Income', 4, 2, 'Income', 'Indirect Income', 'None', 1, 0, 1, 1, 'বিবিধ আয় (যেমন: বস্তা বা উপজাত বিক্রি)', 1, '2026-12-23 16:04:03', NULL),
(15, '4040', 'purchase_discount_gain', 'Purchase Discount / Adjustment Gain', 4, 2, 'Income', 'Indirect Income', 'None', 1, 0, 1, 0, 'ক্রয় বিলের ছাড় বা সমন্বয় লাভ', 1, '2026-12-23 16:04:03', NULL),
(16, '5010', 'cogs', 'Cost of Goods Sold (COGS)', 5, 2, 'Expense', 'Direct Expense', 'COGS', 1, 0, 1, 1, 'বিক্রীত পণ্যের ক্রয় খরচ (চাল ক্রয়)', 1, '2026-12-23 16:04:03', NULL),
(17, '5020', 'operating_expenses', 'Operating & Administrative Expenses', 5, 2, 'Expense', 'Indirect Expense', 'None', 0, 0, 1, 1, 'পরিচালন ও প্রশাসনিক খরচ', 1, '2026-12-23 16:04:03', NULL),
(18, '5030', 'selling_distribution_expenses', 'Selling & Distribution Expenses', 5, 2, 'Expense', 'Indirect Expense', 'None', 0, 0, 1, 1, 'বিক্রয় ও পরিবহন খরচ', 1, '2026-12-23 16:04:03', NULL),
(19, '5040', 'production_wastage', 'Wastage / Production Loss', 5, 2, 'Expense', 'Indirect Expense', 'None', 1, 0, 1, 0, 'চাল চালানি বা গুদামের অপচয়', 1, '2026-12-23 16:04:03', NULL),
(20, '5050', 'zakat_expense', 'Zakat', 5, 2, 'Expense', 'Indirect Expense', 'None', 1, 0, 1, 0, 'যাকাত প্রদান', 1, '2026-12-23 16:04:03', NULL),
(21, '5060', 'purchase_adjustment', 'Purchase Adjustment (Loss/Expense)', 5, 2, 'Expense', 'Indirect Expense', 'None', 1, 0, 1, 0, 'ক্রয় বিলের সমন্বয় বা অতিরিক্ত খরচ', 1, '2026-12-23 16:04:03', NULL),
(22, '5070', 'sales_adjustment', 'Sales Adjustment / Discount Allowed', 5, 2, 'Expense', 'Indirect Expense', 'None', 1, 0, 1, 0, 'বিক্রয় বিলের ছাড় বা সমন্বয় খরচ', 1, '2026-12-23 16:04:03', NULL),
(23, '5080', 'profit_appropriation', 'Profit Appropriation', 5, 2, 'Expense', 'Indirect Expense', 'None', 1, 0, 1, 0, 'নিট লাভ থেকে সমন্বয় বা বণ্টন', 1, '2026-12-23 16:04:03', NULL),
(24, '1021', 'cash_and_bank', 'Cash & Bank', 7, 3, 'Assets', 'Current Asset', 'None', 0, 1, 1, 1, 'ক্যাশ, ব্যাংক ও মোবাইল ব্যাংকিং গ্রুপ', 1, '2026-12-23 16:04:03', NULL),
(25, '1022', 'accounts_receivable', 'Accounts Receivable', 7, 3, 'Assets', 'Current Asset', 'Receivable', 1, 1, 1, 1, 'কাস্টমার বা দেনাদার পাওনা হিসাব', 1, '2026-12-23 16:04:03', NULL),
(26, '1023', 'inventory_stock', 'Inventory (Stock)', 7, 3, 'Assets', 'Current Asset', 'Inventory', 1, 1, 1, 1, 'চালের মজুদ স্টক', 1, '2026-12-23 16:04:03', NULL),
(27, '1024', 'advance_office_rent', 'Advance Office Rent', 7, 3, 'Assets', 'Current Asset', 'None', 1, 1, 1, 0, 'দোকান বা গোডাউন ভাড়া অগ্রিম/জামানত', 1, '2026-12-23 16:04:03', NULL),
(28, '1025', 'advance_to_suppliers', 'Advance to Suppliers', 7, 3, 'Assets', 'Current Asset', 'None', 1, 1, 1, 0, 'মিলের সাপ্লায়ারকে অগ্রিম প্রদান', 1, '2026-12-23 16:04:03', NULL),
(29, '1026', 'salary_advance', 'Salary & Staff Advance', 7, 3, 'Assets', 'Current Asset', 'None', 1, 1, 1, 0, 'স্টাফ বা লেবারের অগ্রিম বেতন/দাদন', 1, '2026-12-23 16:04:03', NULL),
(30, '1027', 'advance_to_brokers', 'Advance to Brokers', 7, 3, 'Assets', 'Current Asset', 'None', 1, 1, 1, 0, 'ব্রোকারকে অগ্রিম প্রদান', 1, '2026-12-23 16:04:03', NULL),
(31, '2011', 'accounts_payable', 'Accounts Payable', 8, 3, 'Liabilities', 'Current Liability', 'Payable', 1, 1, 1, 1, 'মিলের দেনা বা সাপ্লায়ার হিসাব', 1, '2026-12-23 16:04:03', NULL),
(32, '2012', 'vat_payable', 'VAT Payable', 8, 3, 'Liabilities', 'Current Liability', 'VAT', 1, 1, 1, 1, 'ভ্যাট পরিশোধযোগ্য হিসাব', 1, '2026-12-23 16:04:03', NULL),
(33, '2013', 'advance_from_customers', 'Advance from Customers', 8, 3, 'Liabilities', 'Current Liability', 'None', 1, 1, 1, 0, 'কাস্টমারদের নিকট হতে প্রাপ্ত অগ্রিম জমা', 1, '2026-12-23 16:04:03', NULL),
(34, '2014', 'broker_payable', 'Broker Accounts (Commission)', 8, 3, 'Liabilities', 'Current Liability', 'None', 1, 1, 1, 0, 'ব্রোকারের কমিশন পাওনা বা জমা হিসাব', 1, '2026-12-23 16:04:03', NULL),
(35, '2015', 'bank_loans', 'Bank Loans', 8, 3, 'Liabilities', 'Current Liability', 'None', 0, 1, 1, 0, 'ব্যাংক ঋণ হিসাব', 1, '2026-12-23 16:04:03', NULL),
(36, '5021', 'salary_expense', 'Salary Expense', 17, 3, 'Expense', 'Indirect Expense', 'None', 1, 0, 1, 1, 'স্টাফ বেতন খরচ', 1, '2026-12-23 16:04:03', NULL),
(37, '5022', 'shop_rent_expense', 'Office / Shop Rent', 17, 3, 'Expense', 'Indirect Expense', 'None', 1, 0, 1, 1, 'দোকান বা গোডাউন ভাড়া খরচ', 1, '2026-12-23 16:04:03', NULL),
(38, '5023', 'tea_entertainment', 'Tea & Entertainment', 17, 3, 'Expense', 'Indirect Expense', 'None', 1, 0, 1, 0, 'চা ও আপ্যায়ন খরচ', 1, '2026-12-23 16:04:03', NULL),
(39, '5024', 'labor_cost', 'Labour Cost / Wages', 17, 3, 'Expense', 'Indirect Expense', 'None', 1, 0, 1, 0, 'লেবার ও লোড-আনলোড খরচ', 1, '2026-12-23 16:04:03', NULL),
(40, '5025', 'general_shop_expense', 'General Shop Expense', 17, 3, 'Expense', 'Indirect Expense', 'None', 1, 0, 1, 0, 'দোকানের বিবিধ খরচ', 1, '2026-12-23 16:04:03', NULL),
(41, '5026', 'broker_commission_expense', 'Broker Commission Expense', 17, 3, 'Expense', 'Indirect Expense', 'None', 1, 0, 1, 0, 'ব্রোকার কমিশন খরচ', 1, '2026-12-23 16:04:03', NULL),
(42, '5031', 'freight_transport', 'Shipping & Freight / Transport', 18, 3, 'Expense', 'Indirect Expense', 'None', 1, 0, 1, 1, 'ট্রাক ও পরিবহন ভাড়া', 1, '2026-12-23 16:04:03', NULL),
(43, '5032', 'marketing_advertising', 'Marketing & Advertising', 18, 3, 'Expense', 'Indirect Expense', 'None', 1, 0, 1, 1, 'মার্কেটিং ও প্রচারণা খরচ', 1, '2026-12-23 16:04:03', NULL),
(44, '10211', 'cash_in_hand', 'Cash in Hand', 24, 4, 'Assets', 'Current Asset', 'Cash', 1, 1, 1, 1, 'প্রধান ক্যাশ বাক্স', 1, '2026-12-23 16:04:03', NULL),
(45, '10212', 'petty_cash', 'Petty Cash', 24, 4, 'Assets', 'Current Asset', 'Cash', 1, 1, 1, 1, 'খুচরা ক্যাশ', 1, '2026-12-23 16:04:03', NULL),
(46, '10213', 'rupali_bank', 'Rupali Bank', 24, 4, 'Assets', 'Current Asset', 'Bank', 1, 1, 1, 0, 'রূপালী ব্যাংক হিসাব', 1, '2026-12-23 16:04:03', NULL),
(47, '10214', 'islami_bank', 'Islami Bank', 24, 4, 'Assets', 'Current Asset', 'Bank', 1, 1, 1, 0, 'ইসলামী ব্যাংক হিসাব', 1, '2026-12-23 16:04:03', NULL),
(48, '10215', 'pubali_bank', 'Pubali Bank', 24, 4, 'Assets', 'Current Asset', 'Bank', 1, 1, 1, 0, 'পূবালী ব্যাংক হিসাব', 1, '2026-12-23 16:04:03', NULL),
(49, '10216', 'mobile_banking', 'Mobile Banking (bKash / Nagad)', 24, 4, 'Assets', 'Current Asset', 'Bank', 1, 1, 1, 0, 'মোবাইল ব্যাংকিং (বিকাশ/নগদ/রকেট) হিসাব', 1, '2026-12-23 16:04:03', NULL),
(50, '20151', 'ific_bank_loan', 'IFIC Bank Loan', 35, 4, 'Liabilities', 'Current Liability', 'None', 1, 1, 1, 0, 'আইএফআইসি ব্যাংক লোন', 1, '2026-12-23 16:04:03', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `customer_receipts`
--

CREATE TABLE `customer_receipts` (
  `id` int(11) NOT NULL,
  `receipt_no` varchar(50) NOT NULL,
  `receipt_date` date NOT NULL,
  `customer_id` int(11) NOT NULL,
  `receive_account_id` int(11) NOT NULL,
  `receipt_type` enum('Due','Advance') NOT NULL DEFAULT 'Due',
  `amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `narration` text DEFAULT NULL,
  `created_by` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `customer_receipts`
--

INSERT INTO `customer_receipts` (`id`, `receipt_no`, `receipt_date`, `customer_id`, `receive_account_id`, `receipt_type`, `amount`, `narration`, `created_by`, `created_at`, `updated_at`) VALUES
(11, 'CR-2612001', '2026-12-25', 13, 44, 'Due', '5000.00', '5000', 1, '2026-12-25 03:06:35', '2026-12-25 03:07:01'),
(12, 'CR-2612002', '2026-12-25', 12, 44, 'Advance', '6000.00', '', 1, '2026-12-25 04:52:17', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `fiscal_years`
--

CREATE TABLE `fiscal_years` (
  `id` int(11) NOT NULL,
  `fiscal_name` varchar(50) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_closed` tinyint(1) NOT NULL DEFAULT 0,
  `closed_at` timestamp NULL DEFAULT NULL,
  `closed_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `fiscal_years`
--

INSERT INTO `fiscal_years` (`id`, `fiscal_name`, `start_date`, `end_date`, `is_closed`, `closed_at`, `closed_by`, `created_at`) VALUES
(1, 'FY 2025-2026', '2026-07-01', '2026-12-31', 0, NULL, NULL, '2026-12-23 16:02:07');

-- --------------------------------------------------------

--
-- Table structure for table `ledger_entries`
--

CREATE TABLE `ledger_entries` (
  `id` int(11) NOT NULL,
  `entry_date` date NOT NULL,
  `fiscal_year_id` int(11) DEFAULT NULL,
  `voucher_no` varchar(50) NOT NULL,
  `voucher_type` enum('Journal','Sales','Sales_Return','Purchase','Purchase_Return','Receipt','Payment','Broker_Commission','Broker_Payment','Contra','Expense','Opening_Balance') NOT NULL,
  `account_id` int(11) NOT NULL,
  `party_id` int(11) DEFAULT NULL,
  `party_role` enum('Customer','Supplier','Staff','Broker','Project','None') NOT NULL DEFAULT 'None',
  `reference_no` varchar(100) DEFAULT NULL,
  `source_id` int(11) DEFAULT NULL,
  `debit_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `credit_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `narration` text DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `approval_status` enum('pending','approved','rejected') NOT NULL DEFAULT 'approved',
  `branch_id` int(11) NOT NULL DEFAULT 1,
  `created_by` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `ledger_entries`
--

INSERT INTO `ledger_entries` (`id`, `entry_date`, `fiscal_year_id`, `voucher_no`, `voucher_type`, `account_id`, `party_id`, `party_role`, `reference_no`, `source_id`, `debit_amount`, `credit_amount`, `narration`, `remarks`, `approval_status`, `branch_id`, `created_by`, `created_at`, `updated_at`) VALUES
(19, '2026-12-25', 1, 'OPN-2026-0010', 'Opening_Balance', 28, NULL, 'Supplier', 'OPN-2026-0010', 10, '500.00', '0.00', 'Opening Balance (Receivable) for litan', NULL, 'approved', 1, 1, '2026-12-24 18:04:43', NULL),
(20, '2026-12-25', 1, 'OPN-2026-0010', 'Opening_Balance', 11, NULL, 'None', 'OPN-2026-0010', 10, '0.00', '500.00', 'Opening Balance Equity Offset for litan', NULL, 'approved', 1, 1, '2026-12-24 18:04:43', NULL),
(31, '2026-12-25', 1, 'OPN-2026-0011', 'Opening_Balance', 25, NULL, 'Customer', 'OPN-2026-0011', 11, '200.00', '0.00', 'Opening Balance (Receivable) for Md Litan', NULL, 'approved', 1, 1, '2026-12-24 20:02:18', NULL),
(32, '2026-12-25', 1, 'OPN-2026-0011', 'Opening_Balance', 11, NULL, 'None', 'OPN-2026-0011', 11, '0.00', '200.00', 'Opening Balance Equity Offset for Md Litan', NULL, 'approved', 1, 1, '2026-12-24 20:02:18', NULL),
(35, '2026-12-25', 1, 'OPN-2026-0013', 'Opening_Balance', 25, 13, 'Customer', 'OPN-2026-0013', 13, '5000.00', '0.00', 'Opening Balance (Receivable) for Md Hasa Ali', NULL, 'approved', 1, 1, '2026-12-25 03:06:07', NULL),
(36, '2026-12-25', 1, 'OPN-2026-0013', 'Opening_Balance', 11, NULL, 'None', 'OPN-2026-0013', 13, '0.00', '5000.00', 'Opening Balance Equity Offset for Md Hasa Ali', NULL, 'approved', 1, 1, '2026-12-25 03:06:07', NULL),
(39, '2026-12-25', 1, 'CR-2612001', 'Receipt', 44, NULL, 'None', 'CR-2612001', 11, '5000.00', '0.00', '5000', NULL, 'approved', 1, 1, '2026-12-25 03:07:01', NULL),
(40, '2026-12-25', 1, 'CR-2612001', 'Receipt', 25, 13, 'Customer', 'CR-2612001', 11, '0.00', '5000.00', '5000', NULL, 'approved', 1, 1, '2026-12-25 03:07:01', NULL),
(41, '2026-12-25', 1, 'OPN-2026-0014', 'Opening_Balance', 31, 14, 'Supplier', 'OPN-2026-0014', 14, '0.00', '5000.00', 'Opening Balance (Payable) for Auto  Mill', NULL, 'approved', 1, 1, '2026-12-25 03:07:29', NULL),
(42, '2026-12-25', 1, 'OPN-2026-0014', 'Opening_Balance', 11, NULL, 'None', 'OPN-2026-0014', 14, '5000.00', '0.00', 'Opening Balance Equity Offset for Auto  Mill', NULL, 'approved', 1, 1, '2026-12-25 03:07:29', NULL),
(43, '2026-12-25', 1, 'OPN-2026-0015', 'Opening_Balance', 25, 15, 'Customer', 'OPN-2026-0015', 15, '50.00', '0.00', 'Opening Balance (Receivable) for M/S Rice Mill', NULL, 'approved', 1, 1, '2026-12-25 03:40:27', NULL),
(44, '2026-12-25', 1, 'OPN-2026-0015', 'Opening_Balance', 11, NULL, 'None', 'OPN-2026-0015', 15, '0.00', '50.00', 'Opening Balance Equity Offset for M/S Rice Mill', NULL, 'approved', 1, 1, '2026-12-25 03:40:27', NULL),
(47, '2026-12-25', 1, 'CR-2612002', 'Receipt', 44, NULL, 'None', 'CR-2612002', 12, '6000.00', '0.00', 'Received for Customer Advance (CR-2612002)', NULL, 'approved', 1, 1, '2026-12-25 04:52:17', NULL),
(48, '2026-12-25', 1, 'CR-2612002', 'Receipt', 33, 12, 'Customer', 'CR-2612002', 12, '0.00', '6000.00', 'Customer Advance (CR-2612002)', NULL, 'approved', 1, 1, '2026-12-25 04:52:17', NULL),
(49, '2026-12-25', 1, 'SP-2612001', 'Payment', 28, 14, 'Supplier', 'SP-2612001', 1, '55.00', '0.00', 'Supplier Advance (SP-2612001)', NULL, 'approved', 1, 1, '2026-12-25 05:14:09', NULL),
(50, '2026-12-25', 1, 'SP-2612001', 'Payment', 47, NULL, 'None', 'SP-2612001', 1, '0.00', '55.00', 'Paid for Supplier Advance (SP-2612001)', NULL, 'approved', 1, 1, '2026-12-25 05:14:09', NULL),
(51, '2026-12-25', 1, 'BP-2612001', 'Broker_Payment', 30, 19, 'Broker', 'BP-2612001', 1, '40.00', '0.00', '6', NULL, 'approved', 1, 1, '2026-12-25 05:24:37', NULL),
(52, '2026-12-25', 1, 'BP-2612001', 'Broker_Payment', 47, NULL, 'None', 'BP-2612001', 1, '0.00', '40.00', '6', NULL, 'approved', 1, 1, '2026-12-25 05:24:37', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `login_credential`
--

CREATE TABLE `login_credential` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_type` enum('staff') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'কোন প্রোফাইল টেবিলে user_id যাবে (staff.id, )',
  `user_id` int(10) UNSIGNED NOT NULL COMMENT 'staff.id বা customers.id',
  `role_id` int(10) UNSIGNED NOT NULL,
  `username` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'ইংরেজি ছোট অক্ষর/সংখ্যা/_ . -; @ থাকবে না ও ফোন নম্বরের মতো হবে না',
  `email` varchar(190) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'ছোট হাতের অক্ষরে',
  `phone_no` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'সবসময় 01XXXXXXXXX ফরম্যাটে (+880 ছাড়া)',
  `password_hash` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'bcrypt',
  `must_change_password` tinyint(1) NOT NULL DEFAULT 0,
  `failed_login_count` smallint(5) UNSIGNED NOT NULL DEFAULT 0,
  `locked_until` datetime DEFAULT NULL,
  `otp_hash` char(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'ভবিষ্যতের OTP লগইন/রিসেটের জন্য — কোডের SHA-256, সরল কোড নয়',
  `otp_expiry` datetime DEFAULT NULL,
  `remember_token_hash` char(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'ভবিষ্যতের "আমাকে মনে রাখো" এর জন্য — টোকেনের SHA-256',
  `is_active` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1 = চালু, 0 = বন্ধ',
  `last_login_at` datetime DEFAULT NULL,
  `last_login_ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL COMMENT 'সফট ডিলিট'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `login_credential`
--

INSERT INTO `login_credential` (`id`, `user_type`, `user_id`, `role_id`, `username`, `email`, `phone_no`, `password_hash`, `must_change_password`, `failed_login_count`, `locked_until`, `otp_hash`, `otp_expiry`, `remember_token_hash`, `is_active`, `last_login_at`, `last_login_ip`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'staff', 1, 1, 'admin', NULL, NULL, '$2y$12$o3DsNWAfPeUlV.6ZbjUoMu7GUKOykbJGWGlty8Xw1.XOYepIPZa0K', 0, 0, NULL, NULL, NULL, NULL, 1, '2026-12-25 09:01:27', '::1', '2026-11-18 21:03:25', '2026-12-25 09:01:27', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `parties`
--

CREATE TABLE `parties` (
  `id` int(11) NOT NULL,
  `party_code` varchar(50) DEFAULT NULL,
  `party_name` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `party_type` enum('Customer','Supplier','Both','Broker') NOT NULL DEFAULT 'Customer',
  `commission_type` enum('Per_Bag','Percentage') DEFAULT 'Per_Bag',
  `commission_rate` decimal(10,2) NOT NULL DEFAULT 0.00,
  `vat_reg_no` varchar(100) DEFAULT NULL,
  `nid_no` varchar(50) DEFAULT NULL,
  `tin_no` varchar(50) DEFAULT NULL,
  `business_name` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `postal_code` varchar(20) DEFAULT NULL,
  `opening_balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `opening_balance_side` enum('Receivable','Payable') NOT NULL DEFAULT 'Receivable',
  `current_balance` decimal(15,2) NOT NULL DEFAULT 0.00,
  `current_balance_side` enum('Receivable','Payable') NOT NULL DEFAULT 'Receivable',
  `photo` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `parties`
--

INSERT INTO `parties` (`id`, `party_code`, `party_name`, `phone`, `email`, `party_type`, `commission_type`, `commission_rate`, `vat_reg_no`, `nid_no`, `tin_no`, `business_name`, `address`, `city`, `postal_code`, `opening_balance`, `opening_balance_side`, `current_balance`, `current_balance_side`, `photo`, `is_active`, `created_by`, `created_at`, `updated_at`) VALUES
(12, NULL, 'Ali Hasan', '35544543', NULL, 'Customer', 'Per_Bag', '0.00', NULL, NULL, NULL, NULL, 'Tangail', NULL, NULL, '0.00', 'Receivable', '6000.00', 'Payable', NULL, 1, 1, '2026-12-25 03:04:21', '2026-12-25 04:52:17'),
(13, NULL, 'Md Hasa Ali', '017282522', NULL, 'Customer', 'Per_Bag', '0.00', NULL, NULL, NULL, NULL, '555', NULL, NULL, '5000.00', 'Receivable', '0.00', 'Receivable', NULL, 1, 1, '2026-12-25 03:06:07', '2026-12-25 03:07:01'),
(14, NULL, 'Auto  Mill', '0145455', NULL, 'Supplier', 'Per_Bag', '0.00', NULL, NULL, NULL, NULL, '', NULL, NULL, '5000.00', 'Payable', '4945.00', 'Payable', NULL, 1, 1, '2026-12-25 03:07:29', '2026-12-25 05:14:09'),
(15, NULL, 'M/S Rice Mill', '08182625', NULL, 'Both', 'Per_Bag', '0.00', NULL, NULL, NULL, NULL, 'dhaka', NULL, NULL, '50.00', 'Receivable', '50.00', 'Receivable', NULL, 1, 1, '2026-12-25 03:40:27', NULL),
(16, NULL, 'Alahi traders এলাহি ট্রেডার্স', '22222222', NULL, 'Customer', 'Per_Bag', '0.00', NULL, NULL, NULL, NULL, '', NULL, NULL, '0.00', 'Receivable', '0.00', 'Receivable', NULL, 1, 1, '2026-12-25 03:42:58', NULL),
(18, NULL, 'ALiM', '0444', NULL, 'Supplier', 'Per_Bag', '0.00', NULL, NULL, NULL, NULL, '', NULL, NULL, '0.00', 'Payable', '0.00', 'Receivable', NULL, 1, 1, '2026-12-25 04:49:58', '2026-12-25 04:49:58'),
(19, NULL, 'Mmam', '1111', NULL, 'Broker', 'Per_Bag', '0.00', NULL, NULL, NULL, NULL, '', NULL, NULL, '0.00', 'Receivable', '40.00', 'Receivable', NULL, 1, 1, '2026-12-25 05:24:21', '2026-12-25 05:24:37');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'রোলের নাম (দেখানোর জন্য)',
  `slug` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'কোডে ব্যবহারের নাম, যেমন super_admin',
  `user_type` enum('staff','member','trainer') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'staff' COMMENT 'এই রোল কোন ধরনের ইউজারের জন্য',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `permissions` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'অনুমতির তালিকা, যেমন ["projects.edit","menus.edit"]' CHECK (json_valid(`permissions`)),
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='অ্যাডমিন রোল';

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `slug`, `user_type`, `description`, `permissions`, `created_at`) VALUES
(1, 'staff', 'staff', 'staff', 'কোটেশন চান ও নিজের অনুরোধ দেখেন', NULL, '2026-11-18 20:35:22');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `business_title` varchar(255) NOT NULL,
  `business_name` varchar(255) NOT NULL,
  `business_name_bn` varchar(255) DEFAULT NULL,
  `tagline` varchar(255) DEFAULT NULL,
  `address` text NOT NULL,
  `address_bn` text DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) NOT NULL,
  `website` varchar(255) DEFAULT NULL,
  `facebook_url` varchar(255) DEFAULT NULL,
  `trade_license_no` varchar(100) DEFAULT NULL,
  `bin_no` varchar(100) DEFAULT NULL,
  `tin_no` varchar(100) DEFAULT NULL,
  `logo_path` varchar(255) DEFAULT NULL,
  `favicon_path` varchar(255) DEFAULT NULL,
  `country` varchar(100) NOT NULL DEFAULT 'Bangladesh',
  `currency_code` varchar(20) NOT NULL DEFAULT 'BDT',
  `currency_symbol` varchar(20) NOT NULL DEFAULT '৳',
  `language` varchar(50) NOT NULL DEFAULT 'bn',
  `timezone` varchar(50) NOT NULL DEFAULT 'Asia/Dhaka',
  `date_format` varchar(30) NOT NULL DEFAULT 'd-m-Y',
  `invoice_prefix` varchar(30) NOT NULL DEFAULT 'INV-',
  `invoice_footer_note` text DEFAULT NULL,
  `default_warehouse_id` int(11) DEFAULT 1,
  `default_cash_account_id` int(11) DEFAULT NULL,
  `active_fiscal_year_id` int(11) DEFAULT NULL,
  `subscription_status` tinyint(1) NOT NULL DEFAULT 1,
  `expiry_date` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `business_title`, `business_name`, `business_name_bn`, `tagline`, `address`, `address_bn`, `email`, `phone`, `website`, `facebook_url`, `trade_license_no`, `bin_no`, `tin_no`, `logo_path`, `favicon_path`, `country`, `currency_code`, `currency_symbol`, `language`, `timezone`, `date_format`, `invoice_prefix`, `invoice_footer_note`, `default_warehouse_id`, `default_cash_account_id`, `active_fiscal_year_id`, `subscription_status`, `expiry_date`, `created_at`, `updated_at`) VALUES
(1, 'M/S SAHA AZIZIA RICE AGENCY', 'M/S SAHA AZIZIA RICE AGENCY', 'মেসার্স শাহ্ আজিজিয়া রাইস এজেন্সি', 'উন্নতমানের পাইকারি ও খুচরা চাল বিক্রেতা', 'In front of Rupali Bank, 78/79 New Chaktai, Chattogram', 'রূপালী ব্যাংকের সামনে, ৭৮/৭৯ নতুন চাক্তাই, চট্টগ্রাম', 'azizulhasan970255@gmail.com', '০১৮২৩৯৭০২৫৫, ০১৮৫০৩০৪৬৮৭', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Bangladesh', 'BDT', '৳', 'bn', 'Asia/Dhaka', 'd-m-Y', 'INV-', 'বিক্রিত পণ্য ফেরতযোগ্য নয়। ধন্যবাদ।', 1, NULL, NULL, 1, NULL, '2026-12-23 16:04:14', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `designation` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'পদবি',
  `mobile_number` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'মোবাইল নম্বর',
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkedin_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_show` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 = Show on Home Page, 0 = Hide',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL COMMENT 'সফট ডিলিট'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='স্টাফ প্রোফাইল (লগইন login_credential এ)';

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `full_name`, `designation`, `mobile_number`, `email`, `linkedin_url`, `facebook_url`, `bio`, `avatar_path`, `sort_order`, `is_show`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Super Admin', 'super admin', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, '2026-11-18 21:00:48', '2026-11-23 10:54:09', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `supplier_payments`
--

CREATE TABLE `supplier_payments` (
  `id` int(11) NOT NULL,
  `payment_no` varchar(50) NOT NULL,
  `payment_date` date NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `pay_account_id` int(11) NOT NULL,
  `payment_type` enum('Due_Payment','Advance') NOT NULL DEFAULT 'Due_Payment',
  `amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `narration` text DEFAULT NULL,
  `created_by` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `supplier_payments`
--

INSERT INTO `supplier_payments` (`id`, `payment_no`, `payment_date`, `supplier_id`, `pay_account_id`, `payment_type`, `amount`, `narration`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'SP-2612001', '2026-12-25', 14, 47, 'Advance', '55.00', '', 1, '2026-12-25 05:14:09', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_id`,`user_type`),
  ADD KEY `idx_table_record` (`table_name`,`record_id`),
  ADD KEY `idx_action_date` (`action_type`,`created_at`);

--
-- Indexes for table `broker_payments`
--
ALTER TABLE `broker_payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_broker_payments_no` (`payment_no`),
  ADD KEY `idx_broker_payments_date` (`payment_date`),
  ADD KEY `idx_broker_payments_broker` (`broker_id`),
  ADD KEY `idx_broker_payments_account` (`pay_account_id`);

--
-- Indexes for table `chart_of_accounts`
--
ALTER TABLE `chart_of_accounts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_coa_account_code` (`account_code`),
  ADD UNIQUE KEY `uk_coa_slug` (`account_slug`),
  ADD KEY `idx_coa_parent` (`parent_id`),
  ADD KEY `idx_coa_root_type` (`root_type`),
  ADD KEY `idx_coa_system_tag` (`system_tag`);

--
-- Indexes for table `customer_receipts`
--
ALTER TABLE `customer_receipts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_receipts_no` (`receipt_no`),
  ADD KEY `idx_receipts_date` (`receipt_date`),
  ADD KEY `idx_receipts_customer` (`customer_id`),
  ADD KEY `idx_receipts_account` (`receive_account_id`);

--
-- Indexes for table `fiscal_years`
--
ALTER TABLE `fiscal_years`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_fiscal_name` (`fiscal_name`),
  ADD KEY `idx_fiscal_period` (`start_date`,`end_date`),
  ADD KEY `idx_fiscal_closed` (`is_closed`);

--
-- Indexes for table `ledger_entries`
--
ALTER TABLE `ledger_entries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ledger_date` (`entry_date`),
  ADD KEY `idx_ledger_fiscal` (`fiscal_year_id`),
  ADD KEY `idx_ledger_voucher` (`voucher_no`,`voucher_type`),
  ADD KEY `idx_ledger_account` (`account_id`),
  ADD KEY `idx_ledger_party` (`party_id`,`party_role`),
  ADD KEY `idx_ledger_source` (`source_id`,`voucher_type`),
  ADD KEY `idx_ledger_status` (`approval_status`);

--
-- Indexes for table `login_credential`
--
ALTER TABLE `login_credential`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `parties`
--
ALTER TABLE `parties`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_parties_code` (`party_code`),
  ADD KEY `idx_parties_type` (`party_type`),
  ADD KEY `idx_parties_active` (`is_active`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_settings_fiscal_year` (`active_fiscal_year_id`),
  ADD KEY `idx_settings_cash_acc` (`default_cash_account_id`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `supplier_payments`
--
ALTER TABLE `supplier_payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_supplier_payments_no` (`payment_no`),
  ADD KEY `idx_supplier_payments_date` (`payment_date`),
  ADD KEY `idx_supplier_payments_supplier` (`supplier_id`),
  ADD KEY `idx_supplier_payments_account` (`pay_account_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `broker_payments`
--
ALTER TABLE `broker_payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `chart_of_accounts`
--
ALTER TABLE `chart_of_accounts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `customer_receipts`
--
ALTER TABLE `customer_receipts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `fiscal_years`
--
ALTER TABLE `fiscal_years`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `ledger_entries`
--
ALTER TABLE `ledger_entries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `login_credential`
--
ALTER TABLE `login_credential`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `parties`
--
ALTER TABLE `parties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `supplier_payments`
--
ALTER TABLE `supplier_payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `broker_payments`
--
ALTER TABLE `broker_payments`
  ADD CONSTRAINT `fk_broker_payments_account` FOREIGN KEY (`pay_account_id`) REFERENCES `chart_of_accounts` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_broker_payments_broker` FOREIGN KEY (`broker_id`) REFERENCES `parties` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `customer_receipts`
--
ALTER TABLE `customer_receipts`
  ADD CONSTRAINT `fk_receipts_account` FOREIGN KEY (`receive_account_id`) REFERENCES `chart_of_accounts` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_receipts_customer` FOREIGN KEY (`customer_id`) REFERENCES `parties` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `ledger_entries`
--
ALTER TABLE `ledger_entries`
  ADD CONSTRAINT `fk_ledger_account` FOREIGN KEY (`account_id`) REFERENCES `chart_of_accounts` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ledger_fiscal` FOREIGN KEY (`fiscal_year_id`) REFERENCES `fiscal_years` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ledger_party` FOREIGN KEY (`party_id`) REFERENCES `parties` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `settings`
--
ALTER TABLE `settings`
  ADD CONSTRAINT `fk_settings_cash_acc` FOREIGN KEY (`default_cash_account_id`) REFERENCES `chart_of_accounts` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_settings_fiscal_year` FOREIGN KEY (`active_fiscal_year_id`) REFERENCES `fiscal_years` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `supplier_payments`
--
ALTER TABLE `supplier_payments`
  ADD CONSTRAINT `fk_supplier_payments_account` FOREIGN KEY (`pay_account_id`) REFERENCES `chart_of_accounts` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_supplier_payments_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `parties` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
