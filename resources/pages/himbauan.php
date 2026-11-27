<?php $autoOpenHimbauan = $autoOpenHimbauan ?? true; ?>
<!-- Himbauan Kelulusan - Alert Modal -->
<div id="himbauanBackdrop" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-[60] transition-opacity duration-300" style="<?= $autoOpenHimbauan ? '' : 'display:none; opacity:0;' ?>" onclick="closeHimbauan()"></div>

<div id="himbauanModal" role="dialog" aria-modal="true" aria-labelledby="himbauanTitle" class="fixed inset-0 z-[61] flex items-center justify-center p-4 pointer-events-none" style="<?= $autoOpenHimbauan ? '' : 'display:none;' ?>">
    <div class="himbauan-modal bg-white border border-gray-200 rounded-xl shadow-xl w-full max-w-md pointer-events-auto overflow-hidden" style="<?= $autoOpenHimbauan ? '' : 'opacity:0; transform: scale(0.95) translateY(10px);' ?>">

        <!-- Alert Header (amber) -->
        <div class="bg-amber-50 border-b border-amber-200 px-5 py-4 flex items-start gap-3">
            <span class="shrink-0 flex items-center justify-center w-9 h-9 rounded-lg bg-amber-100 mt-0.5">
                <svg class="w-5 h-5 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"></path>
                </svg>
            </span>
            <div class="flex-1">
                <h2 id="himbauanTitle" class="text-sm font-bold text-amber-900">Himbauan Kelulusan</h2>
                <p class="text-xs text-amber-800 mt-0.5">Seluruh siswa WAJIB menjaga ketertiban dan keamanan</p>
            </div>
            <button type="button" id="himbauanCloseBtn" onclick="closeHimbauan()"
                aria-label="Tutup himbauan"
                class="shrink-0 min-h-[44px] min-w-[44px] -mt-1 -mr-2 flex items-center justify-center rounded-lg hover:bg-amber-100 text-amber-800 hover:text-amber-950 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <!-- List sederhana -->
        <div class="px-5 py-4">
            <ul class="space-y-2.5 text-sm text-gray-700">
                <li class="flex items-start gap-2.5">
                    <span class="shrink-0 w-5 h-5 flex items-center justify-center rounded-md bg-red-100 text-red-700 mt-0.5">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </span>
                    <span><strong class="text-red-700">DILARANG</strong> melakukan konvoi atau arak-arakan di jalan raya.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <span class="shrink-0 w-5 h-5 flex items-center justify-center rounded-md bg-red-100 text-red-700 mt-0.5">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </span>
                    <span><strong class="text-red-700">DILARANG</strong> melakukan coret-coret seragam maupun fasilitas umum.</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <span class="shrink-0 w-5 h-5 flex items-center justify-center rounded-md bg-red-100 text-red-700 mt-0.5">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </span>
                    <span><strong class="text-red-700">DILARANG</strong> melakukan tindakan melanggar hukum (balap liar, knalpot tidak standar, konsumsi zat terlarang, dll).</span>
                </li>
                <li class="flex items-start gap-2.5">
                    <span class="shrink-0 w-5 h-5 flex items-center justify-center rounded-md bg-primary-100 text-primary-800 mt-0.5">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </span>
                    <span><strong class="text-primary-800">WAJIB</strong> menjaga nama baik sekolah dan diri sendiri.</span>
                </li>
            </ul>
        </div>

        <!-- Footer -->
        <div class="px-5 pb-5">
            <div class="rounded-lg bg-primary-50 border border-primary-200 p-3 text-center mb-3">
                <p class="text-xs font-medium text-primary-900 leading-relaxed">
                    Rayakan kelulusan secara <strong>bijak</strong>, <strong>aman</strong>, dan <strong>bertanggung jawab</strong>.
                </p>
            </div>
            <button type="button" onclick="closeHimbauan()" class="w-full min-h-[44px] py-2.5 rounded-lg bg-primary-700 hover:bg-primary-800 active:bg-primary-900 text-sm font-medium text-white transition-colors">
                Saya Mengerti
            </button>
        </div>

    </div>
</div>

<!-- Tombol buka ulang -->
<button type="button" id="himbauanReopen" onclick="openHimbauan()" class="fixed bottom-6 left-6 z-50 <?= $autoOpenHimbauan ? 'hidden' : 'flex' ?> items-center gap-2 min-h-[44px] px-4 py-2 rounded-lg bg-white border border-gray-300 shadow-sm hover:bg-gray-50 transition-colors">
    <span class="flex items-center justify-center w-6 h-6 rounded-md bg-amber-100">
        <svg class="w-3.5 h-3.5 text-amber-800" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true"><path d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
    </span>
    <span class="text-xs font-semibold text-gray-800">Himbauan</span>
</button>

<script>
function closeHimbauan() {
    var modal = document.querySelector('.himbauan-modal');
    var backdrop = document.getElementById('himbauanBackdrop');
    var reopen = document.getElementById('himbauanReopen');
    modal.style.opacity = '0';
    modal.style.transform = 'scale(0.95) translateY(10px)';
    backdrop.style.opacity = '0';
    setTimeout(function() {
        document.getElementById('himbauanModal').style.display = 'none';
        backdrop.style.display = 'none';
        reopen.classList.remove('hidden');
        reopen.classList.add('flex');
        document.body.style.overflow = '';
        reopen.focus();
    }, 250);
}
function openHimbauan() {
    var wrap = document.getElementById('himbauanModal');
    var modal = document.querySelector('.himbauan-modal');
    var backdrop = document.getElementById('himbauanBackdrop');
    var reopen = document.getElementById('himbauanReopen');
    reopen.classList.add('hidden');
    reopen.classList.remove('flex');
    backdrop.style.display = '';
    wrap.style.display = '';
    document.body.style.overflow = 'hidden';
    requestAnimationFrame(function() {
        backdrop.style.opacity = '1';
        modal.style.opacity = '1';
        modal.style.transform = 'scale(1) translateY(0)';
        var closeBtn = document.getElementById('himbauanCloseBtn');
        if (closeBtn) closeBtn.focus();
    });
}
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        var wrap = document.getElementById('himbauanModal');
        if (wrap && wrap.style.display !== 'none') {
            closeHimbauan();
        }
    }
});
<?php if ($autoOpenHimbauan): ?>
document.body.style.overflow = 'hidden';
<?php endif; ?>
</script>
