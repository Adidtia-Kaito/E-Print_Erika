<?= $this->extend('layouts/pelanggan') ?>

<?= $this->section('content') ?>

<?php
ob_start();
?>
<div class="pt-3 border-t border-line space-y-5">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-[13px] font-semibold text-ink mb-1.5">Ukuran Undangan Standar Indonesia</label>
            <select data-spec-field="ukuran_undangan" class="w-full h-[44px] px-3.5 rounded-[10px] border border-line text-[14px] text-ink bg-white focus:outline-none focus:border-primary">
                <option value="A6" selected>A6 / Lipat 2 Kecil (10,5 &times; 14,8 cm) &mdash; Rp 2.500/pcs</option>
                <option value="A5">A5 / Lipat 2 Standar (14,8 &times; 21 cm) &mdash; Rp 3.500/pcs</option>
                <option value="B5">B5 / Lipat 3 Eksklusif (17,6 &times; 25 cm) &mdash; Rp 4.500/pcs</option>
                <option value="A4">A4 / Hardcover Amplop (21 &times; 29,7 cm) &mdash; Rp 7.500/pcs</option>
            </select>
            <p class="text-[11px] text-muted mt-1">Minimal pemesanan <strong>30 pcs</strong>. Diskon grosir otomatis 10% (&ge;300 pcs) &amp; 15% (&ge;500 pcs).</p>
        </div>
        <div>
            <label class="block text-[13px] font-semibold text-ink mb-1.5">Nama Mempelai / Acara <span class="text-magenta">*</span></label>
            <input type="text" data-spec-field="nama_acara" data-required-when-no-file="Nama Mempelai / Acara" placeholder="Contoh: Anisa &amp; Rizki" class="w-full h-[44px] px-4 rounded-[10px] border border-line text-[14px] text-ink focus:outline-none focus:border-primary">
        </div>
        <div>
            <label class="block text-[13px] font-semibold text-ink mb-1.5">Tanggal &amp; Waktu Acara <span class="text-magenta">*</span></label>
            <input type="text" data-spec-field="tanggal_waktu" data-required-when-no-file="Tanggal &amp; Waktu Acara" placeholder="Sabtu, 12 Des 2026 • 10.00 WIB" class="w-full h-[44px] px-4 rounded-[10px] border border-line text-[14px] text-ink focus:outline-none focus:border-primary">
        </div>
        <div>
            <label class="block text-[13px] font-semibold text-ink mb-1.5">Lokasi Acara <span class="text-magenta">*</span></label>
            <input type="text" data-spec-field="lokasi_acara" data-required-when-no-file="Lokasi Acara" placeholder="Gedung Serbaguna Bunga Melati, Medan" class="w-full h-[44px] px-4 rounded-[10px] border border-line text-[14px] text-ink focus:outline-none focus:border-primary">
        </div>
    </div>
    <p class="text-[12px] text-muted">Jika tidak mengunggah file desain sendiri (pakai template/default), wajib mengisi Nama Mempelai/Acara, Tanggal &amp; Waktu, dan Lokasi Acara.</p>
</div>
<?php
$extraSectionsHtml = ob_get_clean();

echo view('pelanggan/_order_configurator', [
    'pageTitle'         => 'Cetak Undangan',
    'pageSubtitle'      => 'Pilih dari 8 template undangan siap pakai atau unggah desain sendiri. Minimal order 30 pcs mulai Rp 2.500/pcs, harga otomatis menyesuaikan ukuran.',
    'defaultKodePrefix' => 'UND',
    'initialIdLayanan'  => $idLayanan ?? 0,
    'defaultHalaman'    => 30,
    'defaultSalinan'    => 1,
    'placeholderJudul'  => 'Contoh: Undangan Anisa & Rizki',
    'extraSectionsHtml' => $extraSectionsHtml,
]);
?>

<?= $this->endSection() ?>
