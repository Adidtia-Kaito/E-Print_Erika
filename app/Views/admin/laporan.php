<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<<<<<<< HEAD
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Laporan Penjualan</h4>
        <p class="text-muted small mb-0">Khusus Owner &mdash; ringkasan pendapatan, pesanan, dan pengeluaran pembelian.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('admin/laporan/export/pdf') ?>" class="btn btn-outline-secondary btn-sm bg-white">
            <i class="bi bi-file-earmark-pdf me-1"></i> Ekspor PDF
        </a>
        <a href="<?= base_url('admin/laporan/export/excel') ?>" class="btn btn-primary-erika btn-sm">
=======
<?php
$rp = static fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');

/** Badge perubahan terhadap periode sebelumnya. $naikBaik=false untuk pengeluaran. */
$badgeDelta = static function (?float $d, bool $naikBaik = true): string {
    if ($d === null) {
        return '<span class="badge bg-secondary-subtle text-secondary small">Baru (tanpa pembanding)</span>';
    }
    if (abs($d) < 0.05) {
        return '<span class="badge bg-secondary-subtle text-secondary small">&#9644; 0% vs sebelumnya</span>';
    }
    $naik  = $d > 0;
    $bagus = $naik === $naikBaik;

    return '<span class="badge bg-' . ($bagus ? 'success' : 'danger') . '-subtle text-' . ($bagus ? 'success' : 'danger') . ' small">'
        . ($naik ? '&#9650; ' : '&#9660; ') . number_format(abs($d), 1, ',', '.') . '% vs sebelumnya</span>';
};

$in = $periode['input'];
$aktif = $periode['periode'];
$opsiPeriode = [
    'harian'   => 'Harian',
    'mingguan' => 'Mingguan',
    'bulanan'  => 'Bulanan',
    'tahunan'  => 'Tahunan',
    'rentang'  => 'Rentang Waktu',
];
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Laporan Penjualan</h4>
        <p class="text-muted small mb-0">Khusus Owner &mdash; filter berdasarkan hari, minggu, bulan, tahun, atau rentang waktu tertentu.</p>
    </div>
    <div class="d-flex gap-2">
        <a href="<?= base_url('admin/laporan/export/pdf?' . $queryString) ?>" target="_blank" class="btn btn-outline-secondary btn-sm bg-white">
            <i class="bi bi-file-earmark-pdf me-1"></i> Ekspor PDF
        </a>
        <a href="<?= base_url('admin/laporan/export/excel?' . $queryString) ?>" class="btn btn-primary-erika btn-sm">
>>>>>>> revisi-admin
            <i class="bi bi-file-earmark-excel me-1"></i> Ekspor Excel
        </a>
    </div>
</div>

<<<<<<< HEAD
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card-clean p-3">
            <div class="text-muted small mb-1">Total Pendapatan</div>
            <h4 class="fw-bold mb-1">Rp <?= number_format($totalPendapatan, 0, ',', '.') ?></h4>
            <span class="badge bg-success-subtle text-success small">&#9650; 14% vs Okt</span>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-clean p-3">
            <div class="text-muted small mb-1">Total Pesanan</div>
            <h4 class="fw-bold mb-1"><?= number_format($totalPesanan) ?></h4>
            <span class="badge bg-success-subtle text-success small">&#9650; 9% vs Okt</span>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-clean p-3">
            <div class="text-muted small mb-1">Pengeluaran Pembelian</div>
            <h4 class="fw-bold mb-1">Rp <?= number_format($pengeluaran, 0, ',', '.') ?></h4>
            <span class="badge bg-danger-subtle text-danger small">&#9660; 3% vs Okt</span>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-clean p-3">
            <div class="text-muted small mb-1">Estimasi Laba Kotor</div>
            <h4 class="fw-bold mb-1">Rp <?= number_format($labaKotor, 0, ',', '.') ?></h4>
            <span class="text-muted small">Pendapatan &minus; pembelian</span>
