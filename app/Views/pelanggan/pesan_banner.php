<?= $this->extend('layouts/pelanggan') ?>

<?= $this->section('content') ?>

<?php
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
    'extraSectionsHtml' => '',
]);
?>

<?= $this->endSection() ?>
