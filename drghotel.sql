-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 04, 2026 at 08:06 AM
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
-- Database: `drghotel`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `hotel_id` bigint(20) UNSIGNED NOT NULL,
  `guest_id` bigint(20) UNSIGNED NOT NULL,
  `room_id` bigint(20) UNSIGNED NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `total_price` decimal(12,2) NOT NULL,
  `status` enum('pending','confirmed','checked_in','checked_out','cancelled') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `hotel_id`, `guest_id`, `room_id`, `check_in`, `check_out`, `total_price`, `status`, `created_at`, `updated_at`) VALUES
(17, 1, 3, 3, '2026-04-28', '2026-04-29', 550000.00, 'checked_out', '2026-04-28 06:32:34', '2026-05-01 20:39:14'),
(19, 3, 3, 9, '2026-04-28', '2026-04-29', 675000.00, 'confirmed', '2026-04-28 07:03:16', '2026-04-28 07:04:04'),
(20, 1, 5, 3, '2026-05-11', '2026-05-13', 1100000.00, 'confirmed', '2026-05-03 08:00:25', '2026-05-03 08:08:56');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `guests`
--

CREATE TABLE `guests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `otp_code` varchar(6) DEFAULT NULL,
  `otp_expires_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `identity_number` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `photo_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `guests`
--

INSERT INTO `guests` (`id`, `name`, `email`, `email_verified_at`, `otp_code`, `otp_expires_at`, `password`, `phone`, `identity_number`, `address`, `photo_url`, `created_at`, `updated_at`) VALUES
(2, 'Asep', 'asep@gmail.com', NULL, NULL, NULL, '\\$2y\\$12\\$QPfqVEYj/QjVUa9sNN0KdOVKn6ay8mCAgRvHTanN7xkCzCwZ7zdc2', '01909029092', '28838383838383', 'jalan raya tonjong', NULL, NULL, NULL),
(3, 'Padil', 'padil@example.com', NULL, NULL, NULL, '$2y$12$qy0S3P6TNCeF7k2Df0/06evrUtjVl4E7GzO.KDyrMz.h5SmDqGvcy', '08123456789', '1234567890123456', 'Jl. Guest No. 1', 'guest-profiles/h2LnxCvhsKQTePCFMTAMbvIXMnVF7g7XYeOTZM5c.jpg', '2026-04-16 08:18:50', '2026-05-03 06:41:00'),
(4, 'Fadhil Ramadhan', 'fadhilramadhan1404@gmail.com', '2026-05-03 07:20:10', NULL, NULL, '$2y$12$F2dab2tWFyJM2mSSfSE0YOlTO7LVYLCsCw6JR9DazhdvAG5i4AkXG', '70707509544', '1234567890123456', 'jalan karadenan', NULL, '2026-05-03 07:05:14', '2026-05-03 07:20:10'),
(5, 'aditya AGUSSSSSTINNNNNN', 'agustin99@gmail.com', NULL, NULL, NULL, '$2y$12$IeVGOP.RJO1/t3xy86rPgeEfD/nCFOa0Vu5Z3pFEjoJz6zAOj/i/q', '9390923929', '177272717177277731', 'jl.raga-subur no.14 west java', NULL, '2026-05-03 07:59:03', '2026-05-03 07:59:03');

-- --------------------------------------------------------

--
-- Table structure for table `hotels`
--

CREATE TABLE `hotels` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `kota` varchar(255) DEFAULT NULL,
  `alamat` varchar(255) NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hotels`
--

