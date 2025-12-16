-- Create database
CREATE DATABASE IF NOT EXISTS defaultdb;
USE defaultdb;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255),
    username VARCHAR(255) UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'teacher', 'admin', 'parent') DEFAULT 'student',
    board VARCHAR(50),
    class VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Subjects table
CREATE TABLE IF NOT EXISTS subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    class VARCHAR(50) NOT NULL,
    board VARCHAR(50),
    INDEX idx_class (class),
    INDEX idx_board (board)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Messages table
CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_sender (sender_id),
    INDEX idx_receiver (receiver_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Quiz metadata table
CREATE TABLE IF NOT EXISTS quiz_meta (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    subject_id INT NOT NULL,
    mongo_quiz_id VARCHAR(255) NOT NULL,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    INDEX idx_subject (subject_id)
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

-- Insert dummy users
INSERT INTO users (name, username, email, password, role, board, class) VALUES
('John Doe', 'john_doe', 'john@example.com', '$2y$10$abcdefghijklmnopqrstuvwxyz', 'student', 'CBSE', '10'),
('Jane Smith', 'jane_smith', 'jane@example.com', '$2y$10$abcdefghijklmnopqrstuvwxyz', 'student', 'CBSE', '10'),
('Bob Wilson', 'bob_wilson', 'bob@example.com', '$2y$10$abcdefghijklmnopqrstuvwxyz', 'teacher', 'CBSE', '10'),
('Admin User', 'admin', 'admin@cbse.com', '$2y$12$Yi3BikZjsq20dQ80i4A1bORr98jtVflW3c3fc6KdMeH.cVDoxZnDG', 'admin', 'CBSE', NULL);

-- Insert dummy subjects
INSERT INTO subjects (name, class, board) VALUES
('Mathematics', '10', 'CBSE'),
('Science', '10', 'CBSE'),
('English', '10', 'CBSE'),
('Mathematics', '9', 'CBSE'),
('Science', '9', 'CBSE'),
('Social Studies', '10', 'CBSE');

-- Insert dummy messages
INSERT INTO messages (sender_id, receiver_id, message) VALUES
(1, 2, 'Hey Jane, how are you?'),
(2, 1, 'Hi John! I am doing great!'),
(1, 3, 'Bob, did you see the project update?'),
(3, 1, 'Yes, looks good to me!');

-- Insert dummy quiz metadata
INSERT INTO quiz_meta (title, subject_id, mongo_quiz_id) VALUES
('Algebra Basics', 1, 'math_class_10_1'),
('Geometry Fundamentals', 1, 'math_class_10_2'),
('Physics Fundamentals', 2, 'science_class_10_1'),
('Chemistry Basics', 2, 'science_class_10_2');