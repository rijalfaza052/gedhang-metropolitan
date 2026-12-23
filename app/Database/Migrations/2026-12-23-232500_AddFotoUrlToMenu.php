<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFotoUrlToMenu extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('menu', [
            'foto_url' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('menu', 'foto_url');
    }
}
