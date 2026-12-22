<?php

namespace App\Models;

use CodeIgniter\Model;

class LandscapeFunctionModel extends Model
{
    protected $table            = 'landscape_functions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'code', 'name', 'slug', 'legacy_c5_code', 'description',
        'requires_water_feature', 'min_recommended_area', 'is_active', 'sort_order',
    ];
    protected $useTimestamps = true;
}
