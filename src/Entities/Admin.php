<?php

namespace App\Entities;

class Admin extends User {
    public function getRole(): string {
        return 'Admin';
    }
}
