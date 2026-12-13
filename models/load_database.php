<?php
require_once dirname(__DIR__) . '/vendor/autoload.php';

$projectRoot = dirname(__DIR__);
Dotenv\Dotenv::createImmutable($projectRoot)->safeLoad();
// The deployment-generated file overrides only PHPAuth's key, not database settings.
Dotenv\Dotenv::createMutable($projectRoot, 'phpauth.env')->safeLoad();

$host = $_ENV['BDD_HOST'] ?? 'localhost';
$dbname = $_ENV['BDD_NAME'] ?? 'Musicode';
$username = $_ENV['BDD_USER'] ?? 'root';
$password = $_ENV['BDD_PASSWORD'] ?? '';

try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    error_log('Database connection failed: ' . $exception->getMessage());
    http_response_code(500);
    exit('Impossible de se connecter à la base de données.');
}
