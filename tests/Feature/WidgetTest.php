<?php

namespace Tests\Feature;

use App\Enums\WidgetType;
use App\Models\User;
use App\Models\Widget;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class WidgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_accounts_start_with_a_clock_and_weather_widget(): void
    {
        config(['app.registration_enabled' => true]);

        $this->post(route('register.store'), [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $this->assertDatabaseHas('widgets', ['type' => 'clock', 'x' => 0, 'y' => 0]);
        $this->assertDatabaseHas('widgets', ['type' => 'weather', 'x' => 5, 'y' => 0]);
    }

    public function test_dashboard_only_shows_own_widgets(): void
    {
        $widget = Widget::factory()->create();
        Widget::factory()->create();

        $this->actingAs($widget->user)
            ->get(route('dashboard'))
            ->assertInertia(fn (Assert $page) => $page
                ->has('widgets', 1)
                ->where('widgets.0.id', $widget->id)
                ->where('widgets.0.minW', 3));
    }

    public function test_new_widgets_fill_the_first_free_spot(): void
    {
        $user = User::factory()->create();
        Widget::factory()->for($user)->create(['x' => 0, 'w' => 5, 'h' => 3]);

        $this->actingAs($user)->post(route('widgets.store'), ['type' => 'weather'])->assertRedirect();
        $this->assertDatabaseHas('widgets', ['type' => 'weather', 'x' => 5, 'y' => 0]);

        $this->post(route('widgets.store'), ['type' => 'weather']);
        $this->assertDatabaseHas('widgets', ['type' => 'weather', 'x' => 0, 'y' => 3]);
    }

    public function test_a_widget_that_does_not_fit_goes_to_the_next_screen(): void
    {
        $user = User::factory()->create();
        Widget::factory()->for($user)->create(['w' => 12, 'h' => 6]);

        $this->actingAs($user)->post(route('widgets.store'), ['type' => 'clock']);
        $this->assertDatabaseHas('widgets', ['type' => 'clock', 'screen' => 1, 'x' => 0, 'y' => 0]);

        $this->post(route('widgets.store'), ['type' => 'weather', 'screen' => 3]);
        $this->assertDatabaseHas('widgets', ['type' => 'weather', 'screen' => 3, 'x' => 0, 'y' => 0]);

        $this->post(route('widgets.store'), ['type' => 'clock', 'screen' => 10])->assertSessionHasErrors('screen');
    }

    public function test_nothing_is_added_when_every_screen_is_full(): void
    {
        $user = User::factory()->create();

        foreach (range(0, 9) as $screen) {
            Widget::factory()->for($user)->create(['screen' => $screen, 'w' => 12, 'h' => 6]);
        }

        $this->actingAs($user)->post(route('widgets.store'), ['type' => 'clock', 'screen' => 4])->assertRedirect();

        $this->assertDatabaseCount('widgets', 10);
    }

    public function test_widgets_move_to_a_free_spot_on_another_screen(): void
    {
        $widget = Widget::factory()->create(['w' => 5, 'h' => 2]);
        $other = Widget::factory()->for($widget->user)->create(['screen' => 1, 'w' => 7, 'h' => 6]);
        $this->actingAs($widget->user);

        $this->put(route('widgets.move', $widget), ['screen' => 1])->assertRedirect();
        $this->assertDatabaseHas('widgets', ['id' => $widget->id, 'screen' => 1, 'x' => 7, 'y' => 0]);

        $this->put(route('widgets.move', $other), ['screen' => 0]);
        Widget::factory()->for($widget->user)->create(['screen' => 1, 'x' => 0, 'w' => 7, 'h' => 6]);
        $this->put(route('widgets.move', $other), ['screen' => 1])->assertRedirect();
        $this->assertSame(0, $other->refresh()->screen);

        $this->actingAs(User::factory()->create())->put(route('widgets.move', $widget), ['screen' => 0])->assertNotFound();
    }

    public function test_existing_widgets_below_the_first_screen_move_to_new_screens(): void
    {
        $user = User::factory()->create();
        $first = Widget::factory()->for($user)->create(['y' => 0, 'w' => 12, 'h' => 5]);
        $second = Widget::factory()->for($user)->create(['y' => 5, 'w' => 7, 'h' => 3]);
        $third = Widget::factory()->for($user)->create(['y' => 8, 'w' => 7, 'h' => 3]);
        $fourth = Widget::factory()->for($user)->create(['y' => 11, 'w' => 7, 'h' => 3]);
        $migration = require database_path('migrations/2026_12_23_060000_add_screen_to_widgets.php');

        $migration->down();
        $migration->up();

        $this->assertSame([0, 0, 0], array_values($first->refresh()->only(['screen', 'x', 'y'])));
        $this->assertSame([1, 0, 0], array_values($second->refresh()->only(['screen', 'x', 'y'])));
        $this->assertSame([1, 0, 3], array_values($third->refresh()->only(['screen', 'x', 'y'])));
        $this->assertSame([2, 0, 0], array_values($fourth->refresh()->only(['screen', 'x', 'y'])));
    }

    public function test_unknown_widget_types_are_rejected(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('widgets.store'), ['type' => 'unknown'])
            ->assertSessionHasErrors('type');
    }

    public function test_settings_are_validated_per_type(): void
    {
        $widget = Widget::factory()->create();
        $this->actingAs($widget->user);

        $this->patch(route('widgets.update', $widget), ['settings' => ['showSeconds' => true]])->assertSessionHasNoErrors();
        $this->assertTrue($widget->refresh()->settings['showSeconds']);

        $this->patch(route('widgets.update', $widget), ['settings' => ['showSeconds' => true, 'other' => 1]])
            ->assertSessionHasErrors('settings');
    }

    #[DataProvider('typesWithoutSettings')]
    public function test_some_widgets_have_no_settings(string $type): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('widgets.store'), ['type' => $type])->assertSessionHasNoErrors();

        $this->patch(route('widgets.update', $user->widgets()->sole()), ['settings' => ['other' => 1]])
            ->assertSessionHasErrors('settings');
    }

    /**
     * @return array<string, array{string}>
     */
    public static function typesWithoutSettings(): array
    {
        return ['quote' => ['quote'], 'timers' => ['timers'], 'plants' => ['plants'], 'points' => ['points'], 'rooms' => ['rooms'], 'recipe' => ['recipe'], 'facts' => ['facts'], 'waste' => ['waste'], 'music' => ['music'], 'server' => ['server']];
    }

    public function test_layout_is_saved(): void
    {
        $widget = Widget::factory()->create();

        $this->actingAs($widget->user)
            ->put(route('widgets.layout'), ['widgets' => [['id' => $widget->id, 'x' => 7, 'y' => 1, 'w' => 5, 'h' => 4]]])
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('widgets', ['id' => $widget->id, 'x' => 7, 'y' => 1, 'w' => 5, 'h' => 4]);
    }

    /**
     * @param  array<string, int>  $position
     */
    #[DataProvider('invalidPositions')]
    public function test_positions_outside_the_grid_are_rejected(array $position): void
    {
        $widget = Widget::factory()->create();

        $this->actingAs($widget->user)
            ->put(route('widgets.layout'), ['widgets' => [['id' => $widget->id, 'x' => 0, 'y' => 0, 'w' => 5, 'h' => 2, ...$position]]])
            ->assertSessionHasErrors();

        $this->assertSame(0, $widget->refresh()->x);
    }

    /**
     * @return array<string, array{array<string, int>}>
     */
    public static function invalidPositions(): array
    {
        return [
            'too far right' => [['x' => 8]],
            'negative' => [['x' => -1]],
            'no width' => [['w' => 0]],
            'too high' => [['h' => 7]],
        ];
    }

    public function test_widgets_outside_the_open_dashboard_cannot_be_touched(): void
    {
        $widget = Widget::factory()->weather()->create();
        $original = $widget->refresh()->getAttributes();
        $this->actingAs(User::factory()->create());

        $this->patch(route('widgets.update', $widget), ['settings' => ['showSeconds' => true]])->assertNotFound();
        $this->delete(route('widgets.destroy', $widget))->assertNotFound();
        $this->get(route('widgets.weather', $widget))->assertNotFound();
        $this->put(route('widgets.layout'), ['widgets' => [['id' => $widget->id, 'x' => 7, 'y' => 1, 'w' => 5, 'h' => 4]]]);

        $this->assertSame($original, $widget->refresh()->getAttributes());
    }

    public function test_widgets_can_be_removed(): void
    {
        $widget = Widget::factory()->create();

        $this->actingAs($widget->user)->delete(route('widgets.destroy', $widget))->assertRedirect();

        $this->assertModelMissing($widget);
    }

    public function test_widgets_are_removed_with_the_account(): void
    {
        $widget = Widget::factory()->create();

        $widget->user->delete();

        $this->assertModelMissing($widget);
    }

    public function test_household_widgets_are_shared_between_accounts(): void
    {
        [$first, $second] = User::factory()->count(2)->create();
        Widget::factory()->for($first)->create();

        $this->actingAs($first)->put(route('profile.activate'), ['user_id' => null])->assertRedirect(route('dashboard'));
        $this->post(route('widgets.store'), ['type' => 'clock'])->assertSessionHasNoErrors();
        $widget = Widget::query()->whereNull('user_id')->sole();

        $this->flushSession();
        $this->actingAs($second)->put(route('profile.activate'), ['user_id' => null]);

        $this->get(route('dashboard'))->assertInertia(fn (Assert $page) => $page
            ->where('activeProfile.id', null)
            ->has('widgets', 1)
            ->where('widgets.0.id', $widget->id));

        $this->put(route('profile.activate'), ['user_id' => $second->id]);
        $this->get(route('dashboard'))->assertInertia(fn (Assert $page) => $page->has('widgets', 0));
    }

    public function test_household_widgets_stay_when_an_account_is_removed(): void
    {
        $widget = Widget::factory()->household()->create();

        User::factory()->create()->delete();

        $this->assertModelExists($widget);
    }

    public function test_the_dashboard_of_every_household_member_can_be_opened(): void
    {
        $user = User::factory()->create();
        $widget = Widget::factory()->create();

        $this->actingAs($user)
            ->put(route('profile.activate'), ['user_id' => $widget->user_id])
            ->assertRedirect(route('dashboard'));

        $this->get(route('dashboard'))->assertInertia(fn (Assert $page) => $page
            ->has('profiles', 3)
            ->where('auth.user.id', $user->id)
            ->where('activeProfile.id', $widget->user_id)
            ->where('widgets.0.id', $widget->id));
        $this->patch(route('widgets.update', $widget), ['settings' => ['showSeconds' => true]])->assertRedirect();
        $this->assertTrue($widget->refresh()->settings['showSeconds']);
    }

    public function test_a_removed_profile_falls_back_to_the_own_dashboard(): void
    {
        [$user, $other] = User::factory()->count(2)->create();
        $this->actingAs($user)->put(route('profile.activate'), ['user_id' => $other->id]);
        $other->delete();

        $this->get(route('dashboard'))->assertInertia(fn (Assert $page) => $page->where('activeProfile.id', $user->id));
        $this->put(route('profile.activate'), ['user_id' => $other->id])->assertSessionHasErrors('user_id');
    }

    public function test_records_are_scoped_to_a_person_or_the_household(): void
    {
        $personal = Widget::factory()->create();
        $shared = Widget::factory()->household()->create();

        $this->assertTrue(Widget::query()->forProfile($personal->profile())->sole()->is($personal));
        $this->assertTrue(Widget::query()->forProfile($shared->profile())->sole()->is($shared));
        $this->assertNull($shared->profile()->user);
    }

    public function test_guests_cannot_add_widgets(): void
    {
        $this->post(route('widgets.store'), ['type' => WidgetType::Clock->value])->assertRedirect(route('login'));
    }
}
