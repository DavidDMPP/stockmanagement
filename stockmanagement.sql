-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 26, 2025 at 08:33 AM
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
-- Database: `stockmanagement`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `full_name`, `created_at`, `updated_at`) VALUES
(1, 'test_admin_1756178034', '$2y$10$KUT.hNcoQ7n5kOjZfyoSGuoQwhibHluyYLCnSEAjxTT.O7dvxuEYC', 'Test Admin', '2025-08-26 03:13:54', '2025-08-26 03:13:54'),
(2, 'test_admin_1756178240', '$2y$10$cbc/dpQs3RDyy0LHw7WR5.TM2D1obCW2PwyOrta9nVoafx4z/qqNS', 'Test Admin', '2025-08-26 03:17:20', '2025-08-26 03:17:20'),
(3, 'test_admin_1756178355', '$2y$10$uf9Y6Z28fvhMLmJBAE7qY..qsmiZ81h5osdxb9J9kc8b7Wq.GL9ze', 'Test Admin', '2025-08-26 03:19:15', '2025-08-26 03:19:15'),
(4, 'test_admin_1756178408', '$2y$10$wfhxYWXlOLDVO4.KLVvHReCzGH1Bd7fwxYf.OvYGDdwo4oZ1f0jU.', 'Test Admin', '2025-08-26 03:20:08', '2025-08-26 03:20:08'),
(5, 'test_admin_1756178435', '$2y$10$fwkQnWc2DDXeh/jp/IwAfOxSOaVxdHLUkCWq19hNFm1Ub3N5/QJL.', 'Test Admin', '2025-08-26 03:20:35', '2025-08-26 03:20:35'),
(6, 'test_admin_1756178504', '$2y$10$R5mcEK4hp3Vbgod5IzGwtuas/FURImwldM7eKZPw9S1y2ZTYfybaS', 'Test Admin', '2025-08-26 03:21:44', '2025-08-26 03:21:44'),
(7, 'test_admin_1756178632', '$2y$10$xfHLVuvUQVXmoYSNjwuhOOEvRN3HVU6EP79RPqWiIQMRfSecewGUy', 'Test Admin', '2025-08-26 03:23:52', '2025-08-26 03:23:52'),
(8, 'david', '$2y$10$vjIGK0c1AJpRQDU9vAgAzuDRKeo0kzVrvS9YZxCllRjEWrOOtxcYe', NULL, '2025-08-26 03:30:00', '2025-08-26 03:30:00'),
(9, 'test_admin_1756180534', '$2y$10$48QqlAc4MkvkFhRrTkyzH.cZEOkrdppS4lMIjdzlZbdK6c4ElTB7W', 'Test Admin', '2025-08-26 03:55:34', '2025-08-26 03:55:34');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL,
  `admin_id` int(11) NOT NULL,
  `action` varchar(255) NOT NULL,
  `table_name` varchar(50) DEFAULT NULL,
  `record_id` int(11) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Test Category 1756178034', 'Test category description', '2025-08-26 03:13:54'),
