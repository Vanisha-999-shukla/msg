<?php
/**
 * Migration: Create study_materials table
 * Run this once to create the study_materials table
 */

require_once __DIR__ . '/includes/db_mysql.php';

try {
    // Create study_materials table
    $pdo->exec("CREATE TABLE IF NOT EXISTS study_materials (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        class TEXT NOT NULL,
        subject TEXT NOT NULL,
        file_url TEXT NOT NULL,
        uploaded_by TEXT NOT NULL,
        uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");
    
    // Create index for faster queries
    try {
        $pdo->exec("CREATE INDEX IF NOT EXISTS idx_study_materials_class_subject ON study_materials(class, subject)");
    } catch (Exception $e) {
        // Index might already exist
    }
    
    echo "✓ Study materials table created successfully!\n";
} catch (PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}

