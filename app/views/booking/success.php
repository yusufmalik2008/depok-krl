<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Booking Successful & E-Ticket</title>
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
                        "primary": "#137fec",
                        "primary-dark": "#0b63b8",
                        "background-light": "#f6f7f8",
                        "background-dark": "#101922",
                    },
                    fontFamily: {
                        "display": ["Plus Jakarta Sans", "sans-serif"]
                    },
                    boxShadow: {
                        'glow': '0 0 20px rgba(19, 127, 236, 0.3)',
                    }
                },
            },
        }
    </script>
</head>
<body class="bg-background-light dark:bg-background-dark text-[#111418] dark:text-white font-display flex flex-col min-h-screen selection:bg-primary selection:text-white">

    <!-- Header -->
    <header class="flex items-center justify-between whitespace-nowrap border-b border-solid border-b-[#f0f2f4] dark:border-b-gray-800 bg-white dark:bg-[#111a22] px-6 lg:px-10 py-3 sticky top-0 z-50">
        <div class="flex items-center gap-4 text-[#111418] dark:text-white">
            <div class="size-9 flex items-center justify-center rounded-lg bg-blue-50 dark:bg-blue-900/20 text-primary">
                <span class="material-symbols-outlined !text-2xl">train</span>
            </div>
            <h2 class="text-[#111418] dark:text-white text-lg font-bold leading-tight tracking-[-0.015em]">KRL Access</h2>
        </div>
        <div class="flex flex-1 justify-end gap-8">
            <div class="hidden md:flex items-center gap-8">
                <a class="text-sm font-semibold text-gray-600 dark:text-gray-300 hover:text-primary transition-colors" href="<?= BASE_URL ?>">Home</a>
                <a class="text-sm font-semibold text-gray-600 dark:text-gray-300 hover:text-primary transition-colors" href="<?= BASE_URL ?>booking/search">Schedule</a>
                <a class="text-sm font-semibold text-gray-600 dark:text-gray-300 hover:text-primary transition-colors" href="<?= BASE_URL ?>booking/mybookings">My Bookings</a>
            </div>
            <div class="flex items-center gap-4">
                <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10 ring-2 ring-gray-100 dark:ring-gray-700">
                    <img alt="Profile" class="h-full w-full object-cover rounded-full"
                         src="https://lh3.googleusercontent.com/aida-public/AB6AXuD37Wi18BypPaTc_CG67BNOcSmieWf1qhGxyU5Fq4xRiEEWbTHcWZmiuFFpc2m6NXXF3Fv3zuwxRnIjtWKNd0lL7yTMSgfFb6PwIcZfxKWJuTETCCany9pViNa5221Y9lm5s-OuzCnKR3QWc793Ejw4esH9cGxuR8Hc0e6Djp761Q1M2l55Au9bSS15ij4vzTmmVLFXWlIWju5IswgtJrWXwZ-2T8Qds7HFRnEcBDQubuvgIEKnN6nH8mwOsSfoDTDNTHkII_M5p2-I"/>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Success Content -->
    <main class="flex-grow flex flex-col items-center justify-center py-12 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full h-96 bg-gradient-to-b from-blue-100/50 to-transparent dark:from-blue-900/10 dark:to-transparent pointer-events-none -z-10"></div>

        <div class="flex flex-col items-center gap-3 mb-10 text-center relative z-10">
            <div class="relative group mb-4">
                <div class="absolute inset-0 bg-green-400 rounded-full blur-xl opacity-20 animate-pulse group-hover:opacity-30 transition-opacity"></div>
                <div class="relative bg-white dark:bg-gray-800 rounded-full p-4 shadow-lg ring-1 ring-gray-100 dark:ring-gray-700">
                    <span class="material-symbols-outlined text-green-500 !text-6xl sm:!text-7xl fill-1">check_circle</span>
                </div>
            </div>
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-[#111418] dark:text-white">
                Booking Successful!
            </h1>
            <p class="text-gray-500 dark:text-gray-400 text-lg">Your e-ticket is ready. Safe travels!</p>
        </div>

        <!-- E-Ticket Card -->
        <div class="w-full max-w-5xl relative z-10 drop-shadow-2xl">
            <div class="flex flex-col lg:flex-row bg-white dark:bg-[#1a2632] rounded-3xl overflow-hidden relative">

                <!-- Left: Ticket Details -->
                <div class="flex-1 p-8 sm:p-10 flex flex-col justify-between relative">
                    <div class="flex justify-between items-start mb-8">
                        <div>
                            <p class="text-xs font-bold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-1">
                                Booking Reference
                            </p>
                            <p class="text-xl font-mono font-bold text-primary tracking-wide">
                                <?= htmlspecialchars($details->booking_reference) ?>
                            </p>
                        </div>
                        <div class="bg-green-50 dark:bg-green-900/30 text-green-700 dark:text-green-300 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wide flex items-center gap-1">
                            <span class="material-symbols-outlined !text-sm">verified</span>
                            Paid
                        </div>
                    </div>

                    <div class="flex flex-col gap-6 mb-10">
                        <div class="flex items-center gap-6">
                            <div class="flex-1">
                                <p class="text-gray-500 dark:text-gray-400 text-sm font-medium mb-1">From</p>
                                <h3 class="text-2xl sm:text-3xl font-black text-[#111418] dark:text-white leading-tight">
                                    <?= htmlspecialchars($details->departure_station) ?>
                                </h3>
                                <p class="text-primary text-sm font-semibold mt-1">
                                    <?= date('H:i A', strtotime($details->departure_time)) ?>
                                </p>
                            </div>
                            <div class="flex flex-col items-center justify-center gap-1 text-gray-300 dark:text-gray-600">
                                <span class="material-symbols-outlined !text-3xl rotate-90 sm:rotate-0">arrow_forward</span>
                                <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400 dark:text-gray-500">Direct</span>
                            </div>
                            <div class="flex-1 text-right sm:text-left">
                                <p class="text-gray-500 dark:text-gray-400 text-sm font-medium mb-1">To</p>
                                <h3 class="text-2xl sm:text-3xl font-black text-[#111418] dark:text-white leading-tight">
                                    <?= htmlspecialchars($details->destination_station) ?>
                                </h3>
                                <p class="text-primary text-sm font-semibold mt-1">
                                    <?= date('H:i A', strtotime($details->arrival_time)) ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Details Grid -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-y-6 gap-x-4 border-t border-dashed border-gray-200 dark:border-gray-700 pt-8 mt-auto">
                        <div>
                            <p class="text-gray-400 text-xs font-bold uppercase mb-1">Date</p>
                            <div class="flex items-center gap-2">
                                <div class="size-6 rounded bg-orange-50 dark:bg-orange-900/20 flex items-center justify-center text-orange-500">
                                    <span class="material-symbols-outlined !text-sm">calendar_month</span>
                                </div>
                                <p class="font-bold text-sm text-gray-900 dark:text-white">
                                    <?= date('d M', strtotime($details->departure_time)) ?>
                                </p>
                            </div>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs font-bold uppercase mb-1">Passengers</p>
                            <div class="flex items-center gap-2">
                                <div class="size-6 rounded bg-purple-50 dark:bg-purple-900/20 flex items-center justify-center text-purple-500">
                                    <span class="material-symbols-outlined !text-sm">group</span>
                                </div>
                                <p class="font-bold text-sm text-gray-900 dark:text-white">
                                    <?= $details->num_of_seats ?> Adult<?= $details->num_of_seats > 1 ? 's' : '' ?>
                                </p>
                            </div>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs font-bold uppercase mb-1">Train</p>
                            <div class="flex items-center gap-2">
                                <div class="size-6 rounded bg-blue-50 dark:bg-blue-900/20 flex items-center justify-center text-blue-500">
                                    <span class="material-symbols-outlined !text-sm">train</span>
                                </div>
                                <p class="font-bold text-sm text-gray-900 dark:text-white">
                                    <?= htmlspecialchars($details->train_number) ?>
                                </p>
                            </div>
                        </div>
                        <div>
                            <p class="text-gray-400 text-xs font-bold uppercase mb-1">Total</p>
                            <div class="flex items-center gap-2">
                                <div class="size-6 rounded bg-green-50 dark:bg-green-900/20 flex items-center justify-center text-green-500">
                                    <span class="material-symbols-outlined !text-sm">payments</span>
                                </div>
                                <p class="font-bold text-sm text-gray-900 dark:text-white">
                                    Rp <?= number_format($details->total_price) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: QR Code -->
                <div class="relative w-full lg:w-96 bg-gradient-to-br from-primary to-primary-dark p-8 flex flex-col items-center justify-center text-center text-white">
                    <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#fff 1px, transparent 1px); background-size: 20px 20px;"></div>
                    <div class="relative z-10 flex flex-col items-center gap-6 w-full">
                        <div>
                            <h3 class="font-bold text-xl mb-1">E-Ticket QR</h3>
                            <p class="text-blue-100 text-sm opacity-90">Scan at gate for entry</p>
                        </div>
                        <div class="bg-white p-4 rounded-2xl shadow-lg transform transition-transform hover:scale-105 duration-300">
                            <!-- Placeholder QR - you can replace with real generator later -->
                            <div class="size-48 bg-cover bg-center rounded-lg"
                                 style="background-image: url('https://api.qrserver.com/v1/create-qr-code/?size=300x300&data=<?= urlencode($details->booking_reference) ?>')"></div>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-lg p-3 w-full border border-white/20">
                            <div class="flex items-center justify-center gap-2 text-blue-50 text-xs">
                                <span class="material-symbols-outlined !text-base">brightness_5</span>
                                <span>Please increase brightness</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mt-12 w-full max-w-lg mx-auto">
            <a href="<?= BASE_URL ?>booking/mybookings"
               class="flex-1 flex w-full items-center justify-center gap-2 rounded-xl h-14 px-6 bg-white dark:bg-[#1a2632] border-2 border-primary text-primary font-bold text-sm hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-all shadow-sm group">
                <span class="material-symbols-outlined group-hover:scale-110 transition-transform">confirmation_number</span>
                My Bookings
            </a>
            <a href="<?= BASE_URL ?>"
               class="flex-1 flex w-full items-center justify-center gap-2 rounded-xl h-14 px-6 bg-primary hover:bg-primary-dark text-white font-bold text-sm shadow-lg shadow-blue-500/30 hover:shadow-blue-500/50 transition-all group">
                <span class="material-symbols-outlined group-hover:-translate-y-0.5 transition-transform">home</span>
                Go to Home
            </a>
        </div>

        <!-- Download Button -->
        <button class="mt-6 text-gray-400 dark:text-gray-500 text-sm font-medium hover:text-primary transition-colors flex items-center gap-2">
            <span class="material-symbols-outlined !text-lg">download</span>
            Download Ticket as PDF
        </button>
    </main>

    <!-- Footer -->
    <footer class="border-t border-gray-200 dark:border-gray-800 mt-auto bg-white dark:bg-[#111a22]">
        <div class="max-w-7xl mx-auto px-4 py-6 sm:px-6 lg:px-8 text-center">
            <p class="text-sm text-gray-400 dark:text-gray-600">
                © <?= date('Y') ?> KRL Access. All rights reserved.
            </p>
        </div>
    </footer>
</body>
</html>