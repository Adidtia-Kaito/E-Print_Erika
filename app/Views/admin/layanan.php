<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Layanan &amp; Opsi</h4>
        <p class="text-muted small mb-0">Kelola kategori layanan, opsi tambahan, resep bahan baku, dan tarif berbasis logika program.</p>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-outline-primary btn-sm bg-white" data-bs-toggle="modal" data-bs-target="#modalOpsi">
            Opsi Baru <i class="bi bi-plus-lg ms-1"></i>
        </button>
        <button class="btn btn-primary-erika btn-sm" data-bs-toggle="modal" data-bs-target="#modalLayanan">
            Layanan Baru <i class="bi bi-plus-lg ms-1"></i>
        </button>
    </div>
</div>

<div class="alert alert-info small d-flex align-items-center gap-2 mb-4" role="alert">
    <i class="bi bi-cpu fs-5"></i>
    <div>
        <strong>Harga Berbasis Logika Program:</strong> Tarif dasar layanan, tarif per ukuran standar Indonesia (Pas Foto 2x3–4x6, 2R–20R, A5/A4/F4/A3, Banner, Undangan), serta harga bingkai dinamis dihitung langsung di <code>app/Libraries/PricingService.php</code> dan otomatis berubah sesuai ukuran yang dipilih.
    </div>
</div>

<div class="row g-3 mb-4">
    <?php foreach ($kategoriList as $kl): ?>
        <div class="col-md-4 col-lg-2">
            <div class="card-clean p-3 h-100">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="fw-bold small"><?= esc($kl['nama_kategori']) ?></span>
                </div>
                <div class="text-muted" style="font-size:0.74rem;">/<?= esc($kl['slug']) ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card-clean p-3 mb-4">
    <h6 class="fw-bold mb-3">Daftar Master Layanan</h6>
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Layanan</th>
                    <th>Kategori</th>
                    <th>Harga Program (Mulai)</th>
                    <th>Satuan</th>
                    <th>Estimasi</th>
                    <th>File</th>
                    <th>Dimensi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($layananList as $l): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($l['kode_layanan']) ?></td>
                        <td class="fw-semibold">
                            <?= esc($l['nama_layanan']) ?>
                            <?php if (! empty($l['gambar_contoh'])): ?>
                                <a href="<?= base_url($l['gambar_contoh']) ?>" target="_blank" class="badge bg-light text-dark border ms-1"><i class="bi bi-image"></i></a>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($l['nama_kategori']) ?></td>
                        <td class="fw-semibold text-primary">Rp <?= number_format($l['harga_program'] ?? $l['harga_dasar'], 0, ',', '.') ?></td>
                        <td><?= esc($l['satuan_hitung']) ?></td>
                        <td><?= esc($l['estimasi_durasi_menit']) ?> mnt</td>
                        <td><?= (int) $l['butuh_file'] === 1 ? 'Ya' : 'Tidak' ?></td>
                        <td><?= (int) $l['butuh_dimensi'] === 1 ? 'Ya' : 'Tidak' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Tabel Referensi Harga Standar Indonesia dari PricingService -->
