    </main>
    <footer class="bg-gradient-to-r from-gray-800 to-gray-900 text-white mt-12 py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <!-- About Section -->
                <div>
                    <h3 class="text-2xl font-bold mb-4 flex items-center">
                        <span class="text-3xl mr-2">🎓</span>
                        CBSE Learner
                    </h3>
                    <p class="text-gray-300 leading-relaxed">
                        Your trusted companion for CBSE education from Class 1 to 12. Learn, practice, and excel!
                    </p>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="text-xl font-bold mb-4 text-[#f99d27]">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="<?php echo url(); ?>" class="text-gray-300 hover:text-[#f99d27] transition-colors">Home</a></li>
                        <li><a href="<?php echo url('pages/dashboard.php'); ?>" class="text-gray-300 hover:text-[#f99d27] transition-colors">Subjects</a></li>
                        <li><a href="<?php echo url('pages/dashboard.php'); ?>" class="text-gray-300 hover:text-[#f99d27] transition-colors">Quizzes</a></li>
                        <li><a href="<?php echo url('pages/dashboard.php'); ?>" class="text-gray-300 hover:text-[#f99d27] transition-colors">Dashboard</a></li>
                        <li><a href="<?php echo url('pages/login.php'); ?>" class="text-gray-300 hover:text-[#f99d27] transition-colors flex items-center"><span class="mr-2">⚙️</span> Admin Login</a></li>
                    </ul>
                </div>
                
                <!-- Legal -->
                <div>
                    <h4 class="text-xl font-bold mb-4 text-[#f99d27]">Legal</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-300 hover:text-[#f99d27] transition-colors">About Us</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-[#f99d27] transition-colors">Privacy Policy</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-[#f99d27] transition-colors">Terms of Service</a></li>
                        <li><a href="#" class="text-gray-300 hover:text-[#f99d27] transition-colors">Contact</a></li>
                    </ul>
                </div>
                
                <!-- Social Media -->
                <div>
                    <h4 class="text-xl font-bold mb-4 text-[#f99d27]">Follow Us</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-[#f99d27] rounded-full flex items-center justify-center hover:bg-orange-400 transition-colors text-xl">
                            📘
                        </a>
                        <a href="#" class="w-10 h-10 bg-[#f99d27] rounded-full flex items-center justify-center hover:bg-orange-400 transition-colors text-xl">
                            🐦
                        </a>
                        <a href="#" class="w-10 h-10 bg-[#f99d27] rounded-full flex items-center justify-center hover:bg-orange-400 transition-colors text-xl">
                            📷
                        </a>
                        <a href="#" class="w-10 h-10 bg-[#f99d27] rounded-full flex items-center justify-center hover:bg-orange-400 transition-colors text-xl">
                            ▶️
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-700 pt-6 text-center">
                <p class="text-gray-400">
                    &copy; <?php echo date('Y'); ?> CBSE Educational Portal. All rights reserved. Made with ❤️ for students.
                </p>
            </div>
        </div>
    </footer>
    
    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }
    </script>
</body>
</html>

