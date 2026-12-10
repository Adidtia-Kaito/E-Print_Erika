<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\AntreanService;
use App\Libraries\StokService;

class OperasionalController extends BaseController
{
    public function pesanan()
    {
        $db      = \Config\Database::connect();
        $keyword = trim((string) $this->request->getGet('q'));
        $status  = (string) $this->request->getGet('status');
        $tipe    = (string) $this->request->getGet('tipe');

        $builder = $db->table('pesanan p')
            ->select('p.*, COALESCE(pl.nama_lengkap, p.nama_pembeli) as nama_pelanggan')
            ->join('pelanggan pl', 'pl.id_pelanggan = p.id_pelanggan', 'left');

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('p.kode_pesanan', $keyword)
                ->orLike('p.nama_pesanan', $keyword)
                ->orLike('pl.nama_lengkap', $keyword)
                ->orLike('p.nama_pembeli', $keyword)
                ->groupEnd();
        }
        if ($status !== '' && $status !== 'SEMUA') {
            $builder->where('p.status_pesanan', $status);
        }
        if ($tipe !== '' && $tipe !== 'SEMUA') {
            $builder->where('p.tipe_pesanan', $tipe);
        }

        $pesananList   = $builder->orderBy('p.waktu_pesan', 'DESC')->get()->getResultArray();
        $ringkasanItem = AntreanService::ringkasanItemByPesanan($db, array_column($pesananList, 'id_pesanan'));

