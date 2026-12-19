<?php

declare(strict_types=1);

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class GedhangSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedProduk();
        $this->seedMenu();
        $this->seedPengaturanToko();
        $this->seedAdmin();
    }

    private function seedProduk(): void
    {
        if ($this->db->table('produk')->countAllResults() > 0) {
            return;
        }

        $this->db->table('produk')->insertBatch([
            ['nama' => 'Pisang Nugget', 'foto_url' => null, 'aktif' => 'true'],
            ['nama' => 'Pisang Lumpia', 'foto_url' => null, 'aktif' => 'true'],
        ]);
    }

    private function seedMenu(): void
    {
        if ($this->db->table('menu')->countAllResults() > 0) {
            return;
        }

        // Pola 9 varian yang sama untuk Choco, Tiramisu, dan Matcha (27 menu)
        $varianDasar = [
            ['',             15000, 25000],
            ['Cheese',       22000, 32000],
            ['Oreo',         20000, 30000],
            ['Milo',         20000, 30000],
            ['Wijen',        20000, 30000],
            ['Almond',       20000, 30000],
            ['Peanut',       20000, 30000],
            ['Cheese Oreo',  25000, 35000],
            ['Cheese Milo',  25000, 35000],
        ];

        $dataMenu = [];

        foreach (['Choco', 'Tiramisu', 'Matcha'] as $kelompok) {
            foreach ($varianDasar as [$topping, $hargaM, $hargaL]) {
                $nama = ($topping === '') ? $kelompok : "{$kelompok} {$topping}";
                $dataMenu[] = [
                    'kelompok' => $kelompok,
                    'nama'     => $nama,
                    'harga_m'  => $hargaM,
                    'harga_l'  => $hargaL,
                    'tersedia' => 'true',
                ];
            }
        }

        // Kelompok Cheese (3 menu) -> total 27 + 3 = 30 menu
        $varianCheese = [
            ['Cheese',      17000, 27000],
            ['Cheese Oreo', 22000, 32000],
            ['Cheese Milo', 22000, 32000],
        ];

        foreach ($varianCheese as [$nama, $hargaM, $hargaL]) {
            $dataMenu[] = [
                'kelompok' => 'Cheese',
                'nama'     => $nama,
                'harga_m'  => $hargaM,
                'harga_l'  => $hargaL,
                'tersedia' => 'true',
            ];
        }

        $this->db->table('menu')->insertBatch($dataMenu);
    }

    private function seedPengaturanToko(): void
    {
        if ($this->db->table('pengaturan_toko')->countAllResults() > 0) {
            return;
        }

        $this->db->table('pengaturan_toko')->insert([
            'nama_toko'     => 'Gedhang Metropolitan',
            'alamat'        => 'Jln Ketintang Baru 3 No. 36',
            'jam_buka'      => '14.00-21.30 WIB',
            'no_wa'         => '628884889423',
            'info_aplikasi' => 'Tersedia juga di GoFood, GrabFood, dan ShopeeFood',
        ]);
    }

    private function seedAdmin(): void
    {
        if ($this->db->table('admin')->countAllResults() > 0) {
            return;
        }

        $this->db->table('admin')->insert([
            'username'      => 'admin',
            'password_hash' => password_hash('gedhang123', PASSWORD_DEFAULT),
        ]);
    }
}