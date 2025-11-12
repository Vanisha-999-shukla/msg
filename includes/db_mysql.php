<?php

/**
 * SQLite3 Database Connection
 * Uses PDO with prepared statements for security
 */


// $host = getenv('DB_HOST');
// $dbname = getenv('DB_NAME');
// $username = getenv('DB_USERNAME');
// $password = getenv('DB_PASSWORD');
$dbFile = __DIR__ . '/../database/cbse_app.db';
$dbDir = dirname($dbFile);

// Create database directory if it doesn't exist
if (!is_dir($dbDir)) {
    mkdir($dbDir, 0755, true);
}

try {
    // $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password, [ ]
    $pdo = new PDO("sqlite:$dbFile", null, null, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}
