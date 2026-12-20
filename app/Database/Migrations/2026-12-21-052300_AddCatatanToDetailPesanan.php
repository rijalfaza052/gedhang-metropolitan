<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCatatanToDetailPesanan extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('detail_pesanan', [
            'catatan' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('detail_pesanan', 'catatan');
    }
}
