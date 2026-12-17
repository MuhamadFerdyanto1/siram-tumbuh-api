<?php

namespace App\Controllers\Api;

use App\Models\ProgressUpdateModel;
use App\Models\ProjectModel;
use App\Models\InventoryModel;
use App\Models\InventoryMovementModel;

class ProgressUpdates extends BaseApiController
{
    protected $modelName = 'App\Models\ProgressUpdateModel';
    protected $format    = 'json';
    protected $progressModel;
    protected $projectModel;
    protected $inventoryModel;
    protected $movementModel;

    public function __construct()
    {
        $this->progressModel  = new ProgressUpdateModel();
        $this->projectModel   = new ProjectModel();
        $this->inventoryModel = new InventoryModel();
        $this->movementModel  = new InventoryMovementModel();
    }

    /**
     * GET /api/progress-updates
     */
    public function index()
    {
        $projectId = $this->request->getGet('project_id');
        $status    = $this->request->getGet('status');

        $builder = $this->progressModel;
        if (!empty($projectId)) {
            $builder = $builder->where('project_id', $projectId);
        }
        if (!empty($status)) {
            $builder = $builder->where('status', $status);
        }

        $items = $builder->orderBy('created_at', 'DESC')->orderBy('id', 'DESC')->findAll();

        foreach ($items as &$item) {
            $item = $this->formatProgress($item);
        }

        return $this->sendResponse($items, 'Daftar laporan harian berhasil diambil', 200);
    }

    /**
     * GET /api/progress-updates/{id}
     */
    public function show($id = null)
    {
        $item = $this->progressModel->find($id);
        if (!$item) {
            return $this->sendError('Laporan harian tidak ditemukan', 404);
        }

        return $this->sendResponse($this->formatProgress($item), 'Detail laporan harian berhasil diambil', 200);
    }

    /**
     * POST /api/progress-updates
     */
    public function create()
    {
        $raw = $this->request->getJSON(true) ?? $this->request->getPost();

        $projectId = (int) ($raw['project_id'] ?? $raw['proyek_id'] ?? 0);
        if ($projectId <= 0) {
            return $this->sendError('Proyek wajib dipilih', 400);
        }

        $project = $this->projectModel->find($projectId);
        if (!$project) {
            return $this->sendError('Proyek tidak ditemukan', 404);
        }

        $progressVal  = (float) ($raw['progress_percentage'] ?? $raw['progress'] ?? 0);
        $workersCount = (int) ($raw['workers_count'] ?? $raw['pekerja'] ?? 1);
        $notes        = trim((string) ($raw['notes'] ?? $raw['catatan'] ?? ''));
        $fotoUrl      = trim((string) ($raw['foto'] ?? $raw['photo_url'] ?? ''));

        if ($progressVal < 0 || $progressVal > 100) {
            return $this->sendError('Persentase progres harus antara 0 hingga 100', 400);
        }

        $photos = $raw['photos'] ?? [];
        if (is_string($photos)) {
            $photos = json_decode($photos, true) ?? [];
        }
        if (empty($photos) && !empty($fotoUrl)) {
            $photos = [['photo_url' => $fotoUrl, 'timestamp' => date('c')]];
        }

        $materials = $raw['materials'] ?? [];
        if (is_string($materials)) {
            $materials = json_decode($materials, true) ?? [];
        }

        // Validate materials array structure
        $cleanMaterials = [];
        if (is_array($materials)) {
            foreach ($materials as $m) {
                $stokId = (int) ($m['stok_id'] ?? $m['inventory_id'] ?? 0);
                $qty    = (int) ($m['qty'] ?? 0);
                if ($stokId > 0 && $qty > 0) {
                    $inv = $this->inventoryModel->find($stokId);
                    $cleanMaterials[] = [
                        'stok_id' => $stokId,
                        'nama'    => $inv ? $inv['nama'] : ($m['nama'] ?? 'Material'),
                        'qty'     => $qty,
                    ];
                }
            }
        }

        $data = [
            'project_id'          => $projectId,
            'nama_klien'          => $raw['nama_klien'] ?? $project['nama_klien'],
            'progress_percentage' => $progressVal,
            'workers_count'       => max(1, $workersCount),
            'notes'               => $notes,
            'photos'              => $photos,
            'materials'           => $cleanMaterials,
            'status'              => 'Pending',
            'created_by'          => $raw['user'] ?? $raw['created_by'] ?? 'admin',
        ];

        if ($this->progressModel->insert($data)) {
            $newId = $this->progressModel->getInsertID();
            $created = $this->progressModel->find($newId);
            return $this->sendResponse($this->formatProgress($created), 'Laporan harian berhasil dikirim dan menunggu persetujuan', 201);
        }

        return $this->sendError('Gagal menyimpan laporan harian', 400, $this->progressModel->errors());
    }

