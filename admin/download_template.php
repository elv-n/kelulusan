<?php
/**
 * Download Template Excel Multi-Sheet untuk Import Data Siswa & Nilai Sumber
 * Format Sheet:
 *  - Data_Siswa (Identitas & Status Kelulusan, TANPA nilai SKL)
 *  - Semester_1 .. Semester_5 (hanya mapel aktif per semester)
 *  - Semester_6_PKL (hanya mapel PKL)
 *  - Nilai_PSAJ (hanya mapel dengan has_psaj = 1)
 */

define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/app/bootstrap.php';
require_once BASE_PATH . '/app/middleware/AuthMiddleware.php';

AuthMiddleware::check();

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

global $conn;
$nilaiService = new NilaiService($conn);

$jurusanId = isset($_GET['jurusan_id']) && $_GET['jurusan_id'] !== '' ? (int)$_GET['jurusan_id'] : null;
$jurusanLabel = 'Semua_Jurusan';

if ($jurusanId !== null) {
    $mapels = $nilaiService->getMapelForJurusan($jurusanId);
    foreach ($nilaiService->getJurusanList() as $j) {
        if ((int)$j['id'] === $jurusanId) {
            $jurusanLabel = $j['kode_jurusan'];
            break;
        }
    }
} else {
    $mapels = $nilaiService->getAllMapel();
}

$spreadsheet = new Spreadsheet();

// Helper menulis header ke sheet
$writeHeaders = function ($sheet, array $headers, string $fillRgb) {
    $colIndex = 1;
    foreach ($headers as $header) {
        $colLetter = Coordinate::stringFromColumnIndex($colIndex);
        $sheet->setCellValue($colLetter . '1', $header);
        $sheet->getColumnDimension($colLetter)->setAutoSize(true);
        $colIndex++;
    }
    $highestCol = $sheet->getHighestColumn();
    $sheet->getStyle("A1:{$highestCol}1")->applyFromArray([
        'font' => ['bold' => true],
        'fill' => [
            'fillType' => Fill::FILL_SOLID,
            'startColor' => ['rgb' => $fillRgb],
        ],
    ]);
    $sheet->freezePane('A2');
};

$formatMapelHeader = function (array $m) use ($jurusanId): string {
    $prefix = ($jurusanId === null && !empty($m['kode_jurusan']))
        ? '[' . $m['kode_jurusan'] . '] '
        : '';
    return $prefix . $m['kode_mapel'] . ' | ' . $m['nama_mapel'];
};

// ==========================================
// SHEET 1: Data_Siswa (Identitas & Status Kelulusan)
// ==========================================
$sheetSiswa = $spreadsheet->getActiveSheet();
$sheetSiswa->setTitle('Data_Siswa');
$headersSiswa = [
    'NISN',
    'NIS',
    'Nama',
    'Tempat Lahir',
    'Tanggal Lahir (YYYY-MM-DD)',
    'Jenis Kelamin (Laki-laki/Perempuan)',
    'Program Keahlian',
    'Konsentrasi Keahlian',
    'Kelas',
    'Nama Ibu',
    'Nomor Ijazah',
    'Status Kelulusan (LULUS/TIDAK LULUS/-)',
    'Keterangan Status',
];
$writeHeaders($sheetSiswa, $headersSiswa, 'DCE6F1');

// ==========================================
// SHEET 2..6: Semester_1 s.d. Semester_5
// ==========================================
for ($sem = 1; $sem <= 5; $sem++) {
    $sh = $spreadsheet->createSheet();
    $sh->setTitle('Semester_' . $sem);
    $headers = ['NISN', 'Nama'];
    foreach ($mapels as $m) {
        if (in_array($sem, $m['semesters'], true)) {
            $headers[] = $formatMapelHeader($m);
        }
    }
    $writeHeaders($sh, $headers, 'E2EFDA');
}

// ==========================================
// SHEET 7: Semester_6_PKL (Hanya Mapel PKL)
// ==========================================
$sheetS6 = $spreadsheet->createSheet();
$sheetS6->setTitle('Semester_6_PKL');
$headersS6 = ['NISN', 'Nama'];
foreach ($mapels as $m) {
    if ($m['is_pkl'] === 1 || in_array(6, $m['semesters'], true)) {
        $headersS6[] = $formatMapelHeader($m);
    }
}
$writeHeaders($sheetS6, $headersS6, 'FFF2CC');

// ==========================================
// SHEET 8: Nilai_PSAJ (Hanya Mapel Ujian PSAJ)
// ==========================================
$sheetPsaj = $spreadsheet->createSheet();
$sheetPsaj->setTitle('Nilai_PSAJ');
$headersPsaj = ['NISN', 'Nama'];
foreach ($mapels as $m) {
    if ($m['has_psaj'] === 1) {
        $headersPsaj[] = $formatMapelHeader($m);
    }
}
$writeHeaders($sheetPsaj, $headersPsaj, 'FCE4D6');

$spreadsheet->setActiveSheetIndex(0);

$filename = 'Template_Nilai_Sumber_' . $jurusanLabel . '.xlsx';

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit();
