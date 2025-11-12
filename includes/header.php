<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? e($pageTitle) : 'CBSE Educational Portal'; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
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
                    <span class="block text-yellow-100"><?php echo e($_SESSION['name'] ?? 'User'); ?></span>
                    <a href="<?php echo url('pages/logout.php'); ?>" class="block bg-white/20 hover:bg-white/30 px-4 py-2 rounded-full font-semibold">Logout</a>
                <?php else: ?>
                    <a href="<?php echo url('pages/login.php'); ?>" class="block hover:text-yellow-200 font-semibold">Login</a>
                    <a href="<?php echo url('pages/register.php'); ?>" class="block bg-white text-[#f99d27] px-4 py-2 rounded-full font-semibold">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <main>

