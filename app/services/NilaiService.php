<?php

/**
 * NilaiService
 * Mengelola kurikulum mapel (termasuk mapel pilihan per jurusan & aturan semester),
 * penyimpanan nilai sumber (nilai_rapor S1-S6 & nilai_psaj),
 * serta pengolahan nilai menjadi Nilai SKL & Transkrip.
 */
class NilaiService
{
    private mysqli $conn;
    private ?array $settingsCache = null;
    private ?array $jurusanCache = null;
    private ?array $urutanCache = null;
    private ?string $urutanCacheMode = null;
    private ?array $docTemplatesCache = null;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    /**
     * Ambil pengaturan SKL & bobot pengolahan nilai
     */
    public function getSettings(): array
    {
        if ($this->settingsCache !== null) {
            return $this->settingsCache;
        }

        $defaults = [
            'id' => 1,
            'nama_sekolah' => 'SMK Negeri 1 Wadaslintang',
            'npsn' => '20362773',
            'kurikulum' => 'Kurikulum Merdeka',
            'alamat_sekolah' => null,
            'kota_kabupaten' => 'Kabupaten Wonosobo',
            'provinsi' => 'Jawa Tengah',
            'kepala_sekolah' => '-',
            'nip_kepala_sekolah' => '-',
            'tanggal_skl' => date('Y-m-d'),
            'tanggal_transkrip' => null,
            'tanggal_transkrip_industri' => null,
            'tahun_ajaran' => '2025/2026',
            'kop_surat' => null,
            'bobot_rapor' => 60.00,
            'bobot_psaj' => 40.00,
            'mode_psaj_non_ujian' => 'round_avg',
            'nomor_transkrip_offset' => 1028,
            'format_nomor_skl' => '400.3.11.1/{NO_URUT}/{TAHUN}',
            'nomor_skl_awal' => 1,
            'nomor_skl_digit' => 3,
            'format_nomor_transkrip' => '400.3.11.1/{NO_URUT}/{TAHUN}',
            'nomor_transkrip_awal' => 1029,
            'nomor_transkrip_digit' => 4,
            'urutan_penomoran' => 'kelas_nama',
        ];

        $res = $this->conn->query("SELECT * FROM skl_settings WHERE id = 1 LIMIT 1");
        if ($res && $row = $res->fetch_assoc()) {
            $row['bobot_rapor'] = isset($row['bobot_rapor']) ? (float)$row['bobot_rapor'] : 60.0;
            $row['bobot_psaj'] = isset($row['bobot_psaj']) ? (float)$row['bobot_psaj'] : 40.0;
            $row['mode_psaj_non_ujian'] = $row['mode_psaj_non_ujian'] ?? 'round_avg';
            $row['nomor_transkrip_offset'] = isset($row['nomor_transkrip_offset']) ? (int)$row['nomor_transkrip_offset'] : 1028;
            $row['format_nomor_skl'] = !empty($row['format_nomor_skl']) ? (string)$row['format_nomor_skl'] : $defaults['format_nomor_skl'];
            $row['nomor_skl_awal'] = isset($row['nomor_skl_awal']) ? (int)$row['nomor_skl_awal'] : $defaults['nomor_skl_awal'];
            $row['nomor_skl_digit'] = isset($row['nomor_skl_digit']) ? max(1, min(8, (int)$row['nomor_skl_digit'])) : $defaults['nomor_skl_digit'];
            $row['format_nomor_transkrip'] = !empty($row['format_nomor_transkrip']) ? (string)$row['format_nomor_transkrip'] : $defaults['format_nomor_transkrip'];
            $row['nomor_transkrip_awal'] = isset($row['nomor_transkrip_awal']) ? (int)$row['nomor_transkrip_awal'] : $defaults['nomor_transkrip_awal'];
            $row['nomor_transkrip_digit'] = isset($row['nomor_transkrip_digit']) ? max(1, min(8, (int)$row['nomor_transkrip_digit'])) : $defaults['nomor_transkrip_digit'];
            $row['urutan_penomoran'] = in_array($row['urutan_penomoran'] ?? '', ['kelas_nama', 'nis', 'nisn'], true) ? $row['urutan_penomoran'] : 'kelas_nama';
            $this->settingsCache = array_merge($defaults, $row);
        } else {
            $this->settingsCache = $defaults;
        }

        return $this->settingsCache;
    }

