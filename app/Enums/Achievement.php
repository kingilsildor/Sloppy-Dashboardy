<?php

namespace App\Enums;

use App\Support\CompletionHistory;
use Carbon\CarbonImmutable;

enum Achievement: string
{
    case FirstTask = 'firstTask';
    case TenTasks = 'tenTasks';
    case FiftyTasks = 'fiftyTasks';
    case TwoHundredTasks = 'twoHundredTasks';
    case HundredPoints = 'hundredPoints';
    case ThousandPoints = 'thousandPoints';
    case BusyDay = 'busyDay';
    case WeekStreak = 'weekStreak';
    case EarlyBird = 'earlyBird';

    public function reachedAt(CompletionHistory $history): ?CarbonImmutable
    {
        return match ($this) {
            self::FirstTask => $history->reachedTasksAt(1),
            self::TenTasks => $history->reachedTasksAt(10),
            self::FiftyTasks => $history->reachedTasksAt(50),
            self::TwoHundredTasks => $history->reachedTasksAt(200),
            self::HundredPoints => $history->reachedPointsAt(100),
            self::ThousandPoints => $history->reachedPointsAt(1000),
            self::BusyDay => $history->reachedTasksOnOneDayAt(5),
            self::WeekStreak => $history->reachedDaysInARowAt(7),
            self::EarlyBird => $history->firstBeforeHourAt(8),
        };
    }
}
