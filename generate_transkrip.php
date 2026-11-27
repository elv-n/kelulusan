<?php

/**
 * Generate Transkrip Akademik
 * Render as printable HTML
 */

define('BASE_PATH', __DIR__);
require_once BASE_PATH . '/app/bootstrap.php';

$nisn = $_GET['nisn'] ?? '';
$kelas = $_GET['kelas'] ?? '';

if (empty($nisn) && empty($kelas)) {
    die("NISN atau Kelas tidak ditentukan.");
}

// Initialize NilaiService & Fetch Settings
$nilaiService = new NilaiService($conn);
$settings = $nilaiService->getSettings();
$tpl = $nilaiService->getDocumentTemplates();

$isPreviewEmbed = !empty($_POST['preview_embed']) || !empty($_GET['embed']);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['preview_tpl']) && is_array($_POST['preview_tpl'])) {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    if (!empty($_SESSION['user_id'])) {
        $allowedKeys = $nilaiService->getDefaultDocumentTemplates();
        foreach ($_POST['preview_tpl'] as $k => $v) {
            if (array_key_exists($k, $allowedKeys)) {
                $tpl[$k] = trim((string)$v);
            }
        }
    }
}

// Fetch Students
$siswaList = [];
if (!empty($nisn)) {
    $stmtSiswa = $conn->prepare("SELECT * FROM data_siswa WHERE nisn = ?");
    $stmtSiswa->bind_param("s", $nisn);
    $stmtSiswa->execute();
    $siswaList = $stmtSiswa->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmtSiswa->close();
} else if (!empty($kelas)) {
    $stmtSiswa = $conn->prepare("SELECT * FROM data_siswa WHERE kelas = ? AND status_kelulusan = 'LULUS' ORDER BY nama ASC");
    $stmtSiswa->bind_param("s", $kelas);
    $stmtSiswa->execute();
    $siswaList = $stmtSiswa->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmtSiswa->close();
}

if (empty($siswaList)) {
    die("Data siswa tidak ditemukan atau tidak ada siswa yang LULUS di kelas tersebut.");
}

// formatTanggalIndo() and formatNilai() are loaded from app/helpers/functions.php via bootstrap
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transkrip Industri - <?= empty($kelas) ? htmlspecialchars($siswaList[0]['nama']) : htmlspecialchars($kelas) ?></title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            line-height: 1.2;
            color: #000;
            margin: 0;
            padding: 0;
            background: #f0f0f0;
        }

        .page {
            width: 215mm;
            min-height: 330mm;
            padding: 15mm 15mm 10mm 15mm;
            margin: 10mm auto;
            background: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
            position: relative;
        }

        @media print {
            body {
                background: none;
            }

            .page {
                margin: 0;
                box-shadow: none;
                width: 215mm;
                height: 330mm;
                padding: 10mm 15mm;
            }

            .no-print {
                display: none;
            }

            @page {
                size: 215mm 330mm;
                margin: 0;
            }

            .page-break {
                page-break-after: always;
            }
        }

        .kop-surat {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 3.5px solid #000;
            padding-bottom: 2px;
            margin-bottom: 12px;
        }

        .kop-logo {
            width: 85px;
            height: auto;
        }

        .kop-text {
            text-align: center;
            flex-grow: 1;
            padding: 0 5px;
        }

        .kop-text p {
            margin: 0;
            line-height: 1.1;
            color: #000;
            white-space: nowrap;
        }

        .kop-pemerintah {
            font-size: 12pt;
            font-weight: 400;
        }

        .kop-sekolah {
            font-size: 15pt;
            font-weight: 700;
        }

        .kop-alamat {
            font-size: 9pt;
            font-weight: 700;
            margin-top: 3px !important;
        }

        .title {
            text-align: center;
            margin: 10px 0;
        }

        .title h3 {
            margin: 0;
            font-size: 12pt;
            text-transform: uppercase;
        }

        .identity-container {
            font-size: 10pt;
            margin-bottom: 18px;
            margin-top: 10px;
        }

        .identity-table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        .identity-table td {
            vertical-align: top;
            padding: 3px 0;
        }

        .identity-table td:first-child {
            width: 220px;
        }

        .identity-table td:nth-child(2) {
            width: 15px;
        }

        .grades-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9.5pt;
        }

        .grades-table th,
        .grades-table td {
            border: 1px solid #000;
            padding: 5px 5px;
        }

        .grades-table th {
            background: #f2f2f2;
        }

        .cat-row td {
            font-weight: bold;
            background: #f9fafb;
            padding: 6px 5px !important;
        }

        .empty-cell {
            background-color: #d1d5db;
        }

        .footer {
            margin-top: 20px;
            display: flex;
            justify-content: flex-end;
        }

        .signature {
            text-align: left;
            width: 250px;
            font-size: 10pt;
        }

        .signature p {
            margin: 0;
            line-height: 1.5;
        }

        .sig-space {
            height: 80px;
        }

        .no-print-btn {
            position: fixed;
            bottom: 20px;
            right: 20px;
            padding: 10px 20px;
            background: #10b981;
            color: white;
            border: none;
            border-radius: 50px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            z-index: 99;
        }
    </style>
