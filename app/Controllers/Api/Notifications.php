<?php

namespace App\Controllers\Api;

use App\Models\NotificationModel;

class Notifications extends BaseApiController
{
    public function index()
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->sendError('Autentikasi diperlukan', 401);
        }

        $userId     = (int) $user['id'];
        $unreadOnly = (string) $this->request->getGet('unread') === '1';

        $model   = new NotificationModel();
        $builder = $model->where('user_id', $userId);
        if ($unreadOnly) {
            $builder = $builder->where('is_read', 0);
        }

        $items = $builder->orderBy('id', 'DESC')->findAll(50);

        $unreadCount = (new NotificationModel())
            ->where('user_id', $userId)
            ->where('is_read', 0)
            ->countAllResults();

        return $this->sendResponse([
            'notifications' => $items,
            'unread_count'  => (int) $unreadCount,
        ], 'Notifikasi berhasil diambil', 200);
    }

    public function markRead($id = null)
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->sendError('Autentikasi diperlukan', 401);
        }

        $model = new NotificationModel();
        $notif = $model->where('id', (int) $id)->where('user_id', (int) $user['id'])->first();
        if (!$notif) {
            return $this->sendError('Notifikasi tidak ditemukan', 404);
        }

        $model->update((int) $id, [
            'is_read' => 1,
            'read_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->sendResponse(['id' => (int) $id], 'Notifikasi ditandai sudah dibaca', 200);
    }

    public function markAllRead()
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) {
            return $this->sendError('Autentikasi diperlukan', 401);
        }

        (new NotificationModel())
            ->where('user_id', (int) $user['id'])
            ->where('is_read', 0)
            ->set([
                'is_read' => 1,
                'read_at' => date('Y-m-d H:i:s'),
            ])
            ->update();

        return $this->sendResponse(null, 'Semua notifikasi ditandai sudah dibaca', 200);
    }
}
