<?php
/**
 * AdminController
 * Menangani login, dashboard, import data & nilai sumber, master mapel,
 * input/preview nilai olahan, cetak SKL/Transkrip, dan logout admin.
 */

use PhpOffice\PhpSpreadsheet\IOFactory;

require_once BASE_PATH . '/app/middleware/AuthMiddleware.php';

class AdminController
{
    private $conn;
    private NilaiService $nilaiService;

    public function __construct($conn)
    {
        $this->conn = $conn;
        $this->nilaiService = new NilaiService($conn);
    }

    /**
     * Halaman login admin
     */
    public function login()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $conn = $this->conn;
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username']);
            $password = trim($_POST['password']);

            if (!empty($username) && !empty($password)) {
                $stmt = $conn->prepare("SELECT id, username, password, nama_lengkap FROM data_login WHERE username = ?");
                $stmt->bind_param("s", $username);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows === 1) {
                    $user = $result->fetch_assoc();
                    if (password_verify($password, $user['password'])) {
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
                        header("Location: dashboard.php");
                        exit();
                    } else {
                        $error = "Password salah.";
                    }
                } else {
                    $error = "Username tidak ditemukan.";
                }
                $stmt->close();
            } else {
                $error = "Harap isi semua field.";
            }
        }

        $pageCSS = [];
        $pageJS = [asset_url('js/app.js')];

        include BASE_PATH . '/resources/layouts/header.php';
        include BASE_PATH . '/resources/admin/login.php';
        include BASE_PATH . '/resources/layouts/footer.php';
    }

    /**
     * Halaman dashboard admin
     */
    public function dashboard()
    {
        AuthMiddleware::check();

        $pageCSS = [];
        $pageJS = [asset_url('js/app.js'), asset_url('js/admin-settings.js')];

        include BASE_PATH . '/resources/layouts/header.php';
        include BASE_PATH . '/resources/admin/dashboard.php';
        include BASE_PATH . '/resources/layouts/footer.php';
    }

    /**
     * Halaman import data siswa & nilai sumber (multi-sheet)
     */
    public function import()
    {
        AuthMiddleware::check();

        $conn = $this->conn;
        $notif = '';
        $importErrors = [];
        $importSummary = ['siswa' => 0, 'rapor' => 0, 'psaj' => 0];
        $previewData = null;
        $jurusanList = $this->nilaiService->getJurusanList();

        if (isset($_POST['import'])) {
            $file = $_FILES['file_excel']['tmp_name'] ?? '';

            if (empty($file)) {
                $notif = 'nofile';
            } else {
                $spreadsheet = IOFactory::load($file);
                $allMapels = $this->nilaiService->getAllMapel();

                // Index mapels by kode_mapel and nama_mapel for safe header mapping
                $mapelByKode = [];
                $mapelByNama = [];
                foreach ($allMapels as $m) {
                    $mapelByKode[strtoupper(trim($m['kode_mapel']))] = $m;
                    $mapelByNama[strtolower(trim($m['nama_mapel']))] = $m;
                }

                // Cache student jurusan_id for fast validation
                $siswaJurusanMap = [];
                $resAllSiswa = $conn->query("SELECT nisn, jurusan_id, program_keahlian FROM data_siswa");
                if ($resAllSiswa) {
                    while ($sr = $resAllSiswa->fetch_assoc()) {
                        $jid = $sr['jurusan_id'] !== null
                            ? (int)$sr['jurusan_id']
                            : $this->nilaiService->resolveJurusanId($sr['program_keahlian']);
                        $siswaJurusanMap[$sr['nisn']] = $jid;
                    }
                }

                // ── 1. Proses Sheet Data_Siswa (jika ada) ──
                $sheetSiswa = $spreadsheet->getSheetByName('Data_Siswa');
                if ($sheetSiswa === null && $spreadsheet->getSheetCount() > 0) {
                    $firstSheet = $spreadsheet->getSheet(0);
                    $firstName = $firstSheet->getTitle();
                    if (!preg_match('/^(Semester_|Nilai_PSAJ)/i', $firstName)) {
                        $firstHeaderA = strtoupper(trim((string)$firstSheet->getCell('A1')->getValue()));
                        $firstHeaderC = strtoupper(trim((string)$firstSheet->getCell('C1')->getValue()));
                        if ($firstHeaderA === 'NISN' && str_contains($firstHeaderC, 'NAMA')) {
                            $sheetSiswa = $firstSheet;
                        }
                    }
                }

                if ($sheetSiswa !== null) {
                    $rows = $sheetSiswa->toArray();
                    $insSiswa = $conn->prepare("
                        INSERT INTO data_siswa (
                            nisn, nis, nama, tempat_lahir, tanggal_lahir, jenis_kelamin,
                            jurusan_id, program_keahlian, konsentrasi_keahlian, kelas,
                            nama_ibu, nomor_ijazah, status_kelulusan, keterangan_status
                        )
                        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                        ON DUPLICATE KEY UPDATE
                            nis=VALUES(nis),
                            nama=VALUES(nama),
                            tempat_lahir=VALUES(tempat_lahir),
                            tanggal_lahir=VALUES(tanggal_lahir),
                            jenis_kelamin=VALUES(jenis_kelamin),
                            jurusan_id=VALUES(jurusan_id),
                            program_keahlian=VALUES(program_keahlian),
                            konsentrasi_keahlian=VALUES(konsentrasi_keahlian),
                            kelas=VALUES(kelas),
                            nama_ibu=VALUES(nama_ibu),
                            nomor_ijazah=VALUES(nomor_ijazah),
                            status_kelulusan=VALUES(status_kelulusan),
                            keterangan_status=VALUES(keterangan_status)
                    ");

                    foreach ($rows as $key => $row) {
                        if ($key === 0) {
                            continue;
                        }

                        $nisn = trim((string)($row[0] ?? ''));
                        if ($nisn === '') {
                            continue;
                        }
                        if (!preg_match('/^\d{10}$/', $nisn)) {
                            $importErrors[] = "Data_Siswa baris " . ($key + 1) . ": NISN '$nisn' tidak valid (harus 10 digit), dilewati.";
                            continue;
                        }

                        $nis                  = trim((string)($row[1] ?? ''));
                        $nama                 = trim((string)($row[2] ?? ''));
                        $tempat_lahir         = trim((string)($row[3] ?? ''));
                        $tanggal_lahir_raw    = $row[4] ?? '';

                        if (is_numeric($tanggal_lahir_raw)) {
                            $unix_date = ((float)$tanggal_lahir_raw - 25569) * 86400;
                            $tanggal_lahir = date("Y-m-d", (int)$unix_date);
                        } else {
                            $ts = strtotime((string)$tanggal_lahir_raw);
                            $tanggal_lahir = $ts ? date("Y-m-d", $ts) : '2000-01-01';
                        }

                        $jkRaw = trim((string)($row[5] ?? ''));
                        if (strtoupper($jkRaw) === 'L') {
                            $jenis_kelamin = 'Laki-laki';
                        } elseif (strtoupper($jkRaw) === 'P') {
                            $jenis_kelamin = 'Perempuan';
                        } else {
                            $jenis_kelamin = in_array($jkRaw, ['Laki-laki', 'Perempuan'], true) ? $jkRaw : 'Laki-laki';
                        }

                        $program_keahlian     = trim((string)($row[6] ?? ''));
                        $jurusan_id           = $this->nilaiService->resolveJurusanId($program_keahlian);
                        $konsentrasi_keahlian = trim((string)($row[7] ?? ''));
                        $kelas                = trim((string)($row[8] ?? ''));
                        $nama_ibu             = trim((string)($row[9] ?? ''));
                        $nomor_ijazah         = trim((string)($row[10] ?? '-'));
                        if ($nomor_ijazah === '') {
                            $nomor_ijazah = '-';
                        }
                        $status_kelulusan     = strtoupper(trim((string)($row[11] ?? '-')));
                        $keterangan_status    = trim((string)($row[12] ?? ''));

                        if (!in_array($status_kelulusan, ['LULUS', 'TIDAK LULUS', '-'], true)) {
                            $status_kelulusan = '-';
                        }

                        try {
                            $insSiswa->bind_param(
                                "ssssssisssssss",
                                $nisn,
                                $nis,
                                $nama,
                                $tempat_lahir,
                                $tanggal_lahir,
                                $jenis_kelamin,
                                $jurusan_id,
                                $program_keahlian,
                                $konsentrasi_keahlian,
                                $kelas,
                                $nama_ibu,
                                $nomor_ijazah,
                                $status_kelulusan,
                                $keterangan_status
                            );
                            if ($insSiswa->execute()) {
                                $importSummary['siswa']++;
                                $siswaJurusanMap[$nisn] = $jurusan_id;
                            } else {
                                $importErrors[] = "Data_Siswa baris " . ($key + 1) . " (NISN $nisn): " . $insSiswa->error;
                            }
                        } catch (Throwable $e) {
                            $importErrors[] = "Data_Siswa baris " . ($key + 1) . " (NISN $nisn): " . $e->getMessage();
                        }
                    }
                    $insSiswa->close();
                }

                // ── 2. Proses Sheet Nilai Rapor (Semester_1..5 & Semester_6_PKL) ──
                $upsertRapor = $conn->prepare("
                    INSERT INTO nilai_rapor (nisn, mapel_id, semester, nilai)
                    VALUES (?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)
                ");

                $sheetSemMap = [
                    'Semester_1'     => 1,
                    'Semester_2'     => 2,
                    'Semester_3'     => 3,
                    'Semester_4'     => 4,
                    'Semester_5'     => 5,
                    'Semester_6_PKL' => 6,
                    'Semester_6'     => 6,
                ];

                foreach ($sheetSemMap as $sheetTitle => $semNum) {
                    $sheetObj = $spreadsheet->getSheetByName($sheetTitle);
                    if ($sheetObj === null) {
                        continue;
                    }

                    $rows = $sheetObj->toArray();
                    if (count($rows) < 2) {
                        continue;
                    }

                    $headers = $rows[0];
                    // Map column index -> mapel row
                    $colMapels = [];
                    foreach ($headers as $colIdx => $headerVal) {
                        if ($colIdx === 0) {
                            continue;
                        }
                        $headerStr = trim((string)$headerVal);
                        if ($headerStr === '' || strtoupper($headerStr) === 'NAMA' || strtoupper($headerStr) === 'NAMA SISWA') {
                            continue;
                        }

                        $resolvedMapel = $this->resolveMapelFromHeader($headerStr, $mapelByKode, $mapelByNama);
                        if ($resolvedMapel === null) {
                            $importErrors[] = "$sheetTitle kolom " . ($colIdx + 1) . " ('$headerStr'): Mapel tidak dikenali di Master Mapel.";
                            continue;
                        }
                        if (!in_array($semNum, $resolvedMapel['semesters'], true)) {
                            $importErrors[] = "$sheetTitle kolom '$headerStr': Mapel ini tidak aktif di Semester $semNum, kolom dilewati.";
                            continue;
                        }
                        if ($semNum === 6 && $resolvedMapel['is_pkl'] !== 1) {
                            $importErrors[] = "$sheetTitle kolom '$headerStr': Semester 6 hanya diizinkan untuk mapel PKL.";
                            continue;
                        }
                        $colMapels[$colIdx] = $resolvedMapel;
                    }

                    if (empty($colMapels)) {
                        continue;
                    }

                    foreach ($rows as $rIdx => $row) {
                        if ($rIdx === 0) {
                            continue;
                        }
                        $nisn = trim((string)($row[0] ?? ''));
                        if ($nisn === '') {
                            continue;
                        }
                        if (!array_key_exists($nisn, $siswaJurusanMap)) {
                            $importErrors[] = "$sheetTitle baris " . ($rIdx + 1) . ": NISN '$nisn' belum terdaftar di data_siswa.";
                            continue;
                        }
                        $siswaJurId = $siswaJurusanMap[$nisn];

                        foreach ($colMapels as $colIdx => $m) {
                            $rawVal = trim((string)($row[$colIdx] ?? ''));
                            if ($rawVal === '') {
                                continue;
                            }
                            if ($m['jurusan_id'] !== null && $siswaJurId !== null && $m['jurusan_id'] !== $siswaJurId) {
                                // Mapel pilihan milik jurusan lain; abaikan jika siswa beda jurusan (mis. template gabungan)
                                continue;
                            }

                            $valNumStr = str_replace(',', '.', $rawVal);
                            if (!is_numeric($valNumStr)) {
                                $importErrors[] = "$sheetTitle baris " . ($rIdx + 1) . " (NISN $nisn, {$m['kode_mapel']}): Nilai '$rawVal' bukan angka.";
                                continue;
                            }
                            $valFloat = (float)$valNumStr;
                            $upsertRapor->bind_param("siid", $nisn, $m['id'], $semNum, $valFloat);
                            if ($upsertRapor->execute()) {
                                $importSummary['rapor']++;
                            } else {
                                $importErrors[] = "$sheetTitle baris " . ($rIdx + 1) . " (NISN $nisn, {$m['kode_mapel']}): " . $upsertRapor->error;
                            }
                        }
                    }
                }
                $upsertRapor->close();

                // ── 3. Proses Sheet Nilai_PSAJ ──
                $sheetPsaj = $spreadsheet->getSheetByName('Nilai_PSAJ');
                if ($sheetPsaj !== null) {
                    $rows = $sheetPsaj->toArray();
                    if (count($rows) >= 2) {
                        $headers = $rows[0];
                        $colMapels = [];
                        foreach ($headers as $colIdx => $headerVal) {
                            if ($colIdx === 0) {
                                continue;
                            }
                            $headerStr = trim((string)$headerVal);
                            if ($headerStr === '' || strtoupper($headerStr) === 'NAMA' || strtoupper($headerStr) === 'NAMA SISWA') {
                                continue;
                            }

                            $resolvedMapel = $this->resolveMapelFromHeader($headerStr, $mapelByKode, $mapelByNama);
                            if ($resolvedMapel === null) {
                                $importErrors[] = "Nilai_PSAJ kolom " . ($colIdx + 1) . " ('$headerStr'): Mapel tidak dikenali di Master Mapel.";
                                continue;
                            }
                            if ($resolvedMapel['has_psaj'] !== 1) {
                                $importErrors[] = "Nilai_PSAJ kolom '$headerStr': Mapel ini tidak memiliki ujian PSAJ, dilewati.";
                                continue;
                            }
                            $colMapels[$colIdx] = $resolvedMapel;
                        }

                        if (!empty($colMapels)) {
                            $upsertPsaj = $conn->prepare("
                                INSERT INTO nilai_psaj (nisn, mapel_id, nilai)
                                VALUES (?, ?, ?)
                                ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)
                            ");

                            foreach ($rows as $rIdx => $row) {
                                if ($rIdx === 0) {
                                    continue;
                                }
                                $nisn = trim((string)($row[0] ?? ''));
                                if ($nisn === '') {
                                    continue;
                                }
                                if (!array_key_exists($nisn, $siswaJurusanMap)) {
                                    $importErrors[] = "Nilai_PSAJ baris " . ($rIdx + 1) . ": NISN '$nisn' belum terdaftar di data_siswa.";
                                    continue;
                                }
                                $siswaJurId = $siswaJurusanMap[$nisn];

                                foreach ($colMapels as $colIdx => $m) {
                                    $rawVal = trim((string)($row[$colIdx] ?? ''));
                                    if ($rawVal === '') {
                                        continue;
                                    }
                                    if ($m['jurusan_id'] !== null && $siswaJurId !== null && $m['jurusan_id'] !== $siswaJurId) {
                                        continue;
                                    }

                                    $valNumStr = str_replace(',', '.', $rawVal);
                                    if (!is_numeric($valNumStr)) {
                                        $importErrors[] = "Nilai_PSAJ baris " . ($rIdx + 1) . " (NISN $nisn, {$m['kode_mapel']}): Nilai '$rawVal' bukan angka.";
                                        continue;
                                    }
                                    $valFloat = (float)$valNumStr;
                                    $upsertPsaj->bind_param("sid", $nisn, $m['id'], $valFloat);
                                    if ($upsertPsaj->execute()) {
                                        $importSummary['psaj']++;
                                    } else {
                                        $importErrors[] = "Nilai_PSAJ baris " . ($rIdx + 1) . " (NISN $nisn, {$m['kode_mapel']}): " . $upsertPsaj->error;
                                    }
                                }
                            }
                            $upsertPsaj->close();
                        }
                    }
                }

                if (count($importErrors) > 0) {
                    $notif = 'partial';
                } else {
                    $notif = 'success';
                }
            }
        }

        // Preview Sheet Data_Siswa (atau sheet pertama)
        if (isset($_POST['preview']) && !empty($_FILES['file_excel']['tmp_name'])) {
            $spreadsheet = IOFactory::load($_FILES['file_excel']['tmp_name']);
            $sheetPrev = $spreadsheet->getSheetByName('Data_Siswa') ?? $spreadsheet->getActiveSheet();
            $previewData = $sheetPrev->toArray();
        }

        $pageCSS = [];
        $pageJS = [asset_url('js/app.js')];

        include BASE_PATH . '/resources/layouts/header.php';
        include BASE_PATH . '/resources/admin/import.php';
        include BASE_PATH . '/resources/layouts/footer.php';
    }

    /**
     * Cocokkan header kolom Excel ("KODE | Nama", "[JUR] KODE | Nama", atau "Nama Mapel") ke master_mapel
     */
    private function resolveMapelFromHeader(string $header, array $mapelByKode, array $mapelByNama): ?array
    {
        $clean = preg_replace('/^\[[^\]]+\]\s*/', '', trim($header));
        if (str_contains($clean, '|')) {
            [$kodePart, $namaPart] = array_map('trim', explode('|', $clean, 2));
            $kodeUpper = strtoupper($kodePart);
            if (isset($mapelByKode[$kodeUpper])) {
                return $mapelByKode[$kodeUpper];
            }
            $namaLower = strtolower($namaPart);
            if (isset($mapelByNama[$namaLower])) {
                return $mapelByNama[$namaLower];
            }
        } else {
            $upper = strtoupper($clean);
            if (isset($mapelByKode[$upper])) {
                return $mapelByKode[$upper];
            }
            $lower = strtolower($clean);
            if (isset($mapelByNama[$lower])) {
                return $mapelByNama[$lower];
            }
        }
        return null;
    }

    /**
     * Halaman data siswa
     */
    public function siswa()
    {
        AuthMiddleware::check();

        $pageCSS = [];
        $pageJS = [asset_url('js/app.js'), asset_url('js/admin-siswa.js')];

        include BASE_PATH . '/resources/layouts/header.php';
        include BASE_PATH . '/resources/admin/siswa.php';
        include BASE_PATH . '/resources/layouts/footer.php';
    }

    /**
     * Halaman pengaturan SKL, Transkrip & Rumus Pengolahan Nilai
     */
    public function sklSettings()
    {
        AuthMiddleware::check();
        $conn = $this->conn;
        $success = false;
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama_sekolah = trim($_POST['nama_sekolah'] ?? '');
            $npsn = trim($_POST['npsn'] ?? '');
            $kurikulum = trim($_POST['kurikulum'] ?? '');
            $kota_kabupaten = trim($_POST['kota_kabupaten'] ?? '');
            $provinsi = trim($_POST['provinsi'] ?? '');
            $kepala_sekolah = trim($_POST['kepala_sekolah'] ?? '');
            $nip_kepala_sekolah = trim($_POST['nip_kepala_sekolah'] ?? '');
            $tanggal_skl = $_POST['tanggal_skl'] ?? date('Y-m-d');
            $tanggal_transkrip_raw = trim($_POST['tanggal_transkrip'] ?? '');
            $tanggal_transkrip = $tanggal_transkrip_raw !== '' ? $tanggal_transkrip_raw : null;
            $tanggal_transkrip_industri_raw = trim($_POST['tanggal_transkrip_industri'] ?? '');
            $tanggal_transkrip_industri = $tanggal_transkrip_industri_raw !== '' ? $tanggal_transkrip_industri_raw : null;
            $tahun_ajaran = trim($_POST['tahun_ajaran'] ?? '');
            $bobot_rapor = (float)($_POST['bobot_rapor'] ?? 60);
            $bobot_psaj = (float)($_POST['bobot_psaj'] ?? 40);
            $mode_psaj_non_ujian = $_POST['mode_psaj_non_ujian'] ?? 'round_avg';

            $format_nomor_skl = trim($_POST['format_nomor_skl'] ?? '400.3.11.1/{NO_URUT}/{TAHUN}');
            if ($format_nomor_skl === '') {
                $format_nomor_skl = '400.3.11.1/{NO_URUT}/{TAHUN}';
            }
            $nomor_skl_awal = max(0, (int)($_POST['nomor_skl_awal'] ?? 1));
            $nomor_skl_digit = max(1, min(8, (int)($_POST['nomor_skl_digit'] ?? 3)));

            $format_nomor_transkrip = trim($_POST['format_nomor_transkrip'] ?? '400.3.11.1/{NO_URUT}/{TAHUN}');
            if ($format_nomor_transkrip === '') {
                $format_nomor_transkrip = '400.3.11.1/{NO_URUT}/{TAHUN}';
            }
            $nomor_transkrip_awal = max(0, (int)($_POST['nomor_transkrip_awal'] ?? 1029));
            $nomor_transkrip_digit = max(1, min(8, (int)($_POST['nomor_transkrip_digit'] ?? 4)));

            $urutan_penomoran = $_POST['urutan_penomoran'] ?? 'kelas_nama';
            if (!in_array($urutan_penomoran, ['kelas_nama', 'nis', 'nisn'], true)) {
                $urutan_penomoran = 'kelas_nama';
            }

            if (!in_array($mode_psaj_non_ujian, ['round_avg', 'kosong'], true)) {
                $mode_psaj_non_ujian = 'round_avg';
            }

            if ($bobot_rapor < 0 || $bobot_psaj < 0 || abs(($bobot_rapor + $bobot_psaj) - 100.0) > 0.01) {
                $error = 'Total Bobot Rapor + Bobot PSAJ harus tepat 100%.';
            } else {
                $stmt = $conn->prepare("
                    UPDATE skl_settings
                    SET nama_sekolah=?, npsn=?, kurikulum=?, kota_kabupaten=?, provinsi=?,
                        kepala_sekolah=?, nip_kepala_sekolah=?, tanggal_skl=?, tanggal_transkrip=?, tanggal_transkrip_industri=?, tahun_ajaran=?,
                        bobot_rapor=?, bobot_psaj=?, mode_psaj_non_ujian=?,
                        format_nomor_skl=?, nomor_skl_awal=?, nomor_skl_digit=?,
                        format_nomor_transkrip=?, nomor_transkrip_awal=?, nomor_transkrip_digit=?, urutan_penomoran=?
                    WHERE id=1
                ");
                $stmt->bind_param(
                    "sssssssssssddssiisiis",
                    $nama_sekolah,
                    $npsn,
                    $kurikulum,
                    $kota_kabupaten,
                    $provinsi,
                    $kepala_sekolah,
                    $nip_kepala_sekolah,
                    $tanggal_skl,
                    $tanggal_transkrip,
                    $tanggal_transkrip_industri,
                    $tahun_ajaran,
                    $bobot_rapor,
                    $bobot_psaj,
                    $mode_psaj_non_ujian,
                    $format_nomor_skl,
                    $nomor_skl_awal,
                    $nomor_skl_digit,
                    $format_nomor_transkrip,
                    $nomor_transkrip_awal,
                    $nomor_transkrip_digit,
                    $urutan_penomoran
                );
                if ($stmt->execute()) {
                    $success = true;
                } else {
                    $error = 'Gagal menyimpan pengaturan: ' . $stmt->error;
                }
                $stmt->close();
            }
        }

        $settings = $this->nilaiService->getSettings();

        $pageCSS = [];
        $pageJS = [asset_url('js/app.js')];

        include BASE_PATH . '/resources/layouts/header.php';
        include BASE_PATH . '/resources/admin/skl_settings.php';
        include BASE_PATH . '/resources/layouts/footer.php';
    }

    /**
     * Halaman manajemen mata pelajaran, semester aktif & mapel pilihan per jurusan
     */
    public function sklMapel()
    {
        AuthMiddleware::check();
        $conn = $this->conn;
        $jurusanList = $this->nilaiService->getJurusanList();
        $selectedJurusanId = isset($_GET['jurusan_id']) && $_GET['jurusan_id'] !== '' ? (int)$_GET['jurusan_id'] : null;
        if ($selectedJurusanId === null && !empty($jurusanList)) {
            $selectedJurusanId = (int)$jurusanList[0]['id'];
        }

        $flashSuccess = '';
        $flashError = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $redirectJurusan = isset($_POST['redirect_jurusan_id']) && $_POST['redirect_jurusan_id'] !== ''
                ? '&jurusan_id=' . (int)$_POST['redirect_jurusan_id']
                : ($selectedJurusanId ? '&jurusan_id=' . $selectedJurusanId : '');

            if (isset($_POST['add']) || isset($_POST['edit'])) {
                $isEdit = isset($_POST['edit']);
                $id = $isEdit ? (int)($_POST['id'] ?? 0) : 0;
                $nama = trim($_POST['nama_mapel'] ?? '');
                $kode = strtoupper(trim($_POST['kode_mapel'] ?? ''));
                $parentLabel = trim($_POST['parent_label'] ?? '');
                $parentLabel = $parentLabel !== '' ? $parentLabel : null;
                $kategori = $_POST['kategori'] ?? 'Kejuruan';
                $urutan = (int)($_POST['urutan'] ?? 1);
                $scope = $_POST['scope'] ?? 'common'; // 'common' or 'jurusan'
                $jurusanId = ($scope === 'jurusan' && !empty($_POST['jurusan_id'])) ? (int)$_POST['jurusan_id'] : null;
                $isPilihan = ($jurusanId !== null) ? 1 : 0;
                $isPkl = (!empty($_POST['is_pkl']) && $jurusanId === null) ? 1 : 0;
                $hasPsaj = ($isPkl === 1) ? 0 : (!empty($_POST['has_psaj']) ? 1 : 0);

                $semestersRaw = $_POST['semesters'] ?? [];
                $semesters = array_values(array_unique(array_map('intval', is_array($semestersRaw) ? $semestersRaw : [])));
                sort($semesters);

                // Aturan bisnis Semester 6 hanya untuk PKL
                if ($isPkl === 1) {
                    $semesters = [6];
                } else {
                    $semesters = array_values(array_filter($semesters, fn($s) => $s >= 1 && $s <= 5));
                }

                if ($nama === '') {
                    $flashError = 'Nama mata pelajaran wajib diisi.';
                } elseif (empty($semesters)) {
                    $flashError = 'Pilih minimal 1 semester aktif (S1–S5, atau S6 khusus PKL).';
                } else {
                    if ($kode === '') {
                        $baseKode = preg_replace('/[^A-Z0-9]+/', '_', strtoupper($nama));
                        $kode = trim(substr($baseKode, 0, 18), '_') . '_' . substr((string)time(), -4);
                    }

                    $conn->begin_transaction();
                    try {
                        if ($isEdit && $id > 0) {
                            $stmt = $conn->prepare("
                                UPDATE master_mapel
                                SET kode_mapel=?, nama_mapel=?, parent_label=?, kategori=?,
                                    jurusan_id=?, is_pilihan=?, has_psaj=?, is_pkl=?, urutan=?
                                WHERE id=?
                            ");
                            $stmt->bind_param(
                                "ssssiiiiii",
                                $kode,
                                $nama,
                                $parentLabel,
                                $kategori,
                                $jurusanId,
                                $isPilihan,
                                $hasPsaj,
                                $isPkl,
                                $urutan,
                                $id
                            );
                            $stmt->execute();
                            $stmt->close();
                            $mapelId = $id;
                        } else {
                            $stmt = $conn->prepare("
                                INSERT INTO master_mapel (kode_mapel, nama_mapel, parent_label, kategori, jurusan_id, is_pilihan, has_psaj, is_pkl, urutan)
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                            ");
                            $stmt->bind_param(
                                "ssssiiiii",
                                $kode,
                                $nama,
                                $parentLabel,
                                $kategori,
                                $jurusanId,
                                $isPilihan,
                                $hasPsaj,
                                $isPkl,
                                $urutan
                            );
                            $stmt->execute();
                            $mapelId = (int)$conn->insert_id;
                            $stmt->close();
                        }

                        // Sync mapel_semester
                        $delSem = $conn->prepare("DELETE FROM mapel_semester WHERE mapel_id = ?");
                        $delSem->bind_param("i", $mapelId);
                        $delSem->execute();
                        $delSem->close();

                        $insSem = $conn->prepare("INSERT INTO mapel_semester (mapel_id, semester) VALUES (?, ?)");
                        foreach ($semesters as $s) {
                            $insSem->bind_param("ii", $mapelId, $s);
                            $insSem->execute();
                        }
                        $insSem->close();

                        $conn->commit();
                        $targetJurusanRedirect = $jurusanId !== null ? '&jurusan_id=' . $jurusanId : $redirectJurusan;
                        header("Location: skl_mapel.php?status=saved" . $targetJurusanRedirect);
                        exit();
                    } catch (Throwable $e) {
                        $conn->rollback();
                        $flashError = 'Gagal menyimpan mapel: ' . $e->getMessage();
                    }
                }
            }

            if (isset($_POST['delete'])) {
                $id = (int)($_POST['id'] ?? 0);
                if ($id > 0) {
                    $stmt = $conn->prepare("DELETE FROM master_mapel WHERE id = ?");
                    $stmt->bind_param("i", $id);
                    $stmt->execute();
                    $stmt->close();
                    header("Location: skl_mapel.php?status=deleted" . $redirectJurusan);
                    exit();
                }
            }
        }

        if (isset($_GET['status'])) {
            if ($_GET['status'] === 'saved') {
                $flashSuccess = 'Data mata pelajaran dan semester aktif berhasil disimpan.';
            } elseif ($_GET['status'] === 'deleted') {
                $flashSuccess = 'Mata pelajaran berhasil dihapus.';
            }
        }

        $commonMapels = $this->nilaiService->getAllMapel(null, true);
        $jurusanMapels = $selectedJurusanId !== null ? $this->nilaiService->getAllMapel($selectedJurusanId, false) : [];

        $pageCSS = [];
        $pageJS = [asset_url('js/app.js')];

        include BASE_PATH . '/resources/layouts/header.php';
        include BASE_PATH . '/resources/admin/skl_mapel.php';
        include BASE_PATH . '/resources/layouts/footer.php';
    }

    /**
     * Halaman input nilai sumber (Rapor S1-S6 + N_PSAJ) & preview hasil olahan SKL otomatis
     */
    public function sklNilai()
    {
        AuthMiddleware::check();
        $conn = $this->conn;
        $nisn = $_GET['nisn'] ?? '';

        if (empty($nisn)) {
            header("Location: siswa.php");
            exit();
        }

        $resSiswa = $conn->prepare("SELECT * FROM data_siswa WHERE nisn = ?");
        $resSiswa->bind_param("s", $nisn);
        $resSiswa->execute();
        $siswa = $resSiswa->get_result()->fetch_assoc();
        $resSiswa->close();

        if (!$siswa) {
            die("Data siswa dengan NISN tersebut tidak ditemukan.");
        }

        $jurusanId = !empty($siswa['jurusan_id'])
            ? (int)$siswa['jurusan_id']
            : $this->nilaiService->resolveJurusanId($siswa['program_keahlian'] ?? '');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $raporInput = $_POST['rapor'] ?? [];
            $psajInput = $_POST['nilai_psaj'] ?? [];

            $this->nilaiService->saveNilaiSumber($nisn, $raporInput, $psajInput, $jurusanId);

            // Update identitas tambahan SKL/Transkrip
            $nis = trim($_POST['nis'] ?? '');
            $konsentrasi = trim($_POST['konsentrasi_keahlian'] ?? '');
            $nomor_skl_raw = trim($_POST['nomor_skl'] ?? '');
            $nomor_skl = $nomor_skl_raw !== '' ? $nomor_skl_raw : null;
            $nomor_transkrip_raw = trim($_POST['nomor_transkrip'] ?? '');
            $nomor_transkrip = $nomor_transkrip_raw !== '' ? $nomor_transkrip_raw : null;
            $updSiswa = $conn->prepare("UPDATE data_siswa SET nis = ?, konsentrasi_keahlian = ?, nomor_skl = ?, nomor_transkrip = ? WHERE nisn = ?");
            $updSiswa->bind_param("sssss", $nis, $konsentrasi, $nomor_skl, $nomor_transkrip, $nisn);
            $updSiswa->execute();
            $updSiswa->close();

            header("Location: skl_nilai.php?nisn=" . urlencode($nisn) . "&status=success");
            exit();
        }

        $processed = $this->nilaiService->getNilaiSiswaProcessed($siswa);
        $settings = $processed['settings'];
        $mapels = $processed['items'];
        $rataRataSkl = $processed['rata_rata_skl'];

        $pageCSS = [];
        $pageJS = [asset_url('js/app.js')];

        include BASE_PATH . '/resources/layouts/header.php';
        include BASE_PATH . '/resources/admin/skl_nilai.php';
        include BASE_PATH . '/resources/layouts/footer.php';
    }

    /**
     * Halaman cetak SKL (Filter per kelas)
     */
    public function sklCetak()
    {
        AuthMiddleware::check();
        $conn = $this->conn;

        $kelas = $_GET['kelas'] ?? '';

        $resKelas = $conn->query("SELECT DISTINCT kelas FROM data_siswa WHERE kelas != '' ORDER BY kelas ASC");
        $kelasList = $resKelas ? $resKelas->fetch_all(MYSQLI_ASSOC) : [];

        $siswa = [];
        $kelengkapan = [];
        if ($kelas) {
            $stmt = $conn->prepare("SELECT nisn, nama, kelas, status_kelulusan FROM data_siswa WHERE kelas = ? AND status_kelulusan = 'LULUS' ORDER BY nama ASC");
            $stmt->bind_param("s", $kelas);
            $stmt->execute();
            $siswa = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();

            $kelengkapan = $this->nilaiService->getKelengkapanByKelas($kelas);
        }

        $pageCSS = [];
        $pageJS = [asset_url('js/app.js')];

        include BASE_PATH . '/resources/layouts/header.php';
        include BASE_PATH . '/resources/admin/skl_cetak.php';
        include BASE_PATH . '/resources/layouts/footer.php';
    }

    /**
     * Halaman cetak Transkrip Industri (Filter per kelas)
     */
    public function cetakTranskrip()
    {
        AuthMiddleware::check();
        $conn = $this->conn;

        $kelas = $_GET['kelas'] ?? '';

        $resKelas = $conn->query("SELECT DISTINCT kelas FROM data_siswa WHERE kelas != '' ORDER BY kelas ASC");
        $kelasList = $resKelas ? $resKelas->fetch_all(MYSQLI_ASSOC) : [];

        $siswa = [];
        $kelengkapan = [];
        if ($kelas) {
            $stmt = $conn->prepare("SELECT nisn, nama, kelas, status_kelulusan FROM data_siswa WHERE kelas = ? AND status_kelulusan = 'LULUS' ORDER BY nama ASC");
            $stmt->bind_param("s", $kelas);
            $stmt->execute();
            $siswa = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();

            $kelengkapan = $this->nilaiService->getKelengkapanByKelas($kelas);
        }

        $pageCSS = [];
        $pageJS = [asset_url('js/app.js')];

        include BASE_PATH . '/resources/layouts/header.php';
        include BASE_PATH . '/resources/admin/cetak_transkrip.php';
        include BASE_PATH . '/resources/layouts/footer.php';
    }

    /**
     * Halaman cetak Transkrip Nilai Akademik (Filter per kelas)
     */
    public function cetakTranskripNilai()
    {
        AuthMiddleware::check();
        $conn = $this->conn;

        $kelas = $_GET['kelas'] ?? '';

        $resKelas = $conn->query("SELECT DISTINCT kelas FROM data_siswa WHERE kelas != '' ORDER BY kelas ASC");
        $kelasList = $resKelas ? $resKelas->fetch_all(MYSQLI_ASSOC) : [];

        $siswa = [];
        $kelengkapan = [];
        if ($kelas) {
            $stmt = $conn->prepare("SELECT nisn, nama, kelas, status_kelulusan FROM data_siswa WHERE kelas = ? AND status_kelulusan = 'LULUS' ORDER BY nama ASC");
            $stmt->bind_param("s", $kelas);
            $stmt->execute();
            $siswa = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();

            $kelengkapan = $this->nilaiService->getKelengkapanByKelas($kelas);
        }

        $pageCSS = [];
        $pageJS = [asset_url('js/app.js')];

        include BASE_PATH . '/resources/layouts/header.php';
        include BASE_PATH . '/resources/admin/cetak_transkrip_nilai.php';
        include BASE_PATH . '/resources/layouts/footer.php';
    }

    /**
     * Halaman Rekap Identitas & Nilai Mapel Per Semester Seluruh Siswa
     */
    public function rekapNilai()
    {
        AuthMiddleware::check();
        $conn = $this->conn;

        $q = trim($_GET['q'] ?? '');
        $jurusanId = isset($_GET['jurusan_id']) && $_GET['jurusan_id'] !== '' ? (int)$_GET['jurusan_id'] : null;
        $kelas = trim($_GET['kelas'] ?? '');
        $status = trim($_GET['status'] ?? '');
        $semester = trim($_GET['semester'] ?? 'all');
        $kelengkapanFilter = trim($_GET['kelengkapan'] ?? '');

        $allowedSemesters = ['all', '1', '2', '3', '4', '5', '6', 'psaj'];
        if (!in_array($semester, $allowedSemesters, true)) {
            $semester = 'all';
        }
        $allowedStatus = ['', 'LULUS', 'TIDAK LULUS', '-'];
        if (!in_array($status, $allowedStatus, true)) {
            $status = '';
        }
        if (!in_array($kelengkapanFilter, ['', 'lengkap', 'belum'], true)) {
            $kelengkapanFilter = '';
        }

        $jurusanList = $this->nilaiService->getJurusanList();
        $resKelas = $conn->query("SELECT DISTINCT kelas FROM data_siswa WHERE kelas != '' ORDER BY kelas ASC");
        $kelasList = $resKelas ? $resKelas->fetch_all(MYSQLI_ASSOC) : [];

        // Query siswa sesuai filter
        $where = [];
        $params = [];
        $types = '';

        if ($q !== '') {
            $like = '%' . $q . '%';
            $where[] = "(s.nisn LIKE ? OR s.nis LIKE ? OR s.nama LIKE ? OR s.nomor_ijazah LIKE ?)";
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
            $types .= 'ssss';
        }
        if ($jurusanId !== null) {
            $where[] = "s.jurusan_id = ?";
            $params[] = $jurusanId;
            $types .= 'i';
        }
        if ($kelas !== '') {
            $where[] = "s.kelas = ?";
            $params[] = $kelas;
            $types .= 's';
        }
        if ($status !== '') {
            $where[] = "s.status_kelulusan = ?";
            $params[] = $status;
            $types .= 's';
        }

        $sql = "SELECT s.*, j.kode_jurusan
                FROM data_siswa s
                LEFT JOIN jurusan j ON s.jurusan_id = j.id";
        if (!empty($where)) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }
        $sql .= " ORDER BY s.kelas ASC, s.nama ASC";

        if (!empty($params)) {
            $stmt = $conn->prepare($sql);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            $rawStudents = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        } else {
            $resSiswa = $conn->query($sql);
            $rawStudents = $resSiswa ? $resSiswa->fetch_all(MYSQLI_ASSOC) : [];
        }

        // Tentukan kolom mapel: jika seluruh hasil berasal dari 1 jurusan, gunakan mapel jurusan tersebut
        $effectiveJurusanId = $jurusanId;
        if ($effectiveJurusanId === null && !empty($rawStudents)) {
            $distinctJurusanIds = array_values(array_unique(array_filter(array_map(
                fn($r) => !empty($r['jurusan_id']) ? (int)$r['jurusan_id'] : null,
                $rawStudents
            ))));
            if (count($distinctJurusanIds) === 1) {
                $effectiveJurusanId = $distinctJurusanIds[0];
            }
        }

        $allColumnsMapel = $effectiveJurusanId !== null
            ? $this->nilaiService->getMapelForJurusan($effectiveJurusanId)
            : $this->nilaiService->getAllMapel();

        $displayMapels = [];
        foreach ($allColumnsMapel as $m) {
            $sems = array_map('intval', $m['semesters'] ?? []);
            if ($semester === 'all') {
                $subcols = $sems;
                if (!empty($m['has_psaj'])) {
                    $subcols[] = 'psaj';
                }
                if (!empty($subcols)) {
                    $m['subcols'] = $subcols;
                    $displayMapels[] = $m;
                }
            } elseif ($semester === 'psaj') {
                if (!empty($m['has_psaj'])) {
                    $m['subcols'] = ['psaj'];
                    $displayMapels[] = $m;
                }
            } else {
                $semInt = (int)$semester;
                if (in_array($semInt, $sems, true)) {
                    $m['subcols'] = [$semInt];
                    $displayMapels[] = $m;
                }
            }
        }

        // Ambil nilai_rapor dan nilai_psaj secara bulk untuk seluruh NISN hasil filter
        $raporMap = [];
        $psajMap = [];
        if (!empty($rawStudents)) {
            $nisns = array_column($rawStudents, 'nisn');
            $placeholders = implode(',', array_fill(0, count($nisns), '?'));
            $bindTypes = str_repeat('s', count($nisns));

            $stmtR = $conn->prepare("SELECT nisn, mapel_id, semester, nilai FROM nilai_rapor WHERE nisn IN ($placeholders)");
            $stmtR->bind_param($bindTypes, ...$nisns);
            $stmtR->execute();
            $resR = $stmtR->get_result();
            while ($row = $resR->fetch_assoc()) {
                $raporMap[$row['nisn']][(int)$row['mapel_id']][(int)$row['semester']] = $row['nilai'];
            }
            $stmtR->close();

            $stmtP = $conn->prepare("SELECT nisn, mapel_id, nilai FROM nilai_psaj WHERE nisn IN ($placeholders)");
            $stmtP->bind_param($bindTypes, ...$nisns);
            $stmtP->execute();
            $resP = $stmtP->get_result();
            while ($row = $resP->fetch_assoc()) {
                $psajMap[$row['nisn']][(int)$row['mapel_id']] = $row['nilai'];
            }
            $stmtP->close();
        }

        // Hitung kelengkapan nilai per siswa & terapkan filter kelengkapan
        $sklSettings = $this->nilaiService->getSettings();
        $mapelByJurusanCache = [];
        $students = [];
        $totalLengkap = 0;
        $totalBelum = 0;

        foreach ($rawStudents as $s) {
            $s['_nomor_skl_efektif'] = $this->nilaiService->formatNomorSkl($s, $sklSettings);
            $s['_nomor_transkrip_efektif'] = $this->nilaiService->formatNomorTranskrip($s, $sklSettings);
            $jId = !empty($s['jurusan_id']) ? (int)$s['jurusan_id'] : null;
            $cacheKey = $jId === null ? 'null' : (string)$jId;
            if (!isset($mapelByJurusanCache[$cacheKey])) {
                $mapelByJurusanCache[$cacheKey] = $this->nilaiService->getMapelForJurusan($jId);
            }

            $nisn = $s['nisn'];
            $expected = 0;
            $filled = 0;
            foreach ($mapelByJurusanCache[$cacheKey] as $m) {
                $mId = (int)$m['id'];
                foreach ($m['semesters'] as $sem) {
                    $expected++;
                    if (isset($raporMap[$nisn][$mId][(int)$sem]) && $raporMap[$nisn][$mId][(int)$sem] !== '') {
                        $filled++;
                    }
                }
                if (!empty($m['has_psaj'])) {
                    $expected++;
                    if (isset($psajMap[$nisn][$mId]) && $psajMap[$nisn][$mId] !== '') {
                        $filled++;
                    }
                }
            }

            $isComplete = ($expected > 0 && $filled >= $expected);
            $s['_filled'] = $filled;
            $s['_expected'] = $expected;
            $s['_is_complete'] = $isComplete;

            if ($kelengkapanFilter === 'lengkap' && !$isComplete) {
                continue;
            }
            if ($kelengkapanFilter === 'belum' && $isComplete) {
                continue;
            }

            if ($isComplete) {
                $totalLengkap++;
            } else {
                $totalBelum++;
            }
            $students[] = $s;
        }

        $totalSiswa = count($students);
        $totalMapelShown = count($displayMapels);

        $pageCSS = [];
        $pageJS = [asset_url('js/app.js')];

        include BASE_PATH . '/resources/layouts/header.php';
        include BASE_PATH . '/resources/admin/rekap_nilai.php';
        include BASE_PATH . '/resources/layouts/footer.php';
    }

    /**
     * Halaman Manajemen Akun Admin (Tambah, Edit, Reset Password, Hapus)
     */
    public function akun()
    {
        AuthMiddleware::check();
        $conn = $this->conn;
        $currentUserId = (int)($_SESSION['user_id'] ?? 0);

        $flashSuccess = '';
        $flashError = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            if ($action === 'add') {
                $namaLengkap = trim($_POST['nama_lengkap'] ?? '');
                $username = trim($_POST['username'] ?? '');
                $password = (string)($_POST['password'] ?? '');
                $passwordConfirm = (string)($_POST['password_confirm'] ?? '');

                if ($namaLengkap === '' || $username === '' || $password === '') {
                    $flashError = 'Nama lengkap, username, dan password wajib diisi.';
                } elseif (!preg_match('/^[a-zA-Z0-9._-]{3,50}$/', $username)) {
                    $flashError = 'Username harus 3-50 karakter dan hanya boleh huruf, angka, titik, underscore, atau tanda hubung.';
                } elseif (strlen($password) < 6) {
                    $flashError = 'Password minimal 6 karakter.';
                } elseif ($password !== $passwordConfirm) {
                    $flashError = 'Konfirmasi password tidak cocok.';
                } else {
                    $stmtCheck = $conn->prepare("SELECT id FROM data_login WHERE username = ? LIMIT 1");
                    $stmtCheck->bind_param("s", $username);
                    $stmtCheck->execute();
                    $exists = $stmtCheck->get_result()->num_rows > 0;
                    $stmtCheck->close();

                    if ($exists) {
                        $flashError = 'Username sudah digunakan oleh akun lain.';
                    } else {
                        $hash = password_hash($password, PASSWORD_DEFAULT);
                        $stmtIns = $conn->prepare("INSERT INTO data_login (username, password, nama_lengkap) VALUES (?, ?, ?)");
                        $stmtIns->bind_param("sss", $username, $hash, $namaLengkap);
                        if ($stmtIns->execute()) {
                            $stmtIns->close();
                            header("Location: akun.php?status=added");
                            exit();
                        }
                        $stmtIns->close();
                        $flashError = 'Gagal menambahkan akun baru.';
                    }
                }
            } elseif ($action === 'edit') {
                $id = (int)($_POST['id'] ?? 0);
                $namaLengkap = trim($_POST['nama_lengkap'] ?? '');
                $username = trim($_POST['username'] ?? '');
                $password = (string)($_POST['password'] ?? '');
                $passwordConfirm = (string)($_POST['password_confirm'] ?? '');

                if ($id <= 0 || $namaLengkap === '' || $username === '') {
                    $flashError = 'ID, nama lengkap, dan username wajib diisi.';
                } elseif (!preg_match('/^[a-zA-Z0-9._-]{3,50}$/', $username)) {
                    $flashError = 'Username harus 3-50 karakter dan hanya boleh huruf, angka, titik, underscore, atau tanda hubung.';
                } elseif ($password !== '' && strlen($password) < 6) {
                    $flashError = 'Password baru minimal 6 karakter.';
                } elseif ($password !== '' && $password !== $passwordConfirm) {
                    $flashError = 'Konfirmasi password baru tidak cocok.';
                } else {
                    $stmtCheck = $conn->prepare("SELECT id FROM data_login WHERE username = ? AND id != ? LIMIT 1");
                    $stmtCheck->bind_param("si", $username, $id);
                    $stmtCheck->execute();
                    $exists = $stmtCheck->get_result()->num_rows > 0;
                    $stmtCheck->close();

                    if ($exists) {
                        $flashError = 'Username sudah digunakan oleh akun lain.';
                    } else {
                        if ($password !== '') {
                            $hash = password_hash($password, PASSWORD_DEFAULT);
                            $stmtUpd = $conn->prepare("UPDATE data_login SET username = ?, nama_lengkap = ?, password = ? WHERE id = ?");
                            $stmtUpd->bind_param("sssi", $username, $namaLengkap, $hash, $id);
                        } else {
                            $stmtUpd = $conn->prepare("UPDATE data_login SET username = ?, nama_lengkap = ? WHERE id = ?");
                            $stmtUpd->bind_param("ssi", $username, $namaLengkap, $id);
                        }

                        if ($stmtUpd->execute()) {
                            $stmtUpd->close();
                            if ($id === $currentUserId) {
                                $_SESSION['username'] = $username;
                                $_SESSION['nama_lengkap'] = $namaLengkap;
                            }
                            header("Location: akun.php?status=updated");
                            exit();
                        }
                        $stmtUpd->close();
                        $flashError = 'Gagal memperbarui data akun.';
                    }
                }
            } elseif ($action === 'delete') {
                $id = (int)($_POST['id'] ?? 0);
                if ($id <= 0) {
                    $flashError = 'Akun tidak valid.';
                } elseif ($id === $currentUserId) {
                    $flashError = 'Anda tidak dapat menghapus akun yang sedang digunakan untuk login.';
                } else {
                    $resCount = $conn->query("SELECT COUNT(*) AS cnt FROM data_login");
                    $totalAccounts = $resCount ? (int)$resCount->fetch_assoc()['cnt'] : 0;

                    if ($totalAccounts <= 1) {
                        $flashError = 'Minimal harus ada 1 akun admin aktif di dalam sistem.';
                    } else {
                        $stmtDel = $conn->prepare("DELETE FROM data_login WHERE id = ?");
                        $stmtDel->bind_param("i", $id);
                        $stmtDel->execute();
                        $stmtDel->close();
                        header("Location: akun.php?status=deleted");
                        exit();
                    }
                }
            }
        }

        if (isset($_GET['status'])) {
            if ($_GET['status'] === 'added') {
                $flashSuccess = 'Akun admin baru berhasil ditambahkan.';
            } elseif ($_GET['status'] === 'updated') {
                $flashSuccess = 'Data akun admin berhasil diperbarui.';
            } elseif ($_GET['status'] === 'deleted') {
                $flashSuccess = 'Akun admin berhasil dihapus.';
            }
        }

        $resAccounts = $conn->query("SELECT id, username, nama_lengkap, created_at FROM data_login ORDER BY id ASC");
        $accounts = $resAccounts ? $resAccounts->fetch_all(MYSQLI_ASSOC) : [];

        $pageCSS = [];
        $pageJS = [asset_url('js/app.js')];

        include BASE_PATH . '/resources/layouts/header.php';
        include BASE_PATH . '/resources/admin/akun.php';
        include BASE_PATH . '/resources/layouts/footer.php';
    }

    /**
     * Halaman Edit Template Isi & Nomenklatur Dokumen (Kop/TTD, SKL, Transkrip Akademik, Transkrip Industri)
     */
    public function templateDokumen()
    {
        AuthMiddleware::check();

        $tabKeys = [
            'kop' => [
                'kop_baris_1', 'kop_baris_2', 'kop_baris_3', 'kop_baris_4',
                'kop_alamat_1', 'kop_alamat_2', 'kop_alamat_3',
                'ttd_jabatan', 'ttd_label_nip',
            ],
            'skl' => [
                'skl_judul', 'skl_prefix_nomor',
                'skl_paragraf_pembuka', 'skl_paragraf_kelulusan', 'skl_paragraf_penutup',
                'skl_label_kat_umum', 'skl_label_kat_kejuruan', 'skl_label_kat_mulok',
                'skl_label_rata_rata', 'skl_label_foto',
            ],
            'transkrip_akademik' => [
                'tr_judul', 'tr_prefix_nomor',
                'tr_label_kat_umum', 'tr_label_kat_kejuruan', 'tr_label_kat_mulok',
                'tr_label_mapel_pilihan', 'tr_label_rata_rata', 'tr_label_foto',
            ],
            'transkrip_industri' => [
                'ind_judul', 'ind_header_psaj',
                'ind_label_kat_umum', 'ind_label_kat_kejuruan', 'ind_label_kat_mulok',
                'ind_catatan_kaki',
            ],
        ];

        $activeTab = $_GET['tab'] ?? 'kop';
        if (!array_key_exists($activeTab, $tabKeys)) {
            $activeTab = 'kop';
        }

        $flashSuccess = '';
        $flashError = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $postTab = $_POST['tab'] ?? $activeTab;
            if (!array_key_exists($postTab, $tabKeys)) {
                $postTab = 'kop';
            }
            $action = $_POST['action'] ?? 'save_tab';

            if ($action === 'reset_tab') {
                $this->nilaiService->resetDocumentTemplates($tabKeys[$postTab]);
                header('Location: template_dokumen.php?tab=' . urlencode($postTab) . '&status=reset');
                exit();
            } else {
                $toSave = [];
                $postedFields = $_POST['tpl'] ?? [];
                foreach ($tabKeys[$postTab] as $key) {
                    if (array_key_exists($key, $postedFields)) {
                        $toSave[$key] = (string)$postedFields[$key];
                    }
                }
                $this->nilaiService->saveDocumentTemplates($toSave);
                header('Location: template_dokumen.php?tab=' . urlencode($postTab) . '&status=saved');
                exit();
            }
        }

        if (isset($_GET['status'])) {
            if ($_GET['status'] === 'saved') {
                $flashSuccess = 'Perubahan template dokumen berhasil disimpan.';
            } elseif ($_GET['status'] === 'reset') {
                $flashSuccess = 'Bagian template dokumen berhasil dikembalikan ke pengaturan default.';
            }
        }

        $tpl = $this->nilaiService->getDocumentTemplates();
        $defaults = $this->nilaiService->getDefaultDocumentTemplates();
        $settings = $this->nilaiService->getSettings();

        $resSample = $this->conn->query("SELECT nisn, nama, kelas, status_kelulusan FROM data_siswa ORDER BY (status_kelulusan = 'LULUS') DESC, kelas ASC, nama ASC LIMIT 30");
        $sampleStudents = $resSample ? $resSample->fetch_all(MYSQLI_ASSOC) : [];

        $pageCSS = [];
        $pageJS = [asset_url('js/app.js')];

        include BASE_PATH . '/resources/layouts/header.php';
        include BASE_PATH . '/resources/admin/template_dokumen.php';
        include BASE_PATH . '/resources/layouts/footer.php';
    }

    /**
     * Proses logout
     */
    public function logout()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_unset();
        session_destroy();
        header('Location: ' . base_url('admin/login.php'));
        exit();
    }
}
