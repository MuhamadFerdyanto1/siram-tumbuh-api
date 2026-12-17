<?php

use App\Models\PaymentModel;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class PaymentValidationTest extends CIUnitTestCase
{
    public function testCalculateProjectRabTotalHandlesJsonAndArrays(): void
    {
        $project = [
            'rabItems' => json_encode([
                ['nama' => 'Rumput Gajah Mini', 'qty' => 20, 'harga' => 30000],
                ['nama' => 'Jasa Taman', 'qty' => 1, 'harga' => 250000],
            ]),
        ];

        $this->assertSame(850000.0, PaymentModel::calculateProjectRabTotal($project));
        $this->assertSame(0.0, PaymentModel::calculateProjectRabTotal(['rabItems' => '']));
    }

    public function testGenerateInvoiceNumberIsUniqueAndFormatted(): void
    {
        $inv1 = PaymentModel::generateInvoiceNumber(12);
        $inv2 = PaymentModel::generateInvoiceNumber(12);

        $this->assertStringStartsWith('INV-MR-', $inv1);
        $this->assertStringContainsString('-P12-', $inv1);
        $this->assertNotSame($inv1, $inv2);
    }
}
