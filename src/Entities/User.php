<?php

namespace App\Entities;

use InvalidArgumentException;

abstract class User {
    private int $id;
    private string $firstName;
    private string $lastName;
    private string $email;

    public function __construct (
        int $id,
        string $firstName,
        string $lastName,
        string $email
    ) {
        $this->id = $id;
        $this->setFirstName($firstName);
        $this->setLastName($lastName);
        $this->setEmail($email);
    }

    abstract public function getRole(): string;

    public function getId(): int {
        return $this->id;
    }

    public function getFullName(): string {
        return $this->firstName . " " . $this->lastName;
    }

    public function setFirstName(string $firstName): void {
        $firstName = trim($firstName);

        if ($firstName === "") {
            throw new InvalidArgumentException (
                "Le prenom est obligatoire."
            );
        }

        $this->firstName = $firstName;
    }

    public function setLastName(string $lastName): void {
        $lastName = trim($lastName);

        if ($lastName === "") {
            throw new InvalidArgumentException (
                "Le nom est obligatoire."
            );
        }

        $this->lastName = $lastName;
    }

    public function getDisplayName(): string {
        return $this->getFullName();
    }

    public function setEmail(string $email): void {
        $email = trim($email);

        if ($email === "") {
            throw new InvalidArgumentException (
                "Email invalide."
            );
        }

        $this->email = $email;
    }

    public function getEmail (): string {
        return $this->email;
    }
}
