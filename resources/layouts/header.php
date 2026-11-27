<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= APP_NAME ?> <?= TAHUN_AJARAN ?> - SMK N 1 Wadaslintang</title>

    <!-- Prevent flash of wrong theme & self-contained toggle -->
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('sikel-theme');
                var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
                if (saved === 'dark' || (!saved && prefersDark)) {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {}
        })();

        window.syncThemeUI = function () {
            var btn = document.getElementById('themeToggleBtn');
            var moon = document.getElementById('themeIconMoon');
            var sun = document.getElementById('themeIconSun');
            var isDark = document.documentElement.classList.contains('dark');
            if (moon) moon.classList.toggle('hidden', isDark);
            if (sun) sun.classList.toggle('hidden', !isDark);
            if (btn) {
                btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
                btn.setAttribute('aria-label', isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap');
            }
        };

        window.toggleAppTheme = function () {
            var isDark = document.documentElement.classList.toggle('dark');
            try {
                localStorage.setItem('sikel-theme', isDark ? 'dark' : 'light');
            } catch (e) {}
            window.syncThemeUI();
        };

        document.addEventListener('DOMContentLoaded', window.syncThemeUI);
    </script>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- Google Font: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- App CSS -->
    <link rel="stylesheet" href="<?= asset_url('css/style.css') ?>">

    <!-- Page-specific CSS -->
    <?php if (!empty($pageCSS)): ?>
        <?php foreach ($pageCSS as $css): ?>
            <link rel="stylesheet" href="<?= $css ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>

<body class="flex flex-col min-h-screen bg-gray-50 font-sans text-gray-800 pt-16">
    <!-- Navbar -->
    <nav class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-gray-200">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between h-16">
                <a href="<?= base_url('index.php') ?>" class="inline-flex items-center gap-2.5 min-h-[44px] text-lg font-semibold text-gray-900 hover:text-primary-700 transition-colors">
                    <img src="<?= base_url('public/img/logo-min.png') ?>" width="32" height="32"
                        class="w-8 h-8 object-contain shrink-0" alt="Logo SMK Negeri 1 Wadaslintang">
                    <span>Kelulusan</span>
                </a>

                <div class="flex items-center gap-1">
                    <!-- Desktop nav -->
                    <div class="hidden sm:flex items-center gap-1">
                        <a href="<?= base_url('index.php') ?>" class="px-3 py-2 min-h-[40px] inline-flex items-center text-sm font-medium text-gray-700 hover:text-primary-700 rounded-lg hover:bg-gray-50 transition-colors">Home</a>
                        <a href="<?= base_url('cari-nisn.php') ?>" class="px-3 py-2 min-h-[40px] inline-flex items-center text-sm font-medium text-gray-700 hover:text-primary-700 rounded-lg hover:bg-gray-50 transition-colors">Cari NISN</a>
                        <?php if ($isLoggedIn): ?>
                            <a href="<?= base_url('admin/dashboard.php') ?>" class="ml-2 px-3.5 py-2 min-h-[40px] inline-flex items-center gap-1.5 text-sm font-medium text-primary-800 bg-primary-50 border border-primary-200 hover:bg-primary-100 rounded-lg transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A9 9 0 1118.879 17.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span>Admin</span>
                            </a>
                        <?php else: ?>
                            <a href="<?= base_url('admin/login.php') ?>" class="ml-2 px-3.5 py-2 min-h-[40px] inline-flex items-center gap-1.5 text-sm font-medium text-gray-800 bg-white border border-gray-300 hover:border-primary-700 hover:text-primary-700 hover:bg-primary-50 rounded-lg transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3" />
                                </svg>
                                <span>Login</span>
                            </a>
                        <?php endif; ?>
                    </div>

                    <!-- Dark mode toggle -->
                    <button type="button" id="themeToggleBtn" onclick="window.toggleAppTheme()"
                        aria-label="Aktifkan mode gelap" aria-pressed="false" title="Ubah tema terang/gelap"
                        class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center p-2 rounded-lg text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition-colors">
                        <svg id="themeIconMoon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
                        </svg>
                        <svg id="themeIconSun" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="5" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 1v2m0 18v2M4.22 4.22l1.42 1.42m12.72 12.72l1.42 1.42M1 12h2m18 0h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42" />
                        </svg>
                    </button>

                    <!-- Mobile menu button -->
                    <button type="button" id="mobileMenuBtn"
                        aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobileMenu"
                        class="sm:hidden min-h-[44px] min-w-[44px] inline-flex items-center justify-center p-2 rounded-lg text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile nav -->
            <div id="mobileMenu" class="sm:hidden hidden border-t border-gray-100 py-2 space-y-1">
                <a href="<?= base_url('index.php') ?>" class="flex items-center min-h-[44px] px-3 py-2 text-sm font-medium text-gray-700 hover:text-primary-700 hover:bg-gray-50 rounded-lg">Home</a>
                <a href="<?= base_url('cari-nisn.php') ?>" class="flex items-center min-h-[44px] px-3 py-2 text-sm font-medium text-gray-700 hover:text-primary-700 hover:bg-gray-50 rounded-lg">Cari NISN</a>
                <?php if ($isLoggedIn): ?>
                    <a href="<?= base_url('admin/dashboard.php') ?>" class="flex items-center justify-center gap-1.5 min-h-[44px] px-3 py-2 mt-2 text-sm font-medium text-primary-800 bg-primary-50 border border-primary-200 hover:bg-primary-100 rounded-lg transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.121 17.804A9 9 0 1118.879 17.804M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>Admin</span>
                    </a>
                <?php else: ?>
                    <a href="<?= base_url('admin/login.php') ?>" class="flex items-center justify-center gap-1.5 min-h-[44px] px-3 py-2 mt-2 text-sm font-medium text-gray-800 bg-white border border-gray-300 hover:border-primary-700 hover:text-primary-700 hover:bg-primary-50 rounded-lg transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 3h4a2 2 0 012 2v14a2 2 0 01-2 2h-4M10 17l5-5-5-5M15 12H3" />
                        </svg>
                        <span>Login</span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>