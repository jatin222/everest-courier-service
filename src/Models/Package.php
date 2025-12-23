<?php

namespace Jatin\Everestapp\Models;

class Package
{
    private string $id;
    private int $weight;
    private int $distance;
    private string $offerCode;
    private int $discount;
    private int $totalCost;
    private float $deliveryTime;

    public function __construct(
        string $id,
        int $weight,
        int $distance,
        string $offerCode
    ) {
        $this->id = $id;
        $this->weight = $weight;
        $this->distance = $distance;
        $this->offerCode = $offerCode;
        $this->discount = 0;
        $this->totalCost = 0;
        $this->deliveryTime = 0.0;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getWeight(): int
    {
        return $this->weight;
    }

    public function getDistance(): int
    {
        return $this->distance;
    }

    public function getOfferCode(): string
    {
        return $this->offerCode;
    }

    public function getDiscount(): int
    {
        return $this->discount;
    }

    public function setDiscount(int $discount): void
    {
        $this->discount = $discount;
    }

    public function getTotalCost(): int
    {
        return $this->totalCost;
    }

    public function setTotalCost(int $totalCost): void
    {
        $this->totalCost = $totalCost;
    }

    public function getDeliveryTime(): float
    {
        return $this->deliveryTime;
    }

    public function setDeliveryTime(float $deliveryTime): void
    {
        $this->deliveryTime = $deliveryTime;
    }
}

