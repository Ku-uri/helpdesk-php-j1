<?php

namespace App\Controllers;

use App\Security\Auth;
use App\Services\AuthService;

class AuthController {
    public function __construct(
        private AuthService $authService
    ) {
    }

    public function login(string $email, string $password): bool {
        if ($email === '' || $password === '') {
            return false;
        }

        $user = $this->authService->authenticate($email, $password);

        if ($user === null) {
            return false;
        }

        Auth::login($user);

        return true;
    }

    public function logout(): void {
        Auth::logout();
    }
}
