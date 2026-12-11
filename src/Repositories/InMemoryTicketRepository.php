<?php

namespace App\Repositories;

use App\Entities\Ticket;

class InMemoryTicketRepository implements TicketRepositoryInterface {
    private array $tickets = [];
    private int $nextId = 1;

    public function findAll(): array {
        return array_values($this->tickets);
    }

    public function findById(int $id): ?Ticket {
        return $this->tickets[$id] ?? null;
    }

    public function findByUserId(int $userId): array {
        return array_values(array_filter(
            $this->tickets,
            fn (Ticket $ticket): bool => $ticket->getCreator()->getId() === $userId
        ));
    }

    public function create(Ticket $ticket): int {
        $id = $ticket->getId() ?? $this->nextId;
        $ticket->setId($id);
        $this->tickets[$id] = $ticket;
        $this->nextId = max($this->nextId, $id + 1);

        return $id;
    }

    public function update(Ticket $ticket): bool {
        $id = $ticket->getId();

        if ($id === null || !isset($this->tickets[$id])) {
            return false;
        }

        $this->tickets[$id] = $ticket;

        return true;
    }

    public function delete(int $id): bool {
        if (!isset($this->tickets[$id])) {
            return false;
        }

        unset($this->tickets[$id]);

        return true;
    }
}
