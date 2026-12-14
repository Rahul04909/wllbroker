<?php
/**
 * Admin Authentication & Session Security Helpers
 */

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/db.php';

/**
 * Determine whether the current HTTP request is over HTTPS.
 */
function isHttpsRequest(): bool
{
    if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
        return true;
    }
    if (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443) {
        return true;
    }
    if (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string) $_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https') {
        return true;
    }
    return false;
}

/**
 * Get configured admin session lifetime in seconds.
 */
function getAdminSessionLifetime(): int
{
    $lifetime = (int) env('SESSION_LIFETIME', 3600);
    return max(300, $lifetime);
}

/**
 * Send security HTTP headers (and no-cache headers for authenticated pages).
 */
function setAdminSecurityHeaders(bool $noCache = false): void
{
    if (headers_sent()) {
        return;
    }

    header('X-Frame-Options: SAMEORIGIN');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');

    if ($noCache) {
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('Expires: Thu, 01 Jan 1970 00:00:00 GMT');
    }
}

/**
 * Initialize a hardened PHP session dedicated to the admin panel.
 */
function startAdminSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $lifetime = getAdminSessionLifetime();

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    ini_set('session.cookie_httponly', '1');
    ini_set('session.gc_maxlifetime', (string) $lifetime);

    session_name('WB_ADMIN_SESSION');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => isHttpsRequest(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

/**
 * Get or generate a per-session CSRF token.
 */
function getCsrfToken(): string
{
    startAdminSession();

    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Validate a submitted CSRF token in constant time.
 */
function verifyCsrfToken(?string $token): bool
{
    startAdminSession();

    if (!is_string($token) || $token === '' || empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        return false;
    }

    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Rotate the CSRF token (e.g., on login or sensitive state change).
 */
function rotateCsrfToken(): string
{
    startAdminSession();
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}

/**
 * Compute current client User-Agent fingerprint hash.
 */
function getClientFingerprint(): string
{
    return hash('sha256', (string) ($_SERVER['HTTP_USER_AGENT'] ?? 'unknown'));
}

/**
 * Destroy the admin session and clear its cookie.
 */
function destroyAdminSession(): void
{
    startAdminSession();

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            [
                'expires'  => time() - 42000,
                'path'     => $params['path'],
                'domain'   => $params['domain'],
                'secure'   => (bool) $params['secure'],
                'httponly' => (bool) $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]
        );
    }

    session_destroy();
}

/**
 * Fetch and verify the currently authenticated admin record, or null if not authenticated.
 *
 * @param bool $timedOut Output flag set to true when the session expired due to inactivity.
 * @return array<string, mixed>|null
 */
function getAuthenticatedAdmin(bool &$timedOut = false): ?array
{
    static $cachedAdmin = null;
    static $checked = false;

    $timedOut = false;
    startAdminSession();

    if ($checked) {
        return $cachedAdmin;
    }
    $checked = true;

    if (empty($_SESSION['admin_id']) || !is_numeric($_SESSION['admin_id'])) {
        return null;
    }

    $lifetime = getAdminSessionLifetime();
    $lastActivity = (int) ($_SESSION['admin_last_activity'] ?? 0);
    if ($lastActivity > 0 && (time() - $lastActivity) > $lifetime) {
        $timedOut = true;
        destroyAdminSession();
        return null;
    }

    $expectedFingerprint = (string) ($_SESSION['admin_ua_hash'] ?? '');
    if ($expectedFingerprint === '' || !hash_equals($expectedFingerprint, getClientFingerprint())) {
        destroyAdminSession();
        return null;
    }

    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare(
            'SELECT id, name, username, email, role, avatar, is_active, last_login_at
             FROM admins
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => (int) $_SESSION['admin_id']]);
        $admin = $stmt->fetch();
    } catch (Throwable $e) {
        error_log('Admin auth check failed: ' . $e->getMessage());
        return null;
    }

    if (!$admin || (int) $admin['is_active'] !== 1) {
        destroyAdminSession();
        return null;
    }

    // Periodically regenerate session ID every 15 minutes
    $regeneratedAt = (int) ($_SESSION['admin_regenerated_at'] ?? 0);
    if ($regeneratedAt === 0 || (time() - $regeneratedAt) > 900) {
        session_regenerate_id(true);
        $_SESSION['admin_regenerated_at'] = time();
    }

    $_SESSION['admin_last_activity'] = time();
    $cachedAdmin = $admin;

    return $cachedAdmin;
}

/**
 * Enforce authentication on an admin page. Redirects to login.php if unauthenticated.
 *
 * @return array<string, mixed> The authenticated admin row.
 */
function requireAdminAuth(): array
{
    setAdminSecurityHeaders(true);

    $timedOut = false;
    $admin = getAuthenticatedAdmin($timedOut);

    if ($admin === null) {
        $loginUrl = resolveAdminUrl('login.php') . ($timedOut ? '?timeout=1' : '');
        header('Location: ' . $loginUrl);
        exit;
    }

    return $admin;
}

/**
 * Resolve a relative URL within the admin directory.
 */
