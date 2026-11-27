-- ============================================
-- SIKEL - Data Dummy Lengkap untuk Pengujian Fungsi
-- Jalankan setelah database_schema.sql
-- Aman dijalankan berulang (idempoten)
-- ============================================

SET NAMES utf8mb4;

-- --------------------------------------------------------
-- 1. Reset & Insert 10 Siswa Dummy (2 siswa per jurusan)
--    Mapel Pilihan per jurusan mengikuti seed di database_schema.sql:
--    - TO & AP: 1 mapel pilihan
--    - TKL, PPLG, BS: 2 mapel pilihan
-- --------------------------------------------------------
DELETE FROM `data_siswa` WHERE `nisn` BETWEEN '0080000001' AND '0080000010';

INSERT INTO `data_siswa`
(`nisn`, `nis`, `nama`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `jurusan_id`, `program_keahlian`, `konsentrasi_keahlian`, `kelas`, `nama_ibu`, `nomor_ijazah`, `nomor_skl`, `nomor_transkrip`, `status_kelulusan`, `keterangan_status`)
VALUES
('0080000001', '5001', 'ANDI PRATAMA',       'Wonosobo', '2007-04-12', 'Laki-laki', 1, 'Teknik Otomotif',                      'Teknik Kendaraan Ringan',        'XII TO 1',   'SITI AMINAH',   '-', '400.3.11.1/001/2026', NULL, 'LULUS',       NULL),
('0080000002', '5002', 'BAGUS SETIAWAN',     'Wonosobo', '2007-08-21', 'Laki-laki', 1, 'Teknik Otomotif',                      'Teknik Kendaraan Ringan',        'XII TO 1',   'RUKIYAH',       '-', '400.3.11.1/002/2026', NULL, '-',           'Belum menyelesaikan administrasi UKK'),
('0080000003', '5003', 'CITRA AYU LESTARI',  'Kebumen',  '2007-05-03', 'Perempuan', 2, 'Teknik Ketenagalistrikan',             'Teknik Instalasi Tenaga Listrik','XII TKL 1',  'SUMARNI',       '-', '400.3.11.1/003/2026', NULL, 'LULUS',       NULL),
('0080000004', '5004', 'DIMAS SAPUTRA',      'Wonosobo', '2007-11-15', 'Laki-laki', 2, 'Teknik Ketenagalistrikan',             'Teknik Instalasi Tenaga Listrik','XII TKL 1',  'PARIYEM',       '-', '400.3.11.1/004/2026', NULL, 'TIDAK LULUS', 'Tidak memenuhi syarat kehadiran minimal'),
('0080000005', '5005', 'EKA RAHMAWATI',      'Wonosobo', '2007-02-19', 'Perempuan', 3, 'Agribisnis Perikanan',                 'Agribisnis Perikanan Air Tawar', 'XII AP 1',   'TURIYAH',       '-', '400.3.11.1/005/2026', NULL, 'LULUS',       NULL),
('0080000006', '5006', 'FAJAR NUGROHO',      'Banjarnegara','2007-09-07','Laki-laki',3, 'Agribisnis Perikanan',                 'Agribisnis Perikanan Air Tawar', 'XII AP 1',   'NGATINEM',      '-', '400.3.11.1/006/2026', NULL, 'LULUS',       NULL),
('0080000007', '5007', 'GITA PUSPITASARI',   'Wonosobo', '2007-06-25', 'Perempuan', 4, 'Pengembangan Perangkat Lunak dan Gim', 'Rekayasa Perangkat Lunak',       'XII PPLG 1', 'SARTINI',       '-', '400.3.11.1/007/2026', NULL, 'LULUS',       NULL),
('0080000008', '5008', 'HENDRA WIJAYA',      'Wonosobo', '2007-01-30', 'Laki-laki', 4, 'Pengembangan Perangkat Lunak dan Gim', 'Rekayasa Perangkat Lunak',       'XII PPLG 1', 'MURYATI',       '-', '400.3.11.1/008/2026', NULL, 'LULUS',       NULL),
('0080000009', '5009', 'INTAN PERMATASARI',  'Kebumen',  '2007-07-14', 'Perempuan', 5, 'Busana',                               'Desain dan Produksi Busana',     'XII BS 1',   'KASINI',        '-', '400.3.11.1/009/2026', NULL, 'LULUS',       NULL),
('0080000010', '5010', 'JOKO SUSANTO',       'Wonosobo', '2007-10-09', 'Laki-laki', 5, 'Busana',                               'Desain dan Produksi Busana',     'XII BS 1',   'WAGIYAH',       '-', '400.3.11.1/010/2026', NULL, 'LULUS',       NULL);

-- --------------------------------------------------------
-- 2. Insert Nilai Sumber: nilai_rapor (S1-S5 + S6 khusus PKL)
--    - Siswa status '-' & 'TIDAK LULUS' hanya diisi S1-S3 (parsial)
--    - Semua nilai berada di rentang realistis 77.00 - 94.00
-- --------------------------------------------------------
INSERT INTO `nilai_rapor` (`nisn`, `mapel_id`, `semester`, `nilai`)
SELECT
  s.`nisn`,
  m.`id` AS `mapel_id`,
  ms.`semester`,
  ROUND(
    77
    + ((CAST(RIGHT(s.`nisn`, 2) AS UNSIGNED) * 3 + m.`id` * 5 + ms.`semester` * 2) % 16)
    + CASE WHEN m.`is_pkl` = 1 THEN 2 ELSE 0 END,
    2
  ) AS `nilai`
FROM `data_siswa` s
JOIN `master_mapel` m
  ON (m.`jurusan_id` IS NULL OR m.`jurusan_id` = s.`jurusan_id`)
JOIN `mapel_semester` ms
  ON ms.`mapel_id` = m.`id`
WHERE s.`nisn` BETWEEN '0080000001' AND '0080000010'
  AND (
    s.`status_kelulusan` = 'LULUS'
    OR ms.`semester` <= 3
  );

-- --------------------------------------------------------
-- 3. Insert Nilai Sumber: nilai_psaj (hanya untuk mapel has_psaj = 1)
--    - Siswa 0080000008 (HENDRA WIJAYA, LULUS) sengaja dikosongkan PSAJ-nya
--      untuk menguji indikator "Belum Lengkap" di menu Cetak SKL & Transkrip
--    - Siswa status '-' & 'TIDAK LULUS' tidak diberi nilai PSAJ
-- --------------------------------------------------------
INSERT INTO `nilai_psaj` (`nisn`, `mapel_id`, `nilai`)
SELECT
  s.`nisn`,
  m.`id` AS `mapel_id`,
  ROUND(
    78 + ((CAST(RIGHT(s.`nisn`, 2) AS UNSIGNED) * 7 + m.`id` * 3) % 16),
    2
  ) AS `nilai`
FROM `data_siswa` s
JOIN `master_mapel` m
  ON (m.`jurusan_id` IS NULL OR m.`jurusan_id` = s.`jurusan_id`)
WHERE s.`nisn` BETWEEN '0080000001' AND '0080000010'
  AND s.`status_kelulusan` = 'LULUS'
  AND s.`nisn` <> '0080000008'
  AND m.`has_psaj` = 1;
