<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Entities\Ticket;
use App\Repositories\TicketRepository;
use App\Repositories\UserRepository;

$users = new UserRepository();
$tickets = new TicketRepository();
$password = 'MotDePasseTest123!';

$accounts = [
    ['Noah', 'Ruffin', 'noah@helpdesk.local', 'client'],
    ['Alice', 'Martin', 'alice@helpdesk.local', 'client'],
    ['Benoit', 'Denis', 'benoit@helpdesk.local', 'technicien'],
    ['Admin', 'Helpdesk', 'admin@helpdesk.local', 'admin'],
];

foreach ($accounts as [$firstName, $lastName, $email, $role]) {
    if ($users->findByEmail($email) !== null) {
        echo "Utilisateur déjà présent : $email" . "\n";
        continue;
    }

    $users->create($firstName, $lastName, $email, password_hash($password, PASSWORD_DEFAULT), $role);
    echo "Utilisateur créé : $email ($role)" . "\n";
}

if ($tickets->findAll() === []) {
    $noah = $users->findById((int) $users->findByEmail('noah@helpdesk.local')['id']);
    $alice = $users->findById((int) $users->findByEmail('alice@helpdesk.local')['id']);

    $tickets->create(new Ticket(null, 'Écran noir au démarrage', "L'écran reste noir quand j'allume le PC", 'haute', 'ouvert', $noah));
    $tickets->create(new Ticket(null, 'Problème de messagerie', 'Je ne reçois plus mes mails depuis ce matin', 'normale', 'ouvert', $alice));

    echo "2 tickets de démonstration créés" . "\n";
}

echo "Mot de passe des comptes de test : $password" . "\n";
