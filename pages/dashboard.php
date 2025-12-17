<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db_mysql.php';
require_once __DIR__ . '/../includes/db_mongo.php';

requireLogin();

$role = getUserRole();
$userId = $_SESSION['user_id'];
$userName = $_SESSION['name'];
$userEmail = $_SESSION['email'] ?? '';
$userClass = $_SESSION['class'] ?? null;

// Fetch subjects filtered by user's class (if available)
if ($userClass) {
    $stmt = $pdo->prepare("SELECT * FROM subjects WHERE class = ? ORDER BY name");
    $stmt->execute([$userClass]);
    $subjects = $stmt->fetchAll();
} else {
    $subjects = $pdo->query("SELECT * FROM subjects ORDER BY CAST(class AS UNSIGNED), name")->fetchAll();
}

// Fetch available quizzes filtered by user's class (if available)
if ($userClass) {
    $stmt = $pdo->prepare("SELECT qm.*, s.name as subject_name, s.class 
                            FROM quiz_meta qm 
                            JOIN subjects s ON qm.subject_id = s.id 
                            WHERE s.class = ?
                            ORDER BY s.name, qm.title");
    $stmt->execute([$userClass]);
    $quizzes = $stmt->fetchAll();
} else {
    $quizzes = $pdo->query("SELECT qm.*, s.name as subject_name, s.class 
                            FROM quiz_meta qm 
                            JOIN subjects s ON qm.subject_id = s.id 
                            ORDER BY CAST(s.class AS UNSIGNED), s.name")->fetchAll();
}

// Fetch user's quiz results from MongoDB
$userResults = [];
$totalQuizzesTaken = 0;
$totalScore = 0;
$totalQuestions = 0;
$badgesEarned = 0;
if ($resultsCollection) {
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
    <div class="bg-gradient-to-r from-[#f99d27] via-orange-400 to-yellow-400 text-white rounded-3xl p-8 md:p-10 mb-8 shadow-2xl relative overflow-hidden border-4 border-white/20">
        <!-- Decorative Elements -->
        <div class="absolute top-0 right-0 w-72 h-72 bg-white opacity-10 rounded-full -mr-36 -mt-36 blur-2xl"></div>
        <div class="absolute bottom-0 left-0 w-56 h-56 bg-white opacity-10 rounded-full -ml-28 -mb-28 blur-2xl"></div>
        <div class="absolute top-10 right-10 w-32 h-32 bg-yellow-200 opacity-20 rounded-full blur-xl"></div>
        <div class="absolute bottom-10 left-10 w-24 h-24 bg-orange-200 opacity-20 rounded-full blur-xl"></div>

        <div class="relative z-10">
            <div class="flex items-center justify-between flex-wrap gap-6">
                <div class="flex-1">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center text-4xl shadow-lg">
                            👋
                        </div>
                        <div>
                            <p class="text-lg md:text-xl text-orange-50 font-semibold mb-1"><?php echo $greeting; ?>,</p>
                            <h1 class="text-3xl md:text-5xl font-bold text-white mb-2"><?php echo e($userName); ?>!</h1>
                        </div>
                    </div>
                    <p class="text-orange-50 text-lg md:text-xl mb-3 font-medium">Keep learning and tracking your progress 📈</p>
                    <div class="flex items-center gap-4 text-orange-100">
                        <div class="flex items-center gap-2 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full">
                            <span class="text-xl">📅</span>
                            <span class="text-sm font-semibold"><?php echo date('l, F j'); ?></span>
                        </div>
                        <div class="flex items-center gap-2 bg-white/20 backdrop-blur-sm px-4 py-2 rounded-full">
                            <span class="text-xl">⏰</span>
                            <span class="text-sm font-semibold"><?php echo date('g:i A'); ?></span>
                        </div>
                    </div>
                </div>
                <div class="hidden lg:block relative">
                    <div class="text-8xl md:text-9xl opacity-90 animate-pulse">🎓</div>
                    <div class="absolute -top-4 -right-4 text-4xl animate-bounce">⭐</div>
                    <div class="absolute -bottom-4 -left-4 text-3xl animate-pulse">✨</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6 mb-8">
        <!-- Total Quizzes Taken -->
        <div class="bg-gradient-to-br from-white to-orange-50/50 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 p-6 border-2 border-orange-100 transform hover:scale-105 relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-20 h-20 bg-[#f99d27]/10 rounded-full -mr-10 -mt-10 group-hover:scale-150 transition-transform duration-300"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-14 h-14 bg-gradient-to-br from-[#f99d27] to-orange-500 rounded-xl flex items-center justify-center text-3xl shadow-lg group-hover:scale-110 transition-transform duration-300">
                        🧠
                    </div>
                    <span class="text-xs font-bold text-[#f99d27] bg-orange-100 px-3 py-1 rounded-full border border-orange-200">+<?php echo $totalQuizzesTaken; ?></span>
                </div>
                <p class="text-4xl font-bold text-gray-800 mb-1"><?php echo $totalQuizzesTaken; ?></p>
                <p class="text-sm font-semibold text-gray-600">Quizzes Taken</p>
            </div>
        </div>

        <!-- Badges Earned -->
        <div class="bg-gradient-to-br from-white to-yellow-50/50 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 p-6 border-2 border-yellow-100 transform hover:scale-105 relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-20 h-20 bg-yellow-400/10 rounded-full -mr-10 -mt-10 group-hover:scale-150 transition-transform duration-300"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-14 h-14 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-xl flex items-center justify-center text-3xl shadow-lg group-hover:scale-110 transition-transform duration-300">
                        🏆
                    </div>
                    <span class="text-xs font-bold text-yellow-600 bg-yellow-100 px-3 py-1 rounded-full border border-yellow-200">New</span>
                </div>
                <p class="text-4xl font-bold text-gray-800 mb-1"><?php echo $badgesEarned; ?></p>
                <p class="text-sm font-semibold text-gray-600">Badges Earned</p>
            </div>
        </div>

        <!-- Study Hours -->
        <div class="bg-gradient-to-br from-white to-orange-50/50 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 p-6 border-2 border-orange-100 transform hover:scale-105 relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-20 h-20 bg-orange-400/10 rounded-full -mr-10 -mt-10 group-hover:scale-150 transition-transform duration-300"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-14 h-14 bg-gradient-to-br from-orange-400 to-[#f99d27] rounded-xl flex items-center justify-center text-3xl shadow-lg group-hover:scale-110 transition-transform duration-300">
                        ⏰
                    </div>
                    <span class="text-xs font-bold text-orange-600 bg-orange-100 px-3 py-1 rounded-full border border-orange-200">Active</span>
                </div>
                <p class="text-4xl font-bold text-gray-800 mb-1"><?php echo $studyHours; ?></p>
                <p class="text-sm font-semibold text-gray-600">Study Hours</p>
            </div>
        </div>

        <!-- Average Score -->
        <div class="bg-gradient-to-br from-white to-yellow-50/50 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 p-6 border-2 border-yellow-100 transform hover:scale-105 relative overflow-hidden group">
            <div class="absolute top-0 right-0 w-20 h-20 bg-yellow-400/10 rounded-full -mr-10 -mt-10 group-hover:scale-150 transition-transform duration-300"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-14 h-14 bg-gradient-to-br from-[#f99d27] to-yellow-500 rounded-xl flex items-center justify-center text-3xl shadow-lg group-hover:scale-110 transition-transform duration-300">
                        📈
                    </div>
                    <span class="text-xs font-bold <?php echo $averageScore >= 80 ? 'text-green-600 bg-green-100 border-green-200' : ($averageScore >= 60 ? 'text-yellow-600 bg-yellow-100 border-yellow-200' : 'text-red-600 bg-red-100 border-red-200'); ?> px-3 py-1 rounded-full border">
                        <?php echo $averageScore >= 80 ? 'Great' : ($averageScore >= 60 ? 'Good' : 'Improve'); ?>
                    </span>
                </div>
                <p class="text-4xl font-bold text-gray-800 mb-1"><?php echo $averageScore; ?>%</p>
                <p class="text-sm font-semibold text-gray-600">Average Score</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <!-- Recent Activities / Quizzes -->
        <div class="lg:col-span-2">
            <div class="bg-gradient-to-br from-white to-orange-50/30 rounded-2xl shadow-xl p-6 md:p-8 border-2 border-orange-100 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-40 h-40 bg-[#f99d27]/5 rounded-full -mr-20 -mt-20"></div>
                <div class="relative z-10">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-2xl font-bold text-gray-800 flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-[#f99d27] to-orange-500 rounded-xl flex items-center justify-center text-2xl mr-3 shadow-lg">
                                📊
                            </div>
                            Recent Activities
                        </h2>
                        <a href="#" class="text-sm text-[#f99d27] hover:text-orange-600 font-bold hover:underline flex items-center gap-1">
                            View All <span class="text-lg">→</span>
                        </a>
                    </div>

                    <?php if (empty($userResults)): ?>
                        <div class="text-center py-16">
                            <div class="w-24 h-24 bg-gradient-to-br from-[#f99d27]/20 to-orange-100 rounded-full flex items-center justify-center text-5xl mx-auto mb-6">
                                📝
                            </div>
                            <p class="text-gray-600 mb-2 font-semibold text-lg">No quiz results yet</p>
                            <p class="text-gray-500 mb-6 text-sm">Start your learning journey by taking your first quiz!</p>
                            <a href="<?php echo url('pages/dashboard.php'); ?>"
                                class="inline-block bg-gradient-to-r from-[#f99d27] to-orange-500 text-white px-8 py-3 rounded-xl font-bold hover:from-orange-500 hover:to-[#f99d27] transition-all duration-300 shadow-lg transform hover:scale-105">
                                🚀 Take Your First Quiz
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="space-y-4">
                            <?php foreach (array_slice($userResults, 0, 5) as $result):
                                $percentage = isset($result['total']) && $result['total'] > 0 ? round(($result['score'] / $result['total']) * 100) : 0;
                                $colorClass = $percentage >= 80 ? 'from-green-400 to-emerald-500' : ($percentage >= 60 ? 'from-[#f99d27] to-orange-500' : 'from-red-400 to-pink-500');
                                $badgeIcon = $percentage >= 80 ? '🏆' : ($percentage >= 60 ? '⭐' : '📚');
                            ?>
                                <div class="flex items-center justify-between p-5 bg-white rounded-xl hover:shadow-lg transition-all duration-300 border-2 border-orange-100 group">
                                    <div class="flex items-center gap-4 flex-1">
                                        <div class="w-14 h-14 bg-gradient-to-br <?php echo $colorClass; ?> rounded-xl flex items-center justify-center text-2xl shadow-md group-hover:scale-110 transition-transform duration-300">
                                            <?php echo $badgeIcon; ?>
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="font-bold text-gray-800 mb-2 text-lg"><?php echo e($result['quiz_id'] ?? 'Quiz'); ?></h3>
                                            <div class="flex items-center gap-4 text-sm text-gray-600 mb-3">
                                                <span class="flex items-center gap-1">
                                                    <span class="text-[#f99d27]">📊</span>
                                                    <strong class="text-gray-800"><?php echo e($result['score'] ?? 0); ?>/<?php echo e($result['total'] ?? 0); ?></strong>
                                                </span>
                                                <span class="text-gray-400">•</span>
                                                <span class="flex items-center gap-1">
                                                    <span class="text-[#f99d27]">📅</span>
                                                    <?php echo e($result['date'] ?? 'N/A'); ?>
                                                </span>
                                            </div>
                                            <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden shadow-inner">
                                                <div class="bg-gradient-to-r <?php echo $colorClass; ?> h-3 rounded-full transition-all duration-500 shadow-sm flex items-center justify-end pr-1"
                                                    style="width: <?php echo $percentage; ?>%">
                                                    <span class="text-xs font-bold text-white"><?php echo $percentage; ?>%</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <a href="<?php echo url('pages/quiz.php?id=' . ($result['quiz_id'] ?? '')); ?>"
                                        class="ml-4 text-sm text-white bg-gradient-to-r from-[#f99d27] to-orange-500 hover:from-orange-500 hover:to-[#f99d27] px-5 py-2.5 rounded-xl font-bold transition-all duration-300 whitespace-nowrap shadow-md hover:shadow-lg transform hover:scale-105">
                                        🔄 Retake
                                    </a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Motivation / Leaderboard Section -->
        <div>
            <div class="bg-gradient-to-br from-[#f99d27]/10 via-orange-50/50 to-yellow-50/50 rounded-2xl p-6 md:p-8 border-2 border-orange-200 mb-6 shadow-lg relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-yellow-200/20 rounded-full -mr-16 -mt-16"></div>
                <div class="relative z-10 text-center">
                    <div class="w-20 h-20 bg-gradient-to-br from-[#f99d27] to-orange-500 rounded-full flex items-center justify-center text-4xl mx-auto mb-4 shadow-lg">
                        💪
                    </div>
                    <p class="text-gray-800 italic text-lg md:text-xl font-semibold leading-relaxed">
                        "<?php echo $randomQuote; ?>"
                    </p>
                </div>
            </div>

            <?php if ($role === 'admin'): ?>
                <div class="bg-gradient-to-br from-white to-orange-50/50 rounded-2xl shadow-xl p-6 border-2 border-orange-200 relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-24 h-24 bg-[#f99d27]/10 rounded-full -mr-12 -mt-12"></div>
                    <div class="relative z-10">
                        <h3 class="text-xl font-bold text-gray-800 mb-5 flex items-center">
                            <div class="w-12 h-12 bg-gradient-to-br from-[#f99d27] to-orange-500 rounded-xl flex items-center justify-center text-2xl mr-3 shadow-lg">
                                ⚙️
                            </div>
                            Admin Portal
                        </h3>
                        <div class="grid grid-cols-1 gap-3">
                            <a href="<?php echo url('pages/admin/dashboard.php'); ?>"
                                class="block text-center bg-gradient-to-r from-[#f99d27] to-orange-500 text-white py-3.5 px-4 rounded-xl font-bold hover:from-orange-500 hover:to-[#f99d27] transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                                📊 Admin Dashboard
                            </a>
                            <a href="<?php echo url('pages/admin.php'); ?>"
                                class="block text-center bg-gradient-to-r from-orange-400 to-yellow-400 text-white py-3.5 px-4 rounded-xl font-bold hover:from-yellow-400 hover:to-orange-400 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                                ⚙️ Manage Content
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Subjects Section -->
    <?php if (!empty($subjects)): ?>
        <div class="mb-8">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-2xl md:text-3xl font-bold text-gray-800 flex items-center">
                    <div class="w-14 h-14 bg-gradient-to-br from-[#f99d27] to-orange-500 rounded-2xl flex items-center justify-center text-3xl mr-4 shadow-lg">
                        📚
                    </div>
                    Explore Subjects
                </h2>
                <a href="<?php echo url('pages/subjects.php'); ?>" class="text-sm text-[#f99d27] hover:text-orange-600 font-bold hover:underline flex items-center gap-1">
                    View All <span class="text-lg">→</span>
                </a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
                <?php
                $subjectIcons = [
                    'Mathematics' => '🔢',
                    'Science' => '🧪',
                    'English' => '📖',
                    'Social Studies' => '🌍',
                    'default' => '📚'
                ];
                foreach (array_slice($subjects, 0, 8) as $subject):
                    $icon = $subjectIcons[$subject['name']] ?? $subjectIcons['default'];
                ?>
                    <a href="<?php echo url('pages/subject.php?id=' . $subject['id']); ?>"
                        class="bg-gradient-to-br from-white to-orange-50/50 rounded-2xl shadow-lg p-6 hover:shadow-2xl transition-all duration-300 border-2 border-orange-100 transform hover:scale-105 text-center group relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-16 h-16 bg-[#f99d27]/5 rounded-full -mr-8 -mt-8 group-hover:scale-150 transition-transform duration-300"></div>
                        <div class="relative z-10">
                            <div class="w-20 h-20 bg-gradient-to-br from-[#f99d27] to-orange-500 rounded-2xl flex items-center justify-center text-4xl mx-auto mb-4 shadow-lg group-hover:scale-110 transition-transform duration-300">
                                <?php echo $icon; ?>
                            </div>
                            <h3 class="font-bold text-gray-800 mb-2 text-lg"><?php echo e($subject['name']); ?></h3>
                            <p class="text-sm font-semibold text-[#f99d27] bg-orange-100 px-3 py-1 rounded-full inline-block">Class <?php echo e($subject['class']); ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Upcoming Quizzes / Recommendations -->
    <div class="mb-8">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800 flex items-center">
                <div class="w-14 h-14 bg-gradient-to-br from-[#f99d27] to-orange-500 rounded-2xl flex items-center justify-center text-3xl mr-4 shadow-lg">
                    🚀
                </div>
                Recommended Quizzes
            </h2>
            <a href="<?php echo url('pages/quizzes.php'); ?>" class="text-sm text-[#f99d27] hover:text-orange-600 font-bold hover:underline flex items-center gap-1">
                View All <span class="text-lg">→</span>
            </a>
        </div>

        <?php if (empty($upcomingQuizzes) && empty($quizzes)): ?>
            <div class="bg-gradient-to-br from-white to-orange-50/50 rounded-2xl shadow-xl p-12 text-center border-2 border-orange-100">
                <div class="w-24 h-24 bg-gradient-to-br from-[#f99d27]/20 to-orange-100 rounded-full flex items-center justify-center text-5xl mx-auto mb-6">
                    📚
                </div>
                <p class="text-gray-600 mb-2 font-semibold text-lg">No quizzes available yet</p>
                <p class="text-gray-500 text-sm">Check back soon for new quizzes!</p>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-6">
                <?php
                $displayQuizzes = !empty($upcomingQuizzes) ? $upcomingQuizzes : array_slice($quizzes, 0, 6);
                $subjectColors = [
                    'Mathematics' => 'from-[#f99d27] to-orange-500',
                    'Science' => 'from-orange-400 to-yellow-400',
                    'English' => 'from-yellow-400 to-orange-300',
                    'Social Studies' => 'from-[#f99d27] to-yellow-500',
                    'default' => 'from-orange-400 to-[#f99d27]'
                ];
                foreach ($displayQuizzes as $quiz):
                    $colorClass = $subjectColors[$quiz['subject_name']] ?? $subjectColors['default'];
                ?>
                    <div class="bg-gradient-to-br from-white to-orange-50/50 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 p-6 border-2 border-orange-100 transform hover:scale-105 group relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-20 h-20 bg-[#f99d27]/5 rounded-full -mr-10 -mt-10 group-hover:scale-150 transition-transform duration-300"></div>
                        <div class="relative z-10">
                            <div class="flex items-start justify-between mb-4">
                                <div class="w-16 h-16 bg-gradient-to-br <?php echo $colorClass; ?> rounded-2xl flex items-center justify-center text-3xl text-white shadow-lg group-hover:scale-110 transition-transform duration-300">
                                    <?php
                                    $icons = ['Mathematics' => '🔢', 'Science' => '🧪', 'English' => '📖', 'Social Studies' => '🌍'];
                                    echo $icons[$quiz['subject_name']] ?? '📚';
                                    ?>
                                </div>
                                <span class="bg-gradient-to-r from-[#f99d27] to-orange-500 text-white px-3 py-1 rounded-full text-xs font-bold shadow-md">
                                    Class <?php echo e($quiz['class']); ?>
                                </span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 mb-2"><?php echo e($quiz['title']); ?></h3>
                            <p class="text-sm text-gray-600 mb-5 font-semibold"><?php echo e($quiz['subject_name']); ?></p>
                            <a href="<?php echo url('pages/quiz.php?id=' . $quiz['id']); ?>"
                                class="block w-full text-center bg-gradient-to-r from-[#f99d27] to-orange-500 text-white py-3 px-4 rounded-xl font-bold hover:from-orange-500 hover:to-[#f99d27] transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                                🎯 Start Now →
                            </a>
                        </div>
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