</head>

<body>
    <?php if (!$isPreviewEmbed): ?>
        <button class="no-print no-print-btn" onclick="window.print()">Cetak Transkrip Industri</button>
    <?php endif; ?>

    <?php
    $totalSiswa = count($siswaList);
    foreach ($siswaList as $index => $siswa):
        // Olah nilai sumber untuk Transkrip (S1-S6 + N_PSAJ)
        $processed = $nilaiService->getNilaiSiswaProcessed($siswa);
        $grades = $processed['grouped'];
        $isLast = ($index === $totalSiswa - 1);
    ?>

        <div class="page <?= !$isLast ? 'page-break' : '' ?>">
            <!-- Header / Kop -->
            <div class="kop-surat">
                <img src="logo_jateng.png" class="kop-logo" alt="Logo Jateng">
                <div class="kop-text">
                    <p class="kop-pemerintah"><?= htmlspecialchars($nilaiService->renderDocText($tpl['kop_baris_1'], $settings)) ?></p>
                    <p class="kop-sekolah"><?= htmlspecialchars($nilaiService->renderDocText($tpl['kop_baris_2'], $settings)) ?></p>
                    <p class="kop-sekolah"><?= htmlspecialchars($nilaiService->renderDocText($tpl['kop_baris_3'], $settings)) ?></p>
                    <p class="kop-sekolah"><?= htmlspecialchars($nilaiService->renderDocText($tpl['kop_baris_4'], $settings)) ?></p>
                    <p class="kop-alamat"><?= htmlspecialchars($nilaiService->renderDocText($tpl['kop_alamat_1'], $settings)) ?></p>
                    <p class="kop-alamat"><?= htmlspecialchars($nilaiService->renderDocText($tpl['kop_alamat_2'], $settings)) ?></p>
                    <p class="kop-alamat"><?= htmlspecialchars($nilaiService->renderDocText($tpl['kop_alamat_3'], $settings)) ?></p>
                </div>
                <img src="logo_sekolah.png" class="kop-logo" alt="Logo Sekolah">
            </div>

            <div class="title">
                <h3><?= htmlspecialchars($nilaiService->renderDocText($tpl['ind_judul'], $settings)) ?></h3>
            </div>

            <div class="identity-container">
                <br>
                <table class="identity-table">
                    <tr>
                        <td>Nama Siswa</td>
                        <td>:</td>
                        <td><b><?= htmlspecialchars($siswa['nama']) ?></b></td>
                    </tr>
                    <tr>
                        <td>NIS / NISN</td>
                        <td>:</td>
                        <td><?= htmlspecialchars($siswa['nis'] ?? '-') ?> / <?= htmlspecialchars($siswa['nisn']) ?></td>
                    </tr>
                    <tr>
                        <td>Tempat, Tanggal Lahir</td>
                        <td>:</td>
                        <td><?= htmlspecialchars($siswa['tempat_lahir']) ?>, <?= formatTanggalIndo($siswa['tanggal_lahir']) ?></td>
                    </tr>
                    <tr>
                        <td>Bidang Keahlian</td>
                        <td>:</td>
                        <td><?= htmlspecialchars(get_bidang_keahlian($siswa['program_keahlian'], $conn)) ?></td>
                    </tr>
                    <tr>
                        <td>Program Keahlian</td>
                        <td>:</td>
                        <td><?= htmlspecialchars($siswa['program_keahlian']) ?></td>
                    </tr>
                    <tr>
                        <td>Konsentrasi Keahlian</td>
                        <td>:</td>
                        <td><?= htmlspecialchars($siswa['konsentrasi_keahlian'] ?? '-') ?></td>
                    </tr>
                </table>
            </div>

            <table class="grades-table">
                <thead>
                    <tr>
                        <th rowspan="2" width="30">NO</th>
                        <th rowspan="2">MATA PELAJARAN</th>
                        <th colspan="6">SEMESTER</th>
                        <th rowspan="2" width="60"><?= htmlspecialchars($nilaiService->renderDocText($tpl['ind_header_psaj'], $settings)) ?></th>
                    </tr>
                    <tr>
                        <th width="30">I</th>
                        <th width="30">II</th>
                        <th width="30">III</th>
                        <th width="30">IV</th>
                        <th width="30">V</th>
                        <th width="30">VI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $catNames = [
                        'Umum' => $tpl['ind_label_kat_umum'],
                        'Kejuruan' => $tpl['ind_label_kat_kejuruan'],
                        'Muatan Lokal' => $tpl['ind_label_kat_mulok'],
                    ];
                    foreach ($catNames as $katKey => $katTitle):
                        if (!empty($grades[$katKey])):
                    ?>
                            <tr class="cat-row">
                                <td colspan="9"><?= htmlspecialchars($nilaiService->renderDocText($katTitle, $settings)) ?></td>
                            </tr>
                            <?php foreach ($grades[$katKey] as $g): ?>
                                <tr>
                                    <td align="center"><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($g['nama_mapel']) ?></td>
                                    <?php for ($i = 1; $i <= 6; $i++):
                                        $isActiveSem = in_array($i, $g['semesters_aktif'], true);
                                        $val = $isActiveSem ? $g['rapor'][$i] : null;
                                        $isEmpty = (!$isActiveSem || $val === null || $val === '');
                                    ?>
                                        <td align="center" class="<?= $isEmpty ? 'empty-cell' : '' ?>">
                                            <?= $isEmpty ? '' : formatNilai($val) ?>
                                        </td>
                                    <?php endfor;
                                    $valPsaj = $g['nilai_psaj_transkrip'];
                                    $isPsajEmpty = ($valPsaj === null || $valPsaj === '');
                                    ?>
                                    <td align="center" class="<?= $isPsajEmpty ? 'empty-cell' : '' ?>"><?= $isPsajEmpty ? '' : formatNilai($valPsaj) ?></td>
                                </tr>
                            <?php endforeach; ?>
                    <?php
                        endif;
                    endforeach;
                    ?>
                </tbody>
            </table>

            <p style="font-size: 8pt; margin-top: 5px;"><?= htmlspecialchars($nilaiService->renderDocText($tpl['ind_catatan_kaki'], $settings)) ?></p>

            <div class="footer">
                <div class="signature">
                    <?php $tglTtdIndustri = !empty($settings['tanggal_transkrip_industri']) ? $settings['tanggal_transkrip_industri'] : $settings['tanggal_skl']; ?>
                    <p><?= htmlspecialchars($settings['kota_kabupaten']) ?>, <?= formatTanggalIndo($tglTtdIndustri) ?></p>
                    <p><?= htmlspecialchars($nilaiService->renderDocText($tpl['ttd_jabatan'], $settings)) ?></p>
                    <div class="sig-space"></div>
                    <p><strong><?= htmlspecialchars($settings['kepala_sekolah']) ?></strong></p>
                    <p><?= htmlspecialchars($nilaiService->renderDocText($tpl['ttd_label_nip'], $settings)) ?> <?= htmlspecialchars($settings['nip_kepala_sekolah']) ?></p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</body>

</html>