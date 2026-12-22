<?php

namespace App\Http\Controllers;

use App\Enums\WidgetType;
use App\Services\OpenMeteo;
use App\Support\Profile;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WeatherController extends Controller
{
    public function __construct(private readonly OpenMeteo $openMeteo) {}

    public function show(Request $request, int $widget): JsonResponse
    {
        $widget = Profile::active($request)->widgets()->where('type', WidgetType::Weather)->findOrFail($widget);
        $location = $widget->settings['location'] ?? abort(404);

        try {
            return response()->json($this->openMeteo->forecast($location['latitude'], $location['longitude']));
        } catch (ConnectionException|RequestException $exception) {
            report($exception);

            abort(503);
        }
    }

    public function places(Request $request): JsonResponse
    {
        $query = $request->validate(['query' => ['required', 'string', 'min:2', 'max:100']])['query'];

        try {
            return response()->json($this->openMeteo->searchPlaces($query, app()->getLocale()));
        } catch (ConnectionException|RequestException $exception) {
            report($exception);

            abort(503);
        }
    }
}
