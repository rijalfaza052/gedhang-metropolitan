<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MenuModel;
use App\Models\ProdukModel;
use CodeIgniter\HTTP\RedirectResponse;

class MenuAdmin extends BaseController
{
    public function index(): string
    {
        $menuModel   = new MenuModel();
        $produkModel = new ProdukModel();

        return view('admin/menu_index', [
            'title'       => 'Kelola Menu - Admin Gedhang Metropolitan',
            'semuaProduk' => $produkModel->orderBy('id', 'ASC')->findAll(),
            'semuaMenu'   => $menuModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function simpanProduk(int $id): RedirectResponse
    {
        $produkModel = new ProdukModel();
        $produk      = $produkModel->find($id);

        if (! $produk) {
            return redirect()->to(site_url('admin/menu'))->with('error', 'Produk tidak ditemukan.');
        }

        $aktif = $this->request->getPost('aktif') === '1' ? 'true' : 'false';
        $produkModel->update($id, ['aktif' => $aktif]);
        cache()->delete('gm_beranda_data');
        cache()->delete('gm_katalog_data');

        return redirect()->to(site_url('admin/menu'))->with('sukses', 'Status olahan ' . $produk['nama'] . ' diperbarui.');
    }

    public function simpan(int $id): RedirectResponse
    {
        $menuModel = new MenuModel();
        $menu      = $menuModel->find($id);

        if (! $menu) {
            return redirect()->to(site_url('admin/menu'))->with('error', 'Menu tidak ditemukan.');
        }

        $hargaM   = max(1000, (int) $this->request->getPost('harga_m'));
        $hargaL   = max(1000, (int) $this->request->getPost('harga_l'));
        $tersedia = $this->request->getPost('tersedia') === '1' ? 'true' : 'false';

        $menuModel->update($id, [
            'harga_m'  => $hargaM,
            'harga_l'  => $hargaL,
            'tersedia' => $tersedia,
        ]);
        cache()->delete('gm_beranda_data');
        cache()->delete('gm_katalog_data');

        return redirect()->to(site_url('admin/menu'))->with('sukses', 'Menu ' . $menu['nama'] . ' diperbarui.');
    }
}
