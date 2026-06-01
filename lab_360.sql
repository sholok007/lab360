-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 28, 2026 at 03:55 AM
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
-- Database: `lab_360`
--

-- --------------------------------------------------------

--
-- Table structure for table `auto_test_schedules`
--

CREATE TABLE `auto_test_schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `machine_id` bigint(20) UNSIGNED NOT NULL,
  `test_name` varchar(255) NOT NULL,
  `days` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`days`)),
  `alarm_time` time NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `auto_test_schedules`
--

INSERT INTO `auto_test_schedules` (`id`, `machine_id`, `test_name`, `days`, `alarm_time`, `status`, `created_at`, `updated_at`) VALUES
(15, 1, 'pH', '[\"Sun\",\"Mon\",\"Tue\",\"Wed\",\"Thu\",\"Fri\",\"Sat\"]', '01:00:00', 'Active', '2026-03-19 00:03:19', '2026-03-19 00:03:19'),
(16, 1, 'Ammonia (NH₃/NH₄⁺)', '[\"Sun\"]', '00:00:00', 'Active', '2026-03-19 00:17:28', '2026-03-19 00:17:28'),
(17, 1, 'Nitrite (NO₂⁻)', '[\"Mon\"]', '00:15:00', 'Active', '2026-03-19 00:40:43', '2026-03-19 00:40:43'),
(18, 1, 'High Range pH', '[\"Mon\"]', '01:45:00', 'Active', '2026-03-19 00:51:11', '2026-03-19 00:51:11'),
(19, 1, 'High Range pH', '[\"Wed\"]', '01:45:00', 'Active', '2026-03-19 00:51:12', '2026-03-19 00:51:12'),
(20, 1, 'High Range pH', '[\"Fri\"]', '01:45:00', 'Active', '2026-03-19 00:51:12', '2026-03-19 00:51:12'),
(21, 1, 'Nitrite (NO₂⁻)', '[\"Wed\"]', '00:15:00', 'Active', '2026-03-19 08:10:41', '2026-03-19 08:10:41'),
(22, 1, 'Nitrite (NO₂⁻)', '[\"Thu\"]', '00:15:00', 'Active', '2026-03-19 08:10:41', '2026-03-19 08:10:41'),
(23, 1, 'Nitrite (NO₂⁻)', '[\"Fri\"]', '00:15:00', 'Active', '2026-03-19 08:10:42', '2026-03-19 08:10:42');

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `test_id` bigint(20) UNSIGNED NOT NULL,
  `formula` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`formula`)),
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `test_id`, `formula`, `name`, `created_at`, `updated_at`) VALUES
(5, 3, '[{\"reagent\":\"R1\",\"value\":\"10ml\"},{\"reagent\":\"R2\",\"value\":\"5ml\"}]', 'API', '2026-03-10 10:14:46', '2026-03-10 22:56:58'),
(6, 4, '{\"reagents\":{\"RA1\":{\"x\":120,\"y\":220},\"RA2\":{\"x\":140,\"y\":210}},\"reaction_chamber\":{\"RC\":{\"x\":300,\"y\":150}}}', 'API', '2026-03-11 11:07:56', '2026-03-11 11:07:56'),
(7, 5, '{\"reagents\":{\"RA1\":{\"x\":120,\"y\":220},\"RA2\":{\"x\":140,\"y\":210}},\"reaction_chamber\":{\"RC\":{\"x\":300,\"y\":150}}}', 'API', '2026-03-11 11:10:44', '2026-03-11 11:10:44'),
(8, 6, '{\"reagents\":{\"RA1\":{\"x\":120,\"y\":220},\"RA2\":{\"x\":140,\"y\":210}},\"reaction_chamber\":{\"RC\":{\"x\":300,\"y\":150}}}', 'API', '2026-03-11 11:12:35', '2026-03-11 11:12:35'),
(9, 7, '{\"reagents\":{\"RA1\":{\"x\":120,\"y\":220},\"RA2\":{\"x\":140,\"y\":210}},\"reaction_chamber\":{\"RC\":{\"x\":300,\"y\":150}}}', 'API', '2026-03-11 11:12:55', '2026-03-11 11:12:55');

-- --------------------------------------------------------

--
-- Table structure for table `brand_reagent`
--

CREATE TABLE `brand_reagent` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `brand_id` bigint(20) UNSIGNED NOT NULL,
  `reagent_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brand_reagent`
--

INSERT INTO `brand_reagent` (`id`, `brand_id`, `reagent_id`, `created_at`, `updated_at`) VALUES
(2, 6, 3, NULL, NULL),
(3, 7, 2, NULL, NULL),
(4, 7, 3, NULL, NULL),
(5, 8, 3, NULL, NULL),
(7, 9, 2, NULL, NULL),
(8, 9, 3, NULL, NULL),
(9, 5, 3, NULL, NULL);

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
-- Table structure for table `cc_calibrates`
--

CREATE TABLE `cc_calibrates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `machine_id` bigint(20) UNSIGNED NOT NULL,
  `value` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cc_calibrates`
--

INSERT INTO `cc_calibrates` (`id`, `machine_id`, `value`, `created_at`, `updated_at`) VALUES
(1, 1, 5, '2026-03-11 12:11:03', '2026-03-19 20:55:10');

-- --------------------------------------------------------

--
-- Table structure for table `device_command_logs`
--

CREATE TABLE `device_command_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mac_id` varchar(255) NOT NULL,
  `command` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `esp_sensor`
--

CREATE TABLE `esp_sensor` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `test_name` varchar(255) DEFAULT NULL,
  `brand` varchar(255) DEFAULT NULL,
  `color_r` varchar(255) DEFAULT NULL,
  `color_g` varchar(255) DEFAULT NULL,
  `color_b` varchar(255) DEFAULT NULL,
  `tem` varchar(255) DEFAULT NULL,
  `sen_1` varchar(255) DEFAULT NULL,
  `sen_2` varchar(255) DEFAULT NULL,
  `sen_3` varchar(255) DEFAULT NULL,
  `sen_4` varchar(255) DEFAULT NULL,
  `sen_5` varchar(255) DEFAULT NULL,
  `sen_6` varchar(255) DEFAULT NULL,
  `recorded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `position_x` varchar(255) DEFAULT NULL,
  `position_y` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `name`, `created_at`, `updated_at`, `position_x`, `position_y`) VALUES
