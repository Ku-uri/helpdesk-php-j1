<?php
require_once __DIR__ . '/../src/Ticket.php';

$ticket5 = new Ticket(
    5,
    "Ordinateur ne démarre plus", 
    "Mon PC ne démarre plus", 
    "haute", 
    "ouvert"
);

$ticket6 = new Ticket(
    6,
    "Problème Wi-Fi", 
    "Impossible de se connecter", 
    "normale", 
    "ouvert"
);

$ticket7 = new Ticket(
    7,
    "Messagerie inaccessible", 
    "Je n'accède plus à mes mails", 
    "critique", 
    "ouvert"
);

$ticket8 = new Ticket(
    8,
    "Imprimante en panne", 
    "L'imprimante n'imprime plus", 
    "critique", 
    "ouvert"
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
