<?php

namespace Tests\Feature;

use App\Models\Accident;
use App\Models\User;
use App\Models\Widget;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccidentTest extends TestCase
{
    use RefreshDatabase;

    private Widget $widget;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-23 12:00:00');
        $user = User::factory()->create();
        $this->widget = Widget::factory()->for($user)->create(['type' => 'accidents', 'settings' => ['shared' => false]]);
        $this->actingAs($user);
    }

    public function test_the_counter_is_empty_until_it_starts(): void
    {
        $this->assertCounter(null, null);

        $this->reset();

        $this->assertCounter(0, 0);
    }

    public function test_the_counter_keeps_the_longest_period_as_the_record(): void
    {
        $this->reset();

        $this->travelTo('2027-01-02 12:00:00');
        $this->assertCounter(10, 10);
        $this->reset();
        $this->assertCounter(0, 10);

        $this->travelTo('2027-01-05 12:00:00');
        $this->assertCounter(3, 10);

        $this->travelTo('2027-01-14 12:00:00');
        $this->assertCounter(12, 12);
    }

    public function test_a_second_reset_on_the_same_day_changes_nothing(): void
    {
        $this->reset();
        $this->reset();

        $this->assertDatabaseCount('accidents', 1);
    }

    public function test_the_day_follows_the_clock_of_the_household(): void
    {
        $this->reset();

        $this->travelTo('2026-12-23 22:30:00');
        $this->assertCounter(0, 0);

        $this->travelTo('2026-12-23 23:30:00');
        $this->assertCounter(1, 1);
    }

    public function test_the_household_has_its_own_counter(): void
    {
        $this->reset();

        $this->patch(route('widgets.update', $this->widget), ['settings' => ['shared' => true]])->assertSessionHasNoErrors();
        $this->assertCounter(null, null);

        $this->reset();
        $this->assertNull(Accident::query()->latest('id')->firstOrFail()->user_id);
    }

    public function test_widgets_of_others_are_out_of_reach(): void
    {
        $this->actingAs(User::factory()->create());

        $this->getJson(route('widgets.accidents', $this->widget))->assertNotFound();
        $this->post(route('widgets.accidents.store', $this->widget))->assertNotFound();
        $this->assertDatabaseEmpty('accidents');
    }

    private function reset(): void
    {
        $this->post(route('widgets.accidents.store', $this->widget))->assertRedirect();
    }

    private function assertCounter(?int $days, ?int $record): void
    {
        $this->getJson(route('widgets.accidents', $this->widget))
            ->assertOk()
            ->assertJsonPath('days', $days)
            ->assertJsonPath('record', $record);
    }
}
