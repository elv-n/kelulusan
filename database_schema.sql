-- ============================================
-- SIKEL (Sistem Informasi Kelulusan) - Fresh Schema v2
-- Pemodelan Data Baru:
--   1. Master Jurusan & Mapel (termasuk Mapel Pilihan per Jurusan)
--   2. Pemetaan Semester Aktif per Mapel (Semester 6 khusus PKL)
--   3. Nilai Sumber (nilai_rapor S1-S6 & nilai_psaj)
--   4. Pengaturan Bobot Pengolahan Nilai di skl_settings
-- ============================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET FOREIGN_KEY_CHECKS = 0;

-- Hapus tabel lama & baru agar aman dijalankan ulang (fresh install)
DROP TABLE IF EXISTS `skl_nilai`;
DROP TABLE IF EXISTS `skl_nilai_semester`;
DROP TABLE IF EXISTS `skl_mapel`;
DROP TABLE IF EXISTS `document_templates`;
DROP TABLE IF EXISTS `nilai_rapor`;
DROP TABLE IF EXISTS `nilai_psaj`;
DROP TABLE IF EXISTS `mapel_semester`;
DROP TABLE IF EXISTS `master_mapel`;
DROP TABLE IF EXISTS `data_siswa`;
DROP TABLE IF EXISTS `jurusan`;
DROP TABLE IF EXISTS `skl_settings`;
DROP TABLE IF EXISTS `data_login`;

SET FOREIGN_KEY_CHECKS = 1;

-- --------------------------------------------------------
-- 1. Tabel Login Admin
-- --------------------------------------------------------
CREATE TABLE `data_login` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `data_login` (`id`, `username`, `password`, `nama_lengkap`) VALUES
(1, 'admin', '$2y$10$ogAPt1U.GHg6BEsZHzOF8OI5aFcSN.EKcMrHbCalX/AdY7bCB5VKe', 'Administrator');

