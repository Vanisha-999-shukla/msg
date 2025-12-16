<?php

/**
 * MySQL Database Connection
 * Uses PDO with prepared statements for security
 * 
 * Configuration priority:
 * 1. .env file (if available)
 * 2. config_local.php (if available)
 * 3. .htaccess SetEnv (if available)
 * 4. Default values
 */

// Try to load environment variables from .env file (optional)
if (file_exists(__DIR__ . '/env_loader.php')) {
    require_once __DIR__ . '/env_loader.php';
}

// Try to load local config file (for hosting without .env support)
if (file_exists(__DIR__ . '/config_local.php')) {
    require_once __DIR__ . '/config_local.php';
}

// Get database credentials with fallback priority
$host = getenv('DB_HOST') ?: ($_ENV['DB_HOST'] ??
    (defined('DB_HOST') ? DB_HOST : 'localhost'));

$port = getenv('DB_PORT') ?: ($_ENV['DB_PORT'] ??
    (defined('DB_PORT') ? DB_PORT : '3306'));

$dbname = getenv('DB_NAME') ?: ($_ENV['DB_NAME'] ??
    (defined('DB_NAME') ? DB_NAME : 'defaultdb'));

$username = getenv('DB_USERNAME') ?: ($_ENV['DB_USERNAME'] ??
    (defined('DB_USERNAME') ? DB_USERNAME : 'rebelshub'));

$password = getenv('DB_PASSWORD') ?: ($_ENV['DB_PASSWORD'] ??
    (defined('DB_PASSWORD') ? DB_PASSWORD : 'Strong@123'));

try {
    $port = $port ?: '3306';
    if (!is_numeric($port)) {
        $port = '3306';
    }
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage() . "\n\nPlease check:\n1. MySQL server is running\n2. Database credentials (host/port/username/password) are configured correctly\n3. Database '{$dbname}' exists\n\nConfiguration methods:\n- .env file\n- includes/config_local.php\n- .htaccess SetEnv directives");
}
