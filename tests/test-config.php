<?php
require_once __DIR__ . '/../src/Ticket.php';
require_once __DIR__ . '/../src/HelpDeskConfig.php';

$ticket4 = new Ticket(
    1,
    "Panne réseau",
    "Le réseau ne marche plus",
    HelpdeskConfig::DEFAULT_PRIORITY,
    "ouvert"
);