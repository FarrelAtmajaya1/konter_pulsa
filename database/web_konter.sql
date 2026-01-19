-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 19, 2026 at 06:16 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `web_konter`
--
CREATE DATABASE IF NOT EXISTS `web_konter` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci;
USE `web_konter`;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `konter_electricity_transactions`
--

DROP TABLE IF EXISTS `konter_electricity_transactions`;
CREATE TABLE `konter_electricity_transactions` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `customer_id` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `meter_number` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('prabayar','pascabayar') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nominal` int NOT NULL,
  `admin_fee` int NOT NULL,
  `total_amount` int NOT NULL,
  `status` enum('success','pending','failed') COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pln_ref_id` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `konter_electricity_transactions`
--

INSERT INTO `konter_electricity_transactions` (`id`, `user_id`, `customer_id`, `meter_number`, `type`, `nominal`, `admin_fee`, `total_amount`, `status`, `transaction_code`, `token`, `pln_ref_id`, `created_at`, `updated_at`) VALUES
(1, 2, 'CUST001', '1234567890', 'prabayar', 50000, 3000, 53000, 'success', 'TRX-PLN-20251231-S001', 'TOKENDEMO1234567890', 'PLN-DEMO1234', '2025-12-30 19:04:09', '2025-12-30 19:04:09'),
(2, 2, 'CUST002', '0987654321', 'pascabayar', 75000, 3000, 78000, 'success', 'TRX-PLN-20251231-P001', NULL, 'PLN-Y8WIYSMX', '2025-12-30 19:04:09', '2025-12-30 21:30:40'),
(3, 2, 'CUST003', '1112223334', 'prabayar', 20000, 3000, 23000, 'success', 'TRX-PLN-20251231-F001', 'MJDBEJ7YIWBWL3YCR14T', 'PLN-BFWVQFXE', '2025-12-30 19:04:09', '2025-12-30 21:31:51'),
(4, 2, 'CST251231N8QA', '95868688948594', 'prabayar', 200000, 3000, 203000, 'success', 'TRX-PLN-20251231-EFO0T', 'R3VSFLKSSBLFDLPJOFM0', 'PLN-U7NRGXHP', '2025-12-30 22:21:38', '2025-12-31 01:50:34'),
(5, 2, 'CST251231BKU9', '945843578435', 'prabayar', 100000, 3000, 103000, 'success', 'TRX-PLN-20251231-0DYE9', 'DTUYVF1R6PIV3YM5RACV', 'PLN-WTRZOLYH', '2025-12-31 01:53:41', '2025-12-31 01:53:55');

-- --------------------------------------------------------

--
-- Table structure for table `konter_e_wallet_transactions`
--

