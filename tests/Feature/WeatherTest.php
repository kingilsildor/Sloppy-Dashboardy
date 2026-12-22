<?php

namespace Tests\Feature;

use App\Enums\WidgetType;
use App\Models\User;
use App\Models\Widget;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WeatherTest extends TestCase
{
    use RefreshDatabase;

    private const array FORECAST = [
        'current' => ['temperature_2m' => 8.3, 'apparent_temperature' => 6.5, 'weather_code' => 3, 'is_day' => 0, 'wind_speed_10m' => 4.7],
        'daily' => [
            'time' => ['2026-12-22'],
            'weather_code' => [51],
            'temperature_2m_max' => [8.5],
            'temperature_2m_min' => [5.8],
            'precipitation_probability_max' => [49],
        ],
    ];

    public function test_forecast_is_returned_and_cached(): void
    {
        Http::fake(['api.open-meteo.com/*' => Http::response(self::FORECAST)]);
        $widget = Widget::factory()->weather()->create();
        $this->actingAs($widget->user);

        $this->getJson(route('widgets.weather', $widget))
            ->assertOk()
            ->assertJsonPath('current.temperature', 8.3)
            ->assertJsonPath('current.isDay', false)
            ->assertJsonPath('days.0.rainChance', 49);
        $this->getJson(route('widgets.weather', $widget))->assertOk();

        Http::assertSentCount(1);
    }

    public function test_last_forecast_is_used_when_the_source_is_down(): void
    {
        Http::fakeSequence('api.open-meteo.com/*')->push(self::FORECAST)->pushStatus(500);
        $widget = Widget::factory()->weather()->create();
        $this->actingAs($widget->user);

        $this->getJson(route('widgets.weather', $widget))->assertOk();
        $this->travel(20)->minutes();

        $this->getJson(route('widgets.weather', $widget))->assertOk()->assertJsonPath('current.temperature', 8.3);
        Http::assertSentCount(2);
    }

    public function test_outage_without_earlier_forecast_is_reported(): void
    {
        Http::fake(['api.open-meteo.com/*' => Http::response(status: 500)]);
        $widget = Widget::factory()->weather()->create();

        $this->actingAs($widget->user)->getJson(route('widgets.weather', $widget))->assertServiceUnavailable();
    }

    public function test_widget_without_location_has_no_forecast(): void
    {
        $widget = Widget::factory()->weather()->create(['settings' => WidgetType::Weather->defaultSettings()]);

        $this->actingAs($widget->user)->getJson(route('widgets.weather', $widget))->assertNotFound();
    }

    public function test_places_can_be_searched(): void
    {
        Http::fake(['geocoding-api.open-meteo.com/*' => Http::response(['results' => [
            ['name' => 'Utrecht', 'admin1' => 'Utrecht', 'country' => 'Nederland', 'latitude' => 52.09, 'longitude' => 5.12],
        ]])]);

        $this->actingAs(User::factory()->create())
            ->getJson(route('weather.places', ['query' => 'Utrecht']))
            ->assertExactJson([['name' => 'Utrecht, Nederland', 'latitude' => 52.09, 'longitude' => 5.12]]);
    }

    public function test_guests_get_a_401_when_the_session_expired(): void
    {
        $this->getJson(route('weather.places', ['query' => 'Utrecht']))->assertUnauthorized();
    }
}
