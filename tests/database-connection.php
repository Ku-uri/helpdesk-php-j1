<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Database\Database;

ini_set('error_log', sys_get_temp_dir() . '/helpdesk-tests.log');

$pdo1 = Database::getConnection();
$pdo2 = Database::getConnection();

assert($pdo1 instanceof PDO);
assert($pdo1 === $pdo2);
echo "1. Connexion MySQL réussie et réutilisée" . "\n";

$originalName = getenv('DB_NAME');
$originalUser = getenv('DB_USER');
$originalPassword = getenv('DB_PASSWORD');

$cases = [
    'Nom de base incorrect' => ['DB_NAME=base_inexistante', "DB_PASSWORD=$originalPassword"],
    'Mot de passe incorrect' => ["DB_NAME=$originalName", 'DB_PASSWORD=mauvais_mot_de_passe'],
];

$number = 2;

foreach ($cases as $label => $variables) {
    foreach ($variables as $variable) {
        putenv($variable);
    }

    Database::disconnect();

    try {
        Database::getConnection();
        echo "$number. ERREUR : la connexion aurait dû échouer ($label)" . "\n";
    } catch (RuntimeException $exception) {
        $message = $exception->getMessage();

        assert(!str_contains($message, (string) $originalUser));
        assert(!str_contains($message, 'mauvais_mot_de_passe'));
        assert($originalPassword === '' || !str_contains($message, $originalPassword));

        echo "$number. $label : message affiché = \"$message\"" . "\n";
    }

    $number++;
}

putenv("DB_NAME=$originalName");
putenv("DB_PASSWORD=$originalPassword");
Database::disconnect();

assert(Database::getConnection() instanceof PDO);
echo "$number. Aucun identifiant n'apparaît dans les messages d'erreur" . "\n";

echo "Tous les tests de connexion sont passés" . "\n";
