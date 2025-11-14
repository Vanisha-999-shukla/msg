# Deployment Guide for Free Hosting (No SSH)

This guide will help you deploy your CBSE Educational Portal to free hosting services like InfinityFree, 000webhost, or similar services that don't provide SSH access.

## 📋 Pre-Deployment Checklist

- [ ] All files are ready
- [ ] `vendor/` folder is included (Composer dependencies)
- [ ] `.env` file is prepared with MongoDB URI
- [ ] Database will be created automatically via setup.php

## 🚀 Step-by-Step Deployment

### Step 1: Prepare Your Files

1. **Make sure `vendor/` folder is included**
   - If you have SSH locally, run: `composer install --no-dev`
   - If not, the `vendor/` folder should already be in your project
   - **Important:** Upload the entire `vendor/` folder to your hosting

2. **Prepare `.env` file**
   - Create `.env` file in the root directory
   - Add your MongoDB URI:
     ```
     MONGO_URI=mongodb+srv://username:password@cluster.mongodb.net/
     ```
   - Add AWS credentials (optional):
     ```
     AWS_ACCESS_KEY_ID=your_key
     AWS_SECRET_ACCESS_KEY=your_secret
     AWS_REGION=ap-south-1
     AWS_S3_BUCKET=your-bucket-name
     ```

3. **Files to exclude** (optional, for security):
   - `debug_admin.php`
   - `test_admin_access.php`
   - `check_setup.php` (or keep for troubleshooting)

### Step 2: Upload Files to Hosting

#### Option A: Using File Manager (cPanel)

1. Log into your hosting control panel
2. Open **File Manager**
3. Navigate to `public_html` or `www` folder
4. Upload all project files:
   - Select all files and folders
   - Upload via drag-and-drop or upload button
   - **Important:** Maintain folder structure

#### Option B: Using FTP (FileZilla)

1. Download [FileZilla](https://filezilla-project.org/)
2. Connect using FTP credentials from your hosting
3. Upload all files to `public_html` or `www` folder
4. Make sure to upload:
   - All PHP files
   - `includes/` folder
   - `pages/` folder
   - `vendor/` folder (very important!)
   - `uploads/` folder (empty is fine)
   - `.htaccess` file
   - `composer.json` (for reference)

### Step 3: Set Folder Permissions

In File Manager or via FTP, set these permissions:

```
uploads/           → 755 (or 777 if 755 doesn't work)
includes/          → 644 (files) / 755 (folders)
pages/             → 644 (files) / 755 (folders)
index.php          → 644
setup.php          → 644
.htaccess          → 644
```

**How to set permissions:**
- Right-click folder → Properties/Change Permissions
- Set to 755 for folders, 644 for files

### Step 4: Run Setup Script

1. Open your browser
2. Go to: `https://yourdomain.com/setup.php`
3. Follow the setup wizard:
   - **Step 1:** Check system requirements
   - **Step 2:** Initialize database
   - **Step 3:** Set admin password
   - **Step 4:** Complete!

### Step 5: Configure Environment Variables

If your host doesn't support `.env` files, use one of these methods:

**Method 1: config_local.php (Recommended)**
1. Copy `includes/config_local.php.example` to `includes/config_local.php`
2. Edit `config_local.php` with your credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'cbse_app');
   define('DB_USERNAME', 'your_username');
   define('DB_PASSWORD', 'your_password');
   define('MONGO_URI', 'mongodb+srv://username:password@cluster.mongodb.net/');
   ```
3. Upload `config_local.php` to hosting (it's protected by `.htaccess`)

**Method 2: .htaccess SetEnv**
Edit `.htaccess` and uncomment the SetEnv lines:
```apache
SetEnv DB_HOST "localhost"
SetEnv DB_NAME "cbse_app"
SetEnv DB_USERNAME "your_username"
SetEnv DB_PASSWORD "your_password"
SetEnv MONGO_URI "mongodb+srv://username:password@cluster.mongodb.net/"
```

See `FREEHOSTING_SETUP.md` for detailed instructions.

### Step 6: Test Your Site

1. **Homepage:** `https://yourdomain.com/`
2. **Login:** `https://yourdomain.com/pages/login.php`
   - Email: `admin@cbse.com`
   - Password: `admin123`
