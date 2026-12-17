<?php

namespace App\Controllers\Api;

use App\Models\AssignmentModel;
use App\Models\ProgressUpdateModel;
use App\Models\ProjectModel;

class Assignments extends BaseApiController
{
    protected $modelName = 'App\Models\AssignmentModel';
    protected $format    = 'json';
    protected $assignmentModel;
    protected $progressModel;
    protected $projectModel;

    public function __construct()
    {
        $this->assignmentModel = new AssignmentModel();
        $this->progressModel   = new ProgressUpdateModel();
        $this->projectModel    = new ProjectModel();
    }

    public function index()
    {
        $workerId  = $this->request->getHeaderLine('X-Worker-ID') ?: $this->request->getGet('worker_id');
        $projectId = $this->request->getGet('project_id');

        $builder = $this->assignmentModel;

        if (!empty($workerId)) {
            $builder = $builder->where('worker_id', $workerId);
        }
        if (!empty($projectId)) {
            $builder = $builder->where('project_id', $projectId);
        }

        $assignments = $builder->orderBy('assigned_date', 'ASC')->orderBy('id', 'DESC')->findAll();

        foreach ($assignments as &$assignment) {
            $project = !empty($assignment['project_id']) ? $this->projectModel->find($assignment['project_id']) : null;
            $assignment['project'] = $project;

            $latestProgress = $this->progressModel
                ->where('project_id', $assignment['project_id'])
                ->orderBy('created_at', 'DESC')
                ->first();
            $assignment['latest_progress'] = $latestProgress;
            $assignment = $this->formatAssignment($assignment, $project);
        }

        return $this->sendResponse($assignments, 'Daftar jadwal penugasan berhasil diambil', 200);
    }

    public function show($id = null)
    {
        $assignment = $this->assignmentModel->find($id);
        if (!$assignment) {
            return $this->sendError('Penugasan tidak ditemukan', 404);
        }

        $project = !empty($assignment['project_id']) ? $this->projectModel->find($assignment['project_id']) : null;
        $assignment['project'] = $project;
        $assignment['progress_history'] = $this->progressModel
            ->where('project_id', $assignment['project_id'])
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return $this->sendResponse($this->formatAssignment($assignment, $project), 'Detail jadwal berhasil diambil', 200);
    }

    public function create()
    {
        $raw = $this->request->getJSON(true) ?? $this->request->getPost();

        $projectId = (int) ($raw['project_id'] ?? $raw['proyek_id'] ?? 0);
        $tanggal   = trim((string) ($raw['assigned_date'] ?? $raw['tanggal'] ?? date('Y-m-d')));
        $tugas     = trim((string) ($raw['tugas'] ?? 'Pekerjaan Taman'));
        $tim       = trim((string) ($raw['tim'] ?? 'Tim Mandor A'));
        $status    = trim((string) ($raw['status'] ?? 'Belum Mulai'));
        $workerId  = !empty($raw['worker_id']) ? (int) $raw['worker_id'] : null;

        if ($projectId <= 0) {
            return $this->sendError('Proyek wajib dipilih untuk jadwal penugasan', 400);
        }

        $project = $this->projectModel->find($projectId);
        if (!$project) {
            return $this->sendError('Proyek tidak ditemukan di database', 404);
        }

        $namaProyek = trim((string) ($raw['nama_proyek'] ?? $project['nama_klien'] ?? 'Umum'));

        $data = [
            'worker_id'     => $workerId,
            'project_id'    => $projectId,
            'nama_proyek'   => $namaProyek,
            'assigned_date' => $tanggal,
            'tugas'         => $tugas,
            'tim'           => $tim,
            'status'        => $status,
        ];

        if ($this->assignmentModel->insert($data)) {
            $newId = $this->assignmentModel->getInsertID();
            $created = $this->assignmentModel->find($newId);
            return $this->sendResponse($this->formatAssignment($created, $project), 'Jadwal penugasan berhasil dibuat', 201);
        }

        return $this->sendError('Gagal membuat jadwal penugasan', 400, $this->assignmentModel->errors());
    }

