<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLandscapeComponentsAndRulesTables extends Migration
{
    public function up()
    {
        // 7. landscape_components
        $this->forge->addField([
            'id'                   => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'code'                 => ['type' => 'VARCHAR', 'constraint' => 30],
            'name'                 => ['type' => 'VARCHAR', 'constraint' => 150],
            'component_type'       => ['type' => 'ENUM', 'constraint' => ['layout', 'hardscape', 'softscape', 'irrigation', 'drainage', 'feature'], 'default' => 'hardscape'],
            'style_id'             => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'function_id'          => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'description'          => ['type' => 'TEXT', 'null' => true],
            'orientation'          => ['type' => 'ENUM', 'constraint' => ['horizontal', 'vertikal', 'both'], 'default' => 'horizontal'],
            'area_type'            => ['type' => 'ENUM', 'constraint' => ['indoor', 'semi_outdoor', 'outdoor', 'any'], 'default' => 'outdoor'],
            'min_area_m2'          => ['type' => 'DECIMAL', 'constraint' => '8,2', 'null' => true],
            'max_area_m2'          => ['type' => 'DECIMAL', 'constraint' => '8,2', 'null' => true],
            'light_min'            => ['type' => 'TINYINT', 'unsigned' => true, 'default' => 1],
            'light_max'            => ['type' => 'TINYINT', 'unsigned' => true, 'default' => 5],
            'maintenance_level'    => ['type' => 'ENUM', 'constraint' => ['rendah', 'sedang', 'tinggi'], 'default' => 'sedang'],
            'maintenance_score'    => ['type' => 'TINYINT', 'unsigned' => true, 'default' => 3],
            'water_need'           => ['type' => 'ENUM', 'constraint' => ['rendah', 'sedang', 'tinggi', 'akuatik'], 'default' => 'sedang'],
            'soil_compatibility'   => ['type' => 'VARCHAR', 'constraint' => 150, 'default' => 'semua'],
            'drainage_requirement' => ['type' => 'ENUM', 'constraint' => ['bebas', 'sedang', 'baik', 'khusus_basah'], 'default' => 'sedang'],
            'cost_min_per_m2'      => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'cost_max_per_m2'      => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'fixed_cost_min'       => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'fixed_cost_max'       => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'cost_source'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'validation_status'    => ['type' => 'ENUM', 'constraint' => ['draft', 'needs_review', 'approved', 'archived'], 'default' => 'draft'],
            'is_active'            => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'           => ['type' => 'DATETIME', 'null' => true],
            'updated_at'           => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'           => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->addKey(['validation_status', 'is_active']);
        $this->forge->addKey(['component_type', 'orientation', 'area_type']);
        $this->forge->addForeignKey('style_id', 'landscape_styles', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('function_id', 'landscape_functions', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('landscape_components', true);

        // 8. plant_environment_requirements
        $this->forge->addField([
            'id'                    => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'code'                  => ['type' => 'VARCHAR', 'constraint' => 30],
            'local_name'            => ['type' => 'VARCHAR', 'constraint' => 120],
            'scientific_name'       => ['type' => 'VARCHAR', 'constraint' => 150],
            'plant_category'        => ['type' => 'ENUM', 'constraint' => ['hias', 'buah', 'herbal', 'pangan', 'peneduh', 'berbunga', 'tahan_kondisi', 'groundcover', 'akuatik', 'epifit'], 'default' => 'hias'],
            'color_tags'            => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'size_category'         => ['type' => 'ENUM', 'constraint' => ['mini', 'kecil', 'sedang', 'besar'], 'default' => 'sedang'],
            'area_type'             => ['type' => 'ENUM', 'constraint' => ['indoor', 'semi_outdoor', 'outdoor', 'any'], 'default' => 'outdoor'],
            'orientation'           => ['type' => 'ENUM', 'constraint' => ['horizontal', 'vertikal', 'both'], 'default' => 'horizontal'],
            'light_min'             => ['type' => 'TINYINT', 'unsigned' => true, 'default' => 3],
            'light_max'             => ['type' => 'TINYINT', 'unsigned' => true, 'default' => 5],
            'temp_min_c'            => ['type' => 'DECIMAL', 'constraint' => '4,1', 'null' => true],
            'temp_max_c'            => ['type' => 'DECIMAL', 'constraint' => '4,1', 'null' => true],
            'humidity_min_pct'      => ['type' => 'TINYINT', 'unsigned' => true, 'null' => true],
            'humidity_max_pct'      => ['type' => 'TINYINT', 'unsigned' => true, 'null' => true],
            'rainfall_tolerance'    => ['type' => 'ENUM', 'constraint' => ['rendah', 'sedang', 'tinggi', 'semua'], 'default' => 'semua'],
            'soil_types'            => ['type' => 'VARCHAR', 'constraint' => 150, 'default' => 'semua'],
            'drainage_need'         => ['type' => 'ENUM', 'constraint' => ['baik', 'sedang', 'tahan_basah', 'akuatik'], 'default' => 'baik'],
            'flood_tolerance'       => ['type' => 'ENUM', 'constraint' => ['rendah', 'sedang', 'tinggi'], 'default' => 'rendah'],
            'water_need'            => ['type' => 'ENUM', 'constraint' => ['rendah', 'sedang', 'tinggi', 'akuatik'], 'default' => 'sedang'],
            'maintenance_level'     => ['type' => 'ENUM', 'constraint' => ['rendah', 'sedang', 'tinggi'], 'default' => 'sedang'],
            'watering_frequency'    => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'pruning_frequency'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'fertilizing_frequency' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'catalog_id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'legacy_theme_plant_id' => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'estimated_unit_cost'   => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'planting_notes'        => ['type' => 'TEXT', 'null' => true],
            'validation_status'     => ['type' => 'ENUM', 'constraint' => ['unverified', 'needs_review', 'verified'], 'default' => 'needs_review'],
            'data_source'           => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'is_active'             => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'            => ['type' => 'DATETIME', 'null' => true],
            'updated_at'            => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'            => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->addKey(['plant_category', 'area_type', 'is_active']);
        $this->forge->addKey(['light_min', 'light_max']);
        $this->forge->addForeignKey('catalog_id', 'catalogs', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('legacy_theme_plant_id', 'theme_plants', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('plant_environment_requirements', true);

        // 9. component_plants
        $this->forge->addField([
            'id'                   => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'component_id'         => ['type' => 'BIGINT', 'unsigned' => true],
            'plant_requirement_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'role'                 => ['type' => 'ENUM', 'constraint' => ['primary', 'accent', 'groundcover', 'border'], 'default' => 'primary'],
            'density_per_m2'       => ['type' => 'DECIMAL', 'constraint' => '6,2', 'default' => 1.00],
            'is_optional'          => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'created_at'           => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['component_id', 'plant_requirement_id']);
        $this->forge->addForeignKey('component_id', 'landscape_components', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('plant_requirement_id', 'plant_environment_requirements', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('component_plants', true);

        // 10. component_materials
        $this->forge->addField([
            'id'                  => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'component_id'        => ['type' => 'BIGINT', 'unsigned' => true],
            'catalog_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'material_name'       => ['type' => 'VARCHAR', 'constraint' => 150],
            'unit'                => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'm2'],
            'qty_per_m2'          => ['type' => 'DECIMAL', 'constraint' => '8,2', 'default' => 0.00],
            'fixed_qty'           => ['type' => 'DECIMAL', 'constraint' => '8,2', 'default' => 0.00],
            'unit_price_override' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'notes'               => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('component_id');
        $this->forge->addKey('catalog_id');
        $this->forge->addForeignKey('component_id', 'landscape_components', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('catalog_id', 'catalogs', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('component_materials', true);

        // 11. landscape_compatibility_rules
        $this->forge->addField([
            'id'                   => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'rule_code'            => ['type' => 'VARCHAR', 'constraint' => 50],
            'rule_name'            => ['type' => 'VARCHAR', 'constraint' => 150],
            'rule_scope'           => ['type' => 'ENUM', 'constraint' => ['input_contradiction', 'function_conflict', 'environment_theme', 'environment_plant', 'environment_component', 'scale_guard'], 'default' => 'input_contradiction'],
            'condition_json'       => ['type' => 'TEXT'],
            'outcome_status'       => ['type' => 'ENUM', 'constraint' => ['compatible', 'compatible_with_adjustment', 'needs_validation', 'not_recommended', 'clarification_required'], 'default' => 'needs_validation'],
            'message_template'     => ['type' => 'TEXT'],
            'suggested_adjustment' => ['type' => 'TEXT', 'null' => true],
            'priority'             => ['type' => 'INT', 'default' => 100],
            'is_active'            => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'           => ['type' => 'DATETIME', 'null' => true],
            'updated_at'           => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('rule_code');
        $this->forge->addKey(['rule_scope', 'is_active', 'priority']);
        $this->forge->createTable('landscape_compatibility_rules', true);
    }

    public function down()
    {
        $this->forge->dropTable('landscape_compatibility_rules', true);
        $this->forge->dropTable('component_materials', true);
        $this->forge->dropTable('component_plants', true);
        $this->forge->dropTable('plant_environment_requirements', true);
        $this->forge->dropTable('landscape_components', true);
    }
}
