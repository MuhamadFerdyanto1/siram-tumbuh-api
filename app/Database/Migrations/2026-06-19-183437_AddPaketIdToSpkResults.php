<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPaketIdToSpkResults extends Migration
{
    public function up()
    {
        $this->forge->addColumn('spk_results', [
            'paket_id' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
                'after' => 'description'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('spk_results', 'paket_id');
    }
}
