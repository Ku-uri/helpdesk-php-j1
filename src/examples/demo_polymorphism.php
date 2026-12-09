<?php
require_once __DIR__ . '/../Entity/Client.php';
require_once __DIR__ . '/../Entity/Technician.php';
require_once __DIR__ . '/../Entity/Ticket.php';
require_once __DIR__ . '/../Entity/Comment.php';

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