INSERT INTO `hotels` (`id`, `name`, `kota`, `alamat`, `deskripsi`, `created_at`, `updated_at`) VALUES
(1, 'Tangguwijaya Hotel', 'Jakarta Barat', 'Jl.persatuan negara, jakarta Barat', 'kknadkjsnjkjnjkjnknfdn ', NULL, NULL),
(2, 'Pangrango Hotels', 'Semarang', 'jl.pangrango jawa tengah', 'ndjnsnjsdnjnfjknvkjdnfvkjnfnkj', NULL, NULL),
(3, 'Pusaka Raya Hotel', 'Jakarta Barat', 'Jl. Kembangan Raya No.2, RT.5/RW.2, Kembangan Selatan, Kec. Kembangan, Kota Jakarta Barat, Daerah Khusus Ibukota Jakarta 11610', 'Hotel ini menyediakan tempat yang sangat nyaman Dan Kualitas Terbaik', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1),
(3, '2025_04_07_011351_create_hotels_table', 1),
(4, '2026_04_06_065322_create_users_table', 1),
(5, '2026_04_06_065351_create_guests_table', 1),
(6, '2026_04_06_065413_create_room_types_table', 1),
(7, '2026_04_06_065432_create_rooms_table', 1),
(8, '2026_04_06_065446_create_bookings_table', 1),
(9, '2026_04_06_065511_create_restaurant_menus_table', 1),
(10, '2026_04_06_065602_create_restaurant_orders_table', 1),
(11, '2026_04_06_065630_create_restaurant_order_details_table', 1),
(12, '2026_04_06_065718_create_payments_table', 1),
(13, '2026_04_07_021107_create_sessions_table', 1),
(14, '2026_04_08_125611_add_hotel_id_to_room_types_table', 2),
(15, '2026_04_13_065622_add_capacity_to_room_types_table', 3),
(16, '2026_04_13_070253_add_capacity_to_room_types_table', 4),
(17, '2026_04_13_070504_add_adult_child_capacity_to_room_types_table', 5),
(18, '2026_04_16_131028_add_hotel_id_to_orders_table', 6),
(19, '2026_04_16_153147_add_kota_to_hotels_table', 7),
(20, '2026_04_28_134745_create_personal_access_tokens_table', 8),
(21, '2026_05_03_000000_add_otp_to_guests_table', 9);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `booking_id` bigint(20) UNSIGNED DEFAULT NULL,
  `restaurant_order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `payment_method` enum('cash','transfer','credit_card','e-wallet') NOT NULL,
  `status` enum('pending','paid','failed') NOT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `booking_id`, `restaurant_order_id`, `amount`, `payment_method`, `status`, `note`, `created_at`, `updated_at`) VALUES
(12, 19, NULL, 675000.00, 'transfer', 'paid', 'Tagihan Kamar + Restoran', '2026-04-28 07:04:04', '2026-04-28 07:21:06'),
(13, 17, NULL, 550000.00, 'transfer', 'paid', 'Tagihan Kamar + Restoran', '2026-04-30 20:35:14', '2026-04-30 20:51:58'),
(14, 17, 1, 70000.00, 'cash', 'pending', NULL, '2026-05-01 20:28:24', '2026-05-01 20:28:24'),
(15, 20, NULL, 1100000.00, 'cash', 'pending', 'Tagihan Kamar + Restoran', '2026-05-03 08:08:56', '2026-05-03 08:08:56');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` text NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `restaurant_menus`
--

CREATE TABLE `restaurant_menus` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `hotel_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `foto_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `restaurant_menus`
--

INSERT INTO `restaurant_menus` (`id`, `hotel_id`, `name`, `description`, `price`, `foto_url`, `created_at`, `updated_at`) VALUES
(3, 1, 'Nasi Goreng Nusantara', '-', 70000.00, 'storage/uploads/restaurant-menu/1776343278_Nasi-Goreng-telor.jpg', '2026-04-16 05:41:18', '2026-04-16 05:41:18'),
(4, 1, 'Salad Singapore', '-', 120000.00, 'storage/uploads/restaurant-menu/eded4ebe-c0b2-4e61-b79e-b84861463ef1.jpg', '2026-04-16 05:45:28', '2026-04-16 05:45:28');

-- --------------------------------------------------------

--
-- Table structure for table `restaurant_orders`
--

