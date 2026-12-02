<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
<<<<<<< HEAD
=======
use App\Libraries\AntreanService;
>>>>>>> revisi-admin

class OperasionalController extends BaseController
{
    public function pesanan()
    {
        $db      = \Config\Database::connect();
        $keyword = trim((string) $this->request->getGet('q'));
        $status  = (string) $this->request->getGet('status');
        $tipe    = (string) $this->request->getGet('tipe');

        $builder = $db->table('pesanan p')
<<<<<<< HEAD
            ->select('p.*, pl.nama_lengkap as nama_pelanggan')
=======
            ->select('p.*, COALESCE(pl.nama_lengkap, p.nama_pembeli) as nama_pelanggan')
>>>>>>> revisi-admin
            ->join('pelanggan pl', 'pl.id_pelanggan = p.id_pelanggan', 'left');

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('p.kode_pesanan', $keyword)
                ->orLike('p.nama_pesanan', $keyword)
                ->orLike('pl.nama_lengkap', $keyword)
<<<<<<< HEAD
=======
                ->orLike('p.nama_pembeli', $keyword)
>>>>>>> revisi-admin
                ->groupEnd();
        }
        if ($status !== '' && $status !== 'SEMUA') {
            $builder->where('p.status_pesanan', $status);
        }
        if ($tipe !== '' && $tipe !== 'SEMUA') {
            $builder->where('p.tipe_pesanan', $tipe);
        }

        $pesananList = $builder->orderBy('p.waktu_pesan', 'DESC')->get()->getResultArray();

        return view('admin/pesanan', [
            'title'       => 'Pesanan',
            'activeMenu'  => 'pesanan',
            'pesananList' => $pesananList,
            'keyword'     => $keyword,
            'statusFilter'=> $status ?: 'SEMUA',
            'tipeFilter'  => $tipe ?: 'SEMUA',
        ]);
    }

    public function updateStatusPesanan()
    {
        $idPesanan = (int) $this->request->getPost('id_pesanan');
        $status    = (string) $this->request->getPost('status_pesanan');

<<<<<<< HEAD
=======
        $valid = ['MENUNGGU_KONFIRMASI', 'DIPROSES_DICETAK', 'PERLU_REVISI', 'SIAP_DIAMBIL', 'SELESAI', 'DIBATALKAN'];
        if (! in_array($status, $valid, true)) {
            return redirect()->back()->with('error', 'Status pesanan tidak valid.');
        }

>>>>>>> revisi-admin
        $db = \Config\Database::connect();
        $db->table('pesanan')->where('id_pesanan', $idPesanan)->update([
            'status_pesanan' => $status,
            'id_admin'       => session()->get('id_admin'),
            'waktu_siap'     => $status === 'SIAP_DIAMBIL' ? date('Y-m-d H:i:s') : null,
            'waktu_diambil'  => $status === 'SELESAI' ? date('Y-m-d H:i:s') : null,
        ]);

<<<<<<< HEAD
        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui.');
=======
        // Pesanan yang mulai diproses otomatis masuk antrean (jalur ditentukan dari durasi)
        $info = '';
        if ($status === 'DIPROSES_DICETAK') {
            $svc = new AntreanService($db);
            $id  = $svc->buatUntukPesanan($idPesanan);
            if ($id) {
                $a    = $db->table('antrean')->where('id_antrean', $id)->get()->getRowArray();
                $info = ' Masuk ' . ($a['jenis_antrean'] === 'BESAR' ? 'Antrean Besar' : 'Antrean Reguler') . ' (' . $a['nomor_antrean'] . ').';
            }
        }

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui.' . $info);
>>>>>>> revisi-admin
    }

    public function antrean()
    {
<<<<<<< HEAD
        $db = \Config\Database::connect();

        // Diurutkan berdasarkan FIFO (waktu_masuk terawal)
        $rows = $db->table('antrean a')
            ->select('a.*, p.kode_pesanan, p.nama_pesanan, p.tipe_pesanan, pl.nama_lengkap as nama_pelanggan')
            ->join('pesanan p', 'p.id_pesanan = a.id_pesanan', 'left')
            ->join('pelanggan pl', 'pl.id_pelanggan = p.id_pelanggan', 'left')
            ->orderBy('a.waktu_masuk', 'ASC')
            ->get()
            ->getResultArray();

        $grouped = [
            'MENUNGGU'     => [],
            'DIKERJAKAN'   => [],
            'SIAP_DIAMBIL' => [],
            'SELESAI'      => [],
        ];

        foreach ($rows as $row) {
            $st = $row['status_antrean'] ?? 'MENUNGGU';
            if (isset($grouped[$st])) {
                $grouped[$st][] = $row;
            }
        }

        return view('admin/antrean', [
            'title'      => 'Antrean Produksi',
            'activeMenu' => 'antrean',
            'grouped'    => $grouped,
=======
        $svc = new AntreanService();

        return view('admin/antrean', [
            'title'         => 'Antrean Produksi',
            'activeMenu'    => 'antrean',
            'batasBesar'    => $svc->batasBesar(),
            'antreanReguler'=> $svc->daftarJalur('REGULER'),
            'antreanBesar'  => $svc->daftarJalur('BESAR'),
            'riwayatReguler'=> $svc->riwayatJalur('REGULER'),
            'riwayatBesar'  => $svc->riwayatJalur('BESAR'),
>>>>>>> revisi-admin
        ]);
    }

    public function updateStatusAntrean()
    {
        $idAntrean = (int) $this->request->getPost('id_antrean');
        $status    = (string) $this->request->getPost('status_antrean');

<<<<<<< HEAD
        $db   = \Config\Database::connect();
        $data = ['status_antrean' => $status];

        if ($status === 'DIKERJAKAN') {
            $data['waktu_mulai'] = date('Y-m-d H:i:s');
        } elseif ($status === 'SELESAI') {
            $data['waktu_selesai'] = date('Y-m-d H:i:s');
        }

        $db->table('antrean')->where('id_antrean', $idAntrean)->update($data);

        return redirect()->back()->with('success', 'Status antrean FIFO berhasil diubah menjadi ' . $status . '.');
=======
        if (! in_array($status, ['MENUNGGU', 'DIKERJAKAN', 'SIAP_DIAMBIL', 'SELESAI'], true)) {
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
        if ($status === 'DIKERJAKAN') {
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
>>>>>>> revisi-admin
    }

    public function pembayaran()
    {
        $db = \Config\Database::connect();

        $pembayaranList = $db->table('pembayaran pb')
<<<<<<< HEAD
            ->select('pb.*, p.kode_pesanan, pl.nama_lengkap as nama_pelanggan')
=======
            ->select('pb.*, p.kode_pesanan, COALESCE(pl.nama_lengkap, p.nama_pembeli) as nama_pelanggan')
>>>>>>> revisi-admin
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

            $db->table('pesanan')->where('id_pesanan', $pay['id_pesanan'])->update([
                'status_pembayaran' => $aksi === 'TERKONFIRMASI' ? 'LUNAS' : 'DIBATALKAN',
            ]);
        }

        return redirect()->back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }
}