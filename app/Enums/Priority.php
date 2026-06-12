<?php

namespace App\Enums;

enum Priority: string
{
    case HIGH = 'high';
    case NORMAL = 'normal';
    case LOW = 'low';
    public function getPriority(): int
    {
        return match ($this) {
            self::HIGH => 3,
            self::NORMAL => 2,
            self::LOW => 1,
        };
    }
}
