<main class="flex-grow py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Transkrip Nilai</h1>
                <p class="text-sm text-gray-600 mt-1">Cetak Transkrip Nilai Akademik per kelas (diolah otomatis dari nilai sumber &amp; mapel pilihan jurusan)</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="dashboard.php" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-white border border-gray-300 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50 active:bg-gray-100 transition-colors">
                    &larr; Dashboard
                </a>
            </div>
        </div>

        <!-- Filter Kelas -->
        <div class="bg-white border border-gray-200 rounded-xl p-6 mb-6 shadow-sm">
            <form action="" method="GET" class="flex flex-col md:flex-row items-stretch md:items-end gap-3">
                <div class="flex-grow">
                    <label for="kelasFilterNilai" class="block text-sm font-medium text-gray-700 mb-1">Pilih Kelas</label>
                    <select id="kelasFilterNilai" name="kelas" required onchange="this.form.submit()"
                        class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-700 focus:border-primary-700 bg-white text-gray-900">
                        <option value="">-- Pilih Kelas --</option>
                        <?php foreach ($kelasList as $k): ?>
                            <option value="<?= htmlspecialchars($k['kelas']) ?>" <?= $kelas == $k['kelas'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($k['kelas']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="w-full md:w-auto">
                    <button type="submit"
                        class="w-full md:w-auto min-h-[44px] inline-flex items-center justify-center px-4 py-2 text-sm bg-primary-700 hover:bg-primary-800 active:bg-primary-900 text-white font-medium rounded-lg transition-colors shadow-sm">
                        Tampilkan Siswa
                    </button>
                </div>
            </form>
        </div>

        <?php if ($kelas): ?>
            <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-medium text-gray-900">Daftar Siswa Kelas: <?= htmlspecialchars($kelas) ?></h2>
                        <p class="text-sm text-gray-600">Hanya menampilkan siswa dengan status <strong>LULUS</strong></p>
                    </div>
                    <div>
                        <a href="../generate_transkrip_nilai.php?kelas=<?= urlencode($kelas) ?>" target="_blank" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-primary-700 hover:bg-primary-800 active:bg-primary-900 text-white text-sm font-medium rounded-lg transition-colors shadow-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                            </svg>
                            Cetak Semua (Kelas <?= htmlspecialchars($kelas) ?>)
                        </a>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-left">
                                <th class="px-3 py-3 text-xs font-medium text-gray-600 uppercase w-12 text-center">No</th>
                                <th class="px-3 py-3 text-xs font-medium text-gray-600 uppercase w-32">NISN</th>
                                <th class="px-3 py-3 text-xs font-medium text-gray-600 uppercase">Nama Siswa</th>
                                <th class="px-3 py-3 text-center text-xs font-medium text-gray-600 uppercase w-36">Nilai Sumber</th>
                                <th class="px-3 py-3 text-center text-xs font-medium text-gray-600 uppercase w-56">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php if (empty($siswa)): ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center text-gray-600 italic">Tidak ada siswa lulus di kelas ini.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($siswa as $index => $s):
                                    $kel = $kelengkapan[$s['nisn']] ?? ['total_mapel' => 0, 'mapel_lengkap' => 0, 'is_lengkap' => false];
                                ?>
                                    <tr class="hover:bg-gray-50 transition-colors border-b border-gray-100 last:border-0">
                                        <td class="px-3 py-2 text-xs text-center text-gray-600"><?= $index + 1 ?></td>
                                        <td class="px-3 py-2 text-xs font-mono text-gray-700"><?= htmlspecialchars($s['nisn']) ?></td>
                                        <td class="px-3 py-2 text-sm font-medium text-gray-900"><?= htmlspecialchars($s['nama']) ?></td>
                                        <td class="px-3 py-2 text-center">
                                            <?php if ($kel['is_lengkap']): ?>
                                                <span class="inline-flex items-center px-2 py-0.5 text-xs font-semibold bg-primary-50 border border-primary-200 text-primary-800 rounded-md">
                                                    Lengkap (<?= $kel['mapel_lengkap'] ?>/<?= $kel['total_mapel'] ?>)
                                                </span>
                                            <?php else: ?>
                                                <span class="inline-flex items-center px-2 py-0.5 text-xs font-semibold bg-amber-100 text-amber-900 rounded-md">
                                                    <?= $kel['mapel_lengkap'] ?>/<?= $kel['total_mapel'] ?> Mapel
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-3 py-2 text-center">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <a href="skl_nilai.php?nisn=<?= urlencode($s['nisn']) ?>" class="inline-flex items-center justify-center whitespace-nowrap min-h-[36px] px-3 py-1.5 bg-white text-gray-700 text-xs font-medium rounded-lg hover:bg-gray-50 transition-colors border border-gray-300">
                                                    Input Sumber
                                                </a>
                                                <a href="../generate_transkrip_nilai.php?nisn=<?= urlencode($s['nisn']) ?>" target="_blank" class="inline-flex items-center justify-center whitespace-nowrap min-h-[36px] px-3 py-1.5 bg-primary-50 text-primary-800 text-xs font-medium rounded-lg hover:bg-primary-100 transition-colors border border-primary-200">
                                                    Cetak Nilai
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center py-20 bg-white border border-dashed border-gray-300 rounded-xl shadow-sm">
                <svg class="mx-auto h-12 w-12 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <h2 class="mt-2 text-sm font-medium text-gray-900">Belum ada kelas dipilih</h2>
                <p class="mt-1 text-sm text-gray-600">Silakan pilih kelas untuk menampilkan daftar siswa yang akan dicetak Transkrip Nilai-nya.</p>
            </div>
        <?php endif; ?>
    </div>
</main>
