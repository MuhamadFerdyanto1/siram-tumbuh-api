<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRecommendationSessionsAndCustomRequestsTables extends Migration
{
    public function up()
    {
        // 12. recommendation_sessions
        $this->forge->addField([
            'id'                        => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'session_uuid'              => ['type' => 'CHAR', 'constraint' => 36],
            'user_id'                   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'customer_email'            => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'spk_configuration_id'      => ['type' => 'BIGINT', 'unsigned' => true],
            'environmental_profile_id'  => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'profile_resolution_status' => ['type' => 'ENUM', 'constraint' => ['verified_profile', 'unverified_profile', 'unknown_region', 'user_override'], 'default' => 'unknown_region'],
            'outcome_type'              => ['type' => 'ENUM', 'constraint' => ['catalog', 'generated', 'custom_request', 'clarification_needed'], 'default' => 'catalog'],
            'validation_status'         => ['type' => 'ENUM', 'constraint' => ['validated', 'needs_validation', 'unvalidated_concept', 'pending_consultation'], 'default' => 'needs_validation'],
            'has_contradictions'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'needs_more_env_data'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'summary_reason'            => ['type' => 'TEXT', 'null' => true],
            'input_snapshot_json'       => ['type' => 'LONGTEXT', 'null' => true],
            'admin_review_status'       => ['type' => 'ENUM', 'constraint' => ['unreviewed', 'reviewed', 'flagged'], 'default' => 'unreviewed'],
            'admin_review_notes'        => ['type' => 'TEXT', 'null' => true],
            'created_at'                => ['type' => 'DATETIME', 'null' => true],
            'updated_at'                => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('session_uuid');
        $this->forge->addKey(['user_id', 'created_at']);
        $this->forge->addKey(['outcome_type', 'created_at']);
        $this->forge->addKey('customer_email');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('spk_configuration_id', 'spk_configurations', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('environmental_profile_id', 'environmental_profiles', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('recommendation_sessions', true);

        // 13. recommendation_inputs
        $this->forge->addField([
            'id'                       => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'session_id'               => ['type' => 'BIGINT', 'unsigned' => true],
            'country'                  => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => 'Indonesia'],
            'province'                 => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'city_regency'             => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'district'                 => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'area_type'                => ['type' => 'ENUM', 'constraint' => ['indoor', 'semi_outdoor', 'outdoor'], 'default' => 'outdoor'],
            'orientation'              => ['type' => 'ENUM', 'constraint' => ['horizontal', 'vertikal'], 'default' => 'horizontal'],
            'area_m2'                  => ['type' => 'DECIMAL', 'constraint' => '10,2'],
            'budget_max'               => ['type' => 'DECIMAL', 'constraint' => '15,2', 'null' => true],
            'primary_function_code'    => ['type' => 'VARCHAR', 'constraint' => 30],
            'secondary_function_codes' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'preferred_style_code'     => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'light_level'              => ['type' => 'TINYINT', 'unsigned' => true, 'default' => 3],
            'maintenance_level'        => ['type' => 'ENUM', 'constraint' => ['rendah', 'sedang', 'tinggi'], 'default' => 'sedang'],
            'maintenance_score'        => ['type' => 'TINYINT', 'unsigned' => true, 'default' => 3],
            'irrigation_type'          => ['type' => 'ENUM', 'constraint' => ['manual', 'otomatis', 'belum_tahu'], 'default' => 'manual'],
            'soil_type'                => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'tidak_tahu'],
            'drainage_condition'       => ['type' => 'ENUM', 'constraint' => ['baik', 'sedang', 'buruk', 'tidak_tahu'], 'default' => 'tidak_tahu'],
            'water_availability'       => ['type' => 'ENUM', 'constraint' => ['melimpah', 'cukup', 'terbatas', 'tidak_tahu'], 'default' => 'tidak_tahu'],
            'flood_risk'               => ['type' => 'ENUM', 'constraint' => ['rendah', 'sedang', 'tinggi', 'tidak_tahu'], 'default' => 'tidak_tahu'],
            'plant_categories_pref'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'plant_color_pref'         => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'plant_size_pref'          => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'requested_plant_names'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'special_notes'            => ['type' => 'TEXT', 'null' => true],
            'created_at'               => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('session_id');
        $this->forge->addKey(['province', 'city_regency']);
        $this->forge->addKey('primary_function_code');
        $this->forge->addForeignKey('session_id', 'recommendation_sessions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('recommendation_inputs', true);

        // 14. recommendation_results
        $this->forge->addField([
            'id'                       => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'session_id'               => ['type' => 'BIGINT', 'unsigned' => true],
            'result_type'              => ['type' => 'ENUM', 'constraint' => ['catalog', 'generated', 'custom_request'], 'default' => 'catalog'],
            'rank_order'               => ['type' => 'SMALLINT', 'unsigned' => true, 'default' => 1],
            'theme_id'                 => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'concept_code'             => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'concept_name'             => ['type' => 'VARCHAR', 'constraint' => 160],
            'concept_description'      => ['type' => 'TEXT', 'null' => true],
            'style_code'               => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'primary_function_code'    => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'compatibility_status'     => ['type' => 'ENUM', 'constraint' => ['compatible', 'compatible_with_adjustment', 'needs_validation', 'not_recommended'], 'default' => 'compatible'],
            'is_budget_eligible'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'saw_preference_score'     => ['type' => 'DECIMAL', 'constraint' => '8,4', 'null' => true],
            'match_percentage'         => ['type' => 'DECIMAL', 'constraint' => '5,1', 'null' => true],
            'estimated_cost_min'       => ['type' => 'DECIMAL', 'constraint' => '15,2', 'null' => true],
            'estimated_cost_max'       => ['type' => 'DECIMAL', 'constraint' => '15,2', 'null' => true],
            'cost_confidence'          => ['type' => 'ENUM', 'constraint' => ['catalog_reference', 'component_estimate', 'insufficient_data'], 'default' => 'catalog_reference'],
            'maintenance_summary'      => ['type' => 'TEXT', 'null' => true],
            'limitations_note'         => ['type' => 'TEXT', 'null' => true],
            'saw_matrix_snapshot_json' => ['type' => 'LONGTEXT', 'null' => true],
            'created_at'               => ['type' => 'DATETIME', 'null' => true],
            'updated_at'               => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['session_id', 'rank_order']);
        $this->forge->addKey('result_type');
        $this->forge->addForeignKey('session_id', 'recommendation_sessions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('theme_id', 'spk_themes', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('recommendation_results', true);

        // 15. recommendation_result_items
        $this->forge->addField([
            'id'                   => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'result_id'            => ['type' => 'BIGINT', 'unsigned' => true],
            'item_type'            => ['type' => 'ENUM', 'constraint' => ['component', 'plant', 'material', 'adjustment'], 'default' => 'component'],
            'component_id'         => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'plant_requirement_id' => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'catalog_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'item_name'            => ['type' => 'VARCHAR', 'constraint' => 160],
            'role_label'           => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'compatibility_status' => ['type' => 'ENUM', 'constraint' => ['compatible', 'compatible_with_adjustment', 'needs_validation', 'not_recommended'], 'default' => 'compatible'],
            'estimated_cost_min'   => ['type' => 'DECIMAL', 'constraint' => '15,2', 'null' => true],
            'estimated_cost_max'   => ['type' => 'DECIMAL', 'constraint' => '15,2', 'null' => true],
            'reason'               => ['type' => 'TEXT', 'null' => true],
            'created_at'           => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['result_id', 'item_type']);
        $this->forge->addForeignKey('result_id', 'recommendation_results', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('component_id', 'landscape_components', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('plant_requirement_id', 'plant_environment_requirements', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('catalog_id', 'catalogs', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('recommendation_result_items', true);

        // 16. recommendation_explanations
        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'session_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'result_id'  => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'stage'      => ['type' => 'ENUM', 'constraint' => ['validation', 'environment', 'hard_filter', 'saw', 'composition', 'fallback'], 'default' => 'validation'],
            'severity'   => ['type' => 'ENUM', 'constraint' => ['info', 'warning', 'adjustment', 'blocker'], 'default' => 'info'],
            'rule_code'  => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'title'      => ['type' => 'VARCHAR', 'constraint' => 160],
            'detail'     => ['type' => 'TEXT'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['session_id', 'stage']);
        $this->forge->addKey('result_id');
        $this->forge->addForeignKey('session_id', 'recommendation_sessions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('result_id', 'recommendation_results', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('recommendation_explanations', true);

        // 17. custom_landscape_requests
        $this->forge->addField([
            'id'                       => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'request_code'             => ['type' => 'VARCHAR', 'constraint' => 40],
            'session_id'               => ['type' => 'BIGINT', 'unsigned' => true, 'null' => true],
            'user_id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'customer_name'            => ['type' => 'VARCHAR', 'constraint' => 150],
            'customer_email'           => ['type' => 'VARCHAR', 'constraint' => 150],
            'customer_phone'           => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'location_country'         => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => 'Indonesia'],
            'location_province'        => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'location_city'            => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
            'area_type'                => ['type' => 'ENUM', 'constraint' => ['indoor', 'semi_outdoor', 'outdoor'], 'default' => 'outdoor'],
            'orientation'              => ['type' => 'ENUM', 'constraint' => ['horizontal', 'vertikal'], 'default' => 'horizontal'],
            'area_m2'                  => ['type' => 'DECIMAL', 'constraint' => '10,2', 'null' => true],
            'budget_max'               => ['type' => 'DECIMAL', 'constraint' => '15,2', 'null' => true],
            'primary_function_code'    => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'secondary_function_codes' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'preferred_style_code'     => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'environmental_summary'    => ['type' => 'LONGTEXT', 'null' => true],
            'desired_plants_text'      => ['type' => 'TEXT', 'null' => true],
            'unmet_reason_code'        => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => 'customer_manual_request'],
            'unmet_reason_detail'      => ['type' => 'TEXT', 'null' => true],
            'customer_notes'           => ['type' => 'TEXT', 'null' => true],
            'status'                   => ['type' => 'ENUM', 'constraint' => ['submitted', 'under_review', 'needs_more_info', 'consultation_offered', 'proposal_prepared', 'accepted', 'rejected', 'closed'], 'default' => 'submitted'],
            'admin_notes'              => ['type' => 'TEXT', 'null' => true],
            'requested_info_prompt'    => ['type' => 'TEXT', 'null' => true],
            'proposal_summary'         => ['type' => 'TEXT', 'null' => true],
            'proposal_estimated_min'   => ['type' => 'DECIMAL', 'constraint' => '15,2', 'null' => true],
            'proposal_estimated_max'   => ['type' => 'DECIMAL', 'constraint' => '15,2', 'null' => true],
            'assigned_admin_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'converted_project_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'               => ['type' => 'DATETIME', 'null' => true],
            'updated_at'               => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('request_code');
        $this->forge->addKey(['status', 'created_at']);
        $this->forge->addKey(['user_id', 'created_at']);
        $this->forge->addKey('customer_email');
        $this->forge->addKey('unmet_reason_code');
        $this->forge->addForeignKey('session_id', 'recommendation_sessions', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('assigned_admin_id', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->addForeignKey('converted_project_id', 'projects', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('custom_landscape_requests', true);

        // 18. custom_request_status_histories
        $this->forge->addField([
            'id'                => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'custom_request_id' => ['type' => 'BIGINT', 'unsigned' => true],
            'old_status'        => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'new_status'        => ['type' => 'VARCHAR', 'constraint' => 40],
            'actor_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'actor_role'        => ['type' => 'ENUM', 'constraint' => ['client', 'admin', 'system'], 'default' => 'system'],
            'public_message'    => ['type' => 'TEXT', 'null' => true],
            'internal_note'     => ['type' => 'TEXT', 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['custom_request_id', 'created_at']);
        $this->forge->addForeignKey('custom_request_id', 'custom_landscape_requests', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('actor_id', 'users', 'id', 'CASCADE', 'SET NULL');
        $this->forge->createTable('custom_request_status_histories', true);
    }

    public function down()
    {
        $this->forge->dropTable('custom_request_status_histories', true);
        $this->forge->dropTable('custom_landscape_requests', true);
        $this->forge->dropTable('recommendation_explanations', true);
        $this->forge->dropTable('recommendation_result_items', true);
        $this->forge->dropTable('recommendation_results', true);
        $this->forge->dropTable('recommendation_inputs', true);
        $this->forge->dropTable('recommendation_sessions', true);
    }
}
