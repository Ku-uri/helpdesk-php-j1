<?php

namespace App\Controllers;

use App\Entities\Ticket;
use App\Entities\User;
use App\Exceptions\AccessDeniedException;
use App\Exceptions\TicketNotFoundException;
use App\Services\TicketService;
use InvalidArgumentException;

class TicketController {
    private ?string $error = null;

    public function __construct(
        private TicketService $ticketService
    ) {
    }

    public function getError(): ?string {
        return $this->error;
    }

    public function index(?array $currentUser = null): array {
        if ($currentUser === null) {
            return $this->ticketService->getAllTickets();
        }

        return $this->ticketService->getVisibleTickets($currentUser);
    }

    public function show(int $id, ?array $currentUser = null): ?Ticket {
        $this->error = null;

        try {
            if ($currentUser === null) {
                return $this->ticketService->getTicket($id);
            }

            return $this->ticketService->getTicketForUser($id, $currentUser);
        } catch (TicketNotFoundException | AccessDeniedException $exception) {
            $this->error = $exception->getMessage();
            return null;
        }
    }

    public function create(string $title, string $description, string $priority, User $creator): ?Ticket {
        $this->error = null;

        try {
            return $this->ticketService->createTicket($title, $description, $priority, $creator);
        } catch (InvalidArgumentException $exception) {
            $this->error = $exception->getMessage();
            return null;
        }
    }

    public function changeStatus(int $id, string $status, ?array $currentUser = null): ?Ticket {
        $this->error = null;

        try {
            return $this->ticketService->changeStatus($id, $status, $currentUser);
        } catch (TicketNotFoundException | AccessDeniedException | InvalidArgumentException $exception) {
            $this->error = $exception->getMessage();
            return null;
        }
    }

    public function close(int $id, ?array $currentUser = null): ?Ticket {
        $this->error = null;

        try {
            return $this->ticketService->closeTicket($id, $currentUser);
        } catch (TicketNotFoundException | AccessDeniedException | InvalidArgumentException $exception) {
            $this->error = $exception->getMessage();
            return null;
        }
    }

    public function canChangeStatus(array $currentUser): bool {
        return $this->ticketService->canManageStatus($currentUser);
    }
}
