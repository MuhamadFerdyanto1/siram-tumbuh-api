<?php

use App\Controllers\Api\Spk;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class SpkSevenThemesTest extends CIUnitTestCase
{
    public function testAreaScaleMapsCorrectly(): void
    {
        $spk = new Spk();
        $method = new ReflectionMethod($spk, 'calculateAreaScale');

        $this->assertSame(1, $method->invoke($spk, 4.0));
        $this->assertSame(2, $method->invoke($spk, 10.0));
        $this->assertSame(3, $method->invoke($spk, 15.0));
        $this->assertSame(4, $method->invoke($spk, 25.0));
        $this->assertSame(5, $method->invoke($spk, 40.0));
    }

    public function testNormalizeFunctionCodeHandlesNumbersAndStrings(): void
    {
        $spk = new Spk();
        $method = new ReflectionMethod($spk, 'normalizeFunctionCode');

        $this->assertSame('F1', $method->invoke($spk, 1));
        $this->assertSame('F5', $method->invoke($spk, 5));
        $this->assertSame('F3', $method->invoke($spk, 'f3'));
        $this->assertSame('F1', $method->invoke($spk, 'invalid'));
    }

    public function testCostEstimateComputesMinMaxAndBreakdown(): void
    {
        $spk = new Spk();
        $method = new ReflectionMethod($spk, 'calculateCostEstimate');

        $cost = [
            'soil_cost_min'      => 100000,
            'soil_cost_max'      => 150000,
            'plant_cost_min'     => 100000,
            'plant_cost_max'     => 160000,
            'hardscape_cost_min' => 120000,
            'hardscape_cost_max' => 180000,
            'labor_cost_min'     => 70000,
            'labor_cost_max'     => 110000,
            'total_cost_min'     => 390000,
            'total_cost_max'     => 600000,
            'price_source'       => 'Perwali Pontianak',
            'price_updated_at'   => '2026-05-18',
        ];

        $result = $method->invoke($spk, $cost, 20.0);

        $this->assertSame(7800000.0, $result['estimated_rab_min']);
        $this->assertSame(12000000.0, $result['estimated_rab_max']);
        $this->assertCount(4, $result['cost_breakdown']);
        $this->assertSame(2000000.0, $result['cost_breakdown'][0]['min']);
    }
}
