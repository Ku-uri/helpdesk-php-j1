<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Ticket;
use App\HelpDeskConfig;

$client = new Client(1, "Noah", "Ruffin", "noah@mail.com");

$ticket4 = new Ticket(
    1,
    "Panne réseau",
    "Le réseau ne marche plus",
    HelpdeskConfig::DEFAULT_PRIORITY,
    "ouvert",
    $client
);