<?php

namespace App\Services;

use App\Entities\Ticket;
use App\Entities\User;
use App\Exceptions\AccessDeniedException;
use App\Exceptions\TicketNotFoundException;
use App\Exceptions\ValidationException;
use App\Repositories\TicketRepositoryInterface;
use InvalidArgumentException;

class TicketService {
    public const TITLE_MAX_LENGTH = 180;
    public const DESCRIPTION_MIN_LENGTH = 10;
    private const STAFF_ROLES = ['technicien', 'admin'];

    public function __construct(
        private TicketRepositoryInterface $repository
    ) {
    }

    public function createTicket(string $title, string $description, string $priority, User $creator): Ticket {
        $title = trim($title);
        $description = trim($description);
        $errors = [];

        if ($title === '') {
            $errors['title'] = "Le titre du ticket ne peut pas être vide.";
        } elseif (mb_strlen($title) > self::TITLE_MAX_LENGTH) {
            $errors['title'] = "Le titre ne doit pas dépasser " . self::TITLE_MAX_LENGTH . " caractères.";
        }

        if (mb_strlen($description) < self::DESCRIPTION_MIN_LENGTH) {
            $errors['description'] = "La description doit contenir au moins " . self::DESCRIPTION_MIN_LENGTH . " caractères.";
        }

        if (!in_array($priority, Ticket::PRIORITIES, true)) {
            $errors['priority'] = "Priorité invalide.";
        }

        if ($errors !== []) {
            throw new ValidationException($errors);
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
            throw new ValidationException(['status' => "Statut invalide."]);
        }

        $ticket = $this->getTicket($id);
        $ticket->changeStatus($status);
        $this->save($ticket);

        return $ticket;
    }

    public function closeTicket(int $id, ?array $currentUser = null): Ticket {
        $this->checkCanManageStatus($currentUser);

        $ticket = $this->getTicket($id);

        if ($ticket->getStatus() === 'ferme') {
            throw new InvalidArgumentException("Le ticket #" . $id . " est déjà fermé.");
        }

        $ticket->close();
        $this->save($ticket);

        return $ticket;
    }

    public function deleteTicket(int $id): void {
        if (!$this->repository->delete($id)) {
            throw new TicketNotFoundException("Impossible de supprimer : le ticket #" . $id . " n'existe pas.");
        }
    }

    private function save(Ticket $ticket): void {
        if (!$this->repository->update($ticket)) {
            throw new TicketNotFoundException("Le ticket #" . $ticket->getId() . " n'existe plus, la modification n'a pas été enregistrée.");
        }
    }

    private function checkCanManageStatus(?array $currentUser): void {
        if ($currentUser !== null && !$this->canManageStatus($currentUser)) {
            throw new AccessDeniedException("Seuls les techniciens et les administrateurs peuvent modifier le statut d'un ticket.");
        }
    }
}
