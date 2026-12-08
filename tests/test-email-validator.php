<?php
require_once __DIR__ . '/../src/EmailValidator.php';

echo (EmailValidator::isValid("noah@gmail.com") ? "Email valide" : "Email invalide") . "\n";
echo (EmailValidator::isValid("noah@gmail") ? "Email valide" : "Email invalide") . "\n";
echo (EmailValidator::isValid("") ? "Email valide" : "Email invalide") . "\n";