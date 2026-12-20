<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MenuModel;
use CodeIgniter\HTTP\RedirectResponse;

class MenuAdmin extends BaseController
{
    public function index(): string
    {
        $menuModel = new MenuModel();
        $semuaMenu = $menuModel->orderBy('id', 'ASC')->findAll();

        return view('admin/menu_index', [
            'title'     => 'Kelola Menu - Admin Gedhang Metropolitan',
            'semuaMenu' => $semuaMenu,
        ]);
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

        return redirect()->to(site_url('admin/menu'))->with('sukses', 'Menu ' . $menu['nama'] . ' diperbarui.');
    }
}
