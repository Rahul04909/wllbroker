<?php
/**
 * Application Bootstrap
 *
 * Loads Composer autoloader and environment variables via vlucas/phpdotenv.
 */

declare(strict_types=1);

if (defined('WB_BOOTSTRAPPED')) {
    return;
}
define('WB_BOOTSTRAPPED', true);
define('WB_ROOT_PATH', dirname(__DIR__));

$autoloadPath = WB_ROOT_PATH . '/vendor/autoload.php';
if (!file_exists($autoloadPath)) {
    throw new RuntimeException('Composer autoloader not found. Run "composer install" in project root.');
}
require_once $autoloadPath;

if (!function_exists('env')) {
    /**
     * Retrieve an environment variable with type normalization and default fallback.
     *
     * @param string $key
     * @param mixed  $default
     * @return mixed
     */
    function env(string $key, mixed $default = null): mixed
    {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);

        if ($value === false || $value === null) {
            return $default;
        }

        if (!is_string($value)) {
            return $value;
        }

        $trimmed = trim($value);
        $lower = strtolower($trimmed);

        return match ($lower) {
            'true', '(true)' => true,
            'false', '(false)' => false,
            'empty', '(empty)' => '',
            'null', '(null)' => null,
            default => $trimmed,
        };
    }
}

$dotenv = Dotenv\Dotenv::createImmutable(WB_ROOT_PATH);
$dotenv->safeLoad();

$timezone = (string) env('APP_TIMEZONE', 'UTC');
if ($timezone !== '') {
    date_default_timezone_set($timezone);
}

$debug = (bool) env('APP_DEBUG', false);
if ($debug) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_STRICT);
}
