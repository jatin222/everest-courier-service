<?php

namespace Jatin\Everestapp\Models;

class Vehicle
{
    private int $maxSpeed;
    private int $maxWeight;
    private float $availableAt;

    public function __construct(int $maxSpeed, int $maxWeight)
    {
        $this->maxSpeed = $maxSpeed;
        $this->maxWeight = $maxWeight;
        $this->availableAt = 0.0;
    }

    public function getMaxSpeed(): int
    {
        return $this->maxSpeed;
    }

    public function getMaxWeight(): int
    {
        return $this->maxWeight;
    }

    public function getAvailableAt(): float
    {
        return $this->availableAt;
    }

    public function setAvailableAt(float $time): void
    {
        $this->availableAt = $time;
    }

    public function isAvailable(): bool
    {
        return $this->availableAt === 0.0;
    }
}

