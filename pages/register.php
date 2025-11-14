<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db_mysql.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'student';
    $board = $_POST['board'] ?? '';
    $class = $_POST['class'] ?? '';

    // Validation
    if (empty($name) || empty($email) || empty($password)) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } elseif ($role === 'student' && (empty($board) || empty($class))) {
        $error = 'Board and Class are required for students.';
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Email already registered.';
        } else {
            // Hash password and insert user
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, board, class) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$name, $email, $hashedPassword, $role, $board, $class])) {
                $success = 'Registration successful! You can now login.';
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}

// Fetch unique classes from subjects table for dropdown
$classes = [];
try {
    $classResults = $pdo->query("SELECT DISTINCT class FROM subjects ORDER BY class + 0, class")->fetchAll(PDO::FETCH_COLUMN);
    $classes = $classResults;
} catch (Exception $e) {
    // If class is stored as text, try alphabetical sort
    $classResults = $pdo->query("SELECT DISTINCT class FROM subjects ORDER BY class")->fetchAll(PDO::FETCH_COLUMN);
    $classes = $classResults;
}

$pageTitle = 'Register';
include __DIR__ . '/../includes/header.php';
?>

<div class="min-h-screen bg-gradient-to-br from-[#f99d27]/10 via-orange-50/50 via-yellow-50/50 to-white py-12 px-4 pt-24 md:pt-28">
    <div class="max-w-2xl mx-auto">
        <!-- Success Message -->
        <?php if ($success): ?>
            <div class="bg-white rounded-2xl shadow-2xl p-8 mb-6 text-center">
                <div class="text-6xl mb-4 animate-bounce">🎉</div>
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Registration Successful!</h2>
                <p class="text-xl text-gray-600 mb-6"><?php echo e($success); ?></p>
                <a href="<?php echo url('pages/login.php'); ?>" 
                   class="inline-block bg-gradient-to-r from-[#f99d27] to-orange-500 text-white px-8 py-3 rounded-xl font-bold text-lg hover:from-orange-500 hover:to-[#f99d27] transition-all duration-300 shadow-lg transform hover:scale-105">
                    Go to Login →
                </a>
            </div>
        <?php endif; ?>

        <!-- Registration Card -->
        <div class="bg-white rounded-2xl shadow-2xl p-8 md:p-10">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="text-6xl mb-4">🚀</div>
                <h2 class="text-3xl font-bold text-gray-800 mb-2">Create Your Account</h2>
                <p class="text-gray-600 text-lg">
                    Join thousands of students unlocking their potential every day 🚀
                </p>
            </div>

            <?php if ($error): ?>
                <div class="bg-red-50 border-2 border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 flex items-center">
                    <span class="text-2xl mr-3">⚠️</span>
                    <span><?php echo e($error); ?></span>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="space-y-5">
                <!-- Name Input -->
                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <span class="text-xl mr-2">👤</span> Full Name
                    </label>
                    <input type="text" 
                           id="name" 
                           name="name" 
                           required 
                           placeholder="Enter your full name"
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-[#f99d27] focus:border-[#f99d27] transition-all duration-300"
                           value="<?php echo e($_POST['name'] ?? ''); ?>">
                </div>

                <!-- Email Input -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <span class="text-xl mr-2">✉️</span> Email Address
                    </label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           required 
                           placeholder="your.email@example.com"
                           class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-[#f99d27] focus:border-[#f99d27] transition-all duration-300"
                           value="<?php echo e($_POST['email'] ?? ''); ?>">
                </div>

                <!-- Role Selection -->
                <div>
                    <label for="role" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <span class="text-xl mr-2">🎭</span> I am a...
                    </label>
                    <select id="role" 
                            name="role" 
                            onchange="toggleStudentFields()"
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all duration-300 bg-white">
                        <option value="student" <?php echo (($_POST['role'] ?? 'student') === 'student') ? 'selected' : ''; ?>>🎓 Student</option>
                        <option value="teacher" <?php echo (($_POST['role'] ?? '') === 'teacher') ? 'selected' : ''; ?>>👨‍🏫 Teacher</option>
                        <option value="parent" <?php echo (($_POST['role'] ?? '') === 'parent') ? 'selected' : ''; ?>>👨‍👩‍👧 Parent</option>
                    </select>
                </div>

                <!-- Board Selection (for students) -->
                <div id="boardField" class="student-field">
                    <label for="board" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <span class="text-xl mr-2">🏫</span> Education Board
                    </label>
                    <select id="board" 
                            name="board" 
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all duration-300 bg-white">
                        <option value="">Select Board</option>
                        <option value="CBSE" <?php echo (($_POST['board'] ?? '') === 'CBSE') ? 'selected' : ''; ?>>CBSE (Central Board of Secondary Education)</option>
                        <option value="ICSE" <?php echo (($_POST['board'] ?? '') === 'ICSE') ? 'selected' : ''; ?>>ICSE (Indian Certificate of Secondary Education)</option>
                        <option value="State Board" <?php echo (($_POST['board'] ?? '') === 'State Board') ? 'selected' : ''; ?>>State Board</option>
                        <option value="IGCSE" <?php echo (($_POST['board'] ?? '') === 'IGCSE') ? 'selected' : ''; ?>>IGCSE</option>
                        <option value="IB" <?php echo (($_POST['board'] ?? '') === 'IB') ? 'selected' : ''; ?>>IB (International Baccalaureate)</option>
                    </select>
                </div>

                <!-- Class Selection (for students) -->
                <div id="classField" class="student-field">
                    <label for="class" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <span class="text-xl mr-2">📚</span> Class
                    </label>
                    <select id="class" 
                            name="class" 
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all duration-300 bg-white">
                        <option value="">Select Class</option>
                        <?php foreach ($classes as $classOption): ?>
                            <option value="<?php echo e($classOption); ?>" <?php echo (($_POST['class'] ?? '') === $classOption) ? 'selected' : ''; ?>>
                                Class <?php echo e($classOption); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (empty($classes)): ?>
                        <p class="text-xs text-gray-500 mt-1">No classes available. Please contact administrator.</p>
                    <?php endif; ?>
                </div>

                <!-- Password Input -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <span class="text-xl mr-2">🔒</span> Password
                    </label>
                    <div class="relative">
                        <input type="password" 
                               id="password" 
                               name="password" 
                               required 
                               placeholder="Create a strong password"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all duration-300 pr-12">
                        <button type="button" 
                                onclick="togglePassword('password', 'eyeIcon1')"
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700 focus:outline-none">
                            <span id="eyeIcon1" class="text-2xl">👁️</span>
                        </button>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Must be at least 6 characters</p>
                </div>

                <!-- Confirm Password Input -->
                <div>
                    <label for="confirm_password" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                        <span class="text-xl mr-2">🔐</span> Confirm Password
                    </label>
                    <div class="relative">
                        <input type="password" 
                               id="confirm_password" 
                               name="confirm_password" 
                               required 
                               placeholder="Confirm your password"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-green-400 focus:border-green-400 transition-all duration-300 pr-12">
                        <button type="button" 
                                onclick="togglePassword('confirm_password', 'eyeIcon2')"
                                class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700 focus:outline-none">
                            <span id="eyeIcon2" class="text-2xl">👁️</span>
                        </button>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" 
                        class="w-full bg-gradient-to-r from-[#f99d27] to-orange-500 text-white py-4 px-6 rounded-xl font-bold text-lg hover:from-orange-500 hover:to-[#f99d27] focus:outline-none focus:ring-4 focus:ring-orange-300 transition-all duration-300 shadow-xl transform hover:scale-105 mt-6">
                    <span class="text-2xl mr-2">✨</span> Create Account
                </button>
            </form>

            <!-- Login Link -->
            <div class="mt-6 text-center">
                <p class="text-gray-600">
                    Already have an account?
                    <a href="<?php echo url('pages/login.php'); ?>" 
                       class="text-[#f99d27] hover:text-orange-600 font-bold hover:underline">
                        Login here
                    </a>
                </p>
            </div>
        </div>

        <!-- Benefits Section -->
        <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-gradient-to-br from-[#f99d27]/20 to-orange-100/50 backdrop-blur-sm rounded-xl p-4 text-center border border-[#f99d27]/30">
                <div class="text-3xl mb-2">📚</div>
                <p class="font-semibold text-gray-800">Free Access</p>
            </div>
            <div class="bg-gradient-to-br from-[#f99d27]/20 to-orange-100/50 backdrop-blur-sm rounded-xl p-4 text-center border border-[#f99d27]/30">
                <div class="text-3xl mb-2">🎯</div>
                <p class="font-semibold text-gray-800">Track Progress</p>
            </div>
            <div class="bg-gradient-to-br from-[#f99d27]/20 to-orange-100/50 backdrop-blur-sm rounded-xl p-4 text-center border border-[#f99d27]/30">
                <div class="text-3xl mb-2">🏆</div>
                <p class="font-semibold text-gray-800">Earn Badges</p>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword(inputId, iconId) {
        const passwordInput = document.getElementById(inputId);
        const eyeIcon = document.getElementById(iconId);
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.textContent = '👁️‍🗨️';
        } else {
            passwordInput.type = 'password';
            eyeIcon.textContent = '👁️';
        }
    }

    function toggleStudentFields() {
        const role = document.getElementById('role').value;
        const boardField = document.getElementById('boardField');
        const classField = document.getElementById('classField');
        const boardSelect = document.getElementById('board');
        const classSelect = document.getElementById('class');
        
        if (role === 'student') {
            boardField.style.display = 'block';
            classField.style.display = 'block';
            // Make board and class required
            boardSelect.required = true;
            classSelect.required = true;
        } else {
            boardField.style.display = 'none';
            classField.style.display = 'none';
            // Remove required attribute and clear values for non-students
            boardSelect.required = false;
            classSelect.required = false;
            boardSelect.value = '';
            classSelect.value = '';
        }
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        toggleStudentFields();
    });
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