(1, '1', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(2, '2', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(3, '3', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(4, '4', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(5, '5', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(6, '6', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(7, '7', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(8, '8', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(9, '9', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(10, '10', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(11, '11', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(12, '12', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(13, '13', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(14, '14', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(15, '15', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(16, '16', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(17, '17', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(18, '18', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(19, '19', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(20, '20', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(21, '21', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(22, '22', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(23, '23', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(24, '24', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(25, '25', '2025-10-21 02:07:59', '2025-10-21 02:07:59', '3000', '2000'),
(26, 'Test Location', '2026-03-17 03:21:44', '2026-03-17 03:21:44', '3000', '2000');

-- --------------------------------------------------------

--
-- Table structure for table `machines`
--

CREATE TABLE `machines` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `machine_name` varchar(255) NOT NULL,
  `mac_id` varchar(255) DEFAULT NULL,
  `container_use_count` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `container_use_last_used_at` timestamp NULL DEFAULT NULL,
  `container_use_last_reset_at` timestamp NULL DEFAULT NULL,
  `drain_container_use_count` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `drain_container_last_reset_at` timestamp NULL DEFAULT NULL,
  `rodi_container_use_count` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `rodi_container_last_reset_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `machines`
--

INSERT INTO `machines` (`id`, `user_id`, `machine_name`, `mac_id`, `container_use_count`, `container_use_last_used_at`, `container_use_last_reset_at`, `drain_container_use_count`, `drain_container_last_reset_at`, `rodi_container_use_count`, `rodi_container_last_reset_at`, `created_at`, `updated_at`) VALUES
(1, 7, 'NYC', 'D48AFCE00BCC', 1, '2026-03-19 20:08:54', '2026-03-19 20:19:09', 1, '2026-03-19 20:24:55', 1, NULL, '2026-03-11 10:51:14', '2026-03-19 20:25:09');

-- --------------------------------------------------------

--
-- Table structure for table `machine_data`
--

CREATE TABLE `machine_data` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `machine_id` bigint(20) UNSIGNED NOT NULL,
  `test_name` varchar(255) DEFAULT NULL,
  `brand_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reagent_a_location_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reagent_b_location_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reagent_c_location_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reagent_d_location_id` bigint(20) UNSIGNED DEFAULT NULL,
  `reagent_e_location_id` bigint(20) UNSIGNED DEFAULT NULL,
  `meta` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`meta`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `machine_data`
--

INSERT INTO `machine_data` (`id`, `machine_id`, `test_name`, `brand_id`, `reagent_a_location_id`, `reagent_b_location_id`, `reagent_c_location_id`, `reagent_d_location_id`, `reagent_e_location_id`, `meta`, `created_at`, `updated_at`) VALUES
(9, 1, 'Nitrate (NO₃⁻)', 9, 7, 8, NULL, NULL, NULL, NULL, '2026-03-16 21:13:50', '2026-03-16 21:13:50'),
(10, 1, 'pH', 5, 1, NULL, NULL, NULL, NULL, NULL, '2026-03-16 21:15:09', '2026-03-16 21:15:09'),
(12, 1, 'High Range pH', 6, 3, NULL, NULL, NULL, NULL, NULL, '2026-03-18 03:19:59', '2026-03-18 03:19:59'),
(13, 1, 'Nitrite (NO₂⁻)', 8, 23, NULL, NULL, NULL, NULL, NULL, '2026-03-18 03:44:01', '2026-03-18 03:44:01'),
(14, 1, 'Ammonia (NH₃/NH₄⁺)', 7, 2, 4, NULL, NULL, NULL, NULL, '2026-05-26 23:08:21', '2026-05-26 23:08:21');

-- --------------------------------------------------------

--
-- Table structure for table `machine_drains`
--

CREATE TABLE `machine_drains` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `machine_id` bigint(20) UNSIGNED NOT NULL,
  `drain_type` enum('pipe','container') NOT NULL,
  `ml_value` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `machine_drains`
--

INSERT INTO `machine_drains` (`id`, `machine_id`, `drain_type`, `ml_value`, `created_at`, `updated_at`) VALUES
(1, 1, 'container', 800, '2026-03-11 12:03:17', '2026-03-18 21:10:03');

-- --------------------------------------------------------

--
-- Table structure for table `machine_others`
--

CREATE TABLE `machine_others` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `machine_id` bigint(20) UNSIGNED NOT NULL,
  `clarity_test` enum('ON','OFF') NOT NULL DEFAULT 'OFF',
  `tem_test` enum('ON','OFF') NOT NULL DEFAULT 'OFF',
  `alarm` enum('ON','OFF') NOT NULL DEFAULT 'OFF',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `machine_others`
--

INSERT INTO `machine_others` (`id`, `machine_id`, `clarity_test`, `tem_test`, `alarm`, `created_at`, `updated_at`) VALUES
(1, 1, 'OFF', 'OFF', 'ON', '2026-03-11 12:11:36', '2026-03-18 21:14:29');

-- --------------------------------------------------------

--
-- Table structure for table `machine_rodis`
--

CREATE TABLE `machine_rodis` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `machine_id` bigint(20) UNSIGNED NOT NULL,
  `rodi_type` enum('pipe','container') NOT NULL,
  `ml_value` int(11) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `machine_rodis`
--

INSERT INTO `machine_rodis` (`id`, `machine_id`, `rodi_type`, `ml_value`, `created_at`, `updated_at`) VALUES
(1, 1, 'container', 500, '2026-03-11 12:03:10', '2026-03-19 19:34:59');

-- --------------------------------------------------------

--
-- Table structure for table `manual_test_protocols`
--

CREATE TABLE `manual_test_protocols` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `machine_id` bigint(20) UNSIGNED NOT NULL,
  `test_id` bigint(20) UNSIGNED NOT NULL,
  `protocol` text NOT NULL,
  `delete_protocol` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `manual_test_protocols`
--

INSERT INTO `manual_test_protocols` (`id`, `machine_id`, `test_id`, `protocol`, `delete_protocol`, `created_at`, `updated_at`) VALUES
(1, 1, 7, '{\"action\":\"run_test\",\"test\":\"NH3_test\"}', NULL, '2026-03-17 07:28:11', '2026-03-17 07:28:11'),
(2, 1, 4, '{\"action\":\"run_test\",\"test\":\"HRpH_test\"}', NULL, '2026-03-17 07:28:48', '2026-03-17 07:28:48'),
(3, 1, 3, '{\"action\":\"run_test\",\"test\":\"pH_test\"}', NULL, '2026-03-17 07:29:01', '2026-03-17 07:29:01'),
(4, 1, 5, '{\"action\":\"run_test\",\"test\":\"NH4_test\"}', NULL, '2026-03-17 07:29:41', '2026-03-17 07:29:41'),
(5, 1, 6, '{\"action\":\"run_test\",\"test\":\"NH2_test\"}', NULL, '2026-03-17 07:29:52', '2026-03-17 07:29:52');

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
(1, '2025_09_14_121403_create_users_table', 1),
(2, '2025_09_16_033035_remove_role_from_users_table', 1),
(3, '2025_09_16_050510_create_humidity-temperatures_table', 1),
(4, '2025_09_24_011725_drop_humidity_temperatures_table', 1),
(5, '2025_09_24_012756_create_esp_sensor_table', 1),
(6, '2025_09_24_091447_create_cache_table', 1),
(7, '2025_10_01_134747_create_tests_table', 1),
(8, '2025_10_01_144058_create_brands_table', 1),
(9, '2025_10_02_003032_create_reagents_table', 1),
(10, '2025_10_02_011416_create_brand_reagent_table', 1),
(11, '2025_10_02_022532_create_locations_table', 1),
(12, '2025_10_02_054140_create_machine_setups_table', 1),
(13, '2025_10_03_025735_drop_machine_setups_table', 1),
(14, '2025_10_03_125617_add_role_to_users_table', 1),
(15, '2025_10_03_173311_add_parent_id_to_users_table', 1),
(16, '2025_10_03_191411_create_machines_table', 1),
(17, '2025_10_03_201035_add_profile_picture_to_users_table', 1),
(18, '2025_10_04_081110_create_machine_data_table', 1),
(19, '2025_10_14_105250_remove_columns_from_machine_data_table', 1),
(20, '2025_10_14_130304_add_user_columns_to_machines_table', 1),
(21, '2025_10_16_234158_remove_name_from_machines_table', 1),
(22, '2025_10_17_022025_remove_user_columns_from_machines_table', 1),
(23, '2025_10_17_022841_rename_chipid_to_macid_in_machines_table', 1),
(24, '2025_10_17_023331_add_machine_name_column_to_machines_table', 1),
(25, '2025_10_17_024207_remove_wifi_columns_from_machines_table', 1),
(26, '2025_10_17_043634_update_mac_id_nullable_in_machines_table', 1),
(27, '2025_10_17_044718_add_auth_code_to_machines_table', 1),
(28, '2025_10_21_060055_update_machine_unique_constraints', 1),
(29, '2025_10_28_035705_create_reactor_calibrate_table', 1),
(30, '2025_10_28_045326_update_reactor_calibrate_table', 1),
(31, '2025_10_28_052735_create_cc_calibrates_table', 1),
(32, '2025_11_23_110959_create_machine_drains_table', 1),
(33, '2025_11_23_111101_create_machine_rodis_table', 1),
(34, '2025_11_23_111220_create_machine_others_table', 1),
(35, '2025_11_23_115250_create_device_command_logs_table', 1),
(36, '2025_12_09_184326_create_auto_test_schedules_table', 1),
(37, '2026_03_02_035442_remove_auth_code_from_machines_table', 1),
(38, '2026_03_02_044809_add_account_no_to_users_table', 2),
(39, '2026_03_10_035642_add_formula_to_brands_table', 3),
(40, '2026_03_16_120000_create_manual_test_protocols_table', 4),
(41, '2026_03_17_030855_add_position_to_locations_table', 5),
(42, '2026_03_17_090000_add_delete_protocol_to_manual_test_protocols_table', 6),
(43, '2026_03_19_100100_add_container_use_count_to_machines_table', 7),
(44, '2026_03_19_101500_add_container_use_last_used_at_to_machines_table', 8),
(45, '2026_03_19_102200_add_container_use_last_reset_at_to_machines_table', 9),
(46, '2026_03_19_103100_add_separate_drain_rodi_counters_to_machines_table', 10),
(47, '2026_05_09_041559_create_sessions_table', 11),
(48, '2026_05_26_194550_create_settings_table', 12);

-- --------------------------------------------------------

--
-- Table structure for table `reactor_calibrates`
--

CREATE TABLE `reactor_calibrates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `machine_id` bigint(20) UNSIGNED NOT NULL,
  `value` double NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reactor_calibrates`
--

INSERT INTO `reactor_calibrates` (`id`, `machine_id`, `value`, `created_at`, `updated_at`) VALUES
(1, 1, 10, '2026-03-11 12:10:57', '2026-03-19 20:54:59');

-- --------------------------------------------------------

--
-- Table structure for table `reagents`
--

CREATE TABLE `reagents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reagents`
--

INSERT INTO `reagents` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'RC', '2026-03-10 23:37:36', '2026-03-11 10:24:16'),
(2, 'RB', '2026-03-11 07:27:28', '2026-03-11 10:24:03'),
(3, 'RA', '2026-03-11 07:27:39', '2026-03-11 10:23:34');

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
('QlJEuoMM0C5YR4SUbdNSBbDgsf4DBhGrYr7mWSiT', 6, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoicUpkSTNidXdKa2VsckQ4QUdsM0x1cUFLeW0xZGtFblY3bTJvNHpjRSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9tYWNoaW5lcyI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjY7fQ==', 1779933278);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(2, 'app_logo', 'logos/Ou92M8ge5tWrEDb6AYJam4ka9bIuTBLeWMBrWZgJ.bmp', '2026-05-26 23:57:26', '2026-05-26 23:57:26');

-- --------------------------------------------------------

--
-- Table structure for table `tests`
--

CREATE TABLE `tests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tests`
--

INSERT INTO `tests` (`id`, `name`, `created_at`, `updated_at`) VALUES
(3, 'pH', '2026-03-10 09:45:09', '2026-03-10 09:45:09'),
(4, 'High Range pH', '2026-03-10 09:45:26', '2026-03-10 09:45:26'),
(5, 'Ammonia (NH₃/NH₄⁺)', '2026-03-10 09:45:48', '2026-03-10 09:45:48'),
(6, 'Nitrite (NO₂⁻)', '2026-03-10 09:46:09', '2026-03-10 09:46:09'),
(7, 'Nitrate (NO₃⁻)', '2026-03-10 09:46:33', '2026-03-10 09:46:33');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `account_no` varchar(255) NOT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `contact_no` varchar(255) DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `account_no`, `parent_id`, `name`, `username`, `email`, `password`, `contact_no`, `profile_picture`, `role`, `created_at`, `updated_at`) VALUES
(6, 'TEMP_6', NULL, 'Super Admin', 'sholok', 'sholok@mail.com', '$2y$12$Y/m.X9ERFtM2UTMDlDGz0OnUBPiJxIbW6smVbQ0lHGIk1doOwzuDO', '01615156777', NULL, 'Admin', '2025-10-21 01:41:37', '2025-10-21 01:42:33'),
(7, 'ACC-69A51CD43447C', NULL, 'Siddika Rahman Mukhor', 'mukhor', 'mukhor@mail.com', '$2y$12$kl3Xk73GE0I6Ovbn.bCBkuAFY42s7oLcQL0sjjfDqhXKlMwgOB696', '01715156399', NULL, 'Proprietor', '2026-03-01 23:15:00', '2026-03-01 23:15:00'),
(9, 'ACC-69A51E54B2398', NULL, 'Maha Rahman', 'maha', 'maha@mail.com', '$2y$12$/ms0VVaUAeBD4.chHeX2Fejr7b5CfiF23rhvkLJ7PpcwWG1lZVbUe', '01615156344', NULL, 'Proprietor', '2026-03-01 23:21:24', '2026-03-01 23:21:24');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `auto_test_schedules`
--
ALTER TABLE `auto_test_schedules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD KEY `brands_test_id_foreign` (`test_id`);

--
-- Indexes for table `brand_reagent`
--
ALTER TABLE `brand_reagent`
  ADD PRIMARY KEY (`id`),
  ADD KEY `brand_reagent_brand_id_foreign` (`brand_id`),
  ADD KEY `brand_reagent_reagent_id_foreign` (`reagent_id`);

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
-- Indexes for table `cc_calibrates`
--
ALTER TABLE `cc_calibrates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cc_calibrates_machine_id_foreign` (`machine_id`);

--
-- Indexes for table `device_command_logs`
--
ALTER TABLE `device_command_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `esp_sensor`
--
ALTER TABLE `esp_sensor`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `machines`
--
ALTER TABLE `machines`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `machines_user_id_machine_name_unique` (`user_id`,`machine_name`),
  ADD UNIQUE KEY `machines_chip_id_unique` (`mac_id`);

--
-- Indexes for table `machine_data`
--
ALTER TABLE `machine_data`
  ADD PRIMARY KEY (`id`),
  ADD KEY `machine_data_machine_id_foreign` (`machine_id`),
  ADD KEY `machine_data_brand_id_foreign` (`brand_id`),
  ADD KEY `machine_data_reagent_a_location_id_foreign` (`reagent_a_location_id`),
  ADD KEY `machine_data_reagent_b_location_id_foreign` (`reagent_b_location_id`),
  ADD KEY `machine_data_reagent_c_location_id_foreign` (`reagent_c_location_id`),
  ADD KEY `machine_data_reagent_d_location_id_foreign` (`reagent_d_location_id`),
  ADD KEY `machine_data_reagent_e_location_id_foreign` (`reagent_e_location_id`);

--
-- Indexes for table `machine_drains`
--
ALTER TABLE `machine_drains`
  ADD PRIMARY KEY (`id`),
  ADD KEY `machine_drains_machine_id_foreign` (`machine_id`);

--
-- Indexes for table `machine_others`
--
ALTER TABLE `machine_others`
  ADD PRIMARY KEY (`id`),
  ADD KEY `machine_others_machine_id_foreign` (`machine_id`);

--
-- Indexes for table `machine_rodis`
--
ALTER TABLE `machine_rodis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `machine_rodis_machine_id_foreign` (`machine_id`);

--
-- Indexes for table `manual_test_protocols`
--
ALTER TABLE `manual_test_protocols`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `manual_test_protocols_machine_id_test_id_unique` (`machine_id`,`test_id`),
  ADD KEY `manual_test_protocols_test_id_foreign` (`test_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reactor_calibrates`
--
ALTER TABLE `reactor_calibrates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reactor_calibrate_machine_id_foreign` (`machine_id`);

--
-- Indexes for table `reagents`
--
ALTER TABLE `reagents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reagents_name_unique` (`name`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Indexes for table `tests`
--
ALTER TABLE `tests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_parent_id_foreign` (`parent_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `auto_test_schedules`
--
ALTER TABLE `auto_test_schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `brand_reagent`
--
ALTER TABLE `brand_reagent`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `cc_calibrates`
--
ALTER TABLE `cc_calibrates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `device_command_logs`
--
ALTER TABLE `device_command_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `esp_sensor`
--
ALTER TABLE `esp_sensor`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `machines`
--
ALTER TABLE `machines`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `machine_data`
--
ALTER TABLE `machine_data`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `machine_drains`
--
ALTER TABLE `machine_drains`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `machine_others`
--
ALTER TABLE `machine_others`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `machine_rodis`
--
ALTER TABLE `machine_rodis`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `manual_test_protocols`
--
ALTER TABLE `manual_test_protocols`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `reactor_calibrates`
--
ALTER TABLE `reactor_calibrates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `reagents`
--
ALTER TABLE `reagents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tests`
--
ALTER TABLE `tests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `brands`
--
ALTER TABLE `brands`
  ADD CONSTRAINT `brands_test_id_foreign` FOREIGN KEY (`test_id`) REFERENCES `tests` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `brand_reagent`
--
ALTER TABLE `brand_reagent`
  ADD CONSTRAINT `brand_reagent_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `brand_reagent_reagent_id_foreign` FOREIGN KEY (`reagent_id`) REFERENCES `reagents` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cc_calibrates`
--
ALTER TABLE `cc_calibrates`
  ADD CONSTRAINT `cc_calibrates_machine_id_foreign` FOREIGN KEY (`machine_id`) REFERENCES `machines` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `machines`
--
ALTER TABLE `machines`
  ADD CONSTRAINT `machines_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `machine_data`
--
ALTER TABLE `machine_data`
  ADD CONSTRAINT `machine_data_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `machine_data_machine_id_foreign` FOREIGN KEY (`machine_id`) REFERENCES `machines` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `machine_data_reagent_a_location_id_foreign` FOREIGN KEY (`reagent_a_location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `machine_data_reagent_b_location_id_foreign` FOREIGN KEY (`reagent_b_location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `machine_data_reagent_c_location_id_foreign` FOREIGN KEY (`reagent_c_location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `machine_data_reagent_d_location_id_foreign` FOREIGN KEY (`reagent_d_location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `machine_data_reagent_e_location_id_foreign` FOREIGN KEY (`reagent_e_location_id`) REFERENCES `locations` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `machine_drains`
--
ALTER TABLE `machine_drains`
  ADD CONSTRAINT `machine_drains_machine_id_foreign` FOREIGN KEY (`machine_id`) REFERENCES `machines` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `machine_others`
--
ALTER TABLE `machine_others`
  ADD CONSTRAINT `machine_others_machine_id_foreign` FOREIGN KEY (`machine_id`) REFERENCES `machines` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `machine_rodis`
--
ALTER TABLE `machine_rodis`
  ADD CONSTRAINT `machine_rodis_machine_id_foreign` FOREIGN KEY (`machine_id`) REFERENCES `machines` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `manual_test_protocols`
--
ALTER TABLE `manual_test_protocols`
  ADD CONSTRAINT `manual_test_protocols_machine_id_foreign` FOREIGN KEY (`machine_id`) REFERENCES `machines` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `manual_test_protocols_test_id_foreign` FOREIGN KEY (`test_id`) REFERENCES `tests` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reactor_calibrates`
--
ALTER TABLE `reactor_calibrates`
  ADD CONSTRAINT `reactor_calibrate_machine_id_foreign` FOREIGN KEY (`machine_id`) REFERENCES `machines` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