3. **Admin Dashboard:** `https://yourdomain.com/pages/admin/dashboard.php`

### Step 7: Security (After Setup)

1. **Protect setup.php:**
   - Delete `setup.php` after setup, OR
   - Add to `.htaccess`:
     ```apache
     <Files setup.php>
         Order allow,deny
         Deny from all
     </Files>
     ```

2. **Change admin password:**
   - Login as admin
   - Change password immediately

3. **Remove debug files:**
   - Delete `debug_admin.php`
   - Delete `test_admin_access.php`

## 🔧 Troubleshooting

### Issue: "Composer dependencies not found"

**Solution:**
- Make sure `vendor/` folder is uploaded
- Check that `vendor/autoload.php` exists
- Verify folder permissions (755)

### Issue: "Database connection failed"

**Solution:**
- Verify MySQL credentials in `config_local.php` or `.htaccess`
- Ensure MySQL database exists and user has access
- Run `setup.php` again or execute `init_database.php`

### Issue: "MongoDB connection failed"

**Solution:**
- Verify `.env` file has correct MongoDB URI
- Check MongoDB Atlas IP whitelist (add `0.0.0.0/0` for all IPs)
- Try setting environment variables in `.htaccess`

### Issue: "File uploads not working"

**Solution:**
- Check `uploads/` folder permissions (755 or 777)
- Verify PHP `upload_max_filesize` in php.ini
- Check `post_max_size` setting

### Issue: "404 errors on pages"

**Solution:**
- Make sure `.htaccess` file is uploaded
- Check that `mod_rewrite` is enabled on your host
- Verify `.htaccess` syntax is correct

### Issue: "Permission denied"

**Solution:**
- Set folder permissions to 755
- If that doesn't work, try 777 (less secure)
- Check file ownership

## 📁 Required Files Structure

```
yourdomain.com/
├── .htaccess              (URL routing)
├── .env                   (Environment variables)
├── index.php              (Homepage)
├── setup.php              (One-time setup)
├── composer.json          (Dependencies list)
├── vendor/                (Composer packages - MUST UPLOAD)
│   └── autoload.php
├── includes/              (Core files)
│   ├── config.php
│   ├── db_mysql.php
│   ├── db_mongo.php
│   ├── env_loader.php
│   ├── header.php
│   ├── footer.php
│   ├── s3_config.php
│   └── config_local.php (optional)
├── pages/                 (Application pages)
│   ├── login.php
│   ├── register.php
│   ├── dashboard.php
│   ├── admin/
│   │   ├── dashboard.php
│   │   ├── upload_material.php
│   │   └── upload_questions.php
│   └── ...
└── uploads/               (File uploads - auto-created)
    └── (empty initially)
```

## 🎯 Quick Deployment Checklist

- [ ] Upload all files maintaining folder structure
- [ ] Upload `vendor/` folder completely
- [ ] Set `uploads/` folder permissions to 755
- [ ] Upload `.htaccess` file
- [ ] Configure database credentials (`config_local.php` or `.htaccess`)
- [ ] Visit `setup.php` and complete setup
- [ ] Test login with admin credentials
- [ ] Change admin password
- [ ] Protect or delete `setup.php`
- [ ] Test all features

## 📞 Support

If you encounter issues:

1. Check error logs in hosting control panel
2. Enable error display temporarily in `includes/config.php`
3. Verify all file permissions
4. Check that all folders are uploaded correctly
5. Contact hosting support if needed

## 🔒 Security Notes

- Never commit `.env` file to public repositories
- Change default admin password immediately
- Delete setup files after deployment
- Use HTTPS (most free hosts provide it)
- Keep `vendor/` folder up to date

---

**Good luck with your deployment! 🚀**

