<?php

namespace App\Services;

use App\Entities\Ticket;
use App\Entities\User;
use App\Repositories\TicketRepositoryInterface;
use App\Exceptions\TicketNotFoundException;
use InvalidArgumentException;

class TicketService {
    public function __construct(
        private TicketRepositoryInterface $repository
    ) {
    }

    public function createTicket(int $id, string $title, string $description, string $priority, User $creator): Ticket {
        if (trim($title) === '') {
            throw new InvalidArgumentException("Le titre du ticket ne peut pas être vide.");
        }

        if (trim($description) === '') {
            throw new InvalidArgumentException("La description du ticket doit être renseignée.");
        }

        $ticket = new Ticket($id, $title, $description, $priority, "ouvert", $creator);

        return $this->repository->save($ticket);
    }

    public function getTicket(int $id): Ticket {
        $ticket = $this->repository->findById($id);

        if ($ticket === null) {
            throw new TicketNotFoundException("Le ticket #" . $id . " n'existe pas.");
        }

        return $ticket;
    }

    public function getAllTickets(): array {
        return $this->repository->findAll();
    }

    public function closeTicket(int $id): Ticket {
        $ticket = $this->getTicket($id);

        if ($ticket->getStatus() === "closed") {
            throw new InvalidArgumentException("Le ticket #" . $id . " est déjà fermé.");
        }

        $ticket->close();

        return $this->repository->save($ticket);
    }

    public function deleteTicket(int $id): void {
        $deleted = $this->repository->delete($id);

        if (!$deleted) {
            throw new TicketNotFoundException("Impossible de supprimer : le ticket #" . $id . " n'existe pas.");
        }
    }
}