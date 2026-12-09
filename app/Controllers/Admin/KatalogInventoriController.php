<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\PricingService;

class KatalogInventoriController extends BaseController
{
    public function layanan()
    {
        $db = \Config\Database::connect();

        $kategoriList = $db->table('kategori_layanan')->orderBy('id_kategori_layanan', 'ASC')->get()->getResultArray();
        $layananList  = $db->table('layanan l')
            ->select('l.*, kl.nama_kategori')
            ->join('kategori_layanan kl', 'kl.id_kategori_layanan = l.id_kategori_layanan', 'left')
            ->orderBy('l.id_layanan', 'ASC')
            ->get()
            ->getResultArray();

        // Hitung harga dasar dari logika program (PricingService), bukan dari DB
        foreach ($layananList as &$l) {
            $l['harga_program'] = PricingService::getHargaDasarLayanan((string) $l['kode_layanan'], (float) $l['harga_dasar']);
        }
        unset($l);

        $opsiList = $db->table('opsi_layanan o')
            ->select('o.*, l.nama_layanan, l.kode_layanan')
            ->join('layanan l', 'l.id_layanan = o.id_layanan', 'left')
            ->orderBy('o.id_layanan', 'ASC')
            ->orderBy('o.id_opsi', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($opsiList as &$o) {
            $o['harga_program'] = PricingService::resolveHargaOpsi(
                (string) ($o['kode_layanan'] ?? ''),
                (string) ($o['grup_opsi'] ?? ''),
                (string) ($o['nama_opsi'] ?? ''),
                '4R',
                (float) $o['harga_tambahan']
            );
        }
        unset($o);

        $bahanResep = $db->table('layanan_bahan lb')
            ->select('lb.*, l.nama_layanan, b.nama_bahan, b.satuan')
            ->join('layanan l', 'l.id_layanan = lb.id_layanan', 'left')
            ->join('bahan_baku b', 'b.id_bahan = lb.id_bahan', 'left')
            ->get()
            ->getResultArray();

        return view('admin/layanan', [
            'title'        => 'Layanan & Opsi',
            'activeMenu'   => 'layanan',
            'kategoriList' => $kategoriList,
            'layananList'  => $layananList,
            'opsiList'     => $opsiList,
            'bahanResep'   => $bahanResep,
            'pricingRules' => PricingService::getCatalogPricingRules(),
        ]);
    }

    public function storeLayanan()
    {
        $db = \Config\Database::connect();

        $kode = strtoupper(trim((string) $this->request->getPost('kode_layanan')));
        $nama = trim((string) $this->request->getPost('nama_layanan'));
        if ($kode === '' || $nama === '') {
            return redirect()->back()->with('error', 'Kode dan nama layanan wajib diisi.');
        }

        // Upload gambar contoh opsional
        $gambarContoh = null;
        $file         = $this->request->getFile('gambar_contoh');
        if ($file && $file->isValid() && ! $file->hasMoved()) {
            $ext = strtolower($file->getClientExtension());
            if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                return redirect()->back()->with('error', 'Gambar contoh harus berformat JPG, PNG, atau WEBP.');
            }
            $dir = FCPATH . 'uploads/layanan';
            if (! is_dir($dir)) {
                mkdir($dir, 0775, true);
            }
            $newName = 'layanan_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.' . $ext;
            $file->move($dir, $newName);
            $gambarContoh = 'uploads/layanan/' . $newName;
        }

        $hargaProgram = PricingService::getHargaDasarLayanan($kode, (float) $this->request->getPost('harga_dasar'));

        $db->table('layanan')->insert([
            'kode_layanan'          => $kode,
            'nama_layanan'          => $nama,
            'deskripsi'             => trim((string) $this->request->getPost('deskripsi')) ?: null,
            'id_kategori_layanan'   => (int) $this->request->getPost('id_kategori_layanan'),
            'harga_dasar'           => $hargaProgram,
            'satuan_hitung'         => trim((string) $this->request->getPost('satuan_hitung')) ?: 'lembar',
            'estimasi_durasi_menit' => max(1, (int) $this->request->getPost('estimasi_durasi_menit')),
            'butuh_file'            => $this->request->getPost('butuh_file') ? 1 : 0,
            'butuh_dimensi'         => $this->request->getPost('butuh_dimensi') ? 1 : 0,
            'gambar_contoh'         => $gambarContoh,
            'status_aktif'          => 1,
        ]);

        return redirect()->to('/admin/layanan')->with('success', 'Layanan baru berhasil ditambahkan.');
    }

