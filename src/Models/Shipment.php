<?php

namespace Jatin\Everestapp\Models;

class Shipment
{
    /** @var Package[] */
    private array $packages;
    private int $totalWeight;
    private int $maxDistance;

    public function __construct()
    {
        $this->packages = [];
        $this->totalWeight = 0;
        $this->maxDistance = 0;
    }

    public function addPackage(Package $package): void
    {
        $this->packages[] = $package;
        $this->totalWeight += $package->getWeight();
        
        if ($package->getDistance() > $this->maxDistance) {
            $this->maxDistance = $package->getDistance();
        }
    }

    /**
     * @return Package[]
     */
    public function getPackages(): array
    {
        return $this->packages;
    }

    public function getTotalWeight(): int
    {
        return $this->totalWeight;
    }

    public function getMaxDistance(): int
    {
        return $this->maxDistance;
    }

    public function getPackageCount(): int
    {
        return count($this->packages);
    }

    public function isEmpty(): bool
    {
        return empty($this->packages);
    }
}

