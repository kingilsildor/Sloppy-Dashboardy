<?php

namespace App\Enums;

enum ReminderType: string
{
    case Timer = 'timer';
    case Alarm = 'alarm';

    public function rings(): bool
    {
        return true;
    }

    public function snoozeMinutes(): int
    {
        return match ($this) {
            self::Timer => 1,
            self::Alarm => 5,
        };
    }
}
