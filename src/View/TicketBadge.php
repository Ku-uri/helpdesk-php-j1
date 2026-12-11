<?php

namespace App\View;

use App\Security\Html;

class TicketBadge {
    private const STATUSES = [
        'ouvert' => ['Ouvert', 'text-bg-primary'],
        'en_cours' => ['En cours', 'text-bg-warning'],
        'ferme' => ['Fermé', 'text-bg-secondary'],
    ];

    private const PRIORITIES = [
        'basse' => ['Basse', 'text-bg-light border'],
        'normale' => ['Normale', 'text-bg-info'],
        'haute' => ['Haute', 'text-bg-warning'],
        'critique' => ['Critique', 'text-bg-danger'],
    ];

    public static function statusLabel(string $status): string {
        return self::STATUSES[$status][0] ?? $status;
    }

    public static function priorityLabel(string $priority): string {
        return self::PRIORITIES[$priority][0] ?? $priority;
    }

    public static function status(string $status): string {
        return self::badge(self::STATUSES[$status] ?? [$status, 'text-bg-dark']);
    }

    public static function priority(string $priority): string {
        return self::badge(self::PRIORITIES[$priority] ?? [$priority, 'text-bg-dark']);
    }

    private static function badge(array $definition): string {
        [$label, $class] = $definition;

        return '<span class="badge ' . Html::escape($class) . '">' . Html::escape($label) . '</span>';
    }
}
