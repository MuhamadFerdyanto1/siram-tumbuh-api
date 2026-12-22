<?php

namespace App\Models;

use CodeIgniter\Model;

class SpkThemeModel extends Model
{
    protected $table            = 'spk_themes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'theme_code',
        'theme_name',
        'primary_function',
        'orientation',
        'design_character',
        'description',
        'lighting_requirement',
        'suitability_reason',
        'hardscape_drainage',
        'maintenance_schedule',
        'maintenance_effort',
        'key_advantage',
        'key_limitation',
        'min_area',
        'max_area',
        'thumbnail_url',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
