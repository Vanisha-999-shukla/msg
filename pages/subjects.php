<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db_mysql.php';

requireLogin();

$userId = $_SESSION['user_id'];
$userClass = $_SESSION['class'] ?? null;

// Fetch subjects from database filtered by user's class (if available)
if ($userClass) {
    $stmt = $pdo->prepare("SELECT * FROM subjects WHERE class = ? ORDER BY name");
    $stmt->execute([$userClass]);
    $subjects = $stmt->fetchAll();
} else {
    // If no class set, show all subjects
    $subjects = $pdo->query("SELECT * FROM subjects ORDER BY CAST(class AS UNSIGNED), name")->fetchAll();
}

// Group subjects by class (only classes that exist in database)
$subjectsByClass = [];
foreach ($subjects as $subject) {
    $class = $subject['class'];
    if (!isset($subjectsByClass[$class])) {
        $subjectsByClass[$class] = [];
    }
    $subjectsByClass[$class][] = $subject;
}

// Subject icons mapping
$subjectIcons = [
    'Mathematics' => '🔢',
    'Science' => '🧪',
    'English' => '📖',
    'Social Studies' => '🌍',
    'Hindi' => '📝',
    'Physics' => '⚛️',
    'Chemistry' => '🧬',
    'Biology' => '🌱',
    'History' => '📜',
    'Geography' => '🗺️',
    'Economics' => '💰',
    'Computer Science' => '💻',
    'default' => '📚'
];

// Class colors for gradient backgrounds
$classColors = [
    '1' => 'from-pink-400 to-rose-400',
    '2' => 'from-blue-400 to-cyan-400',
    '3' => 'from-green-400 to-emerald-400',
    '4' => 'from-yellow-400 to-orange-400',
    '5' => 'from-purple-400 to-pink-400',
    '6' => 'from-indigo-400 to-blue-400',
    '7' => 'from-teal-400 to-green-400',
    '8' => 'from-red-400 to-pink-400',
    '9' => 'from-amber-400 to-yellow-400',
    '10' => 'from-violet-400 to-purple-400',
    '11' => 'from-sky-400 to-blue-400',
    '12' => 'from-emerald-400 to-teal-400'
];

$pageTitle = 'All Subjects';
include __DIR__ . '/../includes/header.php';
?>

