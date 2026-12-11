<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Security\Auth;

ini_set('display_errors', '0');
ini_set('log_errors', '1');

set_exception_handler(function (Throwable $exception): void {
    error_log((string) $exception);
    http_response_code(500);
    echo 'Une erreur technique est survenue. Veuillez réessayer plus tard.';
});

Auth::startSession();
