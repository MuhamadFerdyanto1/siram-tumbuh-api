<?php

namespace App\Models;

use CodeIgniter\Model;

class SpkConfigurationModel extends Model
{
    protected $table            = 'spk_configurations';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'version_code', 'name', 'description',
        'c1_weight', 'c2_weight', 'c3_hard_filter_enabled', 'c4_weight', 'c5_weight',
        'large_scale_threshold_m2', 'max_auto_area_m2', 'min_adaptive_components',
        'is_active', 'activated_at', 'created_by',
    ];
    protected $useTimestamps = true;

    public function getActiveConfig(): array
    {
        $row = $this->where('is_active', 1)->orderBy('id', 'DESC')->first();
        if ($row) {
            return $row;
        }
        return [
            'id'                       => null,
            'version_code'             => 'v2.0-adaptive-hybrid',
            'name'                     => 'Default Adaptive Hybrid v2.0',
            'c1_weight'                => 25.00,
            'c2_weight'                => 30.00,
            'c3_hard_filter_enabled'   => 1,
            'c4_weight'                => 20.00,
            'c5_weight'                => 25.00,
            'large_scale_threshold_m2' => 500.00,
            'max_auto_area_m2'         => 2000.00,
            'min_adaptive_components'  => 2,
        ];
    }
}