=======
<!-- Filter -->
<div class="card-clean p-3 mb-4">
    <form method="get" action="<?= base_url('admin/laporan') ?>" id="formFilter">
        <div class="d-flex flex-wrap align-items-end gap-3">
            <div>
                <label class="form-label small fw-semibold mb-1">Tampilkan per</label>
                <div class="btn-group btn-group-sm" role="group">
                    <?php foreach ($opsiPeriode as $k => $lbl): ?>
                        <input type="radio" class="btn-check" name="periode" id="p_<?= $k ?>" value="<?= $k ?>" <?= $aktif === $k ? 'checked' : '' ?>>
                        <label class="btn btn-outline-primary" for="p_<?= $k ?>"><?= $lbl ?></label>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="filter-input" data-for="harian">
                <label class="form-label small fw-semibold mb-1">Tanggal</label>
                <input type="date" name="tanggal" class="form-control form-control-sm" value="<?= esc($in['tanggal']) ?>">
            </div>
            <div class="filter-input" data-for="mingguan">
                <label class="form-label small fw-semibold mb-1">Minggu</label>
                <input type="week" name="minggu" class="form-control form-control-sm" value="<?= esc($in['minggu']) ?>">
            </div>
            <div class="filter-input" data-for="bulanan">
                <label class="form-label small fw-semibold mb-1">Bulan</label>
                <input type="month" name="bulan" class="form-control form-control-sm" value="<?= esc($in['bulan']) ?>">
            </div>
            <div class="filter-input" data-for="tahunan">
                <label class="form-label small fw-semibold mb-1">Tahun</label>
                <input type="number" name="tahun" min="2000" max="2100" class="form-control form-control-sm" style="width:100px;" value="<?= esc($in['tahun']) ?>">
            </div>
            <div class="filter-input" data-for="rentang">
                <label class="form-label small fw-semibold mb-1">Dari</label>
                <input type="date" name="dari" class="form-control form-control-sm" value="<?= esc($in['dari']) ?>">
            </div>
            <div class="filter-input" data-for="rentang">
                <label class="form-label small fw-semibold mb-1">Sampai</label>
                <input type="date" name="sampai" class="form-control form-control-sm" value="<?= esc($in['sampai']) ?>">
            </div>

            <button type="submit" class="btn btn-primary-erika btn-sm px-4"><i class="bi bi-funnel me-1"></i> Terapkan</button>
        </div>
        <div class="mt-3 small text-muted">
            Pintasan:
            <a href="<?= base_url('admin/laporan?periode=harian') ?>" class="me-2">Hari ini</a>
            <a href="<?= base_url('admin/laporan?periode=mingguan') ?>" class="me-2">Minggu ini</a>
            <a href="<?= base_url('admin/laporan?periode=bulanan') ?>" class="me-2">Bulan ini</a>
            <a href="<?= base_url('admin/laporan?periode=tahunan') ?>">Tahun ini</a>
        </div>
    </form>
</div>

<div class="alert alert-light border small py-2 mb-3">
    <i class="bi bi-calendar-range me-1"></i> Periode laporan: <strong><?= esc($periode['label']) ?></strong>
    <span class="text-muted ms-2">(pembanding: <?= esc($periode['prev_label']) ?>)</span>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card-clean p-3 h-100">
            <div class="text-muted small mb-1">Total Pendapatan</div>
            <h4 class="fw-bold mb-1"><?= $rp($data['totalPendapatan']) ?></h4>
            <?= $badgeDelta($delta['pendapatan']) ?>
            <div class="text-muted mt-2" style="font-size:0.72rem;">
                Pesanan <?= $rp($data['pendapatanPesanan']) ?> &bull; Bahan terjual <?= $rp($data['pendapatanBahan']) ?>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-clean p-3 h-100">
            <div class="text-muted small mb-1">Total Pesanan (Lunas)</div>
            <h4 class="fw-bold mb-1"><?= number_format($data['jumlahPesanan']) ?></h4>
            <?= $badgeDelta($delta['pesanan']) ?>
            <div class="text-muted mt-2" style="font-size:0.72rem;">
                Online <?= (int) $data['perTipe']['ONLINE']['jumlah'] ?> &bull; Walk-in <?= (int) $data['perTipe']['WALKIN']['jumlah'] ?>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-clean p-3 h-100">
            <div class="text-muted small mb-1">Pengeluaran Pembelian</div>
            <h4 class="fw-bold mb-1"><?= $rp($data['pengeluaran']) ?></h4>
            <?= $badgeDelta($delta['pengeluaran'], false) ?>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-clean p-3 h-100">
            <div class="text-muted small mb-1">Estimasi Laba Kotor</div>
            <h4 class="fw-bold mb-1 <?= $data['laba'] < 0 ? 'text-danger' : '' ?>"><?= $rp($data['laba']) ?></h4>
            <?= $badgeDelta($delta['laba']) ?>
            <div class="text-muted mt-2" style="font-size:0.72rem;">Pendapatan &minus; pembelian</div>