    public function update($id = null)
    {
        if (!$id) {
            return $this->sendError('ID jadwal wajib diisi', 400);
        }

        $existing = $this->assignmentModel->find($id);
        if (!$existing) {
            return $this->sendError('Jadwal penugasan tidak ditemukan', 404);
        }

        $raw = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $updateData = [];

        if (isset($raw['project_id']) || isset($raw['proyek_id'])) {
            $pid = (int) ($raw['project_id'] ?? $raw['proyek_id']);
            $proj = $this->projectModel->find($pid);
            if ($proj) {
                $updateData['project_id']  = $pid;
                $updateData['nama_proyek'] = $proj['nama_klien'];
            }
        }
        if (isset($raw['nama_proyek'])) {
            $updateData['nama_proyek'] = trim((string) $raw['nama_proyek']);
        }
        if (isset($raw['assigned_date']) || isset($raw['tanggal'])) {
            $updateData['assigned_date'] = trim((string) ($raw['assigned_date'] ?? $raw['tanggal']));
        }
        if (isset($raw['tugas'])) {
            $updateData['tugas'] = trim((string) $raw['tugas']);
        }
        if (isset($raw['tim'])) {
            $updateData['tim'] = trim((string) $raw['tim']);
        }
        if (isset($raw['status'])) {
            $updateData['status'] = trim((string) $raw['status']);
        }
        if (array_key_exists('worker_id', $raw)) {
            $updateData['worker_id'] = !empty($raw['worker_id']) ? (int) $raw['worker_id'] : null;
        }

        if ($this->assignmentModel->update($id, $updateData)) {
            $updated = $this->assignmentModel->find($id);
            $proj = !empty($updated['project_id']) ? $this->projectModel->find($updated['project_id']) : null;
            return $this->sendResponse($this->formatAssignment($updated, $proj), 'Jadwal penugasan berhasil diperbarui', 200);
        }

        return $this->sendError('Gagal memperbarui jadwal penugasan', 400, $this->assignmentModel->errors());
    }

    public function delete($id = null)
    {
        if (!$id || !$this->assignmentModel->find($id)) {
            return $this->sendError('Jadwal penugasan tidak ditemukan', 404);
        }

        if ($this->assignmentModel->delete($id)) {
            return $this->sendResponse(['id' => $id], 'Jadwal penugasan berhasil dihapus', 200);
        }

        return $this->sendError('Gagal menghapus jadwal penugasan', 500);
    }

    /**
     * Submit progress update for assignment (Worker App)
     * POST /api/assignments/{id}/progress
     */
    public function submitProgress($id = null)
    {
        $assignment = $this->assignmentModel->find($id);
        if (!$assignment) {
            return $this->sendError('Penugasan tidak ditemukan', 404);
        }

        $data = $this->request->getJSON(true) ?? $this->request->getPost();

        if (!isset($data['progress_percentage'])) {
            return $this->sendError('progress_percentage harus disediakan', 400);
        }

        if ($data['progress_percentage'] < 0 || $data['progress_percentage'] > 100) {
            return $this->sendError('Progress harus antara 0-100', 400);
        }

        $project = !empty($assignment['project_id']) ? $this->projectModel->find($assignment['project_id']) : null;

        $insertData = [
            'project_id'          => $assignment['project_id'],
            'assignment_id'       => $id,
            'nama_klien'          => $project['nama_klien'] ?? $assignment['nama_proyek'] ?? 'Proyek Umum',
            'progress_percentage' => (float) $data['progress_percentage'],
            'workers_count'       => (int) ($data['workers_count'] ?? $data['pekerja'] ?? 1),
            'notes'               => $data['notes'] ?? $data['catatan'] ?? '',
            'photos'              => $data['photos'] ?? [],
            'materials'           => $data['materials'] ?? [],
            'status'              => 'Pending',
        ];

        if ($this->progressModel->insert($insertData)) {
            if ($data['progress_percentage'] == 100) {
                $this->assignmentModel->update($id, ['status' => 'Selesai']);
            } elseif ($data['progress_percentage'] > 0) {
                $this->assignmentModel->update($id, ['status' => 'Berjalan']);
            }

            return $this->sendResponse(
                ['id' => $this->progressModel->getInsertID(), 'assignment_id' => $id],
                'Progress berhasil dikirim dan menunggu persetujuan',
                201
            );
        }

        return $this->sendError('Gagal menyimpan progress', 400, $this->progressModel->errors());
    }

    /**
     * Get all progress updates for specific assignment
     * GET /api/assignments/{id}/progress
     */
    public function getProgress($id = null)
    {
        $assignment = $this->assignmentModel->find($id);
        if (!$assignment) {
            return $this->sendError('Penugasan tidak ditemukan', 404);
        }

        $progressUpdates = $this->progressModel
            ->where('project_id', $assignment['project_id'])
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return $this->sendResponse($progressUpdates, 'Riwayat progress berhasil diambil', 200);
    }

    private function formatAssignment(array $a, ?array $project = null): array
    {
        $a['proyek_id']   = $a['project_id'];
        $a['tanggal']     = $a['assigned_date'] ?? date('Y-m-d');
        $a['nama_proyek'] = !empty($a['nama_proyek']) ? $a['nama_proyek'] : ($project['nama_klien'] ?? 'Umum');
        $a['tugas']       = $a['tugas'] ?? 'Pekerjaan Taman';
        $a['tim']         = $a['tim'] ?? 'Tim Mandor A';

        // Normalize legacy enum status values to readable Indonesian status
        $statusMap = [
            'pending'     => 'Belum Mulai',
            'in_progress' => 'Berjalan',
            'completed'   => 'Selesai',
            'cancelled'   => 'Batal',
        ];
        if (isset($statusMap[strtolower($a['status'] ?? '')])) {
            $a['status'] = $statusMap[strtolower($a['status'])];
        }

        return $a;
    }
}
