<?php
require_once __DIR__ . '/src/Ticket.php';

$ticket1 = new Ticket(
    1, 
    "Ordinateur ne démarre plus", 
    "Mon ordinateur ne démarre plus", 
    "haute", 
    "ouvert"
);

$ticket2 = new Ticket(
    2, 
    "Problème de connexion Wi-Fi", 
    "Impossible de se connecter au Wi-Fi", 
    "normale", 
    "ouvert"
);

$ticket3 = new Ticket(
    3, 
    "Accès à la messagerie impossible", 
    "Je n'arrive pas à accéder à la messagerie", 
    "critique", 
    "ouvert"
);

echo "=== État initial ===" . "\n";
echo $ticket1->display();
echo $ticket2->display();
echo $ticket3->display();

$ticket2->changePriority('haute');

$ticket3->changeTitle("Messagerie inaccessible");

$ticket1->close();

echo "=== État final ===" . "\n";
echo $ticket1->display();
echo $ticket2->display();
echo $ticket3->display();
?>