<?php

namespace Tests\Feature;

use App\Models\Todo;
use App\Models\User;
use App\Models\Widget;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class TodoTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-23 12:00:00');
        $this->user = User::factory()->create(['name' => 'Anna']);
        $this->actingAs($this->user);
    }

    public function test_the_page_shows_a_list_for_the_household_and_every_member(): void
    {
        Todo::factory()->household()->create(['title' => 'Lamp kopen']);
        Todo::factory()->for($this->user)->create(['title' => 'Kapper bellen']);

        $this->get(route('todos.index'))->assertInertia(fn (Assert $page) => $page
            ->component('Todos')
            ->has('lists', 2)
            ->where('lists.0.profile.id', null)
            ->where('lists.0.todos.0.title', 'Lamp kopen')
            ->where('lists.1.profile.name', 'Anna')
            ->where('lists.1.todos.0.title', 'Kapper bellen'));
    }

    public function test_todos_can_be_added_for_a_person_or_the_household(): void
    {
        $this->post(route('todos.store'), ['title' => 'Lamp kopen', 'user_id' => null])->assertSessionHasNoErrors();
        $this->post(route('todos.store'), ['title' => 'Kapper bellen', 'user_id' => $this->user->id])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('todos', ['title' => 'Lamp kopen', 'user_id' => null]);
        $this->assertDatabaseHas('todos', ['title' => 'Kapper bellen', 'user_id' => $this->user->id]);
    }

    public function test_invalid_todos_are_rejected(): void
    {
        $this->post(route('todos.store'), ['title' => '', 'user_id' => 999])->assertSessionHasErrors(['title', 'user_id']);
        $this->post(route('todos.store'), ['title' => 'Lamp kopen'])->assertSessionHasErrors('user_id');
    }

    public function test_done_todos_stay_visible_until_midnight_in_the_household_timezone(): void
    {
        $todo = Todo::factory()->household()->create();
        $open = Todo::factory()->household()->create();

        $this->patch(route('todos.update', $todo), ['is_done' => true])->assertRedirect();

        $this->travelTo('2026-12-23 22:59:00');
        $this->get(route('todos.index'))->assertInertia(fn (Assert $page) => $page
            ->where('lists.0.todos.0.id', $open->id)
            ->where('lists.0.todos.1.id', $todo->id)
            ->where('lists.0.todos.1.isDone', true));

        $this->travelTo('2026-12-23 23:01:00');
        $this->get(route('todos.index'))->assertInertia(fn (Assert $page) => $page->has('lists.0.todos', 1));
    }

    public function test_done_todos_can_be_opened_again_and_removed(): void
    {
        $todo = Todo::factory()->create(['completed_at' => now()]);

        $this->patch(route('todos.update', $todo), ['is_done' => false])->assertRedirect();
        $this->assertNull($todo->refresh()->completed_at);

        $this->delete(route('todos.destroy', $todo))->assertRedirect();
        $this->assertModelMissing($todo);
        $this->delete(route('todos.destroy', $todo))->assertRedirect();
    }

    public function test_the_widget_shows_the_personal_or_the_household_list(): void
    {
        Todo::factory()->household()->create(['title' => 'Lamp kopen']);
        Todo::factory()->for($this->user)->create(['title' => 'Kapper bellen']);
        $widget = Widget::factory()->for($this->user)->create(['type' => 'todos', 'settings' => ['shared' => false]]);

        $this->getJson(route('widgets.todos', $widget))->assertJsonPath('todos.0.title', 'Kapper bellen');

        $this->patch(route('widgets.update', $widget), ['settings' => ['shared' => true]])->assertSessionHasNoErrors();
        $this->getJson(route('widgets.todos', $widget))->assertJsonPath('todos.0.title', 'Lamp kopen');
    }

    public function test_a_household_widget_shows_the_household_list(): void
    {
        Todo::factory()->household()->create(['title' => 'Lamp kopen']);
        $widget = Widget::factory()->household()->create(['type' => 'todos', 'settings' => ['shared' => false]]);
        $this->put(route('profile.activate'), ['user_id' => null]);

        $this->getJson(route('widgets.todos', $widget))
            ->assertJsonPath('profile.id', null)
            ->assertJsonPath('todos.0.title', 'Lamp kopen');
    }
}
