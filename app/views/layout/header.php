<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Depok KRL Booking</title>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
      tailwind.config = {
        darkMode: "class",
        theme: {
          extend: {
            colors: {
              primary: "#0ea5e9",
              "primary-dark": "#0284c7",
              secondary: "#6366f1",
              "background-light": "#f8fafc",
              "background-dark": "#0f172a",
              "surface-light": "#ffffff",
              "surface-dark": "#1e293b",
            },
            fontFamily: { display: ["Plus Jakarta Sans", "sans-serif"] },
            borderRadius: { xl: "1rem", "2xl": "1.5rem", "3xl": "2rem" },
            boxShadow: {
              soft: "0 4px 20px -2px rgba(0, 0, 0, 0.05)",
              glow: "0 0 20px -5px rgba(14, 165, 233, 0.5)",
              card: "0 0 0 1px rgba(0,0,0,0.03), 0 2px 8px rgba(0,0,0,0.04)",
              "card-hover": "0 0 0 1px rgba(0,0,0,0.03), 0 12px 24px -4px rgba(0,0,0,0.08)",
            }
          }
        }
      }
    </script>
    <style>
      body { font-family: "Plus Jakarta Sans", sans-serif; }
      .material-symbols-outlined {
        font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
      }
      html { scroll-behavior: smooth; }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-slate-900 dark:text-white min-h-screen flex flex-col antialiased">

<!-- Fixed Header -->
<header class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 bg-white/80 dark:bg-background-dark/80 backdrop-blur-lg border-b border-slate-200/50 dark:border-slate-800/50">
    <div class="max-w-7xl mx-auto px-4 md:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Logo -->
            <div class="flex items-center gap-3">
                <div class="size-10 flex items-center justify-center bg-gradient-to-br from-primary to-secondary text-white rounded-xl shadow-lg shadow-primary/20">
                    <span class="material-symbols-outlined text-2xl">train</span>
                </div>
                <a href="<?= BASE_URL ?>" class="text-xl font-bold tracking-tight">
                    Depok<span class="text-primary">KRL</span>
                </a>
            </div>

            <!-- Desktop Navigation -->
            <nav class="hidden md:flex items-center gap-8">
                <a href="<?= BASE_URL ?>" class="text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-primary transition-colors">Home</a>
                <a href="<?= BASE_URL ?>booking/search" class="text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-primary transition-colors">Schedule</a>
                <a href="<?= BASE_URL ?>booking/mybookings" class="text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-primary transition-colors">My Bookings</a>
                <a href="#" class="text-sm font-semibold text-slate-600 dark:text-slate-300 hover:text-primary transition-colors">Help</a>
            </nav>

            <!-- Auth Buttons -->
            <div class="hidden md:flex items-center gap-3">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="text-sm font-medium text-slate-700 dark:text-slate-300">
                        Hello, <?= htmlspecialchars($_SESSION['full_name']) ?>
                    </span>
                    <a href="<?= BASE_URL ?>auth/logout" class="px-5 py-2.5 text-sm font-bold text-white bg-primary hover:bg-primary-dark rounded-xl shadow-lg transition-all hover:-translate-y-0.5">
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

            <!-- Mobile Menu Button -->
            <button class="md:hidden p-2 text-slate-600 dark:text-slate-300">
                <span class="material-symbols-outlined text-3xl">menu</span>
            </button>
        </div>
    </div>
</header>

<!-- Main Content Starts Below Header -->
<main class="flex-grow pt-20"> <!-- pt-20 to push content below fixed header -->