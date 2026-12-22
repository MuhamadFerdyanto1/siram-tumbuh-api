<?php

namespace App\Controllers\Api;

use App\Models\AuditLogModel;
use App\Models\BookingSurveyModel;
use App\Models\CustomLandscapeRequestModel;
use App\Models\CustomRequestStatusHistoryModel;
use App\Models\NotificationModel;
use App\Models\ProjectModel;
use App\Models\ProjectStatusLogModel;
use App\Models\RecommendationExplanationModel;
use App\Models\RecommendationInputModel;
use App\Models\RecommendationResultItemModel;
use App\Models\RecommendationResultModel;
use App\Models\RecommendationSessionModel;

class AdminRecommendationController extends BaseApiController
{
    /**
     * GET /api/admin/recommendations
     * Riwayat sesi rekomendasi beserta input ringkas & hasil.
     */
    public function sessions()
    {
        $admin = $this->requireAdminUser();
        if (!$admin) {
            return $this->sendError('Akses ditolak: hanya admin yang diizinkan.', 403);
        }

        $db = \Config\Database::connect();
        $rows = $db->table('recommendation_sessions s')
            ->select('s.id, s.session_uuid, s.customer_email, s.profile_resolution_status, s.outcome_type, s.validation_status, s.has_contradictions, s.admin_review_status, s.summary_reason, s.created_at, i.city_regency, i.province, i.area_type, i.orientation, i.area_m2, i.budget_max, i.primary_function_code, i.preferred_style_code')
            ->join('recommendation_inputs i', 'i.session_id = s.id', 'left')
            ->orderBy('s.id', 'DESC')
            ->limit(100)
            ->get()
            ->getResultArray();

        $summary = [
            'total'          => count($rows),
            'catalog'        => 0,
            'generated'      => 0,
            'custom_request' => 0,
            'clarification'  => 0,
        ];
        foreach ($rows as $r) {
            if ($r['outcome_type'] === 'catalog') {
                $summary['catalog']++;
            } elseif ($r['outcome_type'] === 'generated') {
                $summary['generated']++;
            } elseif ($r['outcome_type'] === 'custom_request') {
                $summary['custom_request']++;
            } else {
                $summary['clarification']++;
            }
        }

        return $this->sendResponse(['summary' => $summary, 'sessions' => $rows], 'Riwayat rekomendasi berhasil diambil', 200);
    }

    /**
     * GET /api/admin/recommendations/{uuid}
     */
    public function showSession($uuid = null)
    {
        $admin = $this->requireAdminUser();
        if (!$admin) {
            return $this->sendError('Akses ditolak.', 403);
        }

        $session = (new RecommendationSessionModel())->where('session_uuid', (string) $uuid)->first();
        if (!$session) {
            return $this->sendError('Sesi rekomendasi tidak ditemukan.', 404);
        }

        $sid = (int) $session['id'];
        $input = (new RecommendationInputModel())->where('session_id', $sid)->first();
        $results = (new RecommendationResultModel())->where('session_id', $sid)->orderBy('rank_order', 'ASC')->findAll();
        $itemModel = new RecommendationResultItemModel();
        foreach ($results as &$r) {
            $r['items'] = $itemModel->where('result_id', (int) $r['id'])->findAll();
        }
        $explanations = (new RecommendationExplanationModel())->where('session_id', $sid)->orderBy('id', 'ASC')->findAll();

        return $this->sendResponse([
            'session'      => $session,
            'input'        => $input,
            'results'      => $results,
            'explanations' => $explanations,
        ], 'Detail sesi rekomendasi admin berhasil diambil', 200);
    }

    /**
     * PUT /api/admin/recommendations/{uuid}/review
     */
    public function reviewSession($uuid = null)
    {
        $admin = $this->requireAdminUser();
        if (!$admin) {
            return $this->sendError('Akses ditolak.', 403);
        }

        $model = new RecommendationSessionModel();
        $session = $model->where('session_uuid', (string) $uuid)->first();
        if (!$session) {
            return $this->sendError('Sesi rekomendasi tidak ditemukan.', 404);
        }

        $data   = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $status = in_array(($data['admin_review_status'] ?? ''), ['unreviewed', 'reviewed', 'flagged'], true)
            ? $data['admin_review_status']
            : 'reviewed';
        $notes = trim((string) ($data['admin_review_notes'] ?? ''));

        $model->update((int) $session['id'], [
            'admin_review_status' => $status,
            'admin_review_notes'  => $notes ?: null,
        ]);

        AuditLogModel::record('recommendation.review', 'recommendation_session', (string) $session['id'], $admin, ['status' => $status]);

        return $this->sendResponse($model->find((int) $session['id']), 'Review sesi rekomendasi disimpan', 200);
    }

