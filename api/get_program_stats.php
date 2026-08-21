<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_staff();
try {
    $date = (string) ($_GET['date'] ?? (new DateTimeImmutable('today'))->format('Y-m-d'));
    $stmt = database()->prepare('SELECT program, COUNT(*) AS total FROM visitor_logs WHERE visit_date = ? GROUP BY program ORDER BY total DESC');
    $stmt->execute([$date]);
    json_response(true, 'Program statistics loaded.', ['date' => $date, 'programs' => $stmt->fetchAll()]);
} catch (Throwable $error) { error_log($error->getMessage()); json_response(false, 'Something went wrong. Please try again.', [], 500); }
