<main class="flex-grow flex items-center justify-center py-8 px-4">
    <section class="w-full max-w-md mx-auto">
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
            <div class="p-6 sm:p-8">
                <div class="text-center mb-6">
                    <h1 class="text-2xl font-semibold text-gray-900">Cek NISN</h1>
                </div>

                <?php if (!empty($alertMessage)): ?>
                    <div id="alertMessage"
                         role="<?= ($alertType ?? '') === 'success' ? 'status' : 'alert' ?>"
                         data-alert-type="<?= htmlspecialchars($alertType ?? 'error') ?>"
                         class="mb-4 px-4 py-3 rounded-lg text-sm font-medium border flex items-start gap-3
                         <?= ($alertType ?? '') === 'success' ? 'bg-primary-50 border-primary-200 text-primary-900' : 'bg-red-50 border-red-200 text-red-900' ?>">
                        <?php if (($alertType ?? '') === 'success'): ?>
                            <svg class="w-5 h-5 text-primary-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        <?php else: ?>
                            <svg class="w-5 h-5 text-red-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <line x1="12" y1="8" x2="12" y2="12"></line>
                                <line x1="12" y1="16" x2="12.01" y2="16"></line>
                            </svg>
                        <?php endif; ?>
                        <div class="flex-1"><?= $alertMessage ?></div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="space-y-4">
                        <div>
                            <label for="kelasSelect" class="block text-sm font-medium text-gray-700 mb-1">
                                Kelas <span class="text-red-700">*</span>
                            </label>
                            <select id="kelasSelect" name="kelas"
                                class="w-full min-h-[44px] px-3.5 py-2 border border-gray-300 rounded-lg text-sm bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700" required>
                                <option value="">-- Pilih Kelas --</option>
                                <?php foreach ($kelasOptions as $kelas): ?>
                                    <option value="<?= htmlspecialchars($kelas) ?>"
                                        <?= (isset($_POST['kelas']) && $_POST['kelas'] == $kelas) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($kelas) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div>
                            <label for="namaSelect" class="block text-sm font-medium text-gray-700 mb-1">
                                Nama Lengkap <span class="text-red-700">*</span>
                            </label>
                            <select id="namaSelect" name="nama"
                                class="w-full min-h-[44px] px-3.5 py-2 border border-gray-300 rounded-lg text-sm bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700" required disabled>
                                <option value="">-- Pilih Kelas Terlebih Dahulu --</option>
                                <?php
                                if (isset($_POST['kelas']) && isset($_POST['nama']) && isset($kelasNamaMap[$_POST['kelas']])) {
                                    foreach ($kelasNamaMap[$_POST['kelas']] as $nama) {
                                        $selected = ($_POST['nama'] == $nama) ? 'selected' : '';
                                        echo "<option value=\"{$nama}\" {$selected}>{$nama}</option>";
                                    }
                                }
                                ?>
                            </select>
                        </div>

                        <div>
                            <label for="tgl" class="block text-sm font-medium text-gray-700 mb-1">
                                Tanggal Lahir <span class="text-red-700">*</span>
                            </label>
                            <input type="date" id="tgl" name="tgl"
                                   class="w-full min-h-[44px] px-3.5 py-2 border border-gray-300 rounded-lg text-sm bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700"
                                   value="<?= isset($_POST['tgl']) ? htmlspecialchars($_POST['tgl']) : '' ?>" required>
                        </div>

                        <div>
                            <button type="submit"
                                    class="w-full min-h-[44px] inline-flex items-center justify-center px-4 py-2 bg-primary-700 hover:bg-primary-800 active:bg-primary-900 text-white text-sm font-medium rounded-lg transition-colors">
                                Cek NISN
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
</main>

<script>
    window.kelasNamaMap = <?= json_encode($kelasNamaMap) ?>;
</script>
