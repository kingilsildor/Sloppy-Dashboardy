<?php

namespace App\Enums;

use Carbon\CarbonImmutable;

enum TaskRecurrence: string
{
    case Daily = 'daily';
    case Weekly = 'weekly';
    case Interval = 'interval';

    public function nextDueOn(CarbonImmutable $dueOn, CarbonImmutable $today, ?int $intervalDays): CarbonImmutable
    {
        $latest = $dueOn->max($today);

        return match ($this) {
            self::Daily => $latest->addDay(),
            self::Weekly => $dueOn->addWeeks(intdiv((int) $dueOn->diffInDays($latest), 7) + 1),
            self::Interval => $today->addDays($intervalDays ?? 1),
        };
    }
}
