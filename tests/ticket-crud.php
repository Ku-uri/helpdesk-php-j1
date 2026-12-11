<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Entities\Ticket;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;

$users = new UserRepository();
$tickets = new TicketRepository();

$email = 'crud-' . uniqid() . '@helpdesk.local';
$userId = $users->create('Test', 'Crud', $email, password_hash('MotDePasseTest123!', PASSWORD_DEFAULT), 'client');
$user = $users->findById($userId);
assert($user !== null);
echo "1. Utilisateur de test créé (#$userId)" . "\n";

$ticket = new Ticket(null, 'Ordinateur lent', 'Le PC met dix minutes à démarrer', 'normale', 'ouvert', $user);
$ticketId = $tickets->create($ticket);
assert($ticketId > 0);
assert($ticket->getId() === $ticketId);
echo "2. Ticket créé (#$ticketId)" . "\n";

$ids = array_map(fn (Ticket $item): ?int => $item->getId(), $tickets->findByUserId($userId));
assert(in_array($ticketId, $ids, true));
echo "3. Le ticket existe dans MySQL" . "\n";

$found = $tickets->findById($ticketId);
assert($found instanceof Ticket);
assert($found->getTitle() === 'Ordinateur lent');
assert($found->getCreator()->getId() === $userId);
echo "4. Ticket récupéré par son identifiant : " . $found->getTitle() . "\n";

$found->changeTitle('Ordinateur très lent');
$found->changePriority('haute');
assert($tickets->update($found) === true);
echo "5. Titre et priorité modifiés" . "\n";

$updated = $tickets->findById($ticketId);
assert($updated->getTitle() === 'Ordinateur très lent');
assert($updated->getPriority() === 'haute');
echo "6. Modifications enregistrées : " . $updated->getTitle() . " (" . $updated->getPriority() . ")" . "\n";

assert($tickets->delete($ticketId) === true);
echo "7. Ticket supprimé" . "\n";

assert($tickets->findById($ticketId) === null);
echo "8. Le ticket n'est plus présent" . "\n";

assert($tickets->findById(999999) === null);
assert($tickets->delete(999999) === false);
echo "9. Identifiant inexistant : aucun ticket trouvé" . "\n";

$users->delete($userId);

echo "Tous les tests CRUD sont passés" . "\n";
