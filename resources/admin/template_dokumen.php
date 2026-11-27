<?php
$tabs = [
    'kop' => ['label' => 'Kop Surat & TTD', 'print_url' => '', 'print_label' => ''],
    'skl' => ['label' => 'SKL', 'print_url' => 'skl_cetak.php', 'print_label' => 'Buka Cetak SKL'],
    'transkrip_akademik' => ['label' => 'Transkrip Akademik', 'print_url' => 'cetak_transkrip_nilai.php', 'print_label' => 'Buka Cetak Transkrip Akademik'],
    'transkrip_industri' => ['label' => 'Transkrip Industri', 'print_url' => 'cetak_transkrip.php', 'print_label' => 'Buka Cetak Transkrip Industri'],
];

$defaultPreviewDoc = 'generate_skl.php';
if ($activeTab === 'transkrip_akademik') {
    $defaultPreviewDoc = 'generate_transkrip_nilai.php';
} elseif ($activeTab === 'transkrip_industri') {
    $defaultPreviewDoc = 'generate_transkrip.php';
}
?>
<main class="flex-grow py-8">
    <div class="w-full max-w-[96rem] mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900">Edit Template Dokumen</h1>
                <p class="text-sm text-gray-600 mt-1">Ubah isi, nomenklatur, kop surat, judul, kategori, dan teks cetak untuk SKL serta Transkrip lengkap dengan preview langsung.</p>
            </div>
            <a href="dashboard.php" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 bg-white border border-gray-300 text-sm font-medium text-gray-700 rounded-lg hover:bg-gray-50 active:bg-gray-100 transition-colors self-start sm:self-auto">
                &larr; Dashboard
            </a>
        </div>

        <?php if (!empty($flashError)): ?>
            <div role="alert" class="px-4 py-3 bg-red-50 border border-red-200 rounded-lg text-sm text-red-900 flex items-start gap-3">
                <svg class="w-5 h-5 text-red-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="12" y1="8" x2="12" y2="12"></line>
                    <line x1="12" y1="16" x2="12.01" y2="16"></line>
                </svg>
                <span><?= htmlspecialchars($flashError) ?></span>
            </div>
        <?php endif; ?>

        <?php if (!empty($flashSuccess)): ?>
            <div role="status" class="px-4 py-3 bg-primary-50 border border-primary-200 rounded-lg text-sm text-primary-900 flex items-start gap-3">
                <svg class="w-5 h-5 text-primary-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span><?= htmlspecialchars($flashSuccess) ?></span>
            </div>
        <?php endif; ?>

        <!-- Tab Navigation -->
        <div class="bg-white border border-gray-200 rounded-xl p-1.5 shadow-sm flex flex-wrap items-center justify-between gap-2">
            <nav class="flex flex-wrap gap-1.5" aria-label="Bagian template dokumen">
                <?php foreach ($tabs as $tabSlug => $tabInfo): ?>
                    <?php $isActive = ($activeTab === $tabSlug); ?>
                    <a href="template_dokumen.php?tab=<?= urlencode($tabSlug) ?>"
                        class="min-h-[44px] inline-flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-colors <?= $isActive ? 'bg-primary-700 text-white shadow-sm' : 'text-gray-700 hover:text-primary-700 hover:bg-gray-50' ?>">
                        <?= htmlspecialchars($tabInfo['label']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <?php if (!empty($tabs[$activeTab]['print_url'])): ?>
                <a href="<?= htmlspecialchars($tabs[$activeTab]['print_url']) ?>"
                    class="min-h-[40px] inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-gray-50 border border-gray-200 text-xs font-medium text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                    </svg>
                    <span><?= htmlspecialchars($tabs[$activeTab]['print_label']) ?></span>
                </a>
            <?php endif; ?>
        </div>

        <!-- Split View: Form Kiri + Preview Kanan -->
        <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
            <!-- Form Bagian Aktif -->
            <div class="xl:col-span-5 bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                <form id="templateEditorForm" method="POST" action="template_dokumen.php?tab=<?= urlencode($activeTab) ?>">
                    <input type="hidden" name="tab" value="<?= htmlspecialchars($activeTab) ?>">
                    <input type="hidden" name="action" value="save_tab">

                    <div class="p-5 sm:p-6 space-y-5">
                        <?php if ($activeTab === 'kop'): ?>
                            <div>
                                <h2 class="text-base font-semibold text-gray-900">Header Kop Surat (Semua Dokumen)</h2>
                                <p class="text-xs text-gray-600 mt-0.5">Teks instansi dan alamat sekolah di bagian atas setiap dokumen cetak.</p>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="kopBaris1" class="block text-sm font-medium text-gray-700 mb-1">Baris 1 (Pemerintah / Yayasan)</label>
                                    <textarea id="kopBaris1" name="tpl[kop_baris_1]" rows="2"
                                        class="w-full min-h-[44px] px-3.5 py-2 text-sm leading-snug border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700 resize-y overflow-hidden js-auto-wrap"><?= htmlspecialchars($tpl['kop_baris_1']) ?></textarea>
                                </div>
                                <div>
                                    <label for="kopBaris2" class="block text-sm font-medium text-gray-700 mb-1">Baris 2 (Dinas / Instansi)</label>
                                    <textarea id="kopBaris2" name="tpl[kop_baris_2]" rows="2"
                                        class="w-full min-h-[44px] px-3.5 py-2 text-sm leading-snug border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700 resize-y overflow-hidden js-auto-wrap"><?= htmlspecialchars($tpl['kop_baris_2']) ?></textarea>
                                </div>
                                <div>
                                    <label for="kopBaris3" class="block text-sm font-medium text-gray-700 mb-1">Baris 3 (Jenjang Sekolah)</label>
                                    <textarea id="kopBaris3" name="tpl[kop_baris_3]" rows="2"
                                        class="w-full min-h-[44px] px-3.5 py-2 text-sm leading-snug border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700 resize-y overflow-hidden js-auto-wrap"><?= htmlspecialchars($tpl['kop_baris_3']) ?></textarea>
                                </div>
                                <div>
                                    <label for="kopBaris4" class="block text-sm font-medium text-gray-700 mb-1">Baris 4 (Nama Sekolah)</label>
                                    <textarea id="kopBaris4" name="tpl[kop_baris_4]" rows="2"
                                        class="w-full min-h-[44px] px-3.5 py-2 text-sm leading-snug border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700 resize-y overflow-hidden js-auto-wrap"><?= htmlspecialchars($tpl['kop_baris_4']) ?></textarea>
                                </div>
                            </div>

                            <div class="space-y-3.5">
                                <div>
                                    <label for="kopAlamat1" class="block text-sm font-medium text-gray-700 mb-1">Alamat Baris 1 (Jalan &amp; Lokasi)</label>
                                    <textarea id="kopAlamat1" name="tpl[kop_alamat_1]" rows="2"
                                        class="w-full min-h-[44px] px-3.5 py-2 text-sm leading-snug border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700 resize-y overflow-hidden js-auto-wrap"><?= htmlspecialchars($tpl['kop_alamat_1']) ?></textarea>
                                </div>
                                <div>
                                    <label for="kopAlamat2" class="block text-sm font-medium text-gray-700 mb-1">Alamat Baris 2 (Kode Pos, Telepon, Faksimile)</label>
                                    <textarea id="kopAlamat2" name="tpl[kop_alamat_2]" rows="2"
                                        class="w-full min-h-[44px] px-3.5 py-2 text-sm leading-snug border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700 resize-y overflow-hidden js-auto-wrap"><?= htmlspecialchars($tpl['kop_alamat_2']) ?></textarea>
                                </div>
                                <div>
                                    <label for="kopAlamat3" class="block text-sm font-medium text-gray-700 mb-1">Alamat Baris 3 (Laman &amp; Pos-el)</label>
                                    <textarea id="kopAlamat3" name="tpl[kop_alamat_3]" rows="2"
                                        class="w-full min-h-[44px] px-3.5 py-2 text-sm leading-snug border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700 resize-y overflow-hidden js-auto-wrap"><?= htmlspecialchars($tpl['kop_alamat_3']) ?></textarea>
                                </div>
                            </div>

                            <hr class="border-gray-200">

                            <div>
                                <h2 class="text-base font-semibold text-gray-900 mb-3">Blok Tanda Tangan</h2>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="ttdJabatan" class="block text-sm font-medium text-gray-700 mb-1">Teks Jabatan Penandatangan</label>
                                        <textarea id="ttdJabatan" name="tpl[ttd_jabatan]" rows="2"
                                            class="w-full min-h-[44px] px-3.5 py-2 text-sm leading-snug border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700 resize-y overflow-hidden js-auto-wrap"><?= htmlspecialchars($tpl['ttd_jabatan']) ?></textarea>
                                    </div>
                                    <div>
                                        <label for="ttdLabelNip" class="block text-sm font-medium text-gray-700 mb-1">Label NIP</label>
                                        <textarea id="ttdLabelNip" name="tpl[ttd_label_nip]" rows="2"
                                            class="w-full min-h-[44px] px-3.5 py-2 text-sm leading-snug border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700 resize-y overflow-hidden js-auto-wrap"><?= htmlspecialchars($tpl['ttd_label_nip']) ?></textarea>
                                    </div>
                                </div>
                            </div>

                        <?php elseif ($activeTab === 'skl'): ?>
                            <div>
                                <h2 class="text-base font-semibold text-gray-900">Judul, Paragraf &amp; Nomenklatur SKL</h2>
                                <p class="text-xs text-gray-600 mt-0.5">Mengatur seluruh teks pada cetakan Surat Keterangan Lulus.</p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="sklJudul" class="block text-sm font-medium text-gray-700 mb-1">Judul Dokumen</label>
                                    <input id="sklJudul" type="text" name="tpl[skl_judul]" value="<?= htmlspecialchars($tpl['skl_judul']) ?>"
                                        class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                </div>
                                <div>
                                    <label for="sklPrefixNomor" class="block text-sm font-medium text-gray-700 mb-1">Awalan Nomor Surat</label>
                                    <input id="sklPrefixNomor" type="text" name="tpl[skl_prefix_nomor]" value="<?= htmlspecialchars($tpl['skl_prefix_nomor']) ?>"
                                        class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                </div>
                            </div>

                            <div class="space-y-3.5">
                                <div>
                                    <label for="sklParagrafPembuka" class="block text-sm font-medium text-gray-700 mb-1">Paragraf Pembuka (Sebelum Identitas Siswa)</label>
                                    <textarea id="sklParagrafPembuka" name="tpl[skl_paragraf_pembuka]" rows="3"
                                        class="w-full px-3.5 py-2.5 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700"><?= htmlspecialchars($tpl['skl_paragraf_pembuka']) ?></textarea>
                                </div>
                                <div>
                                    <label for="sklParagrafKelulusan" class="block text-sm font-medium text-gray-700 mb-1">Paragraf Pernyataan Kelulusan (Sebelum Tabel Nilai)</label>
                                    <textarea id="sklParagrafKelulusan" name="tpl[skl_paragraf_kelulusan]" rows="3"
                                        class="w-full px-3.5 py-2.5 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700"><?= htmlspecialchars($tpl['skl_paragraf_kelulusan']) ?></textarea>
                                </div>
                                <div>
                                    <label for="sklParagrafPenutup" class="block text-sm font-medium text-gray-700 mb-1">Paragraf Penutup (Setelah Tabel Nilai)</label>
                                    <textarea id="sklParagrafPenutup" name="tpl[skl_paragraf_penutup]" rows="3"
                                        class="w-full px-3.5 py-2.5 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700"><?= htmlspecialchars($tpl['skl_paragraf_penutup']) ?></textarea>
                                </div>
                            </div>

                            <hr class="border-gray-200">

                            <div>
                                <h3 class="text-sm font-semibold text-gray-900 mb-3">Nomenklatur Tabel &amp; Footer SKL</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="sklKatUmum" class="block text-xs font-medium text-gray-700 mb-1">Label Kategori Umum</label>
                                        <input id="sklKatUmum" type="text" name="tpl[skl_label_kat_umum]" value="<?= htmlspecialchars($tpl['skl_label_kat_umum']) ?>"
                                            class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                    </div>
                                    <div>
                                        <label for="sklKatKejuruan" class="block text-xs font-medium text-gray-700 mb-1">Label Kategori Kejuruan</label>
                                        <input id="sklKatKejuruan" type="text" name="tpl[skl_label_kat_kejuruan]" value="<?= htmlspecialchars($tpl['skl_label_kat_kejuruan']) ?>"
                                            class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                    </div>
                                    <div>
                                        <label for="sklKatMulok" class="block text-xs font-medium text-gray-700 mb-1">Label Kategori Muatan Lokal</label>
                                        <input id="sklKatMulok" type="text" name="tpl[skl_label_kat_mulok]" value="<?= htmlspecialchars($tpl['skl_label_kat_mulok']) ?>"
                                            class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                    </div>
                                    <div>
                                        <label for="sklLabelRata" class="block text-xs font-medium text-gray-700 mb-1">Label Baris Rata-rata</label>
                                        <input id="sklLabelRata" type="text" name="tpl[skl_label_rata_rata]" value="<?= htmlspecialchars($tpl['skl_label_rata_rata']) ?>"
                                            class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                    </div>
                                    <div>
                                        <label for="sklLabelFoto" class="block text-xs font-medium text-gray-700 mb-1">Label Kotak Pas Foto</label>
                                        <input id="sklLabelFoto" type="text" name="tpl[skl_label_foto]" value="<?= htmlspecialchars($tpl['skl_label_foto']) ?>"
                                            class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                    </div>
                                </div>
                            </div>

                        <?php elseif ($activeTab === 'transkrip_akademik'): ?>
                            <div>
                                <h2 class="text-base font-semibold text-gray-900">Judul &amp; Nomenklatur Transkrip Akademik</h2>
                                <p class="text-xs text-gray-600 mt-0.5">Mengatur label dokumen Transkrip Nilai Akademik (ukuran A4).</p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="trJudul" class="block text-sm font-medium text-gray-700 mb-1">Judul Dokumen</label>
                                    <input id="trJudul" type="text" name="tpl[tr_judul]" value="<?= htmlspecialchars($tpl['tr_judul']) ?>"
                                        class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                </div>
                                <div>
                                    <label for="trPrefixNomor" class="block text-sm font-medium text-gray-700 mb-1">Awalan Nomor Surat</label>
                                    <input id="trPrefixNomor" type="text" name="tpl[tr_prefix_nomor]" value="<?= htmlspecialchars($tpl['tr_prefix_nomor']) ?>"
                                        class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                </div>
                                <div>
                                    <label for="trKatUmum" class="block text-sm font-medium text-gray-700 mb-1">Label Kategori Umum</label>
                                    <input id="trKatUmum" type="text" name="tpl[tr_label_kat_umum]" value="<?= htmlspecialchars($tpl['tr_label_kat_umum']) ?>"
                                        class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                </div>
                                <div>
                                    <label for="trKatKejuruan" class="block text-sm font-medium text-gray-700 mb-1">Label Kategori Kejuruan</label>
                                    <input id="trKatKejuruan" type="text" name="tpl[tr_label_kat_kejuruan]" value="<?= htmlspecialchars($tpl['tr_label_kat_kejuruan']) ?>"
                                        class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                </div>
                                <div>
                                    <label for="trKatMulok" class="block text-sm font-medium text-gray-700 mb-1">Label Kategori Muatan Lokal</label>
                                    <input id="trKatMulok" type="text" name="tpl[tr_label_kat_mulok]" value="<?= htmlspecialchars($tpl['tr_label_kat_mulok']) ?>"
                                        class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                </div>
                                <div>
                                    <label for="trMapelPilihan" class="block text-sm font-medium text-gray-700 mb-1">Label Induk Mapel Pilihan</label>
                                    <input id="trMapelPilihan" type="text" name="tpl[tr_label_mapel_pilihan]" value="<?= htmlspecialchars($tpl['tr_label_mapel_pilihan']) ?>"
                                        class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                </div>
                                <div>
                                    <label for="trLabelRata" class="block text-sm font-medium text-gray-700 mb-1">Label Baris Rata-rata</label>
                                    <input id="trLabelRata" type="text" name="tpl[tr_label_rata_rata]" value="<?= htmlspecialchars($tpl['tr_label_rata_rata']) ?>"
                                        class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                </div>
                                <div>
                                    <label for="trLabelFoto" class="block text-sm font-medium text-gray-700 mb-1">Label Kotak Pas Foto</label>
                                    <input id="trLabelFoto" type="text" name="tpl[tr_label_foto]" value="<?= htmlspecialchars($tpl['tr_label_foto']) ?>"
                                        class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                </div>
                            </div>

                        <?php elseif ($activeTab === 'transkrip_industri'): ?>
                            <div>
                                <h2 class="text-base font-semibold text-gray-900">Judul &amp; Nomenklatur Transkrip Industri</h2>
                                <p class="text-xs text-gray-600 mt-0.5">Mengatur label dokumen Transkrip Nilai Industri per semester (S1-S6 &amp; N_PSAJ, ukuran F4).</p>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="indJudul" class="block text-sm font-medium text-gray-700 mb-1">Judul Dokumen</label>
                                    <input id="indJudul" type="text" name="tpl[ind_judul]" value="<?= htmlspecialchars($tpl['ind_judul']) ?>"
                                        class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                </div>
                                <div>
                                    <label for="indHeaderPsaj" class="block text-sm font-medium text-gray-700 mb-1">Judul Kolom PSAJ di Tabel</label>
                                    <input id="indHeaderPsaj" type="text" name="tpl[ind_header_psaj]" value="<?= htmlspecialchars($tpl['ind_header_psaj']) ?>"
                                        class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                </div>
                                <div>
                                    <label for="indKatUmum" class="block text-sm font-medium text-gray-700 mb-1">Label Kategori Umum</label>
                                    <input id="indKatUmum" type="text" name="tpl[ind_label_kat_umum]" value="<?= htmlspecialchars($tpl['ind_label_kat_umum']) ?>"
                                        class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                </div>
                                <div>
                                    <label for="indKatKejuruan" class="block text-sm font-medium text-gray-700 mb-1">Label Kategori Kejuruan</label>
                                    <input id="indKatKejuruan" type="text" name="tpl[ind_label_kat_kejuruan]" value="<?= htmlspecialchars($tpl['ind_label_kat_kejuruan']) ?>"
                                        class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                </div>
                                <div>
                                    <label for="indKatMulok" class="block text-sm font-medium text-gray-700 mb-1">Label Kategori Muatan Lokal</label>
                                    <input id="indKatMulok" type="text" name="tpl[ind_label_kat_mulok]" value="<?= htmlspecialchars($tpl['ind_label_kat_mulok']) ?>"
                                        class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                </div>
                                <div>
                                    <label for="indCatatanKaki" class="block text-sm font-medium text-gray-700 mb-1">Catatan Kaki (Keterangan Singkatan)</label>
                                    <input id="indCatatanKaki" type="text" name="tpl[ind_catatan_kaki]" value="<?= htmlspecialchars($tpl['ind_catatan_kaki']) ?>"
                                        class="w-full min-h-[44px] px-3.5 py-2 text-sm border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="rounded-lg bg-blue-50 border border-blue-200 px-4 py-3 text-xs text-blue-900">
                            <strong>Placeholder dinamis:</strong>
                            <code>{NAMA_SEKOLAH}</code>, <code>{NPSN}</code>, <code>{KURIKULUM}</code>, <code>{KOTA_KABUPATEN}</code>, <code>{PROVINSI}</code>, <code>{TAHUN_AJARAN}</code>, <code>{KEPALA_SEKOLAH}</code>, <code>{NIP_KEPALA_SEKOLAH}</code>.
                        </div>
                    </div>

                    <div class="px-5 sm:px-6 py-4 bg-gray-50 border-t border-gray-200 flex flex-wrap items-center justify-between gap-3">
                        <button type="button" onclick="confirmResetTemplateTab()"
                            class="min-h-[44px] px-4 py-2 bg-white border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                            Reset Default
                        </button>
                        <button type="submit"
                            class="min-h-[44px] px-5 py-2 bg-primary-700 hover:bg-primary-800 active:bg-primary-900 text-white text-sm font-medium rounded-lg shadow-sm transition-colors">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>

                <form id="resetTemplateForm" method="POST" action="template_dokumen.php?tab=<?= urlencode($activeTab) ?>" class="hidden">
                    <input type="hidden" name="tab" value="<?= htmlspecialchars($activeTab) ?>">
                    <input type="hidden" name="action" value="reset_tab">
                </form>
            </div>

            <!-- Live Document Preview -->
            <div class="xl:col-span-7 bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden xl:sticky xl:top-20">
                <div class="px-4 sm:px-5 py-3.5 bg-gray-50 border-b border-gray-200 space-y-2.5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="text-sm font-semibold text-gray-900">Preview Dokumen (Live)</h2>
                            <p class="text-xs text-gray-600">Perubahan teks pada form langsung tampil di sini sebelum disimpan.</p>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <button type="button" onclick="refreshDocPreview(false)"
                                class="min-h-[38px] px-3 py-1.5 bg-white border border-gray-300 text-xs font-medium text-gray-700 hover:bg-gray-100 rounded-lg transition-colors">
                                Muat Ulang
                            </button>
                            <button type="button" onclick="refreshDocPreview(true)"
                                class="min-h-[38px] px-3 py-1.5 bg-primary-50 border border-primary-200 text-xs font-medium text-primary-800 hover:bg-primary-100 rounded-lg transition-colors">
                                Buka Tab Baru
                            </button>
                        </div>
                    </div>

                    <?php if (!empty($sampleStudents)): ?>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            <div>
                                <label for="previewDocSelect" class="sr-only">Pilih Jenis Dokumen Preview</label>
                                <select id="previewDocSelect"
                                    class="w-full min-h-[40px] px-3 py-1.5 text-xs border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                    <option value="generate_skl.php" <?= $defaultPreviewDoc === 'generate_skl.php' ? 'selected' : '' ?>>Preview SKL</option>
                                    <option value="generate_transkrip_nilai.php" <?= $defaultPreviewDoc === 'generate_transkrip_nilai.php' ? 'selected' : '' ?>>Preview Transkrip Akademik (A4)</option>
                                    <option value="generate_transkrip.php" <?= $defaultPreviewDoc === 'generate_transkrip.php' ? 'selected' : '' ?>>Preview Transkrip Industri (F4)</option>
                                </select>
                            </div>
                            <div>
                                <label for="previewStudentSelect" class="sr-only">Pilih Siswa Sampel</label>
                                <select id="previewStudentSelect"
                                    class="w-full min-h-[40px] px-3 py-1.5 text-xs border border-gray-300 rounded-lg bg-white text-gray-900 focus:ring-2 focus:ring-primary-700 focus:border-primary-700">
                                    <?php foreach ($sampleStudents as $st): ?>
                                        <option value="<?= htmlspecialchars($st['nisn']) ?>">
                                            <?= htmlspecialchars($st['kelas'] . ' - ' . $st['nama'] . ' (' . $st['nisn'] . ')') ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (empty($sampleStudents)): ?>
                    <div class="p-10 text-center">
                        <p class="text-sm font-medium text-gray-900">Belum ada data siswa untuk preview.</p>
                        <p class="text-xs text-gray-600 mt-1">Silakan import data siswa terlebih dahulu agar preview SKL dan Transkrip dapat ditampilkan.</p>
                    </div>
                <?php else: ?>
                    <iframe id="docPreviewFrame" name="docPreviewFrame" title="Preview Dokumen Cetak"
                        class="w-full h-[760px] bg-gray-100 border-0"></iframe>
                    <form id="previewPostForm" method="POST" target="docPreviewFrame" class="hidden"></form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</main>

<script>
    const PREVIEW_BASE_URL = <?= json_encode(rtrim(base_url(''), '/')) ?>;
    let previewDebounceTimer = null;

    function confirmResetTemplateTab() {
        window.showConfirmModal({
            title: 'Reset Template ke Default?',
            subtitle: 'Pengaturan teks pada tab aktif akan dikembalikan ke bawaan awal',
            message: 'Semua ubahan teks khusus pada bagian ini akan dihapus dan diganti dengan teks default sistem.',
            type: 'warning',
            confirmText: 'Ya, Reset Default',
            cancelText: 'Batal',
            onConfirm: function() {
                document.getElementById('resetTemplateForm').submit();
            }
        });
    }

    function refreshDocPreview(openNewTab) {
        const docSel = document.getElementById('previewDocSelect');
        const stuSel = document.getElementById('previewStudentSelect');
        const postForm = document.getElementById('previewPostForm');
        const editorForm = document.getElementById('templateEditorForm');
        if (!docSel || !stuSel || !postForm || !editorForm || !stuSel.value) return;

        postForm.action = PREVIEW_BASE_URL + '/' + docSel.value + '?nisn=' + encodeURIComponent(stuSel.value);
        postForm.target = openNewTab ? '_blank' : 'docPreviewFrame';
        postForm.innerHTML = '';

        if (!openNewTab) {
            const embedInput = document.createElement('input');
            embedInput.type = 'hidden';
            embedInput.name = 'preview_embed';
            embedInput.value = '1';
            postForm.appendChild(embedInput);
        }

        editorForm.querySelectorAll('[name^="tpl["]').forEach(function(field) {
            const match = field.name.match(/^tpl\[(.+)\]$/);
            if (!match) return;
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = 'preview_tpl[' + match[1] + ']';
            hidden.value = field.value;
            postForm.appendChild(hidden);
        });

        postForm.submit();
    }

function autoResizeWrapField(el) {
    if (!el) return;
    el.style.height = 'auto';
    el.style.height = Math.max(44, el.scrollHeight) + 'px';
}

    document.addEventListener('DOMContentLoaded', function() {
        const docSel = document.getElementById('previewDocSelect');
        const stuSel = document.getElementById('previewStudentSelect');
        const editorForm = document.getElementById('templateEditorForm');

    document.querySelectorAll('.js-auto-wrap').forEach(function (field) {
        autoResizeWrapField(field);
        field.addEventListener('input', function () {
            autoResizeWrapField(field);
        });
    });

        if (docSel) {
            docSel.addEventListener('change', function() {
                refreshDocPreview(false);
            });
        }
        if (stuSel) {
            stuSel.addEventListener('change', function() {
                refreshDocPreview(false);
            });
        }
        if (editorForm) {
            editorForm.querySelectorAll('[name^="tpl["]').forEach(function(field) {
                field.addEventListener('input', function() {
                    clearTimeout(previewDebounceTimer);
                    previewDebounceTimer = setTimeout(function() {
                        refreshDocPreview(false);
                    }, 400);
                });
            });
        }

        refreshDocPreview(false);
    });
</script>