>>>>>>> revisi-admin
        </div>
    </div>
</div>

<<<<<<< HEAD
<div class="card-clean p-3">
    <h6 class="fw-bold mb-3">Rekapitulasi Per Layanan</h6>
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Layanan</th>
                    <th>Pesanan</th>
                    <th>Pendapatan</th>
                    <th>Porsi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rekapLayanan as $rl): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($rl['nama']) ?></td>
                        <td><?= esc($rl['pesanan']) ?></td>
                        <td>Rp <?= number_format($rl['pendapatan'], 0, ',', '.') ?></td>
                        <td><span class="badge bg-primary-subtle text-primary"><?= esc($rl['porsi']) ?></span></td>
=======
<div class="card-clean p-3 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="fw-bold mb-0">Tren Pendapatan</h6>
        <span class="badge bg-light text-dark border"><?= esc($data['tren']['satuan']) ?></span>
    </div>
    <?php if ($data['totalPendapatan'] <= 0): ?>
        <p class="text-muted small text-center my-4">Belum ada pendapatan pada periode ini.</p>
    <?php else: ?>
        <canvas id="chartTren" height="90"></canvas>
    <?php endif; ?>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-7">
        <div class="card-clean p-3 h-100">
            <h6 class="fw-bold mb-3">Rekapitulasi Per Layanan</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr><th>Layanan / Sumber</th><th class="text-end">Pesanan</th><th class="text-end">Pendapatan</th><th class="text-end">Porsi</th></tr>
                    </thead>
                    <tbody>
                        <?php if (empty($data['rekapLayanan'])): ?>
                            <tr><td colspan="4" class="text-center text-muted py-3">Tidak ada data pada periode ini.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($data['rekapLayanan'] as $rl): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($rl['nama']) ?></td>
                                <td class="text-end"><?= esc($rl['pesanan']) ?></td>
                                <td class="text-end"><?= $rp($rl['pendapatan']) ?></td>
                                <td class="text-end"><span class="badge bg-primary-subtle text-primary"><?= number_format($rl['porsi'], 1, ',', '.') ?>%</span></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card-clean p-3 h-100">
            <h6 class="fw-bold mb-3">Online vs Walk-in</h6>
            <?php foreach (['ONLINE' => 'Online', 'WALKIN' => 'Walk-in (Kasir)'] as $k => $lbl): ?>
                <?php $t = $data['perTipe'][$k]; $persen = $data['pendapatanPesanan'] > 0 ? $t['total'] / $data['pendapatanPesanan'] * 100 : 0; ?>
                <div class="mb-3">
                    <div class="d-flex justify-content-between small">
                        <span class="fw-semibold"><?= $lbl ?> <span class="text-muted">(<?= (int) $t['jumlah'] ?> pesanan)</span></span>
                        <span><?= $rp($t['total']) ?></span>
                    </div>
                    <div class="progress" style="height:8px;"><div class="progress-bar" style="width:<?= round($persen) ?>%;background:#312E81;"></div></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<div class="card-clean p-3 mb-4">
    <h6 class="fw-bold mb-3">Pemakaian Bahan Baku: Produksi vs Terjual</h6>
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr><th>Bahan</th><th class="text-end">Dipakai Produksi</th><th class="text-end">Terjual ke Pelanggan</th><th class="text-end">Nilai Penjualan</th></tr>
            </thead>
            <tbody>
                <?php if (empty($data['pemakaianBahan'])): ?>
                    <tr><td colspan="4" class="text-center text-muted py-3">Tidak ada pemakaian bahan pada periode ini.</td></tr>
                <?php endif; ?>
                <?php foreach ($data['pemakaianBahan'] as $pb): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($pb['nama_bahan']) ?></td>
                        <td class="text-end"><?= (int) $pb['qty_produksi'] ?> <?= esc($pb['satuan']) ?></td>
                        <td class="text-end"><?= (int) $pb['qty_terjual'] ?> <?= esc($pb['satuan']) ?></td>
                        <td class="text-end"><?= $rp($pb['nilai_terjual']) ?></td>
