<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/helpers.php';

function require_staff(): array
{
    start_secure_session();
    if (empty($_SESSION['authenticated']) || empty($_SESSION['staff_id'])) {
        header('Location: login.php');
        exit;
    }

    try {
        $stmt = database()->prepare('SELECT id, name, email, role, status FROM staff_users WHERE id = ? LIMIT 1');
        $stmt->execute([(int) $_SESSION['staff_id']]);
        $staff = $stmt->fetch();
    } catch (Throwable $error) {
        error_log($error->getMessage());
        session_destroy();
        header('Location: login.php');
        exit;
    }

    if (!$staff || $staff['status'] !== 'active') {
        session_destroy();
        header('Location: login.php');
        exit;
    }

    return $staff;
}
