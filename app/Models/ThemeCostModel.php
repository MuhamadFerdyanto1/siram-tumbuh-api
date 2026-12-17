<?php

namespace App\Models;

use CodeIgniter\Model;

class ThemeCostModel extends Model
{
    protected $table            = 'theme_costs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'theme_id',
        'soil_cost_min',
        'soil_cost_max',
        'plant_cost_min',
        'plant_cost_max',
        'hardscape_cost_min',
        'hardscape_cost_max',
        'labor_cost_min',
        'labor_cost_max',
        'total_cost_min',
        'total_cost_max',
        'price_source',
        'price_updated_at',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
