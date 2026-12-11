<?php

require __DIR__ . '/../config/bootstrap.php';

use App\Controllers\TicketController;
use App\Factories\UserFactory;
use App\Http\Flash;
use App\Http\Request;
use App\Repositories\TicketRepository;
use App\Security\Auth;
use App\Security\Csrf;
use App\Services\TicketService;

$currentUser = Auth::requireLogin();
Request::requirePost();
Csrf::check();

$controller = new TicketController(new TicketService(new TicketRepository()));

$ticket = $controller->create(
    Request::post('title'),
    Request::post('description'),
    Request::post('priority'),
    UserFactory::fromSession($currentUser)
);

if ($ticket === null) {
    Flash::add('danger', $controller->getError());
    Request::redirect('/index.php');
}

Flash::add('success', 'Le ticket a bien été créé.');
Request::redirect('/ticket.php?id=' . $ticket->getId());
