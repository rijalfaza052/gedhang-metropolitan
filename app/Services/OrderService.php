<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\DetailPesananModel;
use App\Models\PesananModel;
use Config\Database;

class OrderService
{
    private CartService $cartService;
    private JamBukaService $jamBukaService;
    private PesananModel $pesananModel;
    private DetailPesananModel $detailModel;

    public function __construct()
    {
        $this->cartService    = new CartService();
        $this->jamBukaService = new JamBukaService();
        $this->pesananModel   = new PesananModel();
        $this->detailModel    = new DetailPesananModel();
    }

    public function buatPesanan(array $input): array
    {
        $statusToko = $this->jamBukaService->cekStatus();
        if (! $statusToko['buka']) {
            return [
                'ok'    => false,
                'pesan' => 'Outlet sedang tutup (' . $statusToko['jam_operasional'] . '). Pesanan belum dapat diproses.',
            ];
        }

        $ringkasan = $this->cartService->ringkasan();
        $items     = $ringkasan['items'];
        if (empty($items)) {
            return ['ok' => false, 'pesan' => 'Keranjang belanja masih kosong.'];
        }

        $namaPemesan = trim((string) ($input['nama_pemesan'] ?? ''));
        $noHp        = trim((string) ($input['no_hp'] ?? ''));
        $caraAmbil   = trim((string) ($input['metode_pengambilan'] ?? 'ambil'));
        $alamat      = trim((string) ($input['alamat_kirim'] ?? ''));
        $patokan     = trim((string) ($input['patokan'] ?? ''));
        $catatan     = trim((string) ($input['catatan'] ?? ''));

        if ($namaPemesan === '' || $noHp === '') {
            return ['ok' => false, 'pesan' => 'Nama pemesan dan nomor WhatsApp wajib diisi.'];
        }

        if (! in_array($caraAmbil, ['ambil', 'gosend'], true)) {
            return ['ok' => false, 'pesan' => 'Metode pengambilan tidak valid.'];
        }

        if ($caraAmbil === 'gosend' && $alamat === '') {
            return ['ok' => false, 'pesan' => 'Alamat lengkap wajib diisi jika memilih Diantar GoSend.'];
        }

        // Gabungkan info kontak & catatan dengan rapi ke kolom alamat_kirim
        $barisInfo = ['WA: ' . $noHp];
        if ($caraAmbil === 'gosend') {
            $barisInfo[] = 'Alamat: ' . $alamat;
            if ($patokan !== '') {
                $barisInfo[] = 'Patokan: ' . $patokan;
            }
        }
        if ($catatan !== '') {
            $barisInfo[] = 'Catatan: ' . $catatan;
        }

        $kode       = 'GM-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
        $tokenStruk = bin2hex(random_bytes(24));

        $db = Database::connect();
        $db->transStart();

        $pesananId = $this->pesananModel->insert([
            'kode'         => $kode,
            'token_struk'  => $tokenStruk,
            'nama_pemesan' => $namaPemesan,
            'cara_ambil'   => $caraAmbil,
            'alamat_kirim' => implode(' | ', $barisInfo),
            'total'        => (int) $ringkasan['total_harga'],
            'ongkir'       => null,
            'status'       => PesananModel::STATUS_MENUNGGU,
        ], true);

        foreach ($items as $item) {
            $this->detailModel->insert([
                'pesanan_id'   => (int) $pesananId,
                'produk_id'    => (int) $item['produk_id'],
                'menu_id'      => (int) $item['menu_id'],
                'ukuran'       => (string) $item['ukuran'],
                'jumlah'       => (int) $item['jumlah'],
                'harga_satuan' => (int) $item['harga'],
                'subtotal'     => (int) $item['subtotal'],
            ]);
        }

        $db->transComplete();

        if (! $db->transStatus()) {
            return ['ok' => false, 'pesan' => 'Gagal menyimpan pesanan. Silakan coba lagi.'];
        }

        $this->cartService->kosongkan();

        return [
            'ok'    => true,
            'kode'  => $kode,
            'token' => $tokenStruk,
        ];
    }
}