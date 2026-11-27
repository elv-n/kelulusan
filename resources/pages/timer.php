<section class="timer-bg relative flex flex-col flex-1 w-full items-center justify-center min-h-[75vh] py-16 sm:py-20 px-4 overflow-hidden">
    <!-- Dark overlay to make text pop -->
    <div class="absolute inset-0 bg-black/75 pointer-events-none z-10"></div>

    <div class="container max-w-4xl mx-auto relative z-20 flex flex-col items-center">
        <!-- Info Tahun Ajaran -->
        <div class="inline-flex items-center px-4 py-1.5 rounded-lg bg-black/50 border border-white/25 text-white text-xs sm:text-sm font-medium mb-6 sm:mb-8">
            Tahun Ajaran <?= htmlspecialchars(TAHUN_AJARAN) ?>
        </div>

        <h1 class="text-2xl sm:text-3xl md:text-4xl font-bold text-white mb-8 sm:mb-12 text-center leading-tight">
            Pengumuman kelulusan dimulai dalam
        </h1>

        <!-- Timer blocks container -->
        <div id="countdown-container" class="flex flex-wrap justify-center gap-3 sm:gap-6" data-api-url="<?= base_url('api/check-time.php') ?>">

            <!-- Hari -->
            <div class="flex flex-col items-center">
                <div class="w-20 h-20 sm:w-28 sm:h-28 flex items-center justify-center bg-white rounded-xl mb-3 sm:mb-4 shadow-sm">
                    <span id="t-days" class="text-3xl sm:text-5xl font-extrabold text-primary-800 tracking-tight">00</span>
                </div>
                <span class="text-xs sm:text-sm font-bold text-white uppercase tracking-wider">Hari</span>
            </div>

            <!-- Separator -->
            <div class="text-3xl sm:text-5xl font-light text-white/60 self-start mt-4 sm:mt-6 hidden sm:block" aria-hidden="true">:</div>

            <!-- Jam -->
            <div class="flex flex-col items-center">
                <div class="w-20 h-20 sm:w-28 sm:h-28 flex items-center justify-center bg-white rounded-xl mb-3 sm:mb-4 shadow-sm">
                    <span id="t-hours" class="text-3xl sm:text-5xl font-extrabold text-primary-800 tracking-tight">00</span>
                </div>
                <span class="text-xs sm:text-sm font-bold text-white uppercase tracking-wider">Jam</span>
            </div>

            <!-- Separator -->
            <div class="text-3xl sm:text-5xl font-light text-white/60 self-start mt-4 sm:mt-6 hidden sm:block" aria-hidden="true">:</div>

            <!-- Menit -->
            <div class="flex flex-col items-center">
                <div class="w-20 h-20 sm:w-28 sm:h-28 flex items-center justify-center bg-white rounded-xl mb-3 sm:mb-4 shadow-sm">
                    <span id="t-minutes" class="text-3xl sm:text-5xl font-extrabold text-primary-800 tracking-tight">00</span>
                </div>
                <span class="text-xs sm:text-sm font-bold text-white uppercase tracking-wider">Menit</span>
            </div>

            <!-- Separator -->
            <div class="text-3xl sm:text-5xl font-light text-white/60 self-start mt-4 sm:mt-6 hidden sm:block" aria-hidden="true">:</div>

            <!-- Detik -->
            <div class="flex flex-col items-center">
                <div class="w-20 h-20 sm:w-28 sm:h-28 flex items-center justify-center bg-primary-700 border border-primary-600 rounded-xl mb-3 sm:mb-4 shadow-sm">
                    <span id="t-seconds" class="text-3xl sm:text-5xl font-extrabold text-white tracking-tight">00</span>
                </div>
                <span class="text-xs sm:text-sm font-bold text-white uppercase tracking-wider">Detik</span>
            </div>
        </div>

        <!-- Status Loading / Done -->
        <p id="countdown-status" class="hidden text-2xl sm:text-3xl font-bold text-white tracking-wide mt-10" role="status" aria-live="polite"></p>
    </div>
</section>
