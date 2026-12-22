<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class OpenMeteo
{
    private const int FRESH_SECONDS = 15 * 60;

    private const int FALLBACK_SECONDS = 3 * 60 * 60;

    /**
     * @return array{current: array{temperature: float, feelsLike: float, windSpeed: float, code: int, isDay: bool}, days: list<array{date: string, code: int, min: float, max: float, rainChance: int|null}>}
     *
     * @throws ConnectionException
     * @throws RequestException
     */
    public function forecast(float $latitude, float $longitude): array
    {
        $key = sprintf('weather:%.2f:%.2f', $latitude, $longitude);

        if ($fresh = Cache::get($key)) {
            return $fresh;
        }

        try {
            $forecast = $this->fetchForecast($latitude, $longitude);
        } catch (ConnectionException|RequestException $exception) {
            return Cache::get("{$key}:fallback") ?? throw $exception;
        }

        Cache::put($key, $forecast, self::FRESH_SECONDS);
        Cache::put("{$key}:fallback", $forecast, self::FALLBACK_SECONDS);

        return $forecast;
    }

    /**
     * @return list<array{name: string, latitude: float, longitude: float}>
     *
     * @throws ConnectionException
     * @throws RequestException
     */
    public function searchPlaces(string $query, string $locale): array
    {
        /** @var list<array{name: string, latitude: float, longitude: float, admin1?: string, country?: string}> $places */
        $places = Http::timeout(5)
            ->get('https://geocoding-api.open-meteo.com/v1/search', [
                'name' => $query,
                'count' => 6,
                'language' => $locale,
            ])
            ->throw()
            ->json('results') ?? [];

        return array_map(fn (array $place) => [
            'name' => implode(', ', array_unique(array_filter([
                $place['name'],
                $place['admin1'] ?? null,
                $place['country'] ?? null,
            ]))),
            'latitude' => $place['latitude'],
            'longitude' => $place['longitude'],
        ], $places);
    }

    /**
     * @return array{current: array{temperature: float, feelsLike: float, windSpeed: float, code: int, isDay: bool}, days: list<array{date: string, code: int, min: float, max: float, rainChance: int|null}>}
     *
     * @throws ConnectionException
     * @throws RequestException
     */
    private function fetchForecast(float $latitude, float $longitude): array
    {
        $forecast = Http::timeout(5)
            ->get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => round($latitude, 2),
                'longitude' => round($longitude, 2),
                'current' => 'temperature_2m,apparent_temperature,weather_code,is_day,wind_speed_10m',
                'daily' => 'weather_code,temperature_2m_max,temperature_2m_min,precipitation_probability_max',
                'timezone' => 'auto',
                'forecast_days' => 4,
            ])
            ->throw()
            ->json();

        /** @var array{time: list<string>, weather_code: list<int>, temperature_2m_min: list<float>, temperature_2m_max: list<float>, precipitation_probability_max: list<int|null>} $daily */
        $daily = $forecast['daily'];

        return [
            'current' => [
                'temperature' => $forecast['current']['temperature_2m'],
                'feelsLike' => $forecast['current']['apparent_temperature'],
                'windSpeed' => $forecast['current']['wind_speed_10m'],
                'code' => $forecast['current']['weather_code'],
                'isDay' => (bool) $forecast['current']['is_day'],
            ],
            'days' => array_map(fn (int $index) => [
                'date' => $daily['time'][$index],
                'code' => $daily['weather_code'][$index],
                'min' => $daily['temperature_2m_min'][$index],
                'max' => $daily['temperature_2m_max'][$index],
                'rainChance' => $daily['precipitation_probability_max'][$index],
            ], array_keys($daily['time'])),
        ];
    }
}
