<?php

require __DIR__ . '/../../vendor/autoload.php';

use App\Controllers\TicketController;
use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

$controller = new TicketController(new TicketService(new InMemoryTicketRepository()));

function afficherListe(array $tickets): void {
    foreach ($tickets as $ticket) {
        echo "#" . $ticket->getId() . " - " . $ticket->getTitle() . " (" . $ticket->getStatus() . ")" . "\n";
    }
}

$client = new Client(1, "Noah", "Ruffin", "noah@mail.com");
echo "1. Demandeur créé : " . $client->getFullName() . "\n\n";

$controller->create("Écran noir au démarrage", "L'écran reste noir quand j'allume le PC", "haute", $client);
echo "2. Premier ticket créé" . "\n";

$controller->create("Problème de messagerie", "Je ne reçois plus mes mails", "normale", $client);
echo "3. Deuxième ticket créé" . "\n\n";

echo "4. Liste des tickets :" . "\n";
afficherListe($controller->index());
echo "\n";

echo "5. Détail du premier ticket :" . "\n";
$controller->show(1)->display();
echo "\n";

$controller->close(1);
echo "6. Premier ticket fermé" . "\n\n";

echo "7. Liste des tickets :" . "\n";
afficherListe($controller->index());
echo "\n";

echo "8. Statut du premier ticket : " . $controller->show(1)->getStatus() . "\n\n";

echo "9. Nouvelle tentative de fermeture du premier ticket..." . "\n";

if ($controller->close(1) === null) {
    echo $controller->getError() . "\n";
    echo "10. Le service a bien refusé l'opération" . "\n";
}
