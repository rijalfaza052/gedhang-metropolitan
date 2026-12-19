<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateTransaksiTables extends Migration
{
    public function up(): void
    {
        // 1. Tabel pesanan
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'kode' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'token_struk' => [
                'type'       => 'VARCHAR',
                'constraint' => 64,
            ],
            'nama_pemesan' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'cara_ambil' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
            ],
            'alamat_kirim' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'total' => [
                'type' => 'INT',
            ],
            'ongkir' => [
                'type' => 'INT',
                'null' => true,
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'default'    => 'Menunggu Pembayaran',
            ],
            'dibuat_pada' => [
                'type'    => 'TIMESTAMP',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('kode');
        $this->forge->addUniqueKey('token_struk');
        $this->forge->createTable('pesanan');

        $this->db->query(
            "ALTER TABLE pesanan ADD CONSTRAINT chk_pesanan_cara_ambil CHECK (cara_ambil IN ('ambil', 'gosend'))"
        );
        $this->db->query(
            "ALTER TABLE pesanan ADD CONSTRAINT chk_pesanan_status CHECK (status IN ('Menunggu Pembayaran', 'Dibayar', 'Diproses', 'Siap Diambil', 'Dikirim', 'Selesai', 'Dibatalkan'))"
        );

        // 2. Tabel detail_pesanan (penghubung pesanan dengan produk + menu)
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'pesanan_id' => [
                'type' => 'INT',
            ],
            'produk_id' => [
                'type' => 'INT',
            ],
            'menu_id' => [
                'type' => 'INT',
            ],
            'ukuran' => [
                'type'       => 'VARCHAR',
                'constraint' => 2,
            ],
            'jumlah' => [
                'type' => 'INT',
            ],
            'harga_satuan' => [
                'type' => 'INT',
            ],
            'subtotal' => [
                'type' => 'INT',
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('pesanan_id', 'pesanan', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('produk_id', 'produk', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->addForeignKey('menu_id', 'menu', 'id', 'RESTRICT', 'CASCADE');
        $this->forge->createTable('detail_pesanan');

        $this->db->query(
            "ALTER TABLE detail_pesanan ADD CONSTRAINT chk_detail_ukuran CHECK (ukuran IN ('M', 'L'))"
        );

        // 3. Tabel pembayaran (rekaman transaksi Midtrans QRIS)
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'auto_increment' => true,
            ],
            'pesanan_id' => [
                'type' => 'INT',
            ],
            'id_transaksi_gateway' => [
                'type'       => 'VARCHAR',
                'constraint' => 64,
                'null'       => true,
            ],
            'metode' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
            ],
            'jumlah' => [
                'type' => 'INT',
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'dibayar_pada' => [
                'type' => 'TIMESTAMP',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('id_transaksi_gateway');
        $this->forge->addForeignKey('pesanan_id', 'pesanan', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('pembayaran');
    }

    public function down(): void
    {
        // Hapus tabel anak dulu baru tabel induk (pesanan) agar Foreign Key tidak error
        $this->forge->dropTable('pembayaran', true);
        $this->forge->dropTable('detail_pesanan', true);
        $this->forge->dropTable('pesanan', true);
    }
}