    /**
     * PUT /api/progress-updates/{id}
     */
    public function update($id = null)
    {
        if (!$id) {
            return $this->sendError('ID laporan wajib diisi', 400);
        }

        $existing = $this->progressModel->find($id);
        if (!$existing) {
            return $this->sendError('Laporan harian tidak ditemukan', 404);
        }

        if ($existing['status'] === 'Disetujui') {
            return $this->sendError('Laporan yang sudah disetujui tidak dapat diubah kembali', 400);
        }

        $raw = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $updateData = [];

        if (isset($raw['project_id']) || isset($raw['proyek_id'])) {
            $pid = (int) ($raw['project_id'] ?? $raw['proyek_id']);
            $proj = $this->projectModel->find($pid);
            if ($proj) {
                $updateData['project_id'] = $pid;
                $updateData['nama_klien'] = $proj['nama_klien'];
            }
        }
        if (isset($raw['progress_percentage']) || isset($raw['progress'])) {
            $updateData['progress_percentage'] = (float) ($raw['progress_percentage'] ?? $raw['progress']);
        }
        if (isset($raw['workers_count']) || isset($raw['pekerja'])) {
            $updateData['workers_count'] = (int) ($raw['workers_count'] ?? $raw['pekerja']);
        }
        if (isset($raw['notes']) || isset($raw['catatan'])) {
            $updateData['notes'] = trim((string) ($raw['notes'] ?? $raw['catatan']));
        }
        if (isset($raw['foto']) || isset($raw['photo_url'])) {
            $fotoUrl = trim((string) ($raw['foto'] ?? $raw['photo_url']));
            $updateData['photos'] = !empty($fotoUrl) ? [['photo_url' => $fotoUrl, 'timestamp' => date('c')]] : [];
        } elseif (isset($raw['photos'])) {
            $updateData['photos'] = is_array($raw['photos']) ? $raw['photos'] : (json_decode($raw['photos'], true) ?? []);
        }

        if (isset($raw['materials'])) {
            $materials = is_array($raw['materials']) ? $raw['materials'] : (json_decode($raw['materials'], true) ?? []);
            $cleanMaterials = [];
            foreach ($materials as $m) {
                $stokId = (int) ($m['stok_id'] ?? $m['inventory_id'] ?? 0);
                $qty    = (int) ($m['qty'] ?? 0);
                if ($stokId > 0 && $qty > 0) {
                    $inv = $this->inventoryModel->find($stokId);
                    $cleanMaterials[] = [
                        'stok_id' => $stokId,
                        'nama'    => $inv ? $inv['nama'] : ($m['nama'] ?? 'Material'),
                        'qty'     => $qty,
                    ];
                }
            }
            $updateData['materials'] = $cleanMaterials;
        }

        if ($this->progressModel->update($id, $updateData)) {
            $updated = $this->progressModel->find($id);
            return $this->sendResponse($this->formatProgress($updated), 'Laporan harian berhasil diperbarui', 200);
        }

        return $this->sendError('Gagal memperbarui laporan harian', 400, $this->progressModel->errors());
    }

