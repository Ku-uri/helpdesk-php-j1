<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Ticket;
use App\Repositories\InMemoryTicketRepository;

$repository = new InMemoryTicketRepository();
$client = new Client(
    1, 
    "Martin", 
    "Alice", 
    "martin@mail.com"
);


$ticket1 = new Ticket(
    1, 
    "Ordinateur ne démarre plus", 
    "Le PC ne s'allume pas", 
    "haute", 
    "ouvert", 
    $client
);

$repository->create($ticket1);

assert($repository->findById(1) === $ticket1);

$ticket2 = new Ticket(
    2, 
    "Problème de connexion réseau", 
    "Le wifi ne marche pas", 
    "haute", 
    "ouvert", 
    $client
);

$ticket3 = new Ticket(
    3, 
    "Installation d'un logiciel", 
    "Installer VS Code", 
    "basse", 
    "en cours", 
    $client
);

$repository->create($ticket2);
$repository->create($ticket3);

assert(count($repository->findAll()) === 3);

assert($repository->findById(99) === null);

assert($repository->delete(2) === true);

assert($repository->findById(2) === null);
assert(count($repository->findAll()) === 2);

assert($repository->delete(99) === false);

echo "Tous les tests du repository sont passés" . "\n";