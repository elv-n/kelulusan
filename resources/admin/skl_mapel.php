<main class="flex-grow py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Struktur Mata Pelajaran &amp; Kurikulum</h1>
                <p class="text-sm text-gray-600 mt-1">Atur mapel bersama, mapel pilihan khusus per jurusan, status PSAJ, dan semester aktif (Semester 6 khusus PKL)</p>
            </div>
            <a href="dashboard.php" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-white border border-gray-300 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50 active:bg-gray-100 transition-colors">
                &larr; Dashboard
            </a>
        </div>

        <?php if (!empty($flashError)): ?>
            <div role="alert" class="mb-6 px-4 py-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-900 flex items-start gap-3">
                <svg class="w-5 h-5 text-red-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <span><?= htmlspecialchars($flashError) ?></span>
            </div>
        <?php endif; ?>
        <?php if (!empty($flashSuccess)): ?>
            <div role="status" class="mb-6 px-4 py-3 bg-primary-50 border border-primary-200 rounded-lg text-sm text-primary-900 flex items-start gap-3">
                <svg class="w-5 h-5 text-primary-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span><?= htmlspecialchars($flashSuccess) ?></span>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            <!-- Form Tambah / Edit -->
            <div class="lg:col-span-4">
                <form action="" method="POST" id="mapelForm" class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm sticky top-20">
                    <h2 id="formTitle" class="text-lg font-medium text-gray-900 mb-4">Tambah Mata Pelajaran</h2>
                    <input type="hidden" name="id" id="mapelId">
                    <input type="hidden" name="redirect_jurusan_id" value="<?= htmlspecialchars((string)($selectedJurusanId ?? '')) ?>">

                    <div class="space-y-4">
                        <div>
                            <label for="scopeMapel" class="block text-sm font-medium text-gray-700 mb-1">Lingkup Mapel</label>
                            <select name="scope" id="scopeMapel" onchange="toggleScope()" class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                <option value="common">Mapel Bersama (Semua Jurusan)</option>
                                <option value="jurusan">Mapel Pilihan Khusus Jurusan</option>
                            </select>
                        </div>

                        <div id="jurusanSelectWrap" class="hidden">
                            <label for="jurusanIdMapel" class="block text-sm font-medium text-gray-700 mb-1">Jurusan</label>
                            <select name="jurusan_id" id="jurusanIdMapel" class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                <?php foreach ($jurusanList as $j): ?>
                                    <option value="<?= $j['id'] ?>" <?= $selectedJurusanId === (int)$j['id'] ? 'selected' : '' ?>>
                                        [<?= htmlspecialchars($j['kode_jurusan']) ?>] <?= htmlspecialchars($j['program_keahlian']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="grid grid-cols-3 gap-3">
                            <div class="col-span-1">
                                <label for="kodeMapel" class="block text-sm font-medium text-gray-700 mb-1">Kode Unik</label>
                                <input type="text" name="kode_mapel" id="kodeMapel" placeholder="PIL_TO_1"
                                    class="w-full min-h-[44px] px-3 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 uppercase focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                            </div>
                            <div class="col-span-2">
                                <label for="urutanMapel" class="block text-sm font-medium text-gray-700 mb-1">Urutan Tampil</label>
                                <input type="number" name="urutan" id="urutanMapel" value="<?= count($commonMapels) + 1 ?>" required
                                    class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                            </div>
                        </div>

                        <div>
                            <label for="namaMapel" class="block text-sm font-medium text-gray-700 mb-1">Nama Mata Pelajaran</label>
                            <input type="text" name="nama_mapel" id="namaMapel" required
                                class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                        </div>

                        <div>
                            <label for="parentLabel" class="block text-sm font-medium text-gray-700 mb-1">Label Induk di SKL <span class="text-xs text-gray-600">(opsional)</span></label>
                            <input type="text" name="parent_label" id="parentLabel" placeholder="Contoh: Seni dan Budaya"
                                class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                        </div>

                        <div>
                            <label for="kategoriMapel" class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                            <select name="kategori" id="kategoriMapel" required class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                <option value="Umum">Mata Pelajaran Umum</option>
                                <option value="Kejuruan" selected>Mata Pelajaran Kejuruan</option>
                                <option value="Muatan Lokal">Muatan Lokal</option>
                            </select>
                        </div>

                        <div class="space-y-2 pt-1">
                            <label for="hasPsaj" class="flex items-center gap-2.5 min-h-[36px] text-sm text-gray-700">
                                <input type="checkbox" name="has_psaj" id="hasPsaj" value="1" checked class="w-4 h-4 rounded border-gray-300 text-primary-700 focus:ring-primary-700">
                                <span>Ikut Ujian PSAJ (N_PSAJ)</span>
                            </label>
                            <label id="isPklWrap" for="isPkl" class="flex items-center gap-2.5 min-h-[36px] text-sm text-gray-700">
                                <input type="checkbox" name="is_pkl" id="isPkl" value="1" onchange="togglePklRule()" class="w-4 h-4 rounded border-gray-300 text-primary-700 focus:ring-primary-700">
                                <span>Mapel PKL (Khusus Semester 6)</span>
                            </label>
                        </div>

                        <div>
                            <span class="block text-sm font-medium text-gray-700 mb-2">Semester Aktif</span>
                            <div class="grid grid-cols-6 gap-1.5">
                                <?php for ($s = 1; $s <= 6; $s++): ?>
                                    <label for="semCheck<?= $s ?>" class="flex flex-col items-center justify-center min-h-[44px] p-1.5 border border-gray-200 rounded-lg hover:bg-gray-50 text-xs text-gray-700">
                                        <input type="checkbox" name="semesters[]" value="<?= $s ?>" class="sem-check mb-1 w-4 h-4 rounded border-gray-300 text-primary-700"
                                            id="semCheck<?= $s ?>" <?= $s <= 5 ? 'checked' : '' ?> <?= $s === 6 ? 'disabled' : '' ?>>
                                        <span class="font-semibold">S<?= $s ?></span>
                                    </label>
                                <?php endfor; ?>
                            </div>
                            <p class="text-xs text-gray-600 mt-1.5">Catatan: S6 otomatis aktif hanya jika opsi Mapel PKL dicentang.</p>
                        </div>

                        <div class="flex flex-col gap-2 pt-2">
                            <button type="submit" name="add" id="submitBtn" class="w-full min-h-[44px] inline-flex items-center justify-center px-4 py-2 bg-primary-700 hover:bg-primary-800 active:bg-primary-900 text-white text-sm font-medium rounded-lg transition-colors">
                                Tambah Mapel
                            </button>
                            <button type="button" id="cancelBtn" onclick="resetForm()" class="hidden w-full min-h-[44px] inline-flex items-center justify-center px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 active:bg-gray-100 transition-colors">
                                Batal
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Daftar Mapel -->
            <div class="lg:col-span-8 space-y-8">
                <!-- Bagian 1: Mapel Pilihan per Jurusan -->
                <div id="mapel-pilihan" class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden scroll-mt-20">
                    <div class="px-5 py-4 bg-primary-50 border-b border-primary-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h2 class="text-base font-semibold text-gray-900">Mapel Pilihan Khusus per Jurusan</h2>
                            <p class="text-xs text-gray-700">Setiap jurusan dapat memiliki nama &amp; jumlah mapel pilihan berbeda (1, 2, atau lebih, di Kelas X maupun XI-XII).</p>
                        </div>
                        <form method="GET" class="flex flex-wrap items-center gap-2">
                            <label for="filterJurusanMapel" class="sr-only">Filter Jurusan</label>
                            <select id="filterJurusanMapel" name="jurusan_id" onchange="this.form.submit()" class="min-h-[40px] px-3 py-1.5 text-xs font-medium border border-gray-300 rounded-lg bg-white text-gray-900">
                                <?php foreach ($jurusanList as $j): ?>
                                    <option value="<?= $j['id'] ?>" <?= $selectedJurusanId === (int)$j['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($j['kode_jurusan']) ?> - <?= htmlspecialchars($j['program_keahlian']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <button type="button" onclick="prepareAddPilihan(<?= (int)$selectedJurusanId ?>)"
                                class="min-h-[40px] px-3.5 py-1.5 bg-primary-700 hover:bg-primary-800 active:bg-primary-900 text-white text-xs font-medium rounded-lg whitespace-nowrap transition-colors">
                                + Pilihan Jurusan
                            </button>
                        </form>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200 text-xs text-gray-600 uppercase">
                                    <th class="px-4 py-2.5 text-left w-16">Urut</th>
                                    <th class="px-4 py-2.5 text-left">Kode &amp; Nama Mapel</th>
                                    <th class="px-4 py-2.5 text-left">Semester</th>
                                    <th class="px-4 py-2.5 text-center">PSAJ</th>
                                    <th class="px-4 py-2.5 text-center w-36">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php if (empty($jurusanMapels)): ?>
                                    <tr>
                                        <td colspan="5" class="px-4 py-6 text-center text-gray-600 text-xs italic">Belum ada mapel pilihan untuk jurusan ini. Klik "+ Pilihan Jurusan" untuk menambahkan.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($jurusanMapels as $row): ?>
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-4 py-2.5 text-gray-700"><?= $row['urutan'] ?></td>
                                            <td class="px-4 py-2.5">
                                                <div class="font-medium text-gray-900"><?= htmlspecialchars($row['nama_mapel']) ?></div>
                                                <div class="text-xs font-mono text-gray-600"><?= htmlspecialchars($row['kode_mapel']) ?> &bull; <?= htmlspecialchars($row['kategori']) ?></div>
                                            </td>
                                            <td class="px-4 py-2.5">
                                                <div class="flex flex-wrap gap-1">
                                                    <?php foreach ($row['semesters'] as $s): ?>
                                                        <span class="px-1.5 py-0.5 text-[11px] font-semibold bg-primary-50 border border-primary-200 text-primary-800 rounded-md">S<?= $s ?></span>
                                                    <?php endforeach; ?>
                                                </div>
                                            </td>
                                            <td class="px-4 py-2.5 text-center">
                                                <span class="px-2 py-0.5 text-[11px] font-semibold rounded-md <?= $row['has_psaj'] ? 'bg-primary-50 text-primary-800 border border-primary-200' : 'bg-gray-100 text-gray-700' ?>">
                                                    <?= $row['has_psaj'] ? 'Ya' : 'Tidak' ?>
                                                </span>
                                            </td>
                                            <td class="px-4 py-2.5 text-center">
                                                <div class="flex items-center justify-center gap-1.5">
                                                    <button type="button" onclick='editMapel(<?= json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                                                        class="min-h-[34px] px-2.5 py-1 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 text-xs font-medium rounded-lg">Edit</button>
                                                    <form action="" method="POST" onsubmit="return confirmDeleteMapel(event, this, 'Hapus mapel pilihan ini? Semua nilai terkait akan terhapus.')">
                                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                        <input type="hidden" name="redirect_jurusan_id" value="<?= (int)$selectedJurusanId ?>">
                                                        <input type="hidden" name="delete" value="1">
                                                        <button type="submit" class="min-h-[34px] px-2.5 py-1 bg-red-50 border border-red-200 text-red-800 hover:bg-red-100 text-xs font-medium rounded-lg">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Bagian 2: Mapel Bersama (Semua Jurusan) -->
                <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="px-5 py-4 bg-gray-50 border-b border-gray-200">
                        <h2 class="text-base font-semibold text-gray-900">Mapel Bersama (Berlaku Semua Jurusan)</h2>
                        <p class="text-xs text-gray-600">Seret ikon garis untuk mengubah urutan tampil di SKL &amp; Transkrip.</p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200 text-xs text-gray-600 uppercase">
                                    <th class="px-3 py-2.5 w-8"><span class="sr-only">Urutkan</span></th>
                                    <th class="px-3 py-2.5 text-left w-14">Urut</th>
                                    <th class="px-3 py-2.5 text-left">Kode &amp; Nama Mapel</th>
                                    <th class="px-3 py-2.5 text-left">Semester</th>
                                    <th class="px-3 py-2.5 text-center">PSAJ</th>
                                    <th class="px-3 py-2.5 text-center w-36">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="sortable-mapel" class="divide-y divide-gray-100">
                                <?php foreach ($commonMapels as $row): ?>
                                    <tr class="hover:bg-gray-50 transition-colors" data-id="<?= $row['id'] ?>">
                                        <td class="px-3 py-2.5 text-center cursor-move text-gray-600">
                                            <svg class="w-4 h-4 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8h16M4 16h16"></path>
                                            </svg>
                                        </td>
                                        <td class="px-3 py-2.5 text-gray-700 mapel-urutan"><?= $row['urutan'] ?></td>
                                        <td class="px-3 py-2.5">
                                            <div class="font-medium text-gray-900">
                                                <?= htmlspecialchars($row['nama_mapel']) ?>
                                                <?php if ($row['is_pkl']): ?>
                                                    <span class="ml-1 px-1.5 py-0.5 text-[11px] font-semibold bg-amber-100 text-amber-900 rounded-md">PKL</span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="text-xs text-gray-600">
                                                <span class="font-mono"><?= htmlspecialchars($row['kode_mapel']) ?></span> &bull; <?= htmlspecialchars($row['kategori']) ?>
                                                <?php if (!empty($row['parent_label'])): ?>
                                                    &bull; Induk: <?= htmlspecialchars($row['parent_label']) ?>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="px-3 py-2.5">
                                            <div class="flex flex-wrap gap-1">
                                                <?php foreach ($row['semesters'] as $s): ?>
                                                    <span class="px-1.5 py-0.5 text-[11px] font-semibold <?= $s === 6 ? 'bg-amber-100 text-amber-900' : 'bg-gray-100 text-gray-700' ?> rounded-md">S<?= $s ?></span>
                                                <?php endforeach; ?>
                                            </div>
                                        </td>
                                        <td class="px-3 py-2.5 text-center">
                                            <span class="px-2 py-0.5 text-[11px] font-semibold rounded-md <?= $row['has_psaj'] ? 'bg-primary-50 text-primary-800 border border-primary-200' : 'bg-gray-100 text-gray-700' ?>">
                                                <?= $row['has_psaj'] ? 'Ya' : 'Tidak' ?>
                                            </span>
                                        </td>
                                        <td class="px-3 py-2.5 text-center">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <button type="button" onclick='editMapel(<?= json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                                                    class="min-h-[34px] px-2.5 py-1 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 text-xs font-medium rounded-lg">Edit</button>
                                                <form action="" method="POST" onsubmit="return confirmDeleteMapel(event, this, 'Hapus mata pelajaran ini? Semua nilai terkait akan terhapus.')">
                                                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                    <input type="hidden" name="redirect_jurusan_id" value="<?= (int)$selectedJurusanId ?>">
                                                    <input type="hidden" name="delete" value="1">
                                                    <button type="submit" class="min-h-[34px] px-2.5 py-1 bg-red-50 border border-red-200 text-red-800 hover:bg-red-100 text-xs font-medium rounded-lg">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const el = document.getElementById('sortable-mapel');
    if (el) {
        Sortable.create(el, {
            animation: 150,
            handle: '.cursor-move',
            ghostClass: 'bg-primary-50',
            onEnd: function() {
                const ids = [];
                el.querySelectorAll('tr').forEach((row, index) => {
                    ids.push(row.getAttribute('data-id'));
                    const urutanCell = row.querySelector('.mapel-urutan');
                    if (urutanCell) urutanCell.textContent = index + 1;
                });

                fetch('<?= base_url("api/mapel.php") ?>', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ action: 'reorder', ids: ids })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) showToast('Urutan berhasil diperbarui', 'success');
                    else showToast(data.error || 'Gagal memperbarui urutan', 'error');
                })
                .catch(() => showToast('Terjadi kesalahan jaringan', 'error'));
            }
        });
    }
});

