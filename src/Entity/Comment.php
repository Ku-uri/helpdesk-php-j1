<?php

require_once __DIR__ . '/User.php';

class Comment {
    private int $id;
    private string $content;
    private User $creator;
    private DateTimeImmutable $createdAt;

    public function __construct(int $id, string $content, User $creator) {
        $this->id = $id;
        $this->content = $content;
        $this->creator = $creator;
        $this->createdAt = new DateTimeImmutable();
    }

    public function getId(): int {
        return $this->id;
    }

    public function getContent(): string {
        return $this->content;
    }

    public function getCreator(): User {
        return $this->creator;
    }

    public function getCreatedAt(): string {
        return $this->createdAt->format('d/m/Y H:i');
    }

    public function display(): void {
        echo "Commentaire #$this->id" . "\n" .
             "Par : " . $this->creator->getFullName() . "\n" .
             "Date : " . $this->getCreatedAt() . "\n" .
             "Contenu : $this->content" . "\n";
    }
}