        return view('admin/pesanan', [
            'title'         => 'Pesanan',
            'activeMenu'    => 'pesanan',
            'pesananList'   => $pesananList,
            'ringkasanItem' => $ringkasanItem,
            'keyword'       => $keyword,
            'statusFilter'  => $status ?: 'SEMUA',
            'tipeFilter'    => $tipe ?: 'SEMUA',
        ]);
    }

    public function updateStatusPesanan()
    {
        $idPesanan = (int) $this->request->getPost('id_pesanan');
        $status    = (string) $this->request->getPost('status_pesanan');

        $valid = ['MENUNGGU_KONFIRMASI', 'SUDAH_DIBAYAR', 'DIPROSES_DICETAK', 'PERLU_REVISI', 'SIAP_DIAMBIL', 'SELESAI', 'DIBATALKAN'];
        if (! in_array($status, $valid, true)) {
            return redirect()->back()->with('error', 'Status pesanan tidak valid.');
        }

        $db      = \Config\Database::connect();
        $idAdmin = (int) session()->get('id_admin');

        $db->table('pesanan')->where('id_pesanan', $idPesanan)->update([
            'status_pesanan' => $status,
            'id_admin'       => $idAdmin,
            'waktu_siap'     => $status === 'SIAP_DIAMBIL' ? date('Y-m-d H:i:s') : null,
            'waktu_diambil'  => $status === 'SELESAI' ? date('Y-m-d H:i:s') : null,
        ]);

        // Pesanan yang mulai diproses otomatis masuk antrean (jalur ditentukan dari durasi)
        $info = '';
        if ($status === 'SUDAH_DIBAYAR') {
            $db->table('antrean')
                ->where('id_pesanan', $idPesanan)
                ->where('status_antrean', 'MENUNGGU')
                ->update(['status_antrean' => 'SUDAH_DIBAYAR']);
        } elseif ($status === 'DIPROSES_DICETAK') {
            $svc = new AntreanService($db);
            $id  = $svc->buatUntukPesanan($idPesanan);
            if ($id) {
                $a    = $db->table('antrean')->where('id_antrean', $id)->get()->getRowArray();
                $info = ' Masuk ' . ($a['jenis_antrean'] === 'BESAR' ? 'Antrean Besar' : 'Antrean Reguler') . ' (' . $a['nomor_antrean'] . ').';
            }
        } elseif ($status === 'DIBATALKAN') {
            // Kembalikan stok produk & bahan baku secara otomatis saat pesanan dibatalkan
            (new StokService($db))->kembalikanStokPesananDibatalkan($idPesanan, $idAdmin);
            $info = ' Stok barang & bahan terkait telah dikembalikan.';
        }

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui.' . $info);
    }

    public function antrean()
    {
        $svc = new AntreanService();

        return view('admin/antrean', [
            'title'          => 'Antrean Produksi',
            'activeMenu'     => 'antrean',
            'batasBesar'     => $svc->batasBesar(),
            'antreanReguler' => $svc->daftarJalur('REGULER'),
            'antreanBesar'   => $svc->daftarJalur('BESAR'),
            'riwayatReguler' => $svc->riwayatJalur('REGULER'),
            'riwayatBesar'   => $svc->riwayatJalur('BESAR'),
        ]);
    }

    public function updateStatusAntrean()
    {
        $idAntrean = (int) $this->request->getPost('id_antrean');
        $status    = (string) $this->request->getPost('status_antrean');

        if (! in_array($status, ['MENUNGGU', 'SUDAH_DIBAYAR', 'DIKERJAKAN', 'SIAP_DIAMBIL', 'SELESAI'], true)) {
            return redirect()->back()->with('error', 'Status antrean tidak valid.');
        }

        $db      = \Config\Database::connect();
        $antrean = $db->table('antrean')->where('id_antrean', $idAntrean)->get()->getRowArray();
        if (! $antrean) {
            return redirect()->back()->with('error', 'Antrean tidak ditemukan.');
        }

        $now  = date('Y-m-d H:i:s');
        $data = ['status_antrean' => $status];

        if ($status === 'DIKERJAKAN') {
            $data['waktu_mulai'] = $now;
        } elseif ($status === 'SELESAI') {
            $data['waktu_selesai'] = $now;
        } elseif ($status === 'SIAP_DIAMBIL') {
            $data['waktu_selesai'] = $now;
        }

        $db->transStart();
        $db->table('antrean')->where('id_antrean', $idAntrean)->update($data);

        // Sinkronkan status pesanan dengan status antrean
        $pesananUpdate = null;
        if ($status === 'SUDAH_DIBAYAR') {
            $pesananUpdate = ['status_pesanan' => 'SUDAH_DIBAYAR'];
        } elseif ($status === 'DIKERJAKAN') {
            $pesananUpdate = ['status_pesanan' => 'DIPROSES_DICETAK'];
        } elseif ($status === 'SIAP_DIAMBIL') {
            $pesananUpdate = ['status_pesanan' => 'SIAP_DIAMBIL', 'waktu_siap' => $now];
        } elseif ($status === 'SELESAI') {
            $pesananUpdate = ['status_pesanan' => 'SELESAI', 'waktu_diambil' => $now];
        }
        if ($pesananUpdate) {
            $db->table('pesanan')->where('id_pesanan', $antrean['id_pesanan'])->update($pesananUpdate);
        }
        $db->transComplete();

        return redirect()->back()->with('success', 'Antrean ' . $antrean['nomor_antrean'] . ' diubah menjadi ' . $status . '.');
    }

    public function simpanPengaturanAntrean()
    {
        $menit = (int) $this->request->getPost('batas_menit');
        if ($menit < 1 || $menit > 10080) {
            return redirect()->back()->with('error', 'Batas durasi harus antara 1 dan 10080 menit.');
        }

        (new AntreanService())->simpanBatasBesar($menit);

        return redirect()->back()->with('success', 'Batas pekerjaan besar disimpan (' . AntreanService::formatDurasi($menit) . '). Antrean yang masih menunggu sudah dikelompokkan ulang.');
    }

    public function pembayaran()
    {
        $db = \Config\Database::connect();

        $pembayaranList = $db->table('pembayaran pb')
            ->select('pb.*, p.kode_pesanan, COALESCE(pl.nama_lengkap, p.nama_pembeli) as nama_pelanggan')
            ->join('pesanan p', 'p.id_pesanan = pb.id_pesanan', 'left')
            ->join('pelanggan pl', 'pl.id_pelanggan = p.id_pelanggan', 'left')
            ->orderBy('pb.waktu_dibuat', 'DESC')
            ->get()
            ->getResultArray();

        $diterimaRow = $db->table('pembayaran')
            ->selectSum('jumlah_dibayar')
            ->where('status_pembayaran', 'TERKONFIRMASI')
            ->get()
            ->getRowArray();

        $menungguCount = $db->table('pembayaran')
            ->where('status_pembayaran', 'MENUNGGU_VERIFIKASI')
            ->countAllResults();

        return view('admin/pembayaran', [
            'title'          => 'Pembayaran',
            'activeMenu'     => 'pembayaran',
            'pembayaranList' => $pembayaranList,
            'totalDiterima'  => (float) ($diterimaRow['jumlah_dibayar'] ?? 0),
            'menungguCount'  => $menungguCount,
        ]);
    }

    public function konfirmasiPembayaran()
    {
        $idPembayaran = (int) $this->request->getPost('id_pembayaran');
        $aksi         = (string) $this->request->getPost('aksi'); // TERKONFIRMASI / DIBATALKAN

        $db  = \Config\Database::connect();
        $pay = $db->table('pembayaran')->where('id_pembayaran', $idPembayaran)->get()->getRowArray();

        if ($pay) {
            $db->table('pembayaran')->where('id_pembayaran', $idPembayaran)->update([
                'status_pembayaran' => $aksi,
                'id_admin'          => session()->get('id_admin'),
                'jumlah_dibayar'    => $aksi === 'TERKONFIRMASI' ? $pay['jumlah_tagihan'] : 0,
                'waktu_dibayar'     => $aksi === 'TERKONFIRMASI' ? date('Y-m-d H:i:s') : null,
            ]);

            $pesananUpdate = [
                'status_pembayaran' => $aksi === 'TERKONFIRMASI' ? 'LUNAS' : 'DIBATALKAN',
            ];
            if ($aksi === 'TERKONFIRMASI') {
                $pesanan = $db->table('pesanan')->where('id_pesanan', $pay['id_pesanan'])->get()->getRowArray();
                if ($pesanan && $pesanan['status_pesanan'] === 'MENUNGGU_KONFIRMASI') {
                    $pesananUpdate['status_pesanan'] = 'SUDAH_DIBAYAR';
                }
                $db->table('antrean')
                    ->where('id_pesanan', $pay['id_pesanan'])
                    ->where('status_antrean', 'MENUNGGU')
                    ->update(['status_antrean' => 'SUDAH_DIBAYAR']);
            }
            $db->table('pesanan')->where('id_pesanan', $pay['id_pesanan'])->update($pesananUpdate);
        }

        return redirect()->back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }
}