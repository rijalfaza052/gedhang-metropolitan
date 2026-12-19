<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table         = 'produk';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['nama', 'foto_url', 'aktif'];

    protected array $casts = [
        'id' => 'int',
    ];

    public function ambilProdukAktif(): array
    {
        // PostgreSQL: kirim 'true' sebagai string agar query builder tidak keliru mengkonversi boolean
        return $this->where('aktif', 'true')
            ->orderBy('id', 'ASC')
            ->findAll();
    }
}