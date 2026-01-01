<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Depok KRL - Help & FAQ</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700&display=swap" rel="stylesheet"/>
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
                    },
                    fontFamily: {
                        "display": ["Plus Jakarta Sans", "sans-serif"]
                    },
                },
            },
        }
    </script>
    <style>
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
    </style>
</head>
<body class="bg-background-light dark:bg-background-dark font-display text-[#111418] dark:text-white overflow-x-hidden min-h-screen flex flex-col">

<!--
    <div class="w-full bg-white dark:bg-[#1a2632] border-b border-[#f0f2f4] dark:border-[#2a3b4d]">
        <header class="flex items-center justify-between whitespace-nowrap px-10 py-3 max-w-[1280px] mx-auto w-full">
            <div class="flex items-center gap-4 text-[#111418] dark:text-white">
                <div class="size-8 text-primary">
                    <span class="material-symbols-outlined !text-[32px]">train</span>
                </div>
                <h2 class="text-[#111418] dark:text-white text-lg font-bold leading-tight tracking-[-0.015em]">Depok KRL</h2>
            </div>
            <div class="flex flex-1 justify-end gap-8">
                <div class="hidden md:flex items-center gap-9">
                    <a class="text-[#111418] dark:text-gray-200 text-sm font-medium leading-normal hover:text-primary transition-colors" href="<?= BASE_URL ?>">Home</a>
                    <a class="text-[#111418] dark:text-gray-200 text-sm font-medium leading-normal hover:text-primary transition-colors" href="<?= BASE_URL ?>booking/search">Book Ticket</a>
                    <a class="text-[#111418] dark:text-gray-200 text-sm font-medium leading-normal hover:text-primary transition-colors" href="<?= BASE_URL ?>booking/search">Schedule</a>
                    <a class="text-[#111418] dark:text-gray-200 text-sm font-medium leading-normal hover:text-primary transition-colors" href="<?= BASE_URL ?>booking/mybookings">My Bookings</a>
                    <a class="text-primary text-sm font-bold leading-normal" href="<?= BASE_URL ?>help">Help</a>
                </div>
                <div class="bg-center bg-no-repeat aspect-square bg-cover rounded-full size-10 ring-2 ring-white dark:ring-[#2a3b4d]">
                    <img alt="User profile" class="rounded-full"
                         src="https://lh3.googleusercontent.com/aida-public/AB6AXuAkOFoiy1C9ksQETX45XzIXE--CKmUATNuKV8fl9nrnw0tnwP_b6JJt-Nn88bLJN8vl0m6dDf7isftsxipPZ2GTMhWpn7raU3xQ9YpxndQElVf8a2DJ2MNY9dmxUyWjIGH9cJkkiCwj5Ip0lWCxu9QGxgrx3FnH-u8Z01Dho9po7kAaVsWeO8HUohHLqGBr-9TOeiNII1lIbElNIt_H0EP9A5MPOtQfWAVl4wPdmrA3BcY9C2INpefYcvn4yuszUndF3b2FjVSmKDNq"/>
                </div>
            </div>
        </header>
    </div>
	-->

    <!-- Main Content -->
    <main class="flex-1 flex flex-col items-center w-full px-4 md:px-10 py-10">
        <div class="layout-content-container flex flex-col max-w-[960px] w-full flex-1 gap-8">

            <!-- Hero Section with Search -->
            <div class="flex flex-col items-center gap-6 py-6">
                <h1 class="text-[#111418] dark:text-white tracking-tight text-[32px] md:text-[40px] font-bold leading-tight text-center">
                    Hello, Depok Commuter. <br class="hidden md:block"/>How can we help?
                </h1>
                <div class="w-full max-w-[600px]">
                    <label class="flex flex-col h-14 w-full shadow-sm">
                        <div class="flex w-full flex-1 items-stretch rounded-xl h-full bg-white dark:bg-[#1a2632] overflow-hidden border border-[#e5e7eb] dark:border-[#2a3b4d] focus-within:border-primary focus-within:ring-1 focus-within:ring-primary transition-all">
                            <div class="text-[#617589] dark:text-gray-400 flex items-center justify-center pl-4 pr-2">
                                <span class="material-symbols-outlined">search</span>
                            </div>
                            <input class="flex w-full min-w-0 flex-1 resize-none bg-transparent text-[#111418] dark:text-white focus:outline-0 border-none h-full placeholder:text-[#9aa2ac] dark:placeholder:text-gray-500 px-2 text-base font-normal leading-normal"
                                   placeholder="Search for booking, routes, or payment help..." value=""/>
                            <button class="bg-primary hover:bg-blue-600 text-white font-medium px-6 h-full transition-colors hidden sm:block">Search</button>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Topic Filters -->
            <div class="w-full overflow-x-auto pb-2 scrollbar-hide">
                <div class="flex gap-3 min-w-max justify-start md:justify-center px-1">
                    <button class="flex h-10 shrink-0 items-center justify-center gap-x-2 rounded-lg bg-primary text-white px-5 transition-transform hover:scale-105 active:scale-95 shadow-md shadow-blue-500/20">
                        <span class="text-sm font-bold leading-normal">All Topics</span>
                    </button>
                    <button class="flex h-10 shrink-0 items-center justify-center gap-x-2 rounded-lg bg-white dark:bg-[#1a2632] border border-[#e5e7eb] dark:border-[#2a3b4d] px-5 hover:bg-gray-50 dark:hover:bg-[#23303e] transition-colors text-[#111418] dark:text-gray-200">
                        <span class="material-symbols-outlined text-[20px]">confirmation_number</span>
                        <span class="text-sm font-medium leading-normal">Booking</span>
                    </button>
                    <button class="flex h-10 shrink-0 items-center justify-center gap-x-2 rounded-lg bg-white dark:bg-[#1a2632] border border-[#e5e7eb] dark:border-[#2a3b4d] px-5 hover:bg-gray-50 dark:hover:bg-[#23303e] transition-colors text-[#111418] dark:text-gray-200">
                        <span class="material-symbols-outlined text-[20px]">payments</span>
                        <span class="text-sm font-medium leading-normal">Payment</span>
                    </button>
                    <button class="flex h-10 shrink-0 items-center justify-center gap-x-2 rounded-lg bg-white dark:bg-[#1a2632] border border-[#e5e7eb] dark:border-[#2a3b4d] px-5 hover:bg-gray-50 dark:hover:bg-[#23303e] transition-colors text-[#111418] dark:text-gray-200">
                        <span class="material-symbols-outlined text-[20px]">schedule</span>
                        <span class="text-sm font-medium leading-normal">Schedules</span>
                    </button>
                    <button class="flex h-10 shrink-0 items-center justify-center gap-x-2 rounded-lg bg-white dark:bg-[#1a2632] border border-[#e5e7eb] dark:border-[#2a3b4d] px-5 hover:bg-gray-50 dark:hover:bg-[#23303e] transition-colors text-[#111418] dark:text-gray-200">
                        <span class="material-symbols-outlined text-[20px]">person</span>
                        <span class="text-sm font-medium leading-normal">Account</span>
                    </button>
                </div>
            </div>

            <!-- FAQ Section -->
            <div class="flex flex-col gap-6">
                <div class="flex flex-col gap-4">
                    <h3 class="text-xl font-bold text-[#111418] dark:text-white px-1">Common Questions</h3>

                    <!-- FAQ Items -->
                    <details class="group flex flex-col rounded-xl border border-[#dbe0e6] dark:border-[#2a3b4d] bg-white dark:bg-[#1a2632] overflow-hidden transition-all duration-300 open:shadow-md">
                        <summary class="flex cursor-pointer items-center justify-between gap-6 p-5 hover:bg-gray-50 dark:hover:bg-[#23303e] transition-colors select-none">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-primary">schedule</span>
                                <p class="text-[#111418] dark:text-white text-base font-medium leading-normal">How do I change my departure time?</p>
                            </div>
                            <span class="material-symbols-outlined text-[#617589] dark:text-gray-400 transition-transform group-open:rotate-180">expand_more</span>
                        </summary>
                        <div class="px-5 pb-5 pt-0 text-[#617589] dark:text-gray-300 text-sm font-normal leading-relaxed border-t border-transparent group-open:border-[#f0f2f4] dark:group-open:border-[#2a3b4d] group-open:pt-4">
                            You can change your departure time up to 1 hour before the scheduled departure. Go to <a class="text-primary hover:underline" href="<?= BASE_URL ?>booking/mybookings">My Bookings</a>, select your ticket, and click "Reschedule". A small fee may apply.
                            <div class="mt-4 flex gap-2">
                                <button class="text-xs bg-[#f0f2f4] dark:bg-[#2a3b4d] hover:bg-gray-200 dark:hover:bg-[#36495d] px-3 py-1 rounded-full transition-colors">Helpful 👍</button>
                                <button class="text-xs bg-[#f0f2f4] dark:bg-[#2a3b4d] hover:bg-gray-200 dark:hover:bg-[#36495d] px-3 py-1 rounded-full transition-colors">Not Helpful 👎</button>
                            </div>
                        </div>
                    </details>

                    <details class="group flex flex-col rounded-xl border border-[#dbe0e6] dark:border-[#2a3b4d] bg-white dark:bg-[#1a2632] overflow-hidden transition-all duration-300 open:shadow-md">
                        <summary class="flex cursor-pointer items-center justify-between gap-6 p-5 hover:bg-gray-50 dark:hover:bg-[#23303e] transition-colors select-none">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-primary">group_add</span>
                                <p class="text-[#111418] dark:text-white text-base font-medium leading-normal">Can I book for multiple people?</p>
                            </div>
                            <span class="material-symbols-outlined text-[#617589] dark:text-gray-400 transition-transform group-open:rotate-180">expand_more</span>
                        </summary>
                        <div class="px-5 pb-5 pt-0 text-[#617589] dark:text-gray-300 text-sm font-normal leading-relaxed border-t border-transparent group-open:border-[#f0f2f4] dark:group-open:border-[#2a3b4d] group-open:pt-4">
                            Yes! You can book up to 5 tickets in one transaction. Just adjust the passenger count during search.
                        </div>
                    </details>

                    <details class="group flex flex-col rounded-xl border border-[#dbe0e6] dark:border-[#2a3b4d] bg-white dark:bg-[#1a2632] overflow-hidden transition-all duration-300 open:shadow-md">
                        <summary class="flex cursor-pointer items-center justify-between gap-6 p-5 hover:bg-gray-50 dark:hover:bg-[#23303e] transition-colors select-none">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-primary">credit_card</span>
                                <p class="text-[#111418] dark:text-white text-base font-medium leading-normal">What payment methods are accepted?</p>
                            </div>
                            <span class="material-symbols-outlined text-[#617589] dark:text-gray-400 transition-transform group-open:rotate-180">expand_more</span>
                        </summary>
                        <div class="px-5 pb-5 pt-0 text-[#617589] dark:text-gray-300 text-sm font-normal leading-relaxed border-t border-transparent group-open:border-[#f0f2f4] dark:group-open:border-[#2a3b4d] group-open:pt-4">
                            We accept Credit/Debit Cards, E-Wallets (GoPay, OVO, DANA), Virtual Accounts, and minimarket payments (Indomaret, Alfamart).
                        </div>
                    </details>

                    <details class="group flex flex-col rounded-xl border border-[#dbe0e6] dark:border-[#2a3b4d] bg-white dark:bg-[#1a2632] overflow-hidden transition-all duration-300 open:shadow-md">
                        <summary class="flex cursor-pointer items-center justify-between gap-6 p-5 hover:bg-gray-50 dark:hover:bg-[#23303e] transition-colors select-none">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-primary">currency_exchange</span>
                                <p class="text-[#111418] dark:text-white text-base font-medium leading-normal">How do I request a refund?</p>
                            </div>
                            <span class="material-symbols-outlined text-[#617589] dark:text-gray-400 transition-transform group-open:rotate-180">expand_more</span>
                        </summary>
                        <div class="px-5 pb-5 pt-0 text-[#617589] dark:text-gray-300 text-sm font-normal leading-relaxed border-t border-transparent group-open:border-[#f0f2f4] dark:group-open:border-[#2a3b4d] group-open:pt-4">
                            Cancel your ticket in <a class="text-primary hover:underline" href="<?= BASE_URL ?>booking/mybookings">My Bookings</a> at least 24 hours before departure for a 75% refund. Processing takes up to 14 days.
                        </div>
                    </details>

                    <details class="group flex flex-col rounded-xl border border-[#dbe0e6] dark:border-[#2a3b4d] bg-white dark:bg-[#1a2632] overflow-hidden transition-all duration-300 open:shadow-md">
                        <summary class="flex cursor-pointer items-center justify-between gap-6 p-5 hover:bg-gray-50 dark:hover:bg-[#23303e] transition-colors select-none">
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-primary">accessible</span>
                                <p class="text-[#111418] dark:text-white text-base font-medium leading-normal">Is the train accessible for wheelchairs?</p>
                            </div>
                            <span class="material-symbols-outlined text-[#617589] dark:text-gray-400 transition-transform group-open:rotate-180">expand_more</span>
                        </summary>
                        <div class="px-5 pb-5 pt-0 text-[#617589] dark:text-gray-300 text-sm font-normal leading-relaxed border-t border-transparent group-open:border-[#f0f2f4] dark:group-open:border-[#2a3b4d] group-open:pt-4">
                            Yes! All Depok KRL stations and trains have ramps and dedicated wheelchair spaces. Station staff are ready to assist.
                        </div>
                    </details>
                </div>
            </div>

            <!-- Contact Support -->
            <div class="mt-8 mb-8">
                <h3 class="text-xl font-bold text-[#111418] dark:text-white mb-6 px-1">Still need help?</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="flex flex-col items-start gap-4 p-6 rounded-xl bg-white dark:bg-[#1a2632] border border-[#dbe0e6] dark:border-[#2a3b4d] shadow-sm hover:shadow-md transition-shadow">
                        <div class="bg-primary/10 p-3 rounded-full text-primary">
                            <span class="material-symbols-outlined">call</span>
                        </div>
                        <div>
                            <h4 class="text-lg font-bold text-[#111418] dark:text-white">Call Support</h4>
                            <p class="text-sm text-[#617589] dark:text-gray-400 mt-1">Mon-Sun, 8am - 9pm</p>
                        </div>
                        <a class="text-primary font-bold text-sm hover:underline mt-auto flex items-center gap-1" href="tel:+622112345678">
                            +62 21 1234 5678 <span class="material-symbols-outlined text-sm">arrow_forward</span>
                        </a>
                    </div>
                    <div class="flex flex-col items-start gap-4 p-6 rounded-xl bg-white dark:bg-[#1a2632] border border-[#dbe0e6] dark:border-[#2a3b4d] shadow-sm hover:shadow-md transition-shadow">
                        <div class="bg-primary/10 p-3 rounded-full text-primary">
                            <span class="material-symbols-outlined">mail</span>
                        </div>
                        <div>
                            <h4 class="text-lg font-bold text-[#111418] dark:text-white">Email Us</h4>
                            <p class="text-sm text-[#617589] dark:text-gray-400 mt-1">Reply within 24 hours</p>
                        </div>
                        <a class="text-primary font-bold text-sm hover:underline mt-auto flex items-center gap-1" href="mailto:support@depokkrl.id">
                            support@depokkrl.id <span class="material-symbols-outlined text-sm">arrow_forward</span>
                        </a>
                    </div>
                    <div class="flex flex-col items-start gap-4 p-6 rounded-xl bg-white dark:bg-[#1a2632] border border-[#dbe0e6] dark:border-[#2a3b4d] shadow-sm hover:shadow-md transition-shadow">
                        <div class="bg-primary/10 p-3 rounded-full text-primary">
                            <span class="material-symbols-outlined">chat</span>
                        </div>
                        <div>
                            <h4 class="text-lg font-bold text-[#111418] dark:text-white">Live Chat</h4>
                            <p class="text-sm text-[#617589] dark:text-gray-400 mt-1">Instant support available</p>
                        </div>
                        <button class="text-primary font-bold text-sm hover:underline mt-auto flex items-center gap-1">
                            Start Chat <span class="material-symbols-outlined text-sm">arrow_forward</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Floating Chat Button -->
    <div class="fixed bottom-6 right-6 z-50">
        <button class="flex items-center gap-2 bg-primary hover:bg-blue-600 text-white p-4 rounded-full shadow-lg shadow-blue-500/40 transition-transform hover:scale-105 active:scale-95">
            <span class="material-symbols-outlined">support_agent</span>
            <span class="font-bold pr-2">Chat with us</span>
        </button>
    </div>
</body>
</html>