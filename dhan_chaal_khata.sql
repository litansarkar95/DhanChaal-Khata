-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 26, 2026 at 06:36 PM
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
-- Table structure for table `acc_journal_vouchers`
--

CREATE TABLE `acc_journal_vouchers` (
  `id` int(11) NOT NULL,
  `voucher_no` varchar(255) NOT NULL,
  `voucher_date` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` int(11) DEFAULT NULL,
  `total_debit` decimal(10,2) NOT NULL,
  `total_credit` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `acc_journal_vouchers`
--

INSERT INTO `acc_journal_vouchers` (`id`, `voucher_no`, `voucher_date`, `description`, `is_active`, `total_debit`, `total_credit`) VALUES
(3, '2612002', 1798221600, '444', 1, '4000.00', '4000.00'),
(4, '2612003', 1798221600, '2612003', 1, '9500.00', '9500.00'),
(5, '2612004', 1798221600, '2612004', 1, '6000.00', '6000.00'),
(6, 'JV-2612005', 1797789600, 'wedwe', 1, '600.00', '600.00');

-- --------------------------------------------------------

--
-- Table structure for table `acc_jv_details`
--

CREATE TABLE `acc_jv_details` (
  `id` int(11) NOT NULL,
  `journal_id` int(11) NOT NULL,
  `coa_id` int(11) NOT NULL,
  `debit` decimal(15,2) DEFAULT 0.00,
  `credit` decimal(15,2) DEFAULT 0.00,
  `remark` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `acc_jv_details`
--

INSERT INTO `acc_jv_details` (`id`, `journal_id`, `coa_id`, `debit`, `credit`, `remark`) VALUES
(9, 3, 10, '0.00', '4000.00', '444'),
(10, 3, 49, '4000.00', '0.00', '444'),
(11, 4, 10, '0.00', '9500.00', '2612003'),
(12, 4, 48, '9500.00', '0.00', '2612003'),
(13, 5, 20, '6000.00', '0.00', '2612004'),
(14, 5, 48, '0.00', '6000.00', '2612004'),
(15, 6, 38, '600.00', '0.00', 'wedwe'),
(16, 6, 49, '0.00', '600.00', 'wedwe');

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
(45, 1, 1, 'staff', 1, 'party', 'parties', '20', 'INSERT', NULL, '{\"party_code\":null,\"party_name\":\"Md lItan\",\"phone\":\"3333\",\"email\":null,\"party_type\":\"Customer\",\"commission_type\":\"Per_Bag\",\"commission_rate\":0,\"business_name\":null,\"address\":\"\",\"opening_balance\":5000,\"opening_balance_side\":\"Receivable\",\"current_balance\":5000,\"current_balance_side\":\"Receivable\",\"is_active\":1,\"created_by\":1}', 'New party created: Md lItan', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 20:30:53'),
(46, 1, 1, 'staff', 1, 'party', 'parties', '21', 'INSERT', NULL, '{\"party_code\":null,\"party_name\":\"hasan\",\"phone\":\"555\",\"email\":null,\"party_type\":\"Customer\",\"commission_type\":\"Per_Bag\",\"commission_rate\":0,\"business_name\":null,\"address\":\"\",\"opening_balance\":0,\"opening_balance_side\":\"Receivable\",\"current_balance\":0,\"current_balance_side\":\"Receivable\",\"is_active\":1,\"created_by\":1}', 'New party created: hasan', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 20:31:03'),
(47, 1, 1, 'staff', 1, 'customer_receipt', 'customer_receipts', '13', 'INSERT', NULL, '{\"receipt_no\":\"CR-2612001\",\"receipt_date\":\"2026-12-25\",\"customer_id\":21,\"receive_account_id\":47,\"receipt_type\":\"Advance\",\"amount\":500,\"narration\":\"\",\"created_by\":1}', 'Customer receipt created: CR-2612001 (500)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 20:31:28'),
(48, 1, 1, 'staff', 1, 'customer_receipt', 'customer_receipts', '14', 'INSERT', NULL, '{\"receipt_no\":\"CR-2612002\",\"receipt_date\":\"2026-12-25\",\"customer_id\":20,\"receive_account_id\":49,\"receipt_type\":\"Due\",\"amount\":100,\"narration\":\"\",\"created_by\":1}', 'Customer receipt created: CR-2612002 (100)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 20:31:46'),
(49, 1, 1, 'staff', 1, 'party', 'parties', '22', 'INSERT', NULL, '{\"party_code\":null,\"party_name\":\"M\\/S Rice mIll\",\"phone\":\"4444\",\"email\":null,\"party_type\":\"Customer\",\"commission_type\":\"Per_Bag\",\"commission_rate\":0,\"business_name\":null,\"address\":\"\",\"opening_balance\":0,\"opening_balance_side\":\"Payable\",\"current_balance\":0,\"current_balance_side\":\"Payable\",\"is_active\":1,\"created_by\":1}', 'New party created: M/S Rice mIll', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 20:55:34'),
(50, 1, 1, 'staff', 1, 'party', 'parties', '22', 'UPDATE', '{\"id\":\"22\",\"party_code\":null,\"party_name\":\"M\\/S Rice mIll\",\"phone\":\"4444\",\"email\":null,\"party_type\":\"Customer\",\"commission_type\":\"Per_Bag\",\"commission_rate\":\"0.00\",\"vat_reg_no\":null,\"nid_no\":null,\"tin_no\":null,\"business_name\":null,\"address\":\"\",\"city\":null,\"postal_code\":null,\"opening_balance\":\"0.00\",\"opening_balance_side\":\"Payable\",\"current_balance\":\"0.00\",\"current_balance_side\":\"Receivable\",\"photo\":null,\"is_active\":\"1\",\"created_by\":\"1\",\"created_at\":\"2026-12-25 20:55:34\",\"updated_at\":\"2026-12-25 20:55:34\"}', '{\"party_name\":\"M\\/S Rice mIll\",\"phone\":\"4444\",\"email\":null,\"party_type\":\"Supplier\",\"commission_type\":\"Per_Bag\",\"commission_rate\":\"0.00\",\"business_name\":null,\"is_active\":\"1\",\"address\":\"\",\"opening_balance\":0,\"opening_balance_side\":\"Payable\"}', 'Party updated: M/S Rice mIll', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 20:55:56'),
(51, 1, 1, 'staff', 1, 'supplier_payment', 'supplier_payments', '2', 'INSERT', NULL, '{\"payment_no\":\"SP-2612001\",\"payment_date\":\"2026-12-25\",\"supplier_id\":22,\"pay_account_id\":44,\"payment_type\":\"Advance\",\"amount\":6000,\"narration\":\"\",\"created_by\":1}', 'Supplier payment created: SP-2612001 (6000)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 20:56:08'),
(52, 1, 1, 'staff', 1, 'party', 'parties', '23', 'INSERT', NULL, '{\"party_code\":null,\"party_name\":\"Test Customr\",\"phone\":\"0181444\",\"email\":null,\"party_type\":\"Customer\",\"commission_type\":\"Per_Bag\",\"commission_rate\":0,\"business_name\":null,\"address\":\"test\",\"opening_balance\":500,\"opening_balance_side\":\"Receivable\",\"current_balance\":500,\"current_balance_side\":\"Receivable\",\"is_active\":1,\"created_by\":1}', 'New party created: Test Customr', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 21:25:28'),
(53, 1, 1, 'staff', 1, 'customer_receipt', 'customer_receipts', '15', 'INSERT', NULL, '{\"receipt_no\":\"CR-2612003\",\"receipt_date\":\"2026-12-25\",\"customer_id\":23,\"receive_account_id\":44,\"receipt_type\":\"Due\",\"amount\":300,\"narration\":\"555\",\"created_by\":1}', 'Customer receipt created: CR-2612003 (300)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 21:26:08'),
(54, 1, 1, 'staff', 1, 'party', 'parties', '23', 'UPDATE', '{\"id\":\"23\",\"party_code\":null,\"party_name\":\"Test Customr\",\"phone\":\"0181444\",\"email\":null,\"party_type\":\"Customer\",\"commission_type\":\"Per_Bag\",\"commission_rate\":\"0.00\",\"vat_reg_no\":null,\"nid_no\":null,\"tin_no\":null,\"business_name\":null,\"address\":\"test\",\"city\":null,\"postal_code\":null,\"opening_balance\":\"500.00\",\"opening_balance_side\":\"Receivable\",\"current_balance\":\"200.00\",\"current_balance_side\":\"Receivable\",\"photo\":null,\"is_active\":\"1\",\"created_by\":\"1\",\"created_at\":\"2026-12-25 21:25:28\",\"updated_at\":\"2026-12-25 21:26:08\"}', '{\"party_name\":\"Test Customr\",\"phone\":\"0181444\",\"email\":null,\"party_type\":\"Customer\",\"commission_type\":\"Per_Bag\",\"commission_rate\":\"0.00\",\"business_name\":null,\"is_active\":\"1\",\"address\":\"test\",\"opening_balance\":1500,\"opening_balance_side\":\"Receivable\"}', 'Party updated: Test Customr', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 21:26:40'),
(55, 1, 1, 'staff', 1, 'supplier_payment', 'supplier_payments', '2', 'UPDATE', '{\"id\":\"2\",\"payment_no\":\"SP-2612001\",\"payment_date\":\"2026-12-25\",\"supplier_id\":\"22\",\"pay_account_id\":\"44\",\"payment_type\":\"Advance\",\"amount\":\"6000.00\",\"narration\":\"\",\"created_by\":\"1\",\"created_at\":\"2026-12-25 20:56:08\",\"updated_at\":null}', '{\"payment_date\":\"2026-12-25\",\"supplier_id\":22,\"pay_account_id\":44,\"payment_type\":\"Advance\",\"amount\":5000,\"narration\":\"teee\"}', 'Supplier payment updated: SP-2612001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 22:24:47'),
(56, 1, 1, 'staff', 1, 'supplier_payment', 'supplier_payments', '2', 'DELETE', '{\"id\":\"2\",\"payment_no\":\"SP-2612001\",\"payment_date\":\"2026-12-25\",\"supplier_id\":\"22\",\"pay_account_id\":\"44\",\"payment_type\":\"Advance\",\"amount\":\"5000.00\",\"narration\":\"teee\",\"created_by\":\"1\",\"created_at\":\"2026-12-25 20:56:08\",\"updated_at\":\"2026-12-25 22:24:47\"}', NULL, 'Supplier payment deleted: SP-2612001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 22:24:58'),
(57, 1, 1, 'staff', 1, 'customer_receipt', 'customer_receipts', '15', 'UPDATE', '{\"id\":\"15\",\"receipt_no\":\"CR-2612003\",\"receipt_date\":\"2026-12-25\",\"customer_id\":\"23\",\"receive_account_id\":\"44\",\"receipt_type\":\"Due\",\"amount\":\"300.00\",\"narration\":\"555\",\"created_by\":\"1\",\"created_at\":\"2026-12-25 21:26:08\",\"updated_at\":null}', '{\"receipt_date\":\"2026-12-25\",\"customer_id\":23,\"receive_account_id\":44,\"receipt_type\":\"Due\",\"amount\":300,\"narration\":\"555\"}', 'Customer receipt updated: CR-2612003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 22:25:30'),
(58, 1, 1, 'staff', 1, 'customer_receipt', 'customer_receipts', '15', 'DELETE', '{\"id\":\"15\",\"receipt_no\":\"CR-2612003\",\"receipt_date\":\"2026-12-25\",\"customer_id\":\"23\",\"receive_account_id\":\"44\",\"receipt_type\":\"Due\",\"amount\":\"300.00\",\"narration\":\"555\",\"created_by\":\"1\",\"created_at\":\"2026-12-25 21:26:08\",\"updated_at\":null}', NULL, 'Customer receipt deleted: CR-2612003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 22:25:33'),
(59, 1, 1, 'staff', 1, 'customer_receipt', 'customer_receipts', '13', 'DELETE', '{\"id\":\"13\",\"receipt_no\":\"CR-2612001\",\"receipt_date\":\"2026-12-25\",\"customer_id\":\"21\",\"receive_account_id\":\"47\",\"receipt_type\":\"Advance\",\"amount\":\"500.00\",\"narration\":\"\",\"created_by\":\"1\",\"created_at\":\"2026-12-25 20:31:28\",\"updated_at\":null}', NULL, 'Customer receipt deleted: CR-2612001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 22:25:35'),
(60, 1, 1, 'staff', 1, 'customer_receipt', 'customer_receipts', '14', 'DELETE', '{\"id\":\"14\",\"receipt_no\":\"CR-2612002\",\"receipt_date\":\"2026-12-25\",\"customer_id\":\"20\",\"receive_account_id\":\"49\",\"receipt_type\":\"Due\",\"amount\":\"100.00\",\"narration\":\"\",\"created_by\":\"1\",\"created_at\":\"2026-12-25 20:31:46\",\"updated_at\":null}', NULL, 'Customer receipt deleted: CR-2612002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 22:25:37'),
(61, 1, 1, 'staff', 1, 'product', 'products', '1', 'INSERT', NULL, '{\"product_code\":null,\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_id\":1,\"default_purchase_price\":0,\"default_sale_price\":0,\"description\":null,\"is_active\":1}', 'New product created: অনজন কাটারি onjon katari', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 22:53:26'),
(62, 1, 1, 'staff', 1, 'product', 'products', '1', 'UPDATE', '{\"id\":\"1\",\"product_code\":null,\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_id\":\"1\",\"default_purchase_price\":\"0.00\",\"default_sale_price\":\"0.00\",\"description\":null,\"is_active\":\"1\",\"created_at\":\"2026-12-25 22:53:26\",\"updated_at\":null}', '{\"product_code\":null,\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_id\":1,\"default_purchase_price\":500,\"default_sale_price\":700,\"description\":null,\"is_active\":1}', 'Product updated: অনজন কাটারি onjon katari', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 22:53:59'),
(63, 1, 1, 'staff', 1, 'party', 'parties', '24', 'INSERT', NULL, '{\"party_code\":null,\"party_name\":\"44\",\"phone\":\"4\",\"email\":null,\"party_type\":\"Supplier\",\"commission_type\":\"Per_Bag\",\"commission_rate\":0,\"business_name\":null,\"address\":\"4\",\"opening_balance\":0,\"opening_balance_side\":\"Payable\",\"current_balance\":0,\"current_balance_side\":\"Payable\",\"is_active\":1,\"created_by\":1}', 'New party created: 44', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 23:53:50'),
(64, 1, 1, 'staff', 1, 'purchase', 'purchases', '2', 'INSERT', NULL, '{\"purchase_date\":\"2026-12-25\",\"invoice_no\":\"2612001\",\"warehouse_id\":1,\"supplier_id\":24,\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"total_bags\":4,\"items_subtotal\":2000,\"transport_charge\":0,\"labor_charge\":44,\"adjustment_amount\":4,\"net_total\":2004,\"paid_amount\":4,\"payment_account_id\":44,\"narration\":null,\"created_by\":1}', 'Purchase created: 2612001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-25 23:58:33'),
(65, 1, 1, 'staff', 1, 'purchase', 'purchases', '3', 'INSERT', NULL, '{\"purchase_date\":\"2026-12-25\",\"invoice_no\":\"2612002\",\"warehouse_id\":1,\"supplier_id\":22,\"transport_mode\":\"By Truck\",\"vehicle_no\":\"ee\",\"gate_pass_no\":\"4rrr\",\"total_bags\":4,\"items_subtotal\":2000,\"transport_charge\":4,\"labor_charge\":44,\"adjustment_amount\":-4,\"net_total\":1996,\"paid_amount\":5,\"payment_account_id\":46,\"narration\":\"555\",\"created_by\":1}', 'Purchase created: 2612002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 00:00:02'),
(66, 1, 1, 'staff', 1, 'purchase', 'purchases', '4', 'INSERT', NULL, '{\"master\":{\"purchase_date\":\"2026-12-26\",\"invoice_no\":\"2612003\",\"warehouse_id\":1,\"supplier_id\":22,\"transport_mode\":\"Self\",\"vehicle_no\":null,\"gate_pass_no\":\"5\",\"total_bags\":4,\"items_subtotal\":2000,\"transport_charge\":4,\"labor_charge\":5,\"adjustment_amount\":0,\"net_total\":2000,\"paid_amount\":5,\"payment_account_id\":46,\"narration\":\"555\",\"created_by\":1},\"details\":[{\"product_id\":1,\"warehouse_id\":1,\"supplier_id\":22,\"unit_id\":1,\"bags\":4,\"price_per_bag\":500,\"line_total\":2000}]}', 'Purchase created: 2612003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 00:09:35'),
(67, 1, 1, 'staff', 1, 'purchase', 'purchases', '5', 'INSERT', NULL, '{\"master\":{\"purchase_date\":\"2026-12-26\",\"invoice_no\":\"2612004\",\"warehouse_id\":1,\"supplier_id\":22,\"transport_mode\":\"By Truck\",\"vehicle_no\":\"444\",\"gate_pass_no\":\"444\",\"total_bags\":5,\"items_subtotal\":2500,\"transport_charge\":56,\"labor_charge\":555,\"adjustment_amount\":0,\"net_total\":2500,\"paid_amount\":0,\"payment_account_id\":null,\"narration\":null,\"created_by\":1},\"details\":[{\"product_id\":1,\"warehouse_id\":1,\"supplier_id\":22,\"unit_id\":1,\"bags\":5,\"price_per_bag\":500,\"line_total\":2500}]}', 'Purchase created: 2612004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 00:16:34'),
(68, 1, 1, 'staff', 1, 'purchase', 'purchases', '5', 'UPDATE', '{\"master\":{\"id\":\"5\",\"purchase_date\":\"2026-12-26\",\"invoice_no\":\"2612004\",\"warehouse_id\":\"1\",\"supplier_id\":\"22\",\"transport_mode\":\"By Truck\",\"vehicle_no\":\"444\",\"gate_pass_no\":\"444\",\"total_bags\":\"5.00\",\"items_subtotal\":\"2500.00\",\"transport_charge\":\"56.00\",\"labor_charge\":\"555.00\",\"adjustment_amount\":\"0.00\",\"net_total\":\"2500.00\",\"paid_amount\":\"0.00\",\"payment_account_id\":null,\"narration\":null,\"created_by\":\"1\",\"created_at\":\"2026-12-26 00:16:34\",\"updated_at\":null,\"supplier_name\":\"M\\/S Rice mIll\",\"supplier_phone\":\"4444\",\"supplier_address\":\"\",\"warehouse_name\":\"Inventory\"},\"details\":[{\"id\":\"5\",\"purchase_id\":\"5\",\"warehouse_id\":\"1\",\"supplier_id\":\"22\",\"product_id\":\"1\",\"unit_id\":\"1\",\"bags\":\"5.00\",\"price_per_bag\":\"500.00\",\"line_total\":\"2500.00\",\"created_at\":\"2026-12-26 00:16:34\",\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_name\":\"২৫ কেজি বস্তা\"}]}', '{\"master\":{\"purchase_date\":\"2026-12-26\",\"invoice_no\":\"2612004\",\"warehouse_id\":1,\"supplier_id\":22,\"transport_mode\":\"By Truck\",\"vehicle_no\":\"444\",\"gate_pass_no\":\"444\",\"total_bags\":15,\"items_subtotal\":7500,\"transport_charge\":56,\"labor_charge\":555,\"adjustment_amount\":0,\"net_total\":7500,\"paid_amount\":0,\"payment_account_id\":null,\"narration\":\"e\",\"created_by\":1},\"details\":[{\"product_id\":1,\"warehouse_id\":1,\"supplier_id\":22,\"unit_id\":1,\"bags\":15,\"price_per_bag\":500,\"line_total\":7500}]}', 'Purchase updated: 2612004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 00:22:15'),
(69, 1, 1, 'staff', 1, 'purchase', 'purchases', '5', 'DELETE', '{\"master\":{\"id\":\"5\",\"purchase_date\":\"2026-12-26\",\"invoice_no\":\"2612004\",\"warehouse_id\":\"1\",\"supplier_id\":\"22\",\"transport_mode\":\"By Truck\",\"vehicle_no\":\"444\",\"gate_pass_no\":\"444\",\"total_bags\":\"15.00\",\"items_subtotal\":\"7500.00\",\"transport_charge\":\"56.00\",\"labor_charge\":\"555.00\",\"adjustment_amount\":\"0.00\",\"net_total\":\"7500.00\",\"paid_amount\":\"0.00\",\"payment_account_id\":null,\"narration\":\"e\",\"created_by\":\"1\",\"created_at\":\"2026-12-26 00:16:34\",\"updated_at\":\"2026-12-26 00:22:15\",\"supplier_name\":\"M\\/S Rice mIll\",\"supplier_phone\":\"4444\",\"supplier_address\":\"\",\"warehouse_name\":\"Inventory\"},\"details\":[{\"id\":\"6\",\"purchase_id\":\"5\",\"warehouse_id\":\"1\",\"supplier_id\":\"22\",\"product_id\":\"1\",\"unit_id\":\"1\",\"bags\":\"15.00\",\"price_per_bag\":\"500.00\",\"line_total\":\"7500.00\",\"created_at\":\"2026-12-26 00:22:15\",\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_name\":\"২৫ কেজি বস্তা\"}]}', NULL, 'Purchase deleted: 2612004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 00:26:56'),
(70, 1, 1, 'staff', 1, 'purchase', 'purchases', '4', 'DELETE', '{\"master\":{\"id\":\"4\",\"purchase_date\":\"2026-12-26\",\"invoice_no\":\"2612003\",\"warehouse_id\":\"1\",\"supplier_id\":\"22\",\"transport_mode\":\"Self\",\"vehicle_no\":null,\"gate_pass_no\":\"5\",\"total_bags\":\"4.00\",\"items_subtotal\":\"2000.00\",\"transport_charge\":\"4.00\",\"labor_charge\":\"5.00\",\"adjustment_amount\":\"0.00\",\"net_total\":\"2000.00\",\"paid_amount\":\"5.00\",\"payment_account_id\":\"46\",\"narration\":\"555\",\"created_by\":\"1\",\"created_at\":\"2026-12-26 00:09:35\",\"updated_at\":null,\"supplier_name\":\"M\\/S Rice mIll\",\"supplier_phone\":\"4444\",\"supplier_address\":\"\",\"warehouse_name\":\"Inventory\"},\"details\":[{\"id\":\"4\",\"purchase_id\":\"4\",\"warehouse_id\":\"1\",\"supplier_id\":\"22\",\"product_id\":\"1\",\"unit_id\":\"1\",\"bags\":\"4.00\",\"price_per_bag\":\"500.00\",\"line_total\":\"2000.00\",\"created_at\":\"2026-12-26 00:09:35\",\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_name\":\"২৫ কেজি বস্তা\"}]}', NULL, 'Purchase deleted: 2612003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 00:27:06'),
(71, 1, 1, 'staff', 1, 'purchase', 'purchases', '3', 'DELETE', '{\"master\":{\"id\":\"3\",\"purchase_date\":\"2026-12-25\",\"invoice_no\":\"2612002\",\"warehouse_id\":\"1\",\"supplier_id\":\"22\",\"transport_mode\":\"By Truck\",\"vehicle_no\":\"ee\",\"gate_pass_no\":\"4rrr\",\"total_bags\":\"4.00\",\"items_subtotal\":\"2000.00\",\"transport_charge\":\"4.00\",\"labor_charge\":\"44.00\",\"adjustment_amount\":\"-4.00\",\"net_total\":\"1996.00\",\"paid_amount\":\"5.00\",\"payment_account_id\":\"46\",\"narration\":\"555\",\"created_by\":\"1\",\"created_at\":\"2026-12-26 00:00:02\",\"updated_at\":null,\"supplier_name\":\"M\\/S Rice mIll\",\"supplier_phone\":\"4444\",\"supplier_address\":\"\",\"warehouse_name\":\"Inventory\"},\"details\":[{\"id\":\"3\",\"purchase_id\":\"3\",\"warehouse_id\":\"1\",\"supplier_id\":\"22\",\"product_id\":\"1\",\"unit_id\":\"1\",\"bags\":\"4.00\",\"price_per_bag\":\"500.00\",\"line_total\":\"2000.00\",\"created_at\":\"2026-12-26 00:00:02\",\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_name\":\"২৫ কেজি বস্তা\"}]}', NULL, 'Purchase deleted: 2612002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 00:27:08'),
(72, 1, 1, 'staff', 1, 'purchase', 'purchases', '2', 'DELETE', '{\"master\":{\"id\":\"2\",\"purchase_date\":\"2026-12-25\",\"invoice_no\":\"2612001\",\"warehouse_id\":\"1\",\"supplier_id\":\"24\",\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"total_bags\":\"4.00\",\"items_subtotal\":\"2000.00\",\"transport_charge\":\"0.00\",\"labor_charge\":\"44.00\",\"adjustment_amount\":\"4.00\",\"net_total\":\"2004.00\",\"paid_amount\":\"4.00\",\"payment_account_id\":\"44\",\"narration\":null,\"created_by\":\"1\",\"created_at\":\"2026-12-25 23:58:33\",\"updated_at\":null,\"supplier_name\":\"44\",\"supplier_phone\":\"4\",\"supplier_address\":\"4\",\"warehouse_name\":\"Inventory\"},\"details\":[{\"id\":\"2\",\"purchase_id\":\"2\",\"warehouse_id\":\"1\",\"supplier_id\":\"24\",\"product_id\":\"1\",\"unit_id\":\"1\",\"bags\":\"4.00\",\"price_per_bag\":\"500.00\",\"line_total\":\"2000.00\",\"created_at\":\"2026-12-25 23:58:33\",\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_name\":\"২৫ কেজি বস্তা\"}]}', NULL, 'Purchase deleted: 2612001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 00:27:10'),
(73, 1, 1, 'staff', 1, 'purchase', 'purchases', '6', 'INSERT', NULL, '{\"master\":{\"purchase_date\":\"2026-12-26\",\"invoice_no\":\"2612001\",\"warehouse_id\":1,\"supplier_id\":22,\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"total_bags\":1,\"items_subtotal\":500,\"transport_charge\":0,\"labor_charge\":0,\"adjustment_amount\":0,\"net_total\":500,\"paid_amount\":0,\"payment_account_id\":null,\"narration\":null,\"created_by\":1},\"details\":[{\"product_id\":1,\"warehouse_id\":1,\"supplier_id\":22,\"unit_id\":1,\"bags\":1,\"price_per_bag\":500,\"line_total\":500}]}', 'Purchase created: 2612001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 00:28:03'),
(74, 1, 1, 'staff', 1, 'purchase', 'purchases', '7', 'INSERT', NULL, '{\"master\":{\"purchase_date\":\"2026-12-26\",\"invoice_no\":\"2612002\",\"warehouse_id\":1,\"supplier_id\":22,\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"total_bags\":2,\"items_subtotal\":2600,\"transport_charge\":0,\"labor_charge\":0,\"adjustment_amount\":0,\"net_total\":2600,\"paid_amount\":0,\"payment_account_id\":null,\"narration\":null,\"created_by\":1},\"details\":[{\"product_id\":1,\"warehouse_id\":1,\"supplier_id\":22,\"unit_id\":1,\"bags\":2,\"price_per_bag\":1300,\"line_total\":2600}]}', 'Purchase created: 2612002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 00:28:24'),
(75, 1, 1, 'staff', 1, 'purchase', 'purchases', '7', 'UPDATE', '{\"master\":{\"id\":\"7\",\"purchase_date\":\"2026-12-26\",\"invoice_no\":\"2612002\",\"warehouse_id\":\"1\",\"supplier_id\":\"22\",\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"total_bags\":\"2.00\",\"items_subtotal\":\"2600.00\",\"transport_charge\":\"0.00\",\"labor_charge\":\"0.00\",\"adjustment_amount\":\"0.00\",\"net_total\":\"2600.00\",\"paid_amount\":\"0.00\",\"payment_account_id\":null,\"narration\":null,\"created_by\":\"1\",\"created_at\":\"2026-12-26 00:28:24\",\"updated_at\":null,\"supplier_name\":\"M\\/S Rice mIll\",\"supplier_phone\":\"4444\",\"supplier_address\":\"\",\"warehouse_name\":\"Inventory\"},\"details\":[{\"id\":\"8\",\"purchase_id\":\"7\",\"warehouse_id\":\"1\",\"supplier_id\":\"22\",\"product_id\":\"1\",\"unit_id\":\"1\",\"bags\":\"2.00\",\"price_per_bag\":\"1300.00\",\"line_total\":\"2600.00\",\"created_at\":\"2026-12-26 00:28:24\",\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_name\":\"২৫ কেজি বস্তা\"}]}', '{\"master\":{\"purchase_date\":\"2026-12-26\",\"invoice_no\":\"2612002\",\"warehouse_id\":1,\"supplier_id\":22,\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"total_bags\":2,\"items_subtotal\":1300,\"transport_charge\":0,\"labor_charge\":0,\"adjustment_amount\":0,\"net_total\":1300,\"paid_amount\":0,\"payment_account_id\":null,\"narration\":null,\"created_by\":1},\"details\":[{\"product_id\":1,\"warehouse_id\":1,\"supplier_id\":22,\"unit_id\":1,\"bags\":2,\"price_per_bag\":650,\"line_total\":1300}]}', 'Purchase updated: 2612002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 00:28:55'),
(76, 1, 1, 'staff', 1, 'purchase', 'purchases', '8', 'INSERT', NULL, '{\"master\":{\"purchase_date\":\"2026-12-26\",\"invoice_no\":\"2612003\",\"warehouse_id\":1,\"supplier_id\":22,\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"total_bags\":1,\"items_subtotal\":500,\"transport_charge\":0,\"labor_charge\":0,\"adjustment_amount\":0,\"net_total\":500,\"paid_amount\":0,\"payment_account_id\":null,\"narration\":null,\"created_by\":1},\"details\":[{\"product_id\":1,\"warehouse_id\":1,\"supplier_id\":22,\"unit_id\":2,\"bags\":1,\"price_per_bag\":500,\"line_total\":500}]}', 'Purchase created: 2612003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 00:31:05'),
(77, 1, 1, 'staff', 1, 'purchase', 'purchases', '8', 'DELETE', '{\"master\":{\"id\":\"8\",\"purchase_date\":\"2026-12-26\",\"invoice_no\":\"2612003\",\"warehouse_id\":\"1\",\"supplier_id\":\"22\",\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"total_bags\":\"1.00\",\"items_subtotal\":\"500.00\",\"transport_charge\":\"0.00\",\"labor_charge\":\"0.00\",\"adjustment_amount\":\"0.00\",\"net_total\":\"500.00\",\"paid_amount\":\"0.00\",\"payment_account_id\":null,\"narration\":null,\"created_by\":\"1\",\"created_at\":\"2026-12-26 00:31:05\",\"updated_at\":null,\"supplier_name\":\"M\\/S Rice mIll\",\"supplier_phone\":\"4444\",\"supplier_address\":\"\",\"warehouse_name\":\"Inventory\"},\"details\":[{\"id\":\"10\",\"purchase_id\":\"8\",\"warehouse_id\":\"1\",\"supplier_id\":\"22\",\"product_id\":\"1\",\"unit_id\":\"2\",\"bags\":\"1.00\",\"price_per_bag\":\"500.00\",\"line_total\":\"500.00\",\"created_at\":\"2026-12-26 00:31:05\",\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_name\":\"৫০ কেজি বস্তা\"}]}', NULL, 'Purchase deleted: 2612003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 00:32:31'),
(78, 1, 1, 'staff', 1, 'purchase', 'purchases', '7', 'DELETE', '{\"master\":{\"id\":\"7\",\"purchase_date\":\"2026-12-26\",\"invoice_no\":\"2612002\",\"warehouse_id\":\"1\",\"supplier_id\":\"22\",\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"total_bags\":\"2.00\",\"items_subtotal\":\"1300.00\",\"transport_charge\":\"0.00\",\"labor_charge\":\"0.00\",\"adjustment_amount\":\"0.00\",\"net_total\":\"1300.00\",\"paid_amount\":\"0.00\",\"payment_account_id\":null,\"narration\":null,\"created_by\":\"1\",\"created_at\":\"2026-12-26 00:28:24\",\"updated_at\":\"2026-12-26 00:28:55\",\"supplier_name\":\"M\\/S Rice mIll\",\"supplier_phone\":\"4444\",\"supplier_address\":\"\",\"warehouse_name\":\"Inventory\"},\"details\":[{\"id\":\"9\",\"purchase_id\":\"7\",\"warehouse_id\":\"1\",\"supplier_id\":\"22\",\"product_id\":\"1\",\"unit_id\":\"1\",\"bags\":\"2.00\",\"price_per_bag\":\"650.00\",\"line_total\":\"1300.00\",\"created_at\":\"2026-12-26 00:28:55\",\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_name\":\"২৫ কেজি বস্তা\"}]}', NULL, 'Purchase deleted: 2612002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 00:33:34'),
(79, 1, 1, 'staff', 1, 'purchase', 'purchases', '6', 'DELETE', '{\"master\":{\"id\":\"6\",\"purchase_date\":\"2026-12-26\",\"invoice_no\":\"2612001\",\"warehouse_id\":\"1\",\"supplier_id\":\"22\",\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"total_bags\":\"1.00\",\"items_subtotal\":\"500.00\",\"transport_charge\":\"0.00\",\"labor_charge\":\"0.00\",\"adjustment_amount\":\"0.00\",\"net_total\":\"500.00\",\"paid_amount\":\"0.00\",\"payment_account_id\":null,\"narration\":null,\"created_by\":\"1\",\"created_at\":\"2026-12-26 00:28:03\",\"updated_at\":null,\"supplier_name\":\"M\\/S Rice mIll\",\"supplier_phone\":\"4444\",\"supplier_address\":\"\",\"warehouse_name\":\"Inventory\"},\"details\":[{\"id\":\"7\",\"purchase_id\":\"6\",\"warehouse_id\":\"1\",\"supplier_id\":\"22\",\"product_id\":\"1\",\"unit_id\":\"1\",\"bags\":\"1.00\",\"price_per_bag\":\"500.00\",\"line_total\":\"500.00\",\"created_at\":\"2026-12-26 00:28:03\",\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_name\":\"২৫ কেজি বস্তা\"}]}', NULL, 'Purchase deleted: 2612001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 00:33:36'),
(80, 1, 1, 'staff', 1, 'purchase', 'purchases', '9', 'INSERT', NULL, '{\"master\":{\"purchase_date\":\"2026-12-26\",\"invoice_no\":\"2612001\",\"warehouse_id\":1,\"supplier_id\":22,\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"total_bags\":1,\"items_subtotal\":500,\"transport_charge\":0,\"labor_charge\":0,\"adjustment_amount\":0,\"net_total\":500,\"paid_amount\":0,\"payment_account_id\":null,\"narration\":null,\"created_by\":1},\"details\":[{\"product_id\":1,\"warehouse_id\":1,\"supplier_id\":22,\"unit_id\":1,\"bags\":1,\"price_per_bag\":500,\"line_total\":500}]}', 'Purchase created: 2612001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 00:33:55'),
(81, 1, 1, 'staff', 1, 'purchase', 'purchases', '10', 'INSERT', NULL, '{\"master\":{\"purchase_date\":\"2026-12-26\",\"invoice_no\":\"2612002\",\"warehouse_id\":1,\"supplier_id\":22,\"transport_mode\":\"By Truck\",\"vehicle_no\":\"22\",\"gate_pass_no\":\"2\",\"total_bags\":2,\"items_subtotal\":1300,\"transport_charge\":0,\"labor_charge\":0,\"adjustment_amount\":0,\"net_total\":1300,\"paid_amount\":0,\"payment_account_id\":null,\"narration\":null,\"created_by\":1},\"details\":[{\"product_id\":1,\"warehouse_id\":1,\"supplier_id\":22,\"unit_id\":1,\"bags\":2,\"price_per_bag\":650,\"line_total\":1300}]}', 'Purchase created: 2612002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 00:34:13'),
(82, 1, 1, 'staff', 1, 'sales', 'sales', '1', 'INSERT', NULL, '{\"master\":{\"invoice_no\":\"SAL-0001\",\"sale_date\":\"2026-12-26\",\"customer_id\":23,\"broker_id\":null,\"warehouse_id\":1,\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"items_subtotal\":20,\"transport_charge\":4,\"labor_charge\":8,\"adjustment_amount\":0,\"broker_rate\":0,\"broker_commission\":0,\"net_total\":32,\"received_amount\":0,\"due_before_sale\":0,\"payment_account_id\":null,\"show_balance_on_print\":0,\"show_due_on_print\":1,\"narration\":null,\"created_by\":1},\"details\":[{\"product_id\":1,\"unit_id\":1,\"bags\":2,\"price_per_bag\":10,\"cost_per_bag\":0,\"labor_per_bag\":4,\"total_labor\":8,\"line_total\":20,\"profit_loss\":0}]}', 'Sale created: SAL-0001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 00:54:22'),
(83, 1, 1, 'staff', 1, 'sales', 'sales', '2', 'INSERT', NULL, '{\"master\":{\"invoice_no\":\"SAL-0002\",\"sale_date\":\"2026-12-26\",\"customer_id\":20,\"broker_id\":null,\"warehouse_id\":1,\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"items_subtotal\":2,\"transport_charge\":34,\"labor_charge\":3,\"adjustment_amount\":-4,\"broker_rate\":0,\"broker_commission\":0,\"net_total\":35,\"received_amount\":4,\"due_before_sale\":0,\"payment_account_id\":46,\"show_balance_on_print\":0,\"show_due_on_print\":1,\"narration\":null,\"created_by\":1},\"details\":[{\"product_id\":1,\"unit_id\":1,\"bags\":1,\"price_per_bag\":2,\"cost_per_bag\":0,\"labor_per_bag\":3,\"total_labor\":3,\"line_total\":2,\"profit_loss\":0}]}', 'Sale created: SAL-0002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 00:59:16'),
(84, 1, 1, 'staff', 1, 'sales', 'sales', '2', 'DELETE', '{\"master\":{\"id\":\"2\",\"invoice_no\":\"SAL-0002\",\"sale_date\":\"2026-12-26\",\"customer_id\":\"20\",\"broker_id\":null,\"warehouse_id\":\"1\",\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"items_subtotal\":\"2.00\",\"transport_charge\":\"34.00\",\"labor_charge\":\"3.00\",\"adjustment_amount\":\"-4.00\",\"broker_rate\":\"0.00\",\"broker_commission\":\"0.00\",\"net_total\":\"35.00\",\"received_amount\":\"4.00\",\"due_before_sale\":\"0.00\",\"payment_account_id\":\"46\",\"show_balance_on_print\":\"0\",\"show_due_on_print\":\"1\",\"narration\":null,\"created_by\":\"1\",\"created_at\":\"2026-12-26 00:59:16\",\"updated_at\":null,\"customer_name\":\"Md lItan\",\"customer_phone\":\"3333\",\"customer_address\":\"\",\"broker_name\":null,\"warehouse_name\":\"Inventory\",\"total_bags\":\"1.00\",\"item_count\":\"1\"},\"details\":[{\"id\":\"2\",\"sale_id\":\"2\",\"product_id\":\"1\",\"unit_id\":\"1\",\"bags\":\"1.00\",\"price_per_bag\":\"2.00\",\"cost_per_bag\":\"600.00\",\"labor_per_bag\":\"3.00\",\"total_labor\":\"3.00\",\"line_total\":\"2.00\",\"profit_loss\":\"-598.00\",\"created_at\":\"2026-12-26 00:59:16\",\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_name\":\"২৫ কেজি বস্তা\"}]}', NULL, 'Sale deleted: SAL-0002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 01:01:27'),
(85, 1, 1, 'staff', 1, 'sales', 'sales', '1', 'DELETE', '{\"master\":{\"id\":\"1\",\"invoice_no\":\"SAL-0001\",\"sale_date\":\"2026-12-26\",\"customer_id\":\"23\",\"broker_id\":null,\"warehouse_id\":\"1\",\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"items_subtotal\":\"20.00\",\"transport_charge\":\"4.00\",\"labor_charge\":\"8.00\",\"adjustment_amount\":\"0.00\",\"broker_rate\":\"0.00\",\"broker_commission\":\"0.00\",\"net_total\":\"32.00\",\"received_amount\":\"0.00\",\"due_before_sale\":\"0.00\",\"payment_account_id\":null,\"show_balance_on_print\":\"0\",\"show_due_on_print\":\"1\",\"narration\":null,\"created_by\":\"1\",\"created_at\":\"2026-12-26 00:54:22\",\"updated_at\":null,\"customer_name\":\"Test Customr\",\"customer_phone\":\"0181444\",\"customer_address\":\"test\",\"broker_name\":null,\"warehouse_name\":\"Inventory\",\"total_bags\":\"2.00\",\"item_count\":\"1\"},\"details\":[{\"id\":\"1\",\"sale_id\":\"1\",\"product_id\":\"1\",\"unit_id\":\"1\",\"bags\":\"2.00\",\"price_per_bag\":\"10.00\",\"cost_per_bag\":\"600.00\",\"labor_per_bag\":\"4.00\",\"total_labor\":\"8.00\",\"line_total\":\"20.00\",\"profit_loss\":\"-1180.00\",\"created_at\":\"2026-12-26 00:54:22\",\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_name\":\"২৫ কেজি বস্তা\"}]}', NULL, 'Sale deleted: SAL-0001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 01:01:33'),
(86, 1, 1, 'staff', 1, 'sales', 'sales', '3', 'INSERT', NULL, '{\"master\":{\"invoice_no\":\"SAL-0001\",\"sale_date\":\"2026-12-26\",\"customer_id\":20,\"broker_id\":null,\"warehouse_id\":1,\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"items_subtotal\":56,\"transport_charge\":67,\"labor_charge\":6,\"adjustment_amount\":0,\"broker_rate\":0,\"broker_commission\":0,\"net_total\":129,\"received_amount\":0,\"due_before_sale\":0,\"payment_account_id\":null,\"show_balance_on_print\":0,\"show_due_on_print\":1,\"narration\":null,\"created_by\":1},\"details\":[{\"product_id\":1,\"unit_id\":1,\"bags\":1,\"price_per_bag\":56,\"cost_per_bag\":0,\"labor_per_bag\":6,\"total_labor\":6,\"line_total\":56,\"profit_loss\":0}]}', 'Sale created: SAL-0001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 01:03:09'),
(87, 1, 1, 'staff', 1, 'sales', 'sales', '3', 'DELETE', '{\"master\":{\"id\":\"3\",\"invoice_no\":\"SAL-0001\",\"sale_date\":\"2026-12-26\",\"customer_id\":\"20\",\"broker_id\":null,\"warehouse_id\":\"1\",\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"items_subtotal\":\"56.00\",\"transport_charge\":\"67.00\",\"labor_charge\":\"6.00\",\"adjustment_amount\":\"0.00\",\"broker_rate\":\"0.00\",\"broker_commission\":\"0.00\",\"net_total\":\"129.00\",\"received_amount\":\"0.00\",\"due_before_sale\":\"0.00\",\"payment_account_id\":null,\"show_balance_on_print\":\"0\",\"show_due_on_print\":\"1\",\"narration\":null,\"created_by\":\"1\",\"created_at\":\"2026-12-26 01:03:09\",\"updated_at\":null,\"customer_name\":\"Md lItan\",\"customer_phone\":\"3333\",\"customer_address\":\"\",\"broker_name\":null,\"warehouse_name\":\"Inventory\",\"total_bags\":\"1.00\",\"item_count\":\"1\"},\"details\":[{\"id\":\"3\",\"sale_id\":\"3\",\"product_id\":\"1\",\"unit_id\":\"1\",\"bags\":\"1.00\",\"price_per_bag\":\"56.00\",\"cost_per_bag\":\"600.00\",\"labor_per_bag\":\"6.00\",\"total_labor\":\"6.00\",\"line_total\":\"56.00\",\"profit_loss\":\"-544.00\",\"created_at\":\"2026-12-26 01:03:09\",\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_name\":\"২৫ কেজি বস্তা\"}]}', NULL, 'Sale deleted: SAL-0001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 01:05:20'),
(88, 1, 1, 'staff', 1, 'sales', 'sales', '4', 'INSERT', NULL, '{\"master\":{\"invoice_no\":\"SAL-0001\",\"sale_date\":\"2026-12-26\",\"customer_id\":20,\"broker_id\":null,\"warehouse_id\":1,\"transport_mode\":\"By Truck\",\"vehicle_no\":\"44\",\"gate_pass_no\":null,\"items_subtotal\":8,\"transport_charge\":45,\"labor_charge\":8,\"adjustment_amount\":0,\"broker_rate\":0,\"broker_commission\":0,\"net_total\":61,\"received_amount\":0,\"due_before_sale\":0,\"payment_account_id\":null,\"show_balance_on_print\":0,\"show_due_on_print\":1,\"narration\":null,\"created_by\":1},\"details\":[{\"product_id\":1,\"unit_id\":1,\"bags\":2,\"price_per_bag\":4,\"cost_per_bag\":0,\"labor_per_bag\":4,\"total_labor\":8,\"line_total\":8,\"profit_loss\":0}]}', 'Sale created: SAL-0001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 01:05:38'),
(89, 1, 1, 'staff', 1, 'sales', 'sales', '4', 'DELETE', '{\"master\":{\"id\":\"4\",\"invoice_no\":\"SAL-0001\",\"sale_date\":\"2026-12-26\",\"customer_id\":\"20\",\"broker_id\":null,\"warehouse_id\":\"1\",\"transport_mode\":\"By Truck\",\"vehicle_no\":\"44\",\"gate_pass_no\":null,\"items_subtotal\":\"8.00\",\"transport_charge\":\"45.00\",\"labor_charge\":\"8.00\",\"adjustment_amount\":\"0.00\",\"broker_rate\":\"0.00\",\"broker_commission\":\"0.00\",\"net_total\":\"61.00\",\"received_amount\":\"0.00\",\"due_before_sale\":\"0.00\",\"payment_account_id\":null,\"show_balance_on_print\":\"0\",\"show_due_on_print\":\"1\",\"narration\":null,\"created_by\":\"1\",\"created_at\":\"2026-12-26 01:05:38\",\"updated_at\":null,\"customer_name\":\"Md lItan\",\"customer_phone\":\"3333\",\"customer_address\":\"\",\"broker_name\":null,\"warehouse_name\":\"Inventory\",\"total_bags\":\"2.00\",\"item_count\":\"1\"},\"details\":[{\"id\":\"4\",\"sale_id\":\"4\",\"product_id\":\"1\",\"unit_id\":\"1\",\"bags\":\"2.00\",\"price_per_bag\":\"4.00\",\"cost_per_bag\":\"600.00\",\"labor_per_bag\":\"4.00\",\"total_labor\":\"8.00\",\"line_total\":\"8.00\",\"profit_loss\":\"-1192.00\",\"created_at\":\"2026-12-26 01:05:38\",\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_name\":\"২৫ কেজি বস্তা\"}]}', NULL, 'Sale deleted: SAL-0001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 01:07:06'),
(90, 1, 1, 'staff', 1, 'sales', 'sales', '5', 'INSERT', NULL, '{\"master\":{\"invoice_no\":\"SAL-0001\",\"sale_date\":\"2026-12-26\",\"customer_id\":20,\"broker_id\":null,\"warehouse_id\":1,\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"items_subtotal\":45,\"transport_charge\":56,\"labor_charge\":5,\"adjustment_amount\":0,\"broker_rate\":0,\"broker_commission\":0,\"net_total\":106,\"received_amount\":0,\"due_before_sale\":0,\"payment_account_id\":null,\"show_balance_on_print\":0,\"show_due_on_print\":1,\"narration\":null,\"created_by\":1},\"details\":[{\"product_id\":1,\"unit_id\":1,\"bags\":1,\"price_per_bag\":45,\"cost_per_bag\":0,\"labor_per_bag\":5,\"total_labor\":5,\"line_total\":45,\"profit_loss\":0}]}', 'Sale created: SAL-0001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 01:07:25'),
(91, 1, 1, 'staff', 1, 'party', 'parties', '25', 'INSERT', NULL, '{\"party_code\":null,\"party_name\":\"mim\",\"phone\":\"55\",\"email\":null,\"party_type\":\"Broker\",\"commission_type\":\"Per_Bag\",\"commission_rate\":0,\"business_name\":null,\"address\":null,\"opening_balance\":0,\"opening_balance_side\":\"Payable\",\"current_balance\":0,\"current_balance_side\":\"Payable\",\"is_active\":1,\"created_by\":1}', 'New party created: mim', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 01:07:38'),
(92, 1, 1, 'staff', 1, 'sales', 'sales', '6', 'INSERT', NULL, '{\"master\":{\"invoice_no\":\"SAL-0002\",\"sale_date\":\"2026-12-26\",\"customer_id\":23,\"broker_id\":25,\"warehouse_id\":1,\"transport_mode\":\"By Truck\",\"vehicle_no\":\"r\",\"gate_pass_no\":\"r\",\"items_subtotal\":56,\"transport_charge\":60,\"labor_charge\":67,\"adjustment_amount\":0,\"broker_rate\":2,\"broker_commission\":2,\"net_total\":183,\"received_amount\":78,\"due_before_sale\":0,\"payment_account_id\":47,\"show_balance_on_print\":0,\"show_due_on_print\":1,\"narration\":null,\"created_by\":1},\"details\":[{\"product_id\":1,\"unit_id\":1,\"bags\":1,\"price_per_bag\":56,\"cost_per_bag\":0,\"labor_per_bag\":67,\"total_labor\":67,\"line_total\":56,\"profit_loss\":0}]}', 'Sale created: SAL-0002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 01:08:08'),
(93, 1, 1, 'staff', 1, 'sales', 'sales', '6', 'UPDATE', '{\"master\":{\"id\":\"6\",\"invoice_no\":\"SAL-0002\",\"sale_date\":\"2026-12-26\",\"customer_id\":\"23\",\"broker_id\":\"25\",\"warehouse_id\":\"1\",\"transport_mode\":\"By Truck\",\"vehicle_no\":\"r\",\"gate_pass_no\":\"r\",\"items_subtotal\":\"56.00\",\"transport_charge\":\"60.00\",\"labor_charge\":\"67.00\",\"adjustment_amount\":\"0.00\",\"broker_rate\":\"2.00\",\"broker_commission\":\"2.00\",\"net_total\":\"183.00\",\"received_amount\":\"78.00\",\"due_before_sale\":\"0.00\",\"payment_account_id\":\"47\",\"show_balance_on_print\":\"0\",\"show_due_on_print\":\"1\",\"narration\":null,\"created_by\":\"1\",\"created_at\":\"2026-12-26 01:08:08\",\"updated_at\":null,\"customer_name\":\"Test Customr\",\"customer_phone\":\"0181444\",\"customer_address\":\"test\",\"broker_name\":\"mim\",\"warehouse_name\":\"Inventory\",\"total_bags\":\"1.00\",\"item_count\":\"1\"},\"details\":[{\"id\":\"6\",\"sale_id\":\"6\",\"product_id\":\"1\",\"unit_id\":\"1\",\"bags\":\"1.00\",\"price_per_bag\":\"56.00\",\"cost_per_bag\":\"600.00\",\"labor_per_bag\":\"67.00\",\"total_labor\":\"67.00\",\"line_total\":\"56.00\",\"profit_loss\":\"-544.00\",\"created_at\":\"2026-12-26 01:08:08\",\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_name\":\"২৫ কেজি বস্তা\"}]}', '{\"master\":{\"invoice_no\":\"SAL-0002\",\"sale_date\":\"2026-12-26\",\"customer_id\":23,\"broker_id\":25,\"warehouse_id\":1,\"transport_mode\":\"By Truck\",\"vehicle_no\":\"r5\",\"gate_pass_no\":\"r55\",\"items_subtotal\":56,\"transport_charge\":60,\"labor_charge\":67,\"adjustment_amount\":0,\"broker_rate\":2,\"broker_commission\":2,\"net_total\":183,\"received_amount\":78,\"due_before_sale\":0,\"payment_account_id\":47,\"show_balance_on_print\":0,\"show_due_on_print\":1,\"narration\":null,\"created_by\":1},\"details\":[{\"product_id\":1,\"unit_id\":1,\"bags\":1,\"price_per_bag\":56,\"cost_per_bag\":0,\"labor_per_bag\":67,\"total_labor\":67,\"line_total\":56,\"profit_loss\":0}]}', 'Sale updated: SAL-0002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 01:15:10'),
(94, 1, 1, 'staff', 1, 'sales', 'sales', '6', 'UPDATE', '{\"master\":{\"id\":\"6\",\"invoice_no\":\"SAL-0002\",\"sale_date\":\"2026-12-26\",\"customer_id\":\"23\",\"broker_id\":\"25\",\"warehouse_id\":\"1\",\"transport_mode\":\"By Truck\",\"vehicle_no\":\"r5\",\"gate_pass_no\":\"r55\",\"items_subtotal\":\"56.00\",\"transport_charge\":\"60.00\",\"labor_charge\":\"67.00\",\"adjustment_amount\":\"0.00\",\"broker_rate\":\"2.00\",\"broker_commission\":\"2.00\",\"net_total\":\"183.00\",\"received_amount\":\"78.00\",\"due_before_sale\":\"0.00\",\"payment_account_id\":\"47\",\"show_balance_on_print\":\"0\",\"show_due_on_print\":\"1\",\"narration\":null,\"created_by\":\"1\",\"created_at\":\"2026-12-26 01:08:08\",\"updated_at\":\"2026-12-26 01:15:10\",\"customer_name\":\"Test Customr\",\"customer_phone\":\"0181444\",\"customer_address\":\"test\",\"broker_name\":\"mim\",\"warehouse_name\":\"Inventory\",\"total_bags\":\"1.00\",\"item_count\":\"1\"},\"details\":[{\"id\":\"7\",\"sale_id\":\"6\",\"product_id\":\"1\",\"unit_id\":\"1\",\"bags\":\"1.00\",\"price_per_bag\":\"56.00\",\"cost_per_bag\":\"600.00\",\"labor_per_bag\":\"67.00\",\"total_labor\":\"67.00\",\"line_total\":\"56.00\",\"profit_loss\":\"-544.00\",\"created_at\":\"2026-12-26 01:15:10\",\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_name\":\"২৫ কেজি বস্তা\"}]}', '{\"master\":{\"invoice_no\":\"SAL-0002\",\"sale_date\":\"2026-12-26\",\"customer_id\":23,\"broker_id\":25,\"warehouse_id\":1,\"transport_mode\":\"By Truck\",\"vehicle_no\":\"r5\",\"gate_pass_no\":\"r55\",\"items_subtotal\":500,\"transport_charge\":60,\"labor_charge\":67,\"adjustment_amount\":0,\"broker_rate\":2,\"broker_commission\":2,\"net_total\":627,\"received_amount\":78,\"due_before_sale\":0,\"payment_account_id\":47,\"show_balance_on_print\":0,\"show_due_on_print\":1,\"narration\":null,\"created_by\":1},\"details\":[{\"product_id\":1,\"unit_id\":1,\"bags\":1,\"price_per_bag\":500,\"cost_per_bag\":0,\"labor_per_bag\":67,\"total_labor\":67,\"line_total\":500,\"profit_loss\":0}]}', 'Sale updated: SAL-0002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 01:15:23'),
(95, 1, 1, 'staff', 1, 'sales', 'sales', '6', 'DELETE', '{\"master\":{\"id\":\"6\",\"invoice_no\":\"SAL-0002\",\"sale_date\":\"2026-12-26\",\"customer_id\":\"23\",\"broker_id\":\"25\",\"warehouse_id\":\"1\",\"transport_mode\":\"By Truck\",\"vehicle_no\":\"r5\",\"gate_pass_no\":\"r55\",\"items_subtotal\":\"500.00\",\"transport_charge\":\"60.00\",\"labor_charge\":\"67.00\",\"adjustment_amount\":\"0.00\",\"broker_rate\":\"2.00\",\"broker_commission\":\"2.00\",\"net_total\":\"627.00\",\"received_amount\":\"78.00\",\"due_before_sale\":\"0.00\",\"payment_account_id\":\"47\",\"show_balance_on_print\":\"0\",\"show_due_on_print\":\"1\",\"narration\":null,\"created_by\":\"1\",\"created_at\":\"2026-12-26 01:08:08\",\"updated_at\":\"2026-12-26 01:15:23\",\"customer_name\":\"Test Customr\",\"customer_phone\":\"0181444\",\"customer_address\":\"test\",\"broker_name\":\"mim\",\"warehouse_name\":\"Inventory\",\"total_bags\":\"1.00\",\"item_count\":\"1\"},\"details\":[{\"id\":\"8\",\"sale_id\":\"6\",\"product_id\":\"1\",\"unit_id\":\"1\",\"bags\":\"1.00\",\"price_per_bag\":\"500.00\",\"cost_per_bag\":\"600.00\",\"labor_per_bag\":\"67.00\",\"total_labor\":\"67.00\",\"line_total\":\"500.00\",\"profit_loss\":\"-100.00\",\"created_at\":\"2026-12-26 01:15:23\",\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_name\":\"২৫ কেজি বস্তা\"}]}', NULL, 'Sale deleted: SAL-0002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 01:15:41'),
(96, 1, 1, 'staff', 1, 'sales', 'sales', '7', 'INSERT', NULL, '{\"master\":{\"invoice_no\":\"SAL-0002\",\"sale_date\":\"2026-12-26\",\"customer_id\":23,\"broker_id\":null,\"warehouse_id\":1,\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"items_subtotal\":2,\"transport_charge\":0,\"labor_charge\":3,\"adjustment_amount\":0,\"broker_rate\":0,\"broker_commission\":0,\"net_total\":5,\"received_amount\":0,\"due_before_sale\":0,\"payment_account_id\":null,\"show_balance_on_print\":0,\"show_due_on_print\":1,\"narration\":null,\"created_by\":1},\"details\":[{\"product_id\":1,\"unit_id\":1,\"bags\":1,\"price_per_bag\":2,\"cost_per_bag\":0,\"labor_per_bag\":3,\"total_labor\":3,\"line_total\":2,\"profit_loss\":0}]}', 'Sale created: SAL-0002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 01:18:27');
INSERT INTO `audit_logs` (`id`, `user_id`, `credential_id`, `user_type`, `role_id`, `module_name`, `table_name`, `record_id`, `action_type`, `old_values`, `new_values`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(97, 1, 1, 'staff', 1, 'sales', 'sales', '7', 'UPDATE', '{\"master\":{\"id\":\"7\",\"invoice_no\":\"SAL-0002\",\"sale_date\":\"2026-12-26\",\"customer_id\":\"23\",\"broker_id\":null,\"warehouse_id\":\"1\",\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"items_subtotal\":\"2.00\",\"transport_charge\":\"0.00\",\"labor_charge\":\"3.00\",\"adjustment_amount\":\"0.00\",\"broker_rate\":\"0.00\",\"broker_commission\":\"0.00\",\"net_total\":\"5.00\",\"received_amount\":\"0.00\",\"due_before_sale\":\"0.00\",\"payment_account_id\":null,\"show_balance_on_print\":\"0\",\"show_due_on_print\":\"1\",\"narration\":null,\"created_by\":\"1\",\"created_at\":\"2026-12-26 01:18:27\",\"updated_at\":null,\"customer_name\":\"Test Customr\",\"customer_phone\":\"0181444\",\"customer_address\":\"test\",\"broker_name\":null,\"warehouse_name\":\"Inventory\",\"total_bags\":\"1.00\",\"item_count\":\"1\"},\"details\":[{\"id\":\"9\",\"sale_id\":\"7\",\"product_id\":\"1\",\"unit_id\":\"1\",\"bags\":\"1.00\",\"price_per_bag\":\"2.00\",\"cost_per_bag\":\"600.00\",\"labor_per_bag\":\"3.00\",\"total_labor\":\"3.00\",\"line_total\":\"2.00\",\"profit_loss\":\"-598.00\",\"created_at\":\"2026-12-26 01:18:27\",\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_name\":\"২৫ কেজি বস্তা\"}]}', '{\"master\":{\"invoice_no\":\"SAL-0002\",\"sale_date\":\"2026-12-26\",\"customer_id\":23,\"broker_id\":null,\"warehouse_id\":1,\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"items_subtotal\":2,\"transport_charge\":0,\"labor_charge\":3,\"adjustment_amount\":0,\"broker_rate\":0,\"broker_commission\":0,\"net_total\":5,\"received_amount\":0,\"due_before_sale\":0,\"payment_account_id\":null,\"show_balance_on_print\":0,\"show_due_on_print\":1,\"narration\":null,\"created_by\":1},\"details\":[{\"product_id\":1,\"unit_id\":1,\"bags\":1,\"price_per_bag\":2,\"cost_per_bag\":0,\"labor_per_bag\":3,\"total_labor\":3,\"line_total\":2,\"profit_loss\":0}]}', 'Sale updated: SAL-0002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 01:19:07'),
(98, 1, 1, 'staff', 1, 'purchase', 'purchases', '11', 'INSERT', NULL, '{\"master\":{\"purchase_date\":\"2026-12-26\",\"invoice_no\":\"2612003\",\"warehouse_id\":1,\"supplier_id\":22,\"transport_mode\":\"By Truck\",\"vehicle_no\":\"33\",\"gate_pass_no\":null,\"total_bags\":1,\"items_subtotal\":500,\"transport_charge\":0,\"labor_charge\":0,\"adjustment_amount\":0,\"net_total\":500,\"paid_amount\":0,\"payment_account_id\":null,\"narration\":null,\"created_by\":1},\"details\":[{\"product_id\":1,\"warehouse_id\":1,\"supplier_id\":22,\"unit_id\":1,\"bags\":1,\"price_per_bag\":500,\"line_total\":500}]}', 'Purchase created: 2612003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 21:47:16'),
(99, 1, 1, 'staff', 1, 'sales', 'sales', '8', 'INSERT', NULL, '{\"master\":{\"invoice_no\":\"SAL-0003\",\"sale_date\":\"2026-12-26\",\"customer_id\":20,\"broker_id\":null,\"warehouse_id\":1,\"transport_mode\":\"By Truck\",\"vehicle_no\":\"2\",\"gate_pass_no\":null,\"items_subtotal\":66,\"transport_charge\":0,\"labor_charge\":6,\"adjustment_amount\":0,\"broker_rate\":0,\"broker_commission\":0,\"net_total\":72,\"received_amount\":0,\"due_before_sale\":0,\"payment_account_id\":null,\"show_balance_on_print\":0,\"show_due_on_print\":1,\"narration\":null,\"created_by\":1},\"details\":[{\"product_id\":1,\"unit_id\":1,\"bags\":2,\"price_per_bag\":33,\"cost_per_bag\":0,\"labor_per_bag\":3,\"total_labor\":6,\"line_total\":66,\"profit_loss\":0}]}', 'Sale created: SAL-0003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 21:47:30'),
(100, 1, 1, 'staff', 1, 'sales', 'sales', '8', 'DELETE', '{\"master\":{\"id\":\"8\",\"invoice_no\":\"SAL-0003\",\"sale_date\":\"2026-12-26\",\"customer_id\":\"20\",\"broker_id\":null,\"warehouse_id\":\"1\",\"transport_mode\":\"By Truck\",\"vehicle_no\":\"2\",\"gate_pass_no\":null,\"items_subtotal\":\"66.00\",\"transport_charge\":\"0.00\",\"labor_charge\":\"6.00\",\"adjustment_amount\":\"0.00\",\"broker_rate\":\"0.00\",\"broker_commission\":\"0.00\",\"net_total\":\"72.00\",\"received_amount\":\"0.00\",\"due_before_sale\":\"0.00\",\"payment_account_id\":null,\"show_balance_on_print\":\"0\",\"show_due_on_print\":\"1\",\"narration\":null,\"created_by\":\"1\",\"created_at\":\"2026-12-26 21:47:30\",\"updated_at\":null,\"customer_name\":\"Md lItan\",\"customer_phone\":\"3333\",\"customer_address\":\"\",\"broker_name\":null,\"warehouse_name\":\"Inventory\",\"total_bags\":\"2.00\",\"item_count\":\"1\"},\"details\":[{\"id\":\"11\",\"sale_id\":\"8\",\"product_id\":\"1\",\"unit_id\":\"1\",\"bags\":\"2.00\",\"price_per_bag\":\"33.00\",\"cost_per_bag\":\"550.00\",\"labor_per_bag\":\"3.00\",\"total_labor\":\"6.00\",\"line_total\":\"66.00\",\"profit_loss\":\"-1034.00\",\"created_at\":\"2026-12-26 21:47:30\",\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_name\":\"২৫ কেজি বস্তা\"}]}', NULL, 'Sale deleted: SAL-0003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 21:50:44'),
(101, 1, 1, 'staff', 1, 'sales', 'sales', '7', 'DELETE', '{\"master\":{\"id\":\"7\",\"invoice_no\":\"SAL-0002\",\"sale_date\":\"2026-12-26\",\"customer_id\":\"23\",\"broker_id\":null,\"warehouse_id\":\"1\",\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"items_subtotal\":\"2.00\",\"transport_charge\":\"0.00\",\"labor_charge\":\"3.00\",\"adjustment_amount\":\"0.00\",\"broker_rate\":\"0.00\",\"broker_commission\":\"0.00\",\"net_total\":\"5.00\",\"received_amount\":\"0.00\",\"due_before_sale\":\"0.00\",\"payment_account_id\":null,\"show_balance_on_print\":\"0\",\"show_due_on_print\":\"1\",\"narration\":null,\"created_by\":\"1\",\"created_at\":\"2026-12-26 01:18:27\",\"updated_at\":null,\"customer_name\":\"Test Customr\",\"customer_phone\":\"0181444\",\"customer_address\":\"test\",\"broker_name\":null,\"warehouse_name\":\"Inventory\",\"total_bags\":\"1.00\",\"item_count\":\"1\"},\"details\":[{\"id\":\"10\",\"sale_id\":\"7\",\"product_id\":\"1\",\"unit_id\":\"1\",\"bags\":\"1.00\",\"price_per_bag\":\"2.00\",\"cost_per_bag\":\"600.00\",\"labor_per_bag\":\"3.00\",\"total_labor\":\"3.00\",\"line_total\":\"2.00\",\"profit_loss\":\"-598.00\",\"created_at\":\"2026-12-26 01:19:07\",\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_name\":\"২৫ কেজি বস্তা\"}]}', NULL, 'Sale deleted: SAL-0002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 21:50:46'),
(102, 1, 1, 'staff', 1, 'sales', 'sales', '5', 'DELETE', '{\"master\":{\"id\":\"5\",\"invoice_no\":\"SAL-0001\",\"sale_date\":\"2026-12-26\",\"customer_id\":\"20\",\"broker_id\":null,\"warehouse_id\":\"1\",\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"items_subtotal\":\"45.00\",\"transport_charge\":\"56.00\",\"labor_charge\":\"5.00\",\"adjustment_amount\":\"0.00\",\"broker_rate\":\"0.00\",\"broker_commission\":\"0.00\",\"net_total\":\"106.00\",\"received_amount\":\"0.00\",\"due_before_sale\":\"0.00\",\"payment_account_id\":null,\"show_balance_on_print\":\"0\",\"show_due_on_print\":\"1\",\"narration\":null,\"created_by\":\"1\",\"created_at\":\"2026-12-26 01:07:25\",\"updated_at\":null,\"customer_name\":\"Md lItan\",\"customer_phone\":\"3333\",\"customer_address\":\"\",\"broker_name\":null,\"warehouse_name\":\"Inventory\",\"total_bags\":\"1.00\",\"item_count\":\"1\"},\"details\":[{\"id\":\"5\",\"sale_id\":\"5\",\"product_id\":\"1\",\"unit_id\":\"1\",\"bags\":\"1.00\",\"price_per_bag\":\"45.00\",\"cost_per_bag\":\"600.00\",\"labor_per_bag\":\"5.00\",\"total_labor\":\"5.00\",\"line_total\":\"45.00\",\"profit_loss\":\"-555.00\",\"created_at\":\"2026-12-26 01:07:25\",\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_name\":\"২৫ কেজি বস্তা\"}]}', NULL, 'Sale deleted: SAL-0001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 21:50:47'),
(103, 1, 1, 'staff', 1, 'purchase', 'purchases', '12', 'INSERT', NULL, '{\"master\":{\"purchase_date\":\"2026-12-26\",\"invoice_no\":\"2612004\",\"warehouse_id\":1,\"supplier_id\":22,\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"total_bags\":44,\"items_subtotal\":22000,\"transport_charge\":0,\"labor_charge\":0,\"adjustment_amount\":0,\"net_total\":22000,\"paid_amount\":0,\"payment_account_id\":null,\"narration\":null,\"created_by\":1},\"details\":[{\"product_id\":1,\"warehouse_id\":1,\"supplier_id\":22,\"unit_id\":1,\"bags\":44,\"price_per_bag\":500,\"line_total\":22000}]}', 'Purchase created: 2612004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 21:51:28'),
(104, 1, 1, 'staff', 1, 'sales', 'sales', '9', 'INSERT', NULL, '{\"master\":{\"invoice_no\":\"SAL-0001\",\"sale_date\":\"2026-12-26\",\"customer_id\":20,\"broker_id\":null,\"warehouse_id\":1,\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"items_subtotal\":666,\"transport_charge\":0,\"labor_charge\":88,\"adjustment_amount\":0,\"broker_rate\":0,\"broker_commission\":0,\"net_total\":754,\"received_amount\":0,\"due_before_sale\":0,\"payment_account_id\":null,\"show_balance_on_print\":0,\"show_due_on_print\":1,\"narration\":null,\"created_by\":1},\"details\":[{\"product_id\":1,\"unit_id\":1,\"bags\":2,\"price_per_bag\":333,\"cost_per_bag\":0,\"labor_per_bag\":44,\"total_labor\":88,\"line_total\":666,\"profit_loss\":0}]}', 'Sale created: SAL-0001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 21:51:43'),
(105, 1, 1, 'staff', 1, 'sales', 'sales', '9', 'DELETE', '{\"master\":{\"id\":\"9\",\"invoice_no\":\"SAL-0001\",\"sale_date\":\"2026-12-26\",\"customer_id\":\"20\",\"broker_id\":null,\"warehouse_id\":\"1\",\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"items_subtotal\":\"666.00\",\"transport_charge\":\"0.00\",\"labor_charge\":\"88.00\",\"adjustment_amount\":\"0.00\",\"broker_rate\":\"0.00\",\"broker_commission\":\"0.00\",\"net_total\":\"754.00\",\"received_amount\":\"0.00\",\"due_before_sale\":\"0.00\",\"payment_account_id\":null,\"show_balance_on_print\":\"0\",\"show_due_on_print\":\"1\",\"narration\":null,\"created_by\":\"1\",\"created_at\":\"2026-12-26 21:51:43\",\"updated_at\":null,\"customer_name\":\"Md lItan\",\"customer_phone\":\"3333\",\"customer_address\":\"\",\"broker_name\":null,\"warehouse_name\":\"Inventory\",\"total_bags\":\"2.00\",\"item_count\":\"1\"},\"details\":[{\"id\":\"12\",\"sale_id\":\"9\",\"product_id\":\"1\",\"unit_id\":\"1\",\"bags\":\"2.00\",\"price_per_bag\":\"333.00\",\"cost_per_bag\":\"504.17\",\"labor_per_bag\":\"44.00\",\"total_labor\":\"88.00\",\"line_total\":\"666.00\",\"profit_loss\":\"-342.34\",\"created_at\":\"2026-12-26 21:51:43\",\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_name\":\"২৫ কেজি বস্তা\"}]}', NULL, 'Sale deleted: SAL-0001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 21:51:54'),
(106, 1, 1, 'staff', 1, 'purchase', 'purchases', '13', 'INSERT', NULL, '{\"master\":{\"purchase_date\":\"2026-12-26\",\"invoice_no\":\"2612005\",\"warehouse_id\":1,\"supplier_id\":22,\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"total_bags\":3,\"items_subtotal\":1500,\"transport_charge\":0,\"labor_charge\":0,\"adjustment_amount\":0,\"net_total\":1500,\"paid_amount\":0,\"payment_account_id\":null,\"narration\":null,\"created_by\":1},\"details\":[{\"product_id\":1,\"warehouse_id\":1,\"supplier_id\":22,\"unit_id\":1,\"bags\":3,\"price_per_bag\":500,\"line_total\":1500}]}', 'Purchase created: 2612005', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 21:52:09'),
(107, 1, 1, 'staff', 1, 'purchase', 'purchases', '13', 'DELETE', '{\"master\":{\"id\":\"13\",\"purchase_date\":\"2026-12-26\",\"invoice_no\":\"2612005\",\"warehouse_id\":\"1\",\"supplier_id\":\"22\",\"transport_mode\":\"By Truck\",\"vehicle_no\":null,\"gate_pass_no\":null,\"total_bags\":\"3.00\",\"items_subtotal\":\"1500.00\",\"transport_charge\":\"0.00\",\"labor_charge\":\"0.00\",\"adjustment_amount\":\"0.00\",\"net_total\":\"1500.00\",\"paid_amount\":\"0.00\",\"payment_account_id\":null,\"narration\":null,\"created_by\":\"1\",\"created_at\":\"2026-12-26 21:52:09\",\"updated_at\":null,\"supplier_name\":\"M\\/S Rice mIll\",\"supplier_phone\":\"4444\",\"supplier_address\":\"\",\"warehouse_name\":\"Inventory\"},\"details\":[{\"id\":\"15\",\"purchase_id\":\"13\",\"warehouse_id\":\"1\",\"supplier_id\":\"22\",\"product_id\":\"1\",\"unit_id\":\"1\",\"bags\":\"3.00\",\"price_per_bag\":\"500.00\",\"line_total\":\"1500.00\",\"created_at\":\"2026-12-26 21:52:09\",\"product_name\":\"অনজন কাটারি onjon katari\",\"unit_name\":\"২৫ কেজি বস্তা\"}]}', NULL, 'Purchase deleted: 2612005', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 21:52:12'),
(108, 1, 1, 'staff', 1, 'journal_voucher', 'acc_journal_vouchers', '3', '', NULL, '{\"id\":\"3\",\"voucher_no\":\"2612002\",\"voucher_date\":\"1798221600\",\"description\":\"444\",\"is_active\":\"1\",\"total_debit\":\"6000.00\",\"total_credit\":\"6000.00\"}', 'Journal voucher created: 2612002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 23:11:28'),
(109, 1, 1, 'staff', 1, 'journal_voucher', 'acc_journal_vouchers', '1', 'DELETE', '{\"id\":\"1\",\"voucher_no\":\"JV-26120001\",\"voucher_date\":\"1798221600\",\"description\":\"[Profit_Sharing] JV-26120001\",\"is_active\":\"1\",\"total_debit\":\"66.00\",\"total_credit\":\"66.00\"}', NULL, 'Journal voucher deleted: JV-26120001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 23:14:36'),
(110, 1, 1, 'staff', 1, 'journal_voucher', 'acc_journal_vouchers', '2', 'DELETE', '{\"id\":\"2\",\"voucher_no\":\"2612001\",\"voucher_date\":\"1798221600\",\"description\":\"33\",\"is_active\":\"1\",\"total_debit\":\"55.00\",\"total_credit\":\"55.00\"}', NULL, 'Journal voucher deleted: 2612001', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 23:14:45'),
(111, 1, 1, 'staff', 1, 'journal_voucher', 'acc_journal_vouchers', '3', 'UPDATE', '{\"id\":\"3\",\"voucher_no\":\"2612002\",\"voucher_date\":\"1798221600\",\"description\":\"444\",\"is_active\":\"1\",\"total_debit\":\"6000.00\",\"total_credit\":\"6000.00\"}', '{\"id\":\"3\",\"voucher_no\":\"2612002\",\"voucher_date\":\"1798221600\",\"description\":\"444\",\"is_active\":\"1\",\"total_debit\":\"6000.00\",\"total_credit\":\"6000.00\"}', 'Journal voucher updated: 2612002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 23:26:59'),
(112, 1, 1, 'staff', 1, 'journal_voucher', 'acc_journal_vouchers', '3', 'UPDATE', '{\"id\":\"3\",\"voucher_no\":\"2612002\",\"voucher_date\":\"1798221600\",\"description\":\"444\",\"is_active\":\"1\",\"total_debit\":\"6000.00\",\"total_credit\":\"6000.00\"}', '{\"id\":\"3\",\"voucher_no\":\"2612002\",\"voucher_date\":\"1798221600\",\"description\":\"444\",\"is_active\":\"1\",\"total_debit\":\"4000.00\",\"total_credit\":\"4000.00\"}', 'Journal voucher updated: 2612002', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 23:27:58'),
(113, 1, 1, 'staff', 1, 'journal_voucher', 'acc_journal_vouchers', '4', '', NULL, '{\"id\":\"4\",\"voucher_no\":\"2612003\",\"voucher_date\":\"1798221600\",\"description\":\"2612003\",\"is_active\":\"1\",\"total_debit\":\"9500.00\",\"total_credit\":\"9500.00\"}', 'Journal voucher created: 2612003', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 23:28:45'),
(114, 1, 1, 'staff', 1, 'journal_voucher', 'acc_journal_vouchers', '5', '', NULL, '{\"id\":\"5\",\"voucher_no\":\"2612004\",\"voucher_date\":\"1798221600\",\"description\":\"2612004\",\"is_active\":\"1\",\"total_debit\":\"6000.00\",\"total_credit\":\"6000.00\"}', 'Journal voucher created: 2612004', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 23:34:08'),
(115, 1, 1, 'staff', 1, 'journal_voucher', 'acc_journal_vouchers', '6', '', NULL, '{\"id\":\"6\",\"voucher_no\":\"JV-2612005\",\"voucher_date\":\"1797789600\",\"description\":\"wedwe\",\"is_active\":\"1\",\"total_debit\":\"600.00\",\"total_credit\":\"600.00\"}', 'Journal voucher created: JV-2612005', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36', '2026-12-26 23:35:32');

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
-- Table structure for table `inventory_stocks`
--

CREATE TABLE `inventory_stocks` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `warehouse_id` int(11) NOT NULL DEFAULT 1,
  `total_bags` decimal(15,2) NOT NULL DEFAULT 0.00,
  `reserved_bags` decimal(15,2) NOT NULL DEFAULT 0.00,
  `avg_price_per_bag` decimal(15,2) NOT NULL DEFAULT 0.00,
  `last_purchase_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `last_sale_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `stock_value` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `inventory_stocks`
--

INSERT INTO `inventory_stocks` (`id`, `product_id`, `warehouse_id`, `total_bags`, `reserved_bags`, `avg_price_per_bag`, `last_purchase_price`, `last_sale_price`, `stock_value`, `created_at`, `updated_at`) VALUES
(2, 1, 1, '48.00', '0.00', '503.92', '500.00', '333.00', '24188.16', '2026-12-25 18:33:55', '2026-12-26 15:52:12');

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
(53, '2026-12-25', 1, 'OPN-2026-0020', 'Opening_Balance', 25, 20, 'Customer', 'OPN-2026-0020', 20, '5000.00', '0.00', 'Opening Balance (Receivable) for Md lItan', NULL, 'approved', 1, 1, '2026-12-25 14:30:53', NULL),
(54, '2026-12-25', 1, 'OPN-2026-0020', 'Opening_Balance', 11, NULL, 'None', 'OPN-2026-0020', 20, '0.00', '5000.00', 'Opening Balance Equity Offset for Md lItan', NULL, 'approved', 1, 1, '2026-12-25 14:30:53', NULL),
(65, '2026-12-25', 1, 'OPN-2026-0023', 'Opening_Balance', 25, 23, 'Customer', 'OPN-2026-0023', 23, '1500.00', '0.00', 'Opening Balance (Receivable) for Test Customr', NULL, 'approved', 1, 1, '2026-12-25 15:26:40', NULL),
(66, '2026-12-25', 1, 'OPN-2026-0023', 'Opening_Balance', 11, NULL, 'None', 'OPN-2026-0023', 23, '0.00', '1500.00', 'Opening Balance Equity Offset for Test Customr', NULL, 'approved', 1, 1, '2026-12-25 15:26:40', NULL),
(109, '2026-12-26', 1, '2612001', 'Purchase', 26, NULL, 'None', '2612001', 9, '500.00', '0.00', 'Rice Purchase Stock - Inv: 2612001', NULL, 'approved', 1, 1, '2026-12-25 18:33:55', NULL),
(110, '2026-12-26', 1, '2612001', 'Purchase', 31, 22, 'Supplier', '2612001', 9, '0.00', '500.00', 'Supplier Bill Payable - Inv: 2612001', NULL, 'approved', 1, 1, '2026-12-25 18:33:55', NULL),
(111, '2026-12-26', 1, '2612002', 'Purchase', 26, NULL, 'None', '2612002', 10, '1300.00', '0.00', 'Rice Purchase Stock - Inv: 2612002', NULL, 'approved', 1, 1, '2026-12-25 18:34:13', NULL),
(112, '2026-12-26', 1, '2612002', 'Purchase', 31, 22, 'Supplier', '2612002', 10, '0.00', '1300.00', 'Supplier Bill Payable - Inv: 2612002', NULL, 'approved', 1, 1, '2026-12-25 18:34:13', NULL),
(203, '2026-12-26', 1, '2612003', 'Purchase', 26, NULL, 'None', '2612003', 11, '500.00', '0.00', 'Rice Purchase Stock - Inv: 2612003', NULL, 'approved', 1, 1, '2026-12-26 15:47:16', NULL),
(204, '2026-12-26', 1, '2612003', 'Purchase', 31, 22, 'Supplier', '2612003', 11, '0.00', '500.00', 'Supplier Bill Payable - Inv: 2612003', NULL, 'approved', 1, 1, '2026-12-26 15:47:16', NULL),
(212, '2026-12-26', 1, '2612004', 'Purchase', 26, NULL, 'None', '2612004', 12, '22000.00', '0.00', 'Rice Purchase Stock - Inv: 2612004', NULL, 'approved', 1, 1, '2026-12-26 15:51:28', NULL),
(213, '2026-12-26', 1, '2612004', 'Purchase', 31, 22, 'Supplier', '2612004', 12, '0.00', '22000.00', 'Supplier Bill Payable - Inv: 2612004', NULL, 'approved', 1, 1, '2026-12-26 15:51:28', NULL),
(231, '2026-12-26', 1, '2612002', 'Journal', 10, NULL, 'None', '2612002', 3, '0.00', '4000.00', '444', NULL, 'approved', 1, 1, '2026-12-26 17:27:58', NULL),
(232, '2026-12-26', 1, '2612002', 'Journal', 49, NULL, 'None', '2612002', 3, '4000.00', '0.00', '444', NULL, 'approved', 1, 1, '2026-12-26 17:27:58', NULL),
(233, '2026-12-26', 1, '2612003', 'Journal', 10, NULL, 'None', '55', 4, '0.00', '9500.00', '2612003', NULL, 'approved', 1, 1, '2026-12-26 17:28:45', NULL),
(234, '2026-12-26', 1, 'vh-2612003', 'Journal', 48, NULL, 'None', '55', 4, '9500.00', '0.00', '2612003', NULL, 'approved', 1, 1, '2026-12-26 17:28:45', '2026-12-26 17:34:19'),
(235, '2026-12-26', 1, '2612004', 'Journal', 20, NULL, 'None', '2612004', 5, '6000.00', '0.00', '2612004', NULL, 'approved', 1, 1, '2026-12-26 17:34:08', NULL),
(236, '2026-12-26', 1, '2612004', 'Journal', 48, NULL, 'None', '2612004', 5, '0.00', '6000.00', '2612004', NULL, 'approved', 1, 1, '2026-12-26 17:34:08', NULL),
(237, '2026-12-21', 1, 'JV-2612005', 'Journal', 38, NULL, 'None', 'JV-2612005', 6, '600.00', '0.00', 'wedwe', NULL, 'approved', 1, 1, '2026-12-26 17:35:32', NULL),
(238, '2026-12-21', 1, 'JV-2612005', 'Journal', 49, NULL, 'None', 'JV-2612005', 6, '0.00', '600.00', 'wedwe', NULL, 'approved', 1, 1, '2026-12-26 17:35:32', NULL);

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
(1, 'staff', 1, 1, 'admin', NULL, NULL, '$2y$12$o3DsNWAfPeUlV.6ZbjUoMu7GUKOykbJGWGlty8Xw1.XOYepIPZa0K', 0, 0, NULL, NULL, NULL, NULL, 1, '2026-12-26 21:44:57', '::1', '2026-11-18 21:03:25', '2026-12-26 21:44:57', NULL);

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
(20, NULL, 'Md lItan', '3333', NULL, 'Customer', 'Per_Bag', '0.00', NULL, NULL, NULL, NULL, '', NULL, NULL, '5000.00', 'Receivable', '5000.00', 'Receivable', NULL, 1, 1, '2026-12-25 14:30:53', '2026-12-26 15:51:54'),
(21, NULL, 'hasan', '555', NULL, 'Customer', 'Per_Bag', '0.00', NULL, NULL, NULL, NULL, '', NULL, NULL, '0.00', 'Receivable', '0.00', 'Receivable', NULL, 1, 1, '2026-12-25 14:31:03', '2026-12-25 16:25:35'),
(22, NULL, 'M/S Rice mIll', '4444', NULL, 'Supplier', 'Per_Bag', '0.00', NULL, NULL, NULL, NULL, '', NULL, NULL, '0.00', 'Payable', '24300.00', 'Payable', NULL, 1, 1, '2026-12-25 14:55:34', '2026-12-26 15:52:12'),
(23, NULL, 'Test Customr', '0181444', NULL, 'Customer', 'Per_Bag', '0.00', NULL, NULL, NULL, NULL, 'test', NULL, NULL, '1500.00', 'Receivable', '1500.00', 'Receivable', NULL, 1, 1, '2026-12-25 15:25:28', '2026-12-26 15:50:46'),
(24, NULL, '44', '4', NULL, 'Supplier', 'Per_Bag', '0.00', NULL, NULL, NULL, NULL, '4', NULL, NULL, '0.00', 'Payable', '0.00', 'Receivable', NULL, 1, 1, '2026-12-25 17:53:50', '2026-12-25 18:27:10'),
(25, NULL, 'mim', '55', NULL, 'Broker', 'Per_Bag', '0.00', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '0.00', 'Payable', '0.00', 'Receivable', NULL, 1, 1, '2026-12-25 19:07:38', '2026-12-25 19:15:41');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `product_code` varchar(50) DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `unit_id` int(11) NOT NULL,
  `default_purchase_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `default_sale_price` decimal(15,2) NOT NULL DEFAULT 0.00,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_code`, `product_name`, `unit_id`, `default_purchase_price`, `default_sale_price`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, NULL, 'অনজন কাটারি onjon katari', 1, '500.00', '700.00', NULL, 1, '2026-12-25 16:53:26', '2026-12-25 16:53:59');

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `id` int(11) NOT NULL,
  `purchase_date` date NOT NULL,
  `invoice_no` varchar(100) NOT NULL,
  `warehouse_id` int(11) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `transport_mode` enum('By Truck','Self') NOT NULL DEFAULT 'By Truck',
  `vehicle_no` varchar(100) DEFAULT NULL,
  `gate_pass_no` varchar(100) DEFAULT NULL,
  `total_bags` decimal(15,2) NOT NULL DEFAULT 0.00,
  `items_subtotal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `transport_charge` decimal(15,2) NOT NULL DEFAULT 0.00,
  `labor_charge` decimal(15,2) NOT NULL DEFAULT 0.00,
  `adjustment_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `net_total` decimal(15,2) NOT NULL DEFAULT 0.00,
  `paid_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `payment_account_id` int(11) DEFAULT NULL,
  `narration` text DEFAULT NULL,
  `created_by` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `purchases`
--

INSERT INTO `purchases` (`id`, `purchase_date`, `invoice_no`, `warehouse_id`, `supplier_id`, `transport_mode`, `vehicle_no`, `gate_pass_no`, `total_bags`, `items_subtotal`, `transport_charge`, `labor_charge`, `adjustment_amount`, `net_total`, `paid_amount`, `payment_account_id`, `narration`, `created_by`, `created_at`, `updated_at`) VALUES
(9, '2026-12-26', '2612001', 1, 22, 'By Truck', NULL, NULL, '1.00', '500.00', '0.00', '0.00', '0.00', '500.00', '0.00', NULL, NULL, 1, '2026-12-25 18:33:55', NULL),
(10, '2026-12-26', '2612002', 1, 22, 'By Truck', '22', '2', '2.00', '1300.00', '0.00', '0.00', '0.00', '1300.00', '0.00', NULL, NULL, 1, '2026-12-25 18:34:13', NULL),
(11, '2026-12-26', '2612003', 1, 22, 'By Truck', '33', NULL, '1.00', '500.00', '0.00', '0.00', '0.00', '500.00', '0.00', NULL, NULL, 1, '2026-12-26 15:47:16', NULL),
(12, '2026-12-26', '2612004', 1, 22, 'By Truck', NULL, NULL, '44.00', '22000.00', '0.00', '0.00', '0.00', '22000.00', '0.00', NULL, NULL, 1, '2026-12-26 15:51:28', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `purchase_details`
--

CREATE TABLE `purchase_details` (
  `id` int(11) NOT NULL,
  `purchase_id` int(11) NOT NULL,
  `warehouse_id` int(11) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `unit_id` int(11) NOT NULL,
  `bags` decimal(15,2) NOT NULL DEFAULT 0.00,
  `price_per_bag` decimal(15,2) NOT NULL DEFAULT 0.00,
  `line_total` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `purchase_details`
--

INSERT INTO `purchase_details` (`id`, `purchase_id`, `warehouse_id`, `supplier_id`, `product_id`, `unit_id`, `bags`, `price_per_bag`, `line_total`, `created_at`) VALUES
(11, 9, 1, 22, 1, 1, '1.00', '500.00', '500.00', '2026-12-25 18:33:55'),
(12, 10, 1, 22, 1, 1, '2.00', '650.00', '1300.00', '2026-12-25 18:34:13'),
(13, 11, 1, 22, 1, 1, '1.00', '500.00', '500.00', '2026-12-26 15:47:16'),
(14, 12, 1, 22, 1, 1, '44.00', '500.00', '22000.00', '2026-12-26 15:51:28');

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
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `invoice_no` varchar(50) NOT NULL,
  `sale_date` date NOT NULL,
  `customer_id` int(11) NOT NULL,
  `broker_id` int(11) DEFAULT NULL,
  `warehouse_id` int(11) NOT NULL,
  `transport_mode` varchar(50) NOT NULL DEFAULT 'By Truck',
  `vehicle_no` varchar(100) DEFAULT NULL,
  `gate_pass_no` varchar(100) DEFAULT NULL,
  `items_subtotal` decimal(15,2) NOT NULL DEFAULT 0.00,
  `transport_charge` decimal(15,2) NOT NULL DEFAULT 0.00,
  `labor_charge` decimal(15,2) NOT NULL DEFAULT 0.00,
  `adjustment_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `broker_rate` decimal(12,2) NOT NULL DEFAULT 0.00,
  `broker_commission` decimal(15,2) NOT NULL DEFAULT 0.00,
  `net_total` decimal(15,2) NOT NULL DEFAULT 0.00,
  `received_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `due_before_sale` decimal(15,2) NOT NULL DEFAULT 0.00,
  `payment_account_id` int(11) DEFAULT NULL,
  `show_balance_on_print` tinyint(1) NOT NULL DEFAULT 1,
  `show_due_on_print` tinyint(1) NOT NULL DEFAULT 1,
  `narration` text DEFAULT NULL,
  `created_by` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `sale_details`
--

CREATE TABLE `sale_details` (
  `id` int(11) NOT NULL,
  `sale_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `unit_id` int(11) NOT NULL,
  `bags` decimal(15,2) NOT NULL DEFAULT 0.00,
  `price_per_bag` decimal(15,2) NOT NULL DEFAULT 0.00,
  `cost_per_bag` decimal(15,2) NOT NULL DEFAULT 0.00,
  `labor_per_bag` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_labor` decimal(15,2) NOT NULL DEFAULT 0.00,
  `line_total` decimal(15,2) NOT NULL DEFAULT 0.00,
  `profit_loss` decimal(15,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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
-- Table structure for table `stock_movements`
--

CREATE TABLE `stock_movements` (
  `id` int(11) NOT NULL,
  `movement_date` date NOT NULL,
  `product_id` int(11) NOT NULL,
  `warehouse_id` int(11) NOT NULL DEFAULT 1,
  `movement_type` enum('Purchase','Purchase_Edit','Sale','Sale_Edit','Purchase_Return','Sale_Return','Adjustment_In','Adjustment_Out') NOT NULL,
  `reference_no` varchar(100) DEFAULT NULL,
  `source_id` int(11) DEFAULT NULL,
  `bags_in` decimal(15,2) NOT NULL DEFAULT 0.00,
  `bags_out` decimal(15,2) NOT NULL DEFAULT 0.00,
  `unit_cost` decimal(15,2) NOT NULL DEFAULT 0.00,
  `total_value` decimal(15,2) NOT NULL DEFAULT 0.00,
  `narration` text DEFAULT NULL,
  `created_by` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `stock_movements`
--

INSERT INTO `stock_movements` (`id`, `movement_date`, `product_id`, `warehouse_id`, `movement_type`, `reference_no`, `source_id`, `bags_in`, `bags_out`, `unit_cost`, `total_value`, `narration`, `created_by`, `created_at`) VALUES
(1, '2026-12-25', 1, 1, 'Purchase', '2612001', 2, '4.00', '0.00', '500.00', '2000.00', 'Purchase - 2612001', 1, '2026-12-25 17:58:33'),
(2, '2026-12-25', 1, 1, 'Purchase', '2612002', 3, '4.00', '0.00', '500.00', '2000.00', 'Purchase - 2612002', 1, '2026-12-25 18:00:02'),
(3, '2026-12-26', 1, 1, 'Purchase', '2612003', 4, '4.00', '0.00', '500.00', '2000.00', 'Purchase - 2612003', 1, '2026-12-25 18:09:35'),
(4, '2026-12-26', 1, 1, 'Purchase', '2612004', 5, '5.00', '0.00', '500.00', '2500.00', 'Purchase - 2612004', 1, '2026-12-25 18:16:34'),
(5, '2026-12-26', 1, 1, 'Purchase_Edit', '2612004', 5, '0.00', '5.00', '500.00', '2500.00', 'Reverse Purchase_Edit - 2612004', 1, '2026-12-25 18:22:15'),
(6, '2026-12-26', 1, 1, 'Purchase_Edit', '2612004', 5, '15.00', '0.00', '500.00', '7500.00', 'Purchase_Edit - 2612004', 1, '2026-12-25 18:22:15'),
(7, '2026-12-26', 1, 1, 'Purchase_Edit', '2612004', 5, '0.00', '15.00', '500.00', '7500.00', 'Reverse Purchase_Edit - 2612004', 1, '2026-12-25 18:26:56'),
(8, '2026-12-26', 1, 1, 'Purchase_Edit', '2612003', 4, '0.00', '4.00', '500.00', '2000.00', 'Reverse Purchase_Edit - 2612003', 1, '2026-12-25 18:27:06'),
(9, '2026-12-26', 1, 1, 'Purchase_Edit', '2612002', 3, '0.00', '4.00', '500.00', '2000.00', 'Reverse Purchase_Edit - 2612002', 1, '2026-12-25 18:27:08'),
(10, '2026-12-26', 1, 1, 'Purchase_Edit', '2612001', 2, '0.00', '4.00', '500.00', '2000.00', 'Reverse Purchase_Edit - 2612001', 1, '2026-12-25 18:27:10'),
(11, '2026-12-26', 1, 1, 'Purchase', '2612001', 6, '1.00', '0.00', '500.00', '500.00', 'Purchase - 2612001', 1, '2026-12-25 18:28:03'),
(12, '2026-12-26', 1, 1, 'Purchase', '2612002', 7, '2.00', '0.00', '1300.00', '2600.00', 'Purchase - 2612002', 1, '2026-12-25 18:28:24'),
(13, '2026-12-26', 1, 1, 'Purchase_Edit', '2612002', 7, '0.00', '2.00', '1033.33', '2066.66', 'Reverse Purchase_Edit - 2612002', 1, '2026-12-25 18:28:55'),
(14, '2026-12-26', 1, 1, 'Purchase_Edit', '2612002', 7, '2.00', '0.00', '650.00', '1300.00', 'Purchase_Edit - 2612002', 1, '2026-12-25 18:28:55'),
(15, '2026-12-26', 1, 1, 'Purchase', '2612003', 8, '1.00', '0.00', '500.00', '500.00', 'Purchase - 2612003', 1, '2026-12-25 18:31:05'),
(16, '2026-12-26', 1, 1, 'Purchase_Edit', '2612003', 8, '0.00', '1.00', '708.33', '708.33', 'Reverse Purchase_Edit - 2612003', 1, '2026-12-25 18:32:31'),
(17, '2026-12-26', 1, 1, 'Purchase_Edit', '2612002', 7, '0.00', '2.00', '708.33', '1416.66', 'Reverse Purchase_Edit - 2612002', 1, '2026-12-25 18:33:34'),
(18, '2026-12-26', 1, 1, 'Purchase_Edit', '2612001', 6, '0.00', '1.00', '708.33', '708.33', 'Reverse Purchase_Edit - 2612001', 1, '2026-12-25 18:33:36'),
(19, '2026-12-26', 1, 1, 'Purchase', '2612001', 9, '1.00', '0.00', '500.00', '500.00', 'Purchase - 2612001', 1, '2026-12-25 18:33:55'),
(20, '2026-12-26', 1, 1, 'Purchase', '2612002', 10, '2.00', '0.00', '650.00', '1300.00', 'Purchase - 2612002', 1, '2026-12-25 18:34:13'),
(21, '2026-12-26', 1, 1, 'Sale', 'SAL-0001', 1, '0.00', '2.00', '600.00', '1200.00', 'Sale - SAL-0001', 1, '2026-12-25 18:54:22'),
(22, '2026-12-26', 1, 1, 'Sale', 'SAL-0002', 2, '0.00', '1.00', '600.00', '600.00', 'Sale - SAL-0002', 1, '2026-12-25 18:59:16'),
(23, '2026-12-26', 1, 1, 'Sale_Edit', 'SAL-0002', 2, '1.00', '0.00', '600.00', '600.00', 'Reverse Sale_Edit - SAL-0002', 1, '2026-12-25 19:01:27'),
(24, '2026-12-26', 1, 1, 'Sale_Edit', 'SAL-0001', 1, '2.00', '0.00', '600.00', '1200.00', 'Reverse Sale_Edit - SAL-0001', 1, '2026-12-25 19:01:33'),
(25, '2026-12-26', 1, 1, 'Sale', 'SAL-0001', 3, '0.00', '1.00', '600.00', '600.00', 'Sale - SAL-0001', 1, '2026-12-25 19:03:09'),
(26, '2026-12-26', 1, 1, 'Sale_Edit', 'SAL-0001', 3, '1.00', '0.00', '600.00', '600.00', 'Reverse Sale_Edit - SAL-0001', 1, '2026-12-25 19:05:20'),
(27, '2026-12-26', 1, 1, 'Sale', 'SAL-0001', 4, '0.00', '2.00', '600.00', '1200.00', 'Sale - SAL-0001', 1, '2026-12-25 19:05:38'),
(28, '2026-12-26', 1, 1, 'Sale_Edit', 'SAL-0001', 4, '2.00', '0.00', '600.00', '1200.00', 'Reverse Sale_Edit - SAL-0001', 1, '2026-12-25 19:07:06'),
(29, '2026-12-26', 1, 1, 'Sale', 'SAL-0001', 5, '0.00', '1.00', '600.00', '600.00', 'Sale - SAL-0001', 1, '2026-12-25 19:07:25'),
(30, '2026-12-26', 1, 1, 'Sale', 'SAL-0002', 6, '0.00', '1.00', '600.00', '600.00', 'Sale - SAL-0002', 1, '2026-12-25 19:08:08'),
(31, '2026-12-26', 1, 1, 'Sale_Edit', 'SAL-0002', 6, '1.00', '0.00', '600.00', '600.00', 'Reverse Sale_Edit - SAL-0002', 1, '2026-12-25 19:15:10'),
(32, '2026-12-26', 1, 1, 'Sale_Edit', 'SAL-0002', 6, '0.00', '1.00', '600.00', '600.00', 'Sale_Edit - SAL-0002', 1, '2026-12-25 19:15:10'),
(33, '2026-12-26', 1, 1, 'Sale_Edit', 'SAL-0002', 6, '1.00', '0.00', '600.00', '600.00', 'Reverse Sale_Edit - SAL-0002', 1, '2026-12-25 19:15:23'),
(34, '2026-12-26', 1, 1, 'Sale_Edit', 'SAL-0002', 6, '0.00', '1.00', '600.00', '600.00', 'Sale_Edit - SAL-0002', 1, '2026-12-25 19:15:23'),
(35, '2026-12-26', 1, 1, 'Sale_Edit', 'SAL-0002', 6, '1.00', '0.00', '600.00', '600.00', 'Reverse Sale_Edit - SAL-0002', 1, '2026-12-25 19:15:41'),
(36, '2026-12-26', 1, 1, 'Sale', 'SAL-0002', 7, '0.00', '1.00', '600.00', '600.00', 'Sale - SAL-0002', 1, '2026-12-25 19:18:27'),
(37, '2026-12-26', 1, 1, 'Sale_Edit', 'SAL-0002', 7, '1.00', '0.00', '600.00', '600.00', 'Reverse Sale_Edit - SAL-0002', 1, '2026-12-25 19:19:07'),
(38, '2026-12-26', 1, 1, 'Sale_Edit', 'SAL-0002', 7, '0.00', '1.00', '600.00', '600.00', 'Sale_Edit - SAL-0002', 1, '2026-12-25 19:19:07'),
(39, '2026-12-26', 1, 1, 'Purchase', '2612003', 11, '1.00', '0.00', '500.00', '500.00', 'Purchase - 2612003', 1, '2026-12-26 15:47:16'),
(40, '2026-12-26', 1, 1, 'Sale', 'SAL-0003', 8, '0.00', '2.00', '550.00', '1100.00', 'Sale - SAL-0003', 1, '2026-12-26 15:47:30'),
(41, '2026-12-26', 1, 1, 'Sale_Edit', 'SAL-0003', 8, '2.00', '0.00', '550.00', '1100.00', 'Reverse Sale_Edit - SAL-0003', 1, '2026-12-26 15:50:44'),
(42, '2026-12-26', 1, 1, 'Sale_Edit', 'SAL-0002', 7, '1.00', '0.00', '550.00', '550.00', 'Reverse Sale_Edit - SAL-0002', 1, '2026-12-26 15:50:45'),
(43, '2026-12-26', 1, 1, 'Sale_Edit', 'SAL-0001', 5, '1.00', '0.00', '550.00', '550.00', 'Reverse Sale_Edit - SAL-0001', 1, '2026-12-26 15:50:47'),
(44, '2026-12-26', 1, 1, 'Purchase', '2612004', 12, '44.00', '0.00', '500.00', '22000.00', 'Purchase - 2612004', 1, '2026-12-26 15:51:28'),
(45, '2026-12-26', 1, 1, 'Sale', 'SAL-0001', 9, '0.00', '2.00', '504.17', '1008.34', 'Sale - SAL-0001', 1, '2026-12-26 15:51:43'),
(46, '2026-12-26', 1, 1, 'Sale_Edit', 'SAL-0001', 9, '2.00', '0.00', '504.17', '1008.34', 'Reverse Sale_Edit - SAL-0001', 1, '2026-12-26 15:51:54'),
(47, '2026-12-26', 1, 1, 'Purchase', '2612005', 13, '3.00', '0.00', '500.00', '1500.00', 'Purchase - 2612005', 1, '2026-12-26 15:52:09'),
(48, '2026-12-26', 1, 1, 'Purchase_Edit', '2612005', 13, '0.00', '3.00', '503.92', '1511.76', 'Reverse Purchase_Edit - 2612005', 1, '2026-12-26 15:52:12');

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

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `id` int(11) NOT NULL,
  `unit_name` varchar(50) NOT NULL,
  `short_name` varchar(20) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`id`, `unit_name`, `short_name`, `is_active`, `created_at`) VALUES
(1, '২৫ কেজি বস্তা', '25KG', 1, '2026-11-17 21:59:27'),
(2, '৫০ কেজি বস্তা', '50KG', 1, '2026-11-17 21:59:27');

-- --------------------------------------------------------

--
-- Table structure for table `warehouses`
--

CREATE TABLE `warehouses` (
  `id` int(11) NOT NULL,
  `warehouse_name` varchar(150) NOT NULL,
  `location` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `warehouses`
--

INSERT INTO `warehouses` (`id`, `warehouse_name`, `location`, `is_active`, `created_at`) VALUES
(1, 'Inventory', NULL, 1, '2026-11-17 22:43:14');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `acc_journal_vouchers`
--
ALTER TABLE `acc_journal_vouchers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `acc_jv_details`
--
ALTER TABLE `acc_jv_details`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `inventory_stocks`
--
ALTER TABLE `inventory_stocks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_stock_product_warehouse` (`product_id`,`warehouse_id`),
  ADD KEY `idx_stock_product` (`product_id`),
  ADD KEY `idx_stock_warehouse` (`warehouse_id`);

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
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_products_code` (`product_code`),
  ADD KEY `idx_products_unit` (`unit_id`),
  ADD KEY `idx_products_active` (`is_active`);

--
-- Indexes for table `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_purchases_invoice` (`invoice_no`),
  ADD KEY `idx_purchases_date` (`purchase_date`),
  ADD KEY `idx_purchases_supplier` (`supplier_id`),
  ADD KEY `idx_purchases_warehouse` (`warehouse_id`),
  ADD KEY `idx_purchases_payment_acc` (`payment_account_id`);

--
-- Indexes for table `purchase_details`
--
ALTER TABLE `purchase_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_pur_details_purchase` (`purchase_id`),
  ADD KEY `idx_pur_details_product` (`product_id`),
  ADD KEY `idx_pur_details_supplier` (`supplier_id`),
  ADD KEY `idx_pur_details_warehouse` (`warehouse_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_sales_invoice` (`invoice_no`),
  ADD KEY `idx_sales_date` (`sale_date`),
  ADD KEY `idx_sales_customer` (`customer_id`),
  ADD KEY `idx_sales_broker` (`broker_id`),
  ADD KEY `idx_sales_warehouse` (`warehouse_id`),
  ADD KEY `idx_sales_payment_acc` (`payment_account_id`);

--
-- Indexes for table `sale_details`
--
ALTER TABLE `sale_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sale_details_sale` (`sale_id`),
  ADD KEY `idx_sale_details_product` (`product_id`);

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
-- Indexes for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_stock_mov_date` (`movement_date`),
  ADD KEY `idx_stock_mov_product` (`product_id`),
  ADD KEY `idx_stock_mov_warehouse` (`warehouse_id`),
  ADD KEY `idx_stock_mov_type` (`movement_type`);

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
-- Indexes for table `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `warehouses`
--
ALTER TABLE `warehouses`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `acc_journal_vouchers`
--
ALTER TABLE `acc_journal_vouchers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `acc_jv_details`
--
ALTER TABLE `acc_jv_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=116;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `fiscal_years`
--
ALTER TABLE `fiscal_years`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `inventory_stocks`
--
ALTER TABLE `inventory_stocks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ledger_entries`
--
ALTER TABLE `ledger_entries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=239;

--
-- AUTO_INCREMENT for table `login_credential`
--
ALTER TABLE `login_credential`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `parties`
--
ALTER TABLE `parties`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `purchases`
--
ALTER TABLE `purchases`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `purchase_details`
--
ALTER TABLE `purchase_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `sale_details`
--
ALTER TABLE `sale_details`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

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
-- AUTO_INCREMENT for table `stock_movements`
--
ALTER TABLE `stock_movements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `supplier_payments`
--
ALTER TABLE `supplier_payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `warehouses`
--
ALTER TABLE `warehouses`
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
-- Constraints for table `inventory_stocks`
--
ALTER TABLE `inventory_stocks`
  ADD CONSTRAINT `fk_stock_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `ledger_entries`
--
ALTER TABLE `ledger_entries`
  ADD CONSTRAINT `fk_ledger_account` FOREIGN KEY (`account_id`) REFERENCES `chart_of_accounts` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ledger_fiscal` FOREIGN KEY (`fiscal_year_id`) REFERENCES `fiscal_years` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ledger_party` FOREIGN KEY (`party_id`) REFERENCES `parties` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `purchases`
--
ALTER TABLE `purchases`
  ADD CONSTRAINT `fk_purchases_payment_acc` FOREIGN KEY (`payment_account_id`) REFERENCES `chart_of_accounts` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_purchases_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `parties` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `purchase_details`
--
ALTER TABLE `purchase_details`
  ADD CONSTRAINT `fk_pur_details_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pur_details_purchase` FOREIGN KEY (`purchase_id`) REFERENCES `purchases` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pur_details_supplier` FOREIGN KEY (`supplier_id`) REFERENCES `parties` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `fk_sales_broker` FOREIGN KEY (`broker_id`) REFERENCES `parties` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_sales_customer` FOREIGN KEY (`customer_id`) REFERENCES `parties` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_sales_payment_acc` FOREIGN KEY (`payment_account_id`) REFERENCES `chart_of_accounts` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `sale_details`
--
ALTER TABLE `sale_details`
  ADD CONSTRAINT `fk_sale_details_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_sale_details_sale` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `settings`
--
ALTER TABLE `settings`
  ADD CONSTRAINT `fk_settings_cash_acc` FOREIGN KEY (`default_cash_account_id`) REFERENCES `chart_of_accounts` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_settings_fiscal_year` FOREIGN KEY (`active_fiscal_year_id`) REFERENCES `fiscal_years` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `stock_movements`
--
ALTER TABLE `stock_movements`
  ADD CONSTRAINT `fk_stock_mov_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON UPDATE CASCADE;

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
