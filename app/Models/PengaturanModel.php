<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class PengaturanModel extends Model
{
    protected $table         = 'pengaturan_toko';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'nama_toko',
        'alamat',
        'jam_buka',
        'no_wa',
        'info_aplikasi',
        'hero_judul',
        'hero_tagline',
        'hero_deskripsi',
    ];

    protected array $casts = [
        'id' => 'int',
    ];

    public function ambilPengaturan(): array
    {
        return $this->first() ?? [
            'nama_toko'     => 'Gedhang Metropolitan',
            'alamat'        => 'Jln Ketintang Baru 3 No. 36',
            'jam_buka'      => '14.00-21.30 WIB',
            'no_wa'         => '6281234567890',
            'info_aplikasi' => 'Tersedia juga di GoFood, GrabFood, dan ShopeeFood',
        ];
    }
}