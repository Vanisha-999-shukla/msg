<?php
/**
 * Web-Based Setup Script
 * Run this once after uploading files to your hosting
 * Access via: yourdomain.com/setup.php
 */

// Disable error display in production (enable for debugging)
error_reporting(E_ALL);
ini_set('display_errors', 1);

$step = $_GET['step'] ?? '1';
$message = '';
$error = '';

// Step 1: Check requirements
if ($step == '1') {
    $checks = [
        'PHP Version >= 8.0' => version_compare(PHP_VERSION, '8.0.0', '>='),
        'PDO Extension' => extension_loaded('pdo'),
        'PDO MySQL' => extension_loaded('pdo_mysql'),
        'JSON Extension' => extension_loaded('json'),
        'File Uploads Enabled' => ini_get('file_uploads'),
        'Uploads Directory Writable' => is_writable(__DIR__ . '/uploads') || is_writable(__DIR__),
    ];
    
    $allPassed = !in_array(false, $checks);
}

// Step 2: Initialize database
if ($step == '2' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        require_once __DIR__ . '/includes/config.php';
        require_once __DIR__ . '/includes/db_mysql.php';
        
        // Read and execute SQL schema
        $sql = file_get_contents(__DIR__ . '/schema.sql');
        $statements = explode(';', $sql);
        
        foreach ($statements as $statement) {
            $statement = trim($statement);
            if (!empty($statement) && !preg_match('/^--/', $statement) && !preg_match('/^(CREATE DATABASE|USE)/i', $statement)) {
                try {
                    $pdo->exec($statement);
                } catch (PDOException $e) {
                    if (strpos($e->getMessage(), 'already exists') === false && 
                        strpos($e->getMessage(), 'Duplicate entry') === false) {
                        throw $e;
                    }
                }
            }
        }
        
        // Create study_materials table if not exists
        try {
            $pdo->exec("CREATE TABLE IF NOT EXISTS study_materials (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                board VARCHAR(50) NOT NULL,
                class VARCHAR(50) NOT NULL,
                subject VARCHAR(255) NOT NULL,
                file_url TEXT NOT NULL,
                uploaded_by VARCHAR(255) NOT NULL,
                uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_study_materials_board_class_subject (board, class, subject)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        } catch (PDOException $e) {
            // Table might already exist
        }
        
        $message = 'Database initialized successfully!';
        $step = '3';
    } catch (Exception $e) {
        $error = 'Database initialization failed: ' . $e->getMessage();
    }
}

