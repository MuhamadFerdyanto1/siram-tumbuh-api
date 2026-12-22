<?php

namespace App\Models;

use CodeIgniter\Model;

class RecommendationInputModel extends Model
{
    protected $table            = 'recommendation_inputs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'session_id', 'country', 'province', 'city_regency', 'district',
        'area_type', 'orientation', 'area_m2', 'budget_max',
        'primary_function_code', 'secondary_function_codes', 'preferred_style_code',
        'light_level', 'maintenance_level', 'maintenance_score', 'irrigation_type',
        'soil_type', 'drainage_condition', 'water_availability', 'flood_risk',
        'plant_categories_pref', 'plant_color_pref', 'plant_size_pref',
        'requested_plant_names', 'special_notes', 'created_at',
    ];
    protected $useTimestamps = false;
}
