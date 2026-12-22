<?php

namespace Tests\Feature;

use App\Enums\WidgetType;
use App\Models\User;
use App\Models\Widget;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TransitTest extends TestCase
{
    use RefreshDatabase;

    private const array PLACE = ['name' => 'Dorpsplein, Utrecht', 'latitude' => 52.0, 'longitude' => 5.0];

    private const array DESTINATION = ['name' => 'Utrecht Centraal', 'latitude' => 52.1, 'longitude' => 5.1];

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-23 12:00:00');
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_every_line_shows_the_departures_of_the_nearest_stop(): void
    {
        Http::fake(['api.transitous.org/api/v6/stoptimes*' => Http::response(['stopTimes' => [
            $this->stopTime('Verre halte', 52.005, '12:02', '12:02'),
            $this->stopTime('Nabije halte', 52.001, '12:20', '12:20', cancelled: true),
            $this->stopTime('Nabije halte', 52.001, '12:04', '12:07'),
            [...$this->stopTime('Station', 52.003, '12:05', '12:05'), 'mode' => 'REGIONAL_RAIL', 'displayName' => 'SPR', 'headsign' => 'Den Haag'],
        ]])]);
        $widget = $this->addWidget();

        $this->getJson(route('widgets.transit', $widget))->assertExactJson([
            'lines' => [
                ['mode' => 'train', 'line' => 'SPR', 'headsign' => 'Den Haag', 'stop' => 'Station', 'departures' => [
                    ['at' => '2026-12-23T12:05:00+00:00', 'delayMinutes' => 0, 'isCancelled' => false],
                ]],
                ['mode' => 'tram', 'line' => '2', 'headsign' => 'Charlois', 'stop' => 'Nabije halte', 'departures' => [
                    ['at' => '2026-12-23T12:07:00+00:00', 'delayMinutes' => 3, 'isCancelled' => false],
                    ['at' => '2026-12-23T12:20:00+00:00', 'delayMinutes' => 0, 'isCancelled' => true],
                ]],
            ],
            'journeys' => null,
        ]);
        $this->getJson(route('widgets.transit', $widget))->assertOk();

        Http::assertSentCount(1);
    }

    public function test_the_own_route_is_planned_between_both_places(): void
    {
        Http::fake([
            'api.transitous.org/api/v6/stoptimes*' => Http::response(['stopTimes' => []]),
            'api.transitous.org/api/v6/plan*' => Http::response(['itineraries' => [[
                'startTime' => '2026-12-23T12:10:00Z',
                'endTime' => '2026-12-23T12:40:00Z',
                'legs' => [['mode' => 'WALK'], ['mode' => 'BUS', 'displayName' => '77'], ['mode' => 'WALK'], ['mode' => 'SUBWAY', 'routeShortName' => 'D']],
            ]]]),
        ]);

        $this->getJson(route('widgets.transit', $this->addWidget(self::DESTINATION)))
            ->assertJsonPath('lines', [])
            ->assertJsonPath('journeys', [[
                'departsAt' => '2026-12-23T12:10:00Z',
                'arrivesAt' => '2026-12-23T12:40:00Z',
                'legs' => [['mode' => 'bus', 'line' => '77'], ['mode' => 'metro', 'line' => 'D']],
            ]]);

        Http::assertSent(fn (Request $request) => ($request['fromPlace'] ?? null) === '52,5' && $request['toPlace'] === '52.1,5.1');
    }

    public function test_departures_stay_visible_when_the_route_fails(): void
    {
        Http::fake([
            'api.transitous.org/api/v6/stoptimes*' => Http::response(['stopTimes' => []]),
            'api.transitous.org/api/v6/plan*' => Http::response(status: 500),
        ]);

        $this->getJson(route('widgets.transit', $this->addWidget(self::DESTINATION)))->assertOk()->assertJsonPath('journeys', null);
    }

    public function test_the_last_departures_bridge_a_short_outage(): void
    {
        Http::fakeSequence('api.transitous.org/*')
            ->push(['stopTimes' => [$this->stopTime('Halte', 52.0, '12:30', '12:30')]])
            ->pushStatus(500)
            ->pushStatus(500);
        $widget = $this->addWidget();

        $this->getJson(route('widgets.transit', $widget))->assertOk();
        $this->travel(2)->minutes();
        $this->getJson(route('widgets.transit', $widget))->assertOk()->assertJsonCount(1, 'lines');
        $this->travel(20)->minutes();
        $this->getJson(route('widgets.transit', $widget))->assertServiceUnavailable();
    }

    public function test_dutch_places_can_be_searched(): void
    {
        $utrecht = ['areas' => [['name' => 'Nederland', 'default' => false], ['name' => 'Utrecht', 'default' => true]]];
        Http::fake(['api.transitous.org/api/v1/geocode*' => Http::response([
            ['name' => 'Dorpsplein', 'country' => 'NL', 'lat' => 52.0000012, 'lon' => 5.0, ...$utrecht],
            ['name' => 'Dorpsplein', 'country' => 'NL', 'lat' => 52.1, 'lon' => 5.0, ...$utrecht],
            ['name' => 'Utrecht, Neude', 'country' => 'NL', 'lat' => 52.2, 'lon' => 5.2, ...$utrecht],
            ['name' => 'Dorpsplein', 'country' => 'BE', 'lat' => 51.0, 'lon' => 4.0],
        ])]);

        $this->getJson(route('transit.places', ['query' => 'Dorpsplein']))->assertExactJson([
            ['name' => 'Dorpsplein, Utrecht', 'latitude' => 52, 'longitude' => 5],
            ['name' => 'Utrecht, Neude', 'latitude' => 52.2, 'longitude' => 5.2],
        ]);
    }

    public function test_both_places_can_be_changed(): void
    {
        $widget = $this->addWidget();

        $this->patch(route('widgets.update', $widget), ['settings' => ['place' => self::DESTINATION, 'destination' => self::PLACE]])->assertSessionHasNoErrors();
        $this->assertEquals(['place' => self::DESTINATION, 'destination' => self::PLACE], $widget->refresh()->settings);

        $this->patch(route('widgets.update', $widget), ['settings' => ['place' => self::PLACE, 'destination' => null]])->assertSessionHasNoErrors();
        $this->patch(route('widgets.update', $widget), ['settings' => ['place' => null, 'destination' => null]])->assertSessionHasErrors('settings.place');
        $this->patch(route('widgets.update', $widget), ['settings' => ['place' => self::PLACE, 'destination' => ['name' => 'Ergens']]])->assertSessionHasErrors('settings.destination.latitude');
    }

    public function test_a_new_widget_starts_at_the_home_place(): void
    {
        config(['app.home_place' => null]);
        $this->assertNull(WidgetType::Transit->defaultSettings()['place']);

        config(['app.home_place' => self::PLACE]);
        $this->post(route('widgets.store'), ['type' => 'transit'])->assertSessionHasNoErrors();

        $this->assertEquals(self::PLACE, $this->user->widgets()->sole()->settings['place']);
    }

    public function test_a_widget_without_a_place_or_of_someone_else_shows_nothing(): void
    {
        $empty = Widget::factory()->for($this->user)->create(['type' => 'transit', 'settings' => ['place' => null, 'destination' => null]]);
        $this->getJson(route('widgets.transit', $empty))->assertNotFound();

        $widget = $this->addWidget();
        $this->actingAs(User::factory()->create())->getJson(route('widgets.transit', $widget))->assertNotFound();
    }

    /**
     * @param  array{name: string, latitude: float, longitude: float}|null  $destination
     */
    private function addWidget(?array $destination = null): Widget
    {
        return Widget::factory()->for($this->user)->create(['type' => 'transit', 'settings' => ['place' => self::PLACE, 'destination' => $destination]]);
    }

    /**
     * @return array<string, mixed>
     */
    private function stopTime(string $stop, float $latitude, string $planned, string $expected, bool $cancelled = false): array
    {
        return [
            'mode' => 'TRAM',
            'displayName' => '2',
            'headsign' => 'Charlois',
            'cancelled' => $cancelled,
            'place' => [
                'name' => $stop,
                'lat' => $latitude,
                'lon' => 5.0,
                'scheduledDeparture' => "2026-12-23T{$planned}:00Z",
                'departure' => "2026-12-23T{$expected}:00Z",
            ],
        ];
    }
}
