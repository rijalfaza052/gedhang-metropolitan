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
            $fotoUrl = (string) ($menu['foto_url'] ?? '');

            // Hapus menu dari database terlebih dahulu sebelum menghapus file gambar
            $menuModel->delete($id);

            // Hapus foto menu hanya setelah delete DB sukses
            if ($fotoUrl !== '' && str_starts_with($fotoUrl, self::FOLDER_UPLOAD . '/') && ! str_contains($fotoUrl, '..')) {
                $baseReal = realpath(FCPATH . self::FOLDER_UPLOAD);
                $fileReal = realpath(FCPATH . $fotoUrl);
                if ($baseReal !== false && $fileReal !== false && str_starts_with($fileReal, $baseReal . DIRECTORY_SEPARATOR) && is_file($fileReal)) {
                    @unlink($fileReal);
                }
            }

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
        if (! in_array($ekstensi, ['jpg', 'jpeg', 'png', 'webp'], true)) {
            return ['ok' => false, 'pesan' => 'Format foto harus JPG, JPEG, PNG, atau WebP.'];
        }

        if ($file->getSize() > self::MAKS_UKURAN_BYTE) {
            return ['ok' => false, 'pesan' => 'Ukuran foto maksimal 5 MB.'];
        }

        $handler = $this->deteksiHandlerWebp();
        if ($handler === null) {
            return [
                'ok'    => false,
                'pesan' => 'Server belum mendukung konversi WebP (ekstensi PHP GD atau Imagick dengan dukungan WebP belum aktif).',
            ];
        }

        $tujuan = FCPATH . self::FOLDER_UPLOAD;
        if (! is_dir($tujuan)) {
            mkdir($tujuan, 0775, true);
        }

        $namaWebp   = pathinfo($file->getRandomName(), PATHINFO_FILENAME) . '.webp';
        $pathTujuan = $tujuan . DIRECTORY_SEPARATOR . $namaWebp;
        $sumberTemp = $file->getTempName();

        try {
            $infoGambar = @getimagesize($sumberTemp);
            if (! is_array($infoGambar)) {
                return ['ok' => false, 'pesan' => 'File yang diunggah bukan gambar valid.'];
            }

            $tipeGambar = (int) ($infoGambar[2] ?? 0);
            $lebarAsli  = (int) ($infoGambar[0] ?? 0);
            $tinggiAsli = (int) ($infoGambar[1] ?? 0);
            if (! in_array($tipeGambar, [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP], true)) {
                return ['ok' => false, 'pesan' => 'Format gambar tidak valid. Gunakan JPG, PNG, atau WebP.'];
            }
            if ($lebarAsli < 1 || $tinggiAsli < 1 || $lebarAsli > 4096 || $tinggiAsli > 4096) {
                return ['ok' => false, 'pesan' => 'Dimensi gambar terlalu besar (maksimal 4096×4096 piksel).'];
            }

            $image = \Config\Services::image($handler)->withFile($sumberTemp);
            if ($lebarAsli > 800) {
                $image->resize(800, 800, true, 'width');
            }

            $image->convert(IMAGETYPE_WEBP)->save($pathTujuan, 80);

            if (! is_file($pathTujuan)) {
                return ['ok' => false, 'pesan' => 'Gagal menyimpan gambar hasil konversi WebP.'];
            }

            return [
                'ok'   => true,
                'path' => self::FOLDER_UPLOAD . '/' . $namaWebp,
            ];
        } catch (\Throwable $e) {
            if (is_file($pathTujuan)) {
                @unlink($pathTujuan);
            }
            log_message('error', 'Gagal memproses upload foto WebP: ' . $e->getMessage());

            return ['ok' => false, 'pesan' => 'Gagal mengompresi gambar ke WebP. Pastikan file gambar valid.'];
        }
    }

    private function deteksiHandlerWebp(): ?string
    {
        if (extension_loaded('gd') && function_exists('imagewebp')) {
            return 'gd';
        }

        if (extension_loaded('imagick') && class_exists(\Imagick::class)) {
            try {
                $formats = \Imagick::queryFormats('WEBP');
                if (! empty($formats)) {
                    return 'imagick';
                }
            } catch (\Throwable $e) {
                return null;
            }
        }

        return null;
    }
}
