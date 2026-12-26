<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\PembayaranModel;
use App\Models\PesananModel;
use App\Services\MidtransService;
use CodeIgniter\HTTP\ResponseInterface;

class Webhook extends BaseController
{
    public function midtrans(): ResponseInterface
    {
        $payload = $this->request->getJSON(true);
        if (! is_array($payload)) {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'pesan' => 'Payload tidak valid']);
        }

        $orderId      = (string) ($payload['order_id'] ?? '');
        $statusCode   = (string) ($payload['status_code'] ?? '');
        $grossAmount  = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');
        $trxStatus    = (string) ($payload['transaction_status'] ?? '');
        $trxId        = (string) ($payload['transaction_id'] ?? '');
        $paymentType  = (string) ($payload['payment_type'] ?? 'qris');

        $midtrans = new MidtransService();
        if (! $midtrans->verifikasiSignature($orderId, $statusCode, $grossAmount, $signatureKey)) {
            return $this->response->setStatusCode(403)->setJSON(['ok' => false, 'pesan' => 'Signature tidak valid']);
        }

        $pesananModel = new PesananModel();
        $pesanan      = $pesananModel->cariDenganKode($orderId);
        if (! $pesanan) {
            return $this->response->setStatusCode(404)->setJSON(['ok' => false, 'pesan' => 'Pesanan tidak ditemukan']);
        }

        // Idempotent & state-machine guard: hanya izinkan transisi dari status Menunggu Pembayaran
        if ($pesanan['status'] !== PesananModel::STATUS_MENUNGGU) {
            return $this->response->setStatusCode(200)->setJSON(['ok' => true, 'pesan' => 'Sudah terproses']);
        }

        $fraudStatus = (string) ($payload['fraud_status'] ?? '');
        $currency    = strtoupper((string) ($payload['currency'] ?? 'IDR'));
        $db          = \Config\Database::connect();

        if (in_array($trxStatus, ['settlement', 'capture'], true)) {
            $grossInt = (int) round((float) $grossAmount);
            if ($grossInt !== (int) $pesanan['total'] || ($currency !== '' && $currency !== 'IDR')) {
                log_message('warning', 'Webhook Midtrans nominal/currency tidak cocok untuk {kode}', ['kode' => $orderId]);

                return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'pesan' => 'Nominal tidak sesuai']);
            }

            if ($trxStatus === 'capture' && $fraudStatus !== '' && $fraudStatus !== 'accept') {
                return $this->response->setStatusCode(200)->setJSON(['ok' => true, 'pesan' => 'Menunggu review fraud']);
            }

            $pembayaranModel = new PembayaranModel();

            $db->transStart();
            $db->table('pesanan')
                ->where('id', (int) $pesanan['id'])
                ->where('status', PesananModel::STATUS_MENUNGGU)
                ->update(['status' => PesananModel::STATUS_DIBAYAR]);

            if ($db->affectedRows() === 1) {
                $sudahAda  = $pembayaranModel->cariBerdasarkanPesanan((int) $pesanan['id']);
                $dataBayar = [
                    'pesanan_id'           => (int) $pesanan['id'],
                    'id_transaksi_gateway' => $trxId !== '' ? $trxId : null,
                    'metode'               => $paymentType,
                    'jumlah'               => (int) $pesanan['total'],
                    'status'               => 'Lunas',
                    'dibayar_pada'         => date('Y-m-d H:i:s'),
                ];

                if ($sudahAda) {
                    $pembayaranModel->update($sudahAda['id'], $dataBayar);
                } else {
                    $pembayaranModel->insert($dataBayar);
                }
            }
            $db->transComplete();
        } elseif (in_array($trxStatus, ['expire', 'cancel', 'deny'], true)) {
            $db->table('pesanan')
                ->where('id', (int) $pesanan['id'])
                ->where('status', PesananModel::STATUS_MENUNGGU)
                ->update(['status' => PesananModel::STATUS_BATAL]);
        }

        return $this->response->setStatusCode(200)->setJSON(['ok' => true]);
    }
}