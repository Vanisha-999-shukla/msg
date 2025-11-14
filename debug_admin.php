<?php
/**
 * Debug script to check admin access
 * Access this file directly to see what's happening
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db_mysql.php';

echo "<h1>Admin Access Debug</h1>";
echo "<pre>";

echo "=== Session Information ===\n";
echo "Session ID: " . session_id() . "\n";
echo "User ID: " . ($_SESSION['user_id'] ?? 'NOT SET') . "\n";
echo "User Name: " . ($_SESSION['name'] ?? 'NOT SET') . "\n";
echo "User Email: " . ($_SESSION['email'] ?? 'NOT SET') . "\n";
echo "User Role: " . ($_SESSION['role'] ?? 'NOT SET') . "\n";
echo "\n";

echo "=== Authentication Checks ===\n";
echo "Is Logged In: " . (isLoggedIn() ? 'YES' : 'NO') . "\n";
echo "Current Role: " . (getUserRole() ?? 'NULL') . "\n";
echo "Is Admin: " . (getUserRole() === 'admin' ? 'YES' : 'NO') . "\n";
echo "\n";

echo "=== Database Check ===\n";
try {
    $stmt = $pdo->query("SELECT id, email, name, role FROM users WHERE role = 'admin'");
    $admins = $stmt->fetchAll();
    echo "Admin users in database:\n";
    foreach ($admins as $admin) {
        echo "  - ID: {$admin['id']}, Email: {$admin['email']}, Name: {$admin['name']}, Role: {$admin['role']}\n";
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
echo "\n";

echo "=== File Checks ===\n";
$adminDashboard = __DIR__ . '/pages/admin/dashboard.php';
echo "Admin dashboard file exists: " . (file_exists($adminDashboard) ? 'YES' : 'NO') . "\n";
echo "Admin dashboard path: " . $adminDashboard . "\n";
echo "File is readable: " . (is_readable($adminDashboard) ? 'YES' : 'NO') . "\n";
echo "\n";

echo "=== URL Generation ===\n";
echo "BASE_URL: " . BASE_URL . "\n";
echo "Admin Dashboard URL: " . url('pages/admin/dashboard.php') . "\n";
echo "\n";

echo "=== Test requireRole ===\n";
if (isLoggedIn()) {
    if (getUserRole() === 'admin') {
        echo "✓ User is logged in as admin - should be able to access admin portal\n";
        echo "\n";
        echo "<a href='" . url('pages/admin/dashboard.php') . "'>Try accessing Admin Dashboard</a>\n";
    } else {
        echo "✗ User is logged in but NOT as admin\n";
        echo "Current role: " . getUserRole() . "\n";
        echo "Expected role: admin\n";
    }
} else {
    echo "✗ User is NOT logged in\n";
    echo "<a href='" . url('pages/login.php') . "'>Go to Login Page</a>\n";
}

echo "</pre>";
?>

