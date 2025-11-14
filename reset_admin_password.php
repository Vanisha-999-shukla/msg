<?php
/**
 * Reset Admin Password Script
 * Run this to reset the admin password to 'admin123'
 */

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db_mysql.php';

$adminEmail = 'admin@cbse.com';
$newPassword = 'admin123';

echo "Resetting admin password...\n";

// Generate new password hash
$passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);

// Update admin password
$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
$stmt->execute([$passwordHash, $adminEmail]);

if ($stmt->rowCount() > 0) {
    echo "✓ Password updated successfully!\n";
    echo "\n";
    echo "Admin credentials:\n";
    echo "  Email: {$adminEmail}\n";
    echo "  Password: {$newPassword}\n";
    echo "\n";
    
    // Verify the password
    $stmt = $pdo->prepare("SELECT password FROM users WHERE email = ?");
    $stmt->execute([$adminEmail]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($newPassword, $user['password'])) {
        echo "✓ Password verification: SUCCESS\n";
    } else {
        echo "✗ Password verification: FAILED\n";
    }
} else {
    echo "✗ No admin user found with email: {$adminEmail}\n";
    echo "Creating admin user...\n";
    
    // Create admin user if it doesn't exist
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->execute(['Admin User', $adminEmail, $passwordHash, 'admin']);
    
    echo "✓ Admin user created!\n";
    echo "\n";
    echo "Admin credentials:\n";
    echo "  Email: {$adminEmail}\n";
    echo "  Password: {$newPassword}\n";
}

?>

