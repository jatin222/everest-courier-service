<?php

namespace Jatin\Everestapp\Tests;

use PHPUnit\Framework\TestCase;
use Jatin\Everestapp\DeliveryScheduler;
use Jatin\Everestapp\Models\Package;
use Jatin\Everestapp\Models\Vehicle;

class DeliverySchedulerTest extends TestCase
{
    private DeliveryScheduler $scheduler;

    protected function setUp(): void
    {
        $this->scheduler = new DeliveryScheduler();
    }

    public function test_single_package_single_vehicle(): void
    {
        $packages = [
            new Package('PKG1', 50, 30, 'OFR001')
        ];

        $vehicles = [
            new Vehicle(70, 200)
        ];

        $result = $this->scheduler->schedule($packages, $vehicles);

        // Delivery time = distance / speed = 30 / 70 = 0.428...
        $this->assertEqualsWithDelta(0.428, $result[0]->getDeliveryTime(), 0.01);
    }

    public function test_multiple_packages_prioritize_by_count(): void
    {
        // Create packages with different weights
        $pkg1 = new Package('PKG1', 50, 30, 'OFR001');
        $pkg2 = new Package('PKG2', 75, 125, 'OFR002');
        $pkg3 = new Package('PKG3', 175, 100, 'OFR003');

        $packages = [$pkg1, $pkg2, $pkg3];

        $vehicles = [
            new Vehicle(70, 200)
        ];

        $result = $this->scheduler->schedule($packages, $vehicles);

        // First shipment should have PKG1 + PKG2 (total weight 125)
        // PKG3 alone weighs 175, so it goes in second shipment
        // PKG1 delivery time = 30/70 = 0.428...
        // PKG2 delivery time = 125/70 = 1.785...
        $this->assertEqualsWithDelta(0.428, $pkg1->getDeliveryTime(), 0.01);
        $this->assertEqualsWithDelta(1.785, $pkg2->getDeliveryTime(), 0.01);

        // PKG3 goes in second trip
        // Vehicle returns at 2 * 125/70 = 3.571...
        // PKG3 delivery time = 3.571 + 100/70 = 5.0
        $this->assertEqualsWithDelta(5.0, $pkg3->getDeliveryTime(), 0.01);
    }

    public function test_multiple_vehicles(): void
    {
        $pkg1 = new Package('PKG1', 50, 30, 'OFR001');
        $pkg2 = new Package('PKG2', 75, 125, 'OFR002');

        $packages = [$pkg1, $pkg2];

        // Two vehicles available
        $vehicles = [
            new Vehicle(70, 200),
            new Vehicle(70, 200)
        ];

        $result = $this->scheduler->schedule($packages, $vehicles);

        // With 2 vehicles, both packages can be delivered in first trip
        $this->assertEqualsWithDelta(0.428, $pkg1->getDeliveryTime(), 0.01);
        $this->assertEqualsWithDelta(1.785, $pkg2->getDeliveryTime(), 0.01);
    }

    public function test_prioritize_by_weight_when_count_equal(): void
    {
        // Two packages that can't both fit
        $pkg1 = new Package('PKG1', 100, 50, 'OFR001');
        $pkg2 = new Package('PKG2', 120, 60, 'OFR002');

        $packages = [$pkg1, $pkg2];

        $vehicles = [
            new Vehicle(70, 150) // Can only carry one at a time
        ];

        $result = $this->scheduler->schedule($packages, $vehicles);

        // PKG2 should go first (heavier)
        // PKG2 delivery time = 60/70 = 0.857...
        $this->assertEqualsWithDelta(0.857, $pkg2->getDeliveryTime(), 0.01);

        // PKG1 goes second
        // Vehicle returns at 2 * 60/70 = 1.714...
        // PKG1 delivery time = 1.714 + 50/70 = 2.428...
        $this->assertEqualsWithDelta(2.428, $pkg1->getDeliveryTime(), 0.01);
    }

    public function test_prioritize_by_distance_when_weight_equal(): void
    {
        // Two packages with same weight
        $pkg1 = new Package('PKG1', 100, 100, 'OFR001');
        $pkg2 = new Package('PKG2', 100, 50, 'OFR002');

        $packages = [$pkg1, $pkg2];

        $vehicles = [
            new Vehicle(70, 150) // Can only carry one at a time
        ];

        $result = $this->scheduler->schedule($packages, $vehicles);

        // PKG2 should go first (shorter distance)
        $this->assertEqualsWithDelta(0.714, $pkg2->getDeliveryTime(), 0.01);

        // PKG1 goes second
        $this->assertEqualsWithDelta(2.857, $pkg1->getDeliveryTime(), 0.01);
    }

