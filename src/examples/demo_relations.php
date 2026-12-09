<?php
require_once __DIR__ . '/../Entity/Client.php';
require_once __DIR__ . '/../Entity/Technician.php';
require_once __DIR__ . '/../Entity/Ticket.php';
require_once __DIR__ . '/../Entity/Comment.php';

$client = new Client (
    1,
    "Jean",
    "Dupont",
    "jeandupont@gmail.com",
);

$technicien = new Technician (
    2,
    "Gabriel",
    "Fauqueux",
    "gabrielfauqueux@gmail.com",
    "Réseaux"
);

$ticket = new Ticket (
    1,
    "Ordinateur ne démarre plus", 
    "Mon PC ne démarre plus depuis ce matin", 
    "haute", 
    "ouvert", 
    $client
);

$ticket->assignTo($technicien);

$comment1 = new Comment (
    1,
    "J'ai redémarré plusieurs fois sans succès.", 
    $client
);

$comment2 = new Comment (
    2,
    "Je vais passer vérifier le matériel.", 
    $technicien
);

$ticket->addComment($comment1);
$ticket->addComment($comment2);

echo "=== Ticket ===" . "\n";
$ticket->display();
echo "\n" . "Créé par : " . $ticket->getCreator()->getFullName() . "\n";
echo "Technicien : " . $ticket->getAssignedTechnician()->getFullName() . "\n";
echo "\n" . "=== Commentaires ===" . "\n";
foreach ($ticket->getComments() as $comment) {
    $comment->display();
    echo "\n";
}