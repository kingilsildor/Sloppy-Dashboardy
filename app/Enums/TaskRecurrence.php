<?php

namespace App\Enums;

use Carbon\CarbonImmutable;

enum TaskRecurrence: string
{
    case Daily = 'daily';
    case Weekly = 'weekly';
    case Interval = 'interval';

    public function days(?int $intervalDays): int
    {
        return match ($this) {
            self::Daily => 1,
            self::Weekly => 7,
            self::Interval => $intervalDays ?? 1,
        };
    }

    public function nextDueOn(CarbonImmutable $dueOn, CarbonImmutable $today, ?int $intervalDays): CarbonImmutable
    {
        $latest = $dueOn->max($today);

        return match ($this) {
            self::Daily => $latest->addDay(),
            self::Weekly => $dueOn->addWeeks(intdiv((int) $dueOn->diffInDays($latest), 7) + 1),
            self::Interval => $today->addDays($this->days($intervalDays)),
        };
    }
}
