<?php

require_once __DIR__ . '/../src/InputValidator.php';
require_once __DIR__ . '/../src/CostCalculator.php';
require_once __DIR__ . '/../src/Commands/CalculateCostCommand.php';
require_once __DIR__ . '/../src/Core/CommandRouter.php';

try {
    $input = trim(stream_get_contents(STDIN));
    $lines = explode("\n", $input);

    $commandName = $argv[1] ?? 'calculate-cost';

    $offers = json_decode(
        file_get_contents(__DIR__ . '/../data/offers.json'),
        true
    );

    $router = new CommandRouter();

    $commandClass = $router->route($commandName);

    $command = new $commandClass(
        new InputValidator(),
        new CostCalculator($offers)
    );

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
