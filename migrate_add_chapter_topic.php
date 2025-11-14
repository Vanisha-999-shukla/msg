<?php
/**
 * Migration: Add chapter and topic columns to study_materials table
 * Run this once to update existing study_materials table
 */

require_once __DIR__ . '/includes/db_mysql.php';

echo "Migrating study_materials table...\n\n";

try {
    // Check if columns already exist
    $columns = $pdo->query("SHOW COLUMNS FROM study_materials")->fetchAll(PDO::FETCH_COLUMN);
    
    $hasChapter = in_array('chapter', $columns);
    $hasTopic = in_array('topic', $columns);
    
    if ($hasChapter && $hasTopic) {
        echo "✓ Chapter and topic columns already exist.\n";
        exit(0);
    }
    
    // Add chapter column if it doesn't exist
    if (!$hasChapter) {
        echo "Adding chapter column...\n";
        $pdo->exec("ALTER TABLE study_materials ADD COLUMN chapter VARCHAR(255) NOT NULL DEFAULT '' AFTER subject");
        echo "✓ Chapter column added.\n";
    } else {
        echo "✓ Chapter column already exists.\n";
    }
    
    // Add topic column if it doesn't exist
    if (!$hasTopic) {
        echo "Adding topic column...\n";
        $pdo->exec("ALTER TABLE study_materials ADD COLUMN topic VARCHAR(255) NOT NULL DEFAULT '' AFTER chapter");
        echo "✓ Topic column added.\n";
    } else {
        echo "✓ Topic column already exists.\n";
    }
    
    // Add index for chapter and topic
    try {
        $pdo->exec("ALTER TABLE study_materials ADD INDEX idx_study_materials_chapter_topic (chapter, topic)");
        echo "✓ Index added for chapter and topic.\n";
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Duplicate key name') === false) {
            throw $e;
        }
        echo "✓ Index already exists.\n";
    }
    
    echo "\n✓ Migration completed successfully!\n";
    
} catch (PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}

?>

