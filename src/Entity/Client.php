<?php
require_once __DIR__ . '/User.php';

class Client extends User {
    public function __construct (
        int $id,
        string $firstName,
        string $lastName,
        string $email
    ) {
        parent::__construct($id, $firstName, $lastName, $email);
    }

    public function getRole(): string {
        return 'Client';
    }
}