/**
 * Admin Settings JS
 * AJAX save waktu pengumuman & tahun ajaran tanpa refresh halaman
 */

document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('formSettings');
    var inputWaktu = document.getElementById('waktuPengumuman');
    var inputTahun = document.getElementById('tahunAjaran');
    var btnSave = document.getElementById('btnSaveSettings');
    var statusEl = document.getElementById('settingsStatus');
    var currentTimeEl = document.getElementById('currentWaktuDisplay');
    var currentTahunEl = document.getElementById('currentTahunDisplay');

    if (!form) return;

    // Load current settings
    loadCurrentSettings();

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        saveSettings();
    });

    function loadCurrentSettings() {
        fetch(form.dataset.apiUrl, {
            method: 'GET',
            cache: 'no-store',
            headers: { 'Cache-Control': 'no-cache' }
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (data.success) {
                // Waktu
                if (data.waktu_pengumuman) {
                    var dt = data.waktu_pengumuman.replace(' ', 'T').substring(0, 16);
                    inputWaktu.value = dt;
                    updateWaktuDisplay(data.waktu_pengumuman);
                }
                // Tahun ajaran
                if (data.tahun_ajaran) {
                    inputTahun.value = data.tahun_ajaran;
                    updateTahunDisplay(data.tahun_ajaran);
                }
            }
        })
        .catch(function (err) {
            console.error('Gagal load settings:', err);
        });
    }

    function saveSettings() {
        var waktu = inputWaktu.value;
        var tahun = inputTahun.value.trim();

        if (!waktu) {
            showStatus('Pilih tanggal dan jam terlebih dahulu!', 'error');
            return;
        }
        if (!tahun) {
            showStatus('Isi tahun ajaran terlebih dahulu!', 'error');
            return;
        }

        btnSave.disabled = true;
        btnSave.innerHTML = '<span class="inline-block w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin mr-2"></span>Menyimpan...';

        fetch(form.dataset.apiUrl, {
            method: 'POST',
            cache: 'no-store',
            headers: {
                'Content-Type': 'application/json',
                'Cache-Control': 'no-cache'
            },
            body: JSON.stringify({
                waktu_pengumuman: waktu,
                tahun_ajaran: tahun
            })
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (data.success) {
                showStatus(data.message, 'success');
                updateWaktuDisplay(data.waktu_pengumuman);
                updateTahunDisplay(data.tahun_ajaran);
            } else {
                showStatus(data.error || 'Gagal menyimpan', 'error');
            }
        })
        .catch(function (err) {
            showStatus('Terjadi kesalahan: ' + err.message, 'error');
        })
        .finally(function () {
            btnSave.disabled = false;
            btnSave.textContent = 'Simpan Pengaturan';
        });
    }

    var statusHideTimer = null;
    var statusFadeTimer = null;

    function showStatus(message, type) {
        var isSuccess = type === 'success';
        var boxClass = isSuccess
            ? 'bg-primary-50 border-primary-200 text-primary-900'
            : 'bg-red-50 border-red-200 text-red-900';
        var iconClass = isSuccess ? 'text-primary-700' : 'text-red-700';
        var iconSvg = isSuccess
            ? '<svg class="w-5 h-5 shrink-0 mt-0.5 ' + iconClass + '" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>'
            : '<svg class="w-5 h-5 shrink-0 mt-0.5 ' + iconClass + '" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>';

        if (statusHideTimer) clearTimeout(statusHideTimer);
        if (statusFadeTimer) clearTimeout(statusFadeTimer);

        statusEl.setAttribute('role', isSuccess ? 'status' : 'alert');
        statusEl.innerHTML = '';

        var alertBox = document.createElement('div');
        alertBox.className = 'px-4 py-3 rounded-lg border text-sm font-medium flex items-start gap-2.5 ' + boxClass;
        alertBox.innerHTML = iconSvg;

        var msgSpan = document.createElement('span');
        msgSpan.textContent = message;
        alertBox.appendChild(msgSpan);

        statusEl.appendChild(alertBox);
        statusEl.style.display = 'block';
        statusEl.style.opacity = '1';
        statusEl.style.transform = 'none';

        statusFadeTimer = setTimeout(function () {
            statusEl.style.transition = 'opacity 0.4s, transform 0.4s';
            statusEl.style.opacity = '0';
            statusEl.style.transform = 'translateY(-10px)';
            statusHideTimer = setTimeout(function () {
                statusEl.style.display = 'none';
                statusEl.style.opacity = '1';
                statusEl.style.transform = 'none';
            }, 400);
        }, 4000);
    }

    function updateWaktuDisplay(waktuStr) {
        if (!currentTimeEl) return;
        var options = {
            weekday: 'long', year: 'numeric', month: 'long', day: 'numeric',
            hour: '2-digit', minute: '2-digit', second: '2-digit',
            timeZone: 'Asia/Jakarta'
        };
        var normalized = waktuStr.replace(' ', 'T');
        if (normalized.length === 16) normalized += ':00';
        var dateObj = new Date(normalized);
        if (!isNaN(dateObj.getTime())) {
            currentTimeEl.textContent = dateObj.toLocaleDateString('id-ID', options) + ' WIB';
        } else {
            currentTimeEl.textContent = waktuStr;
        }
    }

    function updateTahunDisplay(tahun) {
        if (!currentTahunEl) return;
        currentTahunEl.textContent = tahun;
    }
});
