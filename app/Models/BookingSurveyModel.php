<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingSurveyModel extends Model
{
    protected $table            = 'booking_surveys';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'project_id',
        'booking_status',
        'survey_date',
        'surveyor_id',
        'surveyor_name',
        'survey_notes',
        'documentation_photos',
        'confirmed_at',
        'created_at',
        'updated_at',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}
