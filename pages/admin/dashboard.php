<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/db_mysql.php';
require_once __DIR__ . '/../../includes/db_mongo.php';

requireRole('admin');

$userId = $_SESSION['user_id'];
$userName = $_SESSION['name'];

// Fetch statistics
$totalSubjects = $pdo->query("SELECT COUNT(*) FROM subjects")->fetchColumn();
$totalQuizzes = $pdo->query("SELECT COUNT(*) FROM quiz_meta")->fetchColumn();
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();

// Check if study_materials table exists
$studyMaterialsCount = 0;
try {
    $studyMaterialsCount = $pdo->query("SELECT COUNT(*) FROM study_materials")->fetchColumn();
} catch (Exception $e) {
    // Table doesn't exist yet
}

// Fetch recent study materials
$recentMaterials = [];
try {
    $recentMaterials = $pdo->query("SELECT * FROM study_materials ORDER BY uploaded_at DESC LIMIT 5")->fetchAll();
} catch (Exception $e) {
    // Table doesn't exist
}

// Fetch recent quiz uploads from MongoDB
$recentQuizzes = [];
try {
    $quizzes = $quizCollection->find([], ['sort' => ['uploaded_at' => -1], 'limit' => 5]);
    foreach ($quizzes as $quiz) {
        $recentQuizzes[] = $quiz;
    }
} catch (Exception $e) {
    // Handle error
}

$pageTitle = 'Admin Dashboard';
include __DIR__ . '/../../includes/header.php';
?>

<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
    <!-- Admin Header -->
    <div class="bg-white shadow-md border-b border-gray-200">
        <div class="container mx-auto px-4 py-4">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800 flex items-center">
                        <span class="text-3xl mr-3">⚙️</span> Admin Dashboard
                    </h1>
                    <p class="text-gray-600 mt-1">Welcome back, <?php echo e($userName); ?>!</p>
                </div>
                <a href="<?php echo url('pages/logout.php'); ?>" 
                   class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg font-semibold transition">
                    Logout
                </a>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-6">
        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-xl transition-all duration-300 border-l-4 border-indigo-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold mb-1">Study Materials</p>
                        <p class="text-3xl font-bold text-indigo-600"><?php echo $studyMaterialsCount; ?></p>
                    </div>
                    <div class="text-4xl opacity-20">📄</div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-xl transition-all duration-300 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold mb-1">Total Quizzes</p>
                        <p class="text-3xl font-bold text-green-600"><?php echo $totalQuizzes; ?></p>
                    </div>
                    <div class="text-4xl opacity-20">🧠</div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-xl transition-all duration-300 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold mb-1">Total Users</p>
                        <p class="text-3xl font-bold text-blue-600"><?php echo $totalUsers; ?></p>
                    </div>
                    <div class="text-4xl opacity-20">👥</div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 hover:shadow-xl transition-all duration-300 border-l-4 border-purple-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold mb-1">Subjects</p>
                        <p class="text-3xl font-bold text-purple-600"><?php echo $totalSubjects; ?></p>
                    </div>
                    <div class="text-4xl opacity-20">📚</div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <a href="<?php echo url('pages/admin/upload_material.php'); ?>" 
               class="bg-gradient-to-r from-green-400 to-emerald-500 text-white rounded-xl shadow-lg p-6 hover:shadow-xl transform hover:scale-105 transition-all duration-300 text-center">
                <div class="text-5xl mb-3">📄</div>
                <h3 class="text-xl font-bold mb-2">Upload Study Material</h3>
                <p class="text-green-50">Upload PDF files to S3</p>
            </a>

            <a href="<?php echo url('pages/admin/upload_questions.php'); ?>" 
               class="bg-gradient-to-r from-blue-400 to-indigo-500 text-white rounded-xl shadow-lg p-6 hover:shadow-xl transform hover:scale-105 transition-all duration-300 text-center">
                <div class="text-5xl mb-3">📊</div>
                <h3 class="text-xl font-bold mb-2">Upload MCQs</h3>
                <p class="text-blue-50">Upload Excel files with questions</p>
            </a>

            <a href="<?php echo url('pages/admin.php'); ?>" 
               class="bg-gradient-to-r from-purple-400 to-pink-500 text-white rounded-xl shadow-lg p-6 hover:shadow-xl transform hover:scale-105 transition-all duration-300 text-center">
                <div class="text-5xl mb-3">⚙️</div>
                <h3 class="text-xl font-bold mb-2">Manage Content</h3>
                <p class="text-purple-50">Subjects & Quiz Metadata</p>
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Study Materials -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <span class="text-2xl mr-2">📄</span> Recent Study Materials
                </h2>
                <?php if (empty($recentMaterials)): ?>
                    <p class="text-gray-500 text-center py-8">No study materials uploaded yet</p>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach ($recentMaterials as $material): ?>
                            <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                                <h3 class="font-semibold text-gray-800"><?php echo e($material['title']); ?></h3>
                                <p class="text-sm text-gray-600"><?php echo e($material['subject']); ?> - Class <?php echo e($material['class']); ?></p>
                                <p class="text-xs text-gray-500 mt-1"><?php echo e($material['uploaded_at']); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Recent Quiz Uploads -->
            <div class="bg-white rounded-xl shadow-md p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                    <span class="text-2xl mr-2">🧠</span> Recent Quiz Uploads
                </h2>
                <?php if (empty($recentQuizzes)): ?>
                    <p class="text-gray-500 text-center py-8">No quizzes uploaded yet</p>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php foreach ($recentQuizzes as $quiz): 
                            $uploadDate = isset($quiz['uploaded_at']) ? (is_object($quiz['uploaded_at']) ? $quiz['uploaded_at']->toDateTime()->format('Y-m-d H:i:s') : $quiz['uploaded_at']) : 'N/A';
                            $questionCount = isset($quiz['questions']) ? count($quiz['questions']) : 0;
                        ?>
                            <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition">
                                <h3 class="font-semibold text-gray-800"><?php echo e($quiz['quiz_id'] ?? 'N/A'); ?></h3>
                                <p class="text-sm text-gray-600"><?php echo e($quiz['subject'] ?? 'N/A'); ?> - Class <?php echo e($quiz['class'] ?? 'N/A'); ?></p>
                                <p class="text-xs text-gray-500 mt-1"><?php echo $questionCount; ?> questions • <?php echo $uploadDate; ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>

