<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>User Registration - Depok KRL</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <style type="text/tailwindcss">
        :root {
            --primary-color: #0d9488;
            --primary-hover: #0f766e;
            --bg-light: #f0fdfa;
            --text-dark: #134e4a;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-light);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6 bg-[var(--bg-light)]">

    <div class="w-full max-w-6xl grid grid-cols-1 lg:grid-cols-2 gap-12 items-center bg-white rounded-3xl shadow-[0_20px_60px_-15px_rgba(0,0,0,0.1)] overflow-hidden min-h-[700px]">

        <!-- Left Side: Promo (Hidden on Mobile) -->
        <div class="hidden lg:flex flex-col justify-between h-full bg-gradient-to-br from-[var(--primary-color)] to-[var(--text-dark)] p-12 text-white relative">
            <div class="absolute inset-0 opacity-10 bg-[url('https://images.unsplash.com/photo-1515165592879-1849288ca641?q=80&w=2070&auto=format&fit=crop')] bg-cover bg-center mix-blend-overlay"></div>

            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-8">
                    <span class="material-symbols-outlined text-4xl">train</span>
                    <h1 class="text-2xl font-bold tracking-tight">DepokLink</h1>
                </div>
                <h2 class="text-4xl font-bold leading-tight mb-6">Your daily commute,<br/>reimagined.</h2>
                <p class="text-teal-100 text-lg max-w-md">
                    Join thousands of commuters who skip the queue and travel smarter from Depok to Jakarta and beyond.
                </p>
            </div>

            <div class="relative z-10 flex gap-4 mt-auto">
                <div class="bg-white/10 backdrop-blur-sm p-4 rounded-2xl border border-white/20 w-40">
                    <span class="material-symbols-outlined text-3xl mb-2 text-teal-200 block">schedule</span>
                    <p class="text-sm font-medium">Real-time Schedules</p>
                </div>
                <div class="bg-white/10 backdrop-blur-sm p-4 rounded-2xl border border-white/20 w-40">
                    <span class="material-symbols-outlined text-3xl mb-2 text-teal-200 block">qr_code_scanner</span>
                    <p class="text-sm font-medium">Ticketless Entry</p>
                </div>
            </div>
        </div>

        <!-- Right Side: Registration Form -->
        <div class="p-8 lg:p-16 w-full max-w-xl mx-auto flex flex-col justify-center h-full">
            <div class="mb-10">
                <h2 class="text-3xl font-bold text-slate-900 mb-2">Create an account</h2>
                <p class="text-slate-500">Start your journey with DepokLink today.</p>
            </div>

            <!-- Error Message -->
            <?php if (!empty($error)): ?>
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm mb-6">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <!-- Registration Form -->
            <form method="POST" class="space-y-5">
                <!-- Full Name -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5" for="full_name">Full Name</label>
                    <div class="relative">
                        <input type="text" 
                               name="full_name" 
                               id="full_name"
                               class="w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] focus:border-transparent outline-none transition-all placeholder:text-slate-400 text-slate-900 font-medium hover:bg-white hover:border-slate-300"
                               placeholder="e.g. Budi Santoso"
                               required>
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">person</span>
                    </div>
                </div>

                <!-- Username -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5" for="username">Username</label>
                    <div class="relative">
                        <input type="text" 
                               name="username" 
                               id="username"
                               class="w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] focus:border-transparent outline-none transition-all placeholder:text-slate-400 text-slate-900 font-medium hover:bg-white hover:border-slate-300"
                               placeholder="Choose a unique username"
                               required>
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">alternate_email</span>
                    </div>
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5" for="email">Email Address</label>
                    <div class="relative">
                        <input type="email" 
                               name="email" 
                               id="email"
                               class="w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] focus:border-transparent outline-none transition-all placeholder:text-slate-400 text-slate-900 font-medium hover:bg-white hover:border-slate-300"
                               placeholder="you@example.com"
                               required>
                        <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">mail</span>
                    </div>
                </div>

                <!-- Password & Confirm -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5" for="password">Password</label>
                        <div class="relative">
                            <input type="password" 
                                   name="password" 
                                   id="password"
                                   class="w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] focus:border-transparent outline-none transition-all placeholder:text-slate-400 text-slate-900 font-medium hover:bg-white hover:border-slate-300"
                                   placeholder="••••••••"
                                   required>
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">lock</span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5" for="confirm_password">Confirm Password</label>
                        <div class="relative">
                            <input type="password" 
                                   name="confirm_password" 
                                   id="confirm_password"
                                   class="w-full pl-11 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-[var(--primary-color)] focus:border-transparent outline-none transition-all placeholder:text-slate-400 text-slate-900 font-medium hover:bg-white hover:border-slate-300"
                                   placeholder="••••••••"
                                   required>
                            <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">lock_reset</span>
                        </div>
                    </div>
                </div>

                <!-- Terms Checkbox -->
                <div class="flex items-start gap-3 mt-6">
                    <div class="flex items-center h-5">
                        <input id="terms" name="terms" type="checkbox"
                               class="h-5 w-5 rounded border-slate-300 text-[var(--primary-color)] focus:ring-[var(--primary-color)] focus:ring-offset-0 cursor-pointer">
                    </div>
                    <div class="text-sm">
                        <label class="font-medium text-slate-600" for="terms">
                            I agree to the 
                            <a class="text-[var(--primary-color)] hover:underline" href="#">Terms of Service</a> 
                            and 
                            <a class="text-[var(--primary-color)] hover:underline" href="#">Privacy Policy</a>
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit"
                        class="w-full mt-6 bg-[var(--primary-color)] hover:bg-[var(--primary-hover)] text-white font-bold py-4 rounded-xl shadow-lg shadow-teal-500/30 transition-all active:scale-[0.99] flex justify-center items-center gap-2 text-lg">
                    Create Account
                    <span class="material-symbols-outlined text-xl">arrow_forward</span>
                </button>

                <!-- Login Link -->
                <div class="text-center mt-6">
                    <p class="text-slate-500 font-medium">
                        Already have an account?
                        <a href="<?= BASE_URL ?>auth/login" 
                           class="text-[var(--primary-color)] font-bold hover:text-[var(--primary-hover)] transition-colors inline-flex items-center gap-1 group">
                            Log in
                            <span class="material-symbols-outlined text-lg transition-transform group-hover:translate-x-1">chevron_right</span>
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>

</body>
</html>