-- --------------------------------------------------------
-- 2. Tabel Master Jurusan
-- --------------------------------------------------------
CREATE TABLE `jurusan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_jurusan` varchar(20) NOT NULL,
  `bidang_keahlian` varchar(150) NOT NULL,
  `program_keahlian` varchar(150) NOT NULL,
  `konsentrasi_keahlian` varchar(150) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kode_jurusan` (`kode_jurusan`),
  UNIQUE KEY `uq_program_keahlian` (`program_keahlian`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `jurusan` (`id`, `kode_jurusan`, `bidang_keahlian`, `program_keahlian`, `konsentrasi_keahlian`) VALUES
(1, 'TO', 'Teknologi Manufaktur dan Rekayasa', 'Teknik Otomotif', 'Teknik Kendaraan Ringan'),
(2, 'TKL', 'Energi dan Pertambangan', 'Teknik Ketenagalistrikan', 'Teknik Instalasi Tenaga Listrik'),
(3, 'AP', 'Agribisnis dan Agriteknologi', 'Agribisnis Perikanan', 'Agribisnis Perikanan Air Tawar'),
(4, 'PPLG', 'Teknologi Informasi', 'Pengembangan Perangkat Lunak dan Gim', 'Rekayasa Perangkat Lunak'),
(5, 'BS', 'Seni dan Ekonomi Kreatif', 'Busana', 'Desain dan Produksi Busana');

-- --------------------------------------------------------
-- 3. Tabel Data Siswa (Pengumuman + Identitas SKL/Transkrip)
-- --------------------------------------------------------
CREATE TABLE `data_siswa` (
  `nisn` varchar(20) NOT NULL,
  `nis` varchar(20) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `tempat_lahir` varchar(50) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `jurusan_id` int(11) DEFAULT NULL,
  `program_keahlian` varchar(100) NOT NULL,
  `konsentrasi_keahlian` varchar(100) DEFAULT NULL,
  `kelas` varchar(20) NOT NULL,
  `nama_ibu` varchar(100) NOT NULL,
  `nomor_ijazah` varchar(50) DEFAULT '-',
  `nomor_skl` varchar(100) DEFAULT NULL,
  `nomor_transkrip` varchar(100) DEFAULT NULL,
  `status_kelulusan` enum('LULUS','TIDAK LULUS','-') NOT NULL DEFAULT '-',
  `keterangan_status` text DEFAULT NULL,
  PRIMARY KEY (`nisn`),
  KEY `idx_siswa_jurusan` (`jurusan_id`),
  KEY `idx_siswa_kelas` (`kelas`),
  CONSTRAINT `fk_siswa_jurusan` FOREIGN KEY (`jurusan_id`) REFERENCES `jurusan` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- 4. Tabel Pengaturan SKL, Transkrip & Rumus Nilai
-- --------------------------------------------------------
CREATE TABLE `skl_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_sekolah` varchar(255) NOT NULL,
  `npsn` varchar(20) NOT NULL,
  `kurikulum` varchar(100) NOT NULL,
  `alamat_sekolah` text DEFAULT NULL,
  `kota_kabupaten` varchar(100) NOT NULL,
  `provinsi` varchar(100) NOT NULL,
  `kepala_sekolah` varchar(255) NOT NULL,
  `nip_kepala_sekolah` varchar(50) NOT NULL,
  `tanggal_skl` date NOT NULL,
  `tanggal_transkrip` date DEFAULT NULL,
  `tanggal_transkrip_industri` date DEFAULT NULL,
  `tahun_ajaran` varchar(20) NOT NULL,
  `kop_surat` varchar(255) DEFAULT NULL,
  `bobot_rapor` decimal(5,2) NOT NULL DEFAULT 60.00,
  `bobot_psaj` decimal(5,2) NOT NULL DEFAULT 40.00,
  `mode_psaj_non_ujian` enum('round_avg','kosong') NOT NULL DEFAULT 'round_avg',
  `nomor_transkrip_offset` int(11) NOT NULL DEFAULT 1028,
  `format_nomor_skl` varchar(150) NOT NULL DEFAULT '400.3.11.1/{NO_URUT}/{TAHUN}',
  `nomor_skl_awal` int(11) NOT NULL DEFAULT 1,
  `nomor_skl_digit` tinyint(2) NOT NULL DEFAULT 3,
  `format_nomor_transkrip` varchar(150) NOT NULL DEFAULT '400.3.11.1/{NO_URUT}/{TAHUN}',
  `nomor_transkrip_awal` int(11) NOT NULL DEFAULT 1029,
  `nomor_transkrip_digit` tinyint(2) NOT NULL DEFAULT 4,
  `urutan_penomoran` enum('kelas_nama','nis','nisn') NOT NULL DEFAULT 'kelas_nama',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `skl_settings` (`id`, `nama_sekolah`, `npsn`, `kurikulum`, `alamat_sekolah`, `kota_kabupaten`, `provinsi`, `kepala_sekolah`, `nip_kepala_sekolah`, `tanggal_skl`, `tanggal_transkrip`, `tanggal_transkrip_industri`, `tahun_ajaran`, `kop_surat`, `bobot_rapor`, `bobot_psaj`, `mode_psaj_non_ujian`, `nomor_transkrip_offset`, `format_nomor_skl`, `nomor_skl_awal`, `nomor_skl_digit`, `format_nomor_transkrip`, `nomor_transkrip_awal`, `nomor_transkrip_digit`, `urutan_penomoran`) VALUES
(1, 'SMK Negeri 1 Wadaslintang', '20362773', 'Kurikulum Merdeka', NULL, 'Kabupaten Wonosobo', 'Jawa Tengah', 'AGUS SURONO, S.Pd., M.M., Gr.', '198411032011011007', '2026-05-04', '2026-06-08', '2026-06-08', '2025/2026', NULL, 60.00, 40.00, 'round_avg', 1028, '400.3.11.1/{NO_URUT}/{TAHUN}', 1, 3, '400.3.11.1/{NO_URUT}/{TAHUN}', 1029, 4, 'kelas_nama');

-- --------------------------------------------------------
-- 5. Tabel Master Mata Pelajaran (Bersama & Pilihan per Jurusan)
-- --------------------------------------------------------
CREATE TABLE `master_mapel` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_mapel` varchar(30) NOT NULL,
  `nama_mapel` varchar(255) NOT NULL,
  `parent_label` varchar(255) DEFAULT NULL,
  `kategori` enum('Umum','Kejuruan','Muatan Lokal') NOT NULL,
  `jurusan_id` int(11) DEFAULT NULL,
  `is_pilihan` tinyint(1) NOT NULL DEFAULT 0,
  `has_psaj` tinyint(1) NOT NULL DEFAULT 1,
  `is_pkl` tinyint(1) NOT NULL DEFAULT 0,
  `urutan` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_kode_mapel` (`kode_mapel`),
  KEY `idx_mapel_jurusan` (`jurusan_id`),
  KEY `idx_mapel_urutan` (`urutan`),
  CONSTRAINT `fk_mapel_jurusan` FOREIGN KEY (`jurusan_id`) REFERENCES `jurusan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `master_mapel` (`id`, `kode_mapel`, `nama_mapel`, `parent_label`, `kategori`, `jurusan_id`, `is_pilihan`, `has_psaj`, `is_pkl`, `urutan`) VALUES
