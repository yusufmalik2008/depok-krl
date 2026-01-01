<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Depok KRL Booking Homepage</title>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script id="tailwind-config">
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              "primary": "#0ea5e9",
              "primary-dark": "#0284c7",
              "secondary": "#6366f1",
              "background-light": "#f8fafc",
              "background-dark": "#0f172a",
              "surface-light": "#ffffff",
              "surface-dark": "#1e293b",
            },
            fontFamily: {
              "display": ["Plus Jakarta Sans", "sans-serif"]
            },
            borderRadius: {
                "xl": "1rem",
                "2xl": "1.5rem",
                "3xl": "2rem",
            },
            boxShadow: {
                "soft": "0 4px 20px -2px rgba(0, 0, 0, 0.05)",
                "glow": "0 0 20px -5px rgba(14, 165, 233, 0.5)",
                "card": "0 0 0 1px rgba(0,0,0,0.03), 0 2px 8px rgba(0,0,0,0.04)",
                "card-hover": "0 0 0 1px rgba(0,0,0,0.03), 0 12px 24px -4px rgba(0,0,0,0.08)",
            }
          },
        },
      }
    </script>
    <style>
        body { font-family: "Plus Jakarta Sans", sans-serif; }
        .material-symbols-outlined { font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24; }
        input[type="date"]::-webkit-calendar-picker-indicator {
            background: transparent; color: transparent; cursor: pointer; height: auto; position: absolute; width: auto;
        }
        html { scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-white flex flex-col min-h-screen overflow-x-hidden antialiased selection:bg-primary selection:text-white">

<!-- Header -->
<header class="fixed top-0 z-50 w-full transition-all duration-300 bg-white/80 dark:bg-background-dark/80 backdrop-blur-lg border-b border-slate-200/50 dark:border-slate-800/50">
    <div class="max-w-7xl mx-auto px-4 md:px-8">
        <div class="flex items-center justify-between h-20">
            <div class="flex items-center gap-3">
                <div class="size-10 flex items-center justify-center bg-gradient-to-br from-primary to-secondary text-white rounded-xl shadow-lg shadow-primary/20">
                    <span class="material-symbols-outlined">train</span>
                </div>
                <h1 class="text-xl font-bold tracking-tight text-slate-900 dark:text-white">Depok<span class="text-primary">KRL</span></h1>
            </div>
            <nav class="hidden md:flex items-center gap-8">
                <a class="text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-primary transition-colors" href="<?= BASE_URL ?>">Home</a>
                <a class="text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-primary transition-colors" href="<?= BASE_URL ?>booking/search">Schedule</a>
                <a class="text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-primary transition-colors" href="<?= BASE_URL ?>booking/mybookings">My Bookings</a>
                <a class="text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-primary transition-colors" href="<?= BASE_URL ?>help">Help</a>
            </nav>
            <div class="hidden md:flex items-center gap-3">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-300">
                        Hello, <?= htmlspecialchars($_SESSION['full_name']) ?>
                    </span>
                    <a href="<?= BASE_URL ?>auth/logout" class="px-5 py-2.5 text-sm font-bold text-white bg-primary hover:bg-primary-dark rounded-xl shadow-lg transition-all">
                        Logout
                    </a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>auth/login" class="px-5 py-2.5 text-sm font-bold text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 rounded-xl transition-colors">
                        Login
                    </a>
                    <a href="<?= BASE_URL ?>auth/register" class="px-5 py-2.5 text-sm font-bold text-white bg-slate-900 dark:bg-primary hover:bg-slate-800 dark:hover:bg-primary-dark rounded-xl shadow-lg transition-all hover:-translate-y-0.5">
                        Sign Up
                    </a>
                <?php endif; ?>
            </div>
            <button class="md:hidden p-2 text-slate-600 dark:text-slate-300">
                <span class="material-symbols-outlined">menu</span>
            </button>
        </div>
    </div>
</header>

<!-- Main Hero Section -->
<main class="flex-grow">
    <section class="relative pt-32 pb-20 md:pt-48 md:pb-32 px-4 overflow-hidden">
        <div class="absolute inset-0 z-0">
            <div class="absolute inset-0 bg-slate-900/40 mix-blend-multiply z-10"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-slate-900/20 to-slate-900/10 z-10"></div>
            <img alt="Depok Train Station" class="w-full h-full object-cover object-center scale-105" 
                 src="https://lh3.googleusercontent.com/aida-public/AB6AXuBNU1j3bRZScX3LGvmn7Vu0LwWGndPE7syPbdC3hYstis6RAJVuMExUdYVP5YGJf81dinxCmKdYHI29K5-Hk95QDrri587Xc6eK7Vh5miUrFTFxvT-vB232omcDalK3FEQyOBilw16A1VAw9NhOCxiJdChpFWOIjq1rFumbtXuTHy7t_5ckDX4EFCvzx16DRDWPVwFSkFSUnFOIS0r6EVX8_pB--OSDzYbK6f52lrkxUpfY7rOWoZ3-xBzT-6rEUZQ2zn_SpgaOTWBn"/>
        </div>

        <div class="relative z-20 max-w-7xl mx-auto flex flex-col items-center text-center">
            <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/20 text-white text-xs font-bold tracking-wide uppercase mb-6">
                <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                Instant Booking Available
            </div>

            <h1 class="text-4xl md:text-6xl lg:text-7xl font-extrabold text-white tracking-tight mb-6 drop-shadow-lg leading-[1.1]">
                Your Journey Starts <br class="hidden md:block"/>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-200 via-white to-sky-200">From Depok</span>
            </h1>

            <p class="text-lg md:text-xl text-slate-200 max-w-2xl mb-12 font-medium leading-relaxed drop-shadow-md">
                Experience the most convenient way to book KRL tickets. Skip the lines, secure your seat, and travel with peace of mind.
            </p>

            <!-- Quick Search Form (Directs to Search Page) -->
            <div class="w-full max-w-5xl bg-white dark:bg-surface-dark rounded-3xl p-4 md:p-6 shadow-2xl border border-white/20 backdrop-blur-sm">
                <div class="text-center mb-6">
                    <h3 class="text-2xl font-bold text-slate-900 dark:text-white">Ready to travel?</h3>
                    <p class="text-slate-600 dark:text-slate-400 mt-2">Search available trains instantly</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="<?= BASE_URL ?>booking/search" class="w-full sm:w-auto">
                        <button class="w-full h-full min-h-[64px] bg-primary hover:bg-primary-dark text-white font-bold text-lg rounded-2xl shadow-lg shadow-primary/30 flex items-center justify-center gap-2 transition-all active:scale-95 hover:-translate-y-0.5">
                            <span class="material-symbols-outlined">search</span>
                            Search Tickets Now
                        </button>
                    </a>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="<?= BASE_URL ?>booking/mybookings" class="w-full sm:w-auto">
                            <button class="w-full h-full min-h-[64px] bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 dark:hover:bg-slate-600 text-white font-bold text-lg rounded-2xl shadow-lg flex items-center justify-center gap-2 transition-all">
                                <span class="material-symbols-outlined">ticket</span>
                                View My Bookings
                            </button>
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap justify-center gap-4 text-sm text-slate-300">
                <span class="opacity-70">Popular routes:</span>
                <a class="hover:text-white underline decoration-slate-500 underline-offset-4 hover:decoration-white transition-all" href="<?= BASE_URL ?>booking/search">Jakarta Kota</a>
                <a class="hover:text-white underline decoration-slate-500 underline-offset-4 hover:decoration-white transition-all" href="<?= BASE_URL ?>booking/search">Sudirman</a>
                <a class="hover:text-white underline decoration-slate-500 underline-offset-4 hover:decoration-white transition-all" href="<?= BASE_URL ?>booking/search">Bogor</a>
            </div>
        </div>
    </section>

   
<section class="py-24 bg-background-light dark:bg-background-dark relative">
<div class="max-w-7xl mx-auto px-4 md:px-8">
<div class="text-center max-w-3xl mx-auto mb-16">
<h2 class="text-3xl md:text-4xl font-extrabold text-slate-900 dark:text-white mb-4">Why Travel With Us?</h2>
<p class="text-slate-600 dark:text-slate-400 text-lg">We've optimized every step of your daily commute to ensure a seamless experience from booking to boarding.</p>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-8">
<div class="group bg-white dark:bg-surface-dark p-8 rounded-3xl shadow-card hover:shadow-card-hover transition-all duration-300 border border-slate-100 dark:border-slate-800 relative overflow-hidden">
<div class="absolute top-0 right-0 w-32 h-32 bg-sky-50 dark:bg-sky-900/10 rounded-bl-[100px] -mr-8 -mt-8 transition-transform group-hover:scale-110 duration-500"></div>
<div class="relative z-10">
<div class="w-14 h-14 rounded-2xl bg-sky-100 dark:bg-sky-900/30 text-primary flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-colors duration-300">
<span class="material-symbols-outlined text-3xl">bolt</span>
</div>
<h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Instant Booking</h3>
<p class="text-slate-500 dark:text-slate-400 leading-relaxed">Book your tickets in seconds. Our streamlined interface remembers your preferences for one-tap rebooking.</p>
</div>
</div>
<div class="group bg-white dark:bg-surface-dark p-8 rounded-3xl shadow-card hover:shadow-card-hover transition-all duration-300 border border-slate-100 dark:border-slate-800 relative overflow-hidden">
<div class="absolute top-0 right-0 w-32 h-32 bg-indigo-50 dark:bg-indigo-900/10 rounded-bl-[100px] -mr-8 -mt-8 transition-transform group-hover:scale-110 duration-500"></div>
<div class="relative z-10">
<div class="w-14 h-14 rounded-2xl bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 flex items-center justify-center mb-6 group-hover:bg-indigo-600 group-hover:text-white transition-colors duration-300">
<span class="material-symbols-outlined text-3xl">qr_code_2</span>
</div>
<h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Paperless Boarding</h3>
<p class="text-slate-500 dark:text-slate-400 leading-relaxed">No printing required. Simply scan your unique QR code at the automated gates and walk through.</p>
</div>
</div>
<div class="group bg-white dark:bg-surface-dark p-8 rounded-3xl shadow-card hover:shadow-card-hover transition-all duration-300 border border-slate-100 dark:border-slate-800 relative overflow-hidden">
<div class="absolute top-0 right-0 w-32 h-32 bg-emerald-50 dark:bg-emerald-900/10 rounded-bl-[100px] -mr-8 -mt-8 transition-transform group-hover:scale-110 duration-500"></div>
<div class="relative z-10">
<div class="w-14 h-14 rounded-2xl bg-emerald-100 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400 flex items-center justify-center mb-6 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
<span class="material-symbols-outlined text-3xl">shield</span>
</div>
<h3 class="text-xl font-bold text-slate-900 dark:text-white mb-3">Secure Payments</h3>
<p class="text-slate-500 dark:text-slate-400 leading-relaxed">We use top-tier encryption to ensure your payment details are safe. Multiple payment methods supported.</p>
</div>
</div>
</div>
</div>
</section>

    <!-- Popular Destinations & Footer (kept from your design) -->
    <!-- You can keep the rest of your beautiful sections here if you want -->

<section class="py-20 bg-white dark:bg-slate-900">
<div class="max-w-7xl mx-auto px-4 md:px-8">
<div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-4">
<div>
<span class="text-primary font-bold text-sm tracking-wider uppercase mb-2 block">Explore</span>
<h3 class="text-3xl font-extrabold text-slate-900 dark:text-white">Popular Destinations</h3>
</div>
<a class="group flex items-center gap-2 text-slate-600 dark:text-slate-300 hover:text-primary dark:hover:text-primary font-semibold transition-colors" href="#">
                    View all routes 
                    <span class="material-symbols-outlined transition-transform group-hover:translate-x-1">arrow_forward</span>
</a>
</div>
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
<a class="group relative h-[400px] rounded-3xl overflow-hidden cursor-pointer" href="#">
<div class="absolute inset-0 bg-slate-900/20 group-hover:bg-slate-900/10 transition-colors z-10"></div>
<img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" data-alt="Jakarta city skyline" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAlO4THky5qgkM3QlSkwVZn2zNxBQjctLPN_fnUROcAtHzqlyb9_8Rh2cQQ0yGJcTwOy_C1eQtMdtAP4RGi3Tvdy4xVuHspuZ-6zUMceg8_9cxSAhCATREimloQh-FMYQFFARkkd4I8n7l7jdSHaoNwmgcgY-Sf64zaSHmpWiApR-z6Go2xp1rfjsh4lOT4-i1oOskX-UjcxwTdZ6IlWDL8ZLlOr26AOrp0c8A98pgVzezEyMDZ5zYpGsErzAi9G0hNgDtUaMtQEwOi"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent z-20 flex flex-col justify-end p-8">
<span class="inline-block px-3 py-1 bg-white/20 backdrop-blur-md rounded-lg text-white text-xs font-bold mb-3 w-max">City Center</span>
<h4 class="text-white font-bold text-2xl mb-1">Jakarta Kota</h4>
<div class="h-0 overflow-hidden group-hover:h-8 transition-all duration-300 ease-out">
<p class="text-slate-200 text-sm mt-2 flex items-center gap-1">Check schedule <span class="material-symbols-outlined text-sm">arrow_right_alt</span></p>
</div>
</div>
</a>
<a class="group relative h-[400px] rounded-3xl overflow-hidden cursor-pointer" href="#">
<div class="absolute inset-0 bg-slate-900/20 group-hover:bg-slate-900/10 transition-colors z-10"></div>
<img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" data-alt="Bogor botanical gardens" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAr06XfOVUxvKs94m8qOjggzgc1TloRPSm_-mUmNwSaXef4jWH_cAhsEi835K_bab3f4R6kSl-J-h8wg7LcdZ-_ZigihdNjZAAKwOA_2MQhER323XQ5-agiAKHJvthL745X2ZxJmdehWow3mYuXYILHVi7zOZiavIi_1Nf63_OG0E-ikfTRc-JGKFL2RURFCo9VS3ZhRCXtw0LBiJilxBEtLF-ODGVrEpmK9FM_uA7WVjOZvQGK18S8nYyQtMyRb-mCeEQEZGFzMwoB"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent z-20 flex flex-col justify-end p-8">
<span class="inline-block px-3 py-1 bg-white/20 backdrop-blur-md rounded-lg text-white text-xs font-bold mb-3 w-max">Nature &amp; Leisure</span>
<h4 class="text-white font-bold text-2xl mb-1">Bogor</h4>
<div class="h-0 overflow-hidden group-hover:h-8 transition-all duration-300 ease-out">
<p class="text-slate-200 text-sm mt-2 flex items-center gap-1">Check schedule <span class="material-symbols-outlined text-sm">arrow_right_alt</span></p>
</div>
</div>
</a>
<a class="group relative h-[400px] rounded-3xl overflow-hidden cursor-pointer" href="#">
<div class="absolute inset-0 bg-slate-900/20 group-hover:bg-slate-900/10 transition-colors z-10"></div>
<img class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110" data-alt="Sudirman street view" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAdK6TbIhcWP-o4zOs5VpoR0KYRq9fVhb0CIeXSsBPDU8wl1Xb5onD3kcEcCpoS10Qqq6CkVKNUTQGWq4xlaQQ1VFD45p7qj4XGiiO0ZQEfO2Pw6h-xwBvVI74-ICqfoRxULZeSrOudIgj7rQsylVdZgkdHYlUaLw3o_jRj86vMML0i4wWwtKyDjfuBe3O7kCYaMzj3DoBIDfNktB8HsvRuoAh27pK4rj5y4KkkSagsr3e5utbH5WAU7T8SRCIIU-h0FgbpqZLwNppY"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent z-20 flex flex-col justify-end p-8">
<span class="inline-block px-3 py-1 bg-white/20 backdrop-blur-md rounded-lg text-white text-xs font-bold mb-3 w-max">Business District</span>
<h4 class="text-white font-bold text-2xl mb-1">Sudirman</h4>
<div class="h-0 overflow-hidden group-hover:h-8 transition-all duration-300 ease-out">
<p class="text-slate-200 text-sm mt-2 flex items-center gap-1">Check schedule <span class="material-symbols-outlined text-sm">arrow_right_alt</span></p>
</div>
</div>
</a>
</div>
</div>
</section>
</main>
<footer class="bg-white dark:bg-background-dark border-t border-slate-100 dark:border-slate-800 pt-16 pb-12">
<div class="max-w-7xl mx-auto px-4 md:px-8">
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16">
<div class="lg:col-span-1">
<div class="flex items-center gap-3 mb-6">
<div class="size-8 flex items-center justify-center bg-primary text-white rounded-lg shadow-sm">
<span class="material-symbols-outlined text-xl">train</span>
</div>
<span class="text-xl font-bold text-slate-900 dark:text-white">Depok KRL</span>
</div>
<p class="text-slate-500 dark:text-slate-400 text-sm leading-relaxed mb-6">
                    Your reliable partner for daily commuting. Making train travel from Depok easier, faster, and more comfortable since 2023.
                </p>
<div class="flex gap-4">
<a class="w-10 h-10 flex items-center justify-center rounded-full bg-slate-50 dark:bg-slate-800 text-slate-400 hover:text-white hover:bg-primary transition-all duration-300" href="#">
<span class="material-symbols-outlined text-lg">public</span>
</a>
<a class="w-10 h-10 flex items-center justify-center rounded-full bg-slate-50 dark:bg-slate-800 text-slate-400 hover:text-white hover:bg-primary transition-all duration-300" href="#">
<span class="material-symbols-outlined text-lg">mail</span>
</a>
</div>
</div>
<div>
<h4 class="font-bold text-slate-900 dark:text-white mb-6">Company</h4>
<ul class="space-y-4">
<li><a class="text-slate-500 dark:text-slate-400 hover:text-primary text-sm transition-colors" href="#">About Us</a></li>
<li><a class="text-slate-500 dark:text-slate-400 hover:text-primary text-sm transition-colors" href="#">Careers</a></li>
<li><a class="text-slate-500 dark:text-slate-400 hover:text-primary text-sm transition-colors" href="#">Press</a></li>
<li><a class="text-slate-500 dark:text-slate-400 hover:text-primary text-sm transition-colors" href="#">Partners</a></li>
</ul>
</div>
<div>
<h4 class="font-bold text-slate-900 dark:text-white mb-6">Support</h4>
<ul class="space-y-4">
<li><a class="text-slate-500 dark:text-slate-400 hover:text-primary text-sm transition-colors" href="#">Help Center</a></li>
<li><a class="text-slate-500 dark:text-slate-400 hover:text-primary text-sm transition-colors" href="#">Terms of Service</a></li>
<li><a class="text-slate-500 dark:text-slate-400 hover:text-primary text-sm transition-colors" href="#">Privacy Policy</a></li>
<li><a class="text-slate-500 dark:text-slate-400 hover:text-primary text-sm transition-colors" href="#">Status</a></li>
</ul>
</div>
<div>
<h4 class="font-bold text-slate-900 dark:text-white mb-6">Stations</h4>
<ul class="space-y-4">
<li><a class="text-slate-500 dark:text-slate-400 hover:text-primary text-sm transition-colors" href="#">Depok Baru (DPB)</a></li>
<li><a class="text-slate-500 dark:text-slate-400 hover:text-primary text-sm transition-colors" href="#">Jakarta Kota (JAKK)</a></li>
<li><a class="text-slate-500 dark:text-slate-400 hover:text-primary text-sm transition-colors" href="#">Bogor (BOO)</a></li>
<li><a class="text-slate-500 dark:text-slate-400 hover:text-primary text-sm transition-colors" href="#">Citayam (CTA)</a></li>
</ul>
</div>
</div>
<div class="pt-8 border-t border-slate-100 dark:border-slate-800 flex flex-col md:flex-row justify-between items-center gap-4">
<p class="text-sm text-slate-400">© 2023 Depok KRL Booking. All rights reserved.</p>
<div class="flex gap-6">
<a class="text-sm text-slate-400 hover:text-primary transition-colors" href="#">Privacy</a>
<a class="text-sm text-slate-400 hover:text-primary transition-colors" href="#">Cookies</a>
<a class="text-sm text-slate-400 hover:text-primary transition-colors" href="#">Terms</a>
</div>
</div>
</div>
</footer>

</body>
</html>