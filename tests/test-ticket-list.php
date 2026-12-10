<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Ticket;

$client = new Client(1, "Noah", "Ruffin", "noah@mail.com");

$ticket5 = new Ticket(
    5,
    "Ordinateur ne démarre plus", 
    "Mon PC ne démarre plus", 
    "haute", 
    "ouvert",
    $client
);

$ticket6 = new Ticket(
    6,
    "Problème Wi-Fi", 
    "Impossible de se connecter", 
    "normale", 
    "ouvert",
    $client
);

$ticket7 = new Ticket(
    7,
    "Messagerie inaccessible", 
    "Je n'accède plus à mes mails", 
    "critique", 
    "ouvert",
    $client
);

$ticket8 = new Ticket(
    8,
    "Imprimante en panne", 
    "L'imprimante n'imprime plus", 
    "critique", 
    "ouvert",
    $client
);

$tickets = [$ticket5, $ticket6, $ticket7, $ticket8];

echo "=== Liste des tickets ===" . "\n";
foreach ($tickets as $ticket) {
    echo $ticket->getTitle() . "\n";
}

echo "\n" . "Nombre total : " . count($tickets) . "\n";

echo "\n" . "=== Tickets critiques ===" . "\n";
foreach ($tickets as $ticket) {
    if ($ticket->getPriority() === "critique") {
        echo $ticket->getTitle() . "\n";
    }
}
