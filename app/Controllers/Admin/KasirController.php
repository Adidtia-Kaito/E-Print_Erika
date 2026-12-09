<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\AntreanService;
use App\Libraries\PricingService;
use App\Libraries\StokService;
use RuntimeException;

/**
 * Modul Kasir: input pesanan pelanggan walk-in (datang langsung ke toko).
 * Semua perhitungan harga memakai PricingService (logika program) dan stok otomatis berkurang lewat StokService.
 */
class KasirController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $layananList = $db->table('layanan')->where('status_aktif', 1)->orderBy('id_layanan', 'ASC')->get()->getResultArray();
        $opsiRows    = $db->table('opsi_layanan')->where('status_aktif', 1)->orderBy('id_opsi', 'ASC')->get()->getResultArray();

        $kodeMap = [];
        foreach ($layananList as $l) {
            $kodeMap[(int) $l['id_layanan']] = (string) $l['kode_layanan'];
        }

        $opsiPerLayanan = [];
        foreach ($opsiRows as $o) {
            $kodeLayanan = $kodeMap[(int) $o['id_layanan']] ?? '';
            $opsiPerLayanan[$o['id_layanan']][] = [
                'id'    => (int) $o['id_opsi'],
                'nama'  => $o['nama_opsi'],
                'grup'  => $o['grup_opsi'],
                'tipe'  => $o['tipe_harga'],
                'harga' => PricingService::resolveHargaOpsi(
                    $kodeLayanan,
                    (string) $o['grup_opsi'],
                    (string) $o['nama_opsi'],
                    '4R',
                    (float) $o['harga_tambahan']
                ),
                'wajib' => (int) $o['wajib_dipilih'] === 1,
            ];
        }

        $layananJs = [];
        foreach ($layananList as $l) {
            $kode        = (string) $l['kode_layanan'];
            $layananJs[] = [
                'id'      => (int) $l['id_layanan'],
                'kode'    => $kode,
                'nama'    => $l['nama_layanan'],
                'satuan'  => $l['satuan_hitung'],
                'harga'   => PricingService::getHargaDasarLayanan($kode, (float) $l['harga_dasar']),
                'dimensi' => (int) $l['butuh_dimensi'] === 1,
                'file'    => (int) $l['butuh_file'] === 1,
                'durasi'  => (int) $l['estimasi_durasi_menit'],
                'opsi'    => $opsiPerLayanan[$l['id_layanan']] ?? [],
            ];
        }

        $produkList = $db->table('produk')->where('status_aktif', 1)->where('stok >', 0)->orderBy('nama_produk', 'ASC')->get()->getResultArray();
        $produkJs   = array_map(static fn ($p) => [
            'id'     => (int) $p['id_produk'],
            'sku'    => $p['sku'],
            'nama'   => $p['nama_produk'],
            'satuan' => $p['satuan'],
            'harga'  => PricingService::getHargaProduk((string) $p['sku'], (float) $p['harga_jual']),
            'stok'   => (int) $p['stok'],
        ], $produkList);

        // Riwayat walk-in hari ini (kasir hanya melihat miliknya sendiri)
        $riwayat = $db->table('pesanan p')
            ->select('p.*, a.nama_lengkap AS nama_kasir')
            ->join('admin a', 'a.id_admin = p.id_admin', 'left')
            ->where('p.tipe_pesanan', 'WALKIN')
            ->where('p.waktu_pesan >=', date('Y-m-d') . ' 00:00:00')
            ->where('p.waktu_pesan <=', date('Y-m-d') . ' 23:59:59');
        if (session()->get('admin_role') === 'KASIR') {
            $riwayat->where('p.id_admin', (int) session()->get('id_admin'));
        }
        $riwayat = $riwayat->orderBy('p.waktu_pesan', 'DESC')->get()->getResultArray();

        $totalHariIni = 0.0;
        foreach ($riwayat as $r) {
            if ($r['status_pembayaran'] === 'LUNAS') {
                $totalHariIni += (float) $r['total_bayar'];
            }
        }

        return view('admin/kasir', [
            'title'        => 'Kasir Walk-in',
            'activeMenu'   => 'kasir',
            'layananJs'    => $layananJs,
            'produkJs'     => $produkJs,
            'pricingRules' => PricingService::getCatalogPricingRules(),
            'hargaPrint'   => PricingService::getHargaDasarLayanan('PRT-DOK', 500.0),
            'riwayat'      => $riwayat,
            'totalHariIni' => $totalHariIni,
        ]);
    }

    public function store()
    {
        $db = \Config\Database::connect();

        $namaPembeli = trim((string) $this->request->getPost('nama_pembeli'));
        $noKontak    = trim((string) $this->request->getPost('no_kontak'));
        $catatan     = trim((string) $this->request->getPost('catatan'));
        $metode      = (string) $this->request->getPost('metode');
        $uangTerima  = (float) preg_replace('/[^\d.]/', '', (string) $this->request->getPost('uang_diterima'));

        if ($namaPembeli === '') {
            return redirect()->back()->withInput()->with('error', 'Nama pembeli walk-in wajib diisi.');
        }
        if (! in_array($metode, ['TUNAI', 'QRIS', 'TRANSFER_BANK', 'BELUM_BAYAR'], true)) {
            return redirect()->back()->withInput()->with('error', 'Pilih metode pembayaran.');
        }

        // ---------- Susun item layanan (harga dihitung lewat PricingService) ----------
        $itemLayanan = [];
        foreach ((array) $this->request->getPost('layanan') as $row) {
            $idLayanan = (int) ($row['id_layanan'] ?? 0);
            if ($idLayanan < 1) {
                continue;
            }
            $layanan = $db->table('layanan')->where('id_layanan', $idLayanan)->where('status_aktif', 1)->get()->getRowArray();
            if (! $layanan) {
                return redirect()->back()->withInput()->with('error', 'Layanan yang dipilih tidak tersedia.');
            }

            $salinan = max(1, (int) ($row['jumlah_salinan'] ?? 1));
            $halaman = (int) $layanan['butuh_file'] === 1 ? max(1, (int) ($row['jumlah_halaman'] ?? 1)) : 1;
            $panjang = null;
            $lebar   = null;

            if ((int) $layanan['butuh_dimensi'] === 1) {
                $panjang = (float) ($row['panjang_cm'] ?? 0);
                $lebar   = (float) ($row['lebar_cm'] ?? 0);
                if ($panjang <= 0 || $lebar <= 0) {
                    return redirect()->back()->withInput()->with('error', 'Panjang dan lebar (cm) wajib diisi untuk ' . $layanan['nama_layanan'] . '.');
                }
            }

            // Validasi opsi tambahan
            $opsiDipilih  = array_values(array_filter(array_map('intval', (array) ($row['opsi'] ?? []))));
            $opsiTersedia = $db->table('opsi_layanan')->where('id_layanan', $idLayanan)->where('status_aktif', 1)->get()->getResultArray();
            $petaOpsi     = [];
            foreach ($opsiTersedia as $o) {
                $petaOpsi[(int) $o['id_opsi']] = $o;
            }

            $grupTerpilih = [];
            $opsiRows     = [];
            foreach ($opsiDipilih as $idOpsi) {
                if (! isset($petaOpsi[$idOpsi])) {
                    return redirect()->back()->withInput()->with('error', 'Opsi layanan tidak valid.');
                }
                $o = $petaOpsi[$idOpsi];
                if (isset($grupTerpilih[$o['grup_opsi']])) {
                    return redirect()->back()->withInput()->with('error', 'Hanya boleh satu pilihan untuk grup "' . $o['grup_opsi'] . '".');
                }
                $grupTerpilih[$o['grup_opsi']] = true;
                $opsiRows[]                    = $o;
            }
            foreach ($petaOpsi as $o) {
                if ((int) $o['wajib_dipilih'] === 1 && ! isset($grupTerpilih[$o['grup_opsi']])) {
                    return redirect()->back()->withInput()->with('error', 'Pilihan "' . $o['grup_opsi'] . '" wajib diisi untuk ' . $layanan['nama_layanan'] . '.');
                }
            }

            $ukuran = trim((string) ($row['ukuran'] ?? ''));
            $warna  = trim((string) ($row['warna_cetak'] ?? 'Hitam Putih'));
            $spek   = [];
            if ($ukuran !== '') {
                $kode = strtoupper((string) $layanan['kode_layanan']);
                if (str_starts_with($kode, 'FTO')) {
                    $spek['ukuran_foto'] = $ukuran;
                } elseif (str_starts_with($kode, 'PRT')) {
                    $spek['ukuran_kertas'] = $ukuran;
                    $spek['warna_cetak']   = $warna;
                } elseif (str_starts_with($kode, 'UND')) {
                    $spek['ukuran_undangan'] = $ukuran;
                }
            }

            $estimasi = PricingService::hitungEstimasi($layanan, $opsiRows, [
                'jumlah_halaman' => $halaman,
                'jumlah_salinan' => $salinan,
                'panjang_cm'     => $panjang,
                'lebar_cm'       => $lebar,
                'ukuran'         => $ukuran,
                'spesifikasi'    => $spek,
            ]);

            $opsiSimpan = [];
            foreach ($estimasi['detail_opsi'] as $dop) {
                $opsiSimpan[] = [
                    'id_opsi'       => $dop['id_opsi'],
                    'subtotal_opsi' => round((float) $dop['biaya'], 2),
                ];
            }

            $judul = trim((string) ($row['judul_pekerjaan'] ?? ''));
            if ($judul === '') {
                $judul = $layanan['nama_layanan'] . (! empty($estimasi['label_ukuran']) ? ' (' . $estimasi['label_ukuran'] . ')' : '');
            }

            $catatanItem = trim((string) ($row['catatan_pekerjaan'] ?? ''));
            if (! empty($estimasi['label_ukuran']) && stripos($catatanItem, (string) $estimasi['label_ukuran']) === false) {
                $catatanItem = trim('Ukuran: ' . $estimasi['label_ukuran'] . ($catatanItem !== '' ? ' | ' . $catatanItem : ''));
            }

            $itemLayanan[] = [
                'id_layanan'        => $idLayanan,
                'nama_layanan'      => $layanan['nama_layanan'],
                'judul_pekerjaan'   => mb_substr($judul, 0, 150),
                'panjang_cm'        => $panjang,
                'lebar_cm'          => $lebar,
                'jumlah_salinan'    => $salinan,
                'jumlah_halaman'    => $halaman,
                'harga_satuan'      => (float) $estimasi['harga_satuan'],
                'kuantitas_hitung'  => (float) $estimasi['kuantitas_hitung'],
                'sub_total'         => (float) $estimasi['sub_total'],
                'catatan_pekerjaan' => $catatanItem !== '' ? $catatanItem : null,
                'opsi'              => $opsiSimpan,
                'pakai_bingkai'     => (bool) ($estimasi['pakai_bingkai'] ?? false),
            ];
        }

        // ---------- Susun item produk (ATK / Bingkai, harga dari PricingService) ----------
        $itemProduk = [];
        foreach ((array) $this->request->getPost('produk') as $row) {
            $idProduk = (int) ($row['id_produk'] ?? 0);
            $jumlah   = (int) ($row['jumlah'] ?? 0);
            if ($idProduk < 1 || $jumlah < 1) {
                continue;
            }
            $produk = $db->table('produk')->where('id_produk', $idProduk)->where('status_aktif', 1)->get()->getRowArray();
            if (! $produk) {
                return redirect()->back()->withInput()->with('error', 'Produk yang dipilih tidak tersedia.');
            }
            if ($jumlah > (int) $produk['stok']) {
                return redirect()->back()->withInput()->with('error', 'Stok ' . $produk['nama_produk'] . ' tidak cukup (tersisa ' . $produk['stok'] . ').');
            }
            $hargaSatuan = PricingService::getHargaProduk((string) $produk['sku'], (float) $produk['harga_jual']);
            $itemProduk[] = [
                'produk'       => $produk,
                'jumlah'       => $jumlah,
                'harga_satuan' => $hargaSatuan,
                'sub_total'    => round($jumlah * $hargaSatuan, 0),
            ];
        }

        if (empty($itemLayanan) && empty($itemProduk)) {
            return redirect()->back()->withInput()->with('error', 'Tambahkan minimal satu layanan atau produk.');
        }

        $subtotalLayanan = array_sum(array_column($itemLayanan, 'sub_total'));
        $subtotalProduk  = array_sum(array_column($itemProduk, 'sub_total'));
        $total           = $subtotalLayanan + $subtotalProduk;

        if ($metode === 'TUNAI' && $uangTerima < $total) {
            return redirect()->back()->withInput()->with('error', 'Uang yang diterima (Rp ' . number_format($uangTerima, 0, ',', '.') . ') kurang dari total (Rp ' . number_format($total, 0, ',', '.') . ').');
        }

        // ---------- Simpan & Kurangi Stok Otomatis ----------
        $idAdmin = (int) session()->get('id_admin');
        $now     = date('Y-m-d H:i:s');
        $svc     = new AntreanService($db);
        $stokSvc = new StokService($db);

        $db->transBegin();
        try {
            $kode = $this->kodePesananBerikutnya($db);

            // Hubungkan ke akun pelanggan bila nomor WA cocok
            $idPelanggan = null;
            if ($noKontak !== '') {
                $pl          = $db->table('pelanggan')->where('no_wa', $noKontak)->get()->getRowArray();
                $idPelanggan = $pl ? (int) $pl['id_pelanggan'] : null;
            }

            $namaPesanan = $this->susunNamaPesanan($itemLayanan, $itemProduk);
            $adaCetak    = ! empty($itemLayanan);
            $lunas       = $metode !== 'BELUM_BAYAR';

            $db->table('pesanan')->insert([
                'kode_pesanan'      => $kode,
                'diskon'            => 0,
                'id_pelanggan'      => $idPelanggan,
                'nama_pesanan'      => $namaPesanan,
                'nama_pembeli'      => mb_substr($namaPembeli, 0, 100),
                'tipe_pesanan'      => 'WALKIN',
                'no_kontak'         => $noKontak !== '' ? mb_substr($noKontak, 0, 20) : null,
                'status_pesanan'    => $adaCetak ? 'DIPROSES_DICETAK' : 'SELESAI',
                'status_pembayaran' => $lunas ? 'LUNAS' : 'BELUM_BAYAR',
                'id_admin'          => $idAdmin,
                'subtotal_layanan'  => $subtotalLayanan,
                'subtotal_produk'   => $subtotalProduk,
                'total_bayar'       => $total,
                'catatan_pelanggan' => $catatan !== '' ? $catatan : null,
                'waktu_pesan'       => $now,
                'waktu_diambil'     => $adaCetak ? null : $now,
                'dibuat_pada'       => $now,
            ]);
            $idPesanan = (int) $db->insertID();

            foreach ($itemLayanan as $it) {
                $db->table('detail_pesanan_layanan')->insert([
                    'id_pesanan'        => $idPesanan,
                    'id_layanan'        => $it['id_layanan'],
                    'panjang_cm'        => $it['panjang_cm'],
                    'lebar_cm'          => $it['lebar_cm'],
                    'jumlah_salinan'    => $it['jumlah_salinan'],
                    'harga_satuan'      => $it['harga_satuan'],
                    'status_item'       => 'MENUNGGU',
                    'judul_pekerjaan'   => $it['judul_pekerjaan'],
                    'jumlah_halaman'    => $it['jumlah_halaman'],
                    'sub_total'         => $it['sub_total'],
                    'catatan_pekerjaan' => $it['catatan_pekerjaan'],
                    'kuantitas_hitung'  => (int) ceil($it['kuantitas_hitung']),
                    'dibuat_pada'       => $now,
                ]);
                $idDetail = (int) $db->insertID();

                foreach ($it['opsi'] as $op) {
                    $db->table('opsi_detail_pesanan')->insert([
                        'id_detail_pesanan' => $idDetail,
                        'id_opsi'           => $op['id_opsi'],
                        'subtotal_opsi'     => $op['subtotal_opsi'],
                    ]);
                }

                // Kurangi stok bahan baku secara otomatis berdasarkan resep layanan + bingkai
                $stokSvc->kurangiStokBahanDariLayanan(
                    $it['id_layanan'],
                    $it['kuantitas_hitung'],
                    $it['jumlah_salinan'],
                    $idPesanan,
                    $kode,
                    $idAdmin,
                    $it['pakai_bingkai']
                );
            }

            foreach ($itemProduk as $ip) {
                $produk = $ip['produk'];

                $db->table('detail_pesanan_produk')->insert([
                    'id_pesanan'   => $idPesanan,
                    'id_produk'    => (int) $produk['id_produk'],
                    'jumlah'       => $ip['jumlah'],
                    'harga_satuan' => $ip['harga_satuan'],
                    'sub_total'    => $ip['sub_total'],
                ]);

                // Kurangi stok produk atomik & catat mutasi_stok
                $stokSvc->kurangiStokProduk(
                    (int) $produk['id_produk'],
                    $ip['jumlah'],
                    $idPesanan,
                    $kode,
                    $ip['harga_satuan'],
                    $namaPembeli,
                    $idAdmin
                );
            }

            // Pembayaran
            $namaChannel = ['TUNAI' => 'Tunai', 'QRIS' => 'QRIS', 'TRANSFER_BANK' => 'Transfer Bank', 'BELUM_BAYAR' => 'Bayar Saat Ambil'][$metode];
            $db->table('pembayaran')->insert([
                'id_admin'          => $idAdmin,
                'order_id_gateway'  => 'KSR-' . substr($kode, 4),
                'id_pesanan'        => $idPesanan,
                'nama_channel'      => $namaChannel,
                'metode_pembayaran' => $metode === 'BELUM_BAYAR' ? 'TUNAI' : $metode,
                'jumlah_tagihan'    => $total,
                'jumlah_dibayar'    => $lunas ? $total : 0,
                'status_pembayaran' => $lunas ? 'TERKONFIRMASI' : 'MENUNGGU_VERIFIKASI',
                'waktu_dibayar'     => $lunas ? $now : null,
                'waktu_dibuat'      => $now,
            ]);

            // Antrean produksi (jalur reguler / besar ditentukan otomatis dari durasi)
            $infoAntrean = '';
            if ($adaCetak) {
                $idAntrean = $svc->buatUntukPesanan($idPesanan, $now);
                if ($idAntrean) {
                    $a           = $db->table('antrean')->where('id_antrean', $idAntrean)->get()->getRowArray();
                    $infoAntrean = ' ' . ($a['jenis_antrean'] === 'BESAR' ? 'Antrean Besar' : 'Antrean Reguler')
                        . ' ' . $a['nomor_antrean'] . ', estimasi siap ' . date('d M H:i', strtotime($a['estimasi_siap'])) . '.';
                }
            }

            if ($db->transStatus() === false) {
                throw new RuntimeException('Gagal menyimpan transaksi ke database.');
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        $flash = ['success' => 'Pesanan ' . $kode . ' tersimpan & stok diperbarui.' . $infoAntrean];
        if ($metode === 'TUNAI') {
            $flash['uang_diterima'] = $uangTerima;
        }

        return redirect()->to('/admin/kasir/struk/' . $idPesanan)
            ->with('success', $flash['success'])
            ->with('uang_diterima', $flash['uang_diterima'] ?? null);
    }

    public function struk($id)
    {
        $db = \Config\Database::connect();

        $pesanan = $db->table('pesanan p')
            ->select('p.*, a.nama_lengkap AS nama_kasir')
            ->join('admin a', 'a.id_admin = p.id_admin', 'left')
            ->where('p.id_pesanan', (int) $id)
            ->get()
            ->getRowArray();

        if (! $pesanan) {
            return redirect()->to('/admin/kasir')->with('error', 'Pesanan tidak ditemukan.');
        }

        $layanan = $db->table('detail_pesanan_layanan d')
            ->select('d.*, l.nama_layanan, l.satuan_hitung')
            ->join('layanan l', 'l.id_layanan = d.id_layanan')
            ->where('d.id_pesanan', (int) $id)
            ->get()
            ->getResultArray();

        foreach ($layanan as &$l) {
            $l['opsi'] = $db->table('opsi_detail_pesanan od')
                ->select('o.nama_opsi, od.subtotal_opsi')
                ->join('opsi_layanan o', 'o.id_opsi = od.id_opsi')
                ->where('od.id_detail_pesanan', $l['id_detail_layanan'])
                ->get()
                ->getResultArray();
        }
        unset($l);

        $produk = $db->table('detail_pesanan_produk dp')
            ->select('dp.*, pr.nama_produk, pr.satuan')
            ->join('produk pr', 'pr.id_produk = dp.id_produk')
            ->where('dp.id_pesanan', (int) $id)
            ->get()
            ->getResultArray();

        $pembayaran = $db->table('pembayaran')->where('id_pesanan', (int) $id)->orderBy('id_pembayaran', 'DESC')->get()->getRowArray();
        $antrean    = $db->table('antrean')->where('id_pesanan', (int) $id)->get()->getRowArray();

        return view('admin/kasir_struk', [
            'title'        => 'Struk ' . $pesanan['kode_pesanan'],
            'activeMenu'   => 'kasir',
            'pesanan'      => $pesanan,
            'layanan'      => $layanan,
            'produk'       => $produk,
            'pembayaran'   => $pembayaran,
            'antrean'      => $antrean,
            'uangDiterima' => session()->getFlashdata('uang_diterima'),
        ]);
    }

    // ------------------------------------------------------------------

    /** Format: PSN-YYMM-NNNN (nomor urut di-reset tiap bulan). */
    private function kodePesananBerikutnya($db): string
    {
        $prefix = 'PSN-' . date('ym') . '-';
        $rows   = $db->table('pesanan')->select('kode_pesanan')->like('kode_pesanan', $prefix, 'after')->get()->getResultArray();

        $maks = 0;
        foreach ($rows as $r) {
            $maks = max($maks, (int) substr($r['kode_pesanan'], strlen($prefix)));
        }

        return $prefix . sprintf('%04d', $maks + 1);
    }

    private function susunNamaPesanan(array $itemLayanan, array $itemProduk): string
    {
        $nama = '';
        if (! empty($itemLayanan)) {
            $nama = $itemLayanan[0]['nama_layanan'] . ' ' . $itemLayanan[0]['judul_pekerjaan'];
            if ($itemLayanan[0]['judul_pekerjaan'] === $itemLayanan[0]['nama_layanan']) {
                $nama = $itemLayanan[0]['nama_layanan'];
            }
            $lain = count($itemLayanan) - 1 + count($itemProduk);
        } else {
            $nama = $itemProduk[0]['produk']['nama_produk'];
            $lain = count($itemProduk) - 1;
        }
        if ($lain > 0) {
            $nama .= ' + ' . $lain . ' item lain';
        }

        return mb_substr($nama, 0, 100);
    }
}
