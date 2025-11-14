<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db_mysql.php';
require_once __DIR__ . '/../includes/db_mongo.php';

requireLogin();

$role = getUserRole();
$userId = $_SESSION['user_id'];
$userName = $_SESSION['name'];
$userEmail = $_SESSION['email'] ?? '';

// Fetch subjects
$subjects = $pdo->query("SELECT * FROM subjects ORDER BY class, name")->fetchAll();

// Fetch available quizzes
$quizzes = $pdo->query("SELECT qm.*, s.name as subject_name, s.class 
                        FROM quiz_meta qm 
                        JOIN subjects s ON qm.subject_id = s.id 
                        ORDER BY s.class, s.name")->fetchAll();

// Fetch user's quiz results from MongoDB
$userResults = [];
$totalQuizzesTaken = 0;
$totalScore = 0;
$totalQuestions = 0;
$badgesEarned = 0;
try {
    $results = $resultsCollection->find(['user_id' => (int)$userId], ['sort' => ['date' => -1], 'limit' => 10]);
    foreach ($results as $result) {
        $userResults[] = $result;
        $totalQuizzesTaken++;
        $totalScore += $result['score'] ?? 0;
        $totalQuestions += $result['total'] ?? 0;
        // Award badge for high scores
        if (isset($result['score']) && isset($result['total']) && $result['total'] > 0) {
            $percentage = ($result['score'] / $result['total']) * 100;
            if ($percentage >= 90) $badgesEarned++;
        }
    }
} catch (Exception $e) {
    // Handle error silently
}

$averageScore = $totalQuestions > 0 ? round(($totalScore / $totalQuestions) * 100) : 0;
$studyHours = round($totalQuizzesTaken * 0.5); // Estimate: 30 min per quiz

// Get current time greeting
$hour = (int)date('H');
$greeting = ($hour < 12) ? 'Good Morning' : (($hour < 17) ? 'Good Afternoon' : 'Good Evening');

// Motivational quotes
$quotes = [
    "Every expert was once a beginner — keep going 🚀",
    "The more you learn, the more you earn! 🌟",
    "Success is the sum of small efforts repeated day in and day out! 💪",
    "You're doing amazing! Keep up the great work! ⭐",
    "Learning never exhausts the mind! Keep exploring! 📚"
];
$randomQuote = $quotes[array_rand($quotes)];

// Get upcoming quizzes (quizzes not yet taken)
$upcomingQuizzes = [];
$takenQuizIds = array_map(function ($r) {
    return $r['quiz_id'] ?? '';
}, $userResults);
foreach ($quizzes as $quiz) {
    if (!in_array($quiz['mongo_quiz_id'], $takenQuizIds)) {
        $upcomingQuizzes[] = $quiz;
    }
}
$upcomingQuizzes = array_slice($upcomingQuizzes, 0, 6);

// Show access error if redirected from admin page
if (isset($_SESSION['access_error'])) {
    $accessError = $_SESSION['access_error'];
    unset($_SESSION['access_error']);
}

$pageTitle = 'Dashboard';
include __DIR__ . '/../includes/header.php';
?>

<?php if (isset($accessError)): ?>
    <div class="max-w-4xl mx-auto px-4 py-4">
        <div class="bg-red-50 border-2 border-red-200 text-red-700 px-6 py-4 rounded-xl mb-4 shadow-lg">
            <div class="flex items-center">
                <span class="text-3xl mr-3">⚠️</span>
                <div>
                    <p class="font-bold text-lg">Access Denied</p>
                    <p><?php echo e($accessError); ?></p>
                    <p class="text-sm mt-2">Please make sure you're logged in with an admin account.</p>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

<!-- Dashboard Top Navigation
<nav class="bg-white shadow-md sticky top-0 z-40 border-b border-gray-200">
    <div class="container mx-auto px-4 py-3">
        <div class="flex justify-between items-center">
             Logo
            <a href="<?php echo url(); ?>" class="text-xl font-bold text-gray-800 flex items-center hover:text-[#f99d27] transition-colors">
                <span class="text-2xl mr-2">🎓</span>
                <span>CBSE Learner</span>
            </a>

            Search Bar (Optional)
            <div class="hidden md:flex flex-1 max-w-md mx-8">
                <div class="relative w-full">
                    <input type="text"
                        placeholder="Search quizzes, subjects..."
                        class="w-full px-4 py-2 pl-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent">
                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">🔍</span>
                </div>
            </div>

            Profile Dropdown
            <div id="profileSection" class="relative">
                <button onclick="toggleProfileDropdown()"
                    class="flex items-center space-x-2 bg-gray-50 hover:bg-gray-100 rounded-lg px-3 py-2 transition-all duration-200">
                    <div class="w-8 h-8 bg-gradient-to-br from-indigo-500 to-sky-500 rounded-full flex items-center justify-center text-white font-semibold">
                        <?php echo strtoupper(substr($userName, 0, 1)); ?>
                    </div>
                    <span class="hidden md:block font-medium text-gray-700"><?php echo e($userName); ?></span>
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>

                Dropdown Menu
                <div id="profileDropdown"
                    class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-xl border border-gray-200 py-2 z-50">
                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center">
                        <span class="mr-2">👤</span> My Profile
                    </a>
                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center">
                        <span class="mr-2">⚙️</span> Settings
                    </a>
                    <hr class="my-2">
                    <a href="<?php echo url('pages/logout.php'); ?>" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center">
                        <span class="mr-2">🚪</span> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav> 
-->

<!-- Main Dashboard Content -->
<div class="container mx-auto px-4 py-6">
    <!-- Welcome Section -->
    <div class="bg-gradient-to-r from-indigo-500 via-purple-500 to-sky-500 text-white rounded-2xl p-8 mb-6 shadow-xl relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-10 rounded-full -mr-32 -mt-32"></div>
        <div class="absolute bottom-0 left-0 w-48 h-48 bg-white opacity-10 rounded-full -ml-24 -mb-24"></div>
        <div class="relative z-10">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div>
                    <p class="text-lg text-indigo-100 mb-2"><?php echo $greeting; ?>, <?php echo e($userName); ?> 👋</p>
                    <h1 class="text-3xl md:text-4xl font-bold mb-2">Welcome Back!</h1>
                    <p class="text-indigo-100 text-lg">Keep learning and tracking your progress.</p>
                    <p class="text-sm text-indigo-200 mt-2"><?php echo date('l, F j, Y'); ?></p>
                </div>
                <div class="text-6xl md:text-7xl opacity-80">📚</div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <!-- Total Quizzes Taken -->
        <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 p-6 border border-gray-100 transform hover:scale-105">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-lg flex items-center justify-center text-2xl">
                    🧠
                </div>
                <span class="text-xs font-semibold text-green-600 bg-green-50 px-2 py-1 rounded-full">+<?php echo $totalQuizzesTaken; ?></span>
            </div>
            <p class="text-3xl font-bold text-gray-800 mb-1"><?php echo $totalQuizzesTaken; ?></p>
            <p class="text-sm text-gray-500">Quizzes Taken</p>
        </div>

        <!-- Badges Earned -->
        <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 p-6 border border-gray-100 transform hover:scale-105">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-lg flex items-center justify-center text-2xl">
                    🏆
                </div>
                <span class="text-xs font-semibold text-yellow-600 bg-yellow-50 px-2 py-1 rounded-full">New</span>
            </div>
            <p class="text-3xl font-bold text-gray-800 mb-1"><?php echo $badgesEarned; ?></p>
            <p class="text-sm text-gray-500">Badges Earned</p>
        </div>

        <!-- Study Hours -->
        <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 p-6 border border-gray-100 transform hover:scale-105">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-teal-600 rounded-lg flex items-center justify-center text-2xl">
                    ⏰
                </div>
                <span class="text-xs font-semibold text-emerald-600 bg-emerald-50 px-2 py-1 rounded-full">Active</span>
            </div>
            <p class="text-3xl font-bold text-gray-800 mb-1"><?php echo $studyHours; ?></p>
            <p class="text-sm text-gray-500">Study Hours</p>
        </div>

        <!-- Average Score -->
        <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 p-6 border border-gray-100 transform hover:scale-105">
            <div class="flex items-center justify-between mb-4">
                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-600 rounded-lg flex items-center justify-center text-2xl">
                    📈
                </div>
                <span class="text-xs font-semibold <?php echo $averageScore >= 80 ? 'text-green-600 bg-green-50' : ($averageScore >= 60 ? 'text-yellow-600 bg-yellow-50' : 'text-red-600 bg-red-50'); ?> px-2 py-1 rounded-full">
                    <?php echo $averageScore >= 80 ? 'Great' : ($averageScore >= 60 ? 'Good' : 'Improve'); ?>
                </span>
            </div>
            <p class="text-3xl font-bold text-gray-800 mb-1"><?php echo $averageScore; ?>%</p>
            <p class="text-sm text-gray-500">Average Score</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Recent Activities / Quizzes -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-800 flex items-center">
                        <span class="text-2xl mr-2">📊</span> Recent Activities
                    </h2>
                    <a href="#" class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold">View All →</a>
                </div>

                <?php if (empty($userResults)): ?>
                    <div class="text-center py-12">
                        <div class="text-5xl mb-4">📝</div>
                        <p class="text-gray-500 mb-4">No quiz results yet</p>
                        <a href="<?php echo url('pages/dashboard.php'); ?>"
                            class="inline-block bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-6 py-2 rounded-lg font-semibold hover:from-purple-600 hover:to-indigo-500 transition-all duration-300">
                            Take Your First Quiz
                        </a>
                    </div>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach (array_slice($userResults, 0, 5) as $result):
                            $percentage = isset($result['total']) && $result['total'] > 0 ? round(($result['score'] / $result['total']) * 100) : 0;
                            $colorClass = $percentage >= 80 ? 'from-green-400 to-emerald-500' : ($percentage >= 60 ? 'from-yellow-400 to-orange-500' : 'from-red-400 to-pink-500');
                        ?>
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-all duration-200 border border-gray-200">
                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-800 mb-1"><?php echo e($result['quiz_id'] ?? 'Quiz'); ?></h3>
                                    <div class="flex items-center space-x-4 text-sm text-gray-600">
                                        <span>Score: <strong class="text-gray-800"><?php echo e($result['score'] ?? 0); ?>/<?php echo e($result['total'] ?? 0); ?></strong></span>
                                        <span>•</span>
                                        <span><?php echo e($result['date'] ?? 'N/A'); ?></span>
                                    </div>
                                    <div class="mt-2 w-full bg-gray-200 rounded-full h-2 overflow-hidden">
                                        <div class="bg-gradient-to-r <?php echo $colorClass; ?> h-2 rounded-full transition-all duration-500"
                                            style="width: <?php echo $percentage; ?>%"></div>
                                    </div>
                                </div>
                                <a href="<?php echo url('pages/quiz.php?id=' . ($result['quiz_id'] ?? '')); ?>"
                                    class="ml-4 text-sm text-white bg-indigo-500 hover:bg-indigo-600 px-4 py-2 rounded-lg font-semibold transition-all duration-200 whitespace-nowrap">
                                    Retake
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Motivation / Leaderboard Section -->
        <div>
            <div class="bg-gradient-to-br from-sky-50 to-indigo-50 rounded-xl p-6 border-2 border-sky-100 mb-6">
                <div class="text-center">
                    <div class="text-5xl mb-4">💪</div>
                    <p class="text-gray-700 italic text-lg font-medium leading-relaxed">
                        "<?php echo $randomQuote; ?>"
                    </p>
                </div>
            </div>

            <?php if ($role === 'admin'): ?>
                <div class="bg-gradient-to-r from-purple-50 to-indigo-50 rounded-xl shadow-md p-6 border-2 border-purple-200">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <span class="text-2xl mr-2">⚙️</span> Admin Portal
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                        <a href="<?php echo url('pages/admin/dashboard.php'); ?>"
                            class="block text-center bg-gradient-to-r from-indigo-500 to-purple-600 text-white py-3 px-4 rounded-lg font-semibold hover:from-purple-600 hover:to-indigo-500 transition-all duration-300 shadow-lg">
                            📊 Admin Dashboard
                        </a>
                        <a href="<?php echo url('pages/admin.php'); ?>"
                            class="block text-center bg-gradient-to-r from-[#f99d27] to-orange-500 text-white py-3 px-4 rounded-lg font-semibold hover:from-orange-500 hover:to-[#f99d27] transition-all duration-300 shadow-lg">
                            ⚙️ Manage Content
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Subjects Section -->
    <?php if (!empty($subjects)): ?>
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                <span class="text-3xl mr-2">📚</span> Explore Subjects
            </h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                <?php foreach (array_slice($subjects, 0, 8) as $subject): ?>
                    <a href="<?php echo url('pages/subject.php?id=' . $subject['id']); ?>"
                        class="bg-white rounded-xl shadow-md p-5 hover:shadow-xl transition-all duration-300 border border-gray-100 transform hover:scale-105 text-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center text-3xl mx-auto mb-3">
                            📖
                        </div>
                        <h3 class="font-bold text-gray-800 mb-1"><?php echo e($subject['name']); ?></h3>
                        <p class="text-sm text-gray-500">Class <?php echo e($subject['class']); ?></p>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Upcoming Quizzes / Recommendations -->
    <div class="mb-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                <span class="text-3xl mr-2">🚀</span> Recommended Quizzes
            </h2>
            <a href="#" class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold">View All →</a>
        </div>

        <?php if (empty($upcomingQuizzes) && empty($quizzes)): ?>
            <div class="bg-white rounded-xl shadow-md p-8 text-center border border-gray-100">
                <div class="text-5xl mb-4">📚</div>
                <p class="text-gray-500 mb-4">No quizzes available yet</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php
                $displayQuizzes = !empty($upcomingQuizzes) ? $upcomingQuizzes : array_slice($quizzes, 0, 6);
                $subjectColors = [
                    'Mathematics' => 'from-blue-500 to-indigo-600',
                    'Science' => 'from-green-500 to-emerald-600',
                    'English' => 'from-rose-500 to-pink-600',
                    'Social Studies' => 'from-purple-500 to-violet-600',
                    'default' => 'from-gray-500 to-gray-600'
                ];
                foreach ($displayQuizzes as $quiz):
                    $colorClass = $subjectColors[$quiz['subject_name']] ?? $subjectColors['default'];
                ?>
                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 p-6 border border-gray-100 transform hover:scale-105">
                        <div class="flex items-start justify-between mb-4">
                            <div class="w-14 h-14 bg-gradient-to-br <?php echo $colorClass; ?> rounded-xl flex items-center justify-center text-2xl text-white shadow-lg">
                                <?php
                                $icons = ['Mathematics' => '🔢', 'Science' => '🧪', 'English' => '📖', 'Social Studies' => '🌍'];
                                echo $icons[$quiz['subject_name']] ?? '📚';
                                ?>
                            </div>
                            <span class="bg-indigo-100 text-indigo-600 px-3 py-1 rounded-full text-xs font-semibold">
                                Class <?php echo e($quiz['class']); ?>
                            </span>
                        </div>
                        <h3 class="text-lg font-bold text-gray-800 mb-2"><?php echo e($quiz['title']); ?></h3>
                        <p class="text-sm text-gray-600 mb-4"><?php echo e($quiz['subject_name']); ?></p>
                        <a href="<?php echo url('pages/quiz.php?id=' . $quiz['id']); ?>"
                            class="block w-full text-center bg-gradient-to-r from-green-400 to-emerald-500 text-white py-2.5 px-4 rounded-lg font-semibold hover:from-emerald-500 hover:to-green-400 transition-all duration-300 shadow-md hover:shadow-lg">
                            Start Now →
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Footer -->
<footer class="bg-gray-100 border-t border-gray-200 mt-12 py-6">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row justify-between items-center text-sm text-gray-600">
            <p>&copy; <?php echo date('Y'); ?> CBSE Educational Portal. All rights reserved.</p>
            <p class="mt-2 md:mt-0">Version 1.0.0 | Made with ❤️ for students</p>
        </div>
    </div>
</footer>

<script>
    function toggleProfileDropdown() {
        const dropdown = document.getElementById('profileDropdown');
        dropdown.classList.toggle('hidden');
    }

    // Close dropdown when clicking outside
    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('profileDropdown');
        const profileSection = document.getElementById('profileSection');

        if (!profileSection.contains(event.target)) {
            dropdown.classList.add('hidden');
        }
    });
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>