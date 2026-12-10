<?php

require __DIR__ . '/../../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Technician;

$client = new Client(
    1, 
    "Kylian", 
    "Mbappé", 
    "kyky@gmail.com"
);

$technician = new Technician(
    2, 
    "Benoit", 
    "Denis", 
    "benoit@gmail.com", 
    "Réseaux"
);

echo "=== Client ===" . "\n";
echo "Nom : " . $client->getFullName() . "\n";
echo "Email : " . $client->getEmail() . "\n";
echo "Rôle : " . $client->getRole() . "\n";

echo "\n" . "=== Technicien ===" . "\n";
echo "Nom : " . $technician->getFullName() . "\n";
echo "Email : " . $technician->getEmail() . "\n";
echo "Rôle : " . $technician->getRole() . "\n";
echo "Spécialité : " . $technician->getSpeciality() . "\n";