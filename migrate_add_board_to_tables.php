<?php
/**
 * Migration: Add board column to subjects and study_materials tables
 * Run this once to update existing database
 */

require_once __DIR__ . '/includes/db_mysql.php';

try {
    // Check and add board column to subjects table
    $stmt = $pdo->query("SHOW COLUMNS FROM subjects LIKE 'board'");
    $columnExists = $stmt->rowCount() > 0;
    
    if (!$columnExists) {
        $pdo->exec("ALTER TABLE subjects ADD COLUMN board VARCHAR(50)");
        echo "✓ Added 'board' column to subjects table\n";
    } else {
        echo "- 'board' column already exists in subjects table\n";
    }
    
    // Check and add board column to study_materials table
    $stmt = $pdo->query("SHOW COLUMNS FROM study_materials LIKE 'board'");
    $columnExists = $stmt->rowCount() > 0;
    
    if (!$columnExists) {
        $pdo->exec("ALTER TABLE study_materials ADD COLUMN board VARCHAR(50) NOT NULL DEFAULT 'CBSE'");
        echo "✓ Added 'board' column to study_materials table\n";
        
        // Update index to include board
        try {
            $pdo->exec("DROP INDEX idx_study_materials_class_subject ON study_materials");
        } catch (PDOException $e) {
            // Index might not exist
        }
        try {
            $pdo->exec("CREATE INDEX idx_study_materials_board_class_subject ON study_materials(board, class, subject)");
            echo "✓ Updated index to include board\n";
        } catch (PDOException $e) {
            echo "- Index update: " . $e->getMessage() . "\n";
        }
    } else {
        echo "- 'board' column already exists in study_materials table\n";
    }
    
    echo "\n✓ Migration completed successfully!\n";
} catch (PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}

