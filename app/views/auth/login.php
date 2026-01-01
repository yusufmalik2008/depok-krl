<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>KRL Login - Depok Commuter</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <style type="text/tailwindcss">
        :root {
            --primary-color: #0F766E;
            --primary-hover: #0D9488;
            --accent-color: #F0FDFA;
            --text-dark: #111827;
            --text-light: #6B7280;
        }
        body {
            font-family: 'Inter', sans-serif;
        }
        .pattern-dots {
            background-image: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 20px 20px;
        }
        .animate-blob {
            animation: blob 7s infinite;
        }
        .animation-delay-2000 {
            animation-delay: 2s;
        }
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center">

    <div class="w-full flex flex-col lg:flex-row max-w-7xl mx-auto shadow-2xl rounded-2xl overflow-hidden">

        <!-- Left Side: Promo (Hidden on Mobile, Left on Desktop) -->
        <div class="hidden lg:flex lg:w-1/2 relative bg-[var(--primary-color)] items-center justify-center overflow-hidden">
            <div class="absolute inset-0 opacity-10 pattern-dots"></div>
            <img alt="Train Station Background" 
                 class="absolute inset-0 w-full h-full object-cover mix-blend-overlay opacity-40" 
                 src="https://lh3.googleusercontent.com/aida-public/AB6AXuCWrrjxCuMhB5ax4cqE6qVtORD_mADw9fDJQ4VopyANw4J03mW8m_pzMC8fD5hQtOlTsFrhGGv635nOBKtgliw1Pln7O8iVEmA4VmpB51P3ilBgc8zTxig-RdRiepHLWACq_scZl9--DkelOsme3DfNcE4yT0cQt4fG8P_ZALJ7V0dkRzJCmYwCquj02OUC7mVQRssHqSCm1ybdGWmO1JIStyqN4RyznZ_KQF5cgPoe0z7s5xQA82HAlhsSCZcMaC2pjRrF4BnBVM8P"/>

            <div class="relative z-10 text-white p-12 max-w-lg">
                <div class="mb-8">
                    <span class="material-symbols-outlined text-6xl mb-4 block">train</span>
                    <h1 class="text-5xl font-bold mb-4 tracking-tight">Depok KRL Connect</h1>
                    <p class="text-teal-100 text-lg leading-relaxed">
                        Your gateway to seamless commuting. Book tickets, check schedules, and travel comfortably from Depok to anywhere in the city.
                    </p>
                </div>
                <div class="flex gap-4 mt-12">
                    <div class="bg-white/10 backdrop-blur-sm p-4 rounded-lg border border-white/20 flex-1">
                        <div class="text-3xl font-bold mb-1">50+</div>
                        <div class="text-sm text-teal-100">Daily Routes</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur-sm p-4 rounded-lg border border-white/20 flex-1">
                        <div class="text-3xl font-bold mb-1">24/7</div>
                        <div class="text-sm text-teal-100">Support</div>
                    </div>
                </div>
            </div>

            <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-teal-500 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob"></div>
            <div class="absolute -top-24 -right-24 w-64 h-64 bg-teal-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-2000"></div>
        </div>

        <!-- Right Side: Login Form (Full Width on Mobile, Right on Desktop) -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 lg:p-16 bg-white">
            <div class="w-full max-w-md space-y-8">

                <!-- Mobile Logo (Only shown on small screens) -->
                <div class="lg:hidden flex justify-center mb-8">
                    <div class="w-12 h-12 bg-[var(--primary-color)] rounded-lg flex items-center justify-center text-white">
                        <span class="material-symbols-outlined text-3xl">train</span>
                    </div>
                </div>

                <div class="text-center lg:text-left">
                    <h2 class="text-3xl font-bold text-[var(--text-dark)]">Welcome back</h2>
                    <p class="mt-2 text-[var(--text-light)]">Please enter your details to sign in.</p>
                </div>

                <!-- Error Message -->
                <?php if (!empty($error)): ?>
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <!-- Login Form -->
                <form method="POST" class="mt-8 space-y-6">
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700" for="username">Username</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="material-symbols-outlined text-gray-400 text-xl">person</span>
                                </div>
                                <input type="text" name="username" id="username" required
                                       class="block w-full pl-10 pr-3 py-3 border-gray-300 rounded-lg focus:ring-[var(--primary-color)] focus:border-[var(--primary-color)] sm:text-sm placeholder-gray-400"
                                       placeholder="Your username">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700" for="password">Password</label>
                            <div class="mt-1 relative rounded-md shadow-sm">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="material-symbols-outlined text-gray-400 text-xl">lock</span>
                                </div>
                                <input type="password" name="password" id="password" required
                                       class="block w-full pl-10 pr-3 py-3 border-gray-300 rounded-lg focus:ring-[var(--primary-color)] focus:border-[var(--primary-color)] sm:text-sm placeholder-gray-400"
                                       placeholder="••••••••">
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <input id="remember-me" name="remember-me" type="checkbox"
                                   class="h-4 w-4 text-[var(--primary-color)] focus:ring-[var(--primary-color)] border-gray-300 rounded cursor-pointer">
                            <label for="remember-me" class="ml-2 block text-sm text-gray-900 cursor-pointer">
                                Remember for 30 days
                            </label>
                        </div>
                        <a href="#" class="text-sm font-medium text-[var(--primary-color)] hover:text-[var(--primary-hover)]">
                            Forgot password?
                        </a>
                    </div>

                    <button type="submit"
                            class="group relative w-full flex justify-center py-3 px-4 border border-transparent text-sm font-semibold rounded-lg text-white bg-[var(--primary-color)] hover:bg-[var(--primary-hover)] shadow-lg shadow-teal-500/30 transition-all hover:-translate-y-0.5">
                        <span class="absolute left-0 inset-y-0 flex items-center pl-3">
                            <span class="material-symbols-outlined text-teal-300 group-hover:text-teal-200">login</span>
                        </span>
                        Sign in
                    </button>

                    <div class="relative">
                        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-200"></div></div>
                        <div class="relative flex justify-center text-sm"><span class="px-2 bg-white text-gray-500">Or continue with</span></div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" class="w-full inline-flex justify-center py-2.5 px-4 border border-gray-300 rounded-lg bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12.48 10.92v3.28h7.84c-.24 1.84-.853 3.187-1.787 4.133-1.147 1.147-2.933 2.4-6.053 2.4-4.827 0-8.6-3.893-8.6-8.72s3.773-8.72 8.6-8.72c2.6 0 4.507 1.027 5.907 2.347l2.307-2.307C18.747 1.44 16.133 0 12.48 0 5.867 0 .307 5.387.307 12s5.56 12 12.173 12c3.573 0 6.267-1.173 8.373-3.36 2.16-2.16 2.84-5.213 2.84-7.667 0-.76-.053-1.467-.173-2.053H12.48z"/></svg>
                            <span class="ml-2">Google</span>
                        </button>
                        <button type="button" class="w-full inline-flex justify-center py-2.5 px-4 border border-gray-300 rounded-lg bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84"/></svg>
                            <span class="ml-2">Twitter</span>
                        </button>
                    </div>
                </form>

                <div class="mt-8 text-center">
                    <p class="text-sm text-gray-600">
                        Don't have an account?
                        <a href="<?= BASE_URL ?>auth/register" class="font-semibold text-[var(--primary-color)] hover:text-[var(--primary-hover)]">
                            Register for free
                        </a>
                    </p>
                    <div class="mt-8 pt-6 border-t border-gray-100 flex justify-center gap-6 text-xs text-gray-400">
                        <a href="#" class="hover:text-gray-600">Privacy Policy</a>
                        <a href="#" class="hover:text-gray-600">Terms of Service</a>
                        <a href="#" class="hover:text-gray-600">Help Center</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>