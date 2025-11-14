<?php
/**
 * Initialize MySQL Database
 * Run this script once to create and populate the database
 */

require_once __DIR__ . '/includes/db_mysql.php';

echo "Initializing MySQL database...\n";

try {
    // Read and execute SQL schema
    $sql = file_get_contents(__DIR__ . '/schema.sql');

    // Remove comments and split by semicolon
    $sql = preg_replace('/--.*$/m', '', $sql); // Remove single-line comments
    $statements = explode(';', $sql);

    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement) && !preg_match('/^(CREATE DATABASE|USE)/i', $statement)) {
            try {
                $pdo->exec($statement);
            } catch (PDOException $e) {
                // Ignore "table already exists" errors
                if (strpos($e->getMessage(), 'already exists') === false && 
                    strpos($e->getMessage(), 'Duplicate entry') === false) {
                    throw $e;
                }
            }
        }
    }

    echo "✓ Database initialized successfully!\n";
    echo "✓ Tables created\n";
    echo "✓ Sample data inserted\n";
    echo "\nDefault admin account:\n";
    echo "  Email: admin@cbse.com\n";
    echo "  Password: admin123\n";
    echo "\nNote: Run reset_admin_password.php to set the correct password hash.\n";

} catch (PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}

