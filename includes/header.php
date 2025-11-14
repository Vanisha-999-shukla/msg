<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? e($pageTitle) : 'CBSE Educational Portal'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-indigo-50 via-purple-50 via-sky-50 to-white min-h-screen">
    <?php
    // Check if we're on the landing page (index.php)
    $currentScript = basename($_SERVER['PHP_SELF'] ?? '');
    $requestUri = $_SERVER['REQUEST_URI'] ?? '';
    $isLandingPage = ($currentScript === 'index.php' || 
                      $currentScript === '' ||
                      $requestUri === '/' || 
                      $requestUri === '' ||
                      (strpos($requestUri, '/index.php') !== false && strpos($requestUri, '/pages/') === false));
    
    if ($isLandingPage): ?>
        <!-- Transparent Navbar for Landing Page -->
        <nav class="absolute top-0 left-0 right-0 z-50 bg-transparent">
            <div class="container mx-auto px-4 py-6">
                <div class="flex justify-between items-center">
                    <a href="<?php echo url(); ?>" class="text-2xl md:text-3xl font-bold flex items-center text-white hover:text-yellow-200 transition-colors duration-300 drop-shadow-lg">
                        <span class="text-3xl md:text-4xl mr-2">🎓</span>
                        <span>CBSE Learner</span>
                    </a>
                    <div class="hidden md:flex space-x-6 items-center">
                        <?php if (isLoggedIn()): ?>
                            <?php if (getUserRole() === 'admin'): ?>
                                <a href="<?php echo url('pages/admin/dashboard.php'); ?>" class="bg-white/20 hover:bg-white/30 backdrop-blur-sm px-4 py-2 rounded-full font-semibold transition-all duration-300 text-white">⚙️ Admin</a>
                            <?php endif; ?>
                            <span class="text-white px-3 py-1 bg-white/20 backdrop-blur-sm rounded-full text-sm"><?php echo e($_SESSION['name'] ?? 'User'); ?></span>
                            <a href="<?php echo url('pages/logout.php'); ?>" class="bg-white/20 hover:bg-white/30 backdrop-blur-sm px-4 py-2 rounded-full font-semibold transition-all duration-300 text-white">Logout</a>
                        <?php else: ?>
                            <a href="<?php echo url('pages/login.php'); ?>" class="text-white hover:text-yellow-200 font-semibold transition-colors duration-300 drop-shadow-md">Login</a>
                            <a href="<?php echo url('pages/register.php'); ?>" class="bg-white text-[#f99d27] hover:bg-yellow-50 px-4 py-2 rounded-full font-semibold transition-all duration-300 shadow-lg">Register</a>
                        <?php endif; ?>
                    </div>
                    <!-- Mobile Menu Button -->
                    <button class="md:hidden text-2xl text-white" onclick="toggleMobileMenu()">☰</button>
                </div>
                <!-- Mobile Menu -->
                <div id="mobileMenu" class="hidden md:hidden mt-4 pb-4 space-y-3">
                    <?php if (isLoggedIn()): ?>
                        <?php if (getUserRole() === 'admin'): ?>
                            <a href="<?php echo url('pages/admin/dashboard.php'); ?>" class="block bg-white/20 hover:bg-white/30 backdrop-blur-sm px-4 py-2 rounded-full font-semibold mb-2 text-white">⚙️ Admin</a>
                        <?php endif; ?>
                        <span class="block text-white"><?php echo e($_SESSION['name'] ?? 'User'); ?></span>
                        <a href="<?php echo url('pages/logout.php'); ?>" class="block bg-white/20 hover:bg-white/30 backdrop-blur-sm px-4 py-2 rounded-full font-semibold text-white">Logout</a>
                    <?php else: ?>
                        <a href="<?php echo url('pages/login.php'); ?>" class="block text-white hover:text-yellow-200 font-semibold">Login</a>
                        <a href="<?php echo url('pages/register.php'); ?>" class="block bg-white text-[#f99d27] px-4 py-2 rounded-full font-semibold">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    <?php else: ?>
        <!-- Full Navbar for Other Pages -->
        <nav class="sticky top-0 z-50 bg-gradient-to-r from-[#f99d27] to-orange-500 text-white shadow-xl">
            <div class="container mx-auto px-4 py-4">
                <div class="flex justify-between items-center">
                    <a href="<?php echo url(); ?>" class="text-2xl md:text-3xl font-bold flex items-center hover:scale-105 transition-transform duration-300">
                        <span class="text-3xl mr-2">🎓</span>
                        <span>CBSE Learner</span>
                    </a>
                    <div class="hidden md:flex space-x-6 items-center">
                        <a href="<?php echo url(); ?>" class="hover:text-yellow-200 font-semibold transition-colors duration-300">Home</a>
                        <a href="<?php echo url('pages/dashboard.php'); ?>" class="hover:text-yellow-200 font-semibold transition-colors duration-300">Subjects</a>
                        <a href="<?php echo url('pages/dashboard.php'); ?>" class="hover:text-yellow-200 font-semibold transition-colors duration-300">Quizzes</a>
                        <?php if (isLoggedIn()): ?>
                            <?php if (getUserRole() === 'admin'): ?>
                                <a href="<?php echo url('pages/admin/dashboard.php'); ?>" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-full font-semibold transition-all duration-300">⚙️ Admin</a>
                            <?php endif; ?>
                            <span class="text-yellow-100 px-3 py-1 bg-white/20 rounded-full text-sm"><?php echo e($_SESSION['name'] ?? 'User'); ?></span>
                            <a href="<?php echo url('pages/logout.php'); ?>" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-full font-semibold transition-all duration-300">Logout</a>
                        <?php else: ?>
                            <a href="<?php echo url('pages/login.php'); ?>" class="hover:text-yellow-200 font-semibold transition-colors duration-300">Login</a>
                            <a href="<?php echo url('pages/register.php'); ?>" class="bg-white text-[#f99d27] hover:bg-yellow-50 px-4 py-2 rounded-full font-semibold transition-all duration-300 shadow-lg">Register</a>
                        <?php endif; ?>
                    </div>
                    <!-- Mobile Menu Button -->
                    <button class="md:hidden text-2xl" onclick="toggleMobileMenu()">☰</button>
                </div>
                <!-- Mobile Menu -->
                <div id="mobileMenu" class="hidden md:hidden mt-4 pb-4 space-y-3">
                    <a href="<?php echo url(); ?>" class="block hover:text-yellow-200 font-semibold">Home</a>
                    <a href="<?php echo url('pages/dashboard.php'); ?>" class="block hover:text-yellow-200 font-semibold">Subjects</a>
                    <a href="<?php echo url('pages/dashboard.php'); ?>" class="block hover:text-yellow-200 font-semibold">Quizzes</a>
                    <?php if (isLoggedIn()): ?>
                        <?php if (getUserRole() === 'admin'): ?>
                            <a href="<?php echo url('pages/admin/dashboard.php'); ?>" class="block bg-white/20 hover:bg-white/30 px-4 py-2 rounded-full font-semibold mb-2">⚙️ Admin</a>
                        <?php endif; ?>
                        <span class="block text-yellow-100"><?php echo e($_SESSION['name'] ?? 'User'); ?></span>
                        <a href="<?php echo url('pages/logout.php'); ?>" class="block bg-white/20 hover:bg-white/30 px-4 py-2 rounded-full font-semibold">Logout</a>
                    <?php else: ?>
                        <a href="<?php echo url('pages/login.php'); ?>" class="block hover:text-yellow-200 font-semibold">Login</a>
                        <a href="<?php echo url('pages/register.php'); ?>" class="block bg-white text-[#f99d27] px-4 py-2 rounded-full font-semibold">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    <?php endif; ?>
    <main>

