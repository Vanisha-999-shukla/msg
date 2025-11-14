# Configuration Guide for Free Hosting

## Quick Setup (No .env Support)

### Option 1: config_local.php (Easiest) ⭐

1. **Copy the example file:**
   ```
   includes/config_local.php.example → includes/config_local.php
   ```

2. **Edit `includes/config_local.php`** with your credentials:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_NAME', 'cbse_app');
   define('DB_USERNAME', 'your_username');
   define('DB_PASSWORD', 'your_password');
   define('MONGO_URI', 'mongodb+srv://user:pass@cluster.mongodb.net/');
   ```

3. **Upload to hosting** - The file is protected by `.htaccess`

### Option 2: .htaccess SetEnv

Edit `.htaccess` and uncomment these lines:
```apache
SetEnv DB_HOST "localhost"
SetEnv DB_NAME "cbse_app"
SetEnv DB_USERNAME "your_username"
SetEnv DB_PASSWORD "your_password"
SetEnv MONGO_URI "mongodb+srv://user:pass@cluster.mongodb.net/"
```

## Configuration Priority

The app checks in this order:
1. `.env` file (if available)
2. `config_local.php` (if available)
3. `.htaccess` SetEnv (if available)
4. Default values

## Security

- ✅ `config_local.php` is protected by `.htaccess`
- ✅ Never commit `config_local.php` to Git
- ✅ Use strong passwords
- ✅ Keep MongoDB URI secure

See `FREEHOSTING_SETUP.md` for complete instructions.

