<?php

declare(strict_types=1);

namespace App\Services;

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

        try {
            $client   = Services::curlrequest();
            $response = $client->post($endpoint, [
                'headers' => [
                    'Accept'        => 'application/json',
                    'Content-Type'  => 'application/json',
                    'Authorization' => 'Basic ' . base64_encode($this->serverKey . ':'),
                ],
                'json'        => $payload,
                'http_errors' => false,
                'verify'      => $this->isProduction,
                'timeout'     => 15,
            ]);

            $body = json_decode((string) $response->getBody(), true);
            if ($response->getStatusCode() >= 200 && $response->getStatusCode() < 300 && ! empty($body['token'])) {
                return [
                    'ok'         => true,
                    'snap_token' => (string) $body['token'],
                ];
            }

            return [
                'ok'    => false,
                'pesan' => $body['error_messages'][0] ?? 'Gagal membuat transaksi Midtrans Snap.',
            ];
        } catch (Throwable $e) {
            return [
                'ok'    => false,
                'pesan' => 'Koneksi ke Midtrans gagal: ' . $e->getMessage(),
            ];
        }
    }

    public function verifikasiSignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);

        return hash_equals($expected, $signatureKey);
    }

    public function cekStatusTransaksi(string $orderId): array
    {
        if ($this->serverKey === '' || str_contains($this->serverKey, 'ISI_SERVER_KEY')) {
            return ['ok' => false, 'lunas' => false];
        }

        $endpoint = $this->isProduction
            ? "https://api.midtrans.com/v2/{$orderId}/status"
            : "https://api.sandbox.midtrans.com/v2/{$orderId}/status";

        try {
            $client   = Services::curlrequest();
            $response = $client->get($endpoint, [
                'headers' => [
                    'Accept'        => 'application/json',
                    'Authorization' => 'Basic ' . base64_encode($this->serverKey . ':'),
                ],
                'http_errors' => false,
                'verify'      => $this->isProduction,
                'timeout'     => 10,
            ]);

            $body      = json_decode((string) $response->getBody(), true);
            $trxStatus = (string) ($body['transaction_status'] ?? '');
            $lunas     = in_array($trxStatus, ['settlement', 'capture'], true);

            return [
                'ok'                 => $response->getStatusCode() === 200,
                'lunas'              => $lunas,
                'transaction_status' => $trxStatus,
                'transaction_id'     => (string) ($body['transaction_id'] ?? ''),
                'payment_type'       => (string) ($body['payment_type'] ?? 'qris'),
            ];
        } catch (Throwable $e) {
            return ['ok' => false, 'lunas' => false];
        }
    }
}