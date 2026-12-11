<?php

require __DIR__ . '/../config/bootstrap.php';

use App\Controllers\TicketController;
use App\Http\Flash;
use App\Http\Request;
use App\Repositories\TicketRepository;
use App\Security\Auth;
use App\Security\Csrf;
use App\Services\TicketService;

$currentUser = Auth::requireLogin();
Request::requirePost();
Csrf::check();

$id = Request::postInt('id');

if ($id === null) {
    Flash::add('danger', 'Identifiant de ticket invalide.');
    Request::redirect('/index.php');
}

$controller = new TicketController(new TicketService(new TicketRepository()));
$ticket = $controller->changeStatus($id, Request::post('status'), $currentUser);

if ($ticket === null) {
    Flash::add('danger', $controller->getError());
} else {
    Flash::add('success', 'Le statut du ticket a été mis à jour.');
}

Request::redirect('/ticket.php?id=' . $id);
