-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 03, 2026 at 07:01 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `asrama`
--

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE `activities` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `activity_date` date NOT NULL,
  `week_start` date NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `duration_minutes` smallint UNSIGNED NOT NULL DEFAULT '0',
  `points` smallint UNSIGNED NOT NULL DEFAULT '1',
  `created_by` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `activity_participants`
--

CREATE TABLE `activity_participants` (
  `id` bigint UNSIGNED NOT NULL,
  `activity_id` bigint UNSIGNED NOT NULL,
  `resident_id` bigint UNSIGNED NOT NULL,
  `status` enum('terjadwal','hadir','izin','alpa') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'terjadwal',
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recorded_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `duty_schedules`
--

CREATE TABLE `duty_schedules` (
  `id` bigint UNSIGNED NOT NULL,
  `resident_id` bigint UNSIGNED NOT NULL,
  `duty_task_id` bigint UNSIGNED NOT NULL,
  `duty_date` date NOT NULL,
  `status` enum('dijadwalkan','selesai','terlewat') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'dijadwalkan',
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `duty_tasks`
--

CREATE TABLE `duty_tasks` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `duty_tasks`
--

INSERT INTO `duty_tasks` (`id`, `name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Menyapu & mengepel lantai', NULL, 1, '2026-11-27 00:35:05', '2026-11-27 00:35:05'),
(2, 'Membersihkan kamar mandi', NULL, 1, '2026-11-27 00:35:05', '2026-11-27 00:35:05'),
(3, 'Membuang sampah', NULL, 1, '2026-11-27 00:35:05', '2026-11-27 00:35:05'),
(4, 'Merapikan musholla', NULL, 1, '2026-11-27 00:35:05', '2026-11-27 00:35:05'),
(5, 'Membersihkan dapur / ruang makan', NULL, 1, '2026-11-27 00:35:05', '2026-11-27 00:35:05');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `habits`
--

CREATE TABLE `habits` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` enum('boolean','count') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'boolean',
  `unit` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `max_value` decimal(6,2) DEFAULT NULL,
  `sort_order` smallint UNSIGNED NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `habits`
--

INSERT INTO `habits` (`id`, `name`, `description`, `type`, `unit`, `max_value`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Sholat Jama\'ah/di Masjid', NULL, 'count', 'kali', 5.00, 1, 1, '2026-11-27 00:35:05', '2026-11-27 00:35:05'),
(2, 'Dzikir Pagi/Petang', NULL, 'boolean', NULL, NULL, 2, 1, '2026-11-27 00:35:05', '2026-11-27 00:35:05'),
(3, 'Shalat Tahajud', NULL, 'count', 'rakaat', NULL, 3, 1, '2026-11-27 00:35:05', '2026-11-27 00:35:05'),
(4, 'Shalat Dhuha', NULL, 'count', 'rakaat', NULL, 4, 1, '2026-11-27 00:35:05', '2026-11-27 00:35:05'),
(5, 'Tilawah', NULL, 'count', 'halaman', NULL, 5, 1, '2026-11-27 00:35:05', '2026-11-27 00:35:05'),
(6, 'Shaum sunnah', NULL, 'count', 'kali', NULL, 6, 1, '2026-11-27 00:35:05', '2026-11-27 00:35:05');

-- --------------------------------------------------------

--
-- Table structure for table `habit_logs`
--

CREATE TABLE `habit_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `resident_id` bigint UNSIGNED NOT NULL,
  `habit_id` bigint UNSIGNED NOT NULL,
  `log_date` date NOT NULL,
  `value` decimal(6,2) NOT NULL DEFAULT '0.00',
  `habit_target_id` bigint UNSIGNED DEFAULT NULL,
  `week_start` date DEFAULT NULL,
  `month_start` date DEFAULT NULL,
  `is_done` tinyint(1) NOT NULL DEFAULT '0',
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `habit_targets`
--

CREATE TABLE `habit_targets` (
  `id` bigint UNSIGNED NOT NULL,
  `habit_id` bigint UNSIGNED NOT NULL,
  `effective_from` date NOT NULL,
  `target_value` decimal(6,2) NOT NULL,
  `target_period` enum('harian','mingguan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'harian',
  `label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `habit_targets`
--

INSERT INTO `habit_targets` (`id`, `habit_id`, `effective_from`, `target_value`, `target_period`, `label`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-09-01', 3.00, 'harian', 'min 3 kali', '2026-11-27 00:35:05', '2026-11-27 00:35:05'),
(2, 2, '2026-09-01', 1.00, 'harian', 'Ya/Tidak', '2026-11-27 00:35:05', '2026-11-27 00:35:05'),
(3, 3, '2026-09-01', 2.00, 'harian', 'min 2 rakaat', '2026-11-27 00:35:05', '2026-11-27 00:35:05'),
(4, 4, '2026-09-01', 2.00, 'harian', 'min 2 rakaat', '2026-11-27 00:35:05', '2026-11-27 00:35:05'),
(5, 5, '2026-09-01', 4.00, 'harian', 'min 4 halaman/2 lembar', '2026-11-27 00:35:05', '2026-11-27 00:35:05'),
(6, 6, '2026-09-01', 1.00, 'mingguan', 'min 1 kali sepekan', '2026-11-27 00:35:05', '2026-11-27 00:35:05');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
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
(1, '0001_01_01_000001_create_cache_table', 1),
(2, '0001_01_01_000002_create_jobs_table', 1),
(3, '2026_11_23_000001_create_users_table', 1),
(4, '2026_11_23_000002_create_rooms_table', 1),
(5, '2026_11_23_000003_create_residents_table', 1),
(6, '2026_11_23_000004_create_habits_tables', 1),
(7, '2026_11_23_000005_create_duty_tables', 1),
(8, '2026_11_23_000006_create_photos_tables', 1),
(9, '2026_11_23_000007_create_resident_overview_view', 1),
(10, '2026_11_23_000008_create_activities_tables', 1),
(11, '2026_11_23_000009_create_activity_total_views', 1),
(12, '2026_11_27_000010_extend_habits_with_targets', 1),
(13, '2026_11_27_000011_create_habit_progress_views', 1);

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
-- Table structure for table `photos`
--

CREATE TABLE `photos` (
  `id` bigint UNSIGNED NOT NULL,
  `resident_id` bigint UNSIGNED NOT NULL,
  `photoable_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `photoable_id` bigint UNSIGNED DEFAULT NULL,
  `capture_token_id` bigint UNSIGNED DEFAULT NULL,
  `disk` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'public',
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mime_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `size_bytes` int UNSIGNED NOT NULL,
  `sha256` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `capture_source` enum('camera') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'camera',
  `captured_at` timestamp NOT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `device_info` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `photo_capture_tokens`
--

CREATE TABLE `photo_capture_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `resident_id` bigint UNSIGNED NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires_at` timestamp NOT NULL,
  `used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `residents`
--

CREATE TABLE `residents` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `room_id` bigint UNSIGNED DEFAULT NULL,
  `full_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `origin_city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `campus` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `study_program` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch_year` smallint UNSIGNED NOT NULL,
  `move_in_date` date DEFAULT NULL,
  `study_end_date` date DEFAULT NULL,
  `move_out_date` date DEFAULT NULL,
  `status` enum('aktif','keluar') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `residents`
--

INSERT INTO `residents` (`id`, `user_id`, `room_id`, `full_name`, `origin_city`, `campus`, `study_program`, `batch_year`, `move_in_date`, `study_end_date`, `move_out_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, NULL, 'Ahmad Nuur Hasan', 'Nganjuk', 'ITS', 'S1-Teknik Elektro', 2024, '2024-08-01', '2028-08-31', NULL, 'aktif', '2026-11-27 00:35:05', '2026-11-27 00:35:05'),
(2, 3, NULL, 'Muhammad Habib Al Banna', 'Bukittinggi', 'ITS', 'S1-Teknik Fisika', 2024, '2024-08-01', '2028-08-31', NULL, 'aktif', '2026-11-27 00:35:05', '2026-11-27 00:35:05'),
(3, 4, NULL, 'Aldy Rahman Maulana', 'Bangkalan', 'PENS', 'D4-Sistem Pembangkit Energi', 2024, '2024-08-01', '2028-08-31', NULL, 'aktif', '2026-11-27 00:35:06', '2026-11-27 00:35:06'),
(4, 5, NULL, 'Fadhil Muhammad Daffa', 'Magetan', 'PENS', 'D4-Teknik Informatika', 2024, '2024-08-01', '2028-08-31', NULL, 'aktif', '2026-11-27 00:35:06', '2026-11-27 00:35:06'),
(5, 6, NULL, 'Muhammad \'Abid Muhtarom', 'Samarinda', 'PENS', 'D4-Teknologi Rekayasa Internet', 2024, '2024-08-01', '2028-08-31', NULL, 'aktif', '2026-11-27 00:35:07', '2026-11-27 00:35:07'),
(6, 7, NULL, 'Fajar Maulana Yusuf', 'Bekasi', 'PPNS', 'D3-Tenik Permesinan Kapal', 2024, '2024-08-01', '2027-08-31', NULL, 'aktif', '2026-11-27 00:35:07', '2026-11-27 00:35:07'),
(7, 8, NULL, 'Muhibbuddin', 'Gresik', 'PPNS', 'D4-Manajemen Bisnis', 2024, '2024-08-01', '2028-08-31', NULL, 'aktif', '2026-11-27 00:35:07', '2026-11-27 00:35:07'),
(8, 9, NULL, 'Irfan Muhtarum', 'Surabaya', 'UNAIR', 'S1-Kedokteran', 2024, '2024-08-01', '2028-08-31', NULL, 'aktif', '2026-11-27 00:35:08', '2026-11-27 00:35:08'),
(9, 10, NULL, 'Muhammad Azzam Al Mubarok', 'Palembang', 'ITS', 'S1-Matematika', 2025, '2025-08-01', '2029-08-31', NULL, 'aktif', '2026-11-27 00:35:08', '2026-11-27 00:35:08'),
(10, 11, NULL, 'Raden Ahmad Fawwaz', 'Denpasar', 'ITS', 'S1-Sains Aktuaria', 2025, '2025-08-01', '2029-08-31', NULL, 'aktif', '2026-11-27 00:35:08', '2026-11-27 00:35:08'),
(11, 12, NULL, 'Abiyyu Iqbal Rawi', 'Tulungagung', 'ITS', 'D4-Teknologi Rekayasa Otomasi', 2025, '2025-08-01', '2029-08-31', NULL, 'aktif', '2026-11-27 00:35:09', '2026-11-27 00:35:09'),
(12, 13, NULL, 'Muhammad Nadhif Chasbullah', 'Gresik', 'ITS', 'D4-Teknologi Rekayasa Manufaktur', 2025, '2025-08-01', '2029-08-31', NULL, 'aktif', '2026-11-27 00:35:09', '2026-11-27 00:35:09'),
(13, 14, NULL, 'Qois Salam Syauqi', 'Sukoharjo', 'ITS', 'S1-Teknik Elektro', 2025, '2025-08-01', '2029-08-31', NULL, 'aktif', '2026-11-27 00:35:10', '2026-11-27 00:35:10'),
(14, 15, NULL, 'Ismail Saleh', 'Mandailing Natal, Sumatera Utara', 'UNAIR', 'S1-Kimia', 2025, '2025-08-01', '2029-08-31', NULL, 'aktif', '2026-11-27 00:35:10', '2026-11-27 00:35:10'),
(15, 16, NULL, 'Muhammad Azmiy Ulwan', 'Kediri', 'ITS', 'S1-Matematika', 2025, '2025-08-01', '2029-08-31', NULL, 'aktif', '2026-11-27 00:35:10', '2026-11-27 00:35:10'),
(16, 17, NULL, 'Satria Raihan Bagaskara', 'Kediri', 'ITS', 'D4-Teknologi Rekayasa Konstruksi Bangunan Air', 2025, '2025-08-01', '2029-08-31', NULL, 'aktif', '2026-11-27 00:35:11', '2026-11-27 00:35:11'),
(17, 18, NULL, 'Rifky Baihaqi Muhammad Amin', 'Jepara', 'PPNS', 'D4-Manajemen Bisnis', 2025, '2025-08-01', '2029-08-31', NULL, 'aktif', '2026-11-27 00:35:11', '2026-11-27 00:35:11'),
(18, 19, NULL, 'Umair Muhammad Tamam', 'Yogyakarta', 'PENS', 'D3-Teknik Informatika', 2025, '2025-08-01', '2028-08-31', NULL, 'aktif', '2026-11-27 00:35:11', '2026-11-27 00:35:11'),
(19, 20, NULL, 'Muhammad Roby Darmawan', 'Gresik', 'PENS', 'Teknik Elektro Industri', 2024, '2024-08-01', '2028-08-31', NULL, 'aktif', '2026-11-27 00:35:12', '2026-11-27 00:35:12'),
(20, 21, NULL, 'M. Ariq Ridho', 'Pasuruan', 'PPNS', 'Teknik Perancangan dan Konstruksi Kapal', 2025, '2025-08-01', '2029-08-31', NULL, 'aktif', '2026-11-27 00:35:12', '2026-11-27 00:35:12');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` bigint UNSIGNED NOT NULL,
  `room_number` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `capacity` tinyint UNSIGNED NOT NULL DEFAULT '2',
  `is_under_maintenance` tinyint(1) NOT NULL DEFAULT '0',
  `notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('penghuni','pengurus','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'penghuni',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `password`, `role`, `is_active`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Asrama', 'admin', 'admin@asrama.test', '$2y$12$JJzTXdw.gRZ/7ygNVEqOTe0AiWp3r8jmGmjoYJZo/Lo6QF0zz1FT2', 'admin', 1, NULL, '2026-11-27 00:35:05', '2026-11-27 00:35:05'),
(2, 'Ahmad Nuur Hasan', 'ahmad.nuur.hasan', NULL, '$2y$12$11gH7b1lB4Ka0O9nLZ3D5OPGceiwKE4Kq7ygRMPdYKICLcgDsBezK', 'penghuni', 1, NULL, '2026-11-27 00:35:05', '2026-11-27 00:35:05'),
(3, 'Muhammad Habib Al Banna', 'muhammad.habib.al.banna', NULL, '$2y$12$q3EtYXFo4d3chtKhT/fRguGA.ANdgMze1A9XjSEFF1kGc1s/yrNTu', 'penghuni', 1, NULL, '2026-11-27 00:35:05', '2026-11-27 00:35:05'),
(4, 'Aldy Rahman Maulana', 'aldy.rahman.maulana', NULL, '$2y$12$JiSl7jQotp6FnVWk/mhNdO7DAJEplaz6ibsveAjw3Xf4HrbHIDYGu', 'penghuni', 1, NULL, '2026-11-27 00:35:06', '2026-11-27 00:35:06'),
(5, 'Fadhil Muhammad Daffa', 'fadhil.muhammad.daffa', NULL, '$2y$12$8XQqqz8S0AF2nh6Fc4dTQOKzXETS3X3Pw1DLDUmHqCHrHK4fzAFvG', 'penghuni', 1, NULL, '2026-11-27 00:35:06', '2026-11-27 00:35:06'),
(6, 'Muhammad \'Abid Muhtarom', 'muhammad.abid.muhtarom', NULL, '$2y$12$.wrJrbVUkepiVwG0Pn/cjOGR1aHnT1M0zsga8AZBTjluAlSSxPgDu', 'penghuni', 1, NULL, '2026-11-27 00:35:07', '2026-11-27 00:35:07'),
(7, 'Fajar Maulana Yusuf', 'fajar.maulana.yusuf', NULL, '$2y$12$gdb8fCwSD1.Tu1UqbqHTquSlUzGvM1zkwa.PYyimJTt36SoHwFnc.', 'penghuni', 1, NULL, '2026-11-27 00:35:07', '2026-11-27 00:35:07'),
(8, 'Muhibbuddin', 'muhibbuddin', NULL, '$2y$12$WuLMOWypIru9asE8gN561.r4sn/ch6S2VOup5UOLNcFllMwjCTtye', 'penghuni', 1, NULL, '2026-11-27 00:35:07', '2026-11-27 00:35:07'),
(9, 'Irfan Muhtarum', 'irfan.muhtarum', NULL, '$2y$12$mxz5yso/.Xt1rD1fwgEz8OyF2lW/c/.n2EMLbAG0MxYjTXDEVUaxa', 'penghuni', 1, NULL, '2026-11-27 00:35:08', '2026-11-27 00:35:08'),
(10, 'Muhammad Azzam Al Mubarok', 'muhammad.azzam.al.mubarok', NULL, '$2y$12$4FHQsj.IgsNs57lTw7bGyuKeciiuyKx8u2Gp1rN.pKKMX1FuskOlu', 'penghuni', 1, NULL, '2026-11-27 00:35:08', '2026-11-27 00:35:08'),
(11, 'Raden Ahmad Fawwaz', 'raden.ahmad.fawwaz', NULL, '$2y$12$cCtPL9YlZIJ6tU4l5jJLb.aRZhOhnITD.yn0cs38XaRrSyXSu1xw2', 'penghuni', 1, NULL, '2026-11-27 00:35:08', '2026-11-27 00:35:08'),
(12, 'Abiyyu Iqbal Rawi', 'abiyyu.iqbal.rawi', NULL, '$2y$12$OU9XlrCtwa.n3DHH88XgYOz8i/wxpBrV7PKvdCo/ICZOvBL2I5GiO', 'penghuni', 1, NULL, '2026-11-27 00:35:09', '2026-11-27 00:35:09'),
(13, 'Muhammad Nadhif Chasbullah', 'muhammad.nadhif.chasbullah', NULL, '$2y$12$evyPSN8WHxwDMvmjii9HLePyxPk6qM1nBKRoAT9xfNP4p.M/P7C/y', 'penghuni', 1, NULL, '2026-11-27 00:35:09', '2026-11-27 00:35:09'),
(14, 'Qois Salam Syauqi', 'qois.salam.syauqi', NULL, '$2y$12$lyeNMlcHF9yVBbgut3qCx.yh/kiteaYRo017JAQeB.EHslc5jhLYK', 'penghuni', 1, NULL, '2026-11-27 00:35:10', '2026-11-27 00:35:10'),
(15, 'Ismail Saleh', 'ismail.saleh', NULL, '$2y$12$PeP7c8PO/KDbagDGfO4CQu4naNpu2yuhjpJ4KHyY1DhmuD6IN8uV6', 'penghuni', 1, NULL, '2026-11-27 00:35:10', '2026-11-27 00:35:10'),
(16, 'Muhammad Azmiy Ulwan', 'muhammad.azmiy.ulwan', NULL, '$2y$12$aemjjyRyNyO/e99BfkYS9Optf7Xd3s5NLskh5lwOQfl8hV5SSChOW', 'penghuni', 1, NULL, '2026-11-27 00:35:10', '2026-11-27 00:35:10'),
(17, 'Satria Raihan Bagaskara', 'satria.raihan.bagaskara', NULL, '$2y$12$GuW/gQTcIhp5zFNg6BCjkO673qDqCzxX8PC5brvTTgmAh0SWt3p1u', 'penghuni', 1, NULL, '2026-11-27 00:35:11', '2026-11-27 00:35:11'),
(18, 'Rifky Baihaqi Muhammad Amin', 'rifky.baihaqi.muhammad.amin', NULL, '$2y$12$1K7P5DKI0LMJ4u.j4wGR4egvAHBNa9e5BVq9ty1zBVJaJR/z4w/r.', 'penghuni', 1, NULL, '2026-11-27 00:35:11', '2026-11-27 00:35:11'),
(19, 'Umair Muhammad Tamam', 'umair.muhammad.tamam', NULL, '$2y$12$pIYUslVdloj773Zy87xL0e2k9KDBHFu1At/O2VRWpqkmmVVGBXUXS', 'penghuni', 1, NULL, '2026-11-27 00:35:11', '2026-11-27 00:35:11'),
(20, 'Muhammad Roby Darmawan', 'muhammad.roby.darmawan', NULL, '$2y$12$HqYlT3.W/5U14Gpub6yY8ODchlB5.yKCzKpqWkEgWXOPpbSPtyj7W', 'penghuni', 1, NULL, '2026-11-27 00:35:12', '2026-11-27 00:35:12'),
(21, 'M. Ariq Ridho', 'm.ariq.ridho', NULL, '$2y$12$R4xCTqmSRmxDIHS1nCRDjORu42Hx1srC.cvqtIQdPSjkIuaNaMYiW', 'penghuni', 1, NULL, '2026-11-27 00:35:12', '2026-11-27 00:35:12');

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_daily_activity_totals`
-- (See below for the actual view)
--
CREATE TABLE `v_daily_activity_totals` (
`resident_id` bigint unsigned
,`activity_date` date
,`week_start` date
,`total_kegiatan` bigint
,`total_hadir` decimal(23,0)
,`total_izin` decimal(23,0)
,`total_alpa` decimal(23,0)
,`total_poin` decimal(26,0)
,`total_menit` decimal(26,0)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_habit_daily_progress`
-- (See below for the actual view)
--
CREATE TABLE `v_habit_daily_progress` (
`log_id` bigint unsigned
,`resident_id` bigint unsigned
,`habit_id` bigint unsigned
,`habit_name` varchar(255)
,`type` enum('boolean','count')
,`unit` varchar(20)
,`log_date` date
,`week_start` date
,`month_start` date
,`value` decimal(6,2)
,`target_value` decimal(6,2)
,`target_period` enum('harian','mingguan')
,`target_label` varchar(255)
,`is_met` int
,`daily_percent` decimal(16,7)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_habit_weekly_progress`
-- (See below for the actual view)
--
CREATE TABLE `v_habit_weekly_progress` (
`resident_id` bigint unsigned
,`habit_id` bigint unsigned
,`habit_name` varchar(255)
,`week_start` date
,`target_period` enum('harian','mingguan')
,`target_value` decimal(6,2)
,`days_logged` bigint
,`days_met` decimal(32,0)
,`total_value` decimal(28,2)
,`is_week_met` int
,`weekly_percent` decimal(42,7)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_habit_weekly_totals`
-- (See below for the actual view)
--
CREATE TABLE `v_habit_weekly_totals` (
`resident_id` bigint unsigned
,`habit_id` bigint unsigned
,`habit_name` varchar(255)
,`week_start` date
,`target_period` enum('harian','mingguan')
,`target_value` decimal(6,2)
,`days_logged` bigint
,`days_met` decimal(32,0)
,`total_value` decimal(28,2)
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_resident_overview`
-- (See below for the actual view)
--
CREATE TABLE `v_resident_overview` (
`resident_id` bigint unsigned
,`nama_penghuni` varchar(255)
,`no_kamar` varchar(20)
,`ketersediaan_kamar` varchar(9)
,`masa_studi_selesai` date
,`status_penghuni` enum('aktif','keluar')
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_weekly_activity_totals`
-- (See below for the actual view)
--
CREATE TABLE `v_weekly_activity_totals` (
`resident_id` bigint unsigned
,`week_start` date
,`hari_berkegiatan` bigint
,`total_kegiatan` decimal(42,0)
,`total_hadir` decimal(45,0)
,`total_izin` decimal(45,0)
,`total_alpa` decimal(45,0)
,`total_poin` decimal(48,0)
,`total_menit` decimal(48,0)
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activities_created_by_foreign` (`created_by`),
  ADD KEY `activities_activity_date_index` (`activity_date`),
  ADD KEY `activities_week_start_index` (`week_start`);

--
-- Indexes for table `activity_participants`
--
ALTER TABLE `activity_participants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `activity_participants_activity_id_resident_id_unique` (`activity_id`,`resident_id`),
  ADD KEY `activity_participants_recorded_by_foreign` (`recorded_by`),
  ADD KEY `activity_participants_resident_id_status_index` (`resident_id`,`status`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `duty_schedules`
--
ALTER TABLE `duty_schedules`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `duty_schedules_resident_id_duty_task_id_duty_date_unique` (`resident_id`,`duty_task_id`,`duty_date`),
  ADD KEY `duty_schedules_duty_task_id_foreign` (`duty_task_id`),
  ADD KEY `duty_schedules_duty_date_index` (`duty_date`);

--
-- Indexes for table `duty_tasks`
--
ALTER TABLE `duty_tasks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `habits`
--
ALTER TABLE `habits`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `habit_logs`
--
ALTER TABLE `habit_logs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `habit_logs_resident_id_habit_id_log_date_unique` (`resident_id`,`habit_id`,`log_date`),
  ADD KEY `habit_logs_habit_id_foreign` (`habit_id`),
  ADD KEY `habit_logs_log_date_resident_id_index` (`log_date`,`resident_id`),
  ADD KEY `habit_logs_habit_target_id_foreign` (`habit_target_id`),
  ADD KEY `habit_logs_resident_id_week_start_index` (`resident_id`,`week_start`),
  ADD KEY `habit_logs_resident_id_month_start_index` (`resident_id`,`month_start`);

--
-- Indexes for table `habit_targets`
--
ALTER TABLE `habit_targets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `habit_targets_habit_id_effective_from_unique` (`habit_id`,`effective_from`);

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
-- Indexes for table `photos`
--
ALTER TABLE `photos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `photos_capture_token_id_unique` (`capture_token_id`),
  ADD KEY `photos_resident_id_foreign` (`resident_id`),
  ADD KEY `photos_photoable_type_photoable_id_index` (`photoable_type`,`photoable_id`),
  ADD KEY `photos_sha256_index` (`sha256`);

--
-- Indexes for table `photo_capture_tokens`
--
ALTER TABLE `photo_capture_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `photo_capture_tokens_token_unique` (`token`),
  ADD KEY `photo_capture_tokens_resident_id_foreign` (`resident_id`);

--
-- Indexes for table `residents`
--
ALTER TABLE `residents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `residents_user_id_unique` (`user_id`),
  ADD KEY `residents_status_study_end_date_index` (`status`,`study_end_date`),
  ADD KEY `residents_room_id_index` (`room_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `rooms_room_number_unique` (`room_number`);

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
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `activity_participants`
--
ALTER TABLE `activity_participants`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `duty_schedules`
--
ALTER TABLE `duty_schedules`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `duty_tasks`
--
ALTER TABLE `duty_tasks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `habits`
--
ALTER TABLE `habits`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `habit_logs`
--
ALTER TABLE `habit_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `habit_targets`
--
ALTER TABLE `habit_targets`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `photos`
--
ALTER TABLE `photos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `photo_capture_tokens`
--
ALTER TABLE `photo_capture_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `residents`
--
ALTER TABLE `residents`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

-- --------------------------------------------------------

--
-- Structure for view `v_daily_activity_totals`
--
DROP TABLE IF EXISTS `v_daily_activity_totals`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_daily_activity_totals`  AS SELECT `p`.`resident_id` AS `resident_id`, `a`.`activity_date` AS `activity_date`, `a`.`week_start` AS `week_start`, count(0) AS `total_kegiatan`, sum((case when (`p`.`status` = 'hadir') then 1 else 0 end)) AS `total_hadir`, sum((case when (`p`.`status` = 'izin') then 1 else 0 end)) AS `total_izin`, sum((case when (`p`.`status` = 'alpa') then 1 else 0 end)) AS `total_alpa`, sum((case when (`p`.`status` = 'hadir') then `a`.`points` else 0 end)) AS `total_poin`, sum((case when (`p`.`status` = 'hadir') then `a`.`duration_minutes` else 0 end)) AS `total_menit` FROM (`activity_participants` `p` join `activities` `a` on((`a`.`id` = `p`.`activity_id`))) GROUP BY `p`.`resident_id`, `a`.`activity_date`, `a`.`week_start` ;

-- --------------------------------------------------------

--
-- Structure for view `v_habit_daily_progress`
--
DROP TABLE IF EXISTS `v_habit_daily_progress`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_habit_daily_progress`  AS SELECT `l`.`id` AS `log_id`, `l`.`resident_id` AS `resident_id`, `l`.`habit_id` AS `habit_id`, `h`.`name` AS `habit_name`, `h`.`type` AS `type`, `h`.`unit` AS `unit`, `l`.`log_date` AS `log_date`, `l`.`week_start` AS `week_start`, `l`.`month_start` AS `month_start`, `l`.`value` AS `value`, `t`.`target_value` AS `target_value`, `t`.`target_period` AS `target_period`, `t`.`label` AS `target_label`, (case when (`l`.`value` >= `t`.`target_value`) then 1 else 0 end) AS `is_met`, (case when (`t`.`target_period` <> 'harian') then NULL when (`l`.`value` >= coalesce(`h`.`max_value`,`t`.`target_value`)) then 100.0 else ((`l`.`value` * 100.0) / coalesce(`h`.`max_value`,`t`.`target_value`)) end) AS `daily_percent` FROM ((`habit_logs` `l` join `habits` `h` on((`h`.`id` = `l`.`habit_id`))) join `habit_targets` `t` on((`t`.`id` = `l`.`habit_target_id`))) ;

-- --------------------------------------------------------

--
-- Structure for view `v_habit_weekly_progress`
--
DROP TABLE IF EXISTS `v_habit_weekly_progress`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_habit_weekly_progress`  AS SELECT `w`.`resident_id` AS `resident_id`, `w`.`habit_id` AS `habit_id`, `w`.`habit_name` AS `habit_name`, `w`.`week_start` AS `week_start`, `w`.`target_period` AS `target_period`, `w`.`target_value` AS `target_value`, `w`.`days_logged` AS `days_logged`, `w`.`days_met` AS `days_met`, `w`.`total_value` AS `total_value`, (case when (`w`.`target_period` = 'mingguan') then (case when (`w`.`total_value` >= `w`.`target_value`) then 1 else 0 end) else (case when (`w`.`days_met` >= 7) then 1 else 0 end) end) AS `is_week_met`, (case when (`w`.`target_period` = 'mingguan') then (case when (`w`.`total_value` >= `w`.`target_value`) then 100.0 else ((`w`.`total_value` * 100.0) / `w`.`target_value`) end) else ((`w`.`days_met` * 100.0) / 7) end) AS `weekly_percent` FROM `v_habit_weekly_totals` AS `w` ;

-- --------------------------------------------------------

--
-- Structure for view `v_habit_weekly_totals`
--
DROP TABLE IF EXISTS `v_habit_weekly_totals`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_habit_weekly_totals`  AS SELECT `v_habit_daily_progress`.`resident_id` AS `resident_id`, `v_habit_daily_progress`.`habit_id` AS `habit_id`, `v_habit_daily_progress`.`habit_name` AS `habit_name`, `v_habit_daily_progress`.`week_start` AS `week_start`, max(`v_habit_daily_progress`.`target_period`) AS `target_period`, max(`v_habit_daily_progress`.`target_value`) AS `target_value`, count(0) AS `days_logged`, sum(`v_habit_daily_progress`.`is_met`) AS `days_met`, sum(`v_habit_daily_progress`.`value`) AS `total_value` FROM `v_habit_daily_progress` GROUP BY `v_habit_daily_progress`.`resident_id`, `v_habit_daily_progress`.`habit_id`, `v_habit_daily_progress`.`habit_name`, `v_habit_daily_progress`.`week_start` ;

-- --------------------------------------------------------

--
-- Structure for view `v_resident_overview`
--
DROP TABLE IF EXISTS `v_resident_overview`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_resident_overview`  AS SELECT `r`.`id` AS `resident_id`, `r`.`full_name` AS `nama_penghuni`, `rm`.`room_number` AS `no_kamar`, (case when (`rm`.`id` is null) then NULL when (`rm`.`is_under_maintenance` = 1) then 'perbaikan' when ((select count(0) from `residents` `x` where ((`x`.`room_id` = `rm`.`id`) and (`x`.`status` = 'aktif'))) >= `rm`.`capacity`) then 'penuh' else 'tersedia' end) AS `ketersediaan_kamar`, `r`.`study_end_date` AS `masa_studi_selesai`, `r`.`status` AS `status_penghuni` FROM (`residents` `r` left join `rooms` `rm` on((`rm`.`id` = `r`.`room_id`))) ;

-- --------------------------------------------------------

--
-- Structure for view `v_weekly_activity_totals`
--
DROP TABLE IF EXISTS `v_weekly_activity_totals`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_weekly_activity_totals`  AS SELECT `v_daily_activity_totals`.`resident_id` AS `resident_id`, `v_daily_activity_totals`.`week_start` AS `week_start`, count(0) AS `hari_berkegiatan`, sum(`v_daily_activity_totals`.`total_kegiatan`) AS `total_kegiatan`, sum(`v_daily_activity_totals`.`total_hadir`) AS `total_hadir`, sum(`v_daily_activity_totals`.`total_izin`) AS `total_izin`, sum(`v_daily_activity_totals`.`total_alpa`) AS `total_alpa`, sum(`v_daily_activity_totals`.`total_poin`) AS `total_poin`, sum(`v_daily_activity_totals`.`total_menit`) AS `total_menit` FROM `v_daily_activity_totals` GROUP BY `v_daily_activity_totals`.`resident_id`, `v_daily_activity_totals`.`week_start` ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activities`
--
ALTER TABLE `activities`
  ADD CONSTRAINT `activities_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `activity_participants`
--
ALTER TABLE `activity_participants`
  ADD CONSTRAINT `activity_participants_activity_id_foreign` FOREIGN KEY (`activity_id`) REFERENCES `activities` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `activity_participants_recorded_by_foreign` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `activity_participants_resident_id_foreign` FOREIGN KEY (`resident_id`) REFERENCES `residents` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `duty_schedules`
--
ALTER TABLE `duty_schedules`
  ADD CONSTRAINT `duty_schedules_duty_task_id_foreign` FOREIGN KEY (`duty_task_id`) REFERENCES `duty_tasks` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `duty_schedules_resident_id_foreign` FOREIGN KEY (`resident_id`) REFERENCES `residents` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `habit_logs`
--
ALTER TABLE `habit_logs`
  ADD CONSTRAINT `habit_logs_habit_id_foreign` FOREIGN KEY (`habit_id`) REFERENCES `habits` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `habit_logs_habit_target_id_foreign` FOREIGN KEY (`habit_target_id`) REFERENCES `habit_targets` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `habit_logs_resident_id_foreign` FOREIGN KEY (`resident_id`) REFERENCES `residents` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `habit_targets`
--
ALTER TABLE `habit_targets`
  ADD CONSTRAINT `habit_targets_habit_id_foreign` FOREIGN KEY (`habit_id`) REFERENCES `habits` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `photos`
--
ALTER TABLE `photos`
  ADD CONSTRAINT `photos_capture_token_id_foreign` FOREIGN KEY (`capture_token_id`) REFERENCES `photo_capture_tokens` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `photos_resident_id_foreign` FOREIGN KEY (`resident_id`) REFERENCES `residents` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `photo_capture_tokens`
--
ALTER TABLE `photo_capture_tokens`
  ADD CONSTRAINT `photo_capture_tokens_resident_id_foreign` FOREIGN KEY (`resident_id`) REFERENCES `residents` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `residents`
--
ALTER TABLE `residents`
  ADD CONSTRAINT `residents_room_id_foreign` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `residents_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
