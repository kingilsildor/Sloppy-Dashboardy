<?php

namespace App\Http\Controllers;

use App\Enums\WidgetType;
use App\Models\Widget;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        return Inertia::render('Dashboard', [
            'columns' => Widget::GRID_COLUMNS,
            'rows' => Widget::GRID_ROWS,
            'widgetTypes' => array_column(WidgetType::cases(), 'value'),
            'widgets' => $request->user()->widgets()->orderBy('id')->get()->map(fn (Widget $widget) => [
                ...$widget->only(['id', 'type', 'x', 'y', 'w', 'h', 'settings']),
                'minW' => $widget->type->size()['minW'],
                'minH' => $widget->type->size()['minH'],
            ]),
        ]);
    }
}
