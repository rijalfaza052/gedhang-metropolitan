<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class AdminModel extends Model
{
    protected $table         = 'admin';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['username', 'password_hash'];

    protected array $casts = [
        'id' => 'int',
    ];

    public function cariDenganUsername(string $username): ?array
    {
        return $this->where('username', $username)->first();
    }
}