<?php

namespace Tests\Feature;

use App\Models\Plant;
use App\Models\Reminder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class PlantTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-23 12:00:00');
        $this->actingAs(User::factory()->create());
    }

    public function test_plants_can_be_added_changed_and_removed(): void
    {
        $this->post(route('plants.store'), ['name' => 'Ficus', 'interval_days' => 5, 'due_on' => '2026-12-24'])->assertSessionHasNoErrors();
        $plant = Plant::query()->sole();

        $this->patch(route('plants.update', $plant), ['name' => 'Monstera', 'interval_days' => 6, 'due_on' => '2026-12-24'])->assertSessionHasNoErrors();
        $this->get(route('plants.index'))->assertInertia(fn (Assert $page) => $page
            ->component('Plants')
            ->where('plants.0.name', 'Monstera')
            ->where('plants.0.daysUntilDue', 1));

        $this->delete(route('plants.destroy', $plant))->assertRedirect();
        $this->assertModelMissing($plant);
    }

    public function test_the_next_time_counts_from_the_day_of_watering(): void
    {
        $plant = Plant::factory()->create(['interval_days' => 5, 'due_on' => '2026-12-20']);

        $this->post(route('plants.water', $plant))->assertRedirect();

        $this->getJson(route('plants.list'))
            ->assertJsonPath('0.dueOn', '2026-12-28')
            ->assertJsonPath('0.daysUntilDue', 5);
    }

    public function test_due_plants_share_one_reminder_a_day_from_nine_o_clock(): void
    {
        Plant::factory()->create(['name' => 'Monstera', 'due_on' => '2026-12-24']);
        Plant::factory()->create(['name' => 'Ficus', 'due_on' => '2026-12-23']);
        Plant::factory()->create(['name' => 'Cactus', 'due_on' => '2026-12-30']);

        $this->travelTo('2026-12-24 07:59:00');
        $this->getJson(route('reminders.index'))->assertJsonCount(0);

        $this->travelTo('2026-12-24 08:00:30');
        $this->getJson(route('reminders.index'));
        $this->getJson(route('reminders.index'))
            ->assertJsonCount(1)
            ->assertJsonPath('0.title', 'Ficus, Monstera')
            ->assertJsonPath('0.rings', false)
            ->assertJsonPath('0.snoozeMinutes', null);

        $this->travelTo('2026-12-25 08:00:30');
        $this->getJson(route('reminders.index'))->assertJsonCount(1);
        $this->assertSame(2, Reminder::query()->count());
    }

    public function test_the_reminder_disappears_when_every_due_plant_has_water(): void
    {
        [$first, $second] = Plant::factory()->count(2)->create();
        $this->getJson(route('reminders.index'))->assertJsonCount(1);

        $this->post(route('plants.water', $first));
        $this->getJson(route('reminders.index'))->assertJsonCount(1);

        $this->post(route('plants.water', $second));
        $this->getJson(route('reminders.index'))->assertJsonCount(0);
    }

    public function test_plant_reminders_cannot_be_snoozed(): void
    {
        Plant::factory()->create();
        $this->getJson(route('reminders.index'));

        $this->post(route('reminders.snooze', Reminder::query()->sole()))->assertUnprocessable();
    }

    public function test_invalid_plants_are_rejected(): void
    {
        $this->post(route('plants.store'), ['name' => '', 'interval_days' => 0, 'due_on' => 'morgen'])
            ->assertSessionHasErrors(['name', 'interval_days', 'due_on']);
    }
}
