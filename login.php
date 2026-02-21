<?php
// Start session for login functionality
session_start();
$page_title = "Login - Home of Light & Love Foundation";
?>
<?php include 'components/header.php'; ?>
    <style>
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
        }
        .input-field:focus {
            border-color: #700a76;
            box-shadow: 0 0 0 3px rgba(112, 10, 118, 0.1);
        }
        .btn-primary {
            background: #6B2D8B;
        }
        .btn-primary:hover {
            background: #5a256e;
        }
        .link-color {
            color: #700a76;
        }
        .link-color:hover {
            color: #e45f1b;
        }
    </style>
    <main class="font-montserrat min-h-screen bg-purple-50 flex items-center justify-center px-4 py-8">
    <div class="w-full max-w-5xl">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
            
            <!-- Left Side - Beautiful Image -->
            <div class="hidden lg:flex lg:items-center lg:justify-center">
                <div class="relative w-full rounded-2xl overflow-hidden shadow-2xl h-[600px] flex items-center justify-center">
                    <img src="assets/images/WhatsApp Image 2026-02-19 at 16.53.58.jpeg" alt="Home of Light & Love Foundation" class="absolute inset-0 w-full h-full object-cover object-[center_10%]">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>
                    
                    <!-- Overlay Content -->
                    <div class="absolute bottom-0 left-0 right-0 p-8 text-white">
                        <h2 class="text-3xl font-bold mb-2">Restoring Hope Daily</h2>
                        <p class="text-white/90 text-sm">Join us in making a difference in the lives of vulnerable children, widows, and communities across Kenya.</p>
                    </div>
                </div>
            </div>

            <!-- Right Side - Login Form -->
            <div class="w-full">
                <!-- Logo Section -->
        <div class="text-center mb-8">
            <a href="index.php" class="inline-flex items-center space-x-2 hover:opacity-90 transition-opacity">
                <img src="assets/images/Home_of_Light_Love_Foundation_Logo.png" alt="Home of Light & Love Foundation" class="w-16 h-16 object-contain bg-white rounded-full p-2 shadow-lg">
            </a>
            <h1 class="text-2xl font-bold text-dark-purple mt-4">Home of Light & Love</h1>
            <p class="text-orange text-sm font-medium">FOUNDATION</p>
        </div>

        <!-- Login Card -->
        <div class="login-card rounded-2xl shadow-2xl p-8">
            <h2 class="text-2xl font-bold text-charcoal text-center mb-2">Welcome Back</h2>
            <p class="text-gray-500 text-center mb-8">Sign in to continue your journey with us</p>

            <!-- Error Message Display -->
            <?php if (isset($_SESSION['login_error'])): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <p class="text-sm"><?php echo $_SESSION['login_error']; unset($_SESSION['login_error']); ?></p>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form action="handlers/login_handler.php" method="POST" class="space-y-6">
                <div>
                    <label for="email" class="block text-sm font-semibold text-charcoal mb-2">Email Address</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        required
                        class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-dark-purple transition-colors"
                        placeholder="your@email.com"
                        value="<?php echo isset($_SESSION['remember_email']) ? $_SESSION['remember_email'] : ''; unset($_SESSION['remember_email']); ?>"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-charcoal mb-2">Password</label>
                    <div class="relative">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required
                            class="input-field w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:border-dark-purple transition-colors pr-12"
                            placeholder="Enter your password"
                        >
                    <button 
                        type="button" 
                        id="toggle-password"
                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-dark-purple transition-colors"
                    >
                            <svg id="eye-icon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <svg id="eye-off-icon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center">
                        <input 
                            type="checkbox" 
                            name="remember" 
                            class="w-4 h-4 text-dark-purple border-gray-300 rounded focus:ring-dark-purple"
                        >
                        <span class="ml-2 text-sm text-gray-600">Remember me</span>
                    </label>
                    <a href="forgot-password.php" class="text-sm link-color font-medium hover:underline">Forgot Password?</a>
                </div>

                <button 
                    type="submit" 
                    name="login"
                    class="btn-primary w-full text-white font-semibold py-3 px-6 rounded-lg hover:shadow-lg transform hover:-translate-y-0.5 transition-all duration-200"
                >
                    Sign In
                </button>
            </form>

            <!-- Back to Home -->
        <div class="text-center mt-6">
            <a href="index.php" class="text-dark-purple hover:text-orange text-sm font-medium transition-colors inline-flex items-center">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Home
            </a>
        </div>
            </div>
        </div>
    </div>

    <script>
        // Toggle password visibility
        const togglePassword = document.getElementById('toggle-password');
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eye-icon');
        const eyeOffIcon = document.getElementById('eye-off-icon');

        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            eyeIcon.classList.toggle('hidden');
            eyeOffIcon.classList.toggle('hidden');
        });
    </script>
</main>
<?php include 'components/footer.php'; ?>
