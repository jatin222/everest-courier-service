<?php

namespace Jatin\Everestapp\Commands;

use Jatin\Everestapp\CostCalculator;
use Jatin\Everestapp\InputValidator;

class CalculateCostCommand
{
    private InputValidator $validator;
    private CostCalculator $calculator;

    public function __construct(
        InputValidator $validator,
        CostCalculator $calculator
    ) {
        $this->validator = $validator;
        $this->calculator = $calculator;
    }

    public function execute(array $lines): void
    {
        list($baseCost, $packageCount) = array_map(
            'intval',
            explode(' ', array_shift($lines))
        );

        foreach ($lines as $line) {
            [$pkgId, $weight, $distance, $offerCode] =
                explode(' ', trim($line));

            $this->validator->validatePackage(
                $baseCost,
                (int) $weight,
                (int) $distance
            );

            $result = $this->calculator->calculate(
                $baseCost,
                (int) $weight,
                (int) $distance,
                $offerCode
            );

            echo $pkgId . ' ' .
                $result['discount'] . ' ' .
                $result['total_cost'] . PHP_EOL;
        }
    }
}
