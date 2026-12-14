<?php
/**
 * Database Connection Helper (PDO)
 *
 * Uses configuration loaded from .env via includes/bootstrap.php.
 */

declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';

/**
 * Returns a shared PDO instance connected to the configured MySQL database.
 *
 * @throws RuntimeException When required database environment variables are missing or connection fails.
 */
function getDbConnection(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = (string) env('DB_HOST', '127.0.0.1');
    $port = (string) env('DB_PORT', '3306');
    $database = (string) env('DB_DATABASE', '');
    $username = (string) env('DB_USERNAME', '');
    $password = (string) env('DB_PASSWORD', '');

    if ($database === '' || $username === '') {
        throw new RuntimeException('Database configuration is incomplete. Check DB_DATABASE and DB_USERNAME in .env.');
    }

    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $database);

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        $pdo = new PDO($dsn, $username, $password, $options);
    } catch (PDOException $e) {
        error_log('Database connection error: ' . $e->getMessage());
        if ((bool) env('APP_DEBUG', false)) {
            throw new RuntimeException('Database connection failed: ' . $e->getMessage(), 0, $e);
        }
        throw new RuntimeException('Unable to connect to the database. Please check server configuration.', 0, $e);
    }

    return $pdo;
}
