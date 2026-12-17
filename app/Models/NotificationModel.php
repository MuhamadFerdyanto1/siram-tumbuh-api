<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $table            = 'notifications';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id',
        'project_id',
        'type',
        'title',
        'body',
        'link_url',
        'is_read',
        'read_at',
        'created_at',
    ];
    protected $useTimestamps = false;

    public static function notifyUser(int $userId, string $type, string $title, string $body, ?int $projectId = null, ?string $linkUrl = null): void
    {
        try {
            (new self())->insert([
                'user_id'    => $userId,
                'project_id' => $projectId,
                'type'       => $type,
                'title'      => $title,
                'body'       => $body,
                'link_url'   => $linkUrl,
                'is_read'    => 0,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            // Never break operational requests if notifications table is unavailable
        }
    }

    public static function notifyByEmail(?string $email, string $type, string $title, string $body, ?int $projectId = null, ?string $linkUrl = null): void
    {
        if (empty($email)) {
            return;
        }
        try {
            $user = (new UserModel())->where('email', strtolower(trim($email)))->first();
            if ($user && !empty($user['id'])) {
                self::notifyUser((int) $user['id'], $type, $title, $body, $projectId, $linkUrl);
            }
        } catch (\Throwable $e) {
        }
    }
}
