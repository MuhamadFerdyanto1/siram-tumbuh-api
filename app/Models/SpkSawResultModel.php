<?php

namespace App\Models;

use CodeIgniter\Model;

class SpkSawResultModel extends Model
{
    protected $table            = 'spk_saw_results';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'theme_id',
        'input_area',
        'input_budget',
        'input_c1',
        'input_c2',
        'input_c5',
        'c4_dynamic_score',
        'estimated_rab_min',
        'estimated_rab_max',
        'is_budget_eligible',
        'preference_score',
        'ranking',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
