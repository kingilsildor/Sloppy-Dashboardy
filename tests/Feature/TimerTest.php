<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TimerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-23 12:00:00');
        $this->actingAs(User::factory()->create());
    }

    public function test_several_timers_can_run_at_the_same_time(): void
    {
        $this->post(route('timers.store'), ['minutes' => 10, 'title' => 'Pasta'])->assertSessionHasNoErrors();
        $this->post(route('timers.store'), ['minutes' => 3, 'title' => null])->assertSessionHasNoErrors();

        $this->getJson(route('reminders.index'))
            ->assertJsonCount(2)
            ->assertJsonPath('0.dueInMs', 180_000)
            ->assertJsonPath('0.title', null)
            ->assertJsonPath('1.title', 'Pasta');
    }

    #[DataProvider('invalidMinutes')]
    public function test_invalid_durations_are_rejected(mixed $minutes): void
    {
        $this->post(route('timers.store'), ['minutes' => $minutes])->assertSessionHasErrors('minutes');
    }

    /**
     * @return array<string, array{mixed}>
     */
    public static function invalidMinutes(): array
    {
        return ['empty' => [null], 'zero' => [0], 'a full day' => [1440], 'text' => ['kort']];
    }

    public function test_the_page_can_be_opened(): void
    {
        $this->get(route('timers.index'))->assertInertia(fn (Assert $page) => $page->component('Timers'));
    }
}
