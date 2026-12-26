<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\MenuModel;
use App\Models\ProdukModel;

class CartService
{
    public const SESSION_KEY      = 'keranjang';
    public const MAKS_PER_ITEM    = 50;
    public const MAKS_ITEM_BERBEDA = 25;

    private ProdukModel $produkModel;
    private MenuModel $menuModel;

    public function __construct()
    {
        $this->produkModel = new ProdukModel();
        $this->menuModel   = new MenuModel();
    }

    public function ambilSemua(): array
    {
        $keranjang = session()->get(self::SESSION_KEY) ?? [];

        return array_values($keranjang);
    }

    public function ringkasan(): array
    {
        $items      = $this->ambilSemua();
        $totalItem  = 0;
        $totalHarga = 0;

        foreach ($items as &$item) {
            $jumlah           = (int) ($item['jumlah'] ?? 0);
            $harga            = (int) ($item['harga'] ?? 0);
            $item['subtotal'] = $jumlah * $harga;
            $totalItem       += $jumlah;
            $totalHarga      += $item['subtotal'];
        }
        unset($item);

        return [
            'items'       => $items,
            'total_item'  => $totalItem,
            'total_harga' => $totalHarga,
        ];
    }

    public function tambah(int $produkId, int $menuId, string $ukuran, int $jumlah, string $catatan = ''): array
    {
        $ukuran = strtoupper(trim($ukuran));
        if (! in_array($ukuran, ['M', 'L'], true)) {
            return ['ok' => false, 'pesan' => 'Ukuran box harus M atau L.'];
        }

        if ($jumlah < 1 || $jumlah > self::MAKS_PER_ITEM) {
            return ['ok' => false, 'pesan' => 'Jumlah pesanan per item harus 1 sampai 50 box.'];
        }

        $produk = $this->produkModel->where('aktif', 'true')->find($produkId);
        if (! $produk) {
            return ['ok' => false, 'pesan' => 'Jenis produk tidak ditemukan atau sedang nonaktif.'];
        }

        $menu = $this->menuModel->where('tersedia', 'true')->find($menuId);
        if (! $menu) {
            return ['ok' => false, 'pesan' => 'Varian menu tidak ditemukan atau sedang habis.'];
        }

        $catatanBersih = mb_substr(trim($catatan), 0, 150);
        $hargaSatuan   = $ukuran === 'L' ? (int) $menu['harga_l'] : (int) $menu['harga_m'];
        $foto          = $this->menuModel->resolusiFoto($menu);
        $key           = $this->hitungKey($produkId, $menuId, $ukuran, $catatanBersih);

        $keranjang = session()->get(self::SESSION_KEY) ?? [];

        if (! isset($keranjang[$key]) && count($keranjang) >= self::MAKS_ITEM_BERBEDA) {
            return ['ok' => false, 'pesan' => 'Maksimal ' . self::MAKS_ITEM_BERBEDA . ' jenis varian berbeda dalam satu pesanan.'];
        }

        if (isset($keranjang[$key])) {
            $jumlahBaru = min(self::MAKS_PER_ITEM, (int) $keranjang[$key]['jumlah'] + $jumlah);
            $keranjang[$key]['jumlah']   = $jumlahBaru;
            $keranjang[$key]['harga']    = $hargaSatuan;
            $keranjang[$key]['subtotal'] = $jumlahBaru * $hargaSatuan;
        } else {
            $keranjang[$key] = [
                'key'       => $key,
                'produk_id' => (int) $produk['id'],
                'produk'    => $produk['nama'],
                'menu_id'   => (int) $menu['id'],
                'menu'      => $menu['nama'],
                'kelompok'  => $menu['kelompok'],
                'ukuran'    => $ukuran,
                'harga'     => $hargaSatuan,
                'jumlah'    => $jumlah,
                'subtotal'  => $jumlah * $hargaSatuan,
                'catatan'   => $catatanBersih,
                'foto_path' => $foto['path'],
            ];
        }

        session()->set(self::SESSION_KEY, $keranjang);

        return [
            'ok'     => true,
            'pesan'  => "{$produk['nama']} {$menu['nama']} (Box {$ukuran}) masuk ke keranjang.",
            'key'    => $key,
            'jumlah' => (int) $keranjang[$key]['jumlah'],
        ];
    }

    public function ubahJumlah(string $key, int $jumlah): void
    {
        $keranjang = session()->get(self::SESSION_KEY) ?? [];
        if (! isset($keranjang[$key])) {
            return;
        }

        if ($jumlah <= 0) {
            unset($keranjang[$key]);
        } else {
            $jumlahValid               = min(self::MAKS_PER_ITEM, $jumlah);
            $keranjang[$key]['jumlah'] = $jumlahValid;
            $keranjang[$key]['subtotal'] = $jumlahValid * (int) $keranjang[$key]['harga'];
        }

        session()->set(self::SESSION_KEY, $keranjang);
    }

    public function hapus(string $key): void
    {
        $keranjang = session()->get(self::SESSION_KEY) ?? [];
        unset($keranjang[$key]);
        session()->set(self::SESSION_KEY, $keranjang);
    }

    public function kosongkan(): void
    {
        session()->remove(self::SESSION_KEY);
    }

    private function hitungKey(int $produkId, int $menuId, string $ukuran, string $catatan = ''): string
    {
        $hashCatatan = $catatan !== '' ? '_' . substr(md5(strtolower($catatan)), 0, 8) : '';

        return "{$produkId}_{$menuId}_{$ukuran}{$hashCatatan}";
    }
}