<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class PesananModel extends Model
{
    public const STATUS_MENUNGGU = 'Menunggu Pembayaran';
    public const STATUS_DIBAYAR  = 'Dibayar';
    public const STATUS_DIPROSES = 'Diproses';
    public const STATUS_SIAP     = 'Siap Diambil';
    public const STATUS_DIKIRIM  = 'Dikirim';
    public const STATUS_SELESAI  = 'Selesai';
    public const STATUS_BATAL    = 'Dibatalkan';

    protected $table         = 'pesanan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'kode',
        'token_struk',
        'nama_pemesan',
        'cara_ambil',
        'alamat_kirim',
        'total',
        'ongkir',
        'status',
        'dibuat_pada',
    ];

    protected array $casts = [
        'id'     => 'int',
        'total'  => 'int',
        'ongkir' => '?int',
    ];

    public function cariDenganKode(string $kode): ?array
    {
        return $this->where('kode', $kode)->first();
    }

    public function cariDenganToken(string $token): ?array
    {
        return $this->where('token_struk', $token)->first();
    }
}