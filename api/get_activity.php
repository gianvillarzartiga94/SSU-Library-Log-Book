<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_staff();
try {
    $date = (string) ($_GET['date'] ?? (new DateTimeImmutable('today'))->format('Y-m-d'));
    $stmt = database()->prepare('SELECT HOUR(visit_time) AS visit_hour, COUNT(*) AS total FROM visitor_logs WHERE visit_date = ? GROUP BY HOUR(visit_time) ORDER BY visit_hour');
    $stmt->execute([$date]);
    json_response(true, 'Activity loaded.', ['date' => $date, 'hours' => $stmt->fetchAll()]);
} catch (Throwable $error) { error_log($error->getMessage()); json_response(false, 'Something went wrong. Please try again.', [], 500); }
