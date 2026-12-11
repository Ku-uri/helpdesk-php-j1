<?php

namespace App\Repositories;

use App\Database\Database;
use App\Entities\Ticket;
use App\Factories\UserFactory;
use PDO;

class TicketRepository implements TicketRepositoryInterface {
    private const SELECT = "
        SELECT t.id, t.title, t.description, t.priority, t.status, t.user_id, t.created_at,
               u.firstname, u.lastname, u.email, u.role
        FROM tickets t
        INNER JOIN users u ON u.id = t.user_id
    ";

    private PDO $pdo;

    public function __construct(?PDO $pdo = null) {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    public function findAll(): array {
        $statement = $this->pdo->query(self::SELECT . " ORDER BY t.created_at DESC, t.id DESC");

        return array_map(fn (array $row): Ticket => $this->hydrate($row), $statement->fetchAll());
    }

    public function findById(int $id): ?Ticket {
        $statement = $this->pdo->prepare(self::SELECT . " WHERE t.id = :id");
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();

        return $row ? $this->hydrate($row) : null;
    }

    public function findByUserId(int $userId): array {
        $statement = $this->pdo->prepare(self::SELECT . " WHERE t.user_id = :user_id ORDER BY t.created_at DESC, t.id DESC");
        $statement->execute(['user_id' => $userId]);

        return array_map(fn (array $row): Ticket => $this->hydrate($row), $statement->fetchAll());
    }

    public function create(Ticket $ticket): int {
        $sql = "
            INSERT INTO tickets (title, description, priority, status, user_id)
            VALUES (:title, :description, :priority, :status, :user_id)
        ";

        $statement = $this->pdo->prepare($sql);
        $statement->execute([
            'title' => $ticket->getTitle(),
            'description' => $ticket->getDescription(),
            'priority' => $ticket->getPriority(),
            'status' => $ticket->getStatus(),
            'user_id' => $ticket->getCreator()->getId(),
        ]);

        $id = (int) $this->pdo->lastInsertId();
        $ticket->setId($id);

        return $id;
    }

    public function update(Ticket $ticket): bool {
        $id = $ticket->getId();

        if ($id === null || $this->findById($id) === null) {
            return false;
        }

        $sql = "
            UPDATE tickets
            SET title = :title,
                description = :description,
                priority = :priority,
                status = :status
            WHERE id = :id
        ";

        $statement = $this->pdo->prepare($sql);
        $statement->execute([
            'title' => $ticket->getTitle(),
            'description' => $ticket->getDescription(),
            'priority' => $ticket->getPriority(),
            'status' => $ticket->getStatus(),
            'id' => $id,
        ]);

        return true;
    }

    public function delete(int $id): bool {
        $statement = $this->pdo->prepare("DELETE FROM tickets WHERE id = :id");
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }

    private function hydrate(array $row): Ticket {
        $creator = UserFactory::create(
            (int) $row['user_id'],
            $row['firstname'],
            $row['lastname'],
            $row['email'],
            $row['role']
        );

        return new Ticket(
            (int) $row['id'],
            $row['title'],
            $row['description'],
            $row['priority'],
            $row['status'],
            $creator,
            $row['created_at']
        );
    }
}
