<?php

namespace App\Controllers\Api;

use App\Models\CustomLandscapeRequestModel;
use App\Models\CustomRequestStatusHistoryModel;
use App\Services\Recommendation\RecommendationOrchestrator;

class CustomLandscapeRequestController extends BaseApiController
{
    /**
     * POST /api/custom-requests
     */
    public function create()
    {
        $raw = $this->request->getJSON(true) ?? $this->request->getPost();
        if (!is_array($raw)) {
            $raw = [];
        }

        $authUser = $this->resolveAuthenticatedUser();
        $res = (new RecommendationOrchestrator())->createCustomRequest($raw, $authUser);

        if (!$res['ok']) {
            return $this->sendError($res['message'] ?? 'Gagal menyimpan permintaan khusus', $res['status'] ?? 422);
        }

        $req = $res['request'];
        unset($req['admin_notes']);

        return $this->sendResponse($req, 'Permintaan konsultasi taman khusus berhasil diajukan', 201);
    }

    /**
     * GET /api/custom-requests/mine (Bearer Auth Wajib)
     */
    public function mine()
    {
        $authUser = $this->resolveAuthenticatedUser();
        if (!$authUser) {
            return $this->sendError('Autentikasi diperlukan untuk melihat daftar permintaan khusus Anda.', 401);
        }

        $model = new CustomLandscapeRequestModel();
        $rows = $model->groupStart()
                ->where('user_id', (int) $authUser['id'])
                ->orWhere('LOWER(customer_email)', strtolower((string) $authUser['email']))
            ->groupEnd()
            ->orderBy('id', 'DESC')
            ->findAll();

        $histModel = new CustomRequestStatusHistoryModel();
        foreach ($rows as &$row) {
            unset($row['admin_notes']);
            $histories = $histModel->where('custom_request_id', (int) $row['id'])->orderBy('id', 'ASC')->findAll();
            foreach ($histories as &$h) {
                unset($h['internal_note']);
            }
            $row['histories'] = $histories;
        }

        return $this->sendResponse($rows, 'Daftar permintaan konsultasi khusus Anda berhasil diambil', 200);
    }

    /**
     * GET /api/custom-requests/{id} (Bearer Auth + Ownership Check)
     */
    public function show($id = null)
    {
        $authUser = $this->resolveAuthenticatedUser();
        if (!$authUser) {
            return $this->sendError('Autentikasi diperlukan.', 401);
        }

        $row = (new CustomLandscapeRequestModel())->find((int) $id);
        if (!$row) {
            return $this->sendError('Permintaan khusus tidak ditemukan.', 404);
        }

        if (!$this->ownsRequest($row, $authUser)) {
            return $this->sendError('Akses ditolak: permintaan ini bukan milik akun Anda.', 403);
        }

        unset($row['admin_notes']);
        $histories = (new CustomRequestStatusHistoryModel())
            ->where('custom_request_id', (int) $row['id'])
            ->orderBy('id', 'ASC')
            ->findAll();
        foreach ($histories as &$h) {
            unset($h['internal_note']);
        }
        $row['histories'] = $histories;

        return $this->sendResponse($row, 'Detail permintaan khusus berhasil diambil', 200);
    }

    /**
     * POST /api/custom-requests/{id}/reply-info
     * Pelanggan melengkapi informasi tambahan saat status needs_more_info.
     */
    public function replyInfo($id = null)
    {
        $authUser = $this->resolveAuthenticatedUser();
        if (!$authUser) {
            return $this->sendError('Autentikasi diperlukan.', 401);
        }

        $model = new CustomLandscapeRequestModel();
        $row   = $model->find((int) $id);
        if (!$row) {
            return $this->sendError('Permintaan khusus tidak ditemukan.', 404);
        }

        if (!$this->ownsRequest($row, $authUser)) {
            return $this->sendError('Akses ditolak: permintaan ini bukan milik akun Anda.', 403);
        }

        $raw   = $this->request->getJSON(true) ?? $this->request->getPost();
        $reply = trim((string) ($raw['message'] ?? $raw['additional_info'] ?? ''));
        if ($reply === '') {
            return $this->sendError('Informasi tambahan wajib diisi.', 422);
        }

        $oldStatus = $row['status'];
        $newStatus = ($oldStatus === 'needs_more_info') ? 'under_review' : $oldStatus;

        $combinedNotes = trim((string) ($row['customer_notes'] ?? ''));
        $combinedNotes .= ($combinedNotes !== '' ? "\n\n" : '') . '[Tambahan Info ' . date('Y-m-d H:i') . '] ' . $reply;

        $model->update((int) $row['id'], [
            'customer_notes' => $combinedNotes,
            'status'         => $newStatus,
        ]);

        (new CustomRequestStatusHistoryModel())->insert([
            'custom_request_id' => (int) $row['id'],
            'old_status'        => $oldStatus,
            'new_status'        => $newStatus,
            'actor_id'          => (int) $authUser['id'],
            'actor_role'        => 'client',
            'public_message'    => $reply,
            'internal_note'     => null,
            'created_at'        => date('Y-m-d H:i:s'),
        ]);

        $updated = $model->find((int) $row['id']);
        unset($updated['admin_notes']);

        return $this->sendResponse($updated, 'Informasi tambahan berhasil dikirim ke admin.', 200);
    }

    private function ownsRequest(array $row, array $user): bool
    {
        if (($user['role'] ?? '') === 'admin') {
            return true;
        }
        if (!empty($row['user_id']) && (int) $row['user_id'] === (int) $user['id']) {
            return true;
        }
        return strtolower(trim((string) ($row['customer_email'] ?? ''))) === strtolower(trim((string) ($user['email'] ?? '')));
    }
}
