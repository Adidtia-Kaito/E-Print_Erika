<?php

namespace App\Controllers\Api\Pelanggan;

use App\Libraries\PricingService;
use Config\Database;

class KatalogController extends BaseApiController
{
    public function index()
    {
        $db  = Database::connect();
        $now = date('Y-m-d H:i:s');

        $kategoriList = $db->table('kategori_layanan')
            ->where('status_aktif', 1)
            ->orderBy('id_kategori_layanan', 'ASC')
            ->get()
            ->getResultArray();

        $layananList = $db->table('layanan')
            ->where('status_aktif', 1)
            ->orderBy('id_layanan', 'ASC')
            ->get()
            ->getResultArray();

        $kodeMap = [];
        foreach ($layananList as $lay) {
            $kodeMap[(int) $lay['id_layanan']] = (string) $lay['kode_layanan'];
        }

        $opsiList = $db->table('opsi_layanan')
            ->where('status_aktif', 1)
            ->orderBy('id_opsi', 'ASC')
            ->get()
            ->getResultArray();

        $opsiByLayanan = [];
        foreach ($opsiList as $opsi) {
            $lid         = (int) $opsi['id_layanan'];
            $kodeLayanan = $kodeMap[$lid] ?? '';
            $hargaOpsi   = PricingService::resolveHargaOpsi(
                $kodeLayanan,
                (string) $opsi['grup_opsi'],
                (string) $opsi['nama_opsi'],
                '4R',
                (float) $opsi['harga_tambahan']
            );
            $opsiByLayanan[$lid][] = [
                'id_opsi'        => (int) $opsi['id_opsi'],
                'nama_opsi'      => $opsi['nama_opsi'],
                'grup_opsi'      => $opsi['grup_opsi'],
                'tipe_harga'     => $opsi['tipe_harga'],
                'wajib_dipilih'  => (int) $opsi['wajib_dipilih'],
                'harga_tambahan' => $hargaOpsi,
            ];
        }

        $layananByKat = [];
        foreach ($layananList as $lay) {
            $lid          = (int) $lay['id_layanan'];
            $kid          = (int) $lay['id_kategori_layanan'];
            $kode         = (string) $lay['kode_layanan'];
            $hargaProgram = PricingService::getHargaDasarLayanan($kode, (float) $lay['harga_dasar']);

            $layananByKat[$kid][] = [
                'id_layanan'            => $lid,
                'id_kategori_layanan'   => $kid,
                'kode_layanan'          => $kode,
                'nama_layanan'          => $lay['nama_layanan'],
                'gambar_contoh'         => ! empty($lay['gambar_contoh']) ? base_url($lay['gambar_contoh']) : null,
                'harga_dasar'           => $hargaProgram,
                'satuan_hitung'         => $lay['satuan_hitung'],
                'deskripsi'             => $lay['deskripsi'],
                'butuh_file'            => (int) $lay['butuh_file'],
                'butuh_dimensi'         => (int) $lay['butuh_dimensi'],
                'estimasi_durasi_menit' => (int) $lay['estimasi_durasi_menit'],
                'opsi_layanan'          => $opsiByLayanan[$lid] ?? [],
            ];
        }

        foreach ($kategoriList as &$kat) {
            $kid            = (int) $kat['id_kategori_layanan'];
            $kat['layanan'] = $layananByKat[$kid] ?? [];
        }
        unset($kat);

        // Daftar template desain yang diunggah oleh admin
        $templateList = [];
        if ($db->tableExists('template_desain')) {
            $tplRows = $db->table('template_desain t')
                ->select('t.*, kl.nama_kategori, l.kode_layanan, l.nama_layanan')
                ->join('kategori_layanan kl', 'kl.id_kategori_layanan = t.id_kategori_layanan', 'left')
                ->join('layanan l', 'l.id_layanan = t.id_layanan', 'left')
                ->where('t.status_aktif', 1)
                ->orderBy('t.dibuat_pada', 'DESC')
                ->orderBy('t.id_template', 'DESC')
                ->get()
                ->getResultArray();

            $templateList = array_map(static function (array $t): array {
                return [
                    'id_template'         => (int) $t['id_template'],
                    'kode_template'       => $t['kode_template'],
                    'nama_template'       => $t['nama_template'],
                    'id_kategori_layanan' => (int) $t['id_kategori_layanan'],
                    'nama_kategori'       => $t['nama_kategori'] ?? null,
                    'id_layanan'          => $t['id_layanan'] !== null ? (int) $t['id_layanan'] : null,
                    'kode_layanan'        => $t['kode_layanan'] ?? null,
                    'nama_layanan'        => $t['nama_layanan'] ?? null,
                    'deskripsi'           => $t['deskripsi'],
                    'file_gambar'         => $t['file_gambar'],
                    'url_gambar'          => ! empty($t['file_gambar']) ? base_url($t['file_gambar']) : null,
                ];
            }, $tplRows);
        }

        $promoRows = $db->table('promo')
            ->where('status_aktif', 1)
            ->where('berlaku_dari <=', $now)
            ->where('berlaku_sampai >=', $now)
            ->where('jumlah_terpakai < kuota', null, false)
            ->orderBy('id_promo', 'DESC')
            ->get()
            ->getResultArray();

        $promoList = array_map(static function (array $p): array {
            return [
                'id_promo'            => (int) $p['id_promo'],
                'kode_promo'          => $p['kode_promo'],
                'nama_promo'          => $p['nama_promo'],
                'jenis_diskon'        => $p['jenis_diskon'],
                'nilai_diskon'        => (float) $p['nilai_diskon'],
                'maks_diskon'         => $p['maks_diskon'] !== null ? (float) $p['maks_diskon'] : null,
                'minimal_belanja'     => (float) $p['minimal_belanja'],
                'berlaku_dari'        => $p['berlaku_dari'],
                'berlaku_sampai'      => $p['berlaku_sampai'],
                'id_kategori_layanan' => $p['id_kategori_layanan'] !== null ? (int) $p['id_kategori_layanan'] : null,
                'kuota'               => (int) $p['kuota'],
                'jumlah_terpakai'     => (int) $p['jumlah_terpakai'],
                'sisa_kuota'          => max(0, (int) $p['kuota'] - (int) $p['jumlah_terpakai']),
            ];
        }, $promoRows);

        $produkRows = $db->table('produk p')
            ->select('p.*, kp.nama_kategori')
            ->join('kategori_produk kp', 'kp.id_kategori_produk = p.id_kategori_produk', 'left')
            ->where('p.status_aktif', 1)
            ->orderBy('p.nama_produk', 'ASC')
            ->get()
            ->getResultArray();

        $produkList = array_map(static function (array $pr): array {
            $stok = (int) $pr['stok'];

            return [
                'id_produk'     => (int) $pr['id_produk'],
                'sku'           => $pr['sku'],
                'nama_produk'   => $pr['nama_produk'],
                'nama_kategori' => $pr['nama_kategori'] ?? null,
                'merek'         => $pr['merek'],
                'satuan'        => $pr['satuan'],
                'deskripsi'     => $pr['deskripsi'],
                'gambar'        => $pr['gambar'],
                'harga_jual'    => PricingService::getHargaProduk((string) $pr['sku'], (float) $pr['harga_jual']),
                'stok'          => $stok,
                'stok_habis'    => $stok <= 0,
            ];
        }, $produkRows);

        return $this->respondJson(true, 'Data katalog berhasil diambil.', [
            'kategori_layanan' => $kategoriList,
            'template_desain'  => $templateList,
            'pricing_rules'    => PricingService::getCatalogPricingRules(),
            'promo'            => $promoList,
            'produk_atk'       => $produkList,
        ]);
    }

