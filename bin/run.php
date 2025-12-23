<?php

require_once __DIR__ . '/../src/InputValidator.php';
require_once __DIR__ . '/../src/CostCalculator.php';
require_once __DIR__ . '/../src/Commands/CalculateCostCommand.php';
require_once __DIR__ . '/../src/Core/CommandRouter.php';

// Phase 2 classes
require_once __DIR__ . '/../src/Models/Package.php';
require_once __DIR__ . '/../src/Models/Vehicle.php';
require_once __DIR__ . '/../src/Models/Shipment.php';
require_once __DIR__ . '/../src/DeliveryScheduler.php';
require_once __DIR__ . '/../src/Commands/EstimateDeliveryCommand.php';

try {
    $input = trim(stream_get_contents(STDIN));
    $lines = explode("\n", $input);

    $commandName = $argv[1] ?? 'calculate-cost';

    $offers = json_decode(
        file_get_contents(__DIR__ . '/../data/offers.json'),
        true
    );

    $router = new \Jatin\Everestapp\Core\CommandRouter();

    $commandClass = $router->route($commandName);

    // Create dependencies
    $validator = new \Jatin\Everestapp\InputValidator();
    $calculator = new \Jatin\Everestapp\CostCalculator($offers);

    // Instantiate command based on type
    if ($commandClass === \Jatin\Everestapp\Commands\EstimateDeliveryCommand::class) {
        $scheduler = new \Jatin\Everestapp\DeliveryScheduler();
        $command = new $commandClass($validator, $calculator, $scheduler);
    } else {
        $command = new $commandClass($validator, $calculator);
    }

    $command->execute($lines);

} catch (InvalidArgumentException $e) {
    fwrite(STDERR, "ERROR: " . $e->getMessage() . PHP_EOL);
    fwrite(
        STDERR,
        "Available commands: " .
        implode(', ', $router->getAvailableCommands()) .
        PHP_EOL
    );
    exit(1);
}
