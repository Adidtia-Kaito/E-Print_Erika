<?php

namespace App\Libraries;

use CodeIgniter\Database\BaseConnection;
use RuntimeException;

/**
 * StokService — Mengelola pengurangan stok otomatis saat barang/layanan dibeli
 * serta pengembalian stok bila pesanan dibatalkan.
 */
class StokService
{
    private BaseConnection $db;

    public function __construct(?BaseConnection $db = null)
    {
        $this->db = $db ?? \Config\Database::connect();
    }

    /**
     * Kurangi stok produk ATK / Bingkai secara atomik & catat di mutasi_stok.
     */
    public function kurangiStokProduk(
        int $idProduk,
        int $jumlah,
        int $idPesanan,
        string $kodePesanan,
        float $hargaJualSatuan,
        string $namaPembeli,
        ?int $idAdmin = null
    ): void {
        if ($jumlah < 1) {
            return;
        }

        $produk = $this->db->table('produk')
            ->where('id_produk', $idProduk)
            ->get()
            ->getRowArray();

        if (! $produk) {
            throw new RuntimeException('Produk tidak ditemukan.');
        }

        $sebelum = (int) $produk['stok'];
        if ($sebelum < $jumlah) {
            throw new RuntimeException('Stok produk "' . $produk['nama_produk'] . '" tidak mencukupi (tersisa ' . $sebelum . ' ' . $produk['satuan'] . ').');
        }

        // Update atomik untuk mencegah stok minus pada transaksi bersamaan
        $this->db->query(
            'UPDATE produk SET stok = stok - ? WHERE id_produk = ? AND stok >= ?',
            [$jumlah, $idProduk, $jumlah]
        );
        if ($this->db->affectedRows() < 1) {
            throw new RuntimeException('Stok produk "' . $produk['nama_produk'] . '" baru saja habis atau tidak mencukupi.');
        }

        $sesudah = $sebelum - $jumlah;

        $this->db->table('mutasi_stok')->insert([
            'id_admin'          => $idAdmin,
            'id_pesanan'        => $idPesanan,
            'id_produk'         => $idProduk,
            'jumlah'            => $jumlah,
            'jenis_mutasi'      => 'KURANG',
            'stok_sebelum'      => $sebelum,
            'stok_sesudah'      => $sesudah,
            'waktu_mutasi'      => date('Y-m-d H:i:s'),
            'keterangan'        => $kodePesanan . ' - Penjualan ' . $produk['nama_produk'],
            'tujuan'            => 'TERJUAL',
            'harga_jual_satuan' => $hargaJualSatuan,
            'nama_pembeli'      => mb_substr($namaPembeli, 0, 100),
        ]);
    }

    /**
     * Kurangi stok bahan baku berdasarkan resep layanan_bahan (plus stok bingkai jika dipilih).
     */
    public function kurangiStokBahanDariLayanan(
        int $idLayanan,
        float $kuantitasHitung,
        int $jumlahSalinan,
        int $idPesanan,
        string $kodePesanan,
        ?int $idAdmin = null,
        bool $pakaiBingkai = false
    ): void {
        $resepList = $this->db->table('layanan_bahan')
            ->where('id_layanan', $idLayanan)
            ->get()
            ->getResultArray();

        foreach ($resepList as $resep) {
            $perUnit = (float) $resep['jumlah_pemakaian'];
            if ($perUnit <= 0) {
                continue;
            }
            $qtyKurang = (int) ceil($perUnit * max(1.0, $kuantitasHitung));
            if ($qtyKurang < 1) {
                continue;
            }
            $this->kurangiSatuBahan((int) $resep['id_bahan'], $qtyKurang, $idPesanan, $kodePesanan, $idAdmin);
        }

        // Jika pelanggan menambahkan opsi bingkai pada layanan Cetak Foto biasa, kurangi stok bahan bingkai
        if ($pakaiBingkai) {
            $bahanBingkai = $this->db->table('bahan_baku')
                ->where('kode_bahan', 'BHN-BKG')
                ->where('status_aktif', 1)
                ->get()
                ->getRowArray();

            if ($bahanBingkai) {
                // Pastikan tidak ganda jika BHN-BKG sudah ada di resep layanan_bahan
                $sudahDiResep = false;
                foreach ($resepList as $r) {
                    if ((int) $r['id_bahan'] === (int) $bahanBingkai['id_bahan']) {
                        $sudahDiResep = true;
                        break;
                    }
                }
                if (! $sudahDiResep) {
                    $this->kurangiSatuBahan((int) $bahanBingkai['id_bahan'], max(1, $jumlahSalinan), $idPesanan, $kodePesanan, $idAdmin);
                }
            }
        }
    }

