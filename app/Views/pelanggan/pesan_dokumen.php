<?= $this->extend('layouts/pelanggan') ?>

<?= $this->section('content') ?>

<?php
ob_start();
?>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-3 border-t border-line">
    <div>
        <label class="block text-[13px] font-semibold text-ink mb-1.5">Ukuran Kertas Standar Indonesia</label>
        <select data-spec-field="ukuran_kertas" class="w-full h-[44px] px-3.5 rounded-[10px] border border-line text-[14px] text-ink bg-white focus:outline-none focus:border-primary">
            <option value="A5 (14,8 x 21 cm)">A5 (14,8 &times; 21 cm)</option>
            <option value="A4 (21 x 29,7 cm)" selected>A4 (21 &times; 29,7 cm)</option>
            <option value="F4 / Folio (21,5 x 33 cm)">F4 / Folio (21,5 &times; 33 cm)</option>
            <option value="A3 (29,7 x 42 cm)">A3 (29,7 &times; 42 cm)</option>
        </select>
    </div>
    <div>
        <label class="block text-[13px] font-semibold text-ink mb-1.5">Mode Warna</label>
        <select data-spec-field="warna_cetak" class="w-full h-[44px] px-3.5 rounded-[10px] border border-line text-[14px] text-ink bg-white focus:outline-none focus:border-primary">
            <option value="Hitam Putih">Hitam Putih</option>
            <option value="Full Color">Full Color (Berwarna)</option>
        </select>
    </div>
    <div>
        <label class="block text-[13px] font-semibold text-ink mb-1.5">Sisi Cetak</label>
        <select data-spec-field="sisi_cetak" class="w-full h-[44px] px-3.5 rounded-[10px] border border-line text-[14px] text-ink bg-white focus:outline-none focus:border-primary">
            <option value="1 Sisi">1 Sisi</option>
            <option value="Bolak-balik">Bolak-balik (2 Sisi)</option>
        </select>
    </div>
</div>
<?php
$extraSectionsHtml = ob_get_clean();

echo view('pelanggan/_order_configurator', [
    'pageTitle'         => 'Printing Dokumen & Jilid',
    'pageSubtitle'      => 'Cetak dokumen ukuran standar Indonesia (A5, A4, F4/Folio, A3) hitam putih atau warna, harga otomatis berubah sesuai ukuran & warna.',
    'defaultKodePrefix' => 'PRT',
    'initialIdLayanan'  => $idLayanan ?? 0,
    'defaultHalaman'    => 1,
    'defaultSalinan'    => 1,
    'placeholderJudul'  => 'Contoh: Skripsi Bab 1-3',
    'extraSectionsHtml' => $extraSectionsHtml,
]);
?>

<?= $this->endSection() ?>
