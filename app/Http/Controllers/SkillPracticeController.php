<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use App\Models\SkillPractice;
use App\Models\User;
use App\Support\SkillLevel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SkillPracticeController extends Controller
{
    public function store(Request $request, Skill $skill): RedirectResponse
    {
        $request->validate([
            'minutes' => ['required', 'integer', 'between:1,1440'],
            'user_id' => $skill->user_id === null ? ['required', 'integer', 'exists:users,id'] : ['exclude'],
        ]);

        $performer = $skill->user ?? User::query()->findOrFail($request->integer('user_id'));
        $previousLevel = SkillLevel::fromMinutes($skill->practicedMinutes());
        $level = $skill->practice($performer, $request->integer('minutes'));

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => $level->number > $previousLevel->number
                ? __(':skill is now level :level!', ['skill' => $skill->name, 'level' => $level->number])
                : __(':skill: +:minutes minutes by :name.', ['skill' => $skill->name, 'minutes' => $request->integer('minutes'), 'name' => $performer->name]),
        ]);

        return back();
    }

    public function destroy(SkillPractice $practice): RedirectResponse
    {
        $practice->delete();

        Inertia::flash('toast', ['type' => 'success', 'message' => __('The practice has been undone.')]);

        return back();
    }
}
