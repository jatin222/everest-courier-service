<?php

namespace Jatin\Everestapp\Core;

use Jatin\Everestapp\Commands\CalculateCostCommand;
use Jatin\Everestapp\Commands\EstimateDeliveryCommand;

class CommandRouter
{
    private array $availableCommands = [
        'calculate-cost',
        'estimate-delivery'
    ];

    public function route(string $command): string
    {
        if (!in_array($command, $this->availableCommands, true)) {
            throw new \InvalidArgumentException(
                "Unknown command: {$command}"
            );
        }

        return match ($command) {
            'calculate-cost' => CalculateCostCommand::class,
            'estimate-delivery' => EstimateDeliveryCommand::class,
        };
    }

    public function getAvailableCommands(): array
    {
        return $this->availableCommands;
    }
}
