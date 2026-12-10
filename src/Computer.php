<?php

namespace App;

use DateTimeImmutable;

class Computer {
    private int $id;
    private string $brand;
    private string $model;
    private bool $isWorking;
    private DateTimeImmutable $purchaseDate;

    public function __construct(
        int $id,
        string $brand,
        string $model,
        bool $isWorking,
        DateTimeImmutable $purchaseDate,
    ) {
        $this->id = $id;
        $this->brand = $brand;
        $this->model = $model;
        $this->isWorking = $isWorking;
        $this->purchaseDate = $purchaseDate;
    }

    public function getDescription (): string {
        return $this->brand . " " . $this->model;
    }

    public function isOperational (): bool {
        return $this->isWorking;
    }

    public function markAsOutOfService(): void {
        $this->isWorking = false;
    }

    public function getPurchaseDate(): string {
        return $this->purchaseDate->format('d/m/Y');
    }
}