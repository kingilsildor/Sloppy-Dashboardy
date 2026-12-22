<?php

namespace App\Services;

use App\Exceptions\CalendarUnavailable;
use Carbon\CarbonImmutable;
use DateTimeZone;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Sabre\VObject\Component;
use Sabre\VObject\Component\VCalendar;
use Sabre\VObject\DateTimeParser;
use Sabre\VObject\InvalidDataException;
use Sabre\VObject\ParseException;
use Sabre\VObject\Property;
use Sabre\VObject\Property\ICalendar\DateTime;
use Sabre\VObject\Reader;
use Sabre\VObject\Recur\MaxInstancesExceededException;

/**
 * @phpstan-type CalendarEvent array{uid: string, title: string, location: string|null, start: string, end: string, isAllDay: bool}
 */
class GoogleCalendar
{
    public const string URL_PATTERN = '#^https://calendar\.google\.com/calendar/ical/[^/\s?\#]+/(public|private-[a-z0-9]+)/(basic|full)\.ics$#D';

    /**
     * @return list<CalendarEvent>
     *
     * @throws CalendarUnavailable
     */
    public function events(string $url, CarbonImmutable $from, CarbonImmutable $until): array
    {
        try {
            $body = Http::timeout(8)->withoutRedirecting()->get($url)->throw()->body();
            $calendar = Reader::read($body, Reader::OPTION_FORGIVING);

            if (! $calendar instanceof VCalendar) {
                throw new CalendarUnavailable('The response is not a calendar.');
            }

            $expanded = $calendar->expand($from, $until, $from->getTimezone());
        } catch (ConnectionException|RequestException|ParseException|InvalidDataException|MaxInstancesExceededException $exception) {
            throw new CalendarUnavailable($exception::class);
        }

        $events = [];

        foreach ($expanded->select('VEVENT') as $event) {
            if ($event instanceof Component && strtoupper($this->text($event, 'STATUS')) !== 'CANCELLED') {
                $events[] = $this->summarize($event, $from->getTimezone());
            }
        }

        return array_values(array_filter($events));
    }

    /**
     * @param  Component<int, mixed>  $event
     * @return CalendarEvent|null
     */
    private function summarize(Component $event, DateTimeZone $timezone): ?array
    {
        $startsAt = $this->date($event, 'DTSTART');

        if ($startsAt === null) {
            return null;
        }

        $isAllDay = ! $startsAt->hasTime();
        $start = CarbonImmutable::instance($startsAt->getDateTime($timezone))->setTimezone($timezone);
        $endsAt = $this->date($event, 'DTEND');
        $duration = $this->text($event, 'DURATION');

        $end = match (true) {
            $endsAt !== null => CarbonImmutable::instance($endsAt->getDateTime($timezone))->setTimezone($timezone),
            $duration !== '' => $start->add(DateTimeParser::parseDuration($duration)),
            default => $isAllDay ? $start->addDay() : $start,
        };

        return [
            'uid' => $this->text($event, 'UID'),
            'title' => $this->text($event, 'SUMMARY'),
            'location' => $this->text($event, 'LOCATION') ?: null,
            'start' => $start->toIso8601String(),
            'end' => $end->toIso8601String(),
            'isAllDay' => $isAllDay,
        ];
    }

    /**
     * @param  Component<int, mixed>  $event
     * @return DateTime<int, mixed>|null
     */
    private function date(Component $event, string $name): ?DateTime
    {
        $property = array_values($event->select($name))[0] ?? null;

        return $property instanceof DateTime ? $property : null;
    }

    /**
     * @param  Component<int, mixed>  $event
     */
    private function text(Component $event, string $name): string
    {
        $property = array_values($event->select($name))[0] ?? null;

        return $property instanceof Property ? trim((string) $property) : '';
    }
}
