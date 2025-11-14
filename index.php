<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db_mysql.php';

$pageTitle = 'Home - CBSE Educational Portal';
include __DIR__ . '/includes/header.php';

// Fetch featured subjects
$subjects = $pdo->query("SELECT * FROM subjects ORDER BY class, name LIMIT 12")->fetchAll();
?>

<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-[#f99d27] via-orange-400 to-yellow-400 text-white overflow-hidden pt-24 md:pt-28">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute top-20 left-10 w-20 h-20 bg-white opacity-20 rounded-full animate-bounce"></div>
        <div class="absolute top-40 right-20 w-16 h-16 bg-white opacity-20 rounded-full animate-pulse"></div>
        <div class="absolute bottom-20 left-1/4 w-12 h-12 bg-white opacity-20 rounded-full animate-bounce delay-300"></div>
    </div>

    <div class="container mx-auto px-4 py-20 md:py-32 relative z-10">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <!-- Left: Text Content -->
            <div class="text-center md:text-left">
                <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight animate-fade-in">
                    Learn Smarter,<br>
                    <span class="text-yellow-200">Play Harder</span>
                </h1>
                <p class="text-xl md:text-2xl mb-8 text-orange-50 leading-relaxed">
                    Explore CBSE Study Materials & Fun Quizzes!
                </p>
                <p class="text-lg mb-8 text-orange-100">
                    From Class 1 to 12, explore notes, question papers, and interactive quizzes designed just for you!
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                    <a href="<?php echo isLoggedIn() ? url('pages/dashboard.php') : url('pages/register.php'); ?>"
                        class="inline-block bg-emerald-500 hover:bg-emerald-600 text-white px-8 py-4 rounded-full font-bold text-lg shadow-lg transform hover:scale-105 transition-all duration-300 animate-pulse">
                        🚀 Start Learning
                    </a>
                    <a href="<?php echo isLoggedIn() ? url('pages/dashboard.php') : url('pages/login.php'); ?>"
                        class="inline-block bg-white text-[#f99d27] px-8 py-4 rounded-full font-bold text-lg shadow-lg border-2 border-white hover:bg-orange-50 transform hover:scale-105 transition-all duration-300">
                        📝 Take a Quiz
                    </a>
                </div>
            </div>

            <!-- Right: Illustration Placeholder -->
            <div class="hidden md:block relative">
                <div class="bg-white/20 backdrop-blur-sm rounded-3xl p-8 shadow-2xl transform hover:scale-105 transition-transform duration-300">
                    <div class="text-center">
                        <img src="art.png" alt="Hero Image" class="w-full h-auto">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Floating Icons -->
    <div class="absolute bottom-10 left-10 text-4xl animate-bounce">📖</div>
    <div class="absolute top-20 right-10 text-3xl animate-pulse">⭐</div>
    <div class="absolute bottom-32 right-20 text-4xl animate-bounce delay-200">✏️</div>
</section>

<!-- Subjects / Classes Grid Section -->
<section class="py-16 bg-gradient-to-b from-sky-50 to-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                Explore by <span class="text-[#f99d27]">Class</span>
            </h2>
            <p class="text-xl text-gray-600">Choose your class and start your learning journey!</p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-6">
            <?php
            $classIcons = ['1️⃣', '2️⃣', '3️⃣', '4️⃣', '5️⃣', '6️⃣', '7️⃣', '8️⃣', '9️⃣', '🔟', '1️⃣1️⃣', '1️⃣2️⃣'];
            $classColors = [
                'from-pink-400 to-rose-400',
                'from-blue-400 to-cyan-400',
                'from-green-400 to-emerald-400',
                'from-yellow-400 to-orange-400',
                'from-purple-400 to-pink-400',
                'from-indigo-400 to-blue-400',
                'from-teal-400 to-green-400',
                'from-red-400 to-pink-400',
                'from-amber-400 to-yellow-400',
                'from-violet-400 to-purple-400',
                'from-sky-400 to-blue-400',
                'from-emerald-400 to-teal-400'
            ];

            for ($i = 1; $i <= 12; $i++):
                $colorIndex = ($i - 1) % count($classColors);
            ?>
                <a href="<?php echo url('pages/dashboard.php'); ?>"
                    class="group bg-gradient-to-br <?php echo $classColors[$colorIndex]; ?> rounded-2xl p-6 text-center transform hover:scale-110 hover:rotate-2 transition-all duration-300 shadow-lg hover:shadow-2xl">
                    <div class="text-5xl mb-3 group-hover:scale-125 transition-transform duration-300">
                        <?php echo $classIcons[$i - 1]; ?>
                    </div>
                    <h3 class="text-xl font-bold text-white">Class <?php echo $i; ?></h3>
                    <p class="text-white/80 text-sm mt-2">Explore Now →</p>
                </a>
            <?php endfor; ?>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                Why Choose <span class="text-[#f99d27]">Us</span>?
            </h2>
            <p class="text-xl text-gray-600">Everything you need to excel in your studies</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Feature 1: Study Notes -->
            <div class="bg-gradient-to-br from-blue-50 to-cyan-50 rounded-2xl p-8 text-center transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl border-2 border-blue-100">
                <div class="text-6xl mb-4 animate-bounce">📚</div>
                <h3 class="text-2xl font-bold text-gray-800 mb-3">Study Notes & Guides</h3>
                <p class="text-gray-600 leading-relaxed">
                    Comprehensive study materials, notes, and guides for all subjects from Class 1 to 12.
                </p>
            </div>

            <!-- Feature 2: Interactive Quizzes -->
            <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-2xl p-8 text-center transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl border-2 border-purple-100">
                <div class="text-6xl mb-4 animate-pulse">🧠</div>
                <h3 class="text-2xl font-bold text-gray-800 mb-3">Interactive Quizzes</h3>
                <p class="text-gray-600 leading-relaxed">
                    Test your knowledge with fun, interactive quizzes designed to make learning enjoyable.
                </p>
            </div>

            <!-- Feature 3: Track Progress -->
            <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-2xl p-8 text-center transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl border-2 border-green-100">
                <div class="text-6xl mb-4 animate-bounce delay-200">📈</div>
                <h3 class="text-2xl font-bold text-gray-800 mb-3">Track Your Progress</h3>
                <p class="text-gray-600 leading-relaxed">
                    Monitor your learning journey with detailed progress reports and analytics.
                </p>
            </div>

            <!-- Feature 4: Badges & Certificates -->
            <div class="bg-gradient-to-br from-yellow-50 to-orange-50 rounded-2xl p-8 text-center transform hover:scale-105 transition-all duration-300 shadow-lg hover:shadow-xl border-2 border-yellow-100">
                <div class="text-6xl mb-4 animate-pulse delay-300">🏆</div>
                <h3 class="text-2xl font-bold text-gray-800 mb-3">Earn Badges & Certificates</h3>
                <p class="text-gray-600 leading-relaxed">
                    Get rewarded for your achievements with badges and certificates as you progress.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-16 bg-gradient-to-r from-indigo-50 via-purple-50 to-pink-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                What <span class="text-[#f99d27]">Students</span> Say
            </h2>
            <p class="text-xl text-gray-600">Join thousands of happy learners!</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Testimonial 1 -->
            <div class="bg-white rounded-2xl p-6 shadow-lg transform hover:scale-105 transition-all duration-300 border-l-4 border-[#f99d27]">
                <div class="flex items-center mb-4">
                    <div class="text-4xl mr-4">⭐</div>
                    <div class="text-4xl mr-4">⭐</div>
                    <div class="text-4xl mr-4">⭐</div>
                    <div class="text-4xl mr-4">⭐</div>
                    <div class="text-4xl">⭐</div>
                </div>
                <p class="text-gray-700 mb-4 italic">
                    "MyCBSEGuide helped me ace my Class 10 exams! The quizzes are so fun and the notes are super helpful."
                </p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gradient-to-br from-pink-400 to-rose-400 rounded-full flex items-center justify-center text-white font-bold text-xl mr-3">
                        A
                    </div>
                    <div>
                        <p class="font-bold text-gray-800">Aditi</p>
                        <p class="text-sm text-gray-600">Class 10 Student</p>
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="bg-white rounded-2xl p-6 shadow-lg transform hover:scale-105 transition-all duration-300 border-l-4 border-emerald-500">
                <div class="flex items-center mb-4">
                    <div class="text-4xl mr-4">⭐</div>
                    <div class="text-4xl mr-4">⭐</div>
                    <div class="text-4xl mr-4">⭐</div>
                    <div class="text-4xl mr-4">⭐</div>
                    <div class="text-4xl">⭐</div>
                </div>
                <p class="text-gray-700 mb-4 italic">
                    "My daughter loves the interactive quizzes! It makes studying so much more engaging and fun."
                </p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-cyan-400 rounded-full flex items-center justify-center text-white font-bold text-xl mr-3">
                        P
                    </div>
                    <div>
                        <p class="font-bold text-gray-800">Priya's Mom</p>
                        <p class="text-sm text-gray-600">Parent</p>
                    </div>
                </div>
            </div>

            <!-- Testimonial 3 -->
            <div class="bg-white rounded-2xl p-6 shadow-lg transform hover:scale-105 transition-all duration-300 border-l-4 border-purple-500">
                <div class="flex items-center mb-4">
                    <div class="text-4xl mr-4">⭐</div>
                    <div class="text-4xl mr-4">⭐</div>
                    <div class="text-4xl mr-4">⭐</div>
                    <div class="text-4xl mr-4">⭐</div>
                    <div class="text-4xl">⭐</div>
                </div>
                <p class="text-gray-700 mb-4 italic">
                    "The study materials are comprehensive and well-organized. Perfect for quick revision before exams!"
                </p>
                <div class="flex items-center">
                    <div class="w-12 h-12 bg-gradient-to-br from-yellow-400 to-orange-400 rounded-full flex items-center justify-center text-white font-bold text-xl mr-3">
                        R
                    </div>
                    <div>
                        <p class="font-bold text-gray-800">Rahul</p>
                        <p class="text-sm text-gray-600">Class 12 Student</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gradient-to-r from-[#f99d27] to-yellow-400 text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl md:text-5xl font-bold mb-6">Ready to Start Learning?</h2>
        <p class="text-xl mb-8 text-orange-50">Join thousands of students already learning with us!</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <?php if (isLoggedIn()): ?>
                <a href="<?php echo url('pages/dashboard.php'); ?>"
                    class="inline-block bg-white text-[#f99d27] px-10 py-4 rounded-full font-bold text-lg shadow-xl transform hover:scale-110 transition-all duration-300">
                    🎯 Go to Dashboard
                </a>
            <?php else: ?>
                <a href="<?php echo url('pages/register.php'); ?>"
                    class="inline-block bg-white text-[#f99d27] px-10 py-4 rounded-full font-bold text-lg shadow-xl transform hover:scale-110 transition-all duration-300">
                    🎯 Create Free Account
                </a>
                <a href="<?php echo url('pages/login.php'); ?>"
                    class="inline-block bg-emerald-500 hover:bg-emerald-600 text-white px-10 py-4 rounded-full font-bold text-lg shadow-xl transform hover:scale-110 transition-all duration-300">
                    🔑 Login
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<style>
    @keyframes fade-in {
        from {
            opacity: 0;
            transform: translateY(20px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in {
        animation: fade-in 1s ease-out;
    }

    .delay-200 {
        animation-delay: 0.2s;
    }

    .delay-300 {
        animation-delay: 0.3s;
    }
</style>

<?php include __DIR__ . '/includes/footer.php'; ?>