    public function storeOpsi()
    {
        $db        = \Config\Database::connect();
        $idLayanan = (int) $this->request->getPost('id_layanan');
        $grupOpsi  = trim((string) $this->request->getPost('grup_opsi'));
        $namaOpsi  = trim((string) $this->request->getPost('nama_opsi'));
        $tipeHarga = $this->request->getPost('tipe_harga') === 'PER_UNIT' ? 'PER_UNIT' : 'TETAP';

        if ($idLayanan < 1 || $grupOpsi === '' || $namaOpsi === '') {
            return redirect()->back()->with('error', 'Layanan, grup opsi, dan nama opsi wajib diisi.');
        }

        $layanan = $db->table('layanan')->where('id_layanan', $idLayanan)->get()->getRowArray();
        $harga   = PricingService::resolveHargaOpsi(
            (string) ($layanan['kode_layanan'] ?? ''),
            $grupOpsi,
            $namaOpsi,
            '4R',
            (float) $this->request->getPost('harga_tambahan')
        );

        $db->table('opsi_layanan')->insert([
            'id_layanan'     => $idLayanan,
            'grup_opsi'      => $grupOpsi,
            'nama_opsi'      => $namaOpsi,
            'harga_tambahan' => $harga,
            'tipe_harga'     => $tipeHarga,
            'wajib_dipilih'  => $this->request->getPost('wajib_dipilih') ? 1 : 0,
            'status_aktif'   => 1,
        ]);

        return redirect()->to('/admin/layanan')->with('success', 'Opsi layanan baru berhasil ditambahkan.');
    }

    // =========================================================================
    // TEMPLATE DESAIN (Upload dari Admin -> Tampil di Pelanggan)
    // =========================================================================

    public function template()
    {
        $db = \Config\Database::connect();

        $kategoriList = $db->table('kategori_layanan')->where('status_aktif', 1)->orderBy('id_kategori_layanan', 'ASC')->get()->getResultArray();
        $layananList  = $db->table('layanan')->where('status_aktif', 1)->orderBy('id_layanan', 'ASC')->get()->getResultArray();

        $filterKat = (int) $this->request->getGet('kategori');
        $builder   = $db->table('template_desain t')
            ->select('t.*, kl.nama_kategori, l.nama_layanan, l.kode_layanan, a.nama_lengkap AS nama_admin')
            ->join('kategori_layanan kl', 'kl.id_kategori_layanan = t.id_kategori_layanan', 'left')
            ->join('layanan l', 'l.id_layanan = t.id_layanan', 'left')
            ->join('admin a', 'a.id_admin = t.id_admin', 'left');

        if ($filterKat > 0) {
            $builder->where('t.id_kategori_layanan', $filterKat);
        }

        $templateList = $builder->orderBy('t.dibuat_pada', 'DESC')->orderBy('t.id_template', 'DESC')->get()->getResultArray();

        return view('admin/template', [
            'title'        => 'Template Desain',
            'activeMenu'   => 'template',
            'templateList' => $templateList,
            'kategoriList' => $kategoriList,
            'layananList'  => $layananList,
            'filterKat'    => $filterKat,
        ]);
    }

    public function storeTemplate()
    {
        $db          = \Config\Database::connect();
        $nama        = trim((string) $this->request->getPost('nama_template'));
        $kode        = strtoupper(trim((string) $this->request->getPost('kode_template')));
        $idKategori  = (int) $this->request->getPost('id_kategori_layanan');
        $idLayanan   = (int) $this->request->getPost('id_layanan');
        $deskripsi   = trim((string) $this->request->getPost('deskripsi'));

        if ($nama === '' || $idKategori < 1) {
            return redirect()->back()->withInput()->with('error', 'Nama template dan kategori layanan wajib diisi.');
        }

        $file = $this->request->getFile('gambar_template');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->back()->withInput()->with('error', 'File gambar template wajib diunggah.');
        }

