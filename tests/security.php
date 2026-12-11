<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Exceptions\AccessDeniedException;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;
use App\Security\Csrf;
use App\Security\Html;
use App\Services\TicketService;

$users = new UserRepository();
$repository = new TicketRepository();
$service = new TicketService($repository);
$hash = password_hash('MotDePasseTest123!', PASSWORD_DEFAULT);

$ownerId = $users->create('Client', 'Proprietaire', 'owner-' . uniqid() . '@helpdesk.local', $hash, 'client');
$otherId = $users->create('Client', 'Autre', 'other-' . uniqid() . '@helpdesk.local', $hash, 'client');
$technicianId = $users->create('Tech', 'Test', 'tech-' . uniqid() . '@helpdesk.local', $hash, 'technicien');
$owner = $users->findById($ownerId);

$apostrophe = $service->createTicket("L'écran ne s'allume pas", "Rien ne s'affiche à l'écran", 'normale', $owner);
assert($repository->findById($apostrophe->getId())->getTitle() === "L'écran ne s'allume pas");
echo "1. Titre avec apostrophe enregistré correctement" . "\n";

$injection = "'; DROP TABLE tickets; --";
$injected = $service->createTicket($injection, 'Tentative d\'injection SQL', 'normale', $owner);
assert($repository->findById($injected->getId())->getTitle() === $injection);
assert(is_array($repository->findAll()));
assert($users->findByEmail("' OR '1'='1") === null);
echo "2. Injection SQL stockée comme simple texte, la table existe toujours" . "\n";

$_SESSION = ['csrf_token' => 'jeton-valide'];
assert(Csrf::isValid(null) === false);
echo "3. Formulaire sans jeton CSRF : refusé" . "\n";

assert(Csrf::isValid('jeton-incorrect') === false);
assert(Csrf::isValid('jeton-valide') === true);
echo "4. Formulaire avec un jeton incorrect : refusé" . "\n";

$escaped = Html::escape('<script>alert("XSS")</script>');
assert($escaped === '&lt;script&gt;alert(&quot;XSS&quot;)&lt;/script&gt;');
echo "5. Titre avec balises HTML échappé : $escaped" . "\n";

$other = ['id' => $otherId, 'role' => 'client'];

try {
    $service->getTicketForUser($apostrophe->getId(), $other);
    echo "6. ERREUR : l'accès aurait dû être refusé" . "\n";
    assert(false);
} catch (AccessDeniedException $exception) {
    echo "6. Accès au ticket d'un autre utilisateur : " . $exception->getMessage() . "\n";
}

try {
    $service->changeStatus($apostrophe->getId(), 'ferme', $other);
    echo "7. ERREUR : la modification aurait dû être refusée" . "\n";
    assert(false);
} catch (AccessDeniedException $exception) {
    echo "7. Modification du statut par un client : " . $exception->getMessage() . "\n";
}

$technician = ['id' => $technicianId, 'role' => 'technicien'];
assert($service->getTicketForUser($apostrophe->getId(), $technician)->getId() === $apostrophe->getId());
echo "8. Un technicien peut consulter le ticket" . "\n";

try {
    $service->changeStatus($apostrophe->getId(), 'supprime', $technician);
    echo "9. ERREUR : un statut non prévu aurait dû être refusé" . "\n";
    assert(false);
} catch (InvalidArgumentException $exception) {
    assert($repository->findById($apostrophe->getId())->getStatus() === 'ouvert');
    echo "9. Statut non prévu refusé : " . $exception->getMessage() . "\n";
}

$service->deleteTicket($apostrophe->getId());
$service->deleteTicket($injected->getId());
$users->delete($ownerId);
$users->delete($otherId);
$users->delete($technicianId);

echo "Tous les tests de sécurité sont passés" . "\n";
