<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Technician;
use App\Entities\Ticket;
use App\Entities\Comment;

$client = new Client(
    1, 
    "Noah", 
    "Ruffin", 
    "noah@mail.com"
);

$technician = new Technician(
    2, 
    "Alice", 
    "Martin", 
    "alice@mail.com", 
    "Réseaux"
);

$ticket = new Ticket(
    1, 
    "Problème réseau", 
    "Le wifi ne marche pas", 
    "haute",
    "ouvert", 
    $client
);

assert($ticket->getCreator() === $client);

$ticket->assignTo($technician);
assert($ticket->getAssignedTechnician() === $technician);

$comment1 = new Comment(
    1, 
    "Je regarde le problème", 
    $client
);

$comment2 = new Comment(
    2, 
    "C'est réglé", 
    $technician
);

$ticket->addComment($comment1);
$ticket->addComment($comment2);
assert(count($ticket->getComments()) === 2);

echo "Tous les tests sont passés " . "\n";