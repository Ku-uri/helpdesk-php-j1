<?php

require_once __DIR__ . '/User.php';

class Technician extends User {
    private string $speciality;

    public function __construct(
        int $id,
        string $firstName,
        string $lastName,
        string $email,
        string $speciality
    ) {
        parent::__construct($id, $firstName, $lastName, $email);
            $this->speciality = $speciality;
    }

    public function getSpeciality(): string {
        return $this->speciality;
    }

    public function getRole(): string {
        return 'Technicien';
    }
}