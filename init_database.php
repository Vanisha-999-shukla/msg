<?php
/**
 * Initialize SQLite Database
 * Run this script once to create and populate the database
 */

require_once __DIR__ . '/includes/db_mysql.php';

echo "Initializing SQLite database...\n";

try {
    // Read and execute SQL schema
    $sql = file_get_contents(__DIR__ . '/schema_sqlite.sql');
    
    // Remove comments and split by semicolon
    $sql = preg_replace('/--.*$/m', '', $sql); // Remove single-line comments
    $statements = explode(';', $sql);
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            try {
                $pdo->exec($statement);
            } catch (PDOException $e) {
                // Ignore "table already exists" errors
                if (strpos($e->getMessage(), 'already exists') === false) {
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
    echo "\nDatabase location: " . __DIR__ . "/database/cbse_app.db\n";
    
} catch (PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}

