<?php

namespace App\Models;

use CodeIgniter\Model;

class RecommendationSessionModel extends Model
{
    protected $table            = 'recommendation_sessions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'session_uuid', 'user_id', 'customer_email', 'spk_configuration_id',
        'environmental_profile_id', 'profile_resolution_status', 'outcome_type',
        'validation_status', 'has_contradictions', 'needs_more_env_data',
        'summary_reason', 'input_snapshot_json', 'admin_review_status', 'admin_review_notes',
    ];
    protected $useTimestamps = true;
}
