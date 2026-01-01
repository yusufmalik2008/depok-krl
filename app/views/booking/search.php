<div class="max-w-7xl mx-auto px-6 py-8">
    <!-- Secondary Search Bar -->
    <div class="bg-white dark:bg-[#1a2632] border-b border-[#f0f2f4] dark:border-gray-700 py-4 shadow-sm mb-8">
        <form method="POST" class="flex flex-col lg:flex-row gap-4 lg:items-end">
            <!-- Origin (fixed as Depok) -->
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1 ml-1 uppercase tracking-wider">Origin</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-gray-400">trip_origin</span>
                    <input class="w-full h-12 pl-10 pr-4 rounded-lg bg-gray-50 dark:bg-gray-800 border-gray-200 dark:border-gray-600 text-sm font-semibold outline-none" 
                           type="text" value="Depok" readonly>
                </div>
            </div>

            <!-- Swap Button (disabled since origin fixed) -->
            <div class="flex justify-center lg:pb-3">
                <button class="p-2 rounded-full text-gray-300 cursor-not-allowed" type="button" disabled>
                    <span class="material-symbols-outlined">sync_alt</span>
                </button>
            </div>

            <!-- Destination (placeholder - not used in current logic) -->
            <div class="flex-1 min-w-[200px]">
                <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1 ml-1 uppercase tracking-wider">Destination</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-gray-400">location_on</span>
                    <input class="w-full h-12 pl-10 pr-4 rounded-lg bg-gray-50 dark:bg-gray-800 border-gray-200 dark:border-gray-600 text-sm font-semibold outline-none" 
                           type="text" value="Any" readonly>
                </div>
            </div>

            <!-- Date -->
            <div class="flex-1 min-w-[180px]">
                <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1 ml-1 uppercase tracking-wider">Departure</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-gray-400">calendar_month</span>
                    <input type="date" name="travel_date"
                           class="w-full h-12 pl-10 pr-4 rounded-lg bg-gray-50 dark:bg-gray-800 border-gray-200 dark:border-gray-600 text-sm font-semibold focus:ring-2 focus:ring-primary focus:border-transparent outline-none"
                           value="<?= $search_date ? htmlspecialchars($search_date) : '' ?>">
                </div>
            </div>

            <!-- Seats (not used yet - placeholder) -->
            <div class="w-full lg:w-32">
                <label class="block text-xs font-medium text-gray-500 dark:text-gray-400 mb-1 ml-1 uppercase tracking-wider">Seats</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-gray-400">person</span>
                    <select class="w-full h-12 pl-10 pr-8 rounded-lg bg-gray-50 dark:bg-gray-800 border-gray-200 dark:border-gray-600 text-sm font-semibold outline-none appearance-none">
                        <option>1 Seat</option>
                        <option>2 Seats</option>
                        <option>3 Seats</option>
                        <option>4+ Seats</option>
                    </select>
                    <span class="absolute right-3 top-1/2 -translate-y-1/2 material-symbols-outlined text-gray-400 pointer-events-none text-sm">expand_more</span>
                </div>
            </div>

            <!-- Search Button -->
            <div class="w-full lg:w-auto">
                <button type="submit" class="w-full lg:w-auto h-12 px-8 bg-primary hover:bg-blue-600 text-white font-bold rounded-lg shadow-md shadow-blue-200 dark:shadow-none transition-all flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined">search</span>
                    <span>Search</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Main Layout -->
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Sidebar Filters -->
        <aside class="w-full lg:w-72 flex-shrink-0 space-y-8">
            <!-- Map Promo -->
            <div class="rounded-xl overflow-hidden h-48 relative group cursor-pointer shadow-sm">
                <img alt="Jakarta Train Route Map" class="w-full h-full object-cover transition-transform group-hover:scale-105" 
                     src="https://lh3.googleusercontent.com/aida-public/AB6AXuAcOueVP_VKwVN1uoBA2dqTxgx3zH85QyYRFwDnk3zmOtfTZ6az_L-PKVC-wVdtDJG_d71pocaHaCGyXFaGZmHpJRKHYVKMhNdGMkUq44hECK78nkyKRcOSgnIGQLHeBrwPHQgKyAmPJjgs5gNqfK_iFVX4MgnZhVsByjvRu37xFqNXicpN9sOYR8Q63WvzBqxbcG0KjicXCJuMvb8rFeVAHtjOV3Y0TcxPmKAmLO-xYQpujV1KpVPi7oshI6GPvPEMOVdls7s8LS_Z"/>
                <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
                    <span class="text-white font-bold flex items-center gap-2 text-lg">
                        <span class="material-symbols-outlined">map</span> View Route Map
                    </span>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white dark:bg-[#1a2632] rounded-xl p-5 border border-gray-100 dark:border-gray-700 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-bold text-lg">Filters</h3>
                    <button class="text-primary text-sm font-medium hover:underline">Reset</button>
                </div>

                <!-- Departure Time -->
                <div class="mb-6">
                    <h4 class="text-sm font-semibold mb-3 text-gray-700 dark:text-gray-300">Departure Time</h4>
                    <div class="space-y-2">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input class="w-5 h-5 rounded border-gray-300 text-primary focus:ring-primary" type="checkbox"/>
                            <span class="text-sm text-gray-600 dark:text-gray-400 group-hover:text-primary">Morning (00:00 - 06:00)</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input checked class="w-5 h-5 rounded border-gray-300 text-primary focus:ring-primary" type="checkbox"/>
                            <span class="text-sm text-gray-600 dark:text-gray-400 group-hover:text-primary">Day (06:00 - 12:00)</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input class="w-5 h-5 rounded border-gray-300 text-primary focus:ring-primary" type="checkbox"/>
                            <span class="text-sm text-gray-600 dark:text-gray-400 group-hover:text-primary">Afternoon (12:00 - 18:00)</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <input class="w-5 h-5 rounded border-gray-300 text-primary focus:ring-primary" type="checkbox"/>
                            <span class="text-sm text-gray-600 dark:text-gray-400 group-hover:text-primary">Evening (18:00 - 24:00)</span>
                        </label>
                    </div>
                </div>

                <!-- Price Range -->
                <div class="border-t border-gray-100 dark:border-gray-700 pt-6">
                    <h4 class="text-sm font-semibold mb-3 text-gray-700 dark:text-gray-300">Price Range</h4>
                    <input class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-primary" type="range" min="3000" max="15000"/>
                    <div class="flex justify-between text-xs text-gray-500 mt-2">
                        <span>Rp 3.000</span>
                        <span>Rp 15.000</span>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Results -->
        <section class="flex-1 min-w-0">
            <!-- Results Count -->
            <div class="flex items-center justify-between mb-6">
                <p class="text-sm font-medium text-gray-600 dark:text-gray-400">
                    Found <span class="font-bold text-[#111418] dark:text-white"><?= count($schedules) ?></span> 
                    train<?= count($schedules) > 1 ? 's' : '' ?> available
                </p>
                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-500 dark:text-gray-400">Sort by:</span>
                    <div class="relative">
                        <select class="appearance-none bg-white dark:bg-[#1a2632] border border-gray-200 dark:border-gray-600 rounded-lg pl-3 pr-8 py-1.5 text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-primary/20 cursor-pointer">
                            <option>Earliest Departure</option>
                            <option>Lowest Price</option>
                            <option>Shortest Duration</option>
                        </select>
                        <span class="absolute right-2 top-1/2 -translate-y-1/2 material-symbols-outlined text-gray-400 pointer-events-none text-lg">expand_more</span>
                    </div>
                </div>
            </div>

            <!-- Train Cards -->
            <div class="space-y-4">
                <?php if (empty($schedules)): ?>
                    <div class="text-center py-20 bg-white dark:bg-[#1a2632] rounded-xl">
                        <span class="material-symbols-outlined text-8xl text-gray-300 dark:text-gray-700">train</span>
                        <h3 class="text-2xl font-bold text-gray-600 dark:text-gray-400 mt-6">No trains available</h3>
                        <p class="text-gray-500 dark:text-gray-500 mt-2">Try another date or leave blank to see all.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($schedules as $sched): ?>
                        <?php 
                            $dep = new DateTime($sched->departure_time);
                            $arr = new DateTime($sched->arrival_time);
                            $duration = $dep->diff($arr)->format('%h jam %i menit');
                            $lowSeats = $sched->available_seats <= 50 && $sched->available_seats > 0;
                            $soldOut = $sched->available_seats <= 0;
                        ?>
                        <div class="bg-white dark:bg-[#1a2632] rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition-shadow p-5 lg:p-6 flex flex-col md:flex-row gap-6 md:items-center">
                            <!-- Train Info -->
                            <div class="flex items-center gap-4 w-full md:w-1/4">
                                <div class="w-12 h-12 bg-blue-50 dark:bg-blue-900/20 text-primary rounded-xl flex items-center justify-center">
                                    <span class="material-symbols-outlined">directions_subway</span>
                                </div>
                                <div>
                                    <h4 class="font-bold text-lg"><?= htmlspecialchars($sched->name) ?></h4>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">ID: <?= htmlspecialchars($sched->train_number) ?></p>
                                </div>
                            </div>

                            <!-- Timeline -->
                            <div class="flex-1 flex items-center justify-between gap-8 text-center border-t border-b md:border-0 border-dashed border-gray-100 dark:border-gray-700 py-4 md:py-0">
                                <div>
                                    <h3 class="text-2xl font-bold"><?= $dep->format('H:i') ?></h3>
                                    <p class="text-xs font-semibold text-gray-400 uppercase"><?= htmlspecialchars($sched->departure_station) ?></p>
                                </div>
                                <div class="flex flex-col items-center">
                                    <p class="text-xs text-gray-400 mb-1"><?= $duration ?></p>
                                    <div class="w-32 h-0.5 bg-gray-300 dark:bg-gray-600 relative">
                                        <div class="absolute left-0 top-1/2 -translate-y-1/2 w-2 h-2 bg-gray-400 rounded-full"></div>
                                        <div class="absolute right-0 top-1/2 -translate-y-1/2 w-2 h-2 bg-gray-400 rounded-full"></div>
                                    </div>
                                    <p class="text-xs font-bold text-green-600 mt-1 flex items-center gap-1">
                                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span> Direct
                                    </p>
                                </div>
                                <div>
                                    <h3 class="text-2xl font-bold"><?= $arr->format('H:i') ?></h3>
                                    <p class="text-xs font-semibold text-gray-400 uppercase"><?= htmlspecialchars($sched->destination_station) ?></p>
                                </div>
                            </div>

                            <!-- Price & Button -->
                            <div class="w-full md:w-1/4 flex justify-between md:justify-end items-center gap-6">
                                <div class="text-right">
                                    <h3 class="text-xl font-bold text-primary">Rp <?= number_format($sched->price) ?></h3>
                                    <?php if ($soldOut): ?>
                                        <p class="text-xs text-red-500 font-medium">Sold Out</p>
                                    <?php elseif ($lowSeats): ?>
                                        <p class="text-xs text-orange-500 font-medium">Filling Fast</p>
                                    <?php else: ?>
                                        <p class="text-xs text-green-600 font-medium"><?= $sched->available_seats ?> seats left</p>
                                    <?php endif; ?>
                                </div>
                                <?php if ($soldOut): ?>
                                    <button disabled class="bg-gray-200 dark:bg-gray-700 text-gray-400 px-6 py-2.5 rounded-lg font-bold cursor-not-allowed">Sold Out</button>
                                <?php else: ?>
                                    <a href="<?= BASE_URL ?>booking/book/<?= $sched->schedule_id ?>"
                                       class="bg-primary hover:bg-blue-600 text-white px-6 py-2.5 rounded-lg font-bold transition-colors shadow-sm">
                                        Select
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Show More -->
            <?php if (!empty($schedules)): ?>
                <div class="mt-8 flex justify-center">
                    <button class="text-sm font-bold text-primary hover:text-blue-700 flex items-center gap-2 px-6 py-3 rounded-lg border border-transparent hover:bg-blue-50 dark:hover:bg-gray-800 transition-colors">
                        Show more trains <span class="material-symbols-outlined text-sm">arrow_downward</span>
                    </button>
                </div>
            <?php endif; ?>
        </section>
    </div>
</div>