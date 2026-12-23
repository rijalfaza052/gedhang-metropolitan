<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MenuModel;
use App\Models\ProdukModel;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\HTTP\RedirectResponse;

class MenuAdmin extends BaseController
{
    private const FOLDER_UPLOAD = 'uploads/menu';
    private const MAKS_UKURAN_BYTE = 5242880; // 5 MB

    public function index(): string
    {
        $menuModel   = new MenuModel();
        $produkModel = new ProdukModel();

        $semuaMenu = $menuModel->orderBy('id', 'ASC')->findAll();
        foreach ($semuaMenu as &$m) {
            $foto           = $menuModel->resolusiFoto($m);
            $m['foto_path'] = $foto['path'];
        }
        unset($m);

        return view('admin/menu_index', [
            'title'       => 'Kelola Menu - Admin Gedhang Metropolitan',
            'semuaProduk' => $produkModel->orderBy('id', 'ASC')->findAll(),
            'semuaMenu'   => $semuaMenu,
            'kelompokList' => MenuModel::KELOMPOK_URUTAN,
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

    public function tambah(): RedirectResponse
    {
        $kelompok = trim((string) $this->request->getPost('kelompok'));
        $nama     = trim((string) $this->request->getPost('nama'));
        $hargaM   = max(1000, (int) $this->request->getPost('harga_m'));
        $hargaL   = max(1000, (int) $this->request->getPost('harga_l'));
        $tersedia = $this->request->getPost('tersedia') === '1' ? 'true' : 'false';

        if (! in_array($kelompok, MenuModel::KELOMPOK_URUTAN, true) || $nama === '') {
            return redirect()->to(site_url('admin/menu'))->with('error', 'Kelompok dan nama varian wajib diisi.');
        }

        $fotoUrl = null;
        $file    = $this->request->getFile('foto');
        if ($file instanceof UploadedFile && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $hasilUpload = $this->prosesUploadFoto($file);
            if (! $hasilUpload['ok']) {
                return redirect()->to(site_url('admin/menu'))->with('error', $hasilUpload['pesan']);
            }
            $fotoUrl = $hasilUpload['path'];
        }

        $menuModel = new MenuModel();
        $menuModel->insert([
            'kelompok' => $kelompok,
            'nama'     => $nama,
            'harga_m'  => $hargaM,
            'harga_l'  => $hargaL,
            'tersedia' => $tersedia,
            'foto_url' => $fotoUrl,
        ]);

        cache()->delete('gm_beranda_data');
        cache()->delete('gm_katalog_data');

        return redirect()->to(site_url('admin/menu'))->with('sukses', 'Menu baru ' . $nama . ' berhasil ditambahkan.');
    }

    public function simpan(int $id): RedirectResponse
    {
        $menuModel = new MenuModel();
        $menu      = $menuModel->find($id);

        if (! $menu) {
            return redirect()->to(site_url('admin/menu'))->with('error', 'Menu tidak ditemukan.');
        }

        $kelompok = trim((string) $this->request->getPost('kelompok'));
        $nama     = trim((string) $this->request->getPost('nama'));
        $hargaM   = max(1000, (int) $this->request->getPost('harga_m'));
        $hargaL   = max(1000, (int) $this->request->getPost('harga_l'));
        $tersedia = $this->request->getPost('tersedia') === '1' ? 'true' : 'false';

        // Validasi kelompok dan nama
        if (! in_array($kelompok, MenuModel::KELOMPOK_URUTAN, true) || $nama === '') {
            return redirect()->to(site_url('admin/menu'))->with('error', 'Kelompok dan nama varian wajib diisi.');
        }

        $dataUpdate = [
            'kelompok' => $kelompok,
            'nama'     => $nama,
            'harga_m'  => $hargaM,
            'harga_l'  => $hargaL,
            'tersedia' => $tersedia,
        ];

        $file = $this->request->getFile('foto');
        if ($file instanceof UploadedFile && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $hasilUpload = $this->prosesUploadFoto($file);
            if (! $hasilUpload['ok']) {
                return redirect()->to(site_url('admin/menu'))->with('error', $hasilUpload['pesan']);
            }

            // Hapus foto lama hanya jika berasal dari folder uploads/menu/ (bukan foto default/seeder)
            $fotoLama = (string) ($menu['foto_url'] ?? '');
            if ($fotoLama !== '' && str_starts_with($fotoLama, self::FOLDER_UPLOAD . '/') && is_file(FCPATH . $fotoLama)) {
                @unlink(FCPATH . $fotoLama);
            }

            $dataUpdate['foto_url'] = $hasilUpload['path'];
        }

        $menuModel->update($id, $dataUpdate);
        cache()->delete('gm_beranda_data');
        cache()->delete('gm_katalog_data');

        return redirect()->to(site_url('admin/menu'))->with('sukses', 'Menu ' . $nama . ' diperbarui.');
    }

    public function hapus(int $id): RedirectResponse
    {
        $menuModel = new MenuModel();
        $menu      = $menuModel->find($id);

        if (! $menu) {
            return redirect()->to(site_url('admin/menu'))->with('error', 'Menu tidak ditemukan.');
        }

        $namaMenu = $menu['nama'];

        try {
            // Hapus foto menu jika ada di folder uploads/menu/
            $fotoUrl = (string) ($menu['foto_url'] ?? '');
            if ($fotoUrl !== '' && str_starts_with($fotoUrl, self::FOLDER_UPLOAD . '/') && is_file(FCPATH . $fotoUrl)) {
                @unlink(FCPATH . $fotoUrl);
            }

            // Hapus menu dari database
            $menuModel->delete($id);

            // Invalidate cache
            cache()->delete('gm_beranda_data');
            cache()->delete('gm_katalog_data');

            return redirect()->to(site_url('admin/menu'))->with('sukses', 'Menu ' . $namaMenu . ' berhasil dihapus.');
        } catch (\Exception $e) {
            // Handle foreign key constraint atau error lainnya
            $pesan = 'Gagal menghapus menu. ';
            if (str_contains($e->getMessage(), 'foreign key')) {
                $pesan .= 'Menu masih terhubung dengan data transaksi atau keranjang.';
            } else {
                $pesan .= 'Silakan coba lagi.';
            }

            return redirect()->to(site_url('admin/menu'))->with('error', $pesan);
        }
    }

    private function prosesUploadFoto(UploadedFile $file): array
    {
        if (! $file->isValid() || $file->hasMoved()) {
            return ['ok' => false, 'pesan' => 'File gambar gagal diunggah.'];
        }

        $ekstensi = strtolower((string) $file->getClientExtension());
        if (! in_array($ekstensi, ['jpg', 'jpeg', 'png'], true)) {
            return ['ok' => false, 'pesan' => 'Format foto harus JPG, JPEG, atau PNG.'];
        }

        if ($file->getSize() > self::MAKS_UKURAN_BYTE) {
            return ['ok' => false, 'pesan' => 'Ukuran foto maksimal 5 MB.'];
        }

        $tujuan = FCPATH . self::FOLDER_UPLOAD;
        if (! is_dir($tujuan)) {
            mkdir($tujuan, 0775, true);
        }

        $namaBaru = $file->getRandomName();
        $file->move($tujuan, $namaBaru);

        return [
            'ok'   => true,
            'path' => self::FOLDER_UPLOAD . '/' . $namaBaru,
        ];
    }
}
