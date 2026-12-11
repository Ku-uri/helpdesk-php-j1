<?php

namespace App\Http;

class Request {
    public static function isPost(): bool {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    public static function requirePost(): void {
        if (!self::isPost()) {
            http_response_code(405);
            header('Allow: POST');
            exit('Méthode non autorisée.');
        }
    }

    public static function post(string $key, bool $trim = true): string {
        $value = $_POST[$key] ?? '';

        if (!is_string($value)) {
            return '';
        }

        return $trim ? trim($value) : $value;
    }

    public static function queryInt(string $key): ?int {
        $value = filter_input(INPUT_GET, $key, FILTER_VALIDATE_INT);

        return is_int($value) ? $value : null;
    }

    public static function postInt(string $key): ?int {
        $value = filter_var(self::post($key), FILTER_VALIDATE_INT);

        return is_int($value) ? $value : null;
    }

    public static function redirect(string $location): never {
        header('Location: ' . $location);
        exit;
    }
}