DROP TABLE IF EXISTS `konter_e_wallet_transactions`;
CREATE TABLE `konter_e_wallet_transactions` (
  `id` bigint UNSIGNED NOT NULL,
  `transaction_id` bigint UNSIGNED NOT NULL,
  `provider_id` bigint UNSIGNED NOT NULL,
  `recipient` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` int NOT NULL,
  `status` enum('success','pending','failed') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `konter_e_wallet_transactions`
--

INSERT INTO `konter_e_wallet_transactions` (`id`, `transaction_id`, `provider_id`, `recipient`, `amount`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, 3, 'Reza Ghiyats Fikri', 103000, 'success', '2025-12-30 20:30:07', '2025-12-31 01:50:20'),
(2, 6, 3, 'Reza', 103000, 'success', '2025-12-31 01:54:33', '2025-12-31 01:54:42');

-- --------------------------------------------------------

--
-- Table structure for table `konter_products`
--

DROP TABLE IF EXISTS `konter_products`;
CREATE TABLE `konter_products` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('pulsa','data','e_wallet') COLLATE utf8mb4_unicode_ci NOT NULL,
  `provider_id` bigint UNSIGNED NOT NULL,
  `nominal` int NOT NULL,
  `price` int NOT NULL,
  `modal` int NOT NULL,
  `stock` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `konter_products`
--

INSERT INTO `konter_products` (`id`, `name`, `type`, `provider_id`, `nominal`, `price`, `modal`, `stock`, `created_at`, `updated_at`) VALUES
(1, 'Pulsa Telkomsel 10K', 'pulsa', 1, 10000, 12000, 11000, 16, '2025-12-30 19:04:09', '2026-01-18 20:31:57'),
(2, 'Pulsa XL 25K', 'pulsa', 2, 25000, 27000, 26000, 10, '2025-12-30 19:04:09', '2025-12-30 19:04:09'),
(3, 'Dana 100K', 'e_wallet', 3, 100000, 103000, 97000, 7, '2025-12-30 20:29:01', '2025-12-31 01:54:42');

-- --------------------------------------------------------

--
-- Table structure for table `konter_providers`
--

DROP TABLE IF EXISTS `konter_providers`;
CREATE TABLE `konter_providers` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` enum('pulsa','data','e_wallet') COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `konter_providers`
--

INSERT INTO `konter_providers` (`id`, `name`, `type`, `created_at`, `updated_at`) VALUES
(1, 'Telkomsel', 'pulsa', '2025-12-30 19:04:09', '2025-12-30 19:04:09'),
(2, 'XL', 'pulsa', '2025-12-30 19:04:09', '2025-12-30 19:04:09'),
(3, 'DANA', 'e_wallet', '2025-12-30 19:04:09', '2025-12-30 19:04:09'),
(4, 'XL', 'data', '2025-12-30 22:28:58', '2025-12-30 22:28:58'),
(7, 'ShopeePay', 'e_wallet', '2025-12-31 01:47:30', '2025-12-31 01:47:30');

-- --------------------------------------------------------

--
-- Table structure for table `konter_transactions`
--

DROP TABLE IF EXISTS `konter_transactions`;
CREATE TABLE `konter_transactions` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `customer_phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `amount` int NOT NULL,
  `status` enum('success','pending','failed') COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `konter_transactions`
--

INSERT INTO `konter_transactions` (`id`, `user_id`, `product_id`, `customer_phone`, `amount`, `status`, `transaction_code`, `created_at`, `updated_at`) VALUES
(1, 2, 1, '081234567890', 12000, 'success', 'TRX-PULSA-20251231-S001', '2025-12-30 19:04:09', '2025-12-30 19:04:09'),
(2, 2, 2, '089876543210', 27000, 'failed', 'TRX-PULSA-20251231-P001', '2025-12-30 19:04:09', '2025-12-31 01:52:26'),
(3, 2, 1, '082200011122', 12000, 'success', 'TRX-PULSA-20251231-F001', '2025-12-30 19:04:09', '2025-12-31 01:50:03'),
(4, 2, 3, '085815997598', 103000, 'success', 'TRX-EWALLET-20251231-CTLRM', '2025-12-30 20:30:07', '2025-12-31 01:50:20'),
(5, 2, 1, '0774564375', 12000, 'success', 'TRX-PULSA-20251231-K9NM48', '2025-12-31 01:53:05', '2025-12-31 01:53:12'),
(6, 2, 3, '0774564375', 103000, 'success', 'TRX-EWALLET-20251231-B8GXC', '2025-12-31 01:54:33', '2025-12-31 01:54:42'),
(7, 2, 1, '0774564375', 12000, 'success', 'TRX-PULSA-20260119-NLO1ZA', '2026-01-18 20:31:52', '2026-01-18 20:31:57');

-- --------------------------------------------------------

--
-- Table structure for table `konter_wallets`
--

DROP TABLE IF EXISTS `konter_wallets`;
CREATE TABLE `konter_wallets` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `balance` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `konter_wallets`
--

INSERT INTO `konter_wallets` (`id`, `user_id`, `balance`, `created_at`, `updated_at`) VALUES
(1, 1, 0, '2025-12-30 19:04:09', '2025-12-30 19:04:09'),
(2, 2, 0, '2025-12-30 19:04:09', '2025-12-30 19:04:09'),
(3, 3, 0, '2025-12-30 19:26:30', '2025-12-30 19:26:30');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_12_30_132646_create_konter_wallets_table', 1),
(5, '2025_12_30_132647_create_konter_providers_table', 1),
(6, '2025_12_30_132648_create_konter_products_table', 1),
(7, '2025_12_30_132648_create_konter_transactions_table', 1),
(8, '2025_12_30_132649_create_konter_e_wallet_transactions_table', 1),
(9, '2025_12_30_132650_create_konter_electricity_transactions_table', 1),
(10, '2025_12_31_072316_update_konter_user_fks_set_null', 2);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('GKmH4hNlDkeAmA2drqk2Of8i9gEV8Fi6aXKFZyZK', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSFFJWEdZd0xzQXZwbVNuYU02d1ZLaG93SkVRdWxwZU9zTU1naVZZTSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi90cmFuc2Frc2kvcHVsc2EiO3M6NToicm91dGUiO3M6MjE6ImFkbWluLnRyeC5wdWxzYS5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1768801227),
('RxDZtvLnn0tzuvkQXVJT67HH8PcO5abd82tLZPfO', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36 Edg/143.0.0.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiNlpMbG91Z3FIYVNKNUxHYVVMb09wcU9wOU05ZTBrb2tTaU5MRWVmQSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDM6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9rYXNpci90cmFuc2Frc2kvcHVsc2EiO3M6NToicm91dGUiO3M6MjE6Imthc2lyLnRyeC5wdWxzYS5pbmRleCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjI7fQ==', 1768797808);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','kasir') COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `role`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Konter', 'admin@konter.test', 'admin', NULL, '$2y$12$ImVGJe9xZX875.DtNDu7SOUY67rzeLHGLM7CLSlKWnE8ZWsr17IM2', NULL, '2025-12-30 19:04:08', '2025-12-30 19:04:08'),
(2, 'Andi Jaya', 'kasir@konter.test', 'kasir', NULL, '$2y$12$h/DEw9QIz0FHss64SxnxAufCaqBXq0Htz46.ejWAN.XLnxQUwZLCO', NULL, '2025-12-30 19:04:09', '2025-12-30 21:59:59'),
(3, 'Rani Kusumas', 'kasir1@konter.test', 'kasir', NULL, '$2y$12$5aP3OSQHNK7kWWgQzKIk3eejblfX31UmitlrJgWPG6XtLn6Ej2Kai', NULL, '2025-12-30 19:26:30', '2025-12-31 00:08:57');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `konter_electricity_transactions`
--
ALTER TABLE `konter_electricity_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `konter_electricity_transactions_transaction_code_unique` (`transaction_code`),
  ADD KEY `konter_electricity_transactions_user_id_foreign` (`user_id`);

--
-- Indexes for table `konter_e_wallet_transactions`
--
ALTER TABLE `konter_e_wallet_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `konter_e_wallet_transactions_transaction_id_foreign` (`transaction_id`),
  ADD KEY `konter_e_wallet_transactions_provider_id_foreign` (`provider_id`);

--
-- Indexes for table `konter_products`
--
ALTER TABLE `konter_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `konter_products_provider_id_foreign` (`provider_id`);

--
-- Indexes for table `konter_providers`
--
ALTER TABLE `konter_providers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `konter_transactions`
--
ALTER TABLE `konter_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `konter_transactions_transaction_code_unique` (`transaction_code`),
  ADD KEY `konter_transactions_product_id_foreign` (`product_id`),
  ADD KEY `konter_transactions_user_id_foreign` (`user_id`);

--
-- Indexes for table `konter_wallets`
--
ALTER TABLE `konter_wallets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `konter_wallets_user_id_foreign` (`user_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `konter_electricity_transactions`
--
ALTER TABLE `konter_electricity_transactions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `konter_e_wallet_transactions`
--
ALTER TABLE `konter_e_wallet_transactions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `konter_products`
--
ALTER TABLE `konter_products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `konter_providers`
--
ALTER TABLE `konter_providers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `konter_transactions`
--
ALTER TABLE `konter_transactions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `konter_wallets`
--
ALTER TABLE `konter_wallets`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `konter_electricity_transactions`
--
ALTER TABLE `konter_electricity_transactions`
  ADD CONSTRAINT `konter_electricity_transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `konter_e_wallet_transactions`
--
ALTER TABLE `konter_e_wallet_transactions`
  ADD CONSTRAINT `konter_e_wallet_transactions_provider_id_foreign` FOREIGN KEY (`provider_id`) REFERENCES `konter_providers` (`id`),
  ADD CONSTRAINT `konter_e_wallet_transactions_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `konter_transactions` (`id`);

--
-- Constraints for table `konter_products`
--
ALTER TABLE `konter_products`
  ADD CONSTRAINT `konter_products_provider_id_foreign` FOREIGN KEY (`provider_id`) REFERENCES `konter_providers` (`id`);

--
-- Constraints for table `konter_transactions`
--
ALTER TABLE `konter_transactions`
  ADD CONSTRAINT `konter_transactions_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `konter_products` (`id`),
  ADD CONSTRAINT `konter_transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `konter_wallets`
--
ALTER TABLE `konter_wallets`
  ADD CONSTRAINT `konter_wallets_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
