-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 20, 2026 at 04:39 AM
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
-- Database: `mapiklas`
--

-- --------------------------------------------------------

--
-- Table structure for table `alats`
--

CREATE TABLE `alats` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_alat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `alats`
--

INSERT INTO `alats` (`id`, `nama_alat`, `jumlah`, `created_at`, `updated_at`) VALUES
(1, 'Sapu', 10, '2026-01-08 08:33:46', '2026-01-08 08:33:46'),
(2, 'pel', 2, '2026-01-08 08:53:04', '2026-01-08 08:53:04'),
(3, 'cling', 10, '2026-01-18 22:38:17', '2026-01-18 22:38:17'),
(4, 'penghapus papan', 3, '2026-01-18 22:38:45', '2026-01-18 22:38:45'),
(5, 'serok sampah', 4, '2026-01-18 22:39:45', '2026-01-18 22:39:45');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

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
-- Table structure for table `haris`
--

CREATE TABLE `haris` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_hari` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `haris`
--

INSERT INTO `haris` (`id`, `nama_hari`, `created_at`, `updated_at`) VALUES
(1, 'Senin', NULL, NULL),
(2, 'Selasa', NULL, NULL),
(3, 'Rabu', NULL, NULL),
(4, 'Kamis', NULL, NULL),
(5, 'Jumat', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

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
-- Table structure for table `migrations`
--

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
(4, '2025_12_11_051419_create_siswas_table', 1),
(5, '2025_12_11_051549_create_haris_table', 1),
(6, '2025_12_11_051715_create_jadwalpikets_table', 1),
(7, '2025_12_11_051746_create_alats_table', 1),
(8, '2026_01_08_130842_create_pekerjaans_table', 1),
(9, '2026_01_08_130900_update_schema_for_siswas_and_pikets', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pekerjaans`
--

CREATE TABLE `pekerjaans` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_pekerjaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pekerjaans`
--

INSERT INTO `pekerjaans` (`id`, `nama_pekerjaan`, `created_at`, `updated_at`) VALUES
(1, 'Piket MBG', NULL, NULL),
(2, 'Piket Buang Sampah', NULL, NULL),
(3, 'Piket Kelas', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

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
('ejrqZipZ96vNmNlMQJIueUoOFEO3HPS2R2tigh6T', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiZ3YyRWFXcmQ4amVNVmNFRjU3VmZTRXBldWd3MDJXWDhBREhxY1hGbiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zaXN3YSI7czo1OiJyb3V0ZSI7czoxMToic2lzd2EuaW5kZXgiO31zOjM6InVybCI7YTowOnt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTt9', 1768807574);

-- --------------------------------------------------------

--
-- Table structure for table `siswas`
--

CREATE TABLE `siswas` (
  `id` bigint UNSIGNED NOT NULL,
  `nis` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kelas` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `hari_id` bigint UNSIGNED DEFAULT NULL,
  `pekerjaan_id` bigint UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `siswas`
--

