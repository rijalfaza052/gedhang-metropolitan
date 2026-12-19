<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\MenuModel;
use App\Models\ProdukModel;

class Beranda extends BaseController
{
    public function index(): string
    {
        $produkModel = new ProdukModel();
        $menuModel   = new MenuModel();

        $daftarProduk = $produkModel->ambilProdukAktif();
        foreach ($daftarProduk as &$produk) {
            if (empty($produk['foto_url'])) {
                $slug = strtolower((string) preg_replace('/\s+/', '-', trim($produk['nama'])));
                $produk['foto_url'] = "assets/images/produk/{$slug}.jpeg";
            }
        }
        unset($produk);

        $namaFavorit = ['Choco Cheese', 'Tiramisu Oreo', 'Matcha Milo', 'Cheese Oreo'];
        $menuFavorit = $menuModel->whereIn('nama', $namaFavorit)
            ->where('tersedia', 'true')
            ->orderBy('id', 'ASC')
            ->findAll();

        foreach ($menuFavorit as &$item) {
            $foto = $menuModel->resolusiFoto($item);
            $item['foto_path']     = $foto['path'];
            $item['foto_fallback'] = $foto['fallback'];
        }
        unset($item);

        $data = $this->dataLayoutDasar('Gedhang Metropolitan - Pisang Nugget & Pisang Lumpia');
        $data['headerDark']   = true;
        $data['daftarProduk'] = $daftarProduk;
        $data['menuFavorit']  = $menuFavorit;

        return view('beranda', $data);
    }
}