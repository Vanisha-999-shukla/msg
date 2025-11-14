# Quick Deployment Instructions

## For Free Hosting (No SSH)

### 1. Upload Files
- Upload **ALL** files including `vendor/` folder
- Maintain folder structure exactly as it is

### 2. Set Permissions
- `uploads/` → 755

### 3. Configure Credentials
- Copy `includes/config_local.php.example` → `includes/config_local.php`
- Edit with your MySQL and MongoDB credentials
- Or set environment variables via `.htaccess`

### 4. Run Setup
- Visit: `yourdomain.com/setup.php`
- Follow the wizard

### 5. Test
- Login: `admin@cbse.com` / `admin123`
- Change password immediately!

## Important Files

✅ **Must Upload:**
- `vendor/` folder (Composer dependencies)
- `.htaccess` (URL routing + optional SetEnv)
- All PHP files and folders

❌ **Can Skip:**
- `debug_admin.php`
- `test_admin_access.php`
- `check_setup.php`

## Common Issues

**"Class not found"** → `vendor/` folder missing
**"Database error"** → Check MySQL credentials/configuration
**"404 errors"** → `.htaccess` not uploaded or `mod_rewrite` disabled

See `DEPLOYMENT_GUIDE.md` for detailed instructions.

