<?php

namespace App\Models;

use CodeIgniter\Model;

class ThemePlantModel extends Model
{
    protected $table            = 'theme_plants';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'theme_id',
        'local_name',
        'scientific_name',
        'photo_url',
        'description',
        'light_need',
        'water_need',
        'maintenance_level',
        'estimated_price',
        'growth_character',
        'pontianak_suitability',
        'planting_treatment',
        'created_at',
        'updated_at',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
