<?php

namespace App\Factories;

use App\Entities\Admin;
use App\Entities\Client;
use App\Entities\Technician;
use App\Entities\User;

class UserFactory {
    public static function create(int $id, string $firstName, string $lastName, string $email, string $role): User {
        return match ($role) {
            'technicien' => new Technician($id, $firstName, $lastName, $email, ''),
            'admin' => new Admin($id, $firstName, $lastName, $email),
            default => new Client($id, $firstName, $lastName, $email),
        };
    }

    public static function fromSession(array $sessionUser): User {
        return self::create(
            (int) $sessionUser['id'],
            $sessionUser['firstname'],
            $sessionUser['lastname'],
            $sessionUser['email'],
            $sessionUser['role']
        );
    }
}
