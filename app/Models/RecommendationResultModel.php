<?php

namespace App\Models;

use CodeIgniter\Model;

class RecommendationResultModel extends Model
{
    protected $table            = 'recommendation_results';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'session_id', 'result_type', 'rank_order', 'theme_id',
        'concept_code', 'concept_name', 'concept_description',
        'style_code', 'primary_function_code', 'compatibility_status',
        'is_budget_eligible', 'saw_preference_score', 'match_percentage',
        'estimated_cost_min', 'estimated_cost_max', 'cost_confidence',
        'maintenance_summary', 'limitations_note', 'saw_matrix_snapshot_json',
    ];
    protected $useTimestamps = true;
}