-- 15 Mapel Bersama (Semua Jurusan)
(1,  'PAI',   'Pendidikan Agama Islam dan Budi Pekerti', NULL, 'Umum', NULL, 0, 1, 0, 1),
(2,  'PPKN',  'Pendidikan Pancasila', NULL, 'Umum', NULL, 0, 1, 0, 2),
(3,  'BIND',  'Bahasa Indonesia', NULL, 'Umum', NULL, 0, 1, 0, 3),
(4,  'PJOK',  'Pendidikan Jasmani, Olahraga dan Kesehatan', NULL, 'Umum', NULL, 0, 0, 0, 4),
(5,  'SEJ',   'Sejarah', NULL, 'Umum', NULL, 0, 0, 0, 5),
(6,  'SENI',  'Seni Rupa', 'Seni dan Budaya', 'Umum', NULL, 0, 0, 0, 6),
(7,  'MTK',   'Matematika', NULL, 'Kejuruan', NULL, 0, 1, 0, 7),
(8,  'BING',  'Bahasa Inggris', NULL, 'Kejuruan', NULL, 0, 1, 0, 8),
(9,  'INF',   'Informatika', NULL, 'Kejuruan', NULL, 0, 0, 0, 9),
(10, 'IPAS',  'Projek Ilmu Pengetahuan Alam dan Sosial', NULL, 'Kejuruan', NULL, 0, 0, 0, 10),
(11, 'DDPK',  'Dasar-dasar Program Keahlian', NULL, 'Kejuruan', NULL, 0, 0, 0, 11),
(12, 'KK',    'Konsentrasi Keahlian', NULL, 'Kejuruan', NULL, 0, 1, 0, 12),
(13, 'PKK',   'Projek Kreativitas, Inovasi dan Kewirausahaan', NULL, 'Kejuruan', NULL, 0, 1, 0, 13),
(14, 'PKL',   'Praktik Kerja Lapangan', NULL, 'Kejuruan', NULL, 0, 0, 1, 14),
(15, 'BJAWA', 'Bahasa Jawa', NULL, 'Muatan Lokal', NULL, 0, 1, 0, 16),
-- Mapel Pilihan per Jurusan (dari v3, disesuaikan Semester 6 khusus PKL)
(16, 'PIL_TO_1',   'Perawatan Berkala Sepeda Motor', NULL, 'Kejuruan', 1, 1, 1, 0, 15),
(17, 'PIL_TKL_1',  'Bahasa Arab',                    NULL, 'Kejuruan', 2, 1, 0, 0, 15),
(18, 'PIL_TKL_2',  'Refrigerasi',                    NULL, 'Kejuruan', 2, 1, 1, 0, 15),
(19, 'PIL_AP_1',   'Bahasa Arab',                    NULL, 'Kejuruan', 3, 1, 1, 0, 15),
(20, 'PIL_PPLG_1', 'Bahasa Arab',                    NULL, 'Kejuruan', 4, 1, 0, 0, 15),
(21, 'PIL_PPLG_2', 'Grafika',                        NULL, 'Kejuruan', 4, 1, 1, 0, 15),
(22, 'PIL_BS_1',   'Bahasa Arab',                    NULL, 'Kejuruan', 5, 1, 0, 0, 15),
(23, 'PIL_BS_2',   'Pembuatan Batik',                NULL, 'Kejuruan', 5, 1, 1, 0, 15);

