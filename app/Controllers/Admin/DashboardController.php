<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        $totalPesanan = $db->table('pesanan')->countAllResults();

        $pendapatanRow = $db->table('pesanan')
            ->selectSum('total_bayar')
            ->where('status_pembayaran', 'LUNAS')
            ->get()
            ->getRowArray();
        $totalPendapatan = (float) ($pendapatanRow['total_bayar'] ?? 0);

        $antreanAktif = $db->table('antrean')
            ->whereIn('status_antrean', ['MENUNGGU', 'DIKERJAKAN'])
            ->countAllResults();

        $stokMenipis = $db->table('bahan_baku')
            ->where('stok <= stok_minimum', null, false)
            ->where('status_aktif', 1)
            ->orderBy('stok', 'ASC')
            ->get()
            ->getResultArray();

        $pesananTerbaru = $db->table('pesanan p')
            ->select('p.*, COALESCE(pl.nama_lengkap, p.nama_pembeli) as nama_pelanggan')
            ->join('pelanggan pl', 'pl.id_pelanggan = p.id_pelanggan', 'left')
            ->orderBy('p.waktu_pesan', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        // Grafik omzet 7 hari terakhir (dalam juta Rp) secara dinamis dari DB
        $namaHari        = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $chart7HariLabel = [];
        $chart7HariData  = [];
        for ($i = 6; $i >= 0; $i--) {
            $ts  = strtotime("-{$i} days");
            $tgl = date('Y-m-d', $ts);
            $chart7HariLabel[] = $namaHari[(int) date('w', $ts)] . ' ' . date('d/m', $ts);

            $row = $db->table('pesanan')
                ->selectSum('total_bayar')
                ->where('status_pembayaran', 'LUNAS')
                ->where('waktu_pesan >=', $tgl . ' 00:00:00')
                ->where('waktu_pesan <=', $tgl . ' 23:59:59')
                ->get()
                ->getRowArray();

            $chart7HariData[] = round(((float) ($row['total_bayar'] ?? 0)) / 1000000, 2);
        }

        // Statistik layanan terlaris dari DB
        $topLayanan = $db->table('detail_pesanan_layanan d')
            ->select('l.nama_layanan, COUNT(d.id_detail_layanan) AS total_item')
            ->join('layanan l', 'l.id_layanan = d.id_layanan', 'left')
            ->groupBy('d.id_layanan')
            ->orderBy('total_item', 'DESC')
            ->limit(5)
            ->get()
            ->getResultArray();

        $warnaPalette = ['#312E81', '#EC4899', '#06B6D4', '#F59E0B', '#10B981'];
        $totalItemAll = array_sum(array_column($topLayanan, 'total_item'));
        $layananStats = [];
        if ($totalItemAll > 0) {
            foreach ($topLayanan as $idx => $tl) {
                $layananStats[] = [
                    'nama'   => $tl['nama_layanan'] ?? 'Layanan',
                    'persen' => (int) round(((int) $tl['total_item'] / $totalItemAll) * 100),
                    'warna'  => $warnaPalette[$idx % count($warnaPalette)],
                ];
            }
        } else {
            $layananStats = [
                ['nama' => 'Print Dokumen & Jilid', 'persen' => 35, 'warna' => '#312E81'],
                ['nama' => 'Cetak Foto & Bingkai',  'persen' => 25, 'warna' => '#10B981'],
                ['nama' => 'Cetak Spanduk',         'persen' => 20, 'warna' => '#EC4899'],
                ['nama' => 'Cetak Undangan',        'persen' => 12, 'warna' => '#06B6D4'],
                ['nama' => 'Cetak Banner',          'persen' => 8,  'warna' => '#F59E0B'],
            ];
        }

        return view('admin/dashboard', [
            'title'           => 'Dashboard',
            'activeMenu'      => 'dashboard',
            'totalPesanan'    => $totalPesanan,
            'totalPendapatan' => $totalPendapatan,
            'antreanAktif'    => $antreanAktif,
            'stokMenipis'     => $stokMenipis,
            'pesananTerbaru'  => $pesananTerbaru,
            'chart7HariLabel' => json_encode($chart7HariLabel),
            'chart7HariData'  => json_encode($chart7HariData),
            'layananStats'    => $layananStats,
        ]);
    }

    public function comingSoon($modul = 'Modul')
    {
        return view('admin/coming_soon', [
            'title'      => $modul,
            'activeMenu' => strtolower($modul),
        ]);
    }
}