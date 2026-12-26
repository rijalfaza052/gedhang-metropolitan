<?php

declare(strict_types=1);

namespace App\Commands;

use App\Models\PembayaranModel;
use App\Models\PesananModel;
use App\Services\MidtransService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class MidtransRekonsiliasi extends BaseCommand
{
    protected $group       = 'Gedhang';
    protected $name        = 'midtrans:rekonsiliasi';
    protected $description = 'Mengecek status pesanan Menunggu Pembayaran langsung ke API Midtrans.';

    public function run(array $params)
    {
        $pesananModel    = new PesananModel();
        $pembayaranModel = new PembayaranModel();
        $midtrans        = new MidtransService();

        $daftarPending = $pesananModel->where('status', PesananModel::STATUS_MENUNGGU)
            ->orderBy('id', 'DESC')
            ->findAll(50);

        if (empty($daftarPending)) {
            CLI::write('Tidak ada pesanan Menunggu Pembayaran.', 'green');

            return;
        }

        $db         = \Config\Database::connect();
        $tersinkron = 0;
        foreach ($daftarPending as $pesanan) {
            $hasil = $midtrans->cekStatusTransaksi((string) $pesanan['kode']);
            if (empty($hasil['ok']) || empty($hasil['lunas'])) {
                continue;
            }

            $grossInt = (int) round((float) ($hasil['gross_amount'] ?? 0));
            $currency = strtoupper((string) ($hasil['currency'] ?? 'IDR'));
            if ($grossInt !== (int) $pesanan['total'] || ($currency !== '' && $currency !== 'IDR')) {
                CLI::write("SKIP nominal/currency tidak cocok: {$pesanan['kode']}", 'red');
                continue;
            }
            if (($hasil['transaction_status'] ?? '') === 'capture' && ($hasil['fraud_status'] ?? '') !== '' && $hasil['fraud_status'] !== 'accept') {
                CLI::write("SKIP fraud_status bukan accept: {$pesanan['kode']}", 'red');
                continue;
            }

            $db->transStart();
            $db->table('pesanan')
                ->where('id', (int) $pesanan['id'])
                ->where('status', PesananModel::STATUS_MENUNGGU)
                ->update(['status' => PesananModel::STATUS_DIBAYAR]);

            if ($db->affectedRows() === 1) {
                if (! $pembayaranModel->cariBerdasarkanPesanan((int) $pesanan['id'])) {
                    $pembayaranModel->insert([
                        'pesanan_id'           => (int) $pesanan['id'],
                        'id_transaksi_gateway' => ($hasil['transaction_id'] ?? '') !== '' ? $hasil['transaction_id'] : null,
                        'metode'               => $hasil['payment_type'] ?? 'qris',
                        'jumlah'               => (int) $pesanan['total'],
                        'status'               => 'Lunas',
                        'dibayar_pada'         => date('Y-m-d H:i:s'),
                    ]);
                }
                $tersinkron++;
                CLI::write("Sinkron LUNAS: {$pesanan['kode']}", 'yellow');
            }
            $db->transComplete();
        }

        CLI::write("Selesai. Total pesanan tersinkron: {$tersinkron}", 'green');
    }
}
