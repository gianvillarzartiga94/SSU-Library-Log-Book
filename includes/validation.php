<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';

function validate_visit(array $input): array
{
    $name = trim((string) ($input['student_name'] ?? ''));
    $program = (string) ($input['program'] ?? '');
    $year = (string) ($input['year_level'] ?? '');
    $purpose = (string) ($input['purpose'] ?? '');

    if ($name === '' || mb_strlen($name) < 2 || mb_strlen($name) > 150) {
        throw new InvalidArgumentException('Please provide a valid student name.');
    }
    if (!in_array($program, ALLOWED_PROGRAMS, true)) {
        throw new InvalidArgumentException('Please select a valid program.');
    }
    if (!in_array($year, ALLOWED_YEAR_LEVELS, true)) {
        throw new InvalidArgumentException('Please select a valid year level.');
    }
    if (!in_array($purpose, ALLOWED_PURPOSES, true)) {
        throw new InvalidArgumentException('Please select a valid visit purpose.');
    }

    return [$name, $program, $year, $purpose];
}