(2, 'Test Category 1756178240', 'Test category description', '2025-08-26 03:17:20'),
(3, 'Test Category 1756178355', 'Test category description', '2025-08-26 03:19:15'),
(4, 'Test Category 1756178408', 'Test category description', '2025-08-26 03:20:08'),
(5, 'Test Category 1756178435', 'Test category description', '2025-08-26 03:20:35'),
(6, 'Test Category 1756178504', 'Test category description', '2025-08-26 03:21:44'),
(7, 'Test Category 1756178632', 'Test category description', '2025-08-26 03:23:52'),
(8, 'kertas', 'semua kertas', '2025-08-26 03:30:30'),
(9, 'Test Category 1756180534', 'Test category description', '2025-08-26 03:55:34');

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `name`, `description`, `created_at`) VALUES
(1, 'Test Location 1756178034', 'Test location description', '2025-08-26 03:13:54'),
(2, 'Test Location 1756178240', 'Test location description', '2025-08-26 03:17:20'),
(3, 'Test Location 1756178355', 'Test location description', '2025-08-26 03:19:15'),
(4, 'Test Location 1756178408', 'Test location description', '2025-08-26 03:20:08'),
(5, 'Test Location 1756178435', 'Test location description', '2025-08-26 03:20:35'),
(6, 'Test Location 1756178504', 'Test location description', '2025-08-26 03:21:44'),
(7, 'Test Location 1756178632', 'Test location description', '2025-08-26 03:23:52'),
(8, 'sonpak', 'sonopakis', '2025-08-26 03:31:34'),
(9, 'Test Location 1756180534', 'Test location description', '2025-08-26 03:55:34');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category_id` int(11) NOT NULL,
  `unit_id` int(11) NOT NULL,
  `supplier_id` int(11) NOT NULL,
  `min_stock` int(11) DEFAULT 0,
  `max_stock` int(11) DEFAULT 0,
  `lead_time` int(11) DEFAULT 0 COMMENT 'Dalam hari',
  `usage_avg` float DEFAULT 0 COMMENT 'Rata-rata pemakaian harian',
  `last_calculated` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `code`, `name`, `category_id`, `unit_id`, `supplier_id`, `min_stock`, `max_stock`, `lead_time`, `usage_avg`, `last_calculated`, `created_at`, `updated_at`) VALUES
(1, 'TP178408', 'Test Product 1756178408', 1, 1, 1, 0, 100, 0, 0, NULL, '2025-08-26 03:20:08', '2025-08-26 03:20:08'),
(2, 'TP178435', 'Test Product 1756178435', 1, 1, 1, 0, 100, 0, 0, NULL, '2025-08-26 03:20:35', '2025-08-26 03:20:35'),
(3, 'TP178504', 'Test Product 1756178504', 1, 1, 1, 0, 100, 0, 0, NULL, '2025-08-26 03:21:44', '2025-08-26 03:21:44'),
(4, 'TP178632', 'Test Product 1756178632', 1, 1, 1, 0, 100, 0, 0, NULL, '2025-08-26 03:23:52', '2025-08-26 03:23:52'),
(5, '0K1', 'Kertas Gardep', 8, 8, 7, 10, 100, 0, 0, NULL, '2025-08-26 03:33:03', '2025-08-26 03:33:03'),
(6, 'TP180534', 'Test Product 1756180534', 8, 8, 7, 0, 100, 0, 0, NULL, '2025-08-26 03:55:34', '2025-08-26 03:55:34');

-- --------------------------------------------------------

--
-- Table structure for table `product_locations`
--

CREATE TABLE `product_locations` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `location_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `product_locations`
--

INSERT INTO `product_locations` (`id`, `product_id`, `location_id`, `quantity`, `created_at`, `updated_at`) VALUES
(1, 5, 8, 8, '2025-08-26 04:43:37', '2025-08-26 04:43:37');

-- --------------------------------------------------------

--
-- Table structure for table `stock_alerts`
--

