<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateProdukAndMenuTables extends Migration
{
    public function up(): void
    {
        // 1. Tabel produk (Pisang Nugget & Pisang Lumpia)
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'foto_url' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'aktif' => [
                'type'    => 'BOOLEAN',
                'default' => new RawSql('true'),
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('produk');

        // 2. Tabel menu (30 varian rasa dari 4 kelompok)
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'kelompok' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'nama' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'harga_m' => [
                'type' => 'INT',
            ],
            'harga_l' => [
                'type' => 'INT',
            ],
            'tersedia' => [
                'type'    => 'BOOLEAN',
                'default' => new RawSql('true'),
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('menu');

        // Pengganti ENUM MySQL: kunci kolom kelompok hanya menerima 4 nilai sah
        $this->db->query(
            "ALTER TABLE menu ADD CONSTRAINT chk_menu_kelompok CHECK (kelompok IN ('Choco', 'Tiramisu', 'Matcha', 'Cheese'))"
        );
    }

    public function down(): void
    {
        $this->forge->dropTable('menu', true);
        $this->forge->dropTable('produk', true);
    }
}