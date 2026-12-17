<?php

namespace App\Controllers\Api;

class Projects extends BaseApiController
{
    protected $modelName = 'App\Models\ProjectModel';
    protected $format    = 'json';

    public function __construct()
    {
        $this->model = new \App\Models\ProjectModel();
    }

    public function index()
    {
        // Filter by klien_email if provided (for customer Flutter app)
        $email = $this->request->getGet('email');
        if ($email) {
            $data = $this->model->where('klien_email', strtolower(trim($email)))->findAll();
            return $this->sendResponse($data);
        }
        return $this->sendResponse($this->model->findAll());
    }

    public function show($id = null)
    {
        $data = $this->model->find($id);
        if ($data) {
            return $this->sendResponse($data);
        }
        return $this->sendError('Data tidak ditemukan', 404);
    }

    public function create()
    {
        $data = $this->request->getJSON(true) ?? $this->request->getPost();
        
        // Normalize email to lowercase
        if (!empty($data['klien_email'])) {
            $data['klien_email'] = strtolower(trim($data['klien_email']));
        }

        // Map 'pending' or empty status to 'Menunggu Survei' for consistency with admin workflow
        if (empty($data['status']) || strtolower($data['status']) === 'pending') {
            $data['status'] = 'Menunggu Survei';
        }

        // rabItems and survey are automatically casted to JSON by ProjectModel
        if (isset($data['timeline']) && is_array($data['timeline'])) {
            $data['timeline'] = json_encode($data['timeline']);
        }

        if ($this->model->insert($data)) {
            $data['id'] = $this->model->getInsertID();
            \App\Models\ProjectStatusLogModel::record(
                (int) $data['id'],
                null,
                (string) $data['status'],
                'Pesanan survei & pembuatan taman dibuat',
                $data['klien_email'] ?? 'client'
            );
            \App\Models\NotificationModel::notifyByEmail(
                $data['klien_email'] ?? null,
                'booking_received',
                'Booking Diterima',
                "Pesanan proyek #{$data['id']} ({$data['nama_klien']}) telah diterima dan berstatus {$data['status']}.",
                (int) $data['id'],
                "/proyek/{$data['id']}"
            );
            return $this->sendResponse($data, 'Data berhasil disimpan', 201);
        }
        return $this->sendError('Gagal menyimpan data', 400, $this->model->errors());
    }

    public function update($id = null)
    {
        $data = $this->request->getJSON(true) ?? $this->request->getRawInput();
        if (!empty($data['klien_email'])) {
            $data['klien_email'] = strtolower(trim($data['klien_email']));
        }
        
        // rabItems and survey are automatically casted to JSON by ProjectModel
        if (isset($data['timeline']) && is_array($data['timeline'])) {
            $data['timeline'] = json_encode($data['timeline']);
        }

        $existing = $this->model->find($id);
        if (!$existing) {
            return $this->sendError('Data tidak ditemukan', 404);
        }

        if ($this->model->update($id, $data)) {
            $oldStatus = $existing['status'] ?? null;
            $newStatus = $data['status'] ?? $oldStatus;
            $email     = $data['klien_email'] ?? $existing['klien_email'] ?? null;

            if ($newStatus && $newStatus !== $oldStatus) {
                \App\Models\ProjectStatusLogModel::record((int) $id, $oldStatus, (string) $newStatus, $data['status_note'] ?? null, 'admin');
                $notifType = match (strtolower((string) $newStatus)) {
                    'selesai'           => 'project_completed',
                    'sedang dikerjakan' => 'work_started',
                    'lunas'             => 'payment_received',
                    default             => 'status_updated',
                };
                \App\Models\NotificationModel::notifyByEmail(
                    $email,
                    $notifType,
                    "Status Proyek #{$id}: {$newStatus}",
                    "Status proyek Anda berubah dari {$oldStatus} menjadi {$newStatus}.",
                    (int) $id,
                    "/proyek/{$id}"
                );
            }

            // Detect new survey schedule added in timeline
            $oldTimeline = is_string($existing['timeline'] ?? null) ? (json_decode($existing['timeline'], true) ?? []) : ($existing['timeline'] ?? []);
            $newTimeline = isset($data['timeline'])
                ? (is_string($data['timeline']) ? (json_decode($data['timeline'], true) ?? []) : $data['timeline'])
                : $oldTimeline;
            if (!empty($newTimeline['survei']) && ($oldTimeline['survei'] ?? null) !== $newTimeline['survei']) {
                \App\Models\NotificationModel::notifyByEmail(
                    $email,
                    'survey_scheduled',
                    'Jadwal Survei Dibuat',
                    "Survei lokasi untuk proyek #{$id} dijadwalkan pada {$newTimeline['survei']}.",
                    (int) $id,
                    "/proyek/{$id}"
                );
            }

            return $this->sendResponse($data, 'Data berhasil diupdate', 200);
        }
        return $this->sendError('Gagal mengupdate data', 400, $this->model->errors());
    }

