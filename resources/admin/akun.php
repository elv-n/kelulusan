<main class="flex-grow py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 w-full">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Manajemen Akun Admin</h1>
                <p class="text-sm text-gray-600 mt-1">Tambah, ubah profil, reset password, atau hapus akun pengelola sistem kelulusan.</p>
            </div>
            <a href="dashboard.php" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-white border border-gray-300 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50 active:bg-gray-100 transition-colors self-start sm:self-auto">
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
            <!-- Form Tambah / Edit Akun -->
            <div class="lg:col-span-4">
                <form action="" method="POST" id="akunForm" class="bg-white border border-gray-200 rounded-xl p-6 shadow-sm sticky top-20">
                    <h2 id="akunFormTitle" class="text-lg font-medium text-gray-900 mb-4">Tambah Akun Baru</h2>
                    <input type="hidden" name="action" id="akunAction" value="add">
                    <input type="hidden" name="id" id="akunId" value="">

                    <div class="space-y-4">
                        <div>
                            <label for="akunNama" class="block text-sm font-medium text-gray-700 mb-1">
                                Nama Lengkap <span class="text-red-700">*</span>
                            </label>
                            <input type="text" name="nama_lengkap" id="akunNama" placeholder="Contoh: Operator Kurikulum"
                                class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700"
                                required>
                        </div>

                        <div>
                            <label for="akunUsername" class="block text-sm font-medium text-gray-700 mb-1">
                                Username <span class="text-red-700">*</span>
                            </label>
                            <input type="text" name="username" id="akunUsername" placeholder="Contoh: operator_kurikulum"
                                pattern="[a-zA-Z0-9._-]{3,50}"
                                class="w-full min-h-[44px] px-3.5 py-2 text-sm font-mono border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700"
                                required>
                            <p class="text-xs text-gray-600 mt-1">3-50 karakter: huruf, angka, titik, underscore, atau tanda hubung.</p>
                        </div>

                        <div>
                            <label for="akunPassword" class="block text-sm font-medium text-gray-700 mb-1">
                                Password <span id="passwordRequiredStar" class="text-red-700">*</span>
                            </label>
                            <input type="password" name="password" id="akunPassword" placeholder="Minimal 6 karakter"
                                minlength="6"
                                class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700"
                                required>
                            <p id="passwordHint" class="text-xs text-gray-600 mt-1">Minimal 6 karakter.</p>
                        </div>

                        <div>
                            <label for="akunPasswordConfirm" class="block text-sm font-medium text-gray-700 mb-1">
                                Konfirmasi Password <span id="passwordConfirmRequiredStar" class="text-red-700">*</span>
                            </label>
                            <input type="password" name="password_confirm" id="akunPasswordConfirm" placeholder="Ulangi password"
                                minlength="6"
                                class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700"
                                required>
                        </div>

                        <div class="pt-2 flex flex-col sm:flex-row gap-2">
                            <button type="submit" id="akunSubmitBtn"
                                class="flex-1 min-h-[44px] px-4 py-2 bg-primary-700 hover:bg-primary-800 active:bg-primary-900 text-white text-sm font-medium rounded-lg shadow-sm transition-colors">
                                Tambah Akun
                            </button>
                            <button type="button" id="akunCancelBtn" onclick="resetAkunForm()"
                                class="hidden min-h-[44px] px-4 py-2 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 text-sm font-medium rounded-lg transition-colors">
                                Batal
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Daftar Akun -->
            <div class="lg:col-span-8">
                <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="px-5 py-4 bg-gray-50 border-b border-gray-200 flex items-center justify-between gap-2">
                        <div>
                            <h2 class="text-base font-semibold text-gray-900">Daftar Akun Admin</h2>
                            <p class="text-xs text-gray-600">Total <strong class="text-gray-900"><?= count($accounts) ?></strong> akun terdaftar.</p>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="bg-gray-50 border-b border-gray-200 text-xs text-gray-600 uppercase">
                                    <th class="px-4 py-3 text-center w-12">No</th>
                                    <th class="px-4 py-3 text-left">Nama Lengkap</th>
                                    <th class="px-4 py-3 text-left">Username</th>
                                    <th class="px-4 py-3 text-left">Dibuat</th>
                                    <th class="px-4 py-3 text-center w-40">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php if (empty($accounts)): ?>
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-sm text-gray-600">Belum ada akun admin terdaftar.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($accounts as $idx => $acc): ?>
                                        <?php $isSelf = ((int)$acc['id'] === $currentUserId); ?>
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-4 py-3 text-center text-gray-600"><?= $idx + 1 ?></td>
                                            <td class="px-4 py-3">
                                                <div class="font-medium text-gray-900 flex flex-wrap items-center gap-2">
                                                    <span><?= htmlspecialchars($acc['nama_lengkap'] ?? '-') ?></span>
                                                    <?php if ($isSelf): ?>
                                                        <span class="px-2 py-0.5 text-[11px] font-semibold rounded-md bg-primary-50 text-primary-800 border border-primary-200">
                                                            Sedang Login
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 font-mono text-gray-800"><?= htmlspecialchars($acc['username']) ?></td>
                                            <td class="px-4 py-3 text-xs text-gray-600 whitespace-nowrap">
                                                <?= !empty($acc['created_at']) ? htmlspecialchars(formatTanggalIndo($acc['created_at'])) : '-' ?>
                                            </td>
                                            <td class="px-4 py-3 text-center">
                                                <div class="flex items-center justify-center gap-1.5">
                                                    <button type="button" onclick='editAkun(<?= json_encode(['id' => (int)$acc['id'], 'username' => $acc['username'], 'nama_lengkap' => $acc['nama_lengkap'] ?? ''], JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'
                                                        class="min-h-[34px] px-2.5 py-1 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 text-xs font-medium rounded-lg transition-colors">
                                                        Edit
                                                    </button>
                                                    <?php if (!$isSelf): ?>
                                                        <form action="" method="POST" onsubmit="return confirmDeleteAkun(event, this, <?= htmlspecialchars(json_encode('Hapus akun admin "' . $acc['username'] . '"? Akun ini tidak akan bisa digunakan untuk login lagi.'), ENT_QUOTES) ?>)">
                                                            <input type="hidden" name="action" value="delete">
                                                            <input type="hidden" name="id" value="<?= (int)$acc['id'] ?>">
                                                            <button type="submit" class="min-h-[34px] px-2.5 py-1 bg-red-50 border border-red-200 text-red-800 hover:bg-red-100 text-xs font-medium rounded-lg transition-colors">
                                                                Hapus
                                                            </button>
                                                        </form>
                                                    <?php else: ?>
                                                        <span class="min-h-[34px] px-2.5 py-1 inline-flex items-center text-xs text-gray-500 border border-gray-200 rounded-lg bg-gray-50" title="Tidak dapat menghapus akun sendiri">
                                                            Aktif
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
function editAkun(row) {
    document.getElementById('akunFormTitle').textContent = 'Edit Akun Admin';
    document.getElementById('akunAction').value = 'edit';
    document.getElementById('akunId').value = row.id;
    document.getElementById('akunNama').value = row.nama_lengkap || '';
    document.getElementById('akunUsername').value = row.username || '';

    var pwd = document.getElementById('akunPassword');
    var pwdConf = document.getElementById('akunPasswordConfirm');
    pwd.value = '';
    pwdConf.value = '';
    pwd.required = false;
    pwdConf.required = false;

    document.getElementById('passwordRequiredStar').classList.add('hidden');
    document.getElementById('passwordConfirmRequiredStar').classList.add('hidden');
    document.getElementById('passwordHint').textContent = 'Kosongkan jika tidak ingin mengubah password (jika diisi, minimal 6 karakter).';

    document.getElementById('akunSubmitBtn').textContent = 'Simpan Perubahan';
    document.getElementById('akunCancelBtn').classList.remove('hidden');
    window.scrollTo({ top: 0, behavior: 'smooth' });
    document.getElementById('akunNama').focus();
}

function resetAkunForm() {
    document.getElementById('akunFormTitle').textContent = 'Tambah Akun Baru';
    document.getElementById('akunForm').reset();
    document.getElementById('akunAction').value = 'add';
    document.getElementById('akunId').value = '';

    var pwd = document.getElementById('akunPassword');
    var pwdConf = document.getElementById('akunPasswordConfirm');
    pwd.required = true;
    pwdConf.required = true;

    document.getElementById('passwordRequiredStar').classList.remove('hidden');
    document.getElementById('passwordConfirmRequiredStar').classList.remove('hidden');
    document.getElementById('passwordHint').textContent = 'Minimal 6 karakter.';

    document.getElementById('akunSubmitBtn').textContent = 'Tambah Akun';
    document.getElementById('akunCancelBtn').classList.add('hidden');
}

function confirmDeleteAkun(e, form, message) {
    if (form.dataset.confirmed === '1') {
        return true;
    }
    e.preventDefault();
    window.showConfirmModal({
        title: 'Hapus Akun Admin?',
        subtitle: 'Akses login akun akan dicabut permanen',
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