<div class="min-h-screen bg-gradient-to-br from-indigo-50 via-purple-50 via-sky-50 to-white">
    <div class="container mx-auto px-4 py-8">
        <!-- Header Section -->
        <div class="text-center mb-12">
            <div class="w-20 h-20 bg-gradient-to-br from-[#f99d27] to-orange-500 rounded-3xl flex items-center justify-center text-5xl mx-auto mb-6 shadow-2xl">
                📚
            </div>
            <h1 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                Explore All <span class="text-[#f99d27]">Subjects</span>
            </h1>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                <?php if ($userClass): ?>
                    Showing subjects for <span class="font-bold text-[#f99d27]">Class <?php echo e($userClass); ?></span>. 
                    <a href="<?php echo url('pages/profile.php'); ?>" class="text-[#f99d27] hover:text-orange-600 font-semibold underline">Change class</a>
                <?php else: ?>
                    Browse through all available subjects organized by class. 
                    <a href="<?php echo url('pages/profile.php'); ?>" class="text-[#f99d27] hover:text-orange-600 font-semibold underline">Set your class</a> to see personalized content.
                <?php endif; ?>
            </p>
        </div>

        <!-- Subjects by Class -->
        <?php if (!empty($subjectsByClass)): ?>
            <?php foreach ($subjectsByClass as $class => $classSubjects): 
                $colorClass = $classColors[$class] ?? 'from-[#f99d27] to-orange-500';
            ?>
                <div class="mb-12">
                    <!-- Class Header -->
                    <div class="bg-gradient-to-r <?php echo $colorClass; ?> text-white rounded-2xl p-6 mb-6 shadow-xl">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center text-4xl">
                                    <?php
                                    $classIcons = ['1️⃣', '2️⃣', '3️⃣', '4️⃣', '5️⃣', '6️⃣', '7️⃣', '8️⃣', '9️⃣', '🔟', '1️⃣1️⃣', '1️⃣2️⃣'];
                                    echo $classIcons[(int)$class - 1] ?? '📚';
                                    ?>
                                </div>
                                <div>
                                    <h2 class="text-3xl font-bold">Class <?php echo e($class); ?></h2>
                                    <p class="text-white/90"><?php echo count($classSubjects); ?> Subject<?php echo count($classSubjects) !== 1 ? 's' : ''; ?> Available</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Subjects Grid -->
                    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-5 md:gap-6">
                        <?php foreach ($classSubjects as $subject): 
                            $icon = $subjectIcons[$subject['name']] ?? $subjectIcons['default'];
                            
                            // Get material count for this subject
                            $materialStmt = $pdo->prepare("SELECT COUNT(*) as count FROM study_materials WHERE subject = ? AND class = ?");
                            $materialStmt->execute([$subject['name'], $subject['class']]);
                            $materialCount = $materialStmt->fetch()['count'] ?? 0;
                            
                            // Get quiz count for this subject
                            $quizStmt = $pdo->prepare("SELECT COUNT(*) as count FROM quiz_meta WHERE subject_id = ?");
                            $quizStmt->execute([$subject['id']]);
                            $quizCount = $quizStmt->fetch()['count'] ?? 0;
                        ?>
                            <a href="<?php echo url('pages/subject.php?id=' . $subject['id']); ?>"
                                class="bg-gradient-to-br from-white to-orange-50/50 rounded-2xl shadow-lg p-6 hover:shadow-2xl transition-all duration-300 border-2 border-orange-100 transform hover:scale-105 group relative overflow-hidden">
                                <div class="absolute top-0 right-0 w-20 h-20 bg-[#f99d27]/5 rounded-full -mr-10 -mt-10 group-hover:scale-150 transition-transform duration-300"></div>
                                <div class="relative z-10">
                                    <div class="w-20 h-20 bg-gradient-to-br from-[#f99d27] to-orange-500 rounded-2xl flex items-center justify-center text-4xl mx-auto mb-4 shadow-lg group-hover:scale-110 transition-transform duration-300">
                                        <?php echo $icon; ?>
                                    </div>
                                    <h3 class="font-bold text-gray-800 mb-3 text-lg text-center"><?php echo e($subject['name']); ?></h3>
                                    
                                    <!-- Stats -->
                                    <div class="flex items-center justify-center gap-4 mb-3">
                                        <div class="flex items-center gap-1 text-sm text-gray-600">
                                            <span class="text-[#f99d27]">📄</span>
                                            <span class="font-semibold"><?php echo $materialCount; ?></span>
                                        </div>
                                        <div class="flex items-center gap-1 text-sm text-gray-600">
                                            <span class="text-[#f99d27]">🧠</span>
                                            <span class="font-semibold"><?php echo $quizCount; ?></span>
                                        </div>
                                    </div>
                                    
                                    <div class="text-center">
                                        <span class="inline-block bg-gradient-to-r from-[#f99d27] to-orange-500 text-white px-4 py-2 rounded-full text-sm font-bold shadow-md">
                                            Explore →
                                        </span>
                                    </div>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <!-- Empty State -->
            <div class="bg-white rounded-2xl shadow-xl p-12 text-center">
                <div class="w-24 h-24 bg-gradient-to-br from-[#f99d27]/20 to-orange-100 rounded-full flex items-center justify-center text-5xl mx-auto mb-6">
                    📚
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-3">No Subjects Available</h3>
                <p class="text-gray-600 mb-6">Subjects will appear here once they are added by the admin.</p>
                <a href="<?php echo url('pages/dashboard.php'); ?>"
                    class="inline-block bg-gradient-to-r from-[#f99d27] to-orange-500 text-white px-8 py-3 rounded-xl font-bold hover:from-orange-500 hover:to-[#f99d27] transition-all duration-300 shadow-lg transform hover:scale-105">
                    ← Back to Dashboard
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

