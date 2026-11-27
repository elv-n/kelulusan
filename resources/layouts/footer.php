    <!-- Toast Container (Top-Center for clear visibility) -->
    <div id="toastContainer" class="fixed top-20 left-1/2 -translate-x-1/2 z-[80] w-full max-w-md px-4 flex flex-col gap-2.5 pointer-events-none"></div>

    <!-- Global Notification & Confirmation Modal -->
    <div id="appModalBackdrop" class="fixed inset-0 bg-black/50 backdrop-blur-sm z-[70] transition-opacity duration-200" style="display:none; opacity:0;"></div>
    <div id="appModal" role="dialog" aria-modal="true" aria-labelledby="appModalTitle" class="fixed inset-0 z-[71] flex items-center justify-center p-4 pointer-events-none" style="display:none;">
        <div id="appModalCard" class="app-modal bg-white border border-gray-200 rounded-xl shadow-xl w-full max-w-md pointer-events-auto overflow-hidden" style="opacity:0; transform: scale(0.95) translateY(10px);">
            <div id="appModalHeader" class="px-5 py-4 border-b flex items-start gap-3">
                <span id="appModalIconWrap" class="shrink-0 flex items-center justify-center w-9 h-9 rounded-lg mt-0.5" aria-hidden="true"></span>
                <div class="flex-1 min-w-0">
                    <h2 id="appModalTitle" class="text-sm font-bold"></h2>
                    <p id="appModalSubtitle" class="text-xs mt-0.5 hidden"></p>
                </div>
                <button type="button" id="appModalCloseBtn" aria-label="Tutup dialog"
                    class="shrink-0 min-h-[44px] min-w-[44px] -mt-1 -mr-2 flex items-center justify-center rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div id="appModalBody" class="px-5 py-4 text-sm text-gray-700 leading-relaxed space-y-2"></div>
            <div id="appModalFooter" class="px-5 pb-5 pt-1 flex items-center justify-end gap-2.5">
                <button type="button" id="appModalCancelBtn"
                    class="min-h-[44px] px-4 py-2 rounded-lg border border-gray-300 bg-white hover:bg-gray-50 active:bg-gray-100 text-sm font-medium text-gray-700 transition-colors">
                    Batal
                </button>
                <button type="button" id="appModalConfirmBtn"
                    class="min-h-[44px] px-4 py-2 rounded-lg text-sm font-medium text-white transition-colors">
                    Mengerti
                </button>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-auto border-t border-gray-200 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-5">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-3">
                <p class="text-xs text-gray-600">&copy; 2026 SMK Negeri 1 Wadaslintang</p>
                <div class="flex items-center gap-1">
                    <a href="https://www.instagram.com/smkn1wadaslintang/" target="_blank" rel="noopener noreferrer"
                        aria-label="Instagram SMK Negeri 1 Wadaslintang"
                        class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-lg text-gray-600 hover:text-primary-700 hover:bg-gray-50 transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </a>
                    <a href="https://www.youtube.com/@smkn1wadaslintangofficial" target="_blank" rel="noopener noreferrer"
                        aria-label="YouTube SMK Negeri 1 Wadaslintang"
                        class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-lg text-gray-600 hover:text-primary-700 hover:bg-gray-50 transition-colors">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                    </a>
                    <a href="https://www.smkn1wadaslintang.sch.id" target="_blank" rel="noopener noreferrer"
                        aria-label="Website SMK Negeri 1 Wadaslintang"
                        class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-lg text-gray-600 hover:text-primary-700 hover:bg-gray-50 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Page-specific JS -->
    <?php if (!empty($pageJS)): ?>
        <?php foreach ($pageJS as $js): ?>
            <script src="<?= $js ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>

</html>
