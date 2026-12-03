<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailPesananProdukModel extends Model
{
    protected $table         = 'detail_pesanan_produk';
    protected $primaryKey    = 'id_detail_produk';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = ['id_pesanan', 'id_produk', 'jumlah', 'harga_satuan', 'sub_total'];

    /** Item produk (ATK) sebuah pesanan beserta nama produknya. */
    public function getByPesanan(int $idPesanan): array
    {
        return $this->select('detail_pesanan_produk.*, produk.nama_produk')
            ->join('produk', 'produk.id_produk = detail_pesanan_produk.id_produk', 'left')
            ->where('detail_pesanan_produk.id_pesanan', $idPesanan)
            ->findAll();
    }
}