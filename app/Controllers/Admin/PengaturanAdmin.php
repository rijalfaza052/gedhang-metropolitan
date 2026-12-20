<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PengaturanModel;
use CodeIgniter\HTTP\RedirectResponse;

class PengaturanAdmin extends BaseController
{
    public function index(): string
    {
        $model      = new PengaturanModel();
        $pengaturan = $model->ambilPengaturan();

        return view('admin/pengaturan', [
            'title'      => 'Pengaturan Toko - Admin Gedhang Metropolitan',
            'pengaturan' => $pengaturan,
        ]);
    }

    public function simpan(): RedirectResponse
    {
        $model = new PengaturanModel();
        $row   = $model->first();

        $data = [
            'nama_toko'     => trim((string) $this->request->getPost('nama_toko')),
            'alamat'        => trim((string) $this->request->getPost('alamat')),
            'jam_buka'      => trim((string) $this->request->getPost('jam_buka')),
            'no_wa'         => trim((string) $this->request->getPost('no_wa')),
            'info_aplikasi' => trim((string) $this->request->getPost('info_aplikasi')),
        ];

        if ($row) {
            $model->update($row['id'], $data);
        } else {
            $model->insert($data);
        }

        return redirect()->to(site_url('admin/pengaturan'))->with('sukses', 'Pengaturan toko berhasil disimpan.');
    }
}
