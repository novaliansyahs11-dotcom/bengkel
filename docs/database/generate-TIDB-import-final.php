<?php

$databaseFile = __DIR__ . '/../../database/database.sqlite';
$outputFile = __DIR__ . '/TIDB-import-final.sql';

if (! is_file($databaseFile)) {
    fwrite(STDERR, "SQLite source database not found: {$databaseFile}\n");
    exit(1);
}

$pdo = new PDO('sqlite:' . $databaseFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$schemas = [
    'users' => <<<'SQL'
CREATE TABLE IF NOT EXISTS `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `email` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'pelanggan') NOT NULL DEFAULT 'pelanggan',
    `phone` VARCHAR(20) NULL,
    `address` TEXT NULL,
    `email_verified_at` TIMESTAMP NULL,
    `password` VARCHAR(255) NOT NULL,
    `remember_token` VARCHAR(100) NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,
    'password_reset_tokens' => <<<'SQL'
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
    `email` VARCHAR(255) NOT NULL,
    `token` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL,
    PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,
    'mechanics' => <<<'SQL'
CREATE TABLE IF NOT EXISTS `mechanics` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(20) NULL,
    `specialization` VARCHAR(255) NULL,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,
    'services' => <<<'SQL'
CREATE TABLE IF NOT EXISTS `services` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `description` TEXT NULL,
    `estimated_price` DECIMAL(12,2) NOT NULL DEFAULT 0,
    `duration_minutes` INT UNSIGNED NOT NULL DEFAULT 60,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,
    'schedules' => <<<'SQL'
CREATE TABLE IF NOT EXISTS `schedules` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `date` DATE NOT NULL,
    `time` TIME NOT NULL,
    `capacity` INT UNSIGNED NOT NULL DEFAULT 4,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `schedules_date_time_unique` (`date`, `time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,
    'customers' => <<<'SQL'
CREATE TABLE IF NOT EXISTS `customers` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `phone` VARCHAR(20) NULL,
    `address` TEXT NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `customers_user_id_unique` (`user_id`),
    CONSTRAINT `fk_customers_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,
    'motorcycles' => <<<'SQL'
CREATE TABLE IF NOT EXISTS `motorcycles` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `customer_id` BIGINT UNSIGNED NOT NULL,
    `brand` VARCHAR(255) NOT NULL DEFAULT 'Honda',
    `type` VARCHAR(255) NOT NULL,
    `year` SMALLINT UNSIGNED NOT NULL,
    `plate_number` VARCHAR(255) NOT NULL,
    `frame_number` VARCHAR(255) NULL,
    `engine_number` VARCHAR(255) NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `motorcycles_plate_number_unique` (`plate_number`),
    CONSTRAINT `fk_motorcycles_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,
    'bookings' => <<<'SQL'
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
    `status` ENUM('menunggu','dikonfirmasi','dikerjakan','selesai','ditolak','dibatalkan') NOT NULL DEFAULT 'menunggu',
    `admin_note` TEXT NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `bookings_code_unique` (`code`),
    CONSTRAINT `fk_bookings_customer_id` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_bookings_motorcycle_id` FOREIGN KEY (`motorcycle_id`) REFERENCES `motorcycles` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_bookings_service_id` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE RESTRICT,
    CONSTRAINT `fk_bookings_mechanic_id` FOREIGN KEY (`mechanic_id`) REFERENCES `mechanics` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,
    'booking_details' => <<<'SQL'
CREATE TABLE IF NOT EXISTS `booking_details` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `booking_id` BIGINT UNSIGNED NOT NULL,
    `service_id` BIGINT UNSIGNED NOT NULL,
    `price` DECIMAL(12,2) NOT NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    CONSTRAINT `fk_booking_details_booking_id` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_booking_details_service_id` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,
    'transactions' => <<<'SQL'
CREATE TABLE IF NOT EXISTS `transactions` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `code` VARCHAR(255) NOT NULL,
    `booking_id` BIGINT UNSIGNED NOT NULL,
    `total_amount` DECIMAL(12,2) NOT NULL,
    `payment_method` ENUM('tunai','transfer') NOT NULL,
    `payment_status` ENUM('belum_bayar','lunas','dibatalkan') NOT NULL DEFAULT 'belum_bayar',
    `paid_at` TIMESTAMP NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `transactions_code_unique` (`code`),
    UNIQUE KEY `transactions_booking_id_unique` (`booking_id`),
    CONSTRAINT `fk_transactions_booking_id` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,
    'service_histories' => <<<'SQL'
CREATE TABLE IF NOT EXISTS `service_histories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `booking_id` BIGINT UNSIGNED NOT NULL,
    `motorcycle_id` BIGINT UNSIGNED NOT NULL,
    `mechanic_action` TEXT NULL,
    `total_cost` DECIMAL(12,2) NOT NULL DEFAULT 0,
    `notes` TEXT NULL,
    `created_at` TIMESTAMP NULL,
    `updated_at` TIMESTAMP NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `service_histories_booking_id_unique` (`booking_id`),
    CONSTRAINT `fk_service_histories_booking_id` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_service_histories_motorcycle_id` FOREIGN KEY (`motorcycle_id`) REFERENCES `motorcycles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
SQL,
];

$quoteValue = static function (mixed $value): string {
    if ($value === null) {
        return 'NULL';
    }
    if (is_int($value) || is_float($value)) {
        return (string) $value;
    }
    return "'" . str_replace(
        ["\\", "\0", "\n", "\r", "'", "\x1a"],
        ["\\\\", "\\0", "\\n", "\\r", "''", "\\Z"],
        (string) $value
    ) . "'";
};

$sql = "USE `bengkel`;\n\nSET NAMES utf8mb4;\n\n";
$order = array_keys($schemas);

foreach ($order as $table) {
    $sql .= "-- {$table}\n" . $schemas[$table] . "\n";

    $exists = $pdo->query(
        "SELECT COUNT(*) FROM sqlite_master WHERE type = 'table' AND name = " . $pdo->quote($table)
    )->fetchColumn();
    if (! $exists) {
        continue;
    }

    $rows = $pdo->query("SELECT * FROM `{$table}`")->fetchAll(PDO::FETCH_ASSOC);
    if (! $rows) {
        continue;
    }

    $columns = array_keys($rows[0]);
    $columnSql = implode(', ', array_map(
        static fn (string $column): string => '`' . str_replace('`', '``', $column) . '`',
        $columns
    ));

    foreach (array_chunk($rows, 100) as $chunk) {
        $valueRows = [];
        foreach ($chunk as $row) {
            $valueRows[] = '(' . implode(', ', array_map($quoteValue, array_values($row))) . ')';
        }
        $sql .= "INSERT IGNORE INTO `{$table}` ({$columnSql}) VALUES\n    ";
        $sql .= implode(",\n    ", $valueRows) . ";\n";
    }
    $sql .= "\n";
}

file_put_contents($outputFile, $sql);
echo "Created {$outputFile}\n";
echo 'Application tables: ' . count($schemas) . "\n";
