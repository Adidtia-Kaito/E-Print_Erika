<?= $this->extend('layouts/pelanggan') ?>

<?= $this->section('content') ?>

<?php
ob_start();
?>
<div class="pt-3 border-t border-line space-y-3">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-[13px] font-semibold text-ink mb-1.5">Nama / Judul Teks Utama <span class="text-magenta">*</span></label>
            <input type="text" data-spec-field="nama_teks" data-required-when-no-file="Nama / Judul Teks Utama" placeholder="Contoh: Toko Kopi Erika / Grand Opening" class="w-full h-[44px] px-4 rounded-[10px] border border-line text-[14px] text-ink focus:outline-none focus:border-primary">
        </div>
        <div>
            <label class="block text-[13px] font-semibold text-ink mb-1.5">Tempat / Alamat / Kontak <span class="text-magenta">*</span></label>
            <input type="text" data-spec-field="tempat_lokasi" data-required-when-no-file="Tempat / Alamat" placeholder="Contoh: Jl. Merdeka No. 10, Medan • WA 0812..." class="w-full h-[44px] px-4 rounded-[10px] border border-line text-[14px] text-ink focus:outline-none focus:border-primary">
        </div>
    </div>
    <p class="text-[12px] text-muted">Wajib diisi (Nama &amp; Tempat) jika tidak mengunggah file desain sendiri / menggunakan template default.</p>
</div>
<?php
$extraSectionsHtml = ob_get_clean();

echo view('pelanggan/_order_configurator', [
    'pageTitle'         => 'Cetak Spanduk',
    'pageSubtitle'      => 'Ukuran custom dalam cm (otomatis dikonversi ke m²), pilih template desain dari toko atau unggah desain sendiri, dengan bahan flexi dan finishing mata ayam.',
    'defaultKodePrefix' => 'SPD',
    'initialIdLayanan'  => $idLayanan ?? 0,
    'defaultPanjang'    => 300,
    'defaultLebar'      => 100,
    'dimensiPresets'    => [
        [100, 50, '100 × 50 cm'],
        [200, 80, '200 × 80 cm'],
        [300, 100, '300 × 100 cm'],
        [400, 100, '400 × 100 cm'],
        [500, 100, '500 × 100 cm'],
    ],
    'placeholderJudul'  => 'Contoh: Spanduk Grand Opening',
    'extraSectionsHtml' => $extraSectionsHtml,
]);
?>

<?= $this->endSection() ?>
