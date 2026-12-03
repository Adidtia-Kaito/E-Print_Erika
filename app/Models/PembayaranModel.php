<?php

namespace App\Models;

use CodeIgniter\Model;

class PembayaranModel extends Model
{
    protected $table         = 'pembayaran';
    protected $primaryKey    = 'id_pembayaran';
    protected $returnType    = 'array';
    protected $useTimestamps = false; // memakai waktu_dibuat (default current_timestamp)

    protected $allowedFields = [
        'id_admin', 'order_id_gateway', 'id_pesanan', 'nama_channel',
        'metode_pembayaran', 'id_transaksi_gateway', 'nomor_va',
        'jumlah_tagihan', 'jumlah_dibayar', 'status_pembayaran',
        'token_pembayaran', 'url_pembayaran', 'bukti_pembayaran', 'waktu_dibayar',
    ];
}
