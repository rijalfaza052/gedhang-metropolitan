<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class DetailPesananModel extends Model
{
    protected $table         = 'detail_pesanan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'pesanan_id',
        'produk_id',
        'menu_id',
        'ukuran',
        'jumlah',
        'harga_satuan',
        'subtotal',
        'catatan',
    ];

    protected array $casts = [
        'id'           => 'int',
        'pesanan_id'   => 'int',
        'produk_id'    => 'int',
        'menu_id'      => 'int',
        'jumlah'       => 'int',
        'harga_satuan' => 'int',
        'subtotal'     => 'int',
    ];

    public function ambilBerdasarkanPesanan(int $pesananId): array
    {
        return $this->select('detail_pesanan.*, produk.nama AS nama_produk, menu.nama AS nama_menu, menu.kelompok')
            ->join('produk', 'produk.id = detail_pesanan.produk_id')
            ->join('menu', 'menu.id = detail_pesanan.menu_id')
            ->where('detail_pesanan.pesanan_id', $pesananId)
            ->orderBy('detail_pesanan.id', 'ASC')
            ->findAll();
    }
}