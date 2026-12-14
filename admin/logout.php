<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

setAdminSecurityHeaders(true);
startAdminSession();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedToken = $_POST['csrf_token'] ?? null;

    if (verifyCsrfToken(is_string($submittedToken) ? $submittedToken : null)) {
        destroyAdminSession();
        header('Location: login.php?logged_out=1');
        exit;
    }

    // Invalid CSRF token on POST: do not silently log out an active session
    if (getAuthenticatedAdmin() !== null) {
        header('Location: index.php');
        exit;
    }
}

if (getAuthenticatedAdmin() !== null) {
    header('Location: index.php');
    exit;
}

header('Location: login.php');
exit;
