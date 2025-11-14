<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db_mysql.php';
require_once __DIR__ . '/../includes/db_mongo.php';

requireLogin();

$subjectId = $_GET['id'] ?? null;
$selectedType = $_GET['type'] ?? 'all'; // Get selected document type filter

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

// Fetch study materials for this subject
$studyMaterialsQuery = "SELECT * FROM study_materials WHERE subject = ? AND class = ?";
$studyMaterialsParams = [$subject['name'], $subject['class']];

if ($selectedType !== 'all') {
    $studyMaterialsQuery .= " AND document_type = ?";
    $studyMaterialsParams[] = $selectedType;
}

$studyMaterialsQuery .= " ORDER BY document_type, uploaded_at DESC";
$stmt = $pdo->prepare($studyMaterialsQuery);
$stmt->execute($studyMaterialsParams);
$studyMaterials = $stmt->fetchAll();

// Fetch quizzes for this subject (from MySQL quiz_meta)
$stmt = $pdo->prepare("SELECT * FROM quiz_meta WHERE subject_id = ?");
$stmt->execute([$subjectId]);
$quizzes = $stmt->fetchAll();

// Document type labels
$documentTypeLabels = [
    'syllabus' => '📘 Syllabus',
    'sample_papers' => '📄 Sample Papers',
    'pyqs' => '📝 Previous Year Questions',
    'mock_tests' => '🎯 Mock Tests',
    'quizzes' => '🧠 Quizzes'
];

// Count materials by type
$materialCounts = [];
$allMaterials = $pdo->prepare("SELECT document_type, COUNT(*) as count FROM study_materials WHERE subject = ? AND class = ? GROUP BY document_type");
$allMaterials->execute([$subject['name'], $subject['class']]);
$counts = $allMaterials->fetchAll();
foreach ($counts as $count) {
    $materialCounts[$count['document_type']] = $count['count'];
}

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

<div class="max-w-6xl mx-auto px-4">
    <div class="bg-white rounded-lg shadow-md p-8 mb-6">
        <h1 class="text-3xl font-bold text-gray-800 mb-2"><?php echo e($subject['name']); ?></h1>
        <p class="text-gray-600 text-lg">Class <?php echo e($subject['class']); ?></p>
    </div>

    <!-- Document Type Filter Tabs -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
            <span class="text-2xl mr-2">📚</span> Select Document Type
        </h2>
        <div class="flex flex-wrap gap-3">
            <a href="<?php echo url('pages/subject.php?id=' . $subjectId . '&type=all'); ?>"
               class="px-4 py-2 rounded-lg font-semibold transition-all duration-300 <?php echo $selectedType === 'all' ? 'bg-gradient-to-r from-indigo-500 to-purple-600 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                All Documents (<?php echo array_sum($materialCounts); ?>)
            </a>
            <?php foreach ($documentTypeLabels as $type => $label): ?>
                <a href="<?php echo url('pages/subject.php?id=' . $subjectId . '&type=' . $type); ?>"
                   class="px-4 py-2 rounded-lg font-semibold transition-all duration-300 <?php echo $selectedType === $type ? 'bg-gradient-to-r from-indigo-500 to-purple-600 text-white shadow-lg' : 'bg-gray-100 text-gray-700 hover:bg-gray-200'; ?>">
                    <?php echo $label; ?> (<?php echo $materialCounts[$type] ?? 0; ?>)
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Study Materials Section -->
    <?php if (!empty($studyMaterials)): ?>
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                <span class="text-2xl mr-2">📄</span> 
                <?php echo $selectedType === 'all' ? 'All Documents' : $documentTypeLabels[$selectedType]; ?>
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($studyMaterials as $material): ?>
                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 p-6 border border-gray-100 transform hover:scale-105">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex-1">
                                <div class="flex items-center mb-2">
                                    <span class="text-2xl mr-2"><?php 
                                        $icons = [
                                            'syllabus' => '📘',
                                            'sample_papers' => '📄',
                                            'pyqs' => '📝',
                                            'mock_tests' => '🎯',
                                            'quizzes' => '🧠'
                                        ];
                                        echo $icons[$material['document_type']] ?? '📄';
                                    ?></span>
                                    <span class="text-xs font-semibold text-indigo-600 bg-indigo-50 px-2 py-1 rounded-full">
                                        <?php echo ucfirst(str_replace('_', ' ', $material['document_type'])); ?>
                                    </span>
                                </div>
                                <h3 class="font-bold text-gray-800 mb-2 text-lg"><?php echo e($material['title']); ?></h3>
                                <p class="text-sm text-gray-600 mb-1">
                                    <strong>Chapter:</strong> <?php echo e($material['chapter']); ?>
                                </p>
                                <p class="text-sm text-gray-600 mb-1">
                                    <strong>Topic:</strong> <?php echo e($material['topic']); ?>
                                </p>
                                <p class="text-xs text-gray-500 mt-2">
                                    Uploaded: <?php echo date('M d, Y', strtotime($material['uploaded_at'])); ?>
                                </p>
                            </div>
                        </div>
                        <a href="<?php echo e($material['file_url']); ?>" 
                           target="_blank"
                           class="block w-full text-center bg-gradient-to-r from-green-400 to-emerald-500 text-white py-2.5 px-4 rounded-lg font-semibold hover:from-emerald-500 hover:to-green-400 transition-all duration-300 shadow-md hover:shadow-lg mt-4">
                            📥 Download PDF
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-lg shadow-md p-8 text-center mb-6">
            <div class="text-5xl mb-4">📚</div>
            <p class="text-gray-600 mb-2">
                <?php if ($selectedType === 'all'): ?>
                    No documents available for this subject yet.
                <?php else: ?>
                    No <?php echo str_replace('_', ' ', $selectedType); ?> available for this subject yet.
                <?php endif; ?>
            </p>
            <p class="text-sm text-gray-500">Check back later or try a different document type.</p>
        </div>
    <?php endif; ?>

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

    <!-- Interactive Quizzes Section (separate from document types) -->
    <?php if (!empty($quizzes)): ?>
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4 flex items-center">
                <span class="text-2xl mr-2">🎯</span> Interactive Quizzes
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($quizzes as $quiz): ?>
                    <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 p-6 border border-gray-100 transform hover:scale-105">
                        <h3 class="text-xl font-semibold text-gray-800 mb-3"><?php echo e($quiz['title']); ?></h3>
                        <a href="<?php echo url('pages/quiz.php?id=' . $quiz['id']); ?>"
                            class="block w-full text-center bg-gradient-to-r from-[#f99d27] to-orange-500 text-white py-2.5 px-4 rounded-lg font-semibold hover:from-orange-500 hover:to-[#f99d27] transition-all duration-300 shadow-md hover:shadow-lg">
                            🎯 Take Quiz
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="text-center">
        <a href="<?php echo url('pages/dashboard.php'); ?>"
            class="text-[#f99d27] hover:underline">← Back to Dashboard</a>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>