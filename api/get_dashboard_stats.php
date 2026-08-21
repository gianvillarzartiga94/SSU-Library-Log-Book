<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_staff();
try {
    $pdo = database();
    $today = (new DateTimeImmutable('today'))->format('Y-m-d');
    $yesterday = (new DateTimeImmutable('yesterday'))->format('Y-m-d');
    $get = static function (string $sql, array $params = []) use ($pdo): int { $stmt = $pdo->prepare($sql); $stmt->execute($params); return (int) $stmt->fetchColumn(); };
    $total = $get('SELECT COUNT(*) FROM visitor_logs WHERE visit_date = ?', [$today]);
    $yesterdayTotal = $get('SELECT COUNT(*) FROM visitor_logs WHERE visit_date = ?', [$yesterday]);
    json_response(true, 'Dashboard statistics loaded.', ['today' => $total, 'study' => $get("SELECT COUNT(*) FROM visitor_logs WHERE visit_date = ? AND purpose = 'Study'", [$today]), 'borrow_book' => $get("SELECT COUNT(*) FROM visitor_logs WHERE visit_date = ? AND purpose = 'Borrow Book'", [$today]), 'yesterday' => $yesterdayTotal, 'change_percent' => $yesterdayTotal ? round((($total - $yesterdayTotal) / $yesterdayTotal) * 100, 1) : 0]);
} catch (Throwable $error) { error_log($error->getMessage()); json_response(false, 'Something went wrong. Please try again.', [], 500); }
