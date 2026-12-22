<?php

namespace App\Models;

use CodeIgniter\Model;

class PlantEnvironmentRequirementModel extends Model
{
    protected $table            = 'plant_environment_requirements';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'code', 'local_name', 'scientific_name', 'plant_category', 'color_tags',
        'size_category', 'area_type', 'orientation', 'light_min', 'light_max',
        'temp_min_c', 'temp_max_c', 'humidity_min_pct', 'humidity_max_pct',
        'rainfall_tolerance', 'soil_types', 'drainage_need', 'flood_tolerance',
        'water_need', 'maintenance_level', 'watering_frequency', 'pruning_frequency',
        'fertilizing_frequency', 'catalog_id', 'legacy_theme_plant_id',
        'estimated_unit_cost', 'planting_notes', 'validation_status', 'data_source', 'is_active',
    ];
    protected $useTimestamps = true;
}
