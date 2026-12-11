<?php

namespace App\Controllers;

use App\Entities\Ticket;
use App\Entities\User;
use App\Exceptions\AccessDeniedException;
use App\Exceptions\TicketNotFoundException;
use App\Exceptions\ValidationException;
use App\Services\TicketService;
use InvalidArgumentException;
use Throwable;

class TicketController {
    private ?string $error = null;
    private array $errors = [];
    private int $errorStatus = 200;

    public function __construct(
        private TicketService $ticketService
    ) {
    }

    public function getError(): ?string {
        return $this->error;
    }

    public function getErrors(): array {
        return $this->errors;
    }

    public function getErrorStatus(): int {
        return $this->errorStatus;
    }

    public function index(?array $currentUser = null): array {
        if ($currentUser === null) {
            return $this->ticketService->getAllTickets();
        }

        return $this->ticketService->getVisibleTickets($currentUser);
    }

    public function show(int $id, ?array $currentUser = null): ?Ticket {
        $this->reset();

        try {
            if ($currentUser === null) {
                return $this->ticketService->getTicket($id);
            }

            return $this->ticketService->getTicketForUser($id, $currentUser);
        } catch (TicketNotFoundException | AccessDeniedException $exception) {
            $this->fail($exception);
            return null;
        }
    }

    public function create(string $title, string $description, string $priority, User $creator): ?Ticket {
        $this->reset();

        try {
            return $this->ticketService->createTicket($title, $description, $priority, $creator);
        } catch (InvalidArgumentException $exception) {
            $this->fail($exception);
            return null;
        }
    }

    public function changeStatus(int $id, string $status, ?array $currentUser = null): ?Ticket {
        $this->reset();

        try {
            return $this->ticketService->changeStatus($id, $status, $currentUser);
        } catch (TicketNotFoundException | AccessDeniedException | InvalidArgumentException $exception) {
            $this->fail($exception);
            return null;
        }
    }

    public function close(int $id, ?array $currentUser = null): ?Ticket {
        $this->reset();

        try {
            return $this->ticketService->closeTicket($id, $currentUser);
        } catch (TicketNotFoundException | AccessDeniedException | InvalidArgumentException $exception) {
            $this->fail($exception);
            return null;
        }
    }

    public function canChangeStatus(array $currentUser): bool {
        return $this->ticketService->canManageStatus($currentUser);
    }

    private function reset(): void {
        $this->error = null;
        $this->errors = [];
        $this->errorStatus = 200;
    }

    private function fail(Throwable $exception): void {
        $this->error = $exception->getMessage();
        $this->errors = $exception instanceof ValidationException ? $exception->getErrors() : [];
        $this->errorStatus = match (true) {
            $exception instanceof AccessDeniedException => 403,
            $exception instanceof TicketNotFoundException => 404,
            default => 422,
        };
    }
}
