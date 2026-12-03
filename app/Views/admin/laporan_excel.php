<?php $rp = static fn ($n) => number_format((float) $n, 0, ',', '.'); ?>
<html>
<head><meta charset="UTF-8"></head>
<body>
<table border="1">
    <tr><td colspan="7"><b>LAPORAN PENJUALAN - E-PRINT ERIKA</b></td></tr>
    <tr><td colspan="7">Periode: <?= esc($periode['label']) ?></td></tr>
    <tr><td colspan="7">Dicetak: <?= date('d-m-Y H:i') ?></td></tr>
    <tr><td colspan="7"></td></tr>
    <tr><td colspan="2"><b>Total Pendapatan</b></td><td colspan="5"><?= $rp($data['totalPendapatan']) ?></td></tr>
    <tr><td colspan="2">&nbsp;&nbsp;Dari pesanan</td><td colspan="5"><?= $rp($data['pendapatanPesanan']) ?></td></tr>
    <tr><td colspan="2">&nbsp;&nbsp;Dari bahan baku terjual</td><td colspan="5"><?= $rp($data['pendapatanBahan']) ?></td></tr>
    <tr><td colspan="2"><b>Jumlah Pesanan (Lunas)</b></td><td colspan="5"><?= (int) $data['jumlahPesanan'] ?></td></tr>
    <tr><td colspan="2"><b>Pengeluaran Pembelian</b></td><td colspan="5"><?= $rp($data['pengeluaran']) ?></td></tr>
    <tr><td colspan="2"><b>Estimasi Laba Kotor</b></td><td colspan="5"><?= $rp($data['laba']) ?></td></tr>
    <tr><td colspan="7"></td></tr>

    <tr><td colspan="7"><b>Rekap Per Layanan</b></td></tr>
    <tr><th colspan="3">Layanan / Sumber</th><th>Pesanan</th><th colspan="2">Pendapatan</th><th>Porsi</th></tr>
    <?php foreach ($data['rekapLayanan'] as $rl): ?>
        <tr><td colspan="3"><?= esc($rl['nama']) ?></td><td><?= (int) $rl['pesanan'] ?></td><td colspan="2"><?= $rp($rl['pendapatan']) ?></td><td><?= $rl['porsi'] ?>%</td></tr>
    <?php endforeach; ?>
    <tr><td colspan="7"></td></tr>

    <tr><td colspan="7"><b>Pemakaian Bahan Baku</b></td></tr>
    <tr><th colspan="3">Bahan</th><th>Produksi</th><th>Terjual</th><th colspan="2">Nilai Terjual</th></tr>
    <?php foreach ($data['pemakaianBahan'] as $pb): ?>
        <tr><td colspan="3"><?= esc($pb['nama_bahan']) ?></td><td><?= (int) $pb['qty_produksi'] ?> <?= esc($pb['satuan']) ?></td><td><?= (int) $pb['qty_terjual'] ?> <?= esc($pb['satuan']) ?></td><td colspan="2"><?= $rp($pb['nilai_terjual']) ?></td></tr>
    <?php endforeach; ?>
    <tr><td colspan="7"></td></tr>

    <tr><td colspan="7"><b>Rincian Transaksi</b></td></tr>
    <tr><th>Waktu</th><th>Kode</th><th>Keterangan</th><th>Pelanggan</th><th>Tipe</th><th>Kasir/Admin</th><th>Total</th></tr>
    <?php foreach ($data['pesananRows'] as $r): ?>
        <tr>
            <td><?= esc($r['waktu_pesan']) ?></td>
            <td><?= esc($r['kode_pesanan']) ?></td>
            <td><?= esc($r['nama_pesanan']) ?></td>
            <td><?= esc($r['nama_pelanggan'] ?? 'Walk-in') ?></td>
            <td><?= esc($r['tipe_pesanan']) ?></td>
            <td><?= esc($r['nama_kasir'] ?? '-') ?></td>
            <td><?= $rp($r['total_bayar']) ?></td>
        </tr>
    <?php endforeach; ?>
    <?php foreach ($data['bahanTerjual'] as $b): ?>
        <tr>
            <td><?= esc($b['waktu_mutasi']) ?></td>
            <td>BAHAN-<?= (int) $b['id_mutasi'] ?></td>
            <td><?= esc($b['nama_bahan']) ?> x <?= (int) $b['jumlah'] ?> <?= esc($b['satuan']) ?></td>
            <td><?= esc($b['nama_pembeli'] ?? 'Pelanggan umum') ?></td>
            <td>BAHAN TERJUAL</td>
            <td>-</td>
            <td><?= $rp($b['total']) ?></td>
        </tr>
    <?php endforeach; ?>
</table>
</body>
</html>
