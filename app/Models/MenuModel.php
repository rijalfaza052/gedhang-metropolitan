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
        if (! empty($menu['foto_url']) && is_file(FCPATH . $menu['foto_url'])) {
            return ['path' => (string) $menu['foto_url'], 'fallback' => false];
        }

        $slug      = strtolower((string) preg_replace('/\s+/', '-', trim($menu['nama'])));
        $fileMenu  = "assets/images/menu/{$slug}.webp";
        $fileDasar = 'assets/images/menu/' . strtolower($menu['kelompok']) . '.webp';

        if (is_file(FCPATH . $fileMenu)) {
            return ['path' => $fileMenu, 'fallback' => false];
        }

        return ['path' => $fileDasar, 'fallback' => true];
    }
}