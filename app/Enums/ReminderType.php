<?php

namespace App\Enums;

enum ReminderType: string
{
    case Timer = 'timer';
    case Alarm = 'alarm';
    case Plants = 'plants';
    case Waste = 'waste';

    public function rings(): bool
    {
        return $this->snoozeMinutes() !== null;
    }

    public function snoozeMinutes(): ?int
    {
        return match ($this) {
            self::Timer => 1,
            self::Alarm => 5,
            self::Plants, self::Waste => null,
        };
    }
}
