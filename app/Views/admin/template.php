<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Template Desain</h4>
        <p class="text-muted small mb-0">Unggah gambar template desain (Undangan, Spanduk, Banner, Foto &amp; Bingkai) agar langsung tampil di halaman pelanggan.</p>
    </div>
    <button class="btn btn-primary-erika btn-sm" data-bs-toggle="modal" data-bs-target="#modalTemplate">
        <i class="bi bi-cloud-upload me-1"></i> Upload Template Baru
    </button>
</div>

<!-- Filter Kategori -->
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="<?= base_url('admin/template') ?>" class="btn btn-sm <?= $filterKat === 0 ? 'btn-primary-erika' : 'btn-outline-secondary bg-white' ?>">
        Semua Kategori
    </a>
    <?php foreach ($kategoriList as $kl): ?>
        <a href="<?= base_url('admin/template?kategori=' . $kl['id_kategori_layanan']) ?>"
           class="btn btn-sm <?= (int) $filterKat === (int) $kl['id_kategori_layanan'] ? 'btn-primary-erika' : 'btn-outline-secondary bg-white' ?>">
            <?= esc($kl['nama_kategori']) ?>
        </a>
    <?php endforeach; ?>
</div>

<?php if (empty($templateList)): ?>
    <div class="card-clean p-5 text-center text-muted">
        <i class="bi bi-images fs-1 d-block mb-2 opacity-50"></i>
        <p class="mb-2 fw-semibold">Belum ada template desain yang diunggah.</p>
        <p class="small mb-3">Klik tombol "Upload Template Baru" untuk mengunggah gambar template agar pelanggan dapat memilihnya langsung.</p>
        <button class="btn btn-primary-erika btn-sm" data-bs-toggle="modal" data-bs-target="#modalTemplate">
            <i class="bi bi-cloud-upload me-1"></i> Upload Template Pertama
        </button>
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($templateList as $tpl): ?>
            <div class="col-md-6 col-lg-4 col-xl-3">
                <div class="card-clean h-100 overflow-hidden d-flex flex-column">
                    <div class="position-relative bg-light" style="height:185px; overflow:hidden;">
                        <?php if (! empty($tpl['file_gambar'])): ?>
                            <img src="<?= base_url($tpl['file_gambar']) ?>" alt="<?= esc($tpl['nama_template']) ?>"
                                 class="w-100 h-100" style="object-fit:cover;">
                        <?php else: ?>
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                <i class="bi bi-image fs-1"></i>
                            </div>
                        <?php endif; ?>
                        <span class="position-absolute top-0 end-0 m-2 badge <?= (int) $tpl['status_aktif'] === 1 ? 'bg-success' : 'bg-secondary' ?>">
                            <?= (int) $tpl['status_aktif'] === 1 ? 'Tampil' : 'Disembunyikan' ?>
                        </span>
                    </div>
                    <div class="p-3 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start gap-1 mb-1">
                            <span class="badge bg-primary-subtle text-primary" style="font-size:0.7rem;"><?= esc($tpl['nama_kategori'] ?? 'Umum') ?></span>
                            <small class="text-muted" style="font-size:0.7rem;"><?= esc($tpl['kode_template']) ?></small>
                        </div>
                        <h6 class="fw-bold mb-1 small"><?= esc($tpl['nama_template']) ?></h6>
                        <?php if (! empty($tpl['nama_layanan'])): ?>
                            <div class="text-muted mb-1" style="font-size:0.74rem;"><i class="bi bi-layers me-1"></i><?= esc($tpl['nama_layanan']) ?></div>
                        <?php endif; ?>
                        <?php if (! empty($tpl['deskripsi'])): ?>
                            <p class="text-muted mb-2 flex-grow-1" style="font-size:0.76rem;"><?= esc($tpl['deskripsi']) ?></p>
                        <?php else: ?>
                            <div class="flex-grow-1"></div>
                        <?php endif; ?>
                        <div class="d-flex gap-1 pt-2 border-top mt-auto">
                            <form action="<?= base_url('admin/template/toggle/' . $tpl['id_template']) ?>" method="post" class="flex-grow-1">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-secondary w-100" style="font-size:0.76rem;">
                                    <i class="bi bi-eye<?= (int) $tpl['status_aktif'] === 1 ? '-slash' : '' ?> me-1"></i>
                                    <?= (int) $tpl['status_aktif'] === 1 ? 'Sembunyikan' : 'Tampilkan' ?>
                                </button>
                            </form>
                            <form action="<?= base_url('admin/template/delete/' . $tpl['id_template']) ?>" method="post" onsubmit="return confirm('Hapus template ini secara permanen?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger" style="font-size:0.76rem;" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Modal Upload Template Baru -->
<div class="modal fade" id="modalTemplate" tabindex="-1">
    <div class="modal-dialog">
        <form action="<?= base_url('admin/template/store') ?>" method="post" enctype="multipart/form-data" class="modal-content">
            <?= csrf_field() ?>
            <div class="modal-header">
                <h6 class="modal-title fw-bold">Upload Template Desain Baru</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small">
                <div class="mb-2">
                    <label class="form-label fw-semibold">Nama Template <span class="text-danger">*</span></label>
                    <input type="text" name="nama_template" class="form-control form-control-sm" placeholder="mis. Floral Minimalis Emas" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label fw-semibold">Kategori Layanan <span class="text-danger">*</span></label>
                        <select name="id_kategori_layanan" class="form-select form-select-sm" required>
                            <?php foreach ($kategoriList as $kl): ?>
                                <option value="<?= $kl['id_kategori_layanan'] ?>"><?= esc($kl['nama_kategori']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Layanan Spesifik (opsional)</label>
                        <select name="id_layanan" class="form-select form-select-sm">
                            <option value="">-- Semua layanan di kategori --</option>
                            <?php foreach ($layananList as $l): ?>
                                <option value="<?= $l['id_layanan'] ?>"><?= esc($l['nama_layanan']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Kode Template (opsional, otomatis jika kosong)</label>
                    <input type="text" name="kode_template" class="form-control form-control-sm" placeholder="mis. TPL-UND-01">
                </div>
                <div class="mb-2">
                    <label class="form-label fw-semibold">File Gambar Template (JPG/PNG/WEBP, maks 5 MB) <span class="text-danger">*</span></label>
                    <input type="file" name="gambar_template" id="inputGambarTemplate" accept=".jpg,.jpeg,.png,.webp" class="form-control form-control-sm" required>
                    <div id="previewBox" class="mt-2 text-center border rounded p-2 bg-light" style="display:none;">
                        <img id="previewImg" src="" alt="Preview" style="max-height:170px; max-width:100%; border-radius:8px;">
                    </div>
                </div>
                <div class="mb-1">
                    <label class="form-label">Deskripsi Singkat (opsional)</label>
                    <textarea name="deskripsi" rows="2" class="form-control form-control-sm" placeholder="mis. Cocok untuk undangan pernikahan adat modern"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary-erika btn-sm"><i class="bi bi-cloud-upload me-1"></i> Upload &amp; Tampilkan</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    var input = document.getElementById('inputGambarTemplate');
    var box   = document.getElementById('previewBox');
    var img   = document.getElementById('previewImg');
    if (input) {
        input.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    img.src = e.target.result;
                    box.style.display = '';
                };
                reader.readAsDataURL(this.files[0]);
            } else {
                box.style.display = 'none';
            }
        });
    }
})();
</script>
<?= $this->endSection() ?>
