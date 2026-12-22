<?php

namespace App\Enums;

enum ReminderType: string
{
    case Timer = 'timer';
    case Alarm = 'alarm';
    case Plants = 'plants';

    public function rings(): bool
    {
        return $this !== self::Plants;
    }

    public function snoozeMinutes(): ?int
    {
        return match ($this) {
            self::Timer => 1,
            self::Alarm => 5,
            self::Plants => null,
        };
    }
}
