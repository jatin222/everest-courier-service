<?php

namespace Jatin\Everestapp\Tests;

use PHPUnit\Framework\TestCase;
use Jatin\Everestapp\CostCalculator;

class CostCalculatorTest extends TestCase
{
    private CostCalculator $calculator;

    protected function setUp(): void
    {
        $offers = [
            'OFR001' => [
                'discount' => 10,
                'min_distance' => 0,
                'max_distance' => 199,
                'min_weight' => 70,
                'max_weight' => 200,
            ]
        ];

        $this->calculator = new CostCalculator($offers);
    }

    public function test_cost_without_applicable_offer(): void
    {
        $result = $this->calculator->calculate(100, 5, 5, 'OFR001');

        $this->assertSame(0, $result['discount']);
        $this->assertSame(175, $result['total_cost']);
    }

    public function test_cost_with_applicable_offer(): void
    {
        $result = $this->calculator->calculate(100, 100, 100, 'OFR001');

        // Delivery cost = 100 + (100*10) + (100*5) = 1600
        // Discount = 10% of 1600 = 160
        $this->assertSame(160, $result['discount']);
        $this->assertSame(1440, $result['total_cost']);
    }

    public function test_invalid_offer_code_gives_no_discount(): void
    {
        $result = $this->calculator->calculate(100, 100, 100, 'INVALID');

        $this->assertSame(0, $result['discount']);
    }
}
