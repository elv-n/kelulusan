/**
 * App.js - Global scripts
 * Mobile menu toggle, upgraded Toast system, and Global Notification/Confirmation Modal
 */

document.addEventListener('DOMContentLoaded', function () {
    // --- Mobile Menu Toggle ---
    var menuBtn = document.getElementById('mobileMenuBtn');
    var mobileMenu = document.getElementById('mobileMenu');
    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', function () {
            var isHidden = mobileMenu.classList.toggle('hidden');
            menuBtn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
        });
    }

    initAppModal();
});

var APP_SEMANTIC_ICONS = {
    success: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>',
    error: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>',
    danger: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>',
    warning: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>',
    info: '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 16v-4m0-4h.01"/></svg>'
};

/**
 * Top-center toast notification with semantic icon, AA contrast, and dismiss button.
 * Usage: showToast('Pesan', 'success', 4000)
 */
function showToast(message, type, duration) {
    type = type || 'info';
    duration = duration || 4500;

    var container = document.getElementById('toastContainer');
    if (!container) return;

    var styles = {
        success: {
            box: 'bg-primary-50 border-primary-200 text-primary-900',
            icon: 'text-primary-700',
            close: 'hover:bg-primary-100 text-primary-800 hover:text-primary-950'
        },
        error: {
            box: 'bg-red-50 border-red-200 text-red-900',
            icon: 'text-red-700',
            close: 'hover:bg-red-100 text-red-800 hover:text-red-950'
        },
        warning: {
            box: 'bg-amber-50 border-amber-200 text-amber-900',
            icon: 'text-amber-700',
            close: 'hover:bg-amber-100 text-amber-800 hover:text-amber-950'
        },
        info: {
            box: 'bg-blue-50 border-blue-200 text-blue-900',
            icon: 'text-blue-700',
            close: 'hover:bg-blue-100 text-blue-800 hover:text-blue-950'
        }
    };

    var palette = styles[type] || styles.info;
    var toast = document.createElement('div');
    toast.setAttribute('role', (type === 'error' || type === 'warning') ? 'alert' : 'status');
    toast.className = 'pointer-events-auto toast-enter flex items-start gap-3 px-4 py-3 rounded-xl border shadow-lg text-sm font-medium ' + palette.box;

    var iconWrap = document.createElement('span');
    iconWrap.className = 'shrink-0 mt-0.5 ' + palette.icon;
    iconWrap.setAttribute('aria-hidden', 'true');
    iconWrap.innerHTML = APP_SEMANTIC_ICONS[type] || APP_SEMANTIC_ICONS.info;

    var textEl = document.createElement('p');
    textEl.className = 'flex-1 leading-snug pt-0.5';
    textEl.textContent = message;

    var closeBtn = document.createElement('button');
    closeBtn.type = 'button';
    closeBtn.setAttribute('aria-label', 'Tutup notifikasi');
    closeBtn.className = 'shrink-0 -mr-1 -mt-0.5 w-8 h-8 flex items-center justify-center rounded-lg transition-colors ' + palette.close;
    closeBtn.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>';

    toast.appendChild(iconWrap);
    toast.appendChild(textEl);
    toast.appendChild(closeBtn);
    container.appendChild(toast);

    var dismissed = false;
    var timer = setTimeout(dismissToast, duration);

    function dismissToast() {
        if (dismissed) return;
        dismissed = true;
        clearTimeout(timer);
        toast.className = toast.className.replace('toast-enter', 'toast-exit');
        setTimeout(function () {
            if (toast.parentNode) toast.remove();
        }, 300);
    }

    closeBtn.addEventListener('click', dismissToast);
}

// --- Global Notification & Confirmation Modal Controller ---
var appModalState = {
    initialized: false,
    closeTimer: null,
    lastFocus: null,
    onConfirm: null,
    onCancel: null,
    isConfirmMode: false
};

