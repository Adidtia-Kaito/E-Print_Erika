<?php $rp = static fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan - <?= esc($periode['label']) ?></title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #111; margin: 24px; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        h2 { font-size: 13px; margin: 18px 0 6px; border-bottom: 1px solid #999; padding-bottom: 3px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #bbb; padding: 4px 6px; text-align: left; }
        th { background: #eee; }
        td.r, th.r { text-align: right; }
        .ringkas td { border: none; padding: 2px 6px; }
        .tombol { margin-bottom: 14px; }
        @media print { .tombol { display: none; } body { margin: 0; } }
    </style>
</head>
<body>
<div class="tombol"><button onclick="window.print()">Cetak / Simpan sebagai PDF</button></div>

<h1>Laporan Penjualan &mdash; E-Print Erika</h1>
<div>Periode: <strong><?= esc($periode['label']) ?></strong> &bull; Dicetak: <?= date('d-m-Y H:i') ?></div>

<h2>Ringkasan</h2>
<table class="ringkas">
    <tr><td width="220">Total Pendapatan</td><td><strong><?= $rp($data['totalPendapatan']) ?></strong></td></tr>
    <tr><td>&nbsp;&nbsp;Dari pesanan</td><td><?= $rp($data['pendapatanPesanan']) ?></td></tr>
    <tr><td>&nbsp;&nbsp;Dari bahan baku terjual</td><td><?= $rp($data['pendapatanBahan']) ?></td></tr>
    <tr><td>Jumlah Pesanan (Lunas)</td><td><?= (int) $data['jumlahPesanan'] ?></td></tr>
    <tr><td>Pengeluaran Pembelian</td><td><?= $rp($data['pengeluaran']) ?></td></tr>
    <tr><td>Estimasi Laba Kotor</td><td><strong><?= $rp($data['laba']) ?></strong></td></tr>
</table>

<h2>Rekap Per Layanan</h2>
<table>
    <tr><th>Layanan / Sumber</th><th class="r">Pesanan</th><th class="r">Pendapatan</th><th class="r">Porsi</th></tr>
    <?php foreach ($data['rekapLayanan'] as $rl): ?>
        <tr><td><?= esc($rl['nama']) ?></td><td class="r"><?= (int) $rl['pesanan'] ?></td><td class="r"><?= $rp($rl['pendapatan']) ?></td><td class="r"><?= number_format($rl['porsi'], 1, ',', '.') ?>%</td></tr>
    <?php endforeach; ?>
    <?php if (empty($data['rekapLayanan'])): ?><tr><td colspan="4">Tidak ada data.</td></tr><?php endif; ?>
</table>

<h2>Pemakaian Bahan Baku</h2>
<table>
    <tr><th>Bahan</th><th class="r">Dipakai Produksi</th><th class="r">Terjual</th><th class="r">Nilai Terjual</th></tr>
    <?php foreach ($data['pemakaianBahan'] as $pb): ?>
        <tr><td><?= esc($pb['nama_bahan']) ?></td><td class="r"><?= (int) $pb['qty_produksi'] ?> <?= esc($pb['satuan']) ?></td><td class="r"><?= (int) $pb['qty_terjual'] ?> <?= esc($pb['satuan']) ?></td><td class="r"><?= $rp($pb['nilai_terjual']) ?></td></tr>
    <?php endforeach; ?>
    <?php if (empty($data['pemakaianBahan'])): ?><tr><td colspan="4">Tidak ada data.</td></tr><?php endif; ?>
</table>

<h2>Rincian Transaksi</h2>
<table>
    <tr><th>Waktu</th><th>Kode</th><th>Keterangan</th><th>Pelanggan</th><th>Tipe</th><th class="r">Total</th></tr>
    <?php foreach ($data['pesananRows'] as $r): ?>
        <tr><td><?= date('d/m/Y H:i', strtotime($r['waktu_pesan'])) ?></td><td><?= esc($r['kode_pesanan']) ?></td><td><?= esc($r['nama_pesanan']) ?></td><td><?= esc($r['nama_pelanggan'] ?? 'Walk-in') ?></td><td><?= esc($r['tipe_pesanan']) ?></td><td class="r"><?= $rp($r['total_bayar']) ?></td></tr>
    <?php endforeach; ?>
    <?php foreach ($data['bahanTerjual'] as $b): ?>
        <tr><td><?= date('d/m/Y H:i', strtotime($b['waktu_mutasi'])) ?></td><td>BAHAN-<?= (int) $b['id_mutasi'] ?></td><td><?= esc($b['nama_bahan']) ?> &times; <?= (int) $b['jumlah'] ?> <?= esc($b['satuan']) ?></td><td><?= esc($b['nama_pembeli'] ?? 'Pelanggan umum') ?></td><td>BAHAN TERJUAL</td><td class="r"><?= $rp($b['total']) ?></td></tr>
    <?php endforeach; ?>
    <?php if (empty($data['pesananRows']) && empty($data['bahanTerjual'])): ?><tr><td colspan="6">Tidak ada transaksi pada periode ini.</td></tr><?php endif; ?>
</table>
<script>window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 400); });</script>
</body>
</html>
