/**
 * Timer.js — Countdown timer dengan auto-sync
 * Polls server setiap 10 detik untuk cek perubahan waktu pengumuman
 * Otomatis update tanpa refresh halaman
 */

document.addEventListener('DOMContentLoaded', function () {
    var countdownEl = document.getElementById('countdown-container');
    if (!countdownEl) return;

    // Ambil API URL dari data attribute atau default
    var checkTimeUrl = countdownEl.dataset.apiUrl || getBaseUrl() + '/api/check-time.php';
    var targetTime = null;
    var serverOffsetMs = 0;
    var countdownInterval = null;
    var pollInterval = null;
    var hasTriggeredReload = false;

    // Initial load dari server
    fetchAnnouncementTime();

    // Poll setiap 10 detik untuk cek perubahan
    pollInterval = setInterval(fetchAnnouncementTime, 10000);

    function getServerNow() {
        return Date.now() + serverOffsetMs;
    }

    function triggerAnnouncementReload() {
        if (hasTriggeredReload) return;
        hasTriggeredReload = true;

        clearInterval(countdownInterval);
        clearInterval(pollInterval);
        countdownInterval = null;
        pollInterval = null;

        var elContainer = document.getElementById('countdown-container');
        var elStatus = document.getElementById('countdown-status');
        if (elContainer) elContainer.style.display = 'none';
        if (elStatus) {
            elStatus.style.display = 'block';
            elStatus.textContent = 'Pengumuman telah dimulai!';
        }

        // Reload halaman agar tampil form
        setTimeout(function () {
            location.reload();
        }, 1500);
    }

    function updateCountdownDisplay() {
        if (targetTime === null || hasTriggeredReload) return;

        var distance = targetTime - getServerNow();
        if (distance <= 0) {
            triggerAnnouncementReload();
            return;
        }

        var days = Math.floor(distance / (1000 * 60 * 60 * 24));
        var hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        var minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        var seconds = Math.floor((distance % (1000 * 60)) / 1000);

        var elDays = document.getElementById('t-days');
        var elHours = document.getElementById('t-hours');
        var elMins = document.getElementById('t-minutes');
        var elSecs = document.getElementById('t-seconds');

        if (elDays) elDays.textContent = days.toString().padStart(2, '0');
        if (elHours) elHours.textContent = hours.toString().padStart(2, '0');
        if (elMins) elMins.textContent = minutes.toString().padStart(2, '0');
        if (elSecs) elSecs.textContent = seconds.toString().padStart(2, '0');
    }

    function fetchAnnouncementTime() {
        if (hasTriggeredReload) return;

        fetch(checkTimeUrl + '?_=' + Date.now(), {
            method: 'GET',
            cache: 'no-store',
            headers: { 'Cache-Control': 'no-cache', 'Pragma': 'no-cache' }
        })
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (!data.waktu_pengumuman) return;

            var serverNowMs = (typeof data.server_timestamp === 'number' && !isNaN(data.server_timestamp))
                ? data.server_timestamp * 1000
                : (data.server_time ? new Date(data.server_time.replace(' ', 'T')).getTime() : Date.now());

            if (!isNaN(serverNowMs)) {
                serverOffsetMs = serverNowMs - Date.now();
            }

            var newTarget = (typeof data.target_timestamp === 'number' && !isNaN(data.target_timestamp))
                ? data.target_timestamp * 1000
                : new Date(data.waktu_pengumuman.replace(' ', 'T')).getTime();

            if (isNaN(newTarget)) return;

            if (targetTime !== null && targetTime !== newTarget) {
                console.log('[Timer] Waktu pengumuman diperbarui!');
            }

            targetTime = newTarget;

            // Jika waktu server sudah masuk atau melewati jadwal, langsung reload ke form
            if (targetTime <= getServerNow()) {
                console.log('[Timer] Waktu pengumuman telah tiba, reload...');
                triggerAnnouncementReload();
                return;
            }

            updateCountdownDisplay();

            // Start countdown jika belum jalan
            if (!countdownInterval) {
                startCountdown();
            }
        })
        .catch(function (err) {
            console.warn('[Timer] Gagal fetch waktu:', err.message);
        });
    }

    function startCountdown() {
        if (countdownInterval) clearInterval(countdownInterval);
        updateCountdownDisplay();
        countdownInterval = setInterval(updateCountdownDisplay, 1000);
    }



    // Helper: detect base URL
    function getBaseUrl() {
        var scripts = document.querySelectorAll('script[src]');
        for (var i = 0; i < scripts.length; i++) {
            var src = scripts[i].src;
            var idx = src.indexOf('/public/js/');
            if (idx !== -1) {
                return src.substring(0, idx);
            }
        }
        // Fallback: guess from current URL
        return window.location.origin + window.location.pathname.replace(/\/[^\/]*$/, '');
    }
});
