<main class="flex-grow py-4 sm:py-5">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 w-full">
        <!-- Header -->
        <div class="mb-4 flex items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-semibold text-gray-900">Selamat Datang, <?= htmlspecialchars($_SESSION['nama_lengkap']) ?></h1>
                <p class="text-xs sm:text-sm text-gray-600 mt-0.5">Dashboard Admin</p>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden sm:inline-flex items-center justify-center w-10 h-10 rounded-full bg-primary-50 text-primary-700 border border-primary-200" aria-hidden="true">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </span>
                <a href="logout.php" class="inline-flex items-center justify-center gap-2 min-h-[44px] px-4 py-2 bg-red-50 text-red-800 hover:bg-red-100 active:bg-red-200 border border-red-200 rounded-lg text-sm font-medium transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                        <polyline points="16 17 21 12 16 7" />
                        <line x1="21" x2="9" y1="12" y2="12" />
                    </svg>
                    Logout
                </a>
            </div>
        </div>

        <div class="space-y-4">
            <!-- Top Horizontal: Pengaturan Pengumuman -->
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                <div class="p-3.5 sm:px-4 sm:py-3.5 flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-3">
                    <!-- Info Kiri -->
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 sm:gap-4 w-full lg:w-auto">
                        <div class="flex items-center gap-2.5">
                            <div class="p-2 bg-primary-50 border border-primary-200 rounded-lg text-primary-700" aria-hidden="true">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="3" />
                                    <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z" />
                                </svg>
                            </div>
                            <h2 class="text-sm font-semibold text-gray-900">Pengaturan Pengumuman</h2>
                        </div>
                        <div class="flex items-center gap-3.5 bg-gray-50 px-3.5 py-1.5 rounded-lg border border-gray-200 w-full sm:w-auto justify-between sm:justify-center">
                            <div>
                                <p class="text-[10px] font-medium text-gray-600 uppercase tracking-wide">Waktu</p>
                                <p id="currentWaktuDisplay" class="text-xs font-bold text-gray-900">Memuat...</p>
                            </div>
                            <div class="h-5 w-px bg-gray-200" aria-hidden="true"></div>
                            <div>
                                <p class="text-[10px] font-medium text-gray-600 uppercase tracking-wide">T.A Aktif</p>
                                <p id="currentTahunDisplay" class="text-xs font-bold text-gray-900">Memuat...</p>
                            </div>
                        </div>
                    </div>

                    <!-- Form Kanan -->
                    <form id="formSettings" data-api-url="<?= base_url('api/settings.php') ?>" class="flex flex-col sm:flex-row items-stretch sm:items-end gap-2.5 w-full lg:w-auto">
                        <div class="w-full sm:w-auto">
                            <label for="waktuPengumuman" class="block text-[11px] font-medium text-gray-700 mb-0.5">Ubah Waktu</label>
                            <input type="datetime-local" id="waktuPengumuman" name="waktu_pengumuman"
                                class="w-full sm:w-44 min-h-[40px] px-2.5 py-1.5 text-xs border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-700 focus:border-primary-700 bg-white text-gray-900" required>
                        </div>
                        <div class="w-full sm:w-auto">
                            <label for="tahunAjaran" class="block text-[11px] font-medium text-gray-700 mb-0.5">Ubah Tahun</label>
                            <input type="text" id="tahunAjaran" name="tahun_ajaran" placeholder="2025/2026"
                                class="w-full sm:w-24 min-h-[40px] px-2.5 py-1.5 text-xs border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-700 focus:border-primary-700 bg-white text-gray-900" required>
                        </div>
                        <button type="submit" id="btnSaveSettings"
                            class="w-full sm:w-auto min-h-[40px] px-4 py-1.5 bg-primary-700 hover:bg-primary-800 active:bg-primary-900 text-white text-xs sm:text-sm font-medium rounded-lg transition-colors shadow-sm flex items-center justify-center whitespace-nowrap">
                            Simpan Perubahan
                        </button>
                    </form>
                </div>
                <div id="settingsStatus" class="px-4 pb-3" style="display:none;" role="status" aria-live="polite"></div>
            </div>

            <!-- 2-Column Executive Layout: Left Cards (8 cols) + Right Menu Panel (4 cols) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <!-- Left: 2 Kategori Card -->
                <div class="lg:col-span-8 space-y-5">
                    <!-- Kategori 1: Manajemen Data & Nilai -->
                    <section aria-labelledby="catDataNilai">
                        <div class="flex items-center justify-between mb-2.5 px-0.5">
                            <h2 id="catDataNilai" class="text-sm font-semibold text-gray-900">Manajemen Data &amp; Nilai</h2>
                            <span class="text-xs text-gray-600">Alur kerja harian</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                            <!-- Import Data & Nilai -->
                            <a href="import.php" class="group flex flex-col bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden hover:border-amber-300 hover:shadow-md transition-all h-full">
                                <div class="p-4 flex-grow">
                                    <div class="w-9 h-9 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center mb-2.5" aria-hidden="true">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                            <polyline points="17 8 12 3 7 8" />
                                            <line x1="12" x2="12" y1="3" y2="15" />
                                        </svg>
                                    </div>
                                    <h3 class="font-bold text-gray-900 text-sm">Import Data &amp; Nilai</h3>
                                    <p class="text-xs text-gray-600 mt-1">Upload Excel siswa &amp; nilai sumber</p>
                                </div>
                                <div class="bg-gray-50 px-4 py-2.5 border-t border-gray-100 flex items-center justify-between group-hover:bg-amber-50 transition-colors mt-auto">
                                    <span class="text-xs font-medium text-amber-800">Mulai Import</span>
                                    <svg class="w-3.5 h-3.5 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 12h14" />
                                        <path d="m12 5 7 7-7 7" />
                                    </svg>
                                </div>
                            </a>

                            <!-- Data Kelulusan -->
                            <a href="siswa.php" class="group flex flex-col bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden hover:border-blue-300 hover:shadow-md transition-all h-full">
                                <div class="p-4 flex-grow">
                                    <div class="w-9 h-9 rounded-lg bg-blue-50 border border-blue-200 text-blue-700 flex items-center justify-center mb-2.5" aria-hidden="true">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                            <circle cx="9" cy="7" r="4" />
                                            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                        </svg>
                                    </div>
                                    <h3 class="font-bold text-gray-900 text-sm">Data Kelulusan</h3>
                                    <p class="text-xs text-gray-600 mt-1">Status kelulusan &amp; edit per siswa</p>
                                </div>
                                <div class="bg-gray-50 px-4 py-2.5 border-t border-gray-100 flex items-center justify-between group-hover:bg-blue-50 transition-colors mt-auto">
                                    <span class="text-xs font-medium text-blue-800">Kelola Data</span>
                                    <svg class="w-3.5 h-3.5 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 12h14" />
                                        <path d="m12 5 7 7-7 7" />
                                    </svg>
                                </div>
                            </a>

                            <!-- Rekap Nilai Siswa -->
                            <a href="rekap_nilai.php" class="group flex flex-col bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden hover:border-primary-300 hover:shadow-md transition-all h-full">
                                <div class="p-4 flex-grow">
                                    <div class="w-9 h-9 rounded-lg bg-primary-50 border border-primary-200 text-primary-700 flex items-center justify-center mb-2.5" aria-hidden="true">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <rect x="3" y="3" width="18" height="18" rx="2" />
                                            <path d="M3 9h18" />
                                            <path d="M3 15h18" />
                                            <path d="M9 3v18" />
                                        </svg>
                                    </div>
                                    <h3 class="font-bold text-gray-900 text-sm">Rekap Nilai Siswa</h3>
                                    <p class="text-xs text-gray-600 mt-1">Identitas &amp; nilai mapel S1-S6</p>
                                </div>
                                <div class="bg-gray-50 px-4 py-2.5 border-t border-gray-100 flex items-center justify-between group-hover:bg-primary-50 transition-colors mt-auto">
                                    <span class="text-xs font-medium text-primary-800">Lihat Rekap</span>
                                    <svg class="w-3.5 h-3.5 text-primary-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 12h14" />
                                        <path d="m12 5 7 7-7 7" />
                                    </svg>
                                </div>
                            </a>
                        </div>
                    </section>

                    <!-- Kategori 2: Cetak Dokumen Kelulusan -->
                    <section aria-labelledby="catCetakDokumen">
                        <div class="flex items-center justify-between mb-2.5 px-0.5">
                            <h2 id="catCetakDokumen" class="text-sm font-semibold text-gray-900">Cetak Dokumen Kelulusan</h2>
                            <span class="text-xs text-gray-600">Dokumen resmi siswa</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                            <!-- Surat Keterangan Lulus -->
                            <a href="skl_cetak.php" class="group flex flex-col bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden hover:border-sky-300 hover:shadow-md transition-all h-full">
                                <div class="p-4 flex-grow">
                                    <div class="w-9 h-9 rounded-lg bg-sky-50 border border-sky-200 text-sky-700 flex items-center justify-center mb-2.5" aria-hidden="true">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                        </svg>
                                    </div>
                                    <h3 class="font-bold text-gray-900 text-sm">Surat Keterangan Lulus</h3>
                                    <p class="text-xs text-gray-600 mt-1">Cetak SKL per siswa atau kelas</p>
                                </div>
                                <div class="bg-gray-50 px-4 py-2.5 border-t border-gray-100 flex items-center justify-between group-hover:bg-gray-100 transition-colors mt-auto">
                                    <span class="text-xs font-medium text-sky-700">Buka Cetak</span>
                                    <svg class="w-3.5 h-3.5 text-sky-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 12h14" />
                                        <path d="m12 5 7 7-7 7" />
                                    </svg>
                                </div>
                            </a>

                            <!-- Transkrip Nilai Akademik -->
                            <a href="cetak_transkrip_nilai.php" class="group flex flex-col bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden hover:border-indigo-300 hover:shadow-md transition-all h-full">
                                <div class="p-4 flex-grow">
                                    <div class="w-9 h-9 rounded-lg bg-indigo-50 border border-indigo-200 text-indigo-700 flex items-center justify-center mb-2.5" aria-hidden="true">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </div>
                                    <h3 class="font-bold text-gray-900 text-sm">Transkrip Nilai Akademik</h3>
                                    <p class="text-xs text-gray-600 mt-1">Transkrip nilai resmi (A4)</p>
                                </div>
                                <div class="bg-gray-50 px-4 py-2.5 border-t border-gray-100 flex items-center justify-between group-hover:bg-gray-100 transition-colors mt-auto">
                                    <span class="text-xs font-medium text-indigo-700">Buka Cetak</span>
                                    <svg class="w-3.5 h-3.5 text-indigo-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 12h14" />
                                        <path d="m12 5 7 7-7 7" />
                                    </svg>
                                </div>
                            </a>

                            <!-- Transkrip Nilai Industri -->
                            <a href="cetak_transkrip.php" class="group flex flex-col bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden hover:border-teal-300 hover:shadow-md transition-all h-full">
                                <div class="p-4 flex-grow">
                                    <div class="w-9 h-9 rounded-lg bg-teal-50 border border-teal-200 text-teal-700 flex items-center justify-center mb-2.5" aria-hidden="true">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                    </div>
                                    <h3 class="font-bold text-gray-900 text-sm">Transkrip Nilai Industri</h3>
                                    <p class="text-xs text-gray-600 mt-1">Nilai per semester S1-S6 (F4)</p>
                                </div>
                                <div class="bg-gray-50 px-4 py-2.5 border-t border-gray-100 flex items-center justify-between group-hover:bg-gray-100 transition-colors mt-auto">
                                    <span class="text-xs font-medium text-teal-700">Buka Cetak</span>
                                    <svg class="w-3.5 h-3.5 text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M5 12h14" />
                                        <path d="m12 5 7 7-7 7" />
                                    </svg>
                                </div>
                            </a>
                        </div>
                    </section>
                </div>

                <!-- Right: Konfigurasi & Sistem (Menu List Panel) -->
                <section aria-labelledby="catKonfigurasi" class="lg:col-span-4">
                    <div class="flex items-center justify-between mb-2.5 px-0.5">
                        <h2 id="catKonfigurasi" class="text-sm font-semibold text-gray-900">Konfigurasi &amp; Sistem</h2>
                        <span class="text-xs text-gray-600">Setup &amp; akses</span>
                    </div>
                    <div class="bg-white border border-gray-200 rounded-xl shadow-sm divide-y divide-gray-100 overflow-hidden">
                        <!-- Mapel & Kurikulum -->
                        <a href="skl_mapel.php" class="group flex items-center justify-between gap-3 px-4 py-4 hover:bg-gray-50 transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-lg bg-purple-50 border border-purple-200 text-purple-700 flex items-center justify-center shrink-0" aria-hidden="true">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-bold text-gray-900 text-sm">Mapel &amp; Kurikulum</h3>
                                    <p class="text-xs text-gray-600 truncate mt-0.5">Mapel bersama, pilihan &amp; S1-S6</p>
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-gray-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>

                        <!-- Pengaturan Kop & Rumus -->
                        <a href="skl_settings.php" class="group flex items-center justify-between gap-3 px-4 py-4 hover:bg-gray-50 transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-lg bg-primary-50 border border-primary-200 text-primary-700 flex items-center justify-center shrink-0" aria-hidden="true">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-bold text-gray-900 text-sm">Pengaturan Kop &amp; Rumus</h3>
                                    <p class="text-xs text-gray-600 truncate mt-0.5">Kepsek, tanggal, nomor &amp; bobot</p>
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-gray-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>

                        <!-- Edit Template Dokumen -->
                        <a href="template_dokumen.php" class="group flex items-center justify-between gap-3 px-4 py-4 hover:bg-gray-50 transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-lg bg-blue-50 border border-blue-200 text-blue-700 flex items-center justify-center shrink-0" aria-hidden="true">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-bold text-gray-900 text-sm">Edit Template Dokumen</h3>
                                    <p class="text-xs text-gray-600 truncate mt-0.5">Kop surat, teks &amp; live preview</p>
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-gray-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>

                        <!-- Manajemen Akun -->
                        <a href="akun.php" class="group flex items-center justify-between gap-3 px-4 py-4 hover:bg-gray-50 transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 rounded-lg bg-amber-50 border border-amber-200 text-amber-700 flex items-center justify-center shrink-0" aria-hidden="true">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 11c1.657 0 3-1.343 3-3S13.657 5 12 5s-3 1.343-3 3 1.343 3 3 3zm0 2c-3.314 0-6 2.015-6 4.5V19h12v-1.5c0-2.485-2.686-4.5-6-4.5z" />
                                    </svg>
                                </div>
                                <div class="min-w-0">
                                    <h3 class="font-bold text-gray-900 text-sm">Manajemen Akun</h3>
                                    <p class="text-xs text-gray-600 truncate mt-0.5">Kelola akun &amp; password admin</p>
                                </div>
                            </div>
                            <svg class="w-4 h-4 text-gray-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </section>
            </div>
        </div>
    </div>
</main>