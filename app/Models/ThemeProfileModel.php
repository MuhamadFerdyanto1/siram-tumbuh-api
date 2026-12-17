<?php

namespace App\Models;

use CodeIgniter\Model;

class ThemeProfileModel extends Model
{
    protected $table            = 'theme_profiles';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'theme_id',
        'c1_score',
        'c2_score',
        'c4_reference',
        'c5_function',
        'created_at',
        'updated_at',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
