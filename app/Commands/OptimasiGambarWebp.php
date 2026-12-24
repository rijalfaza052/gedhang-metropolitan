<?php

declare(strict_types=1);

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class OptimasiGambarWebp extends BaseCommand
{
    protected $group       = 'Gedhang';
    protected $name        = 'gambar:optimasi-webp';
    protected $description = 'Mengonversi gambar aset dan upload menu ke format WebP secara proporsional serta memperbarui path di database.';

    public function run(array $params)
    {
        if (! extension_loaded('gd') || ! function_exists('imagewebp')) {
            CLI::error('Ekstensi PHP GD atau dukungan WebP (imagewebp) tidak aktif. Jalankan dengan: php -d extension=gd spark gambar:optimasi-webp');

            return;
        }

        $targetFolder = [
            ['dir' => FCPATH . 'assets/images', 'maxWidth' => 1400, 'label' => 'assets/images (Hero/Logo)'],
            ['dir' => FCPATH . 'assets/images/produk', 'maxWidth' => 800, 'label' => 'assets/images/produk'],
            ['dir' => FCPATH . 'assets/images/menu', 'maxWidth' => 800, 'label' => 'assets/images/menu'],
            ['dir' => FCPATH . 'uploads/menu', 'maxWidth' => 800, 'label' => 'uploads/menu'],
        ];

        $totalSebelum = 0;
        $totalSesudah = 0;
        $jumlahSukses = 0;
        $jumlahGagal  = 0;
        $petaPath     = [];

        foreach ($targetFolder as $target) {
            if (! is_dir($target['dir'])) {
                continue;
            }

            $files = scandir($target['dir']);
            if ($files === false) {
                continue;
            }

            foreach ($files as $file) {
                $fullPath = rtrim($target['dir'], DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $file;
                if (! is_file($fullPath)) {
                    continue;
                }

                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (! in_array($ext, ['jpg', 'jpeg', 'png'], true)) {
                    continue;
                }

                $baseName = pathinfo($file, PATHINFO_FILENAME);
                $webpPath = rtrim($target['dir'], DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $baseName . '.webp';

                $ukuranAsli = (int) filesize($fullPath);
                $infoGambar = @getimagesize($fullPath);
                $lebarAsli  = is_array($infoGambar) ? (int) ($infoGambar[0] ?? 0) : 0;

                try {
                    $image = \Config\Services::image()->withFile($fullPath);
                    if ($lebarAsli > $target['maxWidth']) {
                        $image->resize($target['maxWidth'], $target['maxWidth'], true, 'width');
                    }
                    $image->convert(IMAGETYPE_WEBP)->save($webpPath, 80);

                    $ukuranBaru    = (int) filesize($webpPath);
                    $totalSebelum += $ukuranAsli;
                    $totalSesudah += $ukuranBaru;
                    $jumlahSukses++;

                    $relAsli = str_replace('\\', '/', substr($fullPath, strlen(FCPATH)));
                    $relBaru = str_replace('\\', '/', substr($webpPath, strlen(FCPATH)));
                    $petaPath[$relAsli] = $relBaru;

                    $hemat = $ukuranAsli > 0 ? round((1 - ($ukuranBaru / $ukuranAsli)) * 100, 1) : 0;
                    CLI::write(sprintf(
                        '[OK] %s -> %s (%.1f KB -> %.1f KB, hemat %.1f%%)',
                        $relAsli,
                        basename($relBaru),
                        $ukuranAsli / 1024,
                        $ukuranBaru / 1024,
                        $hemat
                    ), 'green');
                } catch (\Throwable $e) {
                    $jumlahGagal++;
                    CLI::error('[GAGAL] ' . $file . ': ' . $e->getMessage());
                }
            }
        }

        // Perbarui path di database PostgreSQL jika ada kolom foto_url yang masih menunjuk ke ekstensi lama
        $db           = \Config\Database::connect();
        $dbUpdated    = 0;
        foreach (['menu', 'produk'] as $tabel) {
            if (! $db->tableExists($tabel)) {
                continue;
            }
            $rows = $db->table($tabel)
                ->select('id, foto_url')
                ->where('foto_url IS NOT NULL', null, false)
                ->where("foto_url != ''", null, false)
                ->get()
                ->getResultArray();

            foreach ($rows as $row) {
                $lama = ltrim(str_replace('\\', '/', (string) $row['foto_url']), '/');
                if (isset($petaPath[$lama])) {
                    $db->table($tabel)->where('id', $row['id'])->update(['foto_url' => $petaPath[$lama]]);
                    $dbUpdated++;
                } elseif (preg_match('/\.(jpe?g|png)$/i', $lama)) {
                    $kandidat = preg_replace('/\.(jpe?g|png)$/i', '.webp', $lama);
                    if ($kandidat !== null && is_file(FCPATH . $kandidat)) {
                        $db->table($tabel)->where('id', $row['id'])->update(['foto_url' => $kandidat]);
                        $dbUpdated++;
                    }
                }
            }
        }

        cache()->delete('gm_beranda_data');
        cache()->delete('gm_katalog_data');

        CLI::newLine();
        CLI::write('=== RINGKASAN KONVERSI WEBP ===', 'yellow');
        CLI::write("Berhasil: {$jumlahSukses} file | Gagal: {$jumlahGagal} file | DB diperbarui: {$dbUpdated} baris");
        if ($jumlahSukses > 0) {
            $rataSebelum = $totalSebelum / $jumlahSukses;
            $rataSesudah = $totalSesudah / $jumlahSukses;
            $persenTotal = $totalSebelum > 0 ? round((1 - ($totalSesudah / $totalSebelum)) * 100, 1) : 0;
            CLI::write(sprintf(
                'Total ukuran: %.2f MB -> %.2f MB (hemat %.1f%%)',
                $totalSebelum / 1048576,
                $totalSesudah / 1048576,
                $persenTotal
            ), 'cyan');
            CLI::write(sprintf(
                'Rata-rata per file: %.1f KB -> %.1f KB',
                $rataSebelum / 1024,
                $rataSesudah / 1024
            ), 'cyan');
        }
    }
}
