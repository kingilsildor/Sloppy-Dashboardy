<?php

namespace App\Http\Controllers;

use App\Enums\WidgetType;
use App\Services\AccidentCounter;
use App\Support\Profile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AccidentController extends Controller
{
    public function show(Request $request, AccidentCounter $counter, int $widget): JsonResponse
    {
        return response()->json($counter->summarize($this->profileOf($request, $widget)));
    }

    public function store(Request $request, AccidentCounter $counter, int $widget): RedirectResponse
    {
        $counter->reset($this->profileOf($request, $widget));

        return back();
    }

    private function profileOf(Request $request, int $widgetId): Profile
    {
        $widget = Profile::active($request)->widgets()->where('type', WidgetType::Accidents)->findOrFail($widgetId);

        return $widget->settings['shared'] ? Profile::household() : $widget->profile();
    }
}
