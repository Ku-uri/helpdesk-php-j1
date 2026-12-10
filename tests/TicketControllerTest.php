<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Ticket;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
use App\Controllers\TicketController;

$service = new TicketService(new InMemoryTicketRepository());
$controller = new TicketController($service);
$client = new Client(1, "Noah", "Ruffin", "noah@mail.com");

$service->createTicket(
    1, 
    "PC en panne", 
    "Le PC ne s'allume pas", 
    "haute", 
    $client
);

$service->createTicket(
    2, 
    "Problème réseau", 
    "Le wifi ne marche pas", 
    "haute", 
    $client
);

$tickets = $controller->index();

assert(count($tickets) === 2);

$ticket = $controller->show(1);
assert($ticket instanceof Ticket);
assert($ticket->getTitle() === "PC en panne");

assert($controller->show(99) === null);

$nouveau = $controller->create(
    3, 
    "Installer un logiciel", 
    "Installer VS Code", 
    "basse", 
    $client
);

assert($nouveau instanceof Ticket);
assert($nouveau->getStatus() === "ouvert");
assert(count($controller->index()) === 3);

$ferme = $controller->close(3);
assert($ferme->getStatus() === "closed");

assert($controller->close(3) === null);                                 
assert($controller->create(4, "", "Une description", "basse", $client) === null); 
assert($controller->close(99) === null);                                

echo "Tous les tests du contrôleur sont passés" . "\n";