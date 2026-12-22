<?php

namespace Tests\Feature;

use App\Models\Recipe;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RecipeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

    public function test_recipes_can_be_added_changed_and_removed(): void
    {
        $this->post(route('recipes.store'), $this->input())->assertSessionHasNoErrors();
        $recipe = Recipe::query()->sole();

        $this->patch(route('recipes.update', $recipe), $this->input(['name' => 'Tomatensoep', 'minutes' => '']))->assertSessionHasNoErrors();
        $this->assertSame('Tomatensoep', $recipe->refresh()->name);
        $this->assertNull($recipe->minutes);

        $this->delete(route('recipes.destroy', $recipe))->assertRedirect();
        $this->assertModelMissing($recipe);
    }

    public function test_every_line_is_an_ingredient_or_a_step(): void
    {
        $this->post(route('recipes.store'), $this->input(['ingredients' => "1 ui\r\n\r\n 2 tomaten ", 'steps' => "Snijd de ui.\nKook alles."]));

        $this->get(route('recipes.index'))->assertInertia(fn (Assert $page) => $page
            ->component('Recipes')
            ->where('recipes.0.ingredients', ['1 ui', '2 tomaten'])
            ->where('recipes.0.steps', ['Snijd de ui.', 'Kook alles.']));
    }

    public function test_the_widget_receives_a_summary(): void
    {
        $this->post(route('recipes.store'), $this->input());

        $this->getJson(route('recipes.list'))->assertExactJson([
            ['id' => Recipe::query()->sole()->id, 'name' => 'Soep', 'servings' => 4, 'minutes' => 30],
        ]);
    }

    /**
     * @param  array<string, mixed>  $input
     */
    #[DataProvider('invalidInput')]
    public function test_invalid_recipes_are_rejected(array $input, string $field): void
    {
        $this->post(route('recipes.store'), $this->input($input))->assertSessionHasErrors($field);

        $this->assertDatabaseEmpty('recipes');
    }

    /**
     * @return array<string, array{array<string, mixed>, string}>
     */
    public static function invalidInput(): array
    {
        return [
            'no name' => [['name' => ''], 'name'],
            'no ingredients' => [['ingredients' => " \n "], 'ingredients'],
            'no steps' => [['steps' => ''], 'steps'],
            'no servings' => [['servings' => 0], 'servings'],
        ];
    }

    public function test_guests_have_no_access(): void
    {
        auth()->logout();

        $this->get(route('recipes.index'))->assertRedirect(route('login'));
        $this->getJson(route('recipes.list'))->assertUnauthorized();
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function input(array $overrides = []): array
    {
        return ['name' => 'Soep', 'servings' => 4, 'minutes' => 30, 'ingredients' => '1 ui', 'steps' => 'Kook alles.', ...$overrides];
    }
}
