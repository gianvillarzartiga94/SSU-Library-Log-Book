<?php
declare(strict_types=1);

require_once __DIR__ . '/app.php';

function database(): PDO
{
    static $pdo;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = getenv('LMS_DB_HOST') ?: '127.0.0.1';
    $port = getenv('LMS_DB_PORT') ?: '3306';
    $name = getenv('LMS_DB_NAME') ?: 'library_logbook_db';
    $user = getenv('LMS_DB_USER') ?: 'root';
    $password = getenv('LMS_DB_PASSWORD') ?: '';

    $dsn = "mysql:host={$host};port={$port};dbname={$name};charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}