function initAppModal() {
    if (appModalState.initialized) return;
    var backdrop = document.getElementById('appModalBackdrop');
    var modalWrap = document.getElementById('appModal');
    var closeBtn = document.getElementById('appModalCloseBtn');
    var cancelBtn = document.getElementById('appModalCancelBtn');
    var confirmBtn = document.getElementById('appModalConfirmBtn');

    if (!backdrop || !modalWrap || !closeBtn || !cancelBtn || !confirmBtn) return;

    backdrop.addEventListener('click', function () {
        handleAppModalCancel();
    });

    closeBtn.addEventListener('click', function () {
        handleAppModalCancel();
    });

    cancelBtn.addEventListener('click', function () {
        handleAppModalCancel();
    });

    confirmBtn.addEventListener('click', function () {
        var cb = appModalState.onConfirm;
        appModalState.onConfirm = null;
        appModalState.onCancel = null;
        closeAppModal();
        if (typeof cb === 'function') {
            cb();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            var wrap = document.getElementById('appModal');
            if (wrap && wrap.style.display !== 'none') {
                handleAppModalCancel();
            }
        }
    });

    appModalState.initialized = true;
}

function handleAppModalCancel() {
    var cb = appModalState.onCancel;
    appModalState.onConfirm = null;
    appModalState.onCancel = null;
    closeAppModal();
    if (typeof cb === 'function') {
        cb();
    }
}

function renderAppModal(options) {
    initAppModal();

    var backdrop = document.getElementById('appModalBackdrop');
    var modalWrap = document.getElementById('appModal');
    var card = document.getElementById('appModalCard');
    var header = document.getElementById('appModalHeader');
    var iconWrap = document.getElementById('appModalIconWrap');
    var titleEl = document.getElementById('appModalTitle');
    var subtitleEl = document.getElementById('appModalSubtitle');
    var closeBtn = document.getElementById('appModalCloseBtn');
    var bodyEl = document.getElementById('appModalBody');
    var footerEl = document.getElementById('appModalFooter');
    var cancelBtn = document.getElementById('appModalCancelBtn');
    var confirmBtn = document.getElementById('appModalConfirmBtn');

    if (!modalWrap || !card) return;

    if (appModalState.closeTimer) {
        clearTimeout(appModalState.closeTimer);
        appModalState.closeTimer = null;
    }

    var wasOpen = modalWrap.style.display !== 'none';
    if (!wasOpen) {
        appModalState.lastFocus = document.activeElement;
    }

    var type = options.type || 'info';
    var palettes = {
        success: {
            header: 'bg-primary-50 border-primary-200',
            iconBg: 'bg-primary-100 text-primary-700',
            title: 'text-primary-900',
            subtitle: 'text-primary-800',
            close: 'hover:bg-primary-100 text-primary-800 hover:text-primary-950',
            confirm: 'bg-primary-700 hover:bg-primary-800 active:bg-primary-900'
        },
        warning: {
            header: 'bg-amber-50 border-amber-200',
            iconBg: 'bg-amber-100 text-amber-700',
            title: 'text-amber-900',
            subtitle: 'text-amber-800',
            close: 'hover:bg-amber-100 text-amber-800 hover:text-amber-950',
            confirm: 'bg-amber-700 hover:bg-amber-800 active:bg-amber-900'
        },
        error: {
            header: 'bg-red-50 border-red-200',
            iconBg: 'bg-red-100 text-red-700',
            title: 'text-red-900',
            subtitle: 'text-red-800',
            close: 'hover:bg-red-100 text-red-800 hover:text-red-950',
            confirm: 'bg-red-700 hover:bg-red-800 active:bg-red-900'
        },
        danger: {
            header: 'bg-red-50 border-red-200',
            iconBg: 'bg-red-100 text-red-700',
            title: 'text-red-900',
            subtitle: 'text-red-800',
            close: 'hover:bg-red-100 text-red-800 hover:text-red-950',
            confirm: 'bg-red-700 hover:bg-red-800 active:bg-red-900'
        },
        info: {
            header: 'bg-blue-50 border-blue-200',
            iconBg: 'bg-blue-100 text-blue-700',
            title: 'text-blue-900',
            subtitle: 'text-blue-800',
            close: 'hover:bg-blue-100 text-blue-800 hover:text-blue-950',
            confirm: 'bg-primary-700 hover:bg-primary-800 active:bg-primary-900'
        }
    };

    var p = palettes[type] || palettes.info;

    header.className = 'px-5 py-4 border-b flex items-start gap-3 ' + p.header;
    iconWrap.className = 'shrink-0 flex items-center justify-center w-9 h-9 rounded-lg mt-0.5 ' + p.iconBg;
    iconWrap.innerHTML = APP_SEMANTIC_ICONS[type] || APP_SEMANTIC_ICONS.info;

    titleEl.className = 'text-sm font-bold ' + p.title;
    titleEl.textContent = options.title || 'Pemberitahuan';

    if (options.subtitle) {
        subtitleEl.textContent = options.subtitle;
        subtitleEl.className = 'text-xs mt-0.5 ' + p.subtitle;
    } else {
        subtitleEl.textContent = '';
        subtitleEl.className = 'text-xs mt-0.5 hidden';
    }

    closeBtn.className = 'shrink-0 min-h-[44px] min-w-[44px] -mt-1 -mr-2 flex items-center justify-center rounded-lg transition-colors ' + p.close;

    bodyEl.innerHTML = '';
    var lines = String(options.message || '').split('\n');
    lines.forEach(function (line) {
        var trimmed = line.trim();
        if (trimmed) {
            var para = document.createElement('p');
            para.textContent = trimmed;
            bodyEl.appendChild(para);
        }
    });

    appModalState.isConfirmMode = !!options.isConfirm;
    appModalState.onConfirm = options.onConfirm || null;
    appModalState.onCancel = options.onCancel || null;

    if (appModalState.isConfirmMode) {
        cancelBtn.textContent = options.cancelText || 'Batal';
        cancelBtn.classList.remove('hidden');
        footerEl.className = 'px-5 pb-5 pt-1 flex items-center justify-end gap-2.5';
        confirmBtn.className = 'min-h-[44px] px-4 py-2 rounded-lg text-sm font-medium text-white transition-colors ' + p.confirm;
    } else {
        cancelBtn.classList.add('hidden');
        footerEl.className = 'px-5 pb-5 pt-1';
        confirmBtn.className = 'w-full min-h-[44px] px-4 py-2 rounded-lg text-sm font-medium text-white transition-colors ' + p.confirm;
    }
    confirmBtn.textContent = options.confirmText || (appModalState.isConfirmMode ? 'Ya, Lanjutkan' : 'Mengerti');

    backdrop.style.display = '';
    modalWrap.style.display = '';
    document.body.style.overflow = 'hidden';

    requestAnimationFrame(function () {
        backdrop.style.opacity = '1';
        card.style.opacity = '1';
        card.style.transform = 'scale(1) translateY(0)';
        if (appModalState.isConfirmMode) {
            cancelBtn.focus();
        } else {
            confirmBtn.focus();
        }
    });
}

