<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class EnhanceThemePlantsDetails extends Migration
{
    public function up()
    {
        $columns = [
            'photo_url' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'scientific_name',
            ],
            'description' => [
                'type'  => 'TEXT',
                'null'  => true,
                'after' => 'photo_url',
            ],
            'light_need' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'description',
            ],
            'water_need' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'light_need',
            ],
            'maintenance_level' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'after'      => 'water_need',
            ],
            'estimated_price' => [
                'type'       => 'DECIMAL',
                'constraint' => '12,2',
                'null'       => true,
                'after'      => 'maintenance_level',
            ],
            'growth_character' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
                'after'      => 'estimated_price',
            ],
            'pontianak_suitability' => [
                'type'  => 'TEXT',
                'null'  => true,
                'after' => 'growth_character',
            ],
        ];

        $toAdd = [];
        foreach ($columns as $name => $def) {
            if (!$this->db->fieldExists($name, 'theme_plants')) {
                $toAdd[$name] = $def;
            }
        }

        if (!empty($toAdd)) {
            $this->forge->addColumn('theme_plants', $toAdd);
        }
    }

    public function down()
    {
        $cols = [
            'photo_url', 'description', 'light_need', 'water_need',
            'maintenance_level', 'estimated_price', 'growth_character', 'pontianak_suitability',
        ];
        foreach ($cols as $col) {
            if ($this->db->fieldExists($col, 'theme_plants')) {
                $this->forge->dropColumn('theme_plants', $col);
            }
        }
    }
}
