<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class MenuModel extends Model
{
    public const KELOMPOK_URUTAN = ['Choco', 'Tiramisu', 'Matcha', 'Cheese'];

    protected $table         = 'menu';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['kelompok', 'nama', 'harga_m', 'harga_l', 'tersedia', 'foto_url'];

    protected array $casts = [
        'id'      => 'int',
        'harga_m' => 'int',
        'harga_l' => 'int',
    ];

    public function ambilDikelompokkan(): array
    {
        $semuaMenu = $this->where('tersedia', 'true')
            ->orderBy('id', 'ASC')
            ->findAll();

        $hasil = [];
        foreach (self::KELOMPOK_URUTAN as $kelompok) {
            $hasil[$kelompok] = [];
        }

        foreach ($semuaMenu as $item) {
            $hasil[$item['kelompok']][] = $item;
        }

        return $hasil;
    }
    public function resolusiFoto(array $menu): array
    {
        $fotoUrl = (string) ($menu['foto_url'] ?? '');
        if ($fotoUrl !== '' && ! str_contains($fotoUrl, '..') && ! str_starts_with($fotoUrl, '/') && ! str_starts_with($fotoUrl, '\\')) {
            $fcReal   = realpath(FCPATH);
            $fileReal = realpath(FCPATH . $fotoUrl);
            if ($fcReal !== false && $fileReal !== false && str_starts_with($fileReal, $fcReal . DIRECTORY_SEPARATOR) && is_file($fileReal)) {
                return ['path' => $fotoUrl, 'fallback' => false];
            }
        }

        $slug         = trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower(trim((string) ($menu['nama'] ?? '')))), '-');
        $kelompokSlug = trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower(trim((string) ($menu['kelompok'] ?? '')))), '-');
        $fileMenu     = "assets/images/menu/{$slug}.webp";
        $fileDasar    = "assets/images/menu/{$kelompokSlug}.webp";

        if ($slug !== '' && is_file(FCPATH . $fileMenu)) {
            return ['path' => $fileMenu, 'fallback' => false];
        }

        return ['path' => $fileDasar, 'fallback' => true];
    }
}