CREATE TABLE `restaurant_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `hotel_id` bigint(20) UNSIGNED DEFAULT NULL,
  `guest_id` bigint(20) UNSIGNED NOT NULL,
  `total_price` decimal(12,2) NOT NULL,
  `status` enum('ordered','paid') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `restaurant_orders`
--

INSERT INTO `restaurant_orders` (`id`, `hotel_id`, `guest_id`, `total_price`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 70000.00, 'ordered', '2026-05-01 20:28:24', '2026-05-01 20:28:24');

-- --------------------------------------------------------

--
-- Table structure for table `restaurant_order_details`
--

CREATE TABLE `restaurant_order_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `restaurant_order_id` bigint(20) UNSIGNED NOT NULL,
  `restaurant_menu_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `restaurant_order_details`
--

INSERT INTO `restaurant_order_details` (`id`, `restaurant_order_id`, `restaurant_menu_id`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 1, 70000.00, '2026-05-01 20:28:24', '2026-05-01 20:28:24');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `hotel_id` bigint(20) UNSIGNED NOT NULL,
  `room_type_id` bigint(20) UNSIGNED NOT NULL,
  `room_number` varchar(255) NOT NULL,
  `status` enum('available','occupied','maintenance') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `hotel_id`, `room_type_id`, `room_number`, `status`, `created_at`, `updated_at`) VALUES
(3, 1, 7, '120', 'occupied', '2026-04-12 21:27:53', '2026-04-22 07:56:36'),
(4, 1, 7, '121', 'occupied', '2026-04-12 21:33:47', '2026-04-22 07:56:36'),
(5, 1, 7, '122', 'occupied', '2026-04-12 21:34:00', '2026-04-22 07:56:36'),
(6, 1, 7, '124', 'maintenance', '2026-04-12 22:26:17', '2026-04-22 07:57:43'),
(7, 2, 6, '121', 'available', '2026-04-12 22:49:34', '2026-04-22 07:56:36'),
(8, 3, 9, '001', 'available', '2026-04-20 07:18:31', '2026-04-22 07:56:36'),
(9, 3, 10, '100', 'occupied', '2026-04-20 07:29:27', '2026-04-22 07:56:36');

-- --------------------------------------------------------

--
-- Table structure for table `room_types`
--

CREATE TABLE `room_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `hotel_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `capacity` int(11) NOT NULL DEFAULT 1,
  `adult_capacity` int(11) NOT NULL DEFAULT 1,
  `child_capacity` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `room_types`
--

INSERT INTO `room_types` (`id`, `hotel_id`, `name`, `description`, `price`, `capacity`, `adult_capacity`, `child_capacity`, `created_at`, `updated_at`) VALUES
(6, 2, 'Exclusive', 'ggguggguuguggggugiug', 4000000.00, 1, 1, 0, '2026-04-08 18:50:56', '2026-04-08 18:50:56'),
(7, 1, 'Economy', 'iijsdijdijdidijidjdjijidjijdisjd', 550000.00, 1, 1, 0, '2026-04-08 19:08:59', '2026-04-08 19:08:59'),
(8, 1, 'Family-care', 'Free Ac, Free Wifi, Free 2-in-1 Mattress ,Bathroom modern', 1200000.00, 1, 3, 2, '2026-04-13 00:11:53', '2026-04-13 00:17:58'),
(9, 3, 'Family-care', 'Free tv,Double bed,wifi', 795000.00, 1, 3, 2, '2026-04-20 07:18:16', '2026-04-20 07:18:16'),
(10, 3, 'Economy', 'jlxjlzjxzjxaJXSJXLJL', 675000.00, 1, 1, 0, '2026-04-20 07:29:10', '2026-04-20 07:29:10');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('hfe97BKBj1ZV44Uv3BfSBq8SBAiEbTyprajgjrPh', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiR2VNOGJnOTBoZEtTSzQ0T2hPMENtUzV6M3Y5Zkg4emVpa2VOUDhMbSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9ndWVzdC9wcm9maWxlL2VkaXQiO31zOjUyOiJsb2dpbl9ndWVzdF81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjM7fQ==', 1777822770),
('ueeSnfvCiGM1WxMJckeU4KiOSCz0Wnw603uwGTUl', 9, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiM3k5ZjJpSU1tdWZRTnVxdTZHNWlsdlNpandCOXF2cnFYNmdwUWNmRSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9tYW5hZ2VyL2Jvb2tpbmdzIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6OTt9', 1777699044),
('wmHBRRfimFidJbpZsNuBtw6KGPEoadfc4mfMsRuc', 9, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSnpYdWFUNHN4UElTSXk2dW9TbmlveHpjTm12cU1EdXdHZEtaQWJXayI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jbGllbnQvbG9naW4iO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo5O30=', 1777820979);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `hotel_id` bigint(20) UNSIGNED NOT NULL,
  `role` enum('admin','manajer') NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `hotel_id`, `role`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(3, 1, 'admin', 'Admin', 'admin@mail.com', NULL, '$2y$12$Sb1NZeX5l2zFJvhVRyVme.iDzWLCE5YO.jlCC7aIeBcbt7uGh/.q6', NULL, NULL, NULL),
(4, 2, 'admin', 'Admin2', 'admin2@mail.com', NULL, '$2y$12$T39505V1oQ9WKWZK.WKNSe6BMWwSZ3KCvSCnwupbYNYxSg7QDF.Km', NULL, NULL, NULL),
(5, 3, 'admin', 'Admin Hotel Pusaka', 'adminpusaka@gmail.com', NULL, '$2y$12$xEJ4R1OzhR56S9b/eUftnOi8AGI5cUuzemdffHfkscnQfH/M1Mb5u', 'Hv4jOGz7QHWAZkadHPko8k53r0ThWhcNadnpAUicRHEoKF8gT6MsRoLxIx4l', NULL, '2026-04-20 07:12:54'),
(9, 1, 'manajer', 'Manager Pusaka', 'manager.pusaka@hotel.com', NULL, '$2y$12$CQh12gAG6nFWFrl4z64B9.XE7Ck5eA753osCxz0zIxPNhhy2M/VLq', NULL, '2026-05-01 20:59:58', '2026-05-01 20:59:58'),
(10, 2, 'manajer', 'Manager Hotel 2', 'manager.hotel2@hotel.com', NULL, '$2y$12$..X/Kd8DDcVcR31FS2sEvee24FSFpJC5ltMV155STHIxtTrVJYqqS', NULL, '2026-05-01 20:59:58', '2026-05-01 20:59:58'),
(11, 3, 'manajer', 'Manager Hotel 3', 'manager.hotel3@hotel.com', NULL, '$2y$12$dAkk/tP1VDAe2gYZURUCuOHJlN0Bs4.UPgkAbL.6m1LeJLaAQHkAG', NULL, '2026-05-01 20:59:59', '2026-05-01 20:59:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bookings_hotel_id_foreign` (`hotel_id`),
  ADD KEY `bookings_guest_id_foreign` (`guest_id`),
  ADD KEY `bookings_room_id_foreign` (`room_id`);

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
-- Indexes for table `guests`
--
ALTER TABLE `guests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hotels`
--
ALTER TABLE `hotels`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_booking_id_foreign` (`booking_id`),
  ADD KEY `payments_restaurant_order_id_foreign` (`restaurant_order_id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `restaurant_menus`
