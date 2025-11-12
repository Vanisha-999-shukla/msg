<?php

/**
 * Application Configuration
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set BASE_URL constant - auto-detect based on script location
if (!defined('BASE_URL')) {
    $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';

    // Get the script directory
    $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '/');

    // If we're in pages/ or includes/, go up one level
    if (strpos($scriptDir, '/pages') !== false || strpos($scriptDir, '/includes') !== false) {
        $scriptDir = dirname($scriptDir);
    }

    // Normalize the path
    $scriptDir = rtrim($scriptDir, '/');
    if ($scriptDir === '' || $scriptDir === '.') {
        $scriptDir = '';
    }

    define('BASE_URL', $protocol . '://' . $host . $scriptDir . '/');
}

// Helper function to generate URLs
function url($path = '')
{
    $path = ltrim($path, '/');
    return BASE_URL . $path;
}

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Helper function to check if user is logged in
function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

// Helper function to get current user role
function getUserRole()
{
    return $_SESSION['role'] ?? null;
}

// Helper function to require login
function requireLogin()
{
    if (!isLoggedIn()) {
        header('Location: ' . url('pages/login.php'));
        exit;
    }
}

// Helper function to require specific role
function requireRole($requiredRole)
{
    requireLogin();
    if (getUserRole() !== $requiredRole) {
        header('Location: ' . url('pages/dashboard.php'));
        exit;
    }
}

// Helper function to sanitize output
function e($string)
{
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}
