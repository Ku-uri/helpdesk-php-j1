<?php

require __DIR__ . '/../config/bootstrap.php';

use App\Controllers\TicketController;
use App\Entities\Ticket;
use App\Http\Flash;
use App\Repositories\TicketRepository;
use App\Security\Auth;
use App\Security\Csrf;
use App\Services\TicketService;

$currentUser = Auth::requireLogin();

$controller = new TicketController(new TicketService(new TicketRepository()));
$tickets = $controller->index($currentUser);
$isStaff = $controller->canChangeStatus($currentUser);

$form = Flash::pullForm();
$errors = $form['errors'];
$old = $form['old'];

$priorities = Ticket::PRIORITIES;
$titleMaxLength = TicketService::TITLE_MAX_LENGTH;
$descriptionMinLength = TicketService::DESCRIPTION_MIN_LENGTH;
$csrfToken = Csrf::token();
$flashes = Flash::pull();
$pageTitle = $isStaff ? 'Tous les tickets' : 'Mes tickets';

require __DIR__ . '/../templates/tickets/list.php';
