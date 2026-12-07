<?php

class Ticket {
    private int $id;
    private string $title;
    private string $description;
    private string $priority;
    private string $status;

    public function __construct(
        int $id,
        string $title,
        string $description,
        string $priority,
        string $status,
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->priority = $priority;
        $this->status = $status;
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