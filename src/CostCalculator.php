<?php

namespace Jatin\Everestapp;

class CostCalculator
{
    private array $offers;

    public function __construct(array $offers)
    {
        $this->offers = $offers;
    }

    public function calculate(
        int $baseCost,
        int $weight,
        int $distance,
        string $offerCode
    ): array {
        // Step 1: Calculate delivery cost
        $deliveryCost = $baseCost + ($weight * 10) + ($distance * 5);

        // Step 2: Calculate discount
        $discount = 0;

        if (isset($this->offers[$offerCode])) {
            $offer = $this->offers[$offerCode];

            if ($this->isOfferApplicable($offer, $weight, $distance)) {
                $discount = ($offer['discount'] / 100) * $deliveryCost;
            }
        }

        // Step 3: Final cost
        $totalCost = $deliveryCost - $discount;

        return [
            'discount' => (int) $discount,
            'total_cost' => (int) $totalCost
        ];
    }

    private function isOfferApplicable(array $offer, int $weight, int $distance): bool
    {
        if ($distance < $offer['min_distance'] || $distance > $offer['max_distance']) {
            return false;
        }

        if ($weight < $offer['min_weight'] || $weight > $offer['max_weight']) {
            return false;
        }

        return true;
    }

}
