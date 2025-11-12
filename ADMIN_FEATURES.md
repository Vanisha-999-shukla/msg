# Admin Dashboard Features

## Overview

The Admin Dashboard provides a comprehensive interface for managing educational content, including PDF study materials and MCQ question sets.

## Features

### 1. Admin Dashboard (`pages/admin/dashboard.php`)

**Access:** Only users with `role = 'admin'` can access.

**Features:**
- **Quick Stats Cards:**
  - Total Study Materials (PDFs uploaded)
  - Total Quizzes available
  - Total Users registered
  - Total Subjects

- **Quick Actions:**
  - Upload Study Material (PDF)
  - Upload MCQs (Excel)
  - Manage Content (Subjects & Quiz Metadata)

- **Recent Activity:**
  - Recent Study Materials uploaded
  - Recent Quiz uploads from MongoDB

### 2. Upload Study Material (`pages/admin/upload_material.php`)

**Purpose:** Upload PDF files for students to download and study.

**Features:**
- Form fields:
  - Material Title
  - Class (dropdown from existing subjects)
  - Subject (dropdown from existing subjects)
  - PDF File upload (max 10MB)

**Storage:**
- Files uploaded to AWS S3 (if configured)
- Metadata stored in MySQL `study_materials` table
- Falls back to local storage if S3 not configured

**Database Schema:**
```sql
CREATE TABLE study_materials (
    id INTEGER PRIMARY KEY,
    title TEXT NOT NULL,
    class TEXT NOT NULL,
    subject TEXT NOT NULL,
    file_url TEXT NOT NULL,
    uploaded_by TEXT NOT NULL,
    uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

### 3. Upload MCQs (`pages/admin/upload_questions.php`)

**Purpose:** Bulk upload MCQ questions from Excel files.

**Features:**
- Form fields:
  - Subject (dropdown)
  - Class (dropdown)
  - Excel file upload (.xlsx or .xls, max 5MB)

**Excel Format:**
- Column A: Question
- Column B: Option A
- Column C: Option B
- Column D: Option C
- Column E: Option D
- Column F: Correct Answer (must match one of the options)

**Processing:**
1. Validates file type and size
2. Optionally uploads backup to S3
3. Parses Excel using PhpSpreadsheet
4. Validates each question row
5. Stores in MongoDB `quiz_questions` collection

**MongoDB Document Structure:**
```json
{
  "quiz_id": "mathematics_class_10_2025_abc123",
  "subject": "Mathematics",
  "class": "10",
  "questions": [
    {
      "question": "What is 2+2?",
      "options": ["3", "4", "5", "6"],
      "correct_answer": "4"
    }
  ],
  "uploaded_by": "admin@example.com",
  "uploaded_at": ISODate("2025-01-12T10:30:00Z"),
  "total_questions": 10,
  "excel_backup_url": "https://..."
}
```

### 4. Random Quiz Generator (Student Side)

**Location:** `pages/subject.php` and `pages/quiz.php`

**How it works:**
1. When a student views a subject page, the system:
   - Fetches all quizzes from MongoDB matching the subject and class
   - Displays a "Random Practice Quiz" section
   - Shows available quiz sets

2. When student clicks "Start Random Quiz":
   - Randomly selects one quiz from the matching quizzes
   - Shuffles the questions for variety
   - Presents the quiz to the student

3. After completion:
   - Results saved to MongoDB `results` collection
   - Option to take another random quiz

**Benefits:**
- Students get varied practice
- No need to manually create quiz metadata
- Questions are automatically shuffled

## Security

1. **Access Control:**
   - All admin pages use `requireRole('admin')`
   - Only authenticated admins can access

2. **File Validation:**
   - PDF files: Only `.pdf` MIME type allowed
   - Excel files: Only `.xlsx` and `.xls` allowed
   - File size limits enforced

3. **Input Sanitization:**
   - All user inputs sanitized using `e()` function
   - Prepared statements for database queries

4. **AWS Credentials:**
   - Stored in `.env` file (not in code)
   - Never exposed in error messages

## Configuration

### AWS S3 Setup (Optional)

Add to `.env`:
```env
AWS_ACCESS_KEY_ID=your_access_key
AWS_SECRET_ACCESS_KEY=your_secret_key
AWS_REGION=ap-south-1
AWS_S3_BUCKET=your-bucket-name
```

### Dependencies

Install via Composer:
```bash
composer install
```

Required packages:
- `aws/aws-sdk-php` - S3 uploads
- `phpoffice/phpspreadsheet` - Excel parsing
- `mongodb/mongodb` - MongoDB operations

## Database Setup

Run migration:
```bash
php migrate_study_materials.php
```

This creates the `study_materials` table in SQLite.

## Usage Workflow

1. **Admin logs in** → Access Admin Dashboard
2. **Upload PDFs** → Students can download study materials
3. **Upload Excel MCQs** → Questions stored in MongoDB
4. **Students take quizzes** → Can use regular quizzes or random practice quizzes
5. **Results tracked** → Stored in MongoDB for analytics

## File Structure

```
/admin/
  dashboard.php          - Main admin dashboard
  upload_material.php     - PDF upload page
  upload_questions.php    - Excel MCQ upload page

/includes/
  s3_config.php          - AWS S3 configuration
  db_mysql.php           - SQLite/MySQL connection
  db_mongo.php           - MongoDB connection

/uploads/                - Temporary file storage (before S3)
```

## Notes

- If S3 is not configured, files are stored locally in `uploads/`
- Excel files are validated row-by-row; invalid rows are skipped
- Random quizzes provide unlimited practice opportunities
- All uploads are logged with admin email/name

