<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddHargaAndKategoriToInventory extends Migration
{
    public function up()
    {
        $this->forge->addColumn('inventory', [
            'harga' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'after'      => 'jumlah'
            ],
            'kategori' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'nama'
            ],
            'satuan' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'after'      => 'harga'
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('inventory', ['harga', 'kategori', 'satuan']);
    }
}
