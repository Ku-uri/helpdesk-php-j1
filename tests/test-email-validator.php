<?php

require __DIR__ . '/../vendor/autoload.php';

use App\EmailValidator;

echo (EmailValidator::isValid("noah@gmail.com") ? "Email valide" : "Email invalide") . "\n";
echo (EmailValidator::isValid("noah@gmail") ? "Email valide" : "Email invalide") . "\n";
echo (EmailValidator::isValid("") ? "Email valide" : "Email invalide") . "\n";