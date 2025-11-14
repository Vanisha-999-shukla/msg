-- MySQL Database Schema for CBSE Educational Portal
-- Database: cbse_app

CREATE DATABASE IF NOT EXISTS cbse_app;
USE cbse_app;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'teacher', 'admin', 'parent') DEFAULT 'student',
    board VARCHAR(50),
    class VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Subjects table
CREATE TABLE IF NOT EXISTS subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    class VARCHAR(50) NOT NULL,
    board VARCHAR(50)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Quiz metadata table
CREATE TABLE IF NOT EXISTS quiz_meta (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    subject_id INT NOT NULL,
    mongo_quiz_id VARCHAR(255) NOT NULL,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Study materials table
CREATE TABLE IF NOT EXISTS study_materials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    board VARCHAR(50) NOT NULL,
    class VARCHAR(50) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    chapter VARCHAR(255) NOT NULL,
    topic VARCHAR(255) NOT NULL,
    document_type ENUM('syllabus', 'sample_papers', 'pyqs', 'mock_tests', 'quizzes') NOT NULL DEFAULT 'syllabus',
    file_url TEXT NOT NULL,
    uploaded_by VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_study_materials_board_class_subject (board, class, subject),
    INDEX idx_study_materials_chapter_topic (chapter, topic),
    INDEX idx_study_materials_document_type (document_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data
INSERT IGNORE INTO subjects (name, class, board) VALUES
('Mathematics', '10', 'CBSE'),
('Science', '10', 'CBSE'),
('English', '10', 'CBSE'),
('Mathematics', '9', 'CBSE'),
('Science', '9', 'CBSE'),
('Social Studies', '10', 'CBSE');

-- Insert sample admin user (password: admin123)
-- Change this password after first login!
-- Note: Password hash will be updated by reset_admin_password.php
INSERT IGNORE INTO users (name, email, password, role) VALUES
('Admin User', 'admin@cbse.com', '$2y$12$Yi3BikZjsq20dQ80i4A1bORr98jtVflW3c3fc6KdMeH.cVDoxZnDG', 'admin');

-- Insert sample quiz metadata
-- Note: Make sure corresponding quiz exists in MongoDB with quiz_id matching mongo_quiz_id
INSERT IGNORE INTO quiz_meta (title, subject_id, mongo_quiz_id) VALUES
('Algebra Basics', 1, 'math_class_10_1'),
('Geometry Fundamentals', 1, 'math_class_10_2');