    public function delete($id = null)
    {
        if ($this->model->delete($id)) {
            return $this->sendResponse(['id' => $id], 'Data berhasil dihapus', 200);
        }
        return $this->sendError('Data tidak ditemukan', 404);
    }

    public function getProgress($id = null)
    {
        $project = $this->model->find($id);
        if (!$project) {
            return $this->sendError('Proyek tidak ditemukan', 404);
        }

        $progressModel = new \App\Models\ProgressUpdateModel();
        $progressUpdates = $progressModel->where('project_id', $id)->orderBy('created_at', 'DESC')->findAll();

        return $this->sendResponse($progressUpdates, 'Data progress berhasil diambil', 200);
    }

    public function submitProgress($id = null)
    {
        $project = $this->model->find($id);
        if (!$project) {
            return $this->sendError('Proyek tidak ditemukan', 404);
        }

        $data = $this->request->getJSON(true) ?? $this->request->getPost();
        
        if (!isset($data['progress_percentage'])) {
            return $this->sendError('progress_percentage harus disediakan', 400);
        }

        $data['project_id']    = $id;
        $data['nama_klien']    = $project['nama_klien'] ?? 'Proyek Umum';
        $data['workers_count'] = (int) ($data['workers_count'] ?? $data['pekerja'] ?? 1);
        $data['status']        = $data['status'] ?? 'Disetujui';

        $progressModel = new \App\Models\ProgressUpdateModel();
        if ($progressModel->insert($data)) {
            // Update overall progress in projects table
            $this->model->update($id, ['progress' => $data['progress_percentage']]);
            return $this->sendResponse(['id' => $progressModel->getInsertID()], 'Progress berhasil diperbarui', 201);
        }
        return $this->sendError('Gagal memperbarui progress', 400, $progressModel->errors());
    }

    public function uploadPaymentProof($id = null)
    {
        $project = $this->model->find($id);
        if (!$project) {
            return $this->sendError('Proyek tidak ditemukan', 404);
        }

        $file = $this->request->getFile('bukti');
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return $this->sendError('File bukti pembayaran tidak valid atau tidak ditemukan', 400);
        }

        // Generate a random name
        $newName = $file->getRandomName();
        $file->move(FCPATH . 'uploads/payments', $newName);

        // Update database
        $updateData = [
            'bukti_pembayaran' => 'uploads/payments/' . $newName,
            'status' => 'Menunggu Verifikasi' // Auto update status
        ];

