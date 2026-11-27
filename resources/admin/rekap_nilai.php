<main class="flex-grow py-6 sm:py-8">
    <div class="w-full px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Rekap Identitas &amp; Nilai Siswa</h1>
                <p class="text-sm text-gray-600 mt-1">Pemeriksaan menyeluruh identitas siswa dan nilai mata pelajaran per semester (S1-S6 &amp; PSAJ).</p>
            </div>
            <a href="dashboard.php" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-white border border-gray-300 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50 active:bg-gray-100 transition-colors self-start sm:self-auto">
                &larr; Dashboard
            </a>
        </div>

        <!-- Ringkasan -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
            <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
                <p class="text-xs font-medium text-gray-600">Siswa Ditampilkan</p>
                <p class="text-2xl font-bold text-gray-900 mt-1"><?= number_format($totalSiswa) ?></p>
            </div>
            <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
                <p class="text-xs font-medium text-gray-600">Nilai Lengkap</p>
                <p class="text-2xl font-bold text-primary-700 mt-1"><?= number_format($totalLengkap) ?></p>
            </div>
            <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
                <p class="text-xs font-medium text-gray-600">Nilai Belum Lengkap</p>
                <p class="text-2xl font-bold text-amber-700 mt-1"><?= number_format($totalBelum) ?></p>
            </div>
            <div class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
                <p class="text-xs font-medium text-gray-600">Kolom Mapel Aktif</p>
                <p class="text-2xl font-bold text-blue-700 mt-1"><?= number_format($totalMapelShown) ?></p>
            </div>
        </div>

        <!-- Filter -->
        <form method="GET" action="" class="bg-white border border-gray-200 rounded-xl p-3.5 shadow-sm">
            <div class="flex flex-wrap lg:flex-nowrap items-end gap-2">
                <div class="w-full sm:flex-1 lg:min-w-[170px]">
                    <label for="filterQ" class="block text-[11px] font-medium text-gray-600 mb-1">Cari Siswa</label>
                    <input type="text" id="filterQ" name="q" value="<?= htmlspecialchars($q) ?>"
                        placeholder="Nama, NISN, NIS, Ijazah..."
                        class="w-full min-h-[40px] px-3 py-1.5 text-xs border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                </div>

                <div class="w-[calc(50%-0.25rem)] sm:w-auto lg:w-36 shrink-0">
                    <label for="filterJurusan" class="block text-[11px] font-medium text-gray-600 mb-1">Jurusan</label>
                    <select id="filterJurusan" name="jurusan_id"
                        class="w-full min-h-[40px] px-2.5 py-1.5 text-xs border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                        <option value="">Semua</option>
                        <?php foreach ($jurusanList as $j): ?>
                            <option value="<?= (int)$j['id'] ?>" <?= ($jurusanId === (int)$j['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($j['kode_jurusan'] . ' - ' . $j['program_keahlian']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="w-[calc(50%-0.25rem)] sm:w-auto lg:w-32 shrink-0">
                    <label for="filterKelas" class="block text-[11px] font-medium text-gray-600 mb-1">Kelas</label>
                    <select id="filterKelas" name="kelas"
                        class="w-full min-h-[40px] px-2.5 py-1.5 text-xs border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                        <option value="">Semua</option>
                        <?php foreach ($kelasList as $k): ?>
                            <option value="<?= htmlspecialchars($k['kelas']) ?>" <?= ($kelas === $k['kelas']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($k['kelas']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="w-[calc(50%-0.25rem)] sm:w-auto lg:w-28 shrink-0">
                    <label for="filterStatus" class="block text-[11px] font-medium text-gray-600 mb-1">Status</label>
                    <select id="filterStatus" name="status"
                        class="w-full min-h-[40px] px-2.5 py-1.5 text-xs border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                        <option value="">Semua</option>
                        <option value="LULUS" <?= ($status === 'LULUS') ? 'selected' : '' ?>>LULUS</option>
                        <option value="TIDAK LULUS" <?= ($status === 'TIDAK LULUS') ? 'selected' : '' ?>>TIDAK LULUS</option>
                        <option value="-" <?= ($status === '-') ? 'selected' : '' ?>>Belum (-)</option>
                    </select>
                </div>

                <div class="w-[calc(50%-0.25rem)] sm:w-auto lg:w-36 shrink-0">
                    <label for="filterSemester" class="block text-[11px] font-medium text-gray-600 mb-1">Semester</label>
                    <select id="filterSemester" name="semester"
                        class="w-full min-h-[40px] px-2.5 py-1.5 text-xs border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                        <option value="all" <?= ($semester === 'all') ? 'selected' : '' ?>>Semua</option>
                        <option value="1" <?= ($semester === '1') ? 'selected' : '' ?>>Semester 1</option>
                        <option value="2" <?= ($semester === '2') ? 'selected' : '' ?>>Semester 2</option>
                        <option value="3" <?= ($semester === '3') ? 'selected' : '' ?>>Semester 3</option>
                        <option value="4" <?= ($semester === '4') ? 'selected' : '' ?>>Semester 4</option>
                        <option value="5" <?= ($semester === '5') ? 'selected' : '' ?>>Semester 5</option>
                        <option value="6" <?= ($semester === '6') ? 'selected' : '' ?>>Semester 6 (PKL)</option>
                        <option value="psaj" <?= ($semester === 'psaj') ? 'selected' : '' ?>>Nilai PSAJ</option>
                    </select>
                </div>

                <div class="w-[calc(50%-0.25rem)] sm:w-auto lg:w-32 shrink-0">
                    <label for="filterKelengkapan" class="block text-[11px] font-medium text-gray-600 mb-1">Kelengkapan</label>
                    <select id="filterKelengkapan" name="kelengkapan"
                        class="w-full min-h-[40px] px-2.5 py-1.5 text-xs border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                        <option value="">Semua</option>
                        <option value="lengkap" <?= ($kelengkapanFilter === 'lengkap') ? 'selected' : '' ?>>Sudah Lengkap</option>
                        <option value="belum" <?= ($kelengkapanFilter === 'belum') ? 'selected' : '' ?>>Belum Lengkap</option>
                    </select>
                </div>

                <div class="flex items-center gap-1.5 w-full sm:w-auto shrink-0">
                    <button type="submit"
                        class="flex-1 sm:flex-none min-h-[40px] px-3.5 py-1.5 bg-primary-700 hover:bg-primary-800 active:bg-primary-900 text-white text-xs font-medium rounded-lg shadow-sm transition-colors inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        <span>Filter</span>
                    </button>
                    <a href="rekap_nilai.php"
                        class="min-h-[40px] px-3 py-1.5 bg-white border border-gray-300 text-xs font-medium text-gray-700 rounded-lg hover:bg-gray-50 transition-colors inline-flex items-center justify-center whitespace-nowrap">
                        Reset
                    </a>
                </div>
            </div>
        </form>

        <!-- Toolbar Tabel -->
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-3 text-xs text-gray-600">
                <span>Menampilkan <strong class="text-gray-900"><?= number_format($totalSiswa) ?></strong> siswa</span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-3 h-3 rounded bg-amber-100 border border-amber-300 inline-block" aria-hidden="true"></span>
                    <span>Nilai wajib belum diisi</span>
                </span>
                <span class="inline-flex items-center gap-1.5">
                    <span class="w-3 h-3 rounded bg-red-100 border border-red-200 inline-block" aria-hidden="true"></span>
                    <span>Nilai di bawah 70</span>
                </span>
            </div>
            <button type="button" id="toggleIdentitasBtn" onclick="toggleIdentitasCols()"
                class="min-h-[40px] inline-flex items-center gap-2 px-3.5 py-1.5 bg-white border border-gray-300 text-xs font-medium text-gray-700 hover:bg-gray-50 rounded-lg transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10" />
                </svg>
                <span id="toggleIdentitasLabel">Ringkas Kolom Identitas</span>
            </button>
        </div>

        <!-- Tabel Rekap -->
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
            <?php if (empty($students)): ?>
                <div class="p-10 text-center">
                    <p class="text-sm font-medium text-gray-900">Tidak ada data siswa yang cocok dengan filter.</p>
                    <p class="text-xs text-gray-600 mt-1">Ubah kata kunci pencarian atau tekan tombol Reset untuk menampilkan semua siswa.</p>
                </div>
            <?php else: ?>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs border-collapse">
                        <thead>
                            <tr class="bg-gray-50 border-b border-gray-200 text-gray-700">
                                <th <?= $semester === 'all' ? 'rowspan="2"' : '' ?> class="px-3 py-2.5 text-center font-semibold border-r border-gray-200 w-10">No</th>
                                <th <?= $semester === 'all' ? 'rowspan="2"' : '' ?> class="px-3 py-2.5 text-left font-semibold border-r border-gray-200 whitespace-nowrap">NISN</th>
                                <th <?= $semester === 'all' ? 'rowspan="2"' : '' ?> class="col-identitas-detail px-3 py-2.5 text-left font-semibold border-r border-gray-200 whitespace-nowrap">NIS</th>
                                <th <?= $semester === 'all' ? 'rowspan="2"' : '' ?> class="sticky left-0 z-20 bg-gray-50 px-3 py-2.5 text-left font-semibold border-r border-gray-200 min-w-[180px]">Nama Siswa</th>
                                <th <?= $semester === 'all' ? 'rowspan="2"' : '' ?> class="col-identitas-detail px-3 py-2.5 text-left font-semibold border-r border-gray-200 whitespace-nowrap min-w-[160px]">TTL</th>
                                <th <?= $semester === 'all' ? 'rowspan="2"' : '' ?> class="col-identitas-detail px-3 py-2.5 text-center font-semibold border-r border-gray-200 whitespace-nowrap">JK</th>
                                <th <?= $semester === 'all' ? 'rowspan="2"' : '' ?> class="px-3 py-2.5 text-left font-semibold border-r border-gray-200 whitespace-nowrap">Kelas</th>
                                <th <?= $semester === 'all' ? 'rowspan="2"' : '' ?> class="col-identitas-detail px-3 py-2.5 text-left font-semibold border-r border-gray-200 min-w-[180px]">Program / Konsentrasi</th>
                                <th <?= $semester === 'all' ? 'rowspan="2"' : '' ?> class="col-identitas-detail px-3 py-2.5 text-left font-semibold border-r border-gray-200 whitespace-nowrap min-w-[130px]">Nama Ibu</th>
                                <th <?= $semester === 'all' ? 'rowspan="2"' : '' ?> class="col-identitas-detail px-3 py-2.5 text-left font-semibold border-r border-gray-200 whitespace-nowrap">No. Ijazah</th>
                                <th <?= $semester === 'all' ? 'rowspan="2"' : '' ?> class="col-identitas-detail px-3 py-2.5 text-left font-semibold border-r border-gray-200 whitespace-nowrap">No. SKL</th>
                                <th <?= $semester === 'all' ? 'rowspan="2"' : '' ?> class="col-identitas-detail px-3 py-2.5 text-left font-semibold border-r border-gray-200 whitespace-nowrap">No. Transkrip</th>
                                <th <?= $semester === 'all' ? 'rowspan="2"' : '' ?> class="px-3 py-2.5 text-center font-semibold border-r border-gray-200 whitespace-nowrap">Status</th>
                                <th <?= $semester === 'all' ? 'rowspan="2"' : '' ?> class="px-3 py-2.5 text-center font-semibold border-r border-gray-200 whitespace-nowrap">Kelengkapan</th>

                                <?php foreach ($displayMapels as $m): ?>
                                    <th <?= $semester === 'all' ? 'colspan="' . count($m['subcols']) . '"' : '' ?>
                                        title="<?= htmlspecialchars($m['nama_mapel']) ?>"
                                        class="px-2.5 py-2 text-center font-semibold border-r border-gray-200 whitespace-nowrap <?= !empty($m['jurusan_id']) ? 'bg-purple-50 text-purple-900' : '' ?>">
                                        <div><?= htmlspecialchars($m['kode_mapel']) ?></div>
                                        <div class="text-[10px] font-normal text-gray-600 max-w-[130px] truncate mx-auto"><?= htmlspecialchars($m['nama_mapel']) ?></div>
                                    </th>
                                <?php endforeach; ?>

                                <th <?= $semester === 'all' ? 'rowspan="2"' : '' ?> class="px-3 py-2.5 text-center font-semibold whitespace-nowrap">Aksi</th>
                            </tr>

                            <?php if ($semester === 'all' && !empty($displayMapels)): ?>
                                <tr class="bg-gray-50 border-b border-gray-200 text-[11px] text-gray-600">
                                    <?php foreach ($displayMapels as $m): ?>
                                        <?php foreach ($m['subcols'] as $sc): ?>
                                            <th class="px-2 py-1.5 text-center font-semibold border-r border-gray-200 whitespace-nowrap">
                                                <?= $sc === 'psaj' ? 'PSAJ' : 'S' . (int)$sc ?>
                                            </th>
                                        <?php endforeach; ?>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endif; ?>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            <?php foreach ($students as $idx => $s): ?>
                                <?php
                                $nisn = $s['nisn'];
                                $sJurusanId = !empty($s['jurusan_id']) ? (int)$s['jurusan_id'] : null;
                                $jkShort = ($s['jenis_kelamin'] === 'Laki-laki') ? 'L' : (($s['jenis_kelamin'] === 'Perempuan') ? 'P' : '-');
                                $ttl = trim(($s['tempat_lahir'] ?? '') . ', ' . (!empty($s['tanggal_lahir']) ? formatTanggalIndo($s['tanggal_lahir']) : ''));
                                $ttl = trim($ttl, ', ');
                                $statusVal = $s['status_kelulusan'] ?? '-';
                                if ($statusVal === 'LULUS') {
                                    $statusBadge = 'bg-primary-50 text-primary-800 border-primary-200';
                                } elseif ($statusVal === 'TIDAK LULUS') {
                                    $statusBadge = 'bg-red-50 text-red-800 border-red-200';
                                } else {
                                    $statusBadge = 'bg-gray-100 text-gray-700 border-gray-200';
                                }
                                ?>
                                <tr class="group hover:bg-gray-50 transition-colors">
                                    <td class="px-3 py-2.5 text-center text-gray-600 border-r border-gray-100"><?= $idx + 1 ?></td>
                                    <td class="px-3 py-2.5 font-mono text-gray-800 border-r border-gray-100 whitespace-nowrap"><?= htmlspecialchars($nisn) ?></td>
                                    <td class="col-identitas-detail px-3 py-2.5 font-mono text-gray-700 border-r border-gray-100 whitespace-nowrap"><?= htmlspecialchars($s['nis'] ?: '-') ?></td>
                                    <td class="sticky left-0 z-10 bg-white group-hover:bg-gray-50 px-3 py-2.5 font-medium text-gray-900 border-r border-gray-200 whitespace-nowrap"><?= htmlspecialchars($s['nama']) ?></td>
                                    <td class="col-identitas-detail px-3 py-2.5 text-gray-700 border-r border-gray-100 whitespace-nowrap"><?= htmlspecialchars($ttl ?: '-') ?></td>
                                    <td class="col-identitas-detail px-3 py-2.5 text-center text-gray-700 border-r border-gray-100"><?= htmlspecialchars($jkShort) ?></td>
                                    <td class="px-3 py-2.5 border-r border-gray-100 whitespace-nowrap">
                                        <span class="px-2 py-0.5 rounded-md bg-gray-100 text-gray-800 font-medium"><?= htmlspecialchars($s['kelas']) ?></span>
                                    </td>
                                    <td class="col-identitas-detail px-3 py-2.5 text-gray-700 border-r border-gray-100">
                                        <div class="font-medium text-gray-900 whitespace-nowrap"><?= htmlspecialchars($s['program_keahlian'] ?? '-') ?></div>
                                        <?php if (!empty($s['konsentrasi_keahlian'])): ?>
                                            <div class="text-[11px] text-gray-600 whitespace-nowrap"><?= htmlspecialchars($s['konsentrasi_keahlian']) ?></div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="col-identitas-detail px-3 py-2.5 text-gray-700 border-r border-gray-100 whitespace-nowrap"><?= htmlspecialchars($s['nama_ibu'] ?: '-') ?></td>
                                    <td class="col-identitas-detail px-3 py-2.5 font-mono text-gray-700 border-r border-gray-100 whitespace-nowrap"><?= htmlspecialchars($s['nomor_ijazah'] ?: '-') ?></td>
                                    <td class="col-identitas-detail px-3 py-2.5 font-mono text-gray-700 border-r border-gray-100 whitespace-nowrap"><?= htmlspecialchars($s['_nomor_skl_efektif'] ?: '-') ?></td>
                                    <td class="col-identitas-detail px-3 py-2.5 font-mono text-gray-700 border-r border-gray-100 whitespace-nowrap"><?= htmlspecialchars($s['_nomor_transkrip_efektif'] ?: '-') ?></td>
                                    <td class="px-3 py-2.5 text-center border-r border-gray-100 whitespace-nowrap">
                                        <span class="inline-block px-2 py-0.5 text-[11px] font-semibold rounded-md border <?= $statusBadge ?>">
                                            <?= htmlspecialchars($statusVal) ?>
                                        </span>
                                    </td>
                                    <td class="px-3 py-2.5 text-center border-r border-gray-200 whitespace-nowrap">
                                        <span class="inline-block px-2 py-0.5 text-[11px] font-semibold rounded-md border <?= $s['_is_complete'] ? 'bg-primary-50 text-primary-800 border-primary-200' : 'bg-amber-50 text-amber-900 border-amber-200' ?>">
                                            <?= (int)$s['_filled'] ?>/<?= (int)$s['_expected'] ?>
                                        </span>
                                    </td>

                                    <?php foreach ($displayMapels as $m): ?>
                                        <?php
                                        $mId = (int)$m['id'];
                                        $mJurusanId = !empty($m['jurusan_id']) ? (int)$m['jurusan_id'] : null;
                                        $isApplicable = ($mJurusanId === null || $mJurusanId === $sJurusanId);
                                        ?>
                                        <?php foreach ($m['subcols'] as $sc): ?>
                                            <?php if (!$isApplicable): ?>
                                                <td class="px-2 py-2.5 text-center text-gray-400 border-r border-gray-100" title="Bukan mapel jurusan siswa">-</td>
                                            <?php else: ?>
                                                <?php
                                                if ($sc === 'psaj') {
                                                    $val = $psajMap[$nisn][$mId] ?? null;
                                                } else {
                                                    $val = $raporMap[$nisn][$mId][(int)$sc] ?? null;
                                                }
                                                $hasVal = ($val !== null && $val !== '');
                                                ?>
                                                <?php if ($hasVal): ?>
                                                    <?php $isLow = ((float)$val < 70); ?>
                                                    <td class="px-2 py-2.5 text-center font-mono border-r border-gray-100 <?= $isLow ? 'font-semibold bg-red-50 text-red-700' : 'font-medium text-gray-900' ?>" <?= $isLow ? ' title="Nilai di bawah 70"' : '' ?>>
                                                        <?= htmlspecialchars(formatNilai($val)) ?>
                                                    </td>
                                                <?php else: ?>
                                                    <td class="px-2 py-2.5 text-center font-mono bg-amber-50 text-amber-800 border-r border-gray-100" title="Belum diisi">-</td>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    <?php endforeach; ?>

                                    <td class="px-3 py-2.5 text-center whitespace-nowrap">
                                        <a href="skl_nilai.php?nisn=<?= urlencode($nisn) ?>"
                                            class="inline-flex items-center justify-center min-h-[34px] px-2.5 py-1 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 rounded-lg text-xs font-medium transition-colors">
                                            Edit Nilai
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</main>

<script>
    function toggleIdentitasCols() {
        var cols = document.querySelectorAll('.col-identitas-detail');
        var label = document.getElementById('toggleIdentitasLabel');
        var isHidden = false;
        cols.forEach(function(el) {
            isHidden = el.classList.toggle('hidden');
        });
        if (label) {
            label.textContent = isHidden ? 'Tampilkan Semua Identitas' : 'Ringkas Kolom Identitas';
        }
    }
</script>