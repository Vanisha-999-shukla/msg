-- MySQL Database Schema for CBSE Educational Portal
-- Database: cbse_app

-- CREATE DATABASE IF NOT EXISTS cbse_app;
-- USE cbse_app;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'teacher', 'admin') DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Subjects table
CREATE TABLE IF NOT EXISTS subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    class VARCHAR(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Quiz metadata table
CREATE TABLE IF NOT EXISTS quiz_meta (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    subject_id INT NOT NULL,
    mongo_quiz_id VARCHAR(255) NOT NULL,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data
INSERT INTO subjects (name, class) VALUES
('Mathematics', '10'),
('Science', '10'),
('English', '10'),
('Mathematics', '9'),
('Science', '9'),
('Social Studies', '10');

-- Insert sample admin user (password: admin123)
-- Change this password after first login!
INSERT INTO users (name, email, password, role) VALUES
('Admin User', 'admin@cbse.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert sample quiz metadata
-- Note: Make sure corresponding quiz exists in MongoDB with quiz_id matching mongo_quiz_id
INSERT INTO quiz_meta (title, subject_id, mongo_quiz_id) VALUES
('Algebra Basics', 1, 'math_class_10_1'),
('Geometry Fundamentals', 1, 'math_class_10_2');

