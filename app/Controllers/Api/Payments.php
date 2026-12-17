<?php

namespace App\Controllers\Api;

use App\Models\NotificationModel;
use App\Models\PaymentModel;
use App\Models\ProjectModel;
use App\Models\ProjectStatusLogModel;

class Payments extends BaseApiController
{
    public function index()
    {
        $authUser  = $this->resolveAuthenticatedUser();
        $email     = strtolower(trim((string) ($this->request->getGet('email') ?? '')));
        $projectId = $this->request->getGet('project_id');
        $status    = $this->request->getGet('status');

        // Enforce scoping when caller is a logged-in client
        if ($authUser && ($authUser['role'] ?? '') === 'client') {
            $email = strtolower(trim((string) ($authUser['email'] ?? '')));
        }

        $db = \Config\Database::connect();
        $builder = $db->table('payments pay')
            ->select('pay.*, p.nama_klien, p.klien_email, p.alamat, p.telepon, p.status as project_status')
            ->join('projects p', 'p.id = pay.project_id', 'left')
            ->orderBy('pay.id', 'DESC');

        if ($email !== '') {
            $builder->where('LOWER(p.klien_email)', $email);
        }
        if (!empty($projectId)) {
            $builder->where('pay.project_id', (int) $projectId);
        }
        if (!empty($status)) {
            $builder->where('pay.status', trim((string) $status));
        }

        $rows = $builder->get()->getResultArray();
        return $this->sendResponse($rows, 'Riwayat pembayaran berhasil diambil', 200);
    }

    public function show($id = null)
    {
        $paymentModel = new PaymentModel();
        $payment      = $paymentModel->find((int) $id);
        if (!$payment) {
            return $this->sendError('Transaksi pembayaran tidak ditemukan', 404);
        }

        $project = (new ProjectModel())->find((int) $payment['project_id']);
        if (!$project) {
            return $this->sendError('Proyek terkait tidak ditemukan', 404);
        }

        $authUser = $this->resolveAuthenticatedUser();
        if ($authUser && ($authUser['role'] ?? '') === 'client') {
            $projEmail = strtolower(trim((string) ($project['klien_email'] ?? '')));
            if ($projEmail !== strtolower(trim((string) ($authUser['email'] ?? '')))) {
                return $this->sendError('Anda tidak memiliki akses ke transaksi ini', 403);
            }
        }

        $rabItems = $project['rabItems'] ?? [];
        if (is_string($rabItems)) {
            $rabItems = json_decode($rabItems, true) ?? [];
        }
        $totalRab = PaymentModel::calculateProjectRabTotal($project);

        $projectPayments = $paymentModel
            ->where('project_id', (int) $project['id'])
            ->orderBy('id', 'ASC')
            ->findAll();

        $totalPaid = 0.0;
        foreach ($projectPayments as $pp) {
            if (($pp['status'] ?? '') === 'paid') {
                $totalPaid += (float) $pp['amount'];
            }
        }

        return $this->sendResponse([
            'payment'           => $payment,
            'project'           => $project,
            'rab_items'         => is_array($rabItems) ? $rabItems : [],
            'project_payments'  => $projectPayments,
            'total_rab'         => $totalRab,
            'total_paid'        => round($totalPaid, 2),
            'remaining_balance' => max(0.0, round($totalRab - $totalPaid, 2)),
        ], 'Detail invoice pembayaran berhasil diambil', 200);
    }

    public function verify($id = null)
    {
        $paymentModel = new PaymentModel();
        $payment      = $paymentModel->find((int) $id);
        if (!$payment) {
            return $this->sendError('Transaksi tidak ditemukan', 404);
        }

        if ($payment['status'] === 'paid') {
            return $this->sendResponse($payment, 'Transaksi sudah diverifikasi lunas sebelumnya', 200);
        }

        $now = date('Y-m-d H:i:s');
        $paymentModel->update((int) $id, [
            'status'  => 'paid',
            'paid_at' => $now,
        ]);
        \App\Models\AuditLogModel::record('payment.verified', 'payment', (string) $id, ['role' => 'admin'], ['invoice' => $payment['invoice_number'], 'amount' => $payment['amount']]);

        $projectModel = new ProjectModel();
        $project      = $projectModel->find((int) $payment['project_id']);
        if ($project) {
            $oldStatus = $project['status'] ?? null;
            $projectModel->update((int) $project['id'], ['status' => 'Lunas']);
            ProjectStatusLogModel::record((int) $project['id'], $oldStatus, 'Lunas', "Pembayaran {$payment['invoice_number']} diverifikasi admin", 'admin');
            NotificationModel::notifyByEmail(
                $project['klien_email'] ?? null,
                'payment_received',
                'Pembayaran Diverifikasi Lunas',
                "Pembayaran invoice {$payment['invoice_number']} untuk proyek #{$project['id']} telah diverifikasi lunas oleh admin Mitra Rizki.",
                (int) $project['id'],
                '/pembayaran'
            );
        }

        return $this->sendResponse($paymentModel->find((int) $id), 'Pembayaran berhasil diverifikasi lunas', 200);
    }

    public function reject($id = null)
    {
        $paymentModel = new PaymentModel();
        $payment      = $paymentModel->find((int) $id);
        if (!$payment) {
            return $this->sendError('Transaksi tidak ditemukan', 404);
        }

        $raw   = $this->request->getJSON(true) ?? $this->request->getPost();
        $notes = trim((string) ($raw['notes'] ?? 'Bukti pembayaran tidak valid'));

        $paymentModel->update((int) $id, ['status' => 'failed']);
        \App\Models\AuditLogModel::record('payment.rejected', 'payment', (string) $id, ['role' => 'admin'], ['notes' => $notes]);

        $projectModel = new ProjectModel();
        $project      = $projectModel->find((int) $payment['project_id']);
        if ($project) {
            $oldStatus = $project['status'] ?? null;
            $projectModel->update((int) $project['id'], ['status' => 'Menunggu Pembayaran']);
            ProjectStatusLogModel::record((int) $project['id'], $oldStatus, 'Menunggu Pembayaran', "Bukti pembayaran ditolak: {$notes}", 'admin');
            NotificationModel::notifyByEmail(
                $project['klien_email'] ?? null,
                'payment_rejected',
                'Bukti Pembayaran Perlu Diunggah Ulang',
                "Pembayaran proyek #{$project['id']} ditolak admin ({$notes}). Silakan unggah ulang bukti transfer yang valid.",
                (int) $project['id'],
                "/proyek/{$project['id']}"
            );
        }

        return $this->sendResponse($paymentModel->find((int) $id), 'Pembayaran ditolak', 200);
    }
}
