<?php

namespace App\Repositories;

use App\Database\Database;
use App\Entities\User;
use App\Factories\UserFactory;
use PDO;

class UserRepository {
    private PDO $pdo;

    public function __construct(?PDO $pdo = null) {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    public function findByEmail(string $email): ?array {
        $statement = $this->pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $statement->execute(['email' => $email]);
        $user = $statement->fetch();

        return $user ?: null;
    }

    public function findById(int $id): ?User {
        $statement = $this->pdo->prepare("SELECT id, firstname, lastname, email, role FROM users WHERE id = :id");
        $statement->execute(['id' => $id]);
        $row = $statement->fetch();

        if (!$row) {
            return null;
        }

        return UserFactory::create((int) $row['id'], $row['firstname'], $row['lastname'], $row['email'], $row['role']);
    }

    public function create(string $firstName, string $lastName, string $email, string $passwordHash, string $role = 'client'): int {
        $sql = "
            INSERT INTO users (firstname, lastname, email, password, role)
            VALUES (:firstname, :lastname, :email, :password, :role)
        ";

        $statement = $this->pdo->prepare($sql);
        $statement->execute([
            'firstname' => $firstName,
            'lastname' => $lastName,
            'email' => $email,
            'password' => $passwordHash,
            'role' => $role,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function delete(int $id): bool {
        $statement = $this->pdo->prepare("DELETE FROM users WHERE id = :id");
        $statement->execute(['id' => $id]);

        return $statement->rowCount() > 0;
    }
}
