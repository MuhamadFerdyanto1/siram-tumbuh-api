<?php

namespace App\Controllers\Api;

use App\Models\PaymentModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Analytics extends BaseApiController
{
    /**
     * GET /api/analytics/summary?range=today|week|month|year|all|custom&start=YYYY-MM-DD&end=YYYY-MM-DD
     */
    public function summary()
    {
        [$startDate, $endDate, $range] = $this->resolveDateRange();
        $report = $this->buildAnalyticsReport($startDate, $endDate, $range);

        return $this->sendResponse($report, 'Data analitik bisnis berhasil diambil', 200);
    }

    /**
     * GET /api/reports/financial/excel
     */
    public function exportExcel()
    {
        [$startDate, $endDate, $range] = $this->resolveDateRange();
        $report = $this->buildAnalyticsReport($startDate, $endDate, $range);

        $spreadsheet = new Spreadsheet();
        $sheet1      = $spreadsheet->getActiveSheet();
        $sheet1->setTitle('Ringkasan Keuangan');

        $sheet1->fromArray([
            ['LAPORAN KEUANGAN — SIRAM TUMBUH (MITRA RIZKI PONTIANAK)'],
            ['Periode', ($startDate ?: 'Semua') . ' s/d ' . ($endDate ?: 'Sekarang')],
            ['Dicetak pada', date('Y-m-d H:i:s') . ' WIB'],
            [],
            ['Metrik', 'Nilai'],
            ['Total Pelanggan', $report['overview']['total_customers']],
            ['Total Booking / Proyek', $report['overview']['total_bookings']],
            ['Proyek Aktif', $report['overview']['active_projects']],
            ['Proyek Selesai', $report['overview']['completed_projects']],
            ['Total Transaksi', $report['overview']['total_transactions']],
            ['Pendapatan Terverifikasi (Rp)', $report['financial']['revenue']],
            ['Piutang / Sisa Tagihan RAB (Rp)', $report['financial']['receivables']],
            ['Transaksi Berhasil', $report['financial']['paid_transactions']],
            ['Transaksi Gagal/Batal', $report['financial']['failed_transactions']],
            ['Catatan Pengeluaran Operasional', $report['financial']['expense_note']],
        ], null, 'A1');

        $sheet2 = $spreadsheet->createSheet();
        $sheet2->setTitle('Rincian Transaksi');
        $sheet2->fromArray([
            ['No Invoice', 'Order ID', 'Proyek ID', 'Klien', 'Metode', 'Jumlah (Rp)', 'Status', 'Tanggal Bayar', 'Dibuat'],
        ], null, 'A1');

        $rowIdx = 2;
        foreach ($report['financial']['transactions'] as $tx) {
            $sheet2->fromArray([[
                $tx['invoice_number'],
                $tx['order_id'],
                $tx['project_id'],
                $tx['nama_klien'] ?? '-',
                $tx['method'],
                (float) $tx['amount'],
                $tx['status'],
                $tx['paid_at'] ?? '-',
                $tx['created_at'] ?? '-',
            ]], null, 'A' . $rowIdx++);
        }

        $writer = new Xlsx($spreadsheet);
        ob_start();
        $writer->save('php://output');
        $xlsxBinary = ob_get_clean();

        $filename = 'Laporan-Keuangan-Mitra-Rizki-' . date('Ymd-His') . '.xlsx';
        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($xlsxBinary);
    }

    /**
     * GET /api/reports/financial/print
     * Laporan keuangan siap cetak / simpan sebagai PDF dari browser Admin.
     */
    public function printReport()
    {
        [$startDate, $endDate, $range] = $this->resolveDateRange();
        $report = $this->buildAnalyticsReport($startDate, $endDate, $range);

        $periodText = ($startDate ?: 'Semua Waktu') . ($endDate ? ' s/d ' . $endDate : '');
        $rowsHtml   = '';
        foreach ($report['financial']['transactions'] as $tx) {
            $rowsHtml .= '<tr>'
                . '<td>' . esc($tx['invoice_number']) . '</td>'
                . '<td>#' . esc($tx['project_id']) . ' ' . esc($tx['nama_klien'] ?? '-') . '</td>'
                . '<td>' . esc($tx['method']) . '</td>'
                . '<td style="text-align:right">Rp ' . number_format((float) $tx['amount'], 0, ',', '.') . '</td>'
                . '<td>' . esc(strtoupper((string) $tx['status'])) . '</td>'
                . '<td>' . esc($tx['created_at'] ?? '-') . '</td>'
                . '</tr>';
        }
        if ($rowsHtml === '') {
            $rowsHtml = '<tr><td colspan="6" style="text-align:center;color:#64748b">Belum ada transaksi tercatat pada periode ini.</td></tr>';
        }

        $html = '<!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><title>Laporan Keuangan Mitra Rizki</title>'
            . '<style>body{font-family:Arial,sans-serif;font-size:12px;color:#0f172a;padding:24px;}'
            . 'h1{color:#064E3B;margin:0 0 4px;}table{width:100%;border-collapse:collapse;margin-top:12px;}'
            . 'th,td{border:1px solid #cbd5e1;padding:6px 8px;text-align:left;}th{background:#ecfdf5;color:#064E3B;}'
            . '.kpi{display:flex;gap:12px;margin:16px 0;}.kpi div{flex:1;border:1px solid #a7f3d0;background:#ecfdf5;padding:10px;border-radius:6px;}'
            . '.note{margin-top:14px;padding:10px;background:#fff7ed;border:1px solid #ea580c;color:#9a3412;font-size:11px;}'
            . '@media print{.no-print{display:none;}}</style></head><body>'
            . '<div class="no-print" style="margin-bottom:14px;"><button onclick="window.print()" style="background:#059669;color:#fff;border:0;padding:8px 16px;border-radius:6px;cursor:pointer;font-weight:bold;">Cetak / Simpan sebagai PDF</button></div>'
            . '<h1>LAPORAN KEUANGAN — SIRAM TUMBUH (MITRA RIZKI)</h1>'
            . '<p style="color:#475569;margin:0">Periode: ' . esc($periodText) . ' &middot; Dicetak: ' . date('d M Y H:i') . ' WIB</p>'
            . '<div class="kpi">'
            . '<div><strong>Pendapatan Terverifikasi</strong><br>Rp ' . number_format((float) $report['financial']['revenue'], 0, ',', '.') . '</div>'
            . '<div><strong>Piutang Proyek</strong><br>Rp ' . number_format((float) $report['financial']['receivables'], 0, ',', '.') . '</div>'
            . '<div><strong>Transaksi Berhasil</strong><br>' . (int) $report['financial']['paid_transactions'] . '</div>'
            . '<div><strong>Transaksi Gagal/Batal</strong><br>' . (int) $report['financial']['failed_transactions'] . '</div>'
            . '</div>'
            . '<h3>Rincian Transaksi Pembayaran</h3>'
            . '<table><thead><tr><th>No Invoice</th><th>Proyek & Klien</th><th>Metode</th><th style="text-align:right">Nominal</th><th>Status</th><th>Tanggal</th></tr></thead>'
            . '<tbody>' . $rowsHtml . '</tbody></table>'
            . '<div class="note"><strong>Catatan:</strong> ' . esc($report['financial']['expense_note']) . '</div>'
            . '</body></html>';

        return $this->response->setContentType('text/html')->setBody($html);
    }

    private function resolveDateRange(): array
    {
        $range = strtolower(trim((string) ($this->request->getGet('range') ?? 'all')));
        $start = trim((string) ($this->request->getGet('start') ?? ''));
        $end   = trim((string) ($this->request->getGet('end') ?? ''));

        if ($range === 'today') {
            $d = date('Y-m-d');
            return [$d, $d, 'today'];
        }
        if ($range === 'week') {
            return [date('Y-m-d', strtotime('-6 days')), date('Y-m-d'), 'week'];
        }
        if ($range === 'month') {
            return [date('Y-m-01'), date('Y-m-d'), 'month'];
        }
        if ($range === 'year') {
            return [date('Y-01-01'), date('Y-m-d'), 'year'];
        }
        if ($range === 'custom' && $start !== '' && $end !== '') {
            return [$start, $end, 'custom'];
        }
        return [null, null, 'all'];
    }

    private function buildAnalyticsReport(?string $startDate, ?string $endDate, string $range): array
    {
        $db = \Config\Database::connect();

        $totalCustomers = (int) $db->table('users')->where('role', 'client')->countAllResults();

        $projBuilder = $db->table('projects')->orderBy('id', 'DESC');
        if ($startDate && $endDate) {
            $projBuilder->where('DATE(created_at) >=', $startDate)->where('DATE(created_at) <=', $endDate);
        }
        $projects = $projBuilder->get()->getResultArray();

        $payBuilder = $db->table('payments pay')
            ->select('pay.*, p.nama_klien')
            ->join('projects p', 'p.id = pay.project_id', 'left')
            ->orderBy('pay.id', 'DESC');
        if ($startDate && $endDate) {
            $payBuilder->where('DATE(pay.created_at) >=', $startDate)->where('DATE(pay.created_at) <=', $endDate);
        }
        $payments = $payBuilder->get()->getResultArray();

        $totalBookings    = count($projects);
        $activeProjects   = 0;
        $completedCount   = 0;
        $convertedCount   = 0;
        $sumProjectValues = 0.0;
        $valuedProjects   = 0;
        $statusDist       = [];
        $monthlyBookings  = [];
        $themePopularity  = [];
        $totalRabAll      = 0.0;

        foreach ($projects as $p) {
            $status = trim((string) ($p['status'] ?? 'Menunggu Survei'));
            $statusDist[$status] = ($statusDist[$status] ?? 0) + 1;

            $sLower = strtolower($status);
            if (str_contains($sLower, 'selesai')) {
                $completedCount++;
                $convertedCount++;
            } elseif (!str_contains($sLower, 'menunggu survei') && $sLower !== 'pending' && !str_contains($sLower, 'batal')) {
                $activeProjects++;
                $convertedCount++;
            }

            $monthKey = !empty($p['created_at']) ? substr((string) $p['created_at'], 0, 7) : date('Y-m');
            $monthlyBookings[$monthKey] = ($monthlyBookings[$monthKey] ?? 0) + 1;

            $rabTotal = PaymentModel::calculateProjectRabTotal($p);
            $totalRabAll += $rabTotal;
            if ($rabTotal > 0) {
                $sumProjectValues += $rabTotal;
                $valuedProjects++;
            }

            $survey = is_string($p['survey'] ?? null) ? (json_decode($p['survey'], true) ?? []) : ($p['survey'] ?? []);
            if (!empty($survey['theme_code'])) {
                $tc = strtoupper((string) $survey['theme_code']);
                $themePopularity[$tc] = ($themePopularity[$tc] ?? 0) + 1;
            }
        }

        // Supplement theme demand from SPK Rank #1 evaluations
        $spkTop = $db->table('spk_saw_results r')
            ->select('t.theme_code, t.theme_name, COUNT(r.id) as total')
            ->join('spk_themes t', 't.id = r.theme_id')
            ->where('r.ranking', 1)
            ->groupBy('r.theme_id')
            ->get()
            ->getResultArray();

        $themeNames = [];
        foreach ($db->table('spk_themes')->select('theme_code, theme_name')->get()->getResultArray() as $t) {
            $themeNames[$t['theme_code']] = $t['theme_name'];
        }
        foreach ($spkTop as $row) {
            $tc = $row['theme_code'];
            $themePopularity[$tc] = ($themePopularity[$tc] ?? 0) + (int) $row['total'];
        }
        arsort($themePopularity);

        $popularThemesList = [];
        foreach ($themePopularity as $code => $count) {
            $popularThemesList[] = [
                'theme_code' => $code,
                'theme_name' => $themeNames[$code] ?? $code,
                'count'      => $count,
            ];
        }

        $revenue          = 0.0;
        $paidTx           = 0;
        $failedTx         = 0;
        $monthlyRevenue   = [];
        $paymentByMethod  = [];
        $paymentByStatus  = [];

        foreach ($payments as $tx) {
            $st     = $tx['status'] ?? 'pending';
            $method = $tx['method'] ?? 'unknown';
            $amt    = (float) ($tx['amount'] ?? 0);

            $paymentByStatus[$st]     = ($paymentByStatus[$st] ?? 0) + 1;
            $paymentByMethod[$method] = ($paymentByMethod[$method] ?? 0) + 1;

            if ($st === 'paid') {
                $paidTx++;
                $revenue += $amt;
                $mKey = !empty($tx['paid_at']) ? substr((string) $tx['paid_at'], 0, 7) : substr((string) ($tx['created_at'] ?? date('Y-m')), 0, 7);
                $monthlyRevenue[$mKey] = ($monthlyRevenue[$mKey] ?? 0.0) + $amt;
            } elseif (in_array($st, ['failed', 'expired', 'cancelled'], true)) {
                $failedTx++;
            }
        }

        ksort($monthlyBookings);
        ksort($monthlyRevenue);

        $receivables      = max(0.0, round($totalRabAll - $revenue, 2));
        $avgProjectValue  = $valuedProjects > 0 ? round($sumProjectValues / $valuedProjects, 2) : 0.0;
        $conversionRatio  = $totalBookings > 0 ? round(($convertedCount / $totalBookings) * 100, 1) : 0.0;

        return [
            'filter' => [
                'range' => $range,
                'start' => $startDate,
                'end'   => $endDate,
            ],
            'overview' => [
                'total_customers'    => $totalCustomers,
                'total_bookings'     => $totalBookings,
                'active_projects'    => $activeProjects,
                'completed_projects' => $completedCount,
                'total_transactions' => count($payments),
                'revenue'            => round($revenue, 2),
            ],
            'analytics' => [
                'monthly_bookings'   => $monthlyBookings,
                'monthly_revenue'    => $monthlyRevenue,
                'status_distribution'=> $statusDist,
                'popular_themes'     => $popularThemesList,
                'avg_project_value'  => $avgProjectValue,
                'conversion_ratio'   => $conversionRatio,
                'payment_by_method'  => $paymentByMethod,
                'payment_by_status'  => $paymentByStatus,
            ],
            'financial' => [
                'revenue'                        => round($revenue, 2),
                'receivables'                    => $receivables,
                'paid_transactions'              => $paidTx,
                'failed_transactions'            => $failedTx,
                'operational_expenses_available' => false,
                'expense_note'                   => 'Data biaya operasional/pengeluaran belum dicatat pada sistem; pendapatan di atas merupakan pendapatan kotor (gross revenue), bukan laba bersih.',
                'transactions'                   => $payments,
            ],
            'recent_projects' => array_slice($projects, 0, 5),
        ];
    }
}
