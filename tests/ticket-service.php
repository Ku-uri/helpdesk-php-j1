<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Exceptions\ValidationException;
use App\Services\TicketService;

$users = new UserRepository();
$repository = new TicketRepository();
$service = new TicketService($repository);

$email = 'service-' . uniqid() . '@helpdesk.local';
$userId = $users->create('Test', 'Service', $email, password_hash('MotDePasseTest123!', PASSWORD_DEFAULT), 'client');
$user = $users->findById($userId);

$ticket = $service->createTicket('Imprimante bloquée', 'Le bac papier reste coincé', 'haute', $user);
assert($ticket->getStatus() === 'ouvert');
echo "1. Création avec un titre valide : ticket #" . $ticket->getId() . " (statut " . $ticket->getStatus() . ")" . "\n";

$invalidCases = [
    'titre vide' => ['', 'Une description suffisante', 'normale'],
    'description trop courte' => ['Écran cassé', 'Court', 'normale'],
    'priorité inconnue' => ['Écran cassé', 'Une description suffisante', 'urgentissime'],
    'titre de plus de 180 caractères' => [str_repeat('A', 200), 'Une description suffisante', 'normale'],
];

$number = 2;

foreach ($invalidCases as $label => [$title, $description, $priority]) {
    try {
        $service->createTicket($title, $description, $priority, $user);
        echo "$number. ERREUR : la création aurait dû être refusée ($label)" . "\n";
        assert(false);
    } catch (InvalidArgumentException $exception) {
        echo "$number. Création refusée ($label) : " . $exception->getMessage() . "\n";
    }

    $number++;
}

assert(count($repository->findByUserId($userId)) === 1);
echo "$number. Aucun ticket invalide n'a été enregistré" . "\n";
$number++;

try {
    $service->createTicket('', 'Court', 'inconnue', $user);
    assert(false);
} catch (ValidationException $exception) {
    assert(array_keys($exception->getErrors()) === ['title', 'description', 'priority']);
    echo "$number. Plusieurs erreurs détectées en même temps : " . implode(', ', array_keys($exception->getErrors())) . "\n";
}
$number++;

assert($repository->findById($ticket->getId()) !== null);
echo "$number. Le ticket valide est bien présent en base" . "\n";

$service->changeStatus($ticket->getId(), 'en_cours');
assert($repository->findById($ticket->getId())->getStatus() === 'en_cours');
echo ($number + 1) . ". Statut modifié et enregistré : en_cours" . "\n";

$service->deleteTicket($ticket->getId());
$users->delete($userId);

echo "Tous les tests du service sont passés" . "\n";
