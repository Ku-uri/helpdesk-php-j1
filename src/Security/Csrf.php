<?php

namespace App\Security;

class Csrf {
    public static function token(): string {
        Auth::startSession();

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function isValid(mixed $token): bool {
        $expected = $_SESSION['csrf_token'] ?? '';

        return is_string($token) && is_string($expected) && $expected !== '' && hash_equals($expected, $token);
    }

    public static function check(): void {
        Auth::startSession();

        if (!self::isValid($_POST['csrf_token'] ?? null)) {
            http_response_code(403);
            exit('Requête non autorisée.');
        }
    }
}
