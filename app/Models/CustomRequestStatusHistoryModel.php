<?php

namespace App\Models;

use CodeIgniter\Model;

class CustomRequestStatusHistoryModel extends Model
{
    protected $table            = 'custom_request_status_histories';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'custom_request_id', 'old_status', 'new_status',
        'actor_id', 'actor_role', 'public_message', 'internal_note', 'created_at',
    ];
    protected $useTimestamps = false;
}
