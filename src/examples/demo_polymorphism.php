<?php

require __DIR__ . '/../../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Ticket;
use App\Entities\Comment;
use App\Contract\NotifiableInterface;

function displayNotification(NotifiableInterface $item): void {
    echo "Notification : " . $item->getNotificationMessage() . "\n";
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
    "Le wifi ne marche pas",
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
    $comment,
];

foreach ($items as $item) {
    displayNotification($item);
}