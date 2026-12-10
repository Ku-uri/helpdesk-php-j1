<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Computer;

$computer1 = new Computer(
    1,
    "Asus",
    "Expertbook",
    true,
    new DateTimeImmutable("2024-03-15")
);

$computer2 = new Computer(
    2,
    "Dell",
    "Latitude 5520",
    false,
    new DateTimeImmutable("2025-04-07")
);

echo "\n";
echo $computer1->isOperational() . "\n";
$computer1->markAsOutOfService() . "\n";
echo $computer1->isOperational() . "\n";
echo $computer1->getDescription() . "\n";
echo $computer1->getPurchaseDate() . "\n";