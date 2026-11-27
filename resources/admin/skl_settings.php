<main class="flex-grow py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Pengaturan SKL, Transkrip &amp; Rumus Nilai</h1>
                <p class="text-sm text-gray-600 mt-1">Konfigurasi identitas sekolah, penandatangan, serta bobot pengolahan nilai sumber</p>
            </div>
            <a href="dashboard.php" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-white border border-gray-300 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50 active:bg-gray-100 transition-colors">
                &larr; Dashboard
            </a>
        </div>

        <?php if (!empty($error)): ?>
            <div role="alert" class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-6 flex items-center text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 shrink-0 text-red-700" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                </svg>
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div role="status" class="bg-primary-50 border border-primary-200 text-primary-900 px-4 py-3 rounded-lg mb-6 flex items-center text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 shrink-0 text-primary-700" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                </svg>
                Pengaturan berhasil disimpan!
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="bg-white border border-gray-200 rounded-xl overflow-hidden shadow-sm">
            <div class="p-6 space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="namaSekolah" class="block text-sm font-medium text-gray-700 mb-1">Nama Satuan Pendidikan</label>
                        <input id="namaSekolah" type="text" name="nama_sekolah" value="<?= htmlspecialchars($settings['nama_sekolah']) ?>" required
                            class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                    </div>
                    <div>
                        <label for="npsnInput" class="block text-sm font-medium text-gray-700 mb-1">NPSN</label>
                        <input id="npsnInput" type="text" name="npsn" value="<?= htmlspecialchars($settings['npsn']) ?>" required
                            class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                    </div>
                    <div>
                        <label for="kurikulumInput" class="block text-sm font-medium text-gray-700 mb-1">Kurikulum</label>
                        <input id="kurikulumInput" type="text" name="kurikulum" value="<?= htmlspecialchars($settings['kurikulum']) ?>" required
                            class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                    </div>
                    <div>
                        <label for="tahunAjaranInput" class="block text-sm font-medium text-gray-700 mb-1">Tahun Ajaran</label>
                        <input id="tahunAjaranInput" type="text" name="tahun_ajaran" value="<?= htmlspecialchars($settings['tahun_ajaran']) ?>" required
                            class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="kotaKab" class="block text-sm font-medium text-gray-700 mb-1">Kota/Kabupaten</label>
                        <input id="kotaKab" type="text" name="kota_kabupaten" value="<?= htmlspecialchars($settings['kota_kabupaten']) ?>" required
                            class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                    </div>
                    <div>
                        <label for="provinsiInput" class="block text-sm font-medium text-gray-700 mb-1">Provinsi</label>
                        <input id="provinsiInput" type="text" name="provinsi" value="<?= htmlspecialchars($settings['provinsi']) ?>" required
                            class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                    </div>
                </div>

                <hr class="border-gray-200">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="kepsekInput" class="block text-sm font-medium text-gray-700 mb-1">Nama Kepala Sekolah</label>
                        <input id="kepsekInput" type="text" name="kepala_sekolah" value="<?= htmlspecialchars($settings['kepala_sekolah']) ?>" required
                            class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                    </div>
                    <div>
                        <label for="nipKepsek" class="block text-sm font-medium text-gray-700 mb-1">NIP Kepala Sekolah</label>
                        <input id="nipKepsek" type="text" name="nip_kepala_sekolah" value="<?= htmlspecialchars($settings['nip_kepala_sekolah']) ?>" required
                            class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="tanggalSkl" class="block text-sm font-medium text-gray-700 mb-1">Tanggal SKL / Kelulusan</label>
                        <input id="tanggalSkl" type="date" name="tanggal_skl" value="<?= htmlspecialchars($settings['tanggal_skl']) ?>" required
                            class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                    </div>
                    <div>
                        <label for="tanggalTranskrip" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Transkrip Akademik</label>
                        <input id="tanggalTranskrip" type="date" name="tanggal_transkrip" value="<?= htmlspecialchars((string)($settings['tanggal_transkrip'] ?? '')) ?>"
                            class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                    </div>
                    <div>
                        <label for="tanggalTranskripIndustri" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Transkrip Industri</label>
                        <input id="tanggalTranskripIndustri" type="date" name="tanggal_transkrip_industri" value="<?= htmlspecialchars((string)($settings['tanggal_transkrip_industri'] ?? '')) ?>"
                            class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                    </div>
                </div>

                <hr class="border-gray-200">

                <div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                        <div>
                            <h2 class="text-base font-semibold text-gray-900">Penomoran Dinamis SKL &amp; Transkrip Nilai</h2>
                            <p class="text-xs text-gray-600 mt-0.5">Digunakan otomatis saat mencetak SKL &amp; Transkrip apabila nomor manual siswa dikosongkan.</p>
                        </div>
                        <div class="sm:w-60">
                            <label for="urutanPenomoran" class="sr-only">Urutan Penomoran Siswa</label>
                            <select id="urutanPenomoran" name="urutan_penomoran"
                                class="w-full min-h-[40px] px-3 py-1.5 text-xs border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                <option value="kelas_nama" <?= ($settings['urutan_penomoran'] ?? 'kelas_nama') === 'kelas_nama' ? 'selected' : '' ?>>Urut per Kelas lalu Nama</option>
                                <option value="nis" <?= ($settings['urutan_penomoran'] ?? '') === 'nis' ? 'selected' : '' ?>>Urut per NIS</option>
                                <option value="nisn" <?= ($settings['urutan_penomoran'] ?? '') === 'nisn' ? 'selected' : '' ?>>Urut per NISN</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- SKL -->
                        <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="text-sm font-semibold text-gray-900">Penomoran SKL</h3>
                                <span class="text-[11px] font-mono px-2 py-0.5 rounded bg-white border border-gray-200 text-primary-700" id="previewNomorSkl">-</span>
                            </div>
                            <div>
                                <label for="formatNomorSkl" class="block text-xs font-medium text-gray-700 mb-1">Format Nomor SKL</label>
                                <input id="formatNomorSkl" type="text" name="format_nomor_skl"
                                    value="<?= htmlspecialchars((string)($settings['format_nomor_skl'] ?? '400.3.11.1/{NO_URUT}/{TAHUN}')) ?>" required
                                    class="w-full min-h-[44px] px-3.5 py-2 text-sm font-mono border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="nomorSklAwal" class="block text-xs font-medium text-gray-700 mb-1">Nomor Awal</label>
                                    <input id="nomorSklAwal" type="number" min="0" name="nomor_skl_awal"
                                        value="<?= htmlspecialchars((string)($settings['nomor_skl_awal'] ?? 1)) ?>" required
                                        class="w-full min-h-[44px] px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                </div>
                                <div>
                                    <label for="nomorSklDigit" class="block text-xs font-medium text-gray-700 mb-1">Digit Angka (Padding)</label>
                                    <input id="nomorSklDigit" type="number" min="1" max="8" name="nomor_skl_digit"
                                        value="<?= htmlspecialchars((string)($settings['nomor_skl_digit'] ?? 3)) ?>" required
                                        class="w-full min-h-[44px] px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                </div>
                            </div>
                        </div>

                        <!-- Transkrip Nilai -->
                        <div class="bg-gray-50 border border-gray-200 rounded-xl p-4 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <h3 class="text-sm font-semibold text-gray-900">Penomoran Transkrip Nilai</h3>
                                <span class="text-[11px] font-mono px-2 py-0.5 rounded bg-white border border-gray-200 text-primary-700" id="previewNomorTranskrip">-</span>
                            </div>
                            <div>
                                <label for="formatNomorTranskrip" class="block text-xs font-medium text-gray-700 mb-1">Format Nomor Transkrip</label>
                                <input id="formatNomorTranskrip" type="text" name="format_nomor_transkrip"
                                    value="<?= htmlspecialchars((string)($settings['format_nomor_transkrip'] ?? '400.3.11.1/{NO_URUT}/{TAHUN}')) ?>" required
                                    class="w-full min-h-[44px] px-3.5 py-2 text-sm font-mono border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                            </div>
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label for="nomorTranskripAwal" class="block text-xs font-medium text-gray-700 mb-1">Nomor Awal</label>
                                    <input id="nomorTranskripAwal" type="number" min="0" name="nomor_transkrip_awal"
                                        value="<?= htmlspecialchars((string)($settings['nomor_transkrip_awal'] ?? 1029)) ?>" required
                                        class="w-full min-h-[44px] px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                </div>
                                <div>
                                    <label for="nomorTranskripDigit" class="block text-xs font-medium text-gray-700 mb-1">Digit Angka (Padding)</label>
                                    <input id="nomorTranskripDigit" type="number" min="1" max="8" name="nomor_transkrip_digit"
                                        value="<?= htmlspecialchars((string)($settings['nomor_transkrip_digit'] ?? 4)) ?>" required
                                        class="w-full min-h-[44px] px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                </div>
                            </div>
                        </div>
                    </div>

                    <p class="text-xs text-gray-600 mt-3">
                        Placeholder tersedia:
                        <code>{NO_URUT}</code>, <code>{TAHUN}</code>, <code>{BULAN}</code>, <code>{BULAN_ROMAWI}</code>, <code>{KODE_JURUSAN}</code>, <code>{KELAS}</code>, <code>{NIS}</code>, <code>{NISN}</code>.
                    </p>
                </div>

                <hr class="border-gray-200">

                <div>
                    <h2 class="text-base font-semibold text-gray-900 mb-1">Rumus Pengolahan Nilai Sumber ke SKL &amp; Transkrip</h2>
                    <p class="text-xs text-gray-600 mb-4">Untuk mapel dengan PSAJ: <code>Nilai SKL = (Bobot Rapor &times; Rata-rata Rapor) + (Bobot PSAJ &times; Nilai PSAJ)</code>. Untuk mapel non-PSAJ &amp; PKL: <code>100% Rata-rata Rapor</code>.</p>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label for="bobotRapor" class="block text-sm font-medium text-gray-700 mb-1">Bobot Rata-rata Rapor (%)</label>
                            <input type="number" step="0.01" min="0" max="100" name="bobot_rapor" id="bobotRapor"
                                value="<?= htmlspecialchars((string)$settings['bobot_rapor']) ?>" required
                                class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                        </div>
                        <div>
                            <label for="bobotPsaj" class="block text-sm font-medium text-gray-700 mb-1">Bobot Nilai PSAJ (%)</label>
                            <input type="number" step="0.01" min="0" max="100" name="bobot_psaj" id="bobotPsaj"
                                value="<?= htmlspecialchars((string)$settings['bobot_psaj']) ?>" required
                                class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                        </div>
                        <div>
                            <label for="modeNonUjian" class="block text-sm font-medium text-gray-700 mb-1">Kolom N_PSAJ Mapel Non-Ujian (Transkrip)</label>
                            <select id="modeNonUjian" name="mode_psaj_non_ujian"
                                class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-700 focus:border-primary-700 bg-white text-gray-900">
                                <option value="round_avg" <?= $settings['mode_psaj_non_ujian'] === 'round_avg' ? 'selected' : '' ?>>Pembulatan Rata-rata Rapor</option>
                                <option value="kosong" <?= $settings['mode_psaj_non_ujian'] === 'kosong' ? 'selected' : '' ?>>Kosong / Diarsir Abu-abu</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 text-right">
                <button type="submit"
                    class="inline-flex items-center justify-center min-h-[44px] px-5 py-2 text-sm bg-primary-700 hover:bg-primary-800 active:bg-primary-900 text-white font-medium rounded-lg transition-colors shadow-sm">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</main>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const r = document.getElementById('bobotRapor');
    const p = document.getElementById('bobotPsaj');
    if (r && p) {
        r.addEventListener('input', function() {
            const val = parseFloat(r.value);
            if (!isNaN(val) && val >= 0 && val <= 100) {
                p.value = (100 - val).toFixed(2).replace(/\.00$/, '');
            }
        });
        p.addEventListener('input', function() {
            const val = parseFloat(p.value);
            if (!isNaN(val) && val >= 0 && val <= 100) {
                r.value = (100 - val).toFixed(2).replace(/\.00$/, '');
            }
        });
    }

    function renderPreview(format, awal, digit, tglStr) {
        const romawi = ['I','II','III','IV','V','VI','VII','VIII','IX','X','XI','XII'];
        const d = tglStr ? new Date(tglStr + 'T00:00:00') : new Date();
        const validDate = !isNaN(d.getTime()) ? d : new Date();
        const tahun = String(validDate.getFullYear());
        const bulanIdx = validDate.getMonth();
        const bulan = String(bulanIdx + 1).padStart(2, '0');
        const bulanRomawi = romawi[bulanIdx] || 'I';
        const padLen = Math.max(1, Math.min(8, parseInt(digit, 10) || 1));
        const noUrut = String(Math.max(0, parseInt(awal, 10) || 0)).padStart(padLen, '0');

        return (format || '400.3.11.1/{NO_URUT}/{TAHUN}')
            .replace(/\{NO_URUT\}/g, noUrut)
            .replace(/\{TAHUN\}/g, tahun)
            .replace(/\{BULAN\}/g, bulan)
            .replace(/\{BULAN_ROMAWI\}/g, bulanRomawi)
            .replace(/\{KODE_JURUSAN\}/g, 'TO')
            .replace(/\{KELAS\}/g, 'XII TO 1')
            .replace(/\{NIS\}/g, '5001')
            .replace(/\{NISN\}/g, '0080000001');
    }

    function updateNomorPreviews() {
        const tglSkl = document.getElementById('tanggalSkl')?.value || '';
        const tglTr = document.getElementById('tanggalTranskrip')?.value || tglSkl;

        const prevSkl = document.getElementById('previewNomorSkl');
        if (prevSkl) {
            prevSkl.textContent = renderPreview(
                document.getElementById('formatNomorSkl')?.value,
                document.getElementById('nomorSklAwal')?.value,
                document.getElementById('nomorSklDigit')?.value,
                tglSkl
            );
        }
        const prevTr = document.getElementById('previewNomorTranskrip');
        if (prevTr) {
            prevTr.textContent = renderPreview(
                document.getElementById('formatNomorTranskrip')?.value,
                document.getElementById('nomorTranskripAwal')?.value,
                document.getElementById('nomorTranskripDigit')?.value,
                tglTr
            );
        }
    }

    ['formatNomorSkl', 'nomorSklAwal', 'nomorSklDigit', 'formatNomorTranskrip', 'nomorTranskripAwal', 'nomorTranskripDigit', 'tanggalSkl', 'tanggalTranskrip']
        .forEach(function(id) {
            const el = document.getElementById(id);
            if (el) el.addEventListener('input', updateNomorPreviews);
        });

    updateNomorPreviews();
});
</script>
