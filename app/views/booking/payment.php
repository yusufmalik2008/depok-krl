<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Payment Details - KRL Depok Booking</title>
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
                        "background-light": "#f6f7f8",
                        "background-dark": "#101922",
                        "surface-light": "#ffffff",
                        "surface-dark": "#1A2633",
                    },
                    fontFamily: {
                        "display": ["Plus Jakarta Sans", "sans-serif"]
                    },
                },
            },
        }
    </script>
    <style>
        body { font-family: "Plus Jakarta Sans", sans-serif; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark text-[#111418] dark:text-white transition-colors duration-200">

    <div class="relative flex min-h-screen flex-col overflow-x-hidden">

        <!-- Top Navigation -->
        <header class="flex items-center justify-between whitespace-nowrap border-b border-solid border-b-[#f0f2f4] dark:border-b-[#2a3b4d] bg-surface-light dark:bg-surface-dark px-6 py-3 lg:px-10 sticky top-0 z-50">
            <div class="flex items-center gap-4">
                <div class="size-10 flex items-center justify-center rounded-lg bg-primary/10 text-primary">
                    <span class="material-symbols-outlined text-[24px]">train</span>
                </div>
                <h2 class="text-[#111418] dark:text-white text-lg font-bold leading-tight tracking-[-0.015em]">KRL Depok Booking</h2>
            </div>
            <div class="flex flex-1 justify-end gap-8">
                <div class="hidden md:flex items-center gap-9">
                    <a class="text-[#111418] dark:text-gray-200 text-sm font-medium leading-normal hover:text-primary" href="<?= BASE_URL ?>booking/mybookings">My Trips</a>
                    <a class="text-[#111418] dark:text-gray-200 text-sm font-medium leading-normal hover:text-primary" href="#">Help Center</a>
                </div>
                <a href="<?= BASE_URL ?>auth/logout" class="flex min-w-[84px] cursor-pointer items-center justify-center overflow-hidden rounded-lg h-10 px-4 bg-primary text-white text-sm font-bold leading-normal tracking-[0.015em] hover:bg-blue-600 transition-colors">
                    <span class="truncate">Sign Out</span>
                </a>
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex-1 px-4 lg:px-40 py-8 flex justify-center">
            <div class="layout-content-container flex flex-col max-w-[1100px] flex-1 w-full">

                <!-- Breadcrumbs -->
                <div class="flex flex-wrap gap-2 px-4 mb-6 items-center">
                    <a class="text-[#617589] dark:text-gray-400 text-sm font-medium leading-normal hover:text-primary" href="<?= BASE_URL ?>booking/search">Search</a>
                    <span class="text-[#617589] dark:text-gray-500 text-sm">/</span>
                    <a class="text-[#617589] dark:text-gray-400 text-sm font-medium leading-normal hover:text-primary" href="#">Book Ticket</a>
                    <span class="text-[#617589] dark:text-gray-500 text-sm">/</span>
                    <span class="flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary/10 text-primary text-sm font-bold leading-normal">
                        <span class="size-2 rounded-full bg-primary"></span>
                        Payment
                    </span>
                    <span class="text-[#617589] dark:text-gray-500 text-sm">/</span>
                    <span class="text-[#617589] dark:text-gray-500 text-sm font-medium leading-normal">E-Ticket</span>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 px-4">

                    <!-- Left: Payment Details -->
                    <div class="lg:col-span-8 flex flex-col gap-6">

                        <div class="flex flex-col gap-2">
                            <h1 class="text-[#111418] dark:text-white text-3xl font-black leading-tight tracking-[-0.033em]">Payment Details</h1>
                            <p class="text-[#617589] dark:text-gray-400 text-base">Complete your transaction to secure your journey.</p>
                        </div>

                        <!-- Booking Reference Alert -->
                        <div class="flex items-center gap-3 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-xl border border-blue-100 dark:border-blue-900/50">
                            <span class="material-symbols-outlined text-primary text-2xl">confirmation_number</span>
                            <div>
                                <p class="text-sm font-bold text-blue-900 dark:text-blue-100">Booking Reference</p>
                                <p class="text-lg font-mono font-bold text-blue-800 dark:text-blue-200">
                                    <?= htmlspecialchars($details->booking_reference) ?>
                                </p>
                            </div>
                        </div>

                        <?php if ($details->payment_status == 'pending'): ?>
                            <!-- Timer Alert -->
                            <div class="flex items-center justify-between p-4 rounded-xl bg-orange-50 dark:bg-orange-900/20 border border-orange-100 dark:border-orange-900/50">
                                <div class="flex items-center gap-3">
                                    <span class="material-symbols-outlined text-orange-600 dark:text-orange-400 text-2xl">timer</span>
                                    <div>
                                        <span class="text-sm font-bold text-orange-800 dark:text-orange-200">Payment expires in</span>
                                        <p class="text-xs text-orange-600 dark:text-orange-400">Please complete payment before time runs out.</p>
                                    </div>
                                </div>
                                <div class="flex gap-2 font-mono text-xl font-bold text-orange-700 dark:text-orange-300">
                                    <div class="bg-white dark:bg-orange-950 px-2 py-1 rounded">15</div>:
                                    <div class="bg-white dark:bg-orange-950 px-2 py-1 rounded">00</div>:
                                    <div class="bg-white dark:bg-orange-950 px-2 py-1 rounded">00</div>
                                </div>
                            </div>

                            <!-- Payment Method -->
                            <div class="rounded-xl border border-[#dbe0e6] dark:border-[#2a3b4d] bg-surface-light dark:bg-surface-dark overflow-hidden">
                                <div class="p-4 border-b border-[#f0f2f4] dark:border-[#2a3b4d]">
                                    <h3 class="font-bold text-lg">Payment Method</h3>
                                </div>
                                <div class="p-6">
                                    <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg border border-blue-100 dark:border-blue-900/50 flex gap-3 mb-6">
                                        <span class="material-symbols-outlined text-primary shrink-0 mt-0.5 text-2xl">info</span>
                                        <div class="text-sm text-blue-900 dark:text-blue-100 leading-relaxed">
                                            Make sure you transfer the <strong>exact amount</strong> to ensure automatic verification.
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        <div class="p-4 border border-[#dbe0e6] dark:border-[#2a3b4d] rounded-lg">
                                            <span class="text-sm text-[#617589] dark:text-gray-400 block mb-2">Bank</span>
                                            <p class="font-bold text-lg">BCA</p>
                                        </div>
                                        <div class="p-4 border border-[#dbe0e6] dark:border-[#2a3b4d] rounded-lg">
                                            <span class="text-sm text-[#617589] dark:text-gray-400 block mb-2">Account Number</span>
                                            <div class="flex items-center justify-between">
                                                <p class="font-mono text-lg font-bold">1234567890</p>
                                                <button class="p-2 rounded hover:bg-gray-100 dark:hover:bg-gray-800">
                                                    <span class="material-symbols-outlined text-gray-500">content_copy</span>
                                                </button>
                                            </div>
                                        </div>
                                        <div class="p-4 border border-[#dbe0e6] dark:border-[#2a3b4d] rounded-lg">
                                            <span class="text-sm text-[#617589] dark:text-gray-400 block mb-2">Account Name</span>
                                            <p class="font-bold">Depok Train Station</p>
                                        </div>
                                        <div class="p-4 border border-[#dbe0e6] dark:border-[#2a3b4d] rounded-lg">
                                            <span class="text-sm text-[#617589] dark:text-gray-400 block mb-2">Total Amount</span>
                                            <div class="flex items-center justify-between">
                                                <p class="font-mono text-xl font-bold text-primary">Rp <?= number_format($details->total_price) ?></p>
                                                <button class="p-2 rounded hover:bg-gray-100 dark:hover:bg-gray-800">
                                                    <span class="material-symbols-outlined text-gray-500">content_copy</span>
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <p class="text-xs text-center text-gray-500 mt-6">
                                        <em>For demo: Just click "I Have Paid" below to confirm instantly.</em>
                                    </p>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <form method="POST" class="flex flex-col gap-4 mt-6">
                                <button type="submit"
                                        class="w-full h-14 bg-primary hover:bg-blue-600 text-white font-bold text-lg rounded-xl shadow-lg shadow-blue-500/20 transition-all active:scale-[0.99] flex items-center justify-center gap-2">
                                    I Have Paid
                                    <span class="material-symbols-outlined">arrow_forward</span>
                                </button>
                                <a href="<?= BASE_URL ?>booking/search" class="w-full text-center py-3 text-[#617589] dark:text-gray-400 font-medium hover:text-[#111418] dark:hover:text-white transition-colors">
                                    Cancel Transaction
                                </a>
                            </form>
                        <?php else: ?>
                            <!-- Already Paid -->
                            <div class="text-center py-16">
                                <span class="material-symbols-outlined text-8xl text-green-600 mb-6">check_circle</span>
                                <h3 class="text-3xl font-bold text-green-700 mb-4">Payment Already Completed!</h3>
                                <p class="text-gray-600 dark:text-gray-400 mb-8">Your ticket has been confirmed.</p>
                                <a href="<?= BASE_URL ?>booking/success/<?= $details->booking_id ?>"
                                   class="inline-flex items-center gap-3 px-8 py-4 bg-primary hover:bg-blue-600 text-white font-bold rounded-xl shadow-lg transition-all">
                                    <span class="material-symbols-outlined">confirmation_number</span>
                                    View E-Ticket
                                </a>
                            </div>
                        <?php endif; ?>

                    </div>

                    <!-- Right: Booking Summary -->
                    <div class="lg:col-span-4">
                        <div class="sticky top-24 bg-surface-light dark:bg-surface-dark rounded-xl border border-[#dbe0e6] dark:border-[#2a3b4d] shadow-sm overflow-hidden">
                            <div class="p-5 border-b border-[#f0f2f4] dark:border-[#2a3b4d]">
                                <h3 class="font-bold text-lg">Booking Summary</h3>
                                <p class="text-xs text-[#617589] dark:text-gray-400 mt-1">Ref: <?= htmlspecialchars($details->booking_reference) ?></p>
                            </div>
                            <div class="p-5 space-y-6">
                                <div class="flex flex-col gap-4">
                                    <div class="flex gap-4 items-start">
                                        <div class="w-4 h-4 rounded-full bg-primary border-4 border-white shadow mt-1"></div>
                                        <div>
                                            <p class="text-sm text-[#617589] dark:text-gray-400"><?= htmlspecialchars($details->departure_station) ?></p>
                                            <p class="font-bold"><?= date('H:i', strtotime($details->departure_time)) ?> WIB</p>
                                            <p class="text-xs text-[#617589] dark:text-gray-500"><?= date('D, d M Y', strtotime($details->departure_time)) ?></p>
                                        </div>
                                    </div>
                                    <div class="flex gap-4 items-start">
                                        <div class="w-4 h-4 rounded-full bg-white border-4 border-primary shadow mt-1"></div>
                                        <div>
                                            <p class="text-sm text-[#617589] dark:text-gray-400"><?= htmlspecialchars($details->destination_station) ?></p>
                                            <p class="font-bold"><?= date('H:i', strtotime($details->arrival_time)) ?> WIB</p>
                                            <p class="text-xs text-[#617589] dark:text-gray-500"><?= date('D, d M Y', strtotime($details->arrival_time)) ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="h-px bg-gray-200 dark:bg-gray-700"></div>
                                <div class="space-y-4">
                                    <div class="flex items-center gap-3">
                                        <div class="size-10 rounded-lg bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                                            <span class="material-symbols-outlined text-[#617589]">train</span>
                                        </div>
                                        <div>
                                            <p class="font-bold"><?= htmlspecialchars($details->name) ?></p>
                                            <p class="text-xs text-[#617589] dark:text-gray-400">Economy • <?= htmlspecialchars($details->train_number) ?></p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <div class="size-10 rounded-lg bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                                            <span class="material-symbols-outlined text-[#617589]">person</span>
                                        </div>
                                        <div>
                                            <p class="font-bold"><?= $details->num_of_seats ?> Passenger<?= $details->num_of_seats > 1 ? 's' : '' ?></p>
                                            <p class="text-xs text-[#617589] dark:text-gray-400"><?= htmlspecialchars($details->full_name) ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="bg-gray-50 dark:bg-gray-800/50 p-5 rounded-lg">
                                    <div class="flex justify-between mb-2">
                                        <span class="text-[#617589] dark:text-gray-400">Ticket Price</span>
                                        <span>Rp <?= number_format($details->total_price - 1000) ?></span>
                                    </div>
                                    <div class="flex justify-between mb-2">
                                        <span class="text-[#617589] dark:text-gray-400">Platform Fee</span>
                                        <span>Rp 1.000</span>
                                    </div>
                                    <div class="h-px bg-gray-300 dark:bg-gray-700 my-3"></div>
                                    <div class="flex justify-between items-end">
                                        <span class="font-bold">Total</span>
                                        <span class="text-2xl font-bold text-primary">Rp <?= number_format($details->total_price) ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>