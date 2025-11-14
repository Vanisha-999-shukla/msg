<?php
/**
 * Migration: Add document_type column to study_materials table
 * Run this once to update existing study_materials table
 */

require_once __DIR__ . '/includes/db_mysql.php';

echo "Migrating study_materials table to add document_type...\n\n";

try {
    // Check if column already exists
    $columns = $pdo->query("SHOW COLUMNS FROM study_materials")->fetchAll(PDO::FETCH_COLUMN);
    
    $hasDocumentType = in_array('document_type', $columns);
    
    if ($hasDocumentType) {
        echo "✓ Document type column already exists.\n";
        exit(0);
    }
    
    // Add document_type column
    echo "Adding document_type column...\n";
    $pdo->exec("ALTER TABLE study_materials ADD COLUMN document_type ENUM('syllabus', 'sample_papers', 'pyqs', 'mock_tests', 'quizzes') NOT NULL DEFAULT 'syllabus' AFTER topic");
    echo "✓ Document type column added.\n";
    
    // Add index for document_type
    try {
        $pdo->exec("ALTER TABLE study_materials ADD INDEX idx_study_materials_document_type (document_type)");
        echo "✓ Index added for document_type.\n";
    } catch (PDOException $e) {
        if (strpos($e->getMessage(), 'Duplicate key name') === false) {
            throw $e;
        }
        echo "✓ Index already exists.\n";
    }
    
    // Update existing records to have a default document type
    $pdo->exec("UPDATE study_materials SET document_type = 'syllabus' WHERE document_type IS NULL OR document_type = ''");
    echo "✓ Updated existing records with default document type.\n";
    
    echo "\n✓ Migration completed successfully!\n";
    
} catch (PDOException $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}

?>

