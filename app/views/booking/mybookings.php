<div class="layout-container flex grow flex-col">
    <div class="px-4 md:px-10 lg:px-40 flex flex-1 justify-center py-8">
        <div class="layout-content-container flex flex-col max-w-[960px] flex-1 gap-8">

            <!-- Page Heading & Action -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 pb-2">
                <div class="flex flex-col gap-2">
                    <h1 class="text-[#111418] text-3xl md:text-4xl font-black leading-tight tracking-[-0.033em]">
                        Your Journeys
                    </h1>
                    <p class="text-[#617589] text-base font-normal leading-normal max-w-lg">
                        Manage your upcoming trips from Depok and view your complete booking history.
                    </p>
                </div>
                <a href="<?= BASE_URL ?>booking/search">
                    <button class="flex cursor-pointer items-center justify-center gap-2 overflow-hidden rounded-lg h-12 px-6 bg-primary hover:bg-blue-600 text-white shadow-lg shadow-primary/30 transition-all text-sm font-bold leading-normal tracking-[0.015em]">
                        <span class="material-symbols-outlined text-[20px]">add_circle</span>
                        <span class="truncate">Book New Trip</span>
                    </button>
                </a>
            </div>

            <!-- Tabs -->
            <div class="w-full border-b border-[#dbe0e6] overflow-x-auto">
                <div class="flex gap-8 min-w-max px-2">
                    <div class="flex items-center justify-center border-b-[3px] border-b-primary text-primary pb-3 px-1">
                        <p class="text-sm font-bold leading-normal tracking-[0.015em]">All Bookings</p>
                    </div>
                    <a href="#" class="flex items-center justify-center border-b-[3px] border-b-transparent hover:border-b-[#dbe0e6] text-[#617589] hover:text-[#111418] pb-3 px-1 transition-colors">
                        <p class="text-sm font-bold leading-normal tracking-[0.015em]">Upcoming</p>
                    </a>
                    <a href="#" class="flex items-center justify-center border-b-[3px] border-b-transparent hover:border-b-[#dbe0e6] text-[#617589] hover:text-[#111418] pb-3 px-1 transition-colors">
                        <p class="text-sm font-bold leading-normal tracking-[0.015em]">Completed</p>
                    </a>
                    <a href="#" class="flex items-center justify-center border-b-[3px] border-b-transparent hover:border-b-[#dbe0e6] text-[#617589] hover:text-[#111418] pb-3 px-1 transition-colors">
                        <p class="text-sm font-bold leading-normal tracking-[0.015em]">Cancelled</p>
                    </a>
                </div>
            </div>

            <!-- Bookings Grid -->
            <div class="grid grid-cols-1 gap-6">
                <?php if (empty($bookings)): ?>
                    <div class="text-center py-16 bg-white rounded-xl border border-[#f0f2f4]">
                        <span class="material-symbols-outlined text-8xl text-gray-300 mb-6">confirmation_number</span>
                        <h3 class="text-2xl font-bold text-gray-600 mb-3">No bookings yet</h3>
                        <p class="text-gray-500 mb-6">Start your journey by booking your first ticket!</p>
                        <a href="<?= BASE_URL ?>booking/search">
                            <button class="px-8 py-4 bg-primary hover:bg-blue-600 text-white font-bold rounded-lg shadow-lg transition-all">
                                Search Trains Now
                            </button>
                        </a>
                    </div>
                <?php else: ?>
                    <?php foreach ($bookings as $b): ?>
                        <?php 
                            $isPending = ($b->booking_status !== 'confirmed' || ($b->payment_status ?? 'pending') === 'pending');
                            $statusColor = $isPending ? 'orange' : 'green';
                            $statusText = $isPending ? 'Pending Payment' : 'Confirmed';
                            $statusIcon = $isPending ? 'pending' : 'check_circle';
                            $bgColor = $isPending ? 'bg-orange-50 text-orange-600 border-orange-100' : 'bg-green-50 text-green-700 border-green-100';
                            $stripColor = $isPending ? 'bg-orange-100 group-hover:bg-orange-400' : 'bg-green-100 group-hover:bg-green-500';
                        ?>
                        <div class="flex flex-col md:flex-row items-stretch bg-white rounded-xl shadow-[0_2px_12px_rgba(0,0,0,0.06)] border border-[#f0f2f4] overflow-hidden group hover:shadow-lg transition-all duration-300">
                            <!-- Status Strip -->
                            <div class="w-full md:w-2 <?= $stripColor ?> transition-colors"></div>

                            <div class="flex flex-1 flex-col md:flex-row p-5 gap-6">
                                <!-- Main Info -->
                                <div class="flex flex-[3] flex-col justify-between gap-4">
                                    <div>
                                        <div class="flex items-center gap-2 mb-2">
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold <?= $bgColor ?> uppercase tracking-wide">
                                                <span class="material-symbols-outlined text-[14px]"><?= $statusIcon ?></span>
                                                <?= $statusText ?>
                                            </span>
                                            <span class="text-xs text-[#617589] font-medium">Ref: <?= htmlspecialchars($b->booking_reference) ?></span>
                                        </div>

                                        <h3 class="text-[#111418] text-xl font-bold leading-tight mb-1 flex items-center flex-wrap gap-2">
                                            <?= htmlspecialchars($b->departure_station) ?>
                                            <span class="material-symbols-outlined text-[#617589] text-[20px]">arrow_right_alt</span>
                                            <?= htmlspecialchars($b->destination_station) ?>
                                        </h3>

                                        <div class="flex flex-wrap gap-y-2 gap-x-4 text-sm text-[#617589] mt-2">
                                            <div class="flex items-center gap-1.5">
                                                <span class="material-symbols-outlined text-[18px]">calendar_today</span>
                                                <span><?= date('D, d M Y', strtotime($b->departure_time)) ?></span>
                                            </div>
                                            <div class="flex items-center gap-1.5">
                                                <span class="material-symbols-outlined text-[18px]">schedule</span>
                                                <span><?= date('H:i', strtotime($b->departure_time)) ?> - <?= date('H:i', strtotime($b->arrival_time ?? $b->departure_time)) ?></span>
                                            </div>
                                            <div class="flex items-center gap-1.5">
                                                <span class="material-symbols-outlined text-[18px]">directions_subway</span>
                                                <span><?= htmlspecialchars($b->name) ?> (<?= htmlspecialchars($b->train_number) ?>)</span>
                                            </div>
                                            <div class="flex items-center gap-1.5">
                                                <span class="material-symbols-outlined text-[18px]">airline_seat_recline_normal</span>
                                                <span><?= $b->num_of_seats ?> Seat<?= $b->num_of_seats > 1 ? 's' : '' ?></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex items-end justify-between border-t border-dashed border-[#e5e7eb] pt-3 mt-1">
                                        <div class="flex flex-col">
                                            <span class="text-xs text-[#617589] font-medium uppercase">Total Price</span>
                                            <span class="text-lg font-bold text-[#111418]">Rp <?= number_format($b->total_price) ?></span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Image & Action -->
                                <div class="flex flex-1 flex-col gap-3 min-w-[200px]">
                                    <div class="w-full h-32 md:h-full bg-cover bg-center rounded-lg relative overflow-hidden"
                                         style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuCz2MQdr7MxcP10lJMQnvdIoCU_FIB5fC9RePVOTYOyy-h5XHnsmqsIwQXYJbZN-HZZPvtKHHb-kWgPAydGN8vWsy45nMLVQ5IZjGODa3tPqNn_fH_FPzX7cGGjck06OUmnMg8wKyGG_PmtDC1e8T-ACeBjc1LHl-10OdCMQoJmXWeibXZ3UIhwwXgyoIF3R4-2RQNeC6ehogiI8sMls8fybFu0GegcOhOYyHmulTykKtlSj2-8MDDkT6X0VCTM0ATNB29fLnftqxfn');">
                                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                                    </div>

                                    <?php if ($isPending): ?>
                                        <a href="<?= BASE_URL ?>booking/payment/<?= $b->booking_id ?>"
                                           class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg h-10 px-4 bg-primary hover:bg-blue-600 text-white text-sm font-bold shadow-sm transition-colors">
                                            <span class="material-symbols-outlined text-[18px]">credit_card</span>
                                            Complete Payment
                                        </a>
                                    <?php else: ?>
                                        <a href="<?= BASE_URL ?>booking/success/<?= $b->booking_id ?>"
                                           class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-lg h-10 px-4 bg-[#f0f2f4] hover:bg-[#e2e8f0] text-[#111418] text-sm font-bold transition-colors">
                                            <span class="material-symbols-outlined text-[18px]">confirmation_number</span>
                                            View E-Ticket
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Help Footer -->
            <div class="mt-8 text-center">
                <p class="text-[#617589] text-sm">
                    Need help with a booking? 
                    <a class="text-primary font-bold hover:underline" href="#">Visit Help Center</a>
                </p>
            </div>
        </div>
    </div>
</div>