<?php

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;

/**
 * Logika antrean produksi 2 jalur.
 *
 *  - REGULER : pekerjaan yang siap HARI INI (durasi <= batas). Urutan: durasi
 *              paling singkat didahulukan (2 menit < 10 menit), jika durasi
 *              sama berlaku FIFO (waktu_masuk paling awal).
 *  - BESAR   : pekerjaan yang siap beberapa hari ke depan (durasi > batas).
 *              Urutan: estimasi_siap paling awal, lalu durasi, lalu FIFO.
 */
class AntreanService
{
    public const KUNCI_BATAS = 'batas_pekerjaan_besar_menit';
    public const BATAS_DEFAULT = 480; // 8 jam = 1 hari kerja

    private BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? \Config\Database::connect();
    }

    public function batasBesar(): int
    {
        $row = $this->db->table('pengaturan')->where('kunci', self::KUNCI_BATAS)->get()->getRowArray();

        return $row ? max(1, (int) $row['nilai']) : self::BATAS_DEFAULT;
    }

    public function simpanBatasBesar(int $menit): void
    {
        $menit = max(1, $menit);
        $ada   = $this->db->table('pengaturan')->where('kunci', self::KUNCI_BATAS)->countAllResults();

        if ($ada) {
            $this->db->table('pengaturan')->where('kunci', self::KUNCI_BATAS)->update(['nilai' => (string) $menit]);
        } else {
            $this->db->table('pengaturan')->insert([
                'kunci'      => self::KUNCI_BATAS,
                'nilai'      => (string) $menit,
                'keterangan' => 'Batas durasi (menit) antara Antrean Reguler dan Antrean Besar',
            ]);
        }

        // Klasifikasi ulang antrean yang belum dikerjakan
        $menunggu = $this->db->table('antrean')->whereIn('status_antrean', ['MENUNGGU', 'SUDAH_DIBAYAR'])->get()->getResultArray();
        foreach ($menunggu as $a) {
            $jenisBaru = $this->tentukanJenis((int) $a['durasi_menit'], $menit);
            if ($jenisBaru !== $a['jenis_antrean']) {
                $this->db->table('antrean')->where('id_antrean', $a['id_antrean'])->update([
                    'jenis_antrean'  => $jenisBaru,
                    'nomor_antrean'  => $this->nomorBerikutnya($jenisBaru),
                ]);
            }
        }
    }

    public function tentukanJenis(int $durasiMenit, ?int $batas = null): string
    {
        $batas ??= $this->batasBesar();

        return $durasiMenit > $batas ? 'BESAR' : 'REGULER';
    }

    /** Total estimasi durasi (menit) dari semua layanan di sebuah pesanan. */
    public function hitungDurasiPesanan(int $idPesanan): int
    {
        $row = $this->db->table('detail_pesanan_layanan d')
            ->select('SUM(l.estimasi_durasi_menit) AS total', false)
            ->join('layanan l', 'l.id_layanan = d.id_layanan')
            ->where('d.id_pesanan', $idPesanan)
            ->get()
            ->getRowArray();

        return (int) ($row['total'] ?? 0);
    }

    public function nomorBerikutnya(string $jenis): string
    {
        $prefix = $jenis === 'BESAR' ? 'B' : 'A';
        $rows   = $this->db->table('antrean')
            ->select('nomor_antrean')
            ->like('nomor_antrean', $prefix . '-', 'after')
            ->get()
            ->getResultArray();

        $maks = 0;
        foreach ($rows as $r) {
            $maks = max($maks, (int) substr($r['nomor_antrean'], 2));
        }

        return sprintf('%s-%03d', $prefix, $maks + 1);
    }

    /**
     * Membuat antrean untuk sebuah pesanan (idempoten: tidak membuat dobel).
     * Mengembalikan id_antrean, atau null jika pesanan tidak punya layanan cetak.
     */
    public function buatUntukPesanan(int $idPesanan, ?string $waktuMasuk = null): ?int
    {
        $sudah = $this->db->table('antrean')->where('id_pesanan', $idPesanan)->get()->getRowArray();
        if ($sudah) {
            return (int) $sudah['id_antrean'];
        }

        $durasi = $this->hitungDurasiPesanan($idPesanan);
        if ($durasi <= 0) {
            return null; // pesanan hanya produk ATK, tidak perlu antrean produksi
        }

        $waktuMasuk ??= date('Y-m-d H:i:s');
        $jenis       = $this->tentukanJenis($durasi);
        $estimasi    = date('Y-m-d H:i:s', strtotime($waktuMasuk) + ($durasi * 60));

        $this->db->table('antrean')->insert([
            'tanggal_antrean' => date('Y-m-d', strtotime($waktuMasuk)),
            'nomor_antrean'   => $this->nomorBerikutnya($jenis),
            'status_antrean'  => 'MENUNGGU',
            'jenis_antrean'   => $jenis,
            'durasi_menit'    => $durasi,
            'estimasi_siap'   => $estimasi,
            'waktu_masuk'     => $waktuMasuk,
            'id_pesanan'      => $idPesanan,
        ]);
        $idAntrean = (int) $this->db->insertID();

        $this->db->table('pesanan')
            ->where('id_pesanan', $idPesanan)
            ->where('estimasi_selesai IS NULL', null, false)
            ->update(['estimasi_selesai' => $estimasi]);

        return $idAntrean;
    }

    /**
     * Antrean aktif satu jalur, sudah terurut sesuai aturan.
     * Tiap baris diberi 'urutan' dan 'dimajukan' (true jika naik posisi
     * dibanding urutan FIFO murni karena durasinya lebih singkat).
     */
    public function daftarJalur(string $jenis): array
    {
        $builder = $this->db->table('antrean a')
            ->select('a.*, p.kode_pesanan, p.nama_pesanan, p.tipe_pesanan, p.nama_pembeli, p.status_pembayaran, pl.nama_lengkap AS nama_pelanggan')
            ->join('pesanan p', 'p.id_pesanan = a.id_pesanan', 'left')
            ->join('pelanggan pl', 'pl.id_pelanggan = p.id_pelanggan', 'left')
            ->where('a.jenis_antrean', $jenis)
            ->whereIn('a.status_antrean', ['MENUNGGU', 'SUDAH_DIBAYAR', 'DIKERJAKAN']);

        $builder->orderBy("(a.status_antrean = 'DIKERJAKAN')", 'DESC', false);
        $builder->orderBy("(a.status_antrean = 'SUDAH_DIBAYAR')", 'DESC', false);
        if ($jenis === 'BESAR') {
            $builder->orderBy('a.estimasi_siap', 'ASC');
        }
        $builder->orderBy('a.durasi_menit', 'ASC')->orderBy('a.waktu_masuk', 'ASC')->orderBy('a.id_antrean', 'ASC');

        $rows = $builder->get()->getResultArray();

        // Urutan FIFO murni (hanya yang belum dikerjakan) sebagai pembanding
        $fifo = array_values(array_filter($rows, static fn ($r) => in_array($r['status_antrean'], ['MENUNGGU', 'SUDAH_DIBAYAR'], true)));
        usort($fifo, static function ($a, $b) {
            return [$a['waktu_masuk'], $a['id_antrean']] <=> [$b['waktu_masuk'], $b['id_antrean']];
        });
        $posisiFifo = [];
        foreach ($fifo as $i => $r) {
            $posisiFifo[$r['id_antrean']] = $i;
        }

        $jumlahDikerjakan = count($rows) - count($fifo);

        $ringkasan = self::ringkasanItemByPesanan($this->db, array_column($rows, 'id_pesanan'));

        $nomor = 0;
        foreach ($rows as &$r) {
            $r['urutan']         = ++$nomor;
            $r['dimajukan']      = false;
            $r['item_ringkasan'] = $ringkasan[(int) $r['id_pesanan']] ?? null;
            if (in_array($r['status_antrean'], ['MENUNGGU', 'SUDAH_DIBAYAR'], true)) {
                $posisiBaru     = $nomor - 1 - $jumlahDikerjakan;
                $r['dimajukan'] = $posisiBaru < $posisiFifo[$r['id_antrean']];
            }
        }
        unset($r);

        return $rows;
    }

    /** Antrean yang sudah selesai dikerjakan (siap diambil / selesai) untuk satu jalur. */
    public function riwayatJalur(string $jenis, int $limit = 10): array
    {
        $rows = $this->db->table('antrean a')
            ->select('a.*, p.kode_pesanan, p.nama_pesanan, p.nama_pembeli, pl.nama_lengkap AS nama_pelanggan')
            ->join('pesanan p', 'p.id_pesanan = a.id_pesanan', 'left')
            ->join('pelanggan pl', 'pl.id_pelanggan = p.id_pelanggan', 'left')
            ->where('a.jenis_antrean', $jenis)
            ->whereIn('a.status_antrean', ['SIAP_DIAMBIL', 'SELESAI'])
            ->orderBy('a.waktu_masuk', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();

        $ringkasan = self::ringkasanItemByPesanan($this->db, array_column($rows, 'id_pesanan'));
        foreach ($rows as &$r) {
            $r['item_ringkasan'] = $ringkasan[(int) $r['id_pesanan']] ?? null;
        }
        unset($r);

        return $rows;
    }

    /**
     * Ambil ringkasan jumlah layanan, jumlah produk ATK, dan daftar rincian item per id_pesanan.
     *
     * @param list<int|string> $idPesananList
     * @return array<int, array{jumlah_layanan:int, total_qty_layanan:int, jumlah_produk:int, total_qty_produk:int, rincian:list<string>}>
     */
    public static function ringkasanItemByPesanan(BaseConnection $db, array $idPesananList): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $idPesananList), static fn (int $id): bool => $id > 0)));
        if ($ids === []) {
            return [];
        }

        $result = [];
        foreach ($ids as $id) {
            $result[$id] = [
                'jumlah_layanan'    => 0,
                'total_qty_layanan' => 0,
                'jumlah_produk'     => 0,
                'total_qty_produk'  => 0,
                'rincian'           => [],
            ];
        }

        $layananRows = $db->table('detail_pesanan_layanan d')
            ->select('d.id_pesanan, d.judul_pekerjaan, d.jumlah_halaman, d.jumlah_salinan, d.panjang_cm, d.lebar_cm, d.kuantitas_hitung, l.nama_layanan, l.satuan_hitung')
            ->join('layanan l', 'l.id_layanan = d.id_layanan', 'left')
            ->whereIn('d.id_pesanan', $ids)
            ->orderBy('d.id_detail_layanan', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($layananRows as $row) {
            $pid     = (int) $row['id_pesanan'];
            $salinan = max(1, (int) ($row['jumlah_salinan'] ?? 1));
            $halaman = max(1, (int) ($row['jumlah_halaman'] ?? 1));
            $qty     = max(1, (int) (($row['kuantitas_hitung'] ?? 0) ?: ($halaman * $salinan)));

            $result[$pid]['jumlah_layanan']++;
            $result[$pid]['total_qty_layanan'] += $qty;

            $nama   = $row['nama_layanan'] ?: ($row['judul_pekerjaan'] ?: 'Layanan');
            $satuan = $row['satuan_hitung'] ?: 'pcs';
            $p      = (float) ($row['panjang_cm'] ?? 0);
            $l      = (float) ($row['lebar_cm'] ?? 0);

            if ($p > 0 && $l > 0) {
                $result[$pid]['rincian'][] = sprintf('%s (%g×%g cm × %d)', $nama, $p, $l, $salinan);
            } else {
                $result[$pid]['rincian'][] = sprintf('%s (%d %s)', $nama, $qty, $satuan);
            }
        }

        $produkRows = $db->table('detail_pesanan_produk d')
            ->select('d.id_pesanan, d.jumlah, pr.nama_produk, pr.satuan')
            ->join('produk pr', 'pr.id_produk = d.id_produk', 'left')
            ->whereIn('d.id_pesanan', $ids)
            ->orderBy('d.id_detail_produk', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($produkRows as $row) {
            $pid    = (int) $row['id_pesanan'];
            $jumlah = max(1, (int) ($row['jumlah'] ?? 1));
            $nama   = $row['nama_produk'] ?: 'Produk ATK';
            $satuan = $row['satuan'] ?: 'pcs';

            $result[$pid]['jumlah_produk']++;
            $result[$pid]['total_qty_produk'] += $jumlah;
            $result[$pid]['rincian'][] = sprintf('%s × %d %s', $nama, $jumlah, $satuan);
        }

        return $result;
    }

    public static function formatDurasi(int $menit): string
    {
        if ($menit < 60) {
            return $menit . ' mnt';
        }
        if ($menit < 1440) {
            $j = intdiv($menit, 60);
            $m = $menit % 60;

            return $j . ' jam' . ($m ? ' ' . $m . ' mnt' : '');
        }
        $h = intdiv($menit, 1440);
        $j = intdiv($menit % 1440, 60);

        return $h . ' hari' . ($j ? ' ' . $j . ' jam' : '');
    }
}
