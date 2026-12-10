<?php

use App\Entities\Ticket;
use App\HelpDeskConfig;

$ticket4 = new Ticket(
    1,
    "Panne réseau",
    "Le réseau ne marche plus",
    HelpdeskConfig::DEFAULT_PRIORITY,
    "ouvert"
);