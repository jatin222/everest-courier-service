<?php

namespace Jatin\Everestapp\Commands;

use Jatin\Everestapp\CostCalculator;
use Jatin\Everestapp\InputValidator;
use Jatin\Everestapp\DeliveryScheduler;
use Jatin\Everestapp\Models\Package;
use Jatin\Everestapp\Models\Vehicle;

class EstimateDeliveryCommand
{
    private InputValidator $validator;
    private CostCalculator $calculator;
    private DeliveryScheduler $scheduler;

    public function __construct(
        InputValidator $validator,
        CostCalculator $calculator,
        DeliveryScheduler $scheduler
    ) {
        $this->validator = $validator;
        $this->calculator = $calculator;
        $this->scheduler = $scheduler;
    }

    public function execute(array $lines): void
    {
        [$baseCost, $packageCount] = array_map('intval', explode(' ', array_shift($lines)));
        $this->validator->validatePackageCount($packageCount);

        $packages = [];
        for ($i = 0; $i < $packageCount; $i++) {
            $line = array_shift($lines);
            [$pkgId, $weight, $distance, $offerCode] = explode(' ', trim($line));

            $this->validator->validatePackage($baseCost, (int) $weight, (int) $distance);

            $package = new Package($pkgId, (int) $weight, (int) $distance, $offerCode);

            // calculate cost using phase 1 logic
            $result = $this->calculator->calculate($baseCost, (int) $weight, (int) $distance, $offerCode);
            $package->setDiscount($result['discount']);
            $package->setTotalCost($result['total_cost']);

            $packages[] = $package;
        }

        $vehicleLine = array_shift($lines);
        [$numVehicles, $maxSpeed, $maxWeight] = array_map('intval', explode(' ', $vehicleLine));
        $this->validator->validateVehicle($numVehicles, $maxSpeed, $maxWeight);

        $vehicles = [];
        for ($i = 0; $i < $numVehicles; $i++) {
            $vehicles[] = new Vehicle($maxSpeed, $maxWeight);
        }

        $scheduledPackages = $this->scheduler->schedule($packages, $vehicles);

        foreach ($scheduledPackages as $package) {
            echo $package->getId() . ' ' .
                $package->getDiscount() . ' ' .
                $package->getTotalCost() . ' ' .
                number_format($package->getDeliveryTime(), 2) . PHP_EOL;
        }
    }
}

