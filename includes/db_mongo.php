<?php

/**
 * MongoDB Connection
 * Requires MongoDB Atlas connection string
 * 
 * Configuration priority:
 * 1. .env file (if available)
 * 2. config_local.php (if available)
 * 3. .htaccess SetEnv (if available)
 */

// Try to load environment variables from .env file (optional)
if (file_exists(__DIR__ . '/env_loader.php')) {
    require_once __DIR__ . '/env_loader.php';
}

// Try to load local config file (for hosting without .env support)
if (file_exists(__DIR__ . '/config_local.php')) {
    require_once __DIR__ . '/config_local.php';
}

require_once __DIR__ . '/../vendor/autoload.php';

// MongoDB Atlas connection string with fallback priority
$mongoUri = getenv('MONGO_URI') ?: 
            ($_ENV['MONGO_URI'] ?? 
            (defined('MONGO_URI') ? MONGO_URI : ''));

if (empty($mongoUri)) {
    die("MongoDB connection failed: MONGO_URI not set.\n\nPlease configure MongoDB URI using one of these methods:\n1. .env file: MONGO_URI=mongodb+srv://...\n2. includes/config_local.php: define('MONGO_URI', 'mongodb+srv://...');\n3. .htaccess: SetEnv MONGO_URI \"mongodb+srv://...\"\n\nGet your connection string from MongoDB Atlas Dashboard.");
}

// Clean up the URI - ensure proper format
$mongoUri = trim($mongoUri);
// Remove query parameters if they cause issues (appName, etc.)
if (strpos($mongoUri, '?') !== false) {
    $mongoUri = strtok($mongoUri, '?');
}
// Ensure URI ends with / (but not //)
$mongoUri = rtrim($mongoUri, '/') . '/';

try {
    $client = new MongoDB\Client($mongoUri, [
        'serverSelectionTimeoutMS' => 5000,
    ]);

    $db = $client->cbse_data;
    $quizCollection = $db->quiz_questions;
    $resultsCollection = $db->results;
} catch (Exception $e) {
    $errorMsg = $e->getMessage();
    // Don't expose the full URI in error messages for security
    $displayUri = preg_replace('/(mongodb\+srv:\/\/)([^:]+):([^@]+)@/', '$1***:***@', $mongoUri);
    die("MongoDB connection failed: " . $errorMsg . "\n\nURI used: " . $displayUri . "\n\nPlease check:\n1. Your MongoDB Atlas cluster is running\n2. Your IP address is whitelisted in MongoDB Atlas\n3. Your connection string is correct in .env file");
}
