<?= $this->extend('layouts/pelanggan') ?>

<?= $this->section('content') ?>

<?php
ob_start();
?>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-3 border-t border-line">
    <div>
        <label class="block text-[13px] font-semibold text-ink mb-1.5">Ukuran Foto &amp; Bingkai (2R - 20R)</label>
        <select id="cfg-ukuran-foto" data-spec-field="ukuran_foto" class="w-full h-[44px] px-3.5 rounded-[10px] border border-line text-[14px] text-ink bg-white focus:outline-none focus:border-primary">
            <option value="2R">2R (6 &times; 9 cm)</option>
            <option value="3R">3R (8,9 &times; 12,7 cm)</option>
            <option value="4R" selected>4R (10,2 &times; 15,2 cm) &mdash; Populer</option>
            <option value="5R">5R (12,7 &times; 17,8 cm)</option>
            <option value="6R">6R (15,2 &times; 20,3 cm)</option>
            <option value="8R">8R (20,3 &times; 25,4 cm)</option>
            <option value="8R_PLUS">8R+ / A4 (21 &times; 29,7 cm)</option>
            <option value="10R">10R (25,4 &times; 30,5 cm)</option>
            <option value="10R_PLUS">10R+ (25,4 &times; 38,1 cm)</option>
            <option value="12R">12R (30,5 &times; 40,6 cm)</option>
            <option value="12R_PLUS">12R+ / A3 (30,5 &times; 45,7 cm)</option>
            <option value="16R">16R (40,6 &times; 50,8 cm)</option>
            <option value="20R">20R (50,8 &times; 60,9 cm)</option>
        </select>
        <p class="text-[11px] text-muted mt-1">Harga cetak foto &amp; bingkai otomatis berubah mengikuti ukuran.</p>
    </div>
    <div>
        <label class="block text-[13px] font-semibold text-ink mb-1.5">Orientasi Foto</label>
        <select data-spec-field="orientasi_foto" class="w-full h-[44px] px-3.5 rounded-[10px] border border-line text-[14px] text-ink bg-white focus:outline-none focus:border-primary">
            <option value="Portrait (Tegak)">Portrait (Tegak)</option>
            <option value="Landscape (Mendatar)">Landscape (Mendatar)</option>
        </select>
    </div>
</div>
<?php
$extraSectionsHtml = ob_get_clean();

echo view('pelanggan/_order_configurator', [
    'pageTitle'         => 'Cetak Foto + Bingkai',
    'pageSubtitle'      => 'Paket cetak foto ukuran 2R hingga 20R langsung terpasang rapi dalam bingkai minimalis, kayu estetik, atau ukir klasik.',
    'defaultKodePrefix' => 'FTO',
    'initialIdLayanan'  => $idLayanan ?? 0,
    'defaultHalaman'    => 1,
    'defaultSalinan'    => 1,
    'placeholderJudul'  => 'Contoh: Cetak Foto Wisuda 10R + Bingkai',
    'extraSectionsHtml' => $extraSectionsHtml,
]);
?>

<?= $this->endSection() ?>
