<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/validation.php';

request_method('POST');
start_secure_session();
verify_csrf_token($_SERVER['HTTP_X_CSRF_TOKEN'] ?? $_POST['csrf_token'] ?? null);

try {
    [$name, $program, $year, $purpose] = validate_visit($_POST);
    $pdo = database();
    $now = new DateTimeImmutable('now', new DateTimeZone(APP_TIMEZONE));
    $visitDate = $now->format('Y-m-d');
    $visitTime = $now->format('H:i:s');

    $duplicate = $pdo->prepare(
        'SELECT id FROM visitor_logs
         WHERE student_name = ? AND program = ? AND year_level = ? AND purpose = ?
           AND created_at >= DATE_SUB(NOW(), INTERVAL 30 SECOND)
         LIMIT 1'
    );
    $duplicate->execute([$name, $program, $year, $purpose]);
    if ($duplicate->fetch()) {
        json_response(false, 'This visit was already submitted. Please wait before trying again.', [], 409);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO visitor_logs (student_name, program, year_level, purpose, visit_date, visit_time)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$name, $program, $year, $purpose, $visitDate, $visitTime]);

    json_response(true, 'Visit successfully logged.', [
        'id' => (int) $pdo->lastInsertId(),
        'student_name' => $name,
        'program' => $program,
        'year_level' => $year,
        'purpose' => $purpose,
        'visit_date' => $now->format('F j, Y'),
        'visit_time' => $now->format('g:i A'),
    ], 201);
} catch (InvalidArgumentException $error) {
    json_response(false, $error->getMessage(), [], 422);
} catch (Throwable $error) {
    error_log($error->getMessage());
    json_response(false, 'Something went wrong. Please try again.', [], 500);
}
