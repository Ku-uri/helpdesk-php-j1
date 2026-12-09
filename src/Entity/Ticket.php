<?php

require_once __DIR__ . '/User.php';
require_once __DIR__ . '/Comment.php';
require_once __DIR__ . '/../Contract/NotifiableInterface.php';

class Ticket implements NotifiableInterface {
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;
    private User $creator;
    private ?User $assignedTechnician = null;
    private array $comments = [];

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
        User $creator,
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->priority = $priority;
        $this->status = $status;
        $this->creator = $creator;
    }

    public function getNotificationMessage (): string {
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
        return $this-> title . "\n" . $this->description . "\n" . $this->priority . "\n" . $this->status . "\n";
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

    public function changePriority(string $priority): void {
        $allowedPriorities = [
            'basse',
            'normale',
            'haute',
            'critique'
        ];

        if (!in_array($priority, $allowedPriorities, true)) {
            throw new InvalidArgumentException (
                'Priorite invalide.'
            );
        }

        $this->priority = $priority;
    }

    public function close(): void {
        $this->status = "closed";
    }

    public function getId(): string {
        return $this->id;
    }

    public function getTitle(): string {
        return $this->title;
    }

    public function getPriority(): string {
        return $this->priority;
    }

    public function getStatus(): string {
        return $this->status;
    }

    public function changeStatus(string $status): void {
        $allowedStatuses = [
            'ouvert', 
            'en_cours', 
            'ferme'
        ];

        if (!in_array($status, $allowedStatuses, true)) {
            throw new InvalidArgumentException(
                'État invalide.'
            );
        }

        $this->status = $status;
    }
}