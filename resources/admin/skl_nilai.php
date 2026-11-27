<main class="flex-grow py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Input Nilai Sumber &amp; Preview SKL</h1>
                <p class="text-sm text-gray-600 mt-1">
                    Siswa: <span class="font-bold text-gray-900"><?= htmlspecialchars($siswa['nama']) ?></span>
                    (<?= htmlspecialchars($siswa['nisn']) ?>) &bull;
                    <span class="text-primary-800 font-medium"><?= htmlspecialchars($siswa['program_keahlian']) ?></span>
                </p>
            </div>
            <a href="siswa.php" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-white border border-gray-300 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50 active:bg-gray-100 transition-colors">
                &larr; Kembali ke Daftar Siswa
            </a>
        </div>

        <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
            <div role="status" class="bg-primary-50 border border-primary-200 text-primary-900 px-4 py-4 rounded-xl mb-6 shadow-sm">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div class="flex items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-primary-700 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span class="font-medium text-base">Nilai sumber berhasil disimpan &amp; nilai SKL otomatis diperbarui!</span>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <a href="<?= base_url('generate_skl.php?nisn=' . urlencode($siswa['nisn'])) ?>" target="_blank" class="inline-flex items-center justify-center min-h-[44px] bg-primary-700 hover:bg-primary-800 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm">
                            Cetak SKL
                        </a>
                        <a href="<?= base_url('generate_transkrip_nilai.php?nisn=' . urlencode($siswa['nisn'])) ?>" target="_blank" class="inline-flex items-center justify-center min-h-[44px] bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm">
                            Transkrip Nilai
                        </a>
                        <a href="<?= base_url('generate_transkrip.php?nisn=' . urlencode($siswa['nisn'])) ?>" target="_blank" class="inline-flex items-center justify-center min-h-[44px] bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 px-4 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm">
                            Transkrip Industri
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-6">
            <!-- Data Identitas Tambahan -->
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4 border-b border-gray-100 pb-2">Identitas Tambahan</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div>
                        <label for="nisInput" class="block text-sm font-medium text-gray-700 mb-1">NIS (Nomor Induk Siswa)</label>
                        <input id="nisInput" type="text" name="nis" value="<?= htmlspecialchars($siswa['nis'] ?? '') ?>" placeholder="Sesuai Buku Induk"
                            class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                    </div>
                    <div>
                        <label for="konsentrasiInput" class="block text-sm font-medium text-gray-700 mb-1">Konsentrasi Keahlian</label>
                        <input id="konsentrasiInput" type="text" name="konsentrasi_keahlian" value="<?= htmlspecialchars($siswa['konsentrasi_keahlian'] ?? $siswa['program_keahlian']) ?>"
                            class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                    </div>
                    <div>
                        <label for="nomorSklInput" class="block text-sm font-medium text-gray-700 mb-1">Nomor SKL <span class="text-xs text-gray-600">(opsional)</span></label>
                        <input id="nomorSklInput" type="text" name="nomor_skl" value="<?= htmlspecialchars($siswa['nomor_skl'] ?? '') ?>" placeholder="Otomatis dari Pengaturan"
                            class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                    </div>
                    <div>
                        <label for="nomorTranskripInput" class="block text-sm font-medium text-gray-700 mb-1">Nomor Transkrip Nilai <span class="text-xs text-gray-600">(opsional)</span></label>
                        <input id="nomorTranskripInput" type="text" name="nomor_transkrip" value="<?= htmlspecialchars($siswa['nomor_transkrip'] ?? '') ?>" placeholder="Otomatis dari Pengaturan"
                            class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                    </div>
                </div>
            </div>

            <!-- Input Nilai Sumber + Preview Hasil Olahan SKL -->
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">
                <div class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h2 class="text-lg font-medium text-gray-900">Nilai Sumber (Rapor S1-S6 &amp; N_PSAJ)</h2>
                        <p class="text-xs text-gray-600">
                            Rumus SKL aktif: Mapel PSAJ = <strong><?= (float)$settings['bobot_rapor'] ?>% Rapor + <?= (float)$settings['bobot_psaj'] ?>% PSAJ</strong> &bull; Mapel Non-PSAJ &amp; PKL = <strong>100% Rata-rata Rapor</strong> &bull; Semester 6 khusus PKL.
                        </p>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm" id="nilaiSumberTable"
                        data-bobot-rapor="<?= (float)$settings['bobot_rapor'] ?>"
                        data-bobot-psaj="<?= (float)$settings['bobot_psaj'] ?>">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-gray-600 font-bold uppercase text-[11px] tracking-wider">
                                <th class="px-4 py-3 text-left min-w-[220px]">Mata Pelajaran</th>
                                <th class="px-1.5 py-3 text-center w-16">S1</th>
                                <th class="px-1.5 py-3 text-center w-16">S2</th>
                                <th class="px-1.5 py-3 text-center w-16">S3</th>
                                <th class="px-1.5 py-3 text-center w-16">S4</th>
                                <th class="px-1.5 py-3 text-center w-16">S5</th>
                                <th class="px-1.5 py-3 text-center w-16 bg-amber-50 text-amber-900">S6 (PKL)</th>
                                <th class="px-1.5 py-3 text-center w-20 bg-primary-50 text-primary-900">N_PSAJ</th>
                                <th class="px-2 py-3 text-center w-20 bg-gray-100 text-gray-700">Rata Rapor</th>
                                <th class="px-2 py-3 text-center w-24 bg-primary-50 text-primary-900">Nilai SKL (Auto)</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php
                            $currentKategori = '';
                            foreach ($mapels as $m):
                                if ($currentKategori !== $m['kategori']):
                                    $currentKategori = $m['kategori'];
                            ?>
                                    <tr class="bg-gray-50">
                                        <td colspan="10" class="px-4 py-2 font-bold text-gray-600 text-xs uppercase">
                                            <?= $currentKategori === 'Muatan Lokal' ? 'Muatan Lokal' : 'Mata Pelajaran ' . $currentKategori ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <tr class="hover:bg-gray-50 transition-colors mapel-row"
                                    data-has-psaj="<?= $m['has_psaj'] ?>">
                                    <td class="px-4 py-2 font-medium text-gray-800">
                                        <?= htmlspecialchars($m['nama_mapel']) ?>
                                        <?php if ($m['is_pilihan'] === 1): ?>
                                            <span class="ml-1 px-1.5 py-0.5 text-[11px] font-semibold bg-primary-50 border border-primary-200 text-primary-800 rounded-md">Pilihan Jurusan</span>
                                        <?php endif; ?>
                                        <?php if ($m['is_pkl'] === 1): ?>
                                            <span class="ml-1 px-1.5 py-0.5 text-[11px] font-semibold bg-amber-100 text-amber-900 rounded-md">PKL</span>
                                        <?php endif; ?>
                                    </td>

                                    <?php for ($i = 1; $i <= 6; $i++):
                                        $isActiveSem = in_array($i, $m['semesters_aktif'], true);
                                        $val = $m['rapor'][$i];
                                    ?>
                                        <td class="px-1 py-2 text-center <?= $i === 6 ? 'bg-amber-50/40' : '' ?> <?= !$isActiveSem ? 'bg-gray-100' : '' ?>">
                                            <?php if ($isActiveSem): ?>
                                                <input type="number" step="0.01" min="0" max="100"
                                                    aria-label="<?= htmlspecialchars($m['nama_mapel']) ?> Semester <?= $i ?>"
                                                    name="rapor[<?= $m['id'] ?>][<?= $i ?>]"
                                                    value="<?= $val !== null ? htmlspecialchars((string)$val) : '' ?>"
                                                    class="rapor-input w-full min-h-[38px] px-1.5 py-1.5 text-center text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-700 focus:border-primary-700 bg-white text-gray-900">
                                            <?php else: ?>
                                                <span class="text-xs text-gray-600 select-none" aria-hidden="true">-</span>
                                            <?php endif; ?>
                                        </td>
                                    <?php endfor; ?>

                                    <td class="px-1 py-2 text-center <?= $m['has_psaj'] === 1 ? 'bg-primary-50/30' : 'bg-gray-100' ?>">
                                        <?php if ($m['has_psaj'] === 1): ?>
                                            <input type="number" step="0.01" min="0" max="100"
                                                aria-label="N_PSAJ <?= htmlspecialchars($m['nama_mapel']) ?>"
                                                name="nilai_psaj[<?= $m['id'] ?>]"
                                                value="<?= $m['nilai_psaj'] !== null ? htmlspecialchars((string)$m['nilai_psaj']) : '' ?>"
                                                class="psaj-input w-full min-h-[38px] px-1.5 py-1.5 text-center text-sm border border-primary-300 rounded-lg focus:ring-2 focus:ring-primary-700 focus:border-primary-700 bg-white text-gray-900">
                                        <?php else: ?>
                                            <span class="text-[11px] text-gray-600 select-none">Non-PSAJ</span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="px-2 py-2 text-center bg-gray-50 font-mono text-xs text-gray-700 rata-rapor-cell">
                                        <?= $m['rata_rapor'] !== null ? number_format($m['rata_rapor'], 2, ',', '.') : '-' ?>
                                    </td>
                                    <td class="px-2 py-2 text-center bg-primary-50/40 font-mono text-sm font-bold text-primary-800 nilai-skl-cell">
                                        <?= $m['nilai_skl'] !== null ? number_format($m['nilai_skl'], 2, ',', '.') : '-' ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="bg-primary-50 border-t-2 border-primary-200 font-bold text-gray-900">
                                <td colspan="9" class="px-4 py-3 text-right text-xs uppercase tracking-wider">Rata-rata Nilai SKL Keseluruhan</td>
                                <td class="px-2 py-3 text-center font-mono text-base text-primary-900" id="rataRataSklTotal">
                                    <?= number_format($rataRataSkl, 2, ',', '.') ?>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 text-right">
                    <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-6 py-2.5 bg-primary-700 hover:bg-primary-800 active:bg-primary-900 text-white text-sm font-medium rounded-lg transition-colors shadow-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path d="M7.707 10.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V4a1 1 0 10-2 0v7.586l-1.293-1.293z" />
                            <path d="M5 5a2 2 0 00-2 2v8a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-1.586l-1 1H5z" />
                        </svg>
                        Simpan Nilai Sumber
                    </button>
                </div>
            </div>
        </form>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const table = document.getElementById('nilaiSumberTable');
    if (!table) return;
    const bobotRapor = parseFloat(table.dataset.bobotRapor) || 60;
    const bobotPsaj = parseFloat(table.dataset.bobotPsaj) || 40;

    function formatIdNum(num) {
        return num.toFixed(2).replace('.', ',');
    }

    function recalcAll() {
        let sumSkl = 0;
        let countSkl = 0;

        table.querySelectorAll('tbody tr.mapel-row').forEach(row => {
            const hasPsaj = Number(row.dataset.hasPsaj) === 1;
            const raporInputs = row.querySelectorAll('.rapor-input');
            const psajInput = row.querySelector('.psaj-input');
            const rataCell = row.querySelector('.rata-rapor-cell');
            const sklCell = row.querySelector('.nilai-skl-cell');

            let sum = 0;
            let cnt = 0;
            raporInputs.forEach(inp => {
                const v = parseFloat(inp.value);
                if (!isNaN(v)) {
                    sum += v;
                    cnt++;
                }
            });

            const rata = cnt > 0 ? Math.round((sum / cnt) * 100) / 100 : null;
            rataCell.textContent = rata !== null ? formatIdNum(rata) : '-';

            let skl = null;
            if (rata !== null) {
                if (hasPsaj) {
                    const p = psajInput ? parseFloat(psajInput.value) : NaN;
                    if (!isNaN(p)) {
                        skl = Math.round(((bobotRapor / 100) * rata + (bobotPsaj / 100) * p) * 100) / 100;
                    }
                } else {
                    skl = rata;
                }
            }

            sklCell.textContent = skl !== null ? formatIdNum(skl) : '-';
            if (skl !== null) {
                sumSkl += skl;
                countSkl++;
            }
        });

        const totalEl = document.getElementById('rataRataSklTotal');
        if (totalEl) {
            totalEl.textContent = countSkl > 0 ? formatIdNum(Math.round((sumSkl / countSkl) * 100) / 100) : '0,00';
        }
    }

    table.addEventListener('input', function(e) {
        if (e.target.classList.contains('rapor-input') || e.target.classList.contains('psaj-input')) {
            recalcAll();
        }
    });
});
</script>