-- --------------------------------------------------------
-- 6. Tabel Pemetaan Semester Aktif per Mapel
--    Aturan: Semester 6 HANYA untuk mapel PKL (is_pkl = 1)
-- --------------------------------------------------------
CREATE TABLE `mapel_semester` (
  `mapel_id` int(11) NOT NULL,
  `semester` tinyint(4) NOT NULL,
  PRIMARY KEY (`mapel_id`, `semester`),
  CONSTRAINT `fk_ms_mapel` FOREIGN KEY (`mapel_id`) REFERENCES `master_mapel` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `mapel_semester` (`mapel_id`, `semester`) VALUES
-- PAI (S1-S5)
(1, 1), (1, 2), (1, 3), (1, 4), (1, 5),
-- PPKN (S1-S5)
(2, 1), (2, 2), (2, 3), (2, 4), (2, 5),
-- BIND (S1-S5)
(3, 1), (3, 2), (3, 3), (3, 4), (3, 5),
-- PJOK (S1-S4)
(4, 1), (4, 2), (4, 3), (4, 4),
-- SEJ (S1-S4)
(5, 1), (5, 2), (5, 3), (5, 4),
-- SENI (S1-S2)
(6, 1), (6, 2),
-- MTK (S1-S5)
(7, 1), (7, 2), (7, 3), (7, 4), (7, 5),
-- BING (S1-S5)
(8, 1), (8, 2), (8, 3), (8, 4), (8, 5),
-- INF (S1-S2)
(9, 1), (9, 2),
-- IPAS (S1-S2)
(10, 1), (10, 2),
-- DDPK (S1-S2)
(11, 1), (11, 2),
-- KK (S3-S5)
(12, 3), (12, 4), (12, 5),
-- PKK (S3-S5)
(13, 3), (13, 4), (13, 5),
-- PKL (Semester 6 saja)
(14, 6),
-- BJAWA (S1-S5)
(15, 1), (15, 2), (15, 3), (15, 4), (15, 5),
-- Mapel Pilihan per Jurusan (S3-S5, dapat diatur di admin)
(16, 3), (16, 4), (16, 5),
(17, 3), (17, 4),
(18, 5),
(19, 3), (19, 4), (19, 5),
(20, 3), (20, 4),
(21, 5),
(22, 3), (22, 4),
(23, 5);

-- --------------------------------------------------------
-- 7. Tabel Nilai Sumber: Nilai Rapor per Semester (S1-S6)
-- --------------------------------------------------------
CREATE TABLE `nilai_rapor` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nisn` varchar(20) NOT NULL,
  `mapel_id` int(11) NOT NULL,
  `semester` tinyint(4) NOT NULL,
  `nilai` decimal(5,2) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_rapor` (`nisn`, `mapel_id`, `semester`),
  KEY `idx_rapor_mapel` (`mapel_id`),
  CONSTRAINT `fk_rapor_siswa` FOREIGN KEY (`nisn`) REFERENCES `data_siswa` (`nisn`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_rapor_mapel` FOREIGN KEY (`mapel_id`) REFERENCES `master_mapel` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- 8. Tabel Nilai Sumber: Nilai PSAJ
-- --------------------------------------------------------
CREATE TABLE `nilai_psaj` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nisn` varchar(20) NOT NULL,
  `mapel_id` int(11) NOT NULL,
  `nilai` decimal(5,2) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_psaj` (`nisn`, `mapel_id`),
  KEY `idx_psaj_mapel` (`mapel_id`),
  CONSTRAINT `fk_psaj_siswa` FOREIGN KEY (`nisn`) REFERENCES `data_siswa` (`nisn`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_psaj_mapel` FOREIGN KEY (`mapel_id`) REFERENCES `master_mapel` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- 9. Tabel Template Teks & Nomenklatur Dokumen (SKL & Transkrip)
-- --------------------------------------------------------
CREATE TABLE `document_templates` (
  `template_key` varchar(80) NOT NULL,
  `template_value` text NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`template_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