function resolveAdminUrl(string $target): string
{
    $adminDir = str_replace('\\', '/', realpath(dirname(__DIR__)) ?: dirname(__DIR__));
    $scriptDir = str_replace('\\', '/', realpath(dirname($_SERVER['SCRIPT_FILENAME'] ?? '')) ?: '');

    if ($scriptDir !== '' && str_starts_with($scriptDir, $adminDir)) {
        $subPath = trim(substr($scriptDir, strlen($adminDir)), '/');
        if ($subPath !== '') {
            $depth = count(explode('/', $subPath));
            return str_repeat('../', $depth) . ltrim($target, '/');
        }
    }

    return ltrim($target, '/');
}

/**
 * Attempt to authenticate an admin by username or email and password.
 *
 * @return array{success: bool, message: string, admin: ?array<string, mixed>}
 */
function attemptAdminLogin(string $identifier, string $password): array
{
    $identifier = trim($identifier);

    if ($identifier === '' || $password === '') {
        return [
            'success' => false,
            'message' => 'Please enter both username/email and password.',
            'admin'   => null,
        ];
    }

    $pdo = getDbConnection();
    $stmt = $pdo->prepare(
        'SELECT id, name, username, email, password_hash, role, avatar, is_active,
                failed_login_attempts, locked_until
         FROM admins
         WHERE username = :username OR email = :email
         LIMIT 1'
    );
    $stmt->execute([
        ':username' => $identifier,
        ':email'    => $identifier,
    ]);
    $admin = $stmt->fetch();

    if (!$admin) {
        // Perform a dummy verify to keep response timing consistent
        password_verify($password, '$2y$12$invalidhashpaddingstringforconstanttimeverification00000');
        return [
            'success' => false,
            'message' => 'Invalid username/email or password.',
            'admin'   => null,
        ];
    }

    if ((int) $admin['is_active'] !== 1) {
        return [
            'success' => false,
            'message' => 'Your admin account has been disabled.',
            'admin'   => null,
        ];
    }

    if (!empty($admin['locked_until'])) {
        $lockedUntilTs = strtotime((string) $admin['locked_until']);
        if ($lockedUntilTs !== false && $lockedUntilTs > time()) {
            $minutesRemaining = (int) ceil(($lockedUntilTs - time()) / 60);
            return [
                'success' => false,
                'message' => sprintf('Account temporarily locked due to failed attempts. Try again in %d minute(s).', $minutesRemaining),
                'admin'   => null,
            ];
        }
    }

    if (!password_verify($password, (string) $admin['password_hash'])) {
        $maxAttempts = max(1, (int) env('ADMIN_MAX_LOGIN_ATTEMPTS', 5));
        $lockMinutes = max(1, (int) env('ADMIN_LOCKOUT_MINUTES', 15));
        $attempts = ((int) $admin['failed_login_attempts']) + 1;

        if ($attempts >= $maxAttempts) {
            $lockUntil = date('Y-m-d H:i:s', time() + ($lockMinutes * 60));
            $update = $pdo->prepare(
                'UPDATE admins
                 SET failed_login_attempts = :attempts, locked_until = :locked_until
                 WHERE id = :id'
            );
            $update->execute([
                ':attempts'     => $attempts,
                ':locked_until' => $lockUntil,
                ':id'           => (int) $admin['id'],
            ]);
            return [
                'success' => false,
                'message' => sprintf('Too many failed login attempts. Account locked for %d minute(s).', $lockMinutes),
                'admin'   => null,
            ];
        }

        $update = $pdo->prepare(
            'UPDATE admins
             SET failed_login_attempts = :attempts, locked_until = NULL
             WHERE id = :id'
        );
        $update->execute([
            ':attempts' => $attempts,
            ':id'       => (int) $admin['id'],
        ]);

        return [
            'success' => false,
            'message' => 'Invalid username/email or password.',
            'admin'   => null,
        ];
    }

    // Rehash password if PHP's default cost/algorithm updates
    if (password_needs_rehash((string) $admin['password_hash'], PASSWORD_BCRYPT)) {
        $newHash = password_hash($password, PASSWORD_BCRYPT);
        $rehashStmt = $pdo->prepare('UPDATE admins SET password_hash = :hash WHERE id = :id');
        $rehashStmt->execute([
            ':hash' => $newHash,
            ':id'   => (int) $admin['id'],
        ]);
    }

    $clientIp = substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);
    $loginUpdate = $pdo->prepare(
        'UPDATE admins
         SET failed_login_attempts = 0,
             locked_until = NULL,
             last_login_at = NOW(),
             last_login_ip = :ip
         WHERE id = :id'
    );
    $loginUpdate->execute([
        ':ip' => $clientIp !== '' ? $clientIp : null,
        ':id' => (int) $admin['id'],
    ]);

    startAdminSession();
    session_regenerate_id(true);
    rotateCsrfToken();

    $_SESSION['admin_id'] = (int) $admin['id'];
    $_SESSION['admin_role'] = (string) $admin['role'];
    $_SESSION['admin_ua_hash'] = getClientFingerprint();
    $_SESSION['admin_last_activity'] = time();
    $_SESSION['admin_regenerated_at'] = time();

    return [
        'success' => true,
        'message' => 'Login successful.',
        'admin'   => $admin,
    ];
}
