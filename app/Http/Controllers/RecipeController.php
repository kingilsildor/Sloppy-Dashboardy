<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class RecipeController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Recipes', [
            'recipes' => Recipe::query()->orderBy('name')->get()->map(fn (Recipe $recipe) => [
                ...$this->summarize($recipe),
                'ingredients' => $recipe->ingredientLines(),
                'steps' => $recipe->stepLines(),
            ]),
        ]);
    }

    public function list(): JsonResponse
    {
        return response()->json(Recipe::query()->orderBy('id')->get()->map($this->summarize(...)));
    }

    public function store(Request $request): RedirectResponse
    {
        Recipe::create($request->validate($this->rules()));

        return back();
    }

    public function update(Request $request, Recipe $recipe): RedirectResponse
    {
        $recipe->update($request->validate($this->rules()));

        return back();
    }

    public function destroy(Recipe $recipe): RedirectResponse
    {
        $recipe->delete();

        return back();
    }

    /**
     * @return array<string, list<string>>
     */
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'servings' => ['present', 'nullable', 'integer', 'between:1,50'],
            'minutes' => ['present', 'nullable', 'integer', 'between:1,1440'],
            'ingredients' => ['required', 'string', 'max:5000'],
            'steps' => ['required', 'string', 'max:10000'],
        ];
    }

    /**
     * @return array{id: int, name: string, servings: int|null, minutes: int|null}
     */
    private function summarize(Recipe $recipe): array
    {
        return [
            'id' => $recipe->id,
            'name' => $recipe->name,
            'servings' => $recipe->servings,
            'minutes' => $recipe->minutes,
        ];
    }
}