window.showNotifyModal = function (options) {
    options = options || {};
    renderAppModal({
        title: options.title || 'Pemberitahuan',
        subtitle: options.subtitle || '',
        message: options.message || '',
        type: options.type || 'info',
        confirmText: options.confirmText || 'Mengerti',
        isConfirm: false,
        onConfirm: options.onClose || null,
        onCancel: options.onClose || null
    });
};

window.showConfirmModal = function (options) {
    options = options || {};
    renderAppModal({
        title: options.title || 'Konfirmasi',
        subtitle: options.subtitle || '',
        message: options.message || '',
        type: options.type || 'warning',
        confirmText: options.confirmText || 'Ya, Lanjutkan',
        cancelText: options.cancelText || 'Batal',
        isConfirm: true,
        onConfirm: options.onConfirm || null,
        onCancel: options.onCancel || null
    });
};

window.closeAppModal = function () {
    var backdrop = document.getElementById('appModalBackdrop');
    var modalWrap = document.getElementById('appModal');
    var card = document.getElementById('appModalCard');
    if (!modalWrap || !card || !backdrop) return;

    card.style.opacity = '0';
    card.style.transform = 'scale(0.95) translateY(10px)';
    backdrop.style.opacity = '0';

    if (appModalState.closeTimer) {
        clearTimeout(appModalState.closeTimer);
    }

    appModalState.closeTimer = setTimeout(function () {
        modalWrap.style.display = 'none';
        backdrop.style.display = 'none';
        var himbauanWrap = document.getElementById('himbauanModal');
        if (!himbauanWrap || himbauanWrap.style.display === 'none') {
            document.body.style.overflow = '';
        }
        if (appModalState.lastFocus && typeof appModalState.lastFocus.focus === 'function') {
            appModalState.lastFocus.focus();
        }
        appModalState.lastFocus = null;
        appModalState.closeTimer = null;
    }, 250);
};
