<?php

namespace App\Models;

use CodeIgniter\Model;

class LandscapeStyleModel extends Model
{
    protected $table            = 'landscape_styles';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'code', 'name', 'slug', 'thumbnail_url', 'description', 'suitable_orientations',
        'min_recommended_area', 'typical_maintenance', 'is_active', 'sort_order',
    ];
    protected $useTimestamps = true;
}
