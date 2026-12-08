<?php
require_once __DIR__ . '/../src/Ticket.php';
require_once __DIR__ . '/../src/Computer.php';

$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "Mon ordinateur ne démarre plus depuis que j'ai changer la carte mère",
    "haute",
    "open"
);

$ticket2 = new Ticket(
    2,
    "Impossible d'accéder à la messagerie",
    "Je n'arrive pas à accéder à la messagerie depuis que j'ai changé mon mot de passe",
    "basse",
    "open"
);

echo $ticket1->getTicket();
echo $ticket2->getTicket();

$ticket3 = new Ticket (
    3,
    "Problème imprimante",
    "Mon imprimante n'imprime plus",
    "basse",
    "open"
);

echo $ticket3->display();
$ticket3->changeTitle("Imprimante hors service");
$ticket3->changePriority("haute");
$ticket3->close();
echo $ticket3->display();

echo $ticket2->getTitle();
echo $ticket2->changeTitle("Absence de réseau");
//echo $ticket2->changeTitle("");
//echo $ticket2->changePriority("urgente++");
echo $ticket2->changePriority("critique");
//echo $ticket2->title;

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
