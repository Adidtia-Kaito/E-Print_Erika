<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<<<<<<< HEAD
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Antrean Produksi (FIFO)</h4>
        <p class="text-muted small mb-0">Papan antrean berurutan berdasarkan waktu masuk paling awal.</p>
    </div>
</div>

<?php
$kolom = [
    'MENUNGGU'     => ['label' => 'Menunggu', 'badge' => 'secondary'],
    'DIKERJAKAN'   => ['label' => 'Dikerjakan', 'badge' => 'primary'],
    'SIAP_DIAMBIL' => ['label' => 'Siap Diambil', 'badge' => 'warning'],
    'SELESAI'      => ['label' => 'Selesai', 'badge' => 'success'],
];
?>

<div class="row g-3">
    <?php foreach ($kolom as $key => $info): ?>
        <div class="col-md-6 col-xl-3">
            <div class="card-clean p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-bold"><?= $info['label'] ?></span>
                    <span class="badge bg-<?= $info['badge'] ?>-subtle text-<?= $info['badge'] ?>"><?= count($grouped[$key] ?? []) ?></span>
                </div>

                <?php if (empty($grouped[$key])): ?>
                    <p class="text-muted small text-center my-4">Tidak ada antrean</p>
                <?php else: ?>
                    <?php foreach ($grouped[$key] as $item): ?>
                        <div class="border rounded-3 p-3 mb-2 bg-light-subtle">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold small text-primary"><?= esc($item['nomor_antrean']) ?></span>
                                <span class="badge <?= $item['prioritas'] === 'TINGGI' ? 'bg-danger-subtle text-danger' : 'bg-secondary-subtle text-secondary' ?>">
                                    <?= esc(ucfirst(strtolower($item['prioritas']))) ?>
                                </span>
                            </div>
                            <div class="fw-semibold small mb-1"><?= esc($item['nama_pesanan'] ?? $item['kode_pesanan']) ?></div>
                            <div class="text-muted" style="font-size:0.75rem;">
                                Masuk: <?= date('H:i', strtotime($item['waktu_masuk'])) ?> &bull; <?= esc($item['nama_pelanggan'] ?? 'Walk-in') ?>
                            </div>

                            <form action="<?= base_url('admin/antrean/update-status') ?>" method="post" class="mt-2 d-flex gap-1">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id_antrean" value="<?= $item['id_antrean'] ?>">
                                <select name="status_antrean" class="form-select form-select-sm">
                                    <?php foreach ($kolom as $k => $v): ?>
                                        <option value="<?= $k ?>" <?= $key === $k ? 'selected' : '' ?>><?= $v['label'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-sm btn-primary-erika">Pindah</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?= $this->endSection() ?>
=======
<?php
$labelStatus = [
    'MENUNGGU'     => ['Menunggu', 'secondary'],
    'DIKERJAKAN'   => ['Dikerjakan', 'primary'],
    'SIAP_DIAMBIL' => ['Siap Diambil', 'warning'],
    'SELESAI'      => ['Selesai', 'success'],
];
$bisaKelola = in_array(session()->get('admin_role'), ['OWNER', 'ADMIN'], true);

/**
 * Tombol aksi satu langkah ke depan.
 */
$aksiBerikut = static function (string $status): ?array {
    return match ($status) {
        'MENUNGGU'     => ['DIKERJAKAN', 'Mulai', 'btn-primary-erika'],
        'DIKERJAKAN'   => ['SIAP_DIAMBIL', 'Siap Diambil', 'btn-warning'],
        'SIAP_DIAMBIL' => ['SELESAI', 'Selesai', 'btn-success'],
        default        => null,
    };
};

$namaPembeli = static fn (array $r): string => $r['nama_pelanggan'] ?? $r['nama_pembeli'] ?? 'Walk-in';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Antrean Produksi</h4>
        <p class="text-muted small mb-0">
            Dua jalur antrean: <strong>Reguler</strong> untuk pekerjaan yang siap hari ini dan
            <strong>Besar</strong> untuk pekerjaan yang siap beberapa hari ke depan.
        </p>
    </div>
    <?php if ($bisaKelola): ?>
        <form action="<?= base_url('admin/antrean/pengaturan') ?>" method="post" class="card-clean px-3 py-2 d-flex align-items-center gap-2">
            <?= csrf_field() ?>
            <label class="small text-muted mb-0" for="batasMenit">Batas pekerjaan besar:</label>
            <div class="input-group input-group-sm" style="width:150px;">
                <input type="number" id="batasMenit" name="batas_menit" class="form-control" min="1" max="10080" value="<?= (int) $batasBesar ?>">
                <span class="input-group-text">menit</span>
            </div>
            <button type="submit" class="btn btn-sm btn-primary-erika">Simpan</button>
        </form>
    <?php endif; ?>
</div>

<div class="alert alert-info small py-2 mb-4">
    <i class="bi bi-info-circle me-1"></i>
    Pekerjaan dengan estimasi <strong>&le; <?= esc(\App\Libraries\AntreanService::formatDurasi((int) $batasBesar)) ?></strong> masuk Antrean Reguler,
    sisanya masuk Antrean Besar. Pada Antrean Reguler, durasi yang <strong>lebih singkat didahulukan</strong>
    (mis. 2 menit sebelum 10 menit); bila durasinya sama, berlaku FIFO (yang masuk lebih dulu).
</div>

<?php
$jalur = [
    [
        'id'     => 'reguler',
        'judul'  => 'Antrean 1 &mdash; Reguler (Siap Hari Ini)',
        'warna'  => 'success',
        'ikon'   => 'bi-lightning-charge',
        'aturan' => 'Urutan: durasi terpendek &rarr; FIFO',
        'aktif'  => $antreanReguler,
        'riwayat'=> $riwayatReguler,
        'besar'  => false,
    ],
    [
        'id'     => 'besar',
        'judul'  => 'Antrean 2 &mdash; Pekerjaan Besar (Siap Beberapa Hari Lagi)',
        'warna'  => 'danger',
        'ikon'   => 'bi-calendar2-week',
        'aturan' => 'Urutan: estimasi siap terdekat &rarr; durasi &rarr; FIFO',
        'aktif'  => $antreanBesar,
        'riwayat'=> $riwayatBesar,
        'besar'  => true,
    ],
];
?>

<?php foreach ($jalur as $j): ?>
    <div class="card-clean p-3 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-<?= $j['warna'] ?>-subtle text-<?= $j['warna'] ?> fs-6"><i class="bi <?= $j['ikon'] ?>"></i></span>
                <div>
                    <h6 class="fw-bold mb-0"><?= $j['judul'] ?></h6>
                    <small class="text-muted"><?= $j['aturan'] ?></small>
                </div>
            </div>
            <span class="badge bg-<?= $j['warna'] ?>-subtle text-<?= $j['warna'] ?>"><?= count($j['aktif']) ?> aktif</span>
        </div>

        <?php if (empty($j['aktif'])): ?>
            <p class="text-muted small text-center my-4">Tidak ada antrean aktif di jalur ini.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:50px;">#</th>
                            <th>No. Antrean</th>
                            <th>Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Masuk</th>
                            <th>Durasi</th>
                            <th><?= $j['besar'] ? 'Estimasi Siap' : 'Siap Sekitar' ?></th>
                            <th>Status</th>
                            <th style="width:170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($j['aktif'] as $item): ?>
                            <?php
                            [$lbl, $warna] = $labelStatus[$item['status_antrean']];
                            $aksi = $aksiBerikut($item['status_antrean']);
                            $est  = $item['estimasi_siap'] ? strtotime($item['estimasi_siap']) : null;
                            ?>
                            <tr>
                                <td><span class="badge rounded-pill bg-dark"><?= (int) $item['urutan'] ?></span></td>
                                <td class="fw-bold text-primary"><?= esc($item['nomor_antrean']) ?></td>
                                <td>
                                    <div class="fw-semibold"><?= esc($item['nama_pesanan'] ?? $item['kode_pesanan']) ?></div>
                                    <small class="text-muted"><?= esc($item['kode_pesanan']) ?></small>
                                    <?php if (! empty($item['dimajukan'])): ?>
                                        <span class="badge bg-info-subtle text-info ms-1" title="Naik posisi karena durasinya lebih singkat">
                                            <i class="bi bi-arrow-up-short"></i>Dimajukan
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= esc($namaPembeli($item)) ?>
                                    <?php if (($item['tipe_pesanan'] ?? '') === 'WALKIN'): ?>
                                        <span class="badge bg-light text-dark border">Walk-in</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('d M H:i', strtotime($item['waktu_masuk'])) ?></td>
                                <td class="fw-semibold"><?= esc(\App\Libraries\AntreanService::formatDurasi((int) $item['durasi_menit'])) ?></td>
                                <td>
                                    <?php if ($est): ?>
                                        <?= $j['besar'] ? date('d M Y H:i', $est) : date('H:i', $est) ?>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge bg-<?= $warna ?>-subtle text-<?= $warna ?>"><?= $lbl ?></span></td>
                                <td>
                                    <?php if ($aksi): ?>
                                        <form action="<?= base_url('admin/antrean/update-status') ?>" method="post" class="d-inline">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="id_antrean" value="<?= (int) $item['id_antrean'] ?>">
                                            <input type="hidden" name="status_antrean" value="<?= $aksi[0] ?>">
                                            <button type="submit" class="btn btn-sm <?= $aksi[2] ?>"><?= $aksi[1] ?></button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <?php if (! empty($j['riwayat'])): ?>
            <div class="mt-3 pt-3 border-top">
                <div class="small fw-semibold text-muted mb-2">Siap diambil &amp; selesai (terbaru)</div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle small mb-0">
                        <tbody>
                            <?php foreach ($j['riwayat'] as $item): ?>
                                <?php [$lbl, $warna] = $labelStatus[$item['status_antrean']]; $aksi = $aksiBerikut($item['status_antrean']); ?>
                                <tr>
                                    <td class="fw-bold text-primary" style="width:90px;"><?= esc($item['nomor_antrean']) ?></td>
                                    <td><?= esc($item['nama_pesanan'] ?? $item['kode_pesanan']) ?></td>
                                    <td class="text-muted"><?= esc($namaPembeli($item)) ?></td>
                                    <td><?= esc(\App\Libraries\AntreanService::formatDurasi((int) $item['durasi_menit'])) ?></td>
                                    <td><span class="badge bg-<?= $warna ?>-subtle text-<?= $warna ?>"><?= $lbl ?></span></td>
                                    <td class="text-end" style="width:120px;">
                                        <?php if ($aksi): ?>
                                            <form action="<?= base_url('admin/antrean/update-status') ?>" method="post" class="d-inline">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="id_antrean" value="<?= (int) $item['id_antrean'] ?>">
                                                <input type="hidden" name="status_antrean" value="<?= $aksi[0] ?>">
                                                <button type="submit" class="btn btn-sm <?= $aksi[2] ?>"><?= $aksi[1] ?></button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php endforeach; ?>
<?= $this->endSection() ?>
>>>>>>> revisi-admin
