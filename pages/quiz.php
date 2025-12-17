<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db_mysql.php';
require_once __DIR__ . '/../includes/db_mongo.php';

requireLogin();

$quizId = $_GET['id'] ?? null;
$isRandom = isset($_GET['random']) && $_GET['random'] == '1';
$subject = $_GET['subject'] ?? null;
$class = $_GET['class'] ?? null;
$error = '';
$quizData = null;
$quizMeta = null;

// Handle random quiz mode
if ($isRandom && $subject && $class) {
    try {
        // Fetch all matching quizzes from MongoDB
        $quizzes = $quizCollection->find([
            'subject' => $subject,
            'class' => $class
        ]);

        $quizzesArray = iterator_to_array($quizzes);

        if (empty($quizzesArray)) {
            $error = 'No quizzes found for this subject and class.';
        } else {
            // Randomly pick one quiz
            $quizData = $quizzesArray[array_rand($quizzesArray)];

            // Shuffle questions for variety
            if (isset($quizData['questions']) && is_array($quizData['questions'])) {
                shuffle($quizData['questions']);
            }

            // Create a mock quiz meta for display
            $quizMeta = [
                'title' => 'Random Practice Quiz - ' . $subject,
                'id' => 'random'
            ];
        }
    } catch (Exception $e) {
        $error = 'Error loading random quiz: ' . $e->getMessage();
    }
} elseif ($quizId) {
    // Fetch quiz metadata from MySQL
    $stmt = $pdo->prepare("SELECT * FROM quiz_meta WHERE id = ?");
    $stmt->execute([$quizId]);
    $quizMeta = $stmt->fetch();

    if (!$quizMeta) {
        $error = 'Quiz not found.';
    } else {
        // Fetch quiz questions from MongoDB
        if (!$quizCollection) {
            $error = 'MongoDB connection not available. Quiz functionality is currently disabled.';
        } else {
            try {
                $mongoQuizId = $quizMeta['mongo_quiz_id'];
                $quizData = $quizCollection->findOne(['quiz_id' => $mongoQuizId]);

                if (!$quizData) {
                    $error = 'Quiz questions not found in database.';
                }
            } catch (Exception $e) {
                $error = 'Error loading quiz: ' . $e->getMessage();
            }
        }
    }
} else {
    $error = 'Quiz ID or random quiz parameters are required.';
}

