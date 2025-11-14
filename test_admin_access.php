<?php

/**
 * Simple test to check admin dashboard access
 * This will show any errors that occur
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Testing Admin Dashboard Access</h2>";
echo "<pre>";

// Simulate admin login
session_start();
$_SESSION['user_id'] = 2;
$_SESSION['name'] = 'Admin User';
$_SESSION['email'] = 'admin@cbse.com';
$_SESSION['role'] = 'admin';

echo "Session set:\n";
echo "  User ID: {$_SESSION['user_id']}\n";
echo "  Role: {$_SESSION['role']}\n\n";

echo "Attempting to include admin dashboard...\n";
echo "---\n";

try {
    // Change to the directory where the admin dashboard is
    chdir(__DIR__);

    // Try to require the file
    ob_start();
    require __DIR__ . '/pages/admin/dashboard.php';
    $output = ob_get_clean();

    echo "SUCCESS: Admin dashboard loaded!\n";
    echo "Output length: " . strlen($output) . " bytes\n";
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
} catch (Error $e) {
    echo "FATAL ERROR: " . $e->getMessage() . "\n";
    echo "File: " . $e->getFile() . "\n";
    echo "Line: " . $e->getLine() . "\n";
}

echo "</pre>";
