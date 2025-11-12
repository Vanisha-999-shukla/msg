<?php

/**
 * Migration: Add board and class fields to users table
 * Run this once to update existing database
 */

require_once __DIR__ . '/includes/db_mysql.php';

try {
    // Check if columns already exist
    $columns = $pdo->query("PRAGMA table_info(users)")->fetchAll(PDO::FETCH_COLUMN, 1);

    if (!in_array('board', $columns)) {
        $pdo->exec("ALTER TABLE users ADD COLUMN board TEXT");
        echo "✓ Added 'board' column\n";
    } else {
        echo "- 'board' column already exists\n";
    }

    if (!in_array('class', $columns)) {
        $pdo->exec("ALTER TABLE users ADD COLUMN class TEXT");
        echo "✓ Added 'class' column\n";
    } else {
        echo "- 'class' column already exists\n";
    }

    echo "\n✓ Migration completed successfully!\n";
} catch (PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