// Handle quiz submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_quiz'])) {
    if (!$quizData) {
        $error = 'Quiz data not available.';
    } else {
        $answers = $_POST['answers'] ?? [];
        $questions = is_array($quizData['questions']) ? $quizData['questions'] : iterator_to_array($quizData['questions']);
        $score = 0;
        $total = count($questions);

        // Calculate score
        foreach ($questions as $index => $question) {
            $userAnswer = $answers[$index] ?? '';
            // Handle both array and object formats from MongoDB
            $correctAnswer = is_array($question) ? ($question['correct_answer'] ?? '') : ($question->correct_answer ?? '');
            if ($userAnswer === $correctAnswer) {
                $score++;
            }
        }

        // Save result to MongoDB
        try {
            $quizIdForResult = is_array($quizData) ? ($quizData['quiz_id'] ?? 'random') : ($quizData->quiz_id ?? 'random');
            $result = [
                'user_id' => (int)$_SESSION['user_id'],
                'quiz_id' => $quizIdForResult,
                'score' => $score,
                'total' => $total,
                'date' => date('Y-m-d H:i:s'),
                'answers' => $answers,
                'is_random' => $isRandom
            ];
            $resultsCollection->insertOne($result);

            // Show results
            $pageTitle = 'Quiz Results';
            include __DIR__ . '/../includes/header.php';
            $percentage = ($score / $total) * 100;
?>
            <div class="min-h-screen bg-gradient-to-br from-sky-50 to-indigo-50 py-12">
                <div class="max-w-3xl mx-auto px-4">
                    <!-- Success Animation -->
                    <div class="text-center mb-8">
                        <div class="text-8xl mb-4 animate-bounce">🎉</div>
                        <h2 class="text-4xl font-bold text-gray-800 mb-2">Quiz Completed!</h2>
                        <p class="text-xl text-gray-600">Great job completing the quiz!</p>
                    </div>

                    <!-- Results Card -->
                    <div class="bg-white rounded-2xl shadow-2xl p-8 mb-6 border-4 border-[#f99d27]">
                        <div class="text-center mb-8">
                            <div class="text-7xl font-bold text-[#f99d27] mb-4">
                                <?php echo $score; ?>/<?php echo $total; ?>
                            </div>
                            <div class="text-4xl font-bold text-gray-800 mb-2">
                                <?php echo number_format($percentage, 1); ?>%
                            </div>
                            <p class="text-gray-600 text-lg">Your Score</p>
                        </div>

                        <!-- Progress Bar -->
                        <div class="w-full bg-gray-200 rounded-full h-6 mb-6 overflow-hidden">
                            <div class="bg-gradient-to-r from-[#f99d27] to-orange-500 h-6 rounded-full flex items-center justify-center text-white font-bold transition-all duration-1000"
                                style="width: <?php echo $percentage; ?>%">
                                <?php if ($percentage > 15): ?><?php echo number_format($percentage, 0); ?>%<?php endif; ?>
                            </div>
                        </div>

                        <!-- Performance Message -->
                        <div class="text-center">
                            <?php if ($percentage >= 80): ?>
                                <p class="text-2xl font-bold text-green-600 mb-2">🌟 Excellent Work! 🌟</p>
                                <p class="text-gray-600">You're a quiz master! Keep it up!</p>
                            <?php elseif ($percentage >= 60): ?>
                                <p class="text-2xl font-bold text-yellow-600 mb-2">👍 Good Job! 👍</p>
                                <p class="text-gray-600">You're doing great! A little more practice and you'll be perfect!</p>
                            <?php else: ?>
                                <p class="text-2xl font-bold text-orange-600 mb-2">💪 Keep Learning! 💪</p>
                                <p class="text-gray-600">Don't give up! Review the material and try again!</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <a href="<?php echo url('pages/dashboard.php'); ?>"
                            class="block text-center bg-gradient-to-r from-[#f99d27] to-orange-500 text-white py-4 px-6 rounded-xl font-bold text-lg hover:from-orange-500 hover:to-[#f99d27] transition-all duration-300 shadow-lg transform hover:scale-105">
                            🏠 Back to Dashboard
                        </a>
                        <?php if ($isRandom && $subject && $class): ?>
                            <a href="<?php echo url('pages/quiz.php?random=1&subject=' . urlencode($subject) . '&class=' . urlencode($class)); ?>"
                                class="block text-center bg-gradient-to-r from-blue-400 to-indigo-500 text-white py-4 px-6 rounded-xl font-bold text-lg hover:from-indigo-500 hover:to-blue-400 transition-all duration-300 shadow-lg transform hover:scale-105">
                                🔄 Take Another Random Quiz
                            </a>
                        <?php elseif (isset($quizId) && $quizId !== 'random'): ?>
                            <a href="<?php echo url('pages/quiz.php?id=' . $quizId); ?>"
                                class="block text-center bg-gradient-to-r from-blue-400 to-indigo-500 text-white py-4 px-6 rounded-xl font-bold text-lg hover:from-indigo-500 hover:to-blue-400 transition-all duration-300 shadow-lg transform hover:scale-105">
                                🔄 Retake Quiz
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
<?php
            include __DIR__ . '/../includes/footer.php';
            exit;
        } catch (Exception $e) {
            $error = 'Error saving results: ' . $e->getMessage();
        }
    }
}

$pageTitle = $quizMeta ? e($quizMeta['title']) : 'Quiz';
include __DIR__ . '/../includes/header.php';
?>

