<?php

namespace Jatin\Everestapp;

class InputValidator
{
    public function validatePackage(int $baseCost, int $weight, int $distance): void
    {
        if ($baseCost < 0) {
            throw new \InvalidArgumentException('Base cost must be >= 0');
        }

        if ($weight <= 0) {
            throw new \InvalidArgumentException('Weight must be > 0');
        }

        if ($distance <= 0) {
            throw new \InvalidArgumentException('Distance must be > 0');
        }
    }

    public function validateVehicle(int $numVehicles, int $maxSpeed, int $maxWeight): void
    {
        if ($numVehicles <= 0 || $maxSpeed <= 0 || $maxWeight <= 0) {
            throw new \InvalidArgumentException('Invalid vehicle parameters');
        }
    }

    public function validatePackageCount(int $packageCount): void
    {
        if ($packageCount <= 0) {
            throw new \InvalidArgumentException('Package count must be > 0');
        }
    }
}
