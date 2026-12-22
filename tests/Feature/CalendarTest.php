<?php

namespace Tests\Feature;

use App\Models\Calendar;
use App\Models\User;
use App\Models\Widget;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class CalendarTest extends TestCase
{
    use RefreshDatabase;

    private const string URL = 'https://calendar.google.com/calendar/ical/sam%40example.com/private-0a1b2c/basic.ics';

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(CarbonImmutable::parse('2027-03-22 10:00', 'Europe/Amsterdam'));
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_calendars_are_linked_with_an_encrypted_address_that_is_never_shown(): void
    {
        Http::fake(['*' => Http::response($this->ics())]);

        $this->post(route('calendars.store'), ['name' => 'Werk', 'user_id' => $this->user->id, 'url' => self::URL])->assertSessionHasNoErrors();

        $calendar = Calendar::query()->sole();
        $this->assertSame(self::URL, $calendar->url);
        $this->assertStringNotContainsString('private-', DB::table('calendars')->value('url'));
        $this->get(route('calendars.index'))->assertOk()->assertDontSee('private-0a1b2c');

        $this->patch(route('calendars.update', $calendar), ['name' => 'Samen', 'user_id' => null, 'url' => null])->assertSessionHasNoErrors();
        $this->assertSame(['Samen', null, self::URL], [$calendar->refresh()->name, $calendar->user_id, $calendar->url]);
        Http::assertSentCount(1);

        $this->delete(route('calendars.destroy', $calendar))->assertRedirect();
        $this->assertDatabaseCount('calendars', 0);
    }

    public function test_only_working_google_addresses_are_accepted(): void
    {
        Http::fake(['*' => Http::sequence()->push('', 404)->push('<html></html>')]);
        $calendar = ['name' => 'Werk', 'user_id' => null];

        foreach (['http://localhost/basic.ics', 'https://calendar.google.com.example.com/calendar/ical/a/public/basic.ics', 'https://calendar.google.com/calendar/embed?src=a'] as $url) {
            $this->post(route('calendars.store'), [...$calendar, 'url' => $url])->assertSessionHasErrors('url');
        }
        Http::assertNothingSent();

        $this->post(route('calendars.store'), [...$calendar, 'url' => self::URL])->assertSessionHasErrors('url');
        $this->post(route('calendars.store'), [...$calendar, 'url' => self::URL])->assertSessionHasErrors('url');
        $this->assertDatabaseCount('calendars', 0);
    }

    public function test_events_are_grouped_per_day_in_the_household_timezone(): void
    {
        Calendar::factory()->household()->create(['name' => 'Huis']);
        Http::fake(['*' => Http::response($this->ics(
            $this->event('done', 'DTSTART:20270322T070000Z', 'DTEND:20270322T080000Z'),
            $this->event('busy', 'DTSTART:20270322T083000Z', 'DTEND:20270322T100000Z', 'LOCATION:Kantoor\, Breda'),
            $this->event('cancelled', 'DTSTART:20270322T120000Z', 'DTEND:20270322T130000Z', 'STATUS:CANCELLED'),
            $this->event('trip', 'DTSTART;VALUE=DATE:20270321', 'DTEND;VALUE=DATE:20270324'),
            $this->event('night', 'DTSTART:20270323T220000Z', 'DTEND:20270324T010000Z'),
            $this->event('later', 'DTSTART:20270601T100000Z', 'DTEND:20270601T110000Z'),
        ))]);

        $this->getJson(route('calendars.events'))->assertOk()->assertExactJson([
            'hasCalendars' => true,
            'unavailable' => [],
            'days' => [
                ['date' => '2027-03-22', 'daysFromToday' => 0, 'events' => [
                    ['title' => 'trip', 'location' => null, 'calendars' => ['Huis'], 'startsAt' => null, 'endsAt' => null],
                    ['title' => 'busy', 'location' => 'Kantoor, Breda', 'calendars' => ['Huis'], 'startsAt' => '09:30', 'endsAt' => '11:00'],
                ]],
                ['date' => '2027-03-23', 'daysFromToday' => 1, 'events' => [
                    ['title' => 'trip', 'location' => null, 'calendars' => ['Huis'], 'startsAt' => null, 'endsAt' => null],
                    ['title' => 'night', 'location' => null, 'calendars' => ['Huis'], 'startsAt' => '23:00', 'endsAt' => null],
                ]],
                ['date' => '2027-03-24', 'daysFromToday' => 2, 'events' => [
                    ['title' => 'night', 'location' => null, 'calendars' => ['Huis'], 'startsAt' => null, 'endsAt' => '02:00'],
                ]],
            ],
        ]);
    }

    public function test_recurring_events_follow_exceptions_and_daylight_saving(): void
    {
        Calendar::factory()->household()->create();
        Http::fake(['*' => Http::response($this->ics(
            $this->event('sport', 'DTSTART;TZID=Europe/Amsterdam:20260105T190000', 'DTEND;TZID=Europe/Amsterdam:20260105T200000', 'RRULE:FREQ=WEEKLY;UNTIL=20270412T215959Z', 'EXDATE;TZID=Europe/Amsterdam:20270405T190000'),
            $this->event('sport', 'DTSTART;TZID=Europe/Amsterdam:20270330T203000', 'DTEND;TZID=Europe/Amsterdam:20270330T213000', 'RECURRENCE-ID;TZID=Europe/Amsterdam:20270329T190000'),
        ))]);

        $days = $this->getJson(route('calendars.events'))->assertOk()->json('days');

        $this->assertSame(
            [['2027-03-22', '19:00'], ['2027-03-30', '20:30'], ['2027-04-12', '19:00']],
            array_map(fn (array $day) => [$day['date'], $day['events'][0]['startsAt']], $days),
        );
    }

    public function test_a_broken_calendar_is_named_and_its_address_is_not_logged(): void
    {
        $works = Calendar::factory()->household()->create(['name' => 'Werkt']);
        $broken = Calendar::factory()->household()->create(['name' => 'Kapot']);
        Http::fake([
            $works->url => Http::response($this->ics($this->event('eten', 'DTSTART:20270322T170000Z', 'DTEND:20270322T180000Z'))),
            $broken->url => fn () => throw new ConnectionException("Failed for {$broken->url}"),
        ]);
        Log::shouldReceive('warning')->once()->withArgs(fn (string $message, array $context) => ! str_contains(json_encode([$message, $context], JSON_THROW_ON_ERROR), 'private-'));

        $this->getJson(route('calendars.events'))
            ->assertOk()
            ->assertJsonPath('unavailable', ['Kapot'])
            ->assertJsonPath('days.0.events.0.title', 'eten');
    }

    public function test_events_are_cached_and_stay_for_a_day_when_google_is_down(): void
    {
        Calendar::factory()->household()->create();
        Http::fake(['*' => Http::sequence()
            ->push($this->ics($this->event('vakantie', 'DTSTART;VALUE=DATE:20270322', 'DTEND;VALUE=DATE:20270401')))
            ->whenEmpty(Http::response('', 500))]);

        $this->getJson(route('calendars.events'))->assertJsonPath('unavailable', []);
        $this->getJson(route('calendars.events'))->assertJsonPath('unavailable', []);
        Http::assertSentCount(1);

        $this->travel(15)->hours();
        $this->getJson(route('calendars.events'))->assertJsonPath('unavailable', [])->assertJsonPath('days.0.date', '2027-03-23');
        $this->travel(10)->hours();
        $this->getJson(route('calendars.events'))->assertJsonCount(1, 'unavailable')->assertJsonPath('days', []);
    }

    public function test_widgets_show_the_calendars_that_belong_to_them(): void
    {
        $event = $this->event('verjaardag', 'DTSTART:20270322T170000Z', 'DTEND:20270322T180000Z');
        Http::fake(['*' => Http::response($this->ics($event))]);
        Calendar::factory()->household()->create(['name' => 'Huis']);
        Calendar::factory()->for($this->user)->create(['name' => 'Sam']);
        Calendar::factory()->create(['name' => 'Robin']);
        $widget = Widget::factory()->for($this->user)->create(['type' => 'agenda', 'settings' => ['shared' => false]]);

        $this->getJson(route('widgets.agenda', $widget))->assertJsonCount(1, 'days.0.events')->assertJsonPath('days.0.events.0.calendars', ['Huis', 'Sam']);

        $widget->update(['settings' => ['shared' => true]]);
        $this->getJson(route('widgets.agenda', $widget))->assertJsonPath('days.0.events.0.calendars', ['Huis', 'Sam', 'Robin']);

        $this->actingAs(User::factory()->create())->getJson(route('widgets.agenda', $widget))->assertNotFound();
    }

    private function ics(string ...$events): string
    {
        return implode("\r\n", ['BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//Google Inc//Google Calendar 70.9054//EN', ...$events, 'END:VCALENDAR', '']);
    }

    private function event(string $name, string ...$lines): string
    {
        return implode("\r\n", ['BEGIN:VEVENT', "UID:{$name}@google.com", 'DTSTAMP:20270101T000000Z', "SUMMARY:{$name}", ...$lines, 'END:VEVENT']);
    }
}
