<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db_mysql.php';

requireLogin();

$userId = $_SESSION['user_id'];
$error = '';
$success = '';

// Fetch current user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: ' . url('pages/dashboard.php'));
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $board = $_POST['board'] ?? '';
    $class = $_POST['class'] ?? '';
    
    // Validation
    if (empty($name) || empty($email)) {
        $error = 'Name and email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email format.';
    } else {
        // Check if email is already taken by another user
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->execute([$email, $userId]);
        if ($stmt->fetch()) {
            $error = 'Email already registered to another account.';
        } else {
            // Update user profile
            $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, board = ?, class = ? WHERE id = ?");
            if ($stmt->execute([$name, $email, $board, $class, $userId])) {
                // Update session variables
                $_SESSION['name'] = $name;
                $_SESSION['email'] = $email;
                $_SESSION['class'] = $class;
                $_SESSION['board'] = $board;
                $success = 'Profile updated successfully!';
                // Refresh user data
                $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([$userId]);
                $user = $stmt->fetch();
            } else {
                $error = 'Failed to update profile. Please try again.';
            }
        }
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    
    if (empty($currentPassword) || empty($newPassword) || empty($confirmPassword)) {
        $error = 'All password fields are required.';
    } elseif (!password_verify($currentPassword, $user['password'])) {
        $error = 'Current password is incorrect.';
    } elseif (strlen($newPassword) < 6) {
        $error = 'New password must be at least 6 characters.';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'New passwords do not match.';
    } else {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
        if ($stmt->execute([$hashedPassword, $userId])) {
            $success = 'Password changed successfully!';
        } else {
            $error = 'Failed to change password. Please try again.';
        }
    }
}

// Fetch unique classes from subjects table for dropdown
$classes = [];
try {
    $classResults = $pdo->query("SELECT DISTINCT class FROM subjects ORDER BY CAST(class AS UNSIGNED), class")->fetchAll(PDO::FETCH_COLUMN);
    $classes = $classResults;
} catch (Exception $e) {
    $classResults = $pdo->query("SELECT DISTINCT class FROM subjects ORDER BY class")->fetchAll(PDO::FETCH_COLUMN);
    $classes = $classResults;
}

$pageTitle = 'My Profile';
include __DIR__ . '/../includes/header.php';
?>

