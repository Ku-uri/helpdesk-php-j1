<?php

namespace App\Entities;

use App\Contract\NotifiableInterface;
use InvalidArgumentException;

class Ticket implements NotifiableInterface {
    public const PRIORITIES = ['basse', 'normale', 'haute', 'critique'];
    public const STATUSES = ['ouvert', 'en_cours', 'ferme'];

    private ?int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;
    private User $creator;
    private ?string $createdAt;
    private ?User $assignedTechnician = null;
    private array $comments = [];

    public function __construct(
        ?int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        User $creator,
        ?string $createdAt = null
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->priority = $priority;
        $this->status = $status;
        $this->creator = $creator;
        $this->createdAt = $createdAt;
    }

    public function getNotificationMessage(): string {
        return "Ticket #" . $this->id . " - " . $this->title . " (statut: " . $this->status . ")";
    }

    public function addComment(Comment $comment): void {
        $this->comments[] = $comment;
    }

    public function getComments(): array {
        return $this->comments;
    }

    public function assignTo(User $technician): void {
        $this->assignedTechnician = $technician;
    }

    public function getAssignedTechnician(): ?User {
        return $this->assignedTechnician;
    }

    public function unassign(): void {
        $this->assignedTechnician = null;
    }

    public function getCreator(): User {
        return $this->creator;
    }

    public function getTicket(): string {
        return $this->title . "\n" . $this->description . "\n" . $this->priority . "\n" . $this->status . "\n";
    }

    public function display(): void {
        echo "id = $this->id\n" .
             "title = $this->title\n" .
             "description = $this->description\n" .
             "priority = $this->priority\n" .
             "status = $this->status\n";
    }

    public function changeTitle(string $newTitle): void {
        if (trim($newTitle) === '') {
            throw new InvalidArgumentException('Le titre ne peut pas être vide.');
        }

        $this->title = $newTitle;
    }

    public function changeDescription(string $newDescription): void {
        if (trim($newDescription) === '') {
            throw new InvalidArgumentException('La description ne peut pas être vide.');
        }

        $this->description = $newDescription;
    }

    public function changePriority(string $priority): void {
        if (!in_array($priority, self::PRIORITIES, true)) {
            throw new InvalidArgumentException('Priorité invalide.');
        }

        $this->priority = $priority;
    }

    public function changeStatus(string $status): void {
        if (!in_array($status, self::STATUSES, true)) {
            throw new InvalidArgumentException('Statut invalide.');
        }

        $this->status = $status;
    }

    public function close(): void {
        $this->status = 'ferme';
    }

    public function setId(int $id): void {
        $this->id = $id;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getTitle(): string {
        return $this->title;
    }

    public function getDescription(): string {
        return $this->description;
    }

    public function getPriority(): string {
        return $this->priority;
    }

    public function getStatus(): string {
        return $this->status;
    }

    public function getCreatedAt(): ?string {
        return $this->createdAt;
    }
}
