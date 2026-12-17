<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectStatusLogModel extends Model
{
    protected $table            = 'project_status_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'project_id',
        'old_status',
        'new_status',
        'notes',
        'changed_by',
        'created_at',
    ];
    protected $useTimestamps = false;

    public static function record(int $projectId, ?string $oldStatus, string $newStatus, ?string $notes = null, ?string $changedBy = 'system'): void
    {
        try {
            (new self())->insert([
                'project_id' => $projectId,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'notes'      => $notes,
                'changed_by' => $changedBy,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            // Never block main workflow if logging fails before migration
        }
    }
}
