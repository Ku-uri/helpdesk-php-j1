<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
use App\Exceptions\TicketNotFoundException;

$service = new TicketService(new InMemoryTicketRepository());
$client = new Client(
    1, 
    "Noah", 
    "Ruffin", 
    "noah@mail.com"
);

$ticket = $service->createTicket(
    1, 
    "PC en panne", 
    "Le PC ne s'allume pas", 
    "haute", 
    $client
);
assert($ticket->getStatus() === "ouvert");

assert($service->getTicket(1) === $ticket);
assert(count($service->getAllTickets()) === 1);

$service->closeTicket(1);
assert($service->getTicket(1)->getStatus() === "closed");

$service->deleteTicket(1);
assert(count($service->getAllTickets()) === 0);

try {
    $service->getTicket(99);
    echo "ERREUR : le ticket 99 n'aurait pas dû être trouvé" . "\n";
} catch (TicketNotFoundException $exception) {
    echo "OK : " . $exception->getMessage() . "\n";
}

echo "Tous les tests du service sont passés" . "\n";
