<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddKategoriToCatalogs extends Migration
{
    public function up()
    {
        $this->forge->addColumn('catalogs', [
            'kategori' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
                'after'      => 'nama'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('catalogs', 'kategori');
    }
}
