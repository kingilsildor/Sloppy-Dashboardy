<?php

namespace Tests\Feature;

use App\Models\Reminder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReminderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-23 12:00:00');
        $this->actingAs(User::factory()->create());
    }

    public function test_due_and_upcoming_reminders_are_listed_with_the_time_left(): void
    {
        Reminder::factory()->create(['title' => 'Pasta', 'remind_at' => now()->addMinutes(2)]);
        Reminder::factory()->create(['title' => 'Thee', 'remind_at' => now()->subSeconds(10)]);
        Reminder::factory()->create(['remind_at' => now()->addDays(2)]);
        Reminder::factory()->create(['dismissed_at' => now()]);

        $this->getJson(route('reminders.index'))
            ->assertJsonCount(2)
            ->assertJsonPath('0.title', 'Thee')
            ->assertJsonPath('0.dueInMs', -10_000)
            ->assertJsonPath('1.dueInMs', 120_000);
    }

    public function test_reminders_can_be_dismissed(): void
    {
        $old = Reminder::factory()->create(['dismissed_at' => now()->subDays(8)]);
        $reminder = Reminder::factory()->create();

        $this->delete(route('reminders.destroy', $reminder))->assertRedirect();

        $this->getJson(route('reminders.index'))->assertJsonCount(0);
        $this->assertModelMissing($old);
        $this->assertModelExists($reminder);
    }

    public function test_reminders_can_be_snoozed_from_now(): void
    {
        $due = Reminder::factory()->create(['remind_at' => now()->subMinutes(3)]);
        $upcoming = Reminder::factory()->create(['remind_at' => now()->addMinutes(3)]);

        $this->post(route('reminders.snooze', $due))->assertRedirect();
        $this->post(route('reminders.snooze', $upcoming))->assertRedirect();

        $this->assertTrue($due->refresh()->remind_at->equalTo(now()->addMinute()));
        $this->assertTrue($upcoming->refresh()->remind_at->equalTo(now()->addMinutes(4)));
    }

    public function test_guests_cannot_see_reminders(): void
    {
        auth()->logout();

        $this->getJson(route('reminders.index'))->assertUnauthorized();
    }
}
