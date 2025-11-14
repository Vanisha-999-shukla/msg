# Migration from SQLite to MySQL

## Summary of Changes

The application has been updated to use **MySQL** instead of SQLite. All database-related code has been migrated.

## What Changed

### 1. Database Connection (`includes/db_mysql.php`)
- ✅ Changed from SQLite to MySQL PDO connection
- ✅ Now reads credentials from `.env` file:
  - `DB_HOST` (default: localhost)
  - `DB_NAME` (default: cbse_app)
  - `DB_USERNAME` (default: root)
  - `DB_PASSWORD` (default: empty)

### 2. Database Schema (`schema.sql`)
- ✅ Updated to MySQL syntax:
  - `INTEGER PRIMARY KEY AUTOINCREMENT` → `INT AUTO_INCREMENT PRIMARY KEY`
  - `TEXT` → `VARCHAR(255)` or `TEXT` (for longer content)
  - `DATETIME` → `TIMESTAMP`
  - Added `ENGINE=InnoDB` and `CHARSET=utf8mb4`
  - Added `board` column to all relevant tables
  - Updated `INSERT OR IGNORE` → `INSERT IGNORE`

### 3. Migration Scripts
- ✅ `init_database.php` - Now uses MySQL schema
- ✅ `migrate_study_materials.php` - Updated for MySQL
- ✅ `migrate_add_board_to_tables.php` - Updated for MySQL (uses `SHOW COLUMNS` instead of `PRAGMA`)

### 4. Query Updates
- ✅ `CAST(class AS INTEGER)` → `class + 0` (MySQL numeric conversion)
- ✅ All table creation queries updated to MySQL syntax
- ✅ Index creation updated for MySQL

### 5. Setup & Verification
- ✅ `setup.php` - Checks for `pdo_mysql` instead of `pdo_sqlite`
- ✅ `verify_deployment.php` - Updated for MySQL
- ✅ `check_setup.php` - Updated for MySQL connection check

### 6. Admin Pages
- ✅ `upload_material.php` - Table creation uses MySQL syntax
- ✅ `upload_questions.php` - No changes needed (uses MongoDB)

## Setup Instructions

### 1. Create MySQL Database

```sql
CREATE DATABASE cbse_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Configure `.env` File

Add to your `.env` file:

```env
DB_HOST=localhost
DB_NAME=cbse_app
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 3. Initialize Database

```bash
php init_database.php
```

### 4. Reset Admin Password

```bash
php reset_admin_password.php
```

## Key Differences: SQLite vs MySQL

| Feature | SQLite | MySQL |
|---------|--------|-------|
| Primary Key | `INTEGER PRIMARY KEY AUTOINCREMENT` | `INT AUTO_INCREMENT PRIMARY KEY` |
| Text Type | `TEXT` | `VARCHAR(255)` or `TEXT` |
| Date/Time | `DATETIME` | `TIMESTAMP` |
| Check Columns | `PRAGMA table_info()` | `SHOW COLUMNS` |
| Numeric Cast | `CAST(class AS INTEGER)` | `class + 0` |
| Insert Ignore | `INSERT OR IGNORE` | `INSERT IGNORE` |
| Index Creation | `CREATE INDEX IF NOT EXISTS` | `CREATE INDEX` (drop first if exists) |

## Files Modified

- ✅ `includes/db_mysql.php` - Database connection
- ✅ `schema.sql` - MySQL schema
- ✅ `init_database.php` - Initialization script
- ✅ `migrate_study_materials.php` - Migration script
- ✅ `migrate_add_board_to_tables.php` - Board migration
- ✅ `setup.php` - Web setup wizard
- ✅ `verify_deployment.php` - Deployment verification
- ✅ `check_setup.php` - Setup check
- ✅ `pages/admin/upload_material.php` - Table creation
- ✅ `pages/admin/upload_questions.php` - Query updates
- ✅ `pages/register.php` - Query updates

## Notes

- The `database/` folder is no longer needed (SQLite files were stored there)
- All data is now stored in MySQL server
- Make sure MySQL server is running before using the application
- Backup your MySQL database regularly

## Troubleshooting

### "Access denied" error
- Check MySQL username and password in `.env`
- Verify MySQL user has permissions on the database

### "Unknown database" error
- Create the database first: `CREATE DATABASE cbse_app;`

### "Can't connect to MySQL server"
- Check MySQL server is running
- Verify `DB_HOST` is correct

