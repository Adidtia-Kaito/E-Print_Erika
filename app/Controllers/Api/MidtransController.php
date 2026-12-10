<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Libraries\AntreanService;
use App\Models\PembayaranModel;
use App\Models\PesananModel;
use Midtrans\Config as MidtransConfig;
use Midtrans\Notification;

class MidtransController extends BaseController
{
    /**
     * POST api/midtrans/notification  (webhook, TANPA filter JWT)
     */
    public function notification()
    {
        $cfg = config('Midtrans');
        MidtransConfig::$serverKey    = $cfg->serverKey;
        MidtransConfig::$isProduction = $cfg->isProduction;

        $payload       = $this->request->getJSON();
        $orderId       = is_object($payload) ? ($payload->order_id ?? null) : null;
        $transactionId = is_object($payload) ? ($payload->transaction_id ?? null) : null;

        if (! is_string($orderId) || $orderId === '' || ! is_string($transactionId) || $transactionId === '') {
            return $this->response->setStatusCode(400)->setJSON(['message' => 'invalid notification']);
        }

        $pembayaranModel = new PembayaranModel();
        $pembayaran      = $pembayaranModel->where('order_id_gateway', $orderId)->first();

        if (! $pembayaran) {
            log_message('info', 'Ignoring Midtrans notification for unknown order ' . $orderId);

            return $this->response->setJSON(['message' => 'ok']);
        }

        try {
            // Mengambil status asli dari server Midtrans, jadi aman dari notifikasi palsu
            $notif = new Notification();
            /** @var object $resp */
            $resp  = (object) $notif->getResponse();
        } catch (\Throwable $e) {
            log_message('warning', 'Midtrans notif invalid: ' . $e->getMessage());

            return $this->response->setStatusCode(400)->setJSON(['message' => 'invalid']);
        }

        if (($resp->order_id ?? null) !== $orderId) {
            log_message('warning', 'Midtrans order ID mismatch for notification ' . $orderId);

            return $this->response->setStatusCode(400)->setJSON(['message' => 'order mismatch']);
        }

        // Sudah terkonfirmasi: abaikan notifikasi susulan (idempoten)
        if ($pembayaran['status_pembayaran'] === 'TERKONFIRMASI') {
            return $this->response->setJSON(['message' => 'ok']);
        }

        // Nominal harus sama dengan tagihan
        if ((int) round((float) $resp->gross_amount) !== (int) round((float) $pembayaran['jumlah_tagihan'])) {
            log_message('error', 'Midtrans nominal tidak cocok untuk order ' . $resp->order_id);

            return $this->response->setStatusCode(400)->setJSON(['message' => 'amount mismatch']);
        }

        $trx   = $resp->transaction_status;
        $fraud = $resp->fraud_status ?? null;

        [$statusBayar, $statusPesananBayar] = match (true) {
            $trx === 'settlement',
            $trx === 'capture' && $fraud === 'accept'          => ['TERKONFIRMASI', 'LUNAS'],
            $trx === 'pending',
            $trx === 'capture' && $fraud === 'challenge'       => ['MENUNGGU_VERIFIKASI', 'MENUNGGU_VERIFIKASI'],
            in_array($trx, ['deny', 'cancel', 'failure'], true) => ['DIBATALKAN', 'BELUM_BAYAR'],
            $trx === 'expire'                                  => ['KEDALUWARSA', 'BELUM_BAYAR'],
            default                                            => [$pembayaran['status_pembayaran'], null],
        };

        $paymentType = $resp->payment_type ?? '';
        $va          = $resp->va_numbers[0]->va_number ?? ($resp->permata_va_number ?? ($resp->bill_key ?? null));
        $channel     = isset($resp->va_numbers[0]->bank)
            ? 'Virtual Account ' . strtoupper($resp->va_numbers[0]->bank)
            : strtoupper(str_replace('_', ' ', $paymentType));

        $update = [
            'status_pembayaran'    => $statusBayar,
            'metode_pembayaran'    => in_array($paymentType, ['bank_transfer', 'echannel', 'cstore'], true) ? 'TRANSFER_BANK' : 'QRIS',
            'nama_channel'         => mb_substr($channel, 0, 50),
            'id_transaksi_gateway' => $resp->transaction_id ?? null,
            'nomor_va'             => $va ? mb_substr((string) $va, 0, 30) : null,
        ];

        if ($statusBayar === 'TERKONFIRMASI') {
            $update['jumlah_dibayar'] = $resp->gross_amount;
            $update['waktu_dibayar']  = $resp->settlement_time ?? date('Y-m-d H:i:s');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $pembayaranModel->update($pembayaran['id_pembayaran'], $update);

        if ($statusPesananBayar !== null) {
            $pesananModel = new PesananModel();
            $pesananData  = [
                'status_pembayaran' => $statusPesananBayar,
            ];

            if ($statusBayar === 'TERKONFIRMASI') {
                $pesananSaatIni = $pesananModel->find($pembayaran['id_pesanan']);

                if ($pesananSaatIni && $pesananSaatIni['status_pesanan'] === 'MENUNGGU_KONFIRMASI') {
                    $pesananData['status_pesanan'] = 'SUDAH_DIBAYAR';
                }

                $antreanRow = $db->table('antrean')->where('id_pesanan', $pembayaran['id_pesanan'])->get()->getRowArray();
                if ($antreanRow) {
                    if ($antreanRow['status_antrean'] === 'MENUNGGU') {
                        $db->table('antrean')
                            ->where('id_antrean', $antreanRow['id_antrean'])
                            ->update(['status_antrean' => 'SUDAH_DIBAYAR']);
                    }
                } else {
                    $idAntrean = (new AntreanService($db))->buatUntukPesanan((int) $pembayaran['id_pesanan']);
                    if ($idAntrean) {
                        $db->table('antrean')
                            ->where('id_antrean', $idAntrean)
                            ->update(['status_antrean' => 'SUDAH_DIBAYAR']);
                    }
                }
            }

            $pesananModel->update($pembayaran['id_pesanan'], $pesananData);
        }

        $db->transComplete();

        if (! $db->transStatus()) {
            return $this->response->setStatusCode(500)->setJSON(['message' => 'db error']);
        }

        return $this->response->setJSON(['message' => 'ok']);
    }
}
