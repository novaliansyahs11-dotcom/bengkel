-- Honda Bintang Motor - TiDB Cloud import script
-- Database: bengkel
-- This script creates only application tables and inserts available seed data.
-- It does not drop databases or tables and does not remove existing production data.

USE `bengkel`;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';
-- Table: users
CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `role` VARCHAR(20) NOT NULL DEFAULT 'pelanggan',
    `phone` VARCHAR(20) NULL,
    `address` TEXT NULL,
    `email_verified_at` DATETIME NULL,
    `password` VARCHAR(255) NOT NULL,
    `remember_token` VARCHAR(100) NULL,
    `created_at` DATETIME NULL,
    `updated_at` DATETIME NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT IGNORE INTO `users` (`id`, `name`, `email`, `role`, `phone`, `address`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
    (1, 'Administrator Bintang Motor', 'admin@bintangmotor.com', 'admin', '081234567890', NULL, NULL, '$2y$12$thniPEo3MtfMJk9dmB6Im.XEssHzxn9dFk5NyX.NSGAwyXh0xnbdK', NULL, '2026-12-14 12:54:19', '2026-12-14 12:54:19'),
    (2, 'Pelanggan Demo', 'pelanggan@bintangmotor.com', 'pelanggan', '081298765432', 'Jl. Raya Motor No. 10', NULL, '$2y$12$/7JbvpqzKu5ubdAcP/pF8.tPRBj3pcIpS0TXkxrnPAHdR2jV18bga', NULL, '2026-12-14 12:54:19', '2026-12-14 12:54:19');

-- Table: password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
    `email` VARCHAR(255) NOT NULL,
    `token` VARCHAR(255) NOT NULL,
    `created_at` DATETIME NULL,
    PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- Table: migrations
CREATE TABLE IF NOT EXISTS `migrations` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `migration` VARCHAR(255) NOT NULL,
    `batch` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT IGNORE INTO `migrations` (`id`, `migration`, `batch`) VALUES
    (1, '0001_01_01_000000_create_users_table', 1),
    (2, '0001_01_01_000001_create_cache_table', 1),
    (3, '0001_01_01_000002_create_jobs_table', 1),
    (4, '2026_12_14_000001_create_customers_table', 1),
    (5, '2026_12_14_000002_create_motorcycles_table', 1),
    (6, '2026_12_14_000003_create_mechanics_table', 1),
    (7, '2026_12_14_000004_create_services_table', 1),
    (8, '2026_12_14_000005_create_schedules_table', 1),
    (9, '2026_12_14_000006_create_bookings_table', 1),
    (10, '2026_12_14_000007_create_service_histories_table', 1),
    (11, '2026_12_14_000008_create_transactions_table', 1);

-- Table: mechanics
CREATE TABLE IF NOT EXISTS `mechanics` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(20) NULL,
    `specialization` VARCHAR(255) NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` DATETIME NULL,
    `updated_at` DATETIME NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT IGNORE INTO `mechanics` (`id`, `name`, `phone`, `specialization`, `is_active`, `created_at`, `updated_at`) VALUES
    (1, 'Ahmad Santoso', '081111111111', 'Mesin', 1, '2026-12-14 12:54:19', '2026-12-14 12:54:19'),
    (2, 'Dwi Prasetyo', '082222222222', 'Rem & CVT', 1, '2026-12-14 12:54:19', '2026-12-14 12:54:19'),
    (3, 'Rudi Hartono', '083333333333', 'Kelistrikan', 1, '2026-12-14 12:54:19', '2026-12-14 12:54:19');

-- Table: services
CREATE TABLE IF NOT EXISTS `services` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `estimated_price` DECIMAL(12,2) NOT NULL DEFAULT 0,
    `duration_minutes` INT UNSIGNED NOT NULL DEFAULT 60,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` DATETIME NULL,
    `updated_at` DATETIME NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT IGNORE INTO `services` (`id`, `name`, `description`, `estimated_price`, `duration_minutes`, `is_active`, `created_at`, `updated_at`) VALUES
    (1, 'Service Ringan', 'Pemeriksaan umum dan penyesuaian kendaraan', 75000, 45, 1, '2026-12-14 12:54:19', '2026-12-14 12:54:19'),
    (2, 'Service Lengkap', 'Pemeriksaan menyeluruh sistem mesin dan keselamatan', 250000, 120, 1, '2026-12-14 12:54:19', '2026-12-14 12:54:19'),
    (3, 'Ganti Oli', 'Penggantian oli mesin dengan oli berkualitas', 65000, 30, 1, '2026-12-14 12:54:19', '2026-12-14 12:54:19'),
    (4, 'Tune Up', 'Penyetelan mesin untuk performa optimal', 175000, 90, 1, '2026-12-14 12:54:19', '2026-12-14 12:54:19'),
    (5, 'Pemeriksaan Rem', 'Pemeriksaan kampas, cakram, dan sistem pengereman', 50000, 30, 1, '2026-12-14 12:54:19', '2026-12-14 12:54:19'),
    (6, 'Pemeriksaan CVT', 'Pemeriksaan dan penyetelan sistem transmisi otomatis', 85000, 60, 1, '2026-12-14 12:54:19', '2026-12-14 12:54:19');

-- Table: schedules
CREATE TABLE IF NOT EXISTS `schedules` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `date` DATE NOT NULL,
    `time` TIME NOT NULL,
    `capacity` INT UNSIGNED NOT NULL DEFAULT 4,
    `created_at` DATETIME NULL,
    `updated_at` DATETIME NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `schedules_date_time_unique` (`date`, `time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT IGNORE INTO `schedules` (`id`, `date`, `time`, `capacity`, `created_at`, `updated_at`) VALUES
    (1, '2026-12-14', '08:00', 4, '2026-12-14 12:54:19', '2026-12-14 12:54:19'),
    (2, '2026-12-14', '10:00', 4, '2026-12-14 12:54:19', '2026-12-14 12:54:19'),
    (3, '2026-12-14', '13:00', 4, '2026-12-14 12:54:19', '2026-12-14 12:54:19'),
    (4, '2026-12-14', '15:00', 4, '2026-12-14 12:54:19', '2026-12-14 12:54:19'),
    (5, '2026-12-15', '08:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (6, '2026-12-15', '10:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (7, '2026-12-15', '13:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (8, '2026-12-15', '15:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (9, '2026-12-16', '08:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (10, '2026-12-16', '10:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (11, '2026-12-16', '13:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (12, '2026-12-16', '15:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (13, '2026-12-17', '08:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (14, '2026-12-17', '10:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (15, '2026-12-17', '13:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (16, '2026-12-17', '15:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (17, '2026-12-18', '08:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (18, '2026-12-18', '10:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (19, '2026-12-18', '13:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (20, '2026-12-18', '15:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (21, '2026-12-19', '08:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (22, '2026-12-19', '10:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (23, '2026-12-19', '13:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (24, '2026-12-19', '15:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (25, '2026-12-20', '08:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (26, '2026-12-20', '10:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (27, '2026-12-20', '13:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (28, '2026-12-20', '15:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (29, '2026-12-21', '08:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (30, '2026-12-21', '10:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (31, '2026-12-21', '13:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (32, '2026-12-21', '15:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (33, '2026-12-22', '08:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (34, '2026-12-22', '10:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (35, '2026-12-22', '13:00', 4, '2026-12-14 12:54:20', '2026-12-14 12:54:20'),
    (36, '2026-12-22', '15:00', 4, '2026-12-14 12:54:21', '2026-12-14 12:54:21'),
    (37, '2026-12-23', '08:00', 4, '2026-12-14 12:54:21', '2026-12-14 12:54:21'),
    (38, '2026-12-23', '10:00', 4, '2026-12-14 12:54:21', '2026-12-14 12:54:21'),
    (39, '2026-12-23', '13:00', 4, '2026-12-14 12:54:21', '2026-12-14 12:54:21'),
    (40, '2026-12-23', '15:00', 4, '2026-12-14 12:54:21', '2026-12-14 12:54:21'),
    (41, '2026-12-24', '08:00', 4, '2026-12-14 12:54:21', '2026-12-14 12:54:21'),
    (42, '2026-12-24', '10:00', 4, '2026-12-14 12:54:21', '2026-12-14 12:54:21'),
    (43, '2026-12-24', '13:00', 4, '2026-12-14 12:54:21', '2026-12-14 12:54:21'),
    (44, '2026-12-24', '15:00', 4, '2026-12-14 12:54:21', '2026-12-14 12:54:21'),
    (45, '2026-12-25', '08:00', 4, '2026-12-14 12:54:21', '2026-12-14 12:54:21'),
    (46, '2026-12-25', '10:00', 4, '2026-12-14 12:54:21', '2026-12-14 12:54:21'),
    (47, '2026-12-25', '13:00', 4, '2026-12-14 12:54:21', '2026-12-14 12:54:21'),
    (48, '2026-12-25', '15:00', 4, '2026-12-14 12:54:21', '2026-12-14 12:54:21'),
    (49, '2026-12-26', '08:00', 4, '2026-12-14 12:54:21', '2026-12-14 12:54:21'),
    (50, '2026-12-26', '10:00', 4, '2026-12-14 12:54:21', '2026-12-14 12:54:21'),
    (51, '2026-12-26', '13:00', 4, '2026-12-14 12:54:21', '2026-12-14 12:54:21'),
    (52, '2026-12-26', '15:00', 4, '2026-12-14 12:54:21', '2026-12-14 12:54:21'),
    (53, '2026-12-27', '08:00', 4, '2026-12-14 12:54:21', '2026-12-14 12:54:21'),
    (54, '2026-12-27', '10:00', 4, '2026-12-14 12:54:21', '2026-12-14 12:54:21'),
    (55, '2026-12-27', '13:00', 4, '2026-12-14 12:54:21', '2026-12-14 12:54:21'),
    (56, '2026-12-27', '15:00', 4, '2026-12-14 12:54:21', '2026-12-14 12:54:21');

-- Table: customers
CREATE TABLE IF NOT EXISTS `customers` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `phone` VARCHAR(20) NULL,
    `address` TEXT NULL,
    `created_at` DATETIME NULL,
    `updated_at` DATETIME NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `customers_user_id_unique` (`user_id`),
    CONSTRAINT `fk_customers_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT IGNORE INTO `customers` (`id`, `user_id`, `phone`, `address`, `created_at`, `updated_at`) VALUES
    (1, 2, '081298765432', 'Jl. Raya Motor No. 10', '2026-12-14 12:54:19', '2026-12-14 12:54:19');

-- Table: motorcycles
CREATE TABLE IF NOT EXISTS `motorcycles` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `customer_id` BIGINT UNSIGNED NOT NULL,
    `brand` VARCHAR(255) NOT NULL DEFAULT 'Honda',
    `type` VARCHAR(255) NOT NULL,
    `year` SMALLINT UNSIGNED NOT NULL,
    `plate_number` VARCHAR(255) NOT NULL,
    `frame_number` VARCHAR(255) NULL,
    `engine_number` VARCHAR(255) NULL,
    `created_at` DATETIME NULL,
    `updated_at` DATETIME NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `motorcycles_plate_number_unique` (`plate_number`),
    CONSTRAINT `fk_motorcycles_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
INSERT IGNORE INTO `motorcycles` (`id`, `customer_id`, `brand`, `type`, `year`, `plate_number`, `frame_number`, `engine_number`, `created_at`, `updated_at`) VALUES
    (1, 1, 'Honda', 'Vario 160', 2024, 'B 1234 BM', 'MH1RKA214PK000001', 'K2FA1000001', '2026-12-14 12:54:19', '2026-12-14 12:54:19');

-- Table: bookings
CREATE TABLE IF NOT EXISTS `bookings` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code` VARCHAR(255) NOT NULL,
    `customer_id` BIGINT UNSIGNED NOT NULL,
    `motorcycle_id` BIGINT UNSIGNED NOT NULL,
    `service_id` BIGINT UNSIGNED NOT NULL,
    `mechanic_id` BIGINT UNSIGNED NULL,
    `booking_date` DATE NOT NULL,
    `booking_time` TIME NOT NULL,
    `complaint` TEXT NULL,
    `status` VARCHAR(20) NOT NULL DEFAULT 'menunggu',
    `admin_note` TEXT NULL,
    `created_at` DATETIME NULL,
    `updated_at` DATETIME NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `bookings_code_unique` (`code`),
    CONSTRAINT `fk_bookings_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_bookings_motorcycle_id` FOREIGN KEY (`motorcycle_id`) REFERENCES `motorcycles` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_bookings_service_id` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_bookings_mechanic_id` FOREIGN KEY (`mechanic_id`) REFERENCES `mechanics` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- Table: booking_details
CREATE TABLE IF NOT EXISTS `booking_details` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `booking_id` BIGINT UNSIGNED NOT NULL,
    `service_id` BIGINT UNSIGNED NOT NULL,
    `price` DECIMAL(12,2) NOT NULL,
    `created_at` DATETIME NULL,
    `updated_at` DATETIME NULL,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_booking_details_booking_id` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_booking_details_service_id` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- Table: service_histories
CREATE TABLE IF NOT EXISTS `service_histories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `booking_id` BIGINT UNSIGNED NOT NULL,
    `motorcycle_id` BIGINT UNSIGNED NOT NULL,
    `mechanic_action` TEXT NULL,
    `total_cost` DECIMAL(12,2) NOT NULL DEFAULT 0,
    `notes` TEXT NULL,
    `created_at` DATETIME NULL,
    `updated_at` DATETIME NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `service_histories_booking_id_unique` (`booking_id`),
    CONSTRAINT `fk_service_histories_booking_id` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_service_histories_motorcycle_id` FOREIGN KEY (`motorcycle_id`) REFERENCES `motorcycles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
-- Table: transactions
CREATE TABLE IF NOT EXISTS `transactions` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code` VARCHAR(255) NOT NULL,
    `booking_id` BIGINT UNSIGNED NOT NULL,
    `total_amount` DECIMAL(12,2) NOT NULL,
    `payment_method` VARCHAR(20) NOT NULL,
    `payment_status` VARCHAR(20) NOT NULL DEFAULT 'belum_bayar',
    `paid_at` DATETIME NULL,
    `created_at` DATETIME NULL,
    `updated_at` DATETIME NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `transactions_code_unique` (`code`),
    UNIQUE KEY `transactions_booking_id_unique` (`booking_id`),
    CONSTRAINT `fk_transactions_booking_id` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SET FOREIGN_KEY_CHECKS = 1;
