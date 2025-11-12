<?php
require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/db_mysql.php';
require_once __DIR__ . '/../../includes/s3_config.php';

requireRole('admin');

$message = '';
$error = '';
$uploadDir = __DIR__ . '/../../uploads/';

// Create uploads directory if it doesn't exist
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Handle file upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_material'])) {
    $title = trim($_POST['title'] ?? '');
    $class = trim($_POST['class'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $uploadedBy = $_SESSION['email'] ?? $_SESSION['name'];

    // Validation
    if (empty($title) || empty($class) || empty($subject)) {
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
                // Generate unique filename
                $uniqueFileName = uniqid() . '_' . time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $fileName);
                $localFilePath = $uploadDir . $uniqueFileName;

                // Move uploaded file to temporary location
                if (move_uploaded_file($fileTmpPath, $localFilePath)) {
                    $s3Key = 'study-materials/' . $class . '/' . $subject . '/' . $uniqueFileName;
                    $fileUrl = '';

                    // Upload to S3 if configured
                    if ($s3Enabled && $s3) {
                        $fileUrl = uploadToS3($localFilePath, $s3Key);
                        // Delete local file after S3 upload
                        if ($fileUrl) {
                            unlink($localFilePath);
                        } else {
                            // S3 upload failed, fallback to local
                            $fileUrl = BASE_URL . 'uploads/' . $uniqueFileName;
                        }
                    } else {
                        // Fallback: Store locally and use absolute URL
                        $fileUrl = BASE_URL . 'uploads/' . $uniqueFileName;
                    }

                    if ($fileUrl) {
                        // Ensure study_materials table exists
                        try {
                            $pdo->exec("CREATE TABLE IF NOT EXISTS study_materials (
                                id INTEGER PRIMARY KEY AUTOINCREMENT,
                                title TEXT NOT NULL,
                                class TEXT NOT NULL,
                                subject TEXT NOT NULL,
                                file_url TEXT NOT NULL,
                                uploaded_by TEXT NOT NULL,
                                uploaded_at DATETIME DEFAULT CURRENT_TIMESTAMP
                            )");
                        } catch (Exception $e) {
                            // Table might already exist
                        }

                        // Insert metadata into MySQL
                        $stmt = $pdo->prepare("INSERT INTO study_materials (title, class, subject, file_url, uploaded_by) VALUES (?, ?, ?, ?, ?)");
                        if ($stmt->execute([$title, $class, $subject, $fileUrl, $uploadedBy])) {
                            $message = 'Study material uploaded successfully!';
                        } else {
                            $error = 'Failed to save file metadata.';
                            // Clean up uploaded file
                            if (file_exists($localFilePath)) {
                                unlink($localFilePath);
                            }
                        }
                    } else {
                        $error = 'Failed to upload file. Please try again.';
                        if (file_exists($localFilePath)) {
                            unlink($localFilePath);
                        }
                    }
                } else {
                    $error = 'Failed to move uploaded file.';
                }
            } catch (Exception $e) {
                $error = 'Upload error: ' . $e->getMessage();
                if (isset($localFilePath) && file_exists($localFilePath)) {
                    unlink($localFilePath);
                }
            }
        }
    }
}

// Fetch subjects for dropdown
$subjects = $pdo->query("SELECT DISTINCT name FROM subjects ORDER BY name")->fetchAll(PDO::FETCH_COLUMN);
$classes = $pdo->query("SELECT DISTINCT class FROM subjects ORDER BY CAST(class AS INTEGER)")->fetchAll(PDO::FETCH_COLUMN);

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

            <?php if (!$s3Enabled): ?>
                <div class="mt-6 bg-yellow-50 border-2 border-yellow-200 rounded-xl p-4">
                    <p class="text-sm text-yellow-800">
                        <strong>Note:</strong> AWS S3 is not configured. Files will be stored locally. 
                        To enable S3 uploads, configure AWS credentials in your .env file.
                    </p>
                </div>
            <?php endif; ?>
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

