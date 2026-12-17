<?php

namespace App\Controllers\Api;

use App\Models\NotificationModel;
use App\Models\PaymentModel;
use App\Models\ProjectModel;
use App\Models\ProjectStatusLogModel;
use App\Models\UserModel;

class Midtrans extends BaseApiController
{
    private string $serverKey;
    private bool $isProduction;

    public function __construct()
    {
        $this->serverKey    = (string) (env('MIDTRANS_SERVER_KEY') ?: 'SB-Mid-server-VpM63gD-6c6R2-m-aW4kFf6v');
        $this->isProduction = filter_var(env('MIDTRANS_IS_PRODUCTION', false), FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * POST /api/projects/{projectId}/pay
     * Membuat transaksi Midtrans Snap dan mencatat ledger transaksi + nomor invoice unik.
     */
    public function createPayment($projectId = null)
    {
        $projectModel = new ProjectModel();
        $project      = $projectModel->find($projectId);

        if (!$project) {
            return $this->sendError('Proyek tidak ditemukan', 404);
        }

        $totalBiaya = PaymentModel::calculateProjectRabTotal($project);
        if ($totalBiaya <= 0) {
            return $this->sendError('Total nominal pembayaran harus lebih dari Rp 0', 400);
        }

        $orderId       = 'MR-' . $project['id'] . '-' . time();
        $invoiceNumber = PaymentModel::generateInvoiceNumber((int) $project['id']);

        $payload = [
            'transaction_details' => [
                'order_id'     => $orderId,
                'gross_amount' => (int) round($totalBiaya),
            ],
            'customer_details' => [
                'first_name' => $project['nama_klien'],
                'email'      => $project['klien_email'] ?? 'customer@mitrarizki.com',
                'phone'      => $project['telepon'],
            ],
            'item_details' => [[
                'id'       => 'proj-' . $project['id'],
                'price'    => (int) round($totalBiaya),
                'quantity' => 1,
                'name'     => mb_strimwidth('Pembayaran Taman - ' . $project['nama_klien'], 0, 50, ''),
            ]],
        ];

        $apiUrl = $this->isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: Basic ' . base64_encode($this->serverKey . ':'),
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200 && $httpCode !== 201) {
            return $this->sendError('Gagal menghubungi payment gateway Midtrans', 500, json_decode((string) $response, true));
        }

        $result = json_decode((string) $response, true);

        $userId = null;
        if (!empty($project['klien_email'])) {
            $u = (new UserModel())->where('email', strtolower(trim((string) $project['klien_email'])))->first();
            $userId = $u ? (int) $u['id'] : null;
        }

        (new PaymentModel())->insert([
            'project_id'     => (int) $project['id'],
            'user_id'        => $userId,
            'invoice_number' => $invoiceNumber,
            'order_id'       => $orderId,
            'amount'         => $totalBiaya,
            'method'         => 'midtrans_snap',
            'status'         => 'pending',
            'raw_payload'    => json_encode(['snap_order_id' => $orderId, 'gross_amount' => (int) round($totalBiaya)]),
        ]);

        return $this->sendResponse([
            'token'          => $result['token'] ?? null,
            'redirect_url'   => $result['redirect_url'] ?? null,
            'order_id'       => $orderId,
            'invoice_number' => $invoiceNumber,
            'amount'         => $totalBiaya,
        ], 'Transaksi pembayaran berhasil dibuat', 200);
    }

    /**
     * POST /api/midtrans/notification
     * Webhook terverifikasi dengan signature constant-time, verifikasi nominal, dan idempotency.
     */
    public function handleNotification()
    {
        $rawPayload = json_decode((string) $this->request->getBody(), true);
        if (!is_array($rawPayload) || empty($rawPayload)) {
            return $this->sendError('Payload JSON kosong atau tidak valid', 400);
        }

        $orderId           = (string) ($rawPayload['order_id'] ?? '');
        $statusCode        = (string) ($rawPayload['status_code'] ?? '');
        $grossAmount       = (string) ($rawPayload['gross_amount'] ?? '');
        $signatureKey      = (string) ($rawPayload['signature_key'] ?? '');
        $transactionStatus = (string) ($rawPayload['transaction_status'] ?? '');
        $fraudStatus       = (string) ($rawPayload['fraud_status'] ?? '');
        $paymentType       = (string) ($rawPayload['payment_type'] ?? 'midtrans_snap');
        $transactionId     = (string) ($rawPayload['transaction_id'] ?? '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return $this->sendError('Parameter notifikasi Midtrans tidak lengkap', 400);
        }

        $localSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);
        if (!hash_equals($localSignature, $signatureKey)) {
            return $this->sendError('Signature key tidak valid', 403);
        }

        $parts = explode('-', $orderId);
        if (count($parts) < 3 || !is_numeric($parts[1])) {
            return $this->sendError('Format order_id tidak dikenal', 400);
        }
        $projectId = (int) $parts[1];

        $projectModel = new ProjectModel();
        $project      = $projectModel->find($projectId);
        if (!$project) {
            return $this->sendError('Proyek tidak ditemukan', 404);
        }

        $paymentModel = new PaymentModel();
        $payment      = $paymentModel->where('order_id', $orderId)->first();

        // Verifikasi nominal jika ledger transaksi tersedia
        if ($payment && abs((float) $grossAmount - (float) $payment['amount']) > 1.0) {
            return $this->sendError('Nominal gross_amount tidak sesuai dengan tagihan transaksi', 400);
        }

        // Idempotency / duplicate callback prevention
        if ($payment && $payment['status'] === 'paid' && in_array($transactionStatus, ['settlement', 'capture'], true)) {
            return $this->sendResponse(['idempotent' => true, 'order_id' => $orderId], 'Notifikasi duplikat diabaikan (sudah lunas)', 200);
        }

        $paymentStatus = 'pending';
        $projectStatus = $project['status'];

        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'challenge') {
                $paymentStatus = 'verifying';
                $projectStatus = 'Menunggu Verifikasi';
            } else {
                $paymentStatus = 'paid';
                $projectStatus = 'Lunas';
            }
        } elseif ($transactionStatus === 'settlement') {
            $paymentStatus = 'paid';
            $projectStatus = 'Lunas';
        } elseif ($transactionStatus === 'pending') {
            $paymentStatus = 'pending';
            $projectStatus = 'Menunggu Pembayaran';
        } elseif ($transactionStatus === 'expire') {
            $paymentStatus = 'expired';
            $projectStatus = 'Menunggu Pembayaran';
        } elseif ($transactionStatus === 'cancel') {
            $paymentStatus = 'cancelled';
            $projectStatus = 'Menunggu Pembayaran';
        } elseif ($transactionStatus === 'deny') {
            $paymentStatus = 'failed';
            $projectStatus = 'Menunggu Pembayaran';
        }

        $now = date('Y-m-d H:i:s');
        $paymentData = [
            'method'                  => $paymentType,
            'status'                  => $paymentStatus,
            'midtrans_transaction_id' => $transactionId ?: null,
            'midtrans_status'         => $transactionStatus,
            'raw_payload'             => json_encode($rawPayload),
            'paid_at'                 => $paymentStatus === 'paid' ? $now : ($payment['paid_at'] ?? null),
        ];

        if ($payment) {
            $paymentModel->update((int) $payment['id'], $paymentData);
        } else {
            $userId = null;
            if (!empty($project['klien_email'])) {
                $u = (new UserModel())->where('email', strtolower(trim((string) $project['klien_email'])))->first();
                $userId = $u ? (int) $u['id'] : null;
            }
            $paymentModel->insert(array_merge($paymentData, [
                'project_id'     => $projectId,
                'user_id'        => $userId,
                'invoice_number' => PaymentModel::generateInvoiceNumber($projectId),
                'order_id'       => $orderId,
                'amount'         => (float) $grossAmount,
            ]));
        }

        $oldStatus = $project['status'] ?? null;
        $projectModel->update($projectId, ['status' => $projectStatus]);
        \App\Models\AuditLogModel::record('payment.midtrans_webhook', 'project', (string) $projectId, ['role' => 'midtrans'], ['order_id' => $orderId, 'status' => $transactionStatus, 'amount' => $grossAmount]);

        if ($projectStatus !== $oldStatus) {
            ProjectStatusLogModel::record($projectId, $oldStatus, (string) $projectStatus, "Midtrans {$orderId}: {$transactionStatus}", 'midtrans');
            if ($paymentStatus === 'paid') {
                NotificationModel::notifyByEmail(
                    $project['klien_email'] ?? null,
                    'payment_received',
                    'Pembayaran Diterima (Lunas)',
                    "Pembayaran proyek #{$projectId} melalui Midtrans ({$orderId}) sebesar Rp " . number_format((float) $grossAmount, 0, ',', '.') . ' telah dikonfirmasi lunas.',
                    $projectId,
                    '/pembayaran'
                );
            }
        }

        return $this->sendResponse([
            'order_id'       => $orderId,
            'payment_status' => $paymentStatus,
            'project_status' => $projectStatus,
        ], 'Notifikasi pembayaran berhasil diproses', 200);
    }
}
