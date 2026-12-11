<?php

require __DIR__ . '/../config/bootstrap.php';

use App\Controllers\TicketController;
use App\Entities\Ticket;
use App\Http\Flash;
use App\Http\Request;
use App\Repositories\TicketRepository;
use App\Security\Auth;
use App\Security\Csrf;
use App\Services\TicketService;

$currentUser = Auth::requireLogin();

$controller = new TicketController(new TicketService(new TicketRepository()));
$id = Request::queryInt('id');
$ticket = null;
$error = null;

if ($id === null) {
    http_response_code(400);
    $error = 'Identifiant de ticket invalide.';
} else {
    $ticket = $controller->show($id, $currentUser);

    if ($ticket === null) {
        http_response_code($controller->getErrorStatus());
        $error = $controller->getError();
    }
}

$canChangeStatus = $controller->canChangeStatus($currentUser);
$statuses = Ticket::STATUSES;
$csrfToken = Csrf::token();
$flashes = Flash::pull();
$pageTitle = $ticket !== null ? 'Ticket #' . $ticket->getId() : 'Ticket';

require __DIR__ . '/../templates/tickets/show.php';
