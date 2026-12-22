<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomLandscapeRequestModel extends Model
{
    protected $table            = 'custom_landscape_requests';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'request_code', 'session_id', 'user_id',
        'customer_name', 'customer_email', 'customer_phone',
        'location_country', 'location_province', 'location_city',
        'area_type', 'orientation', 'area_m2', 'budget_max',
        'primary_function_code', 'secondary_function_codes', 'preferred_style_code',
        'environmental_summary', 'desired_plants_text',
        'unmet_reason_code', 'unmet_reason_detail', 'customer_notes',
        'status', 'admin_notes', 'requested_info_prompt',
        'proposal_summary', 'proposal_estimated_min', 'proposal_estimated_max',
        'assigned_admin_id', 'converted_project_id',
    ];
    protected $useTimestamps = true;

    public const VALID_STATUSES = [
        'submitted',
        'under_review',
        'needs_more_info',
        'consultation_offered',
        'proposal_prepared',
        'accepted',
        'rejected',
        'closed',
    ];

    public static function generateRequestCode(): string
    {
        return 'CLR-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
    }
}
