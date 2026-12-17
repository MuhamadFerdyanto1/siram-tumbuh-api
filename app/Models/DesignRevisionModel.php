<?php

namespace App\Models;

use CodeIgniter\Model;

class DesignRevisionModel extends Model
{
    protected $table            = 'design_revisions';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'project_id',
        'version',
        'design_url',
        'status',
        'customer_notes',
        'admin_notes',
        'created_by',
        'created_at',
        'updated_at',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
