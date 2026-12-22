<?php

namespace App\Http\Controllers;

use App\Enums\WidgetType;
use App\Models\Todo;
use App\Support\Profile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TodoController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Todos', [
            'lists' => Profile::all()->map($this->summarizeList(...)),
        ]);
    }

    public function widget(Request $request, int $widget): JsonResponse
    {
        $widget = Profile::active($request)->widgets()->where('type', WidgetType::Todos)->findOrFail($widget);

        return response()->json($this->summarizeList(
            $widget->settings['shared'] ? Profile::household() : $widget->profile(),
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        Todo::create($request->validate([
            'title' => ['required', 'string', 'max:100'],
            'user_id' => ['present', 'nullable', 'integer', 'exists:users,id'],
        ]));

        return back();
    }

    public function update(Request $request, Todo $todo): RedirectResponse
    {
        $request->validate(['is_done' => ['required', 'boolean']]);

        $todo->markAs($request->boolean('is_done'));

        return back();
    }

    public function destroy(Todo $todo): RedirectResponse
    {
        $todo->delete();

        return back();
    }

    /**
     * @return array{profile: array{id: int|null, name: string|null}, todos: list<array{id: int, title: string, isDone: bool}>}
     */
    private function summarizeList(Profile $profile): array
    {
        return ['profile' => $profile->summary(), 'todos' => Todo::currentFor($profile)];
    }
}
