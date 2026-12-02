-- Impor file ini lewat phpMyAdmin (tab Import).
-- Database: makasi

CREATE DATABASE IF NOT EXISTS `makasi` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `makasi`;

CREATE TABLE IF NOT EXISTS `borrow_entries` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `quantity` INT UNSIGNED NOT NULL DEFAULT 1,
  `borrow_date` DATE NOT NULL,
  `return_date` DATE NOT NULL,
  `owner` VARCHAR(100) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `purpose` VARCHAR(500) NOT NULL DEFAULT '',
  `item_condition` VARCHAR(500) NOT NULL DEFAULT '',
  `image_url` MEDIUMTEXT DEFAULT NULL,
  `returned_date` DATE DEFAULT NULL,
  `last_reminded_at` DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_return_date` (`return_date`),
  KEY `idx_returned_date` (`returned_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `attendance` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `date` DATE NOT NULL,
  `session` VARCHAR(50) NOT NULL,
  `nim` VARCHAR(30) NOT NULL DEFAULT '',
  `name` VARCHAR(100) NOT NULL,
  `role` VARCHAR(100) NOT NULL DEFAULT '',
  `status` VARCHAR(20) NOT NULL DEFAULT 'Belum dicek',
  `check_in` VARCHAR(5) NOT NULL DEFAULT '',
  `check_out` VARCHAR(5) NOT NULL DEFAULT '',
  `note` VARCHAR(300) NOT NULL DEFAULT '',
  `selfie_path` VARCHAR(255) NOT NULL DEFAULT '',
  `environment_path` VARCHAR(255) NOT NULL DEFAULT '',
  `nim_key` VARCHAR(30) GENERATED ALWAYS AS (NULLIF(`nim`, '')) VIRTUAL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_date_session_nim` (`date`, `session`, `nim_key`),
  KEY `idx_date_session` (`date`, `session`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `members` (
  `nim` VARCHAR(30) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `role` VARCHAR(100) NOT NULL DEFAULT '',
  PRIMARY KEY (`nim`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `qr_sessions` (
  `date` DATE NOT NULL,
  `session` VARCHAR(50) NOT NULL,
  `token` VARCHAR(16) NOT NULL,
  `expires_at` DATETIME NOT NULL,
  PRIMARY KEY (`date`, `session`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `checkin_attempt_limits` (
  `ip_hash` CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `session_hash` CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `window_started_at` DATETIME NOT NULL,
  `failed_attempts` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `blocked_until` DATETIME DEFAULT NULL,
  PRIMARY KEY (`ip_hash`, `session_hash`),
  KEY `idx_window_started_at` (`window_started_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
