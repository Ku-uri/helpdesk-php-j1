<?php

require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../src/Entity/Comment.php';

$user = new User(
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
    $user
);

assert($ticket->getCreator() === $user);
echo "Test 1 OK : créateur du ticket correct" . "\n";

$ticket->assignTo($technician);
assert($ticket->getAssignedTechnician() === $technician);
echo "Test 2 OK : technicien assigné correct" . "\n";

$comment1 = new Comment(
    1, 
    "Je regarde le problème", 
    $user
);

$comment2 = new Comment(
    2, 
    "C'est réglé", 
    $technician
);

$ticket->addComment($comment1);
$ticket->addComment($comment2);
assert(count($ticket->getComments()) === 2);
echo "Test 3 OK : 2 commentaires ajoutés" . "\n";

echo "\n" . "Tous les tests sont passés " . "\n";