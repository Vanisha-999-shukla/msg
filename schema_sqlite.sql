-- SQLite3 Database Schema for CBSE Educational Portal
-- Database: cbse_app.db

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    password TEXT NOT NULL,
    role TEXT NOT NULL DEFAULT 'student' CHECK(role IN ('student', 'teacher', 'admin')),
    board TEXT,
    class TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Subjects table
CREATE TABLE IF NOT EXISTS subjects (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    class TEXT NOT NULL
);

-- Quiz metadata table
CREATE TABLE IF NOT EXISTS quiz_meta (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    subject_id INTEGER NOT NULL,
    mongo_quiz_id TEXT NOT NULL,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
);

-- Insert sample data
INSERT OR IGNORE INTO subjects (name, class) VALUES
('Mathematics', '10'),
('Science', '10'),
('English', '10'),
('Mathematics', '9'),
('Science', '9'),
('Social Studies', '10');

-- Insert sample admin user (password: admin123)
-- Change this password after first login!
INSERT OR IGNORE INTO users (name, email, password, role) VALUES
('Admin User', 'admin@cbse.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert sample quiz metadata
-- Note: Make sure corresponding quiz exists in MongoDB with quiz_id matching mongo_quiz_id
INSERT OR IGNORE INTO quiz_meta (title, subject_id, mongo_quiz_id) VALUES
('Algebra Basics', 1, 'math_class_10_1'),
('Geometry Fundamentals', 1, 'math_class_10_2');

