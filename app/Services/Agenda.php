<?php

namespace App\Services;

use App\Exceptions\CalendarUnavailable;
use App\Models\Calendar;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * @phpstan-import-type CalendarEvent from GoogleCalendar
 *
 * @phpstan-type AgendaEvent array{uid: string, title: string, location: string|null, start: CarbonImmutable, end: CarbonImmutable, isAllDay: bool, calendars: list<string>}
 * @phpstan-type AgendaItem array{title: string, location: string|null, calendars: list<string>, startsAt: string|null, endsAt: string|null}
 * @phpstan-type AgendaDay array{date: string, daysFromToday: int, events: list<AgendaItem>}
 */
class Agenda
{
    private const int DAYS = 28;

    private const int FRESH_SECONDS = 10 * 60;

    private const int RETRY_SECONDS = 60;

    private const int FALLBACK_SECONDS = 24 * 60 * 60;

    public function __construct(private readonly GoogleCalendar $googleCalendar) {}

    /**
     * @throws CalendarUnavailable
     */
    public function connect(string $url): void
    {
        $this->fetch($url);
    }

    /**
     * @param  Collection<int, Calendar>  $calendars
     * @return array{hasCalendars: bool, unavailable: list<string>, days: list<AgendaDay>}
     */
    public function upcoming(Collection $calendars): array
    {
        $unavailable = [];
        $events = [];

        foreach ($calendars as $calendar) {
            $calendarEvents = $this->eventsOf($calendar);

            if ($calendarEvents === null) {
                $unavailable[] = $calendar->name;

                continue;
            }

            foreach ($calendarEvents as $event) {
                $key = "{$event['uid']}|{$event['start']}|{$event['end']}";
                $events[$key] ??= [
                    ...$event,
                    'start' => CarbonImmutable::parse($event['start'])->setTimezone($this->timezone()),
                    'end' => CarbonImmutable::parse($event['end'])->setTimezone($this->timezone()),
                    'calendars' => [],
                ];
                $events[$key]['calendars'][] = $calendar->name;
            }
        }

        return [
            'hasCalendars' => $calendars->isNotEmpty(),
            'unavailable' => $unavailable,
            'days' => $this->groupByDay(array_values($events)),
        ];
    }

    /**
     * @param  list<AgendaEvent>  $events
     * @return list<AgendaDay>
     */
    private function groupByDay(array $events): array
    {
        $now = CarbonImmutable::now($this->timezone());
        $current = collect($events)
            ->filter(fn (array $event) => $event['end']->isAfter($now) || $event['start']->isAfter($now))
            ->sortBy([
                fn (array $a, array $b) => $b['isAllDay'] <=> $a['isAllDay'],
                fn (array $a, array $b) => $a['start'] <=> $b['start'],
                fn (array $a, array $b) => $a['title'] <=> $b['title'],
            ]);
        $days = [];

        for ($offset = 0; $offset < self::DAYS; $offset++) {
            $day = $now->startOfDay()->addDays($offset);
            $eventsOfDay = $current->filter(
                fn (array $event) => $event['start']->isSameDay($day) || ($event['start']->isBefore($day) && $event['end']->isAfter($day)),
            );

            if ($eventsOfDay->isNotEmpty()) {
                $days[] = [
                    'date' => $day->toDateString(),
                    'daysFromToday' => $offset,
                    'events' => array_values($eventsOfDay->map(fn (array $event) => [
                        'title' => $event['title'],
                        'location' => $event['location'],
                        'calendars' => $event['calendars'],
                        'startsAt' => ! $event['isAllDay'] && $event['start']->isSameDay($day) ? $event['start']->format('H:i') : null,
                        'endsAt' => ! $event['isAllDay'] && $event['end']->isSameDay($day) ? $event['end']->format('H:i') : null,
                    ])->all()),
                ];
            }
        }

        return $days;
    }

    /**
     * @return list<CalendarEvent>|null
     */
    private function eventsOf(Calendar $calendar): ?array
    {
        $key = 'calendar:'.hash('sha256', $calendar->url);

        /** @var array{events: list<CalendarEvent>|null}|null $known */
        $known = Cache::get($key);

        if ($known !== null) {
            return $known['events'];
        }

        try {
            return $this->fetch($calendar->url);
        } catch (CalendarUnavailable $exception) {
            Log::warning('A calendar could not be fetched.', ['calendar' => $calendar->id, 'reason' => $exception->getMessage()]);

            /** @var list<CalendarEvent>|null $fallback */
            $fallback = Cache::get("{$key}:fallback");
            Cache::put($key, ['events' => $fallback], self::RETRY_SECONDS);

            return $fallback;
        }
    }

    /**
     * @return list<CalendarEvent>
     *
     * @throws CalendarUnavailable
     */
    private function fetch(string $url): array
    {
        $today = CarbonImmutable::now($this->timezone())->startOfDay();
        $events = $this->googleCalendar->events($url, $today, $today->addDays(self::DAYS + 1));
        $key = 'calendar:'.hash('sha256', $url);

        Cache::put($key, ['events' => $events], self::FRESH_SECONDS);
        Cache::put("{$key}:fallback", $events, self::FALLBACK_SECONDS);

        return $events;
    }

    private function timezone(): string
    {
        return config()->string('app.household_timezone');
    }
}
