<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$rp = static fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
$lunas = $pesanan['status_pembayaran'] === 'LUNAS';
?>
<style>
    .struk { max-width: 420px; margin: 0 auto; background: #fff; border: 1px dashed #94A3B8; border-radius: 10px; padding: 1.25rem; font-family: 'Courier New', monospace; font-size: 0.82rem; }
    .struk hr { border-top: 1px dashed #94A3B8; opacity: 1; margin: .6rem 0; }
    .struk .baris { display: flex; justify-content: space-between; gap: .5rem; }
    @media print {
        .sidebar, .no-print, .alert { display: none !important; }
        .main-content { margin: 0 !important; padding: 0 !important; }
        body { background: #fff !important; }
        .struk { border: none; max-width: 100%; }
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4 no-print">
    <div>
        <h4 class="fw-bold mb-1">Struk Pesanan</h4>
        <p class="text-muted small mb-0"><?= esc($pesanan['kode_pesanan']) ?></p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-secondary btn-sm bg-white" onclick="window.print()"><i class="bi bi-printer me-1"></i> Cetak Struk</button>
        <a href="<?= base_url('admin/kasir') ?>" class="btn btn-primary-erika btn-sm"><i class="bi bi-plus-lg me-1"></i> Pesanan Baru</a>
    </div>
</div>

<div class="struk">
    <div class="text-center">
        <strong style="font-size:1rem;">PERCETAKAN ERIKA</strong><br>
        <span>Struk Pesanan Walk-in</span>
    </div>
    <hr>
    <div class="baris"><span>Kode</span><span><?= esc($pesanan['kode_pesanan']) ?></span></div>
    <div class="baris"><span>Tanggal</span><span><?= date('d/m/Y H:i', strtotime($pesanan['waktu_pesan'])) ?></span></div>
    <div class="baris"><span>Kasir</span><span><?= esc($pesanan['nama_kasir'] ?? '-') ?></span></div>
    <div class="baris"><span>Pembeli</span><span><?= esc($pesanan['nama_pembeli'] ?? '-') ?></span></div>
    <?php if (! empty($pesanan['no_kontak'])): ?>
        <div class="baris"><span>Kontak</span><span><?= esc($pesanan['no_kontak']) ?></span></div>
    <?php endif; ?>
    <hr>

    <?php foreach ($layanan as $l): ?>
        <div><?= esc($l['judul_pekerjaan'] ?: $l['nama_layanan']) ?></div>
        <div class="baris text-muted">
            <span>
                <?php if ($l['panjang_cm'] && $l['lebar_cm']): ?>
                    <?= rtrim(rtrim(number_format($l['panjang_cm'], 2, '.', ''), '0'), '.') ?>&times;<?= rtrim(rtrim(number_format($l['lebar_cm'], 2, '.', ''), '0'), '.') ?> cm &times; <?= (int) $l['jumlah_salinan'] ?>
                <?php elseif ((int) $l['jumlah_halaman'] > 1): ?>
                    <?= (int) $l['jumlah_halaman'] ?> hal &times; <?= (int) $l['jumlah_salinan'] ?>
                <?php else: ?>
                    <?= (int) $l['jumlah_salinan'] ?> <?= esc($l['satuan_hitung']) ?>
                <?php endif; ?>
            </span>
            <span><?= $rp($l['sub_total']) ?></span>
        </div>
        <?php foreach ($l['opsi'] as $o): ?>
            <div class="text-muted" style="padding-left:.8rem;">+ <?= esc($o['nama_opsi']) ?></div>
        <?php endforeach; ?>
    <?php endforeach; ?>

    <?php foreach ($produk as $p): ?>
        <div><?= esc($p['nama_produk']) ?></div>
        <div class="baris text-muted"><span><?= (int) $p['jumlah'] ?> &times; <?= $rp($p['harga_satuan']) ?></span><span><?= $rp($p['sub_total']) ?></span></div>
    <?php endforeach; ?>

    <hr>
    <div class="baris"><strong>TOTAL</strong><strong><?= $rp($pesanan['total_bayar']) ?></strong></div>
    <?php if ($pembayaran): ?>
        <div class="baris"><span>Metode</span><span><?= esc($pembayaran['nama_channel']) ?></span></div>
        <?php if ($lunas && $uangDiterima): ?>
            <div class="baris"><span>Diterima</span><span><?= $rp($uangDiterima) ?></span></div>
            <div class="baris"><span>Kembali</span><span><?= $rp(max(0, $uangDiterima - $pesanan['total_bayar'])) ?></span></div>
        <?php endif; ?>
    <?php endif; ?>
    <div class="baris"><span>Status</span><strong><?= $lunas ? 'LUNAS' : 'BELUM BAYAR' ?></strong></div>

    <?php if ($antrean): ?>
        <hr>
        <div class="text-center">
            No. Antrean<br>
            <strong style="font-size:1.6rem;"><?= esc($antrean['nomor_antrean']) ?></strong><br>
            <span><?= $antrean['jenis_antrean'] === 'BESAR' ? 'Antrean Besar (siap beberapa hari lagi)' : 'Antrean Reguler (siap hari ini)' ?></span><br>
            <?php if ($antrean['estimasi_siap']): ?>
                <span>Estimasi siap: <?= date('d/m/Y H:i', strtotime($antrean['estimasi_siap'])) ?></span>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    <hr>
    <div class="text-center">Terima kasih telah mencetak di Erika!</div>
</div>
<?= $this->endSection() ?>
