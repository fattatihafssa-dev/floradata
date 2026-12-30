<?php
// Database information

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = 'db';
$port = 3306;
$dbname = 'floradesk';
$username = 'root';
$password = getenv('DB_PASSWORD');

$dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4";

try {
    $pdo = new PDO($dsn, $username, $password);

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

//start http://localhost:8002