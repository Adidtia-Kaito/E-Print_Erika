<?php

namespace App\Controllers\Api\Pelanggan;

use App\Controllers\BaseController;
use App\Filters\JwtPelangganFilter;
use App\Models\DetailPesananLayananModel;
use App\Models\DetailPesananProdukModel;
use App\Models\PelangganModel;
use App\Models\PembayaranModel;
use App\Models\PesananModel;

class PembayaranController extends BaseController
{
    protected PesananModel $pesananModel;
    protected PembayaranModel $pembayaranModel;
    protected bool $midtransAvailable = false;

    public function __construct()
    {
        if (class_exists(\Midtrans\Config::class) && class_exists(\Midtrans\Snap::class)) {
            $cfg                               = config('Midtrans');
            \Midtrans\Config::$serverKey       = $cfg->serverKey;
            \Midtrans\Config::$isProduction    = $cfg->isProduction;
            \Midtrans\Config::$isSanitized     = $cfg->isSanitized;
            \Midtrans\Config::$is3ds           = $cfg->is3ds;
            $this->midtransAvailable           = true;
        }

        $this->pesananModel    = new PesananModel();
        $this->pembayaranModel = new PembayaranModel();
    }

    /**
     * POST api/pelanggan/pesanan/(:num)/bayar
     * Membuat (atau memakai ulang) Snap Token untuk pesanan milik pelanggan yang login.
     */
    public function token(int $idPesanan)
    {
        if (! $this->midtransAvailable) {
            return $this->json(
                false,
                'Gateway Midtrans belum terpasang (jalankan "composer require midtrans/midtrans-php"). Silakan gunakan metode bayar di toko / konfirmasi admin.',
                null,
                503
            );
        }

        // id pelanggan SELALU dari JWT, bukan dari input request
        $idPelanggan = JwtPelangganFilter::getIdPelanggan();

        $pesanan = $this->pesananModel
            ->where('id_pesanan', $idPesanan)
            ->where('id_pelanggan', $idPelanggan)
            ->first();

        if (! $pesanan) {
            return $this->json(false, 'Pesanan tidak ditemukan.', null, 404);
        }
        if ($pesanan['tipe_pesanan'] !== 'ONLINE') {
            return $this->json(false, 'Hanya pesanan online yang dapat dibayar lewat gateway.', null, 422);
        }
        if ($pesanan['status_pesanan'] === 'DIBATALKAN') {
            return $this->json(false, 'Pesanan sudah dibatalkan.', null, 422);
        }
        if ($pesanan['status_pembayaran'] === 'LUNAS') {
            return $this->json(false, 'Pesanan sudah dibayar.', null, 422);
        }

        $total = (int) round((float) $pesanan['total_bayar']);
        if ($total < 1) {
            return $this->json(false, 'Total tagihan tidak valid.', null, 422);
        }

        $clientKey = config('Midtrans')->clientKey;

        // Pakai ulang token yang masih aktif & nominalnya sama (hindari order_id ganda)
        $aktif = $this->pembayaranModel
            ->where('id_pesanan', $idPesanan)
            ->where('status_pembayaran', 'MENUNGGU_VERIFIKASI')
            ->where('token_pembayaran IS NOT NULL')
            ->where('waktu_dibuat >=', date('Y-m-d H:i:s', strtotime('-23 hours')))
            ->orderBy('id_pembayaran', 'DESC')
            ->first();

        if ($aktif && (int) round((float) $aktif['jumlah_tagihan']) === $total) {
            return $this->json(true, 'Token pembayaran tersedia.', [
                'snap_token'   => $aktif['token_pembayaran'],
                'redirect_url' => $aktif['url_pembayaran'],
                'order_id'     => $aktif['order_id_gateway'],
                'client_key'   => $clientKey,
            ]);
        }

        $pelanggan = (new PelangganModel())->find($idPelanggan);
        $items     = $this->buildItems($idPesanan, $total);
        $orderId   = $pesanan['kode_pesanan'] . '-' . time(); // unik tiap percobaan, maks 50 karakter

        $params = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => $total,
            ],
            'item_details'     => $items,
            'customer_details' => [
                'first_name' => $pelanggan['nama_lengkap'] ?? 'Pelanggan',
                'email'      => $pelanggan['email'] ?? null,
                'phone'      => $pelanggan['no_wa'] ?? ($pesanan['no_kontak'] ?? null),
            ],
            'expiry' => ['unit' => 'hours', 'duration' => 24],
        ];

        try {
            $snap = \Midtrans\Snap::createTransaction($params); // berisi token & redirect_url

            $this->pembayaranModel->insert([
                'id_pesanan'        => $idPesanan,
                'order_id_gateway'  => $orderId,
                'metode_pembayaran' => 'QRIS',
                'jumlah_tagihan'    => $total,
                'jumlah_dibayar'    => 0,
                'status_pembayaran' => 'MENUNGGU_VERIFIKASI',
                'token_pembayaran'  => $snap->token,
                'url_pembayaran'    => $snap->redirect_url,
            ]);

            $this->pesananModel->update($idPesanan, ['status_pembayaran' => 'MENUNGGU_VERIFIKASI']);

            return $this->json(true, 'Token pembayaran berhasil dibuat.', [
                'snap_token'   => $snap->token,
                'redirect_url' => $snap->redirect_url,
                'order_id'     => $orderId,
                'client_key'   => $clientKey,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Midtrans token error: ' . $e->getMessage());

            return $this->json(false, 'Gagal membuat transaksi pembayaran.', null, 500);
        }
    }

    /**
     * Rincian item Midtrans dari tabel detail. Total item dijamin sama dengan gross_amount.
     */
    private function buildItems(int $idPesanan, int $total): array
    {
        $items = [];

        foreach ((new DetailPesananLayananModel())->getByPesanan($idPesanan) as $d) {
            $items[] = [
                'id'       => 'L' . $d['id_detail_layanan'],
                'price'    => (int) round((float) $d['sub_total']),
                'quantity' => 1,
                'name'     => mb_substr($d['judul_pekerjaan'] ?: ($d['nama_layanan'] ?? 'Layanan cetak'), 0, 50),
            ];
        }

        foreach ((new DetailPesananProdukModel())->getByPesanan($idPesanan) as $d) {
            $items[] = [
                'id'       => 'P' . $d['id_detail_produk'],
                'price'    => (int) round((float) $d['sub_total']),
                'quantity' => 1,
                'name'     => mb_substr(($d['nama_produk'] ?? 'Produk ATK') . ' x' . $d['jumlah'], 0, 50),
            ];
        }

        $selisih = $total - array_sum(array_map(static fn ($i) => $i['price'] * $i['quantity'], $items));
        if ($selisih !== 0) {
            $items[] = [
                'id'       => 'ADJ',
                'price'    => $selisih,
                'quantity' => 1,
                'name'     => $selisih < 0 ? 'Diskon' : 'Biaya layanan',
            ];
        }

        return $items;
    }

    private function json(bool $status, string $message, $data = null, int $code = 200)
    {
        return $this->response->setStatusCode($code)->setJSON([
            'status'  => $status,
            'message' => $message,
            'data'    => $data,
        ]);
    }
}