<?php

namespace App\Exceptions;

use InvalidArgumentException;

class ValidationException extends InvalidArgumentException {
    public function __construct(
        private array $errors
    ) {
        parent::__construct(implode(' ', $errors));
    }

    public function getErrors(): array {
        return $this->errors;
    }
}
