<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddHeroTextToPengaturanToko extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('pengaturan_toko', [
            'hero_judul' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'default'    => 'Gedhang Metropolitan',
            ],
            'hero_tagline' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'default'    => 'Renyah di Luar, 30 Rasa Glaze!',
            ],
            'hero_deskripsi' => [
                'type'    => 'TEXT',
                'default' => 'Nikmati olahan pisang hangat dengan topping melimpah pilihan Box M atau L, bayar lewat QRIS, lalu konfirmasi langsung ke WhatsApp outlet.',
            ],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('pengaturan_toko', ['hero_judul', 'hero_tagline', 'hero_deskripsi']);
    }
}
