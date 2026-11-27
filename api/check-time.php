<?php
/**
 * API — Check Time (Public)
 * Endpoint untuk polling waktu pengumuman dari halaman publik
 * Mengembalikan waktu pengumuman + server time untuk sinkronisasi
 */

define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/app/config/app.php';
require_once BASE_PATH . '/app/helpers/functions.php';
require_once BASE_PATH . '/app/helpers/settings.php';

// Anti-cache headers agar selalu fresh
header('Content-Type: application/json');
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

$waktuPengumuman = get_setting('waktu_pengumuman', WAKTU_PENGUMUMAN_DEFAULT);
$serverTimestamp = time();
$targetTimestamp = strtotime($waktuPengumuman);

echo json_encode([
    'waktu_pengumuman' => $waktuPengumuman,
    'tahun_ajaran' => get_setting('tahun_ajaran', TAHUN_AJARAN_DEFAULT),
    'server_time' => date('Y-m-d H:i:s', $serverTimestamp),
    'server_timestamp' => $serverTimestamp,
    'target_timestamp' => $targetTimestamp !== false ? $targetTimestamp : null
]);