        if ($this->model->update($id, $updateData)) {
            $amount = \App\Models\PaymentModel::calculateProjectRabTotal($project);
            $userId = null;
            if (!empty($project['klien_email'])) {
                $u = (new \App\Models\UserModel())->where('email', strtolower(trim((string) $project['klien_email'])))->first();
                $userId = $u ? (int) $u['id'] : null;
            }
            (new \App\Models\PaymentModel())->insert([
                'project_id'     => (int) $id,
                'user_id'        => $userId,
                'invoice_number' => \App\Models\PaymentModel::generateInvoiceNumber((int) $id),
                'order_id'       => 'MAN-' . $id . '-' . time(),
                'amount'         => $amount,
                'method'         => 'bank_transfer',
                'status'         => 'verifying',
                'proof_url'      => $updateData['bukti_pembayaran'],
            ]);

            \App\Models\ProjectStatusLogModel::record((int) $id, $project['status'] ?? null, 'Menunggu Verifikasi', 'Pelanggan mengunggah bukti transfer', $project['klien_email'] ?? 'client');
            \App\Models\NotificationModel::notifyByEmail(
                $project['klien_email'] ?? null,
                'payment_uploaded',
                'Bukti Pembayaran Diterima',
                "Bukti pembayaran untuk proyek #{$id} telah diunggah dan menunggu verifikasi admin.",
                (int) $id,
                "/pembayaran"
            );
            return $this->sendResponse($updateData, 'Bukti pembayaran berhasil diunggah', 200);
        }

