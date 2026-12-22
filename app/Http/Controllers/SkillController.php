<?php

namespace App\Http\Controllers;

use App\Enums\WidgetType;
use App\Models\Skill;
use App\Services\SkillOverview;
use App\Support\Profile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SkillController extends Controller
{
    public function index(SkillOverview $overview): Response
    {
        return Inertia::render('Skills', ['overviews' => Profile::all()->map($overview->for(...))]);
    }

    public function widget(Request $request, SkillOverview $overview, int $widget): JsonResponse
    {
        $widget = Profile::active($request)->widgets()->where('type', WidgetType::Skills)->findOrFail($widget);

        return response()->json($overview->for(
            $widget->settings['shared'] ? Profile::household() : $widget->profile(),
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        Skill::create($request->validate([
            'name' => ['required', 'string', 'max:50'],
            'user_id' => ['present', 'nullable', 'integer', 'exists:users,id'],
        ]));

        return back();
    }

    public function update(Request $request, Skill $skill): RedirectResponse
    {
        $skill->update($request->validate(['name' => ['required', 'string', 'max:50']]));

        return back();
    }

    public function destroy(Skill $skill): RedirectResponse
    {
        $skill->delete();

        return back();
    }
}
