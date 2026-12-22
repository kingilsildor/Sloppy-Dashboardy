<?php

namespace App\Http\Controllers;

use App\Enums\WidgetType;
use App\Http\Requests\Widgets\WidgetLayoutRequest;
use App\Http\Requests\Widgets\WidgetStoreRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class WidgetController extends Controller
{
    public function store(WidgetStoreRequest $request): RedirectResponse
    {
        $request->user()->addWidget($request->enum('type', WidgetType::class));

        return back();
    }

    public function update(Request $request, int $widget): RedirectResponse
    {
        $widget = $request->user()->widgets()->findOrFail($widget);

        $widget->update($request->validate($widget->type->settingsRules()));

        return back();
    }

    public function destroy(Request $request, int $widget): RedirectResponse
    {
        $request->user()->widgets()->findOrFail($widget)->delete();

        return back();
    }

    public function layout(WidgetLayoutRequest $request): RedirectResponse
    {
        /** @var list<array{id: int, x: int, y: int, w: int, h: int}> $positions */
        $positions = $request->validated('widgets');

        DB::transaction(function () use ($request, $positions) {
            foreach ($positions as $position) {
                $request->user()->widgets()->whereKey($position['id'])->update(Arr::except($position, 'id'));
            }
        });

        return back();
    }
}
