<?php

namespace App\Http\Controllers;

use App\Enums\WidgetType;
use App\Services\Transitous;
use App\Support\Profile;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TransitController extends Controller
{
    public function __construct(private readonly Transitous $transitous) {}

    public function show(Request $request, int $widget): JsonResponse
    {
        $widget = Profile::active($request)->widgets()->where('type', WidgetType::Transit)->findOrFail($widget);
        $place = $widget->settings['place'] ?? abort(404);
        $destination = $widget->settings['destination'];

        return response()->json([
            'lines' => $this->fetch(fn () => $this->transitous->linesNear($place)) ?? abort(503),
            'journeys' => $destination ? $this->fetch(fn () => $this->transitous->journeys($place, $destination)) : null,
        ]);
    }

    public function places(Request $request): JsonResponse
    {
        $query = $request->validate(['query' => ['required', 'string', 'min:2', 'max:100']])['query'];

        return response()->json($this->fetch(fn () => $this->transitous->searchPlaces($query, app()->getLocale())) ?? abort(503));
    }

    /**
     * @template Result of array
     *
     * @param  callable(): Result  $fetch
     * @return Result|null
     */
    private function fetch(callable $fetch): ?array
    {
        try {
            return $fetch();
        } catch (ConnectionException|RequestException $exception) {
            report($exception);

            return null;
        }
    }
}
