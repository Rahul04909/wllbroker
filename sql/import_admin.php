<?php
/**
 * WellBroker Admin Panel - Database Table & Default Admin Importer
 *
 * Reads database credentials from .env via includes/db.php and creates
 * the `admins` table + default super_admin account directly inside the
 * configured database (no CREATE DATABASE privilege required).
 *
 * Run via CLI:     php sql/import_admin.php
 * Or via browser:  https://yourdomain.com/sql/import_admin.php
 *
 * Security: Delete or restrict access to this file after initial setup.
 */

declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/db.php';

$isCli = (PHP_SAPI === 'cli');
$dbName = (string) env('DB_DATABASE', '');
$dbHost = (string) env('DB_HOST', '');
$status = 'success';
$messages = [];

try {
    $pdo = getDbConnection();
    $messages[] = sprintf('Connected to database "%s" on host "%s".', $dbName, $dbHost);

    $createTableSql = <<<'SQL'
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
SQL;

    $pdo->exec($createTableSql);
    $messages[] = 'Table `admins` verified/created successfully.';

    $existingCount = (int) $pdo->query('SELECT COUNT(*) FROM `admins`')->fetchColumn();

    if ($existingCount === 0) {
        $defaultPasswordHash = password_hash('Admin@123', PASSWORD_BCRYPT);
        $insertStmt = $pdo->prepare(
            'INSERT INTO `admins` (`name`, `username`, `email`, `password_hash`, `role`, `avatar`, `is_active`)
             VALUES (:name, :username, :email, :password_hash, :role, :avatar, :is_active)'
        );
        $insertStmt->execute([
            ':name'          => 'Rahul Dhiman',
            ':username'      => 'admin',
            ':email'         => 'admin@wellbroker.com',
            ':password_hash' => $defaultPasswordHash,
            ':role'          => 'super_admin',
            ':avatar'        => 'default.png',
            ':is_active'     => 1,
        ]);

        $messages[] = 'Default super_admin account created (Username: admin | Email: admin@wellbroker.com | Password: Admin@123).';
        $messages[] = 'IMPORTANT: Log in at /admin/login.php and change the default password immediately.';
    } else {
        $messages[] = sprintf('Setup already completed: `admins` table already contains %d account(s). No existing records were modified.', $existingCount);
    }
} catch (Throwable $e) {
    $status = 'error';
    $messages[] = 'Import failed: ' . $e->getMessage();
}

if ($isCli) {
    foreach ($messages as $msg) {
        echo ($status === 'error' ? '[ERROR] ' : '[OK] ') . $msg . PHP_EOL;
    }
    exit($status === 'error' ? 1 : 0);
}

header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WellBroker Admin Database Setup</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light py-5">
    <div class="container" style="max-width: 680px;">
        <div class="card shadow-sm border-0">
            <div class="card-header <?= $status === 'success' ? 'bg-success' : 'bg-danger' ?> text-white fw-semibold">
                WellBroker Admin Database Setup
            </div>
            <div class="card-body p-4">
                <ul class="list-group list-group-flush mb-3">
                    <?php foreach ($messages as $msg): ?>
                        <li class="list-group-item px-0"><?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?></li>
                    <?php endforeach; ?>
                </ul>

                <?php if ($status === 'success'): ?>
                    <div class="alert alert-warning small mb-3">
                        For security, remove or restrict access to <code>sql/import_admin.php</code> after setup is complete.
                    </div>
                    <a href="../admin/login.php" class="btn btn-success">Go to Admin Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
