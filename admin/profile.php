<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
$currentAdmin = requireAdminAuth();

$profileSuccess = '';
$profileError = '';
$passwordSuccess = '';
$passwordError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    $submittedToken = $_POST['csrf_token'] ?? null;

    if (!verifyCsrfToken(is_string($submittedToken) ? $submittedToken : null)) {
        $profileError = 'Invalid security token. Please refresh the page and try again.';
    } elseif ($action === 'update_profile') {
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));

        if ($name === '' || mb_strlen($name) > 100) {
            $profileError = 'Please enter a valid name (1-100 characters).';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
            $profileError = 'Please enter a valid email address.';
        } else {
            try {
                $pdo = getDbConnection();
                $dupStmt = $pdo->prepare('SELECT id FROM admins WHERE email = :email AND id != :id LIMIT 1');
                $dupStmt->execute([
                    ':email' => $email,
                    ':id'    => (int) $currentAdmin['id'],
                ]);

                if ($dupStmt->fetch()) {
                    $profileError = 'That email address is already in use by another admin.';
                } else {
                    $updStmt = $pdo->prepare('UPDATE admins SET name = :name, email = :email WHERE id = :id');
                    $updStmt->execute([
                        ':name'  => $name,
                        ':email' => $email,
                        ':id'    => (int) $currentAdmin['id'],
                    ]);
                    $currentAdmin['name'] = $name;
                    $currentAdmin['email'] = $email;
                    $profileSuccess = 'Profile updated successfully.';
                }
            } catch (Throwable $e) {
                error_log('Profile update failed: ' . $e->getMessage());
                $profileError = 'Unable to update profile right now.';
            }
        }
    } elseif ($action === 'change_password') {
        $currentPassword = (string) ($_POST['current_password'] ?? '');
        $newPassword = (string) ($_POST['new_password'] ?? '');
        $confirmPassword = (string) ($_POST['confirm_password'] ?? '');

        if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
            $passwordError = 'All password fields are required.';
        } elseif (strlen($newPassword) < 8) {
            $passwordError = 'New password must be at least 8 characters long.';
        } elseif ($newPassword !== $confirmPassword) {
            $passwordError = 'New password and confirmation do not match.';
        } else {
            try {
                $pdo = getDbConnection();
                $stmt = $pdo->prepare('SELECT password_hash FROM admins WHERE id = :id LIMIT 1');
                $stmt->execute([':id' => (int) $currentAdmin['id']]);
                $row = $stmt->fetch();

                if (!$row || !password_verify($currentPassword, (string) $row['password_hash'])) {
                    $passwordError = 'Current password is incorrect.';
                } else {
                    $newHash = password_hash($newPassword, PASSWORD_BCRYPT);
                    $updStmt = $pdo->prepare('UPDATE admins SET password_hash = :hash WHERE id = :id');
                    $updStmt->execute([
                        ':hash' => $newHash,
                        ':id'   => (int) $currentAdmin['id'],
                    ]);
                    session_regenerate_id(true);
                    rotateCsrfToken();
                    $passwordSuccess = 'Password changed successfully.';
                }
            } catch (Throwable $e) {
                error_log('Password change failed: ' . $e->getMessage());
                $passwordError = 'Unable to update password right now.';
            }
        }
    }
}

include './header.php';
?>

<div class="row">
    <div class="col-md-4">
        <div class="card card-success card-outline">
            <div class="card-body box-profile">
                <div class="text-center">
                    <img class="profile-user-img img-fluid img-circle"
                         src="<?= htmlspecialchars($adminAvatarSrc, ENT_QUOTES, 'UTF-8') ?>"
                         alt="Admin profile picture">
                </div>

                <h3 class="profile-username text-center"><?= htmlspecialchars((string) $currentAdmin['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                <p class="text-muted text-center text-uppercase small mb-3">
                    <?= htmlspecialchars(str_replace('_', ' ', (string) $currentAdmin['role']), ENT_QUOTES, 'UTF-8') ?>
                </p>

                <ul class="list-group list-group-unbordered mb-3">
                    <li class="list-group-item d-flex justify-content-between">
                        <b>Username</b>
                        <span class="text-muted"><?= htmlspecialchars((string) $currentAdmin['username'], ENT_QUOTES, 'UTF-8') ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <b>Email</b>
                        <span class="text-muted"><?= htmlspecialchars((string) $currentAdmin['email'], ENT_QUOTES, 'UTF-8') ?></span>
                    </li>
                    <li class="list-group-item d-flex justify-content-between">
                        <b>Last Login</b>
                        <span class="text-muted"><?= !empty($currentAdmin['last_login_at']) ? htmlspecialchars((string) $currentAdmin['last_login_at'], ENT_QUOTES, 'UTF-8') : 'First session' ?></span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card card-outline card-success mb-4">
            <div class="card-header">
                <h3 class="card-title mb-0">Profile Information</h3>
            </div>
            <div class="card-body">
                <?php if ($profileSuccess !== ''): ?>
                    <div class="alert alert-success py-2 px-3 small"><?= htmlspecialchars($profileSuccess, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
                <?php if ($profileError !== ''): ?>
                    <div class="alert alert-danger py-2 px-3 small"><?= htmlspecialchars($profileError, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>

                <form method="POST" action="profile.php">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="action" value="update_profile">

                    <div class="mb-3">
                        <label for="profileName" class="form-label">Full Name</label>
                        <input type="text" id="profileName" name="name" class="form-control"
                               value="<?= htmlspecialchars((string) $currentAdmin['name'], ENT_QUOTES, 'UTF-8') ?>" required maxlength="100">
                    </div>

                    <div class="mb-3">
                        <label for="profileEmail" class="form-label">Email Address</label>
                        <input type="email" id="profileEmail" name="email" class="form-control"
                               value="<?= htmlspecialchars((string) $currentAdmin['email'], ENT_QUOTES, 'UTF-8') ?>" required maxlength="150">
                    </div>

                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-1"></i> Save Changes
                    </button>
                </form>
            </div>
        </div>

        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title mb-0">Change Password</h3>
            </div>
            <div class="card-body">
                <?php if ($passwordSuccess !== ''): ?>
                    <div class="alert alert-success py-2 px-3 small"><?= htmlspecialchars($passwordSuccess, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
                <?php if ($passwordError !== ''): ?>
                    <div class="alert alert-danger py-2 px-3 small"><?= htmlspecialchars($passwordError, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>

                <form method="POST" action="profile.php">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="action" value="change_password">

                    <div class="mb-3">
                        <label for="currentPassword" class="form-label">Current Password</label>
                        <input type="password" id="currentPassword" name="current_password" class="form-control" required autocomplete="current-password">
                    </div>

                    <div class="mb-3">
                        <label for="newPassword" class="form-label">New Password</label>
                        <input type="password" id="newPassword" name="new_password" class="form-control" required minlength="8" autocomplete="new-password">
                        <div class="form-text">Minimum 8 characters.</div>
                    </div>

                    <div class="mb-3">
                        <label for="confirmPassword" class="form-label">Confirm New Password</label>
                        <input type="password" id="confirmPassword" name="confirm_password" class="form-control" required minlength="8" autocomplete="new-password">
                    </div>

                    <button type="submit" class="btn btn-warning text-dark fw-semibold">
                        <i class="fas fa-key me-1"></i> Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include './footer.php'; ?>
