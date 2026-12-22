<?php

namespace App\Http\Controllers;

use App\Enums\MediaKind;
use App\Enums\WidgetType;
use App\Services\PlexLibrary;
use App\Support\Profile;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PlexController extends Controller
{
    public function __invoke(Request $request, PlexLibrary $library, int $widget): JsonResponse
    {
        $widget = Profile::active($request)->widgets()->where('type', WidgetType::Plex)->findOrFail($widget);

        return response()->json($library->recentlyAdded(array_values(array_filter(
            MediaKind::cases(),
            fn (MediaKind $kind) => in_array($kind->value, $widget->settings['kinds'], true),
        ))));
    }
}
