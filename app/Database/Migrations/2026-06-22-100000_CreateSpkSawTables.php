<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSpkSawTables extends Migration
{
    public function up()
    {
        // 1. Table spk_criteria
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'type' => [
                'type'       => 'ENUM',
                'constraint' => ['benefit', 'cost'],
            ],
            'weight' => [
                'type' => 'FLOAT',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('spk_criteria', true);

        // 2. Table spk_theme_scores
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'theme_id' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'criteria_id' => [
                'type'       => 'INT',
                'unsigned'   => true,
            ],
            'score' => [
                'type' => 'FLOAT',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        // Note: foreign keys need InnoDB, assume it is default.
        // We will add the foreign keys explicitly if supported, or rely on application logic.
        $this->forge->addForeignKey('theme_id', 'spk_results', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('criteria_id', 'spk_criteria', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('spk_theme_scores', true);
    }

    public function down()
    {
        $this->forge->dropTable('spk_theme_scores', true);
        $this->forge->dropTable('spk_criteria', true);
    }
}
