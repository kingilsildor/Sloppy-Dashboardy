<?php

namespace App\Support;

final readonly class SkillLevel
{
    private const int MINUTES_PER_LEVEL = 60;

    private function __construct(
        public int $number,
        public int $minutesReached,
        public int $minutesNeeded,
    ) {}

    public static function fromMinutes(int $minutes): self
    {
        $number = 1;

        while ($minutes >= $number * self::MINUTES_PER_LEVEL) {
            $minutes -= $number * self::MINUTES_PER_LEVEL;
            $number++;
        }

        return new self($number, $minutes, $number * self::MINUTES_PER_LEVEL);
    }
}
