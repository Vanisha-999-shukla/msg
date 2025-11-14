<?php
/**
 * Migration: Create study_materials table
 * Run this once to create the study_materials table
 */

require_once __DIR__ . '/includes/db_mysql.php';

try {
    // Create study_materials table
    $pdo->exec("CREATE TABLE IF NOT EXISTS study_materials (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        board VARCHAR(50) NOT NULL,
        class VARCHAR(50) NOT NULL,
        subject VARCHAR(255) NOT NULL,
        file_url TEXT NOT NULL,
        uploaded_by VARCHAR(255) NOT NULL,
        uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_study_materials_board_class_subject (board, class, subject)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    
    echo "✓ Study materials table created successfully!\n";
} catch (PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}

