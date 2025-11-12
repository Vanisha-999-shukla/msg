<?php

/**
 * Setup Verification Script
 * Run this file to check if your environment is configured correctly
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html><html><head><title>Setup Check</title>";
echo "<script src='https://cdn.tailwindcss.com'></script></head><body class='bg-gray-100 p-8'>";
echo "<div class='max-w-4xl mx-auto bg-white rounded-lg shadow-md p-8'>";
echo "<h1 class='text-3xl font-bold mb-6 text-gray-800'>Setup Verification</h1>";

$checks = [];
$allPassed = true;

// Check PHP Version
$phpVersion = phpversion();
$phpOk = version_compare($phpVersion, '8.0.0', '>=');
$checks[] = [
    'name' => 'PHP Version',
    'status' => $phpOk,
    'message' => $phpOk ? "PHP $phpVersion ✓" : "PHP $phpVersion (Requires 8.0+) ✗"
];
if (!$phpOk) $allPassed = false;

// Check SQLite Extension
$sqliteOk = extension_loaded('pdo_sqlite');
$checks[] = [
    'name' => 'SQLite PDO Extension',
    'status' => $sqliteOk,
    'message' => $sqliteOk ? 'PDO SQLite extension loaded ✓' : 'PDO SQLite extension not found ✗'
];
if (!$sqliteOk) $allPassed = false;

// Check MongoDB Extension
$mongoOk = extension_loaded('mongodb');
$checks[] = [
    'name' => 'MongoDB Extension',
    'status' => $mongoOk,
    'message' => $mongoOk ? 'MongoDB extension loaded ✓' : 'MongoDB extension not found ✗'
];
if (!$mongoOk) $allPassed = false;

// Check Composer Vendor
$vendorOk = file_exists(__DIR__ . '/vendor/autoload.php');
$checks[] = [
    'name' => 'Composer Dependencies',
    'status' => $vendorOk,
    'message' => $vendorOk ? 'Composer dependencies installed ✓' : 'Run: composer install ✗'
];
if (!$vendorOk) $allPassed = false;

// Check SQLite Connection
$sqliteConnOk = false;
if ($sqliteOk) {
    try {
        require_once __DIR__ . '/includes/db_mysql.php';
        $sqliteConnOk = true;
        $checks[] = [
            'name' => 'SQLite Connection',
            'status' => true,
            'message' => 'SQLite connection successful ✓'
        ];
    } catch (Exception $e) {
        $checks[] = [
            'name' => 'SQLite Connection',
            'status' => false,
            'message' => 'SQLite connection failed: ' . htmlspecialchars($e->getMessage()) . ' ✗'
        ];
        $allPassed = false;
    }
}

// Check MongoDB Connection
$mongoConnOk = false;
if ($mongoOk && $vendorOk) {
    try {
        require_once __DIR__ . '/includes/db_mongo.php';
        $mongoConnOk = true;
        $checks[] = [
            'name' => 'MongoDB Connection',
            'status' => true,
            'message' => 'MongoDB connection successful ✓'
        ];
    } catch (Exception $e) {
        $checks[] = [
            'name' => 'MongoDB Connection',
            'status' => false,
            'message' => 'MongoDB connection failed: ' . htmlspecialchars($e->getMessage()) . ' ✗'
        ];
        $allPassed = false;
    }
}

// Check Database Tables
$tablesOk = false;
if ($sqliteConnOk) {
    try {
        $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type='table'")->fetchAll(PDO::FETCH_COLUMN);
        $requiredTables = ['users', 'subjects', 'quiz_meta'];
        $missingTables = array_diff($requiredTables, $tables);

        if (empty($missingTables)) {
            $tablesOk = true;
            $checks[] = [
                'name' => 'Database Tables',
                'status' => true,
                'message' => 'All required tables exist ✓'
            ];
        } else {
            $checks[] = [
                'name' => 'Database Tables',
                'status' => false,
                'message' => 'Missing tables: ' . implode(', ', $missingTables) . ' ✗'
            ];
            $allPassed = false;
        }
    } catch (Exception $e) {
        $checks[] = [
            'name' => 'Database Tables',
            'status' => false,
            'message' => 'Error checking tables: ' . htmlspecialchars($e->getMessage()) . ' ✗'
        ];
        $allPassed = false;
    }
}

// Display Results
echo "<div class='space-y-3'>";
foreach ($checks as $check) {
    $color = $check['status'] ? 'bg-green-100 border-green-400 text-green-700' : 'bg-red-100 border-red-400 text-red-700';
    echo "<div class='border px-4 py-3 rounded $color'>";
    echo "<strong>{$check['name']}:</strong> {$check['message']}";
    echo "</div>";
}
echo "</div>";

// Final Status
echo "<div class='mt-6 p-4 rounded " . ($allPassed ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700') . "'>";
if ($allPassed) {
    echo "<h2 class='text-xl font-bold mb-2'>✓ All checks passed! Your setup is ready.</h2>";
    echo "<p>You can now <a href='index.php' class='text-[#f99d27] underline'>visit the homepage</a>.</p>";
} else {
    echo "<h2 class='text-xl font-bold mb-2'>⚠ Some checks failed. Please fix the issues above.</h2>";
    echo "<p>Refer to <a href='SETUP.md' class='text-[#f99d27] underline'>SETUP.md</a> for detailed instructions.</p>";
}
echo "</div>";

echo "</div></body></html>";
