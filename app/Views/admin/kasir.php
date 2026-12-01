<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>
<?php
$rp = static fn ($n) => 'Rp ' . number_format((float) $n, 0, ',', '.');
$oldLayanan = array_values((array) (old('layanan') ?? []));
$oldProduk  = array_values((array) (old('produk') ?? []));
$jsonFlags  = JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE;
?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="fw-bold mb-1">Kasir &mdash; Pelanggan Walk-in</h4>
        <p class="text-muted small mb-0">
            Input pesanan pelanggan yang datang langsung. Kasir: <strong><?= esc(session()->get('admin_nama')) ?></strong>
        </p>
    </div>
    <div class="card-clean px-3 py-2 small">
        Walk-in lunas hari ini: <strong><?= $rp($totalHariIni) ?></strong>
        <span class="text-muted">(<?= count($riwayat) ?> transaksi)</span>
    </div>
</div>

<form action="<?= base_url('admin/kasir/store') ?>" method="post" id="formKasir" autocomplete="off">
    <?= csrf_field() ?>
    <div class="row g-3">
        <div class="col-lg-8">

            <!-- Data pembeli -->
            <div class="card-clean p-3 mb-3">
                <h6 class="fw-bold mb-3"><i class="bi bi-person me-1"></i> Data Pembeli</h6>
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label small">Nama Pembeli <span class="text-danger">*</span></label>
                        <input type="text" name="nama_pembeli" class="form-control form-control-sm" value="<?= esc(old('nama_pembeli')) ?>" placeholder="mis. Rudi" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small">No. WhatsApp / HP (opsional)</label>
                        <input type="text" name="no_kontak" class="form-control form-control-sm" value="<?= esc(old('no_kontak')) ?>" placeholder="0812-xxxx-xxxx">
                    </div>
                </div>
            </div>

            <!-- Layanan cetak -->
            <div class="card-clean p-3 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-printer me-1"></i> Layanan Cetak</h6>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnTambahLayanan"><i class="bi bi-plus-lg"></i> Tambah Layanan</button>
                </div>
                <div id="listLayanan"></div>
                <p class="text-muted small text-center my-3" id="kosongLayanan">Belum ada layanan. Klik &ldquo;Tambah Layanan&rdquo;.</p>
            </div>

            <!-- Produk ATK -->
            <div class="card-clean p-3 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0"><i class="bi bi-bag me-1"></i> Produk / ATK</h6>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="btnTambahProduk"><i class="bi bi-plus-lg"></i> Tambah Produk</button>
                </div>
                <div id="listProduk"></div>
                <p class="text-muted small text-center my-3" id="kosongProduk">Tidak ada produk. (Opsional)</p>
            </div>

            <div class="card-clean p-3">
                <label class="form-label small">Catatan (opsional)</label>
                <input type="text" name="catatan" class="form-control form-control-sm" value="<?= esc(old('catatan')) ?>" placeholder="mis. ambil jam 4 sore">
            </div>
        </div>

        <!-- Ringkasan & pembayaran -->
        <div class="col-lg-4">
            <div class="card-clean p-3 mb-3" style="position:sticky; top:1rem;">
                <h6 class="fw-bold mb-3"><i class="bi bi-receipt me-1"></i> Ringkasan</h6>
                <div class="d-flex justify-content-between small mb-1"><span>Subtotal layanan</span><span id="sumLayanan">Rp 0</span></div>
                <div class="d-flex justify-content-between small mb-2"><span>Subtotal produk</span><span id="sumProduk">Rp 0</span></div>
                <div class="d-flex justify-content-between fw-bold fs-5 border-top pt-2 mb-3"><span>Total</span><span id="sumTotal">Rp 0</span></div>

                <div class="small mb-2" id="infoJalur" style="display:none;">
                    <span class="badge" id="badgeJalur"></span>
                    <span class="text-muted" id="teksJalur"></span>
                </div>

                <label class="form-label small fw-semibold">Metode Pembayaran</label>
                <div class="btn-group-vertical w-100 mb-3" role="group">
                    <?php
                    $metodeOld = old('metode', 'TUNAI');
                    $opsiMetode = ['TUNAI' => 'Tunai', 'QRIS' => 'QRIS', 'TRANSFER_BANK' => 'Transfer Bank', 'BELUM_BAYAR' => 'Belum Bayar (bayar saat ambil)'];
                    foreach ($opsiMetode as $k => $lbl): ?>
                        <input type="radio" class="btn-check" name="metode" id="m_<?= $k ?>" value="<?= $k ?>" <?= $metodeOld === $k ? 'checked' : '' ?>>
                        <label class="btn btn-outline-secondary btn-sm text-start" for="m_<?= $k ?>"><?= $lbl ?></label>
                    <?php endforeach; ?>
                </div>

                <div id="blokTunai" class="mb-3">
                    <label class="form-label small">Uang Diterima (Rp)</label>
                    <input type="number" name="uang_diterima" id="uangDiterima" min="0" step="500" class="form-control" value="<?= esc(old('uang_diterima')) ?>">
                    <div class="d-flex justify-content-between small mt-1">
                        <span class="text-muted">Kembalian</span>
                        <strong id="kembalian">Rp 0</strong>
                    </div>
                    <div class="d-flex flex-wrap gap-1 mt-2" id="uangCepat"></div>
                </div>

                <button type="submit" class="btn btn-primary-erika w-100 py-2" id="btnSimpan"><i class="bi bi-check2-circle me-1"></i> Simpan Pesanan</button>
            </div>
        </div>
    </div>
