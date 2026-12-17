<?php

namespace App\Models;

use CodeIgniter\Model;

class AuditLogModel extends Model
{
    protected $table            = 'audit_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id',
        'actor_email',
        'actor_role',
        'action',
        'entity_type',
        'entity_id',
        'ip_address',
        'user_agent',
        'metadata',
        'created_at',
    ];
    protected $useTimestamps = false;

    public static function record(
        string $action,
        ?string $entityType = null,
        ?string $entityId = null,
        ?array $actor = null,
        array $metadata = []
    ): void {
        try {
            $request = service('request');
            (new self())->insert([
                'user_id'     => isset($actor['id']) ? (int) $actor['id'] : null,
                'actor_email' => $actor['email'] ?? null,
                'actor_role'  => $actor['role'] ?? null,
                'action'      => $action,
                'entity_type' => $entityType,
                'entity_id'   => $entityId,
                'ip_address'  => method_exists($request, 'getIPAddress') ? $request->getIPAddress() : null,
                'user_agent'  => method_exists($request, 'getUserAgent') ? mb_strimwidth((string) $request->getUserAgent(), 0, 250, '') : null,
                'metadata'    => !empty($metadata) ? json_encode($metadata, JSON_UNESCAPED_UNICODE) : null,
                'created_at'  => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            // Audit failure must never break primary transaction
        }
    }
}