CREATE TABLE `stock_alerts` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `location_id` int(11) NOT NULL,
  `alert_type` enum('low_stock','out_of_stock','reorder_needed','expired') NOT NULL,
  `message` text NOT NULL,
  `threshold_value` decimal(10,2) DEFAULT NULL,
  `current_value` decimal(10,2) DEFAULT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `is_resolved` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `resolved_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `stock_forecasts`
--

CREATE TABLE `stock_forecasts` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `location_id` int(11) NOT NULL,
  `current_stock` decimal(10,2) NOT NULL,
  `usage_average` decimal(10,2) NOT NULL DEFAULT 0.00,
  `forecast_period` int(11) NOT NULL DEFAULT 30,
  `predicted_usage` decimal(10,2) NOT NULL DEFAULT 0.00,
  `reorder_point` decimal(10,2) NOT NULL DEFAULT 0.00,
  `reorder_quantity` decimal(10,2) NOT NULL DEFAULT 0.00,
  `lead_time` int(11) NOT NULL DEFAULT 7,
  `status` enum('sufficient','low','need_reorder','critical') NOT NULL DEFAULT 'sufficient',
  `forecast_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL,
  `code` varchar(20) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` text DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `code`, `name`, `address`, `phone`, `email`, `created_at`) VALUES
(1, 'SUP178240', 'Test Supplier 1756178240', 'Test Address', '081234567890', 'supplier1756178240@example.com', '2025-08-26 03:17:20'),
(2, 'SUP178355', 'Test Supplier 1756178355', 'Test Address', '081234567890', 'supplier1756178355@example.com', '2025-08-26 03:19:15'),
(3, 'SUP178408', 'Test Supplier 1756178408', 'Test Address', '081234567890', 'supplier1756178408@example.com', '2025-08-26 03:20:08'),
(4, 'SUP178435', 'Test Supplier 1756178435', 'Test Address', '081234567890', 'supplier1756178435@example.com', '2025-08-26 03:20:35'),
(5, 'SUP178504', 'Test Supplier 1756178504', 'Test Address', '081234567890', 'supplier1756178504@example.com', '2025-08-26 03:21:44'),
(6, 'SUP178632', 'Test Supplier 1756178632', 'Test Address', '081234567890', 'supplier1756178632@example.com', '2025-08-26 03:23:52'),
(7, 'DGD01', 'DGD', 'sonpak', '000000000000', 'DGD@dagadu.co.id', '2025-08-26 03:31:12'),
(8, 'SUP180534', 'Test Supplier 1756180534', 'Test Address', '081234567890', 'supplier1756180534@example.com', '2025-08-26 03:55:34');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `transaction_date` date NOT NULL,
  `product_id` int(11) NOT NULL,
  `location_id` int(11) NOT NULL,
  `type` enum('in','out','initial') NOT NULL,
  `quantity` int(11) NOT NULL,
  `reference_code` varchar(100) DEFAULT NULL COMMENT 'No PO, No Surat Jalan, dll',
  `note` text DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `transaction_date`, `product_id`, `location_id`, `type`, `quantity`, `reference_code`, `note`, `created_by`, `created_at`) VALUES
(1, '2025-08-26', 5, 8, 'in', 5, NULL, 'kertas gardep', 1, '2025-08-26 03:50:50'),
(2, '2025-08-26', 5, 8, 'in', 3, NULL, NULL, 1, '2025-08-26 04:15:12');

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `id` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `symbol` varchar(10) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`id`, `name`, `symbol`, `created_at`) VALUES
(1, 'Test Unit 1756178034', 'TU034', '2025-08-26 03:13:54'),
(2, 'Test Unit 1756178240', 'TU240', '2025-08-26 03:17:20'),
(3, 'Test Unit 1756178355', 'TU355', '2025-08-26 03:19:15'),
(4, 'Test Unit 1756178408', 'TU408', '2025-08-26 03:20:08'),
(5, 'Test Unit 1756178435', 'TU435', '2025-08-26 03:20:35'),
(6, 'Test Unit 1756178504', 'TU504', '2025-08-26 03:21:44'),
(7, 'Test Unit 1756178632', 'TU632', '2025-08-26 03:23:52'),
(8, 'pcs', 'pcs', '2025-08-26 03:31:24'),
(9, 'Test Unit 1756180534', 'TU534', '2025-08-26 03:55:34');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `unit_id` (`unit_id`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `product_locations`
--
ALTER TABLE `product_locations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_product_location` (`product_id`,`location_id`),
  ADD KEY `location_id` (`location_id`);

--
-- Indexes for table `stock_alerts`
--
ALTER TABLE `stock_alerts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `location_id` (`location_id`),
  ADD KEY `idx_product_location` (`product_id`,`location_id`),
  ADD KEY `idx_alert_type` (`alert_type`),
  ADD KEY `idx_is_read` (`is_read`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `stock_forecasts`
--
ALTER TABLE `stock_forecasts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_forecast` (`product_id`,`location_id`,`forecast_date`),
  ADD KEY `location_id` (`location_id`),
  ADD KEY `idx_product_location` (`product_id`,`location_id`),
  ADD KEY `idx_forecast_date` (`forecast_date`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `location_id` (`location_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `product_locations`
--
ALTER TABLE `product_locations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `stock_alerts`
--
ALTER TABLE `stock_alerts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stock_forecasts`
--
ALTER TABLE `stock_forecasts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`admin_id`) REFERENCES `admins` (`id`);

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`),
  ADD CONSTRAINT `products_ibfk_3` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`);

--
-- Constraints for table `product_locations`
--
ALTER TABLE `product_locations`
  ADD CONSTRAINT `product_locations_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `product_locations_ibfk_2` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`);

--
-- Constraints for table `stock_alerts`
--
ALTER TABLE `stock_alerts`
  ADD CONSTRAINT `stock_alerts_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stock_alerts_ibfk_2` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `stock_forecasts`
--
ALTER TABLE `stock_forecasts`
  ADD CONSTRAINT `stock_forecasts_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `stock_forecasts_ibfk_2` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `transactions_ibfk_2` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`),
  ADD CONSTRAINT `transactions_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `admins` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
