<?php

namespace App\Models;

use CodeIgniter\Model;

class EnvironmentalProfileModel extends Model
{
    protected $table            = 'environmental_profiles';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'profile_code', 'profile_name', 'climate_zone',
        'avg_temp_min_c', 'avg_temp_max_c', 'avg_humidity_pct', 'annual_rainfall_mm',
        'dominant_soil_type', 'typical_drainage', 'water_availability', 'flood_risk',
        'default_sunlight_level', 'soil_ph_note', 'adaptation_guidelines',
        'data_source', 'source_reference_url', 'validation_status', 'uncertainty_notes',
        'verified_by', 'verified_at',
    ];
    protected $useTimestamps = true;
}