<div class="min-h-screen bg-gradient-to-br from-indigo-50 via-purple-50 via-sky-50 to-white">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-gradient-to-br from-[#f99d27] to-orange-500 rounded-3xl flex items-center justify-center text-5xl mx-auto mb-6 shadow-2xl">
                👤
            </div>
            <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                My <span class="text-[#f99d27]">Profile</span>
            </h1>
            <p class="text-xl text-gray-600">Manage your account settings and preferences</p>
        </div>

        <!-- Messages -->
        <?php if ($error): ?>
            <div class="max-w-3xl mx-auto mb-6">
                <div class="bg-red-50 border-2 border-red-200 text-red-700 px-6 py-4 rounded-xl flex items-center">
                    <span class="text-3xl mr-3">⚠️</span>
                    <span><?php echo e($error); ?></span>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="max-w-3xl mx-auto mb-6">
                <div class="bg-green-50 border-2 border-green-200 text-green-700 px-6 py-4 rounded-xl flex items-center">
                    <span class="text-3xl mr-3">✅</span>
                    <span><?php echo e($success); ?></span>
                </div>
            </div>
        <?php endif; ?>

        <div class="max-w-3xl mx-auto grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Profile Information Card -->
            <div class="bg-gradient-to-br from-white to-orange-50/50 rounded-2xl shadow-xl p-6 md:p-8 border-2 border-orange-100">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                    <span class="text-3xl mr-3">📝</span> Profile Information
                </h2>
                
                <form method="POST" action="" class="space-y-5">
                    <input type="hidden" name="update_profile" value="1">
                    
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                            Full Name
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               required 
                               value="<?php echo e($user['name']); ?>"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-[#f99d27] focus:border-[#f99d27] transition-all duration-300">
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            Email Address
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               required 
                               value="<?php echo e($user['email']); ?>"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-[#f99d27] focus:border-[#f99d27] transition-all duration-300">
                    </div>

                    <!-- Board -->
                    <div>
                        <label for="board" class="block text-sm font-semibold text-gray-700 mb-2">
                            Education Board
                        </label>
                        <select id="board" 
                                name="board" 
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-[#f99d27] focus:border-[#f99d27] transition-all duration-300 bg-white">
                            <option value="">Select Board</option>
                            <option value="CBSE" <?php echo ($user['board'] === 'CBSE') ? 'selected' : ''; ?>>CBSE</option>
                            <option value="ICSE" <?php echo ($user['board'] === 'ICSE') ? 'selected' : ''; ?>>ICSE</option>
                            <option value="State Board" <?php echo ($user['board'] === 'State Board') ? 'selected' : ''; ?>>State Board</option>
                            <option value="IGCSE" <?php echo ($user['board'] === 'IGCSE') ? 'selected' : ''; ?>>IGCSE</option>
                            <option value="IB" <?php echo ($user['board'] === 'IB') ? 'selected' : ''; ?>>IB</option>
                        </select>
                    </div>

                    <!-- Class -->
                    <div>
                        <label for="class" class="block text-sm font-semibold text-gray-700 mb-2">
                            Class
                        </label>
                        <select id="class" 
                                name="class" 
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-[#f99d27] focus:border-[#f99d27] transition-all duration-300 bg-white">
                            <option value="">Select Class</option>
                            <?php foreach ($classes as $classOption): ?>
                                <option value="<?php echo e($classOption); ?>" <?php echo ($user['class'] === $classOption) ? 'selected' : ''; ?>>
                                    Class <?php echo e($classOption); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="text-xs text-gray-500 mt-1">Changing your class will filter subjects and quizzes accordingly.</p>
                    </div>

                    <!-- Role (Read-only) -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Role
                        </label>
                        <input type="text" 
                               value="<?php echo ucfirst(e($user['role'])); ?>" 
                               disabled
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl bg-gray-50 text-gray-600">
                    </div>

                    <button type="submit" 
                            class="w-full bg-gradient-to-r from-[#f99d27] to-orange-500 text-white py-3 px-6 rounded-xl font-bold hover:from-orange-500 hover:to-[#f99d27] transition-all duration-300 shadow-lg transform hover:scale-105">
                        💾 Save Changes
                    </button>
                </form>
            </div>

            <!-- Change Password Card -->
            <div class="bg-gradient-to-br from-white to-yellow-50/50 rounded-2xl shadow-xl p-6 md:p-8 border-2 border-yellow-100">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                    <span class="text-3xl mr-3">🔒</span> Change Password
                </h2>
                
                <form method="POST" action="" class="space-y-5">
                    <input type="hidden" name="change_password" value="1">
                    
                    <!-- Current Password -->
                    <div>
                        <label for="current_password" class="block text-sm font-semibold text-gray-700 mb-2">
                            Current Password
                        </label>
                        <input type="password" 
                               id="current_password" 
                               name="current_password" 
                               required 
                               placeholder="Enter current password"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-[#f99d27] focus:border-[#f99d27] transition-all duration-300">
                    </div>

                    <!-- New Password -->
                    <div>
                        <label for="new_password" class="block text-sm font-semibold text-gray-700 mb-2">
                            New Password
                        </label>
                        <input type="password" 
                               id="new_password" 
                               name="new_password" 
                               required 
                               placeholder="Enter new password"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-[#f99d27] focus:border-[#f99d27] transition-all duration-300">
                        <p class="text-xs text-gray-500 mt-1">Must be at least 6 characters</p>
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="confirm_password" class="block text-sm font-semibold text-gray-700 mb-2">
                            Confirm New Password
                        </label>
                        <input type="password" 
                               id="confirm_password" 
                               name="confirm_password" 
                               required 
                               placeholder="Confirm new password"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-[#f99d27] focus:border-[#f99d27] transition-all duration-300">
                    </div>

                    <button type="submit" 
                            class="w-full bg-gradient-to-r from-yellow-400 to-orange-400 text-white py-3 px-6 rounded-xl font-bold hover:from-orange-400 hover:to-yellow-400 transition-all duration-300 shadow-lg transform hover:scale-105">
                        🔑 Change Password
                    </button>
                </form>
            </div>
        </div>

        <!-- Account Stats -->
        <div class="max-w-3xl mx-auto mt-8">
            <div class="bg-gradient-to-br from-white to-orange-50/50 rounded-2xl shadow-xl p-6 border-2 border-orange-100">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
                    <span class="text-3xl mr-3">📊</span> Account Information
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="text-center p-4 bg-white rounded-xl">
                        <div class="text-3xl mb-2">📅</div>
                        <p class="text-sm text-gray-600">Member Since</p>
                        <p class="text-lg font-bold text-gray-800"><?php echo date('M Y', strtotime($user['created_at'])); ?></p>
                    </div>
                    <div class="text-center p-4 bg-white rounded-xl">
                        <div class="text-3xl mb-2">🎓</div>
                        <p class="text-sm text-gray-600">Current Class</p>
                        <p class="text-lg font-bold text-[#f99d27]"><?php echo $user['class'] ? 'Class ' . e($user['class']) : 'Not Set'; ?></p>
                    </div>
                    <div class="text-center p-4 bg-white rounded-xl">
                        <div class="text-3xl mb-2">🏫</div>
                        <p class="text-sm text-gray-600">Board</p>
                        <p class="text-lg font-bold text-gray-800"><?php echo $user['board'] ? e($user['board']) : 'Not Set'; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

