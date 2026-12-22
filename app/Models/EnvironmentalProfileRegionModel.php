<?php

namespace App\Models;

use CodeIgniter\Model;

class EnvironmentalProfileRegionModel extends Model
{
    protected $table            = 'environmental_profile_regions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'environmental_profile_id', 'country', 'province', 'city_regency',
        'district', 'match_priority', 'is_active',
    ];
    protected $useTimestamps = true;
}
