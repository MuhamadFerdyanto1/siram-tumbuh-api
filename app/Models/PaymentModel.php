<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table            = 'payments';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'project_id',
        'user_id',
        'invoice_number',
        'order_id',
        'amount',
        'method',
        'status',
        'proof_url',
        'midtrans_transaction_id',
        'midtrans_status',
        'raw_payload',
        'paid_at',
        'created_at',
        'updated_at',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public static function generateInvoiceNumber(int $projectId): string
    {
        return sprintf('INV-MR-%s-P%d-%s', date('Ym'), $projectId, strtoupper(substr(bin2hex(random_bytes(3)), 0, 5)));
    }

    public static function calculateProjectRabTotal(array $project): float
    {
        $rabItems = $project['rabItems'] ?? [];
        if (is_string($rabItems)) {
            $rabItems = json_decode($rabItems, true) ?? [];
        }
        if (!is_array($rabItems)) {
            return 0.0;
        }
        $total = 0.0;
        foreach ($rabItems as $item) {
            $total += ((float) ($item['qty'] ?? 0)) * ((float) ($item['harga'] ?? 0));
        }
        return round($total, 2);
    }
}
