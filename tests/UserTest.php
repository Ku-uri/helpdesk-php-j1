<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Technician;
use App\Entities\User;

$client = new Client (
    1,
    "Kylian",
    "Mbappé",
    "kyky@gmail.com",
);

$technician = new Technician (
    1,
    "Benoit",
    "Denis",
    "benoit@gmail.com",
    "Réseaux",
);

assert($client instanceof User);
assert($technician instanceof User);

assert($client->getFullName() === "Kylian Mbappé");
assert($client->getEmail() === "kyky@gmail.com");
assert($technician->getFullName() === "Benoit Denis");

assert($technician->getEmail() === "benoit@gmail.com");

assert($client->getRole() === "Client");
assert($technician->getRole() === "Technicien");
assert($technician->getSpeciality() === "Réseaux");

echo "Tous les tests sont passés" ;