    /**
     * GET /api/admin/custom-requests
     * Termasuk analitik kebutuhan yang sering belum terakomodasi (Gap Analytics).
     */
    public function customRequests()
    {
        $admin = $this->requireAdminUser();
        if (!$admin) {
            return $this->sendError('Akses ditolak.', 403);
        }

        $db = \Config\Database::connect();
        $rows = (new CustomLandscapeRequestModel())->orderBy('id', 'DESC')->findAll();

        $topReasons = $db->table('custom_landscape_requests')
            ->select('unmet_reason_code, COUNT(*) as total')
            ->groupBy('unmet_reason_code')
            ->orderBy('total', 'DESC')
            ->limit(6)
            ->get()
            ->getResultArray();

        $topCities = $db->table('custom_landscape_requests')
            ->select('location_city, location_province, COUNT(*) as total')
            ->where('location_city IS NOT NULL')
            ->groupBy(['location_city', 'location_province'])
            ->orderBy('total', 'DESC')
            ->limit(6)
            ->get()
            ->getResultArray();

        $topFunctions = $db->table('custom_landscape_requests')
            ->select('primary_function_code, COUNT(*) as total')
            ->where('primary_function_code IS NOT NULL')
            ->groupBy('primary_function_code')
            ->orderBy('total', 'DESC')
            ->limit(6)
            ->get()
            ->getResultArray();

        return $this->sendResponse([
            'requests'  => $rows,
            'analytics' => [
                'total_requests' => count($rows),
                'top_reasons'    => $topReasons,
                'top_cities'     => $topCities,
                'top_functions'  => $topFunctions,
            ],
        ], 'Daftar custom landscape requests berhasil diambil', 200);
    }

    /**
     * GET /api/admin/custom-requests/{id}
     */
    public function showCustomRequest($id = null)
    {
        $admin = $this->requireAdminUser();
        if (!$admin) {
            return $this->sendError('Akses ditolak.', 403);
        }

        $row = (new CustomLandscapeRequestModel())->find((int) $id);
        if (!$row) {
            return $this->sendError('Custom request tidak ditemukan.', 404);
        }

        $row['histories'] = (new CustomRequestStatusHistoryModel())
            ->where('custom_request_id', (int) $row['id'])
            ->orderBy('id', 'ASC')
            ->findAll();

        return $this->sendResponse($row, 'Detail custom request berhasil diambil', 200);
    }

    /**
     * PUT /api/admin/custom-requests/{id}/status
     */
    public function updateCustomRequestStatus($id = null)
    {
        $admin = $this->requireAdminUser();
        if (!$admin) {
            return $this->sendError('Akses ditolak.', 403);
        }

        $model = new CustomLandscapeRequestModel();
        $row   = $model->find((int) $id);
        if (!$row) {
            return $this->sendError('Custom request tidak ditemukan.', 404);
        }

        $data      = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $newStatus = trim((string) ($data['status'] ?? ''));
        if (!in_array($newStatus, CustomLandscapeRequestModel::VALID_STATUSES, true)) {
            return $this->sendError('Status permintaan tidak valid.', 422);
        }

        $update = [
            'status'            => $newStatus,
            'assigned_admin_id' => (int) $admin['id'],
        ];
        if (array_key_exists('admin_notes', $data)) {
            $update['admin_notes'] = trim((string) $data['admin_notes']) ?: null;
        }
        if (array_key_exists('requested_info_prompt', $data)) {
            $update['requested_info_prompt'] = trim((string) $data['requested_info_prompt']) ?: null;
        }
        if (array_key_exists('proposal_summary', $data)) {
            $update['proposal_summary'] = trim((string) $data['proposal_summary']) ?: null;
        }
        if (isset($data['proposal_estimated_min']) && $data['proposal_estimated_min'] !== '') {
            $update['proposal_estimated_min'] = (float) $data['proposal_estimated_min'];
        }
        if (isset($data['proposal_estimated_max']) && $data['proposal_estimated_max'] !== '') {
            $update['proposal_estimated_max'] = (float) $data['proposal_estimated_max'];
        }

        $model->update((int) $id, $update);

        $publicMsg = trim((string) ($data['public_message'] ?? $data['requested_info_prompt'] ?? $data['proposal_summary'] ?? "Status permintaan diperbarui menjadi {$newStatus}."));
        (new CustomRequestStatusHistoryModel())->insert([
            'custom_request_id' => (int) $id,
            'old_status'        => $row['status'],
            'new_status'        => $newStatus,
            'actor_id'          => (int) $admin['id'],
            'actor_role'        => 'admin',
            'public_message'    => $publicMsg,
            'internal_note'     => trim((string) ($data['admin_notes'] ?? '')) ?: null,
            'created_at'        => date('Y-m-d H:i:s'),
        ]);

        NotificationModel::notifyByEmail(
            $row['customer_email'] ?? null,
            'custom_request_updated',
            'Pembaruan Permintaan Khusus (' . $row['request_code'] . ')',
            $publicMsg,
            null,
            '/permintaan-khusus'
        );

        AuditLogModel::record('custom_request.status_update', 'custom_landscape_request', (string) $id, $admin, [
            'old_status' => $row['status'],
            'new_status' => $newStatus,
        ]);

        return $this->sendResponse($model->find((int) $id), 'Status permintaan khusus berhasil diperbarui', 200);
    }

