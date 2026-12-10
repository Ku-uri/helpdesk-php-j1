<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Ticket;

$client = new Client(1, "Noah", "Ruffin", "noah@mail.com");

$ticket1 = new Ticket(
    1,
    "Ordinateur ne démarre plus",
    "Mon ordinateur ne démarre plus depuis que j'ai changer la carte mère",
    "haute",
    "open",
    $client
);

$ticket2 = new Ticket(
    2,
    "Impossible d'accéder à la messagerie",
    "Je n'arrive pas à accéder à la messagerie depuis que j'ai changé mon mot de passe",
    "basse",
    "open",
    $client
);

echo $ticket1->getTicket();
echo $ticket2->getTicket();

$ticket3 = new Ticket (
    3,
    "Problème imprimante",
    "Mon imprimante n'imprime plus",
    "basse",
    "open",
    $client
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
