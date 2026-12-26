<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\MenuModel;
use App\Models\ProdukModel;

class Katalog extends BaseController
{
    public function index(): string
    {
        return $this->tampilkanKatalog(null);
    }

    public function produk(string $slug): string
    {
        return $this->tampilkanKatalog(strtolower(trim($slug)));
    }

    private function tampilkanKatalog(?string $slugProduk): string
    {
        $cached = cache()->remember('gm_katalog_data', 300, static function (): array {
            $produkModel = new ProdukModel();
            $menuModel   = new MenuModel();

            $daftarProduk = $produkModel->ambilProdukAktif();
            foreach ($daftarProduk as &$produk) {
                $slug           = strtolower((string) preg_replace('/\s+/', '-', trim($produk['nama'])));
                $produk['slug'] = $slug;

                if (empty($produk['foto_url'])) {
                    $produk['foto_url'] = "assets/images/produk/{$slug}.webp";
                }
            }
            unset($produk);

            $menuPerKelompok = $menuModel->ambilDikelompokkan();
            foreach ($menuPerKelompok as $kelompok => &$items) {
                foreach ($items as &$item) {
                    $foto = $menuModel->resolusiFoto($item);
                    $item['foto_path']     = $foto['path'];
                    $item['foto_fallback'] = $foto['fallback'];
                }
                unset($item);
            }
            unset($items);

            return [
                'daftarProduk'    => $daftarProduk,
                'menuPerKelompok' => $menuPerKelompok,
            ];
        });

        $daftarProduk    = $cached['daftarProduk'];
        $menuPerKelompok = $cached['menuPerKelompok'];
        $produkTerpilih  = null;

        foreach ($daftarProduk as $produk) {
            if ($slugProduk !== null && $slugProduk === $produk['slug']) {
                $produkTerpilih = $produk['id'];
                break;
            }
        }

        // Jika buka /menu biasa dan hanya ada produk aktif, biarkan pelanggan memilih (atau default jika URL /menu/slug)
        if ($produkTerpilih === null && count($daftarProduk) === 1) {
            $produkTerpilih = $daftarProduk[0]['id'];
        }

        $cartService  = new \App\Services\CartService();
        $keranjangMap = [];
        foreach ($cartService->ambilSemua() as $itemCart) {
            $comboKey = $itemCart['produk_id'] . '_' . $itemCart['menu_id'] . '_' . strtoupper((string) $itemCart['ukuran']);
            $keranjangMap[$comboKey] = [
                'key'    => (string) $itemCart['key'],
                'jumlah' => (int) $itemCart['jumlah'],
            ];
        }

        $data = $this->dataLayoutDasar('Katalog Menu - Gedhang Metropolitan');
        $data['daftarProduk']    = $daftarProduk;
        $data['produkTerpilih']  = $produkTerpilih;
        $data['menuPerKelompok'] = $menuPerKelompok;
        $data['keranjangMap']    = $keranjangMap;

        return view('katalog/index', $data);
    }
}