// Step 3: Reset admin password
if ($step == '3' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        require_once __DIR__ . '/includes/config.php';
        require_once __DIR__ . '/includes/db_mysql.php';
        
        $adminEmail = 'admin@cbse.com';
        $newPassword = 'admin123';
        $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
        
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
        $stmt->execute([$passwordHash, $adminEmail]);
        
        if ($stmt->rowCount() == 0) {
            // Create admin if doesn't exist
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute(['Admin User', $adminEmail, $passwordHash, 'admin']);
        }
        
        $message = 'Admin password set successfully!';
        $step = '4';
    } catch (Exception $e) {
        $error = 'Failed to set admin password: ' . $e->getMessage();
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup - CBSE Educational Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen py-12 px-4">
    <div class="max-w-3xl mx-auto">
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <h1 class="text-4xl font-bold text-gray-800 mb-2 flex items-center">
                <span class="text-5xl mr-3">🚀</span> Setup Wizard
            </h1>
            <p class="text-gray-600 mb-8">Let's get your CBSE Educational Portal up and running!</p>
            
            <?php if ($error): ?>
                <div class="bg-red-50 border-2 border-red-200 text-red-700 px-6 py-4 rounded-xl mb-6">
                    <div class="flex items-center">
                        <span class="text-2xl mr-3">⚠️</span>
                        <div>
                            <p class="font-bold">Error</p>
                            <p><?php echo htmlspecialchars($error); ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if ($message): ?>
                <div class="bg-green-50 border-2 border-green-200 text-green-700 px-6 py-4 rounded-xl mb-6">
                    <div class="flex items-center">
                        <span class="text-2xl mr-3">✅</span>
                        <div>
                            <p class="font-bold">Success!</p>
                            <p><?php echo htmlspecialchars($message); ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Step 1: Requirements Check -->
            <?php if ($step == '1'): ?>
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Step 1: System Requirements</h2>
                    <div class="space-y-3 mb-6">
                        <?php foreach ($checks as $check => $passed): ?>
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <span class="font-medium text-gray-700"><?php echo $check; ?></span>
                                <span class="text-2xl"><?php echo $passed ? '✅' : '❌'; ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <?php if ($allPassed): ?>
                        <form method="GET" action="">
                            <input type="hidden" name="step" value="2">
                            <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-emerald-600 text-white py-4 px-6 rounded-xl font-bold text-lg hover:from-emerald-600 hover:to-green-500 transition-all duration-300 shadow-lg">
                                Continue to Step 2 →
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="bg-yellow-50 border-2 border-yellow-200 text-yellow-800 px-6 py-4 rounded-xl">
                            <p class="font-bold mb-2">⚠️ Some requirements are not met</p>
                            <p>Please fix the issues above before continuing. Contact your hosting provider if you need help.</p>
                        </div>
                    <?php endif; ?>
                </div>
            
            <!-- Step 2: Database Initialization -->
            <?php elseif ($step == '2'): ?>
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Step 2: Initialize Database</h2>
                    <p class="text-gray-600 mb-6">This will create all necessary database tables and insert sample data.</p>
                    
                    <form method="POST" action="">
                        <input type="hidden" name="step" value="2">
                        <button type="submit" class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 text-white py-4 px-6 rounded-xl font-bold text-lg hover:from-indigo-600 hover:to-blue-500 transition-all duration-300 shadow-lg">
                            Initialize Database
                        </button>
                    </form>
                </div>
            
            <!-- Step 3: Admin Password -->
            <?php elseif ($step == '3'): ?>
                <div>
                    <h2 class="text-2xl font-bold text-gray-800 mb-4">Step 3: Set Admin Password</h2>
                    <p class="text-gray-600 mb-6">This will set the default admin password.</p>
                    <div class="bg-blue-50 border-2 border-blue-200 rounded-xl p-4 mb-6">
                        <p class="font-semibold text-blue-800 mb-2">Default Admin Credentials:</p>
                        <p class="text-blue-700">Email: <strong>admin@cbse.com</strong></p>
                        <p class="text-blue-700">Password: <strong>admin123</strong></p>
                        <p class="text-sm text-blue-600 mt-2">⚠️ Please change this password after first login!</p>
                    </div>
                    
                    <form method="POST" action="">
                        <input type="hidden" name="step" value="3">
                        <button type="submit" class="w-full bg-gradient-to-r from-purple-500 to-pink-600 text-white py-4 px-6 rounded-xl font-bold text-lg hover:from-pink-600 hover:to-purple-500 transition-all duration-300 shadow-lg">
                            Set Admin Password
                        </button>
                    </form>
                </div>
            
            <!-- Step 4: Complete -->
            <?php elseif ($step == '4'): ?>
                <div class="text-center">
                    <div class="text-8xl mb-6">🎉</div>
                    <h2 class="text-3xl font-bold text-gray-800 mb-4">Setup Complete!</h2>
                    <p class="text-gray-600 mb-8">Your CBSE Educational Portal is ready to use!</p>
                    
                    <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-2 border-green-200 rounded-xl p-6 mb-6">
                        <p class="font-semibold text-green-800 mb-4">Next Steps:</p>
                        <ol class="text-left text-green-700 space-y-2 list-decimal list-inside">
                            <li>Configure your <code class="bg-white px-2 py-1 rounded">.env</code> file with MongoDB URI</li>
                            <li>Login with admin credentials</li>
                            <li>Change the admin password</li>
                            <li>Delete or protect this setup.php file</li>
                        </ol>
                    </div>
                    
                    <div class="space-y-3">
                        <a href="index.php" class="block w-full bg-gradient-to-r from-[#f99d27] to-orange-500 text-white py-4 px-6 rounded-xl font-bold text-lg hover:from-orange-500 hover:to-[#f99d27] transition-all duration-300 shadow-lg">
                            Go to Homepage →
                        </a>
                        <a href="pages/login.php" class="block w-full bg-gradient-to-r from-blue-500 to-indigo-600 text-white py-4 px-6 rounded-xl font-bold text-lg hover:from-indigo-600 hover:to-blue-500 transition-all duration-300 shadow-lg">
                            Go to Login →
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="text-center mt-6 text-gray-600">
            <p class="text-sm">Step <?php echo $step; ?> of 4</p>
        </div>
    </div>
</body>
</html>