    /**
     * POST /api/admin/custom-requests/{id}/convert-project
     * Mengonversi custom request menjadi proyek resmi di `projects` + `booking_surveys` (tanpa duplikasi).
     */
    public function convertToProject($id = null)
    {
        $admin = $this->requireAdminUser();
        if (!$admin) {
            return $this->sendError('Akses ditolak.', 403);
        }

        $reqModel = new CustomLandscapeRequestModel();
        $row      = $reqModel->find((int) $id);
        if (!$row) {
            return $this->sendError('Custom request tidak ditemukan.', 404);
        }

        if (!empty($row['converted_project_id'])) {
            return $this->sendError('Permintaan ini sudah pernah dikonversi ke proyek #' . $row['converted_project_id'], 409);
        }

        $location = trim(implode(', ', array_filter([$row['location_city'], $row['location_province'], $row['location_country']])));
        $projectId = (new ProjectModel())->insert([
            'nama_klien'  => $row['customer_name'],
            'alamat'      => $location ?: 'Menunggu detail alamat survei',
            'telepon'     => $row['customer_phone'],
            'klien_email' => $row['customer_email'],
            'progress'    => 0,
            'status'      => 'Menunggu Survei',
            'is_archived' => 0,
            'survey'      => json_encode([
                'custom_request_code' => $row['request_code'],
                'area_m2'             => $row['area_m2'],
                'orientation'         => $row['orientation'],
                'area_type'           => $row['area_type'],
                'proposal_summary'    => $row['proposal_summary'],
            ], JSON_UNESCAPED_UNICODE),
            'rabItems'    => json_encode([]),
            'timeline'    => json_encode([]),
        ]);

        (new BookingSurveyModel())->insert([
            'project_id'     => $projectId,
            'booking_status' => 'confirmed',
            'survey_notes'   => 'Dikonversi dari Custom Request ' . $row['request_code'],
            'confirmed_at'   => date('Y-m-d H:i:s'),
        ]);

        ProjectStatusLogModel::record($projectId, null, 'Menunggu Survei', 'Dikonversi dari Custom Request ' . $row['request_code'], $admin['email'] ?? 'admin');

        $reqModel->update((int) $id, [
            'status'               => 'accepted',
            'converted_project_id' => $projectId,
            'assigned_admin_id'    => (int) $admin['id'],
        ]);

        (new CustomRequestStatusHistoryModel())->insert([
            'custom_request_id' => (int) $id,
            'old_status'        => $row['status'],
            'new_status'        => 'accepted',
            'actor_id'          => (int) $admin['id'],
            'actor_role'        => 'admin',
            'public_message'    => "Permintaan khusus Anda telah dikonversi menjadi Proyek #{$projectId}. Tim kami segera menjadwalkan survei.",
            'internal_note'     => "Converted to projects.id={$projectId}",
            'created_at'        => date('Y-m-d H:i:s'),
        ]);

        NotificationModel::notifyByEmail(
            $row['customer_email'] ?? null,
            'custom_request_converted',
            'Permintaan Khusus Menjadi Proyek #' . $projectId,
            "Pengajuan {$row['request_code']} telah disetujui dan masuk ke daftar proyek Anda.",
            $projectId,
            "/proyek/{$projectId}"
        );

        AuditLogModel::record('custom_request.convert_project', 'custom_landscape_request', (string) $id, $admin, ['project_id' => $projectId]);

        return $this->sendResponse([
            'custom_request_id' => (int) $id,
            'project_id'        => $projectId,
        ], 'Custom request berhasil dikonversi menjadi proyek #' . $projectId, 201);
    }
}
