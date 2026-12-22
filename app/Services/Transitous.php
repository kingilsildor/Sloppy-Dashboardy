<?php

namespace App\Services;

use Carbon\CarbonImmutable;
use Closure;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * @phpstan-type Place array{name: string, latitude: float, longitude: float}
 * @phpstan-type Departure array{at: string, delayMinutes: int, isCancelled: bool}
 * @phpstan-type Line array{mode: string, line: string, headsign: string, stop: string, departures: list<Departure>}
 * @phpstan-type Journey array{departsAt: string, arrivesAt: string, legs: list<array{mode: string, line: string}>}
 */
class Transitous
{
    private const string URL = 'https://api.transitous.org/api';

    private const string CENTER_OF_THE_NETHERLANDS = '52.1,5.1';

    private const int RADIUS_METERS = 800;

    private const int DEPARTURES_PER_LINE = 3;

    private const int DEPARTURES_FRESH_SECONDS = 60;

    private const int JOURNEYS_FRESH_SECONDS = 5 * 60;

    private const int FALLBACK_SECONDS = 15 * 60;

    /**
     * @param  Place  $place
     * @return list<Line>
     *
     * @throws ConnectionException
     * @throws RequestException
     */
    public function linesNear(array $place): array
    {
        $center = $this->coordinates($place);

        return $this->remember("transit:lines:{$center}", self::DEPARTURES_FRESH_SECONDS, fn () => $this->groupByLine(
            $this->get('v6/stoptimes', ['center' => $center, 'radius' => self::RADIUS_METERS, 'n' => 60], 'stopTimes'),
            $place,
        ));
    }

    /**
     * @param  Place  $from
     * @param  Place  $to
     * @return list<Journey>
     *
     * @throws ConnectionException
     * @throws RequestException
     */
    public function journeys(array $from, array $to): array
    {
        $query = ['fromPlace' => $this->coordinates($from), 'toPlace' => $this->coordinates($to), 'numItineraries' => 4];

        return $this->remember('transit:journeys:'.implode(':', $query), self::JOURNEYS_FRESH_SECONDS, fn () => array_map(
            fn (array $itinerary) => [
                'departsAt' => $itinerary['startTime'],
                'arrivesAt' => $itinerary['endTime'],
                'legs' => array_values(array_map(
                    fn (array $leg) => ['mode' => $this->mode($leg['mode']), 'line' => $this->line($leg)],
                    array_filter($itinerary['legs'], fn (array $leg) => $leg['mode'] !== 'WALK'),
                )),
            ],
            $this->get('v6/plan', $query, 'itineraries'),
        ));
    }

    /**
     * @return list<Place>
     *
     * @throws ConnectionException
     * @throws RequestException
     */
    public function searchPlaces(string $query, string $locale): array
    {
        $home = config('app.home_place');
        $center = $home ? $this->coordinates($home) : self::CENTER_OF_THE_NETHERLANDS;

        $places = array_filter(
            $this->get('v1/geocode', ['text' => $query, 'language' => $locale, 'place' => $center, 'placeBias' => 5]),
            fn (array $place) => ($place['country'] ?? null) === 'NL',
        );

        return array_values(collect($places)
            ->map(fn (array $place) => [
                'name' => $this->placeName($place),
                'latitude' => round($place['lat'], 5),
                'longitude' => round($place['lon'], 5),
            ])
            ->unique('name')
            ->take(5)
            ->all());
    }

    /**
     * @template Result of array
     *
     * @param  Closure(): Result  $fetch
     * @return Result
     *
     * @throws ConnectionException
     * @throws RequestException
     */
    private function remember(string $key, int $freshSeconds, Closure $fetch): array
    {
        $fresh = Cache::get($key);

        if ($fresh !== null) {
            return $fresh;
        }

        try {
            $result = $fetch();
        } catch (ConnectionException|RequestException $exception) {
            return Cache::get("{$key}:fallback") ?? throw $exception;
        }

        Cache::put($key, $result, $freshSeconds);
        Cache::put("{$key}:fallback", $result, self::FALLBACK_SECONDS);

        return $result;
    }

    /**
     * @param  array<string, scalar>  $query
     * @return list<array<string, mixed>>
     *
     * @throws ConnectionException
     * @throws RequestException
     */
    private function get(string $path, array $query, ?string $key = null): array
    {
        $contact = config('services.transitous.contact');

        return Http::timeout(8)
            ->withUserAgent('household-dashboard/1.0'.($contact ? " ({$contact})" : ''))
            ->get(self::URL."/{$path}", $query)
            ->throw()
            ->json($key) ?? [];
    }

    /**
     * @param  list<array<string, mixed>>  $stopTimes
     * @param  Place  $place
     * @return list<Line>
     */
    private function groupByLine(array $stopTimes, array $place): array
    {
        return array_values(collect($stopTimes)
            ->groupBy(fn (array $stopTime) => "{$stopTime['mode']}:{$this->line($stopTime)}:{$stopTime['headsign']}")
            ->map(function ($line) use ($place) {
                $nearest = $line->sortBy(fn (array $stopTime) => $this->distance($stopTime['place'], $place))->firstOrFail();

                return [
                    'mode' => $this->mode($nearest['mode']),
                    'line' => $this->line($nearest),
                    'headsign' => $nearest['headsign'],
                    'stop' => $nearest['place']['name'],
                    'departures' => array_values($line
                        ->filter(fn (array $stopTime) => $stopTime['place']['name'] === $nearest['place']['name'])
                        ->map($this->summarizeDeparture(...))
                        ->sortBy('at')
                        ->take(self::DEPARTURES_PER_LINE)
                        ->all()),
                ];
            })
            ->sortBy('departures.0.at')
            ->all());
    }

    /**
     * @param  array<string, mixed>  $stopTime
     * @return Departure
     */
    private function summarizeDeparture(array $stopTime): array
    {
        $planned = CarbonImmutable::parse($stopTime['place']['scheduledDeparture']);
        $expected = CarbonImmutable::parse($stopTime['place']['departure']);

        return [
            'at' => $expected->toIso8601String(),
            'delayMinutes' => (int) $planned->diffInMinutes($expected),
            'isCancelled' => ($stopTime['cancelled'] ?? false) || ($stopTime['tripCancelled'] ?? false),
        ];
    }

    /**
     * @param  array<string, mixed>  $stop
     * @param  Place  $place
     */
    private function distance(array $stop, array $place): float
    {
        return hypot(
            $stop['lat'] - $place['latitude'],
            ($stop['lon'] - $place['longitude']) * cos(deg2rad($place['latitude'])),
        );
    }

    /**
     * @param  array<string, mixed>  $trip
     */
    private function line(array $trip): string
    {
        return $trip['displayName'] ?? $trip['routeShortName'] ?? '';
    }

    private function mode(string $mode): string
    {
        return match (true) {
            $mode === 'BUS', $mode === 'COACH' => 'bus',
            $mode === 'TRAM' => 'tram',
            $mode === 'SUBWAY' => 'metro',
            $mode === 'FERRY' => 'ferry',
            default => 'train',
        };
    }

    /**
     * @param  array<string, mixed>  $place
     */
    private function placeName(array $place): string
    {
        $city = array_find($place['areas'] ?? [], fn (array $area) => $area['default'] ?? false)['name'] ?? '';

        return $city === '' || str_contains($place['name'], $city) ? $place['name'] : "{$place['name']}, {$city}";
    }

    /**
     * @param  Place  $place
     */
    private function coordinates(array $place): string
    {
        return "{$place['latitude']},{$place['longitude']}";
    }
}
