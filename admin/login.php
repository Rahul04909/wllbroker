<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

setAdminSecurityHeaders(true);
startAdminSession();

if (getAuthenticatedAdmin() !== null) {
    header('Location: index.php');
    exit;
}

$appName = (string) env('APP_NAME', 'WellBroker');
$errorMessage = '';
$infoMessage = '';
$identifier = '';

if (isset($_GET['logged_out']) && $_GET['logged_out'] === '1') {
    $infoMessage = 'You have been logged out securely.';
} elseif (isset($_GET['timeout']) && $_GET['timeout'] === '1') {
    $errorMessage = 'Your session expired due to inactivity. Please sign in again.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim((string) ($_POST['identifier'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $submittedToken = $_POST['csrf_token'] ?? null;

    if (!verifyCsrfToken(is_string($submittedToken) ? $submittedToken : null)) {
        $errorMessage = 'Invalid security token. Please refresh the page and try again.';
    } else {
        try {
            $result = attemptAdminLogin($identifier, $password);
            if ($result['success']) {
                header('Location: index.php');
                exit;
            }
            $errorMessage = $result['message'];
        } catch (Throwable $e) {
            error_log('Admin login error: ' . $e->getMessage());
            $errorMessage = (bool) env('APP_DEBUG', false)
                ? 'Database error: ' . $e->getMessage()
                : 'Unable to process login right now. Please check database configuration.';
        }
    }
}

$csrfToken = getCsrfToken();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | <?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="icon" href="./favicon.ico" type="image/x-icon">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+Pro:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body.login-page {
            background: linear-gradient(135deg, #f4f6f9 0%, #e9f5ee 100%);
            font-family: 'Source Sans Pro', sans-serif;
            min-height: 100vh;
        }
        .login-box {
            width: 400px;
            max-width: 92%;
        }
        .card-primary.card-outline {
            border-top: 4px solid #28a745;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border-radius: 8px;
        }
        .login-logo-wrap {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }
        .login-logo-wrap img {
            max-height: 48px;
            max-width: 100%;
            height: auto;
            width: auto;
            object-fit: contain;
        }
        .btn-success-wb {
            background-color: #28a745;
            border-color: #28a745;
            color: #fff;
            font-weight: 600;
            padding: 10px 16px;
        }
        .btn-success-wb:hover {
            background-color: #218838;
            border-color: #1e7e34;
            color: #fff;
        }
        .form-control:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.18);
        }
    </style>
</head>

<body class="hold-transition login-page">
    <div class="login-box">
        <div class="card card-outline card-primary">
            <div class="card-header text-center bg-white py-4">
                <div class="login-logo-wrap">
                    <img src="../asstes/images/logo-brand.png" alt="<?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?> Logo" class="bg-white p-1">
                    <span class="h5 mb-0 fw-bold text-dark"><span class="text-success">Admin</span> Panel</span>
                </div>
            </div>
            <div class="card-body p-4">
                <p class="login-box-msg text-muted">Sign in to access the admin dashboard</p>

                <?php if ($errorMessage !== ''): ?>
                    <div class="alert alert-danger alert-dismissible fade show py-2 px-3 small" role="alert">
                        <i class="fas fa-exclamation-circle me-1"></i>
                        <?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?>
                        <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if ($infoMessage !== ''): ?>
                    <div class="alert alert-success alert-dismissible fade show py-2 px-3 small" role="alert">
                        <i class="fas fa-check-circle me-1"></i>
                        <?= htmlspecialchars($infoMessage, ENT_QUOTES, 'UTF-8') ?>
                        <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <form action="login.php" method="POST" autocomplete="on" novalidate>
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

                    <div class="mb-3">
                        <label for="identifier" class="form-label small fw-semibold text-secondary">Username or Email</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-user text-muted"></i></span>
                            <input
                                type="text"
                                id="identifier"
                                name="identifier"
                                class="form-control"
                                placeholder="Enter username or email"
                                value="<?= htmlspecialchars($identifier, ENT_QUOTES, 'UTF-8') ?>"
                                required
                                autofocus
                                autocomplete="username"
                            >
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="password" class="form-label small fw-semibold text-secondary">Password</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="fas fa-lock text-muted"></i></span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control"
                                placeholder="Enter password"
                                required
                                autocomplete="current-password"
                            >
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword" aria-label="Toggle password visibility">
                                <i class="fas fa-eye" id="togglePasswordIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-success-wb">
                            <i class="fas fa-sign-in-alt me-2"></i>Sign In
                        </button>
                    </div>
                </form>

                <div class="text-center mt-4 pt-3 border-top">
                    <a href="../index.php" class="text-muted small text-decoration-none">
                        <i class="fas fa-arrow-left me-1"></i> Back to <?= htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') ?> Website
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordInput = document.getElementById('password');
            const icon = document.getElementById('togglePasswordIcon');
            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            icon.classList.toggle('fa-eye', !isPassword);
            icon.classList.toggle('fa-eye-slash', isPassword);
        });
    </script>
</body>

</html>
