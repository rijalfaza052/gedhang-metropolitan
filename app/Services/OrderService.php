<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\DetailPesananModel;
use App\Models\PesananModel;
use Config\Database;
use Throwable;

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
        $idempotencyKey = trim((string) ($input['idempotency_key'] ?? ''));
        $lastIdemp      = session()->get('last_order_idempotency');
        if ($idempotencyKey !== '' && is_array($lastIdemp) && ($lastIdemp['key'] ?? '') === $idempotencyKey) {
            return [
                'ok'    => true,
                'kode'  => (string) $lastIdemp['kode'],
                'token' => (string) $lastIdemp['token'],
            ];
        }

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

        try {
            $db->transStart();

            $totalTerverifikasi = 0;
            $detailSiapSimpan   = [];

            // Row-level locking (FOR UPDATE) & hitung ulang harga di dalam transaksi ACID
            foreach ($items as $item) {
                $produkRow = $db->query(
                    'SELECT id, nama, aktif FROM produk WHERE id = ? FOR UPDATE',
                    [(int) $item['produk_id']]
                )->getRowArray();

                $produkAktif = $produkRow && ($produkRow['aktif'] === 't' || $produkRow['aktif'] === true || $produkRow['aktif'] === 'true');
                if (! $produkAktif) {
                    $db->transRollback();

                    return ['ok' => false, 'pesan' => 'Jenis olahan yang dipilih baru saja habis atau dinonaktifkan.'];
                }

                $menuRow = $db->query(
                    'SELECT id, nama, harga_m, harga_l, tersedia FROM menu WHERE id = ? FOR UPDATE',
                    [(int) $item['menu_id']]
                )->getRowArray();

                $menuTersedia = $menuRow && ($menuRow['tersedia'] === 't' || $menuRow['tersedia'] === true || $menuRow['tersedia'] === 'true');
                if (! $menuTersedia) {
                    $db->transRollback();

                    return ['ok' => false, 'pesan' => 'Varian ' . ($item['menu'] ?? 'menu') . ' baru saja habis. Silakan sesuaikan keranjang.'];
                }

                $ukuran      = (string) $item['ukuran'];
                $jumlah      = (int) $item['jumlah'];
                $hargaSatuan = $ukuran === 'L' ? (int) $menuRow['harga_l'] : (int) $menuRow['harga_m'];
                $subtotal    = $hargaSatuan * $jumlah;

                $totalTerverifikasi += $subtotal;
                $detailSiapSimpan[]  = [
                    'produk_id'    => (int) $produkRow['id'],
                    'menu_id'      => (int) $menuRow['id'],
                    'ukuran'       => $ukuran,
                    'jumlah'       => $jumlah,
                    'harga_satuan' => $hargaSatuan,
                    'subtotal'     => $subtotal,
                    'catatan'      => ($item['catatan'] ?? '') !== '' ? (string) $item['catatan'] : null,
                ];
            }

            $pesananId = $this->pesananModel->insert([
                'kode'         => $kode,
                'token_struk'  => $tokenStruk,
                'nama_pemesan' => $namaPemesan,
                'cara_ambil'   => $caraAmbil,
                'alamat_kirim' => implode(' | ', $barisInfo),
                'total'        => $totalTerverifikasi,
                'ongkir'       => null,
                'status'       => PesananModel::STATUS_MENUNGGU,
            ], true);

            if (! $pesananId) {
                $db->transRollback();

                return ['ok' => false, 'pesan' => 'Pesanan gagal disimpan. Silakan coba beberapa saat lagi.'];
            }

            foreach ($detailSiapSimpan as $baris) {
                $baris['pesanan_id'] = (int) $pesananId;
                $this->detailModel->insert($baris);
            }

            $db->transComplete();

            if (! $db->transStatus()) {
                log_message('error', 'Transaksi DB buatPesanan gagal untuk kode {kode}', ['kode' => $kode]);

                return ['ok' => false, 'pesan' => 'Sedang terjadi antrian sistem. Pesanan belum dibuat, silakan coba beberapa saat lagi.'];
            }
        } catch (Throwable $e) {
            log_message('error', 'Exception buatPesanan: {err}', ['err' => $e->getMessage()]);

            return ['ok' => false, 'pesan' => 'Terjadi kendala saat memproses pesanan. Mohon coba kembali sebentar lagi.'];
        }

        if ($idempotencyKey !== '') {
            session()->set('last_order_idempotency', [
                'key'   => $idempotencyKey,
                'kode'  => $kode,
                'token' => $tokenStruk,
            ]);
        }

        $this->cartService->kosongkan();

        return [
            'ok'    => true,
            'kode'  => $kode,
            'token' => $tokenStruk,
        ];
    }
}