    /**
     * POST /api/projects/progress/{id}/approve
     * Atomic transaction: approve report, deduct BHP from inventory, record stock movement, update project progress
     */
    public function approve($id = null)
    {
        if (!$id) {
            return $this->sendError('ID laporan wajib diisi', 400);
        }

        $report = $this->progressModel->find($id);
        if (!$report) {
            return $this->sendError('Laporan harian tidak ditemukan', 404);
        }

        if ($report['status'] === 'Disetujui') {
            return $this->sendError('Laporan ini sudah disetujui sebelumnya dan tidak dapat diproses ulang', 400);
        }

        $materials = $report['materials'] ?? [];
        if (is_string($materials)) {
            $materials = json_decode($materials, true) ?? [];
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // 1. Validate & deduct inventory stock for each material used
            if (is_array($materials) && !empty($materials)) {
                foreach ($materials as $mat) {
                    $stokId = (int) ($mat['stok_id'] ?? $mat['inventory_id'] ?? 0);
                    $qty    = (int) ($mat['qty'] ?? 0);

                    if ($stokId <= 0 || $qty <= 0) {
                        continue;
                    }

                    // Lock row or fetch current stock inside transaction
                    $invItem = $db->table('inventory')->where('id', $stokId)->get()->getRowArray();
                    if (!$invItem) {
                        $db->transRollback();
                        return $this->sendError("Material '{$mat['nama']}' (ID: {$stokId}) tidak ditemukan di gudang", 400);
                    }

                    $currentStock = (int) $invItem['jumlah'];
                    if ($currentStock < $qty) {
                        $db->transRollback();
                        return $this->sendError(
                            "Stok '{$invItem['nama']}' tidak mencukupi! Sisa stok: {$currentStock}, dibutuhkan: {$qty}",
                            400
                        );
                    }

                    $newStock = $currentStock - $qty;

                    $db->table('inventory')->where('id', $stokId)->update([
                        'jumlah'     => $newStock,
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);

                    // Record stock movement history
                    $db->table('inventory_movements')->insert([
                        'inventory_id'       => $stokId,
                        'project_id'         => $report['project_id'],
                        'progress_update_id' => $id,
                        'type'               => 'out',
                        'qty'                => $qty,
                        'stock_before'       => $currentStock,
                        'stock_after'        => $newStock,
                        'notes'              => "Pemakaian BHP Laporan Proyek #{$report['project_id']} ({$report['nama_klien']})",
                        'created_at'         => date('Y-m-d H:i:s'),
                    ]);
                }
            }

            // 2. Mark report as Disetujui
            $now = date('Y-m-d H:i:s');
            $db->table('progress_updates')->where('id', $id)->update([
                'status'      => 'Disetujui',
                'approved_at' => $now,
                'updated_at'  => $now,
            ]);

            // 3. Calculate total verified progress for this project (capped at 100%)
            $totalVerified = 0;
            if (!empty($report['project_id'])) {
                $approvedReports = $db->table('progress_updates')
                    ->selectSum('progress_percentage', 'total_progress')
                    ->where('project_id', $report['project_id'])
                    ->where('status', 'Disetujui')
                    ->get()
                    ->getRowArray();

                $totalVerified = min(100, (float) ($approvedReports['total_progress'] ?? $report['progress_percentage']));

                $projUpdate = [
                    'progress'   => $totalVerified,
                    'updated_at' => $now,
                ];
                if ($totalVerified >= 100) {
                    $projUpdate['status'] = 'Selesai';
                }

                $db->table('projects')->where('id', $report['project_id'])->update($projUpdate);
            }

            if ($db->transStatus() === false) {
                $db->transRollback();
                return $this->sendError('Gagal menyetujui laporan karena kesalahan transaksi database', 500);
            }

            $db->transCommit();

            if (!empty($report['project_id'])) {
                $proj = $this->projectModel->find((int) $report['project_id']);
                $isDone = $totalVerified >= 100;
                \App\Models\NotificationModel::notifyByEmail(
                    $proj['klien_email'] ?? null,
                    $isDone ? 'project_completed' : 'progress_updated',
                    $isDone ? "Proyek #{$report['project_id']} Selesai" : "Progres Proyek #{$report['project_id']} Diperbarui ({$totalVerified}%)",
                    $isDone
                        ? 'Seluruh pekerjaan taman Anda telah mencapai 100% dan selesai.'
                        : 'Laporan progres lapangan terbaru telah disetujui admin. Pantau foto terbaru di halaman proyek.',
                    (int) $report['project_id'],
                    "/proyek/{$report['project_id']}"
                );
            }

            $updatedReport = $this->progressModel->find($id);
            return $this->sendResponse([
                'report'           => $this->formatProgress($updatedReport),
                'project_progress' => $totalVerified,
            ], 'Laporan disetujui, stok gudang otomatis dipotong dan progres proyek diperbarui', 200);
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->sendError('Terjadi kesalahan sistem: ' . $e->getMessage(), 500);
        }
    }

    /**
     * DELETE /api/progress-updates/{id}
     */
    public function delete($id = null)
    {
        if (!$id) {
            return $this->sendError('ID laporan wajib diisi', 400);
        }

        $report = $this->progressModel->find($id);
        if (!$report) {
            return $this->sendError('Laporan harian tidak ditemukan', 404);
        }

        if ($this->progressModel->delete($id)) {
            $this->recalculateProjectProgress($report['project_id']);
            return $this->sendResponse(['id' => $id], 'Laporan harian berhasil dihapus', 200);
        }

        return $this->sendError('Gagal menghapus laporan harian', 500);
    }

    /**
     * DELETE /api/projects/{projectId}/progress
     */
    public function deleteByProject($projectId = null)
    {
        if (!$projectId) {
            return $this->sendError('ID proyek wajib diisi', 400);
        }

        $db = \Config\Database::connect();
        $db->table('progress_updates')->where('project_id', $projectId)->delete();
        $db->table('projects')->where('id', $projectId)->update(['progress' => 0]);

        return $this->sendResponse(['project_id' => $projectId], 'Seluruh laporan proyek berhasil dihapus', 200);
    }

    private function recalculateProjectProgress($projectId): void
    {
        if (empty($projectId)) {
            return;
        }
        $db = \Config\Database::connect();
        $approvedReports = $db->table('progress_updates')
            ->selectSum('progress_percentage', 'total_progress')
            ->where('project_id', $projectId)
            ->where('status', 'Disetujui')
            ->get()
            ->getRowArray();

        $totalVerified = min(100, (float) ($approvedReports['total_progress'] ?? 0));
        $db->table('projects')->where('id', $projectId)->update(['progress' => $totalVerified]);
    }

    private function formatProgress(array $item): array
    {
        $photos = $item['photos'] ?? [];
        if (is_string($photos)) {
            $photos = json_decode($photos, true) ?? [];
        }

        $materials = $item['materials'] ?? [];
        if (is_string($materials)) {
            $materials = json_decode($materials, true) ?? [];
        }

        $firstPhoto = '';
        if (is_array($photos) && !empty($photos)) {
            $first = $photos[0];
            $firstPhoto = is_array($first) ? ($first['photo_url'] ?? '') : (string) $first;
        }

        if (empty($item['nama_klien']) && !empty($item['project_id'])) {
            $proj = $this->projectModel->find($item['project_id']);
            $item['nama_klien'] = $proj['nama_klien'] ?? 'Proyek Umum';
        }

        $item['proyek_id'] = $item['project_id'];
        $item['progress']  = (float) ($item['progress_percentage'] ?? 0);
        $item['pekerja']   = (int) ($item['workers_count'] ?? 1);
        $item['catatan']   = $item['notes'] ?? '';
        $item['foto']      = $firstPhoto;
        $item['photos']    = $photos;
        $item['materials'] = $materials;
        $item['status']    = $item['status'] ?? 'Pending';
        $item['tanggal']   = $item['created_at'] ?? date('Y-m-d H:i:s');

        return $item;
    }
}