    public function hitungEstimasi()
    {
        $input = $this->getInputData();

        $idLayanan     = (int) ($input['id_layanan'] ?? 0);
        $jumlahHalaman = (int) ($input['jumlah_halaman'] ?? 1);
        $jumlahSalinan = (int) ($input['jumlah_salinan'] ?? 1);
        $panjangCm     = isset($input['panjang_cm']) && $input['panjang_cm'] !== '' ? (float) $input['panjang_cm'] : null;
        $lebarCm       = isset($input['lebar_cm']) && $input['lebar_cm'] !== '' ? (float) $input['lebar_cm'] : null;
        $opsiIds       = is_array($input['opsi_ids'] ?? null) ? $input['opsi_ids'] : [];
        $spesifikasi   = $input['spesifikasi_tambahan'] ?? $input['spesifikasi'] ?? null;

        if ($spesifikasi === null && ! empty($input['ukuran'])) {
            $spesifikasi = ['ukuran_foto' => $input['ukuran'], 'ukuran_kertas' => $input['ukuran'], 'ukuran_undangan' => $input['ukuran']];
        }

        $db      = Database::connect();
        $layanan = $db->table('layanan')
            ->where('id_layanan', $idLayanan)
            ->where('status_aktif', 1)
            ->get()
            ->getRowArray();

        if (! $layanan) {
            return $this->respondJson(false, 'Layanan tidak ditemukan atau tidak aktif.', null, 404);
        }

        $hasil = $this->calculateLayananEstimate(
            $db,
            $layanan,
            $jumlahHalaman,
            $jumlahSalinan,
            $panjangCm,
            $lebarCm,
            $opsiIds,
            $spesifikasi
        );

        return $this->respondJson(true, 'Estimasi biaya berhasil dihitung.', $hasil);
    }
}