        $ext = strtolower($file->getClientExtension());
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return redirect()->back()->withInput()->with('error', 'Format gambar harus JPG, PNG, atau WEBP.');
        }
        if ($file->getSize() > 5 * 1024 * 1024) {
            return redirect()->back()->withInput()->with('error', 'Ukuran gambar maksimal 5 MB.');
        }

        $dir = FCPATH . 'uploads/template';
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $newName = 'tpl_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $file->move($dir, $newName);

        if ($kode === '') {
            $kode = 'TPL-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        }

        $db->table('template_desain')->insert([
            'kode_template'       => mb_substr($kode, 0, 30),
            'nama_template'       => mb_substr($nama, 0, 120),
            'id_kategori_layanan' => $idKategori,
            'id_layanan'          => $idLayanan > 0 ? $idLayanan : null,
            'deskripsi'           => $deskripsi !== '' ? $deskripsi : null,
            'file_gambar'         => 'uploads/template/' . $newName,
            'status_aktif'        => 1,
            'id_admin'            => session()->get('id_admin'),
            'dibuat_pada'         => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('/admin/template')->with('success', 'Template "' . $nama . '" berhasil diunggah dan langsung tampil di halaman pelanggan.');
    }

    public function toggleTemplate($id)
    {
        $db  = \Config\Database::connect();
        $tpl = $db->table('template_desain')->where('id_template', (int) $id)->get()->getRowArray();

        if ($tpl) {
            $statusBaru = (int) $tpl['status_aktif'] === 1 ? 0 : 1;
            $db->table('template_desain')->where('id_template', (int) $id)->update(['status_aktif' => $statusBaru]);
        }

        return redirect()->to('/admin/template')->with('success', 'Status tampilan template berhasil diperbarui.');
    }

    public function deleteTemplate($id)
    {
        $db  = \Config\Database::connect();
        $tpl = $db->table('template_desain')->where('id_template', (int) $id)->get()->getRowArray();

        if ($tpl) {
            if (! empty($tpl['file_gambar'])) {
                $fullPath = FCPATH . ltrim((string) $tpl['file_gambar'], '/');
                if (is_file($fullPath)) {
                    @unlink($fullPath);
                }
            }
            $db->table('template_desain')->where('id_template', (int) $id)->delete();
        }

        return redirect()->to('/admin/template')->with('success', 'Template berhasil dihapus.');
    }

    public function promo()
    {
        $db = \Config\Database::connect();

        $promoList = $db->table('promo pr')
            ->select('pr.*, kl.nama_kategori')
            ->join('kategori_layanan kl', 'kl.id_kategori_layanan = pr.id_kategori_layanan', 'left')
            ->orderBy('pr.id_promo', 'DESC')
            ->get()
            ->getResultArray();

        $kategoriList = $db->table('kategori_layanan')
            ->where('status_aktif', 1)
            ->orderBy('nama_kategori', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/promo', [
            'title'        => 'Promo',
            'activeMenu'   => 'promo',
            'promoList'    => $promoList,
            'kategoriList' => $kategoriList,
        ]);
    }

    public function storePromo()
    {
        $db = \Config\Database::connect();

        $kodePromo = strtoupper(trim((string) $this->request->getPost('kode_promo')));
        $namaPromo = trim((string) $this->request->getPost('nama_promo'));
        $idKat     = $this->request->getPost('id_kategori_layanan');
        $jenis     = $this->request->getPost('jenis_diskon') === 'NOMINAL' ? 'NOMINAL' : 'PERSEN';
        $nilai     = (float) $this->request->getPost('nilai_diskon');

        $maksDiskon     = preg_replace('/[^\d.]/', '', (string) $this->request->getPost('maks_diskon'));
        $minimalBelanja = preg_replace('/[^\d.]/', '', (string) $this->request->getPost('minimal_belanja'));

        $tglMulai   = $this->parseTanggalPromo((string) $this->request->getPost('berlaku_dari'), '00:00:00');
        $tglSelesai = $this->parseTanggalPromo((string) $this->request->getPost('berlaku_sampai'), '23:59:59');
        $kuota      = max(1, (int) $this->request->getPost('kuota'));

        $db->table('promo')->insert([
            'kode_promo'          => $kodePromo,
            'nama_promo'          => $namaPromo,
            'id_kategori_layanan' => ! empty($idKat) ? (int) $idKat : null,
            'jenis_diskon'        => $jenis,
            'nilai_diskon'        => $nilai,
            'maks_diskon'         => $maksDiskon !== '' ? (float) $maksDiskon : null,
            'minimal_belanja'     => $minimalBelanja !== '' ? (float) $minimalBelanja : 0.00,
            'berlaku_dari'        => $tglMulai,
            'berlaku_sampai'      => $tglSelesai,
            'kuota'               => $kuota,
            'jumlah_terpakai'     => 0,
            'status_aktif'        => 1,
        ]);

        return redirect()->to('/admin/promo')->with('success', 'Promo baru berhasil disimpan.');
    }

    public function togglePromo($id)
    {
        $db    = \Config\Database::connect();
        $promo = $db->table('promo')->where('id_promo', (int) $id)->get()->getRowArray();

        if ($promo) {
            $statusBaru = (int) $promo['status_aktif'] === 1 ? 0 : 1;
            $db->table('promo')->where('id_promo', (int) $id)->update(['status_aktif' => $statusBaru]);
        }

        return redirect()->to('/admin/promo')->with('success', 'Status promo berhasil diperbarui.');
    }

    private function parseTanggalPromo(string $input, string $jamDefault): string
    {
        $input = trim($input);
        if ($input === '') {
            return date('Y-m-d') . ' ' . $jamDefault;
        }

        $ts = strtotime($input);
        if ($ts !== false) {
            return date('Y-m-d', $ts) . ' ' . $jamDefault;
        }

        return date('Y-m-d') . ' ' . $jamDefault;
    }

    public function inventori()
    {
        $db = \Config\Database::connect();

        // Stok bahan + akumulasi pemakaian berdasarkan label (produksi / terjual)
        $bahanList = $db->table('bahan_baku b')
            ->select("b.*,
                COALESCE(SUM(CASE WHEN m.jenis_mutasi = 'KURANG' AND m.tujuan = 'PRODUKSI' THEN m.jumlah END), 0) AS total_produksi,
                COALESCE(SUM(CASE WHEN m.jenis_mutasi = 'KURANG' AND m.tujuan = 'TERJUAL' THEN m.jumlah END), 0) AS total_terjual", false)
            ->join('mutasi_stok m', 'm.id_bahan = b.id_bahan', 'left')
            ->groupBy('b.id_bahan')
            ->orderBy('b.kode_bahan', 'ASC')
            ->get()
            ->getResultArray();

        $produkList = $db->table('produk p')
            ->select('p.*, kp.nama_kategori')
            ->join('kategori_produk kp', 'kp.id_kategori_produk = p.id_kategori_produk', 'left')
            ->orderBy('p.sku', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($produkList as &$pr) {
            $pr['harga_program'] = PricingService::getHargaProduk((string) $pr['sku'], (float) $pr['harga_jual']);
        }
        unset($pr);

        $kategoriProdukList = $db->table('kategori_produk')->orderBy('nama_kategori', 'ASC')->get()->getResultArray();

        $filterTujuan = (string) $this->request->getGet('tujuan');
        $mutasiQuery  = $db->table('mutasi_stok m')
            ->select('m.*, b.nama_bahan, b.satuan as satuan_bahan, pr.nama_produk, pr.satuan as satuan_produk, a.nama_lengkap as nama_admin')
            ->join('bahan_baku b', 'b.id_bahan = m.id_bahan', 'left')
            ->join('produk pr', 'pr.id_produk = m.id_produk', 'left')
            ->join('admin a', 'a.id_admin = m.id_admin', 'left');
        if (in_array($filterTujuan, ['PRODUKSI', 'TERJUAL'], true)) {
            $mutasiQuery->where('m.tujuan', $filterTujuan);
        } else {
            $filterTujuan = '';
        }
        $mutasiList = $mutasiQuery->orderBy('m.waktu_mutasi', 'DESC')->limit(30)->get()->getResultArray();

        return view('admin/inventori', [
            'title'              => 'Bahan & Produk',
            'activeMenu'         => 'inventori',
            'bahanList'          => $bahanList,
            'produkList'         => $produkList,
            'kategoriProdukList' => $kategoriProdukList,
            'mutasiList'         => $mutasiList,
            'filterTujuan'       => $filterTujuan,
        ]);
    }

    /**
     * Mencatat pengurangan stok bahan baku beserta labelnya:
     *  - PRODUKSI : bahan dipakai untuk mencetak/memproduksi pesanan
     *  - TERJUAL  : bahan dijual langsung ke pelanggan (mis. beli kertas saja)
     */
    public function catatPemakaianBahan()
    {
        $idBahan = (int) $this->request->getPost('id_bahan');
        $jumlah  = (int) $this->request->getPost('jumlah');
        $tujuan  = (string) $this->request->getPost('tujuan');

        if (! in_array($tujuan, ['PRODUKSI', 'TERJUAL'], true)) {
            return redirect()->back()->withInput()->with('error', 'Pilih tujuan: Produksi atau Terjual.');
        }
        if ($jumlah < 1) {
            return redirect()->back()->withInput()->with('error', 'Jumlah harus minimal 1.');
        }

        $db    = \Config\Database::connect();
        $bahan = $db->table('bahan_baku')->where('id_bahan', $idBahan)->get()->getRowArray();
        if (! $bahan) {
            return redirect()->back()->withInput()->with('error', 'Bahan baku tidak ditemukan.');
        }

        $sebelum = (int) $bahan['stok'];
        if ($jumlah > $sebelum) {
            return redirect()->back()->withInput()->with('error', 'Stok ' . $bahan['nama_bahan'] . ' tidak cukup (tersisa ' . $sebelum . ' ' . $bahan['satuan'] . ').');
        }

        $hargaJual   = null;
        $namaPembeli = null;
        if ($tujuan === 'TERJUAL') {
            $hargaJual = (float) $this->request->getPost('harga_jual_satuan');
            if ($hargaJual <= 0) {
                return redirect()->back()->withInput()->with('error', 'Harga jual per satuan wajib diisi untuk bahan yang terjual.');
            }
            $namaPembeli = trim((string) $this->request->getPost('nama_pembeli')) ?: 'Pelanggan umum';
        }

        $sesudah    = $sebelum - $jumlah;
        $keterangan = trim((string) $this->request->getPost('keterangan'));
        if ($keterangan === '') {
            $keterangan = $tujuan === 'PRODUKSI' ? 'Dipakai untuk produksi' : 'Dijual langsung ke pelanggan';
        }

        $db->transStart();
        $db->table('bahan_baku')->where('id_bahan', $idBahan)->update(['stok' => $sesudah]);
        $db->table('mutasi_stok')->insert([
            'id_admin'          => session()->get('id_admin'),
            'id_bahan'          => $idBahan,
            'jumlah'            => $jumlah,
            'jenis_mutasi'      => 'KURANG',
            'stok_sebelum'      => $sebelum,
            'stok_sesudah'      => $sesudah,
            'waktu_mutasi'      => date('Y-m-d H:i:s'),
            'keterangan'        => $keterangan,
            'tujuan'            => $tujuan,
            'harga_jual_satuan' => $hargaJual,
            'nama_pembeli'      => $namaPembeli,
        ]);
        $db->transComplete();

        if (! $db->transStatus()) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan pemakaian bahan.');
        }

        $pesan = $tujuan === 'PRODUKSI'
            ? $jumlah . ' ' . $bahan['satuan'] . ' ' . $bahan['nama_bahan'] . ' dicatat sebagai PRODUKSI.'
            : $jumlah . ' ' . $bahan['satuan'] . ' ' . $bahan['nama_bahan'] . ' dicatat TERJUAL (Rp ' . number_format($jumlah * $hargaJual, 0, ',', '.') . ').';

        return redirect()->to('/admin/inventori')->with('success', $pesan);
    }

    public function storeBahan()
    {
        $db = \Config\Database::connect();
        $db->table('bahan_baku')->insert([
            'kode_bahan'          => strtoupper(trim((string) $this->request->getPost('kode_bahan'))),
            'nama_bahan'          => trim((string) $this->request->getPost('nama_bahan')),
            'jenis_bahan'         => trim((string) $this->request->getPost('jenis_bahan')),
            'stok'                => (int) $this->request->getPost('stok'),
            'stok_minimum'        => (int) $this->request->getPost('stok_minimum'),
            'satuan'              => trim((string) $this->request->getPost('satuan')),
            'harga_beli_terakhir' => (float) $this->request->getPost('harga_beli_terakhir'),
            'status_aktif'        => 1,
        ]);

        return redirect()->to('/admin/inventori')->with('success', 'Bahan baku baru berhasil ditambahkan.');
    }

    public function storeProduk()
    {
        $db  = \Config\Database::connect();
        $sku = strtoupper(trim((string) $this->request->getPost('sku')));
        $nama = trim((string) $this->request->getPost('nama_produk'));
        if ($sku === '' || $nama === '') {
            return redirect()->back()->with('error', 'SKU dan nama produk wajib diisi.');
        }

        $hargaProgram = PricingService::getHargaProduk($sku, (float) $this->request->getPost('harga_jual'));

        $db->table('produk')->insert([
            'sku'                => $sku,
            'nama_produk'        => $nama,
            'id_kategori_produk' => (int) $this->request->getPost('id_kategori_produk'),
            'harga_beli'         => (float) $this->request->getPost('harga_beli'),
            'harga_jual'         => $hargaProgram,
            'stok'               => max(0, (int) $this->request->getPost('stok')),
            'stok_minimum'       => max(0, (int) $this->request->getPost('stok_minimum')),
            'satuan'             => trim((string) $this->request->getPost('satuan')) ?: 'pcs',
            'status_aktif'       => 1,
        ]);

        return redirect()->to('/admin/inventori')->with('success', 'Produk ATK/Bingkai baru berhasil ditambahkan.');
    }

    public function penyesuaianStok()
    {
        $tipeItem   = strtoupper((string) $this->request->getPost('tipe_item'));
        $idBahan    = (int) $this->request->getPost('id_bahan');
        $idProduk   = (int) $this->request->getPost('id_produk');
        $stokBaru   = max(0, (int) $this->request->getPost('stok_baru'));
        $keterangan = trim((string) $this->request->getPost('keterangan')) ?: 'Stok opname';

        $db = \Config\Database::connect();

        if ($tipeItem === 'PRODUK' || $idProduk > 0) {
            $produk = $db->table('produk')->where('id_produk', $idProduk)->get()->getRowArray();
            if ($produk) {
                $sebelum = (int) $produk['stok'];
                $selisih = abs($stokBaru - $sebelum);

                $db->table('produk')->where('id_produk', $idProduk)->update(['stok' => $stokBaru]);
                $db->table('mutasi_stok')->insert([
                    'id_admin'     => session()->get('id_admin'),
                    'id_produk'    => $idProduk,
                    'jumlah'       => $selisih,
                    'jenis_mutasi' => 'KOREKSI',
                    'stok_sebelum' => $sebelum,
                    'stok_sesudah' => $stokBaru,
                    'waktu_mutasi' => date('Y-m-d H:i:s'),
                    'keterangan'   => $keterangan,
                    'tujuan'       => 'KOREKSI',
                ]);
            }
        } else {
            $bahan = $db->table('bahan_baku')->where('id_bahan', $idBahan)->get()->getRowArray();
            if ($bahan) {
                $sebelum = (int) $bahan['stok'];
                $selisih = abs($stokBaru - $sebelum);

                $db->table('bahan_baku')->where('id_bahan', $idBahan)->update(['stok' => $stokBaru]);
                $db->table('mutasi_stok')->insert([
                    'id_admin'     => session()->get('id_admin'),
                    'id_bahan'     => $idBahan,
                    'jumlah'       => $selisih,
                    'jenis_mutasi' => 'KOREKSI',
                    'stok_sebelum' => $sebelum,
                    'stok_sesudah' => $stokBaru,
                    'waktu_mutasi' => date('Y-m-d H:i:s'),
                    'keterangan'   => $keterangan,
                    'tujuan'       => 'KOREKSI',
                ]);
            }
        }

        return redirect()->to('/admin/inventori')->with('success', 'Penyesuaian stok (mutasi_stok) berhasil dicatat.');
    }

    public function pembelian()
    {
        $db = \Config\Database::connect();

        $tab      = $this->request->getGet('tab') === 'pemasok' ? 'pemasok' : 'pembelian';
        $idFaktur = (int) $this->request->getGet('faktur');

        $pembelianRows = $db->table('pembelian pb')
            ->select('pb.*, pm.nama_pemasok, ad.nama_lengkap as nama_admin, COUNT(dp.id_detail_pembelian) as jumlah_item')
            ->join('pemasok pm', 'pm.id_pemasok = pb.id_pemasok', 'left')
            ->join('admin ad', 'ad.id_admin = pb.id_admin', 'left')
            ->join('detail_pembelian dp', 'dp.id_pembelian = pb.id_pembelian', 'left')
            ->groupBy('pb.id_pembelian')
            ->orderBy('pb.tanggal_pembelian', 'DESC')
            ->orderBy('pb.id_pembelian', 'DESC')
            ->get()
            ->getResultArray();

        $fakturAktif = null;
        if (! empty($pembelianRows)) {
            if ($idFaktur > 0) {
                foreach ($pembelianRows as $row) {
                    if ((int) $row['id_pembelian'] === $idFaktur) {
                        $fakturAktif = $row;
                        break;
                    }
                }
            }
            if (! $fakturAktif) {
                $fakturAktif = $pembelianRows[0];
            }
        }

        $detailFaktur = [];
        if ($fakturAktif) {
            $detailFaktur = $db->table('detail_pembelian dp')
                ->select('dp.*, bb.nama_bahan, bb.satuan as satuan_bahan, pr.nama_produk, pr.satuan as satuan_produk')
                ->join('bahan_baku bb', 'bb.id_bahan = dp.id_bahan', 'left')
                ->join('produk pr', 'pr.id_produk = dp.id_produk', 'left')
                ->where('dp.id_pembelian', (int) $fakturAktif['id_pembelian'])
                ->orderBy('dp.id_detail_pembelian', 'ASC')
                ->get()
                ->getResultArray();
        }

        $pemasokList = $db->table('pemasok')
            ->orderBy('id_pemasok', 'ASC')
            ->get()
            ->getResultArray();

        $bahanList = $db->table('bahan_baku')
            ->where('status_aktif', 1)
            ->orderBy('nama_bahan', 'ASC')
            ->get()
            ->getResultArray();

        $produkList = $db->table('produk')
            ->where('status_aktif', 1)
            ->orderBy('nama_produk', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/pembelian', [
            'title'         => 'Pembelian & Pemasok',
            'activeMenu'    => 'pembelian',
            'tab'           => $tab,
            'pembelianRows' => $pembelianRows,
            'fakturAktif'   => $fakturAktif,
            'detailFaktur'  => $detailFaktur,
            'pemasokList'   => $pemasokList,
            'bahanList'     => $bahanList,
            'produkList'    => $produkList,
        ]);
    }

    public function storePemasok()
    {
        $db = \Config\Database::connect();

        $db->table('pemasok')->insert([
            'nama_pemasok'   => trim((string) $this->request->getPost('nama_pemasok')),
            'jenis_pasokan'  => trim((string) $this->request->getPost('jenis_pasokan')),
            'kontak_pemasok' => trim((string) $this->request->getPost('nama_kontak')),
            'no_telp'        => trim((string) $this->request->getPost('no_telp')),
            'email'          => trim((string) $this->request->getPost('email')),
            'alamat'         => trim((string) $this->request->getPost('alamat')),
            'status_aktif'   => 1,
        ]);

        return redirect()->to('/admin/pembelian')->with('success', 'Pemasok baru berhasil ditambahkan.');
    }

    public function storePembelian()
    {
        $db = \Config\Database::connect();

        $idPemasok   = (int) $this->request->getPost('id_pemasok');
        $noFaktur    = trim((string) $this->request->getPost('no_faktur'));
        $tanggal     = (string) $this->request->getPost('tanggal_pembelian') ?: date('Y-m-d');
        $statusBayar = $this->request->getPost('status_pembayaran') === 'BELUM_LUNAS' ? 'BELUM_LUNAS' : 'LUNAS';
        $tipeItem    = $this->request->getPost('tipe_item') === 'PRODUK' ? 'PRODUK' : 'BAHAN';
        $jumlah      = max(1, (int) $this->request->getPost('jumlah'));
        $hargaSatuan = max(0, (float) $this->request->getPost('harga_beli_satuan'));
        $subTotal    = $jumlah * $hargaSatuan;

        $db->transStart();

        $db->table('pembelian')->insert([
            'id_pemasok'        => $idPemasok,
            'id_admin'          => session()->get('id_admin'),
            'nomor_faktur'      => $noFaktur,
            'tanggal_pembelian' => $tanggal,
            'total_pembelian'   => $subTotal,
            'status_pembayaran' => $statusBayar,
            'catatan'           => trim((string) $this->request->getPost('catatan')),
        ]);
        $idPembelian = $db->insertID();

        if ($tipeItem === 'PRODUK') {
            $idProduk = (int) $this->request->getPost('id_produk');
            $produk   = $db->table('produk')->where('id_produk', $idProduk)->get()->getRowArray();

            $db->table('detail_pembelian')->insert([
                'id_pembelian'      => $idPembelian,
                'id_produk'         => $idProduk,
                'jumlah'            => $jumlah,
                'harga_beli_satuan' => $hargaSatuan,
                'sub_total'         => $subTotal,
            ]);

            if ($produk) {
                $sebelum = (int) $produk['stok'];
                $sesudah = $sebelum + $jumlah;
                $db->table('produk')->where('id_produk', $idProduk)->update([
                    'stok'       => $sesudah,
                    'harga_beli' => $hargaSatuan,
                ]);
                $db->table('mutasi_stok')->insert([
                    'id_admin'     => session()->get('id_admin'),
                    'id_produk'    => $idProduk,
                    'id_pembelian' => $idPembelian,
                    'jumlah'       => $jumlah,
                    'jenis_mutasi' => 'TAMBAH',
                    'stok_sebelum' => $sebelum,
                    'stok_sesudah' => $sesudah,
                    'waktu_mutasi' => date('Y-m-d H:i:s'),
                    'keterangan'   => 'Pembelian faktur ' . $noFaktur,
                    'tujuan'       => 'RESTOK',
                ]);
            }
        } else {
            $idBahan = (int) $this->request->getPost('id_bahan');
            $bahan   = $db->table('bahan_baku')->where('id_bahan', $idBahan)->get()->getRowArray();

            $db->table('detail_pembelian')->insert([
                'id_pembelian'      => $idPembelian,
                'id_bahan'          => $idBahan,
                'jumlah'            => $jumlah,
                'harga_beli_satuan' => $hargaSatuan,
                'sub_total'         => $subTotal,
            ]);

            if ($bahan) {
                $sebelum = (int) $bahan['stok'];
                $sesudah = $sebelum + $jumlah;

                $db->table('bahan_baku')->where('id_bahan', $idBahan)->update([
                    'stok'                => $sesudah,
                    'harga_beli_terakhir' => $hargaSatuan,
                ]);

                $db->table('mutasi_stok')->insert([
                    'id_admin'     => session()->get('id_admin'),
                    'id_bahan'     => $idBahan,
                    'id_pembelian' => $idPembelian,
                    'jumlah'       => $jumlah,
                    'jenis_mutasi' => 'TAMBAH',
                    'stok_sebelum' => $sebelum,
                    'stok_sesudah' => $sesudah,
                    'waktu_mutasi' => date('Y-m-d H:i:s'),
                    'keterangan'   => 'Pembelian faktur ' . $noFaktur,
                    'tujuan'       => 'RESTOK',
                ]);
            }
        }

        $db->transComplete();

        return redirect()->to('/admin/pembelian?faktur=' . $idPembelian)->with('success', 'Pembelian baru disimpan dan stok telah diperbarui.');
    }
}