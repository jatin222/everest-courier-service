<?php

namespace Jatin\Everestapp;

class InputValidator
{
    public function validatePackage(
        int $baseCost,
        int $weight,
        int $distance
    ): void {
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
}
