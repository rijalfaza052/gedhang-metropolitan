<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAdminAndPengaturanTokoTables extends Migration
{
    public function up(): void
    {
        // 1. Tabel admin (login panel admin)
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'username' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'password_hash' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('username');
        $this->forge->createTable('admin');

        // 2. Tabel pengaturan_toko (identitas outlet yang tampil di sisi pelanggan)
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'nama_toko' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'alamat' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'jam_buka' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],
            'no_wa' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'info_aplikasi' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('pengaturan_toko');
    }

    public function down(): void
    {
        $this->forge->dropTable('pengaturan_toko', true);
        $this->forge->dropTable('admin', true);
    }
}