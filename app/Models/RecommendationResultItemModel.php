<?php

namespace App\Models;

use CodeIgniter\Model;

class RecommendationResultItemModel extends Model
{
    protected $table            = 'recommendation_result_items';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'result_id', 'item_type', 'component_id', 'plant_requirement_id',
        'catalog_id', 'item_name', 'role_label', 'compatibility_status',
        'estimated_cost_min', 'estimated_cost_max', 'reason', 'created_at',
    ];
    protected $useTimestamps = false;
}