INSERT INTO `siswas` (`id`, `nis`, `nama`, `kelas`, `user_id`, `created_at`, `updated_at`, `hari_id`, `pekerjaan_id`) VALUES
(1, '001', 'Andi Wijaya', '10A', 2, '2026-01-08 08:33:46', '2026-01-19 00:13:14', 1, 2),
(2, '111111111', 'putri', 'rpl 3', 3, '2026-01-08 08:52:24', '2026-01-18 20:47:50', 3, 2),
(3, '00234', 'VIRA GITA AYU CAHYANI', 'XII RPL 3', 4, '2026-01-18 22:34:57', '2026-01-19 00:11:59', 3, 2),
(4, '00457', 'shafira agustina', 'XII RPL 1', 5, '2026-01-18 22:36:07', '2026-01-19 00:16:48', 3, 1),
(5, '00789', 'Helmi Savitri', 'XII RPL 2', 6, '2026-01-18 22:37:11', '2026-01-19 00:12:52', 5, 3),
(6, '12345', 'theodora liana', 'XII RPL 1', 7, '2026-01-18 23:17:40', '2026-01-19 00:13:33', 2, 1),
(7, '08764', 'yunia nur', 'XII RPL 3', 8, '2026-01-18 23:18:21', '2026-01-19 00:13:54', 3, 3),
(8, '345697', 'ika arum', 'XII RPL 2', 9, '2026-01-18 23:18:59', '2026-01-19 00:14:45', 4, 3),
(9, '07583', 'rena dwi', 'XII RPL 3', 10, '2026-01-18 23:19:42', '2026-01-19 00:15:07', 5, 1),
(10, '36857', 'anis eka', 'XII RPL 1', 11, '2026-01-18 23:20:29', '2026-01-19 00:15:47', 1, 3),
(11, '247878', 'adellia', 'XII RPL 3', 12, '2026-01-19 00:18:19', '2026-01-19 00:21:13', 2, 2),
(12, '2736746', 'navillatuz', 'XII RPL 1', 13, '2026-01-19 00:19:03', '2026-01-19 00:22:21', 1, 3),
(13, '82787387', 'chelsea avril', 'XII RPL 2', 14, '2026-01-19 00:19:57', '2026-01-19 00:23:26', 4, 2),
(14, '76187763', 'avisa aswa', 'XII RPL 2', 15, '2026-01-19 00:20:35', '2026-01-19 00:20:35', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin@example.test', NULL, '$2y$12$EegLjAxjKUkPr7pMt2QFJeRSKdLReVwiwNK0b256r/Fgs4J6qKN4C', NULL, 'admin', '2026-01-08 08:33:45', '2026-01-08 08:33:45'),
(2, 'Siswa User', 'siswa@example.test', NULL, '$2y$12$Pr9NopYU0Vh4IPb/I5q5.uFD70HDiW1tCJpgvMSGsi5ZQUB9X189u', NULL, 'user', '2026-01-08 08:33:45', '2026-01-08 08:33:45'),
(3, 'putri', 'putri@gmail.com', NULL, '$2y$12$8AGtf97xsVoOEOp3xdVZ1O0GgHfLvxfbkmHCmY1iJ7YC18no4HXFO', NULL, 'user', '2026-01-08 08:52:24', '2026-01-08 08:52:24'),
(4, 'VIRA GITA AYU CAHYANI', 'vir@gmail.com', NULL, '$2y$12$GwPJdiTlWjpjtUUwTzQjQemfa7ACgA4M/O0KjNHm0r4BaFbOt89bW', NULL, 'user', '2026-01-18 22:34:57', '2026-01-18 22:34:57'),
(5, 'shafira agustina', 'shaffir@gmail.com', NULL, '$2y$12$.6CjhOarsFiGTYRFxE/QnewRoawN9fw0J/gfIiPkgAxwJwiKv2WFa', NULL, 'user', '2026-01-18 22:36:07', '2026-01-18 22:36:07'),
(6, 'Helmi Savitri', 'mimi@gmail.com', NULL, '$2y$12$kg3uS0Otc19vVXnYr5FzL.WBbEytjDREWCZAAEE.TCFjWdU3RYTku', NULL, 'user', '2026-01-18 22:37:10', '2026-01-18 22:37:10'),
(7, 'theodora liana', 'liana@gmail.com', NULL, '$2y$12$PmLvzyIHa0xt3b6vatAA.eKeoC4uDncUrljQOuxZEWGdqDg24x2Ga', NULL, 'user', '2026-01-18 23:17:40', '2026-01-18 23:17:40'),
(8, 'yunia nur', 'yuyun@gmail.com', NULL, '$2y$12$8L.xBKZXd9rXIcEms4yfOOKEz.1dnlAHAj/fXu3PUPlaDX9KZFqI.', NULL, 'user', '2026-01-18 23:18:21', '2026-01-18 23:18:21'),
(9, 'ika arum', 'ika@gmailcom', NULL, '$2y$12$TEfzcYFrh9Ir04tXDU1JLud3ag2pIIOf6bVoyK26A.O5jD9tpap3.', NULL, 'user', '2026-01-18 23:18:59', '2026-01-18 23:18:59'),
(10, 'rena dwi', 'rena@gmail.com', NULL, '$2y$12$Y1K1KfDW30X8sywLcEG3m.G.GaJ1V5edY6FMqfbb/j/iJa3sRNaTa', NULL, 'user', '2026-01-18 23:19:42', '2026-01-18 23:19:42'),
(11, 'anis eka', 'ekas@gmail.com', NULL, '$2y$12$F.v1He67JyJfVCZnGzlJEOYDaJBXht6mnJeM1gq4sw7Jli6AklYcS', NULL, 'user', '2026-01-18 23:20:29', '2026-01-18 23:20:29'),
(12, 'adellia', 'adel@gmail.com', NULL, '$2y$12$oRLfARKNdBMDKOdcnomya.WJD0tUpAR./Kd9i.LEUSkRwHxn/W8lu', NULL, 'user', '2026-01-19 00:18:19', '2026-01-19 00:18:19'),
(13, 'navillatuz', 'zahra@gmail.com', NULL, '$2y$12$iKEOfHXQLqEuAm43h1F28.RrnP5qP/utP.hO7s9YQJiKWx1bH3Xpu', NULL, 'user', '2026-01-19 00:19:03', '2026-01-19 00:19:03'),
(14, 'chelsea avril', 'avril@gmail.com', NULL, '$2y$12$5ygilsb0Jpd/Udk4EOYrOOpOzOA.riTMJRMSHygwUZXQLVrEMZryi', NULL, 'user', '2026-01-19 00:19:57', '2026-01-19 00:19:57'),
(15, 'avisa aswa', 'avisa@gmail.com', NULL, '$2y$12$3OMIWhmdXsq.lJdhSxSZ5uw.WzUE47YgmeD1dZb3MnZgw1oR4xaoW', NULL, 'user', '2026-01-19 00:20:35', '2026-01-19 00:20:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alats`
--
ALTER TABLE `alats`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alats_nama_alat_unique` (`nama_alat`);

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
-- Indexes for table `haris`
--
ALTER TABLE `haris`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `haris_nama_hari_unique` (`nama_hari`);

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
-- Indexes for table `pekerjaans`
--
ALTER TABLE `pekerjaans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `siswas`
--
ALTER TABLE `siswas`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `siswas_nis_unique` (`nis`),
  ADD KEY `siswas_user_id_foreign` (`user_id`),
  ADD KEY `siswas_hari_id_foreign` (`hari_id`),
  ADD KEY `siswas_pekerjaan_id_foreign` (`pekerjaan_id`);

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
-- AUTO_INCREMENT for table `alats`
--
ALTER TABLE `alats`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `haris`
--
ALTER TABLE `haris`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pekerjaans`
--
ALTER TABLE `pekerjaans`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `siswas`
--
ALTER TABLE `siswas`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `siswas`
--
ALTER TABLE `siswas`
  ADD CONSTRAINT `siswas_hari_id_foreign` FOREIGN KEY (`hari_id`) REFERENCES `haris` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `siswas_pekerjaan_id_foreign` FOREIGN KEY (`pekerjaan_id`) REFERENCES `pekerjaans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `siswas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
