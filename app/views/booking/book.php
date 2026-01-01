<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Book Train Ticket - Depok KRL</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <style type="text/tailwindcss">
        :root {
            --primary: #FF4B26;
            --primary-hover: #E33E1B;
            --bg-neutral: #F5F7FA;
            --card-surface: #FFFFFF;
            --text-main: #1A1C20;
            --text-secondary: #64748B;
            --accent-blue: #0EA5E9;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-neutral);
            color: var(--text-main);
        }
        .seat-input::-webkit-outer-spin-button,
        .seat-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .seat-input {
            -moz-appearance: textfield;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <!-- Navigation -->
    <nav class="bg-[var(--card-surface)] border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[var(--primary)] text-3xl">train</span>
                    <span class="text-xl font-bold tracking-tight text-[var(--text-main)]">
                        KRL Depok<span class="text-[var(--primary)]">Connect</span>
                    </span>
                </div>
                <div class="flex items-center gap-6">
                    <a class="text-sm font-medium text-[var(--text-secondary)] hover:text-[var(--text-main)]" href="<?= BASE_URL ?>booking/search">Schedules</a>
                    <a class="text-sm font-medium text-[var(--text-secondary)] hover:text-[var(--text-main)]" href="<?= BASE_URL ?>booking/mybookings">My Bookings</a>
                    <div class="flex items-center gap-2">
                        <div class="h-8 w-8 rounded-full bg-gray-200 overflow-hidden">
                            <img alt="Profile" class="h-full w-full object-cover"
                                 src="https://lh3.googleusercontent.com/aida-public/AB6AXuBvvf7OdhqWDYgwTVfvsqVlDYWyLL89hBULn3Ie2rNmI0MRKaFO9_FBc91UO2pJH1mj2_vJjOgHhLRTkDvyDoJ7VojgR-mnEYV93jfKl03Ujny1in96GGIMmN-QOrguEUU1Dfd_BgF0v-MVyA8NRoNWUoYl2cc4wKGRGLpn4p3Iv7WSLad1rg3elOntAubZ3UNSciameXBGNh8gXy1G-lyN7YgJGlOg42F4HF4x-t_EudT8Bv837CcG1TKsPnPcj-NXp__chajnop_Z"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow max-w-5xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-10">
        <!-- Breadcrumb -->
        <div class="mb-8">
            <div class="flex items-center gap-2 text-sm text-[var(--text-secondary)] mb-2">
                <a class="hover:text-[var(--primary)] transition-colors" href="<?= BASE_URL ?>">Home</a>
                <span class="material-symbols-outlined text-xs">chevron_right</span>
                <a class="hover:text-[var(--primary)] transition-colors" href="<?= BASE_URL ?>booking/search">Search Results</a>
                <span class="material-symbols-outlined text-xs">chevron_right</span>
                <span class="font-medium text-[var(--text-main)]">Book Ticket</span>
            </div>
            <h1 class="text-3xl font-bold text-[var(--text-main)]">Review & Book Your Journey</h1>
            <p class="text-[var(--text-secondary)] mt-1">Double check your trip details before proceeding to payment.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Left: Journey & Passenger Details -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Journey Details -->
                <div class="bg-[var(--card-surface)] rounded-2xl p-6 shadow-sm border border-gray-100">
                    <div class="flex justify-between items-start mb-6">
                        <div class="flex items-center gap-3">
                            <div class="bg-orange-50 p-2 rounded-lg text-[var(--primary)]">
                                <span class="material-symbols-outlined">directions_subway</span>
                            </div>
                            <div>
                                <h3 class="font-bold text-lg"><?= htmlspecialchars($schedule->name) ?></h3>
                                <p class="text-sm text-[var(--text-secondary)]">
                                    Train ID: <span class="font-mono text-xs bg-gray-100 px-2 py-0.5 rounded text-gray-600">
                                        <?= htmlspecialchars($schedule->train_number) ?>
                                    </span>
                                </p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xs font-semibold uppercase tracking-wider text-green-600 bg-green-50 px-2 py-1 rounded-full inline-block mb-1">
                                On Time
                            </p>
                            <p class="text-xs text-[var(--text-secondary)]">Class: Economy AC</p>
                        </div>
                    </div>

                    <div class="relative flex justify-between items-center mb-8 px-2">
                        <div class="absolute top-1/2 left-0 w-full h-0.5 bg-gray-200 -z-10 mt-[-8px]"></div>
                        <div class="text-left bg-[var(--card-surface)] pr-4">
                            <div class="text-2xl font-bold text-[var(--text-main)]">
                                <?= date('H:i', strtotime($schedule->departure_time)) ?>
                            </div>
                            <div class="text-sm font-medium"><?= htmlspecialchars($schedule->departure_station) ?></div>
                            <div class="text-xs text-[var(--text-secondary)] mt-1">
                                <?= date('D, d M Y', strtotime($schedule->departure_time)) ?>
                            </div>
                        </div>

                        <?php 
                            $dep = new DateTime($schedule->departure_time);
                            $arr = new DateTime($schedule->arrival_time);
                            $duration = $dep->diff($arr)->format('%h jam %i menit');
                        ?>

                        <div class="flex flex-col items-center bg-[var(--card-surface)] px-2">
                            <div class="text-xs font-medium text-[var(--text-secondary)] mb-1"><?= $duration ?></div>
                            <div class="w-24 h-6 border border-gray-200 rounded-full flex items-center justify-center bg-white text-gray-400">
                                <span class="material-symbols-outlined text-sm">arrow_forward</span>
                            </div>
                            <div class="text-xs text-[var(--text-secondary)] mt-1">Direct</div>
                        </div>

                        <div class="text-right bg-[var(--card-surface)] pl-4">
                            <div class="text-2xl font-bold text-[var(--text-main)]">
                                <?= date('H:i', strtotime($schedule->arrival_time)) ?>
                            </div>
                            <div class="text-sm font-medium"><?= htmlspecialchars($schedule->destination_station) ?></div>
                            <div class="text-xs text-[var(--text-secondary)] mt-1">
                                <?= date('D, d M Y', strtotime($schedule->arrival_time)) ?>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 text-sm text-[var(--text-secondary)] bg-gray-50 p-3 rounded-lg border border-gray-100">
                        <span class="material-symbols-outlined text-[var(--accent-blue)]">info</span>
                        <span>Please arrive at the station at least 15 minutes before departure.</span>
                    </div>
                </div>

                <!-- Error Message -->
                <?php if (!empty($error)): ?>
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <!-- Back Link -->
                <div>
                    <a href="<?= BASE_URL ?>booking/search" class="inline-flex items-center gap-2 text-[var(--text-secondary)] hover:text-[var(--primary)] font-medium transition-colors">
                        <span class="material-symbols-outlined text-lg">arrow_back</span>
                        Back to Search
                    </a>
                </div>
            </div>
<!-- Right: Booking Summary -->
<div class="lg:col-span-1 space-y-6">
    <div class="bg-[var(--card-surface)] rounded-2xl p-6 shadow-lg border border-gray-100 sticky top-24">
        <h3 class="text-lg font-bold mb-4">Booking Summary</h3>

        <!-- Seat Selection - NOW INSIDE THE FORM -->
        <form method="POST" id="seat-form">
            <div class="mb-6 p-4 bg-orange-50 rounded-xl border border-orange-100">
                <label class="block text-sm font-semibold text-gray-800 mb-2">Number of Seats</label>
                <div class="flex items-center justify-between">
                    <button type="button" onclick="this.parentNode.querySelector('input[name=num_seats]').stepDown()"
                            class="w-8 h-8 rounded-full bg-white border border-gray-300 flex items-center justify-center hover:bg-gray-50 active:scale-95 transition-all text-gray-600">
                        <span class="material-symbols-outlined text-sm">remove</span>
                    </button>
                    <div class="flex-1 text-center">
                        <input name="num_seats" 
                               class="seat-input w-12 text-center border-none bg-transparent font-bold text-xl p-0 focus:ring-0"
                               type="number" 
                               min="1" 
                               max="<?= $schedule->available_seats ?>" 
                               value="1" 
                               required>
                        <span class="text-sm text-gray-500 block">Passenger</span>
                    </div>
                    <button type="button" onclick="this.parentNode.querySelector('input[name=num_seats]').stepUp()"
                            class="w-8 h-8 rounded-full bg-[var(--primary)] border border-transparent flex items-center justify-center hover:bg-[var(--primary-hover)] active:scale-95 transition-all text-white shadow-sm">
                        <span class="material-symbols-outlined text-sm">add</span>
                    </button>
                </div>
                <div class="flex items-center gap-1.5 mt-2 justify-center">
                    <span class="material-symbols-outlined text-xs text-green-600">check_circle</span>
                    <span class="text-xs text-green-700 font-medium"><?= $schedule->available_seats ?> seats available</span>
                </div>
            </div>

            <!-- Price Breakdown -->
            <div class="space-y-3 mb-6 border-t border-b border-gray-100 py-4">
                <div class="flex justify-between text-sm">
                    <span class="text-[var(--text-secondary)]">Ticket Price (x1)</span>
                    <span class="font-medium">Rp <?= number_format($schedule->price) ?></span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-[var(--text-secondary)]">Service Fee</span>
                    <span class="font-medium text-green-600">Free</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-[var(--text-secondary)]">Platform Fee</span>
                    <span class="font-medium">Rp 1.000</span>
                </div>
            </div>

            <!-- Total -->
            <div class="flex justify-between items-end mb-6">
                <span class="font-bold text-gray-800">Total Amount</span>
                <div class="text-right">
                    <span class="text-3xl font-bold text-[var(--primary)]">
                        Rp <span id="total-price"><?= number_format($schedule->price + 1000) ?></span>
                    </span>
                </div>
            </div>

            <!-- Confirm Button -->
            <button type="submit"
                    class="w-full bg-[var(--primary)] hover:bg-[var(--primary-hover)] text-white font-bold py-3.5 px-4 rounded-xl shadow-lg shadow-orange-200 transition-all active:scale-[0.98] flex items-center justify-center gap-2">
                <span>Confirm & Pay</span>
                <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </button>
        </form>

        <p class="text-xs text-center text-gray-400 mt-4">
            By continuing, you agree to our Terms of Service & Privacy Policy.
        </p>
    </div>
</div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100 mt-auto">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
            <p class="text-center text-xs text-gray-400">© <?= date('Y') ?> Depok KRL Connect. All rights reserved.</p>
        </div>
    </footer>

    <!-- Hidden Form for Submit -->
    <form id="seat-form" method="POST" class="hidden"></form>

    <script>
        // Update total price dynamically
        document.querySelector('input[name="num_seats"]').addEventListener('input', function() {
            const seats = parseInt(this.value) || 1;
            const ticketPrice = <?= $schedule->price ?>;
            const total = (ticketPrice * seats) + 1000;
            document.getElementById('total-price').textContent = total.toLocaleString('id-ID');
        });
    </script>
</body>
</html>