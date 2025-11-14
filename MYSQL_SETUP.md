# MySQL Database Setup Guide

## Prerequisites

- MySQL 5.7+ or MariaDB 10.2+
- PHP with PDO MySQL extension enabled
- Database credentials (host, database name, username, password)

## Configuration

### 1. Create Database

Create a MySQL database for the application:

```sql
CREATE DATABASE cbse_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Or via command line:
```bash
mysql -u root -p -e "CREATE DATABASE cbse_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 2. Configure Environment Variables

Add to your `.env` file:

```env
DB_HOST=localhost
DB_NAME=cbse_app
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 3. Initialize Database

Run the initialization script:

```bash
php init_database.php
```

This will:
- Create all required tables
- Insert sample data
- Set up the admin user

### 4. Reset Admin Password

Run the password reset script:

```bash
php reset_admin_password.php
```

This sets the admin password to `admin123` with the correct hash.

## Database Schema

### Tables

1. **users** - User accounts
   - id, name, email, password, role, board, class, created_at

2. **subjects** - Subject catalog
   - id, name, class, board

3. **quiz_meta** - Quiz metadata
   - id, title, subject_id, mongo_quiz_id

4. **study_materials** - PDF study materials
   - id, title, board, class, subject, file_url, uploaded_by, uploaded_at

## Migration from SQLite

If you're migrating from SQLite:

1. Export data from SQLite (if needed)
2. Create MySQL database
3. Run `init_database.php` to create tables
4. Import data if you have exports
5. Update `.env` file with MySQL credentials

## Troubleshooting

### Connection Errors

- **"Access denied"**: Check username and password
- **"Unknown database"**: Create the database first
- **"Can't connect"**: Check MySQL server is running

### Character Encoding

The database uses `utf8mb4` encoding to support emojis and special characters.

### Foreign Key Constraints

Foreign keys are enabled. Make sure to:
- Insert subjects before quiz_meta
- Delete quiz_meta before deleting subjects (or use CASCADE)

## Backup

To backup your database:

```bash
mysqldump -u username -p cbse_app > backup.sql
```

To restore:

```bash
mysql -u username -p cbse_app < backup.sql
```

