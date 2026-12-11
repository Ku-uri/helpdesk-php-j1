<?php

namespace App\Database;

use PDO;
use PDOException;
use RuntimeException;

class Database {
    private static ?PDO $connection = null;
    private static bool $envLoaded = false;

    public static function getConnection(): PDO {
        if (self::$connection === null) {
            self::loadEnv();

            $host = getenv('DB_HOST') ?: '127.0.0.1';
            $port = getenv('DB_PORT') ?: '3306';
            $name = getenv('DB_NAME') ?: 'helpdesk';
            $user = getenv('DB_USER') ?: 'root';
            $password = getenv('DB_PASSWORD') ?: '';

            $dsn = "mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4";

            try {
                self::$connection = new PDO($dsn, $user, $password, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $exception) {
                error_log($exception->getMessage());

                throw new RuntimeException('Connexion à la base de données impossible.');
            }
        }

        return self::$connection;
    }

    public static function disconnect(): void {
        self::$connection = null;
    }

    private static function loadEnv(): void {
        if (self::$envLoaded) {
            return;
        }

        self::$envLoaded = true;
        $file = dirname(__DIR__, 2) . '/.env';

        if (!is_readable($file)) {
            return;
        }

        foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);

            if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                continue;
            }

            [$key, $value] = explode('=', $line, 2);
            $key = trim($key);
            $value = trim(trim($value), "\"'");

            if (getenv($key) === false) {
                putenv("$key=$value");
            }
        }
    }
}
