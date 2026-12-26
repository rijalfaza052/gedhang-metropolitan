<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\PembayaranModel;
use App\Models\PesananModel;
use Config\Services;
use Throwable;

class MidtransService
{
    private string $serverKey;
    private string $clientKey;
    private bool $isProduction;

    public function __construct()
    {
        $this->serverKey    = (string) env('MIDTRANS_SERVER_KEY', '');
        $this->clientKey    = (string) env('MIDTRANS_CLIENT_KEY', '');
        $this->isProduction = filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN);
    }

    public function getClientKey(): string
    {
        return $this->clientKey;
    }

    public function getSnapJsUrl(): string
    {
        return $this->isProduction
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    public function buatSnapToken(array $pesanan, array $detail): array
    {
        if ($this->serverKey === '' || str_contains($this->serverKey, 'ISI_SERVER_KEY')) {
            return [
                'ok'    => false,
                'pesan' => 'MIDTRANS_SERVER_KEY Sandbox belum diisi di file .env.',
            ];
        }

        $items = [];
        foreach ($detail as $row) {
            $items[] = [
                'id'       => (string) $row['menu_id'],
                'price'    => (int) $row['harga_satuan'],
                'quantity' => (int) $row['jumlah'],
                'name'     => mb_substr($row['nama_produk'] . ' ' . $row['nama_menu'] . ' (' . $row['ukuran'] . ')', 0, 50),
            ];
        }

        $payload = [
            'transaction_details' => [
                'order_id'     => (string) $pesanan['kode'],
                'gross_amount' => (int) $pesanan['total'],
            ],
            'enabled_payments' => ['gopay', 'qris', 'shopeepay', 'other_qris'],
            'customer_details' => [
                'first_name' => (string) $pesanan['nama_pemesan'],
            ],
            'item_details' => $items,
        ];

        $endpoint = $this->isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $client    = Services::curlrequest();
        $jedaMicro = [300000, 700000];
        $lastError = 'Layanan pembayaran sedang sibuk. Silakan coba beberapa saat lagi.';

        for ($percobaan = 0; $percobaan < 3; $percobaan++) {
            try {
                $response = $client->post($endpoint, [
                    'headers' => [
                        'Accept'        => 'application/json',
                        'Content-Type'  => 'application/json',
                        'Authorization' => 'Basic ' . base64_encode($this->serverKey . ':'),
                    ],
                    'json'        => $payload,
                    'http_errors' => false,
                    // Verifikasi SSL selalu aktif secara default (termasuk Sandbox).
                    // Hanya dapat dimatikan secara eksplisit di environment non-produksi via MIDTRANS_SSL_VERIFY=false.
                    'verify'      => $this->sslVerifyAktif(),
                    'timeout'     => 8,
                ]);

                $status = $response->getStatusCode();
                $body   = json_decode((string) $response->getBody(), true);

                if ($status >= 200 && $status < 300 && ! empty($body['token'])) {
                    return [
                        'ok'         => true,
                        'snap_token' => (string) $body['token'],
                    ];
                }

                // Error 4xx (input/kunci salah) tidak perlu di-retry
                if ($status >= 400 && $status < 500) {
                    log_message('error', 'Midtrans Snap 4xx ({status}): {msg}', [
                        'status' => $status,
                        'msg'    => $body['error_messages'][0] ?? 'unknown',
                    ]);

                    return [
                        'ok'    => false,
                        'pesan' => 'Pembayaran QRIS sedang tidak dapat diproses. Silakan hubungi admin outlet.',
                    ];
                }

                $lastError = $body['error_messages'][0] ?? $lastError;
            } catch (Throwable $e) {
                log_message('error', 'Midtrans Snap retry #{n}: {err}', ['n' => $percobaan + 1, 'err' => $e->getMessage()]);
            }

            if ($percobaan < 2) {
                usleep($jedaMicro[$percobaan]);
            }
        }

        return [
            'ok'    => false,
            'pesan' => 'Koneksi ke layanan QRIS sedang lambat. Pesananmu tetap tersimpan, silakan klik Bayar Lagi sebentar lagi.',
        ];
    }

    public function verifikasiSignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        if (
            $this->serverKey === ''
            || str_contains($this->serverKey, 'ISI_SERVER_KEY')
            || $signatureKey === ''
        ) {
            return false;
        }

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);

        return hash_equals($expected, $signatureKey);
    }

    private function sslVerifyAktif(): bool
    {
        if ($this->isProduction) {
            return true;
        }

        return filter_var(env('MIDTRANS_SSL_VERIFY', true), FILTER_VALIDATE_BOOLEAN);
    }

    public function cekStatusTransaksi(string $orderId): array
    {
        if ($this->serverKey === '' || str_contains($this->serverKey, 'ISI_SERVER_KEY')) {
            return ['ok' => false, 'lunas' => false];
        }

        $orderIdEncoded = rawurlencode($orderId);
        $endpoint = $this->isProduction
            ? "https://api.midtrans.com/v2/{$orderIdEncoded}/status"
            : "https://api.sandbox.midtrans.com/v2/{$orderIdEncoded}/status";

        try {
            $client   = Services::curlrequest();
            $response = $client->get($endpoint, [
                'headers' => [
                    'Accept'        => 'application/json',
                    'Authorization' => 'Basic ' . base64_encode($this->serverKey . ':'),
                ],
                'http_errors' => false,
                'verify'      => $this->sslVerifyAktif(),
                'timeout'     => 10,
            ]);

            $body        = json_decode((string) $response->getBody(), true);
            $trxStatus   = (string) ($body['transaction_status'] ?? '');
            $fraudStatus = (string) ($body['fraud_status'] ?? '');
            $grossAmount = (string) ($body['gross_amount'] ?? '');
            $currency    = strtoupper((string) ($body['currency'] ?? 'IDR'));
            $captureOk   = $trxStatus !== 'capture' || $fraudStatus === '' || $fraudStatus === 'accept';
            $lunas       = in_array($trxStatus, ['settlement', 'capture'], true) && $captureOk;

            return [
                'ok'                 => $response->getStatusCode() === 200,
                'lunas'              => $lunas,
                'transaction_status' => $trxStatus,
                'fraud_status'       => $fraudStatus,
                'gross_amount'       => $grossAmount,
                'currency'           => $currency,
                'transaction_id'     => (string) ($body['transaction_id'] ?? ''),
                'payment_type'       => (string) ($body['payment_type'] ?? 'qris'),
            ];
        } catch (Throwable $e) {
            return ['ok' => false, 'lunas' => false];
        }
    }

    /**
     * Sinkronkan status pesanan langsung dengan API Midtrans jika masih Menunggu Pembayaran.
     */
    public function sinkronkanPesanan(array $pesanan): array
    {
        if (($pesanan['status'] ?? '') !== PesananModel::STATUS_MENUNGGU) {
            return $pesanan;
        }

        $cek = $this->cekStatusTransaksi((string) $pesanan['kode']);
        if (empty($cek['lunas']) || empty($cek['ok'])) {
            return $pesanan;
        }

        // Validasi nominal pembayaran, mata uang, dan fraud_status (untuk capture)
        $grossInt = (int) round((float) ($cek['gross_amount'] ?? 0));
        $currency = strtoupper((string) ($cek['currency'] ?? 'IDR'));
        if ($grossInt !== (int) $pesanan['total'] || ($currency !== '' && $currency !== 'IDR')) {
            log_message('warning', 'Midtrans sync nominal/currency tidak cocok untuk {kode}', ['kode' => $pesanan['kode']]);

            return $pesanan;
        }

        if (($cek['transaction_status'] ?? '') === 'capture' && ($cek['fraud_status'] ?? '') !== '' && $cek['fraud_status'] !== 'accept') {
            return $pesanan;
        }

        $db              = \Config\Database::connect();
        $pembayaranModel = new PembayaranModel();

        $db->transStart();
        $db->table('pesanan')
            ->where('id', (int) $pesanan['id'])
            ->where('status', PesananModel::STATUS_MENUNGGU)
            ->update(['status' => PesananModel::STATUS_DIBAYAR]);

        if ($db->affectedRows() === 1) {
            $pesanan['status'] = PesananModel::STATUS_DIBAYAR;

            if (! $pembayaranModel->cariBerdasarkanPesanan((int) $pesanan['id'])) {
                $pembayaranModel->insert([
                    'pesanan_id'           => (int) $pesanan['id'],
                    'id_transaksi_gateway' => ($cek['transaction_id'] ?? '') !== '' ? $cek['transaction_id'] : null,
                    'metode'               => $cek['payment_type'] ?? 'qris',
                    'jumlah'               => (int) $pesanan['total'],
                    'status'               => 'Lunas',
                    'dibayar_pada'         => date('Y-m-d H:i:s'),
                ]);
            }
        }
        $db->transComplete();

        return $pesanan;
    }
}