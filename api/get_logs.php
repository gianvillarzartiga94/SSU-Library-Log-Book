<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
$staff = require_staff();

try {
    $page = max(1, (int) ($_GET['page'] ?? 1));
    $limit = min(100, max(1, (int) ($_GET['limit'] ?? 20)));
    $conditions = [];
    $params = [];
    if (($search = trim((string) ($_GET['search'] ?? ''))) !== '') { $conditions[] = 'student_name LIKE ?'; $params[] = "%{$search}%"; }
    if (($program = (string) ($_GET['program'] ?? '')) !== '') { $conditions[] = 'program = ?'; $params[] = $program; }
    if (($purpose = (string) ($_GET['purpose'] ?? '')) !== '') { $conditions[] = 'purpose = ?'; $params[] = $purpose; }
    if (($date = (string) ($_GET['date'] ?? '')) !== '') { $conditions[] = 'visit_date = ?'; $params[] = $date; }
    $where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';
    $pdo = database();
    $count = $pdo->prepare("SELECT COUNT(*) FROM visitor_logs{$where}"); $count->execute($params);
    $total = (int) $count->fetchColumn();
    $offset = ($page - 1) * $limit;
    $stmt = $pdo->prepare("SELECT id, student_name, program, year_level, purpose, visit_date, visit_time FROM visitor_logs{$where} ORDER BY created_at DESC LIMIT {$limit} OFFSET {$offset}");
    $stmt->execute($params);
    json_response(true, 'Logs loaded.', ['records' => $stmt->fetchAll(), 'total' => $total, 'page' => $page, 'limit' => $limit, 'total_pages' => max(1, (int) ceil($total / $limit))]);
} catch (Throwable $error) {
    error_log($error->getMessage());
    json_response(false, 'Something went wrong. Please try again.', [], 500);
}
