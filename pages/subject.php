<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db_mysql.php';
require_once __DIR__ . '/../includes/db_mongo.php';

requireLogin();

$subjectId = $_GET['id'] ?? null;

if (!$subjectId) {
    header('Location: ' . url('pages/dashboard.php'));
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM subjects WHERE id = ?");
$stmt->execute([$subjectId]);
$subject = $stmt->fetch();

if (!$subject) {
    header('Location: ' . url('pages/dashboard.php'));
    exit;
}

// Fetch quizzes for this subject (from MySQL quiz_meta)
$stmt = $pdo->prepare("SELECT * FROM quiz_meta WHERE subject_id = ?");
$stmt->execute([$subjectId]);
$quizzes = $stmt->fetchAll();

// Fetch random quizzes from MongoDB for this subject/class
$mongoQuizzes = [];
try {
    $mongoQuizzesCursor = $quizCollection->find([
        'subject' => $subject['name'],
        'class' => $subject['class']
    ]);
    $mongoQuizzes = iterator_to_array($mongoQuizzesCursor);
} catch (Exception $e) {
    // Handle error silently
}

$pageTitle = e($subject['name']);
include __DIR__ . '/../includes/header.php';
?>

<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-8 mb-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-2"><?php echo e($subject['name']); ?></h1>
        <p class="text-gray-600 text-lg">Class <?php echo e($subject['class']); ?></p>
    </div>

    <!-- Random Quiz from MongoDB -->
    <?php if (!empty($mongoQuizzes)): ?>
        <div class="mb-6 bg-gradient-to-r from-orange-50 to-yellow-50 rounded-xl shadow-md p-6 border-2 border-orange-200">
            <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                <span class="text-3xl mr-2">🎲</span> Random Practice Quiz
            </h2>
            <p class="text-gray-600 mb-4">Take a random quiz from our question bank!</p>
            <?php
            // Pick a random quiz
            $randomQuiz = $mongoQuizzes[array_rand($mongoQuizzes)];
            $questionCount = isset($randomQuiz['questions']) ? count($randomQuiz['questions']) : 0;
            ?>
            <div class="bg-white rounded-lg p-4 mb-4">
                <p class="text-gray-700 mb-2"><strong>Available:</strong> <?php echo count($mongoQuizzes); ?> quiz set(s)</p>
                <p class="text-gray-700 mb-4"><strong>Selected Quiz:</strong> <?php echo e($randomQuiz['quiz_id'] ?? 'Random Quiz'); ?> (<?php echo $questionCount; ?> questions)</p>
                <a href="<?php echo url('pages/quiz.php?random=1&subject=' . urlencode($subject['name']) . '&class=' . urlencode($subject['class'])); ?>"
                    class="inline-block bg-gradient-to-r from-[#f99d27] to-orange-500 text-white px-6 py-3 rounded-lg font-bold hover:from-orange-500 hover:to-[#f99d27] transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                    🎯 Start Random Quiz
                </a>
            </div>
        </div>
    <?php endif; ?>

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">Available Quizzes</h2>
        <?php if (empty($quizzes)): ?>
            <p class="text-gray-600">No quizzes available for this subject yet.</p>
        <?php else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php foreach ($quizzes as $quiz): ?>
                    <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                        <h3 class="text-xl font-semibold text-gray-800 mb-2"><?php echo e($quiz['title']); ?></h3>
                        <a href="<?php echo url('pages/quiz.php?id=' . $quiz['id']); ?>"
                            class="inline-block bg-[#f99d27] text-white px-4 py-2 rounded-lg hover:bg-[#d87a1a] transition mt-2">
                            Take Quiz
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="text-center">
        <a href="<?php echo url('pages/dashboard.php'); ?>"
            class="text-[#f99d27] hover:underline">← Back to Dashboard</a>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>