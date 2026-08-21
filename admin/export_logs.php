<?php
declare(strict_types=1);
require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$conditions = [];
$params = [];
if (($search = trim((string) ($_GET['search'] ?? ''))) !== '') { $conditions[] = 'student_name LIKE ?'; $params[] = "%{$search}%"; }
foreach (['program', 'purpose'] as $field) { if (($value = (string) ($_GET[$field] ?? '')) !== '') { $conditions[] = "{$field} = ?"; $params[] = $value; } }
if (($date = (string) ($_GET['date'] ?? '')) !== '') { $conditions[] = 'visit_date = ?'; $params[] = $date; }
$where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';
$stmt = database()->prepare("SELECT student_name, program, year_level, purpose, visit_date, visit_time FROM visitor_logs{$where} ORDER BY created_at DESC");
$stmt->execute($params);
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="library-visitor-logs.csv"');
$output = fopen('php://output', 'w');
fputcsv($output, ['Student Name', 'Program/Course', 'Year Level', 'Purpose', 'Date', 'Time']);
foreach ($stmt as $row) { fputcsv($output, [$row['student_name'], $row['program'], $row['year_level'], $row['purpose'], $row['visit_date'], $row['visit_time']]); }
fclose($output);
