<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_staff();
try {
    $period = (string) ($_GET['period'] ?? 'Today');
    $today = new DateTimeImmutable('today');
    [$start, $end] = match ($period) {
        'This Week' => [$today->modify('monday this week'), $today->modify('sunday this week')],
        'This Month' => [$today->modify('first day of this month'), $today->modify('last day of this month')],
        'Custom Date' => [new DateTimeImmutable((string) ($_GET['start_date'] ?? $today->format('Y-m-d'))), new DateTimeImmutable((string) ($_GET['end_date'] ?? $today->format('Y-m-d')))],
        default => [$today, $today],
    };
    $stmt = database()->prepare("SELECT COUNT(*) total, SUM(purpose = 'Study') study, SUM(purpose = 'Borrow Book') borrow_book FROM visitor_logs WHERE visit_date BETWEEN ? AND ?");
    $stmt->execute([$start->format('Y-m-d'), $end->format('Y-m-d')]);
    json_response(true, 'Report loaded.', ['period' => $period, 'start_date' => $start->format('Y-m-d'), 'end_date' => $end->format('Y-m-d'), 'summary' => $stmt->fetch()]);
} catch (Throwable $error) { error_log($error->getMessage()); json_response(false, 'Something went wrong. Please try again.', [], 500); }
