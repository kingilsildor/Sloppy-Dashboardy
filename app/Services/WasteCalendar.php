<?php

namespace App\Services;

use App\Enums\ReminderType;
use App\Exceptions\WasteCalendarUnavailable;
use App\Models\Reminder;
use App\Models\WasteAddress;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * @phpstan-import-type WasteCollection from MijnAfvalwijzer
 *
 * @phpstan-type WasteDay array{date: string, daysFromToday: int, types: list<array{type: string, name: string}>}
 */
class WasteCalendar
{
    private const int DAYS = 60;

    private const int FRESH_SECONDS = 24 * 60 * 60;

    private const int RETRY_SECONDS = 60 * 60;

    private const int FALLBACK_SECONDS = 60 * 24 * 60 * 60;

    private const int REMIND_FROM_HOUR = 19;

    private const int OUTSIDE_BEFORE_HOUR = 8;

    public function __construct(private readonly MijnAfvalwijzer $mijnAfvalwijzer) {}

    /**
     * @throws WasteCalendarUnavailable
     */
    public function connect(WasteAddress $address): void
    {
        $this->fetch($address);
    }

    /**
     * @return array{hasAddress: bool, isUnavailable: bool, days: list<WasteDay>}
     */
    public function upcoming(): array
    {
        $address = WasteAddress::ofHousehold();
        $collections = $address ? $this->collectionsFor($address) : [];

        return [
            'hasAddress' => $address !== null,
            'isUnavailable' => $collections === null,
            'days' => $this->groupByDay($collections ?? []),
        ];
    }

    public function remindDue(): void
    {
        $now = $this->now();
        $this->dismissReminders($now->toDateString());

        $day = match (true) {
            $now->hour >= self::REMIND_FROM_HOUR => $now->startOfDay()->addDay(),
            $now->hour < self::OUTSIDE_BEFORE_HOUR => $now->startOfDay(),
            default => null,
        };

        if ($day === null || Reminder::query()->where('key', $this->reminderKey($day->toDateString()))->exists()) {
            return;
        }

        $types = collect($this->upcoming()['days'])->firstWhere('date', $day->toDateString())['types'] ?? [];

        if ($types === []) {
            return;
        }

        Reminder::query()->firstOrCreate(['key' => $this->reminderKey($day->toDateString())], [
            'type' => ReminderType::Waste,
            'title' => Str::limit(implode(', ', array_column($types, 'name')), 200),
            'remind_at' => $day->subDay()->setTime(self::REMIND_FROM_HOUR, 0)->utc(),
        ]);
    }

    public function forgetReminders(): void
    {
        Reminder::query()->where('type', ReminderType::Waste)->delete();
    }

    /**
     * @param  list<WasteCollection>  $collections
     * @return list<WasteDay>
     */
    private function groupByDay(array $collections): array
    {
        $today = $this->now()->startOfDay();
        $days = [];

        foreach ($collections as ['date' => $date, 'type' => $type, 'name' => $name]) {
            $daysFromToday = (int) $today->diffInDays(CarbonImmutable::parse($date, $today->getTimezone()));

            if ($date < $today->toDateString() || $daysFromToday > self::DAYS) {
                continue;
            }

            $days[$date] ??= ['date' => $date, 'daysFromToday' => $daysFromToday, 'types' => []];
            $days[$date]['types'][] = ['type' => $type, 'name' => $this->label($type, $name)];
        }

        return array_values($days);
    }

    private function label(string $type, string $name): string
    {
        return match ($type) {
            'gft' => __('Organic waste'),
            'papier' => __('Paper and cardboard'),
            'restafval' => __('Residual waste'),
            'pmd' => __('Plastic, cans and cartons'),
            default => $name,
        };
    }

    /**
     * @return list<WasteCollection>|null
     */
    private function collectionsFor(WasteAddress $address): ?array
    {
        $key = $this->cacheKey($address);

        /** @var array{collections: list<WasteCollection>|null}|null $known */
        $known = Cache::get($key);

        if ($known !== null) {
            return $known['collections'];
        }

        try {
            return $this->fetch($address);
        } catch (WasteCalendarUnavailable $exception) {
            Log::warning('The waste calendar could not be fetched.', ['reason' => $exception->getMessage()]);

            /** @var list<WasteCollection>|null $fallback */
            $fallback = Cache::get("{$key}:fallback");
            Cache::put($key, ['collections' => $fallback], self::RETRY_SECONDS);

            return $fallback;
        }
    }

    /**
     * @return list<WasteCollection>
     *
     * @throws WasteCalendarUnavailable
     */
    private function fetch(WasteAddress $address): array
    {
        $collections = $this->mijnAfvalwijzer->collections($address);
        $key = $this->cacheKey($address);

        Cache::put($key, ['collections' => $collections], self::FRESH_SECONDS);
        Cache::put("{$key}:fallback", $collections, self::FALLBACK_SECONDS);

        return $collections;
    }

    private function cacheKey(WasteAddress $address): string
    {
        return 'waste:'.hash('sha256', "{$address->postcode}|{$address->house_number}|{$address->addition}");
    }

    private function dismissReminders(string $before): void
    {
        Reminder::query()
            ->where('type', ReminderType::Waste)
            ->where('key', '<', $this->reminderKey($before))
            ->whereNull('dismissed_at')
            ->update(['dismissed_at' => now()]);
    }

    private function reminderKey(string $date): string
    {
        return "waste:{$date}";
    }

    private function now(): CarbonImmutable
    {
        return CarbonImmutable::now(config()->string('app.household_timezone'));
    }
}
