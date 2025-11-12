<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db_mysql.php';
require_once __DIR__ . '/../includes/db_mongo.php';

requireRole('admin');

$message = '';
$error = '';

// Handle subject creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_subject'])) {
    $name = trim($_POST['name'] ?? '');
    $class = trim($_POST['class'] ?? '');

    if (empty($name) || empty($class)) {
        $error = 'Subject name and class are required.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO subjects (name, class) VALUES (?, ?)");
        if ($stmt->execute([$name, $class])) {
            $message = 'Subject added successfully!';
        } else {
            $error = 'Failed to add subject.';
        }
    }
}

// Handle quiz metadata creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_quiz_meta'])) {
    $title = trim($_POST['quiz_title'] ?? '');
    $subjectId = $_POST['subject_id'] ?? null;
    $mongoQuizId = trim($_POST['mongo_quiz_id'] ?? '');

    if (empty($title) || empty($subjectId) || empty($mongoQuizId)) {
        $error = 'All fields are required.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO quiz_meta (title, subject_id, mongo_quiz_id) VALUES (?, ?, ?)");
        if ($stmt->execute([$title, $subjectId, $mongoQuizId])) {
            $message = 'Quiz metadata added successfully!';
        } else {
            $error = 'Failed to add quiz metadata.';
        }
    }
}

// Fetch all subjects
$subjects = $pdo->query("SELECT * FROM subjects ORDER BY class, name")->fetchAll();
$quizzes = $pdo->query("SELECT qm.*, s.name as subject_name FROM quiz_meta qm JOIN subjects s ON qm.subject_id = s.id")->fetchAll();

$pageTitle = 'Admin Panel';
include __DIR__ . '/../includes/header.php';
?>

<div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8">
    <div class="container mx-auto px-4 max-w-6xl">
        <!-- Header with Navigation -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-6">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-800 flex items-center mb-2">
                        <span class="text-4xl mr-3">⚙️</span> Admin Panel
                    </h1>
                    <p class="text-gray-600">Manage subjects, quizzes, and content</p>
                </div>
                <div class="flex gap-3">
                    <a href="<?php echo url('pages/admin/dashboard.php'); ?>"
                        class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white px-4 py-2 rounded-lg font-semibold hover:from-purple-600 hover:to-indigo-500 transition">
                        📊 Dashboard
                    </a>
                    <a href="<?php echo url('pages/dashboard.php'); ?>"
                        class="bg-gray-500 text-white px-4 py-2 rounded-lg font-semibold hover:bg-gray-600 transition">
                        ← Back
                    </a>
                </div>
            </div>
        </div>

        <?php if ($message): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?php echo e($message); ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?php echo e($error); ?>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Add Subject -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Add Subject</h2>
                <form method="POST" class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Subject Name</label>
                        <input type="text" id="name" name="name" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#f99d27]">
                    </div>
                    <div>
                        <label for="class" class="block text-sm font-medium text-gray-700 mb-1">Class</label>
                        <input type="text" id="class" name="class" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#f99d27]">
                    </div>
                    <button type="submit" name="add_subject"
                        class="w-full bg-[#f99d27] text-white py-2 px-4 rounded-lg hover:bg-[#d87a1a]">
                        Add Subject
                    </button>
                </form>
            </div>

            <!-- Add Quiz Metadata -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Add Quiz Metadata</h2>
                <form method="POST" class="space-y-4">
                    <div>
                        <label for="quiz_title" class="block text-sm font-medium text-gray-700 mb-1">Quiz Title</label>
                        <input type="text" id="quiz_title" name="quiz_title" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#f99d27]">
                    </div>
                    <div>
                        <label for="subject_id" class="block text-sm font-medium text-gray-700 mb-1">Subject</label>
                        <select id="subject_id" name="subject_id" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#f99d27]">
                            <option value="">Select Subject</option>
                            <?php foreach ($subjects as $subject): ?>
                                <option value="<?php echo $subject['id']; ?>">
                                    <?php echo e($subject['name']); ?> - Class <?php echo e($subject['class']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label for="mongo_quiz_id" class="block text-sm font-medium text-gray-700 mb-1">MongoDB Quiz ID</label>
                        <input type="text" id="mongo_quiz_id" name="mongo_quiz_id" required
                            placeholder="e.g., math_class_10_1"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#f99d27]">
                    </div>
                    <button type="submit" name="add_quiz_meta"
                        class="w-full bg-green-600 text-white py-2 px-4 rounded-lg hover:bg-green-700">
                        Add Quiz Metadata
                    </button>
                </form>
            </div>
        </div>

        <!-- Current Subjects -->
        <div class="mt-8 bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Current Subjects</h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left">ID</th>
                            <th class="px-4 py-2 text-left">Name</th>
                            <th class="px-4 py-2 text-left">Class</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($subjects as $subject): ?>
                            <tr>
                                <td class="px-4 py-2"><?php echo $subject['id']; ?></td>
                                <td class="px-4 py-2"><?php echo e($subject['name']); ?></td>
                                <td class="px-4 py-2"><?php echo e($subject['class']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Current Quizzes -->
        <div class="mt-8 bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Current Quizzes</h2>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 text-left">ID</th>
                            <th class="px-4 py-2 text-left">Title</th>
                            <th class="px-4 py-2 text-left">Subject</th>
                            <th class="px-4 py-2 text-left">MongoDB ID</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        <?php foreach ($quizzes as $quiz): ?>
                            <tr>
                                <td class="px-4 py-2"><?php echo $quiz['id']; ?></td>
                                <td class="px-4 py-2"><?php echo e($quiz['title']); ?></td>
                                <td class="px-4 py-2"><?php echo e($quiz['subject_name']); ?></td>
                                <td class="px-4 py-2"><?php echo e($quiz['mongo_quiz_id']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>