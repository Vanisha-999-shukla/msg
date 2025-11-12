# Quick Setup Guide

## Step-by-Step Installation

### 1. Install Composer Dependencies

```bash
cd /Users/utkrisht/Projects/mcg
composer install
```

### 2. Setup SQLite Database

Initialize the database with one command:

```bash
php init_database.php
```

This will:
- Create `database/cbse_app.db` file
- Create all required tables (users, subjects, quiz_meta)
- Insert sample subjects and admin user

**No configuration needed!** SQLite is file-based and works out of the box.

**Default Admin Account:**
- Email: `admin@cbse.com`
- Password: `admin123`

⚠️ **Important:** Change the admin password after first login!

### 4. Setup MongoDB Atlas

1. **Create Account**: Go to [mongodb.com/cloud/atlas](https://www.mongodb.com/cloud/atlas)

2. **Create Cluster**: 
   - Click "Build a Database"
   - Choose FREE tier (M0)
   - Select a region close to you
   - Click "Create"

3. **Create Database User**:
   - Go to "Database Access"
   - Click "Add New Database User"
   - Username: `cbse_user` (or your choice)
   - Password: Generate or create one
   - **Save the password!**
   - Click "Add User"

4. **Whitelist IP Address**:
   - Go to "Network Access"
   - Click "Add IP Address"
   - Click "Allow Access from Anywhere" (for development)
   - Or add your specific IP

5. **Get Connection String**:
   - Go to "Database" → Click "Connect"
   - Choose "Connect your application"
   - Copy the connection string
   - Replace `<password>` with your database user password
   - Example: `mongodb+srv://cbse_user:YourPassword@cluster0.xxxxx.mongodb.net/`

6. **Update Connection in Code**:
   Edit `includes/db_mongo.php`:
   ```php
   $mongoUri = 'mongodb+srv://cbse_user:YourPassword@cluster0.xxxxx.mongodb.net/';
   ```

7. **Create Database and Collections**:
   - The code will auto-create `cbse_data` database
   - Collections will be created automatically when data is inserted

8. **Import Sample Data**:

   **Using MongoDB Compass (Recommended)**:
   - Download [MongoDB Compass](https://www.mongodb.com/products/compass)
   - Connect using your connection string
   - Select `cbse_data` database
   - Create collection `quiz_questions`
   - Click "Add Data" → "Import File"
   - Select `mongodb_sample_data.json`
   - Format: JSON or JSON Array

   **Using MongoDB Shell**:
   ```bash
   mongoimport --uri "mongodb+srv://username:password@cluster.mongodb.net/" \
     --db cbse_data \
     --collection quiz_questions \
     --file mongodb_sample_data.json \
     --jsonArray
   ```

   **Using MongoDB Atlas Web UI**:
   - Go to your cluster → "Browse Collections"
   - Create database: `cbse_data`
   - Create collection: `quiz_questions`
   - Click "Insert Document"
   - Paste JSON from `mongodb_sample_data.json` (one document at a time)

### 4. Configure Base URL

Edit `includes/config.php`:
```php
define('BASE_URL', 'http://localhost/mcg/');
```
Change `/mcg/` to match your project folder name.

### 5. Start the Application

**Option A: PHP Built-in Server**
```bash
php -S localhost:8000
```
Visit: http://localhost:8000

**Option B: XAMPP**
1. Copy project to `C:\xampp\htdocs\mcg\` (Windows) or `/Applications/XAMPP/htdocs/mcg/` (Mac)
2. Start Apache from XAMPP Control Panel
3. Visit: http://localhost/mcg/

**Option C: WAMP**
1. Copy project to `C:\wamp64\www\mcg\`
2. Start WAMP services
3. Visit: http://localhost/mcg/

**Option D: LAMP (Linux)**
1. Copy project to `/var/www/html/mcg/`
2. Set permissions: `sudo chown -R www-data:www-data /var/www/html/mcg/`
3. Visit: http://localhost/mcg/

### 6. Test the Application

1. **Register a New User**:
   - Go to Register page
   - Create a student account

2. **Login as Admin**:
   - Email: `admin@cbse.com`
   - Password: `admin123`
   - ⚠️ Change this password immediately!

3. **Add Subjects** (Admin):
   - Login as admin
   - Go to Admin Panel
   - Add subjects

4. **Add Quiz Metadata** (Admin):
   - In Admin Panel
   - Add quiz metadata
   - Use MongoDB quiz_id from your imported data

5. **Take a Quiz**:
   - Login as student
   - Go to Dashboard
   - Click "Take Quiz" on any available quiz

## Troubleshooting

### MongoDB Connection Error
- Verify connection string is correct
- Check if IP is whitelisted
- Ensure database user password is correct
- Test connection in MongoDB Compass

### SQLite Connection Error
- Ensure PHP SQLite3 extension is enabled (usually included by default)
- Check if `database/` directory exists and is writable
- Verify database file exists: `database/cbse_app.db`
- Run `php init_database.php` to recreate the database

### Session Issues
- Ensure `session_start()` is called (handled automatically)
- Check PHP session directory permissions
- Clear browser cookies if needed

### Composer Issues
- Ensure Composer is installed: `composer --version`
- Update Composer: `composer self-update`
- Clear cache: `composer clear-cache`

## Next Steps

1. Customize the design (edit Tailwind classes)
2. Add more subjects and quizzes
3. Implement file upload for study materials
4. Add email notifications
5. Enhance admin features

## Support

For issues or questions, check the main README.md file.

