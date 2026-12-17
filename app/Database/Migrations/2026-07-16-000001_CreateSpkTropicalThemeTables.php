<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSpkTropicalThemeTables extends Migration
{
    public function up()
    {
        // 1. Katalog tema taman tropis (T01 - T07)
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'theme_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
            ],
            'theme_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'primary_function' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
            ],
            'orientation' => [
                'type'       => 'ENUM',
                'constraint' => ['horizontal', 'vertikal'],
                'default'    => 'horizontal',
            ],
            'design_character' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'description' => [
                'type' => 'TEXT',
            ],
            'lighting_requirement' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            'suitability_reason' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'hardscape_drainage' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'maintenance_schedule' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'maintenance_effort' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
                'null'       => true,
            ],
            'key_advantage' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'key_limitation' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'min_area' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
            ],
            'max_area' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'null'       => true,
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
        $this->forge->addUniqueKey('theme_code');
        $this->forge->createTable('spk_themes', true);

        // 2. Daftar rekomendasi tanaman per tema
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'theme_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
            ],
            'local_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'scientific_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'planting_treatment' => [
                'type' => 'TEXT',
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
        $this->forge->addKey('theme_id');
        $this->forge->addForeignKey('theme_id', 'spk_themes', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('theme_plants', true);

        // 3. Komponen estimasi RAB per m2 (min - max)
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'theme_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
            ],
            'soil_cost_min' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
            ],
            'soil_cost_max' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
            ],
            'plant_cost_min' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
            ],
            'plant_cost_max' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
            ],
            'hardscape_cost_min' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
            ],
            'hardscape_cost_max' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
            ],
            'labor_cost_min' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
            ],
            'labor_cost_max' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
            ],
            'total_cost_min' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
            ],
            'total_cost_max' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
            ],
            'price_source' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'price_updated_at' => [
                'type' => 'DATE',
                'null' => true,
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
        $this->forge->addUniqueKey('theme_id');
        $this->forge->addForeignKey('theme_id', 'spk_themes', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('theme_costs', true);

        // 4. Profil SPK per tema (C1, C2, C4 referensi, C5 fungsi)
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'theme_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
            ],
            'c1_score' => [
                'type'     => 'TINYINT',
                'unsigned' => true,
            ],
            'c2_score' => [
                'type'     => 'TINYINT',
                'unsigned' => true,
            ],
            'c4_reference' => [
                'type'     => 'TINYINT',
                'unsigned' => true,
            ],
            'c5_function' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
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
        $this->forge->addUniqueKey('theme_id');
        $this->forge->addForeignKey('theme_id', 'spk_themes', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('theme_profiles', true);

        // 5. Hasil evaluasi & pemeringkatan SAW per tema
        // (Menggunakan nama spk_saw_results agar tidak bentrok dengan tabel spk_results yang sudah aktif)
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'theme_id' => [
                'type'     => 'BIGINT',
                'unsigned' => true,
            ],
            'input_area' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,2',
                'null'       => true,
            ],
            'input_budget' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'null'       => true,
            ],
            'input_c1' => [
                'type'     => 'TINYINT',
                'unsigned' => true,
                'null'     => true,
            ],
            'input_c2' => [
                'type'     => 'TINYINT',
                'unsigned' => true,
                'null'     => true,
            ],
            'input_c5' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'null'       => true,
            ],
            'c4_dynamic_score' => [
                'type'     => 'TINYINT',
                'unsigned' => true,
                'null'     => true,
            ],
            'estimated_rab_min' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'null'       => true,
            ],
            'estimated_rab_max' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'null'       => true,
            ],
            'is_budget_eligible' => [
                'type'    => 'BOOLEAN',
                'default' => true,
            ],
            'preference_score' => [
                'type'       => 'DECIMAL',
                'constraint' => '8,4',
            ],
            'ranking' => [
                'type'     => 'INT',
                'unsigned' => true,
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
        $this->forge->addKey('theme_id');
        $this->forge->addForeignKey('theme_id', 'spk_themes', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('spk_saw_results', true);
    }

    public function down()
    {
        $this->forge->dropTable('spk_saw_results', true);
        $this->forge->dropTable('theme_profiles', true);
        $this->forge->dropTable('theme_costs', true);
        $this->forge->dropTable('theme_plants', true);
        $this->forge->dropTable('spk_themes', true);
    }
}
