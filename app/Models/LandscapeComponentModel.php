<?php

namespace App\Models;

use CodeIgniter\Model;

class LandscapeComponentModel extends Model
{
    protected $table            = 'landscape_components';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'code', 'name', 'component_type', 'style_id', 'function_id', 'description',
        'orientation', 'area_type', 'min_area_m2', 'max_area_m2',
        'light_min', 'light_max', 'maintenance_level', 'maintenance_score',
        'water_need', 'soil_compatibility', 'drainage_requirement',
        'cost_min_per_m2', 'cost_max_per_m2', 'fixed_cost_min', 'fixed_cost_max',
        'cost_source', 'validation_status', 'is_active',
    ];
    protected $useTimestamps = true;
}
