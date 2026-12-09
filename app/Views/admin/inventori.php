<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Bahan &amp; Produk</h4>
        <p class="text-muted small mb-0">Pantau stok bahan baku dan produk ATK/Bingkai. Stok otomatis berkurang saat transaksi online maupun kasir.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <button class="btn btn-outline-primary btn-sm bg-white" data-bs-toggle="modal" data-bs-target="#modalPemakaian">
            <i class="bi bi-box-arrow-up-right me-1"></i> Catat Pemakaian / Penjualan
        </button>
        <button class="btn btn-outline-secondary btn-sm bg-white" data-bs-toggle="modal" data-bs-target="#modalProduk">
            <i class="bi bi-bag-plus me-1"></i> Produk Baru
        </button>
        <button class="btn btn-primary-erika btn-sm" data-bs-toggle="modal" data-bs-target="#modalBahan">
            Bahan Baru <i class="bi bi-plus-lg ms-1"></i>
        </button>
    </div>
</div>

<!-- Stok Produk ATK & Bingkai -->
<div class="card-clean p-3 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0"><i class="bi bi-bag me-1"></i> Stok Produk ATK &amp; Bingkai</h6>
        <span class="badge bg-primary-subtle text-primary">Otomatis berkurang saat dibeli</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>SKU</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga Jual (Program)</th>
                    <th>Stok</th>
                    <th>Stok Min.</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($produkList)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-3">Belum ada produk ATK/Bingkai.</td></tr>
                <?php endif; ?>
                <?php foreach ($produkList as $pr): ?>
                    <?php $habis = (int) $pr['stok'] <= 0; $menipis = (int) $pr['stok'] <= (int) $pr['stok_minimum']; ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($pr['sku']) ?></td>
                        <td class="fw-semibold"><?= esc($pr['nama_produk']) ?></td>
                        <td><?= esc($pr['nama_kategori'] ?? '-') ?></td>
                        <td class="fw-semibold text-primary">Rp <?= number_format($pr['harga_program'] ?? $pr['harga_jual'], 0, ',', '.') ?></td>
                        <td class="fw-bold"><?= (int) $pr['stok'] ?> <?= esc($pr['satuan']) ?></td>
                        <td><?= (int) $pr['stok_minimum'] ?> <?= esc($pr['satuan']) ?></td>
                        <td>
                            <?php if ($habis): ?>
                                <span class="badge bg-danger text-white">Habis</span>
                            <?php elseif ($menipis): ?>
                                <span class="badge bg-danger-subtle text-danger">Menipis</span>
                            <?php else: ?>
                                <span class="badge bg-success-subtle text-success">Aman</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Stok Bahan Baku -->
