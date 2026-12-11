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

$title = Request::post('title');
$description = Request::post('description');
$priority = Request::post('priority');

$controller = new TicketController(new TicketService(new TicketRepository()));
$ticket = $controller->create($title, $description, $priority, UserFactory::fromSession($currentUser));

if ($ticket === null) {
    $errors = $controller->getErrors() ?: ['form' => $controller->getError()];
    Flash::keepForm($errors, ['title' => $title, 'description' => $description, 'priority' => $priority]);
    Flash::add('danger', 'Le ticket n\'a pas été créé. Corrigez les champs signalés.');
    Request::redirect('/index.php');
}

Flash::add('success', 'Le ticket #' . $ticket->getId() . ' a bien été créé.');
Request::redirect('/ticket.php?id=' . $ticket->getId());
