<?php

namespace Jatin\Everestapp\Tests;

use PHPUnit\Framework\TestCase;
use Jatin\Everestapp\InputValidator;

class InputValidatorTest extends TestCase
{
    private InputValidator $validator;

    protected function setUp(): void
    {
        $this->validator = new InputValidator();
    }

    public function test_valid_package_passes(): void
    {
        $this->expectNotToPerformAssertions();
        $this->validator->validatePackage(100, 50, 30);
    }

    public function test_negative_base_cost_throws_exception(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Base cost must be >= 0');
        $this->validator->validatePackage(-10, 50, 30);
    }

    public function test_zero_weight_throws_exception(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Weight must be > 0');
        $this->validator->validatePackage(100, 0, 30);
    }

    public function test_negative_weight_throws_exception(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Weight must be > 0');
        $this->validator->validatePackage(100, -50, 30);
    }

    public function test_zero_distance_throws_exception(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Distance must be > 0');
        $this->validator->validatePackage(100, 50, 0);
    }

    public function test_negative_distance_throws_exception(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Distance must be > 0');
        $this->validator->validatePackage(100, 50, -30);
    }

    public function test_valid_vehicle_passes(): void
    {
        $this->expectNotToPerformAssertions();
        $this->validator->validateVehicle(2, 70, 200);
    }

    public function test_zero_vehicles_throws_exception(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid vehicle parameters');
        $this->validator->validateVehicle(0, 70, 200);
    }

    public function test_negative_vehicles_throws_exception(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid vehicle parameters');
        $this->validator->validateVehicle(-1, 70, 200);
    }

    public function test_zero_speed_throws_exception(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid vehicle parameters');
        $this->validator->validateVehicle(2, 0, 200);
    }

    public function test_negative_speed_throws_exception(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid vehicle parameters');
        $this->validator->validateVehicle(2, -70, 200);
    }

    public function test_zero_max_weight_throws_exception(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid vehicle parameters');
        $this->validator->validateVehicle(2, 70, 0);
    }

    public function test_negative_max_weight_throws_exception(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid vehicle parameters');
        $this->validator->validateVehicle(2, 70, -200);
    }

    public function test_valid_package_count_passes(): void
    {
        $this->expectNotToPerformAssertions();
        $this->validator->validatePackageCount(5);
    }

    public function test_zero_package_count_throws_exception(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Package count must be > 0');
        $this->validator->validatePackageCount(0);
    }

    public function test_negative_package_count_throws_exception(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Package count must be > 0');
        $this->validator->validatePackageCount(-5);
    }
}

