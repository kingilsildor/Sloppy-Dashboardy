<?php

namespace Tests\Feature;

use App\Models\Alarm;
use App\Models\Reminder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AlarmTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-23 12:00:00');
        $this->actingAs(User::factory()->create());
    }

    public function test_an_alarm_without_weekdays_rings_once(): void
    {
        $this->addAlarm(['time' => '13:30', 'title' => 'Oven']);
        $this->getJson(route('reminders.index'))->assertJsonCount(0);

        $this->travelTo('2026-12-23 12:30:00');
        $this->getJson(route('reminders.index'))
            ->assertJsonCount(1)
            ->assertJsonPath('0.type', 'alarm')
            ->assertJsonPath('0.title', '13:30 Oven')
            ->assertJsonPath('0.dueInMs', 0);

        $this->assertFalse(Alarm::query()->sole()->is_enabled);
        $this->travelTo('2026-12-24 13:00:00');
        $this->getJson(route('reminders.index'));
        $this->assertSame(1, Reminder::query()->count());
    }

    public function test_a_repeating_alarm_rings_on_the_chosen_weekdays(): void
    {
        $this->addAlarm(['time' => '07:00', 'weekdays' => [1, 5]]);
        $this->assertSame('2026-12-25 06:00:00', Alarm::query()->sole()->next_at->toDateTimeString());

        $this->travelTo('2026-12-25 06:00:05');
        $this->getJson(route('reminders.index'))->assertJsonCount(1);
        $this->assertSame('2026-12-28 06:00:00', Alarm::query()->sole()->next_at->toDateTimeString());

        $this->travelTo('2026-12-28 06:00:05');
        $this->getJson(route('reminders.index'))->assertJsonCount(1)->assertJsonPath('0.dueInMs', -5000);
    }

    public function test_the_time_stays_the_same_when_the_clock_changes(): void
    {
        $this->travelTo('2027-03-27 12:00:00');

        $this->addAlarm(['time' => '07:00', 'weekdays' => [7]]);

        $this->assertSame('2027-03-28 05:00:00', Alarm::query()->sole()->next_at->toDateTimeString());
    }

    public function test_disabled_alarms_stay_silent(): void
    {
        $this->addAlarm(['time' => '13:30', 'is_enabled' => false]);

        $this->travelTo('2026-12-23 13:00:00');

        $this->getJson(route('reminders.index'))->assertJsonCount(0);
    }

    public function test_alarms_can_be_changed_and_removed(): void
    {
        $this->addAlarm(['time' => '13:30']);
        $alarm = Alarm::query()->sole();

        $this->patch(route('alarms.update', $alarm), ['time' => '14:00', 'weekdays' => [], 'is_enabled' => true])->assertSessionHasNoErrors();
        $this->get(route('timers.index'))->assertInertia(fn (Assert $page) => $page->where('alarms.0.time', '14:00'));

        $this->travelTo('2026-12-23 13:00:00');
        $this->getJson(route('reminders.index'))->assertJsonCount(1);

        $this->delete(route('alarms.destroy', $alarm))->assertRedirect();
        $this->assertModelMissing($alarm);
        $this->getJson(route('reminders.index'))->assertJsonCount(0);
    }

    public function test_invalid_alarms_are_rejected(): void
    {
        $this->post(route('alarms.store'), ['time' => '25:00', 'weekdays' => [8], 'is_enabled' => true])
            ->assertSessionHasErrors(['time', 'weekdays.0']);
    }

    /**
     * @param  array<string, mixed>  $input
     */
    private function addAlarm(array $input): void
    {
        $this->post(route('alarms.store'), ['weekdays' => [], 'is_enabled' => true, ...$input])->assertSessionHasNoErrors();
    }
}