</form>

<div class="card-clean p-3 mt-4">
    <h6 class="fw-bold mb-3">Transaksi Walk-in Hari Ini<?= session()->get('admin_role') === 'KASIR' ? ' (milik Anda)' : '' ?></h6>
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr><th>Jam</th><th>Kode</th><th>Pembeli</th><th>Pesanan</th><th class="text-end">Total</th><th>Pembayaran</th><th>Kasir</th><th></th></tr>
            </thead>
            <tbody>
                <?php if (empty($riwayat)): ?>
                    <tr><td colspan="8" class="text-center text-muted py-3">Belum ada transaksi walk-in hari ini.</td></tr>
                <?php endif; ?>
                <?php foreach ($riwayat as $r): ?>
                    <tr>
                        <td><?= date('H:i', strtotime($r['waktu_pesan'])) ?></td>
                        <td class="fw-semibold"><?= esc($r['kode_pesanan']) ?></td>
                        <td><?= esc($r['nama_pembeli'] ?? '-') ?></td>
                        <td><?= esc($r['nama_pesanan']) ?></td>
                        <td class="text-end fw-semibold"><?= $rp($r['total_bayar']) ?></td>
                        <td><span class="badge bg-<?= $r['status_pembayaran'] === 'LUNAS' ? 'success' : 'warning' ?>-subtle text-<?= $r['status_pembayaran'] === 'LUNAS' ? 'success' : 'warning-emphasis' ?>"><?= esc($r['status_pembayaran']) ?></span></td>
                        <td><?= esc($r['nama_kasir'] ?? '-') ?></td>
                        <td><a href="<?= base_url('admin/kasir/struk/' . $r['id_pesanan']) ?>" class="btn btn-sm btn-outline-secondary">Struk</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    var LAYANAN = <?= json_encode($layananJs, $jsonFlags) ?>;
    var PRODUK  = <?= json_encode($produkJs, $jsonFlags) ?>;
    var HARGA_PRINT = <?= (float) $hargaPrint ?>;
    var BATAS_BESAR = <?= (int) (new \App\Libraries\AntreanService())->batasBesar() ?>;
    var OLD_LAYANAN = <?= json_encode($oldLayanan, $jsonFlags) ?>;
    var OLD_PRODUK  = <?= json_encode($oldProduk, $jsonFlags) ?>;

    var listLayanan = document.getElementById('listLayanan');
    var listProduk  = document.getElementById('listProduk');
    var seqL = 0, seqP = 0;

    function rupiah(n) { return 'Rp ' + Math.round(n).toLocaleString('id-ID'); }
    function esc(s) { return String(s).replace(/[&<>"']/g, function (c) { return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]; }); }
    function cariLayanan(id) { return LAYANAN.find(function (l) { return l.id === parseInt(id, 10); }); }
    function cariProduk(id) { return PRODUK.find(function (p) { return p.id === parseInt(id, 10); }); }
    function num(el) { return parseFloat(el && el.value) || 0; }

    function durasiTeks(m) {
        if (m < 60) return m + ' mnt';
        if (m < 1440) return Math.floor(m / 60) + ' jam' + (m % 60 ? ' ' + (m % 60) + ' mnt' : '');
        var h = Math.floor(m / 1440), j = Math.floor((m % 1440) / 60);
        return h + ' hari' + (j ? ' ' + j + ' jam' : '');
    }

    // ---------- Baris layanan ----------
    function tambahLayanan(nilaiLama) {
        var i = ++seqL;
        var row = document.createElement('div');
        row.className = 'border rounded-3 p-3 mb-3 row-layanan';
        row.dataset.i = i;
        var opts = '<option value="">-- Pilih layanan --</option>' + LAYANAN.map(function (l) {
            return '<option value="' + l.id + '">' + esc(l.nama) + ' (' + rupiah(l.harga) + '/' + esc(l.satuan) + ')</option>';
        }).join('');
        row.innerHTML =
            '<div class="d-flex gap-2 mb-2">' +
              '<select name="layanan[' + i + '][id_layanan]" class="form-select form-select-sm sel-layanan" required>' + opts + '</select>' +
              '<button type="button" class="btn btn-sm btn-outline-danger btn-hapus" title="Hapus"><i class="bi bi-trash"></i></button>' +
            '</div>' +
            '<div class="isi-layanan"></div>';
        listLayanan.appendChild(row);
        row.querySelector('.sel-layanan').addEventListener('change', function () { renderIsi(row); hitungSemua(); });
        row.querySelector('.btn-hapus').addEventListener('click', function () { row.remove(); hitungSemua(); });

        if (nilaiLama && nilaiLama.id_layanan) {
            row.querySelector('.sel-layanan').value = nilaiLama.id_layanan;
            renderIsi(row, nilaiLama);
        }
        hitungSemua();
    }

    function renderIsi(row, lama) {
        var i = row.dataset.i;
        var l = cariLayanan(row.querySelector('.sel-layanan').value);
        var box = row.querySelector('.isi-layanan');
        lama = lama || {};
        if (!l) { box.innerHTML = ''; return; }

        var h = '<div class="row g-2">';
        h += '<div class="col-12"><input type="text" name="layanan[' + i + '][judul_pekerjaan]" class="form-control form-control-sm" placeholder="Judul pekerjaan (mis. Skripsi Bab 1-3)" value="' + esc(lama.judul_pekerjaan || '') + '"></div>';
        if (l.dimensi) {
            h += '<div class="col-4"><label class="form-label small mb-0">Panjang (cm)</label><input type="number" min="1" step="any" name="layanan[' + i + '][panjang_cm]" class="form-control form-control-sm in-hitung in-p" value="' + esc(lama.panjang_cm || '') + '" required></div>';
            h += '<div class="col-4"><label class="form-label small mb-0">Lebar (cm)</label><input type="number" min="1" step="any" name="layanan[' + i + '][lebar_cm]" class="form-control form-control-sm in-hitung in-l" value="' + esc(lama.lebar_cm || '') + '" required></div>';
            h += '<div class="col-4"><label class="form-label small mb-0">Jumlah</label><input type="number" min="1" name="layanan[' + i + '][jumlah_salinan]" class="form-control form-control-sm in-hitung in-s" value="' + esc(lama.jumlah_salinan || 1) + '" required></div>';
        } else if (l.file) {
            h += '<div class="col-6"><label class="form-label small mb-0">Jumlah halaman</label><input type="number" min="1" name="layanan[' + i + '][jumlah_halaman]" class="form-control form-control-sm in-hitung in-h" value="' + esc(lama.jumlah_halaman || 1) + '" required></div>';
            h += '<div class="col-6"><label class="form-label small mb-0">' + (l.satuan === 'jilid' ? 'Jumlah jilid' : 'Jumlah salinan') + '</label><input type="number" min="1" name="layanan[' + i + '][jumlah_salinan]" class="form-control form-control-sm in-hitung in-s" value="' + esc(lama.jumlah_salinan || 1) + '" required></div>';
        } else {
            h += '<div class="col-6"><label class="form-label small mb-0">Jumlah (' + esc(l.satuan) + ')</label><input type="number" min="1" name="layanan[' + i + '][jumlah_salinan]" class="form-control form-control-sm in-hitung in-s" value="' + esc(lama.jumlah_salinan || 1) + '" required></div>';
        }

        // Opsi dikelompokkan per grup
        var grup = {};
        l.opsi.forEach(function (o) { (grup[o.grup] = grup[o.grup] || []).push(o); });
        var lamaOpsi = (lama.opsi || []).map(String);
        Object.keys(grup).forEach(function (g) {
            var wajib = grup[g].some(function (o) { return o.wajib; });
            h += '<div class="col-6"><label class="form-label small mb-0">' + esc(g) + (wajib ? ' <span class="text-danger">*</span>' : '') + '</label>' +
                 '<select name="layanan[' + i + '][opsi][]" class="form-select form-select-sm in-hitung in-opsi"' + (wajib ? ' required' : '') + '>' +
                 '<option value="">' + (wajib ? '-- pilih --' : 'Tanpa ' + esc(g)) + '</option>' +
                 grup[g].map(function (o) {
                    var sel = lamaOpsi.indexOf(String(o.id)) >= 0 ? ' selected' : '';
                    return '<option value="' + o.id + '" data-tipe="' + esc(o.tipe) + '" data-harga="' + o.harga + '"' + sel + '>' + esc(o.nama) + ' (+' + rupiah(o.harga) + (o.tipe === 'PER_UNIT' ? '/unit' : '') + ')</option>';
                 }).join('') +
                 '</select></div>';
        });

        h += '<div class="col-12"><input type="text" name="layanan[' + i + '][catatan_pekerjaan]" class="form-control form-control-sm" placeholder="Catatan pekerjaan (opsional)" value="' + esc(lama.catatan_pekerjaan || '') + '"></div>';
        h += '</div>';
        h += '<div class="d-flex justify-content-between small mt-2"><span class="text-muted">Estimasi: ' + durasiTeks(l.durasi) + '</span><strong class="sub-layanan">Rp 0</strong></div>';
        box.innerHTML = h;
        box.querySelectorAll('.in-hitung').forEach(function (el) {
            el.addEventListener('input', hitungSemua);
            el.addEventListener('change', hitungSemua);
        });
    }

    function hitungLayanan(row) {
        var l = cariLayanan(row.querySelector('.sel-layanan').value);
        if (!l) return 0;
        var salinan = Math.max(1, parseInt(num(row.querySelector('.in-s'))) || 1);
        var hal = row.querySelector('.in-h') ? Math.max(1, parseInt(num(row.querySelector('.in-h'))) || 1) : 1;
        var base, kuant;
        if (l.dimensi) {
            var luas = Math.round((num(row.querySelector('.in-p')) * num(row.querySelector('.in-l')) / 10000) * 100) / 100;
            kuant = luas * salinan;
            base = l.harga * kuant;
        } else if (l.satuan === 'jilid') {
            kuant = salinan;
            base = salinan * (l.harga + hal * HARGA_PRINT);
        } else {
            kuant = hal * salinan;
            base = l.harga * kuant;
        }
        var opsi = 0;
        row.querySelectorAll('.in-opsi').forEach(function (s) {
            var o = s.options[s.selectedIndex];
            if (o && o.value) {
                var h = parseFloat(o.dataset.harga) || 0;
                opsi += o.dataset.tipe === 'PER_UNIT' ? h * kuant : h * salinan;
            }
        });
        return Math.round(base + opsi);
    }

    // ---------- Baris produk ----------
    function tambahProduk(nilaiLama) {
        var i = ++seqP;
        var row = document.createElement('div');
        row.className = 'border rounded-3 p-3 mb-2 row-produk';
        var opts = '<option value="">-- Pilih produk --</option>' + PRODUK.map(function (p) {
            return '<option value="' + p.id + '">' + esc(p.nama) + ' (' + rupiah(p.harga) + '/' + esc(p.satuan) + ', stok ' + p.stok + ')</option>';
        }).join('');
        row.innerHTML =
            '<div class="row g-2 align-items-center">' +
              '<div class="col-7"><select name="produk[' + i + '][id_produk]" class="form-select form-select-sm sel-produk" required>' + opts + '</select></div>' +
              '<div class="col-3"><input type="number" min="1" name="produk[' + i + '][jumlah]" class="form-control form-control-sm in-jml" value="' + esc((nilaiLama && nilaiLama.jumlah) || 1) + '" required></div>' +
              '<div class="col-2 text-end"><button type="button" class="btn btn-sm btn-outline-danger btn-hapus"><i class="bi bi-trash"></i></button></div>' +
              '<div class="col-12 d-flex justify-content-between small"><span class="text-muted info-stok"></span><strong class="sub-produk">Rp 0</strong></div>' +
            '</div>';
        listProduk.appendChild(row);
        row.querySelector('.sel-produk').addEventListener('change', hitungSemua);
        row.querySelector('.in-jml').addEventListener('input', hitungSemua);
        row.querySelector('.btn-hapus').addEventListener('click', function () { row.remove(); hitungSemua(); });
        if (nilaiLama && nilaiLama.id_produk) row.querySelector('.sel-produk').value = nilaiLama.id_produk;
        hitungSemua();
    }

    // ---------- Perhitungan total ----------
    function hitungSemua() {
        var totalL = 0, totalP = 0, durasi = 0;

        document.querySelectorAll('.row-layanan').forEach(function (row) {
            var sub = hitungLayanan(row);
            totalL += sub;
            var el = row.querySelector('.sub-layanan');
            if (el) el.textContent = rupiah(sub);
            var l = cariLayanan(row.querySelector('.sel-layanan').value);
            if (l) durasi += l.durasi;
        });

        document.querySelectorAll('.row-produk').forEach(function (row) {
            var p = cariProduk(row.querySelector('.sel-produk').value);
            var jml = Math.max(0, parseInt(row.querySelector('.in-jml').value) || 0);
            var sub = p ? p.harga * jml : 0;
            totalP += sub;
            row.querySelector('.sub-produk').textContent = rupiah(sub);
            row.querySelector('.info-stok').textContent = p ? (jml > p.stok ? 'Melebihi stok (' + p.stok + ')!' : 'Stok tersedia: ' + p.stok) : '';
        });

        var total = totalL + totalP;
        document.getElementById('sumLayanan').textContent = rupiah(totalL);
        document.getElementById('sumProduk').textContent = rupiah(totalP);
        document.getElementById('sumTotal').textContent = rupiah(total);
        document.getElementById('kosongLayanan').style.display = document.querySelectorAll('.row-layanan').length ? 'none' : '';
        document.getElementById('kosongProduk').style.display = document.querySelectorAll('.row-produk').length ? 'none' : '';

        // Jalur antrean (pratinjau)
        var info = document.getElementById('infoJalur');
        if (durasi > 0) {
            var besar = durasi > BATAS_BESAR;
            var b = document.getElementById('badgeJalur');
            b.className = 'badge ' + (besar ? 'bg-danger-subtle text-danger' : 'bg-success-subtle text-success');
            b.textContent = besar ? 'Antrean Besar' : 'Antrean Reguler';
            document.getElementById('teksJalur').textContent = 'estimasi ' + durasiTeks(durasi) + (besar ? ' (siap beberapa hari lagi)' : ' (siap hari ini)');
            info.style.display = '';
        } else {
            info.style.display = 'none';
        }

        // Kembalian + tombol uang cepat
        var tunai = document.getElementById('m_TUNAI').checked;
        document.getElementById('blokTunai').style.display = tunai ? '' : 'none';
        var uang = parseFloat(document.getElementById('uangDiterima').value) || 0;
        var kembali = uang - total;
        var kel = document.getElementById('kembalian');
        kel.textContent = rupiah(Math.max(0, kembali));
        kel.className = kembali < 0 && uang > 0 ? 'text-danger' : '';
        document.getElementById('uangDiterima').required = tunai;

        var cepat = document.getElementById('uangCepat');
        cepat.innerHTML = '';
        if (tunai && total > 0) {
            var pilihan = [total];
            [5000, 10000, 20000, 50000, 100000].forEach(function (n) {
                var v = Math.ceil(total / n) * n;
                if (pilihan.indexOf(v) < 0) pilihan.push(v);
            });
            pilihan.slice(0, 4).forEach(function (v) {
                var bt = document.createElement('button');
                bt.type = 'button';
                bt.className = 'btn btn-sm btn-outline-secondary';
                bt.textContent = v === total ? 'Uang pas' : rupiah(v);
                bt.addEventListener('click', function () { document.getElementById('uangDiterima').value = v; hitungSemua(); });
                cepat.appendChild(bt);
            });
        }
    }

    document.getElementById('btnTambahLayanan').addEventListener('click', function () { tambahLayanan(); });
    document.getElementById('btnTambahProduk').addEventListener('click', function () { tambahProduk(); });
    document.querySelectorAll('input[name="metode"]').forEach(function (r) { r.addEventListener('change', hitungSemua); });
    document.getElementById('uangDiterima').addEventListener('input', hitungSemua);

    document.getElementById('formKasir').addEventListener('submit', function (e) {
        if (!document.querySelectorAll('.row-layanan').length && !document.querySelectorAll('.row-produk').length) {
            e.preventDefault();
            alert('Tambahkan minimal satu layanan atau produk.');
        }
    });

    // Pulihkan isian bila validasi server gagal
    OLD_LAYANAN.forEach(function (l) { tambahLayanan(l); });
    OLD_PRODUK.forEach(function (p) { tambahProduk(p); });
    if (!OLD_LAYANAN.length && !OLD_PRODUK.length) tambahLayanan();
    hitungSemua();
})();
</script>
<?= $this->endSection() ?>
