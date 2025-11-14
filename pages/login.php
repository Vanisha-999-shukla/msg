<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db_mysql.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: ' . url('pages/dashboard.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Email and password are required.';
    } else {
        $stmt = $pdo->prepare("SELECT id, name, email, password, role, class, board FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['class'] = $user['class'] ?? null;
            $_SESSION['board'] = $user['board'] ?? null;

            // Redirect based on role
            header('Location: ' . url('pages/dashboard.php'));
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    }
}

$pageTitle = 'Login';
include __DIR__ . '/../includes/header.php';
?>

<div class="min-h-screen bg-gradient-to-br from-[#f99d27]/10 via-orange-50/50 via-yellow-50/50 to-white py-12 px-4 pt-24 md:pt-28">
    <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
            <!-- Left Side: Illustration -->
            <div class="hidden lg:block">
                <div class="bg-gradient-to-br from-[#f99d27] via-orange-400 to-yellow-400 rounded-3xl p-12 shadow-2xl text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-10 rounded-full -mr-32 -mt-32"></div>
                    <div class="absolute bottom-0 left-0 w-48 h-48 bg-white opacity-10 rounded-full -ml-24 -mb-24"></div>
                    <div class="relative z-10">
                        <div class="text-center mb-8">
                            <div class="text-8xl mb-6">🎓</div>
                            <h2 class="text-4xl font-bold mb-4">Welcome Back!</h2>
                            <p class="text-xl text-orange-50">Continue your learning journey</p>
                        </div>
                        <div class="space-y-4">
                            <div class="flex items-center bg-white/20 backdrop-blur-sm rounded-lg p-4">
                                <span class="text-3xl mr-4">📚</span>
                                <div>
                                    <p class="font-semibold">Study Materials</p>
                                    <p class="text-sm text-orange-50">Access comprehensive notes</p>
                                </div>
                            </div>
                            <div class="flex items-center bg-white/20 backdrop-blur-sm rounded-lg p-4">
                                <span class="text-3xl mr-4">🧠</span>
                                <div>
                                    <p class="font-semibold">Interactive Quizzes</p>
                                    <p class="text-sm text-orange-50">Test your knowledge</p>
                                </div>
                            </div>
                            <div class="flex items-center bg-white/20 backdrop-blur-sm rounded-lg p-4">
                                <span class="text-3xl mr-4">📊</span>
                                <div>
                                    <p class="font-semibold">Track Progress</p>
                                    <p class="text-sm text-orange-50">Monitor your achievements</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Login Form -->
            <div class="w-full">
                <div class="bg-white rounded-2xl shadow-2xl p-8 md:p-10 max-w-md mx-auto">
                    <!-- Header -->
                    <div class="text-center mb-8">
                        <div class="text-6xl mb-4">👋</div>
                        <h2 class="text-3xl font-bold text-gray-800 mb-2">Welcome Back!</h2>
                        <p class="text-gray-600">Welcome back, Super Learner! Let's keep growing 📚✨</p>
                    </div>

                    <?php if ($error): ?>
                        <div class="bg-red-50 border-2 border-red-200 text-red-700 px-4 py-3 rounded-xl mb-6 flex items-center">
                            <span class="text-2xl mr-3">⚠️</span>
                            <span><?php echo e($error); ?></span>
                        </div>
                    <?php endif; ?>

                    <form method="POST" action="" class="space-y-6">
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
                                    placeholder="Enter your password"
                                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-[#f99d27] focus:border-[#f99d27] transition-all duration-300 pr-12">
                                <button type="button"
                                    onclick="togglePassword()"
                                    class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 hover:text-gray-700 focus:outline-none">
                                    <span id="eyeIcon" class="text-2xl">👁️</span>
                                </button>
                            </div>
                        </div>

                        <!-- Forgot Password Link -->
                        <div class="text-right">
                            <a href="#" class="text-sm text-[#f99d27] hover:text-orange-600 font-semibold">Forgot Password?</a>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit"
                            class="w-full bg-gradient-to-r from-[#f99d27] to-orange-500 text-white py-4 px-6 rounded-xl font-bold text-lg hover:from-orange-500 hover:to-[#f99d27] focus:outline-none focus:ring-4 focus:ring-orange-300 transition-all duration-300 shadow-lg transform hover:scale-105">
                            🚀 Login
                        </button>
                    </form>

                    <!-- Register Link -->
                    <div class="mt-6 text-center">
                        <p class="text-gray-600">
                            Don't have an account?
                            <a href="<?php echo url('pages/register.php'); ?>"
                                class="text-[#f99d27] hover:text-orange-600 font-bold hover:underline">
                                Register here
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.textContent = '👁️‍🗨️';
        } else {
            passwordInput.type = 'password';
            eyeIcon.textContent = '👁️';
        }
    }
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>