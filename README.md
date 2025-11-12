# CBSE Educational Portal

A full-stack educational website built with PHP 8+, SQLite3, MongoDB Atlas, and Tailwind CSS.

## 🚀 Features

- User authentication (Registration/Login) with role-based access
- Subject management
- Online quizzes with questions stored in MongoDB
- Quiz results tracking
- Admin panel for content management
- Responsive design with Tailwind CSS

## 📋 Prerequisites

- PHP 8.0 or higher
- SQLite3 (included with PHP)
- MongoDB Atlas account (cloud)
- Composer (for MongoDB PHP driver)
- Web server (Apache/Nginx) or PHP built-in server

## 🛠️ Installation

### 1. Clone/Download the Project

```bash
cd /path/to/your/project
```

### 2. Install Dependencies

```bash
composer install
```

This will install the MongoDB PHP driver.

### 3. SQLite Database Setup

Initialize the SQLite database:

```bash
php init_database.php
```

This will:
- Create the database file at `database/cbse_app.db`
- Create all required tables
- Insert sample data including a default admin account

**Note:** No additional configuration needed! SQLite is file-based and requires no server setup.

### 4. MongoDB Atlas Setup

1. Create a MongoDB Atlas account at [mongodb.com/cloud/atlas](https://www.mongodb.com/cloud/atlas)

2. Create a new cluster (free tier is fine)

3. Create a database named `cbse_data`

4. Create collections:
   - `quiz_questions` (for quiz data)
   - `results` (for quiz results)

5. Get your connection string:
   - Go to "Connect" → "Connect your application"
   - Copy the connection string (looks like: `mongodb+srv://username:password@cluster.mongodb.net/`)

6. Update MongoDB connection in `includes/db_mongo.php`:

```php
$mongoUri = 'mongodb+srv://username:password@cluster.mongodb.net/';
```

Or set it as an environment variable:

```bash
export MONGO_URI="mongodb+srv://username:password@cluster.mongodb.net/"
```

7. Import sample quiz data:

You can use MongoDB Compass or the MongoDB shell to import `mongodb_sample_data.json`:

```bash
mongoimport --uri "mongodb+srv://username:password@cluster.mongodb.net/" \
  --db cbse_data \
  --collection quiz_questions \
  --file mongodb_sample_data.json \
  --jsonArray
```

Or use MongoDB Compass GUI to import the JSON file.

### 5. Configure Base URL

Update `BASE_URL` in `includes/config.php` if your project is not in the root:

```php
define('BASE_URL', 'http://localhost/mcg/');
```

## 🚀 Running the Application

### Option 1: PHP Built-in Server

```bash
php -S localhost:8000
```

Then visit: `http://localhost:8000`

### Option 2: XAMPP/WAMP/LAMP

1. Place the project in your web server directory:
   - XAMPP: `htdocs/mcg/`
   - WAMP: `www/mcg/`
   - LAMP: `/var/www/html/mcg/`

2. Visit: `http://localhost/mcg/`

## 👤 Default Admin Account

After running `schema.sql`, you can login with:

- **Email:** admin@cbse.com
- **Password:** admin123

**⚠️ IMPORTANT:** Change this password immediately after first login!

## 📁 Project Structure

```
mcg/
├── includes/
│   ├── config.php          # Application configuration
│   ├── db_mysql.php        # SQLite connection (kept name for compatibility)
│   ├── db_mongo.php        # MongoDB connection
│   ├── header.php          # Header template
│   └── footer.php          # Footer template
├── pages/
│   ├── register.php        # User registration
│   ├── login.php           # User login
│   ├── logout.php          # Logout handler
│   ├── dashboard.php       # User dashboard
│   ├── quiz.php            # Quiz taking page
│   ├── subject.php         # Subject details
│   └── admin.php           # Admin panel
├── assets/
│   ├── css/                # Custom CSS (if needed)
│   └── js/                 # Custom JS (if needed)
├── vendor/                 # Composer dependencies
├── index.php               # Homepage
├── schema.sql              # MySQL database schema (legacy)
├── schema_sqlite.sql       # SQLite database schema
├── init_database.php       # Database initialization script
├── mongodb_sample_data.json # Sample MongoDB data
├── composer.json           # Composer configuration
└── README.md               # This file
```

## 🔒 Security Notes

- All passwords are hashed using `password_hash()`
- PDO prepared statements are used for all database queries
- User input is sanitized with `htmlspecialchars()`
- MongoDB credentials should be stored securely (consider using environment variables)

## 🧪 Testing

1. Register a new user account
2. Login and explore the dashboard
3. Take a quiz (make sure MongoDB has quiz data)
4. Check quiz results in the dashboard
5. Login as admin to manage content

## 📝 Adding More Quizzes

1. Add quiz data to MongoDB `quiz_questions` collection
2. Add quiz metadata in SQLite `quiz_meta` table via admin panel
3. Link them using `mongo_quiz_id` field

## 🐛 Troubleshooting

### MongoDB Connection Issues

- Verify your MongoDB Atlas connection string
- Check if your IP is whitelisted in MongoDB Atlas
- Ensure MongoDB PHP driver is installed: `php -m | grep mongodb`

### SQLite Connection Issues

- Ensure PHP has SQLite3 extension enabled (usually included by default)
- Check if `database/` directory is writable
- Verify database file exists at `database/cbse_app.db`
- Run `php init_database.php` to recreate the database if needed

### Session Issues

- Ensure `session_start()` is called (handled in `config.php`)
- Check PHP session configuration

## 📄 License

This project is open source and available for educational purposes.

## 🤝 Contributing

Feel free to submit issues and enhancement requests!

---

**Built with ❤️ using PHP, SQLite3, MongoDB, and Tailwind CSS**