    private function kurangiSatuBahan(
        int $idBahan,
        int $qtyKurang,
        int $idPesanan,
        string $kodePesanan,
        ?int $idAdmin
    ): void {
        $bahan = $this->db->table('bahan_baku')->where('id_bahan', $idBahan)->get()->getRowArray();
        if (! $bahan) {
            return;
        }

        $sebelum = (int) $bahan['stok'];
        if ($sebelum <= 0) {
            return;
        }
        $aktualKurang = min($sebelum, $qtyKurang);
        $sesudah      = $sebelum - $aktualKurang;

        $this->db->table('bahan_baku')->where('id_bahan', $idBahan)->update(['stok' => $sesudah]);
        $this->db->table('mutasi_stok')->insert([
            'id_admin'     => $idAdmin,
            'id_pesanan'   => $idPesanan,
            'id_bahan'     => $idBahan,
            'jumlah'       => $aktualKurang,
            'jenis_mutasi' => 'KURANG',
            'stok_sebelum' => $sebelum,
            'stok_sesudah' => $sesudah,
            'waktu_mutasi' => date('Y-m-d H:i:s'),
            'keterangan'   => $kodePesanan . ' - Pemakaian ' . $bahan['nama_bahan'],
            'tujuan'       => 'PRODUKSI',
        ]);
    }

    /**
     * Kembalikan stok produk & bahan baku saat pesanan dibatalkan (idempoten).
     */
    public function kembalikanStokPesananDibatalkan(int $idPesanan, ?int $idAdmin = null): void
    {
        // Cek apakah sudah pernah dikembalikan sebelumnya
        $sudahKembali = $this->db->table('mutasi_stok')
            ->where('id_pesanan', $idPesanan)
            ->where('jenis_mutasi', 'TAMBAH')
            ->like('keterangan', 'Pembatalan', 'after')
            ->countAllResults();

        if ($sudahKembali > 0) {
            return;
        }

        $mutasiKurang = $this->db->table('mutasi_stok')
            ->where('id_pesanan', $idPesanan)
            ->where('jenis_mutasi', 'KURANG')
            ->get()
            ->getResultArray();

        $now = date('Y-m-d H:i:s');

        foreach ($mutasiKurang as $m) {
            $qty = (int) $m['jumlah'];
            if ($qty < 1) {
                continue;
            }

            if (! empty($m['id_produk'])) {
                $p = $this->db->table('produk')->where('id_produk', (int) $m['id_produk'])->get()->getRowArray();
                if ($p) {
                    $sebelum = (int) $p['stok'];
                    $sesudah = $sebelum + $qty;
                    $this->db->table('produk')->where('id_produk', (int) $m['id_produk'])->update(['stok' => $sesudah]);
                    $this->db->table('mutasi_stok')->insert([
                        'id_admin'     => $idAdmin,
                        'id_pesanan'   => $idPesanan,
                        'id_produk'    => (int) $m['id_produk'],
                        'jumlah'       => $qty,
                        'jenis_mutasi' => 'TAMBAH',
                        'stok_sebelum' => $sebelum,
                        'stok_sesudah' => $sesudah,
                        'waktu_mutasi' => $now,
                        'keterangan'   => 'Pembatalan pesanan - kembalikan stok ' . $p['nama_produk'],
                        'tujuan'       => 'KOREKSI',
                    ]);
                }
            } elseif (! empty($m['id_bahan'])) {
                $b = $this->db->table('bahan_baku')->where('id_bahan', (int) $m['id_bahan'])->get()->getRowArray();
                if ($b) {
                    $sebelum = (int) $b['stok'];
                    $sesudah = $sebelum + $qty;
                    $this->db->table('bahan_baku')->where('id_bahan', (int) $m['id_bahan'])->update(['stok' => $sesudah]);
                    $this->db->table('mutasi_stok')->insert([
                        'id_admin'     => $idAdmin,
                        'id_pesanan'   => $idPesanan,
                        'id_bahan'     => (int) $m['id_bahan'],
                        'jumlah'       => $qty,
                        'jenis_mutasi' => 'TAMBAH',
                        'stok_sebelum' => $sebelum,
                        'stok_sesudah' => $sesudah,
                        'waktu_mutasi' => $now,
                        'keterangan'   => 'Pembatalan pesanan - kembalikan stok ' . $b['nama_bahan'],
                        'tujuan'       => 'KOREKSI',
                    ]);
                }
            }
        }
    }
}