        return $this->sendError('Gagal menyimpan bukti pembayaran', 500);
    }
    public function getTools($id)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('project_tools pt')
                      ->select('pt.id, pt.qty, pt.inventory_id, i.nama, i.kondisi')
                      ->join('inventory i', 'i.id = pt.inventory_id')
                      ->where('pt.project_id', $id);
        return $this->sendResponse($builder->get()->getResultArray());
    }

    public function saveTools($id)
    {
        $data = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $model = new \App\Models\ProjectToolsModel();
        
        if (isset($data['inventory_id']) && isset($data['qty'])) {
            $model->insert([
                'project_id' => $id,
                'inventory_id' => $data['inventory_id'],
                'qty' => $data['qty']
            ]);
            return $this->sendResponse(['status' => 'ok']);
        }
        
        if (isset($data['delete_id'])) {
            $model->delete($data['delete_id']);
            return $this->sendResponse(['status' => 'ok']);
        }

        return $this->sendError('Invalid data');
    }

    public function uploadLocationPhoto($id = null)
    {
        $project = $this->model->find($id);
        if (!$project) {
            return $this->sendError('Proyek tidak ditemukan', 404);
        }

        $file = $this->request->getFile('foto');
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return $this->sendError('File foto tidak valid atau tidak ditemukan', 400);
        }

        $newName = $file->getRandomName();
        $file->move(FCPATH . 'uploads/locations', $newName);

        $survey = $project['survey'] ?? [];
        if (is_string($survey)) {
            $survey = json_decode($survey, true) ?? [];
        }
        $survey['foto_lokasi'] = 'uploads/locations/' . $newName;

        if ($this->model->update($id, ['survey' => $survey])) {
            return $this->sendResponse(['foto_lokasi' => 'uploads/locations/' . $newName], 'Foto lokasi berhasil diunggah', 200);
        }

        return $this->sendError('Gagal menyimpan foto lokasi', 500);
    }

    public function approveDesign($id = null)
    {
        $project = $this->model->find($id);
        if (!$project) {
            return $this->sendError('Proyek tidak ditemukan', 404);
        }

        $survey = $project['survey'] ?? [];
        if (is_string($survey)) {
            $survey = json_decode($survey, true) ?? [];
        }
        $survey['desain_2d_status'] = 'approved';

        $timeline = $project['timeline'] ?? [];
        if (is_string($timeline)) {
            $timeline = json_decode($timeline, true) ?? [];
        }
        $timeline['desain'] = date('Y-m-d');

        if ($this->model->update($id, [
            'survey' => $survey,
            'timeline' => json_encode($timeline)
        ])) {
            $revModel = new \App\Models\DesignRevisionModel();
            $latest   = $revModel->where('project_id', (int) $id)->orderBy('version', 'DESC')->first();
            if ($latest) {
                $revModel->update($latest['id'], ['status' => 'approved']);
            } elseif (!empty($survey['desain_2d'])) {
                $revModel->insert([
                    'project_id' => (int) $id,
                    'version'    => 1,
                    'design_url' => $survey['desain_2d'],
                    'status'     => 'approved',
                    'created_by' => 'admin',
                ]);
            }

            \App\Models\ProjectStatusLogModel::record((int) $id, $project['status'] ?? null, $project['status'] ?? 'Desain Disetujui', 'Pelanggan menyetujui desain 2D', $project['klien_email'] ?? 'client');
            \App\Models\NotificationModel::notifyByEmail(
                $project['klien_email'] ?? null,
                'design_approved',
                'Desain 2D Disetujui',
                "Anda telah menyetujui desain 2D untuk proyek #{$id}. Tim siap melanjutkan ke tahap berikutnya.",
                (int) $id,
                "/proyek/{$id}"
            );

            return $this->sendResponse(null, 'Desain berhasil disetujui', 200);
        }

        return $this->sendError('Gagal menyetujui desain', 500);
    }

    /**
     * GET /api/projects/{id}/design-revisions
     * Mengambil riwayat seluruh versi desain & riwayat perubahan status proyek
     */
    public function getDesignRevisions($id = null)
    {
        $project = $this->model->find($id);
        if (!$project) {
            return $this->sendError('Proyek tidak ditemukan', 404);
        }

        $revisions = (new \App\Models\DesignRevisionModel())
            ->where('project_id', (int) $id)
            ->orderBy('version', 'DESC')
            ->findAll();

        $statusLogs = (new \App\Models\ProjectStatusLogModel())
            ->where('project_id', (int) $id)
            ->orderBy('id', 'DESC')
            ->findAll();

        return $this->sendResponse([
            'revisions'   => $revisions,
            'status_logs' => $statusLogs,
        ], 'Riwayat desain dan status berhasil diambil', 200);
    }

    /**
     * POST /api/projects/{id}/upload-design
     * Admin mengunggah desain baru / desain hasil revisi tanpa menghapus desain versi sebelumnya
     */
    public function uploadDesign($id = null)
    {
        $project = $this->model->find($id);
        if (!$project) {
            return $this->sendError('Proyek tidak ditemukan', 404);
        }

        $file = $this->request->getFile('desain') ?? $this->request->getFile('file');
        $adminNotes = trim((string) ($this->request->getPost('admin_notes') ?? ''));

        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return $this->sendError('File desain tidak valid atau tidak ditemukan', 400);
        }

        if ($file->getSize() > 5 * 1024 * 1024) {
            return $this->sendError('Ukuran file desain maksimal 5 MB', 400);
        }

        $ext  = strtolower($file->guessExtension() ?: $file->getClientExtension());
        $mime = strtolower((string) $file->getMimeType());
        if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'pdf'], true) || !in_array($mime, ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'], true)) {
            return $this->sendError('File desain harus berupa JPG, PNG, WebP, atau PDF', 400);
        }

        $dir = FCPATH . 'uploads/designs';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $newName   = $file->getRandomName();
        $file->move($dir, $newName);
        $designUrl = 'uploads/designs/' . $newName;

        $revModel   = new \App\Models\DesignRevisionModel();
        $latest     = $revModel->where('project_id', (int) $id)->orderBy('version', 'DESC')->first();
        $newVersion = $latest ? ((int) $latest['version'] + 1) : 1;

        $revId = $revModel->insert([
            'project_id'  => (int) $id,
            'version'     => $newVersion,
            'design_url'  => $designUrl,
            'status'      => 'uploaded',
            'admin_notes' => $adminNotes !== '' ? $adminNotes : null,
            'created_by'  => 'admin',
        ]);

        // Keep survey.desain_2d & desain_2d_status updated for Flutter + existing admin compatibility
        $survey = $project['survey'] ?? [];
        if (is_string($survey)) {
            $survey = json_decode($survey, true) ?? [];
        }
        $survey['desain_2d']        = $designUrl;
        $survey['desain_2d_status'] = 'uploaded';

        $this->model->update($id, ['survey' => $survey]);

        $logNote = $newVersion > 1
            ? "Admin mengunggah desain revisi versi {$newVersion}"
            : 'Admin mengunggah desain 2D versi 1';
        \App\Models\ProjectStatusLogModel::record((int) $id, $project['status'] ?? null, $project['status'] ?? 'Menunggu Persetujuan Desain', $logNote, 'admin');

        \App\Models\NotificationModel::notifyByEmail(
            $project['klien_email'] ?? null,
            $newVersion > 1 ? 'design_revision_uploaded' : 'design_available',
            $newVersion > 1 ? "Desain Revisi v{$newVersion} Tersedia" : 'Desain 2D Tersedia',
            "Desain 2D versi {$newVersion} untuk proyek #{$id} sudah tersedia. Silakan tinjau untuk menyetujui atau meminta revisi.",
            (int) $id,
            "/proyek/{$id}"
        );

        return $this->sendResponse($revModel->find($revId), "Desain versi {$newVersion} berhasil diunggah", 201);
    }

    /**
     * POST /api/projects/{id}/request-revision
     * Pelanggan meminta revisi desain dengan catatan wajib
     */
    public function requestDesignRevision($id = null)
    {
        $project = $this->model->find($id);
        if (!$project) {
            return $this->sendError('Proyek tidak ditemukan', 404);
        }

        $authUser = $this->resolveAuthenticatedUser();
        if ($authUser && ($authUser['role'] ?? '') === 'client') {
            $projEmail = strtolower(trim((string) ($project['klien_email'] ?? '')));
            if ($projEmail !== strtolower(trim((string) ($authUser['email'] ?? '')))) {
                return $this->sendError('Anda tidak memiliki akses ke proyek ini', 403);
            }
        }

        $data  = $this->request->getJSON(true) ?? $this->request->getPost();
        $notes = trim((string) ($data['notes'] ?? $data['catatan'] ?? ''));
        if (mb_strlen($notes) < 5) {
            return $this->sendError('Catatan revisi desain wajib diisi minimal 5 karakter', 400);
        }

        $survey = $project['survey'] ?? [];
        if (is_string($survey)) {
            $survey = json_decode($survey, true) ?? [];
        }

        $revModel = new \App\Models\DesignRevisionModel();
        $latest   = $revModel->where('project_id', (int) $id)->orderBy('version', 'DESC')->first();

        if ($latest) {
            $revModel->update($latest['id'], [
                'status'         => 'revision_requested',
                'customer_notes' => $notes,
            ]);
            $version = (int) $latest['version'];
        } else {
            $version = 1;
            $revModel->insert([
                'project_id'     => (int) $id,
                'version'        => 1,
                'design_url'     => $survey['desain_2d'] ?? null,
                'status'         => 'revision_requested',
                'customer_notes' => $notes,
                'created_by'     => $authUser['email'] ?? ($project['klien_email'] ?? 'client'),
            ]);
        }

        $survey['desain_2d_status'] = 'revision_requested';
        $survey['revisi_catatan']   = $notes;
        $this->model->update($id, ['survey' => $survey]);

        \App\Models\ProjectStatusLogModel::record(
            (int) $id,
            $project['status'] ?? null,
            $project['status'] ?? 'Revisi Desain',
            "Permintaan revisi desain v{$version}: {$notes}",
            $authUser['email'] ?? ($project['klien_email'] ?? 'client')
        );

        \App\Models\NotificationModel::notifyByEmail(
            $project['klien_email'] ?? null,
            'design_revision_requested',
            'Permintaan Revisi Desain Diproses',
            "Catatan revisi desain versi {$version} untuk proyek #{$id} telah dikirim ke tim Mitra Rizki.",
            (int) $id,
            "/proyek/{$id}"
        );

        return $this->sendResponse([
            'version'        => $version,
            'status'         => 'revision_requested',
            'customer_notes' => $notes,
        ], 'Permintaan revisi desain berhasil dikirim', 200);
    }
}
