# Admin Portal Access Guide

## Quick Access Steps

1. **Login as Admin:**
   - Go to: `/pages/login.php`
   - Email: `admin@cbse.com`
   - Password: `admin123`

2. **After Login, Access Admin Portal:**
   - Click the **"⚙️ Admin"** button in the top navigation bar
   - OR go to: `/pages/admin/dashboard.php`
   - OR from your dashboard, click **"📊 Admin Dashboard"** in the Admin Portal section

## Troubleshooting

### If you can't access the admin portal:

1. **Check if you're logged in as admin:**
   - Visit: `/debug_admin.php` (I created this for you)
   - This will show your current session and role

2. **Verify your role:**
   - Make sure you logged in with `admin@cbse.com`
   - Check that your role in the database is `admin` (not `student` or `teacher`)

3. **Check for errors:**
   - Look at your browser's developer console (F12)
   - Check for PHP errors in your server logs
   - Try accessing `/pages/admin/dashboard.php` directly

4. **Common Issues:**
   - **Redirected to dashboard:** Your role might not be `admin`. Check with `/debug_admin.php`
   - **404 Error:** Make sure the file exists at `pages/admin/dashboard.php`
   - **Blank page:** Check PHP error logs for fatal errors
   - **MongoDB error:** The admin dashboard should work even without MongoDB now

## Direct URLs

- Admin Dashboard: `/pages/admin/dashboard.php`
- Upload Study Material: `/pages/admin/upload_material.php`
- Upload MCQs: `/pages/admin/upload_questions.php`
- Manage Content: `/pages/admin.php`
- Debug Page: `/debug_admin.php`

## Still Having Issues?

1. Clear your browser cache and cookies
2. Logout and login again
3. Check `/debug_admin.php` to see your current session status
4. Make sure you're using the correct admin email: `admin@cbse.com`

