<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailPesananLayananModel extends Model
{
    protected $table         = 'detail_pesanan_layanan';
    protected $primaryKey    = 'id_detail_layanan';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'id_pesanan', 'id_layanan', 'panjang_cm', 'lebar_cm', 'jumlah_salinan',
        'harga_satuan', 'status_item', 'judul_pekerjaan', 'jumlah_halaman',
        'sub_total', 'spesifikasi_tambahan', 'catatan_pekerjaan', 'kuantitas_hitung',
    ];

    /** Item layanan sebuah pesanan beserta nama layanannya. */
    public function getByPesanan(int $idPesanan): array
    {
        return $this->select('detail_pesanan_layanan.*, layanan.nama_layanan')
            ->join('layanan', 'layanan.id_layanan = detail_pesanan_layanan.id_layanan', 'left')
            ->where('detail_pesanan_layanan.id_pesanan', $idPesanan)
            ->findAll();
    }
}