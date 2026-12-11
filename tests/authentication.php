<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Repositories\UserRepository;
use App\Services\AuthService;

$users = new UserRepository();
$auth = new AuthService($users);
$password = 'MotDePasseTest123!';

$email = 'auth-' . uniqid() . '@helpdesk.local';
$userId = $users->create('Test', 'Auth', $email, password_hash($password, PASSWORD_DEFAULT), 'client');

$row = $users->findByEmail($email);
assert($row['password'] !== $password);
assert(password_verify($password, $row['password']));
echo "1. Le mot de passe est stocké haché : " . substr($row['password'], 0, 20) . "..." . "\n";

$user = $auth->authenticate($email, $password);
assert($user !== null);
assert($user['email'] === $email);
assert(!isset($user['password']));
echo "2. Connexion avec un e-mail et un mot de passe valides : réussie" . "\n";

assert($auth->authenticate('inconnu@helpdesk.local', $password) === null);
echo "3. Connexion avec un e-mail inconnu : refusée" . "\n";

assert($auth->authenticate($email, 'mauvais_mot_de_passe') === null);
echo "4. Connexion avec un mauvais mot de passe : refusée" . "\n";

$users->delete($userId);

echo "Tous les tests d'authentification sont passés" . "\n";
