<?php

namespace App\Services;

use App\Entities\Ticket;
use App\Entities\User;
use App\Exceptions\AccessDeniedException;
use App\Exceptions\TicketNotFoundException;
use App\Repositories\TicketRepositoryInterface;
use InvalidArgumentException;

class TicketService {
    private const STAFF_ROLES = ['technicien', 'admin'];

    public function __construct(
        private TicketRepositoryInterface $repository
    ) {
    }

    public function createTicket(string $title, string $description, string $priority, User $creator): Ticket {
        $title = trim($title);
        $description = trim($description);

        if ($title === '') {
            throw new InvalidArgumentException("Le titre du ticket ne peut pas être vide.");
        }

        if (mb_strlen($description) < 10) {
            throw new InvalidArgumentException("La description doit contenir au moins 10 caractères.");
        }

        if (!in_array($priority, Ticket::PRIORITIES, true)) {
            throw new InvalidArgumentException("Priorité invalide.");
        }

        $ticket = new Ticket(null, $title, $description, $priority, 'ouvert', $creator);
        $this->repository->create($ticket);

        return $ticket;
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

    public function getTicketsByUser(int $userId): array {
        return $this->repository->findByUserId($userId);
    }

    public function getVisibleTickets(array $currentUser): array {
        if ($this->canManageStatus($currentUser)) {
            return $this->getAllTickets();
        }

        return $this->getTicketsByUser((int) $currentUser['id']);
    }

    public function getTicketForUser(int $id, array $currentUser): Ticket {
        $ticket = $this->getTicket($id);

        if (!$this->canManageStatus($currentUser) && $ticket->getCreator()->getId() !== (int) $currentUser['id']) {
            throw new AccessDeniedException("Vous n'avez pas accès à ce ticket.");
        }

        return $ticket;
    }

    public function canManageStatus(array $currentUser): bool {
        return in_array($currentUser['role'] ?? '', self::STAFF_ROLES, true);
    }

    public function changeStatus(int $id, string $status, ?array $currentUser = null): Ticket {
        $this->checkCanManageStatus($currentUser);

        if (!in_array($status, Ticket::STATUSES, true)) {
            throw new InvalidArgumentException("Statut invalide.");
        }

        $ticket = $this->getTicket($id);
        $ticket->changeStatus($status);
        $this->repository->update($ticket);

        return $ticket;
    }

    public function closeTicket(int $id, ?array $currentUser = null): Ticket {
        $this->checkCanManageStatus($currentUser);

        $ticket = $this->getTicket($id);

        if ($ticket->getStatus() === 'ferme') {
            throw new InvalidArgumentException("Le ticket #" . $id . " est déjà fermé.");
        }

        $ticket->close();
        $this->repository->update($ticket);

        return $ticket;
    }

    public function deleteTicket(int $id): void {
        if (!$this->repository->delete($id)) {
            throw new TicketNotFoundException("Impossible de supprimer : le ticket #" . $id . " n'existe pas.");
        }
    }

    private function checkCanManageStatus(?array $currentUser): void {
        if ($currentUser !== null && !$this->canManageStatus($currentUser)) {
            throw new AccessDeniedException("Seuls les techniciens et les administrateurs peuvent modifier le statut d'un ticket.");
        }
    }
}