<div class="card-clean p-3 mb-4">
    <h6 class="fw-bold mb-3"><i class="bi bi-box-seam me-1"></i> Stok Bahan Baku Produksi</h6>
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Bahan</th>
                    <th>Jenis</th>
                    <th>Stok</th>
                    <th>Stok Min.</th>
                    <th title="Total yang pernah dipakai untuk produksi">Dipakai Produksi</th>
                    <th title="Total yang pernah dijual langsung ke pelanggan">Terjual</th>
                    <th>Harga Beli Terakhir</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($bahanList as $b): ?>
                    <?php $menipis = (int) $b['stok'] <= (int) $b['stok_minimum']; ?>
                    <tr>
                        <td class="fw-semibold"><?= esc($b['kode_bahan']) ?></td>
                        <td class="fw-semibold"><?= esc($b['nama_bahan']) ?></td>
                        <td><?= esc($b['jenis_bahan']) ?></td>
                        <td class="fw-semibold"><?= esc($b['stok']) ?> <?= esc($b['satuan']) ?></td>
                        <td><?= esc($b['stok_minimum']) ?> <?= esc($b['satuan']) ?></td>
                        <td><span class="badge bg-primary-subtle text-primary"><?= (int) $b['total_produksi'] ?> <?= esc($b['satuan']) ?></span></td>
                        <td><span class="badge bg-warning-subtle text-warning-emphasis"><?= (int) $b['total_terjual'] ?> <?= esc($b['satuan']) ?></span></td>
                        <td>Rp <?= number_format($b['harga_beli_terakhir'], 0, ',', '.') ?></td>
                        <td>
                            <?php if ($menipis): ?>
                                <span class="badge bg-danger-subtle text-danger">Menipis</span>
                            <?php else: ?>
                                <span class="badge bg-success-subtle text-success">Aman</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card-clean p-3">
            <h6 class="fw-bold mb-3">Stok Opname / Penyesuaian</h6>
            <form action="<?= base_url('admin/inventori/penyesuaian') ?>" method="post" class="small">
                <?= csrf_field() ?>
                <div class="mb-2">
                    <label class="form-label">Jenis Item</label>
                    <select name="tipe_item" id="opnameTipe" class="form-select form-select-sm">
                        <option value="BAHAN">Bahan Baku</option>
                        <option value="PRODUK">Produk ATK &amp; Bingkai</option>
                    </select>
                </div>
                <div class="mb-2" id="opnameBahanWrap">
                    <label class="form-label">Pilih Bahan Baku</label>
                    <select name="id_bahan" class="form-select form-select-sm">
                        <?php foreach ($bahanList as $b): ?>
                            <option value="<?= $b['id_bahan'] ?>"><?= esc($b['nama_bahan']) ?> (Saat ini: <?= $b['stok'] ?> <?= $b['satuan'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2" id="opnameProdukWrap" style="display:none;">
                    <label class="form-label">Pilih Produk ATK / Bingkai</label>
                    <select name="id_produk" class="form-select form-select-sm">
                        <option value="">-- Pilih Produk --</option>
                        <?php foreach ($produkList as $pr): ?>
                            <option value="<?= $pr['id_produk'] ?>"><?= esc($pr['nama_produk']) ?> (Saat ini: <?= $pr['stok'] ?> <?= $pr['satuan'] ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label">Jumlah Stok Aktual Terbaru</label>
                    <input type="number" name="stok_baru" class="form-control form-control-sm" min="0" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control form-control-sm" placeholder="mis. Stok opname bulanan">
                </div>
                <button type="submit" class="btn btn-primary-erika w-100">Simpan Penyesuaian</button>
            </form>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card-clean p-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <h6 class="fw-bold mb-0">Mutasi Stok Terbaru</h6>
                <div class="btn-group btn-group-sm">
                    <a href="<?= base_url('admin/inventori') ?>" class="btn btn-outline-secondary <?= $filterTujuan === '' ? 'active' : '' ?>">Semua</a>
                    <a href="<?= base_url('admin/inventori?tujuan=PRODUKSI') ?>" class="btn btn-outline-primary <?= $filterTujuan === 'PRODUKSI' ? 'active' : '' ?>">Produksi</a>
                    <a href="<?= base_url('admin/inventori?tujuan=TERJUAL') ?>" class="btn btn-outline-warning <?= $filterTujuan === 'TERJUAL' ? 'active' : '' ?>">Terjual</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-sm align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Waktu</th>
                            <th>Item</th>
                            <th>Jenis</th>
                            <th>Label</th>
                            <th>Jumlah</th>
                            <th>Sebelum &rarr; Sesudah</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($mutasiList)): ?>
                            <tr><td colspan="7" class="text-center text-muted py-3">Belum ada mutasi.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($mutasiList as $m): ?>
                            <tr>
                                <td><?= date('d M H:i', strtotime($m['waktu_mutasi'])) ?></td>
                                <td class="fw-semibold"><?= esc($m['nama_bahan'] ?? $m['nama_produk'] ?? '-') ?></td>
                                <td><span class="badge bg-<?= $m['jenis_mutasi'] === 'KURANG' ? 'danger' : 'info' ?>-subtle text-<?= $m['jenis_mutasi'] === 'KURANG' ? 'danger' : 'info' ?>"><?= esc($m['jenis_mutasi']) ?></span></td>
                                <td>
                                    <?php if (($m['tujuan'] ?? '') === 'PRODUKSI'): ?>
                                        <span class="badge bg-primary-subtle text-primary">Produksi</span>
                                    <?php elseif (($m['tujuan'] ?? '') === 'TERJUAL'): ?>
                                        <span class="badge bg-warning-subtle text-warning-emphasis">Terjual</span>
                                        <?php if (! empty($m['harga_jual_satuan'])): ?>
                                            <div class="text-muted" style="font-size:0.7rem;">@ Rp <?= number_format($m['harga_jual_satuan'], 0, ',', '.') ?></div>
                                        <?php endif; ?>
                                    <?php elseif (($m['tujuan'] ?? '') === 'RESTOK'): ?>
                                        <span class="badge bg-success-subtle text-success">Restok</span>
                                    <?php else: ?>
                                        <span class="text-muted"><?= esc($m['tujuan'] ?? '-') ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?= esc($m['jumlah']) ?></td>
                                <td><?= esc($m['stok_sebelum']) ?> &rarr; <strong><?= esc($m['stok_sesudah']) ?></strong></td>
                                <td><?= esc($m['keterangan']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Catat Pemakaian / Penjualan Bahan -->
<div class="modal fade" id="modalPemakaian" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?= base_url('admin/inventori/pemakaian') ?>" method="post" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Catat Pemakaian / Penjualan Bahan</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Bahan Baku</label>
                    <select name="id_bahan" class="form-select form-select-sm" required>
                        <?php foreach ($bahanList as $b): ?>
                            <option value="<?= $b['id_bahan'] ?>"><?= esc($b['nama_bahan']) ?> (stok: <?= $b['stok'] ?> <?= esc($b['satuan']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Bahan ini&hellip;</label>
                    <div class="row g-2">
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="tujuan" id="tujuanProduksi" value="PRODUKSI" <?= old('tujuan', 'PRODUKSI') === 'PRODUKSI' ? 'checked' : '' ?>>
                            <label class="btn btn-outline-primary w-100 text-start" for="tujuanProduksi">
                                <i class="bi bi-printer me-1"></i> <strong>Dipakai Produksi</strong><br>
                                <span style="font-size:0.72rem;">mis. kertas untuk ngeprint / fotokopi</span>
                            </label>
                        </div>
                        <div class="col-6">
                            <input type="radio" class="btn-check" name="tujuan" id="tujuanTerjual" value="TERJUAL" <?= old('tujuan') === 'TERJUAL' ? 'checked' : '' ?>>
                            <label class="btn btn-outline-warning w-100 text-start" for="tujuanTerjual">
                                <i class="bi bi-cash-coin me-1"></i> <strong>Terjual</strong><br>
                                <span style="font-size:0.72rem;">pelanggan beli bahannya saja</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="mb-2">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" min="1" class="form-control form-control-sm" value="<?= esc(old('jumlah', 1)) ?>" required>
                </div>

                <div id="blokTerjual" style="display:none;">
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label">Harga Jual / Satuan (Rp)</label>
                            <input type="number" name="harga_jual_satuan" min="0" step="100" class="form-control form-control-sm" value="<?= esc(old('harga_jual_satuan')) ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Nama Pembeli (opsional)</label>
                            <input type="text" name="nama_pembeli" class="form-control form-control-sm" value="<?= esc(old('nama_pembeli')) ?>" placeholder="Pelanggan umum">
                        </div>
                    </div>
                </div>

                <div class="mb-1">
                    <label class="form-label">Keterangan (opsional)</label>
                    <input type="text" name="keterangan" class="form-control form-control-sm" value="<?= esc(old('keterangan')) ?>">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary-erika btn-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Produk ATK / Bingkai -->
<div class="modal fade" id="modalProduk" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?= base_url('admin/inventori/store-produk') ?>" method="post" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Tambah Produk ATK / Bingkai</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small">
                <div class="row g-2 mb-2">
                    <div class="col-5">
                        <label class="form-label">SKU</label>
                        <input type="text" name="sku" class="form-control form-control-sm" placeholder="mis. BKG-8R" required>
                    </div>
                    <div class="col-7">
                        <label class="form-label">Kategori Produk</label>
                        <select name="id_kategori_produk" class="form-select form-select-sm" required>
                            <?php foreach ($kategoriProdukList as $kp): ?>
                                <option value="<?= $kp['id_kategori_produk'] ?>"><?= esc($kp['nama_kategori']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="nama_produk" class="form-control form-control-sm" placeholder="mis. Bingkai Foto Minimalis 8R" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-4">
                        <label class="form-label">Harga Beli</label>
                        <input type="number" name="harga_beli" class="form-control form-control-sm" value="0" required>
                    </div>
                    <div class="col-4">
                        <label class="form-label">Harga Jual</label>
                        <input type="number" name="harga_jual" class="form-control form-control-sm" value="0" required>
                    </div>
                    <div class="col-4">
                        <label class="form-label">Satuan</label>
                        <input type="text" name="satuan" class="form-control form-control-sm" value="pcs" required>
                    </div>
                </div>
                <div class="row g-2 mb-1">
                    <div class="col-6">
                        <label class="form-label">Stok Awal</label>
                        <input type="number" name="stok" class="form-control form-control-sm" value="10" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Stok Minimum</label>
                        <input type="number" name="stok_minimum" class="form-control form-control-sm" value="3" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary-erika btn-sm">Simpan Produk</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Tambah Bahan Baku -->
<div class="modal fade" id="modalBahan" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?= base_url('admin/inventori/store-bahan') ?>" method="post" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Tambah Bahan Baku</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small">
                <div class="mb-2">
                    <label class="form-label">Kode Bahan</label>
                    <input type="text" name="kode_bahan" class="form-control form-control-sm" placeholder="mis. BHN-020" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Nama Bahan</label>
                    <input type="text" name="nama_bahan" class="form-control form-control-sm" placeholder="mis. Kertas Foto Glossy A4" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label">Jenis Bahan</label>
                        <input type="text" name="jenis_bahan" class="form-control form-control-sm" value="Kertas" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Satuan</label>
                        <input type="text" name="satuan" class="form-control form-control-sm" value="lembar" required>
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-4">
                        <label class="form-label">Stok Awal</label>
                        <input type="number" name="stok" class="form-control form-control-sm" value="0" required>
                    </div>
                    <div class="col-4">
                        <label class="form-label">Stok Minimum</label>
                        <input type="number" name="stok_minimum" class="form-control form-control-sm" value="5" required>
                    </div>
                    <div class="col-4">
                        <label class="form-label">Harga Beli</label>
                        <input type="number" name="harga_beli_terakhir" class="form-control form-control-sm" value="0" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary-erika btn-sm">Simpan</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    var blok = document.getElementById('blokTerjual');
    var radios = document.querySelectorAll('input[name="tujuan"]');
    function sinkron() {
        var terjual = document.getElementById('tujuanTerjual').checked;
        blok.style.display = terjual ? '' : 'none';
        blok.querySelector('input[name="harga_jual_satuan"]').required = terjual;
    }
    radios.forEach(function (r) { r.addEventListener('change', sinkron); });
    sinkron();

    var opnameTipe = document.getElementById('opnameTipe');
    var wrapBahan  = document.getElementById('opnameBahanWrap');
    var wrapProduk = document.getElementById('opnameProdukWrap');
    if (opnameTipe) {
        opnameTipe.addEventListener('change', function () {
            var isProduk = this.value === 'PRODUK';
            wrapBahan.style.display  = isProduk ? 'none' : '';
            wrapProduk.style.display = isProduk ? '' : 'none';
        });
    }

    <?php if (old('tujuan')): ?>
    new bootstrap.Modal(document.getElementById('modalPemakaian')).show();
    <?php endif; ?>
})();
</script>
<?= $this->endSection() ?>
