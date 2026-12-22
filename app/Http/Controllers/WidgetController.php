<?php

namespace App\Http\Controllers;

use App\Enums\WidgetType;
use App\Http\Requests\Widgets\WidgetLayoutRequest;
use App\Http\Requests\Widgets\WidgetStoreRequest;
use App\Support\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class WidgetController extends Controller
{
    public function store(WidgetStoreRequest $request): RedirectResponse
    {
        Profile::active($request)->addWidget($request->enum('type', WidgetType::class));

        return back();
    }

    public function update(Request $request, int $widget): RedirectResponse
    {
        $widget = Profile::active($request)->widgets()->findOrFail($widget);

        $widget->update($request->validate($widget->type->settingsRules()));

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
}
