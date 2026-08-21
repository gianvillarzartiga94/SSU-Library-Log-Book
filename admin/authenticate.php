<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';

start_secure_session();
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    header('Location: login.php');
    exit;
}

try {
    verify_csrf_token($_POST['csrf_token'] ?? null);
    $identity = trim((string) ($_POST['identity'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $stmt = database()->prepare(
        'SELECT id, name, password, role, status FROM staff_users WHERE username = ? OR email = ? LIMIT 1'
    );
    $stmt->execute([$identity, $identity]);
    $staff = $stmt->fetch();

    if (!$staff || $staff['status'] !== 'active' || !password_verify($password, $staff['password'])) {
        $_SESSION['login_error'] = 'Unable to sign in with those details.';
        header('Location: login.php');
        exit;
    }

    session_regenerate_id(true);
    $_SESSION['authenticated'] = true;
    $_SESSION['staff_id'] = (int) $staff['id'];
    $_SESSION['staff_name'] = $staff['name'];
    $_SESSION['staff_role'] = $staff['role'];
    header('Location: admin.php');
    exit;
} catch (Throwable $error) {
    error_log($error->getMessage());
    $_SESSION['login_error'] = 'Unable to sign in right now. Please try again.';
    header('Location: login.php');
    exit;
}
