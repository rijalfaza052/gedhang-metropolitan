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
        $bagian = (string) $this->request->getPost('bagian');

        if ($bagian === 'hero') {
            $data = [
                'hero_judul'     => trim((string) $this->request->getPost('hero_judul')),
                'hero_tagline'   => trim((string) $this->request->getPost('hero_tagline')),
                'hero_deskripsi' => trim((string) $this->request->getPost('hero_deskripsi')),
            ];
            $pesan = 'Teks Hero Beranda berhasil disimpan.';
        } else {
            $data = [
                'nama_toko'     => trim((string) $this->request->getPost('nama_toko')),
                'alamat'        => trim((string) $this->request->getPost('alamat')),
                'jam_buka'      => trim((string) $this->request->getPost('jam_buka')),
                'no_wa'         => trim((string) $this->request->getPost('no_wa')),
                'info_aplikasi' => trim((string) $this->request->getPost('info_aplikasi')),
            ];
            $pesan = 'Pengaturan identitas toko berhasil disimpan.';
        }

        if ($row) {
            $model->update($row['id'], $data);
        } else {
            $model->insert($data);
        }
        cache()->delete('gm_beranda_data');
        cache()->delete('gm_katalog_data');

        return redirect()->to(site_url('admin/pengaturan'))->with('sukses', $pesan);
    }
}
