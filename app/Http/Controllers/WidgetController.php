<?php

namespace App\Http\Controllers;

use App\Enums\WidgetType;
use App\Http\Requests\Widgets\WidgetLayoutRequest;
use App\Http\Requests\Widgets\WidgetStoreRequest;
use App\Models\Widget;
use App\Support\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class WidgetController extends Controller
{
    public function store(WidgetStoreRequest $request): RedirectResponse
    {
        $widget = Profile::active($request)->addWidget($request->enum('type', WidgetType::class), $request->integer('screen'));

        if ($widget === null) {
            $this->flashFullScreen();
        }

        return back();
    }

    public function update(Request $request, int $widget): RedirectResponse
    {
        $widget = Profile::active($request)->widgets()->findOrFail($widget);

        $widget->update($request->validate($widget->type->settingsRules()));

        return back();
    }

    public function move(Request $request, int $widget): RedirectResponse
    {
        $profile = Profile::active($request);
        $widget = $profile->widgets()->findOrFail($widget);
        $request->validate(['screen' => ['required', 'integer', 'between:0,'.(Widget::MAX_SCREENS - 1)]]);

        if (! $profile->moveWidget($widget, $request->integer('screen'))) {
            $this->flashFullScreen();
        }

        return back();
    }

    public function destroy(Request $request, int $widget): RedirectResponse
    {
        Profile::active($request)->widgets()->findOrFail($widget)->delete();

        return back();
    }

    public function layout(WidgetLayoutRequest $request): RedirectResponse
    {
        /** @var list<array{id: int, x: int, y: int, w: int, h: int}> $positions */
        $positions = $request->validated('widgets');

        $profile = Profile::active($request);

        DB::transaction(function () use ($profile, $positions) {
            foreach ($positions as $position) {
                $profile->widgets()->whereKey($position['id'])->update(Arr::except($position, 'id'));
            }
        });

        return back();
    }

    private function flashFullScreen(): void
    {
        Inertia::flash('toast', ['type' => 'error', 'message' => __('There is no room for this widget.')]);
    }
}
