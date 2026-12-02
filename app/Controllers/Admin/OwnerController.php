<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;
<<<<<<< HEAD

class OwnerController extends BaseController
{
    public function laporan()
    {
        $db = \Config\Database::connect();

        $pendapatanRow = $db->table('pesanan')
            ->selectSum('total_bayar')
            ->where('status_pembayaran', 'LUNAS')
            ->get()
            ->getRowArray();
        $totalPendapatan = (float) ($pendapatanRow['total_bayar'] ?? 0);

        $totalPesanan = $db->table('pesanan')->countAllResults();

        $pembelianRow = $db->table('pembelian')
            ->selectSum('total_pembelian')
            ->get()
            ->getRowArray();
        $pengeluaran = (float) ($pembelianRow['total_pembelian'] ?? 0);

        $labaKotor = $totalPendapatan - $pengeluaran;

        $rekapLayanan = [
            ['nama' => 'Print Dokumen & Jilid', 'pesanan' => 172, 'pendapatan' => 19850000, 'porsi' => '41%'],
            ['nama' => 'Cetak Spanduk',         'pesanan' => 96,  'pendapatan' => 11700000, 'porsi' => '24%'],
            ['nama' => 'Cetak Undangan',        'pesanan' => 78,  'pendapatan' => 9240000,  'porsi' => '19%'],
            ['nama' => 'Cetak Banner',          'pesanan' => 66,  'pendapatan' => 7830000,  'porsi' => '16%'],
        ];

        return view('admin/laporan', [
            'title'           => 'Laporan Penjualan',
            'activeMenu'      => 'laporan',
            'totalPendapatan' => $totalPendapatan,
            'totalPesanan'    => $totalPesanan,
            'pengeluaran'     => $pengeluaran,
            'labaKotor'       => $labaKotor,
            'rekapLayanan'    => $rekapLayanan,
=======
use DateTimeImmutable;

class OwnerController extends BaseController
{
    private const BULAN = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    private const HARI  = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

    // ------------------------------------------------------------------
    //  LAPORAN (dengan filter hari / minggu / bulan / tahun / rentang)
    // ------------------------------------------------------------------

    public function laporan()
    {
        $periode = $this->tentukanPeriode();
        $data    = $this->ambilDataLaporan($periode['mulai'], $periode['selesai'], $periode['kelompok']);
        $sebelum = $this->ambilDataLaporan($periode['prev_mulai'], $periode['prev_selesai'], 'hari', true);

        return view('admin/laporan', [
            'title'      => 'Laporan Penjualan',
            'activeMenu' => 'laporan',
            'periode'    => $periode,
            'data'       => $data,
            'delta'      => [
                'pendapatan' => $this->hitungDelta($data['totalPendapatan'], $sebelum['totalPendapatan']),
                'pesanan'    => $this->hitungDelta($data['jumlahPesanan'], $sebelum['jumlahPesanan']),
                'pengeluaran'=> $this->hitungDelta($data['pengeluaran'], $sebelum['pengeluaran']),
                'laba'       => $this->hitungDelta($data['laba'], $sebelum['laba']),
            ],
            'queryString' => $this->queryFilter($periode),
>>>>>>> revisi-admin
        ]);
    }

    public function exportLaporan($format = 'excel')
    {
<<<<<<< HEAD
        $db    = \Config\Database::connect();
        $rows  = $db->table('pesanan')->orderBy('waktu_pesan', 'DESC')->get()->getResultArray();
        $filename = 'laporan-eprint-erika-' . date('Ymd-His') . ($format === 'pdf' ? '.html' : '.xls');

        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        echo "<table border='1'>";
        echo "<tr><th>Kode Pesanan</th><th>Nama Pesanan</th><th>Tipe</th><th>Status</th><th>Total Bayar</th><th>Waktu</th></tr>";
        foreach ($rows as $r) {
            echo "<tr>";
            echo "<td>" . esc($r['kode_pesanan']) . "</td>";
            echo "<td>" . esc($r['nama_pesanan']) . "</td>";
            echo "<td>" . esc($r['tipe_pesanan']) . "</td>";
            echo "<td>" . esc($r['status_pesanan']) . "</td>";
            echo "<td>" . esc($r['total_bayar']) . "</td>";
            echo "<td>" . esc($r['waktu_pesan']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        exit;
    }

=======
        $periode = $this->tentukanPeriode();
        $data    = $this->ambilDataLaporan($periode['mulai'], $periode['selesai'], $periode['kelompok']);
        $slug    = $periode['periode'] . '-' . date('Ymd-His');

        if ($format === 'pdf') {
            // Halaman siap cetak: otomatis membuka dialog print (Simpan sebagai PDF)
            return view('admin/laporan_cetak', [
                'title'   => 'Laporan Penjualan',
                'periode' => $periode,
                'data'    => $data,
            ]);
        }

        $html = view('admin/laporan_excel', ['periode' => $periode, 'data' => $data]);

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="laporan-eprint-erika-' . $slug . '.xls"')
            ->setBody("\xEF\xBB\xBF" . $html);
    }

    /**
     * Membaca parameter filter dan menerjemahkannya menjadi rentang waktu.
     */
    private function tentukanPeriode(): array
    {
        $jenis = (string) $this->request->getGet('periode');
        if (! in_array($jenis, ['harian', 'mingguan', 'bulanan', 'tahunan', 'rentang'], true)) {
            $jenis = 'bulanan';
        }

        $hariIni = new DateTimeImmutable('today');
        $input   = [
            'tanggal' => $hariIni->format('Y-m-d'),
            'minggu'  => $hariIni->format('o-\WW'),
            'bulan'   => $hariIni->format('Y-m'),
            'tahun'   => $hariIni->format('Y'),
            'dari'    => $hariIni->modify('first day of this month')->format('Y-m-d'),
            'sampai'  => $hariIni->format('Y-m-d'),
        ];

        switch ($jenis) {
            case 'harian':
                $tgl = $this->parseTanggal((string) $this->request->getGet('tanggal')) ?? $hariIni;
                $input['tanggal'] = $tgl->format('Y-m-d');
                $mulai   = $tgl;
                $selesai = $tgl;
                $label   = self::HARI[(int) $tgl->format('w')] . ', ' . $this->tglIndo($tgl);
                $kelompok = 'jam';
                break;

            case 'mingguan':
                $minggu = (string) $this->request->getGet('minggu');
                if (preg_match('/^(\d{4})-W(\d{2})$/', $minggu, $m) && (int) $m[2] >= 1 && (int) $m[2] <= 53) {
                    $mulai = $hariIni->setISODate((int) $m[1], (int) $m[2], 1);
                    $input['minggu'] = sprintf('%04d-W%02d', (int) $m[1], (int) $m[2]);
                } else {
                    $mulai = $hariIni->setISODate((int) $hariIni->format('o'), (int) $hariIni->format('W'), 1);
                }
                $selesai = $mulai->modify('+6 days');
                $label   = 'Minggu ke-' . $mulai->format('W') . ' (' . $this->tglIndo($mulai) . ' – ' . $this->tglIndo($selesai) . ')';
                $kelompok = 'hari';
                break;

            case 'tahunan':
                $tahun = (int) $this->request->getGet('tahun');
                if ($tahun < 2000 || $tahun > 2100) {
                    $tahun = (int) $hariIni->format('Y');
                }
                $input['tahun'] = (string) $tahun;
                $mulai   = new DateTimeImmutable($tahun . '-01-01');
                $selesai = new DateTimeImmutable($tahun . '-12-31');
                $label   = 'Tahun ' . $tahun;
                $kelompok = 'bulan';
                break;

            case 'rentang':
                $dari   = $this->parseTanggal((string) $this->request->getGet('dari')) ?? new DateTimeImmutable($input['dari']);
                $sampai = $this->parseTanggal((string) $this->request->getGet('sampai')) ?? $hariIni;
                if ($dari > $sampai) {
                    [$dari, $sampai] = [$sampai, $dari];
                }
                $input['dari']   = $dari->format('Y-m-d');
                $input['sampai'] = $sampai->format('Y-m-d');
                $mulai   = $dari;
                $selesai = $sampai;
                $label   = $this->tglIndo($dari) . ' – ' . $this->tglIndo($sampai);
                $selisih = (int) $dari->diff($sampai)->days + 1;
                $kelompok = $selisih === 1 ? 'jam' : ($selisih > 92 ? 'bulan' : 'hari');
                break;

            case 'bulanan':
            default:
                $bulan = (string) $this->request->getGet('bulan');
                if (preg_match('/^(\d{4})-(\d{2})$/', $bulan, $m) && (int) $m[2] >= 1 && (int) $m[2] <= 12) {
                    $mulai = new DateTimeImmutable($m[1] . '-' . $m[2] . '-01');
                    $input['bulan'] = $m[1] . '-' . $m[2];
                } else {
                    $mulai = $hariIni->modify('first day of this month');
                }
                $selesai = $mulai->modify('last day of this month');
                $label   = self::BULAN[(int) $mulai->format('n')] . ' ' . $mulai->format('Y');
                $kelompok = 'hari';
                break;
        }

        // Periode pembanding (sebelumnya) untuk persentase naik/turun
        if ($jenis === 'bulanan') {
            $prevMulai   = $mulai->modify('-1 month');
            $prevSelesai = $prevMulai->modify('last day of this month');
        } elseif ($jenis === 'tahunan') {
            $prevMulai   = $mulai->modify('-1 year');
            $prevSelesai = $selesai->modify('-1 year');
        } else {
            $panjang     = (int) $mulai->diff($selesai)->days + 1;
            $prevSelesai = $mulai->modify('-1 day');
            $prevMulai   = $prevSelesai->modify('-' . ($panjang - 1) . ' days');
        }

        return [
            'periode'      => $jenis,
            'label'        => $label,
            'input'        => $input,
            'kelompok'     => $kelompok,
            'mulai'        => $mulai->format('Y-m-d') . ' 00:00:00',
            'selesai'      => $selesai->format('Y-m-d') . ' 23:59:59',
            'prev_mulai'   => $prevMulai->format('Y-m-d') . ' 00:00:00',
            'prev_selesai' => $prevSelesai->format('Y-m-d') . ' 23:59:59',
            'prev_label'   => $this->tglIndo($prevMulai) . ' – ' . $this->tglIndo($prevSelesai),
        ];
    }

    private function parseTanggal(string $v): ?DateTimeImmutable
    {
        $d = DateTimeImmutable::createFromFormat('!Y-m-d', trim($v));

        return ($d && $d->format('Y-m-d') === trim($v)) ? $d : null;
    }

    private function tglIndo(DateTimeImmutable $d): string
    {
        return $d->format('j') . ' ' . self::BULAN[(int) $d->format('n')] . ' ' . $d->format('Y');
    }

    private function queryFilter(array $periode): string
    {
        $q = ['periode' => $periode['periode']];
        $i = $periode['input'];
        switch ($periode['periode']) {
            case 'harian':   $q['tanggal'] = $i['tanggal']; break;
            case 'mingguan': $q['minggu']  = $i['minggu'];  break;
            case 'bulanan':  $q['bulan']   = $i['bulan'];   break;
            case 'tahunan':  $q['tahun']   = $i['tahun'];   break;
            case 'rentang':  $q['dari'] = $i['dari']; $q['sampai'] = $i['sampai']; break;
        }

        return http_build_query($q);
    }

    private function hitungDelta(float $sekarang, float $sebelum): ?float
    {
        if ($sebelum == 0.0) {
            return $sekarang == 0.0 ? 0.0 : null; // null = tidak ada pembanding
        }

        return (($sekarang - $sebelum) / abs($sebelum)) * 100;
    }

    /**
     * Mengambil seluruh data laporan pada rentang waktu tertentu.
     * Pendapatan = pesanan LUNAS (bukan batal) + bahan baku yang dijual langsung.
     */
    private function ambilDataLaporan(string $mulai, string $selesai, string $kelompok, bool $ringkasSaja = false): array
    {
        $db = \Config\Database::connect();

        // 1. Pesanan lunas
        $pesananRows = $db->table('pesanan p')
            ->select('p.*, COALESCE(pl.nama_lengkap, p.nama_pembeli) AS nama_pelanggan, ad.nama_lengkap AS nama_kasir')
            ->join('pelanggan pl', 'pl.id_pelanggan = p.id_pelanggan', 'left')
            ->join('admin ad', 'ad.id_admin = p.id_admin', 'left')
            ->where('p.status_pembayaran', 'LUNAS')
            ->where('p.status_pesanan !=', 'DIBATALKAN')
            ->where('p.waktu_pesan >=', $mulai)
            ->where('p.waktu_pesan <=', $selesai)
            ->orderBy('p.waktu_pesan', 'DESC')
            ->get()
            ->getResultArray();

        $pendapatanPesanan = 0.0;
        foreach ($pesananRows as $r) {
            $pendapatanPesanan += (float) $r['total_bayar'];
        }

        // 2. Bahan baku yang terjual langsung ke pelanggan
        $bahanTerjual = $db->table('mutasi_stok m')
            ->select('m.*, b.nama_bahan, b.satuan')
            ->join('bahan_baku b', 'b.id_bahan = m.id_bahan')
            ->where('m.tujuan', 'TERJUAL')
            ->where('m.jenis_mutasi', 'KURANG')
            ->where('m.waktu_mutasi >=', $mulai)
            ->where('m.waktu_mutasi <=', $selesai)
            ->orderBy('m.waktu_mutasi', 'DESC')
            ->get()
            ->getResultArray();

        $pendapatanBahan = 0.0;
        foreach ($bahanTerjual as &$bt) {
            $bt['total'] = (float) $bt['jumlah'] * (float) ($bt['harga_jual_satuan'] ?? 0);
            $pendapatanBahan += $bt['total'];
        }
        unset($bt);

        // 3. Pengeluaran pembelian
        $pembelianRow = $db->table('pembelian')
            ->selectSum('total_pembelian')
            ->where('tanggal_pembelian >=', substr($mulai, 0, 10))
            ->where('tanggal_pembelian <=', substr($selesai, 0, 10))
            ->get()
            ->getRowArray();
        $pengeluaran = (float) ($pembelianRow['total_pembelian'] ?? 0);

        $totalPendapatan = $pendapatanPesanan + $pendapatanBahan;

        $hasil = [
            'pesananRows'       => $pesananRows,
            'bahanTerjual'      => $bahanTerjual,
            'pendapatanPesanan' => $pendapatanPesanan,
            'pendapatanBahan'   => $pendapatanBahan,
            'totalPendapatan'   => $totalPendapatan,
            'jumlahPesanan'     => count($pesananRows),
            'pengeluaran'       => $pengeluaran,
            'laba'              => $totalPendapatan - $pengeluaran,
        ];

        if ($ringkasSaja) {
            return $hasil;
        }

        // 4. Rekap per kategori layanan + produk ATK
        $layananRows = $db->table('detail_pesanan_layanan d')
            ->select('kl.nama_kategori, COUNT(DISTINCT p.id_pesanan) AS jumlah_pesanan, SUM(d.sub_total) AS pendapatan', false)
            ->join('pesanan p', 'p.id_pesanan = d.id_pesanan')
            ->join('layanan l', 'l.id_layanan = d.id_layanan')
            ->join('kategori_layanan kl', 'kl.id_kategori_layanan = l.id_kategori_layanan')
            ->where('p.status_pembayaran', 'LUNAS')
            ->where('p.status_pesanan !=', 'DIBATALKAN')
            ->where('p.waktu_pesan >=', $mulai)
            ->where('p.waktu_pesan <=', $selesai)
            ->groupBy('kl.id_kategori_layanan, kl.nama_kategori')
            ->orderBy('pendapatan', 'DESC')
            ->get()
            ->getResultArray();

        $produkRow = $db->table('detail_pesanan_produk dp')
            ->select('COUNT(DISTINCT p.id_pesanan) AS jumlah_pesanan, SUM(dp.sub_total) AS pendapatan', false)
            ->join('pesanan p', 'p.id_pesanan = dp.id_pesanan')
            ->where('p.status_pembayaran', 'LUNAS')
            ->where('p.status_pesanan !=', 'DIBATALKAN')
            ->where('p.waktu_pesan >=', $mulai)
            ->where('p.waktu_pesan <=', $selesai)
            ->get()
            ->getRowArray();

        $rekap = [];
        foreach ($layananRows as $r) {
            $rekap[] = ['nama' => $r['nama_kategori'], 'pesanan' => (int) $r['jumlah_pesanan'], 'pendapatan' => (float) $r['pendapatan']];
        }
        if (! empty($produkRow['jumlah_pesanan'])) {
            $rekap[] = ['nama' => 'Produk ATK', 'pesanan' => (int) $produkRow['jumlah_pesanan'], 'pendapatan' => (float) $produkRow['pendapatan']];
        }
        if ($pendapatanBahan > 0) {
            $rekap[] = ['nama' => 'Bahan Baku Terjual', 'pesanan' => count($bahanTerjual), 'pendapatan' => $pendapatanBahan];
        }
        $totalRekap = array_sum(array_column($rekap, 'pendapatan'));
        foreach ($rekap as &$rk) {
            $rk['porsi'] = $totalRekap > 0 ? round($rk['pendapatan'] / $totalRekap * 100, 1) : 0;
        }
        unset($rk);
        usort($rekap, static fn ($a, $b) => $b['pendapatan'] <=> $a['pendapatan']);
        $hasil['rekapLayanan'] = $rekap;

        // 5. Online vs Walk-in
        $perTipe = ['ONLINE' => ['jumlah' => 0, 'total' => 0.0], 'WALKIN' => ['jumlah' => 0, 'total' => 0.0]];
        foreach ($pesananRows as $r) {
            $t = $r['tipe_pesanan'] === 'WALKIN' ? 'WALKIN' : 'ONLINE';
            $perTipe[$t]['jumlah']++;
            $perTipe[$t]['total'] += (float) $r['total_bayar'];
        }
        $hasil['perTipe'] = $perTipe;

        // 6. Pemakaian bahan baku: produksi vs terjual
        $hasil['pemakaianBahan'] = $db->table('mutasi_stok m')
            ->select("b.nama_bahan, b.satuan,
                SUM(CASE WHEN m.tujuan = 'PRODUKSI' THEN m.jumlah ELSE 0 END) AS qty_produksi,
                SUM(CASE WHEN m.tujuan = 'TERJUAL' THEN m.jumlah ELSE 0 END) AS qty_terjual,
                SUM(CASE WHEN m.tujuan = 'TERJUAL' THEN m.jumlah * COALESCE(m.harga_jual_satuan, 0) ELSE 0 END) AS nilai_terjual", false)
            ->join('bahan_baku b', 'b.id_bahan = m.id_bahan')
            ->where('m.jenis_mutasi', 'KURANG')
            ->whereIn('m.tujuan', ['PRODUKSI', 'TERJUAL'])
            ->where('m.waktu_mutasi >=', $mulai)
            ->where('m.waktu_mutasi <=', $selesai)
            ->groupBy('b.id_bahan, b.nama_bahan, b.satuan')
            ->orderBy('b.nama_bahan', 'ASC')
            ->get()
            ->getResultArray();

        // 7. Tren pendapatan
        $hasil['tren'] = $this->susunTren($mulai, $selesai, $kelompok, $pesananRows, $bahanTerjual);

        return $hasil;
    }

    private function susunTren(string $mulai, string $selesai, string $kelompok, array $pesananRows, array $bahanTerjual): array
    {
        $bucket = [];
        $awal   = new DateTimeImmutable(substr($mulai, 0, 10));
        $akhir  = new DateTimeImmutable(substr($selesai, 0, 10));

        if ($kelompok === 'jam') {
            for ($h = 0; $h < 24; $h++) {
                $bucket[sprintf('%02d', $h)] = ['label' => sprintf('%02d:00', $h), 'nilai' => 0.0];
            }
            $kunci = static fn (string $w) => date('H', strtotime($w));
        } elseif ($kelompok === 'bulan') {
            for ($d = $awal->modify('first day of this month'); $d <= $akhir; $d = $d->modify('+1 month')) {
                $bucket[$d->format('Y-m')] = ['label' => substr(self::BULAN[(int) $d->format('n')], 0, 3) . ' ' . $d->format('y'), 'nilai' => 0.0];
            }
            $kunci = static fn (string $w) => date('Y-m', strtotime($w));
        } else {
            for ($d = $awal; $d <= $akhir; $d = $d->modify('+1 day')) {
                $bucket[$d->format('Y-m-d')] = ['label' => $d->format('d/m'), 'nilai' => 0.0];
            }
            $kunci = static fn (string $w) => date('Y-m-d', strtotime($w));
        }

        foreach ($pesananRows as $r) {
            $k = $kunci($r['waktu_pesan']);
            if (isset($bucket[$k])) {
                $bucket[$k]['nilai'] += (float) $r['total_bayar'];
            }
        }
        foreach ($bahanTerjual as $b) {
            $k = $kunci($b['waktu_mutasi']);
            if (isset($bucket[$k])) {
                $bucket[$k]['nilai'] += (float) $b['total'];
            }
        }

        return [
            'satuan' => $kelompok === 'jam' ? 'Per jam' : ($kelompok === 'bulan' ? 'Per bulan' : 'Per hari'),
            'labels' => array_column($bucket, 'label'),
            'values' => array_map(static fn ($b) => $b['nilai'], array_values($bucket)),
        ];
    }

    // ------------------------------------------------------------------
    //  PENGGUNA
    // ------------------------------------------------------------------

>>>>>>> revisi-admin
    public function pengguna()
    {
        $db = \Config\Database::connect();

        $adminList = $db->table('admin')->orderBy('id_admin', 'ASC')->get()->getResultArray();

        $pelangganList = $db->table('pelanggan pl')
            ->select('pl.*, COUNT(p.id_pesanan) as total_pesanan')
            ->join('pesanan p', 'p.id_pelanggan = pl.id_pelanggan', 'left')
            ->groupBy('pl.id_pelanggan')
            ->orderBy('pl.id_pelanggan', 'ASC')
            ->get()
            ->getResultArray();

        return view('admin/pengguna', [
            'title'         => 'Pengguna',
            'activeMenu'    => 'pengguna',
            'adminList'     => $adminList,
            'pelangganList' => $pelangganList,
        ]);
    }

    public function storeAdmin()
    {
<<<<<<< HEAD
        $model = new AdminModel();
        $model->insert([
            'username'     => trim((string) $this->request->getPost('username')),
            'nama_lengkap' => trim((string) $this->request->getPost('nama_lengkap')),
            'email'        => trim((string) $this->request->getPost('email')),
            'no_wa'        => trim((string) $this->request->getPost('no_wa')),
            'role'         => $this->request->getPost('role') === 'OWNER' ? 'OWNER' : 'ADMIN',
            'kata_sandi'   => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'status_aktif' => 1,
        ]);

        return redirect()->back()->with('success', 'Akun admin/owner baru berhasil ditambahkan.');
=======
        $model    = new AdminModel();
        $username = trim((string) $this->request->getPost('username'));
        $email    = trim((string) $this->request->getPost('email'));
        $role     = (string) $this->request->getPost('role');
        $password = (string) $this->request->getPost('password');

        if (! in_array($role, ['OWNER', 'ADMIN', 'KASIR'], true)) {
            $role = 'ADMIN';
        }
        if ($username === '' || $password === '') {
            return redirect()->back()->with('error', 'Username dan kata sandi wajib diisi.');
        }
        if ($model->where('username', $username)->first() || $model->where('email', $email)->first()) {
            return redirect()->back()->with('error', 'Username atau email sudah dipakai akun lain.');
        }

        $model->insert([
            'username'     => $username,
            'nama_lengkap' => trim((string) $this->request->getPost('nama_lengkap')),
            'email'        => $email,
            'no_wa'        => trim((string) $this->request->getPost('no_wa')),
            'role'         => $role,
            'kata_sandi'   => password_hash($password, PASSWORD_BCRYPT),
            'status_aktif' => 1,
        ]);

        return redirect()->back()->with('success', 'Akun ' . $role . ' baru berhasil ditambahkan.');
>>>>>>> revisi-admin
    }

    public function toggleStatusAdmin($id)
    {
        $model = new AdminModel();
        $admin = $model->find((int) $id);

        if ($admin) {
<<<<<<< HEAD
=======
            if ((int) $id === (int) session()->get('id_admin')) {
                return redirect()->back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
            }
>>>>>>> revisi-admin
            $statusBaru = (int) $admin['status_aktif'] === 1 ? 0 : 1;
            $model->update((int) $id, ['status_aktif' => $statusBaru]);
        }

        return redirect()->back()->with('success', 'Status akun berhasil diubah.');
    }
<<<<<<< HEAD
}
=======
}
>>>>>>> revisi-admin
