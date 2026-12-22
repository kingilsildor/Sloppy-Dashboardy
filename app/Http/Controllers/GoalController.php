<?php

namespace App\Http\Controllers;

use App\Enums\WidgetType;
use App\Models\Goal;
use App\Services\GoalOverview;
use App\Support\Profile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class GoalController extends Controller
{
    public function index(GoalOverview $overview): Response
    {
        return Inertia::render('Goals', ['overviews' => Profile::all()->map($overview->for(...))]);
    }

    public function widget(Request $request, GoalOverview $overview, int $widget): JsonResponse
    {
        $widget = Profile::active($request)->widgets()->where('type', WidgetType::Goals)->findOrFail($widget);

        return response()->json($overview->for(
            $widget->settings['shared'] ? Profile::household() : $widget->profile(),
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        Goal::create([
            'target_points' => null,
            ...$request->validate([
                'title' => ['required', 'string', 'max:100'],
                'user_id' => ['present', 'nullable', 'integer', 'exists:users,id'],
                'target_points' => ['nullable', 'integer', 'between:1,100000'],
            ]),
            'starts_at' => now(),
        ]);

        return back();
    }

    public function update(Request $request, Goal $goal): RedirectResponse
    {
        $request->validate(['is_reached' => ['required', 'boolean']]);
        abort_if($goal->target_points !== null, 422);

        $goal->update(['reached_at' => $request->boolean('is_reached') ? $goal->reached_at ?? now() : null]);

        return back();
    }

    public function destroy(Goal $goal): RedirectResponse
    {
        $goal->delete();

        return back();
    }
}
