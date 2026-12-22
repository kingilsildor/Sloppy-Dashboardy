<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PlexTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_widget_shows_the_newest_items_of_the_chosen_kinds(): void
    {
        $this->travelTo('2026-12-23 12:00:00');
        $user = User::factory()->create();
        $this->actingAs($user)->post(route('widgets.store'), ['type' => 'plex'])->assertSessionHasNoErrors();
        $widget = $user->widgets()->sole();

        $response = $this->getJson(route('widgets.plex', $widget))
            ->assertOk()
            ->assertJsonPath('isExample', true)
            ->assertJsonPath('items.0.addedOn', '2026-12-23');
        $this->assertEqualsCanonicalizing(['movie', 'series', 'anime'], array_unique(array_column($response->json('items'), 'kind')));
        $dates = array_column($response->json('items'), 'addedOn');
        $this->assertSame(collect($dates)->sortDesc()->values()->all(), $dates);

        $this->patch(route('widgets.update', $widget), ['settings' => ['kinds' => ['anime']]])->assertSessionHasNoErrors();
        $this->assertSame(['anime'], array_values(array_unique(array_column($this->getJson(route('widgets.plex', $widget))->json('items'), 'kind'))));

        $this->patch(route('widgets.update', $widget), ['settings' => ['kinds' => []]])->assertSessionHasErrors('settings.kinds');
        $this->patch(route('widgets.update', $widget), ['settings' => ['kinds' => ['muziek']]])->assertSessionHasErrors('settings.kinds.0');

        $this->actingAs(User::factory()->create())->getJson(route('widgets.plex', $widget))->assertNotFound();
    }
}
