<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class SpkDatasetTables extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'lokasi' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'cahaya' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'perawatan' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'luas_lahan' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'anggaran' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'fungsi' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'result_id' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('result_id', 'spk_results', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('spk_dataset');
    }

    public function down()
    {
        $this->forge->dropTable('spk_dataset');
    }
}
