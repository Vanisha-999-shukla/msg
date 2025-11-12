<?php

/**
 * MongoDB Connection
 * Requires MongoDB Atlas connection string
 */

// Load environment variables from .env file
require_once __DIR__ . '/env_loader.php';
require_once __DIR__ . '/../vendor/autoload.php';

// MongoDB Atlas connection string
// Get from environment variable or use default
$mongoUri = getenv('MONGO_URI') ?: ($_ENV['MONGO_URI'] ?? '');

if (empty($mongoUri)) {
    die("MongoDB connection failed: MONGO_URI not set. Please add it to your .env file.");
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
