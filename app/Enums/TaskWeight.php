<?php

namespace App\Enums;

enum TaskWeight: string
{
    case Light = 'light';
    case Normal = 'normal';
    case Heavy = 'heavy';

    public function points(): int
    {
        return match ($this) {
            self::Light => 1,
            self::Normal => 3,
            self::Heavy => 5,
        };
    }
}
