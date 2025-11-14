<?php
/**
 * Deployment Verification Script
 * Run this after uploading files to check if everything is ready
 * Access via: yourdomain.com/verify_deployment.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

$checks = [];
$allPassed = true;

// Check vendor folder
$checks['vendor/autoload.php exists'] = file_exists(__DIR__ . '/vendor/autoload.php');
if (!$checks['vendor/autoload.php exists']) {
    $allPassed = false;
}

// Check critical files
$criticalFiles = [
    'index.php',
    'includes/config.php',
    'includes/db_mysql.php',
    'includes/header.php',
    'pages/login.php',
    '.htaccess'
];

foreach ($criticalFiles as $file) {
    $exists = file_exists(__DIR__ . '/' . $file);
    $checks["File: $file"] = $exists;
    if (!$exists) {
        $allPassed = false;
    }
}

// Check folders
$folders = ['includes', 'pages', 'vendor', 'uploads'];
foreach ($folders as $folder) {
    $exists = is_dir(__DIR__ . '/' . $folder);
    $checks["Folder: $folder"] = $exists;
    if (!$exists && $folder !== 'uploads') {
        $allPassed = false;
    }
}

// Check permissions
$writableFolders = ['uploads'];
foreach ($writableFolders as $folder) {
    $path = __DIR__ . '/' . $folder;
    $writable = is_dir($path) && is_writable($path);
    $checks["$folder/ is writable"] = $writable;
    if (!$writable) {
        $allPassed = false;
    }
}

// Check PHP version
$phpVersion = PHP_VERSION;
$checks['PHP Version >= 8.0'] = version_compare($phpVersion, '8.0.0', '>=');
if (!$checks['PHP Version >= 8.0']) {
    $allPassed = false;
}

// Check extensions
$extensions = ['pdo', 'pdo_mysql', 'json', 'mbstring'];
foreach ($extensions as $ext) {
    $loaded = extension_loaded($ext);
    $checks["Extension: $ext"] = $loaded;
    if (!$loaded) {
        $allPassed = false;
    }
}

// Check if database can be created
try {
    require_once __DIR__ . '/includes/config.php';
    require_once __DIR__ . '/includes/db_mysql.php';
    $checks['Database connection'] = true;
} catch (Exception $e) {
    $checks['Database connection'] = false;
    $allPassed = false;
    $dbError = $e->getMessage();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deployment Verification</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen py-12 px-4">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <h1 class="text-4xl font-bold text-gray-800 mb-2 flex items-center">
                <span class="text-5xl mr-3">🔍</span> Deployment Verification
            </h1>
            <p class="text-gray-600 mb-8">Checking if your deployment is ready...</p>
            
            <div class="space-y-3 mb-6">
                <?php foreach ($checks as $check => $passed): ?>
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg border-2 <?php echo $passed ? 'border-green-200' : 'border-red-200'; ?>">
                        <span class="font-medium text-gray-700"><?php echo htmlspecialchars($check); ?></span>
                        <span class="text-2xl"><?php echo $passed ? '✅' : '❌'; ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <?php if (isset($dbError)): ?>
                <div class="bg-red-50 border-2 border-red-200 text-red-700 px-6 py-4 rounded-xl mb-6">
                    <p class="font-bold">Database Error:</p>
                    <p><?php echo htmlspecialchars($dbError); ?></p>
                </div>
            <?php endif; ?>
            
            <?php if ($allPassed): ?>
                <div class="bg-green-50 border-2 border-green-200 text-green-700 px-6 py-4 rounded-xl mb-6">
                    <div class="flex items-center">
                        <span class="text-4xl mr-3">🎉</span>
                        <div>
                            <p class="font-bold text-xl">All Checks Passed!</p>
                            <p>Your deployment looks good. You can now run setup.php to initialize the database.</p>
                        </div>
                    </div>
                </div>
                <div class="text-center space-y-3">
                    <a href="setup.php" class="inline-block bg-gradient-to-r from-green-500 to-emerald-600 text-white py-4 px-8 rounded-xl font-bold text-lg hover:from-emerald-600 hover:to-green-500 transition-all duration-300 shadow-lg">
                        Run Setup Wizard →
                    </a>
                    <a href="index.php" class="block text-gray-600 hover:text-gray-800 mt-4">
                        Go to Homepage
                    </a>
                </div>
            <?php else: ?>
                <div class="bg-red-50 border-2 border-red-200 text-red-700 px-6 py-4 rounded-xl mb-6">
                    <div class="flex items-center">
                        <span class="text-4xl mr-3">⚠️</span>
                        <div>
                            <p class="font-bold text-xl">Some Issues Found</p>
                            <p>Please fix the issues marked with ❌ above before proceeding.</p>
                            <p class="text-sm mt-2">Common fixes:</p>
                            <ul class="text-sm list-disc list-inside mt-2">
                                <li>Missing vendor/ folder → Upload the entire vendor/ folder</li>
                                <li>Permission errors → Set folder permissions to 755</li>
                                <li>Missing files → Re-upload all project files</li>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <div class="mt-8 pt-6 border-t border-gray-200">
                <p class="text-sm text-gray-600 text-center">
                    Delete this file after verification for security.
                </p>
            </div>
        </div>
    </div>
</body>
</html>

