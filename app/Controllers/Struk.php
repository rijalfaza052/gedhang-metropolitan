<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\DetailPesananModel;
use App\Models\PembayaranModel;
use App\Models\PesananModel;
use App\Services\MidtransService;
use CodeIgniter\Exceptions\PageNotFoundException;

class Struk extends BaseController
{
    public function index(string $token): string
    {
        $pesananModel    = new PesananModel();
        $detailModel     = new DetailPesananModel();
        $pembayaranModel = new PembayaranModel();

        $pesanan = $pesananModel->cariDenganToken($token);
        if (! $pesanan) {
            throw PageNotFoundException::forPageNotFound('Struk pesanan tidak ditemukan.');
        }

        // Sinkronkan status langsung ke API Midtrans bila masih Menunggu Pembayaran (berguna di localhost)
        if ($pesanan['status'] === PesananModel::STATUS_MENUNGGU) {
            $midtrans = new MidtransService();
            $cek      = $midtrans->cekStatusTransaksi((string) $pesanan['kode']);
            if (! empty($cek['lunas'])) {
                $pesananModel->update($pesanan['id'], ['status' => PesananModel::STATUS_DIBAYAR]);
                $pesanan['status'] = PesananModel::STATUS_DIBAYAR;

                if (! $pembayaranModel->cariBerdasarkanPesanan((int) $pesanan['id'])) {
                    $pembayaranModel->insert([
                        'pesanan_id'           => (int) $pesanan['id'],
                        'id_transaksi_gateway' => $cek['transaction_id'] !== '' ? $cek['transaction_id'] : null,
                        'metode'               => $cek['payment_type'] ?? 'qris',
                        'jumlah'               => (int) $pesanan['total'],
                        'status'               => 'Lunas',
                        'dibayar_pada'         => date('Y-m-d H:i:s'),
                    ]);
                }
            }
        }

        $detail     = $detailModel->ambilBerdasarkanPesanan((int) $pesanan['id']);
        $pembayaran = $pembayaranModel->cariBerdasarkanPesanan((int) $pesanan['id']);

        $sudahLunas = ! in_array($pesanan['status'], [
            PesananModel::STATUS_MENUNGGU,
            PesananModel::STATUS_BATAL,
        ], true);

        $dataDasar = $this->dataLayoutDasar('Struk Pesanan ' . $pesanan['kode'] . ' - Gedhang Metropolitan');
        $noWa      = preg_replace('/[^0-9]/', '', (string) ($dataDasar['pengaturan']['no_wa'] ?? '628884889423'));

        $barisItem = [];
        foreach ($detail as $row) {
            $barisItem[] = sprintf(
                '- %dx %s (%s) Box %s = Rp%s',
                (int) $row['jumlah'],
                $row['nama_produk'],
                $row['nama_menu'],
                $row['ukuran'],
                number_format((int) $row['subtotal'], 0, ',', '.')
            );
        }

        $teksWa = "Halo Gedhang Metropolitan, saya sudah melakukan pemesanan:\n\n"
            . "Kode: {$pesanan['kode']}\n"
            . 'Status: ' . ($sudahLunas ? 'LUNAS' : $pesanan['status']) . "\n"
            . "Nama: {$pesanan['nama_pemesan']}\n"
            . 'Pengambilan: ' . ($pesanan['cara_ambil'] === 'gosend' ? 'Diantar GoSend' : 'Ambil di Tempat') . "\n"
            . (! empty($pesanan['alamat_kirim']) ? "Info: {$pesanan['alamat_kirim']}\n" : '')
            . "\nRincian:\n" . implode("\n", $barisItem) . "\n\n"
            . 'Total: Rp' . number_format((int) $pesanan['total'], 0, ',', '.');

        $data = array_merge($dataDasar, [
            'pesanan'    => $pesanan,
            'detail'     => $detail,
            'pembayaran' => $pembayaran,
            'sudahLunas' => $sudahLunas,
            'urlWa'      => 'https://wa.me/' . $noWa . '?text=' . rawurlencode($teksWa),
        ]);

        return view('struk/index', $data);
    }
}