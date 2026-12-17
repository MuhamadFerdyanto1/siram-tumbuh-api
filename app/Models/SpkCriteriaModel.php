<?php

namespace App\Models;

use CodeIgniter\Model;

class SpkCriteriaModel extends Model
{
    protected $table            = 'spk_criteria';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['name', 'type', 'weight', 'created_at'];

    // Dates
    protected $useTimestamps = false;
}
