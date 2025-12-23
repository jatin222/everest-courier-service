<?php

namespace Jatin\Everestapp;

use Jatin\Everestapp\Models\Package;
use Jatin\Everestapp\Models\Vehicle;
use Jatin\Everestapp\Models\Shipment;

class DeliveryScheduler
{
    public function schedule(array $packages, array $vehicles): array
    {
        $remainingPackages = $packages;

        while (!empty($remainingPackages)) {
            $vehicle = $this->getNextAvailableVehicle($vehicles);
            $shipment = $this->findBestShipment($remainingPackages, $vehicle);

            if ($shipment->isEmpty()) {
                break;
            }

            $this->assignDeliveryTimes($shipment, $vehicle);

            // update vehicle return time
            $returnTime = $vehicle->getAvailableAt() +
                (2 * $shipment->getMaxDistance() / $vehicle->getMaxSpeed());
            $vehicle->setAvailableAt($returnTime);

            $remainingPackages = $this->removeDeliveredPackages(
                $remainingPackages,
                $shipment
            );
        }

        return $packages;
    }

    private function getNextAvailableVehicle(array $vehicles): Vehicle
    {
        $nextVehicle = $vehicles[0];

        foreach ($vehicles as $vehicle) {
            if ($vehicle->getAvailableAt() < $nextVehicle->getAvailableAt()) {
                $nextVehicle = $vehicle;
            }
        }

        return $nextVehicle;
    }

    // Find best combination of packages based on:
    // 1. max packages, 2. max weight, 3. min distance
    private function findBestShipment(array $packages, Vehicle $vehicle): Shipment
    {
        $maxWeight = $vehicle->getMaxWeight();
        $n = \count($packages);

        // use exhaustive search for small sets
        if ($n <= 15) {
            return $this->findBestShipmentExhaustive($packages, $maxWeight);
        }

        return $this->findBestShipmentGreedy($packages, $maxWeight);
    }

    private function findBestShipmentExhaustive(array $packages, int $maxWeight): Shipment
    {
        $bestShipment = new Shipment();
        $n = \count($packages);

        // try all combinations
        for ($i = 1; $i < (1 << $n); $i++) {
            $shipment = new Shipment();
            $totalWeight = 0;

            for ($j = 0; $j < $n; $j++) {
                if ($i & (1 << $j)) {
                    $totalWeight += $packages[$j]->getWeight();
                    if ($totalWeight > $maxWeight) {
                        break;
                    }
                    $shipment->addPackage($packages[$j]);
                }
            }

            if ($totalWeight <= $maxWeight && $this->isShipmentBetter($shipment, $bestShipment)) {
                $bestShipment = $shipment;
            }
        }

        return $bestShipment;
    }

    private function findBestShipmentGreedy(array $packages, int $maxWeight): Shipment
    {
        $sortedPackages = $packages;
        usort($sortedPackages, fn($a, $b) => $a->getWeight() <=> $b->getWeight());

        $bestShipment = new Shipment();

        // try fitting lightest packages first
        $currentShipment = new Shipment();
        foreach ($sortedPackages as $package) {
            if ($currentShipment->getTotalWeight() + $package->getWeight() <= $maxWeight) {
                $currentShipment->addPackage($package);
            }
        }

        $bestShipment = $currentShipment;

        // also try heaviest first
        $sortedByWeightDesc = $packages;
        usort($sortedByWeightDesc, fn($a, $b) => $b->getWeight() <=> $a->getWeight());

        $alternativeShipment = new Shipment();
        foreach ($sortedByWeightDesc as $package) {
            if ($alternativeShipment->getTotalWeight() + $package->getWeight() <= $maxWeight) {
                $alternativeShipment->addPackage($package);
            }
        }

        if ($this->isShipmentBetter($alternativeShipment, $bestShipment)) {
            $bestShipment = $alternativeShipment;
        }

        return $bestShipment;
    }

    private function isShipmentBetter(Shipment $candidate, Shipment $current): bool
    {
        if ($current->isEmpty()) {
            return true;
        }

        if ($candidate->getPackageCount() > $current->getPackageCount()) {
            return true;
        }

        if ($candidate->getPackageCount() < $current->getPackageCount()) {
            return false;
        }

        if ($candidate->getTotalWeight() > $current->getTotalWeight()) {
            return true;
        }

        if ($candidate->getTotalWeight() < $current->getTotalWeight()) {
            return false;
        }

        return $candidate->getMaxDistance() < $current->getMaxDistance();
    }

    private function assignDeliveryTimes(Shipment $shipment, Vehicle $vehicle): void
    {
        $vehicleAvailableAt = $vehicle->getAvailableAt();

        foreach ($shipment->getPackages() as $package) {
            $deliveryTime = $vehicleAvailableAt +
                $package->getDistance() / $vehicle->getMaxSpeed();
            $package->setDeliveryTime($deliveryTime);
        }
    }

    private function removeDeliveredPackages(
        array $remainingPackages,
        Shipment $shipment
    ): array {
        $deliveredIds = array_map(
            fn($pkg) => $pkg->getId(),
            $shipment->getPackages()
        );

        return array_values(array_filter(
            $remainingPackages,
            fn($pkg) => !\in_array($pkg->getId(), $deliveredIds, true)
        ));
    }
}

