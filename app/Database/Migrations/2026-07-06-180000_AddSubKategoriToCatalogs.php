<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSubKategoriToCatalogs extends Migration
{
    public function up()
    {
        $this->forge->addColumn('catalogs', [
            'sub_kategori' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
                'null'       => true,
                'after'      => 'kategori'
            ],
            'cahaya' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
                'default'    => 'Semua',
                'after'      => 'harga'
            ],
            'lokasi' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
                'default'    => 'Semua',
                'after'      => 'cahaya'
            ],
            'perawatan' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
                'null'       => true,
                'default'    => 'Semua',
                'after'      => 'lokasi'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('catalogs', ['sub_kategori', 'cahaya', 'lokasi', 'perawatan']);
    }
}
