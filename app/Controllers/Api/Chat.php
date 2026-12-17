<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\MessageModel;
use CodeIgniter\API\ResponseTrait;

class Chat extends BaseController
{
    use ResponseTrait;

    public function index()
    {
        $model = new MessageModel();
        $projectId = $this->request->getVar('project_id');
        $customerName = $this->request->getVar('customer_name');
        
        if ($projectId) {
            $model->where('project_id', $projectId);
        }
        
        if ($customerName) {
            $model->where('customer_name', $customerName);
        }
        
        $messages = $model->orderBy('id', 'ASC')->findAll();

        return $this->respond($messages);
    }

    public function send()
    {
        $model   = new MessageModel();
        $message = trim((string) ($this->request->getVar('message') ?? ''));
        $role    = strtolower(trim((string) ($this->request->getVar('sender_role') ?? 'customer')));
        if ($message === '' || mb_strlen($message) > 1000) {
            return $this->fail('Pesan wajib diisi (maksimal 1000 karakter)', 400);
        }
        if (!in_array($role, ['customer', 'admin', 'bot'], true)) {
            $role = 'customer';
        }

        $data = [
            'project_id'    => $this->request->getVar('project_id') ?: null,
            'customer_name' => trim((string) ($this->request->getVar('customer_name') ?? '')),
            'sender_role'   => $role,
            'message'       => $message,
            'is_read'       => 0,
        ];

        if ($model->insert($data)) {
            $msgId = $model->getInsertID();
            if (($data['sender_role'] ?? '') === 'admin') {
                $targetEmail = null;
                if (!empty($data['project_id'])) {
                    $proj = (new \App\Models\ProjectModel())->find((int) $data['project_id']);
                    $targetEmail = $proj['klien_email'] ?? null;
                }
                if ($targetEmail) {
                    \App\Models\NotificationModel::notifyByEmail(
                        $targetEmail,
                        'new_chat',
                        'Pesan Baru dari Admin Mitra Rizki',
                        mb_strimwidth((string) $data['message'], 0, 120, '...'),
                        !empty($data['project_id']) ? (int) $data['project_id'] : null,
                        '/chat' . (!empty($data['project_id']) ? '?project_id=' . (int) $data['project_id'] : '')
                    );
                } elseif (!empty($data['customer_name'])) {
                    $u = (new \App\Models\UserModel())->where('name', $data['customer_name'])->first();
                    if ($u) {
                        \App\Models\NotificationModel::notifyUser(
                            (int) $u['id'],
                            'new_chat',
                            'Pesan Baru dari Admin Mitra Rizki',
                            mb_strimwidth((string) $data['message'], 0, 120, '...'),
                            null,
                            '/chat'
                        );
                    }
                }
            }
            return $this->respondCreated([
                'status'  => 'success',
                'message' => 'Message sent',
                'id'      => $msgId,
            ]);
        }

        return $this->fail('Failed to send message');
    }

    public function unreadCount()
    {
        $model = new MessageModel();
        return $this->respond(['count' => $model->getUnreadCount()]);
    }

    public function markAsRead()
    {
        $model = new MessageModel();
        $projectId = $this->request->getVar('project_id');
        $customerName = $this->request->getVar('customer_name');
        
        if ($projectId) {
            $model->where('project_id', $projectId);
        }
        
        if ($customerName) {
            $model->where('customer_name', $customerName);
        }
        
        $model->where('sender_role', 'customer')
              ->set(['is_read' => 1])
              ->update();

        return $this->respond(['status' => 'success']);
    }

    public function markCustomerRead()
    {
        $model        = new MessageModel();
        $projectId    = $this->request->getVar('project_id');
        $customerName = $this->request->getVar('customer_name');

        if (empty($customerName)) {
            return $this->fail('customer_name wajib diisi', 400);
        }
        if ($projectId) {
            $model->where('project_id', $projectId);
        }
        $model->where('customer_name', $customerName)
              ->whereIn('sender_role', ['admin', 'bot'])
              ->set(['is_read' => 1])
              ->update();

        return $this->respond(['status' => 'success']);
    }

    public function delete()
    {
        $model = new MessageModel();
        $customerName = $this->request->getVar('customer_name');
        
        if (!$customerName) {
            return $this->fail('Customer name is required');
        }
        
        $model->where('customer_name', $customerName)->delete();
        
        return $this->respondDeleted(['status' => 'success', 'message' => 'Chat history deleted']);
    }
}
