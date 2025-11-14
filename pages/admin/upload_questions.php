<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/db_mysql.php';
require_once __DIR__ . '/../../includes/db_mongo.php';

requireRole('admin');

require_once __DIR__ . '/../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Exception as SpreadsheetException;

$message = '';
$error = '';
$uploadDir = __DIR__ . '/../../uploads/';

// Create uploads directory if it doesn't exist
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Handle Excel file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_questions'])) {
    $board = trim($_POST['board'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $class = trim($_POST['class'] ?? '');
    $uploadedBy = $_SESSION['email'] ?? $_SESSION['name'];

    // Validation
    if (empty($board) || empty($subject) || empty($class)) {
        $error = 'Board, Subject, and Class are required.';
    } elseif (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Please select a valid Excel file.';
    } else {
        $file = $_FILES['excel_file'];
        $fileName = $file['name'];
        $fileTmpPath = $file['tmp_name'];
        $fileSize = $file['size'];
        $fileExt = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        // Validate file type
        $allowedExts = ['xlsx', 'xls'];
        if (!in_array($fileExt, $allowedExts)) {
            $error = 'Only Excel files (.xlsx or .xls) are allowed.';
        } elseif ($fileSize > 5 * 1024 * 1024) { // 5MB limit
            $error = 'File size must be less than 5MB.';
        } else {
            try {
                // Generate unique filename
                $uniqueFileName = uniqid() . '_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $fileName);
                $localFilePath = $uploadDir . $uniqueFileName;

                // Move uploaded file
                if (move_uploaded_file($fileTmpPath, $localFilePath)) {

                    // Parse Excel file
                    try {
                        $spreadsheet = IOFactory::load($localFilePath);
                        $sheet = $spreadsheet->getActiveSheet();
                        $rows = $sheet->toArray();

                        // Skip header row (assuming first row is headers)
                        // Expected format: Question | Option A | Option B | Option C | Option D | Correct Answer
                        $questions = [];
                        $skippedRows = 0;

                        for ($i = 1; $i < count($rows); $i++) {
                            $row = $rows[$i];
                            
                            // Skip empty rows
                            if (empty(array_filter($row))) {
                                continue;
                            }

                            // Validate row has minimum required columns
                            if (count($row) < 6) {
                                $skippedRows++;
                                continue;
                            }

                            $question = trim($row[0] ?? '');
                            $optionA = trim($row[1] ?? '');
                            $optionB = trim($row[2] ?? '');
                            $optionC = trim($row[3] ?? '');
                            $optionD = trim($row[4] ?? '');
                            $correctAnswer = trim($row[5] ?? '');

                            // Validate question data
                            if (empty($question) || empty($optionA) || empty($optionB) || empty($optionC) || empty($optionD) || empty($correctAnswer)) {
                                $skippedRows++;
                                continue;
                            }

                            // Validate correct answer is one of the options
                            $options = [$optionA, $optionB, $optionC, $optionD];
                            if (!in_array($correctAnswer, $options)) {
                                $skippedRows++;
                                continue;
                            }

                            $questions[] = [
                                'question' => $question,
                                'options' => $options,
                                'correct_answer' => $correctAnswer
                            ];
                        }

                        if (empty($questions)) {
                            $error = 'No valid questions found in the Excel file. Please check the format.';
                            unlink($localFilePath);
                        } else {
                            // Generate quiz ID
                            $quizId = strtolower($board) . '_' . strtolower($subject) . '_class_' . $class . '_' . date('Y') . '_' . uniqid();

                            // Save to MongoDB
                            $quizDocument = [
                                'quiz_id' => $quizId,
                                'board' => $board,
                                'subject' => $subject,
                                'class' => $class,
                                'questions' => $questions,
                                'uploaded_by' => $uploadedBy,
                                'uploaded_at' => new MongoDB\BSON\UTCDateTime(),
                                'total_questions' => count($questions)
                            ];

                            $result = $quizCollection->insertOne($quizDocument);

                            if ($result->getInsertedCount() > 0) {
                                $message = "Successfully uploaded " . count($questions) . " questions!";
                                if ($skippedRows > 0) {
                                    $message .= " (" . $skippedRows . " rows skipped due to invalid data)";
                                }
                                // Keep file for reference, or delete if you prefer
                                // unlink($localFilePath);
                            } else {
                                $error = 'Failed to save questions to database.';
                                unlink($localFilePath);
                            }
                        }
                    } catch (SpreadsheetException $e) {
                        $error = 'Error reading Excel file: ' . $e->getMessage();
                        unlink($localFilePath);
                    } catch (Exception $e) {
                        $error = 'Error processing file: ' . $e->getMessage();
                        unlink($localFilePath);
                    }
                } else {
                    $error = 'Failed to move uploaded file.';
                }
            } catch (Exception $e) {
                $error = 'Upload error: ' . $e->getMessage();
            }
        }
    }
}

// Fetch boards, subjects, and classes for dropdown
$boards = ['CBSE', 'ICSE', 'State Board', 'IGCSE', 'IB'];
$subjects = $pdo->query("SELECT DISTINCT name FROM subjects ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
$classes = $pdo->query("SELECT DISTINCT class FROM subjects ORDER BY class + 0, class")->fetchAll(PDO::FETCH_COLUMN);

$pageTitle = 'Upload MCQs';
include __DIR__ . '/../../includes/header.php';
?>

<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8">
    <div class="container mx-auto px-4 max-w-4xl">
        <!-- Header -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 flex items-center mb-2">
                        <span class="text-4xl mr-3">📊</span> Upload MCQ Questions
                    </h1>
                    <p class="text-gray-600">Upload Excel files to create quiz question sets</p>
                </div>
                <a href="<?php echo url('pages/admin/dashboard.php'); ?>" 
                   class="text-gray-600 hover:text-gray-800 font-semibold">← Back to Dashboard</a>
            </div>
        </div>

        <!-- Excel Format Guide -->
        <div class="bg-blue-50 border-2 border-blue-200 rounded-xl p-6 mb-6">
            <h3 class="text-lg font-bold text-blue-800 mb-3 flex items-center">
                <span class="text-2xl mr-2">ℹ️</span> Excel File Format
            </h3>
            <p class="text-blue-700 mb-3">Your Excel file should have the following columns (in order):</p>
            <div class="bg-white rounded-lg p-4 mb-3 overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-blue-100">
                        <tr>
                            <th class="px-3 py-2 text-left border">Question</th>
                            <th class="px-3 py-2 text-left border">Option A</th>
                            <th class="px-3 py-2 text-left border">Option B</th>
                            <th class="px-3 py-2 text-left border">Option C</th>
                            <th class="px-3 py-2 text-left border">Option D</th>
                            <th class="px-3 py-2 text-left border">Correct Answer</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="px-3 py-2 border">What is 2+2?</td>
                            <td class="px-3 py-2 border">3</td>
                            <td class="px-3 py-2 border">4</td>
                            <td class="px-3 py-2 border">5</td>
                            <td class="px-3 py-2 border">6</td>
                            <td class="px-3 py-2 border">4</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="text-sm text-blue-600">
                <strong>Note:</strong> The first row should be headers. The "Correct Answer" must match one of the four options (A, B, C, or D).
            </p>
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
                <!-- Board -->
                <div>
                    <label for="board" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <span class="text-xl mr-2">🏛️</span> Board
                    </label>
                    <select id="board" 
                            name="board" 
                            required
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition-all duration-300 bg-white">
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
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition-all duration-300 bg-white">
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
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-400 focus:border-blue-400 transition-all duration-300 bg-white">
                        <option value="">Select Subject</option>
                        <?php foreach ($subjects as $subjectOption): ?>
                            <option value="<?php echo e($subjectOption); ?>" <?php echo (($_POST['subject'] ?? '') === $subjectOption) ? 'selected' : ''; ?>>
                                <?php echo e($subjectOption); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Excel File Upload -->
                <div>
                    <label for="excel_file" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <span class="text-xl mr-2">📊</span> Excel File (.xlsx or .xls)
                    </label>
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-blue-400 transition-colors">
                        <input type="file" 
                               id="excel_file" 
                               name="excel_file" 
                               accept=".xlsx,.xls,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet,application/vnd.ms-excel"
                               required
                               class="hidden"
                               onchange="updateFileName(this)">
                        <label for="excel_file" class="cursor-pointer">
                            <div class="text-5xl mb-3">📊</div>
                            <p class="text-gray-600 mb-2">Click to select Excel file</p>
                            <p class="text-sm text-gray-500" id="fileName">Maximum file size: 5MB</p>
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" 
                        name="upload_questions"
                        class="w-full bg-gradient-to-r from-blue-400 to-indigo-500 text-white py-4 px-6 rounded-xl font-bold text-lg hover:from-indigo-500 hover:to-blue-400 focus:outline-none focus:ring-4 focus:ring-blue-300 transition-all duration-300 shadow-xl transform hover:scale-105">
                    <span class="text-2xl mr-2">⬆️</span> Upload Questions
                </button>
            </form>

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

