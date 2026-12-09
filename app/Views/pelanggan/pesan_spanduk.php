<?= $this->extend('layouts/pelanggan') ?>

<?= $this->section('content') ?>

<?php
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
    'extraSectionsHtml' => '',
]);
?>

<?= $this->endSection() ?>
