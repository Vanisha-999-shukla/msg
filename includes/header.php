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
    // Check if we're on the landing page (index.php) or login page
    $currentScript = basename($_SERVER['PHP_SELF'] ?? '');
    $requestUri = $_SERVER['REQUEST_URI'] ?? '';
    $isLandingPage = ($currentScript === 'index.php' || 
                      $currentScript === '' ||
                      $requestUri === '/' || 
                      $requestUri === '' ||
                      (strpos($requestUri, '/index.php') !== false && strpos($requestUri, '/pages/') === false));
    
    $isLoginPage = ($currentScript === 'login.php' || strpos($requestUri, '/login.php') !== false);
    $isRegisterPage = ($currentScript === 'register.php' || strpos($requestUri, '/register.php') !== false);
    $showTransparentNav = $isLandingPage || $isLoginPage || $isRegisterPage;
    
    if ($showTransparentNav): ?>
        <!-- Transparent Navbar for Landing Page and Login Page -->
        <nav class="absolute top-0 left-0 right-0 z-50 bg-transparent">
            <div class="container mx-auto px-4 py-6">
                <div class="flex justify-between items-center">
                    <a href="<?php echo url(); ?>" class="text-2xl md:text-3xl font-bold flex items-center <?php echo $isLandingPage ? 'text-white hover:text-yellow-200 drop-shadow-lg' : 'text-gray-800 hover:text-[#f99d27]'; ?> transition-colors duration-300">
                        <span class="text-3xl md:text-4xl mr-2">🎓</span>
                        <span>CBSE Learner</span>
                    </a>
                    <div class="hidden md:flex space-x-6 items-center">
                        <?php if (isLoggedIn()): ?>
                            <?php if (getUserRole() === 'admin'): ?>
                                <a href="<?php echo url('pages/admin/dashboard.php'); ?>" class="<?php echo $isLandingPage ? 'bg-white/20 hover:bg-white/30 text-white' : 'bg-[#f99d27]/20 hover:bg-[#f99d27]/30 text-gray-800'; ?> backdrop-blur-sm px-4 py-2 rounded-full font-semibold transition-all duration-300">⚙️ Admin</a>
                            <?php endif; ?>
                            <span class="<?php echo $isLandingPage ? 'text-white bg-white/20' : 'text-gray-800 bg-[#f99d27]/20'; ?> px-3 py-1 backdrop-blur-sm rounded-full text-sm"><?php echo e($_SESSION['name'] ?? 'User'); ?></span>
                            <a href="<?php echo url('pages/logout.php'); ?>" class="<?php echo $isLandingPage ? 'bg-white/20 hover:bg-white/30 text-white' : 'bg-[#f99d27]/20 hover:bg-[#f99d27]/30 text-gray-800'; ?> backdrop-blur-sm px-4 py-2 rounded-full font-semibold transition-all duration-300">Logout</a>
                        <?php else: ?>
                            <a href="<?php echo url('pages/login.php'); ?>" class="<?php echo $isLandingPage ? 'text-white hover:text-yellow-200 drop-shadow-md' : 'text-gray-800 hover:text-[#f99d27]'; ?> font-semibold transition-colors duration-300">Login</a>
                            <a href="<?php echo url('pages/register.php'); ?>" class="bg-white text-[#f99d27] hover:bg-yellow-50 px-4 py-2 rounded-full font-semibold transition-all duration-300 shadow-lg">Register</a>
                        <?php endif; ?>
                    </div>
                    <!-- Mobile Menu Button -->
                    <button class="md:hidden text-2xl <?php echo $isLandingPage ? 'text-white' : 'text-gray-800'; ?>" onclick="toggleMobileMenu()">☰</button>
                </div>
                <!-- Mobile Menu -->
                <div id="mobileMenu" class="hidden md:hidden mt-4 pb-4 space-y-3">
                    <?php if (isLoggedIn()): ?>
                        <?php if (getUserRole() === 'admin'): ?>
                            <a href="<?php echo url('pages/admin/dashboard.php'); ?>" class="block <?php echo $isLandingPage ? 'bg-white/20 hover:bg-white/30 text-white' : 'bg-[#f99d27]/20 hover:bg-[#f99d27]/30 text-gray-800'; ?> backdrop-blur-sm px-4 py-2 rounded-full font-semibold mb-2">⚙️ Admin</a>
                        <?php endif; ?>
                        <span class="block <?php echo $isLandingPage ? 'text-white' : 'text-gray-800'; ?>"><?php echo e($_SESSION['name'] ?? 'User'); ?></span>
                        <a href="<?php echo url('pages/logout.php'); ?>" class="block <?php echo $isLandingPage ? 'bg-white/20 hover:bg-white/30 text-white' : 'bg-[#f99d27]/20 hover:bg-[#f99d27]/30 text-gray-800'; ?> backdrop-blur-sm px-4 py-2 rounded-full font-semibold">Logout</a>
                    <?php else: ?>
                        <a href="<?php echo url('pages/login.php'); ?>" class="block <?php echo $isLandingPage ? 'text-white hover:text-yellow-200' : 'text-gray-800 hover:text-[#f99d27]'; ?> font-semibold">Login</a>
                        <a href="<?php echo url('pages/register.php'); ?>" class="block bg-white text-[#f99d27] px-4 py-2 rounded-full font-semibold">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>
    <?php else: ?>
        <!-- Full Navbar for Other Pages -->
        <nav class="sticky top-0 z-50 w-full">
            <div class="bg-gradient-to-r from-[#f99d27] to-orange-500 text-white shadow-xl rounded-b-2xl">
                <div class="container mx-auto px-4 py-4">
                    <div class="flex justify-between items-center">
                        <a href="<?php echo url(); ?>" class="text-2xl md:text-3xl font-bold flex items-center hover:scale-105 transition-transform duration-300">
                            <span class="text-3xl mr-2">🎓</span>
                            <span>CBSE Learner</span>
                        </a>
                        <div class="hidden md:flex space-x-6 items-center">
                            <a href="<?php echo url('pages/dashboard.php'); ?>" class="hover:text-yellow-200 font-semibold transition-colors duration-300">Home</a>
                            <a href="<?php echo url('pages/subjects.php'); ?>" class="hover:text-yellow-200 font-semibold transition-colors duration-300">Subjects</a>
                            <a href="<?php echo url('pages/quizzes.php'); ?>" class="hover:text-yellow-200 font-semibold transition-colors duration-300">Quizzes</a>
                            <?php if (isLoggedIn()): ?>
                                <?php if (getUserRole() === 'admin'): ?>
                                    <a href="<?php echo url('pages/admin/dashboard.php'); ?>" class="bg-white/20 hover:bg-white/30 px-4 py-2 rounded-full font-semibold transition-all duration-300">⚙️ Admin</a>
                                <?php endif; ?>
                                <a href="<?php echo url('pages/profile.php'); ?>" class="text-yellow-100 hover:text-yellow-200 font-semibold transition-colors duration-300">Profile</a>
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
                        <a href="<?php echo url('pages/dashboard.php'); ?>" class="block hover:text-yellow-200 font-semibold">Home</a>
                        <a href="<?php echo url('pages/subjects.php'); ?>" class="block hover:text-yellow-200 font-semibold">Subjects</a>
                        <a href="<?php echo url('pages/quizzes.php'); ?>" class="block hover:text-yellow-200 font-semibold">Quizzes</a>
                        <?php if (isLoggedIn()): ?>
                            <?php if (getUserRole() === 'admin'): ?>
                                <a href="<?php echo url('pages/admin/dashboard.php'); ?>" class="block bg-white/20 hover:bg-white/30 px-4 py-2 rounded-full font-semibold mb-2">⚙️ Admin</a>
                            <?php endif; ?>
                            <a href="<?php echo url('pages/profile.php'); ?>" class="block text-yellow-100 hover:text-yellow-200 font-semibold mb-2">Profile</a>
                            <span class="block text-yellow-100"><?php echo e($_SESSION['name'] ?? 'User'); ?></span>
                            <a href="<?php echo url('pages/logout.php'); ?>" class="block bg-white/20 hover:bg-white/30 px-4 py-2 rounded-full font-semibold">Logout</a>
                        <?php else: ?>
                            <a href="<?php echo url('pages/login.php'); ?>" class="block hover:text-yellow-200 font-semibold">Login</a>
                            <a href="<?php echo url('pages/register.php'); ?>" class="block bg-white text-[#f99d27] px-4 py-2 rounded-full font-semibold">Register</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </nav>
    <?php endif; ?>
    <main>

