<?php

namespace App\Security;

use App\Http\Request;

class Auth {
    public static function startSession(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start([
                'cookie_httponly' => true,
                'cookie_samesite' => 'Lax',
                'use_strict_mode' => true,
            ]);
        }
    }

    public static function login(array $user): void {
        self::startSession();
        session_regenerate_id(true);
        unset($_SESSION['csrf_token']);

        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'firstname' => $user['firstname'],
            'lastname' => $user['lastname'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];
    }

    public static function user(): ?array {
        self::startSession();

        return $_SESSION['user'] ?? null;
    }

    public static function requireLogin(): array {
        $user = self::user();

        if ($user === null) {
            Request::redirect('/login.php');
        }

        return $user;
    }

    public static function logout(): void {
        self::startSession();
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }

        session_destroy();
    }
}
