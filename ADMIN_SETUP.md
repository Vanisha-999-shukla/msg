# Admin Dashboard Setup Guide

## Prerequisites

1. **AWS S3 Account** (optional but recommended)
   - Create an AWS account
   - Create an S3 bucket
   - Create IAM user with S3 permissions
   - Get Access Key ID and Secret Access Key

2. **Composer Dependencies**
   ```bash
   composer install
   ```
   This installs:
   - `aws/aws-sdk-php` - For S3 uploads
   - `phpoffice/phpspreadsheet` - For Excel parsing

## Configuration

### 1. AWS S3 Setup (Optional)

Add to your `.env` file:

```env
# AWS S3 Configuration
AWS_ACCESS_KEY_ID=your_access_key_here
AWS_SECRET_ACCESS_KEY=your_secret_key_here
AWS_REGION=ap-south-1
AWS_S3_BUCKET=your-bucket-name
```

**Note:** If S3 is not configured, files will be stored locally in the `uploads/` directory.

### 2. Database Setup

Run the migration to create the study_materials table:

```bash
php migrate_study_materials.php
```

## Admin Dashboard Features

### 1. Admin Dashboard (`pages/admin/dashboard.php`)
- View statistics (Study Materials, Quizzes, Users, Subjects)
- Quick access to upload pages
- Recent uploads display

### 2. Upload Study Material (`pages/admin/upload_material.php`)
- Upload PDF files
- Files are stored in AWS S3 (or locally if S3 not configured)
- Metadata stored in MySQL `study_materials` table
- Supports files up to 10MB

### 3. Upload MCQs (`pages/admin/upload_questions.php`)
- Upload Excel files (.xlsx or .xls)
- Parses questions and stores in MongoDB
- Excel format:
  - Column 1: Question
  - Column 2-5: Options A, B, C, D
  - Column 6: Correct Answer (must match one of the options)

## Excel File Format

Your Excel file should have this structure:

| Question | Option A | Option B | Option C | Option D | Correct Answer |
|----------|----------|----------|----------|----------|----------------|
| What is 2+2? | 3 | 4 | 5 | 6 | 4 |
| What is the capital of India? | Mumbai | Delhi | Kolkata | Chennai | Delhi |

**Important:**
- First row should be headers (will be skipped)
- Correct Answer must exactly match one of the four options
- Empty rows will be skipped
- Invalid rows will be skipped with a warning

## Access Control

- Only users with `role = 'admin'` can access admin pages
- All admin pages use `requireRole('admin')` check

## File Storage

### With AWS S3:
- Files uploaded to S3 bucket
- Public URLs stored in database
- Files accessible via S3 URLs

### Without AWS S3:
- Files stored in `uploads/` directory
- Relative URLs stored in database
- Files served from local server

## Security Notes

- File type validation (PDF for materials, Excel for questions)
- File size limits (10MB for PDFs, 5MB for Excel)
- Input sanitization
- Admin role verification
- AWS credentials stored in `.env` (not in code)

## Usage

1. Login as admin
2. Go to Admin Dashboard
3. Click "Upload Study Material" or "Upload MCQs"
4. Fill in the form and upload file
5. File is processed and stored automatically