<div class="min-h-screen bg-gradient-to-br from-sky-50 to-indigo-50 py-8">
    <?php if ($error): ?>
        <div class="max-w-3xl mx-auto px-4">
            <div class="bg-red-100 border-2 border-red-400 text-red-700 px-6 py-4 rounded-xl mb-4 shadow-lg">
                <div class="flex items-center">
                    <span class="text-3xl mr-3">⚠️</span>
                    <div>
                        <p class="font-bold text-lg">Error</p>
                        <p><?php echo e($error); ?></p>
                    </div>
                </div>
            </div>
            <div class="text-center">
                <a href="<?php echo url('pages/dashboard.php'); ?>"
                    class="inline-block bg-[#f99d27] text-white px-6 py-3 rounded-xl font-bold hover:bg-orange-500 transition">
                    ← Back to Dashboard
                </a>
            </div>
        </div>
    <?php elseif ($quizData): ?>
        <div class="max-w-4xl mx-auto px-4">
            <!-- Quiz Header -->
            <div class="bg-gradient-to-r from-[#f99d27] to-orange-500 text-white rounded-2xl shadow-xl p-6 mb-6">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div>
                        <h1 class="text-3xl md:text-4xl font-bold mb-2 flex items-center">
                            <span class="text-4xl mr-3">🧠</span> Quiz Time!
                        </h1>
                        <p class="text-xl text-orange-50"><?php echo e($quizMeta['title']); ?></p>
                        <p class="text-orange-100 mt-2">Let's test your skills!</p>
                    </div>
                    <div class="text-6xl">📝</div>
                </div>
            </div>

            <!-- Progress Indicator -->
            <div class="bg-white rounded-xl shadow-lg p-4 mb-6">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-semibold text-gray-700">Progress</span>
                    <span class="text-sm font-semibold text-gray-700" id="progressText">0 / <?php
                                                                                            $questionsCount = is_array($quizData['questions']) ? count($quizData['questions']) : iterator_count($quizData['questions']);
                                                                                            echo $questionsCount;
                                                                                            ?></span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-4 overflow-hidden">
                    <div id="progressBar" class="bg-gradient-to-r from-[#f99d27] to-orange-500 h-4 rounded-full transition-all duration-300" style="width: 0%"></div>
                </div>
            </div>

            <!-- Quiz Form -->
            <form method="POST" action="" id="quizForm" class="space-y-6">
                <?php
                $questions = is_array($quizData['questions']) ? $quizData['questions'] : iterator_to_array($quizData['questions']);
                foreach ($questions as $index => $question):
                    $questionText = is_array($question) ? ($question['question'] ?? '') : ($question->question ?? '');
                    $questionOptions = is_array($question) ? ($question['options'] ?? []) : ($question->options ?? []);
                ?>
                    <div class="bg-white rounded-xl shadow-lg p-6 hover:shadow-2xl transition-all duration-300 border-2 border-transparent hover:border-[#f99d27] question-card" data-question="<?php echo $index + 1; ?>">
                        <div class="flex items-start mb-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-[#f99d27] to-orange-500 rounded-lg flex items-center justify-center text-white font-bold text-lg mr-4 flex-shrink-0">
                                <?php echo $index + 1; ?>
                            </div>
                            <h3 class="text-xl font-bold text-gray-800 flex-1">
                                <?php echo e($questionText); ?>
                            </h3>
                        </div>
                        <div class="space-y-3 ml-14">
                            <?php foreach ($questionOptions as $option): ?>
                                <label class="flex items-center p-4 bg-gradient-to-r from-indigo-50 to-blue-50 hover:from-indigo-100 hover:to-blue-100 rounded-lg cursor-pointer transition-all duration-300 border-2 border-transparent hover:border-indigo-300 group">
                                    <input type="radio"
                                        name="answers[<?php echo $index; ?>]"
                                        value="<?php echo e($option); ?>"
                                        required
                                        class="w-5 h-5 text-[#f99d27] focus:ring-2 focus:ring-[#f99d27] mr-4"
                                        onchange="updateProgress()">
                                    <span class="text-gray-700 font-medium group-hover:text-indigo-700 flex-1"><?php echo e($option); ?></span>
                                    <span class="text-2xl opacity-0 group-hover:opacity-100 transition-opacity">✓</span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <!-- Submit Button -->
                <div class="bg-white rounded-xl shadow-lg p-6 sticky bottom-4">
                    <button type="submit"
                        name="submit_quiz"
                        class="w-full bg-gradient-to-r from-green-400 to-emerald-500 text-white py-4 px-6 rounded-xl font-bold text-xl hover:from-emerald-500 hover:to-green-400 focus:outline-none focus:ring-4 focus:ring-green-300 transition-all duration-300 shadow-xl transform hover:scale-105">
                        <span class="text-2xl mr-2">✅</span> Submit Quiz
                    </button>
                </div>
            </form>
        </div>
    <?php endif; ?>
</div>

<script>
    function updateProgress() {
        const form = document.getElementById('quizForm');
        const totalQuestions = <?php echo count($quizData['questions'] ?? []); ?>;
        const answered = form.querySelectorAll('input[type="radio"]:checked').length;
        const percentage = (answered / totalQuestions) * 100;

        document.getElementById('progressBar').style.width = percentage + '%';
        document.getElementById('progressText').textContent = answered + ' / ' + totalQuestions;
    }

    // Update progress on page load
    document.addEventListener('DOMContentLoaded', function() {
        updateProgress();
    });
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>