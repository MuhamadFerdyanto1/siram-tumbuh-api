<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class SpkTables extends Migration
{
    public function up()
    {
        // 1. spk_nodes (Pertanyaan)
        $this->forge->addField([
            'id' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'question' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'is_root' => [
                'type' => 'BOOLEAN',
                'default' => false,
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
        $this->forge->createTable('spk_nodes');

        // 2. spk_results (Hasil/Tema)
        $this->forge->addField([
            'id' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'theme' => [
                'type' => 'VARCHAR',
                'constraint' => 150,
            ],
            'description' => [
                'type' => 'TEXT',
            ],
            'is_final' => [
                'type' => 'BOOLEAN',
                'default' => true,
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
        $this->forge->createTable('spk_results');

        // 3. spk_options (Pilihan Jawaban)
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'node_id' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'text' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'next_node' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('node_id', 'spk_nodes', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('spk_options');

        // 4. spk_recipes (Resep/Kebutuhan Material per M2)
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'result_id' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'nama_material' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'qty_per_m2' => [
                'type' => 'FLOAT',
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('result_id', 'spk_results', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('spk_recipes');
    }

    public function down()
    {
        $this->forge->dropTable('spk_recipes');
        $this->forge->dropTable('spk_options');
        $this->forge->dropTable('spk_results');
        $this->forge->dropTable('spk_nodes');
    }
}