>>>>>>> revisi-admin
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<<<<<<< HEAD
<?= $this->endSection() ?>
=======

<div class="card-clean p-3">
    <h6 class="fw-bold mb-3">Rincian Transaksi (<?= (int) $data['jumlahPesanan'] ?> pesanan<?= $data['bahanTerjual'] ? ' + ' . count($data['bahanTerjual']) . ' penjualan bahan' : '' ?>)</h6>
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr><th>Waktu</th><th>Kode</th><th>Keterangan</th><th>Pelanggan</th><th>Tipe</th><th>Kasir/Admin</th><th class="text-end">Total</th></tr>
            </thead>
            <tbody>
                <?php if (empty($data['pesananRows']) && empty($data['bahanTerjual'])): ?>
                    <tr><td colspan="7" class="text-center text-muted py-3">Tidak ada transaksi pada periode ini.</td></tr>
                <?php endif; ?>
                <?php foreach ($data['pesananRows'] as $r): ?>
                    <tr>
                        <td><?= date('d M Y H:i', strtotime($r['waktu_pesan'])) ?></td>
                        <td class="fw-semibold"><?= esc($r['kode_pesanan']) ?></td>
                        <td><?= esc($r['nama_pesanan']) ?></td>
                        <td><?= esc($r['nama_pelanggan'] ?? 'Walk-in') ?></td>
                        <td><span class="badge bg-light text-dark border"><?= esc($r['tipe_pesanan']) ?></span></td>
                        <td><?= esc($r['nama_kasir'] ?? '-') ?></td>
                        <td class="text-end fw-semibold"><?= $rp($r['total_bayar']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php foreach ($data['bahanTerjual'] as $b): ?>
                    <tr>
                        <td><?= date('d M Y H:i', strtotime($b['waktu_mutasi'])) ?></td>
                        <td class="fw-semibold">BAHAN-<?= (int) $b['id_mutasi'] ?></td>
                        <td><?= esc($b['nama_bahan']) ?> &times; <?= (int) $b['jumlah'] ?> <?= esc($b['satuan']) ?></td>
                        <td><?= esc($b['nama_pembeli'] ?? 'Pelanggan umum') ?></td>
                        <td><span class="badge bg-warning-subtle text-warning-emphasis border">BAHAN TERJUAL</span></td>
                        <td>-</td>
                        <td class="text-end fw-semibold"><?= $rp($b['total']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
(function () {
    // Tampilkan input sesuai jenis periode yang dipilih
    function sinkronFilter() {
        var aktif = document.querySelector('input[name="periode"]:checked').value;
        document.querySelectorAll('.filter-input').forEach(function (el) {
            var tampil = el.getAttribute('data-for') === aktif;
            el.style.display = tampil ? '' : 'none';
            el.querySelectorAll('input').forEach(function (i) { i.disabled = !tampil; });
        });
    }
    document.querySelectorAll('input[name="periode"]').forEach(function (r) {
        r.addEventListener('change', sinkronFilter);
    });
    sinkronFilter();

    var canvas = document.getElementById('chartTren');
    if (canvas && window.Chart) {
        new Chart(canvas, {
            type: 'bar',
            data: {
                labels: <?= json_encode($data['tren']['labels']) ?>,
                datasets: [{
                    label: 'Pendapatan (Rp)',
                    data: <?= json_encode($data['tren']['values']) ?>,
                    backgroundColor: '#312E81',
                    borderRadius: 4
                }]
            },
            options: {
                plugins: { legend: { display: false } },
                scales: { y: { beginAtZero: true, ticks: { callback: function (v) { return 'Rp ' + v.toLocaleString('id-ID'); } } } }
            }
        });
    }
})();
</script>
<?= $this->endSection() ?>
>>>>>>> revisi-admin
