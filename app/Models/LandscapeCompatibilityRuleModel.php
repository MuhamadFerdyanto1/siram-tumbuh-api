<?php

namespace App\Models;

use CodeIgniter\Model;

class LandscapeCompatibilityRuleModel extends Model
{
    protected $table            = 'landscape_compatibility_rules';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'rule_code', 'rule_name', 'rule_scope', 'condition_json',
        'outcome_status', 'message_template', 'suggested_adjustment',
        'priority', 'is_active',
    ];
    protected $useTimestamps = true;
}
