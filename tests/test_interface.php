<?php
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';
require_once __DIR__ . '/../src/Entity/Comment.php';

function displayNotification (
    NotifiableInterface $item
): void {
    echo $item->getNotificationMessage() . "\n";
}

$client = new Client(
    1, 
    "Noah", 
    "Ruffin", 
    "noah@mail.com"
);

$ticket = new Ticket(
    1, 
    "Bug réseau", 
    "Wifi en panne", 
    "haute", 
    "ouvert", 
    $client
);

$comment = new Comment(
    1, 
    "Je regarde le problème", 
    $client
);

$items = [
    $ticket,
    $comment
];

foreach ($items as $item) {
    displayNotification($item);
}


assert(
    $ticket instanceof NotifiableInterface
);

assert(
    $comment instanceof NotifiableInterface
);

displayNotification($ticket);
displayNotification($comment);

assert(is_string($ticket->getNotificationMessage()));
assert(is_string($comment->getNotificationMessage()));