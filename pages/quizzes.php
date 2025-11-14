<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db_mysql.php';
require_once __DIR__ . '/../includes/db_mongo.php';

requireLogin();

$userId = $_SESSION['user_id'];
$userClass = $_SESSION['class'] ?? null;

// Fetch quizzes from database filtered by user's class (if available)
if ($userClass) {
    $stmt = $pdo->prepare("SELECT qm.*, s.name as subject_name, s.class 
                            FROM quiz_meta qm 
                            JOIN subjects s ON qm.subject_id = s.id 
                            WHERE s.class = ?
                            ORDER BY s.name, qm.title");
    $stmt->execute([$userClass]);
    $quizzes = $stmt->fetchAll();
} else {
    // If no class set, show all quizzes
    $quizzes = $pdo->query("SELECT qm.*, s.name as subject_name, s.class 
                            FROM quiz_meta qm 
                            JOIN subjects s ON qm.subject_id = s.id 
                            ORDER BY CAST(s.class AS UNSIGNED), s.name, qm.title")->fetchAll();
}

// Fetch user's quiz results from MongoDB to show completion status
$userResults = [];
try {
    $results = $resultsCollection->find(['user_id' => (int)$userId]);
    foreach ($results as $result) {
        $userResults[$result['quiz_id'] ?? ''] = $result;
    }
} catch (Exception $e) {
    // Handle error silently
}

// Group quizzes by class
$quizzesByClass = [];
foreach ($quizzes as $quiz) {
    $class = $quiz['class'];
    if (!isset($quizzesByClass[$class])) {
        $quizzesByClass[$class] = [];
    }
    $quizzesByClass[$class][] = $quiz;
}

// Subject icons mapping
$subjectIcons = [
    'Mathematics' => '🔢',
    'Science' => '🧪',
    'English' => '📖',
    'Social Studies' => '🌍',
    'Hindi' => '📝',
    'Physics' => '⚛️',
    'Chemistry' => '🧬',
    'Biology' => '🌱',
    'History' => '📜',
    'Geography' => '🗺️',
    'Economics' => '💰',
    'Computer Science' => '💻',
    'default' => '📚'
];

// Subject colors for gradient backgrounds
$subjectColors = [
    'Mathematics' => 'from-[#f99d27] to-orange-500',
    'Science' => 'from-orange-400 to-yellow-400',
    'English' => 'from-yellow-400 to-orange-300',
    'Social Studies' => 'from-[#f99d27] to-yellow-500',
    'default' => 'from-orange-400 to-[#f99d27]'
];

// Class colors
$classColors = [
    '1' => 'from-pink-400 to-rose-400',
    '2' => 'from-blue-400 to-cyan-400',
    '3' => 'from-green-400 to-emerald-400',
    '4' => 'from-yellow-400 to-orange-400',
    '5' => 'from-purple-400 to-pink-400',
    '6' => 'from-indigo-400 to-blue-400',
    '7' => 'from-teal-400 to-green-400',
    '8' => 'from-red-400 to-pink-400',
    '9' => 'from-amber-400 to-yellow-400',
    '10' => 'from-violet-400 to-purple-400',
    '11' => 'from-sky-400 to-blue-400',
    '12' => 'from-emerald-400 to-teal-400'
];

$pageTitle = 'All Quizzes';
include __DIR__ . '/../includes/header.php';
?>

<div class="min-h-screen bg-gradient-to-br from-indigo-50 via-purple-50 via-sky-50 to-white">
    <div class="container mx-auto px-4 py-8">
        <!-- Header Section -->
        <div class="text-center mb-12">
            <div class="w-20 h-20 bg-gradient-to-br from-[#f99d27] to-orange-500 rounded-3xl flex items-center justify-center text-5xl mx-auto mb-6 shadow-2xl">
                🧠
            </div>
            <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                All <span class="text-[#f99d27]">Quizzes</span>
            </h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                <?php if ($userClass): ?>
                    Showing quizzes for <span class="font-bold text-[#f99d27]">Class <?php echo e($userClass); ?></span>. 
                    <a href="<?php echo url('pages/profile.php'); ?>" class="text-[#f99d27] hover:text-orange-600 font-semibold underline">Change class</a>
                <?php else: ?>
                    Test your knowledge with interactive quizzes! 
                    <a href="<?php echo url('pages/profile.php'); ?>" class="text-[#f99d27] hover:text-orange-600 font-semibold underline">Set your class</a> to see personalized quizzes.
                <?php endif; ?>
            </p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
            <div class="bg-gradient-to-br from-white to-orange-50/50 rounded-2xl shadow-lg p-6 border-2 border-orange-100">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-[#f99d27] to-orange-500 rounded-xl flex items-center justify-center text-3xl shadow-lg">
                        📚
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-gray-800"><?php echo count($quizzes); ?></p>
                        <p class="text-sm font-semibold text-gray-600">Total Quizzes</p>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-br from-white to-yellow-50/50 rounded-2xl shadow-lg p-6 border-2 border-yellow-100">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-xl flex items-center justify-center text-3xl shadow-lg">
                        ✅
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-gray-800"><?php echo count($userResults); ?></p>
                        <p class="text-sm font-semibold text-gray-600">Quizzes Completed</p>
                    </div>
                </div>
            </div>
            <div class="bg-gradient-to-br from-white to-orange-50/50 rounded-2xl shadow-lg p-6 border-2 border-orange-100">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-gradient-to-br from-orange-400 to-[#f99d27] rounded-xl flex items-center justify-center text-3xl shadow-lg">
                        🎯
                    </div>
                    <div>
                        <p class="text-3xl font-bold text-gray-800"><?php echo count($quizzes) - count($userResults); ?></p>
                        <p class="text-sm font-semibold text-gray-600">Available to Take</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quizzes by Class -->
        <?php if (!empty($quizzesByClass)): ?>
            <?php foreach ($quizzesByClass as $class => $classQuizzes): 
                $colorClass = $classColors[$class] ?? 'from-[#f99d27] to-orange-500';
            ?>
                <div class="mb-12">
                    <!-- Class Header -->
                    <div class="bg-gradient-to-r <?php echo $colorClass; ?> text-white rounded-2xl p-6 mb-6 shadow-xl">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center text-4xl">
                                    <?php
                                    $classIcons = ['1️⃣', '2️⃣', '3️⃣', '4️⃣', '5️⃣', '6️⃣', '7️⃣', '8️⃣', '9️⃣', '🔟', '1️⃣1️⃣', '1️⃣2️⃣'];
                                    echo $classIcons[(int)$class - 1] ?? '📚';
                                    ?>
                                </div>
                                <div>
                                    <h2 class="text-3xl font-bold">Class <?php echo e($class); ?></h2>
                                    <p class="text-white/90"><?php echo count($classQuizzes); ?> Quiz<?php echo count($classQuizzes) !== 1 ? 'zes' : ''; ?> Available</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quizzes Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <?php foreach ($classQuizzes as $quiz): 
                            $icon = $subjectIcons[$quiz['subject_name']] ?? $subjectIcons['default'];
                            $colorClass = $subjectColors[$quiz['subject_name']] ?? $subjectColors['default'];
                            $isCompleted = isset($userResults[$quiz['mongo_quiz_id']]);
                            $userResult = $userResults[$quiz['mongo_quiz_id']] ?? null;
                            
                            // Calculate score if completed
                            $score = null;
                            $percentage = null;
                            if ($isCompleted && $userResult) {
                                $score = $userResult['score'] ?? 0;
                                $total = $userResult['total'] ?? 0;
                                $percentage = $total > 0 ? round(($score / $total) * 100) : 0;
                            }
                        ?>
                            <div class="bg-gradient-to-br from-white to-orange-50/50 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 p-6 border-2 border-orange-100 transform hover:scale-105 group relative overflow-hidden">
                                <div class="absolute top-0 right-0 w-20 h-20 bg-[#f99d27]/5 rounded-full -mr-10 -mt-10 group-hover:scale-150 transition-transform duration-300"></div>
                                <div class="relative z-10">
                                    <div class="flex items-start justify-between mb-4">
                                        <div class="w-16 h-16 bg-gradient-to-br <?php echo $colorClass; ?> rounded-2xl flex items-center justify-center text-3xl text-white shadow-lg group-hover:scale-110 transition-transform duration-300">
                                            <?php echo $icon; ?>
                                        </div>
                                        <?php if ($isCompleted): ?>
                                            <span class="bg-gradient-to-r from-green-400 to-emerald-500 text-white px-3 py-1 rounded-full text-xs font-bold shadow-md">
                                                ✅ Completed
                                            </span>
                                        <?php else: ?>
                                            <span class="bg-gradient-to-r from-[#f99d27] to-orange-500 text-white px-3 py-1 rounded-full text-xs font-bold shadow-md">
                                                New
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <h3 class="text-xl font-bold text-gray-800 mb-2"><?php echo e($quiz['title']); ?></h3>
                                    <p class="text-sm text-gray-600 mb-4 font-semibold"><?php echo e($quiz['subject_name']); ?></p>
                                    
                                    <?php if ($isCompleted && $percentage !== null): ?>
                                        <div class="mb-4">
                                            <div class="flex items-center justify-between mb-2">
                                                <span class="text-sm font-semibold text-gray-700">Your Score:</span>
                                                <span class="text-sm font-bold text-[#f99d27]"><?php echo $score; ?>/<?php echo $userResult['total'] ?? 0; ?> (<?php echo $percentage; ?>%)</span>
                                            </div>
                                            <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden">
                                                <div class="bg-gradient-to-r <?php echo $percentage >= 80 ? 'from-green-400 to-emerald-500' : ($percentage >= 60 ? 'from-[#f99d27] to-orange-500' : 'from-red-400 to-pink-500'); ?> h-2 rounded-full transition-all duration-500"
                                                    style="width: <?php echo $percentage; ?>%"></div>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="flex gap-3">
                                        <a href="<?php echo url('pages/quiz.php?id=' . $quiz['id']); ?>"
                                            class="flex-1 text-center bg-gradient-to-r from-[#f99d27] to-orange-500 text-white py-3 px-4 rounded-xl font-bold hover:from-orange-500 hover:to-[#f99d27] transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                                            <?php echo $isCompleted ? '🔄 Retake' : '🎯 Start'; ?>
                                        </a>
                                        <?php if ($isCompleted): ?>
                                            <a href="<?php echo url('pages/quiz.php?id=' . $quiz['id'] . '&review=1'); ?>"
                                                class="px-4 py-3 bg-white text-[#f99d27] border-2 border-[#f99d27] rounded-xl font-bold hover:bg-orange-50 transition-all duration-300 shadow-md">
                                                📊 Review
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <!-- Empty State -->
            <div class="bg-white rounded-2xl shadow-xl p-12 text-center">
                <div class="w-24 h-24 bg-gradient-to-br from-[#f99d27]/20 to-orange-100 rounded-full flex items-center justify-center text-5xl mx-auto mb-6">
                    🧠
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-3">No Quizzes Available</h3>
                <p class="text-gray-600 mb-6">Quizzes will appear here once they are added by the admin.</p>
                <a href="<?php echo url('pages/dashboard.php'); ?>"
                    class="inline-block bg-gradient-to-r from-[#f99d27] to-orange-500 text-white px-8 py-3 rounded-xl font-bold hover:from-orange-500 hover:to-[#f99d27] transition-all duration-300 shadow-lg transform hover:scale-105">
                    ← Back to Dashboard
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