--
ALTER TABLE `restaurant_menus`
  ADD PRIMARY KEY (`id`),
  ADD KEY `restaurant_menus_hotel_id_foreign` (`hotel_id`);

--
-- Indexes for table `restaurant_orders`
--
ALTER TABLE `restaurant_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `restaurant_orders_guest_id_foreign` (`guest_id`),
  ADD KEY `restaurant_orders_hotel_id_foreign` (`hotel_id`);

--
-- Indexes for table `restaurant_order_details`
--
ALTER TABLE `restaurant_order_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `restaurant_order_details_restaurant_order_id_foreign` (`restaurant_order_id`),
  ADD KEY `restaurant_order_details_restaurant_menu_id_foreign` (`restaurant_menu_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rooms_hotel_id_foreign` (`hotel_id`),
  ADD KEY `rooms_room_type_id_foreign` (`room_type_id`);

--
-- Indexes for table `room_types`
--
ALTER TABLE `room_types`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_types_hotel_id_foreign` (`hotel_id`);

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
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_hotel_id_foreign` (`hotel_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `guests`
--
ALTER TABLE `guests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `hotels`
--
ALTER TABLE `hotels`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `restaurant_menus`
--
ALTER TABLE `restaurant_menus`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `restaurant_orders`
--
ALTER TABLE `restaurant_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `restaurant_order_details`
--
ALTER TABLE `restaurant_order_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `room_types`
--
ALTER TABLE `room_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_guest_id_foreign` FOREIGN KEY (`guest_id`) REFERENCES `guests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_hotel_id_foreign` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_restaurant_order_id_foreign` FOREIGN KEY (`restaurant_order_id`) REFERENCES `restaurant_orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `restaurant_menus`
--
ALTER TABLE `restaurant_menus`
  ADD CONSTRAINT `restaurant_menus_hotel_id_foreign` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `restaurant_orders`
--
ALTER TABLE `restaurant_orders`
  ADD CONSTRAINT `restaurant_orders_guest_id_foreign` FOREIGN KEY (`guest_id`) REFERENCES `guests` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `restaurant_orders_hotel_id_foreign` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `restaurant_order_details`
--
ALTER TABLE `restaurant_order_details`
  ADD CONSTRAINT `restaurant_order_details_restaurant_menu_id_foreign` FOREIGN KEY (`restaurant_menu_id`) REFERENCES `restaurant_menus` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `restaurant_order_details_restaurant_order_id_foreign` FOREIGN KEY (`restaurant_order_id`) REFERENCES `restaurant_orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rooms`
--
ALTER TABLE `rooms`
  ADD CONSTRAINT `rooms_hotel_id_foreign` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `rooms_room_type_id_foreign` FOREIGN KEY (`room_type_id`) REFERENCES `room_types` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `room_types`
--
ALTER TABLE `room_types`
  ADD CONSTRAINT `room_types_hotel_id_foreign` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_hotel_id_foreign` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
