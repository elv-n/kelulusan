<section class="w-full py-8 px-4">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-2">
                <!-- Image (banner di mobile, kolom kiri di desktop) -->
                <div class="h-40 sm:h-48 md:h-full">
                    <img class="w-full h-full object-cover object-top" width="1536" height="1024" fetchpriority="high"
                        src="<?= base_url('public/img/1-min.png') ?>" alt="Ilustrasi Gedung SMK Negeri 1 Wadaslintang">
                </div>

                <!-- Form -->
                <div class="p-6 md:p-8 flex flex-col justify-center">
                    <div class="mb-6 text-center">
                        <h1 class="text-lg sm:text-xl md:text-2xl font-bold text-gray-900 uppercase tracking-wide leading-snug">PENGUMUMAN KELULUSAN<br />KELAS XII</h1>
                        <p class="text-base font-semibold text-primary-700 mt-3">SMK Negeri 1 Wadaslintang</p>
                        <p class="text-sm text-gray-600 mt-0.5">Tahun Ajaran <?= htmlspecialchars(TAHUN_AJARAN) ?></p>
                    </div>

                    <?php if (!empty($error)): ?>
                        <div role="alert" class="mb-5 p-4 bg-red-50 border border-red-200 rounded-lg text-red-900 flex items-start gap-3">
                            <svg class="w-5 h-5 text-red-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                            <div class="text-sm">
                                <?php if ($error === 'not_found'): ?>
                                    <p class="font-semibold text-red-900">Data NISN Tidak Ditemukan</p>
                                    <p class="text-red-800 mt-1">
                                        NISN <span class="font-mono font-semibold"><?= htmlspecialchars($submittedNisn ?? '') ?></span> tidak terdaftar. Periksa kembali 10 digit NISN Anda atau gunakan fitur
                                        <a href="<?= base_url('cari-nisn.php') ?>" class="font-semibold underline underline-offset-2 text-red-900 hover:text-red-700">Cari NISN</a>.
                                    </p>
                                <?php elseif ($error === 'invalid_captcha'): ?>
                                    <p class="font-semibold text-red-900">Jawaban Verifikasi Salah</p>
                                    <p class="text-red-800 mt-1">Silakan hitung kembali soal matematika di bawah ini lalu coba lagi.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <form action="" method="POST" id="formPengumuman">
                        <div class="space-y-4">
                            <div>
                                <label for="nisn" class="block text-sm font-medium text-gray-700 mb-1">
                                    NISN <span class="text-red-700">*</span>
                                </label>
                                <input type="number" name="nisn" id="nisn" placeholder="Masukkan NISN"
                                    value="<?= htmlspecialchars($submittedNisn ?? '') ?>"
                                    class="w-full min-h-[44px] px-3.5 py-2 border border-gray-300 rounded-lg text-sm bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700"
                                    required>
                            </div>
                            <div>
                                <label for="captcha_answer" class="block text-sm font-medium text-gray-700 mb-1">
                                    Berapakah hasil dari <strong><?= $captcha_question ?> = ?</strong> <span class="text-red-700">*</span>
                                </label>
                                <input type="number" name="captcha_answer" id="captcha_answer" placeholder="Jawaban"
                                    class="w-full min-h-[44px] px-3.5 py-2 border border-gray-300 rounded-lg text-sm bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700"
                                    required>
                            </div>
                            <div>
                                <button id="cekKelulusanBtn" type="submit"
                                    class="w-full min-h-[44px] px-4 py-2 bg-primary-700 hover:bg-primary-800 active:bg-primary-900 text-white text-sm font-medium rounded-lg transition-colors flex items-center justify-center gap-2">
                                    <span id="btnText">Cek Kelulusan</span>
                                    <span id="btnSpinner" class="hidden w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin" aria-hidden="true"></span>
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="mt-5 text-right">
                        <a href="<?= base_url('cari-nisn.php') ?>" class="inline-flex items-center min-h-[44px] text-sm font-medium text-gray-600 hover:text-primary-700 transition-colors">Lupa NISN?</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