    /**
     * Ambil seluruh daftar jurusan
     */
    public function getJurusanList(): array
    {
        if ($this->jurusanCache !== null) {
            return $this->jurusanCache;
        }

        $res = $this->conn->query("SELECT * FROM jurusan ORDER BY id ASC");
        $this->jurusanCache = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
        return $this->jurusanCache;
    }

    /**
     * Cocokkan nama program keahlian / kode jurusan ke jurusan_id
     */
    public function resolveJurusanId(?string $programOrKode): ?int
    {
        $needle = strtolower(trim((string)$programOrKode));
        if ($needle === '') {
            return null;
        }

        foreach ($this->getJurusanList() as $j) {
            if (
                strtolower(trim($j['program_keahlian'])) === $needle ||
                strtolower(trim($j['kode_jurusan'])) === $needle
            ) {
                return (int)$j['id'];
            }
        }

        return null;
    }

    /**
     * Ambil mapel beserta daftar semester aktifnya.
     * - $jurusanId !== null: ambil mapel bersama (jurusan_id IS NULL) + mapel khusus jurusan tsb.
     * - $jurusanId === null: hanya mapel bersama (jurusan_id IS NULL).
     */
    public function getMapelForJurusan(?int $jurusanId): array
    {
        if ($jurusanId !== null) {
            $stmt = $this->conn->prepare("
                SELECT m.*, j.kode_jurusan, j.program_keahlian AS jurusan_nama
                FROM master_mapel m
                LEFT JOIN jurusan j ON m.jurusan_id = j.id
                WHERE m.jurusan_id IS NULL OR m.jurusan_id = ?
                ORDER BY m.urutan ASC, m.id ASC
            ");
            $stmt->bind_param("i", $jurusanId);
            $stmt->execute();
            $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        } else {
            $res = $this->conn->query("
                SELECT m.*, NULL AS kode_jurusan, NULL AS jurusan_nama
                FROM master_mapel m
                WHERE m.jurusan_id IS NULL
                ORDER BY m.urutan ASC, m.id ASC
            ");
            $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
        }

        return $this->attachSemesters($rows);
    }

    /**
     * Ambil seluruh mapel (opsional filter by jurusan_id atau hanya mapel bersama)
     */
    public function getAllMapel(?int $jurusanFilter = null, bool $onlyCommon = false): array
    {
        if ($onlyCommon) {
            $res = $this->conn->query("
                SELECT m.*, NULL AS kode_jurusan, NULL AS jurusan_nama
                FROM master_mapel m
                WHERE m.jurusan_id IS NULL
                ORDER BY m.urutan ASC, m.id ASC
            ");
            $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
        } elseif ($jurusanFilter !== null) {
            $stmt = $this->conn->prepare("
                SELECT m.*, j.kode_jurusan, j.program_keahlian AS jurusan_nama
                FROM master_mapel m
                LEFT JOIN jurusan j ON m.jurusan_id = j.id
                WHERE m.jurusan_id = ?
                ORDER BY m.urutan ASC, m.id ASC
            ");
            $stmt->bind_param("i", $jurusanFilter);
            $stmt->execute();
            $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
            $stmt->close();
        } else {
            $res = $this->conn->query("
                SELECT m.*, j.kode_jurusan, j.program_keahlian AS jurusan_nama
                FROM master_mapel m
                LEFT JOIN jurusan j ON m.jurusan_id = j.id
                ORDER BY m.urutan ASC, m.jurusan_id ASC, m.id ASC
            ");
            $rows = $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
        }

        return $this->attachSemesters($rows);
    }

    /**
     * Tempelkan array semester aktif ke setiap baris mapel
     */
    private function attachSemesters(array $mapelRows): array
    {
        if (empty($mapelRows)) {
            return [];
        }

        $semMap = [];
        $res = $this->conn->query("SELECT mapel_id, semester FROM mapel_semester ORDER BY semester ASC");
        if ($res) {
            while ($r = $res->fetch_assoc()) {
                $semMap[(int)$r['mapel_id']][] = (int)$r['semester'];
            }
        }

        foreach ($mapelRows as &$row) {
            $id = (int)$row['id'];
            $row['id'] = $id;
            $row['jurusan_id'] = $row['jurusan_id'] !== null ? (int)$row['jurusan_id'] : null;
            $row['is_pilihan'] = (int)$row['is_pilihan'];
            $row['has_psaj'] = (int)$row['has_psaj'];
            $row['is_pkl'] = (int)$row['is_pkl'];
            $row['urutan'] = (int)$row['urutan'];
            $row['semesters'] = $semMap[$id] ?? [];
        }
        unset($row);

        return $mapelRows;
    }

    /**
     * Ambil & olah nilai sumber siswa menjadi Nilai SKL & Transkrip
     */
    public function getNilaiSiswaProcessed(array $siswa): array
    {
        $settings = $this->getSettings();
        $bobotRapor = (float)$settings['bobot_rapor'];
        $bobotPsaj = (float)$settings['bobot_psaj'];
        $modeNonUjian = $settings['mode_psaj_non_ujian'];

        $nisn = $siswa['nisn'];
        $jurusanId = !empty($siswa['jurusan_id'])
            ? (int)$siswa['jurusan_id']
            : $this->resolveJurusanId($siswa['program_keahlian'] ?? '');

        $mapels = $this->getMapelForJurusan($jurusanId);

        // Fetch raw nilai_rapor
        $raporRaw = [];
        $stmtRapor = $this->conn->prepare("SELECT mapel_id, semester, nilai FROM nilai_rapor WHERE nisn = ?");
        $stmtRapor->bind_param("s", $nisn);
        $stmtRapor->execute();
        $resRapor = $stmtRapor->get_result();
        while ($r = $resRapor->fetch_assoc()) {
            $raporRaw[(int)$r['mapel_id']][(int)$r['semester']] = (float)$r['nilai'];
        }
        $stmtRapor->close();

        // Fetch raw nilai_psaj
        $psajRaw = [];
        $stmtPsaj = $this->conn->prepare("SELECT mapel_id, nilai FROM nilai_psaj WHERE nisn = ?");
        $stmtPsaj->bind_param("s", $nisn);
        $stmtPsaj->execute();
        $resPsaj = $stmtPsaj->get_result();
        while ($r = $resPsaj->fetch_assoc()) {
            $psajRaw[(int)$r['mapel_id']] = (float)$r['nilai'];
        }
        $stmtPsaj->close();

        $items = [];
        $grouped = ['Umum' => [], 'Kejuruan' => [], 'Muatan Lokal' => []];
        $sumSkl = 0.0;
        $countSkl = 0;
        $mapelLengkap = 0;

        foreach ($mapels as $m) {
            $mid = $m['id'];
            $semAktif = $m['semesters'];
            $rapor = [1 => null, 2 => null, 3 => null, 4 => null, 5 => null, 6 => null];
            $activeValues = [];
            $allActiveFilled = !empty($semAktif);

            foreach ($semAktif as $s) {
                if (isset($raporRaw[$mid][$s])) {
                    $rapor[$s] = $raporRaw[$mid][$s];
                    $activeValues[] = $raporRaw[$mid][$s];
                } else {
                    $allActiveFilled = false;
                }
            }

            $rataRapor = !empty($activeValues) ? round(array_sum($activeValues) / count($activeValues), 2) : null;
            $nilaiPsaj = ($m['has_psaj'] === 1 && isset($psajRaw[$mid])) ? $psajRaw[$mid] : null;

            // Nilai PSAJ untuk tampilan Transkrip
            if ($m['has_psaj'] === 1) {
                $nilaiPsajTranskrip = $nilaiPsaj;
            } elseif ($m['is_pkl'] === 1) {
                $nilaiPsajTranskrip = null;
            } else {
                $nilaiPsajTranskrip = ($modeNonUjian === 'round_avg' && $rataRapor !== null)
                    ? (float)round($rataRapor)
                    : null;
            }

            // Perhitungan Nilai SKL otomatis
            $nilaiSkl = null;
            if ($rataRapor !== null) {
                if ($m['has_psaj'] === 1) {
                    if ($nilaiPsaj !== null) {
                        $nilaiSkl = round(($bobotRapor / 100.0) * $rataRapor + ($bobotPsaj / 100.0) * $nilaiPsaj, 2);
                    }
                } else {
                    $nilaiSkl = round($rataRapor, 2);
                }
            }

            $isLengkap = $allActiveFilled && ($m['has_psaj'] === 0 || $nilaiPsaj !== null);
            if ($isLengkap) {
                $mapelLengkap++;
            }

            if ($nilaiSkl !== null) {
                $sumSkl += $nilaiSkl;
                $countSkl++;
            }

            $item = [
                'id' => $mid,
                'kode_mapel' => $m['kode_mapel'],
                'nama_mapel' => $m['nama_mapel'],
                'parent_label' => $m['parent_label'],
                'kategori' => $m['kategori'],
                'jurusan_id' => $m['jurusan_id'],
                'is_pilihan' => $m['is_pilihan'],
                'has_psaj' => $m['has_psaj'],
                'is_pkl' => $m['is_pkl'],
                'urutan' => $m['urutan'],
                'semesters_aktif' => $semAktif,
                'rapor' => $rapor,
                'rata_rapor' => $rataRapor,
                'nilai_psaj' => $nilaiPsaj,
                'nilai_psaj_transkrip' => $nilaiPsajTranskrip,
                'nilai_skl' => $nilaiSkl,
                'is_lengkap' => $isLengkap,
            ];

            $items[] = $item;
            $grouped[$m['kategori']][] = $item;
        }

        $totalMapel = count($items);
        $rataRataSkl = $countSkl > 0 ? round($sumSkl / $countSkl, 2) : 0.0;

        // Pengolahan khusus Transkrip Nilai (Akademik): kelompok Mapel Pilihan dihitung sebagai 1 mapel
        $pilihanItems = [];
        $sumNonPilihan = 0.0;
        $countNonPilihan = 0;
        $sumPilihan = 0.0;
        $countPilihan = 0;

        foreach ($items as $it) {
            if ($it['is_pilihan'] === 1) {
                $pilihanItems[] = $it;
                if ($it['nilai_skl'] !== null) {
                    $sumPilihan += $it['nilai_skl'];
                    $countPilihan++;
                }
            } else {
                if ($it['nilai_skl'] !== null) {
                    $sumNonPilihan += $it['nilai_skl'];
                    $countNonPilihan++;
                }
            }
        }

        $pilihanAvgSkl = $countPilihan > 0 ? round($sumPilihan / $countPilihan, 2) : null;
        $totalForTranskrip = $sumNonPilihan + ($pilihanAvgSkl ?? 0.0);
        $countForTranskrip = $countNonPilihan + ($pilihanAvgSkl !== null ? 1 : 0);
        $rataRataTranskripNilai = $countForTranskrip > 0 ? round($totalForTranskrip / $countForTranskrip, 2) : 0.0;

        return [
            'settings' => $settings,
            'jurusan_id' => $jurusanId,
            'items' => $items,
            'grouped' => $grouped,
            'pilihan_items' => $pilihanItems,
            'pilihan_avg_skl' => $pilihanAvgSkl,
            'rata_rata_skl' => $rataRataSkl,
            'rata_rata_transkrip_nilai' => $rataRataTranskripNilai,
            'total_mapel' => $totalMapel,
            'mapel_lengkap' => $mapelLengkap,
            'is_lengkap_semua' => ($totalMapel > 0 && $mapelLengkap === $totalMapel),
        ];
    }

    /**
     * Peta urutan siswa (1-based rank berdasarkan NISN) untuk penomoran dinamis SKL & Transkrip
     */
    public function getUrutanSiswaMap(string $mode = 'kelas_nama'): array
    {
        if (!in_array($mode, ['kelas_nama', 'nis', 'nisn'], true)) {
            $mode = 'kelas_nama';
        }

        if ($this->urutanCache !== null && $this->urutanCacheMode === $mode) {
            return $this->urutanCache;
        }

        if ($mode === 'nis') {
            $orderBy = "(nis IS NULL OR nis = ''), nis ASC, nama ASC, nisn ASC";
        } elseif ($mode === 'nisn') {
            $orderBy = "nisn ASC";
        } else {
            $orderBy = "kelas ASC, nama ASC, nisn ASC";
        }

        $res = $this->conn->query("SELECT nisn FROM data_siswa ORDER BY {$orderBy}");
        $map = [];
        $rank = 1;
        if ($res) {
            while ($r = $res->fetch_assoc()) {
                $map[$r['nisn']] = $rank++;
            }
        }

        $this->urutanCache = $map;
        $this->urutanCacheMode = $mode;
        return $map;
    }

    /**
     * Render template penomoran dinamis dengan placeholder {NO_URUT}, {TAHUN}, {BULAN}, {BULAN_ROMAWI}, {KODE_JURUSAN}, {KELAS}, {NIS}, {NISN}
     */
    private function renderNomorTemplate(string $template, int $noUrut, int $digit, string $tglRef, array $siswa): string
    {
        $digit = max(1, min(8, $digit));
        $noUrutPadded = str_pad((string)max(0, $noUrut), $digit, '0', STR_PAD_LEFT);

        $ts = strtotime($tglRef) ?: time();
        $tahun = date('Y', $ts);
        $bulan = date('m', $ts);
        $romawi = [1 => 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        $bulanRomawi = $romawi[(int)$bulan] ?? 'I';

        $kodeJurusan = trim((string)($siswa['kode_jurusan'] ?? ''));
        if ($kodeJurusan === '' && !empty($siswa['jurusan_id'])) {
            foreach ($this->getJurusanList() as $j) {
                if ((int)$j['id'] === (int)$siswa['jurusan_id']) {
                    $kodeJurusan = (string)$j['kode_jurusan'];
                    break;
                }
            }
        }

        $replacements = [
            '{NO_URUT}' => $noUrutPadded,
            '{TAHUN}' => $tahun,
            '{BULAN}' => $bulan,
            '{BULAN_ROMAWI}' => $bulanRomawi,
            '{KODE_JURUSAN}' => $kodeJurusan,
            '{KELAS}' => trim((string)($siswa['kelas'] ?? '')),
            '{NIS}' => trim((string)($siswa['nis'] ?? '')),
            '{NISN}' => trim((string)($siswa['nisn'] ?? '')),
        ];

        return strtr($template, $replacements);
    }

    /**
     * Format nomor SKL (prioritas manual override data_siswa.nomor_skl jika diisi, selain itu otomatis dari pengaturan)
     */
    public function formatNomorSkl(array $siswa, array $settings): string
    {
        $manual = trim((string)($siswa['nomor_skl'] ?? ''));
        if ($manual !== '') {
            return $manual;
        }

        $mode = $settings['urutan_penomoran'] ?? 'kelas_nama';
        $rankMap = $this->getUrutanSiswaMap($mode);
        $rank = $rankMap[$siswa['nisn'] ?? ''] ?? 1;

        $awal = (int)($settings['nomor_skl_awal'] ?? 1);
        $digit = (int)($settings['nomor_skl_digit'] ?? 3);
        $template = trim((string)($settings['format_nomor_skl'] ?? '400.3.11.1/{NO_URUT}/{TAHUN}'));
        if ($template === '') {
            $template = '400.3.11.1/{NO_URUT}/{TAHUN}';
        }

        $tglRef = !empty($settings['tanggal_skl']) ? $settings['tanggal_skl'] : date('Y-m-d');
        $noUrut = $awal + ($rank - 1);

        return $this->renderNomorTemplate($template, $noUrut, $digit, $tglRef, $siswa);
    }

    /**
     * Format nomor Transkrip Nilai (prioritas manual override data_siswa.nomor_transkrip jika diisi, selain itu otomatis dari pengaturan)
     */
    public function formatNomorTranskrip(array $siswa, array $settings): string
    {
        $manual = trim((string)($siswa['nomor_transkrip'] ?? ''));
        if ($manual !== '') {
            return $manual;
        }

        $mode = $settings['urutan_penomoran'] ?? 'kelas_nama';
        $rankMap = $this->getUrutanSiswaMap($mode);
        $rank = $rankMap[$siswa['nisn'] ?? ''] ?? 1;

        $awal = (int)($settings['nomor_transkrip_awal'] ?? 1029);
        $digit = (int)($settings['nomor_transkrip_digit'] ?? 4);
        $template = trim((string)($settings['format_nomor_transkrip'] ?? '400.3.11.1/{NO_URUT}/{TAHUN}'));
        if ($template === '') {
            $template = '400.3.11.1/{NO_URUT}/{TAHUN}';
        }

        $tglRef = !empty($settings['tanggal_transkrip'])
            ? $settings['tanggal_transkrip']
            : ($settings['tanggal_skl'] ?? date('Y-m-d'));
        $noUrut = $awal + ($rank - 1);

        return $this->renderNomorTemplate($template, $noUrut, $digit, $tglRef, $siswa);
    }

    /**
     * Simpan nilai sumber (nilai_rapor & nilai_psaj) untuk satu siswa dengan validasi kurikulum
     *
     * @param array $raporInput [mapel_id => [semester => nilai|''|null]]
     * @param array $psajInput  [mapel_id => nilai|''|null]
     */
    public function saveNilaiSumber(string $nisn, array $raporInput, array $psajInput, ?int $jurusanId): void
    {
        $allowedMapels = [];
        foreach ($this->getMapelForJurusan($jurusanId) as $m) {
            $allowedMapels[$m['id']] = $m;
        }

        $upsertRapor = $this->conn->prepare("
            INSERT INTO nilai_rapor (nisn, mapel_id, semester, nilai)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)
        ");
        $deleteRapor = $this->conn->prepare("
            DELETE FROM nilai_rapor WHERE nisn = ? AND mapel_id = ? AND semester = ?
        ");

        $upsertPsaj = $this->conn->prepare("
            INSERT INTO nilai_psaj (nisn, mapel_id, nilai)
            VALUES (?, ?, ?)
            ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)
        ");
        $deletePsaj = $this->conn->prepare("
            DELETE FROM nilai_psaj WHERE nisn = ? AND mapel_id = ?
        ");

        $this->conn->begin_transaction();
        try {
            foreach ($raporInput as $mapelId => $semesters) {
                $mid = (int)$mapelId;
                if (!isset($allowedMapels[$mid]) || !is_array($semesters)) {
                    continue;
                }
                $m = $allowedMapels[$mid];
                foreach ($semesters as $sem => $rawVal) {
                    $semInt = (int)$sem;
                    // Hanya izinkan semester yang aktif di kurikulum & S6 khusus PKL
                    if (!in_array($semInt, $m['semesters'], true)) {
                        continue;
                    }
                    if ($semInt === 6 && $m['is_pkl'] !== 1) {
                        continue;
                    }

                    $valStr = is_string($rawVal) ? trim($rawVal) : $rawVal;
                    if ($valStr === '' || $valStr === null) {
                        $deleteRapor->bind_param("sii", $nisn, $mid, $semInt);
                        $deleteRapor->execute();
                    } else {
                        $valFloat = (float)str_replace(',', '.', (string)$valStr);
                        $upsertRapor->bind_param("siid", $nisn, $mid, $semInt, $valFloat);
                        $upsertRapor->execute();
                    }
                }
            }

            foreach ($psajInput as $mapelId => $rawVal) {
                $mid = (int)$mapelId;
                if (!isset($allowedMapels[$mid])) {
                    continue;
                }
                $m = $allowedMapels[$mid];
                if ($m['has_psaj'] !== 1) {
                    continue;
                }

                $valStr = is_string($rawVal) ? trim($rawVal) : $rawVal;
                if ($valStr === '' || $valStr === null) {
                    $deletePsaj->bind_param("si", $nisn, $mid);
                    $deletePsaj->execute();
                } else {
                    $valFloat = (float)str_replace(',', '.', (string)$valStr);
                    $upsertPsaj->bind_param("sid", $nisn, $mid, $valFloat);
                    $upsertPsaj->execute();
                }
            }

            $this->conn->commit();
        } catch (Throwable $e) {
            $this->conn->rollback();
            $upsertRapor->close();
            $deleteRapor->close();
            $upsertPsaj->close();
            $deletePsaj->close();
            throw $e;
        }

        $upsertRapor->close();
        $deleteRapor->close();
        $upsertPsaj->close();
        $deletePsaj->close();
    }

    /**
     * Hitung ringkasan kelengkapan nilai sumber seluruh siswa LULUS dalam suatu kelas
     */
    public function getKelengkapanByKelas(string $kelas): array
    {
        $stmt = $this->conn->prepare("
            SELECT nisn, jurusan_id, program_keahlian
            FROM data_siswa
            WHERE kelas = ? AND status_kelulusan = 'LULUS'
        ");
        $stmt->bind_param("s", $kelas);
        $stmt->execute();
        $students = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        $result = [];
        foreach ($students as $s) {
            $proc = $this->getNilaiSiswaProcessed($s);
            $result[$s['nisn']] = [
                'total_mapel' => $proc['total_mapel'],
                'mapel_lengkap' => $proc['mapel_lengkap'],
                'is_lengkap' => $proc['is_lengkap_semua'],
            ];
        }
        return $result;
    }

    /**
     * Daftar teks & nomenklatur default untuk Kop Surat, SKL, Transkrip Akademik, dan Transkrip Industri
     */
    public function getDefaultDocumentTemplates(): array
    {
        return [
            // Kop Surat & Tanda Tangan (berlaku bersama)
            'kop_baris_1' => 'PEMERINTAH PROVINSI JAWA TENGAH',
            'kop_baris_2' => 'DINAS PENDIDIKAN',
            'kop_baris_3' => 'SEKOLAH MENENGAH KEJURUAN',
            'kop_baris_4' => 'NEGERI 1 WADASLINTANG',
            'kop_alamat_1' => 'Jalan Somogede Kilometer 0,3 Trimulyo, Wadaslintang, Wonosobo, Jawa Tengah',
            'kop_alamat_2' => 'Kode Pos 56365, Telepon 0286- 5802211 Faksimile 0286- 5802211',
            'kop_alamat_3' => 'laman: https://smkn1wadaslintang.sch.id. Pos-el: smkn1.wadaslintang@yahoo.com',
            'ttd_jabatan' => 'Kepala {NAMA_SEKOLAH}',
            'ttd_label_nip' => 'NIP',

            // SKL
            'skl_judul' => 'SURAT KETERANGAN LULUS',
            'skl_prefix_nomor' => 'Nomor:',
            'skl_paragraf_pembuka' => 'Yang bertanda tangan di bawah ini, Kepala {NAMA_SEKOLAH} {KOTA_KABUPATEN}, Provinsi {PROVINSI} menerangkan bahwa:',
            'skl_paragraf_kelulusan' => 'Dinyatakan LULUS dari Satuan Pendidikan berdasarkan kriteria kelulusan {NAMA_SEKOLAH} {KOTA_KABUPATEN} Tahun Ajaran {TAHUN_AJARAN}, dengan nilai sebagai berikut :',
            'skl_paragraf_penutup' => 'Surat Keterangan Lulus ini berlaku sementara sampai dengan diterbitkannya Ijazah Tahun Ajaran {TAHUN_AJARAN}, untuk menjadikan maklum bagi yang berkepentingan.',
            'skl_label_kat_umum' => 'Mata Pelajaran Umum',
            'skl_label_kat_kejuruan' => 'Mata Pelajaran Kejuruan',
            'skl_label_kat_mulok' => 'Muatan Lokal',
            'skl_label_rata_rata' => 'Rata-rata',
            'skl_label_foto' => 'Foto 3x4',

            // Transkrip Akademik
            'tr_judul' => 'TRANSKRIP NILAI',
            'tr_prefix_nomor' => 'Nomor:',
            'tr_label_kat_umum' => 'Mata Pelajaran Umum',
            'tr_label_kat_kejuruan' => 'Mata Pelajaran Kejuruan',
            'tr_label_kat_mulok' => 'Muatan Lokal',
            'tr_label_mapel_pilihan' => 'Mata Pelajaran Pilihan',
            'tr_label_rata_rata' => 'Rata-rata',
            'tr_label_foto' => 'Foto 3x4',

            // Transkrip Industri
            'ind_judul' => 'TRANSKRIP NILAI INDUSTRI',
            'ind_header_psaj' => '*) N_PSAJ',
            'ind_label_kat_umum' => 'Mata Pelajaran Umum',
            'ind_label_kat_kejuruan' => 'Mata Pelajaran Kejuruan',
            'ind_label_kat_mulok' => 'Muatan Lokal',
            'ind_catatan_kaki' => '*) N_PSAJ (Nilai Penilaian Sumatif Akhir Jenjang)',
        ];
    }

    /**
     * Ambil seluruh template dokumen (gabungan DB + fallback default)
     */
    public function getDocumentTemplates(): array
    {
        if ($this->docTemplatesCache !== null) {
            return $this->docTemplatesCache;
        }

        $defaults = $this->getDefaultDocumentTemplates();
        try {
            $res = $this->conn->query("SELECT template_key, template_value FROM document_templates");
            if ($res) {
                while ($row = $res->fetch_assoc()) {
                    $k = (string)$row['template_key'];
                    if (array_key_exists($k, $defaults)) {
                        $defaults[$k] = (string)$row['template_value'];
                    }
                }
            }
        } catch (Throwable $e) {
            // Tabel mungkin belum dibuat; fallback ke default
        }

        $this->docTemplatesCache = $defaults;
        return $this->docTemplatesCache;
    }

    /**
     * Simpan perubahan template dokumen (hanya key yang diizinkan)
     */
    public function saveDocumentTemplates(array $input): void
    {
        $defaults = $this->getDefaultDocumentTemplates();
        $stmt = $this->conn->prepare("
            INSERT INTO document_templates (template_key, template_value)
            VALUES (?, ?)
            ON DUPLICATE KEY UPDATE template_value = VALUES(template_value)
        ");

        foreach ($input as $k => $val) {
            if (!array_key_exists($k, $defaults)) {
                continue;
            }
            $valStr = trim((string)$val);
            $stmt->bind_param("ss", $k, $valStr);
            $stmt->execute();
        }
        $stmt->close();
        $this->docTemplatesCache = null;
    }

    /**
     * Reset sekumpulan key template dokumen ke nilai default
     */
    public function resetDocumentTemplates(array $keys): void
    {
        $defaults = $this->getDefaultDocumentTemplates();
        $stmt = $this->conn->prepare("DELETE FROM document_templates WHERE template_key = ?");
        foreach ($keys as $k) {
            if (!array_key_exists($k, $defaults)) {
                continue;
            }
            $stmt->bind_param("s", $k);
            $stmt->execute();
        }
        $stmt->close();
        $this->docTemplatesCache = null;
    }

    /**
     * Interpolasi placeholder pengaturan sekolah ke teks template dokumen
     */
    public function renderDocText(string $text, array $settings): string
    {
        $replacements = [
            '{NAMA_SEKOLAH}' => (string)($settings['nama_sekolah'] ?? ''),
            '{NPSN}' => (string)($settings['npsn'] ?? ''),
            '{KURIKULUM}' => (string)($settings['kurikulum'] ?? ''),
            '{KOTA_KABUPATEN}' => (string)($settings['kota_kabupaten'] ?? ''),
            '{PROVINSI}' => (string)($settings['provinsi'] ?? ''),
            '{TAHUN_AJARAN}' => (string)($settings['tahun_ajaran'] ?? ''),
            '{KEPALA_SEKOLAH}' => (string)($settings['kepala_sekolah'] ?? ''),
            '{NIP_KEPALA_SEKOLAH}' => (string)($settings['nip_kepala_sekolah'] ?? ''),
        ];

        return strtr($text, $replacements);
    }
}
