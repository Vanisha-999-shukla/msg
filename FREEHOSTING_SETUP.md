# Free Hosting Setup Guide (No .env Support)

This guide helps you set up the application on free hosting services that don't support `.env` files.

## Configuration Methods (Choose One)

### Method 1: config_local.php (Recommended)

1. **Copy the example file:**
   ```bash
   cp includes/config_local.php.example includes/config_local.php
   ```

2. **Edit `includes/config_local.php`** with your credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'cbse_app');
   define('DB_USERNAME', 'your_username');
   define('DB_PASSWORD', 'your_password');
   define('MONGO_URI', 'mongodb+srv://username:password@cluster.mongodb.net/');
   ```

3. **Upload the file** to your hosting (it's already protected by `.htaccess`)

### Method 2: .htaccess SetEnv (Alternative)

1. **Edit `.htaccess`** file
2. **Uncomment and set** the SetEnv directives:
   ```apache
   SetEnv DB_HOST "localhost"
   SetEnv DB_NAME "cbse_app"
   SetEnv DB_USERNAME "your_username"
   SetEnv DB_PASSWORD "your_password"
   SetEnv MONGO_URI "mongodb+srv://username:password@cluster.mongodb.net/"
   ```

### Method 3: Direct Edit (Not Recommended)

Edit the files directly:
- `includes/db_mysql.php` - Hardcode database credentials
- `includes/db_mongo.php` - Hardcode MongoDB URI

## Step-by-Step Setup

### 1. Create MySQL Database

Via cPanel or phpMyAdmin:
```sql
CREATE DATABASE cbse_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 2. Configure Database Connection

**Option A: Using config_local.php (Recommended)**
1. Copy `includes/config_local.php.example` to `includes/config_local.php`
2. Edit with your MySQL credentials
3. Upload to hosting

**Option B: Using .htaccess**
1. Edit `.htaccess` file
2. Uncomment SetEnv lines
3. Add your credentials

### 3. Configure MongoDB

Add MongoDB URI to:
- `config_local.php`: `define('MONGO_URI', 'mongodb+srv://...');`
- OR `.htaccess`: `SetEnv MONGO_URI "mongodb+srv://..."`

### 4. Upload Files

Upload all files maintaining folder structure:
- ✅ All PHP files
- ✅ `includes/` folder (with `config_local.php` if using Method 1)
- ✅ `vendor/` folder (Composer dependencies)
- ✅ `.htaccess` file
- ✅ `pages/` folder
- ✅ `uploads/` folder (empty is fine)

### 5. Set Permissions

- `uploads/` → 755
- `.htaccess` → 644
- `includes/config_local.php` → 644 (if using)

### 6. Run Setup

Visit: `yourdomain.com/setup.php`

Follow the wizard to initialize the database.

## Configuration Priority

The application checks for configuration in this order:

1. **.env file** (if available)
2. **config_local.php** (if available)
3. **.htaccess SetEnv** (if available)
4. **Default values** (localhost, root, empty password)

## Security Notes

⚠️ **Important:**
- `config_local.php` is protected by `.htaccess` (not accessible via web)
- Never commit `config_local.php` to public repositories
- Use strong passwords for database
- Keep MongoDB URI secure

## Troubleshooting

### "Database connection failed"

**Check:**
1. MySQL server is running
2. Database name is correct
3. Username and password are correct
4. Database exists
5. Credentials in `config_local.php` or `.htaccess` are correct

### "MongoDB connection failed"

**Check:**
1. MongoDB URI is set in `config_local.php` or `.htaccess`
2. MongoDB Atlas IP whitelist includes your hosting IP (or 0.0.0.0/0)
3. Connection string format is correct

### "config_local.php not found"

**Solution:**
- Create the file: Copy `config_local.php.example` to `config_local.php`
- OR use `.htaccess` SetEnv method instead

## Quick Setup Checklist

- [ ] Create MySQL database
- [ ] Copy `config_local.php.example` to `config_local.php`
- [ ] Edit `config_local.php` with your credentials
- [ ] Upload all files to hosting
- [ ] Set `uploads/` folder permissions to 755
- [ ] Visit `setup.php` and complete setup
- [ ] Test login with admin credentials

## Example config_local.php

```php
<?php
// Database
define('DB_HOST', 'localhost');
define('DB_NAME', 'cbse_app');
define('DB_USERNAME', 'myuser');
define('DB_PASSWORD', 'mypassword');

// MongoDB
define('MONGO_URI', 'mongodb+srv://user:pass@cluster.mongodb.net/');

// AWS S3 (Optional)
define('AWS_ACCESS_KEY_ID', '');
define('AWS_SECRET_ACCESS_KEY', '');
define('AWS_REGION', 'ap-south-1');
define('AWS_S3_BUCKET', '');
```

---

**Your application will work on any free hosting that supports PHP and MySQL!** 🚀

