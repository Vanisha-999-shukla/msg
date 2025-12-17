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

$mongoConnection = null;
$db = null;
$quizCollection = null;
$resultsCollection = null;

if (empty($mongoUri)) {
    // MongoDB is optional - app can work with MySQL only
    error_log("MongoDB not configured. Quiz functionality will be limited. To enable MongoDB:\n1. .env file: MONGO_URI=mongodb+srv://...\n2. includes/config_local.php: define('MONGO_URI', 'mongodb+srv://...');\nGet your connection string from MongoDB Atlas Dashboard.");
} else {
    // Clean up the URI - ensure proper format
    $mongoUri = trim($mongoUri);
    // Don't strip query parameters - they're important for connection settings
    // Just ensure URI formatting is correct
    $mongoUri = rtrim($mongoUri, '/');

    try {
        $mongoConnection = new MongoDB\Client($mongoUri, [
            'serverSelectionTimeoutMS' => 5000,
            'connectTimeoutMS' => 10000,
        ]);

        $db = $mongoConnection->cbse_data;
        $quizCollection = $db->quiz_questions;
        $resultsCollection = $db->results;
    } catch (Exception $e) {
        error_log("MongoDB connection warning: " . $e->getMessage() . ". App will work with MySQL only.");
        // MongoDB connection failed, but app can continue with MySQL
        $mongoConnection = null;
        $db = null;
        $quizCollection = null;
        $resultsCollection = null;
    }
}