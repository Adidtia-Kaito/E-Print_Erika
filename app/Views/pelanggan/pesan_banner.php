<?= $this->extend('layouts/pelanggan') ?>

<?= $this->section('content') ?>

<?php
ob_start();
?>
<div class="pt-3 border-t border-line space-y-3">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label class="block text-[13px] font-semibold text-ink mb-1.5">Nama / Judul Teks Utama <span class="text-magenta">*</span></label>
            <input type="text" data-spec-field="nama_teks" data-required-when-no-file="Nama / Judul Teks Utama" placeholder="Contoh: Seminar Nasional / Menu Promo" class="w-full h-[44px] px-4 rounded-[10px] border border-line text-[14px] text-ink focus:outline-none focus:border-primary">
        </div>
        <div>
            <label class="block text-[13px] font-semibold text-ink mb-1.5">Tempat / Alamat / Kontak <span class="text-magenta">*</span></label>
            <input type="text" data-spec-field="tempat_lokasi" data-required-when-no-file="Tempat / Alamat" placeholder="Contoh: Aula Kampus / Jl. Sudirman No. 5" class="w-full h-[44px] px-4 rounded-[10px] border border-line text-[14px] text-ink focus:outline-none focus:border-primary">
        </div>
    </div>
    <p class="text-[12px] text-muted">Wajib diisi (Nama &amp; Tempat) jika tidak mengunggah file desain sendiri / menggunakan template default.</p>
</div>
<?php
$extraSectionsHtml = ob_get_clean();

echo view('pelanggan/_order_configurator', [
    'pageTitle'         => 'Cetak Banner',
    'pageSubtitle'      => 'Ukuran standar Indonesia (60×160, 80×180, 85×200 cm) atau custom, dengan pilihan rangka X-Banner / Roll-Banner serta template desain dari toko.',
    'defaultKodePrefix' => 'BNR',
    'initialIdLayanan'  => $idLayanan ?? 0,
    'defaultPanjang'    => 160,
    'defaultLebar'      => 60,
    'dimensiPresets'    => [
        [160, 60, '60 × 160 cm (X-Banner)'],
        [180, 80, '80 × 180 cm (Roll Kecil)'],
        [200, 85, '85 × 200 cm (Roll Besar)'],
    ],
    'placeholderJudul'  => 'Contoh: Banner Event Kampus',
    'extraSectionsHtml' => $extraSectionsHtml,
]);
?>

<?= $this->endSection() ?>
