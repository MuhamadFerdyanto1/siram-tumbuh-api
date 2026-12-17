<?php

namespace App\Controllers\Api;

use App\Models\BookingSurveyModel;
use App\Models\NotificationModel;
use App\Models\ProjectModel;
use App\Models\ProjectStatusLogModel;
use App\Models\UserModel;

class Bookings extends BaseApiController
{
    public function index()
    {
        $db = \Config\Database::connect();
        $rows = $db->table('projects p')
            ->select('p.id, p.nama_klien, p.klien_email, p.telepon, p.alamat, p.status, p.created_at, bs.booking_status, bs.survey_date, bs.surveyor_id, bs.surveyor_name, bs.survey_notes, bs.documentation_photos, bs.confirmed_at')
            ->join('booking_surveys bs', 'bs.project_id = p.id', 'left')
            ->orderBy('p.id', 'DESC')
            ->get()
            ->getResultArray();

        return $this->sendResponse($rows, 'Daftar booking dan survei berhasil diambil', 200);
    }

    public function confirm($projectId = null)
    {
        $projectModel = new ProjectModel();
        $project      = $projectModel->find((int) $projectId);
        if (!$project) {
            return $this->sendError('Proyek/booking tidak ditemukan', 404);
        }

        $raw   = $this->request->getJSON(true) ?? $this->request->getPost();
        $notes = trim((string) ($raw['notes'] ?? 'Booking dikonfirmasi oleh admin'));

        $bsModel  = new BookingSurveyModel();
        $existing = $bsModel->where('project_id', (int) $projectId)->first();
        $payload  = [
            'project_id'     => (int) $projectId,
            'booking_status' => 'confirmed',
            'survey_notes'   => $notes,
            'confirmed_at'   => date('Y-m-d H:i:s'),
        ];

        if ($existing) {
            $bsModel->update((int) $existing['id'], $payload);
        } else {
            $bsModel->insert($payload);
        }

        ProjectStatusLogModel::record((int) $projectId, $project['status'] ?? null, 'Booking Dikonfirmasi', $notes, 'admin');
        NotificationModel::notifyByEmail(
            $project['klien_email'] ?? null,
            'booking_confirmed',
            'Booking Anda Dikonfirmasi',
            "Booking proyek #{$projectId} telah dikonfirmasi admin Mitra Rizki. Tim kami segera menjadwalkan survei lokasi.",
            (int) $projectId,
            "/proyek/{$projectId}"
        );

        return $this->sendResponse($bsModel->where('project_id', (int) $projectId)->first(), 'Booking berhasil dikonfirmasi', 200);
    }

    public function scheduleSurvey($projectId = null)
    {
        $projectModel = new ProjectModel();
        $project      = $projectModel->find((int) $projectId);
        if (!$project) {
            return $this->sendError('Proyek tidak ditemukan', 404);
        }

        $raw          = $this->request->getJSON(true) ?? $this->request->getPost();
        $surveyDate   = trim((string) ($raw['survey_date'] ?? ''));
        $surveyorId   = !empty($raw['surveyor_id']) ? (int) $raw['surveyor_id'] : null;
        $surveyorName = trim((string) ($raw['surveyor_name'] ?? ''));
        $surveyNotes  = trim((string) ($raw['survey_notes'] ?? ''));

        if ($surveyDate === '') {
            return $this->sendError('Tanggal survei wajib diisi', 400);
        }

        if ($surveyorId && $surveyorName === '') {
            $worker = (new UserModel())->find($surveyorId);
            $surveyorName = $worker['name'] ?? 'Tim Survei Mitra Rizki';
        }

        $bsModel  = new BookingSurveyModel();
        $existing = $bsModel->where('project_id', (int) $projectId)->first();
        $data = [
            'project_id'     => (int) $projectId,
            'booking_status' => 'survey_scheduled',
            'survey_date'    => $surveyDate,
            'surveyor_id'    => $surveyorId,
            'surveyor_name'  => $surveyorName ?: 'Tim Survei Mitra Rizki',
            'survey_notes'   => $surveyNotes ?: null,
        ];

        if ($existing) {
            $bsModel->update((int) $existing['id'], $data);
        } else {
            $bsModel->insert($data);
        }

        // Sync to projects.timeline.survei for Customer Web & Flutter consistency
        $timeline = $project['timeline'] ?? [];
        if (is_string($timeline)) {
            $timeline = json_decode($timeline, true) ?? [];
        }
        $timeline['survei'] = substr($surveyDate, 0, 10);
        $projectModel->update((int) $projectId, [
            'timeline' => json_encode($timeline),
            'status'   => 'Survei Terjadwal',
        ]);

        ProjectStatusLogModel::record(
            (int) $projectId,
            $project['status'] ?? null,
            'Survei Terjadwal',
            "Survei dijadwalkan {$surveyDate} oleh {$data['surveyor_name']}",
            'admin'
        );
        NotificationModel::notifyByEmail(
            $project['klien_email'] ?? null,
            'survey_scheduled',
            'Jadwal Survei Lokasi Ditetapkan',
            "Survei lokasi proyek #{$projectId} dijadwalkan pada {$surveyDate} bersama petugas {$data['surveyor_name']}.",
            (int) $projectId,
            "/proyek/{$projectId}"
        );

        return $this->sendResponse($bsModel->where('project_id', (int) $projectId)->first(), 'Jadwal survei berhasil disimpan', 200);
    }

    public function uploadSurveyDoc($projectId = null)
    {
        $project = (new ProjectModel())->find((int) $projectId);
        if (!$project) {
            return $this->sendError('Proyek tidak ditemukan', 404);
        }

        $file = $this->request->getFile('photo') ?? $this->request->getFile('file');
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return $this->sendError('File dokumentasi survei tidak valid', 400);
        }

        if ($file->getSize() > 5 * 1024 * 1024) {
            return $this->sendError('Ukuran file maksimal 5 MB', 400);
        }

        $ext  = strtolower($file->guessExtension() ?: $file->getClientExtension());
        $mime = strtolower((string) $file->getMimeType());
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) || !in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return $this->sendError('Dokumentasi survei harus berupa gambar JPG, PNG, atau WebP', 400);
        }

        $dir = FCPATH . 'uploads/surveys';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        $newName = $file->getRandomName();
        $file->move($dir, $newName);
        $url = 'uploads/surveys/' . $newName;

        $bsModel  = new BookingSurveyModel();
        $existing = $bsModel->where('project_id', (int) $projectId)->first();
        $photos   = [];
        if ($existing && !empty($existing['documentation_photos'])) {
            $photos = json_decode((string) $existing['documentation_photos'], true) ?? [];
        }
        $photos[] = ['url' => $url, 'uploaded_at' => date('Y-m-d H:i:s')];

        if ($existing) {
            $bsModel->update((int) $existing['id'], [
                'booking_status'       => 'survey_completed',
                'documentation_photos' => json_encode($photos),
            ]);
        } else {
            $bsModel->insert([
                'project_id'           => (int) $projectId,
                'booking_status'       => 'survey_completed',
                'documentation_photos' => json_encode($photos),
            ]);
        }

        return $this->sendResponse(['url' => $url, 'photos' => $photos], 'Dokumentasi survei berhasil diunggah', 201);
    }
}