<?php if (! empty($pricingRules['foto'])): ?>
<div class="card-clean p-3 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-2">
        <h6 class="fw-bold mb-0"><i class="bi bi-rulers me-1"></i> Daftar Harga Ukuran Standar Indonesia (Cetak Foto &amp; Bingkai)</h6>
        <span class="badge bg-primary-subtle text-primary">PricingService.php</span>
    </div>
    <div class="table-responsive">
        <table class="table table-sm align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Ukuran Standar Indonesia</th>
                    <th>Dimensi</th>
                    <th>Cetak Foto</th>
                    <th>+ Bingkai Minimalis</th>
                    <th>Total Paket Foto + Bingkai</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pricingRules['foto'] as $kodeSz => $sz): ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($kodeSz) ?></td>
                        <td><?= esc($sz['label']) ?></td>
                        <td><?= esc($sz['cm']) ?></td>
                        <td>Rp <?= number_format($sz['harga_foto'], 0, ',', '.') ?></td>
                        <td><?= $sz['bisa_bingkai'] ? 'Rp ' . number_format($sz['harga_bingkai'], 0, ',', '.') : '<span class="text-muted">Pas Foto</span>' ?></td>
                        <td class="fw-semibold text-success"><?= $sz['bisa_bingkai'] ? 'Rp ' . number_format($sz['harga_foto'] + $sz['harga_bingkai'], 0, ',', '.') : '-' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card-clean p-3">
            <h6 class="fw-bold mb-3">Opsi Layanan</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle small mb-0">
                    <thead class="table-light">
                        <tr><th>Opsi</th><th>Grup</th><th>Tipe</th><th>Tarif Program</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($opsiList as $o): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($o['nama_opsi']) ?> <small class="text-muted">(<?= esc($o['nama_layanan']) ?>)</small></td>
                                <td><?= esc($o['grup_opsi']) ?></td>
                                <td><?= esc($o['tipe_harga']) ?></td>
                                <td>Rp <?= number_format($o['harga_program'] ?? $o['harga_tambahan'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card-clean p-3">
            <h6 class="fw-bold mb-3">Pemakaian Bahan per Layanan (Auto-kurang Stok)</h6>
            <div class="table-responsive">
                <table class="table table-sm align-middle small mb-0">
                    <thead class="table-light">
                        <tr><th>Layanan</th><th>Bahan</th><th>Pemakaian / Unit</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bahanResep as $br): ?>
                            <tr>
                                <td><?= esc($br['nama_layanan']) ?></td>
                                <td class="fw-semibold"><?= esc($br['nama_bahan']) ?></td>
                                <td><?= esc($br['jumlah_pemakaian']) ?> <?= esc($br['satuan']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Layanan -->
<div class="modal fade" id="modalLayanan" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?= base_url('admin/layanan/store') ?>" method="post" enctype="multipart/form-data" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Tambah Layanan Baru</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small">
                <div class="mb-2">
                    <label class="form-label">Kode Layanan</label>
                    <input type="text" name="kode_layanan" class="form-control form-control-sm" placeholder="mis. FTO-002" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Nama Layanan</label>
                    <input type="text" name="nama_layanan" class="form-control form-control-sm" placeholder="mis. Cetak Foto Kanvas" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Kategori</label>
                    <select name="id_kategori_layanan" class="form-select form-select-sm" required>
                        <?php foreach ($kategoriList as $kl): ?>
                            <option value="<?= $kl['id_kategori_layanan'] ?>"><?= esc($kl['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label">Harga Fallback (Rp)</label>
                        <input type="number" name="harga_dasar" class="form-control form-control-sm" value="0" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Satuan Hitung</label>
                        <input type="text" name="satuan_hitung" class="form-control form-control-sm" value="lembar" required>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Estimasi Durasi (Menit)</label>
                    <input type="number" name="estimasi_durasi_menit" class="form-control form-control-sm" value="30" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Gambar Contoh (opsional, JPG/PNG/WEBP)</label>
                    <input type="file" name="gambar_contoh" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm">
                </div>
                <div class="mb-2">
                    <label class="form-label">Deskripsi Singkat</label>
                    <input type="text" name="deskripsi" class="form-control form-control-sm" placeholder="Keterangan layanan">
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="butuh_file" value="1" id="bf">
                    <label class="form-check-label" for="bf">Memerlukan unggah file</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="butuh_dimensi" value="1" id="bd">
                    <label class="form-check-label" for="bd">Memerlukan input dimensi (panjang/lebar)</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary-erika btn-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Opsi Layanan -->
<div class="modal fade" id="modalOpsi" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?= base_url('admin/layanan/store-opsi') ?>" method="post" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Tambah Opsi Layanan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small">
                <div class="mb-2">
                    <label class="form-label">Layanan</label>
                    <select name="id_layanan" class="form-select form-select-sm" required>
                        <?php foreach ($layananList as $l): ?>
                            <option value="<?= $l['id_layanan'] ?>"><?= esc($l['nama_layanan']) ?> (<?= esc($l['kode_layanan']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Grup Opsi</label>
                    <input type="text" name="grup_opsi" class="form-control form-control-sm" placeholder="mis. Jenis Bingkai / Finishing" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Nama Opsi</label>
                    <input type="text" name="nama_opsi" class="form-control form-control-sm" placeholder="mis. Bingkai Minimalis Hitam" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label">Tipe Harga</label>
                        <select name="tipe_harga" class="form-select form-select-sm">
                            <option value="TETAP">TETAP (per item)</option>
                            <option value="PER_UNIT">PER_UNIT</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Harga Fallback (Rp)</label>
                        <input type="number" name="harga_tambahan" class="form-control form-control-sm" value="0">
                    </div>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="wajib_dipilih" value="1" id="wajibOpsi">
                    <label class="form-check-label" for="wajibOpsi">Wajib dipilih pelanggan</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary-erika btn-sm">Simpan Opsi</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>