function toggleScope() {
    const scope = document.getElementById('scopeMapel').value;
    const jWrap = document.getElementById('jurusanSelectWrap');
    const pklWrap = document.getElementById('isPklWrap');
    const isPkl = document.getElementById('isPkl');

    if (scope === 'jurusan') {
        jWrap.classList.remove('hidden');
        pklWrap.classList.add('hidden');
        isPkl.checked = false;
        togglePklRule();
    } else {
        jWrap.classList.add('hidden');
        pklWrap.classList.remove('hidden');
    }
}

function togglePklRule() {
    const isPkl = document.getElementById('isPkl').checked;
    const hasPsaj = document.getElementById('hasPsaj');
    const s6 = document.getElementById('semCheck6');

    if (isPkl) {
        hasPsaj.checked = false;
        hasPsaj.disabled = true;
        for (let i = 1; i <= 5; i++) {
            const cb = document.getElementById('semCheck' + i);
            cb.checked = false;
            cb.disabled = true;
        }
        s6.disabled = false;
        s6.checked = true;
    } else {
        hasPsaj.disabled = false;
        for (let i = 1; i <= 5; i++) {
            document.getElementById('semCheck' + i).disabled = false;
        }
        s6.checked = false;
        s6.disabled = true;
    }
}

function prepareAddPilihan(jurusanId) {
    resetForm();
    document.getElementById('scopeMapel').value = 'jurusan';
    toggleScope();
    if (jurusanId) {
        document.getElementById('jurusanIdMapel').value = jurusanId;
    }
    document.getElementById('kategoriMapel').value = 'Kejuruan';
    document.getElementById('urutanMapel').value = 15;
    document.getElementById('kodeMapel').focus();
}

