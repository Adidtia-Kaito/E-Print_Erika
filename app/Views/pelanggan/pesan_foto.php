<?= $this->extend('layouts/pelanggan') ?>

<?= $this->section('content') ?>

<?php
ob_start();
?>
<div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-line">
    <div>
        <label class="block text-[13px] font-semibold text-ink mb-1.5">Orientasi / Jenis Cetak Foto</label>
        <select data-spec-field="orientasi_foto" class="w-full h-[44px] px-3.5 rounded-[10px] border border-line text-[14px] text-ink bg-white focus:outline-none focus:border-primary">
            <option value="Portrait (Tegak)">Portrait (Tegak)</option>
            <option value="Landscape (Mendatar)">Landscape (Mendatar)</option>
            <option value="Pas Foto Resmi">Pas Foto Resmi</option>
        </select>
    </div>
    <div>
        <label class="block text-[13px] font-semibold text-ink mb-1.5">Warna Background (Khusus Pas Foto)</label>
        <select data-spec-field="warna_background" class="w-full h-[44px] px-3.5 rounded-[10px] border border-line text-[14px] text-ink bg-white focus:outline-none focus:border-primary">
            <option value="Sesuai File Asli">Sesuai File Asli</option>
            <option value="Merah">Merah</option>
            <option value="Biru">Biru</option>
            <option value="Putih">Putih</option>
        </select>
    </div>
</div>
<?php
$extraSectionsHtml = ob_get_clean();

echo view('pelanggan/_order_configurator', [
    'pageTitle'         => 'Printing Foto',
    'pageSubtitle'      => 'Cetak pas foto dan foto kenangan dengan kertas Premium Glossy, pilihan ukuran foto lengkap, serta opsi bingkai & finishing.',
    'defaultKodePrefix' => 'FTO',
    'initialIdLayanan'  => $idLayanan ?? 0,
    'defaultHalaman'    => 1,
    'defaultSalinan'    => 1,
    'placeholderJudul'  => 'Contoh: Cetak Foto 4R / Pas Foto 3x4',
    'extraSectionsHtml' => $extraSectionsHtml,
]);
?>

<?= $this->endSection() ?>
