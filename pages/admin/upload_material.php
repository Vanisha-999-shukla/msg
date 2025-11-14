<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/db_mysql.php';

requireRole('admin');

$message = '';
$error = '';
$documentsBaseDir = __DIR__ . '/../../documents/';

// Create documents base directory if it doesn't exist
if (!is_dir($documentsBaseDir)) {
    mkdir($documentsBaseDir, 0755, true);
}

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_material'])) {
    $title = trim($_POST['title'] ?? '');
    $board = trim($_POST['board'] ?? '');
    $class = trim($_POST['class'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $chapter = trim($_POST['chapter'] ?? '');
    $topic = trim($_POST['topic'] ?? '');
    $documentType = trim($_POST['document_type'] ?? 'syllabus');
    $uploadedBy = $_SESSION['email'] ?? $_SESSION['name'];

    // Validation
    if (empty($title) || empty($board) || empty($class) || empty($subject) || empty($chapter) || empty($topic) || empty($documentType)) {
        $error = 'All fields are required.';
    } elseif (!isset($_FILES['pdf_file']) || $_FILES['pdf_file']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Please select a valid PDF file.';
    } else {
        $file = $_FILES['pdf_file'];
        $fileName = $file['name'];
        $fileTmpPath = $file['tmp_name'];
        $fileSize = $file['size'];
        $fileType = $file['type'];

        // Validate file type
        $allowedTypes = ['application/pdf'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if ($fileExt !== 'pdf' || !in_array($fileType, $allowedTypes)) {
            $error = 'Only PDF files are allowed.';
        } elseif ($fileSize > 10 * 1024 * 1024) { // 10MB limit
            $error = 'File size must be less than 10MB.';
        } else {
            try {
                // Sanitize folder names for filesystem
                $boardDir = preg_replace('/[^a-zA-Z0-9_-]/', '_', $board);
                $classDir = preg_replace('/[^a-zA-Z0-9_-]/', '_', $class);
                $chapterDir = preg_replace('/[^a-zA-Z0-9_-]/', '_', $chapter);
                $topicDir = preg_replace('/[^a-zA-Z0-9_-]/', '_', $topic);

                // Create directory structure: documents/{board}/{class}/{chapter}/{topic}/
                $targetDir = $documentsBaseDir . $boardDir . '/' . $classDir . '/' . $chapterDir . '/' . $topicDir . '/';

                if (!is_dir($targetDir)) {
                    mkdir($targetDir, 0755, true);
                }

                // Generate unique filename
                $uniqueFileName = uniqid() . '_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $fileName);
                $targetFilePath = $targetDir . $uniqueFileName;

                // Move uploaded file to target location
                if (move_uploaded_file($fileTmpPath, $targetFilePath)) {
                    // Generate relative URL path for database storage
                    $relativePath = 'documents/' . $boardDir . '/' . $classDir . '/' . $chapterDir . '/' . $topicDir . '/' . $uniqueFileName;
                    $fileUrl = BASE_URL . $relativePath;

                    // Ensure study_materials table exists with chapter and topic fields
                    try {
                        $pdo->exec("CREATE TABLE IF NOT EXISTS study_materials (
                            id INT AUTO_INCREMENT PRIMARY KEY,
                            title VARCHAR(255) NOT NULL,
                            board VARCHAR(50) NOT NULL,
                            class VARCHAR(50) NOT NULL,
                            subject VARCHAR(255) NOT NULL,
                            chapter VARCHAR(255) NOT NULL,
                            topic VARCHAR(255) NOT NULL,
                            document_type ENUM('syllabus', 'sample_papers', 'pyqs', 'mock_tests', 'quizzes') NOT NULL DEFAULT 'syllabus',
                            file_url TEXT NOT NULL,
                            uploaded_by VARCHAR(255) NOT NULL,
                            uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                            INDEX idx_study_materials_board_class_subject (board, class, subject),
                            INDEX idx_study_materials_chapter_topic (chapter, topic),
                            INDEX idx_study_materials_document_type (document_type)
                        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");

                        // Add chapter and topic columns if they don't exist (for existing tables)
                        try {
                            $columns = $pdo->query("SHOW COLUMNS FROM study_materials LIKE 'chapter'")->fetch();
                            if (!$columns) {
                                $pdo->exec("ALTER TABLE study_materials ADD COLUMN chapter VARCHAR(255) NOT NULL DEFAULT '' AFTER subject");
                            }
                        } catch (Exception $e) {
                            // Column might already exist or table doesn't exist yet
                        }
                        try {
                            $columns = $pdo->query("SHOW COLUMNS FROM study_materials LIKE 'topic'")->fetch();
                            if (!$columns) {
                                $pdo->exec("ALTER TABLE study_materials ADD COLUMN topic VARCHAR(255) NOT NULL DEFAULT '' AFTER chapter");
                            }
                        } catch (Exception $e) {
                            // Column might already exist or table doesn't exist yet
                        }
                        // Add document_type column if it doesn't exist
                        try {
                            $columns = $pdo->query("SHOW COLUMNS FROM study_materials LIKE 'document_type'")->fetch();
                            if (!$columns) {
                                $pdo->exec("ALTER TABLE study_materials ADD COLUMN document_type ENUM('syllabus', 'sample_papers', 'pyqs', 'mock_tests', 'quizzes') NOT NULL DEFAULT 'syllabus' AFTER topic");
                            }
                        } catch (Exception $e) {
                            // Column might already exist or table doesn't exist yet
                        }
                    } catch (Exception $e) {
                        // Table might already exist
                    }

                    // Insert metadata into MySQL
                    $stmt = $pdo->prepare("INSERT INTO study_materials (title, board, class, subject, chapter, topic, document_type, file_url, uploaded_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    if ($stmt->execute([$title, $board, $class, $subject, $chapter, $topic, $documentType, $fileUrl, $uploadedBy])) {
                        $message = 'Study material uploaded successfully!';
                    } else {
                        $error = 'Failed to save file metadata.';
                        // Clean up uploaded file
                        if (file_exists($targetFilePath)) {
                            unlink($targetFilePath);
                        }
                    }
                } else {
                    $error = 'Failed to move uploaded file.';
                }
            } catch (Exception $e) {
                $error = 'Upload error: ' . $e->getMessage();
                if (isset($targetFilePath) && file_exists($targetFilePath)) {
                    unlink($targetFilePath);
                }
            }
        }
    }
}

// Fetch boards, classes, and subjects for dropdown
$boards = ['CBSE', 'ICSE', 'State Board', 'IGCSE', 'IB'];
$subjects = $pdo->query("SELECT DISTINCT name FROM subjects ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
$classes = $pdo->query("SELECT DISTINCT class FROM subjects ORDER BY class + 0, class")->fetchAll(PDO::FETCH_COLUMN);

$pageTitle = 'Upload Study Material';
include __DIR__ . '/../../includes/header.php';
?>

<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8">
    <div class="container mx-auto px-4 max-w-3xl">
        <!-- Header -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 flex items-center mb-2">
                        <span class="text-4xl mr-3">📄</span> Upload Study Material
                    </h1>
                    <p class="text-gray-600">Upload PDF files to share with students</p>
                </div>
                <a href="<?php echo url('pages/admin/dashboard.php'); ?>"
                    class="text-gray-600 hover:text-gray-800 font-semibold">← Back to Dashboard</a>
            </div>
        </div>

        <!-- Upload Form -->
        <div class="bg-white rounded-xl shadow-md p-8">
            <?php if ($message): ?>
                <div class="bg-green-50 border-2 border-green-200 text-green-700 px-4 py-3 rounded-xl mb-6 flex items-center">
                    <span class="text-2xl mr-3">✅</span>
                    <span><?php echo e($message); ?></span>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="bg-red-50 border-2 border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 flex items-center">
                    <span class="text-2xl mr-3">⚠️</span>
                    <span><?php echo e($error); ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" action="" enctype="multipart/form-data" class="space-y-6">
                <!-- Title -->
                <div>
                    <label for="title" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <span class="text-xl mr-2">📝</span> Material Title
                    </label>
                    <input type="text"
                        id="title"
                        name="title"
                        required
                        placeholder="e.g., Algebra Notes Class 10"
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all duration-300"
                        value="<?php echo e($_POST['title'] ?? ''); ?>">
                </div>

                <!-- Board -->
                <div>
                    <label for="board" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <span class="text-xl mr-2">🏛️</span> Board
                    </label>
                    <select id="board"
                        name="board"
                        required
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all duration-300 bg-white">
                        <option value="">Select Board</option>
                        <?php foreach ($boards as $boardOption): ?>
                            <option value="<?php echo e($boardOption); ?>" <?php echo (($_POST['board'] ?? '') === $boardOption) ? 'selected' : ''; ?>>
                                <?php echo e($boardOption); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Class -->
                <div>
                    <label for="class" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <span class="text-xl mr-2">📚</span> Class
                    </label>
                    <select id="class"
                        name="class"
                        required
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all duration-300 bg-white">
                        <option value="">Select Class</option>
                        <?php foreach ($classes as $classOption): ?>
                            <option value="<?php echo e($classOption); ?>" <?php echo (($_POST['class'] ?? '') === $classOption) ? 'selected' : ''; ?>>
                                Class <?php echo e($classOption); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Subject -->
                <div>
                    <label for="subject" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <span class="text-xl mr-2">📖</span> Subject
                    </label>
                    <select id="subject"
                        name="subject"
                        required
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all duration-300 bg-white">
                        <option value="">Select Subject</option>
                        <?php foreach ($subjects as $subjectOption): ?>
                            <option value="<?php echo e($subjectOption); ?>" <?php echo (($_POST['subject'] ?? '') === $subjectOption) ? 'selected' : ''; ?>>
                                <?php echo e($subjectOption); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Chapter -->
                <div>
                    <label for="chapter" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <span class="text-xl mr-2">📑</span> Chapter
                    </label>
                    <input type="text"
                        id="chapter"
                        name="chapter"
                        required
                        placeholder="e.g., Chapter 1: Real Numbers"
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all duration-300"
                        value="<?php echo e($_POST['chapter'] ?? ''); ?>">
                </div>

                <!-- Topic -->
                <div>
                    <label for="topic" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <span class="text-xl mr-2">📌</span> Topic
                    </label>
                    <input type="text"
                        id="topic"
                        name="topic"
                        required
                        placeholder="e.g., Introduction to Real Numbers"
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all duration-300"
                        value="<?php echo e($_POST['topic'] ?? ''); ?>">
                </div>

                <!-- Document Type -->
                <div>
                    <label for="document_type" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <span class="text-xl mr-2">📋</span> Document Type
                    </label>
                    <select id="document_type"
                        name="document_type"
                        required
                        class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all duration-300 bg-white">
                        <option value="syllabus" <?php echo (($_POST['document_type'] ?? 'syllabus') === 'syllabus') ? 'selected' : ''; ?>>📘 Syllabus</option>
                        <option value="sample_papers" <?php echo (($_POST['document_type'] ?? '') === 'sample_papers') ? 'selected' : ''; ?>>📄 Sample Papers</option>
                        <option value="pyqs" <?php echo (($_POST['document_type'] ?? '') === 'pyqs') ? 'selected' : ''; ?>>📝 Previous Year Questions (PYQs)</option>
                        <option value="mock_tests" <?php echo (($_POST['document_type'] ?? '') === 'mock_tests') ? 'selected' : ''; ?>>🎯 Mock Tests</option>
                        <option value="quizzes" <?php echo (($_POST['document_type'] ?? '') === 'quizzes') ? 'selected' : ''; ?>>🧠 Quizzes</option>
                    </select>
                </div>

                <!-- PDF File Upload -->
                <div>
                    <label for="pdf_file" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <span class="text-xl mr-2">📄</span> PDF File
                    </label>
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-green-400 transition-colors">
                        <input type="file"
                            id="pdf_file"
                            name="pdf_file"
                            accept=".pdf,application/pdf"
                            required
                            class="hidden"
                            onchange="updateFileName(this)">
                        <label for="pdf_file" class="cursor-pointer">
                            <div class="text-5xl mb-3">📄</div>
                            <p class="text-gray-600 mb-2">Click to select PDF file</p>
                            <p class="text-sm text-gray-500" id="fileName">Maximum file size: 10MB</p>
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                    name="upload_material"
                    class="w-full bg-gradient-to-r from-green-400 to-emerald-500 text-white py-4 px-6 rounded-xl font-bold text-lg hover:from-emerald-500 hover:to-green-400 focus:outline-none focus:ring-4 focus:ring-green-300 transition-all duration-300 shadow-xl transform hover:scale-105">
                    <span class="text-2xl mr-2">⬆️</span> Upload Material
                </button>
            </form>

            <div class="mt-6 bg-blue-50 border-2 border-blue-200 rounded-xl p-4">
                <p class="text-sm text-blue-800">
                    <strong>Note:</strong> Files are stored locally in the <code>documents/</code> folder, organized by board, class, chapter, and topic.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    function updateFileName(input) {
        const fileName = input.files[0]?.name || 'No file selected';
        document.getElementById('fileName').textContent = fileName;
    }
</script>

<?php include __DIR__ . '/../../includes/footer.php'; ?>