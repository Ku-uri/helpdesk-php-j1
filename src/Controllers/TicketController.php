<?php

namespace App\Controllers;

use App\Entities\Ticket;
use App\Entities\User;
use App\Services\TicketService;
use App\Exceptions\TicketNotFoundException;
use InvalidArgumentException;

class TicketController {
    public function __construct(
        private TicketService $ticketService
    ) {
    }

    public function index(): array {
        return $this->ticketService->getAllTickets();
    }

    public function show(int $id): ?Ticket {
        try {
            return $this->ticketService->getTicket($id);
        } catch (TicketNotFoundException $exception) {
            echo $exception->getMessage() . "\n";
            return null;
        }
    }

    public function create(int $id, string $title, string $description, string $priority, User $creator): ?Ticket {
        try {
            return $this->ticketService->createTicket($id, $title, $description, $priority, $creator);
        } catch (InvalidArgumentException $exception) {
            echo $exception->getMessage() . "\n";
            return null;
        }
    }

    public function close(int $id): ?Ticket {
        try {
            return $this->ticketService->closeTicket($id);
        } catch (TicketNotFoundException $exception) {
            echo $exception->getMessage() . "\n";
            return null;
        } catch (InvalidArgumentException $exception) {
            echo $exception->getMessage() . "\n";
            return null;
        }
    }
}