    public function test_vehicle_availability_tracking(): void
    {
        $pkg1 = new Package('PKG1', 50, 30, 'OFR001');
        $pkg2 = new Package('PKG2', 50, 40, 'OFR002');

        $packages = [$pkg1, $pkg2];

        $vehicles = [
            new Vehicle(70, 100)
        ];

        $result = $this->scheduler->schedule($packages, $vehicles);

        // Both packages delivered in one trip
        $this->assertEqualsWithDelta(0.428, $pkg1->getDeliveryTime(), 0.01);
        $this->assertEqualsWithDelta(0.571, $pkg2->getDeliveryTime(), 0.01);

        // Vehicle should be available after round trip
        // Max distance is 40, so return time = 2 * 40/70 = 1.142...
        $this->assertEqualsWithDelta(1.142, $vehicles[0]->getAvailableAt(), 0.01);
    }

    public function test_package_exceeds_capacity(): void
    {
        $pkg1 = new Package('PKG1', 250, 50, 'OFR001');
        $pkg2 = new Package('PKG2', 50, 30, 'OFR002');

        $packages = [$pkg1, $pkg2];
        $vehicles = [new Vehicle(70, 200)];

        $result = $this->scheduler->schedule($packages, $vehicles);

        $this->assertEquals(0.0, $pkg1->getDeliveryTime());
        $this->assertEqualsWithDelta(0.428, $pkg2->getDeliveryTime(), 0.01);
    }

    public function test_all_packages_too_heavy(): void
    {
        $pkg1 = new Package('PKG1', 250, 50, 'OFR001');
        $pkg2 = new Package('PKG2', 300, 30, 'OFR002');

        $packages = [$pkg1, $pkg2];
        $vehicles = [new Vehicle(70, 200)];

        $result = $this->scheduler->schedule($packages, $vehicles);

        $this->assertEquals(0.0, $pkg1->getDeliveryTime());
        $this->assertEquals(0.0, $pkg2->getDeliveryTime());
    }

    public function test_empty_packages(): void
    {
        $result = $this->scheduler->schedule([], [new Vehicle(70, 200)]);
        $this->assertEmpty($result);
    }

    public function test_multiple_trips(): void
    {
        $pkg1 = new Package('PKG1', 100, 50, 'OFR001');
        $pkg2 = new Package('PKG2', 100, 60, 'OFR002');
        $pkg3 = new Package('PKG3', 100, 70, 'OFR003');

        $packages = [$pkg1, $pkg2, $pkg3];
        $vehicles = [new Vehicle(70, 200)];

        $result = $this->scheduler->schedule($packages, $vehicles);

        $this->assertGreaterThan(0, $pkg1->getDeliveryTime());
        $this->assertGreaterThan(0, $pkg2->getDeliveryTime());
        $this->assertGreaterThan(0, $pkg3->getDeliveryTime());

        // third package delivered later
        $this->assertGreaterThan($pkg1->getDeliveryTime(), $pkg3->getDeliveryTime());
        $this->assertGreaterThan($pkg2->getDeliveryTime(), $pkg3->getDeliveryTime());
    }

    public function test_performance_with_many_packages(): void
    {
        $packages = [];
        for ($i = 1; $i <= 20; $i++) {
            $packages[] = new Package("PKG$i", 10 * $i, 10 + $i, 'OFR001');
        }

        $vehicles = [new Vehicle(70, 500), new Vehicle(70, 500)];

        $startTime = microtime(true);
        $result = $this->scheduler->schedule($packages, $vehicles);
        $endTime = microtime(true);

        $this->assertLessThan(1.0, $endTime - $startTime);

        foreach ($packages as $package) {
            $this->assertGreaterThan(0, $package->getDeliveryTime());
        }
    }

    public function test_identical_packages(): void
    {
        $pkg1 = new Package('PKG1', 100, 50, 'OFR001');
        $pkg2 = new Package('PKG2', 100, 50, 'OFR002');
        $pkg3 = new Package('PKG3', 100, 50, 'OFR003');

        $packages = [$pkg1, $pkg2, $pkg3];
        $vehicles = [new Vehicle(70, 200)];

        $result = $this->scheduler->schedule($packages, $vehicles);

        $deliveredInFirstTrip = 0;
        foreach ($packages as $package) {
            if ($package->getDeliveryTime() < 1.0) {
                $deliveredInFirstTrip++;
            }
        }

        $this->assertEquals(2, $deliveredInFirstTrip);
    }
}

