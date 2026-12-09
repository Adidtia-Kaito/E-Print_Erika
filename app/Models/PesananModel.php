<?php

namespace App\Models;

use CodeIgniter\Model;

class PesananModel extends Model
{
    protected $table         = 'pesanan';
    protected $primaryKey    = 'id_pesanan';
    protected $returnType    = 'array';
    protected $useTimestamps = false; // tabel memakai dibuat_pada (default current_timestamp)

    protected $allowedFields = [
        'kode_pesanan', 'diskon', 'id_pelanggan', 'nama_pesanan', 'nama_pembeli', 'tipe_pesanan',
        'no_kontak', 'status_pesanan', 'status_pembayaran', 'id_admin', 'id_promo',
        'subtotal_layanan', 'subtotal_produk', 'total_bayar', 'alasan_batal',
        'biaya_gateway', 'catatan_pelanggan', 'waktu_pesan', 'estimasi_selesai',
        'waktu_siap', 'waktu_diambil', 'nama_pengambil',
    ];
}