function editMapel(row) {
    document.getElementById('formTitle').textContent = 'Edit Mata Pelajaran';
    document.getElementById('mapelId').value = row.id;
    document.getElementById('kodeMapel').value = row.kode_mapel || '';
    document.getElementById('namaMapel').value = row.nama_mapel || '';
    document.getElementById('parentLabel').value = row.parent_label || '';
    document.getElementById('kategoriMapel').value = row.kategori || 'Kejuruan';
    document.getElementById('urutanMapel').value = row.urutan || 1;

    if (row.jurusan_id) {
        document.getElementById('scopeMapel').value = 'jurusan';
        document.getElementById('jurusanIdMapel').value = row.jurusan_id;
    } else {
        document.getElementById('scopeMapel').value = 'common';
    }
    toggleScope();

    document.getElementById('isPkl').checked = Number(row.is_pkl) === 1;
    togglePklRule();
    document.getElementById('hasPsaj').checked = Number(row.has_psaj) === 1;

    const activeSems = row.semesters || [];
    for (let i = 1; i <= 6; i++) {
        document.getElementById('semCheck' + i).checked = activeSems.includes(i);
    }

    const submitBtn = document.getElementById('submitBtn');
    submitBtn.name = 'edit';
    submitBtn.textContent = 'Simpan Perubahan';
    document.getElementById('cancelBtn').classList.remove('hidden');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function resetForm() {
    document.getElementById('formTitle').textContent = 'Tambah Mata Pelajaran';
    document.getElementById('mapelId').value = '';
    document.getElementById('mapelForm').reset();
    document.getElementById('scopeMapel').value = 'common';
    document.getElementById('isPkl').checked = false;
    toggleScope();
    togglePklRule();
    for (let i = 1; i <= 5; i++) {
        document.getElementById('semCheck' + i).checked = true;
    }
    document.getElementById('hasPsaj').checked = true;

    const submitBtn = document.getElementById('submitBtn');
    submitBtn.name = 'add';
    submitBtn.textContent = 'Tambah Mapel';
    document.getElementById('cancelBtn').classList.add('hidden');
}

function confirmDeleteMapel(e, form, message) {
    if (form.dataset.confirmed === '1') {
        return true;
    }
    e.preventDefault();
    window.showConfirmModal({
        title: 'Hapus Mata Pelajaran?',
        subtitle: 'Tindakan permanen',
        message: message,
        type: 'danger',
        confirmText: 'Ya, Hapus',
        cancelText: 'Batal',
        onConfirm: function () {
            form.dataset.confirmed = '1';
            form.submit();
        }
    });
    return false;
}
</script>
