<?php

namespace Jatin\Everestapp\Core;

use Jatin\Everestapp\Commands\CalculateCostCommand;

class CommandRouter
{
    private array $availableCommands = [
        'calculate-cost'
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
        };
    }

    public function getAvailableCommands(): array
    {
        return $this->availableCommands;
    }
}
