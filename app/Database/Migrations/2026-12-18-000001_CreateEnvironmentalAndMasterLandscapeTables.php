<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateEnvironmentalAndMasterLandscapeTables extends Migration
{
    public function up()
    {
        // 1. environmental_profiles
        $this->forge->addField([
            'id'                     => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'profile_code'           => ['type' => 'VARCHAR', 'constraint' => 30],
            'profile_name'           => ['type' => 'VARCHAR', 'constraint' => 150],
            'climate_zone'           => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'avg_temp_min_c'         => ['type' => 'DECIMAL', 'constraint' => '4,1', 'null' => true],
            'avg_temp_max_c'         => ['type' => 'DECIMAL', 'constraint' => '4,1', 'null' => true],
            'avg_humidity_pct'       => ['type' => 'TINYINT', 'unsigned' => true, 'null' => true],
            'annual_rainfall_mm'     => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'dominant_soil_type'     => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'typical_drainage'       => ['type' => 'ENUM', 'constraint' => ['baik', 'sedang', 'buruk', 'bervariasi'], 'null' => true],
            'water_availability'     => ['type' => 'ENUM', 'constraint' => ['melimpah', 'cukup', 'terbatas', 'bervariasi'], 'null' => true],
            'flood_risk'             => ['type' => 'ENUM', 'constraint' => ['rendah', 'sedang', 'tinggi', 'bervariasi'], 'null' => true],
            'default_sunlight_level' => ['type' => 'TINYINT', 'unsigned' => true, 'null' => true],
            'soil_ph_note'           => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'adaptation_guidelines'  => ['type' => 'TEXT', 'null' => true],
            'data_source'            => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'source_reference_url'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'validation_status'      => ['type' => 'ENUM', 'constraint' => ['draft', 'needs_review', 'verified', 'deprecated'], 'default' => 'draft'],
            'uncertainty_notes'      => ['type' => 'TEXT', 'null' => true],
            'verified_by'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'verified_at'            => ['type' => 'DATETIME', 'null' => true],
            'created_at'             => ['type' => 'DATETIME', 'null' => true],
            'updated_at'             => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'             => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('profile_code');
        $this->forge->addKey('validation_status');
        $this->forge->addForeignKey('verified_by', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('environmental_profiles', true);

        // 2. environmental_profile_regions
        $this->forge->addField([
            'id'                       => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'environmental_profile_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'country'                  => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => 'Indonesia'],
            'province'                 => ['type' => 'VARCHAR', 'constraint' => 100],
            'city_regency'             => ['type' => 'VARCHAR', 'constraint' => 120],
            'district'                 => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'match_priority'           => ['type' => 'SMALLINT', 'unsigned' => true, 'default' => 10],
            'is_active'                => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'               => ['type' => 'DATETIME', 'null' => true],
            'updated_at'               => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['country', 'province', 'city_regency']);
        $this->forge->addKey('environmental_profile_id');
        $this->forge->addForeignKey('environmental_profile_id', 'environmental_profiles', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('environmental_profile_regions', true);

        // 3. landscape_styles
        $this->forge->addField([
            'id'                    => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'code'                  => ['type' => 'VARCHAR', 'constraint' => 30],
            'name'                  => ['type' => 'VARCHAR', 'constraint' => 120],
            'slug'                  => ['type' => 'VARCHAR', 'constraint' => 120],
            'description'           => ['type' => 'TEXT', 'null' => true],
            'suitable_orientations' => ['type' => 'ENUM', 'constraint' => ['horizontal', 'vertikal', 'both'], 'default' => 'horizontal'],
            'min_recommended_area'  => ['type' => 'DECIMAL', 'constraint' => '8,2', 'default' => 5.00],
            'typical_maintenance'   => ['type' => 'ENUM', 'constraint' => ['rendah', 'sedang', 'tinggi'], 'default' => 'sedang'],
            'is_active'             => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'sort_order'            => ['type' => 'INT', 'default' => 0],
            'created_at'            => ['type' => 'DATETIME', 'null' => true],
            'updated_at'            => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'            => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey(['is_active', 'sort_order']);
        $this->forge->createTable('landscape_styles', true);

        // 4. landscape_functions
        $this->forge->addField([
            'id'                     => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'code'                   => ['type' => 'VARCHAR', 'constraint' => 30],
            'name'                   => ['type' => 'VARCHAR', 'constraint' => 120],
            'slug'                   => ['type' => 'VARCHAR', 'constraint' => 120],
            'legacy_c5_code'         => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'description'            => ['type' => 'TEXT', 'null' => true],
            'requires_water_feature' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'min_recommended_area'   => ['type' => 'DECIMAL', 'constraint' => '8,2', 'default' => 4.00],
            'is_active'              => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'sort_order'             => ['type' => 'INT', 'default' => 0],
            'created_at'             => ['type' => 'DATETIME', 'null' => true],
            'updated_at'             => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'             => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey('legacy_c5_code');
        $this->forge->addKey(['is_active', 'sort_order']);
        $this->forge->createTable('landscape_functions', true);

        // 5. theme_style_function_map (non-breaking metadata extension for existing spk_themes)
        $this->forge->addField([
            'id'                     => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'theme_id'               => ['type' => 'BIGINT', 'unsigned' => true],
            'style_id'               => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'function_id'            => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'relation_role'          => ['type' => 'ENUM', 'constraint' => ['primary', 'secondary'], 'default' => 'primary'],
            'supported_area_types'   => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => 'outdoor,semi_outdoor'],
            'requires_peatland'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'peatland_adaptable'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'requires_good_drainage' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'water_need'             => ['type' => 'ENUM', 'constraint' => ['rendah', 'sedang', 'tinggi', 'akuatik'], 'default' => 'sedang'],
            'created_at'             => ['type' => 'DATETIME', 'null' => true],
            'updated_at'             => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('theme_id');
        $this->forge->addKey('style_id');
        $this->forge->addKey('function_id');
        $this->forge->addForeignKey('theme_id', 'spk_themes', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('style_id', 'landscape_styles', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('function_id', 'landscape_functions', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('theme_style_function_map', true);

        // 6. spk_configurations (versioned SPK weights & engine thresholds)
        $this->forge->addField([
            'id'                       => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'version_code'             => ['type' => 'VARCHAR', 'constraint' => 40],
            'name'                     => ['type' => 'VARCHAR', 'constraint' => 150],
            'description'              => ['type' => 'TEXT', 'null' => true],
            'c1_weight'                => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 25.00],
            'c2_weight'                => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 30.00],
            'c3_hard_filter_enabled'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'c4_weight'                => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 20.00],
            'c5_weight'                => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 25.00],
            'large_scale_threshold_m2' => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 500.00],
            'max_auto_area_m2'         => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 2000.00],
            'min_adaptive_components'  => ['type' => 'TINYINT', 'unsigned' => true, 'default' => 2],
            'is_active'                => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'activated_at'             => ['type' => 'DATETIME', 'null' => true],
            'created_by'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'               => ['type' => 'DATETIME', 'null' => true],
            'updated_at'               => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('version_code');
        $this->forge->addKey('is_active');
        $this->forge->addForeignKey('created_by', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('spk_configurations', true);
    }

    public function down()
    {
        $this->forge->dropTable('spk_configurations', true);
        $this->forge->dropTable('theme_style_function_map', true);
        $this->forge->dropTable('landscape_functions', true);
        $this->forge->dropTable('landscape_styles', true);
        $this->forge->dropTable('environmental_profile_regions', true);
        $this->forge->dropTable('environmental_profiles', true);
    }
}
