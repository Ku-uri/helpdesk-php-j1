<?php

namespace App\Repositories;

use App\Entities\Ticket;

interface TicketRepositoryInterface {
    public function findAll(): array;

    public function findById(int $id): ?Ticket;

    public function findByUserId(int $userId): array;

    public function create(Ticket $ticket): int;

    public function update(Ticket $ticket): bool;

    public function delete(int $id): bool;
}
