<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class PembayaranModel extends Model
{
    protected $table         = 'pembayaran';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'pesanan_id',
        'id_transaksi_gateway',
        'metode',
        'jumlah',
        'status',
        'dibayar_pada',
    ];

    protected array $casts = [
        'id'         => 'int',
        'pesanan_id' => 'int',
        'jumlah'     => 'int',
    ];

    public function cariBerdasarkanPesanan(int $pesananId): ?array
    {
        return $this->where('pesanan_id', $pesananId)
            ->orderBy('id', 'DESC')
            ->first();
    }
}