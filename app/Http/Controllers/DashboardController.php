<?php

namespace App\Http\Controllers;

use App\Enums\WidgetType;
use App\Models\Widget;
use App\Support\Profile;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $profile = Profile::active($request);

        return Inertia::render('Dashboard', [
            'profiles' => Profile::all()->map->summary(),
            'activeProfile' => $profile->summary(),
            'columns' => Widget::GRID_COLUMNS,
            'rows' => Widget::GRID_ROWS,
            'maxScreens' => Widget::MAX_SCREENS,
            'widgetTypes' => array_column(WidgetType::cases(), 'value'),
            'widgets' => $profile->widgets()->orderBy('id')->get()->map(fn (Widget $widget) => [
                ...$widget->only(['id', 'type', 'screen', 'x', 'y', 'w', 'h', 'settings']),
                'minW' => $widget->type->size()['minW'],
                'minH' => $widget->type->size()['minH'],
            ]),
        ]);
    }
}
