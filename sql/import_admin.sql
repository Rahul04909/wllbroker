-- WellBroker Admin Panel - Database & Admin Account Import Script
-- Compatible with MySQL 8.0+ / MariaDB 10.4+
--
-- Usage:
--   1. Import this file via phpMyAdmin or MySQL CLI:
--      mysql -u root -p < sql/import_admin.sql
--   2. Default admin credentials (change immediately after first login):
--      Username : admin
--      Email    : admin@wellbroker.com
--      Password : Admin@123

CREATE DATABASE IF NOT EXISTS `wellbroker`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `wellbroker`;

CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `username` VARCHAR(60) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` ENUM('super_admin', 'admin') NOT NULL DEFAULT 'admin',
  `avatar` VARCHAR(255) NOT NULL DEFAULT 'default.png',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `failed_login_attempts` INT UNSIGNED NOT NULL DEFAULT 0,
  `locked_until` DATETIME NULL DEFAULT NULL,
  `last_login_at` DATETIME NULL DEFAULT NULL,
  `last_login_ip` VARCHAR(45) NULL DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admins_username` (`username`),
  UNIQUE KEY `uq_admins_email` (`email`),
  KEY `idx_admins_is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed default Super Admin account (Password: Admin@123)
INSERT INTO `admins` (`name`, `username`, `email`, `password_hash`, `role`, `avatar`, `is_active`)
VALUES (
  'Rahul Dhiman',
  'admin',
  'admin@wellbroker.com',
  '$2y$12$hUEBcnQAYIuDtnfbCYoo0.Pq1Zl7PzGspQ2ySYz36VEfp5wpyNbnG',
  'super_admin',
  'default.png',
  1
)
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `role` = VALUES(`role`),
  `is_active` = VALUES(`is_active`);
