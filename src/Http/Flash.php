<?php

namespace App\Http;

use App\Security\Auth;

class Flash {
    public static function add(string $type, string $message): void {
        Auth::startSession();
        $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
    }

    public static function pull(): array {
        Auth::startSession();
        $messages = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);

        return $messages;
    }
}
